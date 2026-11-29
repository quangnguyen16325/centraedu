(function () {
    const fields = ['term', 'reading', 'meaning', 'example', 'translation'];
    const labels = ['Từ vựng', 'Cách đọc', 'Nghĩa', 'Ví dụ', 'Dịch ví dụ'];

    function parse(payload) {
        if (typeof payload === 'string') {
            try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
        }
        return Array.isArray(payload?.words) ? payload.words : [];
    }

    function content(payload) {
        if (typeof payload === 'string') {
            try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
        }
        return typeof payload?.content === 'string' ? payload.content : '';
    }

    function escape(value) {
        return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function row(word) {
        const cells = fields.map(function (field) {
            return '<td style="min-width:140px;padding:5px"><input class="form-control" data-vocabulary-field="' + field + '" maxlength="2000" value="' + escape(word?.[field]) + '" aria-label="' + labels[fields.indexOf(field)] + '"></td>';
        }).join('');
        return '<tr>' + cells + '<td style="padding:5px"><button type="button" class="btn btn-default" data-vocabulary-remove title="Xóa dòng">×</button></td></tr>';
    }

    function editor(words) {
        const headers = labels.map(function (label) { return '<th style="padding:8px;white-space:nowrap">' + label + '</th>'; }).join('');
        return '<div style="overflow-x:auto;margin:16px 0"><table class="table table-bordered" style="min-width:900px;width:100%"><thead><tr>' + headers + '<th></th></tr></thead><tbody data-vocabulary-rows>' +
            (words.length ? words : [{}]).map(row).join('') + '</tbody></table></div>' +
            '<button type="button" class="btn btn-default" data-vocabulary-add>+ Thêm dòng</button>';
    }

    function textEditor(value) {
        return '<textarea class="form-control" data-vocabulary-copy-text rows="10" maxlength="65535">' + escape(value) + '</textarea>';
    }

    function bind(container) {
        if (container.dataset.vocabularyEditorBound) return;
        container.dataset.vocabularyEditorBound = '1';
        container.addEventListener('click', function (event) {
            if (event.target.closest('[data-vocabulary-add]')) {
                const body = container.querySelector('[data-vocabulary-rows]');
                if (body.rows.length >= 500) return alert('Tối đa 500 dòng từ vựng.');
                body.insertAdjacentHTML('beforeend', row({}));
            }
            if (event.target.closest('[data-vocabulary-remove]')) {
                const body = container.querySelector('[data-vocabulary-rows]');
                if (body.rows.length > 1) event.target.closest('tr').remove();
            }
        });
    }

    function read(container) {
        return Array.from(container.querySelectorAll('[data-vocabulary-rows] tr'), function (tr) {
            return Object.fromEntries(fields.map(function (field) {
                return [field, tr.querySelector('[data-vocabulary-field="' + field + '"]').value.trim()];
            }));
        });
    }

    async function previewPdf(container, url) {
        const status = document.createElement('div');
        status.textContent = 'Đang tải PDF...';
        container.appendChild(status);
        try {
            const pdfjsLib = await import('/js/pdf.min.js');
            pdfjsLib.GlobalWorkerOptions.workerSrc = '/js/pdf.worker.min.js';
            const pdf = await pdfjsLib.getDocument(url).promise;
            if (!container.contains(status)) return;
            const pages = document.createElement('div');
            pages.style.cssText = 'max-height:520px;overflow:auto;background:#334155;padding:16px';
            container.appendChild(pages);
            for (let number = 1; number <= pdf.numPages; number++) {
                if (!container.contains(status)) return;
                const page = await pdf.getPage(number);
                const viewport = page.getViewport({scale: 1.3});
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                canvas.style.cssText = 'display:block;max-width:100%;height:auto;margin:0 auto 16px;background:#fff';
                pages.appendChild(canvas);
                await page.render({canvasContext: canvas.getContext('2d'), viewport: viewport}).promise;
                status.textContent = number + '/' + pdf.numPages + ' trang';
            }
        } catch (error) {
            status.textContent = 'Không thể hiển thị tài liệu PDF.';
        }
    }

    function preview(container, payload, url, pdfUrl = '') {
        const words = parse(payload);
        container.replaceChildren();
        if (words.length) {
            const wrap = document.createElement('div');
            wrap.style.cssText = 'overflow-x:auto;max-height:340px;overflow-y:auto;margin:12px 0';
            const table = document.createElement('table');
            table.className = 'table table-bordered';
            table.style.minWidth = '850px';
            table.innerHTML = '<thead><tr><th>#</th>' + labels.map(function (label) { return '<th>' + label + '</th>'; }).join('') + '</tr></thead><tbody></tbody>';
            words.forEach(function (word, index) {
                const tr = document.createElement('tr');
                [index + 1].concat(fields.map(function (field) { return word?.[field] || ''; })).forEach(function (value) {
                    const td = document.createElement('td');
                    td.textContent = value;
                    tr.appendChild(td);
                });
                table.tBodies[0].appendChild(tr);
            });
            wrap.appendChild(table);
            container.appendChild(wrap);
            return;
        }
        const text = content(payload);
        if (text.trim()) {
            const block = document.createElement('div');
            block.style.cssText = 'white-space:pre-wrap;overflow-wrap:anywhere;padding:12px;line-height:1.7';
            block.textContent = text;
            container.appendChild(block);
            return;
        }
        if (url) {
            try {
                const target = new URL(url, window.location.origin);
                if (['http:', 'https:'].includes(target.protocol)) {
                    const extension = target.pathname.split('.').pop().toLowerCase();
                    if (extension === 'pdf') {
                        previewPdf(container, pdfUrl || target.href);
                        return;
                    }
                    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt'].includes(extension)) {
                        const viewer = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)
                            ? document.createElement('img') : document.createElement('iframe');
                        viewer.src = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(extension)
                            ? 'https://view.officeapps.live.com/op/view.aspx?src=' + encodeURIComponent(target.href) : target.href;
                        viewer.style.cssText = 'display:block;width:100%;height:520px;max-height:70vh;border:0;object-fit:contain;background:#fff';
                        viewer.title = 'Xem file từ vựng';
                        container.appendChild(viewer);
                        return;
                    }
                    if (['drive.google.com', 'docs.google.com'].includes(target.hostname)) {
                        const link = document.createElement('a');
                        link.href = target.href;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        link.textContent = 'Mở danh sách từ vựng trên Drive';
                        container.appendChild(link);
                        return;
                    }
                    container.textContent = 'Định dạng file này chưa hỗ trợ xem trực tiếp.';
                    return;
                }
            } catch (error) {}
        }
        container.textContent = 'Danh sách gốc chưa có từ vựng.';
    }

    window.CenterVocabularyEditor = {parse: parse, content: content, editor: editor, textEditor: textEditor, bind: bind, read: read, preview: preview};
})();
