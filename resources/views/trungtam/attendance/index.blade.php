@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Điểm danh — ' . ($lhp->ten_lop ?? ''))
@section('content')
<style>
    .attendance-page { width: 100%; max-width: 1680px; margin: 0 auto; padding: 20px; box-sizing: border-box; color: #1e293b; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .attendance-page .center-page-header { margin-bottom: 16px !important; }
    .attendance-page .center-page-header-btn, .attendance-page .center-page-header-btn span { white-space: nowrap !important; }
    .attendance-card { margin-top: 16px; padding: 20px; border: 1px solid #dfe7f2; border-radius: 18px; background: #fff; box-shadow: 0 5px 16px rgba(15, 23, 42, .04); }
    .attendance-card-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 16px; padding-bottom: 14px; border-bottom: 1px solid #eaf0f6; color: #172033; font-size: 16px; font-weight: 750; }
    .attendance-card-heading small { color: #64748b; font-size: 12px; font-weight: 600; }
    .attendance-history-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 13px 14px; border: 1px solid #e5edf5; border-radius: 12px; background: #fff; transition: border-color .2s ease, background-color .2s ease; }
    .attendance-history-row + .attendance-history-row { margin-top: 8px; }
    .attendance-history-row:hover { border-color: #e4b5ba; background: #fffafb; }
    .attendance-date-link { color: #334155 !important; font-size: 14px; font-weight: 700; text-decoration: none !important; }
    .attendance-date-link i { margin-right: 7px; color: #a51f28; }
    .attendance-history-summary { display: flex; align-items: center; flex-wrap: wrap; justify-content: flex-end; gap: 6px; color: #64748b; font-size: 12px; font-weight: 600; }
    .attendance-summary-chip { padding: 5px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .attendance-summary-chip-present { background: #dcfce7; color: #166534; }
    .attendance-summary-chip-absent { background: #fee2e2; color: #b91c1c; }
    .attendance-summary-chip-unmarked { background: #e2e8f0; color: #475569; }
    .attendance-summary-chip-excused { background: #e0e7ff; color: #4338ca; }
    .attendance-empty { padding: 42px 18px; color: #94a3b8; text-align: center; font-size: 14px; font-weight: 500; }
    .attendance-empty i { display: block; margin-bottom: 10px; color: #b4c2d4; font-size: 32px; }
    .attendance-date-form { display: flex; align-items: flex-end; gap: 10px; }
    .attendance-field { flex: 0 1 520px; }
    .attendance-field label { display: block; margin: 0 0 6px; color: #64748b; font-size: 13px; font-weight: 700; }
    .attendance-field .center-ss { width: 100%; }
    .attendance-open-action { display: inline-flex; align-items: center; justify-content: center; height: 42px; min-height: 42px; margin: 0; padding: 0 15px; border: 0; border-radius: 9px; background: var(--primary-color, #1E3A8A); color: #fff; font-family: inherit; font-size: 13px; font-weight: 700; line-height: 1; box-sizing: border-box; }
    .attendance-open-action:hover, .attendance-open-action:focus { background: #7f1820; color: #fff; }
    .attendance-open-action:disabled { cursor: not-allowed; opacity: .55; }
    .attendance-flash { margin-top: 16px; border: 1px solid #bbf7d0; border-radius: 12px; background: #f0fdf4; color: #166534; font-size: 13px; font-weight: 600; }
    .attendance-action-disabled { cursor: not-allowed; opacity: .55; }
    .attendance-schedule-empty { display: block; margin-top: 7px; color: #94a3b8; font-size: 12px; }
    @media (max-width: 767px) { .attendance-page { padding: 12px; } .attendance-page .center-page-header-actions > :first-child { grid-column: 1 / -1 !important; } .attendance-card { padding: 16px; border-radius: 14px; } .attendance-card-heading { align-items: flex-start; } .attendance-history-row { align-items: flex-start; flex-direction: column; } .attendance-history-summary { justify-content: flex-start; } .attendance-date-form { align-items: stretch; flex-direction: column; } .attendance-field { flex-basis: auto; } .attendance-open-action { width: 100%; } }
    @media (max-width: 440px) { .attendance-page { padding: 10px; } .attendance-page .center-page-header-btn { gap: 5px !important; padding-right: 6px !important; padding-left: 6px !important; font-size: 11px !important; } .attendance-card { padding: 14px 12px; } }
</style>

<div class="attendance-page">
    <x-center.page-header
        :title="'Điểm danh · ' . $lhp->ten_lop"
        description="Quản lý lịch sử và trạng thái điểm danh của lớp học."
        icon="fa-check-square-o"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.lhp.show', $lhp->id) }}" class="center-page-header-btn" onclick="if (window.history.length > 1) { window.history.back(); return false; }">
                <i class="fa fa-arrow-left" aria-hidden="true"></i><span>Quay lại</span>
            </a>
            @if($todayAttendanceAvailable)
                <a href="{{ route('ad.center.attendance.rollcall', ['lhpId' => $lhp->id, 'ngay' => $todayDate]) }}" class="center-page-header-btn">
                    <i class="fa fa-plus" aria-hidden="true"></i><span>Điểm danh hôm nay</span>
                </a>
            @else
                <span class="center-page-header-btn attendance-action-disabled" title="Hôm nay không có lịch học" aria-disabled="true">
                    <i class="fa fa-plus" aria-hidden="true"></i><span>Điểm danh hôm nay</span>
                </span>
            @endif
            <a href="{{ route('ad.center.attendance.summary', $lhp->id) }}" class="center-page-header-btn">
                <i class="fa fa-table" aria-hidden="true"></i><span>Tổng hợp</span>
            </a>
        </x-slot>
    </x-center.page-header>

    @if(session('flash_message'))
        <div class="alert attendance-flash"><i class="fa fa-check-circle"></i>&nbsp; {{ session('flash_message') }}</div>
    @endif

    <section class="attendance-card">
        <h2 class="attendance-card-heading"><span><i class="fa fa-calendar"></i>&nbsp; Lịch sử điểm danh</span><small>{{ $dates->total() }} buổi</small></h2>
        @forelse($dates as $d)
            <div class="attendance-history-row">
                <a href="{{ route('ad.center.attendance.rollcall', ['lhpId' => $lhp->id, 'ngay' => $d->ngay]) }}" class="attendance-date-link"><i class="fa fa-calendar-check-o"></i>{{ $d->display_date }}</a>
                <div class="attendance-history-summary">
                    <span class="attendance-summary-chip attendance-summary-chip-present">{{ $d->present_count }} có mặt</span>
                    @if($d->absent_count > 0)
                        <span class="attendance-summary-chip attendance-summary-chip-absent">{{ $d->absent_count }} vắng</span>
                    @endif
                    @if($d->excused_count > 0)
                        <span class="attendance-summary-chip attendance-summary-chip-excused">{{ $d->excused_count }} có phép</span>
                    @endif
                    @if($d->unmarked_count > 0)
                        <span class="attendance-summary-chip attendance-summary-chip-unmarked">{{ $d->unmarked_count }} chưa điểm danh</span>
                    @endif
                    <span>/ {{ $d->student_count }} học viên</span>
                </div>
            </div>
        @empty
            <div class="attendance-empty"><i class="fa fa-calendar-o"></i>Chưa có buổi điểm danh nào</div>
        @endforelse
    </section>

    @include('center.partials.center_pagination', ['paginator' => $dates, 'itemLabel' => 'buổi điểm danh'])

    <section class="attendance-card">
        <h2 class="attendance-card-heading"><span><i class="fa fa-plus-circle"></i>&nbsp; Điểm danh ngày khác</span></h2>
        <form action="{{ route('ad.center.attendance.rollcall', $lhp->id) }}" method="GET" class="attendance-date-form">
            <div class="attendance-field">
                <x-center.searchable-select
                    id="attendance_date"
                    name="ngay"
                    label="Chọn lịch học online"
                    placeholder="Chưa có lịch học online"
                    search-placeholder="Tìm theo ngày hoặc giờ học..."
                    empty-text="Không tìm thấy lịch học phù hợp"
                    :options="$attendanceScheduleOptions"
                    :selected="$defaultAttendanceDate"
                    :show-placeholder="empty($attendanceScheduleOptions)"
                    :required="!empty($attendanceScheduleOptions)"
                    data-scroll-selected="true"
                />
                @if(empty($attendanceScheduleOptions))
                    <small class="attendance-schedule-empty">Lớp chưa có buổi học online để điểm danh.</small>
                @endif
            </div>
            <button class="attendance-open-action" type="submit" @disabled(empty($attendanceScheduleOptions))><i class="fa fa-check"></i>&nbsp; Mở điểm danh</button>
        </form>
    </section>
</div>
@stop
