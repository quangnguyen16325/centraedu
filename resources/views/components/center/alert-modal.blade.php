@props([
    'type' => 'success',
    'title' => null,
    'message' => null,
    'buttonText' => 'OK',
    'id' => 'centerAlertModal',
])

@php
    $type = in_array($type, ['success', 'danger', 'error', 'warning', 'info'], true) ? $type : 'success';
    $isError = in_array($type, ['danger', 'error'], true);
    $isWarning = $type === 'warning';
    $isInfo = $type === 'info';

    if (!$title) {
        if ($isError) {
            $title = 'Thất bại';
        } elseif ($isWarning) {
            $title = 'Cảnh báo';
        } elseif ($isInfo) {
            $title = 'Thông báo';
        } else {
            $title = 'Thành công';
        }
    }

    $iconBadgeClass = 'center-alert-modal-badge--success';
    $icon = 'fa-check';
    
    if ($isError) {
        $iconBadgeClass = 'center-alert-modal-badge--error';
        $icon = 'fa-times';
    } elseif ($isWarning) {
        $iconBadgeClass = 'center-alert-modal-badge--warning';
        $icon = 'fa-exclamation';
    } elseif ($isInfo) {
        $iconBadgeClass = 'center-alert-modal-badge--info';
        $icon = 'fa-info';
    }

@endphp

<style>
    .center-alert-modal-overlay {
        position: fixed !important;
        inset: 0 !important;
        background: rgba(15, 23, 42, 0.5) !important;
        backdrop-filter: blur(4px) !important;
        -webkit-backdrop-filter: blur(4px) !important;
        z-index: 999999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        box-sizing: border-box !important;
        animation: centerAlertFadeIn 0.15s ease !important;
    }

    @keyframes centerAlertFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .center-alert-modal-card {
        background: #ffffff !important;
        border-radius: 16px !important;
        max-width: 440px !important;
        width: 100% !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22) !important;
        border: 1px solid #e2e8f0 !important;
        padding: 24px 24px 20px !important;
        box-sizing: border-box !important;
        animation: centerAlertCardPop 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
    }

    @keyframes centerAlertCardPop {
        from { opacity: 0; transform: scale(0.94) translateY(6px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    .center-alert-modal-head {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin-bottom: 12px !important;
    }

    .center-alert-modal-badge {
        width: 26px !important;
        height: 26px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 12px !important;
        flex-shrink: 0 !important;
    }

    .center-alert-modal-badge--success {
        background: var(--primary-color, #1E3A8A) !important;
        color: #ffffff !important;
    }

    .center-alert-modal-badge--error {
        background: #dc2626 !important;
        color: #ffffff !important;
    }

    .center-alert-modal-badge--warning {
        background: #f59e0b !important;
        color: #ffffff !important;
    }

    .center-alert-modal-badge--info {
        background: #2563eb !important;
        color: #ffffff !important;
    }

    .center-alert-modal-title {
        font-size: 16.5px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        margin: 0 !important;
        line-height: 1.3 !important;
    }

    .center-alert-modal-body {
        font-size: 13.5px !important;
        color: #475569 !important;
        line-height: 1.5 !important;
        margin: 0 0 20px 0 !important;
        word-break: break-word !important;
    }

    .center-alert-modal-foot {
        display: flex !important;
        justify-content: flex-end !important;
    }

    .center-alert-modal-btn {
        background: var(--primary-color, #1E3A8A) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        height: 34px !important;
        min-width: 68px !important;
        padding: 0 20px !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        outline: none !important;
    }

    .center-alert-modal-btn:hover {
        background: var(--primary-dark, #172554) !important;
        color: #ffffff !important;
        transform: translateY(-1px) !important;
    }
</style>

<div class="center-alert-modal-overlay" id="{{ $id }}" onclick="if(event.target === this) this.remove()">
    <div class="center-alert-modal-card" role="dialog" aria-modal="true">
        <div class="center-alert-modal-head">
            <span class="center-alert-modal-badge {{ $iconBadgeClass }}">
                <i class="fa {{ $icon }}" aria-hidden="true"></i>
            </span>
            <h4 class="center-alert-modal-title">{{ $title }}</h4>
        </div>
        <div class="center-alert-modal-body">
            {{ $message ?? $slot }}
        </div>
        <div class="center-alert-modal-foot">
            <button type="button" class="center-alert-modal-btn" onclick="document.getElementById('{{ $id }}')?.remove()" autofocus>
                {{ $buttonText }}
            </button>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('{{ $id }}');
        
        if (!modal) return;
        
        const escHandler = function(e) {
            if (e.key === 'Escape' || e.key === 'Enter') {
                modal.remove();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);
    })();
</script>
