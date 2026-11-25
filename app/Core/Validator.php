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
     *   min, max   length in characters
     *   multiline  keeps line breaks; other fields become a single line
     *   type       email, phone, url, date_from_today, password,
     *              password_confirm, or option (one of the allowed values
     *              given to check())
     */
    public const FIELD_RULES = [
        'users.full_name' => ['required' => true, 'min' => 2, 'max' => 100],
        'users.email'     => ['required' => true, 'max' => 255, 'type' => 'email'],
        'users.phone'     => ['type' => 'phone'],
        'users.password'  => ['required' => true, 'type' => 'password'],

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
    private const SECRET_TYPES = ['password', 'password_confirm'];

    private const PASSWORD_MIN_CHARACTERS = 8;

    /** bcrypt ignores everything after byte 72 (Section 9.2). */
    private const PASSWORD_MAX_BYTES = 72;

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
            $this->checkType($name, $type, $value, $options);
        }
    }

    private function checkType(string $name, ?string $type, string $value, ?array $options): void
    {
        $errorKey = match ($type) {
            null, 'password_confirm' => null,
            'email'           => self::errorUnless(filter_var($value, FILTER_VALIDATE_EMAIL) !== false, 'email'),
            'phone'           => self::errorUnless(preg_match('/^\+?[0-9]{7,20}$/D', $value) === 1, 'phone'),
            'url'             => self::errorUnless(self::isWebAddress($value), 'url'),
            'date_from_today' => self::dateError($value),
            'option'          => self::errorUnless(self::isOption($name, $value, $options), 'option'),
            'password'        => self::passwordError($value),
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

    /** D-Q13; a special character is any punctuation or symbol. */
    private static function passwordError(string $password): ?string
    {
        if (strlen($password) > self::PASSWORD_MAX_BYTES) {
            return 'password_max';
        }

        $isStrong = mb_strlen($password, 'UTF-8') >= self::PASSWORD_MIN_CHARACTERS
            && preg_match('/\p{Lu}/u', $password) === 1
            && preg_match('/\p{Ll}/u', $password) === 1
            && preg_match('/[0-9]/', $password) === 1
            && preg_match('/[\p{P}\p{S}]/u', $password) === 1;

        return self::errorUnless($isStrong, 'password');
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
        // in JavaScript, so both sides agree on the length.
        $text = str_replace(["\r\n", "\r"], "\n", $raw);

        if (!$multiline) {
            $text = preg_replace('/\s+/u', ' ', $text);
        }

        $text = preg_replace('/^[\s\p{Z}\x{FEFF}]+|[\s\p{Z}\x{FEFF}]+$/uD', '', $text);

        if ($type === 'email') {
            $text = mb_strtolower($text, 'UTF-8');
        } elseif ($type === 'phone') {
            $text = preg_replace('/[\s\p{Pd}]+/u', '', strtr($text, self::ARABIC_DIGITS));
        }

        return $text === '' ? null : $text;
    }
}
