@php use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler; @endphp
@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@php
    $attempt = $review['attempt'];
    $questions = collect($review['questions'] ?? []);
    $submitted = $review['submitted'] ?? [];
    $backUrl = $backUrl ?? (!empty($attempt->lead_id)
        ? route('center.leads.show', ['id' => $attempt->lead_id]) . '#exam-attempts'
        : '/admincp/center/thi/' . $exam->id);
    $participantName = trim((string) (($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '')));
    $participantCode = $attempt->masv ?? null;
    $participantTypeLabel = !empty($attempt->lead_id) ? 'Khách vãng lai' : 'Sinh viên';
    $submittedAt = !empty($attempt->submitted_at) ? \Carbon\Carbon::parse($attempt->submitted_at) : null;
    $score = (float) ($attempt->score ?? 0);
    $correctCount = (int) ($attempt->correct_count ?? 0);
    $totalQuestions = max(0, (int) ($attempt->total_questions ?? $questions->count()));
    $answeredCount = 0;
    $manualCount = 0;
    $accuracy = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
    $renderHtml = static fn ($value): string => render_safe_html((string) ($value ?? ''));
    $manualTypes =KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES;

    if ($participantName === '' && !empty($attempt->lead_name)) {
        $participantName = $attempt->lead_name;
    }

    if (!$participantCode && !empty($attempt->lead_id)) {
        $participantCode = 'LEAD-' . $attempt->lead_id;
    }

    foreach ($questions as $question) {
        $currentAnswer = $submitted[$question->id] ?? null;

        if ($currentAnswer !== null && $currentAnswer !== '' && $currentAnswer !== []) {
            $answeredCount++;
        }

        if (in_array($question->type, $manualTypes, true)) {
            $manualCount++;
        }
    }
@endphp
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    html {
        scroll-behavior: smooth;
    }

    .erv-page {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        max-width: 100%;
        margin: 0 auto;
        padding: 24px 24px 48px;
        color: #334155;
    }

    .erv-chip-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0 0 20px;
    }

    .erv-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 600;
    }

    .erv-chip strong {
        font-weight: 800;
        color: #0f172a;
    }

    .erv-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: all 0.2s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
    }

    .erv-back:hover {
        background: #f8fafc;
        color: #0f172a;
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        text-decoration: none;
    }

    .erv-back i {
        font-size: 12px;
    }

    .erv-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .erv-summary-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        background: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 120px;
    }

    .erv-summary-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .erv-summary-value {
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
    }

    .erv-summary-note {
        margin-top: 8px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }

    .erv-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 24px;
        align-items: start;
    }

    .erv-main {
        min-width: 0;
    }

    .erv-sidebar {
        position: sticky;
        top: 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .erv-side-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        background: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
    }

    .erv-side-title {
        margin: 0 0 16px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }

    .erv-side-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .erv-side-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        padding: 10px 14px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
    }

    .erv-side-item strong {
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
    }

    .erv-score-ring {
        width: 140px;
        height: 140px;
        margin: 10px auto 20px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background:
            radial-gradient(closest-side, #ffffff 78%, transparent 80% 100%),
            conic-gradient(#2563eb {{ max(0, min(100, $score)) }}%, #e2e8f0 0);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1), inset 0 0 0 1px rgba(148, 163, 184, 0.1);
    }

    .erv-score-ring strong {
        color: #1e293b;
        font-size: 32px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
    }

    .erv-map {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 8px;
    }

    .erv-map-item {
        height: 38px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        background: #ffffff;
        transition: all 0.15s ease;
        cursor: pointer;
        text-decoration: none !important;
    }

    .erv-map-item:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-1px);
        color: #475569;
        text-decoration: none !important;
    }

    .erv-map-item.is-correct {
        border-color: #a7f3d0;
        background: #ecfdf5;
        color: #065f46;
    }

    .erv-map-item.is-correct:hover {
        border-color: #6ee7b7;
        background: #d1fae5;
    }

    .erv-map-item.is-manual {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .erv-map-item.is-manual:hover {
        border-color: #fcd34d;
        background: #fef3c7;
    }

    .erv-map-item.is-empty {
        border-style: dashed;
        border-color: #cbd5e1;
        color: #94a3b8;
        background: #f8fafc;
    }

    .erv-question {
        border: 1px solid #e2e8f0;
        border-left: 5px solid #64748b;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        background: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
        transition: all 0.2s ease;
    }

    .erv-question:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 4px 6px -4px rgba(0, 0, 0, 0.04);
    }

    .erv-question.is-correct {
        border-left-color: #10b981;
    }

    .erv-question.is-wrong {
        border-left-color: #ef4444;
    }

    .erv-question.is-manual {
        border-left-color: #f59e0b;
    }

    .erv-question-top {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 14px;
    }

    .erv-question-index {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .erv-question-index span {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        background: #f1f5f9;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .erv-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .erv-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
    }

    .erv-badge.ok {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .erv-badge.bad {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .erv-badge.manual {
        background: #fffbeb;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .erv-badge.muted {
        background: #f8fafc;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .erv-content {
        color: #334155;
        font-size: 15px;
        line-height: 1.75;
    }

    .erv-content p:last-child {
        margin-bottom: 0;
    }

    .erv-answer-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
    }

    .erv-answer {
        display: grid;
        grid-template-columns: 28px minmax(0, 1fr) auto;
        gap: 12px;
        align-items: center;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        transition: all 0.15s ease;
    }

    .erv-answer-marker {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        display: grid;
        place-items: center;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        transition: all 0.15s ease;
    }

    .erv-answer-text {
        min-width: 0;
        color: #334155;
        font-size: 14px;
        line-height: 1.6;
    }

    .erv-answer-text p:last-child {
        margin-bottom: 0;
    }

    .erv-answer-state {
        white-space: nowrap;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .erv-answer.is-correct {
        border-color: #a7f3d0;
        background: #ecfdf5;
    }

    .erv-answer.is-correct .erv-answer-marker {
        background: #10b981;
        color: #ffffff;
    }

    .erv-answer.is-correct .erv-answer-state {
        color: #047857;
    }

    .erv-answer.is-selected-wrong {
        border-color: #fecaca;
        background: #fef2f2;
    }

    .erv-answer.is-selected-wrong .erv-answer-marker {
        background: #ef4444;
        color: #ffffff;
    }

    .erv-answer.is-selected-wrong .erv-answer-state {
        color: #b91c1c;
    }

    .erv-answer.is-selected {
        border-color: #bfdbfe;
        box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.1);
    }

    .erv-submitted-box,
    .erv-explanation {
        margin-top: 16px;
        border-radius: 12px;
        padding: 16px;
    }

    .erv-submitted-box {
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
    }

    .erv-submitted-label,
    .erv-explanation-label {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .erv-submitted-value {
        color: #334155;
        font-size: 14px;
        line-height: 1.6;
    }

    .erv-submitted-value pre {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
        background: transparent;
        border: 0;
        padding: 0;
        font: inherit;
        color: inherit;
    }

    .erv-explanation {
        border: 1px solid #bfdbfe;
        background: linear-gradient(180deg, #eff6ff 0%, #f8fbff 100%);
        color: #1e3a8a;
    }

    .erv-explanation-body {
        color: #1e40af;
        font-size: 14px;
        line-height: 1.6;
    }

    .erv-explanation-body p:last-child {
        margin-bottom: 0;
    }

    .erv-empty {
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 32px;
        background: #ffffff;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    @media (max-width: 1200px) {
        .erv-layout {
            grid-template-columns: 1fr;
        }

        .erv-sidebar {
            position: static;
        }
    }

    @media (max-width: 991px) {
        .erv-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .erv-page {
            padding-top: 12px;
        }

        .erv-summary-grid {
            grid-template-columns: 1fr;
        }

        .erv-question {
            padding: 16px;
        }

        .erv-question-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .erv-badges {
            width: 100%;
        }

        .erv-answer {
            grid-template-columns: 24px minmax(0, 1fr);
        }

        .erv-answer-state {
            grid-column: 2;
            margin-top: 4px;
        }
    }
</style>
<!--
    .erv-page {
        max-width: 1280px;
        margin: 0 auto;
        padding: 24px 0 36px;
    }

    .erv-hero {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 28px 30px;
        margin-bottom: 20px;
        color: #f8fafc;
        background:
            radial-gradient(circle at top right, rgba(56, 189, 248, .22), transparent 32%),
            linear-gradient(135deg, #0f172a 0%, #132238 46%, #1d4ed8 100%);
        box-shadow: 0 30px 60px rgba(15, 23, 42, .20);
    }

    .erv-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
        background-size: 28px 28px;
        opacity: .28;
        pointer-events: none;
    }

    .erv-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        align-items: flex-start;
    }

    .erv-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
        background: rgba(255, 255, 255, .12);
        color: #dbeafe;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .erv-title {
        margin: 0;
        font-size: 32px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -.03em;
        color: #fff !important;
    }

    .erv-subtitle {
        margin: 12px 0 0;
        max-width: 760px;
        color: rgba(255, 255, 255, .82);
        font-size: 14px;
        line-height: 1.8;
    }

    .erv-chip-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .erv-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #eff6ff;
        font-size: 13px;
        font-weight: 700;
    }

    .erv-chip strong {
        font-weight: 800;
        color: #fff;
    }

    .erv-back {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, .18);
        background: rgba(255, 255, 255, .10);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        backdrop-filter: blur(10px);
    }

    .erv-back:hover,
    .erv-back:focus {
        color: #fff;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .erv-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .erv-summary-card {
        border: 1px solid #dbe4f0;
        border-radius: 22px;
        padding: 18px 18px 16px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        box-shadow: 0 14px 30px rgba(15, 23, 42, .06);
    }

    .erv-summary-label {
        margin-bottom: 10px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .erv-summary-value {
        color: #0f172a;
        font-size: 30px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .erv-summary-note {
        margin-top: 8px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .erv-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 20px;
        align-items: start;
    }

    .erv-main {
        min-width: 0;
    }

    .erv-sidebar {
        position: sticky;
        top: 18px;
    }

    .erv-side-card {
        border: 1px solid #dbe4f0;
        border-radius: 24px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 16px 34px rgba(15, 23, 42, .06);
        margin-bottom: 16px;
    }

    .erv-side-title {
        margin: 0 0 16px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .erv-side-list {
        display: grid;
        gap: 10px;
    }

    .erv-side-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: baseline;
        padding: 10px 12px;
        border-radius: 14px;
        background: #f8fafc;
        color: #334155;
        font-size: 13px;
    }

    .erv-side-item strong {
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .erv-score-ring {
        width: 132px;
        height: 132px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background:
            radial-gradient(closest-side, #fff 76%, transparent 77% 100%),
            conic-gradient(#2563eb {{ max(0, min(100, $score)) }}%, #e2e8f0 0);
        box-shadow: inset 0 0 0 1px rgba(148, 163, 184, .14);
    }

    .erv-score-ring strong {
        color: #0f172a;
        font-size: 30px;
        font-weight: 800;
        line-height: 1;
    }

    .erv-map {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 8px;
    }

    .erv-map-item {
        height: 38px;
        border-radius: 12px;
        border: 1px solid #dbe4f0;
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        background: #fff;
    }

    .erv-map-item.is-correct {
        border-color: #86efac;
        background: #f0fdf4;
        color: #166534;
    }

    .erv-map-item.is-manual {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .erv-map-item.is-empty {
        border-style: dashed;
        color: #94a3b8;
        background: #f8fafc;
    }

    .erv-question {
        border: 1px solid #dbe4f0;
        border-radius: 26px;
        padding: 22px;
        margin-bottom: 16px;
        background: #fff;
        box-shadow: 0 14px 30px rgba(15, 23, 42, .05);
    }

    .erv-question.is-correct {
        border-color: #86efac;
        box-shadow: 0 16px 32px rgba(34, 197, 94, .10);
    }

    .erv-question.is-wrong {
        border-color: #fecaca;
        box-shadow: 0 16px 32px rgba(239, 68, 68, .08);
    }

    .erv-question.is-manual {
        border-color: #fde68a;
        box-shadow: 0 16px 32px rgba(245, 158, 11, .10);
    }

    .erv-question-top {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: flex-start;
        margin-bottom: 14px;
    }

    .erv-question-index {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
        font-size: 18px;
        font-weight: 800;
    }

    .erv-question-index span {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #e2e8f0;
        color: #0f172a;
        font-size: 14px;
    }

    .erv-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .erv-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .erv-badge.ok {
        background: #dcfce7;
        color: #166534;
    }

    .erv-badge.bad {
        background: #fee2e2;
        color: #991b1b;
    }

    .erv-badge.manual {
        background: #fef3c7;
        color: #92400e;
    }

    .erv-badge.muted {
        background: #e2e8f0;
        color: #475569;
    }

    .erv-content {
        color: #1e293b;
        font-size: 15px;
        line-height: 1.85;
    }

    .erv-content p:last-child {
        margin-bottom: 0;
    }

    .erv-answer-list {
        display: grid;
        gap: 10px;
        margin-top: 16px;
    }

    .erv-answer {
        display: grid;
        grid-template-columns: 28px minmax(0, 1fr) auto;
        gap: 12px;
        align-items: start;
        padding: 14px 15px;
        border: 1px solid #dbe4f0;
        border-radius: 16px;
        background: #fff;
    }

    .erv-answer-marker {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 800;
    }

    .erv-answer-text {
        min-width: 0;
        color: #1e293b;
        font-size: 14px;
        line-height: 1.75;
    }

    .erv-answer-text p:last-child {
        margin-bottom: 0;
    }

    .erv-answer-state {
        white-space: nowrap;
        font-size: 11px;
        font-weight: 800;
    }

    .erv-answer.is-correct {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .erv-answer.is-correct .erv-answer-marker {
        background: #16a34a;
        color: #fff;
    }

    .erv-answer.is-selected-wrong {
        border-color: #fecaca;
        background: #fff1f2;
    }

    .erv-answer.is-selected-wrong .erv-answer-marker {
        background: #ef4444;
        color: #fff;
    }

    .erv-answer.is-selected {
        box-shadow: inset 0 0 0 1px rgba(37, 99, 235, .20);
    }

    .erv-submitted-box,
    .erv-explanation {
        margin-top: 16px;
        border-radius: 18px;
        padding: 15px 16px;
    }

    .erv-submitted-box {
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
    }

    .erv-submitted-label,
    .erv-explanation-label {
        margin-bottom: 8px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .erv-submitted-value {
        color: #0f172a;
        font-size: 14px;
        line-height: 1.75;
        word-break: break-word;
    }

    .erv-submitted-value pre {
        margin: 0;
        white-space: pre-wrap;
        word-break: break-word;
        background: transparent;
        border: 0;
        padding: 0;
        font: inherit;
        color: inherit;
    }

    .erv-explanation {
        border: 1px solid #bfdbfe;
        background: linear-gradient(180deg, #eff6ff 0%, #f8fbff 100%);
        color: #1e3a8a;
    }

    .erv-explanation-body {
        color: #1e3a8a;
        font-size: 14px;
        line-height: 1.8;
    }

    .erv-explanation-body p:last-child {
        margin-bottom: 0;
    }

    .erv-empty {
        border: 1px dashed #cbd5e1;
        border-radius: 22px;
        padding: 28px;
        background: #fff;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    @media (max-width: 1180px) {
        .erv-layout {
            grid-template-columns: 1fr;
        }

        .erv-sidebar {
            position: static;
        }
    }

    @media (max-width: 920px) {
        .erv-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .erv-page {
            padding-top: 14px;
        }

        .erv-hero {
            border-radius: 22px;
            padding: 22px 18px;
        }

        .erv-title {
            font-size: 24px;
        }

        .erv-summary-grid {
            grid-template-columns: 1fr;
        }

        .erv-question {
            padding: 18px;
        }

        .erv-question-top {
            flex-direction: column;
        }

        .erv-badges {
            justify-content: flex-start;
        }

        .erv-answer {
            grid-template-columns: 24px minmax(0, 1fr);
        }

        .erv-answer-state {
            grid-column: 2;
        }
    }
-->

<div class="erv-page">
    <x-center.page-header
        :title="$exam->title ?? 'Bài thi'"
        :description="($participantName !== '' ? $participantName : 'Khách vãng lai') . ($participantCode ? ' · ' . $participantCode : '') . ' · ' . $participantTypeLabel . ($submittedAt ? ' · Nộp lúc ' . $submittedAt->format('H:i, d/m/Y') : '')"
        icon="fa-file-text-o"
        :action-url="$backUrl"
        action-label="Quay lại danh sách"
        action-icon="fa-arrow-left"
    />
    <div class="erv-chip-row">
        <div class="erv-chip">
            <span>Điểm</span>
            <strong>{{ number_format($score, 0) }}%</strong>
        </div>
        <div class="erv-chip">
            <span>Đúng</span>
            <strong>{{ $correctCount }}/{{ $totalQuestions }}</strong>
        </div>
        <div class="erv-chip">
            <span>Đã trả lời</span>
            <strong>{{ $answeredCount }}/{{ $totalQuestions }}</strong>
        </div>
        <div class="erv-chip">
            <span>Tự luận / chấm tay</span>
            <strong>{{ $manualCount }}</strong>
        </div>
    </div>

    <section class="erv-summary-grid">
        <article class="erv-summary-card">
            <div class="erv-summary-label">Điểm số</div>
            <div class="erv-summary-value">{{ number_format($score, 0) }}%</div>
            <div class="erv-summary-note">Tổng điểm hệ thống chấm cho lượt làm này.</div>
        </article>
        <article class="erv-summary-card">
            <div class="erv-summary-label">Độ chính xác</div>
            <div class="erv-summary-value">{{ $accuracy }}%</div>
            <div class="erv-summary-note">{{ $correctCount }} câu đúng trên {{ $totalQuestions }} câu được tính.</div>
        </article>
        <article class="erv-summary-card">
            <div class="erv-summary-label">Số câu đã trả lời</div>
            <div class="erv-summary-value">{{ $answeredCount }}</div>
            <div class="erv-summary-note">Tính cả lựa chọn và câu nhập nội dung tự do.</div>
        </article>
        <article class="erv-summary-card">
            <div class="erv-summary-label">Thời điểm nộp</div>
            <div class="erv-summary-value" style="font-size: 20px">{{ $submittedAt ? $submittedAt->format('d/m/Y') : '—' }}</div>
            <div class="erv-summary-note">{{ $submittedAt ? $submittedAt->format('H:i') : 'Không có dữ liệu thời gian' }}</div>
        </article>
    </section>

    <div class="erv-layout">
        <main class="erv-main">
            @forelse($questions as $index => $question)
                @php
                    $selected = $submitted[$question->id] ?? null;
                    $isManualType = in_array($question->type, $manualTypes, true);
                    $isAnswered = $selected !== null && $selected !== '' && $selected !== [];
                    $selectedIds = is_array($selected)
                        ? array_map('intval', $selected)
                        : (($selected !== null && $selected !== '' && !is_array($selected) && is_numeric($selected)) ? [(int) $selected] : []);
                    $correctIds = collect($question->answers ?? [])
                        ->filter(fn ($answer) => (int) ($answer->is_correct ?? 0) === 1)
                        ->pluck('id')
                        ->map(fn ($id) => (int) $id)
                        ->values()
                        ->all();
                    $normalizedSelected = $selectedIds;
                    $normalizedCorrect = $correctIds;
                    sort($normalizedSelected);
                    sort($normalizedCorrect);
                    $isCorrect = !$isManualType && $isAnswered && !empty($normalizedCorrect) && $normalizedSelected === $normalizedCorrect;
                    $questionCardClass = $isManualType ? 'is-manual' : ($isCorrect ? 'is-correct' : 'is-wrong');
                @endphp

                <article id="question-{{ $index + 1 }}" class="erv-question {{ $questionCardClass }}">
                    <div class="erv-question-top">
                        <div class="erv-question-index">
                            <span>{{ $index + 1 }}</span>
                            <div>
                                Câu {{ $index + 1 }}
                                <div style="margin-top: 4px; color: #64748b; font-size: 12px; font-weight: 700;">
                                    {{ $question->type ?? 'multiple_choice' }}
                                </div>
                            </div>
                        </div>

                        <div class="erv-badges">
                            @if($isManualType)
                                <div class="erv-badge manual">
                                    <i class="fa fa-clock-o"></i>
                                    Câu tự luận / chấm tay
                                </div>
                            @elseif(!$isAnswered)
                                <div class="erv-badge muted">
                                    <i class="fa fa-circle-o"></i>
                                    Chưa trả lời
                                </div>
                            @elseif($isCorrect)
                                <div class="erv-badge ok">
                                    <i class="fa fa-check-circle"></i>
                                    Trả lời đúng
                                </div>
                            @else
                                <div class="erv-badge bad">
                                    <i class="fa fa-times-circle"></i>
                                    Trả lời sai
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="erv-content">{!! $renderHtml($question->content ?? '') !!}</div>

                    @if(collect($question->answers ?? [])->isNotEmpty())
                        <div class="erv-answer-list">
                            @foreach($question->answers as $answerIndex => $answer)
                                @php
                                    $answerId = (int) ($answer->id ?? 0);
                                    $isSelectedAnswer = in_array($answerId, $selectedIds, true);
                                    $isCorrectAnswer = (int) ($answer->is_correct ?? 0) === 1;
                                    $answerClass = $isCorrectAnswer
                                        ? 'is-correct'
                                        : ($isSelectedAnswer ? 'is-selected is-selected-wrong' : '');
                                @endphp
                                <div class="erv-answer {{ $answerClass }}">
                                    <div class="erv-answer-marker">{{ chr(65 + $answerIndex) }}</div>
                                    <div class="erv-answer-text">{!! $renderHtml($answer->content ?? '') !!}</div>
                                    <div class="erv-answer-state">
                                        @if($isCorrectAnswer)
                                            Đáp án đúng
                                        @elseif($isSelectedAnswer)
                                            Đã chọn
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="erv-submitted-box">
                            <div class="erv-submitted-label">Câu trả lời đã nộp</div>
                            <div class="erv-submitted-value">
                                @if(is_array($selected))
                                    <pre>{{ json_encode($selected, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                                @elseif($selected !== null && $selected !== '')
                                    {{ $selected }}
                                @else
                                    Chưa có nội dung trả lời.
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(!empty($question->explanation))
                        <div class="erv-explanation">
                            <div class="erv-explanation-label">Giải thích</div>
                            <div class="erv-explanation-body">{!! $renderHtml($question->explanation ?? '') !!}</div>
                        </div>
                    @endif
                </article>
            @empty
                <div class="erv-empty">
                    Không tìm thấy nội dung bài làm để hiển thị.
                </div>
            @endforelse
        </main>

        <aside class="erv-sidebar">
            <section class="erv-side-card">
                <div class="erv-score-ring">
                    <strong>{{ number_format($score, 0) }}%</strong>
                </div>
                <h3 class="erv-side-title" style="text-align:center;margin-bottom:10px">Tổng quan lượt làm</h3>
                <div class="erv-side-list">
                    <div class="erv-side-item">
                        <span>Đúng / Tổng</span>
                        <strong>{{ $correctCount }}/{{ $totalQuestions }}</strong>
                    </div>
                    <div class="erv-side-item">
                        <span>Đã trả lời</span>
                        <strong>{{ $answeredCount }}</strong>
                    </div>
                    <div class="erv-side-item">
                        <span>Tự luận / chấm tay</span>
                        <strong>{{ $manualCount }}</strong>
                    </div>
                    <div class="erv-side-item">
                        <span>Đối tượng</span>
                        <strong>{{ $participantTypeLabel }}</strong>
                    </div>
                </div>
            </section>

            <section class="erv-side-card">
                <h3 class="erv-side-title">Bản đồ câu hỏi</h3>
                <div class="erv-map">
                    @foreach($questions as $index => $question)
                        @php
                            $selected = $submitted[$question->id] ?? null;
                            $isManualType = in_array($question->type, $manualTypes, true);
                            $isAnswered = $selected !== null && $selected !== '' && $selected !== [];
                            $selectedIds = is_array($selected)
                                ? array_map('intval', $selected)
                                : (($selected !== null && $selected !== '' && !is_array($selected) && is_numeric($selected)) ? [(int) $selected] : []);
                            $correctIds = collect($question->answers ?? [])
                                ->filter(fn ($answer) => (int) ($answer->is_correct ?? 0) === 1)
                                ->pluck('id')
                                ->map(fn ($id) => (int) $id)
                                ->values()
                                ->all();
                            $normalizedSelected = $selectedIds;
                            $normalizedCorrect = $correctIds;
                            sort($normalizedSelected);
                            sort($normalizedCorrect);
                            $isCorrect = !$isManualType && $isAnswered && !empty($normalizedCorrect) && $normalizedSelected === $normalizedCorrect;
                            $mapClass = $isManualType ? 'is-manual' : ($isCorrect ? 'is-correct' : (!$isAnswered ? 'is-empty' : ''));
                        @endphp
                        <a href="#question-{{ $index + 1 }}" class="erv-map-item {{ $mapClass }}">{{ $index + 1 }}</a>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
</div>
@stop
