<?php
/**
 * The current user, the route access check, login and logout, and the
 * ownership helpers (S1-BE-7, FR2, Role checks, Section 9.6).
 *
 * public/index.php calls init() once per request, after Session::start().
 */
final class Auth
{
    /** Who may call a route, besides a role or a list of roles (Section 16). */
    public const ALL = 'all';
    public const GUEST = 'guest';
    public const LOGGED_IN = 'logged_in';

    /** Results of attempt(). */
    public const LOGIN_OK = 'ok';
    public const LOGIN_FAILED = 'failed';
    public const LOGIN_SUSPENDED = 'suspended';

    private const SESSION_KEY = 'user_id';

    /**
     * A bcrypt hash of a random value nobody knows, made with
     * User::PASSWORD_ALGO and User::PASSWORD_OPTIONS like every real hash. An
     * unknown email is checked against it, so a login takes as long as with
     * a real account and the timing doesn't reveal which emails are
     * registered. A hash carries its own cost, so it is written out here; if
     * PASSWORD_OPTIONS changes, make a new one with those options.
     */
    private const DUMMY_HASH = '$2y$12$qzBmQO1T1VMEHc8/.3mF6.AUXAmS5yK9UehcyEZIoFLyhgtd5O2C6';

    /** @var array<string, mixed>|null null for a guest */
    private static ?array $user = null;

    private static bool $wasSuspended = false;

    /** The current user's student_id or company_id, read on first use. */
    private static ?int $profileId = null;

    private static bool $profileLoaded = false;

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

    /**
     * Checks an email and password and logs the user in when both are right
     * (FR2). The Suspended message comes only after a correct password, so
     * it never tells a stranger that an email has an account (D-Q5).
     *
     * @param string $email already lowercase (Validator)
     * @return string LOGIN_OK, LOGIN_FAILED or LOGIN_SUSPENDED
     */
    public static function attempt(string $email, string $password): string
    {
        $account = (new User())->findForLogin($email);
        $passwordMatches = password_verify($password, $account['password_hash'] ?? self::DUMMY_HASH);

        if ($account === null || !$passwordMatches) {
            return self::LOGIN_FAILED;
        }

        if ((int) $account['is_active'] !== 1) {
            return self::LOGIN_SUSPENDED;
        }

        self::login((int) $account['user_id']);

        return self::LOGIN_OK;
    }

    /**
     * Ends the session completely (Section 9.5) and starts an empty one, so
     * the next page can show a flash message.
     */
    public static function logout(): void
    {
        Session::destroy();
        Session::start();
        self::forget();
    }

    /** The logged-in user's ID, or null for a guest. */
    public static function id(): ?int
    {
        return self::$user === null ? null : (int) self::$user['user_id'];
    }

    /** The logged-in user's role (a User::ROLE_* value), or null for a guest. */
    public static function role(): ?string
    {
        return self::$user['role'] ?? null;
    }

    /**
     * The logged-in student's student_id, or null for anyone else.
     * Controllers compare it with a row's student_id (Section 9.6).
     */
    public static function studentId(): ?int
    {
        return self::profileId(User::ROLE_STUDENT);
    }

    /**
     * The logged-in company's company_id, or null for anyone else.
     * Controllers compare it with a row's company_id (Section 9.6).
     */
    public static function companyId(): ?int
    {
        return self::profileId(User::ROLE_COMPANY);
    }

    /**
     * Logs a user in without a password check: after attempt() has checked
     * it, or right after registration (FR1). A new session ID first, so an ID
     * known before login is useless afterwards (Section 9.5); it also renews
     * the CSRF token.
     *
     * Never pass an ID taken from the request ($_GET, $_POST, a cookie or the
     * URL): that would log anyone in as any user. Only an ID the server has
     * just verified or created is safe.
     */
    public static function login(int $userId): void
    {
        Session::regenerate();
        Session::set(self::SESSION_KEY, $userId);

        self::forget();
        self::$user = (new User())->findById($userId);
    }

    /** Clears what this request knows about the user. */
    private static function forget(): void
    {
        self::$user = null;
        self::$profileId = null;
        self::$profileLoaded = false;
    }

    private static function profileId(string $role): ?int
    {
        if (self::role() !== $role) {
            return null;
        }

        if (!self::$profileLoaded) {
            $profiles = $role === User::ROLE_STUDENT ? new Student() : new Company();
            self::$profileId = $profiles->findIdByUserId(self::id());
            self::$profileLoaded = true;
        }

        return self::$profileId;
    }
}
