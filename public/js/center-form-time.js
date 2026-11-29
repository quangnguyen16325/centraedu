(function (window, document) {
    let activePicker = null;
    let activeRoot = null;

    const close = () => {
        activePicker?.remove();
        activePicker = null;
        activeRoot = null;
    };

    const renderOptions = (part, label, count, selected) => `
        <div>
            <div class="center-form-time-picker__column-title">${label}</div>
            <div class="center-form-time-picker__options" role="listbox" aria-label="${label}">
                ${Array.from({ length: count }, (_, index) => {
                    const value = String(index).padStart(2, '0');
                    const isSelected = value === selected;

                    return `<button type="button" class="center-form-time-picker__option ${isSelected ? 'is-selected' : ''}" data-part="${part}" data-value="${value}" role="option" aria-selected="${isSelected}">${value}</button>`;
                }).join('')}
            </div>
        </div>`;

    const open = root => {
        const input = root.querySelector('[data-center-form-time-input]');

        if (!input || input.disabled) return;
        if (activePicker && activeRoot === root) {
            close();
            return;
        }

        close();
        activeRoot = root;

        const [hour = '00', minute = '00'] = input.value.split(':');
        const picker = document.createElement('div');
        picker.className = 'center-form-time-picker';
        picker.setAttribute('role', 'dialog');
        picker.setAttribute('aria-label', input.getAttribute('aria-label') || 'Chọn giờ');
        picker.innerHTML = `
            <div class="center-form-time-picker__title">Chọn giờ</div>
            <div class="center-form-time-picker__columns">
                ${renderOptions('hour', 'Giờ', 24, hour)}
                ${renderOptions('minute', 'Phút', 60, minute)}
            </div>`;
        document.body.appendChild(picker);
        activePicker = picker;

        const rect = input.getBoundingClientRect();
        picker.style.left = `${Math.max(8, Math.min(rect.left, window.innerWidth - picker.offsetWidth - 8))}px`;
        picker.style.top = `${rect.bottom + picker.offsetHeight + 8 < window.innerHeight
            ? rect.bottom + 6
            : Math.max(8, rect.top - picker.offsetHeight - 6)}px`;

        picker.querySelectorAll('.center-form-time-picker__options').forEach(column => {
            const selected = column.querySelector('.is-selected');
            if (selected) column.scrollTop = Math.max(0, selected.offsetTop - column.offsetTop - 80);
        });

        picker.addEventListener('click', event => {
            const option = event.target.closest('[data-part]');
            if (!option) return;

            const [currentHour = '00', currentMinute = '00'] = input.value.split(':');
            input.value = option.dataset.part === 'hour'
                ? `${option.dataset.value}:${currentMinute}`
                : `${currentHour}:${option.dataset.value}`;
            input.dispatchEvent(new Event('change', { bubbles: true }));

            option.parentElement.querySelectorAll('[data-part]').forEach(item => {
                const isSelected = item === option;
                item.classList.toggle('is-selected', isSelected);
                item.setAttribute('aria-selected', String(isSelected));
            });

            if (option.dataset.part === 'minute') close();
        });
    };

    const initialize = (scope = document) => {
        scope.querySelectorAll('[data-center-form-time]').forEach(root => {
            if (root.dataset.centerFormTimeReady === '1') return;
            root.dataset.centerFormTimeReady = '1';

            const input = root.querySelector('[data-center-form-time-input]');
            const trigger = root.querySelector('[data-center-form-time-trigger]');
            input?.addEventListener('blur', () => {
                const match = input.value.trim().match(/^(\d{1,2}):?(\d{2})$/);

                if (!match) return;

                const hour = Number(match[1]);
                const minute = Number(match[2]);

                if (hour > 23 || minute > 59) return;

                const normalized = `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;

                if (input.value !== normalized) {
                    input.value = normalized;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
            trigger?.addEventListener('click', () => open(root));
        });
    };

    document.addEventListener('click', event => {
        if (activePicker && !activePicker.contains(event.target) && !activeRoot?.contains(event.target)) close();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && activePicker) {
            const input = activeRoot?.querySelector('[data-center-form-time-input]');
            close();
            input?.focus();
        }
    });
    document.addEventListener('scroll', event => {
        if (activePicker && !activePicker.contains(event.target)) close();
    }, true);
    window.addEventListener('resize', close);

    window.CenterFormTime = { initialize, close };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => initialize(document));
    } else {
        initialize(document);
    }
})(window, document);
