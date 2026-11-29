document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.student-evaluation-page');
    const results = document.getElementById('student-evaluation-class-results');
    const stats = document.getElementById('student-evaluation-class-stats');
    const loadStatus = document.getElementById('student-evaluation-class-load-status');
    let filter = document.getElementById('studentEvaluationFilter');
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
        filter.addEventListener('submit', event => {
            event.preventDefault();
            const url = new URL(filter.action, window.location.href);
            url.search = new URLSearchParams(new FormData(filter)).toString();
            load(url);
        });

        filter.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
            event.preventDefault();
            load(new URL(event.currentTarget.href, window.location.href));
        });
    };

    const load = async (inputUrl, { pushHistory = true } = {}) => {
        activeRequest?.abort();
        activeRequest = new AbortController();
        const currentRequest = ++requestSequence;
        const url = inputUrl instanceof URL ? inputUrl : new URL(inputUrl, window.location.href);
        const filterState = getFilterState();

        setLoading(true);
        showStatus('Đang tải danh sách lớp…', 'loading');

        try {
            const response = await fetch(url.href, {
                signal: activeRequest.signal,
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Không tải được danh sách lớp. Vui lòng thử lại.');
            }

            const documentHtml = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextFilter = documentHtml.getElementById('studentEvaluationFilter');
            const nextStats = documentHtml.getElementById('student-evaluation-class-stats');
            const nextResults = documentHtml.getElementById('student-evaluation-class-results');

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

            showStatus('Đã cập nhật danh sách lớp.', 'success');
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
