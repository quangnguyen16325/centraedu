<article class="student-evaluation-review">
    <div class="student-evaluation-review__avatar" style="{{ $evaluation->avatar_style ?? '' }}" aria-hidden="true">{{ $evaluation->display_initial }}</div>
    <div class="student-evaluation-review__content">
        <div class="student-evaluation-review__heading">
            <div class="student-evaluation-review__identity">
                <strong>{{ $evaluation->display_name }}</strong>
                <span class="evaluation-reviewer-badge {{ ($evaluation->is_teacher ?? false) ? 'is-teacher' : 'is-student' }}" style="font-size:11px;font-weight:600;padding:2px 8px;border-radius:6px;display:inline-block;{{ ($evaluation->is_teacher ?? false) ? 'background:#dbeafe;color:#1e40af;' : 'background:#fef3c7;color:#92400e;' }}">
                    {{ $evaluation->reviewer_label ?? (($evaluation->is_teacher ?? false) ? 'Giảng viên' : 'Học viên') }}
                </span>
                @if($evaluation->has_distinct_name)
                    <span>{{ $evaluation->email_or_masv }}</span>
                @endif
            </div>
            <time>{{ $evaluation->created_at_display }}</time>
        </div>

        <div class="student-evaluation-review__rating" aria-label="{{ number_format($evaluation->score, 1) }} trên 5 sao">
            @for($star = 1; $star <= 5; $star++)
                @if($evaluation->score >= $star)
                    <i class="fa fa-star" aria-hidden="true"></i>
                @elseif($evaluation->score >= $star - 0.5)
                    <i class="fa fa-star-half-o" aria-hidden="true"></i>
                @else
                    <i class="fa fa-star-o" aria-hidden="true"></i>
                @endif
            @endfor
            <strong>{{ number_format($evaluation->score, 1) }}/5</strong>
        </div>

        @if(!empty($evaluation->class_name) || !empty($evaluation->course_name) || !empty($evaluation->program_name))
            <div class="student-evaluation-review__context">
                @if(!empty($evaluation->class_name))
                    @if(!empty($evaluation->class_url))
                        <a href="{{ $evaluation->class_url }}" class="student-evaluation-review__chip">
                            <i class="fa fa-users" aria-hidden="true"></i>
                            {{ $evaluation->class_name }}
                            @if(!empty($evaluation->class_code))
                                <span>{{ $evaluation->class_code }}</span>
                            @endif
                        </a>
                    @else
                        <span class="student-evaluation-review__chip">
                            <i class="fa fa-users" aria-hidden="true"></i>
                            {{ $evaluation->class_name }}
                        </span>
                    @endif
                @endif
                @if(!empty($evaluation->course_name))
                    <span class="student-evaluation-review__chip">
                        <i class="fa fa-book" aria-hidden="true"></i>
                        {{ $evaluation->course_name }}
                    </span>
                @endif
                @if(!empty($evaluation->program_name))
                    <span class="student-evaluation-review__chip">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                        {{ $evaluation->program_name }}
                    </span>
                @endif
            </div>
        @endif

        @if(!empty($evaluation->criteria))
            <div class="evaluation-criteria-chips" style="display:flex;flex-wrap:wrap;gap:6px;margin:8px 0;">
                @foreach($evaluation->criteria as $crit)
                    <span style="display:inline-flex;align-items:center;gap:4px;background:#f8fafc;border:1px solid #e2e8f0;padding:3px 8px;border-radius:6px;font-size:11px;color:#334155;">
                        <span style="color:#64748b;">{{ $crit['label'] }}:</span>
                        <strong style="color:#047857;">{{ $crit['score'] }}</strong>
                    </span>
                @endforeach
            </div>
        @elseif($evaluation->nhan_xet)
            <div class="student-evaluation-review__comment">@include('trungtam.danhgia.partials.feedback_content', ['text' => $evaluation->nhan_xet])</div>
        @endif

        @if($evaluation->gop_y)
            <div class="student-evaluation-review__suggestion">
                <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                <div class="feedback-content-container"><strong>Góp ý:</strong> @include('trungtam.danhgia.partials.feedback_content', ['text' => $evaluation->gop_y])</div>
            </div>
        @endif

        @if(empty($evaluation->criteria) && !$evaluation->nhan_xet && !$evaluation->gop_y)
            <p class="student-evaluation-review__comment is-muted">{{ ($evaluation->is_teacher ?? false) ? 'Giảng viên' : 'Học viên' }} chỉ gửi điểm đánh giá.</p>
        @endif
    </div>
</article>
