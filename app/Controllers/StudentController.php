<?php
/**
 * The student's own pages: the Student dashboard, Profile & CV Management
 * (FR4, FR5) and My Applications & Status with the Timeline (FR9).
 *
 * The router has already checked the role and the CSRF token of every POST.
 * A student only ever reads and writes their own data (Section 9.6): the IDs
 * come from the session, and an application's owner is checked.
 */
final class StudentController
{
    /** The profile form's fields, in the order of the form (FR4). */
    private const PROFILE_FIELDS = [
        'full_name'  => 'users.full_name',
        'phone'      => 'users.phone',
        'university' => 'students.university',
        'major'      => 'students.major',
        'skills'     => 'students.skills',
        'bio'        => 'students.bio',
    ];

    /** The CV upload form's file field (FR5, D-Q15). */
    private const CV_FILES = [
        'cv' => ['kind' => Upload::CV, 'required' => true],
    ];

    /** How many applications the dashboard lists (Pages). */
    private const DASHBOARD_LATEST = 5;

    /**
     * Student dashboard (Pages): applications per status, the Saved Jobs
     * count, the latest applications and links. Counts and links only.
     */
    public function dashboard(): void
    {
        $studentId = self::studentId();

        View::render('student/dashboard', [
            'title'        => trans('nav.student_dashboard'),
            'counts'       => (new Application())->countByStatus($studentId),
            'savedCount'   => (new SavedPost())->countForStudent($studentId),
            'applications' => self::presentApplications((new Application())->latestForStudent($studentId, self::DASHBOARD_LATEST)),
        ]);
    }

    /** My Applications & Status (FR9): each application with its status, newest first. */
    public function applications(): void
    {
        $result = (new Application())->paginateForStudent(self::studentId(), $_GET['page'] ?? null);

        View::render('student/applications', [
            'title'        => trans('nav.student_applications'),
            'applications' => self::presentApplications($result['items']),
            'pagination'   => $result['pagination'],
        ]);
    }

    /**
     * One application with its Timeline (FR9). An unknown ID is 404 and
     * another student's application 403 (Section 16, Errors).
     */
    public function application(int $id): void
    {
        $model = new Application();
        $application = $model->findById($id) ?? abort(404);

        if ((int) $application['student_id'] !== self::studentId()) {
            abort(403);
        }

        $timeline = array_map(static fn (array $step): array => [
            'status'     => $step['new_status'],
            'changed_at' => formatDate($step['changed_at'], true),
            'datetime'   => $step['changed_at'],
        ], $model->timeline($id));

        View::render('student/application', [
            'title'       => $application['title'],
            'application' => [
                'title'        => $application['title'],
                'company_name' => $application['company_name'],
                'status'       => $application['status'],
                'closed'       => (bool) $application['post_closed'],
                'type'         => trans("type.{$application['type']}"),
                'type_value'   => $application['type'],
                'applied'      => formatDate($application['applied_at'], true),
                'cv_name'      => $application['file_name'],
                'cv_url'       => url("/cvs/{$application['cv_id']}"),
                'post_url'     => url("/posts/{$application['job_id']}"),
                'cover_letter' => $application['cover_letter'],
            ],
            'timeline'    => $timeline,
        ]);
    }

    public function profile(): void
    {
        self::showProfilePage();
    }

    public function updateProfile(): void
    {
        $validator = Validator::check($_POST, self::PROFILE_FIELDS);

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            self::showProfilePage($validator->values(), $validator->errors(), status: 422);
            return;
        }

        (new Student())->updateProfile(self::studentId(), Auth::id(), $validator->values());
        flash(Session::FLASH_SUCCESS, trans('student.profile.updated'));
        redirect('/student/profile');
    }

    /**
     * Shows Profile & CV Management without a redirect; the layout prints the
     * queued flash messages of this same request. Also used by CvController
     * for a refused upload, since the upload form is on this page.
     *
     * @param array<string, string|null>|null $values entered profile values,
     *                                                or null for the stored ones
     * @param array<string, string>           $errors profile field => message
     * @param string|null                     $cvError message of a refused upload
     */
    public static function showProfilePage(
        ?array $values = null,
        array $errors = [],
        ?string $cvError = null,
        int $status = 200
    ): void {
        $studentId = self::studentId();

        if ($values === null) {
            $user = Auth::user();
            $profile = (new Student())->findById($studentId) ?? abort(403);
            $values = ['full_name' => $user['full_name'], 'phone' => $user['phone']] + $profile;
        }

        $cvs = (new Cv())->paginateForStudent($studentId, $_GET['page'] ?? null);

        http_response_code($status);
        View::render('student/profile', [
            'title'      => trans('nav.student_profile'),
            'scripts'    => ['validation'],
            'fields'     => self::PROFILE_FIELDS,
            'rules'      => Validator::clientRules(self::PROFILE_FIELDS),
            'values'     => $values,
            'errors'     => $errors,
            'cvFiles'    => self::CV_FILES,
            'cvRules'    => Validator::clientRules([], self::CV_FILES),
            'cvError'    => $cvError,
            'cvs'        => $cvs['items'],
            'pagination' => $cvs['pagination'],
        ]);
    }

    /**
     * The current student's student_id. Every student account has a profile
     * (User::create()), so a missing one is refused rather than guessed.
     */
    public static function studentId(): int
    {
        return Auth::studentId() ?? abort(403);
    }

    /**
     * Application rows as the table shows them (My Applications, dashboard):
     * translated and formatted once here; the view escapes them.
     *
     * @param list<array<string, mixed>> $rows rows of Application::paginateForStudent()
     * @return list<array<string, mixed>>
     */
    private static function presentApplications(array $rows): array
    {
        return array_map(static fn (array $row): array => [
            'url'          => url("/student/applications/{$row['application_id']}"),
            'title'        => $row['title'],
            'company_name' => $row['company_name'],
            'type'         => trans("type.{$row['type']}"),
            'applied'      => formatDate($row['applied_at']),
            'status'       => $row['status'],
            'closed'       => (bool) $row['post_closed'],
        ], $rows);
    }
}
