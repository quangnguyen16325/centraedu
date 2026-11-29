<style>
.exam-submit-progress, .exam-submit-progress-card, .exam-submit-error { box-sizing:border-box; }
.exam-submit-progress { position:fixed; top:0; right:0; bottom:0; left:0; z-index:2147483000; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(15,23,42,.65); }
.exam-submit-progress[hidden], .exam-submit-error[hidden] { display:none; }
.exam-submit-progress-card { max-width:430px; width:100%; padding:28px; border-radius:18px; background:#fff; color:#18243b; text-align:center; box-shadow:0 20px 70px rgba(0,0,0,.2); }
.exam-submit-spinner { width:32px; height:32px; margin:0 auto 16px; border:3px solid #e6eaf0; border-top-color:#9f2029; border-radius:50%; animation:examSubmitSpin .8s linear infinite; }
.exam-submit-progress-card strong { display:block; font-size:18px; margin-bottom:8px; }
.exam-submit-progress-card p { margin:0; color:#52627a; line-height:1.6; }
.exam-submit-error { position:fixed; z-index:2147483001; right:20px; bottom:20px; left:auto; width:calc(100% - 40px); max-width:380px; padding:14px; border:1px solid #efc3c6; border-radius:12px; background:#fff7f7; color:#70212a; box-shadow:0 8px 30px rgba(15,23,42,.15); }
.exam-submit-error.is-reconnected { border-color:#bed7ed; background:#f3f8fd; color:#28577f; }
.exam-submit-error.is-recovered { border-color:#b7dfca; background:#f1fbf5; color:#216345; }
.exam-submit-error.is-recovered button { border-color:#b7dfca; color:#216345; }
.exam-submit-error p { margin:0 0 10px; font-size:13px; line-height:1.5; }
.exam-submit-error button { border:1px solid #d8a5a9; border-radius:8px; padding:8px 14px; margin-right:8px; background:white; color:#70212a; font:inherit; cursor:pointer; }
.exam-submit-error button:first-of-type { background:#98232b; color:white; border-color:#98232b; }
.exam-submit-error button:disabled { cursor:wait; opacity:.75; }
.exam-submit-error button.is-retrying::before { content:''; display:inline-block; width:12px; height:12px; margin-right:7px; vertical-align:-2px; border:2px solid currentColor; border-right-color:transparent; border-radius:50%; animation:examSubmitSpin .8s linear infinite; }
@keyframes examSubmitSpin { to { transform:rotate(360deg); } }
@media(prefers-reduced-motion:reduce) { .exam-submit-spinner, .exam-submit-error button.is-retrying::before { animation:none; } }
@media(max-width:767px) { .exam-submit-error { right:12px; bottom:calc(84px + env(safe-area-inset-bottom, 0px)); width:calc(100% - 24px); } }
</style>
<div class="exam-submit-progress" id="examSubmitProgress" role="status" aria-live="polite" hidden>
    <div class="exam-submit-progress-card">
        <div class="exam-submit-spinner" aria-hidden="true"></div>
        <strong id="examSubmitProgressTitle">Đang nộp bài</strong>
        <p>Vui lòng chờ và không tắt trang. Hệ thống đang ghi nhận bài làm của bạn.</p>
    </div>
</div>
<div class="exam-submit-error" id="examSubmitError" role="alert" hidden>
    <p id="examSubmitErrorMessage"></p>
    <button type="button" id="examSubmitRetry">Thử lại</button>
    <button type="button" id="examSubmitErrorClose">Đóng</button>
</div>
<script>
(function () {
    'use strict';
    let submitting = false;
    let retryAction = null;
    let retrying = false;
    let failureVersion = 0;
    let failedOperation = null;
    let failedOffline = false;
    let recoveryTimer = null;
    const disabledStates = new Map();
    const panel = document.getElementById('examSubmitError');
    const progress = document.getElementById('examSubmitProgress');
    const retryButton = document.getElementById('examSubmitRetry');
    function report(error, stage) {
        try {
            const form = document.getElementById('examForm');
            const examInput = form && form.querySelector('[name="exam_id"]');
            const attemptInput = form && form.querySelector('[name="attempt_id"]');
            const attemptMatch = form && form.action.match(/attempt\/(\d+)/);
            if (window.ExamTelemetry) window.ExamTelemetry.capture(error, {
                stage: stage, operation: error.operation || stage, http_status: error.status || 0,
                exam_id: examInput ? examInput.value : undefined,
                attempt_id: attemptInput ? attemptInput.value : (attemptMatch ? attemptMatch[1] : undefined)
            });
        } catch (reportError) {}
    }
    function setBusy(active, label) {
        progress.hidden = !active;
        document.getElementById('examSubmitProgressTitle').textContent = label || 'Đang nộp bài';
        document.querySelectorAll('#examForm [data-submit-intent], #examForm [type="submit"], #examSubmitConfirm').forEach(button => {
            if (active) {
                if (!disabledStates.has(button)) disabledStates.set(button, button.disabled);
                button.disabled = true;
            } else if (disabledStates.has(button)) {
                button.disabled = disabledStates.get(button); disabledStates.delete(button);
            }
        });
    }
    function showFailure(error, retry) {
        window.clearTimeout(recoveryTimer);
        panel.classList.remove('is-recovered', 'is-reconnected');
        panel.setAttribute('role', 'alert');
        failedOperation = error.operation || 'submission';
        failedOffline = navigator.onLine === false;
        failureVersion++;
        report(error, error.operation || 'submission');
        const status = Number(error.status || 0);
        const messages = {
            404: 'Không tìm thấy lượt làm bài hoặc lượt này không còn khả dụng. Bản nháp câu trả lời trên thiết bị vẫn được giữ. Hãy tải lại trang để kiểm tra.',
            413: 'Tệp đính kèm vượt quá dung lượng cho phép. Vui lòng chọn tệp nhỏ hơn rồi thử lại.',
            419: 'Phiên làm bài đã hết hạn. Bản nháp câu trả lời được lưu trên thiết bị; tệp đính kèm cần chọn lại sau khi tải lại trang.',
            422: 'Chưa thể ghi nhận bài làm. Vui lòng kiểm tra câu trả lời hoặc tệp đính kèm rồi thử lại.',
            423: 'Bài làm đang được xử lý. Vui lòng chờ một lát rồi thử lại.',
            429: 'Bạn thao tác quá nhanh. Vui lòng chờ một lát rồi thử lại.'
        };
        let message = status === 422 && error.publicMessage ? error.publicMessage : messages[status];
        if (!message) {
            if (navigator.onLine === false) {
                message = 'Thiết bị đang mất kết nối mạng. Hệ thống chưa xác nhận gửi bài thành công. Vui lòng kết nối lại mạng rồi bấm Thử lại.';
            } else if (error.name === 'AbortError' || status === 408 || status === 504 || status === 524) {
                message = 'Máy chủ phản hồi quá lâu nên chưa xác nhận được bài đã gửi thành công. Vui lòng chờ một lát rồi bấm Thử lại; hệ thống sẽ kiểm tra và không nộp trùng bài.';
            } else if (status >= 500) {
                message = 'Máy chủ đang gặp sự cố nên chưa xác nhận được bài đã gửi thành công. Vui lòng chờ một lát rồi bấm Thử lại. Nếu vẫn gặp lỗi, hãy liên hệ trung tâm để được hỗ trợ.';
            } else {
                message = 'Chưa nhận được xác nhận gửi bài thành công. Vui lòng kiểm tra kết nối mạng rồi bấm Thử lại.';
            }
            message += ' Câu trả lời vẫn còn trên trang. Vui lòng giữ nguyên trang này, không tải lại hoặc đóng trang.';
        }
        document.getElementById('examSubmitErrorMessage').textContent = message;
        retryAction = status === 419 || status === 404 ? () => window.location.reload() : retry;
        retryButton.textContent = status === 419 || status === 404 ? 'Tải lại trang' : 'Thử lại';
        retryButton.hidden = !retryAction;
        panel.hidden = false;
    }
    function recover(operation) {
        if (failedOperation !== operation) return;
        failedOperation = null;
        failedOffline = false;
        retryAction = null;
        retryButton.hidden = true;
        panel.classList.remove('is-reconnected');
        panel.classList.add('is-recovered');
        panel.setAttribute('role', 'status');
        document.getElementById('examSubmitErrorMessage').textContent = operation === 'advance'
            ? 'Đã gửi phần làm bài thành công. Bạn có thể tiếp tục phần tiếp theo.'
            : 'Đã kết nối lại và lưu bài làm thành công. Bạn có thể tiếp tục làm bài.';
        panel.hidden = false;
        window.clearTimeout(recoveryTimer);
        recoveryTimer = window.setTimeout(() => { panel.hidden = true; }, 4000);
    }
    window.addEventListener('online', function () {
        if (!failedOffline || !failedOperation || panel.hidden) return;
        failedOffline = false;
        const actions = {draft_save: 'lưu bài làm', advance: 'nộp phần và chuyển sang phần tiếp theo', final_submit: 'nộp bài thi'};
        const action = actions[failedOperation] || 'gửi bài làm';
        panel.classList.add('is-reconnected');
        panel.setAttribute('role', 'status');
        document.getElementById('examSubmitErrorMessage').textContent = 'Thiết bị đã có kết nối mạng trở lại. Bấm Thử lại để ' + action + '. Hệ thống chưa xác nhận thao tác này thành công.';
    });
    function navigate(url) {
        const target = new URL(url, window.location.origin);
        if (target.origin !== window.location.origin) throw new Error('Unexpected submission redirect origin');
        window.location.replace(target.href);
    }
    async function request(url, options, operation) {
        const controller = typeof AbortController === 'function' ? new AbortController() : null;
        const timeout = controller ? window.setTimeout(() => controller.abort(), 120000) : null;
        try {
            const response = await fetch(url, Object.assign({}, options, controller ? {signal: controller.signal} : {}));
            const payload = await response.json().catch(() => null);
            if (response.status === 409 && payload && payload.code === 'attempt_completed' && payload.redirect_url) {
                navigate(payload.redirect_url);
                return {completed: true};
            }
            if (!response.ok || !payload || payload.success === false) {
                const error = new Error('Exam request failed with status ' + response.status);
                error.status = response.status;
                if (response.status === 422 && payload && typeof payload.message === 'string') error.publicMessage = payload.message.slice(0, 500);
                throw error;
            }
            return payload;
        } catch (error) {
            error.operation = operation;
            throw error;
        } finally { if (timeout) window.clearTimeout(timeout); }
    }
    async function submit(form, prepare, onFailure) {
        if (submitting || form.dataset.previewMode === '1') return;
        submitting = true;
        if (!retrying) panel.hidden = true;
        setBusy(true);
        try {
            if (navigator.onLine === false) throw new Error('Exam submission is offline');
            if (prepare) await prepare();
            const action = new URL(form.action, window.location.href);
            if (!/\/test-online\/attempt\/\d+\/nop$/.test(action.pathname)) {
                HTMLFormElement.prototype.submit.call(form);
                return;
            }
            const payload = await request(form.action, {
                method: 'POST', body: new FormData(form), credentials: 'same-origin',
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
            }, 'final_submit');
            if (!payload.redirect_url) throw new Error('Submission response is missing its result URL');
            navigate(payload.redirect_url);
        } catch (error) {
            submitting = false;
            if (!error.operation) error.operation = 'final_submit';
            setBusy(false);
            if (onFailure) onFailure();
            showFailure(error, () => submit(form, prepare, onFailure));
        }
    }
    function fallbackSubmit() {
        const form = document.getElementById('examForm');
        if (window.confirm('Bạn có chắc chắn muốn nộp bài thi?')) submit(form);
    }
    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-submit-intent], #examSubmitConfirm');
        if (!button || !document.getElementById('examForm')) return;
        event.preventDefault(); event.stopImmediatePropagation();
        if (submitting || button.disabled || document.getElementById('examForm').dataset.previewMode === '1') return;
        try {
            if (button.id === 'examSubmitConfirm' && typeof window.proceedExamSubmit === 'function') window.proceedExamSubmit();
            else if (typeof window.triggerSubmitIntent === 'function') window.triggerSubmitIntent(event);
            else { report(new Error('Exam submission handlers unavailable'), 'submit_init'); fallbackSubmit(); }
        } catch (error) { report(error, 'submit_intent'); fallbackSubmit(); }
    }, true);
    document.addEventListener('submit', function (event) {
        if (event.target.id !== 'examForm') return;
        event.preventDefault(); event.stopImmediatePropagation();
        if (submitting || event.target.dataset.previewMode === '1') return;
        try {
            if (typeof window.triggerSubmitIntent === 'function') window.triggerSubmitIntent(event);
            else fallbackSubmit();
        } catch (error) { report(error, 'submit_intent'); fallbackSubmit(); }
    }, true);
    retryButton.addEventListener('click', async function () {
        if (retrying || !retryAction) return;
        const retry = retryAction;
        const version = failureVersion;
        const label = retryButton.textContent;
        retrying = true;
        retryAction = null;
        retryButton.disabled = true;
        retryButton.classList.add('is-retrying');
        retryButton.setAttribute('aria-busy', 'true');
        retryButton.textContent = 'Đang thử lại…';
        try {
            await retry();
            if (failureVersion === version && !panel.classList.contains('is-recovered')) panel.hidden = true;
        } catch (error) {
            showFailure(error, retry);
        } finally {
            retrying = false;
            retryButton.disabled = false;
            retryButton.classList.remove('is-retrying');
            retryButton.removeAttribute('aria-busy');
            if (failureVersion === version) retryButton.textContent = label;
        }
    });
    document.getElementById('examSubmitErrorClose').addEventListener('click', () => { panel.hidden = true; });
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        submitting = false; setBusy(false);
        if (typeof window.resetExamSubmissionState === 'function') window.resetExamSubmissionState();
    });
    window.ExamSubmission = {request: request, submit: submit, showFailure: showFailure, recover: recover, setBusy: setBusy, report: report};
})();
</script>
