<?php
/**
 * CSRF protection (S1-SEC-5, Section 9.4).
 *
 * One token per session. Forms send it in a hidden field, Fetch sends it in
 * the X-CSRF-Token header (Section 16).
 */
final class Csrf
{
    public const FIELD = 'csrf_token';

    /** How PHP exposes the X-CSRF-Token header. */
    private const HEADER = 'HTTP_X_CSRF_TOKEN';

    private const SESSION_KEY = 'csrf_token';

    /** Static only: there is never a Csrf object. */
    private function __construct()
    {
    }

    public static function token(): string
    {
        $token = Session::get(self::SESSION_KEY);

        if ($token === null) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    /** Whether the current request carries the session's token. */
    public static function verify(): bool
    {
        $expected = Session::get(self::SESSION_KEY);
        $given = $_POST[self::FIELD] ?? $_SERVER[self::HEADER] ?? null;

        return is_string($expected) && is_string($given) && hash_equals($expected, $given);
    }

    /** Drops the token; the next token() call creates a new one. */
    public static function rotate(): void
    {
        Session::remove(self::SESSION_KEY);
    }
}
