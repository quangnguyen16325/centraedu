    @if(isset($sections) && count($sections) > 0)
    <div id="examStructureBoard" class="ctr-card ex-section-anchor" style="margin-bottom:18px;border-radius:22px;overflow:hidden;border:1px solid #d9e2ec;box-shadow:var(--ex-shadow-soft)">
        <div class="ex-card-head">
            <div>
                <h4><i class="fa fa-sitemap" style="color:#2563eb"></i> Chọn phần thi để thêm câu hỏi</h4>
                <div id="examSectionGuide" class="ex-section-guide">
                    <i class="fa fa-info-circle" aria-hidden="true"></i>
                    <span><strong>Tick vào ô trước phần thi bạn muốn thêm câu hỏi.</strong> Mỗi lần chọn một phần thi, rồi bấm “Thêm câu hỏi” hoặc “Nhập từ nguồn có sẵn” ở bên dưới.</span>
                </div>
            </div>
        </div>
        <div style="padding:18px 22px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;background:#f8fbff">
            @foreach($sections as $section)
            @php
                $questionTypes = json_decode($section->question_types_json ?? '[]', true) ?: [];
                $questionTypeText = $formatQuestionTypeNames($questionTypes);
                $bucketText = $section->question_bucket === 'manual' ? 'Tự luận · Chấm tay' : 'Trắc nghiệm · Chấm tự động';
                $skillText = [
                    'listening' => 'Nghe',
                    'reading' => 'Đọc',
                    'writing' => 'Viết',
                    'speaking' => 'Nói',
                    'grammar' => 'Ngữ pháp',
                    'vocabulary' => 'Từ vựng',
                ][$section->skill_code ?? ''] ?? null;
                $defaultInstructions = [
                    'Rút câu hỏi objective từ ngân hàng.',
                    'Section objective mặc định.',
                    'Section manual mặc định.',
                    'Phần objective chấm tự động.',
                    'Phần thi mặc định cho bài tập trắc nghiệm nhanh.',
                    'Ưu tiên câu hỏi cần chấm tay.',
                    'Phần cần giáo viên chấm.',
                ];
                $showInstructions = filled($section->instructions) && !in_array(trim($section->instructions), $defaultInstructions, true);
                $sectionScoreText = rtrim(rtrim(number_format((float) $section->section_score, 2, '.', ''), '0'), '.');
                $sectionAudit = $auditSectionMap->get($section->section_code);
                $sectionStatus = $sectionAudit['status'] ?? 'ok';
                $sectionCurrentCount = $isRandomPerStudent
                    ? (int) ($randomSectionSourceCounts[$section->section_code] ?? ($loadedSectionCounts[$section->section_code] ?? 0))
                    : (int) ($loadedSectionCounts[$section->section_code] ?? 0);
                $sectionRequiredCount = max(0, (int) ($section->question_count ?? 0));
                $sectionIsComplete = $sectionRequiredCount > 0 && $sectionCurrentCount === $sectionRequiredCount;
                $sectionIsExtra = $sectionRequiredCount > 0 && $sectionCurrentCount > $sectionRequiredCount;
                if ($isRandomPerStudent) {
                    $sectionBorderColor = $sectionIsExtra ? '#fca5a5' : (!$sectionIsComplete ? '#fdba74' : '#34d399');
                    $sectionBadgeBg = $sectionIsExtra ? '#fef2f2' : (!$sectionIsComplete ? '#fff7ed' : '#ecfdf5');
                    $sectionBadgeColor = $sectionIsExtra ? '#be123c' : (!$sectionIsComplete ? '#b45309' : '#047857');
                } else {
                    $sectionBorderColor = $sectionStatus === 'missing' ? '#fdba74' : ($sectionStatus === 'extra' ? '#fca5a5' : '#dbeafe');
                    $sectionBadgeBg = $sectionStatus === 'missing' ? '#fff7ed' : ($sectionStatus === 'extra' ? '#fef2f2' : '#eff6ff');
                    $sectionBadgeColor = $sectionStatus === 'missing' ? '#b45309' : ($sectionStatus === 'extra' ? '#be123c' : '#1d4ed8');
                }
                $sectionIssueColor = $sectionStatus === 'extra' ? '#be123c' : '#b45309';
            @endphp
            <div class="ex-section-card" data-section-card data-section-code="{{ $section->section_code }}"
                data-section-name="{{ $section->section_name }}"
                data-section-bucket="{{ $section->question_bucket }}"
                data-section-types="{{ e($questionTypeText) }}"
                onclick="selectTargetSectionFromCard(this)"
                style="background:#fff;border:1px solid {{ $sectionBorderColor }};border-radius:18px;padding:16px 18px">
                <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;margin-bottom:10px">
                    <div style="display:flex;gap:12px;align-items:flex-start">
                        <input type="checkbox" class="ex-section-choice" name="exam_target_section" value="{{ $section->section_code }}" aria-label="Chọn {{ $section->section_name }}" aria-describedby="examSectionGuide" onclick="event.stopPropagation()" onchange="this.checked ? selectTargetSectionFromCard(this.closest('[data-section-card]')) : clearTargetSection()">
                        <div>
                            <div style="font-size:14px;font-weight:800;color:#0f172a">{{ $section->section_name }}</div>
                            <div style="font-size:11px;color:#64748b;margin-top:4px">
                                {{ $skillText ? $skillText . ' · ' : '' }}{{ $bucketText }}
                            </div>
                        </div>
                    </div>
                    <span style="font-size:11px;font-weight:800;padding:6px 10px;border-radius:999px;background:{{ $sectionBadgeBg }};color:{{ $sectionBadgeColor }}">
                        {{ $sectionCurrentCount }}/{{ $section->question_count }} câu
                    </span>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px">
                    <span style="font-size:11px;padding:5px 9px;border-radius:999px;background:#ecfdf5;color:#166534;font-weight:700">{{ $sectionScoreText }} điểm</span>
                    @if($section->duration_minutes && !$jftWholeExamTimer)
                    <span style="font-size:11px;padding:5px 9px;border-radius:999px;background:#fff7ed;color:#9a3412;font-weight:700">{{ $section->duration_minutes }} phút</span>
                    @endif
                    @if($section->language_code)
                    <span style="font-size:11px;padding:5px 9px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-weight:700">{{ strtoupper($section->language_code) }}</span>
                    @endif
                    @if($section->prompt_language_code && isset($jftPromptLanguages[$section->prompt_language_code]))
                    <span class="jft-prompt-language">Nội dung: {{ $jftPromptLanguages[$section->prompt_language_code] }}</span>
                    @endif

                </div>
                @if(!empty($questionTypes))
                <div style="font-size:11px;color:#64748b;line-height:1.6">
                    <strong style="color:#334155">Loại câu hỏi đã cấu hình:</strong>
                    <div class="ex-section-type-list">
                        @foreach($questionTypes as $questionType)
                        @php $questionTypeCode = strtoupper(trim((string) $questionType)); @endphp
                        <span class="ex-section-type-item">
                            <span class="ex-section-type-check" aria-hidden="true"><i class="fa fa-check"></i></span>
                            <span>{{ $questionTypeDisplayNames[$questionTypeCode] ?? $questionTypeCode }}</span>
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($showInstructions)
                <div style="margin-top:10px;font-size:12px;color:#475569;line-height:1.7">{{ $section->instructions }}</div>
                @endif

                @if(!$isRandomPerStudent && $sectionAudit && !($sectionAudit['is_match'] ?? true))
                <div style="margin-top:10px;font-size:11px;color:{{ $sectionIssueColor }};font-weight:700;line-height:1.7">
                    <i class="fa fa-exclamation-triangle"></i>
                    @if(($sectionAudit['difference'] ?? 0) < 0)
                    Còn thiếu {{ abs((int) ($sectionAudit['difference'] ?? 0)) }} câu.
                    @elseif(($sectionAudit['difference'] ?? 0) > 0)
                    Đang dư {{ abs((int) ($sectionAudit['difference'] ?? 0)) }} câu.
                    @endif
                </div>
                @endif

                @php
                    $sectionMondais = collect($mondais)->where('section_id', $section->id);
                    $formatMondaiPoint = static fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
                    $countableQuestionsForMondai = isset($countableQuestions) ? collect($countableQuestions) : collect($questions ?? []);
                    $mondaiCurrentCounts = $countableQuestionsForMondai
                        ->filter(fn ($question) => !empty($question->mondai_id))
                        ->countBy(fn ($question) => (int) $question->mondai_id);
                    $mondaiPointStats = $countableQuestionsForMondai
                        ->filter(fn ($question) => !empty($question->mondai_id) && (float) ($question->points ?? 0) > 0)
                        ->groupBy('mondai_id')
                        ->map(function ($items) {
                            $points = $items->pluck('points')->map(fn ($point) => (float) $point)->values();

                            return [
                                'min' => (float) ($points->min() ?? 0),
                                'max' => (float) ($points->max() ?? 0),
                            ];
                        });
                    $mondaiPointBreakdowns = $countableQuestionsForMondai
                        ->filter(fn ($question) => !empty($question->mondai_id) && (float) ($question->points ?? 0) > 0)
                        ->groupBy('mondai_id')
                        ->map(function ($items) use ($formatMondaiPoint) {
                            return $items
                                ->groupBy(fn ($question) => $formatMondaiPoint($question->points ?? 0))
                                ->map(function ($pointItems, $pointLabel) {
                                    return [
                                        'point' => (string) $pointLabel,
                                        'count' => $pointItems->count(),
                                    ];
                                })
                                ->sortByDesc(fn ($entry) => (float) $entry['point'])
                                ->values();
                        });
                @endphp
                @if($sectionMondais->isNotEmpty())
                <div class="ex-section-mondais" style="margin-top:12px;border-top:1px dashed #e2e8f0;padding-top:10px" onclick="event.stopPropagation()">
                    <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;margin-bottom:6px">Dạng bài (Mondai):</div>
                    @foreach($sectionMondais as $mondai)
                    @php
                        $pointText = $formatMondaiPoint($mondai->points_per_question) . 'đ';
                        $totalScoreText = $formatMondaiPoint($mondai->total_score ?? 0) . ' điểm';
                        $pointStats = $mondaiPointStats->get($mondai->id);

                        if (($mondai->scoring_mode ?? 'uniform') === 'custom') {
                            if ($pointStats && abs(((float) $pointStats['max']) - ((float) $pointStats['min'])) > 0.0001) {
                                $pointText = $formatMondaiPoint($pointStats['min']) . '-' . $formatMondaiPoint($pointStats['max']) . 'đ';
                            } elseif ($pointStats && (float) $pointStats['max'] > 0) {
                                $pointText = $formatMondaiPoint($pointStats['max']) . 'đ';
                            } else {
                                $pointText = 'Tùy câu';
                            }
                        }
                        $pointBreakdown = $mondaiPointBreakdowns->get($mondai->id, collect());
                        $currentMondaiCount = $isRandomPerStudent
                            ? (int) ($randomMondaiSourceCounts[(int) $mondai->id] ?? ($mondaiCurrentCounts[(int) $mondai->id] ?? 0))
                            : (int) ($mondaiCurrentCounts[(int) $mondai->id] ?? 0);
                        $requiredMondaiCount = max(0, (int) ($mondai->question_count ?? 0));
                        if ($isRandomPerStudent) {
                            $mondaiIsComplete = $requiredMondaiCount > 0 && $currentMondaiCount === $requiredMondaiCount;
                            $mondaiIsExtra = $requiredMondaiCount > 0 && $currentMondaiCount > $requiredMondaiCount;
                            $mondaiBg = $mondaiIsExtra ? '#fef2f2' : ($mondaiIsComplete ? '#ecfdf5' : '#fff7ed');
                            $mondaiBorder = $mondaiIsExtra ? '#fca5a5' : ($mondaiIsComplete ? '#34d399' : '#fdba74');
                            $mondaiHoverBg = $mondaiIsExtra ? '#fee2e2' : ($mondaiIsComplete ? '#d1fae5' : '#ffedd5');
                            $mondaiHoverBorder = $mondaiIsExtra ? '#ef4444' : ($mondaiIsComplete ? '#10b981' : '#fb923c');
                            $mondaiText = $mondaiIsExtra ? '#991b1b' : ($mondaiIsComplete ? '#065f46' : '#9a3412');
                            $mondaiMeta = $mondaiIsExtra ? '#be123c' : ($mondaiIsComplete ? '#047857' : '#b45309');
                            $mondaiIcon = $mondaiIsExtra ? '#dc2626' : ($mondaiIsComplete ? '#059669' : '#ea580c');
                        } else {
                            $mondaiIsComplete = $requiredMondaiCount > 0 && $currentMondaiCount >= $requiredMondaiCount;
                            $mondaiBg = $mondaiIsComplete ? '#ecfdf5' : '#f8fafc';
                            $mondaiBorder = $mondaiIsComplete ? '#34d399' : '#e2e8f0';
                            $mondaiHoverBg = $mondaiIsComplete ? '#d1fae5' : '#eff6ff';
                            $mondaiHoverBorder = $mondaiIsComplete ? '#10b981' : '#93c5fd';
                            $mondaiText = $mondaiIsComplete ? '#065f46' : '#334155';
                            $mondaiMeta = $mondaiIsComplete ? '#047857' : '#64748b';
                            $mondaiIcon = $mondaiIsComplete ? '#059669' : '#2563eb';
                        }
                    @endphp
                    <div class="mondai-item-row"
                        style="padding:6px 10px;border-radius:8px;background:{{ $mondaiBg }};border:1px solid {{ $mondaiBorder }};font-size:12px;color:{{ $mondaiText }};margin-bottom:6px;transition:all 0.2s"
                        onmouseover="this.style.background='{{ $mondaiHoverBg }}';this.style.borderColor='{{ $mondaiHoverBorder }}'"
                        onmouseout="this.style.background='{{ $mondaiBg }}';this.style.borderColor='{{ $mondaiBorder }}'">
                        <div
                            onclick="event.stopPropagation(); selectTargetSection('{{ addslashes($section->section_code) }}', '{{ addslashes($section->section_name) }}', '{{ addslashes($section->question_bucket ?? 'objective') }}', '{{ addslashes($questionTypeText) }}', {{ $mondai->id }})"
                            style="display:flex;justify-content:space-between;align-items:center;cursor:pointer">
                            <span style="font-weight:600"><i class="fa {{ $mondaiIsComplete ? 'fa-check-circle' : 'fa-folder-open-o' }}" style="color:{{ $mondaiIcon }}"></i> {{ $mondai->mondai_name }}</span>
                            <span style="color:{{ $mondaiMeta }};font-size:11px">{{ $currentMondaiCount }}/{{ $mondai->question_count }} câu - {{ $totalScoreText }}</span>
                        </div>
                        @if($pointBreakdown->isNotEmpty())
                        <details style="margin-top:6px" onclick="event.stopPropagation()">
                            <summary style="cursor:pointer;color:#2563eb;font-size:11px;font-weight:700;outline:none">
                                Xem chi tiết điểm từng câu
                            </summary>
                            <div style="margin-top:6px;padding:8px 10px;border-radius:6px;background:#fff;border:1px dashed #93c5fd">
                                @foreach($pointBreakdown as $entry)
                                <div style="display:flex;justify-content:space-between;gap:12px;font-size:11px;color:#475569;padding:2px 0">
                                    <span>{{ $entry['count'] }} câu</span>
                                    <span style="font-weight:700;color:#2563eb">{{ $entry['point'] }}đ</span>
                                </div>
                                @endforeach
                            </div>
                        </details>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif

            </div>
            @endforeach
        </div>
        @if(($fallbackSectionCount ?? 0) > 0)
        <div style="padding:0 22px 18px;font-size:12px;color:#b45309;background:#f8fbff">
            <i class="fa fa-info-circle"></i> Đã tạm gắn {{ $fallbackSectionCount }} câu hỏi vào phần thi phù hợp vì dữ liệu cũ chưa đồng bộ hoàn toàn.
        </div>
        @endif
    </div>
    @endif

