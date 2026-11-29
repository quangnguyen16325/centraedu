@if($systemPopup ?? null)
<style>
.system-popup-overlay {
    align-items: center;
    background: rgba(15, 23, 42, .62);
    backdrop-filter: blur(5px);
    display: flex;
    inset: 0;
    justify-content: center;
    padding: 24px;
    position: fixed;
    z-index: 100000;
}
.system-popup-overlay[hidden] { display: none; }
.system-popup-card {
    background: #fff;
    border: 1px solid rgba(148, 163, 184, .22);
    border-radius: 22px;
    box-shadow: 0 28px 80px rgba(15, 23, 42, .3);
    max-width: 560px;
    overflow: hidden;
    position: relative;
    width: 100%;
}
.system-popup-accent { height: 5px; }
.system-popup-card--info .system-popup-accent { background: linear-gradient(90deg, #2563eb, #60a5fa); }
.system-popup-card--success .system-popup-accent { background: linear-gradient(90deg, #059669, #34d399); }
.system-popup-card--warning .system-popup-accent { background: linear-gradient(90deg, #d97706, #fbbf24); }
.system-popup-card--urgent .system-popup-accent { background: linear-gradient(90deg, #dc2626, #fb7185); }
.system-popup-body { padding: 28px 30px 24px; }
.system-popup-heading { align-items: flex-start; display: flex; gap: 16px; }
.system-popup-icon {
    align-items: center;
    background: #eff6ff;
    border-radius: 16px;
    color: #2563eb;
    display: inline-flex;
    flex: 0 0 52px;
    font-size: 22px;
    height: 52px;
    justify-content: center;
}
.system-popup-card--success .system-popup-icon { background: #ecfdf5; color: #059669; }
.system-popup-card--warning .system-popup-icon { background: #fffbeb; color: #d97706; }
.system-popup-card--urgent .system-popup-icon { background: #fff1f2; color: #dc2626; }
.system-popup-eyebrow {
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .09em;
    margin-bottom: 5px;
    text-transform: uppercase;
}
.system-popup-title {
    color: #0f172a;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.35;
    margin: 0;
}
.system-popup-content {
    color: #475569;
    font-size: 14px;
    line-height: 1.75;
    margin: 20px 0 0;
    max-height: 260px;
    overflow-y: auto;
    white-space: normal;
}
.system-popup-meta {
    align-items: center;
    background: #f8fafc;
    border-radius: 12px;
    color: #64748b;
    display: flex;
    flex-wrap: wrap;
    font-size: 12px;
    gap: 8px 16px;
    margin-top: 20px;
    padding: 11px 13px;
}
.system-popup-meta i { color: #94a3b8; margin-right: 5px; }
.system-popup-actions {
    align-items: center;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding: 16px 30px;
}
.system-popup-button {
    border: 0;
    border-radius: 11px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    min-height: 42px;
    padding: 10px 18px;
    transition: transform .18s ease, box-shadow .18s ease;
}
.system-popup-button:hover { transform: translateY(-1px); }
.system-popup-button--later { background: #f1f5f9; color: #475569; }
.system-popup-button--confirm {
    background: linear-gradient(135deg, #9f1d2d, #d12d43);
    box-shadow: 0 7px 18px rgba(159, 29, 45, .22);
    color: #fff;
}
@media (max-width: 600px) {
    .system-popup-overlay { align-items: flex-end; padding: 12px; }
    .system-popup-card { border-radius: 20px; }
    .system-popup-body { padding: 24px 20px 20px; }
    .system-popup-actions { padding: 14px 20px; }
    .system-popup-button { flex: 1; }
}
@media (prefers-reduced-motion: no-preference) {
    .system-popup-card { animation: system-popup-enter .28s ease-out; }
    @keyframes system-popup-enter {
        from { opacity: 0; transform: translateY(14px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
}
</style>

<div class="system-popup-overlay" id="systemPopupOverlay" hidden>
    <section
        class="system-popup-card system-popup-card--{{ $systemPopup->loai }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="systemPopupTitle"
        aria-describedby="systemPopupContent"
    >
        <div class="system-popup-accent"></div>
        <div class="system-popup-body">
            <div class="system-popup-heading">
                <span class="system-popup-icon" aria-hidden="true"><i class="fa {{ $systemPopup->icon }}"></i></span>
                <div>
                    <div class="system-popup-eyebrow">Thông báo hệ thống · {{ $systemPopup->type_label }}</div>
                    <h2 class="system-popup-title" id="systemPopupTitle">{{ $systemPopup->title }}</h2>
                </div>
            </div>
            @if($systemPopup->content)
                <div class="system-popup-content" id="systemPopupContent">{!! nl2br(e($systemPopup->content)) !!}</div>
            @endif
            <div class="system-popup-meta">
                <span><i class="fa fa-user-o"></i>{{ $systemPopup->sent_by ?: 'Phòng đào tạo' }}</span>
                @if($systemPopup->ends_at_label)
                    <span><i class="fa fa-clock-o"></i>Hiển thị đến {{ $systemPopup->ends_at_label }}</span>
                @endif
            </div>
        </div>
        <div class="system-popup-actions">
            <button type="button" class="system-popup-button system-popup-button--later" id="systemPopupLater">Để sau</button>
            <button type="button" class="system-popup-button system-popup-button--confirm" id="systemPopupConfirm">
                <i class="fa fa-check" aria-hidden="true"></i> Đã hiểu
            </button>
        </div>
    </section>
</div>

<script>
(function () {
    const overlay = document.getElementById('systemPopupOverlay');
    const confirmButton = document.getElementById('systemPopupConfirm');
    const laterButton = document.getElementById('systemPopupLater');
    const permanentKey = @json('edura-system-popup:' . $systemPopupViewerToken . ':' . $systemPopup->id . ':' . strtotime($systemPopup->updated_at));
    const sessionKey = permanentKey + ':later';

    if (!overlay || localStorage.getItem(permanentKey) || sessionStorage.getItem(sessionKey)) {
        return;
    }

    function closePopup(permanent) {
        if (permanent) {
            localStorage.setItem(permanentKey, 'acknowledged');
        } else {
            sessionStorage.setItem(sessionKey, 'later');
        }

        overlay.hidden = true;
        document.body.style.overflow = '';
    }

    window.setTimeout(function () {
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
        confirmButton.focus();
    }, 350);

    confirmButton.addEventListener('click', function () { closePopup(true); });
    laterButton.addEventListener('click', function () { closePopup(false); });
    document.addEventListener('keydown', function (event) {
        if ('Escape' === event.key && !overlay.hidden) {
            closePopup(false);
        }
    });
}());
</script>
@endif
