(function () {
    'use strict';

    const form = document.getElementById('student-lesson-filter');
    const results = document.getElementById('student-lesson-results');
    const dateError = document.getElementById('lesson-date-error');
    if (!form || !results || !dateError) {
        return;
    }

    let pending;

    const syncDateErrorState = () => {
        const from = form.elements.date_from.value;
        const to = form.elements.date_to.value;
        const invalid = Boolean(from && to && from > to);
        const fromVisible = document.getElementById('lesson-date-from_visible');
        const toVisible = document.getElementById('lesson-date-to_visible');
        form.classList.toggle('has-date-range-error', invalid);
        fromVisible.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        toVisible.setAttribute('aria-invalid', invalid ? 'true' : 'false');

        return invalid;
    };

    async function load(url) {
        if (pending) {
            pending.abort();
        }

        const controller = new AbortController();
        pending = controller;
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                signal: controller.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok || response.redirected) {
                throw new Error('Navigation required');
            }

            const documentResult = new DOMParser().parseFromString(await response.text(), 'text/html');
            const content = documentResult.getElementById('student-lesson-results');
            if (!content) {
                throw new Error('Missing lesson results');
            }

            if (controller.signal.aborted) {
                return;
            }

            results.innerHTML = content.innerHTML;
            if (window.CenterFormSelect) {
                window.CenterFormSelect.initialize(results);
            }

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

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const from = form.elements.date_from.value;
        const to = form.elements.date_to.value;
        const invalid = from && to && from > to;
        const fromVisible = document.getElementById('lesson-date-from_visible');
        const toVisible = document.getElementById('lesson-date-to_visible');
        form.classList.toggle('has-date-range-error', Boolean(invalid));
        dateError.hidden = !invalid;
        dateError.textContent = invalid ? 'Ngày bắt đầu không thể lớn hơn ngày kết thúc.' : '';
        fromVisible.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        toVisible.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        if (invalid) {
            toVisible.focus();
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

    results.addEventListener('click', function (event) {
        const link = event.target.closest('.center-pagination-wrapper a');
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();
        load(link.href);
    });

    window.addEventListener('popstate', function () {
        window.location.reload();
    });
})();
