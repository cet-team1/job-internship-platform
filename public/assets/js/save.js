'use strict';

/*
 * Save and Unsave (FR10), on post details and on Saved Jobs. The buttons are
 * printed hidden and shown here, so there is no button that does nothing
 * without JavaScript (Saved Jobs). api.js shows the server's message.
 *
 *   data-save-path, data-unsave-path  the two API paths
 *   data-saved="true|false"           the current state (post details)
 *   data-closed                       a Closed post: no Save (Save Closed)
 *   data-remove-card                  Saved Jobs: Unsave removes the card
 */
(() => {
    const count = document.getElementById('saved-count');

    /** Saved Jobs: the count, the empty texts and the focus after a removal. */
    function removeCard(button) {
        const list = document.getElementById('saved-list');
        const total = Math.max(0, Number(count.dataset.total) - 1);

        button.closest('.post-card').remove();
        count.dataset.total = String(total);
        count.textContent = total === 0
            ? App.trans('student.saved.none')
            : App.trans('student.saved.count', { count: total });

        if (total === 0) {
            document.getElementById('saved-browse').hidden = false;
            document.getElementById('saved-pagination').hidden = true;
        } else if (list.querySelector('.post-card') === null) {
            document.getElementById('saved-page-empty').hidden = false;
        }

        // The button is gone; the count tells what happened, as on Browse.
        count.focus();
    }

    /** Post details: the button turns into the other one, or goes. */
    function setSaved(button, isSaved) {
        if (!isSaved && button.hasAttribute('data-closed')) {
            button.remove();
            document.getElementById('main').focus({ preventScroll: true });
            return;
        }

        button.dataset.saved = String(isSaved);
        button.textContent = App.trans(isSaved ? 'student.saved.unsave' : 'student.saved.save');
    }

    async function toggle(button) {
        const isSaved = button.hasAttribute('data-remove-card') || button.dataset.saved === 'true';
        const path = isSaved ? button.dataset.unsavePath : button.dataset.savePath;
        const result = await App.api(path, { method: 'POST', control: button });

        if (result.success) {
            if (button.hasAttribute('data-remove-card')) {
                removeCard(button);
            } else {
                setSaved(button, result.data.saved);
            }
        } else if (!isSaved && result.data !== null) {
            // A refusal with data is the 422 of a post that closed after the
            // page was loaded; other failures keep the button to try again.
            button.setAttribute('data-closed', '');
            setSaved(button, false);
        }
    }

    for (const button of document.querySelectorAll('[data-unsave-path]')) {
        button.addEventListener('click', () => toggle(button));
        button.hidden = false;
    }
})();
