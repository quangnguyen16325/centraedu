(function () {
    'use strict';

    const container = document.getElementById('student-assignment');

    if (!container) {
        return;
    }

    const list = document.getElementById('selected-sv-list');
    const count = document.getElementById('selected-student-count');
    const countDisplays = container.querySelectorAll('[data-selected-student-count]');
    const maximum = document.getElementById('selected-student-maximum');
    const maximumDisplays = container.querySelectorAll('[data-selected-student-maximum]');
    const browserPanel = container.querySelector('[data-student-browser-panel]');
    const selectedPanel = container.querySelector('[data-selected-student-panel]');
    const browserResults = document.getElementById('student-browser-results');
    const browserMessage = document.getElementById('student-browser-message');
    const browserLoadMore = document.getElementById('student-browser-load-more');
    const browserSearch = document.getElementById('student-browser-search');
    const browserTabs = container.querySelectorAll('[data-student-tab]');
    const periodButtons = container.querySelectorAll('[data-student-period]');
    const assignmentError = document.getElementById('student-assignment-error');
    const importFile = document.getElementById('import-sv-file');
    const importError = document.getElementById('import-sv-error');
    const importSummary = document.getElementById('import-sv-summary');
    const importPreview = document.getElementById('import-sv-preview');
    const importBody = document.getElementById('import-sv-tbody');
    const importConfirm = document.getElementById('import-sv-confirm');
    const importModal = document.getElementById('importSvModal');
    const importLoading = document.getElementById('import-sv-loading');
    const quickStudentModal = document.getElementById('quickAddSvModal');
    if (importModal && importModal.parentNode !== document.body) {
        document.body.appendChild(importModal);
    }
    if (quickStudentModal && quickStudentModal.parentNode !== document.body) {
        document.body.appendChild(quickStudentModal);
    }
    const quickStudentError = document.getElementById('quick-student-error');
    const quickStudentSubmit = document.getElementById('quick-student-submit');
    const quickStudentFields = {
        masv: document.getElementById('quick-student-masv'),
        ho_ten: document.getElementById('quick-student-name'),
        email: document.getElementById('quick-student-email'),
        sdt_zalo_line: document.getElementById('quick-student-phone'),
        password: document.getElementById('quick-student-password'),
        password_confirmation: document.getElementById('quick-student-password-confirmation'),
    };
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfInput = document.querySelector('input[name="_token"]');
    const csrfToken = csrfMeta
        ? csrfMeta.getAttribute('content')
        : (csrfInput ? csrfInput.value : '');
    let previewStudents = [];
    const initialActiveTab = container.querySelector('.student-browser-tab.is-active')?.dataset?.studentTab || 'all';
    let activeStudentTab = initialActiveTab;
    let activeStudentPeriod = 'all';
    let browserOffset = 0;
    let browserRequestSequence = 0;
    let browserSearchTimer = null;
    let importRequestController = null;
    let importToastTimer = null;

    function selectedRows() {
        return Array.from(list.querySelectorAll('.selected-student-row'));
    }

    function selectedStudentIds() {
        return selectedRows().map(row => row.dataset.studentId);
    }

    function updateCount() {
        const selectedCount = selectedRows().length;

        count.textContent = selectedCount;
        countDisplays.forEach(display => {
            display.textContent = selectedCount;
        });
        const maximumCount = document.getElementById('cfg_sv_max').value || '0';

        maximum.textContent = maximumCount;
        maximumDisplays.forEach(display => {
            display.textContent = maximumCount;
        });
    }

    function showAssignmentError(message) {
        assignmentError.textContent = message;
        assignmentError.style.display = 'block';
    }

    function clearAssignmentError() {
        assignmentError.textContent = '';
        assignmentError.style.display = 'none';
    }

    function canAdd(studentIds) {
        const uniqueNewIds = studentIds.filter(studentId => !selectedStudentIds().includes(studentId));
        const maximumStudents = Number.parseInt(document.getElementById('cfg_sv_max').value, 10) || 0;

        if (maximumStudents > 0 && selectedRows().length + uniqueNewIds.length > maximumStudents) {
            showAssignmentError('Danh sách học viên vượt quá sĩ số tối đa đã cấu hình.');

            return false;
        }

        clearAssignmentError();

        return true;
    }

    function escapeHtml(value) {
        const text = document.createElement('span');

        text.textContent = value || '';

        return text.innerHTML;
    }

    function updateEmptyPlaceholder() {
        const placeholder = document.querySelector('[data-student-list-empty]');

        if (placeholder) {
            placeholder.hidden = selectedRows().length > 0;
        }
    }

    function addStudent(student) {
        if (document.getElementById('sv_row_' + student.masv)) {
            return;
        }

        const fullName = ((student.hodem || '') + ' ' + (student.ten || '')).trim();
        const row = document.createElement('div');
        const input = document.createElement('input');
        const avatar = document.createElement('span');
        const avatarIcon = document.createElement('i');
        const body = document.createElement('div');
        const name = document.createElement('span');
        const removeButton = document.createElement('button');
        const removeIcon = document.createElement('i');

        row.id = 'sv_row_' + student.masv;
        row.className = 'selected-student-row';
        row.dataset.studentId = student.masv;
        row.dataset.studentHodem = student.hodem || '';
        row.dataset.studentTen = student.ten || '';
        row.dataset.studentEmail = student.email || '';
        input.type = 'hidden';
        input.name = 'masv_select[]';
        input.value = student.masv;
        avatar.className = 'gv-row-avatar';
        avatarIcon.className = 'fa fa-user';
        avatarIcon.setAttribute('aria-hidden', 'true');
        avatar.appendChild(avatarIcon);
        body.className = 'gv-row-body';
        name.className = 'gv-row-name';
        name.textContent = student.masv + (fullName ? ' - ' + fullName : '');
        body.appendChild(name);

        const badge = document.createElement('span');
        badge.className = 'gv-row-badge gv-row-badge-primary';
        badge.textContent = 'Đã chọn';
        body.appendChild(badge);

        if (student.email) {
            const email = document.createElement('span');
            email.className = 'selected-student-email';
            email.textContent = student.email;
            body.appendChild(email);
        }

        removeButton.type = 'button';
        removeButton.className = 'gv-row-remove remove-student';
        removeButton.dataset.studentId = student.masv;
        removeButton.setAttribute('aria-label', 'Bỏ học viên này');
        removeIcon.className = 'fa fa-times';
        removeIcon.setAttribute('aria-hidden', 'true');
        removeButton.appendChild(removeIcon);
        row.appendChild(input);
        row.appendChild(avatar);
        row.appendChild(body);
        row.appendChild(removeButton);
        list.appendChild(row);
        updateCount();
        updateEmptyPlaceholder();
        syncAvailableSelection();
        document.dispatchEvent(new CustomEvent('center-class-students-changed'));
    }

    function resetQuickStudent() {
        Object.values(quickStudentFields).forEach(field => {
            field.value = '';
            field.classList.remove('is-invalid');
        });
        quickStudentModal.querySelectorAll('[data-quick-student-error]').forEach(error => {
            error.textContent = '';
            error.style.display = 'none';
        });
        quickStudentError.textContent = '';
        quickStudentError.style.display = 'none';
        quickStudentSubmit.disabled = false;
        quickStudentSubmit.innerHTML = '<i class="fa fa-user-plus"></i> Tạo và chọn học viên';
    }

    function showQuickStudentErrors(errors, fallbackMessage) {
        let hasFieldError = false;

        Object.entries(errors || {}).forEach(([fieldName, messages]) => {
            const field = quickStudentFields[fieldName];
            const error = quickStudentModal.querySelector('[data-quick-student-error="' + fieldName + '"]');

            if (!field || !error) {
                return;
            }

            field.classList.add('is-invalid');
            error.textContent = Array.isArray(messages) ? messages[0] : messages;
            error.style.display = 'block';
            hasFieldError = true;
        });

        if (!hasFieldError) {
            quickStudentError.textContent = fallbackMessage || 'Không thể tạo học viên. Vui lòng thử lại.';
            quickStudentError.style.display = 'block';
        }
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        if (window.jQuery && typeof window.jQuery(modal).modal === 'function') {
            try {
                window.jQuery(modal).modal('hide');
            } catch (e) {
            }
        }

        const dismissButton = modal.querySelector('[data-dismiss="modal"]');

        if (dismissButton) {
            dismissButton.click();
        }

        modal.classList.remove('in', 'show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
        document.body.classList.remove('modal-open');
    }

    function showImportToast(message, type) {
        const toastType = type || 'success';

        if (window.toastr && 'function' === typeof window.toastr[toastType]) {
            window.toastr[toastType](message);

            return;
        }

        const toastRegion = document.querySelector('[data-student-import-toast-region]');

        if (!toastRegion) {
            return;
        }

        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
        };
        const toast = document.createElement('div');

        toast.className = 'class-schedule-toast is-' + toastType;
        toast.innerHTML = '<i class="fa ' + icons[toastType] + '" aria-hidden="true"></i><span></span>';
        toast.querySelector('span').textContent = message;
        toastRegion.innerHTML = '';
        toastRegion.appendChild(toast);
        clearTimeout(importToastTimer);
        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });
        importToastTimer = window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                if (toast.parentNode === toastRegion) {
                    toast.remove();
                }
            }, 180);
        }, 3600);
    }

    function setImportLoading(isLoading) {
        const fileRoot = importFile.closest('[data-center-form-file]');

        importLoading.hidden = !isLoading;
        importModal.querySelector('.modal-content').setAttribute('aria-busy', isLoading ? 'true' : 'false');
        importModal.querySelectorAll('[data-dismiss="modal"]').forEach(button => {
            button.disabled = isLoading;
        });
        importFile.disabled = isLoading;

        if (fileRoot) {
            fileRoot.classList.toggle('is-disabled', isLoading);
        }
    }

    function createQuickStudent() {
        if (!canAdd(['__quick_student__'])) {
            closeModal(quickStudentModal);

            return;
        }

        quickStudentModal.querySelectorAll('[data-quick-student-error]').forEach(error => {
            error.textContent = '';
            error.style.display = 'none';
        });
        Object.values(quickStudentFields).forEach(field => field.classList.remove('is-invalid'));
        quickStudentError.style.display = 'none';
        quickStudentSubmit.disabled = true;
        quickStudentSubmit.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo...';

        const formData = new FormData();

        Object.entries(quickStudentFields).forEach(([fieldName, field]) => {
            formData.append(fieldName, field.value);
        });

        fetch(container.dataset.studentQuickCreateUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        })
            .then(async response => {
                const responseText = await response.text();
                let payload = {};

                try {
                    payload = responseText ? JSON.parse(responseText) : {};
                } catch (error) {
                    payload = {};
                }

                if (!response.ok) {
                    const error = new Error(payload.message || 'Không thể tạo học viên.');
                    error.validationErrors = payload.errors || {};
                    throw error;
                }

                return payload;
            })
            .then(payload => {
                addStudent(payload.student);
                closeModal(quickStudentModal);

                if ('selected' !== activeStudentTab) {
                    loadBrowserStudents(true);
                }
            })
            .catch(error => {
                showQuickStudentErrors(error.validationErrors, error.message);
                quickStudentSubmit.disabled = false;
                quickStudentSubmit.innerHTML = '<i class="fa fa-user-plus"></i> Tạo và chọn học viên';
            });
    }

    function resetImport() {
        if (importRequestController) {
            importRequestController.abort();
            importRequestController = null;
        }

        setImportLoading(false);
        importFile.value = '';
        const fileRoot = importFile.closest('[data-center-form-file]');

        if (fileRoot && window.CenterFormFile) {
            window.CenterFormFile.setFileLabel(fileRoot, fileRoot.dataset.emptyLabel, false);
        }

        importError.style.display = 'none';
        importSummary.style.display = 'none';
        importPreview.style.display = 'none';
        importBody.innerHTML = '';
        importConfirm.disabled = true;
        previewStudents = [];
    }

    function selectStudent(student) {
        const studentId = student.id || student.masv;

        if (!studentId || !canAdd([studentId])) {
            return;
        }

        addStudent({
            masv: studentId,
            hodem: student.hodem,
            ten: student.ten,
            email: student.email,
        });
    }

    const browserStudentsById = new Map();

    function syncAvailableSelection() {
        const selectedIds = selectedStudentIds();

        browserResults.querySelectorAll('[data-student-browser-id]').forEach(row => {
            if (selectedIds.includes(row.dataset.studentBrowserId)) {
                browserStudentsById.delete(row.dataset.studentBrowserId);
                row.remove();
            }
        });
    }

    function renderBrowserStudents(students, append) {
        if (!append) {
            browserResults.innerHTML = '';
            browserStudentsById.clear();
        }

        students.forEach(student => {
            const fullName = ((student.hodem || '') + ' ' + (student.ten || '')).trim();
            const contact = [student.email, student.phone].filter(Boolean).map(escapeHtml).join('<br>');
            const row = document.createElement('div');

            browserStudentsById.set(student.masv, student);
            row.className = 'student-browser-row';
            row.dataset.studentBrowserId = student.masv;
            row.setAttribute('role', 'row');
            row.innerHTML = '<span class="student-browser-identity" role="cell">'
                + '<strong>' + escapeHtml(student.masv) + '</strong>'
                + '<span>' + escapeHtml(fullName || 'Chưa cập nhật tên') + '</span>'
                + '</span>'
                + '<span class="student-browser-contact" role="cell">' + (contact || '—') + '</span>'
                + '<span class="student-browser-date" role="cell">' + escapeHtml(student.registered_at || '—') + '</span>'
                + '<span class="student-browser-action" role="cell"><button type="button" data-select-student="'
                + escapeHtml(student.masv) + '">Chọn</button></span>';
            browserResults.appendChild(row);
        });

        syncAvailableSelection();
    }

    function loadBrowserStudents(reset) {
        const sequence = ++browserRequestSequence;
        const params = new URLSearchParams({
            scope: activeStudentTab,
            period: activeStudentPeriod,
            offset: reset ? '0' : String(browserOffset),
            limit: '20',
        });
        const query = browserSearch.value.trim();

        if (query) {
            params.set('q', query);
        }

        selectedStudentIds().forEach(studentId => {
            params.append('exclude_ids[]', studentId);
        });

        if (reset) {
            browserOffset = 0;
            browserResults.innerHTML = '';
        }

        browserMessage.textContent = 'Đang tải danh sách học viên...';
        browserMessage.hidden = false;
        browserLoadMore.hidden = true;

        fetch(container.dataset.studentBrowserUrl + '?' + params.toString(), {
            headers: {'Accept': 'application/json'},
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('student browser failed');
                }

                return response.json();
            })
            .then(payload => {
                if (sequence !== browserRequestSequence) {
                    return;
                }

                const students = payload.results || [];

                renderBrowserStudents(students, !reset);
                browserOffset = Number(payload.next_offset || browserOffset + students.length);
                browserMessage.textContent = browserResults.children.length
                    ? ''
                    : 'Không tìm thấy học viên phù hợp.';
                browserMessage.hidden = browserResults.children.length > 0;
                browserLoadMore.hidden = !payload.has_more;
            })
            .catch(() => {
                if (sequence !== browserRequestSequence) {
                    return;
                }

                browserMessage.textContent = 'Không thể tải danh sách học viên. Vui lòng thử lại.';
                browserMessage.hidden = false;
            });
    }

    function switchStudentTab(tabName) {
        activeStudentTab = tabName;
        browserTabs.forEach(tab => {
            const isActive = tab.dataset.studentTab === tabName;

            tab.classList.toggle('is-active', isActive);
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        browserPanel.hidden = 'selected' === tabName;
        selectedPanel.hidden = 'selected' !== tabName;

        if ('selected' !== tabName) {
            loadBrowserStudents(true);
        }
    }

    browserTabs.forEach(tab => {
        tab.addEventListener('click', () => switchStudentTab(tab.dataset.studentTab));
    });
    periodButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeStudentPeriod = button.dataset.studentPeriod;
            periodButtons.forEach(period => period.classList.toggle('is-active', period === button));
            loadBrowserStudents(true);
        });
    });
    browserSearch.addEventListener('input', () => {
        clearTimeout(browserSearchTimer);
        browserSearchTimer = setTimeout(() => loadBrowserStudents(true), 300);
    });
    browserLoadMore.addEventListener('click', () => loadBrowserStudents(false));
    browserResults.addEventListener('click', event => {
        const button = event.target.closest('[data-select-student]');

        if (!button || button.disabled) {
            return;
        }

        const student = browserStudentsById.get(button.dataset.selectStudent);

        if (student) {
            selectStudent(student);
            loadBrowserStudents(true);
        }
    });

    list.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-student');

        if (!button) {
            return;
        }

        const row = document.getElementById('sv_row_' + button.dataset.studentId);

        if (row) {
            row.remove();
            updateCount();
            clearAssignmentError();
            updateEmptyPlaceholder();
            syncAvailableSelection();
            document.dispatchEvent(new CustomEvent('center-class-students-changed'));

            if ('selected' !== activeStudentTab) {
                loadBrowserStudents(true);
            }
        }
    });

    importFile.addEventListener('change', async function () {
        const file = importFile.files[0];

        if (!file) {
            resetImport();

            return;
        }

        const formData = new FormData();
        formData.append('student_file', file);
        importError.style.display = 'none';
        importSummary.style.display = 'none';
        importPreview.style.display = 'none';
        importBody.innerHTML = '';
        importConfirm.disabled = true;
        previewStudents = [];
        importRequestController = new AbortController();
        setImportLoading(true);

        try {
            const startedAt = Date.now();
            const response = await fetch(container.dataset.importPreviewUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
                signal: importRequestController.signal,
            });
            const responseText = await response.text();
            let data = {};

            try {
                data = responseText ? JSON.parse(responseText) : {};
            } catch (error) {
                data = {};
            }

            const remainingLoadingTime = Math.max(0, 450 - (Date.now() - startedAt));

            if (remainingLoadingTime) {
                await new Promise(resolve => window.setTimeout(resolve, remainingLoadingTime));
            }

            if (!response.ok) {
                throw new Error(Object.values(data.errors || {}).flat().join(', ') || 'Không thể đọc file import.');
            }

            previewStudents = data.students || [];
            importBody.innerHTML = previewStudents.map(student => '<tr>'
                + '<td>' + escapeHtml(student.masv) + '</td>'
                + '<td>' + escapeHtml(((student.hodem || '') + ' ' + (student.ten || '')).trim()) + '</td>'
                + '<td>' + escapeHtml(student.email) + '</td>'
                + '</tr>').join('');
            importPreview.style.display = previewStudents.length ? 'block' : 'none';

            if (data.has_errors) {
                importError.innerHTML = (data.errors || []).map(error => 'Dòng ' + error.row + ': '
                    + escapeHtml(error.student_id || '(trống)') + ' - '
                    + escapeHtml(error.message)).join('<br>');
                importError.style.display = 'block';
            }

            const duplicateCount = (data.duplicates || []).length;
            const duplicateMessage = duplicateCount
                ? ', ' + duplicateCount + ' dòng trùng đã được gộp'
                : '';
            const validCount = Number(data.valid_count || previewStudents.length);

            importSummary.textContent = validCount + ' học viên hợp lệ' + duplicateMessage;
            importSummary.style.display = 'block';
            importConfirm.disabled = data.has_errors || !previewStudents.length;

            if (data.has_errors) {
                showImportToast('File có dữ liệu chưa hợp lệ. Vui lòng kiểm tra các dòng được báo lỗi.', 'error');
            } else {
                showImportToast('Đã tải và đọc file thành công: ' + validCount + ' học viên hợp lệ.', 'success');
            }
        } catch (error) {
            if ('AbortError' === error.name) {
                return;
            }

            previewStudents = [];
            importError.textContent = error.message || 'Không thể tải và đọc file học viên.';
            importError.style.display = 'block';
            importPreview.style.display = 'none';
            importConfirm.disabled = true;
            showImportToast('Tải file thất bại: ' + importError.textContent, 'error');
        } finally {
            importRequestController = null;
            setImportLoading(false);
        }
    });

    importConfirm.addEventListener('click', function () {
        const studentIds = previewStudents.map(student => student.masv);

        if (!canAdd(studentIds)) {
            closeModal(importModal);

            return;
        }

        previewStudents.forEach(addStudent);
        closeModal(importModal);

        if ('selected' !== activeStudentTab) {
            loadBrowserStudents(true);
        }
    });

    quickStudentSubmit.addEventListener('click', createQuickStudent);
    const quickAddButton = document.getElementById('btn-quick-add-sv') || container.querySelector('[data-target="#quickAddSvModal"]');
    if (quickAddButton) {
        quickAddButton.addEventListener('click', function (e) {
            e.preventDefault();
            resetQuickStudent();
            if (window.jQuery && typeof window.jQuery(quickStudentModal).modal === 'function') {
                window.jQuery(quickStudentModal).modal('show');
            } else {
                quickStudentModal.classList.add('in', 'show');
                quickStudentModal.style.display = 'block';
                quickStudentModal.setAttribute('aria-hidden', 'false');
            }
            setTimeout(() => {
                if (quickStudentFields.masv) {
                    quickStudentFields.masv.focus();
                }
            }, 180);
        });
    }
    const importButton = document.getElementById('btn-import-sv') || container.querySelector('[data-target="#importSvModal"]');
    if (importButton && importModal) {
        importButton.addEventListener('click', function (e) {
            e.preventDefault();
            resetImport();
            if (window.jQuery && typeof window.jQuery(importModal).modal === 'function') {
                window.jQuery(importModal).modal('show');
            } else {
                importModal.classList.add('in', 'show');
                importModal.style.display = 'block';
                importModal.setAttribute('aria-hidden', 'false');
            }
        });
    }
    quickStudentModal.querySelectorAll('[data-dismiss="modal"]').forEach(button => {
        button.addEventListener('click', resetQuickStudent);
    });
    importModal.querySelectorAll('[data-dismiss="modal"]').forEach(button => {
        button.addEventListener('click', resetImport);
    });
    document.addEventListener('center-class-restore-student', function (event) {
        addStudent(event.detail);
    });
    document.getElementById('cfg_sv_max').addEventListener('change', updateCount);
    updateCount();
    if (activeStudentTab === 'selected') {
        switchStudentTab('selected');
    } else {
        loadBrowserStudents(true);
    }
}());
