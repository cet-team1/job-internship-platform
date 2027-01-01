'use strict';

/*
 * The one way to call the /api routes (S1-BE-9, Section 16, Fetch failures).
 *
 *   const result = await App.api(`/api/student/posts/${id}/save`, {
 *       method: 'POST',
 *       control: button,
 *   });
 *
 *   if (result.success) { ... result.data ... }
 *
 * options: method, data (an object; a GET sends it as the query) and control,
 * the button to disable and show as loading while the request runs.
 *
 * The promise always resolves, to the response format or, if there is no valid
 * answer, to a failure in the same format. The message is shown here, so
 * callers don't show it again; an answer that needs none has an empty one.
 */
(() => {
    function toFields(data) {
        // Without null and undefined, which would be sent as these words.
        return new URLSearchParams(
            Object.entries(data).filter(([, value]) => value !== null && value !== undefined)
        );
    }

    async function send(path, method, fields) {
        const isGet = method === 'GET';
        const query = isGet && fields.size > 0 ? `${path.includes('?') ? '&' : '?'}${fields}` : '';

        try {
            const response = await fetch(App.basePath + path + query, {
                method,
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: isGet ? null : fields,
            });
            const answer = await response.json();

            if (typeof answer?.success === 'boolean') {
                return answer;
            }
        } catch {
            // No connection, or an answer that is not JSON: see below.
        }

        return { success: false, message: App.trans('common.request_failed'), data: null, errors: null };
    }

    /** A success that changed nothing is a warning (Warnings). */
    function messageType({ success, data }) {
        if (!success) {
            return 'error';
        }

        return data?.changed === false ? 'warning' : 'success';
    }

    App.api = async (path, { method = 'GET', data = {}, control = null } = {}) => {
        const hadFocus = control !== null && control === document.activeElement;

        if (control) {
            control.disabled = true;
            App.setLoading(control, true);
        }

        const result = await send(path, method, toFields(data));

        if (control) {
            control.disabled = false;
            App.setLoading(control, false);

            // A disabled control loses the focus, and a keyboard user would
            // start again at the top of the page.
            if (hadFocus && document.activeElement === document.body) {
                control.focus();
            }
        }

        if (result.message !== '') {
            App.showMessage(messageType(result), result.message);
        }

        return result;
    };
})();
