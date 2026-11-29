(function (window, document) {
    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const setFileLabel = (root, label, isFilled) => {
        const nameEl = root.querySelector('[data-center-form-file-name]');

        if (!nameEl) {
            return;
        }

        nameEl.textContent = label;
        nameEl.classList.toggle('is-filled', Boolean(isFilled));
    };

    const setInputFiles = (input, files) => {
        if (!window.DataTransfer || !files.length) {
            return false;
        }

        const transfer = new DataTransfer();
        const selectedFiles = input.multiple ? files : [files[0]];

        selectedFiles.forEach(file => transfer.items.add(file));
        input.files = transfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));

        return true;
    };

    const bindRoot = (root) => {
        if (!root || root.dataset.centerFormFileBound === '1') {
            return;
        }

        const input = root.querySelector('[data-center-form-file-input]');

        if (!input) {
            return;
        }

        root.dataset.centerFormFileBound = '1';
        const emptyLabel = root.dataset.emptyLabel || 'Chưa chọn tệp';

        input.addEventListener('change', () => {
            if (input.files && input.files[0]) {
                const files = Array.from(input.files);
                const label = files.length > 1 ? `${files.length} tệp đã chọn` : files[0].name;

                setFileLabel(root, label, true);
                root.dispatchEvent(new CustomEvent('center-form-file:change', {
                    bubbles: true,
                    detail: { file: files[0], files: files, root: root, input: input },
                }));
                return;
            }

            setFileLabel(root, emptyLabel, false);
            root.dispatchEvent(new CustomEvent('center-form-file:change', {
                bubbles: true,
                detail: { file: null, root: root, input: input },
            }));
        });

        if (root.dataset.dropEnabled !== 'true') {
            return;
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            root.addEventListener(eventName, event => {
                event.preventDefault();
                event.stopPropagation();
                root.classList.add('is-dragover');
            });
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            root.addEventListener(eventName, event => {
                event.preventDefault();
                event.stopPropagation();
                root.classList.remove('is-dragover');
            });
        });

        root.addEventListener('drop', event => {
            event.preventDefault();
            event.stopPropagation();
            root.classList.remove('is-dragover');
            setInputFiles(input, Array.from(event.dataTransfer?.files || []));
        });

        root.addEventListener('click', event => {
            if (event.target.closest('.center-form-file__btn')) {
                return;
            }

            input.click();
        });

        root.addEventListener('keydown', event => {
            if (event.target !== root || !['Enter', ' '].includes(event.key)) {
                return;
            }

            event.preventDefault();
            input.click();
        });
    };

    const bind = (scope) => {
        const root = scope || document;
        const nodes = root.matches && root.matches('[data-center-form-file]')
            ? [root]
            : Array.from(root.querySelectorAll('[data-center-form-file]'));

        nodes.forEach((node) => bindRoot(node));
    };

    const createHtml = (options = {}) => {
        const id = options.id || `center-form-file-${Date.now()}`;
        const name = options.name || '';
        const accept = options.accept || 'image/*';
        const chooseLabel = options.chooseLabel || 'Chọn tệp';
        const emptyLabel = options.emptyLabel || 'Chưa chọn tệp';
        const fileName = options.fileName || emptyLabel;
        const filled = Boolean(options.filled);
        const inputAttrs = options.inputAttrs || {};
        const extraAttrs = Object.keys(inputAttrs)
            .map((key) => `${escapeHtml(key)}="${escapeHtml(inputAttrs[key])}"`)
            .join(' ');

        return [
            `<div class="center-form-file" data-center-form-file data-empty-label="${escapeHtml(emptyLabel)}">`,
            `<input id="${escapeHtml(id)}" class="center-form-file__input" type="file" name="${escapeHtml(name)}" accept="${escapeHtml(accept)}" data-center-form-file-input ${extraAttrs}>`,
            `<label class="center-form-file__btn" for="${escapeHtml(id)}">${escapeHtml(chooseLabel)}</label>`,
            `<span class="center-form-file__name${filled ? ' is-filled' : ''}" data-center-form-file-name>${escapeHtml(fileName)}</span>`,
            '</div>',
        ].join('');
    };

    const api = {
        bind: bind,
        createHtml: createHtml,
        setFileLabel: setFileLabel,
    };

    window.CenterFormFile = api;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => bind(document));
    } else {
        bind(document);
    }
})(window, document);
