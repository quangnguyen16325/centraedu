    <div id="examSettingsBoard" class="ctr-card ex-section-anchor">
        <div class="ex-card-head">
            <div>
                <h4><i class="fa fa-sliders"></i> Thông tin đề thi</h4>
                <p>Xem lại thông tin đã lưu. Bấm Sửa nếu cần điều chỉnh trước khi thêm câu hỏi.</p>
            </div>
            <div class="ex-toolbar">
                <a href="/admincp/center/thi/{{ $exam->id }}/preview-student" target="_blank" rel="noopener" class="ex-btn ex-btn-soft">
                    <i class="fa fa-eye"></i> Xem giao diện học viên
                </a>
                <form action="/admincp/center/thi/{{ $exam->id }}/recalculate" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="ex-btn ex-btn-warning" title="Tính lại điểm câu hỏi theo cấu hình đề đã lưu">
                        <i class="fa fa-refresh"></i> Cập nhật điểm
                    </button>
                </form>
                <button type="button" id="editExamSettingsButton" class="ex-btn ex-btn-primary" onclick="toggleSettingsPanel()" aria-controls="settings_form" aria-expanded="false">
                    <i class="fa fa-pencil"></i> Sửa
                </button>
            </div>
        </div>

        <div id="settings_summary" class="ex-settings-summary">
            <div class="ex-summary-group">
                <div class="ex-summary-heading">
                    <span class="ex-summary-number">01</span>
                    <div><strong>Thông tin đề</strong><small>Thông tin đã lưu khi tạo đề thi</small></div>
                </div>
                <dl class="ex-summary-list">
                    @if(!empty($exam->exam_code))
                    <div class="ex-summary-row"><dt>Mã đề</dt><dd>{{ $exam->exam_code }}</dd></div>
                    @endif
                    <div class="ex-summary-row"><dt>Tên đề</dt><dd>{{ $exam->title }}</dd></div>
                    <div class="ex-summary-row"><dt>Danh mục</dt><dd>{{ $examCategoryText }}</dd></div>
                    <div class="ex-summary-row"><dt>Hình thức</dt><dd>{{ $examModeText }} · {{ $examTypeText }}</dd></div>
                    <div class="ex-summary-row"><dt>Mục đích</dt><dd>{{ $examKindText }}</dd></div>
                    <div class="ex-summary-row"><dt>Trạng thái</dt><dd><span class="ex-summary-status"><i class="fa {{ $statusIcon }}"></i> {{ $statusText }}</span></dd></div>
                    @if(trim((string) ($exam->description ?? '')) !== '')
                    <div class="ex-summary-row"><dt>Mô tả</dt><dd>{{ $exam->description }}</dd></div>
                    @endif
                </dl>
            </div>
            <div class="ex-summary-group">
                <div class="ex-summary-heading">
                    <span class="ex-summary-number">02</span>
                    <div><strong>Cấu trúc & cách làm bài</strong><small>Các giới hạn và cách tính điểm hiện đang áp dụng</small></div>
                </div>
                @php
                    $examConfig = json_decode((string) ($exam->config_json ?? ''), true);
                    $shuffleQuestionsEnabled = is_array($examConfig) && array_key_exists('shuffle_questions', $examConfig)
                        ? !empty($examConfig['shuffle_questions'])
                        : (bool) ($exam->shuffle_questions ?? true);
                    $globalWrong = (is_array($examConfig) && isset($examConfig['wrong_points'])) ? (float)$examConfig['wrong_points'] : 0;
                    $resolvedDefaultCorrectPoints = null;

                    if (is_array($examConfig) && isset($examConfig['correct_points']) && '' !== trim((string)$examConfig['correct_points'])) {
                        $resolvedDefaultCorrectPoints = (float)$examConfig['correct_points'];
                    }

                    if ($resolvedDefaultCorrectPoints === null && !empty($initialEditSections)) {
                        foreach ($initialEditSections as $sec) {
                            if (($sec['question_bucket'] ?? 'objective') !== 'manual') {

                                if (isset($sec['correct_points']) && '' !== trim((string)$sec['correct_points']) && (float)$sec['correct_points'] > 0) {
                                    $resolvedDefaultCorrectPoints = (float)$sec['correct_points'];

                                    break;
                                }

                                $secCount = (int)($sec['question_count'] ?? 0);
                                $secScore = (float)($sec['section_score'] ?? 0);

                                if ($secCount > 0 && $secScore > 0) {
                                    $resolvedDefaultCorrectPoints = round($secScore / $secCount, 2);

                                    break;
                                }
                            }
                        }
                    }

                    if ($resolvedDefaultCorrectPoints === null) {
                        $editMcCount = (int) ($exam->mc_count ?? 0);
                        $editMcScore = (float) ($exam->multiple_choice_score ?? 0);

                        if ($editMcCount > 0 && $editMcScore > 0) {
                            $resolvedDefaultCorrectPoints = round($editMcScore / $editMcCount, 2);
                        } else {
                            $resolvedDefaultCorrectPoints = 1;
                        }
                    }

                    $globalCorrect = $resolvedDefaultCorrectPoints;
                @endphp
                <dl class="ex-summary-list">
                    <div class="ex-summary-row"><dt>Thời gian</dt><dd>{{ $exam->duration_minutes }} phút</dd></div>
                    <div class="ex-summary-row"><dt>Số câu</dt><dd>{{ $exam->mc_count }} trắc nghiệm · {{ $exam->essay_count }} tự luận/chấm tay</dd></div>
                    <div class="ex-summary-row"><dt>Tổng điểm</dt><dd>{{ $exam->total_score }} điểm</dd></div>
                    <div class="ex-summary-row"><dt>Điểm đạt</dt><dd>{{ rtrim(rtrim(number_format((float) ($exam->pass_points ?? (((float) ($exam->total_score ?? 0) * (float) ($exam->pass_score ?? 0)) / 100)), 2, '.', ''), '0'), '.') }} điểm</dd></div>
                    <div class="ex-summary-row"><dt>Điểm đúng / sai</dt><dd>{{ rtrim(rtrim(number_format((float) $globalCorrect, 2, '.', ''), '0'), '.') }} / {{ rtrim(rtrim(number_format((float) $globalWrong, 2, '.', ''), '0'), '.') }} điểm mỗi câu</dd></div>
                    <div class="ex-summary-row"><dt>Thứ tự câu hỏi</dt><dd>{{ $shuffleQuestionsEnabled ? 'Trộn ngẫu nhiên mỗi lượt thi' : 'Giữ nguyên thứ tự' }}</dd></div>
                    <div class="ex-summary-row"><dt>Hiển thị điểm</dt><dd>{{ (int) ($exam->publish_grade ?? 1) === 1 ? 'Ngay sau khi nộp bài' : 'Chờ giáo viên công bố' }}</dd></div>
                    <div class="ex-summary-row"><dt>Số lượt làm</dt><dd>{{ ($exam->exam_kind ?? 'test') === 'mock_test' || empty($exam->max_attempts) ? 'Không giới hạn' : $exam->max_attempts . ' lượt' }}</dd></div>
                    <div class="ex-summary-row"><dt>Quyền truy cập</dt><dd>{{ ($exam->audience_mode ?? 'student_only') === 'guest_allowed' ? 'Công khai' : 'Chỉ học viên đã đăng ký' }}</dd></div>
                </dl>
            </div>
            <div class="ex-summary-progress">
                <div class="ex-progress-top">
                    <strong>Tiến độ thêm câu hỏi</strong>
                    <span id="examStructureProgressText">{{ $currentQuestionCount }}/{{ $totalConfiguredQuestions }} câu · {{ $completionPercent }}%</span>
                </div>
                <div class="ex-progress-bar">
                    <span id="examStructureProgressBar" style="width: {{ $completionPercent }}%"></span>
                </div>
            </div>
        </div>

        <x-center.form-modal
            id="settings_form"
            title="Chỉnh sửa đề thi"
            description="Điều chỉnh thông tin và cấu trúc đề, sau đó bấm Cập nhật các thiết lập."
            icon="fa-pencil"
            size="wide"
            on-close="closeSettingsPanel"
        >
            <form id="examSettingsForm" action="/admincp/center/thi/{{ $exam->id }}/sua" method="POST">@csrf @method('PUT')
                @if(request('embed') === 'program')
                <input type="hidden" name="embed" value="program">
                @if(request('program_exam_new') === '1')
                <input type="hidden" name="program_exam_new" value="1">
                @endif
                @endif
                <input type="hidden" name="sections_json" id="edit_sections_json">
                <div class="ex-settings-form-grid">
                    <div class="ex-setting-group ex-info-settings">
                        <div class="ex-setting-group-head">
                            <span class="ex-setting-group-icon"><i class="fa fa-file-text-o"></i></span>
                            <div>
                                <h5 class="ex-setting-group-title">Thông tin đề</h5>
                                <div class="ex-setting-group-desc">Tên, danh mục và cách hệ thống dựng khung đề.</div>
                            </div>
                        </div>
                        <div class="ex-setting-grid">
                            <div class="form-group ex-setting-col-6">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                    <label style="margin-bottom:0">Tiêu đề đề thi</label>
                                    <span id="edit_title_char_counter" style="font-size:11px;color:#64748b;font-weight:500">Còn lại 255 ký tự</span>
                                </div>
                                <input type="text" name="title" id="edit_title_input" class="form-control" value="{{ $exam->title }}" maxlength="255" required>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Trạng thái làm</label>
                                <select name="doing_status" class="form-control" required>
                                    <option value="lam_truoc" {{ ($exam->doing_status ?? 'lam_truoc') == 'lam_truoc' ? 'selected' : '' }}>Làm trước</option>
                                    <option value="lam_sau" {{ ($exam->doing_status ?? '') == 'lam_sau' ? 'selected' : '' }}>Làm sau</option>
                                    <option value="btvn" {{ ($exam->doing_status ?? '') == 'btvn' ? 'selected' : '' }}>Bài tập về nhà (BTVN)</option>
                                </select>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Mô tả ngắn</label>
                                <input type="text" name="description" class="form-control" value="{{ $exam->description }}">
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Kiểu ra đề</label>
                                <select name="exam_mode" id="edit_exam_mode" class="form-control">
                                    <option value="basic_quiz" {{ ($exam->exam_mode ?? 'standard_exam')=='basic_quiz'?'selected':'' }}>Bài tập trắc nghiệm nhanh</option>
                                    <option value="standard_exam" {{ ($exam->exam_mode ?? 'standard_exam')=='standard_exam'?'selected':'' }}>Đề kiểm tra thông thường</option>
                                    <option value="language_exam" {{ ($exam->exam_mode ?? 'standard_exam')=='language_exam'?'selected':'' }}>Đề thi ngôn ngữ</option>
                                    <option value="advanced_custom" {{ ($exam->exam_mode ?? 'standard_exam')=='advanced_custom'?'selected':'' }}>Đề tùy chỉnh nâng cao</option>
                                </select>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Cách dựng cấu trúc</label>
                                <select name="structure_mode" id="edit_structure_mode" class="form-control">
                                    <option value="template" {{ ($exam->structure_mode ?? 'manual')=='template'?'selected':'' }}>Dùng cấu trúc gợi ý</option>
                                    <option value="manual" {{ ($exam->structure_mode ?? 'manual')=='manual'?'selected':'' }}>Tự cấu hình thủ công</option>
                                </select>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Dạng đề</label>
                                <select name="exam_type" id="edit_exam_type" class="form-control">
                                    <option value="multiple_choice" {{ $exam->exam_type=='multiple_choice'?'selected':'' }}>Trắc nghiệm</option>
                                    <option value="mixed" {{ $exam->exam_type=='mixed'?'selected':'' }}>TN + Tự luận</option>
                                    <option value="essay" {{ $exam->exam_type=='essay'?'selected':'' }}>Tự luận</option>
                                </select>
                                <div id="edit_examTypeLockNote" style="display:none; align-items:center; gap:8px; margin-top:6px; padding:8px 12px; border-radius:10px; background:#fef3c7; border:1px solid #fcd34d; font-size:11px; color:#92400e; font-weight:600; line-height:1.5;">
                                    <i class="fa fa-lock"></i>
                                    <span>Dạng đề được xác định tự động từ cấu trúc chuẩn ngôn ngữ. Chuyển khung đề sang "Tùy chỉnh" nếu muốn thay đổi.</span>
                                </div>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Loại bài thi (Thực hành / Kiểm tra / Thi thử)</label>
                                <select name="exam_kind" id="edit_exam_kind" class="form-control">
                                    <option value="test" {{ ($exam->exam_kind ?? 'test')=='test'?'selected':'' }}>Kiểm tra</option>
                                    <option value="practice" {{ ($exam->exam_kind ?? 'test')=='practice'?'selected':'' }}>Thực hành</option>
                                    <option value="mock_test" {{ ($exam->exam_kind ?? 'test')=='mock_test'?'selected':'' }}>Thi thử - test kiến thức</option>
                                </select>
                            </div>
                            <div class="form-group ex-setting-col-12">
                                <label>Hình thức làm bài</label>
                                @php
                                    $examConfig = json_decode((string) ($exam->config_json ?? ''), true);
                                    $editPracticeMode = is_array($examConfig) && !empty($examConfig['public_practice_mode'])
                                        ? $examConfig['public_practice_mode']
                                        : 'flexible_parts';
                                    $editPracticeMode = old('public_practice_mode', $editPracticeMode);
                                @endphp
                                <div class="ex-choice-grid">
                                    <label class="ex-choice-card">
                                        <input type="radio" name="public_practice_mode" value="strict_full" {{ $editPracticeMode === 'strict_full' ? 'checked' : '' }}>
                                        <div>
                                            <strong>Chỉ thi toàn bộ đề</strong>
                                        </div>
                                    </label>
                                    <label class="ex-choice-card">
                                        <input type="radio" name="public_practice_mode" value="flexible_parts" {{ $editPracticeMode === 'flexible_parts' ? 'checked' : '' }}>
                                        <div>
                                            <strong>Cho phép thi từng phần</strong>
                                        </div>
                                    </label>
                                </div>
                                <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Học viên làm cả đề hoặc được chọn từng phần, tùy lựa chọn ở trên.</div>
                            </div>
                            <div class="form-group ex-setting-col-6">
                                <label>Quyền truy cập</label>
                                <select name="audience_mode" id="edit_audience_mode" class="form-control">
                                    <option value="student_only" {{ ($exam->audience_mode ?? 'student_only') == 'student_only' ? 'selected' : '' }}>Chỉ học viên đã đăng ký</option>
                                    <option value="guest_allowed" {{ ($exam->audience_mode ?? '') == 'guest_allowed' ? 'selected' : '' }}>Công khai, cho phép khách tham gia</option>
                                </select>
                                <input type="hidden" name="audience_mode" id="edit_audience_mode_hidden" value="{{ $exam->audience_mode ?? 'student_only' }}">
                                <div id="edit_audience_mode_hint" style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Công khai: khách cần nhập họ tên, SĐT và email trước khi thi.</div>
                            </div>
                            <div class="form-group ex-setting-col-6">
                                <label>Xem đáp án sau khi nộp</label>
                                @php
                                    $editExplanationVisibilityMode = is_array($examConfig) && !empty($examConfig['explanation_visibility_mode'])
                                        ? $examConfig['explanation_visibility_mode']
                                        : 'show';
                                    $editExplanationVisibilityMode = old('explanation_visibility_mode', $editExplanationVisibilityMode);
                                @endphp
                                <select name="explanation_visibility_mode" class="form-control">
                                    <option value="show" {{ $editExplanationVisibilityMode === 'show' ? 'selected' : '' }}>Hiện đáp án và giải thích</option>
                                    <option value="hide" {{ $editExplanationVisibilityMode === 'hide' ? 'selected' : '' }}>Ẩn đáp án và giải thích</option>
                                </select>
                                <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Áp dụng sau khi học viên nộp bài.</div>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Khóa thanh tua audio</label>
                                @php
                                    $editAudioSeekLockEnabled = old(
                                        'audio_seek_lock_enabled',
                                        is_array($examConfig) && array_key_exists('audio_seek_lock_enabled', $examConfig)
                                            ? (int) !empty($examConfig['audio_seek_lock_enabled'])
                                            : 0
                                    );
                                @endphp
                                <select name="audio_seek_lock_enabled" class="form-control">
                                    <option value="1" {{ (string) $editAudioSeekLockEnabled === '1' ? 'selected' : '' }}>Bật khóa tua</option>
                                    <option value="0" {{ (string) $editAudioSeekLockEnabled === '0' ? 'selected' : '' }}>Cho phép tua</option>
                                </select>
                                <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Nếu bật, học viên không thể kéo thanh tua khi nghe phần Listening.</div>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Giới hạn số lượt phát / mỗi audio</label>
                                @php
                                    $editAudioMaxPlays = old(
                                        'audio_max_plays',
                                        is_array($examConfig) && array_key_exists('audio_max_plays', $examConfig)
                                            ? max(0, (int) ($examConfig['audio_max_plays'] ?? 0))
                                            : 0
                                    );
                                @endphp
                                <input type="number" name="audio_max_plays" class="form-control" min="0" max="20" value="{{ $editAudioMaxPlays }}">
                                <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Nhập `0` nếu muốn không giới hạn số lượt phát lại.</div>
                            </div>
                        </div>
                    </div>

                    <div id="edit_language_block" class="ex-setting-group" style="display:none">
                        <div class="ex-setting-group-head">
                            <span class="ex-setting-group-icon"><i class="fa fa-language"></i></span>
                            <div>
                                <h5 class="ex-setting-group-title">Khung đề ngôn ngữ</h5>
                                <div class="ex-setting-group-desc">Chọn ngôn ngữ, framework và profile trình độ để kiểm tra logic khung.</div>
                            </div>
                        </div>
                        <div class="ex-setting-grid">
                            <div class="form-group {{ $exam->framework_code === 'jft_like' ? 'ex-setting-col-3' : 'ex-setting-col-4' }}">
                                <label>Ngôn ngữ thi</label>
                                <select name="language_code" id="edit_language_code" class="form-control">
                                    <option value="">-- Chọn ngôn ngữ --</option>
                                    <option value="en" {{ ($exam->language_code ?? '')=='en'?'selected':'' }}>Tiếng Anh</option>
                                    <option value="ko" {{ ($exam->language_code ?? '')=='ko'?'selected':'' }}>Tiếng Hàn</option>
                                    <option value="ja" {{ ($exam->language_code ?? '')=='ja'?'selected':'' }}>Tiếng Nhật</option>
                                    <option value="zh" {{ ($exam->language_code ?? '')=='zh'?'selected':'' }}>Tiếng Trung</option>
                                </select>
                            </div>
                            <div class="form-group {{ $exam->framework_code === 'jft_like' ? 'ex-setting-col-3' : 'ex-setting-col-4' }}">
                                <label>Khung đề</label>
                                <select name="framework_code" id="edit_framework_code" class="form-control"></select>
                            </div>
                            <div class="form-group {{ $exam->framework_code === 'jft_like' ? 'ex-setting-col-3' : 'ex-setting-col-4' }}">
                                <label>Cấp độ / profile đề</label>
                                <select name="level_code" id="edit_level_code" class="form-control"></select>
                                <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Trường này xác định trình độ của đề và được dùng để kiểm tra logic khung ngôn ngữ trước khi lưu.</div>
                            </div>
                            @if($exam->framework_code === 'jft_like')
                            <div class="form-group ex-setting-col-3">
                                <label for="edit_jft_timing_mode">Cách tính thời gian</label>
                                <select name="jft_timing_mode" id="edit_jft_timing_mode" class="form-control" onchange="updateEditJftTimingMode()">
                                    <option value="sections">Thời gian từng phần</option>
                                    <option value="whole_exam" @selected($jftWholeExamTimer)>Một thời gian cho toàn đề</option>
                                </select>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="ex-setting-group">
                        <div class="ex-setting-group-head">
                            <span class="ex-setting-group-icon"><i class="fa fa-signal"></i></span>
                            <div>
                                <h5 class="ex-setting-group-title">Phân bổ độ khó</h5>
                                <div class="ex-setting-group-desc">Tổng ba mức nên bằng 100% để import/ngẫu nhiên hoạt động nhất quán.</div>
                            </div>
                        </div>
                        <div class="ex-setting-grid">
                            <div class="form-group ex-setting-col-4">
                                <label>Phân bổ Dễ (%)</label>
                                <input type="number" name="pct_easy" class="form-control" value="{{ $exam->pct_easy }}" min="0" max="100">
                            </div>
                            <div class="form-group ex-setting-col-4">
                                <label>Phân bổ Trung bình (%)</label>
                                <input type="number" name="pct_medium" class="form-control" value="{{ $exam->pct_medium }}" min="0" max="100">
                            </div>
                            <div class="form-group ex-setting-col-4">
                                <label>Phân bổ Khó (%)</label>
                                <input type="number" name="pct_hard" class="form-control" value="{{ $exam->pct_hard }}" min="0" max="100">
                            </div>
                        </div>
                    </div>

                    <div class="ex-setting-group">
                        <div class="ex-setting-group-head">
                            <span class="ex-setting-group-icon"><i class="fa fa-calendar-check-o"></i></span>
                            <div>
                                <h5 class="ex-setting-group-title">Truy cập và phát hành</h5>
                                <div class="ex-setting-group-desc">Đợt thi, thời gian công bố, mật khẩu và trạng thái hiển thị với học viên.</div>
                            </div>
                        </div>
                        <div class="ex-setting-grid">
                            <div class="form-group ex-setting-col-3">
                                <label>Đợt thi</label>
                                <select name="category_id" class="form-control">
                                    <option value="">-- Chọn đợt thi --</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (int) ($exam->category_id ?? 0) === (int) $category->id ? 'selected' : '' }}>
                                        {{ $category->ten }}
                                    </option>
                                    @endforeach
                                </select>
                                <small style="display:block;margin-top:6px;color:#64748b">Đề thi sẽ được gom theo đợt này trên trang thi thử.</small>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Mật khẩu truy cập</label>
                                <div style="position:relative">
                                    <input type="password" name="password" id="exam_password_input" class="form-control" style="padding-right:35px" value="{{ $exam->password }}" placeholder="Không dùng để trống">
                                    <i class="fa fa-eye" id="toggle_pass" style="position:absolute; right:12px; top:12px; cursor:pointer; color:#64748b" onclick="togglePassVisibility()"></i>
                                </div>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Thời gian công bố đề</label>
                                <input type="datetime-local" name="start_time" class="form-control" value="{{ is_array($pendingExamTime ?? null) && array_key_exists('start_time', $pendingExamTime) ? ($pendingExamTime['start_time'] ? date('Y-m-d\TH:i', strtotime($pendingExamTime['start_time'])) : '') : ($exam->start_time ? date('Y-m-d\TH:i', strtotime($exam->start_time)) : '') }}">
                                <small style="display:block;margin-top:6px;color:#64748b">Thời điểm học viên bắt đầu nhìn thấy và vào được đề.</small>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Thời gian kết thúc công bố</label>
                                <input type="datetime-local" name="end_time" class="form-control" value="{{ is_array($pendingExamTime ?? null) && array_key_exists('end_time', $pendingExamTime) ? ($pendingExamTime['end_time'] ? date('Y-m-d\TH:i', strtotime($pendingExamTime['end_time'])) : '') : ($exam->end_time ? date('Y-m-d\TH:i', strtotime($exam->end_time)) : '') }}">
                                <small style="display:block;margin-top:6px;color:#64748b">Có thể để trống nếu muốn mở không giới hạn.</small>
                            </div>
                            @if(is_array($pendingExamTime ?? null))
                                <p class="ex-setting-col-12" style="color:#b45309">Thời gian mới đang chờ. Trang Thi thử chỉ cập nhật sau khi bấm Hoàn thành.</p>
                            @endif
                            <div class="form-group ex-setting-col-3">
                                <label>Trộn câu hỏi (True / False)</label>
                                @php
                                    $editShuffleQuestions = old(
                                        'shuffle_questions',
                                        (int) $shuffleQuestionsEnabled
                                    );
                                @endphp
                                <select name="shuffle_questions" id="edit_shuffle_questions" class="form-control">
                                    <option value="1" {{ (string) $editShuffleQuestions === '1' ? 'selected' : '' }}>Có (True - Đảo ngẫu nhiên câu hỏi)</option>
                                    <option value="0" {{ (string) $editShuffleQuestions === '0' ? 'selected' : '' }}>Không (False - Cố định thứ tự đề)</option>
                                </select>
                            </div>
                            <div class="form-group ex-setting-col-3">
                                <label>Trạng thái</label>
                                <select name="status" class="form-control">
                                    <option value="draft" {{ $exam->status == 'draft' ? 'selected':'' }}>Bản nháp</option>
                                    <option value="published" {{ $exam->status == 'published' ? 'selected':'' }}>Phát hành</option>
                                    <option value="closed" {{ $exam->status == 'closed' ? 'selected':'' }}>Kết thúc</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ex-structure-editor">
                    <div class="ex-structure-head">
                        <div>
                            <div class="ex-structure-title"><i class="fa fa-sitemap"></i> Chỉnh cấu trúc phần thi</div>
                            <div class="ex-structure-desc">Các giá trị số câu, điểm và thời lượng sẽ tự đồng bộ từ các phần thi bên dưới để tránh lệch cấu trúc.</div>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <button type="button" class="ex-btn ex-btn-soft" onclick="loadSuggestedEditSections()"><i class="fa fa-magic"></i> Nạp gợi ý</button>
                            <button type="button" class="ex-btn ex-btn-soft" onclick="addEditSectionRow()"><i class="fa fa-plus"></i> Thêm phần thi</button>
                        </div>
                    </div>
                    <div id="edit_structure_badges" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px"></div>
                    <div id="edit_section_empty" style="padding:14px;border-radius:12px;border:1px dashed #cbd5e1;background:#fff;text-align:center;color:#64748b;font-size:13px">
                        Chưa có phần thi nào. Bạn có thể nạp mẫu gợi ý hoặc tự thêm thủ công.
                    </div>
                    <div id="edit_section_list" style="display:flex;flex-direction:column;gap:12px"></div>
                </div>
                <div class="ex-setting-group">
                    <div class="ex-setting-group-head">
                        <span class="ex-setting-group-icon"><i class="fa fa-calculator"></i></span>
                        <div>
                            <h5 class="ex-setting-group-title">Số câu và quỹ điểm</h5>
                            <div class="ex-setting-group-desc">Tổng số câu/điểm được đồng bộ từ từng phần thi phía trên.</div>
                        </div>
                    </div>
                    <div class="ex-score-panel">
                        <div class="ex-score-overview">
                            <div class="ex-score-card">
                                <div class="ex-score-card-head"><i class="fa fa-clock-o"></i> Thời gian làm bài</div>
                                <div class="ex-score-input-line">
                                    <input type="number" name="duration_minutes" class="form-control" value="{{ $exam->duration_minutes }}">
                                    <span class="ex-score-unit">phút</span>
                                </div>
                            </div>
                            <div class="ex-score-card">
                                <div class="ex-score-card-head"><i class="fa fa-list-ol"></i> Số câu hỏi</div>
                                <div class="ex-score-mini-grid">
                                    <div class="ex-score-mini">
                                        <span>Trắc nghiệm</span>
                                        <input type="number" name="mc_count" class="form-control" value="{{ $exam->mc_count }}">
                                    </div>
                                    <div class="ex-score-mini">
                                        <span>Tự luận</span>
                                        <input type="number" name="essay_count" class="form-control" value="{{ $exam->essay_count }}">
                                    </div>
                                </div>
                            </div>
                            <div class="ex-score-card ex-score-card-total">
                                <div class="ex-score-card-head"><i class="fa fa-star"></i> Quỹ điểm</div>
                                <div class="ex-score-mini-grid ex-score-mini-grid-3">
                                    <div class="ex-score-mini">
                                        <span>Điểm TN</span>
                                        <input type="number" step="0.1" name="multiple_choice_score" class="form-control" value="{{ $exam->multiple_choice_score }}">
                                    </div>
                                    <div class="ex-score-mini">
                                        <span>Điểm TL</span>
                                        <input type="number" step="0.1" name="essay_score" id="edit_essay_score" class="form-control" value="{{ $exam->essay_score }}">
                                    </div>
                                    <div class="ex-score-mini">
                                        <span>Tổng điểm</span>
                                        <input type="number" step="0.1" name="total_score" id="edit_total_score" class="form-control" value="{{ $exam->total_score }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ex-score-controls">
                            <div class="ex-setting-grid">
                                <div class="form-group ex-setting-col-3">
                                    <label>Điểm đạt của toàn đề</label>
                                    <input type="number" min="0" step="0.01" name="pass_points" id="edit_pass_points" class="form-control" value="{{ $exam->pass_points ?? round(((float) ($exam->total_score ?? 0) * (float) ($exam->pass_score ?? 0)) / 100, 2) }}">
                                    <div id="edit_pass_threshold_preview" style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">
                                        Tương đương {{ rtrim(rtrim(number_format((((float) ($exam->pass_points ?? round(((float) ($exam->total_score ?? 0) * (float) ($exam->pass_score ?? 0)) / 100, 2))) / max((float) ($exam->total_score ?? 0), 1)) * 100, 2, '.', ''), '0'), '.') }}% của tổng {{ rtrim(rtrim(number_format((float) ($exam->total_score ?? 0), 2, '.', ''), '0'), '.') }} điểm.
                                    </div>
                                    <div id="edit_section_threshold_preview" style="display:none;margin-top:8px;padding:10px 12px;border-radius:12px;background:#f8fafc;color:#475569;font-size:11px;line-height:1.7"></div>
                                </div>
                                <div class="form-group ex-setting-col-3">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                        <label style="margin-bottom:0">Tỷ lệ điểm vượt qua (%)</label>
                                        <span id="edit_pass_score_display" style="font-weight:700;color:#2563eb;font-size:14px">{{ $exam->pass_score ?? 50 }}%</span>
                                    </div>
                                    <input type="range" id="edit_pass_score_slider" min="0" max="100" step="1" value="{{ $exam->pass_score ?? 50 }}" style="width:100%;height:6px;border-radius:4px;accent-color:#2563eb;cursor:pointer;margin-bottom:4px">
                                    <input type="hidden" name="pass_score" id="edit_pass_score" value="{{ $exam->pass_score ?? 50 }}">
                                    <div style="font-size:11px;color:#64748b;margin-top:4px">Kéo để điều chỉnh tỷ lệ % điểm tối thiểu vượt qua bài thi.</div>
                                </div>
                                <div class="form-group ex-setting-col-3">
                                    <label>Công bố điểm</label>
                                    <select name="publish_grade" class="form-control">
                                        <option value="0" {{ $exam->publish_grade==0?'selected':'' }}>Chờ công bố</option>
                                        <option value="1" {{ $exam->publish_grade==1?'selected':'' }}>Hiện ngay</option>
                                    </select>
                                </div>
                                <div class="form-group ex-setting-col-3">
                                    <label>Số lượt thi tối đa</label>
                                    <input type="number" min="0" name="max_attempts" id="edit_max_attempts" class="form-control" value="{{ $exam->max_attempts }}">
                                    <div id="edit_max_attempts_hint" style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Áp dụng cho đề giới hạn số lần làm (nhập 0 để thi không giới hạn ∞).</div>
                                </div>
                                @php
                                    $initialEditCorrectPoints = old('correct_points', $resolvedDefaultCorrectPoints ?? 1);
                                    $initialEditWrongPoints = old('wrong_points', $globalWrong ?? 0);
                                @endphp
                                <div class="form-group ex-setting-col-3">
                                    <label>Điểm câu đúng</label>
                                    <input type="number" min="0" step="0.01" name="correct_points" id="edit_correct_points" class="form-control" value="{{ $initialEditCorrectPoints }}" data-user-touched="{{ old('correct_points') !== null || (is_array($examConfig) && isset($examConfig['correct_points'])) ? '1' : '0' }}" placeholder="Tự động tính">
                                    <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Điểm trên mỗi câu đúng áp dụng toàn bài.</div>
                                </div>
                                <div class="form-group ex-setting-col-3">
                                    <label>Điểm câu sai (trừ)</label>
                                    <input type="number" min="0" step="0.01" name="wrong_points" id="edit_wrong_points" class="form-control" value="{{ $initialEditWrongPoints }}" placeholder="0 = không trừ">
                                    <div style="font-size:11px;color:#64748b;margin-top:6px;line-height:1.6">Điểm trừ trên mỗi câu sai (0 = không trừ).</div>
                                </div>
                                <div id="edit_jlpt_pass_rules_preview" class="ex-jlpt-rules-card ex-setting-col-12" style="display:none"></div>
                            </div>
                        </div>
                    </div>
                    <div id="edit_section_score_summary" style="margin-top:12px;display:flex;flex-direction:column;gap:8px"></div>
                </div>
                <div class="ex-form-footer">
                    <p class="ex-form-footer-meta" style="color:#be123c; display:none" id="edit_score_warning">
                        <i class="fa fa-exclamation-triangle"></i> Lưu ý: Tổng TN + TL đang lệch so với Tổng bài!
                    </p>
                    <p class="ex-form-footer-meta" style="color:#b45309">
                        <i class="fa fa-info-circle"></i> Bạn có thể lưu cấu hình trước, sau đó bổ sung câu hỏi vào các phần thi cho khớp số lượng.
                    </p>
                    <p class="ex-form-footer-meta" id="edit_score_info">
                        <i class="fa fa-info-circle"></i> Quỹ điểm: TN ({{ $exam->multiple_choice_score }}đ) + TL ({{
                        $exam->essay_score }}đ) = {{ $exam->multiple_choice_score + $exam->essay_score }}đ / Bài: {{
                        $exam->total_score }}đ
                    </p>
                    <div class="ex-form-footer-actions">
                        <button type="button" class="ex-btn" onclick="closeSettingsPanel()">Đóng</button>
                        <button type="submit" class="ex-btn ex-btn-primary"><i class="fa fa-save"></i> Cập nhật các thiết lập</button>
                    </div>
                </div>
            </form>
        </x-center.form-modal>
    </div>

