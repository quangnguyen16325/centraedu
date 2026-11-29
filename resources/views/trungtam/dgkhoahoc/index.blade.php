@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', $pageTitle)

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive student-evaluation-page">
        <x-center.page-header
            :title="$pageTitle"
            :description="$pageSubtitle"
            icon="fa-book"
        />

        <x-center.stat-cards :items="$statCards" />

        <x-center.filter-bar
            id="dgCourseFilterForm"
            :action="route($indexRoute)"
            title="Bộ lọc"
            search-name="keyword"
            search-label="Tìm kiếm"
            :search-value="$filters['keyword'] ?? ''"
            :search-placeholder="$searchPlaceholder"
            :reset-url="route($indexRoute)"
        />

        <div id="dg-course-results" aria-live="polite">
            @if($courses->isEmpty())
                <x-center.empty-state
                    icon="fa-commenting-o"
                    :title="$emptyStateMessage"
                    style="display:block; margin:0;"
                />
            @else
                <section class="student-evaluation-class-list" aria-label="Danh sách đánh giá khóa học">
                    @foreach($courses as $course)
                        <article class="student-evaluation-class-card">
                            <div class="student-evaluation-class-card__icon" aria-hidden="true">
                                <i class="fa fa-book"></i>
                            </div>
                            <div class="student-evaluation-class-card__content">
                                <div class="student-evaluation-class-card__heading">
                                    <div class="student-evaluation-class-card__title-wrap">
                                        <h3 title="{{ $course->ten }}">{{ $course->ten }}</h3>
                                        <span class="student-evaluation-code">{{ $course->code_display }}</span>
                                    </div>
                                    <a
                                        href="{{ $course->detail_url }}"
                                        class="student-evaluation-detail-btn student-evaluation-detail-btn--icon"
                                        aria-label="Xem đánh giá khóa học {{ $course->ten }}"
                                        title="Xem đánh giá khóa học {{ $course->ten }}"
                                    >
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div class="student-evaluation-class-card__meta">
                                    <span><i class="fa fa-users" aria-hidden="true"></i>{{ $course->class_count_display }}</span>
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i>Phản hồi gần nhất: {{ $course->latest_evaluation_display }}</span>
                                </div>
                                <div class="student-evaluation-class-card__metrics">
                                    <span><strong>{{ number_format($course->so_dg) }}</strong> đánh giá</span>
                                    <span class="student-evaluation-score">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <strong>{{ $course->avg_diem_display }}</strong>
                                        @if('—' !== $course->avg_diem_display)
                                            /5
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                <x-center.pagination :paginator="$courses" :query="request()->query()" item-label="khóa học" class="mt-3" />
            @endif
        </div>
    </div>
@endsection
