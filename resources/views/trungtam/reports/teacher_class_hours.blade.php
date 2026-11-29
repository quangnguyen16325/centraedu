@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Báo cáo thời lượng giảng viên')
@section('content')
<style>
.tch-table-card { background:#fff; border-radius:14px; border:1px solid #e2e8f0; padding:18px 20px; margin-bottom:24px; }
.tch-table-scroll { width: 100%; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; }
.tch-table-scroll-hint { display: none; align-items: center; gap: 8px; padding: 8px 12px; margin-bottom: 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 600; }
@media (max-width: 1024px) { .tch-table-scroll-hint { display: flex; } }
.tch-table { width: 100%; min-width: 1180px; border-collapse: collapse; font-size: 13px; }
.tch-table th { text-align: left; padding: 10px 12px; font-size: 11px; color: #64748b; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; font-weight: 600; white-space: nowrap; }
.tch-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; white-space: nowrap; }
.tch-table th:nth-child(1), .tch-table td:nth-child(1) { width: 64px; }
.tch-table th:nth-child(2), .tch-table td:nth-child(2) { min-width: 190px; }
.tch-table th:nth-child(3), .tch-table td:nth-child(3) { min-width: 190px; }
.tch-table th:nth-child(4), .tch-table td:nth-child(4) { min-width: 180px; }
.tch-table th:nth-child(5), .tch-table td:nth-child(5),
.tch-table th:nth-child(6), .tch-table td:nth-child(6) { min-width: 170px; }
.tch-course-name { display: block; max-width: 190px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.tch-class-name { display: block; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.tch-table tr:hover td { background: #f8fafc; }
.tch-table tr:last-child td { border-bottom: none; }
.tch-page .ch-col-nowrap { white-space: nowrap !important; }
.tch-page .rpt-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 90px; height: 26px; padding: 0 12px; font-size: 11px; font-weight: 600; border-radius: 6px; box-sizing: border-box; line-height: 1; text-align: center; }
.tch-page .rpt-badge-green { background: #d1fae5; color: #065f46; }
.tch-page .rpt-badge-yellow { background: #fef3c7; color: #92400e; }
.tch-page .rpt-badge-blue { background: #dbeafe; color: #1e40af; }
.tch-page .rpt-badge-red { background: #fee2e2; color: #991b1b; }
.tch-page .center-filter-search-input:focus,
.tch-page .center-form-date-visible:focus,
.tch-page .center-form-select__button:focus,
.tch-page .center-ss__button:focus,
.tch-page .center-form-select.is-open .center-form-select__button,
.tch-page .center-ss.is-open .center-ss__button {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, .15) !important;
    background-color: #fff !important;
    outline: none !important;
}
.tch-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 20px; color: #94a3b8; text-align: center; }
.tch-empty-icon { font-size: 48px; color: #cbd5e1; margin-bottom: 16px; }
.tch-empty-title { font-size: 16px; font-weight: 600; color: #475569; margin-bottom: 8px; }
.tch-cell-center { text-align: center !important; }
.tch-cell-right { text-align: right !important; }
.tch-page .center-filter-fields > .tch-filter-teacher { min-width: 280px !important; max-width: 340px !important; flex: 1.6 1 300px !important; }
.tch-page .center-filter-fields > .tch-filter-date { min-width: 160px !important; max-width: 185px !important; flex: 1 1 170px !important; }
.tch-page .center-filter-fields > .tch-filter-sort { min-width: 190px !important; max-width: 220px !important; flex: 1 1 200px !important; }
@media (max-width: 767px) {
    .tch-page .center-stat-cards.tch-stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    .tch-page .center-filter-fields > .tch-filter-teacher,
    .tch-page .center-filter-fields > .tch-filter-date,
    .tch-page .center-filter-fields > .tch-filter-sort { width: 100% !important; min-width: 100% !important; max-width: 100% !important; flex: 1 1 100% !important; }
    .tch-table-card { padding:14px; }
}
</style>

<div class="col-md-12 tch-page">
    @php
        $teacherOptions = [];
        foreach ($teachers as $gv) {
            $teacherOptions[] = [
                'value' => (string)$gv->id,
                'label' => $gv->display_name . ' (' . $gv->email . ')',
                'title' => 'Mã: ' . $gv->id . ' | Tên: ' . $gv->display_name,
                'attributes' => []
            ];
        }
        
        $sortOptions = [];
        foreach ($teacherClassHoursSortOptions as $opt) {
            $sortOptions[] = [
                'value' => $opt['value'],
                'label' => $opt['label'],
                'title' => $opt['label'],
                'attributes' => []
            ];
        }
    @endphp

    <x-center.page-header 
        title="Báo cáo thời lượng GV theo lớp" 
        description="Chi tiết các buổi giảng dạy của từng giảng viên tại mỗi lớp" 
        icon="clock-o">
        <x-slot:actions>
            <a href="{{ request()->fullUrlWithQuery(['export' => $teacherClassHoursExportType]) }}" class="center-page-header-btn">
                <i class="fa fa-file-excel-o"></i><span>{{ $teacherClassHoursExportLabel ?? 'Xuất báo cáo' }}</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <x-center.stat-cards class="tch-stats" :items="[
        [
            'label' => $teacherClassHoursStatTotal ?? 'Tổng số buổi',
            'count' => $total ?? 0,
            'icon' => 'fa-cubes',
            'type' => 'primary',
            'numberColor' => 'var(--primary-color, #8b1e1e)'
        ],
        [
            'label' => $teacherClassHoursStatCompleted ?? 'Đã hoàn thành',
            'count' => $completed_count ?? 0,
            'icon' => 'fa-check-circle',
            'type' => 'success',
        ],
        [
            'label' => $teacherClassHoursStatPending ?? 'Chưa học',
            'count' => $pending_count ?? 0,
            'icon' => 'fa-clock-o',
            'type' => 'warning',
        ],
        [
            'label' => 'Đang diễn ra',
            'count' => $live_count ?? 0,
            'icon' => 'fa-play-circle',
            'type' => 'info',
        ]
    ]" />

    <x-center.filter-bar 
        :action="route('ad.center.report.teacherClassHours')" 
        method="GET" 
        title="Bộ lọc báo cáo"
        searchName="" 
        :searchValue="''"
        searchPlaceholder="" 
        :resetUrl="route('ad.center.report.teacherClassHours')"
        :hideSearch="true">
        <x-slot:fields>
            <div class="center-filter-field tch-filter-teacher">
                <x-center.searchable-select 
                    id="gv_id" 
                    name="gv_id" 
                    :label="$teacherClassHoursSelectPlaceholder ?? 'Chọn giảng viên'" 
                    :options="$teacherOptions" 
                    :selected="(string)($filters['gv_id'] ?? '')" 
                    placeholder="Tìm theo tên, email, mã GV..." 
                    searchPlaceholder="Nhập tên, email..."
                    :required="false" />
            </div>
            <div class="center-filter-field tch-filter-date">
                <label class="center-filter-label" for="from_visible">Từ ngày</label>
                <x-center.form-date 
                    id="from" 
                    name="from" 
                    label="Từ ngày" 
                    :value="$filters['from'] ?? ''" />
            </div>
            <div class="center-filter-field tch-filter-date">
                <label class="center-filter-label" for="to_visible">Đến ngày</label>
                <x-center.form-date 
                    id="to" 
                    name="to" 
                    label="Đến ngày" 
                    :value="$filters['to'] ?? ''" />
            </div>
            <div class="center-filter-field tch-filter-sort">
                <x-center.form-select 
                    id="sort" 
                    name="sort" 
                    label="Sắp xếp" 
                    :options="$sortOptions" 
                    :selected="(string)($filters['sort'] ?? $teacherClassHoursDefaultSort)" 
                    placeholder="Chọn sắp xếp" />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

        @if(!$rows->isEmpty())
            <div class="tch-table-scroll-hint">
                <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>
        @endif
        <div class="tch-table-card">
            @if($rows->isEmpty())
                <div class="tch-empty">
                    <i class="fa fa-inbox tch-empty-icon"></i>
                    <div class="tch-empty-title">{{ $teacherClassHoursEmptyData ?? 'Không có dữ liệu' }}</div>
                    <div>Không tìm thấy buổi học nào thỏa mãn điều kiện lọc.</div>
                </div>
            @else
                <div class="tch-table-scroll">
                    <table class="tch-table">
                        <thead>
                            <tr>
                                @foreach($teacherClassHoursTableColumns as $idx => $column)
                                    <th class="{{ $idx === 0 ? 'tch-cell-center' : '' }}">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $r)
                                <tr>
                                    <td class="tch-cell-center">{{ $r->row_number }}</td>
                                    <td style="font-weight:600">{{ $r->teacher_name }}</td>
                                    <td><span class="tch-course-name" title="{{ $r->course_name }}">{{ $r->course_name }}</span></td>
                                    <td><span class="tch-class-name" title="{{ $r->class_name }}">{{ $r->class_name }}</span></td>
                                    <td class="ch-col-nowrap">
                                        @php
                                            $startParts = explode(' ', $r->start_time_label);
                                            $startTime = $startParts[0] ?? $r->start_time_label;
                                            $startDate = $startParts[1] ?? '';
                                        @endphp
                                        <div style="font-weight:600;color:#1e293b">{{ $startTime }}</div>
                                        @if($startDate)
                                            <div style="font-size:12px;color:#64748b;margin-top:2px">{{ $startDate }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = 'rpt-badge-blue';
                                            $sClass = strtolower($r->status_badge_class ?? '');

                                            if (str_contains($sClass, 'success') || str_contains($sClass, 'green')) {
                                                $badgeClass = 'rpt-badge-green';
                                            } elseif (str_contains($sClass, 'primary') || str_contains($sClass, 'blue') || str_contains($sClass, 'info')) {
                                                $badgeClass = 'rpt-badge-blue';
                                            } elseif (str_contains($sClass, 'danger') || str_contains($sClass, 'red')) {
                                                $badgeClass = 'rpt-badge-red';
                                            }
                                        @endphp
                                        @if($r->show_finish_time)
                                            @php
                                                $finishParts = explode(' ', $r->finish_time_label);
                                                $finishTime = $finishParts[0] ?? $r->finish_time_label;
                                                $finishDate = $finishParts[1] ?? '';
                                            @endphp
                                            <div style="font-weight:600;color:#1e293b;font-size:13px">{{ $finishTime }}</div>
                                            @if($finishDate)
                                                <div style="font-size:12px;color:#64748b;margin-top:2px">{{ $finishDate }}</div>
                                            @endif
                                        @else
                                            <span class="rpt-badge {{ $badgeClass }}">{{ $r->status_label }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong style="color:var(--primary-color, #8b1e1e)">{{ $r->teaching_duration_label }}</strong>
                                    </td>
                                    <td>
                                        @if($r->has_actual_access)
                                            <strong style="color:#0ea5e9">{{ $r->actual_access_duration_label }}</strong>
                                        @else
                                            <span style="color:#94a3b8">{{ $teacherClassHoursEmptyValue ?? '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if(!empty($rowsIsPaginated) && method_exists($rows, 'hasPages') && $rows->hasPages())
            <div style="margin-top: 16px;">
                @include('center.partials.center_pagination', [
                    'paginator' => $rows,
                    'itemLabel' => $teacherClassHoursStatSessionUnit ?? 'buổi học',
                ])
            </div>
        @endif
</div>

<script>
document.addEventListener('input', function(event) {
    if (!event.target.matches('.tch-page .center-ss__search-input')) {
        return;
    }

    event.target.value = event.target.value.replace(/\s{2,}/g, ' ');
}, true);

document.addEventListener('blur', function(event) {
    if (!event.target.matches('.tch-page .center-ss__search-input')) {
        return;
    }

    event.target.value = event.target.value.trim().replace(/\s+/g, ' ');
    event.target.dispatchEvent(new Event('input', { bubbles: true }));
}, true);
</script>

@stop
