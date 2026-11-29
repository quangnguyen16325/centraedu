@extends('trungtam.center_admin_master')
@section('title', 'Thêm chương trình mới')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-dialogue-viewer.css') }}?v=2">
<script src="{{ asset('js/center-dialogue-viewer.js') }}?v=2"></script>
<script src="{{ asset('js/center-vocabulary-editor.js') }}?v=1"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
@include('trungtam.program.partials.create_styles')

    <div class="col-md-12 program-create-page">
        <div class="program-create-shell" style="max-width:960px;margin:0 auto">
            <x-center.page-header
                title="{{ isset($editProgram) ? 'Chỉnh sửa chương trình' : 'Tạo chương trình đào tạo' }}"
                description="Thiết lập thông tin, nội dung học và chứng chỉ cho chương trình"
                icon="fa-graduation-cap"
                action-url="/admincp/center/chuong-trinh"
                action-label="Danh sách CT"
                action-icon="fa-arrow-left"
            />
            @if (isset($editProgram))
                <div class="program-revision-mode">
                    <div class="program-revision-mode__label">
                        <strong id="programRevisionModeTitle">Bản nháp đang sửa</strong>
                        <span id="programRevisionModeDescription">Các thay đổi chưa ảnh hưởng đến phiên bản đang sử dụng.</span>
                    </div>
                    <div class="program-revision-mode__switch" role="group" aria-label="Chọn phiên bản để xem">
                        <button type="button" class="program-revision-mode__btn" data-program-mode="official" onclick="switchProgramRevisionMode('official')">Bản đang sử dụng</button>
                        <button type="button" class="program-revision-mode__btn is-active" data-program-mode="draft" onclick="switchProgramRevisionMode('draft')">Bản nháp đang sửa</button>
                    </div>
                </div>
                <div id="programOfficialPreview" class="program-official-preview">
                    @if (!empty($programCurrentRevisionId))
                        <iframe title="Phiên bản chương trình đang sử dụng" loading="lazy" src="{{ route('ad.center.program_version.show_revision', ['programId' => $editProgram->id, 'revisionId' => $programCurrentRevisionId, 'embedded' => 1]) }}"></iframe>
                    @else
                        <div class="program-official-empty" role="status">
                            <div class="program-official-empty__icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></div>
                            <h3>Chưa có bản đang sử dụng</h3>
                            <p>Đây là <strong>v1 · Bản nháp</strong> nên chưa thể xem ở chế độ đang sử dụng. Hãy tiếp tục chỉnh sửa hoặc đặt bản nháp làm phiên bản chính thức.</p>
                        </div>
                    @endif
                </div>
            @endif
            <div id="programDraftEditor">
            <div class="wz-steps">
                <div class="wz-step active" data-step="1" onclick="goStep(1)"><span class="num">1</span> <span>Thông
                        tin</span></div>
                <div class="wz-line"></div>
                <div class="wz-step" data-step="2" onclick="goStep(2)"><span class="num">2</span> <span>Nội dung</span>
                </div>
                <div class="wz-line"></div>
                <div class="wz-step" data-step="3" onclick="goStep(3)"><span class="num">3</span> <span>Chứng chỉ</span>
                </div>
                <div class="wz-line"></div>
                <div class="wz-step" data-step="4" onclick="goStep(4)"><span class="num">4</span> <span>Hoàn
                        thành</span></div>
            </div>

            <form
                action="{{ isset($editProgram) ? '/admincp/center/chuong-trinh/' . $editProgram->id . '/sua' : '/admincp/center/chuong-trinh/them' }}"
                method="POST" id="programForm" enctype="multipart/form-data" novalidate>
                @csrf
                @if (isset($editProgram))
                    <input type="hidden" name="_edit_mode" value="1">
                    <input type="hidden" name="return_to" value="{{ old('return_to', $returnTo ?? 'index') }}">
                @endif
                <input type="hidden" name="revision_action" id="revisionAction" value="{{ isset($editProgram) ? 'save_draft' : 'save_program' }}">
                <input type="hidden" name="editor_state_json" id="editorStateJson" value="">

                <div class="wz-panel active" id="step1">
                    <div id="wzDraftRestoreAlert" style="display:none; background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #93c5fd; border-radius: 14px; padding: 14px 18px; margin-bottom: 20px; color: #1e3a8a; font-size: 13px; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.08);">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                            <div>
                                <strong style="color: #1e40af;">📋 Đã khôi phục dữ liệu bản nháp <span id="wzDraftTimeText"></span></strong>
                                <div style="font-size:12px; color:#1e40af; margin-top:3px;">
                                    Do bảo mật trình duyệt, tệp <strong>Ảnh đại diện</strong> không thể tự động lưu. Vui lòng chọn lại ảnh bên dưới để tiếp tục.
                                </div>
                            </div>
                            <button type="button" id="btnResumeDraftStep" style="display:none; background:#2563eb; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; transition:all .2s;" onclick="resumeDraftTargetStep()">
                                Tiếp tục bước <span id="wzDraftTargetStep">1</span> →
                            </button>
                        </div>
                    </div>

                    <div class="wz-card"
                        style="margin-bottom:0; border-bottom-left-radius:0; border-bottom-right-radius:0; border-bottom:1px dashed #e2e8f0; padding-bottom:20px;">
                        <h5><span class="card-icon icon-info">🖼️</span> Ảnh đại diện</h5>
                        <div class="pt-upload-container">
                            <div
                                style="width:120px;height:120px;border-radius:12px;background:#f1f5f9;border:2px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative">
                                <img id="ptPreview"
                                    src="{{ isset($editProgram) && $editProgram->thumbnail ? $editProgram->thumbnail : '' }}"
                                    style="width:100%;height:100%;object-fit:cover;display:{{ isset($editProgram) && $editProgram->thumbnail ? 'block' : 'none' }}">
                                <div id="ptPlaceholder"
                                    style="color:#94a3b8;font-size:30px;display:{{ isset($editProgram) && $editProgram->thumbnail ? 'none' : 'block' }}">
                                    📷</div>
                            </div>
                            <div>
                                <label
                                    style="display:inline-flex; align-items:center; gap:8px; background:#f8fafc; color:#4f46e5; border:2px solid #c7d2fe; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; margin:0;">
                                    <i class="fa fa-cloud-upload"></i> Chọn ảnh đại diện
                                    <input type="file" name="thumbnail" id="ptInput" accept="image/*"
                                        style="display:none" onchange="previewPT(this)">
                                </label>
                                <div style="font-size:12px;color:#ef4444;font-weight:600;margin-top:6px;display:none"
                                    id="ptReqMsg">Bắt buộc chọn ảnh để có thể tiếp tục nhập thông tin!</div>
                                <div style="font-size:11px;color:#64748b;margin-top:4px">Hỗ trợ định dạng: JPG, PNG. Khuyến
                                    nghị tỉ lệ 16:9</div>
                            </div>
                        </div>
                    </div>

                    <div id="ptLockZone"
                        style="transition:all 0.3s">
                        <div class="wz-card" style="border-top-left-radius:0; border-top-right-radius:0; border-top:none;">
                            <h5><span class="card-icon icon-info">📋</span> Thông tin chung</h5>
                            <div class="wz-row">
                                <div class="wz-form-group">
                                    <label>Mã chương trình @unless(isset($editProgram))*@endunless</label>
                                    @if(isset($editProgram))
                                        <input type="hidden" name="ma" value="{{ $editProgram->ma ?? '' }}">
                                        <input type="text" class="form-control" id="maChuongTrinh"
                                            value="{{ $editProgram->ma ?? '' }}" readonly tabindex="-1">
                                    @else
                                        <input type="text" class="form-control" name="ma" id="maChuongTrinh"
                                            placeholder="VD: CT001" value="{{ old('ma') }}" required>
                                    @endif
                                    <div id="maError"
                                        style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600">
                                        Mã chương trình đã tồn tại</div>
                                    <div id="maReqMsg"
                                        style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600">
                                        Vui lòng nhập mã chương trình!</div>
                                </div>
                                <div class="wz-form-group">
                                    <label>Tên chương trình *</label>
                                    <input type="text" class="form-control" name="ten" required
                                        placeholder="Nhập tên chương trình đào tạo" id="fTen"
                                        maxlength="100"
                                        value="{{ old('ten', $editProgram->ten ?? '') }}">
                                    <div id="tenReqMsg"
                                        style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600">
                                        Vui lòng nhập tên chương trình đào tạo!</div>
                                    <div id="tenLengthMsg"
                                        style="color:#ef4444;font-size:12px;margin-top:4px;display:none;font-weight:600">
                                        Tên chương trình không được vượt quá 100 ký tự.</div>
                                </div>
                            </div>
                            <div class="wz-row">
                                <div class="wz-form-group">
                                    <label>Giáo viên chịu trách nhiệm</label>
                                    <input type="text" class="form-control" name="tac_gia" id="fTacGia"
                                        placeholder="Tên giáo viên chịu trách nhiệm / tác giả"
                                        value="{{ old('tac_gia', $editProgram->tac_gia ?? '') }}">
                                </div>
                                <div class="wz-form-group">
                                    <label>Danh mục chương trình</label>
                                    <x-center.searchable-select id="fCategoryId" name="category_id" :options="$categorySelectOptions"
                                        :selected="old('category_id', $editProgram->category_id ?? '')"
                                        placeholder="Không phân loại" search-placeholder="Tìm danh mục chương trình..." />
                                </div>
                            </div>
                            <div class="wz-row">
                                <div class="wz-form-group" id="program-line-field">
                                    <label>Loại chương trình</label>
                                    <div style="display:flex;gap:8px;align-items:center">
                                        <div style="flex:1;min-width:0">
                                            <x-center.form-select id="fProgramLine" name="program_line" :options="$programLineSelectOptions"
                                                :selected="old('program_line', $editProgram->program_line ?? '')"
                                                placeholder="Chọn loại chương trình" />
                                        </div>
                                        <button type="button" id="btnQuickCreateProgramLine"
                                            title="Thêm loại chương trình mới"
                                            aria-label="Thêm loại chương trình mới"
                                            style="width:42px;height:42px;min-height:42px;padding:0;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));color:#fff;border:0;font-size:16px;font-weight:700;flex-shrink:0;cursor:pointer;box-shadow:0 2px 6px rgba(30, 58, 138,0.25);transition:all .2s"
                                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 10px rgba(30, 58, 138,0.35)'"
                                            onmouseout="this.style.transform='none';this.style.boxShadow='0 2px 6px rgba(30, 58, 138,0.25)'">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="wz-form-group">
                                    <label>Trạng thái</label>
                                    <x-center.form-select id="fTrangThai" name="trang_thai" :options="$programStatusSelectOptions"
                                        :selected="old('trang_thai', ($editProgram->trang_thai ?? '') === 'active' ? 'active' : 'archived')"
                                        placeholder="Chọn trạng thái" />
                                </div>
                            </div>
                            <div class="wz-form-group" id="program-tuition-field">
                                <label>Học phí từ (VNĐ)</label>
                                <input type="number" class="form-control" name="gia_tu" id="fGiaTu"
                                    min="0" step="1000" placeholder="Nhập 0 nếu chương trình miễn phí"
                                    value="{{ old('gia_tu', $editProgram->gia_tu ?? '') }}">
                                <div style="font-size:11px;color:#64748b;margin-top:4px">
                                    Mức học phí hiển thị trong phần Thông tin chung của chương trình.
                                </div>
                            </div>
                            <div class="wz-form-group">
                                <label>Mục tiêu khóa</label>
                                <textarea class="form-control" name="muc_tieu" rows="3" placeholder="Mỗi dòng một mục tiêu, ví dụ: Tích lũy 500 từ vựng..."
                                    id="fMucTieu" style="resize:vertical">{{ old('muc_tieu', $editProgram->muc_tieu ?? '') }}</textarea>
                            </div>
                            <div class="wz-form-group">
                                <label>Điểm mạnh</label>
                                <textarea class="form-control" name="diem_manh" rows="3" placeholder="Mỗi dòng một điểm mạnh của chương trình..."
                                    id="fDiemManh" style="resize:vertical">{{ old('diem_manh', $editProgram->diem_manh ?? '') }}</textarea>
                            </div>
                            <div class="wz-form-group">
                                <label>Mô tả</label>
                                <textarea class="form-control" name="mota" rows="3" placeholder="Mô tả tổng quan về chương trình đào tạo..."
                                    id="fMota" style="resize:vertical">{{ old('mota', $editProgram->mota ?? '') }}</textarea>
                            </div>
                            <div class="wz-form-group">
                                <label>Số buổi học</label>
                                <input type="number" class="form-control" name="so_buoi_hoc" id="fSoBuoiHoc"
                                    value="{{ old('so_buoi_hoc', $editProgram->so_buoi_hoc ?? 0) }}" min="0">
                            </div>
                            <div class="wz-form-group" id="program-completion-config">
                                <label for="fCompletionConfig">Điều kiện điểm bài thi</label>
                                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                                    <x-center.form-select id="fCompletionConfig" name="completion_config_id"
                                        :options="$completionConfigs"
                                        :selected="old('completion_config_id', $editProgram->completion_config_id ?? '')"
                                        placeholder="Chưa chọn cấu hình — sử dụng nội dung hiện tại"
                                        style="flex:1;min-width:200px" />
                                    <x-center.form-button variant="primary" id="completionConfigCreate">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Tạo nhanh
                                    </x-center.form-button>
                                </div>
                                <p id="completionConfigHint" style="font-size:12px;color:#64748b;margin:8px 0" aria-live="polite"></p>
                                <div id="completionConfigSummary" class="completion-config-summary" hidden>
                                    <div class="completion-config-summary-heading">
                                        <span aria-hidden="true">✓</span> Điều kiện áp dụng
                                        <x-center.form-button variant="secondary" id="completionConfigEdit" class="completion-config-edit">Sửa</x-center.form-button>
                                    </div>
                                    <ul id="completionConfigPreview" class="completion-config-preview"></ul>
                                </div>
                                @error('completion_config_id')
                                    <p class="text-danger" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="wz-row">
                                <div class="wz-form-group">
                                    <label>Quy định đăng ký</label>
                                    <textarea class="form-control" name="quy_dinh_dang_ky" rows="3" placeholder="Nêu rõ quy định đăng ký khóa học..."
                                        id="fQuyDinhDangKy" style="resize:vertical">{{ old('quy_dinh_dang_ky', $editProgram->quy_dinh_dang_ky ?? '') }}</textarea>
                                </div>
                                <div class="wz-form-group">
                                    <label for="fDieuKienTotNghiep">Điều kiện tốt nghiệp</label>
                                    <textarea class="form-control" name="dieu_kien_tot_nghiep" rows="3" placeholder="Nêu rõ điều kiện để hoàn thành/tốt nghiệp..."
                                        id="fDieuKienTotNghiep" style="resize:vertical">{{ old('dieu_kien_tot_nghiep', $editProgram->dieu_kien_tot_nghiep ?? '') }}</textarea>
                                </div>
                            </div>
                            <div class="wz-form-group">
                                <label>Tags</label>
                                <input type="text" class="form-control" name="tags" placeholder="TOEIC, IT, Marketing..."
                                    value="{{ old('tags', $editProgram->tags ?? '') }}">
                            </div>
                        </div>
                        <div class="wz-nav">
                            <a href="/admincp/center/chuong-trinh" class="wz-btn wz-btn-outline">← Quay lại danh sách</a>
                            <div class="wz-nav-actions" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                                @if (isset($editProgram))
                                    @if (!empty($programCurrentRevisionId))
                                        <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_current')">
                                            <i class="fa fa-save" aria-hidden="true"></i> Lưu và thoát
                                        </button>
                                    @endif
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                        <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                    </button>
                                @else
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                        <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                    </button>
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_program')">
                                        <i class="fa fa-save" aria-hidden="true"></i> Lưu và kết thúc
                                    </button>
                                @endif
                                <span id="btnStep1NextWrapper" style="display:inline-block">
                                    <button type="button" class="wz-btn wz-btn-primary" id="btnStep1Next" onclick="goStep(2)">Tiếp: Xây dựng nội dung →</button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    function previewPT(input) {
                        if (input.files && input.files[0]) {
                            const reader = new FileReader();

                            reader.onload = function(e) {
                                document.getElementById('ptPreview').src = e.target.result;
                                document.getElementById('ptPreview').style.display = 'block';
                                document.getElementById('ptPlaceholder').style.display = 'none';
                                document.getElementById('ptReqMsg').style.display = 'none';

                                const zone = document.getElementById('ptLockZone');

                                if (zone) {
                                    zone.style.pointerEvents = 'auto';
                                    zone.style.opacity = '1';
                                }

                                if (typeof window.restoredDraftTargetStep !== 'undefined' && window.restoredDraftTargetStep > 1) {
                                    const btnResume = document.getElementById('btnResumeDraftStep');

                                    if (btnResume) btnResume.style.display = 'inline-block';
                                }

                                if (typeof saveWizardDraft === 'function') {
                                    saveWizardDraft();
                                }

                                if (typeof updateStep1NextButtonState === 'function') {
                                    updateStep1NextButtonState();
                                }
                            };

                            reader.readAsDataURL(input.files[0]);
                        }
                    }
                </script>

                <div class="wz-panel" id="step2">
                    <x-curriculum.editor
                        wrapper-id="subjectsContainer"
                        mode="nested"
                        :subject-select-options="$programSubjectSelectOptions"
                        :exam-select-options="$programExamSelectOptions"
                        :survey-select-options="$programSurveySelectOptions"
                    />

                    <div class="wz-nav">
                        <button type="button" class="wz-btn wz-btn-outline" onclick="goStep(1)">← Quay lại</button>
                        <div class="wz-nav-actions" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            @if (isset($editProgram))
                                @if (!empty($programCurrentRevisionId))
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_current')">
                                        <i class="fa fa-save" aria-hidden="true"></i> Lưu và thoát
                                    </button>
                                @endif
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                </button>
                            @else
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                </button>
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_program')">
                                    <i class="fa fa-save" aria-hidden="true"></i> Lưu và kết thúc
                                </button>
                            @endif
                            <button type="button" class="wz-btn wz-btn-primary" onclick="goStep(3)">Tiếp: Chứng chỉ →</button>
                        </div>
                    </div>
                </div>

                <div class="wz-panel" id="step3">
                    <input type="hidden" name="coordinates_json" id="coordinatesJson" value="{{ old('coordinates_json', $editProgram->coordinates_json ?? '') }}">
                    <input type="hidden" name="cert_bg_image" id="certBgImage" value="{{ old('cert_bg_image', $editProgram->cert_bg_image ?? '') }}">

                    <div class="wz-card">
                        <h5><span class="card-icon icon-cert">🏆</span> Thông tin chứng chỉ</h5>
                        <div class="wz-form-group">
                            <label>Tên chứng chỉ</label>
                            <input type="text" class="form-control" name="cert_name" placeholder="VD: Chứng chỉ hoàn thành JLPT N4" value="{{ old('cert_name', $editProgram->cert_name ?? '') }}">
                        </div>
                        <div class="wz-form-group">
                            <label>Mô tả</label>
                            <textarea class="form-control" name="cert_desc" rows="2" placeholder="Mô tả chứng chỉ sẽ cấp khi hoàn thành chương trình" style="resize:vertical">{{ old('cert_desc', $editProgram->cert_desc ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="wz-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 14px;">
                            <div>
                                <h5 style="margin-bottom: 4px;"><span class="card-icon icon-cert">📜</span> Phôi chứng chỉ chương trình</h5>
                                <p style="font-size:12.5px;color:#64748b;margin:0;">
                                    Chọn phôi mẫu đang sử dụng từ kho phôi để áp dụng cho chương trình này. Để tạo mới hoặc chỉnh sửa phôi, vui lòng thực hiện tại trang Quản lý phôi.
                                </p>
                            </div>
                            <a href="/admincp/center/phoi-chung-chi" target="_blank" class="wz-link-help" style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;color:var(--primary-color,#1E3A8A);text-decoration:none;font-weight:700;padding:6px 12px;background:#fff1f2;border:1px solid #fecdd3;border-radius:8px;transition:all 0.2s ease;">
                                <i class="fa fa-external-link"></i> Quản lý kho phôi chứng chỉ
                            </a>
                        </div>

                        @if (isset($certTemplates) && $certTemplates->count() > 0)
                            <div class="wz-form-group wz-cert-template-field" style="margin-bottom:16px">
                                <x-center.form-select id="certTemplateSelect" name="cert_template_id" :options="$certTemplateSelectOptions"
                                    :selected="old('cert_template_id', $editProgram->cert_template_id ?? '')" placeholder="-- Chọn phôi chứng chỉ (Đang sử dụng) --"
                                    label="CHỌN PHÔI CHỨNG CHỈ (KHO PHÔI ĐANG SỬ DỤNG)" />
                            </div>
                            <script>
                                window.certTemplatesData = @json($certTemplates->keyBy('id'));
                            </script>
                        @else
                            <div class="alert alert-warning" style="border-radius:10px;font-size:13px;">
                                <i class="fa fa-exclamation-triangle"></i> Hiện chưa có phôi chứng chỉ nào đang ở trạng thái sử dụng (công khai). Vui lòng vào <a href="/admincp/center/phoi-chung-chi" target="_blank" style="font-weight:700;color:var(--primary-color,#1E3A8A);">Quản lý phôi chứng chỉ</a> để kích hoạt.
                            </div>
                        @endif

                        <!-- KHU VỰC XEM TRƯỚC PHÔI CHỨNG CHỈ -->
                        <div id="certTemplatePreviewSection" style="margin-top: 12px;">
                            <div id="certPreviewEmptyState" style="background:#f8fafc;border:2px dashed #cbd5e1;border-radius:14px;padding:38px 20px;text-align:center;">
                                <div style="width:52px;height:52px;border-radius:50%;background:#e2e8f0;color:#64748b;display:inline-flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:10px;">
                                    <i class="fa fa-certificate"></i>
                                </div>
                                <div style="font-size:14px;font-weight:700;color:#334155;">Chưa chọn phôi chứng chỉ</div>
                                <div style="font-size:12.5px;color:#64748b;margin-top:4px;">Vui lòng chọn một phôi chứng chỉ ở danh sách trên để xem trước bản mẫu.</div>
                            </div>

                            <div id="certPreviewWrapper" style="display:none;background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;padding:16px;">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;padding-bottom:10px;border-bottom:1px solid #e2e8f0;flex-wrap:wrap;gap:8px;">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span style="font-size:13.5px;font-weight:700;color:#1e293b;" id="certPreviewTemplateTitle">Tên phôi</span>
                                        <span class="badge" style="background:#e0f2fe;color:#0369a1;font-weight:600;font-size:11px;padding:3px 8px;border-radius:6px;" id="certPreviewMetaBadge">Khổ ngang · A4</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <button type="button" class="cert-tool-btn" id="btnOpenCertLightbox" style="padding:5px 12px;font-size:12px;" onclick="openSelectedCertLightbox()">
                                            <i class="fa fa-arrows-alt"></i> Phóng to xem thử
                                        </button>
                                    </div>
                                </div>
                                
                                <div id="certPreviewCanvasOuter" style="width:100%;min-height:380px;display:flex;justify-content:center;align-items:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;padding:18px;position:relative;">
                                    <div id="certPreviewCanvasInner" style="position:relative;background-color:#ffffff;background-size:cover;background-position:center;background-repeat:no-repeat;border-radius:6px;box-shadow:0 8px 24px rgba(15,23,42,0.1);transform-origin:center center;transition:transform .15s ease;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="wz-card">
                        <h5 style="font-size:12px;color:#1e293b;font-weight:800;text-transform:uppercase;letter-spacing:.8px;border-bottom:1px solid #e2e8f0;padding-bottom:10px;margin-bottom:16px;">
                            📚 MÔN HỌC BẮT BUỘC LÀM ĐIỀU KIỆN CẤP CHỨNG CHỈ
                        </h5>
                        <p style="font-size:12.5px;color:#64748b;margin:-8px 0 14px;">
                            Tích chọn các môn học thuộc chương trình đào tạo mà học viên bắt buộc phải hoàn thành để đủ điều kiện cấp chứng chỉ.
                        </p>
                        <div id="certConditionsContainer">
                            <x-center.empty-state
                                id="certEmptySubjects"
                                icon="fa-book"
                                title="Chưa có môn học hoặc bài thi nào"
                                description="Vui lòng quay lại Bước 2 để thêm môn học vào chương trình."
                                style="display:block;margin:0;padding:24px 16px;"
                            />
                        </div>
                    </div>

                    <div class="wz-nav">
                        <button type="button" class="wz-btn wz-btn-outline" onclick="goStep(2)">← Quay lại</button>
                        <div class="wz-nav-actions" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            @if (isset($editProgram))
                                @if (!empty($programCurrentRevisionId))
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_current')">
                                        <i class="fa fa-save" aria-hidden="true"></i> Lưu và thoát
                                    </button>
                                @endif
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                </button>
                            @else
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o" aria-hidden="true"></i> Lưu bản nháp
                                </button>
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_program')">
                                    <i class="fa fa-save" aria-hidden="true"></i> Lưu và kết thúc
                                </button>
                            @endif
                            <button type="button" class="wz-btn wz-btn-primary" onclick="goStep(4)">Tiếp: Hoàn thành →</button>
                        </div>
                    </div>
                </div>

                <div class="wz-panel" id="step4">
                    <div class="wz-card step4-card">
                        <div class="step4-intro-header">
                            <div class="step4-intro-text">
                                <h4>
                                    <span>{{ isset($editProgram) ? '📝' : '🎉' }}</span>
                                    <span>Kiểm tra & hoàn tất</span>
                                </h4>
                                <p style="color:#64748b;font-size:13px;margin:0">
                                    Kiểm tra lại thông tin trước khi lưu theo trạng thái đã chọn ở bước 1.
                                </p>
                            </div>
                        </div>

                        <div class="summary-card" id="summaryCardContainer">
                        </div>
                    </div>
                    <div class="wz-nav wz-nav-step4" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                        <button type="button" class="wz-btn wz-btn-outline wz-btn-back" onclick="goStep(3)">← Quay lại</button>
                        <div class="wz-nav-actions" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            @if (isset($editProgram))
                                @if (!empty($programCurrentRevisionId))
                                    <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_current')">
                                        <i class="fa fa-save"></i> Lưu và thoát
                                    </button>
                                @endif
                                <button type="button" class="wz-btn wz-btn-primary wz-btn-save" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o"></i> Lưu bản nháp
                                </button>
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('new_version')" title="Lưu nội dung hiện tại thành phiên bản kế tiếp">
                                    <i class="fa fa-plus-circle"></i> Áp dụng & tạo phiên bản mới
                                </button>
                            @else
                                <button type="button" class="wz-btn wz-btn-outline" onclick="submitProgram('save_draft')">
                                    <i class="fa fa-file-text-o"></i> Lưu bản nháp
                                </button>
                                <button type="button" class="wz-btn wz-btn-primary wz-btn-save" onclick="submitProgram('save_program')">
                                    <i class="fa fa-check-circle"></i> Lưu và kết thúc
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

    <dialog id="completionConfigDialog" class="completion-config-dialog" aria-labelledby="completionConfigTitle">
        <form id="completionConfigForm" action="{{ route('ad.center.program.completion_config.store') }}" method="post">
            @csrf
            <header>
                <h3 id="completionConfigTitle">Tạo nhanh điều kiện điểm bài thi</h3>
                <button type="button" class="completion-config-close" data-completion-close aria-label="Đóng">×</button>
            </header>
            <div class="completion-config-body">
                <label for="completionConfigName">Tên cấu hình</label>
                <input class="form-control completion-config-name" id="completionConfigName" name="name" required maxlength="150" placeholder="Ví dụ: Điều kiện hoàn thành khóa học">
                <input type="hidden" name="program_line" value="other">
                <section class="completion-config-fields">
                    <strong class="completion-config-fields-title">Chọn điều kiện áp dụng</strong>
                    <p class="completion-config-fields-intro">Tích điều kiện cần dùng rồi nhập tỷ lệ. Có thể kết hợp các điều kiện cho cùng một bộ.</p>
                    <div class="completion-config-rule-grid">
                        <div class="completion-config-rule" data-completion-condition="attendance_percent">
                            <label class="completion-config-rule-toggle"><input type="checkbox" data-condition-toggle><span>Chuyên cần tối thiểu</span></label>
                            <div class="completion-config-number"><input class="form-control" type="number" id="completionAttendance" name="attendance_percent" aria-label="Tỷ lệ chuyên cần tối thiểu" min="0" max="100" step="1" value="95" required disabled><span>%</span></div>
                        </div>
                        <div class="completion-config-rule" data-completion-condition="homework_percent">
                            <label class="completion-config-rule-toggle"><input type="checkbox" data-condition-toggle><span>Hoàn thành bài tập về nhà</span></label>
                            <div class="completion-config-number"><input class="form-control" type="number" id="completionHomework" name="homework_percent" aria-label="Tỷ lệ hoàn thành bài tập về nhà" min="0" max="100" step="1" value="100" required disabled><span>%</span></div>
                        </div>
                        <div class="completion-config-rule is-enabled" data-completion-condition="midterm_percent">
                            <label class="completion-config-rule-toggle"><input type="checkbox" data-condition-toggle checked><span>Điểm giữa kỳ phải trên</span></label>
                            <div class="completion-config-number"><input class="form-control" type="number" id="completionMidterm" name="midterm_percent" aria-label="Ngưỡng điểm giữa kỳ" min="0" max="99" step="1" value="60" required><span>%</span></div>
                        </div>
                        <div class="completion-config-rule is-enabled" data-completion-condition="final_percent">
                            <label class="completion-config-rule-toggle"><input type="checkbox" data-condition-toggle checked><span>Điểm cuối kỳ phải trên</span></label>
                            <div class="completion-config-number"><input class="form-control" type="number" id="completionFinal" name="final_percent" aria-label="Ngưỡng điểm cuối kỳ" min="0" max="99" step="1" value="60" required><span>%</span></div>
                        </div>
                    </div>
                    <p class="completion-config-help">Điểm thi phải cao hơn ngưỡng đã nhập; đúng bằng ngưỡng chưa đạt.</p>
                </section>
                <p class="completion-config-help">Bộ điều kiện được lưu riêng để chọn lại cho các chương trình khác.</p>
                <p id="completionConfigEditNote" class="completion-config-help" hidden>Lưu bản sửa sẽ tạo một bộ mới; các chương trình đang dùng bộ cũ không thay đổi.</p>
                <p id="completionConfigError" class="text-danger" role="alert" hidden></p>
            </div>
            <footer>
                <x-center.form-button variant="secondary" data-completion-close>Hủy</x-center.form-button>
                <x-center.form-button type="submit" variant="primary" id="completionConfigSave">Lưu và chọn</x-center.form-button>
            </footer>
        </form>
    </dialog>
    <dialog id="programLineDialog" class="program-line-dialog" aria-labelledby="programLineTitle">
        <form method="dialog" id="programLineForm">
            <header>
                <h4 id="programLineTitle">Thêm loại chương trình mới</h4>
                <button type="button" class="program-line-close" data-program-line-close aria-label="Đóng">✕</button>
            </header>
            <div class="program-line-body">
                <div class="program-line-form-group">
                    <label for="quickProgramLineName">
                        Tên loại chương trình <span class="required-star">*</span>
                    </label>
                    <input type="text" class="form-control" id="quickProgramLineName" name="name"
                        placeholder="Ví dụ: Tiếng Nhật Doanh Nghiệp, BJT..." required autocomplete="off">
                </div>
                <div id="quickProgramLineStatus" class="program-line-status" role="alert"></div>
            </div>
            <div class="program-line-footer">
                <button type="button" class="btn-cancel" data-program-line-close>
                    Hủy
                </button>
                <button type="submit" id="btnSaveProgramLine" class="btn-submit">
                    Lưu và chọn
                </button>
            </div>
        </form>
    </dialog>
    <script>
        (function () {
            'use strict';

            const select = document.getElementById('fProgramLine');
            const openBtn = document.getElementById('btnQuickCreateProgramLine');
            const dialog = document.getElementById('programLineDialog');
            const form = document.getElementById('programLineForm');
            const nameInput = document.getElementById('quickProgramLineName');
            const statusEl = document.getElementById('quickProgramLineStatus');
            const saveBtn = document.getElementById('btnSaveProgramLine');

            if (!select || !openBtn || !dialog || !form) return;

            openBtn.addEventListener('click', function () {
                nameInput.value = '';
                statusEl.style.display = 'none';
                statusEl.className = '';
                dialog.showModal();
                nameInput.focus();
            });

            dialog.querySelectorAll('[data-program-line-close]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    dialog.close();
                });
            });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const name = nameInput.value.trim();
                if (!name) {
                    statusEl.style.display = 'block';
                    statusEl.style.color = '#ef4444';
                    statusEl.textContent = 'Vui lòng nhập tên loại chương trình.';
                    nameInput.focus();
                    return;
                }

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
                statusEl.style.display = 'none';

                try {
                    const response = await fetch(@json(route('ad.center.category.quick_create')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            ten: name,
                            loai: @json(\App\Constants\CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
                        })
                    });

                    const payload = await response.json().catch(() => null);

                    if (!response.ok || !payload || !payload.success) {
                        throw new Error(payload?.message || payload?.error || 'Không thể tạo loại chương trình mới.');
                    }

                    const val = payload.slug || String(payload.id);
                    const label = payload.ten || payload.label || name;

                    let existing = Array.from(select.options).find(opt => opt.value === val);
                    if (!existing) {
                        const opt = new Option(label, val, true, true);
                        select.add(opt);
                    }
                    select.value = val;
                    select.dispatchEvent(new Event('change', { bubbles: true }));

                    if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
                        window.CenterFormSelect.sync(select);
                    }

                    dialog.close();
                    if (typeof showWzNotice === 'function') {
                        showWzNotice('Đã thêm loại chương trình "' + label + '" thành công!', 'success');
                    }
                } catch (err) {
                    statusEl.style.display = 'block';
                    statusEl.style.color = '#ef4444';
                    statusEl.textContent = err.message || 'Lỗi khi lưu loại chương trình.';
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = 'Lưu và chọn';
                }
            });
        })();
    </script>
    <script>
        window.programCompletionConfigs = @json($completionConfigs);
    </script>
    <script>
        (function () {
            'use strict';

            const select = document.getElementById('fCompletionConfig');
            const dialog = document.getElementById('completionConfigDialog');
            const form = document.getElementById('completionConfigForm');
            if (!select || !dialog || !form) return;

            const configs = Array.isArray(window.programCompletionConfigs) ? window.programCompletionConfigs.slice() : [];
            const preview = document.getElementById('completionConfigPreview');
            const summary = document.getElementById('completionConfigSummary');
            const hint = document.getElementById('completionConfigHint');
            const createButton = document.getElementById('completionConfigCreate');
            const editButton = document.getElementById('completionConfigEdit');
            const saveButton = document.getElementById('completionConfigSave');
            const error = document.getElementById('completionConfigError');
            const rules = Array.from(form.querySelectorAll('[data-completion-condition]'));
            const editNote = document.getElementById('completionConfigEditNote');
            const dialogTitle = document.getElementById('completionConfigTitle');
            let saving = false;
            let editing = false;

            function selectedConfig() {
                return configs.find(config => String(config.id) === select.value);
            }

            function renderPreview() {
                const config = selectedConfig();
                preview.replaceChildren();
                summary.hidden = !config;
                hint.hidden = !!config;
                (config ? config.lines : []).forEach(text => {
                    const item = document.createElement('li');
                    item.textContent = text;
                    preview.appendChild(item);
                });
                window.CenterFormSelect?.sync(select);
            }

            function refresh(selectedId) {
                const previous = typeof selectedId === 'string' || typeof selectedId === 'number' ? String(selectedId) : select.value;
                select.replaceChildren(new Option('Chưa chọn cấu hình — sử dụng nội dung hiện tại', ''));
                configs.forEach(config => select.add(new Option(config.name, String(config.id))));
                select.value = configs.some(config => String(config.id) === previous) ? previous : '';
                hint.textContent = configs.length
                    ? 'Chọn bộ điều kiện có sẵn hoặc bấm “Tạo nhanh” để tạo bộ mới.'
                    : 'Chưa có bộ điều kiện. Bấm “Tạo nhanh” để thêm.';
                if (previous && !select.value) {
                    hint.textContent = 'Cấu hình trước đó không còn tồn tại. Vui lòng chọn lại.';
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
                renderPreview();
            }

            function closeDialog() {
                if (!saving) dialog.close();
            }

            function updateDialogFields() {
                error.hidden = true;
                rules.forEach(rule => {
                    const checked = rule.querySelector('[data-condition-toggle]').checked;
                    rule.classList.toggle('is-enabled', checked);
                    rule.querySelector('input[type="number"]').disabled = !checked;
                });
            }

            function openDialog(config) {
                editing = !!config;
                form.reset();
                error.hidden = true;
                editNote.hidden = !editing;
                dialogTitle.textContent = editing ? 'Sửa điều kiện điểm bài thi' : 'Tạo nhanh điều kiện điểm bài thi';
                saveButton.textContent = editing ? 'Lưu bản mới và chọn' : 'Lưu và chọn';
                if (config) {
                    const suffix = ' (bản sửa)';
                    form.elements.name.value = config.name.slice(0, 150 - suffix.length) + suffix;
                    rules.forEach(rule => {
                        const field = rule.dataset.completionCondition;
                        const enabled = config[field] !== null && config[field] !== undefined;
                        rule.querySelector('[data-condition-toggle]').checked = enabled;
                        if (enabled) form.elements[field].value = config[field];
                    });
                    updateDialogFields();
                } else {
                    updateDialogFields();
                }
                dialog.showModal();
                document.getElementById('completionConfigName').focus();
            }

            createButton.addEventListener('click', function () {
                openDialog(null);
            });
            editButton.addEventListener('click', function () {
                const config = selectedConfig();
                if (config) openDialog(config);
            });
            rules.forEach(rule => rule.querySelector('[data-condition-toggle]').addEventListener('change', updateDialogFields));
            form.querySelectorAll('[data-completion-close]').forEach(button => button.addEventListener('click', closeDialog));
            dialog.addEventListener('cancel', event => { if (saving) event.preventDefault(); });

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                if (saving || !form.reportValidity()) return;
                if (!rules.some(rule => rule.querySelector('[data-condition-toggle]').checked)) {
                    error.textContent = 'Vui lòng chọn ít nhất một điều kiện hoàn thành.';
                    error.hidden = false;
                    return;
                }
                saving = true;
                saveButton.disabled = true;
                saveButton.textContent = 'Đang lưu…';
                error.hidden = true;
                form.querySelectorAll('[data-completion-close]').forEach(button => { button.disabled = true; });

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(form),
                    });
                    const result = await response.json().catch(() => ({}));
                    if (!response.ok || !result.config) {
                        const message = result.errors ? Object.values(result.errors).flat().join(' ') : result.message;
                        throw new Error(message || 'Không thể lưu cấu hình. Vui lòng thử lại; nếu phiên đăng nhập hết hạn, hãy mở đăng nhập ở tab khác.');
                    }
                    configs.push(result.config);
                    refresh();
                    select.value = String(result.config.id);
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    dialog.close();
                    select.focus();
                } catch (exception) {
                    error.textContent = exception.message || 'Không thể lưu cấu hình. Vui lòng thử lại.';
                    error.hidden = false;
                } finally {
                    saving = false;
                    saveButton.disabled = false;
                    saveButton.textContent = editing ? 'Lưu bản mới và chọn' : 'Lưu và chọn';
                    form.querySelectorAll('[data-completion-close]').forEach(button => { button.disabled = false; });
                }
            });

            select.addEventListener('change', renderPreview);
            window.ProgramCompletionConfig = {
                refresh,
                summary: function () {
                    const config = selectedConfig();
                    return config ? [config.name].concat(config.lines).join('\n') : '';
                },
            };
            refresh();
        })();
    </script>

@include('trungtam.program.partials.create_modals')
@include('trungtam.program.partials.create_scripts')

@include('trungtam.program.partials.create_library_and_lightbox')
@endsection
