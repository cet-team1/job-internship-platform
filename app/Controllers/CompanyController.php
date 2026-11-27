<?php
/**
 * The company's own pages: the Company dashboard (Pages). Company Profile
 * (FR4) joins this controller with #17.
 *
 * The router has already checked the role; the company ID comes from the
 * session (Section 9.6).
 */
final class CompanyController
{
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

        // A link is shown only once its page exists (Unbuilt pages): Company
        // Profile comes with #17.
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
}
