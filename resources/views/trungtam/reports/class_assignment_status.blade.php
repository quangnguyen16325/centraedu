@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

    <x-center.page-header
        title="Tình trạng xếp lớp"
        description="Thống kê giảng viên active chưa có lớp và học viên chưa được xếp giáo viên theo kỳ lọc."
        icon="fa-users"
    />

    @php
        $statItems = [
            [
                'count' => $stats[$teacherKey] ?? 0,
                'label' => $teacherStatLabel,
                'icon' => 'fa-users',
                'type' => 'purple',
                'numberColor' => '#7c3aed',
            ],
            [
                'count' => $stats[$studentKey] ?? 0,
                'label' => $studentStatLabel,
                'icon' => 'fa-user-clock',
                'type' => 'warning',
                'numberColor' => '#ea580c',
            ],
        ];

        $fromStr = !empty($filters['from']) ? \Carbon\Carbon::parse($filters['from'])->format('d/m/Y') : null;
        $toStr = !empty($filters['to']) ? \Carbon\Carbon::parse($filters['to'])->format('d/m/Y') : null;
        if ($fromStr && $toStr) {
            $periodDisplay = "Kỳ dữ liệu đang áp dụng: từ {$fromStr} đến {$toStr}";
        } elseif ($fromStr) {
            $periodDisplay = "Kỳ dữ liệu đang áp dụng: từ ngày {$fromStr}";
        } elseif ($toStr) {
            $periodDisplay = "Kỳ dữ liệu đang áp dụng: đến ngày {$toStr}";
        } else {
            $periodDisplay = "Kỳ dữ liệu đang áp dụng: Tất cả thời gian";
        }
    @endphp

    {{-- 1. Active Period Badge --}}
    <div class="cas-period-bar">
        <i class="fa fa-calendar-check-o"></i>
        <span>{{ $periodDisplay }}</span>
    </div>

    {{-- 2. Stat Cards --}}
    <x-center.stat-cards :items="$statItems" />

    {{-- 3. Exception Error Banner --}}
    @if(!empty($hasError))
        <div class="cas-error-alert" role="alert">
            <i class="fa fa-exclamation-triangle"></i>
            <div>
                <strong>Không thể tải dữ liệu báo cáo</strong>
                <span>{{ $errorMessage ?? 'Đã xảy ra lỗi khi truy vấn dữ liệu. Vui lòng thử lại sau.' }}</span>
            </div>
        </div>
    @endif

    {{-- 4. Filter Bar --}}
    <x-center.filter-bar
        id="classAssignmentStatusFilterForm"
        :action="route('ad.center.report.classAssignmentStatus')"
        title="Bộ lọc tình trạng xếp lớp"
        search-name="search"
        search-placeholder="Tìm kiếm tên, mã, email, lớp học..."
        :search-value="$filters['search'] ?? ''"
        :reset-url="route('ad.center.report.classAssignmentStatus')"
    >
        <x-slot:fields>
            <div>
                <label class="center-filter-label" for="fromDateInput">Từ ngày</label>
                <x-center.form-date id="fromDateInput" name="from" :value="$filters['from'] ?? ''" />
            </div>
            <div>
                <label class="center-filter-label" for="toDateInput">Đến ngày</label>
                <x-center.form-date id="toDateInput" name="to" :value="$filters['to'] ?? ''" />
            </div>
            @php
                $subjectSelectOptions = [];
                foreach($subjectOptions as $subjectValue => $subjectLabel) {
                    $subjectSelectOptions[] = [
                        'value' => (string)$subjectValue,
                        'label' => $subjectLabel,
                        'title' => $subjectLabel,
                        'attributes' => []
                    ];
                }
            @endphp
            <div>
                <label class="center-filter-label">{{ $subjectFilterLabel }}</label>
                <x-center.form-select
                    id="subject"
                    name="subject"
                    :options="$subjectSelectOptions"
                    :selected="(string)($filters['subject'] ?? '')"
                    :show-placeholder="false"
                />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    @if($showTeacherTable)
        <div class="cas-panel">
            <div class="cas-panel-header">
                <div class="cas-panel-title">
                    <i class="fa fa-user-circle-o"></i>
                    <span>{{ $teacherTableTitle }}</span>
                </div>
                <span class="cas-count-badge">{{ number_format($teacherPaginator->total()) }} giảng viên</span>
            </div>
            @if($teacherPaginator->isEmpty())
                <div class="cas-empty">
                    <i class="fa fa-folder-open-o"></i>
                    <div class="cas-empty-title">{{ $teacherEmptyMessage }}</div>
                </div>
            @else
                <div class="cas-table-wrap">
                    <table class="cas-table" data-skip-datatables="1">
                        <thead>
                        <tr>
                            @foreach($teacherTableColumns as $column)
                                <th @if($loop->first) style="text-align: center; width: 60px;" @elseif($loop->last) style="text-align: center; width: 110px;" @endif>{{ $column }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($teacherPaginator as $index => $row)
                            <tr>
                                <td style="text-align: center; font-weight: 600; color: #64748b; width: 60px;">{{ $teacherPaginator->firstItem() + $index }}</td>
                                <td>
                                    <span style="font-weight: 700; color: #0f172a;">{{ $row->teacher_name }}</span>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-weight: 600; background: #f1f5f9; padding: 2px 8px; border-radius: 6px; color: #475569; font-size: 12px;">{{ $row->ma_gv_display }}</span>
                                </td>
                                <td>
                                    <span style="color: #475569;">{{ $row->email_display }}</span>
                                </td>
                                <td style="text-align: center; width: 110px;">
                                    <a href="{{ route('ad.center.lhp.index', ['search' => $row->teacher_name]) }}" class="cas-btn-action" title="Đến danh sách lớp / xếp lớp cho giảng viên">
                                        <i class="fa fa-arrow-circle-right"></i> Xếp lớp
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 16px;">
                    <x-center.pagination :paginator="$teacherPaginator" item-label="giảng viên" />
                </div>
            @endif
        </div>
    @endif

    @if($showStudentTable)
        <div class="cas-panel">
            <div class="cas-panel-header">
                <div class="cas-panel-title">
                    <i class="fa fa-graduation-cap"></i>
                    <span>{{ $studentTableTitle }}</span>
                </div>
                <span class="cas-count-badge">{{ number_format($studentPaginator->total()) }} học viên</span>
            </div>
            @if($studentPaginator->isEmpty())
                <div class="cas-empty">
                    <i class="fa fa-folder-open-o"></i>
                    <div class="cas-empty-title">{{ $studentEmptyMessage }}</div>
                </div>
            @else
                <div class="cas-table-wrap">
                    <table class="cas-table" data-skip-datatables="1">
                        <thead>
                        <tr>
                            @foreach($studentTableColumns as $column)
                                <th @if($loop->first) style="text-align: center; width: 60px;" @elseif($loop->last) style="text-align: center; width: 110px;" @endif>{{ $column }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($studentPaginator as $index => $row)
                            <tr>
                                <td style="text-align: center; font-weight: 600; color: #64748b; width: 60px;">{{ $studentPaginator->firstItem() + $index }}</td>
                                <td>
                                    <span style="font-weight: 700; color: #0f172a;">{{ $row->student_name }}</span>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-weight: 600; background: #f1f5f9; padding: 2px 8px; border-radius: 6px; color: #475569; font-size: 12px;">{{ $row->masv_display }}</span>
                                </td>
                                <td>
                                    <span style="color: #334155; font-weight: 500;">{{ $row->course_name_display }}</span>
                                </td>
                                <td>
                                    <span style="color: #334155; font-weight: 500;">{{ $row->class_name_display }}</span>
                                </td>
                                <td>
                                    @if(($row->reason_key ?? '') === \App\Constants\BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_REASON_NO_TEACHER)
                                        <span style="display:inline-flex; align-items:center; gap:5px; padding:4px 10px; font-size:12px; font-weight:600; border-radius:6px; background:#fef2f2; color:#b91c1c; border:1px solid #fee2e2;">
                                            <i class="fa fa-exclamation-triangle"></i> {{ $row->reason_label }}
                                        </span>
                                    @else
                                        <span style="display:inline-flex; align-items:center; gap:5px; padding:4px 10px; font-size:12px; font-weight:600; border-radius:6px; background:#fff7ed; color:#c2410c; border:1px solid #ffedd5;">
                                            <i class="fa fa-clock-o"></i> {{ $row->reason_label }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span style="color: #64748b; font-size: 12.5px;">{{ $row->waiting_since_display }}</span>
                                </td>
                                <td style="text-align: center; width: 110px;">
                                    <a href="{{ route('ad.center.class_assignment_requests.index', ['search' => $row->masv]) }}" class="cas-btn-action" title="Đến trang chờ xếp lớp cho học viên">
                                        <i class="fa fa-arrow-circle-right"></i> Xếp lớp
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 16px;">
                    <x-center.pagination :paginator="$studentPaginator" item-label="học viên" />
                </div>
            @endif
        </div>
    @endif
</div>

<style>
    .cas-period-bar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 16px;
    }
    .cas-period-bar i {
        color: var(--primary-color, #1E3A8A);
    }

    .cas-error-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .cas-error-alert i {
        font-size: 18px;
        color: #dc2626;
        flex-shrink: 0;
    }
    .cas-error-alert strong {
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }
    .cas-error-alert span {
        font-size: 13px;
        color: #7f1d1d;
    }

    #classAssignmentStatusFilterForm .center-filter-content {
        gap: 16px !important;
    }
    #classAssignmentStatusFilterForm .center-filter-fields > div {
        flex: 1 1 200px !important;
        min-width: 160px !important;
        max-width: 260px !important;
    }
    #classAssignmentStatusFilterForm .center-filter-search-box {
        flex: 2 1 300px !important;
        min-width: 220px !important;
        max-width: none !important;
    }
    #classAssignmentStatusFilterForm .center-filter-actions {
        flex: 0 0 auto !important;
    }

    .cas-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        margin-bottom: 20px;
    }
    .cas-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .cas-panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }
    .cas-panel-title i {
        color: var(--primary-color, #1E3A8A);
        font-size: 16px;
    }
    .cas-count-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        border-radius: 20px;
    }
    .cas-table-wrap {
        position: relative;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .cas-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .cas-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 16px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        white-space: nowrap;
    }
    .cas-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #334155;
        font-size: 13px;
        white-space: nowrap;
    }
    .cas-table tbody tr:last-child td {
        border-bottom: none;
    }
    .cas-table tbody tr:hover td {
        background: #f8fafc !important;
    }
    .cas-empty {
        text-align: center;
        padding: 40px 20px;
        background: #fafafa;
        border-radius: 12px;
        border: 1px dashed #cbd5e1;
    }
    .cas-empty i {
        font-size: 36px;
        color: #94a3b8;
        margin-bottom: 8px;
    }
    .cas-empty-title {
        font-size: 14px;
        font-weight: 600;
        color: #475569;
    }
    .cas-btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 12px;
        background: #f1f5f9;
        color: #475569 !important;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none !important;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .cas-btn-action:hover {
        background: #e2e8f0;
        color: #0f172a !important;
        border-color: #94a3b8;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
    }

    @media (max-width: 767px) {
        #classAssignmentStatusFilterForm .center-filter-fields > div,
        #classAssignmentStatusFilterForm .center-filter-search-box {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 auto !important;
        }
        .cas-panel {
            padding: 16px;
        }
        .cas-panel-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }
</style>
@endsection
