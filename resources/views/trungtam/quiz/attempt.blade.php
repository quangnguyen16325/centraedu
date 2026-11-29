@extends(str_contains(request()->url(), 'gv/center') ? 'trungtam.center_gv_master' : (session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master'))
@section('page_title', 'Chi tiết bài làm')
@section('content')
<style>
    .ctr-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .ctr-card h4 {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 16px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .q-box {
        padding: 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 16px;
        background: #fafbfc;
        transition: all 0.2s ease;
    }

    .q-box.essay {
        border-left: 4px solid #f43f5e;
        background: #fff;
    }

    .ans-box {
        padding: 10px 14px;
        border-radius: 8px;
        margin-top: 8px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ans-box.correct {
        background: #f0fdf4;
        border: 1px solid #10b981;
        color: #166534;
    }

    .ans-box.incorrect {
        background: #fef2f2;
        border: 1px solid #ef4444;
        color: #991b1b;
    }

    .ans-box.selected {
        font-weight: 700;
    }

    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .marking-seq-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 18px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .quick-preset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 700;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .quick-preset-btn:hover {
        border-color: #f43f5e;
        color: #e11d48;
        background: #fff1f2;
    }

    .feedback-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .feedback-chip-btn:hover {
        border-color: var(--primary-color, #1E3A8A);
        color: var(--primary-color, #1E3A8A);
        background: #fff;
    }

    .audio-speed-btn {
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 700;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
    }
    .audio-speed-btn.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .q-nav-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .center-form-button {
        box-sizing: border-box;
        min-height: 40px;
        padding: 0 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none !important;
        cursor: pointer;
        line-height: 1.2;
        transition: background .2s, border-color .2s, box-shadow .2s, transform .2s;
    }
    .center-form-button--secondary {
        background: #ffffff !important;
        color: #475569 !important;
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .03);
    }
    .center-form-button--secondary:hover,
    .center-form-button--secondary:focus,
    .center-form-button--secondary:active {
        background: #f8fafc !important;
        color: #1e293b !important;
        border-color: #94a3b8 !important;
        text-decoration: none !important;
    }
    .center-form-button--primary {
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
        color: #ffffff !important;
        border: 0 !important;
        box-shadow: 0 3px 10px rgba(30, 58, 138, .2);
    }
    .center-form-button--primary:hover,
    .center-form-button--primary:focus,
    .center-form-button--primary:active {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(30, 58, 138, .3);
        transform: translateY(-1px);
        text-decoration: none !important;
    }
    .center-form-button:disabled,
    .center-form-button:disabled:hover,
    .center-form-button.disabled {
        opacity: 0.55 !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
        transform: none !important;
    }
</style>

<div style="width:100%">
    @php
        $isChapterMarking = str_contains(request()->url(), 'cham-bai-chapter');
        $isTeacherView = str_contains(request()->url(), 'gv/center') || session('is_center_gv');
        $backUrl = $isTeacherView
            ? ($isChapterMarking ? route('center.gv.marking_chapter_detail', $attempt->quiz_id) : url('/gv/center/cham-thi/quiz/' . $attempt->quiz_id))
            : url('/admincp/center/quiz/' . $attempt->quiz_id);
    @endphp
    <x-center.page-header
        :title="'Chi tiết bài làm: ' . ($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '')"
        :description="($attempt->quiz_title ?? '') . ' · MSV: ' . ($attempt->masv ?? '')"
        icon="fa-file-text-o"
        :action-url="$backUrl"
        action-label="Quay lại danh sách"
        action-icon="fa-arrow-left"
    />

    @if(isset($totalAttempts) && $totalAttempts > 1)
        @php
            $prevUrl = $prevAttemptId ? ($isChapterMarking ? route('center.gv.marking_chapter_attempt', $prevAttemptId) : route('center.gv.marking_attempt', $prevAttemptId)) : null;
            $nextUrl = $nextAttemptId ? ($isChapterMarking ? route('center.gv.marking_chapter_attempt', $nextAttemptId) : route('center.gv.marking_attempt', $nextAttemptId)) : null;
        @endphp
        <div class="marking-seq-bar">
            @if($prevUrl)
                <x-center.form-button :href="$prevUrl" variant="secondary" style="min-height:34px;padding:0 14px;font-size:12px">
                    <i class="fa fa-chevron-left"></i> Bài trước
                </x-center.form-button>
            @else
                <x-center.form-button type="button" variant="secondary" style="min-height:34px;padding:0 14px;font-size:12px;opacity:0.45;cursor:not-allowed" disabled>
                    <i class="fa fa-chevron-left"></i> Bài trước
                </x-center.form-button>
            @endif

            <div style="font-weight:700;font-size:13px;color:#334155">
                <i class="fa fa-user" style="color:var(--primary-color, #1E3A8A)"></i> Học viên <strong>{{ $currentPosition }}</strong> / {{ $totalAttempts }}
            </div>

            @if($nextUrl)
                <x-center.form-button :href="$nextUrl" variant="secondary" style="min-height:34px;padding:0 14px;font-size:12px">
                    Bài tiếp theo <i class="fa fa-chevron-right"></i>
                </x-center.form-button>
            @else
                <x-center.form-button type="button" variant="secondary" style="min-height:34px;padding:0 14px;font-size:12px;opacity:0.45;cursor:not-allowed" disabled>
                    Bài tiếp theo <i class="fa fa-chevron-right"></i>
                </x-center.form-button>
            @endif
        </div>
    @endif

    <div class="row">
        <!-- Sidebar cột trái: Điểm số, Thông tin học viên, Mục lục điều hướng -->
        <div class="col-md-4">
            <!-- Card 1: Kết quả -->
            <div class="ctr-card">
                <h4><i class="fa fa-info-circle text-primary"></i> Kết quả bài làm</h4>
                <div style="margin-bottom:12px">
                    <div style="font-size:11px;color:#64748b;margin-bottom:4px">Trạng thái chấm</div>
                    @if($attempt->grading_status === 'pending_essay')
                        <span class="badge-status" style="background:#fef3c7;color:#92400e">
                            <i class="fa fa-clock-o"></i> Chờ chấm tự luận
                        </span>
                    @else
                        <span class="badge-status" style="background:#d1fae5;color:#065f46">
                            <i class="fa fa-check-circle"></i> Đã chấm xong
                        </span>
                    @endif
                </div>
                <div class="row">
                    <div class="col-xs-6">
                        <div style="font-size:11px;color:#64748b">Điểm trắc nghiệm</div>
                        <div style="font-size:18px;font-weight:700;color:#6366f1">
                            <span id="live-mc-score">{{ number_format($attempt->mc_score_earned ?? 0, 2) }}</span> / {{ number_format($attempt->multiple_choice_score ?? $quiz->multiple_choice_score ?? 0, 2) }}
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <div style="font-size:11px;color:#64748b">Điểm tự luận</div>
                        <div style="font-size:18px;font-weight:700;color:#f43f5e">
                            <span id="live-essay-score">{{ number_format($attempt->essay_score_earned ?? 0, 2) }}</span> / {{ number_format($attempt->essay_score ?? $quiz->essay_score ?? 0, 2) }}
                        </div>
                    </div>
                </div>
                <hr style="margin:14px 0">
                <div style="text-align:center">
                    <div style="font-size:12px;color:#64748b">Tổng điểm bài thi</div>
                    <div style="font-size:32px;font-weight:800;color:#1e293b">
                        <span id="live-total-score">{{ number_format($attempt->score, 2) }}</span>
                        <span style="font-size:18px;color:#94a3b8">/{{ number_format($attempt->total_score, 2) }}</span>
                    </div>
                    <div id="live-score-hint" style="font-size:11px;color:#10b981;margin-top:6px;display:none;font-weight:600">
                        <i class="fa fa-bolt"></i> Điểm đang cập nhật tự động
                    </div>
                </div>
            </div>

            <!-- Card 2: Thông tin bài nộp -->
            <div class="ctr-card">
                <h4><i class="fa fa-user text-primary"></i> Thông tin học viên</h4>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
                    <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg, var(--primary-dark, #071026), var(--primary-color, #1E3A8A));color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:15px;flex-shrink:0">
                        {{ mb_substr(($attempt->ten ?? ($attempt->ten_sinhvien ?? 'S')), 0, 1) }}
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#1e293b">{{ trim(($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '')) ?: ($attempt->ten_sinhvien ?? '') }}</div>
                        <div style="font-size:12px;color:#64748b;font-family:monospace">{{ $attempt->masv ?? '' }}</div>
                    </div>
                </div>
                <div style="font-size:12px;color:#475569;display:flex;flex-direction:column;gap:8px;padding-top:10px;border-top:1px solid #f1f5f9">
                    <div style="display:flex;justify-content:space-between">
                        <span style="color:#64748b">Thời gian nộp:</span>
                        <strong style="color:#1e293b">{{ !empty($attempt->submitted_at) ? date('H:i d/m/Y', strtotime($attempt->submitted_at)) : '—' }}</strong>
                    </div>
                    @if(!empty($attempt->started_at) && !empty($attempt->submitted_at))
                        @php
                            $durationMin = max(1, round((strtotime($attempt->submitted_at) - strtotime($attempt->started_at)) / 60));
                        @endphp
                        <div style="display:flex;justify-content:space-between">
                            <span style="color:#64748b">Thời gian làm:</span>
                            <strong style="color:#1e293b">{{ $durationMin }} phút</strong>
                        </div>
                    @endif
                    <div style="display:flex;justify-content:space-between">
                        <span style="color:#64748b">Trắc nghiệm đúng:</span>
                        <strong style="color:#10b981">{{ $attempt->correct_count ?? 0 }} câu</strong>
                    </div>
                </div>
            </div>

            <!-- Card 3: Mục lục câu hỏi -->
            <div class="ctr-card" style="position:sticky;top:80px">
                <h4><i class="fa fa-th-list text-primary"></i> Mục lục câu hỏi</h4>
                <div style="display:flex;flex-direction:column;gap:6px;max-height:280px;overflow-y:auto;padding-right:4px">
                    @foreach($questions as $i => $q)
                        @php
                            $isManualQ = in_array($q->type, ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO', 'essay']);
                        @endphp
                        <a href="#question-{{ $q->id }}" class="q-nav-item">
                            <div style="display:flex;align-items:center;gap:8px">
                                <span style="font-weight:700">Câu {{ $i + 1 }}</span>
                                @if($isManualQ)
                                    <span style="background:#fff1f2;color:#be123c;font-size:10px;font-weight:700;padding:2px 6px;border-radius:4px">Tự luận</span>
                                @else
                                    <span style="background:#f0fdf4;color:#15803d;font-size:10px;font-weight:700;padding:2px 6px;border-radius:4px">Trắc nghiệm</span>
                                @endif
                            </div>
                            <span style="color:#64748b;font-weight:600">{{ $q->points }}đ</span>
                        </a>
                    @endforeach
                </div>
                <div style="margin-top:14px;padding-top:10px;border-top:1px solid #f1f5f9;font-size:11px;color:#64748b">
                    <i class="fa fa-keyboard-o"></i> Phím tắt: <kbd style="padding:2px 5px;background:#e2e8f0;color:#334155;border-radius:4px">Ctrl+S</kbd> (Lưu), <kbd style="padding:2px 5px;background:#e2e8f0;color:#334155;border-radius:4px">Alt+N</kbd> (Lưu &amp; Tiếp)
                </div>
            </div>
        </div>

        <!-- Cột phải: Form bài làm & Chấm điểm -->
        <div class="col-md-8">
            @php
            $formAction = $isTeacherView
                ? ($isChapterMarking ? route('center.gv.marking_chapter_save', $attempt->id) : route('center.gv.marking_save', $attempt->id))
                : "/admincp/center/quiz/attempt/{$attempt->id}/grade";
            @endphp
            <form id="marking-form" action="{{ $formAction }}" method="POST">
                @csrf
                <div class="ctr-card">
                    <h4><i class="fa fa-list text-primary"></i> Chi tiết câu trả lời &amp; Chấm điểm</h4>
                    @php
                    $manualGrades = json_decode((string)($attempt->manual_grades ?? ''), true) ?: [];
                    $isAdmin = session('emailtrungtam');
                    @endphp

                    @foreach($questions as $i => $q)
                    @php
                    $userAns = $submittedAnswers[$q->id] ?? null;
                    $manualTypes = ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO', 'essay'];
                    $isEssay = in_array($q->type, $manualTypes);
                    $savedScore = $manualGrades[$q->id] ?? 0;
                    @endphp
                    <div class="q-box {{ $isEssay ? 'essay' : '' }}" id="question-{{ $q->id }}">
                        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:10px">
                            <div style="font-weight:600;flex:1;font-size:14px;color:#0f172a">
                                <span style="color:var(--primary-color, #1E3A8A);font-weight:700">Câu {{ $i+1 }}:</span> {{ $q->content }}
                            </div>
                            <div style="font-size:11px;color:#64748b;background:#f1f5f9;padding:4px 10px;border-radius:6px;font-weight:700;margin-left:12px;white-space:nowrap">
                                Tối đa: {{ $q->points }}đ
                            </div>
                        </div>

                        @php $isRealUrl = is_string($userAns) && (str_starts_with($userAns, 'http') || str_starts_with($userAns, '/')); @endphp
                        @if($q->type === 'GHI_AM')
                            @if($isRealUrl)
                                <div style="background:#f8fafc;padding:12px 16px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:12px">
                                    <audio id="audio-q-{{ $q->id }}" src="{{ $userAns }}" controls style="width:100%"></audio>
                                    <div style="display:flex;align-items:center;gap:6px;margin-top:10px;flex-wrap:wrap">
                                        <span style="font-size:11px;color:#64748b;font-weight:600"><i class="fa fa-tachometer"></i> Tốc độ phát:</span>
                                        <button type="button" class="audio-speed-btn" data-audio="audio-q-{{ $q->id }}" data-speed="0.75">0.75x</button>
                                        <button type="button" class="audio-speed-btn active" data-audio="audio-q-{{ $q->id }}" data-speed="1.0">1.0x (Chuẩn)</button>
                                        <button type="button" class="audio-speed-btn" data-audio="audio-q-{{ $q->id }}" data-speed="1.25">1.25x</button>
                                        <button type="button" class="audio-speed-btn" data-audio="audio-q-{{ $q->id }}" data-speed="1.5">1.5x</button>
                                    </div>
                                </div>
                            @else
                                <div style="color:#94a3b8;font-style:italic;margin-bottom:12px">Sinh viên chưa nộp bản ghi âm.</div>
                            @endif

                        @elseif($q->type === 'TAI_FILE')
                            @if($isRealUrl)
                                <div style="background:#ecfdf5;padding:12px 16px;border-radius:10px;border:1px solid #10b981;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;gap:12px">
                                    <div style="display:flex;align-items:center;gap:10px">
                                        <i class="fa fa-file-pdf-o" style="font-size:24px;color:#059669"></i>
                                        <div>
                                            <div style="font-weight:700;color:#065f46;font-size:13px">Tập tin bài làm của sinh viên</div>
                                            <div style="font-size:11px;color:#047857">Nhấn để mở file xem hoặc tải về</div>
                                        </div>
                                    </div>
                                    <x-center.form-button :href="$userAns" target="_blank" variant="secondary" style="min-height:34px;padding:0 14px;font-size:12px;background:#10b981!important;color:#fff!important;border:none!important">
                                        <i class="fa fa-external-link"></i> Mở bài nộp
                                    </x-center.form-button>
                                </div>
                            @else
                                <div style="color:#94a3b8;font-style:italic;margin-bottom:12px">Sinh viên chưa tải file bài làm.</div>
                            @endif

                        @elseif($isEssay)
                            <div style="background:#fff;padding:14px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;white-space:pre-wrap;margin-bottom:12px;line-height:1.6;color:#1e293b">
                                {{ $userAns ?: '(Học viên không điền câu trả lời)' }}
                            </div>
                        @elseif($q->type === 'VUNG_NONG')
                            @php $opts = json_decode((string)$q->options_json, true) ?: []; @endphp
                            <div style="position:relative;display:inline-block;margin-bottom:12px">
                                <img src="{{ $opts['image'] ?? '' }}" style="max-width:100%;border-radius:10px">
                                @if(is_array($userAns) && isset($userAns['x'], $userAns['y']))
                                    <div style="position:absolute;left:{{ $userAns['x'] }}%;top:{{ $userAns['y'] }}%;width:20px;height:20px;border:3px solid #3b82f6;border-radius:50%;background:rgba(59,130,246,0.3);transform:translate(-50%,-50%)"></div>
                                @endif
                            </div>
                        @elseif($q->type === 'matching')
                            @foreach($q->answers as $a)
                                <div class="ans-box correct" style="display:flex;justify-content:space-between;margin-top:5px;font-size:12px">
                                    <span>{{ $a->content }}</span> <span>→ <b>{{ $a->match_content }}</b></span>
                                </div>
                                @php $selId = isset($userAns[$a->id]) ? (int)$userAns[$a->id] : null; @endphp
                                @if($selId)
                                    <div style="font-size:11px;margin-left:12px;color:{{ $selId === (int)$a->id ? '#059669' : '#dc2626' }}">
                                        Học viên chọn: {{ $q->answers->firstWhere('id', $selId)->match_content ?? '?' }}
                                    </div>
                                @endif
                            @endforeach
                        @else
                            @foreach($q->answers as $a)
                                @php
                                $isSelected = is_array($userAns) ? in_array($a->id, $userAns) : ((int)$userAns === (int)$a->id);
                                $cls = $a->is_correct ? 'correct' : ($isSelected ? 'incorrect' : '');
                                @endphp
                                <div class="ans-box {{ $cls }} {{ $isSelected ? 'selected' : '' }}" style="margin-top:5px;font-size:12px">
                                    @if($isSelected) <i class="fa fa-dot-circle-o"></i> @else <i class="fa fa-circle-o"></i> @endif
                                    {{ $a->content }}
                                </div>
                            @endforeach
                        @endif

                        <!-- Hướng dẫn chấm / Gợi ý đáp án nếu có -->
                        @if(!empty($q->explanation))
                            <div style="margin-top:10px;margin-bottom:12px">
                                <x-center.form-button
                                    type="button"
                                    variant="secondary"
                                    class="rubric-toggle-btn"
                                    data-target="rubric-{{ $q->id }}"
                                    style="min-height:36px;padding:0 16px;font-size:12.5px;font-weight:600">
                                    <i class="fa fa-lightbulb-o" style="color:#d97706"></i>
                                    <span>Hướng dẫn chấm &amp; Thang điểm gợi ý</span>
                                    <i class="fa fa-chevron-down" style="font-size:10px;margin-left:4px"></i>
                                </x-center.form-button>
                                <div id="rubric-{{ $q->id }}" style="display:none;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;padding:12px 16px;margin-top:8px;font-size:13px;color:#334155;line-height:1.6">
                                    <strong style="color:#0f172a"><i class="fa fa-info-circle text-primary"></i> Gợi ý đáp án / Tiêu chí:</strong>
                                    <div style="white-space:pre-wrap;margin-top:6px">{!! nl2br(e($q->explanation)) !!}</div>
                                </div>
                            </div>
                        @endif

                        @if($isEssay)
                            <!-- Khung chấm điểm cho câu tự luận -->
                            <div style="background:#f8fafc;padding:14px;border-radius:10px;border:1px solid #e2e8f0;margin-top:10px">
                                <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap">
                                    <div style="font-weight:700;color:#1e293b;font-size:12px;text-transform:uppercase">
                                        <i class="fa fa-pencil" style="color:var(--primary-color, #1E3A8A)"></i> Chấm điểm:
                                    </div>
                                    <div style="display:flex;align-items:center;gap:6px">
                                        <input type="number" step="0.1" name="manual_grades[{{ $q->id }}]" id="grade-input-{{ $q->id }}"
                                            class="form-control essay-grade-input"
                                            style="width:90px;border-radius:6px;font-weight:700;color:#0f172a;border-color:#cbd5e1;font-size:14px"
                                            value="{{ $savedScore }}" min="0" max="{{ $q->points }}" {{ $isAdmin ? 'readonly' : '' }}>
                                        <span style="font-size:12px;color:#64748b;font-weight:600">/ {{ $q->points }}đ</span>
                                    </div>
                                    @if(!$isAdmin)
                                        <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;margin-left:auto">
                                            <span style="font-size:11px;color:#64748b;font-weight:600">Chọn nhanh:</span>
                                            <button type="button" class="quick-preset-btn" data-qid="{{ $q->id }}" data-val="{{ $q->points }}">Max ({{ $q->points }}đ)</button>
                                            <button type="button" class="quick-preset-btn" data-qid="{{ $q->id }}" data-val="{{ round($q->points * 0.75, 1) }}">75% ({{ round($q->points * 0.75, 1) }}đ)</button>
                                            <button type="button" class="quick-preset-btn" data-qid="{{ $q->id }}" data-val="{{ round($q->points * 0.5, 1) }}">50% ({{ round($q->points * 0.5, 1) }}đ)</button>
                                            <button type="button" class="quick-preset-btn" data-qid="{{ $q->id }}" data-val="{{ round($q->points * 0.25, 1) }}">25% ({{ round($q->points * 0.25, 1) }}đ)</button>
                                            <button type="button" class="quick-preset-btn" data-qid="{{ $q->id }}" data-val="0">0đ</button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    @endforeach

                    <!-- Góp ý của giảng viên -->
                    <div class="ctr-card" style="margin-top:20px">
                        <h4><i class="fa fa-commenting text-primary"></i> Góp ý của giảng viên</h4>
                        @if(!$isAdmin)
                            <div style="margin-bottom:12px">
                                <div style="font-size:11px;color:#64748b;font-weight:700;text-transform:uppercase;margin-bottom:6px">
                                    <i class="fa fa-magic text-warning"></i> Mẫu nhận xét nhanh (nhấn để chèn):
                                </div>
                                <div style="display:flex;flex-wrap:wrap;gap:6px">
                                    <button type="button" class="feedback-chip-btn" data-text="Làm bài rất tốt, lập luận rõ ràng và chính xác.">👏 Rất tốt, lập luận rõ ràng</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Nắm vững kiến thức trọng tâm của bài học.">🎯 Nắm vững kiến thức trọng tâm</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Cần trình bày chi tiết và rõ ràng hơn.">📝 Cần trình bày chi tiết hơn</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Cần chú ý lỗi ngữ pháp và diễn đạt tự nhiên hơn.">⚠️ Chú ý ngữ pháp &amp; diễn đạt</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Cần bổ sung thêm ví dụ và dẫn chứng thực tế.">💡 Bổ sung ví dụ thực tế</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Phát âm khá chuẩn, chú ý ngắt nghỉ và ngữ điệu câu.">🗣️ Phát âm tốt, lưu ý ngữ điệu</button>
                                    <button type="button" class="feedback-chip-btn" data-text="Nộp bài đúng hạn, tinh thần học tập rất tích cực.">⭐ Tinh thần học tập tích cực</button>
                                </div>
                            </div>
                        @endif
                        <textarea name="teacher_feedback" id="teacher-feedback-textarea" class="form-control" rows="4"
                            placeholder="Nhập góp ý cho sinh viên tại đây hoặc nhấn các mẫu nhận xét phía trên..." {{ $isAdmin ? 'readonly' : '' }}>{{ $attempt->teacher_feedback ?? '' }}</textarea>
                    </div>

                    @if(!$isAdmin)
                        <div style="margin-top:30px;padding-top:20px;border-top:2px solid #f1f5f9;display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap">
                            <x-center.form-button type="submit" id="btn-save-alone" name="action" value="save"
                                variant="secondary" style="min-height:44px;padding:0 24px">
                                <i class="fa fa-save"></i> LƯU KẾT QUẢ
                            </x-center.form-button>
                            @if(isset($nextAttemptId) && $nextAttemptId)
                                <input type="hidden" name="next_attempt_id" value="{{ $nextAttemptId }}">
                                <x-center.form-button type="submit" id="btn-save-and-next" name="action" value="save_and_next"
                                    variant="primary" style="min-height:44px;padding:0 28px">
                                    LƯU &amp; SANG BÀI TIẾP THEO <i class="fa fa-chevron-right"></i>
                                </x-center.form-button>
                            @endif
                        </div>
                    @else
                        <div style="margin-top:30px;padding:20px;border-radius:12px;background:#f8fafc;border:1px dashed #cbd5e1;text-align:center;color:#64748b;font-size:13px">
                            <i class="fa fa-info-circle"></i> Tài khoản Admin chỉ có quyền xem bài làm, không có quyền chấm điểm thay giáo viên.
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mcScore = parseFloat("{{ (float)$attempt->mc_score_earned }}") || 0;
    const maxTotalScore = parseFloat("{{ (float)$attempt->total_score }}") || 10;
    const essayInputs = document.querySelectorAll('input.essay-grade-input');
    const liveEssayEl = document.getElementById('live-essay-score');
    const liveTotalEl = document.getElementById('live-total-score');
    const liveHintEl = document.getElementById('live-score-hint');

    function updateLiveScore() {
        let totalEssay = 0;
        essayInputs.forEach(function (input) {
            const val = parseFloat(input.value) || 0;
            const max = parseFloat(input.getAttribute('max')) || 0;
            if (val > max) {
                input.style.borderColor = '#ef4444';
                input.style.background = '#fef2f2';
            } else {
                input.style.borderColor = '#fda4af';
                input.style.background = '#fff';
            }
            totalEssay += val;
        });

        let total = mcScore + totalEssay;
        if (total > maxTotalScore) {
            total = maxTotalScore;
        }

        if (liveEssayEl) {
            liveEssayEl.textContent = totalEssay.toFixed(2);
        }
        if (liveTotalEl) {
            liveTotalEl.textContent = total.toFixed(2);
        }
        if (liveHintEl) {
            liveHintEl.style.display = 'block';
        }
    }

    essayInputs.forEach(function (input) {
        input.addEventListener('input', updateLiveScore);
        input.addEventListener('change', updateLiveScore);
    });

    // Quick score preset buttons
    document.querySelectorAll('.quick-preset-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const qid = this.getAttribute('data-qid');
            const scoreVal = this.getAttribute('data-val');
            const targetInput = document.getElementById('grade-input-' + qid);
            if (targetInput) {
                targetInput.value = scoreVal;
                targetInput.dispatchEvent(new Event('input'));
            }
        });
    });

    // Rubric toggle
    document.querySelectorAll('.rubric-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                if (targetEl.style.display === 'none' || targetEl.style.display === '') {
                    targetEl.style.display = 'block';
                    this.innerHTML = '<i class="fa fa-lightbulb-o" style="color:#d97706"></i> <span>Ẩn hướng dẫn chấm</span> <i class="fa fa-chevron-up" style="font-size:10px;margin-left:4px"></i>';
                } else {
                    targetEl.style.display = 'none';
                    this.innerHTML = '<i class="fa fa-lightbulb-o" style="color:#d97706"></i> <span>Hướng dẫn chấm &amp; Thang điểm gợi ý</span> <i class="fa fa-chevron-down" style="font-size:10px;margin-left:4px"></i>';
                }
            }
        });
    });

    // Audio playback speed controls
    document.querySelectorAll('.audio-speed-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const audioId = this.getAttribute('data-audio');
            const speed = parseFloat(this.getAttribute('data-speed')) || 1.0;
            const audioEl = document.getElementById(audioId);
            if (audioEl) {
                audioEl.playbackRate = speed;
                this.parentElement.querySelectorAll('.audio-speed-btn').forEach(function (b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
            }
        });
    });

    // Quick feedback chips
    const feedbackTextarea = document.getElementById('teacher-feedback-textarea');
    document.querySelectorAll('.feedback-chip-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!feedbackTextarea) return;
            const textToAppend = this.getAttribute('data-text');
            const currentVal = feedbackTextarea.value.trim();
            if (currentVal.length > 0) {
                feedbackTextarea.value = currentVal + '\n' + textToAppend;
            } else {
                feedbackTextarea.value = textToAppend;
            }
            feedbackTextarea.focus();
        });
    });

    // Keyboard Shortcuts
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const saveBtn = document.getElementById('btn-save-alone');
            if (saveBtn) {
                saveBtn.click();
            }
        } else if ((e.ctrlKey && e.key === 'Enter') || (e.altKey && (e.key === 'n' || e.key === 'N'))) {
            e.preventDefault();
            const nextBtn = document.getElementById('btn-save-and-next');
            if (nextBtn) {
                nextBtn.click();
            } else {
                const saveBtn = document.getElementById('btn-save-alone');
                if (saveBtn) {
                    saveBtn.click();
                }
            }
        }
    });
});
</script>
@stop