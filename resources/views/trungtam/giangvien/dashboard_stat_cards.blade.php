@php
    $dashboardStats = [
        ['value' => number_format($totalClasses ?? 0), 'label' => 'Lớp được phân công', 'icon' => 'fa-users', 'color' => 'var(--primary-color)', 'background' => 'rgba(var(--primary-rgb), .08)'],
        ['value' => number_format($weekSessions ?? 0), 'label' => 'Buổi tuần này', 'icon' => 'fa-calendar', 'color' => '#2563eb', 'background' => '#dbeafe'],
        ['value' => number_format($pendingGrading ?? 0), 'label' => 'Bài cần chấm', 'icon' => 'fa-tasks', 'color' => '#b45309', 'background' => '#fef3c7'],
        ['value' => number_format($totalStudents ?? 0), 'label' => 'Học viên', 'icon' => 'fa-user', 'color' => '#db2777', 'background' => '#fce7f3'],
        ['value' => number_format($monthlyTeachingHours ?? 0, 1), 'label' => $teacherDashboardMonthlyHoursLabel ?? 'Giờ đã dạy (tháng)', 'icon' => 'fa-clock-o', 'color' => 'var(--secondary-color, #55708F)', 'background' => '#F2F4F7', 'url' => $teacherDashboardTeachingHoursUrl ?? route('center.gv.thongkegio'), 'title' => $teacherDashboardMonthlyHoursHint ?? ''],
    ];
@endphp

<style>
.gv-dashboard-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-bottom:20px}
.gv-dashboard-stat-card{display:flex;align-items:center;gap:10px;min-width:0;min-height:72px;padding:12px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 4px 14px rgba(15,23,42,.03);color:inherit;text-decoration:none;transition:transform .2s,box-shadow .2s}
.gv-dashboard-stat-card:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(15,23,42,.06);color:inherit;text-decoration:none}
a.gv-dashboard-stat-card:focus{outline:none;color:inherit;text-decoration:none}
a.gv-dashboard-stat-card:focus-visible{box-shadow:0 0 0 3px rgba(var(--primary-rgb),.2)}
.gv-dashboard-stat-icon{display:inline-flex;align-items:center;justify-content:center;flex:0 0 38px;width:38px;height:38px;border-radius:10px;background:var(--gv-stat-background);color:var(--gv-stat-color);font-size:16px}
.gv-dashboard-stat-content{min-width:0;flex:1}
.gv-dashboard-stat-number{display:block;margin:0;font-size:20px;font-weight:800;line-height:1.15;color:var(--gv-stat-color)}
.gv-dashboard-stat-label{display:block;margin:2px 0 0;font-size:10.5px;font-weight:700;line-height:1.4;letter-spacing:.2px;color:#64748b;text-transform:uppercase}
@media(max-width:1024px){.gv-dashboard-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.gv-dashboard-stat-card{flex-direction:column;justify-content:center;text-align:center;min-height:96px;padding:10px 6px;gap:6px}.gv-dashboard-stat-card:last-child{grid-column:1/-1}.gv-dashboard-stat-icon{flex-basis:34px;width:34px;height:34px;font-size:14px}.gv-dashboard-stat-number{font-size:16px}.gv-dashboard-stat-label{font-size:10px;line-height:1.25}}
@media(max-width:480px){.gv-dashboard-stats{grid-template-columns:1fr}.gv-dashboard-stat-card:last-child{grid-column:auto}}
</style>

<div class="gv-dashboard-stats">
    @foreach($dashboardStats as $stat)
        @if(isset($stat['url']))
            <a href="{{ $stat['url'] }}" class="gv-dashboard-stat-card" title="{{ $stat['title'] }}" style="--gv-stat-color:{{ $stat['color'] }};--gv-stat-background:{{ $stat['background'] }}">
        @else
            <div class="gv-dashboard-stat-card" style="--gv-stat-color:{{ $stat['color'] }};--gv-stat-background:{{ $stat['background'] }}">
        @endif
            <span class="gv-dashboard-stat-icon"><i class="fa {{ $stat['icon'] }}" aria-hidden="true"></i></span>
            <span class="gv-dashboard-stat-content">
                <span class="gv-dashboard-stat-number">{{ $stat['value'] }}</span>
                <span class="gv-dashboard-stat-label">{{ $stat['label'] }}</span>
            </span>
        @if(isset($stat['url']))
            </a>
        @else
            </div>
        @endif
    @endforeach
</div>
