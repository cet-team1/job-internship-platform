<?php
/**
 * Session handling and flash messages (S1-BE-4, FR13, Section 9.5).
 *
 * public/index.php calls start() on every request, before any output.
 */
final class Session
{
    public const FLASH_SUCCESS = 'success';

    /** Neither a success nor a failure, e.g. nothing had to change (Warnings). */
    public const FLASH_WARNING = 'warning';

    public const FLASH_ERROR = 'error';

    /** Own cookie name, so other PHP projects on localhost don't collide. */
    private const COOKIE_NAME = 'job_platform_session';

    /** 2 hours without a request (Session lifetime). */
    private const IDLE_SECONDS = 7200;

    private const LAST_ACTIVITY_KEY = 'last_activity';

    private const FLASH_KEY = 'flash';

    /** Static only: there is never a Session object. */
    private function __construct()
    {
    }

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $cookie = self::cookieOptions();

        // XAMPP's php.ini leaves strict mode, HttpOnly and SameSite off, so
        // they are set here and don't depend on the server's configuration.
        $started = session_start([
            'name'             => self::COOKIE_NAME,
            // Own folder: in a shared one, other PHP apps would delete our
            // sessions after their own, shorter lifetime.
            'save_path'        => dirname(__DIR__, 2) . '/storage/sessions',
            'gc_maxlifetime'   => self::IDLE_SECONDS,
            'use_strict_mode'  => 1,
            'use_only_cookies' => 1,
            'cookie_lifetime'  => 0,
            'cookie_path'      => $cookie['path'],
            'cookie_secure'    => $cookie['secure'],
            'cookie_httponly'  => $cookie['httponly'],
            'cookie_samesite'  => $cookie['samesite'],
        ]);

        if (!$started) {
            throw new RuntimeException('The session could not be started.');
        }

        // gc_maxlifetime alone is not a limit: PHP removes old sessions only
        // now and then, and until then they would still be accepted.
        $lastActivity = self::get(self::LAST_ACTIVITY_KEY);

        if ($lastActivity !== null && time() - $lastActivity > self::IDLE_SECONDS) {
            self::destroy();
            self::start();
            return;
        }

        self::set(self::LAST_ACTIVITY_KEY, time());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * New session ID and CSRF token, same data. Called at login (Section 9.5),
     * so an ID known before login is useless afterwards.
     */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
        Csrf::rotate();
    }

    /**
     * Ends the session completely: data, server file and cookie. To show a
     * flash message afterwards (logout, Suspended), call start() again first.
     */
    public static function destroy(): void
    {
        $_SESSION = [];
        setcookie(self::COOKIE_NAME, '', ['expires' => 1] + self::cookieOptions());
        session_destroy();

        // Without this, start() in the same request would see the old ID.
        unset($_COOKIE[self::COOKIE_NAME]);
    }

    /** Queues a translated message for the next page. */
    public static function flash(string $type, string $message): void
    {
        $_SESSION[self::FLASH_KEY][] = ['type' => $type, 'message' => $message];
    }

    /**
     * Returns the queued messages and clears them, so each shows once.
     *
     * @return list<array{type: string, message: string}>
     */
    public static function takeFlash(): array
    {
        $messages = self::get(self::FLASH_KEY, []);
        self::remove(self::FLASH_KEY);

        return $messages;
    }

    /**
     * Flags shared by every cookie the app sets. SameSite is Lax, not Strict,
     * so a link in an email opens with the user still logged in.
     *
     * @return array{path: string, secure: bool, httponly: bool, samesite: string}
     */
    public static function cookieOptions(): array
    {
        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        return [
            'path'     => parse_url(BASE_URL, PHP_URL_PATH) ?: '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ];
    }
}
