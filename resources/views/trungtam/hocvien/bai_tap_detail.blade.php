@php
    $isPreviewHomework = $isPreviewHomework ?? false;
    $isInlinePreviewHomework = $isInlinePreviewHomework ?? false;
    $isSubmittedFromIframe = $isSubmittedFromIframe ?? false;
    $homeworkClassId = $homeworkClassId ?? request()->integer('class_id');
    $hvBase = $hvBase ?? (config('app.is_center') ? '/hoc-vien' : '/sv/center');
    $layout = $isInlinePreviewHomework ? 'trungtam.preview_empty' : ($isPreviewHomework ? 'trungtam.center_admin_master' : 'trungtam.center_sv_master');
@endphp
@extends($layout)
@section("page_title", $hw->tieu_de ?? $hw->ten)
@section("content")
@php
    $resultSubmission = $resultSubmission ?? null;
    $attemptState = $attemptState ?? [];
    $canViewResult = $canViewResult ?? false;
    $isSubmissionReadOnly = $isSubmissionReadOnly ?? false;
    $isSubmissionLocked = $isSubmissionLocked ?? ($canViewResult && ((isset($submission) && $submission) && (($submission->final_score ?? $submission->diem ?? null) !== null || !empty($submission->ngay_cham))));
    $bestScore = $attemptState['best_score'] ?? null;
    $passScore = $attemptState['pass_score'] ?? 0;
    $attemptCount = $attemptState['attempt_count'] ?? 0;
    $maxAttempts = $attemptState['max_attempts'] ?? max(1, (int) ($hw->max_attempts ?? 1));
    $remainingAttempts = $attemptState['remaining_attempts'] ?? max(0, $maxAttempts - $attemptCount);
    $canRetake = $attemptState['can_retake'] ?? false;
    $isPassed = $attemptState['is_passed'] ?? false;
    $waitingForResult = $attemptState['waiting_for_result'] ?? false;
    $hasSubmission = isset($submission) && $submission;
    $isRetake = $isRetake ?? false;

    $activeSubmission = $submission ?: $resultSubmission;
    $myAnswers = json_decode((isset($activeSubmission) && $activeSubmission) ? ($activeSubmission->quiz_answers ?? '{}') : '{}', true) ?: [];

    $checkQuestionResult = function($item, array $answers) {
        $myAns = $answers[$item->id] ?? null;
        $opts = json_decode($item->options_json ?? '{}', true) ?: [];
        $choiceOpts = ($item->loai === 'AUDIO_CHON_TRANH' && isset($opts['options']) && is_array($opts['options'])) ? $opts['options'] : $opts;
        $pairs = json_decode($item->pairs_json ?? '[]', true) ?: [];

        $manualTypes = ['TU_LUAN','ESSAY','TRA_LOI_NGAN','SHORT_ANSWER','TEXT','TL_DAI','TL_NGAN','GHI_AM','RECORDING','TAI_FILE','UPLOAD'];
        $isManual = in_array($item->loai, $manualTypes, true);
        $isAnswered = filled($myAns);
        $isCorrect = null;
        $correctLabel = null;

        if (in_array($item->loai, ['CHON_MOT','1_LUA_CHON','AUDIO_CHON_TRANH'], true)) {
            $correctOpt = collect($choiceOpts)->firstWhere('is_correct', true);
            $correctLabel = $correctOpt ? $correctOpt['label'] : ($item->dap_an_dung ?? null);
            $isCorrect = $correctLabel !== null && (string)$myAns === (string)$correctLabel;
        } elseif (in_array($item->loai, ['CHON_NHIEU','NHIEU_LUA_CHON'], true)) {
            $correctLabels = collect($choiceOpts)->where('is_correct', true)->pluck('label')->toArray();
            $correctLabel = implode(', ', $correctLabels);
            $givenArr = is_array($myAns) ? $myAns : (filled($myAns) ? [$myAns] : []);
            sort($correctLabels);
            sort($givenArr);
            $isCorrect = !empty($correctLabels) && $correctLabels === $givenArr;
        } elseif (in_array($item->loai, ['MATCHING','NOI'], true)) {
            $allCorrect = !empty($pairs);
            foreach ($pairs as $pi => $pair) {
                $given = is_array($myAns) ? ($myAns[$pi] ?? '') : '';
                if ((string)$given !== (string)$pair['right']) {
                    $allCorrect = false;
                    break;
                }
            }
            $isCorrect = $allCorrect;
            $correctLabel = implode(', ', array_column($pairs, 'right'));
        } elseif (in_array($item->loai, ['DIEN_KHYET','CHON_TU_DROP','KEO_THA','KEO_THA_CHU'], true)) {
            $allBlanksCorrect = true;
            $hasBlanks = false;
            if (preg_match_all('/\[([^\]]+)\]/', (string)$item->noi_dung, $bm)) {
                $hasBlanks = true;
                foreach ($bm[1] as $bi => $inner) {
                    $bid = 'b_' . $bi;
                    $parts = str_contains($inner, '|') ? array_map('trim', explode('|', $inner)) : [$inner];
                    $correctVal = null;
                    foreach ($parts as $p) {
                        if (str_starts_with($p, '*')) {
                            $correctVal = trim(substr($p, 1));
                            break;
                        }
                    }
                    if ($correctVal === null) {
                        $correctVal = trim($parts[0]);
                    }
                    $given = is_array($myAns) ? ($myAns[$bid] ?? '') : '';
                    if (mb_strtolower(trim((string)$given)) !== mb_strtolower(trim((string)$correctVal))) {
                        $allBlanksCorrect = false;
                    }
                }
            }
            $isCorrect = $hasBlanks ? $allBlanksCorrect : null;
            $correctLabel = $item->dap_an_dung ?? null;
        } elseif ($item->loai === 'VUNG_NONG') {
            $isAnswered = is_array($myAns) && isset($myAns['x'], $myAns['y']) && $myAns['x'] !== '' && $myAns['y'] !== '';
        }

        return [
            'is_manual' => $isManual,
            'is_answered' => $isAnswered,
            'is_correct' => $isCorrect,
            'correct_label' => $correctLabel,
            'my_ans' => $myAns,
        ];
    };

    $flatNavQuestions = [];
    $navIndexMap = [];
    $totalNavIndex = 1;
    $totalCorrectCount = 0;
    $totalAnsweredCount = 0;

    if (!empty($questions) && count($questions) > 0) {
        foreach ($questions as $qItem) {
            $qItemChildren = collect($qItem->children ?? []);
            if ($qItemChildren->isNotEmpty()) {
                foreach ($qItemChildren as $childItem) {
                    $eval = $checkQuestionResult($childItem, $myAnswers);
                    $navIdx = $totalNavIndex++;
                    $navIndexMap[$childItem->id] = $navIdx;
                    if ($eval['is_correct'] === true) {
                        $totalCorrectCount++;
                    }
                    if ($eval['is_answered']) {
                        $totalAnsweredCount++;
                    }
                    $flatNavQuestions[] = [
                        'index' => $navIdx,
                        'dom_id' => 'q-' . $qItem->id . '-child-' . $childItem->id,
                        'q_id' => $childItem->id,
                        'parent_id' => $qItem->id,
                        'item' => $childItem,
                        'is_child' => true,
                        'eval' => $eval,
                    ];
                }
            } else {
                $eval = $checkQuestionResult($qItem, $myAnswers);
                $navIdx = $totalNavIndex++;
                $navIndexMap[$qItem->id] = $navIdx;
                if ($eval['is_correct'] === true) {
                    $totalCorrectCount++;
                }
                if ($eval['is_answered']) {
                    $totalAnsweredCount++;
                }
                $flatNavQuestions[] = [
                    'index' => $navIdx,
                    'dom_id' => 'q-' . $qItem->id,
                    'q_id' => $qItem->id,
                    'parent_id' => null,
                    'item' => $qItem,
                    'is_child' => false,
                    'eval' => $eval,
                ];
            }
        }
    }
@endphp
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root{--primary:#0891b2;--hwd-primary-soft:#ecfeff;--secondary:#6366f1;--text-main:#1e293b;--text-muted:#64748b;--border:#e2e8f0;--bg-soft:#f8fafc}
    body{font-family:'Inter',sans-serif;background-color:#f1f5f9;color:var(--text-main)}
    .ctr-main{min-width:0;max-width:100%;overflow-x:clip}
    .ctr-topbar{gap:10px}
    .ctr-topbar h4{min-width:0;flex:1 1 auto;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .ctr-topbar > div{flex-shrink:0}
    .hwd-container,.hwd-container *,.hwd-container *::before,.hwd-container *::after{box-sizing:border-box}
    .hwd-container{width:100%;max-width:1000px;min-width:0;margin:0 auto;padding-bottom:60px;overflow-x:clip}
    .hwd-container .center-page-header{background:linear-gradient(105deg,#111827,#202a50 58%,#3730a3) !important;box-shadow:0 12px 28px rgba(30,41,89,.2) !important}
    .hwd-container .center-page-header-copy > div:not(.center-page-header-icon){min-width:0 !important;flex:1 1 auto !important}
    .hwd-container audio{width:100% !important;max-width:100% !important;min-width:0 !important;display:block}
    .hwd-container img,.hwd-container video,.hwd-container iframe{max-width:100% !important;height:auto}
    .q-text table,.child-q-item table,.opt-text table,.complex-content table{display:block;width:100% !important;max-width:100% !important;overflow-x:auto}
    .hwd-due-relative{font-weight:800}
    .hwd-card{background:#fff;border-radius:18px;border:1px solid var(--border);padding:28px;margin-bottom:20px;box-shadow:0 4px 6px -1px rgba(0,0,0,.05);width:100%;max-width:100%;min-width:0;overflow:hidden}
    .hwd-card-title{font-size:18px;font-weight:700;color:var(--text-main);margin:0 0 20px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;min-width:0}
    .hwd-card-title i{color:var(--primary)}
    .hwd-question-count{align-items:center;background:#ecfeff;border:1px solid #a5f3fc;border-radius:999px;color:#0e7490;display:inline-flex;font-size:12px;font-weight:800;gap:6px;margin-left:auto;padding:6px 11px;white-space:nowrap}
    .hwd-stats-card{padding:22px 24px}
    .hwd-stats-grid{display:grid;gap:14px;grid-template-columns:repeat(4,minmax(0,1fr))}
    .hwd-stat{border:1px solid #e2e8f0;border-radius:16px;min-width:0;padding:17px 18px}
    .hwd-stat--attempt{background:#f8fafc}
    .hwd-stat--pass{background:#eff6ff;border-color:#bfdbfe}
    .hwd-stat--best{background:#f5f3ff;border-color:#d8b4fe}
    .hwd-stat--status{background:#f8fafc}
    .hwd-stat--status.is-retry{background:#fff7ed;border-color:#fdba74}
    .hwd-stat--status.is-passed{background:#f0fdf4;border-color:#86efac}
    .hwd-stat-label{color:#64748b;font-size:11px;font-weight:800;letter-spacing:.045em;margin-bottom:7px;text-transform:uppercase}
    .hwd-stat--pass .hwd-stat-label{color:#1d4ed8}
    .hwd-stat--best .hwd-stat-label{color:#7c3aed}
    .hwd-stat--status.is-retry .hwd-stat-label{color:#c2410c}
    .hwd-stat--status.is-passed .hwd-stat-label{color:#15803d}
    .hwd-stat-value{color:#0f172a;font-size:24px;font-weight:800;line-height:1.25;overflow-wrap:anywhere}
    .hwd-stat--pass .hwd-stat-value{color:#1d4ed8}
    .hwd-stat--best .hwd-stat-value{color:#6d28d9}
    .hwd-stat--status .hwd-stat-value{color:#334155;font-size:14px;line-height:1.5}
    .hwd-stat--status.is-retry .hwd-stat-value{color:#9a3412}
    .hwd-stat--status.is-passed .hwd-stat-value{color:#166534}
    .hwd-content-copy{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;color:#334155;font-size:15px;line-height:1.8;margin-bottom:20px;padding:16px 18px;overflow-wrap:anywhere;word-break:break-word}
    .hwd-materials{display:grid;grid-template-columns:minmax(0,1fr);gap:12px}
    .hwd-material{align-items:center;background:#f8fafc;border:1.5px solid var(--border);border-radius:14px;display:flex;gap:15px;padding:15px 17px;transition:border-color .2s,box-shadow .2s,transform .2s;min-width:0;max-width:100%}
    .hwd-material:hover{border-color:#bae6fd;box-shadow:0 8px 20px rgba(15,23,42,.06);transform:translateY(-1px)}
    .hwd-material-icon{align-items:center;background:#fff;border:1px solid #e2e8f0;border-radius:11px;box-shadow:0 3px 8px rgba(15,23,42,.05);color:var(--primary);display:flex;flex:0 0 42px;font-size:19px;height:42px;justify-content:center;width:42px}
    .hwd-material-icon.is-attachment{color:var(--secondary)}
    .hwd-material-meta{flex:1;min-width:0}
    .hwd-material-name{color:var(--text-main);font-size:14px;font-weight:750;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%}
    .hwd-material-subtitle{color:var(--text-muted);font-size:11px;margin-top:4px;overflow-wrap:anywhere}
    .hwd-material-action{align-items:center;background:#ecfeff;border:1px solid #a5f3fc;border-radius:10px;color:#0e7490;display:inline-flex;font-size:13px;font-weight:800;gap:7px;padding:9px 14px;text-decoration:none;white-space:nowrap;flex-shrink:0}
    .hwd-material-action:hover{background:#cffafe;color:#155e75;text-decoration:none}
    .q-item{padding-bottom:30px;margin-bottom:30px;border-bottom:1px solid var(--border);min-width:0;max-width:100%}
    .q-item:last-child{border-bottom:none;padding-bottom:0;margin-bottom:0}
    .q-head{display:flex;gap:12px;margin-bottom:16px;align-items:flex-start;min-width:0}
    .q-num{background:var(--hwd-primary-soft);color:var(--primary);font-weight:800;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px}
    .q-text{font-size:16px;font-weight:600;color:var(--text-main);line-height:1.6;flex:1;min-width:0;overflow-wrap:anywhere;word-break:break-word}
    .q-text img,.child-q-item img{max-width:100%;height:auto;border-radius:8px}
    .opt-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:12px}
    .opt-label{display:flex;align-items:center;gap:12px;padding:14px 18px;border:1.5px solid var(--border);border-radius:12px;cursor:pointer;transition:all .2s;background:var(--bg-soft);margin:0;min-width:0;max-width:100%}
    .opt-label:hover{border-color:var(--primary);background:var(--hwd-primary-soft)}
    .opt-label input:checked+.opt-box{border-color:var(--primary);background:var(--primary)}
    .opt-label input{position:absolute;opacity:0;cursor:pointer;height:0;width:0}
    .opt-box{width:20px;height:20px;border:2px solid var(--border);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .2s;background:#fff}
    .opt-box::after{content:"\f00c";font-family:FontAwesome;color:#fff;font-size:10px;display:none}
    .opt-label input:checked+.opt-box::after{display:block}
    .opt-label.is-selected{border-color:var(--primary);background:var(--hwd-primary-soft);box-shadow:0 4px 12px rgba(8,145,178,.1)}
    .opt-letter{font-weight:800;color:var(--primary);font-size:14px;width:24px;flex-shrink:0}
    .opt-text{font-size:14.5px;color:#334155;font-weight:500;flex:1;min-width:0;overflow-wrap:anywhere;word-break:break-word}
    .opt-text img{max-width:100% !important;height:auto !important}
    .opt-text > *:first-child{margin-top:0}
    .opt-text > *:last-child{margin-bottom:0}
    .audio-q-container{background:#f0f9ff;border-radius:16px;padding:20px;border:1px solid #bae6fd;margin-bottom:20px;min-width:0;max-width:100%}
    .audio-player{width:100%;height:40px;border-radius:8px;margin-bottom:15px}
    .audio-children{margin-top:15px;padding-left:15px;border-left:3px solid #7dd3fc;min-width:0;max-width:100%}
    .matching-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:12px}
    .matching-row{display:flex;gap:15px;align-items:center;background:#fff;padding:10px 15px;border:1.5px solid var(--border);border-radius:12px;min-width:0;max-width:100%}
    .matching-left{font-weight:600;color:var(--text-main);flex:1;min-width:0;overflow-wrap:anywhere;word-break:break-word}
    .matching-select{border-radius:8px;border:1.5px solid var(--border);padding:8px;font-size:13px;color:var(--primary);font-weight:700;width:220px;max-width:100%;min-width:0}
    .blank-input{border:none;border-bottom:2px solid #cbd5e1;outline:none;padding:0 8px;width:120px;max-width:100%;text-align:center;color:#8b5cf6;font-weight:600;background:#f8fafc;border-radius:4px;transition:all .2s}
    .blank-input:focus{border-bottom-color:#8b5cf6;background:#f5f3ff}
    .blank-select{border:1px solid #cbd5e1;border-radius:6px;padding:4px 8px;outline:none;margin:0 4px;background:#fff;cursor:pointer;color:#8b5cf6;font-weight:600;transition:all .2s;max-width:100%}
    .blank-select:focus{border-color:#8b5cf6;box-shadow:0 0 0 2px rgba(139,92,246,.1)}
    .blank-drop-zone{display:inline-flex;min-width:110px;min-height:32px;border:2px dashed #cbd5e1;border-radius:8px;margin:0 4px;vertical-align:middle;align-items:center;justify-content:center;background:#f8fafc;padding:0 10px;transition:all .2s;max-width:100%}
    .blank-drop-zone.dragover{border-color:#8b5cf6;background:#f5f3ff}
    .complex-content{line-height:2.2;font-size:16px;color:#1e293b;background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:18px;overflow-wrap:anywhere;word-break:break-word;min-width:0;max-width:100%}
    .complex-pool{display:flex;flex-wrap:wrap;gap:12px;padding:16px;background:#f8fafc;border-radius:14px;margin-top:14px;border:1.5px dashed #cbd5e1;min-width:0;max-width:100%}
    .match-item{padding:10px 18px;background:#fff;border:1px solid #e2e8f0;border-radius:999px;cursor:grab;font-size:14px;font-weight:500;color:#334155;box-shadow:0 2px 4px rgba(0,0,0,.05);user-select:none;transition:transform .2s,box-shadow .2s;max-width:100%;overflow-wrap:anywhere}
    .match-item.sortable-ghost{opacity:.4;background:#8b5cf6;color:#fff}
    .hotspot-container{box-shadow:0 8px 24px rgba(0,0,0,.08);border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;background:#fff;display:inline-block;cursor:crosshair;position:relative;max-width:100%}
    .hotspot-image{max-width:100%;display:block}
    .hotspot-marker{position:absolute;width:20px;height:20px;border:3px solid #ef4444;border-radius:50%;background:rgba(239,68,68,.25);display:none;transform:translate(-50%,-50%);pointer-events:none}
    .complex-note{margin-top:10px;font-size:12px;color:var(--text-muted);background:#f8fafc;border:1px solid var(--border);padding:10px 12px;border-radius:10px;overflow-wrap:anywhere}
    .hwd-upload{border:2px dashed #cbd5e1;border-radius:16px;padding:40px;text-align:center;cursor:pointer;transition:all .2s;background:var(--bg-soft);max-width:100%}
    .hwd-upload:hover{border-color:var(--primary);background:var(--hwd-primary-soft)}
    .hwd-file-preview{display:flex;align-items:center;gap:12px;padding:16px 20px;background:#ecfdf5;border:1px solid #6ee7b7;border-radius:14px;margin-top:15px;min-width:0;max-width:100%}
    .hwd-result-card{background:#f0fdfa;border:2px solid #5eead4;border-radius:18px;padding:24px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;gap:20px;min-width:0;max-width:100%}
    .hwd-score{font-size:42px;font-weight:900;color:#0d9488;line-height:1}
    .hwd-submitted-files{display:grid;grid-template-columns:minmax(0,1fr);gap:14px}
    .hwd-submitted-file{display:flex;align-items:center;gap:14px;padding:16px 18px;border:1px solid #dbeafe;border-radius:16px;background:linear-gradient(135deg,#f8fbff,#eef6ff);min-width:0;max-width:100%}
    .hwd-submitted-file-icon{width:46px;height:46px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#fff;color:#2563eb;font-size:20px;box-shadow:0 8px 18px rgba(37,99,235,.08);flex-shrink:0}
    .hwd-submitted-file-meta{flex:1;min-width:0}
    .hwd-submitted-file-name{font-size:14px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
    .hwd-submitted-file-sub{font-size:12px;color:#475569;margin-top:4px;overflow-wrap:anywhere;word-break:break-word}
    .hwd-submitted-file-type{display:inline-flex;align-items:center;gap:6px;background:#dbeafe;color:#1d4ed8;border-radius:999px;padding:4px 10px;font-size:11px;font-weight:700;text-transform:uppercase;margin-top:8px}
    .hwd-submitted-file-action{display:inline-flex;align-items:center;gap:8px;text-decoration:none;border:none;border-radius:12px;padding:10px 16px;background:#0f766e;color:#fff;font-size:13px;font-weight:700;white-space:nowrap;flex-shrink:0}
    .hwd-submitted-empty{padding:16px 18px;border:1px dashed #cbd5e1;border-radius:14px;background:#f8fafc;color:#64748b;font-size:13px}
    .hwd-submission-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:16px}
    .hwd-submission-action{border:none;border-radius:12px;padding:10px 16px;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:8px;text-decoration:none;cursor:pointer}
    .hwd-submission-action.view{background:#e0f2fe;color:#0369a1}
    .hwd-submission-action.retry{background:#0f766e;color:#fff}
    .hwd-submit-editor.is-hidden{display:none}
    .essay-area textarea{border-radius:14px;padding:16px;border:1.5px solid var(--border);font-size:14.5px;line-height:1.6}
    .essay-area textarea:focus{border-color:var(--primary);outline:none;box-shadow:0 0 0 4px var(--hwd-primary-soft)}
    .recorder-wrapper{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:16px;padding:18px;min-width:0;max-width:100%}
    .recorder-wrapper > div:first-child{flex-wrap:wrap}
    .btn-rec{background:#ef4444;color:#fff;border:none;padding:10px 18px;border-radius:10px;font-weight:700;display:flex;align-items:center;gap:8px;cursor:pointer;transition:all .2s}
    .btn-rec:hover{background:#dc2626;transform:translateY(-1px)}
    .btn-rec:disabled{background:#94a3b8;cursor:not-allowed}
    .listen-first-hint{margin-top:10px;font-size:12.5px;font-weight:600;color:#b45309;display:flex;align-items:center;gap:6px}
    .listen-first-hint.is-ready{color:#047857}
    .btn-stop{background:#1e293b;color:#fff;border:none;padding:10px 18px;border-radius:10px;font-weight:700;display:flex;align-items:center;gap:8px;cursor:pointer;transition:all .2s}
    .btn-stop:hover{background:#0f172a}
    .btn-stop:disabled{opacity:.5;cursor:not-allowed}
    .file-q-area{border:1.5px solid var(--border);padding:12px;border-radius:12px;background:#fff;min-width:0;max-width:100%}
    .file-q-area input[type="file"]{width:100%;max-width:100%;min-width:0;overflow:hidden;text-overflow:ellipsis}
    .q-item.q-correct{border-left:4px solid #22c55e;padding-left:12px}
    .q-item.q-wrong{border-left:4px solid #ef4444;padding-left:12px}
    .q-num-correct{background:#dcfce7 !important;color:#16a34a !important}
    .q-num-wrong{background:#fee2e2 !important;color:#dc2626 !important}
    .q-verdict{padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;flex-shrink:0}
    .verdict-correct{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0}
    .verdict-wrong{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
    .opt-result-correct{background:#f0fdf4 !important;border-color:#86efac !important}
    .opt-result-wrong{background:#fff1f2 !important;border-color:#fca5a5 !important}
    .opt-box-correct{background:#16a34a !important;border-color:#16a34a !important}
    .opt-box-wrong{background:#dc2626 !important;border-color:#dc2626 !important}
    .match-correct{background:#f0fdf4;border-color:#86efac}
    .match-wrong{background:#fff1f2;border-color:#fca5a5}
    .match-result-answer{display:flex;align-items:center;gap:8px;flex:1;min-width:0;justify-content:flex-end;flex-wrap:wrap}
    .ans-correct-tag{background:#dcfce7;color:#15803d;border:1px solid #86efac;padding:4px 10px;border-radius:8px;font-weight:700;font-size:13px;max-width:100%;overflow-wrap:anywhere;word-break:break-word}
    .ans-wrong-tag{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:4px 10px;border-radius:8px;font-weight:700;font-size:13px;max-width:100%;overflow-wrap:anywhere;word-break:break-word}
    .ans-correct-reveal{color:#15803d;font-weight:700;font-size:13px;overflow-wrap:anywhere;word-break:break-word}
    .blank-result-wrap{display:inline-flex;align-items:center;gap:6px;margin:0 4px;flex-wrap:wrap;max-width:100%}
    .blank-result-val{padding:3px 10px;border-radius:6px;font-weight:700;font-size:14px;max-width:100%;overflow-wrap:anywhere;word-break:break-word}
    .blank-correct{background:#dcfce7;color:#15803d;border:1px solid #86efac}
    .blank-wrong{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
    .blank-correct-hint{font-size:12px;color:#15803d;font-weight:700;overflow-wrap:anywhere;word-break:break-word}
    .essay-result-box{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:14px;padding:16px;min-width:0;max-width:100%;overflow-wrap:anywhere;word-break:break-word}
    @if($isInlinePreviewHomework)
    body{background:#f1f5f9}
    .hwd-container{max-width:none;margin:0;padding:20px}
    @endif

    /* Essay Question Styles */
    .et-editor-shell {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        transition: all 0.3s ease;
        margin-top: 8px;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .et-editor-shell:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
    }
    .et-editor-toolbar {
        background: #f8fafc;
        border-bottom: 1.5px solid #e2e8f0;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 10px;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .et-editor-label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .et-editor-tip {
        font-size: 12px;
        color: #64748b;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    .et-editor-input {
        width: 100%;
        border: none;
        padding: 20px;
        font-size: 15px;
        line-height: 1.6;
        color: #1e293b;
        resize: vertical;
        outline: none;
        min-height: 150px;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Question Map & Layout */
    .hwd-container-wide {
        max-width: 1280px;
        margin: 0 auto;
        padding-left: 20px;
        padding-right: 20px;
        padding-bottom: 60px;
    }
    .hwd-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 24px;
        align-items: start;
    }
    .hwd-main-column {
        min-width: 0;
    }
    .hwd-sidebar {
        position: sticky;
        top: 24px;
        z-index: 40;
    }
    .hwd-nav-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid var(--border);
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,.05);
    }
    .hwd-nav-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--border);
    }
    .hwd-nav-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .hwd-nav-title i {
        color: var(--primary);
    }
    .hwd-nav-badge {
        background: var(--hwd-primary-soft);
        color: var(--primary);
        font-size: 11.5px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 999px;
        border: 1px solid #a5f3fc;
    }
    .hwd-nav-close-btn {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
        padding: 0 4px;
    }
    .hwd-nav-stats {
        background: var(--bg-soft);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 16px;
        border: 1px solid var(--border);
    }
    .hwd-nav-stat-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
    }
    .hwd-nav-stat-row:last-child {
        margin-bottom: 0;
    }
    .hwd-nav-stat-lbl {
        color: var(--text-muted);
        font-weight: 600;
    }
    .hwd-nav-stat-val {
        font-weight: 800;
    }
    .hwd-nav-progress-bar-bg {
        height: 6px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 8px;
    }
    .hwd-nav-progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), #06b6d4);
        border-radius: 999px;
        transition: width 0.3s ease;
    }
    .hwd-nav-grid-wrapper {
        max-height: 380px;
        overflow-y: auto;
        padding-right: 4px;
        margin-bottom: 16px;
    }
    .hwd-nav-grid-wrapper::-webkit-scrollbar {
        width: 5px;
    }
    .hwd-nav-grid-wrapper::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .hwd-nav-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
    }
    .hwd-nav-btn {
        height: 38px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.18s ease;
        padding: 0;
    }
    .hwd-nav-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(8,145,178,.15);
    }
    .hwd-nav-btn.is-answered {
        background: var(--primary);
        border-color: #0e7490;
        color: #fff;
        box-shadow: 0 2px 6px rgba(8,145,178,.25);
    }
    .hwd-nav-btn.is-correct {
        background: #dcfce7;
        border-color: #86efac;
        color: #15803d;
    }
    .hwd-nav-btn.is-correct:hover {
        background: #bbf7d0;
    }
    .hwd-nav-btn.is-wrong {
        background: #fee2e2;
        border-color: #fca5a5;
        color: #dc2626;
    }
    .hwd-nav-btn.is-wrong:hover {
        background: #fecaca;
    }
    .hwd-nav-btn.is-manual {
        background: #fef3c7;
        border-color: #fcd34d;
        color: #b45309;
    }
    .hwd-nav-btn.is-manual:hover {
        background: #fde68a;
    }
    .hwd-nav-btn.is-empty {
        border-style: dashed;
        border-color: #cbd5e1;
        color: #94a3b8;
        background: #f8fafc;
    }
    .hwd-nav-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 14px;
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 600;
        padding-top: 12px;
        border-top: 1px solid var(--border);
        margin-bottom: 16px;
    }
    .hwd-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .hwd-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #cbd5e1;
        display: inline-block;
    }
    .hwd-legend-dot.is-answered {
        background: var(--primary);
    }
    .hwd-legend-dot.is-correct {
        background: #16a34a;
    }
    .hwd-legend-dot.is-wrong {
        background: #dc2626;
    }
    .hwd-legend-dot.is-manual {
        background: #d97706;
    }
    .hwd-legend-dot.is-empty {
        border: 1px dashed #94a3b8;
        background: #f8fafc;
    }
    .hwd-nav-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .hwd-sidebar-submit-btn {
        width: 100%;
        background: linear-gradient(135deg, var(--primary), #0e7490);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 16px;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(8,145,178,.25);
        transition: all 0.2s ease;
    }
    .hwd-sidebar-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(8,145,178,.35);
    }
    .hwd-sidebar-retake-btn {
        width: 100%;
        background: #f0fdf4;
        color: #15803d;
        border: 1.5px solid #86efac;
        border-radius: 12px;
        padding: 11px 16px;
        font-weight: 700;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .hwd-sidebar-retake-btn:hover {
        background: #dcfce7;
        color: #166534;
        text-decoration: none;
        transform: translateY(-1px);
    }
    .hwd-floating-map-btn {
        display: none;
        position: fixed;
        bottom: 24px;
        right: 20px;
        background: linear-gradient(135deg, var(--primary), #0e7490);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 700;
        align-items: center;
        gap: 10px;
        box-shadow: 0 8px 24px rgba(8,145,178,.4);
        z-index: 9998;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .hwd-floating-map-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(8,145,178,.5);
    }
    .hwd-floating-badge {
        background: rgba(255,255,255,.25);
        border-radius: 999px;
        padding: 2px 8px;
        font-size: 12px;
    }
    .hwd-nav-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,.45);
        backdrop-filter: blur(2px);
        z-index: 9998;
    }
    .hwd-nav-backdrop.is-open {
        display: block;
    }
    @keyframes qPulseHighlight {
        0% {
            outline: 3px solid #0891b2;
            box-shadow: 0 0 0 4px rgba(8,145,178,.25);
        }
        50% {
            outline: 3px solid #0891b2;
            box-shadow: 0 0 0 10px rgba(8,145,178,.15);
        }
        100% {
            outline: 3px solid transparent;
            box-shadow: 0 0 0 0 rgba(8,145,178,0);
        }
    }
    .q-jump-highlight {
        animation: qPulseHighlight 1.5s ease-out;
        border-radius: 16px;
    }
    .q-explanation-box {
        margin-top: 16px;
        padding: 14px 18px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        color: #166534;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .q-explanation-head {
        font-weight: 800;
        margin-bottom: 6px;
        color: #15803d;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    .q-explanation-head i {
        color: #eab308;
        font-size: 15px;
    }
    .q-explanation-text {
        color: #14532d;
        font-weight: 500;
    }
    .q-answer-sample-box {
        margin-top: 14px;
        padding: 14px 18px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        color: #1e40af;
        font-size: 13.5px;
        line-height: 1.6;
    }
    .q-answer-sample-head {
        font-weight: 800;
        margin-bottom: 6px;
        color: #1d4ed8;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }
    .q-answer-sample-text {
        color: #1e3a8a;
        font-weight: 500;
        white-space: pre-wrap;
    }
    .child-q-item {
        padding: 16px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        margin-bottom: 16px;
        transition: all 0.2s;
    }
    .child-q-item.child-correct {
        border-left: 4px solid #22c55e;
    }
    .child-q-item.child-wrong {
        border-left: 4px solid #ef4444;
    }
    .child-q-num {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #ecfeff;
        color: #0891b2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }
    @media (max-width: 1200px) {
        .hwd-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 1150px) {
        .hwd-container-wide {
            padding-left: 0;
            padding-right: 0;
            padding-bottom: 84px;
        }
        .hwd-layout-grid {
            grid-template-columns: minmax(0, 1fr);
        }
        .hwd-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(320px, 88vw);
            max-width: 100vw;
            background: #fff;
            z-index: 9999;
            box-shadow: none;
            padding: 16px;
            overflow-y: auto;
            transform: translateX(105%);
            visibility: hidden;
            pointer-events: none;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s;
        }
        .hwd-sidebar .hwd-nav-card {
            border: none;
            box-shadow: none;
            padding: 4px 0;
        }
        .hwd-sidebar.is-open {
            transform: translateX(0);
            visibility: visible;
            pointer-events: auto;
            box-shadow: -8px 0 24px rgba(0,0,0,.15);
        }
        .hwd-nav-close-btn {
            display: block;
        }
        .hwd-floating-map-btn {
            display: flex;
        }
    }
    @media (max-width: 768px) {
        .ctr-topbar {
            padding: 0 14px;
        }
        .ctr-topbar > div > span {
            display: none;
        }
        .ctr-content {
            padding: 14px 12px;
        }
    }
    @media (max-width: 640px) {
        .hwd-container {
            padding-bottom: 84px;
        }
        .hwd-card {
            padding: 16px 14px;
            border-radius: 14px;
            margin-bottom: 16px;
        }
        .hwd-card-title {
            font-size: 16px;
            margin-bottom: 16px;
        }
        .hwd-question-count {
            margin-left: 0;
        }
        .hwd-stats-card {
            padding: 16px 14px;
            margin-bottom: 16px;
        }
        .hwd-stats-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .hwd-stat {
            padding: 12px;
        }
        .hwd-stat-value {
            font-size: 20px;
        }
        .hwd-result-card {
            padding: 16px 14px;
            flex-direction: column;
            align-items: flex-start;
        }
        .hwd-score {
            font-size: 32px;
        }
        .hwd-material,
        .hwd-submitted-file {
            flex-direction: column;
            align-items: stretch;
            padding: 12px;
        }
        .hwd-material-meta,
        .hwd-submitted-file-meta {
            width: 100%;
        }
        .hwd-material-name,
        .hwd-submitted-file-name {
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .hwd-material-action,
        .hwd-submitted-file-action {
            width: 100%;
            justify-content: center;
        }
        .q-item {
            padding: 14px 12px;
            margin-bottom: 14px;
        }
        .q-head {
            gap: 10px;
            flex-wrap: wrap;
        }
        .q-text {
            font-size: 14px;
            min-width: 0;
            flex: 1 1 calc(100% - 46px);
        }
        .opt-label {
            padding: 10px 12px;
            gap: 8px;
        }
        .opt-letter {
            min-width: auto;
        }
        .opt-text {
            flex: 1 1 calc(100% - 60px);
            font-size: 13px;
        }
        .audio-q-container {
            padding: 12px;
        }
        .audio-children {
            padding-left: 10px;
        }
        .matching-row {
            flex-direction: column;
            align-items: stretch;
            padding: 12px;
        }
        .matching-select,
        .match-result-answer {
            width: 100%;
        }
        .complex-content {
            padding: 14px 12px;
            font-size: 14px;
            line-height: 2;
        }
        .complex-pool {
            padding: 12px;
            gap: 8px;
        }
        .match-item {
            padding: 8px 12px;
            font-size: 13px;
        }
        .recorder-wrapper {
            padding: 14px 12px;
        }
        .recorder-wrapper > div:first-child {
            flex-wrap: wrap;
        }
        .btn-rec, .btn-stop {
            flex: 1 1 auto;
            justify-content: center;
            padding: 10px 14px;
        }
        .hwd-upload {
            padding: 24px 14px;
        }
        .hwd-file-preview {
            flex-wrap: wrap;
        }
        .child-q-item {
            padding: 12px;
        }
        .et-editor-toolbar {
            padding: 10px 14px;
        }
        .et-editor-input {
            padding: 14px;
            font-size: 14px;
        }
        .hwd-floating-map-btn {
            bottom: 16px;
            right: 16px;
            padding: 10px 16px;
            font-size: 13px;
        }
        #existingFilePreview {
            flex-wrap: wrap;
        }
        #submitBtn {
            width: 100%;
            justify-content: center;
            padding: 14px 20px !important;
        }
    }
    .hwd-embedded{max-width:1100px !important;margin:0 auto !important;padding:12px !important;box-sizing:border-box}
    .hwd-embedded .center-page-header{background:#fff !important;color:#172033 !important;padding:16px !important;box-shadow:none !important;border:1px solid #e2e8f0;margin-bottom:12px !important}
    .hwd-embedded .center-page-header::after,.hwd-embedded .center-page-header-actions{display:none !important}
    .hwd-embedded .center-page-header-icon{color:#1E3A8A !important;background:#fff1f2 !important;box-shadow:none !important}
    .hwd-embedded .center-page-header-title{color:#172033 !important;font-size:20px !important}
    .hwd-embedded .center-page-header-chip{background:#f1f5f9 !important;color:#475569 !important;border-color:#e2e8f0 !important}
    @media(max-width:600px){.hwd-embedded .hwd-stats-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.hwd-embedded .hwd-stat{padding:12px;border-radius:12px}.hwd-embedded .hwd-stat-value{font-size:20px}.hwd-embedded .hwd-stat--status .hwd-stat-value{font-size:13px}.hwd-embedded .hwd-card{padding:12px !important;border-radius:14px}.hwd-embedded .hwd-card-title{font-size:17px}.hwd-embedded .center-page-header-title{font-size:18px !important}}
</style>

<div class="hwd-container {{ $isInlinePreviewHomework ? 'hwd-embedded' : '' }} {{ !empty($questions) && count($questions) > 0 ? 'hwd-container-wide' : '' }}" data-homework-id="{{ $hw->id }}" data-class-id="{{ $homeworkClassId }}">
    <x-center.page-header
        :title="$hw->tieu_de ?? $hw->ten"
        icon="fa-tasks"
        :action-url="$isInlinePreviewHomework ? null : ($previewBackUrl ?? ($hvBase . '/bai-tap'))"
        :action-label="$isPreviewHomework ? 'Quay lại trang trước' : 'Danh sách bài tập'"
        action-icon="fa-arrow-left"
    >
        <x-slot:meta>
            @if(!empty($hw->ten_lop) || !empty($hw->ten_chuong_trinh))
            <span class="center-page-header-chip"><i class="fa fa-university"></i> {{ $hw->ten_lop ?: ('Chương trình: ' . $hw->ten_chuong_trinh) }}</span>
            @endif
            @if($hw->han_nop)
            @php
                $dueAt = \Carbon\Carbon::parse($hw->han_nop);
                $isPast = $dueAt->isPast();
            @endphp
            <span class="center-page-header-chip{{ $isPast ? ' center-page-header-chip--accent' : '' }}">
                <i class="fa fa-clock-o"></i> Hạn nộp: {{ $dueAt->format('H:i · d/m/Y') }}
                @if(!$isPast && $dueAt->diffInHours(now()) < 48)
                    <span class="hwd-due-relative">({{ $dueAt->copy()->locale('vi')->diffForHumans() }})</span>
                @endif
            </span>
            @endif
        </x-slot:meta>
    </x-center.page-header>

    @if(!empty($questions) && count($questions) > 0)
    <div class="hwd-layout-grid">
        <main class="hwd-main-column">
    @endif

    @if($isRetake)
    <div style="background:#ecfeff;border:1.5px solid #a5f3fc;border-radius:16px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:12px;color:#0e7490">
            <i class="fa fa-pencil-square-o" style="font-size:22px"></i>
            <div>
                <strong style="font-size:15px;display:block">Bạn đang làm lại bài tập (Lượt làm mới)</strong>
                <span style="font-size:13px;opacity:0.9">Các câu trả lời mới sẽ được chấm và cập nhật cho bạn.</span>
            </div>
        </div>
        <a href="{{ request()->fullUrlWithQuery(['retake' => null]) }}" style="background:#fff;border:1px solid #a5f3fc;color:#0e7490;padding:8px 16px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none">
            <i class="fa fa-eye"></i> Xem kết quả lượt trước
        </a>
    </div>
    @endif

    @if(($hw->loai_bai_tap ?? 'file') === 'quiz')
    <div class="hwd-card hwd-stats-card">
        <div class="hwd-stats-grid">
            <div class="hwd-stat hwd-stat--attempt">
                <div class="hwd-stat-label">Số lượt làm</div>
                <div class="hwd-stat-value">{{ $attemptCount }}/{{ $maxAttempts }}</div>
            </div>
            <div class="hwd-stat hwd-stat--pass">
                <div class="hwd-stat-label">Điểm cần đạt</div>
                <div class="hwd-stat-value">{{ rtrim(rtrim(number_format($passScore, 2, '.', ''), '0'), '.') }}/{{ rtrim(rtrim(number_format((float) ($hw->total_score ?? 0), 2, '.', ''), '0'), '.') }}</div>
            </div>
            <div class="hwd-stat hwd-stat--best">
                <div class="hwd-stat-label">Điểm tốt nhất</div>
                <div class="hwd-stat-value">{{ $bestScore !== null ? rtrim(rtrim(number_format((float) $bestScore, 2, '.', ''), '0'), '.') : 'Chưa có' }}</div>
            </div>
            <div class="hwd-stat hwd-stat--status{{ $canRetake ? ' is-retry' : ($isPassed ? ' is-passed' : '') }}">
                <div class="hwd-stat-label">Trạng thái lượt làm lại</div>
                <div class="hwd-stat-value">
                    @if($canRetake)
                        Có thể làm lại · còn {{ $remainingAttempts }} lượt
                    @elseif($waitingForResult)
                        Đang chờ công bố kết quả lượt gần nhất
                    @elseif($isPassed)
                        Đã đạt yêu cầu
                    @elseif($attemptCount > 0 && $remainingAttempts <= 0)
                        Đã hết lượt làm
                    @else
                        Chưa bắt đầu
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($resultSubmission && $canViewResult && (($resultSubmission->final_score ?? $resultSubmission->diem ?? null) !== null))
    <div class="hwd-result-card">
        <div style="min-width:0;flex:1">
            <div
                style="font-size:14px;font-weight:700;color:#0d9488;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.5px">
                {{ ($hw->loai_bai_tap ?? 'file') === 'quiz' ? 'Điểm tốt nhất đã công bố' : 'Kết quả đã chấm' }}</div>
            <div style="font-size:13px;color:#64748b">Ngày chấm: {{ (isset($resultSubmission) && $resultSubmission &&
                isset($resultSubmission->ngay_cham)) ? \Carbon\Carbon::parse($resultSubmission->ngay_cham)->format('d/m/Y H:i') : ''
                }}</div>
            @if(($hw->loai_bai_tap ?? 'file') === 'quiz' && !empty($resultSubmission->attempt_no))
            <div style="font-size:12px;color:#0d9488;margin-top:8px;font-weight:700">Lấy từ lượt làm thứ {{ $resultSubmission->attempt_no }}</div>
            @endif
            @if(isset($resultSubmission->nhan_xet) && $resultSubmission->nhan_xet)
            <div
                style="margin-top:10px;padding:10px 15px;background:#fff;border-radius:10px;font-size:13px;color:#334155;border-left:4px solid #0d9488;overflow-wrap:anywhere;word-break:break-word">
                <strong>Nhận xét:</strong> {!! nl2br(e((isset($resultSubmission) && $resultSubmission) ? ($resultSubmission->nhan_xet ??
                '') : '')) !!}
            </div>
            @endif
        </div>
        <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap">
            @if($canRetake && !$isRetake)
                <a href="{{ request()->fullUrlWithQuery(['retake' => 1]) }}" class="hwd-submission-action retry" style="background:#0891b2;color:#fff">
                    <i class="fa fa-refresh"></i> Làm lại bài
                </a>
            @endif
            <div class="hwd-score">{{ $resultSubmission->final_score ?? $resultSubmission->diem ?? '' }}</div>
        </div>
    </div>
    @endif

    {{-- Assignment Materials --}}
    @php
        $fPath = $hw->file_dinh_kem_path ?? $hw->file_path ?? null;
        $fName = $hw->file_dinh_kem_name ?? $hw->file_name ?? null;
        $hasAssignmentFiles = !empty($fPath) || (!empty($files) && count($files) > 0);
        $hasAssignmentText = !empty(trim((string)($hw->noi_dung ?? '')));
    @endphp

    @if(($hw->loai_bai_tap ?? 'file') !== 'quiz' && ($hasAssignmentFiles || $hasAssignmentText || !empty($assignmentItems)))
    <div class="hwd-card">
        <h4 class="hwd-card-title"><i class="fa fa-book"></i> Nội dung bài tập</h4>
        @if($hasAssignmentText)
        <div class="hwd-content-copy">
            {!! nl2br(e($hw->noi_dung)) !!}
        </div>
        @endif
        @foreach($assignmentItems ?? [] as $item)
            <section class="hwd-content-copy" aria-label="Nội dung {{ $loop->iteration }}">
                <div>{!! $item['content'] !!}</div>
                @if($item['note'] !== '')
                    <p>{{ $item['note'] }}</p>
                @endif
            </section>
        @endforeach
        @if($hasAssignmentFiles)
            @include('trungtam.hocvien.partials.homework_assignment_files', ['assignmentFiles' => $assignmentFiles ?? [], 'usePdfReader' => !$isPreviewHomework])
        @endif
    </div>
    @endif

    @if(!empty($questions) && count($questions) > 0)

    @php
        $myAnswers = json_decode((isset($submission) && $submission) ? ($submission->quiz_answers ?? '{}') : '{}', true) ?: [];
    @endphp

    <div class="hwd-card">
        <h4 class="hwd-card-title">
            <i class="fa fa-list-ul"></i> Câu hỏi trắc nghiệm / Tương tác
            <span class="hwd-question-count"><i class="fa fa-list-ol"></i> {{ count($questions) }} câu hỏi</span>

            @if($isSubmissionLocked)
                <span style="margin-left:auto;font-size:12px;font-weight:600;background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;padding:4px 10px;border-radius:20px"><i class="fa fa-check-circle"></i> Đã chấm</span>
            @endif

        </h4>

        @foreach($questions as $idx => $q)
        @php
            $qOpts   = json_decode($q->options_json ?? '{}', true) ?: [];
            $qChoiceOpts = ($q->loai === 'AUDIO_CHON_TRANH' && isset($qOpts['options']) && is_array($qOpts['options'])) ? $qOpts['options'] : $qOpts;
            $qPairs  = json_decode($q->pairs_json   ?? '[]', true) ?: [];
            $myAns   = $myAnswers[$q->id] ?? null;
            $qChildren = collect($q->children ?? []);
            $hasChildren = $qChildren->isNotEmpty();
            $audioSrc = $qOpts['audio'] ?? null;
            $sampleAudioSrc = $qOpts['sample_audio'] ?? null;

            if ($sampleAudioSrc && !str_starts_with($sampleAudioSrc, 'http') && !str_starts_with($sampleAudioSrc, '/storage/')) {
                $sampleAudioSrc = '/storage/' . ltrim($sampleAudioSrc, '/');
            }

            $autoTypes = ['CHON_MOT','CHON_NHIEU','1_LUA_CHON','NHIEU_LUA_CHON','AUDIO_CHON_TRANH','MATCHING','NOI','DIEN_KHYET','CHON_TU_DROP','KEO_THA','KEO_THA_CHU'];
            $isAutoGrade = in_array($q->loai, $autoTypes);
            $qIsCorrect   = null;
            $correctLabel = null;

            if ($isSubmissionLocked && $isAutoGrade) {
                if (in_array($q->loai, ['CHON_MOT','1_LUA_CHON','AUDIO_CHON_TRANH'])) {
                    $correctOpt = collect($qChoiceOpts)->firstWhere('is_correct', true);
                    $correctLabel = $correctOpt ? $correctOpt['label'] : ($q->dap_an_dung ?? null);
                    $qIsCorrect = $correctLabel !== null && (string)$myAns === (string)$correctLabel;
                } elseif (in_array($q->loai, ['CHON_NHIEU','NHIEU_LUA_CHON'])) {
                    $correctLabels = collect($qOpts)->where('is_correct', true)->pluck('label')->toArray();
                    $correctLabel  = implode(', ', $correctLabels);
                    $givenArr = is_array($myAns) ? $myAns : (is_string($myAns) ? [$myAns] : []);
                    sort($correctLabels); sort($givenArr);
                    $qIsCorrect = $correctLabels === $givenArr;
                } elseif (in_array($q->loai, ['MATCHING','NOI'])) {
                    $allCorrect = true;

                    foreach ($qPairs as $pi => $pair) {
                        $given = is_array($myAns) ? ($myAns[$pi] ?? '') : '';
                        if ((string)$given !== (string)$pair['right']) { $allCorrect = false; break; }
                    }

                    $qIsCorrect = $allCorrect;
                    $correctLabel = implode(', ', array_column($qPairs, 'right'));
                } elseif (in_array($q->loai, ['DIEN_KHYET','CHON_TU_DROP','KEO_THA','KEO_THA_CHU'])) {
                    $allBlanksCorrect = true;

                    if (preg_match_all('/\[([^\]]+)\]/', $q->noi_dung, $bm)) {
                        foreach ($bm[1] as $bi => $inner) {
                            $bid = 'b_' . $bi;
                            $parts = str_contains($inner, '|') ? array_map('trim', explode('|', $inner)) : [$inner];
                            $correctVal = null;

                            foreach ($parts as $p) {
                                if (str_starts_with($p, '*')) { $correctVal = trim(substr($p,1)); break; }
                            }

                            if ($correctVal === null) $correctVal = trim($parts[0]);
                            $given = is_array($myAns) ? ($myAns[$bid] ?? '') : '';

                            if (mb_strtolower(trim((string)$given)) !== mb_strtolower(trim((string)$correctVal))) {
                                $allBlanksCorrect = false;
                            }
                        }
                    }
                    $qIsCorrect = $allBlanksCorrect;
                    $correctLabel = $q->dap_an_dung ?? null;
                }
            }
        @endphp

        <div class="q-item {{ $isSubmissionLocked && $qIsCorrect === true ? 'q-correct' : ($isSubmissionLocked && $qIsCorrect === false ? 'q-wrong' : '') }}"
             id="q-{{ $q->id }}" data-question-id="{{ $q->id }}">

            <div class="q-head">
                <div class="q-num {{ $isSubmissionLocked && $qIsCorrect === true ? 'q-num-correct' : ($isSubmissionLocked && $qIsCorrect === false ? 'q-num-wrong' : '') }}">

                    @if($isSubmissionLocked && $qIsCorrect === true)
                        <i class="fa fa-check"></i>
                    @elseif($isSubmissionLocked && $qIsCorrect === false)
                        <i class="fa fa-times"></i>
                    @elseif($hasChildren)
                        <i class="fa fa-folder-open-o"></i>
                    @else
                        {{ $navIndexMap[$q->id] ?? ($idx+1) }}
                    @endif
                </div>
                <div class="q-text">

                    @if(in_array($q->loai, ['DIEN_KHYET','KEO_THA','CHON_TU_DROP','KEO_THA_CHU']) && !$isSubmissionReadOnly)
                        Hoàn thành nội dung câu hỏi bên dưới.
                    @else
                        {!! $q->noi_dung !!}
                    @endif

                </div>
                @if($isSubmissionLocked && $isAutoGrade && $qIsCorrect !== null)
                <div class="q-verdict {{ $qIsCorrect ? 'verdict-correct' : 'verdict-wrong' }}">
                    {{ $qIsCorrect ? '✓ Đúng' : '✗ Sai' }}
                </div>
                @endif
            </div>

            @if($audioSrc || $q->loai === 'AUDIO_TRAC_NGHIEM' || $hasChildren)
            <div class="audio-q-container">

                @if($audioSrc)
                    <audio src="{{ str_starts_with($audioSrc,'http') ? $audioSrc : '/storage/'.$audioSrc }}" controls class="audio-player"></audio>
                @elseif($q->loai === 'AUDIO_TRAC_NGHIEM')
                    <div class="complex-note" style="color:#9a3412;border-color:#fdba74;background:#fff7ed"><i class="fa fa-exclamation-triangle"></i> Câu hỏi audio chưa có file nghe đính kèm.</div>
                @endif

                @if($hasChildren)
                <div class="audio-children">
                    @foreach($qChildren as $cIdx => $child)
                    @php
                        $cOpts = json_decode($child->options_json ?? '{}', true) ?: [];
                        $cPairs= json_decode($child->pairs_json   ?? '[]', true) ?: [];
                        $cAns  = $myAnswers[$child->id] ?? null;
                        $cEval = $checkQuestionResult($child, $myAnswers);
                        $cIsCorrect = $isSubmissionLocked ? $cEval['is_correct'] : null;
                    @endphp
                    <div style="margin-bottom:20px" id="q-{{ $q->id }}-child-{{ $child->id }}" data-question-id="{{ $child->id }}" class="child-q-item {{ $isSubmissionLocked && $cIsCorrect === true ? 'child-correct' : ($isSubmissionLocked && $cIsCorrect === false ? 'child-wrong' : '') }}">
                        <div style="font-weight:600;margin-bottom:12px;font-size:14px;display:flex;align-items:flex-start;gap:10px;flex-wrap:wrap;min-width:0">
                            <span class="child-q-num {{ $isSubmissionLocked && $cIsCorrect === true ? 'q-num-correct' : ($isSubmissionLocked && $cIsCorrect === false ? 'q-num-wrong' : '') }}">
                                @if($isSubmissionLocked && $cIsCorrect === true)
                                    <i class="fa fa-check"></i>
                                @elseif($isSubmissionLocked && $cIsCorrect === false)
                                    <i class="fa fa-times"></i>
                                @else
                                    {{ $navIndexMap[$child->id] ?? ($cIdx+1) }}
                                @endif
                            </span>
                            <span style="flex:1;min-width:0;overflow-wrap:anywhere;word-break:break-word">{!! $child->noi_dung !!}</span>
                            @if($isSubmissionLocked && $cIsCorrect !== null)
                                <span class="q-verdict {{ $cIsCorrect ? 'verdict-correct' : 'verdict-wrong' }}">
                                    {{ $cIsCorrect ? '✓ Đúng' : '✗ Sai' }}
                                </span>
                            @endif
                        </div>
                        @if(in_array($child->loai, ['CHON_MOT','CHON_NHIEU','1_LUA_CHON','NHIEU_LUA_CHON']))
                            @if($isSubmissionLocked)
                                @php
                                    $cCorrectLabels = collect($cOpts)->where('is_correct',true)->pluck('label')->toArray();
                                @endphp
                                <div class="opt-grid">
                                @foreach($cOpts as $copt)
                                    @php
                                        $cGiven = is_array($cAns) ? $cAns : [$cAns];
                                        $cSelected = in_array($copt['label'], $cGiven);
                                        $cIsReal = in_array($copt['label'], $cCorrectLabels);
                                        $cBg = $cIsReal ? 'opt-result-correct' : ($cSelected && !$cIsReal ? 'opt-result-wrong' : '');
                                    @endphp
                                    <div class="opt-label {{ $cBg }}" style="pointer-events:none">
                                        <div class="opt-box {{ $cIsReal ? 'opt-box-correct' : ($cSelected ? 'opt-box-wrong' : '') }}">
                                            @if($cIsReal)<i class="fa fa-check" style="font-size:10px;color:#fff"></i>
                                            @elseif($cSelected)<i class="fa fa-times" style="font-size:10px;color:#fff"></i>@endif
                                        </div>
                                        <span class="opt-letter">{{ $copt['label'] }}</span>
                                        <span class="opt-text">{!! $copt['text'] !!}</span>
                                        @if($cIsReal)<span style="margin-left:auto;font-size:11px;color:#15803d;font-weight:700">✓ Đúng</span>@endif
                                    </div>
                                @endforeach
                                </div>
                            @else
                                @include('trungtam.hocvien.partials.render_options', ['q' => $child, 'myAnswers' => $myAnswers])
                            @endif
                        @elseif($child->loai === 'MATCHING' || $child->loai === 'NOI')
                            @php $cAnsArr = $myAnswers[$child->id] ?? []; @endphp
                            @if($isSubmissionLocked)
                                <div class="matching-grid">
                                    @foreach($cPairs as $pi => $pair)
                                        @php $given = $cAnsArr[$pi] ?? ''; $ok = (string)$given === (string)$pair['right']; @endphp
                                        <div class="matching-row {{ $ok ? 'match-correct' : 'match-wrong' }}">
                                            <div class="matching-left">{{ $pair['left'] }}</div>
                                            <div class="match-result-answer">
                                                <span class="{{ $ok ? 'ans-correct-tag' : 'ans-wrong-tag' }}">{{ filled($given) ? $given : '(chưa trả lời)' }}</span>
                                                @if(!$ok)<span class="ans-correct-reveal">→ {{ $pair['right'] }}</span>@endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="matching-grid">
                                    @foreach($cPairs as $pi => $pair)
                                    <div class="matching-row">
                                        <div class="matching-left">{{ $pair['left'] }}</div>
                                        <select name="quiz_answers[{{ $child->id }}][{{ $pi }}]" form="submitForm" class="matching-select">
                                            <option value="">-- Chọn đáp án --</option>

                                            @foreach($cPairs as $pTarget)
                                                <option value="{{ $pTarget['right'] }}" {{ ($cAnsArr[$pi] ?? '') == $pTarget['right'] ? 'selected' : '' }}>{{ $pTarget['right'] }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                        @if($isSubmissionLocked && !empty($child->giai_thich))
                            <div class="q-explanation-box">
                                <div class="q-explanation-head"><i class="fa fa-lightbulb-o"></i> Giải thích chi tiết:</div>
                                <div class="q-explanation-text">{!! nl2br(e($child->giai_thich)) !!}</div>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            @endif

            @if(in_array($q->loai, ['CHON_MOT','CHON_NHIEU','1_LUA_CHON','NHIEU_LUA_CHON','AUDIO_CHON_TRANH']))
                @if($isSubmissionLocked)
                    @php
                        $correctOptLabels = collect($qChoiceOpts)->where('is_correct',true)->pluck('label')->toArray();
                        $givenArr = is_array($myAns) ? $myAns : (filled($myAns) ? [$myAns] : []);
                    @endphp
                    <div class="opt-grid">
                    @foreach($qChoiceOpts as $opt)
                        @php
                            $isGiven   = in_array($opt['label'], $givenArr);
                            $isCorrectOpt = in_array($opt['label'], $correctOptLabels);
                            $optClass  = $isCorrectOpt ? 'opt-result-correct' : ($isGiven && !$isCorrectOpt ? 'opt-result-wrong' : '');
                            $optImage = $opt['image'] ?? null;

                            if ($optImage && !str_starts_with($optImage, 'http') && !str_starts_with($optImage, '/storage/')) {
                                $optImage = '/storage/' . ltrim($optImage, '/');
                            }
                        @endphp
                        <div class="opt-label {{ $optClass }}" style="pointer-events:none">
                            <div class="opt-box {{ $isCorrectOpt ? 'opt-box-correct' : ($isGiven ? 'opt-box-wrong' : '') }}">
                                @if($isCorrectOpt)<i class="fa fa-check" style="font-size:10px;color:#fff"></i>
                                @elseif($isGiven)<i class="fa fa-times" style="font-size:10px;color:#fff"></i>@endif
                            </div>
                            <span class="opt-letter">{{ $opt['label'] }}</span>
                            <span class="opt-text">
                                @if($optImage)
                                    <img src="{{ $optImage }}" alt="Phương án {{ $opt['label'] }}" style="display:block;max-width:min(220px, 100%);max-height:150px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:8px;object-fit:cover">
                                @endif
                                {!! $opt['text'] !!}
                            </span>
                            @if($isCorrectOpt)<span style="margin-left:auto;font-size:11px;color:#15803d;font-weight:700">✓ Đáp án đúng</span>@endif
                            @if($isGiven && !$isCorrectOpt)<span style="margin-left:auto;font-size:11px;color:#991b1b;font-weight:700">✗ Bạn chọn</span>@endif
                        </div>
                    @endforeach
                    </div>
                @else
                    @include('trungtam.hocvien.partials.render_options', ['q' => $q, 'myAnswers' => $myAnswers, 'hideAudio' => true])
                @endif

            @elseif($q->loai === 'MATCHING' || $q->loai === 'NOI')
                @php $ansArr = is_array($myAns) ? $myAns : []; @endphp
                @if($isSubmissionLocked)
                    <div class="matching-grid">

                    @foreach($qPairs as $pi => $pair)
                        @php $given = $ansArr[$pi] ?? ''; $ok = (string)$given === (string)$pair['right']; @endphp
                        <div class="matching-row {{ $ok ? 'match-correct' : 'match-wrong' }}">
                            <div class="matching-left">{{ $pair['left'] }}</div>
                            <div class="match-result-answer">
                                <span class="{{ $ok ? 'ans-correct-tag' : 'ans-wrong-tag' }}">{{ filled($given) ? $given : '(chưa trả lời)' }}</span>
                                @if(!$ok)<span class="ans-correct-reveal">→ {{ $pair['right'] }}</span>@endif
                            </div>
                        </div>
                    @endforeach

                    </div>
                @else
                    <div class="matching-grid">

                    @foreach($qPairs as $pi => $pair)
                    <div class="matching-row">
                        <div class="matching-left">{{ $pair['left'] }}</div>
                        <select name="quiz_answers[{{ $q->id }}][{{ $pi }}]" form="submitForm" class="matching-select">
                            <option value="">-- Chọn đáp án --</option>
                            @foreach($qPairs as $pTarget)
                            <option value="{{ $pTarget['right'] }}" {{ ($ansArr[$pi] ?? '') == $pTarget['right'] ? 'selected' : '' }}>{{ $pTarget['right'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endforeach

                    </div>
                @endif

            @elseif(in_array($q->loai, ['DIEN_KHYET','KEO_THA','CHON_TU_DROP','KEO_THA_CHU']))
            @php
                $blankContent  = $q->noi_dung;
                $blankSubmitted = is_array($myAns) ? $myAns : [];
                $poolOptions   = [];
                $rendered      = false;
                $offsetShift   = 0;

                if (preg_match_all('/\[([^\]]+)\]/', $blankContent, $bMatches, PREG_OFFSET_CAPTURE)) {
                    foreach ($bMatches[0] as $bi => $bMatch) {
                        $fullM   = $bMatch[0];
                        $inner   = $bMatches[1][$bi][0];
                        $bid     = 'b_' . $bi;
                        $curVal  = $blankSubmitted[$bid] ?? '';
                        $isChoice= str_contains($inner, '|');
                        $bParts  = $isChoice ? array_map('trim', explode('|', $inner)) : [$inner];
                        $blankOpts = [];
                        $blankCorrect = null;

                        foreach ($bParts as $bp) {
                            $isCMark = str_starts_with($bp,'*');
                            $bVal    = trim($isCMark ? substr($bp,1) : $bp);
                            if ($bVal === '') continue;
                            $blankOpts[] = $bVal;
                            $poolOptions[] = $bVal;
                            if ($isCMark && $blankCorrect === null) $blankCorrect = $bVal;
                        }

                        if ($blankCorrect === null && !$isChoice) $blankCorrect = trim($inner);

                        if ($isSubmissionLocked) {
                            $blankOk = $blankCorrect !== null
                                ? mb_strtolower(trim((string)$curVal)) === mb_strtolower(trim((string)$blankCorrect))
                                : true;
                            $displayVal = filled($curVal) ? $curVal : '(chưa điền)';
                            $replacement = '<span class="blank-result-wrap">'
                                . '<span class="blank-result-val ' . ($blankOk ? 'blank-correct' : 'blank-wrong') . '">' . e($displayVal) . '</span>';

                            if (!$blankOk && $blankCorrect) {
                                $replacement .= '<span class="blank-correct-hint">✓ ' . e($blankCorrect) . '</span>';
                            }

                            $replacement .= '</span>';
                        } elseif ($q->loai === 'CHON_TU_DROP' || ($isChoice && $q->loai === 'DIEN_KHYET')) {
                            $replacement = '<select name="quiz_answers['.$q->id.']['.$bid.']" class="blank-select" form="submitForm" onchange="checkComplexAnswered('.$q->id.')"><option value="">Chọn...</option>';

                            foreach ($blankOpts as $bOpt) {
                                $sel = ((string)$curVal === (string)$bOpt) ? ' selected' : '';
                                $replacement .= '<option value="'.e($bOpt).'"'.$sel.'>'.e($bOpt).'</option>';
                            }

                            $replacement .= '</select>';
                        } elseif (in_array($q->loai, ['KEO_THA','KEO_THA_CHU'])) {
                            $replacement = '<div class="blank-drop-zone" data-bid="'.$bid.'" data-qid="'.$q->id.'">';
                            $replacement .= filled($curVal) ? '<div class="match-item">'.e($curVal).'</div>' : '<span style="font-size:10px;color:#94a3b8">Thả...</span>';
                            $replacement .= '</div><input type="hidden" name="quiz_answers['.$q->id.']['.$bid.']" id="blank-input-'.$q->id.'-'.$bid.'" value="'.e($curVal).'" form="submitForm">';
                        } else {
                            $replacement = '<input type="text" name="quiz_answers['.$q->id.']['.$bid.']" class="blank-input" form="submitForm" oninput="checkComplexAnswered('.$q->id.')" placeholder="..." value="'.e($curVal).'">';
                        }

                        $blankContent = substr_replace($blankContent, $replacement, $bMatch[1] + $offsetShift, strlen($fullM));
                        $offsetShift += strlen($replacement) - strlen($fullM);
                    }

                    $rendered = true;
                }

                if (isset($qOpts['extra_distractors'])) {

                    foreach (explode('|', $qOpts['extra_distractors']) as $dst) {
                        if (trim($dst) !== '') $poolOptions[] = trim($dst);
                    }

                }
                $poolOptions = array_values(array_unique(array_filter($poolOptions, fn($i) => trim((string)$i) !== '')));
            @endphp

            @if($rendered)
                <div class="complex-content">{!! $blankContent !!}</div>

                @if(!$isSubmissionReadOnly && in_array($q->loai, ['KEO_THA','KEO_THA_CHU']))
                <div class="complex-pool match-pool" data-qid="{{ $q->id }}">
                    @foreach($poolOptions as $po)<div class="match-item">{{ $po }}</div>@endforeach
                </div>
                @endif

            @else
                <div class="complex-note"><i class="fa fa-info-circle"></i> Câu hỏi này chưa có cấu hình chỗ trống hợp lệ.</div>
            @endif

            @elseif(in_array($q->loai, ['TU_LUAN','ESSAY','TRA_LOI_NGAN','SHORT_ANSWER','TEXT','TL_DAI','TL_NGAN']))

                @if($isSubmissionReadOnly)
                    <div class="essay-result-box">
                        <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px;text-transform:uppercase;letter-spacing:.5px"><i class="fa fa-pencil"></i> Bài làm của bạn</div>
                        <div style="font-size:14px;color:#1e293b;line-height:1.7;white-space:pre-wrap">{{ filled($myAns) ? $myAns : '(Chưa trả lời)' }}</div>
                    </div>
                @else

                <div class="et-editor-shell">
                    <div class="et-editor-toolbar">
                        <span class="et-editor-label">Vùng soạn thảo</span>
                        <span class="et-editor-tip">Nhập câu trả lời tự luận</span>
                    </div>
                    <textarea name="quiz_answers[{{ $q->id }}]" form="submitForm" class="et-editor-input" rows="6"
                        placeholder="Nhập bài làm tự luận của bạn tại đây...">{{ $myAns ?? '' }}</textarea>
                </div>
                @endif

            @elseif($q->loai === 'GHI_AM' || $q->loai === 'RECORDING')

                @if($sampleAudioSrc)
                    <div style="background:#fff7ed;border:1px solid #fdba74;border-radius:12px;padding:14px;margin-bottom:14px">
                        <div style="font-size:11px;font-weight:700;color:#9a3412;margin-bottom:8px"><i class="fa fa-headphones"></i> Audio mẫu</div>
                        <audio src="{{ $sampleAudioSrc }}" controls style="width:100%;height:40px"></audio>
                    </div>
                @endif

                @if($isSubmissionLocked)
                    @php $recUrl = !is_array($myAns) ? $myAns : null; @endphp

                        @if($recUrl)
                            <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:12px;padding:14px">
                                <div style="font-size:11px;font-weight:700;color:#15803d;margin-bottom:8px"><i class="fa fa-microphone"></i> Bản ghi âm đã nộp</div>
                                <audio src="{{ $recUrl }}" controls style="width:100%;height:40px"></audio>
                            </div>
                        @else
                            <div class="complex-note">(Không có bản ghi âm)</div>
                        @endif

                @else

                <div class="recorder-wrapper" id="recorder_{{ $q->id }}">
                    @php $recordedUrl = !is_array($myAns) ? $myAns : null; @endphp
                    <div style="display:flex;gap:12px;align-items:center">
                        <button type="button" class="btn-rec" onclick="startRecording({{ $q->id }})" id="btn_rec_{{ $q->id }}"><i class="fa fa-microphone"></i> Bắt đầu ghi âm</button>
                        <button type="button" class="btn-stop" onclick="stopRecording({{ $q->id }})" id="btn_stop_{{ $q->id }}" disabled><i class="fa fa-stop"></i> Dừng</button>
                        <span id="timer_{{ $q->id }}" style="font-weight:700;color:#ef4444;font-family:monospace;display:none;background:#fee2e2;padding:4px 10px;border-radius:6px;font-size:14px">00:00</span>
                    </div>
                    <div id="preview_container_{{ $q->id }}" style="margin-top:15px;{{ $recordedUrl ? '' : 'display:none' }}">
                        <audio @if($recordedUrl) src="{{ $recordedUrl }}" @endif id="audio_preview_{{ $q->id }}" controls style="width:100%;height:40px"></audio>
                        <input type="hidden" name="quiz_answers[{{ $q->id }}]" id="ans_input_{{ $q->id }}" value="{{ $recordedUrl }}" form="submitForm">
                        <div style="font-size:12px;color:#059669;margin-top:8px;font-weight:600"><i class="fa fa-check-circle"></i> Sẵn sàng để nộp</div>
                    </div>
                </div>
                @endif

            @elseif($q->loai === 'TAI_FILE' || $q->loai === 'UPLOAD')
                @if($isSubmissionLocked)

                    @if(filled($myAns) && !is_array($myAns))
                        <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:12px;border:1px solid #e2e8f0;display:flex;align-items:center;gap:8px;flex-wrap:wrap;min-width:0;max-width:100%">
                            <i class="fa fa-link" style="color:var(--primary)"></i>
                            <span style="color:var(--text-muted)">File đã nộp:</span>
                            <a href="{{ $myAns }}" target="_blank" style="font-weight:700;color:var(--primary);text-decoration:none;min-width:0;overflow-wrap:anywhere;word-break:break-all">{{ basename($myAns) }}</a>
                        </div>
                    @else
                        <div class="complex-note">(Không có file đã nộp)</div>
                    @endif

                @else
                <div class="file-q-area">
                    @php $uploadedUrl = !is_array($myAns) ? $myAns : null; @endphp
                    <input type="file" name="quiz_answers[{{ $q->id }}]" form="submitForm" class="form-control" accept="{{ $allowedFileAccept }}" style="border:none;padding:0;max-width:100%" onchange="updateQuestionNavStatus()">
                    @if($uploadedUrl)
                    <div style="margin-top:10px;padding:10px;background:#f8fafc;border-radius:8px;font-size:12px;border:1px solid #e2e8f0;display:flex;align-items:center;gap:8px;flex-wrap:wrap;min-width:0;max-width:100%">
                        <i class="fa fa-link" style="color:var(--primary)"></i>
                        <span style="color:var(--text-muted)">Đã tải lên:</span>
                        <a href="{{ $uploadedUrl }}" target="_blank" style="font-weight:700;color:var(--primary);text-decoration:none;min-width:0;overflow-wrap:anywhere;word-break:break-all">{{ basename($uploadedUrl) }}</a>
                    </div>
                    @endif
                </div>
                @endif

            @elseif($q->loai === 'VUNG_NONG')
            @php
                $hsAns = is_array($myAns) ? $myAns : [];
                $xVal  = $hsAns['x'] ?? '';
                $yVal  = $hsAns['y'] ?? '';
            @endphp

            <div class="hotspot-container" @unless($isSubmissionReadOnly)onclick="markHotspot(event, {{ $q->id }})"@endunless>
                <img src="{{ $qOpts['image'] ?? '' }}" class="hotspot-image">
                <div id="hotspot-marker-{{ $q->id }}" class="hotspot-marker"
                    style="{{ ($xVal !== '' && $yVal !== '') ? 'left:'.$xVal.'%;top:'.$yVal.'%;display:block;' : '' }}"></div>

                @unless($isSubmissionReadOnly)
                <input type="hidden" name="quiz_answers[{{ $q->id }}][x]" id="hs-x-{{ $q->id }}" value="{{ $xVal }}" form="submitForm">
                <input type="hidden" name="quiz_answers[{{ $q->id }}][y]" id="hs-y-{{ $q->id }}" value="{{ $yVal }}" form="submitForm">
                @endunless

            </div>
            @if(!empty($qOpts['coords_text']))<div class="complex-note"><i class="fa fa-crosshairs"></i> Chạm vào ảnh để chọn vị trí trả lời.</div>@endif

            @elseif(!in_array($q->loai, ['AUDIO_TRAC_NGHIEM']) && !$hasChildren)
            <div style="font-size:12px;color:#94a3b8;padding:10px;background:#f8fafc;border-radius:8px;border:1px dashed #cbd5e1">
                <i class="fa fa-info-circle"></i> Câu hỏi loại <strong>{{ $q->loai }}</strong> đang được cập nhật.
            </div>
            @endif

            @if($isSubmissionLocked && !empty($q->giai_thich))
                <div class="q-explanation-box">
                    <div class="q-explanation-head"><i class="fa fa-lightbulb-o"></i> Giải thích chi tiết:</div>
                    <div class="q-explanation-text">{!! nl2br(e($q->giai_thich)) !!}</div>
                </div>
            @endif

            @if($isSubmissionLocked && in_array($q->loai, ['TU_LUAN','ESSAY','TRA_LOI_NGAN','SHORT_ANSWER','TEXT','TL_DAI','TL_NGAN']) && !empty($q->dap_an_dung))
                <div class="q-answer-sample-box">
                    <div class="q-answer-sample-head"><i class="fa fa-check-circle"></i> Đáp án tham khảo:</div>
                    <div class="q-answer-sample-text">{!! nl2br(e($q->dap_an_dung)) !!}</div>
                </div>
            @endif

        </div>
        @endforeach
    </div>
    @endif

    <div class="hwd-card">
        <h4 class="hwd-card-title" @if($hasSubmission) onclick="scrollSubmittedHomeworkTop()" style="cursor:pointer" @endif><i class="fa fa-pencil-square-o"></i> {{ $isSubmissionReadOnly ? 'Kết quả và bài làm' : ($hasSubmission ? 'Xem bài đã làm' : 'Khu vực làm bài & nộp bài') }}</h4>

        @if($hasSubmission)
            <div id="submittedHomeworkTop" onclick="scrollSubmittedHomeworkTop()" style="margin-bottom:18px;background:#ecfdf5;border:1px solid #86efac;color:#166534;border-radius:14px;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;cursor:pointer">
                <div style="font-size:14px;font-weight:800;display:flex;align-items:center;gap:8px">
                    <i class="fa fa-check-circle"></i> Xem bài đã làm
                </div>
                @unless($isSubmissionReadOnly || $isPreviewHomework)
                    <button type="button" class="hwd-submission-action retry" onclick="event.stopPropagation(); showHomeworkResubmitForm()">
                        <i class="fa fa-refresh"></i> Làm lại bài
                    </button>
                @endunless
            </div>
            <div style="margin-bottom:22px">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap">
                    <div>
                        <div style="font-size:15px;font-weight:800;color:#0f172a">Các file bạn đã nộp</div>
                        <div style="font-size:12px;color:#64748b;margin-top:4px">Danh sách này hiển thị lại toàn bộ file sinh viên đã đính kèm/upload trong lần nộp hiện tại.</div>
                    </div>
                    @if(!empty($submission->ngay_nop))
                        <div style="font-size:12px;color:#475569;background:#f8fafc;border:1px solid #e2e8f0;padding:8px 12px;border-radius:999px">
                            <i class="fa fa-clock-o"></i> Nộp lúc {{ \Carbon\Carbon::parse($submission->ngay_nop)->format('H:i · d/m/Y') }}
                        </div>
                    @endif
                </div>

                @if(($hw->loai_bai_tap ?? 'file') === 'quiz' && !empty($submission->attempt_no))
                    <div style="margin-bottom:12px;font-size:12px;color:#475569;background:#f8fafc;border:1px solid #e2e8f0;padding:8px 12px;border-radius:999px;display:inline-flex;align-items:center;gap:8px">
                        <i class="fa fa-history"></i> Đây là dữ liệu của lượt làm gần nhất: lần {{ $submission->attempt_no }}
                    </div>
                @endif

                @if(!empty($submittedFiles))
                    <div class="hwd-submitted-files">
                        @foreach($submittedFiles as $submittedFile)
                            <div class="hwd-submitted-file">
                                <div class="hwd-submitted-file-icon">
                                    <i class="fa {{ $submittedFile['icon'] }}"></i>
                                </div>
                                <div class="hwd-submitted-file-meta">
                                    <div class="hwd-submitted-file-name">{{ $submittedFile['name'] }}</div>
                                    <div class="hwd-submitted-file-sub">{{ $submittedFile['label'] }}</div>
                                    @if(!empty($submittedFile['question_text']))
                                        <div class="hwd-submitted-file-sub">{{ $submittedFile['question_text'] }}</div>
                                    @endif
                                    <div class="hwd-submitted-file-type">
                                        <i class="fa fa-tag"></i> {{ $submittedFile['extension'] }}
                                    </div>
                                </div>
                                <a href="{{ $submittedFile['download_url'] }}" class="hwd-submitted-file-action" download>
                                    <i class="fa fa-download"></i> Tải xuống
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="hwd-submitted-empty">
                        <i class="fa fa-info-circle"></i> Lần nộp này chưa có file đính kèm để tải xuống.
                    </div>
                @endif
            </div>
        @endif

        @if($isSubmissionReadOnly)
            <div style="background:#fff7ed;color:#9a3412;border:1px solid #fdba74;padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:600">
                <i class="fa fa-lock"></i>
                @if(($hw->loai_bai_tap ?? 'file') === 'quiz')
                    @if($waitingForResult)
                        Lượt làm gần nhất đang chờ công bố kết quả nên bạn chưa thể làm lại ngay.
                    @elseif($isPassed)
                        Bạn đã đạt mức điểm yêu cầu nên hệ thống không mở thêm lượt làm lại.
                    @elseif($attemptCount > 0 && $remainingAttempts <= 0)
                        Bạn đã dùng hết số lượt làm được cấu hình.
                    @else
                        Bài làm hiện tại không thể chỉnh sửa thêm.
                    @endif
                @else
                    Bài làm đã được giảng viên chấm
                    @if(!empty($submission->ngay_cham))
                        vào {{ \Carbon\Carbon::parse($submission->ngay_cham)->format('H:i · d/m/Y') }}
                    @endif
                    nên bạn không thể sửa nội dung hoặc nộp lại.
                @endif
            </div>
        @endif

        <form action="{{ $isPreviewHomework ? '#' : ($hvBase . '/bai-tap/' . $hw->id . '/nop') }}" method="POST" enctype="multipart/form-data"
            id="submitForm">
            @csrf
            <input type="hidden" name="allow_empty_submission" id="allowEmptySubmission" value="0">
            <input type="hidden" name="iframe_mode" value="{{ $isInlinePreviewHomework ? 1 : 0 }}">
            @if($homeworkClassId)
                <input type="hidden" name="class_id" value="{{ $homeworkClassId }}">
            @endif
            @if($isPreviewHomework && !request()->routeIs('center.gv.program.preview.homework'))
                <div style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;padding:14px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;font-weight:600">
                    <i class="fa fa-info-circle"></i> Đây là chế độ làm thử dành cho admin. Bạn có thể thao tác như học viên, nhưng màn hình này không gửi bài nộp thật.
                </div>
            @endif
            <div id="homeworkSubmitEditor" class="hwd-submit-editor {{ $hasSubmission && !$isSubmissionReadOnly ? 'is-hidden' : '' }}">
            @if($isSubmissionReadOnly)
                @if(!empty($submission->noi_dung_bai_lam))
                <div class="form-group">
                    <label style="font-weight:600;color:var(--text-main);font-size:13px;margin-bottom:8px;display:block">Nội dung văn bản đã nộp</label>
                    <div class="essay-result-box" style="margin-top:0">
                        <div style="font-size:14px;color:#1e293b;line-height:1.7;white-space:pre-wrap">{{ $submission->noi_dung_bai_lam }}</div>
                    </div>
                </div>
                @endif
            @else
                <div class="form-group">
                    <label style="font-weight:600;color:var(--text-main);font-size:13px;margin-bottom:8px;display:block">Nội dung văn bản (nếu có)</label>
                    <div class="et-editor-shell">
                        <div class="et-editor-toolbar">
                            <span class="et-editor-label">Vùng soạn thảo</span>
                            <span class="et-editor-tip">Viết phản hồi hoặc nhập bài làm trực tiếp</span>
                        </div>
                        <textarea name="noi_dung_bai_lam" id="noiDungBaiLam" class="et-editor-input" rows="5"
                            placeholder="Viết phản hồi hoặc nhập bài làm trực tiếp tại đây...">{{ (isset($submission) && $submission) ? ($submission->noi_dung_bai_lam ?? '') : '' }}</textarea>
                    </div>
                </div>
            @endif

            <div class="form-group" style="margin-top:20px">
                <label style="font-weight:600;color:var(--text-main);font-size:13px;margin-bottom:8px;display:block">Tệp
                    đính kèm bài làm</label>
                <div class="hwd-upload" id="dropZone" @unless($isSubmissionReadOnly) onclick="document.getElementById('fileInput').click()" @endunless style="{{ $isSubmissionReadOnly ? 'opacity:.7;cursor:not-allowed' : '' }}">
                    <i class="fa fa-cloud-upload"
                        style="font-size:40px;color:var(--primary);margin-bottom:12px;display:block"></i>
                    <div style="font-size:15px;font-weight:700;color:var(--text-main)">Nhấn để tải tệp lên hoặc kéo thả
                        vào đây</div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:6px">Hỗ trợ {{ implode(', ', $allowedTypesArray) }} (Tối đa {{ number_format($maxFileSize / 1024, 1) }}MB)</div>
                    <input type="file" name="file_dinh_kem" id="fileInput" accept="{{ $allowedFileAccept }}" style="display:none"
                        onchange="onFileSelected(this)">
                </div>

                <div id="filePreview" style="display:none" class="hwd-file-preview">
                    <i class="fa fa-check-circle" style="font-size:24px;color:#059669"></i>
                    <div style="flex:1;min-width:0">
                        <div id="fileName"
                            style="font-size:13px;font-weight:700;color:#065f46;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        </div>
                        <div id="fileSize" style="font-size:11px;color:#059669;opacity:0.8"></div>
                    </div>
                    <button type="button" onclick="clearFile()"
                        style="background:none;border:none;color:#059669;cursor:pointer;font-size:18px"><i
                            class="fa fa-times"></i></button>
                </div>

                <input type="hidden" name="delete_file_dinh_kem" id="deleteFileDinhKemInput" value="0">
                @if(isset($submission) && $submission && $submission->file_dinh_kem)
                <div id="existingFilePreview"
                    style="margin-top:12px;padding:12px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;min-width:0;max-width:100%">
                    <i class="fa fa-paperclip" style="color:var(--primary)"></i>
                    <span style="font-size:12px;color:var(--text-muted)">File đã nộp:</span>
                    <a href="{{ route('center.hv.homework.download_submitted_file', ['id' => $hw->id, 'type' => 'main', 'class_id' => $homeworkClassId ?: null]) }}"
                        style="font-size:13px;font-weight:600;color:var(--primary);text-decoration:none;min-width:0;overflow-wrap:anywhere;word-break:break-all">{{
                        basename((isset($submission) && $submission) ? ($submission->file_dinh_kem ?? '') : '') }}</a>

                    @unless($isSubmissionReadOnly)
                    <button type="button" onclick="deleteExistingFile()" style="margin-left:auto;background:none;border:none;color:#ef4444;cursor:pointer;font-size:16px" title="Xóa file đã nộp"><i class="fa fa-trash"></i></button>
                    @endunless

                </div>
                @endif
            </div>

            @unless($isSubmissionReadOnly|| $isPreviewHomework)
                <div style="margin-top:30px;display:flex;justify-content:flex-end">
                    <button type="submit" id="submitBtn"
                        style="background:linear-gradient(135deg,var(--primary),#0e7490);color:#fff;border:none;padding:14px 40px;border-radius:14px;font-weight:700;font-size:15px;cursor:pointer;box-shadow:0 8px 16px rgba(8,145,178,0.25);display:flex;align-items:center;gap:10px;transition:all 0.3s">
                        <i class="fa fa-paper-plane"></i>
                        {{ ($hw->loai_bai_tap ?? 'file') === 'quiz' && $canRetake ? 'Làm lại bài - lưu lượt mới' : ((isset($submission) && $submission) ? 'Lưu lại bài làm' : 'Hoàn thành & nộp bài') }}
                    </button>
                </div>
            @endunless
            </div>
        </form>
    </div>

    @if(!empty($questions) && count($questions) > 0)
        </main>
        <aside class="hwd-sidebar" id="hwdSidebar">
            <div class="hwd-nav-card">
                <div class="hwd-nav-header">
                    <div class="hwd-nav-title">
                        <i class="fa fa-th"></i>
                        <span>Bản đồ câu hỏi</span>
                    </div>
                    <span class="hwd-nav-badge">{{ count($flatNavQuestions) }} câu</span>
                    <button type="button" class="hwd-nav-close-btn" onclick="closeMobileNav()" aria-label="Đóng">&times;</button>
                </div>

                @if($isSubmissionLocked)
                    <div class="hwd-nav-stats">
                        <div class="hwd-nav-stat-row">
                            <span class="hwd-nav-stat-lbl">Điểm số</span>
                            <span class="hwd-nav-stat-val text-primary" style="font-size:18px;font-weight:800;color:var(--primary)">{{ $resultSubmission->final_score ?? $resultSubmission->diem ?? 'Chưa chấm' }}</span>
                        </div>
                        <div class="hwd-nav-stat-row">
                            <span class="hwd-nav-stat-lbl">Số câu đúng</span>
                            <span class="hwd-nav-stat-val text-success" style="font-weight:700;color:#16a34a">{{ $totalCorrectCount }}/{{ count($flatNavQuestions) }}</span>
                        </div>
                        @if($canRetake)
                            <div class="hwd-nav-stat-row">
                                <span class="hwd-nav-stat-lbl">Lượt làm lại</span>
                                <span class="hwd-nav-stat-val" style="color:#c2410c;font-weight:700">Còn {{ $remainingAttempts }} lượt</span>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="hwd-nav-stats">
                        <div class="hwd-nav-stat-row">
                            <span class="hwd-nav-stat-lbl">Tiến độ làm bài</span>
                            <span class="hwd-nav-stat-val" style="font-weight:800;color:var(--primary)"><span id="sidebarAnsweredCount">{{ $totalAnsweredCount }}</span>/{{ count($flatNavQuestions) }}</span>
                        </div>
                        <div class="hwd-nav-progress-bar-bg">
                            <div class="hwd-nav-progress-bar-fill" id="sidebarProgressBar" style="width: {{ count($flatNavQuestions) > 0 ? ($totalAnsweredCount / count($flatNavQuestions) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @endif

                <div class="hwd-nav-grid-wrapper">
                    <div class="hwd-nav-grid">
                        @foreach($flatNavQuestions as $navItem)
                            @php
                                $navDomId = $navItem['dom_id'];
                                $navNum = $navItem['index'];
                                $navEval = $navItem['eval'];
                                $navClass = '';
                                if ($isSubmissionLocked) {
                                    if ($navEval['is_manual']) {
                                        $navClass = 'is-manual';
                                    } elseif ($navEval['is_correct'] === true) {
                                        $navClass = 'is-correct';
                                    } elseif ($navEval['is_correct'] === false) {
                                        $navClass = 'is-wrong';
                                    } else {
                                        $navClass = 'is-empty';
                                    }
                                } else {
                                    if ($navEval['is_answered']) {
                                        $navClass = 'is-answered';
                                    }
                                }
                            @endphp
                            <button type="button" class="hwd-nav-btn {{ $navClass }}" data-target="{{ $navDomId }}" onclick="jumpToQuestion('{{ $navDomId }}')" title="Câu {{ $navNum }}">
                                {{ $navNum }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="hwd-nav-legend">
                    @if($isSubmissionLocked)
                        <div class="hwd-legend-item"><span class="hwd-legend-dot is-correct"></span> Đúng</div>
                        <div class="hwd-legend-item"><span class="hwd-legend-dot is-wrong"></span> Sai</div>
                        <div class="hwd-legend-item"><span class="hwd-legend-dot is-manual"></span> Tự luận</div>
                        <div class="hwd-legend-item"><span class="hwd-legend-dot is-empty"></span> Chưa làm</div>
                    @else
                        <div class="hwd-legend-item"><span class="hwd-legend-dot is-answered"></span> Đã làm</div>
                        <div class="hwd-legend-item"><span class="hwd-legend-dot"></span> Chưa làm</div>
                    @endif
                </div>

                @unless($isPreviewHomework)
                    <div class="hwd-nav-actions">
                        @if(!$isSubmissionReadOnly)
                            <button type="button" class="hwd-sidebar-submit-btn" onclick="submitHomeworkForm()">
                                <i class="fa fa-paper-plane"></i> Nộp bài
                            </button>
                        @elseif($canRetake)
                            <a href="{{ request()->fullUrlWithQuery(['retake' => 1]) }}" class="hwd-sidebar-retake-btn">
                                <i class="fa fa-refresh"></i> Làm lại bài
                            </a>
                        @endif
                    </div>
                @endunless
            </div>
        </aside>
    </div>

    {{-- Mobile drawer toggle and backdrop --}}
    <button type="button" class="hwd-floating-map-btn" id="hwdFloatingMapBtn" onclick="toggleMobileNav()" aria-label="Bản đồ câu hỏi">
        <i class="fa fa-th"></i>
        <span>Bản đồ câu hỏi</span>
        <span class="hwd-floating-badge" id="hwdFloatingBadge">{{ $totalAnsweredCount }}/{{ count($flatNavQuestions) }}</span>
    </button>
    <div class="hwd-nav-backdrop" id="hwdNavBackdrop" onclick="closeMobileNav()"></div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const submissionLocked = @json($isSubmissionReadOnly);
    const isPreviewHomework = @json($isPreviewHomework);
    const isInlineHomeworkFrame = @json($isInlinePreviewHomework);
    const isSubmittedFromIframe = @json($isSubmittedFromIframe);
    const hasHomeworkSubmission = @json($hasSubmission);
    const currentHomeworkId = @json((int) ($hw->id ?? 0));
    if (isInlineHomeworkFrame && (isSubmittedFromIframe || hasHomeworkSubmission) && window.parent) {
        window.parent.postMessage({
            action: 'homework_submitted',
            homework_id: currentHomeworkId
        }, '*');
    }
    if (isInlineHomeworkFrame && isSubmittedFromIframe && window.HomeworkBridge && typeof window.HomeworkBridge.postMessage === 'function') {
        window.HomeworkBridge.postMessage(JSON.stringify({
            event: 'homework_submitted',
            homework_id: currentHomeworkId,
            class_id: @json((int) $homeworkClassId)
        }));
    }
    const emptySubmissionMessage = 'Vui lòng nhập nội dung hoặc đính kèm file trước khi nộp bài.';

    function showHomeworkResubmitForm() {
        const editor = document.getElementById('homeworkSubmitEditor');

        if (!editor) {
            return;
        }

        editor.classList.remove('is-hidden');
        editor.scrollIntoView({ block: 'start', behavior: 'smooth' });
    }

    function scrollSubmittedHomeworkTop() {
        const editor = document.getElementById('homeworkSubmitEditor');
        const submittedTop = document.getElementById('submittedHomeworkTop');

        if (editor) {
            editor.classList.add('is-hidden');
        }

        if (submittedTop) {
            submittedTop.scrollIntoView({ block: 'start', behavior: 'smooth' });
        }
    }

    function notifySubmissionWarning(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Cần bổ sung thông tin',
                text: message,
                confirmButtonColor: '#0891b2',
                confirmButtonText: 'Đã hiểu',
                borderRadius: '16px'
            });

            return;
        }

        if (typeof toastr !== 'undefined') {
            toastr.warning(message);
            return;
        }

        alert(message);
    }

    function hasSubmissionText() {
        const textInput = document.getElementById('noiDungBaiLam');

        return !!textInput && textInput.value.trim().length > 0;
    }

    function hasMainAttachment() {
        const fileInput = document.getElementById('fileInput');

        return !!fileInput && fileInput.files && fileInput.files.length > 0;
    }

    function hasQuizAnswerPayload() {
        const form = document.getElementById('submitForm');

        if (!form) return false;

        const fields = form.querySelectorAll('input[name^="quiz_answers"], textarea[name^="quiz_answers"], select[name^="quiz_answers"]');

        for (const field of fields) {
            if (field.disabled) continue;

            if (field.type === 'file') {
                if (field.files && field.files.length > 0) return true;

                continue;
            }

            if (field.type === 'radio' || field.type === 'checkbox') {
                if (field.checked) return true;

                continue;
            }

            if (String(field.value || '').trim() !== '') return true;
        }

        return false;
    }

    function hasSubmissionPayload() {
        return hasSubmissionText() || hasMainAttachment() || hasQuizAnswerPayload();
    }

    function setSubmitLoadingState(button) {
        if (!button) return;

        button.disabled = true;
        button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang gửi...';
    }

    function onFileSelected(input) {
        if (submissionLocked) return;

        if (input.files && input.files[0]) {
            let f = input.files[0];
            document.getElementById('fileName').textContent = f.name;
            document.getElementById('fileSize').textContent = (f.size / 1024 / 1024).toFixed(2) + ' MB';
            document.getElementById('filePreview').style.display = 'flex';
        }
    }

    function clearFile() {
        if (submissionLocked) return;

        document.getElementById('fileInput').value = '';
        document.getElementById('filePreview').style.display = 'none';
    }

    function deleteExistingFile() {
        if (submissionLocked) return;
        if (!confirm('Bạn có chắc chắn muốn xóa file đã nộp này không? Hành động này sẽ được lưu khi bạn nhấn Nộp bài.')) return;

        document.getElementById('deleteFileDinhKemInput').value = '1';
        document.getElementById('existingFilePreview').style.display = 'none';
    }

    let mediaRecorders = {};
    let audioChunks = {};
    let recordTimers = {};

    async function startRecording(qid) {
        if (submissionLocked) return;

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            const mediaRecorder = new MediaRecorder(stream);
            mediaRecorders[qid] = mediaRecorder;
            audioChunks[qid] = [];

            mediaRecorder.ondataavailable = (event) => {
                if (event.data.size > 0) audioChunks[qid].push(event.data);
            };

            mediaRecorder.onstop = () => {
                const audioBlob = new Blob(audioChunks[qid], { type: 'audio/webm' });
                const reader = new FileReader();
                reader.readAsDataURL(audioBlob);
                reader.onloadend = () => {
                    const base64data = reader.result;
                    const ansInput = document.getElementById('ans_input_' + qid);
                    if (ansInput) {
                        ansInput.value = base64data;
                        window.HomeworkWebviewMarkChanged?.();
                    }
                    const audioPreview = document.getElementById('audio_preview_' + qid);
                    if (audioPreview) {
                        audioPreview.src = URL.createObjectURL(audioBlob);
                    }
                    const previewContainer = document.getElementById('preview_container_' + qid);
                    if (previewContainer) {
                        previewContainer.style.display = 'block';
                    }
                    updateQuestionNavStatus();
                };
                stream.getTracks().forEach(track => track.stop());
            };

            mediaRecorder.start();

            document.getElementById('btn_rec_' + qid).disabled = true;
            document.getElementById('btn_stop_' + qid).disabled = false;

            const timerEl = document.getElementById('timer_' + qid);
            timerEl.style.display = 'inline-block';
            let seconds = 0;

            recordTimers[qid] = setInterval(() => {
                seconds++;
                const m = Math.floor(seconds / 60).toString().padStart(2, '0');
                const s = (seconds % 60).toString().padStart(2, '0');
                timerEl.textContent = m + ':' + s;
            }, 1000);
        } catch (err) {
            console.error("Error accessing microphone:", err);
            alert("Không thể truy cập Microphone. Vui lòng kiểm tra quyền trình duyệt.");
        }
    }

    function stopRecording(qid) {
        if (submissionLocked) return;

        if (mediaRecorders[qid]) {
            mediaRecorders[qid].stop();
            document.getElementById('btn_rec_' + qid).disabled = false;
            document.getElementById('btn_stop_' + qid).disabled = true;
            clearInterval(recordTimers[qid]);
            document.getElementById('timer_' + qid).style.display = 'none';
            document.getElementById('btn_rec_' + qid).innerHTML = '<i class="fa fa-refresh"></i> Ghi âm lại';
        }
    }

    function isNavQuestionAnswered(el) {
        if (!el) return false;

        const radios = el.querySelectorAll('input[type="radio"]');
        if (radios.length > 0) {
            return Array.from(radios).some(r => r.checked);
        }

        const checkboxes = el.querySelectorAll('input[type="checkbox"]');
        if (checkboxes.length > 0) {
            return Array.from(checkboxes).some(c => c.checked);
        }

        const selects = el.querySelectorAll('select');
        if (selects.length > 0) {
            return Array.from(selects).some(s => s.value !== '');
        }

        const inputs = el.querySelectorAll('.blank-input, input[type="text"]');
        if (inputs.length > 0) {
            return Array.from(inputs).some(i => i.value.trim() !== '');
        }

        const textareas = el.querySelectorAll('textarea');
        if (textareas.length > 0) {
            return Array.from(textareas).some(t => t.value.trim() !== '');
        }

        const hiddenAudio = el.querySelector('input[id^="ans_input_"]');
        if (hiddenAudio) {
            return String(hiddenAudio.value || '').trim() !== '';
        }

        const fileInputs = el.querySelectorAll('input[type="file"]');
        if (fileInputs.length > 0) {
            if (Array.from(fileInputs).some(f => f.files && f.files.length > 0)) return true;
            if (el.querySelector('.file-q-area a[href]')) return true;
        }

        const hsX = el.querySelector('input[id^="hs-x-"]');
        const hsY = el.querySelector('input[id^="hs-y-"]');
        if (hsX && hsY && hsX.value !== '' && hsY.value !== '') return true;

        const dropZone = el.querySelector('.blank-drop-zone');
        if (dropZone && dropZone.querySelectorAll('.match-item').length > 0) return true;

        return false;
    }

    function updateQuestionNavStatus() {
        let answeredCount = 0;
        const navButtons = document.querySelectorAll('.hwd-nav-btn');

        navButtons.forEach(btn => {
            const targetId = btn.dataset.target;
            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            if (submissionLocked) {
                return;
            }

            const isAnswered = isNavQuestionAnswered(targetEl);
            if (isAnswered) {
                btn.classList.add('is-answered');
                answeredCount++;
            } else {
                btn.classList.remove('is-answered');
            }
        });

        if (!submissionLocked) {
            const total = navButtons.length;
            const sidebarAnsweredEl = document.getElementById('sidebarAnsweredCount');
            if (sidebarAnsweredEl) {
                sidebarAnsweredEl.textContent = answeredCount;
            }
            const floatingBadge = document.getElementById('hwdFloatingBadge');
            if (floatingBadge) {
                floatingBadge.textContent = answeredCount + '/' + total;
            }
            const sidebarProgressBar = document.getElementById('sidebarProgressBar');
            if (sidebarProgressBar && total > 0) {
                sidebarProgressBar.style.width = ((answeredCount / total) * 100) + '%';
            }
        }
    }

    function jumpToQuestion(targetId) {
        const targetEl = document.getElementById(targetId);
        if (!targetEl) return;

        closeMobileNav();

        targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        targetEl.classList.remove('q-jump-highlight');
        void targetEl.offsetWidth;
        targetEl.classList.add('q-jump-highlight');

        setTimeout(() => {
            targetEl.classList.remove('q-jump-highlight');
        }, 1600);
    }

    function toggleMobileNav() {
        const sidebar = document.getElementById('hwdSidebar');
        const backdrop = document.getElementById('hwdNavBackdrop');
        if (!sidebar || !backdrop) return;

        const isOpen = sidebar.classList.contains('is-open');
        if (isOpen) {
            closeMobileNav();
        } else {
            sidebar.classList.add('is-open');
            backdrop.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeMobileNav() {
        const sidebar = document.getElementById('hwdSidebar');
        const backdrop = document.getElementById('hwdNavBackdrop');
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    function submitHomeworkForm() {
        const submitBtn = document.getElementById('submitBtn');
        if (submitBtn) {
            submitBtn.click();
        } else {
            const submitForm = document.getElementById('submitForm');
            if (submitForm) {
                window.HomeworkWebviewSubmissionStarted?.();
                submitForm.submit();
            }
        }
    }

    function checkComplexAnswered(qId) {
        const qDiv = document.getElementById('q-' + qId);
        if (!qDiv) return;
        let answered = true;
        qDiv.querySelectorAll('.blank-input').forEach(input => { if (!input.value.trim()) answered = false; });
        qDiv.querySelectorAll('.blank-select').forEach(select => { if (!select.value) answered = false; });
        qDiv.querySelectorAll(`input[id^="blank-input-${qId}-"]`).forEach(input => { if (!input.value) answered = false; });
        qDiv.querySelectorAll(`#hs-x-${qId}, #hs-y-${qId}`).forEach(input => { if (input.value === '') answered = false; });
        qDiv.style.borderColor = answered ? '#67e8f9' : '';
        updateQuestionNavStatus();
    }

    function markHotspot(event, qId) {
        if (submissionLocked) return;

        const container = event.currentTarget;
        const rect = container.getBoundingClientRect();
        const x = ((event.clientX - rect.left) / rect.width) * 100;
        const y = ((event.clientY - rect.top) / rect.height) * 100;
        document.getElementById('hs-x-' + qId).value = x.toFixed(2);
        document.getElementById('hs-y-' + qId).value = y.toFixed(2);
        const marker = document.getElementById('hotspot-marker-' + qId);
        marker.style.left = x + '%';
        marker.style.top = y + '%';
        marker.style.display = 'block';
        window.HomeworkWebviewMarkChanged?.();
        checkComplexAnswered(qId);
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateQuestionNavStatus();
        document.addEventListener('input', function () { updateQuestionNavStatus(); });
        document.addEventListener('change', function () { updateQuestionNavStatus(); });
        window.addEventListener('resize', function () { if (window.innerWidth >= 1151) closeMobileNav(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMobileNav(); });

        if (submissionLocked) {
            document.querySelectorAll('[form="submitForm"], #submitForm input, #submitForm textarea, #submitForm select, #submitForm button').forEach(el => {
                el.setAttribute('disabled', 'disabled');
            });

            const dropZone = document.getElementById('dropZone');

            if (dropZone) {
                dropZone.style.pointerEvents = 'none';
            }
        }

        if (!submissionLocked && typeof Sortable !== 'undefined') {
            document.querySelectorAll('.complex-pool').forEach(pool => {
                new Sortable(pool, {
                    group: { name: 'complex-' + pool.dataset.qid, pull: 'clone', put: true },
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    sort: false
                });
            });

            document.querySelectorAll('.blank-drop-zone').forEach(zone => {
                new Sortable(zone, {
                    group: 'complex-' + zone.dataset.qid,
                    animation: 150,
                    onAdd: function (evt) {
                        const existingItems = zone.querySelectorAll('.match-item');

                        if (existingItems.length > 1) {
                            existingItems.forEach((item, idx) => {
                                if (idx !== existingItems.length - 1) item.remove();
                            });
                        }

                        const text = evt.item.textContent.trim();
                        const bid = zone.dataset.bid;
                        const qId = zone.dataset.qid;
                        document.getElementById(`blank-input-${qId}-${bid}`).value = text;
                        window.HomeworkWebviewMarkChanged?.();
                        const placeholder = zone.querySelector('span');

                        if (placeholder) placeholder.style.display = 'none';

                        checkComplexAnswered(qId);
                    },
                    onRemove: function () {
                        const bid = zone.dataset.bid;
                        const qId = zone.dataset.qid;
                        document.getElementById(`blank-input-${qId}-${bid}`).value = '';
                        window.HomeworkWebviewMarkChanged?.();

                        if (zone.querySelectorAll('.match-item').length === 0) {
                            const placeholder = zone.querySelector('span');
                            if (placeholder) placeholder.style.display = 'inline';
                        }

                        checkComplexAnswered(qId);
                    }
                });
            });
        }

        document.querySelectorAll('.blank-input').forEach(input => {
            input.addEventListener('input', function () {
                const qDiv = this.closest('.q-item');

                if (qDiv?.dataset.questionId) checkComplexAnswered(qDiv.dataset.questionId);
            });
        });

        document.querySelectorAll('.blank-select').forEach(select => {
            select.addEventListener('change', function () {
                const qDiv = this.closest('.q-item');

                if (qDiv?.dataset.questionId) checkComplexAnswered(qDiv.dataset.questionId);
            });
        });

        const submitForm = document.getElementById('submitForm');
        const submitBtn = document.getElementById('submitBtn');
        const allowEmptyInput = document.getElementById('allowEmptySubmission');

        if (submitForm && submitBtn && allowEmptyInput && !submissionLocked && !isPreviewHomework) {
            const hasQuizQuestions = document.querySelectorAll('.q-item').length > 0;
            submitForm.addEventListener('submit', function (event) {
                allowEmptyInput.value = '0';

                if (hasSubmissionPayload() || hasQuizQuestions) {
                    setSubmitLoadingState(submitBtn);
                    return;
                }

                event.preventDefault();
                notifySubmissionWarning(emptySubmissionMessage);
            });
        }
    });

    document.querySelectorAll('.opt-label input').forEach(input => {
        input.addEventListener('change', function () {
            const name = this.name;
            if (this.type === 'radio') {
                document.querySelectorAll(`input[name="${name}"]`).forEach(i => i.closest('.opt-label').classList.remove('is-selected'));
            }
            if (this.checked) this.closest('.opt-label').classList.add('is-selected');
            else this.closest('.opt-label').classList.remove('is-selected');
        });
    });

    // Speaking questions: the student must listen to the prompt audio to the end before recording.
    document.querySelectorAll('.recorder-wrapper').forEach(function (wrapper) {
        const qid = wrapper.id.replace('recorder_', '');
        const recordButton = document.getElementById('btn_rec_' + qid);
        const card = wrapper.closest('.q-item');
        const promptAudios = card
            ? Array.from(card.querySelectorAll('audio')).filter(function (audio) { return !audio.closest('.recorder-wrapper'); })
            : [];

        if (!recordButton || !promptAudios.length) return;

        const hint = document.createElement('div');
        hint.className = 'listen-first-hint';
        wrapper.appendChild(hint);

        const finishedAudios = new Set();
        const setLocked = function (locked) {
            recordButton.disabled = locked;
            hint.classList.toggle('is-ready', !locked);
            hint.innerHTML = locked
                ? '<i class="fa fa-headphones"></i> Vui lòng nghe hết nội dung trước khi thực hiện ghi âm.'
                : '<i class="fa fa-check-circle"></i> Bạn đã nghe xong, có thể bắt đầu ghi âm.';
        };
        const markFinished = function (audio) {
            finishedAudios.add(audio);

            if (finishedAudios.size >= promptAudios.length) setLocked(false);
        };

        setLocked(true);

        promptAudios.forEach(function (audio) {
            audio.addEventListener('ended', function () { markFinished(audio); });
            audio.addEventListener('error', function () { markFinished(audio); });
        });
    });
</script>

@if($isInlinePreviewHomework)
<script type="module" src="/js/homework/embedded-state.js"></script>
@endif
@endsection
