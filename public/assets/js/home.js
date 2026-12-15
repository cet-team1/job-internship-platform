'use strict';

/*
 * Home's search (FR7). The type and location filters are printed open, so
 * they work without JavaScript; here they go behind the Filters button, which
 * is printed hidden. The form itself is a normal GET to Browse Jobs /
 * Internships.
 */
(() => {
    const form = document.getElementById('hero-search');

    if (!form) {
        return;
    }

    const button = document.getElementById('hero-filters-toggle');
    const filters = document.getElementById('hero-filters');

    function setOpen(isOpen) {
        filters.hidden = !isOpen;
        button.setAttribute('aria-expanded', String(isOpen));
    }

    button.hidden = false;
    setOpen(false);

    button.addEventListener('click', () => {
        const isOpen = filters.hidden;

        setOpen(isOpen);

        if (isOpen) {
            filters.querySelector('select').focus();
        }
    });

    // An empty title, "All types" and "All locations" are no filter: leaving
    // them out keeps the address of Browse short. A disabled field is not sent.
    const fields = form.querySelectorAll('input[name], select[name]');

    form.addEventListener('submit', () => {
        for (const field of fields) {
            field.disabled = field.value.trim() === '';
        }
    });

    // Back from Browse, the browser may show the page as it was left.
    window.addEventListener('pageshow', () => {
        for (const field of fields) {
            field.disabled = false;
        }
    });
})();
