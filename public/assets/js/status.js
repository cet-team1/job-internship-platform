'use strict';

/*
 * Update Status (FR9, D-Q6) on the applicant page: the form sends the chosen
 * status through Fetch and the status badge changes in place. The form is
 * printed hidden and shown here, so there is no form that does nothing
 * without JavaScript. api.js shows the server's message.
 */
(() => {
    const form = document.getElementById('status-form');

    if (!form) {
        return;
    }

    const select = form.querySelector('select');
    const button = form.querySelector('button');
    const badge = document.getElementById('application-status');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const result = await App.api(form.dataset.statusPath, {
            method: 'POST',
            data: { status: select.value },
            control: button,
        });

        if (result.success) {
            const status = result.data.status;
            // The same class as partials/status-badge.php; the label is the
            // option's, already translated.
            badge.className = `badge badge-${status.replaceAll('_', '-')}`;
            badge.textContent = select.querySelector(`option[value="${status}"]`).textContent;
        }
    });

    form.hidden = false;
})();
