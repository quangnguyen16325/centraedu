@extends('trungtam.center_admin_master')

@section('content')
@if(request('embed') === 'program')
<style>
    .col-md-3.left_col, .top_nav, footer { display: none !important; }
    .right_col { margin-left: 0 !important; padding-top: 20px !important; }
    .nav-md .container.body .right_col { margin-left: 0 !important; }
</style>
@endif
<style>
    @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');
    
    .ex-finish-container {
        font-family: 'Be Vietnam Pro', sans-serif;
        color: #1e293b;
        width: 100%;
        margin: 24px 0;
    }
    
    .ex-finish-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        padding: 32px;
        margin-top: 24px;
        position: relative;
        overflow: hidden;
    }

    .ex-finish-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #10b981, #3b82f6);
    }

    .ex-finish-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 24px;
        margin-bottom: 28px;
    }

    .ex-finish-title h2 {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #0f172a;
    }

    .ex-finish-title p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .ex-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .ex-stat-box {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        text-align: center;
        transition: all 0.2s ease;
    }

    .ex-stat-box:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }

    .ex-stat-icon {
        width: 42px;
        height: 42px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
    }

    .ex-stat-icon svg {
        width: 22px;
        height: 22px;
    }

    .ex-stat-icon.is-questions {
        color: #2563eb;
        background: #dbeafe;
    }

    .ex-stat-icon.is-time {
        color: #7c3aed;
        background: #ede9fe;
    }

    .ex-stat-icon.is-score {
        color: #d97706;
        background: #fef3c7;
    }

    .ex-stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    .ex-stat-val {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
    }

    .ex-stat-sub {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .ex-matrix-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 32px;
    }

    .ex-review-status {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        margin-bottom: 28px;
        border: 1px solid #a7f3d0;
        border-radius: 14px;
        background: #ecfdf5;
        color: #065f46;
        font-size: 13px;
        line-height: 1.6;
    }

    .ex-review-status.is-incomplete {
        border-color: #fcd34d;
        background: #fffbeb;
        color: #92400e;
    }

    .ex-review-status strong {
        display: block;
        font-size: 14px;
        color: #064e3b;
    }

    .ex-review-status.is-incomplete strong {
        color: #92400e;
    }

    .ex-section-review {
        margin-bottom: 30px;
    }

    .ex-section-review h3 {
        margin: 0 0 7px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .ex-section-review > p {
        margin: 0 0 14px;
        color: #64748b;
        font-size: 12px;
    }

    .ex-section-review-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-top: 9px;
        background: #fff;
    }

    .ex-section-review-row strong {
        display: block;
        color: #1e293b;
        font-size: 13px;
    }

    .ex-section-review-row small {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 11px;
    }

    .ex-section-review-count {
        text-align: right;
        white-space: nowrap;
        font-size: 12px;
        font-weight: 700;
        color: #047857;
    }

    .ex-section-review-count.is-incomplete {
        color: #b45309;
    }

    @media (max-width: 640px) {
        .ex-finish-card { padding: 22px 16px; }
        .ex-finish-header, .ex-section-review-row { align-items: flex-start; flex-direction: column; }
        .ex-section-review-count { text-align: left; }
    }

    .ex-matrix-title {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ex-matrix-bar {
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        height: 16px;
        display: flex;
        margin-bottom: 16px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }

    .ex-matrix-bar-segment {
        transition: width 0.3s ease;
        height: 100%;
    }

    .ex-matrix-legend {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .ex-legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .ex-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .ex-action-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 16px;
        border-top: 1px solid #f1f5f9;
        padding-top: 28px;
        flex-wrap: wrap;
    }

    .ex-btn-secondary {
        background: #ffffff;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        padding: 12px 24px;
        font-weight: 700;
        font-size: 13px;
        border-radius: 12px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .ex-btn-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #1e293b;
        transform: translateY(-1px);
        text-decoration: none;
    }

    .ex-btn-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #ffffff;
        border: none;
        padding: 12px 28px;
        font-weight: 700;
        font-size: 13px;
        border-radius: 12px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
        transition: all 0.2s;
        text-decoration: none;
    }

    .ex-btn-primary:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        color: #ffffff;
        text-decoration: none;
    }

    .ex-btn-primary:disabled {
        background: #cbd5e1;
        color: #64748b;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
    }

    .ex-publish-blocked-note {
        font-size: 12px;
        font-weight: 600;
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ex-confirm-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 10020;
        background: rgba(15, 23, 42, .45);
        backdrop-filter: blur(3px);
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    .ex-confirm-modal-overlay.open {
        display: flex;
    }

    .ex-confirm-modal {
        width: 100%;
        max-width: 440px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
        overflow: hidden;
    }

    .ex-confirm-modal-header {
        padding: 20px 22px 12px;
    }

    .ex-confirm-modal-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ex-confirm-modal-body {
        padding: 4px 22px 20px;
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
    }

    .ex-confirm-modal-summary {
        margin-top: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 12px;
        color: #334155;
    }

    .ex-confirm-modal-summary div + div {
        margin-top: 6px;
    }

    .ex-confirm-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 0 22px 20px;
    }

    .ex-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease, transform 0.2s ease;
        margin-top: 4px;
    }

    .ex-back-link:hover {
        color: #0f172a;
        transform: translateX(-2px);
        text-decoration: none;
    }
</style>

<div class="col-md-12 qb">
    <x-center.page-header
        title="Hoàn tất đề thi"
        :description="$exam->title"
        icon="fa-flag-checkered"
        :action-url="'/admincp/center/thi/' . $exam->id . (request('program_exam_new') === '1' ? '?embed=program&program_exam_new=1' : '')"
        action-label="Quay lại chi tiết đề thi"
        action-icon="fa-arrow-left"
    />

    @include('trungtam.partials._exam_wizard', ['step' => 3, 'exam' => $exam])
    <script> if (window.setThreeStepWizard) setThreeStepWizard(3); </script>

    @php
        $structureAudit = $structureAudit ?? null;
        $auditConfiguredTotal = (int) ($structureAudit['configured_total'] ?? 0);
        $auditCurrentTotal = (int) ($structureAudit['current_total'] ?? 0);

        if ($auditConfiguredTotal > 0) {
            $totalConfiguredQuestions = $auditConfiguredTotal;
        } else {
            $totalConfiguredQuestions = (int) ($exam->mc_count ?? 0) + (int) ($exam->essay_count ?? 0);
        }

        if (isset($structureAudit['current_total'])) {
            $currentQuestionCount = $auditCurrentTotal;
        } else {
            $currentQuestionCount = is_countable($questions) ? count($questions) : 0;
        }

        $isStructureComplete = isset($structureAudit['has_blocking_issues'])
            ? !$structureAudit['has_blocking_issues']
            : ($totalConfiguredQuestions > 0 ? ($currentQuestionCount >= $totalConfiguredQuestions) : ($currentQuestionCount > 0));

        $actualEasyCount = is_countable($questions) ? collect($questions)->filter(fn($q) => in_array(strtolower((string)($q->do_kho ?? '')), ['de', 'easy', '1'], true))->count() : 0;
        $actualMediumCount = is_countable($questions) ? collect($questions)->filter(fn($q) => in_array(strtolower((string)($q->do_kho ?? '')), ['trung_binh', 'medium', '2'], true))->count() : 0;
        $actualHardCount = is_countable($questions) ? collect($questions)->filter(fn($q) => in_array(strtolower((string)($q->do_kho ?? '')), ['kho', 'hard', '3'], true))->count() : 0;

        if ($actualEasyCount === 0 && $actualMediumCount === 0 && $actualHardCount === 0 && !empty($randomSectionSummaries)) {
            foreach ($randomSectionSummaries as $secSummary) {
                foreach ($secSummary['sources'] ?? [] as $src) {
                    $actualEasyCount += (int) ($src['easy'] ?? $src['difficulty_quota']['de'] ?? 0);
                    $actualMediumCount += (int) ($src['medium'] ?? $src['difficulty_quota']['trung_binh'] ?? 0);
                    $actualHardCount += (int) ($src['hard'] ?? $src['difficulty_quota']['kho'] ?? 0);
                }
            }
        }

        $sectionAuditByCode = collect($structureAudit['sections'] ?? [])->keyBy('section_code');
        $reviewSections = collect($sections ?? [])->map(function ($section) use ($sectionAuditByCode) {
            $audit = $sectionAuditByCode->get($section->section_code, []);

            return [
                'name' => $section->section_name ?: $section->section_code,
                'bucket' => $section->question_bucket === 'manual' ? 'Tự luận · chấm tay' : 'Trắc nghiệm · chấm tự động',
                'current' => (int) ($audit['current_count'] ?? 0),
                'configured' => max(0, (int) ($section->question_count ?? 0)),
                'score' => rtrim(rtrim(number_format((float) ($section->section_score ?? 0), 2, '.', ''), '0'), '.') ?: '0',
            ];
        });
        $missingQuestionCount = max(0, (int) ($structureAudit['missing_total'] ?? ($totalConfiguredQuestions - $currentQuestionCount)));
        $extraQuestionCount = max(0, (int) ($structureAudit['extra_total'] ?? ($currentQuestionCount - $totalConfiguredQuestions)));
    @endphp

    <div class="ex-finish-container">
        <div class="ex-finish-card">
            <div class="ex-finish-header">
                <div class="ex-finish-title">
                    <h2>Bản tóm tắt đề thi</h2>
                    <p>{{ $exam->title }} ({{ $exam->exam_kind === 'test' ? 'Đề kiểm tra' : ($exam->exam_kind === 'practice' ? 'Đề thực hành' : 'Thi thử') }})</p>
                </div>
                <div style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 6px 12px; border-radius: 999px;">
                    Mã đề: #{{ $exam->exam_code }}
                </div>
            </div>

            <div class="ex-review-status {{ $isStructureComplete ? '' : 'is-incomplete' }}" role="status">
                <i class="fa {{ $isStructureComplete ? 'fa-check-circle' : 'fa-exclamation-triangle' }}" style="font-size:20px;margin-top:2px" aria-hidden="true"></i>
                <div>
                    <strong>{{ $isStructureComplete ? 'Đề đã đủ câu hỏi theo cấu hình' : 'Đề chưa sẵn sàng để phát hành' }}</strong>
                    @if($isStructureComplete)
                        Hãy xem trước đề thi một lần nữa, sau đó xác nhận phát hành khi nội dung đã đúng.
                    @elseif($missingQuestionCount > 0)
                        Còn thiếu {{ $missingQuestionCount }} câu. Quay lại bước Thêm câu hỏi để bổ sung vào phần thi còn thiếu.
                    @elseif($extraQuestionCount > 0)
                        Đang dư {{ $extraQuestionCount }} câu. Quay lại bước Thêm câu hỏi để điều chỉnh.
                    @else
                        Số câu ở một số phần thi chưa khớp cấu hình. Xem chi tiết từng phần bên dưới để điều chỉnh.
                    @endif
                </div>
            </div>

            <div class="ex-stats-grid">
                <div class="ex-stat-box">
                    <span class="ex-stat-icon is-questions" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-journal-check" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M10.854 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 8.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                            <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                            <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
                        </svg>
                    </span>
                    <div class="ex-stat-label">Câu hỏi đã có</div>
                    <div class="ex-stat-val">{{ $currentQuestionCount }}</div>
                    <div class="ex-stat-sub">Cần {{ $totalConfiguredQuestions }} câu theo cấu hình</div>
                </div>
                <div class="ex-stat-box">
                    <span class="ex-stat-icon is-time" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-stopwatch" viewBox="0 0 16 16">
                            <path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5z"/>
                            <path d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64l.012-.013.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5M8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3"/>
                        </svg>
                    </span>
                    <div class="ex-stat-label">Thời gian làm bài</div>
                    <div class="ex-stat-val">{{ $exam->duration_minutes }} <span style="font-size:15px">phút</span></div>
                    <div class="ex-stat-sub">Theo cấu hình đề thi</div>
                </div>
                <div class="ex-stat-box">
                    <span class="ex-stat-icon is-score" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-award" viewBox="0 0 16 16">
                            <path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702z"/>
                            <path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1z"/>
                        </svg>
                    </span>
                    <div class="ex-stat-label">Tổng điểm tối đa</div>
                    <div class="ex-stat-val">{{ $exam->total_score }}</div>
                    <div class="ex-stat-sub">Theo cấu hình đề thi</div>
                </div>
            </div>

            @if($reviewSections->isNotEmpty())
            <div class="ex-section-review">
                <h3>Câu hỏi theo từng phần thi</h3>
                <p>Kiểm tra số câu đã thêm và điểm tối đa của mỗi phần trước khi phát hành.</p>
                @foreach($reviewSections as $section)
                @php
                    $sectionDifference = $section['current'] - $section['configured'];
                @endphp
                <div class="ex-section-review-row">
                    <div>
                        <strong>{{ $section['name'] }}</strong>
                        <small>{{ $section['bucket'] }} · Tối đa {{ $section['score'] }} điểm</small>
                    </div>
                    <div class="ex-section-review-count {{ $sectionDifference === 0 ? '' : 'is-incomplete' }}">
                        {{ $section['current'] }}/{{ $section['configured'] }} câu
                        <small>
                            @if($sectionDifference < 0)
                                Còn thiếu {{ abs($sectionDifference) }} câu
                            @elseif($sectionDifference > 0)
                                Đang dư {{ $sectionDifference }} câu
                            @else
                                Đã đủ câu
                            @endif
                        </small>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @php
                $pe = (int) ($exam->pct_easy ?? 0);
                $pm = (int) ($exam->pct_medium ?? 0);
                $ph = (int) ($exam->pct_hard ?? 0);
                $totalPct = max(1, $pe + $pm + $ph);
                
                $easyPct = round(($pe / $totalPct) * 100, 2);
                $mediumPct = round(($pm / $totalPct) * 100, 2);
                $hardPct = round(($ph / $totalPct) * 100, 2);
            @endphp
            @if(($pe + $pm + $ph) > 0)
            <div class="ex-matrix-card">
                <div class="ex-matrix-title">
                    <span>📊</span> Phân bổ độ khó đã cấu hình
                </div>
                <div class="ex-matrix-bar">
                    <div class="ex-matrix-bar-segment" style="background: #10b981; width: {{ $easyPct }}%;" title="Dễ: {{ $easyPct }}%"></div>
                    <div class="ex-matrix-bar-segment" style="background: #f59e0b; width: {{ $mediumPct }}%;" title="Trung bình: {{ $mediumPct }}%"></div>
                    <div class="ex-matrix-bar-segment" style="background: #ef4444; width: {{ $hardPct }}%;" title="Khó: {{ $hardPct }}%"></div>
                </div>
                <div class="ex-matrix-legend">
                    <div class="ex-legend-item">
                        <div class="ex-legend-dot" style="background: #10b981;"></div>
                        <span>Dễ: {{ $easyPct }}% @if($actualEasyCount > 0)· {{ $actualEasyCount }} câu hiện có @endif</span>
                    </div>
                    <div class="ex-legend-item">
                        <div class="ex-legend-dot" style="background: #f59e0b;"></div>
                        <span>Trung bình: {{ $mediumPct }}% @if($actualMediumCount > 0)· {{ $actualMediumCount }} câu hiện có @endif</span>
                    </div>
                    <div class="ex-legend-item">
                        <div class="ex-legend-dot" style="background: #ef4444;"></div>
                        <span>Khó: {{ $hardPct }}% @if($actualHardCount > 0)· {{ $actualHardCount }} câu hiện có @endif</span>
                    </div>
                </div>
            </div>
            @endif

            <div class="ex-action-row">
                @if(!$isStructureComplete)
                <div class="ex-publish-blocked-note">
                    <i class="fa fa-exclamation-triangle"></i>
                    Số câu của đề chưa khớp cấu hình. Quay lại bước Thêm câu hỏi để điều chỉnh trước khi phát hành.
                </div>
                @endif
                <a href="/admincp/center/thi/{{ $exam->id }}{{ request('program_exam_new') === '1' ? '?embed=program&program_exam_new=1' : '' }}" class="ex-btn-secondary">
                    <i class="fa fa-pencil"></i> Quay lại chỉnh sửa
                </a>
                <a href="/admincp/center/thi/{{ $exam->id }}/preview-student" target="_blank" class="ex-btn-secondary">
                    <i class="fa fa-eye"></i> Xem trước đề thi
                </a>
                @if($exam->status === 'published')
                @if(request('embed') === 'program' && request('program_exam_new') === '1')
                <button type="button" class="ex-btn-primary" onclick="selectProgramExam()">
                    <i class="fa fa-check-circle"></i> Chọn đề này cho buổi học
                </button>
                @else
                <a href="/admincp/center/thi" class="ex-btn-primary" style="background: linear-gradient(135deg, #059669, #047857)">
                    <i class="fa fa-check-circle"></i> Đã phát hành · Về quản lý đề thi
                </a>
                @endif
                @else
                @if(request('embed') === 'program' && request('program_exam_new') === '1' && $isStructureComplete)
                <button type="button" class="ex-btn-secondary" onclick="selectProgramExam()">
                    <i class="fa fa-floppy-o"></i> Lưu nháp &amp; chọn cho buổi học
                </button>
                @endif
                <form id="publishForm" action="/admincp/center/thi/{{ $exam->id }}/sua" method="POST" style="display:inline">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="published">
                    @if(request('embed') === 'program' && request('program_exam_new') === '1')
                    <input type="hidden" name="embed" value="program">
                    <input type="hidden" name="program_exam_new" value="1">
                    @endif
                    <button type="button" class="ex-btn-primary" id="publishConfirmBtn" {{ !$isStructureComplete ? 'disabled' : '' }}>
                        <i class="fa fa-paper-plane"></i> Công khai &amp; Phát hành đề thi
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="ex-confirm-modal-overlay" id="publishConfirmModal" onclick="if(event.target===this) closePublishConfirmModal()">
    <div class="ex-confirm-modal">
        <div class="ex-confirm-modal-header">
            <h4><i class="fa fa-paper-plane" style="color:#059669"></i> Xác nhận phát hành đề thi</h4>
        </div>
        <div class="ex-confirm-modal-body">
            Đề thi sẽ được công khai và học viên có thể bắt đầu làm bài ngay sau khi phát hành. Hãy kiểm tra lại bản tóm tắt bên dưới trước khi xác nhận.
            <div class="ex-confirm-modal-summary">
                <div>Tổng câu hỏi: <strong>{{ $currentQuestionCount }}</strong></div>
                <div>Thời gian làm bài: <strong>{{ $exam->duration_minutes }} phút</strong></div>
                <div>Tổng điểm tối đa: <strong>{{ $exam->total_score }}</strong></div>
                @if(($pe + $pm + $ph) > 0)
                <div>Phân bổ độ khó: <strong>Dễ {{ $easyPct }}% · Trung bình {{ $mediumPct }}% · Khó {{ $hardPct }}%</strong></div>
                @endif
            </div>
        </div>
        <div class="ex-confirm-modal-actions">
            <button type="button" class="ex-btn-secondary" onclick="closePublishConfirmModal()">Hủy</button>
            <button type="button" class="ex-btn-primary" id="publishConfirmSubmitBtn">
                <i class="fa fa-check"></i> Xác nhận phát hành
            </button>
        </div>
    </div>
</div>

<script>
@if(request('embed') === 'program' && request('program_exam_new') === '1')
function selectProgramExam() {
    if (window.parent && window.parent !== window) {
        window.parent.postMessage({
            type: 'program-exam-created',
            id: {{ $exam->id }},
            title: @json($exam->title),
            status: @json($exam->status)
        }, window.location.origin);
    }
}

@if(request('published') === '1')
selectProgramExam();
@endif
@endif

function openPublishConfirmModal() {
    document.getElementById('publishConfirmModal')?.classList.add('open');
}

function closePublishConfirmModal() {
    document.getElementById('publishConfirmModal')?.classList.remove('open');
}

document.getElementById('publishConfirmBtn')?.addEventListener('click', function () {
    if (this.disabled) return;
    openPublishConfirmModal();
});

document.getElementById('publishConfirmSubmitBtn')?.addEventListener('click', function () {
    document.getElementById('publishForm').submit();
});
</script>

@endsection
