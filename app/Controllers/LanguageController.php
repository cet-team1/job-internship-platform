<?php
/**
 * The language button of every page (D-Q24, Language switch).
 */
final class LanguageController
{
    /** Changes the language and goes back to the page the button was on. */
    public function switch(): void
    {
        // An unknown language changes nothing.
        Lang::set($_POST['language'] ?? null);

        $path = $_POST['return'] ?? null;

        if (!self::isInsideApp($path)) {
            $path = Auth::user() === null ? '/' : Auth::dashboardPath();
        }

        redirect($path);
    }

    /**
     * redirect() puts base_url in front of the path, so only a path that
     * climbs out of it could leave the app. Browsers read "\" as "/" and
     * "%2e" as a dot.
     */
    private static function isInsideApp(mixed $path): bool
    {
        if (!is_string($path) || !str_starts_with($path, '/') || preg_match('/[\x00-\x1F\x7F]/', $path) === 1) {
            return false;
        }

        $pathOnly = rawurldecode(strtok($path, '?#'));
        $segments = explode('/', strtr($pathOnly, '\\', '/'));

        return array_intersect(['.', '..'], $segments) === [];
    }
}
