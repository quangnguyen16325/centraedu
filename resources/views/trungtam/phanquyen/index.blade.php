@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@php
    $suppressGlobalFlashModal = true;
@endphp
@section('content')
<style>
/* ─── Action buttons ─── */
.pdt-btn-edit,.pdt-btn-del{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;border:0;border-radius:9px;font-size:13px;cursor:pointer;transition:.18s}
.pdt-btn-edit{background:#f1f5f9;color:#64748b}
.pdt-btn-edit:hover{background:#e2e8f0;color:#334155;transform:translateY(-1px)}
.pdt-btn-edit.is-enable{background:#d1fae5;color:#047857}
.pdt-btn-edit.is-enable:hover{background:#a7f3d0;color:#065f46}
.pdt-btn-del{background:#fee2e2;color:#dc2626}
.pdt-btn-del:hover{background:#fecaca;color:#b91c1c}
.pdt-btn-edit:focus-visible,.pdt-btn-del:focus-visible,.pdt-modal-close:focus-visible,.btn-outline:focus-visible,.btn-red:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(148,163,184,.25)}
/* ─── Flash ─── */
.right_col>.alert{margin-right:19px;margin-left:19px;border-radius:12px!important}
.pdt-flash{position:relative;display:flex;align-items:center;min-height:52px;margin:0 0 24px;padding:13px 48px 13px 20px;border:1px solid #a7f3d0;border-left:4px solid #059669;border-radius:10px;background:#ecfdf5;color:#065f46;font-size:13px;font-weight:600}.pdt-flash.is-error{border-color:#fecaca;border-left-color:#dc2626;background:#fef2f2;color:#991b1b}.pdt-flash-close{position:absolute;top:50%;right:14px;transform:translateY(-50%);width:30px;height:30px;padding:0;border:0;border-radius:7px;background:transparent;color:currentColor;font-size:20px;line-height:1;opacity:.35;cursor:pointer}.pdt-flash-close:hover{background:rgba(15,23,42,.06);opacity:.7}.pdt-flash-close:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(5,150,105,.16)}
/* ─── Table ─── */
.pdt-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 20px}
.pdt-table{width:100%;min-width:920px;border-collapse:collapse;font-size:13px}
.pdt-table th{text-align:left;padding:10px 12px;font-size:11px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:600;white-space:nowrap}
.pdt-table td{padding:10px 12px;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle}
.pdt-table tr:hover td{background:#f8fafc}
.pdt-table tr:last-child td{border-bottom:none}
/* ─── Badges ─── */
.pdt-wrap .ch-col-nowrap{white-space:nowrap!important}.pdt-wrap .rpt-badge{display:inline-flex;align-items:center;justify-content:center;min-width:90px;height:26px;padding:0 12px;font-size:11px;font-weight:600;border-radius:6px;box-sizing:border-box;line-height:1;text-align:center}.pdt-wrap .rpt-badge-green{background:#d1fae5;color:#065f46}.pdt-wrap .rpt-badge-yellow{background:#fef3c7;color:#92400e}.pdt-wrap .rpt-badge-red{background:#fee2e2;color:#991b1b}.pdt-wrap .rpt-badge-blue{background:#dbeafe;color:#1e40af}
.pdt-wrap .center-filter-search-input:focus,.pdt-wrap .center-form-select__button:focus,.pdt-wrap .center-ss__button:focus,.pdt-wrap .center-form-select.is-open .center-form-select__button,.pdt-wrap .center-ss.is-open .center-ss__button{border-color:var(--primary-color,#1E3A8A)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.14)!important;outline:none!important}
/* ─── Empty ─── */
.pdt-empty{text-align:center;padding:48px;color:#94a3b8}
.pdt-empty-icon{display:block;margin-bottom:12px;color:#8b1e1e;font-size:48px}
.pdt-table-scroll{width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-width:thin;scrollbar-color:#94a3b8 #f1f5f9}
.pdt-table-scroll::-webkit-scrollbar{height:8px}
.pdt-table-scroll::-webkit-scrollbar-track{background:#f1f5f9}
.pdt-table-scroll::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:999px}
.pdt-table-scroll-hint{display:none;align-items:center;gap:8px;padding:8px 12px;margin-bottom:12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;color:#64748b;font-size:12px;font-weight:600}
@media (max-width:1024px){.pdt-table-scroll-hint{display:flex}}
.pdt-wrap .center-filter-content{gap:16px!important}
.pdt-wrap .center-filter-fields > *{flex:1 1 230px!important;min-width:220px!important;max-width:300px!important}
.pdt-wrap .center-filter-search-box{flex:0 1 340px!important;min-width:280px!important;max-width:360px!important}
.pdt-cell-center{text-align:center !important}.pdt-status-wrap{display:flex;width:100%;align-items:center;justify-content:center}.pdt-actions-heading{width:100px;text-align:center !important}
.pdt-person{display:flex;align-items:center;min-width:0}
.pdt-email{color:#1e293b;text-decoration:none;overflow-wrap:anywhere}.pdt-email:hover{color:var(--primary-color,#1E3A8A);text-decoration:underline}
.pdt-muted{color:#94a3b8;font-size:12px}
.pdt-action-group{display:flex;gap:5px;justify-content:center}.pdt-inline-form{margin:0}
/* ─── Modal ─── */
.pdt-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.45);z-index:9999;align-items:center;justify-content:center}
.pdt-overlay.open{display:flex}
.pdt-modal-close{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;background:transparent;border:0;font-size:25px;cursor:pointer;color:#64748b;line-height:1}
.pdt-modal-close:hover,.pdt-modal-close:focus{background:transparent;color:#334155;outline:0}
/* ─── Modal Edit ─── */
.pdt-modal-lg { background:#fff; border-radius:16px; max-width:600px; width:calc(100% - 32px); box-shadow:0 25px 50px rgba(0,0,0,.3); display:flex; flex-direction:column; margin:40px auto; max-height:90vh; overflow:hidden; }
.pdt-modal-hdr-lg { width:100%; padding:16px 20px; border-bottom:1px solid #e2e8f0; background:#f8fafc; display:flex!important; justify-content:space-between; align-items:center; }
.pdt-modal-hdr-lg .title-bar { display:flex;align-items:center;gap:9px;flex:1;margin:0;font-size:16px;font-weight:600;color:#1e293b;text-align:left; }
.pdt-modal-hdr-lg .pdt-modal-close{flex:0 0 34px;float:none;margin:0 0 0 auto}
.pdt-modal-body-lg { display:flex; padding:0; flex:1; overflow:hidden; }
.pdt-modal-right { flex:1; display:flex; flex-direction:column; overflow-y:auto; }
.pdt-right-hdr { background:#e2e8f0; padding:12px 24px; font-size:14px; font-weight:600; color:#475569; position:sticky; top:0; z-index:10; }
.pdt-right-form { padding:24px; }
.frm-row { display:flex; align-items:flex-start; margin-bottom:16px; min-height:38px; }
.frm-lbl { width:120px; text-align:right; padding:13px 16px 0 0; font-size:13px; color:#475569; flex-shrink:0; }
.frm-inp { flex:1; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.frm-req { color:#ef4444; }
.frm-inp input:focus, .frm-inp select:focus, .frm-inp textarea:focus { outline:0;border-color:#8b1e1e !important;box-shadow:0 0 0 3px rgba(139,30,30,.15) !important; }
.pdt-form-errors{margin:0 0 18px;padding:13px 15px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;font-size:12px;line-height:1.5}.pdt-form-errors strong{display:flex;align-items:center;gap:7px;margin-bottom:5px;font-size:13px}.pdt-form-errors ul{margin:0;padding-left:20px}.pdt-form-errors li+li{margin-top:2px}
.pdt-modal-ftr-lg{padding:12px 20px;border-top:1px solid #e2e8f0;background:#fff;display:flex;justify-content:flex-end;gap:12px}
.pdt-modal-ftr-lg button{padding:10px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:8px}
.btn-outline{background:#fff;border:1px solid #cbd5e1;color:#475569}
.btn-outline:hover{background:#f8fafc;color:#1e293b}
.btn-red{background:#8b1e1e;border:1px solid #8b1e1e;color:#fff}
.btn-red:hover{background:#6f1717;border-color:#6f1717}
#deleteStaffModal .center-confirm-dialog{width:min(100%,460px);border-radius:16px}
#deleteStaffModal .center-confirm-header{gap:12px;padding:20px 22px 14px;font-size:17px}
#deleteStaffModal .center-confirm-icon{width:38px;height:38px;font-size:18px}
#deleteStaffModal .center-confirm-content{padding:0 22px 20px;font-size:13px}
#deleteStaffModal .center-confirm-actions{gap:10px;padding:16px 22px}
#deleteStaffModal .center-confirm-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:130px;height:42px;padding:0 17px;border-radius:10px;font-size:13px;font-weight:700;transition:.18s}
#deleteStaffModal .center-confirm-button:hover{transform:translateY(-1px)}
#deleteStaffModal .center-confirm-button:disabled{cursor:not-allowed;opacity:.65;transform:none}
#deleteStaffModal .center-confirm-button:focus-visible{outline:3px solid rgba(100,116,139,.2);outline-offset:2px}
#deleteStaffModal .center-confirm-button-primary.danger{border-color:#8b1e1e;background:#8b1e1e;box-shadow:0 7px 16px rgba(139,30,30,.18)}
#deleteStaffModal .center-confirm-button-primary.danger:hover{border-color:#6f1717;background:#6f1717}
#deleteStaffCancel{min-width:88px;padding-right:14px;padding-left:14px}

@media (max-width:767px){
    .pdt-card{padding:12px;border-radius:14px}
    .pdt-table{min-width:880px}
    .pdt-wrap .center-filter-fields > *,
    .pdt-wrap .center-filter-search-box{width:100%!important;min-width:100%!important;max-width:100%!important;flex:1 1 100%!important}
    .pdt-modal-lg{width:calc(100% - 24px);margin:12px auto;max-height:calc(100vh - 24px)}
    .pdt-modal-hdr-lg{gap:10px;padding:15px 16px}
    .pdt-modal-hdr-lg .title-bar{min-width:0;white-space:nowrap;font-size:15px}
    .pdt-right-form{padding:20px 16px}
    .frm-row{display:block;margin-bottom:18px}
    .frm-lbl{width:100%;padding:0 0 7px;text-align:left}
    .frm-inp{display:block;width:100%}
    .frm-inp .form-control,
    .frm-inp .center-form-select{width:100%!important;max-width:none!important}
    .frm-inp .center-form-select__button{width:100%!important}
    .pdt-modal-ftr-lg{padding:12px 16px}
}
</style>

<div class="col-md-12">
<div class="pdt-wrap">

@if(session('flash_message') || session('success'))
    <div class="pdt-flash" role="status" aria-live="polite">
        <span>{{ session('flash_message') ?: session('success') }}</span>
        <button type="button" class="pdt-flash-close" aria-label="Đóng thông báo" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif
@if(session('error_message') || session('error') || $errors->any())
    <div class="pdt-flash is-error" role="status" aria-live="polite">
        <span>{{ session('error_message') ?: session('error') ?: 'Vui lòng kiểm tra lại thông tin nhập vào.' }}</span>
        <button type="button" class="pdt-flash-close" aria-label="Đóng thông báo" onclick="this.parentElement.remove()">&times;</button>
    </div>
@endif

<x-center.page-header title="Phân quyền trung tâm" description="Quản lý nhân sự được phép truy cập Admin Trung tâm" icon="key" :badge="number_format($permissions->total())">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('modalAdd').classList.add('open')" class="center-page-header-btn">
            <i class="fa fa-plus"></i><span>Thêm phân quyền</span>
        </button>
    </x-slot:actions>
</x-center.page-header>

<x-center.filter-bar :action="route('ad.center.phanquyen')" method="GET" title="Bộ lọc phân quyền"
    searchName="keyword" searchLabel="Từ khóa tìm kiếm" :searchValue="$filters['keyword'] ?? ''"
    searchPlaceholder="Nhập tên, email..." :resetUrl="route('ad.center.phanquyen')">
    <x-slot:fields>
        <div class="center-filter-field"><x-center.form-select id="roleFilter" name="vai_tro" label="Vai trò" :options="$roleFilterOptions" :selected="(string)($filters['vai_tro'] ?? '')" placeholder="Tất cả vai trò" /></div>
        <div class="center-filter-field"><x-center.form-select id="statusFilter" name="trang_thai" label="Trạng thái" :options="$statusFilterOptions" :selected="(string)($filters['trang_thai'] ?? '')" placeholder="Tất cả trạng thái" /></div>
    </x-slot:fields>
</x-center.filter-bar>

@if(!$permissions->isEmpty())
<div class="pdt-table-scroll-hint">
    <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
</div>
@endif
<div class="pdt-card">
@if($permissions->isEmpty())
    <div class="pdt-empty">
        <i class="fa fa-users pdt-empty-icon"></i>
        Chưa có tài khoản phân quyền nào
    </div>
@else
<div class="pdt-table-scroll">
<table class="pdt-table">
    <thead>
        <tr>
            <th>Họ tên</th>
            <th>Email</th>
            <th class="pdt-cell-center">Vai trò</th>
            <th class="pdt-cell-center">Trạng thái</th>
            <th>Ngày tạo</th>
            <th class="pdt-actions-heading">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($permissions as $p)
        <tr>
            <td class="pdt-name-cell"><strong>{{ $p->ho_ten ?? '—' }}</strong></td>
            <td class="pdt-email-cell"><a href="mailto:{{ $p->email }}" class="pdt-email">{{ $p->email }}</a></td>
            <td class="ch-col-nowrap pdt-cell-center pdt-role-cell">
                <span class="rpt-badge {{ 'info' === $p->role_type ? 'rpt-badge-blue' : ('warning' === $p->role_type ? 'rpt-badge-yellow' : 'rpt-badge-red') }}">{{ $p->role_label }}</span>
            </td>
            <td class="ch-col-nowrap pdt-cell-center pdt-status-cell">
                <div class="pdt-status-wrap">
                    <span class="rpt-badge {{ $p->trang_thai ? 'rpt-badge-green' : 'rpt-badge-red' }}">
                        {{ $p->trang_thai ? 'Hoạt động' : 'Đã khóa' }}
                    </span>
                </div>
            </td>
            <td class="pdt-muted pdt-created-cell">{{ $p->created_at_formatted }}</td>
            <td class="pdt-actions-cell">
                <div class="pdt-action-group">
                    <form action="{{ route('ad.center.phanquyen.toggle', $p->id) }}" method="POST" class="pdt-form-inline">
                        @csrf
                        <button type="submit" class="pdt-btn-edit {{ $p->trang_thai ? '' : 'is-enable' }}" title="{{ $p->trang_thai ? 'Khóa tài khoản' : 'Kích hoạt tài khoản' }}">
                            <i class="fa {{ $p->trang_thai ? 'fa-lock' : 'fa-unlock' }}"></i>
                        </button>
                    </form>
                    @if($p->email !== session('emailtrungtam') && $p->email !== 'admin@vku.udn.vn')
                    <button type="button" class="pdt-btn-del" title="Xóa tài khoản" data-delete-staff data-delete-url="{{ route('ad.center.phanquyen.destroy', $p->id) }}" data-delete-name="{{ $p->ho_ten ?? $p->email }}">
                        <i class="fa fa-trash"></i>
                    </button>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endif
</div>

@if($permissions->hasPages())
    @include('center.partials.center_pagination', [
        'paginator' => $permissions,
        'itemLabel' => 'tài khoản',
    ])
@endif

<div class="pdt-guide-card" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px 20px; margin-top: 24px;">
    <h5 style="font-size: 14px; font-weight: 700; color: #334155; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-info-circle" style="color: #8b1e1e; font-size: 16px;"></i> Hướng dẫn phân quyền
    </h5>
    <ul style="margin: 0; padding-left: 20px; font-size: 13px; color: #475569; line-height: 1.8;">
        <li><strong>Admin</strong>: Toàn quyền quản lý (CRUD tất cả module, phân quyền)</li>
        <li><strong>Manager</strong>: Quản lý nội dung (CT, khóa, lớp, HV, GV, báo cáo)</li>
        <li><strong>Viewer</strong>: Chỉ xem, không thêm/sửa/xóa</li>
        <li style="margin-top: 4px; color: #8b1e1e;"><em>* Người dùng phải đăng nhập bằng email/username trùng khớp mới được vào admin trung tâm.</em></li>
    </ul>
</div>

</div>
</div>

<div id="modalAdd" class="pdt-overlay" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="pdt-modal-lg modal-content" onclick="event.stopPropagation()">
        <div class="pdt-modal-hdr-lg modal-header">
            <div class="title-bar modal-title"><i class="fa fa-key"></i> Thêm quyền truy cập</div>
            <button type="button" class="pdt-modal-close close" onclick="document.getElementById('modalAdd').classList.remove('open')" aria-label="Đóng">&times;</button>
        </div>
        <form action="{{ route('ad.center.phanquyen.store') }}" method="POST" class="pdt-modal-form">
            @csrf
            <div class="pdt-modal-body-lg">
                <div class="pdt-modal-right">
                    <div class="pdt-right-form">
                        @if($errors->any())
                        <div class="pdt-form-errors">
                            <strong><i class="fa fa-exclamation-triangle"></i> Có lỗi xảy ra:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="frm-row">
                            <div class="frm-lbl">Email <span class="frm-req">*</span></div>
                            <div class="frm-inp">
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Nhập email" required>
                            </div>
                        </div>
                        <div class="frm-row">
                            <div class="frm-lbl">Họ tên <span class="frm-req">*</span></div>
                            <div class="frm-inp">
                                <input type="text" name="ho_ten" value="{{ old('ho_ten') }}" class="form-control" placeholder="Nhập họ tên" required>
                            </div>
                        </div>
                        <div class="frm-row">
                            <div class="frm-lbl">Vai trò <span class="frm-req">*</span></div>
                            <div class="frm-inp">
                                <x-center.form-select id="addStaffRole" name="vai_tro" :options="$roleFilterOptions" selected="" placeholder="Chọn vai trò" :required="true" :show-placeholder="false" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pdt-modal-ftr-lg">
                <button type="button" class="btn-outline" onclick="document.getElementById('modalAdd').classList.remove('open')"><i class="fa fa-arrow-left"></i> Hủy</button>
                <button type="submit" class="btn-red"><i class="fa fa-save"></i> Lưu</button>
            </div>
        </form>
    </div>
</div>

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modalAdd').classList.add('open');
});
</script>
@endif

@include('center.partials.center_confirm_modal', [
    'modalId' => 'deleteStaffModal',
    'contentId' => 'deleteStaffMessage',
    'cancelId' => 'deleteStaffCancel',
    'confirmId' => 'deleteStaffConfirm',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa tài khoản',
    'message' => 'Tài khoản sẽ bị xóa và thao tác này không thể hoàn tác.',
    'confirmText' => 'Xóa tài khoản',
])
<form id="deleteStaffForm" method="POST" hidden>@csrf</form>

<script>
const deleteStaffModal = document.getElementById('deleteStaffModal');
const deleteStaffForm = document.getElementById('deleteStaffForm');
const deleteStaffMessage = document.getElementById('deleteStaffMessage');
const deleteStaffCancel = document.getElementById('deleteStaffCancel');
const deleteStaffConfirm = document.getElementById('deleteStaffConfirm');

if (deleteStaffCancel && deleteStaffConfirm) {
    deleteStaffCancel.innerHTML = '<i class="fa fa-times" aria-hidden="true"></i><span>Hủy</span>';
    deleteStaffConfirm.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i><span>Xóa tài khoản</span>';
}

function closeDeleteStaffModal() {
    if(!deleteStaffModal) return;
    deleteStaffModal.classList.remove('is-visible');
    deleteStaffModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

document.querySelectorAll('[data-delete-staff]').forEach(function (button) {
    button.addEventListener('click', function () {
        deleteStaffForm.action = button.dataset.deleteUrl;
        deleteStaffMessage.textContent = 'Bạn có chắc muốn xóa tài khoản “' + button.dataset.deleteName + '”? Thao tác này không thể hoàn tác.';
        deleteStaffModal.classList.add('is-visible');
        deleteStaffModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        deleteStaffCancel.focus();
    });
});

if (deleteStaffCancel) deleteStaffCancel.addEventListener('click', closeDeleteStaffModal);
if (deleteStaffModal) {
    deleteStaffModal.addEventListener('click', function (event) {
        if (event.target === deleteStaffModal) closeDeleteStaffModal();
    });
}
if (deleteStaffConfirm) {
    deleteStaffConfirm.addEventListener('click', function () {
        if (deleteStaffConfirm.disabled) return;
        deleteStaffConfirm.disabled = true;
        deleteStaffConfirm.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang xóa...</span>';
        deleteStaffForm.requestSubmit();
    });
}

const permissionFilterForm = document.querySelector('.pdt-wrap .center-filter-bar');

if (permissionFilterForm) {
    permissionFilterForm.addEventListener('submit', function () {
        const keywordInput = permissionFilterForm.querySelector('input[name="keyword"]');

        if (keywordInput) {
            keywordInput.value = keywordInput.value.trim().replace(/\s+/g, ' ');
        }
    });
}
</script>
@endsection
