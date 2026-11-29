@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.dn-page{display:flex;flex-direction:column;gap:20px;color:#0f172a;font-family:Inter,system-ui,sans-serif}.dn-alert{display:flex;gap:9px;padding:12px 15px;border-radius:12px;font-size:13px;font-weight:600}.dn-alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}.dn-filter-field{min-width:220px;flex:1}.dn-results{display:flex;flex-direction:column;gap:16px;transition:opacity .18s ease}.dn-results.is-loading{opacity:.55;pointer-events:none}.dn-load-error{display:flex;align-items:center;gap:8px;padding:12px 14px;border:1px solid #fecaca;border-radius:12px;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:650}.dn-summary{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 18px;background:#fff;border:1px solid #e2e8f0;border-radius:14px}.dn-summary strong{font-size:16px}.dn-summary span{font-size:12px;color:#64748b}.dn-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.dn-card{--dn-accent:#8b1e1e;position:relative;display:flex;flex-direction:column;min-width:0;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:19px;transition:.2s}.dn-card:before{content:"";position:absolute;inset:0 auto 0 0;width:4px;background:var(--dn-accent)}.dn-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(15,23,42,.08)}.dn-card-name{margin:0;color:#172033;font-size:15px;font-weight:800;line-height:1.45;overflow-wrap:anywhere}.dn-card-code{display:inline-flex;margin-top:6px;padding:3px 8px;border-radius:999px;background:#f1f5f9;color:#475569;font-size:10px;font-weight:800;max-width:100%;overflow-wrap:anywhere}.dn-sector{display:inline-flex;align-items:center;gap:6px;max-width:100%;margin-top:12px;padding:5px 9px;border-radius:9px;background:#f8fafc;color:var(--dn-accent);font-size:11px;font-weight:750;overflow-wrap:anywhere}.dn-info{display:grid;gap:8px;margin-top:15px;padding-top:14px;border-top:1px solid #edf2f7;font-size:12px;color:#64748b;flex:1}.dn-info-row{display:flex;align-items:flex-start;gap:9px;min-width:0}.dn-info-row i{width:14px;margin-top:2px;text-align:center;color:var(--dn-accent);flex:none}.dn-info-row span,.dn-info-row a{min-width:0;overflow-wrap:anywhere;color:inherit;text-decoration:none}.dn-info-row a:hover{color:var(--dn-accent)}.dn-description{margin-top:11px;padding:10px 12px;border-radius:10px;background:#f8fafc;color:#64748b;font-size:11px;line-height:1.55;overflow-wrap:anywhere}
.dn-card-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;margin-top:16px;padding-top:13px;border-top:1px solid #edf2f7}.dn-card-actions .pg-act-btn:focus-visible{outline:3px solid rgba(100,116,139,.2);outline-offset:2px}.dn-empty{padding:52px 20px;border:1px dashed #cbd5e1;border-radius:16px;background:#fff;text-align:center;color:#64748b}.dn-empty i{display:block;margin-bottom:12px;color:#cbd5e1;font-size:42px}.dn-empty strong{display:block;margin-bottom:5px;color:#334155;font-size:15px}
.dn-overlay{display:none;position:fixed;inset:0;z-index:100050;align-items:center;justify-content:center;padding:20px;background:rgba(15,23,42,.55);backdrop-filter:blur(3px)}.dn-overlay.open{display:flex}.dn-modal{display:flex;flex-direction:column;width:min(760px,100%);max-height:min(90vh,820px);overflow:hidden;border:1px solid #e2e8f0;border-radius:18px;background:#fff;box-shadow:0 28px 70px rgba(15,23,42,.25)}.dn-modal-head{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;border-bottom:1px solid #e8edf4}.dn-modal-title{display:flex;align-items:center;gap:10px;margin:0;font-size:16px;font-weight:800}.dn-modal-title i{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#fef2f2;color:#8b1e1e}.dn-modal-close{display:grid;place-items:center;width:36px;height:36px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#64748b;cursor:pointer}.dn-modal-close:hover{background:#f1f5f9;color:#334155}.dn-modal-close:focus-visible,.dn-btn:focus-visible{outline:0;box-shadow:0 0 0 3px rgba(100,116,139,.2);position:relative;z-index:1}.dn-form{display:flex;flex-direction:column;min-height:0}.dn-modal-body{overflow-y:auto;padding:22px}.dn-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.dn-field-full{grid-column:1/-1}.dn-label{display:block;margin-bottom:7px;color:#52627a;font-size:12px;font-weight:750;text-transform:uppercase;letter-spacing:.035em}.dn-required{color:#dc2626}.dn-input,.dn-textarea{display:block;width:100%;border:1px solid #d7e0eb;border-radius:12px;background:#fff;color:#172033;font-size:13px;font-weight:550;box-sizing:border-box}.dn-input{height:46px;padding:0 14px}.dn-textarea{min-height:105px;padding:12px 14px;resize:vertical}.dn-input:focus,.dn-textarea:focus{outline:0;border-color:#64748b;box-shadow:0 0 0 3px rgba(100,116,139,.14)}.dn-input.is-invalid,.dn-textarea.is-invalid{border-color:#dc2626;background:#fffafa}.dn-input.is-invalid:focus,.dn-textarea.is-invalid:focus{box-shadow:0 0 0 3px rgba(220,38,38,.12)}.dn-field-error{display:block;margin-top:6px;color:#dc2626;font-size:11px;font-weight:650;line-height:1.4}.dn-modal-foot{display:flex;justify-content:flex-end;gap:10px;padding:16px 22px;border-top:1px solid #e8edf4;background:#f8fafc}.dn-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:130px;min-height:42px;padding:9px 17px;border-radius:11px;border:1px solid transparent;font-size:13px;font-weight:800;cursor:pointer;transition:.18s}.dn-btn:hover{transform:translateY(-1px)}.dn-btn-secondary{background:#fff;border-color:#d7e0eb;color:#52627a}.dn-btn-primary{background:linear-gradient(135deg,#1E3A8A,#a52323);color:#fff;box-shadow:0 7px 16px rgba(30, 58, 138,.2)}.dn-btn:disabled{opacity:.62;cursor:not-allowed;transform:none}.dn-btn.is-loading i{animation:dn-spin .8s linear infinite}@keyframes dn-spin{to{transform:rotate(360deg)}}
.dn-form .dn-input:focus:not(.is-invalid),.dn-form .dn-textarea:focus:not(.is-invalid){outline:0!important;border-color:#64748b!important;box-shadow:0 0 0 3px rgba(100,116,139,.14)!important}
.dn-page .center-filter-search-input:focus,.dn-page .center-filter-search-input:focus-visible,.dn-page .center-form-select__button:focus,.dn-page .center-form-select__button:focus-visible,.dn-page .center-form-select.is-open .center-form-select__button{outline:0!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.14)!important}
#companyModal .dn-input:focus,#companyModal .dn-input:focus-visible,#companyModal .dn-textarea:focus,#companyModal .dn-textarea:focus-visible{outline:0!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.14)!important}
#deleteCompanyModal .center-confirm-dialog{width:min(100%,460px);border-radius:16px}#deleteCompanyModal .center-confirm-header{gap:12px;padding:20px 22px 14px;font-size:17px}#deleteCompanyModal .center-confirm-icon{width:38px;height:38px;font-size:18px}#deleteCompanyModal .center-confirm-content{padding:0 22px 20px;font-size:13px}#deleteCompanyModal .center-confirm-actions{gap:10px;padding:16px 22px}#deleteCompanyModal .center-confirm-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:130px;height:42px;padding:0 17px;border-radius:10px;font-size:13px;font-weight:700;transition:.18s}#deleteCompanyModal .center-confirm-button:hover{transform:translateY(-1px)}#deleteCompanyModal .center-confirm-button:disabled{cursor:not-allowed;opacity:.65;transform:none}#deleteCompanyModal .center-confirm-button:focus-visible{outline:3px solid rgba(100,116,139,.2);outline-offset:2px}#deleteCompanyModal .center-confirm-button-primary.danger{border-color:#8b1e1e;background:#8b1e1e;box-shadow:0 7px 16px rgba(139,30,30,.18)}#deleteCompanyModal .center-confirm-button-primary.danger:hover{border-color:#6f1717;background:#6f1717}
@media(max-width:1199px){.dn-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:767px){.dn-grid{grid-template-columns:1fr}.dn-overlay{padding:10px;align-items:flex-end}.dn-modal{max-height:94vh;border-radius:18px 18px 0 0}.dn-modal-head,.dn-modal-body,.dn-modal-foot{padding-left:16px;padding-right:16px}.dn-form-grid{grid-template-columns:1fr}.dn-field-full{grid-column:auto}.dn-modal-foot{display:grid;grid-template-columns:1fr 1fr}.dn-btn{min-width:0;width:100%}}@media(max-width:520px){#deleteCompanyModal .center-confirm-actions{display:grid;grid-template-columns:1fr 1fr}#deleteCompanyModal .center-confirm-button{min-width:0;width:100%}}
</style>
<div class="dn-page">
<x-center.page-header title="Doanh nghiệp" description="Quản lý đối tác doanh nghiệp và thông tin liên hệ trên hệ thống Edura" icon="briefcase" :badge="number_format($totalCompanies)"><x-slot:actions><button type="button" class="center-page-header-btn" data-open-company-modal><i class="fa fa-plus"></i><span>Thêm doanh nghiệp</span></button></x-slot:actions></x-center.page-header>
@if($errors->any())<div class="dn-alert dn-alert-error"><i class="fa fa-exclamation-circle"></i><span>{{ $errors->first() }}</span></div>@endif
<x-center.filter-bar :action="route('ad.center.doanhnghiep')" method="GET" title="Bộ lọc doanh nghiệp" searchName="search" searchLabel="Từ khóa tìm kiếm" :searchValue="$filters['search'] ?? ''" searchPlaceholder="Tên, mã doanh nghiệp, người liên hệ, email hoặc SĐT" :resetUrl="route('ad.center.doanhnghiep')" id="companyFilterForm"><x-slot:fields><div class="center-filter-field dn-filter-field"><x-center.form-select id="companySectorFilter" name="linh_vuc" label="Lĩnh vực" :options="$sectorOptions" :selected="(string)($filters['linh_vuc'] ?? '')" placeholder="Tất cả lĩnh vực" /></div></x-slot:fields></x-center.filter-bar>
<div id="companyResults" class="dn-results" aria-live="polite">
    @include('trungtam.doanhnghiep.partials.company_results')
</div>
</div>
@php
    $oldMode = old('_form_mode');
    $oldCompanyId = old('_company_id');
@endphp
<div id="companyModal" class="dn-overlay" aria-hidden="true"><div class="dn-modal" role="dialog" aria-modal="true" aria-labelledby="companyModalTitle"><div class="dn-modal-head"><h3 id="companyModalTitle" class="dn-modal-title"><i class="fa fa-building-o"></i><span>Thêm doanh nghiệp</span></h3><button type="button" class="dn-modal-close" data-close-modal aria-label="Đóng"><i class="fa fa-times"></i></button></div><form id="companyForm" class="dn-form" method="POST" action="{{ route('ad.center.doanhnghiep.store') }}">@csrf<input type="hidden" name="_form_mode" id="companyFormMode" value="add"><input type="hidden" name="_company_id" id="companyFormId"><div class="dn-modal-body"><div class="dn-form-grid">
<div class="dn-field dn-field-full"><label class="dn-label" for="companyName">Tên doanh nghiệp <span class="dn-required">*</span></label><input class="dn-input @error('ten') is-invalid @enderror" id="companyName" name="ten" required maxlength="255" placeholder="Công ty TNHH..." @error('ten') aria-invalid="true" aria-describedby="companyNameError" @enderror>@error('ten')<span class="dn-field-error" id="companyNameError">{{ $message }}</span>@enderror</div>
<div class="dn-field"><label class="dn-label" for="companyCode">Mã doanh nghiệp / MST</label><input class="dn-input @error('ma_dn') is-invalid @enderror" id="companyCode" name="ma_dn" maxlength="50" @error('ma_dn') aria-invalid="true" aria-describedby="companyCodeError" @enderror>@error('ma_dn')<span class="dn-field-error" id="companyCodeError">{{ $message }}</span>@enderror</div><div class="dn-field"><label class="dn-label" for="companySector">Lĩnh vực</label><input class="dn-input @error('linh_vuc') is-invalid @enderror" id="companySector" name="linh_vuc" maxlength="200" @error('linh_vuc') aria-invalid="true" aria-describedby="companySectorError" @enderror>@error('linh_vuc')<span class="dn-field-error" id="companySectorError">{{ $message }}</span>@enderror</div>
<div class="dn-field dn-field-full"><label class="dn-label" for="companyAddress">Địa chỉ</label><input class="dn-input @error('dia_chi') is-invalid @enderror" id="companyAddress" name="dia_chi" maxlength="500" @error('dia_chi') aria-invalid="true" aria-describedby="companyAddressError" @enderror>@error('dia_chi')<span class="dn-field-error" id="companyAddressError">{{ $message }}</span>@enderror</div><div class="dn-field"><label class="dn-label" for="companyContact">Người liên hệ</label><input class="dn-input @error('nguoi_lien_he') is-invalid @enderror" id="companyContact" name="nguoi_lien_he" maxlength="100" @error('nguoi_lien_he') aria-invalid="true" aria-describedby="companyContactError" @enderror>@error('nguoi_lien_he')<span class="dn-field-error" id="companyContactError">{{ $message }}</span>@enderror</div><div class="dn-field"><label class="dn-label" for="companyPhone">Số điện thoại</label><input class="dn-input @error('sdt') is-invalid @enderror" id="companyPhone" name="sdt" maxlength="20" inputmode="tel" @error('sdt') aria-invalid="true" aria-describedby="companyPhoneError" @enderror>@error('sdt')<span class="dn-field-error" id="companyPhoneError">{{ $message }}</span>@enderror</div><div class="dn-field dn-field-full"><label class="dn-label" for="companyEmail">Email</label><input class="dn-input @error('email') is-invalid @enderror" id="companyEmail" name="email" type="email" maxlength="100" @error('email') aria-invalid="true" aria-describedby="companyEmailError" @enderror>@error('email')<span class="dn-field-error" id="companyEmailError">{{ $message }}</span>@enderror</div><div class="dn-field dn-field-full"><label class="dn-label" for="companyDescription">Mô tả</label><textarea class="dn-textarea @error('mo_ta') is-invalid @enderror" id="companyDescription" name="mo_ta" maxlength="5000" @error('mo_ta') aria-invalid="true" aria-describedby="companyDescriptionError" @enderror></textarea>@error('mo_ta')<span class="dn-field-error" id="companyDescriptionError">{{ $message }}</span>@enderror</div>
</div></div><div class="dn-modal-foot"><button type="button" class="dn-btn dn-btn-secondary" data-close-modal><i class="fa fa-times"></i>Hủy</button><button type="submit" class="dn-btn dn-btn-primary" id="companySubmit"><i class="fa fa-save"></i><span>Lưu doanh nghiệp</span></button></div></form></div></div>
@include('center.partials.center_confirm_modal', [
    'modalId' => 'deleteCompanyModal',
    'contentId' => 'deleteCompanyMessage',
    'cancelId' => 'deleteCompanyCancel',
    'confirmId' => 'deleteCompanyConfirm',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa doanh nghiệp',
    'message' => 'Doanh nghiệp sẽ bị xóa và thao tác này không thể hoàn tác.',
    'confirmText' => 'Xóa doanh nghiệp',
])
<form id="deleteCompanyForm" method="POST" hidden>@csrf</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let companies = {!! \Illuminate\Support\Js::from($companyPayload) !!};
    const storeUrl = {!! \Illuminate\Support\Js::from(route('ad.center.doanhnghiep.store')) !!};
    const filterForm = document.getElementById('companyFilterForm');
    const searchInput = filterForm.querySelector('[name="search"]');
    const sectorSelect = filterForm.querySelector('[name="linh_vuc"]');
    const resetButton = filterForm.querySelector('.center-filter-btn-reset');
    const results = document.getElementById('companyResults');
    const modal = document.getElementById('companyModal');
    const form = document.getElementById('companyForm');
    const title = document.querySelector('#companyModalTitle span');
    const submit = document.getElementById('companySubmit');
    const deleteModal = document.getElementById('deleteCompanyModal');
    const deleteForm = document.getElementById('deleteCompanyForm');
    const deleteMessage = document.getElementById('deleteCompanyMessage');
    const deleteCancel = document.getElementById('deleteCompanyCancel');
    const deleteConfirm = document.getElementById('deleteCompanyConfirm');
    deleteCancel.innerHTML = '<i class="fa fa-times" aria-hidden="true"></i><span>Hủy</span>';
    deleteConfirm.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i><span>Xóa doanh nghiệp</span>';
    const fields = {
        ten: 'companyName', ma_dn: 'companyCode', linh_vuc: 'companySector',
        dia_chi: 'companyAddress', nguoi_lien_he: 'companyContact',
        sdt: 'companyPhone', email: 'companyEmail', mo_ta: 'companyDescription'
    };
    let debounceTimer = null;
    let activeController = null;
    let activeSignature = null;
    let lastSuccessfulSignature = signatureFor(window.location.href);

    function signatureFor(url) {
        const parsedUrl = new URL(url, window.location.origin);
        if (parsedUrl.searchParams.get('page') === '1') parsedUrl.searchParams.delete('page');
        const entries = Array.from(parsedUrl.searchParams.entries())
            .filter(([, value]) => value !== '')
            .sort(([keyA], [keyB]) => keyA.localeCompare(keyB));

        return new URLSearchParams(entries).toString();
    }

    function urlFromForm() {
        const url = new URL(filterForm.action, window.location.origin);
        new FormData(filterForm).forEach((value, key) => {
            const normalizedValue = String(value).trim();
            if (normalizedValue !== '') url.searchParams.set(key, normalizedValue);
        });

        return url;
    }

    async function loadResults(targetUrl, pushState = true, force = false) {
        const url = new URL(targetUrl, window.location.origin);
        const signature = signatureFor(url);

        if (signature === activeSignature || (!force && signature === lastSuccessfulSignature)) return;

        if (activeController) activeController.abort();
        activeController = new AbortController();
        activeSignature = signature;
        results.classList.add('is-loading');
        results.setAttribute('aria-busy', 'true');
        results.querySelector('.dn-load-error')?.remove();

        try {
            const response = await fetch(url.toString(), {
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
                signal: activeController.signal
            });

            const data = await response.json();
            if (!response.ok) {
                const validationMessage = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : data.message;
                throw new Error(validationMessage || 'Không thể tải danh sách doanh nghiệp.');
            }

            results.innerHTML = data.html;
            companies = data.companies || {};
            lastSuccessfulSignature = signature;
            if (pushState) window.history.pushState({}, '', url.toString());
        } catch (error) {
            if (error.name !== 'AbortError') {
                const errorBox = document.createElement('div');
                errorBox.className = 'dn-load-error';
                const errorIcon = document.createElement('i');
                errorIcon.className = 'fa fa-exclamation-circle';
                errorBox.append(errorIcon, document.createTextNode(error.message || 'Không thể tải dữ liệu. Vui lòng thử lại.'));
                results.prepend(errorBox);
            }
        } finally {
            if (activeSignature === signature) {
                activeController = null;
                activeSignature = null;
                results.classList.remove('is-loading');
                results.setAttribute('aria-busy', 'false');
            }
        }
    }

    function scheduleFilterSubmit() {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => loadResults(urlFromForm()), 300);
    }

    function syncFilterFromUrl() {
        const params = new URL(window.location.href).searchParams;
        searchInput.value = params.get('search') || '';
        sectorSelect.value = params.get('linh_vuc') || '';
        if (window.CenterFormSelect) window.CenterFormSelect.sync(sectorSelect);
    }

    function openForm(mode, company) {
        form.reset();
        document.getElementById('companyFormMode').value = mode;
        document.getElementById('companyFormId').value = company ? company.id : '';
        form.action = mode === 'edit' ? company.update_url : storeUrl;
        title.textContent = mode === 'edit' ? 'Sửa thông tin doanh nghiệp' : 'Thêm doanh nghiệp';
        submit.querySelector('span').textContent = mode === 'edit' ? 'Lưu thay đổi' : 'Lưu doanh nghiệp';
        Object.keys(fields).forEach(key => {
            document.getElementById(fields[key]).value = company && company[key] ? company[key] : '';
        });
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        document.getElementById('companyName').focus();
    }

    function closeForm() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function closeDelete() {
        deleteModal.classList.remove('is-visible');
        deleteModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    filterForm.addEventListener('submit', event => {
        event.preventDefault();
        scheduleFilterSubmit();
    });
    resetButton.addEventListener('click', event => {
        event.preventDefault();
        window.clearTimeout(debounceTimer);
        filterForm.reset();
        searchInput.value = '';
        sectorSelect.value = '';
        if (window.CenterFormSelect) window.CenterFormSelect.sync(sectorSelect);
        loadResults(filterForm.action);
    });
    results.addEventListener('click', event => {
        const pageLink = event.target.closest('a[href]');
        if (pageLink && pageLink.closest('[class*="pagination"], nav')) {
            event.preventDefault();
            loadResults(pageLink.href);
            return;
        }

        const editButton = event.target.closest('[data-edit-company]');
        if (editButton) {
            openForm('edit', companies[editButton.dataset.editCompany]);
            return;
        }

        const deleteButton = event.target.closest('[data-delete-company]');
        if (deleteButton) {
            const company = companies[deleteButton.dataset.deleteCompany];
            deleteMessage.textContent = 'Bạn có chắc muốn xóa doanh nghiệp “' + company.ten + '”? Thao tác này không thể hoàn tác.';
            deleteForm.action = company.destroy_url;
            deleteModal.classList.add('is-visible');
            deleteModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
    });
    window.addEventListener('popstate', () => {
        syncFilterFromUrl();
        loadResults(window.location.href, false, true);
    });
    document.querySelectorAll('[data-open-company-modal]').forEach(button => button.addEventListener('click', () => openForm('add', null)));
    document.querySelectorAll('[data-close-modal]').forEach(button => button.addEventListener('click', closeForm));
    deleteCancel.addEventListener('click', closeDelete);
    deleteConfirm.addEventListener('click', () => {
        if (deleteConfirm.disabled) return;
        deleteConfirm.disabled = true;
        deleteConfirm.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang xóa...</span>';
        deleteForm.requestSubmit();
    });
    modal.addEventListener('click', event => { if (event.target === modal) closeForm(); });
    deleteModal.addEventListener('click', event => { if (event.target === deleteModal) closeDelete(); });
    document.querySelectorAll('.dn-form,#deleteCompanyForm').forEach(target => target.addEventListener('submit', () => {
        const button = target.querySelector('button[type="submit"]');
        if (!button || button.disabled) return;
        button.disabled = true;
        button.classList.add('is-loading');
        const icon = button.querySelector('i');
        if (icon) icon.className = 'fa fa-spinner';
    }));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeForm();
            closeDelete();
        }
    });

    @if($errors->any())
        const oldValues = {!! \Illuminate\Support\Js::from(old()) !!};
        openForm(
            {!! \Illuminate\Support\Js::from($oldMode === 'edit' ? 'edit' : 'add') !!},
            {!! $oldMode === 'edit' && $oldCompanyId ? 'companies[' . json_encode((string)$oldCompanyId) . ']' : 'null' !!}
        );
        Object.keys(fields).forEach(key => {
            if (Object.prototype.hasOwnProperty.call(oldValues, key)) {
                document.getElementById(fields[key]).value = oldValues[key] || '';
            }
        });
    @endif
});
</script>
@endsection
