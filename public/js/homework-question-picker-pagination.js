(function () {
    const state = {
        activeFilter: 'all',
        keyword: '',
        monHocId: '',
        categoryId: '',
        tag: '',
        pages: { group: 1, single: 1 },
        hasMore: { group: false, single: false },
        loading: false,
        searchVersion: 0,
        debounceTimer: null,
        controller: null,
        filterOptionsPromise: null
    };

    const getQuestionKey = (question) => `${question.source || 'bank'}:${question.id}`;

    const setLoadMoreState = () => {
        const wrap = document.getElementById('qLoadMoreWrap');
        const button = document.getElementById('qLoadMoreButton');
        const label = document.getElementById('qLoadMoreLabel');
        const icon = document.getElementById('qLoadMoreIcon');

        if (!wrap || !button || !label) {
            return;
        }

        const types = state.activeFilter === 'all' ? ['group', 'single'] : [state.activeFilter];
        wrap.hidden = !types.some((type) => state.hasMore[type]);
        button.disabled = state.loading;
        button.setAttribute('aria-busy', state.loading ? 'true' : 'false');
        icon?.classList.toggle('fa-arrow-down', !state.loading);
        icon?.classList.toggle('fa-spinner', state.loading);
        icon?.classList.toggle('fa-spin', state.loading);
        label.textContent = state.loading
            ? 'Đang tải...'
            : (state.activeFilter === 'group'
                ? 'Tải thêm câu hỏi nhóm'
                : (state.activeFilter === 'single' ? 'Tải thêm câu hỏi đơn' : 'Tải thêm câu hỏi'));
    };

    const updatePagination = (pagination) => {
        ['group', 'single'].forEach((type) => {
            if (!pagination?.[type]) {
                return;
            }

            state.pages[type] = Number(pagination[type].page || 1);
            state.hasMore[type] = Boolean(pagination[type].has_more);
        });
    };

    const syncMetadataFilterState = () => {
        const disabled = state.activeFilter === 'group';

        ['qSearchCategory', 'qSearchTag'].forEach((id) => {
            const control = document.getElementById(id);

            if (control) {
                control.disabled = disabled;
                control.setAttribute('aria-disabled', disabled ? 'true' : 'false');
                window.CenterSearchableSelect?.sync(control);
            }
        });
    };

    const requestPage = async (type, page, signal = null) => {
        const params = new URLSearchParams({
            q: state.keyword,
            mon_hoc_id: state.monHocId,
            category_id: state.categoryId,
            tag: state.tag,
            type,
            page: String(page)
        });
        const response = await fetch(`/admincp/center/ajax-search-homework-questions?${params.toString()}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        return response.json();
    };

    const mergeItems = (items) => {
        const currentItems = Array.isArray(window._searchData) ? window._searchData : [];
        const existingKeys = new Set(currentItems.map(getQuestionKey));

        items.forEach((item) => {
            const key = getQuestionKey(item);

            if (!existingKeys.has(key)) {
                currentItems.push(item);
                existingKeys.add(key);
            }
        });

        window._searchData = currentItems;
    };

    const showSearchError = () => {
        const results = document.getElementById('qSearchResults');

        if (results) {
            results.innerHTML = '<div style="font-size:12px;color:#dc2626;padding:25px;text-align:center">Lỗi tải danh sách câu hỏi. Vui lòng thử lại.</div>';
        }
    };

    const runSearch = async (version) => {
        state.controller?.abort();
        state.controller = new AbortController();

        try {
            const payload = await requestPage('all', 1, state.controller.signal);

            if (version !== state.searchVersion) {
                return;
            }

            window._searchData = Array.isArray(payload.items) ? payload.items : [];
            state.pages = { group: 1, single: 1 };
            state.hasMore = { group: false, single: false };
            updatePagination(payload.pagination || {});
            window.renderQuestionSearchResults(window._searchData);
            setLoadMoreState();
        } catch (error) {
            if (error.name === 'AbortError' || version !== state.searchVersion) {
                return;
            }

            console.error('Question search error:', error);
            window._searchData = [];
            showSearchError();
            setLoadMoreState();
        }
    };

    window.searchQuestions = function (keyword) {
        const results = document.getElementById('qSearchResults');
        const summary = document.getElementById('qSearchSummary');
        const subject = document.getElementById('search_mon_hoc');
        const category = document.getElementById('qSearchCategory');
        const tag = document.getElementById('qSearchTag');
        state.keyword = String(keyword || '').trim();
        state.monHocId = String(subject?.value || '');
        state.categoryId = String(category?.value || '');
        state.tag = String(tag?.value || '').trim();
        state.searchVersion += 1;
        state.hasMore = { group: false, single: false };
        state.loading = false;
        window._searchData = [];
        clearTimeout(state.debounceTimer);
        loadFilterOptions();
        setLoadMoreState();

        if (typeof window.renderQuestionSearchResults === 'function') {
            window.renderQuestionSearchResults([]);
        }

        if (results) {
            results.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Đang tải danh sách câu hỏi...</div>';
        }

        if (summary && !state.keyword && !state.monHocId) {
            summary.textContent = 'Đang tải danh sách câu hỏi mới nhất từ ngân hàng.';
        }

        const version = state.searchVersion;
        state.debounceTimer = setTimeout(() => runSearch(version), 250);
    };

    window.loadMoreHomeworkQuestions = async function () {
        if (state.loading) {
            return;
        }

        const types = (state.activeFilter === 'all' ? ['group', 'single'] : [state.activeFilter])
            .filter((type) => state.hasMore[type]);

        if (!types.length) {
            setLoadMoreState();
            return;
        }

        state.loading = true;
        setLoadMoreState();
        const version = state.searchVersion;

        try {
            const payloads = await Promise.all(types.map((type) => requestPage(type, state.pages[type] + 1)));

            if (version !== state.searchVersion) {
                return;
            }

            payloads.forEach((payload) => {
                mergeItems(Array.isArray(payload.items) ? payload.items : []);
                updatePagination(payload.pagination || {});
            });
            window.renderQuestionSearchResults(window._searchData);
        } catch (error) {
            console.error('Question load more error:', error);
            const summary = document.getElementById('qSearchSummary');

            if (summary) {
                summary.textContent = 'Không thể tải thêm câu hỏi. Vui lòng thử lại.';
            }
        } finally {
            state.loading = false;
            setLoadMoreState();
        }
    };

    const originalSetQuestionPickerFilter = window.setQuestionPickerFilter;

    if (typeof originalSetQuestionPickerFilter === 'function') {
        window.setQuestionPickerFilter = function (filter) {
            state.activeFilter = ['all', 'group', 'single'].includes(filter) ? filter : 'all';
            syncMetadataFilterState();
            originalSetQuestionPickerFilter(state.activeFilter);
            setLoadMoreState();
        };
    }

    window.refreshHomeworkQuestionLoadMore = setLoadMoreState;

    const loadFilterOptions = async () => {
        const category = document.getElementById('qSearchCategory');

        if (!category || category.dataset.loaded === 'true') {
            return;
        }

        if (state.filterOptionsPromise) {
            return state.filterOptionsPromise;
        }

        state.filterOptionsPromise = (async () => {
            try {
                const response = await fetch('/admincp/center/ajax-homework-question-filter-options', {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const payload = await response.json();

                (Array.isArray(payload.categories) ? payload.categories : []).forEach((item) => {
                    category.add(new Option(String(item.name || ''), String(item.id || '')));
                });
                category.dataset.loaded = 'true';
                window.CenterSearchableSelect?.sync(category);
            } catch (error) {
                state.filterOptionsPromise = null;
                console.error('Question filter options error:', error);
            }
        })();

        return state.filterOptionsPromise;
    };

    const bindMetadataFilters = () => {
        const category = document.getElementById('qSearchCategory');

        if (category && category.dataset.questionPickerBound !== 'true') {
            category.dataset.questionPickerBound = 'true';
            category.addEventListener('change', () => {
                window.searchQuestions(document.getElementById('qSearchInput')?.value || '');
            });
        }
    };

    bindMetadataFilters();
    syncMetadataFilterState();
    setLoadMoreState();
})();
