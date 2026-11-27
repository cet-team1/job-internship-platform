<?php
/**
 * Manage Applications (FR12, D-Q20, S1-BE-6): the admin views every
 * application, changes its status through the same API and code path as the
 * company (ApplicationController@updateStatus, D-Q6), and deletes it.
 *
 * The router has already checked the role and the CSRF token of every POST.
 */
final class AdminApplicationController
{
    public function index(): void
    {
        $result = (new Application())->paginateAll($_GET['page'] ?? null);

        $applications = array_map(static fn (array $row): array => [
            'url'          => url("/admin/applications/{$row['application_id']}"),
            'full_name'    => $row['full_name'],
            'title'        => $row['title'],
            'closed'       => (bool) $row['post_closed'],
            'company_name' => $row['company_name'],
            'applied'      => formatDate($row['applied_at']),
            'status'       => $row['status'],
        ], $result['items']);

        View::render('admin/applications', [
            'title'        => trans('nav.manage_applications'),
            'applications' => $applications,
            'pagination'   => $result['pagination'],
        ]);
    }

    /**
     * {id} is the application ID; an unknown one is a 404 (Section 16,
     * Errors). The same content as the company's applicant page (D-Q21), with
     * the company and Delete; no Timeline (Section 16).
     */
    public function show(int $id): void
    {
        $application = (new Application())->findById($id) ?? abort(404);

        View::render('admin/application', [
            'title'       => $application['full_name'],
            'scripts'     => ['api', 'status'],
            'application' => ApplicantController::details($application, url("/admin/posts/{$application['job_id']}")),
            'company'     => [
                'name' => $application['company_name'],
                'url'  => url("/admin/companies/{$application['company_id']}"),
            ],
            'deletePath'  => "/admin/applications/$id/delete",
            'statuses'    => Application::STATUSES,
        ]);
    }

    /**
     * Deletes the application and its Timeline (CASCADE). An unknown ID,
     * also one deleted since the page was opened, is a 404.
     */
    public function delete(int $id): void
    {
        if (!(new Application())->delete($id)) {
            abort(404);
        }

        flash(Session::FLASH_SUCCESS, trans('admin.applications.deleted'));
        redirect('/admin/applications');
    }
}
