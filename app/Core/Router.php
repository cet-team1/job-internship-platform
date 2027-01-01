<?php
/**
 * Maps the URL to Controller@method and enforces who may call it (D-Q12,
 * Role checks, S1-SEC-5). The routes are in config/routes.php.
 */
final class Router
{
    /** An ID: a positive whole number, at most INT UNSIGNED's 10 digits. */
    private const ID_PATTERN = '([1-9][0-9]{0,9})';

    /** @var list<array{string, string, string, string|list<string>}> known once dispatch() runs */
    private static array $routes = [];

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
        self::$routes = $routes;
        $path = self::path();

        if ($path === null) {
            throw new RuntimeException(
                'config/config.php: "base_url" (' . BASE_URL . ') does not match the requested URL '
                . $_SERVER['REQUEST_URI'] . '.'
            );
        }

        if (Auth::wasSuspended()) {
            self::refuseGuest('auth.suspended', Session::FLASH_ERROR);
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
     * Whether a page exists already: a route matches and its controller method
     * is written (Unbuilt pages). Other pages are not shown as links.
     */
    public static function isBuilt(string $path, string $method = 'GET'): bool
    {
        foreach (self::$routes as [$routeMethod, $pattern, $handler]) {
            if ($routeMethod === $method && self::match($pattern, $path) !== null) {
                return self::handlerExists($handler);
            }
        }

        return false;
    }

    /**
     * The current path inside the app, decoded and without a trailing slash.
     * Null when the app is not configured or the URL is outside base_url.
     */
    public static function path(): ?string
    {
        $path = self::rawPath();

        if ($path === null) {
            return null;
        }

        $path = rtrim(rawurldecode($path), '/');

        return $path === '' ? '/' : $path;
    }

    /**
     * Where the language switch returns to: the raw path and query of the
     * current URL, or an empty string if it only takes a POST and so has no
     * page to return to (Language switch).
     */
    public static function returnPath(): string
    {
        $path = self::rawPath();

        if ($path === null) {
            return '';
        }

        $hasPage = match ($_SERVER['REQUEST_METHOD']) {
            'GET', 'HEAD' => true,
            'POST'        => self::isBuilt(self::path()),
            default       => false,
        };

        if (!$hasPage) {
            return '';
        }

        $query = explode('?', $_SERVER['REQUEST_URI'], 2)[1] ?? null;

        return ($path === '' ? '/' : $path) . ($query === null ? '' : "?$query");
    }

    /** The current path inside the app as the browser sent it, or null. */
    private static function rawPath(): ?string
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

        return substr($path, strlen($base));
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
            self::refuseGuest('auth.login_required', Session::FLASH_WARNING);
        }

        // A logged-in user who opens the login or a registration form.
        if ($access === Auth::GUEST && !self::isApi()) {
            redirect(Auth::dashboardPath());
        }

        abort(403);
    }

    /** Sends a guest to the login page; /api never redirects. */
    private static function refuseGuest(string $messageKey, string $type): never
    {
        if (self::isApi()) {
            View::json(false, trans($messageKey), status: 401);
        }

        flash($type, trans($messageKey));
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
        // The route table is complete from the start, so a page that is not
        // built yet is a 404 and not a server error (Routes file).
        if (!self::handlerExists($handler)) {
            error_log("Route without a controller method: $handler");
            abort(404);
        }

        [$controller, $method] = explode('@', $handler);
        (new $controller())->$method(...$ids);
    }

    private static function handlerExists(string $handler): bool
    {
        return method_exists(...explode('@', $handler));
    }
}
