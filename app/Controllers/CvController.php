<?php
/**
 * Manage CVs (FR5): a student uploads, sets the Default CV and deletes their
 * own CVs on Profile & CV Management; CVs are downloaded only through
 * download() (D-Q16).
 *
 * The router has already checked the role (download(): logged in) and the
 * CSRF token of every POST. Each method that takes an ID checks who owns the
 * CV (Section 9.6).
 */
final class CvController
{
    /** PDF or DOCX up to 5 MB, checked by type and size (D-Q15, Section 9.7). */
    public function upload(): void
    {
        $file = $_FILES['cv'] ?? null;
        $error = Upload::validate(Upload::CV, $file);

        if ($error !== null) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            StudentController::showProfilePage(cvError: $error, status: 422);
            return;
        }

        $storedName = Upload::store(Upload::CV, $file);

        try {
            (new Cv())->create(StudentController::studentId(), $file['name'], $storedName);
        } catch (Throwable $exception) {
            // No row points to the file, so nothing would ever delete it.
            Upload::delete(Upload::CV, $storedName);
            throw $exception;
        }

        flash(Session::FLASH_SUCCESS, trans('student.cvs.uploaded'));
        redirect('/student/profile');
    }

    /** The new Default CV replaces the old one (D-Q18). */
    public function setDefault(int $id): void
    {
        self::ownedCv($id);

        (new Cv())->setDefault(StudentController::studentId(), $id);
        flash(Session::FLASH_SUCCESS, trans('student.cvs.default_set'));
        redirect('/student/profile');
    }

    /**
     * A CV that an application uses is kept, row and file (D-Q8). The file
     * of a deleted CV is removed after the row (File cleanup).
     */
    public function delete(int $id): void
    {
        self::ownedCv($id);

        $storedName = (new Application())->isCvUsed($id)
            ? null
            : (new Cv())->delete(StudentController::studentId(), $id);

        if ($storedName === null) {
            flash(Session::FLASH_ERROR, trans('student.cvs.in_use'));
        } else {
            Upload::delete(Upload::CV, $storedName);
            flash(Session::FLASH_SUCCESS, trans('student.cvs.deleted'));
        }

        redirect('/student/profile');
    }

    /**
     * Streams a CV to its owner, to a company that received an application
     * with it, or to the admin; nobody else (D-Q16). The file is outside the
     * web path, so this is the only way to it.
     */
    public function download(int $id): void
    {
        $cv = (new Cv())->findById($id) ?? abort(404);

        $allowed = match (Auth::role()) {
            User::ROLE_STUDENT => Auth::studentId() === (int) $cv['student_id'],
            User::ROLE_COMPANY => Auth::companyId() !== null
                && (new Application())->companyReceivedCv(Auth::companyId(), $id),
            User::ROLE_ADMIN   => true,
            default            => false,
        };

        if (!$allowed) {
            abort(403);
        }

        $path = Upload::path(Upload::CV, $cv['stored_name']);

        if (!is_file($path)) {
            error_log("CV $id has no file on disk.");
            abort(404);
        }

        $extension = pathinfo($cv['stored_name'], PATHINFO_EXTENSION);

        // The plain name is for old browsers; filename* keeps Arabic names.
        $asciiName = preg_replace('/[^\x20-\x7E]|["\\\\]/u', '_', $cv['file_name']);

        header('Content-Type: ' . Upload::KINDS[Upload::CV]['types'][$extension]);
        header('Content-Disposition: attachment; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . rawurlencode($cv['file_name']));
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
    }

    /**
     * The CV, if it is the current student's: 404 for an unknown ID, 403 for
     * another student's CV (Section 16, Errors).
     *
     * @return array<string, mixed> a row of Cv::findById()
     */
    private static function ownedCv(int $id): array
    {
        $cv = (new Cv())->findById($id) ?? abort(404);

        if ((int) $cv['student_id'] !== StudentController::studentId()) {
            abort(403);
        }

        return $cv;
    }
}
