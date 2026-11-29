@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@php
    $shortenQdFileName = static function (?string $fileName): string {
        $fileName = trim((string)$fileName);

        if ('' === $fileName) {
            return 'Tệp đính kèm';
        }

        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $basename = pathinfo($fileName, PATHINFO_FILENAME);
        $suffix = '' !== $extension ? '.' . $extension : '';

        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $basename)) {
            return substr($basename, 0, 8) . '...' . substr($basename, -4) . $suffix;
        }

        if (mb_strlen($fileName) <= 22) {
            return $fileName;
        }

        $keep = max(8, 18 - mb_strlen($suffix));

        return mb_substr($basename, 0, $keep) . '...' . $suffix;
    };
@endphp
<style>
.qd-header {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 62%, var(--primary-light)) !important;
    border-radius: 24px;
    isolation: isolate;
    overflow: hidden;
    padding: 28px 40px;
    position: relative;
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 12px 28px rgba(var(--primary-rgb, 30, 58, 138), .2);
}
.qd-header::before,
.qd-header::after {
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    content: '';
    pointer-events: none;
    position: absolute;
    z-index: -1;
}
.qd-header::before {
    height: 190px;
    right: -44px;
    top: -120px;
    width: 190px;
}
.qd-header::after {
    bottom: -102px;
    height: 150px;
    right: 78px;
    width: 150px;
}
.qd-header-content {
    align-items: center;
    display: flex;
    justify-content: space-between;
    position: relative;
}
.qd-header-copy {
    min-width: 0;
}
.qd-header-title-group {
    align-items: center;
    display: flex;
    gap: 12px;
}
.qd-header-icon {
    align-items: center;
    color: #fff;
    display: inline-flex;
    flex: 0 0 28px;
    font-size: 21px;
    height: 28px;
    justify-content: center;
}
.qd-header-title {
    color: #fff !important;
    font-family: Inter, sans-serif;
    font-size: 22px;
    font-weight: 700;
    margin: 0 0 4px;
}
.qd-header-icon i,
.qd-header-subtitle {
    color: #fff !important;
}
.qd-header-subtitle {
    font-size: 13px;
    margin: 0;
    opacity: .9;
}
.qd-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 0;
    margin-bottom: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}
.qd-card:hover {
    border-color: var(--primary-color) !important;
    box-shadow: 0 8px 24px rgba(87, 16, 16, 0.08);
    transform: translateY(-2px);
}
.qd-type {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}
.qd-quy_che { background: #fde8e8; color: #9b1c1c; }
.qd-gio_day { background: #ebf5ff; color: #1e429f; }
.qd-cham_cong { background: #f3faf7; color: #03543f; }
.qd-khac, .qd-general { background: #f3f4f6; color: #4b5563; }

.qb-btn-hero {
    background: rgba(255, 255, 255, .1);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, .2);
    color: #fff;
    border-radius: 12px;
    height: 40px;
    padding: 0 18px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: none;
    transition: all .2s cubic-bezier(.4, 0, .2, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    text-decoration: none !important;
}
.qb-btn-hero:hover {
    background: rgba(255, 255, 255, .2);
    border-color: rgba(255, 255, 255, .4);
    transform: translateY(-1px);
    color: #fff;
}

.modal-input {
    border-radius: 10px !important;
    border: 1px solid #cbd5e1 !important;
    padding: 10px 14px !important;
    transition: all 0.2s ease !important;
}
.modal-input:focus,
.qd-modal-input:focus,
.cat-control:focus {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.2) !important;
    outline: none !important;
}

.cat-panel {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: visible;
    padding: 0;
    margin-bottom: 16px;
    box-shadow: 0 10px 40px rgba(49, 16, 66, .04), 0 1px 3px rgba(0, 0, 0, .02);
    position: relative;
    z-index: 2;
}
.cat-toolbar {
    display: flex;
    gap: 14px;
    align-items: flex-end !important;
    flex-wrap: wrap;
    margin: 0 !important;
    padding: 18px 22px !important;
}
.cat-toolbar .cat-field {
    display: flex;
    flex: 1 1 200px !important;
    flex-direction: column;
    gap: 6px;
    min-width: 200px !important;
}
.cat-field label,
.cat-field .center-form-select__label {
    display: block;
    line-height: 14px;
    margin: 0 0 6px 0 !important;
    font-size: 12px !important;
    color: #475569 !important;
    font-weight: 700 !important;
    white-space: nowrap;
}
.cat-control {
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    padding: 0 14px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    height: 42px !important;
    transition: all .2s ease;
    background: #fff !important;
    box-sizing: border-box;
}
.cat-field .center-form-select {
    display: flex !important;
    flex-direction: column !important;
    margin: 0 !important;
    width: 100%;
}
.cat-field .center-form-select__button {
    margin: 0 !important;
    height: 42px !important;
    border-radius: 12px !important;
    border: 1.5px solid #e2e8f0 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
}
.cat-toolbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    margin-left: auto;
    padding-top: 0 !important;
    height: 42px;
}
.cat-btn {
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 12px !important;
    padding: 0 20px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 42px !important;
    min-width: 100px;
    box-sizing: border-box;
    color: #4b5563;
}
.cat-toolbar .cat-control,
.cat-toolbar .cat-btn {
    margin: 0 !important;
}
.cat-btn-primary {
    border-color: var(--primary-color) !important;
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), .22);
    color: #fff !important;
}
.cat-btn-primary i {
    color: #fff !important;
}
.cat-toolbar-actions .cat-btn:not(.cat-btn-primary) i {
    color: var(--primary-color) !important;
}
.cat-btn:not(.cat-btn-primary) {
    background: #f1f5f9;
    color: #475569;
}
.cat-btn:focus,
.cat-btn:active,
a.cat-btn:hover,
a.cat-btn:focus,
a.cat-btn:active {
    outline: none !important;
    outline-offset: 0 !important;
    text-decoration: none !important;
}
.cat-btn:not(.cat-btn-primary):hover,
.cat-btn:not(.cat-btn-primary):focus,
.cat-btn:not(.cat-btn-primary):active {
    background: #e2e8f0;
    border-color: #cbd5e1 !important;
    box-shadow: none !important;
    color: #1e293b;
}
.cat-btn-primary:hover,
.cat-btn-primary:focus {
    background: var(--primary-dark) !important;
    border-color: var(--primary-dark) !important;
    color: #fff !important;
}
.qd-form-alert {
    align-items: center;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 10px;
    color: #b91c1c;
    display: flex;
    font-size: 13px;
    font-weight: 600;
    gap: 8px;
    margin-bottom: 16px;
    padding: 10px 12px;
}
.qd-modal-backdrop {
    align-items: center;
    backdrop-filter: blur(4px);
    background: rgba(15, 23, 42, .6);
    display: none;
    inset: 0;
    justify-content: center;
    overflow-y: auto;
    padding: 24px;
    position: fixed;
    z-index: 9999;
}
.qd-modal-backdrop.active {
    display: flex;
}
.qd-modal {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
    max-width: 620px;
    overflow: hidden;
    width: 100%;
}
.qd-modal-sm {
    max-width: 480px;
}
.qd-modal-header {
    align-items: center;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    padding: 20px 28px;
}
.qd-modal-header h4 {
    align-items: center;
    color: #0f172a;
    display: flex;
    font-size: 18px;
    font-weight: 800;
    gap: 10px;
    margin: 0;
}
.qd-modal-header h4 i {
    color: var(--primary-color);
}
.qd-modal-close {
    align-items: center;
    background: #f1f5f9;
    border: 0;
    border-radius: 50%;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    font-size: 21px;
    height: 34px;
    justify-content: center;
    line-height: 1;
    padding: 0;
    width: 34px;
}
.qd-modal-close:hover {
    background: #e2e8f0;
    color: #334155;
}
.qd-modal-body {
    padding: 24px 28px;
}
.qd-modal-footer {
    align-items: center;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding: 16px 28px;
}
.qd-modal-field {
    margin-bottom: 16px;
}
.qd-modal-field label {
    color: #475569;
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 6px;
}
.qd-modal-field label .required {
    color: #e11d48;
}
.qd-modal-input {
    background: #fff;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    box-shadow: none !important;
    color: #334155;
    font-size: 13px;
    min-height: 42px;
    padding: 10px 13px;
    transition: all .2s ease;
}
.qd-modal-input:focus {
    border-color: var(--primary-color) !important;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .1) !important;
}
.qd-modal-input.is-invalid {
    background: #fffafa;
    border-color: #f43f5e !important;
    box-shadow: 0 0 0 3px rgba(244, 63, 94, .1) !important;
}
.qd-field-error {
    color: #e11d48;
    display: none;
    font-size: 12px;
    font-weight: 600;
    margin-top: 5px;
}
.qd-file-box {
    align-items: center;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
    box-sizing: border-box;
    display: flex;
    flex-wrap: nowrap;
    gap: 10px;
    max-width: 100%;
    min-width: 0;
    padding: 8px 10px;
    width: 100%;
}
.qd-file-box .center-form-file {
    flex: 1;
    max-width: 100%;
    min-width: 0;
    width: 100%;
}
.qd-file-current {
    align-items: center;
    color: #475569;
    display: none;
    flex-wrap: wrap;
    font-size: 12.5px;
    gap: 8px 14px;
    margin-top: 8px;
}
.qd-file-current.is-visible {
    display: flex;
}
.qd-file-current-info {
    align-items: center;
    display: inline-flex;
    gap: 6px;
}
.qd-file-current-info i {
    color: var(--primary-color);
}
.qd-file-remove {
    align-items: center;
    color: #ef4444;
    cursor: pointer;
    display: inline-flex;
    font-weight: 400;
    gap: 6px;
    line-height: 1;
    margin: 0;
}
.qd-file-remove input[type="checkbox"] {
    accent-color: var(--primary-color) !important;
    cursor: pointer;
    flex-shrink: 0;
    height: 16px;
    margin: 0 !important;
    width: 16px;
}
.qd-card-main {
    min-width: 0;
}
.qd-file-wrap {
    margin-top: 12px;
    max-width: 100%;
    min-width: 0;
}
.qd-file-chip {
    align-items: center;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-sizing: border-box;
    color: #0f172a;
    display: inline-flex;
    font-size: 12px;
    font-weight: 600;
    gap: 6px;
    max-width: 100%;
    min-width: 0;
    padding: 6px 12px;
    text-decoration: none;
}
.qd-file-chip:hover,
.qd-file-chip:focus {
    color: #0f172a;
    text-decoration: none;
}
.qd-file-chip i {
    color: var(--primary-color);
    flex-shrink: 0;
}
.qd-file-chip-name {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.qd-modal-input.is-invalid + .qd-field-error {
    display: block;
}
.qd-modal-btn {
    align-items: center;
    border-radius: 10px;
    cursor: pointer;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 7px;
    height: 42px;
    justify-content: center;
    padding: 0 20px;
}
.qd-modal-btn-cancel {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    color: #475569;
}
.qd-modal-btn-submit {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
    border: 0;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .2);
    color: #fff;
}
.qd-modal-btn-delete {
    background: var(--primary-color);
    border: 0;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .22);
    color: #fff;
}
.qd-confirm-modal {
    max-width: 440px;
}
.qd-confirm-header {
    align-items: center;
    border-bottom: 0;
    gap: 10px;
    justify-content: flex-start;
    padding: 18px 20px 12px;
}
.qd-confirm-header h4 {
    color: #172033;
    font-size: 16px;
    font-weight: 700;
}
.qd-confirm-icon {
    align-items: center;
    background: #fff1f2;
    border-radius: 50%;
    color: #be123c;
    display: inline-flex;
    font-size: 16px;
    height: 32px;
    justify-content: center;
    width: 32px;
}
.qd-confirm-body {
    color: #64748b;
    font-size: 13px;
    line-height: 1.55;
    padding: 0 20px 18px;
}
.qd-confirm-body p {
    margin: 0;
}
.qd-confirm-footer {
    gap: 8px;
    padding: 12px 20px;
}
.qd-confirm-footer .qd-modal-btn { border-radius:6px; font-size:12px; font-weight:600; height:34px; padding:0 13px; }
.qd-confirm-footer .qd-modal-btn-cancel { border:1px solid #cbd5e1; }
.qd-confirm-footer .qd-modal-btn-delete { border:1px solid var(--primary-color); box-shadow:none; }

.btn-edit-subject, .btn-del-subject {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all .15s ease;
    text-decoration: none;
}
.btn-edit-subject {background:#fef3c7;color:#d97706}
.btn-edit-subject:hover {background:#fde68a;color:#b45309;transform:translateY(-1px)}
.btn-del-subject {background:#fef2f2;color:#ef4444}
.btn-del-subject:hover {background:#fee2e2;color:#b91c1c;transform:translateY(-1px)}
@media (max-width: 767px) {
    .qd-page {
        box-sizing: border-box;
        float: none !important;
        max-width: none;
        padding: 0 12px;
        width: 100% !important;
    }
    .qd-header {
        border-radius: 14px;
        padding: 17px;
    }
    .qd-header-content {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 14px;
    }
    .qd-header-title {
        font-size: 20px;
    }
    .qd-header .qb-btn-hero {
        justify-content: center;
        width: 100%;
    }
    .qd-modal-backdrop {
        align-items: flex-start;
        padding: 18px 12px;
    }
    .qd-modal-header,
    .qd-modal-body,
    .qd-modal-footer {
        padding-left: 20px;
        padding-right: 20px;
    }
    .qd-modal-footer {
        flex-direction: column-reverse;
    }
    .qd-modal-btn {
        width: 100%;
    }
    .cat-toolbar {
        align-items: stretch;
        flex-direction: column;
        gap: 12px;
        justify-content: flex-start;
        padding: 14px !important;
        width: 100%;
    }
    .cat-toolbar-actions {
        align-items: stretch;
        flex-direction: row;
        height: auto;
        margin-left: 0;
        width: 100%;
    }
    .cat-toolbar-actions .cat-btn {
        flex: 1 1 0;
        height: 45px !important;
        min-height: 45px;
        min-width: 0;
        width: auto;
    }
    .cat-field label {
        display: block;
    }
    .cat-toolbar .cat-field {
        flex: 0 0 auto !important;
        min-width: 0 !important;
        width: 100%;
    }
    .cat-control {
        width: 100%;
    }
    .qd-card > div {
        align-items: stretch !important;
        flex-direction: column;
    }
    .qd-file-chip {
        width: 100%;
    }
    .qd-card > div > div:last-child {
        border-left: 0 !important;
        border-top: 1px solid #f1f5f9;
        justify-content: flex-end;
        padding: 12px 16px !important;
    }
    #addQd {
        align-items: flex-start !important;
        overflow-y: auto;
        padding: 14px;
    }
    #addQd > div {
        margin: auto 0;
        width: 100% !important;
    }
}
</style>

<div class="col-md-12 qd-page">
    <x-center.page-header
        title="Quy định giáo viên"
        description="Quản lý nội quy, quy chế giảng dạy trung tâm"
        icon="fa-gavel"
        action-label="Thêm mới"
        action-icon="fa-plus"
        action-on-click="openCreateModal()"
    />

    <div class="cat-panel">
        <form method="GET" action="/admincp/center/quy-dinh-gv" class="cat-toolbar">
            <div class="cat-field">
                <label>Tìm kiếm</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm ..." class="cat-control">
            </div>
            <div class="cat-field">
                <x-center.form-select id="qd-filter-type" name="loai" :options="$ruleTypeOptions" :selected="request('loai')" placeholder="-- Tất cả --" label="Loại danh mục" />
            </div>
            <div class="cat-field">
                <x-center.form-select id="qd-filter-sort" name="sort" :options="$ruleSortOptions" :selected="request('sort', 'newest')" placeholder="Chọn cách sắp xếp" label="Sắp xếp" />
            </div>
            <div class="cat-toolbar-actions">
                <button type="submit" class="cat-btn cat-btn-primary"><i class="fa fa-filter"></i> Lọc</button>
                <a href="/admincp/center/quy-dinh-gv" class="cat-btn cat-reset-btn"><i class="fa fa-refresh"></i> Đặt lại</a>
            </div>
        </form>
    </div>

    <div id="qdResults">
    @forelse($rules as $r)
    <div class="qd-card">
        <div style="display:flex;justify-content:space-between;align-items:stretch">
            <div class="qd-card-main" style="flex:1;padding:16px 20px">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap">
                    <span class="qd-type qd-{{ $r->loai }}">{{ $ruleTypeLabels[$r->loai] ?? $r->loai }}</span>
                    <strong style="font-size:15px;color:#1e293b">{{ $r->tieu_de }}</strong>
                    @if(!$r->is_active)
                        <span style="font-size:10px;color:#ef4444;background:#fef2f2;border:1px solid #fee2e2;padding:2px 6px;border-radius:4px;font-weight:600">Tắt</span>
                    @endif
                </div>
                <div style="font-size:14px;color:#475569;line-height:1.6">
                    @php
                        $rawContent = str_replace('\n', "\n", $r->noi_dung ?? '');
                        $hasHtml = $rawContent !== strip_tags($rawContent);
                    @endphp
                    @if($hasHtml)
                        {!! $rawContent !!}
                    @else
                        {!! nl2br(e($rawContent)) !!}
                    @endif
                </div>
                @if(!empty($r->file_path))
                @php
                    $qdFileLabel = $shortenQdFileName($r->file_name ?? '');
                    $qdFileTitle = trim((string)($r->file_name ?? '')) ?: $qdFileLabel;
                @endphp
                <div class="qd-file-wrap">
                    <a href="{{ asset($r->file_path) }}" target="_blank" class="qd-file-chip" title="{{ $qdFileTitle }}">
                        <i class="fa fa-paperclip" aria-hidden="true"></i>
                        <span class="qd-file-chip-name">{{ $qdFileLabel }}</span>
                    </a>
                </div>
                @endif
            </div>
            <div style="display:flex;align-items:center;gap:8px;padding:0 16px;border-left:1px solid #f1f5f9;flex-shrink:0">
                <button type="button" class="btn-edit-subject" onclick="editQd({{ json_encode($r) }})" title="Sửa">
                    <i class="fa fa-pencil"></i>
                </button>
                <button type="button" class="btn-del-subject" onclick="openDeleteModal({{ $r->id }})" title="Xóa">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px 20px;text-align:center;color:#94a3b8;box-shadow:0 4px 12px rgba(15,23,42,0.02)">
        <i class="fa fa-gavel" style="font-size:48px;display:block;margin-bottom:16px;color:#cbd5e1"></i>
        <span style="font-size:14.5px;font-weight:500">Chưa có quy định nào được tìm thấy</span>
    </div>
    @endforelse

    @if ($rules->lastPage() > 1)
        @php
            $currentPage = $rules->currentPage();
            $lastPage = $rules->lastPage();
            $total = $rules->total();
            $firstItem = $rules->firstItem();
            $lastItem = $rules->lastItem();

            $startPage = max($currentPage - 2, 1);
            $endPage = min($startPage + 4, $lastPage);

            if ($endPage - $startPage < 4) {
                $startPage = max($endPage - 4, 1);
            }
        @endphp

        <div class="center-pagination-wrapper">
            <div class="center-pagination-info">
                Hiển thị {{ $firstItem }}-{{ $lastItem }} / {{ $total }} bản ghi
            </div>
            <div class="center-pagination">
                @if ($currentPage > 1)
                    <a href="{{ $rules->appends(request()->query())->url(1) }}" class="center-pagination-arrow" title="Trang đầu">&laquo;</a>
                @else
                    <span class="center-pagination-arrow disabled">&laquo;</span>
                @endif

                @if ($rules->onFirstPage())
                    <span class="center-pagination-arrow disabled">&lsaquo;</span>
                @else
                    <a href="{{ $rules->appends(request()->query())->previousPageUrl() }}" class="center-pagination-arrow" title="Trang trước">&lsaquo;</a>
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page == $currentPage)
                        <span class="center-pagination-num active">{{ $page }}</span>
                    @else
                        <a href="{{ $rules->appends(request()->query())->url($page) }}" class="center-pagination-num">{{ $page }}</a>
                    @endif
                @endfor

                @if ($rules->hasMorePages())
                    <a href="{{ $rules->appends(request()->query())->nextPageUrl() }}" class="center-pagination-arrow" title="Trang sau">&rsaquo;</a>
                @else
                    <span class="center-pagination-arrow disabled">&rsaquo;</span>
                @endif

                @if ($currentPage < $lastPage)
                    <a href="{{ $rules->appends(request()->query())->url($lastPage) }}" class="center-pagination-arrow" title="Trang cuối">&raquo;</a>
                @else
                    <span class="center-pagination-arrow disabled">&raquo;</span>
                @endif
            </div>
        </div>
    @endif
    </div>
</div>

<div id="addQd" class="qd-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="qd-modal">
        <div class="qd-modal-header">
            <h4 id="modalTitle"><i class="fa fa-plus"></i> Thêm quy định mới</h4>
            <button type="button" class="qd-modal-close" onclick="closeQdModal()" aria-label="Đóng">&times;</button>
        </div>
        <form id="modalForm" action="/admincp/center/quy-dinh-gv/them" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="qd-modal-body">
                @if($errors->any())
                    <div class="qd-form-alert"><i class="fa fa-exclamation-circle"></i> Vui lòng kiểm tra lại các trường bắt buộc.</div>
                @endif
                <div class="qd-modal-field">
                    <label for="qdTitle">Tiêu đề quy định <span class="required">*</span></label>
                    <input id="qdTitle" type="text" name="tieu_de" class="form-control qd-modal-input {{ $errors->has('tieu_de') ? 'is-invalid' : '' }}" value="{{ old('tieu_de') }}" placeholder="Nhập tiêu đề quy định..." required>
                    <span class="qd-field-error">Vui lòng nhập tiêu đề quy định.</span>
                </div>
                <div class="qd-modal-field">
                    <label for="qdType">Loại quy định <span class="required">*</span></label>
                    <select id="qdType" name="loai" class="form-control qd-modal-input {{ $errors->has('loai') ? 'is-invalid' : '' }}" required>
                        <option value="quy_che" @selected(old('loai') === 'quy_che')>Quy chế</option>
                        <option value="gio_day" @selected(old('loai') === 'gio_day')>Giờ dạy</option>
                        <option value="cham_cong" @selected(old('loai') === 'cham_cong')>Chấm công</option>
                        <option value="khac" @selected(old('loai') === 'khac')>Khác</option>
                    </select>
                    <span class="qd-field-error">Vui lòng chọn loại quy định.</span>
                </div>
                <div class="qd-modal-field">
                    <label for="qdContent">Nội dung chi tiết <span class="required">*</span></label>
                    <textarea id="qdContent" name="noi_dung" class="form-control qd-modal-input {{ $errors->has('noi_dung') ? 'is-invalid' : '' }}" rows="5" placeholder="Nhập nội dung quy định chi tiết..." style="resize:vertical">{{ old('noi_dung') }}</textarea>
                    <span class="qd-field-error">Vui lòng nhập nội dung quy định.</span>
                </div>
                <div class="qd-modal-field">
                    <label for="qdFile">Văn bản / File đính kèm (PDF, Word, Excel, ZIP)</label>
                    <div class="qd-file-box">
                        <x-center.form-file
                            id="qdFile"
                            name="file_dinh_kem"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.png,.jpg,.jpeg"
                            choose-label="Chọn tệp"
                            empty-label="Chưa chọn tệp"
                        />
                    </div>
                    <div id="currentFileBox" class="qd-file-current">
                        <span class="qd-file-current-info">
                            <i class="fa fa-paperclip" aria-hidden="true"></i>
                            File hiện tại: <a id="currentFileLink" href="#" target="_blank" style="color:var(--primary-color);font-weight:600;text-decoration:underline"></a>
                        </span>
                        <label class="qd-file-remove" for="removeFileCb">
                            <input type="checkbox" id="removeFileCb" name="remove_file" value="1">
                            <span>Xóa file đính kèm này</span>
                        </label>
                    </div>
                </div>
                <div class="qd-modal-field" style="margin-bottom:0;display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="is_active" id="modalActive" value="1" @checked(old('is_active', true)) style="width:16px;height:16px;cursor:pointer;margin:0 !important;accent-color:var(--primary-color) !important">
                    <label for="modalActive" style="margin:0;font-weight:600;color:#334155;cursor:pointer">Hiển thị quy định này (Cho phép giảng viên xem)</label>
                </div>
            </div>
            <div class="qd-modal-footer">
                <button type="button" class="qd-modal-btn qd-modal-btn-cancel" onclick="closeQdModal()">Hủy</button>
                <button id="modalSubmitBtn" type="submit" class="qd-modal-btn qd-modal-btn-submit"><i class="fa fa-plus"></i> Thêm mới</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteQd" class="qd-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="deleteQdTitle">
    <div class="qd-modal qd-confirm-modal">
        <div class="qd-modal-header qd-confirm-header">
            <span class="qd-confirm-icon"><i class="fa fa-trash"></i></span>
            <h4 id="deleteQdTitle">Xác nhận xóa quy định</h4>
        </div>
        <form id="deleteQdForm" method="POST" action="">
            @csrf
            <div class="qd-confirm-body">
                <p>Quy định sẽ bị xóa. Hành động này không thể hoàn tác.</p>
            </div>
            <div class="qd-modal-footer qd-confirm-footer">
                <button type="button" class="qd-modal-btn qd-modal-btn-cancel" onclick="closeDeleteModal()">Hủy</button>
                <button type="submit" class="qd-modal-btn qd-modal-btn-delete">Xóa quy định</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
let qdEditor = null;
const qdFileEmptyLabel = 'Chưa chọn tệp';

function shortenQdFileName(fileName) {
    const name = String(fileName || '').trim();

    if (!name) {
        return 'Tệp đính kèm';
    }

    const lastDot = name.lastIndexOf('.');
    const extension = lastDot > 0 ? name.slice(lastDot) : '';
    const basename = lastDot > 0 ? name.slice(0, lastDot) : name;

    if (/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(basename)) {
        return basename.slice(0, 8) + '...' + basename.slice(-4) + extension;
    }

    if (name.length <= 22) {
        return name;
    }

    return basename.slice(0, Math.max(8, 18 - extension.length)) + '...' + extension;
}

function getQdFileRoot() {
    return document.querySelector('#modalForm [data-center-form-file]');
}

function resetQdFilePicker(fileName) {
    const root = getQdFileRoot();
    const input = root ? root.querySelector('[data-center-form-file-input]') : null;

    if (input) {
        input.value = '';
    }

    if (window.CenterFormFile && root) {
        if (fileName) {
            window.CenterFormFile.setFileLabel(root, fileName, true);
        } else {
            window.CenterFormFile.setFileLabel(root, qdFileEmptyLabel, false);
        }
    }
}

if (document.querySelector('#qdContent')) {
    ClassicEditor.create(document.querySelector('#qdContent'), {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
    }).then(editor => {
        qdEditor = editor;
    }).catch(err => {
        console.error('CKEditor init error:', err);
    });
}

function openCreateModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Thêm quy định mới';
    document.getElementById('modalForm').action = '/admincp/center/quy-dinh-gv/them';

    const form = document.getElementById('modalForm');
    form.reset();
    form.querySelector('[name="loai"]').value = 'quy_che';
    form.querySelector('[name="is_active"]').checked = true;

    if (qdEditor) qdEditor.setData('');

    document.getElementById('currentFileBox').classList.remove('is-visible');
    resetQdFilePicker();

    if (document.getElementById('removeFileCb')) document.getElementById('removeFileCb').checked = false;
    clearQdValidation();

    document.getElementById('modalSubmitBtn').innerHTML = '<i class="fa fa-plus"></i> Thêm mới';
    document.getElementById('addQd').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function editQd(item) {
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil"></i> Cập nhật quy định';
    document.getElementById('modalForm').action = '/admincp/center/quy-dinh-gv/' + item.id + '/sua';

    const form = document.getElementById('modalForm');
    form.querySelector('[name="tieu_de"]').value = item.tieu_de;
    form.querySelector('[name="loai"]').value = item.loai;
    form.querySelector('[name="noi_dung"]').value = item.noi_dung || '';
    if (qdEditor) qdEditor.setData(item.noi_dung || '');
    form.querySelector('[name="is_active"]').checked = item.is_active == 1;

    if (item.file_path) {
        document.getElementById('currentFileBox').classList.add('is-visible');
        document.getElementById('currentFileLink').href = '{{ asset('') }}' + item.file_path;
        document.getElementById('currentFileLink').textContent = shortenQdFileName(item.file_name);
        document.getElementById('currentFileLink').title = item.file_name || 'Tệp đính kèm';
        resetQdFilePicker(shortenQdFileName(item.file_name));
    } else {
        document.getElementById('currentFileBox').classList.remove('is-visible');
        resetQdFilePicker();
    }

    if (document.getElementById('removeFileCb')) document.getElementById('removeFileCb').checked = false;
    clearQdValidation();

    document.getElementById('modalSubmitBtn').innerHTML = '<i class="fa fa-save"></i> Cập nhật';
    document.getElementById('addQd').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeQdModal() {
    document.getElementById('addQd').classList.remove('active');
    document.body.style.overflow = '';
}

function openDeleteModal(id) {
    document.getElementById('deleteQdForm').action = '/admincp/center/quy-dinh-gv/' + id + '/xoa';
    document.getElementById('deleteQd').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteQd').classList.remove('active');
    document.body.style.overflow = '';
}

function clearQdValidation() {
    document.querySelectorAll('#modalForm .is-invalid').forEach((input) => input.classList.remove('is-invalid'));
}

document.getElementById('modalForm').addEventListener('submit', function (event) {
    if (qdEditor) {
        const editorData = qdEditor.getData();
        document.getElementById('qdContent').value = editorData;
    }

    const requiredInputs = this.querySelectorAll('[required]');
    let isValid = true;

    requiredInputs.forEach((input) => {
        const valid = input.value.trim() !== '';
        input.classList.toggle('is-invalid', !valid);
        isValid = isValid && valid;
    });

    if (!isValid) {
        event.preventDefault();
        this.querySelector('.is-invalid').focus();
    }
});

document.querySelectorAll('#modalForm [required]').forEach((input) => {
    input.addEventListener('input', function () {
        this.classList.toggle('is-invalid', this.value.trim() === '');
    });
    input.addEventListener('change', function () {
        this.classList.toggle('is-invalid', this.value.trim() === '');
    });
});

const qdFilterForm = document.querySelector('.cat-toolbar');
let qdSearchTimeout;

async function loadQdResults(params) {
    const query = new URLSearchParams(params);
    const response = await fetch(qdFilterForm.action + (query.toString() ? '?' + query.toString() : ''), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });

    if (!response.ok) {
        window.location.assign(response.url);
        return;
    }

    const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
    const nextResults = documentResponse.querySelector('#qdResults');

    if (!nextResults) {
        window.location.assign(response.url);
        return;
    }

    document.getElementById('qdResults').innerHTML = nextResults.innerHTML;
    window.history.replaceState({}, '', response.url);
}

qdFilterForm.addEventListener('submit', function (event) {
    event.preventDefault();
    loadQdResults(new FormData(this));
});

qdFilterForm.querySelector('[name="loai"]').addEventListener('change', function () {
    loadQdResults(new FormData(qdFilterForm));
});

qdFilterForm.querySelector('[name="sort"]').addEventListener('change', function () {
    loadQdResults(new FormData(qdFilterForm));
});

qdFilterForm.querySelector('[name="search"]').addEventListener('input', function () {
    clearTimeout(qdSearchTimeout);
    qdSearchTimeout = setTimeout(() => loadQdResults(new FormData(qdFilterForm)), 400);
});

document.addEventListener('click', function (event) {
    const resetLink = event.target.closest('.cat-toolbar-actions a');
    const paginationLink = event.target.closest('#qdResults .center-pagination a');
    const targetLink = resetLink || paginationLink;

    if (!targetLink) {
        return;
    }

    event.preventDefault();

    if (resetLink) {
        qdFilterForm.reset();
        loadQdResults(new FormData(qdFilterForm));
        return;
    }

    loadQdResults(new URL(targetLink.href).searchParams);
});

@if($errors->any())
    document.getElementById('addQd').classList.add('active');
    document.body.style.overflow = 'hidden';
@endif
</script>
@endsection
