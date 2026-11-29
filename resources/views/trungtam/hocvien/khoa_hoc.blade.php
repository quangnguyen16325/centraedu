@extends("trungtam.center_sv_master")
@section("page_title", "Khóa học & Lớp học của tôi")

@section("styles")
<link rel="stylesheet" href="/css/center-searchable-select.css">
<link rel="stylesheet" href="/css/center-form-select.css">
<link rel="stylesheet" href="/css/student-classes.css">
@endsection

@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root {
    --kh-primary: #4f46e5;
    --kh-primary-hover: #4338ca;
    --kh-primary-light: #eff6ff;
    --kh-success: #10b981;
    --kh-success-light: #ecfdf5;
    --kh-warning: #f59e0b;
    --kh-warning-light: #fffbeb;
    --kh-slate-50: #f8fafc;
    --kh-slate-100: #f1f5f9;
    --kh-slate-200: #e2e8f0;
    --kh-slate-700: #475569;
    --kh-slate-800: #1e293b;
    --kh-slate-900: #0f172a;
    --kh-radius-lg: 16px;
    --kh-radius-md: 12px;
    --kh-radius-sm: 8px;
    --kh-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    --kh-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
}

.mykh-container {
    font-family: 'Inter', system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* ── Page Header ── */
.mykh-header {
    background: linear-gradient(135deg, #1e1b4b 0%, #111827 100%);
    border-radius: var(--kh-radius-lg);
    padding: 32px;
    color: #ffffff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--kh-shadow-md);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.mykh-header::after {
    content: '';
    position: absolute;
    right: -40px; 
    top: -40px;
    width: 200px; 
    height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0) 70%);
    pointer-events: none;
}

.mykh-header h2 { 
    margin: 0 0 6px; 
    font-size: 24px; 
    font-weight: 800; 
    letter-spacing: -0.5px;
}

.mykh-header p { 
    margin: 0; 
    opacity: 0.75; 
    font-size: 13px; 
    font-weight: 500;
}

/* ── Course Grid ── */
.mykh-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

/* ── Course Card ── */
.mykh-card {
    background: #ffffff;
    border-radius: var(--kh-radius-lg);
    border: 1px solid var(--kh-slate-200);
    overflow: hidden;
    text-decoration: none !important;
    color: inherit;
    display: flex;
    flex-direction: column;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--kh-shadow);
    cursor: pointer;
}

.mykh-card:hover {
    border-color: rgba(99, 102, 241, 0.4);
    box-shadow: 0 12px 30px rgba(99, 102, 241, 0.12);
    transform: translateY(-4px);
}

.mykh-card-thumb {
    height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.emoji-wrapper {
    font-size: 48px;
    width: 68px;
    height: 68px;
    background: rgba(255, 255, 255, 0.16);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
}

.mykh-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.mykh-card-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--kh-slate-800);
    margin-bottom: 8px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 42px;
}

.mykh-card-desc {
    font-size: 12px;
    color: var(--kh-slate-700);
    line-height: 1.5;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 14px;
}

.mykh-card-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 14px;
}

.mykh-tag {
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
    background: var(--kh-slate-100);
    color: var(--kh-slate-700);
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border: 1px solid var(--kh-slate-200);
}

.mykh-tag-link {
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
.mykh-tag-link:hover {
    background: var(--kh-primary);
    color: #fff;
    border-color: var(--kh-primary);
}

.mykh-progress-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
    font-size: 11px;
    color: var(--kh-slate-700);
    font-weight: 600;
}

.mykh-pbar {
    background: var(--kh-slate-100);
    height: 6px;
    border-radius: 99px;
    overflow: hidden;
    margin-bottom: 14px;
    border: 1px solid var(--kh-slate-200);
}

.mykh-pfill {
    height: 100%;
    border-radius: 99px;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.mykh-card-footer {
    border-top: 1px solid var(--kh-slate-200);
    padding: 12px 20px;
    background: var(--kh-slate-50);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    color: var(--kh-slate-700);
    font-weight: 500;
}

.mykh-card-footer i {
    color: #94a3b8;
}

.mykh-enter-btn {
    padding: 6px 14px;
    border-radius: var(--kh-radius-sm);
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #ffffff !important;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.2);
}

.mykh-card:hover .mykh-enter-btn {
    transform: translateX(2px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

/* ── Orphan classes (lớp học độc lập) ── */
.mykh-orphan-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--kh-slate-800);
    margin: 32px 0 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.mykh-orphan-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 20px;
}

.mykh-orphan-item {
    display: flex;
    flex-direction: column;
    padding: 20px;
    background: #ffffff;
    border: 1px solid var(--kh-slate-200);
    border-radius: var(--kh-radius-lg);
    text-decoration: none !important;
    color: inherit;
    transition: all 0.22s;
    box-shadow: var(--kh-shadow);
    position: relative;
    overflow: hidden;
}

.mykh-orphan-item:hover {
    border-color: rgba(99, 102, 241, 0.35);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.08);
}

.mykh-orphan-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.mykh-orphan-dot {
    width: 8px; 
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.mykh-orphan-name {
    font-size: 14px;
    font-weight: 800;
    color: var(--kh-slate-800);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex: 1;
}

.mykh-orphan-meta {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    color: var(--kh-slate-700);
    margin-bottom: 14px;
}

.mykh-orphan-meta span {
    display: flex;
    align-items: center;
    gap: 8px;
}

.mykh-orphan-meta i {
    color: #94a3b8;
    width: 14px;
    text-align: center;
}

.mykh-orphan-footer {
    border-top: 1px solid var(--kh-slate-100);
    padding-top: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* ── Empty State ── */
.mykh-empty {
    background: #ffffff;
    border-radius: var(--kh-radius-lg);
    border: 2px dashed var(--kh-slate-200);
    padding: 64px 40px;
    text-align: center;
    color: #94a3b8;
    box-shadow: var(--kh-shadow);
}

.mykh-empty i { 
    font-size: 56px; 
    display: block; 
    margin-bottom: 18px; 
    color: #cbd5e1; 
}

.mykh-empty h4 { 
    color: var(--kh-slate-800); 
    font-weight: 800; 
    margin-bottom: 8px; 
}

/* ── Course Type Chips ── */
.ct-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.3px;
    margin-bottom: 8px;
    margin-right: 4px;
}
.ct-vod   { background: rgba(139,92,246,0.12); color: #8b5cf6; border: 1px solid rgba(139,92,246,0.25); }
.ct-11    { background: rgba(16,185,129,0.12); color: #10b981; border: 1px solid rgba(16,185,129,0.25); }
.ct-group { background: rgba(59,130,246,0.12); color: #3b82f6; border: 1px solid rgba(59,130,246,0.25); }
.ct-pending-assignment {
    background: #fffbeb !important;
    color: #b45309 !important;
    border: 1px solid #fde68a !important;
}
.ct-unassigned {
    background: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #cbd5e1 !important;
}
.mykh-course-status {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 1;
    padding: 4px 10px;
    border-radius: 20px;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
.mykh-course-status.is-pending { background: #d97706; }
.mykh-course-status.is-unassigned { background: #64748b; }
.mykh-course-status.is-ended { background: #475569; }
.mykh-no-progress {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    padding: 10px 12px;
    border: 1px solid var(--kh-slate-200);
    border-radius: var(--kh-radius-sm);
    background: var(--kh-slate-50);
    color: var(--kh-slate-700);
    font-size: 11px;
    line-height: 1.5;
}
.mykh-pending-btn {
    background: #d97706 !important;
    color: #ffffff !important;
    box-shadow: 0 6px 14px rgba(217, 119, 6, 0.22) !important;
}
.mykh-card-class-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    color: #4338ca;
    background: #e0e7ff;
    padding: 3px 9px;
    border-radius: 6px;
    margin-bottom: 8px;
    max-width: 100%;
}
.mykh-card-class-badge.is-multi {
    color: #0284c7;
    background: #e0f2fe;
}
.mykh-btn-action-view {
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
}

/* ── Navigation Tabs (Khóa học của tôi vs Lớp học của tôi) ── */
.student-view-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--kh-slate-200);
    padding-bottom: 14px;
    flex-wrap: wrap;
}

.student-view-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border-radius: var(--kh-radius-sm);
    background: #ffffff;
    color: var(--kh-slate-700);
    font-weight: 600;
    font-size: 13.5px;
    text-decoration: none !important;
    border: 1px solid var(--kh-slate-200);
    transition: all 0.2s ease;
    box-shadow: var(--kh-shadow);
}

.student-view-tab:hover {
    background: var(--kh-slate-50);
    color: var(--kh-slate-900);
    border-color: #cbd5e1;
    text-decoration: none !important;
}

.student-view-tab.active {
    background: var(--kh-primary);
    color: #ffffff !important;
    border-color: var(--kh-primary);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

.student-tab-badge {
    padding: 2px 7px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
    background: rgba(0, 0, 0, 0.08);
    color: inherit;
}

.student-view-tab.active .student-tab-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}
</style>

<div class="mykh-container">
    {{-- ═══ HEADER ═══ --}}
    <div class="mykh-header">
        <div style="position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
            <div>
                <h2>📚 Khóa học &amp; Lớp học của tôi</h2>
                <p>
                    Bạn có {{ $courses->count() }} khóa học đã đăng ký
                    @if(isset($classes)) và {{ $classes->count() }} lớp học đang tham gia @endif
                </p>
            </div>
            <a href="{{ config('app.is_center') ? '/' : '/center' }}"
               style="padding:10px 20px;border-radius:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;backdrop-filter:blur(8px);transition:all 0.2s"
               onmouseover="this.style.background='rgba(255,255,255,0.15)';"
               onmouseout="this.style.background='rgba(255,255,255,0.08)';">
                <i class="fa fa-plus-circle"></i> Xem tất cả khóa học
            </a>
        </div>
    </div>

    {{-- ═══ NAVIGATION TABS ═══ --}}
    <div class="student-view-tabs">
        <button type="button" class="student-view-tab {{ ($activeTab ?? 'khoa-hoc') === 'lop-hoc' ? '' : 'active' }}" id="tab-btn-courses" onclick="switchStudentTab('khoa-hoc')">
            <i class="fa fa-book"></i> Khóa học
            @if(isset($courses) && $courses->count() > 0)
                <span class="student-tab-badge">{{ $courses->count() }}</span>
            @endif
        </button>
        <button type="button" class="student-view-tab {{ ($activeTab ?? 'khoa-hoc') === 'lop-hoc' ? 'active' : '' }}" id="tab-btn-classes" onclick="switchStudentTab('lop-hoc')">
            <i class="fa fa-graduation-cap"></i> Lớp học
            @if(isset($classes) && $classes->count() > 0)
                <span class="student-tab-badge">{{ $classes->count() }}</span>
            @endif
        </button>
    </div>

    {{-- ═══ TAB 1: KHÓA HỌC ═══ --}}
    <div id="tab-content-courses" style="{{ ($activeTab ?? 'khoa-hoc') === 'lop-hoc' ? 'display:none;' : '' }}">

    @if($courses->isEmpty() && $orphanClasses->isEmpty())
        {{-- ── Empty state ── --}}
        <div class="mykh-empty">
            <i class="fa fa-graduation-cap"></i>
            <h4>Bạn chưa đăng ký khóa học nào</h4>
            <p style="font-size:13px;margin-bottom:20px;color:#64748b">Đăng ký khóa học để bắt đầu hành trình học tập trực tuyến</p>
            <a href="{{ config('app.is_center') ? '/' : '/center' }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:10px 24px;background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;border-radius:10px;font-weight:700;font-size:13px;text-decoration:none;box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                <i class="fa fa-search"></i> Khám phá khóa học ngay
            </a>
        </div>
    @else

        @php
        $gradients = [
            ['from'=>'#4f46e5','to'=>'#818cf8','emoji'=>'📘'],
            ['from'=>'#10b981','to'=>'#34d399','emoji'=>'🎓'],
            ['from'=>'#f59e0b','to'=>'#fbbf24','emoji'=>'📗'],
            ['from'=>'#ec4899','to'=>'#f472b6','emoji'=>'📙'],
            ['from'=>'#06b6d4','to'=>'#22d3ee','emoji'=>'📕'],
            ['from'=>'#8b5cf6','to'=>'#a78bfa','emoji'=>'📓'],
        ];
        @endphp

        {{-- ── Course grid ── --}}
        @if($courses->isNotEmpty())
            <div class="mykh-grid">
                @foreach($courses as $i => $kh)
                @php
                    $g = $gradients[$i % count($gradients)];
                    $emoji = $kh->thumbnail ? '' : $g['emoji'];

                    $enrolledClasses = $kh->enrolled_classes ?? collect();
                    $enrolledCount = $enrolledClasses->count();
                    $hasEnrolledClass = $enrolledCount > 0;
                    $isCourseEnded = in_array($kh->trang_thai ?? '', ['da_ket_thuc', 'completed'], true);

                    $singleClass = $enrolledCount === 1 ? $enrolledClasses->first() : null;

                    if ($enrolledCount === 1) {
                        $isSingleEnded = $isCourseEnded || in_array($singleClass->trang_thai ?? '', ['da_ket_thuc', 'completed', 'da_huy'], true);
                        $cardUrl = $isSingleEnded ? ($hvBase . '/lop-hoc/' . $singleClass->id) : ($hvBase . '/lop-hoc/' . $singleClass->id . '/hoc');
                        $btnLabel = $isSingleEnded ? 'Xem lớp học' : 'Đang diễn ra';
                        $btnIcon = $isSingleEnded ? 'fa-info-circle' : 'fa-play-circle';
                    } elseif ($enrolledCount > 1) {
                        $cardUrl = 'javascript:void(0);';
                        $btnLabel = 'Xem các lớp học (' . $enrolledCount . ')';
                        $btnIcon = 'fa-arrow-right';
                    } else {
                        $cardUrl = 'javascript:void(0);';
                        $btnLabel = !empty($kh->has_pending_assignment) ? 'Chờ xếp lịch' : ($isCourseEnded ? 'Đã kết thúc' : 'Chưa xếp lớp');
                        $btnIcon = !empty($kh->has_pending_assignment) ? 'fa-clock-o' : 'fa-info-circle';
                    }

                    $statusLabel = $isCourseEnded
                        ? 'Đã kết thúc'
                        : (!$hasEnrolledClass
                            ? (!empty($kh->has_pending_assignment) ? 'Chờ xếp lớp' : 'Chưa xếp lớp')
                            : match($kh->trang_thai ?? '') {
                                'dang_dien_ra','active' => 'Đang học',
                                'sap_mo' => 'Sắp mở',
                                default => 'Hoạt động'
                            });
                    $statusClass = $isCourseEnded
                        ? 'is-ended'
                        : (!$hasEnrolledClass
                            ? (!empty($kh->has_pending_assignment) ? 'is-pending' : 'is-unassigned')
                            : '');
                    $statusColor = match($kh->trang_thai ?? '') {
                        'sap_mo' => 'var(--kh-warning)',
                        default => 'var(--kh-primary)'
                    };
                @endphp

                @if($enrolledCount === 1)
                <a href="{{ $cardUrl }}" class="mykh-card">
                @elseif($enrolledCount > 1)
                <div class="mykh-card" onclick="viewCourseClasses({{ json_encode($kh->ten) }})">
                @else
                <div class="mykh-card" style="cursor:default">
                @endif
                    {{-- Thumbnail / Color gradient block --}}
                    <div class="mykh-card-thumb" style="background:linear-gradient(135deg,{{ $g['from'] }},{{ $g['to'] }})">
                        @if($kh->thumbnail)
                            <img src="{{ $kh->thumbnail }}" alt="{{ $kh->ten }}"
                                 style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                        @else
                            <div class="emoji-wrapper">{{ $g['emoji'] }}</div>
                        @endif

                        {{-- Status badge --}}
                        <span class="mykh-course-status {{ $statusClass }}" @if('' === $statusClass) style="background:{{ $statusColor }}" @endif>
                            {{ $statusLabel }}
                        </span>
                    </div>

                    {{-- Body --}}
                    <div class="mykh-card-body">
                        <div class="mykh-card-title">{{ $kh->ten }}</div>

                        {{-- Enrolled class quick badge --}}
                        @if($enrolledCount === 1)
                            <div class="mykh-card-class-badge" title="Lớp học đã ghi danh">
                                <i class="fa fa-graduation-cap"></i> {{ $singleClass->ten_lop }}
                            </div>
                        @elseif($enrolledCount > 1)
                            <div class="mykh-card-class-badge is-multi" title="Số lớp học trong khóa">
                                <i class="fa fa-th-list"></i> Đang học {{ $enrolledCount }} lớp
                            </div>
                        @endif

                        {{-- Blended / VOD Chips --}}
                        @php
                            $blendedClasses = $enrolledClasses->filter(fn($c) => ($c->total_sessions ?? 0) > 0);
                            $vodClasses     = $enrolledClasses->filter(fn($c) => ($c->total_sessions ?? 0) == 0);
                            $has11  = $blendedClasses->where('so_luong_toi_da', 1)->count();
                            $hasGrp = $blendedClasses->where('so_luong_toi_da', '>', 1)->count();
                        @endphp
                        <div>
                            @if(!empty($kh->has_pending_assignment))
                                <span class="ct-chip ct-pending-assignment"><i class="fa fa-clock-o"></i> Chờ xếp lịch/lớp</span>
                            @endif
                            @if(!$hasEnrolledClass && empty($kh->has_pending_assignment) && !$isCourseEnded)
                                <span class="ct-chip ct-unassigned"><i class="fa fa-info-circle"></i> Chưa được xếp lớp</span>
                            @endif
                            @if($vodClasses->isNotEmpty())
                                <span class="ct-chip ct-vod"><i class="fa fa-video-camera"></i> Tự học</span>
                            @endif
                            @if($has11)
                                <span class="ct-chip ct-11"><i class="fa fa-user"></i> 1:1</span>
                            @endif
                            @if($hasGrp)
                                <span class="ct-chip ct-group"><i class="fa fa-users"></i> Nhóm</span>
                            @endif
                        </div>

                        @if($kh->mo_ta)
                            <div class="mykh-card-desc">{{ $kh->mo_ta }}</div>
                        @endif

                        {{-- Programs --}}
                        @if(!empty($kh->programs) && $kh->programs->isNotEmpty())
                            <div class="mykh-card-tags">
                                @foreach($kh->programs->take(2) as $prog)
                                    <span class="mykh-tag mykh-tag-link" title="Xem chi tiết chương trình" onclick="event.preventDefault(); event.stopPropagation(); window.location.href='{{ url('/center/chuong-trinh/' . $prog->id) }}';"><i class="fa fa-sitemap"></i> {{ \Illuminate\Support\Str::limit($prog->ten, 20) }}</span>
                                @endforeach
                                @if($kh->programs->count() > 2)
                                    <span class="mykh-tag" style="background:#f1f5f9;color:#64748b">+{{ $kh->programs->count() - 2 }}</span>
                                @endif
                            </div>
                        @endif

                        {{-- Progress bar --}}
                        @if($hasEnrolledClass)
                            <div class="mykh-progress-row">
                                <span><i class="fa fa-tasks"></i> Tiến độ học</span>
                                <span style="color:{{ $g['from'] }}">{{ $kh->done_lessons }}/{{ $kh->total_lessons }} bài ({{ $kh->progress }}%)</span>
                            </div>
                            <div class="mykh-pbar">
                                <div class="mykh-pfill" style="width:{{ $kh->progress }}%;background:linear-gradient(90deg,{{ $g['from'] }},{{ $g['to'] }})"></div>
                            </div>
                        @else
                            <div class="mykh-no-progress">
                                <i class="fa fa-info-circle"></i>
                                <span>Tiến độ học sẽ hiển thị sau khi bạn được xếp vào lớp.</span>
                            </div>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="mykh-card-footer">
                        <span>
                            @if($hasEnrolledClass)
                                <i class="fa fa-book"></i> {{ $kh->total_lessons }} bài
                                &nbsp;·&nbsp;
                                <i class="fa fa-video-camera"></i> {{ $kh->total_sessions ?? 0 }} buổi
                            @else
                                <i class="fa fa-users"></i> Chưa có lớp tham gia
                            @endif
                        </span>

                        @if($enrolledCount === 1)
                            <span class="mykh-enter-btn" @if(!empty($isSingleEnded)) style="background:#64748b" @endif>
                                <i class="fa {{ $btnIcon }}"></i> {{ $btnLabel }} <i class="fa fa-chevron-right" style="font-size:9px"></i>
                            </span>
                        @elseif($enrolledCount > 1)
                            <button type="button" class="mykh-enter-btn mykh-btn-action-view" onclick="event.stopPropagation(); viewCourseClasses({{ json_encode($kh->ten) }});">
                                <i class="fa {{ $btnIcon }}"></i> {{ $btnLabel }} <i class="fa fa-chevron-right" style="font-size:9px"></i>
                            </button>
                        @elseif(!empty($kh->has_pending_assignment))
                            <span class="mykh-enter-btn mykh-pending-btn"><i class="fa fa-clock-o"></i> Chờ xếp lịch</span>
                        @else
                            <span class="mykh-enter-btn" style="background:#94a3b8;"><i class="fa fa-info-circle"></i> Chưa xếp lớp</span>
                        @endif
                    </div>

                @if($enrolledCount === 1)
                </a>
                @else
                </div>
                @endif
                @endforeach
            </div>
        @endif

        {{-- ── Lớp học độc lập (Orphan classes) ── --}}
        @if($orphanClasses->isNotEmpty())
            <div class="mykh-orphan-title">
                <i class="fa fa-cube" style="color:var(--kh-primary)"></i>
                Lớp học độc lập ({{ $orphanClasses->count() }})
                <span style="font-size:12px;font-weight:500;color:#94a3b8;margin-left:6px">(Không thuộc khóa học lớn)</span>
            </div>

            <div class="mykh-orphan-list">
                @foreach($orphanClasses as $oc)
                @php 
                    $dotColor = $gradients[$loop->index % count($gradients)]['from']; 
                    $isOcEnded = in_array($oc->trang_thai ?? '', ['da_ket_thuc', 'completed', 'da_huy'], true);
                    $ocUrl = $isOcEnded ? ($hvBase . '/lop-hoc/' . $oc->id) : ($hvBase . '/lop-hoc/' . $oc->id . '/hoc');
                @endphp
                <a href="{{ $ocUrl }}" class="mykh-orphan-item">
                    <div class="mykh-orphan-header">
                        <div class="mykh-orphan-dot" style="background:{{ $dotColor }}"></div>
                        <div class="mykh-orphan-name">{{ $oc->ten_lop }}</div>
                        @if(($oc->so_luong_toi_da ?? 0) == 1)
                            <span class="ct-chip ct-11" style="margin:0">👤 1:1</span>
                        @else
                            <span class="ct-chip ct-group" style="margin:0">👥 Nhóm</span>
                        @endif
                    </div>

                    <div class="mykh-orphan-meta">
                        @if($oc->tenhocphan ?? null)
                            <span><i class="fa fa-book"></i> Học phần: {{ $oc->tenhocphan }}</span>
                        @endif
                        @if($oc->ten_chuong_trinh ?? null)
                            <span><i class="fa fa-sitemap"></i> Chương trình: {{ $oc->ten_chuong_trinh }}</span>
                        @endif
                        @if(($oc->ten_gv ?? '') && trim($oc->ten_gv))
                            @php
                                $tenGV = trim(preg_replace('/^Đại học\s*/ui', '', $oc->ten_gv));
                            @endphp
                            <span><i class="fa fa-user-circle"></i> Giảng viên: {{ $tenGV }}</span>
                        @endif
                    </div>

                    <div class="mykh-orphan-footer">
                        <span style="font-size:11px;color:#94a3b8"><i class="fa fa-file-text-o"></i> {{ $oc->lesson_count ?? 0 }} bài học</span>
                        <span style="font-size:12px;color:var(--kh-primary);font-weight:700">
                            {{ $isOcEnded ? 'Chi tiết' : 'Vào học' }} <i class="fa fa-chevron-right" style="font-size:9px"></i>
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        @endif

    @endif
    </div>{{-- end #tab-content-courses --}}

    {{-- ═══ TAB 2: LỚP HỌC ═══ --}}
    <div id="tab-content-classes" style="{{ ($activeTab ?? 'khoa-hoc') === 'lop-hoc' ? '' : 'display:none;' }}">
        @if(isset($classes))
            @include('trungtam.hocvien.partials.my_classes_tab')
        @endif
    </div>
</div>
@endsection

@section("scripts")
<script src="/js/center-searchable-select.js"></script>
<script src="/js/center-form-select.js"></script>

<script>
function switchStudentTab(tab) {
    const isLopHoc = tab === 'lop-hoc';
    const btnCourses = document.getElementById('tab-btn-courses');
    const btnClasses = document.getElementById('tab-btn-classes');
    const contentCourses = document.getElementById('tab-content-courses');
    const contentClasses = document.getElementById('tab-content-classes');

    if (btnCourses) btnCourses.classList.toggle('active', !isLopHoc);
    if (btnClasses) btnClasses.classList.toggle('active', isLopHoc);
    if (contentCourses) contentCourses.style.display = isLopHoc ? 'none' : 'block';
    if (contentClasses) {
        contentClasses.style.display = isLopHoc ? 'block' : 'none';
        if (isLopHoc && typeof applyFilters === 'function') {
            applyFilters();
        }
    }

    try {
        const url = new URL(window.location.href);
        if (isLopHoc) {
            url.searchParams.set('tab', 'lop-hoc');
        } else {
            url.searchParams.delete('tab');
            url.searchParams.delete('course');
        }
        window.history.replaceState({}, '', url.toString());
    } catch (e) {}
}

function viewCourseClasses(courseName) {
    switchStudentTab('lop-hoc');

    const select = document.querySelector('select[name="course"]');
    if (select) {
        select.value = courseName || '';
        if (select.closest('[data-center-searchable-select]')) {
            window.CenterSearchableSelect?.sync(select);
        } else if (select.closest('[data-center-form-select]')) {
            window.CenterFormSelect?.sync(select);
        }
    }

    currentPage = 1;
    applyFilters();

    try {
        const url = new URL(window.location.href);
        url.searchParams.set('tab', 'lop-hoc');
        if (courseName) {
            url.searchParams.set('course', courseName);
        } else {
            url.searchParams.delete('course');
        }
        window.history.replaceState({}, '', url.toString());
    } catch (e) {}

    const filterCard = document.querySelector('.lh-filter-card');
    if (filterCard) {
        filterCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

let currentViewMode = 'list';
let currentPage = 1;
const pageSize = 8;

function switchViewMode(mode) {
    currentViewMode = mode;
    const container = document.getElementById('lhClassContainer');
    const listBtn = document.getElementById('lhViewListBtn');
    const gridBtn = document.getElementById('lhViewGridBtn');

    if (!container) return;

    if (mode === 'grid') {
        container.classList.add('lh-grid-mode');
        if (listBtn) listBtn.classList.remove('active');
        if (gridBtn) gridBtn.classList.add('active');
        document.querySelectorAll('.lh-grid-only-progress').forEach(el => el.style.display = 'block');
    } else {
        container.classList.remove('lh-grid-mode');
        if (gridBtn) gridBtn.classList.remove('active');
        if (listBtn) listBtn.classList.add('active');
        document.querySelectorAll('.lh-grid-only-progress').forEach(el => el.style.display = 'none');
    }
}

function resetFilters() {
    const searchInput = document.getElementById('lhSearchClassName');
    if (searchInput) searchInput.value = '';

    document.querySelectorAll('#lh-filter-form select').forEach(select => {
        select.value = '';

        if (select.closest('[data-center-searchable-select]')) {
            window.CenterSearchableSelect?.sync(select);
        } else if (select.closest('[data-center-form-select]')) {
            window.CenterFormSelect?.sync(select);
        }
    });

    try {
        const url = new URL(window.location.href);
        url.searchParams.delete('course');
        window.history.replaceState({}, '', url.toString());
    } catch (e) {}

    currentPage = 1;
    applyFilters();
}

function applyFilters() {
    const qClassName = (document.getElementById('lhSearchClassName')?.value || '').toLowerCase().trim();
    const subVal     = (document.querySelector('select[name="subject"]')?.value || '').toLowerCase().trim();
    const progVal    = (document.querySelector('select[name="program"]')?.value || '').toLowerCase().trim();
    const courseVal  = (document.querySelector('select[name="course"]')?.value || '').toLowerCase().trim();
    const teacherVal = (document.querySelector('select[name="teacher"]')?.value || '').toLowerCase().trim();
    const statusVal  = document.querySelector('select[name="status"]')?.value || '';

    const cards = Array.from(document.querySelectorAll('.lh-class-card'));
    let matchedCards = [];

    cards.forEach(card => {
        const classNameData = card.getAttribute('data-classname') || '';
        const subjectData   = card.getAttribute('data-subject') || '';
        const programData   = card.getAttribute('data-program') || '';
        const courseData    = card.getAttribute('data-course') || '';
        const teacherData   = card.getAttribute('data-teacher') || '';
        const statusData    = card.getAttribute('data-status') || '';

        let match = true;

        if (qClassName && !classNameData.includes(qClassName)) match = false;
        if (subVal && !subjectData.includes(subVal)) match = false;
        if (progVal && !programData.includes(progVal)) match = false;
        if (courseVal && !courseData.includes(courseVal)) match = false;
        if (teacherVal && !teacherData.includes(teacherVal)) match = false;
        if (statusVal && statusData !== statusVal) match = false;

        if (match) {
            matchedCards.push(card);
        } else {
            card.style.display = 'none';
        }
    });

    const totalMatched = matchedCards.length;
    const badge = document.getElementById('lhCountBadge');
    if (badge) badge.textContent = totalMatched;

    const emptyState = document.getElementById('lhEmptyFilter');
    if (emptyState) {
        emptyState.style.display = totalMatched === 0 ? 'block' : 'none';
    }

    const totalPages = Math.ceil(totalMatched / pageSize) || 1;
    if (currentPage > totalPages) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx   = startIdx + pageSize;

    matchedCards.forEach((card, idx) => {
        if (idx >= startIdx && idx < endIdx) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    const wrap = document.getElementById('lhPaginationWrap');
    if (!wrap) return;

    if (totalPages <= 1) {
        wrap.innerHTML = '';
        return;
    }

    let html = '';
    html += `<button type="button" class="lh-page-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(${currentPage - 1})">❮</button>`;
    for (let p = 1; p <= totalPages; p++) {
        html += `<button type="button" class="lh-page-btn ${p === currentPage ? 'active' : ''}" onclick="changePage(${p})">${p}</button>`;
    }
    html += `<button type="button" class="lh-page-btn ${currentPage === totalPages ? 'disabled' : ''} onclick="changePage(${currentPage + 1})">❯</button>`;
    wrap.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    applyFilters();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#lh-filter-form select').forEach(select => {
        select.addEventListener('change', function() {
            currentPage = 1;
            applyFilters();
        });
    });

    const params = new URLSearchParams(window.location.search);
    const courseParam = params.get('course');
    if (courseParam) {
        const select = document.querySelector('select[name="course"]');
        if (select) {
            select.value = courseParam;
            if (select.closest('[data-center-searchable-select]')) {
                window.CenterSearchableSelect?.sync(select);
            } else if (select.closest('[data-center-form-select]')) {
                window.CenterFormSelect?.sync(select);
            }
        }
    }

    if (params.get('tab') === 'lop-hoc' || courseParam) {
        switchStudentTab('lop-hoc');
    } else {
        applyFilters();
    }
});
</script>
@endsection
