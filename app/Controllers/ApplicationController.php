<?php
/**
 * Apply for Job (FR8): a student applies to a post with one of their CVs and
 * an optional cover letter. Update Status (FR9): a company, for its own
 * posts, or the admin sets an application's status through Fetch, one code
 * path for both (D-Q6, Section 16).
 *
 * The router has already checked the role and the CSRF token of every POST.
 * The rules are checked again on submit, not only when the form is shown
 * (D-Q17): the post may have closed in between.
 */
final class ApplicationController
{
    /**
     * The apply form's fields. The CV is one of the student's own, given as
     * the allowed values (Section 9.6).
     */
    private const FIELDS = [
        'cv_id'        => ['required' => true, 'type' => 'option'],
        'cover_letter' => 'applications.cover_letter',
    ];

    /** The status update's one field, one of Application::STATUSES. */
    private const STATUS_FIELDS = [
        'status' => ['required' => true, 'type' => 'option'],
    ];

    /**
     * POST /api/applications/{id}/status. Unknown is 404; a company that
     * doesn't own the post 403; an invalid status 422. The same status again
     * changes nothing and sends no email (D-Q6); "changed" tells api.js to
     * show that as a warning. The email goes after the model has returned, so
     * a mail failure never undoes the change (FR11).
     */
    public function updateStatus(int $id): void
    {
        $applications = new Application();
        $application = $applications->findById($id) ?? abort(404);

        // The admin may change any application (D-Q20); the route allows
        // only the company and the admin.
        if (Auth::role() === User::ROLE_COMPANY && (int) $application['company_id'] !== CompanyPostController::companyId()) {
            abort(403);
        }

        $validator = Validator::check($_POST, self::STATUS_FIELDS, ['status' => Application::STATUSES]);

        if (!$validator->passes()) {
            View::json(false, trans('common.fix_errors'), null, $validator->errors(), 422);
        }

        $status = $validator->values()['status'];
        $label = trans("status.$status");

        if ($applications->changeStatus($id, $status, Auth::id()) === null) {
            View::json(true, trans('common.status_same', ['status' => $label]), ['status' => $status, 'changed' => false]);
        }

        Mailer::statusChanged($application, $status);
        View::json(true, trans('common.status_changed', ['status' => $label]), ['status' => $status, 'changed' => true]);
    }

    public function create(int $id): void
    {
        $post = self::postToApplyTo($id);
        $cvs = self::cvsOrRedirect();

        $default = array_values(array_filter($cvs, static fn (array $cv): bool => (int) $cv['is_default'] === 1));

        $this->showForm($post, $cvs, ['cv_id' => isset($default[0]) ? (string) $default[0]['cv_id'] : null]);
    }

    public function store(int $id): void
    {
        $post = self::postToApplyTo($id);
        $cvs = self::cvsOrRedirect();

        $validator = Validator::check($_POST, self::FIELDS, ['cv_id' => array_column($cvs, 'cv_id')]);
        $values = $validator->values();

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showForm($post, $cvs, $values, $validator->errors(), 422);
            return;
        }

        $applications = new Application();
        $applicationId = $applications->create($id, StudentController::studentId(), (int) $values['cv_id'], $values['cover_letter']);

        // Applied in another request since postToApplyTo() checked.
        if ($applicationId === null) {
            flash(Session::FLASH_WARNING, trans('student.apply.already'));
            redirect("/posts/$id");
        }

        // After the transaction: a mail failure never undoes the application
        // (FR11, Section 8).
        $application = $applications->findById($applicationId);
        if ($application !== null) {
            Mailer::newApplication($application);
            Mailer::applicationSubmitted($application);
        }

        flash(Session::FLASH_SUCCESS, trans('student.apply.submitted'));
        redirect("/posts/$id");
    }

    /**
     * The post, if the student may apply to it: 404 for an unknown ID; back
     * to the post with a message if it is Closed (D-Q17, D-Q27) or the
     * student already applied.
     *
     * @return array<string, mixed> a row of Post::findById()
     */
    private static function postToApplyTo(int $id): array
    {
        $post = (new Post())->findById($id) ?? abort(404);

        if ((bool) $post['post_closed']) {
            flash(Session::FLASH_ERROR, trans('public.post.closed_note'));
            redirect("/posts/$id");
        }

        if ((new Application())->hasApplied($id, StudentController::studentId())) {
            flash(Session::FLASH_WARNING, trans('student.apply.already'));
            redirect("/posts/$id");
        }

        return $post;
    }

    /**
     * The student's CVs. Without one there is nothing to apply with, so the
     * student is sent to upload one first (FR5).
     *
     * @return non-empty-list<array{cv_id: int, file_name: string, is_default: int}>
     */
    private static function cvsOrRedirect(): array
    {
        $cvs = (new Cv())->allForStudent(StudentController::studentId());

        if ($cvs === []) {
            flash(Session::FLASH_WARNING, trans('student.apply.no_cv'));
            redirect('/student/profile');
        }

        return $cvs;
    }

    /**
     * Shows the form without a redirect; the layout prints the queued flash
     * messages of this same request.
     *
     * @param array<string, mixed>                                      $post   a row of Post::findById()
     * @param list<array{cv_id: int, file_name: string, is_default: int}> $cvs
     * @param array<string, string|null>                                $values entered values
     * @param array<string, string>                                     $errors field name => message
     */
    private function showForm(array $post, array $cvs, array $values, array $errors = [], int $status = 200): void
    {
        $cvOptions = [];
        foreach ($cvs as $cv) {
            $cvOptions[$cv['cv_id']] = (int) $cv['is_default'] === 1
                ? trans('student.apply.cv_default', ['name' => $cv['file_name']])
                : $cv['file_name'];
        }

        http_response_code($status);
        View::render('student/apply', [
            'title'   => trans('student.apply.title'),
            'scripts' => ['validation'],
            'post'    => [
                'id'           => $post['job_id'],
                'title'        => $post['title'],
                'company_name' => $post['company_name'],
                'type'         => trans("type.{$post['type']}"),
                'type_value'   => $post['type'],
                'deadline'     => formatDate($post['deadline']),
            ],
            'fields'  => self::FIELDS,
            'rules'   => Validator::clientRules(self::FIELDS),
            'values'  => $values,
            'errors'  => $errors,
            'cvs'     => $cvOptions,
        ]);
    }
}
