'use strict';

/*
 * Browse Jobs / Internships (FR7, S1-BE-9): the filters ask /api/posts/search
 * while the visitor types or chooses, and the results change without a page
 * load. Without JavaScript the form is a normal GET form with the same results.
 */
(() => {
    const form = document.getElementById('post-filters');
    const list = document.getElementById('post-list');
    const count = document.getElementById('post-count');
    const pages = document.getElementById('post-pagination');
    const cardTemplate = document.getElementById('post-card-template');
    const submitButton = form.querySelector('.post-filters-submit');

    /** Typing waits this long for the next key before it asks the server. */
    const TYPING_DELAY = 300;

    let timer = null;
    // Answers can arrive out of order; only the newest request's counts.
    let latest = 0;
    // The address of the running search; null while none runs.
    let running = null;

    /** The filled-in filters, as the query of /posts and of the API. */
    function filters() {
        const data = new URLSearchParams();

        for (const [name, value] of new FormData(form)) {
            if (value.trim() !== '') {
                data.set(name, value);
            }
        }

        return data;
    }

    function pageUrl(query, page) {
        const pageQuery = new URLSearchParams(query);

        if (page > 1) {
            pageQuery.set('page', page);
        }

        const text = pageQuery.toString();

        return `${App.basePath}/posts${text === '' ? '' : `?${text}`}`;
    }

    function renderCard(post) {
        const card = cardTemplate.content.firstElementChild.cloneNode(true);
        // The type stripe and icon, as on a card from PHP.
        card.dataset.type = post.type_value;

        for (const field of card.querySelectorAll('[data-field]')) {
            field.textContent = post[field.dataset.field];
        }

        const link = card.querySelector('a[data-field]');

        if (link) {
            link.href = post.url;
        }

        return card;
    }

    /** The same links as partials/pagination.php. */
    function renderPagination(query, { page, total_pages: lastPage }) {
        if (lastPage === 0 || (lastPage === 1 && page === 1)) {
            pages.replaceChildren();
            return;
        }

        const items = document.createElement('ul');

        function add(content) {
            const item = document.createElement('li');
            item.append(content);
            items.append(item);
        }

        function link(number, content) {
            const anchor = document.createElement('a');
            anchor.href = pageUrl(query, number);
            anchor.append(content);

            return anchor;
        }

        function arrow(name, number) {
            const label = App.trans(`common.${name}_page`);
            const anchor = link(number, document.getElementById(`icon-${name}`).content.cloneNode(true));
            anchor.setAttribute('aria-label', label);
            anchor.dataset.tooltip = label;
            add(anchor);
        }

        if (page > 1) {
            arrow('previous', Math.min(page - 1, lastPage));
        }

        // The first, the last and the pages around the current one.
        const numbers = new Set([1]);
        for (let number = Math.max(1, Math.min(page, lastPage) - 1); number <= Math.min(page + 1, lastPage); number += 1) {
            numbers.add(number);
        }
        numbers.add(lastPage);

        let previous = 0;
        for (const number of numbers) {
            if (number === previous + 2) {
                add(link(number - 1, String(number - 1)));
            } else if (number > previous + 2) {
                add('…');
            }

            if (number === page) {
                const current = document.createElement('span');
                current.setAttribute('aria-current', 'page');
                current.textContent = String(number);
                add(current);
            } else {
                add(link(number, String(number)));
            }

            previous = number;
        }

        if (page < lastPage) {
            arrow('next', page + 1);
        }

        const nav = document.createElement('nav');
        nav.className = 'pagination';
        nav.setAttribute('aria-label', App.trans('common.pages'));
        nav.append(items);
        pages.replaceChildren(nav);
    }

    /** The Search button loads and the old results fade (Loading). */
    function setRunning(address) {
        running = address;
        App.setLoading(submitButton, address !== null);
        list.setAttribute('aria-busy', String(address !== null));
    }

    async function search(page = 1) {
        clearTimeout(timer);

        const query = filters();
        const address = pageUrl(query, page);

        // The same search again, e.g. a second click.
        if (address === running) {
            return false;
        }

        const data = Object.fromEntries(query);

        if (page > 1) {
            data.page = page;
        }

        latest += 1;
        const request = latest;
        setRunning(address);
        const result = await App.api('/api/posts/search', { data });

        // A newer search runs, and it is the one that is loading now.
        if (request !== latest) {
            return false;
        }

        setRunning(null);

        // api.js has shown the message of a failure; the old results stay.
        if (!result.success) {
            return false;
        }

        const { items, pagination } = result.data;

        list.replaceChildren(...items.map(renderCard));
        count.textContent = pagination.total === 0
            ? App.trans('public.browse.none')
            : App.trans('public.browse.count', { count: pagination.total });
        renderPagination(query, pagination);

        // The address shows the search, so it can be shared, reloaded and
        // kept by the language button.
        history.replaceState(null, '', pageUrl(query, pagination.page));

        return true;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search();
    });

    form.addEventListener('input', (event) => {
        if (event.target.name === 'q') {
            clearTimeout(timer);
            timer = setTimeout(search, TYPING_DELAY);
        }
    });

    form.addEventListener('change', (event) => {
        if (event.target.tagName === 'SELECT') {
            search();
        }
    });

    pages.addEventListener('click', async (event) => {
        const anchor = event.target.closest('a');

        if (!anchor) {
            return;
        }

        event.preventDefault();

        const page = Number(new URL(anchor.href).searchParams.get('page') ?? 1);

        if (await search(page)) {
            // The new page starts at the top of the results, and the focus
            // is not lost with the link that was clicked.
            count.focus();
        }
    });
})();
