(function () {
    'use strict';

    const LABELS = {
        live: 'Đang diễn ra',
        open: 'Đã mở phòng',
        upcoming: 'Sắp diễn ra',
        ended: 'Đã kết thúc'
    };
    const STATUS_CLASSES = ['tls--live', 'tls--open', 'tls--upcoming', 'tls--ended'];
    const originalTitle = document.title;

    function formatDuration(milliseconds) {
        const minutes = Math.max(1, Math.ceil(milliseconds / 60000));

        if (minutes < 60) {
            return minutes + ' phút';
        }

        const hours = Math.floor(minutes / 60);
        const rest = minutes % 60;

        return hours + ' giờ' + (rest ? ' ' + rest + ' phút' : '');
    }

    function resolveStatus(element, now) {
        if ('1' === element.dataset.final) {
            return element.dataset.status;
        }

        const openAt = Date.parse(element.dataset.openAt);
        const startAt = Date.parse(element.dataset.startAt);
        const endAt = Date.parse(element.dataset.endAt);

        if (now > endAt) {
            return 'ended';
        }

        if (now >= startAt) {
            return 'live';
        }

        return now >= openAt ? 'open' : 'upcoming';
    }

    function countdownText(element, status, now) {
        const openAt = Date.parse(element.dataset.openAt);
        const startAt = Date.parse(element.dataset.startAt);
        const endAt = Date.parse(element.dataset.endAt);

        if ('live' === status) {
            return 'Còn ' + formatDuration(endAt - now);
        }

        if ('open' === status) {
            return 'Bắt đầu sau ' + formatDuration(startAt - now);
        }

        if ('upcoming' === status) {
            return 'Mở phòng lúc ' + element.dataset.openLabel + ' · còn ' + formatDuration(openAt - now);
        }

        return '';
    }

    function updateJoinButton(button, status, openLabel) {
        const text = button.querySelector('[data-tls-join-text]');
        const isUpcoming = 'upcoming' === status;
        const isEnded = 'ended' === status;

        button.classList.toggle('is-disabled', isUpcoming || isEnded);
        button.setAttribute('aria-disabled', isUpcoming || isEnded ? 'true' : 'false');
        button.tabIndex = isUpcoming || isEnded ? -1 : 0;

        if (text) {
            text.textContent = isUpcoming
                ? 'Mở lúc ' + openLabel
                : (isEnded ? 'Đã kết thúc' : ('live' === status ? 'Vào lớp ngay' : 'Vào lớp'));
        }
    }

    function refresh() {
        const now = Date.now();
        let hasLive = false;

        document.querySelectorAll('[data-live-session]').forEach(function (element) {
            const status = resolveStatus(element, now);
            const label = element.querySelector('[data-tls-label]');
            const countdown = element.querySelector('[data-tls-countdown]');
            const progress = element.querySelector('[data-tls-progress]');
            const joinButton = element.matches('[data-tls-join]')
                ? element
                : element.querySelector('[data-tls-join]');

            if ('1' !== element.dataset.final) {
                element.classList.remove.apply(element.classList, STATUS_CLASSES);
                element.classList.add('tls--' + status);
                element.dataset.status = status;
            }

            if (label && LABELS[status]) {
                label.textContent = LABELS[status];
            }

            if (countdown) {
                countdown.textContent = countdownText(element, status, now);
            }

            if (progress) {
                const startAt = Date.parse(element.dataset.startAt);
                const endAt = Date.parse(element.dataset.endAt);
                const ratio = 'live' === status ? (now - startAt) / Math.max(1, endAt - startAt) : ('ended' === status ? 1 : 0);
                progress.style.width = Math.round(Math.min(1, Math.max(0, ratio)) * 100) + '%';
            }

            if (joinButton) {
                updateJoinButton(joinButton, status, element.dataset.openLabel);
            }

            hasLive = hasLive || 'live' === status;
        });

        document.querySelectorAll('[data-tls-sticky]').forEach(function (sticky) {
            sticky.hidden = !hasLive;
        });
        document.title = hasLive ? '● Đang dạy · ' + originalTitle : originalTitle;
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-tls-join].is-disabled');

        if (button) {
            event.preventDefault();
        }
    });
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refresh();
        }
    });
    document.addEventListener('DOMContentLoaded', refresh);
    window.setInterval(refresh, 30000);

    if ('loading' !== document.readyState) {
        refresh();
    }
})();
