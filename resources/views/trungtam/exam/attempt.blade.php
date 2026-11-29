@extends(str_contains(request()->url(), 'gv/center') ? 'trungtam.center_gv_master' : (session('emailtrungtam') ?
'trungtam.center_admin_master' : 'admincp.ad_master'))
@section('page_title', 'Chi tiết bài thi')
@section('content')

<style>
    /* Design Tokens */
    :root {
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-300: #cbd5e1;
        --slate-400: #94a3b8;
        --slate-500: #64748b;
        --slate-700: #334155;
        --slate-900: #0f172a;
        --primary-indigo: var(--primary-color, #0d1b3d);
        --primary-indigo-hover: var(--primary-dark, #071026);
        --success-emerald: #10b981;
        --success-emerald-bg: #ecfdf5;
        --danger-rose: #f43f5e;
        --danger-rose-bg: #fff1f2;
        --warning-amber: #f59e0b;
        --warning-amber-bg: #fffbeb;
        --info-blue: #3b82f6;
        --info-blue-bg: #eff6ff;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        --card-shadow-hover: 0 20px 35px -5px rgba(0, 0, 0, 0.08), 0 12px 16px -6px rgba(0, 0, 0, 0.08);
    }

    /* Page Layout wrapper */
    .grading-workspace {
        margin-top: 10px;
    }

    .ctr-header-modern {
        background: linear-gradient(110deg, var(--primary-dark, #071026), var(--primary-color, #0d1b3d));
        border-radius: 20px;
        padding: 18px 22px;
        margin-bottom: 18px;
        color: #fff;
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
        position: relative;
        overflow: hidden;
    }

    .ctr-header-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ctr-header-modern .student-badge {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        padding: 3px 10px;
        border-radius: 20px;
        font-family: monospace;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    /* Card styling */
    .ctr-card-modern {
        background: #fff;
        border-radius: 20px;
        border: 1px solid var(--slate-200);
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ctr-card-modern:hover {
        box-shadow: var(--card-shadow-hover);
        border-color: var(--slate-300);
    }

    .ctr-card-modern h4 {
        font-size: 16px;
        font-weight: 700;
        color: var(--slate-900);
        margin: 0 0 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--slate-100);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Sticky left column styling */
    @media (min-width: 992px) {
        .sticky-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 72px; /* Accounting for top header space */
            max-height: calc(100vh - 92px);
            overflow-y: auto;
            padding-bottom: 20px;
            scrollbar-width: none; /* Hide scrollbar for clean aesthetics */
        }
        .sticky-sidebar::-webkit-scrollbar {
            display: none;
        }
    }

    /* Student Initials Avatar */
    .student-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--accent-color, #e60012);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
        font-weight: 700;
        box-shadow: 0 8px 16px rgba(15, 23, 42, 0.16);
    }

    /* Radial Score Progress Gauge */
    .radial-gauge-container {
        position: relative;
        width: 140px;
        height: 140px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .radial-gauge-text {
        position: absolute;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .radial-gauge-percent {
        font-size: 28px;
        font-weight: 900;
        color: var(--slate-900);
        line-height: 1;
    }

    .radial-gauge-label {
        font-size: 11px;
        color: var(--slate-500);
        margin-top: 4px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .progress-ring__circle {
        transition: stroke-dashoffset 0.4s ease-in-out, stroke 0.3s ease;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }

    /* Status Pills */
    .badge-status-modern {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .badge-status-modern::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        margin-right: 6px;
        display: inline-block;
    }

    /* Grid layout inside cards */
    .ctr-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .ctr-summary-box {
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 14px;
        padding: 12px;
    }

    .ctr-summary-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--slate-500);
        margin-bottom: 4px;
    }

    .ctr-summary-value {
        font-size: 18px;
        font-weight: 800;
        color: var(--slate-900);
        line-height: 1.2;
    }

    /* Content Filter Navigation */
    .filter-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 20px;
        background: var(--slate-100);
        padding: 5px;
        border-radius: 14px;
        border: 1px solid var(--slate-200);
    }

    .filter-tab-btn {
        flex: 1;
        border: none;
        background: transparent;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        color: var(--slate-500);
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .filter-tab-btn:hover {
        color: var(--slate-900);
        background: rgba(255, 255, 255, 0.4);
    }

    .filter-tab-btn.active {
        background: #fff;
        color: var(--primary-indigo);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    /* Questions container list styling */
    .q-box-modern {
        background: #fff;
        border-radius: 18px;
        border: 1px solid var(--slate-200);
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        transition: all 0.25s ease;
    }

    .q-box-modern:hover {
        border-color: var(--slate-300);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.02);
    }

    .q-box-modern.objective {
        border-left: 5px solid var(--info-blue);
    }

    .q-box-modern.manual {
        border-left: 5px solid var(--danger-rose);
    }

    /* Multiple-choice option row styling */
    .answer-option-modern {
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid var(--slate-200);
        margin-bottom: 8px;
        background: #fff;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .answer-option-modern:hover {
        border-color: var(--slate-300);
        background: var(--slate-50);
    }

    .answer-option-modern.selected {
        border-color: #93c5fd;
        background: var(--info-blue-bg);
    }

    .answer-option-modern.correct {
        border-color: #86efac;
        background: var(--success-emerald-bg);
    }

    .answer-option-modern.selected.correct {
        border-color: #86efac;
        background: #ecfdf5;
    }

    .answer-option-modern.selected.incorrect {
        border-color: #fca5a5;
        background: #fff5f5;
    }

    .essay-answer-display {
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        padding: 16px 20px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.8;
        color: var(--slate-700);
        white-space: pre-wrap;
        word-break: break-word;
        margin-bottom: 16px;
    }

    .file-attachment-card {
        background: var(--success-emerald-bg);
        border: 1px solid #a7f3d0;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .file-attachment-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .file-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #d1fae5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #065f46;
        font-size: 20px;
    }

    .audio-player-wrapper {
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    /* Grading Panel design */
    .manual-grade-row-modern {
        background: var(--danger-rose-bg);
        border: 1px solid #fda4af;
        padding: 16px 20px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        transition: all 0.25s ease;
    }

    .manual-grade-row-modern.graded {
        background: var(--success-emerald-bg);
        border-color: #a7f3d0;
    }

    .manual-grade-input-modern {
        width: 90px;
        border-radius: 10px;
        font-weight: 800;
        color: var(--danger-rose);
        border: 2px solid #fda4af;
        text-align: center;
        font-size: 18px;
        height: 44px;
        transition: all 0.2s ease;
    }

    .manual-grade-row-modern.graded .manual-grade-input-modern {
        color: var(--success-emerald);
        border-color: #a7f3d0;
    }

    .manual-grade-input-modern:focus {
        border-color: var(--primary-indigo);
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .manual-grade-input-modern[readonly] {
        background-color: var(--slate-100);
        border-color: var(--slate-200);
        color: var(--slate-500);
    }

    /* Quick Preset grading buttons */
    .preset-grades {
        display: flex;
        gap: 5px;
        margin-top: 8px;
    }

    .preset-btn {
        border: 1px solid #fda4af;
        background: #fff;
        color: var(--danger-rose);
        font-size: 11px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .manual-grade-row-modern.graded .preset-btn {
        border-color: #a7f3d0;
        color: var(--success-emerald);
    }

    .preset-btn:hover {
        background: #ffe4e6;
        border-color: var(--danger-rose);
    }

    .manual-grade-row-modern.graded .preset-btn:hover {
        background: #ecfdf5;
        border-color: var(--success-emerald);
    }

    /* Feedback Textbox */
    .feedback-box-modern {
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13px;
        border: 1px solid var(--slate-300);
        resize: vertical;
        transition: all 0.2s ease;
    }

    .feedback-box-modern:focus {
        border-color: var(--primary-indigo);
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Action buttons styles */
    .save-btn-modern {
        width: 100%;
        border-radius: 12px;
        padding: 14px;
        font-size: 15px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--primary-color, #0d1b3d), var(--primary-light, #1a2e5a));
        border: none;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.15);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .save-btn-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 15px 30px rgba(16, 185, 129, 0.25);
    }

    .save-btn-modern:active {
        transform: translateY(0);
    }
</style>

@php
    $isAdmin = (bool) session('emailtrungtam');
    $manualGrades = json_decode($attempt->manual_grades ?? '[]', true) ?: [];
    $objectiveQuestions = $objectiveQuestions ?? collect();
    $isObjectiveOnly = $manualQuestions->isEmpty() && $objectiveQuestions->isNotEmpty();
    $isPendingManualGrading = (bool) ($isPendingManualGrading ?? false);
    $pointsTotal = ((float) ($mcTotal ?? 0) + (float) ($essayTotal ?? 0)) > 0
        ? ((float) ($mcTotal ?? 0) + (float) ($essayTotal ?? 0))
        : (float) ($exam->total_score ?? 0);
@endphp

<x-center.page-header title="Chi tiết bài thi" icon="fa-file-text-o" />

<div class="col-md-12 grading-workspace">

    <div class="ctr-header-modern">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div style="display:flex;align-items:center;gap:16px">
                <div class="student-avatar">
                    {{ strtoupper(substr($attempt->ten ?? 'SV', 0, 2)) }}
                </div>
                <div>
                    <h3 style="margin:0;font-weight:800;font-size:18px;letter-spacing:-0.02em">
                        Bài làm của {{ ($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '') }}
                    </h3>
                    <p style="margin:6px 0 0;opacity:.85;font-size:13px;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <span><i class="fa fa-file-text-o"></i> {{ $exam->title ?? 'Đề thi' }}</span>
                        <span style="opacity:0.5">•</span>
                        <span>Mã SV: <span class="student-badge">{{ $attempt->masv }}</span></span>
                        <span style="opacity:0.5">•</span>
                        <span><i class="fa fa-clock-o"></i> Nộp: {{ !empty($attempt->submitted_at) ? date('H:i d/m/Y', strtotime($attempt->submitted_at)) : '—' }}</span>
                    </p>
                </div>
            </div>
            @if(!empty($backUrl))
            <x-center.form-button :href="$backUrl"><i class="fa fa-arrow-left"></i> Quay lại</x-center.form-button>
            @endif
        </div>
    </div>

    @if(session('flash_message'))
    <div class="alert alert-success" style="border-radius:12px;border:none;background:var(--success-emerald-bg);color:#065f46;padding:16px;box-shadow:0 4px 12px rgba(16,185,129,0.08);margin-bottom:20px">
        <i class="fa fa-check-circle"></i> {{ session('flash_message') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger" style="border-radius:12px;border:none;background:var(--danger-rose-bg);color:#991b1b;padding:16px;box-shadow:0 4px 12px rgba(244,63,94,0.08);margin-bottom:20px">
        <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    <!-- Workspace split -->
    <form action="{{ route('center.gv.exam.attempt.grade', ['examId' => $exam->id, 'attemptId' => $attempt->id]) }}" method="POST"
        id="manual-grade-form"
        data-mc-earned="{{ (float) ($mcEarned ?? 0) }}"
        data-points-total="{{ $pointsTotal }}"
        data-pass-score="{{ (float) ($exam->pass_score ?? 0) }}"
        data-pass-points="{{ (float) ($passPoints ?? 0) }}"
        data-section-cutoff-failed="{{ !empty($failedSections) ? '1' : '0' }}"
        data-pending-manual-grading="{{ $isPendingManualGrading ? '1' : '0' }}">
        @csrf

        <div class="row">

            <!-- Left sidebar (Sticky workspace controls) -->
            <div class="col-md-4">
                <div class="sticky-sidebar">

                    <!-- Grading Status & Dynamic Score Gauge -->
                    <div class="ctr-card-modern" style="text-align: center;">
                        <h4><i class="fa fa-trophy" style="color:var(--warning-amber)"></i> Tổng quan kết quả</h4>

                        <div style="margin-bottom:18px">
                            <div style="font-size:11px;color:var(--slate-500);text-transform:uppercase;letter-spacing:0.04em;margin-bottom:6px">Trạng thái kết quả</div>
                            <div style="display:flex;justify-content:center">
                                @if($isPendingManualGrading)
                                <span class="badge-status-modern" id="grading-status-badge" style="background:var(--warning-amber-bg);color:var(--warning-amber)">Chờ chấm tự luận</span>
                                @else
                                <span class="badge-status-modern" id="grading-status-badge" style="background:var(--success-emerald-bg);color:var(--success-emerald)">Đã có kết quả</span>
                                @endif
                            </div>
                        </div>

                        <!-- Progress Circle Gauge -->
                        <div class="radial-gauge-container">
                            <svg class="progress-ring" width="140" height="140">
                                <circle stroke="var(--slate-100)" stroke-width="9" fill="transparent" r="58" cx="70" cy="70" />
                                <circle class="progress-ring__circle" id="score-ring" stroke="var(--success-emerald)" stroke-width="9" fill="transparent" r="58" cx="70" cy="70"
                                        stroke-dasharray="364.42" stroke-dashoffset="364.42" stroke-linecap="round" />
                            </svg>
                            <div class="radial-gauge-text">
                                <span class="radial-gauge-percent" id="final-percent">{{ number_format((float) ($finalPercent ?? 0), 1) }}%</span>
                                <span class="radial-gauge-label" id="pass-badge" style="font-weight: 800; font-size: 11px;">
                                    {{ $isPendingManualGrading ? 'Tạm tính' : (($isPassed ?? false) ? 'Đạt' : 'Chưa đạt') }}
                                </span>
                            </div>
                        </div>

                        <div style="font-size:12px;color:var(--slate-500);margin-bottom:16px;font-weight:600">
                            Yêu cầu đạt: <span style="color:var(--slate-900);font-weight:700"><span id="pass-points">{{ number_format((float) ($passPoints ?? 0), 2) }}</span>đ</span>
                            ({{ number_format((float) ($exam->pass_score ?? 0), 2) }}%)
                        </div>

                        <!-- Grade categories breakdown -->
                        <div class="ctr-summary-grid" style="grid-template-columns:{{ $manualQuestions->isNotEmpty() ? 'repeat(2,minmax(0,1fr))' : '1fr' }}">
                            <div class="ctr-summary-box">
                                <div class="ctr-summary-label">Trắc nghiệm</div>
                                <div class="ctr-summary-value" style="color:var(--info-blue)">
                                    <span id="mc-earned">{{ number_format((float) ($mcEarned ?? 0), 2) }}</span>
                                    <span style="font-size:13px;color:var(--slate-400)">/ <span id="mc-total">{{ number_format((float) ($mcTotal ?? 0), 2) }}</span></span>
                                </div>
                            </div>
                            @if($manualQuestions->isNotEmpty())
                            <div class="ctr-summary-box">
                                <div class="ctr-summary-label">Tự luận</div>
                                <div class="ctr-summary-value" style="color:var(--danger-rose)">
                                    <span id="essay-earned">{{ number_format((float) ($essayEarned ?? 0), 2) }}</span>
                                    <span style="font-size:13px;color:var(--slate-400)">/ <span id="essay-total">{{ number_format((float) ($essayTotal ?? 0), 2) }}</span></span>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--slate-100); text-align: left; font-size: 13px; color: var(--slate-500)">
                            @if($isPendingManualGrading)
                            <div class="alert alert-warning" style="margin: 0; padding: 10px; border-radius: 8px; font-size: 11px; line-height: 1.5; border: none; background: var(--warning-amber-bg); color: #b45309">
                                <i class="fa fa-info-circle"></i> Kết quả hiển thị đang được tính tạm thời theo phần trắc nghiệm. Cần nhập đầy đủ điểm các câu tự luận.
                            </div>
                            @else
                            <div style="display:flex; justify-content:space-between; font-weight:700">
                                <span>Tổng điểm chính thức:</span>
                                <span style="color:var(--slate-900)">
                                    <span id="points-earned">{{ number_format((float) (($mcEarned ?? 0) + ($essayEarned ?? 0)), 2) }}</span>
                                    /
                                    <span id="points-total">{{ number_format($pointsTotal, 2) }}</span>đ
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Teacher Comments and Feedback Card -->
                    @if($manualQuestions->isNotEmpty())
                    <div class="ctr-card-modern">
                        <h4><i class="fa fa-commenting" style="color:var(--primary-indigo)"></i> Phản hồi giảng viên</h4>
                        <div style="margin-bottom:10px;font-size:12px;color:var(--slate-500)">Nhập nhận xét chi tiết gửi đến học viên:</div>
                        <textarea name="teacher_feedback" class="form-control feedback-box-modern" rows="5"
                            placeholder="Nhập nhận xét hoặc lưu ý cho sinh viên tại đây..." {{ $isAdmin ? 'readonly' : '' }}>{{ $attempt->teacher_feedback ?? '' }}</textarea>
                    </div>

                    <!-- Save & Submit Card -->
                    @if(!$isAdmin)
                    <div class="ctr-card-modern" style="padding: 16px; background: var(--slate-50);">
                        <button type="submit" class="save-btn-modern" onclick="return confirm('Xác nhận lưu kết quả chấm điểm này?')">
                            <i class="fa fa-save"></i> LƯU KẾT QUẢ CHẤM
                        </button>
                        <div style="font-size:11px;color:var(--slate-500);text-align:center;margin-top:10px;line-height:1.4">
                            * Điểm số sẽ được đồng bộ và cập nhật ngay vào bảng điểm học phần.
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Right Column (List of exam questions) -->
            <div class="col-md-8">

                <!-- Content Filter Tabs -->
                <div class="filter-tabs">
                    <button type="button" class="filter-tab-btn active" data-filter="all">
                        <i class="fa fa-list"></i> Tất cả ({{ $objectiveQuestions->count() + $manualQuestions->count() }})
                    </button>
                    @if($objectiveQuestions->isNotEmpty())
                    <button type="button" class="filter-tab-btn" data-filter="objective">
                        <i class="fa fa-check-square-o"></i> Trắc nghiệm ({{ $objectiveQuestions->count() }})
                    </button>
                    @endif
                    @if($manualQuestions->isNotEmpty())
                    <button type="button" class="filter-tab-btn" data-filter="manual">
                        <i class="fa fa-pencil-square-o"></i> Tự luận ({{ $manualQuestions->count() }})
                    </button>
                    @endif
                </div>

                <!-- Questions block container -->
                <div class="questions-list">

                    <!-- Objective (MC) Questions -->
                    @if($objectiveQuestions->isNotEmpty())
                        @foreach($objectiveQuestions as $idx => $q)
                            @php
                                $userAns = $submittedAnswers[$q->id] ?? null;
                                $selectedIds = collect(is_array($userAns) ? $userAns : [$userAns])
                                    ->filter(fn ($value) => $value !== null && $value !== '')
                                    ->map(fn ($value) => (int) $value)
                                    ->values()
                                    ->all();

                                $correctAnswerIds = collect($q->answers)->filter(fn($a) => (int)($a->is_correct ?? 0) === 1)->pluck('id')->all();
                                $isUserCorrect = !empty($selectedIds) && count($selectedIds) === count($correctAnswerIds) && empty(array_diff($selectedIds, $correctAnswerIds));
                            @endphp

                            <div class="q-box-modern objective" data-question-type="objective">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:14px;gap:12px">
                                    <div style="font-weight:700;font-size:15px;color:var(--slate-900);line-height:1.5;flex:1">
                                        <span style="color:var(--primary-indigo);font-weight:800">Câu {{ $idx + 1 }}.</span> {!! render_safe_html($q->content ?? '') !!}
                                    </div>
                                    <div style="display:flex;align-items:center;gap:6px;flex-shrink:0">
                                        @if($isUserCorrect)
                                            <span class="badge-status-modern" style="background:var(--success-emerald-bg);color:var(--success-emerald);padding:3px 8px;font-size:11px">Đúng</span>
                                        @else
                                            <span class="badge-status-modern" style="background:var(--danger-rose-bg);color:var(--danger-rose);padding:3px 8px;font-size:11px">Sai</span>
                                        @endif
                                        <div style="font-size:12px;color:var(--primary-indigo);background:var(--info-blue-bg);padding:4px 10px;border-radius:6px;font-weight:700">
                                            {{ number_format((float) ($q->points ?? 0), 2) }}đ
                                        </div>
                                    </div>
                                </div>

                                @if(!empty($q->answers))
                                    <div style="display:flex;flex-direction:column;gap:8px">
                                        @foreach($q->answers as $answer)
                                            @php
                                                $isCorrect = (int) ($answer->is_correct ?? 0) === 1;
                                                $isSelected = in_array((int) $answer->id, $selectedIds, true);
                                                $rowClass = '';
                                                if ($isSelected && $isCorrect) {
                                                    $rowClass = 'correct selected';
                                                } elseif ($isSelected && !$isCorrect) {
                                                    $rowClass = 'incorrect selected';
                                                } elseif (!$isSelected && $isCorrect) {
                                                    $rowClass = 'correct';
                                                }
                                            @endphp
                                            <div class="answer-option-modern {{ $rowClass }}">
                                                <div style="display:flex;align-items:start;gap:10px;flex:1">
                                                    <span style="font-size:16px;line-height:1;margin-top:2px;color:var(--slate-400)">
                                                        @if($isSelected && $isCorrect)
                                                            <i class="fa fa-check-circle" style="color:var(--success-emerald)"></i>
                                                        @elseif($isSelected && !$isCorrect)
                                                            <i class="fa fa-times-circle" style="color:var(--danger-rose)"></i>
                                                        @elseif(!$isSelected && $isCorrect)
                                                            <i class="fa fa-check-circle-o" style="color:var(--success-emerald);opacity:0.7"></i>
                                                        @else
                                                            <i class="fa fa-circle-o" style="opacity:0.4"></i>
                                                        @endif
                                                    </span>
                                                    <div style="font-size:14px;color:var(--slate-700)">{!! render_safe_html($answer->content ?? '') !!}</div>
                                                </div>
                                                <div style="display:flex;gap:6px;flex-shrink:0">
                                                    @if($isSelected)
                                                        <span class="badge-status-modern" style="background:#e0e7ff;color:var(--primary-indigo);font-size:10px;padding:2px 8px;border-radius:4px">Chọn</span>
                                                    @endif
                                                    @if($isCorrect)
                                                        <span class="badge-status-modern" style="background:var(--success-emerald-bg);color:#065f46;font-size:10px;padding:2px 8px;border-radius:4px">Đáp án đúng</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div style="color:var(--slate-400);font-style:italic;font-size:13px">Không có đáp án để hiển thị.</div>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    <!-- Manual (Essay) Questions -->
                    @if($manualQuestions->isNotEmpty())
                        @foreach($manualQuestions as $idx => $q)
                            @php
                                $userAns = $submittedAnswers[$q->id] ?? null;
                                $savedScore = (float) ($manualGrades[$q->id] ?? 0);
                                $isRealUrl = is_string($userAns) && (str_starts_with($userAns, 'http') || str_starts_with($userAns, '/'));
                                $isGraded = ($savedScore > 0);
                            @endphp

                            <div class="q-box-modern manual" data-question-type="manual">
                                <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:14px;gap:12px">
                                    <div style="font-weight:700;font-size:15px;color:var(--slate-900);line-height:1.5;flex:1">
                                        <span style="color:var(--danger-rose);font-weight:800">Câu {{ $idx + 1 }} (Tự luận).</span> {!! render_safe_html($q->content ?? '') !!}
                                    </div>
                                    <div style="font-size:12px;color:var(--danger-rose);background:var(--danger-rose-bg);padding:4px 10px;border-radius:6px;font-weight:700;flex-shrink:0">
                                        Tối đa: {{ number_format((float) ($q->points ?? 0), 2) }}đ
                                    </div>
                                </div>

                                <!-- Student Response Area -->
                                @if(($q->type ?? '') === 'GHI_AM')
                                    @if($isRealUrl)
                                        <div class="audio-player-wrapper">
                                            <div style="font-size:12px;color:var(--slate-500);margin-bottom:8px"><i class="fa fa-microphone"></i> Bản ghi âm của học viên:</div>
                                            <audio src="{{ $userAns }}" controls style="width:100%"></audio>
                                        </div>
                                    @else
                                        <div style="color:var(--slate-400);font-style:italic;margin-bottom:16px;font-size:13px;padding:12px;background:var(--slate-50);border-radius:8px;border:1px dashed var(--slate-200)">
                                            <i class="fa fa-exclamation-triangle"></i> Học viên chưa nộp bản ghi âm.
                                        </div>
                                    @endif
                                @elseif(($q->type ?? '') === 'TAI_FILE')
                                    @if($isRealUrl)
                                        <div class="file-attachment-card" style="margin-bottom:12px">
                                            <div class="file-attachment-info">
                                                <div class="file-icon-box"><i class="fa fa-file-pdf-o"></i></div>
                                                <div>
                                                    <div style="font-weight:700;font-size:13px;color:#065f46">Bài làm đính kèm</div>
                                                    <div style="font-size:11px;color:#047857">Tải lên bởi sinh viên</div>
                                                </div>
                                            </div>
                                            <a href="{{ $userAns }}" target="_blank" class="btn btn-sm btn-success" style="border-radius:8px;font-weight:600;padding:6px 14px">
                                                <i class="fa fa-external-link"></i> Mở xem bài
                                            </a>
                                        </div>

                                        @php
                                            $parsedPath = parse_url($userAns, PHP_URL_PATH);
                                            $fileExt = strtolower(pathinfo($parsedPath, PATHINFO_EXTENSION));
                                            $isImgFile = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
                                            $isPdfFile = $fileExt === 'pdf';
                                        @endphp

                                        @if($isImgFile || $isPdfFile)
                                            <div class="preview-header-wrapper" style="margin-bottom:16px">
                                                <div class="preview-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                                    <span style="font-size:13px;font-weight:700;color:var(--slate-700)"><i class="fa fa-eye"></i> Xem trước bài nộp:</span>
                                                    <button type="button" class="btn btn-xs btn-default toggle-preview-btn" style="border-radius:6px;font-size:11px;padding:3px 8px">
                                                        <i class="fa fa-compress"></i> Thu gọn
                                                    </button>
                                                </div>
                                                <div class="file-preview-container" style="border:1px solid var(--slate-200);border-radius:12px;overflow:hidden;background:var(--slate-50)">
                                                    @if($isImgFile)
                                                        <div style="text-align:center;padding:12px">
                                                            <img src="{{ $userAns }}" alt="Hình ảnh bài nộp" style="max-width:100%;max-height:500px;border-radius:8px;object-fit:contain;box-shadow:0 4px 10px rgba(0,0,0,0.05)">
                                                        </div>
                                                    @elseif($isPdfFile)
                                                        <iframe src="{{ $userAns }}" style="width:100%;height:550px;border:none;display:block"></iframe>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div style="color:var(--slate-400);font-style:italic;margin-bottom:16px;font-size:13px;padding:12px;background:var(--slate-50);border-radius:8px;border:1px dashed var(--slate-200)">
                                            <i class="fa fa-exclamation-triangle"></i> Học viên chưa đính kèm file bài làm.
                                        </div>
                                    @endif
                                @else
                                    <div class="essay-answer-display">
                                        @if($userAns !== null && $userAns !== '')
                                            {{ ltrim((string) $userAns) }}
                                        @else
                                            <span style="color:var(--slate-400);font-style:italic">(Không có nội dung trả lời)</span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Grading controls -->
                                <div class="manual-grade-row-modern {{ $isGraded ? 'graded' : '' }}">
                                    <div>
                                        <div style="font-size:13px;font-weight:700;color:var(--slate-900);text-transform:uppercase;letter-spacing:0.04em">Chấm điểm câu này</div>
                                        <div style="font-size:11px;color:var(--slate-500);font-weight:500;margin-top:2px">Nhập điểm từ 0 đến {{ number_format((float) ($q->points ?? 0), 2) }} hoặc click chọn nhanh:</div>

                                        <!-- Quick Grade Presets -->
                                        <div class="preset-grades">
                                            <button type="button" class="preset-btn" data-value="0">0%</button>
                                            <button type="button" class="preset-btn" data-value="25">25%</button>
                                            <button type="button" class="preset-btn" data-value="50">50%</button>
                                            <button type="button" class="preset-btn" data-value="75">75%</button>
                                            <button type="button" class="preset-btn" data-value="100">Max</button>
                                        </div>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <input type="number" step="0.1" name="manual_grades[{{ $q->id }}]"
                                            class="form-control manual-grade-input-modern js-manual-grade"
                                            value="{{ $savedScore }}" min="0" max="{{ $q->points }}"
                                            data-max="{{ (float) ($q->points ?? 0) }}"
                                            {{ $isAdmin ? 'readonly' : '' }}>
                                        <div style="font-size:14px;color:var(--slate-900);font-weight:800">/ {{ number_format((float) ($q->points ?? 0), 2) }}đ</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    (function () {
        const form = document.getElementById('manual-grade-form');
        if (!form) return;

        const inputs = Array.prototype.slice.call(form.querySelectorAll('.js-manual-grade'));
        const mcEarned = parseFloat(form.getAttribute('data-mc-earned') || '0');
        const pointsTotal = parseFloat(form.getAttribute('data-points-total') || '0');
        const passScore = parseFloat(form.getAttribute('data-pass-score') || '0');
        const passPoints = parseFloat(form.getAttribute('data-pass-points') || '0');
        const hasSectionCutoffFailure = form.getAttribute('data-section-cutoff-failed') === '1';
        const isPendingManualGrading = form.getAttribute('data-pending-manual-grading') === '1';

        const essayEarnedEl = document.getElementById('essay-earned');
        const pointsEarnedEl = document.getElementById('points-earned');
        const finalPercentEl = document.getElementById('final-percent');
        const statusBadgeEl = document.getElementById('grading-status-badge');
        const passBadgeEl = document.getElementById('pass-badge');
        const passPointsEl = document.getElementById('pass-points');
        const scoreRing = document.getElementById('score-ring');

        const circumference = 2 * Math.PI * 58; // 364.42

        if (passPointsEl) {
            passPointsEl.textContent = passPoints.toFixed(2);
        }

        function clamp(value, min, max) {
            return Math.min(Math.max(value, min), max);
        }

        function formatNumber(value) {
            return Number(value || 0).toFixed(2);
        }

        function setRingProgress(percent) {
            if (!scoreRing) return;
            const offset = circumference - (percent / 100 * circumference);
            scoreRing.style.strokeDashoffset = offset;

            // Adjust ring stroke color based on score
            if (percent < passScore) {
                scoreRing.style.stroke = '#f43f5e'; // Rose (Fail)
            } else if (percent < 80) {
                scoreRing.style.stroke = '#f59e0b'; // Amber (Pass but medium)
            } else {
                scoreRing.style.stroke = '#10b981'; // Emerald (Good)
            }
        }

        function updateSummary() {
            let essayEarned = 0;

            inputs.forEach(function (input) {
                const max = parseFloat(input.getAttribute('data-max') || input.max || '0');
                const raw = parseFloat(input.value || '0');
                const normalized = Number.isFinite(raw) ? clamp(raw, 0, max) : 0;

                if (String(normalized) !== String(raw) && input.value !== '') {
                    input.value = normalized;
                }

                essayEarned += normalized;

                const row = input.closest('.manual-grade-row-modern');
                if (row) {
                    if (raw > 0) {
                        row.classList.add('graded');
                    } else {
                        row.classList.remove('graded');
                    }
                }
            });

            const earnedTotal = mcEarned + essayEarned;
            const finalPercent = pointsTotal > 0 ? (earnedTotal / pointsTotal) * 100 : 0;

            if (essayEarnedEl) {
                essayEarnedEl.textContent = formatNumber(essayEarned);
            }

            if (pointsEarnedEl) {
                pointsEarnedEl.textContent = formatNumber(earnedTotal);
            }

            if (finalPercentEl) {
                finalPercentEl.textContent = Number(finalPercent || 0).toFixed(1) + '%';
            }

            setRingProgress(finalPercent);

            if (passBadgeEl) {
                if (!hasSectionCutoffFailure && finalPercent >= passScore) {
                    passBadgeEl.textContent = 'Đạt';
                    passBadgeEl.style.color = '#10b981';
                } else {
                    passBadgeEl.textContent = 'Chưa đạt';
                    passBadgeEl.style.color = '#f43f5e';
                }
            }

            if (statusBadgeEl) {
                statusBadgeEl.textContent = 'Thay đổi chưa lưu';
                statusBadgeEl.style.background = '#eff6ff';
                statusBadgeEl.style.color = '#2563eb';
            }
        }

        inputs.forEach(function (input) {
            input.addEventListener('input', updateSummary);
            input.addEventListener('change', updateSummary);
        });

        // Handler for Quick Preset Buttons
        document.querySelectorAll('.preset-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const pct = parseFloat(this.getAttribute('data-value')) / 100;
                const row = this.closest('.manual-grade-row-modern');
                const input = row.querySelector('.js-manual-grade');
                if (input) {
                    const max = parseFloat(input.getAttribute('data-max') || '0');
                    const val = Math.round((max * pct) * 10) / 10;
                    input.value = val;
                    // Trigger events manually
                    input.dispatchEvent(new Event('input'));
                    input.dispatchEvent(new Event('change'));
                }
            });
        });

        // Handler for Question Filters
        document.querySelectorAll('.filter-tab-btn').forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.filter-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');
                document.querySelectorAll('.q-box-modern').forEach(function(qBox) {
                    if (filter === 'all') {
                        qBox.style.display = 'block';
                    } else {
                        const type = qBox.getAttribute('data-question-type');
                        if (type === filter) {
                            qBox.style.display = 'block';
                        } else {
                            qBox.style.display = 'none';
                        }
                    }
                });
            });
        });

        document.querySelectorAll('.toggle-preview-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const previewContainer = this.closest('.q-box-modern').querySelector('.file-preview-container');
                if (previewContainer) {
                    if (previewContainer.style.display === 'none') {
                        previewContainer.style.display = 'block';
                        this.innerHTML = '<i class="fa fa-compress"></i> Thu gọn';
                    } else {
                        previewContainer.style.display = 'none';
                        this.innerHTML = '<i class="fa fa-expand"></i> Mở rộng';
                    }
                }
            });
        });

        updateSummary();
    })();
</script>
@stop
