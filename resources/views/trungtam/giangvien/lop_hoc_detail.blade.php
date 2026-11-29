@extends('trungtam.center_gv_master')

@section('page_title', 'Chi tiết lớp: ' . $class['name'])

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher-classes.css') }}?v=20261105.1">
    <link rel="stylesheet" href="{{ asset('css/center-teacher-live.css') }}?v={{ filemtime(public_path('css/center-teacher-live.css')) }}">
    <script src="{{ asset('js/center-teacher-live.js') }}?v={{ filemtime(public_path('js/center-teacher-live.js')) }}" defer></script>
@endsection

@section('content')
    <div class="teacher-classes-page teacher-class-detail-page">
        <x-center.page-header
            :title="$class['name']"
            :description="trim(($class['code'] ? $class['code'] . ' · ' : '') . ($class['course_name'] ?: ($class['program_name'] ?: 'Chưa cập nhật môn học')))"
            icon="fa-users"
            :badge="$class['status_label']"
        >
            <x-slot name="actions">
                @if(!empty($todayJoinCard['join_url']))
                    <x-center.teacher-live-session :card="$todayJoinCard" variant="button" />
                @endif
                <a href="{{ route('center.gv.session_evaluations', ['classId' => $class['id']]) }}" class="center-page-header-btn">
                    <i class="fa fa-star-o"></i><span>Đánh giá buổi học</span>
                </a>
                <a href="{{ route('center.gv.attendance') }}" class="center-page-header-btn">
                    <i class="fa fa-check-square-o"></i><span>Điểm danh</span>
                </a>
                <a href="{{ route('center.gv.lophoc') }}" class="center-page-header-btn">
                    <i class="fa fa-arrow-left"></i><span>Danh sách lớp</span>
                </a>
            </x-slot>
        </x-center.page-header>

        @if(!empty($todayJoinCard))
            <x-center.teacher-live-session :card="$todayJoinCard" variant="banner" />
        @endif

        <x-center.stat-cards :items="[
            ['count' => $class['student_count'], 'label' => 'Học viên', 'icon' => 'fa-users', 'type' => 'primary'],
            ['count' => $class['session_count'], 'label' => 'Buổi học', 'icon' => 'fa-calendar', 'type' => 'info'],
            ['count' => $class['completed_session_count'], 'label' => 'Đã hoàn thành', 'icon' => 'fa-check', 'type' => 'success'],
            ['count' => $class['progress'] . '%', 'label' => 'Tiến độ', 'icon' => 'fa-line-chart', 'type' => 'warning'],
        ]" />

        <x-center.filter-bar
            :action="route('center.gv.lophoc.detail', ['id' => $class['id']])"
            id="teacher-class-sessions-filter"
            title="Tìm buổi học theo ngày"
            :search-name="''"
            :reset-url="route('center.gv.lophoc.detail', ['id' => $class['id']])"
            :default-collapsed="empty($filters['date_from']) && empty($filters['date_to'])"
        >
            <x-slot name="fields">
                <x-center.form-date id="teacher-session-date-from" name="date_from" :value="$filters['date_from'] ?? null" label="Từ ngày" data-filter-label="Từ ngày" />
                <x-center.form-date id="teacher-session-date-to" name="date_to" :value="$filters['date_to'] ?? null" label="Đến ngày" data-filter-label="Đến ngày" />
            </x-slot>
        </x-center.filter-bar>

        <div class="teacher-class-detail-layout">
            <div class="teacher-class-detail-main">
            <section class="teacher-class-sessions-card" aria-labelledby="teacher-class-sessions-title">
                <header class="teacher-class-card-header teacher-class-card-header--clickable" id="teacher-sessions-header" role="button" tabindex="0" aria-expanded="{{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($todayJoinCard)) ? 'true' : 'false' }}" style="cursor: pointer; user-select: none; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h2 id="teacher-class-sessions-title" style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa fa-calendar"></i>Các buổi học
                        </h2>
                        <p style="margin: 4px 0 0; color: #64748b; font-size: 12px;">
                            {{ $sessions->where('status_view', '!=', 'cancelled')->count() }} buổi học
                            @if($sessions->where('status_view', 'cancelled')->count())
                                · {{ $sessions->where('status_view', 'cancelled')->count() }} buổi đã hủy
                            @endif
                            <span id="teacher-sessions-hint" style="color: #047857; font-weight: 600; margin-left: 4px;">
                                {{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($todayJoinCard)) ? '(Đang hiển thị - bấm để thu gọn)' : '(Bấm để xem chi tiết các buổi)' }}
                            </span>
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span class="center-label-badge" style="display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 11.5px; font-weight: 700;">
                            {{ $sessions->where('status_view', '!=', 'cancelled')->count() }} buổi
                        </span>
                        <i class="fa fa-chevron-down" id="teacher-sessions-chevron" style="color: #64748b; font-size: 14px; transition: transform 0.25s ease; {{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($todayJoinCard)) ? 'transform: rotate(180deg);' : '' }}"></i>
                    </div>
                </header>

                <div class="teacher-class-sessions-card__body teacher-class-sessions-card__body--scrollable" id="teacher-sessions-body" style="{{ (!empty($filters['date_from']) || !empty($filters['date_to']) || !empty($todayJoinCard)) ? '' : 'display: none;' }}">
                    @forelse($sessions as $session)
                        <article class="teacher-class-session" data-session-date="{{ $session['date_value'] }}">
                            <div class="teacher-class-session__date">
                                <span>{{ $session['weekday'] }}</span>
                                <strong>
                                    <span class="teacher-class-session__date-full">{{ $session['date'] }}</span>
                                    <span class="teacher-class-session__date-short">{{ substr($session['date'], 0, 5) }}</span>
                                </strong>
                            </div>
                            <div class="teacher-class-session__content">
                                <div class="teacher-class-session__title-row">
                                    <h3>Buổi {{ $session['number'] }}: {{ $session['title'] }}</h3>
                                </div>
                                <div class="teacher-class-session__metadata">
                                    <span><i class="fa fa-clock-o"></i>{{ $session['time'] }}</span>
                                    @if($session['is_online'])
                                        <span><i class="fa {{ $session['platform_icon'] }}"></i>{{ $session['platform_label'] }}</span>
                                    @else
                                        <span>Trực tiếp</span>
                                    @endif
                                </div>
                            </div>
                            <div class="teacher-class-session__actions">
                                <span class="teacher-class-session__status teacher-class-session__status--{{ $session['status_badge'] }}">{{ $session['status_label'] }}</span>
                                @if('leave' !== $session['status_badge'] && !empty($session['student_leave_label']))
                                    <span style="background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700" title="{{ $session['student_leave_title'] }}"><i class="fa fa-user-times"></i> {{ $session['student_leave_label'] }}</span>
                                @endif
                                @if(!$session['is_online'])
                                    <span class="teacher-class-session__room">
                                        <i class="fa fa-map-marker"></i>
                                        <span>Phòng học</span>
                                        <strong>{{ $session['room'] ?: 'Chưa cập nhật' }}</strong>
                                    </span>
                                @endif
                                @if($session['join_url'])
                                    <a class="teacher-class-session__action teacher-class-session__action--primary" href="{{ $session['join_url'] }}" target="_blank" rel="noopener">
                                        <i class="fa fa-sign-in"></i>Vào lớp
                                    </a>
                                @elseif($session['join_message'])
                                    <span class="teacher-class-session__message">{{ $session['join_message'] }}</span>
                                @endif
                                @if($session['can_manage_materials'])
                                    <button class="teacher-class-session__action" type="button" data-material-session-id="{{ $session['id'] }}" data-material-session-title="Buổi {{ $session['number'] }} · {{ $session['date'] }}">
                                        <i class="fa fa-folder-open-o"></i>Tài liệu
                                    </button>
                                @endif
                            </div>
                        </article>
                    @empty
                        <x-center.empty-state
                            icon="fa-calendar-o"
                            title="Không có buổi học phù hợp"
                            description="Thử thay đổi khoảng thời gian để xem các buổi học khác."
                            style="display: block; margin: 0; border: 0; border-radius: 0;"
                        />
                    @endforelse
                </div>
            </section>

                @include('trungtam.lophocphan.partials.exam_leaderboard', [
                    'examLeaderboardUrl' => route('center.gv.lophoc.exam_leaderboard', $class['id']),
                    'examLeaderboardCopy' => $examLeaderboardCopy,
                    'examLeaderboardCurrentMasv' => '',
                ])
                @include('trungtam.lophocphan.partials.exam_leaderboard', [
                    'examLeaderboardUrl' => route('center.gv.lophoc.certificate_leaderboard', $class['id']),
                    'examLeaderboardCopy' => $certificateLeaderboardCopy,
                    'examLeaderboardCurrentMasv' => '',
                ])
            </div>

            <aside class="teacher-class-detail-sidebar">
                <section class="teacher-class-info-card" aria-labelledby="teacher-class-overview-title">
                    <header class="teacher-class-card-header">
                        <h2 id="teacher-class-overview-title"><i class="fa fa-info-circle"></i>Thông tin lớp</h2>
                    </header>
                    <div class="teacher-class-info-card__body">
                        <div class="teacher-class-info-card__item">
                            <i class="fa fa-calendar"></i>
                            <div><span>Thời gian học</span><strong>{{ $class['date_range'] }}</strong></div>
                        </div>
                        <div class="teacher-class-info-card__item">
                            <i class="fa fa-user"></i>
                            <div><span>Giảng viên</span><strong>{{ $class['teacher_summary'] }}</strong></div>
                        </div>
                        @if($class['subject_name'])
                            <div class="teacher-class-info-card__item">
                                <i class="fa fa-book"></i>
                                <div><span>Môn học</span><strong>{{ $class['subject_name'] }}</strong></div>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="teacher-class-students-card" aria-labelledby="teacher-class-students-title">
                    <header class="teacher-class-card-header">
                        <h2 id="teacher-class-students-title"><i class="fa fa-users"></i>Học viên ({{ $class['student_count'] }})</h2>
                    </header>
                    <div class="teacher-class-students-card__body">
                        @forelse($students as $student)
                            <div class="teacher-class-student">
                                <span class="teacher-class-student__avatar">{{ mb_strtoupper(mb_substr($student['name'], 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $student['name'] }}</strong>
                                    <span>{{ $student['code'] }}</span>
                                    @if(!empty($student['is_reserved']))
                                        <div style="margin-top:3px;">
                                            <span style="display:inline-block;padding:2px 8px;background:#ede9fe;color:#6d28d9;border:1px solid #c4b5fd;border-radius:4px;font-size:10.5px;font-weight:700">
                                                ⏸ Đang bảo lưu ({{ $student['reservation_period'] }})
                                            </span>
                                        </div>
                                    @endif
                                    @if($student['email'])
                                        <small>{{ $student['email'] }}</small>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <x-center.empty-state
                                icon="fa-user-o"
                                title="Chưa có học viên"
                                description="Danh sách học viên sẽ hiển thị tại đây."
                                style="display: block; margin: 0; border: 0; border-radius: 0;"
                            />
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>

        <section id="teacher-material-panel" class="teacher-class-material-card" aria-live="polite" hidden>
            <header class="teacher-class-card-header">
                <h2 id="teacher-material-title"><i class="fa fa-folder-open-o"></i>Tài liệu buổi học</h2>
                <button id="teacher-material-close" class="teacher-class-session__action" type="button">Đóng</button>
            </header>
            @include('trungtam.classroom.partials.material_manager', [
                'workspaceSessionId' => '',
                'workspaceBaseTemplate' => $workspaceBaseTemplate,
                'workspaceCanManage' => true,
                'workspaceCanPresent' => false,
                'workspaceTheme' => 'teacher',
            ])
        </section>
    </div>

    <div id="teacher-class-toast" class="teacher-class-toast" role="status" aria-live="polite" aria-atomic="true" hidden>
        <i class="fa fa-check-circle" aria-hidden="true"></i>
        <span></span>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/classroom-workspace.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const panel = document.getElementById('teacher-material-panel');
            const title = document.getElementById('teacher-material-title');
            const closeButton = document.getElementById('teacher-material-close');
            const managerRoot = panel?.querySelector('[data-classroom-material-manager]');
            const toast = document.getElementById('teacher-class-toast');
            let pendingSuccessMessage = '';
            let pendingSuccessTimer;
            let toastTimer;

            const syncMaterialSourceControl = () => {
                const sourceControl = managerRoot?.querySelector('.cwm-source');
                const sources = managerRoot?.classroomMaterialManager?.sources;

                if (!sourceControl || !sources) {
                    return;
                }

                const hasSources = (sources.documents?.length || 0) + (sources.homeworks?.length || 0) > 0;

                if (!hasSources) {
                    sourceControl.remove();
                    return;
                }

                const label = 'Chọn từ học liệu của lớp';
                sourceControl.querySelector('select')?.setAttribute('aria-label', label);
                sourceControl.querySelector('.center-form-select__button span').textContent = label;
                sourceControl.querySelector('.center-form-select__button')?.setAttribute('aria-label', label);
                sourceControl.querySelector('option[value=""]').textContent = label;

                const defaultOption = sourceControl.querySelector('.center-form-select__option[data-value=""]');
                defaultOption.textContent = label;
                defaultOption.setAttribute('title', label);
            };

            const sourceControlObserver = managerRoot
                ? new MutationObserver(syncMaterialSourceControl)
                : null;

            sourceControlObserver?.observe(managerRoot, { childList: true });

            const showToast = (message) => {
                if (!toast) {
                    return;
                }

                toast.querySelector('span').textContent = message;
                toast.hidden = false;
                window.requestAnimationFrame(() => toast.classList.add('is-visible'));
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(() => {
                    toast.classList.remove('is-visible');
                    window.setTimeout(() => {
                        toast.hidden = true;
                    }, 180);
                }, 3600);
            };

            managerRoot?.addEventListener('change', (event) => {
                const target = event.target;

                if (target.matches('[data-workspace-upload]') && target.files?.length) {
                    pendingSuccessMessage = 'Đã tải tệp lên thành công.';
                } else if (target.matches('[data-workspace-source]') && target.value) {
                    pendingSuccessMessage = 'Đã gắn học liệu vào buổi học.';
                } else {
                    return;
                }

                window.clearTimeout(pendingSuccessTimer);
                pendingSuccessTimer = window.setTimeout(() => {
                    pendingSuccessMessage = '';
                }, 10000);
            }, true);

            managerRoot?.addEventListener('workspace:updated', () => {
                if (!pendingSuccessMessage) {
                    return;
                }

                showToast(pendingSuccessMessage);
                pendingSuccessMessage = '';
                window.clearTimeout(pendingSuccessTimer);
            });

            window.initializeClassroomMaterialManagers?.();

            document.querySelectorAll('[data-material-session-id]').forEach((button) => {
                button.addEventListener('click', () => {
                    const session = button.closest('.teacher-class-session');

                    if (!session) {
                        return;
                    }

                    session.insertAdjacentElement('afterend', panel);
                    panel.hidden = false;
                    title.textContent = `Tài liệu ${button.dataset.materialSessionTitle}`;
                    managerRoot?.classroomMaterialManager?.setSession(button.dataset.materialSessionId);
                    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            closeButton.addEventListener('click', () => {
                panel.hidden = true;
            });

            const sessionsHeader = document.getElementById('teacher-sessions-header');
            const sessionsBody = document.getElementById('teacher-sessions-body');
            const sessionsChevron = document.getElementById('teacher-sessions-chevron');
            const sessionsHint = document.getElementById('teacher-sessions-hint');

            if (sessionsHeader && sessionsBody) {
                sessionsHeader.addEventListener('click', () => {
                    const isHidden = sessionsBody.style.display === 'none';
                    sessionsBody.style.display = isHidden ? 'block' : 'none';
                    sessionsHeader.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    if (sessionsChevron) {
                        sessionsChevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
                    }
                    if (sessionsHint) {
                        sessionsHint.textContent = isHidden
                            ? '(Đang hiển thị - bấm để thu gọn)'
                            : '(Bấm để xem chi tiết các buổi)';
                    }
                });

                sessionsHeader.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        sessionsHeader.click();
                    }
                });
            }
        });
    </script>
@endsection
