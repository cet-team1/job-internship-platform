'use strict';

/*
 * Checks forms that have data-rules, the JSON from Validator::clientRules()
 * (S1-BE-3, JS check). It is there for convenience: the server checks again.
 *
 * It repeats Validator::check() step by step and may be looser than PHP but
 * never stricter. It is looser only for email, web address and the content of
 * a file, and it leaves the allowed values of a choice to the server.
 */
(() => {
    const BYTES_PER_MB = 1024 * 1024;

    /** Types whose value is used exactly as typed, as in Validator. */
    const SECRET_TYPES = ['password', 'password_confirm'];

    // PHP's own filters are stricter. An email needs a dot in its domain or a
    // domain in brackets, a web address only printable ASCII.
    const EMAIL = /^[^]+@(?:\[[^]+\]|[^@]+\.[^@]+)$/;
    const WEB_ADDRESS = /^https?:\/\/[\x21-\x7E]+$/i;

    const utf8 = new TextEncoder();

    /** Validator::clean(): the text, null for empty, false for invalid. */
    function createCleaner(characters) {
        const inClass = (name) => `[${characters[name]}]`;
        const controls = new RegExp(inClass('controls'), 'u');
        const direction = new RegExp(`${inClass('direction')}+`, 'gu');
        const spaces = new RegExp(`${inClass('space')}+`, 'gu');
        const ends = new RegExp(
            `^${inClass('blank_at_start')}+|(?<!${inClass('blank')})${inClass('blank')}+$`,
            'gu'
        );
        const phoneSeparators = new RegExp(`${inClass('phone_separators')}+`, 'gu');
        const arabicDigits = new RegExp(`[${Object.keys(characters.arabic_digits).join('')}]`, 'gu');

        return (raw, rule) => {
            if (typeof raw !== 'string') {
                return null;
            }

            // What the browser sends for half of a character pair.
            let text = raw.toWellFormed();

            if (controls.test(text)) {
                return false;
            }

            if (SECRET_TYPES.includes(rule.type)) {
                return text === '' ? null : text;
            }

            text = text.replace(/\r\n?/g, '\n');

            if (!rule.multiline) {
                text = text.replace(direction, '').replace(spaces, ' ');
            }

            text = text.replace(ends, '');

            if (rule.type === 'email') {
                text = text.toLowerCase();
            } else if (rule.type === 'phone') {
                text = text
                    .replace(arabicDigits, (digit) => characters.arabic_digits[digit])
                    .replace(phoneSeparators, '');
            }

            return text === '' ? null : text;
        };
    }

    function matchesAll(patterns, value) {
        return patterns.every((pattern) => new RegExp(pattern, 'u').test(value));
    }

    function dateError(value, today) {
        const date = new Date(`${value}T00:00:00Z`);

        // Formatting it back rejects dates that roll over (2026-02-30).
        if (Number.isNaN(date.getTime()) || date.toISOString().slice(0, 10) !== value) {
            return 'date';
        }

        return value < today ? 'date_from_today' : null;
    }

    function passwordError(rule, value) {
        if (utf8.encode(value).length > rule.max_bytes) {
            return 'password_max';
        }

        return matchesAll(rule.patterns, value) ? null : 'password';
    }

    function typeError(rule, value, today) {
        switch (rule.type) {
            case 'email':
                return EMAIL.test(value) ? null : 'email';
            case 'phone':
                return matchesAll(rule.patterns, value) ? null : 'phone';
            case 'url':
                return WEB_ADDRESS.test(value) ? null : 'url';
            case 'date_from_today':
                return dateError(value, today);
            case 'password':
                return passwordError(rule, value);
            default:
                return null;
        }
    }

    /** Validator::checkField() for one form; returns a message key or null. */
    function createChecker(form, { fields, files, characters, today }) {
        const clean = createCleaner(characters);

        // Like PHP: the last value of a name, and only what would be sent.
        const read = (name) => new FormData(form).getAll(name).at(-1);

        function valueError(name) {
            const rule = fields[name];
            const value = clean(read(name), rule);

            if (value === false) {
                return 'invalid';
            }

            if (value === null && rule.required) {
                return 'required';
            }

            // An invalid value counts as empty here, as in PHP.
            if (rule.same && value !== (clean(read(rule.same), fields[rule.same]) || null)) {
                return 'same';
            }

            if (value === null) {
                return null;
            }

            // Code points: value.length counts an emoji as two.
            const { length } = [...value];

            if (rule.min !== undefined && length < rule.min) {
                return 'min';
            }

            if (rule.max !== undefined && length > rule.max) {
                return 'max';
            }

            return typeError(rule, value, today);
        }

        function fileError(name) {
            const rule = files[name];
            const file = read(name);

            // An empty file field sends a file without a name.
            if (!(file instanceof File) || file.name === '') {
                return rule.required ? 'validation.file_required' : null;
            }

            if (file.size > rule.max_mb * BYTES_PER_MB) {
                return 'validation.file_size';
            }

            const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';

            return rule.extensions.includes(extension) ? null : rule.type_error;
        }

        return (name) => {
            if (files[name]) {
                return fileError(name);
            }

            const error = valueError(name);

            return error === null ? null : `validation.${error}`;
        };
    }

    function watch(form) {
        const rules = JSON.parse(form.dataset.rules);
        const { fields, files, messages } = rules;
        const check = createChecker(form, rules);

        // A field that is not on the page is left to the server.
        const controls = new Map();
        for (const control of form.elements) {
            if (fields[control.name] || files[control.name]) {
                controls.set(control.name, control);
            }
        }

        const isWrong = (name) => controls.get(name).hasAttribute('aria-invalid');

        // Errors of the server, some of which only it can find (an email that
        // is already in use), stay until the value changes.
        const serverErrors = new Set([...controls.keys()].filter(isWrong));

        function show(name, key) {
            const control = controls.get(name);
            const error = document.getElementById(`${control.id}-error`);

            if (key === null) {
                control.removeAttribute('aria-invalid');
                error.textContent = '';
                return;
            }

            const limits = files[name] ? { max: files[name].max_mb } : fields[name];
            control.setAttribute('aria-invalid', 'true');
            error.textContent = App.fill(messages[key], limits);
        }

        /** Returns whether the field may be sent. */
        function checkField(name) {
            const key = check(name);

            if (key !== null || !serverErrors.has(name)) {
                show(name, key);
            }

            return key === null;
        }

        /** The fields that must be equal to this one. */
        const confirmationsOf = (name) => (
            [...controls.keys()].filter((other) => fields[other]?.same === name)
        );

        function onLeave(control) {
            const { name } = control;

            // A wrong field is checked while typing, so leaving it is no news.
            if (!isWrong(name)) {
                checkField(name);
            }

            for (const other of confirmationsOf(name)) {
                if (controls.get(other).value !== '') {
                    checkField(other);
                }
            }
        }

        // An error that appears while a button is pressed would move the
        // button away from under the pointer, and the click would be lost.
        let isPressed = false;
        let left = [];

        document.addEventListener('pointerdown', () => {
            isPressed = true;
        }, true);

        // A key too: the list of a select can swallow the release.
        for (const type of ['pointerup', 'pointercancel', 'keydown']) {
            document.addEventListener(type, () => {
                // After the click.
                setTimeout(() => {
                    isPressed = false;
                    left.splice(0).forEach(onLeave);
                });
            }, true);
        }

        form.addEventListener('focusout', ({ target }) => {
            // Still active: only the window lost the focus.
            if (!controls.has(target.name) || target === document.activeElement) {
                return;
            }

            if (isPressed) {
                left.push(target);
            } else {
                onLeave(target);
            }
        });

        form.addEventListener('input', ({ target }) => {
            const { name } = target;

            if (!controls.has(name)) {
                return;
            }

            serverErrors.delete(name);

            // A file is complete once it is chosen; its dialog took the focus.
            if (files[name] || isWrong(name)) {
                checkField(name);
            }

            confirmationsOf(name).filter(isWrong).forEach(checkField);
        });

        form.addEventListener('submit', (event) => {
            left = [];

            const wrong = [...controls.keys()].filter((name) => !checkField(name));

            if (wrong.length > 0) {
                // Also keeps the confirmation dialog of app.js closed.
                event.preventDefault();
                App.showMessage('error', App.t('common.fix_errors'));
                controls.get(wrong[0]).focus();
            }
        });
    }

    document.querySelectorAll('form[data-rules]').forEach(watch);
})();
