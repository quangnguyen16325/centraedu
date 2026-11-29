(function (window, document) {
    const checkDirection = picker => {
        const button = picker.querySelector('.center-form-select__button');
        const menu = picker.querySelector('.center-form-select__menu');

        if (!button || !menu) return;

        const buttonBounds = button.getBoundingClientRect();
        const vh = window.innerHeight;
        let availableBelow = vh - buttonBounds.bottom;
        let availableAbove = buttonBounds.top;

        const modal = picker.closest('.nt-modal, .ph-modal, .modal-content, .modal-dialog, .hl-modal-container, .qd-modal, .policy-modal-card, .reservation-modal-card');

        if (modal) {
            const modalBounds = modal.getBoundingClientRect();
            const modalAvailableBelow = modalBounds.bottom - buttonBounds.bottom;
            const modalAvailableAbove = buttonBounds.top - modalBounds.top;
            if (modalAvailableBelow < 220 && modalAvailableAbove > modalAvailableBelow) {
                availableBelow = modalAvailableBelow;
                availableAbove = modalAvailableAbove;
            }
        }

        if (availableBelow < 220 && availableAbove > availableBelow) {
            picker.classList.add('is-open-up');
        } else {
            picker.classList.remove('is-open-up');
        }
    };

    const close = picker => {
        picker.classList.remove('is-open');
        picker.classList.remove('is-open-up');

        const button = picker.querySelector('.center-form-select__button');

        if (button) button.setAttribute('aria-expanded', 'false');

        const menu = picker.querySelector('.center-form-select__menu');

        if (menu) menu.hidden = true;
    };

    const rebuildOptions = picker => {
        const select = picker.querySelector('select');
        const menu = picker.querySelector('.center-form-select__menu');

        if (!select || !menu) return;

        menu.innerHTML = '';

        Array.from(select.options).forEach(option => {
            const menuOption = document.createElement('button');

            menuOption.type = 'button';
            menuOption.className = 'center-form-select__option';
            menuOption.dataset.value = option.value;
            menuOption.title = option.title || option.text;
            menuOption.textContent = option.text;
            menuOption.hidden = option.hidden || option.style.display === 'none';

            if (option.selected) {
                menuOption.classList.add('is-selected');
            }

            if (option.disabled) {
                menuOption.disabled = true;
                menuOption.classList.add('is-disabled');
            }

            menu.appendChild(menuOption);
        });
    };

    const sync = picker => {
        if (!picker) return;

        if (picker.tagName === 'SELECT') {
            picker = picker.closest('.center-form-select');
        }

        if (!picker) return;

        const select = picker.querySelector('select');
        const label = picker.querySelector('.center-form-select__button span');

        if (!select || !label) return;

        rebuildOptions(picker);

        Array.from(select.options).forEach(option => {
            if (option.selected) {
                label.textContent = option.text;
            }
        });
    };

    const wrapSelect = select => {
        if (select.closest('[data-center-form-select]')) {
            return select.closest('[data-center-form-select]');
        }

        const picker = document.createElement('div');

        picker.className = 'center-form-select';
        picker.dataset.centerFormSelect = 'true';
        select.parentNode.insertBefore(picker, select);
        picker.appendChild(select);

        const selectedOpt = select.options[select.selectedIndex];
        const selectedText = selectedOpt ? selectedOpt.text : 'Chọn...';
        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'center-form-select__button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.innerHTML = '<span>' + escHtml(selectedText) + '</span><i class="fa fa-chevron-down"></i>';

        const menu = document.createElement('div');

        menu.className = 'center-form-select__menu';
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;

        picker.appendChild(button);
        picker.appendChild(menu);

        return picker;
    };

    const escHtml = str => {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };

    const initialize = (scope = document) => {
        scope.querySelectorAll('[data-center-form-select]').forEach(picker => {
            bindPicker(picker);
        });
    };

    const bindPicker = picker => {
        if (picker.dataset.initialized === 'true') {
            return;
        }

        const select = picker.querySelector('select');
        const button = picker.querySelector('.center-form-select__button');
        const menu = picker.querySelector('.center-form-select__menu');

        if (!select || !button || !menu) return;

        picker.dataset.initialized = 'true';
        sync(picker);

        button.addEventListener('click', e => {
            e.stopPropagation();

            const isOpen = !picker.classList.contains('is-open');

            document.querySelectorAll('[data-center-form-select].is-open').forEach(close);
            document.querySelectorAll('[data-center-searchable-select].is-open').forEach(open => {
                open.classList.remove('is-open', 'is-open-up');
                const btn = open.querySelector('.center-ss__button');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                const menu = open.querySelector('.center-ss__menu');
                if (menu) menu.hidden = true;
                const searchInput = open.querySelector('.center-ss__search-input');
                if (searchInput) searchInput.value = '';
            });

            if (isOpen) {
                sync(picker);
                checkDirection(picker);
                picker.classList.add('is-open');
                button.setAttribute('aria-expanded', 'true');
                menu.hidden = false;
            } else {
                close(picker);
            }
        });

        menu.addEventListener('click', event => {
            const option = event.target.closest('.center-form-select__option');

            if (!option) {
                return;
            }

            select.value = option.dataset.value;
            sync(picker);
            close(picker);
            select.dispatchEvent(new Event('change', {bubbles: true}));
        });
    };

    document.addEventListener('click', event => {
        document.querySelectorAll('[data-center-form-select].is-open').forEach(picker => {
            if (!picker.contains(event.target) && !picker.querySelector('.center-form-select__menu')?.contains(event.target)) {
                close(picker);
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-center-form-select].is-open').forEach(close);
        }
    });

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('[data-center-form-select]').forEach(sync);
    });

    window.CenterFormSelect = {
        initialize,
        sync: select => {
            if (!select) return;

            let picker = select.closest('[data-center-form-select]');

            if (!picker && select.tagName === 'SELECT') {
                picker = wrapSelect(select);
                bindPicker(picker);
            }

            if (picker) {
                sync(picker);
            }
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => initialize(document));
    } else {
        initialize(document);
    }
})(window, document);
