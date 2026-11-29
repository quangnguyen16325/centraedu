(function () {
    'use strict';

    let scheduleToastTimer = null;

    function showScheduleToast(message, type, scope) {
        const region = scope
            ? scope.querySelector('[data-schedule-toast-region]')
            : document.querySelector('[data-schedule-toast-region]');

        if (!region) {
            return;
        }

        const toastType = type || 'success';
        const icons = {
            success: 'fa-check-circle',
            info: 'fa-info-circle',
            warning: 'fa-exclamation-triangle',
            error: 'fa-times-circle'
        };
        const toast = document.createElement('div');
        toast.className = 'class-schedule-toast is-' + toastType;
        toast.innerHTML = '<i class="fa ' + (icons[toastType] || icons.success)
            + '" aria-hidden="true"></i><span></span>';
        toast.querySelector('span').textContent = message;
        region.replaceChildren(toast);
        clearTimeout(scheduleToastTimer);
        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });
        scheduleToastTimer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                if (toast.parentNode === region) {
                    toast.remove();
                }
            }, 180);
        }, 3200);
    }

    function updateScheduleSettings(container) {
        const prefix = container.dataset.scheduleSettings;
        const modeInput = document.getElementById(prefix + '_schedule_mode_select');
        const automaticMode = container.dataset.automaticMode;
        const automatic = modeInput && modeInput.value === automaticMode;
        const weeklySchedule = document.querySelector('[data-schedule-weekly="' + prefix + '"]');
        const detailedScheduleLayout = document.querySelector(
            '[data-detailed-schedule-layout][data-schedule-prefix="' + prefix + '"]'
        );

        container.querySelectorAll('[data-automatic-schedule-field]').forEach(function (field) {
            field.style.display = automatic ? '' : 'none';
        });

        const message = container.querySelector('[data-manual-schedule-message]');

        if (message) {
            message.style.display = automatic ? 'none' : 'block';
        }

        if (weeklySchedule && !detailedScheduleLayout) {
            weeklySchedule.style.display = automatic ? '' : 'none';
        }

        if (detailedScheduleLayout) {
            detailedScheduleLayout.style.display = automatic ? '' : 'none';
        }
    }

    function updateClassName() {
        const modeInput = document.getElementById('class_name_mode_select');
        const nameInput = document.querySelector('[data-class-name-input]');
        const courseInput = document.getElementById('khoahoc-select');
        const classCodeInput = document.getElementById('ma_lop_hidden');
        const scheduleSettings = document.querySelector('[data-schedule-settings]');

        if (!modeInput || !nameInput || !courseInput || !classCodeInput || !scheduleSettings) {
            return;
        }

        const automaticMode = scheduleSettings.dataset.automaticMode;
        const automatic = modeInput.value === automaticMode;
        nameInput.readOnly = automatic;
        nameInput.required = !automatic;

        if (!automatic) {
            return;
        }

        const selectedCourse = courseInput.options[courseInput.selectedIndex];
        const courseName = selectedCourse && selectedCourse.value ? selectedCourse.text.trim() : '';
        const classCode = classCodeInput.value.trim();
        nameInput.value = courseName && classCode ? courseName + ' - ' + classCode : '';
        nameInput.dispatchEvent(new Event('input', {bubbles: true}));
    }

    let extraSlotSeq = 0;

    function createSharedTimeControl(name, value, label, id) {
        const prototype = document.querySelector('[data-detailed-time-prototype] [data-center-form-time]');

        if (!prototype) {
            const input = document.createElement('input');
            input.type = 'time';
            input.name = name;
            input.value = value;
            input.className = 'form-control class-weekly-schedule-time-input';

            return {root: input, input: input};
        }

        const root = prototype.cloneNode(true);
        const input = root.querySelector('[data-center-form-time-input]');
        const trigger = root.querySelector('[data-center-form-time-trigger]');
        delete root.dataset.centerFormTimeReady;
        root.removeAttribute('hidden');
        input.id = id;
        input.name = name;
        input.value = value;
        input.setAttribute('aria-label', label);
        trigger.setAttribute('aria-label', label);

        return {root: root, input: input};
    }

    function initializeSharedTimeControls(scope) {
        if (window.CenterFormTime) {
            window.CenterFormTime.initialize(scope);
        }
    }

    function addScheduleSlot(container, slot) {
        const prefix = container.dataset.prefix;
        const weekday = container.dataset.weekday;
        const index = 'x' + Date.now().toString(36) + (extraSlotSeq++);
        const row = document.createElement('div');
        row.className = 'class-weekly-schedule-slot class-weekly-schedule-slot-extra';

        const dayInput = document.createElement('input');
        dayInput.type = 'hidden';
        dayInput.name = prefix + '_extra_slots[' + index + '][thu]';
        dayInput.value = weekday;

        const startTime = createSharedTimeControl(
            prefix + '_extra_slots[' + index + '][bat_dau]',
            slot && slot.bat_dau ? slot.bat_dau.substring(0, 5) : '19:00',
            'Giờ bắt đầu',
            prefix + '_extra_start_' + index
        );
        startTime.root.classList.add('class-weekly-schedule-time-input');

        const arrow = document.createElement('span');
        arrow.className = 'class-weekly-schedule-arrow';
        arrow.textContent = '→';

        const endTime = createSharedTimeControl(
            prefix + '_extra_slots[' + index + '][ket_thuc]',
            slot && slot.ket_thuc ? slot.ket_thuc.substring(0, 5) : '21:00',
            'Giờ kết thúc',
            prefix + '_extra_end_' + index
        );
        endTime.root.classList.add('class-weekly-schedule-time-input');

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'class-weekly-schedule-remove-btn';
        removeButton.setAttribute('aria-label', 'Xóa ca này');
        removeButton.innerHTML = '<i class="fa fa-trash-o" aria-hidden="true"></i>';
        removeButton.addEventListener('click', function () {
            row.remove();
            document.dispatchEvent(new CustomEvent('center-class-schedule-changed'));
        });

        row.appendChild(dayInput);
        row.appendChild(startTime.root);
        row.appendChild(arrow);
        row.appendChild(endTime.root);
        row.appendChild(removeButton);
        container.appendChild(row);
        initializeSharedTimeControls(row);
    }

    function copyScheduleTime(weeklySchedule) {
        const checkedDays = weeklySchedule.querySelectorAll('input[type="checkbox"]:checked');

        if (checkedDays.length < 2) {
            return { status: 'not_enough', count: checkedDays.length };
        }

        const primarySlotSelector = '.class-weekly-schedule-slot:not(.class-weekly-schedule-slot-extra)';
        const firstRow = checkedDays[0].closest('label')?.nextElementSibling;
        const firstStart = firstRow?.querySelector(primarySlotSelector + ' input[name*="[bat_dau]"]');
        const firstEnd = firstRow?.querySelector(primarySlotSelector + ' input[name*="[ket_thuc]"]');

        if (!firstStart || !firstEnd) {
            return { status: 'error' };
        }

        let copiedCount = 0;

        checkedDays.forEach(function (checkbox) {
            const row = checkbox.closest('label')?.nextElementSibling;
            const startInput = row?.querySelector(primarySlotSelector + ' input[name*="[bat_dau]"]');
            const endInput = row?.querySelector(primarySlotSelector + ' input[name*="[ket_thuc]"]');

            if (startInput && endInput) {
                startInput.value = firstStart.value;
                endInput.value = firstEnd.value;
                copiedCount += 1;
            }
        });

        return { status: 'ok', count: copiedCount, from: firstStart.value + '–' + firstEnd.value };
    }

    function initializeDetailedSchedule(container) {
        const prefix = container.dataset.schedulePrefix;
        const modeLabel = container.dataset.scheduleModeLabel;
        const recurringLayout = container.dataset.recurringLayout;
        const cycleLayout = container.dataset.cycleLayout;
        const layoutInput = container.querySelector('[data-schedule-layout-input]');
        const recurringPanel = container.querySelector('[data-recurring-schedule-panel]');
        const detailedPanel = container.querySelector('[data-detailed-schedule-panel]');
        const weeksContainer = container.querySelector('[data-detailed-schedule-weeks]');
        const emptyState = container.querySelector('[data-detailed-schedule-empty]');
        const addButton = container.querySelector('[data-add-detailed-session]');
        const generateButton = container.querySelector('[data-generate-detailed-schedule]');
        const previewButton = container.querySelector('[data-preview-detailed-schedule]');
        const previewModal = container.querySelector('[data-detailed-preview-modal]');
        const previewList = container.querySelector('[data-detailed-preview-list]');
        const previewEmpty = container.querySelector('[data-detailed-preview-empty]');
        const previewSummary = container.querySelector('[data-detailed-preview-summary]');
        const hiddenInputs = container.querySelector('[data-detailed-schedule-hidden-inputs]');
        const weekNavigation = container.querySelector('[data-detailed-week-navigation]');
        const previousPageButton = container.querySelector('[data-detailed-week-previous]');
        const nextPageButton = container.querySelector('[data-detailed-week-next]');
        const pageLabel = container.querySelector('[data-detailed-week-page-label]');
        const pageSummary = container.querySelector('[data-detailed-week-page-summary]');
        const rangeDescription = container.querySelector('[data-cycle-range-description]');
        const recurrenceInput = document.querySelector('[name="' + prefix + '_recurrence_weeks"]');
        const effectiveInput = document.getElementById(prefix + '_effective_date');

        if (recurrenceInput && window.CenterFormSelect) {
            window.CenterFormSelect.sync(recurrenceInput);
        }

        const weeksPerPage = 4;
        let weekdayLabels = [];
        let sequence = 0;
        let sessions = [];
        let weekPage = 0;
        const savedDates = new Set();
        const expandedWeekKeys = new Set();
        const initializedWeekPages = new Set();

        if (!recurringPanel || !detailedPanel || !weeksContainer || !emptyState) {
            return;
        }

        try {
            weekdayLabels = Object.values(JSON.parse(container.dataset.weekdayLabels || '{}'));
        } catch (error) {
            weekdayLabels = [];
        }

        function parseDate(value) {
            const parts = String(value || '').split('-').map(Number);

            if (parts.length !== 3 || parts.some(Number.isNaN)) {
                return null;
            }

            const date = new Date(parts[0], parts[1] - 1, parts[2]);

            return date.getFullYear() === parts[0]
                && date.getMonth() === parts[1] - 1
                && date.getDate() === parts[2]
                ? date
                : null;
        }

        function formatDate(date) {
            return [
                date.getFullYear(),
                String(date.getMonth() + 1).padStart(2, '0'),
                String(date.getDate()).padStart(2, '0')
            ].join('-');
        }

        function displayDate(date) {
            return [
                String(date.getDate()).padStart(2, '0'),
                String(date.getMonth() + 1).padStart(2, '0'),
                date.getFullYear()
            ].join('/');
        }

        function displayIsoDate(value) {
            const date = parseDate(value);

            return date ? displayDate(date) : '';
        }

        function addDays(value, days) {
            const date = parseDate(value);

            if (!date) {
                return value;
            }

            date.setDate(date.getDate() + days);

            return formatDate(date);
        }

        function startOfWeek(value) {
            const date = parseDate(value);

            if (!date) {
                return '';
            }

            const weekday = date.getDay() || 7;
            date.setDate(date.getDate() - weekday + 1);

            return formatDate(date);
        }

        function newSession(session) {
            return {
                id: 'd' + Date.now().toString(36) + (sequence++),
                date: session && session.date ? String(session.date).substring(0, 10) : '',
                bat_dau: session && session.bat_dau ? String(session.bat_dau).substring(0, 5) : '08:00',
                ket_thuc: session && session.ket_thuc ? String(session.ket_thuc).substring(0, 5) : '10:00'
            };
        }

        function sortSessions() {
            sessions.sort(function (first, second) {
                return (first.date + '|' + first.bat_dau + '|' + first.ket_thuc)
                    .localeCompare(second.date + '|' + second.bat_dau + '|' + second.ket_thuc);
            });
        }

        function activateCycleLayout() {
            if (!layoutInput || layoutInput.value === cycleLayout) {
                return;
            }

            const range = cycleDateRange();
            sessions = sessions.filter(function (session) {
                return isDateInRange(session.date, range);
            });
            savedDates.forEach(function (date) {
                if (!isDateInRange(date, range)) {
                    savedDates.delete(date);
                }
            });
            layoutInput.value = cycleLayout;
        }

        function notifyChanged() {
            activateCycleLayout();
            document.dispatchEvent(new CustomEvent('center-class-schedule-changed'));
        }

        function createActionButton(label, icon, className) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = className;
            button.title = label;
            button.setAttribute('aria-label', label);
            button.innerHTML = '<i class="fa ' + icon + '" aria-hidden="true"></i><span>' + label + '</span>';

            return button;
        }

        function classDateRange() {
            const startInput = document.querySelector('[name="ngay_bat_dau"]');
            const endInput = document.querySelector('[name="ngay_ket_thuc"]');

            return {
                start: parseDate(startInput ? startInput.value : ''),
                end: parseDate(endInput ? endInput.value : '')
            };
        }

        function cycleDateRange() {
            const classRange = classDateRange();
            const effectiveDate = parseDate(effectiveInput ? effectiveInput.value : '') || classRange.start;
            const cycleWeeks = Math.max(1, Number(recurrenceInput ? recurrenceInput.value : 1));

            if (!classRange.start || !classRange.end || !effectiveDate) {
                return {start: null, end: null, effective: null, weeks: cycleWeeks};
            }

            const firstWeek = parseDate(startOfWeek(formatDate(effectiveDate)));
            const lastDay = parseDate(addDays(formatDate(firstWeek), (cycleWeeks * 7) - 1));

            return {
                start: firstWeek,
                end: lastDay,
                effective: effectiveDate,
                weeks: cycleWeeks,
                firstWeek: firstWeek,
                lastDay: lastDay
            };
        }

        function isDateInRange(value, range) {
            const date = parseDate(value);

            return date && range.start && range.end && date >= range.start && date <= range.end;
        }

        function hasCycleOccurrence(value) {
            const sourceDate = parseDate(value);
            const classRange = classDateRange();
            const cycleRange = cycleDateRange();

            if (!sourceDate || !classRange.start || !classRange.end || !cycleRange.effective) {
                return false;
            }

            const firstClassDate = classRange.start > cycleRange.effective
                ? classRange.start
                : cycleRange.effective;
            const cycleDays = cycleRange.weeks * 7;
            const occurrence = new Date(sourceDate);

            if (occurrence < firstClassDate) {
                const daysUntilClass = Math.ceil((firstClassDate - occurrence) / 86400000);
                occurrence.setDate(
                    occurrence.getDate() + (Math.ceil(daysUntilClass / cycleDays) * cycleDays)
                );
            }

            return occurrence <= classRange.end;
        }

        function scheduleWeekKeys() {
            const range = cycleDateRange();

            if (!range.start || !range.end || !range.firstWeek || range.start > range.end) {
                return [];
            }

            const keys = [];
            let current = formatDate(range.firstWeek);

            for (let index = 0; index < range.weeks; index += 1) {
                keys.push(current);
                current = addDays(current, 7);
            }

            return keys;
        }

        function sessionsOnDate(date) {
            return sessions.filter(function (session) {
                return session.date === date;
            });
        }

        function sessionsInWeek(weekKey) {
            return sessions.filter(function (session) {
                return startOfWeek(session.date) === weekKey;
            });
        }

        function appendSession(date, source) {
            const values = source || {bat_dau: '08:00', ket_thuc: '10:00'};
            sessions.push(newSession({
                date: date,
                bat_dau: values.bat_dau,
                ket_thuc: values.ket_thuc
            }));
        }

        function addMinutes(value, minutes) {
            const parts = String(value || '').split(':').map(Number);

            if (parts.length !== 2 || parts.some(Number.isNaN)) {
                return '10:00';
            }

            const total = Math.min((parts[0] * 60) + parts[1] + minutes, (23 * 60) + 59);

            return String(Math.floor(total / 60)).padStart(2, '0')
                + ':' + String(total % 60).padStart(2, '0');
        }

        function copyDateSchedule(sourceDate, targetDate) {
            const sourceSessions = sessionsOnDate(sourceDate).map(function (session) {
                return {bat_dau: session.bat_dau, ket_thuc: session.ket_thuc};
            });

            if (!sourceSessions.length) {
                return 0;
            }

            const targetSessions = sessionsOnDate(targetDate);
            const hasSameSchedule = targetSessions.length === sourceSessions.length
                && targetSessions.every(function (target, index) {
                    const source = sourceSessions[index];

                    return source
                        && target.bat_dau === source.bat_dau
                        && target.ket_thuc === source.ket_thuc;
                });

            if (hasSameSchedule) {
                return 0;
            }

            sessions = sessions.filter(function (session) {
                return session.date !== targetDate;
            });
            sourceSessions.forEach(function (source) {
                appendSession(targetDate, source);
            });

            return sourceSessions.length;
        }

        function createSessionRow(session, index) {
            const row = document.createElement('div');
            row.className = 'class-detailed-session-row';
            const dateInput = document.createElement('input');
            dateInput.type = 'hidden';
            dateInput.name = prefix + '_detailed_sessions[' + index + '][date]';
            dateInput.value = session.date;
            row.appendChild(dateInput);

            const timeFields = document.createElement('div');
            timeFields.className = 'class-detailed-session-times';
            const startField = document.createElement('label');
            startField.innerHTML = '<span>Bắt đầu</span>';
            const startTime = createSharedTimeControl(
                prefix + '_detailed_sessions[' + index + '][bat_dau]',
                session.bat_dau,
                'Giờ bắt đầu ngày ' + displayIsoDate(session.date),
                prefix + '_detailed_start_' + session.id
            );
            startTime.input.addEventListener('change', function () {
                session.bat_dau = startTime.input.value;
                notifyChanged();
            });
            startField.appendChild(startTime.root);

            const arrow = document.createElement('span');
            arrow.className = 'class-detailed-session-arrow';
            arrow.textContent = '→';

            const endField = document.createElement('label');
            endField.innerHTML = '<span>Kết thúc</span>';
            const endTime = createSharedTimeControl(
                prefix + '_detailed_sessions[' + index + '][ket_thuc]',
                session.ket_thuc,
                'Giờ kết thúc ngày ' + displayIsoDate(session.date),
                prefix + '_detailed_end_' + session.id
            );
            endTime.input.addEventListener('change', function () {
                session.ket_thuc = endTime.input.value;
                notifyChanged();
            });
            endField.appendChild(endTime.root);
            timeFields.appendChild(startField);
            timeFields.appendChild(arrow);
            timeFields.appendChild(endField);

            const actions = document.createElement('div');
            actions.className = 'class-detailed-session-row-actions';
            const removeButton = createActionButton('Xóa khung giờ', 'fa-times', 'class-detailed-session-remove');
            removeButton.addEventListener('click', function () {
                sessions = sessions.filter(function (item) { return item.id !== session.id; });
                render();
                notifyChanged();
            });
            actions.appendChild(removeButton);

            row.appendChild(timeFields);
            row.appendChild(actions);

            return row;
        }

        function createDayCopyControl(date, weekKey) {
            const details = document.createElement('details');
            details.className = 'class-detailed-day-copy';
            const summary = document.createElement('summary');
            summary.title = 'Sao chép lịch';
            summary.setAttribute('aria-label', 'Sao chép lịch');
            summary.innerHTML = '<i class="fa fa-copy" aria-hidden="true"></i><span>Sao chép lịch</span>';
            details.appendChild(summary);
            const panel = document.createElement('div');
            panel.className = 'class-detailed-day-copy-panel';
            const title = document.createElement('strong');
            title.textContent = 'Sao chép sang ngày';
            panel.appendChild(title);
            const options = document.createElement('div');
            options.className = 'class-detailed-day-copy-options';
            const range = cycleDateRange();
            weekdayLabels.forEach(function (label, offset) {
                const targetDate = addDays(weekKey, offset);

                if (targetDate === date) {
                    return;
                }

                const option = document.createElement('label');
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.value = targetDate;
                option.appendChild(checkbox);
                option.appendChild(document.createTextNode(label + ' · ' + displayIsoDate(targetDate)));
                options.appendChild(option);
            });

            panel.appendChild(options);
            const applyButton = document.createElement('button');
            applyButton.type = 'button';
            applyButton.className = 'class-detailed-day-copy-apply';
            applyButton.textContent = 'Áp dụng';
            applyButton.addEventListener('click', function () {
                const selectedTargets = Array.from(options.querySelectorAll('input:checked'));

                if (!selectedTargets.length) {
                    showScheduleToast('Vui lòng chọn ít nhất một ngày để sao chép lịch.', 'warning', container);
                    return;
                }

                let copiedCount = 0;
                let copiedDayCount = 0;
                selectedTargets.forEach(function (checkbox) {
                    const copied = copyDateSchedule(date, checkbox.value);
                    copiedCount += copied;
                    copiedDayCount += copied > 0 ? 1 : 0;
                });
                details.open = false;
                render();

                if (copiedCount > 0) {
                    notifyChanged();
                    showScheduleToast(
                        'Đã sao chép ' + copiedCount + ' khung giờ sang ' + copiedDayCount + ' ngày.',
                        'success',
                        container
                    );
                } else {
                    showScheduleToast('Các ngày đã chọn đã có cùng khung giờ.', 'info', container);
                }
            });
            panel.appendChild(applyButton);
            details.appendChild(panel);

            return details;
        }

        function createDaySchedule(date, weekKey) {
            const day = document.createElement('div');
            day.className = 'class-detailed-day';
            const dateObject = parseDate(date);
            const labels = [weekdayLabels[6]].concat(weekdayLabels.slice(0, 6));
            const identity = document.createElement('div');
            identity.className = 'class-detailed-day-identity';
            identity.innerHTML = '<strong>' + labels[dateObject.getDay()] + '</strong><span>' + displayDate(dateObject) + '</span>';
            day.appendChild(identity);
            const slots = document.createElement('div');
            slots.className = 'class-detailed-day-slots';
            sessionsOnDate(date).forEach(function (session) {
                const row = createSessionRow(session, sessions.indexOf(session));
                slots.appendChild(row);
                initializeSharedTimeControls(row);
            });
            day.appendChild(slots);
            const actions = document.createElement('div');
            actions.className = 'class-detailed-day-actions';
            const removeDayButton = createActionButton('Bỏ ngày học', 'fa-trash-o', 'class-detailed-day-remove');
            removeDayButton.addEventListener('click', function () {
                sessions = sessions.filter(function (session) { return session.date !== date; });
                savedDates.delete(date);
                render();
                notifyChanged();
            });
            actions.appendChild(createDayCopyControl(date, weekKey));
            const addSlotButton = createActionButton('Thêm khung giờ', 'fa-plus', 'class-detailed-day-add');
            addSlotButton.addEventListener('click', function () {
                const daySessions = sessionsOnDate(date);
                const previous = daySessions[daySessions.length - 1];
                appendSession(date, previous ? {
                    bat_dau: previous.ket_thuc,
                    ket_thuc: addMinutes(previous.ket_thuc, 120)
                } : null);
                render();
                notifyChanged();
            });
            actions.appendChild(addSlotButton);
            actions.appendChild(removeDayButton);
            const saveButton = document.createElement('button');
            saveButton.type = 'button';
            saveButton.className = 'class-detailed-day-save';
            saveButton.textContent = 'Xong';
            saveButton.addEventListener('click', function () {
                const daySessions = sessionsOnDate(date);
                const invalid = daySessions.some(function (session) {
                    return !/^\d{2}:\d{2}$/.test(session.bat_dau)
                        || !/^\d{2}:\d{2}$/.test(session.ket_thuc)
                        || session.bat_dau >= session.ket_thuc;
                });

                if (invalid) {
                    showScheduleToast('Giờ kết thúc phải sau giờ bắt đầu ở mỗi khung giờ.', 'warning', container);
                    return;
                }

                savedDates.add(date);
                render();
                notifyChanged();
                showScheduleToast(
                    'Đã cập nhật lịch ngày ' + displayIsoDate(date) + '. Bấm "Lưu thay đổi" ở bước cuối để áp dụng cho lớp.',
                    'success',
                    container
                );
            });
            actions.appendChild(saveButton);
            day.appendChild(actions);

            return day;
        }

        function appendHiddenSessionInput(name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            hiddenInputs.appendChild(input);
        }

        function renderHiddenSessionInputs(visibleWeekKeys, range) {
            if (!hiddenInputs) {
                return;
            }

            const visibleWeeks = new Set(visibleWeekKeys);
            hiddenInputs.innerHTML = '';
            sessions.forEach(function (session, index) {
                const inCycle = isDateInRange(session.date, range);
                const visible = visibleWeeks.has(startOfWeek(session.date));

                if (inCycle && visible) {
                    return;
                }

                const inputPrefix = prefix + '_detailed_sessions[' + index + ']';
                appendHiddenSessionInput(inputPrefix + '[date]', session.date);
                appendHiddenSessionInput(inputPrefix + '[bat_dau]', session.bat_dau);
                appendHiddenSessionInput(inputPrefix + '[ket_thuc]', session.ket_thuc);
            });
        }

        function previewSessions() {
            if (!layoutInput || layoutInput.value !== cycleLayout) {
                return sessions.slice();
            }

            const classRange = classDateRange();
            const cycleRange = cycleDateRange();

            if (!classRange.start || !classRange.end || !cycleRange.firstWeek || !cycleRange.effective) {
                return [];
            }

            const sourceSlots = new Map();
            sessions.forEach(function (session) {
                if (!sourceSlots.has(session.date)) {
                    sourceSlots.set(session.date, []);
                }

                sourceSlots.get(session.date).push(session);
            });
            const expanded = [];
            const maximumInput = document.querySelector('[name="' + prefix + '_max_sessions"]');
            const maximum = Math.max(0, Number(maximumInput ? maximumInput.value : 0));
            const current = new Date(classRange.start > cycleRange.effective
                ? classRange.start
                : cycleRange.effective);

            while (current <= classRange.end) {
                const currentDate = formatDate(current);
                const currentWeek = parseDate(startOfWeek(currentDate));
                const weekDifference = Math.round((currentWeek - cycleRange.firstWeek) / 604800000);
                const cycleWeek = ((weekDifference % cycleRange.weeks) + cycleRange.weeks) % cycleRange.weeks;
                const sourceDate = addDays(
                    formatDate(cycleRange.firstWeek),
                    (cycleWeek * 7) + ((current.getDay() || 7) - 1)
                );

                (sourceSlots.get(sourceDate) || []).forEach(function (source) {
                    if (maximum === 0 || expanded.length < maximum) {
                        expanded.push(newSession({
                            date: currentDate,
                            bat_dau: source.bat_dau,
                            ket_thuc: source.ket_thuc
                        }));
                    }
                });

                if (maximum > 0 && expanded.length >= maximum) {
                    break;
                }

                current.setDate(current.getDate() + 1);
            }

            return expanded;
        }

        function renderPreview() {
            if (!previewList || !previewEmpty || !previewSummary) {
                return;
            }

            sortSessions();
            previewList.innerHTML = '';
            const range = classDateRange();
            const validSessions = previewSessions().filter(function (session) {
                return isDateInRange(session.date, range);
            });
            const groupedSessions = new Map();

            validSessions.forEach(function (session) {
                if (!groupedSessions.has(session.date)) {
                    groupedSessions.set(session.date, []);
                }

                groupedSessions.get(session.date).push(session);
            });

            previewEmpty.hidden = validSessions.length > 0;
            previewSummary.hidden = validSessions.length === 0;
            previewSummary.textContent = validSessions.length + ' buổi · '
                + groupedSessions.size + ' ngày học trong toàn bộ thời gian lớp';

            groupedSessions.forEach(function (dateSessions, date) {
                const dateObject = parseDate(date);
                const labels = [weekdayLabels[6]].concat(weekdayLabels.slice(0, 6));
                const item = document.createElement('div');
                item.className = 'class-detailed-preview-item';
                const identity = document.createElement('div');
                identity.className = 'class-detailed-preview-date';
                identity.innerHTML = '<strong>' + labels[dateObject.getDay()] + '</strong><span>'
                    + displayDate(dateObject) + '</span>';
                item.appendChild(identity);
                const times = document.createElement('div');
                times.className = 'class-detailed-preview-times';
                dateSessions.forEach(function (session) {
                    const time = document.createElement('span');
                    time.textContent = session.bat_dau + ' – ' + session.ket_thuc;
                    times.appendChild(time);
                });
                item.appendChild(times);
                previewList.appendChild(item);
            });
        }

        function closePreviewModal(restoreFocus) {
            if (!previewModal) {
                return;
            }

            previewModal.classList.remove('in');
            previewModal.style.display = 'none';
            previewModal.setAttribute('aria-hidden', 'true');
            document.querySelectorAll('.class-detailed-preview-backdrop').forEach(function (backdrop) {
                backdrop.remove();
            });

            if (!document.querySelector('.modal.in')) {
                document.body.classList.remove('modal-open');
            }

            if (restoreFocus && previewButton) {
                previewButton.focus();
            }
        }

        function openPreviewModal() {
            if (!previewModal) {
                return;
            }

            closePreviewModal(false);
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade in class-detailed-preview-backdrop';
            document.body.appendChild(backdrop);
            document.body.classList.add('modal-open');
            previewModal.style.display = 'block';
            previewModal.classList.add('in');
            previewModal.setAttribute('aria-hidden', 'false');
            const closeButton = previewModal.querySelector('[data-dismiss="modal"]');

            if (closeButton) {
                closeButton.focus();
            }
        }

        function render() {
            sortSessions();
            weeksContainer.innerHTML = '';
            emptyState.style.display = sessions.length ? 'none' : 'flex';
            const range = cycleDateRange();
            const weekKeys = scheduleWeekKeys();
            const pageCount = Math.max(1, Math.ceil(weekKeys.length / weeksPerPage));
            weekPage = Math.min(weekPage, pageCount - 1);
            const pageStart = weekPage * weeksPerPage;
            const visibleWeekKeys = weekKeys.slice(pageStart, pageStart + weeksPerPage);

            if (!initializedWeekPages.has(weekPage) && visibleWeekKeys.length > 0) {
                visibleWeekKeys.forEach(function (k) {
                    expandedWeekKeys.add(k);
                });
                initializedWeekPages.add(weekPage);
            }

            if (weekNavigation) {
                weekNavigation.hidden = weekKeys.length <= weeksPerPage;
            }

            if (rangeDescription && range.start && range.end) {
                rangeDescription.textContent = 'Chu kỳ đầu gồm ' + range.weeks + ' tuần, từ '
                    + displayDate(range.start) + ' đến ' + displayDate(range.end)
                    + '. Lịch sẽ lặp lại đến ngày kết thúc lớp.'
                    + (range.effective > range.start
                        ? ' Ngày trước ' + displayDate(range.effective)
                            + ' chỉ dùng làm mẫu cho chu kỳ kế tiếp.'
                        : '');
            }

            if (pageLabel) {
                const firstWeekNumber = weekKeys.length ? pageStart + 1 : 0;
                const lastWeekNumber = pageStart + visibleWeekKeys.length;
                pageLabel.textContent = 'Tuần ' + firstWeekNumber + '–' + lastWeekNumber
                    + ' / ' + weekKeys.length;
            }

            if (pageSummary) {
                pageSummary.textContent = sessions.length + ' buổi đã thiết lập';
            }

            if (previousPageButton) {
                previousPageButton.disabled = weekPage === 0;
            }

            if (nextPageButton) {
                nextPageButton.disabled = weekPage >= pageCount - 1;
            }

            renderHiddenSessionInputs(visibleWeekKeys, range);

            visibleWeekKeys.forEach(function (weekKey, visibleWeekIndex) {
                const weekIndex = pageStart + visibleWeekIndex;
                const week = document.createElement('section');
                week.className = 'class-detailed-week';
                const header = document.createElement('div');
                header.className = 'class-detailed-week-header';
                const title = document.createElement('button');
                title.type = 'button';
                title.className = 'class-detailed-week-toggle';
                const weekStart = parseDate(weekKey);
                const weekEnd = parseDate(addDays(weekKey, 6));
                const weekSessions = sessionsInWeek(weekKey);
                const weekDayCount = new Set(weekSessions.map(function (session) {
                    return session.date;
                })).size;
                const expanded = expandedWeekKeys.has(weekKey);
                header.classList.toggle('is-collapsed', !expanded);
                title.setAttribute('aria-expanded', String(expanded));
                title.innerHTML = '<span class="class-detailed-week-toggle-icon"><i class="fa fa-chevron-'
                    + (expanded ? 'down' : 'right') + '" aria-hidden="true"></i></span>'
                    + '<span class="class-detailed-week-title"><strong>Tuần ' + (weekIndex + 1) + '</strong><span>'
                    + displayDate(weekStart) + ' – ' + displayDate(weekEnd) + '</span></span>'
                    + '<span class="class-detailed-week-stats">' + weekSessions.length + ' buổi · '
                    + weekDayCount + ' ngày</span>';
                title.addEventListener('click', function () {
                    if (expanded) {
                        expandedWeekKeys.delete(weekKey);
                    } else {
                        expandedWeekKeys.add(weekKey);
                    }

                    render();
                });
                header.appendChild(title);
                const headerActions = document.createElement('div');
                headerActions.className = 'class-detailed-week-actions';
                const nextWeekHasValidDate = Array.from({length: 7}, function (_, offset) {
                    return addDays(weekKey, offset + 7);
                }).some(function (date) {
                    return isDateInRange(date, range);
                });

                if (weekSessions.length && nextWeekHasValidDate) {
                    const copyWeekButton = createActionButton(
                        'Sao chép sang tuần kế tiếp',
                        'fa-copy',
                        'class-detailed-week-copy'
                    );
                    copyWeekButton.addEventListener('click', function () {
                        const sourceDates = Array.from(new Set(weekSessions.map(function (session) {
                            return session.date;
                        })));
                        let copiedCount = 0;

                        sourceDates.forEach(function (sourceDate) {
                            const targetDate = addDays(sourceDate, 7);

                            if (isDateInRange(targetDate, range)) {
                                copiedCount += copyDateSchedule(sourceDate, targetDate);
                            }
                        });
                        render();

                        if (copiedCount > 0) {
                            notifyChanged();
                            showScheduleToast(
                                'Đã sao chép ' + copiedCount + ' khung giờ sang Tuần ' + (weekIndex + 2) + '.',
                                'success',
                                container
                            );
                        } else {
                            showScheduleToast('Tuần kế tiếp đã có các khung giờ này.', 'info', container);
                        }
                    });
                    headerActions.appendChild(copyWeekButton);
                }

                header.appendChild(headerActions);
                week.appendChild(header);
                const body = document.createElement('div');
                body.className = 'class-detailed-week-body';
                body.hidden = !expanded;
                const dayPicker = document.createElement('div');
                dayPicker.className = 'class-detailed-weekdays';

                weekdayLabels.forEach(function (label, offset) {
                    const date = addDays(weekKey, offset);
                    const active = sessionsOnDate(date).length > 0;
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'class-detailed-weekday'
                        + (active ? ' is-active' : '');
                    button.disabled = false;
                    button.setAttribute('aria-pressed', String(active));
                    button.title = label + ' ' + displayIsoDate(date);
                    button.setAttribute('aria-label', button.title);
                    button.innerHTML = '<strong>' + label + '</strong><span>'
                        + displayIsoDate(date).substring(0, 5) + '</span>';
                    button.addEventListener('click', function () {
                        if (!active) {
                            appendSession(date);
                            render();
                            notifyChanged();
                        }
                    });
                    dayPicker.appendChild(button);
                });
                body.appendChild(dayPicker);
                weekdayLabels.forEach(function (_, offset) {
                    const date = addDays(weekKey, offset);

                    if (sessionsOnDate(date).length) {
                        body.appendChild(createDaySchedule(date, weekKey));
                    }
                });
                week.appendChild(body);
                weeksContainer.appendChild(week);
            });
        }

        function generateFromRecurringSchedule(announce) {
            const classStartInput = document.querySelector('[name="ngay_bat_dau"]');
            const classEndInput = document.querySelector('[name="ngay_ket_thuc"]');
            const classStart = parseDate(classStartInput ? classStartInput.value : '');
            const classEnd = parseDate(classEndInput ? classEndInput.value : '');
            const effectiveDate = parseDate(effectiveInput ? effectiveInput.value : '') || classStart;

            if (!classStart || !classEnd || !effectiveDate || classStart > classEnd) {
                showScheduleToast('Vui lòng kiểm tra ngày bắt đầu và ngày kết thúc lớp.', 'error', container);
                return;
            }

            const recurrenceWeeks = Math.max(1, Number(recurrenceInput ? recurrenceInput.value : 1));
            const slots = {};
            recurringPanel.querySelectorAll('input[name="' + prefix + '_lich_thu[]"]:checked').forEach(function (checkbox) {
                const day = checkbox.value;
                slots[day] = slots[day] || [];
                const times = document.getElementById('gio_' + prefix + '_' + day);
                const primary = times ? times.querySelector('.class-weekly-schedule-slot:not(.class-weekly-schedule-slot-extra)') : null;

                if (primary) {
                    slots[day].push({
                        bat_dau: primary.querySelector('[name*="[bat_dau]"]').value,
                        ket_thuc: primary.querySelector('[name*="[ket_thuc]"]').value
                    });
                }
            });
            recurringPanel.querySelectorAll('[data-extra-schedule-slots] .class-weekly-schedule-slot-extra').forEach(function (row) {
                const day = row.querySelector('[name*="[thu]"]').value;
                slots[day] = slots[day] || [];
                slots[day].push({
                    bat_dau: row.querySelector('[name*="[bat_dau]"]').value,
                    ket_thuc: row.querySelector('[name*="[ket_thuc]"]').value
                });
            });

            const weekdayMap = {1: 'T2', 2: 'T3', 3: 'T4', 4: 'T5', 5: 'T6', 6: 'T7', 7: 'CN'};
            const effectiveWeek = parseDate(startOfWeek(formatDate(effectiveDate)));
            const generated = [];
            const cycleEnd = parseDate(addDays(formatDate(effectiveWeek), (recurrenceWeeks * 7) - 1));
            const firstDate = effectiveWeek;
            const lastDate = cycleEnd;

            for (let date = new Date(firstDate); date <= lastDate; date.setDate(date.getDate() + 1)) {
                const day = weekdayMap[date.getDay() || 7];
                (slots[day] || []).forEach(function (slot) {
                    generated.push(newSession({
                        date: formatDate(date),
                        bat_dau: slot.bat_dau,
                        ket_thuc: slot.ket_thuc
                    }));
                });
            }

            if (sessions.length > 0) {
                const mergedSessions = [...sessions];
                generated.forEach(function (gen) {
                    const exists = mergedSessions.some(function (s) {
                        return s.date === gen.date && s.bat_dau === gen.bat_dau && s.ket_thuc === gen.ket_thuc;
                    });
                    if (!exists) {
                        mergedSessions.push(gen);
                    }
                });
                sessions = mergedSessions;
            } else {
                sessions = generated;
            }
            sessions.forEach(function (session) {
                savedDates.add(session.date);
            });
            weekPage = 0;
            expandedWeekKeys.clear();
            initializedWeekPages.clear();
            render();
            if (announce) {
                notifyChanged();
            }

            if (announce && generated.length > 0) {
                showScheduleToast(
                    'Đã tạo ' + generated.length + ' buổi ' + modeLabel + ' cho chu kỳ đầu.',
                    'success',
                    container
                );
            } else if (announce) {
                showScheduleToast('Không có buổi ' + modeLabel + ' nào được tạo từ lịch lặp hiện tại.', 'warning', container);
            }
        }

        try {
            const initialSessions = JSON.parse(weeksContainer.dataset.sessions || '[]');
            sessions = Array.isArray(initialSessions) ? initialSessions.map(newSession) : [];
            sessions.forEach(function (session) {
                savedDates.add(session.date);
            });
        } catch (error) {
            sessions = [];
        }

        recurringPanel.hidden = true;
        recurringPanel.style.display = 'none';
        detailedPanel.style.display = '';

        if (!sessions.length && layoutInput && layoutInput.value === recurringLayout) {
            generateFromRecurringSchedule(false);
        }

        if (addButton) {
            addButton.addEventListener('click', function () {
                const classStartInput = document.querySelector('[name="ngay_bat_dau"]');
                const lastDate = sessions.length ? sessions[sessions.length - 1].date : '';
                sessions.push(newSession({
                    date: lastDate || (classStartInput ? classStartInput.value : ''),
                    bat_dau: '08:00',
                    ket_thuc: '10:00'
                }));
                render();
                notifyChanged();
            });
        }

        if (generateButton) {
            generateButton.addEventListener('click', function () {
                generateFromRecurringSchedule(true);
            });
        }

        if (previewButton) {
            previewButton.addEventListener('click', function () {
                renderPreview();
                openPreviewModal();
            });
        }

        if (previewModal) {
            previewModal.querySelectorAll('[data-dismiss="modal"]').forEach(function (button) {
                button.addEventListener('click', function () {
                    closePreviewModal(true);
                });
            });
            previewModal.addEventListener('click', function (event) {
                if (event.target === previewModal) {
                    closePreviewModal(true);
                }
            });
            document.addEventListener('keydown', function (event) {
                if ('Escape' === event.key && previewModal.classList.contains('in')) {
                    closePreviewModal(true);
                }
            });
        }

        if (previousPageButton) {
            previousPageButton.addEventListener('click', function () {
                weekPage = Math.max(0, weekPage - 1);
                render();
            });
        }

        if (nextPageButton) {
            nextPageButton.addEventListener('click', function () {
                weekPage += 1;
                render();
            });
        }

        ['ngay_bat_dau', 'ngay_ket_thuc', prefix + '_effective_date', prefix + '_recurrence_weeks'].forEach(function (name) {
            const dateInput = document.querySelector('[name="' + name + '"]');

            if (dateInput) {
                dateInput.addEventListener('change', function () {
                    activateCycleLayout();
                    weekPage = 0;
                    expandedWeekKeys.clear();
                    initializedWeekPages.clear();
                    render();
                    document.dispatchEvent(new CustomEvent('center-class-schedule-changed'));
                });
            }
        });

        render();
    }

    document.querySelectorAll('[data-schedule-settings]').forEach(function (container) {
        const prefix = container.dataset.scheduleSettings;
        const modeInput = document.getElementById(prefix + '_schedule_mode_select');

        if (modeInput) {
            modeInput.addEventListener('change', function () {
                updateScheduleSettings(container);
            });
        }

        updateScheduleSettings(container);
    });

    document.querySelectorAll('[data-schedule-weekly]').forEach(function (container) {
        container.querySelectorAll('[data-extra-schedule-slots]').forEach(function (slotsContainer) {
            JSON.parse(slotsContainer.dataset.slots || '[]').forEach(function (slot) {
                addScheduleSlot(slotsContainer, slot);
            });
        });

        container.querySelectorAll('[data-add-extra-slot]').forEach(function (addButton) {
            const timesBlock = addButton.closest('.class-weekly-schedule-times');
            const slotsContainer = timesBlock ? timesBlock.querySelector('[data-extra-schedule-slots]') : null;

            if (!slotsContainer) {
                return;
            }

            addButton.addEventListener('click', function () {
                addScheduleSlot(slotsContainer, null);
                document.dispatchEvent(new CustomEvent('center-class-schedule-changed'));
            });
        });

        const copyButton = container.querySelector('[data-copy-schedule-time]');

        if (copyButton) {
            const copyButtonOriginalHtml = copyButton.innerHTML;
            let copyButtonResetTimer = null;

            copyButton.addEventListener('click', function () {
                const result = copyScheduleTime(container);

                clearTimeout(copyButtonResetTimer);

                if (result.status === 'not_enough') {
                    copyButton.innerHTML = '<i class="fa fa-info-circle" aria-hidden="true"></i> Cần tick từ 2 ngày trở lên';
                    showScheduleToast(
                        'Vui lòng chọn ít nhất hai ngày để áp dụng cùng khung giờ.',
                        'warning',
                        container.closest('[data-detailed-schedule-layout]')
                    );
                } else if (result.status === 'ok') {
                    copyButton.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Đã áp giờ ' + result.from + ' cho ' + result.count + ' ngày';
                    document.dispatchEvent(new CustomEvent('center-class-schedule-changed'));
                    showScheduleToast(
                        'Đã áp dụng khung giờ ' + result.from + ' cho ' + result.count + ' ngày.',
                        'success',
                        container.closest('[data-detailed-schedule-layout]')
                    );
                } else {
                    copyButton.innerHTML = '<i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Không thể sao chép';
                    showScheduleToast(
                        'Không thể sao chép khung giờ. Vui lòng kiểm tra lại lịch.',
                        'error',
                        container.closest('[data-detailed-schedule-layout]')
                    );
                }

                copyButtonResetTimer = setTimeout(function () {
                    copyButton.innerHTML = copyButtonOriginalHtml;
                }, 2200);
            });
        }
    });

    document.querySelectorAll('[data-detailed-schedule-layout]').forEach(initializeDetailedSchedule);

    const classNameMode = document.getElementById('class_name_mode_select');
    const courseInput = document.getElementById('khoahoc-select');
    const classCodeSuffix = document.getElementById('ma_lop_suffix');

    if (classNameMode) {
        classNameMode.addEventListener('change', updateClassName);
    }

    if (courseInput) {
        courseInput.addEventListener('change', updateClassName);
    }

    if (classCodeSuffix) {
        classCodeSuffix.addEventListener('input', function () {
            window.setTimeout(updateClassName, 0);
        });
    }

    updateClassName();
})();
