@props([
    'id' => 'centerConfirmModal',
    'title' => 'Xác nhận',
    'message' => 'Bạn có chắc chắn muốn thực hiện hành động này?',
    'confirmText' => 'Xác nhận',
    'cancelText' => 'Hủy',
    'type' => 'danger',
])

@php
    $type = in_array($type, ['danger', 'warning', 'info', 'success'], true) ? $type : 'danger';

    $iconMap = [
        'danger'  => ['fa-trash',       'center-confirm-modal-badge--danger'],
        'warning' => ['fa-exclamation', 'center-confirm-modal-badge--warning'],
        'info'    => ['fa-info',        'center-confirm-modal-badge--info'],
        'success' => ['fa-check',       'center-confirm-modal-badge--success'],
    ];

    [$icon, $iconBadgeClass] = $iconMap[$type];
@endphp

<style>
    .center-confirm-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 999999;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-sizing: border-box;
    }

    .center-confirm-modal-overlay.is-open {
        display: flex;
        animation: centerConfirmFadeIn 0.15s ease;
    }

    @keyframes centerConfirmFadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    .center-confirm-modal-card {
        background: #ffffff !important;
        border-radius: 16px !important;
        max-width: 420px !important;
        width: 100% !important;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22) !important;
        border: 1px solid #e2e8f0 !important;
        padding: 24px 24px 20px !important;
        box-sizing: border-box !important;
        animation: centerConfirmCardPop 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
    }

    @keyframes centerConfirmCardPop {
        from { opacity: 0; transform: scale(0.94) translateY(6px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .center-confirm-modal-head {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin-bottom: 10px !important;
    }

    .center-confirm-modal-badge {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 13px !important;
        flex-shrink: 0 !important;
    }

    .center-confirm-modal-badge--danger  { background: #dc2626 !important; color: #fff !important; }
    .center-confirm-modal-badge--warning { background: #f59e0b !important; color: #fff !important; }
    .center-confirm-modal-badge--info    { background: #2563eb !important; color: #fff !important; }
    .center-confirm-modal-badge--success { background: var(--primary-color, #1E3A8A) !important; color: #fff !important; }

    .center-confirm-modal-title {
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        margin: 0 !important;
        line-height: 1.3 !important;
    }

    .center-confirm-modal-body {
        font-size: 13.5px !important;
        color: #475569 !important;
        line-height: 1.55 !important;
        margin: 0 0 20px 0 !important;
        word-break: break-word !important;
    }

    .center-confirm-modal-foot {
        display: flex !important;
        justify-content: flex-end !important;
        gap: 8px !important;
    }

    .center-confirm-modal-btn {
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        height: 34px !important;
        min-width: 72px !important;
        padding: 0 18px !important;
        cursor: pointer !important;
        border: none !important;
        transition: all 0.15s ease !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        outline: none !important;
    }

    .center-confirm-modal-btn--cancel {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1.5px solid #e2e8f0 !important;
    }

    .center-confirm-modal-btn--cancel:hover {
        background: #e2e8f0 !important;
        color: #1e293b !important;
    }

    .center-confirm-modal-btn--confirm-danger {
        background: #dc2626 !important;
        color: #fff !important;
    }

    .center-confirm-modal-btn--confirm-danger:hover {
        background: #b91c1c !important;
        transform: translateY(-1px) !important;
    }

    .center-confirm-modal-btn--confirm-warning {
        background: #f59e0b !important;
        color: #fff !important;
    }

    .center-confirm-modal-btn--confirm-warning:hover {
        background: #d97706 !important;
        transform: translateY(-1px) !important;
    }

    .center-confirm-modal-btn--confirm-info {
        background: #2563eb !important;
        color: #fff !important;
    }

    .center-confirm-modal-btn--confirm-info:hover {
        background: #1d4ed8 !important;
        transform: translateY(-1px) !important;
    }

    .center-confirm-modal-btn--confirm-success {
        background: var(--primary-color, #1E3A8A) !important;
        color: #fff !important;
    }

    .center-confirm-modal-btn--confirm-success:hover {
        background: var(--primary-dark, #172554) !important;
        transform: translateY(-1px) !important;
    }
</style>

<div
    class="center-confirm-modal-overlay"
    id="{{ $id }}"
    onclick="if(event.target===this) window.__centerConfirmModal_cancel('{{ $id }}')"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div class="center-confirm-modal-card">
        <div class="center-confirm-modal-head">
            <span class="center-confirm-modal-badge {{ $iconBadgeClass }}">
                <i class="fa {{ $icon }}" aria-hidden="true"></i>
            </span>
            <h4 class="center-confirm-modal-title" id="{{ $id }}-title">{{ $title }}</h4>
        </div>
        <div class="center-confirm-modal-body" id="{{ $id }}-body">
            {{ $message ?? $slot }}
        </div>
        <div class="center-confirm-modal-foot">
            <button
                type="button"
                class="center-confirm-modal-btn center-confirm-modal-btn--cancel"
                onclick="window.__centerConfirmModal_cancel('{{ $id }}')"
            >
                {{ $cancelText }}
            </button>
            <button
                type="button"
                class="center-confirm-modal-btn center-confirm-modal-btn--confirm-{{ $type }}"
                id="{{ $id }}-confirm-btn"
                autofocus
            >
                {{ $confirmText }}
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__centerConfirmModalInitialized) return;
    window.__centerConfirmModalInitialized = true;

    const callbacks = {};

    /**
     * Open the confirm modal and return a Promise that resolves to true/false.
     *
     * @param {string} id
     * @param {object} options
     *
     * @return {Promise<boolean>}
     */
    window.centerConfirmModal = function (id, options) {
        const overlay = document.getElementById(id);

        if (!overlay) return Promise.resolve(false);

        const bodyEl = document.getElementById(id + '-body');
        const confirmBtn = document.getElementById(id + '-confirm-btn');

        if (options && options.message && bodyEl) {
            bodyEl.textContent = options.message;
        }

        overlay.classList.add('is-open');

        return new Promise(function (resolve) {
            callbacks[id] = resolve;

            confirmBtn.onclick = function () {
                window.__centerConfirmModal_confirm(id);
            };
        });
    };

    window.__centerConfirmModal_confirm = function (id) {
        const overlay = document.getElementById(id);

        if (overlay) overlay.classList.remove('is-open');

        if (callbacks[id]) {
            callbacks[id](true);
            delete callbacks[id];
        }
    };

    window.__centerConfirmModal_cancel = function (id) {
        const overlay = document.getElementById(id);

        if (overlay) overlay.classList.remove('is-open');

        if (callbacks[id]) {
            callbacks[id](false);
            delete callbacks[id];
        }
    };

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;

        const visibleModal = document.querySelector('.center-confirm-modal-overlay.is-open');

        if (visibleModal) {
            window.__centerConfirmModal_cancel(visibleModal.id);
        }
    });
})();
</script>
