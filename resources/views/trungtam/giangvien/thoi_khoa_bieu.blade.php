@extends('trungtam.center_gv_master')
@section('page_title', 'Thời khóa biểu')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/teacher-timetable.css') }}?v=20261027.3">
<link rel="stylesheet" href="{{ asset('css/center-teacher-live.css') }}?v={{ filemtime(public_path('css/center-teacher-live.css')) }}">
<script src="{{ asset('js/center-teacher-live.js') }}?v={{ filemtime(public_path('js/center-teacher-live.js')) }}" defer></script>
@endsection
@section('content')
<div class="teacher-timetable-page">
    <x-center.page-header
        title="Tổng quan Thời khóa biểu"
        description="Theo dõi lịch dạy theo ngày hôm nay, lớp trong thời gian học và tiến độ đào tạo các lớp phụ trách."
        icon="fa-calendar"
    >
        <x-slot name="actions">
            <a href="{{ route('center.gv.tkb_tuan') }}" class="center-page-header-btn"><i class="fa fa-th-list"></i><span>Xem theo tuần</span></a>
            <a href="{{ route('center.gv.tkb_thang') }}" class="center-page-header-btn"><i class="fa fa-calendar-o"></i><span>Xem theo tháng</span></a>
        </x-slot>
    </x-center.page-header>

    @if(!empty($liveJoinCard))
        <div class="tls-sticky" data-tls-sticky>
            <span><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Bạn đang có buổi học trực tuyến: {{ $liveJoinCard['class_name'] }} · {{ $liveJoinCard['time_label'] }}</span>
            <x-center.teacher-live-session :card="$liveJoinCard" variant="button" />
        </div>
    @endif

    @if($classes->isEmpty())
        <x-center.empty-state
            icon="fa-calendar-o"
            title="Chưa có lớp được phân công"
            description="Lịch giảng dạy sẽ hiển thị khi bạn được phân công vào lớp học."
            style="display: block;"
        />
    @else
        @php
            $summaryCards = [
                [
                    'label' => 'Lớp đang học',
                    'count' => $workloadStats['in_period_classes_count'],
                    'icon' => 'fa-graduation-cap',
                    'type' => 'info',
                ],
                [
                    'label' => 'Buổi dạy hôm nay',
                    'count' => $workloadStats['today_sessions_count'],
                    'icon' => 'fa-bell-o',
                    'type' => 'purple',
                ],
                [
                    'label' => 'Buổi dạy mỗi tuần',
                    'count' => $workloadStats['weekly_sessions'],
                    'icon' => 'fa-clock-o',
                    'type' => 'success',
                ],
                [
                    'label' => 'Tiến độ giảng dạy',
                    'count' => $workloadStats['overall_progress_percent'] . '%',
                    'icon' => 'fa-pie-chart',
                    'type' => 'primary',
                ],
            ];
        @endphp
        <x-center.stat-cards class="teacher-timetable-summary" :items="$summaryCards" />

        <!-- Tiến độ & Kế hoạch các Lớp giảng dạy -->
        <section class="teacher-timetable-classes-section" aria-labelledby="classesProgressTitle">
            <div class="teacher-timetable-section-header teacher-timetable-section-header--with-filters">
                <div>
                    <h2 id="classesProgressTitle" class="teacher-timetable-section-title">
                        <i class="fa fa-tasks"></i> Tiến độ & kế hoạch các lớp giảng dạy
                    </h2>
                    <p class="teacher-timetable-section-desc">Phân biệt rõ lịch học hôm nay, thời gian khóa học và tỷ lệ hoàn thành buổi học của từng lớp.</p>
                </div>
                <div class="teacher-timetable-filter-pills" role="tablist">
                    @foreach($weekdayFilters as $filter)
                        <button
                            type="button"
                            class="teacher-filter-pill{{ 'all' === $filter['key'] ? ' active' : '' }}"
                            data-filter-day="{{ $filter['key'] }}"
                        >
                            {{ $filter['label'] }} <span class="teacher-filter-pill__count">{{ $filter['count'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="teacher-overview-class-grid">
                @foreach($classes as $class)
                    @if($class['is_online'])
                        @continue
                    @endif
                    <article
                        class="teacher-overview-card"
                        data-schedule-days="{{ implode(',', $class['schedule_days'] ?? []) }}"
                        data-today="{{ $class['has_session_today'] ? 'true' : 'false' }}"
                        data-in-period="{{ $class['is_in_period'] ? 'true' : 'false' }}"
                        data-online="false"
                    >
                        <div class="teacher-overview-card__header">
                            <div class="teacher-overview-card__identity">
                                <div class="teacher-overview-card__badges">
                                    <span class="teacher-overview-card__mode teacher-overview-card__mode--{{ $class['is_online'] ? 'online' : 'offline' }}">
                                        <i class="fa fa-{{ $class['is_online'] ? 'video-camera' : 'building-o' }}"></i> {{ $class['learning_mode_label'] }}
                                    </span>
                                    @if(!empty($class['code']))
                                        <span class="teacher-overview-card__code">{{ $class['code'] }}</span>
                                    @endif
                                    @if($class['course_period_status'] === 'upcoming')
                                        <span class="teacher-overview-card__period-badge teacher-overview-card__period-badge--upcoming" title="Khai giảng: {{ $class['date_range'] }}">
                                            <i class="fa fa-clock-o"></i> Chưa khai giảng
                                        </span>
                                    @elseif($class['course_period_status'] === 'ended')
                                        <span class="teacher-overview-card__period-badge teacher-overview-card__period-badge--ended" title="Khóa học đã kết thúc">
                                            <i class="fa fa-flag-checkered"></i> Đã kết thúc khóa
                                        </span>
                                    @endif
                                </div>
                                <h3 class="teacher-overview-card__title">
                                    <a href="{{ $class['detail_url'] }}" title="Xem chi tiết lớp">{{ $class['name'] }}</a>
                                </h3>
                            </div>
                            @if($class['status_label'] !== 'Đang diễn ra')
                                <span class="teacher-class-card__status teacher-class-card__status--{{ $class['status'] }}">{{ $class['status_label'] }}</span>
                            @endif
                        </div>

                        <!-- Khối phân biệt lịch dạy hôm nay -->
                        @if($class['has_session_today'])
                            @if($class['today_status'] === 'live')
                                <div class="teacher-overview-card__today-box teacher-overview-card__today-box--live">
                                    <span class="teacher-overview-card__today-badge"><i class="fa fa-dot-circle-o"></i> Đang diễn ra hôm nay</span>
                                    <span class="teacher-overview-card__today-time"><strong>{{ $class['today_session']['time_label'] }}</strong> · {{ $class['today_session']['learning_mode_label'] }}@if(!empty($class['today_session']['room'])) · Phòng {{ $class['today_session']['room'] }}@endif</span>
                                </div>
                            @elseif($class['today_status'] === 'upcoming_today')
                                <div class="teacher-overview-card__today-box teacher-overview-card__today-box--upcoming">
                                    <span class="teacher-overview-card__today-badge"><i class="fa fa-bell-o"></i> Có lịch dạy hôm nay</span>
                                    <span class="teacher-overview-card__today-time"><strong>{{ $class['today_session']['time_label'] }}</strong> · {{ $class['today_session']['learning_mode_label'] }}@if(!empty($class['today_session']['room'])) · Phòng {{ $class['today_session']['room'] }}@endif</span>
                                </div>
                            @else
                                <div class="teacher-overview-card__today-box teacher-overview-card__today-box--past">
                                    <span class="teacher-overview-card__today-badge"><i class="fa fa-check-circle"></i> Đã học hôm nay</span>
                                    <span class="teacher-overview-card__today-time">Tiết học <strong>{{ $class['today_session']['time_label'] }}</strong> đã kết thúc</span>
                                </div>
                            @endif
                        @else
                            <div class="teacher-overview-card__today-box teacher-overview-card__today-box--none">
                                <span class="teacher-overview-card__today-none-text"><i class="fa fa-calendar-times-o"></i> Hôm nay không có lịch dạy</span>
                            </div>
                        @endif

                        <div class="teacher-overview-card__meta">
                            @if(!empty($class['course_name']))
                                <div class="teacher-overview-card__meta-item teacher-overview-card__meta-item--course">
                                    <i class="fa fa-book"></i> <span>{{ $class['course_name'] }}</span>
                                </div>
                            @endif
                            @if(!empty($class['room']))
                                <div class="teacher-overview-card__meta-item">
                                    <i class="fa fa-map-marker"></i> <span>Phòng: {{ $class['room'] }}</span>
                                </div>
                            @endif
                            @if(!empty($class['date_range']))
                                <div class="teacher-overview-card__meta-item">
                                    <i class="fa fa-calendar"></i> <span>Thời gian khóa học: <strong>{{ $class['date_range'] }}</strong> ({{ $class['course_period_label'] }})</span>
                                </div>
                            @endif
                        </div>

                        <!-- Tiến độ buổi học -->
                        <div class="teacher-overview-card__progress-box">
                            <div class="teacher-overview-card__progress-label">
                                <span><i class="fa fa-pie-chart"></i> Tiến độ buổi dạy</span>
                                @if($class['session_count_source'] === 'created')
                                    <strong>{{ $class['completed_sessions'] }}/{{ $class['total_sessions'] > 0 ? $class['total_sessions'] : '0' }} buổi đã tạo ({{ $class['progress_percent'] }}%)</strong>
                                @elseif($class['session_count_source'] === 'program')
                                    <strong>{{ $class['completed_sessions'] }}/{{ $class['total_sessions'] > 0 ? $class['total_sessions'] : '0' }} buổi kế hoạch ({{ $class['progress_percent'] }}%)</strong>
                                @else
                                    <strong>{{ $class['completed_sessions'] }} buổi đã điểm danh</strong>
                                @endif
                            </div>
                            <div class="teacher-overview-card__progress-bar">
                                <div class="teacher-overview-card__progress-fill" style="width: {{ $class['progress_percent'] }}%;"></div>
                            </div>
                            <div class="teacher-overview-card__progress-explain teacher-overview-card__progress-explain--{{ $class['session_count_source'] }}">
                                <i class="fa fa-info-circle"></i> {{ $class['session_explanation'] }}
                            </div>
                            @if($class['extra_completed_sessions'] > 0)
                                <span class="teacher-overview-card__extra-sessions">{{ $class['extra_completed_sessions'] }} buổi phát sinh đã điểm danh ngoài kế hoạch</span>
                            @endif
                        </div>

                        <!-- Lịch học cố định -->
                        <div class="teacher-overview-card__schedules">
                            <span class="teacher-overview-card__section-label"><i class="fa fa-clock-o"></i> Lịch cố định:</span>
                            <div class="teacher-overview-card__schedule-pills">
                                @forelse($class['visible_schedule_labels'] as $label)
                                    <span class="teacher-overview-card__schedule-pill">{{ $label }}</span>
                                @empty
                                    <span class="teacher-overview-card__schedule-empty">Chưa có lịch cố định</span>
                                @endforelse
                                @if(!empty($class['remaining_schedule_labels']))
                                    <span id="teacher-overview-schedules-{{ $class['id'] }}" class="teacher-overview-card__schedules-more" style="display: none;" hidden>
                                        @foreach($class['remaining_schedule_labels'] as $label)
                                            <span class="teacher-overview-card__schedule-pill">{{ $label }}</span>
                                        @endforeach
                                    </span>
                                    <button
                                        type="button"
                                        class="teacher-class-card__schedule-toggle"
                                        data-timetable-schedule-toggle
                                        aria-expanded="false"
                                        aria-controls="teacher-overview-schedules-{{ $class['id'] }}"
                                    >+{{ count($class['remaining_schedule_labels']) }} khung giờ</button>
                                @endif
                            </div>
                        </div>

                        @if($class['course_period_status'] !== 'ended')
                            <!-- Buổi kế tiếp -->
                            @if(!empty($class['next_session']))
                                <div class="teacher-overview-card__next">
                                    <i class="fa fa-calendar-check-o teacher-overview-card__next-icon"></i>
                                    <div class="teacher-overview-card__next-body">
                                        <span class="teacher-overview-card__next-title">Buổi kế tiếp</span>
                                        <span class="teacher-overview-card__next-info">
                                            <strong>{{ $class['next_session']['date_label'] }} ({{ $class['next_session']['time_label'] }})</strong>
                                            · {{ $class['next_session']['learning_mode_label'] }}@if(!empty($class['next_session']['room'])) · Phòng {{ $class['next_session']['room'] }}@endif
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="teacher-overview-card__next teacher-overview-card__next--empty">
                                    <i class="fa fa-info-circle teacher-overview-card__next-icon"></i>
                                    <div class="teacher-overview-card__next-body">
                                        <span class="teacher-overview-card__next-title">Buổi kế tiếp</span>
                                        <span class="teacher-overview-card__next-info">Chưa có buổi học sắp tới</span>
                                    </div>
                                </div>
                            @endif
                        @endif

                        @php($joinCard = $class['today_session']['join_card'] ?? null)
                        <div class="teacher-overview-card__footer {{ $joinCard ? 'teacher-overview-card__footer--split' : '' }}">
                            <a href="{{ $class['detail_url'] }}" class="teacher-overview-card__detail-btn">
                                <i class="fa fa-info-circle"></i> <span>Chi tiết lớp</span>
                            </a>
                            @if($joinCard)
                                <x-center.teacher-live-session :card="$joinCard" variant="button" />
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @php($onlineClasses = $classes->where('is_online', true))
            @if($onlineClasses->isNotEmpty())
                <section class="teacher-timetable-online-classes" aria-labelledby="onlineClassesTitle">
                    <div class="teacher-timetable-online-classes__header">
                        <span id="onlineClassesTitle"><i class="fa fa-video-camera"></i> Các buổi học trực tuyến</span>
                        <span class="teacher-timetable-online-classes__count">{{ $onlineClasses->count() }} lớp</span>
                    </div>
                    <div class="teacher-overview-class-grid">
                        @foreach($onlineClasses as $class)
                            <article
                                class="teacher-overview-card"
                                data-schedule-days="{{ implode(',', $class['schedule_days'] ?? []) }}"
                                data-today="{{ $class['has_session_today'] ? 'true' : 'false' }}"
                                data-in-period="{{ $class['is_in_period'] ? 'true' : 'false' }}"
                                data-online="true"
                            >
                                <div class="teacher-overview-card__header">
                                    <div class="teacher-overview-card__identity">
                                        <div class="teacher-overview-card__badges">
                                            <span class="teacher-overview-card__mode teacher-overview-card__mode--online"><i class="fa fa-video-camera"></i> Trực tuyến</span>
                                            @if(!empty($class['code']))<span class="teacher-overview-card__code">{{ $class['code'] }}</span>@endif
                                            @if($class['course_period_status'] === 'upcoming')
                                                <span class="teacher-overview-card__period-badge teacher-overview-card__period-badge--upcoming" title="Khai giảng: {{ $class['date_range'] }}">
                                                    <i class="fa fa-clock-o"></i> Chưa khai giảng
                                                </span>
                                            @elseif($class['course_period_status'] === 'ended')
                                                <span class="teacher-overview-card__period-badge teacher-overview-card__period-badge--ended" title="Khóa học đã kết thúc">
                                                    <i class="fa fa-flag-checkered"></i> Đã kết thúc khóa
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="teacher-overview-card__title"><a href="{{ $class['detail_url'] }}" title="Xem chi tiết lớp">{{ $class['name'] }}</a></h3>
                                    </div>
                                    @if($class['status_label'] !== 'Đang diễn ra')
                                        <span class="teacher-class-card__status teacher-class-card__status--{{ $class['status'] }}">{{ $class['status_label'] }}</span>
                                    @endif
                                </div>

                                <!-- Khối phân biệt lịch dạy hôm nay -->
                                @if($class['has_session_today'])
                                    @if($class['today_status'] === 'live')
                                        <div class="teacher-overview-card__today-box teacher-overview-card__today-box--live">
                                            <span class="teacher-overview-card__today-badge"><i class="fa fa-dot-circle-o"></i> Đang diễn ra hôm nay</span>
                                            <span class="teacher-overview-card__today-time"><strong>{{ $class['today_session']['time_label'] }}</strong> · {{ $class['today_session']['learning_mode_label'] }}</span>
                                        </div>
                                    @elseif($class['today_status'] === 'upcoming_today')
                                        <div class="teacher-overview-card__today-box teacher-overview-card__today-box--upcoming">
                                            <span class="teacher-overview-card__today-badge"><i class="fa fa-bell-o"></i> Có lịch dạy hôm nay</span>
                                            <span class="teacher-overview-card__today-time"><strong>{{ $class['today_session']['time_label'] }}</strong> · {{ $class['today_session']['learning_mode_label'] }}</span>
                                        </div>
                                    @else
                                        <div class="teacher-overview-card__today-box teacher-overview-card__today-box--past">
                                            <span class="teacher-overview-card__today-badge"><i class="fa fa-check-circle"></i> Đã học hôm nay</span>
                                            <span class="teacher-overview-card__today-time">Tiết học <strong>{{ $class['today_session']['time_label'] }}</strong> hôm nay đã kết thúc</span>
                                        </div>
                                    @endif
                                @else
                                    <div class="teacher-overview-card__today-box teacher-overview-card__today-box--none">
                                        <span class="teacher-overview-card__today-none-text"><i class="fa fa-calendar-times-o"></i> Hôm nay không có lịch dạy</span>
                                    </div>
                                @endif

                                <div class="teacher-overview-card__meta">
                                    @if(!empty($class['course_name']))<div class="teacher-overview-card__meta-item teacher-overview-card__meta-item--course"><i class="fa fa-book"></i> <span>{{ $class['course_name'] }}</span></div>@endif
                                    @if(!empty($class['date_range']))<div class="teacher-overview-card__meta-item"><i class="fa fa-calendar"></i> <span>Thời gian khóa học: <strong>{{ $class['date_range'] }}</strong> ({{ $class['course_period_label'] }})</span></div>@endif
                                </div>
                                <div class="teacher-overview-card__progress-box">
                                    <div class="teacher-overview-card__progress-label">
                                        <span><i class="fa fa-pie-chart"></i> Tiến độ buổi dạy</span>
                                        @if($class['session_count_source'] === 'created')
                                            <strong>{{ $class['completed_sessions'] }}/{{ $class['total_sessions'] > 0 ? $class['total_sessions'] : '0' }} buổi đã tạo ({{ $class['progress_percent'] }}%)</strong>
                                        @elseif($class['session_count_source'] === 'program')
                                            <strong>{{ $class['completed_sessions'] }}/{{ $class['total_sessions'] > 0 ? $class['total_sessions'] : '0' }} buổi kế hoạch ({{ $class['progress_percent'] }}%)</strong>
                                        @else
                                            <strong>{{ $class['completed_sessions'] }} buổi đã điểm danh</strong>
                                        @endif
                                    </div>
                                    <div class="teacher-overview-card__progress-bar"><div class="teacher-overview-card__progress-fill" style="width: {{ $class['progress_percent'] }}%;"></div></div>
                                    <div class="teacher-overview-card__progress-explain teacher-overview-card__progress-explain--{{ $class['session_count_source'] }}">
                                        <i class="fa fa-info-circle"></i> {{ $class['session_explanation'] }}
                                    </div>
                                    @if($class['extra_completed_sessions'] > 0)<span class="teacher-overview-card__extra-sessions">{{ $class['extra_completed_sessions'] }} buổi phát sinh đã điểm danh ngoài kế hoạch</span>@endif
                                </div>

                                <!-- Lịch học cố định -->
                                <div class="teacher-overview-card__schedules">
                                    <span class="teacher-overview-card__section-label"><i class="fa fa-clock-o"></i> Lịch cố định:</span>
                                    <div class="teacher-overview-card__schedule-pills">
                                        @forelse($class['visible_schedule_labels'] as $label)
                                            <span class="teacher-overview-card__schedule-pill">{{ $label }}</span>
                                        @empty
                                            <span class="teacher-overview-card__schedule-empty">Chưa có lịch cố định</span>
                                        @endforelse
                                        @if(!empty($class['remaining_schedule_labels']))
                                            <span id="teacher-overview-schedules-online-{{ $class['id'] }}" class="teacher-overview-card__schedules-more" style="display: none;" hidden>
                                                @foreach($class['remaining_schedule_labels'] as $label)
                                                    <span class="teacher-overview-card__schedule-pill">{{ $label }}</span>
                                                @endforeach
                                            </span>
                                            <button
                                                type="button"
                                                class="teacher-class-card__schedule-toggle"
                                                data-timetable-schedule-toggle
                                                aria-expanded="false"
                                                aria-controls="teacher-overview-schedules-online-{{ $class['id'] }}"
                                            >+{{ count($class['remaining_schedule_labels']) }} khung giờ</button>
                                        @endif
                                    </div>
                                </div>

                                @if($class['course_period_status'] !== 'ended')
                                    @if(!empty($class['next_session']))
                                        <div class="teacher-overview-card__next">
                                            <i class="fa fa-calendar-check-o teacher-overview-card__next-icon"></i>
                                            <div class="teacher-overview-card__next-body">
                                                <span class="teacher-overview-card__next-title">Buổi kế tiếp</span>
                                                <span class="teacher-overview-card__next-info"><strong>{{ $class['next_session']['date_label'] }} ({{ $class['next_session']['time_label'] }})</strong> · {{ $class['next_session']['learning_mode_label'] }}</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="teacher-overview-card__next teacher-overview-card__next--empty"><i class="fa fa-info-circle teacher-overview-card__next-icon"></i><div class="teacher-overview-card__next-body"><span class="teacher-overview-card__next-title">Buổi kế tiếp</span><span class="teacher-overview-card__next-info">Chưa có buổi học sắp tới</span></div></div>
                                    @endif
                                @endif
                                @php($joinCard = $class['today_session']['join_card'] ?? null)
                                <div class="teacher-overview-card__footer {{ $joinCard ? 'teacher-overview-card__footer--split' : '' }}"><a href="{{ $class['detail_url'] }}" class="teacher-overview-card__detail-btn"><i class="fa fa-info-circle"></i> <span>Chi tiết lớp</span></a>@if($joinCard)<x-center.teacher-live-session :card="$joinCard" variant="button" />@endif</div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Empty filtered state -->
            <div id="teacher-overview-no-filter-match" class="teacher-matrix-no-match" style="display: none;">
                <i class="fa fa-filter"></i>
                <p>Không có lớp nào phù hợp với bộ lọc đã chọn.</p>
            </div>
        </section>
    @endif
</div>

<script>
// Schedule toggle for remaining hours
document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-timetable-schedule-toggle]');
    if (!button) {
        return;
    }

    const targetId = button.getAttribute('aria-controls');
    const schedulePanel = document.getElementById(targetId);
    if (!schedulePanel) {
        return;
    }

    const isExpanded = button.getAttribute('aria-expanded') === 'true';
    const nextState = !isExpanded;

    if (nextState) {
        schedulePanel.hidden = false;
        schedulePanel.style.display = 'inline-flex';
        button.setAttribute('aria-expanded', 'true');
        button.textContent = 'Thu gọn';
    } else {
        schedulePanel.hidden = true;
        schedulePanel.style.display = 'none';
        button.setAttribute('aria-expanded', 'false');
        const count = schedulePanel.querySelectorAll('.teacher-overview-card__schedule-pill').length;
        button.textContent = '+' + count + ' khung giờ';
    }
});

// Weekday & Quick Filter Pills
document.addEventListener('DOMContentLoaded', function () {
    const filterPills = document.querySelectorAll('.teacher-filter-pill');
    const classCards = document.querySelectorAll('.teacher-overview-card');
    const noMatchNotice = document.getElementById('teacher-overview-no-filter-match');

    filterPills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            filterPills.forEach(function (p) {
                p.classList.remove('active');
            });
            this.classList.add('active');

            const selectedKey = this.getAttribute('data-filter-day');
            let visibleCount = 0;

            classCards.forEach(function (card) {
                let matches = false;

                if (selectedKey === 'all') {
                    matches = true;
                } else if (selectedKey === 'today') {
                    matches = card.getAttribute('data-today') === 'true';
                } else if (selectedKey === 'in_period') {
                    matches = card.getAttribute('data-in-period') === 'true';
                } else {
                    const daysAttr = card.getAttribute('data-schedule-days') || '';
                    const days = daysAttr.split(',').filter(Boolean);
                    matches = days.includes(selectedKey);
                }

                if (matches) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noMatchNotice) {
                noMatchNotice.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    });
});
</script>
@endsection
