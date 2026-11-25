<?php
/**
 * Login and logout (FR2). Registration (FR1) is added in #8.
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
