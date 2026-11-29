(function () {
    const button = document.querySelector('[data-refresh-teachers]');
    if (!button) return;
    const status = document.querySelector('[data-refresh-teachers-status]');
    button.addEventListener('click', async function () {
        if (button.disabled) return;
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        status.textContent = 'Đang tải…';
        try {
            const response = await fetch(window.location.href, {credentials: 'same-origin', cache: 'no-store'});
            if (!response.ok || response.redirected) throw new Error('Teacher refresh failed');
            const documentCopy = new DOMParser().parseFromString(await response.text(), 'text/html');
            const pickers = document.querySelectorAll('select[name="_gv_chinh_picker"], select[name="_gv_phu_picker"]');
            for (const select of pickers) {
                const source = documentCopy.getElementById(select.id);
                if (!source) throw new Error('Teacher picker unavailable');
                for (const option of source.options) {
                    if (!option.value) continue;
                    const existing = Array.from(select.options).find(item => item.value === option.value);
                    const isAlreadyAssigned = Boolean(document.getElementById('gv_row_' + option.value));
                    const target = existing || new Option(option.textContent, option.value);

                    target.textContent = option.textContent;
                    target.title = option.title || option.textContent;
                    if (option.dataset.keywords) {
                        target.dataset.keywords = option.dataset.keywords;
                    }
                    target.disabled = isAlreadyAssigned;

                    if (!existing) {
                        select.add(target);
                    }
                }
                if (window.CenterSearchableSelect) window.CenterSearchableSelect.sync(select);
            }
            status.textContent = 'Đã cập nhật danh sách';
        } catch (error) {
            status.textContent = 'Chưa tải được danh sách. Vui lòng thử lại.';
        } finally {
            button.disabled = false;
            button.removeAttribute('aria-busy');
        }
    });
})();

(function () {
    const form = document.querySelector('[data-class-setup-form]');

    if (!form) {
        return;
    }

    const panel = form.querySelector('[data-teacher-availability-panel]');
    const panelWrap = panel ? panel.closest('.teacher-availability-panel') : null;
    const endpoint = form.dataset.teacherAvailabilityUrl;
    let requestSequence = 0;
    let availabilityTimer = null;

    if (!panel || !endpoint) {
        return;
    }

    const escapeHtml = function (value) {
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    };

    const getTeacherIds = function () {
        return [...new Set(Array.from(form.querySelectorAll(
            'input[name="gv_chinh_select[]"], input[name="gv_phu_select[]"]'
        )).map(function (input) {
            return input.value;
        }))];
    };

    const render = function (teachers) {
        if (panelWrap) panelWrap.hidden = false;

        if (!teachers.length) {
            panel.innerHTML = '<div class="teacher-availability-empty">'
                + '<i class="fa fa-calendar-check-o" aria-hidden="true"></i>'
                + '<span>Chọn giảng viên ở trên để xem lịch đã được phân công trong khoảng thời gian của lớp này.</span>'
                + '</div>';

            return;
        }

        panel.innerHTML = teachers.map(function (teacher) {
            const schedules = teacher.schedules || [];
            const conflictCount = schedules.filter(function (schedule) { return schedule.is_conflict; }).length;
            const scheduleText = schedules.length
                ? schedules.map(function (schedule) {
                    const isOnline = schedule.learning_mode === 'truc_tuyen';
                    const modeLabel = isOnline ? 'Trực tuyến' : 'Trực tiếp';
                    const modeClass = isOnline ? 'is-online' : 'is-offline';
                    const dateParts = String(schedule.date || '').split('-');
                    const dateShort = dateParts.length === 3 ? dateParts[2] + '/' + dateParts[1] : schedule.date;

                    return '<li class="teacher-availability-slot' + (schedule.is_conflict ? ' is-conflict' : '') + '">'
                        + '<div class="teacher-availability-slot-date">'
                        + '<span class="teacher-availability-slot-day">' + escapeHtml(dateShort) + '</span>'
                        + '<span class="teacher-availability-slot-time">' + escapeHtml(schedule.start + '–' + schedule.end) + '</span>'
                        + '</div>'
                        + '<div class="teacher-availability-slot-info">'
                        + '<span class="teacher-availability-mode-badge ' + modeClass + '">' + escapeHtml(modeLabel) + '</span>'
                        + '<span class="teacher-availability-slot-class">' + escapeHtml(schedule.class_name) + '</span>'
                        + (schedule.is_conflict
                            ? '<span class="teacher-availability-conflict"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Trùng lịch lớp đang cấu hình</span>'
                            : '')
                        + '</div>'
                        + '</li>';
                }).join('')
                : '<li class="teacher-availability-none"><i class="fa fa-check-circle" aria-hidden="true"></i> Chưa có lịch được phân công trong khoảng thời gian này.</li>';

            return '<div class="teacher-availability-item' + (conflictCount ? ' has-conflict' : '') + '">'
                + '<div class="teacher-availability-head">'
                + '<span class="teacher-availability-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>'
                + '<div class="teacher-availability-who">'
                + '<strong class="teacher-availability-name">' + escapeHtml(teacher.name) + '</strong>'
                + '<span class="teacher-availability-email">' + escapeHtml(teacher.email) + '</span>'
                + '</div>'
                + (conflictCount
                    ? '<span class="teacher-availability-flag"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Trùng ' + conflictCount + ' buổi</span>'
                    : '<span class="teacher-availability-flag is-ok"><i class="fa fa-check" aria-hidden="true"></i> Không trùng lịch</span>')
                + '</div>'
                + '<ul class="teacher-availability-schedules">' + scheduleText + '</ul>'
                + '</div>';
        }).join('');
    };

    const loadAvailability = function () {
        const teacherIds = getTeacherIds();
        const startDate = form.querySelector('[name="ngay_bat_dau"]')?.value || '';
        const endDate = form.querySelector('[name="ngay_ket_thuc"]')?.value || '';

        if (!teacherIds.length || !startDate || !endDate) {
            render([]);

            return;
        }

        const sequence = ++requestSequence;
        const token = form.querySelector('input[name="_token"]')?.value || '';

        if (panelWrap) panelWrap.hidden = false;
        panel.innerHTML = '<div class="teacher-availability-empty"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang tải lịch phân công...</span></div>';

        const requestData = new FormData(form);

        requestData.delete('_method');
        requestData.set('start_date', startDate);
        requestData.set('end_date', endDate);
        requestData.set('exclude_class_id', form.dataset.classId || '');
        requestData.delete('teacher_ids[]');
        teacherIds.forEach(function (teacherId) {
            requestData.append('teacher_ids[]', teacherId);
        });

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: requestData
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('availability request failed');
            }

            return response.json();
        }).then(function (payload) {
            if (sequence === requestSequence) {
                render(payload.teachers || []);
            }
        }).catch(function () {
            if (sequence === requestSequence) {
                panel.innerHTML = '<div class="teacher-availability-empty is-error"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i><span>Không thể tải lịch phân công. Hệ thống vẫn sẽ kiểm tra lại khi lưu.</span></div>';
            }
        });
    };

    const scheduleAvailabilityLoad = function () {
        clearTimeout(availabilityTimer);
        availabilityTimer = setTimeout(loadAvailability, 200);
    };

    const observer = new MutationObserver(scheduleAvailabilityLoad);

    observer.observe(form.querySelector('#selected-gv-chinh-list') || form, {
        childList: true,
        subtree: true
    });
    observer.observe(form.querySelector('#selected-gv-phu-list') || form, {
        childList: true,
        subtree: true
    });
    form.addEventListener('change', function (event) {
        if (event.target.matches(
            '[name="ngay_bat_dau"], [name="ngay_ket_thuc"], [name="loai_hinh_hoc[]"], '
            + '[name^="of_"], [name^="tt_"]'
        )) {
            scheduleAvailabilityLoad();
        }
    });

    document.addEventListener('center-class-schedule-changed', function () {
        scheduleAvailabilityLoad();
    });

    loadAvailability();
})();
