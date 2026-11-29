@extends('trungtam.center_gv_master')

@section('page_title', 'Lớp học trực tuyến')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher-classes.css') }}?v=20261021.8">
    <link rel="stylesheet" href="{{ asset('css/teacher-online-classes.css') }}?v=20261021.8">
@endsection

@section('content')
    <div class="teacher-classes-page">
        <x-center.page-header
            title="Lớp học trực tuyến"
            description="Kiểm tra và truy cập nhanh các lớp học trực tuyến của bạn trong ngày."
            icon="fa-video-camera"
        >
            <x-slot name="actions">
                <a href="{{ route('center.gv.tkb_tuan') }}" class="center-page-header-btn">
                    <i class="fa fa-calendar"></i><span>Lịch giảng dạy</span>
                </a>
            </x-slot>
        </x-center.page-header>

        <div class="teacher-view-tabs">
            <a href="{{ route('center.gv.lophoc') }}" class="teacher-view-tab">
                <i class="fa fa-users"></i> Tất cả lớp đang dạy
            </a>
            <a href="{{ route('center.gv.lophoc_online') }}" class="teacher-view-tab active">
                <i class="fa fa-video-camera"></i> Lớp học trực tuyến
            </a>
        </div>

        <div class="teacher-online-date-shortcuts">
            <span class="teacher-online-shortcuts-label"><i class="fa fa-bolt"></i> Chọn nhanh ngày:</span>
            <div class="teacher-online-shortcuts-pills">
                <a href="{{ route('center.gv.lophoc_online', array_filter(array_merge($filters, ['date' => $todayIso]))) }}"
                   class="teacher-online-shortcut-btn {{ $activeDatePreset === 'today' ? 'active' : '' }}"
                   data-date-value="{{ $todayIso }}" data-date-display="{{ $todayDisplay }}"
                   title="Xem các lớp học trực tuyến hôm nay">
                    <i class="fa fa-calendar-check-o"></i> Hôm nay ({{ $todayDisplay }})
                </a>
                <a href="{{ route('center.gv.lophoc_online', array_filter(array_merge($filters, ['date' => $tomorrowIso]))) }}"
                   class="teacher-online-shortcut-btn {{ $activeDatePreset === 'tomorrow' ? 'active' : '' }}"
                   data-date-value="{{ $tomorrowIso }}" data-date-display="{{ $tomorrowDisplay }}"
                   title="Xem các lớp học trực tuyến ngày mai">
                    <i class="fa fa-calendar-plus-o"></i> Ngày mai ({{ $tomorrowDisplay }})
                </a>
                <a href="{{ route('center.gv.lophoc_online', array_filter(array_merge($filters, ['date' => 'all']))) }}"
                   class="teacher-online-shortcut-btn {{ $activeDatePreset === 'all' ? 'active' : '' }}"
                   data-date-value="" data-date-display=""
                   title="Xem tất cả các lớp học trực tuyến">
                    <i class="fa fa-calendar"></i> Tất cả
                </a>
            </div>
        </div>

        <x-center.filter-bar
            :action="route('center.gv.lophoc_online')"
            id="teacher-online-classes-filter"
            title="Bộ lọc"
            search-name="search"
            search-label="Tìm lớp hoặc môn học"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tên lớp, mã lớp, môn học..."
            :reset-url="route('center.gv.lophoc_online')"
            :default-collapsed="false"
        >
            <x-slot name="fields">
                <div class="teacher-online-filter-field teacher-online-filter-student" style="flex: 1.5 1 290px !important; min-width: 230px !important; max-width: 380px !important;">
                    <label class="center-filter-label" for="filter-student">Học viên</label>
                    <input
                        type="text"
                        id="filter-student"
                        name="student"
                        value="{{ $filters['student'] ?? '' }}"
                        placeholder="Tên hoặc mã SV..."
                        class="center-filter-search-input"
                        style="padding-left: 12px !important; height: 38px !important; width: 100% !important;"
                    >
                </div>

                <div class="teacher-online-filter-field teacher-online-filter-date" style="flex: 0 1 170px !important; min-width: 150px !important; max-width: 190px !important;">
                    <label class="center-filter-label" for="teacher-online-date_visible">Ngày học</label>
                    <x-center.form-date
                        id="teacher-online-date"
                        name="date"
                        :value="$filters['date'] ?? ''"
                        label="Ngày học"
                        title="Ngày học"
                    />
                </div>

                <div class="teacher-online-filter-field teacher-online-filter-status" style="flex: 1.1 1 210px !important; min-width: 200px !important; max-width: 250px !important;">
                    <x-center.form-select
                        id="teacher-online-status"
                        name="status"
                        :options="$statusOptions"
                        :selected="(string) ($filters['status'] ?? 'all')"
                        :show-placeholder="false"
                        label="Trạng thái"
                    />
                </div>
            </x-slot>

            <x-slot name="actions">
                <button type="submit" class="center-filter-btn-submit">
                    <i class="fa fa-filter"></i> Lọc
                </button>
                <a href="{{ route('center.gv.lophoc_online') }}" class="center-filter-btn-reset">
                    <i class="fa fa-refresh"></i> Đặt lại
                </a>
            </x-slot>
        </x-center.filter-bar>

        @if($sessions->isEmpty())
            <x-center.empty-state
                icon="fa-video-camera"
                :title="$activeDatePreset === 'today' ? 'Hôm nay bạn không có lớp học trực tuyến nào' : 'Không có lớp học trực tuyến nào'"
                :description="$activeDatePreset === 'today' ? 'Bạn có thể chọn xem Ngày mai hoặc Tất cả để kiểm tra lịch các ngày khác.' : 'Thử thay đổi ngày học hoặc từ khóa tìm kiếm để xem các lớp trực tuyến khác.'"
                style="display: block;"
            />
        @else
            <section class="teacher-classes-list" aria-labelledby="teacher-classes-list-title">
                <header class="teacher-classes-list__header">
                    <div>
                        <h2 id="teacher-classes-list-title">Danh sách lớp học trực tuyến</h2>
                        <p>{{ $totalCount }} lớp học trực tuyến theo bộ lọc</p>
                    </div>
                </header>

                <div class="teacher-classes-list__body">
                    @foreach($sessions as $session)
                        <article class="teacher-class-row">
                            <div class="teacher-class-row__heading">
                                <div class="teacher-class-row__identity">
                                    <span class="teacher-class-row__icon"><i class="fa fa-video-camera"></i></span>
                                    <div>
                                        <h3>
                                            <a href="{{ route('center.gv.lophoc.detail', ['id' => $session['class_id']]) }}" title="{{ $session['class_name'] }}">
                                                {{ $session['class_name'] }}
                                            </a>
                                        </h3>
                                        <div class="teacher-class-row__tags">
                                            @if($session['class_code'])
                                                <span class="teacher-class-row__code">{{ $session['class_code'] }}</span>
                                            @endif
                                            @if(!empty($session['is_today']))
                                                <span class="teacher-class-row__badge-today">
                                                    <i class="fa fa-calendar-check-o"></i> Hôm nay
                                                </span>
                                            @endif
                                            <span class="teacher-class-row__status teacher-class-row__status--{{ $session['status_badge'] }}">
                                                {{ $session['status_label'] }}
                                            </span>
                                            @if(!empty($session['leave_count']))
                                                <span class="teacher-class-row__status" style="background:#fee2e2;color:#b91c1c" title="{{ $session['leave_title'] }}">
                                                    <i class="fa fa-user-times"></i> {{ $session['leave_label'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="teacher-class-row__heading-actions">
                                    <a class="teacher-class-row__detail-link" href="{{ route('center.gv.lophoc.detail', ['id' => $session['class_id']]) }}" aria-label="Xem chi tiết lớp {{ $session['class_name'] }}" title="Xem chi tiết lớp">
                                        Chi tiết <i class="fa fa-angle-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="teacher-class-row__content">
                                <div class="teacher-class-row__metadata teacher-class-row__metadata--single-col">
                                    {{-- Dòng 1: Học viên --}}
                                    <div class="teacher-class-row__students-line" data-student-list>
                                        <div class="teacher-class-row__meta-item">
                                            <i class="fa fa-user"></i>
                                            <strong>Học viên:</strong>
                                            @if($session['student_count'] > 1)
                                                <span
                                                    class="teacher-class-row__students-hover-toggle"
                                                    data-toggle-students
                                                    title="Nhấn vào để hiện tất cả"
                                                >
                                                    <span class="student-summary-text">
                                                        {{ $session['student_count'] }} học viên ({{ $session['first_student'] }}...)
                                                    </span>
                                                    <span class="student-hover-note">
                                                        <i class="fa fa-chevron-down"></i> <span class="hover-note-text">Nhấn vào để hiện tất cả</span>
                                                    </span>
                                                </span>
                                            @else
                                                <span>{{ $session['first_student'] ?: 'Chưa có học viên' }}</span>
                                            @endif
                                        </div>
                                        @if($session['student_count'] > 1)
                                            <div class="teacher-class-row__student-list" id="students-list-{{ $session['id'] }}" hidden>
                                                @foreach($session['students'] as $student)
                                                    <span class="teacher-class-row__student">
                                                        <span class="teacher-class-row__student-code">{{ explode(' ', $student)[0] }}</span>
                                                        <span>{{ $student }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Dòng 2: Giảng viên --}}
                                    <div class="teacher-class-row__meta-item">
                                        <i class="fa fa-graduation-cap"></i>
                                        <strong>Giáo viên:</strong>
                                        <span>{{ $session['teacher_code'] ? $session['teacher_code'] . '_' : '' }}{{ $session['teacher_name'] }}</span>
                                    </div>

                                    {{-- Dòng 3: Thời gian lớp học --}}
                                    <div class="teacher-class-row__meta-item">
                                        <i class="fa fa-calendar"></i>
                                        <strong>Thời gian:</strong>
                                        <span class="teacher-class-row__time-val">
                                            <strong>{{ $session['date_range'] }}</strong>
                                            @if(!empty($session['total_sessions_in_filter']) && $session['total_sessions_in_filter'] > 1)
                                                <span class="teacher-class-row__session-count" style="margin-left: 6px; padding: 2px 8px; background: #e0f2fe; color: #0284c7; border-radius: 999px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Lớp có {{ $session['total_sessions_in_filter'] }} buổi học trực tuyến trong kỳ lọc này">
                                                    <i class="fa fa-list-ol"></i> {{ $session['total_sessions_in_filter'] }} buổi
                                                </span>
                                            @endif
                                        </span>
                                    </div>

                                    {{-- Dòng 4: Buổi tiếp theo (chỉ hiện cho item có lịch học hôm nay) --}}
                                    @if((!empty($session['is_today']) || !empty($session['is_leave_cancelled'])) && !empty($session['next_session']))
                                        <div class="teacher-class-row__meta-item">
                                            <i class="fa fa-calendar-check-o"></i>
                                            <strong>Buổi tiếp theo:</strong>
                                            <span class="teacher-class-row__time-val">
                                                <strong>{{ $session['next_session']['time'] }}</strong> ngày {{ $session['next_session']['date'] }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="teacher-class-row__upcoming">
                                    <span class="teacher-class-row__upcoming-label">
                                        <i class="fa fa-calendar-check-o"></i>
                                        @if(!empty($session['is_leave_cancelled']))
                                            Buổi trực tuyến đã báo nghỉ
                                        @elseif($session['is_live'])
                                            Buổi trực tuyến đang diễn ra
                                        @elseif(!empty($session['is_today']))
                                            Buổi trực tuyến hôm nay
                                        @else
                                            Buổi trực tuyến tiếp theo
                                        @endif
                                    </span>
                                    <strong>Live class - #{{ $session['id'] }}</strong>
                                    <span style="{{ !empty($session['is_leave_cancelled']) ? 'text-decoration:line-through;color:#94a3b8' : '' }}"><i class="fa fa-clock-o"></i> {{ $session['time_range_formatted'] ?? ($session['gio_bat_dau'] . ' - ' . $session['gio_ket_thuc']) }} ({{ $session['date_formatted'] }})</span>
                                    @if(!empty($session['is_leave_cancelled']))
                                    <span style="color:#b91c1c;font-weight:600"><i class="fa fa-ban"></i> Buổi học này không diễn ra</span>
                                    @else
                                    <span class="teacher-online-platform-info" style="color: {{ $session['platform_color'] ?? '#2563eb' }}; background: {{ $session['platform_bg'] ?? '#eff6ff' }};">
                                        <i class="fa {{ $session['platform_icon'] }}"></i>
                                        <span>{{ $session['platform_label'] }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <footer class="teacher-class-row__footer">
                                <div class="teacher-class-row__material-select-wrap">
                                    <label for="material-select-{{ $session['id'] }}">
                                        <i class="fa fa-file-text-o"></i> Tài liệu:
                                    </label>
                                    <x-center.searchable-select
                                        id="material-select-{{ $session['id'] }}"
                                        name="material_id_{{ $session['id'] }}"
                                        placeholder="Chọn tài liệu"
                                        search-placeholder="Tìm tài liệu..."
                                        :options="$session['material_options']"
                                        :selected="(string)($session['selected_material_id'] ?? '')"
                                        class="online-material-searchable-select"
                                    />
                                    <span class="online-save-feedback" id="save-status-{{ $session['id'] }}"></span>
                                </div>

                                <div class="teacher-class-row__footer-actions">
                                    @if(!empty($session['can_join']))
                                        <form
                                            id="join-form-{{ $session['id'] }}"
                                            action="{{ route('center.gv.lophoc_online.join', ['sessionId' => $session['id']]) }}"
                                            method="POST"
                                            target="_blank"
                                            class="teacher-class-row__join-form"
                                            style="margin: 0;"
                                        >
                                            @csrf
                                            <input
                                                type="hidden"
                                                name="material_id"
                                                id="input-material-{{ $session['id'] }}"
                                                value="{{ $session['selected_material_id'] ?? '' }}"
                                            >
                                            <button
                                                type="submit"
                                                class="teacher-class-row__join"
                                                data-session-id="{{ $session['id'] }}"
                                                data-has-link="{{ $session['has_link'] ? '1' : '0' }}"
                                                data-is-ended="0"
                                                style="cursor: pointer; border: none;"
                                            >
                                                <i class="fa fa-sign-in"></i> Vào lớp
                                            </button>
                                        </form>
                                    @elseif(!empty($session['is_not_open_yet']))
                                        <button
                                            type="button"
                                            class="teacher-class-row__join teacher-class-row__join--upcoming"
                                            data-not-open="1"
                                            data-open-message="{{ $session['open_message'] }}"
                                            title="{{ $session['open_message'] }}"
                                            style="cursor: pointer; border: none;"
                                        >
                                            <i class="fa fa-clock-o"></i> Chưa đến giờ
                                        </button>
                                    @elseif(!empty($session['is_ended']))
                                        <button
                                            type="button"
                                            class="teacher-class-row__join teacher-class-row__join--ended"
                                            disabled
                                            style="border: none;"
                                        >
                                            <i class="fa fa-check-circle-o"></i> Đã kết thúc
                                        </button>
                                    @elseif(!empty($session['is_cancelled']))
                                        <button
                                            type="button"
                                            class="teacher-class-row__join teacher-class-row__join--ended"
                                            disabled
                                            style="border: none;"
                                        >
                                            <i class="fa fa-ban"></i> {{ !empty($session['is_leave_cancelled']) ? 'Đã báo nghỉ' : 'Đã hủy' }}
                                        </button>
                                    @endif

                                    <a class="teacher-class-row__attendance" href="{{ route('center.gv.attendance', ['class_id' => $session['class_id'], 'date' => $session['ngay_hoc']]) }}">
                                        <i class="fa fa-check-square-o"></i> Điểm danh
                                    </a>
                                </div>
                            </footer>
                            <details class="teacher-session-materials" data-teacher-materials="{{ $session['id'] }}" style="margin:0 16px 16px;padding:12px;border:1px solid #e2e8f0;border-radius:10px;background:#fff">
                                <summary style="cursor:pointer;font-size:12px;font-weight:600;color:#475569"><i class="fa fa-paperclip"></i> Tài liệu đính kèm buổi học</summary>
                                <div style="margin-top:12px">
                                    @include('trungtam.classroom.partials.material_manager', [
                                        'workspaceSessionId' => '',
                                        'workspaceBaseTemplate' => '/gv/center/classroom/{sessionId}/workspace',
                                        'workspaceCanManage' => true,
                                        'workspaceCanPresent' => false,
                                        'workspaceCanSetPrimary' => false,
                                        'workspaceTheme' => 'teacher',
                                    ])
                                </div>
                            </details>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@section('scripts')
<script>
(function() {
    // 0. Quick Date Shortcuts Handler
    var filterForm = document.getElementById('teacher-online-classes-filter');
    var shortcutBtns = document.querySelectorAll('.teacher-online-shortcut-btn');
    shortcutBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var dateVal = this.getAttribute('data-date-value') || '';
            var dateDisplay = this.getAttribute('data-date-display') || '';
            var hiddenInput = document.getElementById('teacher-online-date');
            var visibleInput = document.getElementById('teacher-online-date_visible');

            if (hiddenInput) {
                hiddenInput.value = dateVal;
            }
            if (visibleInput) {
                visibleInput.value = dateDisplay;
            }

            if (filterForm) {
                filterForm.submit();
            } else {
                window.location.href = this.getAttribute('href');
            }
        });
    });

    // 1. Student List Toggle and Hover Note
    document.addEventListener('click', function(event) {
        var trigger = event.target.closest('[data-toggle-students]');
        if (!trigger) {
            return;
        }

        var container = trigger.closest('[data-student-list]');
        if (!container) {
            return;
        }

        var list = container.querySelector('.teacher-class-row__student-list');
        if (!list) {
            return;
        }

        var isExpanded = trigger.getAttribute('data-expanded') === 'true';
        var nextExpanded = !isExpanded;

        list.hidden = isExpanded;
        trigger.setAttribute('data-expanded', String(nextExpanded));

        var newTitle = nextExpanded ? 'Nhấn vào để thu gọn' : 'Nhấn vào để hiện tất cả';
        trigger.setAttribute('title', newTitle);

        var noteText = trigger.querySelector('.hover-note-text');
        if (noteText) {
            noteText.textContent = newTitle;
        }

        var icon = trigger.querySelector('.student-hover-note i');
        if (icon) {
            icon.className = nextExpanded ? 'fa fa-chevron-up' : 'fa fa-chevron-down';
        }
    });

    // 2. Join Session Validation (Prevent new tab if session ended or has no link)
    function canJoinSession(sessionId, btn) {
        var isEnded = btn && btn.getAttribute('data-is-ended') === '1';
        var hasLink = btn && btn.getAttribute('data-has-link') === '1';

        if (isEnded) {
            showJoinNotice('Buổi học đã kết thúc. Không thể vào lớp.', true);
            return false;
        }

        if (!hasLink) {
            showJoinNotice('Buổi học chưa có đường dẫn hoặc phòng học trực tuyến.', true);
            return false;
        }

        return true;
    }

    function showJoinNotice(message, isError) {
        var alertEl = document.getElementById('online-join-alert');
        if (!alertEl) {
            alertEl = document.createElement('div');
            alertEl.id = 'online-join-alert';
            var page = document.querySelector('.teacher-classes-page');
            if (page) {
                page.insertBefore(alertEl, page.children[1] || page.firstChild);
            }
        }
        var alertClass = isError ? 'ctr-alert ctr-alert-error' : 'ctr-alert ctr-alert-info';
        var iconClass = isError ? 'fa fa-exclamation-circle' : 'fa fa-info-circle';
        var bg = isError ? '#fef2f2' : '#eff6ff';
        var border = isError ? '#f87171' : '#60a5fa';
        var color = isError ? '#b91c1c' : '#1d4ed8';

        alertEl.className = alertClass;
        alertEl.style.cssText = 'margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;border-radius:10px;padding:12px 16px;background:' + bg + ';border:1px solid ' + border + ';color:' + color + ';font-weight:500;';
        alertEl.innerHTML = '<div style="display:flex;align-items:center;gap:8px;">' +
            '<i class="' + iconClass + '" style="font-size:16px;"></i>' +
            '<span>' + message + '</span>' +
            '</div>' +
            '<button type="button" style="background:none;border:none;cursor:pointer;color:inherit;font-size:18px;line-height:1;padding:0 4px;" onclick="this.closest(\'#online-join-alert\').remove()">&times;</button>';

        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Join Button in Footer
    document.addEventListener('click', function(e) {
        var footerBtn = e.target.closest('.teacher-class-row__join');
        if (!footerBtn) return;

        if (footerBtn.getAttribute('data-not-open') === '1') {
            e.preventDefault();
            e.stopPropagation();
            var msg = footerBtn.getAttribute('data-open-message') || 'Buổi học chưa đến giờ mở (mở trước giờ học 15 phút).';
            showJoinNotice(msg, false);
            return;
        }

        var sessionId = footerBtn.getAttribute('data-session-id');
        if (!canJoinSession(sessionId, footerBtn)) {
            e.preventDefault();
            e.stopPropagation();
            return;
        }
    });

    // Join Form Submit Fallback
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form || !form.id || !form.id.startsWith('join-form-')) return;

        var sessionId = form.id.replace('join-form-', '');
        var btn = form.querySelector('button[type="submit"]');

        if (!canJoinSession(sessionId, btn)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    });

    // 3. Material Auto-Save via AJAX
    var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

    document.addEventListener('change', function(e) {
        var select = e.target;
        if (!select || !select.id || !select.id.startsWith('material-select-')) {
            return;
        }

        var sessionId = select.id.replace('material-select-', '');
        var materialId = select.value;
        var feedback = document.getElementById('save-status-' + sessionId);
        var hiddenInput = document.getElementById('input-material-' + sessionId);

        if (hiddenInput) {
            hiddenInput.value = materialId;
        }

        if (feedback) {
            feedback.innerHTML = '<span style="color:#0284c7;"><i class="fa fa-spinner fa-spin"></i> Đang lưu...</span>';
        }

        var url = "{{ route('center.gv.lophoc_online.select_material', ['sessionId' => 0]) }}".replace('/0/', '/' + sessionId + '/');

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ material_id: materialId })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.ok) {
                if (feedback) {
                    feedback.innerHTML = '<span style="color:#16a34a;"><i class="fa fa-check"></i> ' + (materialId ? 'Đã lưu tài liệu' : 'Đã bỏ chọn') + '</span>';
                    setTimeout(function() {
                        if (feedback) feedback.innerHTML = '';
                    }, 2500);
                }
            } else {
                if (feedback) {
                    feedback.innerHTML = '<span style="color:#dc2626;"><i class="fa fa-exclamation-circle"></i> ' + (data.message || 'Lỗi lưu tài liệu') + '</span>';
                }
            }
        })
        .catch(function() {
            if (feedback) {
                feedback.innerHTML = '<span style="color:#dc2626;"><i class="fa fa-exclamation-circle"></i> Lỗi kết nối</span>';
            }
        });
    });
})();
</script>
<script src="{{ asset('js/classroom-workspace.js') }}"></script>
<script>
document.querySelectorAll('[data-teacher-materials]').forEach(details => {
    details.addEventListener('toggle', () => {
        if (!details.open) return;
        window.initializeClassroomMaterialManagers(details);
        const root = details.querySelector('[data-classroom-material-manager]');
        if (!root.dataset.sessionId) root.classroomMaterialManager.setSession(details.dataset.teacherMaterials);
    });
});
</script>
@endsection
