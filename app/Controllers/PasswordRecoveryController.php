<?php
/**
 * Password recovery (S1-BE-14): a user who forgot their password asks for a
 * link by email and chooses a new one with it.
 *
 * The router has already checked who may call each method and the CSRF
 * token of every POST.
 */
final class PasswordRecoveryController
{
    /** Each form's fields, for Validator::check() and clientRules(). */
    private const REQUEST_FIELDS = [
        'email' => 'users.email',
    ];

    private const NEW_PASSWORD_FIELDS = [
        'password'         => 'users.password',
        'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
    ];

    public function requestForm(): void
    {
        $this->showRequestForm();
    }

    /**
     * Sends the link. Every valid email gets the same answer, so the form
     * itself doesn't tell which emails have an account (Password recovery).
     */
    public function request(): void
    {
        $validator = Validator::check($_POST, self::REQUEST_FIELDS);

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showRequestForm($validator->values(), $validator->errors(), 422);
            return;
        }

        $link = (new PasswordRecovery())->request($validator->values()['email']);

        if ($link !== null) {
            // After the database change; a mail failure never shows (Section 8).
            Mailer::passwordRecovery($link['email'], $link['full_name'], $link['token']);
        }

        flash(Session::FLASH_SUCCESS, trans('auth.recovery_requested'));
        redirect('/login');
    }

    /** The page the emailed link opens. */
    public function newPasswordForm(): void
    {
        $this->showNewPasswordForm(self::tokenOrRefuse());
    }

    /**
     * Saves the new password (D-Q13) and uses up the link. The old password
     * is allowed. This browser's session ends too, whoever was logged in.
     */
    public function saveNewPassword(): void
    {
        $token = self::tokenOrRefuse();
        $validator = Validator::check($_POST, self::NEW_PASSWORD_FIELDS);

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showNewPasswordForm($token, $validator->errors(), 422);
            return;
        }

        if (!(new PasswordRecovery())->complete($token, $validator->values()['password'])) {
            // Used, replaced or expired since the check above.
            self::refuseLink();
        }

        Auth::logout();
        flash(Session::FLASH_SUCCESS, trans('auth.new_password_saved'));
        redirect('/login');
    }

    /** The token of the link, or the same refusal for every link that doesn't work. */
    private static function tokenOrRefuse(): string
    {
        $token = $_GET['token'] ?? null;

        if (!is_string($token) || !(new PasswordRecovery())->isUsable($token)) {
            self::refuseLink();
        }

        return $token;
    }

    /**
     * To the form that sends a new link. That page is for guests, so the
     * router sends a logged-in visitor on to their dashboard, which shows the
     * message.
     */
    private static function refuseLink(): never
    {
        flash(Session::FLASH_ERROR, trans('auth.recovery_invalid'));
        redirect('/forgot-password');
    }

    /**
     * Shows the form without a redirect; the layout prints the queued flash
     * messages of this same request.
     *
     * @param array<string, string|null> $values entered values
     * @param array<string, string>      $errors field name => message
     */
    private function showRequestForm(array $values = [], array $errors = [], int $status = 200): void
    {
        http_response_code($status);
        View::render('auth/forgot-password', [
            'title'   => trans('auth.recovery_title'),
            'scripts' => ['validation'],
            'fields'  => self::REQUEST_FIELDS,
            'rules'   => Validator::clientRules(self::REQUEST_FIELDS),
            'values'  => $values,
            'errors'  => $errors,
        ]);
    }

    /** @param array<string, string> $errors field name => message */
    private function showNewPasswordForm(string $token, array $errors = [], int $status = 200): void
    {
        http_response_code($status);
        // The address holds the token: the browser must not pass it on.
        header('Referrer-Policy: no-referrer');
        View::render('auth/new-password', [
            'title'   => trans('auth.new_password_title'),
            'scripts' => ['validation'],
            'token'   => $token,
            'fields'  => self::NEW_PASSWORD_FIELDS,
            'rules'   => Validator::clientRules(self::NEW_PASSWORD_FIELDS),
            'errors'  => $errors,
        ]);
    }
}
