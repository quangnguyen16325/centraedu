(function () {
    'use strict';

    const form = document.querySelector('[data-class-setup-form]');

    if (!form) {
        return;
    }

    const stepKeys = JSON.parse(form.dataset.setupSteps || '[]');
    const fieldSteps = JSON.parse(form.dataset.setupFieldSteps || '{}');
    const serverErrors = JSON.parse(form.dataset.setupErrors || '{}');
    const stepButtons = Array.from(form.querySelectorAll('[data-class-setup-step-button]'));
    const stepPanels = Array.from(form.querySelectorAll('[data-class-setup-step-panel]'));
    const backButton = form.querySelector('[data-class-setup-back]');
    const nextButton = form.querySelector('[data-class-setup-next]');
    const submitButton = form.querySelector('[data-class-setup-submit]');
    const errorSummary = form.querySelector('[data-class-setup-error-summary]');
    const teacherAvailabilityPanel = form.querySelector('[data-teacher-availability-panel]');
    const scheduleConflictOverride = form.querySelector('[data-schedule-conflict-override]');
    const scheduleConflictWarning = form.querySelector('[data-schedule-conflict-warning]');
    const scheduleConflictConfirm = form.querySelector('[data-schedule-conflict-confirm]');
    const basicInformationStep = stepKeys[0];
    const configurationStep = stepKeys[1];
    const teachersStep = stepKeys[2];
    const studentsStep = stepKeys[3];
    const teacherStepIndex = stepKeys.indexOf(teachersStep);
    const studentScheduleConflictUrl = form.dataset.studentScheduleConflictsUrl || '';
    const sectionLayout = form.dataset.setupLayout === 'sections' || form.dataset.setupMode === 'edit';
    const draftKey = 'center-class-setup-draft:' + window.location.pathname;
    // Schedule rows are rebuilt by the schedule editor from its own state, so drafts must not overwrite them.
    const scheduleEditorFieldPattern = /^(tt|of)_(detailed_sessions|extra_slots)\[/;
    let currentStepIndex = resolveInitialStepIndex();
    let isRestoringDraft = false;
    let hasUnsavedChanges = false;
    let isSubmitting = false;
    let studentScheduleConflictTimer = null;
    let studentScheduleConflictRequest = null;

    initializeLeaveRules();

    function initializeLeaveRules() {
        const configSelect = form.querySelector('#center_config_baonghi_id');
        const studentQuota = form.querySelector('#so_buoi_hv_nghi_toi_da');
        const teacherQuota = form.querySelector('#so_buoi_gv_nghi_toi_da');

        if (!configSelect || !studentQuota || !teacherQuota) {
            return;
        }

        let previousConfigId = configSelect.value;

        function syncQuotas() {
            const selected = Boolean(configSelect.value);
            const option = configSelect.selectedOptions[0];

            studentQuota.readOnly = selected;
            teacherQuota.readOnly = selected;
            studentQuota.required = !selected;
            teacherQuota.required = !selected;

            if (selected && option) {
                studentQuota.value = option.dataset.hvQuota || '0';
                teacherQuota.value = option.dataset.gvQuota || '0';
                studentQuota.dispatchEvent(new Event('input', {bubbles: true}));
                teacherQuota.dispatchEvent(new Event('input', {bubbles: true}));
            } else if (previousConfigId && !isRestoringDraft) {
                studentQuota.value = '';
                teacherQuota.value = '';
                studentQuota.dispatchEvent(new Event('input', {bubbles: true}));
                teacherQuota.dispatchEvent(new Event('input', {bubbles: true}));
            }

            previousConfigId = configSelect.value;
        }

        configSelect.addEventListener('change', syncQuotas);
        syncQuotas();
    }

    function readDraft() {
        try {
            const draft = JSON.parse(window.localStorage.getItem(draftKey) || 'null');

            return Array.isArray(draft) ? {fields: draft} : draft;
        } catch (error) {
            return null;
        }
    }

    function participantDraft() {
        const teachers = Array.from(form.querySelectorAll('.gv-row')).map((row) => {
            const input = row.querySelector('input[name="gv_chinh_select[]"], input[name="gv_phu_select[]"]');

            return input ? {
                id: input.value,
                type: 'gv_chinh_select[]' === input.name ? 'chinh' : 'phu',
                label: (row.querySelector('.gv-row-name') || row.querySelector('div > span'))?.textContent.trim() || input.value,
            } : null;
        }).filter(Boolean);
        const students = Array.from(form.querySelectorAll('.selected-student-row')).map((row) => ({
            masv: row.dataset.studentId,
            hodem: row.dataset.studentHodem || '',
            ten: row.dataset.studentTen || '',
            email: row.dataset.studentEmail || '',
        }));

        return {teachers, students};
    }

    function saveDraft() {
        if (isRestoringDraft) {
            return;
        }

        const fields = Array.from(form.elements).filter((field) => {
            return field.name
                && !field.disabled
                && !scheduleEditorFieldPattern.test(field.name)
                && !['_token', '_method', 'setup_request_token', 'allow_schedule_conflicts', '_gv_chinh_picker', '_gv_phu_picker'].includes(field.name)
                && 'file' !== field.type
                && !['button', 'submit', 'reset'].includes(field.type);
        }).map((field) => ({
            name: field.name,
            value: field.value,
            checked: field.checked,
            type: field.type,
        }));

        try {
            window.localStorage.setItem(draftKey, JSON.stringify({
                fields,
                ...participantDraft(),
            }));
        } catch (error) {
            return;
        }
    }

    function restoreDraft(draft) {
        const fields = draft?.fields || [];

        if (!Array.isArray(fields) || (
            0 === fields.length
            && 0 === (draft?.teachers || []).length
            && 0 === (draft?.students || []).length
        )) {
            return;
        }

        isRestoringDraft = true;

        fields.forEach((savedField) => {
            if (scheduleEditorFieldPattern.test(savedField.name || '')) {
                return;
            }

            const currentFields = Array.from(form.querySelectorAll('[name="' + savedField.name + '"]'));
            const field = currentFields.find((currentField) => {
                return ['checkbox', 'radio'].includes(savedField.type)
                    ? currentField.value === savedField.value
                    : true;
            });

            if (!field) {
                return;
            }

            if (['checkbox', 'radio'].includes(savedField.type)) {
                field.checked = savedField.checked;

                return;
            }

            field.value = savedField.value;
        });

        const courseSelect = form.querySelector('#khoahoc-select');

        if (courseSelect && window.CenterSearchableSelect) {
            window.CenterSearchableSelect.sync(courseSelect);
        }

        const leaveConfigSelect = form.querySelector('#center_config_baonghi_id');

        if (leaveConfigSelect && window.CenterFormSelect) {
            window.CenterFormSelect.sync(leaveConfigSelect);
        }

        if (window.CenterFormDate) {
            form.querySelectorAll('[data-center-form-date-input]').forEach(window.CenterFormDate.sync);
        }

        form.querySelectorAll('input, select, textarea').forEach((field) => {
            field.dispatchEvent(new Event('change', {bubbles: true}));
        });

        (draft.teachers || []).forEach((teacher) => {
            const exists = form.querySelector(
                'input[name="gv_chinh_select[]"][value="' + teacher.id + '"], '
                + 'input[name="gv_phu_select[]"][value="' + teacher.id + '"]'
            );

            if (!exists && 'function' === typeof window.addGvRow) {
                window.addGvRow(teacher.type, teacher.id, teacher.label);
            }
        });

        (draft.students || []).forEach((student) => {
            const exists = form.querySelector('input[name="masv_select[]"][value="' + student.masv + '"]');

            if (!exists) {
                document.dispatchEvent(new CustomEvent('center-class-restore-student', {detail: student}));
            }
        });

        isRestoringDraft = false;
    }

    function clearDraft() {
        try {
            window.localStorage.removeItem(draftKey);
        } catch (error) {
            return;
        }
    }

    function resolveInitialStepIndex() {
        const errorStepIndexes = Object.keys(serverErrors)
            .map((field) => stepKeys.indexOf(resolveErrorStep(field)))
            .filter((stepIndex) => stepIndex >= 0);

        return errorStepIndexes.length ? Math.min(...errorStepIndexes) : 0;
    }

    function resolveErrorStep(field) {
        const rootField = field.split('.')[0];

        return fieldSteps[rootField] || stepKeys[stepKeys.length - 1];
    }

    function errorsForStep(stepKey) {
        return Object.entries(serverErrors).flatMap(([field, messages]) => {
            if (resolveErrorStep(field) !== stepKey) {
                return [];
            }

            return (Array.isArray(messages) ? messages : [messages]).map((message) => ({
                field,
                message,
            }));
        });
    }

    function renderServerErrors(currentStep) {
        if (!errorSummary) {
            return;
        }

        const inlineErrorFields = new Set(
            Array.from(form.querySelectorAll('[data-class-setup-inline-error-field]'))
                .filter((element) => 'none' !== window.getComputedStyle(element).display)
                .map((element) => element.dataset.classSetupInlineErrorField)
        );
        const errors = errorsForStep(currentStep).filter(({field}) => {
            if ('schedule_conflict' === field.split('.')[0]
                && form.querySelector('[data-schedule-conflict-warning]')) {
                return false;
            }

            return !inlineErrorFields.has(field.split('.')[0]);
        });
        errorSummary.replaceChildren();
        errorSummary.hidden = 0 === errors.length;

        if (0 === errors.length) {
            return;
        }

        const stepIndex = stepKeys.indexOf(currentStep);
        const stepLabel = stepButtons[stepIndex]
            ?.querySelector('.class-setup-step-label')
            ?.textContent.trim() || 'Thiết lập lớp học';
        const title = document.createElement('strong');
        const list = document.createElement('ul');
        title.textContent = 'Không thể lưu lớp - Bước ' + (stepIndex + 1) + ': ' + stepLabel;

        errors.forEach(({message}) => {
            const item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });

        errorSummary.append(title, list);
    }

    function findErrorField(field) {
        const rootField = field.split('.')[0];
        const exactName = field.replace(/\.([^.]*)/g, '[$1]');
        const exactField = form.elements.namedItem(exactName);

        if (exactField instanceof Element) {
            return exactField;
        }

        const escapedRootField = window.CSS?.escape(rootField);

        if (!escapedRootField) {
            return null;
        }

        return form.querySelector('[name="' + escapedRootField + '"], '
            + '[name="' + escapedRootField + '[]"], '
            + '[name^="' + escapedRootField + '["]');
    }

    function focusFirstServerError() {
        const errorFields = Object.keys(serverErrors);

        if (0 === errorFields.length) {
            return;
        }

        const currentStep = stepKeys[currentStepIndex];
        const firstError = errorFields.find((field) => resolveErrorStep(field) === currentStep);
        const field = firstError ? findErrorField(firstError) : null;
        const conflictWarning = 'schedule_conflict' === firstError
            ? form.querySelector('[data-schedule-conflict-warning]')
            : null;
        const target = field || (errorSummary && !errorSummary.hidden ? errorSummary : conflictWarning);

        if (!target) {
            return;
        }

        target.focus({preventScroll: true});
        target.scrollIntoView({behavior: 'smooth', block: 'center'});
    }

    function clearResolvedServerErrors(field) {
        if (isRestoringDraft || !field.name || !field.checkValidity()) {
            return;
        }

        const rootField = field.name.split(/[.[]/)[0];
        const relatedFields = [rootField];

        if (
            ['ngay_bat_dau', 'ngay_ket_thuc', 'gv_chinh_select', 'gv_phu_select', 'masv_select'].includes(rootField)
            || rootField.startsWith('of_')
            || rootField.startsWith('tt_')
        ) {
            relatedFields.push('lich_hoc', 'schedule_conflict');
        }

        let removed = false;
        const removedFields = [];
        const removedMessages = [];

        Object.keys(serverErrors).forEach((errorField) => {
            const matches = relatedFields.includes(errorField.split('.')[0]);

            if (matches) {
                const messages = serverErrors[errorField];
                removedFields.push(errorField);
                removedMessages.push(...(Array.isArray(messages) ? messages : [messages]));
                delete serverErrors[errorField];
                removed = true;
            }
        });

        if (removed) {
            clearServerFieldMessages(field, removedFields, removedMessages);
            renderStepErrors(stepKeys[currentStepIndex]);
        }
    }

    function clearServerFieldMessages(field, fields, messages) {
        const roots = fields.map((errorField) => errorField.split('.')[0]);
        const container = field.closest('.form-group') || field.parentElement;

        form.querySelectorAll('[data-class-setup-error-field]').forEach((error) => {
            if (roots.includes(error.dataset.classSetupErrorField)) {
                error.remove();
            }
        });

        if (!container) {
            return;
        }

        container.querySelectorAll('.class-setup-field-error').forEach((error) => {
            if (messages.includes(error.textContent.trim())) {
                error.remove();
            }
        });
    }

    function renderStepErrors(currentStep) {
        stepButtons.forEach((button, index) => {
            const stepErrorCount = errorsForStep(stepKeys[index]).length;
            const stepHasErrors = stepErrorCount > 0;
            const errorCount = button.querySelector('[data-class-setup-step-error-count]');
            button.classList.toggle('has-errors', stepHasErrors);

            if (errorCount) {
                errorCount.hidden = !stepHasErrors;
                errorCount.textContent = stepErrorCount;
                errorCount.setAttribute('aria-label', stepErrorCount + ' lỗi');
            }
        });

        renderServerErrors(currentStep);
    }

    function renderStep() {
        currentStepIndex = Math.min(
            Math.max(currentStepIndex, 0),
            stepKeys.length - 1
        );
        const currentStep = stepKeys[currentStepIndex];

        stepPanels.forEach((panel) => {
            panel.hidden = !sectionLayout && panel.dataset.classSetupStepPanel !== currentStep;
        });

        if (teacherAvailabilityPanel) {
            teacherAvailabilityPanel.hidden = !sectionLayout && currentStepIndex !== teacherStepIndex;
            teacherAvailabilityPanel.style.display = sectionLayout || currentStepIndex === teacherStepIndex ? '' : 'none';
        }

        stepButtons.forEach((button, index) => {
            button.classList.toggle('is-current', index === currentStepIndex);
            button.classList.toggle('is-completed', index < currentStepIndex);
            button.classList.toggle('is-upcoming', index > currentStepIndex);
            button.setAttribute('aria-current', index === currentStepIndex ? 'step' : 'false');
        });

        renderStepErrors(currentStep);

        backButton.hidden = sectionLayout || 0 === currentStepIndex;
        backButton.style.display = sectionLayout || 0 === currentStepIndex ? 'none' : '';

        nextButton.hidden = sectionLayout || currentStepIndex === stepKeys.length - 1;
        nextButton.style.display = sectionLayout || currentStepIndex === stepKeys.length - 1 ? 'none' : '';

        submitButton.hidden = !sectionLayout && currentStepIndex !== stepKeys.length - 1;
        submitButton.style.display = !sectionLayout && currentStepIndex !== stepKeys.length - 1 ? 'none' : '';

        if (!sectionLayout && currentStepIndex === stepKeys.length - 1) {
            renderReview();
        }

        if (!sectionLayout) {
            window.scrollTo({top: form.offsetTop - 20, behavior: 'smooth'});
        }
    }

    function validatePrograms() {
        const checkedPrograms = Array.from(
            form.querySelectorAll('input[name="selected_programs[]"]')
        );

        if (0 === checkedPrograms.length) {
            if (form.dataset.setupMode === 'edit') {
                return true;
            }

            showWorkflowError('Vui lòng chọn ít nhất một chương trình học.');

            return false;
        }

        const positions = checkedPrograms.map((program) => {
            const positionInput = form.querySelector(
                'input[name="program_thu_tu[' + program.value + ']"]'
            );

            return positionInput ? Number(positionInput.value) : 0;
        });
        const validPositions = positions.every((position) => position >= 1);
        const uniquePositions = new Set(positions).size === positions.length;

        if (!validPositions || !uniquePositions) {
            showWorkflowError('Thứ tự chương trình phải hợp lệ và không được trùng.');

            return false;
        }

        return true;
    }

    function validateDateRange() {
        const startDateInput = form.querySelector('[name="ngay_bat_dau"]');
        const endDateInput = form.querySelector('[name="ngay_ket_thuc"]');
        const startDate = startDateInput?.value || '';
        const endDate = endDateInput?.value || '';

        if (!startDate && startDateInput) {
            showFieldValidation(startDateInput, 'Vui lòng nhập Ngày bắt đầu.');

            return false;
        }

        if (!endDate && endDateInput) {
            showFieldValidation(endDateInput, 'Vui lòng nhập Ngày kết thúc.');

            return false;
        }

        if (endDate < startDate && endDateInput) {
            showFieldValidation(endDateInput, 'Ngày kết thúc phải bằng hoặc sau ngày bắt đầu.');

            return false;
        }

        if (startDateInput) {
            clearFieldValidation(startDateInput);
        }

        if (endDateInput) {
            clearFieldValidation(endDateInput);
        }

        return true;
    }

    function updateClassDuration() {
        const durationInfo = form.querySelector('#class-duration-info');
        const durationDays = form.querySelector('#class-duration-days');

        if (!durationInfo || !durationDays) {
            return;
        }

        const startDate = form.querySelector('[name="ngay_bat_dau"]')?.value || '';
        const endDate = form.querySelector('[name="ngay_ket_thuc"]')?.value || '';
        const startTime = Date.parse(startDate + 'T00:00:00Z');
        const endTime = Date.parse(endDate + 'T00:00:00Z');

        if (!startDate || !endDate || !Number.isFinite(startTime) || !Number.isFinite(endTime) || endTime < startTime) {
            durationInfo.style.display = 'none';

            return;
        }

        durationDays.textContent = String(Math.round((endTime - startTime) / 86400000) + 1);
        durationInfo.style.display = 'flex';
    }

    function validateConfiguration() {
        const learningModes = form.querySelectorAll(
            'input[name="loai_hinh_hoc[]"]:checked'
        );
        const minimumStudents = Number(readValue('so_sv_toi_thieu'));
        const maximumStudents = Number(readValue('so_luong_toi_da'));
        const minimumTeachers = Number(readValue('so_gv_toi_thieu'));
        const maximumTeachers = Number(readValue('so_gv_toi_da'));

        if (0 === learningModes.length) {
            showWorkflowError('Vui lòng chọn ít nhất một loại hình học tập.');

            return false;
        }

        if (maximumStudents < minimumStudents) {
            showWorkflowError('Số học viên tối đa phải lớn hơn hoặc bằng số học viên tối thiểu.');

            return false;
        }

        if (maximumTeachers < minimumTeachers) {
            showWorkflowError('Số giáo viên tối đa phải lớn hơn hoặc bằng số giáo viên tối thiểu.');

            return false;
        }

        if (form.dataset.setupMode === 'edit') {
            return true;
        }

        const requiresOnlineSchedule = Array.from(learningModes).some((mode) => mode.value === 'truc_tuyen');
        const requiresOfflineSchedule = Array.from(learningModes).some((mode) => mode.value === 'truc_tiep');

        if (requiresOnlineSchedule && !hasConfiguredSchedule('tt')) {
            showWorkflowError('Vui lòng thiết lập ít nhất một buổi học trực tuyến trước khi tiếp tục.');

            return false;
        }

        if (requiresOfflineSchedule && !hasConfiguredSchedule('of')) {
            showWorkflowError('Vui lòng thiết lập ít nhất một buổi học trực tiếp trước khi tiếp tục.');

            return false;
        }

        return true;
    }

    function hasConfiguredSchedule(prefix) {
        if (form.dataset.setupMode === 'edit') {
            return true;
        }

        const scheduleRoot = form.querySelector('[data-detailed-schedule-layout][data-schedule-prefix="' + prefix + '"]');

        if (!scheduleRoot) {
            return false;
        }

        const layout = scheduleRoot.querySelector('[data-schedule-layout-input]')?.value || '';

        if (['detailed', 'cycle'].includes(layout)) {
            return scheduleRoot.querySelectorAll('input[name^="' + prefix + '_detailed_sessions["][name$="[date]"]').length > 0;
        }

        return scheduleRoot.querySelectorAll('input[name="' + prefix + '_lich_thu[]"]:checked').length > 0;
    }

    function validateTeachers() {
        const teacherCount = form.querySelectorAll(
            'input[name="gv_chinh_select[]"], input[name="gv_phu_select[]"]'
        ).length;
        const minimumTeachers = Number(readValue('so_gv_toi_thieu'));
        const maximumTeachers = Number(readValue('so_gv_toi_da'));

        if (teacherCount > 0 && (teacherCount < minimumTeachers || teacherCount > maximumTeachers)) {
            showWorkflowError('Số giáo viên được chọn không phù hợp với cấu hình sĩ số.');

            return false;
        }

        return true;
    }

    function validateStudents() {
        const studentCount = form.querySelectorAll('input[name="masv_select[]"]').length;
        const maximumStudents = Number(readValue('so_luong_toi_da'));

        if (studentCount > maximumStudents) {
            showWorkflowError('Số học viên được chọn vượt quá mức tối đa đã cấu hình.');

            return false;
        }

        return true;
    }

    function clearStudentScheduleConflict() {
        form.querySelectorAll('[data-student-schedule-conflict], .class-setup-student-conflict-warning').forEach((el) => el.remove());
    }

    function showStudentScheduleConflict(message) {
        clearStudentScheduleConflict();

        const studentList = form.querySelector('#selected-sv-list');

        if (!studentList) {
            return;
        }

        const warning = document.createElement('div');
        warning.className = 'alert alert-warning class-setup-student-conflict-warning';
        warning.dataset.studentScheduleConflict = '1';
        warning.style.cssText = 'border-radius:10px;margin-bottom:12px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:12px 16px;display:flex;align-items:flex-start;gap:10px;font-size:13px;line-height:1.5;';
        warning.innerHTML = '<i class="fa fa-exclamation-triangle" style="margin-top:2px;color:#d97706;font-size:15px;flex-shrink:0;" aria-hidden="true"></i><div><strong style="display:block;margin-bottom:2px;color:#b45309;">Cảnh báo trùng lịch học viên:</strong> <span>' + message + '</span><div style="margin-top:4px;color:#78350f;font-size:12px;font-style:italic;"><i class="fa fa-info-circle"></i> Hệ thống vẫn cho phép lưu thay đổi lớp học với các học viên này.</div></div>';
        studentList.parentNode.insertBefore(warning, studentList);
    }

    function checkStudentScheduleConflicts() {
        if (!studentScheduleConflictUrl) {
            return;
        }

        const studentIds = Array.from(form.querySelectorAll('input[name="masv_select[]"]'))
            .map((input) => input.value)
            .filter(Boolean);
        const startDate = readValue('ngay_bat_dau');
        const endDate = readValue('ngay_ket_thuc');

        if (!studentIds.length || !startDate || !endDate) {
            clearStudentScheduleConflict();

            return;
        }

        studentScheduleConflictRequest?.abort();
        studentScheduleConflictRequest = new AbortController();
        const payload = new FormData(form);
        payload.append('start_date', startDate);
        payload.append('end_date', endDate);
        studentIds.forEach((studentId) => payload.append('student_ids[]', studentId));

        if (form.dataset.classId) {
            payload.append('exclude_class_id', form.dataset.classId);
        }

        fetch(studentScheduleConflictUrl, {
            method: 'POST',
            body: payload,
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]')?.value || '',
            },
            signal: studentScheduleConflictRequest.signal,
        })
            .then(async (response) => {
                const result = await response.json();

                if (response.ok) {
                    clearStudentScheduleConflict();

                    return;
                }

                const message = Object.values(result.errors || {}).flat().find(Boolean)
                    || result.message
                    || 'Học viên được chọn bị trùng lịch học.';
                showStudentScheduleConflict(message);
            })
            .catch((error) => {
                if (error.name !== 'AbortError') {
                    console.error('Student schedule conflict check failed:', error);
                }
            });
    }

    function queueStudentScheduleConflictCheck() {
        window.clearTimeout(studentScheduleConflictTimer);
        studentScheduleConflictTimer = window.setTimeout(checkStudentScheduleConflicts, 250);
    }

    function validateCurrentStep() {
        clearWorkflowError();

        const currentStep = stepKeys[currentStepIndex];
        const currentPanel = form.querySelector('[data-class-setup-step-panel="' + currentStep + '"]');
        const invalidField = currentPanel
            ? Array.from(currentPanel.querySelectorAll('input, select, textarea')).find((field) => {
                return !field.disabled && !field.checkValidity();
            })
            : null;

        if (invalidField) {
            showFieldValidation(invalidField);

            return false;
        }

        if (currentStep === basicInformationStep) {
            return validatePrograms() && validateDateRange();
        }

        if (currentStep === configurationStep) {
            return validateConfiguration();
        }

        if (currentStep === teachersStep) {
            return validateTeachers();
        }

        if (currentStep === studentsStep) {
            return validateStudents();
        }

        return true;
    }

    function showWorkflowError(message) {
        clearWorkflowError();

        const error = document.createElement('div');
        error.className = 'alert alert-danger class-setup-workflow-error';
        error.textContent = message;
        form.prepend(error);
        error.scrollIntoView({behavior: 'smooth', block: 'center'});
    }

    function showFieldValidation(field, customMessage = null, shouldFocus = true) {
        clearFieldValidation(field);

        const label = field.closest('.form-group')?.querySelector('label')?.textContent
            .replace('*', '')
            .trim();
        const message = customMessage || (field.validity.valueMissing && label
            ? 'Vui lòng nhập ' + label + '.'
            : field.validationMessage);
        const error = document.createElement('small');
        error.className = 'class-setup-validation-error';
        error.dataset.classSetupValidationFor = field.name || field.id;
        error.innerHTML = '<i class="fa fa-exclamation-circle" aria-hidden="true"></i><span>'
            + message + '</span>';
        field.setAttribute('aria-invalid', 'true');
        const container = field.closest('.form-group') || field.parentElement;

        if (container) {
            container.appendChild(error);
        }

        if (shouldFocus) {
            let section = field.closest('details');

            while (section) {
                section.open = true;
                section = section.parentElement.closest('details');
            }

            field.focus();
        }
    }

    function clearFieldValidation(field) {
        const fieldKey = field.name || field.id;

        form.querySelectorAll('[data-class-setup-validation-for]').forEach((error) => {
            if (error.dataset.classSetupValidationFor === fieldKey) {
                error.remove();
            }
        });
        field.removeAttribute('aria-invalid');
    }

    function clearWorkflowError() {
        const existingError = form.querySelector('.class-setup-workflow-error');

        if (existingError) {
            existingError.remove();
        }
    }

    function showStep(stepKey) {
        const stepIndex = stepKeys.indexOf(stepKey);

        if (stepIndex < 0) {
            return;
        }

        currentStepIndex = stepIndex;
        renderStep();
    }

    function dedupeMultiValueFields() {
        ['masv_select[]', 'gv_chinh_select[]', 'gv_phu_select[]', 'selected_programs[]'].forEach((fieldName) => {
            const seenValues = new Set();

            form.querySelectorAll('[name="' + fieldName + '"]').forEach((field) => {
                if (!seenValues.has(field.value)) {
                    seenValues.add(field.value);

                    return;
                }

                const row = field.closest('.selected-student-row, .gv-row, .class-program-option');

                if (row) {
                    row.remove();
                } else {
                    field.remove();
                }
            });
        });
    }

    function validateBeforeSubmit() {
        clearWorkflowError();
        dedupeMultiValueFields();

        if (sectionLayout && (!validatePrograms() || !validateDateRange() || !validateConfiguration()
            || !validateTeachers() || !validateStudents())) {
            return false;
        }

        const invalidField = Array.from(form.elements).find(
            (field) => !field.disabled && !field.checkValidity()
        );

        if (invalidField) {
            let parent = invalidField.parentElement;
            while (parent) {
                if (parent.tagName === 'DETAILS') {
                    parent.open = true;
                }
                parent = parent.parentElement;
            }

            const rootField = (invalidField.name || '').split(/[.[]/)[0];
            const stepKey = fieldSteps[rootField];

            if (stepKey) {
                showStep(stepKey);
            }

            showFieldValidation(invalidField);
            try {
                invalidField.focus();
            } catch (e) {}

            return false;
        }

        const checks = [
            [basicInformationStep, () => validatePrograms() && validateDateRange()],
            [configurationStep, validateConfiguration],
            [teachersStep, validateTeachers],
            [studentsStep, validateStudents],
        ];

        for (const [stepKey, validate] of checks) {
            if (!validate()) {
                showStep(stepKey);

                return false;
            }
        }

        return true;
    }

    function renderReview() {
        const review = form.querySelector('[data-class-setup-review]');

        if (!review) {
            return;
        }

        const course = form.querySelector('[name="khoa_hoc_id"]');
        const company = form.querySelector('[name="doanh_nghiep_id"]');
        const status = form.querySelector('[name="trang_thai"]');
        const visibility = form.querySelector('[name="visibility"]');
        const programs = Array.from(
            form.querySelectorAll('input[name="selected_programs[]"]')
        ).map((program) => {
            const label = program.closest('.class-program-option')
                ?.querySelector('.class-program-option-label');

            return label ? label.textContent.trim() : program.value;
        });
        const students = form.querySelectorAll('input[name="masv_select[]"]').length;
        const studentNames = Array.from(form.querySelectorAll('.selected-student-row input[name="masv_select[]"]')).map((input) => {
            const row = input.closest('.selected-student-row');
            if (!row) return input.value || '';

            const nameSpan = row.querySelector('.gv-row-name') || row.querySelector('div > span');
            if (nameSpan && nameSpan.textContent.trim()) {
                return nameSpan.textContent.trim();
            }

            const fullName = [row.dataset.studentHodem || '', row.dataset.studentTen || '']
                .filter(Boolean)
                .join(' ')
                .trim();
            const studentId = row.dataset.studentId || input.value || '';

            return [studentId, fullName].filter(Boolean).join(' - ');
        }).filter(Boolean);
        const studentSummaryText = studentNames.length > 0
            ? studentNames.length + ' học viên:\n' + studentNames.join('\n')
            : (students > 0 ? students + ' học viên' : 'Chưa chọn học viên');
        const teachers = form.querySelectorAll('input[name="gv_chinh_select[]"]').length;
        const getTeacherNames = (nameAttr) => {
            const rows = form.querySelectorAll('.gv-row input[name="' + nameAttr + '"]');
            const names = Array.from(rows).map((input) => {
                const row = input.closest('.gv-row');
                if (!row) return '';
                const span = row.querySelector('.gv-row-name') || row.querySelector('div > span') || row.querySelector('span');
                return span ? span.textContent.trim() : '';
            }).filter(Boolean);

            return names.length > 0 ? names.join(', ') : '';
        };

        const primaryTeacherNames = getTeacherNames('gv_chinh_select[]');
        const secondaryTeacherNames = getTeacherNames('gv_phu_select[]');
        const primaryTeacherText = primaryTeacherNames || (teachers > 0 ? teachers + ' giáo viên' : 'Chưa phân công');
        const secondaryTeacherText = secondaryTeacherNames || 'Không có';

        const selectedModes = Array.from(
            form.querySelectorAll('input[name="loai_hinh_hoc[]"]:checked')
        ).map((input) => input.value);
        const hasOnlineMode = selectedModes.some((mode) =>
            ['truc_tuyen', 'online', 'online_live', 'live'].includes(mode)
        );
        const onlinePlatformText = hasOnlineMode
            ? (checkedOptionLabels('room_type').join(', ') || 'Chưa cấu hình')
            : 'Không sử dụng';

        const groups = [
            ['Thông tin lớp', 'fa-info-circle', [
                ['Tên lớp', readValue('ten_lop')],
                ['Mã lớp', readValue('ma_lop')],
                ['Khóa học', selectedText(course)],
                ['Chương trình', programs.join(', ')],
                ['Công ty', selectedText(company) || 'Không gắn công ty'],
            ], false],
            ['Lịch học & vận hành', 'fa-calendar', [
                ['Thời gian', formatDateRange()],
                ['Hình thức học', checkedOptionLabels('loai_hinh_hoc[]').join(', ')],
                ['Nền tảng trực tuyến', onlinePlatformText],
                ['Trạng thái', selectedText(status)],
                ['Quyền truy cập', selectedText(visibility)],
                ['Số buổi HV nghỉ tối đa', readValue('so_buoi_hv_nghi_toi_da') !== '' ? readValue('so_buoi_hv_nghi_toi_da') + ' buổi' : '0 buổi'],
                ['Số buổi GV nghỉ tối đa', readValue('so_buoi_gv_nghi_toi_da') !== '' ? readValue('so_buoi_gv_nghi_toi_da') + ' buổi' : '0 buổi'],
            ], false],
            ['Thành phần lớp', 'fa-users', [
                ['Học viên', studentSummaryText],
                ['Giáo viên chính', primaryTeacherText],
                ['Giáo viên phụ', secondaryTeacherText],
                ['Mô tả', readValue('mo_ta')],
            ], true],
        ];

        review.replaceChildren();

        groups.forEach(([title, icon, values, isFullSection]) => {
            const section = document.createElement('section');
            const heading = document.createElement('h5');
            const headingIcon = document.createElement('i');
            const headingText = document.createElement('span');
            const fields = document.createElement('div');
            section.className = 'class-setup-review-section' + (isFullSection ? ' is-full-section' : '');
            heading.className = 'class-setup-review-section-title';
            headingIcon.className = 'fa ' + icon;
            headingIcon.setAttribute('aria-hidden', 'true');
            headingText.textContent = title;
            heading.append(headingIcon, headingText);
            fields.className = 'class-setup-review-section-fields';

            values.forEach(([label, value, isFullWidth]) => {
                const item = document.createElement('div');
                const term = document.createElement('span');
                const description = document.createElement('strong');
                item.className = 'class-setup-review-item' + (isFullWidth ? ' is-full-width' : '');
                term.className = 'class-setup-review-label';
                description.className = 'class-setup-review-value';
                term.textContent = label;
                description.textContent = value || 'Chưa nhập';
                item.append(term, description);
                fields.append(item);
            });

            section.append(heading, fields);
            review.append(section);
        });
    }

    function readValue(name) {
        const field = form.querySelector('[name="' + name + '"]');

        return field ? field.value.trim() : '';
    }

    function selectedText(select) {
        if (!select || !select.value) {
            return '';
        }

        return select.options[select.selectedIndex].text.trim();
    }

    function checkedOptionLabels(name) {
        return Array.from(
            form.querySelectorAll('input[name="' + name + '"]:checked')
        ).map((input) => {
            const label = input.closest('label');

            return label ? label.textContent.trim() : input.value;
        });
    }

    function formatDateRange() {
        const startDate = readValue('ngay_bat_dau');
        const endDate = readValue('ngay_ket_thuc');

        if (!startDate && !endDate) {
            return 'Chưa cấu hình';
        }

        return (startDate || '...') + ' đến ' + (endDate || '...');
    }

    nextButton.addEventListener('click', () => {
        if (currentStepIndex >= stepKeys.length - 1) {
            return;
        }

        if (!validateCurrentStep()) {
            return;
        }

        currentStepIndex += 1;
        renderStep();
    });

    backButton.addEventListener('click', () => {
        currentStepIndex = Math.max(0, currentStepIndex - 1);
        renderStep();
    });

    stepButtons.forEach((button, index) => {
        button.addEventListener('click', () => {
            if (index > currentStepIndex && !validateCurrentStep()) {
                return;
            }

            currentStepIndex = index;
            renderStep();
        });
    });

    submitButton.addEventListener('click', (event) => {
        if (!validateBeforeSubmit()) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);

    if (scheduleConflictConfirm) {
        scheduleConflictConfirm.addEventListener('click', async () => {
            const confirmed = await window.centerConfirmModal('classScheduleConflictConfirmModal');

            if (!confirmed || !scheduleConflictOverride) {
                return;
            }

            scheduleConflictOverride.value = '1';
            form.requestSubmit(submitButton);
        });
    }

    form.addEventListener('invalid', (event) => {
        const fieldName = event.target.name || '';
        const rootField = fieldName.split(/[.[]/)[0];
        const stepKey = fieldSteps[rootField];

        if (stepKey) {
            showStep(stepKey);
        }
    }, true);

    document.addEventListener('center-class-schedule-changed', () => {
        if (isRestoringDraft) {
            return;
        }

        resetScheduleConflictOverride({name: 'tt_schedule_layout'});
        markUnsavedChanges();
        saveDraft();
        queueStudentScheduleConflictCheck();
    });

    window.addEventListener('beforeunload', (event) => {
        if (!hasUnsavedChanges || isSubmitting) {
            return;
        }

        event.preventDefault();
        event.returnValue = '';
    });

    function markUnsavedChanges() {
        if (!isRestoringDraft) {
            hasUnsavedChanges = true;
        }
    }

    form.querySelectorAll('input, select, textarea').forEach((field) => {
        field.addEventListener('input', () => {
            markUnsavedChanges();
            resetScheduleConflictOverride(field);
            saveDraft();
            if (field.checkValidity()) {
                clearFieldValidation(field);
                clearResolvedServerErrors(field);
            }

            if ('ngay_bat_dau' === field.name || 'ngay_ket_thuc' === field.name) {
                updateClassDuration();
                clearDateRangeValidationWhenValid();
            }
        });
        field.addEventListener('change', () => {
            markUnsavedChanges();
            resetScheduleConflictOverride(field);
            saveDraft();
            if (field.checkValidity()) {
                clearFieldValidation(field);
                clearResolvedServerErrors(field);
            }

            if ('ngay_bat_dau' === field.name || 'ngay_ket_thuc' === field.name) {
                updateClassDuration();
                clearDateRangeValidationWhenValid();
            }

            const currentPanel = form.querySelector(
                '[data-class-setup-step-panel="' + stepKeys[currentStepIndex] + '"]'
            );

            if (currentPanel?.contains(field)) {
                validateCurrentStep();
            }

            if (['ngay_bat_dau', 'ngay_ket_thuc', 'room_type'].includes(field.name)
                || field.name.startsWith('tt_')) {
                queueStudentScheduleConflictCheck();
            }
        });

        if (window.jQuery && field.matches('select')) {
            window.jQuery(field).on('select2:select select2:clear', () => {
                saveDraft();
                if (field.checkValidity()) {
                    clearFieldValidation(field);
                    clearResolvedServerErrors(field);
                }
            });
        }
    });

    document.addEventListener('center-class-programs-changed', () => {
        if (stepKeys[currentStepIndex] === basicInformationStep) {
            validateCurrentStep();
        }
    });

    document.addEventListener('center-class-students-changed', queueStudentScheduleConflictCheck);

    function resetScheduleConflictOverride(field) {
        if (!scheduleConflictOverride || 'allow_schedule_conflicts' === field.name || form.dataset.setupMode === 'edit') {
            return;
        }

        const rootField = field.name.split(/[.[]/)[0];
        const conflictFields = [
            'ngay_bat_dau',
            'ngay_ket_thuc',
            'gv_chinh_select',
            'gv_phu_select',
            'masv_select',
            'room_type',
        ];
        const affectsSchedule = conflictFields.includes(rootField)
            || rootField.startsWith('of_')
            || rootField.startsWith('tt_');

        if (!affectsSchedule) {
            return;
        }

        scheduleConflictOverride.value = '0';
        delete serverErrors.schedule_conflict;

        if (scheduleConflictWarning) {
            scheduleConflictWarning.hidden = true;
        }
    }

    ['selected-gv-chinh-list', 'selected-gv-phu-list', 'selected-sv-list'].forEach((listId) => {
        const list = form.querySelector('#' + listId);

        if (list) {
            new MutationObserver(() => {
                resetScheduleConflictOverride({name: 'selected-sv-list' === listId
                    ? 'masv_select'
                    : 'gv_chinh_select'});
                saveDraft();

                if ('selected-sv-list' === listId) {
                    queueStudentScheduleConflictCheck();
                }
            }).observe(list, {childList: true, subtree: true});
        }
    });

    function clearDateRangeValidationWhenValid() {
        const startDateInput = form.querySelector('[name="ngay_bat_dau"]');
        const endDateInput = form.querySelector('[name="ngay_ket_thuc"]');
        const startDate = startDateInput?.value || '';
        const endDate = endDateInput?.value || '';

        if (!startDate || !endDate || endDate < startDate) {
            return;
        }

        clearFieldValidation(startDateInput);
        clearFieldValidation(endDateInput);
    }

    form.addEventListener('submit', (event) => {
        if (!sectionLayout && currentStepIndex < stepKeys.length - 1) {
            event.preventDefault();
            currentStepIndex += 1;
            renderStep();

            return;
        }

        if (!validateBeforeSubmit()) {
            event.preventDefault();

            return;
        }

        clearDraft();
        isSubmitting = true;

        if (backButton) backButton.disabled = true;
        if (nextButton) nextButton.disabled = true;
        if (submitButton) submitButton.disabled = true;
    });

    const draft = readDraft();
    restoreDraft(draft);
    window.setTimeout(() => restoreDraft(draft), 300);
    updateClassDuration();
    renderStep();
    window.setTimeout(focusFirstServerError, 0);
})();
