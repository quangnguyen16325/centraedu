@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.cert-filter {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #cbd5e1;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}
.cert-filter-form {
    display: flex !important;
    gap: 14px !important;
    align-items: flex-end !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-filter-item {
    flex: 1;
    min-width: 200px;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    height: auto !important;
}
.cert-filter-item label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 6px;
    line-height: normal;
}
.cert-filter-item.search-item {
    flex: 1.5;
    min-width: 240px;
}
.cert-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-form-control {
    width: 100%;
    height: 42px !important;
    line-height: normal !important;
    padding: 0 14px !important;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    color: #1e293b;
    background-color: #f8fafc;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    outline: none;
}
.cert-form-control:focus,
.cfs-button:focus,
.cfs-container.is-open .cfs-button {
    border-color: #94a3b8 !important;
    background-color: #fff !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.18) !important;
    outline: none !important;
}
.cert-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.cert-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.cert-input-group .cert-form-control {
    padding-left: 36px !important;
}
.cert-btn-filter {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff !important;
    border: none !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
}
.cert-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    color: #fff !important;
}
.cert-btn-reset {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 16px !important;
    background: #fff;
    color: var(--primary-color, #1E3A8A) !important;
    border: 1px solid var(--primary-color, #1E3A8A) !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    text-decoration: none !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
}
.cert-btn-reset:hover {
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A) !important;
    border-color: var(--primary-color, #1E3A8A) !important;
}
.cert-panel-card {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 16px;
    padding: 20px 22px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    margin-bottom: 20px;
}
.cert-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 0;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: none !important;
}
.cert-table-scroll {
    display: block;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.cert-table {
    width: 100%;
    min-width: 860px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}
.cert-table th {
    padding: 16px 20px;
    font-size: 11px;
    color: #475569;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: linear-gradient(to right, #f8fafc, #f1f5f9);
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}
.cert-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #cbd5e1;
    color: #1e293b;
    font-weight: 500;
    vertical-align: middle;
}
.cert-table td:first-child,
.cert-table td:nth-child(5),
.cert-table td:last-child {
    white-space: nowrap;
}
.cert-table tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04) !important;
}
.cert-table tr:last-child td {
    border-bottom: none;
}
.cert-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 110px;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    text-align: center;
}
.cert-badge-completion { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.cert-badge-excellence { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.cert-badge-participation { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

.cert-btn-action {
    width: 32px !important;
    height: 32px !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 8px !important;
    cursor: pointer;
    font-size: 13px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease;
    box-sizing: border-box !important;
    outline: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    line-height: normal !important;
    vertical-align: middle !important;
}
.cert-btn-print {
    background: #f1f5f9;
    color: #475569 !important;
    border: 1px solid #cbd5e1;
}
.cert-btn-print:hover {
    background: #e2e8f0;
    color: #1e293b !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.cert-btn-delete {
    background: #fef2f2;
    color: #ef4444 !important;
    border: 1px solid #fecaca;
}
.cert-btn-delete:hover {
    background: #fee2e2;
    color: #b91c1c !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.1);
}

.cert-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
.cert-modal {
    background: #fff;
    border-radius: 20px;
    padding: 30px;
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    border: 1px solid #cbd5e1;
}
.cert-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}
.cert-modal-header h4 {
    margin: 0;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.cert-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #94a3b8;
    transition: color 0.15s ease;
}
.cert-modal-close:hover {
    color: #475569;
}
.cert-modal-form-group {
    margin-bottom: 18px;
}
.cert-modal-form-group label {
    display: block;
    font-weight: 600;
    font-size: 13px;
    color: #334155;
    margin-bottom: 6px;
}
.cert-modal-submit {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
    transition: all 0.2s ease;
    margin-top: 10px;
}
.cert-modal-submit:hover {
    box-shadow: 0 6px 18px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
    transform: translateY(-1px);
}
@media (max-width: 767px) {
    .cert-modal-submit {
        justify-content: center;
        width: 100%;
    }

    .cert-filter {
        padding: 14px;
    }
    .cert-filter-form {
        align-items: stretch !important;
        flex-direction: column;
    }
    .cert-filter-item,
    .cert-filter-item.search-item {
        min-width: 0 !important;
        width: 100%;
    }
    .cert-filter-btn-group {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 8px !important;
        width: 100% !important;
        height: 42px !important;
    }
    .cert-btn-filter,
    .cert-btn-reset {
        flex: 1 !important;
        width: 50% !important;
        justify-content: center !important;
    }
    .cert-table {
        min-width: 860px !important;
        max-width: none !important;
    }
    .cert-modal-overlay {
        align-items: flex-start;
        overflow-y: auto;
        padding: 14px;
    }
    .cert-modal {
        margin: auto 0;
        max-width: 100%;
    }
}
.cert-preview-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 10050;
    align-items: center;
    justify-content: center;
}
.cert-preview-modal {
    background: #fff;
    border-radius: 20px;
    padding: 24px;
    max-width: 900px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid #cbd5e1;
}
.cert-preview-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    border-bottom: 1px solid #cbd5e1;
    padding-bottom: 12px;
}
.cert-preview-modal-header h4 {
    margin: 0;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.cert-preview-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #94a3b8;
    transition: color 0.15s ease;
}
.cert-preview-modal-close:hover {
    color: #475569;
}
.cert-preview-iframe-container {
    width: 100%;
    aspect-ratio: 1.414;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
    position: relative;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);
}
.invalid-feedback {
    color: #ef4444;
    font-size: 11px;
    margin-top: 4px;
    font-weight: 500;
    display: none;
    align-items: center;
    gap: 4px;
}
.is-invalid + .invalid-feedback {
    display: flex;
}
.cert-form-control.is-invalid {
    border-color: #ef4444 !important;
    background-color: #fff8f8 !important;
}

.cert-delete-modal {
    position: fixed;
    z-index: 1080;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, .5);
}
.cert-delete-modal.is-visible {
    display: flex;
}
.cert-delete-dialog {
    width: min(100%, 420px);
    overflow: hidden;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 24px 48px rgba(15, 23, 42, .22);
}
.cert-delete-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 20px 12px;
    color: #172033;
    font-size: 16px;
    font-weight: 700;
}
.cert-delete-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #fff1f2;
    color: #be123c;
    flex-shrink: 0;
}
.cert-delete-content {
    padding: 0 20px 18px;
    color: #64748b;
    font-size: 13.5px;
    line-height: 1.55;
}
.cert-delete-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 12px 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}
.cert-delete-button {
    height: 36px;
    padding: 0 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.cert-delete-button:hover {
    background: #f1f5f9;
}
.cert-delete-button-danger {
    border-color: var(--primary-color, #1E3A8A);
    background: var(--primary-color, #1E3A8A);
    color: #fff;
}
.cert-delete-button-danger:hover {
    background: var(--primary-dark, #172554);
    border-color: var(--primary-dark, #172554);
}
.cert-success-modal {
    position: fixed;
    z-index: 1090;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, .5);
}
.cert-success-modal.is-visible {
    display: flex;
}
.cert-success-dialog {
    width: min(100%, 420px);
    overflow: hidden;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 24px 48px rgba(15, 23, 42, .22);
}
.cert-success-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 20px 12px;
    color: #172033;
    font-size: 16px;
    font-weight: 700;
}
.cert-success-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #ecfdf5;
    color: #059669;
    flex-shrink: 0;
}
.cert-success-content {
    padding: 0 20px 18px;
    color: #64748b;
    font-size: 13.5px;
    line-height: 1.55;
}
.cert-success-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 12px 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}
.cert-success-button {
    height: 36px;
    padding: 0 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}
.cert-success-button-confirm {
    border-color: var(--primary-color, #1E3A8A);
    background: var(--primary-color, #1E3A8A);
    color: #fff;
}
.cert-success-button-confirm:hover {
    background: var(--primary-dark, #172554);
    border-color: var(--primary-dark, #172554);
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Quản lý chứng chỉ"
        description="Trung tâm đào tạo · Cấp và quản lý chứng chỉ"
        icon="fa-certificate"
        actionLabel="Cấp chứng chỉ"
        actionIcon="fa-plus"
        actionOnClick="document.getElementById('issueModal').style.display='flex'"
    />

    <x-center.stat-cards :items="[
        ['count' => $stats['total'] ?? 0, 'label' => 'Tổng chứng chỉ', 'icon' => 'fa-certificate', 'type' => 'primary'],
        ['count' => $stats['completion'] ?? 0, 'label' => 'Hoàn thành', 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['count' => $stats['excellence'] ?? 0, 'label' => 'Xuất sắc', 'icon' => 'fa-trophy', 'type' => 'warning'],
        ['count' => $stats['participation'] ?? 0, 'label' => 'Tham gia', 'icon' => 'fa-graduation-cap', 'type' => 'info'],
    ]" />

    @php
        $programFilterOptions = [];
        foreach ($programs as $p) {
            $programFilterOptions[] = [
                'value' => (string) $p->id,
                'label' => $p->ten,
                'title' => $p->ten,
                'keywords' => $p->ten . ' ' . ($p->ma ?? ''),
                'attributes' => [],
            ];
        }

        $certTemplateOptions = [];
        foreach ($certTemplates as $t) {
            $certTemplateOptions[] = [
                'value' => (string) $t->id,
                'label' => $t->ten,
                'title' => $t->ten,
                'attributes' => [],
            ];
        }

        $loaiFilterOptions = [
            ['value' => 'completion', 'label' => 'Hoàn thành', 'title' => 'Hoàn thành', 'attributes' => []],
            ['value' => 'excellence', 'label' => 'Xuất sắc', 'title' => 'Xuất sắc', 'attributes' => []],
            ['value' => 'participation', 'label' => 'Tham gia', 'title' => 'Tham gia', 'attributes' => []],
        ];
    @endphp

    <x-center.filter-bar
        action="/admincp/center/chung-chi"
        id="cert-filter-form"
        title="Bộ lọc chứng chỉ"
        :collapsible="true"
        :defaultCollapsed="false"
        searchName="q"
        searchLabel="Từ khóa tìm kiếm"
        searchValue="{{ request('q') }}"
        searchPlaceholder="Tìm theo MSSV, Họ tên hoặc Số CC..."
        resetUrl="/admincp/center/chung-chi"
    >
        <x-slot name="fields">
            <div class="ch-filter-field" style="min-width:240px;flex:1">
                <x-center.searchable-select
                    id="certFilterProgram"
                    name="program_id"
                    :options="$programFilterOptions"
                    :selected="(string)request('program_id')"
                    placeholder="Tất cả chương trình"
                    label="Chương trình đào tạo"
                    searchPlaceholder="Tìm chương trình..."
                />
            </div>
            <div class="ch-filter-field" style="min-width:200px;flex:0.8">
                <x-center.form-select
                    id="certFilterLoai"
                    name="loai"
                    :options="$loaiFilterOptions"
                    :selected="(string)request('loai')"
                    placeholder="Tất cả loại chứng chỉ"
                    label="Loại chứng chỉ"
                />
            </div>
        </x-slot>
    </x-center.filter-bar>

    <div id="cert-table-container">
        <div class="cert-panel-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px">
            <div>
                <div style="font-size:16px; font-weight:800; color:#0f172a">Danh sách chứng chỉ</div>
                <div style="font-size:12px; color:#64748b; margin-top:2px">
                    Hiển thị {{ number_format($certificates->total()) }} kết quả tìm kiếm theo bộ lọc
                </div>
            </div>
        </div>

        <div class="cert-card cert-table-scroll">
            @if($certificates->isEmpty())
            <div style="text-align:center;padding:80px 0;color:#94a3b8">
                <i class="fa fa-certificate" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
                Chưa có chứng chỉ nào phù hợp
            </div>
            @else
            <table class="cert-table">
                <thead>
                    <tr>
                        <th style="min-width:140px; width:15%">Mã CC</th>
                        <th style="min-width:160px; width:22%">Học viên</th>
                        <th style="min-width:250px; width:34%">Tiêu đề</th>
                        <th style="min-width:110px; width:12%; text-align:center">Loại</th>
                        <th style="min-width:100px; width:10%; text-align:center">Ngày cấp</th>
                        <th style="min-width:90px; width:7%; text-align:center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($certificates as $c)
                <tr>
                    <td><code style="background:#f1f5f9;color:#334155;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:700">{{ $c->certificate_no }}</code></td>
                    <td><strong>{{ $c->hoten }}</strong><br><span style="font-size:11px;color:#64748b">{{ $c->masv }}</span></td>
                    <td><strong>{{ $c->title }}</strong><br><span style="font-size:11px;color:#64748b"><i class="fa fa-graduation-cap"></i> {{ $c->ten_chuong_trinh ?? 'Chưa phân chương trình' }}</span></td>
                    <td style="text-align:center">
                        <span class="cert-badge cert-badge-{{ $c->loai }}">
                            @if($c->loai=='completion') Hoàn thành
                            @elseif($c->loai=='excellence') Xuất sắc
                            @else Tham gia @endif
                        </span>
                    </td>
                    <td style="text-align:center;font-size:12px;color:#475569">{{ \Carbon\Carbon::parse($c->issue_date)->format('d/m/Y') }}</td>
                    <td style="text-align:center">
                        <div style="display:inline-flex;gap:6px;justify-content:center;align-items:center;vertical-align:middle">
                            <a href="/admincp/center/chung-chi/{{ $c->id }}/in" target="_blank" class="cert-btn-action cert-btn-print" title="In chứng chỉ">
                                <i class="fa fa-print"></i>
                            </a>
                            <form action="/admincp/center/chung-chi/{{ $c->id }}/xoa" method="POST" style="margin:0;display:inline-flex" class="cert-delete-form">
                                @csrf
                                <button type="button" class="cert-btn-action cert-btn-delete" title="Xóa chứng chỉ">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
            </div>
        </div>

        @if(!$certificates->isEmpty())
            <x-center.pagination :paginator="$certificates" item-label="chứng chỉ" />
        @endif
    </div>
</div>

<div id="issueModal" class="cert-modal-overlay" onclick="if(event.target===this)this.style.display='none'">
    <div class="cert-modal">
        <div class="cert-modal-header">
            <h4><i class="fa fa-certificate" style="color:var(--primary-color,#1E3A8A)"></i> Cấp chứng chỉ mới</h4>
            <button onclick="document.getElementById('issueModal').style.display='none'" class="cert-modal-close">&times;</button>
        </div>
        <form action="/admincp/center/chung-chi/cap" method="POST" novalidate>
            @csrf
            <div class="cert-modal-form-group">
                <x-center.searchable-select
                    id="cert_masv"
                    name="masv"
                    :options="$studentOptions"
                    placeholder="-- Chọn học viên --"
                    label="Họ tên hoặc Mã sinh viên *"
                    searchPlaceholder="Nhập tên hoặc mã SV..."
                    required
                />
                <div class="invalid-feedback" id="certMasvFeedback"><i class="fa fa-info-circle"></i> Vui lòng chọn học viên.</div>
            </div>
            <div class="cert-modal-form-group">
                <x-center.searchable-select
                    id="certModalProgram"
                    name="program_id"
                    :options="$programFilterOptions"
                    placeholder="-- Chọn chương trình --"
                    label="Chương trình *"
                    searchPlaceholder="Tìm chương trình..."
                />
                <div class="invalid-feedback" id="certProgramFeedback"><i class="fa fa-info-circle"></i> Vui lòng chọn chương trình.</div>
            </div>
            <div class="cert-modal-form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="font-weight: 600; font-size: 13px; color: #334155;">Phôi chứng chỉ <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></span>
                    <button type="button" id="btnPreviewCert" style="background: none; border: none; color: var(--primary-color, #1E3A8A); font-weight: 600; font-size: 12px; cursor: pointer; display: none; padding: 0;" onclick="openCertPreviewModal()"><i class="fa fa-eye"></i> Xem thử</button>
                </div>
                <x-center.form-select
                    id="cert_template_id"
                    name="cert_template_id"
                    :options="$certTemplateOptions"
                    placeholder="-- Chọn phôi chứng chỉ --"
                />
                <div class="invalid-feedback" id="certTemplateFeedback"><i class="fa fa-info-circle"></i> Vui lòng chọn phôi chứng chỉ.</div>
            </div>
            <div class="cert-modal-form-group">
                <label>Tiêu đề chứng chỉ <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>
                <input type="text" name="title" class="cert-form-control" placeholder="VD: Chứng chỉ hoàn thành khóa Lập trình Web" required>
                <div class="invalid-feedback" id="certTitleFeedback"><i class="fa fa-info-circle"></i> Vui lòng nhập tiêu đề chứng chỉ.</div>
            </div>
            <div class="cert-modal-form-group">
                <x-center.form-select
                    id="certModalLoai"
                    name="loai"
                    :options="$loaiFilterOptions"
                    selected="completion"
                    placeholder="-- Chọn loại chứng chỉ --"
                    label="Loại chứng chỉ *"
                />
            </div>
            <div class="cert-modal-form-group">
                <label>Ghi chú</label>
                <input type="text" name="ghi_chu" class="cert-form-control" placeholder="Nhập ghi chú tùy chọn...">
            </div>
            <button type="submit" class="cert-modal-submit">
                Cấp chứng chỉ
            </button>
        </form>
    </div>
</div>

<div id="previewCertModal" class="cert-preview-modal-overlay" onclick="if(event.target===this)closeCertPreviewModal()">
    <div class="cert-preview-modal">
        <div class="cert-preview-modal-header">
            <h4><i class="fa fa-eye" style="color:var(--primary-color,#1E3A8A)"></i> Xem thử chứng chỉ</h4>
            <button onclick="closeCertPreviewModal()" class="cert-preview-modal-close">&times;</button>
        </div>
        <div class="cert-preview-iframe-container" id="certPreviewContent">
        </div>
    </div>
</div>

@if(session('certificate_success_message'))
    <div class="cert-success-modal is-visible" id="certSuccessModal">
        <div class="cert-success-dialog">
            <div class="cert-success-header">
                <span class="cert-success-icon"><i class="fa fa-check" aria-hidden="true"></i></span>
                Cấp chứng chỉ thành công
            </div>
            <div class="cert-success-content">
                {{ session('certificate_success_message') }} Hợp đồng và thông tin đã được lưu vào hệ thống. Học viên có thể xem trực tiếp chứng chỉ trên Dashboard của họ.
            </div>
            <div class="cert-success-actions">
                <button type="button" class="cert-success-button cert-success-button-confirm" onclick="document.getElementById('certSuccessModal').classList.remove('is-visible')">Đã hiểu</button>
            </div>
        </div>
    </div>
@endif

<div class="cert-delete-modal" id="certDeleteModal" aria-hidden="true">
    <div class="cert-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="certDeleteModalTitle">
        <div class="cert-delete-header" id="certDeleteModalTitle">
            <span class="cert-delete-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
            Xác nhận xóa chứng chỉ
        </div>
        <div class="cert-delete-content">Bạn chắc chắn muốn xóa chứng chỉ này chứ? Hành động này không thể hoàn tác.</div>
        <div class="cert-delete-actions">
            <button type="button" class="cert-delete-button" data-cert-delete-modal-action="cancel">Hủy</button>
            <button type="button" class="cert-delete-button cert-delete-button-danger" data-cert-delete-modal-action="confirm">Xóa chứng chỉ</button>
        </div>
    </div>
</div>


<script>
    const certTemplates = @json($certTemplates);

    $(document).ready(function() {
        $('#cert_template_id').on('change', function() {
            if ($(this).val()) {
                $('#btnPreviewCert').show();
            } else {
                $('#btnPreviewCert').hide();
            }
        });

        window.openCertPreviewModal = function() {
            const templateId = $('#cert_template_id').val();
            if (!templateId) return;

            const template = certTemplates.find(t => t.id == templateId);
            if (!template) return;

            $('#previewCertModal').css('display', 'flex');
            $('#certPreviewContent').html('<div style="display:flex; justify-content:center; align-items:center; height:100%; color:#94a3b8;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');

            const masvVal = $('#cert_masv').val();
            const selectedStudentText = $('#cert_masv option:selected').text();
            let hoten = 'NGUYỄN VĂN A';
            let masv = masvVal || 'SV000001';
            if (selectedStudentText && selectedStudentText.includes(' - ')) {
                const parts = selectedStudentText.split(' - ');
                masv = parts[0].trim();
                hoten = parts.slice(1).join(' - ').replace(/\[.*?\]/g, '').trim();
            }
            
            const selectedProgramText = $('#issueModal select[name="program_id"] option:selected').text();
            let programName = (selectedProgramText && !selectedProgramText.includes('--')) ? selectedProgramText.trim() : 'N3';
            
            const title = $('#issueModal input[name="title"]').val() || 'Chứng chỉ hoàn thành';
            const selectedLoaiText = $('#issueModal select[name="loai"] option:selected').text().replace(/[\uE000-\uF8FF]|\uD83C[\uDC00-\uDFFF]|\uD83D[\uDC00-\uDFFF]|[\u2011-\u26FF]|\uD83E[\uDD10-\uDDFF]/g, '').trim();
            
            const note = $('#issueModal textarea[name="ghi_chu"]').val() || '';

            const today = new Date();
            const dateStr = today.getDate().toString().padStart(2, '0') + '/' + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + '/' + 
                            today.getFullYear();

            const certNo = 'CC-' + today.getFullYear() + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + 
                            today.getDate().toString().padStart(2, '0') + '-0001';

            const dictionary = {
                'student_name': hoten,
                'hoten': hoten,
                'student_code': masv,
                'masv': masv,
                'program_name': programName,
                'ten_chuong_trinh': programName,
                'chuong_trinh': programName,
                'certificate_title': title,
                'tieude': title,
                'classification': selectedLoaiText,
                'xeploai': selectedLoaiText,
                'issue_date': dateStr,
                'ngaycap': dateStr,
                'ngay_cap': dateStr,
                'certificate_code': certNo,
                'so_chung_chi': certNo,
                'ma_chung_chi': certNo,
                'note': note,
                'ghichu': note
            };

            function formatCertFileUrl(path) {
                if (!path) return '';
                if (path.startsWith('data:') || path.startsWith('blob:') || path.startsWith('http://') || path.startsWith('https://')) {
                    return path;
                }
                let clean = path.replace(/^\/+/, '');
                if (clean.startsWith('storage/')) {
                    return '/' + clean;
                }
                return '/storage/' + clean;
            }

            if (template.template_file_path) {
                const formattedFilePath = formatCertFileUrl(template.template_file_path);
                const isPdf = template.template_file_path.toLowerCase().endsWith('.pdf');
                if (isPdf) {
                    $('#certPreviewContent').html(`<iframe src="${formattedFilePath}" style="width:100%; height:100%; border:none;"></iframe>`);
                } else {
                    let layers = [];
                    try {
                        layers = typeof template.coordinates_json === 'string' ? JSON.parse(template.coordinates_json) : (template.coordinates_json || []);
                    } catch(e) {
                        layers = [];
                    }

                    if (!layers || layers.length === 0) {
                        layers = [
                            { id: 'layer-name', type: 'text', text: '%u%', x: 240, y: 220, fontSize: 26, color: '#1e3a8a', fontWeight: 'bold', align: 'center', width: 320 },
                            { id: 'layer-program', type: 'text', text: '%p%', x: 365, y: 268, fontSize: 16, color: '#1e3a8a', fontWeight: 'bold', align: 'center', width: 100 },
                            { id: 'layer-cert-no', type: 'text', text: 'Số hiệu: %c%', x: 60, y: 490, fontSize: 13, color: '#64748b', fontWeight: 'normal', align: 'left', width: 240 },
                            { id: 'layer-date', type: 'text', text: 'Ngày cấp: %d%', x: 520, y: 490, fontSize: 13, color: '#64748b', fontWeight: 'normal', align: 'right', width: 220 }
                        ];
                    }

                    function escapeCertHtml(str) {
                        if (!str) return '';
                        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                    }

                    let layersHtml = '';
                    layers.forEach(function(layer) {
                        const lType = layer.type || 'text';
                        const lX = layer.x || 0;
                        const lY = layer.y || 0;
                        const lWidth = layer.width ? `width:${layer.width}px; min-width:${layer.width}px;` : '';
                        const lAlign = layer.align || 'left';

                        if (lType === 'image') {
                            const imgWidth = layer.width || 80;
                            const imgSrc = formatCertFileUrl(layer.src || '');
                            layersHtml += `<div style="position:absolute; left:${lX}px; top:${lY}px; width:${imgWidth}px;">`
                                + `<img src="${imgSrc}" style="width:${imgWidth}px; height:auto; display:block; border-radius:4px;"></div>`;
                        } else {
                            let txt = layer.text || layer.code || 'Văn bản';
                            txt = txt.replace(/%u%/g, hoten)
                                     .replace(/%p%/g, programName)
                                     .replace(/%c%/g, certNo)
                                     .replace(/%d%/g, dateStr);

                            for (const [key, value] of Object.entries(dictionary)) {
                                const openTag = '\\{' + '{1,2}';
                                const closeTag = '\\}' + '{1,2}';
                                const regex = new RegExp(openTag + '\\s*' + key + '\\s*' + closeTag, 'gi');
                                txt = txt.replace(regex, value);
                            }

                            const fSize = layer.fontSize || 14;
                            const fWeight = layer.fontWeight || 'normal';
                            const fColor = layer.color || '#1e293b';

                            layersHtml += `<div style="position:absolute; left:${lX}px; top:${lY}px; ${lWidth} text-align:${lAlign}; white-space:nowrap;">`
                                + `<span style="font-size:${fSize}px; font-weight:${fWeight}; color:${fColor}; font-family:'Times New Roman', 'Inter', serif; display:inline-block; width:100%;">${escapeCertHtml(txt)}</span></div>`;
                        }
                    });

                    const isPortrait = template.orientation === 'portrait';
                    const canvasW = isPortrait ? 565 : 800;
                    const canvasH = isPortrait ? 800 : 565;

                    const wrapper = $(`
                        <div style="width:100%; height:100%; display:flex; justify-content:center; align-items:center; background:#f8fafc; overflow:hidden; position:relative;">
                            <div id="certPreviewCanvasInner" style="width:${canvasW}px; height:${canvasH}px; min-width:${canvasW}px; min-height:${canvasH}px; position:relative; background-color:#ffffff; background-image:url('${formattedFilePath}'); background-size:cover; background-position:center; background-repeat:no-repeat; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.12); transform-origin:center center;">
                                ${layersHtml}
                            </div>
                        </div>
                    `);

                    $('#certPreviewContent').html(wrapper);

                    function resizeCanvasPreview() {
                        const containerW = $('#certPreviewContent').width();
                        const containerH = $('#certPreviewContent').height();
                        if (containerW && containerH) {
                            const scale = Math.min(containerW / canvasW, containerH / canvasH);
                            $('#certPreviewCanvasInner').css('transform', `scale(${scale})`);
                        }
                    }

                    setTimeout(resizeCanvasPreview, 40);
                    $(window).off('resize.certPreview').on('resize.certPreview', resizeCanvasPreview);
                }
            } else if (template.html_content) {
                let html = template.html_content;

                for (const [key, value] of Object.entries(dictionary)) {
                    const openTag = '\\{' + '{1,2}';
                    const closeTag = '\\}' + '{1,2}';
                    const regex = new RegExp(openTag + '\\s*' + key + '\\s*' + closeTag, 'gi');
                    html = html.replace(regex, value);
                }

                setTimeout(() => {
                    const iframe = document.createElement('iframe');
                    iframe.style.width = '100%';
                    iframe.style.height = '100%';
                    iframe.style.border = 'none';
                    $('#certPreviewContent').html(iframe);

                    iframe.onload = function() {
                        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                        const containerWidth = $('#certPreviewContent').width();
                        
                        let targetWidth = 1122;
                        const certEl = iframeDoc.querySelector('.cert-card') || 
                                       iframeDoc.querySelector('.cert') || 
                                       iframeDoc.querySelector('.cert-container') || 
                                       (iframeDoc.body ? iframeDoc.body.firstElementChild : null);
                        
                        if (certEl) {
                            const computedWidth = parseFloat(window.getComputedStyle(certEl).width);
                            if (computedWidth > 100) {
                                targetWidth = computedWidth;
                            }
                        }
                        
                        const zoomFactor = containerWidth / targetWidth;
                        if (zoomFactor < 0.98) {
                            const style = iframeDoc.createElement('style');
                            style.textContent = `
                                html, body {
                                    zoom: ${zoomFactor} !important;
                                    -moz-transform: scale(${zoomFactor}) !important;
                                    -moz-transform-origin: 0 0 !important;
                                    overflow: hidden !important;
                                }
                            `;
                            iframeDoc.head.appendChild(style);
                        }
                    };

                    const doc = iframe.contentDocument || iframe.contentWindow.document;
                    doc.open();
                    doc.write(html);
                    doc.close();
                }, 300);
            } else {
                $('#certPreviewContent').html('<div style="display:flex; justify-content:center; align-items:center; height:100%; color:#94a3b8;">Không có nội dung để xem thử.</div>');
            }
        };

        window.closeCertPreviewModal = function() {
            $('#previewCertModal').hide();
        };

        $('#issueModal form').on('submit', function(e) {
            let isValid = true;
            
            const masvVal = $('#cert_masv').val();
            if (!masvVal) {
                $('#cert_masv').addClass('is-invalid');
                isValid = false;
            } else {
                $('#cert_masv').removeClass('is-invalid');
            }
            
            const programSelect = $('#issueModal select[name="program_id"]');
            if (!programSelect.val()) {
                programSelect.addClass('is-invalid');
                isValid = false;
            } else {
                programSelect.removeClass('is-invalid');
            }
            
            const templateVal = $('#cert_template_id').val();
            if (!templateVal) {
                $('#cert_template_id').addClass('is-invalid');
                isValid = false;
            } else {
                $('#cert_template_id').removeClass('is-invalid');
            }
            
            const titleInput = $('#issueModal input[name="title"]');
            const titleVal = titleInput.val().trim();
            const titleFeedback = $('#certTitleFeedback');
            if (!titleVal) {
                titleFeedback.html('<i class="fa fa-info-circle"></i> Vui lòng nhập tiêu đề chứng chỉ.');
                titleInput.addClass('is-invalid');
                isValid = false;
            } else if (titleVal.length > 100) {
                titleFeedback.html('<i class="fa fa-info-circle"></i> Tiêu đề chứng chỉ không được vượt quá 100 ký tự.');
                titleInput.addClass('is-invalid');
                isValid = false;
            } else {
                titleInput.removeClass('is-invalid');
            }
            
            if (!isValid) {
                e.preventDefault();
                const firstInvalid = $('#issueModal .is-invalid').first();
                if (firstInvalid.length) {
                    firstInvalid.focus();
                }
            }
        });
        
        $('#cert_masv').on('change', function() {
            if ($(this).val()) {
                $(this).removeClass('is-invalid');
            }
        });
        
        $('#issueModal select[name="program_id"]').on('change', function() {
            if ($(this).val()) {
                $(this).removeClass('is-invalid');
            }
        });
        
        $('#cert_template_id').on('change', function() {
            if ($(this).val()) {
                $(this).removeClass('is-invalid');
            }
        });
        
        let pendingDeleteForm = null;

        $(document).on('click', '.cert-btn-delete', function(e) {
            e.preventDefault();
            pendingDeleteForm = $(this).closest('form');
            $('#certDeleteModal').addClass('is-visible');
        });

        $(document).on('click', '[data-cert-delete-modal-action="cancel"]', function() {
            pendingDeleteForm = null;
            $('#certDeleteModal').removeClass('is-visible');
        });

        $(document).on('click', '[data-cert-delete-modal-action="confirm"]', function() {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
            $('#certDeleteModal').removeClass('is-visible');
        });

        $('#certDeleteModal').on('click', function(e) {
            if (e.target === this) {
                pendingDeleteForm = null;
                $(this).removeClass('is-visible');
            }
        });
        
        $('#issueModal input[name="title"]').on('input', function() {
            const val = $(this).val().trim();
            if (val && val.length <= 100) {
                $(this).removeClass('is-invalid');
            } else if (val.length > 100) {
                $('#certTitleFeedback').html('<i class="fa fa-info-circle"></i> Tiêu đề chứng chỉ không được vượt quá 100 ký tự.');
                $(this).addClass('is-invalid');
            }
        });

        let searchDebounceTimer;
        let activeRequest = null;
        let requestSequence = 0;
        
        function reloadCertTable(url) {
            const formData = $('#cert-filter-form').serialize();
            const container = $('#cert-table-container');
            
            container.css('opacity', '0.5');
            
            const ajaxUrl = url || (window.location.pathname + '?' + formData);
            const requestId = ++requestSequence;
            
            if (activeRequest) {
                activeRequest.abort();
            }
            
            activeRequest = $.get(ajaxUrl, function(html) {
                if (requestId !== requestSequence) {
                    return;
                }
                
                const page = $('<div>').append($.parseHTML(html));
                container.html(page.find('#cert-table-container').html());
                container.css('opacity', '1');
                
                window.history.replaceState({}, '', ajaxUrl);
            }).fail(function() {
                container.css('opacity', '1');
            });
        }
        
        $('#cert-filter-form').on('submit', function(e) {
            e.preventDefault();
            reloadCertTable();
        });
        
        $('#cert-filter-form select').on('change', function() {
            reloadCertTable();
        });
        
        $('#cert-filter-form input[name="q"]').on('input', function() {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function() {
                reloadCertTable();
            }, 300);
        });
        
        $(document).on('click', '#cert-table-container .pagination a, #cert-table-container .center-pagination-wrapper a, #cert-table-container .center-pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            if (url && url !== '#') {
                reloadCertTable(url);
            }
        });
        
        $('.cert-btn-reset').on('click', function(e) {
            e.preventDefault();
            $('#cert-filter-form select').val('');
            $('#cert-filter-form input[name="q"]').val('');
            $('#cert-filter-form select').trigger('change');
            reloadCertTable('/admincp/center/chung-chi');
        });
    });
</script>
@endsection
