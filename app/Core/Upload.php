<?php
/**
 * File uploads: CVs and company logos (Section 9.7, D-Q14, D-Q15), and the one
 * place that deletes stored files (File cleanup).
 */
final class Upload
{
    public const CV = 'cv';
    public const LOGO = 'logo';

    /**
     * The rules per kind of file, also read by the JavaScript check. Under
     * 'types': extension => the MIME type finfo must report.
     */
    public const KINDS = [
        self::CV => [
            'directory'  => 'storage/cvs',
            'max_mb'     => 5,
            'type_error' => 'validation.cv_type',
            'types'      => [
                'pdf'  => 'application/pdf',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ],
        ],
        self::LOGO => [
            'directory'  => 'public/uploads/logos',
            'max_mb'     => 2,
            'type_error' => 'validation.logo_type',
            'types'      => [
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'webp' => 'image/webp',
            ],
        ],
    ];

    /** cvs.file_name */
    private const MAX_NAME_LENGTH = 255;

    /** Static only: there is never an Upload object. */
    private function __construct()
    {
    }

    /**
     * Checks one entry of $_FILES. Returns a translated message, or null if
     * the file is acceptable.
     */
    public static function validate(string $kind, mixed $file): ?string
    {
        $rules = self::KINDS[$kind];
        $error = is_array($file) ? ($file['error'] ?? null) : UPLOAD_ERR_NO_FILE;

        // PHP rejects files above upload_max_filesize before we see them.
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return trans('validation.file_size', ['max' => $rules['max_mb']]);
        }

        if ($error === UPLOAD_ERR_NO_FILE) {
            return trans('validation.file_required');
        }

        // Also covers several files in one field, where 'error' is an array.
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return trans('validation.file_failed');
        }

        // The size on disk, not the one the browser claims.
        if (filesize($file['tmp_name']) > $rules['max_mb'] * 1024 * 1024) {
            return trans('validation.file_size', ['max' => $rules['max_mb']]);
        }

        if (!self::isValidName($file['name'])) {
            return trans('validation.file_name');
        }

        $expectedType = $rules['types'][self::extension($file['name'])] ?? null;
        $actualType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if ($expectedType === null || $actualType !== $expectedType) {
            return trans($rules['type_error']);
        }

        if ($kind === self::LOGO && getimagesize($file['tmp_name']) === false) {
            return trans($rules['type_error']);
        }

        return null;
    }

    /**
     * Moves a valid file to its folder under a random name and returns that
     * name. The original name is kept only for display (cvs.file_name).
     */
    public static function store(string $kind, array $file): string
    {
        if (self::validate($kind, $file) !== null) {
            throw new LogicException('Upload::store() needs a file that passed validate().');
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . self::extension($file['name']);

        if (!move_uploaded_file($file['tmp_name'], self::path($kind, $storedName))) {
            throw new RuntimeException("The uploaded $kind could not be saved.");
        }

        return $storedName;
    }

    /**
     * Deletes a stored file. Call it only after the database change succeeded
     * (File cleanup). A failure is logged and never breaks the user's action.
     */
    public static function delete(string $kind, ?string $storedName): void
    {
        if ($storedName === null || $storedName === '') {
            return;
        }

        if (!self::isStoredName($storedName)) {
            error_log("Not a stored file name, nothing deleted: $storedName");
            return;
        }

        $path = self::path($kind, $storedName);

        // @ because PHP's own warning would show the full path on the page.
        if (is_file($path) && !@unlink($path)) {
            error_log("Stored file could not be deleted: $storedName");
        }
    }

    /** Full path of a stored file, e.g. for a CV download (D-Q16). */
    public static function path(string $kind, string $storedName): string
    {
        if (!self::isStoredName($storedName)) {
            throw new InvalidArgumentException('Invalid stored file name.');
        }

        return dirname(__DIR__, 2) . '/' . self::KINDS[$kind]['directory'] . '/' . $storedName;
    }

    /**
     * The URL of a stored logo. Logos are in public/, the web root, by design
     * (Section 7); CVs never have a URL.
     */
    public static function logoUrl(string $storedName): string
    {
        if (!self::isStoredName($storedName)) {
            throw new InvalidArgumentException('Invalid stored file name.');
        }

        $directory = substr(self::KINDS[self::LOGO]['directory'], strlen('public/'));

        return url("$directory/$storedName");
    }

    /**
     * Whether the request was larger than post_max_size. PHP then empties
     * $_POST, so the CSRF token is gone too: check this before Csrf::verify()
     * and report "too large" instead of an invalid token.
     */
    public static function exceedsPostLimit(): bool
    {
        $limit = ini_parse_quantity((string) ini_get('post_max_size'));

        // 0 means no limit.
        return $limit > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limit;
    }

    /** Only names that store() creates, so no path can leave the folder. */
    private static function isStoredName(string $name): bool
    {
        return preg_match('/^[0-9a-f]{32}\.[a-z]+$/D', $name) === 1;
    }

    /** No control characters, and nothing that disguises the extension. */
    private static function isValidName(string $name): bool
    {
        return mb_check_encoding($name, 'UTF-8')
            && mb_strlen($name, 'UTF-8') <= self::MAX_NAME_LENGTH
            && preg_match('/[\x00-\x1F\x7F' . Validator::DIRECTION_CONTROLS . ']/u', $name) === 0;
    }

    private static function extension(string $fileName): string
    {
        return strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    }
}
