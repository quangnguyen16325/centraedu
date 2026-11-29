(function () {
    const modal = document.getElementById('addLms');
    const form = document.getElementById('lmsConfigForm');
    const deleteModal = document.getElementById('lmsDeleteModal');
    const filterForm = document.getElementById('lmsConfigFilter');
    const submitButton = form.querySelector('[type="submit"]');
    let returnFocus = null;
    let deleteForm = null;
    let originalOverflow = '';

    const setError = (name, message) => {
        const field = form.querySelector('[data-field="' + name + '"]');
        const error = field?.querySelector('[data-error]');

        if (!field || !error) return;

        error.textContent = message;
        field.classList.toggle('is-invalid', Boolean(message));
        field.querySelector('input:not([type="hidden"]), select, textarea')?.setAttribute('aria-invalid', String(Boolean(message)));
    };

    const validateField = input => {
        let message = '';

        if (input.name === 'ten_he_thong' && !input.value.trim()) {
            message = 'Vui lòng nhập tên hệ thống LMS.';
        } else if (input.maxLength > 0 && input.value.length > input.maxLength) {
            message = 'Không được vượt quá ' + input.maxLength + ' ký tự.';
        } else if (input.name === 'api_url' && input.value) {
            try {
                const url = new URL(input.value);

                if (!['http:', 'https:'].includes(url.protocol) || input.validity.typeMismatch) {
                    message = 'Vui lòng nhập URL hợp lệ bắt đầu bằng http:// hoặc https://.';
                }
            } catch {
                message = 'Vui lòng nhập URL hợp lệ bắt đầu bằng http:// hoặc https://.';
            }
        }

        setError(input.name, message);

        return !message;
    };

    const closePickers = () => {
        modal.querySelectorAll('[data-center-form-select]').forEach(picker => {
            picker.classList.remove('is-open', 'is-open-up');
            picker.querySelector('.center-form-select__button').setAttribute('aria-expanded', 'false');
            const menu = picker.querySelector('.center-form-select__menu');

            if (menu.matches(':popover-open')) menu.hidePopover();

            menu.hidden = true;
        });
    };

    const showModal = target => {
        returnFocus = document.activeElement;
        originalOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        target.classList.add('is-visible');
        target.setAttribute('aria-hidden', 'false');
        target.querySelector('input:not([type="hidden"]), button')?.focus({preventScroll: true});
    };

    const hideModal = target => {
        closePickers();
        target.classList.remove('is-visible');
        target.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = originalOverflow;
        returnFocus?.focus({preventScroll: true});
    };

    const updateFormLabels = editing => {
        document.getElementById('lmsModalTitle').textContent = editing ? 'Chỉnh sửa kết nối LMS' : 'Thêm kết nối LMS';
        document.getElementById('lmsSubmitLabel').textContent = editing ? 'Lưu thay đổi' : 'Thêm kết nối';
        document.getElementById('lmsCredentialHint').hidden = !editing;
    };

    const setSecretVisibility = (button, visible) => {
        const input = document.getElementById(button.dataset.secretToggle);
        const label = 'lms_api_key' === input.id ? 'API Key / Token' : 'API Secret';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', (visible ? 'Ẩn ' : 'Hiện ') + label);
        button.querySelector('i').className = 'fa ' + (visible ? 'fa-eye-slash' : 'fa-eye');
    };

    const openForm = (data, action) => {
        form.reset();
        form.querySelectorAll('[data-error]').forEach(error => setError(error.dataset.error, ''));
        form.querySelectorAll('[data-touched]').forEach(input => delete input.dataset.touched);
        delete form.dataset.submitted;
        submitButton.disabled = false;
        form.action = action;
        form.elements._lms_id.value = data.id || '';
        ['ten_he_thong', 'loai', 'center_lhp_id', 'api_url', 'ghi_chu'].forEach(name => {
            const input = form.elements[name];
            input.value = data[name] ?? '';

            if (input.tagName === 'SELECT') window.CenterFormSelect.sync(input);
        });
        form.elements.api_key.value = '';
        form.elements.api_secret.value = '';
        form.querySelectorAll('[data-secret-toggle]').forEach(button => setSecretVisibility(button, false));
        document.getElementById('lms_is_active').checked = String(data.is_active) === '1';
        updateFormLabels(Boolean(data.id));
        showModal(modal);
        modal.querySelector('.lms-modal-body').scrollTop = 0;
    };

    const bindResultActions = () => {
        document.querySelectorAll('[data-lms-add]:not([data-lms-bound])').forEach(button => {
            button.dataset.lmsBound = 'true';
            button.addEventListener('click', () => openForm({loai: form.dataset.defaultType, is_active: '1'}, form.dataset.createUrl));
        });
        document.querySelectorAll('[data-lms-edit]:not([data-lms-bound])').forEach(button => {
            button.dataset.lmsBound = 'true';
            button.addEventListener('click', () => openForm(JSON.parse(button.dataset.lmsEdit), button.dataset.updateUrl));
        });
        document.querySelectorAll('[data-lms-delete]:not([data-lms-bound])').forEach(targetForm => {
            targetForm.dataset.lmsBound = 'true';
            targetForm.addEventListener('submit', event => {
                event.preventDefault();
                deleteForm = targetForm;
                showModal(deleteModal);
            });
        });
    };

    const syncFilterFromUrl = url => {
        const params = new URL(url).searchParams;

        ['keyword', 'loai', 'trang_thai'].forEach(name => {
            const input = filterForm.elements[name];

            if (!input) {
                return;
            }

            input.value = params.get(name) || '';

            if (input.tagName === 'SELECT') {
                window.CenterFormSelect.sync(input);
            }
        });
    };

    const loadResults = async (url, updateHistory = true) => {
        const results = document.querySelector('[data-lms-results]');
        results.classList.add('is-loading');
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {headers: {'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest'}});

            if (!response.ok) {
                throw new Error('LMS filter request failed.');
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = page.querySelector('[data-lms-results]');

            if (!nextResults) {
                throw new Error('LMS results are missing.');
            }

            results.innerHTML = nextResults.innerHTML;
            syncFilterFromUrl(url);
            bindResultActions();

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }
        } catch {
            window.location.href = url;
        } finally {
            results.classList.remove('is-loading');
            results.removeAttribute('aria-busy');
        }
    };

    bindResultActions();
    form.querySelectorAll('[data-secret-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const visible = 'false' === button.getAttribute('aria-pressed');
            setSecretVisibility(button, visible);
            document.getElementById(button.dataset.secretToggle).focus();
        });
    });
    modal.querySelectorAll('[data-lms-close]').forEach(button => button.addEventListener('click', () => hideModal(modal)));
    modal.addEventListener('click', event => {
        if (event.target === modal) hideModal(modal);
    });

    form.querySelectorAll('input:not([type="hidden"]), textarea, select').forEach(input => {
        input.addEventListener('blur', () => {
            input.dataset.touched = 'true';
            validateField(input);
        });
        input.addEventListener(input.tagName === 'SELECT' ? 'change' : 'input', () => {
            if (input.dataset.touched || form.dataset.submitted || input.getAttribute('aria-invalid') === 'true') validateField(input);
        });
    });
    form.addEventListener('submit', event => {
        form.dataset.submitted = 'true';
        const valid = Array.from(form.querySelectorAll('input:not([type="hidden"]), textarea, select')).map(validateField).every(Boolean);

        if (!valid || submitButton.disabled) {
            event.preventDefault();
            form.querySelector('.is-invalid input, .is-invalid textarea, .is-invalid .center-form-select__button')?.focus();

            return;
        }

        submitButton.disabled = true;
    });
    window.addEventListener('pageshow', () => { submitButton.disabled = false; });

    document.getElementById('lmsDeleteCancel').addEventListener('click', () => hideModal(deleteModal));
    document.getElementById('lmsDeleteConfirm').addEventListener('click', event => {
        if (!deleteForm) return;

        event.currentTarget.disabled = true;
        deleteForm.submit();
    });

    filterForm.addEventListener('submit', event => {
        event.preventDefault();
        const url = new URL(filterForm.action, window.location.origin);
        const params = new URLSearchParams(new FormData(filterForm));

        params.forEach((value, key) => {
            if (value) {
                url.searchParams.set(key, value);
            }
        });
        loadResults(url.toString());
    });
    filterForm.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
        event.preventDefault();
        loadResults(event.currentTarget.href);
    });
    document.addEventListener('click', event => {
        const link = event.target.closest('[data-lms-results] .center-pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();
        loadResults(link.href);
    });
    window.addEventListener('popstate', () => loadResults(window.location.href, false));

    deleteModal.addEventListener('click', event => {
        if (event.target === deleteModal) {
            hideModal(deleteModal);
        }
    });
    document.addEventListener('keydown', event => {
        const target = [modal, deleteModal].find(element => element.classList.contains('is-visible'));

        if (!target) return;

        if (event.key === 'Escape') {
            hideModal(target);
        }

        if (event.key === 'Tab') {
            const focusable = Array.from(target.querySelectorAll('button:not(:disabled), input:not([type="hidden"]), textarea')).filter(element => element.getClientRects().length && !element.closest('[hidden]'));
            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last?.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first?.focus();
            }
        }
    });

    window.CenterFormSelect.initialize(modal);
    modal.querySelectorAll('[data-center-form-select]').forEach(picker => {
        const menu = picker.querySelector('.center-form-select__menu');
        const button = picker.querySelector('.center-form-select__button');

        if (typeof menu.showPopover !== 'function') return;

        menu.setAttribute('popover', 'manual');
        menu.classList.add('lms-select-menu');
        const positionMenu = () => {
            if (!picker.classList.contains('is-open')) return;

            const bounds = button.getBoundingClientRect();
            const bodyBounds = modal.querySelector('.lms-modal-body').getBoundingClientRect();

            if (bounds.bottom < bodyBounds.top || bounds.top > bodyBounds.bottom) {
                closePickers();

                return;
            }

            const below = window.innerHeight - bounds.bottom - 12;
            const above = bounds.top - 12;
            const upward = below < 200 && above > below;
            const height = Math.min(280, upward ? above : below);
            menu.style.width = bounds.width + 'px';
            menu.style.maxHeight = Math.max(0, height) + 'px';
            menu.style.left = bounds.left + 'px';
            menu.style.right = 'auto';
            menu.style.bottom = 'auto';
            menu.style.top = (upward ? bounds.top - Math.min(menu.scrollHeight + 2, height) - 4 : bounds.bottom + 4) + 'px';
        };
        new MutationObserver(() => {
            if (picker.classList.contains('is-open') && !menu.hidden) {
                if (!menu.matches(':popover-open')) menu.showPopover();

                positionMenu();
            } else if (menu.matches(':popover-open')) {
                menu.hidePopover();
            }
        }).observe(picker, {attributes: true, attributeFilter: ['class']});
        window.addEventListener('resize', positionMenu);
        modal.querySelector('.lms-modal-body').addEventListener('scroll', positionMenu);
    });

    form.querySelectorAll('[data-error]').forEach(error => {
        if (error.textContent.trim()) setError(error.dataset.error, error.textContent.trim());
    });

    if (modal.dataset.reopen === 'true') showModal(modal);
})();
