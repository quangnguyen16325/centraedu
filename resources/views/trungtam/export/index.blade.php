@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.exp-hub-container {
    padding-bottom: 30px;
}
.exp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 22px;
    margin-top: 14px;
}
.exp-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    position: relative;
    overflow: hidden;
}
.exp-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: transparent;
    transition: background 0.25s ease;
}
.exp-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
    transform: translateY(-3px);
}
.exp-card:hover::before {
    background: var(--primary-color, #1E3A8A);
}
.exp-card-header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 14px;
}
.exp-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    background: rgba(30, 58, 138, 0.08);
    color: var(--primary-color, #1E3A8A);
    flex-shrink: 0;
}
.exp-tag {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 8px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #475569;
    margin-bottom: 4px;
}
.exp-title {
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.35;
}
.exp-desc {
    font-size: 13px;
    color: #64748b;
    line-height: 1.55;
    margin: 0 0 16px 0;
    flex-grow: 1;
}
.exp-card-meta {
    background: #f8fafc;
    border: 1px dashed #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 18px;
    font-size: 12px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 8px;
}
.exp-card-meta i {
    color: var(--primary-color, #1E3A8A);
}
.exp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #ffffff !important;
    box-shadow: 0 3px 10px rgba(30, 58, 138, 0.25);
}
.exp-btn:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(30, 58, 138, 0.35);
    color: #ffffff !important;
}

.exp-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}
.exp-modal-backdrop.is-active {
    opacity: 1;
    visibility: visible;
}
.exp-modal-card {
    background: #ffffff;
    width: 100%;
    max-width: 560px;
    border-radius: 18px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    overflow: visible;
    transform: translateY(16px) scale(0.97);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    position: relative;
    color-scheme: light !important;
}
.exp-modal-backdrop.is-active .exp-modal-card {
    transform: translateY(0) scale(1);
}
.exp-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    border-radius: 18px 18px 0 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
}
.exp-modal-title-box {
    display: flex;
    align-items: center;
    gap: 12px;
}
.exp-modal-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(30, 58, 138, 0.08);
    color: var(--primary-color, #1E3A8A);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.exp-modal-title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
}
.exp-modal-close {
    background: transparent;
    border: none;
    font-size: 22px;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px;
    border-radius: 8px;
    line-height: 1;
    transition: color 0.15s ease, background 0.15s ease;
}
.exp-modal-close:hover {
    color: #0f172a;
    background: #f1f5f9;
}
.exp-modal-body {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.exp-form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.exp-form-label {
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.exp-form-control {
    width: 100%;
    padding: 10px 14px;
    font-size: 13.5px;
    color: #0f172a;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.exp-form-control:focus {
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12);
}

.exp-time-tabs {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    gap: 4px;
}
.exp-time-tab {
    background: transparent;
    border: none;
    padding: 8px 6px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    transition: all 0.15s ease;
    text-align: center;
    white-space: nowrap;
}
.exp-time-tab:hover {
    color: #0f172a;
}
.exp-time-tab.is-active {
    background: #ffffff;
    color: var(--primary-color, #1E3A8A);
    font-weight: 700;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
}

.exp-tab-panel {
    display: none;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
}
.exp-tab-panel.is-active {
    display: block;
}

.exp-summary-banner {
    background: rgba(30, 58, 138, 0.04);
    border: 1px solid rgba(30, 58, 138, 0.16);
    border-radius: 12px;
    padding: 12px 16px;
    color: var(--primary-dark, #172554);
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.exp-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #f1f5f9;
    border-radius: 0 0 18px 18px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}
.exp-btn-cancel {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
}
.exp-btn-cancel:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.exp-btn-submit {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    border: none;
    padding: 10px 22px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 3px 10px rgba(30, 58, 138, 0.25);
    transition: all 0.15s ease;
}
.exp-btn-submit:hover {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A) 0%, var(--primary-dark, #172554) 100%);
    box-shadow: 0 6px 16px rgba(30, 58, 138, 0.35);
    transform: translateY(-1px);
}

.exp-two-cols {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

@media (max-width: 576px) {
    .exp-grid {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
    }
    .exp-card {
        padding: 16px !important;
        border-radius: 14px !important;
    }
    .exp-card-header {
        gap: 12px !important;
        margin-bottom: 10px !important;
    }
    .exp-icon {
        width: 42px !important;
        height: 42px !important;
        font-size: 18px !important;
    }
    .exp-modal-backdrop {
        padding: 10px 8px !important;
    }
    .exp-modal-card {
        width: 100% !important;
        max-height: calc(100vh - 20px) !important;
        border-radius: 16px !important;
        margin: 0 auto !important;
    }
    .exp-modal-header {
        padding: 14px 16px !important;
    }
    .exp-modal-title {
        font-size: 15.5px !important;
    }
    .exp-modal-body {
        padding: 16px !important;
        max-height: calc(100vh - 145px) !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        gap: 14px !important;
    }
    .exp-time-tabs {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 6px !important;
        padding: 6px !important;
    }
    .exp-time-tab {
        padding: 9px 8px !important;
        font-size: 13px !important;
        white-space: normal !important;
    }
    .exp-two-cols {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
    .exp-modal-footer {
        padding: 12px 16px !important;
        display: flex !important;
        flex-direction: row !important;
        gap: 8px !important;
    }
    .exp-btn-cancel {
        flex: 1 !important;
        text-align: center !important;
        padding: 10px 8px !important;
        font-size: 13px !important;
    }
    .exp-btn-submit {
        flex: 2 !important;
        text-align: center !important;
        justify-content: center !important;
        padding: 10px 10px !important;
        font-size: 13px !important;
    }
}

.air-datepicker-global-container,
.air-datepicker {
    z-index: 100005 !important;
}
</style>

<div class="col-md-12 exp-hub-container">
    <x-center.page-header
        title="Trung tâm xuất báo cáo"
        description="Chọn loại dữ liệu cần xuất để tùy chỉnh Lớp học, Thời gian (theo Tháng, Năm hoặc Khoảng ngày) và tải file CSV"
        icon="fa-download"
    />

    @if(session('flash_message'))
    <div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div>
    @endif

    <div class="exp-grid">
        {{-- Card 1: Học viên --}}
        <div class="exp-card">
            <div>
                <div class="exp-card-header">
                    <div class="exp-icon"><i class="fa fa-users"></i></div>
                    <div>
                        <span class="exp-tag">Học viên & Điểm</span>
                        <h5 class="exp-title">Danh sách học viên</h5>
                    </div>
                </div>
                <p class="exp-desc">Xuất thông tin cá nhân, mã sinh viên, email, số bài đã học, điểm quiz cao nhất và điểm thi cuối kỳ.</p>
                <div class="exp-card-meta">
                    <i class="fa fa-sliders"></i>
                    <span>Tùy chọn: <strong>Lớp học, Tháng, Năm hoặc Khoảng ngày</strong></span>
                </div>
            </div>
            <button type="button" class="exp-btn" onclick="openExportModal('students')">
                <i class="fa fa-download"></i> Tùy chọn & Tải CSV
            </button>
        </div>

        {{-- Card 2: Kết quả thi --}}
        <div class="exp-card">
            <div>
                <div class="exp-card-header">
                    <div class="exp-icon"><i class="fa fa-file-text-o"></i></div>
                    <div>
                        <span class="exp-tag">Kỳ thi & Điểm số</span>
                        <h5 class="exp-title">Kết quả thi</h5>
                    </div>
                </div>
                <p class="exp-desc">Xuất dữ liệu chi tiết các bài thi, suất thi, ngày làm bài, điểm thi, trạng thái nộp bài và thời gian làm bài.</p>
                <div class="exp-card-meta">
                    <i class="fa fa-sliders"></i>
                    <span>Tùy chọn: <strong>Lớp học, Tháng, Năm hoặc Khoảng ngày</strong></span>
                </div>
            </div>
            <button type="button" class="exp-btn" onclick="openExportModal('exam-results')">
                <i class="fa fa-download"></i> Tùy chọn & Tải CSV
            </button>
        </div>

        {{-- Card 3: Bảng xếp hạng --}}
        <div class="exp-card">
            <div>
                <div class="exp-card-header">
                    <div class="exp-icon"><i class="fa fa-trophy"></i></div>
                    <div>
                        <span class="exp-tag">Thi đua học tập</span>
                        <h5 class="exp-title">Bảng xếp hạng</h5>
                    </div>
                </div>
                <p class="exp-desc">Xuất bảng xếp hạng và điểm tổng hợp (kết hợp điểm cuối kỳ 40%, tiến độ 30%, quiz 20%, bài tập 10%).</p>
                <div class="exp-card-meta">
                    <i class="fa fa-sliders"></i>
                    <span>Tùy chọn: <strong>Lớp học, Tháng, Năm hoặc Khoảng ngày</strong></span>
                </div>
            </div>
            <button type="button" class="exp-btn" onclick="openExportModal('leaderboard')">
                <i class="fa fa-download"></i> Tùy chọn & Tải CSV
            </button>
        </div>

        {{-- Card 4: Điểm danh --}}
        <div class="exp-card">
            <div>
                <div class="exp-card-header">
                    <div class="exp-icon"><i class="fa fa-calendar-check-o"></i></div>
                    <div>
                        <span class="exp-tag">Chuyên cần</span>
                        <h5 class="exp-title">Điểm danh tổng hợp</h5>
                    </div>
                </div>
                <p class="exp-desc">Xuất thống kê số buổi học, số buổi có mặt, vắng mặt, đi muộn và tỷ lệ chuyên cần (%) của từng học viên.</p>
                <div class="exp-card-meta">
                    <i class="fa fa-sliders"></i>
                    <span>Tùy chọn: <strong>Lớp học, Tháng, Năm hoặc Khoảng ngày</strong></span>
                </div>
            </div>
            <button type="button" class="exp-btn" onclick="openExportModal('attendance')">
                <i class="fa fa-download"></i> Tùy chọn & Tải CSV
            </button>
        </div>
    </div>
</div>

{{-- Unified Export Modal --}}
<div class="exp-modal-backdrop" id="exportModalBackdrop" onclick="if(event.target === this) closeExportModal()">
    <div class="exp-modal-card">
        <div class="exp-modal-header">
            <div class="exp-modal-title-box">
                <div class="exp-modal-icon" id="modalIcon"><i class="fa fa-download"></i></div>
                <div>
                    <h4 class="exp-modal-title" id="modalTitle">Tùy chọn xuất báo cáo</h4>
                    <span style="font-size:12px;color:#64748b">Định dạng file: .CSV (Excel UTF-8)</span>
                </div>
            </div>
            <button type="button" class="exp-modal-close" onclick="closeExportModal()">&times;</button>
        </div>

        <div class="exp-modal-body">
            @php
                $classSelectOptions = [];
                foreach($classes as $c) {
                    $classSelectOptions[] = [
                        'value' => (string)$c->id,
                        'label' => $c->ten_lop,
                        'keywords' => $c->ten_lop,
                    ];
                }

                $monthOptions = [];
                for ($m = 1; $m <= 12; $m++) {
                    $monthOptions[] = [
                        'value' => sprintf('%02d', $m),
                        'label' => "Tháng $m"
                    ];
                }

                $curYear = (int)date('Y');
                $monthYearOptions = [];
                for ($y = $curYear + 1; $y >= $curYear - 4; $y--) {
                    $monthYearOptions[] = [
                        'value' => (string)$y,
                        'label' => "Năm $y"
                    ];
                }

                $yearOptions = [];
                for ($y = $curYear + 1; $y >= $curYear - 4; $y--) {
                    $yearOptions[] = [
                        'value' => (string)$y,
                        'label' => "Năm $y (01/01/$y - 31/12/$y)"
                    ];
                }
            @endphp

            {{-- 1. Lớp học --}}
            <div class="exp-form-group">
                <label class="exp-form-label" for="modalClassSelect">
                    <i class="fa fa-graduation-cap" style="color:var(--primary-color, #1E3A8A)"></i> 1. Chọn Lớp học
                </label>
                <x-center.searchable-select
                    id="modalClassSelect"
                    name="class_id"
                    :options="$classSelectOptions"
                    :selected="''"
                    placeholder="-- Tất cả lớp học --"
                    search-placeholder="Tìm kiếm lớp học..."
                />
            </div>

            {{-- 2. Thời gian --}}
            <div class="exp-form-group">
                <label class="exp-form-label">
                    <i class="fa fa-calendar" style="color:var(--primary-color, #1E3A8A)"></i> 2. Thời gian xuất dữ liệu
                </label>
                
                {{-- Mode Tabs --}}
                <div class="exp-time-tabs">
                    <button type="button" class="exp-time-tab is-active" id="tabBtn_all" onclick="switchTimeMode('all')">
                        Tất cả
                    </button>
                    <button type="button" class="exp-time-tab" id="tabBtn_month" onclick="switchTimeMode('month')">
                        Theo Tháng
                    </button>
                    <button type="button" class="exp-time-tab" id="tabBtn_year" onclick="switchTimeMode('year')">
                        Theo Năm
                    </button>
                    <button type="button" class="exp-time-tab" id="tabBtn_range" onclick="switchTimeMode('range')">
                        Khoảng ngày
                    </button>
                </div>

                {{-- Panel 1: Tất cả --}}
                <div class="exp-tab-panel is-active" id="panel_all">
                    <div style="font-size:13px;color:#475569;display:flex;align-items:center;gap:8px">
                        <i class="fa fa-clock-o" style="color:var(--primary-color, #1E3A8A);font-size:16px"></i>
                        <span>Mặc định xuất toàn bộ dữ liệu từ trước đến nay (không lọc theo ngày).</span>
                    </div>
                </div>

                {{-- Panel 2: Theo Tháng --}}
                <div class="exp-tab-panel" id="panel_month">
                    <div class="exp-two-cols" style="grid-template-columns:1.2fr 1fr;">
                        <div>
                            <span style="font-size:12px;color:#475569;display:block;margin-bottom:4px;font-weight:600">Chọn Tháng</span>
                            <x-center.form-select
                                id="modalMonthSelect"
                                name="month"
                                :options="$monthOptions"
                                :selected="sprintf('%02d', (int)date('m'))"
                                :show-placeholder="false"
                            />
                        </div>
                        <div>
                            <span style="font-size:12px;color:#475569;display:block;margin-bottom:4px;font-weight:600">Chọn Năm</span>
                            <x-center.form-select
                                id="modalMonthYearSelect"
                                name="year"
                                :options="$monthYearOptions"
                                :selected="(string)$curYear"
                                :show-placeholder="false"
                            />
                        </div>
                    </div>
                    <span style="font-size:11.5px;color:#64748b;display:block;margin-top:8px">* Tự động lấy từ ngày 01 đến ngày cuối cùng của tháng đã chọn.</span>
                </div>

                {{-- Panel 3: Theo Năm --}}
                <div class="exp-tab-panel" id="panel_year">
                    <div>
                        <span style="font-size:12px;color:#475569;display:block;margin-bottom:4px;font-weight:600">Chọn Năm</span>
                        <x-center.form-select
                            id="modalYearSelect"
                            name="year_only"
                            :options="$yearOptions"
                            :selected="(string)$curYear"
                            :show-placeholder="false"
                        />
                    </div>
                    <span style="font-size:11.5px;color:#64748b;display:block;margin-top:8px">* Tự động lấy dữ liệu từ ngày 01/01 đến 31/12 của năm đã chọn.</span>
                </div>

                {{-- Panel 4: Khoảng ngày tùy chọn (Sử dụng component Datepicker chung) --}}
                <div class="exp-tab-panel" id="panel_range">
                    <div class="exp-two-cols">
                        <div>
                            <label class="exp-form-label" for="modalDateFrom_visible" style="font-size:12px;margin-bottom:4px">Từ ngày</label>
                            <x-center.form-date id="modalDateFrom" name="date_from" :value="null" label="Từ ngày" />
                        </div>
                        <div>
                            <label class="exp-form-label" for="modalDateTo_visible" style="font-size:12px;margin-bottom:4px">Đến ngày</label>
                            <x-center.form-date id="modalDateTo" name="date_to" :value="null" label="Đến ngày" />
                        </div>
                    </div>
                    <span style="font-size:11.5px;color:#64748b;display:block;margin-top:8px">* Chọn ngày bằng lịch. Bỏ trống cả 2 ô nếu muốn xuất toàn bộ.</span>
                </div>
            </div>

            {{-- Live Summary Banner --}}
            <div class="exp-summary-banner" id="summaryBanner">
                <i class="fa fa-info-circle" style="font-size:18px;color:var(--primary-color, #1E3A8A);flex-shrink:0;margin-top:2px"></i>
                <div style="flex:1;min-width:0">
                    <div id="summaryText" style="font-size:13px;font-weight:600;color:var(--primary-dark, #172554);line-height:1.4">
                        Đang chọn: <strong>Tất cả lớp học</strong> • <strong>Toàn bộ thời gian (Mặc định tải hết)</strong>
                    </div>
                    <div id="summaryHint" style="font-size:12px;color:var(--primary-color, #1E3A8A);margin-top:3px;line-height:1.4">
                        Nếu không chọn lớp, hệ thống sẽ mặc định xuất dữ liệu của toàn bộ các lớp từ trước đến nay.
                    </div>
                </div>
            </div>
        </div>

        <div class="exp-modal-footer">
            <button type="button" class="exp-btn-cancel" onclick="closeExportModal()">Hủy bỏ</button>
            <button type="button" class="exp-btn-submit" id="modalSubmitBtn" onclick="submitExportModal()">
                <i class="fa fa-download"></i> Tải báo cáo CSV
            </button>
        </div>
    </div>
</div>

<script>
const reportConfigs = {
    'students': {
        title: 'Xuất danh sách học viên',
        icon: 'fa-users',
        url: "{{ route('ad.center.export.students') }}"
    },
    'exam-results': {
        title: 'Xuất kết quả thi',
        icon: 'fa-file-text-o',
        url: "{{ route('ad.center.export.exam_results') }}"
    },
    'leaderboard': {
        title: 'Xuất bảng xếp hạng học viên',
        icon: 'fa-trophy',
        url: "{{ route('ad.center.export.leaderboard') }}"
    },
    'attendance': {
        title: 'Xuất điểm danh chuyên cần',
        icon: 'fa-calendar-check-o',
        url: "{{ route('ad.center.export.attendance') }}"
    }
};

let currentReportType = null;
let currentTimeMode = 'all';

function openExportModal(type) {
    const config = reportConfigs[type];
    if (!config) return;

    currentReportType = type;
    document.getElementById('modalTitle').textContent = config.title;
    document.getElementById('modalIcon').innerHTML = '<i class="fa ' + config.icon + '"></i>';

    const classSel = document.getElementById('modalClassSelect');
    if (classSel) {
        classSel.value = '';
        if (window.CenterSearchableSelect) {
            window.CenterSearchableSelect.sync(classSel);
        }
    }
    clearCustomDateInputs();
    switchTimeMode('all');

    document.getElementById('exportModalBackdrop').classList.add('is-active');
}

function closeExportModal() {
    document.getElementById('exportModalBackdrop').classList.remove('is-active');
    currentReportType = null;
}

function clearCustomDateInputs() {
    const fromHidden = document.getElementById('modalDateFrom');
    const toHidden = document.getElementById('modalDateTo');
    if (window.CenterFormDate) {
        if (fromHidden) window.CenterFormDate.clear(fromHidden);
        if (toHidden) window.CenterFormDate.clear(toHidden);
    } else {
        if (fromHidden) fromHidden.value = '';
        if (toHidden) toHidden.value = '';
        const fv = document.getElementById('modalDateFrom_visible');
        const tv = document.getElementById('modalDateTo_visible');
        if (fv) fv.value = '';
        if (tv) tv.value = '';
    }
}

function switchTimeMode(mode) {
    currentTimeMode = mode;

    ['all', 'month', 'year', 'range'].forEach(m => {
        const btn = document.getElementById('tabBtn_' + m);
        const panel = document.getElementById('panel_' + m);
        if (btn && panel) {
            if (m === mode) {
                btn.classList.add('is-active');
                panel.classList.add('is-active');
            } else {
                btn.classList.remove('is-active');
                panel.classList.remove('is-active');
            }
        }
    });

    updateSummaryBanner();
}

function getDateRangeForCurrentMode() {
    if (currentTimeMode === 'all') {
        return { from: '', to: '', label: 'Toàn bộ thời gian (Mặc định tải hết)' };
    }

    if (currentTimeMode === 'month') {
        const month = document.getElementById('modalMonthSelect').value;
        const year = document.getElementById('modalMonthYearSelect').value;
        const lastDay = new Date(year, parseInt(month, 10), 0).getDate();
        const from = `${year}-${month}-01`;
        const to = `${year}-${month}-${String(lastDay).padStart(2, '0')}`;
        return { from, to, label: `Tháng ${parseInt(month, 10)}/${year} (01/${month} → ${lastDay}/${month}/${year})` };
    }

    if (currentTimeMode === 'year') {
        const year = document.getElementById('modalYearSelect').value;
        const from = `${year}-01-01`;
        const to = `${year}-12-31`;
        return { from, to, label: `Cả năm ${year} (01/01/${year} → 31/12/${year})` };
    }

    if (currentTimeMode === 'range') {
        const fromInput = document.getElementById('modalDateFrom');
        const toInput = document.getElementById('modalDateTo');
        const from = fromInput ? fromInput.value : '';
        const to = toInput ? toInput.value : '';
        let label = 'Khoảng ngày tùy chọn';
        if (from && to) {
            label = `Từ ${formatDisplayDate(from)} đến ${formatDisplayDate(to)}`;
        } else if (from) {
            label = `Từ ngày ${formatDisplayDate(from)}`;
        } else if (to) {
            label = `Đến ngày ${formatDisplayDate(to)}`;
        } else {
            label = `Chưa chọn ngày cụ thể (mặc định tải toàn bộ)`;
        }
        return { from, to, label };
    }

    return { from: '', to: '', label: 'Toàn bộ thời gian (Mặc định tải hết)' };
}

function formatDisplayDate(ymd) {
    if (!ymd) return '';
    const parts = ymd.split('-');
    if (parts.length === 3) {
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
    return ymd;
}

function updateSummaryBanner() {
    const classSelect = document.getElementById('modalClassSelect');
    let hasClass = false;
    let selectedClassText = 'Tất cả lớp học';

    if (classSelect && classSelect.value) {
        const selOpt = classSelect.options[classSelect.selectedIndex];
        if (selOpt && selOpt.value) {
            selectedClassText = selOpt.text;
            hasClass = true;
        }
    }
    const rangeInfo = getDateRangeForCurrentMode();

    const bannerText = document.getElementById('summaryText');
    const bannerHint = document.getElementById('summaryHint');

    if (bannerText) {
        bannerText.innerHTML = `Đang chọn: <strong>${selectedClassText}</strong> • <strong>${rangeInfo.label}</strong>`;
    }

    if (bannerHint) {
        if (!hasClass) {
            if (currentTimeMode === 'all') {
                bannerHint.textContent = 'Nếu không chọn lớp, hệ thống sẽ mặc định xuất dữ liệu của toàn bộ các lớp từ trước đến nay.';
            } else if (currentTimeMode === 'month') {
                const month = document.getElementById('modalMonthSelect').value;
                const year = document.getElementById('modalMonthYearSelect').value;
                bannerHint.textContent = `Nếu không chọn lớp, hệ thống sẽ mặc định xuất dữ liệu của toàn bộ các lớp trong Tháng ${parseInt(month, 10)}/${year}.`;
            } else if (currentTimeMode === 'year') {
                const year = document.getElementById('modalYearSelect').value;
                bannerHint.textContent = `Nếu không chọn lớp, hệ thống sẽ mặc định xuất dữ liệu của toàn bộ các lớp trong Năm ${year}.`;
            } else {
                bannerHint.textContent = 'Nếu không chọn lớp, hệ thống sẽ mặc định xuất dữ liệu của toàn bộ các lớp theo khoảng ngày đã chọn.';
            }
        } else {
            if (currentTimeMode === 'all') {
                bannerHint.textContent = `Chỉ xuất dữ liệu của riêng lớp ${selectedClassText} từ trước đến nay.`;
            } else {
                bannerHint.textContent = `Chỉ xuất dữ liệu của riêng lớp ${selectedClassText} theo mốc thời gian đã chọn.`;
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    ['modalClassSelect', 'modalMonthSelect', 'modalMonthYearSelect', 'modalYearSelect'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', updateSummaryBanner);
        }
    });

    const fromHidden = document.getElementById('modalDateFrom');
    const toHidden = document.getElementById('modalDateTo');
    if (fromHidden) {
        fromHidden.addEventListener('change', updateSummaryBanner);
    }
    if (toHidden) {
        toHidden.addEventListener('change', updateSummaryBanner);
    }
});

function submitExportModal() {
    if (!currentReportType) return;
    const config = reportConfigs[currentReportType];
    if (!config) return;

    const classId = document.getElementById('modalClassSelect').value;
    const rangeInfo = getDateRangeForCurrentMode();

    const params = new URLSearchParams();
    if (classId) params.append('class_id', classId);
    if (rangeInfo.from) params.append('date_from', rangeInfo.from);
    if (rangeInfo.to) params.append('date_to', rangeInfo.to);

    const queryString = params.toString();
    const targetUrl = config.url + (queryString ? '?' + queryString : '');

    const submitBtn = document.getElementById('modalSubmitBtn');
    const originalHtml = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xuất file...';
    submitBtn.style.pointerEvents = 'none';

    setTimeout(() => {
        window.location.href = targetUrl;
        setTimeout(() => {
            submitBtn.innerHTML = originalHtml;
            submitBtn.style.pointerEvents = '';
            closeExportModal();
        }, 1500);
    }, 200);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeExportModal();
    }
});
</script>
@endsection
