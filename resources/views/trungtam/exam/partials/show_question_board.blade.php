    <div id="examQuestionBoard" class="ctr-card ex-section-anchor">
        <div class="ex-card-head">
            <div>
                <h4><i class="fa fa-list-ol"></i> Danh sách câu hỏi</h4>
                <p>Bấm vào câu hỏi để xem nội dung và đáp án. Danh sách dài có thể cuộn ngay trong khung này.</p>
            </div>
            <span class="ex-counter"><i class="fa fa-check-square-o"></i> {{ $currentQuestionCount }} câu</span>
        </div>

        @if($isRandomPerStudent && $randomSectionSummaries->isNotEmpty())
        <div style="margin-bottom:18px;padding:18px;border:1px solid #cfe1ff;border-radius:20px;background:linear-gradient(180deg,#f8fbff 0%,#ffffff 100%);box-shadow:inset 0 1px 0 rgba(255,255,255,.9)">
            <div style="margin-bottom:16px">
                <div>
                    <div style="font-size:15px;font-weight:800;color:#0f172a">Cấu trúc nguồn câu hỏi theo phần thi</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px">Khối này hiển thị nguồn câu hỏi và số câu để bạn cấu hình trực tiếp cho từng phần thi.</div>
                </div>
            </div>

            <div id="randomSourceUnsavedBar" class="ex-unsaved-bar">
                <i class="fa fa-exclamation-triangle"></i>
                <span>Bạn đang có thay đổi cấu hình nguồn chưa lưu. Hãy bấm <strong>"Lưu cấu hình nguồn"</strong> trước khi thực hiện thao tác khác.</span>
            </div>
            <div id="randomSectionStructureBoard"></div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;margin-top:16px">
                <button type="button" class="ex-btn ex-btn-soft" style="border-color:#bfd7ff;background:#fff;color:#2563eb;font-weight:800" onclick="toggleSettingsPanel(true)">
                    <i class="fa fa-cog"></i> Chỉnh sửa cấu trúc
                </button>
                <button type="button" class="ex-btn ex-btn-primary" onclick="submitRandomSectionStructureBoard()">
                    <i class="fa fa-save"></i> Lưu cấu hình nguồn
                </button>
            </div>
        </div>
        @endif

        @if($currentQuestionCount === 0)
        <div class="ex-empty-state" style="margin-bottom:6px">
            <div class="ex-empty-icon"><i class="fa fa-book"></i></div>
            <strong>Đề thi chưa có câu hỏi nào</strong>
            <span>{{ $isRandomPerStudent ? 'Đề ngẫu nhiên chưa lưu câu cố định. Hãy cấu hình nguồn theo từng phần thi hoặc nhập từ danh mục / nhóm câu để hệ thống sinh đề cho từng học viên.' : 'Hãy thêm câu hỏi mới hoặc nhập nhanh từ ngân hàng, nhóm câu hỏi hay đề thi khác để hoàn thiện bước này.' }}</span>
        </div>
        @endif

        @php
            $questionSequence = 0;
            $loaiLabels = [
                'single' => 'Một đáp án',
                'multiple' => 'Nhiều đáp án',
                'matching' => 'Nối',
                'short_answer' => 'Ngắn',
                'long_answer' => 'Tự luận',
                'CHON_HINH_ANH' => 'Chọn hình ảnh',
                'AUDIO_TRAC_NGHIEM' => 'Audio trắc nghiệm',
                'DOC_DOAN_TRAC_NGHIEM' => 'Đọc đoạn văn',
                'group_header' => 'Nhóm câu hỏi',
                'DIEN_KHYET' => 'Điền khuyết',
                'CHON_TU_DROP' => 'Chọn Từ',
                'KEO_THA' => 'Kéo thả',
                'KEO_THA_CHU' => 'Sắp xếp',
            ];
            $loaiColors = [
                'single' => '#e0e7ff',
                'multiple' => '#dbeafe',
                'matching' => '#fef3c7',
                'short_answer' => '#f0fdf4',
                'long_answer' => '#fce7f3',
                'CHON_HINH_ANH' => '#ecfeff',
                'AUDIO_TRAC_NGHIEM' => '#ede9fe',
                'DOC_DOAN_TRAC_NGHIEM' => '#dbeafe',
                'group_header' => '#eef2ff',
                'DIEN_KHYET' => '#f0fdf4',
                'CHON_TU_DROP' => '#eff6ff',
                'KEO_THA' => '#f5f3ff',
                'KEO_THA_CHU' => '#fff7ed',
            ];
        @endphp

        <div id="addedQuestionList" class="ex-added-list">
        @foreach($topLevelQuestions as $q)
            @php
                $label = $loaiLabels[$q->type] ?? $q->type;
                $color = $loaiColors[$q->type] ?? '#f1f5f9';
                $children = collect($childrenByParent[$q->id] ?? [])->values();
                $questionPayloadEncoded = base64_encode(json_encode($serializeQuestionForEditor($q, $children), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                $qSectionCode = (string) ($q->section_code ?? '');
                $qMondaiCode = $q->mondai_code ?? null;
                $qMondaiName = $q->mondai_name ?? null;
                $hasMondaiGroup = !empty($qMondaiCode) || !empty($qMondaiName);
                $currentMondaiKey = $hasMondaiGroup
                    ? (!empty($q->mondai_id) ? 'id:' . $q->mondai_id : 'name:' . ($qMondaiCode ?: $qMondaiName))
                    : null;
                $previousQuestion = $topLevelQuestions->get($loop->index - 1);
                $nextQuestion = $topLevelQuestions->get($loop->index + 1);
                $previousSectionCode = $previousQuestion ? (string) ($previousQuestion->section_code ?? '') : null;
                $nextSectionCode = $nextQuestion ? (string) ($nextQuestion->section_code ?? '') : null;
                $startsSectionGroup = $sectionDisplayOrderMap->isNotEmpty() && $qSectionCode !== $previousSectionCode;
                $endsSectionGroup = $sectionDisplayOrderMap->isNotEmpty() && $qSectionCode !== $nextSectionCode;
                $sectionNumber = $sectionDisplayOrderMap->get($qSectionCode);
                $sectionNumberLabel = $sectionRomanNumerals[$sectionNumber] ?? $sectionNumber;
                $sectionName = $sectionDisplayNameMap->get($qSectionCode) ?: ($qSectionCode ?: 'Chưa phân phần thi');
                $previousMondaiCode = $previousQuestion ? ($previousQuestion->mondai_code ?? null) : null;
                $previousMondaiName = $previousQuestion ? ($previousQuestion->mondai_name ?? null) : null;
                $nextMondaiCode = $nextQuestion ? ($nextQuestion->mondai_code ?? null) : null;
                $nextMondaiName = $nextQuestion ? ($nextQuestion->mondai_name ?? null) : null;
                $previousMondaiKey = $previousQuestion && (!empty($previousMondaiCode) || !empty($previousMondaiName))
                    ? (!empty($previousQuestion->mondai_id) ? 'id:' . $previousQuestion->mondai_id : 'name:' . ($previousMondaiCode ?: $previousMondaiName))
                    : null;
                $nextMondaiKey = $nextQuestion && (!empty($nextMondaiCode) || !empty($nextMondaiName))
                    ? (!empty($nextQuestion->mondai_id) ? 'id:' . $nextQuestion->mondai_id : 'name:' . ($nextMondaiCode ?: $nextMondaiName))
                    : null;
                $startsMondaiGroup = $hasMondaiGroup && ($currentMondaiKey !== $previousMondaiKey || $qSectionCode !== $previousSectionCode);
                $endsMondaiGroup = $hasMondaiGroup && ($currentMondaiKey !== $nextMondaiKey || $qSectionCode !== $nextSectionCode);
            @endphp

            @if($startsSectionGroup)
            <section class="ex-section-question-group" aria-label="{{ $sectionName }}">
                <div class="ex-section-question-head">
                    @if($sectionNumberLabel)
                    <span class="ex-section-question-number">{{ $sectionNumberLabel }}.</span>
                    @endif
                    <span>{{ $sectionName }}</span>
                </div>
            @endif

            @if($startsMondaiGroup)
            <details class="ex-mondai-group">
                <summary class="ex-mondai-group-head">
                    <div class="ex-mondai-group-pill">{{ $qMondaiName ?: $qMondaiCode ?: 'Mondai' }}</div>
                    <i class="fa fa-chevron-down ex-mondai-group-chevron" aria-hidden="true"></i>
                </summary>
                <div class="ex-mondai-group-body">
                    @if(!empty($q->mondai_instructions ?? null))
                    <div class="ex-mondai-group-text">{!! $renderExamHtml($q->mondai_instructions) !!}</div>
                    @endif
            @endif

            @if($q->type === 'group_header')
            @php
                $groupHeaderMedia = $resolveGroupHeaderMedia($q);
                $groupHeaderTitle = $shouldHideQuestionGroupHeaderName($q) ? '' : $renderExamInlineHtml($q->content);
            @endphp
            <div class="ctr-q ctr-q-group" id="q-{{ $q->id }}">
                <div class="ex-group-head">
                    <div>
                        @if($groupHeaderTitle !== '')
                        <div class="ex-group-title">{!! $groupHeaderTitle !!}</div>
                        @else
                        <div class="ex-group-title">Nhóm câu hỏi</div>
                        @endif
                        <div class="ex-group-meta">
                            <span class="qp-type-badge" style="background:{{ $color }};color:#1e3a8a">{{ $label }}</span>

                            @if(!empty($q->section_name))
                            <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_name }}</span>
                            @elseif(!empty($q->section_code))
                            <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_code }}</span>
                            @endif

                            <span class="qp-type-badge" style="background:#ecfeff;color:#0f766e">{{ $children->count() }} câu con</span>
                        </div>

                        @if($q->explanation)
                        <div class="ex-group-meta" style="margin-top:10px">{!! $renderExamHtml($q->explanation) !!}</div>
                        @endif

                    </div>
                    <div class="ex-question-actions">
                        <button type="button" class="ex-icon-btn ex-icon-btn-delete"
                            onclick="deleteQuestion({{ $q->id }})" title="Xóa cả nhóm câu hỏi">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>

                @if($groupHeaderMedia)
                <div style="margin-top:12px;padding:16px 18px;border-radius:18px;background:linear-gradient(180deg,#faf5ff,#ffffff);border:1px solid #ddd6fe">
                    <div style="font-size:11px;font-weight:800;color:#7c3aed;margin-bottom:10px;text-transform:uppercase">Media nhóm câu hỏi</div>

                    @if($groupHeaderMedia['kind'] === 'audio')
                    <audio controls preload="metadata" style="width:100%">
                        <source src="{{ $groupHeaderMedia['url'] }}">
                    </audio>
                    @elseif($groupHeaderMedia['kind'] === 'video')
                    <video controls preload="metadata" style="display:block;max-width:100%;border-radius:14px;background:#000">
                        <source src="{{ $groupHeaderMedia['url'] }}">
                    </video>
                    @elseif($groupHeaderMedia['kind'] === 'image')
                    <img src="{{ $groupHeaderMedia['url'] }}" alt="Media nhóm câu hỏi" style="display:block;max-width:100%;max-height:260px;object-fit:contain;border-radius:14px;border:1px solid #e9d5ff;background:#fff">
                    @else
                    <a href="{{ $groupHeaderMedia['url'] }}" target="_blank" rel="noopener" class="btn btn-default">
                        <i class="fa fa-paperclip"></i> Mở file đính kèm
                    </a>
                    @endif
                </div>
                @endif

                @if($children->isNotEmpty())
                <div class="ex-group-children">
                    @foreach($children as $child)
                        @php
                            $questionSequence++;
                            $childLabel = $loaiLabels[$child->type] ?? $child->type;
                            $childColor = $loaiColors[$child->type] ?? '#f1f5f9';
                        @endphp
                        <div class="ctr-q ctr-q-child" id="q-{{ $child->id }}">
                            <div class="ex-question-head">
                                <div>
                                    <div class="ex-question-title">
                                        <div class="ex-question-title-main">
                                            <strong>Câu {{ $questionSequence }}.</strong>
                                            <div class="ex-question-title-content">{!! $renderExamInlineHtml($questionDisplayContents[$child->id] ?? $child->content) !!}</div>
                                        </div>
                                        <span class="ex-question-points">({{ $child->points }} điểm)</span>
                                    </div>

                                    <span class="qp-type-badge" style="background:{{ $childColor }};color:#1e3a8a">{{ $childLabel }}</span>
                                    @if(!empty($child->section_name))
                                    <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_name }}</span>
                                    @elseif(!empty($child->section_code))
                                    <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_code }}</span>
                                    @endif

                                </div>
                                <div class="ex-question-actions">
                                    @php
                                        $childPayloadEncoded = base64_encode(json_encode($serializeQuestionForEditor($child), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                                    @endphp
                                    <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $childPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>

                                    <button type="button" class="ex-icon-btn ex-icon-btn-edit" data-question-b64="{{ $childPayloadEncoded }}" onclick="editQuestionFromButton(this)"><i class="fa fa-edit"></i></button>

                                    <button type="button" class="ex-icon-btn ex-icon-btn-delete"
                                        onclick="deleteQuestion({{ $child->id }})"><i class="fa fa-trash"></i></button>
                                </div>
                            </div>

                            @php
                                $supportMedia = $resolveQuestionSupportMedia($child);
                                $supportAudioSrc = $supportMedia['audio'] ?? null;
                                $orderedGroupMedia = json_decode((string) ($child->group_media_files ?? '[]'), true) ?: [];
                                $supportImage = empty($orderedGroupMedia) ? ($supportMedia['image'] ?? null) : null;
                            @endphp
                            @include('trungtam.exam.partials.group_media_files', ['orderedGroupMedia' => $orderedGroupMedia])
                            @if($supportImage || $child->type === 'AUDIO_CHON_TRANH')
                                @php
                                    $shouldRenderAudioSupport = $child->type === 'AUDIO_CHON_TRANH';
                                @endphp
                                <div style="margin-top:12px;margin-bottom:12px;padding:16px 18px;border-radius:18px;background:linear-gradient(180deg,#faf5ff,#ffffff);border:1px solid #ddd6fe">
                                    <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
                                        @if($supportImage)
                                        <div style="flex:0 0 220px;max-width:220px">
                                            <div style="font-size:11px;font-weight:800;color:#9a3412;margin-bottom:8px;text-transform:uppercase">Ảnh minh hoạ</div>
                                            <img src="{{ $supportImage }}" alt="Ảnh minh hoạ câu hỏi" style="display:block;width:100%;max-height:180px;object-fit:contain;border-radius:14px;border:1px solid #fde68a;background:#fff">
                                        </div>
                                        @endif
                                        @if($shouldRenderAudioSupport)
                                        <div style="flex:1;min-width:260px">
                                            <div style="font-size:11px;font-weight:800;color:#1d4ed8;margin-bottom:8px;text-transform:uppercase">Audio nghe</div>
                                            @if($supportAudioSrc)
                                            <audio src="{{ $supportAudioSrc }}" controls preload="metadata" style="width:100%"></audio>
                                            @else
                                            <div style="padding:12px 14px;border-radius:12px;background:#fff7ed;border:1px dashed #fdba74;color:#9a3412;font-size:13px">
                                                <i class="fa fa-exclamation-triangle"></i> Câu này chưa có file audio.
                                            </div>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="qp-container {{ in_array($child->type, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH']) ? "qp-grid" : "" }}" style="margin-top:10px">
                                @if($child->type === 'matching')
                                @php $hasMatchData = $child->answers->contains(fn($a) => !empty($a->match_content)); @endphp
                                @if($child->answers->isEmpty())
                                <div style="padding:12px;background:#fef3c7;border:1px solid #fde047;border-radius:8px;font-size:13px;color:#92400e">
                                    <i class="fa fa-exclamation-triangle"></i> Câu hỏi nối chưa có cặp dữ liệu.
                                </div>
                                @elseif($hasMatchData)
                                <div style="font-size:11px;color:#94a3b8;margin-bottom:6px"><i class="fa fa-link"></i> Các cặp nối đúng:</div>
                                @foreach($child->answers as $a)
                                <div class="qp-match-row">
                                    <div class="qp-match-left">{!! $renderExamHtml($a->content) !!}</div>
                                    <div style="align-self:center;color:#10b981;font-size:16px;padding:0 4px">⇌</div>
                                    <div class="qp-match-right"><i class="fa fa-check-circle" style="font-size:11px;margin-right:4px"></i>{!! $renderExamHtml($a->match_content) !!}</div>
                                </div>
                                @endforeach
                                @endif
                                @elseif($isTextResponseQuestion($child->type))
                                <div class="qp-manual-card">
                                    <div class="qp-manual-head">
                                        <div>
                                            <div class="qp-manual-title">Vùng trả lời của học viên</div>
                                            <div class="qp-manual-desc">Câu này sẽ hiển thị một khung soạn thảo để học viên nhập câu trả lời trực tiếp khi làm bài.</div>
                                        </div>
                                    </div>
                                    <div class="qp-manual-editor">
                                        <div class="qp-manual-editor-toolbar">
                                            <span><i class="fa fa-pencil-square-o"></i> Khung nhập bài</span>
                                            <span>{{ $child->type === 'long_answer' || $child->type === 'TL_DAI' || $child->type === 'DICH_DOAN' ? 'Nội dung dài' : 'Trả lời ngắn' }}</span>
                                        </div>
                                        <div class="qp-manual-editor-body">
                                            <span>Học viên sẽ nhập nội dung vào đây. Nếu cần, hệ thống có thể lưu đáp án mẫu hoặc gợi ý chấm ở phần bên dưới.</span>
                                        </div>
                                    </div>
                                    @if($child->answers->isNotEmpty())
                                    <div class="qp-manual-sample">
                                        <div class="qp-manual-sample-title">Đáp án mẫu / gợi ý chấm</div>
                                        <div class="qp-manual-sample-content">
                                            @foreach($child->answers as $a)
                                            <div @if(!$loop->last) style="margin-bottom:8px" @endif>{!! $renderExamHtml($a->content) !!}</div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @elseif($child->type === 'GHI_AM')
                                @php
                                    $childRecordOptions = $extractQuestionOptions($child);
                                    $childMaxDuration = max(0, (int) ($childRecordOptions['max_duration'] ?? 300));
                                    $childAllowPause = !array_key_exists('allow_pause', $childRecordOptions) || (bool) $childRecordOptions['allow_pause'];
                                    $childAllowRerecord = !array_key_exists('allow_rerecord', $childRecordOptions) || (bool) $childRecordOptions['allow_rerecord'];
                                @endphp
                                <div class="qp-manual-card">
                                    <div class="qp-manual-head">
                                        <div>
                                            <div class="qp-manual-title">Trải nghiệm ghi âm</div>
                                            <div class="qp-manual-desc">Học viên sẽ ghi âm trực tiếp trên giao diện làm bài, nghe lại rồi mới nộp câu trả lời.</div>
                                        </div>
                                    </div>
                                    <div class="qp-manual-chips">
                                        <span class="qp-manual-chip"><i class="fa fa-clock-o"></i> Tối đa {{ $formatManualDuration($childMaxDuration) }}</span>
                                        <span class="qp-manual-chip"><i class="fa fa-pause-circle-o"></i> {{ $childAllowPause ? 'Cho phép dừng' : 'Ghi liền mạch' }}</span>
                                        <span class="qp-manual-chip"><i class="fa fa-refresh"></i> {{ $childAllowRerecord ? 'Cho phép ghi lại' : 'Một lần ghi duy nhất' }}</span>
                                    </div>
                                    <div class="qp-manual-recorder">
                                        <div class="qp-manual-recorder-top">
                                            <div class="qp-manual-recorder-title"><i class="fa fa-microphone"></i> Trình ghi âm của học viên</div>
                                            <div class="qp-manual-recorder-timer">00:00 / {{ $formatManualDuration($childMaxDuration) }}</div>
                                        </div>
                                        <div class="qp-manual-recorder-actions">
                                            <div class="qp-manual-action"><i class="fa fa-circle"></i> Bắt đầu ghi</div>
                                            <div class="qp-manual-action"><i class="fa fa-stop-circle-o"></i> Dừng</div>
                                            <div class="qp-manual-action"><i class="fa fa-repeat"></i> Ghi âm lại</div>
                                        </div>
                                    </div>
                                </div>
                                @elseif($child->type === 'TAI_FILE')
                                <div class="qp-manual-card">
                                    <div class="qp-manual-head">
                                        <div>
                                            <div class="qp-manual-title">Nộp tệp đính kèm</div>
                                            <div class="qp-manual-desc">Câu này dùng vùng tải tệp để học viên gửi bài làm như tài liệu, ảnh hoặc file theo yêu cầu của đề.</div>
                                        </div>
                                    </div>
                                    <div class="qp-manual-upload">
                                        <div class="qp-manual-upload-icon"><i class="fa fa-cloud-upload"></i></div>
                                        <div class="qp-manual-upload-title">Khu vực tải file của học viên</div>
                                        <div class="qp-manual-upload-desc">Học viên sẽ kéo thả hoặc chọn tệp từ thiết bị rồi nộp cùng bài thi.</div>
                                    </div>
                                </div>
                                @else
                                @foreach($getQuestionDisplayAnswers($child) as $answerIndex => $a)
                                <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}">
                                    <div class="qp-icon"><i
                                            class="fa {{ $a->is_correct ? ($child->type === 'multiple' ? 'fa-check-square' : 'fa-check-circle') : ($child->type === 'multiple' ? 'fa-square-o' : 'fa-circle-o') }}"></i>
                                    </div>
                                    <div class="qp-option-label">
                                        <span class="qp-option-prefix">{{ $answerLabel($answerIndex) }}</span>
                                        @if(!empty($a->image))
                                            <img src="{{ $a->image }}" style="display:block;max-width:200px;max-height:150px;border-radius:10px;margin-bottom:8px;border:1px solid #e2e8f0;object-fit:cover">
                                        @endif
                                        {!! $renderExamHtml($a->content) !!}
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>

                            @if($child->explanation)
                            <div style="font-size:11px;color:#64748b;margin-top:10px;padding:8px;background:#f8fafc;border-radius:8px;border-left:3px solid #e2e8f0">
                                <i class="fa fa-lightbulb-o"></i> <strong>Giải thích:</strong> {!! $renderExamHtml($child->explanation) !!}
                            </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
            @elseif($q->type === 'AUDIO_TRAC_NGHIEM')
                @php
                    $audioOptions = json_decode($q->options_json ?? '[]', true) ?: [];
                    $audioSrc = $audioOptions['audio'] ?? null;
                    $audioImage = $audioOptions['image'] ?? null;
                @endphp
                <div class="ctr-q ctr-q-group" id="q-{{ $q->id }}">
                    <div class="ex-group-head">
                        <div>
                            <div class="ex-group-title">
                                <span style="display:inline-flex;align-items:center;gap:8px">
                                    <span style="width:36px;height:36px;border-radius:12px;background:#ede9fe;color:#7c3aed;display:inline-flex;align-items:center;justify-content:center;font-size:15px"><i class="fa fa-headphones"></i></span>
                                    <span>{!! $renderExamInlineHtml($questionDisplayContents[$q->id] ?? $q->content) !!}</span>
                                </span>
                            </div>
                            <div class="ex-group-meta">
                                <span class="qp-type-badge" style="background:{{ $color }};color:#1e3a8a">{{ $label }}</span>

                                @if(!empty($q->section_name))
                                <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_name }}</span>
                                @elseif(!empty($q->section_code))
                                <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_code }}</span>
                                @endif

                                <span class="qp-type-badge" style="background:#eff6ff;color:#2563eb">{{ $children->count() }} câu con</span>
                            </div>

                        </div>
                        <div class="ex-question-actions">
                            <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $questionPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>
                            <button type="button" class="ex-icon-btn ex-icon-btn-edit" data-question-b64="{{ $questionPayloadEncoded }}" onclick="editQuestionFromButton(this)"><i class="fa fa-edit"></i></button>
                            <button type="button" class="ex-icon-btn ex-icon-btn-delete" onclick="deleteQuestion({{ $q->id }})"><i class="fa fa-trash"></i></button>
                        </div>

                    </div>

                    <div style="margin-top:12px;padding:16px 18px;border-radius:18px;background:linear-gradient(180deg,#faf5ff,#ffffff);border:1px solid #ddd6fe">
                        <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
                            @if($audioImage)
                            <div style="flex:0 0 220px;max-width:220px">
                                <div style="font-size:11px;font-weight:800;color:#9a3412;margin-bottom:8px;text-transform:uppercase">Ảnh minh hoạ</div>
                                <img src="{{ $audioImage }}" alt="Ảnh minh hoạ audio" style="display:block;width:100%;max-height:180px;object-fit:contain;border-radius:14px;border:1px solid #fde68a;background:#fff">
                            </div>
                            @endif
                            <div style="flex:1;min-width:260px">
                                <div style="font-size:11px;font-weight:800;color:#1d4ed8;margin-bottom:8px;text-transform:uppercase">Audio nghe</div>
                                @if($audioSrc)
                                <audio src="{{ $audioSrc }}" controls preload="metadata" style="width:100%"></audio>
                                @else
                                <div style="padding:12px 14px;border-radius:12px;background:#fff7ed;border:1px dashed #fdba74;color:#9a3412;font-size:13px">
                                    <i class="fa fa-exclamation-triangle"></i> Câu này chưa có file audio.
                                </div>
                                @endif
                            </div>
                        </div>

                        @if($q->explanation)
                        <div style="margin-top:14px;padding:12px 14px;border-radius:14px;background:#fff;border:1px solid #e9d5ff;color:#5b21b6;font-size:13px;line-height:1.7">
                            <div style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;color:#7c3aed;margin-bottom:6px">
                                Chú thích
                            </div>
                            {!! $renderExamHtml($q->explanation) !!}
                        </div>
                        @endif
                    </div>

                    @if($children->isNotEmpty())
                    <div class="ex-group-children">
                        @foreach($children as $child)
                            @php
                                $questionSequence++;
                                $childLabel = $loaiLabels[$child->type] ?? $child->type;
                                $childColor = $loaiColors[$child->type] ?? '#f1f5f9';
                                $childPayloadEncoded = base64_encode(json_encode($serializeQuestionForEditor($child), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                            @endphp
                            <div class="ctr-q ctr-q-child" id="q-{{ $child->id }}">
                                <div class="ex-question-head">
                                    <div>
                                        <div class="ex-question-title">
                                            <div class="ex-question-title-main">
                                                <strong>Câu {{ $questionSequence }}.</strong>
                                                <div class="ex-question-title-content">{!! $renderExamInlineHtml($questionDisplayContents[$child->id] ?? $child->content) !!}</div>
                                            </div>
                                            <span class="ex-question-points">({{ $child->points }} điểm)</span>
                                        </div>

                                        <span class="qp-type-badge" style="background:{{ $childColor }};color:#1e3a8a">{{ $childLabel }}</span>
                                        @if(!empty($child->section_name))
                                        <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_name }}</span>
                                        @elseif(!empty($child->section_code))
                                        <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_code }}</span>
                                        @endif

                                    </div>
                                    <div class="ex-question-actions">
                                        <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $childPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>
                                        <button type="button" class="ex-icon-btn ex-icon-btn-delete" onclick="deleteQuestion({{ $child->id }})"><i class="fa fa-trash"></i></button>
                                    </div>
                                </div>

                                <div class="qp-container {{ in_array($child->type, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH']) ? "qp-grid" : "" }}" style="margin-top:10px">
                                    @foreach($getQuestionDisplayAnswers($child) as $answerIndex => $a)
                                    <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}">
                                        <div class="qp-icon"><i class="fa {{ $a->is_correct ? ($child->type === 'multiple' ? 'fa-check-square' : 'fa-check-circle') : ($child->type === 'multiple' ? 'fa-square-o' : 'fa-circle-o') }}"></i></div>
                                        <div class="qp-option-label">
                                            <span class="qp-option-prefix">{{ $answerLabel($answerIndex) }}</span>
                                            @if(!empty($a->image))
                                                <img src="{{ $a->image }}" style="display:block;max-width:200px;max-height:150px;border-radius:10px;margin-bottom:8px;border:1px solid #e2e8f0;object-fit:cover">
                                            @endif
                                            {!! $renderExamHtml($a->content) !!}
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                @if($child->explanation)
                                <div style="margin-top:12px;padding:10px 12px;border-radius:12px;background:#f8fafc;border-left:3px solid #cbd5e1;color:#475569;font-size:12px;line-height:1.7">
                                    <i class="fa fa-lightbulb-o"></i> <strong>Chú thích:</strong> {!! $renderExamHtml($child->explanation) !!}
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            @elseif($q->type === 'DOC_DOAN_TRAC_NGHIEM')
                <div class="ctr-q ctr-q-group" id="q-{{ $q->id }}">
                    <div class="ex-group-head">
                        <div>
                            <div class="ex-group-title">
                                <span style="display:inline-flex;align-items:center;gap:8px">
                                    <span style="width:36px;height:36px;border-radius:12px;background:#dbeafe;color:#2563eb;display:inline-flex;align-items:center;justify-content:center;font-size:15px"><i class="fa fa-book"></i></span>
                                    <span>{!! $renderExamInlineHtml($questionDisplayContents[$q->id] ?? $q->content) !!}</span>
                                </span>
                            </div>
                            <div class="ex-group-meta">
                                <span class="qp-type-badge" style="background:{{ $color }};color:#1e3a8a">{{ $label }}</span>

                                @if(!empty($q->section_name))
                                <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_name }}</span>
                                @elseif(!empty($q->section_code))
                                <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_code }}</span>
                                @endif

                                <span class="qp-type-badge" style="background:#dbeafe;color:#1d4ed8">{{ $children->count() }} câu con</span>
                            </div>

                            @if($q->explanation)
                            <div class="ex-group-meta" style="margin-top:10px">{!! $renderExamHtml($q->explanation) !!}</div>
                            @endif
                        </div>
                        <div class="ex-question-actions">
                            <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $questionPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>
                            <button type="button" class="ex-icon-btn ex-icon-btn-edit" data-question-b64="{{ $questionPayloadEncoded }}" onclick="editQuestionFromButton(this)"><i class="fa fa-edit"></i></button>
                            <button type="button" class="ex-icon-btn ex-icon-btn-delete" onclick="deleteQuestion({{ $q->id }})"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>

                    <div style="margin-top:12px;padding:18px 20px;border-radius:18px;background:linear-gradient(180deg,#eff6ff,#ffffff);border:1px solid #bfdbfe">
                        <div style="font-size:11px;font-weight:800;color:#1d4ed8;margin-bottom:10px;text-transform:uppercase">Đoạn văn chung</div>
                        <div style="font-size:14px;line-height:1.8;color:#1e293b">{!! $renderExamHtml($questionDisplayContents[$q->id] ?? $q->content) !!}</div>
                    </div>

                    @if($children->isNotEmpty())
                    <div class="ex-group-children">
                        @foreach($children as $child)
                            @php
                                $questionSequence++;
                                $childLabel = $loaiLabels[$child->type] ?? $child->type;
                                $childColor = $loaiColors[$child->type] ?? '#f1f5f9';
                                $childPayloadEncoded = base64_encode(json_encode($serializeQuestionForEditor($child), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                            @endphp
                            <div class="ctr-q ctr-q-child" id="q-{{ $child->id }}">
                                <div class="ex-question-head">
                                    <div>
                                        <div class="ex-question-title">
                                            <div class="ex-question-title-main">
                                                <strong>Câu {{ $questionSequence }}.</strong>
                                                <div class="ex-question-title-content">{!! $renderExamInlineHtml($questionDisplayContents[$child->id] ?? $child->content) !!}</div>
                                            </div>
                                            <span class="ex-question-points">({{ $child->points }} điểm)</span>
                                        </div>

                                        <span class="qp-type-badge" style="background:{{ $childColor }};color:#1e3a8a">{{ $childLabel }}</span>
                                        @if(!empty($child->section_name))
                                        <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_name }}</span>
                                        @elseif(!empty($child->section_code))
                                        <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $child->section_code }}</span>
                                        @endif

                                    </div>
                                    <div class="ex-question-actions">
                                        <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $childPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>
                                        <button type="button" class="ex-icon-btn ex-icon-btn-delete" onclick="deleteQuestion({{ $child->id }})"><i class="fa fa-trash"></i></button>
                                    </div>
                                </div>

                                <div class="qp-container {{ in_array($child->type, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH']) ? "qp-grid" : "" }}" style="margin-top:10px">
                                    @foreach($getQuestionDisplayAnswers($child) as $answerIndex => $a)
                                    <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}">
                                        <div class="qp-icon"><i class="fa {{ $a->is_correct ? ($child->type === 'multiple' ? 'fa-check-square' : 'fa-check-circle') : ($child->type === 'multiple' ? 'fa-square-o' : 'fa-circle-o') }}"></i></div>
                                        <div class="qp-option-label">
                                            <span class="qp-option-prefix">{{ $answerLabel($answerIndex) }}</span>
                                            @if(!empty($a->image))
                                                <img src="{{ $a->image }}" style="display:block;max-width:200px;max-height:150px;border-radius:10px;margin-bottom:8px;border:1px solid #e2e8f0;object-fit:cover">
                                            @endif
                                            {!! $renderExamHtml($a->content) !!}
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            @else
                @php $questionSequence++; @endphp
                <div class="ctr-q" id="q-{{ $q->id }}">
                    <div class="ex-question-head">
                        <div>
                            <div class="ex-question-title">
                                <div class="ex-question-title-main">
                                    <strong>Câu {{ $questionSequence }}.</strong>
                                    <div class="ex-question-title-content">{!! $renderExamInlineHtml($questionDisplayContents[$q->id] ?? $q->content) !!}</div>
                                </div>
                                <span class="ex-question-points">({{ $q->points }} điểm)</span>
                            </div>

                            <span class="qp-type-badge" style="background:{{ $color }};color:#1e3a8a">{{ $label }}</span>
                            @if(!empty($q->section_name))
                            <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_name }}</span>
                            @elseif(!empty($q->section_code))
                            <span class="qp-type-badge" style="background:#eff6ff;color:#1d4ed8">{{ $q->section_code }}</span>
                            @endif

                        </div>
                        <div class="ex-question-actions">
                            <button type="button" class="ex-icon-btn ex-icon-btn-preview" data-question-b64="{{ $questionPayloadEncoded }}" onclick="previewQuestionFromButton(this)"><i class="fa fa-eye"></i></button>

                            <button type="button" class="ex-icon-btn ex-icon-btn-edit" data-question-b64="{{ $questionPayloadEncoded }}" onclick="editQuestionFromButton(this)"><i class="fa fa-edit"></i></button>

                            <button type="button" class="ex-icon-btn ex-icon-btn-delete"
                                onclick="deleteQuestion({{ $q->id }})"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>

                    @php
                        $supportMedia = $resolveQuestionSupportMedia($q);
                        $supportAudioSrc = $supportMedia['audio'] ?? null;
                        $orderedGroupMedia = json_decode((string) ($q->group_media_files ?? '[]'), true) ?: [];
                        $supportImage = empty($orderedGroupMedia) ? ($supportMedia['image'] ?? null) : null;
                    @endphp
                    @include('trungtam.exam.partials.group_media_files', ['orderedGroupMedia' => $orderedGroupMedia])
                    @if($supportImage || $q->type === 'AUDIO_CHON_TRANH')
                        @php
                            $shouldRenderAudioSupport = $q->type === 'AUDIO_CHON_TRANH';
                        @endphp
                        <div style="margin-top:12px;margin-bottom:12px;padding:16px 18px;border-radius:18px;background:linear-gradient(180deg,#faf5ff,#ffffff);border:1px solid #ddd6fe">
                            <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start">
                                @if($supportImage)
                                <div style="flex:0 0 220px;max-width:220px">
                                    <div style="font-size:11px;font-weight:800;color:#9a3412;margin-bottom:8px;text-transform:uppercase">Ảnh minh hoạ</div>
                                    <img src="{{ $supportImage }}" alt="Ảnh minh hoạ câu hỏi" style="display:block;width:100%;max-height:180px;object-fit:contain;border-radius:14px;border:1px solid #fde68a;background:#fff">
                                </div>
                                @endif
                                @if($shouldRenderAudioSupport)
                                <div style="flex:1;min-width:260px">
                                    <div style="font-size:11px;font-weight:800;color:#1d4ed8;margin-bottom:8px;text-transform:uppercase">Audio nghe</div>
                                    @if($supportAudioSrc)
                                    <audio src="{{ $supportAudioSrc }}" controls preload="metadata" style="width:100%"></audio>
                                    @else
                                    <div style="padding:12px 14px;border-radius:12px;background:#fff7ed;border:1px dashed #fdba74;color:#9a3412;font-size:13px">
                                        <i class="fa fa-exclamation-triangle"></i> Câu này chưa có file audio.
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="qp-container {{ in_array($q->type, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH']) ? "qp-grid" : "" }}" style="margin-top:10px">
                        @if($q->type === 'matching')
                        @php $hasMatchData = $q->answers->contains(fn($a) => !empty($a->match_content)); @endphp
                        @if($q->answers->isEmpty())
                        <div style="padding:12px;background:#fef3c7;border:1px solid #fde047;border-radius:8px;font-size:13px;color:#92400e">
                            <i class="fa fa-exclamation-triangle"></i> Câu hỏi nối chưa có cặp dữ liệu.
                        </div>
                        @elseif($hasMatchData)
                        <div style="font-size:11px;color:#94a3b8;margin-bottom:6px"><i class="fa fa-link"></i> Các cặp nối đúng:</div>
                        @foreach($q->answers as $a)
                        <div class="qp-match-row">
                            <div class="qp-match-left">{!! $renderExamHtml($a->content) !!}</div>
                            <div style="align-self:center;color:#10b981;font-size:16px;padding:0 4px">⇌</div>
                            <div class="qp-match-right"><i class="fa fa-check-circle" style="font-size:11px;margin-right:4px"></i>{!! $renderExamHtml($a->match_content) !!}</div>
                        </div>
                        @endforeach
                        @endif
                        @elseif($isTextResponseQuestion($q->type))
                        <div class="qp-manual-card">
                            <div class="qp-manual-head">
                                <div>
                                    <div class="qp-manual-title">Vùng trả lời của học viên</div>
                                    <div class="qp-manual-desc">Câu này sẽ hiển thị một khung soạn thảo để học viên nhập câu trả lời trực tiếp khi làm bài.</div>
                                </div>
                            </div>
                            <div class="qp-manual-editor">
                                <div class="qp-manual-editor-toolbar">
                                    <span><i class="fa fa-pencil-square-o"></i> Khung nhập bài</span>
                                    <span>{{ $q->type === 'long_answer' || $q->type === 'TL_DAI' || $q->type === 'DICH_DOAN' ? 'Nội dung dài' : 'Trả lời ngắn' }}</span>
                                </div>
                                <div class="qp-manual-editor-body">
                                    <span>Học viên sẽ nhập nội dung vào đây. Nếu cần, hệ thống có thể lưu đáp án mẫu hoặc gợi ý chấm ở phần bên dưới.</span>
                                </div>
                            </div>
                            @if($q->answers->isNotEmpty())
                            <div class="qp-manual-sample">
                                <div class="qp-manual-sample-title">Đáp án mẫu / gợi ý chấm</div>
                                <div class="qp-manual-sample-content">
                                    @foreach($q->answers as $a)
                                    <div @if(!$loop->last) style="margin-bottom:8px" @endif>{!! $renderExamHtml($a->content) !!}</div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                        @elseif($q->type === 'GHI_AM')
                        @php
                            $recordOptions = $extractQuestionOptions($q);
                            $maxDuration = max(0, (int) ($recordOptions['max_duration'] ?? 300));
                            $allowPause = !array_key_exists('allow_pause', $recordOptions) || (bool) $recordOptions['allow_pause'];
                            $allowRerecord = !array_key_exists('allow_rerecord', $recordOptions) || (bool) $recordOptions['allow_rerecord'];
                        @endphp
                        <div class="qp-manual-card">
                            <div class="qp-manual-head">
                                <div>
                                    <div class="qp-manual-title">Trải nghiệm ghi âm</div>
                                    <div class="qp-manual-desc">Học viên sẽ ghi âm trực tiếp trên giao diện làm bài, nghe lại rồi mới nộp câu trả lời.</div>
                                </div>
                            </div>
                            <div class="qp-manual-chips">
                                <span class="qp-manual-chip"><i class="fa fa-clock-o"></i> Tối đa {{ $formatManualDuration($maxDuration) }}</span>
                                <span class="qp-manual-chip"><i class="fa fa-pause-circle-o"></i> {{ $allowPause ? 'Cho phép dừng' : 'Ghi liền mạch' }}</span>
                                <span class="qp-manual-chip"><i class="fa fa-refresh"></i> {{ $allowRerecord ? 'Cho phép ghi lại' : 'Một lần ghi duy nhất' }}</span>
                            </div>
                            <div class="qp-manual-recorder">
                                <div class="qp-manual-recorder-top">
                                    <div class="qp-manual-recorder-title"><i class="fa fa-microphone"></i> Trình ghi âm của học viên</div>
                                    <div class="qp-manual-recorder-timer">00:00 / {{ $formatManualDuration($maxDuration) }}</div>
                                </div>
                                <div class="qp-manual-recorder-actions">
                                    <div class="qp-manual-action"><i class="fa fa-circle"></i> Bắt đầu ghi</div>
                                    <div class="qp-manual-action"><i class="fa fa-stop-circle-o"></i> Dừng</div>
                                    <div class="qp-manual-action"><i class="fa fa-repeat"></i> Ghi âm lại</div>
                                </div>
                            </div>
                        </div>
                        @elseif($q->type === 'TAI_FILE')
                        <div class="qp-manual-card">
                            <div class="qp-manual-head">
                                <div>
                                    <div class="qp-manual-title">Nộp tệp đính kèm</div>
                                    <div class="qp-manual-desc">Câu này dùng vùng tải tệp để học viên gửi bài làm như tài liệu, ảnh hoặc file theo yêu cầu của đề.</div>
                                </div>
                            </div>
                            <div class="qp-manual-upload">
                                <div class="qp-manual-upload-icon"><i class="fa fa-cloud-upload"></i></div>
                                <div class="qp-manual-upload-title">Khu vực tải file của học viên</div>
                                <div class="qp-manual-upload-desc">Học viên sẽ kéo thả hoặc chọn tệp từ thiết bị rồi nộp cùng bài thi.</div>
                            </div>
                        </div>
                        @else
                        @foreach($getQuestionDisplayAnswers($q) as $answerIndex => $a)
                        <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}">
                            <div class="qp-icon"><i
                                    class="fa {{ $a->is_correct ? ($q->type === 'multiple' ? 'fa-check-square' : 'fa-check-circle') : ($q->type === 'multiple' ? 'fa-square-o' : 'fa-circle-o') }}"></i>
                            </div>
                            <div class="qp-option-label">
                                <span class="qp-option-prefix">{{ $answerLabel($answerIndex) }}</span>
                                @if(!empty($a->image))
                                    <img src="{{ $a->image }}" style="display:block;max-width:200px;max-height:150px;border-radius:10px;margin-bottom:8px;border:1px solid #e2e8f0;object-fit:cover">
                                @endif
                                {!! $renderExamHtml($a->content) !!}
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>

                    @if($q->explanation)
                    <div style="font-size:11px;color:#64748b;margin-top:10px;padding:8px;background:#f8fafc;border-radius:8px;border-left:3px solid #e2e8f0">
                        <i class="fa fa-lightbulb-o"></i> <strong>Giải thích:</strong> {!! $renderExamHtml($q->explanation) !!}
                    </div>
                    @endif

                </div>
            @endif

            @if($endsMondaiGroup)
                </div>
            </details>
            @endif
            @if($endsSectionGroup)
            </section>
            @endif
        @endforeach
        </div>
    </div>

    <div id="examFinishBoard" class="ex-wizard-actions ex-section-anchor">
        <div class="ex-wizard-summary">
            <strong>Hoàn tất bước 2: Thêm câu hỏi</strong>
            <span id="wizardQuestionSummaryText">
                {{ $currentQuestionCount }}/{{ $totalConfiguredQuestions }} câu đã được thêm vào đề.

                @if($questionStructureIsExact)
                Đề thi đã đủ đúng số câu theo cấu hình hiện tại.
                @elseif($remainingQuestionCount > 0)
                Hiện vẫn còn thiếu {{ $remainingQuestionCount }} câu so với cấu hình.
                @elseif($extraQuestionCount > 0)
                Hiện đang dư {{ $extraQuestionCount }} câu so với cấu hình.
                @else
                Cấu trúc số câu hiện chưa khớp, vui lòng rà soát lại theo cảnh báo phía trên.
                @endif

            </span>
            @if($exam->status === 'draft')
            <span>Các câu hỏi đã thêm được lưu trong bản nháp. Bạn có thể rời đi và mở đề này từ danh sách để soạn tiếp.</span>
            @endif
        </div>
        <div class="ex-wizard-actions-group">
            <button type="button" class="ex-wizard-btn" onclick="goStepBackToSettings()">
                <i class="fa fa-arrow-left"></i> Quay lại
            </button>
            @if($exam->status === 'draft')
            <button type="button" class="ex-wizard-btn" onclick="saveDraftAndExit()">
                <i class="fa fa-floppy-o"></i> Lưu nháp & thoát
            </button>
            @else
            <a href="/admincp/center/thi" class="ex-wizard-btn">
                <i class="fa fa-arrow-left"></i> Về danh sách
            </a>
            @endif
            <button type="button" id="finishQuestionStepButton" class="ex-wizard-btn ex-wizard-btn-primary" onclick="finishQuestionStep()" {{ !$questionStructureIsExact ? 'disabled' : '' }}>
                <i class="fa fa-floppy-o"></i> Hoàn thành
            </button>
        </div>
    </div>

    @include('trungtam.partials.question_modal')

    <x-center.confirm-modal
        id="examUnsavedConfirm"
        title="Thay đổi chưa được lưu"
        message="Bạn có thay đổi chưa lưu. Bạn có muốn bỏ các thay đổi này không?"
        confirm-text="Bỏ thay đổi"
        cancel-text="Tiếp tục chỉnh sửa"
        type="warning"
    />

    <x-center.confirm-modal
        id="examActionConfirm"
        title="Xác nhận thao tác"
        message="Bạn có muốn tiếp tục thao tác này không?"
        confirm-text="Xác nhận"
        cancel-text="Đóng"
        type="warning"
    />

    <div class="modal fade" id="m-manageStudents" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 10px 40px rgba(0,0,0,0.2)">
                <div class="modal-header"
                    style="background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border-radius:16px 16px 0 0">
                    <button type="button" class="close" data-dismiss="modal"
                        style="color:#fff;opacity:1">&times;</button>
                    <h4 class="modal-title" style="font-weight:700" id="ssModalTitle">Quản lý sinh viên suất thi</h4>
                </div>
                <div class="modal-body" style="padding:20px">
                    <input type="hidden" id="manage_session_id">

                    <ul class="nav nav-pills" style="margin-bottom:15px">
                        <li class="active"><a data-toggle="pill" href="#ss-class">Thêm từ lớp</a></li>
                        <li><a data-toggle="pill" href="#ss-import">Nhập Mã SV</a></li>
                    </ul>

                    <div class="tab-content">
                        <div id="ss-class" class="tab-pane fade in active">
                            <div
                                style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                                <span style="font-size:12px;color:#64748b">Chọn sinh viên từ danh sách lớp để gán vào
                                    suất này:</span>
                                <div>
                                    <button class="btn btn-xs btn-default" onclick="selAllClass(true)">Tất cả</button>
                                    <button class="btn btn-xs btn-default" onclick="selAllClass(false)">Bỏ hết</button>
                                </div>
                            </div>
                            <div id="class_student_list"
                                style="max-height:300px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;padding:8px">
                                <p style="text-align:center;padding:20px;color:#94a3b8">Đang tải...</p>
                            </div>
                        </div>
                        <div id="ss-import" class="tab-pane fade">
                            <label style="font-size:12px;color:#64748b">Nhập danh sách Mã sinh viên (Mỗi mã 1
                                dòng):</label>
                            <textarea id="import_masvs" class="form-control" rows="8"
                                placeholder="VD: SV001&#10;SV002&#10;SV003" style="border-radius:10px"></textarea>
                            <button class="btn btn-info btn-sm" style="margin-top:10px;border-radius:8px"
                                onclick="importFromTextarea()">Trích xuất mã SV</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <span id="ssSelectedCount" style="float:left;padding:8px;font-weight:700;color:#7c3aed">0 đã
                        chọn</span>
                    <button type="button" class="btn btn-default" data-dismiss="modal"
                        style="border-radius:10px">Huỷ</button>
                    <button type="button" class="btn btn-primary" onclick="saveSessionStudents()"
                        style="background:#7c3aed;border:none;border-radius:10px;padding:8px 24px">Cập nhật danh
                        sách</button>
                </div>
            </div>
        </div>
    </div>

