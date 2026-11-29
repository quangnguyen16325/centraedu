<!DOCTYPE html>
<html lang="vi">
<head>
    @include('partials.sentry_browser')
@php
    $studentBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $studentBrandName = $studentBrand['name'] ?? setting('center.name', 'Centra Edu');
    $studentBrandTagline = $studentBrand['tagline'] ?? setting('center.tagline', 'Nền tảng đào tạo thông minh');
    $isEduraStudent = false;
    $centerFavicon = $studentBrand['favicon'] ?? 'images/centra/favicon-centra-edu.png';
    $faviconUrl = filter_var($centerFavicon, FILTER_VALIDATE_URL) ? $centerFavicon : asset(ltrim($centerFavicon, '/')) . '?v=3';
    $studentPrimaryColor = setting('center.primary_color', '#1E3A8A');
    $studentPrimaryRgb = preg_match('/^#[0-9a-fA-F]{6}$/', $studentPrimaryColor)
        ? implode(', ', array_map('hexdec', str_split(substr($studentPrimaryColor, 1), 2)))
        : '30, 58, 138';
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('title')@yield('title') - @endif {{ $studentBrandName }} - Trung tâm đào tạo - Học viên</title>
<link rel="shortcut icon" id="center-favicon" href="{{ $faviconUrl }}" type="image/png">
<link rel="icon" id="center-favicon-png" href="{{ $faviconUrl }}" type="image/png">
<script>
    (function() {
        const fav = document.getElementById('center-favicon');
        const favPng = document.getElementById('center-favicon-png');

        @if(!filter_var($centerFavicon, FILTER_VALIDATE_URL))
            const fallbackUrl = "{{ asset('public/' . ltrim($centerFavicon, '/')) }}?v=2";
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
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --primary: {{ $studentPrimaryColor }};
    --primary-color: {{ $studentPrimaryColor }};
    --primary-dark: {{ setting('center.primary_dark', '#071026') }};
    --primary-light: {{ setting('center.primary_light', '#1A2E5A') }};
    --primary-rgb: {{ $studentPrimaryRgb }};
    --secondary-color: {{ setting('center.secondary_color', '#55708F') }};
    --accent-color: {{ setting('center.accent_color', '#E60012') }};
    --bg: {{ setting('center.bg_color', '#F2F4F7') }};
    --sidebar-bg: var(--primary-color);
    --sidebar-text: #b7c5d8;
    --sidebar-section-text: #91a7c5;
    --sidebar-active: var(--accent-color);
    --card-bg: #fff;
    --text: {{ setting('center.text_color', '#0D1830') }};
    --text-muted: #64748b;
    --border: #e2e8f0;
    --radius: 12px;
}
@if($isEduraStudent)
:root {
    --primary: #9F102A;
    --primary-color: #9F102A;
    --primary-dark: #6E0B20;
    --primary-light: #C62E4B;
    --primary-rgb: 159, 16, 42;
    --secondary-color: #F44365;
    --accent-color: #E60012;
    --bg: #FFF7F8;
    --sidebar-bg: #550B1A;
    --sidebar-text: #F4C5CE;
    --sidebar-section-text: #DA92A2;
    --sidebar-active: #E60012;
    --text: #0D1B3D;
}
@endif
* { box-sizing: border-box; }
body { font-family: 'Inter', sans-serif; margin: 0; background: var(--bg); color: var(--text); }
.ctr-embed-only { background: #fff; }
.ctr-embed-only .ctr-content { padding: 0; }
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
.ctr-brand-icon.kotora-logo { width: 48px; height: 48px; background: #071026; overflow: hidden; }
.ctr-brand-icon.kotora-logo img { width: 100%; height: 100%; object-fit: cover; }
.ctr-brand-text h3 { margin: 0; font-size: 12.5px; font-weight: 700; color: #f1f5f9; }
.ctr-brand-text p  { margin: 2px 0 0; font-size: 10px; color: var(--sidebar-text); }
.ctr-brand-text .ctr-brand-tagline { display: block; margin-top: 3px; font-size: 9px; line-height: 1.3; color: var(--sidebar-text); }

.ctr-live-banner {
    margin: 10px 10px 0; padding: 9px 11px;
    border-radius: 10px;
    background: linear-gradient(135deg,rgba(239,68,68,.13),rgba(220,38,38,.08));
    border: 1px solid rgba(239,68,68,.3);
    animation: livePulse 2s ease-in-out infinite; flex-shrink: 0;
}
@keyframes livePulse {
    0%,100% { border-color: rgba(239,68,68,.3); box-shadow: none; }
    50%      { border-color: rgba(239,68,68,.65); box-shadow: 0 0 8px rgba(239,68,68,.2); }
}
.ctr-live-title  { display:flex;align-items:center;gap:5px;font-size:9.5px;font-weight:700;color:#f87171;text-transform:uppercase;letter-spacing:.5px; }
.ctr-live-dot    { width:6px;height:6px;border-radius:50%;background:#ef4444;animation:dotBlink 1.2s infinite; }
@keyframes dotBlink { 0%,100%{opacity:1;} 50%{opacity:.25;} }
.ctr-live-class  { font-size:11px;color:#fca5a5;font-weight:600;margin:3px 0 1px; }
.ctr-live-gv     { font-size:10px;color:#64748b; }
.ctr-live-btn    {
    display:inline-block;margin-top:7px;padding:4px 10px;
    background:#ef4444;color:#fff;border-radius:6px;font-size:10.5px;
    font-weight:700;text-decoration:none;transition:background .15s;
}
.ctr-live-btn:hover { background:#dc2626;color:#fff; }

.ctr-sidebar-nav { flex: 1; padding: 8px 0 4px; }
.ctr-menu-section { padding: 0 8px; margin-bottom: 2px; }
.ctr-menu-section h4 {
    font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.1px;
    color: var(--sidebar-section-text); padding: 8px 10px 3px; margin: 0;
}
.ctr-menu-section ul { list-style: none; padding: 0; margin: 0; }
.ctr-menu-section li a {
    display: flex; align-items: center; gap: 9px;
    padding: 7px 10px; border-radius: 8px; color: var(--sidebar-text);
    text-decoration: none; font-size: 12.5px; transition: all .15s;
}
.ctr-menu-section li a:hover  { background: rgba(255,255,255,.09); color: #e2e8f0; text-decoration: none; }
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

.ctr-sub-nav { padding-left: 24px; padding-bottom: 2px; }
.ctr-sub-nav a {
    display: flex !important; align-items: center; gap: 6px;
    font-size: 11.5px !important; padding: 3px 8px !important;
    border-radius: 6px; color: #64748b !important; text-decoration: none;
    transition: color .15s;
}
.ctr-sub-nav a:hover  { color: #94a3b8 !important; }
.ctr-sub-nav a.active { color: #fff !important; }

.ctr-ctx-sidebar { flex: 1; padding: 0 0 8px; overflow-y: auto; }
.ctr-ctx-back {
    display: flex; align-items: center; gap: 8px;
    margin: 8px 10px 4px;
    padding: 9px 10px;
    font-size: 11px; font-weight: 700; color: #cbd5e1;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 8px;
    background: rgba(255,255,255,.05);
    transition: background .15s, color .15s, border-color .15s;
}
.ctr-ctx-back:hover { color: #ffffff; background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.24); text-decoration: none; }
.ctr-ctx-header {
    padding: 13px 14px 10px;
    border-bottom: 1px solid rgba(255,255,255,.05);
}
.ctr-ctx-class-name {
    font-size: 13px; font-weight: 700; color: #ffffff;
    margin-bottom: 4px; line-height: 1.35;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.ctr-ctx-gv {
    font-size: 10.5px; color: #b7c5d8; margin-bottom: 8px;
    display: flex; align-items: center; gap: 5px;
}
.ctr-ctx-chip {
    display: inline-flex; align-items: center; gap: 3px;
    padding: 2px 7px; border-radius: 20px;
    font-size: 9px; font-weight: 700; margin-bottom: 8px;
}
.ctr-ctx-chip-11    { background: rgba(34,197,94,.15);  color: #4ade80;  border: 1px solid rgba(34,197,94,.3); }
.ctr-ctx-chip-group { background: rgba(255,255,255,.1); color: var(--sidebar-text); border: 1px solid rgba(255,255,255,.2); }
.ctr-ctx-progress {
    display: flex; justify-content: space-between; align-items: center;
    font-size: 10px; color: #cbd5e1; margin-bottom: 5px;
}
.ctr-ctx-pbar { background: rgba(255,255,255,.14); height: 5px; border-radius: 4px; overflow: hidden; }
.ctr-ctx-pfill { height: 100%; border-radius: 4px; background: linear-gradient(90deg,var(--primary-light),var(--accent-color)); transition: width .5s; }
.ctr-ctx-section-title {
    font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
    color: var(--sidebar-section-text); padding: 8px 14px 4px;
}
.ctr-ctx-lesson {
    display: flex; align-items: center; gap: 8px;
    padding: 5px 12px; font-size: 11px; color: #64748b;
    transition: color .15s; cursor: default;
}
.ctr-ctx-lesson.done .ctr-ctx-lesson-title { text-decoration: line-through; opacity: .55; }
.ctr-ctx-lesson-bullet {
    width: 16px; height: 16px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 8px; flex-shrink: 0;
}
.ctr-ctx-lesson-bullet.done    { background: #10b981; color: #fff; }
.ctr-ctx-lesson-bullet.pending { background: rgba(255,255,255,.07); color: #475569; border: 1px solid rgba(255,255,255,.1); }
.ctr-ctx-lesson-title {
    font-size: 11px; line-height: 1.3; flex: 1; min-width: 0;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.ctr-ctx-next {
    margin: 8px 10px; padding: 10px 12px;
    border-radius: 10px;
    background: rgba(230,0,18,.14);
    border: 1px solid rgba(230,0,18,.42);
}
.ctr-ctx-next-label { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: #fecaca; margin-bottom: 4px; }
.ctr-ctx-next-date  { font-size: 12px; font-weight: 700; color: #ffffff; margin-bottom: 2px; }
.ctr-ctx-next-time  { font-size: 10.5px; color: #cbd5e1; margin-bottom: 7px; }
.ctr-ctx-join-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 7px;
    background: var(--accent-color);
    color: #fff; font-size: 10.5px; font-weight: 700;
    text-decoration: none; transition: all .15s;
}
.ctr-ctx-join-btn:hover { box-shadow: 0 2px 8px rgba(230,0,18,.4); color: #fff; text-decoration: none; }
.ctr-ctx-more { padding: 3px 12px 6px; font-size: 10px; color: #475569; }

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
.ctr-register-course-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 13px;
    border: none !important;
    border-radius: 8px;
    background: var(--accent-color);
    color: #fff !important;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    outline: none !important;
    box-shadow: none !important;
    -webkit-tap-highlight-color: transparent;
}
.ctr-register-course-btn:hover,
.ctr-register-course-btn:focus,
.ctr-register-course-btn:active,
.ctr-register-course-btn:focus-visible {
    background: var(--primary-color) !important;
    color: #fff !important;
    text-decoration: none !important;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}
.ctr-content { padding: 20px 24px; }
.ctr-alert { padding: 10px 16px; border-radius: var(--radius); margin-bottom: 16px; font-size: 13px; }
.ctr-alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.ctr-alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

.ctr-topbar-actions { display: flex; align-items: center; gap: 12px; position: relative; }
.ctr-topbar-date { font-size: 11px; color: var(--text-muted); }
.ctr-topbar-notification {
    position: relative; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;
    border-radius: 9px; color: var(--text-muted); font-size: 16px; text-decoration: none; transition: background .15s, color .15s;
}
.ctr-topbar-notification:hover, .ctr-topbar-notification:focus, .ctr-topbar-notification[aria-expanded="true"] { background: var(--bg); color: var(--primary); text-decoration: none; }
.ctr-topbar-notification:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }
.ctr-notification-count { position: absolute; top: -3px; right: -4px; min-width: 17px; height: 17px; padding: 0 4px; border-radius: 999px; background: var(--accent-color); color: #fff; font-size: 10px; font-weight: 700; line-height: 17px; text-align: center; }
.ctr-notification-count[hidden] { display: none; }
.ctr-notification-popup {
    position: absolute; top: calc(100% + 10px); right: 0; z-index: 100; width: min(400px, calc(100vw - 24px));
    overflow: hidden; background: #fff; border: 1px solid var(--border); border-radius: 14px;
    box-shadow: 0 16px 40px rgba(15, 23, 42, .18);
}
.ctr-notification-popup[hidden] { display: none; }
.ctr-notification-popup-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-bottom: 1px solid #edf0f4; }
.ctr-notification-popup-head strong { font-size: 15px; color: var(--text); }
.ctr-notification-mark-all { border: 0; padding: 0; background: transparent; color: var(--primary); font-size: 12px; font-weight: 600; cursor: pointer; }
.ctr-notification-mark-all:disabled { opacity: .5; cursor: default; }
.ctr-notification-list { max-height: min(58vh, 480px); overflow-y: auto; }
.ctr-notification-item { display: flex; align-items: flex-start; gap: 12px; padding: 13px 16px; color: var(--text); text-decoration: none; border-bottom: 1px solid #edf0f4; }
.ctr-notification-item:hover, .ctr-notification-item:focus { color: var(--text); background: #f8fafc; text-decoration: none; }
.ctr-notification-item.unread { background: rgba(var(--primary-rgb), .05); }
.ctr-notification-item-icon { display: flex; flex: 0 0 36px; width: 36px; height: 36px; align-items: center; justify-content: center; border-radius: 10px; background: rgba(var(--primary-rgb), .1); color: var(--primary); }
.ctr-notification-item-body { min-width: 0; flex: 1; }
.ctr-notification-item-title { display: block; font-size: 13px; font-weight: 700; line-height: 1.45; }
.ctr-notification-item-preview { display: -webkit-box; margin-top: 3px; overflow: hidden; color: #475569; font-size: 12px; line-height: 1.45; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
.ctr-notification-item-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; color: #94a3b8; font-size: 11px; }
.ctr-notification-unread-dot { flex: 0 0 8px; width: 8px; height: 8px; margin: 6px 1px 0 0; border-radius: 50%; background: var(--accent-color); }
.ctr-notification-popup-empty, .ctr-notification-popup-error { padding: 28px 16px; color: #64748b; text-align: center; font-size: 13px; }
.ctr-notification-popup-foot { display: block; padding: 12px; color: var(--primary); text-align: center; font-size: 13px; font-weight: 700; text-decoration: none; }
.ctr-notification-popup-foot:hover, .ctr-notification-popup-foot:focus { background: #f8fafc; color: var(--primary); text-decoration: none; }

@media (max-width: 768px) {
    .ctr-sidebar { transform: translateX(-100%); transition: transform .3s; }
    .ctr-sidebar.open { transform: translateX(0); }
    .ctr-main { margin-left: 0; }
    .ctr-topbar { padding: 0 12px; gap: 10px; }
    .ctr-topbar h4 { min-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .ctr-topbar-actions { flex-shrink: 0; gap: 8px; }
    .ctr-topbar-date { display: none; }
    .ctr-register-course-btn { white-space: nowrap; }
    .ctr-notification-popup { position: fixed; top: 58px; right: 12px; left: 12px; width: auto; }
}
body.ctr-focus-mode { overflow: hidden; background: var(--bg); }
.ctr-distraction-free { width: 100%; height: 100vh; overflow: hidden; display: flex; flex-direction: column; }
</style>
<link rel="stylesheet" href="{{ asset('css/centra-student-ui.css') }}?v=1">
@yield('styles')
</head>
<body class="{{ request()->boolean('iframe') ? 'ctr-embed-only' : '' }} {{ !empty($__env->yieldContent('distraction_free')) ? 'ctr-focus-mode' : '' }}">

@php
    $hvBase   = config('app.is_center') ? '/hoc-vien' : '/sv/center';
    $hvPrefix = ltrim($hvBase, '/');
    $courseCatalogUrl = config('app.is_center') ? url('/khoa-hoc') : url('/center/khoa-hoc');
    $masv = session('masv');
    $hvBlendedClasses = $hvBlendedClasses ?? collect();
    $hvHasBlended = $hvHasBlended ?? false;
    $badgeBaiTap = $badgeBaiTap ?? 0;
    $badgeOverdue = $badgeOverdue ?? 0;
    $badgeNotif = $badgeNotif ?? 0;
    $badgeSurvey = $badgeSurvey ?? 0;
    $isTkb = request()->is('*/tkb-tuan*') || request()->is('*/tkb-thang*');
    $iframeMode = request()->boolean('iframe');
@endphp

@if($iframeMode)
    <div class="ctr-content">
        @yield('content')
    </div>
@elseif(!empty($__env->yieldContent('distraction_free')))
    <div class="ctr-distraction-free">
        @if(session('flash_message'))
            <div class="ctr-alert ctr-alert-success" style="margin:12px 16px;">{{ session('flash_message') }}</div>
        @endif
        @if(session('flash_error'))
            <div class="ctr-alert ctr-alert-error" style="margin:12px 16px;">{{ session('flash_error') }}</div>
        @endif
        @yield('content')
    </div>
@else
<aside class="ctr-sidebar" id="ctrSidebar">

    <div class="ctr-sidebar-brand">
        <div class="ctr-brand-icon{{ $isEduraStudent ? '' : ' kotora-logo' }}">
            @if($isEduraStudent)
                E
            @else
                <img src="{{ config('site_assets.public_images_logo_kotora_square_dark') }}" alt="{{ $studentBrandName }}">
            @endif
        </div>
        <div class="ctr-brand-text">
            <h3><span>{{ $studentBrandName }}</span> <span class="ctr-brand-role-pill">Học viên</span></h3>
            <span class="ctr-brand-tagline">{{ $studentBrandTagline }}</span>
        </div>
    </div>

    @if($liveSession)
    <div class="ctr-live-banner">
        <div class="ctr-live-title"><span class="ctr-live-dot"></span> Đang học trực tiếp</div>
        <div class="ctr-live-class">{{ $liveSession->ten_lop }}</div>
        <div class="ctr-live-gv">GV: {{ trim($liveSession->ten_gv) ?: '—' }}</div>
        <a class="ctr-live-btn" href="{{ route('center.meet', ['sessionId' => $liveSession->id], false) }}" target="_blank" rel="noopener">Vào lớp ngay →</a>
    </div>
    @endif

    <nav class="ctr-sidebar-nav">

    @if(isset($courseContext))
    <div class="ctr-ctx-sidebar">
        <a href="{{ $hvBase }}/lop-hoc" class="ctr-ctx-back">
            <i class="fa fa-arrow-left"></i> Tất cả lớp học
        </a>

        <div class="ctr-ctx-header">
            @php $cl = $courseContext['lhp']; @endphp
            @if(($cl->so_luong_toi_da ?? 0) == 1)
                <span class="ctr-ctx-chip ctr-ctx-chip-11">👤 1:1</span>
            @else
                <span class="ctr-ctx-chip ctr-ctx-chip-group">👥 Nhóm</span>
            @endif
            <div class="ctr-ctx-class-name">{{ $cl->ten_lop }}</div>
            @php
                $ctxGv = trim(preg_replace('/^Đại học\s*/ui', '', $cl->ten_gv ?? ''));
            @endphp
            @if($ctxGv)
                <div class="ctr-ctx-gv">
                    <i class="fa fa-user-circle"></i> {{ $ctxGv }}
                </div>
            @endif

            <div class="ctr-ctx-progress">
                <span>{{ $courseContext['doneL'] }}/{{ $courseContext['totalL'] }} bài</span>
                <span style="font-weight:700;color:var(--accent-color)">{{ $courseContext['pctL'] }}%</span>
            </div>
            <div class="ctr-ctx-pbar">
                <div class="ctr-ctx-pfill" style="width:{{ $courseContext['pctL'] }}%"></div>
            </div>
        </div>

        @if($courseContext['nextSession'])
        @php $ns = $courseContext['nextSession']; @endphp
        <div class="ctr-ctx-next">
            <div class="ctr-ctx-next-label">
                📅 {{ ($ns->is_live ?? false) ? 'Buổi học đang diễn ra' : 'Buổi học tiếp theo' }}
            </div>
            <div class="ctr-ctx-next-date">
                {{ \Carbon\Carbon::parse($ns->ngay_hoc)->format('d/m/Y') }}
            </div>
            <div class="ctr-ctx-next-time">
                {{ $ns->gio_bat_dau ?? '' }}
                @if($ns->gio_ket_thuc) – {{ $ns->gio_ket_thuc }} @endif
            </div>
            @if($ns->meeting_view['has_meeting_link'] ?? false)
            <a href="{{ $ns->meeting_view['join_url'] }}" target="_blank" rel="noopener" class="ctr-ctx-join-btn">
                🎥 Vào lớp
            </a>
            @endif
        </div>
        @endif

    </div>

    @else

        <div class="ctr-menu-section">
            <h4>Tổng quan</h4>
            <ul>
                <li><a href="{{ $hvBase }}"
                       class="{{ (request()->is($hvPrefix) || request()->is('sv/center')) ? 'active' : '' }}">
                    <i class="fa fa-dashboard"></i> Dashboard
                </a></li>
                <li><a href="{{ $hvBase }}/bao-cao"
                       class="{{ request()->is('*/bao-cao*') ? 'active' : '' }}">
                    <i class="fa fa-pie-chart"></i> Báo cáo tiến độ
                </a></li>
            </ul>
        </div>

        <div class="ctr-menu-section">
            <h4>Học tập</h4>
            <ul>
                <li><a href="{{ $hvBase }}/lop-hoc"
                       class="{{ request()->is($hvPrefix.'/lop-hoc*') || request()->is('sv/center/lop-hoc*') || request()->is($hvPrefix.'/khoa-hoc*') || request()->is('sv/center/khoa-hoc*') ? 'active' : '' }}">
                    <i class="fa fa-graduation-cap"></i> Lớp học của tôi
                </a></li>
                <li><a href="{{ $hvBase }}/ai-tutor"
                       class="{{ request()->is('*/ai-tutor*') ? 'active' : '' }}">
                    <img src="{{ asset('images/centra/ai-tutor-avatar-sm.webp') }}" alt="AI" style="width:18px;height:18px;border-radius:50%;object-fit:cover;flex-shrink:0;border:1px solid rgba(255,255,255,0.45);">
                    Trợ lý AI Học tập
                    <span class="ctr-badge ctr-badge-blue">AI</span>
                </a></li>
            </ul>
        </div>

        @if($hvHasBlended)
        <div class="ctr-menu-section">
            <h4>Lớp có giảng viên</h4>
            <ul>
                <li><a href="{{ $hvBase }}/lop-truc-tuyen"
                       class="{{ request()->is('*/lop-truc-tuyen*') ? 'active' : '' }}">
                    <i class="fa fa-video-camera"></i> Phòng học trực tuyến
                    @if(!empty($liveSession))
                        <span class="ctr-badge ctr-badge-red" style="font-size:10px;padding:2px 6px;">● LIVE</span>
                    @endif
                </a></li>
                <li>
                    <a href="{{ $hvBase }}/tkb-tuan" class="{{ $isTkb ? 'active' : '' }}">
                        <i class="fa fa-calendar"></i> Thời khóa biểu
                    </a>
                    @if($isTkb)
                    <div class="ctr-sub-nav">
                        <a href="{{ $hvBase }}/tkb-tuan"  class="{{ request()->is('*/tkb-tuan*')  ? 'active':'' }}">
                            <i class="fa fa-th-list"></i> Theo tuần
                        </a>
                        <a href="{{ $hvBase }}/tkb-thang" class="{{ request()->is('*/tkb-thang*') ? 'active':'' }}">
                            <i class="fa fa-calendar-o"></i> Theo tháng
                        </a>
                    </div>
                    @endif
                </li>
                <li><a href="{{ $hvBase }}/diem-danh"
                       class="{{ request()->is('*/diem-danh*') ? 'active' : '' }}">
                    <i class="fa fa-check-square-o"></i> Điểm danh
                </a></li>
                <li><a href="{{ $hvBase }}/ho-tro"
                       class="{{ request()->is('*/ho-tro*') ? 'active' : '' }}">
                    <i class="fa fa-life-ring"></i> Hỗ trợ
                </a></li>
            </ul>
        </div>
        @endif

        <div class="ctr-menu-section">
            <h4>Video buổi học</h4>
            <ul>
                <li><a href="{{ $hvBase }}/recordings"
                       class="{{ request()->is('*/recordings*') ? 'active' : '' }}">
                    <i class="fa fa-play-circle"></i> Bản ghi buổi học
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Kiểm tra &amp; Thi</h4>
            <ul>
                <li><a href="{{ $hvBase }}/bai-tap" class="{{ request()->is('*/bai-tap*') ? 'active' : '' }}">
                    <i class="fa fa-tasks"></i> Bài tập
                    @if($badgeOverdue > 0)
                        <span class="ctr-badge ctr-badge-red">⚠ {{ $badgeOverdue }} quá hạn</span>
                    @elseif($badgeBaiTap > 0)
                        <span class="ctr-badge ctr-badge-orange">{{ $badgeBaiTap }} chờ</span>
                    @endif
                </a></li>
                <li><a href="{{ $hvBase }}/quiz" class="{{ request()->is('*/quiz*') ? 'active' : '' }}">
                    <i class="fa fa-question-circle"></i> Quiz
                </a></li>
                <li><a href="{{ $hvBase }}/thi"
                       class="{{ request()->is('*/thi') || request()->is('*/thi/*') ? 'active' : '' }}">
                    <i class="fa fa-pencil-square-o"></i> Tổng hợp bài thi
                </a></li>
                <li><a href="{{ $hvBase }}/khao-sat" class="{{ request()->is('*/khao-sat*') ? 'active' : '' }}">
                    <i class="fa fa-clipboard"></i> Khảo sát
                    @if($badgeSurvey > 0)
                        <span class="ctr-badge ctr-badge-red">{{ $badgeSurvey }}</span>
                    @endif
                </a></li>
                <li><a href="{{ $hvBase }}/bang-xep-hang" class="{{ request()->is('*/bang-xep-hang*') ? 'active' : '' }}">
                    <i class="fa fa-trophy"></i> Bảng xếp hạng
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Thành tích</h4>
            <ul>
                <li><a href="{{ $hvBase }}/chung-chi" class="{{ request()->is('*/chung-chi*') ? 'active' : '' }}">
                    <i class="fa fa-certificate"></i> Chứng chỉ của tôi
                </a></li>
                <li><a href="{{ $hvBase }}/phan-thuong" class="{{ request()->is('*/phan-thuong*') ? 'active' : '' }}">
                    <i class="fa fa-gift"></i> Phần thưởng
                </a></li>
            </ul>
        </div>

        <div class="ctr-divider"></div>

        <div class="ctr-menu-section">
            <h4>Cá nhân</h4>
            <ul>
                <li><a href="{{ $hvBase }}/thong-bao" class="{{ request()->is('*/thong-bao*') ? 'active' : '' }}">
                    <i class="fa fa-bell"></i> Thông báo
                    @if($badgeNotif > 0)
                        <span class="ctr-badge ctr-badge-red" data-unread-badge>{{ $badgeNotif }}</span>
                    @endif
                </a></li>
                <li><a href="{{ $hvBase }}/giao-dich" class="{{ request()->is('*/giao-dich*') ? 'active' : '' }}">
                    <i class="fa fa-credit-card"></i> Giao dịch
                </a></li>
                <li><a href="{{ $hvBase }}/ho-so" class="{{ request()->is('*/ho-so*') ? 'active' : '' }}">
                    <i class="fa fa-user"></i> Hồ sơ cá nhân
                </a></li>
                <li><a href="{{ $hvBase }}/bao-luu" class="{{ request()->is('*/bao-luu*') ? 'active' : '' }}">
                    <i class="fa fa-pause-circle-o"></i> Bảo lưu lớp học
                </a></li>
                <li><a href="{{ $hvBase }}/don-xin-nghi" class="{{ request()->is('*/don-xin-nghi*') ? 'active' : '' }}">
                    <i class="fa fa-envelope-o"></i> Đơn xin nghỉ
                </a></li>
            </ul>
        </div>

    @endif

    </nav>

    <div class="ctr-sidebar-user">
        <div class="avatar">{{ strtoupper(substr(session('ten_sv','H'),0,1)) }}</div>
        <div class="info">
            <div class="uname">{{ session('hodem_sv','') }} {{ session('ten_sv','Học viên') }}</div>
            <div class="urole">{{ session('masv','') }}</div>
        </div>
        <a href="{{ $hvBase }}/dang-xuat" style="color:#94a3b8;font-size:14px" title="Đăng xuất">
            <i class="fa fa-sign-out"></i>
        </a>
    </div>
</aside>

<div class="ctr-main">
    <header class="ctr-topbar">
        <h4>@yield('page_title','Dashboard')</h4>
        <div class="ctr-topbar-actions">
            <a href="{{ $courseCatalogUrl }}" class="ctr-register-course-btn">
                <i class="fa fa-plus-circle"></i> Đăng ký khóa học
            </a>
            <span class="ctr-topbar-date">
                {{ now()->locale('vi')->isoFormat('ddd, DD/MM/YYYY') }}
            </span>
            <a href="{{ $hvBase }}/thong-bao" class="ctr-topbar-notification" aria-label="Thông báo" title="Thông báo">
                <i class="fa fa-bell-o" aria-hidden="true"></i>
                <span class="ctr-notification-count" id="ctrNotificationCount" aria-live="polite" @if($badgeNotif <= 0) hidden @endif>{{ $badgeNotif > 99 ? '99+' : $badgeNotif }}</span>
            </a>
            <section class="ctr-notification-popup" id="ctrNotificationPopup" aria-label="Thông báo" hidden>
                <div class="ctr-notification-popup-head">
                    <strong>Thông báo</strong>
                    <button type="button" class="ctr-notification-mark-all" id="ctrNotificationMarkAll">Đánh dấu đã đọc</button>
                </div>
                <div class="ctr-notification-list" id="ctrNotificationList" aria-live="polite">
                    <div class="ctr-notification-popup-empty">Đang tải thông báo...</div>
                </div>
                <a href="{{ $hvBase }}/thong-bao" class="ctr-notification-popup-foot">Xem tất cả</a>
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
@endif

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script>$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});</script>
<script>
(function () {
    const sidebar = document.getElementById('ctrSidebar');
    const storageKey = 'center-sv-sidebar-scroll';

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

    const notificationPageUrl = @json($hvBase . '/thong-bao');
    const previewUrl = @json(Route::has('center.hv.notification.preview') ? route('center.hv.notification.preview') : null);
    const markAllUrl = @json(Route::has('center.hv.notification.read_all') ? route('center.hv.notification.read_all') : null);
    const readUrl = @json(route('center.hv.notification.read', ['id' => 0]));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const sidebarBadge = document.querySelector('[data-unread-badge]');
    let unreadCount = Number(countBadge.textContent.replace('+', '')) || 0;
    let loaded = false;

    function updateUnreadCount(count) {
        unreadCount = Math.max(0, Number(count) || 0);
        const label = unreadCount > 99 ? '99+' : String(unreadCount);
        countBadge.textContent = label;
        countBadge.hidden = unreadCount === 0;
        if (sidebarBadge) {
            sidebarBadge.textContent = label;
            sidebarBadge.style.display = unreadCount === 0 ? 'none' : '';
        }
        trigger.setAttribute('aria-label', unreadCount ? 'Thông báo, ' + unreadCount + ' chưa đọc' : 'Thông báo');
    }

    function showMessage(className, text) {
        const message = document.createElement('div');
        message.className = className;
        message.textContent = text;
        list.replaceChildren(message);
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
        if (!notifications.length) {
            showMessage('ctr-notification-popup-empty', 'Bạn chưa có thông báo nào.');
            return;
        }

        list.replaceChildren();
        notifications.forEach(function (notification) {
            const link = document.createElement('a');
            link.className = 'ctr-notification-item' + (notification.is_unread ? ' unread' : '');
            link.href = notification.url || notificationPageUrl;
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
                updateUnreadCount(unreadCount - 1);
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
        if (!previewUrl) {
            showMessage('ctr-notification-popup-empty', 'Bạn chưa có thông báo nào.');
            return;
        }

        if (!silent) showMessage('ctr-notification-popup-empty', 'Đang tải thông báo...');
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
                showMessage('ctr-notification-popup-error', 'Không tải được thông báo. Vui lòng thử lại.');
            });
    }

    function closePopup() {
        popup.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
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
        if (!markAllUrl) return;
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
            showMessage('ctr-notification-popup-error', 'Không thể đánh dấu đã đọc. Vui lòng thử lại.');
        }).finally(function () { markAll.disabled = false; });
    });

    document.addEventListener('click', function (event) {
        if (!popup.hidden && !popup.contains(event.target) && !trigger.contains(event.target)) closePopup();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !popup.hidden) {
            closePopup();
            trigger.focus();
        }
    });
    if (previewUrl) window.setInterval(function () { loadNotifications(true); }, 60000);
})();
</script>
@yield('scripts')
@include('trungtam.partials.system_popup')
</body>
</html>
