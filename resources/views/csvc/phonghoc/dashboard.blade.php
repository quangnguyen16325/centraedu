@extends('admincp.ad_master')
@section('content')
<style>
    .csvc-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        color: #fff;
        margin-bottom: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        transition: transform 0.2s;
    }
    .csvc-card:hover { transform: translateY(-3px); }
    .csvc-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .csvc-card.orange { background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); }
    .csvc-card.blue { background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%); }
    .csvc-card .card-value { font-size: 2.2em; font-weight: 700; margin: 5px 0; }
    .csvc-card .card-label { font-size: 0.9em; opacity: 0.9; }
    .csvc-card .card-icon { font-size: 2.5em; opacity: 0.3; position: absolute; right: 20px; top: 15px; }
    .csvc-card { position: relative; overflow: hidden; }
    .chart-panel {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .chart-panel h4 { color: #333; font-weight: 600; margin-bottom: 15px; border-bottom: 2px solid #667eea; padding-bottom: 8px; }
    .type-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .type-card:hover { background: #f0f4ff; border-color: #667eea; transform: translateX(3px); }
    .type-card .badge-lab { background: #667eea; color: #fff; padding: 3px 8px; border-radius: 12px; font-size: 11px; }
    .feedback-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .feedback-badge.pending { background: #fff3cd; color: #856404; }
    .feedback-badge.processing { background: #cce5ff; color: #004085; }
    .feedback-badge.done { background: #d4edda; color: #155724; }
</style>

<div class="col-md-12">
    <div class="x_title" style="border:none; margin-bottom:10px">
        <h2><i class="fa fa-building"></i> Dashboard Cơ sở vật chất</h2>
        <div class="pull-right">
            <a href="{{ route('ad.dsphonghoc') }}" class="btn btn-primary btn-sm"><i class="fa fa-table"></i> Thống kê chi tiết</a>
            <a href="{{ route('ad.phong.index') }}" class="btn btn-default btn-sm"><i class="fa fa-cog"></i> Quản lý phòng</a>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<!-- Summary Cards -->
<div class="col-md-3 col-sm-6">
    <div class="csvc-card">
        <i class="fa fa-building card-icon"></i>
        <div class="card-label">Tổng số phòng</div>
        <div class="card-value">{{ $totalRooms->cnt ?? 0 }}</div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="csvc-card green">
        <i class="fa fa-desktop card-icon"></i>
        <div class="card-label">Phòng Lab</div>
        <div class="card-value">{{ $totalLab->cnt ?? 0 }}</div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="csvc-card orange">
        <i class="fa fa-users card-icon"></i>
        <div class="card-label">Tổng sức chứa</div>
        <div class="card-value">{{ number_format($totalCapacity->total ?? 0) }}</div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="csvc-card blue">
        <i class="fa fa-check-circle card-icon"></i>
        <div class="card-label">Phòng đang sử dụng</div>
        <div class="card-value">{{ $usedRooms->cnt ?? 0 }}</div>
    </div>
</div>

<!-- Charts Row -->
<div class="col-md-6">
    <div class="chart-panel">
        <h4><i class="fa fa-pie-chart"></i> Phân bổ theo loại phòng</h4>
        <canvas id="chartByType" height="280"></canvas>
    </div>
</div>
<div class="col-md-6">
    <div class="chart-panel">
        <h4><i class="fa fa-bar-chart"></i> Phân bổ theo khu</h4>
        <canvas id="chartByKhu" height="280"></canvas>
    </div>
</div>

<!-- Type Details + Equipment -->
<div class="col-md-6">
    <div class="chart-panel">
        <h4><i class="fa fa-list"></i> Chi tiết theo loại phòng</h4>
        @foreach($roomsByType as $rt)
        <a href="{{ route('ad.dsphonghoc', ['loai' => $rt->id]) }}" style="text-decoration:none; color:inherit;">
            <div class="type-card">
                <div>
                    <strong>{{ $rt->mota ?: '(Chưa phân loại)' }}</strong>
                    @if($rt->is_phong_lab) <span class="badge-lab">Lab</span> @endif
                    <br><small class="text-muted">Sức chứa: {{ number_format($rt->tong_socho ?? 0) }} chỗ</small>
                </div>
                <div>
                    <span class="label label-primary" style="font-size:14px">{{ $rt->total }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
<div class="col-md-6">
    <div class="chart-panel">
        <h4><i class="fa fa-cogs"></i> Trang thiết bị</h4>
        <canvas id="chartEquip" height="200"></canvas>
        <div style="margin-top:15px">
            @php
                $tong = max($equipStats->tong ?? 1, 1);
            @endphp
            <div class="progress" style="height:25px; margin-bottom:10px; border-radius:12px;">
                <div class="progress-bar progress-bar-info" style="width:{{ round(($equipStats->co_maychieu ?? 0)/$tong*100) }}%; line-height:25px">
                    Máy chiếu: {{ $equipStats->co_maychieu ?? 0 }}/{{ $tong }}
                </div>
            </div>
            <div class="progress" style="height:25px; margin-bottom:10px; border-radius:12px;">
                <div class="progress-bar progress-bar-success" style="width:{{ round(($equipStats->co_dieuhoa ?? 0)/$tong*100) }}%; line-height:25px">
                    Điều hòa: {{ $equipStats->co_dieuhoa ?? 0 }}/{{ $tong }}
                </div>
            </div>
            <div class="progress" style="height:25px; border-radius:12px;">
                <div class="progress-bar progress-bar-warning" style="width:{{ round(($equipStats->co_loa ?? 0)/$tong*100) }}%; line-height:25px">
                    Loa: {{ $equipStats->co_loa ?? 0 }}/{{ $tong }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Feedbacks -->
<div class="col-md-12">
    <div class="chart-panel">
        <h4>
            <i class="fa fa-comments"></i> Phản hồi gần đây
            <a href="{{ route('ad.csvc.phanHoiList') }}" class="btn btn-info btn-xs pull-right"><i class="fa fa-plus"></i> Gửi phản hồi</a>
        </h4>
        @if(count($recentFeedbacks) > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Phòng</th>
                    <th>Loại</th>
                    <th>Nội dung</th>
                    <th>Người gửi</th>
                    <th>Trạng thái</th>
                    <th>Ngày</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentFeedbacks as $fb)
                <tr>
                    <td><strong>{{ $fb->tenphong }}</strong></td>
                    <td>
                        @switch($fb->loai_phanhoi)
                            @case('baohanh') <span class="label label-danger">Bảo hành</span> @break
                            @case('suachua') <span class="label label-warning">Sửa chữa</span> @break
                            @case('ykien') <span class="label label-info">Ý kiến</span> @break
                            @default <span class="label label-default">Khác</span>
                        @endswitch
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($fb->noidung, 80) }}</td>
                    <td>{{ $fb->nguoi_gui }} <small>({{ $fb->vai_tro }})</small></td>
                    <td>
                        @if($fb->trangthai == 0) <span class="feedback-badge pending">Chờ xử lý</span>
                        @elseif($fb->trangthai == 1) <span class="feedback-badge processing">Đang xử lý</span>
                        @else <span class="feedback-badge done">Hoàn thành</span>
                        @endif
                    </td>
                    <td>{{ $fb->created_at ? \Carbon\Carbon::parse($fb->created_at)->format('d/m/Y H:i') : '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-muted text-center" style="padding:30px"><i class="fa fa-inbox fa-2x"></i><br>Chưa có phản hồi nào</p>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var colors = ['#667eea','#38ef7d','#f2994a','#6dd5ed','#e74c3c','#9b59b6','#1abc9c','#f39c12','#3498db','#e67e22','#2ecc71'];

    // Doughnut - by type
    var typeLabels = {!! json_encode(array_map(fn($r) => $r->mota ?: '(N/A)', $roomsByType)) !!};
    var typeData = {!! json_encode(array_map(fn($r) => $r->total, $roomsByType)) !!};
    new Chart(document.getElementById('chartByType'), {
        type: 'doughnut',
        data: {
            labels: typeLabels,
            datasets: [{ data: typeData, backgroundColor: colors.slice(0, typeLabels.length), borderWidth: 2, borderColor: '#fff' }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right', labels: { padding: 12, font: { size: 12 } } }
            },
            onClick: function(evt, item) {
                if (item.length > 0) {
                    var idx = item[0].index;
                    var typeIds = {!! json_encode(array_map(fn($r) => $r->id, $roomsByType)) !!};
                    window.location.href = '{{ route("ad.dsphonghoc") }}?loai=' + typeIds[idx];
                }
            }
        }
    });

    // Bar - by khu
    var khuLabels = {!! json_encode(array_map(fn($r) => 'Khu ' . $r->tenkhu, $roomsByKhu)) !!};
    var khuData = {!! json_encode(array_map(fn($r) => $r->total, $roomsByKhu)) !!};
    new Chart(document.getElementById('chartByKhu'), {
        type: 'bar',
        data: {
            labels: khuLabels,
            datasets: [{ label: 'Số phòng', data: khuData, backgroundColor: colors.slice(0, khuLabels.length), borderRadius: 6, borderSkipped: false }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Horizontal bar - equipment
    new Chart(document.getElementById('chartEquip'), {
        type: 'bar',
        data: {
            labels: ['Máy chiếu', 'Điều hòa', 'Loa'],
            datasets: [{
                label: 'Số phòng có',
                data: [{{ $equipStats->co_maychieu ?? 0 }}, {{ $equipStats->co_dieuhoa ?? 0 }}, {{ $equipStats->co_loa ?? 0 }}],
                backgroundColor: ['#3498db','#2ecc71','#f39c12'],
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, max: {{ $equipStats->tong ?? 0 }} } }
        }
    });
});
</script>
@stop
