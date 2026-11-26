<?php
/**
 * The student's own pages: Profile & CV Management (FR4, FR5). The dashboard
 * and My Applications come with #16.
 *
 * The router has already checked the role and the CSRF token of every POST.
 * A student only ever reads and writes their own profile (Section 9.6): the
 * IDs come from the session, never from the request.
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
}
