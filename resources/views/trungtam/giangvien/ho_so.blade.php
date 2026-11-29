@extends("trungtam.center_gv_master")
@section("page_title", "Hồ sơ cá nhân")
@section("content")
@php
    $fullName = trim(($gv->chucdanh ?? '') . ' ' . ($gv->hodem ?? '') . ' ' . ($gv->ten ?? ''));
    $displayFullName = $fullName !== '' ? $fullName : 'Giảng viên';
    $genderOptions = [
        ['value' => '0', 'label' => 'Nam'],
        ['value' => '1', 'label' => 'Nữ'],
    ];
    $selectedGender = ($gv->gioitinh ?? null) !== null && ($gv->gioitinh ?? '') !== ''
        ? (string)$gv->gioitinh
        : '';
@endphp
<style>
.pf-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,.06);margin-bottom:16px}
.pf-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 14px;border-radius:10px;font-size:13px;transition:background .15s}
.pf-row:hover{background:#f8fafc}
.pf-row .lbl{color:#64748b;display:flex;align-items:center;gap:6px}
.pf-row .lbl i{width:16px;color:var(--primary-color,#0D1830)}
.pf-row .val{font-weight:600;color:#1e293b;text-align:right;word-break:break-word}
.pf-edit-form .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:8px 14px;font-size:13px;height:40px;transition:all .2s;box-shadow:none}
.pf-edit-form .form-control:focus{border-color:var(--primary-color,#0D1830);box-shadow:0 0 0 3px rgba(var(--primary-rgb,13,24,48),.1)}
.pf-edit-form .form-control[readonly],
.pf-edit-form .form-control[disabled]{background:#f1f5f9;color:#64748b;cursor:not-allowed;border-color:#e2e8f0}
.pf-edit-form label{font-size:12px;font-weight:600;color:#334155;margin-bottom:4px;display:block}
.pf-edit-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.pf-readonly-hint{font-size:11px;color:#64748b;margin-top:4px;display:block}
@media (max-width: 640px) {
    .pf-edit-grid{grid-template-columns:1fr}
}
</style>

<x-center.page-header
    :title="$displayFullName"
    description="Giảng viên Trung tâm Đào tạo"
    icon="fa-user"
    :badge="!empty($gv->ma_gv) ? 'Mã GV: ' . $gv->ma_gv : null"
>
    <x-slot name="actions">
        <button type="button" class="center-page-header-btn" onclick="toggleGvProfileEdit()">
            <i class="fa fa-pencil" aria-hidden="true"></i>
            <span>Chỉnh sửa hồ sơ</span>
        </button>
    </x-slot>
</x-center.page-header>

<x-center.stat-cards :items="[
    ['count' => $classCount ?? 0, 'label' => 'Lớp dạy', 'icon' => 'fa-users', 'type' => 'success', 'numberColor' => '#10b981'],
    ['count' => $studentCount ?? 0, 'label' => 'Học viên', 'icon' => 'fa-graduation-cap', 'type' => 'info', 'numberColor' => '#3b82f6'],
    ['count' => $sessionCount ?? 0, 'label' => 'Buổi đã dạy', 'icon' => 'fa-calendar-check-o', 'type' => 'primary', 'numberColor' => 'var(--secondary-color, #55708F)'],
    ['count' => $homeworkCount ?? 0, 'label' => 'Bài tập', 'icon' => 'fa-tasks', 'type' => 'warning', 'numberColor' => '#f59e0b'],
]" />

{{-- INFO --}}
<div class="pf-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:12px;flex-wrap:wrap">
        <h5 style="margin:0;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
            <i class="fa fa-user" style="color:var(--primary-color,#0D1830)"></i> Thông tin cá nhân
        </h5>
    </div>
    <div style="display:grid;gap:4px">
        <div class="pf-row"><span class="lbl"><i class="fa fa-user-circle"></i> Họ và tên</span><span class="val">{{ trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) ?: '—' }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-envelope"></i> Email</span><span class="val">{{ $gv->email ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-phone"></i> Điện thoại</span><span class="val">{{ $gv->phone ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-id-badge"></i> Chức danh</span><span class="val">{{ $gv->chucdanh ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-venus-mars"></i> Giới tính</span><span class="val">@if(($gv->gioitinh ?? null) !== null && ($gv->gioitinh ?? '') !== ''){{ (int)$gv->gioitinh === 1 ? 'Nữ' : 'Nam' }}@else — @endif</span></div>
    </div>
</div>

{{-- EDIT FORM (hidden by default) --}}
<div id="editSection" style="display:none">
<div class="pf-card pf-edit-form">
    <h5 style="margin:0 0 16px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
        <i class="fa fa-pencil" style="color:#f59e0b"></i> Chỉnh sửa thông tin
    </h5>
    <form action="/gv/center/ho-so/cap-nhat" method="POST">
        @csrf
        <div class="pf-edit-grid">
            <div class="form-group">
                <label>Họ đệm</label>
                <input type="text" class="form-control" value="{{ $gv->hodem ?? '' }}" readonly disabled>
            </div>
            <div class="form-group">
                <label>Tên</label>
                <input type="text" class="form-control" value="{{ $gv->ten ?? '' }}" readonly disabled>
            </div>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" value="{{ $gv->email ?? '' }}" readonly disabled>
            <span class="pf-readonly-hint"><i class="fa fa-lock" aria-hidden="true"></i> Họ tên và email là thông tin định danh tài khoản, không thể tự chỉnh sửa.</span>
        </div>
        <div class="pf-edit-grid">
            <div class="form-group">
                <label>Điện thoại</label>
                <input type="text" name="phone" class="form-control" value="{{ $gv->phone ?? '' }}">
            </div>
            <div class="form-group">
                <label>Chức danh</label>
                <input type="text" name="chucdanh" class="form-control" value="{{ $gv->chucdanh ?? '' }}">
            </div>
        </div>
        <div class="form-group">
            <x-center.form-select
                id="gvProfileGender"
                name="gioitinh"
                label="Giới tính"
                :options="$genderOptions"
                :selected="$selectedGender"
                placeholder="— Chọn —"
            />
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px">
            <x-center.form-button type="button" variant="secondary" onclick="document.getElementById('editSection').style.display='none'">
                Huỷ
            </x-center.form-button>
            <x-center.form-button type="submit" variant="primary">
                <i class="fa fa-save" aria-hidden="true"></i> Lưu thay đổi
            </x-center.form-button>
        </div>
    </form>
</div>
</div>

<div class="pf-card">
    <h5 style="margin:0 0 14px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
        <i class="fa fa-graduation-cap" style="color:var(--secondary-color,#55708F)"></i> Thông tin giảng dạy
    </h5>
    <div style="display:grid;gap:4px">
        <div class="pf-row"><span class="lbl"><i class="fa fa-building"></i> Khoa</span><span class="val">{{ $gv->tenkhoa ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-briefcase"></i> Bộ môn</span><span class="val">{{ $gv->tenbomon ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-certificate"></i> Học vị</span><span class="val">{{ $gv->hocvi ?? "—" }}</span></div>
        <div class="pf-row"><span class="lbl"><i class="fa fa-star"></i> Học hàm</span><span class="val">{{ $gv->hocham ?? "—" }}</span></div>
    </div>
</div>

<script>
function toggleGvProfileEdit() {
    var editSec = document.getElementById('editSection');
    if (!editSec) return;
    if (editSec.style.display === 'none' || editSec.style.display === '') {
        editSec.style.display = 'block';
        editSec.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        editSec.style.display = 'none';
    }
}
</script>
@endsection
