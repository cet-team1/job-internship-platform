<?php
/**
 * The company's own pages: the Company dashboard (Pages) and Company Profile
 * with the logo (FR4, D-Q14).
 *
 * The router has already checked the role and the CSRF token of every POST;
 * the company ID comes from the session (Section 9.6).
 */
final class CompanyController
{
    /**
     * The profile form's fields, in the order of the form (FR4). full_name
     * is the contact person's (Registration); the email is not edited here.
     */
    public const PROFILE_FIELDS = [
        'company_name' => 'companies.company_name',
        'city'         => 'companies.city',
        'website'      => 'companies.website',
        'description'  => 'companies.description',
        'full_name'    => 'users.full_name',
        'phone'        => 'users.phone',
    ];

    /** The profile form's file field: an empty one keeps the current logo. */
    public const LOGO_FILES = [
        'logo' => ['kind' => Upload::LOGO, 'required' => false],
    ];

    /** How many applicants the dashboard lists (Pages). */
    private const DASHBOARD_LATEST = 5;

    /**
     * Company dashboard (Pages): the number of Open and Closed posts and of
     * applications per status, the latest applicants and links. Counts and
     * links only.
     */
    public function dashboard(): void
    {
        $companyId = CompanyPostController::companyId();
        $applications = new Application();

        // A link is shown only once its page exists (Unbuilt pages).
        $links = array_values(array_filter([
            ['/company/posts', 'nav.manage_posts'],
            ['/company/applicants', 'nav.applicants'],
            ['/company/profile', 'nav.company_profile'],
        ], static fn (array $link): bool => Router::isBuilt($link[0])));

        View::render('company/dashboard', [
            'title'      => trans('nav.company_dashboard'),
            'postCounts' => (new Post())->countForCompany($companyId),
            'counts'     => $applications->countByStatus(companyId: $companyId),
            'applicants' => ApplicantController::present($applications->latestForCompany($companyId, self::DASHBOARD_LATEST)),
            'links'      => $links,
        ]);
    }

    public function profile(): void
    {
        self::showProfilePage();
    }

    public function updateProfile(): void
    {
        $refused = self::saveProfile(CompanyPostController::companyId(), Auth::id());

        if ($refused !== null) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            self::showProfilePage($refused['values'], $refused['errors'], 422);
            return;
        }

        flash(Session::FLASH_SUCCESS, trans('company.profile.updated'));
        redirect('/company/profile');
    }

    /**
     * Checks the profile form in $_POST and saves it with, if one was chosen,
     * a new logo (FR4, D-Q14). A wrong field or logo refuses the whole form.
     * The new logo is stored before the database change and the old one
     * deleted after it (File cleanup). Shared with the admin's company page
     * (FR3), so the profile is saved in one place.
     *
     * @param int $userId the company's account: its contact person's name and phone
     * @return array{values: array<string, string|null>, errors: array<string, string>}|null
     *     null when saved, otherwise the form to show again
     */
    public static function saveProfile(int $companyId, int $userId): ?array
    {
        $validator = Validator::check($_POST, self::PROFILE_FIELDS, ['city' => cities()]);

        $file = $_FILES['logo'] ?? null;
        $hasLogo = is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $logoError = $hasLogo ? Upload::validate(Upload::LOGO, $file) : null;

        if (!$validator->passes() || $logoError !== null) {
            return [
                'values' => $validator->values(),
                'errors' => $validator->errors() + ($logoError === null ? [] : ['logo' => $logoError]),
            ];
        }

        $logo = $hasLogo ? Upload::store(Upload::LOGO, $file) : null;

        try {
            $oldLogo = (new Company())->updateProfile($companyId, $userId, $validator->values(), $logo);
        } catch (Throwable $exception) {
            // No row points to the new file, so nothing would ever delete it.
            Upload::delete(Upload::LOGO, $logo);
            throw $exception;
        }

        Upload::delete(Upload::LOGO, $oldLogo);

        return null;
    }

    /**
     * The data of partials/company-form. The logo preview is always the
     * stored one: a refused file was never saved.
     *
     * @param string                     $action the form's URL path
     * @param array<string, mixed>       $profile a row of Company::findById() or findWithAccount()
     * @param array<string, string|null> $values  entered or stored values
     * @param array<string, string>      $errors  field name => message
     * @return array<string, mixed>
     */
    public static function formData(string $action, array $profile, array $values, array $errors): array
    {
        $cityOptions = [];
        foreach (cities() as $city) {
            $cityOptions[$city] = trans("city.$city");
        }

        return [
            'action'    => $action,
            'fields'    => self::PROFILE_FIELDS,
            'logoFiles' => self::LOGO_FILES,
            'rules'     => Validator::clientRules(self::PROFILE_FIELDS, self::LOGO_FILES),
            'values'    => $values,
            'errors'    => $errors,
            'cities'    => $cityOptions,
            'logo'      => $profile['logo_path'] === null ? null : [
                'url' => Upload::logoUrl($profile['logo_path']),
                'alt' => trans('company.profile.logo_alt', ['company' => $profile['company_name']]),
            ],
        ];
    }

    /**
     * Shows Company Profile without a redirect; the layout prints the queued
     * flash messages of this same request.
     *
     * @param array<string, string|null>|null $values entered values, or null for the stored ones
     * @param array<string, string>           $errors field name => message
     */
    private static function showProfilePage(?array $values = null, array $errors = [], int $status = 200): void
    {
        $profile = (new Company())->findById(CompanyPostController::companyId()) ?? abort(403);

        if ($values === null) {
            $user = Auth::user();
            $values = ['full_name' => $user['full_name'], 'phone' => $user['phone']] + $profile;
        }

        http_response_code($status);
        View::render('company/profile', [
            'title'   => trans('nav.company_profile'),
            'scripts' => ['validation'],
            'form'    => self::formData('/company/profile', $profile, $values, $errors),
        ]);
    }
}
