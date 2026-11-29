@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Lịch sử kiểm duyệt đánh giá')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/center-session-evaluations.css') }}">

    <div class="col-md-12 center-management-responsive evaluation-history-page">
        <x-center.page-header
            title="Lịch sử kiểm duyệt"
            :description="'Đánh giá #' . $id . ' · ' . number_format($history->total()) . ' thay đổi'"
            icon="fa-history"
            :action-url="route('ad.center.danhgia.index')"
            action-label="Danh sách đánh giá"
            action-icon="fa-arrow-left"
        />

        <section class="evaluation-history-panel" aria-labelledby="evaluation-history-title">
            <header class="evaluation-history-panel__header">
                <div>
                    <h2 id="evaluation-history-title"><i class="fa fa-history" aria-hidden="true"></i>Lịch sử thay đổi trạng thái</h2>
                    <p>Các thao tác kiểm duyệt của đánh giá được ghi lại theo thời gian.</p>
                </div>
                <span class="evaluation-history-count">{{ number_format($history->total()) }} thao tác</span>
            </header>

            @if($history->isEmpty())
                <x-center.empty-state
                    title="Chưa có lịch sử kiểm duyệt"
                    description="Các thay đổi trạng thái sẽ được ghi lại tại đây."
                    icon="fa-history"
                    style="display:block; margin:16px;"
                />
            @else
                <div class="evaluation-history-list">
                    @foreach($history as $entry)
                        <article class="evaluation-history-entry">
                            <div class="evaluation-history-entry__icon" aria-hidden="true">
                                <i class="fa fa-exchange"></i>
                            </div>
                            <div class="evaluation-history-entry__content">
                                <div class="evaluation-history-entry__heading">
                                    <div class="evaluation-history-action is-{{ $entry->status }}">
                                        <i class="fa {{ $entry->action_icon }}" aria-hidden="true"></i>
                                        <strong>{{ $entry->action_label }}</strong>
                                    </div>
                                    <time datetime="{{ $entry->created_at }}">{{ $entry->date_label }}</time>
                                </div>
                                <div class="evaluation-history-transition" aria-label="Thay đổi trạng thái">
                                    <span class="evaluation-history-transition__label">Từ</span>
                                    <span class="evaluation-moderation-status is-{{ $entry->previous_status }}">{{ $entry->previous_label }}</span>
                                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                                    <span class="evaluation-history-transition__label">Sang</span>
                                    <span class="evaluation-moderation-status is-{{ $entry->status }}">{{ $entry->status_label }}</span>
                                </div>
                                <div class="evaluation-history-entry__meta">
                                    <span class="evaluation-history-entry__actor">
                                        <i class="fa fa-user-o" aria-hidden="true"></i>
                                        <strong>{{ $entry->actor_name }}</strong>
                                    </span>
                                    @if($entry->actor_email && $entry->actor_email !== $entry->actor_name)
                                        <span class="evaluation-history-entry__actor-email">
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>{{ $entry->actor_email }}
                                        </span>
                                    @endif
                                </div>
                                @if($entry->reason)
                                    <p class="evaluation-history-entry__reason"><i class="fa fa-comment-o" aria-hidden="true"></i>{{ $entry->reason }}</p>
                                @else
                                    <p class="evaluation-history-entry__reason is-empty">Không có lý do được ghi nhận.</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <x-center.pagination :paginator="$history" :query="request()->query()" item-label="thao tác" />
    </div>
@endsection
