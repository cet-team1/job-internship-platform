<?php
/**
 * Registration (FR1), login and logout (FR2).
 *
 * The router has already checked who may call each method and the CSRF
 * token of every POST.
 */
class AuthController
{
    /** The login form's fields, for Validator::check() and clientRules(). */
    private const LOGIN_FIELDS = [
        'email'    => 'users.email',
        'password' => ['required' => true, 'type' => 'current_password'],
    ];

    /**
     * The registration forms' fields per role, in the order of the form
     * (Registration). A company's full_name is its contact person. The rest
     * of each profile is filled in later (FR4). The admin's Add user uses the
     * same lists (Admin users); an admin account has a student's fields and
     * no profile, and only the admin can create one (D-Q10).
     */
    public const REGISTER_FIELDS = [
        User::ROLE_STUDENT => [
            'full_name'        => 'users.full_name',
            'email'            => 'users.email',
            'phone'            => 'users.phone',
            'password'         => 'users.password',
            'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
        ],
        User::ROLE_COMPANY => [
            'full_name'        => 'users.full_name',
            'company_name'     => 'companies.company_name',
            'city'             => 'companies.city',
            'email'            => 'users.email',
            'phone'            => 'users.phone',
            'password'         => 'users.password',
            'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
        ],
        User::ROLE_ADMIN => [
            'full_name'        => 'users.full_name',
            'email'            => 'users.email',
            'phone'            => 'users.phone',
            'password'         => 'users.password',
            'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
        ],
    ];

    /** The choice between a student and a company account. */
    public function register(): void
    {
        View::render('auth/register', ['title' => trans('nav.register')]);
    }

    public function registerStudentForm(): void
    {
        $this->showRegister(User::ROLE_STUDENT);
    }

    public function registerStudent(): void
    {
        $this->storeAccount(User::ROLE_STUDENT);
    }

    public function registerCompanyForm(): void
    {
        $this->showRegister(User::ROLE_COMPANY);
    }

    public function registerCompany(): void
    {
        $this->storeAccount(User::ROLE_COMPANY);
    }

    public function loginForm(): void
    {
        $this->showLogin();
    }

    public function login(): void
    {
        $validator = Validator::check($_POST, self::LOGIN_FIELDS);
        $values = $validator->values();

        // The password is never sent back to the form.
        $shown = ['email' => $values['email']];

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showLogin($shown, $validator->errors(), 422);
            return;
        }

        $result = Auth::attempt($values['email'], $values['password']);

        if ($result === Auth::LOGIN_OK) {
            flash(Session::FLASH_SUCCESS, trans('auth.logged_in'));
            redirect(Auth::dashboardPath());
        }

        // One message for an unknown email and a wrong password, so the form
        // doesn't tell which emails have an account.
        flash(Session::FLASH_ERROR, trans($result === Auth::LOGIN_SUSPENDED ? 'auth.suspended' : 'auth.login_failed'));
        $this->showLogin($shown, status: 422);
    }

    public function logout(): void
    {
        Auth::logout();
        flash(Session::FLASH_SUCCESS, trans('auth.logged_out'));
        redirect('/login');
    }

    /**
     * Checks a registration form, creates the account and its profile in one
     * transaction and logs the new user in, so they land on their dashboard
     * like after a login (FR1, FR2). The password must follow D-Q13
     * (S1-BE-8) and is stored only as a hash (S1-SEC-3).
     */
    private function storeAccount(string $role): void
    {
        $result = self::createAccount($role, $_POST);

        if ($result['user_id'] !== null) {
            // After the transaction: a mail failure never undoes the account
            // (FR11, Section 8).
            Mailer::welcome($result['values']['email'], $result['values']['full_name']);
            Auth::login($result['user_id']);
            flash(Session::FLASH_SUCCESS, trans('auth.registered'));
            redirect(Auth::dashboardPath());
        }

        flash(Session::FLASH_ERROR, trans('common.fix_errors'));
        $this->showRegister($role, $result['values'], $result['errors'], 422);
    }

    /**
     * Checks a registration form of one role and creates the account and its
     * profile in one transaction. Shared by registration and the admin's Add
     * user (Admin users), which each send their own welcome email.
     *
     * @param string               $role  a key of REGISTER_FIELDS
     * @param array<string, mixed> $input usually $_POST
     * @return array{user_id: ?int, values: array<string, string|null>, errors: array<string, string>}
     *     user_id is null when the form was refused; values never hold the passwords
     */
    public static function createAccount(string $role, array $input): array
    {
        $validator = Validator::check($input, self::REGISTER_FIELDS[$role], ['city' => cities()]);
        $values = $validator->values();
        $users = new User();
        $userId = null;

        // Shown with the other field errors, not after them.
        if ($values['email'] !== null && !isset($validator->errors()['email']) && $users->emailExists($values['email'])) {
            $validator->addError('email', 'auth.email_taken');
        }

        if ($validator->passes()) {
            $profile = $role === User::ROLE_COMPANY
                ? ['company_name' => $values['company_name'], 'city' => $values['city']]
                : [];

            $userId = $users->create($role, $values['full_name'], $values['email'], $values['phone'], $values['password'], $profile);

            if ($userId === null) {
                // Registered by another request since the check above.
                $validator->addError('email', 'auth.email_taken');
            }
        }

        // The passwords are never sent back to the form.
        unset($values['password'], $values['password_confirm']);

        return ['user_id' => $userId, 'values' => $values, 'errors' => $validator->errors()];
    }

    /**
     * Shows a registration form without a redirect, like showLogin().
     *
     * @param array<string, string|null> $values entered values, never the passwords
     * @param array<string, string>      $errors field name => message
     */
    private function showRegister(string $role, array $values = [], array $errors = [], int $status = 200): void
    {
        $fields = self::REGISTER_FIELDS[$role];

        $cityOptions = [];
        foreach (cities() as $city) {
            $cityOptions[$city] = trans("city.$city");
        }

        http_response_code($status);
        View::render("auth/register-$role", [
            'title'   => trans("auth.register_{$role}_title"),
            'scripts' => ['validation'],
            'fields'  => $fields,
            'rules'   => Validator::clientRules($fields),
            'values'  => $values,
            'errors'  => $errors,
            'cities'  => $cityOptions,
        ]);
    }

    /**
     * Shows the form without a redirect; the layout prints the queued flash
     * messages of this same request.
     *
     * @param array<string, string|null> $values entered values, never the password
     * @param array<string, string>      $errors field name => message
     */
    private function showLogin(array $values = [], array $errors = [], int $status = 200): void
    {
        http_response_code($status);
        View::render('auth/login', [
            'title'   => trans('auth.login_title'),
            'scripts' => ['validation'],
            'fields'  => self::LOGIN_FIELDS,
            'rules'   => Validator::clientRules(self::LOGIN_FIELDS),
            'values'  => $values,
            'errors'  => $errors,
        ]);
    }
}
