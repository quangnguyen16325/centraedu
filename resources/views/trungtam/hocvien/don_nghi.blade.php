@extends('trungtam.center_sv_master')

@section('title', 'Đơn xin nghỉ học')

@section('styles')
<style>
    .ctr-alert-success, .ctr-alert-error {
        display: none !important;
    }

    .center-form-select.is-invalid .center-form-select__button {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    .bl-container .center-form-select__button {
        border-radius: var(--bl-radius-md) !important;
        border: 1px solid #cbd5e1 !important;
        height: 46px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
    }

    .bl-container .center-form-select__menu {
        border-radius: var(--bl-radius-md) !important;
    }

    .bl-container .center-form-select.is-disabled .center-form-select__button {
        cursor: not-allowed;
        color: #94a3b8;
        background: #f8fafc !important;
    }

    .air-datepicker {
        --adp-accent-color: var(--bl-primary) !important;
        --adp-cell-background-color-selected: var(--bl-primary) !important;
        --adp-cell-color-selected: #ffffff !important;
    }

    .bl-container .center-form-date input {
        border-radius: var(--bl-radius-md) !important;
        height: 46px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        border: 1px solid #cbd5e1 !important;
        padding-left: 16px !important;
    }

    .bl-container .center-form-date input:focus {
        border-color: var(--bl-primary) !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
    }

    .bl-container .center-form-date.is-invalid input {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    :root {
        --bl-primary: var(--primary-color, #1E3A8A);
        --bl-primary-hover: var(--primary-dark, #172554);
        --bl-radius-lg: 16px;
        --bl-radius-md: 12px;
        --bl-radius-sm: 8px;
        --bl-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --bl-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
    }

    .bl-container {
        font-family: 'Inter', system-ui, sans-serif;
        -webkit-font-smoothing: antialiased;
        color: #1e293b;
    }

    .bl-card {
        background: #ffffff;
        border-radius: var(--bl-radius-lg);
        box-shadow: var(--bl-shadow);
        border: 1px solid #e2e8f0;
        margin-bottom: 28px;
        overflow: hidden;
    }

    .bl-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
    }

    .bl-card-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bl-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 16px;
        overflow-y: auto;
    }

    .bl-modal-card {
        background: #ffffff;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 520px;
        border-radius: 24px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.8);
        overflow: hidden;
        max-height: calc(100vh - 32px);
        animation: modalSlideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes modalSlideUp {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .bl-modal-header {
        padding: 24px 28px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #f1f5f9;
        background: #f8fafc;
    }

    .bl-modal-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bl-modal-close {
        border: none;
        background: transparent;
        font-size: 20px;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        transition: color 0.15s;
    }

    .bl-modal-close:hover {
        color: #475569;
    }

    .bl-modal-body {
        padding: 24px 28px 28px;
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    .bl-form-group {
        margin-bottom: 20px;
    }

    .bl-form-label {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .bl-input, .bl-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: var(--bl-radius-md);
        font-size: 14px;
        color: #1e293b;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        box-sizing: border-box;
    }

    .bl-input:focus, .bl-textarea:focus {
        outline: none;
        border-color: var(--bl-primary);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .bl-evidence-file {
        min-height: 46px;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: var(--bl-radius-md);
    }

    .bl-container .bl-evidence-file .center-form-file__btn {
        background: var(--bl-primary);
    }

    .bl-container .bl-evidence-file .center-form-file__btn:hover,
    .bl-container .bl-evidence-file .center-form-file__btn:focus,
    .bl-container .bl-evidence-file .center-form-file__btn:active {
        background: var(--bl-primary-hover);
    }

    .is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    .bl-error-text {
        color: #ef4444;
        font-size: 12.5px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 500;
    }

    .bl-chips {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .bl-chip {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 5px 12px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .bl-chip:hover {
        background: rgba(59, 130, 246, 0.1);
        border-color: var(--bl-primary);
        color: var(--bl-primary);
    }

    .bl-btn-submit-full {
        width: 100%;
        background: linear-gradient(135deg, var(--bl-primary) 0%, var(--bl-primary-hover) 100%);
        color: #ffffff;
        border: none;
        padding: 14px 28px;
        border-radius: var(--bl-radius-md);
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        text-align: center;
    }

    .bl-btn-submit-full:hover {
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
    }

    .bl-empty-state {
        text-align: center;
        padding: 48px 24px;
    }

    .bl-empty-icon {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .bl-table-wrap {
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-color: #cbd5e1 transparent;
        scrollbar-width: thin;
    }

    .bl-table-wrap::-webkit-scrollbar {
        height: 8px;
    }

    .bl-table-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .bl-table-wrap::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }

    .bl-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        text-align: left;
    }

    .bl-table th {
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1.5px solid #cbd5e1;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .bl-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .bl-table td.bl-col-wrap {
        white-space: normal !important;
        word-break: break-word !important;
    }

    .bl-table tbody tr:last-child td {
        border-bottom: none;
    }

    .bl-table tbody tr:hover {
        background: #f8fafc;
    }

    .bl-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 12px;
        min-width: 105px;
        height: 28px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        box-sizing: border-box;
    }

    .bl-badge-pending {
        background: #fef3c7;
        color: #d97706;
    }

    .bl-badge-approved {
        background: #d1fae5;
        color: #059669;
    }

    .bl-badge-rejected {
        background: #fee2e2;
        color: #dc2626;
    }

    .bl-evidence-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--bl-primary);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.15s;
    }

    .bl-evidence-link:hover {
        color: var(--bl-primary-hover);
        text-decoration: underline;
    }

    .bl-btn-cancel-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }
    .bl-btn-cancel-action:hover:not(:disabled) {
        background: #ffe4e6;
        color: #be123c;
        border-color: #fda4af;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(225, 29, 72, 0.15);
    }
    .bl-btn-cancel-action:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background: #f8fafc;
        color: #94a3b8;
        border-color: #cbd5e1;
        box-shadow: none;
    }
</style>
@endsection

@section('content')
<div class="col-md-12 bl-container">
    @php
        $classSelectOptions = $classes->map(fn($class) => [
            'value' => (string) $class->id,
            'label' => $class->ten_lop . ' (' . $class->ma_lop . ')',
            'title' => $class->ten_lop,
            'attributes' => [],
        ])->toArray();

        $statusSelectOptions = [
            ['value' => 'cho_duyet', 'label' => 'Chờ duyệt', 'title' => 'Chờ duyệt', 'attributes' => []],
            ['value' => 'dong_y', 'label' => 'Đã duyệt', 'title' => 'Đã duyệt', 'attributes' => []],
            ['value' => 'tu_choi', 'label' => 'Đã từ chối', 'title' => 'Đã từ chối', 'attributes' => []],
        ];
    @endphp


    <x-center.page-header
        title="Đơn Xin Nghỉ Học"
        description="Tạo đơn xin nghỉ phép gửi đến bộ phận quản lý đào tạo và theo dõi kết quả phê duyệt"
        icon="fa-envelope-o"
        action-label="Tạo đơn xin nghỉ mới"
        action-icon="fa-plus-circle"
        action-on-click="toggleCreateModal()"
    />

    <!-- Modal Form Xin Nghỉ -->
    <div class="bl-modal-overlay" id="blCreateModal" style="display: none;">
        <div class="bl-modal-card">
            <div class="bl-modal-header">   
                <h3 class="bl-modal-title">
                    <i class="fa fa-envelope-o" style="color:var(--bl-primary)"></i>
                    Tạo Đơn Xin Nghỉ Học
                </h3>
                <button type="button" class="bl-modal-close" onclick="toggleCreateModal()">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="bl-modal-body">
                <form action="{{ $hvBase }}/don-xin-nghi/gui" method="POST" enctype="multipart/form-data" id="formGuiDonNghi" novalidate>
                    @csrf

                    <div class="bl-form-group">
                        <label class="bl-form-label">Chọn lớp học xin nghỉ <span style="color:#ef4444">*</span></label>
                        @if($classes->isEmpty())
                            <div style="padding:12px 16px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#991b1b;font-size:13.5px">
                                <i class="fa fa-info-circle"></i> Bạn hiện không có lớp học nào đang hoạt động để xin nghỉ.
                            </div>
                        @else
                            <x-center.form-select
                                id="leave_center_lhp_id"
                                name="center_lhp_id"
                                :options="$classSelectOptions"
                                :selected="(string) old('center_lhp_id')"
                                placeholder="Chọn lớp học phần"
                                :required="true"
                                class="{{ $errors->has('center_lhp_id') ? 'is-invalid' : '' }}"
                            />
                            @error('center_lhp_id')
                                <span class="bl-error-text">
                                    <i class="fa fa-info-circle"></i> {{ $message }}
                                </span>
                            @enderror
                        @endif
                    </div>

                    <div class="bl-form-group">
                        <label class="bl-form-label">Buổi học xin nghỉ <span style="color:#ef4444">*</span></label>
                        <x-center.form-select
                            id="lich_day_id"
                            name="lich_day_id"
                            :options="[]"
                            :selected="(string) old('lich_day_id')"
                            placeholder="Vui lòng chọn lớp học trước"
                            :required="true"
                            class="{{ $errors->has('lich_day_id') ? 'is-invalid' : '' }}"
                        />
                        <small style="display:block;margin-top:6px;color:#64748b">Vui lòng gửi đơn ít nhất 2 tiếng trước giờ bắt đầu buổi học.</small>
                        @error('lich_day_id')
                            <span class="bl-error-text">
                                <i class="fa fa-info-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div id="leaveWarningBox" style="display:none;margin-top:14px;margin-bottom:20px;padding:12px 16px;border-radius:12px;font-size:13.5px;line-height:1.5"></div>

                    <div class="bl-form-group">
                        <label class="bl-form-label">Lý do xin nghỉ <span style="color:#ef4444">*</span></label>
                        <textarea name="ly_do" id="txtLyDo" rows="3" class="bl-textarea {{ $errors->has('ly_do') ? 'is-invalid' : '' }}" placeholder="Nhập lý do chi tiết..." required>{{ old('ly_do') }}</textarea>
                        @error('ly_do')
                            <span class="bl-error-text">
                                <i class="fa fa-info-circle"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="bl-form-group">
                        <label class="bl-form-label" for="leave_evidence_file">Tệp minh chứng đính kèm (Tuỳ chọn)</label>
                        <x-center.form-file
                            id="leave_evidence_file"
                            name="file_minh_chung"
                            accept=".jpg,.jpeg,.png,.gif,.pdf"
                            choose-label="Chọn tệp"
                            empty-label="Kéo thả tệp vào đây hoặc chọn tệp"
                            :drop-enabled="true"
                            class="bl-evidence-file {{ $errors->has('file_minh_chung') ? 'is-invalid' : '' }}"
                        />
                        @error('file_minh_chung')
                            <span class="bl-error-text">
                                <i class="fa fa-info-circle"></i> {{ $message }}
                            </span>
                        @enderror
                        <span style="font-size:12px;color:#64748b;display:block;margin-top:6px">Hỗ trợ file ảnh (jpg, png, gif) hoặc PDF (Tối đa 5MB).</span>
                    </div>

                    <div style="margin-top:28px">
                        <button type="submit" class="bl-btn-submit-full" @if($classes->isEmpty()) disabled style="opacity:0.6;cursor:not-allowed" @endif>
                            <i class="fa fa-paper-plane"></i> Gửi Đơn Xin Nghỉ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-center.filter-bar
        id="student-leave-filter"
        :action="$hvBase . '/don-xin-nghi'"
        title="Bộ lọc"
        :default-collapsed="!request()->hasAny(['center_lhp_id', 'trang_thai', 'tu_ngay', 'den_ngay', 'search'])"
        search-name=""
        :reset-url="$hvBase . '/don-xin-nghi'"
    >
        <x-slot:fields>
            <x-center.form-select
                id="filter_center_lhp_id"
                name="center_lhp_id"
                :options="$classSelectOptions"
                :selected="(string)request('center_lhp_id')"
                placeholder="Tất cả lớp"
                label="Lớp học"
            />

            <x-center.form-select
                id="filter_trang_thai"
                name="trang_thai"
                :options="$statusSelectOptions"
                :selected="request('trang_thai')"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />

            <div>
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date id="tu_ngay" name="tu_ngay" :value="request('tu_ngay')" />
            </div>

            <div>
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date id="den_ngay" name="den_ngay" :value="request('den_ngay')" />
            </div>

            <div style="flex: 2 1 200px; min-width: 180px; max-width: 280px;">
                <label class="center-filter-label">Từ khóa</label>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    maxlength="100"
                    placeholder="Nhập lý do hoặc mã/tên lớp..."
                    class="form-control"
                    style="height:38px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;padding:0 12px"
                >
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="bl-card">
        <div class="bl-card-header" style="background:#fff">
            <h3 class="bl-card-title">
                <i class="fa fa-list-ul" style="color:var(--bl-primary)"></i>
                Lịch Sử Đơn Xin Nghỉ Của Tôi
            </h3>
        </div>
        <div class="bl-table-wrap">
            @if($leaves->isEmpty())
                <div class="bl-empty-state">
                    <div class="bl-empty-icon">
                        <i class="fa fa-envelope-open-o"></i>
                    </div>
                    <h4 style="margin:0 0 6px 0;font-size:16px;color:#334155;font-weight:700">Chưa có đơn xin nghỉ nào</h4>
                    <p style="margin:0;font-size:13.5px;color:#64748b">
                        Nếu cần xin nghỉ học, hãy nhấn vào nút <strong>"Tạo đơn xin nghỉ mới"</strong> ở góc trên bên phải.
                    </p>
                </div>
            @else
                <table class="bl-table">
                    <thead>
                        <tr>
                            <th style="width:50px;text-align:center">STT</th>
                            <th>Lớp học</th>
                            <th>Ngày xin nghỉ</th>
                            <th>Lý do xin nghỉ</th>
                            <th>Minh chứng</th>
                            <th style="text-align:center">Ngày gửi đơn</th>
                            <th style="text-align:center">Trạng thái</th>
                            <th>Phản hồi phê duyệt</th>
                            <th style="text-align:center;width:110px">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $index => $l)
                            <tr>
                                <td style="text-align:center;font-weight:600;color:#64748b">
                                    {{ $index + 1 }}
                                </td>
                                <td>
                                    <div style="font-weight:700;color:#0f172a">{{ $l->ten_lop }}</div>
                                    <div style="font-size:12px;color:#64748b"><i class="fa fa-tag"></i> {{ $l->ma_lop }}</div>
                                </td>
                                <td style="font-weight:600;color:#1e293b">
                                    {{ $l->ngay_nghi_display }}
                                </td>
                                <td class="bl-col-wrap" style="min-width:220px;max-width:320px;color:#334155" title="{{ $l->ly_do }}">
                                    <div style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;word-break:break-word;line-height:1.5">
                                        {{ $l->ly_do }}
                                    </div>
                                </td>
                                <td>
                                    @if($l->evidence_url)
                                        <a href="{{ $l->evidence_url }}" target="_blank" class="bl-evidence-link">
                                            Xem minh chứng
                                        </a>
                                    @else
                                        <span style="color:#cbd5e1">—</span>
                                    @endif
                                </td>
                                <td style="text-align:center;color:#475569;font-size:13px">
                                    {{ $l->ngay_gui_display }}
                                </td>
                                <td style="text-align:center">
                                    <span class="bl-badge {{ $l->trang_thai_badge }}">
                                        <i class="fa {{ $l->trang_thai_icon }}"></i> {{ $l->trang_thai_label }}
                                    </span>
                                </td>
                                <td style="min-width:240px;white-space:nowrap">
                                    @if($l->trang_thai === 'tu_choi')
                                        <div style="font-size:12.5px;color:#dc2626;background:#fef2f2;border:1px solid #fecaca;padding:6px 12px;border-radius:8px;display:inline-block;white-space:nowrap" title="{{ $l->ghi_chu_duyet ?: 'Từ chối đơn' }}">
                                            <strong>Lý do từ chối:</strong> {{ $l->ghi_chu_duyet ?: 'Từ chối đơn' }}
                                        </div>
                                    @elseif($l->trang_thai === 'dong_y')
                                        <div style="font-size:12.5px;color:#059669;background:#ecfdf5;border:1px solid #a7f3d0;padding:6px 12px;border-radius:8px;display:inline-block;white-space:nowrap" title="{{ $l->ghi_chu_duyet ?: 'Đồng ý duyệt phép' }}">
                                            <strong>Phê duyệt:</strong> {{ $l->ghi_chu_duyet ?: 'Đồng ý duyệt phép' }}
                                        </div>
                                    @else
                                        <span style="color:#94a3b8;font-style:italic">Đang chờ xử lý...</span>
                                    @endif
                                </td>
                                <td style="text-align:center">
                                    @if($l->can_cancel)
                                        <form action="{{ $hvBase }}/don-xin-nghi/{{ $l->id }}/huy" method="POST" style="display:inline" class="bl-cancel-leave-form">
                                            @csrf
                                            <button type="submit" class="bl-btn-cancel-action" title="Hủy đơn xin nghỉ">
                                                <i class="fa fa-times-circle"></i>
                                                <span>Hủy đơn</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="bl-btn-cancel-action" disabled title="Đơn đã được xử lý, không thể hủy">
                                            <i class="fa fa-times-circle"></i>
                                            <span>Hủy đơn</span>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    @if($leaves->hasPages())
        <div style="margin-top: 20px;">
            <x-center.pagination :paginator="$leaves" :query="request()->query()" item-label="đơn xin nghỉ" />
        </div>
    @endif
    <!-- Modal Thông báo Thành công -->
    @if(session('flash_message'))
        <div class="bl-modal-overlay" id="blSuccessModal" style="display: flex;">
            <div class="bl-modal-card" style="max-width: 400px; text-align: center; padding: 32px 24px;">
                <div style="width: 64px; height: 64px; background: #eff6ff; color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 30px;">
                    <i class="fa fa-check-circle"></i>
                </div>
                <h3 style="margin: 0 0 10px; font-size: 20px; font-weight: 800; color: #0f172a;">Thông báo</h3>
                <p style="margin: 0 0 24px; font-size: 14.5px; color: #64748b; line-height: 1.5;">
                    {{ session('flash_message') }}
                </p>
                <button type="button" class="bl-btn-submit-full" onclick="closeSuccessModal()" style="margin: 0; width: 100%;">
                    Xác nhận
                </button>
            </div>
        </div>
        <script>
            function closeSuccessModal() {
                const successModal = document.getElementById('blSuccessModal');
                if (successModal) {
                    successModal.style.display = 'none';
                }
            }
        </script>
    @endif

    @if(session('flash_error'))
        <div class="bl-modal-overlay" id="blErrorModal" style="display: flex;">
            <div class="bl-modal-card" style="max-width: 400px; text-align: center; padding: 32px 24px;">
                <div style="width: 64px; height: 64px; background: #fef2f2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 30px;">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <h3 style="margin: 0 0 10px; font-size: 20px; font-weight: 800; color: #0f172a;">Có lỗi xảy ra</h3>
                <p style="margin: 0 0 24px; font-size: 14.5px; color: #64748b; line-height: 1.5;">
                    {{ session('flash_error') }}
                </p>
                <button type="button" class="bl-btn-submit-full" onclick="closeErrorModal()" style="margin: 0; width: 100%; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    Đóng
                </button>
            </div>
        </div>
        <script>
            function closeErrorModal() {
                const errModal = document.getElementById('blErrorModal');
                if (errModal) {
                    errModal.style.display = 'none';
                }
            }
        </script>
    @endif
    @include('center.partials.center_confirm_modal', [
        'id' => 'blCancelLeaveModal',
        'type' => 'danger',
        'icon' => 'fa-times-circle',
        'title' => 'Xác nhận hủy đơn xin nghỉ',
        'message' => 'Bạn có chắc chắn muốn hủy đơn xin nghỉ này không?',
        'cancelText' => 'Quay lại',
        'confirmId' => 'blConfirmCancelLeave',
        'confirmText' => 'Hủy đơn',
    ])
</div>
@endsection

@section('scripts')
<script>
    function setLeaveSelectDisabled(select, disabled) {
        if (!select) {
            return;
        }

        select.disabled = disabled;
        const picker = select.closest('[data-center-form-select]');
        const button = picker?.querySelector('.center-form-select__button');

        if (picker) {
            picker.classList.toggle('is-disabled', disabled);
        }

        if (button) {
            button.disabled = disabled;
        }
    }

    function toggleCreateModal() {
        const modal = document.getElementById('blCreateModal');
        if (modal.style.display === 'none') {
            modal.style.display = 'flex';
        } else {
            closeCreateModal();
        }
    }

    function closeCreateModal() {
        const modal = document.getElementById('blCreateModal');
        const form = document.getElementById('formGuiDonNghi');
        if (modal) {
            modal.style.display = 'none';
        }
        if (form) {
            form.reset();
            form.querySelector('[data-center-form-file-input]')?.dispatchEvent(new Event('change', { bubbles: true }));
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.bl-error-text').forEach(el => el.remove());
            const selectClass = form.querySelector('select[name="center_lhp_id"]');
            if (selectClass && window.CenterFormSelect) {
                window.CenterFormSelect.sync(selectClass);
            }
            const selectSession = form.querySelector('select[name="lich_day_id"]');
            if (selectSession) {
                selectSession.innerHTML = '<option value="">-- Vui lòng chọn lớp học trước --</option>';
                setLeaveSelectDisabled(selectSession, true);
                if (window.CenterFormSelect) {
                    window.CenterFormSelect.sync(selectSession);
                }
            }
        }
    }

    window.onclick = function(event) {
        const modal = document.getElementById('blCreateModal');
        if (event.target === modal) {
            closeCreateModal();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const cancelModal = document.getElementById('blCancelLeaveModal');
        const confirmCancelButton = document.getElementById('blConfirmCancelLeave');
        let pendingCancelForm = null;

        document.querySelectorAll('.bl-cancel-leave-form').forEach(function(cancelForm) {
            cancelForm.addEventListener('submit', function(event) {
                event.preventDefault();
                pendingCancelForm = cancelForm;
                cancelModal.style.removeProperty('display');
                cancelModal.classList.add('is-visible');
                cancelModal.setAttribute('aria-hidden', 'false');
                confirmCancelButton.focus();
            });
        });

        confirmCancelButton.addEventListener('click', function() {
            if (!pendingCancelForm) return;
            confirmCancelButton.disabled = true;
            pendingCancelForm.submit();
        });

        const form = document.getElementById('formGuiDonNghi');
        if (form) {
            const selectClass = form.querySelector('select[name="center_lhp_id"]');
            const selectSession = form.querySelector('select[name="lich_day_id"]');

            if (selectClass && window.CenterFormSelect) {
                window.CenterFormSelect.sync(selectClass);
            }
            if (selectSession && window.CenterFormSelect) {
                window.CenterFormSelect.sync(selectSession);
            }
            setLeaveSelectDisabled(selectSession, true);

            let currentSessionsData = [];
            let currentQuotaData = null;
            const warningBox = document.getElementById('leaveWarningBox');

            function updateLeaveWarning() {
                if (!warningBox) return;
                warningBox.style.display = 'none';
                warningBox.innerHTML = '';

                const selectedSessionParts = selectSession ? selectSession.value.split('|', 2) : [];
                const selectedSessionType = selectedSessionParts[0] || '';
                const selectedSessionId = parseInt(selectedSessionParts[1] || '0');
                let warnings = [];
                let isHighWarning = false;

                if (currentQuotaData && currentQuotaData.has_quota) {
                    const max = currentQuotaData.max_allowed;
                    const used = currentQuotaData.used_count;

                    if (!selectedSessionId) {
                        warnings.push('ℹ️ Lớp học này quy định nghỉ tối đa <strong>' + max + '</strong> buổi. Bạn đã xin nghỉ <strong>' + used + '</strong> buổi.');
                    } else {
                        const nextUsed = used + 1;
                        if (nextUsed > max) {
                            isHighWarning = true;
                            warnings.push('⚠️ <strong>Cảnh báo vượt mốc nghỉ:</strong> Lớp học quy định nghỉ tối đa <strong>' + max + '</strong> buổi. Bạn đã xin nghỉ <strong>' + used + '</strong> buổi. Đăng ký thêm buổi này sẽ là buổi thứ <strong>' + nextUsed + '/' + max + '</strong>.');
                        } else if (nextUsed === max) {
                            isHighWarning = true;
                            warnings.push('⚠️ <strong>Lưu ý hạn mức nghỉ:</strong> Lớp học quy định nghỉ tối đa <strong>' + max + '</strong> buổi. Buổi này sẽ là buổi nghỉ cuối cùng trong hạn mức cho phép (<strong>' + nextUsed + '/' + max + '</strong> buổi).');
                        } else if (used > 0) {
                            warnings.push('ℹ️ Lớp học quy định nghỉ tối đa <strong>' + max + '</strong> buổi. Bạn đã xin nghỉ <strong>' + used + '</strong> buổi (buổi tiếp theo là <strong>' + nextUsed + '/' + max + '</strong>).');
                        }
                    }
                }

                if (selectedSessionId && currentSessionsData.length > 0) {
                    const selectedSession = currentSessionsData.find(s =>
                        parseInt(s.id) === selectedSessionId && s.session_type === selectedSessionType
                    );
                    if (selectedSession && selectedSession.is_consecutive_three) {
                        isHighWarning = true;
                        warnings.push('⚠️ <strong>Lưu ý:</strong> Bạn đang chọn nghỉ 3 buổi học liên tiếp nhau. Việc nghỉ 3 buổi liên tiếp có thể ảnh hưởng lớn đến kiến thức và kết quả học tập của bạn.');
                    }
                }

                if (warnings.length > 0) {
                    warningBox.style.display = 'block';
                    if (isHighWarning) {
                        warningBox.style.cssText = 'display:block;margin-top:14px;margin-bottom:20px;padding:12px 16px;border-radius:12px;font-size:13.5px;line-height:1.5;background:#fff7ed;border:1px solid #ffedd5;color:#c2410c;';
                    } else {
                        warningBox.style.cssText = 'display:block;margin-top:14px;margin-bottom:20px;padding:12px 16px;border-radius:12px;font-size:13.5px;line-height:1.5;background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;';
                    }
                    warningBox.innerHTML = warnings.join('<br style="margin-bottom:4px;">');
                }
            }

            if (selectSession) {
                selectSession.addEventListener('change', updateLeaveWarning);
            }

            if (selectClass && selectSession) {
                selectClass.addEventListener('change', function() {
                    const classId = this.value;
                    currentSessionsData = [];
                    currentQuotaData = null;
                    updateLeaveWarning();

                    if (!classId) {
                        selectSession.innerHTML = '<option value="">-- Vui lòng chọn lớp học trước --</option>';
                        setLeaveSelectDisabled(selectSession, true);
                        if (window.CenterFormSelect) {
                            window.CenterFormSelect.sync(selectSession);
                        }
                        return;
                    }

                    selectSession.innerHTML = '<option value="">Đang tải các buổi học...</option>';
                    setLeaveSelectDisabled(selectSession, true);
                    if (window.CenterFormSelect) {
                        window.CenterFormSelect.sync(selectSession);
                    }

                    fetch('/sv/center/don-xin-nghi/ajax-get-sessions?center_lhp_id=' + classId)
                        .then(response => response.json())
                        .then(data => {
                            if (data.ok && data.sessions) {
                                currentSessionsData = data.sessions || [];
                                currentQuotaData = data.quota_info || null;

                                if (data.sessions.length === 0) {
                                    selectSession.innerHTML = '<option value="">Lớp học này chưa xếp lịch buổi học nào</option>';
                                    setLeaveSelectDisabled(selectSession, true);
                                } else {
                                    let optionsHtml = '<option value="">-- Chọn buổi học xin nghỉ --</option>';
                                    data.sessions.forEach(session => {
                                        let disabledAttr = '';
                                        if (session.is_past || session.already_requested || session.is_teacher_off) {
                                            disabledAttr = 'disabled';
                                        }
                                        optionsHtml += `<option value="${session.session_type}|${session.id}" ${disabledAttr}>${session.label}</option>`;
                                    });
                                    selectSession.innerHTML = optionsHtml;
                                    setLeaveSelectDisabled(selectSession, false);
                                }
                                updateLeaveWarning();
                            } else {
                                selectSession.innerHTML = '<option value="">Không thể tải buổi học</option>';
                                setLeaveSelectDisabled(selectSession, true);
                            }
                            if (window.CenterFormSelect) {
                                window.CenterFormSelect.sync(selectSession);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            selectSession.innerHTML = '<option value="">Lỗi tải dữ liệu</option>';
                            setLeaveSelectDisabled(selectSession, true);
                            if (window.CenterFormSelect) {
                                window.CenterFormSelect.sync(selectSession);
                            }
                        });
                });
            }

            form.addEventListener('submit', function(e) {
                let hasError = false;

                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.bl-error-text').forEach(el => el.remove());

                if (selectClass && !selectClass.value) {
                    hasError = true;
                    selectClass.classList.add('is-invalid');
                    const picker = selectClass.closest('.center-form-select');
                    if (picker) {
                        picker.classList.add('is-invalid');
                    }
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'bl-error-text';
                    errorSpan.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng chọn lớp học.';
                    if (picker) {
                        picker.parentNode.appendChild(errorSpan);
                    } else {
                        selectClass.parentNode.appendChild(errorSpan);
                    }
                }

                if (selectSession && !selectSession.value) {
                    hasError = true;
                    selectSession.classList.add('is-invalid');
                    const picker = selectSession.closest('.center-form-select');
                    if (picker) {
                        picker.classList.add('is-invalid');
                    }
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'bl-error-text';
                    errorSpan.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng chọn buổi học muốn xin nghỉ.';
                    if (picker) {
                        picker.parentNode.appendChild(errorSpan);
                    } else {
                        selectSession.parentNode.appendChild(errorSpan);
                    }
                }

                const textareaLyDo = form.querySelector('textarea[name="ly_do"]');
                if (textareaLyDo && !textareaLyDo.value.trim()) {
                    hasError = true;
                    textareaLyDo.classList.add('is-invalid');
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'bl-error-text';
                    errorSpan.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng nhập lý do xin nghỉ.';
                    textareaLyDo.parentNode.appendChild(errorSpan);
                }

                if (hasError) {
                    e.preventDefault();
                }
            });

            form.querySelectorAll('input, select, textarea').forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('is-invalid');
                        const error = this.parentNode.querySelector('.bl-error-text');
                        if (error) {
                            error.remove();
                        }
                    }
                });
                input.addEventListener('change', function() {
                    if (this.value !== '') {
                        this.classList.remove('is-invalid');
                        const picker = this.closest('.center-form-select') || this.closest('.center-form-date');
                        if (picker) {
                            picker.classList.remove('is-invalid');
                            const visible = picker.querySelector('.center-form-date-visible');
                            if (visible) {
                                visible.classList.remove('is-invalid');
                            }
                        }
                        const error = this.closest('.bl-form-group')?.querySelector('.bl-error-text');
                        if (error) {
                            error.remove();
                        }
                    }
                });
            });
        }
    });
</script>

@if($errors->any() || session('flash_error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            toggleCreateModal();
        });
    </script>
@endif
@endsection
