@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Quản lý đánh giá lớp học')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-evaluations-overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/center-session-evaluations.css') }}">
    <script src="{{ asset('js/center-evaluation-moderation.js') }}" defer></script>

    <div class="col-md-12 center-management-responsive evaluation-overview-page">
        <x-center.page-header
            title="Đánh giá của giáo viên và học viên"
            description="Theo dõi nhận xét và góp ý từ giảng viên, học viên trong toàn trung tâm."
            icon="fa-star-half-o"
        />

        @include('trungtam.danhgia.partials.nav_tabs')

        <div id="evaluation-overview-stats">
        <x-center.stat-cards :items="[
            ['count' => number_format($statTotal), 'label' => 'Tổng đánh giá', 'icon' => 'fa-comments-o', 'type' => 'primary'],
            ['count' => $statAvg !== null ? number_format($statAvg, 1) . '/5' : '—', 'label' => 'Điểm TB · đang hiển thị', 'icon' => 'fa-star', 'type' => 'warning'],
            ['count' => number_format($statGv), 'label' => 'Từ giảng viên', 'icon' => 'fa-mortar-board', 'type' => 'info'],
            ['count' => number_format($statHv), 'label' => 'Từ học viên', 'icon' => 'fa-graduation-cap', 'type' => 'success'],
        ]" />
        </div>
        <details class="evaluation-stats-help">
            <summary><i class="fa fa-info-circle" aria-hidden="true"></i> Cách tính thống kê</summary>
            <p>Tổng đánh giá và số lượng từ giảng viên/học viên tính tất cả phản hồi phù hợp với bộ lọc, bao gồm đã ẩn và đánh dấu rác. Điểm trung bình chỉ tính phản hồi đang hiển thị trong kết quả lọc; nếu không có, hiển thị dấu —.</p>
        </details>
        @include('trungtam.danhgia.partials.feedback_messages')

        <x-center.filter-bar
            id="evaluationOverviewFilter"
            :action="route('ad.center.danhgia.index')"
            title="Bộ lọc"
            search-name="q"
            search-label="Tìm kiếm"
            :search-value="request('q', '')"
            search-placeholder="Email, mã, họ tên hoặc tên lớp..."
            :reset-url="route('ad.center.danhgia.index')"
        >
            <x-slot:fields>
                <x-center.searchable-select
                    id="evaluation-class-filter"
                    name="lhp_id"
                    label="Lớp học"
                    :options="$classOptions"
                    :selected="request('lhp_id')"
                    placeholder="Tất cả lớp học"
                    search-placeholder="Tìm lớp học..."
                />
                <x-center.form-select
                    id="evaluation-score-filter"
                    name="diem_so"
                    label="Mức sao"
                    :options="$starOptions"
                    :selected="request('diem_so')"
                    placeholder="Tất cả mức sao"
                />
                <x-center.form-select
                    id="evaluation-reviewer-filter"
                    name="loai"
                    label="Đối tượng đánh giá"
                    :options="$reviewerOptions"
                    :selected="request('loai')"
                    placeholder="Tất cả đối tượng"
                />
                <x-center.form-select id="evaluation-moderation-filter" name="moderation_status"
                    label="Kiểm duyệt" :options="$moderationOptions" :selected="request('moderation_status')"
                    placeholder="Tất cả trạng thái" />
                <div class="center-filter-field">
                    <label class="center-filter-label" for="evaluation-date-from_visible">Gửi từ ngày</label>
                    <x-center.form-date id="evaluation-date-from" name="date_from" :value="request('date_from')" label="Gửi từ ngày" />
                </div>
                <div class="center-filter-field">
                    <label class="center-filter-label" for="evaluation-date-to_visible">Đến ngày</label>
                    <x-center.form-date id="evaluation-date-to" name="date_to" :value="request('date_to')" label="Đến ngày" />
                    <small id="evaluation-date-error" class="evaluation-date-error" role="alert" hidden><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Đến ngày phải bằng hoặc sau Từ ngày.</small>
                </div>
                <x-center.form-select
                    id="evaluation-content-filter"
                    name="feedback_content"
                    label="Nội dung phản hồi"
                    :options="$feedbackContentOptions"
                    :selected="request('feedback_content')"
                    placeholder="Tất cả"
                />
            </x-slot:fields>
        </x-center.filter-bar>
        <p id="evaluation-load-status" class="evaluation-load-status" role="status" aria-live="polite" aria-atomic="true"></p>
        <div id="evaluation-overview-results">

        @if($reviews->isEmpty())
            <x-center.empty-state
                id="evaluationOverviewEmpty"
                icon="fa-star-half-o"
                title="Chưa có đánh giá phù hợp"
                description="Thử thay đổi từ khóa hoặc điều kiện lọc để xem các đánh giá khác."
                style="display:block; margin:0;"
            />
        @else
            <div class="evaluation-bulk-toolbar" data-bulk-toolbar hidden>
                <span data-selection-summary aria-live="polite"></span>
                <button type="button" class="center-filter-btn-reset" data-clear-selection>Bỏ chọn</button>
                <button type="button" class="center-filter-btn-submit" data-open-bulk>Kiểm duyệt (<span data-selected-count>0</span>)</button>
            </div>
            <dialog class="evaluation-moderation-dialog" id="evaluation-moderation-dialog" aria-labelledby="evaluation-moderation-title">
            <form id="evaluation-moderation-form" class="evaluation-moderation-form" method="POST" action="{{ route('ad.center.evaluations.moderate') }}" novalidate>
                @csrf
                <header class="evaluation-dialog-header">
                    <h3 id="evaluation-moderation-title">Kiểm duyệt đánh giá</h3>
                    <p data-moderation-target></p>
                </header>
                <div data-moderation-ids hidden></div>
                <div class="evaluation-dialog-body">
                <div class="evaluation-moderation-field">
                    <x-center.form-select id="evaluation-moderation-action" name="status"
                        label="Thao tác kiểm duyệt" :options="$moderationActionOptions"
                        :selected="old('status')" placeholder="Chọn thao tác" />
                    <small id="evaluation-moderation-action-error" class="evaluation-moderation-field-error" role="alert" hidden>Vui lòng chọn thao tác kiểm duyệt.</small>
                </div>
                <label class="evaluation-moderation-reason" for="evaluation-moderation-reason">Lý do kiểm duyệt
                    <textarea id="evaluation-moderation-reason" name="reason" rows="3" maxlength="1000" aria-describedby="evaluation-moderation-reason-error" placeholder="Nhập lý do kiểm duyệt để lưu vào lịch sử">{{ old('reason') }}</textarea>
                    <small id="evaluation-moderation-reason-error" class="evaluation-moderation-field-error" role="alert" hidden>Vui lòng nhập lý do kiểm duyệt.</small>
                </label>
                </div>
                <div class="evaluation-dialog-footer">
                <button class="center-filter-btn-reset" type="button" data-close-moderation>Hủy</button>
                <button class="center-filter-btn-submit" type="submit" data-moderation-submit>Xác nhận</button>
                </div>
            </form>
            </dialog>
            <section class="evaluation-overview-panel" aria-labelledby="evaluation-overview-title">
                <header class="evaluation-overview-panel__header">
                    <div>
                        <h2 id="evaluation-overview-title">
                            <i class="fa fa-comments-o" aria-hidden="true"></i>
                            Danh sách đánh giá
                        </h2>
                        <p>
                            {{ number_format($reviews->total()) }} đánh giá phù hợp
                            @if($reviews->total())
                                · Hiển thị {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }}
                            @endif
                        </p>
                    </div>
                    <label><input type="checkbox" data-evaluation-select-all> Chọn tất cả trên trang này</label>
                </header>

                <div class="evaluation-overview-list">
                    @foreach($reviews as $review)
                        <article class="evaluation-overview-card">
                            <div class="evaluation-overview-select-rail">
                                <label class="evaluation-overview-select" title="Chọn đánh giá của {{ $review->display_name }}">
                                    <input type="checkbox" value="{{ $review->id }}" data-evaluation-select aria-label="Chọn đánh giá của {{ $review->display_name }}">
                                </label>
                                <div class="evaluation-overview-avatar is-{{ $review->nguoi_danh_gia }}" aria-hidden="true" style="{{ $review->avatar_style ?? '' }}">
                                    {{ $review->display_initial }}
                                </div>
                            </div>

                            <div class="evaluation-overview-card__content">
                                <header class="evaluation-overview-card__header">
                                    <div class="evaluation-overview-author">
                                    <div class="evaluation-overview-identity">
                                        <div class="evaluation-overview-name-row">
                                            <span class="evaluation-overview-role is-{{ $review->nguoi_danh_gia }}">
                                                {{ $review->reviewer_label }}
                                            </span>
                                            <strong>{{ $review->display_name }}</strong>
                                            @if($review->has_distinct_full_name)
                                                <span>{{ $review->email_or_masv }}</span>
                                            @endif
                                        </div>
                                        <span class="evaluation-overview-class" title="{{ $review->ten_lop }}">
                                            <i class="fa fa-users" aria-hidden="true"></i>{{ $review->ten_lop }}
                                        </span>
                                    </div>
                                        <div class="evaluation-overview-rating" aria-label="{{ $review->diem_so_5 }} trên 5 sao">
                                            @for($star = 1; $star <= 5; $star++)
                                                <i class="fa {{ $star <= $review->diem_so_5 ? 'fa-star' : ($star - 0.5 <= $review->diem_so_5 ? 'fa-star-half-o' : 'fa-star-o') }}" aria-hidden="true"></i>
                                            @endfor
                                            <strong>{{ number_format($review->diem_so_5, 1) }}/5</strong>
                                        </div>
                                    </div>
                                    <div class="evaluation-overview-meta">
                                        <span class="evaluation-moderation-status is-{{ $review->moderation_status }}">{{ $review->moderation_label }}</span>
                                        <time datetime="{{ $review->created_at }}">
                                            <i class="fa fa-calendar-o" aria-hidden="true"></i>{{ $review->created_at_display }}
                                        </time>
                                    </div>
                                </header>

                                @if(!empty($review->criteria))
                                    <div class="evaluation-criteria-chips" style="display:flex;flex-wrap:wrap;gap:6px;margin:8px 0;">
                                        @foreach($review->criteria as $crit)
                                            <span style="display:inline-flex;align-items:center;gap:4px;background:#f8fafc;border:1px solid #e2e8f0;padding:3px 8px;border-radius:6px;font-size:11px;color:#334155;">
                                                <span style="color:#64748b;">{{ $crit['label'] }}:</span>
                                                <strong style="color:#047857;">{{ $crit['score'] }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                @elseif($review->nhan_xet)
                                    <div class="evaluation-overview-comment">@include('trungtam.danhgia.partials.feedback_content', ['text' => $review->nhan_xet])</div>
                                @endif

                                @if($review->gop_y)
                                    <div class="evaluation-overview-suggestion">
                                        <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                                        <div class="feedback-content-container"><strong>Góp ý:</strong> @include('trungtam.danhgia.partials.feedback_content', ['text' => $review->gop_y])</div>
                                    </div>
                                @endif

                                @if(empty($review->criteria) && !$review->nhan_xet && !$review->gop_y)
                                    <p class="evaluation-overview-comment is-muted">Người dùng chỉ gửi điểm đánh giá.</p>
                                @endif
                                <div class="evaluation-moderation-actions">
                                    <div class="evaluation-review-tools">
                                    <a class="center-filter-btn-reset" href="{{ route('ad.center.evaluations.history', $review->id) }}"><i class="fa fa-history" aria-hidden="true"></i> Lịch sử</a>
                                    <button type="button" class="center-filter-btn-reset" data-quick-moderation="{{ $review->id }}" data-reviewer="{{ $review->display_name }}">Kiểm duyệt</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <x-center.pagination :paginator="$reviews" :query="request()->query()" item-label="đánh giá" />
        @endif
        </div>
    </div>
@endsection
