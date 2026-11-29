@props([
    'type' => 'success',
    'message' => null,
    'icon' => null,
    'dismissible' => true,
])

@php
    $type = in_array($type, ['success', 'danger', 'error', 'warning', 'info'], true) ? $type : 'success';
    if ($type === 'error') {
        $type = 'danger';
    }

    $defaultIcons = [
        'success' => 'fa-check-circle',
        'danger' => 'fa-exclamation-triangle',
        'warning' => 'fa-exclamation-circle',
        'info' => 'fa-info-circle',
    ];

    $iconClass = $icon ?: ($defaultIcons[$type] ?? 'fa-info-circle');
    if (!str_starts_with($iconClass, 'fa-') && !str_starts_with($iconClass, 'fa ')) {
        $iconClass = 'fa-' . $iconClass;
    }
@endphp

<style>
    .center-alert {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        padding: 12px 18px !important;
        border-radius: 12px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        line-height: 1.45 !important;
        margin-bottom: 20px !important;
        box-sizing: border-box !important;
        transition: opacity 0.2s ease, transform 0.2s ease !important;
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
    }

    .center-alert--success {
        background: #ecfdf5 !important;
        color: #047857 !important;
        border: 1px solid #a7f3d0 !important;
        border-left: 4px solid #10b981 !important;
    }

    .center-alert--danger {
        background: #fef2f2 !important;
        color: #b91c1c !important;
        border: 1px solid #fecaca !important;
        border-left: 4px solid #ef4444 !important;
    }

    .center-alert--warning {
        background: #fffbeb !important;
        color: #b45309 !important;
        border: 1px solid #fde68a !important;
        border-left: 4px solid #f59e0b !important;
    }

    .center-alert--info {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe !important;
        border-left: 4px solid #3b82f6 !important;
    }

    .center-alert-content {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        min-width: 0 !important;
        flex: 1 !important;
    }

    .center-alert-icon {
        font-size: 16px !important;
        flex-shrink: 0 !important;
        line-height: 1 !important;
    }

    .center-alert-body {
        min-width: 0 !important;
        flex: 1 !important;
    }

    .center-alert-close {
        background: transparent !important;
        border: none !important;
        cursor: pointer !important;
        padding: 4px 6px !important;
        font-size: 16px !important;
        line-height: 1 !important;
        opacity: 0.6 !important;
        color: inherit !important;
        transition: opacity 0.15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 6px !important;
    }

    .center-alert-close:hover {
        opacity: 1 !important;
        background: rgba(0, 0, 0, 0.05) !important;
    }
</style>

<div {{ $attributes->merge(['class' => 'center-alert center-alert--' . $type]) }} role="alert">
    <div class="center-alert-content">
        <i class="fa {{ $iconClass }} center-alert-icon" aria-hidden="true"></i>
        <div class="center-alert-body">
            {{ $message ?? $slot }}
        </div>
    </div>
    @if($dismissible)
        <button type="button" class="center-alert-close" aria-label="Đóng thông báo" onclick="this.closest('.center-alert').remove()">
            <i class="fa fa-times" aria-hidden="true"></i>
        </button>
    @endif
</div>
