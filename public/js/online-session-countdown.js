(() => {
    const clocks = new WeakMap();
    const requests = new Map();
    const retryAfter = new WeakMap();

    function initializeClocks(root) {
        const nodes = root.matches?.('[data-opens-at]') ? [root] : root.querySelectorAll?.('[data-opens-at]') || [];
        nodes.forEach(node => {
            if (clocks.has(node)) return;
            const remaining = Date.parse(node.dataset.opensAt) - Date.parse(node.dataset.serverTime);
            if (Number.isFinite(remaining)) clocks.set(node, {remaining, started: performance.now()});
        });
    }

    async function refreshAccess(card) {
        const toggle = card.querySelector('.js-toggle-sessions');
        const url = toggle?.dataset.sessionsUrl;
        if (!url || requests.has(url) || requests.size >= 2) return;

        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 10000);
        requests.set(url, controller);
        retryAfter.set(card, performance.now() + 30000);

        try {
            const response = await fetch(url, {
                headers: {Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                signal: controller.signal,
                cache: 'no-store'
            });
            if (!response.ok) throw new Error('Unable to refresh session access');
            const payload = await response.json();
            const fragment = new DOMParser().parseFromString(payload.html || '', 'text/html');
            if (!card.isConnected) return;

            card.querySelectorAll('[data-online-session]').forEach(row => {
                const fresh = fragment.querySelector('[data-online-session="' + row.dataset.onlineSession + '"]');
                if (!fresh) return;
                ['[data-session-access]', '[data-session-join]'].forEach(selector => {
                    const replacement = fresh.querySelector(selector);
                    if (replacement) row.querySelector(selector)?.replaceWith(replacement.cloneNode(true));
                });
            });
        } catch {
            card.querySelectorAll('[data-countdown-value]').forEach(value => {
                if (value.dataset.elapsed === 'true') value.textContent = 'Chưa kiểm tra được giờ mở. Đang thử lại…';
            });
        } finally {
            clearTimeout(timeout);
            requests.delete(url);
        }
    }

    function tick() {
        if (document.hidden) return;
        document.querySelectorAll('[data-opens-at]').forEach(node => {
            if (!node.getClientRects().length) return;
            const clock = clocks.get(node);
            if (!clock) return;
            const total = Math.max(0, Math.ceil((clock.remaining - (performance.now() - clock.started)) / 1000));
            const value = node.querySelector('[data-countdown-value]');
            if (total > 0) {
                const days = Math.floor(total / 86400);
                const hours = Math.floor(total % 86400 / 3600);
                const minutes = Math.floor(total % 3600 / 60);
                const seconds = total % 60;
                value.textContent = [[days, 'ngày'], [hours, 'giờ'], [minutes, 'phút'], [seconds, 'giây']]
                    .filter(([amount]) => amount > 0)
                    .map(([amount, unit]) => amount + ' ' + unit)
                    .join(' ');
                return;
            }
            if (value.dataset.elapsed !== 'true') {
                value.dataset.elapsed = 'true';
                node.querySelector('[data-countdown-prefix]').hidden = true;
                value.textContent = 'Đang kiểm tra giờ mở…';
            }
            const card = node.closest('.bhtt-class-card');
            if (card && performance.now() >= (retryAfter.get(card) || 0)) refreshAccess(card);
        });
    }

    initializeClocks(document);
    new MutationObserver(records => records.forEach(record => record.addedNodes.forEach(initializeClocks)))
        .observe(document.body, {childList: true, subtree: true});
    tick();
    setInterval(tick, 1000);
    document.addEventListener('visibilitychange', tick);
})();
