@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Đánh giá lớp ' . $class->ten_lop)

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-evaluations-overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive student-evaluation-page">
        @php
            $doiTuong = $filters['doi_tuong'] ?? 'all';
            $badgeLabel = match($doiTuong) {
                'hv' => 'Đánh giá HV',
                'gv' => 'Đánh giá GV',
                default => 'Đánh giá GV & HV',
            };
            $feedbackStatLabel = match($doiTuong) {
                'hv' => 'Phản hồi học viên',
                'gv' => 'Phản hồi giảng viên',
                default => 'Tổng phản hồi (HV+GV)',
            };
        @endphp

        <x-center.page-header
            :title="$class->ten_lop"
            :description="($class->ma_lop ?: 'Chưa có mã lớp') . ' · ' . $class->date_range_display"
            icon="fa-comments"
            :badge="$badgeLabel"
            :action-url="route('ad.center.danhgia.classes')"
            action-label="Danh sách lớp"
            action-icon="fa-arrow-left"
        />

        <div id="student-evaluation-detail-stats">
            <x-center.stat-cards :items="[
                ['count' => number_format($class->evaluation_count), 'label' => $feedbackStatLabel, 'icon' => 'fa-comments', 'type' => 'primary'],
                ['count' => number_format($class->reviewed_session_count), 'label' => 'Buổi đã đánh giá', 'icon' => 'fa-calendar-check-o', 'type' => 'success'],
                ['count' => number_format($sessions->total()), 'label' => (!empty($filters['date_from']) || !empty($filters['date_to'])) ? 'Buổi phù hợp' : 'Buổi đã tới ngày học', 'icon' => 'fa-calendar', 'type' => 'info'],
                ['count' => $class->average_score_display . '/5', 'label' => 'Điểm trung bình', 'icon' => 'fa-star', 'type' => 'warning'],
            ]" />
        </div>

        <x-center.filter-bar
            :action="route('ad.center.danhgia.class_detail', ['lhpId' => $class->id])"
            id="student-evaluation-session-filter"
            title="Lọc đánh giá & buổi học"
            :search-name="''"
            :reset-url="route('ad.center.danhgia.class_detail', ['lhpId' => $class->id])"
        >
            <x-slot name="fields">
                <x-center.form-select
                    id="evaluation-detail-reviewer"
                    name="doi_tuong"
                    label="Đối tượng"
                    :options="$reviewerOptions"
                    :selected="$filters['doi_tuong'] ?? 'all'"
                />
                <div class="center-filter-field">
                    <label class="center-filter-label" for="student-evaluation-date-from_visible">Từ ngày</label>
                    <x-center.form-date
                        id="student-evaluation-date-from"
                        name="date_from"
                        :value="$filters['date_from'] ?? null"
                        label="Từ ngày"
                    />
                </div>
                <div class="center-filter-field">
                    <label class="center-filter-label" for="student-evaluation-date-to_visible">Đến ngày</label>
                    <x-center.form-date
                        id="student-evaluation-date-to"
                        name="date_to"
                        :value="$filters['date_to'] ?? null"
                        label="Đến ngày"
                    />
                </div>
                @php
                    $hasDateError = ($errors ?? null) && ($errors->has('date_from') || $errors->has('date_to'));
                    $dateErrorMessage = $hasDateError ? ($errors->first('date_from') ?: $errors->first('date_to')) : '';
                @endphp
                <p
                    class="center-filter-error student-evaluation-date-range-error"
                    data-date-range-error
                    @if(!$hasDateError) hidden @endif
                >{{ $dateErrorMessage }}</p>
            </x-slot>
        </x-center.filter-bar>

        <p id="student-evaluation-detail-load-status" class="student-evaluation-load-status" role="status" aria-live="polite" aria-atomic="true"></p>

        <div id="student-evaluation-detail-results">
            <section class="student-evaluation-session-panel">
                <header class="student-evaluation-session-panel__header">
                    <div>
                        <h3><i class="fa fa-calendar" aria-hidden="true"></i>Đánh giá theo buổi học</h3>
                    </div>
                </header>
                <div class="student-evaluation-session-panel__notice" role="note">
                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                    <p>
                        <span>Chỉ hiển thị buổi học từ hôm nay trở về trước, kể cả buổi chưa có phản hồi.</span>
                        <span>Phản hồi ẩn hoặc đánh dấu rác được quản lý tại <a href="{{ route('ad.center.danhgia.index', ['lhp_id' => $class->id]) }}">Tất cả đánh giá (Kiểm duyệt)</a>.</span>
                    </p>
                </div>

                @if($sessions->isEmpty())
                    <x-center.empty-state
                        id="studentEvaluationSessionEmpty"
                        icon="fa-calendar-o"
                        :title="(!empty($filters['date_from']) || !empty($filters['date_to'])) ? 'Không có buổi học phù hợp' : 'Lớp chưa có buổi học'"
                        :description="(!empty($filters['date_from']) || !empty($filters['date_to'])) ? 'Hãy chọn khoảng ngày khác để xem các buổi học.' : 'Chưa có dữ liệu buổi học để ghép với đánh giá.'"
                        style="display:block; margin:16px;"
                    />
                @else
                    <div class="student-evaluation-session-list">
                        @foreach($sessions as $session)
                            <article class="student-evaluation-session-card" id="{{ $session->feedback_anchor }}">
                                <header class="student-evaluation-session-card__header">
                                    <div class="student-evaluation-session-date">
                                        <span>{{ $session->weekday_display }}</span>
                                        <strong>{{ $session->date_display }}</strong>
                                    </div>

                                    <div class="student-evaluation-session-copy">
                                        <h4>{{ $session->noi_dung ?: 'Buổi học' }}</h4>
                                        <div class="student-evaluation-session-meta">
                                            <span>{{ $session->mode_label }}</span>
                                            <span><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $session->time_display }}</span>
                                        </div>
                                    </div>

                                    <div class="student-evaluation-session-summary">
                                        <span class="student-evaluation-status {{ $session->status_class }}">{{ $session->status_label }}</span>
                                        @if($session->evaluation_count > 0)
                                            <span class="student-evaluation-session-score">
                                                <i class="fa fa-star" aria-hidden="true"></i>
                                                {{ number_format($session->average_score, 1) }}/5
                                            </span>
                                            <small>{{ $session->evaluation_count }} phản hồi</small>
                                        @endif
                                    </div>
                                </header>

                                @if($session->evaluations->isEmpty())
                                    <div class="student-evaluation-session-empty">
                                        <i class="fa fa-comment-o" aria-hidden="true"></i>
                                        <span>Chưa có đánh giá phù hợp</span>
                                    </div>
                                @else
                                    <div class="student-evaluation-review-list">
                                        @foreach($session->evaluations as $evaluation)
                                            @include('trungtam.danhgia.partials.class_review', ['evaluation' => $evaluation])
                                        @endforeach
                                    </div>
                                    @include('trungtam.danhgia.partials.session_feedback_pagination', [
                                        'paginator' => $session->evaluations,
                                        'query' => request()->except('feedback_pages'),
                                    ])
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            @if($sessions->lastPage() > 1)
                <x-center.pagination data-ajax-pagination="sessions" :paginator="$sessions" :query="request()->query()" item-label="buổi học" />
            @endif

            @if($unlinkedEvaluationTotal > 0)
                <section class="student-evaluation-unlinked" id="unlinked-feedback">
                    <header>
                        <div>
                            <h3><i class="fa fa-exclamation-circle" aria-hidden="true"></i>Đánh giá chưa xác định buổi học</h3>
                            <p>Có {{ $unlinkedEvaluationTotal }} phản hồi không còn liên kết tới buổi học.</p>
                        </div>
                    </header>
                    <div class="student-evaluation-review-list">
                        @foreach($unlinkedEvaluations as $evaluation)
                            @include('trungtam.danhgia.partials.class_review', ['evaluation' => $evaluation])
                        @endforeach
                    </div>
                    <x-center.pagination data-ajax-pagination="unlinked" :paginator="$unlinkedEvaluations" :query="request()->query()" item-label="phản hồi" />
                </section>
            @endif
        </div>
    </div>

    <script src="{{ asset('js/center-student-evaluations.js') }}"></script>
@endsection
