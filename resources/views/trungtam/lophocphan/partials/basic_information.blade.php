@if(isset($lhp))
<div class="ctr-form-card" data-class-setup-step-panel="{{ $setupStepKeys[0] }}">
    <h4><span class="ctr-form-card-icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>Thông tin chung</h4>
    <div class="row">
        <div class="col-md-6 col-sm-6">
            <div class="form-group">
                <label>Tên lớp <span style="color:#dc2626">*</span></label>
                <input
                    type="text"
                    name="ten_lop"
                    class="form-control"
                    value="{{ old('ten_lop', $lhp->ten_lop ?? '') }}"
                    data-class-name-input
                    maxlength="255"
                    required
                >
                @error('ten_lop')
                    <small class="class-setup-field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="form-group">
                <label>Ngày bắt đầu <span style="color:#ef4444">*</span></label>
                <x-center.form-date
                    id="ngay_bat_dau"
                    name="ngay_bat_dau"
                    :value="old('ngay_bat_dau', $lhp->ngay_bat_dau ?? '')"
                    :min="!empty($lhp->ngay_bat_dau) && $lhp->ngay_bat_dau < date('Y-m-d') ? $lhp->ngay_bat_dau : date('Y-m-d')"
                    data-initial-val="{{ $lhp->ngay_bat_dau ?? '' }}"
                    required
                />
                @error('ngay_bat_dau')
                    <small class="class-setup-field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="form-group">
                <label>Ngày kết thúc <span style="color:#ef4444">*</span></label>
                <x-center.form-date
                    id="ngay_ket_thuc"
                    name="ngay_ket_thuc"
                    :value="old('ngay_ket_thuc', $lhp->ngay_ket_thuc ?? '')"
                    :min="!empty($lhp->ngay_ket_thuc) && $lhp->ngay_ket_thuc < date('Y-m-d') ? $lhp->ngay_ket_thuc : (!empty($lhp->ngay_bat_dau) ? $lhp->ngay_bat_dau : date('Y-m-d'))"
                    required
                />
                @error('ngay_ket_thuc')
                    <small class="class-setup-field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
    <input type="hidden" name="khoa_hoc_id" id="khoahoc-select" value="{{ old('khoa_hoc_id', $lhp->khoa_hoc_id ?? $assignmentCourseId ?? '') }}">
    @error('khoa_hoc_id')
        <small class="class-setup-field-error">{{ $message }}</small>
    @enderror
    <div id="course-date-info" style="display:none !important;" aria-hidden="true"><span id="course-date-text"></span></div>
    <div id="class-duration-info" style="display:none !important;" aria-hidden="true"><strong id="class-duration-days"></strong></div>

    {{-- Hidden metadata fields preserved during class edit --}}
    <input type="hidden" name="ma_lop" id="ma_lop_hidden" value="{{ old('ma_lop', $lhp->ma_lop ?? '') }}">
    <input type="hidden" name="class_name_mode" id="class_name_mode_select" value="{{ old('class_name_mode', $lhp->class_name_mode ?? $manualClassNameMode) }}">
    <input type="hidden" name="doanh_nghiep_id" id="doanh_nghiep_id_select" value="{{ old('doanh_nghiep_id', $lhp->doanh_nghiep_id ?? '') }}">
    <input type="hidden" name="mo_ta" value="{{ old('mo_ta', $lhp->mo_ta ?? '') }}">
    @php
        $progIds = old('selected_programs', $selectedProgramIds ?? []);
        if (empty($progIds) && !empty($lhp->program_id)) {
            $progIds = [(int)$lhp->program_id];
        }
        $progPositions = old('program_thu_tu', $selectedProgramPositions ?? []);
    @endphp
    <div id="program-checkbox-container" class="class-program-options" style="display:none !important;" aria-hidden="true">
        @foreach($progIds as $pId)
            <div class="class-program-option" data-program-id="{{ $pId }}">
                <input type="hidden" name="selected_programs[]" value="{{ $pId }}">
                <input type="hidden" name="program_thu_tu[{{ $pId }}]" value="{{ $progPositions[$pId] ?? $loop->iteration }}">
            </div>
        @endforeach
    </div>
</div>
@else
<div class="ctr-form-card" data-class-setup-step-panel="{{ $setupStepKeys[0] }}">
    <h4><span class="ctr-form-card-icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span> Thông tin cơ bản</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>Kiểu đặt tên</label>
                <x-center.form-select
                    id="class_name_mode_select"
                    name="class_name_mode"
                    :show-placeholder="false"
                    :selected="old('class_name_mode', $manualClassNameMode)"
                    :options="collect($classNameModes)->map(fn($label, $mode) => ['value' => $mode, 'label' => $label])->values()"
                />
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Mã lớp <span style="color:#dc2626">*</span></label>
                <div class="class-code-input" id="ma_lop_container">
                    <span>{{ $classCodePrefix }}-</span>
                    <input
                        type="text"
                        name="ma_lop_suffix"
                        id="ma_lop_suffix"
                        class="form-control"
                        placeholder="Nhập mã tùy chỉnh"
                        value="{{ old('ma_lop_suffix') }}"
                        maxlength="{{ $classCodeSuffixMaxLength }}"
                        pattern="[A-Za-z0-9][A-Za-z0-9_\-]*"
                        oninput="updateMaLopAndCheck(this.value)"
                        required
                    >
                    <input type="hidden" name="ma_lop" id="ma_lop_hidden" value="{{ old('ma_lop') }}">
                </div>
                <div
                    id="ma_lop_error"
                    class="class-setup-field-error"
                    style="display:{{ $errors->has('ma_lop') || $errors->has('ma_lop_suffix') ? 'block' : 'none' }}"
                >
                    <i class="fa fa-exclamation-triangle"></i>
                    <span id="ma_lop_error_text">{{ $errors->first('ma_lop_suffix') ?: $errors->first('ma_lop') }}</span>
                </div>
                <small id="ma_lop_helper" class="class-setup-help">Cú pháp bắt buộc: Năm - Tháng - Mã tự chọn (tối đa {{ $classCodeSuffixMaxLength }} ký tự)</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>Tên lớp <span style="color:#dc2626">*</span></label>
                <input
                    type="text"
                    name="ten_lop"
                    class="form-control"
                    value="{{ old('ten_lop', '') }}"
                    data-class-name-input
                    maxlength="255"
                >
                @error('ten_lop')
                    <small class="class-setup-field-error">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
    <div class="ctr-form-subsection">
        <div class="ctr-form-subsection-title"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Khóa học &amp; chương trình</div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Khóa học <span style="color:#ef4444">*</span></label>
                    <x-center.searchable-select
                        id="khoahoc-select"
                        name="khoa_hoc_id"
                        placeholder="-- Chọn khóa học --"
                        search-placeholder="Gõ để tìm khóa học..."
                        :required="true"
                        :selected="old('khoa_hoc_id', $assignmentCourseId ?? '')"
                        :options="$khoahocs->map(fn($kh) => [
                            'value' => $kh->id,
                            'label' => $kh->ten,
                            'attributes' => [
                                'data-start' => $kh->ngay_bat_dau_fmt ?? '',
                                'data-end' => $kh->ngay_ket_thuc_fmt ?? '',
                                'data-start-iso' => $kh->ngay_bat_dau_iso ?? '',
                                'data-end-iso' => $kh->ngay_ket_thuc_iso ?? '',
                            ],
                        ])->values()"
                    />
                    @error('khoa_hoc_id')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                    <div id="course-date-info" class="ctr-course-date-info">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <span id="course-date-text">Chọn khóa học ở trên để xem khoảng thời gian áp dụng</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Chương trình học <span style="color:#ef4444">*</span></label>
                    <div id="program-checkbox-container" class="class-program-options is-auto">
                        <span id="program-placeholder" class="class-setup-help">Chọn khóa học để xem chương trình.</span>
                    </div>
                    <div class="class-program-hint class-program-auto-hint">Các chương trình của khóa học được lấy tự động theo đúng thứ tự.</div>
                    @error('selected_programs')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                    @error('program_thu_tu')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="ctr-form-subsection">
        <div class="ctr-form-subsection-title"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Thời gian tổ chức lớp</div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Công ty</label>
                    <x-center.searchable-select
                        id="doanh_nghiep_id_select"
                        name="doanh_nghiep_id"
                        placeholder="-- Không gắn công ty --"
                        :selected="old('doanh_nghiep_id', '')"
                        :options="$companies->map(fn($company) => [
                            'value' => $company->id,
                            'label' => $company->ten . ($company->is_active ? '' : ' (Đã ngừng hoạt động)'),
                        ])->values()"
                    />
                    @error('doanh_nghiep_id')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Ngày bắt đầu lớp học <span style="color:#ef4444">*</span></label>
                    <x-center.form-date
                        id="ngay_bat_dau"
                        name="ngay_bat_dau"
                        :value="old('ngay_bat_dau', '')"
                        :min="date('Y-m-d')"
                        required
                    />
                    @error('ngay_bat_dau')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Ngày kết thúc lớp học <span style="color:#ef4444">*</span></label>
                    <x-center.form-date
                        id="ngay_ket_thuc"
                        name="ngay_ket_thuc"
                        :value="old('ngay_ket_thuc', '')"
                        :min="date('Y-m-d')"
                        required
                    />
                    @error('ngay_ket_thuc')
                        <small class="class-setup-field-error">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </div>
        <div id="class-duration-info" class="ctr-course-date-info" style="display:none;margin-top:0" aria-live="polite">
            <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
            <span>Tổng số ngày tổ chức lớp: <strong id="class-duration-days"></strong> ngày (tính cả ngày bắt đầu và ngày kết thúc).</span>
        </div>
    </div>

    <div class="ctr-form-subsection">
        <div class="ctr-form-subsection-title"><i class="fa fa-picture-o" aria-hidden="true"></i> Ảnh bìa Lớp học (Thumbnail)</div>
        <div class="form-group">
            <div class="class-thumb-dropzone" id="classThumbDropZone">
                <input type="file" name="thumbnail" id="classThumbnailInput" accept="image/*" class="form-control" style="display:none;" onchange="handleClassThumbnailSelect(this)">
                <div id="classThumbPreviewWrapper" class="class-thumb-preview" style="display:none;">
                    <img id="classThumbPreviewImg" src="" alt="Ảnh bìa lớp học">
                </div>
                <div id="classThumbDefaultState" class="class-thumb-default" style="display:flex;">
                    <i class="fa fa-cloud-upload" aria-hidden="true"></i>
                    <div class="class-thumb-copy">
                        <div class="class-thumb-copy-title">Tải lên Ảnh bìa Lớp học (Thumbnail)</div>
                        <div class="class-thumb-copy-hint">PNG, JPG, WEBP (Tối đa 5MB) - Nếu để trống sẽ dùng ảnh mặc định của Khóa học/Chương trình</div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-default class-thumb-pick" onclick="document.getElementById('classThumbnailInput').click();">
                    <i class="fa fa-folder-open" aria-hidden="true"></i> Chọn ảnh
                </button>
            </div>
            @error('thumbnail')
                <small class="class-setup-field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Mô tả --}}
    <div class="form-group">
        <label>Mô tả</label>
        <textarea
            name="mo_ta"
            class="form-control"
            rows="4"
            maxlength="{{ $classDescriptionMaxLength }}"
            placeholder="Mô tả mục tiêu và nội dung chính của lớp"
        >{{ old('mo_ta', '') }}</textarea>
        @error('mo_ta')
            <small class="class-setup-field-error">{{ $message }}</small>
        @enderror
    </div>
</div>
@endif

<script>
    function handleClassThumbnailSelect(input) {
        if (input.files && input.files[0]) {
            let reader = new FileReader();

            reader.onload = function(e) {
                let previewImg = document.getElementById('classThumbPreviewImg');

                if (previewImg) {
                    previewImg.src = e.target.result;
                }

                let previewWrapper = document.getElementById('classThumbPreviewWrapper');

                if (previewWrapper) {
                    previewWrapper.style.display = 'flex';
                }

                let defaultState = document.getElementById('classThumbDefaultState');

                if (defaultState) {
                    defaultState.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
