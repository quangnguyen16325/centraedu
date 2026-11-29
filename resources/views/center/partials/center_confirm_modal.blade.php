@php
    $modalId = $modalId ?? $id ?? 'centerConfirmModal';
    $titleId = $titleId ?? $modalId . 'Title';
    $titleTextId = $titleTextId ?? null;
    $iconId = $iconId ?? null;
    $contentId = $contentId ?? null;
    $cancelId = $cancelId ?? null;
    $confirmId = $confirmId ?? null;
    $type = $type ?? '';
    $icon = $icon ?? 'fa-info-circle';
    $title = $title ?? 'Xác nhận thao tác';
    $message = $message ?? 'Bạn chắc chắn muốn thực hiện hành động này chứ?';
    $cancelText = $cancelText ?? 'Hủy';
    $confirmText = $confirmText ?? 'Đồng ý';
    $showCancel = $showCancel ?? true;
@endphp

@once
    <style>
        .center-confirm-modal {
            position: fixed;
            z-index: 100050;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, .5);
        }

        .center-confirm-modal.is-visible {
            display: flex;
        }

        .center-confirm-dialog {
            width: min(100%, 420px);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 24px 48px rgba(15, 23, 42, .22);
        }

        .center-confirm-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 17px 20px 12px;
            color: #172033;
            font-size: 16px;
            font-weight: 700;
        }

        .center-confirm-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            flex-shrink: 0;
            font-size: 16px;
        }

        .center-confirm-icon.danger {
            background: #ffe4e6;
            color: #be123c;
        }

        .center-confirm-icon.success {
            background: #fef2f2;
            color: var(--primary-color, #1E3A8A);
        }

        .center-confirm-content {
            padding: 0 20px 18px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.55;
        }

        .center-confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .center-confirm-button {
            height: 34px;
            padding: 0 13px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .center-confirm-button:hover {
            background: #f1f5f9;
        }

        .center-confirm-button-primary {
            border-color: var(--primary-color, #1E3A8A);
            background: var(--primary-color, #1E3A8A);
            color: #fff;
        }

        .center-confirm-button-primary:hover {
            background: var(--primary-dark, #172554);
            border-color: var(--primary-dark, #172554);
        }

        .center-confirm-button-primary.success {
            border-color: var(--primary-color, #1E3A8A);
            background: var(--primary-color, #1E3A8A);
        }

        .center-confirm-button-primary.success:hover {
            border-color: var(--primary-dark, #172554);
            background: var(--primary-dark, #172554);
        }

        .center-confirm-button-primary.danger {
            border-color: #be123c;
            background: #be123c;
        }

        .center-confirm-button-primary.danger:hover {
            border-color: #9f1239;
            background: #9f1239;
        }

        @media (max-width: 640px) {
            .center-confirm-dialog {
                width: min(100%, 420px);
            }
        }
    </style>
@endonce

<div class="center-confirm-modal" id="{{ $modalId }}" aria-hidden="true" onclick="if(event.target===this){ this.style.display='none'; this.classList.remove('is-visible'); }">
    <div class="center-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="{{ $titleId }}">
        <div class="center-confirm-header" id="{{ $titleId }}">
            <span class="center-confirm-icon {{ $type }}" @if($iconId) id="{{ $iconId }}" @endif>
                <i class="fa {{ $icon }}" aria-hidden="true"></i>
            </span>
            <span @if(!empty($titleTextId)) id="{{ $titleTextId }}" @endif>{{ $title }}</span>
        </div>
        <div class="center-confirm-content" @if($contentId) id="{{ $contentId }}" @endif>{{ $message }}</div>
        <div class="center-confirm-actions">
            @if($showCancel)
                <button type="button" class="center-confirm-button" @if($cancelId) id="{{ $cancelId }}" @endif onclick="const m = this.closest('.center-confirm-modal'); if(m){ m.style.display='none'; m.classList.remove('is-visible'); }">{{ $cancelText }}</button>
            @endif
            <button type="button" class="center-confirm-button center-confirm-button-primary {{ $type }}" @if($confirmId) id="{{ $confirmId }}" @endif>{{ $confirmText }}</button>
        </div>
    </div>
</div>
