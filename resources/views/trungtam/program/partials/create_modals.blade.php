    <div class="pg-overlay" id="contentModal" aria-hidden="true">
        <div class="pg-modal" role="dialog" aria-modal="true" aria-labelledby="contentModalTitle">
            <div class="pg-modal-head">
                <h4 id="contentModalTitle"><span class="pg-modal-title-icon"><i class="fa fa-plus"></i></span> Thêm nội dung bài học</h4>
                <button type="button" class="pg-modal-close" onclick="closeContentModal()" aria-label="Đóng">&times;</button>
            </div>
            <div class="pg-modal-body">
                <input type="hidden" id="cm_subjIdx"><input type="hidden" id="cm_lessonIdx">
                <div
                    style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">
                    1. Chọn loại nội dung</div>
                <div class="type-grid" id="typeGrid">
                    <div class="type-card" data-type="video" onclick="selectContentType('video')"><span class="ico">🎬</span>Video</div>
                    <div class="type-card" data-type="audio" onclick="selectContentType('audio')"><span class="ico">🔊</span>Audio</div>
                    <div class="type-card" data-type="pdf" onclick="selectContentType('pdf')"><span class="ico">📄</span>File PDF</div>
                    <div class="type-card" data-type="ppt" onclick="selectContentType('ppt')"><span class="ico">📊</span>Slide PPT</div>
                    <div class="type-card" data-type="youtube" onclick="selectContentType('youtube')"><span class="ico">▶️</span>Link Youtube</div>
                    <div class="type-card" data-type="drive" onclick="selectContentType('drive')"><span class="ico">📁</span>Link Drive</div>
                    <div class="type-card" data-type="flashcard" onclick="selectContentType('flashcard')"><span class="ico">🎴</span>Flashcard</div>
                    <div class="type-card" data-type="dialogue" onclick="selectContentType('dialogue')"><span class="ico">💬</span>Mẫu hội thoại</div>
                    <div class="type-card" data-type="vocabulary" onclick="selectContentType('vocabulary')"><span class="ico">📖</span>Từ vựng</div>
                    <div class="type-card" data-type="scorm" onclick="selectContentType('scorm')"><span class="ico">📦</span>SCORM</div>
                    <div class="type-card" data-type="xapi" onclick="selectContentType('xapi')"><span class="ico">🔗</span>xAPI</div>
                    <div class="type-card" data-type="homework_template" onclick="selectContentType('homework_template')"><span class="ico">📋</span>HW Template</div>
                    <div class="type-card" data-type="speaking_prompt" onclick="selectContentType('speaking_prompt')"><span class="ico">🎙️</span>Prompt Luyện Nói</div>
                    <div class="type-card" data-type="ai_prompt" onclick="selectContentType('ai_prompt')"><span class="ico">🤖</span>AI Prompt</div>
                    <div class="type-card" data-type="center_exam" onclick="selectContentType('center_exam')"><span class="ico">📝</span>Bài thi</div>
                    <div class="type-card" data-type="hw" onclick="selectContentType('hw')"><span class="ico">📚</span>BTVN</div>
                </div>

                <div id="contentSource" style="display:none">
                    <div
                        style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">
                        2. Nguồn nội dung</div>
                    <div style="display:flex;gap:10px;margin-bottom:16px">
                        <div class="source-btn" id="btnLibrary" onclick="showSource('library')">📂 Chọn từ kho có sẵn
                        </div>
                        <div class="source-btn" id="btnUpload" onclick="showSource('upload')">⬆️ Upload</div>
                        <div class="source-btn" id="btnCreateHw" onclick="showSource('create_hw')" style="display:none">
                            ✍️ Tạo bài tập</div>
                        <div class="source-btn" id="btnCreateExam" onclick="showSource('create_exam')"
                            style="display:none">✍️ Tạo bài thi</div>
                    </div>
                    <div id="libraryPanel" style="display:none">
                        <x-center.form-select id="librarySelect" name="library_select" :options="[]"
                            placeholder="Chọn từ kho" label="Chọn nội dung từ kho" class="wz-library-select" />
                    </div>
                    <div id="uploadPanel" style="display:none">
                        <div class="wz-form-group"><label>Tên nội dung *</label><input type="text"
                                class="form-control" id="upName" placeholder="Nhập tên nội dung"></div>
                        <div class="wz-form-group"><label>Link URL (tùy chọn)</label><input type="text"
                                class="form-control" id="upUrl" placeholder="https://..."></div>
                        <div class="wz-form-group">
                            <label>Hoặc upload file</label>
                            <input type="file" id="upFile" class="form-control" multiple
                                onchange="handleFileSelect(this)">
                            <div id="uploadFilePreview"
                                style="margin-top:10px; display:flex; flex-direction:column; gap:6px;"></div>
                        </div>
                    </div>

                    <div id="createExamPanel"
                        style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0; height:780px;">
                    </div>

                    <div id="legacyCreateHwPanel"
                        style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0;">
                        <form id="formCreateHw" onsubmit="submitAjaxHw(event)">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">

                            <div
                                style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:18px">
                                <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:10px">Hình thức giao
                                    bài</div>
                                <label
                                    style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;cursor:pointer">
                                    <input type="radio" name="loai_bai_tap" value="file" checked
                                        onchange="syncHomeworkModeUI()">
                                    <span>
                                        <strong>Giao bằng File đính kèm</strong><br>
                                        <span style="font-size:12px;color:#64748b">Học viên nộp nội dung/file bài làm, giáo
                                            viên chấm thủ công.</span>
                                    </span>
                                </label>
                                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer">
                                    <input type="radio" name="loai_bai_tap" value="quiz"
                                        onchange="syncHomeworkModeUI()">
                                    <span>
                                        <strong>Giao dạng Trắc nghiệm trên hệ thống</strong><br>
                                        <span style="font-size:12px;color:#64748b">Cho phép mọi loại câu hỏi, hệ thống sẽ
                                            tự tách phần auto chấm và phần chấm tay.</span>
                                    </span>
                                </label>
                            </div>

                            <div class="form-group"><label style="font-size:13px;font-weight:500">Tên bài tập <span
                                        style="color:#ef4444">*</span></label><input type="text" name="ten"
                                    class="form-control" required style="border-radius:10px"></div>
                            <div class="form-group"><label style="font-size:13px;font-weight:500">Mô tả / Hướng dẫn
                                    chung</label>
                                <textarea name="mo_ta" class="form-control" rows="2" style="border-radius:10px"></textarea>
                            </div>

                            <div id="modeText" class="bt-form-section bt-form-section--dashed">
                                <div class="bt-section-heading">
                                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Bài tập
                                        / Câu hỏi</label>
                                    <button type="button" class="btn btn-sm bt-section-add-btn" onclick="addBtItem()"><i class="fa fa-plus"></i> Thêm nội dung</button>
                                </div>
                                <div id="btItemsContainer"></div>
                            </div>

                            <div id="modeFile" class="bt-form-section bt-form-section--dashed">
                                <div class="bt-section-heading">
                                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Tài liệu
                                        / File đính kèm</label>
                                    <button type="button" class="btn btn-sm bt-section-add-btn" onclick="addBtFile()"><i class="fa fa-plus"></i> Thêm File mới</button>
                                </div>
                                <div id="btFilesContainer"></div>
                            </div>

                            <div id="modeQuiz"
                                style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #fb923c">
                                <div class="bt-quiz-heading">
                                    <label style="font-size:13px;font-weight:600;margin:0;color:#9a3412">Danh sách Câu hỏi
                                        Trắc nghiệm</label>
                                    <div class="bt-quiz-actions">
                                        <button type="button" class="btn bt-quiz-action bt-quiz-action--secondary"
                                            onclick="openQuickAddQuestion()"><i class="fa fa-plus"></i> Tạo trực
                                            tiếp</button>
                                        <button type="button" id="toggleQuestionPickerButton" class="btn bt-quiz-action bt-quiz-action--primary"
                                            aria-controls="questionPicker" aria-expanded="false"
                                            onclick="toggleQuestionPicker()"><i class="fa fa-search"></i> Chọn từ ngân
                                            hàng</button>
                                    </div>
                                </div>
                                <div class="bt-selection-toolbar">
                                    <div class="bt-selection-count" aria-live="polite">
                                        Đã chọn <strong id="btSelectedItemCount">0 mục</strong> · <strong id="btSelectedQuestionCount">0 câu hỏi</strong>
                                        <span class="bt-selection-draft">Chưa lưu</span>
                                    </div>
                                    <div class="bt-selection-tabs" role="tablist" aria-label="Danh sách câu hỏi BTVN">
                                        <button type="button" id="btQuestionBankTab" class="bt-selection-tab" role="tab" aria-controls="btQuestionBankPanel" aria-selected="false" onclick="switchHomeworkQuestionTab('bank')">Ngân hàng câu hỏi</button>
                                        <button type="button" id="btQuestionSelectedTab" class="bt-selection-tab is-active" role="tab" aria-controls="btQuestionSelectedPanel" aria-selected="true" onclick="switchHomeworkQuestionTab('selected')">Đã chọn (0)</button>
                                    </div>
                                </div>
                                <div id="btQuestionSelectedPanel" role="tabpanel" aria-labelledby="btQuestionSelectedTab">
                                    <div id="btSelectedEmpty" class="bt-selection-empty">Chưa có câu hỏi nào. Chọn từ ngân hàng hoặc tạo câu hỏi trực tiếp để bắt đầu.</div>
                                    <div id="btQuestionsContainer"></div>
                                </div>
                                <script type="application/json" id="selectedQuestionsData">[]</script>

                                <div id="btQuestionBankPanel" role="tabpanel" aria-labelledby="btQuestionBankTab" style="display:none">
                                <div id="questionPicker" class="bt-question-picker" style="display:none">
                                    <div class="bt-question-picker__toolbar">
                                        <div class="bt-question-picker__subject">
                                            @php
                                                $questionSubjectOptions = collect($subjects)->map(fn ($subject) => [
                                                    'value' => (string) $subject->id,
                                                    'label' => $subject->ten_monhoc,
                                                ])->all();
                                            @endphp
                                            <x-center.searchable-select
                                                id="search_mon_hoc"
                                                name="search_mon_hoc"
                                                label="Môn học"
                                                placeholder="Tất cả môn học"
                                                search-placeholder="Tìm môn học..."
                                                :options="$questionSubjectOptions"
                                            />
                                        </div>
                                        <x-center.searchable-select
                                            id="qSearchCategory"
                                            name="q_search_category"
                                            label="Danh mục câu hỏi đơn"
                                            :options="[]"
                                            selected=""
                                            placeholder="Tất cả danh mục"
                                            search-placeholder="Tìm danh mục..."
                                            class="bt-question-picker__field"
                                        />
                                        <div class="bt-question-picker__field">
                                            <label for="qSearchTag">Thẻ tag câu hỏi đơn</label>
                                            <input type="text" id="qSearchTag" class="form-control"
                                                placeholder="VD: toeic, reading"
                                                oninput="searchQuestions(document.getElementById('qSearchInput').value)">
                                        </div>
                                        <div class="bt-question-picker__search">
                                            <label for="qSearchInput">Tìm kiếm</label>
                                            <div class="bt-question-picker__search-box">
                                                <i class="fa fa-search" aria-hidden="true"></i>
                                                <input type="text" id="qSearchInput" class="form-control"
                                                    placeholder="Nhập nội dung câu hỏi..." oninput="searchQuestions(this.value)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bt-question-picker__meta">
                                        <div id="qSearchSummary" class="bt-question-picker__summary">
                                            Chọn kiểu câu hỏi để lọc danh sách.
                                        </div>
                                        <div class="bt-question-picker__filters">
                                            <button type="button" id="qFilter_all" class="btn btn-xs"
                                                onclick="setQuestionPickerFilter('all')"
                                                style="border-radius:999px;padding:6px 12px;border:1px solid #fb923c;background:#fff7ed;color:#c2410c;font-weight:700">Tất
                                                cả</button>
                                            <button type="button" id="qFilter_group" class="btn btn-xs"
                                                onclick="setQuestionPickerFilter('group')"
                                                style="border-radius:999px;padding:6px 12px;border:1px solid #e9d5ff;background:#fff;color:#7c3aed;font-weight:700">Câu
                                                hỏi nhóm</button>
                                            <button type="button" id="qFilter_single" class="btn btn-xs"
                                                onclick="setQuestionPickerFilter('single')"
                                                style="border-radius:999px;padding:6px 12px;border:1px solid #bae6fd;background:#fff;color:#0f766e;font-weight:700">Câu
                                                hỏi đơn</button>
                                        </div>
                                    </div>
                                    <div class="bt-question-picker__bulk">
                                        <span id="qBulkSummary" class="bt-question-picker__bulk-summary">Thao tác chỉ áp dụng cho kết quả đang hiển thị.</span>
                                        <div class="bt-question-picker__bulk-actions">
                                            <button type="button" id="qSelectVisible" class="btn bt-question-picker__bulk-button bt-question-picker__bulk-button--select" onclick="selectVisibleHomeworkQuestions(this)" disabled>
                                                <i class="fa fa-check-square-o" aria-hidden="true"></i><span>Chọn tất cả đang hiển thị</span>
                                            </button>
                                            <button type="button" id="qDeselectVisible" class="btn bt-question-picker__bulk-button" onclick="deselectVisibleHomeworkQuestions()" disabled>
                                                <i class="fa fa-times-circle-o" aria-hidden="true"></i><span>Bỏ chọn đang hiển thị</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="qSearchResults" class="bt-question-picker__results"></div>
                                    <div id="qLoadMoreWrap" class="bt-question-picker__load-more-wrap" hidden>
                                        <button type="button" id="qLoadMoreButton" class="btn bt-question-picker__load-more"
                                            onclick="loadMoreHomeworkQuestions()" aria-live="polite">
                                            <i id="qLoadMoreIcon" class="fa fa-arrow-down" aria-hidden="true"></i>
                                            <span id="qLoadMoreLabel">Tải thêm câu hỏi</span>
                                        </button>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div id="scoreConfigPanel"
                                style="background:#eff6ff;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #bfdbfe">
                                <div style="font-size:14px;font-weight:700;color:#1d4ed8;margin-bottom:10px"><i
                                        class="fa fa-calculator"></i> Cấu hình thang điểm & điều kiện đạt</div>
                                <div
                                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#1e3a8a">Tổng số điểm</label>
                                        <input type="number" id="homework_total_score" name="total_score"
                                            class="form-control" value="10" min="0.01" step="0.01"
                                            placeholder="Ví dụ: 10" style="border-radius:8px">
                                    </div>
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#1e3a8a">% đạt</label>
                                        <input type="number" id="homework_pass_percent" name="ti_le_dat"
                                            class="form-control" value="50" min="0" max="100"
                                            step="1" placeholder="Ví dụ: 50" style="border-radius:8px">
                                    </div>
                                </div>
                                <small id="homeworkPassHint"
                                    style="display:block;margin-top:8px;color:#1d4ed8;font-size:11px">
                                    Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.
                                </small>
                            </div>

                            <div id="quizConfigPanel"
                                style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #fed7aa">
                                <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:10px"><i
                                        class="fa fa-sliders"></i> Cấu hình chấm điểm & công bố kết quả</div>
                                <div id="quizConfigSummaryText" style="font-size:12px;color:#9a3412;margin-bottom:12px">
                                    Hệ thống sẽ tự phân loại bài theo số câu trắc nghiệm tự động và số câu cần chấm tay.
                                </div>
                                <div
                                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Tổng số câu hỏi</label>
                                        <input type="number" id="quiz_total_questions" name="total_questions"
                                            class="form-control" value="0" readonly
                                            style="border-radius:8px;background:#fffbeb">
                                    </div>
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số lần làm tối
                                            đa</label>
                                        <input type="number" id="quiz_max_attempts" name="max_attempts"
                                            class="form-control" value="1" min="1" step="1"
                                            placeholder="Ví dụ: 2" style="border-radius:8px">
                                        <small style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                                            Học viên chỉ được làm lại khi điểm tốt nhất hiện tại vẫn chưa đạt mức % pass.
                                        </small>
                                    </div>
                                </div>
                                <div
                                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu trắc nghiệm tự
                                            động</label>
                                        <input type="number" id="quiz_auto_question_count" name="auto_question_count"
                                            class="form-control" value="0" readonly
                                            style="border-radius:8px;background:#fffbeb">
                                    </div>
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần tự
                                            động</label>
                                        <input type="number" id="quiz_auto_score_max" name="auto_score_max"
                                            class="form-control" min="0" step="0.01"
                                            placeholder="Tự động phân bổ" style="border-radius:8px">
                                    </div>
                                </div>
                                <div
                                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu chấm tay</label>
                                        <input type="number" id="quiz_essay_question_count" name="essay_question_count"
                                            class="form-control" value="0" readonly
                                            style="border-radius:8px;background:#fffbeb">
                                    </div>
                                    <div class="form-group" style="margin-bottom:0">
                                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần chấm
                                            tay</label>
                                        <input type="number" id="quiz_essay_score_max" name="essay_score_max"
                                            class="form-control" min="0" step="0.01"
                                            placeholder="Tự động phân bổ" style="border-radius:8px">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom:0">
                                    <label style="font-size:12px;font-weight:600;color:#7c2d12">Công bố kết quả</label>
                                    <select id="quiz_result_publish_mode" name="result_publish_mode" class="form-control"
                                        style="border-radius:8px">
                                        <option value="manual_publish">Chờ giáo viên công bố</option>
                                        <option value="immediate_auto">Hiển thị ngay sau khi nộp</option>
                                        <option value="after_manual_grade">Đợi chấm tay xong mới công bố</option>
                                    </select>
                                    <small id="quizPublishModeHint"
                                        style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                                        Với bài có câu cần chấm tay, có thể công bố khi chấm xong hoặc để giáo viên tự chọn lúc lưu điểm.
                                    </small>
                                </div>
                            </div>

                            @php
                                $defaultMaxFileSizeMb = (int) ceil(config('center.upload_max_size', 10240) / 1024);
                                $defaultAllowedFileTypes = \App\Helpers\CenterHomeworkFileTypeHelper::toCsv(
                                    null,
                                    config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar,pptx'),
                                );
                            @endphp

                            <div
                                style="background:#f8fafc;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #e2e8f0">
                                <h5 style="margin:0 0 12px 0;font-size:14px;font-weight:600;color:#334155"><i
                                        class="fa fa-cogs"></i> Cấu hình File Upload</h5>
                                <div style="display:flex;gap:10px">
                                    <div class="form-group" style="flex:1">
                                        <label style="font-size:12px;font-weight:500;color:#64748b">Dung lượng tối đa
                                            (MB)</label>
                                        <input type="number" name="max_file_size" class="form-control"
                                            value="{{ $defaultMaxFileSizeMb }}" min="1" max="100"
                                            style="border-radius:8px">
                                    </div>
                                    <div class="form-group" style="flex:2">
                                        <label style="font-size:12px;font-weight:500;color:#64748b">Loại file cho
                                            phép</label>
                                        <input type="text" name="allowed_file_types" class="form-control"
                                            value="{{ $defaultAllowedFileTypes }}"
                                            placeholder="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar"
                                            style="border-radius:8px">
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex;gap:10px">
                                <div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Ngày
                                        giao</label><input type="datetime-local" name="ngay_giao" class="form-control"
                                        value="{{ now()->format('Y-m-d\TH:i') }}" style="border-radius:10px"></div>
                                <div class="form-group" style="flex:1"><label style="font-size:13px;font-weight:500">Hạn
                                        nộp</label><input type="datetime-local" name="han_nop" class="form-control"
                                        style="border-radius:10px"></div>
                            </div>
                            <div class="form-group"><label style="font-size:13px;font-weight:500">Trạng
                                    thái</label><select name="trang_thai" class="form-control"
                                    style="border-radius:10px">
                                    <option value="published">🌐 Public</option>
                                    <option value="draft">🔒 Draft</option>
                                    <option value="closed">🔴 Closed</option>
                                </select></div>

                            <button type="submit" id="btnSubmitHwAjax" class="bt-create-submit"><i
                                    class="fa fa-plus"></i> Tạo & Thêm bài tập</button>
                        </form>
                    </div>

                    <div id="modalFooterActions"
                        style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:16px;border-top:2px solid #f1f5f9">
                        <button type="button" class="wz-btn wz-btn-outline" onclick="closeContentModal()">Hủy</button>
                        <button type="button" class="wz-btn wz-btn-primary" onclick="confirmAddContent()"><i
                                class="fa fa-plus"></i> Thêm vào bài học</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('center.partials.center_confirm_modal', [
        'id' => 'programWizardDeleteModal',
        'titleId' => 'programWizardDeleteModalTitle',
        'titleTextId' => 'programWizardDeleteModalTitleText',
        'contentId' => 'programWizardDeleteModalMessage',
        'cancelId' => 'programWizardDeleteModalCancel',
        'confirmId' => 'programWizardDeleteModalConfirm',
        'type' => 'danger',
        'icon' => 'fa-trash',
        'title' => 'Xác nhận xóa',
        'message' => 'Hành động này không thể hoàn tác.',
        'confirmText' => 'Xóa',
    ])

    @include('center.partials.center_confirm_modal', [
        'id' => 'programWizardNoticeModal',
        'titleId' => 'programWizardNoticeModalTitle',
        'titleTextId' => 'programWizardNoticeModalTitleText',
        'contentId' => 'programWizardNoticeModalMessage',
        'confirmId' => 'programWizardNoticeModalConfirm',
        'icon' => 'fa-info-circle',
        'title' => 'Thông báo',
        'message' => '',
        'confirmText' => 'Đã hiểu',
        'showCancel' => false,
    ])

    <div id="examConfigModal" class="faq-modal-overlay" aria-hidden="true">
        <div class="faq-modal" role="dialog" aria-modal="true" style="max-width:700px;width:95%;">
            <div class="faq-modal-header">
                <h2 class="faq-modal-title">
                    <i class="fa fa-sliders" aria-hidden="true"></i>Form Cấu hình Bài thi chi tiết
                </h2>
                <button type="button" onclick="closeExamConfigModal()" class="faq-modal-close" aria-label="Đóng">&times;</button>
            </div>
            <form id="formConfigExam" onsubmit="submitExamConfigForm(event)" class="faq-form" novalidate>
                <input type="hidden" id="ecm_targetContext" value="standalone">
                <input type="hidden" id="ecm_subjIdx" value="">
                <input type="hidden" id="ecm_lessonIdx" value="">

                <div class="faq-form-group">
                    <label for="ecm_ten">1. Tên bài thi <span style="color:#ef4444">*</span></label>
                    <input type="text" id="ecm_ten" name="ten" class="faq-form-control" required placeholder="VD: Bài thi lớn đánh giá năng lực cấp Chương trình">
                </div>

                <div class="wz-row">
                    <div class="faq-form-group" style="flex:1;">
                        <x-center.form-select
                            id="ecm_visibility"
                            name="visibility"
                            label="2. Trạng thái"
                            :options="$examVisibilitySelectOptions"
                            selected="public"
                        />
                    </div>
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_thoi_gian_phut">3. Thời gian thi (phút)</label>
                        <input type="number" id="ecm_thoi_gian_phut" name="thoi_gian_phut" class="faq-form-control" value="60" min="1" step="1">
                    </div>
                </div>

                <div class="wz-row">
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_so_lan_thi_toi_da">4. Số lần tham gia tối đa</label>
                        <input type="number" id="ecm_so_lan_thi_toi_da" name="so_lan_thi_toi_da" class="faq-form-control" value="1" min="1" step="1">
                    </div>
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_so_cau">5. Số lượng câu hỏi</label>
                        <input type="number" id="ecm_so_cau" name="so_cau" class="faq-form-control" value="10" min="1" step="1">
                    </div>
                </div>

                <div class="wz-row-3">
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_diem_dung">6. Điểm đúng / câu</label>
                        <input type="number" id="ecm_diem_dung" name="diem_dung" class="faq-form-control" value="1.0" min="0" step="0.1">
                    </div>
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_diem_sai">7. Điểm trừ sai / câu</label>
                        <input type="number" id="ecm_diem_sai" name="diem_sai" class="faq-form-control" value="0.0" min="0" step="0.1">
                    </div>
                    <div class="faq-form-group" style="flex:1;">
                        <label for="ecm_diem_toi_da">8. Tổng điểm tối đa</label>
                        <input type="number" id="ecm_diem_toi_da" name="diem_toi_da" class="faq-form-control" value="10.0" min="0.1" step="0.1">
                    </div>
                </div>

                <div class="wz-row">
                    <div class="faq-form-group" style="flex:1;">
                        <x-center.form-select
                            id="ecm_do_kho"
                            name="do_kho"
                            label="9. Độ khó đề thi"
                            :options="$examDifficultySelectOptions"
                            selected="trung_binh"
                        />
                    </div>
                    <div class="faq-form-group" style="flex:1;">
                        <x-center.form-select
                            id="ecm_nguon_de"
                            name="nguon_de"
                            label="10. Nguồn đề"
                            :options="$examSourceSelectOptions"
                            selected="manual"
                        />
                    </div>
                </div>

                <div class="faq-modal-actions">
                    <button type="button" class="faq-modal-cancel" onclick="closeExamConfigModal()">Hủy</button>
                    <button type="submit" id="btnSubmitExamConfig" class="faq-form-submit">
                        <i class="fa fa-save" aria-hidden="true" style="margin-right: 6px;"></i><span>Lưu & Gắn Bài thi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="pg-overlay program-preview-overlay" id="programPreviewModal" aria-hidden="true">
        <div class="pg-modal program-preview-dialog" role="dialog" aria-modal="true" aria-labelledby="programPreviewModalTitle">
            <div class="pg-modal-head program-preview-head">
                <h4 id="programPreviewModalTitle">
                    <span class="pg-modal-title-icon"><i class="fa fa-eye"></i></span> Xem trước giao diện chương trình
                </h4>
                <button type="button" class="pg-modal-close" onclick="closeProgramPreviewModal()" aria-label="Đóng">&times;</button>
            </div>
            <div class="pg-modal-body program-preview-body" id="programPreviewModalBody">
            </div>
            <div class="program-preview-footer">
                <button type="button" class="wz-btn wz-btn-outline program-preview-footer-close" onclick="closeProgramPreviewModal()">Đóng xem trước</button>
                <div class="program-preview-actions">
                    @if (isset($editProgram))
                        @if (!empty($programCurrentRevisionId))
                            <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_current')">
                                <i class="fa fa-save"></i> Lưu và thoát
                            </button>
                        @endif
                        <button type="button" class="wz-btn wz-btn-primary" onclick="submitProgram('save_draft')">
                            <i class="fa fa-file-text-o"></i> Lưu bản nháp
                        </button>
                        <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('new_version')" title="Lưu nội dung hiện tại thành phiên bản kế tiếp">
                            <i class="fa fa-plus-circle"></i> Áp dụng & tạo phiên bản mới
                        </button>
                    @else
                        <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                            <i class="fa fa-file-text-o"></i> Lưu bản nháp
                        </button>
                        <button type="button" class="wz-btn wz-btn-primary" onclick="submitProgram('save_program')">
                            <i class="fa fa-check-circle"></i> Lưu chương trình
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <template id="programFlashcardButtonsTemplate">
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="cancel">Hủy</x-center.form-button>
        <x-center.form-button type="button" variant="primary" data-program-flashcard-action="update">Cập nhật lựa chọn</x-center.form-button>
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="previous" data-card-prev><i class="fa fa-arrow-left" aria-hidden="true"></i> Thẻ trước</x-center.form-button>
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="next" data-card-next>Thẻ sau <i class="fa fa-arrow-right" aria-hidden="true"></i></x-center.form-button>
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="create-copy"><i class="fa fa-clone" aria-hidden="true"></i> Tạo bản riêng cho chương trình</x-center.form-button>
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="use-library">Dùng lại bản từ kho</x-center.form-button>
        <x-center.form-button type="button" variant="secondary" data-program-flashcard-action="add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm thẻ</x-center.form-button>
        <x-center.form-button type="button" variant="danger" data-program-flashcard-action="remove" aria-label="Xóa thẻ"><i class="fa fa-trash" aria-hidden="true"></i> Xóa</x-center.form-button>
        <x-center.form-button type="button" variant="primary" data-program-flashcard-action="save-copy">Lưu bản riêng</x-center.form-button>
    </template>
