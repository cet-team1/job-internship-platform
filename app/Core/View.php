<?php
/**
 * Output: HTML views and JSON responses (S1-AR-3, Section 16).
 *
 * View files live in app/Views. They receive their data as local variables
 * and print every value through escape().
 */
final class View
{
    private const DEFAULT_LAYOUT = 'layouts/main';

    /** Static only: there is never a View object. */
    private function __construct()
    {
    }

    /**
     * Prints a page. The layout receives the same data plus $content, the
     * finished HTML of the view. A null layout prints the view alone.
     *
     * @param string               $view e.g. 'student/profile'
     * @param array<string, mixed> $data
     */
    public static function render(string $view, array $data = [], ?string $layout = self::DEFAULT_LAYOUT): void
    {
        $html = self::partial($view, $data);

        if ($layout !== null) {
            $html = self::partial($layout, ['content' => $html] + $data);
        }

        header('Content-Type: text/html; charset=utf-8');
        echo $html;
    }

    /**
     * Returns the HTML of one view file, for parts of a page and for emails.
     *
     * @param array<string, mixed> $data
     */
    public static function partial(string $view, array $data = []): string
    {
        // Only plain names below app/Views: no "..", no other extension.
        if (preg_match('#^[a-z0-9_-]+(/[a-z0-9_-]+)*$#D', $view) !== 1) {
            throw new InvalidArgumentException("Invalid view name: $view");
        }

        $file = dirname(__DIR__) . "/Views/$view.php";

        if (!is_file($file)) {
            throw new RuntimeException("View not found: $view");
        }

        ob_start();

        try {
            // Its own scope, so a view sees only its data. Without named
            // parameters, no data key can replace the file that is loaded.
            (static function (): void {
                extract(func_get_arg(1), EXTR_SKIP);
                require func_get_arg(0);
            })($file, $data);
        } catch (Throwable $error) {
            // Drop the half-finished page, so the error page stands alone.
            ob_end_clean();
            throw $error;
        }

        return ob_get_clean();
    }

    /**
     * Sends the one JSON response format of the /api routes and stops.
     *
     * @param string                     $message already translated
     * @param array<string, mixed>|null  $data
     * @param array<string, string>|null $errors  field name => message
     */
    public static function json(
        bool $success,
        string $message,
        ?array $data = null,
        ?array $errors = null,
        int $status = 200
    ): never {
        // Casting to object keeps an empty array {} instead of [].
        $body = json_encode([
            'success' => $success,
            'message' => $message,
            'data'    => $data === null ? null : (object) $data,
            'errors'  => $errors ? (object) $errors : null,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo $body;
        exit;
    }
}
