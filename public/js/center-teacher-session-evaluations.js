(function () {
    'use strict';

    const form = document.getElementById('teacher-session-evaluation-filter');
    const results = document.getElementById('teacher-session-evaluation-results');
    const dateError = document.getElementById('teacher-evaluation-date-error');

    if (!form || !results || !dateError) {
        return;
    }

    let pending;

    const syncDateErrorState = () => {
        const from = form.elements.date_from.value;
        const to = form.elements.date_to.value;
        const invalid = Boolean(from && to && from > to);
        const fromVisible = document.getElementById('teacher-evaluation-date-from_visible');
        const toVisible = document.getElementById('teacher-evaluation-date-to_visible');
        form.classList.toggle('has-date-range-error', invalid);
        dateError.hidden = !invalid;
        dateError.textContent = invalid ? 'Ngày bắt đầu không thể lớn hơn ngày kết thúc.' : '';
        fromVisible?.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        toVisible?.setAttribute('aria-invalid', invalid ? 'true' : 'false');

        return invalid;
    };

    async function load(url) {
        pending?.abort();
        const controller = new AbortController();
        pending = controller;
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                signal: controller.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!response.ok || response.redirected) {
                throw new Error('Navigation required');
            }

            const documentResult = new DOMParser().parseFromString(await response.text(), 'text/html');
            const content = documentResult.getElementById('teacher-session-evaluation-results');

            if (!content) {
                throw new Error('Missing evaluation results');
            }

            if (controller.signal.aborted) {
                return;
            }

            results.innerHTML = content.innerHTML;
            window.CenterFormSelect?.initialize(results);
            history.pushState(null, '', url);
            results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.assign(url);
            }
        } finally {
            if (pending === controller) {
                results.removeAttribute('aria-busy');
                pending = null;
            }
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();

        if (syncDateErrorState()) {
            document.getElementById('teacher-evaluation-date-to_visible')?.focus();

            return;
        }

        const url = new URL(form.action, window.location.href);

        for (const [key, value] of new FormData(form)) {
            if (typeof value === 'string' && value.trim()) {
                url.searchParams.set(key, value.trim());
            }
        }

        load(url.href);
    });

    syncDateErrorState();

    results.addEventListener('click', event => {
        const target = event.target;
        const link = target instanceof Element ? target.closest('.center-pagination-wrapper a') : null;

        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();
        load(link.href);
    });

    window.addEventListener('popstate', () => window.location.reload());
})();
