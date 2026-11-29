@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', $pageTitle ?? 'Đánh giá chương trình học viên')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive student-evaluation-page">
        <x-center.page-header
            :title="$pageTitle"
            :description="$pageSubtitle"
            icon="fa-graduation-cap"
        />

        <x-center.stat-cards :items="[
            ['count' => $total_programs, 'label' => $totalProgramsLabel, 'icon' => 'fa-book', 'type' => 'primary'],
            ['count' => $avg_score > 0 ? $avg_score_display : '—', 'label' => $avgScoreLabel, 'icon' => 'fa-star', 'type' => 'warning'],
            ['count' => $total_reviews, 'label' => 'Tổng lượt đánh giá', 'icon' => 'fa-comments', 'type' => 'success'],
        ]" />

        <x-center.filter-bar
            id="dgFilterForm"
            :action="route($indexRoute)"
            title="Bộ lọc"
            search-name="keyword"
            search-label="Tìm kiếm"
            :search-value="$filters['keyword'] ?? ''"
            :search-placeholder="$searchPlaceholder"
            :reset-url="route($indexRoute)"
        />

        <div id="dg-results" aria-live="polite">
            @if($programs->isEmpty())
                <x-center.empty-state
                    icon="fa-commenting-o"
                    :title="$emptyStateMessage"
                    style="display:block; margin:0;"
                />
            @else
                <section class="student-evaluation-class-list" aria-label="Danh sách đánh giá chương trình">
                    @foreach($programs as $program)
                        <article class="student-evaluation-class-card">
                            <div class="student-evaluation-class-card__icon" aria-hidden="true">
                                <i class="fa fa-graduation-cap"></i>
                            </div>
                            <div class="student-evaluation-class-card__content">
                                <div class="student-evaluation-class-card__heading">
                                    <div class="student-evaluation-class-card__title-wrap">
                                        <h3 title="{{ $program->ten }}">{{ $program->ten }}</h3>
                                        <span class="student-evaluation-code">{{ $program->code_display }}</span>
                                    </div>
                                    <a
                                        href="{{ $program->detail_url }}"
                                        class="student-evaluation-detail-btn student-evaluation-detail-btn--icon"
                                        aria-label="Xem đánh giá chương trình {{ $program->ten }}"
                                        title="Xem đánh giá chương trình {{ $program->ten }}"
                                    >
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div class="student-evaluation-class-card__meta">
                                    <span><i class="fa fa-users" aria-hidden="true"></i>{{ $program->class_count_display }}</span>
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i>Phản hồi gần nhất: {{ $program->latest_evaluation_display }}</span>
                                </div>
                                <div class="student-evaluation-class-card__metrics">
                                    <span><strong>{{ number_format($program->so_dg) }}</strong> đánh giá</span>
                                    <span class="student-evaluation-score">
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                        <strong>{{ $program->avg_diem_display }}</strong>
                                        @if('—' !== $program->avg_diem_display)
                                            /5
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                <x-center.pagination :paginator="$programs" :query="request()->query()" item-label="chương trình" class="mt-3" />
            @endif
        </div>
    </div>
@endsection
