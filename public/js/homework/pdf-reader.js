let library;
function pdfLibrary() {
    if (!library) {
        if (!Promise.withResolvers) Promise.withResolvers = () => {
            let resolve, reject;
            const promise = new Promise((yes, no) => { resolve = yes; reject = no; });
            return {promise, resolve, reject};
        };
        library = import('/js/pdf.min.js').then(pdf => {
            pdf.GlobalWorkerOptions.workerSrc = '/js/pdf.worker.min.mjs';
            return pdf;
        });
    }
    return library;
}

export async function openPdfReader(viewer, source) {
    const status = viewer.querySelector('[role="status"]');
    const toolbar = document.createElement('div');
    toolbar.className = 'hwd-pdf-toolbar';
    toolbar.setAttribute('role', 'group');
    toolbar.setAttribute('aria-label', 'Điều khiển tài liệu PDF');
    const button = (label, text) => {
        const element = document.createElement('button');
        element.type = 'button'; element.textContent = text;
        element.setAttribute('aria-label', label); element.title = label;
        element.disabled = true;
        return element;
    };
    const previous = button('Trang trước', '‹');
    const next = button('Trang tiếp theo', '›');
    const minus = button('Thu nhỏ trang PDF', '−');
    const plus = button('Phóng lớn trang PDF', '+');
    const count = document.createElement('span');
    count.className = 'hwd-pdf-count'; count.setAttribute('aria-live', 'polite'); count.textContent = '… / …';
    toolbar.append(previous, count, next, minus, plus);
    const stage = document.createElement('div');
    stage.className = 'hwd-pdf-stage'; stage.tabIndex = 0; stage.setAttribute('aria-label', 'Nội dung trang PDF');
    const canvas = document.createElement('canvas');
    canvas.setAttribute('role', 'img'); stage.append(canvas);
    const zoomLabel = document.createElement('div');
    zoomLabel.className = 'hwd-pdf-zoom'; zoomLabel.setAttribute('aria-live', 'polite');
    viewer.append(toolbar, stage, zoomLabel);
    let pdf, pageNumber = 1, zoom = 1, rendering = false, pending = false, renderTask;
    const controls = () => {
        previous.disabled = !pdf || pageNumber <= 1;
        next.disabled = !pdf || pageNumber >= pdf.numPages;
        minus.disabled = !pdf || zoom <= 0.75;
        plus.disabled = !pdf || zoom >= 2.5;
    };
    const render = async () => {
        if (!pdf) return;
        if (rendering) { pending = true; return; }
        rendering = true;
        try {
            const current = pageNumber;
            const page = await pdf.getPage(current);
            const base = page.getViewport({scale: 1});
            const fit = Math.max(1, stage.clientWidth - 24) / base.width;
            const viewport = page.getViewport({scale: fit * zoom});
            const dpr = Math.min(window.devicePixelRatio || 1, 2, Math.sqrt(8000000 / (viewport.width * viewport.height)));
            canvas.width = Math.max(1, Math.floor(viewport.width * dpr));
            canvas.height = Math.max(1, Math.floor(viewport.height * dpr));
            canvas.style.width = viewport.width + 'px'; canvas.style.height = viewport.height + 'px';
            canvas.setAttribute('aria-label', 'Trang ' + current + ' trên ' + pdf.numPages);
            renderTask = page.render({canvasContext: canvas.getContext('2d'), viewport, transform: [dpr, 0, 0, dpr, 0, 0]});
            await renderTask.promise;
            count.textContent = current + ' / ' + pdf.numPages;
            zoomLabel.textContent = Math.round(zoom * 100) + '% · Chỉ xem';
            status.hidden = true;
            page.cleanup();
        } catch (error) {
            if (error.name !== 'RenderingCancelledException') {
                status.hidden = false; status.textContent = 'Không mở được trang PDF. Vui lòng mở lại bài tập.';
            }
        } finally {
            rendering = false; controls();
            if (pending) { pending = false; render(); }
        }
    };
    const changePage = delta => { pageNumber = Math.min(pdf.numPages, Math.max(1, pageNumber + delta)); stage.scrollTop = 0; render(); controls(); };
    previous.addEventListener('click', () => changePage(-1));
    next.addEventListener('click', () => changePage(1));
    minus.addEventListener('click', () => { zoom = Math.max(0.75, zoom - 0.25); render(); controls(); });
    plus.addEventListener('click', () => { zoom = Math.min(2.5, zoom + 0.25); render(); controls(); });
    const api = await pdfLibrary();
    const loading = api.getDocument({url: source, withCredentials: true, isEvalSupported: false, enableXfa: false, disableAutoFetch: true, disableStream: true, rangeChunkSize: 1048576, cMapUrl: '/vendor/homework-pdf/4.9.124/cmaps/', cMapPacked: true, standardFontDataUrl: '/vendor/homework-pdf/4.9.124/standard_fonts/'});
    pdf = await loading.promise;
    controls(); await render();
    let resizeTimer;
    const observer = new ResizeObserver(() => { clearTimeout(resizeTimer); resizeTimer = setTimeout(render, 120); });
    observer.observe(stage);
    window.addEventListener('pagehide', () => { observer.disconnect(); clearTimeout(resizeTimer); renderTask?.cancel(); loading.destroy(); }, {once: true});
}
