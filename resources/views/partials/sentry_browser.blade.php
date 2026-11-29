@once
@if(config('services.sentry_frontend.dsn'))
<script>
(function () {
    'use strict';
    if (window.ExamTelemetry) return;
    const config = @json(config('services.sentry_frontend'));
    const storageKey = 'edura.sentry.frontend.' + config.dsn.split('/').pop() + '.' + config.environment;
    const maxEvents = 20;
    const duplicateWindow = 2 * 60 * 1000;
    const maxRecentErrors = 100;
    const lifetime = 6 * 60 * 60 * 1000;
    let queue = {errors: [], envelopes: [], recent: []};
    let sdkReady = false;
    let sdkLoading = false;
    let baseTransport = null;
    let flushing = false;
    let captured = 0;
    let captureWindow = Date.now();
    function cleanText(value) {
        return String(value ?? '').slice(0, 8000)
            .replace(/\?[^\s)"']+/g, '?[redacted]')
            .replace(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi, '[email]')
            .replace(/\b[a-f0-9]{32,}\b/gi, '[token]')
            .replace(/\b0\d{9}\b/g, '[phone]')
            .replace(/(guest_access_token|csrf|authorization)[=: ]+[^\s,;)]+/gi, '$1=[redacted]');
    }
    function cleanUrl(value) {
        try {
            const url = new URL(value, window.location.origin);
            return url.origin + url.pathname.replace(/\/prejoin\/[a-f0-9]+/g, '/prejoin/[token]');
        } catch (error) { return ''; }
    }
    function persist() {
        queue.errors = queue.errors.filter(item => item && Number.isFinite(item.at) && Date.now() - item.at < lifetime).slice(-maxEvents);
        queue.envelopes = queue.envelopes.filter(item => item && Number.isFinite(item.at) && Date.now() - item.at < lifetime).slice(-maxEvents);
        queue.recent = queue.recent.filter(item => item && typeof item.key === 'string' && Number.isFinite(item.at)
            && item.at <= Date.now() && Date.now() - item.at < duplicateWindow).slice(-maxRecentErrors);
        try { localStorage.setItem(storageKey, JSON.stringify(queue)); } catch (error) {}
    }
    try {
        const stored = JSON.parse(localStorage.getItem(storageKey) || 'null');
        if (stored && Array.isArray(stored.errors) && Array.isArray(stored.envelopes)) {
            queue = {errors: stored.errors, envelopes: stored.envelopes, recent: Array.isArray(stored.recent) ? stored.recent : []};
        }
    } catch (error) {}
    persist();
    function sendError(item) {
        try {
            const error = new Error(item.message);
            error.name = item.name;
            if (item.stack) error.stack = item.stack;
            window.Sentry.withScope(scope => {
                scope.setTags(item.metadata);
                window.Sentry.captureException(error);
            });
        } catch (error) {}
    }
    function capture(error, context) {
        if (Date.now() - captureWindow > 60000) { captured = 0; captureWindow = Date.now(); }
        const metadata = {};
        const form = document.getElementById('examForm');
        const examInput = form && form.querySelector('[name="exam_id"]');
        const attemptMatch = form && form.action.match(/attempt\/(\d+)/);
        metadata.page_type = form ? 'exam_take' : 'center_page';
        metadata.network_state = navigator.onLine === false ? 'offline' : 'online';
        if (examInput) metadata.exam_id = cleanText(examInput.value).slice(0, 120);
        if (attemptMatch) metadata.attempt_id = attemptMatch[1];
        ['stage', 'operation', 'http_status', 'attempt_id', 'exam_id', 'section_code'].forEach(key => {
            if (context && context[key] !== undefined) metadata[key] = cleanText(context[key]).slice(0, 120);
        });
        const item = {at: Date.now(), name: cleanText(error && error.name || 'Error'),
            message: cleanText(error && error.message || error || 'Unknown browser error'),
            stack: cleanText(error && error.stack || ''), metadata: metadata};
        const duplicateKey = JSON.stringify([
            metadata.attempt_id || '', metadata.exam_id || '', cleanUrl(window.location.href),
            metadata.operation || metadata.stage || '', metadata.http_status || '',
            metadata.section_code || '', item.name, item.message
        ]);
        if (queue.recent.some(recent => recent.key === duplicateKey && recent.at <= item.at && item.at - recent.at < duplicateWindow)) return;
        if (captured >= maxEvents) return;
        captured++;
        queue.recent.push({key: duplicateKey, at: item.at});
        persist();
        if (!sdkReady || navigator.onLine === false) { queue.errors.push(item); persist(); return; }
        sendError(item);
    }
    async function flushQueue() {
        if (!sdkReady || !baseTransport || flushing || navigator.onLine === false) return;
        flushing = true;
        persist();
        const pending = queue.errors.splice(0);
        persist();
        pending.forEach(sendError);
        try {
            while (queue.envelopes.length && navigator.onLine !== false) {
                const result = await baseTransport.send(queue.envelopes[0].envelope);
                if (!result.statusCode || result.statusCode >= 400) break;
                queue.envelopes.shift(); persist();
            }
        } catch (error) {} finally { flushing = false; }
    }
    window.ExamTelemetry = {capture: capture};
    window.addEventListener('error', event => {
        if (event.error || event.message) {
            const error = event.error || new Error(event.message);
            if (!event.error && event.filename) error.stack = error.message + '\n    at ' + cleanUrl(event.filename) + ':' + event.lineno + ':' + event.colno;
            capture(error, {stage: 'uncaught'});
        }
        else if (event.target && event.target.tagName === 'SCRIPT') {
            capture(new Error('Script resource failed: ' + cleanUrl(event.target.src)), {stage: 'resource_load'});
        }
    }, true);
    window.addEventListener('unhandledrejection', event => capture(event.reason, {stage: 'unhandled_rejection'}));
    window.addEventListener('online', () => { if (sdkReady) flushQueue(); else loadSdk(); });
    function loadSdk() {
        if (sdkReady || sdkLoading) return;
        sdkLoading = true;
        const sdk = document.createElement('script');
        sdk.src = config.sdk_url;
        sdk.async = true;
        sdk.crossOrigin = 'anonymous';
        sdk.integrity = config.sdk_integrity;
        sdk.onerror = function () { sdkLoading = false; };
        sdk.onload = function () {
            sdkLoading = false;
            try {
                if (!window.Sentry || typeof window.Sentry.init !== 'function') return;
                window.Sentry.init({
                    dsn: config.dsn, environment: config.environment, release: config.release || undefined,
                    sendDefaultPii: false, defaultIntegrations: false, autoSessionTracking: false, sampleRate: 1,
                    initialScope: {tags: {feature: 'sentry_frontend', page: window.location.pathname.replace(/\d+/g, ':id')}},
                    beforeSend: function (event) {
                        delete event.user; delete event.extra;
                        event.breadcrumbs = [];
                        event.request = {
                            url: cleanUrl(window.location.href),
                            headers: {'User-Agent': cleanText(navigator.userAgent).slice(0, 512)}
                        };
                        if (event.message) event.message = cleanText(event.message);
                        (event.exception && event.exception.values || []).forEach(value => {
                            value.value = cleanText(value.value);
                            (value.stacktrace && value.stacktrace.frames || []).forEach(frame => {
                                if (frame.filename) frame.filename = cleanUrl(frame.filename);
                                delete frame.vars;
                            });
                        });
                        return event;
                    },
                    transport: function (options) {
                        baseTransport = window.Sentry.makeFetchTransport(options);
                        return {
                            send: envelope => baseTransport.send(envelope).then(result => {
                                if (result.statusCode >= 500 || result.statusCode === 429) {
                                    queue.envelopes.push({at: Date.now(), envelope: envelope}); persist();
                                }
                                return result;
                            }).catch(() => {
                                queue.envelopes.push({at: Date.now(), envelope: envelope}); persist();
                                return {};
                            }),
                            flush: timeout => baseTransport.flush(timeout)
                        };
                    }
                });
                sdkReady = true; flushQueue();
            } catch (error) {}
        };
        document.head.appendChild(sdk);
    }
    loadSdk();
})();
</script>
@endif
@endonce
