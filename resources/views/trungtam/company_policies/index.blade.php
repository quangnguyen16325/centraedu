@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<style>
/* Filter Controls */
.policy-filter-select {
    width: 100%;
    height: 42px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 0 14px;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    background: #ffffff;
    transition: all 0.2s ease;
    box-sizing: border-box;
    cursor: pointer;
}
.policy-filter-select:focus {
    border-color: #64748b !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15) !important;
}

/* Responsive Table Wrapper */
.company-policy-table-card {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 16px !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
    overflow: hidden !important;
}
.company-policy-table-scroll {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    width: 100% !important;
    display: block !important;
}
.company-policy-table-scroll table.rpt-table {
    min-width: 850px !important;
    width: 100% !important;
}

/* White System Modal Styling */
.policy-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 10500;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    overflow-y: auto;
}
.policy-modal-card {
    background: #ffffff !important;
    border-radius: 24px !important;
    width: 100% !important;
    max-width: 820px !important;
    box-shadow: 0 25px 60px -12px rgba(15, 23, 42, 0.3) !important;
    overflow: hidden !important;
    animation: policyModalSlide 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    margin: auto !important;
}
.policy-form-group .center-form-select {
    width: 100%;
}
.policy-form-group .center-form-select.is-open {
    z-index: 40;
}
#companyPolicyModal .center-form-select select {
    appearance: none !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
    position: absolute !important;
    width: 1px !important;
}
@keyframes policyModalSlide {
    from { opacity: 0; transform: scale(0.96) translateY(12px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.policy-modal-header {
    background: #ffffff !important;
    padding: 20px 28px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    border-radius: 24px 24px 0 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
}
.policy-modal-title {
    margin: 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}
.policy-modal-title i {
    color: var(--primary-color, #701c28) !important;
}
.policy-modal-close {
    background: #f1f5f9 !important;
    border: none !important;
    color: #64748b !important;
    width: 34px !important;
    height: 34px !important;
    border-radius: 10px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 20px !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
}
.policy-modal-close:hover {
    background: #e2e8f0 !important;
    color: #0f172a !important;
}
.policy-modal-body {
    padding: 24px 28px !important;
    max-height: calc(85vh - 140px);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.policy-modal-body::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.policy-modal-body::-webkit-scrollbar-track {
    background: transparent;
}
.policy-modal-body::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 99px;
}
.policy-modal-body::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
.policy-form-group {
    margin-bottom: 18px;
}
.policy-form-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
}
.policy-form-control {
    width: 100%;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 13.5px;
    font-weight: 500;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.policy-form-control:focus {
    border-color: var(--primary-color, #701c28) !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(112, 28, 40, 0.12) !important;
}
.policy-form-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
}
.policy-modal-footer {
    padding: 16px 28px 24px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 12px !important;
    border-top: 1px solid #f1f5f9 !important;
    background: #ffffff !important;
    border-radius: 0 0 24px 24px !important;
}
.policy-btn-submit {
    padding: 10px 24px;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #701c28) 100%) !important;
    background-color: var(--primary-color, #701c28) !important;
    color: #ffffff !important;
    border: none;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
    transition: all 0.2s ease;
}
.policy-btn-submit:hover {
    background: linear-gradient(135deg, var(--primary-color, #701c28) 0%, var(--primary-dark, #172554) 100%) !important;
    background-color: var(--primary-dark, #172554) !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 6px 18px rgba(112, 28, 40, 0.35);
}
.policy-btn-cancel {
    padding: 10px 18px;
    background: #f8fafc;
    color: #475569;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.policy-btn-cancel:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}
.policy-action-btns {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.policy-btn-action {
    align-items: center;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    font-size: 13px;
    height: 32px;
    justify-content: center;
    line-height: 1;
    padding: 0;
    transition: all .15s ease;
    width: 32px;
}
.policy-btn-view {
    background: #dbeafe;
    color: #1d4ed8;
}
.policy-btn-view:hover {
    background: #bfdbfe;
    color: #1e40af;
    transform: translateY(-1px);
}
.policy-btn-edit {
    background: #fef3c7;
    color: #d97706;
}
.policy-btn-edit:hover {
    background: #fde68a;
    color: #b45309;
    transform: translateY(-1px);
}
.policy-btn-delete {
    background: #fee2e2;
    color: #dc2626;
}
.policy-btn-delete:hover {
    background: #fca5a5;
    color: #991b1b;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .rpt-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 8px !important;
    }
    .rpt-stat {
        padding: 12px 8px !important;
        text-align: center !important;
    }
    .rpt-num {
        font-size: 20px !important;
    }
    .rpt-lbl {
        font-size: 10.5px !important;
    }
    .policy-form-grid-2 {
        grid-template-columns: 1fr !important;
    }
    .policy-modal-card {
        max-width: 96% !important;
        margin: 10px !important;
    }
    .policy-modal-body {
        padding: 18px 20px !important;
    }
    .policy-modal-header,
    .policy-modal-footer {
        padding: 16px 20px !important;
    }
}
</style>

<div class="col-md-12" id="companyPolicyPage">

    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-file-text-o"
        :action-label="$createButtonLabel"
        action-icon="fa-plus-circle"
        action-on-click="openPolicyModal()"
    />

    {{-- Flash Notifications --}}
    @if(session($flashKeySuccess))
        <div class="alert alert-success" style="border-radius:12px;font-size:13.5px;font-weight:600;margin-bottom:18px;">
            <i class="fa fa-check-circle"></i> {{ session($flashKeySuccess) }}
        </div>
    @endif

    @if(session($flashKeyError))
        <div class="alert alert-danger" style="border-radius:12px;font-size:13.5px;font-weight:600;margin-bottom:18px;">
            <i class="fa fa-exclamation-circle"></i> {{ session($flashKeyError) }}
        </div>
    @endif

    @if($loadError)
        <div class="alert alert-danger" style="border-radius:12px;font-size:13.5px;font-weight:600;margin-bottom:18px;">
            <i class="fa fa-exclamation-circle"></i> {{ $errorMessage }}
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="rpt-stats" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
        <div class="rpt-stat">
            <div class="rpt-num" style="color:var(--primary-color,#1E3A8A);">{{ $totalCount }}</div>
            <div class="rpt-lbl">{{ $totalLabel }}</div>
        </div>
        <div class="rpt-stat">
            <div class="rpt-num" style="color:#10b981;">{{ $statusCounts[$statusActive] ?? 0 }}</div>
            <div class="rpt-lbl">{{ $statusLabels[$statusActive] }}</div>
        </div>
        <div class="rpt-stat">
            <div class="rpt-num" style="color:#f59e0b;">{{ $statusCounts[$statusInactive] ?? 0 }}</div>
            <div class="rpt-lbl">{{ $statusLabels[$statusInactive] }}</div>
        </div>
    </div>

    {{-- Filter Bar Component --}}
    <x-center.filter-bar
        action="{{ route($indexRoute) }}"
        method="GET"
        title="Bộ lọc dữ liệu"
        :collapsible="false"
        searchName="search"
        searchLabel="Tìm kiếm"
        :searchValue="$filters['search'] ?? ''"
        searchPlaceholder="{{ $searchPlaceholder }}"
        resetUrl="{{ route($indexRoute) }}"
        id="companyPolicyFilterForm"
    >
        <x-slot:fields>
            <x-center.form-select
                id="policy-filter-type"
                name="type"
                label="Loại chính sách"
                :options="$typeSelectOptions"
                :selected="$filters['type'] ?? ''"
                placeholder="{{ $filterAllType }}"
            />
            <x-center.form-select
                id="policy-filter-status"
                name="status"
                label="Trạng thái"
                :options="$statusSelectOptions"
                :selected="$filters['status'] ?? ''"
                placeholder="{{ $filterAllStatus }}"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    {{-- Table / Content Section --}}
    <div class="company-policy-table-card" id="companyPolicyTableWrap">
        @if(!$loadError && $isEmptyList)
            <div class="rpt-empty" style="padding:48px 20px;">
                <i class="fa fa-inbox" style="font-size:42px;color:#cbd5e1;margin-bottom:12px;"></i>
                <div style="font-size:14px;font-weight:600;color:#64748b;">{{ $emptyMessage }}</div>
            </div>
        @elseif(!$loadError)
            <div class="company-policy-table-scroll">
                <table class="rpt-table" data-skip-datatables="1">
                    <thead>
                        <tr>
                            <th style="width:60px;">{{ $columnStt }}</th>
                            <th>{{ $columnTitle }}</th>
                            <th>{{ $columnType }}</th>
                            <th style="width:130px;">{{ $columnStatus }}</th>
                            <th>{{ $columnCreatedAt }}</th>
                            <th>{{ $columnUpdatedAt }}</th>
                            <th style="width:130px;text-align:center;">{{ $columnActions }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $policy)
                            <tr>
                                <td>{{ $policy->stt }}</td>
                                <td style="font-weight:700;color:#0f172a;">{{ $policy->title_display }}</td>
                                <td>
                                    <span class="rpt-badge" style="background:#f1f5f9;color:#475569;font-weight:600;">
                                        {{ $policy->type_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="rpt-badge {{ $policy->status_badge_class }}">
                                        {{ $policy->status_label }}
                                    </span>
                                </td>
                                <td style="font-size:12.5px;color:#64748b;">{{ $policy->created_at_display }}</td>
                                <td style="font-size:12.5px;color:#64748b;">{{ $policy->updated_at_display }}</td>
                                <td style="text-align:center;">
                                    <div class="policy-action-btns">
                                        <button type="button"
                                                class="policy-btn-action policy-btn-view"
                                                title="Xem chi tiết"
                                                onclick="openPolicyViewModal({{ json_encode($policy) }})">
                                            <i class="fa fa-eye"></i>
                                        </button>

                                        <button type="button"
                                                class="policy-btn-action policy-btn-edit"
                                                title="Chỉnh sửa"
                                                onclick="openPolicyModal({{ json_encode($policy) }})">
                                            <i class="fa fa-pencil"></i>
                                        </button>

                                        <button type="button"
                                                class="policy-btn-action policy-btn-delete"
                                                title="Xóa"
                                                onclick="openPolicyDeleteModal({{ $policy->id }}, {{ json_encode($policy->title_display) }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding:16px 20px;border-top:1px solid #f1f5f9;">
                {{ $rows->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>

{{-- White System Create / Edit Modal Popup --}}
<div id="companyPolicyModal" class="policy-modal-overlay" style="display:none;" onclick="if(event.target===this)closePolicyModal()">
    <div class="policy-modal-card">
        <div class="policy-modal-header">
            <h4 class="policy-modal-title" id="policyModalTitle">
                <i class="fa fa-file-text-o"></i> <span>{{ $createPageTitle }}</span>
            </h4>
            <button type="button" class="policy-modal-close" onclick="closePolicyModal()" aria-label="Đóng">&times;</button>
        </div>
        <form method="POST" action="{{ route($storeRoute) }}" id="policyModalForm">
            @csrf
            <div class="policy-modal-body">
                <input type="hidden" name="policy_id" id="policyModalId" value="">

                <div class="policy-form-group">
                    <label class="policy-form-label">{{ $columnTitle }} <span style="color:#ef4444;font-weight:700;">*</span></label>
                    <input type="text"
                           name="title"
                           id="policyModalTitleInput"
                           class="policy-form-control"
                           required
                           maxlength="{{ $titleMaxLength }}"
                           placeholder="Nhập tiêu đề điều khoản hoặc chính sách...">
                </div>

                <div class="policy-form-grid-2">
                    <div class="policy-form-group">
                        <label class="policy-form-label">Loại chính sách <span style="color:#ef4444;font-weight:700;">*</span></label>
                        <x-center.form-select
                            id="policyModalType"
                            name="type"
                            :options="$typeSelectOptions"
                            selected="other"
                            :show-placeholder="false"
                            required
                        />
                    </div>
                    <div class="policy-form-group">
                        <label class="policy-form-label">Trạng thái <span style="color:#ef4444;font-weight:700;">*</span></label>
                        <x-center.form-select
                            id="policyModalStatus"
                            name="status"
                            :options="$statusSelectOptions"
                            selected="active"
                            :show-placeholder="false"
                            required
                        />
                    </div>
                </div>

                <div class="policy-form-group" style="margin-bottom:0;">
                    <label class="policy-form-label">{{ $columnContent }} <span style="color:#ef4444;font-weight:700;">*</span></label>
                    <textarea name="content"
                              id="policyModalContentInput"
                              class="policy-form-control"
                              style="min-height:220px;width:100%;box-sizing:border-box;border:1.5px solid #cbd5e1;border-radius:12px;padding:12px 14px;font-size:13.5px;font-family:inherit;"
                              rows="10"
                              required
                              placeholder="Nhập nội dung chi tiết..."></textarea>
                </div>
            </div>

            <div class="policy-modal-footer">
                <button type="button" class="policy-btn-cancel" onclick="closePolicyModal()">
                    <i class="fa fa-times"></i> {{ $cancelButtonLabel }}
                </button>
                <button type="submit" class="policy-btn-submit" id="policyModalSubmitBtn">
                    <i class="fa fa-save"></i> <span id="policyModalSubmitLabel">{{ $submitCreateLabel }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<div id="policyViewModal" class="policy-modal-overlay" style="display:none;" onclick="if(event.target===this)closePolicyViewModal()">
    <div class="policy-modal-card" style="max-width: 740px !important;">
        <div class="policy-modal-header">
            <h4 class="policy-modal-title">
                <i class="fa fa-file-text-o"></i> <span id="policyViewTitle">Chi tiết điều khoản / chính sách</span>
            </h4>
        </div>
        <div class="policy-modal-body">
            <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:16px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
                <span id="policyViewTypeBadge" class="rpt-badge" style="background:#f1f5f9;color:#475569;font-weight:600;font-size:12px;"></span>
                <span id="policyViewStatusBadge" class="rpt-badge" style="font-size:12px;"></span>
                <span style="font-size:12px;color:#64748b;margin-left:auto;" id="policyViewMetaTime"></span>
            </div>
            <div class="policy-form-group" style="margin-bottom:0;">
                <label class="policy-form-label">Nội dung chi tiết</label>
                <div id="policyViewContent" style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:18px; min-height:160px; max-height:420px; overflow-y:auto; font-size:14px; line-height:1.6; color:#334155;"></div>
            </div>
        </div>
        <div class="policy-modal-footer">
            <button type="button" class="policy-btn-cancel" onclick="closePolicyViewModal()">
                <i class="fa fa-times"></i> Đóng
            </button>
        </div>
    </div>
</div>

<form id="policyDeleteForm" method="POST" action="" style="display:none;">
    @csrf
</form>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'companyPolicyDeleteModal',
    'titleId' => 'companyPolicyDeleteTitle',
    'contentId' => 'companyPolicyDeleteMessage',
    'cancelId' => 'companyPolicyDeleteCancel',
    'confirmId' => 'companyPolicyDeleteConfirm',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => $confirmDeleteTitle ?? 'Xóa điều khoản / chính sách',
    'message' => $confirmDeleteMessage ?? 'Bạn có chắc chắn muốn xóa điều khoản/chính sách này không? Thao tác này không thể hoàn tác.',
    'confirmText' => $deleteButtonLabel ?? 'Xóa',
    'cancelText' => $cancelButtonLabel ?? 'Hủy'
])

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>

<script>
let policyEditorInstance = null;

function ensureClassicEditorLoaded(callback) {
    if (typeof window.ClassicEditor !== 'undefined') {
        callback(true);
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js';
    script.onload = function () {
        callback(typeof window.ClassicEditor !== 'undefined');
    };
    script.onerror = function () {
        callback(false);
    };
    document.head.appendChild(script);
}

function destroyPolicyEditor(callback) {
    if (policyEditorInstance) {
        policyEditorInstance.destroy()
            .then(function () {
                policyEditorInstance = null;
                if (callback) callback();
            })
            .catch(function (e) {
                console.warn('ClassicEditor destroy warning:', e);
                policyEditorInstance = null;
                if (callback) callback();
            });
    } else {
        if (callback) callback();
    }
}

function initPolicyEditor(contentVal) {
    const textarea = document.getElementById('policyModalContentInput');
    if (!textarea) return;

    textarea.value = contentVal || '';

    ensureClassicEditorLoaded(function (loaded) {
        if (!loaded || typeof window.ClassicEditor === 'undefined') {
            textarea.style.visibility = 'visible';
            textarea.style.display = 'block';
            textarea.style.opacity = '1';
            return;
        }

        destroyPolicyEditor(function () {
            window.ClassicEditor.create(textarea)
                .then(function (editor) {
                    policyEditorInstance = editor;
                    if (contentVal) {
                        editor.setData(contentVal);
                    }
                })
                .catch(function (e) {
                    console.warn('ClassicEditor initialization warning:', e);
                    textarea.style.visibility = 'visible';
                    textarea.style.display = 'block';
                    textarea.style.opacity = '1';
                });
        });
    });
}

function openPolicyModal(data = null) {
    const modal = document.getElementById('companyPolicyModal');
    const form = document.getElementById('policyModalForm');
    const modalTitle = document.getElementById('policyModalTitle');
    const submitLabel = document.getElementById('policyModalSubmitLabel');
    const idInput = document.getElementById('policyModalId');
    const titleInput = document.getElementById('policyModalTitleInput');
    const typeSelect = document.getElementById('policyModalType');
    const statusSelect = document.getElementById('policyModalStatus');
    const textarea = document.getElementById('policyModalContentInput');

    if (!modal || !form || !modalTitle || !submitLabel || !idInput || !titleInput || !textarea) {
        return;
    }

    const contentVal = data ? (data.content || '') : '';
    textarea.value = contentVal;

    if (!data) {
        form.action = @json(route($storeRoute));
        idInput.value = '';
        titleInput.value = '';
        modalTitle.querySelector('span').textContent = @json($createPageTitle);
        submitLabel.textContent = @json($submitCreateLabel);

        syncPolicySelect(typeSelect, 'other');
        syncPolicySelect(statusSelect, 'active');
    } else {
        const updateRoute = @json(route($updateRoute, ['id' => ':id'])).replace(':id', data.id);
        form.action = updateRoute;
        idInput.value = data.id;
        titleInput.value = data.title || '';
        modalTitle.querySelector('span').textContent = @json($editPageTitle);
        submitLabel.textContent = @json($submitUpdateLabel);

        syncPolicySelect(typeSelect, data.type || 'other');
        syncPolicySelect(statusSelect, data.status || 'active');
    }

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    setTimeout(function () {
        initPolicyEditor(contentVal);
    }, 50);

    if (window.CenterFormSelect) {
        window.CenterFormSelect.initialize(modal);
        syncPolicySelect(typeSelect, typeSelect ? typeSelect.value : '');
        syncPolicySelect(statusSelect, statusSelect ? statusSelect.value : '');
    }
}

function syncPolicySelect(select, value) {
    if (!select) {
        return;
    }

    select.value = value;

    if (window.CenterFormSelect) {
        window.CenterFormSelect.sync(select);
    }
}

function closePolicyModal() {
    const modal = document.getElementById('companyPolicyModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
    destroyPolicyEditor();
    const textarea = document.getElementById('policyModalContentInput');
    if (textarea) {
        textarea.style.visibility = 'visible';
        textarea.style.display = 'block';
        textarea.style.opacity = '1';
    }
}

function openPolicyViewModal(policy) {
    if (!policy) return;
    const modal = document.getElementById('policyViewModal');
    const titleEl = document.getElementById('policyViewTitle');
    const typeBadge = document.getElementById('policyViewTypeBadge');
    const statusBadge = document.getElementById('policyViewStatusBadge');
    const metaTime = document.getElementById('policyViewMetaTime');
    const contentEl = document.getElementById('policyViewContent');

    if (titleEl) titleEl.textContent = policy.title || 'Chi tiết điều khoản';
    if (typeBadge) typeBadge.textContent = policy.type_label || 'Chính sách';

    if (statusBadge) {
        statusBadge.textContent = policy.status_label || '';
        statusBadge.className = 'rpt-badge ' + (policy.status_badge_class || '');
    }

    if (metaTime) {
        metaTime.textContent = 'Cập nhật: ' + (policy.updated_at_display || policy.created_at_display || '');
    }

    if (contentEl) {
        contentEl.innerHTML = policy.content || '<em style="color:#94a3b8;">Chưa có nội dung chi tiết.</em>';
    }

    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closePolicyViewModal() {
    const modal = document.getElementById('policyViewModal');

    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

function openPolicyDeleteModal(id, title) {
    const form = document.getElementById('policyDeleteForm');
    const msg = document.getElementById('companyPolicyDeleteMessage');
    const modal = document.getElementById('companyPolicyDeleteModal');
    const confirmBtn = document.getElementById('companyPolicyDeleteConfirm');
    const cancelBtn = document.getElementById('companyPolicyDeleteCancel');

    if (form && id) {
        const destroyUrl = @json(route($destroyRoute, ['id' => ':id'])).replace(':id', id);
        form.action = destroyUrl;
    }

    if (msg && title) {
        msg.textContent = `Bạn có chắc chắn muốn xóa điều khoản "${title}" không? Thao tác này không thể hoàn tác.`;
    }

    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('is-visible');
    }

    if (cancelBtn) {
        cancelBtn.onclick = function() {
            closePolicyDeleteModal();
        };
    }

    if (confirmBtn) {
        confirmBtn.onclick = function() {
            if (form) {
                form.submit();
            }
        };
    }
}

function closePolicyDeleteModal() {
    const modal = document.getElementById('companyPolicyDeleteModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('is-visible');
    }
}

document.getElementById('policyModalForm')?.addEventListener('submit', function (e) {
    const textarea = document.getElementById('policyModalContentInput');
    if (policyEditorInstance) {
        try {
            if (textarea) {
                textarea.value = policyEditorInstance.getData();
            }
        } catch (err) {}
    }
    const contentVal = textarea?.value || '';
    if (!contentVal.trim()) {
        e.preventDefault();
        alert('Vui lòng nhập nội dung.');
        return false;
    }
    const submitBtn = document.getElementById('policyModalSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = true;
        document.getElementById('policyModalSubmitLabel').textContent = @json($savingLabel);
    }
});
</script>
@endsection
