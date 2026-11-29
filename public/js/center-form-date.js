(function (window, document) {
    const activePickers = [];

    const vietnameseLocale = {
        days: ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'],
        daysShort: ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
        daysMin: ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
        months: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'],
        monthsShort: ['Th1', 'Th2', 'Th3', 'Th4', 'Th5', 'Th6', 'Th7', 'Th8', 'Th9', 'Th10', 'Th11', 'Th12'],
        today: 'Hôm nay',
        clear: 'Xóa',
        dateFormat: 'dd/MM/yyyy',
        firstDay: 1
    };

    const parseIsoDate = iso => {
        if (!iso) {
            return null;
        }

        const parts = String(iso).split('-');

        if (parts.length !== 3) {
            return null;
        }

        const year = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const day = parseInt(parts[2], 10);

        if (isNaN(year) || isNaN(month) || isNaN(day)) {
            return null;
        }

        return new Date(year, month, day);
    };

    const pruneActivePickers = () => {
        for (let i = activePickers.length - 1; i >= 0; i--) {
            const picker = activePickers[i];

            if (!picker || !picker.$el || !document.body.contains(picker.$el)) {
                if (picker && typeof picker.destroy === 'function') {
                    try {
                        picker.destroy();
                    } catch (e) {
                    }
                }
                activePickers.splice(i, 1);
            }
        }
    };

    const initDateInput = hiddenInput => {
        if (!hiddenInput || hiddenInput.dataset.centerFormDateReady === '1') {
            return;
        }

        hiddenInput.dataset.centerFormDateReady = '1';

        if (typeof window.AirDatepicker === 'undefined') {
            return;
        }

        const container = hiddenInput.closest('.center-form-date');

        if (!container) {
            return;
        }

        const visibleInput = container.querySelector('.center-form-date-visible');
        const icon = container.querySelector('i');

        if (!visibleInput) {
            return;
        }

        visibleInput.addEventListener('click', e => {
            e.stopPropagation();
        });

        visibleInput.addEventListener('focus', e => {
            e.stopPropagation();
        });

        const pickerOptions = {
            locale: vietnameseLocale,
            autoClose: true,
        };

        const initialMinDate = parseIsoDate(hiddenInput.dataset.min);
        const initialMaxDate = parseIsoDate(hiddenInput.dataset.max);

        if (initialMinDate) pickerOptions.minDate = initialMinDate;
        if (initialMaxDate) pickerOptions.maxDate = initialMaxDate;

        pickerOptions.onSelect = ({ date, formattedDate }) => {
            const selectedDate = Array.isArray(date) ? date[0] : date;
            const formattedVal = Array.isArray(formattedDate) ? formattedDate[0] : formattedDate;

            if (selectedDate) {
                const year = selectedDate.getFullYear();
                const month = String(selectedDate.getMonth() + 1).padStart(2, '0');
                const day = String(selectedDate.getDate()).padStart(2, '0');

                hiddenInput.value = `${year}-${month}-${day}`;
                visibleInput.value = formattedVal || `${day}/${month}/${year}`;
            } else {
                hiddenInput.value = '';
                visibleInput.value = '';
            }
            hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
        };

        const picker = new window.AirDatepicker(visibleInput, pickerOptions);

        if (hiddenInput.value) {
            const parts = hiddenInput.value.split('-');

            if (parts.length === 3) {
                const year = parseInt(parts[0], 10);
                const month = parseInt(parts[1], 10) - 1;
                const day = parseInt(parts[2], 10);

                picker.selectDate(new Date(year, month, day), { silent: true });
                visibleInput.value = `${String(day).padStart(2, '0')}/${String(month + 1).padStart(2, '0')}/${year}`;
            }
        }

        visibleInput.addEventListener('input', e => {
            let val = visibleInput.value;
            let cleanVal = val.replace(/[^0-9\/]/g, '');
            
            if (cleanVal.length === 2 && !cleanVal.includes('/')) {
                cleanVal = cleanVal + '/';
            } else if (cleanVal.length === 5 && cleanVal.split('/').length === 2) {
                cleanVal = cleanVal + '/';
            }
            
            if (cleanVal.length > 10) {
                cleanVal = cleanVal.substring(0, 10);
            }
            
            if (visibleInput.value !== cleanVal) {
                visibleInput.value = cleanVal;
            }

            if (cleanVal.length < 10) {
                if (hiddenInput.value) {
                    picker.clear();
                    picker.setViewDate(new Date());
                    hiddenInput.value = '';
                    hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                }

                return;
            }

            if (cleanVal.length === 10) {
                const parts = cleanVal.split('/');
                const day = parseInt(parts[0], 10);
                const month = parseInt(parts[1], 10) - 1;
                const year = parseInt(parts[2], 10);

                if (!isNaN(day) && !isNaN(month) && !isNaN(year) && year > 1900) {
                    const d = new Date(year, month, day);

                    if (d.getFullYear() === year && d.getMonth() === month && d.getDate() === day) {
                        picker.selectDate(d, { silent: true });
                        const dbVal = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

                        hiddenInput.value = dbVal;
                        hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            }
        });

        if (icon) {
            icon.addEventListener('click', e => {
                e.stopPropagation();
                
                pruneActivePickers();

                if (picker.visible) {
                    picker.hide();
                } else {
                    activePickers.forEach(otherPicker => {
                        if (otherPicker && otherPicker !== picker && otherPicker.visible) {
                            otherPicker.hide();
                        }
                    });
                    picker.show();
                }
            });
        }

        hiddenInput._centerFormDate = picker;
        hiddenInput._centerFormDateVisibleInput = visibleInput;
        activePickers.push(picker);
    };

    const initialize = scope => {
        pruneActivePickers();
        (scope || document).querySelectorAll('[data-center-form-date-input]').forEach(initDateInput);
    };

    const sync = input => {
        if (!input) {
            return;
        }

        const picker = input._centerFormDate;
        const visibleInput = input._centerFormDateVisibleInput;

        if (picker) {
            if (input.value) {
                const parts = input.value.split('-');

                if (parts.length === 3) {
                    const year = parseInt(parts[0], 10);
                    const month = parseInt(parts[1], 10) - 1;
                    const day = parseInt(parts[2], 10);

                    picker.selectDate(new Date(year, month, day), { silent: true });

                    if (visibleInput) {
                        visibleInput.value = `${String(day).padStart(2, '0')}/${String(month + 1).padStart(2, '0')}/${year}`;
                    }
                }
            } else {
                picker.clear();
                picker.setViewDate(new Date());

                if (visibleInput) {
                    visibleInput.value = '';
                }
            }
        }
    };

    const clear = input => {
        if (!input) {
            return;
        }

        const picker = input._centerFormDate;
        const visibleInput = input._centerFormDateVisibleInput;

        if (picker) {
            picker.clear();
            picker.setViewDate(new Date());
        }

        if (visibleInput) {
            visibleInput.value = '';
        }

        input.value = '';
        input.dispatchEvent(new Event('change', { bubbles: true }));
    };

    const setBounds = (input, minIso, maxIso) => {
        if (!input) {
            return;
        }

        const picker = input._centerFormDate;

        input.dataset.min = minIso || '';
        input.dataset.max = maxIso || '';

        if (!picker) {
            return;
        }

        const nextMinDate = parseIsoDate(minIso);
        const nextMaxDate = parseIsoDate(maxIso);

        picker.update({
            minDate: nextMinDate || false,
            maxDate: nextMaxDate || false,
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => initialize(document));
    } else {
        initialize(document);
    }

    if (window.MutationObserver) {
        const observer = new MutationObserver(mutations => {
            mutations.forEach(mutation => {
                mutation.addedNodes.forEach(node => {
                    if (node.nodeType === 1) {
                        if (node.matches('[data-center-form-date-input]')) {
                            initDateInput(node);
                        } else {
                            node.querySelectorAll('[data-center-form-date-input]').forEach(initDateInput);
                        }
                    }
                });
            });
        });
        const targetNode = document.body || document.documentElement;

        observer.observe(targetNode, {
            childList: true,
            subtree: true
        });
    }

    document.addEventListener('click', e => {
        const target = e.target instanceof Element ? e.target : null;
        if (!target) {
            return;
        }

        activePickers.forEach(picker => {
            if (picker && picker.visible) {
                const container = picker.$el.closest('.center-form-date');
                const datepickerEl = picker.$datepicker;

                if (container && !container.contains(target) && (!datepickerEl || !datepickerEl.contains(target))) {
                    picker.hide();
                }
            }
        });
    });

    window.CenterFormDate = {
        init: initialize,
        initialize,
        sync,
        clear,
        setBounds
    };
})(window, document);
