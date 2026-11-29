@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.center-ui-badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    white-space: nowrap;
    text-transform: none;
}
.center-ui-badge--success { background: #d1fae5; color: #065f46; }
.center-ui-badge--warning { background: #fef3c7; color: #92400e; }
.center-ui-badge--danger { background: #fee2e2; color: #991b1b; }
.center-ui-badge--info { background: #e0e7ff; color: #3730a3; }
.center-ui-badge--neutral { background: #e2e8f0; color: #475569; }
.center-ui-action {
    box-sizing: border-box;
    min-height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 12px;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
    transition: transform .15s ease, background-color .15s ease;
}
.center-ui-action:hover, .center-ui-action:focus { transform: translateY(-1px); }
.center-ui-action--primary { background: #1E3A8A; color: #fff; }
.center-ui-action--primary:hover, .center-ui-action--primary:focus { background: #172554; color: #fff; }
.center-ui-action--neutral { background: #f8fafc; color: #475569; border-color: #cbd5e1; }
.center-ui-action--neutral:hover, .center-ui-action--neutral:focus { background: #f1f5f9; color: #334155; }
:root {
    --primary-dark: #172554;
    --primary-color: #1E3A8A;
    --primary-rgb: 30, 58, 138;
}
.center-page-header-btn {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%) !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.35) !important;
    font-weight: 600 !important;
    padding: 0 20px !important;
    height: 42px !important;
    border-radius: 12px !important;
    font-size: 13px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    cursor: pointer;
    transition: all 0.2s ease;
}
.center-page-header-btn:hover {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, #3d0a0a 100%) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(30, 58, 138, 0.45) !important;
    color: #ffffff !important;
}

/* Filter responsive sizing */
.reservation-admin-page .center-filter-fields > .res-filter-class {
    flex: 1.4 1 200px !important;
    min-width: 170px !important;
    max-width: 280px !important;
}
.reservation-admin-page .center-filter-fields > .res-filter-status {
    flex: 1 1 140px !important;
    min-width: 130px !important;
    max-width: 180px !important;
}
.reservation-admin-page .center-filter-fields > .res-filter-date {
    flex: 1 1 135px !important;
    min-width: 125px !important;
    max-width: 165px !important;
}
@media (max-width: 767.98px) {
    .reservation-admin-page .center-filter-fields > .res-filter-class,
    .reservation-admin-page .center-filter-fields > .res-filter-status,
    .reservation-admin-page .center-filter-fields > .res-filter-date {
        flex: 1 1 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
    }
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
.cert-form-control:focus {
    border-color: #3b82f6 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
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
    left: 14px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.cert-input-group .cert-form-control {
    padding-left: 38px !important;
}
.cert-btn-filter {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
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
    white-space: nowrap;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
}
.cert-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.25);
    color: #fff !important;
}
.cert-btn-reset {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 16px !important;
    background: #f1f5f9;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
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
}
.cert-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    border-color: #cbd5e1 !important;
}

/* Horizontal Scroll Table */
.cert-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    padding: 0;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}
.cert-card.cert-table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.reservation-scroll-hint { display: none; }
@media (max-width: 991.98px) {
    .reservation-scroll-hint {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px;
        padding: 10px 12px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #9a3412;
        font-size: 12px;
        font-weight: 600;
    }
}
.cert-table {
    width: 100%;
    min-width: 1320px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}
.cert-table th {
    padding: 16px 18px;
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
    padding: 16px 18px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b;
    font-weight: 500;
    vertical-align: middle;
    white-space: nowrap;
}
.cert-table td.col-reason {
    white-space: normal;
    min-width: 220px;
    max-width: 320px;
    line-height: 1.5;
}
.cert-table tr:hover td {
    background: #f8fafc !important;
}
.cert-table tr:last-child td {
    border-bottom: none;
}
.readmission-table { min-width: 1630px; }
.reservation-review-table { min-width: 0 !important; width: 100%; table-layout: auto; }
.reservation-review-table th { padding: 12px 10px; white-space: nowrap; }
.reservation-review-table td { padding: 12px 10px; white-space: nowrap; word-break: normal; }
.reservation-review-table td:first-child { white-space: normal; word-break: break-word; }
.reservation-review-table td.col-reason { white-space: normal; min-width: 150px; max-width: 220px; word-break: break-word; line-height: 1.45; }
.readmission-table .reservation-period { display: grid; grid-template-columns: 30px max-content; column-gap: 8px; row-gap: 4px; align-items: baseline; font-size: 12px; line-height: 1.4; white-space: nowrap; }
.readmission-table .reservation-period span { color: #64748b; }
.readmission-table .reservation-period strong { color: #1e293b; }
.readmission-table .reservation-period-duration { margin-top: 6px; font-size: 11.5px; color: #64748b; white-space: nowrap; }
.readmission-table .reservation-reason { max-width: 260px; white-space: normal; line-height: 1.45; overflow-wrap: anywhere; }
.readmission-table .reservation-evidence { display: inline-flex; align-items: center; gap: 5px; margin-top: 6px; font-size: 12px; font-weight: 600; }
#reAdmitModal .center-form-select__button { min-height: 42px; border-radius: 10px; background: #fff; }
#reAdmitModal .center-form-select { margin-bottom: 4px; }
#reAdmitModal .center-form-select__label { color: #1e293b; font-size: 13px; font-weight: 700; }
#reAdmitModal .center-form-select.is-invalid .center-form-select__button { border-color: #dc2626 !important; }

/* Badges & Micro UI */
.badge-class-type {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    margin-top: 4px;
}
.badge-class-1on1 {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.badge-class-group {
    background: #f3e8ff;
    color: #7e22ce;
    border: 1px solid #e9d5ff;
}

.btn-evidence {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 8px;
    color: #166534;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.2s ease;
    margin-top: 6px;
}
.btn-evidence:hover {
    background: #dcfce7;
    color: #14532d;
    transform: translateY(-1px);
}

.progress-track-mini {
    height: 6px;
    background: #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
    margin-top: 6px;
    width: 100px;
}
.progress-bar-mini {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #10b981);
    border-radius: 6px;
}

/* Action Buttons */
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
    line-height: normal !important;
    vertical-align: middle !important;
}
.cert-btn-approve {
    background: #ecfdf5;
    color: #10b981 !important;
    border: 1px solid #a7f3d0;
}
.cert-btn-approve:hover {
    background: #d1fae5;
    color: #047857 !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(16, 185, 129, 0.15);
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
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.15);
}

/* Modal Styling */
.tl-modal-header-sm {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 18px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    flex-shrink: 0;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
}
.tl-modal-header-sm h4 {
    margin: 0;
    font-weight: 800;
    font-size: 17px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
}
.tl-modal-header-icon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: #fdf2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 15px;
    flex-shrink: 0;
}
.tl-modal-close-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #f8fafc;
    color: #64748b;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.2s ease;
}
.tl-modal-close-sm:hover {
    background: #fee2e2;
    color: #dc2626;
}
.modal-form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    font-size: 13px;
    color: #1e293b;
    margin-bottom: 8px;
}
.modal-label-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: #fdf2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 11px;
    flex-shrink: 0;
}
.chip-reason {
    display: inline-block;
    padding: 4px 10px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    font-size: 12px;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-right: 6px;
    margin-bottom: 6px;
}
.chip-reason:hover {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #b91c1c;
}

/* Modal Field Validation & Textarea Styles */
.modal-textarea {
    width: 100% !important;
    min-height: 98px !important;
    height: auto !important;
    padding: 14px 18px !important;
    border-radius: 12px !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 13.5px !important;
    color: #1e293b !important;
    background-color: #f8fafc !important;
    line-height: 1.6 !important;
    box-sizing: border-box !important;
    outline: none !important;
    transition: all 0.2s ease !important;
    resize: vertical;
    font-family: inherit !important;
    display: block !important;
}
.modal-textarea:focus {
    border-color: var(--primary-color, #1E3A8A) !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15) !important;
}
.modal-textarea::placeholder {
    color: #94a3b8 !important;
    font-size: 13px !important;
    line-height: 1.6 !important;
    opacity: 1 !important;
}

.modal-field-error,
.invalid-feedback {
    display: none;
    font-size: 12px;
    color: #dc2626;
    font-weight: 600;
    margin-top: 6px;
    align-items: center;
    gap: 6px;
    line-height: 1.4;
}
.modal-field-error.is-visible,
.invalid-feedback.is-visible {
    display: flex !important;
}

.cert-form-control.is-invalid,
.modal-textarea.is-invalid,
.modal-classes-box.is-invalid,
.center-form-date-visible.is-invalid,
.center-form-date.is-invalid {
    border-color: #dc2626 !important;
    background-color: #fef2f2 !important;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
}

/* Admin Crimson Theme for Primary Action / Create Buttons */
.btn-admin-primary,
.btn-modal-create-submit {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 22px !important;
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 10px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    cursor: pointer !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease !important;
    white-space: nowrap !important;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.35) !important;
}
.btn-admin-primary:hover,
.btn-modal-create-submit:hover {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, #3e0b0b 100%) !important;
    box-shadow: 0 6px 18px rgba(30, 58, 138, 0.45) !important;
    transform: translateY(-1px);
    color: #ffffff !important;
}

/* Tabs Switcher Navigation */
.reservation-tabs-nav {
    display: flex;
    gap: 10px;
    align-items: center;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 10px;
    margin-bottom: 20px;
    margin-top: 10px;
}
.res-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    text-decoration: none !important;
    transition: all 0.2s ease;
}
.res-tab-btn:hover {
    background: #f1f5f9;
    color: #1e293b;
    border-color: #cbd5e1;
    transform: translateY(-1px);
}
.res-tab-btn.active {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%) !important;
    color: #ffffff !important;
    border-color: var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25) !important;
}
/* Re-admission Specific Badges & Indicators */
</style>

<div class="col-md-12 reservation-admin-page">
    @if($activeTab === 'tiep-nhan')
    <x-center.page-header
        title="Xếp lớp sau bảo lưu"
        description="Trung tâm đào tạo · Quản lý học viên hết hạn bảo lưu, kiểm tra trình độ & xếp vào lớp học mới"
        icon="fa-graduation-cap"
    />
    @else
    <x-center.page-header
        title="Quản lý Bảo lưu lớp học"
        description="Trung tâm đào tạo · Theo dõi học viên bảo lưu học phần (Phòng Đào tạo tạo đơn)"
        icon="fa-pause-circle"
        action-label="Tạo đơn"
        action-icon="fa-plus"
        action-on-click="openCreateReservationModal()"
    />
    @endif

    <div class="reservation-tabs-nav">
        <a href="{{ route('ad.center.reservation.index', ['tab' => 'don-bao-luu']) }}" class="res-tab-btn {{ $activeTab === 'don-bao-luu' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-text-fill" viewBox="0 0 16 16" aria-hidden="true"><path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0M9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1M4.5 9a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM4 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 1 0-1h4a.5.5 0 0 1 0 1z"/></svg>
            <span>Đơn xin bảo lưu</span>
        </a>
        <a href="{{ route('ad.center.reservation.index', ['tab' => 'tiep-nhan']) }}" class="res-tab-btn {{ $activeTab === 'tiep-nhan' ? 'active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-mortarboard" viewBox="0 0 16 16" aria-hidden="true"><path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917zM8 8.46 1.758 5.965 8 3.052l6.242 2.913z"/><path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466zm-.068 1.873.22-.748 3.496 1.311a.5.5 0 0 0 .352 0l3.496-1.311.22.748L8 12.46z"/></svg>
            <span>Xếp lớp sau bảo lưu</span>
        </a>
    </div>

    <x-center.stat-cards :items="$statCards" />

    @if($activeTab === 'tiep-nhan')
        <x-center.filter-bar
            id="reAdmissionFilterForm"
            :action="route('ad.center.reservation.index')"
            title="Bộ lọc"
            search-name="keyword"
            search-label="Tìm kiếm"
            :search-value="$keyword ?? ''"
            search-placeholder="Tìm theo MSSV, Email, Họ tên hoặc Số điện thoại..."
            :reset-url="route('ad.center.reservation.index', ['tab' => 'tiep-nhan'])"
        >
            <x-slot:fields>
                <input type="hidden" name="tab" value="tiep-nhan">
                <div class="res-filter-date">
                    <label class="center-filter-label" for="tu_ngay_visible">Hạn từ ngày</label>
                    <x-center.form-date id="tu_ngay" name="tu_ngay" :value="$tuNgay ?? ''" />
                </div>
                <div class="res-filter-date">
                    <label class="center-filter-label" for="den_ngay_visible">Đến ngày</label>
                    <x-center.form-date id="den_ngay" name="den_ngay" :value="$denNgay ?? ''" />
                </div>
                <x-center.form-select
                    class="res-filter-class"
                    id="reservation-filter-class"
                    name="class_id"
                    label="Lớp học cũ"
                    :options="$classSelectOptions"
                    :selected="(string)$classId"
                    :selected-label="$selectedClassLabel"
                    placeholder="-- Tất cả lớp học --"
                />
                <x-center.form-select
                    class="res-filter-status"
                    id="reservation-filter-time"
                    name="time_filter"
                    label="Trạng thái hạn"
                    :options="$timeFilterOptions"
                    :selected="(string)$timeFilter"
                    :selected-label="$selectedTimeFilterLabel"
                    placeholder="-- Trạng thái hạn --"
                />
            </x-slot:fields>
        </x-center.filter-bar>

        @if($reAdmissions && !$reAdmissions->isEmpty())
            <p class="reservation-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng</p>
        @endif
        <div class="cert-card cert-table-scroll">
            @if(!$reAdmissions || $reAdmissions->isEmpty())
            <div style="text-align:center;padding:70px 20px;color:#94a3b8">
                <i class="fa fa-graduation-cap" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
                <div style="font-weight:600;font-size:15px;color:#64748b">Không có học viên nào cần tiếp nhận hoặc xếp lớp</div>
                <div style="font-size:13px;margin-top:4px">Tất cả học viên bảo lưu đã được xếp lớp hoặc chưa có đơn bảo lưu nào đến hạn</div>
            </div>
            @else
            <table class="cert-table readmission-table">
                <thead>
                    <tr>
                        <th>Học viên</th>
                        <th>Môn học & Lớp cũ</th>
                        <th>Buổi còn lại lớp cũ</th>
                        <th>Thời hạn bảo lưu</th>
                        <th>Lý do & Minh chứng</th>
                        <th style="text-align:center">Trạng thái hạn</th>
                        <th style="text-align:center">Ngày xếp lớp</th>
                        </tr>
                </thead>
                <tbody>
                @foreach($reAdmissions as $ra)
                @php
                    $isCompleted = ($ra->trang_thai === 'completed');
                    $hasReservationPeriod = !empty($ra->ngay_bat_dau) && !empty($ra->ngay_ket_thuc);
                    $daysOverdue = $hasReservationPeriod ? (int)$ra->days_overdue : null;
                    $daysUntilDue = $hasReservationPeriod ? (int)$ra->days_until_due : null;
                    $totalDays = $hasReservationPeriod ? (int)$ra->so_ngay_bao_luu : null;
                    $assessmentThresholdDays = (int)$ra->hv_baoluu_nguong_ngay_kiem_tra_trinh_do;
                    $needsAssessment = $totalDays !== null && $assessmentThresholdDays > 0 && $totalDays > $assessmentThresholdDays;
                    $readmissionPayload = [
                        'id' => (int)$ra->id,
                        'masv' => $ra->masv,
                        'studentName' => trim($ra->hodem . ' ' . $ra->ten),
                        'email' => $ra->email ?? '',
                        'phone' => $ra->dienthoai ?? '',
                        'subjectName' => $ra->tenhocphan ?: 'Chưa ghi nhận môn học',
                        'oldClassName' => ($ra->ma_lop ? '[' . $ra->ma_lop . '] ' : '') . $ra->ten_lop,
                        'remainingSessions' => (int)$ra->so_buoi_con_lai_cua_khoa,
                        'totalDays' => $totalDays,
                        'needsAssessment' => $needsAssessment,
                        'assessmentThresholdDays' => $assessmentThresholdDays,
                    ];
                @endphp
                <tr>
                    <td>
                        <div style="font-weight:700;color:#0f172a;font-size:13.5px">
                            {{ $ra->hodem }} {{ $ra->ten }}
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;margin-top:3px">
                            <x-center.student-code :code="$ra->masv" />
                        </div>
                        @if($ra->email)
                        <div style="font-size:11.5px;color:#64748b;margin-top:2px">
                            <i class="fa fa-envelope-o"></i> {{ $ra->email }}
                        </div>
                        @endif
                        @if($ra->dienthoai)
                        <div style="font-size:11.5px;color:#059669;margin-top:2px;font-weight:600">
                            <i class="fa fa-phone"></i> {{ $ra->dienthoai }}
                        </div>
                        @endif
                    </td>

                    <td>
                        <div style="font-weight:700;color:#1e293b;font-size:13px">
                            {{ $ra->tenhocphan ?: 'Chưa ghi nhận môn học' }}
                        </div>
                        @if($ra->ten_lop)
                        <div style="font-size:12px;color:#64748b;margin-top:2px">
                            Lớp cũ: <strong style="color:#0f172a">{{ ($ra->ma_lop ? "[{$ra->ma_lop}] " : "") . $ra->ten_lop }}</strong>
                        </div>
                        @endif
                        <div style="font-size:11px;color:#94a3b8;margin-top:2px">
                            Đã học: {{ $ra->so_buoi_da_hoc }} buổi / Đã diễn ra: {{ $ra->so_buoi_da_dien_ra }} buổi
                        </div>
                    </td>

                    <td>
                        <span class="center-ui-badge center-ui-badge--info">Còn {{ $ra->so_buoi_con_lai_cua_khoa }} buổi</span>
                        <div style="font-size:11px;color:#64748b;margin-top:4px">
                            Tính lúc nộp đơn
                        </div>
                    </td>

                    <td>
                        <div class="reservation-period">
                            <span>Từ</span><strong>{{ $ra->ngay_bat_dau_fmt ?: 'Chưa ghi nhận' }}</strong>
                            <span>Đến</span><strong>{{ $ra->ngay_ket_thuc_fmt ?: 'Chưa ghi nhận' }}</strong>
                        </div>
                        @if($hasReservationPeriod)<div class="reservation-period-duration">{{ $totalDays }} ngày bảo lưu</div>@endif
                    </td>

                    <td class="reservation-reason">
                        <div>{{ $ra->ly_do ?: 'Chưa ghi nhận lý do' }}</div>
                        @if($ra->file_minh_chung)
                            <a class="reservation-evidence" href="{{ $ra->file_minh_chung }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-paperclip" aria-hidden="true"></i> Xem minh chứng</a>
                        @endif
                    </td>

                    <td style="text-align:center">
                        @if($isCompleted)
                            <span class="center-ui-badge center-ui-badge--success">Đã xếp lớp</span>
                        @elseif(!$hasReservationPeriod)
                            <span class="center-ui-badge center-ui-badge--neutral">Chưa có thời hạn</span>
                        @elseif($daysOverdue > 0)
                            <span class="center-ui-badge center-ui-badge--danger">Quá hạn {{ $daysOverdue }} ngày</span>
                        @elseif($daysUntilDue <= 7)
                            <span class="center-ui-badge center-ui-badge--warning">{{ $daysUntilDue === 0 ? 'Đến hạn hôm nay' : 'Còn ' . $daysUntilDue . ' ngày' }}</span>
                        @else
                            <span class="center-ui-badge center-ui-badge--success">Trong thời hạn</span>
                        @endif

                        @if($needsAssessment && !$isCompleted)
                        <div style="margin-top:6px">
                            <span class="center-ui-badge center-ui-badge--info" title="Hồ sơ bảo lưu {{ $totalDays }} ngày; cấu hình yêu cầu kiểm tra khi trên {{ $assessmentThresholdDays }} ngày.">Cần kiểm tra trình độ trước xếp lớp (trên {{ $assessmentThresholdDays }} ngày)</span>
                        </div>
                        @endif
                    </td>

                    <td style="text-align:center;font-size:12.5px;font-weight:600;color:#334155">
                        {{ $isCompleted ? ($ra->ngay_ket_thuc_thuc_te_fmt ?: 'Chưa ghi nhận') : '—' }}
                    </td>

                    <td style="text-align:center; white-space:nowrap">
                        @if(!$isCompleted)
                        <button type="button" class="center-ui-action center-ui-action--primary" data-payload="{{ json_encode($readmissionPayload) }}" onclick="openReAdmitModal(JSON.parse(this.dataset.payload))"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Xếp lớp</span></button>
                        @else
                        <button type="button" class="center-ui-action center-ui-action--neutral" onclick="openAssignedClassModal({{ $ra->id }})"><i class="fa fa-eye" aria-hidden="true"></i><span>Xem lớp</span></button>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>

        @if($reAdmissions && !$reAdmissions->isEmpty())
            <x-center.pagination :paginator="$reAdmissions" item-label="học viên" />
        @endif
    @else
        <x-center.filter-bar
            id="reservationFilterForm"
            :action="route('ad.center.reservation.index')"
            title="Bộ lọc"
            search-name="keyword"
            search-label="Tìm kiếm"
            :search-value="$keyword ?? ''"
            search-placeholder="Tìm theo MSSV, Email hoặc Họ tên học viên..."
            :reset-url="route('ad.center.reservation.index', ['tab' => 'don-bao-luu'])"
        >
            <x-slot:fields>
                <input type="hidden" name="tab" value="don-bao-luu">
            <div class="res-filter-date">
                <label class="center-filter-label" for="tu_ngay_visible">Từ ngày</label>
                <x-center.form-date id="tu_ngay" name="tu_ngay" :value="$tuNgay ?? ''" />
            </div>
            <div class="res-filter-date">
                <label class="center-filter-label" for="den_ngay_visible">Đến ngày</label>
                <x-center.form-date id="den_ngay" name="den_ngay" :value="$denNgay ?? ''" />
            </div>
            <x-center.form-select
                class="res-filter-class"
                id="reservation-filter-class"
                name="class_id"
                label="Lớp học"
                :options="$classSelectOptions"
                :selected="(string)$classId"
                :selected-label="$selectedClassLabel"
                placeholder="-- Tất cả lớp học --"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="cert-card cert-table-scroll">
        @if($reservations->isEmpty())
        <div style="text-align:center;padding:70px 20px;color:#94a3b8">
            <i class="fa fa-pause-circle" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
            <div style="font-weight:600;font-size:15px;color:#64748b">Không tìm thấy yêu cầu bảo lưu nào</div>
            <div style="font-size:13px;margin-top:4px">Thử thay đổi bộ lọc hoặc tạo yêu cầu bảo lưu mới cho học viên</div>
        </div>
        @else
        <table class="cert-table reservation-review-table">
            <thead>
                <tr>
                    <th>Học viên</th>
                    <th>Lớp học</th>
                    <th>Tiến độ trước bảo lưu</th>
                    <th>Thời gian bảo lưu</th>
                    <th>Minh chứng & Lý do</th>
                    <th style="text-align:center">Ngày yêu cầu</th>
                </tr>
            </thead>
            <tbody>
            @foreach($reservations as $r)
            @php
                $isOneOnOne = ($r->si_so_lop <= 1);
                $durationDays = (int)$r->so_ngay_bao_luu;
                $totalSessions = (int)($r->so_buoi_da_dien_ra + $r->so_buoi_con_lai_cua_khoa);
                $pct = $totalSessions > 0 ? min(100, round(($r->so_buoi_da_hoc / $totalSessions) * 100)) : 0;
            @endphp
            <tr>
                <td>
                    <strong style="color:#0f172a;font-size:14px">{{ $r->hodem }} {{ $r->ten }}</strong>
                    <div style="margin-top:4px">
                        <code style="background:#f1f5f9;color:#334155;padding:2px 7px;border-radius:6px;font-size:11px;font-weight:700">{{ $r->masv }}</code>
                    </div>
                    @if($r->email)
                        <div style="font-size:12px;color:#64748b;margin-top:4px">
                            <i class="fa fa-envelope-o" style="margin-right:4px;color:#94a3b8"></i>{{ $r->email }}
                        </div>
                    @endif
                </td>

                <td>
                    <div style="font-weight:700;color:#0f172a">{{ $r->ten_lop }}</div>
                    @if($r->ma_lop)
                        <div style="font-size:11px;color:#64748b;margin-top:2px">{{ $r->ma_lop }}</div>
                    @endif
                    <div>
                        @if($isOneOnOne)
                            <span class="badge-class-type badge-class-1on1" title="Lớp chỉ có 1 học viên">
                                <i class="fa fa-user"></i> Lớp kèm 1:1
                            </span>
                        @else
                            <span class="badge-class-type badge-class-group" title="Lớp nhóm nhiều học viên">
                                <i class="fa fa-users"></i> Lớp nhóm ({{ $r->si_so_lop }} HV)
                            </span>
                        @endif
                    </div>
                </td>

                <td>
                    <div style="font-size:12px;color:#334155">
                        Đã học: <strong style="color:#0f172a">{{ (int)$r->so_buoi_da_hoc }}</strong> / {{ $totalSessions }} buổi
                    </div>
                    <div class="progress-track-mini" title="Tiến độ học: {{ $pct }}%">
                        <div class="progress-bar-mini" style="width: {{ $pct }}%"></div>
                    </div>
                    <div style="font-size:11px;color:#64748b;margin-top:5px">
                        Bảo lưu: <strong style="color:#d97706">{{ (int)$r->so_buoi_ke_hoach_bao_luu }}</strong> buổi
                    </div>
                </td>

                <td>
                    @if(!empty($r->ngay_bat_dau_fmt) && !empty($r->ngay_ket_thuc_fmt))
                        <div style="margin-bottom:4px;display:flex;align-items:center;gap:6px">
                            <i class="fa fa-calendar-plus-o" style="color:#10b981;font-size:13px;width:14px;text-align:center"></i>
                            <span style="color:#64748b;font-size:12px">Từ:</span>
                            <strong style="color:#0f172a">{{ $r->ngay_bat_dau_fmt }}</strong>
                        </div>
                        <div style="display:flex;align-items:center;gap:6px">
                            <i class="fa fa-calendar-check-o" style="color:#ef4444;font-size:13px;width:14px;text-align:center"></i>
                            <span style="color:#64748b;font-size:12px">Đến:</span>
                            <strong style="color:#0f172a">{{ $r->ngay_ket_thuc_fmt }}</strong>
                        </div>
                        <div style="margin-top:4px;font-size:11px;color:#64748b">
                            ⏱ Thời lượng: <strong>{{ $durationDays }} ngày</strong>
                        </div>
                    @else
                        <span style="color:#94a3b8">—</span>
                    @endif
                </td>

                <td class="col-reason">
                    <div style="font-size:13px;color:#1e293b">{{ $r->ly_do }}</div>
                    @if($r->file_minh_chung)
                        <div>
                            <a href="{{ $r->file_minh_chung }}" target="_blank" rel="noopener noreferrer" class="btn-evidence" title="Xem hoặc tải file minh chứng">
                                <i class="fa fa-paperclip"></i> Xem file minh chứng
                            </a>
                        </div>
                    @endif
                </td>

                <td style="text-align:center;font-size:12px;color:#475569">
                    {{ $r->ngay_yeu_cau_fmt }}
                    @if(!empty($r->ngay_yeu_cau_full_fmt))
                        <div style="font-size:10px;color:#94a3b8">{{ explode(' ', $r->ngay_yeu_cau_full_fmt)[0] }}</div>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>

    @if($reservations && !$reservations->isEmpty())
        <x-center.pagination :paginator="$reservations" item-label="yêu cầu" />
    @endif
    @endif
</div>

<div id="createReservationModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.56);backdrop-filter:blur(4px);z-index:10002;align-items:center;justify-content:center;padding:20px">
    <div style="background:#fff;border-radius:20px;width:100%;max-width:640px;box-shadow:0 28px 72px rgba(15,23,42,.34);position:relative;overflow:visible;max-height:92vh;display:flex;flex-direction:column;">
        <div class="tl-modal-header-sm">
            <h4>
                <span class="tl-modal-header-icon-badge"><i class="fa fa-pause-circle"></i></span>
                Tạo đơn bảo lưu mới
            </h4>
            <button type="button" class="tl-modal-close-sm" onclick="closeCreateReservationModal()">&times;</button>
        </div>
        <div style="padding:22px;overflow-y:auto;flex:1;">
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px 14px;margin-bottom:18px;font-size:12px;color:#166534;display:flex;gap:10px;align-items:center">
                <i class="fa fa-info-circle" style="font-size:16px;color:#10b981;flex-shrink:0"></i>
                <span><strong>Lưu ý:</strong> Đơn bảo lưu do Phòng Đào tạo tạo có hiệu lực ngay và thông báo xác nhận được gửi đến học viên.</span>
            </div>

            <form action="/admincp/center/bao-luu/them" method="POST" id="modal_reservation_form" novalidate>
                @csrf
                <div class="form-group" style="position:relative;margin-bottom:18px">
                    <label class="modal-form-label"><span class="modal-label-icon"><i class="fa fa-user"></i></span> Học viên <span style="color:#ef4444;font-weight:700">*</span></label>
                    <input type="text" id="modal_masv_search" class="cert-form-control"
                        placeholder="Gõ mã sinh viên (MSSV) hoặc họ tên học viên..."
                        autocomplete="off">
                    <input type="hidden" name="masv" id="modal_masv_hidden">
                    <div id="modal_masv_dropdown" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 12px 28px rgba(0,0,0,0.12);z-index:999;max-height:220px;overflow-y:auto;margin-top:4px"></div>
                    <div id="modal_masv_selected_info" style="display:none;margin-top:8px;padding:8px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;font-size:12px;color:#065f46"></div>
                    <div id="error_masv" class="modal-field-error"><i class="fa fa-exclamation-circle"></i> Vui lòng tìm và chọn học viên trong danh sách</div>
                </div>

                <div class="form-group" style="margin-bottom:18px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                        <label class="modal-form-label" style="margin:0"><span class="modal-label-icon"><i class="fa fa-graduation-cap"></i></span> Lớp học viên đang theo học <span style="color:#ef4444;font-weight:700">*</span></label>
                        <div id="modal_class_actions" style="display:none;font-size:12px">
                            <a href="javascript:void(0)" id="modal_btn_select_all" style="color:var(--primary-color, #1E3A8A);text-decoration:none;font-weight:600;margin-right:12px">Chọn tất cả</a>
                            <a href="javascript:void(0)" id="modal_btn_deselect_all" style="color:#64748b;text-decoration:none">Bỏ chọn</a>
                        </div>
                    </div>
                    <div id="modal_classes_container" class="modal-classes-box" style="min-height:50px;border:1px dashed #cbd5e1;border-radius:12px;padding:14px;background:#f8fafc;color:#64748b;font-size:13px;text-align:center">
                        Vui lòng tìm và chọn học viên ở ô trên để tải danh sách lớp...
                    </div>
                    <div id="error_classes" class="modal-field-error"><i class="fa fa-exclamation-circle"></i> Vui lòng chọn ít nhất một lớp học cần bảo lưu</div>
                </div>

                <div class="modal-grid-2col" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:6px">
                    <div class="form-group" style="margin:0">
                        <label class="modal-form-label"><span class="modal-label-icon" style="background:#ecfdf5;color:#047857"><i class="fa fa-calendar-plus-o"></i></span> Ngày bắt đầu <span style="color:#ef4444;font-weight:700">*</span></label>
                        <x-center.form-date id="modal_ngay_bat_dau" name="ngay_bat_dau" :value="date('Y-m-d')" />
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="modal-form-label"><span class="modal-label-icon" style="background:#fef2f2;color:#b91c1c"><i class="fa fa-calendar-check-o"></i></span> Ngày kết thúc <span style="color:#ef4444;font-weight:700">*</span></label>
                        <x-center.form-date id="modal_ngay_ket_thuc" name="ngay_ket_thuc" :value="date('Y-m-d', strtotime('+30 days'))" />
                    </div>
                </div>
                <div id="error_dates" class="modal-field-error" style="margin-bottom:18px"><i class="fa fa-exclamation-circle"></i> Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu</div>

                <div class="form-group" style="margin-bottom:18px">
                    <label class="modal-form-label"><span class="modal-label-icon"><i class="fa fa-file-text-o"></i></span> Lý do bảo lưu <span style="color:#ef4444;font-weight:700">*</span></label>
                    <textarea name="ly_do" id="modal_ly_do" class="modal-textarea" rows="3" placeholder="VD: Bận công tác đột xuất, lý do sức khoẻ, sắp xếp lịch học lại..."></textarea>
                    <div id="error_ly_do" class="modal-field-error"><i class="fa fa-exclamation-circle"></i> Vui lòng nhập lý do bảo lưu</div>
                    <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                        <span style="font-size:11.5px;color:#64748b;font-weight:600">Gợi ý nhanh:</span>
                        <span class="chip-reason" onclick="setCreateReason('Bận công tác đột xuất / việc cá nhân')">Bận việc đột xuất</span>
                        <span class="chip-reason" onclick="setCreateReason('Lý do sức khoẻ cần điều trị')">Sức khoẻ</span>
                        <span class="chip-reason" onclick="setCreateReason('Trùng lịch thi cử / học tập tại trường')">Lịch thi cử</span>
                        <span class="chip-reason" onclick="setCreateReason('Cần sắp xếp lại thời gian và lịch học')">Sắp xếp lại lịch</span>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:20px">
                    <label class="modal-form-label"><span class="modal-label-icon"><i class="fa fa-comment-o"></i></span> Ghi chú phản hồi cho học viên</label>
                    <input type="text" name="ghi_chu" class="cert-form-control" placeholder="Nhập ghi chú hoặc căn dặn thêm (sẽ gửi qua thông báo cho học viên)...">
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid #e2e8f0">
                    <button type="button" class="cert-btn-reset" onclick="closeCreateReservationModal()"><i class="fa fa-times"></i> Hủy</button>
                    <button type="submit" class="btn-modal-create-submit" id="btn_submit_create_reservation">
                        <i class="fa fa-check-circle"></i> Tạo đơn bảo lưu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="reAdmitModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.56);backdrop-filter:blur(4px);z-index:10002;align-items:center;justify-content:center;padding:20px">
    <div class="reservation-modal-card" style="background:#fff;border-radius:20px;width:100%;max-width:620px;box-shadow:0 28px 72px rgba(15,23,42,.34);position:relative;overflow:visible;max-height:92vh;display:flex;flex-direction:column;">
        <div class="tl-modal-header-sm">
            <h4>
                <span class="tl-modal-header-icon-badge"><i class="fa fa-graduation-cap"></i></span>
                Xếp lớp sau bảo lưu
            </h4>
            <button type="button" class="tl-modal-close-sm" aria-label="Đóng" onclick="closeReAdmitModal()">&times;</button>
        </div>
        <div style="padding:22px;overflow-y:auto;flex:1;">
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px;margin-bottom:18px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start">
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#0f172a" id="readmit_student_name"></div>
                        <div style="font-size:12px;color:#64748b;margin-top:2px" id="readmit_student_meta"></div>
                    </div>
                    <div style="text-align:right">
                        <span class="center-ui-badge center-ui-badge--info" id="readmit_remaining_badge"></span>
                    </div>
                </div>
                <div style="margin-top:10px;padding-top:10px;border-top:1px dashed #e2e8f0;font-size:12.5px;color:#334155;display:grid;grid-template-columns:1fr 1fr;gap:8px">
                    <div>Môn học: <strong id="readmit_subject_name" style="color:#0f172a"></strong></div>
                    <div>Lớp cũ: <strong id="readmit_old_class" style="color:#0f172a"></strong></div>
                </div>
            </div>


            <div id="readmit_assessment_warning" style="display:none;background:#fff1f2;border:1px solid #fecdd3;border-radius:12px;padding:12px 14px;margin-bottom:18px;font-size:12px;color:#9f1239;line-height:1.5">
                <div style="display:flex;gap:10px;align-items:flex-start">
                    <i class="fa fa-mortar-board" style="font-size:18px;color:#e11d48;flex-shrink:0;margin-top:2px"></i>
                    <div>
                        <strong style="font-size:13px">Yêu cầu kiểm tra trình độ:</strong>
                        <div id="readmit_assessment_warning_text" style="margin-top:2px">Vui lòng kiểm tra trình độ theo mốc cấu hình trước khi xếp lớp và ghi nhận kết quả bên dưới.</div>
                    </div>
                </div>
            </div>

            <form id="readmit_form" action="" method="POST" novalidate>
                @csrf
                <div class="form-group" style="margin-bottom:18px">
                    <x-center.form-select id="readmit_target_class_select" name="new_center_lhp_id" label="Chọn lớp học phần tiếp nhận *" placeholder="-- Chọn lớp học phần tiếp nhận --" selected="" selected-label="-- Chọn lớp học phần tiếp nhận --" :options="[]" :show-placeholder="true" :required="true" />
                    <div id="readmit_course_hint" style="font-size:12px;color:#64748b;margin-top:6px"></div>
                    <div id="error_readmit_class" class="modal-field-error"><i class="fa fa-exclamation-circle"></i> Vui lòng chọn lớp học phần tiếp nhận</div>
                    <div id="readmit_class_preview" style="display:none;margin-top:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 14px;font-size:12px;color:#166534"></div>

                    <div id="readmit_conflict_box" style="display:none;margin-top:10px;background:#fffbeb;border:1.5px solid #fcd34d;border-radius:10px;padding:12px 14px;font-size:12.5px;color:#92400e;line-height:1.5">
                        <div style="display:flex;align-items:flex-start;gap:8px">
                            <i class="fa fa-exclamation-triangle" style="font-size:16px;color:#d97706;margin-top:2px;flex-shrink:0"></i>
                            <div style="flex:1">
                                <strong style="color:#b45309;font-size:13px">Cảnh báo trùng lịch học:</strong>
                                <div id="readmit_conflict_text" style="margin-top:3px;font-weight:600;color:#78350f"></div>
                                <label style="display:flex;align-items:center;gap:7px;margin-top:8px;font-weight:600;color:#92400e;cursor:pointer;font-size:12px;user-select:none">
                                    <input type="checkbox" name="allow_conflict" id="chk_allow_conflict" value="1" style="accent-color:#d97706;width:15px;height:15px;cursor:pointer">
                                    Xác nhận vẫn xếp lớp này (đã kiểm tra và thống nhất với học viên)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="form-group" style="margin-bottom:18px">
                    <label class="modal-form-label">
                        <span class="modal-label-icon" style="background:#fef2f2;color:#b91c1c"><i class="fa fa-file-text-o"></i></span>
                        Kết quả kiểm tra trình độ (nếu có)
                    </label>
                    <input type="text" name="assessment_result_note" id="readmit_assessment_note" class="cert-form-control"
                        placeholder="VD: Đạt 85/100, đủ điều kiện tiếp tục theo học, đã ôn tập củng cố kiến thức...">
                </div>

                <div class="form-group" style="margin-bottom:20px">
                    <label class="modal-form-label">
                        <span class="modal-label-icon"><i class="fa fa-commenting-o"></i></span>
                        Ghi chú xếp lớp (lưu nội bộ & gửi thông báo học viên)
                    </label>
                    <textarea name="ghi_chu" id="readmit_ghi_chu" class="modal-textarea" rows="2"
                        placeholder="VD: Tiếp nhận học viên học lại tại lớp cùng khóa sau bảo lưu..."></textarea>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid #e2e8f0">
                    <button type="button" class="cert-btn-reset" onclick="closeReAdmitModal()"><i class="fa fa-times"></i> Hủy</button>
                    <button type="submit" class="btn-modal-create-submit" id="btn_submit_readmit">
                        <i class="fa fa-check-circle"></i> Xác nhận xếp lớp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="assignedClassModal" role="dialog" aria-modal="true" aria-labelledby="assignedClassModalTitle" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.56);z-index:10003;align-items:center;justify-content:center;padding:20px" onclick="if (event.target === this) closeAssignedClassModal()">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:480px;box-shadow:0 28px 72px rgba(15,23,42,.34);padding:22px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
            <h4 id="assignedClassModalTitle" style="margin:0;font-weight:700">Lớp đã xếp sau bảo lưu</h4>
            <button type="button" class="tl-modal-close-sm" aria-label="Đóng" onclick="closeAssignedClassModal()">&times;</button>
        </div>
        <div id="assignedClassName" style="font-size:16px;font-weight:700;color:#1e293b;margin-top:20px"></div>
        <div id="assignedClassCode" style="font-size:12px;color:#64748b;margin-top:4px"></div>
        <div id="assignedClassDate" style="font-size:12px;color:#64748b;margin-top:16px"></div>
        <div id="assignedClassNote" style="display:none;font-size:12px;color:#475569;margin-top:12px;padding:10px;background:#f8fafc;border-radius:8px;white-space:normal;overflow-wrap:anywhere"></div>
    </div>
</div>

<script>
window.openAssignedClassModal = function (reservationId) {
    const modal = document.getElementById('assignedClassModal');
    const name = document.getElementById('assignedClassName');
    const code = document.getElementById('assignedClassCode');
    const assignedDate = document.getElementById('assignedClassDate');
    const assignmentNote = document.getElementById('assignedClassNote');
    name.textContent = 'Đang tải thông tin lớp...';
    code.textContent = '';
    assignedDate.textContent = '';
    assignmentNote.style.display = 'none';
    assignmentNote.textContent = '';
    modal.style.display = 'flex';

    fetch('/admincp/center/bao-luu/' + encodeURIComponent(reservationId) + '/lop-da-xep')
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Không tải được thông tin lớp đã xếp.');
            }
            return response.json();
        })
        .then(function (data) {
            name.textContent = data.class_name || 'Chưa có thông tin lớp đích trong hồ sơ cũ';
            code.textContent = data.class_code ? 'Mã lớp: ' + data.class_code : '';
            assignedDate.textContent = data.assigned_at ? 'Ngày xếp lớp: ' + data.assigned_at : '';
            if (data.assignment_note) {
                assignmentNote.textContent = 'Thông tin tiếp nhận & xếp lớp: ' + data.assignment_note;
                assignmentNote.style.display = 'block';
            }
        })
        .catch(function (error) { name.textContent = error.message; });
};

window.closeAssignedClassModal = function () {
    document.getElementById('assignedClassModal').style.display = 'none';
};

window.openCreateReservationModal = function() {
    const modal = document.getElementById('createReservationModal');
    if (modal) {
        modal.querySelectorAll('.is-invalid').forEach(function(el) {
            el.classList.remove('is-invalid');
        });
        modal.querySelectorAll('.modal-field-error').forEach(function(el) {
            el.classList.remove('is-visible');
        });
        modal.style.display = 'flex';
    }
};

window.closeCreateReservationModal = function() {
    const modal = document.getElementById('createReservationModal');
    if (modal) {
        modal.style.display = 'none';
    }
};

window.setCreateReason = function(reason) {
    const textarea = document.getElementById('modal_ly_do');
    const errLyDo = document.getElementById('error_ly_do');
    if (textarea) {
        textarea.value = reason;
        textarea.classList.remove('is-invalid');
    }
    if (errLyDo) {
        errLyDo.classList.remove('is-visible');
    }
};

window.openReAdmitModal = function (data) {
    const modal = document.getElementById('reAdmitModal');
    if (!modal) {
        return;
    }
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[char]));

    document.getElementById('readmit_student_name').textContent = data.studentName;
    document.getElementById('readmit_student_meta').textContent = 'MSSV: ' + data.masv + (data.phone ? ' · SĐT: ' + data.phone : '') + (data.email ? ' · ' + data.email : '');
    document.getElementById('readmit_remaining_badge').textContent = 'Học lại sau bảo lưu';
    document.getElementById('readmit_subject_name').textContent = data.subjectName;
    document.getElementById('readmit_old_class').textContent = data.oldClassName;

    const warningBox = document.getElementById('readmit_assessment_warning');
    if (data.needsAssessment) {
        warningBox.style.display = 'block';
        document.getElementById('readmit_assessment_warning_text').textContent = 'Học viên đã bảo lưu ' + data.totalDays + ' ngày, vượt mốc cấu hình ' + data.assessmentThresholdDays + ' ngày. Vui lòng ghi nhận kết quả kiểm tra trước khi xếp lớp.';
    } else {
        warningBox.style.display = 'none';
    }

    const form = document.getElementById('readmit_form');
    if (form) {
        form.action = '/admincp/center/bao-luu/' + data.id + '/tiep-nhan';
    }

    document.getElementById('readmit_assessment_note').value = '';
    document.getElementById('readmit_ghi_chu').value = '';
    const errClass = document.getElementById('error_readmit_class');
    if (errClass) {
        errClass.classList.remove('is-visible');
    }
    const classSelect = document.getElementById('readmit_target_class_select');
    const classPicker = classSelect.closest('.center-form-select');
    classPicker.classList.remove('is-invalid');
    classSelect.innerHTML = '<option value="">-- Đang tải danh sách lớp học phù hợp... --</option>';
    window.CenterFormSelect?.sync(classSelect);
    const preview = document.getElementById('readmit_class_preview');
    preview.style.display = 'none';

    const conflictBox = document.getElementById('readmit_conflict_box');
    const conflictText = document.getElementById('readmit_conflict_text');
    const chkAllowConflict = document.getElementById('chk_allow_conflict');
    const courseHint = document.getElementById('readmit_course_hint');
    if (conflictBox) {
        conflictBox.style.display = 'none';
    }
    if (chkAllowConflict) {
        chkAllowConflict.checked = false;
    }
    courseHint.textContent = '';

    let classesMap = {};
    let availableClasses = [];

    function renderClassOptions() {
        const sameCourse = availableClasses.filter(c => c.is_same_course);
        const classOption = c => {
            const progressNote = c.completed_sessions == null
                ? 'chưa đủ lịch để xác định tiến độ'
                : Number(c.completed_sessions) === 0 ? 'chưa bắt đầu' : `đã diễn ra ${c.completed_sessions} buổi`;
            const label = `${c.label} · ${progressNote}${c.is_full ? ' [Hết chỗ]' : ''}`;
            return `<option value="${Number(c.id)}"${c.is_full ? ' disabled' : ''}>${escapeHtml(label)}</option>`;
        };

        classSelect.innerHTML = sameCourse.length
            ? '<option value="">-- Chọn lớp học phần tiếp nhận --</option>' + sameCourse.map(classOption).join('')
            : '<option value="">-- Chưa có lớp cùng khóa đang mở --</option>';
        window.CenterFormSelect?.sync(classSelect);
        courseHint.textContent = sameCourse.length
            ? 'Hiển thị các lớp cùng khóa học còn mở. Học viên học lại tại lớp tiếp nhận; điểm lớp cũ không chuyển sang lớp mới.'
            : 'Chưa có lớp cùng khóa học đang mở để tiếp nhận học viên.';
    }

    function showClassPreview(classId) {
        if (!classId || !classesMap[classId]) {
            preview.style.display = 'none';
            if (conflictBox) {
                conflictBox.style.display = 'none';
            }
            return;
        }
        const c = classesMap[classId];
        const gv = c.gv_name || 'Chưa phân công';
        const siso = `${c.si_so_hien_tai ?? 0}/${c.so_luong_toi_da ?? 0}`;
        const phong = c.phong || 'Trực tuyến/TBA';
        const lich = c.lich_hoc || 'Chưa xếp lịch';

        preview.innerHTML = `<strong>Học lại tại lớp cùng khóa</strong> · Giảng viên: <strong>${escapeHtml(gv)}</strong> · Sĩ số: <strong>${escapeHtml(siso)}</strong> · Phòng: <strong>${escapeHtml(phong)}</strong> · Lịch: <strong>${escapeHtml(lich)}</strong>`;
        preview.style.display = 'block';

        if (c.has_conflict) {
            if (conflictText) {
                conflictText.textContent = c.conflict_message || 'Lớp này bị trùng thời gian học với một lớp khác mà học viên đang theo học.';
            }
            if (conflictBox) {
                conflictBox.style.display = 'block';
            }
        } else {
            if (conflictBox) {
                conflictBox.style.display = 'none';
            }
            if (chkAllowConflict) {
                chkAllowConflict.checked = false;
            }
        }
    }

    fetch('/admincp/center/bao-luu/' + data.id + '/target-classes')
        .then(res => res.json())
        .then(classes => {
            if (!classes || classes.length === 0) {
                classSelect.innerHTML = '<option value="" style="color:#64748b !important; -webkit-text-fill-color:#64748b !important;">-- Chưa có lớp cùng khóa đang mở --</option>';
                window.CenterFormSelect?.sync(classSelect);
                return;
            }

            availableClasses = classes;
            classesMap = Object.fromEntries(classes.map(c => [c.id, c]));
            renderClassOptions();
        })
        .catch(() => {
            classSelect.innerHTML = '<option value="" style="color:#ef4444 !important; -webkit-text-fill-color:#ef4444 !important;">-- Lỗi khi tải danh sách lớp --</option>';
            window.CenterFormSelect?.sync(classSelect);
        });

    classSelect.onchange = function () {
        showClassPreview(classSelect.value);
        if (classSelect.value) {
            classPicker.classList.remove('is-invalid');
            if (errClass) {
                errClass.classList.remove('is-visible');
            }
        }
    };

    modal.style.display = 'flex';
};

window.closeReAdmitModal = function () {
    const modal = document.getElementById('reAdmitModal');
    if (modal) {
        modal.style.display = 'none';
    }
};

document.addEventListener('DOMContentLoaded', function() {
    const reFilterForm = document.getElementById('reAdmissionFilterForm');
    if (reFilterForm) {
        reFilterForm.querySelectorAll('select').forEach(function(select) {
            select.addEventListener('change', function() {
                reFilterForm.submit();
            });
        });
    }

    const readmitForm = document.getElementById('readmit_form');
    if (readmitForm) {
        readmitForm.addEventListener('submit', function (e) {
            const select = document.getElementById('readmit_target_class_select');
            const err = document.getElementById('error_readmit_class');
            if (!select || !select.value) {
                e.preventDefault();
                if (select) {
                    select.closest('.center-form-select').classList.add('is-invalid');
                }
                if (err) {
                    err.classList.add('is-visible');
                }
                return false;
            }

            const conflictBox = document.getElementById('readmit_conflict_box');
            const chkAllow = document.getElementById('chk_allow_conflict');
            if (conflictBox && conflictBox.style.display !== 'none' && chkAllow && !chkAllow.checked) {
                e.preventDefault();
                conflictBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                conflictBox.style.outline = '2px solid #d97706';
                setTimeout(function () { conflictBox.style.outline = 'none'; }, 2000);
                alert('Lớp học này bị trùng thời khóa biểu với lớp khác của học viên. Vui lòng tick chọn xác nhận đã thỏa thuận trước khi xếp lớp!');
                return false;
            }
        });
    }

    const filterForm = document.getElementById('reservationFilterForm');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(function(select) {
            select.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    }

    const mInput = document.getElementById('modal_masv_search');
    const mHidden = document.getElementById('modal_masv_hidden');
    const mDropdown = document.getElementById('modal_masv_dropdown');
    const mInfo = document.getElementById('modal_masv_selected_info');
    const mClassContainer = document.getElementById('modal_classes_container');
    const mClassActions = document.getElementById('modal_class_actions');
    const mBtnSelectAll = document.getElementById('modal_btn_select_all');
    const mBtnDeselectAll = document.getElementById('modal_btn_deselect_all');
    const errMasv = document.getElementById('error_masv');
    const errClasses = document.getElementById('error_classes');
    const errDates = document.getElementById('error_dates');
    const errLyDo = document.getElementById('error_ly_do');
    const lyDoInput = document.getElementById('modal_ly_do');
    const resForm = document.getElementById('modal_reservation_form');
    let mTimer = null;

    if (!mInput || !mHidden || !mDropdown || !mClassContainer) {
        return;
    }

    function closeMDropdown() {
        mDropdown.style.display = 'none';
        mDropdown.innerHTML = '';
    }

    function loadMStudentClasses(masv) {
        mClassContainer.innerHTML = '<div style="color:#64748b;padding:12px"><i class="fa fa-spinner fa-spin"></i> Đang tải danh sách lớp học...</div>';
        if (mClassActions) {
            mClassActions.style.display = 'none';
        }

        fetch('/admincp/center/bao-luu/hoc-vien/classes?masv=' + encodeURIComponent(masv))
            .then(r => r.json())
            .then(function (data) {
                if (!data || !data.length) {
                    mClassContainer.innerHTML = '<div style="color:#ef4444;padding:12px;background:#fef2f2;border-radius:8px">⚠ Học viên này hiện không có lớp học phần nào đang theo học.</div>';
                    return;
                }

                let html = '';
                data.forEach(function (cls) {
                    const attended = cls.so_buoi_da_hoc || 0;
                    const total = cls.total_sessions || 0;
                    const reserved = cls.so_lan_da_bao_luu || 0;
                    const maxCount = cls.so_lan_bao_luu_cho_phep || 2;
                    const maxDays = cls.so_ngay_bao_luu_cho_phep || 90;

                    html += '<label style="display:flex;align-items:flex-start;gap:12px;padding:12px 14px;background:#ffffff;border:1px solid #cbd5e1;border-radius:10px;margin-bottom:8px;cursor:pointer;text-align:left;transition:all 0.2s ease;">'
                        + '<input type="checkbox" name="center_lhp_ids[]" value="' + cls.id + '" style="width:18px;height:18px;accent-color:var(--primary-color,#1E3A8A);margin-top:2px;cursor:pointer;">'
                        + '<div style="flex:1">'
                        + '<div style="font-weight:700;color:#0f172a;font-size:13px">' + cls.ten_lop + (cls.ma_lop ? ' <span style="font-size:11px;color:#64748b">(' + cls.ma_lop + ')</span>' : '') + '</div>'
                        + '<div style="font-size:11px;color:#475569;margin-top:4px;display:flex;gap:12px;flex-wrap:wrap;">'
                        + '<span>📖 Đã học: <strong>' + attended + '/' + total + '</strong> buổi</span>'
                        + '<span>⏸ Đã bảo lưu: <strong>' + reserved + '/' + maxCount + '</strong> lần</span>'
                        + '<span>⏱ Tối đa: <strong>' + maxDays + '</strong> ngày</span>'
                        + '</div>'
                        + '</div>'
                        + '</label>';
                });

                mClassContainer.innerHTML = html;
                if (data.length > 1 && mClassActions) {
                    mClassActions.style.display = 'block';
                }
            })
            .catch(function () {
                mClassContainer.innerHTML = '<div style="color:#ef4444;padding:12px">Lỗi tải danh sách lớp học. Vui lòng thử lại.</div>';
            });
    }

    function selectMStudent(masv, hodem, ten) {
        mInput.value = masv + ' - ' + hodem + ' ' + ten;
        mHidden.value = masv;
        mInput.classList.remove('is-invalid');
        if (errMasv) {
            errMasv.classList.remove('is-visible');
        }
        mInfo.style.display = 'block';
        mInfo.innerHTML = '✓ Đã chọn: <strong>' + hodem + ' ' + ten + '</strong> &nbsp;·&nbsp; <code style="background:#dcfce7;padding:2px 6px;border-radius:6px;font-weight:700;color:#166534">' + masv + '</code>';
        closeMDropdown();
        loadMStudentClasses(masv);
    }

    function loadMStudents() {
        const q = mInput.value.trim();

        fetch('/admincp/center/bao-luu/hoc-vien/search?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(function (data) {
                if (!data.length) {
                    mDropdown.innerHTML = '<div style="padding:10px 14px;color:#94a3b8;font-size:13px">Không tìm thấy học viên nào phù hợp</div>';
                    mDropdown.style.display = 'block';
                    return;
                }

                let html = '';
                data.forEach(function (sv) {
                    html += '<div class="sv-item-modal" data-masv="' + sv.masv + '" data-hodem="' + (sv.hodem || '') + '" data-ten="' + (sv.ten || '') + '" '
                        + 'style="padding:10px 14px;cursor:pointer;border-bottom:1px solid #f1f5f9;font-size:13px;display:flex;align-items:center;gap:10px">'
                        + '<code style="background:#f1f5f9;color:#334155;padding:2px 6px;border-radius:6px;font-size:11px;font-weight:700">' + sv.masv + '</code>'
                        + '<span style="color:#1e293b;font-weight:600">' + (sv.hodem ? sv.hodem + ' ' : '') + sv.ten + '</span>'
                        + (sv.email ? '<span style="color:#94a3b8;font-size:12px;margin-left:auto">' + sv.email + '</span>' : '')
                        + '</div>';
                });

                mDropdown.innerHTML = html;
                mDropdown.style.display = 'block';

                mDropdown.querySelectorAll('.sv-item-modal').forEach(function (el) {
                    el.addEventListener('mouseenter', function () { this.style.background = '#f8fafc'; });
                    el.addEventListener('mouseleave', function () { this.style.background = ''; });
                    el.addEventListener('click', function () {
                        selectMStudent(this.dataset.masv, this.dataset.hodem, this.dataset.ten);
                    });
                });
            });
    }

    mInput.addEventListener('focus', function () { loadMStudents(); });
    mInput.addEventListener('click', function () { loadMStudents(); });
    mInput.addEventListener('input', function () {
        mHidden.value = '';
        mInfo.style.display = 'none';
        clearTimeout(mTimer);
        mTimer = setTimeout(function () { loadMStudents(); }, 200);
    });

    mClassContainer.addEventListener('change', function (e) {
        if (e.target && e.target.type === 'checkbox') {
            const anyChecked = mClassContainer.querySelectorAll('input[name="center_lhp_ids[]"]:checked').length > 0;
            if (anyChecked) {
                mClassContainer.classList.remove('is-invalid');
                if (errClasses) {
                    errClasses.classList.remove('is-visible');
                }
            }
        }
    });

    if (mBtnSelectAll) {
        mBtnSelectAll.addEventListener('click', function () {
            mClassContainer.querySelectorAll('input[type="checkbox"]').forEach(ch => ch.checked = true);
            mClassContainer.classList.remove('is-invalid');
            if (errClasses) {
                errClasses.classList.remove('is-visible');
            }
        });
    }

    if (mBtnDeselectAll) {
        mBtnDeselectAll.addEventListener('click', function () {
            mClassContainer.querySelectorAll('input[type="checkbox"]').forEach(ch => ch.checked = false);
        });
    }

    if (lyDoInput) {
        lyDoInput.addEventListener('input', function () {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                if (errLyDo) {
                    errLyDo.classList.remove('is-visible');
                }
            }
        });
    }

    function validateDateRangeRealtime() {
        const startVal = document.getElementById('modal_ngay_bat_dau')?.value;
        const endVal = document.getElementById('modal_ngay_ket_thuc')?.value;
        const startVis = document.getElementById('modal_ngay_bat_dau_visible');
        const endVis = document.getElementById('modal_ngay_ket_thuc_visible');

        if (startVal && endVal && endVal >= startVal) {
            if (startVis) {
                startVis.classList.remove('is-invalid');
            }
            if (endVis) {
                endVis.classList.remove('is-invalid');
            }
            if (errDates) {
                errDates.classList.remove('is-visible');
            }
        }
    }

    ['modal_ngay_bat_dau', 'modal_ngay_ket_thuc', 'modal_ngay_bat_dau_visible', 'modal_ngay_ket_thuc_visible'].forEach(function(id) {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', validateDateRangeRealtime);
            el.addEventListener('input', validateDateRangeRealtime);
        }
    });

    if (resForm) {
        resForm.addEventListener('submit', function (e) {
            e.preventDefault();

            let isValid = true;
            let firstInvalidEl = null;

            const masvVal = mHidden.value.trim();
            if (!masvVal) {
                isValid = false;
                mInput.classList.add('is-invalid');
                if (errMasv) {
                    errMasv.classList.add('is-visible');
                }
                if (!firstInvalidEl) {
                    firstInvalidEl = mInput;
                }
            } else {
                mInput.classList.remove('is-invalid');
                if (errMasv) {
                    errMasv.classList.remove('is-visible');
                }
            }

            const checkedLhp = resForm.querySelectorAll('input[name="center_lhp_ids[]"]:checked');
            if (!checkedLhp || checkedLhp.length === 0) {
                isValid = false;
                mClassContainer.classList.add('is-invalid');
                if (errClasses) {
                    errClasses.classList.add('is-visible');
                }
                if (!firstInvalidEl) {
                    firstInvalidEl = mClassContainer;
                }
            } else {
                mClassContainer.classList.remove('is-invalid');
                if (errClasses) {
                    errClasses.classList.remove('is-visible');
                }
            }

            const startVal = document.getElementById('modal_ngay_bat_dau')?.value;
            const endVal = document.getElementById('modal_ngay_ket_thuc')?.value;
            const startVis = document.getElementById('modal_ngay_bat_dau_visible');
            const endVis = document.getElementById('modal_ngay_ket_thuc_visible');

            if (!startVal || !endVal) {
                isValid = false;
                if (!startVal && startVis) {
                    startVis.classList.add('is-invalid');
                }
                if (!endVal && endVis) {
                    endVis.classList.add('is-invalid');
                }
                if (errDates) {
                    errDates.innerHTML = '<i class="fa fa-exclamation-circle"></i> Vui lòng chọn đầy đủ ngày bắt đầu và ngày kết thúc';
                    errDates.classList.add('is-visible');
                }
                if (!firstInvalidEl) {
                    firstInvalidEl = startVis || endVis;
                }
            } else if (endVal < startVal) {
                isValid = false;
                if (startVis) {
                    startVis.classList.add('is-invalid');
                }
                if (endVis) {
                    endVis.classList.add('is-invalid');
                }
                if (errDates) {
                    errDates.innerHTML = '<i class="fa fa-exclamation-circle"></i> Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu';
                    errDates.classList.add('is-visible');
                }
                if (!firstInvalidEl) {
                    firstInvalidEl = endVis;
                }
            } else {
                if (startVis) {
                    startVis.classList.remove('is-invalid');
                }
                if (endVis) {
                    endVis.classList.remove('is-invalid');
                }
                if (errDates) {
                    errDates.classList.remove('is-visible');
                }
            }

            const lyDoVal = (lyDoInput ? lyDoInput.value.trim() : '');
            if (!lyDoVal) {
                isValid = false;
                if (lyDoInput) {
                    lyDoInput.classList.add('is-invalid');
                }
                if (errLyDo) {
                    errLyDo.classList.add('is-visible');
                }
                if (!firstInvalidEl) {
                    firstInvalidEl = lyDoInput;
                }
            } else {
                if (lyDoInput) {
                    lyDoInput.classList.remove('is-invalid');
                }
                if (errLyDo) {
                    errLyDo.classList.remove('is-visible');
                }
            }

            if (!isValid) {
                if (firstInvalidEl) {
                    firstInvalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof firstInvalidEl.focus === 'function') {
                        firstInvalidEl.focus();
                    }
                }
                return false;
            }

            resForm.submit();
        });
    }

    document.addEventListener('click', function (e) {
        if (!mInput.contains(e.target) && !mDropdown.contains(e.target)) {
            closeMDropdown();
        }
    });
});
</script>
@stop
