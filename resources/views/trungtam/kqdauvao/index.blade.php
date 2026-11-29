@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('hide_top_errors', true)

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-data-table.css') }}">

<style>
.entrance-result-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    color: #0f172a;
    font-family: Inter, system-ui, -apple-system, sans-serif;
}

.entrance-result-page .center-page-header,
.entrance-result-page .center-stat-cards,
.entrance-result-page .center-filter-bar {
    margin-bottom: 0 !important;
}

.entrance-result-results.is-loading {
    opacity: .58;
    pointer-events: none;
}

.entrance-result-ajax-error {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 13px;
    font-weight: 600;
}

.entrance-result-ajax-error[hidden] {
    display: none;
}

.entrance-result-filter-error {
    min-height: 16px;
    margin: 4px 0 0;
    overflow: hidden;
    color: #dc2626;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.4;
    text-overflow: ellipsis;
    visibility: hidden;
    white-space: nowrap;
}

.entrance-result-filter-error.is-visible {
    visibility: visible;
}

.entrance-result-date-to {
    position: relative;
}

.entrance-result-page .center-filter-fields > .entrance-result-exam-filter {
    flex-basis: 200px !important;
    max-width: 220px !important;
}

.entrance-result-page .center-filter-fields > .entrance-result-status-filter {
    flex-basis: 140px !important;
    max-width: 150px !important;
}

.entrance-result-page .center-filter-fields > .entrance-result-date-field {
    flex-basis: 160px !important;
    max-width: 170px !important;
}

@media (min-width: 768px) {
    .entrance-result-page .center-filter-content {
        padding-bottom: 26px !important;
    }

    .entrance-result-filter-error {
        position: absolute;
        top: 100%;
        left: 0;
        width: max-content;
        max-width: 300px;
    }
}

.entrance-result-page .center-form-date.is-invalid .center-form-date-visible,
.entrance-result-page .center-ss.is-invalid .center-ss__button {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, .08) !important;
}

.entrance-result-page .center-filter-actions > * {
    white-space: nowrap;
}

.entrance-result-score {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 76px;
    padding: 4px 8px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    background: #f8fafc;
    color: #0f172a;
    font-weight: 800;
    font-size: 13px;
    white-space: nowrap;
}

.pt-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.pt-badge--success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.pt-badge--danger {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

.entrance-result-empty {
    padding: 48px 20px !important;
    color: #64748b;
    text-align: center !important;
}

.entrance-result-empty i {
    display: block;
    margin-bottom: 10px;
    color: #cbd5e1;
    font-size: 36px;
}

.entrance-result-page a.center-data-cell-sub {
    color: var(--primary-color, #0d6efd);
    font-weight: 600;
    text-decoration: none;
}

.entrance-result-page a.center-data-cell-sub:hover {
    text-decoration: underline;
}

.entrance-result-page .center-data-table-scroll-hint {
    display: none !important;
}

.entrance-result-page .center-data-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

.entrance-result-page .center-data-table {
    width: 100% !important;
    min-width: 0 !important;
    table-layout: fixed !important;
}

.entrance-result-page .center-data-table th,
.entrance-result-page .center-data-table td {
    box-sizing: border-box;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.entrance-result-page .center-data-cell-main,
.entrance-result-page .center-data-cell-sub {
    white-space: normal !important;
    overflow-wrap: anywhere;
    word-break: break-word;
    line-height: 1.35;
}

.entrance-result-page .entrance-col-stt {
    width: 5%;
    text-align: center !important;
}

.entrance-result-page .entrance-col-candidate {
    width: 23%;
}

.entrance-result-page .entrance-col-email {
    width: 18%;
}

.entrance-result-page .entrance-col-exam {
    width: 18%;
}

.entrance-result-page .entrance-col-score {
    width: 9%;
    text-align: center !important;
}

.entrance-result-page .entrance-col-accuracy {
    width: 9%;
    text-align: center !important;
}

.entrance-result-page .entrance-col-submitted {
    width: 11%;
}

.entrance-result-page .entrance-col-action {
    width: 7%;
    text-align: center !important;
}

@media (min-width: 921px) and (max-width: 1366px) {
    .entrance-result-page .center-data-table-panel {
        padding: 14px 12px;
    }

    .entrance-result-page .center-data-table th,
    .entrance-result-page .center-data-table td {
        padding: 8px 6px !important;
        font-size: 11.5px !important;
    }

    .entrance-result-page .center-data-table th {
        white-space: normal !important;
        line-height: 1.25;
    }

    .entrance-result-page .entrance-result-score {
        min-width: 0;
        max-width: 100%;
        padding: 3px 6px;
        font-size: 11.5px;
        white-space: normal;
    }

    .entrance-result-page .pt-badge {
        padding: 2px 6px !important;
        font-size: 10px !important;
    }

    .entrance-result-page .center-act-btn {
        width: 30px;
        height: 30px;
    }
}

@media (max-width: 920px) {
    .entrance-result-page {
        gap: 16px;
    }

    .entrance-result-page .center-filter-fields > .entrance-result-exam-filter,
    .entrance-result-page .center-filter-fields > .entrance-result-status-filter,
    .entrance-result-page .center-filter-fields > .entrance-result-date-field {
        max-width: 100% !important;
    }

    .entrance-result-page .center-data-table-scroll-hint {
        display: none !important;
    }

    .entrance-result-page .center-data-table-wrap {
        overflow: visible;
        border: 0;
    }

    .entrance-result-page .center-data-table {
        min-width: 0 !important;
        table-layout: auto !important;
    }

    .entrance-result-page .center-data-table thead {
        display: none !important;
    }

    .entrance-result-page .center-data-table,
    .entrance-result-page .center-data-table tbody,
    .entrance-result-page .center-data-table tr,
    .entrance-result-page .center-data-table td {
        display: block !important;
        width: 100% !important;
    }

    .entrance-result-page .center-data-table tbody {
        display: grid !important;
        gap: 12px;
    }

    .entrance-result-page .center-data-table tbody tr {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
    }

    .entrance-result-page .center-data-table tbody td {
        display: flex !important;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 10px 14px !important;
        border-bottom: 1px solid #eef2f7;
        text-align: right !important;
    }

    .entrance-result-page .center-data-table tbody td::before {
        flex: 0 0 110px;
        color: #64748b;
        content: attr(data-label);
        font-size: 12px;
        font-weight: 700;
        text-align: left;
    }

    .entrance-result-page .center-data-table tbody td:first-child {
        display: none !important;
    }

    .entrance-result-page .center-data-table tbody td[data-label="Học viên"] > div,
    .entrance-result-page .center-data-table tbody td[data-label="Đề thi"] > div {
        margin-left: auto;
        text-align: right;
    }

    .entrance-result-page .center-data-table tbody td[data-label="Thao tác"] {
        justify-content: flex-end;
        border-bottom: 0;
    }

    .entrance-result-page .center-data-table tbody td[data-label="Thao tác"]::before {
        display: none;
    }

    .entrance-result-page .center-data-table tbody td.entrance-result-empty {
        display: block !important;
        text-align: center !important;
    }

    .entrance-result-page .center-data-table tbody td.entrance-result-empty::before {
        display: none;
    }
}

@media (max-width: 767.98px) {
    .entrance-result-page .center-filter-fields > .entrance-result-exam-filter,
    .entrance-result-page .center-filter-fields > .entrance-result-status-filter,
    .entrance-result-page .center-filter-fields > .entrance-result-date-field {
        flex-basis: auto !important;
    }
}
</style>

<div class="entrance-result-page" id="entranceTestResultPage">
    <x-center.page-header
        title="Kết quả kiểm tra đầu vào"
        description="Theo dõi điểm thi và tỷ lệ làm đúng của thí sinh kiểm tra đầu vào."
        icon="fa-bar-chart"
    >
        <x-slot:actions>
            <a href="/admincp/center/kiem-tra-dau-vao/quan-ly" class="center-page-header-btn">
                <i class="fa fa-list"></i> <span>Quản lý bài kiểm tra</span>
            </a>
            <a href="{{ $exportAllRoute }}" class="center-page-header-btn" id="entranceTestExportAll">
                <i class="fa fa-file-excel-o"></i> <span>Xuất tất cả</span>
            </a>
            <a href="{{ $exportNewContactsRoute }}" class="center-page-header-btn" id="entranceTestExportNewContacts">
                <i class="fa fa-address-book-o"></i> <span>Xuất contact mới</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <div id="entranceTestResultStats">
        <x-center.stat-cards :items="$statItems" />
    </div>

    <div class="entrance-result-ajax-error" id="entranceTestResultAjaxError" role="alert" hidden>
        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
        <span>Không thể tải kết quả. Vui lòng thử lại.</span>
    </div>

    <x-center.filter-bar
        id="entranceTestResultFilter"
        :action="$indexRoute"
        title="Bộ lọc kết quả"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search']"
        search-placeholder="Họ tên, email, SĐT hoặc mã HV..."
        :reset-url="$indexRoute"
    >
        <x-slot:fields>
            <x-center.searchable-select
                id="entranceTestFilter"
                name="test_id"
                label="Bài kiểm tra"
                placeholder="Tất cả bài kiểm tra"
                search-placeholder="Tìm bài kiểm tra..."
                :options="$testOptions"
                :selected="$filters['test_id']"
                class="entrance-result-exam-filter"
            />
            <x-center.form-select
                id="entranceTestStatusFilter"
                name="status"
                label="Đối tượng"
                placeholder="Tất cả đối tượng"
                :options="$statusOptions"
                :selected="$filters['status']"
                class="entrance-result-status-filter"
            />
            <div class="center-filter-field entrance-result-date-field">
                <label class="center-filter-label" for="entranceTestDateFrom_visible">Từ ngày</label>
                <x-center.form-date
                    id="entranceTestDateFrom"
                    name="date_from"
                    label="Từ ngày"
                    :value="$filters['date_from']"
                    class="{{ $errors->has('date_from') ? 'is-invalid' : '' }}"
                />
            </div>
            <div class="center-filter-field entrance-result-date-field entrance-result-date-to">
                <label class="center-filter-label" for="entranceTestDateTo_visible">Đến ngày</label>
                <x-center.form-date
                    id="entranceTestDateTo"
                    name="date_to"
                    label="Đến ngày"
                    :value="$filters['date_to']"
                    class="{{ $errors->has('date_to') ? 'is-invalid' : '' }}"
                />
                <p
                    class="entrance-result-filter-error {{ $errors->has('date_from') || $errors->has('date_to') ? 'is-visible' : '' }}"
                    title="{{ $errors->first('date_from') ?: $errors->first('date_to') }}"
                    role="alert"
                >
                    {{ $errors->first('date_from') ?: $errors->first('date_to') }}
                </p>
            </div>
        </x-slot:fields>

        <x-slot:actions>
            <button type="submit" class="center-filter-btn-submit">
                <i class="fa fa-filter"></i> Lọc
            </button>
            <a href="{{ $indexRoute }}" class="center-filter-btn-reset">
                <i class="fa fa-refresh"></i> Đặt lại
            </a>
        </x-slot:actions>
    </x-center.filter-bar>

    <div class="entrance-result-results" id="entranceTestResults" data-export-all-url="{{ $exportAllRoute }}" data-export-new-contacts-url="{{ $exportNewContactsRoute }}" aria-live="polite">
        <div class="center-data-table-panel">
            <div class="center-data-table-panel-head">
                <span class="center-data-table-panel-title">Danh sách kết quả kiểm tra đầu vào</span>
                <span class="center-data-table-panel-meta">
                    {{ $hasFilters ? 'Tìm thấy' : 'Hiển thị' }} {{ number_format($results->total()) }} bài làm
                </span>
            </div>

            <div class="center-data-table-scroll-hint">
                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table min-width="0" layout="fixed" label="Danh sách kết quả kiểm tra đầu vào">
                <x-slot:head>
                    <tr>
                        <th class="entrance-col-stt">STT</th>
                        <th class="entrance-col-candidate">Học viên</th>
                        <th class="entrance-col-email">Email</th>
                        <th class="entrance-col-exam">Đề thi</th>
                        <th class="entrance-col-score">Điểm</th>
                        <th class="entrance-col-accuracy">Tỷ lệ đúng</th>
                        <th class="entrance-col-submitted">Thời gian nộp</th>
                        <th class="entrance-col-action">Thao tác</th>
                    </tr>
                </x-slot:head>

                @forelse($results as $result)
                    <tr>
                        <td data-label="STT" class="entrance-col-stt" style="color:#64748b;font-weight:700">{{ $result->row_number }}</td>
                        <td data-label="Học viên" class="entrance-col-candidate">
                            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;min-width:0">
                                @if(!empty($result->candidate_masv) && $result->candidate_masv !== '—')
                                    <code style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;padding:2px 6px;border-radius:6px;font-size:11.5px;font-weight:700">{{ $result->candidate_masv }}</code>
                                @else
                                    <span style="color:#94a3b8;font-size:12px;font-weight:600">—</span>
                                @endif
                                <strong class="center-data-cell-main" title="{{ $result->candidate_name }}">{{ $result->candidate_name }}</strong>
                                @if(!empty($result->is_student))
                                    <span class="pt-badge pt-badge--student" style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;font-size:10px;padding:2px 8px;border-radius:10px;font-weight:700;display:inline-flex;align-items:center;gap:3px" title="Học viên của trung tâm">
                                        <i class="fa fa-graduation-cap"></i> Học viên
                                    </span>
                                @else
                                    <span class="pt-badge pt-badge--guest" style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;font-size:10px;padding:2px 8px;border-radius:10px;font-weight:700;display:inline-flex;align-items:center;gap:3px" title="Khách chưa có tài khoản trong hệ thống">
                                        <i class="fa fa-user-o"></i> Khách
                                    </span>
                                @endif
                            </div>
                            @if(!empty($result->candidate_phone) && $result->candidate_phone !== '—')
                                <div class="center-data-cell-sub" style="font-size:11px;color:#64748b;margin-top:3px">
                                    <span><i class="fa fa-phone"></i> {{ $result->candidate_phone }}</span>
                                </div>
                            @endif
                        </td>
                        <td data-label="Email" class="entrance-col-email">
                            @if(!empty($result->candidate_email) && $result->candidate_email !== '—')
                                <span class="center-data-cell-main" title="{{ $result->candidate_email }}">
                                    <i class="fa fa-envelope-o text-muted" style="margin-right:4px"></i>{{ $result->candidate_email }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td data-label="Đề thi" class="entrance-col-exam">
                            <div>
                                <strong class="center-data-cell-main" title="{{ $result->test_title }}">{{ $result->test_title }}</strong>
                                @if(!empty($result->exam_id) && $result->exam_title !== '—')
                                    <a href="/admincp/center/thi/{{ $result->exam_id }}/sua" class="center-data-cell-sub" title="Mở đề thi nguồn">
                                        {{ $result->exam_title }}
                                    </a>
                                @else
                                    <span class="center-data-cell-sub">{{ $result->exam_title }}</span>
                                @endif
                            </div>
                        </td>
                        <td data-label="Điểm" class="entrance-col-score">
                            <span class="entrance-result-score">{{ $result->score_display }}</span>
                        </td>
                        <td data-label="Tỷ lệ đúng" class="entrance-col-accuracy">
                            <span style="font-weight:700;color:#1e293b">{{ $result->accuracy_display }}</span>
                        </td>
                        <td data-label="Thời gian nộp" class="entrance-col-submitted">
                            <span class="center-data-cell-main">{{ $result->submitted_at_display }}</span>
                            <span class="center-data-cell-sub" style="font-size:11px">{{ $result->duration_display }}</span>
                        </td>
                        <td data-label="Thao tác" class="entrance-col-action">
                            <a href="{{ $result->detail_url }}" class="center-act-btn center-act-btn-view" title="Xem chi tiết bài làm" aria-label="Xem chi tiết lượt thi của {{ $result->candidate_name }}">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="entrance-result-empty">
                            <i class="fa fa-clipboard"></i>
                            {{ $hasFilters ? 'Không có bài làm nào phù hợp với bộ lọc.' : 'Chưa có kết quả kiểm tra đầu vào.' }}
                        </td>
                    </tr>
                @endforelse
            </x-center.data-table>
        </div>

        @if($results->total() > 0)
            <x-center.pagination :paginator="$results" :query="$filters" item-label="bài làm" />
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let activeRequest = null;

    const setFilterError = (message = '') => {
        const form = document.getElementById('entranceTestResultFilter');
        const error = form?.querySelector('.entrance-result-filter-error');
        const dateFrom = form?.querySelector('#entranceTestDateFrom')?.closest('.center-form-date');
        const dateTo = form?.querySelector('#entranceTestDateTo')?.closest('.center-form-date');

        dateFrom?.classList.toggle('is-invalid', Boolean(message));
        dateTo?.classList.toggle('is-invalid', Boolean(message));

        if (error) {
            error.textContent = message;
            error.title = message;
            error.classList.toggle('is-visible', Boolean(message));
        }
    };

    const validateDateRange = (form) => {
        const fromInput = form.elements.date_from;
        const toInput = form.elements.date_to;
        const from = fromInput?.value.trim() || '';
        const to = toInput?.value.trim() || '';

        if (from && to && to < from) {
            setFilterError('Đến ngày phải bằng hoặc sau Từ ngày.');
            return false;
        }

        setFilterError('');
        return true;
    };

    const loadResults = async (url, updateHistory = true, syncFilters = false) => {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;

        const results = document.getElementById('entranceTestResults');
        const stats = document.getElementById('entranceTestResultStats');

        results?.classList.add('is-loading');
        results?.setAttribute('aria-busy', 'true');
        document.getElementById('entranceTestResultAjaxError')?.setAttribute('hidden', '');

        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: request.signal,
            });

            if (response.status === 422) {
                const errors = (await response.json()).errors || {};
                setFilterError(errors.date_to?.[0] || errors.date_from?.[0] || 'Dữ liệu lọc không hợp lệ.');
                return;
            }

            if (!response.ok) {
                throw new Error('Unable to load entrance test results.');
            }

            const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = responseDocument.getElementById('entranceTestResults');
            const nextStats = responseDocument.getElementById('entranceTestResultStats');

            if (!results || !nextResults || !stats || !nextStats) {
                throw new Error('Entrance test result content is unavailable.');
            }

            stats.replaceWith(nextStats);
            results.replaceWith(nextResults);

            if (syncFilters) {
                const filter = document.getElementById('entranceTestResultFilter');
                if (filter) {
                    const parameters = new URL(url, window.location.origin).searchParams;
                    filter.elements.search.value = parameters.get('search') || '';
                    if (filter.elements.test_id) {
                        filter.elements.test_id.value = parameters.get('test_id') || '';
                        window.CenterSearchableSelect?.sync(filter.elements.test_id);
                    }
                    if (filter.elements.status) {
                        filter.elements.status.value = parameters.get('status') || '';
                        window.CenterFormSelect?.sync(filter.elements.status);
                    }
                    ['date_from', 'date_to'].forEach((field) => {
                        if (filter.elements[field]) {
                            filter.elements[field].value = parameters.get(field) || '';
                            window.CenterFormDate?.sync(filter.elements[field]);
                        }
                    });
                }
            }

            setFilterError('');

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            if ('AbortError' !== error.name) {
                document.getElementById('entranceTestResultAjaxError')?.removeAttribute('hidden');
            }
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                const currentResults = document.getElementById('entranceTestResults');
                currentResults?.classList.remove('is-loading');
                currentResults?.removeAttribute('aria-busy');
            }
        }
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('#entranceTestResultFilter');
        if (!form) return;

        event.preventDefault();
        if (!validateDateRange(form)) return;

        const url = new URL(form.action, window.location.origin);
        new FormData(form).forEach((value, key) => {
            if (typeof value === 'string' && value.trim()) {
                url.searchParams.set(key, value.trim());
            }
        });

        loadResults(url.toString());
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('#entranceTestResultFilter .center-filter-btn-reset, #entranceTestResults .center-pagination a');
        if (!link) return;

        event.preventDefault();
        setFilterError('');
        loadResults(link.href, true, true);
    });

    window.addEventListener('popstate', () => {
        loadResults(window.location.href, false, true);
    });
});
</script>
@stop
