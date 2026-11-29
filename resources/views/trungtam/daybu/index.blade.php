@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Quản lý Lịch Dạy Bù & Học Bù')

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

    .dn-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        box-sizing: border-box;
    }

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
        padding: 6px 14px;
        gap: 6px;
        transition: background .15s ease, border-color .15s ease, box-shadow .15s ease, transform .15s ease;
        white-space: nowrap;
    }
    .dn-btn-action:hover { box-shadow: 0 4px 10px rgba(15, 23, 42, .08); transform: translateY(-1px); }
    .dn-btn-reject { background: #fff7f7; border-color: #fecaca; color: #c24141; }
    .dn-btn-reject:hover { background: #fee2e2; border-color: #fca5a5; }

    .dn-empty {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .dn-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
    }
    .dn-modal-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        max-width: 580px;
        width: 100%;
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
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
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
        max-height: 80vh;
        overflow-y: auto;
    }
    .db-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .db-form-label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .db-input, .db-select, .db-textarea {
        box-sizing: border-box;
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
        background: #f8fafc;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
    }
    .db-select option {
        background: #ffffff;
        color: #0f172a;
    }
    textarea.db-textarea {
        height: auto;
        padding: 10px 14px;
    }
    .db-input:focus, .db-select:focus, .db-textarea:focus {
        border-color: var(--primary-color, #1E3A8A);
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
        background-color: #ffffff;
    }
    .db-input.is-invalid, .db-select.is-invalid, .center-ss__button.is-invalid, .center-form-select__button.is-invalid, .center-form-date-visible.is-invalid {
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

    .dn-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 20px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }
    .dn-modal-btn {
        box-sizing: border-box;
        height: 40px;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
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
        background: var(--primary-color, #1E3A8A);
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
    }
    .dn-modal-btn-submit:hover {
        background: var(--primary-dark, #172554);
        transform: translateY(-1px);
    }
</style>

<div class="dn-page">

    {{-- Header Component --}}
    <x-center.page-header
        title="Quản lý Lịch Dạy Bù & Học Bù"
        description="Lập và xếp lịch dạy bù cho các lớp học phần thuộc Trung tâm đào tạo"
        icon="fa-calendar-plus-o"
        action-label="Tạo Lịch Dạy Bù Mới"
        action-icon="fa-plus-circle"
        action-on-click="openCreateModal()"
    />

    {{-- Stats Cards Component --}}
    @php
        $statCards = [
            [
                'count' => $stats['total'] ?? 0,
                'label' => 'Tổng số buổi bù',
                'icon' => 'fa-list-alt',
                'type' => 'primary',
            ],
            [
                'count' => $stats['upcoming'] ?? 0,
                'label' => 'Buổi bù sắp tới',
                'icon' => 'fa-clock',
                'type' => 'warning',
            ],
            [
                'count' => $stats['completed'] ?? 0,
                'label' => 'Buổi bù hoàn thành',
                'icon' => 'fa-check-circle',
                'type' => 'success',
            ],
        ];
    @endphp
    <div id="dayBuStatsContainer">
        <x-center.stat-cards :items="$statCards" />
    </div>

    {{-- Filter Bar Component --}}
    <x-center.filter-bar
        id="dayBuFilterForm"
        :action="route('ad.center.daybu.index')"
        title="Bộ lọc lịch dạy bù"
        search-name="search"
        search-label="Từ khóa"
        :search-value="request('search', '')"
        search-placeholder="Nhập tên lớp, mã lớp hoặc tên GV..."
        :reset-url="route('ad.center.daybu.index')"
    >
        <x-slot:fields>
            @php
                $filterClassOptions = [];
                $selectedClassLabel = '-- Tất cả lớp học --';
                foreach($classes as $c) {
                    $val = (string)$c->id;
                    $label = $c->ten_lop . ' (' . $c->ma_lop . ')';
                    if ((string)request('center_lhp_id') === $val) {
                        $selectedClassLabel = $label;
                    }
                    $filterClassOptions[] = [
                        'value' => $val,
                        'label' => $label,
                        'title' => $label,
                        'attributes' => []
                    ];
                }

                $filterTeacherOptions = [];
                $selectedTeacherLabel = '-- Tất cả giảng viên --';
                foreach($teachers as $t) {
                    $val = (string)$t->id;
                    $label = $t->ho_ten;
                    if ((string)request('gv_id') === $val) {
                        $selectedTeacherLabel = $label;
                    }
                    $filterTeacherOptions[] = [
                        'value' => $val,
                        'label' => $label,
                        'title' => $label,
                        'attributes' => []
                    ];
                }
            @endphp
            <x-center.form-select
                id="center_lhp_id"
                name="center_lhp_id"
                label="Lớp học phần"
                :options="$filterClassOptions"
                :selected="(string)request('center_lhp_id', '')"
                :selected-label="$selectedClassLabel"
                placeholder="-- Tất cả lớp học --"
            />
            <x-center.form-select
                id="gv_id"
                name="gv_id"
                label="Giảng viên"
                :options="$filterTeacherOptions"
                :selected="(string)request('gv_id', '')"
                :selected-label="$selectedTeacherLabel"
                placeholder="-- Tất cả giảng viên --"
            />
            <div>
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date id="tu_ngay" name="tu_ngay" value="{{ request('tu_ngay') }}" />
            </div>
            <div>
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date id="den_ngay" name="den_ngay" value="{{ request('den_ngay') }}" />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <style>
        tr.db-focus-row td { animation: dbFocusFade 3s ease 1; background: #fdf3f3; }
        tr.db-focus-row td:first-child { box-shadow: inset 3px 0 #1E3A8A; }
        @keyframes dbFocusFade { 0%, 60% { background: #f6dcdc; } 100% { background: #fdf3f3; } }
    </style>

    {{-- Main Panel Container for AJAX --}}
    <div id="dayBuTableContainer">
        @include('trungtam.daybu.partials.table')
    </div>

    {{-- Prepare Modal Options --}}
    @php
        $modalClassOptions = [];
        foreach($modalClasses as $c) {
            $modalClassOptions[] = [
                'value' => (string)$c->id,
                'label' => $c->ten_lop . ' (' . $c->ma_lop . ')',
                'title' => $c->ten_lop,
                'keywords' => mb_strtolower($c->ten_lop . ' ' . $c->ma_lop),
                'attributes' => []
            ];
        }

        $modalHinhThucOptions = [
            ['value' => 'offline', 'label' => '🏫 Tại lớp (Offline)', 'title' => 'Tại lớp (Offline)', 'attributes' => []],
            ['value' => 'zoom', 'label' => '🎥 Trực tuyến - Zoom (Tự động)', 'title' => 'Trực tuyến - Zoom (Tự động)', 'attributes' => []],
            ['value' => 'bbb', 'label' => '🏫 Trực tuyến - BigBlueButton (BBB)', 'title' => 'Trực tuyến - BigBlueButton (BBB)', 'attributes' => []],
        ];
    @endphp

    {{-- Modal Create Day Bu --}}
    <div class="dn-modal-overlay" id="modalCreateDayBu" style="display: none;">
        <div class="dn-modal-card">
            <div class="dn-modal-header">
                <h3 class="dn-modal-title">
                    <i class="fa fa-calendar-plus-o" style="color:var(--primary-color)"></i>
                    <span>Tạo Lịch Dạy Bù Mới</span>
                </h3>
                <button type="button" class="dn-modal-close" onclick="closeCreateModal()">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="dn-modal-body">
                <form id="formCreateDayBu" onsubmit="submitFormCreateDayBu(event)">
                    @csrf
                    <input type="hidden" name="ignore_conflict" id="inputIgnoreConflict" value="0">

                    <div class="db-form-group">
                        <label class="db-form-label">Chọn lớp học phần <span style="color:#ef4444">*</span></label>
                        <x-center.searchable-select
                            id="selectClass"
                            name="center_lhp_id"
                            :options="$modalClassOptions"
                            placeholder="-- Chọn lớp học --"
                            selected-label="-- Chọn lớp học --"
                            search-placeholder="Gõ tên lớp hoặc mã lớp để tìm..."
                        />
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label">Đơn nghỉ cần bù (Tuỳ chọn)</label>
                        <x-center.form-select
                            id="selectLeaveRequest"
                            name="gv_baonghi_id"
                            :options="[]"
                            placeholder="-- Chọn đơn nghỉ (hoặc để trống nếu bù đột xuất) --"
                            selected-label="-- Chọn đơn nghỉ (hoặc để trống nếu bù đột xuất) --"
                        />
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label">Giảng viên dạy bù <span style="color:#ef4444">*</span></label>
                        <x-center.searchable-select
                            id="selectTeacher"
                            name="gv_id"
                            :options="[]"
                            placeholder="-- Chọn lớp học trước --"
                            selected-label="-- Chọn lớp học trước --"
                            search-placeholder="Gõ họ tên hoặc email để tìm..."
                        />
                        <div class="db-form-hint" style="margin-top:6px;font-size:12px;color:#b45309;background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:6px 10px;">
                            <i class="fa fa-info-circle"></i> Chỉ giảng viên được phân công dạy lớp này mới được dạy bù. Chọn lớp trước, danh sách sẽ hiện đúng giảng viên của lớp.
                        </div>
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label">Hình thức học <span style="color:#ef4444">*</span></label>
                        <x-center.form-select
                            id="selectHinhThuc"
                            name="hinh_thuc"
                            :options="$modalHinhThucOptions"
                            selected="offline"
                            selected-label="🏫 Tại lớp (Offline)"
                        />
                    </div>

                    <div class="db-form-group" id="groupPhongHoc">
                        <label class="db-form-label">Số phòng học</label>
                        <input type="text" name="phong_hoc" id="inputPhongHoc" class="db-input" placeholder="Ví dụ: P.201, A2">
                    </div>

                    <div class="db-form-group" id="groupLinkMeeting" style="display: none;">
                        <label class="db-form-label" id="lblLinkMeeting">Link meeting trực tuyến</label>
                        <input type="url" name="link_meeting" id="inputLinkMeeting" class="db-input" placeholder="https://meet.google.com/xyz...">
                    </div>

                    <div id="groupOnlineNote" style="display: none; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 10px 14px; font-size: 12.5px; color: #1e40af; margin-bottom: 16px;">
                        <i class="fa fa-info-circle"></i> <span id="txtOnlineNote">Hệ thống sẽ tự động gán phòng họp khi đến giờ.</span>
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label">Ngày học bù <span style="color:#ef4444">*</span></label>
                        <x-center.form-date id="create_ngay_bu" name="ngay_bu" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required="true" />
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div class="db-form-group">
                            <label class="db-form-label">Giờ bắt đầu <span style="color:#ef4444">*</span></label>
                            <input type="time" name="gio_bat_dau" id="inputGioBatDau" class="db-input" required>
                        </div>
                        <div class="db-form-group">
                            <label class="db-form-label">Giờ kết thúc <span style="color:#ef4444">*</span></label>
                            <input type="time" name="gio_ket_thuc" id="inputGioKetThuc" class="db-input" required>
                        </div>
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label">Ghi chú / Nội dung học bù</label>
                        <textarea name="noi_dung" rows="2" class="db-textarea" placeholder="Nhập ghi chú hoặc nội dung buổi bù..."></textarea>
                    </div>

                    <div id="boxConflictWarning" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:12px 14px;margin-bottom:18px">
                        <div style="color:#dc2626;font-weight:700;font-size:13.5px;margin-bottom:6px;display:flex;align-items:center;gap:6px">
                            <i class="fa fa-exclamation-triangle"></i> Cảnh báo trùng lịch học / lịch dạy
                        </div>
                        <div id="txtConflictMessage" style="color:#991b1b;font-size:13px;line-height:1.45;margin-bottom:10px"></div>
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#7f1d1d;font-weight:600;cursor:pointer">
                            <input type="checkbox" id="chkConfirmConflict" onchange="onConfirmConflictChange(this.checked)">
                            Vẫn tiếp tục xếp lịch bù (Đã thỏa thuận riêng với GV / Lớp)
                        </label>
                    </div>

                    <div class="dn-modal-footer" style="padding: 16px 0 0 0; background: transparent; border-top: none;">
                        <button type="button" class="dn-modal-btn dn-modal-btn-cancel" onclick="closeCreateModal()">Hủy bỏ</button>
                        <button type="submit" class="dn-modal-btn dn-modal-btn-submit" id="btnSubmitDayBu">
                            <i class="fa fa-check-circle"></i> Xác Nhận Tạo Lịch Bù
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="dn-modal-overlay" id="dbSuccessModal" style="display: {{ session('flash_message') ? 'flex' : 'none' }};">
        <div class="dn-modal-card" style="max-width: 420px; text-align: center; padding: 32px 24px;">
            <div style="width: 64px; height: 64px; background: #ecfdf5; color: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px;">
                <i class="fa fa-check-circle"></i>
            </div>
            <h3 style="margin: 0 0 10px; font-size: 20px; font-weight: 800; color: #0f172a;">Thành công!</h3>
            <p id="txtSuccessModalMsg" style="margin: 0 0 24px; font-size: 14px; color: #64748b; line-height: 1.55;">
                {{ session('flash_message') ?: 'Tạo lịch dạy bù thành công và đã gửi thông báo đến Giảng viên & Học viên!' }}
            </p>
            <button type="button" class="dn-modal-btn dn-modal-btn-submit" onclick="window.location.reload()" style="width:100%;justify-content:center;height:42px;font-size:14px">
                Xác nhận
            </button>
        </div>
    </div>

    <div class="dn-modal-overlay" id="dbErrorModal" style="display: {{ session('flash_error') ? 'flex' : 'none' }};">
        <div class="dn-modal-card" style="max-width: 420px; text-align: center; padding: 32px 24px;">
            <div style="width: 64px; height: 64px; background: #fef2f2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px;">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
            <h3 style="margin: 0 0 10px; font-size: 20px; font-weight: 800; color: #0f172a;">Có lỗi xảy ra</h3>
            <p id="txtErrorModalMsg" style="margin: 0 0 24px; font-size: 14px; color: #64748b; line-height: 1.55;">
                {{ session('flash_error') ?: 'Không thể hoàn tất thao tác. Vui lòng kiểm tra lại.' }}
            </p>
            <button type="button" class="dn-modal-btn dn-modal-btn-submit" onclick="document.getElementById('dbErrorModal').style.display='none'" style="width:100%;justify-content:center;background:#ef4444;height:42px;font-size:14px">
                Đóng
            </button>
        </div>
    </div>

    @include('center.partials.center_confirm_modal', [
        'id' => 'dayBuDeleteModal',
        'type' => 'danger',
        'icon' => 'fa-ban',
        'title' => 'Xác nhận hủy lịch dạy bù',
        'message' => 'Bạn có chắc chắn muốn hủy lịch dạy bù này không?',
        'cancelId' => 'dayBuDeleteCancel',
        'confirmId' => 'dayBuDeleteConfirm',
        'cancelText' => 'Quay lại',
        'confirmText' => 'Hủy lịch bù',
    ])
</div>

<script>
    let deleteDayBuId = null;
    let deleteDayBuSource = 'offline';

    function confirmDeleteDayBu(id, source, className, dateStr) {
        deleteDayBuId = id;
        deleteDayBuSource = source;
        const modal = document.getElementById('dayBuDeleteModal');
        const content = modal ? modal.querySelector('.center-confirm-content') : null;
        if (content) {
            content.textContent = `Bạn có chắc chắn muốn hủy lịch dạy bù lớp ${className} ngày ${dateStr} không?`;
        }
        if (modal) {
            modal.classList.add('is-visible');
        }
    }

    function closeDeleteDayBuModal() {
        deleteDayBuId = null;
        const modal = document.getElementById('dayBuDeleteModal');
        if (modal) {
            modal.classList.remove('is-visible');
        }
    }

    function openCreateModal() {
        document.getElementById('modalCreateDayBu').style.display = 'flex';
    }

    function clearDayBuErrors() {
        document.querySelectorAll('#modalCreateDayBu .is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('#modalCreateDayBu .cfg-error-text').forEach(el => {
            el.remove();
        });
        document.getElementById('boxConflictWarning').style.display = 'none';
    }

    function markFieldError(elementId, message) {
        const el = document.getElementById(elementId);
        if (!el) return;

        let targetEl = el;
        let parentEl = el.closest('.db-form-group') || el.parentNode;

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

    function closeCreateModal() {
        document.getElementById('modalCreateDayBu').style.display = 'none';
        document.getElementById('formCreateDayBu').reset();
        clearDayBuErrors();
        document.getElementById('inputIgnoreConflict').value = '0';
        document.getElementById('selectLeaveRequest').disabled = true;
        document.getElementById('selectLeaveRequest').innerHTML = '<option value="">-- Chọn đơn nghỉ (hoặc để trống nếu bù đột xuất) --</option>';

        document.querySelectorAll('#modalCreateDayBu [data-center-searchable-select]').forEach(picker => {
            if (window.CenterSearchableSelect) window.CenterSearchableSelect.sync(picker);
        });
        document.querySelectorAll('#modalCreateDayBu [data-center-form-select]').forEach(picker => {
            if (window.CenterFormSelect) window.CenterFormSelect.sync(picker);
        });
    }

    function toggleHinhThuc(val) {
        const grpPhong = document.getElementById('groupPhongHoc');
        const grpLink = document.getElementById('groupLinkMeeting');
        const grpNote = document.getElementById('groupOnlineNote');
        const lblLink = document.getElementById('lblLinkMeeting');
        const inputLink = document.getElementById('inputLinkMeeting');
        const txtNote = document.getElementById('txtOnlineNote');

        if (val === 'offline') {
            grpPhong.style.display = 'block';
            grpLink.style.display = 'none';
            grpNote.style.display = 'none';
        } else if (val === 'zoom') {
            grpPhong.style.display = 'none';
            grpLink.style.display = 'block';
            lblLink.textContent = 'Link Zoom (Có thể để trống để hệ thống tự tạo)';
            inputLink.placeholder = 'https://zoom.us/j/... (Tùy chọn)';
            grpNote.style.display = 'block';
            txtNote.textContent = 'Hệ thống sẽ tự động cấp link phòng họp Zoom khi tạo lịch hoặc khi bắt đầu buổi học.';
        } else if (val === 'bbb') {
            grpPhong.style.display = 'none';
            grpLink.style.display = 'block';
            lblLink.textContent = 'Link BigBlueButton (Có thể để trống để tự động khởi tạo)';
            inputLink.placeholder = 'https://bbb.edu.vn/... (Tùy chọn)';
            grpNote.style.display = 'block';
            txtNote.textContent = 'Hệ thống sẽ tự động kết nối BigBlueButton (BBB) cho giảng viên & học viên vào lớp.';
        } else {
            grpPhong.style.display = 'none';
            grpLink.style.display = 'block';
            lblLink.textContent = 'Link meeting trực tuyến (Google Meet / Teams / URL)';
            inputLink.placeholder = 'https://meet.google.com/xyz...';
            grpNote.style.display = 'none';
        }
    }

    function syncFormSelect(el) {
        if (!el) return;
        const picker = el.closest('[data-center-form-select]');
        if (picker && window.CenterFormSelect) {
            window.CenterFormSelect.sync(picker);
        }
    }

    function setTeacherOptions(teachers, placeholder) {
        const selectTeacher = document.getElementById('selectTeacher');
        if (!selectTeacher) return;

        selectTeacher.innerHTML = '';
        selectTeacher.add(new Option(placeholder, ''));
        teachers.forEach(teacher => {
            const option = new Option(teacher.label, String(teacher.id));
            option.dataset.keywords = teacher.label.toLowerCase();
            selectTeacher.add(option);
        });
        selectTeacher.value = teachers.length ? String(teachers[0].id) : '';

        if (window.CenterSearchableSelect) {
            window.CenterSearchableSelect.sync(selectTeacher);
        }
    }

    function onClassSelected(classId) {
        const selectLeave = document.getElementById('selectLeaveRequest');
        if (!selectLeave) return;

        if (!classId) {
            selectLeave.disabled = true;
            selectLeave.innerHTML = '<option value="">-- Chọn đơn nghỉ (hoặc để trống nếu bù đột xuất) --</option>';
            syncFormSelect(selectLeave);
            setTeacherOptions([], '-- Chọn lớp học trước --');
            return;
        }

        setTeacherOptions([], 'Đang tải giảng viên của lớp...');

        fetch('/admincp/center/day-bu/ajax-get-teachers-and-leaves?center_lhp_id=' + classId)
            .then(res => res.json())
            .then(data => {
                const teachers = data.success && Array.isArray(data.teachers) ? data.teachers : [];
                setTeacherOptions(teachers, teachers.length ? '-- Chọn giảng viên của lớp --' : '-- Lớp chưa có giảng viên phụ trách --');

                if (data.success && data.leaves) {
                    selectLeave.disabled = false;
                    let html = '<option value="">-- Chọn đơn nghỉ (hoặc để trống nếu bù đột xuất) --</option>';
                    data.leaves.forEach(item => {
                        const d = new Date(item.ngay_nghi).toLocaleDateString('vi-VN');
                        html += `<option value="${item.id}" data-gv="${item.gv_id}">Đơn nghỉ ngày ${d} - GV: ${item.teacher_name} (${item.ly_do})</option>`;
                    });
                    selectLeave.innerHTML = html;
                } else {
                    selectLeave.innerHTML = '<option value="">-- Không có đơn nghỉ nào cần bù --</option>';
                }
                syncFormSelect(selectLeave);
            })
            .catch(err => {
                selectLeave.disabled = true;
                syncFormSelect(selectLeave);
            });
    }

    function loadDayBuTable(url) {
        const container = document.getElementById('dayBuTableContainer');
        if (!container) return;

        container.style.opacity = '0.5';
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            container.style.opacity = '1';
            if (data.success && data.html) {
                container.innerHTML = data.html;
                history.pushState(null, '', url);
            }
        })
        .catch(err => {
            container.style.opacity = '1';
            console.error('AJAX load error:', err);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const cancelBtn = document.getElementById('dayBuDeleteCancel');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', closeDeleteDayBuModal);
        }

        const confirmBtn = document.getElementById('dayBuDeleteConfirm');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                if (!deleteDayBuId) return;
                confirmBtn.disabled = true;
                const token = document.querySelector('meta[name="csrf-token"]')?.content
                    || '{{ csrf_token() }}';

                fetch(`/admincp/center/day-bu/${deleteDayBuId}/xoa`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ source: deleteDayBuSource })
                })
                .then(res => res.json())
                .then(data => {
                    confirmBtn.disabled = false;
                    closeDeleteDayBuModal();
                    if (data.success) {
                        loadDayBuTable(window.location.href);
                    } else {
                        document.getElementById('txtErrorModalMsg').textContent = data.message || 'Không thể hủy lịch bù.';
                        document.getElementById('dbErrorModal').style.display = 'flex';
                    }
                })
                .catch(err => {
                    confirmBtn.disabled = false;
                    closeDeleteDayBuModal();
                    document.getElementById('txtErrorModalMsg').textContent = 'Lỗi kết nối máy chủ.';
                    document.getElementById('dbErrorModal').style.display = 'flex';
                });
            });
        }

        const filterForm = document.getElementById('dayBuFilterForm');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(filterForm);
                const params = new URLSearchParams();
                for (const [key, val] of formData.entries()) {
                    if (val !== null && val.trim() !== '') {
                        params.append(key, val.trim());
                    }
                }
                const baseUrl = filterForm.getAttribute('action') || window.location.pathname;
                const targetUrl = baseUrl + (params.toString() ? '?' + params.toString() : '');
                loadDayBuTable(targetUrl);
            });

            const resetBtn = filterForm.querySelector('.center-filter-btn-reset');
            if (resetBtn) {
                resetBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    filterForm.reset();
                    filterForm.querySelectorAll('input, select').forEach(input => {
                        input.value = '';
                    });
                    filterForm.querySelectorAll('[data-center-form-select]').forEach(picker => {
                        if (window.CenterFormSelect) window.CenterFormSelect.sync(picker);
                    });
                    const baseUrl = filterForm.getAttribute('action') || window.location.pathname;
                    loadDayBuTable(baseUrl);
                });
            }
        }

        const tableContainer = document.getElementById('dayBuTableContainer');
        if (tableContainer) {
            tableContainer.addEventListener('click', function(e) {
                const link = e.target.closest('.center-pagination a');
                if (link && link.href) {
                    e.preventDefault();
                    loadDayBuTable(link.href);
                }
            });
        }

        const selClass = document.getElementById('selectClass');
        if (selClass) {
            selClass.addEventListener('change', function() {
                onClassSelected(this.value);
            });
        }

        const selHinhThuc = document.getElementById('selectHinhThuc');
        if (selHinhThuc) {
            selHinhThuc.addEventListener('change', function() {
                toggleHinhThuc(this.value);
            });
        }

        const selLeave = document.getElementById('selectLeaveRequest');
        if (selLeave) {
            selLeave.addEventListener('change', function() {
                const selectedOpt = this.options[this.selectedIndex];
                const gvId = selectedOpt.getAttribute('data-gv');
                if (gvId) {
                    const selectGv = document.getElementById('selectTeacher');
                    if (selectGv) {
                        selectGv.value = gvId;
                        selectGv.dispatchEvent(new Event('change'));
                        const picker = selectGv.closest('[data-center-searchable-select]');
                        if (picker && window.CenterSearchableSelect) {
                            window.CenterSearchableSelect.sync(picker);
                        }
                    }
                }
            });
        }
    });

    function onConfirmConflictChange(checked) {
        document.getElementById('inputIgnoreConflict').value = checked ? '1' : '0';
    }

    function submitFormCreateDayBu(e) {
        e.preventDefault();
        clearDayBuErrors();

        const classId = document.getElementById('selectClass')?.value;
        const gvId = document.getElementById('selectTeacher')?.value;
        const hinhThuc = document.getElementById('selectHinhThuc')?.value;
        const dateVal = document.getElementById('create_ngay_bu')?.value;
        const startTime = document.getElementById('inputGioBatDau')?.value;
        const endTime = document.getElementById('inputGioKetThuc')?.value;

        let hasError = false;

        if (!classId) {
            markFieldError('selectClass', 'Vui lòng chọn lớp học phần!');
            hasError = true;
        }
        if (!gvId) {
            markFieldError('selectTeacher', 'Vui lòng chọn giảng viên dạy bù!');
            hasError = true;
        }
        if (!hinhThuc) {
            markFieldError('selectHinhThuc', 'Vui lòng chọn hình thức học!');
            hasError = true;
        }
        if (!dateVal) {
            markFieldError('create_ngay_bu', 'Vui lòng chọn ngày học bù!');
            hasError = true;
        }
        if (!startTime) {
            markFieldError('inputGioBatDau', 'Vui lòng nhập giờ bắt đầu!');
            hasError = true;
        }
        if (!endTime) {
            markFieldError('inputGioKetThuc', 'Vui lòng nhập giờ kết thúc!');
            hasError = true;
        }

        if (hasError) {
            return;
        }

        const form = document.getElementById('formCreateDayBu');
        const formData = new FormData(form);
        const btn = document.getElementById('btnSubmitDayBu');
        btn.disabled = true;

        fetch('/admincp/center/day-bu/tao', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            if (data.conflict) {
                document.getElementById('boxConflictWarning').style.display = 'block';
                document.getElementById('txtConflictMessage').textContent = data.message;
                markFieldError('create_ngay_bu', 'Ngày/giờ bù này bị trùng lịch');
                markFieldError('inputGioBatDau', 'Kiểm tra lại giờ dạy');
                markFieldError('inputGioKetThuc', 'Kiểm tra lại giờ dạy');
                return;
            }

            if (!data.success) {
                const msg = (data.message || '').toLowerCase();
                if (msg.includes('hinh_thuc') || msg.includes('hình thức')) {
                    markFieldError('selectHinhThuc', data.message);
                } else if (msg.includes('giảng viên') || msg.includes('gv')) {
                    markFieldError('selectTeacher', data.message);
                } else if (msg.includes('ngày') || msg.includes('ngay')) {
                    markFieldError('create_ngay_bu', data.message);
                } else {
                    markFieldError('selectClass', data.message || 'Có lỗi xảy ra khi tạo lịch bù.');
                }
                return;
            }

            document.getElementById('modalCreateDayBu').style.display = 'none';
            document.getElementById('txtSuccessModalMsg').textContent = data.message || 'Tạo lịch dạy bù thành công và đã gửi thông báo đến Giảng viên & Học viên!';
            document.getElementById('dbSuccessModal').style.display = 'flex';
        })
        .catch(err => {
            btn.disabled = false;
            document.getElementById('txtErrorModalMsg').textContent = 'Lỗi kết nối máy chủ.';
            document.getElementById('dbErrorModal').style.display = 'flex';
        });
    }
</script>
@endsection
