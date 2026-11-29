<style>
    .cpd-outcomes-item{margin-bottom:0;border:1.5px solid #e2e8f0;border-radius:14px;overflow:hidden;background:#fff;transition:border-color .2s}
    .cpd-outcomes-item.open{border-color:#3b82f6}
    .cpd-outcomes-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;background:#f8fafc;cursor:pointer;user-select:none;transition:background .15s}
    .cpd-outcomes-header:hover{background:#f1f5f9}
    .cpd-outcomes-item.open .cpd-outcomes-header{background:#eff6ff}
    .cpd-outcomes-title{font-size:15px;font-weight:800;color:#0f172a}
    .cpd-outcomes-arrow{width:24px;height:24px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:12px;color:#2563eb;flex-shrink:0;transition:transform .25s,background .2s,color .2s}
    .cpd-outcomes-item.open .cpd-outcomes-arrow{transform:rotate(180deg);background:#2563eb;color:#fff}
    .cpd-outcomes-body{display:none;padding:20px;border-top:1px solid #e2e8f0}
    .cpd-outcomes-item.open .cpd-outcomes-body{display:block}
    .cpd-review-block-title{margin:0 0 16px;font-size:15px;font-weight:800;color:#0f172a}
    .cpd-review-summary{display:flex;gap:24px;align-items:center;flex-wrap:wrap;margin-bottom:20px;padding:22px 24px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px}
    .cpd-review-score{min-width:130px;text-align:center;padding-right:24px;border-right:1px solid #e2e8f0;display:flex;flex-direction:column;justify-content:center;flex-shrink:0}
    .cpd-review-score .score{font-size:44px;font-weight:900;color:#f59e0b;line-height:1;letter-spacing:-1px}
    .cpd-review-score .stars{color:#f59e0b;font-size:16px;margin:6px 0 4px;letter-spacing:2px}
    .cpd-review-score .count{font-size:13px;font-weight:700;color:#64748b}
    .cpd-review-bars{flex:1;min-width:200px;display:flex;flex-direction:column;justify-content:space-between}
    .cpd-review-bar-row{display:flex;align-items:center;gap:12px;margin-bottom:8px}
    .cpd-review-bar-label{width:60px;flex-shrink:0;font-size:13px;font-weight:700;color:#1e293b}
    .cpd-review-bar-track{flex:1;min-width:50px;height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden}
    .cpd-review-bar-fill{height:100%;background:linear-gradient(90deg,#fbbf24,#f59e0b);border-radius:999px}
    .cpd-review-bar-meta{flex-shrink:0;text-align:right;font-size:12.5px;font-weight:700;color:#334155;white-space:nowrap}
    .cpd-review-total{margin-top:10px;padding-top:12px;border-top:1px dashed #cbd5e1;display:flex;align-items:center;justify-content:space-between;font-size:13px;font-weight:700;color:#475569}
    .cpd-review-total strong{color:#0f172a;font-size:14px;font-weight:800}
    .cpd-review-item{display:flex;gap:16px;padding:18px 0;border-bottom:1px solid #f1f5f9}
    .cpd-review-item:last-child{border-bottom:none}
    .cpd-review-avatar,.cpd-review-avatar-fallback{width:46px;height:46px;border-radius:50%;flex-shrink:0}
    .cpd-review-avatar{object-fit:cover;border:1px solid #e2e8f0}
    .cpd-review-avatar-fallback{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1e293b,#0f172a);color:#fff;font-weight:700;font-size:16px}
    .cpd-review-body{flex:1;min-width:0}
    .cpd-review-head{display:flex;justify-content:space-between;gap:12px;align-items:flex-start;margin-bottom:8px;flex-wrap:wrap}
    .cpd-review-name{font-size:15px;font-weight:700;color:#0f172a}
    .cpd-review-course{font-size:12.5px;font-weight:600;color:#64748b;margin-top:2px}
    .cpd-review-meta{text-align:right}
    .cpd-review-meta .stars{color:#f59e0b;font-size:15px;letter-spacing:1px}
    .cpd-review-meta .date{font-size:12.5px;font-weight:600;color:#64748b;margin-top:4px}
    .cpd-review-text{font-size:14px;color:#1e293b;line-height:1.6;margin:4px 0 0;white-space:pre-wrap;font-weight:500}
    .cpd-review-empty{text-align:center;padding:32px 16px;color:#64748b;font-size:14px}
    .cpd-review-empty-icon-wrap{width:56px;height:56px;border-radius:50%;background:#eff6ff;border:1px solid #dbeafe;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:22px;margin:0 auto 10px}
    .cpd-review-empty-text{font-size:14px;font-weight:600;color:#64748b}
    .cpd-review-list{margin-top:12px;border-top:1px solid #e2e8f0;padding-top:8px}

    @media (max-width: 768px) {
        .cpd-review-summary {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
            padding: 16px;
        }
        .cpd-review-score {
            min-width: 0;
            width: 100%;
            text-align: center;
            padding-right: 0;
            padding-bottom: 14px;
            border-right: none;
            border-bottom: 1px dashed #cbd5e1;
        }
        .cpd-review-bars {
            width: 100%;
            min-width: 0;
        }
        .cpd-review-bar-row {
            gap: 8px;
            margin-bottom: 8px;
        }
        .cpd-review-bar-label {
            width: 52px;
            font-size: 12px;
        }
        .cpd-review-bar-meta {
            font-size: 11.5px;
        }
        .cpd-review-bar-track {
            flex: 1;
            min-width: 40px;
        }
        .cpd-review-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .cpd-review-meta {
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .cpd-review-meta .date {
            margin-top: 0;
            font-size: 11.5px;
        }
    }
</style>

<div class="cpd-card" id="student-reviews" style="padding:16px">
    <div class="cpd-outcomes-item {{ $learningOutcomesOpenClass }}">
        <div class="cpd-outcomes-header" onclick="this.parentElement.classList.toggle('{{ $learningOutcomesOpenClass }}')">
            <div class="cpd-outcomes-title">{{ $learningOutcomesTitle }}</div>
            <div class="cpd-outcomes-arrow"><i class="fa fa-chevron-down"></i></div>
        </div>
        <div class="cpd-outcomes-body">
            <h4 class="cpd-review-block-title">⭐ {{ $studentReviewsTitle }}</h4>

            <div class="cpd-review-summary">
                <div class="cpd-review-score">
                    <div class="score">{{ $avgRatingDisplay }}</div>
                    <div class="stars">{{ $ratingStars }}</div>
                    <div class="count">{{ $reviewCount }} {{ $studentReviewsItemLabel }}</div>
                </div>
                <div class="cpd-review-bars">
                    @foreach($ratingDistRows as $row)
                        <div class="cpd-review-bar-row">
                            <div class="cpd-review-bar-label">{{ $row->label }}</div>
                            <div class="cpd-review-bar-track">
                                <div class="cpd-review-bar-fill" style="width:{{ $row->percent }}%"></div>
                            </div>
                            <div class="cpd-review-bar-meta">{{ $row->percentLabel }} · {{ $row->countLabel }}</div>
                        </div>
                    @endforeach
                    <div class="cpd-review-total">
                        <span>{{ $ratingBreakdownTotalLabel }}</span>
                        <strong>{{ $reviewCount }}</strong>
                    </div>
                </div>
            </div>

            @if($reviewCount === 0)
                <div class="cpd-review-empty">
                    <div class="cpd-review-empty-icon-wrap">
                        <i class="fa fa-comments-o"></i>
                    </div>
                    <div class="cpd-review-empty-text">{{ $studentReviewsEmptyMessage }}</div>
                </div>
            @else
                <div class="cpd-review-list">
                    @foreach($studentReviews as $review)
                        <div class="cpd-review-item">
                            @if($review->hasAvatar)
                                <img src="{{ $review->avatar }}" alt="{{ $review->name }}" class="cpd-review-avatar">
                            @else
                                <div class="cpd-review-avatar-fallback">{{ $review->initial }}</div>
                            @endif
                            <div class="cpd-review-body">
                                <div class="cpd-review-head">
                                    <div>
                                        <div class="cpd-review-name">{{ $review->name }}</div>
                                        @if($review->hasCourse)
                                            <div class="cpd-review-course">{{ $review->course }}</div>
                                        @endif
                                    </div>
                                    <div class="cpd-review-meta">
                                        <div class="stars">{{ $review->stars }}</div>
                                        <div class="date">{{ $review->date }}</div>
                                    </div>
                                </div>
                                @if($review->hasText)
                                    <p class="cpd-review-text">{{ $review->text }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <x-center.pagination
                        :paginator="$studentReviews"
                        :query="request()->query()"
                        :item-label="$studentReviewsItemLabel"
                    />
                </div>
            @endif
        </div>
    </div>
</div>
