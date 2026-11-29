@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('class_setup_asset_fix', '1')
@section('content')
<style>
.ctr-form-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}
.ctr-form-card h4 {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 18px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 10px;
}
.ctr-form-card .form-control,
.ctr-form-card select,
.ctr-form-card input[type="text"],
.ctr-form-card input[type="number"],
.ctr-form-card input[type="date"],
.ctr-form-card textarea {
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    padding: 9px 14px;
    font-size: 13.5px;
    font-weight: 500;
    color: #0f172a;
    background-color: #ffffff;
    outline: none !important;
    transition: all 0.2s ease;
    height: auto;
    box-shadow: none !important;
    max-width: 100%;
    box-sizing: border-box;
}
.ctr-form-card select.form-control,
.ctr-form-card select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 38px !important;
    cursor: pointer;
}
.ctr-form-card .form-control:focus,
.ctr-form-card select:focus,
.ctr-form-card input[type="text"]:focus,
.ctr-form-card input[type="number"]:focus,
.ctr-form-card input[type="date"]:focus,
.ctr-form-card textarea:focus,
.class-code-input input:focus {
    border-color: var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.15) !important;
    outline: none !important;
}
.ctr-form-card .form-control:disabled,
.ctr-form-card .form-control[readonly],
.ctr-form-card select:disabled {
    background-color: #f8fafc !important;
    color: #64748b !important;
    border-color: #e2e8f0 !important;
    cursor: not-allowed;
}
.ctr-lich-row { display: flex; gap: 10px; margin-bottom: 8px; align-items: center; }
.center-class-setup-page { width: 100%; max-width: 100%; box-sizing: border-box; }
.class-edit-section { margin: 0 0 24px; border: 1px solid #dbe4ef; border-radius: 16px; background: #ffffff; box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04); overflow: hidden; width: 100%; max-width: 100%; box-sizing: border-box; }
.class-edit-section > .class-section-toggle { padding: 18px 24px; background: #f8fafc; cursor: pointer; display: flex; align-items: center; justify-content: space-between; width: 100%; box-sizing: border-box; }
.class-edit-section[open] > .class-section-toggle { border-bottom: 1px solid #dbe4ef; background: #f8fafc; }
.class-edit-section-body { padding: 24px; background: #ffffff; width: 100%; max-width: 100%; box-sizing: border-box; }
.class-edit-section-body > .ctr-form-card { padding: 24px !important; border: 1px solid #e2e8f0; border-radius: 14px; background: #ffffff; box-shadow: none; margin-bottom: 24px; }
.class-edit-section-body > .ctr-form-card:last-child { margin-bottom: 0; }
@media (max-width: 991px) {
    .class-edit-section > .class-section-toggle { padding: 16px 20px; }
    .class-edit-section-body { padding: 20px; }
    .class-edit-section-body > .ctr-form-card { padding: 20px !important; margin-bottom: 20px; }
}
@media (max-width: 767px) {
    body, html {
        overflow-x: hidden !important;
        max-width: 100% !important;
        width: 100% !important;
    }
    .right_col {
        padding: 68px 10px 20px !important;
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
    }
    .center-class-setup-page {
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
    }
    .center-class-setup-page,
    .center-class-setup-page * {
        box-sizing: border-box !important;
    }
    .class-edit-section {
        margin: 0 0 16px !important;
        border-radius: 12px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }
    .class-edit-section > .class-section-toggle {
        padding: 14px 14px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .class-edit-section-body {
        padding: 12px 8px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
    }
    .class-edit-section-body > .ctr-form-card {
        padding: 14px 10px !important;
        margin-bottom: 14px !important;
        border-radius: 12px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow-x: hidden !important;
    }
    .ctr-form-card .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .ctr-form-card .row > [class*="col-"] {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-bottom: 12px;
        width: 100% !important;
        max-width: 100% !important;
        float: none !important;
        box-sizing: border-box !important;
    }
    .cps-footer-actions {
        flex-direction: column-reverse !important;
        gap: 10px !important;
        width: 100% !important;
    }
    .cps-footer-actions .ctr-form-header-btn {
        width: 100% !important;
        justify-content: center !important;
        text-align: center !important;
    }
    .class-danger-zone {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
        padding: 16px 14px !important;
    }
    .class-danger-zone-button {
        width: 100% !important;
        justify-content: center !important;
    }
    .student-browser,
    .student-browser-panel,
    .student-browser-selected,
    .student-browser-table {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
        box-sizing: border-box !important;
    }
    .student-browser-table-head {
        display: none !important;
    }
    .student-browser-row {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        gap: 8px !important;
    }
    .class-teacher-list,
    .selected-student-row,
    .gv-row {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .class-mode-panel,
    .class-mode-settings-grid,
    .class-mode-section {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow-x: hidden !important;
    }
    .class-mode-radio-pills {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
    }
    .class-mode-radio-pill {
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .class-weekly-schedule-grid {
        grid-template-columns: 1fr !important;
        width: 100% !important;
    }
}
</style>
<link href="{{ asset('css/center-class-ui.css') }}?v={{ filemtime(public_path('css/center-class-ui.css')) }}" rel="stylesheet">
<link href="{{ asset('css/class-program-schedule.css') }}?v={{ filemtime(public_path('css/class-program-schedule.css')) }}" rel="stylesheet">

<div class="col-md-12 center-class-setup-page">

    <form
        id="editLopForm"
        action="{{ route('ad.center.lhp.update', $lhp->id) }}"
        method="POST"
        enctype="multipart/form-data"
        data-class-setup-form
        data-setup-mode="edit"
        data-class-id="{{ $lhp->id }}"
        data-setup-layout="sections"
        data-teacher-availability-url="{{ route('ad.center.lhp.teachers.availability') }}"
        data-student-schedule-conflicts-url="{{ route('ad.center.lhp.students.schedule_conflicts') }}"
        data-setup-steps='@json($setupStepKeys)'
        data-setup-field-steps='@json($setupFieldSteps)'
        data-setup-error-fields='@json($errors->keys())'
        data-setup-errors='@json($errors->getMessages())'
        novalidate
    >
        @csrf @method('PUT')
        <input type="hidden" name="allow_schedule_conflicts" value="1" data-schedule-conflict-override>

        <x-center.page-header
            title="Chỉnh sửa lớp học"
            :description="$lhp->ten_lop"
            icon="fa-edit"
            :action-url="route('ad.center.lhp.index')"
            action-label="Tất cả các lớp"
            action-icon="fa-arrow-left"
        />

        @if($errors->any())
            <div class="alert alert-danger" style="border-radius:12px;margin-bottom:20px;">
                <h5 style="margin-top:0;font-weight:700;"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Không thể lưu lớp học:</h5>
                <ul style="margin-bottom:0;padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <details class="class-edit-section">
            <summary class="class-section-toggle"><span class="cps-heading"><span class="cps-heading-icon"><i class="fa fa-sliders" aria-hidden="true"></i></span><span><strong>Thông tin – Cấu hình</strong><small>Thông tin chung, lịch học và quy định vận hành lớp</small></span></span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
            <div class="class-edit-section-body">
                @include('trungtam.lophocphan.partials.basic_information')

                <div class="ctr-form-card cps-config-card" data-class-setup-step-panel="{{ $setupStepKeys[1] }}">
                    <h4><span class="ctr-form-card-icon"><i class="fa fa-cogs" aria-hidden="true"></i></span>Cấu hình lớp học</h4>

                    {{-- 1.2.1. Loại hình học tập & Lịch học --}}
                    <div class="form-group">
                        <label>Loại hình học tập <small class="class-setup-help" style="display:inline">(chọn 1, 2 hoặc cả 3)</small></label>
                        @error('loai_hinh_hoc')
                            <div class="class-setup-field-error">{{ $message }}</div>
                        @enderror
                        @include('trungtam.lophocphan.partials.learning_mode_options', [
                            'offlineChecked' => in_array($offlineMode, $errors->any() ? old('loai_hinh_hoc', []) : $loaiHinhHocArr, true),
                            'onlineChecked' => in_array($onlineMode, $errors->any() ? old('loai_hinh_hoc', []) : $loaiHinhHocArr, true),
                            'videoChecked' => in_array($videoMode, $errors->any() ? old('loai_hinh_hoc', []) : $loaiHinhHocArr, true),
                        ])
                    </div>

                    @include('trungtam.lophocphan.partials.offline_learning_config', [
                        'cfgOffline' => $cfgOffline,
                        'trainingFacilities' => $trainingFacilities ?? [],
                        'attendanceRules' => $attendanceRules ?? [],
                    ])

                    @include('trungtam.lophocphan.partials.online_learning_config')

                    @include('trungtam.lophocphan.partials.video_learning_config')

                    {{-- 1.2.2. Số buổi nghỉ phép tối đa của học viên và giáo viên --}}
                    <div class="ctr-form-subsection" style="margin-top:20px;">
                        <div class="ctr-form-subsection-title"><i class="fa fa-calendar-times-o" aria-hidden="true"></i> Quy định số buổi nghỉ phép tối đa</div>
                        <div class="form-group">
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                                <label style="margin:0">Bộ Cấu hình Quy định Báo nghỉ, Dạy bù &amp; Bảo lưu</label>
                                <a href="{{ route('ad.center.cauhinh_baonghi') }}" class="btn btn-default btn-sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-external-link" aria-hidden="true"></i> Mở trang cấu hình báo nghỉ
                                </a>
                            </div>
                            <x-center.form-select
                                id="center_config_baonghi_id"
                                name="center_config_baonghi_id"
                                placeholder="-- Chọn bộ cấu hình quy định --"
                                :selected="old('center_config_baonghi_id', $lhp->center_config_baonghi_id ?? '')"
                                :options="collect($baonghiConfigs ?? [])->map(fn($cfg) => [
                                    'value' => $cfg->id,
                                    'label' => $cfg->ten_cau_hinh,
                                    'attributes' => [
                                        'data-hv-quota' => $cfg->hv_max_leave_days ?? 0,
                                        'data-gv-quota' => $cfg->gv_max_leave_days_monthly ?? 0,
                                    ],
                                ])->values()"
                            />
                            @error('center_config_baonghi_id')
                                <small class="class-setup-field-error">{{ $message }}</small>
                            @enderror
                            <p class="class-setup-help">Chọn bộ quy định ngày nghỉ để áp dụng số buổi có sẵn. Nếu không chọn, nhập trực tiếp số buổi nghỉ tối đa bên dưới.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Số buổi HV nghỉ tối đa <span style="color:#ef4444">*</span></label>
                                    <input type="number" name="so_buoi_hv_nghi_toi_da" id="so_buoi_hv_nghi_toi_da" class="form-control" value="{{ old('so_buoi_hv_nghi_toi_da', $lhp->so_buoi_hv_nghi_toi_da ?? 0) }}" min="0" placeholder="0">
                                    @error('so_buoi_hv_nghi_toi_da')
                                        <small class="class-setup-field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Số buổi GV nghỉ tối đa <span style="color:#ef4444">*</span></label>
                                    <input type="number" name="so_buoi_gv_nghi_toi_da" id="so_buoi_gv_nghi_toi_da" class="form-control" value="{{ old('so_buoi_gv_nghi_toi_da', $lhp->so_buoi_gv_nghi_toi_da ?? 0) }}" min="0" placeholder="0">
                                    @error('so_buoi_gv_nghi_toi_da')
                                        <small class="class-setup-field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 1.2.3. Cấu hình vận hành bổ sung --}}
                    <details class="cps-more-info" style="margin-top:15px;border-top:1px dashed #e2e8f0;padding-top:12px;">
                        <summary style="cursor:pointer;font-weight:600;color:#64748b;font-size:13px;outline:none;">
                            <i class="fa fa-sliders" aria-hidden="true"></i> Cấu hình bổ sung (Sĩ số, Trạng thái, Quyền truy cập, Ghi chú)
                        </summary>
                        <div style="margin-top:15px">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>SV tối thiểu</label>
                                        <input type="number" name="so_sv_toi_thieu" id="cfg_sv_min" class="form-control" value="{{ old('so_sv_toi_thieu', $lhp->so_sv_toi_thieu ?: 1) }}" min="1" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>SV tối đa</label>
                                        <input type="number" name="so_luong_toi_da" id="cfg_sv_max" class="form-control" value="{{ old('so_luong_toi_da', $defaultStudentMaximum) }}" min="{{ $minimumStudentMaximum }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>GV tối thiểu</label>
                                        <input type="number" name="so_gv_toi_thieu" id="cfg_gv_min" class="form-control" value="{{ old('so_gv_toi_thieu', $lhp->so_gv_toi_thieu ?: 1) }}" min="1" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>GV tối đa</label>
                                        <input type="number" name="so_gv_toi_da" id="cfg_gv_max" class="form-control" value="{{ old('so_gv_toi_da', $defaultTeacherMaximum) }}" min="{{ $minimumTeacherMaximum }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Trạng thái</label>
                                        <x-center.form-select
                                            id="edit_trang_thai_select"
                                            name="trang_thai"
                                            :options="collect($classStatuses)->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()"
                                            :selected="old('trang_thai', $lhp->trang_thai)"
                                            :show-placeholder="false"
                                        />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Quyền truy cập</label>
                                        <x-center.form-select
                                            id="edit_visibility_select"
                                            name="visibility"
                                            :options="collect($visibilityOptions)->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()"
                                            :selected="old('visibility', $defaultClassVisibility)"
                                            :show-placeholder="false"
                                        />
                                        @error('visibility')
                                            <small class="class-setup-field-error">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu', $lhp->ghi_chu) }}</textarea>
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </details>

        <div data-class-setup-step-panel="{{ $setupStepKeys[1] }}">
            @include('trungtam.lophocphan.partials.program_schedule', ['programSchedule' => $programSchedule, 'scheduleExpanded' => false])
        </div>

        <details class="class-edit-section">
            <summary class="class-section-toggle"><span class="cps-heading"><span class="cps-heading-icon"><i class="fa fa-users" aria-hidden="true"></i></span><span><strong>Đối tượng tham gia</strong><small>Học viên và giáo viên được phân công cho lớp</small></span></span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
            <div class="class-edit-section-body">
                @include('trungtam.lophocphan.partials.student_assignment', [
                    'sectionTitle' => 'Học viên',
                ])
                @include('trungtam.lophocphan.partials.teacher_assignment', [
                    'sectionTitle' => 'Giáo viên',
                    'primarySelectId' => 'edit_select_id_gv',
                    'secondarySelectId' => 'edit_select_id_gv2',
                    'selectedPrimaryTeacherIds' => old('gv_chinh_select', $primaryTeacherIds),
                    'selectedSecondaryTeacherIds' => old('gv_phu_select', $secondaryTeacherIds),
                ])
            </div>
        </details>

        <div class="class-setup-footer-actions cps-footer-actions">
            <a href="{{ route('ad.center.lhp.index') }}" class="ctr-form-header-btn ctr-form-header-btn-ghost">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> <span>Quay lại</span>
            </a>
            <button
                type="submit"
                id="btn-luu-lop"
                class="ctr-form-header-btn ctr-form-header-btn-solid"
                data-class-setup-submit
            >
                <i class="fa fa-save"></i> <span>Lưu thay đổi</span>
            </button>
        </div>
    </form>

    @include('trungtam.lophocphan.partials.online_session_form')
    <x-center.confirm-modal
        id="programScheduleDeleteModal"
        title="Xác nhận xóa buổi học trực tuyến"
        message="Buổi học trực tuyến sẽ bị xóa hoặc hủy khỏi lịch lớp. Bạn có muốn tiếp tục?"
        confirm-text="Xóa buổi học"
        cancel-text="Hủy"
        type="danger"
    />

    <div class="class-danger-zone">
        <div class="class-danger-zone-icon"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
        <div class="class-danger-zone-copy">
            <h4>Vùng nguy hiểm</h4>
            <p>Xoá lớp học sẽ gỡ bỏ toàn bộ dữ liệu liên quan (buổi học, điểm danh, bài giảng). Hành động này không thể hoàn tác.</p>
        </div>
        <form action="{{ route('ad.center.lhp.destroy', $lhp->id) }}" method="POST" class="class-danger-zone-form" onsubmit="return confirm('Xoá lớp này? Hành động này không thể hoàn tác.')">
            @csrf @method('DELETE')
            <button type="submit" class="class-danger-zone-button"><i class="fa fa-trash"></i> Xoá lớp học</button>
        </form>
    </div>
</div>

@include('trungtam.lophocphan.partials.teacher_quick_create_modal')

<script>
function toggleLoaiHinh() {
    const chkOF = document.getElementById('chk_truc_tiep');
    const chkTT = document.getElementById('chk_truc_tuyen');
    const chkVD = document.getElementById('chk_video');
    const cfgOF = document.getElementById('cfg-truc-tiep');
    const cfgTT = document.getElementById('cfg-truc-tuyen');
    const cfgVD = document.getElementById('cfg-video');
    const conditionOptions = document.getElementById('completion-condition-options');

    if (chkOF && cfgOF) cfgOF.style.display = chkOF.checked ? 'block' : 'none';
    if (chkTT && cfgTT) cfgTT.style.display = chkTT.checked ? 'block' : 'none';
    if (chkVD && cfgVD) cfgVD.style.display = chkVD.checked ? 'block' : 'none';
    if (conditionOptions && cfgVD && conditionOptions.parentElement !== cfgVD) {
        cfgVD.insertBefore(conditionOptions, cfgVD.firstChild.nextSibling);
    }

    syncLichFromLearningModes();
}

function toggleOfflineThuGio(thu, checked) {
    const el = document.getElementById('gio_of_' + thu);

    if (!el) return;

    el.style.display = checked ? 'flex' : 'none';
    syncLichFromLearningModes();
}

function toggleThuGio(thu, checked) {
    const el = document.getElementById('gio_tt_' + thu);

    if (!el) return;

    el.style.display = checked ? 'flex' : 'none';
    syncLichFromLearningModes();
}

function syncLichFromLearningModes() {
    const container = document.getElementById('lich-container');

    if (!container) return;

    container.innerHTML = '';
    const days = ['T2','T3','T4','T5','T6','T7','CN'];
    const seen = {};

    days.forEach(function(thu) {
        ['of', 'tt'].forEach(function(prefix) {
            const chk = document.getElementById('chk_' + prefix + '_' + thu);

            if (!chk || !chk.checked) return;

            const gioRow = document.getElementById('gio_' + prefix + '_' + thu);
            const batDauInput = gioRow ? gioRow.querySelector('input[name="' + prefix + '_lich_thu_gio[' + thu + '][bat_dau]"]') : null;
            const ketThucInput = gioRow ? gioRow.querySelector('input[name="' + prefix + '_lich_thu_gio[' + thu + '][ket_thuc]"]') : null;
            const batDau = batDauInput ? batDauInput.value : '08:00';
            const ketThuc = ketThucInput ? ketThucInput.value : '10:00';
            const key = thu + '|' + batDau + '|' + ketThuc;

            if (seen[key]) return;

            seen[key] = true;
            container.innerHTML +=
                '<input type="hidden" name="lich_thu[]" value="' + thu + '">' +
                '<input type="hidden" name="lich_bat_dau[]" value="' + batDau + '">' +
                '<input type="hidden" name="lich_ket_thuc[]" value="' + ketThuc + '">';
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    toggleLoaiHinh();

    document.querySelectorAll('[name^="tt_lich_thu_gio"], [name^="of_lich_thu_gio"]').forEach(function(input) {
        input.addEventListener('change', syncLichFromLearningModes);
    });

    syncLichFromLearningModes();
});

</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
$(document).ready(function() {
    function initializeSearchableSelect() {
        if (window.CenterSearchableSelect) {
            window.CenterSearchableSelect.sync(document.getElementById('edit_select_id_gv'));
            window.CenterSearchableSelect.sync(document.getElementById('edit_select_id_gv2'));
        }
    }

    initializeSearchableSelect();

    function checkGvLimit() {
        const maxGv = parseInt($('#cfg_gv_max').val()) || 1;
        const countChinh = $('#selected-gv-chinh-list').children().length;
        const countPhu = $('#selected-gv-phu-list').children().length;
        
        if (countChinh + countPhu >= maxGv) {
            const warn = $('<div>').text('⚠ Vượt quá giới hạn tổng số giảng viên đã cấu hình (' + maxGv + ')!')
                .css({
                    position: 'fixed', bottom: '24px', right: '24px', zIndex: 9999,
                    background: '#fee2e2', color: '#b91c1c', padding: '10px 18px',
                    borderRadius: '10px', fontWeight: '600', fontSize: '13px',
                    boxShadow: '0 4px 12px rgba(0,0,0,.12)', border: '1px solid #f87171'
                });
            $('body').append(warn);
            setTimeout(() => warn.fadeOut(400, () => warn.remove()), 2500);
            return false;
        }
        return true;
    }

    function syncGvPhuState() {
        const maxGv = parseInt($('#cfg_gv_max').val()) || 1;
        const secondarySelect = $('#edit_select_id_gv2');

        if (maxGv <= 1) {
            secondarySelect.val('').prop('disabled', true);
        } else {
            secondarySelect.prop('disabled', false);
        }

        initializeSearchableSelect();
    }

    $('#cfg_gv_max').on('input change', syncGvPhuState);
    syncGvPhuState();

    function syncGvEmptyPlaceholders() {
        const chinhEmpty = $('#selected-gv-chinh-list').children().length === 0;
        const phuEmpty = $('#selected-gv-phu-list').children().length === 0;
        $('[data-teacher-list-empty="chinh"]').prop('hidden', !chinhEmpty);
        $('[data-teacher-list-empty="phu"]').prop('hidden', !phuEmpty);
    }

    function addGvRow(type, id, text) {
        const nameAttr = type === 'chinh' ? 'gv_chinh_select[]' : 'gv_phu_select[]';
        const listId = type === 'chinh' ? '#selected-gv-chinh-list' : '#selected-gv-phu-list';
        const badge = type === 'chinh'
            ? '<span class="gv-row-badge gv-row-badge-primary">GV Chính</span>'
            : '<span class="gv-row-badge gv-row-badge-secondary">GV Phụ</span>';
        const safeText = $('<span>').text(text).html();

        $('#gv_row_' + id).remove();

        const row = `
            <div id="gv_row_${id}" data-id="${id}" class="gv-row">
                <input type="hidden" name="${nameAttr}" value="${id}">
                <span class="gv-row-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                <div class="gv-row-body">
                    <span class="gv-row-name">${safeText}</span>${badge}
                </div>
                <button type="button" class="gv-row-remove" onclick="removeGvRow('${id}')" aria-label="Bỏ giảng viên này"><i class="fa fa-times" aria-hidden="true"></i></button>
            </div>
        `;
        $(listId).append(row);

        $('#edit_select_id_gv option[value="'+id+'"]').prop('disabled', true);
        $('#edit_select_id_gv2 option[value="'+id+'"]').prop('disabled', true);
        initializeSearchableSelect();
        syncGvEmptyPlaceholders();
    }

    window.addGvRow = addGvRow;

    window.removeGvRow = function(id) {
        $('#gv_row_' + id).remove();
        $('#edit_select_id_gv option[value="'+id+'"]').prop('disabled', false);
        $('#edit_select_id_gv2 option[value="'+id+'"]').prop('disabled', false);
        initializeSearchableSelect();
        syncGvEmptyPlaceholders();
    };

    function selectTeacher(type, select, data) {
        if (select.disabled) {
            select.value = '';
            window.CenterSearchableSelect?.sync(select);

            return;
        }

        const id = data?.id || select.value;

        if (!id || $('#gv_row_' + id).length) {
            select.value = '';
            window.CenterSearchableSelect?.sync(select);

            return;
        }

        if (!checkGvLimit()) {
            select.value = '';
            window.CenterSearchableSelect?.sync(select);

            return;
        }

        const option = select.options[select.selectedIndex];
        addGvRow(type, id, data?.text || option?.text || 'Giảng viên');
        select.value = '';
        window.CenterSearchableSelect?.sync(select);
    }

    $('#edit_select_id_gv').on('change', function () {
        selectTeacher('chinh', this);
    });

    $('#edit_select_id_gv2').on('change', function () {
        selectTeacher('phu', this);
    });

    function clearQuickTeacherFieldError(fieldId) {
        const input = $('#' + fieldId);
        input.removeClass('is-invalid');
        $('[data-qgv-error-for="' + fieldId + '"]').text('').hide();
    }

    function showQuickTeacherFieldError(fieldId, message) {
        const input = $('#' + fieldId);
        input.addClass('is-invalid');
        $('[data-qgv-error-for="' + fieldId + '"]').text(message).show();
    }

    $('#quickAddGvModal .form-control').on('input change', function () {
        if ($(this).val().trim()) {
            clearQuickTeacherFieldError(this.id);
        }
    });

    $('#qgv-submit').on('click', function () {
        const btn = $(this);
        const hodem = $('#qgv-hodem').val().trim();
        const ten = $('#qgv-ten').val().trim();
        const ma_gv = $('#qgv-ma-gv').val().trim();
        const email = $('#qgv-email').val().trim();
        const password = $('#qgv-password').val();
        const chucdanh = $('#qgv-chucdanh').val().trim();
        const phone = $('#qgv-phone').val().trim();
        
        $('#qgv-error').hide();
        ['qgv-hodem', 'qgv-ten', 'qgv-ma-gv', 'qgv-email', 'qgv-password'].forEach(clearQuickTeacherFieldError);

        const requiredFields = [
            ['qgv-hodem', hodem, 'Vui lòng nhập Họ đệm.'],
            ['qgv-ten', ten, 'Vui lòng nhập Tên.'],
            ['qgv-ma-gv', ma_gv, 'Vui lòng nhập Mã giảng viên.'],
            ['qgv-email', email, 'Vui lòng nhập Email.'],
            ['qgv-password', password, 'Vui lòng nhập mật khẩu.'],
        ];
        const firstInvalid = requiredFields.find(([, value]) => !value);

        requiredFields.forEach(([fieldId, value, message]) => {
            if (!value) {
                showQuickTeacherFieldError(fieldId, message);
            }
        });

        if (firstInvalid) {
            $('#' + firstInvalid[0]).trigger('focus');
            return;
        }

        if (password.length < 6) {
            showQuickTeacherFieldError('qgv-password', 'Mật khẩu phải có ít nhất 6 ký tự.');
            $('#qgv-password').trigger('focus');
            return;
        }
       
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Đang tạo...');
        $.ajax({
            url: "{{ route('ad.center.gv.quick_create') }}",
            method: 'POST',
            data: { _token: "{{ csrf_token() }}", hodem, ten, ma_gv, email, password, chucdanh, phone },
            success: function (res) {
              
                if (res.success) {
                    const keywords = [res.label || '', res.ma_gv || '', email || '', hodem || '', ten || ''].join(' ').toLowerCase();
                    const safeKeywords = $('<div>').text(keywords).html();
                    const safeLabel = $('<div>').text(res.label || '').html();
                    $('#edit_select_id_gv').append(`<option value="${res.id}" data-keywords="${safeKeywords}">${safeLabel}</option>`).val(res.id).trigger('change');
                    $('#edit_select_id_gv2').append(`<option value="${res.id}" data-keywords="${safeKeywords}">${safeLabel}</option>`);
                    window.CenterSearchableSelect?.sync(document.getElementById('edit_select_id_gv2'));
                    $('#qgv-hodem, #qgv-ten, #qgv-ma-gv, #qgv-email, #qgv-password, #qgv-chucdanh, #qgv-phone').val('');
                    $('#quickAddGvModal').modal('hide');
                    const toast = $('<div>').text('✓ Đã thêm giảng viên: ' + res.label)
                        .css({ position: 'fixed', bottom: '24px', right: '24px', zIndex: 9999, background: '#059669', color: '#fff', padding: '12px 20px', borderRadius: '10px', fontWeight: '600', fontSize: '14px', boxShadow: '0 4px 12px rgba(0,0,0,.2)' });
                    $('body').append(toast);
                    setTimeout(() => toast.fadeOut(400, () => toast.remove()), 3000);
                }
            },
            error: function (xhr) { $('#qgv-error').text(xhr.responseJSON?.error || 'Có lỗi xảy ra, vui lòng thử lại.').show(); },
            complete: function () { btn.prop('disabled', false).html('<i class="fa fa-user-plus"></i> Tạo và chọn giảng viên'); }
        });
    });

});
</script>
<script src="{{ asset('js/center-class-student-assignment.js') }}?v={{ filemtime(public_path('js/center-class-student-assignment.js')) }}"></script>
<script src="{{ asset('js/center-class-teacher-assignment.js') }}?v={{ filemtime(public_path('js/center-class-teacher-assignment.js')) }}"></script>
<script src="{{ asset('js/center-class-schedule-config.js') }}?v={{ filemtime(public_path('js/center-class-schedule-config.js')) }}"></script>
<script src="{{ asset('js/center-class-setup-workflow.js') }}?v={{ filemtime(public_path('js/center-class-setup-workflow.js')) }}"></script>
@stop
