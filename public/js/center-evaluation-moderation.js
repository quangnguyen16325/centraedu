document.addEventListener('DOMContentLoaded', () => {
    const results = document.getElementById('evaluation-overview-results');
    const filter = document.getElementById('evaluationOverviewFilter');
    const stats = document.getElementById('evaluation-overview-stats');
    const status = document.getElementById('evaluation-load-status');
    let statusTimer;
    const showStatus = (message, state) => {
        window.clearTimeout(statusTimer);
        status.textContent = message;
        status.dataset.state = state;

        if (state === 'success') {
            statusTimer = window.setTimeout(() => { status.textContent = ''; }, 4000);
        }
    };
    const bindModeration = () => {
        const form = document.getElementById('evaluation-moderation-form');
        if (!form) {
            return;
        }
        const selection = Array.from(document.querySelectorAll('[data-evaluation-select]'));
        const count = document.querySelector('[data-selected-count]');
        const selectedCount = () => selection.filter((input) => input.checked).length;
        const all = results.querySelector('[data-evaluation-select-all]');
        const toolbar = results.querySelector('[data-bulk-toolbar]');
        const dialog = results.querySelector('#evaluation-moderation-dialog');
        const button = form.querySelector('[data-moderation-submit]');
        const action = form.elements.status;
        const actionButton = action.closest('[data-center-form-select]')?.querySelector('.center-form-select__button');
        const actionError = form.querySelector('#evaluation-moderation-action-error');
        const reason = form.elements.reason;
        const reasonError = form.querySelector('#evaluation-moderation-reason-error');
        actionButton.setAttribute('aria-describedby', actionError.id);
        const setFieldError = (control, error, message) => {
            control.setAttribute('aria-invalid', message ? 'true' : 'false');
            error.hidden = !message;

            if (message) error.textContent = message;
        };
        const validateAction = () => {
            const message = action.value ? '' : 'Vui lòng chọn thao tác kiểm duyệt.';
            setFieldError(actionButton, actionError, message);

            return !message;
        };
        const validateReason = () => {
            const message = reason.value.trim() ? '' : 'Vui lòng nhập lý do kiểm duyệt.';
            setFieldError(reason, reasonError, message);

            return !message;
        };
        const clearValidation = () => {
            setFieldError(actionButton, actionError, '');
            setFieldError(reason, reasonError, '');
        };
        const update = () => {
            const total = selectedCount();
            count.textContent = total;
            toolbar.querySelector('[data-selection-summary]').textContent = `Đã chọn ${total} đánh giá trên trang này`;
            toolbar.hidden = total === 0;
            all.checked = total > 0 && total === selection.length;
            all.indeterminate = total > 0 && total < selection.length;
        };
        selection.forEach(input => input.addEventListener('change', update));
        all.addEventListener('change', () => {
            selection.forEach(input => { input.checked = all.checked; });
            update();
        });
        update();
        toolbar.querySelector('[data-clear-selection]').addEventListener('click', () => {
            selection.forEach(input => { input.checked = false; });
            update();
        });
        const open = (ids, description) => {
            form.reset();
            form.elements.status.value = '';
            form.elements.reason.value = '';
            window.CenterFormSelect?.sync(form.elements.status);
            clearValidation();
            form.querySelector('[data-moderation-target]').textContent = description;
            const inputs = ids.map(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                return input;
            });
            form.querySelector('[data-moderation-ids]').replaceChildren(...inputs);
            button.disabled = false;
            dialog.showModal();
        };
        results.querySelectorAll('[data-quick-moderation]').forEach(trigger => {
            trigger.addEventListener('click', () => open([trigger.dataset.quickModeration], `Đánh giá của ${trigger.dataset.reviewer}`));
        });
        toolbar.querySelector('[data-open-bulk]').addEventListener('click', () => {
            const ids = selection.filter(input => input.checked).map(input => input.value);

            if (ids.length) {
                open(ids, `Áp dụng cho ${ids.length} đánh giá đã chọn trên trang này.`);
            }
        });
        form.querySelector('[data-close-moderation]').addEventListener('click', () => dialog.close());
        action.addEventListener('change', validateAction);
        reason.addEventListener('input', validateReason);
        form.addEventListener('submit', event => {
            const actionValid = validateAction();
            const reasonValid = validateReason();

            if (!actionValid || !reasonValid) {
                event.preventDefault();
                (actionValid ? reason : actionButton).focus();

                return;
            }

            button.disabled = true;
        });
    };
    bindModeration();
    let request;
    let sequence = 0;
    const load = async url => {
        request?.abort();
        request = new AbortController();
        const current = ++sequence;
        results.querySelectorAll('[data-evaluation-select]').forEach(input => {
            input.checked = false;
            input.dispatchEvent(new Event('change'));
        });
        results.inert = true;
        results.setAttribute('aria-busy', 'true');
        showStatus('Đang tải đánh giá…', 'loading');
        try {
            const response = await fetch(url, {
                signal: request.signal,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) {
                let message = 'Không tải được đánh giá. Vui lòng thử lại.';
                if (response.status === 422) {
                    const body = await response.json();
                    message = Object.values(body.errors || {}).flat().join(' ') || message;
                }
                throw new Error(message);
            }
            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = html.getElementById(results.id);
            const nextStats = html.getElementById(stats.id);
            if (!nextResults || !nextStats) {
                throw new Error('Phiên đăng nhập có thể đã hết hạn. Vui lòng tải lại trang.');
            }
            if (current !== sequence) {
                return;
            }
            results.replaceChildren(...nextResults.childNodes);
            stats.replaceChildren(...nextStats.childNodes);
            window.CenterFormSelect?.initialize(results);
            bindModeration();
            window.history.replaceState(null, '', url);
            showStatus('Đã cập nhật danh sách đánh giá.', 'success');
        } catch (failure) {
            if (current === sequence && failure.name !== 'AbortError') {
                showStatus(`${failure.message} Kết quả trước đó được giữ nguyên.`, 'error');
            }
        } finally {
            if (current === sequence) {
                results.inert = false;
                results.removeAttribute('aria-busy');
            }
        }
    };
    results.addEventListener('click', event => {
        const link = event.target.closest('.center-pagination a');
        if (link && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey && event.button === 0) {
            event.preventDefault();
            load(link.href);
        }
    });
    const from = document.getElementById('evaluation-date-from');
    const to = document.getElementById('evaluation-date-to');
    const error = document.getElementById('evaluation-date-error');

    if (from && to) {
        const validateRange = () => {
            const invalid = from.value && to.value && to.value < from.value;
            error.hidden = !invalid;
            document.getElementById('evaluation-date-to_visible').setAttribute('aria-invalid', invalid ? 'true' : 'false');
            document.getElementById('evaluation-date-to_visible').setAttribute('aria-describedby', 'evaluation-date-error');
            return !invalid;
        };
        from.addEventListener('change', validateRange);
        to.addEventListener('change', validateRange);
        from.closest('form').addEventListener('submit', (event) => {
            event.preventDefault();
            if (validateRange()) {
                const url = new URL(filter.action);
                url.search = new URLSearchParams(new FormData(filter)).toString();
                load(url.href);
            }
        });
        filter.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
            event.preventDefault();
            filter.querySelectorAll('select').forEach(select => {
                select.value = '';

                if (select.closest('[data-center-searchable-select]')) {
                    window.CenterSearchableSelect?.sync(select);
                } else {
                    window.CenterFormSelect?.sync(select);
                }
            });
            filter.querySelector('input[name="q"]').value = '';
            [from, to].forEach(input => {
                input.value = '';
                window.CenterFormDate?.clear(input);
            });
            validateRange();
            load(event.currentTarget.href);
        });
    }
});
