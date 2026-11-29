@extends(request()->is('gv/center/*') ? 'trungtam.center_gv_master' : (session('emailtrungtam') ? 'trungtam.center_admin_master' : 'trungtam.center_gv_master'))
@section('page_title', 'Báo nghỉ')
@section('content')
<style>
.bn-hero{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));border-radius:18px;padding:24px 28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.bn-hero::after{content:'';position:absolute;right:-30px;top:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.bn-hero h3{margin:0 0 4px;font-weight:800;font-size:20px;position:relative;z-index:1}
.bn-hero p{margin:0;opacity:.7;font-size:12px;position:relative;z-index:1}
.bn-stats{display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;position:relative;z-index:1}
.bn-stat{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:10px;padding:10px 16px;text-align:center}
.bn-stat .num{font-size:18px;font-weight:800}.bn-stat .lbl{font-size:9px;text-transform:uppercase;opacity:.55;letter-spacing:.4px}
.bn-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:16px}
.bn-card-head{padding:14px 18px;border-bottom:1px solid #f1f5f9}
.bn-card-head h5{margin:0;font-weight:700;font-size:14px;color:#1e293b}
.bn-form{padding:18px}
.bn-form label{font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.3px;display:block;margin-bottom:4px}
.bn-form input:not([type="checkbox"]):not(.center-form-date-visible),.bn-form select,.bn-form textarea{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:8px 12px;font-size:13px;margin-bottom:12px;box-sizing:border-box;outline:none;transition:border .2s}
.bn-form .center-form-date { margin-bottom: 12px; }
.bn-form input:not([type="checkbox"]):focus,.bn-form select:focus,.bn-form textarea:focus{border-color:var(--primary-color)}
.bn-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.bn-btn{background:linear-gradient(135deg,var(--primary-dark),var(--primary-color));color:#fff;border:none;padding:10px 24px;border-radius:10px;font-weight:700;font-size:13px;cursor:pointer;width:100%;transition:opacity .15s}
.bn-btn:hover{opacity:.9;color:#fff}
.bn-quota{display:flex;gap:12px;flex-wrap:wrap;background:rgba(var(--primary-rgb),.05);border:1px solid rgba(var(--primary-rgb),.15);border-radius:10px;padding:10px 12px;margin-bottom:12px}
.bn-quota-item{font-size:12px;color:#334155}
.bn-form-error{display:none;background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;margin-bottom:12px;font-size:13px}
.bn-form-error.is-visible{display:block}
.bn-leave-notice{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;margin-bottom:16px;border:1px solid #fed7aa;border-radius:10px;background:#fff7ed;color:#9a3412;font-size:12px;line-height:1.5}
.bn-leave-notice i{margin-top:2px;flex-shrink:0}
.bn-sessions{border:1px solid #e2e8f0;border-radius:10px;max-height:270px;overflow:auto;margin-bottom:12px}
.bn-form .bn-session-row{
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:10px 12px;
    margin:0;
    border-bottom:1px solid #f1f5f9;
    font-size:13px;
    font-weight:400;
    color:#334155;
    text-transform:none;
    letter-spacing:0;
    cursor:pointer;
    transition:background .15s;
}
.bn-form label.bn-session-row:hover{background:rgba(var(--primary-rgb),.05)}
.bn-form .bn-session-row-disabled{cursor:default}
.bn-form .bn-session-row:last-child{border-bottom:none}
.bn-form .bn-session-row input[type="checkbox"]{
    width:16px;
    height:16px;
    min-width:16px;
    margin:3px 0 0;
    padding:0;
    flex-shrink:0;
    border:none;
    accent-color:var(--primary-color);
}
.bn-session-meta{flex:1;min-width:0}
.bn-session-title{font-size:13px;font-weight:700;color:#1e293b;line-height:1.35}
.bn-session-time{font-size:12px;color:#64748b;margin-top:2px}
.bn-session-status{display:inline-block;margin-left:6px;padding:2px 8px;border:1px solid #ffedd5;border-radius:6px;background:#fff7ed;color:#c2410c;font-size:11px;font-weight:600}
.bn-modal-overlay{align-items:center;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);display:none;inset:0;justify-content:center;padding:24px 16px;position:fixed;z-index:10050}
.bn-modal-overlay.is-open{display:flex}
.bn-modal-card{background:#fff;border-radius:24px;box-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 10px 10px -5px rgba(0,0,0,.04);border:1px solid rgba(255,255,255,.8);max-width:540px;overflow:hidden;width:100%;animation:modalSlideUp .3s cubic-bezier(.34,1.56,.64,1)}
@keyframes modalSlideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.bn-modal-header{padding:20px 24px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1f5f9;background:#f8fafc}
.bn-modal-title{margin:0;font-size:17px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:10px}
.bn-modal-close{border:none;background:transparent;font-size:20px;color:#94a3b8;cursor:pointer;padding:4px;transition:color .15s}
.bn-modal-close:hover{color:#475569}
.bn-modal-body{padding:24px;font-size:13px;color:#334155}
#bnCreateLeaveModal .bn-modal-card{display:flex;flex-direction:column;max-height:calc(100vh - 48px);max-height:calc(100dvh - 48px)}
#bnCreateLeaveModal .bn-modal-header{flex-shrink:0}
#bnCreateLeaveModal .bn-modal-body{min-height:0;overflow-y:auto;-webkit-overflow-scrolling:touch}
.bn-modal-footer{border-top:1px solid #e2e8f0;padding:14px 24px;background:#f8fafc}
body.bn-modal-open{overflow:hidden}
.bn-table{width:100%;border-collapse:collapse;font-size:13px}
.bn-table th{text-align:left;padding:9px 14px;font-size:10px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:700;background:#f8fafc}
.bn-table td{padding:9px 14px;border-bottom:1px solid #f1f5f9;color:#334155;vertical-align:middle}
.bn-table tr:hover td{background:#f8fafc}
.bn-badge{font-size:10px;padding:3px 10px;border-radius:8px;font-weight:700;display:inline-block}
.bn-pending{background:#fef3c7;color:#d97706}.bn-approved{background:#d1fae5;color:#059669}.bn-rejected{background:#fee2e2;color:#dc2626}
.bn-act{border:none;padding:4px 10px;border-radius:6px;font-size:10px;font-weight:700;cursor:pointer;margin-right:3px;transition:all .15s}
.bn-duyet{background:#d1fae5;color:#059669}.bn-duyet:hover{background:#059669;color:#fff}
.bn-tuchoi{background:#fee2e2;color:#dc2626}.bn-tuchoi:hover{background:#dc2626;color:#fff}
.bn-huy{background:#f1f5f9;color:#64748b}.bn-huy:hover{background:#fee2e2;color:#dc2626}
.bn-form input.is-invalid, .bn-form select.is-invalid, .bn-form textarea.is-invalid, .center-form-date.is-invalid, .center-form-date-visible.is-invalid {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
}
.bl-error-text {
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
    font-weight: 500;
}
    .bl-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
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
        background: #ffffff;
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

    .bl-table-wrap {
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-color: #cbd5e1 transparent;
        scrollbar-width: thin;
    }

    .bl-table {
        width: 100%;
        min-width: 950px;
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
        border: 1px solid #fde68a;
    }

    .bl-badge-approved {
        background: #d1fae5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .bl-badge-rejected {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .bn-btn-cancel-action {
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
    .bn-btn-cancel-action:hover {
        background: #ffe4e6;
        color: #be123c;
        border-color: #fda4af;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(225, 29, 72, 0.15);
    }
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Quản lý Báo nghỉ Giảng viên"
        :description="$isAdmin ? 'Quản trị viên — xem và duyệt tất cả yêu cầu báo nghỉ của giảng viên' : 'Giảng viên: ' . ($gv ? trim($gv->hodem . ' ' . $gv->ten) : '')"
        icon="fa-calendar-check-o"
    >
        <x-slot:actions>
            <button type="button" class="center-page-header-btn center-page-header-btn--primary" id="btnOpenCreateLeaveModal">
                <i class="fa fa-plus-circle"></i>
                <span>Báo nghỉ</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    @php
        $statItems = [
            ['count' => $stats['total'] ?? 0, 'label' => 'TỔNG ĐƠN', 'icon' => 'fa-list-ul', 'type' => 'info'],
            ['count' => $stats['pending'] ?? 0, 'label' => 'CHỜ DUYỆT', 'icon' => 'fa-clock-o', 'type' => 'warning'],
            ['count' => $stats['approved'] ?? 0, 'label' => 'ĐÃ DUYỆT', 'icon' => 'fa-check-circle', 'type' => 'success'],
            ['count' => $stats['rejected'] ?? 0, 'label' => 'TỪ CHỐI', 'icon' => 'fa-times-circle', 'type' => 'danger'],
        ];
    @endphp

    <x-center.stat-cards :items="$statItems" />

@if(session('flash_error'))
<div style="background:#fee2e2;color:#991b1b;padding:10px 16px;border-radius:10px;margin-bottom:12px;font-size:13px">✗ {{ session('flash_error') }}</div>
@endif

    <div class="bl-card">
        <div class="bl-card-header">
            <h3 class="bl-card-title">
                <i class="fa fa-list-ul" style="color:var(--primary-color)"></i> Lịch Sử Đơn Báo Nghỉ Của Tôi
            </h3>
        </div>
        <div class="bl-table-wrap">
            @if($leaves->isEmpty())
                <div style="text-align:center;padding:48px 24px">
                    <div style="font-size:48px;color:#cbd5e1;margin-bottom:12px">
                        <i class="fa fa-envelope-open-o"></i>
                    </div>
                    <h4 style="margin:0 0 6px 0;font-size:16px;color:#334155;font-weight:700">Chưa có đơn báo nghỉ nào</h4>
                </div>
            @else
                <table class="bl-table">
                    <thead>
                        <tr>
                            <th style="width:50px;text-align:center">STT</th>
                            @if($isAdmin)<th>Giảng viên</th>@endif
                            <th>Lớp học</th>
                            <th>Ngày xin nghỉ</th>
                            <th style="text-align:center">Số tiết</th>
                            <th>Lý do xin nghỉ</th>
                            <th style="text-align:center">Ngày gửi đơn</th>
                            <th style="text-align:center">Trạng thái</th>
                            <th style="text-align:center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $index => $leave)
                            <tr>
                                <td style="text-align:center;font-weight:600;color:#64748b">{{ $index + 1 }}</td>
                                @if($isAdmin)
                                    <td>
                                        <div style="font-weight:600;font-size:12px;color:#0f172a">{{ $leave->ho_ten_gv }}</div>
                                        <div style="font-size:11px;color:#94a3b8">{{ $leave->email_gv }}</div>
                                    </td>
                                @endif
                                <td>
                                    <div style="font-weight:700;color:#0f172a">{!! nl2br(e($leave->ten_lop ?? '—')) !!}</div>
                                </td>
                                <td style="font-weight:600;color:#1e293b">{{ $leave->ngay_nghi_display }}</td>
                                <td style="text-align:center;font-weight:600;color:#1e293b">{{ $leave->so_tiet_nghi ?? '—' }}</td>
                                <td class="bl-col-wrap" style="min-width:200px;max-width:320px;color:#334155">{{ \Illuminate\Support\Str::limit($leave->ly_do, 100) }}</td>
                                <td style="text-align:center;color:#475569;font-size:13px">{{ $leave->created_at_display }}</td>
                                <td style="text-align:center">
                                    @if($leave->trang_thai === \App\Constants\CenterTeacherLeaveConstants::STATUS_PENDING)
                                        <span class="bl-badge bl-badge-pending">
                                            <i class="fa fa-clock-o"></i> Chờ duyệt
                                        </span>
                                    @elseif(in_array($leave->trang_thai, \App\Constants\CenterTeacherLeaveConstants::APPROVED_STATUSES, true))
                                        <span class="bl-badge bl-badge-approved">
                                            <i class="fa fa-check"></i> Đã duyệt
                                        </span>
                                    @else
                                        <span class="bl-badge bl-badge-rejected">
                                            <i class="fa fa-times"></i> Từ chối
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align:center">
                                    @if($isAdmin && $leave->trang_thai === \App\Constants\CenterTeacherLeaveConstants::STATUS_PENDING)
                                        <form method="POST" action="/gv/center/bao-nghi/{{ $leave->id }}/duyet" style="display:inline">
                                            @csrf
                                            <button class="bn-act bn-duyet">✓</button>
                                        </form>
                                        <form method="POST" action="/gv/center/bao-nghi/{{ $leave->id }}/tu-choi" style="display:inline">
                                            @csrf
                                            <button class="bn-act bn-tuchoi">✗</button>
                                        </form>
                                    @endif
                                    @if($leave->can_cancel)
                                        <button type="button"
                                                class="bn-btn-cancel-action bn-open-cancel"
                                                data-id="{{ $leave->id }}"
                                                title="Bấm để hủy đơn báo nghỉ này">
                                            <i class="fa fa-times-circle"></i>
                                            <span>Hủy đơn</span>
                                        </button>
                                    @elseif(in_array($leave->trang_thai, \App\Constants\CenterTeacherLeaveConstants::APPROVED_STATUSES, true))
                                        <button type="button"
                                                class="bn-btn-cancel-action"
                                                disabled
                                                style="opacity: 0.55; cursor: not-allowed; background: #f8fafc; color: #94a3b8; border-color: #cbd5e1;"
                                                title="Đơn đã được phê duyệt, không thể hủy">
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
</div>

<div class="bn-modal-overlay @if($errors->any()) is-open @endif" id="bnCreateLeaveModal" role="dialog" aria-modal="true">
    <div class="bn-modal-card" style="max-width:540px">
        <div class="bn-modal-header">
            <h3 class="bn-modal-title">
                Tạo Yêu Cầu Báo Nghỉ
            </h3>
            <button type="button" class="bn-modal-close" aria-label="Close">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="bn-modal-body">
            <form method="POST" action="/gv/center/bao-nghi/tao" class="bn-form" id="leaveRequestForm" style="padding:0" novalidate>
                @csrf
                @if($isAdmin)
                    <label>Giảng viên</label>
                    <select name="gv_id" id="teacherSelect" required>
                        <option value="">— Chọn GV —</option>
                        @foreach($allGvs as $teacher)
                            <option value="{{ $teacher->id }}">{{ trim($teacher->hodem . ' ' . $teacher->ten) }} ({{ $teacher->email }})</option>
                        @endforeach
                    </select>
                @endif

                <div style="display:flex;align-items:center;margin-bottom:14px;padding:10px 14px;background:#f8fafc;border-radius:12px;border:1px solid #cbd5e1">
                    <label style="margin:0;font-size:13.5px;font-weight:600;color:#334155;cursor:pointer;display:inline-flex;align-items:center;gap:10px;text-transform:none;line-height:1">
                        <input type="checkbox" id="chkMultiDay" style="width:17px;height:17px;min-width:17px;accent-color:var(--primary-color);cursor:pointer;margin:0;vertical-align:middle">
                        <span style="display:inline-block;line-height:1;vertical-align:middle">Báo nghỉ nhiều ngày (Dài hạn)</span>
                    </label>
                </div>

                <input type="hidden" name="from_date" id="finalFromDate">
                <input type="hidden" name="to_date" id="finalToDate">

                @unless($isAdmin)
                    <div class="bn-leave-notice" role="note">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <span>Vui lòng báo nghỉ ít nhất <strong>24 giờ trước giờ bắt đầu buổi học</strong>. Quá thời hạn này, vui lòng liên hệ Chuyên viên đào tạo / Admin để được hỗ trợ. Bạn có thể hủy đơn khi đơn còn chờ duyệt; sau khi được duyệt, buổi học sẽ bị hủy và bạn không thể tự hủy đơn.</span>
                    </div>
                @endunless

                <div id="singleDayGroup" style="margin-bottom:12px">
                    <label>Ngày nghỉ <span style="color:#ef4444">*</span></label>
                    <x-center.form-date id="singleDateInput" name="single_date_picker" :value="Carbon\Carbon::now()->format('Y-m-d')" :min="$isAdmin ? null : Carbon\Carbon::today()->toDateString()" />
                </div>

                <div id="multiDayGroup" style="display:none;margin-bottom:12px">
                    <div class="bn-grid">
                        <div>
                            <label>Từ ngày <span style="color:#ef4444">*</span></label>
                            <x-center.form-date id="fromDateInput" name="from_date_picker" :value="old('from_date')" :min="$isAdmin ? null : Carbon\Carbon::today()->toDateString()" />
                        </div>
                        <div>
                            <label>Đến ngày <span style="color:#ef4444">*</span></label>
                            <x-center.form-date id="toDateInput" name="to_date_picker" :value="old('to_date')" :min="$isAdmin ? null : Carbon\Carbon::today()->toDateString()" />
                        </div>
                    </div>
                    <button type="button" class="bn-btn" id="loadRangeButton" style="margin-top:6px;background:#f1f5f9;color:#334155;border:1px solid #cbd5e1">
                        Tải lớp có lịch trong khoảng ngày
                    </button>
                </div>

                <div class="bn-quota" id="quotaSummary">
                    <div class="bn-quota-item">Phép tháng: <strong id="monthlyQuotaValue">—</strong></div>
                    <div class="bn-quota-item">Đã duyệt: <strong id="monthlyUsedValue">—</strong></div>
                    <div class="bn-quota-item">Chờ duyệt: <strong id="monthlyPendingValue">—</strong></div>
                    <div class="bn-quota-item">Còn lại: <strong id="monthlyRemainingValue">—</strong></div>
                </div>

                <div id="bnFormError" class="bn-form-error @if($errors->any()) is-visible @endif">
                    {{ $errors->first() }}
                </div>

                <label>Các lớp / buổi học trong ngày</label>
                <div class="bn-sessions" id="rangeSessionsContainer">
                    <div style="padding:12px;color:#94a3b8;font-size:12px">Đang tải danh sách lớp có lịch...</div>
                </div>

                <div class="bn-grid">
                    <div>
                        <label for="soTietNghiInput">Số tiết nghỉ (tự tính, có thể sửa)</label>
                        <input type="number" name="so_tiet_nghi" id="soTietNghiInput" min="1" max="1000" step="1" inputmode="numeric" placeholder="Tự động tính..." style="color:var(--primary-color);font-weight:700">
                    </div>
                    <div></div>
                </div>

                <label>Lý do báo nghỉ <span style="color:#ef4444">*</span></label>
                <textarea name="ly_do" required placeholder="Nhập lý do báo nghỉ..."></textarea>

                <button type="submit" class="bn-btn" style="margin-top:8px">Gửi yêu cầu báo nghỉ</button>
            </form>
        </div>
    </div>
</div>
</div>

<form id="bnCancelForm" method="POST" action="">
    @csrf
</form>
<div class="bn-modal-overlay" id="bnCancelModal" role="dialog" aria-modal="true">
    <div class="bn-modal-card" style="max-width:440px">
        <div class="bn-modal-header">
            <h3 class="bn-modal-title">
                <i class="fa fa-exclamation-circle" style="color:#dc2626"></i>
                {{ \App\Constants\CenterTeacherLeaveConstants::CONFIRM_CANCEL_TITLE }}
            </h3>
            <button type="button" class="bn-modal-close" aria-label="Close">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="bn-modal-body">
            <p style="margin:0;font-size:14px;color:#475569">
                {{ \App\Constants\CenterTeacherLeaveConstants::CONFIRM_CANCEL_MESSAGE }}
            </p>
        </div>
        <div class="bn-modal-footer" style="display:flex;justify-content:flex-end;gap:10px">
            <button type="button" class="bn-act bn-huy bn-modal-close" style="padding:8px 16px;font-size:13px">
                {{ \App\Constants\CenterTeacherLeaveConstants::CONFIRM_CANCEL_CLOSE }}
            </button>
            <button type="button" class="bn-act bn-tuchoi" id="bnCancelSubmit" style="padding:8px 16px;font-size:13px">
                {{ \App\Constants\CenterTeacherLeaveConstants::CONFIRM_CANCEL_SUBMIT }}
            </button>
        </div>
    </div>
</div>
<script>
(function () {
    const loadRangeButton = document.getElementById('loadRangeButton');
    const fromDateInput = document.getElementById('fromDateInput');
    const toDateInput = document.getElementById('toDateInput');
    const sessionsContainer = document.getElementById('rangeSessionsContainer');
    const quotaValue = document.getElementById('monthlyQuotaValue');
    const usedValue = document.getElementById('monthlyUsedValue');
    const pendingValue = document.getElementById('monthlyPendingValue');
    const remainingValue = document.getElementById('monthlyRemainingValue');
    const leaveRequestForm = document.getElementById('leaveRequestForm');
    const inputSoTiet = document.getElementById('soTietNghiInput');
    const teacherSelect = document.getElementById('teacherSelect');
    const formError = document.getElementById('bnFormError');
    const cancelModal = document.getElementById('bnCancelModal');
    const cancelForm = document.getElementById('bnCancelForm');
    const cancelSubmit = document.getElementById('bnCancelSubmit');
    let sessionsRequestId = 0;
    const isAdmin = @json($isAdmin);
    const messages = {
        fromToRequired: @json(\App\Constants\CenterTeacherLeaveConstants::MSG_FROM_TO_REQUIRED),
        teacherRequired: @json(\App\Constants\CenterTeacherLeaveConstants::MSG_TEACHER_REQUIRED),
        sessionRequired: @json(\App\Constants\CenterTeacherLeaveConstants::MSG_SESSION_REQUIRED),
        quotaExceeded: @json(\App\Constants\CenterTeacherLeaveConstants::MSG_QUOTA_EXCEEDED),
    };

    function showError(message) {
        if (!formError) {
            return;
        }

        formError.textContent = message;
        formError.classList.add('is-visible');
    }

    function hideCancelModal() {
        cancelModal.classList.remove('is-open');
        document.body.classList.remove('bn-modal-open');
        cancelForm.action = '';
    }

    function showCancelModal(leaveId) {
        cancelForm.action = '/gv/center/bao-nghi/' + leaveId + '/huy';
        cancelModal.classList.add('is-open');
        document.body.classList.add('bn-modal-open');
    }

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getTeacherId() {
        if (!teacherSelect) {
            return '';
        }

        return teacherSelect.value || '';
    }

    function renderSessions(items, maxSelectableDays) {
        if (!items || !items.length) {
            sessionsContainer.innerHTML = '<div style="padding:12px;color:#64748b;font-size:12px">Không có buổi học trong khoảng thời gian này.</div>';
            window.currentSessionsMap = {};
            updateAutoCalculatedPeriods();
            return;
        }

        const rows = items.map(function (item) {
            const pair = item.session_type + '|' + item.session_id;
            const timeLabel = String(item.gio_bat_dau || '').slice(0, 5) + ' - ' + String(item.gio_ket_thuc || '').slice(0, 5);

            let unavailable = false;
            let statusLabel = '';
            let rowClass = 'bn-session-row';

            if (item.already_requested) {
                unavailable = true;
                statusLabel = ' <span style="color:#ef4444;font-size:11px;font-weight:600;">[Đã báo nghỉ]</span>';
            } else if (item.leave_time_status === 'ongoing') {
                unavailable = true;
                statusLabel = ' <span class="bn-session-status">Buổi học đang diễn ra — không thể báo nghỉ</span>';
            } else if (item.leave_time_status === 'starting_soon') {
                unavailable = true;
                statusLabel = ' <span class="bn-session-status">Buổi học sắp diễn ra — không thể báo nghỉ</span>';
            } else if (item.leave_time_status === 'past_deadline') {
                unavailable = true;
                statusLabel = ' <span class="bn-session-status">Quá hạn 24 giờ — Liên hệ Chuyên viên</span>';
            } else if (item.cannot_request) {
                unavailable = true;
                statusLabel = ' <span style="color:#ef4444;font-size:11px;font-weight:600;">[Không thể báo nghỉ]</span>';
            }

            if (unavailable) rowClass += ' bn-session-row-disabled';
            const rowTag = unavailable ? 'div' : 'label';

            return '<' + rowTag + ' class="' + rowClass + '">'
                + (unavailable ? '' : '<input type="checkbox" name="selected_pairs[]" value="' + pair + '">')
                + '<div class="bn-session-meta">'
                + '<div class="bn-session-title">' + escapeHtml(item.ten_lop || '—') + statusLabel + '</div>'
                + '<div class="bn-session-time">' + escapeHtml(item.ngay_hoc) + ' (' + escapeHtml(timeLabel) + ')</div>'
                + '</div>'
                + '</' + rowTag + '>';
        }).join('');

        sessionsContainer.innerHTML = rows;

        window.currentSessionsMap = {};
        if (items && items.length) {
            items.forEach(function(it) {
                window.currentSessionsMap[it.session_type + '|' + it.session_id] = it;
            });
        }

        sessionsContainer.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const checked = sessionsContainer.querySelectorAll('input[type="checkbox"]:checked');
                if (window.currentLeavePayload) {
                    const remaining = window.currentLeavePayload.remaining_quota || 0;
                    const monthlyQuota = window.currentLeavePayload.monthly_quota || 4;
                    const usedQuota = window.currentLeavePayload.used_quota || 0;
                    const totalAfter = usedQuota + checked.length;

                    if (checked.length > remaining) {
                        showError('⚠️ Lưu ý: Bạn đang chọn ' + checked.length + ' buổi, tổng số buổi nghỉ sẽ là ' + totalAfter + '/' + monthlyQuota + ' buổi (vượt mốc phép tháng). Đơn vẫn sẽ gửi đến Admin xem xét.');
                    } else {
                        formError.classList.remove('is-visible');
                    }
                }
                updateAutoCalculatedPeriods();
            });
        });
        updateAutoCalculatedPeriods();
    }

    function updateAutoCalculatedPeriods() {
        let totalPeriods = 0;
        const checked = sessionsContainer.querySelectorAll('input[type="checkbox"]:checked');
        checked.forEach(function (cb) {
            const pair = cb.value;
            if (window.currentSessionsMap && window.currentSessionsMap[pair]) {
                totalPeriods += parseInt(window.currentSessionsMap[pair].so_tiet || 2);
            } else {
                totalPeriods += 2;
            }
        });

        if (inputSoTiet) {
            inputSoTiet.value = totalPeriods > 0 ? totalPeriods : '';
        }
    }

    const chkMultiDay = document.getElementById('chkMultiDay');
    const singleDayGroup = document.getElementById('singleDayGroup');
    const multiDayGroup = document.getElementById('multiDayGroup');
    const singleDateInput = document.getElementById('singleDateInput');
    const finalFromDate = document.getElementById('finalFromDate');
    const finalToDate = document.getElementById('finalToDate');

    function todayIso() {
        const today = new Date();
        return today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
    }

    function preventPastDate(input) {
        if (isAdmin || !input) return false;
        const today = todayIso();
        if (window.CenterFormDate) window.CenterFormDate.setBounds(input, today, null);
        if (!input.value || input.value >= today) return false;

        if (window.CenterFormDate) window.CenterFormDate.clear(input);
        showError('Chỉ chọn lịch từ hôm nay trở đi.');
        return true;
    }

    function clearSessionSelection(message) {
        sessionsContainer.innerHTML = '<div style="padding:12px;color:#64748b;font-size:12px">' + message + '</div>';
        window.currentSessionsMap = {};
        window.currentLeavePayload = null;
        [quotaValue, usedValue, pendingValue, remainingValue].forEach(function (value) {
            if (value) value.textContent = '—';
        });
        updateAutoCalculatedPeriods();
    }

    function fetchSessionsAuto() {
        const requestId = ++sessionsRequestId;
        const activeDates = chkMultiDay && chkMultiDay.checked ? [fromDateInput, toDateInput] : [singleDateInput];
        if (activeDates.some(preventPastDate)) {
            clearSessionSelection('Vui lòng chọn ngày từ hôm nay trở đi.');
            return;
        }

        let fromVal, toVal;
        if (chkMultiDay && chkMultiDay.checked) {
            fromVal = fromDateInput ? fromDateInput.value : '';
            toVal = toDateInput ? toDateInput.value : '';
        } else {
            fromVal = singleDateInput ? singleDateInput.value : '';
            toVal = singleDateInput ? singleDateInput.value : '';
        }

        if (finalFromDate) finalFromDate.value = fromVal;
        if (finalToDate) finalToDate.value = toVal;

        if (!fromVal || !toVal) {
            clearSessionSelection('Vui lòng chọn ngày nghỉ.');
            return;
        }

        const teacherId = getTeacherId();
        if (teacherSelect && !teacherId) {
            clearSessionSelection('Vui lòng chọn giảng viên.');
            return;
        }

        const query = new URLSearchParams({
            from_date: fromVal,
            to_date: toVal,
            gv_id: teacherId,
        });

        sessionsContainer.innerHTML = '<div style="padding:12px;color:#94a3b8;font-size:12px">Đang tải danh sách lớp có lịch...</div>';

        fetch('/gv/center/api/leave-range-sessions?' + query.toString())
            .then(function (res) { return res.json(); })
            .then(function (payload) {
                if (requestId !== sessionsRequestId) return;
                if (payload.error) {
                    clearSessionSelection('Không có lịch học trong ngày này.');
                    showError(payload.error);
                    return;
                }
                window.currentLeavePayload = payload;
                formError.classList.remove('is-visible');
                if (quotaValue) quotaValue.textContent = payload.monthly_quota ?? 0;
                if (usedValue) usedValue.textContent = payload.approved_used ?? 0;
                if (pendingValue) pendingValue.textContent = payload.pending_used ?? 0;
                if (remainingValue) remainingValue.textContent = payload.remaining_quota ?? 0;
                renderSessions(payload.sessions || [], payload.max_selectable_days || 0);

                sessionsContainer.querySelectorAll('input[type="checkbox"]:not(:disabled)').forEach(function(cb) {
                    cb.checked = true;
                });
                updateAutoCalculatedPeriods();
            })
            .catch(function (err) {
                if (requestId !== sessionsRequestId) return;
                console.error('fetchSessionsAuto error:', err);
                clearSessionSelection('Lỗi tải dữ liệu.');
            });
    }

    if (chkMultiDay) {
        chkMultiDay.addEventListener('change', function () {
            if (this.checked) {
                singleDayGroup.style.display = 'none';
                multiDayGroup.style.display = 'block';
            } else {
                singleDayGroup.style.display = 'block';
                multiDayGroup.style.display = 'none';
            }
            fetchSessionsAuto();
        });
    }

    if (singleDateInput) {
        singleDateInput.addEventListener('change', fetchSessionsAuto);
    }
    if (fromDateInput) {
        fromDateInput.addEventListener('change', function() {
            if (chkMultiDay && chkMultiDay.checked) fetchSessionsAuto();
        });
    }
    if (toDateInput) {
        toDateInput.addEventListener('change', function() {
            if (chkMultiDay && chkMultiDay.checked) fetchSessionsAuto();
        });
    }
    if (teacherSelect) {
        teacherSelect.addEventListener('change', fetchSessionsAuto);
    }

    loadRangeButton.addEventListener('click', function () {
        fetchSessionsAuto();
    });

    const lyDoInput = leaveRequestForm.querySelector('textarea[name="ly_do"]');

    function createFieldError(inputElement, errorText) {
        if (!inputElement) return;
        const formDate = inputElement.closest('.center-form-date');
        const targetEl = formDate ? formDate : inputElement;
        targetEl.classList.add('is-invalid');
        if (formDate) {
            const vis = formDate.querySelector('.center-form-date-visible');
            if (vis) vis.classList.add('is-invalid');
        }

        const parentNode = formDate ? formDate.parentNode : inputElement.parentNode;
        if (parentNode && !parentNode.querySelector('.bl-error-text')) {
            const errSpan = document.createElement('span');
            errSpan.className = 'bl-error-text';
            errSpan.innerHTML = '<i class="fa fa-info-circle"></i> ' + errorText;
            parentNode.appendChild(errSpan);
        }
    }

    function clearFieldError(inputElement) {
        if (!inputElement) return;
        const formDate = inputElement.closest('.center-form-date');
        const targetEl = formDate ? formDate : inputElement;
        targetEl.classList.remove('is-invalid');
        if (formDate) {
            const vis = formDate.querySelector('.center-form-date-visible');
            if (vis) vis.classList.remove('is-invalid');
        }

        const parentNode = formDate ? formDate.parentNode : inputElement.parentNode;
        if (parentNode) {
            const errSpan = parentNode.querySelector('.bl-error-text');
            if (errSpan) {
                errSpan.remove();
            }
        }
    }

    [singleDateInput, fromDateInput, toDateInput, teacherSelect, lyDoInput, inputSoTiet].forEach(function (inputEl) {
        if (!inputEl) return;
        ['input', 'change'].forEach(function (evtName) {
            inputEl.addEventListener(evtName, function () {
                if (inputEl.value && inputEl.value.trim()) {
                    clearFieldError(inputEl);
                }
            });
        });
    });

    leaveRequestForm.addEventListener('submit', function (event) {
        let hasError = false;

        leaveRequestForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        leaveRequestForm.querySelectorAll('.bl-error-text').forEach(el => el.remove());
        if (formError) formError.classList.remove('is-visible');

        let currentFrom = chkMultiDay && chkMultiDay.checked ? fromDateInput.value : singleDateInput.value;
        let currentTo = chkMultiDay && chkMultiDay.checked ? toDateInput.value : singleDateInput.value;

        finalFromDate.value = currentFrom;
        finalToDate.value = currentTo;

        if (teacherSelect && !teacherSelect.value) {
            hasError = true;
            createFieldError(teacherSelect, messages.teacherRequired);
        }

        if (!chkMultiDay.checked && !singleDateInput.value) {
            hasError = true;
            createFieldError(singleDateInput, 'Vui lòng chọn ngày nghỉ.');
        }

        if (chkMultiDay.checked && !fromDateInput.value) {
            hasError = true;
            createFieldError(fromDateInput, 'Vui lòng chọn từ ngày.');
        }

        if (chkMultiDay.checked && !toDateInput.value) {
            hasError = true;
            createFieldError(toDateInput, 'Vui lòng chọn đến ngày.');
        }

        if (!isAdmin) {
            const dateInputs = chkMultiDay.checked ? [fromDateInput, toDateInput] : [singleDateInput];
            dateInputs.forEach(function (input) {
                if (input.value && input.value < todayIso()) {
                    hasError = true;
                    createFieldError(input, 'Chỉ chọn lịch từ hôm nay trở đi.');
                }
            });
        }

        const selected = sessionsContainer.querySelectorAll('input[type="checkbox"]:checked');
        if (selected.length === 0) {
            hasError = true;
            showError(messages.sessionRequired);
        }

        if (selected.length > 0 && (!inputSoTiet.value || !inputSoTiet.validity.valid)) {
            hasError = true;
            createFieldError(inputSoTiet, 'Vui lòng nhập số tiết nghỉ từ 1 đến 1000.');
        }

        if (!lyDoInput || !lyDoInput.value || !lyDoInput.value.trim()) {
            hasError = true;
            createFieldError(lyDoInput, 'Vui lòng nhập lý do báo nghỉ.');
        }

        if (hasError) {
            event.preventDefault();
        }
    });

    const createLeaveModal = document.getElementById('bnCreateLeaveModal');

    function showCreateModal() {
        if (!createLeaveModal) return;
        createLeaveModal.classList.add('is-open');
        document.body.classList.add('bn-modal-open');
        if (!isAdmin && window.CenterFormDate) {
            [singleDateInput, fromDateInput, toDateInput].forEach(function (input) {
                window.CenterFormDate.setBounds(input, todayIso(), null);
            });
        }
        fetchSessionsAuto();
    }

    function hideCreateModal() {
        if (!createLeaveModal) return;
        createLeaveModal.classList.remove('is-open');
        document.body.classList.remove('bn-modal-open');
    }

    const btnOpenCreateLeaveModal = document.getElementById('btnOpenCreateLeaveModal');
    if (btnOpenCreateLeaveModal) {
        btnOpenCreateLeaveModal.addEventListener('click', showCreateModal);
    }
    const btnOpenCreateLeaveModal2 = document.getElementById('btnOpenCreateLeaveModal2');
    if (btnOpenCreateLeaveModal2) {
        btnOpenCreateLeaveModal2.addEventListener('click', showCreateModal);
    }

    document.addEventListener('click', function (event) {
        const cancelBtn = event.target.closest('.bn-open-cancel');
        if (cancelBtn) {
            event.preventDefault();
            showCancelModal(cancelBtn.getAttribute('data-id'));
            return;
        }

        if (event.target.closest('.bn-modal-close')) {
            hideCancelModal();
            hideCreateModal();
            return;
        }

        if (event.target.classList.contains('bn-modal-overlay')) {
            hideCancelModal();
            hideCreateModal();
        }
    });

    cancelSubmit.addEventListener('click', function () {
        if (cancelForm.action) {
            cancelForm.submit();
        }
    });
})();
</script>
@endsection
