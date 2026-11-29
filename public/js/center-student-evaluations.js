document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.student-evaluation-page');
    const results = document.getElementById('student-evaluation-detail-results');
    const stats = document.getElementById('student-evaluation-detail-stats');
    const loadStatus = document.getElementById('student-evaluation-detail-load-status');
    let filter = document.getElementById('student-evaluation-session-filter');
    let activeRequest;
    let requestSequence = 0;
    let statusTimer;

    if (!page || !results || !stats || !loadStatus || !filter) {
        return;
    }

    const showStatus = (message, state = '') => {
        window.clearTimeout(statusTimer);
        loadStatus.textContent = message;
        loadStatus.dataset.state = state;

        if (state === 'success') {
            statusTimer = window.setTimeout(() => {
                loadStatus.textContent = '';
                loadStatus.dataset.state = '';
            }, 3000);
        }
    };

    const setLoading = isLoading => {
        results.inert = isLoading;
        results.setAttribute('aria-busy', isLoading ? 'true' : 'false');
        filter.setAttribute('aria-busy', isLoading ? 'true' : 'false');
    };

    const getFilterState = () => ({
        mobileOpen: filter.classList.contains('is-mobile-open'),
        collapsed: filter.classList.contains('is-collapsed'),
    });

    const restoreFilterState = (nextFilter, state) => {
        nextFilter.classList.toggle('is-mobile-open', state.mobileOpen);
        nextFilter.classList.toggle('is-collapsed', state.collapsed);
    };

    const bindFilter = () => {
        const dateFrom = filter.querySelector('[name="date_from"]');
        const dateTo = filter.querySelector('[name="date_to"]');
        const dateToVisible = filter.querySelector('#student-evaluation-date-to_visible');
        const rangeError = filter.querySelector('[data-date-range-error]');
        let serverError = rangeError && !rangeError.hidden ? rangeError.textContent.trim() : '';

        const validateDateRange = () => {
            const isInvalid = dateFrom?.value && dateTo?.value && dateTo.value < dateFrom.value;

            if (rangeError) {
                rangeError.textContent = isInvalid
                    ? 'Đến ngày phải bằng hoặc sau Từ ngày.'
                    : serverError;
                rangeError.hidden = !isInvalid && !serverError;
            }

            filter.classList.toggle('has-date-range-error', Boolean(isInvalid || serverError));
            dateToVisible?.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');

            return !isInvalid;
        };

        dateFrom?.addEventListener('change', () => {
            serverError = '';
            validateDateRange();
        });
        dateTo?.addEventListener('change', () => {
            serverError = '';
            validateDateRange();
        });
        filter.addEventListener('submit', event => {
            event.preventDefault();

            if (!validateDateRange()) {
                dateToVisible?.focus();

                return;
            }

            const url = new URL(filter.action, window.location.href);
            url.search = new URLSearchParams(new FormData(filter)).toString();
            load(url);
        });

        filter.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
            event.preventDefault();
            load(new URL(event.currentTarget.href, window.location.href));
        });

        validateDateRange();
    };

    const scrollToHash = url => {
        if (!url.hash) {
            return;
        }

        const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));

        if (target) {
            target.scrollIntoView({ block: 'start' });
        }
    };

    const load = async (inputUrl, { pushHistory = true } = {}) => {
        activeRequest?.abort();
        activeRequest = new AbortController();
        const currentRequest = ++requestSequence;
        const url = inputUrl instanceof URL ? inputUrl : new URL(inputUrl, window.location.href);
        const filterState = getFilterState();

        setLoading(true);
        showStatus('Đang tải buổi học…', 'loading');

        try {
            const response = await fetch(url.href, {
                signal: activeRequest.signal,
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Không tải được buổi học. Vui lòng thử lại.');
            }

            const documentHtml = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextFilter = documentHtml.getElementById('student-evaluation-session-filter');
            const nextStats = documentHtml.getElementById('student-evaluation-detail-stats');
            const nextResults = documentHtml.getElementById('student-evaluation-detail-results');

            if (!nextFilter || !nextStats || !nextResults) {
                throw new Error('Phiên đăng nhập có thể đã hết hạn. Vui lòng tải lại trang.');
            }

            if (currentRequest !== requestSequence) {
                return;
            }

            restoreFilterState(nextFilter, filterState);
            filter.replaceWith(nextFilter);
            filter = nextFilter;
            stats.replaceChildren(...nextStats.childNodes);
            results.replaceChildren(...nextResults.childNodes);
            window.CenterFormSelect?.initialize(filter);
            bindFilter();

            if (pushHistory) {
                window.history.pushState(null, '', url.href);
            }

            showStatus('Đã cập nhật buổi học.', 'success');
            scrollToHash(url);
        } catch (failure) {
            if (currentRequest === requestSequence && failure.name !== 'AbortError') {
                showStatus(`${failure.message} Kết quả trước đó được giữ nguyên.`, 'error');
            }
        } finally {
            if (currentRequest === requestSequence) {
                setLoading(false);
            }
        }
    };

    bindFilter();

    results.addEventListener('click', event => {
        const target = event.target instanceof Element ? event.target : null;
        const link = target?.closest('[data-ajax-pagination] a');

        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }

        event.preventDefault();
        load(new URL(link.href, window.location.href));
    });

    window.addEventListener('popstate', () => load(new URL(window.location.href), { pushHistory: false }));
});
