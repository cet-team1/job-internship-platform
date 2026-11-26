<?php
/**
 * Error pages and the error log (Section 8, Section 16).
 *
 * Visitors see a friendly message; technical details go only to
 * storage/logs/app.log. Warnings are logged and the page continues.
 */
final class ErrorHandler
{
    /** Errors that end the script without an exception. */
    private const FATAL = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];

    /** Static only: there is never an ErrorHandler object. */
    private function __construct()
    {
    }

    /** Called by app/bootstrap.php before anything that can fail. */
    public static function register(): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        ini_set('error_log', dirname(__DIR__, 2) . '/storage/logs/app.log');
        // A stack trace would otherwise log arguments, such as a password.
        ini_set('zend.exception_ignore_args', '1');

        set_exception_handler(self::handleException(...));
        register_shutdown_function(self::handleShutdown(...));
    }

    private static function handleException(Throwable $error): void
    {
        if (!$error instanceof HttpException) {
            error_log((string) $error);
            $error = new HttpException(500);
        }

        self::respond($error);
    }

    /** PHP has already logged the error. */
    private static function handleShutdown(): void
    {
        $error = error_get_last();

        if ($error !== null && in_array($error['type'], self::FATAL, true)) {
            self::respond(new HttpException(500));
        }
    }

    private static function respond(HttpException $error): void
    {
        // Drop a half-finished page, so the error page stands alone.
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (headers_sent()) {
            return;
        }

        try {
            if (Router::isApi()) {
                View::json(false, trans("$error->textKey.message"), status: $error->status);
            }

            http_response_code($error->status);
            View::render('public/error', [
                'title'   => trans("$error->textKey.title"),
                'message' => trans("$error->textKey.message"),
            ]);
        } catch (Throwable $failure) {
            error_log((string) $failure);
            self::respondPlain();
        }
    }

    /** For when the layout fails or config.php is missing. */
    private static function respondPlain(): void
    {
        http_response_code(500);

        try {
            View::render('public/error-plain', [], null);
        } catch (Throwable $failure) {
            // An empty 500 response: the browser shows its own error page.
            error_log((string) $failure);
        }
    }
}
