(() => {
    const snapshots = new Map();
    const inFlight = new Set();
    const rendered = new WeakMap();
    const unknown = {state: 'unknown', label: 'Chưa xác minh được người trong phòng', source: ''};

    function paintPeople(scope, data) {
        const present = new Set(data.identities || []);
        scope.querySelectorAll('[data-presence-identity]').forEach(person => {
            const online = present.has(person.dataset.presenceIdentity);
            person.classList.toggle('is-in-room', online);
            person.title = online ? 'Đang trong phòng học' : (data.state === 'unknown' ? 'Chưa xác minh được trạng thái' : 'Hiện không ở trong phòng');
            const badge = person.querySelector('[data-student-presence-badge]');
            if (badge) badge.hidden = !online;
        });
    }

    function paint(node, data) {
        if (data.polling_stopped) {
            const scope = node.closest('.bhtt-class-body')?.closest('.bhtt-class-card') || node.closest('#bhtt-student-content');
            if (scope) paintPeople(scope, data);
            node.remove();
            return;
        }
        node.dataset.state = data.state;
        const key = JSON.stringify([data.state, data.label, data.teachers, data.students, data.guests, data.source]);
        if (rendered.get(node) !== key) {
            const live = data.state === 'live';
            node.querySelector('[data-presence-label]').textContent = live ? 'Trong phòng' : data.label;
            const counts = node.querySelector('[data-presence-counts]');
            counts.replaceChildren();
            counts.hidden = !live;
            if (live) {
                [['GV', data.teachers], ['HV', data.students], ['Khách', data.guests]].forEach(([label, raw]) => {
                    const count = Math.max(0, Math.floor(Number(raw) || 0));
                    if (label === 'Khách' && !count) return;
                    const badge = document.createElement('span');
                    badge.className = 'bhtt-presence-count';
                    badge.dataset.present = String(count > 0);
                    const caption = document.createElement('span');
                    caption.className = 'bhtt-presence-count-label';
                    caption.textContent = label + ': ';
                    badge.append(caption);
                    const value = document.createElement('strong');
                    value.textContent = String(count);
                    badge.append(value);
                    counts.append(badge);
                });
                if (data.source?.includes('Zoom')) {
                    const source = document.createElement('span');
                    source.className = 'bhtt-presence-source';
                    source.textContent = 'Theo tín hiệu Zoom';
                    counts.append(source);
                }
            }
            rendered.set(node, key);
        }
        node.title = data.source ? data.source + ' · ' + new Date(data.checked_at).toLocaleTimeString('vi-VN') : data.label;
        if (node.closest('.bhtt-class-body')) {
            paintPeople(node.closest('.bhtt-class-card'), data);
        }
        const studentContent = node.closest('#bhtt-student-content');
        if (studentContent) paintPeople(studentContent, data);
    }

    async function refresh() {
        if (document.hidden) return;
        const nodes = Array.from(document.querySelectorAll('[data-session-presence]')).filter(node => node.getClientRects().length);
        const urls = [...new Set(nodes.map(node => node.dataset.sessionPresence))];
        for (const url of urls) {
            const cached = snapshots.get(url);
            if (cached && Date.now() - cached.time < 30000) {
                nodes.filter(node => node.dataset.sessionPresence === url).forEach(node => paint(node, cached.data));
                continue;
            }
            if (inFlight.has(url) || inFlight.size >= 2) continue;
            inFlight.add(url);
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 5000);
            fetch(url, {headers: {'Accept': 'application/json'}, signal: controller.signal, cache: 'no-store'})
                .then(response => { if (!response.ok) throw new Error('Presence unavailable'); return response.json(); })
                .then(data => {
                    snapshots.set(url, {time: Date.now(), data});
                    nodes.filter(node => node.dataset.sessionPresence === url && node.isConnected).forEach(node => paint(node, data));
                })
                .catch(() => {
                    snapshots.set(url, {time: Date.now(), data: unknown});
                    nodes.filter(node => node.dataset.sessionPresence === url && node.isConnected).forEach(node => paint(node, unknown));
                })
                .finally(() => { clearTimeout(timeout); inFlight.delete(url); });
        }
    }

    refresh();
    document.addEventListener('bhtt:students-loaded', event => {
        const root = event.target;
        const summary = root.querySelector('[data-student-presence-summary]');
        const context = root.querySelector('[data-student-presence-context]');
        if (!summary || !root.dataset.studentPresenceUrl) return;
        summary.querySelector('[data-session-presence]').dataset.sessionPresence = root.dataset.studentPresenceUrl;
        summary.hidden = false;
        context.textContent = 'Trạng thái buổi ' + root.dataset.studentSessionLabel;
        context.hidden = false;
        refresh();
    });
    setInterval(refresh, 3000);
    document.addEventListener('visibilitychange', refresh);
})();
