@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Quản lý Cấu hình Quy định Báo nghỉ & Dạy bù')

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    :root {
        --primary-color: #1E3A8A;
        --primary-dark: #172554;
        --primary-light: #3B82F6;
    }

    .cfg-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding-bottom: 40px;
    }

    .order-hero {
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 4px;
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .order-hero-content h2 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 6px 0;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .order-hero-content p {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.85);
        margin: 0;
    }
    .order-hero-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .order-btn-primary {
        background: #ffffff;
        color: var(--primary-color, #1E3A8A);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .order-btn-primary:hover {
        background: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .cfg-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .cfg-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .cfg-card-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cfg-table-container {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .cfg-table {
        width: 100%;
        min-width: 1250px;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .cfg-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-align: left;
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .cfg-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        vertical-align: middle;
    }
    .cfg-table tbody tr:hover {
        background: #f8fafc;
    }

    .nowrap-cell {
        white-space: nowrap !important;
    }

    .cfg-badge-public {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    .cfg-badge-draft {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    .cfg-badge-archived, .cfg-badge-private {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }
    .cfg-badge-scope {
        background: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 140px;
        box-sizing: border-box;
        white-space: nowrap !important;
        text-align: center;
    }

    .cfg-btn-action {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cfg-btn-action:hover {
        background: #f8fafc;
        color: var(--primary-color, #1E3A8A);
        border-color: #fca5a5;
    }

    .cfg-modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .cfg-modal-content {
        background: #ffffff;
        border-radius: 20px;
        max-width: 920px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        display: flex;
        flex-direction: column;
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }
    .cfg-modal-content::-webkit-scrollbar {
        width: 0 !important;
        height: 0 !important;
        display: none !important;
    }
    .cfg-input.is-invalid, .cfg-select.is-invalid {
        border-color: #ef4444 !important;
        background-color: #fff5f5 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }
    .cfg-error-text {
        color: #ef4444;
        font-size: 12px;
        font-weight: 600;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .cfg-modal-header {
        padding: 20px 28px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }

    .cfg-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 16px 28px;
        border-top: 1px solid #e2e8f0;
        background: #fafafa;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }
    .cfg-btn-cancel {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #475569 !important;
        padding: 0 20px !important;
        height: 40px !important;
        border-radius: 10px !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
    }
    .cfg-btn-cancel:hover {
        background: #f8fafc !important;
        color: #1e293b !important;
        border-color: #94a3b8 !important;
    }
    .cfg-btn-submit {
        background: var(--primary-color, #1E3A8A) !important;
        color: #ffffff !important;
        border: none !important;
        padding: 0 24px !important;
        height: 40px !important;
        border-radius: 10px !important;
        font-size: 13.5px !important;
        font-weight: 800 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25) !important;
    }
    .cfg-btn-submit:hover {
        background: var(--primary-dark, #172554) !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 16px rgba(30, 58, 138, 0.35) !important;
    }

    .cfg-tabs-wrap {
        background: #ffffff;
        border-radius: 12px;
        padding: 6px;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 16px;
    }
    .cfg-tab-btn {
        flex: 1 1 180px;
        padding: 10px 14px;
        border-radius: 8px;
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .cfg-tab-btn.active {
        background: #fef2f2;
        color: var(--primary-color, #1E3A8A);
        font-weight: 700;
        border: 1px solid #fecaca;
    }

    .cfg-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .cfg-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    @media (max-width: 768px) { .cfg-grid-2, .cfg-grid-3 { grid-template-columns: 1fr; } }

    .cfg-form-group { display: flex; flex-direction: column; gap: 6px; transition: opacity 0.2s ease; }
    .cfg-form-label { font-size: 13px; font-weight: 600; color: #334155; display: flex; align-items: center; gap: 8px; }
    .cfg-form-desc { font-size: 12px; color: #64748b; margin-top: 2px; }
    .cfg-input, .cfg-select {
        height: 42px; border-radius: 10px; border: 1px solid #cbd5e1; padding: 0 14px; font-size: 13.5px; color: #0f172a; width: 100%; box-sizing: border-box; transition: all 0.2s ease;
    }
    .cfg-input:disabled {
        background-color: #f1f5f9 !important; color: #94a3b8 !important; border-color: #e2e8f0 !important; cursor: not-allowed;
    }

    .cfg-switch-row {
        display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;
    }
    .cfg-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
    .cfg-switch input { opacity: 0; width: 0; height: 0; }
    .cfg-slider {
        position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .3s; border-radius: 34px;
    }
    .cfg-slider:before {
        position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%;
    }
    input:checked + .cfg-slider { background-color: var(--primary-color, #1E3A8A); }
    input:checked + .cfg-slider:before { transform: translateX(20px); }

    .cfg-quota-box {
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 14px;
    }

    .cfg-conflict-card {
        padding: 14px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 14px; border: 1px solid #e2e8f0;
    }
    .cfg-conflict-card.strict { background: #fef2f2; border-color: #fecaca; }
    .cfg-conflict-card.warning { background: #fffbebf5; border-color: #fde68a; }
    .cfg-badge-strict { background: #ef4444; color: #fff; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }
    .cfg-badge-warning { background: #f59e0b; color: #fff; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }
    .cfg-badge-default-lock { background: #e2e8f0; color: #475569; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }

    .custom-rule-row {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .custom-rule-row > input {
        flex: 1 1 auto !important;
        min-width: 200px !important;
    }
    .custom-rule-row > select,
    .custom-rule-row > [data-center-form-select] {
        width: 240px !important;
        flex: 0 0 240px !important;
    }

    .target-select-box {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 16px;
        margin-top: 12px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .target-select-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .target-list-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 10px;
        max-height: 200px;
        overflow-y: auto;
        padding: 4px;
    }
    .target-item-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }
    .target-item-card:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }
    .target-item-card input:checked + span {
        font-weight: 700;
        color: var(--primary-color, #1E3A8A);
    }
</style>

<div class="cfg-page">

    <x-center.page-header
        title="Quản lý Cấu hình Quy định Báo nghỉ & Dạy bù"
        description="Tạo và quản lý danh sách các bộ cấu hình quy định báo nghỉ dành cho Học viên, Giảng viên và Dạy bù"
        icon="fa-sliders"
        action-label="Tạo cấu hình mới"
        action-icon="fa-plus"
        actionOnClick="openConfigModal('add')"
    />

    @php
        $scopeOptions = [
            ['value' => 'center', 'label' => 'Trung tâm hiện tại', 'title' => 'Trung tâm hiện tại', 'attributes' => []],
            ['value' => 'global', 'label' => 'Toàn hệ thống', 'title' => 'Toàn hệ thống', 'attributes' => []],
            ['value' => 'class', 'label' => 'Lớp học phần cụ thể', 'title' => 'Lớp học phần cụ thể', 'attributes' => []],
        ];
        $statusOptions = [
            ['value' => 'public', 'label' => 'Công khai', 'title' => 'Công khai', 'attributes' => []],
            ['value' => 'draft', 'label' => 'Bản nháp', 'title' => 'Bản nháp', 'attributes' => []],
            ['value' => 'private', 'label' => 'Đã lưu trữ', 'title' => 'Đã lưu trữ', 'attributes' => []],
        ];
    @endphp

    <x-center.filter-bar
        id="configFilterForm"
        :action="route('ad.center.cauhinh_baonghi')"
        title="Bộ lọc"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$search ?? ''"
        search-placeholder="Nhập tên bộ cấu hình cần tìm..."
        :reset-url="route('ad.center.cauhinh_baonghi')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="scope"
                name="scope"
                label="Phạm vi"
                :options="$scopeOptions"
                :selected="$scope ?? ''"
                selected-label="-- Tất cả phạm vi --"
                placeholder="-- Tất cả phạm vi --"
            />
            <x-center.form-select
                id="status"
                name="status"
                label="Trạng thái"
                :options="$statusOptions"
                :selected="$status ?? ''"
                selected-label="-- Tất cả trạng thái --"
                placeholder="-- Tất cả trạng thái --"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="cfg-card">
        <div class="cfg-card-header">
            <h3 class="cfg-card-title">
                <i class="fa fa-list-alt" style="color:var(--primary-color, #1E3A8A)"></i>
                Danh sách cấu hình ({{ method_exists($configs, 'total') ? $configs->total() : count($configs ?? []) }})
            </h3>
        </div>

        <div class="cfg-table-container">
            <table class="cfg-table">
                <thead>
                    <tr>
                        <th class="nowrap-cell" style="width:50px;text-align:center">#</th>
                        <th style="min-width:320px">Tên bộ Cấu hình</th>
                        <th class="nowrap-cell">Phạm vi áp dụng</th>
                        <th class="nowrap-cell" style="text-align:center">Số lớp áp dụng</th>
                        <th class="nowrap-cell">Báo nghỉ Học viên</th>
                        <th class="nowrap-cell">Bảo lưu</th>
                        <th class="nowrap-cell">Báo nghỉ Giảng viên</th>
                        <th>Lịch Dạy bù</th>
                        <th class="nowrap-cell">Trạng thái</th>
                        <th class="nowrap-cell" style="width:100px;text-align:center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($configs ?? [] as $index => $cfg)
                    <tr>
                        <td class="nowrap-cell" style="text-align:center;font-weight:700">{{ $index + 1 }}</td>
                        <td style="min-width:300px">
                            <strong style="font-size:14.5px;color:#0f172a">{{ $cfg->ten_cau_hinh }}</strong>
                            <div style="font-size:12.5px;color:#64748b;margin-top:2px">{{ $cfg->ghi_chu ?? 'Không có ghi chú' }}</div>
                        </td>
                        <td class="nowrap-cell">
                            @if($cfg->pham_vi === 'global')
                                <span class="cfg-badge-scope">Toàn hệ thống</span>
                            @elseif($cfg->pham_vi === 'program')
                                <span class="cfg-badge-scope">Chương trình</span>
                            @elseif($cfg->pham_vi === 'course')
                                <span class="cfg-badge-scope">Khóa học</span>
                            @elseif($cfg->pham_vi === 'class')
                                <span class="cfg-badge-scope">Lớp học</span>
                            @else
                                <span class="cfg-badge-scope">Trung tâm hiện tại</span>
                            @endif
                        </td>
                        <td class="nowrap-cell" style="text-align:center">
                            <div onclick="showAppliedClassesModal('{{ addslashes($cfg->ten_cau_hinh) }}', '{{ addslashes($cfg->applied_class_names ?? '') }}')" style="cursor:pointer" title="Bấm để xem danh sách lớp học áp dụng">
                                <strong style="font-size:14px;color:#0284c7;text-decoration:underline">{{ $cfg->so_lop_ap_dung ?? 0 }} {{ $cfg->pham_vi === 'course' ? 'khóa' : ($cfg->pham_vi === 'program' ? 'chương trình' : 'lớp') }}</strong>
                                <div style="font-size:11.5px;color:#64748b">
                                    {{ $cfg->mo_ta_so_lop ?? '' }}
                                    @if(!empty($cfg->applied_class_names) && $cfg->applied_class_names !== 'Chưa có lớp học nào áp dụng')
                                        <i class="fa fa-info-circle" style="color:#0284c7;margin-left:2px"></i>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="nowrap-cell">
                            @if($cfg->hv_enable)
                                <div style="font-weight:600;white-space:nowrap">Báo trước: 2 tiếng</div>
                                <div style="font-size:12px;color:#64748b;white-space:nowrap">
                                    Hạn mức: {{ $cfg->hv_max_leave_days ? $cfg->hv_max_leave_days . ' buổi' : 'Tùy chỉnh' }}
                                    @if(count($cfg->custom_rules_hv ?? []))
                                    | Quy tắc thêm: {{ count($cfg->custom_rules_hv) }} điều khoản
                                    @endif
                                </div>
                            @else
                                <span style="color:#94a3b8;font-size:12px">Tắt tính năng</span>
                            @endif
                        </td>
                        <td class="nowrap-cell">
                            <div style="font-weight:600">{{ $cfg->hv_baoluu_max_count ?: 2 }} lần · {{ $cfg->hv_baoluu_max_days ?: 90 }} ngày tối đa</div>
                            <div style="font-size:12px;color:#64748b">
                                @if($cfg->hv_baoluu_nguong_ngay_kiem_tra_trinh_do)
                                    Kiểm tra trình độ khi trên {{ $cfg->hv_baoluu_nguong_ngay_kiem_tra_trinh_do }} ngày
                                @else
                                    Không yêu cầu kiểm tra theo ngày bảo lưu
                                @endif
                            </div>
                        </td>
                        <td class="nowrap-cell">
                            @if($cfg->gv_enable)
                                <div style="font-weight:600;white-space:nowrap">Báo trước: {{ $cfg->gv_min_advance_hours }} giờ</div>
                                <div style="font-size:12px;color:#64748b;white-space:nowrap">
                                    Hạn mức: {{ $cfg->gv_max_leave_days_monthly ? $cfg->gv_max_leave_days_monthly . ' buổi/tháng' : 'Tùy chỉnh' }}
                                    @if(count($cfg->custom_rules_gv ?? []))
                                    | Quy tắc thêm: {{ count($cfg->custom_rules_gv) }} điều khoản
                                    @endif
                                </div>
                            @else
                                <span style="color:#94a3b8;font-size:12px">Tắt tính năng</span>
                            @endif
                        </td>
                        <td>
                            @if($cfg->makeup_enable)
                                <div style="font-size:12px;white-space:nowrap">Bù trước: <strong>{{ $cfg->makeup_min_advance_days }} ngày</strong></div>
                                <div style="font-size:11.5px;color:#64748b;white-space:nowrap">Trùng Giảng viên/Phòng: Chặn | Học viên: Cảnh báo</div>
                            @else
                                <span style="color:#94a3b8;font-size:12px">Tắt tính năng</span>
                            @endif
                        </td>
                        <td class="nowrap-cell">
                            @if($cfg->trang_thai === 'public')
                                <span class="cfg-badge-public">Công khai</span>
                            @elseif($cfg->trang_thai === 'draft')
                                <span class="cfg-badge-draft">Bản nháp</span>
                            @else
                                <span class="cfg-badge-archived">Đã lưu trữ</span>
                            @endif
                        </td>
                        <td class="nowrap-cell" style="text-align:center">
                            <div style="display:flex;gap:6px;justify-content:center">
                                <button type="button" class="cfg-btn-action" title="Chỉnh sửa bộ cấu hình" onclick="editConfig({{ $cfg->id }})"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="cfg-btn-action" title="Lưu trữ bộ cấu hình (Ngừng dùng cho lớp mới)" onclick="archiveConfig({{ $cfg->id }})"><i class="fa fa-archive" style="color:#d97706"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:40px;color:#64748b">
                            <i class="fa fa-inbox" style="font-size:32px;margin-bottom:10px;display:block"></i>
                            Chưa có bộ cấu hình nào trong hệ thống. Bấm <strong>"Tạo cấu hình mới"</strong> để bắt đầu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            <x-center.pagination :paginator="$configs" :query="request()->query()" item-label="bộ cấu hình" />
        </div>
    </div>

</div>

<div class="cfg-modal-overlay" id="cfgConfirmModal" style="display:none; z-index:99999;">
    <div style="background:#fff; border-radius:20px; padding:28px 24px; width:100%; max-width:460px; text-align:center; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="width:60px; height:60px; background:#fef3c7; color:#d97706; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:26px; margin-bottom:14px; border:4px solid #fffbeb">
            <i class="fa fa-archive"></i>
        </div>
        <h4 style="margin:0 0 6px; font-size:18px; font-weight:800; color:#1e293b">Xác nhận Lưu trữ?</h4>
        <p style="margin:0 0 14px; font-size:13px; color:#64748b; line-height:1.5">
            Bộ cấu hình này sẽ <strong>ngừng hiển thị</strong> khi tạo mới hoặc cấu hình cho các lớp học khác.
        </p>

        <div style="margin: 0 0 20px; text-align: left; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 16px;">
            <div style="font-weight: 700; font-size: 12.5px; color: #475569; margin-bottom: 6px;" id="confirmAppliedTitle">
                <i class="fa fa-list-check" style="color:#d97706"></i> Phạm vi & Danh sách lớp đang áp dụng:
            </div>
            <div id="confirmAppliedContent" style="font-size: 13px; color: #1e293b; max-height: 140px; overflow-y: auto;">
                Đang kiểm tra dữ liệu...
            </div>
        </div>

        <div style="display:flex; gap:12px; justify-content:center">
            <button type="button" onclick="closeConfirmModal()" class="cfg-btn-cancel" style="flex:1; height:42px; font-size:14px; font-weight:600">
                Hủy bỏ
            </button>
            <button type="button" id="btnConfirmArchive" onclick="executeArchiveConfig()" style="flex:1; height:42px; border-radius:10px; background:#d97706; color:#fff; font-weight:700; font-size:14px; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(217,119,6,0.25);">
                Xác nhận Lưu trữ
            </button>
        </div>
    </div>
</div>

<div class="cfg-modal-overlay" id="cfgSuccessModal" style="display:none; z-index:99999;">
    <div style="background:#fff; border-radius:20px; padding:32px 28px; width:100%; max-width:400px; text-align:center; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="width:64px; height:64px; background:#dcfce7; color:#16a34a; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:30px; margin-bottom:16px; border:4px solid #f0fdf4">
            <i class="fa fa-check"></i>
        </div>
        <h4 style="margin:0 0 8px; font-size:18px; font-weight:800; color:#1e293b" id="successModalTitle">Thành công!</h4>
        <p style="margin:0 0 24px; font-size:13.5px; color:#64748b; line-height:1.5" id="successModalMessage">Đã lưu bộ cấu hình thành công.</p>
        <button type="button" onclick="closeSuccessModal()" style="width:100%; padding:12px; border-radius:12px; background:var(--primary-color, #1E3A8A); color:#fff; font-weight:700; font-size:14px; border:none; cursor:pointer; box-shadow:0 4px 12px rgba(30, 58, 138,0.25);">
            OK
        </button>
    </div>
</div>

<div class="cfg-modal-overlay" id="configFormModal">
    <div class="cfg-modal-content">
        <div class="cfg-modal-header">
            <h3 style="margin:0;font-size:18px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:10px" id="modalFormTitle">
                <i class="fa fa-cogs" style="color:var(--primary-color, #1E3A8A)"></i> Thêm cấu hình mới
            </h3>
            <button type="button" style="border:none;background:none;font-size:22px;color:#94a3b8;cursor:pointer" onclick="closeConfigModal()">&times;</button>
        </div>

        <form id="realConfigForm" novalidate style="display:flex;flex-direction:column" onsubmit="submitConfigForm(event)">
            @csrf
            <input type="hidden" name="id" id="cfgId" value="">

            <div style="padding:24px;display:flex;flex-direction:column;gap:20px">
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:18px;display:flex;flex-direction:column;gap:14px">
                    <div style="font-weight:700;color:#0f172a;font-size:14.5px;display:flex;align-items:center;gap:8px">
                        <i class="fa fa-info-circle" style="color:var(--primary-color, #1E3A8A)"></i> Thông tin Bộ Cấu hình & Phạm vi Áp dụng
                    </div>

                    <div class="cfg-grid-2">
                        <div class="cfg-form-group">
                            <label class="cfg-form-label">Tên Bộ Cấu hình <span style="color:#ef4444">*</span></label>
                            <input type="text" class="cfg-input" name="ten_cau_hinh" id="cfgNameInput" required placeholder="Nhập tên bộ cấu hình...">
                        </div>

                        <div class="cfg-form-group">
                            <label class="cfg-form-label">Phạm vi Áp dụng</label>
                            <select class="cfg-select" name="pham_vi" id="cfgPhamVi" onchange="onScopeChange(this.value)">
                                <option value="center">Trung tâm hiện tại (Mặc định)</option>
                                <option value="global">Toàn hệ thống (Tất cả trung tâm)</option>
                                <option value="class">Chọn theo Lớp học phần cụ thể</option>
                            </select>
                        </div>

                        <div class="cfg-form-group">
                            <label class="cfg-form-label">Trạng thái Xuất bản</label>
                            <select class="cfg-select" name="trang_thai" id="cfgTrangThai">
                                <option value="public">Công khai (Đang áp dụng)</option>
                                <option value="draft">Bản nháp</option>
                                <option value="private">Đã lưu trữ (Ngừng dùng cho lớp mới)</option>
                            </select>
                        </div>

                        <div class="cfg-form-group">
                            <label class="cfg-form-label">Ghi chú mô tả bộ cấu hình</label>
                            <input type="text" class="cfg-input" name="ghi_chu" id="cfgGhiChu" placeholder="Mô tả mục đích bộ cấu hình...">
                        </div>
                    </div>

                    <div id="targetSelectContainer" style="display:none;" class="target-select-box">
                        <div class="target-select-header">
                            <div style="font-weight:700;font-size:13.5px;color:#0f172a" id="targetTitleLabel">
                                Danh sách đối tượng áp dụng
                            </div>
                            <div style="display:flex;align-items:center;gap:14px">
                                <label style="font-size:12.5px;font-weight:600;cursor:pointer;color:var(--primary-color, #1E3A8A)">
                                    <input type="checkbox" id="selectAllTargets" onchange="toggleSelectAllTargets(this.checked)" style="accent-color:var(--primary-color, #1E3A8A)"> Chọn tất cả
                                </label>
                                <span style="font-size:12px;font-weight:700;background:#fef2f2;color:var(--primary-color, #1E3A8A);padding:4px 10px;border-radius:20px;border:1px solid #fca5a5" id="targetCountBadge">
                                    Đã chọn: 0
                                </span>
                            </div>
                        </div>

                        <input type="text" class="cfg-input" id="targetSearchInput" placeholder="Tìm kiếm nhanh đối tượng..." oninput="filterTargetList(this.value)" style="height:36px;font-size:13px">

                        <div class="target-list-grid" id="targetListGrid">
                        </div>
                    </div>

                </div>

                <div>
                    <div class="cfg-tabs-wrap">
                        <button type="button" class="cfg-tab-btn active" onclick="switchCfgTab('tab-hocvien', this)">
                            <i class="fa fa-graduation-cap"></i> 1. Báo nghỉ Học viên
                        </button>
                        <button type="button" class="cfg-tab-btn" onclick="switchCfgTab('tab-giangvien', this)">
                            <i class="fa fa-user-md"></i> 2. Báo nghỉ Giáo viên
                        </button>
                        <button type="button" class="cfg-tab-btn" onclick="switchCfgTab('tab-daybu', this)">
                            <i class="fa fa-calendar-plus-o"></i> 3. Dạy bù
                        </button>
                        <button type="button" class="cfg-tab-btn" onclick="switchCfgTab('tab-baoluu', this)">
                            <i class="fa fa-pause-circle"></i> 4. Bảo lưu
                        </button>
                    </div>

                    <div id="tab-hocvien" class="cfg-tab-content">
                        <div style="display:flex;flex-direction:column;gap:16px">
                            <div class="cfg-switch-row">
                                <div>
                                    <div style="font-weight:700;color:#0f172a;font-size:14px">Bật / Tắt tính năng Báo nghỉ Học viên</div>
                                    <div class="cfg-form-desc">Cho phép học viên tự gửi đơn báo nghỉ trên trang học viên</div>
                                </div>
                                <label class="cfg-switch"><input type="checkbox" name="hv_enable" id="hvEnable" checked><span class="cfg-slider"></span></label>
                            </div>

                            <div class="cfg-grid-2">
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Thời gian báo trước tối thiểu</label>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <input type="number" class="cfg-input" name="hv_min_advance_minutes" id="hvMinAdvanceMinutes" value="120" min="120" readonly>
                                        <span style="font-weight:600;color:#64748b">phút</span>
                                    </div>
                                </div>

                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Cấp phê duyệt đơn nghỉ Học viên</label>
                                    <select class="cfg-select" name="hv_approver_role" id="hvApproverRole">
                                        <option value="admin" selected>Quản trị viên (Chuyên viên đào tạo duyệt)</option>
                                        <option value="teacher">Giảng viên phụ trách lớp</option>
                                        <option value="auto">Tự động duyệt nếu đủ điều kiện</option>
                                    </select>
                                </div>
                            </div>

                            <div class="cfg-quota-box">
                                <div style="font-weight:700;color:#0f172a;font-size:14px;display:flex;align-items:center;justify-content:space-between">
                                    <span>Cấu hình Hạn mức Báo nghỉ & Quy tắc Học viên</span>
                                    <small style="color:#64748b;font-weight:500;font-size:12px">Tick chọn các quy tắc cần áp dụng</small>
                                </div>
                                <div class="cfg-grid-3">
                                    <div class="cfg-form-group" id="grp_chk_hv_max_leave_days">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_hv_max_leave_days" checked onchange="toggleRuleInput(this, 'hvMaxLeaveDays', 'grp_chk_hv_max_leave_days')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>1. Số buổi nghỉ tối đa</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="hv_max_leave_days" id="hvMaxLeaveDays" value="4" min="1">
                                            <span style="font-weight:600;color:#64748b">buổi</span>
                                        </div>
                                        <div class="cfg-form-desc">Ưu tiên dùng nếu có nhập</div>
                                    </div>

                                    <div class="cfg-form-group" id="grp_chk_hv_max_leave_percent">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_hv_max_leave_percent" checked onchange="toggleRuleInput(this, 'hvMaxLeavePercent', 'grp_chk_hv_max_leave_percent')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>2. Tự tính % khóa học</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="hv_max_leave_percent" id="hvMaxLeavePercent" value="20" min="1" max="100">
                                            <span style="font-weight:600;color:#64748b">% buổi</span>
                                        </div>
                                        <div class="cfg-form-desc">Dùng khi ô tối đa để trống</div>
                                    </div>

                                    <div class="cfg-form-group" id="grp_chk_hv_max_consecutive_days">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_hv_max_consecutive_days" checked onchange="toggleRuleInput(this, 'hvMaxConsecutiveDays', 'grp_chk_hv_max_consecutive_days')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>3. Ngưỡng cảnh báo nghỉ liên tiếp</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="hv_max_consecutive_days" id="hvMaxConsecutiveDays" value="2" min="1" oninput="updateHvConsecutiveHelp(this.value)">
                                            <span style="font-weight:600;color:#64748b">buổi</span>
                                        </div>
                                        <div class="cfg-form-desc" id="hvConsecutiveHelp">Cảnh báo khi xin nghỉ từ buổi thứ 3 liên tiếp (vẫn cho phép nộp đơn)</div>
                                    </div>
                                </div>
                            </div>

                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:18px;display:flex;flex-direction:column;gap:12px">
                                <div style="display:flex;align-items:center;justify-content:space-between">
                                    <strong style="font-size:14px;color:#0f172a">📌 Quy tắc / Điều khoản tùy chỉnh bổ sung (Học viên)</strong>
                                    <button type="button" class="cfg-btn-cancel" onclick="addCustomRuleRow('hv')" style="height:32px!important;padding:0 12px!important;font-size:12px!important">
                                        <i class="fa fa-plus"></i> Thêm Quy tắc Tùy chỉnh
                                    </button>
                                </div>
                                <div id="customRulesHvContainer" style="display:flex;flex-direction:column;gap:10px">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div id="tab-giangvien" class="cfg-tab-content" style="display:none">
                        <div style="display:flex;flex-direction:column;gap:16px">
                            <div class="cfg-switch-row">
                                <div>
                                    <div style="font-weight:700;color:#0f172a;font-size:14px">Bật / Tắt tính năng Giảng viên Báo nghỉ</div>
                                    <div class="cfg-form-desc">Cho phép giảng viên gửi đơn báo nghỉ trên trang giảng viên</div>
                                </div>
                                <label class="cfg-switch"><input type="checkbox" name="gv_enable" id="gvEnable" checked><span class="cfg-slider"></span></label>
                            </div>

                            <div class="cfg-grid-2">
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Thời gian báo trước tối thiểu</label>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <input type="number" class="cfg-input" name="gv_min_advance_hours" id="gvMinAdvanceHours" value="48" min="1">
                                        <span style="font-weight:600;color:#64748b">giờ</span>
                                    </div>
                                </div>

                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Xử lý trường hợp báo nghỉ gấp (&lt; 48 giờ)</label>
                                    <div style="padding:10px 14px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;font-size:12.5px;color:#1e40af">
                                        <strong>Quy định:</strong> Khóa nút tự báo nghỉ trực tuyến ➔ Giảng viên liên hệ Quản trị viên để Quản trị viên tạo đơn hỗ trợ.
                                    </div>
                                </div>
                            </div>

                            <div class="cfg-quota-box">
                                <div style="font-weight:700;color:#0f172a;font-size:14px;display:flex;align-items:center;justify-content:space-between">
                                    <span>Cấu hình Hạn mức Báo nghỉ & Quy tắc Giáo viên</span>
                                    <small style="color:#64748b;font-weight:500;font-size:12px">Tick chọn các quy tắc cần áp dụng</small>
                                </div>
                                <div class="cfg-grid-3">
                                    <div class="cfg-form-group" id="grp_chk_gv_max_leave_days_monthly">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_gv_max_leave_days_monthly" checked onchange="toggleRuleInput(this, 'gvMaxLeaveDaysMonthly', 'grp_chk_gv_max_leave_days_monthly')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>1. Số buổi nghỉ tối đa / tháng</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="gv_max_leave_days_monthly" id="gvMaxLeaveDaysMonthly" value="4" min="1">
                                            <span style="font-weight:600;color:#64748b">buổi / tháng</span>
                                        </div>
                                    </div>

                                    <div class="cfg-form-group" id="grp_chk_gv_max_leave_percent">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_gv_max_leave_percent" checked onchange="toggleRuleInput(this, 'gvMaxLeavePercent', 'grp_chk_gv_max_leave_percent')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>2. Tự tính % tiết dạy</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="gv_max_leave_percent" id="gvMaxLeavePercent" value="10" min="1" max="100">
                                            <span style="font-weight:600;color:#64748b">% tiết dạy</span>
                                        </div>
                                    </div>

                                    <div class="cfg-form-group" id="grp_chk_gv_max_consecutive_days">
                                        <label class="cfg-form-label" style="cursor:pointer">
                                            <input type="checkbox" id="chk_gv_max_consecutive_days" checked onchange="toggleRuleInput(this, 'gvMaxConsecutiveDays', 'grp_chk_gv_max_consecutive_days')" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px">
                                            <span>3. Ngưỡng cảnh báo nghỉ liên tiếp</span>
                                        </label>
                                        <div style="display:flex;align-items:center;gap:8px">
                                            <input type="number" class="cfg-input" name="gv_max_consecutive_days" id="gvMaxConsecutiveDays" value="2" min="1" oninput="updateGvConsecutiveHelp(this.value)">
                                            <span style="font-weight:600;color:#64748b">buổi</span>
                                        </div>
                                        <div class="cfg-form-desc" id="gvConsecutiveHelp">Cảnh báo khi Giảng viên tự báo nghỉ từ buổi 3 liên tiếp (vẫn cho nộp đơn)</div>
                                    </div>
                                </div>
                            </div>

                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:18px;display:flex;flex-direction:column;gap:12px">
                                <div style="display:flex;align-items:center;justify-content:space-between">
                                    <strong style="font-size:14px;color:#0f172a">📌 Quy tắc / Điều khoản tùy chỉnh bổ sung (Giảng viên)</strong>
                                    <button type="button" class="cfg-btn-cancel" onclick="addCustomRuleRow('gv')" style="height:32px!important;padding:0 12px!important;font-size:12px!important">
                                        <i class="fa fa-plus"></i> Thêm Quy tắc Tùy chỉnh
                                    </button>
                                </div>
                                <div id="customRulesGvContainer" style="display:flex;flex-direction:column;gap:10px">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div id="tab-daybu" class="cfg-tab-content" style="display:none">
                        <div style="display:flex;flex-direction:column;gap:16px">
                            <div class="cfg-switch-row">
                                <div>
                                    <div style="font-weight:700;color:#0f172a;font-size:14px">Bật / Tắt tính năng Xếp lịch Dạy bù</div>
                                    <div class="cfg-form-desc">Cho phép lập lịch dạy bù cho các buổi học đã nghỉ</div>
                                </div>
                                <label class="cfg-switch"><input type="checkbox" name="makeup_enable" id="makeupEnable" checked><span class="cfg-slider"></span></label>
                            </div>

                            <div class="cfg-grid-2">
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Thời gian tối thiểu tạo lịch bù trước</label>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <input type="number" class="cfg-input" name="makeup_min_advance_days" id="makeupMinAdvanceDays" value="7" min="1">
                                        <span style="font-weight:600;color:#64748b">ngày</span>
                                    </div>
                                </div>

                                <div class="cfg-form-group">
                                    <label class="cfg-form-label">Người được quyền tạo lịch dạy bù</label>
                                    <div style="display:flex;gap:10px;margin-top:6px;align-items:center">
                                        <label style="font-size:13.5px;font-weight:600;color:#0f172a"><input type="checkbox" name="makeup_creator_roles[]" value="admin" checked onclick="return false;" style="accent-color:var(--primary-color, #1E3A8A)"> Quản trị viên / Chuyên viên</label>
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:10px">
                                <div style="font-weight:700;color:#0f172a;font-size:14px">Quy định Xung đột Lịch mặc định hệ thống</div>

                                <div class="cfg-conflict-card strict">
                                    <div>
                                        <strong style="color:#991b1b;font-size:13.5px">🔴 1. Trùng lịch Giảng viên</strong>
                                        <div style="font-size:12px;color:#7f1d1d">Giảng viên không bị trùng 2 lớp cùng giờ (Quy tắc bắt buộc)</div>
                                    </div>
                                    <span class="cfg-badge-default-lock"><i class="fa fa-lock"></i> Mặc định bật</span>
                                </div>

                                <div class="cfg-conflict-card strict">
                                    <div>
                                        <strong style="color:#991b1b;font-size:13.5px">🔴 2. Trùng Phòng học</strong>
                                        <div style="font-size:12px;color:#7f1d1d">Không trùng phòng học cùng thời điểm (Quy tắc bắt buộc)</div>
                                    </div>
                                    <span class="cfg-badge-default-lock"><i class="fa fa-lock"></i> Mặc định bật</span>
                                </div>

                                <div class="cfg-conflict-card warning">
                                    <div>
                                        <strong style="color:#92400e;font-size:13.5px">🟡 3. Trùng lịch Học viên cá nhân</strong>
                                        <div style="font-size:12px;color:#78350f">Cảnh báo số lượng Học viên bị trùng lịch lớp khác</div>
                                    </div>
                                    <span class="cfg-badge-warning">Cảnh báo mềm</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="tab-baoluu" class="cfg-tab-content" style="display:none">
                        <div class="cfg-quota-box">
                            <div style="font-weight:700;color:#0f172a;font-size:14px;margin-bottom:14px">Điều kiện nộp đơn bảo lưu</div>
                            <div class="cfg-grid-2">
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label" for="hvBaoLuuMaxCount">Số lần bảo lưu tối đa cho mỗi lớp</label>
                                    <input type="number" class="cfg-input" name="hv_baoluu_max_count" id="hvBaoLuuMaxCount" value="2" min="1" max="100">
                                </div>
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label" for="hvBaoLuuMaxDays">Số ngày bảo lưu tối đa mỗi lần</label>
                                    <input type="number" class="cfg-input" name="hv_baoluu_max_days" id="hvBaoLuuMaxDays" value="90" min="1" max="3650">
                                </div>
                                <div class="cfg-form-group">
                                    <label class="cfg-form-label" for="hvBaoLuuMinSessions">Số buổi học viên đã tham gia tối thiểu</label>
                                    <input type="number" class="cfg-input" name="hv_baoluu_min_sessions" id="hvBaoLuuMinSessions" value="0" min="0" max="1000">
                                    <div class="cfg-form-desc">Tính theo buổi điểm danh có mặt hoặc đi muộn. Nhập 0 nếu không yêu cầu.</div>
                                </div>
                            </div>
                        </div>
                        <div class="cfg-quota-box" style="margin-top:16px">
                            <div style="font-weight:700;color:#0f172a;font-size:14px;margin-bottom:14px">Kiểm tra trước khi xếp lớp sau bảo lưu</div>
                            <div class="cfg-form-group">
                                <label class="cfg-form-label" for="hvBaoLuuAssessmentThresholdDays">Mốc thời gian bảo lưu cần kiểm tra trình độ</label>
                                <div style="display:flex;align-items:center;gap:8px;max-width:280px">
                                    <input type="number" class="cfg-input" name="hv_baoluu_nguong_ngay_kiem_tra_trinh_do" id="hvBaoLuuAssessmentThresholdDays" min="1" max="3650" oninput="updateBaoLuuAssessmentHelp(this.value)">
                                    <span style="font-weight:600;color:#64748b">ngày</span>
                                </div>
                                <div class="cfg-form-desc" id="hvBaoLuuAssessmentHelp">Để trống nếu không áp dụng kiểm tra theo số ngày bảo lưu.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cfg-modal-footer">
                <button type="button" class="cfg-btn-cancel" onclick="closeConfigModal()">
                    <i class="fa fa-times"></i> Hủy bỏ
                </button>
                <button type="submit" class="cfg-btn-submit">
                    <i class="fa fa-save"></i> Lưu Cấu hình
                </button>
            </div>

        </form>
    </div>
</div>

<script>
const rawPrograms = @json($programs ?? []);
const rawCourses = @json($courses ?? []);
const rawClasses = @json($classes ?? []);

let currentSelectedTargetIds = [];
let customRuleIndexHv = 0;
let customRuleIndexGv = 0;

function addCustomRuleRow(type, title = '', behavior = 'warning') {
    const container = document.getElementById(type === 'hv' ? 'customRulesHvContainer' : 'customRulesGvContainer');
    const idx = type === 'hv' ? customRuleIndexHv++ : customRuleIndexGv++;

    const row = document.createElement('div');
    row.className = 'custom-rule-row';
    row.innerHTML = `
        <input type="text" class="cfg-input" name="custom_rules_${type}[${idx}][title]" value="${title}" placeholder="Nhập tên / nội dung quy tắc tùy chỉnh (VD: Yêu cầu nộp giấy khám bệnh)..." style="flex:1" required>
        <select class="cfg-select" name="custom_rules_${type}[${idx}][behavior]" style="width:230px">
            <option value="warning" ${behavior === 'warning' ? 'selected' : ''}>Cảnh báo mềm (Vẫn cho nộp)</option>
            <option value="strict" ${behavior === 'strict' ? 'selected' : ''}>Khóa / Chặn nộp đơn</option>
            <option value="attach" ${behavior === 'attach' ? 'selected' : ''}>Bắt buộc đính kèm minh chứng</option>
        </select>
        <button type="button" class="cfg-btn-action" onclick="this.parentElement.remove()" title="Xóa quy tắc này"><i class="fa fa-times" style="color:#ef4444"></i></button>
    `;
    container.appendChild(row);
    if (typeof window.CenterFormSelect !== 'undefined') {
        const selectEl = row.querySelector('select');
        if (selectEl) {
            window.CenterFormSelect.sync(selectEl);
        }
    }
}

function toggleRuleInput(chk, inputId, grpId) {
    const input = document.getElementById(inputId);
    const grp = document.getElementById(grpId);

    if (chk.checked) {
        input.disabled = false;
        if (grp) {
            grp.style.opacity = '1';
        }
    } else {
        input.disabled = true;
        if (grp) {
            grp.style.opacity = '0.45';
        }
    }
}

function updateHvConsecutiveHelp(val) {
    const v = parseInt(val) || 0;
    const nextSession = v + 1;
    document.getElementById('hvConsecutiveHelp').innerText = `Cảnh báo khi xin nghỉ từ buổi thứ ${nextSession} liên tiếp (vẫn cho phép nộp đơn)`;
}

function updateGvConsecutiveHelp(val) {
    const v = parseInt(val) || 0;
    const nextSession = v + 1;
    document.getElementById('gvConsecutiveHelp').innerText = `Cảnh báo khi Giảng viên tự báo nghỉ từ buổi thứ ${nextSession} liên tiếp (vẫn cho nộp đơn)`;
}

function updateBaoLuuAssessmentHelp(val) {
    const threshold = parseInt(val, 10);
    document.getElementById('hvBaoLuuAssessmentHelp').textContent = threshold > 0
        ? `Bảo lưu ${threshold} ngày chưa cần kiểm tra trình độ; từ ngày thứ ${threshold + 1} phải ghi nhận kết quả kiểm tra trước khi xếp lớp.`
        : 'Để trống nếu không áp dụng kiểm tra theo số ngày bảo lưu.';
}

function switchCfgTab(tabId, btn) {
    document.querySelectorAll('.cfg-tab-content').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.cfg-tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById(tabId).style.display = 'block';
    btn.classList.add('active');
}

function openConfigModal(mode) {
    document.getElementById('realConfigForm').reset();
    document.querySelectorAll('#realConfigForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('#realConfigForm .cfg-error-text').forEach(el => el.remove());
    document.getElementById('cfgId').value = '';
    updateBaoLuuAssessmentHelp(document.getElementById('hvBaoLuuAssessmentThresholdDays').value);
    document.getElementById('customRulesHvContainer').innerHTML = '';
    document.getElementById('customRulesGvContainer').innerHTML = '';
    currentSelectedTargetIds = [];
    customRuleIndexHv = 0;
    customRuleIndexGv = 0;

    const optPrivate = document.querySelector('#cfgTrangThai option[value="private"]');
    if (mode === 'add') {
        document.getElementById('modalFormTitle').innerHTML = '<i class="fa fa-plus-circle" style="color:var(--primary-color, #1E3A8A)"></i> Thêm cấu hình mới';
        if (optPrivate) {
            optPrivate.style.display = 'none';
        }
        document.getElementById('cfgTrangThai').value = 'public';
        onScopeChange('center');

        ['chk_hv_max_leave_days', 'chk_hv_max_leave_percent', 'chk_hv_max_consecutive_days',
         'chk_gv_max_leave_days_monthly', 'chk_gv_max_leave_percent', 'chk_gv_max_consecutive_days'].forEach(id => {
            const chk = document.getElementById(id);
            if (chk) {
                chk.checked = true;
                chk.dispatchEvent(new Event('change'));
            }
        });
    }
    document.getElementById('configFormModal').style.display = 'flex';
    setTimeout(syncAllSelects, 50);
}

function closeConfigModal() {
    document.getElementById('configFormModal').style.display = 'none';
}

function onScopeChange(scopeVal) {
    const box = document.getElementById('targetSelectContainer');
    const title = document.getElementById('targetTitleLabel');

    if (['program', 'course', 'class'].includes(scopeVal)) {
        box.style.display = 'flex';
        let typeName = 'Chương trình đào tạo';
        if (scopeVal === 'course') {
            typeName = 'Khóa học';
        }
        if (scopeVal === 'class') {
            typeName = 'Lớp học phần';
        }

        title.innerHTML = '<i class="fa fa-list-check" style="color:var(--primary-color, #1E3A8A)"></i> Chọn các <strong>' + typeName + '</strong> được áp dụng quy định này:';
        renderTargetList(scopeVal, '');
    } else {
        box.style.display = 'none';
    }
}

function renderTargetList(scopeVal, filterKeyword) {
    const grid = document.getElementById('targetListGrid');
    grid.innerHTML = '';

    let dataset = [];
    if (scopeVal === 'program') {
        dataset = rawPrograms;
    }
    if (scopeVal === 'course') {
        dataset = rawCourses;
    }
    if (scopeVal === 'class') {
        dataset = rawClasses;
    }

    if (filterKeyword) {
        dataset = dataset.filter(item => (item.ten || '').toLowerCase().includes(filterKeyword.toLowerCase()) || (item.ma || '').toLowerCase().includes(filterKeyword.toLowerCase()));
    }

    if (dataset.length === 0) {
        grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:16px;color:#94a3b8">Không tìm thấy đối tượng nào</div>';
        updateTargetCount();
        return;
    }

    dataset.forEach(item => {
        const isChecked = currentSelectedTargetIds.includes(parseInt(item.id));
        const card = document.createElement('label');
        card.className = 'target-item-card';
        card.innerHTML = `
            <input type="checkbox" name="target_ids[]" value="${item.id}" ${isChecked ? 'checked' : ''} onchange="onTargetCheckChange(this)" style="accent-color:var(--primary-color, #1E3A8A)">
            <div style="display:flex;flex-direction:column">
                <span style="font-size:13px;color:#0f172a;line-height:1.3">${item.ten}</span>
                ${item.ma ? `<small style="font-size:11px;color:#64748b">Mã: ${item.ma}</small>` : ''}
            </div>
        `;
        grid.appendChild(card);
    });

    updateTargetCount();
}

function onTargetCheckChange(chk) {
    const val = parseInt(chk.value);
    if (chk.checked) {
        if (!currentSelectedTargetIds.includes(val)) {
            currentSelectedTargetIds.push(val);
        }
    } else {
        currentSelectedTargetIds = currentSelectedTargetIds.filter(id => id !== val);
    }
    updateTargetCount();
}

function filterTargetList(keyword) {
    const scopeVal = document.getElementById('cfgPhamVi').value;
    renderTargetList(scopeVal, keyword);
}

function toggleSelectAllTargets(checked) {
    const scopeVal = document.getElementById('cfgPhamVi').value;
    let dataset = [];
    if (scopeVal === 'program') {
        dataset = rawPrograms;
    }
    if (scopeVal === 'course') {
        dataset = rawCourses;
    }
    if (scopeVal === 'class') {
        dataset = rawClasses;
    }

    if (checked) {
        currentSelectedTargetIds = dataset.map(item => parseInt(item.id));
    } else {
        currentSelectedTargetIds = [];
    }

    renderTargetList(scopeVal, document.getElementById('targetSearchInput').value);
}

function updateTargetCount() {
    document.getElementById('targetCountBadge').innerText = 'Đã chọn: ' + currentSelectedTargetIds.length;
}

function editConfig(id) {
    fetch('{{ url("admincp/center/cau-hinh-bao-nghi") }}/' + id + '/detail')
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success') {
                const data = res.data;
                const optPrivate = document.querySelector('#cfgTrangThai option[value="private"]');
                if (optPrivate) {
                    optPrivate.style.display = 'block';
                }

                document.getElementById('modalFormTitle').innerHTML = '<i class="fa fa-pencil" style="color:var(--primary-color, #1E3A8A)"></i> Chỉnh sửa: ' + data.ten_cau_hinh;
                document.getElementById('cfgId').value = data.id;
                document.getElementById('cfgNameInput').value = data.ten_cau_hinh;
                document.getElementById('cfgPhamVi').value = data.pham_vi;
                document.getElementById('cfgTrangThai').value = data.trang_thai;
                document.getElementById('cfgGhiChu').value = data.ghi_chu || '';
                document.getElementById('hvBaoLuuMaxCount').value = data.hv_baoluu_max_count ?? '';
                document.getElementById('hvBaoLuuMaxDays').value = data.hv_baoluu_max_days ?? '';
                document.getElementById('hvBaoLuuMinSessions').value = data.hv_baoluu_min_sessions ?? '';
                document.getElementById('hvBaoLuuAssessmentThresholdDays').value = data.hv_baoluu_nguong_ngay_kiem_tra_trinh_do > 0 ? data.hv_baoluu_nguong_ngay_kiem_tra_trinh_do : '';
                updateBaoLuuAssessmentHelp(data.hv_baoluu_nguong_ngay_kiem_tra_trinh_do);

                currentSelectedTargetIds = (data.target_ids || []).map(id => parseInt(id));
                onScopeChange(data.pham_vi);

                document.getElementById('hvEnable').checked = !!data.hv_enable;
                document.getElementById('hvMinAdvanceMinutes').value = 120;
                document.getElementById('hvApproverRole').value = data.hv_approver_role;

                const chkHv1 = document.getElementById('chk_hv_max_leave_days');
                chkHv1.checked = data.hv_max_leave_days !== null && data.hv_max_leave_days !== undefined;
                document.getElementById('hvMaxLeaveDays').value = data.hv_max_leave_days || '';
                toggleRuleInput(chkHv1, 'hvMaxLeaveDays', 'grp_chk_hv_max_leave_days');

                const chkHv2 = document.getElementById('chk_hv_max_leave_percent');
                chkHv2.checked = data.hv_max_leave_percent !== null && data.hv_max_leave_percent !== undefined;
                document.getElementById('hvMaxLeavePercent').value = data.hv_max_leave_percent || '';
                toggleRuleInput(chkHv2, 'hvMaxLeavePercent', 'grp_chk_hv_max_leave_percent');

                const chkHv3 = document.getElementById('chk_hv_max_consecutive_days');
                chkHv3.checked = data.hv_max_consecutive_days !== null && data.hv_max_consecutive_days !== undefined;
                const hvConsecutive = data.hv_max_consecutive_days || 2;
                document.getElementById('hvMaxConsecutiveDays').value = hvConsecutive;
                updateHvConsecutiveHelp(hvConsecutive);
                toggleRuleInput(chkHv3, 'hvMaxConsecutiveDays', 'grp_chk_hv_max_consecutive_days');

                document.getElementById('customRulesHvContainer').innerHTML = '';
                customRuleIndexHv = 0;
                (data.custom_rules_hv || []).forEach(r => addCustomRuleRow('hv', r.title, r.behavior));

                document.getElementById('gvEnable').checked = !!data.gv_enable;
                document.getElementById('gvMinAdvanceHours').value = data.gv_min_advance_hours;

                const chkGv1 = document.getElementById('chk_gv_max_leave_days_monthly');
                chkGv1.checked = data.gv_max_leave_days_monthly !== null && data.gv_max_leave_days_monthly !== undefined;
                document.getElementById('gvMaxLeaveDaysMonthly').value = data.gv_max_leave_days_monthly || '';
                toggleRuleInput(chkGv1, 'gvMaxLeaveDaysMonthly', 'grp_chk_gv_max_leave_days_monthly');

                const chkGv2 = document.getElementById('chk_gv_max_leave_percent');
                chkGv2.checked = data.gv_max_leave_percent !== null && data.gv_max_leave_percent !== undefined;
                document.getElementById('gvMaxLeavePercent').value = data.gv_max_leave_percent || '';
                toggleRuleInput(chkGv2, 'gvMaxLeavePercent', 'grp_chk_gv_max_leave_percent');

                const chkGv3 = document.getElementById('chk_gv_max_consecutive_days');
                chkGv3.checked = data.gv_max_consecutive_days !== null && data.gv_max_consecutive_days !== undefined;
                const gvConsecutive = data.gv_max_consecutive_days || 2;
                document.getElementById('gvMaxConsecutiveDays').value = gvConsecutive;
                updateGvConsecutiveHelp(gvConsecutive);
                toggleRuleInput(chkGv3, 'gvMaxConsecutiveDays', 'grp_chk_gv_max_consecutive_days');

                document.getElementById('customRulesGvContainer').innerHTML = '';
                customRuleIndexGv = 0;
                (data.custom_rules_gv || []).forEach(r => addCustomRuleRow('gv', r.title, r.behavior));

                document.getElementById('makeupEnable').checked = !!data.makeup_enable;
                document.getElementById('makeupMinAdvanceDays').value = data.makeup_min_advance_days;

                document.getElementById('configFormModal').style.display = 'flex';
                setTimeout(syncAllSelects, 50);
            }
        })
        .catch(err => alert('Không thể lấy chi tiết bộ cấu hình'));
}

function submitConfigForm(e) {
    e.preventDefault();

    document.querySelectorAll('#realConfigForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('#realConfigForm .cfg-error-text').forEach(el => el.remove());

    const nameInput = document.getElementById('cfgNameInput');
    const nameVal = nameInput ? nameInput.value.trim() : '';

    if (!nameVal) {
        if (nameInput) {
            nameInput.classList.add('is-invalid');
            nameInput.focus();
            const errSpan = document.createElement('div');
            errSpan.className = 'cfg-error-text';
            errSpan.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng nhập tên bộ cấu hình.';
            nameInput.parentElement.appendChild(errSpan);
        }
        return;
    }

    const form = document.getElementById('realConfigForm');
    const formData = new FormData(form);

    formData.delete('target_ids[]');
    currentSelectedTargetIds.forEach(id => formData.append('target_ids[]', id));

    if (!document.getElementById('chk_hv_max_leave_days').checked) {
        formData.set('hv_max_leave_days', '');
    }
    if (!document.getElementById('chk_hv_max_leave_percent').checked) {
        formData.set('hv_max_leave_percent', '');
    }
    if (!document.getElementById('chk_hv_max_consecutive_days').checked) {
        formData.set('hv_max_consecutive_days', '');
    }

    if (!document.getElementById('chk_gv_max_leave_days_monthly').checked) {
        formData.set('gv_max_leave_days_monthly', '');
    }
    if (!document.getElementById('chk_gv_max_leave_percent').checked) {
        formData.set('gv_max_leave_percent', '');
    }
    if (!document.getElementById('chk_gv_max_consecutive_days').checked) {
        formData.set('gv_max_consecutive_days', '');
    }

    fetch('{{ route("ad.center.cauhinh_baonghi.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            closeConfigModal();
            showSuccessModal(res.message || 'Đã lưu bộ cấu hình thành công!');
        } else {
            alert(res.message || 'Có lỗi xảy ra khi lưu cấu hình');
        }
    })
    .catch(err => alert('Lỗi kết nối tới máy chủ'));
}

let pendingArchiveId = null;

function archiveConfig(id) {
    pendingArchiveId = id;
    const contentEl = document.getElementById('confirmAppliedContent');
    contentEl.innerHTML = '<i class="fa fa-spinner fa-spin" style="color:#d97706"></i> Đang tải thông tin các lớp học đang áp dụng...';
    document.getElementById('cfgConfirmModal').style.display = 'flex';

    fetch('{{ url("admincp/center/cau-hinh-bao-nghi") }}/' + id + '/detail')
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success') {
                const data = res.data;
                const phamVi = data.pham_vi;
                const targets = data.applied_targets || [];

                let html = '';
                if (phamVi === 'center') {
                    html = '<div style="color:#0284c7;font-weight:600"><i class="fa fa-building"></i> Áp dụng cho Tất cả các Lớp học thuộc Trung tâm hiện tại</div>';
                } else if (phamVi === 'global') {
                    html = '<div style="color:#16a34a;font-weight:600"><i class="fa fa-globe"></i> Áp dụng cho Tất cả các Lớp học trên Toàn hệ thống</div>';
                } else if (targets.length === 0) {
                    html = '<div style="color:#64748b;font-style:italic">Chưa liên kết trực tiếp với Lớp học cụ thể nào.</div>';
                } else {
                    let typeName = 'Lớp học phần';
                    if (phamVi === 'course') {
                        typeName = 'Khóa học';
                    }
                    if (phamVi === 'program') {
                        typeName = 'Chương trình';
                    }

                    html = `<div style="margin-bottom:6px;font-weight:600;color:#334155">Đang áp dụng cho <strong>${targets.length} ${typeName}</strong> sau:</div>`;
                    html += '<ul style="margin:0;padding-left:18px;line-height:1.6">';
                    targets.forEach(t => {
                        const codeStr = t.code ? ` (${t.code})` : '';
                        html += `<li><strong>${t.name}</strong>${codeStr}</li>`;
                    });
                    html += '</ul>';
                }

                contentEl.innerHTML = html;
            } else {
                contentEl.innerHTML = '<span style="color:#ef4444">Không thể lấy dữ liệu lớp áp dụng.</span>';
            }
        })
        .catch(err => {
            contentEl.innerHTML = '<span style="color:#ef4444">Lỗi kết nối tới máy chủ.</span>';
        });
}

function closeConfirmModal() {
    pendingArchiveId = null;
    document.getElementById('cfgConfirmModal').style.display = 'none';
}

function executeArchiveConfig() {
    if (!pendingArchiveId) {
        return;
    }
    const id = pendingArchiveId;
    closeConfirmModal();

    fetch('{{ url("admincp/center/cau-hinh-bao-nghi") }}/' + id + '/xoa', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            showSuccessModal(res.message || 'Đã lưu trữ bộ cấu hình thành công!');
        } else {
            alert(res.message || 'Có lỗi xảy ra khi lưu trữ');
        }
    })
    .catch(err => alert('Lỗi kết nối tới máy chủ'));
}

function showSuccessModal(msg) {
    document.getElementById('successModalMessage').innerText = msg || 'Đã tạo cấu hình thành công!';
    document.getElementById('cfgSuccessModal').style.display = 'flex';
}

function closeSuccessModal() {
    document.getElementById('cfgSuccessModal').style.display = 'none';
    location.reload();
}

function syncAllSelects() {
    if (typeof window.CenterFormSelect !== 'undefined') {
        document.querySelectorAll('select').forEach(function(sel) {
            window.CenterFormSelect.sync(sel);
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    syncAllSelects();

    const nameInput = document.getElementById('cfgNameInput');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                const errText = this.parentElement.querySelector('.cfg-error-text');
                if (errText) {
                    errText.remove();
                }
            }
        });
    }
});

function showAppliedClassesModal(cfgName, namesStr) {
    document.getElementById('appliedClassesModalTitle').innerText = cfgName;
    const container = document.getElementById('appliedClassesListContainer');
    container.innerHTML = '';

    if (!namesStr || namesStr === 'Chưa có lớp học nào áp dụng') {
        container.innerHTML = '<div style="color:#94a3b8;font-size:13px;font-style:italic">Chưa có lớp học nào áp dụng bộ cấu hình này.</div>';
    } else {
        const names = namesStr.split(', ');
        names.forEach(name => {
            const badge = document.createElement('span');
            badge.style.cssText = 'background:#f8fafc;color:#0f172a;border:1px solid #cbd5e1;padding:6px 14px;border-radius:20px;font-size:12.5px;font-weight:600;display:inline-flex;align-items:center;gap:6px';
            badge.innerHTML = '<i class="fa fa-chalkboard" style="color:var(--primary-color, #1E3A8A)"></i> ' + name;
            container.appendChild(badge);
        });
    }

    document.getElementById('cfgAppliedClassesModal').style.display = 'flex';
}

function closeAppliedClassesModal() {
    document.getElementById('cfgAppliedClassesModal').style.display = 'none';
}
</script>

<div class="cfg-modal-overlay" id="cfgAppliedClassesModal" style="display:none; z-index:99999;">
    <div style="background:#fff; border-radius:20px; padding:24px; width:100%; max-width:480px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px; border-bottom:1px solid #f1f5f9; padding-bottom:12px">
            <div style="display:flex; align-items:center; gap:10px">
                <div style="width:40px; height:40px; background:#e0f2fe; color:#0284c7; border-radius:12px; display:inline-flex; align-items:center; justify-content:center; font-size:18px">
                    <i class="fa fa-chalkboard"></i>
                </div>
                <div>
                    <h4 style="margin:0; font-size:15px; font-weight:800; color:#1e293b" id="appliedClassesModalTitle">Danh sách áp dụng</h4>
                    <span style="font-size:12px; color:#64748b">Các lớp học đang áp dụng bộ quy định này</span>
                </div>
            </div>
            <button type="button" onclick="closeAppliedClassesModal()" style="border:none; background:transparent; font-size:22px; color:#94a3b8; cursor:pointer; padding:0 4px; line-height:1">&times;</button>
        </div>

        <div id="appliedClassesListContainer" style="display:flex; flex-wrap:wrap; gap:8px; max-height:260px; overflow-y:auto; padding:6px 0; margin-bottom:20px">
        </div>

        <div style="display:flex; justify-content:flex-end">
            <button type="button" onclick="closeAppliedClassesModal()" class="cfg-btn-cancel" style="height:38px; padding:0 20px; font-size:13.5px; font-weight:600; border-radius:8px">
                Đóng
            </button>
        </div>
    </div>
</div>

<script src="{{ asset('js/center-form-select.js') }}"></script>
@endsection
