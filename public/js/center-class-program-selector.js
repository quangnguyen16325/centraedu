(function () {
    'use strict';

    const config = window.centerClassProgramSelectorConfig || {};
    const courseSelect = document.getElementById('khoahoc-select');
    const picker = document.getElementById('program-picker-select');
    const addButton = document.getElementById('program-add-button');
    const container = document.getElementById('program-checkbox-container');

    if (!courseSelect || !container) {
        return;
    }

    const initialSelectedIds = (config.selectedProgramIds || []).map(String);
    const selectedPositions = config.selectedPositions || {};
    const autoSelectAll = Boolean(config.autoSelectAll);
    let addedPrograms = [];
    let renderedCourseId = null;

    function escapeHtml(value) {
        return String(value || '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;');
    }

    function getCoursePrograms() {
        const courseId = courseSelect.value;

        return (config.options || {})[courseId] || [];
    }

    function refreshPicker() {
        if (!picker) {
            return;
        }

        const addedIds = new Set(addedPrograms.map((p) => String(p.id)));
        const available = getCoursePrograms().filter((p) => !addedIds.has(String(p.id)));

        picker.innerHTML = '<option value="">-- Chọn chương trình --</option>' + available.map((p) => {
            return '<option value="' + escapeHtml(p.id) + '">' + escapeHtml(p.ten) + '</option>';
        }).join('');

        if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
            window.CenterFormSelect.sync(picker);
        }
    }

    function renderAddedList() {
        container.replaceChildren();

        if (!addedPrograms.length) {
            const placeholder = document.createElement('span');

            placeholder.className = 'class-setup-help';
            placeholder.textContent = courseSelect.value
                ? (autoSelectAll ? 'Khóa học này chưa có chương trình.' : 'Chưa có chương trình nào được thêm.')
                : (autoSelectAll ? 'Chọn khóa học để xem chương trình.' : 'Chọn khóa học để chọn chương trình.');
            container.appendChild(placeholder);

            document.dispatchEvent(new CustomEvent('center-class-programs-changed'));

            return;
        }

        addedPrograms.forEach((program, index) => {
            container.appendChild(createProgramRow(program, index + 1));
        });

        document.dispatchEvent(new CustomEvent('center-class-programs-changed'));
    }

    function createProgramRow(program, position) {
        const row = document.createElement('div');
        const dragHandle = document.createElement('button');
        const label = document.createElement('span');
        const orderBadge = document.createElement('span');
        const removeBtn = document.createElement('button');
        const hiddenSelected = document.createElement('input');
        const hiddenPosition = document.createElement('input');
        const programId = String(program.id);

        row.className = 'class-program-option';
        row.dataset.programId = programId;

        dragHandle.type = 'button';
        dragHandle.className = 'class-program-drag-handle';
        dragHandle.setAttribute('aria-label', 'Kéo để sắp xếp');
        dragHandle.tabIndex = -1;
        dragHandle.innerHTML = '<i class="fa fa-bars" aria-hidden="true"></i>';

        label.className = 'class-program-option-label';
        label.textContent = program.ten;

        orderBadge.className = 'class-program-order-badge';
        orderBadge.textContent = String(position);

        removeBtn.type = 'button';
        removeBtn.className = 'class-program-remove';
        removeBtn.setAttribute('aria-label', 'Bỏ chương trình này');
        removeBtn.innerHTML = '<i class="fa fa-times" aria-hidden="true"></i>';
        removeBtn.addEventListener('click', function () {
            removeProgram(programId);
        });

        hiddenSelected.type = 'hidden';
        hiddenSelected.name = 'selected_programs[]';
        hiddenSelected.value = programId;

        hiddenPosition.type = 'hidden';
        hiddenPosition.name = 'program_thu_tu[' + programId + ']';
        hiddenPosition.value = String(position);

        if (autoSelectAll) {
            row.append(orderBadge, label, hiddenSelected, hiddenPosition);
        } else {
            row.append(dragHandle, label, orderBadge, removeBtn, hiddenSelected, hiddenPosition);
        }

        return row;
    }

    function addProgram(programId) {
        if (!programId) {
            return;
        }

        const program = getCoursePrograms().find((p) => String(p.id) === String(programId));

        if (!program || addedPrograms.some((p) => String(p.id) === String(programId))) {
            return;
        }

        addedPrograms.push(program);
        renderAddedList();
        refreshPicker();
    }

    function removeProgram(programId) {
        addedPrograms = addedPrograms.filter((p) => String(p.id) !== String(programId));
        renderAddedList();
        refreshPicker();
    }

    function renormalizePositions() {
        const rows = Array.from(container.querySelectorAll('.class-program-option'));
        const idOrder = rows.map((row) => row.dataset.programId);

        addedPrograms.sort((a, b) => idOrder.indexOf(String(a.id)) - idOrder.indexOf(String(b.id)));

        rows.forEach((row, index) => {
            const position = index + 1;
            const orderBadge = row.querySelector('.class-program-order-badge');
            const hiddenPosition = row.querySelector('input[type="hidden"][name^="program_thu_tu"]');

            if (orderBadge) orderBadge.textContent = String(position);
            if (hiddenPosition) hiddenPosition.value = String(position);
        });
    }

    function initSortable() {
        if (autoSelectAll || typeof window.Sortable !== 'function') {
            return;
        }

        new window.Sortable(container, {
            handle: '.class-program-drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: renormalizePositions,
        });
    }

    function renderForCourse() {
        const courseId = courseSelect.value;
        const isInitialRender = null === renderedCourseId;
        const keepInitialSelection = isInitialRender
            && String(config.initialCourseId || '') === String(courseId);
        const courseChanged = !isInitialRender && String(renderedCourseId) !== String(courseId);

        const coursePrograms = getCoursePrograms();

        if (autoSelectAll) {
            const seenIds = new Set();
            addedPrograms = coursePrograms.filter((program) => {
                const id = String(program.id);

                if (seenIds.has(id)) {
                    return false;
                }

                seenIds.add(id);

                return true;
            });
        } else if (keepInitialSelection && initialSelectedIds.length) {
            addedPrograms = initialSelectedIds
                .slice()
                .sort((a, b) => (selectedPositions[a] || 0) - (selectedPositions[b] || 0))
                .map((id) => coursePrograms.find((p) => String(p.id) === String(id)))
                .filter(Boolean);
        } else if (courseChanged) {
            addedPrograms = [];
        }

        renderedCourseId = courseId;
        renderAddedList();
        refreshPicker();
    }

    function getSelectedCourseOption() {
        if (!courseSelect || courseSelect.tagName !== 'SELECT') {
            return null;
        }

        if (courseSelect.selectedOptions && courseSelect.selectedOptions.length > 0) {
            return courseSelect.selectedOptions[0];
        }

        if (courseSelect.selectedIndex >= 0 && courseSelect.options && courseSelect.options[courseSelect.selectedIndex]) {
            return courseSelect.options[courseSelect.selectedIndex];
        }

        if (courseSelect.value && typeof courseSelect.querySelector === 'function') {
            return courseSelect.querySelector('option[value="' + String(courseSelect.value).replace(/"/g, '\\"') + '"]');
        }

        return null;
    }

    function updateCourseDateInfo() {
        const textSpan = document.getElementById('course-date-text');
        const startDateInput = document.querySelector('input[name="ngay_bat_dau"]');
        const endDateInput = document.querySelector('input[name="ngay_ket_thuc"]');

        if (!courseSelect) {
            return;
        }

        const selectedOption = getSelectedCourseOption();

        const todayIso = new Date().toLocaleDateString('en-CA');
        const initialVal = startDateInput ? (startDateInput.dataset.initialVal || startDateInput.closest('.center-form-date')?.dataset.initialVal || '') : '';
        const isEditMode = initialVal && initialVal < todayIso;
        const effectiveMin = isEditMode ? initialVal : todayIso;

        if (!selectedOption || !selectedOption.value) {
            if (textSpan) textSpan.textContent = 'Chọn khóa học ở trên để xem khoảng thời gian áp dụng';

            if (window.CenterFormDate) {
                if (startDateInput) window.CenterFormDate.setBounds(startDateInput, effectiveMin, '');
                if (endDateInput) window.CenterFormDate.setBounds(endDateInput, todayIso, '');
            }

            return;
        }

        const startFormatted = selectedOption.getAttribute('data-start');
        const endFormatted = selectedOption.getAttribute('data-end');
        const startIso = selectedOption.getAttribute('data-start-iso');
        const endIso = selectedOption.getAttribute('data-end-iso');

        let dateStr;

        if (startFormatted && endFormatted) {
            dateStr = 'Khóa học diễn ra từ ' + startFormatted + ' đến ' + endFormatted + '. Ngày bắt đầu/kết thúc lớp ở mục bên dưới phải nằm trong khoảng này.';
        } else if (startFormatted) {
            dateStr = 'Khóa học bắt đầu từ ' + startFormatted + '. Ngày bắt đầu/kết thúc lớp ở mục bên dưới phải nằm trong khoảng này.';
        } else if (endFormatted) {
            dateStr = 'Khóa học kết thúc vào ' + endFormatted + '. Ngày bắt đầu/kết thúc lớp ở mục bên dưới phải nằm trong khoảng này.';
        } else {
            dateStr = 'Khóa học này chưa thiết lập mốc thời gian, không giới hạn ngày bắt đầu/kết thúc lớp.';
        }

        if (textSpan) {
            textSpan.textContent = dateStr;
        }

        const minStartDate = startIso && startIso > effectiveMin ? startIso : effectiveMin;

        if (window.CenterFormDate) {
            if (startDateInput) window.CenterFormDate.setBounds(startDateInput, minStartDate, endIso);
            if (endDateInput) window.CenterFormDate.setBounds(endDateInput, todayIso, endIso);
        }
    }

    function getOrCreateErrorElement(inputEl, id) {
        let errEl = document.getElementById(id);
        const errorContainer = inputEl.closest('.form-group') || inputEl.parentNode;

        if (!errEl) {
            errEl = document.createElement('small');
            errEl.id = id;
            errEl.className = 'class-setup-field-error';
            errEl.style.color = '#ef4444';
            errEl.style.marginTop = '4px';
            errEl.style.display = 'block';
        }

        if (errorContainer && errEl.parentNode !== errorContainer) {
            errorContainer.appendChild(errEl);
        }

        return errEl;
    }

    function getVisibleDateInput(hiddenInput) {
        return hiddenInput ? hiddenInput.closest('.center-form-date')?.querySelector('.center-form-date-visible') : null;
    }

    function setDateInputInvalid(hiddenInput, invalid) {
        const visibleInput = getVisibleDateInput(hiddenInput);

        if (visibleInput) {
            visibleInput.style.borderColor = invalid ? '#ef4444' : '';
        } else {
            hiddenInput.style.borderColor = invalid ? '#ef4444' : '';
        }
    }

    function validateStartDate() {
        const startDateInput = document.querySelector('input[name="ngay_bat_dau"]');

        if (!startDateInput || !courseSelect) {
            return;
        }

        const selectedOption = getSelectedCourseOption();
        const startIso = selectedOption ? selectedOption.getAttribute('data-start-iso') : '';
        const endIso = selectedOption ? selectedOption.getAttribute('data-end-iso') : '';
        const startFormatted = selectedOption ? selectedOption.getAttribute('data-start') : '';
        const endFormatted = selectedOption ? selectedOption.getAttribute('data-end') : '';
        const val = startDateInput.value;
        const visibleInput = getVisibleDateInput(startDateInput);
        const errEl = getOrCreateErrorElement(startDateInput, 'rt_err_ngay_bat_dau');

        errEl.textContent = '';
        errEl.style.display = 'none';
        setDateInputInvalid(startDateInput, false);

        if (val && (!visibleInput || visibleInput.value.trim())) {
            const todayIso = new Date().toLocaleDateString('en-CA');
            const initialVal = startDateInput ? (startDateInput.dataset.initialVal || startDateInput.closest('.center-form-date')?.dataset.initialVal || '') : '';
            const isEditMode = initialVal && initialVal < todayIso;
            const minAllowed = isEditMode ? initialVal : todayIso;

            if (val < minAllowed) {
                errEl.textContent = 'Ngày bắt đầu của lớp không được chọn ngày trong quá khứ';
                errEl.style.display = 'block';
                setDateInputInvalid(startDateInput, true);
            } else if (startIso && val < startIso) {
                errEl.textContent = 'Ngày bắt đầu không được trước ngày bắt đầu của khóa học (' + startFormatted + ')';
                errEl.style.display = 'block';
                setDateInputInvalid(startDateInput, true);
            } else if (endIso && val > endIso) {
                errEl.textContent = 'Ngày bắt đầu không được sau ngày kết thúc của khóa học (' + endFormatted + ')';
                errEl.style.display = 'block';
                setDateInputInvalid(startDateInput, true);
            }
        }
    }

    function validateEndDate() {
        const startDateInput = document.querySelector('input[name="ngay_bat_dau"]');
        const endDateInput = document.querySelector('input[name="ngay_ket_thuc"]');

        if (!endDateInput || !courseSelect) {
            return;
        }

        const selectedOption = getSelectedCourseOption();
        const startIso = selectedOption ? selectedOption.getAttribute('data-start-iso') : '';
        const endIso = selectedOption ? selectedOption.getAttribute('data-end-iso') : '';
        const startFormatted = selectedOption ? selectedOption.getAttribute('data-start') : '';
        const endFormatted = selectedOption ? selectedOption.getAttribute('data-end') : '';
        const startVal = startDateInput ? startDateInput.value : '';
        const val = endDateInput.value;
        const visibleInput = getVisibleDateInput(endDateInput);
        const errEl = getOrCreateErrorElement(endDateInput, 'rt_err_ngay_ket_thuc');

        errEl.textContent = '';
        errEl.style.display = 'none';
        setDateInputInvalid(endDateInput, false);

        if (val && (!visibleInput || visibleInput.value.trim())) {
            const todayIso = new Date().toLocaleDateString('en-CA');
            if (val < todayIso) {
                errEl.textContent = 'Ngày kết thúc của lớp không được chọn ngày trong quá khứ';
                errEl.style.display = 'block';
                setDateInputInvalid(endDateInput, true);
            } else if (endIso && val > endIso) {
                errEl.textContent = 'Ngày kết thúc không được sau ngày kết thúc của khóa học (' + endFormatted + ')';
                errEl.style.display = 'block';
                setDateInputInvalid(endDateInput, true);
            } else if (startIso && val < startIso) {
                errEl.textContent = 'Ngày kết thúc không được trước ngày bắt đầu của khóa học (' + startFormatted + ')';
                errEl.style.display = 'block';
                setDateInputInvalid(endDateInput, true);
            } else if (startVal && val < startVal) {
                errEl.textContent = 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu của lớp';
                errEl.style.display = 'block';
                setDateInputInvalid(endDateInput, true);
            }
        }
    }

    function clearStartDateError() {
        const startDateInput = document.querySelector('input[name="ngay_bat_dau"]');

        if (!startDateInput) {
            return;
        }

        const errEl = document.getElementById('rt_err_ngay_bat_dau');

        if (errEl) {
            errEl.textContent = '';
            errEl.style.display = 'none';
        }

        setDateInputInvalid(startDateInput, false);
    }

    function clearEndDateError() {
        const endDateInput = document.querySelector('input[name="ngay_ket_thuc"]');

        if (!endDateInput) {
            return;
        }

        const errEl = document.getElementById('rt_err_ngay_ket_thuc');

        if (errEl) {
            errEl.textContent = '';
            errEl.style.display = 'none';
        }

        setDateInputInvalid(endDateInput, false);
    }

    function attachRealtimeDateListeners() {
        const startDateInput = document.querySelector('input[name="ngay_bat_dau"]');
        const endDateInput = document.querySelector('input[name="ngay_ket_thuc"]');
        const startVisible = getVisibleDateInput(startDateInput);
        const endVisible = getVisibleDateInput(endDateInput);

        if (startDateInput) {
            startDateInput.addEventListener('change', validateStartDate);
        }

        if (startVisible) {
            startVisible.addEventListener('focus', clearStartDateError);
        } else if (startDateInput) {
            startDateInput.addEventListener('focus', clearStartDateError);
        }

        if (endDateInput) {
            endDateInput.addEventListener('change', validateEndDate);
        }

        if (endVisible) {
            endVisible.addEventListener('focus', clearEndDateError);
        } else if (endDateInput) {
            endDateInput.addEventListener('focus', clearEndDateError);
        }
    }

    function onCourseChange() {
        renderForCourse();
        updateCourseDateInfo();
        clearStartDateError();
        clearEndDateError();
    }

    courseSelect.addEventListener('change', onCourseChange);

    if (addButton) {
        addButton.addEventListener('click', function () {
            if (!picker || !picker.value) {
                return;
            }

            addProgram(picker.value);
            picker.value = '';

            if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
                window.CenterFormSelect.sync(picker);
            }
        });
    }

    initSortable();
    attachRealtimeDateListeners();
    onCourseChange();
})();
