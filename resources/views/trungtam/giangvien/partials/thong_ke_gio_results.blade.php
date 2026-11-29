@if(empty($filterError))
<div class="gvs-stats">
    <div class="gvs-stat"><div class="gvs-num" style="color:#059669">{{ $totalSessions }}</div><div class="gvs-lbl">Buổi đã dạy</div></div>
    <div class="gvs-stat"><div class="gvs-num" style="color:#047857">{{ $totalHours }}h</div><div class="gvs-lbl">Giờ đã dạy (theo lịch)</div></div>
    <div class="gvs-stat" style="text-align:left;padding-left:14px">
        <div style="font-size:11.5px;font-weight:700;color:#1e40af;margin-bottom:2px">
            <span style="background:#dbeafe;padding:1px 5px;border-radius:3px">JLPT:</span> {{ $totalHoursJlpt }}h × {{ number_format($rateJlpt) }}₫ = {{ number_format($totalPayJlpt) }}₫
        </div>
        <div style="font-size:11.5px;font-weight:700;color:#92400e">
            <span style="background:#fef3c7;padding:1px 5px;border-radius:3px">Kaiwa:</span> {{ $totalHoursKaiwa }}h × {{ number_format($rateKaiwa) }}₫ = {{ number_format($totalPayKaiwa) }}₫
        </div>
        @if($totalHoursOther > 0)
        <div style="font-size:11px;color:#64748b;margin-top:2px">
            <span style="background:#f1f5f9;padding:1px 5px;border-radius:3px">Khác:</span> {{ $totalHoursOther }}h × {{ number_format($rateOther) }}₫ = {{ number_format($totalPayOther) }}₫
        </div>
        @endif
        <div class="gvs-lbl" style="margin-top:4px">Phân tách theo loại lớp</div>
    </div>
    <div class="gvs-stat"><div class="gvs-num" style="color:#dc2626">{{ number_format($totalPay) }}₫</div><div class="gvs-lbl">Tổng thu nhập</div></div>
</div>

@if($monthlyData->isEmpty())
<div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:48px;text-align:center;color:#94a3b8">
    <div style="font-size:36px;margin-bottom:8px">📭</div>
    Không có buổi <strong>đã học</strong> trong khoảng thời gian này
</div>
@else
@foreach($monthlyData as $m)
<div class="gvs-month-card">
    <div class="gvs-month-header">
        <span>{{ $m->month_label }}</span>
        <span>{{ $m->count }} buổi · {{ $m->hours }} giờ · <span style="color:#fef3c7">{{ number_format($m->pay) }}₫</span></span>
    </div>
    <div class="gvs-month-body">
        <div class="gvs-detail-grid">
            <div class="gvs-detail-item"><div class="val">{{ $m->count }}</div><div class="lbl">Buổi đã dạy</div></div>
            <div class="gvs-detail-item"><div class="val">{{ $m->hours }}h</div><div class="lbl">Giờ đã dạy (theo lịch)</div></div>
            <div class="gvs-detail-item"><div class="val">{{ number_format($m->pay) }}₫</div><div class="lbl">Thành tiền</div></div>
        </div>

        <div class="gvs-session-list">
            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:6px">Chi tiết buổi đã dạy</div>
            @foreach($m->sessions as $s)
            <div class="gvs-session">
                <span class="date">{{ \Carbon\Carbon::parse($s->ngay_hoc)->format('d/m') }}</span>
                <span class="class">
                    @if(($s->class_type ?? '') === 'kaiwa')
                        <span style="background:#fef3c7;color:#92400e;padding:1px 5px;border-radius:4px;font-size:10px;font-weight:700;margin-right:4px">Kaiwa</span>
                    @elseif(($s->class_type ?? '') === 'jlpt')
                        <span style="background:#dbeafe;color:#1e40af;padding:1px 5px;border-radius:4px;font-size:10px;font-weight:700;margin-right:4px">JLPT</span>
                    @endif
                    {{ $s->ten_lop }} @if($s->phong)· {{ $s->phong }}@endif
                    @if(isset($s->so_buoi_tinh_cong) && (float)$s->so_buoi_tinh_cong != 1.0)
                        <span style="display:inline-flex;align-items:center;background:#e0f2fe;color:#0369a1;padding:1px 6px;border-radius:4px;font-size:10px;font-weight:700;margin-left:5px" title="{{ $s->ghi_chu_cham_cong ?? 'Đã điều chỉnh số buổi' }}">
                            x{{ (float)$s->so_buoi_tinh_cong }} buổi @if(!empty($s->ghi_chu_cham_cong))({{ $s->ghi_chu_cham_cong }})@endif
                        </span>
                    @endif
                </span>
                <span>{{ substr((string) $s->gio_bat_dau,0,5) }}–{{ substr((string) $s->gio_ket_thuc,0,5) }}</span>
                <span class="hours">{{ $s->hours }}h <small style="color:#64748b">({{ number_format($s->pay ?? 0) }}₫)</small></span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endforeach

<div class="gvs-table-wrap" style="margin-top:18px">
    <table class="gvs-table">
        <thead><tr><th>Tháng</th><th>Số buổi đã dạy</th><th>Giờ đã dạy</th><th>Phân tách theo lớp</th><th>Thành tiền</th></tr></thead>
        <tbody>
        @foreach($monthlyData as $m)
        <tr>
            <td><strong>{{ $m->month_label }}</strong></td>
            <td>{{ $m->count }}</td>
            <td>{{ $m->hours }}h</td>
            <td style="font-size:11.5px">
                @if($m->hours_jlpt > 0)
                    <span style="color:#1e40af;font-weight:600">JLPT: {{ $m->hours_jlpt }}h ({{ number_format($m->pay_jlpt) }}₫)</span>
                @endif
                @if($m->hours_jlpt > 0 && $m->hours_kaiwa > 0) · @endif
                @if($m->hours_kaiwa > 0)
                    <span style="color:#92400e;font-weight:600">Kaiwa: {{ $m->hours_kaiwa }}h ({{ number_format($m->pay_kaiwa) }}₫)</span>
                @endif
            </td>
            <td style="color:#059669;font-weight:700">{{ number_format($m->pay) }}₫</td>
        </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td>TỔNG CỘNG</td>
            <td>{{ $totalSessions }}</td>
            <td>{{ $totalHours }}h</td>
            <td style="font-size:11.5px">
                @if($totalHoursJlpt > 0)
                    <span style="color:#1e40af;font-weight:700">JLPT: {{ $totalHoursJlpt }}h ({{ number_format($totalPayJlpt) }}₫)</span>
                @endif
                @if($totalHoursJlpt > 0 && $totalHoursKaiwa > 0) · @endif
                @if($totalHoursKaiwa > 0)
                    <span style="color:#92400e;font-weight:700">Kaiwa: {{ $totalHoursKaiwa }}h ({{ number_format($totalPayKaiwa) }}₫)</span>
                @endif
            </td>
            <td style="color:#dc2626;font-weight:700">{{ number_format($totalPay) }}₫</td>
        </tr>
        </tfoot>
    </table>
</div>
@endif
@endif

