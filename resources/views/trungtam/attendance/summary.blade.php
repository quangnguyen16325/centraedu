@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Tổng hợp điểm danh — ' . ($lhp->ten_lop ?? ''))
@section('content')
<style>
    .attendance-summary-page { width: 100%; max-width: 1680px; margin: 0 auto; padding: 20px; box-sizing: border-box; color: #1e293b; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .attendance-summary-page .center-page-header { margin-bottom: 16px !important; }
    .attendance-summary-page .center-page-header-btn, .attendance-summary-page .center-page-header-btn span { white-space: nowrap !important; }
    .attendance-summary-card { padding: 20px 22px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 4px 14px rgba(15,23,42,.03); }
    .attendance-summary-card-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 16px; color: #0f172a; font-size: 16px; font-weight: 800; }
    .attendance-summary-scroll-note { display: none; align-items: center; gap: 8px; margin: 0 0 12px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 600; }
    .attendance-matrix { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; -webkit-overflow-scrolling: touch; }
    .attendance-matrix table { width: 100%; min-width: 760px; margin: 0; border: 0; border-collapse: collapse; color: #334155; font-size: 13px; }
    .attendance-matrix thead th { padding: 13px 16px; border: 0; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 11px; font-weight: 800; letter-spacing: .5px; text-align: center; text-transform: uppercase; vertical-align: middle; white-space: nowrap; }
    .attendance-date-column { min-width: 58px; }
    .attendance-matrix tbody td { padding: 14px 16px; border: 0; border-bottom: 1px solid #f1f5f9; color: #334155; text-align: center; vertical-align: middle; white-space: nowrap; }
    .attendance-matrix tbody tr:hover td { background: rgba(var(--primary-rgb, 30, 58, 138), .015); }
    .attendance-matrix tbody tr:last-child td { border-bottom: 0; }
    .attendance-student-id { color: #52647d; font-family: monospace; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .attendance-student-name { min-width: 170px; color: #1e293b; font-weight: 700; }
    .attendance-status { display: inline-flex; align-items: center; justify-content: center; width: 25px; height: 25px; border-radius: 7px; font-size: 12px; font-weight: 800; }
    .attendance-status-present { background: #dcfce7; color: #15803d; }
    .attendance-status-absent { background: #fee2e2; color: #dc2626; }
    .attendance-status-late { background: #fef3c7; color: #b45309; }
    .attendance-status-excused { background: #e0e7ff; color: #4338ca; }
    .attendance-status-empty { color: #cbd5e1; }
    .attendance-absence-value { font-weight: 800; }
    .attendance-absence-value.has-absence { color: #dc2626; }
    .attendance-absence-value.no-absence { color: #16a34a; }
    .attendance-rate { font-weight: 800; }
    .attendance-rate.good { color: #16a34a; }
    .attendance-rate.low { color: #dc2626; }
    .attendance-summary-legend { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 15px 0 0; color: #64748b; font-size: 12px; font-weight: 600; }
    .attendance-legend-item { display: inline-flex; align-items: center; gap: 6px; }
    @media (max-width: 767px) { .attendance-summary-page { padding: 12px; } .attendance-summary-card { padding: 16px; } .attendance-summary-scroll-note { display: flex; } }
    @media (max-width: 440px) { .attendance-summary-page { padding: 10px; } .attendance-summary-page .center-page-header-btn { gap: 5px !important; padding-right: 6px !important; padding-left: 6px !important; font-size: 11px !important; } .attendance-summary-card { padding: 14px 12px; border-radius: 14px; } }
</style>

<div class="attendance-summary-page">
    <x-center.page-header
        :title="'Tổng hợp điểm danh · ' . $lhp->ten_lop"
        :description="$summaryDescription"
        icon="fa-table"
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

    <section class="attendance-summary-card">
        <h2 class="attendance-summary-card-heading"><span><i class="fa fa-table"></i>&nbsp; Ma trận điểm danh</span></h2>
        <p class="attendance-summary-scroll-note"><i class="fa fa-arrows-h"></i>&nbsp; Cuộn ngang để xem toàn bộ thông tin bảng</p>
        <div class="attendance-matrix">
            <table data-skip-datatables="true">
                <thead>
                    <tr>
                        <th style="min-width:56px;text-align:left">#</th>
                        <th style="min-width:90px;text-align:left">Mã HV</th>
                        <th style="min-width:180px;text-align:left">Họ tên</th>
                        @foreach($dates as $date)
                            <th class="attendance-date-column">{{ $date['label'] }}</th>
                        @endforeach
                        <th style="min-width:62px">Vắng</th>
                        <th style="min-width:56px">Tỷ lệ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $sv)
                        <tr>
                            <td style="text-align:left">{{ $students->firstItem() + $i }}</td>
                            <td style="text-align:left"><span class="attendance-student-id">{{ $sv->masv }}</span></td>
                            <td style="text-align:left"><span class="attendance-student-name">{{ $sv->hodem }} {{ $sv->ten }}</span></td>
                            @foreach($sv->attendance_cells as $cell)
                                <td>
                                    @if($cell['is_empty'])
                                        <span class="attendance-status-empty">—</span>
                                    @else
                                        <span class="attendance-status attendance-status-{{ $cell['class'] }}" title="{{ $cell['title'] }}">{{ $cell['symbol'] }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td><span class="attendance-absence-value {{ $sv->absence_count > 0 ? 'has-absence' : 'no-absence' }}">{{ $sv->absence_count }}</span></td>
                            <td><span class="attendance-rate {{ $sv->attendance_rate < 80 ? 'low' : 'good' }}">{{ $sv->attendance_rate }}%</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="attendance-summary-legend">
            <span class="attendance-legend-item"><span class="attendance-status attendance-status-present">✓</span> Có mặt</span>
            <span class="attendance-legend-item"><span class="attendance-status attendance-status-absent">✗</span> Vắng</span>
            <span class="attendance-legend-item"><span class="attendance-status attendance-status-late">T</span> Trễ</span>
            <span class="attendance-legend-item"><span class="attendance-status attendance-status-excused">P</span> Có phép</span>
        </div>
    </section>

    @include('center.partials.center_pagination', ['paginator' => $students, 'itemLabel' => 'học viên'])
</div>
@stop
