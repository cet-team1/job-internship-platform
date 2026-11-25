<?php
/**
 * Maps the URL to Controller@method and enforces who may call it (D-Q12,
 * Role checks, S1-SEC-5). The routes are in config/routes.php.
 */
final class Router
{
    /** An ID: a positive whole number, at most INT UNSIGNED's 10 digits. */
    private const ID_PATTERN = '([1-9][0-9]{0,9})';

    /** Static only: there is never a Router object. */
    private function __construct()
    {
    }

    /**
     * Calls the controller of the current request.
     *
     * @param list<array{string, string, string, string|list<string>}> $routes
     */
    public static function dispatch(array $routes): void
    {
        $path = self::path();

        if ($path === null) {
            throw new RuntimeException(
                'config/config.php: "base_url" (' . BASE_URL . ') does not match the requested URL '
                . $_SERVER['REQUEST_URI'] . '.'
            );
        }

        if (Auth::wasSuspended()) {
            self::refuseGuest('auth.suspended');
        }

        // HEAD is a GET without the body.
        $method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];

        foreach ($routes as [$routeMethod, $pattern, $handler, $access]) {
            $ids = $routeMethod === $method ? self::match($pattern, $path) : null;

            if ($ids !== null) {
                self::checkAccess($access);

                if ($method === 'POST') {
                    self::checkForm();
                }

                self::call($handler, $ids);
                return;
            }
        }

        abort(404);
    }

    /** Whether the current URL is under /api, where every answer is JSON. */
    public static function isApi(): bool
    {
        $path = self::path();

        return $path !== null && ($path === '/api' || str_starts_with($path, '/api/'));
    }

    /**
     * The current path inside the app, without a trailing slash. Null when
     * the app is not configured or the URL is outside base_url.
     */
    private static function path(): ?string
    {
        if (!defined('BASE_URL')) {
            return null;
        }

        // Not parse_url(): it reads the start of "//posts" as a host name.
        $path = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
        $base = (string) parse_url(BASE_URL, PHP_URL_PATH);

        if ($path !== $base && !str_starts_with($path, "$base/")) {
            return null;
        }

        $path = rtrim(rawurldecode(substr($path, strlen($base))), '/');

        return $path === '' ? '/' : $path;
    }

    /**
     * The IDs in the path, or null if it doesn't match.
     *
     * @return list<int>|null
     */
    private static function match(string $pattern, string $path): ?array
    {
        $regex = str_replace('\{id\}', self::ID_PATTERN, preg_quote($pattern, '#'));

        if (preg_match("#^$regex$#D", $path, $matches) !== 1) {
            return null;
        }

        return array_map('intval', array_slice($matches, 1));
    }

    /** @param string|list<string> $access */
    private static function checkAccess(string|array $access): void
    {
        if (Auth::allows($access)) {
            return;
        }

        if (Auth::user() === null) {
            self::refuseGuest('auth.login_required');
        }

        // A logged-in user who opens the login or a registration form.
        if ($access === Auth::GUEST && !self::isApi()) {
            redirect(Auth::dashboardPath());
        }

        abort(403);
    }

    /** Sends a guest to the login page; /api never redirects. */
    private static function refuseGuest(string $messageKey): never
    {
        if (self::isApi()) {
            View::json(false, trans($messageKey), status: 401);
        }

        flash(Session::FLASH_ERROR, trans($messageKey));
        redirect('/login');
    }

    /** Every POST, form or Fetch, carries the CSRF token (Section 9.4). */
    private static function checkForm(): void
    {
        // First: PHP empties a form that is too large, token included.
        if (Upload::exceedsPostLimit()) {
            abort(self::isApi() ? 422 : 413, 'common.error_413');
        }

        if (!Csrf::verify()) {
            abort(403, 'common.form_expired');
        }
    }

    /** @param list<int> $ids */
    private static function call(string $handler, array $ids): void
    {
        [$controller, $method] = explode('@', $handler);

        // The route table is complete from the start, so a page that is not
        // built yet is a 404 and not a server error (Routes file).
        if (!method_exists($controller, $method)) {
            error_log("Route without a controller method: $handler");
            abort(404);
        }

        (new $controller())->$method(...$ids);
    }
}
