@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
@include('trungtam.reports._layout')
<style>
    .student-history-detail {
        font-family: Inter, system-ui, sans-serif;
    }

    .student-history-detail__summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .student-history-detail__stat,
    .student-history-detail__teacher,
    .student-history-detail__table {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
    }

    .student-history-detail__stat {
        padding: 16px 18px;
    }

    .student-history-detail__stat span {
        display: block;
        margin-bottom: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .student-history-detail__stat strong {
        color: #0f172a;
        font-size: 25px;
    }

    .student-history-detail__stat--brand strong {
        color: var(--primary-color, #1E3A8A);
    }

    .student-history-detail__stat--success strong {
        color: #059669;
    }

    .student-history-detail__stat--info strong {
        color: #2563eb;
    }

    .student-history-detail__teacher {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding: 14px 18px;
    }

    .student-history-detail__teacher i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #475569;
    }

    .student-history-detail__teacher strong,
    .student-history-detail__teacher small {
        display: block;
    }

    .student-history-detail__teacher small {
        margin-top: 3px;
        color: #64748b;
    }

    .student-history-detail .scroll-hint-mobile {
        display: none;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin-bottom: 12px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #64748b;
        box-sizing: border-box;
        font-size: 13px;
        font-weight: 400;
    }

    .student-history-detail .center-data-table-wrap,
    .student-history-detail .student-history-detail__data-table,
    .student-history-detail .student-history-detail__data-table tbody,
    .student-history-detail .student-history-detail__data-table tbody tr,
    .student-history-detail .student-history-detail__data-table tbody td {
        background: #fff !important;
    }

    .student-history-detail .student-history-detail__data-table tbody tr:hover td {
        background: #f8fafc !important;
    }

    .student-history-detail__name {
        color: #0f172a;
        font-weight: 700;
    }

    .student-history-detail__progress {
        white-space: nowrap;
        font-weight: 700;
    }

    .student-history-detail .rpt-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        height: 28px;
        padding: 0 10px;
        border-radius: 7px;
        box-sizing: border-box;
        font-size: 11px;
        font-weight: 600;
        line-height: 1;
        text-align: center;
    }

    .student-history-detail__filter-field {
        display: flex;
        flex: 1 1 155px;
        flex-direction: column;
        min-width: 140px;
    }

    .student-history-detail__filter-field--student {
        flex-basis: 240px;
        min-width: 210px;
    }

    .student-history-detail__filter-field--type {
        flex-basis: 190px;
        min-width: 175px;
    }

    .student-history-detail__filter-field > label {
        margin-bottom: 6px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    #studentHistoryClassFilter .center-filter-fields > .student-history-detail__filter-field {
        flex: 1 1 155px !important;
        min-width: 140px !important;
        max-width: 180px !important;
    }

    #studentHistoryClassFilter .center-filter-fields > .student-history-detail__filter-field--student {
        flex-basis: 240px !important;
        min-width: 220px !important;
        max-width: 280px !important;
    }

    #studentHistoryClassFilter .center-filter-fields > .student-history-detail__filter-field--type {
        flex-basis: 200px !important;
        min-width: 185px !important;
        max-width: 220px !important;
    }

    #studentHistoryClassFilter.center-filter-bar--spacious .center-filter-fields > .student-history-detail__filter-field {
        width: 100% !important;
        min-width: 0 !important;
        max-width: none !important;
    }

    #studentHistoryClassFilter .center-filter-actions {
        align-self: end !important;
    }

    .student-history-detail__empty {
        padding: 48px 20px;
        color: #64748b;
        text-align: center;
    }

    @media (max-width: 991px) {
        .student-history-detail__summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1200px) {
        #studentHistoryClassFilter.center-filter-bar--spacious:not(.is-collapsed) .center-filter-content {
            grid-template-columns:
                minmax(230px, 1.35fr)
                minmax(145px, .8fr)
                minmax(145px, .8fr)
                minmax(195px, 1fr)
                auto;
        }

        #studentHistoryClassFilter .center-filter-actions {
            grid-column: auto;
        }
    }

    @media (max-width: 767px) {
        .student-history-detail .scroll-hint-mobile {
            display: flex;
        }

        #studentHistoryClassFilter .center-filter-content {
            height: auto !important;
            min-height: 0 !important;
        }

        #studentHistoryClassFilter .center-filter-fields > .student-history-detail__filter-field,
        #studentHistoryClassFilter.center-filter-bar--spacious .center-filter-fields > .student-history-detail__filter-field {
            flex: 0 0 auto !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: none !important;
            min-height: 0 !important;
        }

        #studentHistoryClassFilter .center-filter-actions {
            flex: 0 0 auto !important;
            align-self: stretch !important;
            width: 100% !important;
        }
    }
</style>

@php
    $teacherName = trim((string)($class->teacher_name ?? ''));
    $teacherCode = trim((string)($class->teacher_code ?? ''));
    $lessonTypeOptions = collect($lessonTypes)->map(function (string $lessonType): array {
        return ['value' => $lessonType, 'label' => $lessonType];
    })->all();
    $studentOptions = collect($students ?? [])->map(function ($studentOption): array {
        return [
            'value' => (string)$studentOption->masv,
            'label' => $studentOption->masv . ' - ' . trim((string)$studentOption->ho_ten),
        ];
    });

    if ($student && !$studentOptions->contains('value', (string)$student->masv)) {
        $studentOptions->prepend([
            'value' => (string)$student->masv,
            'label' => $student->masv . ' - ' . $student->ho_ten,
        ]);
    }

    $studentOptions = $studentOptions->values()->all();
    $exportQuery = array_merge($filters, ['lhp_id' => $class->id, 'export' => 'xlsx']);
@endphp

<div class="student-history-detail">
    <x-center.page-header
        :title="'Lịch sử học tập - ' . $class->ten_lop"
        description="Thống kê chi tiết hoạt động học tập của học viên trong lớp"
        icon="fa-history"
    >
        <x-slot:actions>
            <a class="center-page-header-btn" href="{{ route('ad.center.report.studentHistory', $exportQuery) }}">
                <i class="fa fa-file-excel-o"></i><span>Xuất Excel</span>
            </a>
            <a class="center-page-header-btn" href="{{ route('ad.center.report.studentHistory') }}">
                <i class="fa fa-arrow-left"></i><span>Danh sách lớp</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <div class="student-history-detail__summary">
        <div class="student-history-detail__stat student-history-detail__stat--brand"><span>Bản ghi học tập</span><strong>{{ number_format($stats['total']) }}</strong></div>
        <div class="student-history-detail__stat student-history-detail__stat--success"><span>Tiến độ trung bình</span><strong>{{ number_format($stats['avg_progress']) }}%</strong></div>
        <div class="student-history-detail__stat student-history-detail__stat--info"><span>Buổi tham gia</span><strong>{{ number_format($stats['participation_sessions']) }}</strong></div>
        <div class="student-history-detail__stat"><span>Giờ tham gia</span><strong>{{ number_format($stats['participation_hours'], 2) }}</strong></div>
    </div>

    <div class="student-history-detail__teacher">
        <i class="fa fa-graduation-cap"></i>
        <div>
            <strong>{{ $teacherName ?: 'Chưa phân công giảng viên' }}</strong>
            <small>{{ $teacherCode ?: 'Giảng viên phụ trách lớp học' }}</small>
        </div>
    </div>

    <x-center.filter-bar
        id="studentHistoryClassFilter"
        action="{{ route('ad.center.report.studentHistory.class', ['classId' => $class->id]) }}"
        title="Bộ lọc"
        search-name=""
        :reset-url="route('ad.center.report.studentHistory.class', ['classId' => $class->id])"
        layout="spacious"
    >
        <x-slot:fields>
            <div class="student-history-detail__filter-field student-history-detail__filter-field--student">
                <label for="studentHistoryClassStudent">Học viên</label>
                <x-center.searchable-select
                    id="studentHistoryClassStudent"
                    name="masv"
                    :options="$studentOptions"
                    :selected="(string)($filters['masv'] ?? '')"
                    placeholder="Tìm mã hoặc tên học viên"
                    search-placeholder="Nhập mã hoặc tên học viên..."
                />
            </div>
            <div class="student-history-detail__filter-field">
                <label for="studentHistoryClassFrom">Từ ngày</label>
                <x-center.form-date id="studentHistoryClassFrom" name="from" label="Từ ngày" :value="$filters['from'] ?? null" />
            </div>
            <div class="student-history-detail__filter-field">
                <label for="studentHistoryClassTo">Đến ngày</label>
                <x-center.form-date id="studentHistoryClassTo" name="to" label="Đến ngày" :value="$filters['to'] ?? null" />
            </div>
            <div class="student-history-detail__filter-field student-history-detail__filter-field--type">
                <label for="studentHistoryClassType">Loại nội dung</label>
                <x-center.form-select id="studentHistoryClassType" name="lesson_type" :options="$lessonTypeOptions" :selected="(string)($filters['lesson_type'] ?? '')" placeholder="Tất cả loại nội dung" />
            </div>
        </x-slot:fields>
        <x-slot:actions>
            <button class="center-filter-btn-submit" type="submit"><i class="fa fa-filter"></i>Lọc</button>
            <a class="center-filter-btn-reset" href="{{ route('ad.center.report.studentHistory.class', ['classId' => $class->id]) }}"><i class="fa fa-refresh"></i>Đặt lại</a>
        </x-slot:actions>
    </x-center.filter-bar>

    @if($rows->isEmpty())
        <div class="student-history-detail__table">
            <div class="student-history-detail__empty"><i class="fa fa-inbox"></i> Không có dữ liệu trong khoảng thời gian đã chọn.</div>
        </div>
    @else
        <div class="scroll-hint-mobile">
            <span aria-hidden="true">↔</span> Cuộn ngang để xem toàn bộ thông tin bảng
        </div>
        <x-center.data-table
            min-width="1050"
            layout="auto"
            label="Chi tiết lịch sử học tập của lớp"
            table-class="student-history-detail__data-table"
        >
            <x-slot:head>
                <tr><th>#</th><th>Học viên</th><th>Bắt đầu</th><th>Kết thúc</th><th>Nội dung</th><th>Loại</th><th>Lịch học</th><th>Tham gia</th><th>Tiến độ</th></tr>
            </x-slot:head>
            @foreach($rows as $row)
                <tr>
                    <td>{{ $rows->firstItem() + $loop->index }}</td>
                    <td class="student-history-detail__name">{{ $row->student_name }}<br><small>{{ $row->student_code }}</small></td>
                    <td>{{ $row->start_at ? \Carbon\Carbon::parse($row->start_at)->format('H:i d/m/Y') : '—' }}</td>
                    <td>{{ $row->end_at ? \Carbon\Carbon::parse($row->end_at)->format('H:i d/m/Y') : '—' }}</td>
                    <td class="student-history-detail__name">{{ $row->lesson_name }}</td>
                    <td><span class="rpt-badge {{ $row->unit === 'Buổi' ? 'rpt-badge-blue' : 'rpt-badge-purple' }}">{{ $row->lesson_type }}</span></td>
                    <td>{{ $row->schedule }}</td>
                    <td>{{ number_format($row->participation_value, $row->unit === 'Giờ' ? 2 : 0) }} {{ $row->unit }}</td>
                    <td class="student-history-detail__progress">{{ (int)$row->progress_pct }}%</td>
                </tr>
            @endforeach
        </x-center.data-table>
    @endif

    @if($rows->hasPages())
        <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="bản ghi" />
    @endif
</div>
@endsection

@section('scripts')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const studentSelect = document.getElementById('studentHistoryClassStudent');

        if (!studentSelect) {
            return;
        }

        const picker = studentSelect.closest('[data-center-searchable-select]');
        const searchInput = picker?.querySelector('.center-ss__search-input');
        let searchTimer;
        let activeRequest;

        if (!searchInput) {
            return;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                activeRequest?.abort();
                activeRequest = new AbortController();

                fetch('{{ route('ad.center.report.studentHistory.students') }}?q=' + encodeURIComponent(searchInput.value.trim()), {
                    headers: {'X-Requested-With': 'XMLHttpRequest'},
                    signal: activeRequest.signal
                })
                    .then(response => response.json())
                    .then(payload => {
                        const selectedValue = studentSelect.value;
                        studentSelect.innerHTML = '';
                        studentSelect.appendChild(new Option('Tìm mã hoặc tên học viên', ''));
                        (payload.data || []).forEach(option => {
                            studentSelect.appendChild(new Option(option.text, option.id, false, String(option.id) === selectedValue));
                        });
                        window.CenterSearchableSelect?.sync(studentSelect);
                    })
                    .catch(error => {
                        if (error.name !== 'AbortError') {
                            console.error(error);
                        }
                    });
            }, 300);
        });
    });
</script>
@endsection
