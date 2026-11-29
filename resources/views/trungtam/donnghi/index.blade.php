@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Phê duyệt đơn xin nghỉ')

@php $suppressGlobalFlashModal = true; @endphp
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

    .dn-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #0f172a;
        max-width: 1400px;
        margin: 0 auto;
        padding-bottom: 40px;
    }
    .right_col > .alert { display: none !important; }
    :root {
        --primary-dark: #172554;
        --primary-color: #1E3A8A;
        --primary-rgb: 30, 58, 138;
    }
    .dn-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #fff;
        margin-bottom: 20px;
        box-shadow: 0 10px 25px -5px rgba(var(--primary-rgb), 0.3);
    }
    .dn-header h3 { margin: 0 0 4px; font-weight: 700; color: #fff; font-size: 20px; }
    .dn-header p { margin: 0; opacity: 0.85; font-size: 13px; }
    .dn-filter-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .dn-filter-form { display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin: 0; }
    .dn-filter-item { flex: 1; min-width: 180px; }
    .dn-filter-item.search-item { flex: 2; min-width: 220px; }
    .dn-filter-actions { display: inline-flex; align-items: stretch; gap: 8px; height: 42px; }
    .dn-form-control {
        box-sizing: border-box;
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        background: #f8fafc;
    }
    .dn-btn-filter, .dn-btn-reset {
        box-sizing: border-box;
        height: 42px;
        padding: 0 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .dn-btn-filter {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
        color: #fff;
        border: none;
        cursor: pointer;
    }
    .dn-btn-reset { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }
    .dn-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .dn-stat {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 18px 20px;
    }
    .dn-stat .num { font-size: 26px; font-weight: 800; line-height: 1.1; }
    .dn-stat .lbl { font-size: 12px; color: #64748b; margin-top: 4px; font-weight: 600; text-transform: uppercase; }
    
    .dn-panel {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .dn-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
    }
    .dn-panel-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dn-panel-title i {
        color: var(--primary-color);
        font-size: 16px;
    }
    .dn-status-tabs {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        max-width: 100%;
        padding: 4px;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f1f5f9;
        scrollbar-width: none;
    }
    .dn-status-tabs::-webkit-scrollbar { display: none; }
    .dn-status-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        min-height: 36px;
        padding: 8px 13px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background .2s ease, color .2s ease;
    }
    .dn-status-tab:hover {
        color: #1e293b;
        background: #fff;
    }
    .dn-status-tab.is-active {
        color: #fff !important;
        background: var(--primary-color) !important;
        box-shadow: 0 2px 6px rgba(var(--primary-rgb), .2);
    }
    .dn-status-tab.is-active:hover {
        color: #fff !important;
    }
    .dn-count-badge {
        font-size: 12px;
        font-weight: 700;
        background: #fef2f2;
        color: var(--primary-color);
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid #fee2e2;
    }

    .dn-table-wrap {
        background: #fff;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-color: #cbd5e1 transparent;
        scrollbar-width: thin;
        width: 100%;
    }
    .dn-table-wrap::-webkit-scrollbar { height: 9px; }
    .dn-table-wrap::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
    .dn-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1100px;
    }
    .dn-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px 18px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        white-space: nowrap;
    }
    .dn-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
        color: #334155;
        vertical-align: middle;
    }
    .dn-table tr:hover td { background: #fafafa; }
    .dn-table tr.dn-just-approved td,
    .dn-table tr.dn-just-approved:hover td { background: #f0fdf4; }
    .dn-table tr.dn-just-approved td:first-child { box-shadow: inset 3px 0 #10b981; }
    .dn-table tr.dn-focus-row td,
    .dn-table tr.dn-focus-row:hover td { animation: dnFocusFade 3s ease 1; background: #fdf3f3; }
    .dn-table tr.dn-focus-row td:first-child { box-shadow: inset 3px 0 #1E3A8A; }
    .dn-request-card.dn-focus-row { animation: dnFocusFade 3s ease 1; background: #fdf3f3; box-shadow: inset 3px 0 #1E3A8A; }
    @keyframes dnFocusFade { 0%, 60% { background: #f6dcdc; } 100% { background: #fdf3f3; } }
    .dn-student-info { display: flex; align-items: center; gap: 12px; }
    .dn-avatar {
        width: 36px;
        height: 36px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }
    .dn-student-meta { display: flex; flex-direction: column; }
    .dn-student-name { font-weight: 700; color: #0f172a; display: block; }
    .dn-mssv { font-size: 11px; color: #64748b; font-family: monospace; display: inline-flex; align-items: center; gap: 4px; }
    .dn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        min-width: 95px;
        text-align: center;
        box-sizing: border-box;
    }
    .dn-badge-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; min-width: 125px !important; }
    .dn-badge-approved { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; min-width: 125px !important; }
    .dn-badge-rejected { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; min-width: 125px !important; }
    .dn-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .dn-status-badge.pending { background: #fff8e6; color: #d97706; }
    .dn-status-badge.approved { background: #ecfdf5; color: #059669; }
    .dn-status-badge.rejected { background: #fef2f2; color: #dc2626; }
    
    .dn-actions { display: inline-flex; flex-direction: row; gap: 8px; justify-content: center; align-items: center; }
    
    .dn-actions form { margin: 0; width: auto; }
    .dn-btn-action {
        align-items: center;
        appearance: none;
        background: #fff;
        border: 1px solid transparent;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        cursor: pointer;
        display: inline-flex;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        transition: background .15s ease, border-color .15s ease, box-shadow .15s ease, transform .15s ease;
        white-space: nowrap;
    }
    .dn-btn-action:hover { box-shadow: 0 4px 10px rgba(15, 23, 42, .08); transform: translateY(-1px); }
    .dn-btn-action:focus-visible { outline: 3px solid rgba(var(--primary-rgb), .18); outline-offset: 2px; }
    .dn-btn-action i { font-size: 13px; }
    .dn-btn-approve { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
    .dn-btn-approve:hover { background: #d1fae5; border-color: #6ee7b7; }
    .dn-btn-reject { background: #fff7f7; border-color: #fecaca; color: #c24141; }
    .dn-btn-reject:hover { background: #fee2e2; border-color: #fca5a5; }
    .dn-btn-proof { background: #f8fafc; border-color: #cbd5e1; color: #475569; }
    .dn-btn-proof:hover { background: #f1f5f9; border-color: #94a3b8; color: #0f172a; }
    
    .dn-request-cards { display: none; }
    .dn-request-card {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px;
        background: #fff;
    }
    .dn-request-card:last-child { border-bottom: 0; }
    .dn-request-card.dn-just-approved { background: #f0fdf4; box-shadow: inset 3px 0 #10b981; }
    .dn-request-card-head { align-items: flex-start; display: flex; gap: 12px; justify-content: space-between; }
    .dn-request-card-title { color: #0f172a; font-size: 14px; font-weight: 800; margin: 0 0 3px; }
    .dn-request-card-meta { color: #64748b; font-size: 12px; line-height: 1.55; }
    .dn-request-card-grid { display: grid; gap: 10px; grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 14px; }
    .dn-request-card-item { background: #f8fafc; border-radius: 9px; padding: 9px 10px; }
    .dn-request-card-item span { color: #64748b; display: block; font-size: 10px; font-weight: 700; margin-bottom: 3px; text-transform: uppercase; }
    .dn-request-card-item strong { color: #334155; display: block; font-size: 12px; line-height: 1.45; overflow-wrap: anywhere; }
    .dn-request-card-reason { grid-column: 1 / -1; }
    .dn-request-card-reason details { margin: 0; }
    .dn-request-card-reason summary { color: var(--primary-color); cursor: pointer; font-size: 12px; font-weight: 700; list-style: none; }
    .dn-request-card-reason summary::-webkit-details-marker { display: none; }
    .dn-request-card-reason summary i { margin-right: 5px; }
    .dn-request-card-reason details p { color: #334155; font-size: 12px; line-height: 1.5; margin: 8px 0 0; overflow-wrap: anywhere; }
    .dn-request-card-actions { display: grid; gap: 8px; grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 14px; }
    .dn-request-card-actions form { margin: 0; }
    .dn-request-card-actions .dn-btn-action { min-height: 38px; }
    .dn-empty {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }
    @media (max-width: 1100px) {
        .dn-header,
        .dn-filter-card {
            border-radius: 12px;
            padding: 18px;
        }
        .dn-table-wrap { display: none; }
        .dn-request-cards { display: block; }
        .dn-request-card-actions .dn-btn-action {
            width: 100%;
            padding: 0 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 9px;
            gap: 6px;
        }
    }

    @media (max-width: 768px) {
        .dn-panel-header { padding: 16px; }
        .dn-status-tabs { width: 100%; }
        .dn-filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        .dn-filter-item,
        .dn-filter-item.search-item {
            width: 100%;
            min-width: 0;
        }
        .dn-filter-actions {
            width: 100%;
            display: flex;
        }
        .dn-btn-filter, .dn-btn-reset {
            flex: 1;
            justify-content: center;
        }
    }

    .dn-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .dn-modal-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        max-width: 480px;
        width: 90%;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        animation: dnModalShow 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes dnModalShow {
        0% { transform: scale(0.95); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    .dn-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .dn-modal-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dn-modal-close {
        background: none;
        border: none;
        font-size: 20px;
        color: #94a3b8;
        cursor: pointer;
    }
    .dn-modal-close:hover { color: #475569; }

    .dn-modal-body {
        padding: 20px;
    }

    .dn-modal-textarea {
        box-sizing: border-box;
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        background: #f8fafc;
        resize: none;
    }
    .dn-modal-textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .dn-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 20px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .dn-modal-btn {
        box-sizing: border-box;
        height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .dn-modal-btn-cancel {
        background: #ffffff;
        border-color: #cbd5e1;
        color: #475569;
    }
    .dn-modal-btn-cancel:hover { background: #f8fafc; }

    .dn-modal-btn-submit {
        background: #dc2626;
        color: #ffffff;
    }
    .dn-modal-btn-submit:hover { background: #b91c1c; }

    .dn-tab-link:hover {
        color: var(--primary-color) !important;
        opacity: 0.85;
    }
</style>

<div class="dn-page">

    {{-- Page Header --}}
    <x-center.page-header
        title="Phê duyệt đơn xin nghỉ"
        description="Tổng hợp danh sách xin nghỉ học của học viên và báo nghỉ dạy của giảng viên"
        icon="fa-envelope-open"
        action-label="Tạo đơn nghỉ"
        action-icon="fa-plus"
        action-on-click="openCreateLeaveModal()"
    />

    <div class="cfg-modal-overlay" id="createLeaveModalOverlay">
        <div class="cfg-modal-content">
            <div class="cfg-modal-header">
                <h3 class="cfg-modal-title">
                    <i class="fa fa-plus-circle" style="color: var(--primary-color, #1E3A8A);"></i>
                    <span>Tạo đơn xin nghỉ / Báo nghỉ (Chuyên viên tạo)</span>
                </h3>
                <button type="button" class="dn-modal-close" onclick="closeCreateLeaveModal()">&times;</button>
            </div>
            
            <div class="cfg-modal-body">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 13px; color: #475569; display: flex; align-items: center; gap: 10px;">
                    <i class="fa fa-info-circle" style="color: #2563eb; font-size: 16px;"></i>
                    <span>Tạo đơn trực tiếp thay cho Học viên hoặc Giảng viên trong trường hợp có yêu cầu hỗ trợ khẩn cấp.</span>
                </div>

                {{-- Segmented Tabs --}}
                <div class="cfg-tabs-wrap">
                    <button type="button" class="cfg-tab-btn active" id="tabBtnStudent" onclick="switchCreateLeaveRole('student')">
                        <i class="fa fa-user-graduate"></i>
                        <span>1. Báo nghỉ Học viên</span>
                    </button>
                    <button type="button" class="cfg-tab-btn" id="tabBtnTeacher" onclick="switchCreateLeaveRole('teacher')">
                        <i class="fa fa-chalkboard-teacher"></i>
                        <span>2. Báo nghỉ Giảng viên</span>
                    </button>
                </div>

                {{-- Section 1: Học viên --}}
                <div id="createLeaveStudentSection" class="cfg-grid-form" style="display: flex; flex-direction: column; gap: 16px;">
                    <div class="cfg-form-group">
                        <label class="cfg-label">Họ tên hoặc Mã sinh viên <span class="req">*</span></label>
                        <x-center.searchable-select
                            id="create_hv_id"
                            name="create_hv_id"
                            :options="$studentSelectOptions ?? []"
                            placeholder="-- Nhập họ tên hoặc mã SV để tìm --"
                            selected-label="-- Nhập họ tên hoặc mã SV để tìm --"
                            search-placeholder="Gõ họ tên, mã SV hoặc email để tìm..."
                        />
                    </div>

                    <div class="cfg-grid-2">
                        <div class="cfg-form-group">
                            <label class="cfg-label">Chọn Lớp học phần <span class="req">*</span></label>
                            <x-center.form-select
                                id="create_hv_lhp_id"
                                name="create_hv_lhp_id"
                                :options="[]"
                                placeholder="-- Vui lòng chọn học viên trước --"
                                selected-label="-- Vui lòng chọn học viên trước --"
                            />
                        </div>
                        <div class="cfg-form-group">
                            <label class="cfg-label">Ngày xin nghỉ <span class="req">*</span></label>
                            <x-center.form-date
                                id="create_hv_date"
                                name="create_hv_date"
                                value="{{ date('Y-m-d') }}"
                            />
                        </div>
                    </div>

                    <div class="cfg-form-group">
                        <label class="cfg-label">Lý do xin nghỉ <span class="req">*</span></label>
                        <textarea class="cfg-input" id="create_hv_reason" rows="3" placeholder="Nhập lý do xin nghỉ học..."></textarea>
                    </div>

                    <div class="cfg-form-group">
                        <label class="cfg-label">File minh chứng (nếu có)</label>
                        <x-center.form-file
                            id="create_hv_file"
                            name="create_hv_file"
                            accept=".jpg,.jpeg,.png,.gif,.pdf"
                            choose-label="Chọn tệp"
                            empty-label="Chưa chọn tệp"
                        />
                    </div>
                </div>

                {{-- Section 2: Giảng viên --}}
                <div id="createLeaveTeacherSection" class="cfg-grid-form" style="display: none; flex-direction: column; gap: 16px;">
                    <div class="cfg-form-group">
                        <label class="cfg-label">Họ tên hoặc Email Giảng viên <span class="req">*</span></label>
                        <x-center.searchable-select
                            id="create_gv_id"
                            name="create_gv_id"
                            :options="$teacherSelectOptions ?? []"
                            placeholder="-- Nhập họ tên hoặc email GV để tìm --"
                            selected-label="-- Nhập họ tên hoặc email GV để tìm --"
                            search-placeholder="Gõ họ tên hoặc email để tìm..."
                        />
                    </div>

                    <div class="cfg-grid-3" style="display: grid; grid-template-columns: 2fr 1.5fr 1fr; gap: 12px;">
                        <div class="cfg-form-group">
                            <label class="cfg-label">Lớp học phần giảng dạy <span class="req">*</span></label>
                            <x-center.form-select
                                id="create_gv_lhp_id"
                                name="create_gv_lhp_id"
                                :options="[]"
                                placeholder="-- Vui lòng chọn giảng viên trước --"
                                selected-label="-- Vui lòng chọn giảng viên trước --"
                            />
                        </div>
                        <div class="cfg-form-group">
                            <label class="cfg-label">Ngày báo nghỉ <span class="req">*</span></label>
                            <x-center.form-date
                                id="create_gv_date"
                                name="create_gv_date"
                                value="{{ date('Y-m-d') }}"
                            />
                        </div>
                        <div class="cfg-form-group">
                            <label class="cfg-label">Số tiết nghỉ</label>
                            <input type="number" class="cfg-input" id="create_gv_periods" value="2" min="1" max="10">
                        </div>
                    </div>

                    <div class="cfg-form-group">
                        <label class="cfg-label">Lý do báo nghỉ <span class="req">*</span></label>
                        <textarea class="cfg-input" id="create_gv_reason" rows="3" placeholder="Nhập lý do báo nghỉ dạy..."></textarea>
                    </div>

                    <div class="cfg-form-group">
                        <label class="cfg-label">File minh chứng (nếu có)</label>
                        <x-center.form-file
                            id="create_gv_file"
                            name="create_gv_file"
                            accept="*/*"
                            choose-label="Chọn tệp"
                            empty-label="Chưa chọn tệp"
                        />
                    </div>
                </div>
            </div>

            <div class="cfg-modal-footer">
                <button type="button" class="cfg-btn-cancel" onclick="closeCreateLeaveModal()">Hủy bỏ</button>
                <button type="button" class="cfg-btn-submit" id="btnSaveLeaveModal" onclick="submitCreateLeaveModalFE()">
                    <i class="fa fa-save"></i>
                    <span>Lưu đơn nghỉ</span>
                </button>
            </div>
        </div>
    </div>

    <style>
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
            max-width: 720px;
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
            display: none !important;
        }
        .cfg-modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fafafa;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
        .cfg-modal-title {
            margin: 0;
            font-size: 16.5px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cfg-modal-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .cfg-modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            background: #fafafa;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        .cfg-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .cfg-label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }
        .cfg-label .req {
            color: #ef4444;
            margin-left: 2px;
        }
        .cfg-input, .cfg-select {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        textarea.cfg-input {
            height: auto;
            padding: 10px 14px;
        }
        .cfg-input:focus, .cfg-select:focus {
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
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
            gap: 5px;
        }
        .cfg-tabs-wrap {
            background: #ffffff;
            border-radius: 12px;
            padding: 6px;
            border: 1px solid #e2e8f0;
            display: flex;
            gap: 6px;
        }
        .cfg-tab-btn {
            flex: 1;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: #64748b;
            font-size: 13.5px;
            font-weight: 700;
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
            border-color: #fecaca;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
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
        }
        .cfg-btn-cancel:hover {
            background: #f8fafc !important;
            color: #1e293b !important;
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
        .cfg-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .cfg-search-select-wrap {
            position: relative;
            width: 100%;
        }
        .cfg-search-select-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 42px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            cursor: pointer;
            font-size: 13.5px;
            text-align: left;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }
        .cfg-search-select-btn:focus, .cfg-search-select-btn.active {
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
        }
        .cfg-search-select-btn.is-invalid {
            border-color: #ef4444 !important;
            background-color: #fff5f5 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
        }
        .cfg-search-select-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.18);
            z-index: 1000;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            animation: cfgSelectShow 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes cfgSelectShow {
            0% { opacity: 0; transform: translateY(-6px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .cfg-search-box-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .cfg-search-box-wrap .search-icon {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            font-size: 13px;
        }
        .cfg-search-input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            transition: all 0.2s ease;
        }
        .cfg-search-input:focus {
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        .cfg-search-options-list {
            max-height: 210px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 2px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .cfg-search-options-list::-webkit-scrollbar {
            width: 6px;
        }
        .cfg-search-options-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        .cfg-search-option {
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #334155;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .cfg-search-option:hover, .cfg-search-option.selected {
            background: #eff6ff;
            color: #1d4ed8;
        }
        .cfg-search-option .code {
            font-weight: 800;
            color: #0f172a;
        }
        .cfg-search-option:hover .code, .cfg-search-option.selected .code {
            color: #1d4ed8;
        }
        .cfg-search-option .sep {
            color: #94a3b8;
        }
        .cfg-search-option .name {
            font-weight: 500;
        }
        .cfg-search-option .meta {
            font-size: 11.5px;
            color: #64748b;
            margin-left: auto;
        }
        .cfg-search-no-result {
            padding: 12px;
            text-align: center;
            font-size: 12.5px;
            color: #94a3b8;
            font-style: italic;
        }
    </style>

    @if(session('flash_error'))
        <div role="alert" style="margin-bottom:16px;padding:12px 16px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;font-size:13px;">{{ session('flash_error') }}</div>
    @endif

    @if(session('flash_message'))
        @php
            $msg = session('flash_message');
            $approvalUrl = session('don_nghi_approval_url');
            $isReject = str_contains(strtolower($msg), 'từ chối') || str_contains(strtolower($msg), 'không');
            $title = $isReject ? 'Đã từ chối đơn nghỉ!' : 'Đã phê duyệt thành công!';
            $icon = $isReject ? 'fa-times-circle' : 'fa-check-circle';
            $iconColor = $isReject ? '#ef4444' : '#10b981';
            $iconBg = $isReject ? '#fef2f2' : '#ecfdf5';
            $btnBg = $isReject ? '#ef4444' : '#10b981';
            
            if (!$isReject) {
                $detail = 'Hệ thống đã ghi nhận việc phê duyệt đơn xin nghỉ phép này thành công.';
            } else {
                $detail = 'Yêu cầu nghỉ phép đã bị từ chối và phản hồi lại cho người gửi.';
            }
        @endphp
        <div class="dn-modal-overlay" id="dnAlertModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:99999;">
            <div class="dn-modal-card" style="background:#fff;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);max-width:400px;width:90%;text-align:center;padding:32px 24px;border:1px solid #e2e8f0;animation:dnPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);">
                <div style="width:64px;height:64px;background:{{ $iconBg }};color:{{ $iconColor }};border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;">
                    <i class="fa {{ $icon }}"></i>
                </div>
                <h3 style="margin:0 0 10px;font-size:18px;font-weight:800;color:#0f172a;">{{ $title }}</h3>
                <p style="margin:0 0 24px;font-size:13.5px;color:#64748b;line-height:1.5;">
                    {{ $detail }}
                </p>
                <button type="button" @if($approvalUrl) data-approval-url="{{ $approvalUrl }}" onclick="window.location.assign(this.dataset.approvalUrl)" @else onclick="document.getElementById('dnAlertModal').remove()" @endif style="box-sizing:border-box;width:100%;height:42px;border:none;border-radius:10px;background:{{ $btnBg }};color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all 0.2s;">{{ $approvalUrl ? 'OK, xem đơn đã duyệt' : 'Xác nhận' }}</button>
            </div>
        </div>
        <style>
        @keyframes dnPop {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        </style>
    @endif

    @php
        $statCards = [
            [
                'count' => $stats['tong'] ?? 0,
                'label' => 'Tổng đơn nghỉ',
                'icon' => 'fa-envelope-open-text',
                'type' => 'primary',
            ],
            [
                'count' => $stats[$status_pending] ?? 0,
                'label' => $status_labels[$status_pending] ?? 'Chờ phê duyệt',
                'icon' => 'fa-clock',
                'type' => 'warning',
            ],
            [
                'count' => $stats[$status_approved] ?? 0,
                'label' => $status_labels[$status_approved] ?? 'Phê duyệt',
                'icon' => 'fa-check-circle',
                'type' => 'success',
            ],
            [
                'count' => $stats[$status_rejected] ?? 0,
                'label' => $status_labels[$status_rejected] ?? 'Không phê duyệt',
                'icon' => 'fa-times-circle',
                'type' => 'danger',
            ],
        ];
    @endphp
    <div id="donNghiStatsContainer">
        <x-center.stat-cards :items="$statCards" />
    </div>

    {{-- Filter Bar --}}
    <x-center.filter-bar
        id="donNghiFilterForm"
        :action="route('ad.center.donnghi.index')"
        title="Bộ lọc đơn xin nghỉ"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Nhập tên hoặc MSSV/Email..."
        :reset-url="route('ad.center.donnghi.index')"
    >
        <x-slot:fields>
            @php
                $roleOptions = [
                    ['value' => 'student', 'label' => 'Học viên', 'title' => 'Học viên', 'attributes' => []],
                    ['value' => 'teacher', 'label' => 'Giảng viên', 'title' => 'Giảng viên', 'attributes' => []]
                ];
                $selectedRoleLabel = '-- Tất cả đối tượng --';
                if (($filters['role'] ?? '') === 'student') $selectedRoleLabel = 'Học viên';
                if (($filters['role'] ?? '') === 'teacher') $selectedRoleLabel = 'Giảng viên';

                $classOptions = [];
                $selectedClassLabel = '-- Tất cả lớp học --';
                foreach($classes as $class) {
                    $classVal = (string)$class->id;
                    $classLabel = $class->ten_lop;
                    $isSelected = (string)($filters['center_lhp_id'] ?? '') === $classVal;
                    if ($isSelected) {
                        $selectedClassLabel = $classLabel;
                    }
                    $classOptions[] = [
                        'value' => $classVal,
                        'label' => $classLabel,
                        'title' => $classLabel,
                        'attributes' => []
                    ];
                }
            @endphp
            <div>
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date id="tu_ngay" name="tu_ngay" value="{{ $filters['tu_ngay'] ?? '' }}" />
            </div>
            <div>
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date id="den_ngay" name="den_ngay" value="{{ $filters['den_ngay'] ?? '' }}" />
            </div>
            <x-center.form-select
                id="role"
                name="role"
                label="Đối tượng"
                :options="$roleOptions"
                :selected="$filters['role'] ?? ''"
                :selected-label="$selectedRoleLabel"
                placeholder="-- Tất cả đối tượng --"
            />
            <input type="hidden" name="trang_thai" value="{{ $filters['trang_thai'] ?? '' }}">
            <x-center.form-select
                id="center_lhp_id"
                name="center_lhp_id"
                label="Lớp học"
                :options="$classOptions"
                :selected="$filters['center_lhp_id'] ?? ''"
                :selected-label="$selectedClassLabel"
                placeholder="-- Tất cả lớp học --"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div id="donNghiListContainer">
        @php
            $tabQuery = request()->query();
            unset($tabQuery['trang_thai'], $tabQuery['tt'], $tabQuery['page'], $tabQuery['just_approved'], $tabQuery['focus']);
            $justApproved = request()->query('just_approved');
            $focusKey = request()->query('focus');
            $statusTabs = [
                '' => 'Tất cả',
                $status_pending => 'Chờ duyệt',
                $status_approved => 'Đã duyệt',
                $status_rejected => 'Không duyệt',
            ];
        @endphp
        {{-- Main Panel --}}
        <div class="dn-panel">
        <div class="dn-panel-header">
            <div class="dn-panel-title">
                <i class="fa fa-list-ul"></i>
                <span>Danh sách đơn xin nghỉ{{ ($filters['role'] ?? '') === 'teacher' ? ' · Giảng viên' : (($filters['role'] ?? '') === 'student' ? ' · Học viên' : '') }}</span>
            </div>
            <nav class="dn-status-tabs" aria-label="Lọc đơn theo trạng thái">
                @foreach($statusTabs as $status => $label)
                    @php
                        $isActive = ($filters['trang_thai'] ?? '') === $status;
                        $tabUrl = route('ad.center.donnghi.index', $status === '' ? $tabQuery : array_merge($tabQuery, ['trang_thai' => $status]));
                    @endphp
                    <a href="{{ $tabUrl }}" class="dn-status-tab{{ $isActive ? ' is-active' : '' }}" @if($isActive) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
        @if($requests->isEmpty())
            <div class="dn-empty">
                <i class="fa fa-envelope-open-o" style="font-size:48px;display:block;margin-bottom:12px;color:var(--primary-color);opacity:.4"></i>
                <div style="font-size:16px;font-weight:700;color:#334155">Không tìm thấy đơn xin nghỉ nào phù hợp</div>
                <p style="font-size:13px;margin-top:4px">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm để xem các đơn khác.</p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="dn-table-wrap">
                <table class="dn-table">
                    <thead>
                        <tr>
                            <th style="width: 160px; min-width: 160px">Thời gian gửi</th>
                            <th style="width: 110px; min-width: 110px">Đối tượng</th>
                            <th>Học viên / Giảng viên</th>
                            <th>Tên lớp & Ngày nghỉ</th>
                            <th style="width: 140px; text-align: center">Đúng quy định</th>
                            <th style="width: 140px; text-align: center">Nghỉ có phép</th>
                            <th style="width: 140px; text-align: center">Nghỉ không phép</th>
                            <th style="min-width: 250px">Lý do</th>
                            <th style="width: 110px; text-align: center">Minh chứng</th>
                            <th style="width: 140px; text-align: center">Trạng thái</th>
                            <th style="width: 120px; text-align: center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($requests as $item)
                        <tr @if($justApproved === ($item->role . ':' . $item->id)) class="dn-just-approved" @elseif($focusKey === ($item->role . ':' . $item->id)) class="dn-focus-row" @endif>
                            <td>
                                <div style="white-space: nowrap !important; font-size: 13px; color: #475569; font-weight: 500; display: inline-flex; align-items: center; gap: 6px">
                                    <i class="fa fa-calendar-day" style="color: #94a3b8"></i>
                                    <span>{{ $item->created_at_display }}</span>
                                </div>
                            </td>
                            <td>
                                @if($item->role === 'teacher')
                                    <span class="dn-badge" style="background:#ecfdf5;color:#047857;border:1px solid #bbf7d0">Giảng viên</span>
                                @else
                                    <span class="dn-badge" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe">Học viên</span>
                                @endif
                            </td>
                            <td>
                                <div class="dn-student-info">
                                    <div class="dn-avatar">{{ mb_substr($item->ho_ten_sv ?? 'H', 0, 1) }}</div>
                                    <div class="dn-student-meta">
                                        <span class="dn-student-name">{{ $item->ho_ten_sv }}</span>
                                        @if(!empty($item->email))
                                            <span class="dn-mssv" style="white-space: nowrap !important;"><i class="fa fa-envelope-o"></i> {{ $item->email }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #334155">{!! nl2br(e($item->ten_lop)) !!}</div>
                                @if($item->ngay_nghi)
                                    <div style="font-size:12px;color:#64748b;margin-top:4px;white-space:nowrap !important;">
                                        <i class="fa fa-calendar"></i> Nghỉ ngày: {{ \Carbon\Carbon::parse($item->ngay_nghi)->format('d/m/Y') }}
                                        @if($item->role === 'teacher' && $item->so_tiet_nghi)
                                            ({{ $item->so_tiet_nghi }} tiết)
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                @if($item->so_buoi_khong_phep > 0)
                                    <span style="color: #dc2626; font-weight: 600; font-size: 13.5px">Ngoài quy định: {{ $item->so_buoi_khong_phep }} buổi</span>
                                @else
                                    <span style="color: #059669; font-weight: 600; font-size: 13.5px">Trong quy định: {{ $item->so_buoi_co_phep }} buổi</span>
                                @endif
                            </td>
                            <td style="text-align: center">
                                <span style="font-size: 13.5px; color: #334155; font-weight: 500">
                                    {{ $item->so_buoi_co_phep }}
                                </span>
                            </td>
                            <td style="text-align: center">
                                <span style="font-size: 13.5px; color: #334155; font-weight: 500">
                                    {{ $item->so_buoi_khong_phep }}
                                </span>
                            </td>
                            <td>
                                @if(!empty($item->ly_do))
                                    <span style="color: #334155; font-size: 13px; line-height: 1.45; display: block; max-width: 320px">{{ $item->ly_do }}</span>
                                @else
                                    <span style="font-size: 12.5px; color: #94a3b8; font-style: italic">Không có lý do</span>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                @if(!empty($item->evidence_url))
                                    <a href="{{ $item->evidence_url }}" target="_blank" style="color: #2563eb; font-weight: 600; font-size: 12.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; padding: 5px 10px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; white-space: nowrap; transition: all 0.2s ease;" onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                                        <i class="fa fa-paperclip"></i>
                                        <span>Xem minh chứng</span>
                                    </a>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px">—</span>
                                @endif
                            </td>
                            <td style="text-align: center">
                                @if($item->is_pending)
                                    <span class="dn-badge dn-badge-pending">{{ $item->status_label }}</span>
                                @elseif($item->is_approved)
                                    <span class="dn-badge dn-badge-approved">{{ $item->status_label }}</span>
                                @else
                                    <span class="dn-badge dn-badge-rejected">{{ $item->status_label }}</span>
                                @endif
                            </td>
                            <td style="text-align: center; white-space: nowrap">
                                @if($item->is_pending)
                                    <div class="dn-actions">
                                        @if($item->role === 'teacher')
                                            <form action="/admincp/center/don-nghi-gv/{{ $item->id }}/duyet" method="POST" style="display: inline-block;">
                                                @csrf
                                                <input type="hidden" name="from_leave_list" value="1">
                                                <button type="submit" class="dn-btn-action dn-btn-approve" title="Phê duyệt">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="/admincp/center/don-nghi-gv/{{ $item->id }}/tu-choi" method="POST" style="display: inline-block;">
                                                @csrf
                                                <button type="submit" class="dn-btn-action dn-btn-reject" title="Không phê duyệt">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="/admincp/center/don-nghi/{{ $item->id }}/duyet" method="POST" style="display: inline-block;">
                                                @csrf
                                                <input type="hidden" name="from_leave_list" value="1">
                                                <input type="hidden" name="action" value="{{ $action_approve }}">
                                                <input type="hidden" name="role" value="{{ $item->role ?? 'student' }}">
                                                <button type="submit" class="dn-btn-action dn-btn-approve" title="Phê duyệt">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                            <button type="button" class="dn-btn-action dn-btn-reject" onclick="openRejectModal({{ $item->id }}, '{{ addslashes($item->ho_ten_sv) }}', '{{ $item->role ?? 'student' }}')" title="Không phê duyệt">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <span style="color: #94a3b8; font-size: 12px">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="dn-request-cards">
                @foreach($requests as $item)
                <article class="dn-request-card{{ $justApproved === ($item->role . ':' . $item->id) ? ' dn-just-approved' : '' }}{{ $focusKey === ($item->role . ':' . $item->id) ? ' dn-focus-row' : '' }}">
                    <div class="dn-request-card-head">
                        <div>
                            <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px">
                                @if($item->role === 'teacher')
                                    <span class="dn-badge" style="background:#ecfdf5;color:#047857;padding:2px 8px;font-size:10px;border-radius:4px;min-width:auto">Giảng viên</span>
                                @else
                                    <span class="dn-badge" style="background:#eff6ff;color:#1d4ed8;padding:2px 8px;font-size:10px;border-radius:4px;min-width:auto">Học viên</span>
                                @endif
                                <h4 class="dn-request-card-title" style="margin:0">{{ $item->ho_ten_sv }}</h4>
                            </div>
                            <div class="dn-request-card-meta" style="white-space: nowrap !important; overflow: hidden; text-overflow: ellipsis;">{{ $item->email }} · {{ $item->created_at_display }}</div>
                        </div>
                    </div>
                    <div class="dn-request-card-grid">
                        <div class="dn-request-card-item">
                            <span>Lớp học</span>
                            <strong>
                                {{ $item->ten_lop }}
                                @if($item->ngay_nghi)
                                    <div style="font-size:11px;color:#64748b;font-weight:normal;margin-top:2px">
                                        Nghỉ ngày: {{ \Carbon\Carbon::parse($item->ngay_nghi)->format('d/m/Y') }}
                                        @if($item->role === 'teacher' && $item->so_tiet_nghi)
                                            ({{ $item->so_tiet_nghi }} tiết)
                                        @endif
                                    </div>
                                @endif
                            </strong>
                        </div>
                        <div class="dn-request-card-item">
                            <span>Quy định</span>
                            @if($item->so_buoi_khong_phep > 0)
                                <strong style="color:#dc2626">Ngoài quy định: {{ $item->so_buoi_khong_phep }} buổi</strong>
                            @else
                                <strong style="color:#059669">Trong quy định: {{ $item->so_buoi_co_phep }} buổi</strong>
                            @endif
                        </div>
                        <div class="dn-request-card-item"><span>Nghỉ có phép</span><strong>{{ $item->so_buoi_co_phep }} buổi</strong></div>
                        <div class="dn-request-card-item"><span>Nghỉ không phép</span><strong>{{ $item->so_buoi_khong_phep }} buổi</strong></div>
                        <div class="dn-request-card-item dn-request-card-reason">
                            <span>Lý do</span>
                            <details>
                                <summary><i class="fa fa-align-left"></i> Xem chi tiết lý do</summary>
                                <p style="margin-top: 8px;">{{ $item->ly_do ?: 'Không có lý do' }}</p>
                            </details>
                        </div>
                    </div>
                    <div style="margin-top: 12px; display: flex; align-items: center; justify-content: space-between; border-top: 1px dashed #e2e8f0; padding-top: 12px; margin-bottom: 4px;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Trạng thái đơn:</span>
                        @if($item->is_pending)
                            <span class="dn-badge dn-badge-pending" style="margin: 0; min-width: 90px; text-align: center; font-size: 11px; padding: 4px 10px;">{{ $item->status_label }}</span>
                        @elseif($item->is_approved)
                            <span class="dn-badge dn-badge-approved" style="margin: 0; min-width: 90px; text-align: center; font-size: 11px; padding: 4px 10px;">{{ $item->status_label }}</span>
                        @else
                            <span class="dn-badge dn-badge-rejected" style="margin: 0; min-width: 90px; text-align: center; font-size: 11px; padding: 4px 10px;">{{ $item->status_label }}</span>
                        @endif
                    </div>
                    @if($item->is_pending)
                    <div class="dn-request-card-actions">
                        @if($item->role === 'teacher')
                            <form action="/admincp/center/don-nghi-gv/{{ $item->id }}/duyet" method="POST">
                                @csrf
                                <input type="hidden" name="from_leave_list" value="1">
                                <button type="submit" class="dn-btn-action dn-btn-approve" style="width: 100%;"><i class="fa fa-check"></i> Phê duyệt</button>
                            </form>
                            <form action="/admincp/center/don-nghi-gv/{{ $item->id }}/tu-choi" method="POST">
                                @csrf
                                <button type="submit" class="dn-btn-action dn-btn-reject" style="width: 100%;"><i class="fa fa-times"></i> Từ chối</button>
                            </form>
                        @else
                            <form action="/admincp/center/don-nghi/{{ $item->id }}/duyet" method="POST">
                                @csrf
                                <input type="hidden" name="from_leave_list" value="1">
                                <input type="hidden" name="action" value="{{ $action_approve }}">
                                <input type="hidden" name="role" value="{{ $item->role ?? 'student' }}">
                                <button type="submit" class="dn-btn-action dn-btn-approve" style="width: 100%;"><i class="fa fa-check"></i> Phê duyệt</button>
                            </form>
                            <button type="button" class="dn-btn-action dn-btn-reject" onclick="openRejectModal({{ $item->id }}, '{{ addslashes($item->ho_ten_sv) }}', '{{ $item->role ?? 'student' }}')" style="width: 100%;">
                                <i class="fa fa-times"></i>
                                <span>Không phê duyệt</span>
                            </button>
                        @endif
                    </div>
                    @endif
                </article>
                @endforeach
            </div>

        @endif
        </div>

        @if(!$requests->isEmpty())
            @include('center.partials.center_pagination', ['paginator' => $requests, 'itemLabel' => 'đơn xin nghỉ'])
        @endif
    </div>
</div>

<div id="donNghiRejectModal" class="dn-modal-overlay" style="display: none;">
    <div class="dn-modal-card">
        <div class="dn-modal-header">
            <div class="dn-modal-title">
                <i class="fa fa-exclamation-triangle" style="color: #dc2626"></i>
                <span>Không phê duyệt đơn xin nghỉ</span>
            </div>
            <button type="button" class="dn-modal-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <form id="donNghiRejectForm" method="POST" action="">
            @csrf
            <input type="hidden" name="action" value="{{ $action_reject }}">
            <input type="hidden" name="role" id="rejectStudentRole" value="student">
            <div class="dn-modal-body">
                <p style="font-size: 13.5px; color: #475569; margin-bottom: 14px; line-height: 1.5">
                    Bạn đang từ chối đơn xin nghỉ của học viên <strong id="rejectStudentName" style="color: #0f172a"></strong>. Vui lòng nhập lý do không phê duyệt bên dưới:
                </p>
                <div style="margin-bottom: 6px">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: 0.4px">
                        Lý do từ chối <span style="color: #dc2626">*</span>
                    </label>
                    <textarea
                        name="ghi_chu_duyet"
                        id="rejectReasonInput"
                        rows="3"
                        class="dn-modal-textarea"
                        placeholder="Nhập lý do không phê duyệt đơn xin nghỉ học này..."
                        required
                    ></textarea>
                </div>
            </div>
            <div class="dn-modal-footer">
                <button type="button" class="dn-modal-btn dn-modal-btn-cancel" onclick="closeRejectModal()">Hủy bỏ</button>
                <button type="submit" class="dn-modal-btn dn-modal-btn-submit">
                    <i class="fa fa-times"></i>
                    <span>Xác nhận từ chối</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal(id, studentName, role = 'student') {
    const form = document.getElementById('donNghiRejectForm');
    const nameEl = document.getElementById('rejectStudentName');
    const inputEl = document.getElementById('rejectReasonInput');
    const modal = document.getElementById('donNghiRejectModal');
    const roleEl = document.getElementById('rejectStudentRole');

    if (form && modal) {
        form.action = '/admincp/center/don-nghi/' + id + '/duyet';
        if (roleEl) roleEl.value = role || 'student';
        if (nameEl) nameEl.textContent = studentName || '';
        if (inputEl) inputEl.value = '';
        modal.style.display = 'flex';
        setTimeout(() => { if (inputEl) inputEl.focus(); }, 100);
    }
}

function closeRejectModal() {
    const modal = document.getElementById('donNghiRejectModal');

    if (modal) modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('donNghiFilterForm');
    if (!filterForm) return;

    const listContainer = document.getElementById('donNghiListContainer');
    let latestRequestId = 0;
    
    function loadLeaveRequests(url, updateHistory = true) {
        const requestId = ++latestRequestId;
        if (listContainer) {
            listContainer.style.opacity = '0.5';
            listContainer.style.pointerEvents = 'none';
        }
        const statsContainer = document.getElementById('donNghiStatsContainer');
        if (statsContainer) {
            statsContainer.style.opacity = '0.5';
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.text();
        })
        .then(html => {
            if (requestId !== latestRequestId) return;
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newList = doc.getElementById('donNghiListContainer');
            if (!newList || !listContainer) throw new Error('Không tìm thấy danh sách đơn nghỉ');

            const newStats = doc.getElementById('donNghiStatsContainer');
            if (newStats && statsContainer) {
                statsContainer.innerHTML = newStats.innerHTML;
            }

            listContainer.innerHTML = newList.innerHTML;

            const statusSelect = filterForm.querySelector('[name="trang_thai"]');
            if (statusSelect) {
                statusSelect.value = new URL(url, window.location.href).searchParams.get('trang_thai') || '';
            }

            if (updateHistory) history.pushState(null, '', url);
        })
        .catch(err => {
            if (requestId !== latestRequestId) return;
            console.error('Lỗi khi tải dữ liệu qua Ajax:', err);
            window.location.href = url;
        })
        .finally(() => {
            if (requestId !== latestRequestId) return;
            if (listContainer) {
                listContainer.style.opacity = '1';
                listContainer.style.pointerEvents = 'auto';
            }
            if (statsContainer) {
                statsContainer.style.opacity = '1';
            }
        });
    }

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(filterForm);
        const params = new URLSearchParams();
        
        for (const [key, val] of formData.entries()) {
            if (val !== '') {
                params.append(key, val);
            }
        }
        
        const actionUrl = filterForm.getAttribute('action') || window.location.pathname;
        const newUrl = actionUrl + '?' + params.toString();
        
        loadLeaveRequests(newUrl);
    });

    document.addEventListener('click', function(e) {
        const statusTab = e.target.closest('#donNghiListContainer .dn-status-tab');
        if (statusTab) {
            e.preventDefault();
            if (!statusTab.classList.contains('is-active')) {
                loadLeaveRequests(statusTab.href);
            }
            return;
        }

        const paginationLink = e.target.closest('#donNghiListContainer .center-pagination a');
        if (paginationLink) {
            e.preventDefault();
            const url = paginationLink.getAttribute('href');
            if (url && url !== '#') {
                loadLeaveRequests(url);
            }
        }
        
        const resetLink = e.target.closest('#donNghiFilterForm .center-filter-btn-reset');
        if (resetLink) {
            e.preventDefault();
            const url = resetLink.getAttribute('href');
            if (url) {
                filterForm.reset();
                document.querySelectorAll('#donNghiFilterForm [data-center-form-select]').forEach(picker => {
                    const select = picker.querySelector('select');
                    if (select) {
                        select.selectedIndex = 0;
                        select.dispatchEvent(new Event('change', {bubbles: true}));
                    }
                });
                loadLeaveRequests(url);
            }
        }
    });

    window.addEventListener('popstate', function() {
        loadLeaveRequests(window.location.href, false);
    });

    window.reloadLeaveClassOptions = function(role) {
        if (role === 'student') {
            const masv = document.getElementById('create_hv_id')?.value.trim();
            const date = document.getElementById('create_hv_date')?.value.trim();
            const lhpSelect = document.getElementById('create_hv_lhp_id');
            if (!lhpSelect) return;

            lhpSelect.innerHTML = '';
            if (!masv) {
                lhpSelect.innerHTML = '<option value="">-- Vui lòng chọn học viên trước --</option>';
                if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                return;
            }

            lhpSelect.innerHTML = '<option value="">Đang tải danh sách lớp...</option>';
            if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);

            let url = '/admincp/center/don-nghi/lop-hoc?role=student&id=' + encodeURIComponent(masv);
            if (date) {
                url += '&date=' + encodeURIComponent(date);
            }

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    lhpSelect.innerHTML = '';
                    if (data.success && data.classes && data.classes.length > 0) {
                        lhpSelect.innerHTML = '<option value="">-- Chọn lớp học phần --</option>';
                        data.classes.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.text;
                            lhpSelect.appendChild(opt);
                        });
                    } else {
                        const dateFmt = date ? (' ngày ' + date.split('-').reverse().join('/')) : '';
                        lhpSelect.innerHTML = `<option value="">-- Không có lịch học${dateFmt} --</option>`;
                    }
                    if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                })
                .catch(() => {
                    lhpSelect.innerHTML = '<option value="">-- Lỗi khi tải danh sách lớp --</option>';
                    if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                });
        } else {
            const gvId = document.getElementById('create_gv_id')?.value.trim();
            const date = document.getElementById('create_gv_date')?.value.trim();
            const lhpSelect = document.getElementById('create_gv_lhp_id');
            if (!lhpSelect) return;

            lhpSelect.innerHTML = '';
            if (!gvId) {
                lhpSelect.innerHTML = '<option value="">-- Vui lòng chọn giảng viên trước --</option>';
                if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                return;
            }

            lhpSelect.innerHTML = '<option value="">Đang tải danh sách lớp...</option>';
            if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);

            let url = '/admincp/center/don-nghi/lop-hoc?role=teacher&id=' + encodeURIComponent(gvId);
            if (date) {
                url += '&date=' + encodeURIComponent(date);
            }

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    lhpSelect.innerHTML = '';
                    if (data.success && data.classes && data.classes.length > 0) {
                        lhpSelect.innerHTML = '<option value="">-- Chọn lớp học --</option>';
                        data.classes.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.text;
                            lhpSelect.appendChild(opt);
                        });
                    } else {
                        const dateFmt = date ? (' ngày ' + date.split('-').reverse().join('/')) : '';
                        lhpSelect.innerHTML = `<option value="">-- Không có lịch dạy${dateFmt} --</option>`;
                    }
                    if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                })
                .catch(() => {
                    lhpSelect.innerHTML = '<option value="">-- Lỗi khi tải danh sách lớp --</option>';
                    if (window.CenterFormSelect) window.CenterFormSelect.sync(lhpSelect);
                });
        }
    };

    ['create_hv_id', 'create_hv_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', () => reloadLeaveClassOptions('student'));
        }
    });

    ['create_gv_id', 'create_gv_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', () => reloadLeaveClassOptions('teacher'));
        }
    });
});

let currentCreateRole = 'student';

window.openCreateLeaveModal = function() {
    const modal = document.getElementById('createLeaveModalOverlay');
    if (modal) {
        modal.style.display = 'flex';
        clearCreateLeaveErrors();
    }
};

window.closeCreateLeaveModal = function() {
    const modal = document.getElementById('createLeaveModalOverlay');
    if (modal) {
        modal.style.display = 'none';
        clearCreateLeaveErrors();
    }
};

window.switchCreateLeaveRole = function(role) {
    currentCreateRole = role;
    const btnStudent = document.getElementById('tabBtnStudent');
    const btnTeacher = document.getElementById('tabBtnTeacher');
    const secStudent = document.getElementById('createLeaveStudentSection');
    const secTeacher = document.getElementById('createLeaveTeacherSection');

    clearCreateLeaveErrors();

    if (role === 'teacher') {
        btnStudent.classList.remove('active');
        btnTeacher.classList.add('active');
        secStudent.style.display = 'none';
        secTeacher.style.display = 'flex';
    } else {
        btnTeacher.classList.remove('active');
        btnStudent.classList.add('active');
        secTeacher.style.display = 'none';
        secStudent.style.display = 'flex';
    }
};

function clearCreateLeaveErrors() {
    document.querySelectorAll('#createLeaveModalOverlay .is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('#createLeaveModalOverlay .cfg-error-text').forEach(el => {
        el.remove();
    });
    document.querySelectorAll('#createLeaveModalOverlay .is-open').forEach(el => {
        el.classList.remove('is-open', 'is-open-up');
        const menu = el.querySelector('.center-ss__menu, .center-form-select__menu');
        if (menu) menu.hidden = true;
    });
}

function markFieldError(elementId, message) {
    const el = document.getElementById(elementId);
    if (!el) return;

    let targetEl = el;
    let parentEl = el.closest('.cfg-form-group') || el.parentNode;

    if (el.closest('.center-ss')) {
        const btn = el.closest('.center-ss').querySelector('.center-ss__button');
        if (btn) targetEl = btn;
    } else if (el.closest('.center-form-select')) {
        const btn = el.closest('.center-form-select').querySelector('.center-form-select__button');
        if (btn) targetEl = btn;
    } else if (document.getElementById(elementId + '_visible')) {
        targetEl = document.getElementById(elementId + '_visible');
    }

    targetEl.classList.add('is-invalid');

    const err = document.createElement('div');
    err.className = 'cfg-error-text';
    err.innerHTML = '<i class="fa fa-exclamation-circle"></i> <span>' + message + '</span>';
    parentEl.appendChild(err);
}

window.toggleSearchSelect = function(wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    const menu = wrap.querySelector('.cfg-search-select-menu');
    const btn = wrap.querySelector('.cfg-search-select-btn');
    const searchInput = wrap.querySelector('.cfg-search-input');

    document.querySelectorAll('.cfg-search-select-menu').forEach(m => {
        if (m !== menu) m.style.display = 'none';
    });
    document.querySelectorAll('.cfg-search-select-btn').forEach(b => {
        if (b !== btn) b.classList.remove('active');
    });

    if (menu.style.display === 'none' || !menu.style.display) {
        menu.style.display = 'flex';
        btn.classList.add('active');
        if (searchInput) {
            searchInput.value = '';
            filterSearchSelect(wrapId, '');
            setTimeout(() => searchInput.focus(), 50);
        }
    } else {
        menu.style.display = 'none';
        btn.classList.remove('active');
    }
};

window.filterSearchSelect = function(wrapId, keyword) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    const options = wrap.querySelectorAll('.cfg-search-option');
    const listWrap = wrap.querySelector('.cfg-search-options-list');
    const normKey = keyword.toLowerCase().trim();
    let count = 0;

    options.forEach(opt => {
        const text = opt.textContent.toLowerCase();
        const val = (opt.getAttribute('data-value') || '').toLowerCase();
        if (!normKey || text.includes(normKey) || val.includes(normKey)) {
            opt.style.display = 'flex';
            count++;
        } else {
            opt.style.display = 'none';
        }
    });

    let noRes = listWrap.querySelector('.cfg-search-no-result');
    if (count === 0) {
        if (!noRes) {
            noRes = document.createElement('div');
            noRes.className = 'cfg-search-no-result';
            noRes.textContent = 'Không tìm thấy kết quả phù hợp';
            listWrap.appendChild(noRes);
        }
        noRes.style.display = 'block';
    } else if (noRes) {
        noRes.style.display = 'none';
    }
};

window.selectSearchOption = function(wrapId, value, labelText) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    const hiddenInput = wrap.querySelector('input[type="hidden"]');
    const btn = wrap.querySelector('.cfg-search-select-btn');
    const btnText = btn ? btn.querySelector('.btn-text') : null;
    const menu = wrap.querySelector('.cfg-search-select-menu');

    if (hiddenInput) hiddenInput.value = value;
    if (btnText) {
        btnText.textContent = labelText;
        btnText.style.color = '#0f172a';
        btnText.style.fontWeight = '600';
    }

    if (btn) {
        btn.classList.remove('is-invalid');
        btn.classList.remove('active');
    }
    
    // Remove error text if any under parent
    const errText = wrap.parentNode.querySelector('.cfg-error-text');
    if (errText) errText.remove();

    // Mark selected option
    wrap.querySelectorAll('.cfg-search-option').forEach(opt => {
        if (opt.getAttribute('data-value') === value) {
            opt.classList.add('selected');
        } else {
            opt.classList.remove('selected');
        }
    });

    if (menu) menu.style.display = 'none';
};

document.addEventListener('click', function(e) {
    if (!e.target.closest('.cfg-search-select-wrap')) {
        document.querySelectorAll('.cfg-search-select-menu').forEach(m => m.style.display = 'none');
        document.querySelectorAll('.cfg-search-select-btn').forEach(b => b.classList.remove('active'));
    }
});

window.showDnAlertModal = function(title, message, isSuccess = true) {
    const oldModal = document.getElementById('customDnAlertModal');
    if (oldModal) oldModal.remove();

    const iconClass = isSuccess ? 'fa-check-circle' : 'fa-exclamation-triangle';
    const iconBg = isSuccess ? '#ecfdf5' : '#fef2f2';
    const iconColor = isSuccess ? '#059669' : '#dc2626';
    const btnBg = isSuccess ? 'linear-gradient(135deg, #059669, #10b981)' : 'linear-gradient(135deg, #1E3A8A, #991b1b)';

    const modalHtml = `
        <div class="dn-modal-overlay" id="customDnAlertModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:99999;">
            <div class="dn-modal-card" style="background:#fff;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);max-width:400px;width:90%;text-align:center;padding:32px 24px;border:1px solid #e2e8f0;animation:dnPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);">
                <div style="width:64px;height:64px;background:${iconBg};color:${iconColor};border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;">
                    <i class="fa ${iconClass}"></i>
                </div>
                <h3 style="margin:0 0 10px;font-size:18px;font-weight:800;color:#0f172a;">${title}</h3>
                <p style="margin:0 0 24px;font-size:13.5px;color:#64748b;line-height:1.5;">${message}</p>
                <button onclick="document.getElementById('customDnAlertModal').remove()" style="box-sizing:border-box;width:100%;height:42px;border:none;border-radius:10px;background:${btnBg};color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all 0.2s;">Xác nhận</button>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);
};

window.submitCreateLeaveModalFE = function() {
    clearCreateLeaveErrors();
    let isValid = true;

    if (currentCreateRole === 'student') {
        const hvId = document.getElementById('create_hv_id').value.trim();
        const lhpId = document.getElementById('create_hv_lhp_id').value.trim();
        const date = document.getElementById('create_hv_date').value.trim();
        const reason = document.getElementById('create_hv_reason').value.trim();

        if (!hvId) {
            markFieldError('create_hv_id', 'Vui lòng chọn học viên xin nghỉ.');
            isValid = false;
        }
        if (!lhpId) {
            markFieldError('create_hv_lhp_id', 'Vui lòng chọn lớp học phần.');
            isValid = false;
        }
        if (!date) {
            markFieldError('create_hv_date', 'Vui lòng chọn ngày xin nghỉ.');
            isValid = false;
        }
        if (!reason) {
            markFieldError('create_hv_reason', 'Vui lòng nhập lý do xin nghỉ.');
            isValid = false;
        }
    } else {
        const gvId = document.getElementById('create_gv_id').value.trim();
        const lhpId = document.getElementById('create_gv_lhp_id').value.trim();
        const date = document.getElementById('create_gv_date').value.trim();
        const reason = document.getElementById('create_gv_reason').value.trim();

        if (!gvId) {
            markFieldError('create_gv_id', 'Vui lòng chọn giảng viên báo nghỉ.');
            isValid = false;
        }
        if (!lhpId) {
            markFieldError('create_gv_lhp_id', 'Vui lòng chọn lớp học phần giảng dạy.');
            isValid = false;
        }
        if (!date) {
            markFieldError('create_gv_date', 'Vui lòng chọn ngày báo nghỉ.');
            isValid = false;
        }
        if (!reason) {
            markFieldError('create_gv_reason', 'Vui lòng nhập lý do báo nghỉ.');
            isValid = false;
        }
    }

    if (!isValid) return;

    const btnSubmit = document.getElementById('btnSaveLeaveModal');
    let originalText = '';
    if (btnSubmit) {
        btnSubmit.disabled = true;
        const span = btnSubmit.querySelector('span');
        if (span) {
            originalText = span.textContent;
            span.textContent = 'Đang lưu đơn...';
        }
    }

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('role', currentCreateRole);

    if (currentCreateRole === 'student') {
        formData.append('create_hv_id', document.getElementById('create_hv_id').value.trim());
        formData.append('create_hv_lhp_id', document.getElementById('create_hv_lhp_id').value.trim());
        formData.append('create_hv_date', document.getElementById('create_hv_date').value.trim());
        formData.append('create_hv_reason', document.getElementById('create_hv_reason').value.trim());
        const fileInput = document.getElementById('create_hv_file');
        if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.append('create_hv_file', fileInput.files[0]);
        }
    } else {
        formData.append('create_gv_id', document.getElementById('create_gv_id').value.trim());
        formData.append('create_gv_lhp_id', document.getElementById('create_gv_lhp_id').value.trim());
        formData.append('create_gv_date', document.getElementById('create_gv_date').value.trim());
        formData.append('create_gv_periods', document.getElementById('create_gv_periods').value.trim());
        formData.append('create_gv_reason', document.getElementById('create_gv_reason').value.trim());
        const fileInput = document.getElementById('create_gv_file');
        if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.append('create_gv_file', fileInput.files[0]);
        }
    }

    fetch('{{ route("ad.center.donnghi.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(async res => {
        const data = await res.json().catch(() => null);
        if (!res.ok) {
            throw new Error((data && data.message) ? data.message : ('Lỗi máy chủ (HTTP ' + res.status + ')'));
        }
        return data;
    })
    .then(data => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            const span = btnSubmit.querySelector('span');
            if (span) span.textContent = originalText || 'Lưu đơn nghỉ';
        }
        if (data && data.success) {
            closeCreateLeaveModal();
            showDnAlertModal('Thành công', data.message || 'Tạo đơn xin nghỉ thành công!', true);
            if (typeof loadLeaveRequests === 'function') {
                loadLeaveRequests(window.location.href);
            } else {
                window.location.reload();
            }
        } else {
            showDnAlertModal('Tạo đơn thất bại', (data && data.message) || 'Có lỗi xảy ra khi lưu đơn nghỉ.', false);
        }
    })
    .catch(err => {
        if (btnSubmit) {
            btnSubmit.disabled = false;
            const span = btnSubmit.querySelector('span');
            if (span) span.textContent = originalText || 'Lưu đơn nghỉ';
        }
        showDnAlertModal('Lỗi hệ thống', err.message || 'Không thể kết nối máy chủ hoặc dữ liệu gửi lên chưa hợp lệ.', false);
    });
};
</script>
@endsection
