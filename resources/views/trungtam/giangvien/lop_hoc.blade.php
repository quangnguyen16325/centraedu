@extends('trungtam.center_gv_master')

@section('page_title', 'Lớp học của tôi')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher-classes.css') }}?v=20261021.8">
@endsection

@section('content')
    @php
        $statusOptions = collect($statusLabels)
            ->map(fn (string $label, string $value): array => ['value' => $value, 'label' => $label])
            ->prepend(['value' => $statusAllValue, 'label' => 'Tất cả trạng thái'])
            ->values()
            ->all();
        $sortOptions = [
            ['value' => $sortNextSessionValue, 'label' => 'Buổi học gần nhất'],
            ['value' => $sortClassNameValue, 'label' => 'Tên lớp'],
        ];
    @endphp

    <div class="teacher-classes-page">
        <x-center.page-header
            title="Lớp học được phân công"
            description="Theo dõi các lớp, học viên và buổi học sắp tới của bạn."
            icon="fa-users"
        >
            <x-slot name="actions">
                <a href="{{ route('center.gv.tkb_tuan') }}" class="center-page-header-btn">
                    <i class="fa fa-calendar"></i><span>Lịch giảng dạy</span>
                </a>
            </x-slot>
        </x-center.page-header>

        <div class="teacher-view-tabs">
            <a href="{{ route('center.gv.lophoc') }}" class="teacher-view-tab active">
                <i class="fa fa-users"></i> Tất cả lớp đang dạy
            </a>
            <a href="{{ route('center.gv.lophoc_online') }}" class="teacher-view-tab">
                <i class="fa fa-video-camera"></i> Lớp học trực tuyến
            </a>
        </div>

        <x-center.filter-bar
            :action="route('center.gv.lophoc')"
            id="teacher-classes-filter"
            title="Tìm lớp học"
            search-name="search"
            search-label="Tìm lớp hoặc môn học"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tên lớp, mã lớp, khóa học..."
            :reset-url="route('center.gv.lophoc')"
            :default-collapsed="empty($filters['search']) && ($filters['status'] ?? $statusAllValue) === $statusAllValue && empty($filters['date_from']) && empty($filters['date_to'])"
        >
            <x-slot name="fields">
                <x-center.form-select
                    id="teacher-class-status"
                    name="status"
                    :options="$statusOptions"
                    :selected="(string) ($filters['status'] ?? $statusAllValue)"
                    :show-placeholder="false"
                    label="Trạng thái lớp"
                />
                <x-center.form-date id="teacher-class-date-from" name="date_from" :value="$filters['date_from'] ?? null" label="Từ ngày" data-filter-label="Từ ngày" />
                <x-center.form-date id="teacher-class-date-to" name="date_to" :value="$filters['date_to'] ?? null" label="Đến ngày" data-filter-label="Đến ngày" />
                <x-center.form-select
                    id="teacher-class-sort"
                    name="sort"
                    :options="$sortOptions"
                    :selected="(string) ($filters['sort'] ?? $sortNextSessionValue)"
                    :show-placeholder="false"
                    label="Sắp xếp"
                />
            </x-slot>
        </x-center.filter-bar>

        @if($classes->isEmpty())
            <x-center.empty-state
                icon="fa-folder-open-o"
                title="Chưa có lớp học phù hợp"
                description="Thử thay đổi từ khóa hoặc điều kiện lọc để tìm lớp được phân công."
                style="display: block;"
            />
        @else
            <section class="teacher-classes-list" aria-labelledby="teacher-classes-list-title">
                <header class="teacher-classes-list__header">
                    <div>
                        <h2 id="teacher-classes-list-title">Danh sách lớp</h2>
                        <p>Các lớp được phân công cho bạn</p>
                    </div>
                </header>

                <div class="teacher-classes-list__body">
                    @foreach($classes as $class)
                        <article class="teacher-class-row">
                            <div class="teacher-class-row__heading">
                                <div class="teacher-class-row__identity">
                                    <span class="teacher-class-row__icon"><i class="fa fa-users"></i></span>
                                    <div>
                                        <h3><a href="{{ route('center.gv.lophoc.detail', ['id' => $class['id']]) }}" title="{{ $class['name'] }}">{{ $class['name'] }}</a></h3>
                                        <div class="teacher-class-row__tags">
                                            @if($class['code'])
                                                <span class="teacher-class-row__code">{{ $class['code'] }}</span>
                                            @endif
                                            @if(!empty($class['is_today']))
                                                <span class="teacher-class-row__badge-today">
                                                    <i class="fa fa-calendar-check-o"></i> Hôm nay
                                                </span>
                                            @endif
                                            <span class="teacher-class-row__status teacher-class-row__status--{{ $class['status'] }}">{{ $class['status_label'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <a class="teacher-class-row__detail-link" href="{{ route('center.gv.lophoc.detail', ['id' => $class['id']]) }}" aria-label="Xem chi tiết lớp {{ $class['name'] }}" title="Xem chi tiết lớp">
                                    Chi tiết <i class="fa fa-angle-right"></i>
                                </a>
                            </div>

                            <div class="teacher-class-row__content{{ !$class['show_upcoming'] ? ' teacher-class-row__content--completed' : '' }}">
                                <div class="teacher-class-row__metadata">
                                    <div class="teacher-class-row__metadata-column">
                                        <span class="teacher-class-row__meta-item">
                                            <i class="fa fa-book"></i>
                                            {{ $class['program_name'] ?: ($class['course_name'] ?: '—') }}
                                        </span>
                                        <span class="teacher-class-row__meta-item">
                                            <i class="fa fa-calendar"></i>
                                            <strong>{{ $class['date_range'] }}</strong>
                                        </span>
                                    </div>
                                    <div class="teacher-class-row__metadata-column">
                                        <span class="teacher-class-row__meta-item">
                                            <i class="fa fa-graduation-cap"></i>
                                            {{ $class['teacher_summary'] ?: 'Chưa có giáo viên' }}
                                        </span>
                                        <div class="teacher-class-row__students" data-student-list>
                                            <span class="teacher-class-row__meta-item teacher-class-row__student-summary">
                                                <i class="fa fa-users"></i>
                                                <span>{{ $class['student_count'] }} học viên: {{ collect($class['students'])->take(3)->map(fn ($student) => $student['code'] . ' ' . $student['name'])->implode(', ') }}@if(count($class['students']) > 3), ...@endif</span>
                                                @if(count($class['students']) > 3)
                                                    <button type="button" class="teacher-class-row__students-toggle" data-toggle-students aria-expanded="false">
                                                        Xem tất cả
                                                    </button>
                                                @endif
                                            </span>
                                            @if(count($class['students']) > 3)
                                                <div class="teacher-class-row__student-list" hidden>
                                                    @foreach($class['students'] as $student)
                                                        <span class="teacher-class-row__student">
                                                            <span class="teacher-class-row__student-code">{{ $student['code'] }}</span>
                                                            <span>{{ $student['name'] }}</span>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($class['show_upcoming'])
                                    <div class="teacher-class-row__upcoming">
                                        @if($class['session_summary'])
                                            <span class="teacher-class-row__upcoming-label">
                                                <i class="fa fa-calendar-check-o"></i>
                                                {{ $class['session_summary']['header_label'] ?? $class['session_summary']['label'] }}
                                            </span>
                                            <strong>{{ $class['session_summary']['title'] ?? $class['session_summary']['label'] }}</strong>
                                            <span>{{ $class['session_summary']['date_time'] }}</span>
                                            <span>
                                                <i class="fa {{ $class['session_summary']['mode_icon'] }}"></i>
                                                {{ $class['session_summary']['platform_label'] }}
                                                @if($class['session_summary']['room'])
                                                    · {{ $class['session_summary']['room'] }}
                                                @endif
                                            </span>
                                        @else
                                            <span class="teacher-class-row__upcoming-label"><i class="fa fa-calendar-o"></i>Buổi học tiếp theo</span>
                                            <strong>Chưa có buổi học sắp tới</strong>
                                            <span>Lịch sẽ hiển thị sau khi được cấu hình.</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            @if($class['show_upcoming'])
                                <footer class="teacher-class-row__footer">
                                    @if(!empty($class['is_online']))
                                        @if(!empty($class['online_session']))
                                            @php $os = $class['online_session']; @endphp
                                            @if(!empty($os['can_join']))
                                                <form
                                                    id="join-form-{{ $os['id'] }}"
                                                    action="{{ route('center.gv.lophoc_online.join', ['sessionId' => $os['id']]) }}"
                                                    method="POST"
                                                    target="_blank"
                                                    style="margin: 0; display: inline-flex;"
                                                >
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="teacher-class-row__join"
                                                        data-session-id="{{ $os['id'] }}"
                                                        data-has-link="{{ $os['has_link'] ? '1' : '0' }}"
                                                        data-is-ended="0"
                                                        style="cursor: pointer; border: none;"
                                                    >
                                                        <i class="fa fa-sign-in"></i> Vào lớp
                                                    </button>
                                                </form>
                                            @elseif(!empty($os['is_not_open_yet']))
                                                <button
                                                    type="button"
                                                    class="teacher-class-row__join teacher-class-row__join--upcoming"
                                                    data-not-open="1"
                                                    data-open-message="{{ $os['open_message'] }}"
                                                    title="{{ $os['open_message'] }}"
                                                    style="cursor: pointer; border: none;"
                                                >
                                                    <i class="fa fa-clock-o"></i> Chưa đến giờ
                                                </button>
                                            @elseif(!empty($os['is_ended']))
                                                <button
                                                    type="button"
                                                    class="teacher-class-row__join teacher-class-row__join--ended"
                                                    disabled
                                                    style="border: none;"
                                                >
                                                    <i class="fa fa-check-circle-o"></i> Đã kết thúc
                                                </button>
                                            @elseif(!empty($os['is_cancelled']))
                                                <button
                                                    type="button"
                                                    class="teacher-class-row__join teacher-class-row__join--ended"
                                                    disabled
                                                    style="border: none;"
                                                >
                                                    <i class="fa fa-ban"></i> Đã hủy
                                                </button>
                                            @endif
                                        @else
                                            <button
                                                type="button"
                                                class="teacher-class-row__join teacher-class-row__join--ended"
                                                disabled
                                                style="border: none;"
                                            >
                                                Chưa có lịch
                                            </button>
                                        @endif
                                    @elseif($class['session_summary'] && $class['session_summary']['join_url'])
                                        <a class="teacher-class-row__join" href="{{ $class['session_summary']['join_url'] }}" target="_blank" rel="noopener">
                                            <i class="fa fa-sign-in"></i> Vào lớp
                                        </a>
                                    @endif
                                    <a class="teacher-class-row__attendance" href="{{ route('center.gv.attendance', ['class_id' => $class['id']]) }}">
                                        <i class="fa fa-check-square-o"></i> Điểm danh
                                    </a>
                                </footer>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>

            @if($classes->hasPages())
                <x-center.pagination :paginator="$classes" item-label="lớp học" />
            @endif
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const toggle = event.target.closest('[data-toggle-students]');

            if (!toggle) {
                return;
            }

            const container = toggle.closest('[data-student-list]');
            const details = container.querySelector('.teacher-class-row__student-list');
            const expanded = toggle.getAttribute('aria-expanded') === 'true';

            details.hidden = expanded;
            toggle.setAttribute('aria-expanded', String(!expanded));
            toggle.textContent = expanded ? 'Xem tất cả' : 'Thu gọn';
        });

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

        document.addEventListener('click', function (e) {
            var joinBtn = e.target.closest('.teacher-class-row__join');
            if (!joinBtn) return;

            if (joinBtn.getAttribute('data-not-open') === '1') {
                e.preventDefault();
                e.stopPropagation();
                var msg = joinBtn.getAttribute('data-open-message') || 'Buổi học chưa đến giờ mở (mở trước giờ học 15 phút).';
                showJoinNotice(msg, false);
                return;
            }

            if (joinBtn.getAttribute('data-no-session') === '1') {
                e.preventDefault();
                e.stopPropagation();
                showJoinNotice('Lớp học chưa có buổi học trực tuyến nào.', true);
                return;
            }

            var isEnded = joinBtn.getAttribute('data-is-ended') === '1';
            var hasLink = joinBtn.getAttribute('data-has-link') === '1';

            if (isEnded) {
                e.preventDefault();
                e.stopPropagation();
                showJoinNotice('Buổi học đã kết thúc. Không thể vào lớp.', true);
                return;
            }

            if (!hasLink) {
                e.preventDefault();
                e.stopPropagation();
                showJoinNotice('Buổi học chưa có đường dẫn hoặc phòng học trực tuyến.', true);
                return;
            }
        });
    </script>
@endsection
