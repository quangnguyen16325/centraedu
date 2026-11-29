@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link href="{{ asset('css/center-class-ui.css') }}?v={{ filemtime(public_path('css/center-class-ui.css')) }}" rel="stylesheet">

<div class="col-md-12 center-class-list-page">
    <x-center.page-header
        title="Lớp học"
        description="Quản lý các lớp học phần của trung tâm"
        icon="fa-users"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.lhp.create') }}" class="center-page-header-btn">
                <i class="fa fa-plus"></i> <span>Thêm lớp học</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        ['count' => $statsData['total'] ?? 0, 'label' => 'Tổng lớp', 'icon' => 'fa-users', 'type' => 'primary'],
        ['count' => $statsData['active'] ?? 0, 'label' => 'Đang diễn ra', 'icon' => 'fa-check', 'type' => 'success'],
        ['count' => $statsData['draft'] ?? 0, 'label' => 'Chưa diễn ra', 'icon' => 'fa-clock-o', 'type' => 'warning'],
        ['count' => $statsData['locked'] ?? 0, 'label' => 'Đã hoàn thành', 'icon' => 'fa-lock', 'type' => 'muted'],
    ]" />

    <x-center.filter-bar
        action="/admincp/center/lop-hoc"
        id="lhp-filter-form"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        :default-collapsed="empty($activeFilters)"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$search ?? ''"
        search-placeholder="Nhập chính xác tên/mã lớp, tên/mã/email học viên hoặc giáo viên..."
        reset-url="/admincp/center/lop-hoc"
    >
        <x-slot name="fields">
            <input type="hidden" name="sort" id="filterFormSort" value="{{ $sort ?? '' }}">
            <x-center.searchable-select id="filter-program" name="program_id" :options="$programSelectOptions" :selected="$programId" placeholder="Chương trình" label="Chương trình" search-placeholder="Tìm chương trình..." />
            <x-center.searchable-select id="filter-khoa-hoc" name="khoa_hoc_id" :options="$courseSelectOptions" :selected="$khoaHocId" placeholder="Khóa học" label="Khóa học" search-placeholder="Tìm khóa học..." />
            <x-center.searchable-select id="filter-teacher" name="giang_vien_id" :options="$teacherSelectOptions" :selected="$giangVienId" placeholder="Giảng viên" label="Giảng viên" search-placeholder="Tìm theo tên, mã GV hoặc email..." />
            <x-center.form-select id="filter-status" name="trang_thai" :options="$statusSelectOptions" :selected="$status" placeholder="Trạng thái" label="Trạng thái" />
            <x-center.form-select id="filter-type" name="loai" :options="$classTypeSelectOptions" :selected="$loai" placeholder="Loại lớp" label="Loại lớp" />
        </x-slot>
    </x-center.filter-bar>

    <form id="classQuickSearchForm" class="hv-quick-search" action="/admincp/center/lop-hoc" method="GET" role="search">
        @foreach(request()->except(['search', 'sort', 'page']) as $key => $value)
            @if(is_scalar($value))
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <div class="hv-quick-search__input">
            <i class="fa fa-search hv-quick-search__icon" aria-hidden="true"></i>
            <input id="classQuickSearchInput" type="search" name="search" value="{{ $search ?? '' }}" placeholder="Nhập chính xác tên/mã lớp, tên/mã/email học viên hoặc giáo viên..." aria-label="Tìm nhanh lớp học">
        </div>
        <div class="hv-quick-search__sort">
            <label for="classQuickSort"><i class="fa fa-sort-amount-desc" aria-hidden="true"></i> Sắp xếp theo</label>
            <x-center.form-select
                id="classQuickSort"
                name="sort"
                :options="$sortSelectOptions"
                :selected="(string)($sort ?? '')"
                :show-placeholder="false"
            />
        </div>
    </form>

    <div id="lhp-table-container">
        @include('trungtam.lophocphan._table')
    </div>
</div>

<div class="class-list-toast" id="classListToast" role="status" aria-live="polite"></div>

<div class="class-delete-modal" id="classDeleteModal" aria-hidden="true">
    <div class="class-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="classDeleteModalTitle">
        <div class="class-delete-header" id="classDeleteModalTitle">
            <span class="class-delete-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
            Xác nhận xóa lớp học
        </div>
        <div class="class-delete-content">Lớp học sẽ bị xóa. Dữ liệu lịch sử vẫn được giữ lại.</div>
        <div class="class-delete-actions">
            <button type="button" class="class-delete-button" data-class-delete-modal-action="cancel">Hủy</button>
            <button type="button" class="class-delete-button class-delete-button-danger" data-class-delete-modal-action="confirm">Xóa lớp học</button>
        </div>
    </div>
</div>

<script>
(function() {
    let pendingDeleteForm = null;
    let debounceTimer = null;
    let fetchController = null;

    function showClassListToast(message, isError = false) {
        if (window.toastr) {
            isError ? window.toastr.error(message) : window.toastr.success(message);
            return;
        }

        const toast = document.getElementById('classListToast');
        if (!toast) return;

        toast.textContent = message;
        toast.className = 'class-list-toast is-visible ' + (isError ? 'is-error' : 'is-success');
        clearTimeout(toast.hideTimer);
        toast.hideTimer = setTimeout(function() {
            toast.classList.remove('is-visible');
        }, 3200);
    }

    function closeVisibilityMenus(except = null) {
        document.querySelectorAll('[data-class-visibility].is-open').forEach(function(control) {
            if (control === except) return;
            control.classList.remove('is-open');
            control.querySelector('.class-visibility-toggle')?.setAttribute('aria-expanded', 'false');
            const menu = control.querySelector('.class-visibility-menu');
            if (menu) menu.hidden = true;
        });
    }

    function updateVisibilityControl(control, data) {
        const toggle = control.querySelector('.class-visibility-toggle');
        const icon = toggle?.querySelector('.fa:first-child');
        const label = toggle?.querySelector('span');

        if (icon) icon.className = 'fa ' + data.icon;
        if (label) label.textContent = data.label;

        control.querySelectorAll('[data-visibility-option]').forEach(function(option) {
            const isActive = option.dataset.visibilityOption === data.participant_visibility;
            option.classList.toggle('is-active', isActive);
            option.setAttribute('aria-checked', isActive ? 'true' : 'false');
        });
    }

    window.filterCoursesByProgram = function() {
        const programSelect = document.querySelector('select[name="program_id"]');
        const courseSelect = document.querySelector('select[name="khoa_hoc_id"]');

        if (!programSelect || !courseSelect) return;

        const selectedProgram = programSelect.value;
        const courseOptions = courseSelect.querySelectorAll('option');

        courseOptions.forEach(opt => {
            const progId = opt.getAttribute('data-program');

            if (!opt.value) return;

            if (!selectedProgram || progId === selectedProgram) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';

                if (opt.selected) {
                    courseSelect.value = '';
                }
            }
        });

        window.CenterSearchableSelect?.sync(courseSelect);
    };

    function refreshTable(targetUrl = null, pushState = true) {
        const form = document.getElementById('lhp-filter-form');
        const container = document.getElementById('lhp-table-container');

        if (!container) return;

        if (fetchController) {
            fetchController.abort();
        }
        fetchController = new AbortController();

        let requestUrl;
        if (targetUrl) {
            const urlObj = new URL(targetUrl, window.location.origin);
            if (form) {
                const formData = new FormData(form);
                for (const [key, val] of formData.entries()) {
                    if (val !== null && val !== '' && !urlObj.searchParams.has(key)) {
                        urlObj.searchParams.set(key, val);
                    }
                }
            }
            requestUrl = urlObj.pathname + urlObj.search;
        } else if (form) {
            const formData = new FormData(form);
            const params = new URLSearchParams();
            for (const [key, val] of formData.entries()) {
                if (val !== null && val !== '') {
                    params.append(key, val);
                }
            }
            const queryString = params.toString();
            requestUrl = window.location.pathname + (queryString ? '?' + queryString : '');
        } else {
            requestUrl = window.location.pathname;
        }

        container.style.opacity = '0.5';

        fetch(requestUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml, */*'
            },
            signal: fetchController.signal
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.text();
        })
        .then(html => {
            container.innerHTML = html;
            container.style.opacity = '1';

            if (pushState && requestUrl !== (window.location.pathname + window.location.search)) {
                window.history.pushState({ path: requestUrl }, '', requestUrl);
            }

            if (window.filterCoursesByProgram) {
                window.filterCoursesByProgram();
            }
        })
        .catch(err => {
            if (err.name === 'AbortError') return;
            container.style.opacity = '1';
        });
    }

    function debounceFetch() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            refreshTable();
        }, 350);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('lhp-filter-form');
        const classDeleteModal = document.getElementById('classDeleteModal');

        filterCoursesByProgram();

        if (form) {
            const programSelect = form.querySelector('select[name="program_id"]');
            const filterSearchInput = form.querySelector('input[name="search"]');
            const filterSortInput = document.getElementById('filterFormSort');
            const quickSearchForm = document.getElementById('classQuickSearchForm');
            const quickSearchInput = document.getElementById('classQuickSearchInput');
            const quickSortSelect = document.getElementById('classQuickSort');

            if (programSelect) {
                programSelect.addEventListener('change', function() {
                    filterCoursesByProgram();
                });
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                refreshTable();
            });

            form.querySelectorAll('select').forEach(select => {
                select.addEventListener('change', function() {
                    clearTimeout(debounceTimer);
                    refreshTable();
                });
            });

            form.querySelectorAll('input[type="text"]').forEach(input => {
                input.addEventListener('input', function() {
                    if (input === filterSearchInput && quickSearchInput && quickSearchInput.value !== input.value) {
                        quickSearchInput.value = input.value;
                    }
                    debounceFetch();
                });
            });

            if (quickSearchInput) {
                quickSearchInput.addEventListener('input', function() {
                    if (filterSearchInput) {
                        filterSearchInput.value = quickSearchInput.value;
                    }
                    debounceFetch();
                });
            }

            if (quickSortSelect) {
                quickSortSelect.addEventListener('change', function() {
                    if (filterSortInput) {
                        filterSortInput.value = quickSortSelect.value;
                    }
                    clearTimeout(debounceTimer);
                    refreshTable();
                });
            }

            if (quickSearchForm) {
                quickSearchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (filterSearchInput && quickSearchInput) {
                        filterSearchInput.value = quickSearchInput.value;
                    }
                    if (filterSortInput && quickSortSelect) {
                        filterSortInput.value = quickSortSelect.value;
                    }
                    clearTimeout(debounceTimer);
                    refreshTable();
                });
            }
        }

        document.addEventListener('click', function(e) {
            const studentWrapper = e.target.closest('[data-class-students-wrapper]');
            if (studentWrapper) {
                const selection = window.getSelection();
                if (selection && selection.toString().trim().length > 0) {
                    return;
                }

                e.preventDefault();

                const collapsedSpan = studentWrapper.querySelector('.class-students-collapsed');
                const expandedSpan = studentWrapper.querySelector('.class-students-expanded');
                if (!collapsedSpan || !expandedSpan) return;

                const willExpand = !collapsedSpan.hidden;
                collapsedSpan.hidden = willExpand;
                expandedSpan.hidden = !willExpand;

                studentWrapper.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
                studentWrapper.setAttribute(
                    'title',
                    willExpand
                        ? (studentWrapper.dataset.titleExpanded || 'Nhấn vào chỗ bất kỳ để rút gọn')
                        : (studentWrapper.dataset.titleCollapsed || 'Nhấn vào danh sách để hiện toàn bộ')
                );
                studentWrapper.classList.toggle('is-expanded', willExpand);
                return;
            }

            const visibilityToggle = e.target.closest('.class-visibility-toggle');
            if (visibilityToggle) {
                e.preventDefault();
                const control = visibilityToggle.closest('[data-class-visibility]');
                const menu = control?.querySelector('.class-visibility-menu');
                if (!control || !menu || control.classList.contains('is-saving')) return;

                const willOpen = !control.classList.contains('is-open');
                closeVisibilityMenus(control);
                control.classList.toggle('is-open', willOpen);
                visibilityToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                menu.hidden = !willOpen;
                return;
            }

            const visibilityOption = e.target.closest('[data-visibility-option]');
            if (visibilityOption) {
                e.preventDefault();
                const control = visibilityOption.closest('[data-class-visibility]');
                const currentOption = control?.querySelector('.class-visibility-option.is-active');
                if (!control || control.classList.contains('is-saving')) return;

                if (currentOption === visibilityOption) {
                    closeVisibilityMenus();
                    return;
                }

                control.classList.add('is-saving');
                control.querySelector('.class-visibility-toggle')?.setAttribute('disabled', 'disabled');

                const payload = new URLSearchParams();
                payload.set('_method', 'PATCH');
                payload.set('participant_visibility', visibilityOption.dataset.visibilityOption);

                fetch(control.dataset.updateUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: payload.toString()
                })
                .then(async function(response) {
                    const data = await response.json().catch(function() { return {}; });
                    if (!response.ok) {
                        throw new Error(data.message || 'Không thể cập nhật trạng thái hiển thị.');
                    }
                    return data;
                })
                .then(function(data) {
                    updateVisibilityControl(control, data);
                    showClassListToast(data.message || 'Đã cập nhật trạng thái hiển thị.');
                })
                .catch(function(error) {
                    showClassListToast(error.message || 'Không thể cập nhật trạng thái hiển thị.', true);
                })
                .finally(function() {
                    control.classList.remove('is-saving');
                    control.querySelector('.class-visibility-toggle')?.removeAttribute('disabled');
                    closeVisibilityMenus();
                });
                return;
            }

            if (!e.target.closest('[data-class-visibility]')) {
                closeVisibilityMenus();
            }

            const paginationLink = e.target.closest('#lhp-table-container .center-pagination-wrapper a, #lhp-table-container .center-pagination a, #lhp-table-container .pagination a, #lhp-table-container [data-page]');
            if (paginationLink) {
                const href = paginationLink.getAttribute('href');
                if (href && href !== '#' && !href.startsWith('javascript:')) {
                    e.preventDefault();
                    e.stopPropagation();
                    refreshTable(href);
                    return;
                }
            }

            const resetBtn = e.target.closest('#lhp-filter-form .center-filter-btn-reset, a[href="/admincp/center/lop-hoc"]');
            if (resetBtn && form) {
                e.preventDefault();
                e.stopPropagation();
                form.querySelectorAll('input[type="text"]').forEach(input => input.value = '');
                form.querySelectorAll('select').forEach(select => {
                    select.value = '';
                    if (select.closest('[data-center-searchable-select]')) {
                        window.CenterSearchableSelect?.sync(select);
                    } else {
                        window.CenterFormSelect?.sync(select);
                    }
                });
                const filterSortInput = document.getElementById('filterFormSort');
                const quickSearchInput = document.getElementById('classQuickSearchInput');
                const quickSortSelect = document.getElementById('classQuickSort');
                if (filterSortInput) filterSortInput.value = '';
                if (quickSearchInput) quickSearchInput.value = '';
                if (quickSortSelect) {
                    quickSortSelect.value = '';
                    window.CenterFormSelect?.sync(quickSortSelect);
                }
                filterCoursesByProgram();
                clearTimeout(debounceTimer);
                refreshTable('/admincp/center/lop-hoc');
                return;
            }
        });

        window.addEventListener('popstate', function() {
            const params = new URLSearchParams(window.location.search);
            const searchValue = params.get('search') || '';
            const sortValue = params.get('sort') || '';
            if (form) {
                const filterSearchInput = form.querySelector('input[name="search"]');
                if (filterSearchInput) filterSearchInput.value = searchValue;
                form.querySelectorAll('select').forEach(select => {
                    const paramVal = params.get(select.name);
                    select.value = paramVal !== null ? paramVal : '';
                    if (select.closest('[data-center-searchable-select]')) {
                        window.CenterSearchableSelect?.sync(select);
                    } else {
                        window.CenterFormSelect?.sync(select);
                    }
                });
            }
            const filterSortInput = document.getElementById('filterFormSort');
            const quickSearchInput = document.getElementById('classQuickSearchInput');
            const quickSortSelect = document.getElementById('classQuickSort');
            if (filterSortInput) filterSortInput.value = sortValue;
            if (quickSearchInput) quickSearchInput.value = searchValue;
            if (quickSortSelect) {
                quickSortSelect.value = sortValue;
                window.CenterFormSelect?.sync(quickSortSelect);
            }
            refreshTable(window.location.href, false);
        });

        function closeClassDeleteModal(restoreFocus = true) {
            if (!classDeleteModal) return;
            classDeleteModal.classList.remove('is-visible');
            classDeleteModal.setAttribute('aria-hidden', 'true');

            if (restoreFocus && pendingDeleteForm) {
                const submitBtn = pendingDeleteForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.focus();
            }

            pendingDeleteForm = null;
        }

        if (classDeleteModal) {
            document.addEventListener('submit', function(e) {
                const deleteForm = e.target.closest('form[data-class-delete-form]');
                if (deleteForm) {
                    e.preventDefault();
                    pendingDeleteForm = deleteForm;
                    classDeleteModal.classList.add('is-visible');
                    classDeleteModal.setAttribute('aria-hidden', 'false');
                    const confirmBtn = classDeleteModal.querySelector('[data-class-delete-modal-action="confirm"]');
                    if (confirmBtn) confirmBtn.focus();
                }
            });

            classDeleteModal.addEventListener('click', function(e) {
                if (e.target.closest('[data-class-delete-modal-action="cancel"]')) {
                    closeClassDeleteModal();
                } else if (e.target.closest('[data-class-delete-modal-action="confirm"]')) {
                    if (pendingDeleteForm) {
                        const form = pendingDeleteForm;
                        closeClassDeleteModal(false);
                        form.submit();
                    }
                } else if (e.target === classDeleteModal) {
                    closeClassDeleteModal();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeVisibilityMenus();
                    if (classDeleteModal.classList.contains('is-visible')) {
                        closeClassDeleteModal();
                    }
                }
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                const wrapper = e.target?.closest ? e.target.closest('[data-class-students-wrapper]') : null;
                if (wrapper && e.target === wrapper) {
                    e.preventDefault();
                    wrapper.click();
                }
            }
        });
    });

    if (typeof jQuery !== 'undefined') {
        $(document).on('click', '.class-expand-button', function() {
            const button = $(this);
            const target = $('#' + button.attr('aria-controls'));
            const isExpanded = button.attr('aria-expanded') === 'true';

            if (isExpanded) {
                target.prop('hidden', true);
                button.attr('aria-expanded', 'false');
                return;
            }

            target.prop('hidden', false);
            button.attr('aria-expanded', 'true');

            if (target.data('loaded')) return;

            target.html('<div class="session-loading"><i class="fa fa-spinner fa-spin"></i> Đang tải buổi học...</div>');

            $.ajax({
                url: button.data('sessions-url'),
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(html) {
                    target.html(html);
                    target.data('loaded', true);
                },
                error: function() {
                    target.html('<div class="session-empty">Không thể tải danh sách buổi học.</div>');
                }
            });
        });

        $(document).on('click', '.session-load-more', function() {
            const button = $(this);
            const container = button.closest('.class-sessions');
            const classRow = button.closest('.class-row');
            const classId = classRow.data('class-id');
            const offset = button.data('next-offset');

            if (button.prop('disabled')) return;

            button.prop('disabled', true).text('Đang tải...');

            $.ajax({
                url: '/admincp/center/lop-hoc/' + classId + '/sessions',
                method: 'GET',
                data: { offset: offset },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(html) {
                    const nextContent = $('<div>').html(html);
                    container.find('.session-list').append(nextContent.find('.session-row'));
                    container.find('.session-list-footer').replaceWith(nextContent.find('.session-list-footer'));
                },
                error: function() {
                    button.prop('disabled', false).text('Thử lại');
                }
            });
        });

    }
})();
</script>
@stop
