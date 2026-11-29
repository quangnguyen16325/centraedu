<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $name }}</title>
    <style>
        html,body{margin:0;width:100%;height:100%;overflow:hidden;background:#edf1f6;color:#1e293b;font-family:Arial,sans-serif}
        body{display:flex;flex-direction:column}
        #document,#document *{-webkit-user-select:none !important;user-select:none !important;-webkit-touch-callout:none}
        #fullscreen{padding:0 10px;font-size:12px !important}
        body.reader-expanded{position:fixed;inset:0;z-index:2147483647;background:#edf1f6}
        #status{padding:20px;line-height:1.6}
        #document{overflow:auto;width:100%;min-height:0;flex:1;box-sizing:border-box;-webkit-overflow-scrolling:touch}
        .docx-wrapper{padding:12px !important;background:transparent !important;align-items:flex-start !important;box-sizing:border-box;min-width:100%;width:max-content}
        .docx-page-slot{position:relative;flex-shrink:0;margin:0 auto 12px}
        .docx-page-slot>section.docx{position:absolute !important;top:0;left:0;margin:0 !important;transform-origin:top left;background:#fff;box-shadow:0 2px 12px #0f172a18}
        #toolbar{display:flex;align-items:center;justify-content:center;gap:8px;min-height:52px;padding:4px 8px;box-sizing:border-box;background:#fff;border-bottom:1px solid #dce3ed;flex-shrink:0}
        #toolbar[hidden]{display:none}
        #toolbar button{min-width:44px;min-height:44px;border:1px solid #dce3ed;border-radius:8px;background:#fff;color:#334155;font:600 20px/1 Arial;touch-action:manipulation;cursor:pointer}
        #toolbar button:disabled{opacity:.35}#toolbar button:focus-visible{outline:2px solid #1E3A8A}
        #fit{padding:0 10px;font-size:12px !important}#zoom{min-width:42px;text-align:center;font-size:12px;font-weight:600;color:#475569}
        a{color:inherit;pointer-events:none}
        @media(max-width:360px){#toolbar{gap:4px}#fit,#fullscreen{padding:0 6px;font-size:11px !important}}
        @media print{body{display:none !important}}
    </style>
</head>
<body>
    <p id="status" role="status">Đang mở tài liệu…</p>
    <div id="toolbar" role="group" aria-label="Thu phóng tài liệu Word" hidden>
        <button id="minus" type="button" aria-label="Thu nhỏ trang Word">−</button>
        <span id="zoom" aria-live="polite">100%</span>
        <button id="plus" type="button" aria-label="Phóng lớn trang Word">+</button>
        <button id="fit" type="button">Vừa khung</button>
        <button id="fullscreen" type="button" aria-pressed="false">Toàn màn hình</button>
    </div>
    <div id="document" aria-label="Tài liệu chỉ đọc"></div>
    <script nonce="{{ $nonce }}" src="{{ asset('js/homework-docx/jszip-3.10.1.min.js') }}"></script>
    <script nonce="{{ $nonce }}" src="{{ asset('js/homework-docx/docx-preview-0.3.6.min.js') }}"></script>
    <script nonce="{{ $nonce }}">
        const content = document.getElementById('document');
        for (const type of ['copy', 'cut', 'contextmenu', 'selectstart', 'dragstart']) {
            content.addEventListener(type, event => event.preventDefault());
        }
        window.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && ['c', 'x', 'a', 'p', 's'].includes(event.key.toLowerCase())) event.preventDefault();
        });
        const fullscreen = document.getElementById('fullscreen');
        let expanded = false;
        const updateFullscreen = () => {
            const active = Boolean(document.fullscreenElement) || expanded;
            fullscreen.textContent = active ? 'Thu nhỏ' : 'Toàn màn hình';
            fullscreen.setAttribute('aria-pressed', String(active));
            window.dispatchEvent(new Event('resize'));
        };
        fullscreen.addEventListener('click', async () => {
            try {
                if (document.fullscreenElement) await document.exitFullscreen();
                else if (document.fullscreenEnabled && document.documentElement.requestFullscreen) await document.documentElement.requestFullscreen();
                else throw new Error('Fullscreen unavailable');
            } catch {
                expanded = !expanded;
                document.body.classList.toggle('reader-expanded', expanded);
                window.parent.postMessage({type: 'homework-docx-fullscreen', expanded}, '*');
            }
            updateFullscreen();
        });
        document.addEventListener('fullscreenchange', updateFullscreen);
        window.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            if (expanded) {
                expanded = false;
                document.body.classList.remove('reader-expanded');
                window.parent.postMessage({type: 'homework-docx-fullscreen', expanded: false}, '*');
                updateFullscreen();
            } else if (!document.fullscreenElement) window.parent.postMessage({type: 'homework-preview-close'}, '*');
        });
        (async () => {
            const status = document.getElementById('status');
            const container = document.getElementById('document');
            try {
                const encoded = @json($documentData);
                const binary = atob(encoded);
                const bytes = Uint8Array.from(binary, char => char.charCodeAt(0));
                await docx.renderAsync(bytes, container, undefined, {
                    renderAltChunks: false,
                    renderComments: false,
                    renderChanges: false,
                    useBase64URL: true,
                    breakPages: true,
                    ignoreFonts: false,
                    renderHeaders: true,
                    renderFooters: true
                });
                for (const link of container.querySelectorAll('a')) {
                    link.removeAttribute('href');
                    link.removeAttribute('target');
                    link.removeAttribute('download');
                }
                const pages = Array.from(container.querySelectorAll('section.docx'));
                const slots = pages.map(page => {
                    const slot = document.createElement('div');
                    slot.className = 'docx-page-slot';
                    page.before(slot);
                    slot.append(page);
                    return {page, slot};
                });
                let zoom = 1;
                const minus = document.getElementById('minus');
                const plus = document.getElementById('plus');
                const fitPages = () => {
                    const available = Math.max(1, container.clientWidth - 24);
                    for (const {page, slot} of slots) {
                        const scale = Math.min(1, available / page.offsetWidth) * zoom;
                        slot.style.width = Math.ceil(page.offsetWidth * scale) + 'px';
                        slot.style.height = Math.ceil(page.offsetHeight * scale) + 'px';
                        page.style.transform = 'scale(' + scale + ')';
                    }
                    document.getElementById('zoom').textContent = Math.round(zoom * 100) + '%';
                    minus.disabled = zoom <= 0.75;
                    plus.disabled = zoom >= 3;
                };
                minus.addEventListener('click', () => { zoom = Math.max(0.75, zoom - 0.25); fitPages(); });
                plus.addEventListener('click', () => { zoom = Math.min(3, zoom + 0.25); fitPages(); });
                document.getElementById('fit').addEventListener('click', () => {
                    zoom = 1;
                    fitPages();
                    container.scrollLeft = 0;
                });
                document.getElementById('toolbar').hidden = false;
                const observer = new ResizeObserver(fitPages);
                observer.observe(container);
                for (const {page} of slots) observer.observe(page);
                if (document.fonts?.ready) document.fonts.ready.then(fitPages);
                window.addEventListener('pagehide', () => observer.disconnect(), {once: true});
                fitPages();
                status.hidden = true;
            } catch {
                status.textContent = 'Không mở được tài liệu Word. Vui lòng báo giảng viên kiểm tra lại file.';
            }
        })();
    </script>
</body>
</html>
