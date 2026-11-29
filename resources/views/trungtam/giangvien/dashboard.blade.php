@extends('trungtam.center_gv_master')
@section('page_title', 'Dashboard')
@section('content')
@php
    $teacherBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $teacherBrandName = $teacherBrand['name'] ?? 'Kotora';
    $teacherBrandTagline = $teacherBrand['tagline'] ?? 'Japanese for Working Life';
@endphp
<style>
.gv-hero{background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));border-radius:18px;padding:28px 32px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.gv-hero::after{content:'';position:absolute;top:-40%;right:-5%;width:250px;height:250px;background:radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);pointer-events:none}
.gv-hero-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;position:relative;z-index:1}
.gv-hero-top h3{margin:0 0 4px;font-weight:800;font-size:20px}
.gv-hero-top h3 .fa{margin-right:8px}
.gv-hero-top p{margin:0;opacity:.7;font-size:13px}
.gv-hero-action{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:42px;background:#fff;color:var(--primary-color);border:1px solid rgba(255,255,255,.8);border-radius:11px;padding:9px 16px;box-shadow:0 4px 12px rgba(0,0,0,.1);font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .15s,box-shadow .15s,transform .15s}
.gv-hero-action:hover,.gv-hero-action:focus{background:var(--bg);color:var(--primary-dark);box-shadow:0 6px 16px rgba(0,0,0,.14);transform:translateY(-1px);text-decoration:none}
.gv-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px}
.gv-panel{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px}
.gv-panel h5{margin:0 0 14px;font-weight:700;font-size:14px;color:#1e293b;display:flex;align-items:center;gap:8px}
.gv-session-list,.gv-homework-list,.gv-task-list,.gv-notif-list,.gv-attention-list{display:flex;flex-direction:column;gap:8px}
.gv-session-item,.gv-homework-item,.gv-task-item,.gv-notif-item,.gv-attention-item{border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;background:#fff}
.gv-session-item{display:block;color:inherit;text-decoration:none;transition:all .15s}
.gv-session-item:hover,.gv-session-item:focus{color:inherit;text-decoration:none;border-color:#93c5fd;background:#eff6ff}
.gv-session-meta,.gv-homework-meta,.gv-task-meta,.gv-notif-meta,.gv-attention-meta{font-size:11px;color:#64748b;margin-top:2px}
.gv-task-item,.gv-notif-item,.gv-homework-item,.gv-class-card,.gv-attention-item{display:block;text-decoration:none;transition:all .15s}
.gv-task-item:hover,.gv-task-item:focus,
.gv-notif-item:hover,.gv-notif-item:focus,
.gv-homework-item:hover,.gv-homework-item:focus,
.gv-attention-item:hover,.gv-attention-item:focus,
.gv-class-card:hover,.gv-class-card:focus{text-decoration:none}
.gv-task-item:hover,.gv-notif-item:hover,.gv-attention-item:hover,.gv-homework-item:hover{border-color:var(--secondary-color);background:rgba(var(--primary-rgb), .06)}
.gv-task-top,.gv-notif-top,.gv-attention-top{display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap}
.gv-attention-tags{display:flex;flex-wrap:wrap;gap:4px}
.gv-attention-tag{display:inline-block;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px}
.gv-task-badge,.gv-notif-badge{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;padding:3px 8px;border-radius:999px;background:#f8fafc}
.gv-notif-badges{display:flex;align-items:center;gap:6px;flex-wrap:wrap;justify-content:flex-end}
.gv-panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px}
.gv-panel-head h5{margin:0;font-weight:700;font-size:14px;color:#1e293b;display:flex;align-items:center;gap:8px}
.gv-panel-link{font-size:12px;font-weight:600;color:var(--primary-color);text-decoration:none}
.gv-panel-link:hover,.gv-panel-link:focus{color:var(--primary-color);text-decoration:none}
.gv-panel-toggle{font-size:12px;font-weight:600;color:var(--primary-color);background:transparent;border:0;padding:0;cursor:pointer}
.gv-panel-toggle:hover,.gv-panel-toggle:focus{color:var(--primary-color);outline:none}
.gv-task-item.is-collapsed{display:none}
.gv-task-hidden-notice{margin-top:10px;padding:8px 12px;border-radius:9px;background:rgba(var(--primary-rgb), .06);color:var(--primary-color);font-size:11px;font-weight:600;text-align:center}
.gv-hero-action:focus,.gv-task-item:focus,.gv-notif-item:focus,.gv-homework-item:focus,.gv-attention-item:focus,.gv-class-card:focus,.gv-panel-link:focus,.gv-more-link:focus,.gv-quick a:focus{outline:none}
.gv-hero-action:focus-visible,.gv-task-item:focus-visible,.gv-notif-item:focus-visible,.gv-homework-item:focus-visible,.gv-attention-item:focus-visible,.gv-class-card:focus-visible,.gv-panel-link:focus-visible,.gv-more-link:focus-visible,.gv-quick a:focus-visible{box-shadow:0 0 0 3px rgba(var(--primary-rgb), .2)}
.gv-notif-item.unread{border-left:3px solid var(--secondary-color);background:rgba(var(--primary-rgb), .06)}
.gv-panel-empty{padding:14px;border-radius:10px;background:#f8fafc;color:#64748b;font-size:12px}
.gv-class-card{display:flex;gap:12px;padding:12px;border-radius:10px;border:1px solid #f1f5f9;margin-bottom:8px;color:inherit}
.gv-class-card:hover{border-color:var(--secondary-color);background:rgba(var(--primary-rgb), .06);transform:translateX(2px)}
.gv-class-status{font-size:11px;font-weight:600;white-space:nowrap}
.gv-class-status-active{color:var(--primary-color)}.gv-class-status-draft{color:#d97706}.gv-class-status-locked{color:#166534}.gv-class-status-cancelled{color:#dc2626}
.gv-quick{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:8px}
.gv-quick a{display:flex;flex-direction:column;align-items:center;gap:6px;padding:14px 10px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;text-decoration:none;color:#475569;font-size:11px;font-weight:600;transition:all .15s}
.gv-quick a:hover,.gv-quick a:focus{background:rgba(var(--primary-rgb), .06);border-color:var(--secondary-color);color:var(--primary-color);text-decoration:none}
.gv-quick a i{font-size:18px;color:var(--secondary-color)}
.gv-more-link{font-size:12px;font-weight:600;color:var(--primary-color);text-decoration:none}
.gv-more-link:hover,.gv-more-link:focus{color:var(--primary-color);text-decoration:none}
@media(max-width:768px){.gv-row{grid-template-columns:1fr}}
</style>

{{-- HERO --}}
<div class="gv-hero">
    <div class="gv-hero-top">
        <div>
            <h3><i class="fa fa-graduation-cap" aria-hidden="true"></i>Xin chào, {{ $teacherDisplayName }}!</h3>
            <p>{{ strtoupper($teacherBrandName) }} - {{ $teacherBrandTagline }} · {{ now()->format('l, d/m/Y') }}</p>
        </div>
        <a href="/gv/center/lop-hoc" class="gv-hero-action"><i class="fa fa-book" aria-hidden="true"></i><span>Lớp của tôi</span></a>
    </div>
</div>

{{-- TODAY: join-class cards --}}
<link href="{{ asset('css/center-teacher-live.css') }}?v={{ filemtime(public_path('css/center-teacher-live.css')) }}" rel="stylesheet">
<section class="tls-today" aria-labelledby="tlsTodayTitle">
    <div class="tls-today__head">
        <h4 class="tls-today__title" id="tlsTodayTitle"><i class="fa fa-sun-o" aria-hidden="true"></i>Hôm nay của bạn</h4>
        <span class="tls-today__count">{{ count($todayJoinCards) }} buổi dạy</span>
    </div>
    @if (count($todayJoinCards))
        <div class="tls-today__list">
            @foreach ($todayJoinCards as $index => $card)
                <x-center.teacher-live-session :card="$card" :variant="0 === $index && !$card['is_final'] ? 'hero' : 'row'" />
            @endforeach
        </div>
    @else
        <div class="tls-today__empty">
            <span>{{ $teacherDashboardEmptyTodaySessions }}</span>
            @if ($nextSessionLabel)
                <span>· Buổi kế tiếp: <strong>{{ $nextSessionLabel }}</strong></span>
            @endif
        </div>
    @endif
</section>
<script src="{{ asset('js/center-teacher-live.js') }}?v={{ filemtime(public_path('js/center-teacher-live.js')) }}" defer></script>

{{-- STATS --}}
@include('trungtam.giangvien.dashboard_stat_cards')

<div class="gv-row">
    {{-- TODAY TASKS --}}
    <div class="gv-panel" id="gv-today-tasks">
        <div class="gv-panel-head">
            <h5><i class="fa fa-check-square-o" style="color:var(--primary-color)"></i> {{ $teacherDashboardTodayTasksTitle }}</h5>
            @if(count($todayTasks ?? []) > 10)
                <button type="button" id="gvTodayTasksToggle" class="gv-panel-toggle" aria-expanded="false">Xem tất cả →</button>
            @endif
        </div>
        <div class="gv-task-list">
            @forelse($todayTasks as $index => $task)
                <a href="{{ $task->url }}" class="gv-task-item {{ $index >= 10 ? 'is-collapsed' : '' }}" data-today-task>
                    <div class="gv-task-top">
                        <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $task->title }}</div>
                        <span class="gv-task-badge" style="color:{{ $task->badge_color }}">
                            <i class="fa {{ $task->type_icon }}"></i>{{ $task->type_label }}
                        </span>
                    </div>
                    <div class="gv-task-meta">{{ $task->meta }}</div>
                </a>
            @empty
                <div class="gv-panel-empty">{{ $teacherDashboardEmptyTodayTasks }}</div>
            @endforelse
        </div>
        @if(count($todayTasks ?? []) > 10)
            <div id="gvTodayTasksHiddenNotice" class="gv-task-hidden-notice">
                Còn {{ count($todayTasks) - 10 }} việc chưa hiển thị
            </div>
        @endif
    </div>

    {{-- TRAINING OFFICE NOTIFICATIONS --}}
    <div class="gv-panel">
        <div class="gv-panel-head">
            <h5><i class="fa fa-bell" style="color:#2563eb"></i> {{ $teacherDashboardNotificationsTitle }}</h5>
            @if(($dashboardNotifications ?? collect())->isNotEmpty())
                <a href="{{ $teacherDashboardNotificationsUrl }}" class="gv-panel-link">{{ $teacherDashboardNotificationsViewAllLabel }} →</a>
            @endif
        </div>
        <div class="gv-notif-list">
            @forelse($dashboardNotifications as $notification)
                <a href="{{ $notification->url }}" data-read-url="{{ $notification->read_url }}" class="gv-notif-item {{ $notification->is_unread ? 'unread' : '' }}">
                    <div class="gv-notif-top">
                        <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $notification->title }}</div>
                        <span class="gv-notif-badges">
                            <span class="gv-notif-badge" style="color:{{ $notification->badge_color }}">
                                <i class="fa {{ $notification->category_icon }}"></i>{{ $notification->category_label }}
                            </span>
                        </span>
                    </div>
                    @if($notification->content_preview !== '')
                        <div class="gv-notif-meta">{{ $notification->content_preview }}</div>
                    @endif
                    <div class="gv-notif-meta">
                        {{ $notification->created_at_label }}
                        @if($notification->is_unread)
                            · {{ $teacherDashboardNotificationUnreadLabel }}
                        @endif
                    </div>
                </a>
            @empty
                <div class="gv-panel-empty">{{ $teacherDashboardEmptyNotifications }}</div>
            @endforelse
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.gv-notif-item[data-read-url]').forEach(function (item) {
    item.addEventListener('click', function (event) {
        if (!item.classList.contains('unread')) return;

        event.preventDefault();
        fetch(item.dataset.readUrl, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
        }).finally(function () {
            window.location.href = item.href;
        });
    });
});
</script>

{{-- 2-COL --}}
<div class="gv-row">
    {{-- LEFT: MY CLASSES --}}
    <div class="gv-panel">
        <h5><i class="fa fa-users" style="color:var(--secondary-color)"></i> Lớp được phân công</h5>
        @forelse($myClasses ?? [] as $c)
        <a href="/gv/center/lop-hoc/{{ $c->id }}" class="gv-class-card">
            <div style="width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:#fff">🏫</div>
            <div style="flex:1;min-width:0">
                <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $c->ten_lop }}</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px">{{ $c->mahocphan ?? '' }} · {{ $c->student_count ?? 0 }} HV</div>
            </div>
            <span class="gv-class-status gv-class-status-{{ $c->status_class }}">
                {{ $c->status_label }}
            </span>
        </a>
        @empty
        <div style="text-align:center;padding:24px;color:#94a3b8;font-size:13px"><i class="fa fa-users" style="font-size:24px;display:block;margin-bottom:8px;color:var(--secondary-color)"></i>Chưa có lớp nào</div>
        @endforelse
    </div>

    {{-- RIGHT: QUICK ACTIONS --}}
    <div class="gv-panel">
        <h5><i class="fa fa-flash" style="color:#f59e0b"></i> Truy cập nhanh</h5>
        <div class="gv-quick">
            <a href="/gv/center/lop-hoc"><i class="fa fa-users"></i>Lớp học</a>
            <a href="/gv/center/chuong-trinh"><i class="fa fa-graduation-cap"></i>Chương trình</a>
            <a href="/gv/center/diem-danh"><i class="fa fa-check-square-o"></i>Điểm danh</a>
            <a href="/gv/center/bai-tap"><i class="fa fa-tasks"></i>Bài tập</a>
            <a href="/gv/center/kiem-tra"><i class="fa fa-pencil"></i>Kiểm tra</a>
            <a href="/gv/center/bao-nghi"><i class="fa fa-envelope"></i>Đơn nghỉ</a>
            <a href="{{ route('center.gv.tkb') }}"><i class="fa fa-calendar"></i>Thời khóa biểu</a>
            <a href="/gv/center/xep-hang"><i class="fa fa-trophy"></i>Xếp hạng HV</a>
            <a href="/gv/center/ho-so"><i class="fa fa-user"></i>Hồ sơ</a>
        </div>
    </div>
</div>

<div class="gv-row" style="grid-template-columns:1fr">
    <div class="gv-panel">
        <h5><i class="fa fa-calendar-plus-o" style="color:#0ea5e9"></i> Lịch dạy 7 ngày tới</h5>
        <div class="gv-session-list">
            @forelse($upcomingSessions ?? [] as $session)
                <a href="{{ route('center.gv.tkb_tuan', ['date' => $session->ngay_hoc, 'mode' => 'day']) }}" class="gv-session-item">
                    <div style="font-size:13px;font-weight:600;color:#1e293b;display:flex;align-items:center;justify-content:space-between">
                        <span>{{ $session->ten_lop }}</span>
                        @if(!empty($session->is_leave))
                            <span style="background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700">🚫 Đã báo nghỉ</span>
                        @elseif(!empty($session->student_leave_label))
                            <span style="background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700" title="{{ $session->student_leave_title }}">🚫 {{ $session->student_leave_label }}</span>
                        @endif
                    </div>
                    <div class="gv-session-meta" style="{{ !empty($session->is_leave) ? 'text-decoration:line-through;color:#94a3b8' : '' }}">
                        {{ \Carbon\Carbon::parse($session->ngay_hoc)->format('d/m/Y') }}
                        · {{ substr((string) ($session->gio_bat_dau ?? ''), 0, 5) }} - {{ substr((string) ($session->gio_ket_thuc ?? ''), 0, 5) }}
                        · {{ $session->noi_dung_giang ?: 'Chưa cập nhật tên buổi học' }}
                    </div>
                </a>
            @empty
                <div class="gv-panel-empty">{{ $teacherDashboardEmptyUpcomingSessions }}</div>
            @endforelse
        </div>
    </div>
</div>

<div class="gv-panel" style="margin-bottom:20px">
    <h5><i class="fa fa-pencil-square-o" style="color:#ef4444"></i> BTVN chưa chấm</h5>
    <div class="gv-homework-list">
        @forelse($ungradedHomeworks ?? [] as $homework)
            <a href="{{ route('center.gv.homework.grading', ['submitId' => $homework->submission_id]) }}" class="gv-homework-item">
                <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $homework->homework_name }}</div>
                <div class="gv-homework-meta">
                    {{ $homework->ten_lop ?: 'Không xác định lớp' }}
                    · {{ trim((string) ($homework->student_name ?: '')) !== '' ? $homework->student_name : ($homework->masv ?: 'Không xác định học viên') }}
                    · Nộp: {{ $homework->ngay_nop ? \Carbon\Carbon::parse($homework->ngay_nop)->format('d/m/Y H:i') : 'Chưa có thời gian nộp' }}
                </div>
            </a>
        @empty
            <div class="gv-panel-empty">{{ $teacherDashboardEmptyUngradedHomework }}</div>
        @endforelse
    </div>
    <div style="margin-top:12px">
        <a href="{{ route('center.gv.homework') }}" class="gv-more-link">Xem toàn bộ bài tập cần chấm →</a>
    </div>
</div>

{{-- ATTENTION STUDENTS --}}
<div class="gv-panel" style="margin-bottom:20px">
    <div class="gv-panel-head">
        <h5><i class="fa fa-exclamation-circle" style="color:#d97706"></i> {{ $teacherDashboardAttentionTitle ?? 'Học viên cần lưu ý' }}</h5>
    </div>
    <div class="gv-attention-list">
        @forelse($attentionStudents ?? [] as $student)
            <a href="{{ $student->class_url }}" class="gv-attention-item">
                <div class="gv-attention-top">
                    <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $student->name }}</div>
                    <div class="gv-attention-tags">
                        @foreach($student->tags as $tag)
                            <span class="gv-attention-tag" style="background:{{ $tag->bg }};color:{{ $tag->color }}">{{ $tag->label }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="gv-attention-meta">{{ $student->class_name }}</div>
            </a>
        @empty
            <div class="gv-panel-empty">{{ $teacherDashboardEmptyAttention ?? 'Không có học viên cần lưu ý.' }}</div>
        @endforelse
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('gvTodayTasksToggle');

    if (!toggle) {
        return;
    }

    const collapsedItems = document.querySelectorAll('[data-today-task].is-collapsed');
    const hiddenNotice = document.getElementById('gvTodayTasksHiddenNotice');

    toggle.addEventListener('click', function () {
        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

        collapsedItems.forEach(function (item) {
            item.classList.toggle('is-collapsed', isExpanded);
        });

        toggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
        toggle.textContent = isExpanded ? 'Xem tất cả →' : 'Thu gọn ↑';

        if (hiddenNotice) {
            hiddenNotice.style.display = isExpanded ? 'block' : 'none';
        }
    });
});
</script>
@stop
