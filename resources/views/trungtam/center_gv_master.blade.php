<!DOCTYPE html>
<html lang="vi">
<head>
@php
    $teacherBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $teacherBrandName = $teacherBrand['name'] ?? setting('center.name', 'Centra Edu');
    $teacherBrandTagline = $teacherBrand['tagline'] ?? setting('center.tagline', 'Nền tảng đào tạo thông minh');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('title')@yield('title') - @endif {{ $teacherBrandName }} - Trung tâm đào tạo - Giảng viên</title>
<link rel="shortcut icon" id="center-favicon" href="{{ $faviconUrl }}" type="image/png">
<link rel="icon" id="center-favicon-png" href="{{ $faviconUrl }}" type="image/png">
<script>
    (function() {
        const fav = document.getElementById('center-favicon');
        const favPng = document.getElementById('center-favicon-png');

        @if($faviconFallbackUrl)
            const fallbackUrl = "{{ $faviconFallbackUrl }}";
            const img = new Image();

            img.onerror = function() {
                if (fav) {
                    fav.href = fallbackUrl;
                }

                if (favPng) {
                    favPng.href = fallbackUrl;
                }
            };

            img.src = "{{ $faviconUrl }}";
        @endif
    })();
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/css/center-form-button.css?v=2">
@php
    $teacherPrimaryColor = setting('center.primary_color', '#0D1830');
    $teacherPrimaryRgb = preg_match('/^#[0-9a-fA-F]{6}$/', $teacherPrimaryColor)
        ? implode(', ', array_map('hexdec', str_split(substr($teacherPrimaryColor, 1), 2)))
        : '13, 24, 48';
@endphp
<style>
:root {
    --primary: {{ $teacherPrimaryColor }};
    --primary-color: {{ $teacherPrimaryColor }};
    --primary-dark: {{ setting('center.primary_dark', '#071026') }};
    --primary-light: {{ setting('center.primary_light', '#1A2E5A') }};
    --primary-rgb: {{ $teacherPrimaryRgb }};
    --secondary-color: {{ setting('center.secondary_color', '#55708F') }};
    --accent-color: {{ setting('center.accent_color', '#E60012') }};
    --bg: {{ setting('center.bg_color', '#F2F4F7') }};
    --sidebar-bg: var(--primary-color);
    --sidebar-text: #b7c5d8;
    --sidebar-active: var(--accent-color);
    --card-bg: #fff;
    --text: {{ setting('center.text_color', '#0D1830') }};
    --text-muted: #64748b;
    --border: #e2e8f0;
    --radius: 12px;
}
* { box-sizing: border-box; }
body { font-family: 'Inter', sans-serif; margin: 0; background: var(--bg); color: var(--text); }

.ctr-sidebar {
    position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
    background: var(--sidebar-bg); overflow-y: auto; z-index: 100;
    display: flex; flex-direction: column;
    scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.1) transparent;
}
.ctr-sidebar::-webkit-scrollbar { width: 4px; }
.ctr-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }

.ctr-sidebar-brand {
    padding: 15px 16px 13px; border-bottom: 1px solid rgba(255,255,255,.06);
    display: flex; align-items: center; gap: 10px; flex-shrink: 0;
}
.ctr-brand-icon {
    width: 34px; height: 34px; border-radius: 9px;
    background: var(--accent-color);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 800; font-size: 14px; flex-shrink: 0;
}
.ctr-brand-text h3 { margin: 0; font-size: 12.5px; font-weight: 700; color: #f1f5f9; }
.ctr-brand-text p  { margin: 2px 0 0; font-size: 10px; line-height: 1.4; color: #94a3b8; }

.ctr-today-banner {
    margin: 10px 10px 0; padding: 9px 11px;
    border-radius: 10px;
    background: linear-gradient(135deg,rgba(239,68,68,.13),rgba(220,38,38,.08));
    border: 1px solid rgba(239,68,68,.3); flex-shrink: 0;
    animation: livePulse 2s ease-in-out infinite;
}
@keyframes livePulse {
    0%,100% { border-color: rgba(239,68,68,.3); box-shadow: none; }
    50% { border-color: rgba(239,68,68,.65); box-shadow: 0 0 8px rgba(239,68,68,.2); }
}
.ctr-today-title  { display:flex;align-items:center;gap:5px;font-size:9.5px;font-weight:700;color:#f87171;text-transform:uppercase;letter-spacing:.5px; }
.ctr-today-dot    { width:6px;height:6px;border-radius:50%;background:#ef4444;animation:dotBlink 1.2s infinite; }
@keyframes dotBlink { 0%,100%{opacity:1;} 50%{opacity:.25;} }
.ctr-today-class  { font-size:11px;color:#fca5a5;font-weight:600;margin:3px 0 1px; }
.ctr-today-time   { font-size:10px;color:#64748b; }
.ctr-today-btn    {
    display:inline-block;margin-top:7px;padding:4px 10px;
    background:#ef4444;color:#fff;border-radius:6px;font-size:10.5px;
    font-weight:700;text-decoration:none;transition:background .15s;
}
.ctr-today-btn:hover { background:#dc2626;color:#fff; }

.ctr-sidebar-nav { flex: 1; padding: 8px 0 4px; }
.ctr-menu-section { padding: 0 8px; margin-bottom: 2px; }
.ctr-menu-section h4 {
    font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px;
    color: #334155; padding: 8px 10px 3px; margin: 0;
}
.ctr-menu-section ul { list-style: none; padding: 0; margin: 0; }
.ctr-menu-section li a {
    display: flex; align-items: center; gap: 9px;
    padding: 7px 10px; border-radius: 8px; color: var(--sidebar-text);
    text-decoration: none; font-size: 12.5px; transition: all .15s;
}
.ctr-menu-section li a:hover  { background: rgba(255,255,255,.09); color: #fff; text-decoration: none; }
.ctr-menu-section li a.active { background: var(--sidebar-active); color: #fff; }
.ctr-menu-section li a i { width: 16px; text-align: center; font-size: 13px; flex-shrink: 0; }

.ctr-divider { height: 1px; background: rgba(255,255,255,.05); margin: 5px 10px; }

.ctr-badge {
    margin-left: auto; font-size: 9px; font-weight: 700;
    border-radius: 6px; padding: 1px 6px; white-space: nowrap; flex-shrink: 0;
}
.ctr-badge-blue   { background: rgba(59,130,246,.2);  color: #93c5fd; }
.ctr-badge-red    { background: rgba(239,68,68,.2);   color: #fca5a5; }
.ctr-badge-orange { background: rgba(249,115,22,.2);  color: #fdba74; }
.ctr-badge-green  { background: rgba(16,185,129,.18); color: #6ee7b7; }
.ctr-badge-purple { background: rgba(139,92,246,.2);  color: #c4b5fd; }

.ctr-sub-nav { padding-left: 24px; padding-bottom: 2px; }
.ctr-sub-nav a {
    display: flex !important; align-items: center; gap: 6px;
    font-size: 11.5px !important; padding: 3px 8px !important;
    border-radius: 6px; color: #64748b !important; text-decoration: none; transition: color .15s;
}
.ctr-sub-nav a:hover  { color: #94a3b8 !important; }
.ctr-sub-nav a.active { background: rgba(255,255,255,.1) !important; color: #fff !important; }

/* Tree hierarchical submenu in Teacher sidebar */
.ctr-tree-item { position: relative; }
.ctr-tree-toggle {
    display: flex !important; align-items: center !important; gap: 9px !important;
    padding: 7px 10px !important; border-radius: 8px !important; color: var(--sidebar-text) !important;
    text-decoration: none !important; font-size: 12.5px !important; transition: all .15s !important;
    cursor: pointer !important; width: 100% !important; border: none !important; background: transparent;
}
.ctr-tree-toggle:hover { background: rgba(255,255,255,.09) !important; color: #fff !important; text-decoration: none !important; }
.ctr-tree-toggle.active {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.15) !important;
    color: #fff !important;
}
.ctr-tree-toggle i.fa-database,
.ctr-tree-toggle.active i.fa-database { color: #94a3b8 !important; }
.ctr-tree-chevron {
    margin-left: auto !important; font-size: 9px !important; transition: transform .2s ease !important;
    color: #94a3b8 !important;
}
.ctr-tree-item.open .ctr-tree-chevron { transform: rotate(180deg) !important; }
.ctr-tree-sub {
    list-style: none !important; padding: 4px 0 4px 0 !important;
    margin: 2px 0 4px 18px !important; position: relative !important;
}
.ctr-tree-sub::before {
    content: '' !important; position: absolute !important;
    top: 0 !important; bottom: 12px !important; left: 9px !important;
    width: 1.5px !important; background: rgba(255, 255, 255, 0.2) !important;
}
.ctr-tree-sub li { position: relative !important; margin: 2px 0 !important; }
.ctr-tree-sub li a {
    display: flex !important; align-items: center !important;
    padding: 6px 10px 6px 24px !important; font-size: 12px !important;
    border-radius: 6px !important; color: var(--sidebar-text, #b7c5d8) !important;
    text-decoration: none !important; position: relative !important;
    transition: all 0.15s ease !important;
}
.ctr-tree-sub li a .ctr-tree-dot {
    position: absolute !important; left: 6px !important; top: 50% !important;
    transform: translateY(-50%) !important; width: 7px !important; height: 7px !important;
    border-radius: 50% !important; background: #64748b !important;
    transition: all 0.15s ease !important;
}
.ctr-tree-sub li a:hover {
    background: rgba(255, 255, 255, .08) !important;
    color: #fff !important;
}
.ctr-tree-sub li a:hover .ctr-tree-dot { background: #cbd5e1 !important; }
.ctr-tree-sub li.active a,
.ctr-tree-sub li a.active {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.25) !important;
    color: #fff !important; font-weight: 700 !important;
}
.ctr-tree-sub li.active a .ctr-tree-dot,
.ctr-tree-sub li a.active .ctr-tree-dot {
    background: var(--accent-color, #E60012) !important;
    box-shadow: 0 0 6px var(--accent-color, #E60012) !important;
}

.ctr-class-chip {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 9px; padding: 1px 5px; border-radius: 4px;
    margin-left: auto; font-weight: 600; flex-shrink: 0;
}
.ctr-chip-11     { background: rgba(255,255,255,.12); color: #fff; }
.ctr-chip-group  { background: rgba(59,130,246,.15); color: #60a5fa; }

.ctr-sidebar-user {
    padding: 11px 14px; border-top: 1px solid rgba(255,255,255,.06);
    display: flex; align-items: center; gap: 9px; flex-shrink: 0;
}
.ctr-sidebar-user .avatar {
    width: 30px; height: 30px; border-radius: 50%; background: var(--primary);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; font-size: 12px; flex-shrink: 0;
}
.ctr-sidebar-user .info { flex: 1; min-width: 0; }
.ctr-sidebar-user .info .uname { font-size: 11.5px; font-weight: 600; color: #e2e8f0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ctr-sidebar-user .info .urole { font-size: 10px; color: #475569; }

.ctr-main { margin-left: 260px; min-height: 100vh; }
.ctr-topbar {
    position: sticky; top: 0; z-index: 50; background: var(--card-bg);
    border-bottom: 1px solid var(--border); padding: 0 24px; height: 52px;
    display: flex; align-items: center; justify-content: space-between;
}
.ctr-topbar h4 { margin: 0; font-size: 14px; font-weight: 600; }
.ctr-topbar-actions { display: flex; align-items: center; gap: 14px; position: relative; }
.ctr-topbar-date { font-size: 11px; color: var(--text-muted); }
.ctr-topbar-notification {
    position: relative; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;
    border-radius: 9px; color: var(--text-muted); text-decoration: none; transition: background .15s, color .15s;
}
.ctr-notification-count { position: absolute; top: -4px; right: -5px; min-width: 17px; height: 17px; padding: 0 4px; border-radius: 999px; background: #3b82f6; color: #fff; font-size: 10px; font-weight: 700; line-height: 17px; text-align: center; }
.ctr-notification-count[hidden] { display: none; }
.ctr-topbar-notification:hover, .ctr-topbar-notification:focus { background: var(--bg); color: var(--primary); text-decoration: none; }
.ctr-topbar-notification:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }
.ctr-notification-popup {
    position: absolute; top: calc(100% + 10px); right: 0; z-index: 100; width: min(440px, calc(100vw - 24px));
    overflow: hidden; background: #fff; border: 1px solid var(--border); border-radius: 14px;
    box-shadow: 0 16px 40px rgba(15, 23, 42, .18);
}
.ctr-notification-popup[hidden] { display: none; }
.ctr-notification-popup-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-bottom: 1px solid #edf0f4; }
.ctr-notification-popup-head strong { font-size: 15px; }
.ctr-notification-mark-all { border: 0; padding: 0; background: transparent; color: #2563eb; font-weight: 600; cursor: pointer; }
.ctr-notification-list { max-height: min(58vh, 520px); overflow-y: auto; }
.ctr-notification-item { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; color: var(--text); text-decoration: none; border-bottom: 1px solid #edf0f4; }
.ctr-notification-item:hover, .ctr-notification-item:focus { color: var(--text); background: #f8fbff; text-decoration: none; }
.ctr-notification-item.unread { background: #eff6ff; }
.ctr-notification-item-icon { display: flex; flex: 0 0 38px; width: 38px; height: 38px; align-items: center; justify-content: center; border-radius: 11px; background: #dbeafe; color: #2563eb; }
.ctr-notification-item-body { min-width: 0; flex: 1; }
.ctr-notification-item-title { display: block; font-size: 13px; font-weight: 700; line-height: 1.45; }
.ctr-notification-item-preview { display: block; margin-top: 3px; color: #475569; font-size: 12px; line-height: 1.45; }
.ctr-notification-item-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 7px; color: #94a3b8; font-size: 11px; }
.ctr-notification-unread-dot { flex: 0 0 9px; width: 9px; height: 9px; margin: 5px 1px 0 0; border-radius: 50%; background: #3b82f6; }
.ctr-notification-popup-empty, .ctr-notification-popup-error { padding: 24px 16px; color: #64748b; text-align: center; font-size: 13px; }
.ctr-notification-popup-foot { display: block; padding: 12px; color: #2563eb; text-align: center; font-weight: 700; text-decoration: none; }
.ctr-notification-popup-foot:hover, .ctr-notification-popup-foot:focus { color: #1d4ed8; background: #f8fbff; text-decoration: none; }
.ctr-content { padding: 20px 24px; }
.ctr-alert { padding: 10px 16px; border-radius: var(--radius); margin-bottom: 16px; font-size: 13px; }
.ctr-alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.ctr-alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

@media (max-width: 768px) {
    .ctr-sidebar { transform: translateX(-100%); transition: transform .3s; }
    .ctr-sidebar.open { transform: translateX(0); }
    .ctr-main { margin-left: 0; }
    .ctr-content { padding: 14px 12px; }
}
</style>
@yield('styles')
</head>
<body>

<aside class="ctr-sidebar" id="ctrSidebar">

    <div class="ctr-sidebar-brand">
        <div class="ctr-brand-icon" style="width:42px;height:42px;overflow:hidden;background:transparent;padding:0;">
            <img src="{{ config('site_assets.public_images_logo_kotora_square_dark') }}" alt="{{ $teacherBrandName }}" style="width:100%;height:100%;object-fit:cover;border-radius:9px;">
        </div>
        <div class="ctr-brand-text">
            <h3>Cổng Giảng viên</h3>
            <p>{{ strtoupper($teacherBrandName) }} - {{ $teacherBrandTagline }}</p>
        </div>
    </div>

    @if($todaySession)
    <div class="ctr-today-banner">
        <div class="ctr-today-title"><span class="ctr-today-dot"></span> Đang học trực tiếp</div>
        <div class="ctr-today-class">{{ $todaySession->ten_lop }}</div>
        <div class="ctr-today-time">Tên lớp: {{ $todaySession->ten_lop }}</div>
        <a class="ctr-today-btn" href="{{ route('center.meet', ['sessionId' => $todaySession->id], false) }}" target="_blank" rel="noopener">
            Vào lớp ngay →
        </a>
    </div>
    @endif

    <nav class="ctr-sidebar-nav">

        <div class="ctr-menu-section">
            <h4>Tổng quan</h4>
            <ul>
                <li><a href="/gv/center" class="{{ request()->is('gv/center') ? 'active' : '' }}">
                    <i class="fa fa-dashboard"></i> Dashboard
                </a></li>
                <li><a href="{{ $teacherNotificationMenuUrl }}" class="{{ $teacherNotificationMenuActive ? 'active' : '' }}">
                    <i class="fa fa-bell"></i> {{ $teacherNotificationMenuLabel }}
                </a></li>
            </ul>
        </div>

        <div class="ctr-menu-section">
            <h4>Lịch giảng dạy</h4>
            <ul>
                <li>
                    <a href="{{ route('center.gv.tkb') }}" class="{{ $isTkb ? 'active' : '' }}">
                        <i class="fa fa-calendar"></i> Thời khóa biểu
                    </a>
                    @if($isTkb)
                    <div class="ctr-sub-nav">
                        <a href="{{ route('center.gv.tkb_tuan') }}" class="{{ request()->routeIs('center.gv.tkb_tuan') ? 'active' : '' }}">
                            <i class="fa fa-th-list"></i> Theo tuần
                        </a>
                        <a href="{{ route('center.gv.tkb_thang') }}" class="{{ request()->routeIs('center.gv.tkb_thang') ? 'active' : '' }}">
                            <i class="fa fa-calendar-o"></i> Theo tháng
                        </a>
                        <a href="{{ route('center.gv.tkb') }}" class="{{ request()->routeIs('center.gv.tkb') ? 'active' : '' }}">
                            <i class="fa fa-calendar-o"></i> Tổng thể
                        </a>
                    </div>
                    @endif
                </li>
                <li><a href="/gv/center/bao-nghi" class="{{ request()->is('gv/center/bao-nghi*') ? 'active' : '' }}">
                    <i class="fa fa-envelope"></i> Báo nghỉ / Dạy bù
                </a></li>
                <li><a href="{{ route('center.gv.student_leave') }}" class="{{ request()->routeIs('center.gv.student_leave*') ? 'active' : '' }}">
                    <i class="fa fa-envelope-o"></i> Đơn nghỉ học viên
                </a></li>
                <li><a href="/gv/center/thong-ke-gio" class="{{ request()->is('*/thong-ke-gio*') ? 'active' : '' }}">
                    <i class="fa fa-bar-chart"></i> Thống kê giờ giảng
                </a></li>
                <li><a href="{{ route('center.gv.history') }}" class="{{ request()->is('gv/center/lich-su*') ? 'active' : '' }}">
                    <i class="fa fa-history"></i> Lịch sử giảng dạy
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Lớp học của tôi</h4>
            <ul>
                <li><a href="/gv/center/lop-hoc" class="{{ request()->is('gv/center/lop-hoc*') && !request()->has('loai') ? 'active' : '' }}">
                    <i class="fa fa-users"></i> Tất cả lớp đang dạy
                    @if($gvClassCount > 0)
                        <span class="ctr-badge ctr-badge-green">{{ $gvClassCount }}</span>
                    @endif
                </a></li>
                @if($gvClass11Count > 0)
                <li><a href="/gv/center/lop-hoc?loai=11" class="{{ request()->is('gv/center/lop-hoc*') && request()->get('loai') === '11' ? 'active' : '' }}">
                    <i class="fa fa-user"></i> Lớp 1:1
                    <span class="ctr-badge ctr-badge-green">{{ $gvClass11Count }}</span>
                </a></li>
                @endif
                @if($gvClassGrpCount > 0)
                <li><a href="/gv/center/lop-hoc?loai=group" class="{{ request()->is('gv/center/lop-hoc*') && request()->get('loai') === 'group' ? 'active' : '' }}">
                    <i class="fa fa-users"></i> Lớp đông
                    <span class="ctr-badge ctr-badge-blue">{{ $gvClassGrpCount }}</span>
                </a></li>
                @endif
                <li><a href="/gv/center/diem-danh" class="{{ request()->is('gv/center/diem-danh*') ? 'active' : '' }}">
                    <i class="fa fa-check-square-o"></i> Điểm danh
                </a></li>
                <li><a href="/gv/center/xep-hang" class="{{ request()->is('gv/center/xep-hang*') ? 'active' : '' }}">
                    <i class="fa fa-trophy"></i> Xếp hạng học viên
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Chấm bài &amp; Đánh giá</h4>
            <ul>
                <li><a href="/gv/center/bai-tap" class="{{ request()->is('gv/center/bai-tap*') ? 'active' : '' }}">
                    <i class="fa fa-tasks"></i> Bài tập &amp; Kết quả thi
                    @if($gvBtChamCount > 0)
                        <span class="ctr-badge ctr-badge-orange">{{ $gvBtChamCount }}</span>
                    @endif
                </a></li>
                <li><a href="/gv/center/cham-bai-chapter" class="{{ (request()->is('gv/center/cham-bai-chapter*') || request()->is('gv/center/cham-quiz*')) ? 'active' : '' }}">
                    <i class="fa fa-pencil"></i> Chấm bài Quiz &amp; Tự luận
                </a></li>
                <li><a href="/gv/center/kiem-tra" class="{{ request()->is('gv/center/kiem-tra*') ? 'active' : '' }}">
                    <i class="fa fa-file-text"></i> Quản lý bài thi
                </a></li>
                @php
                    $isNganHangActive = request()->is('gv/center/ngan-hang*');
                    $isNhomTab = $isNganHangActive && ('group' === request('tab'));
                    $isDonTab = $isNganHangActive && ('group' !== request('tab'));
                @endphp
                <li class="ctr-tree-item {{ $isNganHangActive ? 'open' : '' }}">
                    <a href="javascript:void(0)" class="ctr-tree-toggle {{ $isNganHangActive ? 'active' : '' }}" onclick="toggleTeacherTreeMenu(this)">
                        <i class="fa fa-database"></i>
                        <span style="flex: 1;">Ngân hàng câu hỏi</span>
                        <i class="fa fa-chevron-{{ $isNganHangActive ? 'up' : 'down' }} ctr-tree-chevron"></i>
                    </a>
                    <ul class="ctr-tree-sub" style="{{ $isNganHangActive ? 'display: block;' : 'display: none;' }}">
                        <li class="{{ $isDonTab ? 'active' : '' }}">
                            <a href="/gv/center/ngan-hang-cauhoi?tab=single" class="{{ $isDonTab ? 'active' : '' }}">
                                <span class="ctr-tree-dot"></span>
                                <span>Câu hỏi đơn</span>
                            </a>
                        </li>
                        <li class="{{ $isNhomTab ? 'active' : '' }}">
                            <a href="/gv/center/ngan-hang-cauhoi?tab=group" class="{{ $isNhomTab ? 'active' : '' }}">
                                <span class="ctr-tree-dot"></span>
                                <span>Câu hỏi nhóm</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li><a href="{{ route('center.gv.assessment-report') }}" class="{{ request()->is('gv/center/bao-cao-ket-qua*') ? 'active' : '' }}">
                    <i class="fa fa-bar-chart"></i> Báo cáo kết quả học tập
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Tài liệu giảng dạy</h4>
            <ul>
                <li><a href="/gv/center/chuong-trinh" class="{{ request()->is('gv/center/chuong-trinh*') ? 'active' : '' }}">
                    <i class="fa fa-graduation-cap"></i> Chương trình giảng dạy
                </a></li>
                <li><a href="/gv/center/bai-giang" class="{{ request()->is('gv/center/bai-giang*') ? 'active' : '' }}">
                    <i class="fa fa-play-circle"></i> Bài giảng của tôi
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Cá nhân</h4>
            <ul>
                <li><a href="/gv/center/ho-so" class="{{ request()->is('gv/center/ho-so*') ? 'active' : '' }}">
                    <i class="fa fa-user"></i> Hồ sơ cá nhân
                </a></li>
                <li><a href="{{ route('center.gv.quydinh') }}" class="{{ request()->is('gv/center/quy-dinh*') ? 'active' : '' }}">
                    <i class="fa fa-book"></i> Quy định GV
                </a></li>
                <li><a href="/gv/center/ho-tro" class="{{ request()->is('gv/center/ho-tro*') ? 'active' : '' }}">
                    <i class="fa fa-life-ring"></i> Yêu cầu hỗ trợ
                </a></li>
            </ul>
        </div>

    </nav>

    <div class="ctr-sidebar-user">
        <div class="avatar">{{ strtoupper(substr($gvEmail ?? 'G', 0, 1)) }}</div>
        <div class="info">
            <div class="uname">{{ $gvDisplayName }}</div>
            <div class="urole">Giảng viên Trung tâm</div>
        </div>
        <a href="{{ route('center.gv.logout') }}" style="color:#94a3b8;font-size:14px" title="Đăng xuất">
            <i class="fa fa-sign-out"></i>
        </a>
    </div>
</aside>

<div class="ctr-main">
    <header class="ctr-topbar">
        <h4>@yield('page_title','Dashboard')</h4>
        <div class="ctr-topbar-actions">
            <span class="ctr-topbar-date">
                {{ now()->locale('vi')->isoFormat('ddd, DD/MM/YYYY') }}
            </span>
            <a href="{{ route('center.gv.notification') }}" class="ctr-topbar-notification" aria-label="Thông báo" title="Thông báo">
                <i class="fa fa-bell-o" aria-hidden="true"></i>
                <span class="ctr-notification-count" id="ctrNotificationCount" aria-live="polite" hidden></span>
            </a>
            <section class="ctr-notification-popup" id="ctrNotificationPopup" aria-label="Thông báo" hidden>
                <div class="ctr-notification-popup-head">
                    <strong>Thông báo</strong>
                    <button type="button" class="ctr-notification-mark-all" id="ctrNotificationMarkAll">Đánh dấu đã đọc</button>
                </div>
                <div class="ctr-notification-list" id="ctrNotificationList" aria-live="polite">
                    <div class="ctr-notification-popup-empty">Đang tải thông báo...</div>
                </div>
                <a href="{{ route('center.gv.notification') }}" class="ctr-notification-popup-foot">Xem tất cả</a>
            </section>
        </div>
    </header>

    <div class="ctr-content">
        @if(session('flash_message'))
            <div class="ctr-alert ctr-alert-success">{{ session('flash_message') }}</div>
        @endif
        @if(session('flash_error'))
            <div class="ctr-alert ctr-alert-error">{{ session('flash_error') }}</div>
        @endif
        @if($errors->any())
            <div class="ctr-alert ctr-alert-error">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script>
$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});
function toggleTeacherTreeMenu(btn) {
    var $item = $(btn).closest('.ctr-tree-item');
    var $sub = $item.find('.ctr-tree-sub');
    var $chevron = $item.find('.ctr-tree-chevron');
    if ($item.hasClass('open')) {
        $sub.slideUp(180);
        $item.removeClass('open');
        $chevron.removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        $sub.slideDown(180);
        $item.addClass('open');
        $chevron.removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}
(function () {
    const sidebar = document.getElementById('ctrSidebar');
    const storageKey = 'center-gv-sidebar-scroll';

    if (!sidebar) return;

    try {
        const savedPosition = Number(sessionStorage.getItem(storageKey));

        if (Number.isFinite(savedPosition) && savedPosition >= 0) {
            sidebar.scrollTop = savedPosition;
        }
    } catch (error) {
        return;
    }

    sidebar.addEventListener('scroll', function () {
        try {
            sessionStorage.setItem(storageKey, String(sidebar.scrollTop));
        } catch (error) {
        }
    }, { passive: true });
})();
</script>
<script>
(function () {
    const trigger = document.querySelector('.ctr-topbar-notification');
    const popup = document.getElementById('ctrNotificationPopup');
    const list = document.getElementById('ctrNotificationList');
    const markAll = document.getElementById('ctrNotificationMarkAll');
    const countBadge = document.getElementById('ctrNotificationCount');
    if (!trigger || !popup || !list || !markAll || !countBadge) return;

    const previewUrl = @json(route('center.gv.notification.preview'));
    const markAllUrl = @json(route('center.gv.notification.read_all'));
    const readUrl = @json(route('center.gv.notification.read', ['id' => 0]));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let loaded = false;

    function updateUnreadCount(count) {
        const unreadCount = Math.max(0, Number(count) || 0);
        countBadge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
        countBadge.hidden = unreadCount === 0;
        trigger.setAttribute('aria-label', unreadCount ? 'Thông báo, ' + unreadCount + ' chưa đọc' : 'Thông báo');
    }

    function makeMeta(icon, value) {
        const item = document.createElement('span');
        const itemIcon = document.createElement('i');
        itemIcon.className = 'fa ' + icon;
        itemIcon.setAttribute('aria-hidden', 'true');
        item.append(itemIcon, document.createTextNode(' ' + value));
        return item;
    }

    function renderNotifications(notifications) {
        list.replaceChildren();
        if (!notifications.length) {
            const empty = document.createElement('div');
            empty.className = 'ctr-notification-popup-empty';
            empty.textContent = 'Bạn chưa có thông báo nào.';
            list.append(empty);
            return;
        }

        notifications.forEach(function (notification) {
            const link = document.createElement('a');
            link.className = 'ctr-notification-item' + (notification.is_unread ? ' unread' : '');
            link.href = notification.url || @json(route('center.gv.notification'));
            link.dataset.id = notification.id;

            const iconWrap = document.createElement('span');
            iconWrap.className = 'ctr-notification-item-icon';
            const icon = document.createElement('i');
            icon.className = 'fa ' + (notification.category_icon || 'fa-bell');
            icon.setAttribute('aria-hidden', 'true');
            iconWrap.append(icon);

            const body = document.createElement('span');
            body.className = 'ctr-notification-item-body';
            const title = document.createElement('span');
            title.className = 'ctr-notification-item-title';
            title.textContent = notification.title || 'Thông báo';
            body.append(title);

            if (notification.content_preview) {
                const preview = document.createElement('span');
                preview.className = 'ctr-notification-item-preview';
                preview.textContent = notification.content_preview;
                body.append(preview);
            }

            const meta = document.createElement('span');
            meta.className = 'ctr-notification-item-meta';
            if (notification.created_at_human) meta.append(makeMeta('fa-clock-o', notification.created_at_human));
            if (notification.sender_label) meta.append(makeMeta('fa-user', notification.sender_label));
            body.append(meta);
            link.append(iconWrap, body);

            if (notification.is_unread) {
                const dot = document.createElement('span');
                dot.className = 'ctr-notification-unread-dot';
                dot.setAttribute('aria-label', 'Chưa đọc');
                link.append(dot);
            }

            link.addEventListener('click', function (event) {
                if (!link.classList.contains('unread')) return;
                event.preventDefault();
                link.classList.remove('unread');
                updateUnreadCount(Math.max(0, Number(countBadge.textContent.replace('+', '')) - 1));
                fetch(readUrl.replace(/\/0\/doc$/, '/' + encodeURIComponent(link.dataset.id) + '/doc'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                    keepalive: true
                }).finally(function () { window.location.href = link.href; });
            });
            list.append(link);
        });
    }

    function loadNotifications(silent) {
        if (!silent) list.innerHTML = '<div class="ctr-notification-popup-empty">Đang tải thông báo...</div>';
        fetch(previewUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (response) {
                if (!response.ok) throw new Error('Unable to load notifications');
                return response.json();
            })
            .then(function (data) {
                if (!data.ok) throw new Error('Unable to load notifications');
                loaded = true;
                updateUnreadCount(data.unreadCount);
                renderNotifications(data.notifications || []);
            })
            .catch(function () {
                list.innerHTML = '<div class="ctr-notification-popup-error">Không tải được thông báo. Vui lòng thử lại.</div>';
            });
    }

    trigger.setAttribute('aria-controls', 'ctrNotificationPopup');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.addEventListener('click', function (event) {
        event.preventDefault();
        const isOpening = popup.hidden;
        popup.hidden = !isOpening;
        trigger.setAttribute('aria-expanded', String(isOpening));
        if (isOpening && !loaded) loadNotifications();
    });

    markAll.addEventListener('click', function () {
        markAll.disabled = true;
        fetch(markAllUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' }
        }).then(function (response) {
            if (!response.ok) throw new Error('Unable to mark notifications read');
            loaded = false;
            updateUnreadCount(0);
            loadNotifications();
        }).catch(function () {
            list.innerHTML = '<div class="ctr-notification-popup-error">Không thể đánh dấu đã đọc. Vui lòng thử lại.</div>';
        }).finally(function () { markAll.disabled = false; });
    });

    document.addEventListener('click', function (event) {
        if (!popup.hidden && !popup.contains(event.target) && !trigger.contains(event.target)) {
            popup.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !popup.hidden) {
            popup.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus();
        }
    });
    loadNotifications(true);
    window.setInterval(function () { loadNotifications(true); }, 60000);
})();
</script>
@yield('scripts')
@include('trungtam.partials.system_popup')
</body>
</html>
