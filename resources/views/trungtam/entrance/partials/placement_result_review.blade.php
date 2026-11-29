@extends(request()->boolean('iframe') ? "trungtam.hocvien.iframe_exam_master" : ($layout ?? "trungtam.center_sv_master"))
@section('title', $title ?? ('Kết quả & Chi tiết bài thi - ' . ($exam->title ?? '')))
@section("page_title", $title ?? "Kết quả bài thi")
@section("content")
@php
    $hvBase = $hvBase ?? (config('app.is_center') ? '/hoc-vien' : '/sv/center');
    $backListUrl = $backUrl ?? ($hvBase . '/thi');
    $canShowImmediateResult = (bool) ($canShowImmediateResult ?? ((int) ($exam->publish_grade ?? 1) === 1));
    $canShowExplanation = (bool) ($canShowExplanation ?? true);
    $teacherTrialResult = request()->routeIs('center.gv.program.preview.exam_submit');

    $manualTypes = [
        'long_answer', 'short_answer', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'essay',
        'TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU',
        'SHORT_ANSWER', 'LONG_ANSWER', 'ESSAY', 'TU_LUAN', 'TU_LUAN_NGAN', 'TU_LUAN_DAI', 'TRA_LOI_NGAN', 'TEXT',
    ];
    $fillBlankTypes = ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'];
    $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];

    $normalizeMediaPath = static function (?string $path): ?string {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http') || str_starts_with($path, '/storage/')) {
            return $path;
        }

        return '/storage/' . ltrim($path, '/');
    };

    $questionCollection = collect($questions ?? []);
    $questionById = $questionCollection->keyBy(fn ($question) => (int) ($question->id ?? 0));
    $childrenByParent = $questionCollection->groupBy(fn ($question) => (int) ($question->parent_id ?? 0));
    $topLevelQuestions = $questionCollection->filter(fn ($question) => empty($question->parent_id))->values();
    $displayQuestionNumber = 0;

    $reviewItems = $topLevelQuestions->reduce(function ($carry, $question) use (&$displayQuestionNumber, $childrenByParent, $nestedStructuralTypes) {
        $type = strtoupper(trim((string) ($question->type ?? '')));
        $children = collect($childrenByParent[(int) ($question->id ?? 0)] ?? [])->values();

        if ($type === 'GROUP_HEADER') {
            $carry->push([
                'question' => $question,
                'display_number' => null,
                'is_group_header' => true,
            ]);

            foreach ($children as $child) {
                $displayQuestionNumber++;
                $carry->push([
                    'question' => $child,
                    'display_number' => $displayQuestionNumber,
                    'is_group_header' => false,
                ]);
            }

            return $carry;
        }

        if (in_array($type, $nestedStructuralTypes, true) && $children->isNotEmpty()) {
            foreach ($children as $child) {
                $displayQuestionNumber++;
                $carry->push([
                    'question' => $child,
                    'display_number' => $displayQuestionNumber,
                    'is_group_header' => false,
                ]);
            }

            return $carry;
        }

        $displayQuestionNumber++;
        $carry->push([
            'question' => $question,
            'display_number' => $displayQuestionNumber,
            'is_group_header' => false,
        ]);

        return $carry;
    }, collect());

    $manualGrades = json_decode($attempt->manual_grades ?? '[]', true) ?: [];
    $isGraded = 'graded' === ($attempt->status ?? '') || 'fully_graded' === ($attempt->grading_status ?? '');
    $teacherFeedback = $attempt->teacher_feedback ?? null;

    $resolveMondaiMeta = function ($question) use ($questionById) {
        $mondaiName = trim((string) ($question->mondai_name ?? ''));
        $mondaiInstructions = trim((string) ($question->mondai_instructions ?? ''));
        $mondaiId = (int) ($question->mondai_id ?? 0);

        if (($mondaiName === '' || $mondaiInstructions === '' || $mondaiId <= 0) && !empty($question->parent_id)) {
            $parentQuestion = $questionById->get((int) $question->parent_id);

            if ($parentQuestion) {
                $mondaiName = $mondaiName !== '' ? $mondaiName : trim((string) ($parentQuestion->mondai_name ?? ''));
                $mondaiInstructions = $mondaiInstructions !== '' ? $mondaiInstructions : trim((string) ($parentQuestion->mondai_instructions ?? ''));
                $mondaiId = $mondaiId > 0 ? $mondaiId : (int) ($parentQuestion->mondai_id ?? 0);
            }
        }

        $key = null;

        if ($mondaiId > 0) {
            $key = 'mondai_' . $mondaiId;
        } elseif ($mondaiName !== '') {
            $key = 'name_' . md5(mb_strtolower($mondaiName));
        } elseif ($mondaiInstructions !== '') {
            $key = 'instructions_' . md5($mondaiInstructions);
        }

        return [
            'key' => $key,
            'name' => $mondaiName,
            'instructions' => $mondaiInstructions,
        ];
    };

    $evaluatedMapItems = [];
    $computedCorrectCount = 0;
    $computedTotalScorable = 0;
    $computedPendingCount = 0;

    foreach ($reviewItems as $idx => $rItem) {
        if (!empty($rItem['is_group_header'])) {
            continue;
        }
        $qObj = $rItem['question'];
        $dNum = $rItem['display_number'];
        $qTypeRaw = (string) ($qObj->type ?? '');
        $qTypeUpper = strtoupper(trim($qTypeRaw));
        $isMan = in_array($qTypeRaw, $manualTypes, true) || in_array($qTypeUpper, $manualTypes, true);
        $subVal = $submittedAnswers[$qObj->id] ?? null;
        $isAnsCorrect = false;
        $hasSubmittedAnswer = !($subVal === null || $subVal === '' || $subVal === []);

        if (!$isMan) {
            if (in_array($qTypeUpper, $fillBlankTypes, true)) {
                $optsB = json_decode($qObj->options_json ?? '[]', true) ?: [];
                $extB = $optsB['extracted_answers'] ?? [];
                $contentB = $optsB['content'] ?? $qObj->content;
                $matchOk = true;
                if (preg_match_all('/\[([^\]]+)\]/', (string) $contentB, $mB)) {
                    foreach ($mB[1] as $bIdx => $innerB) {
                        $bid = 'b_' . $bIdx;
                        $ansB = trim((string) ($subVal[$bid] ?? ''));
                        $corrB = $extB[$bIdx] ?? '';
                        if (!$corrB) {
                            if (str_contains($innerB, '|')) {
                                foreach (explode('|', $innerB) as $pB) {
                                    if (str_starts_with(trim($pB), '*')) {
                                        $corrB = trim(substr(trim($pB), 1));
                                        break;
                                    }
                                }
                            } else {
                                $corrB = trim($innerB);
                            }
                        }
                        if (trim(mb_strtolower($ansB)) !== trim(mb_strtolower((string) $corrB))) {
                            $matchOk = false;
                            break;
                        }
                    }
                } else {
                    $matchOk = false;
                }
                $isAnsCorrect = $matchOk;
            } elseif (in_array(strtolower($qTypeRaw), ['matching', 'noi'], true)) {
                $matchOk = is_array($subVal) && !empty($qObj->answers);
                if ($matchOk) {
                    foreach ($qObj->answers as $aObj) {
                        if (!isset($subVal[$aObj->id]) || (int) $subVal[$aObj->id] !== (int) $aObj->id) {
                            $matchOk = false;
                            break;
                        }
                    }
                }
                $isAnsCorrect = $matchOk;
            } elseif ($qTypeUpper === 'VUNG_NONG') {
                $optsVN = json_decode($qObj->options_json ?? '[]', true) ?: [];
                $coordsVN = $optsVN['coords'] ?? [];
                if (is_array($subVal) && isset($subVal['x'], $subVal['y'])) {
                    foreach ($coordsVN as $cVN) {
                        if (sqrt(pow($subVal['x'] - $cVN['x'], 2) + pow($subVal['y'] - $cVN['y'], 2)) <= ($cVN['r'] ?? 5)) {
                            $isAnsCorrect = true;
                            break;
                        }
                    }
                }
            } else {
                $corrIds = [];
                foreach ($qObj->answers ?? [] as $aObj) {
                    if (!empty($aObj->is_correct)) {
                        $corrIds[] = (int) $aObj->id;
                    }
                }
                if (is_array($subVal)) {
                    $subInts = array_map('intval', $subVal);
                    sort($subInts);
                    sort($corrIds);
                    $isAnsCorrect = !empty($corrIds) && $subInts === $corrIds;
                } elseif ($subVal !== null && $subVal !== '') {
                    $isAnsCorrect = in_array((int) $subVal, $corrIds, true);
                }
            }
        }

        $manualScoreVal = $manualGrades[$qObj->id] ?? null;
        $manualScoreNum = is_numeric($manualScoreVal) ? (float) $manualScoreVal : 0.0;

        if ($isMan) {
            if ($isGraded || $manualScoreVal !== null) {
                $itemState = $manualScoreNum > 0 ? 'correct' : 'incorrect';
                if ($manualScoreNum > 0) {
                    $computedCorrectCount++;
                }
            } else {
                $itemState = 'pending';
                $computedPendingCount++;
            }
        } else {
            $itemState = $isAnsCorrect ? 'correct' : 'incorrect';
            if ($isAnsCorrect) {
                $computedCorrectCount++;
            }
        }

        $computedTotalScorable++;
        $evaluatedMapItems[$dNum] = [
            'display_number' => $dNum,
            'question_id' => $qObj->id,
            'state' => $itemState,
            'is_manual' => $isMan,
            'is_correct' => $isAnsCorrect,
            'has_submitted' => $hasSubmittedAnswer,
            'manual_score' => $manualScoreNum,
        ];
    }

    $configuredExamScore = (float) ($exam->total_score ?? 0);
    $totalPoints = $configuredExamScore > 0 ? $configuredExamScore : (float) ($result->total_points ?? 10);
    $earnedPoints = isset($result->earned_points)
        ? (float)$result->earned_points
        : (isset($attempt->score) ? (float)$attempt->score : 0.0);

    if ($earnedPoints > $totalPoints && $totalPoints > 0) {
        $earnedPoints = round(($earnedPoints / 100) * $totalPoints, 2);
    }

    $passPoints = (float) ($result->pass_points ?? ($exam->pass_points ?? (($totalPoints * (float) ($exam->pass_score ?? 50)) / 100)));
    $scorePercent = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 1) : 0.0;
    $passed = (bool) ($result->is_passed ?? false);

    $correctCount = (int) ($result->correct ?? $computedCorrectCount);
    $totalQuestionCount = (int) ($result->total ?? $computedTotalScorable);
    $accuracy = (float) ($accuracy ?? $result->accuracy ?? ($totalQuestionCount > 0 ? round(($correctCount / $totalQuestionCount) * 100, 1) : 0));

    $formatNumber = static function (float $val): string {
        $formatted = rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.');
        return $formatted === '' ? '0' : $formatted;
    };

    $earnedPointsText = $formatNumber($earnedPoints);
    $totalPointsText = $formatNumber($totalPoints);
    $passPointsText = $formatNumber($passPoints);
    $scorePercentText = $formatNumber($scorePercent);
    $accuracyText = $formatNumber($accuracy);

    $pendingManualGrading = (bool) ($result->is_pending_manual_grading ?? ($computedPendingCount > 0 && !$isGraded));
    $wrongCount = max(0, $totalQuestionCount - $correctCount - $computedPendingCount);
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;700;900&display=swap');

    .er-page {
        --er-primary: var(--primary-color, #0D1830);
        --er-primary-hover: var(--primary-dark, #071026);
        --er-primary-soft: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
        --er-success: #059669;
        --er-success-soft: #ecfdf5;
        --er-success-border: #a7f3d0;
        --er-danger: #dc2626;
        --er-danger-soft: #fef2f2;
        --er-danger-border: #fecaca;
        --er-warning: #d97706;
        --er-warning-soft: #fffbeb;
        --er-warning-border: #fde68a;
        --er-text-main: #0f172a;
        --er-text-muted: #64748b;
        --er-border: #e2e8f0;
        padding-bottom: 48px;
    }

    .er-page .center-page-header {
        background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3);
        margin-bottom: 20px;
    }

    .er-page .center-page-header-copy {
        flex: 1 1 320px;
        min-width: 0;
    }

    .er-page .center-page-header-copy > div:not(.center-page-header-icon) {
        flex: 1 1 auto;
        min-width: 0;
    }

    .er-page .center-page-header-actions {
        margin-left: auto;
        flex-shrink: 0;
    }

    .er-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #f8fafc;
        font-size: 12px;
        font-weight: 600;
    }

    .er-meta-chip.is-pass {
        background: rgba(16, 185, 129, 0.22);
        border-color: rgba(52, 211, 153, 0.45);
        color: #d1fae5;
    }

    .er-meta-chip.is-fail {
        background: rgba(239, 68, 68, 0.22);
        border-color: rgba(248, 113, 113, 0.45);
        color: #fee2e2;
    }

    .er-meta-chip.is-pending {
        background: rgba(245, 158, 11, 0.22);
        border-color: rgba(251, 191, 36, 0.45);
        color: #fef3c7;
    }

    /* Summary Stat Grid */
    .er-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .er-stat-card {
        background: #ffffff;
        border: 1px solid var(--er-border);
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .er-stat-card.is-pass {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border-color: #86efac;
    }

    .er-stat-card.is-fail {
        background: linear-gradient(135deg, #ffffff 0%, #fef2f2 100%);
        border-color: #fca5a5;
    }

    .er-stat-card.is-pending {
        background: linear-gradient(135deg, #ffffff 0%, #fffbeb 100%);
        border-color: #fcd34d;
    }

    .er-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .er-stat-icon.blue { background: var(--er-primary-soft); color: var(--er-primary); }
    .er-stat-icon.indigo { background: rgba(var(--primary-rgb, 13, 24, 48), 0.12); color: var(--primary-light, #1A2E5A); }
    .er-stat-icon.slate { background: #f1f5f9; color: #475569; }
    .er-stat-icon.green { background: #dcfce7; color: #059669; }
    .er-stat-icon.red { background: #fee2e2; color: #dc2626; }
    .er-stat-icon.amber { background: #fef3c7; color: #d97706; }

    .er-stat-body {
        min-width: 0;
        flex: 1;
    }

    .er-stat-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--er-text-muted);
        margin-bottom: 4px;
    }

    .er-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: var(--er-text-main);
        line-height: 1.2;
    }

    .er-stat-sub {
        font-size: 12px;
        font-weight: 600;
        color: var(--er-text-muted);
        margin-top: 3px;
    }

    /* Pending Publication Card */
    .er-wait-card {
        background: #ffffff;
        border: 1px solid var(--er-border);
        border-radius: 20px;
        padding: 48px 28px;
        text-align: center;
        max-width: 620px;
        margin: 16px auto 32px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }

    .er-wait-icon {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        background: var(--er-primary-soft);
        border: 3px solid rgba(var(--primary-rgb, 13, 24, 48), 0.2);
        color: var(--er-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        margin-bottom: 18px;
    }

    /* Main 2-column layout */
    .er-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 24px;
        align-items: start;
    }

    .er-main {
        min-width: 0;
    }

    .er-aside {
        position: sticky;
        top: 20px;
        min-width: 0;
    }

    .er-page.placement-test-review {
        max-width: 1180px;
        margin: 0 auto;
        padding: 16px 20px 48px;
    }

    .er-section-bar {
        background: #ffffff;
        border: 1px solid var(--er-border);
        border-radius: 16px;
        padding: 14px 20px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .er-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 800;
        color: var(--er-text-main);
        margin: 0;
    }

    .er-section-title i {
        color: var(--er-primary);
    }

    .er-filter-pills {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        flex-wrap: wrap;
    }

    .er-filter-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .er-filter-btn.is-active {
        background: var(--er-primary);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(var(--primary-rgb, 13, 24, 48), 0.2);
    }

    /* Teacher feedback */
    .er-feedback-card {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #86efac;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .er-feedback-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: #166534;
        font-weight: 800;
        font-size: 15px;
    }

    .er-feedback-body {
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(16, 185, 129, 0.25);
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 14px;
        color: #065f46;
        line-height: 1.7;
        white-space: pre-wrap;
    }

    /* Mondai & Group Headers */
    .et-mondai-intro-content,
    .et-question-text,
    .et-option-label,
    .et-option-text {
        font-family: "Noto Serif JP", "Inter", "Noto Sans JP", serif;
    }

    .et-mondai-intro-content :where(p, span, div, strong, b, em, i, u, li, td, th, label),
    .et-question-text :where(p, span, div, strong, b, em, i, u, li, td, th, label),
    .et-option-label :where(p, span, div, strong, b, em, i, u, li, td, th, label),
    .et-option-text :where(p, span, div, strong, b, em, i, u, li, td, th, label) {
        font-family: inherit !important;
    }

    .et-mondai-intro {
        margin-bottom: 16px;
        padding: 16px 20px;
        border-radius: 14px;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
    }

    .et-mondai-intro-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--er-primary-soft);
        color: var(--er-primary);
        font-size: 12px;
        font-weight: 800;
    }

    .et-mondai-intro-content {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.7;
        color: #0f172a;
        white-space: pre-line;
    }

    /* Question Card */
    .et-question {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid var(--er-border);
        border-left: 5px solid #94a3b8;
        padding: 22px 24px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        scroll-margin-top: 24px;
    }

    .et-question.correct {
        border-left-color: #10b981;
    }

    .et-question.incorrect {
        border-left-color: #ef4444;
    }

    .et-question.pending {
        border-left-color: #f59e0b;
    }

    .et-question-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .et-question-num-wrap {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .et-question-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 12px;
        background: var(--er-primary);
        color: #ffffff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 800;
    }

    .et-question.correct .et-question-num {
        background: #059669;
    }

    .et-question.incorrect .et-question-num {
        background: #dc2626;
    }

    .et-question.pending .et-question-num {
        background: #d97706;
    }

    .et-question-pts {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .feedback-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .badge-correct {
        background: #dcfce7;
        color: #166534;
    }

    .badge-wrong {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .et-question-text {
        font-size: 16px;
        font-weight: 600;
        line-height: 1.7;
        color: #0f172a;
        margin-bottom: 16px;
        overflow-wrap: anywhere;
    }

    .et-question-text img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    /* Options */
    .et-option {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 12px 16px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 10px;
        gap: 12px;
        background: #ffffff;
        transition: all 0.15s ease;
    }

    .et-option-left {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
        flex: 1;
    }

    .et-option-left i {
        flex-shrink: 0;
        margin-top: 4px;
        font-size: 15px;
        color: #64748b;
    }

    .et-option-label {
        flex: 1;
        min-width: 0;
        word-break: break-word;
        font-size: 15px;
        line-height: 1.6;
        color: #1e293b;
    }

    .et-option.is-correct {
        border-color: #10b981;
        background: #ecfdf5;
    }

    .et-option.is-correct .et-option-left i,
    .et-option.is-correct .et-option-label {
        color: #065f46;
        font-weight: 600;
    }

    .et-option.is-wrong {
        border-color: #ef4444;
        background: #fef2f2;
    }

    .et-option.is-wrong .et-option-left i,
    .et-option.is-wrong .et-option-label {
        color: #991b1b;
        font-weight: 600;
    }

    .et-option-tags {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .et-opt-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .et-opt-tag.tag-right {
        background: #d1fae5;
        color: #065f46;
    }

    .et-opt-tag.tag-user-wrong {
        background: #fee2e2;
        color: #991b1b;
    }

    .et-explanation-box {
        margin-top: 14px;
        padding: 14px 16px;
        border-radius: 12px;
        background: var(--er-primary-soft);
        border: 1px solid rgba(var(--primary-rgb, 13, 24, 48), 0.2);
        color: var(--er-primary);
        font-size: 14px;
        line-height: 1.7;
    }

    /* Sticky Question Map Sidebar */
    .er-map-card {
        background: #ffffff;
        border: 1px solid var(--er-border);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .er-map-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--er-text-main);
        margin: 0 0 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .er-map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 14px;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }

    .er-map-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .er-map-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        display: inline-block;
    }

    .er-map-dot.correct { background: #10b981; }
    .er-map-dot.incorrect { background: #ef4444; }
    .er-map-dot.pending { background: #f59e0b; }

    .er-map-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 8px;
    }

    .er-map-btn {
        height: 38px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 13px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        transition: transform 0.12s ease, box-shadow 0.12s ease;
    }

    .er-map-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08);
    }

    .er-map-btn.is-correct {
        background: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
    }

    .er-map-btn.is-incorrect {
        background: #fef2f2;
        border-color: #ef4444;
        color: #991b1b;
    }

    .er-map-btn.is-pending {
        background: #fffbeb;
        border-color: #f59e0b;
        color: #92400e;
    }

    .placement-test-review .er-map-btn.is-selected {
        border-width: 3px;
        box-shadow: 0 0 0 2px rgba(30, 58, 138, 0.12);
        transform: scale(1.06);
    }

    .placement-test-review .er-filter-pills {
        display: none;
    }

    .er-map-actions {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .er-btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 10px 16px;
        border-radius: 10px;
        background: var(--er-primary);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        border: 1px solid var(--er-primary);
        transition: all 0.15s ease;
    }

    .er-btn-back:hover {
        background: var(--er-primary-hover);
        border-color: var(--er-primary-hover);
        color: #ffffff !important;
    }

    /* Mobile Question Map Fab & Drawer */
    .er-mobile-map-fab {
        display: none;
        position: fixed;
        right: 16px;
        bottom: 18px;
        z-index: 1040;
        background: var(--er-primary);
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 8px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.28);
        align-items: center;
        gap: 8px;
    }

    .er-mobile-drawer-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 1045;
    }

    .er-mobile-drawer-backdrop.is-open {
        display: block;
    }

    @media (max-width: 1150px) {
        .er-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .er-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .er-aside {
            display: none;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            top: auto;
            z-index: 1050;
            background: #ffffff;
            border-radius: 20px 20px 0 0;
            padding: 18px;
            box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.2);
            max-height: 80vh;
            overflow-y: auto;
        }

        .er-aside.is-open {
            display: block;
        }

        .er-aside .er-map-card {
            border: none;
            padding: 0;
            box-shadow: none;
        }

        .er-mobile-map-fab {
            display: inline-flex;
        }
    }

    @media (max-width: 640px) {
        .er-summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .er-stat-card {
            padding: 14px 16px;
        }

        .er-stat-value {
            font-size: 19px;
        }

        .et-question {
            padding: 16px;
        }

        .et-option {
            flex-direction: column;
            gap: 8px;
        }

        .et-option-tags {
            align-self: flex-start;
            margin-left: 26px;
        }
    }
</style>

<div class="er-page placement-test-review">
    <x-center.page-header
        :title="$exam->title ?? 'Kết quả bài thi'"
        :description="($exam->ten_lop ?? 'Lớp học phần') . (!empty($exam->ten_khoa_hoc) ? ' · ' . $exam->ten_khoa_hoc : '')"
        icon="fa-file-text-o"
        :action-url="$backListUrl"
        :action-label="$backActionLabel ?? 'Danh sách bài thi'"
        action-icon="fa-arrow-left"
    >
        <x-slot:meta>
            @if(!empty($candidateName))
                <span class="er-meta-chip">
                    <i class="fa fa-user"></i>
                    {{ $candidateName }}
                </span>
            @endif
            @if(!empty($candidateEmail))
                <span class="er-meta-chip">
                    <i class="fa fa-envelope-o"></i>
                    {{ $candidateEmail }}
                </span>
            @endif
            @if(!empty($attempt->submitted_at))
                <span class="er-meta-chip">
                    <i class="fa fa-clock-o"></i>
                    Nộp lúc: {{ date('H:i d/m/Y', strtotime((string) $attempt->submitted_at)) }}
                </span>
            @endif
            @if($canShowImmediateResult)
                @if($pendingManualGrading)
                    <span class="er-meta-chip is-pending">
                        <i class="fa fa-hourglass-half"></i> Đang chờ chấm tự luận
                    </span>
                @endif
            @else
                <span class="er-meta-chip is-pending">
                    <i class="fa fa-lock"></i> Chờ công bố kết quả
                </span>
            @endif
        </x-slot:meta>
    </x-center.page-header>

    @if(!$canShowImmediateResult)
        <div class="er-wait-card">
            <div class="er-wait-icon">
                <i class="fa fa-paper-plane-o"></i>
            </div>
            <h3 style="margin:0 0 10px;font-size:22px;font-weight:800;color:#0f172a">Nộp bài thi thành công!</h3>
            <p style="margin:0 auto 24px;max-width:460px;font-size:14px;line-height:1.7;color:#64748b">
                @if($teacherTrialResult)
                    Bài làm và điểm của giảng viên không được lưu vào hệ thống. Đề thi này đang ở chế độ <strong>Chờ công bố kết quả</strong>, nên điểm và đáp án chưa được hiển thị.
                @else
                    Bài làm của bạn đã được hệ thống ghi nhận. Kỳ thi này hiện đang ở chế độ <strong>Chờ công bố điểm</strong>, bạn sẽ xem được điểm số và đáp án chi tiết sau khi giảng viên phát hành kết quả.
                @endif
            </p>
            <a href="{{ $backListUrl }}" class="er-btn-back" style="max-width:220px;margin:0 auto">
                <i class="fa fa-arrow-left"></i> Quay lại danh sách bài thi
            </a>
        </div>
    @else
        {{-- 4-Stat Summary Grid --}}
        <div class="er-summary-grid">
            <div class="er-stat-card">
                <div class="er-stat-icon blue">
                    <i class="fa fa-check-square-o"></i>
                </div>
                <div class="er-stat-body">
                    <div class="er-stat-label">Số câu đúng</div>
                    <div class="er-stat-value">{{ $correctCount }} / {{ $totalQuestionCount }} <span style="font-size:14px;font-weight:700;color:#64748b">câu</span></div>
                    <div class="er-stat-sub">
                        @if($computedPendingCount > 0)
                            {{ $computedPendingCount }} câu tự luận chờ chấm
                        @endif
                    </div>
                </div>
            </div>

            <div class="er-stat-card">
                <div class="er-stat-icon indigo">
                    <i class="fa fa-star"></i>
                </div>
                <div class="er-stat-body">
                    <div class="er-stat-label">Điểm đạt được</div>
                    <div class="er-stat-value">{{ $earnedPointsText }} / {{ $totalPointsText }} <span style="font-size:14px;font-weight:700;color:#64748b">điểm</span></div>
                </div>
            </div>

            @if($pendingManualGrading)
                <div class="er-stat-card is-pending">
                    <div class="er-stat-icon amber">
                        <i class="fa fa-hourglass-half"></i>
                    </div>
                    <div class="er-stat-body">
                        <div class="er-stat-label">Tự luận</div>
                        <div class="er-stat-value" style="color:#b45309;font-size:19px">Đang chờ chấm</div>
                        <div class="er-stat-sub" style="color:#92400e">Chờ giáo viên chấm tự luận</div>
                    </div>
                </div>
            @else
                <div class="er-stat-card">
                    <div class="er-stat-icon green">
                        <i class="fa fa-pie-chart"></i>
                    </div>
                    <div class="er-stat-body">
                        <div class="er-stat-label">Tỷ lệ chính xác</div>
                        <div class="er-stat-value" style="color:#059669">{{ $accuracyText }}%</div>
                        <div class="er-stat-sub" style="color:#64748b">{{ $correctCount }} / {{ $totalQuestionCount }} câu đúng</div>
                    </div>
                </div>
            @endif

            <div class="er-stat-card">
                <div class="er-stat-icon blue">
                    <i class="fa fa-clock-o"></i>
                </div>
                <div class="er-stat-body">
                    <div class="er-stat-label">Tổng thời gian làm bài</div>
                    <div class="er-stat-value" style="font-size:19px">{{ $durationDisplay }}</div>
                </div>
            </div>
        </div>

        <div class="er-layout">
            <div class="er-main">
                @if($teacherFeedback)
                    <div class="er-feedback-card">
                        <div class="er-feedback-head">
                            <i class="fa fa-commenting"></i>
                            <span>Nhận xét từ giảng viên</span>
                        </div>
                        <div class="er-feedback-body">{{ $teacherFeedback }}</div>
                    </div>
                @endif

                <div class="er-section-bar">
                    <h4 class="er-section-title">
                        <i class="fa fa-list-alt"></i>
                        <span>Phần làm bài & Đáp án đúng</span>
                    </h4>
                    <div class="er-filter-pills" id="erFilterPills">
                        <button type="button" class="er-filter-btn is-active" data-filter="all">
                            Tất cả ({{ $totalQuestionCount }})
                        </button>
                        <button type="button" class="er-filter-btn" data-filter="correct">
                            Đúng ({{ $correctCount }})
                        </button>
                        <button type="button" class="er-filter-btn" data-filter="incorrect">
                            Sai / Chưa làm ({{ $wrongCount }})
                        </button>
                        @if($computedPendingCount > 0)
                            <button type="button" class="er-filter-btn" data-filter="pending">
                                Chờ chấm ({{ $computedPendingCount }})
                            </button>
                        @endif
                    </div>
                </div>

                @php $previousMondaiKey = null; @endphp
                @foreach($reviewItems as $reviewItem)
                    @php
                        $q = $reviewItem['question'];
                        $displayNumber = $reviewItem['display_number'];
                        $isGroupHeader = (bool) ($reviewItem['is_group_header'] ?? false);
                    @endphp

                    @if($isGroupHeader)
                        @php
                            $groupHeaderContent = render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', (string) ($q->content ?? '')));
                        @endphp
                        <div class="et-question pending" data-question-group="1">
                            <div class="et-question-top">
                                <span class="feedback-badge badge-pending">Nhóm câu hỏi</span>
                            </div>
                            <div class="et-question-text" style="margin-bottom:0">
                                {!! $groupHeaderContent !!}
                            </div>
                            @if($canShowExplanation && !empty($q->explanation))
                                <div class="et-explanation-box">
                                    <strong style="display:block;margin-bottom:4px"><i class="fa fa-lightbulb-o"></i> Giải thích</strong>
                                    {!! render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', (string) $q->explanation)) !!}
                                </div>
                            @endif
                        </div>
                        @php $previousMondaiKey = null; @endphp
                        @continue
                    @endif

                    @php
                        $mondaiMeta = $resolveMondaiMeta($q);
                        $parentQuestion = !empty($q->parent_id) ? $questionById->get((int) $q->parent_id) : null;
                        $parentType = strtoupper(trim((string) ($parentQuestion->type ?? '')));
                        $parentOptions = json_decode($parentQuestion->options_json ?? '[]', true);
                        $parentOptions = is_array($parentOptions) ? $parentOptions : [];
                        $audioSrc = $normalizeMediaPath($parentOptions['audio'] ?? null);
                        $imageSrc = $normalizeMediaPath($parentOptions['image'] ?? null);
                        $parentContent = render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', (string) ($parentQuestion->content ?? '')));

                        $evalInfo = $evaluatedMapItems[$displayNumber] ?? [
                            'state' => 'incorrect',
                            'is_manual' => false,
                            'is_correct' => false,
                            'has_submitted' => false,
                            'manual_score' => 0,
                        ];
                        $isManual = $evalInfo['is_manual'];
                        $isCorrect = $evalInfo['is_correct'];
                        $itemState = $evalInfo['state'];
                        $scoreEarnedText = $evalInfo['manual_score'];
                        $submitted = $submittedAnswers[$q->id] ?? null;
                        $qTypeUpper = strtoupper(trim((string) ($q->type ?? '')));
                        $qTypeLower = strtolower(trim((string) ($q->type ?? '')));
                    @endphp

                    @if(!empty($mondaiMeta['instructions']) && !empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $previousMondaiKey)
                        <div class="et-mondai-intro" data-mondai-intro="1">
                            @if(!empty($mondaiMeta['name']))
                                <div class="et-mondai-intro-label">
                                    <i class="fa fa-bookmark-o"></i>
                                    <span>{{ $mondaiMeta['name'] }}</span>
                                </div>
                            @endif
                            @if(!empty($mondaiMeta['instructions']))
                                <div class="et-mondai-intro-content">{!! render_safe_html($mondaiMeta['instructions']) !!}</div>
                            @endif
                        </div>
                        @php $previousMondaiKey = $mondaiMeta['key']; @endphp
                    @endif

                    <div id="exam-q-{{ $displayNumber }}" class="et-question {{ $itemState }}" data-question-state="{{ $itemState }}">
                        <div class="et-question-top">
                            <div class="et-question-num-wrap">
                                <span class="et-question-num">Câu {{ $displayNumber }}</span>
                                @if(!empty($q->points))
                                    <span class="et-question-pts">{{ $formatNumber((float) $q->points) }} điểm</span>
                                @endif
                            </div>

                            @if($isManual)
                                @if($isGraded)
                                    <span class="feedback-badge {{ $scoreEarnedText > 0 ? 'badge-correct' : 'badge-wrong' }}">
                                        <i class="fa {{ $scoreEarnedText > 0 ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                        Đã chấm: {{ $formatNumber((float) $scoreEarnedText) }}/{{ $formatNumber((float) ($q->points ?? 0)) }}đ
                                    </span>
                                @else
                                    <span class="feedback-badge badge-pending">
                                        <i class="fa fa-clock-o"></i> Đang chờ chấm
                                    </span>
                                @endif
                            @else
                                @if($isCorrect)
                                    <span class="feedback-badge badge-correct">
                                        <i class="fa fa-check-circle"></i> Chính xác
                                    </span>
                                @elseif(!$evalInfo['has_submitted'])
                                    <span class="feedback-badge badge-wrong">
                                        <i class="fa fa-minus-circle"></i> Chưa trả lời
                                    </span>
                                @else
                                    <span class="feedback-badge badge-wrong">
                                        <i class="fa fa-times-circle"></i> Chưa đúng
                                    </span>
                                @endif
                            @endif
                        </div>

                        @if($parentQuestion && $parentType === 'AUDIO_TRAC_NGHIEM')
                            <div style="margin-bottom:16px;padding:14px 16px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0">
                                <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;margin-bottom:8px">
                                    <i class="fa fa-headphones"></i> Ngữ liệu nghe
                                </div>
                                @if(!empty(trim(strip_tags((string) ($parentQuestion->content ?? '')))))
                                    <div style="margin-bottom:10px;line-height:1.7;color:#334155">{!! $parentContent !!}</div>
                                @endif
                                @if($audioSrc)
                                    <audio src="{{ $audioSrc }}" controls style="width:100%;margin-bottom:8px"></audio>
                                @endif
                                @if($imageSrc)
                                    <img src="{{ $imageSrc }}" alt="Audio illustration" style="max-width:100%;border-radius:10px">
                                @endif
                            </div>
                        @elseif($parentQuestion && $parentType === 'DOC_DOAN_TRAC_NGHIEM')
                            <div style="margin-bottom:16px;padding:14px 16px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0">
                                <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;margin-bottom:8px">
                                    <i class="fa fa-file-text-o"></i> Đoạn văn đọc hiểu
                                </div>
                                <div style="line-height:1.75;color:#334155">{!! $parentContent !!}</div>
                            </div>
                        @endif

                        @if(!in_array($qTypeUpper, $fillBlankTypes, true))
                            <div class="et-question-text">
                                {!! render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', (string) ($q->content ?? ''))) !!}
                            </div>
                        @endif

                        @php
                            $isChoiceQuestion = in_array($qTypeLower, ['single', 'true_false', 'multiple', 'multiple_choice', 'trac_nghiem', 'chon_mot', 'dung_sai', 'chon_nhieu', 'tn1', 'tn2', '1_lua_chon', 'nhieu_lua_chon', 'chon_hinh_anh'], true)
                                || (!empty($q->answers) && count($q->answers) > 0 && !in_array($qTypeLower, ['matching', 'noi'], true) && !$isManual && !in_array($qTypeUpper, $fillBlankTypes, true));
                        @endphp

                        @if($isChoiceQuestion)
                            @foreach($q->answers ?? [] as $a)
                                @php
                                    $isSelected = is_array($submitted)
                                        ? in_array((int) $a->id, array_map('intval', $submitted), true)
                                        : ($submitted !== null && $submitted !== '' && (int) $submitted === (int) $a->id);
                                    $isOptionCorrect = !empty($a->is_correct);
                                    $optClass = '';
                                    if ($isOptionCorrect) {
                                        $optClass = 'is-correct';
                                    } elseif ($isSelected) {
                                        $optClass = 'is-wrong';
                                    }
                                    $isMultiChoice = str_contains($qTypeLower, 'multiple') || str_contains($qTypeLower, 'nhieu') || $qTypeLower === 'tn2';
                                @endphp
                                <div class="et-option {{ $optClass }}">
                                    <div class="et-option-left">
                                        <i class="fa {{ $isSelected ? ($isMultiChoice ? 'fa-check-square-o' : 'fa-dot-circle-o') : ($isMultiChoice ? 'fa-square-o' : 'fa-circle-o') }}"></i>
                                        <span class="et-option-label">{!! render_safe_html((string) $a->content) !!}</span>
                                    </div>
                                    <div class="et-option-tags">
                                        @if($isSelected && $isOptionCorrect)
                                            <span class="et-opt-tag tag-right"><i class="fa fa-check"></i> Bạn chọn đúng</span>
                                        @elseif($isSelected && !$isOptionCorrect)
                                            <span class="et-opt-tag tag-user-wrong"><i class="fa fa-times"></i> Bạn chọn</span>
                                        @elseif($isOptionCorrect)
                                            <span class="et-opt-tag tag-right"><i class="fa fa-check"></i> Đáp án đúng</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @elseif(in_array($qTypeUpper, $fillBlankTypes, true))
                            @php
                                $opts = json_decode($q->options_json ?? '[]', true) ?: [];
                                $cContent = render_safe_html((string) ($opts['content'] ?? $q->content ?? ''));
                                $extracted = $opts['extracted_answers'] ?? [];

                                if (preg_match_all('/\[([^\]]+)\]/', (string) $cContent, $matches, PREG_OFFSET_CAPTURE)) {
                                    $offsetShift = 0;
                                    foreach ($matches[0] as $idx => $match) {
                                        $fullMatch = $match[0];
                                        $inner = $matches[1][$idx][0];
                                        $bid = 'b_' . $idx;
                                        $ans = trim((string) ($submitted[$bid] ?? ''));
                                        $correct = $extracted[$idx] ?? '';

                                        if (!$correct) {
                                            if (str_contains($inner, '|')) {
                                                foreach (explode('|', $inner) as $p) {
                                                    $tp = trim($p);
                                                    if (str_starts_with($tp, '*')) {
                                                        $correct = trim(substr($tp, 1));
                                                        break;
                                                    }
                                                }
                                            } else {
                                                $correct = trim($inner);
                                            }
                                        }

                                        $isRight = (trim(mb_strtolower($ans)) === trim(mb_strtolower((string) $correct)));
                                        $color = $isRight ? '#059669' : '#dc2626';
                                        $bg = $isRight ? '#ecfdf5' : '#fef2f2';
                                        $replacement = '<span style="display:inline-block;border-bottom:2px solid ' . $color . ';background:' . $bg . ';border-radius:6px;font-weight:700;color:' . $color . ';padding:1px 8px;margin:0 2px" title="Đáp án đúng: ' . e($correct) . '">' . e($ans ?: '(Trống)') . '</span>';
                                        if (!$isRight) {
                                            $replacement .= ' <span style="display:inline-block;font-size:13px;font-weight:700;color:#059669;background:#d1fae5;padding:1px 8px;border-radius:6px;margin-right:4px">✓ ' . e($correct) . '</span>';
                                        }
                                        $cContent = substr_replace($cContent, $replacement, $match[1] + $offsetShift, strlen($fullMatch));
                                        $offsetShift += strlen($replacement) - strlen($fullMatch);
                                    }
                                }
                            @endphp
                            <div style="line-height:2.2;font-size:15px;color:#1e293b;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid #e2e8f0">
                                {!! $cContent !!}
                            </div>
                        @elseif(in_array($qTypeLower, ['matching', 'noi'], true))
                            <div style="display:flex;flex-direction:column;gap:10px">
                                @foreach($q->answers ?? [] as $a)
                                    @php
                                        $userMatchId = isset($submitted[$a->id]) ? (int) $submitted[$a->id] : null;
                                        $isPairCorrect = ($userMatchId === (int) $a->id);
                                        $matchAns = collect($q->answers ?? [])->firstWhere('id', $userMatchId);
                                    @endphp
                                    <div style="display:grid;grid-template-columns:minmax(0,1fr) 32px minmax(0,1fr);align-items:center;background:{{ $isPairCorrect ? '#ecfdf5' : '#fef2f2' }};padding:12px 16px;border-radius:12px;border:1.5px solid {{ $isPairCorrect ? '#10b981' : '#ef4444' }}">
                                        <div style="font-weight:700;color:#1e293b;min-width:0;word-break:break-word">{{ $a->content }}</div>
                                        <div style="text-align:center;color:#64748b"><i class="fa fa-long-arrow-right"></i></div>
                                        <div style="font-weight:600;color:{{ $isPairCorrect ? '#065f46' : '#991b1b' }};min-width:0;word-break:break-word">
                                            <div>{{ $matchAns ? ($matchAns->match_content ?: $matchAns->content) : '(Chưa chọn)' }}</div>
                                            @if(!$isPairCorrect)
                                                <div style="font-size:12px;color:#059669;margin-top:4px;font-weight:700">
                                                    ✓ Đáp án đúng: {{ $a->match_content ?: $a->content }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($qTypeUpper === 'GHI_AM')
                            <div style="background:#f8fafc;padding:14px 16px;border-radius:12px;border:1px solid #e2e8f0">
                                @if($submitted && is_string($submitted))
                                    <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:8px">Bản thu âm đã nộp:</div>
                                    <audio src="{{ $submitted }}" controls style="width:100%"></audio>
                                @else
                                    <div style="color:#94a3b8;font-style:italic">Không có bản thu âm được nộp.</div>
                                @endif
                            </div>
                        @elseif($qTypeUpper === 'TAI_FILE')
                            <div style="background:var(--er-primary-soft);padding:14px 16px;border-radius:12px;border:1px dashed var(--er-primary);display:flex;align-items:center;gap:12px">
                                <div style="font-size:22px;color:var(--er-primary)"><i class="fa fa-file-o"></i></div>
                                <div style="flex:1;min-width:0">
                                    <div style="font-weight:700;color:var(--er-primary)">Tệp tin bài làm đã nộp</div>
                                    @if($submitted && is_string($submitted))
                                        <a href="{{ $submitted }}" target="_blank" style="font-size:13px;font-weight:600;color:var(--er-primary);text-decoration:underline">
                                            Xem / Tải tệp tin đã nộp
                                        </a>
                                    @else
                                        <span style="font-size:13px;color:#64748b">Chưa nộp tệp tin.</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div style="padding:14px 16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;white-space:pre-wrap;color:#1e293b;font-size:14px;line-height:1.7">
                                <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#64748b;margin-bottom:6px">Bài làm của bạn:</div>
                                {{ is_string($submitted) && trim($submitted) !== '' ? $submitted : '(Chưa có câu trả lời)' }}
                            </div>
                        @endif

                        @if($canShowExplanation && !empty($q->explanation))
                            <div class="et-explanation-box">
                                <strong style="display:block;margin-bottom:4px"><i class="fa fa-lightbulb-o"></i> Giải thích đáp án</strong>
                                {!! render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', (string) $q->explanation)) !!}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Sticky Question Map Sidebar --}}
            <aside class="er-aside" id="erQuestionMapAside">
                <div class="er-map-card">
                    <div class="er-map-title">
                        <span><i class="fa fa-th" style="color:var(--er-primary);margin-right:6px"></i> Bản đồ câu hỏi</span>
                        <span style="font-size:12px;font-weight:700;color:#64748b">{{ $correctCount }}/{{ $totalQuestionCount }} đúng</span>
                    </div>

                    <div class="er-map-legend">
                        <span class="er-map-legend-item"><span class="er-map-dot correct"></span> Đúng ({{ $correctCount }})</span>
                        <span class="er-map-legend-item"><span class="er-map-dot incorrect"></span> Sai ({{ $wrongCount }})</span>
                        @if($computedPendingCount > 0)
                            <span class="er-map-legend-item"><span class="er-map-dot pending"></span> Chờ chấm ({{ $computedPendingCount }})</span>
                        @endif
                    </div>

                    <div class="er-map-grid">
                        @foreach($evaluatedMapItems as $mapNum => $mapMeta)
                            <a
                                href="#exam-q-{{ $mapNum }}"
                                class="er-map-btn is-{{ $mapMeta['state'] }}"
                                data-map-jump="{{ $mapNum }}"
                                title="Câu {{ $mapNum }}"
                            >
                                {{ $mapNum }}
                            </a>
                        @endforeach
                    </div>

                    <div class="er-map-actions">
                        <a href="{{ $backListUrl }}" class="er-btn-back">
                            <i class="fa fa-arrow-left"></i> Danh sách bài thi
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        <button type="button" class="er-mobile-map-fab" id="erMobileMapBtn">
            <i class="fa fa-th"></i>
            <span>Bản đồ câu hỏi ({{ $correctCount }}/{{ $totalQuestionCount }})</span>
        </button>
        <div class="er-mobile-drawer-backdrop" id="erMobileMapBackdrop"></div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const questions = document.querySelectorAll('.et-question[data-question-state]');
    const mapLinks = document.querySelectorAll('[data-map-jump]');

    document.querySelectorAll('[data-question-group], [data-mondai-intro]').forEach(function (element) {
        element.hidden = true;
    });

    function showQuestion(number) {
        const activeId = 'exam-q-' + number;

        questions.forEach(function (card) {
            card.hidden = card.id !== activeId;
        });

        mapLinks.forEach(function (link) {
            const isSelected = link.getAttribute('data-map-jump') === String(number);
            link.classList.toggle('is-selected', isSelected);
            link.setAttribute('aria-current', isSelected ? 'true' : 'false');
        });
    }

    const mobileBtn = document.getElementById('erMobileMapBtn');
    const aside = document.getElementById('erQuestionMapAside');
    const backdrop = document.getElementById('erMobileMapBackdrop');

    function closeDrawer() {
        if (aside) aside.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    }

    if (mobileBtn && aside && backdrop) {
        mobileBtn.addEventListener('click', function () {
            aside.classList.toggle('is-open');
            backdrop.classList.toggle('is-open');
        });
        backdrop.addEventListener('click', closeDrawer);
    }

    mapLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const num = link.getAttribute('data-map-jump');
            if (document.getElementById('exam-q-' + num)) {
                e.preventDefault();
                showQuestion(num);
                closeDrawer();
            }
        });
    });

    if (mapLinks.length > 0) {
        showQuestion(mapLinks[0].getAttribute('data-map-jump'));
    }
});
</script>
@endsection
