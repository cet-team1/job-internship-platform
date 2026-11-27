<?php
/**
 * View Applicants & Update Status (FR9, D-Q21): a company sees the
 * applications to its own posts and each applicant's full profile, CV and
 * cover letter. The status is changed on the applicant page through
 * ApplicationController@updateStatus (status.js).
 *
 * The router has already checked the role. Every post and application is
 * checked to be the company's own (Section 9.6); there is no browsing of
 * students who didn't apply.
 */
final class ApplicantController
{
    /** The list, optionally of one post (?post={id}, Section 16). */
    public function index(): void
    {
        $companyId = CompanyPostController::companyId();
        $postId = self::postFilter($companyId);
        $postTitles = (new Post())->titlesForCompany($companyId);
        $result = (new Application())->paginateForCompany($companyId, $postId, $_GET['page'] ?? null);

        View::render('company/applicants', [
            'title'      => trans('nav.applicants'),
            'postId'     => $postId,
            'posts'      => $postTitles,
            'applicants' => self::present($result['items']),
            'pagination' => $result['pagination'],
        ]);
    }

    /**
     * One applicant: {id} is the application ID. Unknown is 404, another
     * company's 403 (Section 16, Errors).
     */
    public function show(int $id): void
    {
        $application = (new Application())->findById($id) ?? abort(404);

        if ((int) $application['company_id'] !== CompanyPostController::companyId()) {
            abort(403);
        }

        View::render('company/applicant', [
            'title'       => $application['full_name'],
            'scripts'     => ['api', 'status'],
            'application' => self::details($application, url("/posts/{$application['job_id']}")),
            'statuses'    => Application::STATUSES,
        ]);
    }

    /**
     * One application as the applicant page and the admin's application
     * page (D-Q20) show it; the views escape it.
     *
     * @param array<string, mixed> $application a row of Application::findById()
     * @param string               $postUrl     where the post title links to
     * @return array<string, mixed>
     */
    public static function details(array $application, string $postUrl): array
    {
        return [
            'full_name'    => $application['full_name'],
            'email'        => $application['email'],
            'phone'        => $application['phone'],
            'university'   => $application['university'],
            'major'        => $application['major'],
            'skills'       => $application['skills'],
            'bio'          => $application['bio'],
            'title'        => $application['title'],
            'post_url'     => $postUrl,
            'closed'       => (bool) $application['post_closed'],
            'applied'      => formatDate($application['applied_at'], true),
            'status'       => $application['status'],
            'status_path'  => "/api/applications/{$application['application_id']}/status",
            'cv_name'      => $application['file_name'],
            'cv_url'       => url("/cvs/{$application['cv_id']}"),
            'cover_letter' => $application['cover_letter'],
        ];
    }

    /**
     * Application rows as the applicants table shows them (View Applicants,
     * Company dashboard); the view escapes them.
     *
     * @param list<array<string, mixed>> $rows rows of Application::paginateForCompany()
     * @return list<array<string, mixed>>
     */
    public static function present(array $rows): array
    {
        return array_map(static fn (array $row): array => [
            'url'       => url("/company/applicants/{$row['application_id']}"),
            'full_name' => $row['full_name'],
            'email'     => $row['email'],
            'title'     => $row['title'],
            'closed'    => (bool) $row['post_closed'],
            'applied'   => formatDate($row['applied_at']),
            'status'    => $row['status'],
        ], $rows);
    }

    /**
     * The ?post= filter: null (no filter) when missing or not a valid ID; 404
     * for an unknown post, 403 for another company's (Section 16).
     */
    private static function postFilter(int $companyId): ?int
    {
        $value = $_GET['post'] ?? null;

        if (!is_string($value) || preg_match('/^[1-9][0-9]{0,9}$/D', $value) !== 1) {
            return null;
        }

        $post = (new Post())->findForEdit((int) $value) ?? abort(404);

        if ((int) $post['company_id'] !== $companyId) {
            abort(403);
        }

        return (int) $value;
    }
}
