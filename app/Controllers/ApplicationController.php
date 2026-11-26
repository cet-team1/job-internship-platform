<?php
/**
 * Apply for Job (FR8): a student applies to a post with one of their CVs and
 * an optional cover letter. The status updates of #19 and #23
 * (updateStatus) join this controller later.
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
            flash(Session::FLASH_ERROR, trans('student.apply.already'));
            redirect("/posts/$id");
        }

        // After the transaction: a mail failure never undoes the application
        // (FR11, Section 8).
        $application = $applications->findById($applicationId);
        if ($application !== null) {
            Mailer::newApplication($application);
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
            flash(Session::FLASH_ERROR, trans('student.apply.already'));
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
            flash(Session::FLASH_ERROR, trans('student.apply.no_cv'));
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
            ],
            'fields'  => self::FIELDS,
            'rules'   => Validator::clientRules(self::FIELDS),
            'values'  => $values,
            'errors'  => $errors,
            'cvs'     => $cvOptions,
        ]);
    }
}
