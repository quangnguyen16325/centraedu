@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<style>
    #emailTemplatePage{font-family:Inter,system-ui,-apple-system,sans-serif}
    #emailTemplatePage .email-template-filter-status{min-width:220px}
    #emailTemplatePage .email-template-category{display:inline-flex;align-items:center;margin-top:6px;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;white-space:nowrap}
    #emailTemplatePage .email-template-category--campaign{background:#eff6ff;color:#1d4ed8}
    #emailTemplatePage .email-template-category--system{background:#f5f3ff;color:#6d28d9}
    #emailTemplatePage .email-template-panel{margin-bottom:16px}
    #emailTemplatePage .email-template-table{--center-data-table-min-width:1120px}
    #emailTemplatePage .email-template-table th:last-child,#emailTemplatePage .email-template-table td:last-child{width:230px;min-width:230px}
    #emailTemplatePage .email-template-name{font-weight:700;color:#1e293b}
    #emailTemplatePage .email-template-subject{max-width:320px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    #emailTemplatePage .email-template-loading{display:none;margin-bottom:16px;padding:16px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;color:#64748b;text-align:center}
    #emailTemplatePage .email-send-btn{height:34px;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 12px;border:1px solid #d7e0ec;border-radius:9px;background:#fff;color:#475569;font-size:12px;font-weight:700;white-space:nowrap;transition:transform .2s,box-shadow .2s,border-color .2s,background .2s,color .2s}
    #emailTemplatePage .email-send-btn:hover{border-color:#1E3A8A;background:#fffafa;color:#1E3A8A;transform:translateY(-2px);box-shadow:0 7px 16px rgba(15,23,42,.14)}
    #emailTemplatePage .email-template-actions{display:flex;align-items:center;gap:7px;white-space:nowrap}
    #emailTemplatePage .email-template-action{box-sizing:border-box;width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;margin:0;border:1px solid #d7e0ec;border-radius:9px;background:#fff;color:#64748b;text-decoration:none!important;transition:transform .2s,box-shadow .2s,border-color .2s,background .2s,color .2s}
    #emailTemplatePage .email-template-action:hover{border-color:#1E3A8A;background:#fffafa;color:#1E3A8A;transform:translateY(-2px);box-shadow:0 7px 16px rgba(15,23,42,.14)}
    #emailTemplatePage .email-template-action--delete:hover{border-color:#dc2626;background:#fef2f2;color:#dc2626;box-shadow:0 7px 16px rgba(220,38,38,.15)}
    #emailTemplatePage .email-template-delete-form{display:inline-flex;margin:0}
    .email-send-overlay{position:fixed;inset:0;z-index:100100;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(15,23,42,.48);backdrop-filter:blur(3px)}
    .email-send-overlay.is-open{display:flex}
    .email-send-modal{width:min(480px,100%);overflow:hidden;border:1px solid #e2e8f0;border-radius:16px;background:#fff;box-shadow:0 24px 60px rgba(15,23,42,.24)}
    .email-send-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px;border-bottom:1px solid #edf1f6}
    .email-send-head h4{margin:0;color:#1e293b;font-size:17px;font-weight:800}
    .email-send-close{width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #e2e8f0;border-radius:9px;background:#f8fafc;color:#64748b}
    .email-send-body{padding:20px}
    .email-send-template{margin-bottom:16px;padding:10px 12px;border-radius:9px;background:#f8fafc;color:#475569;font-size:13px}
    .email-send-label{display:block;margin-bottom:7px;color:#64748b;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.4px}
    .email-send-input{box-sizing:border-box;width:100%;height:48px;padding:0 14px;border:1px solid #d7e0ec;border-radius:12px;color:#334155;font-size:14px;outline:0}
    .email-send-input:focus{border-color:#94a3b8;box-shadow:0 0 0 3px rgba(148,163,184,.15)}
    .email-send-message{display:none;margin-top:8px;font-size:12px}
    .email-send-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:20px}
    .email-modal-btn{height:40px;min-width:104px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 15px;border-radius:10px;font-size:13px;font-weight:700;transition:transform .2s,box-shadow .2s}
    .email-modal-btn:hover{transform:translateY(-2px);box-shadow:0 7px 16px rgba(15,23,42,.14)}
    .email-modal-cancel{border:1px solid #d7e0ec;background:#fff;color:#64748b}
    .email-modal-submit{border:0;background:#1E3A8A;color:#fff;box-shadow:0 4px 10px rgba(30, 58, 138,.22)}
</style>

<div class="col-md-12" id="emailTemplatePage">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-envelope-o"
        :action-url="route($createRoute)"
        :action-label="$createButtonLabel"
        action-icon="fa-plus"
    />

    <x-center.stat-cards :items="[
        ['count' => $totalCount, 'label' => $totalLabel, 'icon' => 'fa-envelope-o', 'type' => 'primary'],
        ['count' => $statusCounts[$statusActive] ?? 0, 'label' => $statusLabels[$statusActive], 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['count' => $statusCounts[$statusInactive] ?? 0, 'label' => $statusLabels[$statusInactive], 'icon' => 'fa-pause-circle', 'type' => 'warning'],
    ]" />

    <x-center.filter-bar
        id="emailTemplateFilterForm"
        :action="route($indexRoute)"
        :title="$filterLabel"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        :search-placeholder="$searchPlaceholder"
        :reset-url="route($indexRoute)"
    >
        <x-slot:fields>
            <x-center.form-select
                id="email-template-status"
                name="status"
                class="email-template-filter-status"
                :options="$statusOptions"
                :selected="$filters['status'] ?? ''"
                :placeholder="$filterAllStatus"
                label="Trạng thái"
            />
            <x-center.form-select
                id="email-template-category"
                name="category"
                class="email-template-filter-status"
                :options="$categoryOptions"
                :selected="$filters['category'] ?? ''"
                :placeholder="$filterAllCategory"
                label="Loại mẫu"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div id="emailTemplateLoading" class="email-template-loading" role="status" aria-live="polite">
        <i class="fa fa-spinner fa-spin"></i> {{ $loadingLabel }}
    </div>

    <div id="emailTemplateTableWrap">
        @if($loadError)
            <div class="alert alert-danger" role="alert" style="border-radius:10px;font-size:13px;">
                <i class="fa fa-exclamation-circle" aria-hidden="true"></i> {{ $errorMessage }}
            </div>
        @elseif($rows->isEmpty())
            <x-center.empty-state
                id="email-template-empty"
                icon="fa-inbox"
                :title="$emptyMessage"
                description="Thử thay đổi bộ lọc hoặc tạo mẫu Email mới."
                style="display:block;"
            />
        @else
            <div class="center-data-table-panel email-template-panel">
                <div class="center-data-table-panel-head">
                    <div>
                        <strong class="center-data-table-panel-title">{{ $pageTitle }}</strong>
                        <span class="center-data-table-panel-meta">Hiển thị {{ number_format($rows->total()) }} mẫu Email</span>
                    </div>
                </div>
                <div class="center-data-table-scroll-hint"><i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng</div>
                <x-center.data-table table-class="email-template-table" min-width="1200" layout="auto" label="Danh sách mẫu Email">
                    <x-slot:head>
                    <tr>
                        <th>{{ $columnStt }}</th>
                        <th>{{ $columnLanguage }}</th>
                        <th>{{ $columnName }}</th>
                        <th>{{ $columnSubject }}</th>
                        <th>{{ $columnStatus }}</th>
                        <th>{{ $columnCreatedAt }}</th>
                        <th>{{ $columnUpdatedAt }}</th>
                        <th>{{ $columnAction }}</th>
                    </tr>
                    </x-slot:head>
                    @foreach($rows as $index => $template)
                        <tr>
                            <td>{{ $rows->firstItem() + $index }}</td>
                            <td>{{ $template->language_label }}</td>
                            <td class="email-template-name">
                                {{ $template->name_display }}
                                <br><span class="email-template-category {{ $template->category_badge_class }}">{{ $template->category_label }}</span>
                            </td>
                            <td class="email-template-subject" title="{{ $template->subject_display }}">{{ $template->subject_display }}</td>
                            <td>
                                <span class="rpt-badge {{ $template->status_badge_class }}">
                                    {{ $template->status_label }}
                                </span>
                            </td>
                            <td>{{ $template->created_at_display }}</td>
                            <td>{{ $template->updated_at_display }}</td>
                            <td>
                                <div class="email-template-actions">
                                    <button type="button" class="email-send-btn" data-email-template-id="{{ $template->id }}" data-email-template-name="{{ $template->name_display }}">
                                        <i class="fa fa-paper-plane"></i><span>Gửi Email</span>
                                    </button>
                                    <a href="{{ route($showRoute, ['id' => $template->id]) }}" class="email-template-action" title="Xem" aria-label="Xem mẫu Email">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route($editRoute, ['id' => $template->id]) }}" class="email-template-action" title="Chỉnh sửa" aria-label="Chỉnh sửa mẫu Email">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route($destroyRoute, ['id' => $template->id]) }}" class="email-template-delete-form" onsubmit="return confirm('Bạn có chắc chắn muốn xóa mẫu Email này?');">
                                        @csrf
                                        <button type="submit" class="email-template-action email-template-action--delete" title="Xóa" aria-label="Xóa mẫu Email">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-center.data-table>
            </div>
            <x-center.pagination :paginator="$rows" :query="request()->query()" item-label="mẫu Email" />
        @endif
    </div>
</div>

<div class="email-send-overlay" id="emailSendOverlay" aria-hidden="true">
    <div class="email-send-modal" role="dialog" aria-modal="true" aria-labelledby="emailSendTitle">
        <div class="email-send-head">
            <h4 id="emailSendTitle"><i class="fa fa-paper-plane"></i> Gửi Email</h4>
            <button type="button" class="email-send-close" id="emailSendClose" aria-label="Đóng"><i class="fa fa-times"></i></button>
        </div>
        <div class="email-send-body">
            <div class="email-send-template">Mẫu: <strong id="emailSendTemplateName"></strong></div>
            <label for="emailRecipient" class="email-send-label">Email người nhận *</label>
            <input type="email" id="emailRecipient" class="email-send-input" placeholder="email@example.com" autocomplete="email">
            <div class="email-send-message" id="emailSendMessage"></div>
            <div class="email-send-actions">
                <button type="button" class="email-modal-btn email-modal-cancel" id="emailSendCancel">Hủy</button>
                <button type="button" class="email-modal-btn email-modal-submit" id="emailSendSubmit">
                    <i class="fa fa-paper-plane"></i><span>Gửi</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const sendRouteTemplate = @json(route($sendRoute, ['id' => '__ID__']));
    const csrfToken = @json(csrf_token());
    const sendOverlay = document.getElementById('emailSendOverlay');
    const recipientInput = document.getElementById('emailRecipient');
    const sendMessage = document.getElementById('emailSendMessage');
    const sendSubmit = document.getElementById('emailSendSubmit');
    let selectedTemplateId = null;

    function closeSendModal() {
        sendOverlay.classList.remove('is-open');
        sendOverlay.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-email-template-id]').forEach(button => {
        button.addEventListener('click', function () {
            selectedTemplateId = this.dataset.emailTemplateId;
            document.getElementById('emailSendTemplateName').textContent = this.dataset.emailTemplateName;
            recipientInput.value = '';
            sendMessage.style.display = 'none';
            sendOverlay.classList.add('is-open');
            sendOverlay.setAttribute('aria-hidden', 'false');
            recipientInput.focus();
        });
    });

    document.getElementById('emailSendClose').addEventListener('click', closeSendModal);
    document.getElementById('emailSendCancel').addEventListener('click', closeSendModal);
    sendOverlay.addEventListener('click', event => {
        if (event.target === sendOverlay) {
            closeSendModal();
        }
    });

    sendSubmit.addEventListener('click', async function () {
        if (!selectedTemplateId) {
            return;
        }

        sendSubmit.disabled = true;
        sendMessage.style.display = 'none';

        try {
            const response = await fetch(sendRouteTemplate.replace('__ID__', selectedTemplateId), {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken},
                credentials: 'same-origin',
                body: JSON.stringify({email: recipientInput.value})
            });
            const result = await response.json();
            const validationMessage = result.errors?.email?.[0];

            sendMessage.textContent = validationMessage || result.message || 'Không thể gửi Email.';
            sendMessage.style.color = response.ok ? '#16a34a' : '#dc2626';
            sendMessage.style.display = 'block';
        } catch (error) {
            sendMessage.textContent = 'Không thể kết nối máy chủ.';
            sendMessage.style.color = '#dc2626';
            sendMessage.style.display = 'block';
        } finally {
            sendSubmit.disabled = false;
        }
    });
    const filterForm = document.getElementById('emailTemplateFilterForm');
    const loadingEl = document.getElementById('emailTemplateLoading');
    const tableWrap = document.getElementById('emailTemplateTableWrap');

    if (!filterForm || !loadingEl || !tableWrap) {
        return;
    }

    function showEmailTemplateLoading() {
        loadingEl.style.display = 'block';
        tableWrap.style.opacity = '0.45';
        tableWrap.style.pointerEvents = 'none';
        tableWrap.setAttribute('aria-busy', 'true');
    }

    function hideEmailTemplateLoading() {
        loadingEl.style.display = 'none';
        tableWrap.style.opacity = '';
        tableWrap.style.pointerEvents = '';
        tableWrap.removeAttribute('aria-busy');
    }

    filterForm.addEventListener('submit', showEmailTemplateLoading);

    document.querySelectorAll('.center-filter-btn-reset, .center-pagination a').forEach(link => {
        link.addEventListener('click', showEmailTemplateLoading);
    });

    window.addEventListener('pageshow', hideEmailTemplateLoading);
})();
</script>
@endsection
