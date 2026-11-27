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
    private const PROFILE_FIELDS = [
        'company_name' => 'companies.company_name',
        'city'         => 'companies.city',
        'website'      => 'companies.website',
        'description'  => 'companies.description',
        'full_name'    => 'users.full_name',
        'phone'        => 'users.phone',
    ];

    /** The profile form's file field: an empty one keeps the current logo. */
    private const LOGO_FILES = [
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

    /**
     * Saves the profile and, if one was chosen, a new logo (FR4, D-Q14). A
     * wrong field or logo refuses the whole form. The new logo is stored
     * before the database change and the old one deleted after it (File
     * cleanup).
     */
    public function updateProfile(): void
    {
        $validator = Validator::check($_POST, self::PROFILE_FIELDS, ['city' => cities()]);

        $file = $_FILES['logo'] ?? null;
        $hasLogo = is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $logoError = $hasLogo ? Upload::validate(Upload::LOGO, $file) : null;

        if (!$validator->passes() || $logoError !== null) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            self::showProfilePage($validator->values(), $validator->errors(), $logoError, 422);
            return;
        }

        $logo = $hasLogo ? Upload::store(Upload::LOGO, $file) : null;

        try {
            $oldLogo = (new Company())->updateProfile(
                CompanyPostController::companyId(),
                Auth::id(),
                $validator->values(),
                $logo
            );
        } catch (Throwable $exception) {
            // No row points to the new file, so nothing would ever delete it.
            Upload::delete(Upload::LOGO, $logo);
            throw $exception;
        }

        Upload::delete(Upload::LOGO, $oldLogo);
        flash(Session::FLASH_SUCCESS, trans('company.profile.updated'));
        redirect('/company/profile');
    }

    /**
     * Shows Company Profile without a redirect; the layout prints the queued
     * flash messages of this same request. The logo preview is always the
     * stored one: a refused file was never saved.
     *
     * @param array<string, string|null>|null $values entered values, or null for the stored ones
     * @param array<string, string>           $errors field name => message
     * @param string|null                     $logoError message of a refused logo
     */
    private static function showProfilePage(
        ?array $values = null,
        array $errors = [],
        ?string $logoError = null,
        int $status = 200
    ): void {
        $profile = (new Company())->findById(CompanyPostController::companyId()) ?? abort(403);

        if ($values === null) {
            $user = Auth::user();
            $values = ['full_name' => $user['full_name'], 'phone' => $user['phone']] + $profile;
        }

        $cityOptions = [];
        foreach (cities() as $city) {
            $cityOptions[$city] = trans("city.$city");
        }

        http_response_code($status);
        View::render('company/profile', [
            'title'     => trans('nav.company_profile'),
            'scripts'   => ['validation'],
            'fields'    => self::PROFILE_FIELDS,
            'logoFiles' => self::LOGO_FILES,
            'rules'     => Validator::clientRules(self::PROFILE_FIELDS, self::LOGO_FILES),
            'values'    => $values,
            'errors'    => $errors + ($logoError === null ? [] : ['logo' => $logoError]),
            'cities'    => $cityOptions,
            'logo'      => $profile['logo_path'] === null ? null : [
                'url' => Upload::logoUrl($profile['logo_path']),
                'alt' => trans('company.profile.logo_alt', ['company' => $profile['company_name']]),
            ],
        ]);
    }
}
