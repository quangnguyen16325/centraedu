@extends("trungtam.center_sv_master")
@section("page_title", "Phòng học trực tuyến")

@section("styles")
    <link rel="stylesheet" href="/css/center-searchable-select.css">
    <link rel="stylesheet" href="/css/center-form-select.css?v=20261028.3">
    <link rel="stylesheet" href="{{ asset('css/student-online-classes.css') }}?v=20261118.1">
@endsection

@section("content")
<div class="student-online-page">
    <x-center.page-header
        title="Phòng học trực tuyến"
        description="Kiểm tra và truy cập nhanh các lớp học trực tuyến của bạn."
        icon="fa-video-camera"
    >
        <x-slot name="actions">
            <a href="{{ $hvBase }}/tkb-tuan" class="center-page-header-btn">
                <i class="fa fa-calendar"></i><span>Thời khóa biểu</span>
            </a>
        </x-slot>
    </x-center.page-header>

    {{-- Quick Date Shortcuts --}}
    <div class="student-online-date-shortcuts">
        <span class="student-online-shortcuts-label"><i class="fa fa-bolt"></i> Chọn nhanh:</span>
        <div class="student-online-shortcuts-pills">
            <a href="{{ route('center.hv.online_class', array_filter(array_merge($filters, ['date' => 'today']))) }}"
               class="student-online-shortcut-btn {{ $activeDatePreset === 'today' ? 'active' : '' }}"
               data-date-value="today" data-date-display="{{ $todayDisplay }}"
               title="Xem các lớp học trực tuyến hôm nay">
                <i class="fa fa-calendar-check-o"></i> Hôm nay ({{ $todayDisplay }})
            </a>
            <a href="{{ route('center.hv.online_class', array_filter(array_merge($filters, ['date' => 'tomorrow']))) }}"
               class="student-online-shortcut-btn {{ $activeDatePreset === 'tomorrow' ? 'active' : '' }}"
               data-date-value="tomorrow" data-date-display="{{ $tomorrowDisplay }}"
               title="Xem các lớp học trực tuyến ngày mai">
                <i class="fa fa-calendar-plus-o"></i> Ngày mai ({{ $tomorrowDisplay }})
            </a>
            <a href="{{ route('center.hv.online_class', array_filter(array_merge($filters, ['date' => 'all']))) }}"
               class="student-online-shortcut-btn {{ $activeDatePreset === 'all' ? 'active' : '' }}"
               data-date-value="all" data-date-display=""
               title="Xem tất cả các lớp học trực tuyến">
                <i class="fa fa-calendar"></i> Tất cả
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <x-center.filter-bar
        :action="route('center.hv.online_class')"
        id="student-online-classes-filter"
        title="Bộ lọc tìm kiếm"
        search-name="search"
        search-label="Tìm kiếm lớp học hoặc giáo viên"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tên lớp, mã lớp, môn học, giáo viên..."
        :reset-url="route('center.hv.online_class')"
        :default-collapsed="false"
    >
        <x-slot name="fields">
            <div class="student-online-filter-field" style="flex: 1.5 1 250px !important; min-width: 200px !important;">
                <x-center.form-select
                    id="student-online-class"
                    name="class_id"
                    :options="$classOptions"
                    :selected="(string) ($filters['class_id'] ?? '')"
                    :show-placeholder="false"
                    label="Lớp học"
                />
            </div>

            <div class="student-online-filter-field" style="flex: 0 1 170px !important; min-width: 150px !important; max-width: 190px !important;">
                <label class="center-filter-label" for="student-online-date_visible">Ngày học</label>
                <x-center.form-date
                    id="student-online-date"
                    name="date"
                    :value="$filters['date'] ?? ''"
                    label="Ngày học"
                    title="Ngày học"
                />
            </div>

            <div class="student-online-filter-field" style="flex: 1.1 1 200px !important; min-width: 170px !important; max-width: 240px !important;">
                <x-center.form-select
                    id="student-online-status"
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
            <a href="{{ route('center.hv.online_class') }}" class="center-filter-btn-reset">
                <i class="fa fa-refresh"></i> Đặt lại
            </a>
        </x-slot>
    </x-center.filter-bar>

    @if($sessions->isEmpty())
        <x-center.empty-state
            icon="fa-video-camera"
            :title="$activeDatePreset === 'today' ? 'Hôm nay bạn không có buổi học trực tuyến nào' : 'Không tìm thấy phòng học trực tuyến nào'"
            :description="$activeDatePreset === 'today' ? 'Bạn có thể bấm vào Sắp tới hoặc Tất cả ở phía trên để xem lịch các buổi học khác.' : 'Hãy thử thay đổi điều kiện lọc hoặc từ khóa tìm kiếm để xem danh sách phòng học.'"
            style="display: block; margin-top: 24px;"
        />
    @else
        <div class="student-online-list-header">
            <div class="student-online-list-title-group">
                <h2><i class="fa fa-list"></i> Danh sách buổi học trực tuyến</h2>
                <p>Hiển thị {{ $totalCount }} buổi học theo bộ lọc hiện tại</p>
            </div>
            <div class="student-online-stats-summary">
                @if($liveCount > 0)
                    <span class="student-online-stat-pill student-online-stat-pill--live">
                        <span class="student-online-pulse-dot"></span> {{ $liveCount }} đang diễn ra
                    </span>
                @endif
                @if($todayCount > 0)
                    <span class="student-online-stat-pill student-online-stat-pill--today">
                        <i class="fa fa-calendar-check-o"></i> {{ $todayCount }} buổi hôm nay
                    </span>
                @endif
                @if($upcomingCount > 0)
                    <span class="student-online-stat-pill student-online-stat-pill--upcoming">
                        <i class="fa fa-clock-o"></i> {{ $upcomingCount }} buổi sắp tới
                    </span>
                @endif
            </div>
        </div>

        <div class="student-online-cards-list">
            @foreach($sessions as $session)
                <article class="student-online-card student-online-card--{{ $session['status_badge'] }}">
                    <div class="student-online-card__header">
                        <div class="student-online-card__title-group">
                            <div class="student-online-card__badge-row">
                                <span class="student-online-card__type-badge">
                                    <i class="fa fa-video-camera"></i> Buổi học trực tuyến
                                </span>
                                @if(!empty($session['platform_info']))
                                    <span class="student-online-card__platform" style="color: {{ $session['platform_info']['color'] ?? '#2563eb' }}; background: {{ $session['platform_info']['bg'] ?? '#eff6ff' }};">
                                        <i class="fa {{ $session['platform_info']['icon'] ?? 'fa-video-camera' }}"></i>
                                        <span>{{ $session['platform_info']['label'] ?? 'Trực tuyến' }}</span>
                                    </span>
                                @endif
                            </div>

                            <h3 class="student-online-card__class-name">
                                <a href="{{ $hvBase }}/lop-hoc/{{ $session['class_id'] }}" title="Xem chi tiết lớp {{ $session['class_name'] }}">
                                    {{ $session['class_name'] }}
                                </a>
                            </h3>

                            <div class="student-online-card__tags">
                                @if($session['class_code'])
                                    <span class="student-online-card__code">{{ $session['class_code'] }}</span>
                                @endif
                                @if($session['subject_name'])
                                    <span class="student-online-card__subject">
                                        <i class="fa fa-book"></i> {{ $session['subject_name'] }}
                                    </span>
                                @endif
                                @if(!$session['is_cancelled'] && $session['has_student_leave'])
                                    <span style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700">
                                        <i class="fa fa-user-times"></i> Bạn đã báo nghỉ
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="student-online-card__status-pill student-online-card__status-pill--{{ $session['status_badge'] }}">
                            @if($session['is_live'])
                                <span class="student-online-pulse-dot"></span>
                            @endif
                            {{ $session['status_label'] }}
                        </div>
                    </div>

                    <div class="student-online-card__body">
                        <div class="student-online-card__meta-grid">
                            {{-- Giảng viên --}}
                            <div class="student-online-card__meta-item">
                                <div class="student-online-card__meta-icon">
                                    <i class="fa fa-graduation-cap"></i>
                                </div>
                                <div class="student-online-card__meta-content">
                                    <div class="student-online-card__meta-label">Giáo viên phụ trách</div>
                                    <div class="student-online-card__meta-value student-online-card__teacher-name">
                                        {{ $session['teacher_name'] ?: 'Chưa phân công giáo viên' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Thời gian vào lớp --}}
                            <div class="student-online-card__meta-item">
                                <div class="student-online-card__meta-icon">
                                    <i class="fa fa-calendar-check-o"></i>
                                </div>
                                <div class="student-online-card__meta-content">
                                    <div class="student-online-card__meta-label">Thời gian vào lớp</div>
                                    <div class="student-online-card__meta-value student-online-card__time-value">
                                        <strong>{{ $session['time_range'] }}</strong>
                                        <span class="student-online-card__date-text">— {{ $session['date_formatted'] }}</span>
                                        @if($session['is_today'])
                                            <span class="student-online-badge-today">Hôm nay</span>
                                        @elseif($session['is_tomorrow'])
                                            <span class="student-online-badge-tomorrow">Ngày mai</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($session['notes']))
                            <div class="student-online-card__notes">
                                <i class="fa fa-info-circle"></i> <span>{{ $session['notes'] }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="student-online-card__footer">
                        <div class="student-online-card__hint">
                            @if($session['can_join'])
                                <span class="student-online-hint--ready">
                                    <i class="fa fa-check-circle"></i> Buổi học đang diễn ra, bạn có thể vào học ngay!
                                </span>
                            @elseif($session['is_cancelled'])
                                <span class="student-online-hint--cancelled">
                                    <i class="fa fa-ban"></i> {{ $session['cancel_reason'] }}
                                </span>
                            @elseif($session['is_upcoming'])
                                <span class="student-online-hint--waiting">
                                    <i class="fa fa-clock-o"></i> {{ $session['open_message'] ?: 'Phòng học sẽ mở trước giờ học 15 phút' }}
                                </span>
                            @elseif($session['is_ended'])
                                <span class="student-online-hint--ended">
                                    <i class="fa fa-check-circle-o"></i> Buổi học trực tuyến đã hoàn thành
                                </span>
                            @elseif($session['is_reserved'])
                                <span class="student-online-hint--reserved">
                                    <i class="fa fa-pause-circle"></i> Bạn đang trong thời gian bảo lưu môn học này
                                </span>
                            @endif
                        </div>

                        <div class="student-online-card__action">
                            @if($session['can_join'])
                                <a href="{{ $session['join_url'] }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="student-online-btn-join student-online-btn-join--active {{ $session['is_live'] ? 'student-online-btn-join--live' : '' }}"
                                   title="Nhấn để vào phòng học trực tuyến ngay">
                                    <i class="fa fa-video-camera"></i>
                                    <span>VÀO LỚP NGAY</span>
                                    <i class="fa fa-arrow-right"></i>
                                </a>
                            @elseif($session['is_cancelled'])
                                <button type="button" class="student-online-btn-join student-online-btn-join--cancelled" disabled>
                                    <i class="fa fa-ban"></i>
                                    <span>Không diễn ra</span>
                                </button>
                            @elseif($session['is_upcoming'])
                                <button type="button" class="student-online-btn-join student-online-btn-join--disabled" disabled title="{{ $session['open_message'] }}">
                                    <i class="fa fa-clock-o"></i>
                                    <span>Chưa đến giờ</span>
                                </button>
                            @elseif($session['is_ended'])
                                <button type="button" class="student-online-btn-join student-online-btn-join--ended" disabled>
                                    <i class="fa fa-check"></i>
                                    <span>Đã kết thúc</span>
                                </button>
                            @elseif($session['is_reserved'])
                                <button type="button" class="student-online-btn-join student-online-btn-join--reserved" disabled>
                                    <i class="fa fa-pause"></i>
                                    <span>Bảo lưu</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section("scripts")
<script>
document.addEventListener('DOMContentLoaded', function() {
    var filterForm = document.getElementById('student-online-classes-filter');
    var shortcutBtns = document.querySelectorAll('.student-online-shortcut-btn');

    if (!filterForm || !shortcutBtns.length) return;

    shortcutBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var dateVal = this.getAttribute('data-date-value');
            var dateDisplay = this.getAttribute('data-date-display');
            var hiddenInput = document.getElementById('student-online-date');
            var visibleInput = document.getElementById('student-online-date_visible');

            if (hiddenInput) {
                hiddenInput.value = dateVal || '';
            }
            if (visibleInput) {
                visibleInput.value = dateDisplay || '';
            }

            filterForm.submit();
        });
    });
});
</script>
@endsection
