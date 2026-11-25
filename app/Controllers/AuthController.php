<?php
/**
 * Login and logout (FR2). Registration (FR1) is added in #8.
 *
 * The router has already checked who may call each method and the CSRF
 * token of every POST.
 */
class AuthController
{
    public function loginForm(): void
    {
        $this->showLogin();
    }

    public function login(): void
    {
        $validator = Validator::check($_POST, [
            'email'    => 'users.email',
            'password' => ['required' => true, 'type' => 'current_password'],
        ]);
        $values = $validator->values();

        // The password is never sent back to the form.
        $shown = ['email' => $values['email']];

        if (!$validator->passes()) {
            $this->showLogin($shown, $validator->errors(), status: 422);
            return;
        }

        $result = Auth::attempt($values['email'], $values['password']);

        if ($result === Auth::LOGIN_OK) {
            flash(Session::FLASH_SUCCESS, trans('auth.logged_in'));
            redirect(Auth::dashboardPath());
        }

        // One message for an unknown email and a wrong password, so the form
        // doesn't tell which emails have an account.
        $message = trans($result === Auth::LOGIN_SUSPENDED ? 'auth.suspended' : 'auth.login_failed');
        $this->showLogin($shown, error: $message, status: 422);
    }

    public function logout(): void
    {
        Auth::logout();
        flash(Session::FLASH_SUCCESS, trans('auth.logged_out'));
        redirect('/login');
    }

    /**
     * @param array<string, string|null> $values entered values, never the password
     * @param array<string, string>      $errors field name => message
     * @param string|null                $error  message for the whole form
     */
    private function showLogin(array $values = [], array $errors = [], ?string $error = null, int $status = 200): void
    {
        http_response_code($status);
        View::render('auth/login', [
            'title'  => trans('auth.login_title'),
            'values' => $values,
            'errors' => $errors,
            'error'  => $error,
        ]);
    }
}
