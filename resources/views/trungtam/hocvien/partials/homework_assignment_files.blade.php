<div class="hwd-assignment-previews">
    @foreach($assignmentFiles as $file)
        <details class="hwd-assignment-preview" @if($loop->first) open @endif>
            <summary><i class="fa fa-file-text-o" aria-hidden="true"></i><span class="hwd-preview-name">{{ $file['name'] }}</span>
                @if($file['can_preview'] && in_array($file['renderer'], ['pdf', 'office'], true))
                    <button type="button" class="hwd-preview-expand" aria-label="Phóng to {{ $file['name'] }}" aria-expanded="false"><i class="fa fa-expand" aria-hidden="true"></i><span>Phóng to</span></button>
                @endif
                <i class="fa fa-angle-down" aria-hidden="true"></i></summary>
            <div class="hwd-assignment-viewer" data-homework-preview data-renderer="{{ $file['renderer'] === 'pdf' && !($usePdfReader ?? true) ? 'admin-pdf' : $file['renderer'] }}" data-url="{{ $file['preview_url'] ?? '' }}">
                <p class="hwd-preview-message" role="status">{{ $file['can_preview'] ? 'Đang mở tài liệu…' : 'Tài liệu này chưa có bản xem trực tiếp. Vui lòng nhờ giảng viên bổ sung bản PDF hoặc hình ảnh.' }}</p>
            </div>
        </details>
    @endforeach
</div>
<style>
.hwd-assignment-previews{display:grid;gap:12px;margin-top:16px;min-width:0}
.hwd-assignment-preview{border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;background:#fff;min-width:0}
.hwd-assignment-preview summary{display:flex;align-items:center;gap:10px;padding:14px 16px;cursor:pointer;min-height:48px;font-weight:600;color:#334155;list-style:none}
.hwd-assignment-preview summary::-webkit-details-marker{display:none}
.hwd-preview-name{flex:1;min-width:0;overflow-wrap:anywhere;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.45}
.hwd-preview-expand span{flex:none}
.hwd-assignment-preview summary:focus-visible{outline:2px solid #7f1d1d;outline-offset:-3px}
.hwd-assignment-viewer{padding:12px;background:#f8fafc;border-top:1px solid #e2e8f0;min-width:0}
.hwd-assignment-viewer img,.hwd-assignment-viewer video{display:block;max-width:100%;height:auto;margin:auto}
.hwd-assignment-viewer audio{width:100%}
.hwd-container .hwd-assignment-viewer iframe,.hwd-assignment-viewer iframe{display:block;width:100%;height:70vh !important;min-height:360px;max-height:800px;border:0}
.hwd-assignment-viewer pre{max-height:480px;overflow:auto;white-space:pre-wrap;overflow-wrap:anywhere}
.hwd-preview-expand{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 12px;flex-shrink:0;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#334155;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer}
.hwd-preview-expand:focus-visible{outline:2px solid #7f1d1d;outline-offset:2px}
.hwd-assignment-preview.is-expanded,.hwd-assignment-preview:fullscreen{display:flex;flex-direction:column;background:#fff;width:100%;height:100%;margin:0;border:0;border-radius:0;box-sizing:border-box}
.hwd-assignment-preview.is-expanded{position:fixed;inset:0;z-index:2147483646;height:100dvh;width:100vw}
.hwd-assignment-preview.is-expanded>summary,.hwd-assignment-preview:fullscreen>summary{flex-shrink:0;padding:8px 16px}
.hwd-assignment-preview.is-expanded .hwd-assignment-viewer,.hwd-assignment-preview:fullscreen .hwd-assignment-viewer{position:absolute;top:var(--hwd-preview-header-height,72px);right:0;bottom:0;left:0;min-height:0;padding:0;overflow:hidden}
.hwd-assignment-preview.is-expanded .hwd-assignment-viewer iframe,.hwd-assignment-preview:fullscreen .hwd-assignment-viewer iframe{height:100% !important;min-height:0;max-height:none}
.hwd-preview-message{margin:8px;color:#64748b;font-size:14px;line-height:1.6}
 .hwd-pdf-toolbar{display:grid;grid-template-columns:44px minmax(52px,1fr) 44px 44px 44px;gap:6px;align-items:center;padding:8px;background:#fff;border-bottom:1px solid #e2e8f0;flex-shrink:0}
.hwd-pdf-toolbar button{width:44px;height:44px;border:1px solid #d9e1ec;border-radius:10px;background:#fff;color:#334155;font:600 24px/1 system-ui;cursor:pointer;touch-action:manipulation}
.hwd-pdf-toolbar button:disabled{opacity:.35;cursor:default}.hwd-pdf-toolbar button:focus-visible{outline:2px solid #1E3A8A;outline-offset:1px}
.hwd-pdf-count{text-align:center;font:600 13px/1.3 system-ui;white-space:nowrap;color:#334155}
.hwd-pdf-stage{overflow:auto;min-height:180px;max-height:65vh;padding:12px;box-sizing:border-box;overscroll-behavior:contain;background:#e9eef5;flex:1;min-width:0}
.hwd-pdf-stage canvas{display:block;margin:auto;background:#fff;box-shadow:0 2px 12px #0f172a14;max-width:none !important}
.hwd-pdf-zoom{padding:6px;text-align:center;font-size:12px;color:#64748b;background:#fff;flex-shrink:0}
.hwd-assignment-viewer[data-renderer="pdf"]{padding:0;display:flex;flex-direction:column}
.hwd-assignment-preview.is-expanded .hwd-pdf-stage,.hwd-assignment-preview:fullscreen .hwd-pdf-stage{max-height:none;min-height:0}
@media(max-width:600px){.hwd-assignment-preview summary{padding:10px;gap:8px;font-size:14px}.hwd-preview-expand{width:44px;padding:0}.hwd-preview-expand span{display:none}.hwd-pdf-toolbar{padding:6px}.hwd-assignment-preview summary>.fa-angle-down{display:none}}
</style>
<script type="module">
import {openPdfReader} from "/js/homework/pdf-reader.js";
let expandedPreview = null;
let previousBodyOverflow = '';
function updatePreviewHeaderHeight() {
    if (!expandedPreview) return;
    const height = expandedPreview.querySelector('summary').getBoundingClientRect().height;
    expandedPreview.style.setProperty('--hwd-preview-header-height', height + 'px');
}
const headerResizeObserver = new ResizeObserver(updatePreviewHeaderHeight);
window.addEventListener('resize', updatePreviewHeaderHeight);
function resetExpandedPreview() {
    if (!expandedPreview) return;
    const button = expandedPreview.querySelector('.hwd-preview-expand');
    headerResizeObserver.unobserve(expandedPreview.querySelector('summary'));
    expandedPreview.style.removeProperty('--hwd-preview-header-height');
    expandedPreview.classList.remove('is-expanded');
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-label', 'Phóng to tài liệu');
    button.querySelector('span').textContent = 'Phóng to';
    button.querySelector('i').className = 'fa fa-expand';
    document.body.style.overflow = previousBodyOverflow;
    expandedPreview = null;
    button.focus({preventScroll:true});
}
async function closeExpandedPreview() {
    if (document.fullscreenElement === expandedPreview && document.exitFullscreen) {
        await document.exitFullscreen().catch(() => {});
    }
    resetExpandedPreview();
}
window.HomeworkWebviewTryClosePreview = () => {
    if (!expandedPreview) return false;
    closeExpandedPreview();
    return true;
};
for (const button of document.querySelectorAll('.hwd-preview-expand')) {
    button.addEventListener('click', async event => {
        event.preventDefault();
        event.stopPropagation();
        const details = button.closest('details');
        if (expandedPreview === details) { await closeExpandedPreview(); return; }
        if (expandedPreview) await closeExpandedPreview();
        details.open = true;
        openHomeworkPreview(details.querySelector('[data-homework-preview]'));
        expandedPreview = details;
        previousBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        button.setAttribute('aria-expanded', 'true');
        button.setAttribute('aria-label', 'Thu nhỏ tài liệu');
        button.querySelector('span').textContent = 'Thu nhỏ';
        button.querySelector('i').className = 'fa fa-compress';
        try {
            if (!details.requestFullscreen) throw new Error('Fullscreen unavailable');
            await details.requestFullscreen();
        } catch { details.classList.add('is-expanded'); }
        headerResizeObserver.observe(details.querySelector('summary'));
        updatePreviewHeaderHeight();
    });
}
for (const summary of document.querySelectorAll('.hwd-assignment-preview>summary')) {
    summary.addEventListener('click', event => {
        if (summary.parentElement === expandedPreview) event.preventDefault();
    });
}
window.addEventListener('message', event => {
    if (event.data?.type === 'homework-docx-fullscreen') {
        const preview = Array.from(document.querySelectorAll('.hwd-assignment-preview')).find(element => element.querySelector('iframe')?.contentWindow === event.source);
        if (!preview) return;
        if (event.data.expanded === true && expandedPreview !== preview) preview.querySelector('.hwd-preview-expand')?.click();
        else if (event.data.expanded === false && expandedPreview === preview) closeExpandedPreview();
        return;
    }
    const frame = expandedPreview?.querySelector('iframe');
    if (frame && event.source === frame.contentWindow && event.data?.type === 'homework-preview-close') closeExpandedPreview();
});
document.addEventListener('fullscreenchange', () => {
    if (expandedPreview && !document.fullscreenElement && !expandedPreview.classList.contains('is-expanded')) resetExpandedPreview();
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && expandedPreview) { event.preventDefault(); closeExpandedPreview(); }
});
async function openHomeworkPreview(viewer) {
    const source = viewer.dataset.url;
    if (!source || viewer.dataset.started) return;
    viewer.dataset.started = '1';
    const message = viewer.querySelector('[role="status"]');
    try {
        const renderer = viewer.dataset.renderer;
        if (renderer === 'pdf') {
            await openPdfReader(viewer, source);
        } else if (renderer === 'admin-pdf') {
            const frame = document.createElement('iframe');
            frame.title = 'Xem trước tài liệu PDF';
            frame.referrerPolicy = 'no-referrer';
            frame.src = source.split('#')[0] + '#toolbar=0';
            viewer.append(frame);
        } else if (['image', 'audio', 'video'].includes(renderer)) {
            const media = document.createElement(renderer === 'image' ? 'img' : renderer);
            media.src = source;
            if (renderer === 'image') media.alt = viewer.closest('details').querySelector('summary span').textContent;
            else { media.controls = true; media.preload = 'metadata'; media.setAttribute('controlsList', 'nodownload'); }
            media.addEventListener('error', failed);
            viewer.append(media);
        } else if (renderer === 'office') {
            const frame = document.createElement('iframe');
            frame.title = 'Xem tài liệu Office chỉ đọc';
            frame.referrerPolicy = 'no-referrer';
            frame.setAttribute('sandbox', 'allow-scripts');
            frame.setAttribute('allow', 'fullscreen');
            frame.allowFullscreen = true;
            frame.src = source;
            viewer.append(frame);
        } else if (renderer === 'text') {
            const response = await fetch(source);
            if (!response.ok || !response.body) throw new Error('Preview unavailable');
            const reader = response.body.getReader();
            const decoder = new TextDecoder();
            let total = 0;
            let text = '';
            try {
                while (true) {
                    const {done, value} = await reader.read();
                    if (done) break;
                    total += value.byteLength;
                    if (total > 1024 * 1024) throw new Error('Text preview too large');
                    text += decoder.decode(value, {stream: true});
                }
                text += decoder.decode();
            } finally { await reader.cancel(); }
            const pre = document.createElement('pre');
            pre.textContent = text;
            viewer.append(pre);
        } else {
            throw new Error('Preview unavailable');
        }
        message.hidden = true;
    } catch { failed(); }
    function failed() {
        message.hidden = false;
        message.textContent = 'Không mở được tài liệu. Hãy tải lại trang; nếu vẫn lỗi, vui lòng báo giảng viên.';
    }
}
for (const viewer of document.querySelectorAll('[data-homework-preview]')) {
    const details = viewer.closest('details');
    if (details.open) openHomeworkPreview(viewer);
    details.addEventListener('toggle', () => { if (details.open) openHomeworkPreview(viewer); });
}
</script>
