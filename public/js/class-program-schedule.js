(function () {
    'use strict';
    if (window.classProgramScheduleBound) return;

    window.classProgramScheduleBound = true;
    let activeScheduleRoot = null;
    let schedulePreviewDebounceTimer = null;

    function getScheduleRoot() {
        return activeScheduleRoot || document.querySelector('.class-program-schedule');
    }

    function showScheduleFeedback(root, message) {
        const feedback = root?.querySelector('[data-cps-feedback]');
        if (!feedback) return;

        feedback.textContent = message;
        feedback.hidden = false;
    }

    async function refreshSchedule(root, extraParams = null) {
        root = root || getScheduleRoot();
        if (!root || !root.dataset.classId) return;

        let url = '/admincp/center/lop-hoc/' + root.dataset.classId + '/program-schedule';
        if (extraParams && typeof extraParams === 'object') {
            const query = new URLSearchParams();
            Object.entries(extraParams).forEach(([key, value]) => {
                if (Array.isArray(value)) {
                    value.forEach((v) => query.append(key + '[]', v));
                } else if (value !== null && value !== undefined && value !== '') {
                    query.append(key, value);
                }
            });
            const qs = query.toString();
            if (qs) url += '?' + qs;
        }

        const response = await fetch(url, {
            headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!response.ok) throw new Error('Không thể cập nhật danh sách chương trình học.');

        const template = document.createElement('template');
        template.innerHTML = await response.text();
        const updated = template.content.querySelector('.class-program-schedule');

        if (!updated) throw new Error('Phản hồi cập nhật chương trình học không hợp lệ.');
        root.replaceWith(updated);
        activeScheduleRoot = updated;
    }

    function collectCurrentScheduleParams() {
        const form = document.querySelector('#editLopForm') || document.querySelector('[data-class-setup-form]');
        if (!form) return null;

        const startDate = form.querySelector('[name="ngay_bat_dau"]')?.value || '';
        const endDate = form.querySelector('[name="ngay_ket_thuc"]')?.value || '';
        const selectedDays = Array.from(form.querySelectorAll('input[name="tt_lich_thu[]"]:checked')).map(cb => cb.value);

        return {
            ngay_bat_dau: startDate,
            ngay_ket_thuc: endDate,
            tt_lich_thu: selectedDays,
        };
    }

    function triggerSchedulePreview() {
        clearTimeout(schedulePreviewDebounceTimer);
        schedulePreviewDebounceTimer = setTimeout(() => {
            const root = getScheduleRoot();
            if (!root) return;
            const params = collectCurrentScheduleParams();
            if (params) {
                refreshSchedule(root, params).catch(e => console.warn('Preview schedule update failed:', e));
            }
        }, 350);
    }

    function closeSharedSessionModal() {
        const modal = document.getElementById('createSessionModal');

        if (!modal) return;
        modal.classList.remove('class-student-modal-open');
        modal.setAttribute('aria-hidden', 'true');
        activeScheduleRoot = null;
        if (window.activeCurriculumTarget) window.activeCurriculumTarget = null;
    }

    function syncPlatformPills(form) {
        form.querySelectorAll('input[name="meeting_platform"]').forEach(function (radio) {
            const pill = radio.closest('.custom-radio-pill');
            if (pill) pill.classList.toggle('is-active', radio.checked);
        });
    }

    function validateSessionTime(form, sessionDate, startTime, endTime) {
        const now = new Date();
        const nowYear = now.getFullYear();
        const nowMonth = String(now.getMonth() + 1).padStart(2, '0');
        const nowDay = String(now.getDate()).padStart(2, '0');
        const todayStr = `${nowYear}-${nowMonth}-${nowDay}`;

        const nowHours = String(now.getHours()).padStart(2, '0');
        const nowMinutes = String(now.getMinutes()).padStart(2, '0');
        const nowTimeStr = `${nowHours}:${nowMinutes}`;

        if (!sessionDate) {
            return { valid: false, message: 'Vui lòng chọn ngày học.' };
        }

        if (sessionDate < todayStr) {
            return {
                valid: false,
                message: `Thời gian không hợp lệ: Không thể chọn ngày trong quá khứ (hôm nay là ${nowDay}/${nowMonth}/${nowYear}).`
            };
        }

        if (sessionDate === todayStr && startTime < nowTimeStr) {
            return {
                valid: false,
                message: `Thời gian không hợp lệ: Chỉ có thể thiết lập lịch từ thời điểm hiện tại (${nowTimeStr} ngày ${nowDay}/${nowMonth}) trở đi.`
            };
        }

        if (endTime <= startTime) {
            return {
                valid: false,
                message: 'Giờ kết thúc phải sau giờ bắt đầu.'
            };
        }

        return { valid: true };
    }

    async function checkConflictsOnFly(form) {
        const root = getScheduleRoot();
        const error = form.querySelector('.cps-shared-session-error');
        const conflictBox = form.querySelector('.teacher-conflict-feedback');
        const conflictMsg = conflictBox ? conflictBox.querySelector('.conflict-message') : null;

        const dateInput = form.querySelector('[name="session_date"]');
        const startInput = form.querySelector('[name="start_time"]');
        const endInput = form.querySelector('[name="end_time"]');
        const sessionDate = dateInput?.value || '';
        const startTime = (startInput?.value || '').slice(0, 5);
        const endTime = (endInput?.value || '').slice(0, 5);

        // 1. Validate time bounds
        const validation = validateSessionTime(form, sessionDate, startTime, endTime);
        if (!validation.valid) {
            if (error) error.textContent = validation.message;
            return false;
        } else if (error) {
            error.textContent = '';
        }

        // 2. Check overlap with other sessions displayed in the page
        if (root) {
            const isEdit = !form.querySelector('#create_session_method').disabled;
            const currentSessionId = isEdit ? form.action.split('/').pop() : null;

            const existingSessions = Array.from(root.querySelectorAll('[data-session-id]')).map(btn => ({
                id: btn.dataset.sessionId,
                date: btn.dataset.sessionDate,
                start: (btn.dataset.startTime || '').slice(0, 5),
                end: (btn.dataset.endTime || '').slice(0, 5),
            })).filter(s => s.id && s.id !== currentSessionId);

            const hasClassConflict = existingSessions.some(s => {
                if (s.date !== sessionDate) return false;
                return (startTime < s.end && endTime > s.start);
            });

            if (hasClassConflict) {
                if (conflictBox && conflictMsg) {
                    conflictMsg.textContent = `Cảnh báo: Thời gian bị trùng với một buổi trực tuyến khác của lớp vào ngày ${sessionDate}.`;
                    conflictBox.style.display = 'block';
                }
                return true;
            }
        }

        // 3. Teacher conflict check via API
        if (root && root.dataset.classId) {
            const emailGv = form.querySelector('[name="email_gv"]')?.value || '';
            const csrfToken = root.dataset.csrf || document.querySelector('meta[name="csrf-token"]')?.content;
            try {
                const res = await fetch(`/admincp/center/lop-hoc/${root.dataset.classId}/sessions/check-teacher-conflict`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        session_date: sessionDate,
                        start_time: startTime,
                        end_time: endTime,
                        email_gv: emailGv
                    })
                });
                const resData = await res.json();
                if (resData && resData.has_conflict) {
                    if (conflictBox && conflictMsg) {
                        conflictMsg.textContent = resData.message || 'Giảng viên bị trùng lịch.';
                        conflictBox.style.display = 'block';
                    }
                    return true;
                }
            } catch (err) {
                // Ignore API error during background check
            }
        }

        if (conflictBox) conflictBox.style.display = 'none';
        return false;
    }

    function openSharedSessionModal(root, button, mode) {
        if (mode === 'create' && typeof window.handleCurriculumAddLiveClick === 'function') {
            window.handleCurriculumAddLiveClick(button);
            return;
        }

        const modal = document.getElementById('createSessionModal');
        const form = document.getElementById('createSessionForm');
        if (!modal || !form) return;

        activeScheduleRoot = root;
        form.reset();
        const isEdit = mode === 'edit';
        const method = form.querySelector('#create_session_method');
        const title = form.querySelector('.js-session-form-title');
        const note = form.querySelector('.js-session-form-note');
        form.action = isEdit
            ? '/admincp/center/lop-hoc/' + root.dataset.classId + '/sessions/truc_tuyen/' + button.dataset.sessionId
            : form.dataset.storeAction;
        method.disabled = !isEdit;
        title.textContent = isEdit ? 'Sửa buổi học trực tuyến' : 'Thêm buổi học trực tuyến';
        note.textContent = isEdit
            ? 'Thay đổi được lưu ngay vào lịch học của lớp và không tạo bản chương trình riêng.'
            : 'Buổi trực tuyến này sẽ tự động gắn vào buổi học, thêm vào lịch lớp và được đánh dấu Phát sinh / Bù.';
        form.querySelector('[name="is_bu"]').value = isEdit
            ? (button.dataset.isExtra === '0' ? '0' : '1')
            : (button.dataset.isBu === '0' ? '0' : '1');
        form.querySelector('[name="noi_dung"]').value = isEdit ? button.dataset.sessionName || '' : (button.dataset.sessionTitle || '');
        form.querySelector('[name="meeting_url"]').value = isEdit ? button.dataset.meetingUrl || '' : '';

        // Determine sensible default date (not in past)
        const now = new Date();
        const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
        let targetDate = isEdit ? button.dataset.sessionDate : (button.dataset.sessionDate || button.dataset.date || todayStr);
        if (targetDate && targetDate < todayStr) {
            targetDate = todayStr;
        }
        form.querySelector('[name="session_date"]').value = targetDate || todayStr;

        // Default time from current time if today
        let defStart = isEdit ? button.dataset.startTime || '18:00' : '18:00';
        let defEnd = isEdit ? button.dataset.endTime || '19:30' : '19:30';
        if (targetDate === todayStr) {
            const nextHour = (now.getHours() + 1) % 24;
            const startHStr = String(nextHour).padStart(2, '0');
            const endHStr = String((nextHour + 1) % 24).padStart(2, '0');
            defStart = `${startHStr}:00`;
            defEnd = `${endHStr}:30`;
        }
        form.querySelector('[name="start_time"]').value = defStart;
        form.querySelector('[name="end_time"]').value = defEnd;

        const selectedClassPlatform = document.querySelector('input[name="room_type"]:checked');
        const defaultPlatform = selectedClassPlatform
            ? selectedClassPlatform.value
            : form.dataset.defaultMeetingPlatform || 'zoom';
        const platform = isEdit
            ? button.dataset.meetingPlatform || defaultPlatform
            : defaultPlatform;
        form.querySelectorAll('[name="meeting_platform"]').forEach(function (radio) {
            radio.checked = radio.value === platform;
        });

        const target = modal.querySelector('#create_session_target_badge');
        if (target) {
            const targetTitle = button.dataset.sessionTitle || '';
            target.style.display = targetTitle ? 'flex' : 'none';
            target.querySelector('.js-target-session-title').textContent = targetTitle;
        }

        const error = form.querySelector('.cps-shared-session-error');
        if (error) error.textContent = '';
        const conflictBox = form.querySelector('.teacher-conflict-feedback');
        if (conflictBox) conflictBox.style.display = 'none';

        syncPlatformPills(form);
        if (window.CenterFormDate) {
            window.CenterFormDate.init();
            if (window.CenterFormDate.sync) {
                window.CenterFormDate.sync(form.querySelector('[name="session_date"]'));
            }
        }
        modal.classList.add('class-student-modal-open');
        modal.setAttribute('aria-hidden', 'false');

        // Check conflicts initially
        checkConflictsOnFly(form);
    }

    async function submitSharedSessionForm(event) {
        event.preventDefault();
        const form = event.currentTarget;
        const error = form.querySelector('.cps-shared-session-error');
        const submit = form.querySelector('[type="submit"]');
        const start = form.querySelector('[name="start_time"]');
        const end = form.querySelector('[name="end_time"]');
        const dateInput = form.querySelector('[name="session_date"]');

        form.querySelectorAll('.is-invalid').forEach(function (field) { field.classList.remove('is-invalid'); });
        if (!form.reportValidity()) return;

        const sessionDate = dateInput ? dateInput.value : '';
        const startTime = (start?.value || '').slice(0, 5);
        const endTime = (end?.value || '').slice(0, 5);

        const validation = validateSessionTime(form, sessionDate, startTime, endTime);
        if (!validation.valid) {
            if (error) error.textContent = validation.message;
            if (validation.message.includes('kết thúc')) {
                end.classList.add('is-invalid');
                end.focus();
            } else {
                start.classList.add('is-invalid');
                start.focus();
            }
            return;
        }

        submit.disabled = true;
        if (error) error.textContent = '';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(Object.values(result.errors || {}).flat().join('\n') || result.message || 'Không thể lưu buổi học trực tuyến.');

            const root = activeScheduleRoot || getScheduleRoot();
            closeSharedSessionModal();
            if (root) await refreshSchedule(root);
        } catch (failure) {
            if (error) error.textContent = failure.message || 'Không thể kết nối máy chủ.';
        } finally {
            submit.disabled = false;
        }
    }

    const sharedSessionForm = document.getElementById('createSessionForm');
    if (sharedSessionForm && typeof window.submitClassSessionForm !== 'function') {
        sharedSessionForm.addEventListener('submit', submitSharedSessionForm);

        // Real-time conflict & time validation in session modal
        ['session_date', 'start_time', 'end_time'].forEach(fieldName => {
            const input = sharedSessionForm.querySelector(`[name="${fieldName}"]`);
            if (input) {
                input.addEventListener('change', () => checkConflictsOnFly(sharedSessionForm));
                input.addEventListener('input', () => checkConflictsOnFly(sharedSessionForm));
            }
        });
    }

    document.addEventListener('change', function (event) {
        const form = event.target.closest('#createSessionForm');
        if (form && event.target.matches('input[name="meeting_platform"]')) syncPlatformPills(form);
    });

    document.addEventListener('click', async function (event) {
        const closeButton = event.target.closest('[data-cps-session-close]');
        if (closeButton) {
            closeSharedSessionModal();
            return;
        }

        const button = event.target.closest('[data-cps-action]');
        if (!button) return;

        const root = button.closest('.class-program-schedule') || getScheduleRoot();
        const action = button.dataset.cpsAction;

        if (action === 'add-session') {
            openSharedSessionModal(root, button, 'create');
            return;
        }
        if (action === 'edit-session') {
            openSharedSessionModal(root, button, 'edit');
            return;
        }

        if (action === 'delete-session') {
            const sessionId = button.dataset.sessionId;
            if (!sessionId) {
                const message = 'Mục này chưa có buổi học trực tuyến nào để xóa.';
                if (window.toastr && typeof window.toastr.info === 'function') {
                    window.toastr.info(message);
                } else if (typeof window.alert === 'function') {
                    window.alert(message);
                }
                return;
            }

            const confirmed = typeof window.centerConfirmModal === 'function'
                ? await window.centerConfirmModal('programScheduleDeleteModal')
                : false;
            if (!confirmed) return;

            button.disabled = true;
            try {
                const csrfToken = root.dataset.csrf || document.querySelector('meta[name="csrf-token"]')?.content;
                const forceDelete = button.dataset.forceDelete === '1';
                const url = '/admincp/center/lop-hoc/' + root.dataset.classId + '/sessions/truc_tuyen/' + sessionId + (forceDelete ? '?force_delete=1' : '');

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        _method: 'DELETE',
                        force_delete: forceDelete ? 1 : 0
                    })
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Không thể xóa buổi học trực tuyến.');

                await refreshSchedule(root);
            } catch (err) {
                showScheduleFeedback(root, err.message || 'Không thể xóa buổi học trực tuyến.');
                button.disabled = false;
            }
        }
    });

    // Auto-update schedule when start date or recurring weekdays change in Section 1
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#editLopForm') || document.querySelector('[data-class-setup-form]');
        if (!form) return;

        form.querySelectorAll('[name="ngay_bat_dau"], [name="ngay_ket_thuc"], [name="tt_lich_thu[]"], [name^="tt_lich_thu_gio"]').forEach(el => {
            el.addEventListener('change', triggerSchedulePreview);
            el.addEventListener('input', triggerSchedulePreview);
        });
    });

    window.refreshProgramSchedule = refreshSchedule;
})();
