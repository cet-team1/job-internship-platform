<?php
/**
 * The student's own pages: Profile & CV Management (FR4). The dashboard and
 * My Applications come with #16, the CVs on the profile page with #13.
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

    public function profile(): void
    {
        $user = Auth::user();
        $profile = (new Student())->findById(self::studentId()) ?? abort(403);

        $this->showProfile([
            'full_name' => $user['full_name'],
            'phone'     => $user['phone'],
        ] + $profile);
    }

    public function updateProfile(): void
    {
        $validator = Validator::check($_POST, self::PROFILE_FIELDS);

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showProfile($validator->values(), $validator->errors(), 422);
            return;
        }

        (new Student())->updateProfile(self::studentId(), Auth::id(), $validator->values());
        flash(Session::FLASH_SUCCESS, trans('student.profile.updated'));
        redirect('/student/profile');
    }

    /**
     * Shows the form without a redirect; the layout prints the queued flash
     * messages of this same request.
     *
     * @param array<string, string|null> $values entered or stored values
     * @param array<string, string>      $errors field name => message
     */
    private function showProfile(array $values, array $errors = [], int $status = 200): void
    {
        http_response_code($status);
        View::render('student/profile', [
            'title'   => trans('nav.student_profile'),
            'scripts' => ['validation'],
            'fields'  => self::PROFILE_FIELDS,
            'rules'   => Validator::clientRules(self::PROFILE_FIELDS),
            'values'  => $values,
            'errors'  => $errors,
        ]);
    }

    /**
     * The current student's student_id. Every student account has a profile
     * (User::create()), so a missing one is refused rather than guessed.
     */
    private static function studentId(): int
    {
        return Auth::studentId() ?? abort(403);
    }
}
