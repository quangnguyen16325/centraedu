<link rel="stylesheet" href="{{ asset('css/center-student-evaluations.css') }}">

<div class="col-md-12 center-management-responsive student-evaluation-page">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-comments"
        :badge="$badge"
        :action-url="$backUrl"
        :action-label="$backLabel"
        action-icon="fa-arrow-left"
    />

    <x-center.stat-cards :items="$statCards" />

    <section class="student-evaluation-session-panel">
        <header class="student-evaluation-session-panel__header">
            <div>
                <h3><i class="fa fa-comments" aria-hidden="true"></i>{{ $panelTitle }}</h3>
            </div>
        </header>
        <div class="student-evaluation-session-panel__notice" role="note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <p>{{ $panelNote }}</p>
        </div>

        @if($reviews->isEmpty())
            <x-center.empty-state
                icon="fa-comment-o"
                :title="$emptyTitle"
                :description="$emptyMessage"
                style="display:block; margin:16px;"
            />
        @else
            <div class="student-evaluation-review-list student-evaluation-review-list--flat">
                @foreach($reviews as $evaluation)
                    @include('trungtam.danhgia.partials.student_review', ['evaluation' => $evaluation])
                @endforeach
            </div>

            <x-center.pagination :paginator="$reviews" :query="request()->query()" :item-label="$itemLabel" />
        @endif
    </section>
</div>
