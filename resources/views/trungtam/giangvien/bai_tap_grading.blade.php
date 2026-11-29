@extends($layout ?? "trungtam.center_gv_master")
@section("page_title", (!empty($isJlpt) ? "Chi tiết bài làm - " : "Chấm điểm - ") . $submission->hodem . " " . $submission->ten)
@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
:root {
    --primary: #0f172a;
    --accent: #2563eb;
    --accent-strong: #1d4ed8;
    --accent-soft: #eff6ff;
    --success: #059669;
    --success-soft: #ecfdf5;
    --warning: #d97706;
    --warning-soft: #fffbeb;
    --danger: #dc2626;
    --danger-soft: #fef2f2;
    --surface: #ffffff;
    --surface-muted: #f8fafc;
    --surface-elevated: #fdfefe;
    --border: #dbe4f0;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --shadow-soft: 0 20px 45px -28px rgba(15, 23, 42, 0.28);
    --shadow-card: 0 18px 40px -26px rgba(37, 99, 235, 0.22);
}
*{font-family:'Inter',sans-serif}
body {
    background:
        radial-gradient(circle at top left, rgba(37,99,235,0.08), transparent 24%),
        radial-gradient(circle at top right, rgba(5,150,105,0.08), transparent 20%),
        linear-gradient(180deg, #f7faff 0%, #eef4fb 100%);
}
.grading-container {
    max-width: 1440px;
    margin: 0 auto;
    padding: 28px 24px 32px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) 390px;
    gap: 28px;
    align-items: start;
}
.grading-main { display: flex; flex-direction: column; gap: 24px; }
.grading-card {
    background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(248,250,252,0.98) 100%);
    border-radius: 24px;
    border: 1px solid rgba(219,228,240,0.95);
    box-shadow: var(--shadow-soft);
    overflow: hidden;
}
.card-head {
    padding: 20px 24px;
    border-bottom: 1px solid rgba(219,228,240,0.9);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(246,249,252,0.92) 100%);
}
.card-title {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 10px;
    letter-spacing: -0.01em;
}
.card-body { padding: 26px; }

.sub-content {
    font-size: 15px;
    color: var(--text-main);
    line-height: 1.85;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    padding: 20px 22px;
    border-radius: 16px;
    border: 1px solid rgba(219,228,240,0.92);
}
.file-list { display: grid; gap: 12px; margin-top: 20px; }
.file-item {
    border-radius: 16px;
    border: 1px solid rgba(219,228,240,0.95);
    padding: 15px 18px;
    display: flex;
    align-items: center;
    gap: 15px;
    background: rgba(255,255,255,0.96);
    text-decoration: none;
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background .18s ease;
}
.file-item:hover {
    transform: translateY(-1px);
    border-color: rgba(37,99,235,0.32);
    box-shadow: 0 16px 28px -24px rgba(37,99,235,0.45);
    background: #f8fbff;
}
.file-preview-stack {
    display: grid;
    gap: 18px;
    margin-top: 18px;
}
.file-preview-card {
    border-radius: 18px;
    border: 1px solid rgba(219,228,240,0.95);
    background: rgba(255,255,255,0.96);
    overflow: hidden;
    box-shadow: 0 18px 34px -30px rgba(15,23,42,0.22);
}
.file-preview-head {
    padding: 14px 18px;
    border-bottom: 1px solid rgba(219,228,240,0.9);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(246,249,252,0.92) 100%);
}
.file-preview-title {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary);
}
.file-preview-meta {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.file-preview-body {
    padding: 18px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
}
.file-preview-frame,
.file-preview-image,
.file-preview-video,
.file-preview-audio {
    width: 100%;
    border: 1px solid var(--border);
    border-radius: 16px;
    background: #f8fafc;
}
.file-preview-frame {
    min-height: 720px;
}
.file-preview-image {
    display: block;
    max-height: 820px;
    object-fit: contain;
}
.file-preview-video {
    min-height: 320px;
}
.file-preview-audio {
    min-height: 54px;
}
.file-preview-empty {
    border: 1px dashed rgba(148,163,184,0.45);
    border-radius: 16px;
    padding: 18px;
    color: var(--text-muted);
    background: rgba(248,250,252,0.9);
    line-height: 1.7;
}

.grading-sidebar { position: sticky; top: 20px; }
.grade-form {
    background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(248,250,252,0.96) 100%);
    border-radius: 26px;
    padding: 24px;
    border: 1px solid rgba(219,228,240,0.95);
    box-shadow: var(--shadow-card);
}
.student-summary {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 22px;
    padding-bottom: 18px;
    border-bottom: 1px solid rgba(219,228,240,0.9);
}
.student-avatar {
    width: 54px;
    height: 54px;
    border-radius: 16px;
    background: linear-gradient(135deg, #eff6ff 0%, #e2e8f0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    font-weight: 800;
    font-size: 18px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.85);
}
.student-name {
    font-weight: 800;
    font-size: 16px;
    color: var(--primary);
    line-height: 1.4;
}
.student-code {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 2px;
}
.score-summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 20px;
}
.score-summary-card {
    border-radius: 18px;
    border: 1px solid rgba(219,228,240,0.95);
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    padding: 14px 14px 16px;
    min-height: 96px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
}
.score-summary-card.is-auto {
    background: linear-gradient(180deg, #ffffff 0%, #effcf6 100%);
}
.score-summary-card.is-manual {
    background: linear-gradient(180deg, #ffffff 0%, #fffbeb 100%);
}
.score-summary-card.is-final {
    background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%);
}
.score-summary-label {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    line-height: 1.35;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}
.score-summary-value {
    font-size: 33px;
    line-height: 1;
    font-weight: 800;
    letter-spacing: -0.04em;
    margin-top: 12px;
}
.score-summary-card.is-auto .score-summary-value { color: var(--success); }
.score-summary-card.is-manual .score-summary-value { color: var(--warning); }
.score-summary-card.is-final .score-summary-value { color: #4f46e5; }

.grading-tip {
    margin-bottom: 24px;
    background: linear-gradient(135deg, rgba(239,246,255,0.92) 0%, rgba(232,240,255,0.98) 100%);
    border: 1px solid rgba(147,197,253,0.65);
    color: #1d4ed8;
    border-radius: 18px;
    padding: 15px 16px;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.6;
}
.grading-tip i { margin-right: 6px; }

.form-label {
    font-size: 12px;
    font-weight: 800;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 10px;
    display: block;
}
.score-input {
    font-size: 34px;
    font-weight: 800;
    text-align: center;
    border-radius: 18px;
    border: 1.5px solid rgba(219,228,240,0.95);
    width: 100%;
    padding: 14px 16px;
    color: var(--accent-strong);
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
}
.score-input:focus,
.grading-textarea:focus {
    outline: none;
    border-color: rgba(37,99,235,0.42);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.08);
    background: #ffffff;
}
.grading-textarea {
    width: 100%;
    border-radius: 18px;
    border: 1.5px solid rgba(219,228,240,0.95);
    padding: 14px 16px;
    font-size: 14px;
    line-height: 1.7;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    min-height: 146px;
    resize: vertical;
}
.grading-actions { display: grid; gap: 10px; }
.grading-btn {
    border-radius: 16px;
    padding: 14px 18px;
    font-weight: 800;
    font-size: 15px;
    border: none;
    width: 100%;
    transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease;
}
.grading-btn:hover {
    transform: translateY(-1px);
}
.grading-btn-primary {
    background: linear-gradient(135deg, #4f46e5 0%, #6d28d9 100%);
    color: #fff;
    box-shadow: 0 16px 30px -22px rgba(79,70,229,0.68);
}
.grading-btn-success {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    color: #fff;
    box-shadow: 0 16px 30px -22px rgba(5,150,105,0.65);
}
.grading-cancel-link {
    display: block;
    text-align: center;
    margin-top: 16px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-muted);
    text-decoration: none;
}
.grading-cancel-link:hover { color: var(--primary); }

.review-question {
    border: 1px solid rgba(219,228,240,0.95);
    border-radius: 22px;
    padding: 20px;
    background: linear-gradient(180deg, rgba(255,255,255,0.98) 0%, rgba(249,251,255,0.98) 100%);
    margin-top: 14px;
    box-shadow: 0 18px 34px -30px rgba(15,23,42,0.22);
}
.review-question.is-child {
    margin-left: 18px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
}
.review-question-correct {
    border-color: rgba(52,211,153,0.4);
    background: linear-gradient(180deg, rgba(236,253,245,0.72) 0%, #ffffff 100%);
}
.review-question-incorrect {
    border-color: rgba(248,113,113,0.36);
    background: linear-gradient(180deg, rgba(254,242,242,0.76) 0%, #ffffff 100%);
}
.review-question-submitted {
    border-color: rgba(96,165,250,0.34);
    background: linear-gradient(180deg, rgba(239,246,255,0.78) 0%, #ffffff 100%);
}
.review-question-missing {
    border-color: rgba(203,213,225,0.86);
    background: linear-gradient(180deg, rgba(248,250,252,0.95) 0%, #ffffff 100%);
}
.review-question-head {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: flex-start;
    margin-bottom: 16px;
}
.review-question-title { display: flex; gap: 12px; align-items: flex-start; flex: 1; }
.review-q-num {
    min-width: 36px;
    height: 36px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%);
    color: #334155;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 12px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.86);
}
.review-q-text {
    font-size: 15px;
    line-height: 1.8;
    font-weight: 700;
    color: var(--text-main);
}
.review-badge {
    border-radius: 999px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    border: 1px solid transparent;
}
.review-badge-correct { background: #dcfce7; color: #166534; border-color: rgba(22,101,52,0.08); }
.review-badge-incorrect { background: #fee2e2; color: #b91c1c; border-color: rgba(185,28,28,0.08); }
.review-badge-submitted { background: #dbeafe; color: #1d4ed8; border-color: rgba(29,78,216,0.08); }
.review-badge-missing { background: #e2e8f0; color: #64748b; border-color: rgba(100,116,139,0.08); }
.review-badge-neutral { background: #e0f2fe; color: #0369a1; border-color: rgba(3,105,161,0.08); }
.review-options { display: grid; gap: 10px; }
.review-option {
    border-radius: 16px;
    border: 1px solid rgba(219,228,240,0.96);
    padding: 15px 16px;
    background: rgba(255,255,255,0.98);
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
}
.review-option-main { display: flex; gap: 10px; align-items: center; min-width: 0; }
.review-option-icon { color: #64748b; font-size: 16px; width: 18px; text-align: center; }
.review-option-label { font-weight: 800; color: var(--accent); min-width: 24px; }
.review-option-text { color: #334155; font-weight: 500; line-height: 1.6; }
.review-option-correct,
.review-option-correct-outline {
    border-color: rgba(52,211,153,0.4);
    background: linear-gradient(180deg, rgba(236,253,245,0.72) 0%, #ffffff 100%);
}
.review-option-wrong {
    border-color: rgba(248,113,113,0.34);
    background: linear-gradient(180deg, rgba(254,242,242,0.8) 0%, #ffffff 100%);
}
.review-option-flags { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
.flag-correct, .flag-wrong {
    border-radius: 999px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 700;
}
.flag-correct { background: #dcfce7; color: #166534; }
.flag-wrong { background: #fee2e2; color: #b91c1c; }
.review-audio-wrap,
.review-manual-box {
    background: linear-gradient(180deg, rgba(248,250,252,0.95) 0%, rgba(255,255,255,0.98) 100%);
    border: 1px solid rgba(219,228,240,0.95);
    border-radius: 16px;
    padding: 15px 16px;
}
.review-audio-player { width: 100%; min-height: 42px; }
.review-file-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    color: var(--accent);
    text-decoration: none;
}
.review-file-link:hover { text-decoration: underline; }
.review-empty { color: var(--text-muted); font-style: italic; }
.review-matching-grid { display: grid; gap: 10px; }
.review-match-row {
    display: grid;
    grid-template-columns: 1fr 34px 1fr;
    align-items: center;
    gap: 12px;
    border-radius: 16px;
    padding: 14px 16px;
    border: 1px solid rgba(219,228,240,0.95);
    background: rgba(255,255,255,0.98);
}
.review-match-row.is-correct {
    border-color: rgba(52,211,153,0.38);
    background: linear-gradient(180deg, rgba(236,253,245,0.72) 0%, #ffffff 100%);
}
.review-match-row.is-wrong {
    border-color: rgba(248,113,113,0.34);
    background: linear-gradient(180deg, rgba(254,242,242,0.8) 0%, #ffffff 100%);
}
.review-match-left { font-weight: 700; color: var(--text-main); }
.review-match-arrow { text-align: center; color: #94a3b8; }
.review-match-right { font-weight: 600; color: #1e293b; }
.review-match-right small { display: block; margin-top: 4px; color: #059669; font-weight: 600; }
.review-score-box {
    margin-top: 16px;
    border-style: solid;
    background: linear-gradient(180deg, rgba(255,255,255,0.96) 0%, rgba(248,250,252,0.96) 100%);
}
.review-score-box.is-auto {
    background: linear-gradient(180deg, rgba(248,250,252,0.98) 0%, rgba(255,255,255,0.98) 100%);
}
.review-score-head {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.review-score-title {
    font-size: 12px;
    font-weight: 800;
    color: var(--primary);
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.review-score-status {
    font-size: 11px;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(226,232,240,0.75);
    color: #475569;
}
.review-score-status.is-positive {
    background: #dcfce7;
    color: #166534;
}
.review-score-status.is-negative {
    background: #fee2e2;
    color: #b91c1c;
}
.review-score-row {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}
.review-score-input {
    max-width: 168px;
    border-radius: 14px;
    border: 1.5px solid #cbd5e1;
    font-weight: 700;
    background: #ffffff;
    min-height: 46px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
}
.review-score-input.is-auto-success {
    border-color: rgba(52,211,153,0.55);
    background: #f8fffb;
}
.review-score-input.is-auto-empty {
    border-color: rgba(248,113,113,0.4);
    background: #fffafb;
}
.review-score-meta {
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 600;
}
@media (max-width: 1200px) {
    .grading-container {
        grid-template-columns: 1fr;
    }
    .grading-sidebar {
        position: static;
    }
}
@media (max-width: 900px) {
    .grading-container {
        padding: 18px 14px 24px;
        gap: 18px;
    }
    .card-head,
    .card-body,
    .grade-form {
        padding-left: 18px;
        padding-right: 18px;
    }
    .card-head,
    .review-question-head,
    .review-option {
        flex-direction: column;
        align-items: flex-start;
    }
    .score-summary-grid {
        grid-template-columns: 1fr;
    }
    .review-option-flags { justify-content: flex-start; }
    .review-match-row { grid-template-columns: 1fr; }
    .review-match-arrow { display: none; }
}

.hw-modal { position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; z-index: 999999 !important; display: flex; align-items: center; justify-content: center; padding: 20px; }
.hw-modal-backdrop { position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; background: rgba(15, 23, 42, 0.6) !important; backdrop-filter: blur(4px); animation: hw-fadeIn .2s ease-out; z-index: 1000000 !important; }
.hw-modal-content { position: relative !important; z-index: 1000001 !important; width: 100%; max-width: 480px; background: #fff !important; border-radius: 20px !important; box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35) !important; border: 1px solid #e2e8f0 !important; overflow: hidden; animation: hw-scaleIn .2s ease-out; }
@keyframes hw-fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes hw-scaleIn { from { opacity: 0; transform: scale(.95); } to { opacity: 1; transform: scale(1); } }
.hw-modal-header { padding: 22px 24px 16px; display: flex; align-items: center; gap: 14px; border-bottom: 1px solid #f1f5f9; }
.hw-modal-icon.danger { width: 44px; height: 44px; border-radius: 12px; background: #fef2f2; color: #dc2626; font-size: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.hw-modal-title { font-size: 18px; font-weight: 800; color: #0f172a; flex: 1; }
.hw-modal-close { border: none; background: transparent; font-size: 24px; color: #94a3b8; cursor: pointer; padding: 0 4px; line-height: 1; transition: color .2s; }
.hw-modal-close:hover { color: #0f172a; }
.hw-modal-body { padding: 20px 24px; font-size: 14px; color: #334155; line-height: 1.6; }
.hw-modal-footer { padding: 16px 24px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 12px; background: #f8fafc; border-top: 1px solid #f1f5f9; }
.hw-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; }
.hw-btn-ghost { background: #f8fafc; border: 1.5px solid #e2e8f0; color: #64748b; }
.hw-btn-ghost:hover { background: #f1f5f9; color: #334155; }
.hw-btn-danger { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #fff; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3); }
.hw-btn-danger:hover { box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4); transform: translateY(-1px); }
</style>

<div class="grading-container">
    <div class="grading-main">
        @php
            $normalizeFileUrl = function ($path) {
                if (!$path) {
                    return null;
                }

                if (str_starts_with($path, 'http')) {
                    return $path;
                }

                $publicPath = str_starts_with($path, '/storage/')
                    ? $path
                    : '/storage/' . ltrim($path, '/');

                return url($publicPath);
            };

            $assignmentFiles = collect();

            if (!empty($submission->homework_file_path)) {
                $assignmentFiles->push((object) [
                    'file_name' => $submission->homework_file_name ?: basename($submission->homework_file_path),
                    'file_path' => $submission->homework_file_path,
                    'ghi_chu' => 'File đề chính',
                ]);
            }

            foreach (($homeworkFiles ?? collect()) as $file) {
                $assignmentFiles->push($file);
            }

            $assignmentFiles = $assignmentFiles
                ->filter(fn ($file) => !empty($file->file_path))
                ->values();

            $resolveFileExtension = function ($file) use ($normalizeFileUrl) {
                $fileName = (string) ($file->file_name ?? '');

                if ($fileName !== '') {
                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                    if ($extension !== '') {
                        return $extension;
                    }
                }

                $url = $normalizeFileUrl($file->file_path ?? null);
                $path = parse_url($url ?? '', PHP_URL_PATH) ?: ($url ?? '');

                return strtolower(pathinfo($path, PATHINFO_EXTENSION));
            };

            $buildFilePreview = function ($file, ?string $fallbackNote = null) use ($normalizeFileUrl, $resolveFileExtension) {
                $url = $normalizeFileUrl($file->file_path ?? null);
                $extension = $resolveFileExtension($file);
                $name = (string) ($file->file_name ?? basename((string) ($file->file_path ?? '')));
                $kind = 'unsupported';
                $embedUrl = null;
                $label = strtoupper($extension ?: 'FILE');

                if (in_array($extension, ['pdf'], true)) {
                    $kind = 'iframe';
                    $embedUrl = $url . '#toolbar=0';
                    $label = 'PDF';
                } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'], true)) {
                    $kind = 'image';
                    $embedUrl = $url;
                    $label = 'IMAGE';
                } elseif (in_array($extension, ['mp4', 'webm', 'ogg', 'mov', 'm4v'], true)) {
                    $kind = 'video';
                    $embedUrl = $url;
                    $label = 'VIDEO';
                } elseif (in_array($extension, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                    $kind = 'audio';
                    $embedUrl = $url;
                    $label = 'AUDIO';
                } elseif (in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'], true) && !empty($url) && str_starts_with($url, 'http')) {
                    $kind = 'iframe';
                    $embedUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' . rawurlencode($url);
                    $label = 'OFFICE';
                } elseif (in_array($extension, ['txt', 'csv', 'json', 'xml', 'html', 'htm'], true)) {
                    $kind = 'iframe';
                    $embedUrl = $url;
                    $label = 'TEXT';
                }

                return (object) [
                    'name' => $name,
                    'url' => $url,
                    'extension' => $extension,
                    'kind' => $kind,
                    'embed_url' => $embedUrl,
                    'label' => $label,
                    'note' => $fallbackNote ?: 'Trình duyệt không hỗ trợ xem trước trực tiếp cho định dạng này.',
                ];
            };

            $renderFilePreview = function ($preview, string $openLabel = 'Mở riêng') {
                if (empty($preview?->url)) {
                    return '';
                }

                $title = e($preview->name);
                $meta = e($preview->label);
                $openLabel = e($openLabel);
                $openUrl = e($preview->url);

                if ($preview->kind === 'iframe') {
                    $embedUrl = e($preview->embed_url);

                    return <<<HTML
<div class="file-preview-card">
    <div class="file-preview-head">
        <div>
            <div class="file-preview-title">{$title}</div>
            <div class="file-preview-meta">{$meta}</div>
        </div>
        <a href="{$openUrl}" target="_blank" class="btn btn-sm" style="background:var(--accent);color:#fff;border-radius:10px;font-weight:700;padding:8px 14px">
            <i class="fa fa-external-link"></i> {$openLabel}
        </a>
    </div>
    <div class="file-preview-body">
        <iframe src="{$embedUrl}" title="{$title}" class="file-preview-frame"></iframe>
    </div>
</div>
HTML;
                }

                if ($preview->kind === 'image') {
                    return <<<HTML
<div class="file-preview-card">
    <div class="file-preview-head">
        <div>
            <div class="file-preview-title">{$title}</div>
            <div class="file-preview-meta">{$meta}</div>
        </div>
        <a href="{$openUrl}" target="_blank" class="btn btn-sm" style="background:var(--accent);color:#fff;border-radius:10px;font-weight:700;padding:8px 14px">
            <i class="fa fa-external-link"></i> {$openLabel}
        </a>
    </div>
    <div class="file-preview-body">
        <img src="{$openUrl}" alt="{$title}" class="file-preview-image">
    </div>
</div>
HTML;
                }

                if ($preview->kind === 'video') {
                    return <<<HTML
<div class="file-preview-card">
    <div class="file-preview-head">
        <div>
            <div class="file-preview-title">{$title}</div>
            <div class="file-preview-meta">{$meta}</div>
        </div>
        <a href="{$openUrl}" target="_blank" class="btn btn-sm" style="background:var(--accent);color:#fff;border-radius:10px;font-weight:700;padding:8px 14px">
            <i class="fa fa-external-link"></i> {$openLabel}
        </a>
    </div>
    <div class="file-preview-body">
        <video src="{$openUrl}" controls class="file-preview-video"></video>
    </div>
</div>
HTML;
                }

                if ($preview->kind === 'audio') {
                    return <<<HTML
<div class="file-preview-card">
    <div class="file-preview-head">
        <div>
            <div class="file-preview-title">{$title}</div>
            <div class="file-preview-meta">{$meta}</div>
        </div>
        <a href="{$openUrl}" target="_blank" class="btn btn-sm" style="background:var(--accent);color:#fff;border-radius:10px;font-weight:700;padding:8px 14px">
            <i class="fa fa-external-link"></i> {$openLabel}
        </a>
    </div>
    <div class="file-preview-body">
        <audio src="{$openUrl}" controls class="file-preview-audio"></audio>
    </div>
</div>
HTML;
                }

                $note = e($preview->note);

                return <<<HTML
<div class="file-preview-card">
    <div class="file-preview-head">
        <div>
            <div class="file-preview-title">{$title}</div>
            <div class="file-preview-meta">{$meta}</div>
        </div>
        <a href="{$openUrl}" target="_blank" class="btn btn-sm" style="background:var(--accent);color:#fff;border-radius:10px;font-weight:700;padding:8px 14px">
            <i class="fa fa-download"></i> Tải / mở file
        </a>
    </div>
    <div class="file-preview-body">
        <div class="file-preview-empty">{$note}</div>
    </div>
</div>
HTML;
            };

            $assignmentPreviews = $assignmentFiles
                ->map(fn ($file) => $buildFilePreview($file))
                ->filter(fn ($preview) => !empty($preview->url))
                ->values();

            $submissionFileUrl = !empty($submission->file_dinh_kem)
                ? $normalizeFileUrl($submission->file_dinh_kem)
                : null;
            $submissionPreview = $submissionFileUrl
                ? $buildFilePreview((object) [
                    'file_name' => basename(parse_url($submissionFileUrl, PHP_URL_PATH) ?: $submission->file_dinh_kem),
                    'file_path' => $submission->file_dinh_kem,
                ])
                : null;
        @endphp

        @if($submission->tieu_de || $submission->homework_description || $assignmentFiles->isNotEmpty())
            <div class="grading-card">
                <div class="card-head">
                    <h3 class="card-title"><i class="fa fa-file-pdf-o" style="color:#dc2626"></i> Đề bài & tài liệu chấm</h3>
                </div>
                <div class="card-body">
                    <div style="font-size:18px;font-weight:800;color:var(--primary);margin-bottom:8px">
                        {{ $submission->tieu_de }}
                    </div>

                    @if($submission->homework_description)
                        <div class="sub-content" style="margin-bottom:18px">
                            {!! nl2br(e($submission->homework_description)) !!}
                        </div>
                    @endif

                    @if($assignmentFiles->isNotEmpty())
                        <div class="file-list" style="margin-top:0">
                            @foreach($assignmentFiles as $file)
                                @php $fileUrl = $normalizeFileUrl($file->file_path); @endphp
                                <div class="file-item">
                                    <i class="fa fa-file-text-o" style="font-size:24px; color:#dc2626"></i>
                                    <div style="flex:1">
                                        <div style="font-weight:700; font-size:14px; color:var(--primary)">
                                            {{ $file->file_name ?? basename($file->file_path) }}
                                        </div>
                                        <div style="font-size:11px; color:var(--text-muted)">
                                            {{ $file->ghi_chu ?: 'Tài liệu đề bài' }}
                                        </div>
                                    </div>
                                    <div style="display:flex;gap:8px;align-items:center">
                                        <a href="{{ $fileUrl }}" class="btn btn-sm" style="background:#dc2626;color:#fff;border-radius:10px;font-weight:700;padding:8px 12px">
                                            <i class="fa fa-download"></i> Tải
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($assignmentPreviews->isNotEmpty())
                            <div class="file-preview-stack">
                                @foreach($assignmentPreviews as $preview)
                                    {!! $renderFilePreview($preview, 'Mở riêng') !!}
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div style="color:var(--text-muted); font-style:italic">Bài tập này chưa có file đề đính kèm.</div>
                    @endif
                </div>
            </div>
        @endif

        @php
            $deleteRoute = !empty($readOnly)
                ? null
                : (Route::has('center.gv.homework.delete_submission')
                    ? route('center.gv.homework.delete_submission', $submission->id)
                    : null);
            $studentFullName = trim(($submission->hodem ?? '') . ' ' . ($submission->ten ?? '')) ?: 'học viên';
        @endphp
        <div class="grading-card">
            <div class="card-head">
                <h3 class="card-title"><i class="fa fa-paper-plane" style="color:var(--accent)"></i> Bài làm của sinh viên</h3>
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:12px; color:var(--text-muted)">Nộp lúc: {{ \Carbon\Carbon::parse($submission->ngay_nop ?? $submission->created_at)->format('H:i · d/m/Y') }}</span>
                    @if($deleteRoute)
                        <button type="button" class="btn btn-sm btn-danger" style="background:#fee2e2;color:#dc2626;border:1px solid #fca5a5;border-radius:10px;font-weight:700;padding:6px 12px;cursor:pointer;display:inline-flex;align-items:center;gap:6px" onclick="triggerDeleteSubmissionModal('{{ $deleteRoute }}', '{{ e($studentFullName) }}')" title="Xóa bài nộp">
                            <i class="fa fa-trash"></i> Xóa bài nộp
                        </button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                @if($submission->noi_dung_bai_lam)
                    <div class="sub-content">
                        {!! nl2br(e($submission->noi_dung_bai_lam)) !!}
                    </div>
                @else
                    <div style="color:var(--text-muted); font-style:italic">Sinh viên không nộp nội dung văn bản.</div>
                @endif

                @if($submission->file_dinh_kem)
                    <div class="file-list">
                        <a href="{{ $submissionFileUrl }}" target="_blank" class="file-item">
                            <i class="fa fa-file-text" style="font-size:24px; color:var(--accent)"></i>
                            <div style="flex:1">
                                <div style="font-weight:700; font-size:14px; color:var(--primary)">{{ basename($submission->file_dinh_kem) }}</div>
                                <div style="font-size:11px; color:var(--text-muted)">Tài liệu bổ sung</div>
                            </div>
                            <i class="fa fa-download" style="color:var(--text-muted)"></i>
                        </a>
                    </div>

                    @if($submissionPreview)
                        <div class="file-preview-stack">
                            {!! $renderFilePreview($submissionPreview, 'Mở riêng') !!}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Quiz Answers (if applicable) --}}
        @if(!empty($questions) && count($questions) > 0)
            <div class="grading-card">
                <div class="card-head">
                    <h3 class="card-title"><i class="fa fa-check-square" style="color:#10b981"></i> Câu trả lời của học viên</h3>
                </div>
                <div class="card-body">
                    @php $myAnswers = json_decode($submission->quiz_answers ?? '{}', true) ?: []; @endphp
                    @foreach($questions as $idx => $q)
                        @include('trungtam.giangvien.partials.homework_question_review', [
                            'question' => $q,
                            'answerMap' => $myAnswers,
                            'number' => $idx + 1,
                            'depth' => 0,
                        ])
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="grading-sidebar">
        <form id="homework-grade-form" action="{{ $saveGradeAction ?? route('center.gv.homework.save_grade', $submission->id) }}" method="POST" class="grade-form">
            @csrf
            @php
                $isQuizHomework = !empty($questions) && count($questions) > 0;
            @endphp
            <div class="student-summary">
                <div class="student-avatar">
                    {{ substr($submission->ten, 0, 1) }}
                </div>
                <div>
                    <div class="student-name">{{ $submission->hodem }} {{ $submission->ten }}</div>
                    <div class="student-code">{{ $submission->masv }}</div>
                </div>
            </div>

            @if($isQuizHomework)
                <div class="score-summary-grid">
                    <div class="score-summary-card is-auto">
                        <div class="score-summary-label">Điểm trắc nghiệm</div>
                        <div
                            class="score-summary-value"
                            id="grading-auto-score"
                            data-auto-score="{{ (float) ($submission->display_auto_score ?? $submission->auto_score ?? 0) }}">{{ number_format((float) ($submission->display_auto_score ?? $submission->auto_score ?? 0), 2) }}</div>
                    </div>
                    <div class="score-summary-card is-manual">
                        <div class="score-summary-label">Điểm chấm tay</div>
                        <div
                            class="score-summary-value"
                            id="grading-manual-score"
                            >0.00</div>
                    </div>
                    <div class="score-summary-card is-final">
                        <div class="score-summary-label">Tổng điểm</div>
                        <div
                            class="score-summary-value"
                            id="grading-final-score"
                            data-base-final-score="{{ (float) ($submission->display_final_score ?? $submission->final_score ?? $submission->diem ?? 0) }}">{{ number_format((float) ($submission->display_final_score ?? $submission->final_score ?? $submission->diem ?? 0), 2) }}</div>
                    </div>
                </div>

                @if(!empty($isJlpt))
                    <div class="grading-tip" style="background:#F2F4F7;border-color:#cbd5e1;color:#0D1830">
                        <i class="fa fa-graduation-cap" style="color:#55708F"></i> Bài thi JLPT đã được hệ thống tự động ghi nhận và tính điểm. Giáo viên xem chi tiết kết quả từng câu và có thể lưu thêm nhận xét cho học viên.
                    </div>
                @elseif(!empty($readOnly))
                    <div class="grading-tip">
                        <i class="fa fa-eye"></i> Phòng Đào tạo chỉ xem kết quả, việc chấm điểm do giáo viên thực hiện.
                    </div>
                @else
                    <div class="grading-tip">
                        <i class="fa fa-info-circle"></i> Ô chấm điểm đã được đặt ngay dưới từng câu trong phần bài làm để bạn chấm tới đâu nhập điểm tới đó.
                    </div>
                @endif
            @else
                <div style="margin-bottom:24px">
                    <label class="form-label">Điểm số</label>
                    <input type="number" step="0.1" name="diem" value="{{ $submission->diem }}" class="score-input" min="0" max="10" required @if(!empty($readOnly)) readonly disabled @endif>
                    <div style="text-align:center; font-size:11px; color:var(--text-muted); margin-top:8px">Thang điểm 10</div>
                </div>
            @endif

            <div style="margin-bottom:24px">
                <label class="form-label">Nhận xét của giáo viên</label>
                @if(!empty($readOnly))
                    <div class="grading-textarea" style="min-height:0;white-space:pre-line;background:#f8fafc;color:#334155">{{ $submission->nhan_xet ?: 'Chưa có nhận xét.' }}</div>
                @else
                    <textarea name="nhan_xet" rows="6" class="grading-textarea" placeholder="Viết nhận xét cho học viên...">{{ $submission->nhan_xet }}</textarea>
                @endif
            </div>

            <div class="grading-actions">
                @if(!empty($readOnly))
                @elseif(!empty($isJlpt))
                    <input type="hidden" name="publish_result" value="1">
                    <button type="submit" class="grading-btn grading-btn-primary" style="background:linear-gradient(135deg,var(--primary-dark,#071026),var(--primary-color,#0D1830));color:#fff">
                        <i class="fa fa-save"></i> Lưu nhận xét &amp; cập nhật
                    </button>
                @elseif($isQuizHomework && ($submission->result_publish_mode ?? '') === 'manual_publish')
                    <button type="submit" name="publish_result" value="0" class="grading-btn">
                        Lưu điểm, chưa công bố
                    </button>
                    <button type="submit" name="publish_result" value="1" class="grading-btn grading-btn-success">
                        Lưu và công bố điểm
                    </button>
                @else
                    <input type="hidden" name="publish_result" value="1">
                    <button type="submit" class="grading-btn grading-btn-success">
                        Lưu kết quả và công bố điểm
                    </button>
                @endif
                @if($deleteRoute)
                    <button type="button" class="grading-btn" style="background:linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);color:#fff;box-shadow:0 16px 30px -22px rgba(220,38,38,0.68);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px" onclick="triggerDeleteSubmissionModal('{{ $deleteRoute }}', '{{ e($studentFullName) }}')">
                        <i class="fa fa-trash"></i> Xóa bài nộp này
                    </button>
                @endif
            </div>

            <a href="{{ $backUrl ?? route('center.gv.homework.submissions', $submission->bai_tap_id) }}" class="grading-cancel-link">
                {{ $backLabel ?? 'Hủy bỏ' }}
            </a>
        </form>
    </div>
</div>

<div id="deleteSubmissionModal" class="hw-modal" style="display:none">
    <div class="hw-modal-backdrop" onclick="closeDeleteSubmissionModal()"></div>
    <div class="hw-modal-content">
        <div class="hw-modal-header">
            <div class="hw-modal-icon danger">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
            <div class="hw-modal-title">Xác nhận xóa bài nộp</div>
            <button type="button" class="hw-modal-close" onclick="closeDeleteSubmissionModal()">&times;</button>
        </div>
        <div class="hw-modal-body">
            <p id="deleteModalMessage">Bạn có chắc chắn muốn xóa bài nộp về nhà này của học viên?</p>
            <small style="color:#64748b;display:block;margin-top:6px">Hành động này sẽ xóa triệt để dữ liệu bài nộp và các tệp đính kèm audio/file trên server. Dữ liệu không thể khôi phục sau khi xóa.</small>
        </div>
        <div class="hw-modal-footer">
            <button type="button" class="hw-btn hw-btn-ghost" onclick="closeDeleteSubmissionModal()">Hủy bỏ</button>
            <form id="deleteSubmissionForm" method="POST" style="margin:0">
                @csrf
                <button type="submit" class="hw-btn hw-btn-danger">
                    <i class="fa fa-trash"></i> Xóa bài nộp
                </button>
            </form>
        </div>
    </div>
</div>
<script>
    (function () {
        const autoScoreEl = document.getElementById('grading-auto-score');
        const manualScoreEl = document.getElementById('grading-manual-score');
        const finalScoreEl = document.getElementById('grading-final-score');
        const manualInputs = Array.from(document.querySelectorAll('[data-manual-score-input="1"]'));

        if (!autoScoreEl || !manualScoreEl || !finalScoreEl) {
            return;
        }

        const roundScore = (value) => Math.round((Number(value) + Number.EPSILON) * 100) / 100;
        const formatScore = (value) => roundScore(value).toFixed(2);

        const syncFinalScore = () => {
            const autoScore = parseFloat(autoScoreEl.dataset.autoScore || '0') || 0;
            const manualScore = manualInputs.reduce((total, input) => {
                const maxScore = parseFloat(input.dataset.maxScore || '0') || 0;
                const currentValue = parseFloat(input.value || '0');
                const normalizedValue = Number.isNaN(currentValue)
                    ? 0
                    : Math.max(0, Math.min(currentValue, maxScore));

                return total + normalizedValue;
            }, 0);

            manualScoreEl.textContent = formatScore(manualScore);
            finalScoreEl.textContent = formatScore(autoScore + manualScore);
        };

        manualInputs.forEach((input) => {
            input.addEventListener('input', syncFinalScore);
            input.addEventListener('change', syncFinalScore);
        });

        syncFinalScore();
    })();

    function triggerDeleteSubmissionModal(actionUrl, studentName) {
        const modal = document.getElementById('deleteSubmissionModal');
        const form = document.getElementById('deleteSubmissionForm');
        const msg = document.getElementById('deleteModalMessage');

        if (!modal || !form || !msg) return;

        form.action = actionUrl;
        msg.innerHTML = 'Bạn có chắc chắn muốn xóa bài nộp về nhà này của học viên <strong>' + (studentName || 'học viên') + '</strong>?';
        modal.style.display = 'flex';
    }

    function closeDeleteSubmissionModal() {
        const modal = document.getElementById('deleteSubmissionModal');

        if (modal) modal.style.display = 'none';
    }
</script>
@endsection
