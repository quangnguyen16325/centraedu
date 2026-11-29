@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Đánh giá từ giảng viên')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive student-evaluation-page">
        <x-center.page-header
            title="Đánh giá từ giảng viên"
            description="Theo dõi phản hồi của giảng viên theo từng lớp và buổi học."
            icon="fa-star-half-o"
            :action-url="route('ad.center.danhgia.index')"
            action-label="Xem tổng hợp"
            action-icon="fa-list"
        />

        <div id="student-evaluation-class-stats">
            <x-center.stat-cards :items="[
                ['count' => number_format($statistics['class_count']), 'label' => 'Lớp có giảng viên', 'icon' => 'fa-users', 'type' => 'primary'],
                ['count' => number_format($statistics['evaluation_count']), 'label' => 'Phản hồi giảng viên', 'icon' => 'fa-comments', 'type' => 'success'],
                ['count' => number_format($statistics['reviewed_session_count']), 'label' => 'Buổi đã đánh giá', 'icon' => 'fa-calendar-check-o', 'type' => 'info'],
                ['count' => $statistics['evaluation_count'] > 0 ? number_format($statistics['average_score'], 1) . '/5' : '—', 'label' => 'Điểm trung bình', 'icon' => 'fa-star', 'type' => 'warning'],
            ]" />
        </div>

        <x-center.filter-bar
            id="studentEvaluationFilter"
            :action="route('ad.center.teacher_evaluations.index')"
            title="Bộ lọc"
            search-name="search"
            search-label="Tìm lớp"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tên hoặc mã lớp..."
            :reset-url="route('ad.center.teacher_evaluations.index')"
        >
            <x-slot:fields>
                <x-center.form-select
                    id="teacher-evaluation-sort"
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
                    id="teacherEvaluationEmpty"
                    icon="fa-comments-o"
                    title="Chưa có lớp phù hợp"
                    description="Chưa có lớp được phân công giảng viên hoặc không tìm thấy lớp theo bộ lọc."
                    style="display:block; margin:0;"
                />
            @else
                <section class="student-evaluation-class-list" aria-label="Danh sách lớp được phân công giảng viên">
                    @foreach($classes as $class)
                        <article class="student-evaluation-class-card">
                            <div class="student-evaluation-class-card__icon" aria-hidden="true"><i class="fa fa-users"></i></div>
                            <div class="student-evaluation-class-card__content">
                                <div class="student-evaluation-class-card__heading">
                                    <div class="student-evaluation-class-card__title-wrap">
                                        <h3 title="{{ $class->ten_lop }}">{{ $class->ten_lop }}</h3>
                                        <span class="student-evaluation-code">{{ $class->ma_lop ?: 'Chưa có mã lớp' }}</span>
                                    </div>
                                    <a href="{{ route('ad.center.teacher_evaluations.show', $class->id) }}" class="student-evaluation-detail-btn" aria-label="Xem đánh giá lớp {{ $class->ten_lop }}">
                                        <i class="fa fa-eye" aria-hidden="true"></i><span>Chi tiết</span>
                                    </a>
                                </div>
                                <div class="student-evaluation-class-card__meta">
                                    <span><i class="fa fa-calendar-o" aria-hidden="true"></i>{{ $class->date_range_display }}</span>
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i>Phản hồi gần nhất: {{ $class->latest_evaluation_display }}</span>
                                </div>
                                <div class="student-evaluation-class-card__metrics">
                                    <span><strong>{{ number_format($class->evaluation_count) }}</strong> đánh giá</span>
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

                <x-center.pagination data-ajax-pagination="classes" :paginator="$classes" :query="request()->query()" item-label="lớp học" />
            @endif
        </div>
    </div>
    <script src="{{ asset('js/center-student-evaluation-classes.js') }}"></script>
@endsection
