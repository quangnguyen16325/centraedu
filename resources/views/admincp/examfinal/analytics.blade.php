@extends('admincp.ad_master')
@section('content')
<style>
.an-header { background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%); border-radius: 12px; padding: 20px 24px; color: #fff; margin-bottom: 16px; }
.an-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.an-header .sub { opacity: 0.85; font-size: 12px; margin-top: 4px; }
.stats-row { display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap; }
.stat-card { flex:1; min-width:100px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:14px 16px; text-align:center; }
.stat-card .val { font-size:22px; font-weight:700; display:block; }
.stat-card .lbl { font-size:10px; color:#64748b; text-transform:uppercase; }
.chart-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:18px 22px; margin-bottom:12px; }
.chart-card h4 { margin:0 0 12px; font-size:14px; color:#1e293b; font-weight:600; border-bottom:2px solid #7c3aed; padding-bottom:6px; }
.q-stat-row { display:flex; align-items:center; gap:8px; padding:6px 0; border-bottom:1px solid #f1f5f9; font-size:12px; }
.q-stat-bar { height:6px; border-radius:3px; transition:width .3s; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
</style>

<div class="col-md-12">
    <div class="an-header">
        <a href="{{ route('ad.examfinal.detail', $hocphan->id) }}" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-bar-chart"></i> Thống kê & Phân tích — {{ $hocphan->tenhocphan }}</h2>
        <div class="sub">{{ $hocphan->mahocphan }} • Dữ liệu từ {{ $totalAttempts }} lượt thi</div>
    </div>

    <div class="stats-row">
        <div class="stat-card"><span class="val" style="color:#7c3aed">{{ $totalAttempts }}</span><span class="lbl">Tổng lượt thi</span></div>
        <div class="stat-card"><span class="val" style="color:#059669">{{ $passCount }}</span><span class="lbl">Đạt</span></div>
        <div class="stat-card"><span class="val" style="color:#dc2626">{{ $failCount }}</span><span class="lbl">Không đạt</span></div>
        <div class="stat-card"><span class="val" style="color:#2563eb">{{ $avgScore }}</span><span class="lbl">TB</span></div>
        <div class="stat-card"><span class="val" style="color:#059669">{{ $maxScore }}</span><span class="lbl">Cao nhất</span></div>
        <div class="stat-card"><span class="val" style="color:#dc2626">{{ $minScore }}</span><span class="lbl">Thấp nhất</span></div>
    </div>

    @if($totalAttempts > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="chart-card">
                <h4><i class="fa fa-bar-chart"></i> Phân bố điểm</h4>
                <canvas id="distributionChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-card">
                <h4><i class="fa fa-pie-chart"></i> Tỉ lệ Đạt/Trượt</h4>
                <canvas id="passFailChart" height="200"></canvas>
            </div>
        </div>
    </div>

    @if(!empty($examStats))
    <div class="chart-card">
        <h4><i class="fa fa-file-text"></i> Thống kê theo đề thi</h4>
        <table class="table table-striped" style="font-size:12px; margin:0">
            <thead>
                <tr><th>Đề thi</th><th>Lượt thi</th><th>Điểm TB</th><th>Đạt</th><th>Trượt</th><th>Tỷ lệ đạt</th></tr>
            </thead>
            <tbody>
            @foreach($examStats as $es)
                @php $pRate = ($es['pass'] + $es['fail']) > 0 ? round($es['pass'] / ($es['pass'] + $es['fail']) * 100) : 0; @endphp
                <tr>
                    <td>{{ $es['title'] }}</td>
                    <td>{{ $es['attempts'] }}</td>
                    <td><strong>{{ $es['avg'] }}</strong></td>
                    <td style="color:#059669; font-weight:600">{{ $es['pass'] }}</td>
                    <td style="color:#dc2626; font-weight:600">{{ $es['fail'] }}</td>
                    <td><div style="width:80px; background:#f1f5f9; border-radius:4px; overflow:hidden"><div style="width:{{ $pRate }}%; background:#059669; height:16px; line-height:16px; text-align:center; color:#fff; font-size:10px">{{ $pRate }}%</div></div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if(!empty($questionStats))
    <div class="chart-card">
        <h4><i class="fa fa-question-circle"></i> Phân tích độ khó câu hỏi (sắp xếp từ khó → dễ)</h4>
        @foreach($questionStats as $qs)
        <div class="q-stat-row">
            <div style="flex:1; min-width:200px">{{ $qs['text'] }}
                <span style="font-size:10px; color:#94a3b8; margin-left:4px">
                    [{{ $qs['difficulty'] == 1 ? 'Dễ' : ($qs['difficulty'] == 2 ? 'TB' : 'Khó') }}]
                </span>
            </div>
            <div style="width:200px">
                <div style="background:#f1f5f9; border-radius:4px; overflow:hidden">
                    <div class="q-stat-bar" style="width:{{ $qs['rate'] }}%; background:{{ $qs['rate'] > 70 ? '#059669' : ($qs['rate'] > 40 ? '#d97706' : '#dc2626') }}"></div>
                </div>
            </div>
            <div style="width:80px; text-align:right; font-weight:600; color:{{ $qs['rate'] > 70 ? '#059669' : ($qs['rate'] > 40 ? '#d97706' : '#dc2626') }}">{{ $qs['rate'] }}%</div>
            <div style="width:60px; text-align:right; color:#94a3b8; font-size:11px">{{ $qs['correct'] }}/{{ $qs['total'] }}</div>
        </div>
        @endforeach
    </div>
    @endif

    @if($acViolations > 0)
    <div class="chart-card" style="border-left:4px solid #f59e0b">
        <h4><i class="fa fa-shield"></i> Giám sát Anti-Cheat</h4>
        <div class="stats-row" style="margin-bottom:0">
            <div class="stat-card" style="border-color:#fef3c7; background:#fffbeb">
                <span class="val" style="color:#d97706">{{ $acViolations }}</span>
                <span class="lbl">Vi phạm</span>
            </div>
            <div class="stat-card" style="border-color:#fef3c7; background:#fffbeb">
                <span class="val" style="color:#dc2626">{{ $acMaxSwitches }}</span>
                <span class="lbl">Max switches</span>
            </div>
            <div class="stat-card" style="border-color:#fef3c7; background:#fffbeb">
                <span class="val" style="color:#d97706">{{ $acAvgSwitches }}</span>
                <span class="lbl">TB switches</span>
            </div>
            <div class="stat-card">
                <span class="val" style="color:#2563eb">{{ $acUniqueIPs }}</span>
                <span class="lbl">IP khác nhau</span>
            </div>
        </div>
    </div>
    @endif

    @else
    <div style="text-align:center; padding:40px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; color:#94a3b8">
        <i class="fa fa-bar-chart" style="font-size:32px"></i>
        <p style="margin-top:12px">Chưa có dữ liệu. Khi sinh viên hoàn thành bài thi, thống kê sẽ hiện tại đây.</p>
    </div>
    @endif

    <div style="margin-top:12px; text-align:center">
        <a href="{{ route('ad.examfinal.exportCsv', $hocphan->id) }}" class="btn btn-success" style="border-radius:8px"><i class="fa fa-download"></i> Xuất bảng điểm CSV</a>
        <a href="{{ route('ad.examfinal.detail', $hocphan->id) }}" class="btn btn-default" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Quay lại</a>
    </div>
</div>

@if($totalAttempts > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Score Distribution
new Chart(document.getElementById('distributionChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($distribution)) !!},
        datasets: [{
            label: 'Số lượt',
            data: {!! json_encode(array_values($distribution)) !!},
            backgroundColor: {!! json_encode(array_map(function($k) use ($maxPossible) {
                $ratio = $maxPossible > 0 ? $k / $maxPossible : 0;
                return $ratio >= 0.5 ? 'rgba(5, 150, 105, 0.7)' : 'rgba(220, 38, 38, 0.7)';
            }, array_keys($distribution))) !!},
            borderRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { title: { display: true, text: 'Điểm' } } }
    }
});

// Pass/Fail
new Chart(document.getElementById('passFailChart'), {
    type: 'doughnut',
    data: {
        labels: ['Đạt', 'Không đạt'],
        datasets: [{
            data: [{{ $passCount }}, {{ $failCount }}],
            backgroundColor: ['#059669', '#dc2626'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
        }
    }
});
</script>
@endif
@stop
