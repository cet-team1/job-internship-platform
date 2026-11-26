<?php
/**
 * Small global helpers. app/bootstrap.php loads this file.
 */

/** Escapes a value for HTML output (S1-SEC-4, Section 9.3). */
function escape(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Full URL of a path inside the app.
 *
 * @param array<string, scalar|null> $query
 */
function url(string $path = '/', array $query = []): string
{
    $url = BASE_URL . '/' . ltrim($path, '/');

    if ($query === []) {
        return $url;
    }

    return $url . (str_contains($path, '?') ? '&' : '?') . http_build_query($query);
}

/**
 * Full URL of a file in public/assets. Its modified time is part of the URL,
 * so a changed file is never served from the browser's cache.
 *
 * @param string $file e.g. 'css/style.css'
 */
function asset(string $file): string
{
    $path = dirname(__DIR__) . "/public/assets/$file";

    return url("assets/$file", is_file($path) ? ['v' => filemtime($path)] : []);
}

/**
 * A DATE or DATETIME from the database as 25/11/2026, or 25/11/2026 14:30,
 * in both languages (Dates).
 */
function formatDate(string $value, bool $withTime = false): string
{
    return (new DateTimeImmutable($value))->format($withTime ? 'd/m/Y H:i' : 'd/m/Y');
}

/**
 * A translated string as plain text; print it with escape().
 *
 * @param array<string, scalar> $values replaces {name} placeholders
 */
function trans(string $key, array $values = []): string
{
    return Lang::get($key, $values);
}

/** Queues a translated message for the next page (FR13). */
function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

/** The hidden CSRF field of a form; already safe HTML. */
function csrfField(): string
{
    return '<input type="hidden" name="' . Csrf::FIELD . '" value="' . escape(Csrf::token()) . '">';
}

/**
 * Redirects to a path inside the app and stops. 303 makes the browser follow
 * a POST with a GET (post-redirect-get).
 */
function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

/**
 * Stops with an error page, or with JSON under /api: 403 (not the owner) or
 * 404 (unknown ID). The other statuses are the router's.
 */
function abort(int $status, ?string $textKey = null): never
{
    throw new HttpException($status, $textKey);
}

/**
 * The fixed city keys (D-Q23b); the names are in the lang files.
 *
 * @return list<string>
 */
function cities(): array
{
    return require dirname(__DIR__) . '/config/cities.php';
}
