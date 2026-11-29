@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
    :root {
        --primary-indigo: #6366f1;
        --primary-emerald: #10b981;
        --border-color: #e2e8f0;
        --primary-color: #1E3A8A;
        --primary-dark: #172554;
        --primary-light: #3B82F6;
        --primary-rgb: 30, 58, 138;
    }

    .ol-filter{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:14px 18px;margin-bottom:16px;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .ol-filter input,.ol-filter select{border:1.5px solid #e2e8f0;border-radius:10px;padding:8px 12px;font-size:13px}
    .ol-filter input:focus,.ol-filter select:focus{border-color:var(--primary-color);outline:none;box-shadow:0 0 0 3px rgba(var(--primary-rgb),.1)}
    
    .ol-status-icons{display:flex;gap:6px}
    .ol-status-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;cursor:pointer;border:1.5px solid #e2e8f0;transition:all .15s}
    .ol-status-icon:hover{transform:translateY(-1px)}
    .ol-status-icon.active{box-shadow:0 0 0 3px rgba(var(--primary-rgb),.16);transform:translateY(-1px);border-color:var(--primary-color) !important}
    .ol-status-icon.dimmed{opacity:0.35;filter:grayscale(100%)}
    
    .ol-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:12px;overflow:hidden;transition:all .25s}
    .ol-card:hover{border-color:var(--primary-light);box-shadow:0 6px 16px rgba(var(--primary-rgb),.08);transform:translateY(-2px)}
    .ol-card-inner{display:flex;align-items:stretch}
    .ol-card-accent{width:4px;flex-shrink:0}
    .ol-card-accent-live{background:linear-gradient(180deg,#ef4444,#dc2626)}
    .ol-card-accent-scheduled{background:linear-gradient(180deg,#3b82f6,#2563eb)}
    .ol-card-accent-completed{background:linear-gradient(180deg,var(--primary-light),var(--primary-color))}
    .ol-card-accent-cancelled{background:linear-gradient(180deg,#94a3b8,#64748b)}
    .ol-card-body{flex:1;padding:14px 18px}
    .ol-card-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px}
    .ol-class-name{font-size:14px;font-weight:700;color:#1e293b}
    .ol-live-badge{background:var(--primary-color);color:#fff;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700;display:inline-flex;align-items:center;gap:4px;animation:pulse 2s infinite}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
    .ol-card-meta{display:flex;gap:16px;flex-wrap:wrap;font-size:12px;color:#64748b;margin-bottom:8px}
    .ol-card-meta i{color:var(--primary-color);margin-right:4px}
    .ol-card-session{background:rgba(var(--primary-rgb), 0.04);border-radius:10px;padding:10px 14px;font-size:12px;display:flex;align-items:center;gap:10px;margin-top:8px;border:1px solid rgba(var(--primary-rgb), 0.08)}
    .ol-card-session .time{font-weight:700;color:#1e293b;font-size:14px}
    .ol-card-actions{display:flex;align-items:center;padding:0 16px;border-left:1px solid #f1f5f9;gap:6px}
    .ol-enter-btn{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;border:none;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;white-space:nowrap;transition:all .15s}
    .ol-enter-btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(var(--primary-rgb),.3);color:#fff}
    .ol-count-bar{background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:10px 16px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#64748b}
    .ol-count-bar strong{color:var(--primary-color) !important}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Quản lý buổi học trực tuyến"
        description="Lịch dạy online · Trung tâm đào tạo."
        icon="fa-video-camera"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.lichday.index') }}" class="center-page-header-btn">
                <i class="fa fa-calendar" aria-hidden="true"></i>
                <span>Xem Calendar</span>
            </a>
            <button type="button" class="center-page-header-btn" onclick="document.getElementById('addLd').style.display='flex'">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Thêm buổi dạy</span>
            </button>
        </x-slot>
    </x-center.page-header>
    @if(session('flash_message'))<div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div>@endif

    {{-- Filter Bar --}}
    <div class="ol-filter">
        <input type="text" placeholder="🔍 Tìm kiếm ..." style="flex:1;min-width:180px" id="olSearch" onkeyup="filterOl()">
        <span style="font-size:12px;color:#64748b;font-weight:600">Trạng thái:</span>
        <div class="ol-status-icons">
            <div class="ol-status-icon" style="background:#fef3c7;border-color:#f59e0b" title="Đã lên lịch" onclick="filterOlSt('scheduled')"><i class="fa-regular fa-clock" style="color:#d97706"></i></div>
            <div class="ol-status-icon" style="background:#fee2e2;border-color:#ef4444" title="Đang diễn ra" onclick="filterOlSt('live')"><i class="fa fa-circle" style="color:#dc2626;font-size:10px;animation:pulse 2s infinite"></i></div>
            <div class="ol-status-icon" style="background:#d1fae5;border-color:#22c55e" title="Hoàn thành" onclick="filterOlSt('completed')"><i class="fa fa-circle-check" style="color:#16a34a"></i></div>
            <div class="ol-status-icon" style="background:#f1f5f9;border-color:#94a3b8" title="Đã hủy" onclick="filterOlSt('cancelled')"><i class="fa fa-circle-xmark" style="color:#475569"></i></div>
            <div class="ol-status-icon" style="background:#dbeafe;border-color:#3b82f6" title="Tất cả" onclick="filterOlSt('all')"><i class="fa fa-list" style="color:#2563eb"></i></div>
        </div>
        <select id="olClass" onchange="filterOl()">
            <option value="">Lớp học: Tất cả</option>
            @foreach($classes as $cl)
            <option value="{{ $cl->ten_lop }}">{{ $cl->ten_lop }}</option>
            @endforeach
        </select>
    </div>

    {{-- Count Bar --}}
    <div class="ol-count-bar">
        <span>Tổng số <strong>{{ count($schedules) }}</strong> buổi dạy</span>
    </div>

    {{-- Session Cards --}}
    @forelse($schedules as $s)
    @php
        $isToday = \Carbon\Carbon::parse($s->ngay)->isToday();
        $isPast = \Carbon\Carbon::parse($s->ngay)->isPast();
        $status = $s->trang_thai ?? ($isToday ? 'live' : ($isPast ? 'completed' : 'scheduled'));
        $accentClass = match($status) { 'live' => 'live', 'completed' => 'completed', 'cancelled' => 'cancelled', default => 'scheduled' };
        $pInfo = $s->platform_info ?? ['label' => 'Trực tuyến', 'icon' => 'fa-globe', 'color' => '#64748b', 'bg' => '#f1f5f9'];
    @endphp
    <div class="ol-card" data-class="{{ $s->ten_lop }}" data-status="{{ $status }}">
        <div class="ol-card-inner">
            <div class="ol-card-accent ol-card-accent-{{ $accentClass }}"></div>
            <div class="ol-card-body">
                <div class="ol-card-top">
                    <div>
                        <span class="ol-class-name">Lớp học: {{ $s->ten_lop }}</span>
                        @if($isToday && !$isPast)
                        <span class="ol-live-badge">● Live</span>
                        @endif
                    </div>
                    <span style="font-size:11px;color:#94a3b8">ID: {{ $s->id }}</span>
                </div>
                <div class="ol-card-meta">
                    @if($s->email_gv)<span><i class="fa fa-user"></i> Giáo viên: {{ $s->email_gv }}</span>@endif
                    <span><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}</span>
                    <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:{{ $pInfo['bg'] }};color:{{ $pInfo['color'] }};font-weight:600">
                        <i class="fa {{ $pInfo['icon'] }}"></i> {{ $pInfo['label'] }}
                    </span>
                </div>
                <div class="ol-card-session">
                    <span><i class="fa fa-clock-o"></i></span>
                    <span>Buổi trực tuyến{{ $isToday ? ' đang diễn ra' : '' }}:</span>
                    <span class="time">{{ substr($s->gio_bat_dau,0,5) }} - {{ substr($s->gio_ket_thuc,0,5) }}</span>
                    <span style="font-size:11px;color:#94a3b8">{{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}</span>
                </div>
                @if($s->noi_dung)<div style="margin-top:8px;font-size:12px;color:#64748b"><i class="fa fa-file-text-o"></i> {{ \Illuminate\Support\Str::limit($s->noi_dung, 80) }}</div>@endif
            </div>
            <div class="ol-card-actions">
                @if($s->join_url)
                <a href="{{ $s->join_url }}" target="_blank" class="ol-enter-btn"><i class="fa {{ $s->platform_info['icon'] }}"></i> Vào lớp</a>
                @else
                <span style="font-size:12px;color:#94a3b8;text-align:center">Chưa có<br>link</span>
                @endif
                <form action="/admincp/center/lich-day/{{ $s->id }}/xoa" method="POST" onsubmit="return confirm('Xóa?')">@csrf<button style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:6px"><i class="fa fa-trash"></i></button></form>
            </div>
        </div>
    </div>
    @empty
    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px;text-align:center;color:#94a3b8">
        <i class="fa fa-video-camera" style="font-size:48px;display:block;margin-bottom:12px;color:var(--primary-light)"></i>Chưa có buổi dạy nào
    </div>
    @endforelse
</div>

{{-- Add Modal --}}
<div id="addLd" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
<div style="background:#fff;border-radius:16px;padding:28px;max-width:500px;width:90%">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px"><h4 style="margin:0;font-weight:700"><i class="fa fa-video-camera" style="color:var(--primary-color)"></i> Thêm buổi dạy trực tuyến</h4><button onclick="document.getElementById('addLd').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer">&times;</button></div>
<form action="/admincp/center/lich-day/them" method="POST">@csrf
<div class="form-group"><label style="font-size:13px;font-weight:500">Lớp</label><select name="center_lhp_id" class="form-control" required style="border-radius:10px">@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->ten_lop }}</option>@endforeach</select></div>
<div class="form-group"><label style="font-size:13px;font-weight:500">Email GV</label><input type="email" name="email_gv" class="form-control" required style="border-radius:10px"></div>
<div class="form-group"><label style="font-size:13px;font-weight:500">Ngày</label><input type="date" name="ngay" class="form-control" required style="border-radius:10px"></div>
<div style="display:flex;gap:10px">
<div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Bắt đầu</label><input type="time" name="gio_bat_dau" class="form-control" required style="border-radius:10px"></div>
<div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Kết thúc</label><input type="time" name="gio_ket_thuc" class="form-control" required style="border-radius:10px"></div>
</div>
<div class="form-group"><label style="font-size:13px;font-weight:500">Link meeting</label><input type="url" name="link_meeting" class="form-control" style="border-radius:10px" placeholder="https://meet.google.com/..."></div>
<div class="form-group"><label style="font-size:13px;font-weight:500">Nội dung</label><textarea name="noi_dung" class="form-control" rows="2" style="border-radius:10px"></textarea></div>
<button type="submit" style="width:100%;padding:12px;border-radius:12px;font-size:14px;font-weight:600;border:none;cursor:pointer;background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;margin-top:8px"><i class="fa fa-plus"></i> Thêm buổi dạy</button>
</form></div></div>

<script>
function filterOl() {
    var search = document.getElementById('olSearch').value.toLowerCase();
    var cls = document.getElementById('olClass').value;
    document.querySelectorAll('.ol-card').forEach(function(c) {
        var matchSearch = !search || c.textContent.toLowerCase().indexOf(search) > -1;
        var matchClass = !cls || c.dataset.class === cls;
        c.style.display = (matchSearch && matchClass) ? 'block' : 'none';
    });
}
function filterOlSt(st) {
    document.querySelectorAll('.ol-card').forEach(function(c) {
        c.style.display = (st === 'all' || c.dataset.status === st) ? 'block' : 'none';
    });
}
</script>
@endsection
