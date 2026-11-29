(function () {
    const page = document.querySelector('.recording-page');

    if (!page) {
        return;
    }

    const playerModal = document.getElementById('recording-player-modal');

    if (playerModal) {
        const video = playerModal.querySelector('video');
        const title = playerModal.querySelector('#recording-player-title');
        const status = playerModal.querySelector('.recording-player-status');
        const fallback = playerModal.querySelector('[data-recording-player-fallback]');
        const closeButton = playerModal.querySelector('.recording-player-close');
        const defaultStatus = 'Phím ←/→ tua 5 giây, J/L tua 10 giây.';
        let trigger = null;

        const formatTime = seconds => {
            const safeSeconds = Math.max(0, Math.floor(seconds));
            const hours = Math.floor(safeSeconds / 3600);
            const minutes = Math.floor((safeSeconds % 3600) / 60);
            const remainingSeconds = safeSeconds % 60;
            const time = [minutes, remainingSeconds]
                .map(value => String(value).padStart(2, '0'))
                .join(':');

            return hours > 0 ? `${hours}:${time}` : time;
        };

        const seek = seconds => {
            if (!Number.isFinite(video.currentTime)) {
                return;
            }

            const maximum = Number.isFinite(video.duration) ? video.duration : Infinity;
            const target = Math.min(maximum, Math.max(0, video.currentTime + seconds));
            video.currentTime = target;
            status.textContent = `${seconds > 0 ? 'Đã tua tới' : 'Đã tua lùi'} ${Math.abs(seconds)} giây · ${formatTime(target)}`;
        };

        const closePlayer = () => {
            video.pause();
            video.removeAttribute('src');
            video.load();
            playerModal.classList.remove('is-visible');
            playerModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('recording-player-open');
            trigger?.focus();
            trigger = null;
        };

        const openPlayer = link => {
            trigger = link;
            title.textContent = link.dataset.recordingTitle || 'Xem lại buổi học';
            fallback.href = link.href;
            status.textContent = defaultStatus;
            video.src = link.href;
            playerModal.classList.add('is-visible');
            playerModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('recording-player-open');
            closeButton.focus();
            video.play().catch(() => {});
        };

        page.addEventListener('click', event => {
            const link = event.target.closest('[data-recording-player]');

            if (link && !event.ctrlKey && !event.metaKey && !event.shiftKey && event.button === 0) {
                event.preventDefault();
                openPlayer(link);
            }
        });

        playerModal.querySelectorAll('[data-recording-player-close]').forEach(button => {
            button.addEventListener('click', closePlayer);
        });
        playerModal.querySelectorAll('[data-recording-seek]').forEach(button => {
            button.addEventListener('click', () => seek(Number(button.dataset.recordingSeek)));
        });
        video.addEventListener('error', () => {
            status.textContent = 'Không thể phát bản ghi tại đây. Vui lòng mở trong tab mới.';
        });
        playerModal.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                closePlayer();
                return;
            }

            if (event.key === 'ArrowLeft' || event.key.toLowerCase() === 'j') {
                event.preventDefault();
                seek(event.key === 'ArrowLeft' ? -5 : -10);
            }

            if (event.key === 'ArrowRight' || event.key.toLowerCase() === 'l') {
                event.preventDefault();
                seek(event.key === 'ArrowRight' ? 5 : 10);
            }
        });
    }

    const form = page.querySelector('#recording-filter');
    const results = page.querySelector('#recording-results');
    const stats = page.querySelector('#recording-stats:not([data-recording-static-stats])');
    const error = page.querySelector('#recording-error');

    const updateScrollHints = () => {
        page.querySelectorAll('.recording-table-wrap').forEach(wrapper => {
            const hint = wrapper.previousElementSibling;

            if (hint?.classList.contains('recording-scroll-hint')) {
                hint.hidden = wrapper.scrollWidth <= wrapper.clientWidth + 1;
            }
        });
    };

    new ResizeObserver(updateScrollHints).observe(page);
    updateScrollHints();

    if (form && results && error) {
        const toggle = form.querySelector('.center-filter-header');
        const content = form.querySelector('.center-filter-content');
        let request = null;
        let sequence = 0;
        let resetting = false;
        const dateError = form.querySelector('#recording-date-error');
        const dateErrorMessage = dateError.querySelector('span');
        const dates = ['from', 'to'].map(key => ({
            input: form.querySelector(`#recording-date-${key}_visible`),
            value: form.querySelector(`[name="date_${key}"]`),
            touched: false
        }));

        const parseDate = input => {
            const value = input.value.trim();

            if (!value) {
                return '';
            }

            const parts = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(value);

            if (!parts || Number(parts[3]) === 0) {
                return null;
            }

            const iso = `${parts[3]}-${parts[2]}-${parts[1]}`;
            const date = new Date(`${iso}T00:00:00Z`);
            return !Number.isNaN(date.getTime()) && date.toISOString().slice(0, 10) === iso ? iso : null;
        };

        const validateDates = (submitted = false) => {
            const values = dates.map(date => parseDate(date.input));
            const reversedRange = Boolean(values[0] && values[1] && values[1] < values[0]);
            const showRangeError = reversedRange && (submitted || dates.some(date => date.touched));
            const messages = values.map((value, index) => value === null
                ? `Vui lòng nhập ${index === 0 ? 'Từ ngày' : 'Đến ngày'} hợp lệ theo định dạng dd/mm/yyyy.`
                : '');
            const visibleMessages = dates.map((date, index) => {
                date.touched = date.touched || submitted;
                const message = date.touched ? messages[index] : '';
                date.input.setAttribute('aria-invalid', String(Boolean(message) || showRangeError));
                date.input.setAttribute('aria-describedby', dateError.id);
                return message;
            });
            dateErrorMessage.textContent = showRangeError
                ? 'Ngày bắt đầu không thể lớn hơn ngày kết thúc'
                : visibleMessages.find(Boolean) || '';
            dateError.hidden = !dateErrorMessage.textContent;

            if (reversedRange || messages.some(Boolean)) {
                if (submitted) {
                    dates[reversedRange ? 0 : messages.findIndex(Boolean)].input.focus();
                }

                return false;
            }

            dates.forEach((date, index) => { date.value.value = values[index]; });
            return true;
        };

        dates.forEach(date => {
            const openCalendar = () => {
                dates.forEach(other => {
                    if (other !== date && other.value._centerFormDate?.visible) {
                        other.value._centerFormDate.hide();
                    }
                });
                const picker = date.value._centerFormDate;

                if (picker && !picker.visible) {
                    picker.show();
                }
            };
            date.input.closest('.center-form-date').addEventListener('click', event => {
                if (event.target === date.input) {
                    openCalendar();
                }
            }, true);
            date.input.addEventListener('keydown', event => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    openCalendar();
                }

                if (event.key === 'Escape' && date.value._centerFormDate?.visible) {
                    date.value._centerFormDate.hide();
                }
            });
            const validateTouchedDate = () => {
                if (!resetting) {
                    date.touched = true;
                    validateDates();
                }
            };
            date.value.addEventListener('change', validateTouchedDate);
            date.input.addEventListener('blur', validateTouchedDate);
            date.input.addEventListener('input', () => {
                if (!dateError.hidden) {
                    validateDates();
                }
            });
        });

        content.id = 'recording-filter-content';
        toggle.removeAttribute('onclick');
        toggle.setAttribute('aria-controls', content.id);

        const setExpanded = expanded => {
            form.classList.toggle('is-collapsed', !expanded);
            form.classList.toggle('is-mobile-open', expanded);
            toggle.setAttribute('aria-expanded', String(expanded));
            content.inert = !expanded;

            if (!expanded) {
                dates.forEach(date => {
                    if (date.value._centerFormDate?.visible) {
                        date.value._centerFormDate.hide();
                    }
                });
            }
        };

        setExpanded(false);
        toggle.addEventListener('click', () => setExpanded(form.classList.contains('is-collapsed')));

        const loadResults = async (url, scrollToResults = false) => {
            request?.abort();
            request = new AbortController();
            const requestId = ++sequence;
            results.setAttribute('aria-busy', 'true');
            error.hidden = true;

            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(response.status === 422
                        ? 'Bộ lọc không hợp lệ. Kiểm tra từ khóa (tối đa 100 ký tự) và khoảng ngày.'
                        : 'Không tải được danh sách bản ghi. Vui lòng thử lại.');
                }

                const documentResult = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextResults = documentResult.querySelector('#recording-results');
                const nextStats = documentResult.querySelector('#recording-stats');

                if (!nextResults || (stats && !nextStats)) {
                    throw new Error('Phiên đăng nhập đã thay đổi. Vui lòng tải lại trang để tiếp tục.');
                }

                if (requestId !== sequence) {
                    return;
                }

                results.replaceChildren(...nextResults.childNodes);

                if (stats) {
                    stats.replaceChildren(...nextStats.childNodes);
                }

                window.history.replaceState({}, '', url);
                updateScrollHints();

                if (scrollToResults) {
                    results.scrollIntoView({ block: 'start' });
                }
            } catch (failure) {
                if (failure.name !== 'AbortError' && requestId === sequence) {
                    error.textContent = failure.message || 'Không tải được danh sách bản ghi. Vui lòng thử lại.';
                    error.hidden = false;
                }
            } finally {
                if (requestId === sequence) {
                    results.setAttribute('aria-busy', 'false');
                }
            }
        };

        const applyFilters = () => {
            if (!validateDates(true)) {
                return;
            }

            const url = new URL(form.action);
            url.search = new URLSearchParams(new FormData(form)).toString();
            loadResults(url.toString());
        };

        form.addEventListener('submit', event => {
            event.preventDefault();
            applyFilters();
        });

        form.querySelector('.center-filter-btn-reset')?.addEventListener('click', event => {
            event.preventDefault();
            resetting = true;
            form.querySelectorAll('select, input[name]').forEach(input => {
                input.value = '';

                if (input.matches('select')) {
                    window.CenterFormSelect?.sync(input);
                }

                if (input.matches('[data-center-form-date-input]')) {
                    window.CenterFormDate?.clear(input);
                }
            });
            resetting = false;
            dates.forEach(date => { date.touched = false; });
            validateDates();
            loadResults(event.currentTarget.href);
        });

        results.addEventListener('click', event => {
            const link = event.target.closest('.center-pagination a');

            if (link && !event.ctrlKey && !event.metaKey && !event.shiftKey && event.button === 0) {
                event.preventDefault();
                loadResults(link.href, true);
            }
        });
    }

    const modal = document.getElementById('recording-delete-modal');

    if (modal) {
        const cancel = modal.querySelector('#recording-delete-cancel');
        const confirm = modal.querySelector('#recording-delete-confirm');
        let pendingForm = null;
        let trigger = null;

        const closeModal = () => {
            modal.classList.remove('is-visible');
            modal.setAttribute('aria-hidden', 'true');
            pendingForm = null;
            trigger?.focus();
        };

        page.addEventListener('submit', event => {
            if (event.target.matches('[data-recording-delete]')) {
                event.preventDefault();
                pendingForm = event.target;
                trigger = event.submitter;
                modal.classList.add('is-visible');
                modal.setAttribute('aria-hidden', 'false');
                cancel.focus();
            }
        });
        cancel.addEventListener('click', closeModal);
        confirm.addEventListener('click', () => {
            if (pendingForm) {
                confirm.disabled = true;
                pendingForm.submit();
            }
        });
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                closeModal();
            }
        });
        modal.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeModal();
            }

            if (event.key === 'Tab') {
                event.preventDefault();
                (document.activeElement === cancel ? confirm : cancel).focus();
            }
        });
    }
})();
