<?php
/**
 * Interface language and translations (D-Q24, D-Q26, S1-BE-5).
 *
 * public/index.php calls init() once per request, after Session::start().
 */
final class Lang
{
    /** Supported languages and their text direction. */
    public const DIRECTIONS = ['en' => 'ltr', 'ar' => 'rtl'];

    /** A first-time visitor sees English (D-Q26). */
    public const DEFAULT = 'en';

    private const COOKIE = 'lang';
    private const COOKIE_SECONDS = 365 * 24 * 60 * 60;
    private const SESSION_KEY = 'lang';

    private static string $current = self::DEFAULT;

    /** @var array<string, array<string, string>> strings per loaded language */
    private static array $strings = [];

    /** Static only: there is never a Lang object. */
    private function __construct()
    {
    }

    /** Picks the language: session, then cookie, then the default. */
    public static function init(): void
    {
        $choice = Session::get(self::SESSION_KEY) ?? $_COOKIE[self::COOKIE] ?? null;

        self::$current = self::isSupported($choice) ? $choice : self::DEFAULT;
    }

    /** Switches the language and remembers it; false if it isn't supported. */
    public static function set(mixed $language): bool
    {
        if (!self::isSupported($language)) {
            return false;
        }

        self::$current = $language;
        Session::set(self::SESSION_KEY, $language);
        setcookie(
            self::COOKIE,
            $language,
            ['expires' => time() + self::COOKIE_SECONDS] + Session::cookieOptions()
        );

        return true;
    }

    public static function current(): string
    {
        return self::$current;
    }

    /** Text direction of the current language, for <html dir>. */
    public static function dir(): string
    {
        return self::DIRECTIONS[self::$current];
    }

    /**
     * The translation of a key, as plain text: escape it on output.
     *
     * @param array<string, scalar> $values   replaces {name} placeholders
     * @param string|null           $language another language than the current
     *                                        one; emails need both (D-Q26)
     */
    public static function get(string $key, array $values = [], ?string $language = null): string
    {
        $language ??= self::$current;
        self::$strings[$language] ??= self::load($language);

        if (!isset(self::$strings[$language][$key])) {
            // The key on the page is easy to spot; the page itself keeps working.
            error_log("Missing translation: $key ($language)");
            return $key;
        }

        $replacements = [];
        foreach ($values as $name => $value) {
            $replacements['{' . $name . '}'] = (string) $value;
        }

        return strtr(self::$strings[$language][$key], $replacements);
    }

    private static function isSupported(mixed $language): bool
    {
        return is_string($language) && isset(self::DIRECTIONS[$language]);
    }

    /** @return array<string, string> */
    private static function load(string $language): array
    {
        if (!self::isSupported($language)) {
            throw new InvalidArgumentException("Unsupported language: $language");
        }

        return require dirname(__DIR__, 2) . "/lang/$language.php";
    }
}
