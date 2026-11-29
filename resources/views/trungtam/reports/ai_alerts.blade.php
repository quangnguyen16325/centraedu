@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'AI Insights - Cảnh báo thông minh')
@section('content')
@include('trungtam.reports._layout')

<style>
    .ai-alerts-page {
        font-family: Inter, system-ui, -apple-system, sans-serif;
        display: flex;
        flex-direction: column;
        gap: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .ai-alerts-page .center-filter-fields > .ai-filter-field {
        flex: 1 1 160px !important;
        min-width: 130px !important;
        max-width: 200px !important;
    }

    .ai-alerts-table-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        margin-bottom: 24px;
    }

    .ai-alerts-table-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        gap: 12px;
        flex-wrap: wrap;
    }

    .ai-alerts-table-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .ai-alerts-table-meta {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
        display: block;
    }

    .ai-alerts-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .ai-alerts-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 900px;
    }

    .ai-alerts-table thead th {
        background: #f8fafc;
        padding: 12px 14px;
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .ai-alerts-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .ai-alerts-table tbody tr:hover td {
        background: #f8fafc;
    }

    .ai-alerts-table tbody tr.is-read td {
        opacity: 0.85;
    }

    .ai-alerts-table tbody tr.is-resolved td {
        background: #f0fdf4 !important;
    }

    .rpt-badge {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 4px 10px !important;
        border-radius: 9999px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        white-space: nowrap !important;
        height: auto !important;
    }

    .rpt-badge-red { background: #fee2e2 !important; color: #991b1b !important; }
    .rpt-badge-yellow { background: #fef3c7 !important; color: #92400e !important; }
    .rpt-badge-blue { background: #e0f2fe !important; color: #075985 !important; }
    .rpt-badge-green { background: #dcfce7 !important; color: #166534 !important; }
    .rpt-badge-purple { background: #f3e8ff !important; color: #6b21a8 !important; }

    .badge-tag-new {
        display: inline-flex;
        align-items: center;
        padding: 2px 6px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        vertical-align: middle;
        white-space: nowrap;
    }

    .ai-alert-title {
        font-weight: 700;
        color: #0f172a;
        display: block;
        margin-bottom: 2px;
    }

    .ai-alert-desc {
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ai-actions-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .ai-action-btn {
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        white-space: nowrap;
    }

    .ai-action-btn:hover {
        background: #f8fafc;
        color: #0f172a;
        text-decoration: none;
    }

    .ai-action-btn--resolve {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }

    .ai-action-btn--resolve:hover {
        background: #d1fae5;
        color: #065f46;
    }

    .ai-action-btn--reopen {
        background: #fff7ed;
        border-color: #fed7aa;
        color: #c2410c;
    }

    .ai-action-btn--reopen:hover {
        background: #ffedd5;
        color: #9a3412;
    }

    .ua-error-banner {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 600;
        display: none !important;
        align-items: center;
        justify-content: space-between;
    }

    .ua-error-banner:not([hidden]) {
        display: flex !important;
    }

    .ua-error-banner[hidden] {
        display: none !important;
    }

    .ai-snapshot-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        margin-top: 12px;
    }

    .ai-snapshot-item {
        display: flex;
        flex-direction: column;
    }

    .ai-snapshot-lbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: capitalize;
    }

    .ai-snapshot-val {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }
</style>

<div class="ai-alerts-page col-md-12" id="aiAlertsReport">
    <x-center.page-header
        title="Báo cáo AI Insights & Cảnh báo"
        description="Giám sát hệ thống tự động, phát hiện rủi ro học viên, lớp học và giảng viên theo thời gian thực"
        icon="magic"
        :badge="$alerts->total()"
    />

    <div id="kpi-container">
        <x-center.stat-cards :items="[
            [
                'count' => number_format($stats['critical'] ?? 0),
                'label' => $labels['critical'] ?? 'Nghiêm trọng (Critical)',
                'type' => 'danger',
                'icon' => 'exclamation-circle'
            ],
            [
                'count' => number_format($stats['warning'] ?? 0),
                'label' => $labels['warning'] ?? 'Cảnh báo (Warning)',
                'type' => 'warning',
                'icon' => 'exclamation-triangle'
            ],
            [
                'count' => number_format($stats['info'] ?? 0),
                'label' => $labels['info'] ?? 'Thông tin (Info)',
                'type' => 'info',
                'icon' => 'info-circle'
            ],
            [
                'count' => number_format($stats['unresolved'] ?? 0),
                'label' => $labels['unresolved'] ?? 'Chờ xử lý',
                'type' => 'purple',
                'icon' => 'clock-o'
            ]
        ]" />
    </div>

    <x-center.filter-bar
        id="frmAiAlerts"
        :action="route('ad.center.report.aiAlerts')"
        method="GET"
        title="Bộ lọc báo cáo AI Insights"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tìm tiêu đề, nội dung, ID..."
        :reset-url="route('ad.center.report.aiAlerts')"
    >
        <x-slot:fields>
            <div class="ai-filter-field">
                <label class="center-filter-label">Mức độ</label>
                <x-center.form-select
                    id="ai_filter_severity"
                    name="severity"
                    :selected="$filters['severity'] ?? 'all'"
                    :options="$severityOptions"
                />
            </div>

            <div class="ai-filter-field">
                <label class="center-filter-label">Loại cảnh báo</label>
                <x-center.form-select
                    id="ai_filter_alert_type"
                    name="alert_type"
                    :selected="$filters['alert_type'] ?? 'all'"
                    :options="$alertTypeOptions"
                />
            </div>

            <div class="ai-filter-field">
                <label class="center-filter-label">Trạng thái</label>
                <x-center.form-select
                    id="ai_filter_status"
                    name="status"
                    :selected="$filters['status'] ?? 'all'"
                    :options="$statusOptions"
                />
            </div>

            <div class="ai-filter-field">
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date
                    id="ai_filter_from"
                    name="from"
                    :value="$filters['from'] ?? ''"
                />
            </div>

            <div class="ai-filter-field">
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date
                    id="ai_filter_to"
                    name="to"
                    :value="$filters['to'] ?? ''"
                />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="ua-error-banner" id="aiAlertsError" hidden>
        <div class="d-flex align-items-center gap-2">
            <i class="fa fa-exclamation-triangle"></i>
            <span class="error-message">{{ $uiMessages['error'] ?? 'Không thể tải dữ liệu cảnh báo AI. Vui lòng thử lại.' }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger" id="btnRetry" style="border-radius: 8px; font-weight: 700;">
            <i class="fa fa-refresh mr-1"></i> Thử lại
        </button>
    </div>

    <div class="ai-alerts-table-panel" id="table-container-section">
        <div class="ai-alerts-table-head">
            <div>
                <h5 class="ai-alerts-table-title">Danh sách cảnh báo thông minh</h5>
                <span class="ai-alerts-table-meta">Tự động phát hiện bởi AI Engine theo 6 quy tắc giám sát hệ thống</span>
            </div>
        </div>

        @if($alerts->isEmpty())
            <x-center.empty-state
                icon="fa-check-circle"
                :title="$uiMessages['empty'] ?? 'Hệ thống đang hoạt động tốt. Chưa tìm thấy cảnh báo phù hợp với bộ lọc.'"
                description="Hệ thống tự động chạy phân tích hàng ngày. Bạn cũng có thể dùng command php artisan center:ai-analyze để chạy thủ công."
            />
        @else
            <div class="ai-alerts-table-wrap">
                <table class="ai-alerts-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">STT</th>
                            <th style="width: 110px;">Mức độ</th>
                            <th style="width: 170px;">Loại cảnh báo</th>
                            <th>Tiêu đề & Nội dung</th>
                            <th class="text-center" style="width: 130px;">Thời gian</th>
                            <th class="text-center" style="width: 130px;">Trạng thái</th>
                            <th class="text-center" style="width: 150px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        @foreach($alerts as $i => $a)
                            <tr class="{{ $a->is_read ? 'is-read' : '' }} {{ $a->is_resolved ? 'is-resolved' : '' }}" data-alert-id="{{ $a->id }}">
                                <td class="text-center font-weight-bold text-muted">
                                    {{ ($alerts->currentPage() - 1) * $alerts->perPage() + $i + 1 }}
                                </td>
                                <td>
                                    <span class="rpt-badge {{ $a->severity_badge }}">{{ $a->severity_label }}</span>
                                </td>
                                <td>
                                    <span style="font-size: 12px; font-weight: 600; color: #475569;">{{ $a->type_label }}</span>
                                </td>
                                <td>
                                    <span class="ai-alert-title">{{ $a->title }}</span>
                                    <span class="ai-alert-desc" title="{{ $a->description }}">{{ $a->description }}</span>
                                </td>
                                <td class="text-center" style="font-size: 12px; white-space: nowrap;">
                                    {{ $a->created_at ? \Carbon\Carbon::parse($a->created_at)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="text-center">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 4px;">
                                        <span class="rpt-badge {{ $a->is_resolved ? 'rpt-badge-green' : 'rpt-badge-purple' }}">
                                            {{ $a->is_resolved ? 'Đã xử lý' : 'Chờ xử lý' }}
                                        </span>
                                        @if(!$a->is_read && !$a->is_resolved)
                                            <span class="badge-tag-new" title="Chưa đọc">Mới</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="ai-actions-wrap">
                                        <button
                                            type="button"
                                            class="ai-action-btn btn-view-detail"
                                            data-alert="{{ json_encode([
                                                'id' => $a->id,
                                                'title' => $a->title,
                                                'description' => $a->description,
                                                'severity_label' => $a->severity_label,
                                                'severity_badge' => $a->severity_badge,
                                                'type_label' => $a->type_label,
                                                'target_type' => $a->target_type,
                                                'target_id' => $a->target_id,
                                                'created_at' => $a->created_at ? \Carbon\Carbon::parse($a->created_at)->format('d/m/Y H:i') : '—',
                                                'is_read' => $a->is_read,
                                                'is_resolved' => $a->is_resolved,
                                                'snapshot' => $a->parsed_snapshot ?? []
                                            ]) }}"
                                            title="Xem chi tiết"
                                        >
                                            <i class="fa fa-eye"></i> Chi tiết
                                        </button>

                                        @if(!$a->is_resolved)
                                            <button type="button" class="ai-action-btn ai-action-btn--resolve btn-trigger-action" data-id="{{ $a->id }}" data-action="resolve" title="Đánh dấu đã xử lý">
                                                <i class="fa fa-check"></i> Xử lý
                                            </button>
                                        @else
                                            <button type="button" class="ai-action-btn ai-action-btn--reopen btn-trigger-action" data-id="{{ $a->id }}" data-action="reopen" title="Mở lại cảnh báo">
                                                <i class="fa fa-undo"></i> Mở lại
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                <x-center.pagination :paginator="$alerts" :query="$filters" item-label="cảnh báo" />
            </div>
        @endif
    </div>

    <div style="padding:16px 20px; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; box-shadow: 0 4px 14px rgba(15,23,42,0.03);">
        <h5 style="margin:0 0 8px; font-weight:800; color:#0f172a; font-size:14px; display:flex; align-items:center; gap:8px;">
            <i class="fa fa-terminal text-primary"></i> <span>Chạy phân tích AI thủ công</span>
        </h5>
        <code style="display:block; padding:10px 14px; background:#0f172a; color:#38bdf8; border-radius:10px; font-size:12.5px; font-family: monospace;">php artisan center:ai-analyze</code>
        <p style="margin:8px 0 0; font-size:12px; color:#64748b; line-height: 1.5;">
            Thêm tham số <code>--dry-run</code> để xem xem trước kết quả phân tích mà không lưu vào hệ thống cơ sở dữ liệu. Hệ thống tự động quét định kỳ lúc 06:00 AM hàng ngày.
        </p>
    </div>
</div>

<div class="modal fade" id="aiAlertDetailModal" tabindex="-1" role="dialog" aria-labelledby="aiAlertDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden;">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                <div class="d-flex align-items-center gap-2">
                    <span id="modalAlertBadge" class="rpt-badge rpt-badge-blue">INFO</span>
                    <h5 class="modal-title font-weight-bold" id="aiAlertDetailModalLabel" style="font-size: 16px; color: #0f172a; margin: 0;">Chi tiết cảnh báo AI</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="outline: none; border: none; background: transparent; font-size: 20px; cursor: pointer;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <h4 id="modalAlertTitle" style="font-size: 17px; font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 8px;"></h4>
                <p id="modalAlertDesc" style="font-size: 13px; color: #475569; line-height: 1.6; margin-bottom: 16px;"></p>

                <div class="row" style="margin-bottom: 12px;">
                    <div class="col-md-6 mb-2">
                        <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Loại cảnh báo:</span>
                        <div id="modalAlertType" style="font-size: 13px; font-weight: 700; color: #0f172a;"></div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Đối tượng:</span>
                        <div id="modalAlertTarget" style="font-size: 13px; font-weight: 700; color: #0f172a;"></div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Thời gian phát hiện:</span>
                        <div id="modalAlertTime" style="font-size: 13px; font-weight: 600; color: #0f172a;"></div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Trạng thái xử lý:</span>
                        <div id="modalAlertStatus"></div>
                    </div>
                </div>

                <div id="modalSnapshotContainer">
                    <h6 style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-top: 14px; margin-bottom: 6px;">Số liệu phân tích (Snapshot):</h6>
                    <div class="ai-snapshot-grid" id="modalSnapshotGrid"></div>
                </div>
            </div>
            <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 20px;">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 700;">Đóng</button>
                <button type="button" class="btn btn-success btn-sm" id="btnModalResolve" style="border-radius: 8px; font-weight: 700;">
                    <i class="fa fa-check mr-1"></i> Đánh dấu đã xử lý
                </button>
                <button type="button" class="btn btn-warning btn-sm" id="btnModalReopen" style="border-radius: 8px; font-weight: 700;" hidden>
                    <i class="fa fa-undo mr-1"></i> Mở lại cảnh báo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let activeRequest = null;
    let searchDebounceTimer = null;
    let isReady = false;
    let currentModalAlertId = null;

    const reportContainer = document.getElementById('aiAlertsReport');
    const form = document.getElementById('frmAiAlerts');
    const errorBanner = document.getElementById('aiAlertsError');
    const btnRetry = document.getElementById('btnRetry');

    if (errorBanner) {
        errorBanner.hidden = true;
        errorBanner.style.setProperty('display', 'none', 'important');
    }

    function openModalById(modalId) {
        const modalEl = document.getElementById(modalId);
        if (!modalEl) return;

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                bsModal.show();
                return;
            } catch (e) {
            }
        }

        if (typeof window.jQuery !== 'undefined' && window.jQuery.fn && typeof window.jQuery.fn.modal === 'function') {
            try {
                window.jQuery(modalEl).modal('show');
                return;
            } catch (e) {
            }
        }

        modalEl.classList.add('show');
        modalEl.style.display = 'block';
        modalEl.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open');

        let backdrop = document.getElementById('aiAlertModalBackdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.id = 'aiAlertModalBackdrop';
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);

            backdrop.addEventListener('click', function() {
                closeModalById(modalId);
            });
        }
    }

    function closeModalById(modalId) {
        const modalEl = document.getElementById(modalId);
        if (!modalEl) return;

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            try {
                const bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
            } catch (e) {
            }
        }

        if (typeof window.jQuery !== 'undefined' && window.jQuery.fn && typeof window.jQuery.fn.modal === 'function') {
            try {
                window.jQuery(modalEl).modal('hide');
            } catch (e) {
            }
        }

        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        const backdrop = document.getElementById('aiAlertModalBackdrop');
        if (backdrop) backdrop.remove();
    }

    document.querySelectorAll('[data-dismiss="modal"], [data-bs-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', function() {
            closeModalById('aiAlertDetailModal');
        });
    });

    async function loadData(targetUrl, historyMode = 'push') {
        if (activeRequest) {
            activeRequest.abort();
        }
        activeRequest = new AbortController();

        if (errorBanner) {
            errorBanner.hidden = true;
            errorBanner.style.setProperty('display', 'none', 'important');
        }

        if (reportContainer) reportContainer.style.opacity = '0.55';

        try {
            const response = await fetch(targetUrl, {
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: activeRequest.signal
            });

            if (!response.ok) {
                throw new Error('{{ $uiMessages["error"] ?? "Không thể tải dữ liệu cảnh báo AI." }}');
            }

            const htmlText = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(htmlText, "text/html");

            const newKpis = doc.getElementById('kpi-container');
            if (newKpis) {
                document.getElementById('kpi-container').innerHTML = newKpis.innerHTML;
            }

            const newTablePanel = doc.getElementById('table-container-section');
            if (newTablePanel) {
                document.getElementById('table-container-section').innerHTML = newTablePanel.innerHTML;
            }

            if ('push' === historyMode) window.history.pushState({}, '', targetUrl);
            if ('replace' === historyMode) window.history.replaceState({}, '', targetUrl);

            bindEventListeners();
        } catch (error) {
            if (error.name !== 'AbortError') {
                if (errorBanner) {
                    const msgEl = errorBanner.querySelector('.error-message');
                    if (msgEl) msgEl.textContent = error.message || '{{ $uiMessages["error"] ?? "Không thể tải dữ liệu cảnh báo AI." }}';
                    errorBanner.hidden = false;
                    errorBanner.style.setProperty('display', 'flex', 'important');
                }
            }
        } finally {
            if (reportContainer) reportContainer.style.opacity = '1';
        }
    }

    function buildUrlFromForm() {
        const formData = new FormData(form);
        const searchParams = new URLSearchParams();
        for (const [key, value] of formData.entries()) {
            if (value && value !== 'all') searchParams.append(key, value);
        }
        return form.action + '?' + searchParams.toString();
    }

    async function sendAlertAction(id, action) {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const response = await fetch('{{ route("ad.center.report.aiAlerts.action") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ id: id, action: action })
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Thao tác không thành công.');
            }

            loadData(window.location.href, 'replace');
            closeModalById('aiAlertDetailModal');
        } catch (err) {
            alert(err.message || 'Đã có lỗi xảy ra. Vui lòng thử lại.');
        }
    }

    setTimeout(function() {
        isReady = true;
    }, 400);

    if (form) {
        form.addEventListener('change', function(e) {
            if (!isReady) return;
            if (['severity', 'alert_type', 'status', 'from', 'to'].includes(e.target.name)) {
                loadData(buildUrlFromForm(), 'push');
            }
        });

        const searchInput = form.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (!isReady) return;
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function() {
                    loadData(buildUrlFromForm(), 'push');
                }, 300);
            });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            loadData(buildUrlFromForm(), 'push');
        });
    }

    if (btnRetry) {
        btnRetry.addEventListener('click', function() {
            loadData(buildUrlFromForm(), 'replace');
        });
    }

    function bindEventListeners() {
        const container = document.getElementById('table-container-section');
        if (!container) return;

        const links = container.querySelectorAll('.center-pagination a, .pagination a');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetUrl = link.getAttribute('href');
                if (targetUrl) {
                    loadData(targetUrl, 'push');
                }
            });
        });

        container.querySelectorAll('.btn-trigger-action').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = btn.getAttribute('data-id');
                const action = btn.getAttribute('data-action');
                if (id && action) {
                    sendAlertAction(id, action);
                }
            });
        });

        container.querySelectorAll('.btn-view-detail').forEach(btn => {
            btn.addEventListener('click', function() {
                try {
                    const alertData = JSON.parse(btn.getAttribute('data-alert'));
                    openDetailModal(alertData);
                } catch (e) {
                    console.error('Error opening alert detail modal:', e);
                }
            });
        });
    }

    function openDetailModal(alert) {
        currentModalAlertId = alert.id;
        document.getElementById('modalAlertTitle').textContent = alert.title || '';
        document.getElementById('modalAlertDesc').textContent = alert.description || 'Không có mô tả chi tiết.';

        const badgeEl = document.getElementById('modalAlertBadge');
        badgeEl.textContent = alert.severity_label || 'INFO';
        badgeEl.className = 'rpt-badge ' + (alert.severity_badge || 'rpt-badge-blue');

        document.getElementById('modalAlertType').textContent = alert.type_label || '';
        document.getElementById('modalAlertTarget').textContent = (alert.target_type || '') + ': ' + (alert.target_id || 'N/A');
        document.getElementById('modalAlertTime').textContent = alert.created_at || '—';

        const statusEl = document.getElementById('modalAlertStatus');
        statusEl.innerHTML = `<span class="rpt-badge ${alert.is_resolved ? 'rpt-badge-green' : 'rpt-badge-purple'}">${alert.is_resolved ? 'Đã xử lý' : 'Chờ xử lý'}</span>`;

        const btnResolve = document.getElementById('btnModalResolve');
        const btnReopen = document.getElementById('btnModalReopen');
        if (alert.is_resolved) {
            btnResolve.hidden = true;
            btnReopen.hidden = false;
        } else {
            btnResolve.hidden = false;
            btnReopen.hidden = true;
        }

        const grid = document.getElementById('modalSnapshotGrid');
        grid.innerHTML = '';
        const snapshot = alert.snapshot || {};
        const keys = Object.keys(snapshot);

        if (keys.length > 0) {
            document.getElementById('modalSnapshotContainer').style.display = 'block';
            keys.forEach(k => {
                const item = document.createElement('div');
                item.className = 'ai-snapshot-item';
                item.innerHTML = `<span class="ai-snapshot-lbl">${k.replace(/_/g, ' ')}</span><span class="ai-snapshot-val">${snapshot[k]}</span>`;
                grid.appendChild(item);
            });
        } else {
            document.getElementById('modalSnapshotContainer').style.display = 'none';
        }

        if (!alert.is_read) {
            sendAlertAction(alert.id, 'mark_read');
        }

        openModalById('aiAlertDetailModal');
    }

    document.getElementById('btnModalResolve').addEventListener('click', function() {
        if (currentModalAlertId) {
            sendAlertAction(currentModalAlertId, 'resolve');
        }
    });

    document.getElementById('btnModalReopen').addEventListener('click', function() {
        if (currentModalAlertId) {
            sendAlertAction(currentModalAlertId, 'reopen');
        }
    });

    bindEventListeners();

    window.addEventListener('popstate', function() {
        loadData(window.location.href, 'none');
    });
});
</script>
@stop
