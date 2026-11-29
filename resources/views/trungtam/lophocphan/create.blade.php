@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('class_setup_asset_fix', '1')
@section('hide_top_errors', true)
@section('content')
<style>
    .ctr-form-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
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
    .ctr-lich-row {
        display: flex;
        gap: 10px;
        margin-bottom: 8px;
        align-items: center;
    }
    @media (max-width: 768px) {
        .center-class-setup-page { padding: 10px 4px; }
        .ctr-form-card { padding: 16px; border-radius: 14px; }
        .ctr-form-card .row > [class*="col-"] { margin-bottom: 12px; }
    }
</style>
<link href="{{ asset('css/center-class-ui.css') }}?v={{ filemtime(public_path('css/center-class-ui.css')) }}" rel="stylesheet">

@section('hide_top_errors', true)

<div class="col-md-12 center-class-setup-page">

    <form
        id="createLopForm"
        action="{{ route('ad.center.lhp.store') }}"
        method="POST"
        enctype="multipart/form-data"
        data-class-setup-form
        data-setup-mode="create"
        data-teacher-availability-url="{{ route('ad.center.lhp.teachers.availability') }}"
        data-student-schedule-conflicts-url="{{ route('ad.center.lhp.students.schedule_conflicts') }}"
        data-setup-steps='@json($setupStepKeys)'
        data-setup-field-steps='@json($setupFieldSteps)'
        data-setup-error-fields='@json($errors->keys())'
        data-setup-errors='@json($errors->getMessages())'
        data-one-on-one-class-type="{{ $oneOnOneClassType }}"
        novalidate
    >
        @csrf
        <input type="hidden" name="setup_request_token" value="{{ $setupRequestToken }}">

        <x-center.page-header
            title="Thêm lớp học mới"
            description="Thiết lập thông tin, lịch học và đội ngũ giảng dạy cho lớp."
            icon="fa-plus-circle"
            :action-url="route('ad.center.lhp.index')"
            action-label="Tất cả các lớp"
            action-icon="fa-arrow-left"
        />

        @include('trungtam.lophocphan.partials.setup_workflow_steps')

        @if(!empty($assignmentRequest))
            <input type="hidden" name="assignment_request_id" value="{{ $assignmentRequest->id }}">
            <div class="alert alert-info" style="border-radius:8px">
                <strong>Đang tạo lớp từ yêu cầu chờ xếp lớp:</strong>
                {{ $assignmentRequest->student_name ?: $assignmentRequest->masv }} - {{ $assignmentRequest->course_name }}
            </div>
        @endif

        @include('trungtam.lophocphan.partials.basic_information')

        <div class="ctr-form-card" data-class-setup-step-panel="{{ $setupStepKeys[1] }}">
            <h4><span class="ctr-form-card-icon"><i class="fa fa-cog" aria-hidden="true"></i></span> Cấu hình</h4>
            <div class="class-config-columns">
                <div class="class-config-group">
                    <div class="class-config-heading">
                        <div class="class-config-group-title"><i class="fa fa-cog" aria-hidden="true"></i> Thiết lập lớp</div>
                    </div>
                    <div class="class-config-grid">
                        <div>
                            <div class="form-group">
                                <label>Phân loại lớp</label>
                                <x-center.form-select
                                    id="class_type_select"
                                    name="class_type"
                                    :show-placeholder="false"
                                    :selected="old('class_type', 'group')"
                                    :options="[
                                        ['value' => 'group', 'label' => 'Lớp đông (sĩ số > 1)'],
                                        ['value' => '11', 'label' => 'Lớp 1:1 (sĩ số tối đa = 1)'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>Trạng thái</label>
                                <x-center.form-select
                                    id="create_trang_thai_select"
                                    name="trang_thai"
                                    :options="collect($createClassStatuses)->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()"
                                    :selected="old('trang_thai', $defaultCreateClassStatus)"
                                    :show-placeholder="false"
                                />
                                @if(!empty($assignmentRequest))
                                    <small style="color:#059669;font-weight:600">Lớp tạo từ yêu cầu xếp lớp sẽ được kích hoạt ngay.</small>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>Quyền truy cập</label>
                                <x-center.form-select
                                    id="create_visibility_select"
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
                    <div class="class-config-group-title">Sĩ số học viên & giáo viên</div>
                    <div class="class-config-grid class-config-grid--capacity">
                        <div>
                            <div class="form-group">
                                <label>SV tối thiểu</label>
                                <input type="number" name="so_sv_toi_thieu" id="cfg_sv_min" class="form-control" value="{{ old('so_sv_toi_thieu', 1) }}" min="1" required>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>SV tối đa</label>
                                <input type="number" name="so_luong_toi_da" id="cfg_sv_max" class="form-control" value="{{ old('so_luong_toi_da', 50) }}" min="1" required>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>GV tối thiểu</label>
                                <input type="number" name="so_gv_toi_thieu" id="cfg_gv_min" class="form-control" value="{{ old('so_gv_toi_thieu', 1) }}" min="1" required>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label>GV tối đa</label>
                                <input type="number" name="so_gv_toi_da" id="cfg_gv_max" class="form-control" value="{{ old('so_gv_toi_da', 1) }}" min="1" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="class-config-group class-config-group--rules">
                    <div>
                        <div class="form-group class-config-rule-select">
                            <div class="class-config-heading">
                                <div class="class-config-group-title">
                                    <i class="fa fa-sliders" style="color:var(--primary-color, #1E3A8A)"></i> Quy định báo nghỉ, dạy bù & bảo lưu
                                </div>
                                <a href="{{ route('ad.center.cauhinh_baonghi') }}" class="btn btn-default btn-sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-external-link" aria-hidden="true"></i> Mở trang cấu hình báo nghỉ
                                </a>
                            </div>
                            <label for="center_config_baonghi_id">Bộ quy định áp dụng</label>
                            <x-center.form-select
                                id="center_config_baonghi_id"
                                name="center_config_baonghi_id"
                                placeholder="-- Chọn bộ cấu hình quy định --"
                                :selected="old('center_config_baonghi_id', $lhp->center_config_baonghi_id ?? '')"
                                :options="collect($baonghiConfigs ?? [])->map(fn($cfg) => [
                                    'value' => $cfg->id,
                                    'label' => $cfg->ten_cau_hinh . ' (Phạm vi: ' . (
                                        $cfg->pham_vi === 'global' ? 'Toàn hệ thống' : (
                                            $cfg->pham_vi === 'class' ? 'Lớp học' : (
                                                $cfg->pham_vi === 'course' ? 'Khóa học' : (
                                                    $cfg->pham_vi === 'program' ? 'Chương trình' : 'Trung tâm'
                                                )
                                            )
                                        )
                                    ) . ')',
                                    'attributes' => [
                                        'data-hv-quota' => $cfg->hv_max_leave_days ?? 0,
                                        'data-gv-quota' => $cfg->gv_max_leave_days_monthly ?? 0,
                                    ],
                                ])->values()"
                            />
                            @error('center_config_baonghi_id')
                                <small class="class-setup-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="class-config-group-title">Giới hạn nghỉ của học viên & giáo viên</div>

                        <div class="class-config-grid class-config-grid--leave">
                            <div>
                                <div class="form-group">
                                    <label>Số buổi HV nghỉ tối đa <span style="color:#ef4444">*</span></label>
                                    <input type="number" name="so_buoi_hv_nghi_toi_da" id="so_buoi_hv_nghi_toi_da" class="form-control" value="{{ old('so_buoi_hv_nghi_toi_da', $lhp->so_buoi_hv_nghi_toi_da ?? '') }}" min="0" placeholder="Nhập số buổi">
                                    @error('so_buoi_hv_nghi_toi_da')
                                        <small class="class-setup-field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <div class="form-group">
                                    <label>Số buổi GV nghỉ tối đa <span style="color:#ef4444">*</span></label>
                                    <input type="number" name="so_buoi_gv_nghi_toi_da" id="so_buoi_gv_nghi_toi_da" class="form-control" value="{{ old('so_buoi_gv_nghi_toi_da', $lhp->so_buoi_gv_nghi_toi_da ?? '') }}" min="0" placeholder="Nhập số buổi">
                                    @error('so_buoi_gv_nghi_toi_da')
                                        <small class="class-setup-field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                                                <p class="class-setup-help class-config-rule-help">Theo bộ quy định đã chọn; chưa chọn thì nhập số buổi nghỉ tối đa.</p>

                        <div id="baonghiConfigPreviewCard" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;padding:16px;margin-top:12px;display:none;box-shadow:0 2px 8px rgba(0,0,0,0.04)">
                            <div style="font-weight:700;font-size:13.5px;color:#1e293b;margin-bottom:12px;display:flex;align-items:center;gap:6px">
                                <i class="fa fa-eye" style="color:#0284c7"></i> Xem trước Thông số Quy định Áp dụng
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:12px">
                                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:12px">
                                    <div style="font-weight:700;font-size:12.5px;color:#1E3A8A;margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                        <i class="fa fa-user-graduate"></i> Quy định Học viên
                                    </div>
                                    <div style="font-size:12px;color:#334155;line-height:1.7">
                                        <div>• Báo trước: <strong id="prevHvMinAdvance">2 tiếng</strong></div>
                                        <div>• Số buổi nghỉ tối đa: <strong id="prevHvMaxLeave">4 buổi</strong></div>
                                        <div>• Nghỉ liên tiếp tối đa: <strong id="prevHvMaxConsecutive">--</strong></div>
                                    </div>
                                </div>
                                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:12px">
                                    <div style="font-weight:700;font-size:12.5px;color:#0284c7;margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                        <i class="fa fa-chalkboard-teacher"></i> Quy định Giảng viên
                                    </div>
                                    <div style="font-size:12px;color:#334155;line-height:1.7">
                                        <div>• Báo trước: <strong id="prevGvMinAdvance">48 giờ</strong></div>
                                        <div>• Số buổi nghỉ tối đa: <strong id="prevGvMaxLeave">4 buổi</strong></div>
                                        <div>• Nghỉ liên tiếp tối đa: <strong id="prevGvMaxConsecutive">--</strong></div>
                                    </div>
                                </div>
                                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:12px">
                                    <div style="font-weight:700;font-size:12.5px;color:#15803d;margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                        <i class="fa fa-calendar-check"></i> Quyền & Lịch Dạy bù
                                    </div>
                                    <div style="font-size:12px;color:#334155;line-height:1.7">
                                        <div>• Báo học bù trước: <strong id="prevMakeupMinAdvance">7 ngày</strong></div>
                                        <div>• Quyền tạo đơn: <strong id="prevMakeupCreators">Quản trị viên / Chuyên viên</strong></div>
                                    </div>
                                </div>
                                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;padding:12px">
                                    <div style="font-weight:700;font-size:12.5px;color:#7c3aed;margin-bottom:6px;display:flex;align-items:center;gap:5px">
                                        <i class="fa fa-pause-circle"></i> Quy định Bảo lưu
                                    </div>
                                    <div style="font-size:12px;color:#334155;line-height:1.7">
                                        <div>• Số lần tối đa: <strong id="prevReservationMaxCount">--</strong></div>
                                        <div>• Số ngày tối đa mỗi lần: <strong id="prevReservationMaxDays">--</strong></div>
                                        <div>• Số buổi đã học tối thiểu: <strong id="prevReservationMinSessions">--</strong></div>
                                        <div>• Kiểm tra trình độ: <strong id="prevReservationAssessmentThreshold">--</strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu') }}</textarea>
            </div>
        </div>

        <div class="ctr-form-card" data-class-setup-step-panel="{{ $setupStepKeys[1] }}">
            <h4><span class="ctr-form-card-icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span> Cấu hình loại hình học tập</h4>

            <div class="form-group">
                <label>Loại hình học tập <small class="class-setup-help" style="display:inline">(chọn 1, 2 hoặc cả 3)</small></label>
                @error('loai_hinh_hoc')
                    <div class="class-setup-field-error">{{ $message }}</div>
                @enderror
                @include('trungtam.lophocphan.partials.learning_mode_options', [
                    'offlineChecked' => is_array(old('loai_hinh_hoc')) && in_array($offlineMode, old('loai_hinh_hoc'), true),
                    'onlineChecked' => is_array(old('loai_hinh_hoc')) && in_array($onlineMode, old('loai_hinh_hoc'), true),
                    'videoChecked' => is_array(old('loai_hinh_hoc')) && in_array($videoMode, old('loai_hinh_hoc'), true),
                ])
            </div>

            @include('trungtam.lophocphan.partials.offline_learning_config', [
                'cfgOffline' => [],
                'trainingFacilities' => $trainingFacilities ?? [],
                'attendanceRules' => $attendanceRules ?? [],
            ])

            @include('trungtam.lophocphan.partials.online_learning_config')

            @include('trungtam.lophocphan.partials.jitsi_permissions')

            @include('trungtam.lophocphan.partials.video_learning_config')
        </div>

        @include('trungtam.lophocphan.partials.teacher_assignment', [
            'primarySelectId' => 'select_id_gv',
            'secondarySelectId' => 'select_id_gv2',
            'selectedPrimaryTeacherIds' => $primaryTeacherIds,
            'selectedSecondaryTeacherIds' => $secondaryTeacherIds,
        ])
        @include('trungtam.lophocphan.partials.student_assignment')

        @include('trungtam.lophocphan.partials.setup_review')

        <div class="class-setup-footer-actions">
            <a href="{{ route('ad.center.lhp.index') }}" class="ctr-form-header-btn ctr-form-header-btn-ghost">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> <span>Quay lại</span>
            </a>
            @include('trungtam.lophocphan.partials.setup_navigation', [
                'submitButtonId' => 'btn-tao-lop',
                'submitIcon' => 'fa fa-check',
                'submitLabel' => 'Tạo lớp học',
            ])
        </div>
    </form>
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

document.addEventListener('DOMContentLoaded', function() { toggleLoaiHinh(); });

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
    document.querySelectorAll('[name^="tt_lich_thu_gio"], [name^="of_lich_thu_gio"]').forEach(function(input) {
        input.addEventListener('change', syncLichFromLearningModes);
    });

    syncLichFromLearningModes();
});

function addLichRow() {
    const html = '<div class="ctr-lich-row">' +
        '<select name="lich_thu[]" class="form-control" style="width:120px"><option value="">-- Thứ --</option><option value="T2">Thứ 2</option><option value="T3">Thứ 3</option><option value="T4">Thứ 4</option><option value="T5">Thứ 5</option><option value="T6">Thứ 6</option><option value="T7">Thứ 7</option><option value="CN">Chủ nhật</option></select>' +
        '<input type="time" name="lich_bat_dau[]" class="form-control" style="width:130px" value="08:00"><span>→</span>' +
        '<input type="time" name="lich_ket_thuc[]" class="form-control" style="width:130px" value="10:00">' +
        '<button type="button" class="btn btn-xs btn-danger" style="border-radius:6px" onclick="$(this).parent().remove()"><i class="fa fa-trash"></i></button></div>';
    $('#lich-container').append(html);
}

let checkMaLopTimer;

function updateMaLopAndCheck(val) {
    const suffix = val.trim();
    const fullMaLop = suffix !== '' ? '{{ $classCodePrefix }}-' + suffix : '';
    document.getElementById('ma_lop_hidden').value = fullMaLop;

    if (suffix === '') {
        $('#ma_lop_error').hide();
        $('#ma_lop_helper').show();
        $('#ma_lop_container').css('border-color', '#e2e8f0');

        return;
    }

    clearTimeout(checkMaLopTimer);
    checkMaLopTimer = setTimeout(() => {
        $.post("{{ route('ad.center.lhp.check_ma_lop') }}", {
            _token: "{{ csrf_token() }}",
            ma_lop: fullMaLop
        }, function(res) {
            if (res.exists) {
                $('#ma_lop_error_text').text('Mã lớp này đã tồn tại trong hệ thống.');
                $('#ma_lop_error').show();
                $('#ma_lop_helper').hide();
                $('#ma_lop_container').css('border-color', '#ef4444');
            } else {
                $('#ma_lop_error').hide();
                $('#ma_lop_helper').show();
                $('#ma_lop_container').css('border-color', '#e2e8f0');
            }
        });
    }, 400);
}

$(document).ready(function() {
    $('#createLopForm').on('submit', function(e) {
        if ($('#ma_lop_error').is(':visible')) {
            e.preventDefault();
            const container = $('#ma_lop_container');
            $('#ma_lop_suffix').focus();
            $('html, body').animate({
                scrollTop: container.offset().top - 150
            }, 300);

            container.fadeOut(150).fadeIn(150).fadeOut(150).fadeIn(150);

            return false;
        }
    });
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
        data: {
            _token: "{{ csrf_token() }}",
            hodem, ten, ma_gv, email, password, chucdanh, phone
        },
        success: function (res) {

            if (res.success) {
                const keywords = [res.label || '', res.ma_gv || '', email || '', hodem || '', ten || ''].join(' ').toLowerCase();
                const safeKeywords = $('<div>').text(keywords).html();
                const safeLabel = $('<div>').text(res.label || '').html();
                $('#select_id_gv').append(`<option value="${res.id}" data-keywords="${safeKeywords}">${safeLabel}</option>`).val(res.id).trigger('change');
                $('#select_id_gv2').append(`<option value="${res.id}" data-keywords="${safeKeywords}">${safeLabel}</option>`);
                window.CenterSearchableSelect?.sync(document.getElementById('select_id_gv2'));
                $('#qgv-hodem, #qgv-ten, #qgv-ma-gv, #qgv-email, #qgv-password, #qgv-chucdanh, #qgv-phone').val('');
                $('#quickAddGvModal').modal('hide');

                const toast = $('<div>').text('✓ Đã thêm giảng viên: ' + res.label)
                    .css({
                        position: 'fixed', bottom: '24px', right: '24px', zIndex: 9999,
                        background: '#059669', color: '#fff', padding: '12px 20px',
                        borderRadius: '10px', fontWeight: '600', fontSize: '14px',
                        boxShadow: '0 4px 12px rgba(0,0,0,.2)'
                    });

                $('body').append(toast);
                setTimeout(() => toast.fadeOut(400, () => toast.remove()), 3000);
            }
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.error || 'Có lỗi xảy ra, vui lòng thử lại.';
            $('#qgv-error').text(msg).show();
        },
        complete: function () {
            btn.prop('disabled', false).html('<i class="fa fa-user-plus"></i> Tạo và chọn giảng viên');
        }
    });
});

</script>
@include('trungtam.lophocphan.partials.program_selector_scripts')
<script>
$(document).ready(function() {
    const oneOnOneClassType = document.getElementById('createLopForm').dataset.oneOnOneClassType;
    const maximumStudentInput = $('#cfg_sv_max');

    $('#class_type_select').on('change', function() {
        const type = $(this).val();

        if (type === oneOnOneClassType) {
            $('#cfg_sv_min').val(1).attr('readonly', true);
            maximumStudentInput.val(1).attr('readonly', true);

            const currentSvCount = $('#selected-sv-list').children().length;

            if (currentSvCount > 1) {
                alert('Lưu ý: Lớp 1:1 chỉ hỗ trợ tối đa 1 học viên. Bạn hiện đang chọn ' + currentSvCount + ' học viên.');
            }

        } else {
            $('#cfg_sv_min').attr('readonly', false);
            maximumStudentInput.attr('readonly', false);

            if (maximumStudentInput.val() === '1') {
                maximumStudentInput.val(50);
            }
        }

        maximumStudentInput.trigger('change');
    });
    function initializeSearchableSelect() {
        if (window.CenterSearchableSelect) {
            window.CenterSearchableSelect.sync(document.getElementById('select_id_gv'));
            window.CenterSearchableSelect.sync(document.getElementById('select_id_gv2'));
        }
    }

    initializeSearchableSelect();
    @if(!empty($assignmentCourseId))
        document.getElementById('khoahoc-select')?.dispatchEvent(new Event('change', {bubbles: true}));
    @endif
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
        const secondarySelect = $('#select_id_gv2');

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
        $('#select_id_gv option[value="'+id+'"]').prop('disabled', true);
        $('#select_id_gv2 option[value="'+id+'"]').prop('disabled', true);
        initializeSearchableSelect();
        syncGvEmptyPlaceholders();
    }

    window.addGvRow = addGvRow;

    window.removeGvRow = function(id) {
        $('#gv_row_' + id).remove();
        $('#select_id_gv option[value="'+id+'"]').prop('disabled', false);
        $('#select_id_gv2 option[value="'+id+'"]').prop('disabled', false);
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

    $('#select_id_gv').on('change', function () {
        selectTeacher('chinh', this);
    });

    $('#select_id_gv2').on('change', function () {
        selectTeacher('phu', this);
    });
});

const rawBaoNghiConfigs = @json($baonghiConfigs ?? []);

let activeConfigHvOriginal = 0;
let activeConfigGvOriginal = 0;

function renderBaoNghiConfigPreview(configId) {
    const card = document.getElementById('baonghiConfigPreviewCard');
    if (!configId) {
        if (card) card.style.display = 'none';
        return;
    }

    const cfg = rawBaoNghiConfigs.find(c => c.id == configId);
    if (!cfg) {
        if (card) card.style.display = 'none';
        return;
    }

    if (card) card.style.display = 'block';

    activeConfigHvOriginal = parseInt(cfg.hv_max_leave_days || 0, 10);
    activeConfigGvOriginal = parseInt(cfg.gv_max_leave_days_monthly || 0, 10);

    document.getElementById('prevHvMinAdvance').innerText = '2 tiếng';
    document.getElementById('prevHvMaxConsecutive').innerText = cfg.hv_max_consecutive_days ? cfg.hv_max_consecutive_days + ' buổi' : 'Không giới hạn';

    document.getElementById('prevGvMinAdvance').innerText = (cfg.gv_min_advance_hours || 0) + ' giờ';
    document.getElementById('prevGvMaxConsecutive').innerText = cfg.gv_max_consecutive_days ? cfg.gv_max_consecutive_days + ' buổi' : 'Không giới hạn';

    document.getElementById('prevMakeupMinAdvance').innerText = (cfg.makeup_min_advance_days || 0) + ' ngày';
    document.getElementById('prevMakeupCreators').innerText = 'Quản trị viên / Chuyên viên';

    document.getElementById('prevReservationMaxCount').textContent = cfg.hv_baoluu_max_count != null
        ? cfg.hv_baoluu_max_count + ' lần' : 'Theo cấu hình mặc định';
    document.getElementById('prevReservationMaxDays').textContent = cfg.hv_baoluu_max_days != null
        ? cfg.hv_baoluu_max_days + ' ngày' : 'Theo cấu hình mặc định';
    document.getElementById('prevReservationMinSessions').textContent = cfg.hv_baoluu_min_sessions != null
        ? cfg.hv_baoluu_min_sessions + ' buổi' : 'Theo cấu hình mặc định';
    const assessmentThresholdDays = cfg.hv_baoluu_nguong_ngay_kiem_tra_trinh_do;
    document.getElementById('prevReservationAssessmentThreshold').textContent = assessmentThresholdDays == null
        ? 'Theo cấu hình mặc định'
        : Number(assessmentThresholdDays) > 0
            ? 'Từ ngày thứ ' + (Number(assessmentThresholdDays) + 1)
            : 'Không yêu cầu theo số ngày';

    updateDynamicPreviewValues();
}

function updateDynamicPreviewValues() {
    const currentHvVal = parseInt($('#so_buoi_hv_nghi_toi_da').val() || 0, 10);
    const currentGvVal = parseInt($('#so_buoi_gv_nghi_toi_da').val() || 0, 10);

    const hvEl = document.getElementById('prevHvMaxLeave');
    if (hvEl) {
        let text = currentHvVal + ' buổi';
        if (activeConfigHvOriginal > 0 && currentHvVal !== activeConfigHvOriginal) {
            text += ' <span style="background:#fef3c7;color:#b45309;font-size:11px;padding:2px 6px;border-radius:4px;font-weight:600;margin-left:4px"><i class="fa fa-pencil"></i> Đã tùy chỉnh</span>';
        }
        hvEl.innerHTML = text;
    }

    const gvEl = document.getElementById('prevGvMaxLeave');
    if (gvEl) {
        let text = currentGvVal + ' buổi';
        if (activeConfigGvOriginal > 0 && currentGvVal !== activeConfigGvOriginal) {
            text += ' <span style="background:#fef3c7;color:#b45309;font-size:11px;padding:2px 6px;border-radius:4px;font-weight:600;margin-left:4px"><i class="fa fa-pencil"></i> Đã tùy chỉnh</span>';
        }
        gvEl.innerHTML = text;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const sel = document.getElementById('center_config_baonghi_id');

    $('#center_config_baonghi_id').on('change', function() {
        renderBaoNghiConfigPreview(this.value);
    });

    if (sel) renderBaoNghiConfigPreview(sel.value);

    $('#so_buoi_hv_nghi_toi_da, #so_buoi_gv_nghi_toi_da').on('input change', function() {
        updateDynamicPreviewValues();
    });
});
</script>
<script src="{{ asset('js/center-class-student-assignment.js') }}?v={{ filemtime(public_path('js/center-class-student-assignment.js')) }}"></script>
<script src="{{ asset('js/center-class-teacher-assignment.js') }}?v={{ filemtime(public_path('js/center-class-teacher-assignment.js')) }}"></script>
<script src="{{ asset('js/center-class-schedule-config.js') }}?v={{ filemtime(public_path('js/center-class-schedule-config.js')) }}"></script>
<script src="{{ asset('js/center-class-setup-workflow.js') }}?v={{ filemtime(public_path('js/center-class-setup-workflow.js')) }}"></script>
@stop
