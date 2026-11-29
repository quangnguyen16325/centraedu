@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Đánh giá theo lớp học')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-evaluations-overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive student-evaluation-page">
        <x-center.page-header
            title="Đánh giá của giáo viên và học viên"
            description="Theo dõi phản hồi của học viên và giảng viên theo từng lớp và buổi học."
            icon="fa-star-half-o"
        />

        @include('trungtam.danhgia.partials.nav_tabs', ['activeTab' => 'classes'])

        <div id="student-evaluation-class-stats">
            @php
                $doiTuong = $filters['doi_tuong'] ?? 'all';
                $feedbackLabel = match($doiTuong) {
                    'hv' => 'Phản hồi học viên',
                    'gv' => 'Phản hồi giảng viên',
                    default => 'Tổng phản hồi (HV+GV)',
                };
            @endphp
            <x-center.stat-cards :items="[
                ['count' => number_format($statistics['class_count']), 'label' => 'Lớp có đánh giá', 'icon' => 'fa-users', 'type' => 'primary'],
                ['count' => number_format($statistics['evaluation_count']), 'label' => $feedbackLabel, 'icon' => 'fa-comments', 'type' => 'success'],
                ['count' => number_format($statistics['reviewed_session_count']), 'label' => 'Buổi đã đánh giá', 'icon' => 'fa-calendar-check-o', 'type' => 'info'],
                ['count' => $statistics['evaluation_count'] > 0 ? number_format($statistics['average_score'], 1) . '/5' : '—', 'label' => 'Điểm trung bình', 'icon' => 'fa-star', 'type' => 'warning'],
            ]" />
        </div>

        <x-center.filter-bar
            id="studentEvaluationFilter"
            :action="route('ad.center.danhgia.classes')"
            title="Bộ lọc"
            search-name="search"
            search-label="Tìm lớp"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tên hoặc mã lớp..."
            :reset-url="route('ad.center.danhgia.classes')"
        >
            <x-slot:fields>
                <x-center.form-select
                    id="evaluation-reviewer-filter"
                    name="doi_tuong"
                    label="Đối tượng"
                    :options="$reviewerOptions"
                    :selected="$filters['doi_tuong'] ?? 'all'"
                />
                <x-center.form-select
                    id="student-evaluation-sort"
                    name="sort"
                    label="Sắp xếp"
                    :options="$sortOptions"
                    :selected="$filters['sort']"
                />
            </x-slot:fields>
        </x-center.filter-bar>

        <p id="student-evaluation-class-load-status" class="student-evaluation-load-status" role="status" aria-live="polite" aria-atomic="true"></p>

        <div id="student-evaluation-class-results">
            @if($classes->isEmpty())
                <x-center.empty-state
                    id="classEvaluationEmpty"
                    icon="fa-comments-o"
                    title="Chưa có lớp phù hợp"
                    description="Không tìm thấy lớp học có đánh giá theo điều kiện lọc đã chọn."
                    style="display:block; margin:0;"
                />
            @else
                <section class="student-evaluation-class-list" aria-label="Danh sách lớp có đánh giá">
                    @foreach($classes as $class)
                        <article class="student-evaluation-class-card">
                            <div class="student-evaluation-class-card__icon" aria-hidden="true">
                                <i class="fa fa-users"></i>
                            </div>

                            <div class="student-evaluation-class-card__content">
                                <div class="student-evaluation-class-card__heading">
                                    <div class="student-evaluation-class-card__title-wrap">
                                        <h3 title="{{ $class->ten_lop }}">{{ $class->ten_lop }}</h3>
                                        <span class="student-evaluation-code">{{ $class->ma_lop ?: 'Chưa có mã lớp' }}</span>
                                    </div>
                                    <a
                                        href="{{ route('ad.center.danhgia.class_detail', ['lhpId' => $class->id] + request()->only('doi_tuong')) }}"
                                        class="student-evaluation-detail-btn"
                                        aria-label="Xem đánh giá lớp {{ $class->ten_lop }}"
                                    >
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                        <span>Chi tiết</span>
                                    </a>
                                </div>

                                <div class="student-evaluation-class-card__meta">
                                    <span><i class="fa fa-calendar-o" aria-hidden="true"></i>{{ $class->date_range_display }}</span>
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i>Phản hồi gần nhất: {{ $class->latest_evaluation_display }}</span>
                                </div>

                                <div class="student-evaluation-class-card__metrics">
                                    <span>
                                        <strong>{{ number_format($class->evaluation_count) }}</strong> đánh giá
                                        @if(($filters['doi_tuong'] ?? 'all') === 'all')
                                            <small style="color:#64748b;font-weight:normal;">({{ number_format($class->student_evaluation_count ?? 0) }} HV · {{ number_format($class->teacher_evaluation_count ?? 0) }} GV)</small>
                                        @endif
                                    </span>
                                    <span><strong>{{ number_format($class->reviewed_session_count) }}</strong> buổi đã có phản hồi</span>
                                    <span class="student-evaluation-score">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <strong>{{ $class->average_score_display }}</strong>
                                        @if('—' !== $class->average_score_display)
                                            /5
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                <x-center.pagination :paginator="$classes" :query="request()->query()" item-label="lớp học" />
            @endif
        </div>
    </div>

    <script src="{{ asset('js/center-student-evaluation-classes.js') }}"></script>
@endsection
