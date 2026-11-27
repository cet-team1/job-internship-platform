<?php
/**
 * Manage Companies (FR3, D-Q20): the admin views and edits each company's
 * profile in the Company Profile form, saved by the same code (FR4). Suspend,
 * activate and delete go through the company's user account in
 * AdminUserController (D-Q5b), so the lock-out and D-Q8 checks exist once.
 *
 * The router has already checked the role and the CSRF token of every POST.
 */
final class AdminCompanyController
{
    public function index(): void
    {
        $result = (new Company())->paginateAll($_GET['page'] ?? null);

        $companies = array_map(static fn (array $company): array => [
            'url'          => url("/admin/companies/{$company['company_id']}"),
            'company_name' => $company['company_name'],
            'city'         => trans("city.{$company['city']}"),
            'full_name'    => $company['full_name'],
            'email'        => $company['email'],
            'post_count'   => (int) $company['post_count'],
            'active'       => (int) $company['is_active'] === 1,
        ], $result['items']);

        View::render('admin/companies', [
            'title'      => trans('nav.manage_companies'),
            'companies'  => $companies,
            'pagination' => $result['pagination'],
        ]);
    }

    /** {id} is the company_id; an unknown one is a 404 (Section 16, Errors). */
    public function show(int $id): void
    {
        $this->showCompanyPage(self::findCompany($id));
    }

    /** The whole profile, logo included, like Company Profile (FR4). */
    public function update(int $id): void
    {
        $company = self::findCompany($id);
        $refused = CompanyController::saveProfile($id, (int) $company['user_id']);

        if ($refused !== null) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showCompanyPage($company, $refused['values'], $refused['errors'], 422);
            return;
        }

        flash(Session::FLASH_SUCCESS, trans('admin.saved'));
        redirect("/admin/companies/$id");
    }

    /**
     * Shows the company page without a redirect: the account's email,
     * status and actions, then the profile form.
     *
     * @param array<string, mixed>            $company a row of Company::findWithAccount()
     * @param array<string, string|null>|null $values  entered values, or null for the stored ones
     * @param array<string, string>           $errors  field name => message
     */
    private function showCompanyPage(array $company, ?array $values = null, array $errors = [], int $status = 200): void
    {
        $id = (int) $company['company_id'];
        $userId = (int) $company['user_id'];

        $values ??= array_intersect_key($company, CompanyController::PROFILE_FIELDS);

        http_response_code($status);
        View::render('admin/company', [
            'title'   => $company['company_name'],
            'scripts' => ['validation'],
            'company' => [
                'user_id'     => $userId,
                'email'       => $company['email'],
                'active'      => (int) $company['is_active'] === 1,
                'account_url' => url("/admin/users/$userId"),
            ],
            'form'    => CompanyController::formData("/admin/companies/$id", $company, $values, $errors),
        ]);
    }

    /**
     * @return array<string, mixed> a row of Company::findWithAccount()
     */
    private static function findCompany(int $id): array
    {
        return (new Company())->findWithAccount($id) ?? abort(404);
    }
}
