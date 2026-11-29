(function (window, document) {
    const checkDirection = picker => {
        const button = picker.querySelector('.center-ss__button');
        const menu = picker.querySelector('.center-ss__menu');

        if (!button || !menu) return;

        const buttonBounds = button.getBoundingClientRect();
        const vh = window.innerHeight;
        let availableBelow = vh - buttonBounds.bottom;
        let availableAbove = buttonBounds.top;

        const modal = picker.closest('.nt-modal, .ph-modal, .modal-content, .modal-dialog');

        if (modal) {
            const modalBounds = modal.getBoundingClientRect();
            const modalAvailableBelow = modalBounds.bottom - buttonBounds.bottom;
            const modalAvailableAbove = buttonBounds.top - modalBounds.top;
            if (modalAvailableBelow < 260 && modalAvailableAbove > modalAvailableBelow) {
                availableBelow = modalAvailableBelow;
                availableAbove = modalAvailableAbove;
            }
        }

        if (availableBelow < 260 && availableAbove > availableBelow) {
            picker.classList.add('is-open-up');
        } else {
            picker.classList.remove('is-open-up');
        }
    };

    const close = picker => {
        picker.classList.remove('is-open');
        picker.classList.remove('is-open-up');

        const button = picker.querySelector('.center-ss__button');

        if (button) button.setAttribute('aria-expanded', 'false');

        const menu = picker.querySelector('.center-ss__menu');

        if (menu) menu.hidden = true;

        const searchInput = picker.querySelector('.center-ss__search-input');

        if (searchInput) {
            searchInput.value = '';
            filterOptions(picker, '');
        }
    };

    const rebuildOptions = picker => {
        const select = picker.querySelector('select');
        const options = picker.querySelector('.center-ss__options');

        if (!select || !options) return;

        options.innerHTML = '';

        Array.from(select.options).forEach(option => {
            const menuOption = document.createElement('button');

            menuOption.type = 'button';
            menuOption.className = 'center-ss__option';
            menuOption.dataset.value = option.value;
            menuOption.dataset.keywords = (option.dataset.keywords || option.text).toLowerCase();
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

            options.appendChild(menuOption);
        });
    };

    const filterOptions = (picker, query) => {
        const options = picker.querySelectorAll('.center-ss__option');
        const empty = picker.querySelector('.center-ss__empty');
        const term = query.trim().toLowerCase();
        let visibleCount = 0;

        options.forEach(option => {
            const alreadyHidden = option.dataset.baseHidden === 'true';

            if (alreadyHidden) {
                option.hidden = true;
                return;
            }

            const matches = !term || (option.dataset.keywords || '').includes(term);

            option.hidden = !matches;

            if (matches) visibleCount++;
        });

        if (empty) empty.hidden = visibleCount !== 0;
    };

    const sync = picker => {
        if (!picker) return;

        if (picker.tagName === 'SELECT') {
            picker = picker.closest('.center-ss');
        }

        if (!picker) return;

        const select = picker.querySelector('select');
        const button = picker.querySelector('.center-ss__button');
        const label = picker.querySelector('.center-ss__button span');

        if (!select || !label) return;

        const isDisabled = Boolean(select.disabled);

        picker.classList.toggle('is-disabled', isDisabled);

        if (button) {
            button.disabled = isDisabled;
            button.setAttribute('aria-disabled', isDisabled ? 'true' : 'false');
        }

        if (isDisabled) {
            close(picker);
        }

        rebuildOptions(picker);

        const selectedOpt = select.selectedIndex >= 0
            ? select.options[select.selectedIndex]
            : select.options[0];

        if (selectedOpt) {
            label.textContent = selectedOpt.text;
        }

        picker.querySelectorAll('.center-ss__option').forEach(option => {
            option.dataset.baseHidden = option.hidden ? 'true' : 'false';
        });
    };

    const escHtml = str => {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };

    const wrapSelect = select => {
        if (select.closest('[data-center-searchable-select]')) {
            return select.closest('[data-center-searchable-select]');
        }

        const picker = document.createElement('div');

        picker.className = 'center-ss';
        picker.dataset.centerSearchableSelect = 'true';
        select.parentNode.insertBefore(picker, select);
        picker.appendChild(select);

        const selectedOpt = select.options[select.selectedIndex];
        const selectedText = selectedOpt ? selectedOpt.text : 'Chọn...';
        const button = document.createElement('button');

        button.type = 'button';
        button.className = 'center-ss__button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.innerHTML = '<span>' + escHtml(selectedText) + '</span><i class="fa fa-chevron-down"></i>';

        const menu = document.createElement('div');

        menu.className = 'center-ss__menu';
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;
        menu.innerHTML =
            '<div class="center-ss__search"><i class="fa fa-search"></i>' +
            '<input type="text" class="center-ss__search-input" placeholder="Gõ để tìm kiếm..." autocomplete="off"></div>' +
            '<div class="center-ss__options"></div>' +
            '<div class="center-ss__empty" hidden>Không tìm thấy kết quả phù hợp</div>';

        picker.appendChild(button);
        picker.appendChild(menu);

        return picker;
    };

    const initialize = (scope = document) => {
        scope.querySelectorAll('[data-center-searchable-select]').forEach(picker => {
            bindPicker(picker);
        });
    };

    const bindPicker = picker => {
        if (picker.dataset.initialized === 'true') {
            return;
        }

        const select = picker.querySelector('select');
        const button = picker.querySelector('.center-ss__button');
        const menu = picker.querySelector('.center-ss__menu');
        const searchInput = picker.querySelector('.center-ss__search-input');
        const optionsContainer = picker.querySelector('.center-ss__options');

        if (!select || !button || !menu) return;

        picker.dataset.initialized = 'true';
        sync(picker);

        button.addEventListener('click', e => {
            e.stopPropagation();

            if (select.disabled || button.disabled) {
                close(picker);
                return;
            }

            const isOpen = !picker.classList.contains('is-open');

            document.querySelectorAll('[data-center-searchable-select].is-open').forEach(open => {
                if (open !== picker) close(open);
            });
            document.querySelectorAll('[data-center-form-select].is-open').forEach(open => {
                open.classList.remove('is-open', 'is-open-up');
                const btn = open.querySelector('.center-form-select__button');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                const menu = open.querySelector('.center-form-select__menu');
                if (menu) menu.hidden = true;
            });

            if (isOpen) {
                sync(picker);
                checkDirection(picker);
                picker.classList.add('is-open');
                button.setAttribute('aria-expanded', 'true');
                menu.hidden = false;

                window.requestAnimationFrame(() => {
                    if ('true' === picker.dataset.scrollSelected) {
                        const selectedOption = optionsContainer?.querySelector('.center-ss__option.is-selected:not([hidden])');

                        selectedOption?.scrollIntoView({block: 'center'});
                    }

                    searchInput?.focus();
                });
            } else {
                close(picker);
            }
        });

        if (optionsContainer) {
            optionsContainer.addEventListener('click', event => {
                const option = event.target.closest('.center-ss__option');

                if (select.disabled || !option || option.disabled) {
                    return;
                }

                select.value = option.dataset.value;
                sync(picker);
                close(picker);
                select.dispatchEvent(new Event('change', {bubbles: true}));
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                filterOptions(picker, searchInput.value);
            });

            searchInput.addEventListener('click', e => e.stopPropagation());
            searchInput.addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }

                e.stopPropagation();
            });
        }
    };

    document.addEventListener('click', event => {
        document.querySelectorAll('[data-center-searchable-select].is-open').forEach(picker => {
            if (!picker.contains(event.target)) {
                close(picker);
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-center-searchable-select].is-open').forEach(close);
        }
    });

    window.CenterSearchableSelect = {
        initialize,
        sync: select => {
            if (!select) return;

            let picker = select.closest('[data-center-searchable-select]');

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
