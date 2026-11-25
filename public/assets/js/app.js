'use strict';

/*
 * Loaded on every page: the menu button, messages, the language button and
 * the confirmation dialog. App is the one global object; api.js and
 * validation.js add to it.
 */
const App = (() => {
    const data = JSON.parse(document.getElementById('app-data').textContent);

    /** The path of base_url, without a slash at the end. */
    const basePath = new URL(data.baseUrl).pathname.replace(/\/$/, '');

    /** Replaces {name} placeholders, like trans() in PHP. */
    function fill(text, values = {}) {
        return text.replace(/\{(\w+)\}/g, (placeholder, name) => (
            Object.hasOwn(values, name) ? String(values[name]) : placeholder
        ));
    }

    /**
     * A translated string. The layout prints the keys the page names in its
     * jsStrings; an unknown key is returned as it is.
     */
    function trans(key, values = {}) {
        return Object.hasOwn(data.strings, key) ? fill(data.strings[key], values) : key;
    }

    /**
     * Shows a message in the same area as the messages from PHP.
     *
     * @param {'success'|'error'} type
     * @param {string} text already translated
     */
    function showMessage(type, text) {
        const area = document.getElementById('flash-area');

        // A repeated message moves to the end instead of filling the screen.
        for (const shown of area.querySelectorAll(`.flash-${type}`)) {
            if (shown.querySelector('.flash-text').textContent === text) {
                shown.remove();
            }
        }

        const message = document.getElementById(`flash-${type}`).content.firstElementChild.cloneNode(true);
        message.querySelector('.flash-text').textContent = text;
        area.append(message);
        // Many messages scroll inside the area; the new one is the last.
        area.scrollTop = area.scrollHeight;
    }

    return { basePath, fill, trans, showMessage };
})();

// Closing a message. The listener is on the document because messages come
// and go.
document.addEventListener('click', (event) => {
    const button = event.target.closest('.flash-close');

    if (button) {
        button.closest('.flash').remove();
        // The focus was on the button; without this it would be lost.
        document.getElementById('main').focus({ preventScroll: true });
    }
});

// The menu button of narrow screens.
(() => {
    const button = document.querySelector('.menu-toggle');

    // No menu while none of its pages is built (Unbuilt pages).
    if (!button) {
        return;
    }

    const menu = document.getElementById('site-menu');

    function setOpen(isOpen) {
        menu.classList.toggle('is-open', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    }

    button.addEventListener('click', () => setOpen(!menu.classList.contains('is-open')));

    document.addEventListener('keydown', (event) => {
        const isDialogOpen = document.querySelector('dialog[open]') !== null;

        if (event.key === 'Escape' && !isDialogOpen && menu.classList.contains('is-open')) {
            setOpen(false);
            button.focus();
        }
    });
})();

// The language button returns to the URL as it is now: a live search changes
// the query without loading the page. Empty means this URL shows no page.
document.querySelector('.language-form').addEventListener('submit', (event) => {
    const field = event.target.elements.return;

    if (field.value !== '' && location.pathname.startsWith(App.basePath)) {
        field.value = (location.pathname.slice(App.basePath.length) || '/') + location.search;
    }
});

// <form data-confirm="translated question">: asks before the form is sent
// (Confirmation). Scripts that check the form listen on the form itself, so
// they come first, and a refused form asks nothing.
(() => {
    let dialog = null;
    let question = null;
    let asked = null;
    let confirmed = null;

    function makeButton(text, className, onClick) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `button ${className}`;
        button.textContent = text;
        button.addEventListener('click', onClick);

        return button;
    }

    function createDialog() {
        dialog = document.createElement('dialog');
        dialog.className = 'dialog';
        dialog.setAttribute('aria-labelledby', 'dialog-question');

        question = document.createElement('p');
        question.id = 'dialog-question';

        const cancel = makeButton(App.trans('common.cancel'), 'button-secondary', () => dialog.close());
        cancel.autofocus = true;

        const buttons = document.createElement('div');
        buttons.className = 'dialog-buttons';
        buttons.append(cancel, makeButton(App.trans('common.confirm'), 'button-danger', send));

        dialog.append(question, buttons);
        document.body.append(dialog);
    }

    function send() {
        dialog.close();
        // Sent with the same button, so its name and value are included.
        confirmed = asked.form;
        asked.form.requestSubmit(asked.button);
        confirmed = null;
    }

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (event.defaultPrevented || form === confirmed || !form.dataset.confirm) {
            return;
        }

        event.preventDefault();

        if (!dialog) {
            createDialog();
        }

        asked = { form, button: event.submitter };
        question.textContent = form.dataset.confirm;
        dialog.showModal();
    });
})();
