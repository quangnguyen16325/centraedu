@props([
    'wrapperId' => 'curriculumEditor',
    'mode' => 'nested',
    'readOnly' => false,
    'subjectSelectOptions' => [],
    'examSelectOptions' => [],
    'surveySelectOptions' => [],
    'documentSelectOptions' => [],
])

@once('curriculum-editor-assets')
    <link rel="stylesheet" href="{{ asset('css/curriculum-editor.css') }}?v={{ file_exists(public_path('css/curriculum-editor.css')) ? filemtime(public_path('css/curriculum-editor.css')) : 4 }}">
    <script src="{{ asset('js/curriculum-editor.js') }}?v={{ file_exists(public_path('js/curriculum-editor.js')) ? filemtime(public_path('js/curriculum-editor.js')) : 16 }}"></script>
@endonce

<div class="ce-root {{ $readOnly ? 'is-readonly' : '' }}">
    @if(!$readOnly)
    <!-- Component Actions Top Grid (Screenshot 1 & 3) -->
    <div class="ce-card">
        <div class="ce-card-header">
            <h5 class="ce-card-title">
                <span class="ce-card-icon" style="background:#f1f5f9;color:#475569;" aria-hidden="true">
                    <i class="fa fa-cogs" aria-hidden="true"></i>
                </span>
                Quản lý Thành phần cấp Chương trình học
            </h5>
            <p class="ce-card-sub">
                Thêm Môn học, Bài thi lớn, hoặc Mẫu khảo sát lớn trực tiếp ở cấp Chương trình học.
            </p>
        </div>

        <div class="ce-components-grid">
            <!-- Box 1: Môn học -->
            <div class="ce-comp-box">
                <div>
                    <div class="ce-comp-box-title">
                        <i class="fa fa-book" aria-hidden="true" style="color:#2563eb;"></i> Môn học chương trình
                    </div>
                    <p class="ce-comp-box-sub">Thêm môn học có sẵn hoặc tạo mới môn học.</p>
                </div>
                <div class="ce-comp-box-body">
                    <x-center.searchable-select
                        id="hocphanSelect"
                        name="hocphan_select"
                        :options="$subjectSelectOptions"
                        placeholder="Chọn môn học có sẵn"
                        search-placeholder="Tìm theo tên hoặc mã môn học..."
                    />
                    <div class="ce-comp-box-actions">
                        <button type="button" class="ce-btn ce-btn-primary" data-curr-add-subject>
                            + Gắn môn
                        </button>
                        <button type="button" class="ce-btn ce-btn-outline" data-curr-toggle-new-subject>
                            <i class="fa fa-plus-circle" aria-hidden="true"></i> Tạo mới
                        </button>
                    </div>

                    <!-- Subject Summary List Bottom Position (Item 5) -->
                    <div data-curr-subject-summary style="margin-top:6px;"></div>
                </div>
            </div>

            <!-- Box 2: Bài thi lớn -->
            <div class="ce-comp-box">
                <div>
                    <div class="ce-comp-box-title">
                        <i class="fa fa-file-text-o" aria-hidden="true" style="color:var(--primary-color, #1E3A8A);"></i> Bài thi lớn (Cấp CT)
                    </div>
                    <p class="ce-comp-box-sub">Bài thi độc lập đánh giá chung toàn chương trình.</p>
                </div>
                <div class="ce-comp-box-body">
                    <x-center.searchable-select
                        id="standaloneExamSelect"
                        name="standalone_exam_select"
                        :options="$examSelectOptions"
                        placeholder="Chọn bài thi có sẵn"
                        search-placeholder="Tìm theo tên bài thi..."
                    />
                    <div class="ce-comp-box-actions ce-exam-actions">
                        <button type="button" class="ce-btn ce-btn-primary" data-curr-attach-standalone-exam>
                            + Gắn bài thi
                        </button>
                        <button type="button" class="ce-btn ce-btn-outline" data-curr-open-exam-config="standalone">
                            <i class="fa fa-sliders" aria-hidden="true"></i> Cấu hình thi
                        </button>
                    </div>

                    <!-- Direct Managed Attached Exams List Bottom Position (Item 5) -->
                    <div data-curr-standalone-exams style="margin-top:6px;"></div>
                </div>
            </div>

            <!-- Box 3: Khảo sát -->
            <div class="ce-comp-box">
                <div>
                    <div class="ce-comp-box-title">
                        <i class="fa fa-bar-chart" aria-hidden="true" style="color:#d97706;"></i> Mẫu khảo sát lớn (Cấp CT)
                    </div>
                    <p class="ce-comp-box-sub">Khảo sát ý kiến học viên từ thư viện khảo sát.</p>
                </div>
                <div class="ce-comp-box-body">
                    <x-center.searchable-select
                        id="programSurveySelect"
                        name="program_survey_select"
                        :options="$surveySelectOptions"
                        placeholder="Chọn mẫu khảo sát"
                        search-placeholder="Tìm theo tên mẫu khảo sát..."
                    />
                    <button type="button" class="ce-btn ce-btn-primary ce-btn-full" data-curr-attach-survey>
                        + Đính kèm khảo sát
                    </button>

                    <!-- Direct Managed Attached Surveys List Bottom Position (Item 5) -->
                    <div data-curr-program-surveys style="margin-top:6px;"></div>
                </div>
            </div>
        </div>

        <!-- Form tạo môn học mới Inline -->
        <div id="newSubjectForm" class="ce-new-subject-card">
            <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:14px;display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <i class="fa fa-plus-circle" aria-hidden="true" style="color:var(--primary-color, #1E3A8A);font-size:15px;"></i>
                <span>Tạo môn học mới</span>
            </div>
            <div class="ce-new-subj-grid">
                <div class="ce-form-group">
                    <label>Tên môn học <span style="color:#ef4444;">*</span></label>
                    <input type="text" id="newSubjName" class="ce-form-control" placeholder="VD: Lập trình Python">
                    <div id="newSubjNameReqMsg" style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600;">Vui lòng nhập tên môn học trước khi tạo!</div>
                </div>
                <div class="ce-form-group">
                    <label>Mã môn học</label>
                    <input type="text" id="newSubjMa" class="ce-form-control" placeholder="VD: MH01">
                    <div id="newSubjMaReqMsg" style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600;"></div>
                </div>
                <div class="ce-form-group">
                    <label style="opacity:0;user-select:none;">&nbsp;</label>
                    <div class="ce-new-subj-actions" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                        <button type="button" id="newSubjSubmit" class="ce-btn ce-btn-primary" data-curr-create-subject>
                            <i class="fa fa-plus" aria-hidden="true"></i> Tạo & Thêm
                        </button>
                        <button type="button" class="ce-btn ce-btn-outline" data-curr-toggle-new-subject>Hủy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Dynamic Curriculum Content Wrapper -->
    <div id="{{ $wrapperId }}" class="curriculum-editor {{ $readOnly ? 'is-readonly' : '' }}" data-curriculum-editor data-mode="{{ $mode }}" data-readonly="{{ $readOnly ? 'true' : 'false' }}" data-curriculum-archive-max-mb="{{ config('center_curriculum.archive_max_mb') }}">
        <div data-curr-wrap></div>
    </div>
</div>

<!-- Modal Thêm Nội Dung Buổi Học -->
<div class="ce-modal" id="{{ $wrapperId }}ContentModal" data-curr-modal>
    <div class="ce-modal-dialog">
        <div class="ce-modal-head">
            <h4><i class="fa fa-paperclip" aria-hidden="true" style="color:#0f172a;"></i> Thêm nội dung buổi học</h4>
            <button type="button" class="ce-modal-close" aria-label="Đóng">&times;</button>
        </div>
        <div class="ce-modal-body">
            <input type="hidden" id="cm_subjIdx">
            <input type="hidden" id="cm_lessonIdx">

            <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">1. Chọn loại nội dung</div>
            <div class="ce-type-grid" id="typeGrid">
                <button type="button" class="ce-type-card" data-type="video"><i class="fa fa-video-camera ico" style="color:#2563eb;" aria-hidden="true"></i>Video</button>
                <button type="button" class="ce-type-card" data-type="audio"><i class="fa fa-volume-up ico" style="color:#db2777;" aria-hidden="true"></i>Audio</button>
                <button type="button" class="ce-type-card" data-type="scorm"><i class="fa fa-cube ico" style="color:#059669;" aria-hidden="true"></i>SCORM</button>
                <button type="button" class="ce-type-card" data-type="xapi"><i class="fa fa-link ico" style="color:#d97706;" aria-hidden="true"></i>xAPI</button>
                <button type="button" class="ce-type-card" data-type="doc"><i class="fa fa-file-text-o ico" style="color:#4338ca;" aria-hidden="true"></i>Tài liệu</button>
                <button type="button" class="ce-type-card" data-type="flashcard"><i class="fa fa-clone ico" style="color:#16a34a;" aria-hidden="true"></i>Flashcard</button>
                <button type="button" class="ce-type-card" data-type="dialogue"><i class="fa fa-comments-o ico" style="color:#d97706;" aria-hidden="true"></i>Mẫu hội thoại</button>
                <button type="button" class="ce-type-card" data-type="vocabulary"><i class="fa fa-book ico" style="color:#9333ea;" aria-hidden="true"></i>Từ vựng</button>
                <button type="button" class="ce-type-card" data-type="center_exam"><i class="fa fa-pencil-square-o ico" style="color:#dc2626;" aria-hidden="true"></i>Bài thi</button>
                <button type="button" class="ce-type-card" data-type="hw"><i class="fa fa-book ico" style="color:#7c3aed;" aria-hidden="true"></i>BTVN</button>
            </div>

            <div id="contentSource" style="display:none">
                <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">2. Nguồn nội dung</div>
                <div style="display:flex;gap:10px;margin-bottom:16px">
                    <button type="button" class="ce-source-btn" id="btnLibrary"><i class="fa fa-folder-open-o" aria-hidden="true"></i> Chọn từ kho có sẵn</button>
                    <button type="button" class="ce-source-btn" id="btnUpload"><i class="fa fa-upload" aria-hidden="true"></i> Upload / nhập mới</button>
                    <button type="button" class="ce-source-btn" id="btnCreateHw" style="display:none"><i class="fa fa-pencil" aria-hidden="true"></i> Tạo BTVN</button>
                    <button type="button" class="ce-source-btn" id="btnCreateExam" style="display:none"><i class="fa fa-pencil" aria-hidden="true"></i> Tạo bài thi</button>
                </div>

                <div id="libraryPanel" style="display:none">
                    <x-center.searchable-select id="librarySelect" name="curr_library_select" :options="[]"
                        placeholder="── Chọn nội dung ──" search-placeholder="Tìm tên hoặc mã nội dung..." />
                </div>

                <div id="uploadPanel" style="display:none">
                    <div class="ce-form-group">
                        <label>Tên nội dung *</label>
                        <input type="text" class="ce-form-control" id="upName" placeholder="Nhập tên nội dung">
                    </div>
                    <div class="ce-form-group">
                        <label>Link URL (tùy chọn)</label>
                        <div style="display:flex;gap:10px">
                            <input type="text" class="ce-form-control" id="upUrl" placeholder="https://..." style="flex:1">
                            <button type="button" class="ce-btn ce-btn-outline" data-curr-preview-url style="white-space:nowrap">
                                <i class="fa fa-play" aria-hidden="true"></i> Xem trước
                            </button>
                        </div>
                    </div>
                    <div id="uploadUrlPreview" style="display:none;border:1px solid #e2e8f0;border-radius:10px;padding:14px;text-align:center;margin-bottom:14px;background:#f8fafc;"></div>
                    <div class="ce-form-group">
                        <label>Hoặc tải tệp lên</label>
                        <x-center.form-file
                            id="{{ $wrapperId }}ContentFile"
                            name="curriculum_files[]"
                            accept=""
                            choose-label="Chọn tệp"
                            empty-label="Chưa chọn tệp"
                            :multiple="true"
                        />
                        <div id="upFileHint" style="margin-top:6px;font-size:12px;color:#64748b;">Dung lượng tối đa 50 MB mỗi tệp.</div>
                        <div id="uploadFilePreview" style="margin-top:10px;display:flex;flex-direction:column;gap:6px"></div>
                    </div>
                </div>

                <div id="createExamPanel" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0"></div>
                <div id="createHwPanel" style="display:none;margin-top:10px;padding-top:10px;border-top:1px solid #e2e8f0">{{ $homeworkCreatorSlot ?? '' }}</div>

                <div id="modalFooterActions" style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:16px;border-top:1px solid #e2e8f0">
                    <button type="button" class="ce-btn ce-btn-outline" data-curr-close-modal>Hủy</button>
                    <button type="button" class="ce-btn ce-btn-primary" data-curr-confirm-add>
                        <i class="fa fa-plus" aria-hidden="true"></i> Thêm vào buổi học
                    </button>
                </div>
            </div>
        </div>
        <div class="ce-upload-status" data-curr-upload-status hidden role="status" aria-live="polite">
            <div class="ce-upload-status__card">
                <span class="ce-upload-status__icon" data-curr-upload-status-icon aria-hidden="true"></span>
                <strong data-curr-upload-status-title>Đang tải tệp lên</strong>
                <span data-curr-upload-status-message>Vui lòng không đóng cửa sổ này.</span>
            </div>
        </div>
    </div>
</div>

<div class="ce-modal" id="{{ $wrapperId }}GiaoTrinhPreviewModal" data-curr-giao-trinh-preview-modal role="dialog" aria-modal="true" aria-label="Xem trước tài liệu giáo trình">
    <div class="ce-modal-dialog ce-giao-trinh-preview-dialog">
        <div class="ce-modal-head">
            <h4 data-curr-giao-trinh-preview-title></h4>
            <button type="button" class="ce-modal-close" data-curr-close-giao-trinh-preview aria-label="Đóng">&times;</button>
        </div>
        <div class="ce-modal-body ce-giao-trinh-preview-body" data-curr-giao-trinh-preview-body></div>
        <div class="ce-giao-trinh-preview-footer">
            <a data-curr-giao-trinh-preview-link target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" aria-hidden="true"></i> Mở file gốc</a>
        </div>
    </div>
</div>

<!-- Modal Chọn Từ Kho Tài Liệu Giáo Trình (Item 1 Fix) -->
<div class="ce-modal" id="{{ $wrapperId }}LibraryModal" data-curr-lib-modal>
    <div class="ce-modal-dialog" style="max-width:540px;">
        <div class="ce-modal-head">
            <h4><i class="fa fa-folder-open" aria-hidden="true" style="color:#0f172a;"></i> Chọn từ kho tài liệu</h4>
            <button type="button" class="ce-modal-close" data-curr-close-lib-modal aria-label="Đóng">&times;</button>
        </div>
        <div class="ce-modal-body" style="overflow:visible !important;padding:24px !important;">
            <div class="ce-form-group" style="margin-bottom:16px;position:relative;">
                <label style="font-size:13px;font-weight:700;color:#334155;">Chọn tài liệu từ thư viện</label>
                <x-center.searchable-select
                    id="currLibSelect"
                    name="currLibSelect"
                    placeholder="── Chọn tài liệu ──"
                    search-placeholder="Gõ để tìm tài liệu..."
                    :options="$documentSelectOptions ?? []"
                />
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0">
                <button type="button" class="ce-btn ce-btn-outline" data-curr-close-lib-modal>Hủy</button>
                <button type="button" class="ce-btn ce-btn-primary" data-curr-confirm-lib-select>
                    <i class="fa fa-plus" aria-hidden="true"></i> Đính kèm vào giáo trình
                </button>
            </div>
        </div>
    </div>
</div>
