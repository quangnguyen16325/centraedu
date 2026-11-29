@extends('admincp.ad_master')
@section('content')
<style>
.qm-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
.qm-header h2 { font-size:22px; font-weight:700; color:#1e293b; margin:0; }
.qm-switch { display:flex; gap:6px; }
.qm-switch a { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:500; text-decoration:none; transition:all 0.15s; }
.qm-switch a.active { background:linear-gradient(135deg,#1e3a5f,#2a5298); color:#fff; box-shadow:0 2px 8px rgba(30,58,95,0.3); }
.qm-switch a:not(.active) { background:#f1f5f9; color:#475569; }
.qm-switch a:not(.active):hover { background:#e2e8f0; }
.qm-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; }
.qm-card { background:#fff; border-radius:14px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:1px solid #f1f5f9; }
.qm-card h4 { font-size:15px; font-weight:600; color:#334155; margin:0 0 16px; display:flex; align-items:center; gap:8px; }
.qm-kpi { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:24px; }
.qm-kpi-card { background:#fff; border-radius:12px; padding:20px; text-align:center; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.06); }
.qm-kpi-value { font-size:28px; font-weight:700; }
.qm-kpi-label { font-size:12px; color:#64748b; margin-top:4px; text-transform:uppercase; letter-spacing:0.5px; }
.qm-full { grid-column:1/-1; }
canvas { max-height:380px; }
@media(max-width:768px) { .qm-grid,.qm-kpi { grid-template-columns:1fr; } }
</style>

@php
    // Calculate totals from $slng (by nganh)
    $totalNhapHoc = 0; $totalNu = 0; $totalBTH = 0; $totalXTH = 0; $totalTN = 0; $totalTD = 0;
    $nganhLabels = []; $nganhData = []; $nganhConlai = [];
    foreach ($slng as $item) {
        $totalNhapHoc += $item->soluong;
        $totalNu += $item->nu;
        $totalBTH += $item->buocthoihoc;
        $totalXTH += $item->thoihoc;
        $totalTN += $item->totnghiep;
        $totalTD += $item->tamdung;
        $nganhLabels[] = $item->tennganh;
        $nganhData[] = (int)$item->soluong;
        $nganhConlai[] = (int)($item->soluong - $item->buocthoihoc - $item->thoihoc - $item->totnghiep);
    }
    $totalConlai = $totalNhapHoc - $totalBTH - $totalXTH - $totalTN;

    // By khoa (cohort)
    $khoaLabels = []; $khoaSL = []; $khoaConlai2 = [];
    foreach ($sltk as $item) {
        $khoaLabels[] = $item->tenkhoa;
        $khoaSL[] = (int)$item->soluong;
        $khoaConlai2[] = (int)($item->soluong - $item->buocthoihoc - $item->thoihoc - $item->totnghiep);
    }
@endphp

<div class="qm-header">
    <h2>📊 Tổng quan quy mô đào tạo</h2>
    <div class="qm-switch">
        <a href="/admincp/tk-hocvu/quymo"><i class="fa fa-table"></i> Bảng dữ liệu</a>
        <a href="/admincp/tk-hocvu/tong-quan" class="active"><i class="fa fa-bar-chart"></i> Biểu đồ</a>
    </div>
</div>

<!-- KPI Cards -->
<div class="qm-kpi">
    <div class="qm-kpi-card">
        <div class="qm-kpi-value" style="color:#3b82f6">{{ number_format($totalNhapHoc) }}</div>
        <div class="qm-kpi-label">Tổng nhập học</div>
    </div>
    <div class="qm-kpi-card">
        <div class="qm-kpi-value" style="color:#059669">{{ number_format($totalConlai) }}</div>
        <div class="qm-kpi-label">Đang theo học</div>
    </div>
    <div class="qm-kpi-card">
        <div class="qm-kpi-value" style="color:#8b5cf6">{{ number_format($totalTN) }}</div>
        <div class="qm-kpi-label">Tốt nghiệp</div>
    </div>
    <div class="qm-kpi-card">
        <div class="qm-kpi-value" style="color:#ef4444">{{ number_format($totalBTH + $totalXTH) }}</div>
        <div class="qm-kpi-label">Thôi học</div>
    </div>
</div>

<!-- Charts Grid -->
<div class="qm-grid">
    <!-- Pie: Status Distribution -->
    <div class="qm-card">
        <h4>🎯 Phân bố trạng thái sinh viên</h4>
        <canvas id="chartStatus"></canvas>
    </div>
    
    <!-- Bar: By Nganh -->
    <div class="qm-card">
        <h4>📊 Quy mô theo ngành</h4>
        <canvas id="chartNganh"></canvas>
    </div>

    <!-- Bar: By Khoa (Cohort) -->
    <div class="qm-card qm-full">
        <h4>📈 Quy mô theo khóa</h4>
        <canvas id="chartKhoa"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Pie
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Đang theo học', 'Tốt nghiệp', 'Buộc thôi học', 'Xin thôi học', 'Tạm dừng'],
            datasets: [{
                data: [{{ $totalConlai }}, {{ $totalTN }}, {{ $totalBTH }}, {{ $totalXTH }}, {{ $totalTD }}],
                backgroundColor: ['#3b82f6','#8b5cf6','#ef4444','#f97316','#94a3b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true } } }
        }
    });

    // Nganh Bar
    new Chart(document.getElementById('chartNganh'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($nganhLabels) !!},
            datasets: [
                { label: 'Nhập học', data: {!! json_encode($nganhData) !!}, backgroundColor: '#93c5fd', borderRadius: 6 },
                { label: 'Còn lại', data: {!! json_encode($nganhConlai) !!}, backgroundColor: '#3b82f6', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true, indexAxis: 'y',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            scales: { x: { grid: { display: false } } }
        }
    });

    // Khoa Bar
    new Chart(document.getElementById('chartKhoa'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($khoaLabels) !!},
            datasets: [
                { label: 'Nhập học', data: {!! json_encode($khoaSL) !!}, backgroundColor: '#a78bfa', borderRadius: 6 },
                { label: 'Đang học', data: {!! json_encode($khoaConlai2) !!}, backgroundColor: '#34d399', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            scales: { y: { grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }
        }
    });
});
</script>
@stop
