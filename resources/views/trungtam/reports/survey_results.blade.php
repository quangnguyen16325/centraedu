@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<style>
.order-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    color: #0f172a;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.order-status-summary {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 20px;
    display: grid;
    grid-template-columns: 180px repeat(3, minmax(0, 1fr));
    gap: 12px;
    align-items: center;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
}
.order-status-title {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.order-status-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #edf2f7;
}
.order-status-dot {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.order-status-item strong {
    display: block;
    font-size: 18px;
    color: #0f172a;
    line-height: 1;
    font-weight: 800;
}
.order-status-item span {
    display: block;
    font-size: 11px;
    color: #64748b;
    margin-top: 3px;
    font-weight: 600;
}

.order-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px 22px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
}
.order-muted {
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.order-view-switcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    padding: 3px;
    height: 42px;
    box-sizing: border-box;
    border-radius: 999px;
    border: 1.5px solid var(--primary-color, #1E3A8A);
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
    gap: 0;
}
.order-switch-pill {
    position: absolute;
    top: 3px;
    left: 3px;
    height: calc(100% - 6px);
    width: 0;
    background: var(--primary-color, #1E3A8A);
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), width 0.3s ease;
    z-index: 1;
    pointer-events: none;
}
.order-switch-btn {
    border: none;
    background: transparent !important;
    height: 34px;
    padding: 0 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    line-height: 1;
    position: relative;
    z-index: 2;
    transition: color 0.25s ease;
    box-shadow: none !important;
    margin: 0;
}
.order-switch-btn i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    line-height: 1;
}
.order-switch-btn:hover {
    color: var(--primary-color, #1E3A8A);
}
.order-switch-btn.active {
    color: #ffffff !important;
}

/* ── Order Table Exact Sync from orders/index ── */
.order-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.order-table-wrap::-webkit-scrollbar {
    display: none;
}
.order-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1100px;
    font-size: 13px;
}
.order-table thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 13px 16px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    white-space: nowrap;
}
.order-table tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #334155;
    white-space: nowrap;
}
.order-table tbody td:nth-child(3) {
    white-space: normal;
}
.order-table tbody tr:last-child td {
    border-bottom: none;
}
.order-table tbody tr:hover td {
    background: #f8fafc;
}

.order-code-title {
    font-weight: 800;
    color: #0f172a;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.order-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
}
.order-badge-pending {
    background: #fff7ed;
    color: #c2410c;
    border: 1px solid #fed7aa;
}
.order-badge-paid {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
}
.order-badge-confirmed {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}
.order-badge-cancelled {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}
.order-badge-refunded {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}

.order-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    margin-top: 4px;
}
.order-chip-program {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.order-chip-class {
    background: #f5f3ff;
    color: #7c3aed;
    border: 1px solid #ddd6fe;
}

.order-action-group {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px;
}
.order-action-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 34px !important;
    height: 34px !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 8px;
    border: 1px solid transparent;
    text-decoration: none !important;
    cursor: pointer;
    transition: all 0.15s ease;
    font-size: 13px;
    line-height: 1 !important;
    box-sizing: border-box !important;
    vertical-align: middle !important;
    appearance: none;
    -webkit-appearance: none;
    outline: none !important;
    flex-shrink: 0;
    transform: none;
}
.order-action-btn i {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
}
.order-mobile-cards {
    display: none;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}
.order-card-item {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    transition: all 0.25s cubic-bezier(.4, 0, .2, 1);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}
.order-card-item:hover {
    transform: translateY(-3px);
    border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    box-shadow: 0 12px 30px rgba(var(--primary-rgb, 30, 58, 138), 0.12);
}
.order-card-code {
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 6px;
    line-height: 1.4;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.2s ease;
}
.order-card-body-top {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.order-metric-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: auto;
    margin-bottom: 16px;
}
.order-metric-card {
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 10px;
    padding: 10px 8px;
    text-align: center;
    transition: all 0.2s ease;
}
.order-metric-card.highlight {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.03);
    border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.15);
}
.order-metric-label {
    font-size: 9px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}
.order-metric-value {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
}

.order-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}
.order-empty {
    padding: 48px 20px;
    text-align: center;
    color: #64748b;
}
.order-empty-icon {
    font-size: 40px;
    color: #cbd5e1;
    margin-bottom: 12px;
}
.order-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 6px 12px;
    margin-bottom: 10px;
    font-weight: 600;
}

@media (max-width: 1200px) {
    .order-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .order-status-summary {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .order-status-title {
        grid-column: 1 / -1;
        margin-bottom: 2px;
    }
    .order-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .order-mobile-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .order-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .order-status-summary {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        padding: 14px;
        gap: 8px;
    }
    .order-status-title {
        grid-column: 1 / -1;
    }
    .order-status-item {
        padding: 8px 10px;
        gap: 8px;
    }
    .order-status-dot {
        width: 30px;
        height: 30px;
        font-size: 12px;
    }
    .order-status-item strong {
        font-size: 15px;
    }
    .order-status-item span {
        font-size: 10px;
    }
    .order-filter-grid {
        grid-template-columns: 1fr;
    }
    .order-mobile-cards {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 480px) {
    .order-status-summary {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="order-page">
    <x-center.page-header
        title="Kết quả khảo sát lộ trình"
        description="Danh sách các đợt khảo sát chương trình, báo cáo kết quả và lượt phản hồi của học viên trong hệ thống."
        icon="fa-file-text-o"
        badge="{{ number_format($total) }} đợt khảo sát"
    />

    <x-center.stat-cards :items="[
        ['icon' => 'fa-list-alt', 'count' => $stats['total_surveys'] ?? 0, 'label' => 'Tổng đợt khảo sát', 'type' => 'primary'],
        ['icon' => 'fa-check-circle-o', 'count' => $stats['active_surveys'] ?? 0, 'label' => 'Khảo sát đang hoạt động', 'type' => 'success'],
        ['icon' => 'fa-question-circle', 'count' => $stats['total_questions'] ?? 0, 'label' => 'Tổng số câu hỏi', 'type' => 'info'],
        ['icon' => 'fa-users', 'count' => $stats['total_responses'] ?? 0, 'label' => 'Lượt học viên phản hồi', 'type' => 'purple'],
    ]" />

    <div class="order-status-summary">
        <div class="order-status-title">Tổng quan trạng thái</div>
        <div class="order-status-item">
            <div class="order-status-dot" style="background:#ecfdf5;color:#047857"><i class="fa fa-play"></i></div>
            <div>
                <strong>{{ number_format($stats['active_surveys'] ?? 0) }}</strong>
                <span>Đang hoạt động</span>
            </div>
        </div>
        <div class="order-status-item">
            <div class="order-status-dot" style="background:#fff7ed;color:#c2410c"><i class="fa fa-edit"></i></div>
            <div>
                <strong>{{ number_format($stats['draft_surveys'] ?? 0) }}</strong>
                <span>Bản nháp</span>
            </div>
        </div>
        <div class="order-status-item">
            <div class="order-status-dot" style="background:#fef2f2;color:#b91c1c"><i class="fa fa-lock"></i></div>
            <div>
                <strong>{{ number_format($stats['closed_surveys'] ?? 0) }}</strong>
                <span>Đã đóng</span>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert" style="margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <x-center.filter-bar
        id="surveyFilterForm"
        :action="route('ad.center.report.surveyResults')"
        title="Bộ lọc nâng cao"
        :default-collapsed="empty($hasAdvancedFilters) && !$errors->any()"
        search-name="search"
        search-label="Từ khóa tìm kiếm"
        :search-value="old('search', $filters['search'] ?? '')"
        search-placeholder="Nhập tên khảo sát hoặc mô tả"
        :reset-url="route('ad.center.report.surveyResults')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="surveyScope"
                name="scope"
                :options="$scopeSelectOptions"
                :selected="(string) old('scope', $filters['scope'] ?? '')"
                placeholder="Tất cả phạm vi"
                label="Phạm vi áp dụng"
            />
            <x-center.form-select
                id="surveyStatus"
                name="status"
                :options="$statusSelectOptions"
                :selected="(string) old('status', $filters['status'] ?? '')"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />
            <div>
                <label class="center-filter-label" for="surveyDateFrom">Ngày tạo từ</label>
                <input type="date" id="surveyDateFrom" name="date_from" class="center-filter-search-input" style="padding-left:14px" value="{{ old('date_from', $filters['date_from'] ?? '') }}" max="{{ $surveyMaxDate }}" data-max-date="{{ $surveyMaxDate }}">
            </div>
            <div>
                <label class="center-filter-label" for="surveyDateTo">Ngày tạo đến</label>
                <input type="date" id="surveyDateTo" name="date_to" class="center-filter-search-input" style="padding-left:14px" value="{{ old('date_to', $filters['date_to'] ?? '') }}" min="{{ old('date_from', $filters['date_from'] ?? '') }}" max="{{ $surveyMaxDate }}">
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="order-panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px">
            <div>
                <div style="font-size:16px;font-weight:800;color:#0f172a">Danh sách khảo sát</div>
                <div class="order-muted">Hiển thị {{ number_format($surveys->total()) }} kết quả tìm kiếm theo bộ lọc</div>
            </div>
            <div class="order-view-switcher">
                <div class="order-switch-pill" id="orderSwitchPill"></div>
                <button type="button" class="order-switch-btn active" id="btnSwitchCard" onclick="switchSurveyView('card')" title="Xem dạng Thẻ">
                    <i class="fa fa-th-large"></i> Thẻ
                </button>
                <button type="button" class="order-switch-btn" id="btnSwitchTable" onclick="switchSurveyView('table')" title="Xem dạng Bảng">
                    <i class="fa fa-table"></i> Bảng
                </button>
            </div>
        </div>

        <div class="order-table-scroll-hint">
            <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
        </div>

        <div class="order-table-wrap">
            <table class="order-table">
                <thead>
                    <tr>
                        <th style="width:60px;text-align:center">STT</th>
                        <th style="width:250px">Tên khảo sát & ID</th>
                        <th style="width:280px">Mô tả / Phạm vi áp dụng</th>
                        <th style="width:140px;text-align:center">Số câu hỏi</th>
                        <th style="width:140px;text-align:center">Lượt phản hồi</th>
                        <th style="width:140px;text-align:center">Trạng thái</th>
                        <th style="width:160px">Ngày tạo</th>
                        <th style="width:120px;text-align:right">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($surveys as $i => $s)
                        <tr>
                            <td style="text-align:center;color:#64748b;font-weight:600">
                                {{ $surveyIndexStart + $i }}
                            </td>
                            <td>
                                <div class="order-code-title">
                                    <i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i>
                                    <span>{{ $s->name_display }}</span>
                                </div>
                                <div class="order-muted">ID: #{{ $s->id }}</div>
                            </td>
                            <td>
                                <div style="color:#334155;font-weight:500;margin-bottom:4px">
                                    {{ $s->description_display }}
                                </div>
                                @if($s->program_name)
                                    <span class="order-chip order-chip-program">
                                        <i class="fa fa-graduation-cap"></i> {{ $s->program_name }}
                                    </span>
                                @endif
                            </td>
                            <td style="text-align:center">
                                <span style="font-size:16px;font-weight:800;color:#0f172a">
                                    {{ number_format($s->so_cau) }}
                                </span>
                            </td>
                            <td style="text-align:center">
                                <span style="font-size:16px;font-weight:800;color:var(--primary-color, #1E3A8A)">
                                    {{ number_format($s->so_phanhoi) }}
                                </span>
                            </td>
                            <td style="text-align:center">
                                <span class="{{ $s->status_badge_class }}">
                                    @if(!empty($s->status_label) && $s->status_label !== '—')
                                        <i class="fa fa-circle" style="font-size:8px"></i>
                                    @endif
                                    {{ $s->status_label ?: '—' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:600;color:#0f172a">
                                    {{ $s->created_at_display }}
                                </div>
                            </td>
                            <td style="text-align:right">
                                <div class="order-action-group" style="justify-content:flex-end">
                                    <a href="{{ route('ad.center.survey.edit', $s->id) }}" class="center-act-btn center-act-btn-edit" title="Chỉnh sửa mẫu khảo sát">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <a href="{{ route('ad.center.survey.show', $s->id) }}" class="center-act-btn center-act-btn-view" title="Xem chi tiết khảo sát & kết quả">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="order-empty">
                                <div class="order-empty-icon"><i class="fa fa-inbox"></i></div>
                                <div style="font-weight:700;font-size:15px;color:#334155;margin-bottom:4px">Chưa có dữ liệu khảo sát phù hợp</div>
                                <div style="font-size:13px">Thử thay đổi hoặc xóa các tiêu chí bộ lọc để xem đầy đủ danh sách.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="order-mobile-cards">
            @forelse($surveys as $s)
                <div class="order-card-item">
                    <div class="order-card-body-top">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                            <span class="{{ $s->status_badge_class }}">
                                @if(!empty($s->status_label) && $s->status_label !== '—')
                                    <i class="fa fa-circle" style="font-size:7px"></i>
                                @endif
                                {{ $s->status_label ?: '—' }}
                            </span>
                            <span class="order-muted">ID: #{{ $s->id }}</span>
                        </div>

                        <div class="order-card-code">
                            <i class="fa fa-file-text-o" style="color:var(--primary-color, #1E3A8A)"></i>
                            <span>{{ $s->name_display }}</span>
                        </div>

                        <div style="font-size:13px;color:#475569;margin-bottom:12px">
                            {{ $s->description_display }}
                        </div>

                        @if($s->program_name)
                            <div style="display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap">
                                @if($s->program_name)
                                    <span class="order-chip order-chip-program"><i class="fa fa-graduation-cap"></i> {{ $s->program_name }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="order-metric-grid">
                        <div class="order-metric-card">
                            <div class="order-metric-label">Số câu hỏi</div>
                            <div class="order-metric-value">{{ number_format($s->so_cau) }}</div>
                        </div>
                        <div class="order-metric-card highlight">
                            <div class="order-metric-label" style="color:var(--primary-color, #1E3A8A)">Lượt phản hồi</div>
                            <div class="order-metric-value" style="color:var(--primary-color, #1E3A8A)">{{ number_format($s->so_phanhoi) }}</div>
                        </div>
                        <div class="order-metric-card">
                            <div class="order-metric-label">Ngày tạo</div>
                            <div class="order-metric-value" style="font-size:12px">{{ $s->created_at_display }}</div>
                        </div>
                        <div class="order-metric-card">
                            <div class="order-metric-label">Trạng thái</div>
                            <div class="order-metric-value" style="font-size:12px">{{ $s->status_label ?: '—' }}</div>
                        </div>
                    </div>

                    <div class="order-card-footer">
                        <div style="font-size:11px;color:#94a3b8">
                            <span style="font-weight:700;color:#64748b">ID: #{{ $s->id }}</span>
                        </div>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('ad.center.survey.edit', $s->id) }}" class="center-act-btn center-act-btn-edit" title="Chỉnh sửa mẫu khảo sát">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <a href="{{ route('ad.center.survey.show', $s->id) }}" class="center-act-btn center-act-btn-view" title="Xem chi tiết khảo sát & kết quả">
                                <i class="fa fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="order-empty" style="grid-column: 1 / -1">
                    <div class="order-empty-icon"><i class="fa fa-inbox"></i></div>
                    <div style="font-weight:700;font-size:15px;color:#334155;margin-bottom:4px">Chưa có dữ liệu khảo sát phù hợp</div>
                    <div style="font-size:13px">Thử thay đổi hoặc xóa các tiêu chí bộ lọc để xem đầy đủ danh sách.</div>
                </div>
            @endforelse
        </div>

        @if(!$surveys->isEmpty())
            <div style="margin-top:20px">
                @include('center.partials.center_pagination', ['paginator' => $surveys, 'itemLabel' => 'đợt khảo sát'])
            </div>
        @endif
    </div>
</div>

<script>
    function updateSwitchPill(activeBtn) {
        const pill = document.getElementById('orderSwitchPill');
        const switcher = document.querySelector('.order-view-switcher');

        if (!pill || !switcher || !activeBtn) return;

        const switcherRect = switcher.getBoundingClientRect();
        const btnRect = activeBtn.getBoundingClientRect();

        const leftOffset = btnRect.left - switcherRect.left - 3;
        const width = btnRect.width;

        pill.style.width = width + 'px';
        pill.style.transform = 'translateX(' + leftOffset + 'px)';
    }

    function checkSurveyTableScrollHint() {
        const hintEl = document.querySelector('.order-table-scroll-hint');
        const tableWrap = document.querySelector('.order-table-wrap');
        const btnTable = document.getElementById('btnSwitchTable');

        if (!hintEl || !tableWrap || !btnTable) return;

        const isTableActive = btnTable.classList.contains('active');
        const hasHorizontalScroll = tableWrap.scrollWidth > tableWrap.clientWidth + 5;

        if (isTableActive && hasHorizontalScroll) {
            hintEl.style.display = 'flex';
        } else {
            hintEl.style.display = 'none';
        }
    }

    function switchSurveyView(mode) {
        const cardEl = document.querySelector('.order-mobile-cards');
        const tableWrap = document.querySelector('.order-table-wrap');
        const btnCard = document.getElementById('btnSwitchCard');
        const btnTable = document.getElementById('btnSwitchTable');

        if (!cardEl || !tableWrap) return;

        const targetBtn = mode === 'card' ? btnCard : btnTable;

        if (mode === 'card') {
            cardEl.style.display = 'grid';
            tableWrap.style.display = 'none';

            if (btnCard) btnCard.classList.add('active');
            
            if (btnTable) btnTable.classList.remove('active');
        } else {
            cardEl.style.display = 'none';
            tableWrap.style.display = 'block';

            if (btnTable) btnTable.classList.add('active');
            
            if (btnCard) btnCard.classList.remove('active');
        }

        if (targetBtn) {
            updateSwitchPill(targetBtn);
        }

        localStorage.setItem('survey_view_mode', mode);
        checkSurveyTableScrollHint();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const dateFrom = document.getElementById('surveyDateFrom');
        const dateTo = document.getElementById('surveyDateTo');

        if (dateFrom && dateTo) {
            const maxDate = dateFrom.dataset.maxDate || '';
            const syncDateLimits = function () {
                dateFrom.max = dateTo.value && dateTo.value < maxDate ? dateTo.value : maxDate;
                dateTo.min = dateFrom.value || '';
                dateTo.max = maxDate;
            };

            dateFrom.addEventListener('change', syncDateLimits);
            dateTo.addEventListener('change', syncDateLimits);
            syncDateLimits();
        }

        const savedMode = localStorage.getItem('survey_view_mode');
        const defaultMode = savedMode || (window.innerWidth <= 768 ? 'card' : 'table');

        switchSurveyView(defaultMode);

        window.addEventListener('resize', function () {
            const activeBtn = document.querySelector('.order-switch-btn.active');
            
            if (activeBtn) {
                updateSwitchPill(activeBtn);
            }
            
            checkSurveyTableScrollHint();
        });
    });
</script>
@endsection
