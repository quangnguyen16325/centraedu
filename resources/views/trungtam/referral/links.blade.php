@extends('trungtam.center_admin_master')
@section('title', 'Quản lý link tracking')
@section('content')
@foreach ($referralStylesheets as $stylesheetUrl)
    <link rel="stylesheet" href="{{ $stylesheetUrl }}">
@endforeach
<div class="col-md-12 center-management-responsive referral-page">
    <x-center.page-header title="Nguồn học viên" description="Lưu và chia sẻ link marketing thi thử trong một danh sách chung." icon="fa-link">
        @unless(session('is_trial_report_viewer'))
        <x-slot:actions><button type="button" class="center-page-header-btn" id="referralAddLink"><i class="fa fa-plus" aria-hidden="true"></i> Thêm link / Nhập nhiều link</button></x-slot:actions>
        @endunless
    </x-center.page-header>
    <nav class="referral-tabs" aria-label="Quản lý nguồn học viên">
        <a class="referral-tab" href="{{ $leadUrl }}"><i class="fa fa-list" aria-hidden="true"></i> Danh sách đăng ký</a>
        <a class="referral-tab" href="{{ $reportUrl }}"><i class="fa fa-bar-chart" aria-hidden="true"></i> Báo cáo thi theo nguồn</a>
        <a class="referral-tab is-active" href="{{ $listUrl }}" aria-current="page"><i class="fa fa-link" aria-hidden="true"></i> Quản lý link tracking</a>
    </nav>
    @unless(session('is_trial_report_viewer'))
    <details class="center-data-table-panel referral-link-import" id="referralLinkImport">
        <summary><span class="referral-link-import-icon"><i class="fa fa-link" aria-hidden="true"></i></span><span class="referral-link-import-heading"><strong>Thêm link tracking</strong><small>Dán link → Xem trước → Lưu vào kho</small></span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
        <form id="referralLinkImportForm" action="{{ $importUrl }}" method="POST">
            @csrf
            <div class="referral-link-input-heading"><label for="referralLinkInput" class="center-filter-label">Dán link tracking</label><span>Tối đa {{ $limit }} link/lần</span></div>
            <textarea id="referralLinkInput" name="links" rows="4" maxlength="200000" required placeholder="https://thithu.edura.edu.vn/?utm_source=Zalo&amp;utm_medium=Zalo_JLPT_mess_pdt&amp;utm_campaign=JLPT"></textarea>
            <p class="referral-link-input-hint">Mỗi link một dòng. Hệ thống tự tách UTM và bỏ qua link trùng.</p>
            <div class="referral-link-import-actions">
                <button type="submit" class="center-filter-btn-reset"><i class="fa fa-eye" aria-hidden="true"></i> Xem trước</button>
                <button type="button" class="center-filter-btn-submit" id="referralSaveLinks" disabled><i class="fa fa-check" aria-hidden="true"></i> Lưu link hợp lệ</button>
                <span id="referralLinkImportStatus" role="status" aria-live="polite"></span>
            </div>
            <div class="referral-link-preview" id="referralLinkPreview" hidden>
                <x-center.data-table min-width="1000" label="Xem trước link tracking">
                    <x-slot:head><tr><th>Dòng</th><th>UTM Source</th><th>UTM Medium</th><th>UTM Campaign</th><th>Kết quả</th></tr></x-slot:head>
                    <tr><td colspan="5">Chưa có dữ liệu xem trước.</td></tr>
                </x-center.data-table>
            </div>
        </form>
    </details>
    @endunless
    <x-center.filter-bar id="referralLinkFilters" :action="$listUrl" :collapsible="false" search-name="q" search-label="Tìm link tracking" search-placeholder="Tìm theo kênh, mã phụ trách hoặc chiến dịch..." :search-value="$search" :reset-url="$listUrl">
        <x-slot:fields><input type="hidden" name="tab" value="links"></x-slot:fields>
    </x-center.filter-bar>
    <p id="referralLinkActionStatus" role="status" aria-live="polite"></p>
    <div class="center-data-table-panel">
        <div class="center-data-table-panel-head"><span class="center-data-table-panel-title">Kho link thi thử</span><span class="center-data-table-panel-meta">{{ number_format($links->total()) }} link phù hợp · Sao chép để chia sẻ trên các kênh marketing</span></div>
        <x-center.data-table min-width="1350" label="Danh sách link marketing thi thử">
            <x-slot:head><tr><th style="width:65px">STT</th><th style="width:220px">Link trang đích</th><th style="width:120px">UTM Source</th><th style="width:290px">UTM Medium</th><th style="width:150px">UTM Campaign</th><th>Link tracking</th><th style="width:150px">Thao tác</th></tr></x-slot:head>
            @forelse ($links as $link)
                <tr>
                    <td>{{ $links->firstItem() + $loop->index }}</td>
                    <td><a href="{{ $link->landing_url }}" target="_blank" rel="noopener noreferrer">{{ $link->landing_url }}</a></td>
                    <td><x-center.badge tone="red">{{ $link->utm_source }}</x-center.badge></td>
                    <td><strong>{{ $link->utm_medium }}</strong></td>
                    <td>{{ $link->utm_campaign }}</td>
                    <td><a class="referral-link-url" href="{{ $link->tracking_url }}" target="_blank" rel="noopener noreferrer">{{ $link->tracking_url }}</a></td>
                    <td><div class="referral-link-actions">
                        <button type="button" class="center-act-btn center-act-btn-view" data-copy-tracking="{{ $link->tracking_url }}" aria-label="Sao chép {{ $link->utm_medium }}"><i class="fa fa-copy" aria-hidden="true"></i></button>
                        @unless(session('is_trial_report_viewer'))
                        <button type="button" class="center-act-btn center-act-btn-edit" title="Sửa link" data-edit-link="{{ $link->id }}" data-link-url="{{ $link->tracking_url }}" aria-label="Sửa {{ $link->utm_medium }}"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                        <button type="button" class="center-act-btn center-act-btn-danger" title="Xóa link" data-delete-link="{{ $link->id }}" data-link-label="{{ $link->utm_medium }}" aria-label="Xóa {{ $link->utm_medium }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                        @endunless
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="referral-report-empty"><strong>Chưa có link tracking phù hợp</strong>@unless(session('is_trial_report_viewer'))<span>Bấm Thêm link để dán các link marketing đang sử dụng.</span>@endunless</td></tr>
            @endforelse
        </x-center.data-table>
    </div>
    @if ($links->hasPages())
        <x-center.pagination :paginator="$links" item-label="link tracking" />
    @endif
</div>
@unless(session('is_trial_report_viewer'))
<x-center.form-modal id="referralEditLinkModal" title="Sửa link tracking" description="Dán link mới để cập nhật thông tin UTM trong kho link." on-close="closeReferralLinkEditor">
    <form id="referralEditLinkForm" class="referral-link-editor">
        <label for="referralEditLinkInput" class="center-filter-label">Link tracking</label>
        <textarea id="referralEditLinkInput" rows="4" maxlength="2048" required></textarea>
        <p role="status" id="referralEditLinkStatus" aria-live="polite"></p>
        <div class="referral-link-import-actions">
            <button type="button" class="center-filter-btn-reset" onclick="closeReferralLinkEditor()">Hủy</button>
            <button type="submit" class="center-filter-btn-submit">Lưu thay đổi</button>
        </div>
    </form>
</x-center.form-modal>
<x-center.confirm-modal id="referralDeleteLinkModal" title="Xóa link tracking" confirm-text="Xóa khỏi kho" cancel-text="Hủy" />
@endunless
<script>
@unless(session('is_trial_report_viewer'))
const importPanel = document.getElementById('referralLinkImport');
const importForm = document.getElementById('referralLinkImportForm');
const linkInput = document.getElementById('referralLinkInput');
const saveLinks = document.getElementById('referralSaveLinks');
const importStatus = document.getElementById('referralLinkImportStatus');
const previewPanel = document.getElementById('referralLinkPreview');
let previewValue = '';
let importing = false;
document.getElementById('referralAddLink').addEventListener('click', () => {
    importPanel.open = true;
    linkInput.focus();
});
linkInput.addEventListener('input', () => {
    saveLinks.disabled = true;
    previewValue = '';
    previewPanel.hidden = true;
    importStatus.textContent = '';
});
async function submitTrackingLinks(mode) {
    if (importing || !importForm.reportValidity()) return;
    if (mode === 'import' && previewValue !== linkInput.value) return;
    importing = true;
    importForm.querySelectorAll('button').forEach((button) => { button.disabled = true; });
    linkInput.readOnly = true;
    importStatus.textContent = mode === 'import' ? 'Đang lưu link...' : 'Đang kiểm tra...';
    try {
        const response = await fetch(importForm.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': importForm.querySelector('[name="_token"]').value},
            body: JSON.stringify({links: linkInput.value, mode})
        });
        const result = await response.json();
        if (!response.ok) throw new Error(Object.values(result.errors || {}).flat().join(' ') || result.message || 'Không thể lưu link. Vui lòng thử lại.');
        if (mode === 'import') {
            importStatus.textContent = 'Đã thêm ' + result.inserted + ' link; bỏ qua ' + result.skipped + ' link trùng hoặc không hợp lệ.';
            window.location.assign(@json($listUrl));
            return;
        }
        const body = previewPanel.querySelector('tbody');
        body.replaceChildren();
        result.rows.forEach((item) => {
            const row = document.createElement('tr');
            [item.line, item.utm_source || '—', item.utm_medium || '—', item.utm_campaign || '—', item.error || 'Sẵn sàng thêm'].forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.append(cell);
            });
            body.append(row);
        });
        previewValue = linkInput.value;
        previewPanel.hidden = false;
        importStatus.textContent = result.valid + ' link có thể thêm / ' + result.rows.length + ' link đã kiểm tra.';
        saveLinks.textContent = 'Lưu ' + result.valid + ' link hợp lệ';
        saveLinks.disabled = result.valid === 0;
    } catch (error) {
        importStatus.textContent = error.message || 'Không thể kết nối. Vui lòng thử lại.';
        saveLinks.disabled = true;
    } finally {
        importing = false;
        linkInput.readOnly = false;
        importForm.querySelector('[type="submit"]').disabled = false;
    }
}
importForm.addEventListener('submit', (event) => { event.preventDefault(); submitTrackingLinks('preview'); });
saveLinks.addEventListener('click', () => submitTrackingLinks('import'));
@endunless
document.querySelectorAll('[data-copy-tracking]').forEach((button) => button.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(button.dataset.copyTracking);
        button.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i>';
        button.title = 'Đã sao chép';
    } catch (error) {
        window.prompt('Sao chép link tracking:', button.dataset.copyTracking);
    }
}));
@unless(session('is_trial_report_viewer'))
const editLinkModal = document.getElementById('referralEditLinkModal');
const editLinkForm = document.getElementById('referralEditLinkForm');
const editLinkInput = document.getElementById('referralEditLinkInput');
const editLinkStatus = document.getElementById('referralEditLinkStatus');
let editingLinkId = null;
let mutatingLink = false;
let editorTrigger = null;
function closeReferralLinkEditor() {
    if (mutatingLink) return;
    editLinkModal.classList.remove('show');
    editLinkModal.setAttribute('aria-hidden', 'true');
    if (editorTrigger) editorTrigger.focus();
}
async function mutateTrackingLink(id, action, links) {
    const response = await fetch(@json($mutationUrl), {
        method: 'POST', credentials: 'same-origin',
        headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': importForm.querySelector('[name="_token"]').value},
        body: JSON.stringify({id, action, links})
    });
    const result = await response.json();
    if (!response.ok) throw new Error(Object.values(result.errors || {}).flat().join(' ') || result.message || 'Không thể cập nhật link.');
    window.location.reload();
}
document.querySelectorAll('[data-edit-link]').forEach((button) => button.addEventListener('click', () => {
    if (mutatingLink) return;
    editingLinkId = button.dataset.editLink;
    editorTrigger = button;
    editLinkInput.value = button.dataset.linkUrl;
    editLinkStatus.textContent = '';
    editLinkModal.classList.add('show');
    editLinkModal.setAttribute('aria-hidden', 'false');
    editLinkInput.focus();
}));
editLinkModal.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeReferralLinkEditor();
    if (event.key === 'Tab') {
        const controls = Array.from(editLinkModal.querySelectorAll('button:not(:disabled), textarea:not(:disabled)'));
        const first = controls[0];
        const last = controls[controls.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }
});
editLinkForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (mutatingLink || !editLinkForm.reportValidity()) return;
    mutatingLink = true;
    editLinkForm.querySelector('[type="submit"]').disabled = true;
    editLinkStatus.textContent = 'Đang lưu...';
    try {
        await mutateTrackingLink(editingLinkId, 'update', editLinkInput.value);
    } catch (error) {
        editLinkStatus.textContent = error.message;
    } finally {
        mutatingLink = false;
        editLinkForm.querySelector('[type="submit"]').disabled = false;
    }
});
document.querySelectorAll('[data-delete-link]').forEach((button) => button.addEventListener('click', async () => {
    if (mutatingLink) return;
    const confirmed = await window.centerConfirmModal('referralDeleteLinkModal', {
        message: 'Xóa link ' + button.dataset.linkLabel + ' khỏi kho quản lý? Nguồn học viên và báo cáo đã ghi nhận vẫn được giữ nguyên. Link đã chia sẻ vẫn hoạt động.'
    });
    if (!confirmed || mutatingLink) return;
    mutatingLink = true;
    button.disabled = true;
    try {
        await mutateTrackingLink(button.dataset.deleteLink, 'delete', null);
    } catch (error) {
        document.getElementById('referralLinkActionStatus').textContent = error.message;
    } finally {
        mutatingLink = false;
        button.disabled = false;
    }
}));
@endunless
</script>
@endsection
