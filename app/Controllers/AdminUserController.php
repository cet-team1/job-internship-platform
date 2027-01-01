<?php
/**
 * Manage Users (FR3, S1-BE-6): the admin adds accounts of any role (D-Q10),
 * views and edits them with an optional new password (Passwords), and
 * suspends, activates (D-Q5b) and deletes them under the Section 6 deletion
 * rules (D-Q8) and the lock-out rule. Manage Companies sends its suspend,
 * activate and delete buttons here too, so these checks exist once.
 *
 * The router has already checked the role and the CSRF token of every POST.
 */
final class AdminUserController
{
    /**
     * The account form's fields (FR3). The role is shown, never edited
     * (Admin users); an empty new password keeps the current one.
     */
    private const ACCOUNT_FIELDS = [
        'full_name'        => 'users.full_name',
        'email'            => 'users.email',
        'phone'            => 'users.phone',
        'password'         => ['field' => 'users.password', 'required' => false],
        'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
    ];

    /**
     * The value of the hidden "from" field on the admin's company page: its
     * account buttons return there instead of to the user page.
     */
    public const FROM_COMPANY = 'company';

    /** The list, optionally of one role (?role=). */
    public function index(): void
    {
        $role = self::roleOrNull($_GET['role'] ?? null);
        $result = (new User())->paginateAll($role, $_GET['page'] ?? null);

        $users = array_map(static fn (array $user): array => [
            'url'          => url("/admin/users/{$user['user_id']}"),
            'full_name'    => $user['full_name'],
            'company_name' => $user['company_name'],
            'email'        => $user['email'],
            'role'         => trans("admin.role.{$user['role']}"),
            'active'       => (int) $user['is_active'] === 1,
            'created'      => formatDate($user['created_at']),
        ], $result['items']);

        View::render('admin/users', [
            'title'      => trans('nav.manage_users'),
            'role'       => $role,
            'roles'      => self::roleOptions(),
            'users'      => $users,
            'pagination' => $result['pagination'],
        ]);
    }

    /**
     * Add user: first the choice of role, then that role's registration
     * fields at ?role= (Admin users). An unknown role shows the choice.
     */
    public function create(): void
    {
        $role = self::roleOrNull($_GET['role'] ?? null);

        if ($role === null) {
            View::render('admin/user-roles', ['title' => trans('admin.users.add')]);
            return;
        }

        $this->showCreateForm($role);
    }

    /**
     * Creates the account and its profile through the registration code and
     * sends the welcome email without the password (Admin welcome). The
     * admin stays logged in as themselves.
     */
    public function store(): void
    {
        $role = self::roleOrNull($_POST['role'] ?? null);

        if ($role === null) {
            flash(Session::FLASH_ERROR, trans('validation.option'));
            redirect('/admin/users/create');
        }

        $result = AuthController::createAccount($role, $_POST);

        if ($result['user_id'] === null) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showCreateForm($role, $result['values'], $result['errors'], 422);
            return;
        }

        // After the transaction: a mail failure never undoes the account (FR11).
        Mailer::welcome($result['values']['email'], $result['values']['full_name'], true);
        flash(Session::FLASH_SUCCESS, trans('admin.users.created'));
        redirect("/admin/users/{$result['user_id']}");
    }

    public function show(int $id): void
    {
        $this->showUserPage(self::findUser($id));
    }

    /**
     * Saves the account: name, email (lowercase, unique) and phone, and a new
     * password under D-Q13 if one was entered. A new password ends the
     * account's open sessions on their next request; an admin who changes
     * their own keeps this one (Password sessions).
     */
    public function update(int $id): void
    {
        $user = self::findUser($id);
        $validator = Validator::check($_POST, self::ACCOUNT_FIELDS);
        $values = $validator->values();
        $users = new User();

        // Shown with the other field errors, not after them.
        if ($values['email'] !== null && !isset($validator->errors()['email']) && $users->emailExists($values['email'], $id)) {
            $validator->addError('email', 'auth.email_taken');
        }

        if ($validator->passes()) {
            if ($users->updateAccount($id, $values['full_name'], $values['email'], $values['phone'], $values['password'])) {
                // Keeps this session (Password sessions). If another admin has
                // replaced the password since, the login fails and the session
                // ends on its next request.
                if ($id === Auth::id() && $values['password'] !== null) {
                    Auth::attempt($values['email'], $values['password']);
                }

                flash(Session::FLASH_SUCCESS, trans('admin.saved'));
                redirect("/admin/users/$id");
            }

            // Taken by another request since the check above.
            $validator->addError('email', 'auth.email_taken');
        }

        // The passwords are never sent back to the form.
        unset($values['password'], $values['password_confirm']);

        flash(Session::FLASH_ERROR, trans('common.fix_errors'));
        $this->showUserPage($user, $values, $validator->errors(), 422);
    }

    /**
     * D-Q5: a Suspended user can't log in, and an open session ends on its
     * next request (Auth). A Suspended company's posts behave as Closed
     * (Suspended company). Suspending again changes nothing.
     */
    public function suspend(int $id): void
    {
        $user = self::findUser($id);

        if ($id === Auth::id()) {
            flash(Session::FLASH_ERROR, trans('admin.users.self'));
        } elseif (!(new User())->setActive($id, false)) {
            flash(Session::FLASH_ERROR, trans('admin.users.last_admin'));
        } else {
            flash(Session::FLASH_SUCCESS, trans('admin.users.suspended'));
        }

        redirect(self::returnPath($user));
    }

    /** D-Q5b: lifts a suspension; a company's posts come back as they were. */
    public function activate(int $id): void
    {
        $user = self::findUser($id);

        (new User())->setActive($id, true);
        flash(Session::FLASH_SUCCESS, trans('admin.users.activated'));
        redirect(self::returnPath($user));
    }

    /**
     * Deletes an account under D-Q8: a student with applications or a
     * company with posts is suspended instead. The files of the deleted
     * profile go after the database change (File cleanup).
     */
    public function delete(int $id): void
    {
        $user = self::findUser($id);

        if ($id === Auth::id()) {
            flash(Session::FLASH_ERROR, trans('admin.users.self'));
            redirect(self::returnPath($user));
        }

        $refusal = self::deleteRefusal($user['role']);

        // The model refuses again what arrived since the check, and the last
        // active admin.
        $files = self::isDeleteBlocked($user) ? null : (new User())->delete($id);

        if ($files === null) {
            flash(Session::FLASH_ERROR, trans($refusal));
            redirect(self::returnPath($user));
        }

        foreach ($files['cvs'] as $storedName) {
            Upload::delete(Upload::CV, $storedName);
        }
        Upload::delete(Upload::LOGO, $files['logo']);

        flash(Session::FLASH_SUCCESS, trans('admin.users.deleted'));
        redirect(self::isFromCompany($user) ? '/admin/companies' : '/admin/users');
    }

    /**
     * Shows the role's create form without a redirect; the layout prints the
     * queued flash messages of this same request.
     *
     * @param array<string, string|null> $values entered values, never the passwords
     * @param array<string, string>      $errors field name => message
     */
    private function showCreateForm(string $role, array $values = [], array $errors = [], int $status = 200): void
    {
        $fields = AuthController::REGISTER_FIELDS[$role];

        $cityOptions = [];
        foreach (cities() as $city) {
            $cityOptions[$city] = trans("city.$city");
        }

        http_response_code($status);
        View::render('admin/user-create', [
            'title'   => trans("admin.users.add_$role"),
            'scripts' => ['validation'],
            'role'    => $role,
            'fields'  => $fields,
            'rules'   => Validator::clientRules($fields),
            'values'  => $values,
            'errors'  => $errors,
            'cities'  => $cityOptions,
        ]);
    }

    /**
     * Shows the user page without a redirect: the account's details, its
     * actions and the edit form.
     *
     * @param array<string, mixed>            $user   a row of User::findById()
     * @param array<string, string|null>|null $values entered values, or null for the stored ones
     * @param array<string, string>           $errors field name => message
     */
    private function showUserPage(array $user, ?array $values = null, array $errors = [], int $status = 200): void
    {
        $id = (int) $user['user_id'];
        $values ??= ['full_name' => $user['full_name'], 'email' => $user['email'], 'phone' => $user['phone']];

        $profile = null;
        $companyUrl = null;

        if ($user['role'] === User::ROLE_STUDENT) {
            $studentId = (new Student())->findIdByUserId($id);
            $profile = $studentId === null ? null : (new Student())->findById($studentId);
        } elseif ($user['role'] === User::ROLE_COMPANY) {
            $companyId = (new Company())->findIdByUserId($id);

            // A link only once the page exists (Unbuilt pages).
            if ($companyId !== null && Router::isBuilt("/admin/companies/$companyId")) {
                $companyUrl = url("/admin/companies/$companyId");
            }
        }

        http_response_code($status);
        View::render('admin/user', [
            'title'      => $user['full_name'],
            'scripts'    => ['validation'],
            'user'       => [
                'id'         => $id,
                'role'       => $user['role'],
                'role_label' => trans("admin.role.{$user['role']}"),
                'email'      => $user['email'],
                'active'     => (int) $user['is_active'] === 1,
                'created'    => formatDate($user['created_at']),
                'is_self'    => $id === Auth::id(),
            ],
            'profile'    => $profile,
            'companyUrl' => $companyUrl,
            'fields'     => self::ACCOUNT_FIELDS,
            'rules'      => Validator::clientRules(self::ACCOUNT_FIELDS),
            'values'     => $values,
            'errors'     => $errors,
        ]);
    }

    /**
     * The account, or a 404 for an unknown ID (Section 16, Errors).
     *
     * @return array<string, mixed> a row of User::findById()
     */
    private static function findUser(int $id): array
    {
        return (new User())->findById($id) ?? abort(404);
    }

    /** The checks before a delete (D-Q8): Application and Post own their tables. */
    private static function isDeleteBlocked(array $user): bool
    {
        $userId = (int) $user['user_id'];

        if ($user['role'] === User::ROLE_STUDENT) {
            $studentId = (new Student())->findIdByUserId($userId);

            return $studentId !== null && (new Application())->existsForStudent($studentId);
        }

        if ($user['role'] === User::ROLE_COMPANY) {
            $companyId = (new Company())->findIdByUserId($userId);

            return $companyId !== null && (new Post())->existsForCompany($companyId);
        }

        return false;
    }

    /** Why a delete of this role is refused: what to do instead (D-Q8, lock-out rule). */
    private static function deleteRefusal(string $role): string
    {
        return match ($role) {
            User::ROLE_STUDENT => 'admin.users.has_applications',
            User::ROLE_COMPANY => 'admin.users.has_posts',
            default            => 'admin.users.last_admin',
        };
    }

    /** Whether the action was sent from the admin's page of this company. */
    private static function isFromCompany(array $user): bool
    {
        return ($_POST['from'] ?? null) === self::FROM_COMPANY && $user['role'] === User::ROLE_COMPANY;
    }

    /**
     * Where a suspend, activate or refused delete returns to: the company
     * page it was sent from, otherwise the user page.
     */
    private static function returnPath(array $user): string
    {
        if (self::isFromCompany($user)) {
            $companyId = (new Company())->findIdByUserId((int) $user['user_id']);

            if ($companyId !== null) {
                return "/admin/companies/$companyId";
            }
        }

        return "/admin/users/{$user['user_id']}";
    }

    /** A role from the request, or null when it is missing or unknown. */
    private static function roleOrNull(mixed $value): ?string
    {
        return is_string($value) && in_array($value, User::ROLES, true) ? $value : null;
    }

    /** @return array<string, string> role => translated name, for the filter */
    private static function roleOptions(): array
    {
        $options = [];
        foreach (User::ROLES as $role) {
            $options[$role] = trans("admin.role.$role");
        }

        return $options;
    }
}
