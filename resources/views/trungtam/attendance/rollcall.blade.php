@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Điểm danh — ' . ($lhp->ten_lop ?? ''))
@section('content')
<style>
    .attendance-rollcall-page { width: 100%; max-width: 1680px; margin: 0 auto; padding: 20px; box-sizing: border-box; color: #172033; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .attendance-rollcall-page .center-page-header { margin-bottom: 16px !important; }
    .attendance-rollcall-page .center-page-header-btn, .attendance-rollcall-page .center-page-header-btn span { white-space: nowrap !important; }
    .attendance-rollcall-page .center-stat-cards { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; margin-bottom: 16px !important; }
    .attendance-rollcall-card { padding: 20px 22px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 4px 14px rgba(15, 23, 42, .03); }
    .attendance-rollcall-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 16px; color: #172033; font-size: 16px; font-weight: 800; }
    .attendance-rollcall-heading-title { display: inline-flex; align-items: center; gap: 8px; }
    .attendance-rollcall-heading-icon { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 9px; background: rgba(var(--primary-rgb, 30, 58, 138), .08); color: var(--primary-color, #1E3A8A); }
    .attendance-rollcall-hint { color: #64748b; font-size: 12px; font-weight: 600; text-align: right; }
    .attendance-unmarked-note { display: flex; align-items: center; gap: 8px; margin: 0 0 14px; padding: 10px 12px; border: 1px solid #bfdbfe; border-radius: 10px; background: #eff6ff; color: #1d4ed8; font-size: 12px; font-weight: 600; }
    .attendance-table-scroll-hint { display: none; align-items: center; gap: 8px; margin: 0 0 12px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 600; }
    .attendance-table-wrap { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; -webkit-overflow-scrolling: touch; }
    .attendance-table { width: 100%; min-width: 760px; margin: 0; border-collapse: collapse; color: #334155; font-size: 13px; }
    .attendance-table thead th { padding: 13px 16px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 11px; font-weight: 800; letter-spacing: .5px; text-align: left; text-transform: uppercase; vertical-align: middle; white-space: nowrap; }
    .attendance-table tbody td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; white-space: nowrap; }
    .attendance-table tbody tr:last-child td { border-bottom: 0; }
    .attendance-table tbody tr:hover td { background: rgba(var(--primary-rgb, 30, 58, 138), .015); }
    .attendance-table-status { min-width: 360px; text-align: right !important; }
    .attendance-number { color: #94a3b8; font-size: 12px; font-weight: 700; }
    .attendance-student-code { display: inline-block; overflow: hidden; max-width: 100%; padding: 4px 8px; border-radius: 7px; background: #f1f5f9; color: #475569; font-family: monospace; font-size: 11px; font-weight: 700; letter-spacing: .3px; text-overflow: ellipsis; white-space: nowrap; }
    .attendance-student-name { overflow: hidden; color: #26344a; font-size: 13px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .attendance-statuses { display: grid; grid-template-columns: repeat(4, minmax(76px, 1fr)); gap: 6px; }
    .attendance-status-button { display: inline-flex; align-items: center; justify-content: center; gap: 5px; width: 100%; height: 34px; margin: 0; padding: 0 9px; border: 1px solid #dce5ef; border-radius: 8px; background: #fff; color: #475569; font-family: inherit; font-size: 11px; font-weight: 700; line-height: 1; cursor: pointer; white-space: nowrap; box-sizing: border-box; transition: background-color .15s ease, border-color .15s ease, color .15s ease; }
    .attendance-status-button:hover { border-color: #cbd5e1; background: #f8fafc; }
    .attendance-status-button.active-present { border-color: #86efac !important; background: #ecfdf5 !important; color: #15803d !important; }
    .attendance-status-button.active-absent { border-color: #fecaca !important; background: #fef2f2 !important; color: #dc2626 !important; }
    .attendance-status-button.active-late { border-color: #fde68a !important; background: #fffbeb !important; color: #b45309 !important; }
    .attendance-status-button.active-excused { border-color: #bfdbfe !important; background: #eff6ff !important; color: #2563eb !important; }
    .attendance-flash { margin: 0 0 16px; padding: 11px 14px; border: 1px solid #bbf7d0; border-radius: 10px; background: #f0fdf4; color: #166534; font-size: 13px; font-weight: 600; }
    .attendance-save-error { display: none; margin: 0 0 16px; padding: 11px 14px; border: 1px solid #fecaca; border-radius: 10px; background: #fef2f2; color: #b91c1c; font-size: 13px; font-weight: 600; }
    .attendance-save-error.is-visible { display: block; }
    @media (max-width: 1100px) {
        .attendance-table-scroll-hint { display: flex; }
    }
    @media (max-width: 767.98px) {
        .attendance-rollcall-page { padding: 12px; }
        .attendance-rollcall-page .center-stat-cards { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        .attendance-rollcall-card { padding: 16px; border-radius: 14px; }
        .attendance-rollcall-heading { align-items: flex-start; flex-direction: column; }
        .attendance-rollcall-hint { text-align: left; }
    }
    @media (max-width: 440px) {
        .attendance-rollcall-page { padding: 10px; }
        .attendance-rollcall-page .center-page-header-btn { gap: 5px !important; padding-right: 6px !important; padding-left: 6px !important; font-size: 11px !important; }
        .attendance-rollcall-card { padding: 14px 12px; }
        .attendance-status-button { min-width: 0; padding: 0 6px; font-size: 10.5px; }
    }
</style>

<div class="attendance-rollcall-page">
    <x-center.page-header
        :title="'Điểm danh · ' . $lhp->ten_lop"
        :description="$rollCallDescription"
        icon="fa-check-square-o"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.attendance.index', $lhp->id) }}" class="center-page-header-btn" onclick="if (window.history.length > 1) { window.history.back(); return false; }">
                <i class="fa fa-arrow-left" aria-hidden="true"></i><span>Quay lại</span>
            </a>
            <a href="{{ route('ad.center.attendance.index', $lhp->id) }}" class="center-page-header-btn">
                <i class="fa fa-history" aria-hidden="true"></i><span>Lịch sử điểm danh</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <div id="attendanceRollCallStats">
        <x-center.stat-cards :items="$attendanceStatCards" />
    </div>

    @if(session('flash_message'))
        <div class="attendance-flash"><i class="fa fa-check-circle" aria-hidden="true"></i> {{ session('flash_message') }}</div>
    @endif

    <div class="attendance-save-error" id="attendanceSaveError" role="alert">
        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Không thể lưu trạng thái điểm danh. Vui lòng thử lại.
    </div>

    <div class="attendance-unmarked-note">
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        Học viên chưa chọn trạng thái sẽ được giữ ở trạng thái chưa điểm danh và không được tính là có mặt.
    </div>

    <section class="attendance-rollcall-card">
        <h2 class="attendance-rollcall-heading">
            <span class="attendance-rollcall-heading-title"><span class="attendance-rollcall-heading-icon"><i class="fa fa-users" aria-hidden="true"></i></span>Danh sách học viên</span>
            <span class="attendance-rollcall-hint">Chọn trạng thái để tự động lưu</span>
        </h2>
        <p class="attendance-table-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng</p>
        <div class="attendance-table-wrap">
            <table class="attendance-table" data-skip-datatables="true">
                <thead>
                    <tr>
                        <th style="width:64px">#</th>
                        <th style="min-width:126px">Mã HV</th>
                        <th style="min-width:190px">Họ tên</th>
                        <th class="attendance-table-status">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $i => $record)
                        <tr class="attendance-row" id="row-{{ $record->masv }}">
                            <td><span class="attendance-number">{{ $records->firstItem() + $i }}</span></td>
                            <td><span class="attendance-student-code" title="{{ $record->masv }}">{{ $record->masv }}</span></td>
                            <td>
                                <span class="attendance-student-name" title="{{ $record->hodem }} {{ $record->ten }}">{{ $record->hodem }} {{ $record->ten }}</span>
                                @if(!empty($record->is_reserved))
                                    <div style="font-size:11px;color:#7c3aed;margin-top:2px;font-weight:600">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i> Thời hạn: {{ $record->reservation_period ?? '' }}
                                    </div>
                                @endif
                            </td>
                            <td class="attendance-table-status">
                                @if(!empty($record->is_reserved))
                                    <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:#ede9fe;color:#6d28d9;border:1px solid #c4b5fd;border-radius:20px;font-size:12px;font-weight:700" title="Học viên đang trong thời hạn bảo lưu khóa học">
                                        <i class="fa fa-pause-circle" aria-hidden="true"></i> Đang bảo lưu
                                    </span>
                                @else
                                    <div class="attendance-statuses">
                                        @foreach($attendanceStatusActions as $action)
                                            <button class="attendance-status-button {{ $record->trang_thai === $action['value'] ? 'active-' . $action['value'] : '' }}" type="button" onclick="setStatus('{{ $record->masv }}', '{{ $action['value'] }}', this)"><i class="fa {{ $action['icon'] }}" aria-hidden="true"></i>{{ $action['label'] }}</button>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Không có học viên để điểm danh.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('center.partials.center_pagination', ['paginator' => $records, 'itemLabel' => 'học viên'])
</div>

<script>
    function setStatus(studentCode, status, button) {
        const row = $(button).closest('.attendance-row');
        const previousButton = row.find('.attendance-status-button[class*="active-"]');
        const previousStatus = previousButton.attr('class')?.split(' ').find(className => className.indexOf('active-') === 0);
        const errorBox = document.getElementById('attendanceSaveError');

        row.find('.attendance-status-button').removeClass('active-present active-absent active-late active-excused');
        $(button).addClass('active-' + status);
        button.disabled = true;
        errorBox?.classList.remove('is-visible');

        $.post('/admincp/center/diem-danh/cap-nhat', {
            _token: '{{ csrf_token() }}',
            center_lhp_id: {{ $lhp->id }},
            masv: studentCode,
            ngay: '{{ $date }}',
            trang_thai: status
        }).done(response => {
            updateStats(response.stats);
        }).fail(() => {
            row.find('.attendance-status-button').removeClass('active-present active-absent active-late active-excused');
            if (previousStatus) {
                previousButton.addClass(previousStatus);
            }
            errorBox?.classList.add('is-visible');
        }).always(() => {
            button.disabled = false;
        });
    }

    function updateStats(stats) {
        if (!stats) {
            return;
        }

        const values = document.querySelectorAll('#attendanceRollCallStats .center-stat-number');
        const counts = [stats.present, stats.absent, stats.late, stats.excused];

        values.forEach((value, index) => {
            value.textContent = counts[index] ?? 0;
        });
    }
</script>
@stop
