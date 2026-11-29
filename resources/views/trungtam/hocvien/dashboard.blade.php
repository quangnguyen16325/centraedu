@extends('trungtam.center_sv_master')
@section('page_title', 'Dashboard')
@section('content')
@php
    $isEduraStudent = 'thithu.edura.edu.vn' === strtolower(request()->getHost());
@endphp
<style>
:root { --db-primary: var(--accent-color); --db-gradient: linear-gradient(135deg,var(--primary-color),var(--primary-light)); }
/* ─── Main Grid ─── */
.db-grid{display:grid;grid-template-columns:1fr 360px;gap:20px}
/* ─── Course Cards ─── */
.db-courses{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
.db-course{background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;transition:all .25s;text-decoration:none;color:inherit}
.db-course:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08);text-decoration:none;color:inherit}
.db-course-thumb{height:105px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.db-course-thumb::after{content:'';position:absolute;width:170px;height:170px;border:1px solid rgba(255,255,255,.13);border-radius:50%;right:-30px;top:-95px;pointer-events:none}
.db-course-thumb .fa-graduation-cap{font-size:29px !important;color:rgba(255,255,255,.75) !important}
.db-course-thumb img{width:100%;height:100%;object-fit:cover}
.db-course-body{padding:14px 16px 16px}
.db-course-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:4px;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.db-course-meta{font-size:11px;color:#94a3b8;margin-bottom:10px;display:flex;gap:10px;align-items:center}
.db-progress-bar{height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden}
.db-progress-fill{height:100%;border-radius:3px;transition:width .6s ease}
.db-progress-info{display:flex;justify-content:space-between;margin-top:6px;font-size:11px;color:#94a3b8}
/* ─── Right Panel ─── */
.db-panel{background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px;margin-bottom:16px}
.db-panel h5{margin:0 0 16px;font-weight:700;font-size:15px;color:#1e293b;display:flex;align-items:center;gap:8px}
.db-panel h5 .badge-count{background:var(--db-gradient);color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:10px;min-width:20px;text-align:center}
.db-sched-item{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #f1f5f9}
.db-sched-item:last-child{border:none}
.db-sched-date{width:48px;height:48px;border-radius:12px;display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;font-weight:700;line-height:1;border:1px solid #e2e8f0}
.db-sched-date .day{font-size:18px;color:#1e293b}.db-sched-date .mon{font-size:9px;color:#94a3b8;text-transform:uppercase;margin-top:1px}
.db-hw-item{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid #f1f5f9;align-items:center}
.db-hw-item:last-child{border:none}
.db-hw-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px}
.db-panel h5 .fa{color:var(--accent-color) !important}
.db-panel h5 .badge-count{background:var(--accent-color) !important}
.db-sched-date{border-color:var(--border);background:#f8fafc}
@media(max-width:1024px){.db-grid{grid-template-columns:1fr}}
@media(max-width:600px){.db-courses{grid-template-columns:1fr}}
</style>

{{-- ═══ TODAY: join-class cards ═══ --}}
@if(count($todayJoinCards ?? []))
    <link href="{{ asset('css/center-teacher-live.css') }}?v={{ filemtime(public_path('css/center-teacher-live.css')) }}" rel="stylesheet">
    <section class="tls-today" aria-labelledby="tlsTodayTitle">
        <div class="tls-today__head">
            <h4 class="tls-today__title" id="tlsTodayTitle"><i class="fa fa-sun-o" aria-hidden="true"></i>Lớp học hôm nay</h4>
            <span class="tls-today__count">{{ count($todayJoinCards) }} buổi</span>
        </div>
        <div class="tls-today__list">
            @foreach($todayJoinCards as $index => $card)
                <x-center.teacher-live-session :card="$card" :variant="0 === $index && !$card['is_final'] ? 'hero' : 'row'" />
            @endforeach
        </div>
    </section>
    <script src="{{ asset('js/center-teacher-live.js') }}?v={{ filemtime(public_path('js/center-teacher-live.js')) }}" defer></script>
@endif

{{-- ═══ PAGE HEADER / CONTINUE LEARNING ═══ --}}
@php
    $studentName = trim((session('hodem_sv', '') . ' ' . session('ten_sv', ''))) ?: 'Học viên';
    $dashboardHeaderDescription = 'Xin chào ' . $studentName . ' · Bạn đang tham gia ' . ($totalCourses ?? 0) . ' khóa học';
    if (!empty($upcomingSessions)) {
        $dashboardHeaderDescription .= ' · ' . $upcomingSessions . ' buổi học sắp tới';
    }
    $continueUrl = $continueLesson ? ($continueLesson->continue_url ?? ($hvBase . '/hoc-tap/' . $continueLesson->id)) : null;
    $continueTitle = $continueLesson ? ($continueLesson->course_title ?? $continueLesson->ten_khoa_hoc ?? $continueLesson->ten_lop ?? $continueLesson->tieu_de ?? $continueLesson->ten ?? 'Khóa học tiếp theo') : null;
    $continueDone = (int)($continueLesson->progress_done ?? 0);
    $continueTotal = (int)($continueLesson->progress_total ?? 0);
    $continuePercent = (int)($continueLesson->progress_percent ?? 0);
    $continueProgressLabel = $continueLesson->progress_label ?? 'Tiến độ khóa học';
@endphp

@if($continueLesson)
<x-center.page-header
    :title="$continueTitle"
    badge="Tiếp tục học"
    icon="fa-play"
>
    <div style="width:100%">
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;opacity:.9;margin-bottom:6px;font-weight:600">
            <span>{{ $continueProgressLabel }}</span>
            <span>
                @if($continueTotal > 0)
                    {{ $continueDone }}/{{ $continueTotal }} bài ({{ $continuePercent }}%)
                @else
                    {{ $continuePercent }}%
                @endif
            </span>
        </div>
        <div style="height:6px;background:rgba(255,255,255,.2);border-radius:999px;overflow:hidden">
            <div style="height:100%;width:{{ min(100, max(0, $continuePercent)) }}%;background:linear-gradient(90deg,rgba(255,255,255,.85),#ffffff);border-radius:999px;transition:width 1s ease"></div>
        </div>
    </div>
    <x-slot:actions>
        <a href="{{ $continueUrl }}" class="center-page-header-btn center-page-header-btn--primary">
            <i class="fa fa-arrow-right"></i>
            <span>Vào học</span>
        </a>
    </x-slot:actions>
</x-center.page-header>
@else
<x-center.page-header
    title="Dashboard"
    :description="$dashboardHeaderDescription"
    icon="fa-dashboard"
>
    <x-slot:actions>
        <a href="{{ $hvBase }}/hoc-tap" class="center-page-header-btn center-page-header-btn--primary">
            <i class="fa fa-play"></i>
            <span>Bắt đầu học</span>
        </a>
    </x-slot:actions>
</x-center.page-header>
@endif

@php
    $dashboardStats = [
        ['count' => $totalCourses, 'label' => 'Khóa học', 'icon' => 'fa-book', 'type' => 'accent'],
        ['count' => $completedLessons ?? 0, 'label' => 'Bài hoàn thành', 'icon' => 'fa-check-circle', 'type' => 'primary'],
        ['count' => $upcomingSessions, 'label' => 'Buổi sắp tới', 'icon' => 'fa-calendar', 'type' => 'secondary'],
        ['count' => $pendingQuizzes, 'label' => 'Quiz chưa làm', 'icon' => 'fa-pencil', 'type' => 'accent'],
        ['count' => $streakDays ?? 0, 'label' => 'Ngày liên tục', 'icon' => 'fa-fire', 'type' => 'primary'],
    ];
    $quickLinks = [
        ['url' => $hvBase . '/hoc-tap', 'label' => 'E-Learning', 'icon' => 'fa-play-circle', 'tone' => 'accent'],
        ['url' => $hvBase . '/quiz', 'label' => 'Làm Quiz', 'icon' => 'fa-question-circle', 'tone' => 'primary'],
        ['url' => $hvBase . '/bang-xep-hang', 'label' => 'Xếp hạng', 'icon' => 'fa-trophy', 'tone' => 'secondary'],
        ['url' => $hvBase . '/chung-chi', 'label' => 'Chứng chỉ', 'icon' => 'fa-certificate', 'tone' => 'primary'],
    ];
@endphp
<x-hocvien.stat-cards :items="$dashboardStats" />
<x-hocvien.quick-links :items="$quickLinks" />

{{-- ═══ MAIN 2-COL ═══ --}}
<div class="db-grid">
    {{-- LEFT: My Courses --}}
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h4 style="margin:0;font-size:18px;font-weight:800;color:#1e293b"><i class="fa fa-book" style="color:var(--db-primary);margin-right:8px"></i> Khóa học của tôi</h4>
            <a href="{{ $hvBase }}/khoa-hoc" style="font-size:13px;color:var(--db-primary);font-weight:600">Xem tất cả <i class="fa fa-arrow-right" style="font-size:10px"></i></a>
        </div>
        <div class="db-courses">
            @forelse($currentCourses->take(6) as $c)
            @php
                $gradient = $isEduraStudent
                    ? ['#6E0B20,#9F102A', '#9F102A,#C62E4B', '#7E1730,#B33851']
                    : ['#0D1830,#253B62', '#243A5C,#55708F', '#8B1229,#BC2945', '#304765,#6A819D', '#172947,#3B5375', '#6E0B20,#9F102A'];
                $g = $gradient[$loop->index % count($gradient)];
            @endphp
            <a href="{{ $c->display_url ?? ($hvBase . '/lop-hoc/' . $c->id) }}" class="db-course">
                <div class="db-course-thumb" style="background:linear-gradient(135deg,{{ $g }})">
                    @if(!empty($c->kh_thumbnail))
                        <img src="{{ $c->kh_thumbnail }}" alt="">
                    @else
                        <i class="fa fa-graduation-cap" style="font-size:32px;color:rgba(255,255,255,.4)"></i>
                    @endif
                    @if($c->progress == 100)
                    <span style="position:absolute;top:8px;right:8px;background:#10b981;color:#fff;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700">✓ Hoàn thành</span>
                    @endif
                </div>
                <div class="db-course-body">
                    <div class="db-course-title">{{ $c->ten_khoa_hoc ?? $c->ten_lop }}</div>
                    <div class="db-course-meta">
                        @if($c->ten_gv ?? null)<span><i class="fa fa-user"></i> {{ $c->ten_gv }}</span>@endif
                        <span><i class="fa fa-file-text-o"></i> {{ $c->done_lessons }}/{{ $c->total_lessons }}</span>
                    </div>
                    <div class="db-progress-bar">
                        <div class="db-progress-fill" style="width:{{ $c->progress }}%;background:linear-gradient(90deg,{{ $g }})"></div>
                    </div>
                    <div class="db-progress-info">
                        <span>{{ $c->progress }}% hoàn thành</span>
                        @if($c->last_accessed)
                        <span>{{ \Carbon\Carbon::parse($c->last_accessed)->locale('vi')->diffForHumans() }}</span>
                        @endif
                    </div>
                </div>
            </a>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:48px;color:#94a3b8;background:#fff;border-radius:16px;border:1px solid #e2e8f0">
                <i class="fa fa-book" style="font-size:36px;display:block;margin-bottom:12px;color:var(--secondary-color)"></i>
                <p style="font-weight:600;margin-bottom:8px">Chưa đăng ký khóa nào</p>
                <a href="{{ config('app.is_center') ? '/' : '/center' }}" style="color:var(--db-primary);font-weight:600;font-size:14px"><i class="fa fa-plus-circle"></i> Khám phá khóa học</a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- RIGHT: Schedule + Deadlines --}}
    <div>
        {{-- Upcoming Sessions --}}
        <div class="db-panel">
            <h5><i class="fa fa-calendar-check-o" style="color:var(--db-primary)"></i> Lịch học sắp tới <span class="badge-count">{{ count($upcomingDetails ?? []) }}</span></h5>
            @forelse($upcomingDetails ?? [] as $s)
            <div class="db-sched-item">
                <div class="db-sched-date" style="{{ $s->is_today ? 'background:#fff1f2;border-color:#fecdd3' : '' }}">
                    <span class="day" style="{{ $s->is_today ? 'color:var(--db-primary)' : '' }}">{{ $s->date_day }}</span>
                    <span class="mon">{{ $s->date_month }}</span>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:600;color:#1e293b;line-height:1.3">{{ $s->ten_lop ?? 'Buổi học' }}</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px;display:flex;gap:8px">
                        @if($s->gio_bat_dau ?? false)<span><i class="fa fa-clock-o"></i> {{ $s->gio_bat_dau }}{{ $s->gio_ket_thuc ? ' - '.$s->gio_ket_thuc : '' }}</span>@endif
                        @if($s->is_today)<span style="color:var(--db-primary);font-weight:600">Hôm nay</span>@endif
                    </div>
                    @if($s->is_teacher_leave ?? false)
                        <div style="font-size:11px;font-weight:600;color:#b91c1c;margin-top:4px">Giảng viên báo nghỉ</div>
                    @elseif($s->is_student_leave ?? false)
                        <div style="font-size:11px;font-weight:600;color:#b91c1c;margin-top:4px">{{ $s->student_leave_label }}</div>
                    @endif
                    @if(!$s->join_url && $s->access_message)
                        <div style="font-size:11px;color:#94a3b8;margin-top:4px">{{ $s->access_message }}</div>
                    @endif
                </div>
                @if($s->join_url)
                <a href="{{ $s->join_url }}" target="_blank" rel="noopener" style="width:32px;height:32px;border-radius:8px;background:var(--db-gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;flex-shrink:0" title="Vào lớp"><i class="fa fa-video-camera"></i></a>
                @endif
            </div>
            @empty
            <div style="text-align:center;padding:24px 0;color:#94a3b8;font-size:13px">
                <i class="fa fa-calendar-o" style="font-size:24px;display:block;margin-bottom:8px;color:#cbd5e1"></i>
                Không có buổi học nào sắp tới
            </div>
            @endforelse
        </div>

        {{-- Pending Homework --}}
        <div class="db-panel">
            <h5><i class="fa fa-tasks" style="color:#f59e0b"></i> Bài tập cần nộp <span class="badge-count" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)">{{ count($pendingHomework ?? []) }}</span></h5>
            @forelse($pendingHomework ?? [] as $hw)
            @php
                $deadline = \Carbon\Carbon::parse($hw->han_nop);
                $daysLeft = now()->diffInDays($deadline, false);
                $urgent = $daysLeft <= 2;
            @endphp
            <div class="db-hw-item">
                <div class="db-hw-icon" style="background:{{ $urgent ? '#fef2f2' : '#fefce8' }}">
                    <i class="fa fa-file-text" style="color:{{ $urgent ? '#ef4444' : '#eab308' }}"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $hw->tieu_de ?? 'Bài tập' }}</div>
                    <div style="font-size:11px;color:#94a3b8">{{ $hw->ten_lop ?? '' }}</div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                    <div style="font-size:11px;font-weight:700;color:{{ $urgent ? '#ef4444' : '#eab308' }}">
                        @if($daysLeft == 0) Hôm nay
                        @elseif($daysLeft == 1) Ngày mai
                        @else còn {{ $daysLeft }} ngày
                        @endif
                    </div>
                    <div style="font-size:10px;color:#94a3b8">{{ $deadline->format('d/m') }}</div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:20px 0;color:#94a3b8;font-size:13px">
                <i class="fa fa-check-circle" style="font-size:20px;color:#34d399;display:block;margin-bottom:6px"></i>
                Đã nộp hết bài tập 🎉
            </div>
            @endforelse
            @if(count($pendingHomework ?? []) > 0)
            <a href="{{ $hvBase }}/bai-tap" style="display:block;text-align:center;font-size:12px;color:var(--db-primary);font-weight:600;margin-top:8px;padding-top:10px;border-top:1px solid #f1f5f9">Xem tất cả bài tập <i class="fa fa-arrow-right" style="font-size:10px"></i></a>
            @endif
        </div>

        {{-- Certificates --}}
        @if($totalCerts > 0)
        <div class="db-panel" style="background:linear-gradient(135deg,#ecfdf5,#f0fdf4);border-color:#a7f3d0">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px">
                    <i class="fa fa-certificate"></i>
                </div>
                <div>
                    <div style="font-size:22px;font-weight:800;color:#065f46">{{ $totalCerts }}</div>
                    <div style="font-size:12px;color:#059669">Chứng chỉ đạt được</div>
                </div>
                <a href="{{ $hvBase }}/chung-chi" style="margin-left:auto;padding:8px 16px;background:#10b981;color:#fff;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none">Xem</a>
            </div>
        </div>
        @endif
    </div>
</div>
@stop
