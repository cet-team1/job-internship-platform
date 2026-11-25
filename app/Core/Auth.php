<?php
/**
 * The current user and the route access check (S1-BE-7, FR2, Role checks).
 *
 * public/index.php calls init() once per request, after Session::start().
 */
final class Auth
{
    /** Who may call a route, besides a role or a list of roles (Section 16). */
    public const ALL = 'all';
    public const GUEST = 'guest';
    public const LOGGED_IN = 'logged_in';

    private const SESSION_KEY = 'user_id';

    /** @var array<string, mixed>|null null for a guest */
    private static ?array $user = null;

    private static bool $wasSuspended = false;

    /** Static only: there is never an Auth object. */
    private function __construct()
    {
    }

    /**
     * Loads the user from the database on every request, so a suspension, a
     * deletion or an edit counts at once. The session of a Suspended or
     * deleted user ends here (D-Q5).
     */
    public static function init(): void
    {
        $userId = Session::get(self::SESSION_KEY);

        if ($userId === null) {
            return;
        }

        $user = (new User())->findById($userId);

        if ($user !== null && (int) $user['is_active'] === 1) {
            self::$user = $user;
            return;
        }

        self::$wasSuspended = $user !== null;

        // A new session, so the next page can show a flash message.
        Session::destroy();
        Session::start();
    }

    /**
     * The row of the logged-in user, without password_hash.
     *
     * @return array<string, mixed>|null null for a guest
     */
    public static function user(): ?array
    {
        return self::$user;
    }

    /** Whether this request came in with the session of a Suspended user. */
    public static function wasSuspended(): bool
    {
        return self::$wasSuspended;
    }

    /**
     * Whether the current user may call a route. An unknown value allows
     * nobody.
     *
     * @param string|list<string> $access ALL, GUEST, LOGGED_IN, a role or a
     *                                    list of roles
     */
    public static function allows(string|array $access): bool
    {
        return match ($access) {
            self::ALL       => true,
            self::GUEST     => self::$user === null,
            self::LOGGED_IN => self::$user !== null,
            default         => self::$user !== null
                && in_array(self::$user['role'], (array) $access, true),
        };
    }

    /**
     * The dashboard of the logged-in user (Login landing). Every role's URL
     * prefix is the role's name (Section 16).
     */
    public static function dashboardPath(): string
    {
        if (self::$user === null) {
            throw new LogicException('A guest has no dashboard.');
        }

        return '/' . self::$user['role'];
    }
}
