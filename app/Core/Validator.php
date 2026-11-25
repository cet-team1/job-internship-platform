<?php
/**
 * Server-side input validation (S1-BE-3, S1-SEC-1): the Section 6 field rules
 * and the password policy (D-Q13). This check is the authoritative one; the
 * JavaScript check reads the same FIELD_RULES.
 *
 *   $validator = Validator::check($_POST, [
 *       'full_name'        => 'users.full_name',
 *       'city'             => 'companies.city',
 *       'password'         => 'users.password',
 *       'password_confirm' => ['type' => 'password_confirm', 'same' => 'password'],
 *   ], ['city' => cities()]);
 *
 * Only the listed fields are read, so extra input never reaches a model.
 */
final class Validator
{
    /**
     * The Section 6 table, in one place. Keys of a rule:
     *   required   the value may not be empty
     *   min, max   length in characters (code points: [...value].length in
     *              JavaScript, where value.length counts an emoji as two)
     *   max_bytes  length in UTF-8 bytes
     *   patterns   regular expressions that must all match, written to work
     *              in PHP (flags uD) and in JavaScript (flag u)
     *   multiline  keeps line breaks; other fields become a single line
     *   type       email, phone, url, date_from_today, password,
     *              password_confirm, current_password (the login password:
     *              kept as typed, no D-Q13 check), or option (one of the
     *              allowed values given to check())
     */
    public const FIELD_RULES = [
        'users.full_name' => ['required' => true, 'min' => 2, 'max' => 100],
        'users.email'     => ['required' => true, 'max' => 255, 'type' => 'email'],
        'users.phone'     => ['type' => 'phone', 'patterns' => ['^\+?[0-9]{7,20}$']],
        // D-Q13: 8 characters, uppercase, lowercase, digit, special character
        // (any punctuation or symbol). bcrypt ignores everything after byte 72.
        'users.password'  => [
            'required'  => true,
            'type'      => 'password',
            'max_bytes' => 72,
            'patterns'  => ['[\s\S]{8}', '\p{Lu}', '\p{Ll}', '[0-9]', '[\p{P}\p{S}]'],
        ],

        'companies.company_name' => ['required' => true, 'min' => 2, 'max' => 150],
        'companies.description'  => ['max' => 2000, 'multiline' => true],
        'companies.website'      => ['max' => 255, 'type' => 'url'],
        'companies.city'         => ['required' => true, 'type' => 'option'],

        'students.university' => ['max' => 150],
        'students.major'      => ['max' => 100],
        'students.skills'     => ['max' => 500, 'multiline' => true],
        'students.bio'        => ['max' => 1000, 'multiline' => true],

        'jobs.title'       => ['required' => true, 'min' => 3, 'max' => 150],
        'jobs.description' => ['required' => true, 'max' => 5000, 'multiline' => true],
        'jobs.type'        => ['required' => true, 'type' => 'option'],
        'jobs.category_id' => ['required' => true, 'type' => 'option'],
        'jobs.location'    => ['required' => true, 'type' => 'option'],
        'jobs.deadline'    => ['required' => true, 'type' => 'date_from_today'],

        'applications.cover_letter' => ['max' => 3000, 'multiline' => true],
    ];

    /** Types whose value is used exactly as typed: no trimming. */
    private const SECRET_TYPES = ['password', 'password_confirm', 'current_password'];

    /**
     * Characters that force the text direction and can disguise a name
     * (inside a regex class).
     */
    public const DIRECTION_CONTROLS = '\x{202A}-\x{202E}\x{2066}-\x{2069}';

    /** Spaces and characters that show nothing (inside a regex class). */
    private const BLANK = '\s\p{Z}\x{00AD}\x{034F}\x{061C}\x{115F}\x{1160}\x{180E}\x{200B}\x{200E}\x{200F}'
        . self::DIRECTION_CONTROLS . '\x{2060}-\x{2064}\x{206A}-\x{206F}\x{2800}\x{3164}\x{FEFF}\x{FFA0}';

    /**
     * Also joiners and variation selectors: they show nothing at the start of
     * a text, but at the end they shape the letter or emoji before them.
     */
    private const BLANK_AT_START = self::BLANK
        . '\x{200C}\x{200D}\x{180B}-\x{180D}\x{FE00}-\x{FE0F}\x{E0000}-\x{E0FFF}';

    /** Arabic and Persian keyboard digits (Phone input). */
    private const ARABIC_DIGITS = [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
    ];

    /** @var array<string, string|null> cleaned values; empty input is null */
    private array $values = [];

    /** @var array<string, string> field name => translated message */
    private array $errors = [];

    private function __construct()
    {
    }

    /**
     * @param array<string, mixed>        $input   usually $_POST
     * @param array<string, string|array> $fields  field name => a FIELD_RULES
     *     key or a rule array. In an array, 'field' names a FIELD_RULES entry
     *     to start from and the other keys override it, e.g. the admin's
     *     optional new password: ['field' => 'users.password', 'required' => false].
     *     'same' names an earlier field whose value must be equal.
     * @param array<string, array>        $options field name => allowed values
     */
    public static function check(array $input, array $fields, array $options = []): self
    {
        $validator = new self();

        foreach ($fields as $name => $rule) {
            $validator->checkField($name, self::resolveRule($rule), $input[$name] ?? null, $options[$name] ?? null);
        }

        return $validator;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string, string> one translated message per field */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * The cleaned values of all listed fields, also when the check failed, so
     * the form can show them again. Never print the password fields.
     *
     * @return array<string, string|null>
     */
    public function values(): array
    {
        return $this->values;
    }

    /**
     * Adds an error that only a model can find, e.g. an email already in use.
     * The first error of a field stays.
     *
     * @param array<string, scalar> $placeholders
     */
    public function addError(string $field, string $translationKey, array $placeholders = []): void
    {
        $this->errors[$field] ??= trans($translationKey, $placeholders);
    }

    private static function resolveRule(string|array $rule): array
    {
        if (is_string($rule)) {
            $rule = ['field' => $rule];
        }

        if (!isset($rule['field'])) {
            return $rule;
        }

        if (!isset(self::FIELD_RULES[$rule['field']])) {
            throw new LogicException("Unknown field rule: {$rule['field']}");
        }

        return $rule + self::FIELD_RULES[$rule['field']];
    }

    private function checkField(string $name, array $rule, mixed $raw, ?array $options): void
    {
        $type = $rule['type'] ?? null;
        $value = self::clean($raw, $type, !empty($rule['multiline']));

        if ($value === false) {
            $this->values[$name] = null;
            $this->addError($name, 'validation.invalid');
            return;
        }

        $this->values[$name] = $value;

        if ($value === null && !empty($rule['required'])) {
            $this->addError($name, 'validation.required');
            return;
        }

        // Compared even when empty: a filled password needs its confirmation.
        if (isset($rule['same']) && $value !== $this->values[$rule['same']]) {
            $this->addError($name, 'validation.same');
            return;
        }

        if ($value === null) {
            return;
        }

        $length = mb_strlen($value, 'UTF-8');

        if (isset($rule['min']) && $length < $rule['min']) {
            $this->addError($name, 'validation.min', ['min' => $rule['min']]);
        } elseif (isset($rule['max']) && $length > $rule['max']) {
            $this->addError($name, 'validation.max', ['max' => $rule['max']]);
        } else {
            $this->checkType($name, $rule, $value, $options);
        }
    }

    private function checkType(string $name, array $rule, string $value, ?array $options): void
    {
        $type = $rule['type'] ?? null;

        $errorKey = match ($type) {
            null, 'password_confirm', 'current_password' => null,
            'email'           => self::errorUnless(filter_var($value, FILTER_VALIDATE_EMAIL) !== false, 'email'),
            'phone'           => self::errorUnless(self::matchesAll($rule['patterns'], $value), 'phone'),
            'url'             => self::errorUnless(self::isWebAddress($value), 'url'),
            'date_from_today' => self::dateError($value),
            'option'          => self::errorUnless(self::isOption($name, $value, $options), 'option'),
            'password'        => self::passwordError($rule, $value),
            default           => throw new LogicException("Unknown field type: $type"),
        };

        if ($errorKey !== null) {
            $this->addError($name, "validation.$errorKey");
        }
    }

    private static function errorUnless(bool $valid, string $errorKey): ?string
    {
        return $valid ? null : $errorKey;
    }

    /** @param list<string> $patterns */
    private static function matchesAll(array $patterns, string $value): bool
    {
        foreach ($patterns as $pattern) {
            if (preg_match("~$pattern~uD", $value) !== 1) {
                return false;
            }
        }

        return true;
    }

    /** The scheme check keeps javascript: and data: links out. */
    private static function isWebAddress(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $value) === 1;
    }

    private static function isOption(string $name, string $value, ?array $options): bool
    {
        if ($options === null) {
            throw new LogicException("No allowed values given for field: $name");
        }

        // IDs from the database are integers, form values are strings.
        return in_array($value, array_map('strval', $options), true);
    }

    private static function dateError(string $value): ?string
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        // Formatting it back rejects dates PHP would roll over (2026-02-30).
        if ($date === false || $date->format('Y-m-d') !== $value) {
            return 'date';
        }

        // Y-m-d strings sort like dates, so plain comparison works.
        return $value < date('Y-m-d') ? 'date_from_today' : null;
    }

    private static function passwordError(array $rule, string $password): ?string
    {
        if (strlen($password) > $rule['max_bytes']) {
            return 'password_max';
        }

        return self::errorUnless(self::matchesAll($rule['patterns'], $password), 'password');
    }

    /**
     * The normalized text, null for empty input, or false for input that no
     * field accepts: an array, broken UTF-8 or control characters.
     */
    private static function clean(mixed $raw, ?string $type, bool $multiline): string|null|false
    {
        if ($raw === null) {
            return null;
        }

        if (!is_string($raw) || !mb_check_encoding($raw, 'UTF-8')) {
            return false;
        }

        // Control characters except tab and line breaks; also keeps NUL bytes
        // away from password_hash(), which throws on them.
        if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $raw) === 1) {
            return false;
        }

        if (in_array($type, self::SECRET_TYPES, true)) {
            return $raw === '' ? null : $raw;
        }

        // Browsers send a line break as CRLF. Counted as one character, like
        // in JavaScript, where a textarea's value has only LF.
        $text = str_replace(["\r\n", "\r"], "\n", $raw);

        if (!$multiline) {
            $text = preg_replace('/[' . self::DIRECTION_CONTROLS . ']+/u', '', $text);
            $text = preg_replace('/\s+/u', ' ', $text);
        }

        // The lookbehind tries each run of blanks only once. Without it, a long
        // run inside a text takes quadratic time when PCRE's JIT is off.
        $text = preg_replace(
            '/^[' . self::BLANK_AT_START . ']+|(?<![' . self::BLANK . '])[' . self::BLANK . ']+$/uD',
            '',
            $text
        );

        if ($type === 'email') {
            $text = mb_strtolower($text, 'UTF-8');
        } elseif ($type === 'phone') {
            // \p{Cf}: hidden direction marks in numbers copied from Arabic text.
            $text = preg_replace('/[\s\p{Pd}\p{Cf}]+/u', '', strtr($text, self::ARABIC_DIGITS));
        }

        return $text === '' ? null : $text;
    }
}
