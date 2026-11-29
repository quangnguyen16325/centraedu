{{-- Reusable session card partial for SV final exam portal --}}
@php
    $sessAttempts = isset($sessionAttempts[$sess->exam_id]) ? collect($sessionAttempts[$sess->exam_id]) : collect();
    $completedAttempts = $sessAttempts->whereIn('status', ['submitted', 'graded']);
    $bestScore = $completedAttempts->max('score');
    $hasCompleted = $completedAttempts->count() > 0;
    $canRetry = $completedAttempts->count() < $sess->max_attempts;

    $policyLabel = match($sess->grading_policy) {
        'highest' => 'Điểm cao nhất',
        'latest' => 'Lần cuối',
        'average' => 'Trung bình',
        default => $sess->grading_policy,
    };
@endphp
<div class="session-card {{ $cardClass }}">
    <div style="display:flex; justify-content:space-between; align-items:start; flex-wrap:wrap; gap:12px">
        <div style="flex:1; min-width:200px">
            <h4>{{ $sess->exam_title }}</h4>
            <div class="exam-meta">
                <span><i class="fa fa-book"></i> {{ $sess->tenhocphan ?? '' }}</span>
                <span><i class="fa fa-users"></i> {{ $sess->tenlop ?? '' }}</span>
            </div>
            <div class="exam-meta">
                <span><i class="fa fa-clock-o"></i> {{ $sess->duration_minutes }} phút</span>
                <span><i class="fa fa-repeat"></i> {{ $sess->max_attempts }} lượt ({{ $policyLabel }})</span>
                @if($sess->location)
                <span><i class="fa fa-map-marker"></i> {{ $sess->location }}</span>
                @endif
            </div>
            <div class="exam-meta" style="margin-bottom:0">
                <span>
                    <i class="fa fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($sess->start_time)->format('d/m/Y H:i') }}
                    → {{ \Carbon\Carbon::parse($sess->end_time)->format('d/m/Y H:i') }}
                </span>
            </div>
            @if($isUpcoming)
            <div style="margin-top:8px">
                <span class="countdown" data-target="{{ $sess->start_time }}">
                    ⏳ Còn <span class="cd-text">đang tính...</span>
                </span>
            </div>
            @endif
        </div>
        <div style="text-align:right; min-width:160px; padding-top:4px">
            @if($hasCompleted)
                <div class="score-display {{ $bestScore >= ($sess->pass_score ?? 5) ? 'pass' : 'fail' }}">
                    {{ number_format($bestScore, 1) }}<span style="font-size:13px; font-weight:normal">/10</span>
                </div>
                <span class="{{ $bestScore >= ($sess->pass_score ?? 5) ? 'badge-pass' : 'badge-fail' }}">
                    {{ $bestScore >= ($sess->pass_score ?? 5) ? '✅ Đạt' : '❌ Không đạt' }}
                </span>
                <div style="font-size:11px; color:#64748b; margin-top:4px">{{ $completedAttempts->count() }}/{{ $sess->max_attempts }} lượt đã thi</div>
                @if($canRetry && $isOpen)
                <a href="{{ route('sv.examfinal.show', $sess->id) }}" class="btn btn-warning btn-sm" style="margin-top:6px; border-radius:6px; width:100%"><i class="fa fa-repeat"></i> Thi lại</a>
                @endif
            @elseif($isOpen)
                <span class="badge-pending" style="font-size:13px">Chưa thi</span>
                <br>
                <a href="{{ route('sv.examfinal.show', $sess->id) }}" class="btn btn-danger btn-sm" style="margin-top:8px; border-radius:6px; width:100%"><i class="fa fa-pencil"></i> Vào thi ngay</a>
            @elseif($isUpcoming)
                <span class="badge-scheduled" style="font-size:13px">Chưa đến giờ</span>
            @else
                @if($hasCompleted)
                <div class="score-display {{ $bestScore >= ($sess->pass_score ?? 5) ? 'pass' : 'fail' }}">
                    {{ number_format($bestScore, 1) }}/10
                </div>
                @else
                <span style="color:#94a3b8; font-size:12px">Không tham gia</span>
                @endif
            @endif
        </div>
    </div>
</div>
