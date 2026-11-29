@props([
    'id',
    'title',
    'description' => null,
    'icon' => 'fa-pencil',
    'size' => 'default',
    'onClose',
])

@once
<style>
    .center-form-modal-overlay {
        position: fixed !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100% !important;
        height: 100% !important;
        z-index: 10020 !important;
        display: none;
        align-items: center !important;
        justify-content: center !important;
        padding: 20px !important;
        background: rgba(15, 23, 42, .5) !important;
        backdrop-filter: blur(3px);
        box-sizing: border-box !important;
    }

    .center-form-modal-overlay:not(.show) {
        display: none !important;
    }

    .center-form-modal-overlay.show {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .center-form-modal-card {
        margin: auto !important;
        display: flex;
        flex-direction: column;
        width: min(100%, 720px);
        max-height: calc(100dvh - 40px);
        overflow: hidden;
        border: 1px solid #dbe5f0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
    }

    .center-form-modal-card--wide {
        width: min(100%, 1040px);
    }

    .center-form-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(180deg, #fbfdff, #fff);
    }

    .center-form-modal-head h4 {
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .center-form-modal-head h4 i {
        margin-right: 5px;
        color: #2563eb;
    }

    .center-form-modal-head p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .center-form-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: none;
        border: 0;
        border-radius: 10px;
        background: #f8fafc;
        color: #64748b;
        font-size: 15px;
        cursor: pointer;
    }

    .center-form-modal-close:hover,
    .center-form-modal-close:focus {
        background: #eff6ff;
        color: #2563eb;
    }

    .center-form-modal-card > form {
        min-height: 0;
        overflow-y: auto;
        padding: 20px;
        overscroll-behavior: contain;
    }

    @media (max-width: 767px) {
        .center-form-modal-overlay {
            padding: 10px;
        }

        .center-form-modal-card {
            max-height: calc(100dvh - 20px);
        }

        .center-form-modal-head,
        .center-form-modal-card > form {
            padding: 16px;
        }
    }
</style>
@endonce

<div id="{{ $id }}" class="center-form-modal-overlay" style="display:none" aria-hidden="true" onclick="if (event.target === this) {{ $onClose }}()">
    <div class="center-form-modal-card {{ $size === 'wide' ? 'center-form-modal-card--wide' : '' }}" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" tabindex="-1">
        <div class="center-form-modal-head">
            <div>
                <h4 id="{{ $id }}-title"><i class="fa {{ $icon }}" aria-hidden="true"></i>{{ $title }}</h4>
                @if($description)
                    <p>{{ $description }}</p>
                @endif
            </div>
            <button type="button" class="center-form-modal-close" onclick="{{ $onClose }}()" aria-label="Đóng">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
        {{ $slot }}
    </div>
</div>
