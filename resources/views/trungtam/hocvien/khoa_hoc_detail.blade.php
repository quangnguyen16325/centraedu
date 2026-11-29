@extends("trungtam.center_sv_master")
@section("page_title", $course->ten)
@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root {
    --kd-primary: #4f46e5;
    --kd-primary-hover: #4338ca;
    --kd-primary-light: #eff6ff;
    --kd-success: #10b981;
    --kd-success-light: #ecfdf5;
    --kd-warning: #f59e0b;
    --kd-warning-light: #fffbeb;
    --kd-slate-50: #f8fafc;
    --kd-slate-100: #f1f5f9;
    --kd-slate-200: #e2e8f0;
    --kd-slate-700: #475569;
    --kd-slate-800: #1e293b;
    --kd-slate-900: #0f172a;
    --kd-radius-lg: 16px;
    --kd-radius-md: 12px;
    --kd-radius-sm: 8px;
    --kd-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    --kd-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
}

.kd-container {
    font-family: 'Inter', system-ui, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* ── Breadcrumb ── */
.kd-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 12px;
    color: var(--kd-slate-700);
    font-weight: 500;
}

.kd-nav a {
    color: var(--kd-primary);
    text-decoration: none;
}

.kd-nav a:hover {
    text-decoration: underline;
}

/* ── Hero Banner ── */
.kd-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #111827 100%);
    color: #ffffff;
    border-radius: var(--kd-radius-lg);
    padding: 32px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--kd-shadow-md);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.kd-hero::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0) 70%);
    pointer-events: none;
}

.kd-hero-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 32px;
    align-items: center;
    position: relative;
    z-index: 1;
}

@media (max-width: 768px) {
    .kd-hero-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

.kd-hero-left {
    min-width: 0;
}

.kd-hero-title {
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 8px;
    line-height: 1.3;
    letter-spacing: -0.5px;
}

.kd-hero-desc {
    font-size: 13px;
    color: #cbd5e1;
    margin-bottom: 20px;
    line-height: 1.6;
}

.kd-progress-container {
    background: rgba(255, 255, 255, 0.08);
    border-radius: var(--kd-radius-md);
    padding: 16px 20px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    display: inline-block;
    width: 100%;
    max-width: 460px;
}

.kd-pbar-wrap {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 99px;
    height: 8px;
    overflow: hidden;
    margin: 8px 0;
}

.kd-pbar-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #4f46e5, #818cf8);
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.kd-hero-right {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}

.kd-stat-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: var(--kd-radius-md);
    padding: 16px;
    text-align: center;
}

.kd-stat-val {
    font-size: 22px;
    font-weight: 800;
    line-height: 1;
    color: #ffffff;
}

.kd-stat-label {
    font-size: 10px;
    color: #94a3b8;
    margin-top: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
}

/* ── Program section ── */
.kd-prog-section {
    margin-bottom: 24px;
}

.kd-prog-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    background: #ffffff;
    border: 1px solid var(--kd-slate-200);
    border-radius: var(--kd-radius-lg) var(--kd-radius-lg) 0 0;
    border-bottom: none;
}

.kd-prog-header.standalone {
    border-radius: var(--kd-radius-lg);
    border-bottom: 1px solid var(--kd-slate-200);
    margin-bottom: 8px;
}

.kd-prog-name {
    font-size: 15px;
    font-weight: 800;
    color: var(--kd-slate-800);
    flex: 1;
}

.kd-prog-badge {
    padding: 4px 12px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
}

/* ── Class list container ── */
.kd-classes-wrap {
    background: #ffffff;
    border: 1px solid var(--kd-slate-200);
    border-radius: 0 0 var(--kd-radius-lg) var(--kd-radius-lg);
    overflow: hidden;
    box-shadow: var(--kd-shadow);
}

.kd-classes-wrap.flat {
    border-radius: var(--kd-radius-lg);
}

/* ── Individual Class Row ── */
.kd-class {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--kd-slate-100);
    transition: all 0.2s;
    text-decoration: none !important;
    color: inherit;
}

.kd-class:last-child {
    border-bottom: none;
}

.kd-class:hover {
    background: #f8fafc;
}

.kd-class-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 800;
    color: #ffffff;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.kd-class-info {
    flex: 1;
    min-width: 0;
}

.kd-class-name {
    font-size: 14px;
    font-weight: 800;
    color: var(--kd-slate-800);
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.kd-class-meta {
    font-size: 12px;
    color: var(--kd-slate-700);
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    align-items: center;
}

.kd-class-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.kd-class-meta i {
    color: #94a3b8;
}

.kd-class-right {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
}

@media (max-width: 640px) {
    .kd-class {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .kd-class-right {
        width: 100%;
        justify-content: space-between;
    }
}

/* ── Progress bar mini ── */
.kd-mini-bar-wrap {
    width: 80px;
}

.kd-mini-label {
    display: flex;
    justify-content: space-between;
    font-size: 9px;
    color: var(--kd-slate-700);
    margin-bottom: 3px;
    font-weight: 600;
}

.kd-mini-bar {
    background: var(--kd-slate-100);
    height: 6px;
    border-radius: 99px;
    overflow: hidden;
    border: 1px solid var(--kd-slate-200);
}

.kd-mini-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    transition: width 0.5s;
}

/* ── Buttons & Tags ── */
.kd-btn-detail {
    padding: 6px 14px;
    border-radius: var(--kd-radius-sm);
    border: 1px solid var(--kd-slate-200);
    color: var(--kd-slate-800);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.2s;
}

.kd-btn-detail:hover {
    background: var(--kd-slate-100);
    border-color: var(--kd-slate-300);
}

.kd-btn-enter {
    padding: 6px 16px;
    border-radius: var(--kd-radius-sm);
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #ffffff !important;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
    white-space: nowrap;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.2);
}

.kd-btn-enter:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.kd-tag-enrolled {
    padding: 4px 10px;
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
    background: var(--kd-success-light);
    color: #047857;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.kd-tag-not {
    padding: 4px 10px;
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
    background: var(--kd-slate-100);
    color: var(--kd-slate-700);
    border: 1px solid var(--kd-slate-200);
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

/* ── Empty State ── */
.kd-empty {
    text-align: center;
    padding: 64px 32px;
    color: #94a3b8;
    background: #ffffff;
    border-radius: var(--kd-radius-lg);
    border: 2px dashed var(--kd-slate-200);
    box-shadow: var(--kd-shadow);
}

.kd-empty i {
    font-size: 48px;
    display: block;
    margin-bottom: 14px;
    color: #cbd5e1;
}
</style>

<div class="kd-container">
    <div class="kd-nav">
        <a href="{{ $hvBase }}/khoa-hoc"><i class="fa fa-book"></i> Khóa học</a>
        <i class="fa fa-chevron-right" style="font-size:9px"></i>
        <span>{{ $course->ten }}</span>
    </div>

    @php
        $myEnrolledClasses = $classes->where('is_enrolled', true);
        $totalLessons = $myEnrolledClasses->sum('lesson_count');
        $doneLessons  = $myEnrolledClasses->sum(fn($c) => ($c->lesson_count > 0) ? round($c->progress * $c->lesson_count / 100) : 0);
        $overallPct   = $totalLessons > 0 ? round($doneLessons / $totalLessons * 100) : 0;
    @endphp

    <div class="kd-hero">
        <div class="kd-hero-grid">
            <div class="kd-hero-left">
                <div class="kd-hero-title">{{ $course->ten }}</div>
                @if($course->mo_ta)
                    <div class="kd-hero-desc">{{ $course->mo_ta }}</div>
                @endif

                <div class="kd-progress-container">
                    <div style="font-size:12px;color:#ffffff;font-weight:700;display:flex;justify-content:space-between">
                        <span>Tiến độ học tập tổng thể</span>
                        <span style="color:#93c5fd">{{ $doneLessons }}/{{ $totalLessons }} bài ({{ $overallPct }}%)</span>
                    </div>
                    <div class="kd-pbar-wrap">
                        <div class="kd-pbar-fill" style="width:{{ $overallPct }}%"></div>
                    </div>
                </div>
            </div>

            <div class="kd-hero-right">
                <div class="kd-stat-card">
                    <div class="kd-stat-val">{{ count($programs) }}</div>
                    <div class="kd-stat-label">Chương trình</div>
                </div>
                <div class="kd-stat-card">
                    <div class="kd-stat-val">{{ $course->my_classes }}/{{ $course->total_classes }}</div>
                    <div class="kd-stat-label">Lớp ghi danh</div>
                </div>
                <div class="kd-stat-card">
                    <div class="kd-stat-val">{{ $course->total_lessons }}</div>
                    <div class="kd-stat-label">Bài học</div>
                </div>
                <div class="kd-stat-card">
                    <div class="kd-stat-val">{{ $course->total_sessions }}</div>
                    <div class="kd-stat-label">Buổi học</div>
                </div>
            </div>
        </div>
    </div>

    @php
    $colors = [
        ['#4f46e5','#818cf8'],['#10b981','#34d399'],
        ['#f59e0b','#fbbf24'],['#8b5cf6','#a78bfa'],
        ['#ec4899','#f472b6'],['#06b6d4','#22d3ee']
    ];
    $hideProgramHeaders = false;
    $displayGroups = $hideProgramHeaders ? collect(['' => $classes]) : $classesByProgram;
    @endphp

    @if(!empty($hasPendingAssignment) && $myEnrolledClasses->isEmpty())
        <div class="kd-empty" style="background:#fff8e6;color:#92400e;border:1px solid #fde68a;margin-bottom:16px">
            <i class="fa fa-clock-o"></i>
            Khóa học này có lịch học trực tuyến. Bạn đã đăng ký/mua khóa học và đang chờ admin xếp lịch/lớp.
        </div>
    @endif

    @forelse($displayGroups as $programName => $programClasses)
        @php
            $ci = $loop->index % count($colors);
            $enrolledInProgram = $programClasses->where('is_enrolled', true)->count();
        @endphp

        <div class="kd-prog-section">
            @unless($hideProgramHeaders)
                @php $progId = $programClasses->first()->program_id ?? null; @endphp
                <div class="kd-prog-header" @if($progId) style="cursor:pointer" title="Xem chi tiết chương trình" onclick="window.location.href='{{ url('/center/chuong-trinh/' . $progId) }}'" @endif>
                    <div style="width:4px;height:24px;border-radius:3px;background:linear-gradient(180deg,{{ $colors[$ci][0] }},{{ $colors[$ci][1] }});flex-shrink:0"></div>
                    <div class="kd-prog-name">
                        <i class="fa fa-sitemap" style="color:{{ $colors[$ci][0] }};margin-right:6px"></i>
                        {{ $programName ?: 'Chương trình học tập' }}
                    </div>
                    <span class="kd-prog-badge" style="background:{{ $colors[$ci][0] }}15;color:{{ $colors[$ci][0] }}">
                        {{ $programClasses->count() }} lớp · {{ $enrolledInProgram }} lớp đã ghi danh
                    </span>
                </div>
            @endunless

            <div class="kd-classes-wrap {{ $hideProgramHeaders ? 'flat' : '' }}">
                @foreach($programClasses as $c)
                    @php $clC = $colors[$c->id % count($colors)]; @endphp
                    <div class="kd-class" style="{{ !$c->is_enrolled ? 'opacity: 0.72;' : '' }}">
                        <div class="kd-class-icon" style="background:linear-gradient(135deg,{{ $clC[0] }},{{ $clC[1] }})">
                            {{ strtoupper(mb_substr($c->ten_lop ?? 'L', 0, 1)) }}
                        </div>

                        <div class="kd-class-info">
                            <div class="kd-class-name">{{ $c->ten_lop }}</div>
                            <div class="kd-class-meta">
                                @if($c->ten_gv && trim($c->ten_gv))
                                    @php
                                        $tenGV = trim(preg_replace('/^Đại học\s*/ui', '', $c->ten_gv));
                                    @endphp
                                    <span><i class="fa fa-user-circle"></i> Giảng viên: {{ $tenGV }}</span>
                                @endif
                                @if($c->ten_doanh_nghiep)
                                    <span><i class="fa fa-building"></i> {{ $c->ten_doanh_nghiep }}</span>
                                @endif
                                <span><i class="fa fa-file-text-o"></i> {{ $c->lesson_count ?? 0 }} bài học</span>
                                <span><i class="fa fa-video-camera"></i> {{ $c->session_count ?? 0 }} buổi học</span>
                                <span><i class="fa fa-users"></i> {{ $c->sv_count ?? 0 }} học viên</span>
                            </div>
                        </div>

                        <div class="kd-class-right">
                            @if($c->is_enrolled)
                                <span class="kd-tag-enrolled"><i class="fa fa-check-circle"></i> Đã ghi danh</span>

                                <div class="kd-mini-bar-wrap">
                                    <div class="kd-mini-label">
                                        <span>Tiến độ</span>
                                        <span style="color:{{ $clC[0] }};font-weight:800">{{ $c->progress }}%</span>
                                    </div>
                                    <div class="kd-mini-bar">
                                        <div class="kd-mini-fill" style="width:{{ $c->progress }}%"></div>
                                    </div>
                                </div>

                                <a href="{{ $hvBase }}/lop-hoc/{{ $c->id }}" class="kd-btn-detail" onclick="event.stopPropagation()">
                                    <i class="fa fa-info-circle"></i> Chi tiết
                                </a>

                                <a href="{{ $hvBase }}/lop-hoc/{{ $c->id }}/hoc" class="kd-btn-enter" onclick="event.stopPropagation()">
                                    <i class="fa fa-play-circle"></i> Vào học
                                </a>
                            @else
                                <span class="kd-tag-not"><i class="fa fa-lock"></i> Chưa ghi danh</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="kd-empty">
            <i class="fa fa-inbox"></i>
            Chưa có lớp học nào liên kết với khóa học này.
        </div>
    @endforelse
</div>
@endsection
