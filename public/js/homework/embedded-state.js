const form = document.getElementById('submitForm');
if (form) {
    let dirty = false;
    let submitting = false;
    const context = document.querySelector('.hwd-container');
    const notify = () => {
        if (window.HomeworkBridge && typeof window.HomeworkBridge.postMessage === 'function') {
            window.HomeworkBridge.postMessage(JSON.stringify({event: 'homework_dirty_state', dirty, homework_id: Number(context.dataset.homeworkId), class_id: Number(context.dataset.classId)}));
        }
    };
    const markDirty = event => {
        if (!event.isTrusted || dirty || !event.target.closest('.hwd-container') || event.target.closest('[data-homework-preview]')) return;
        window.HomeworkWebviewMarkChanged();
    };
    window.HomeworkWebviewMarkChanged = () => { dirty = true; notify(); };
    document.addEventListener('input', markDirty);
    document.addEventListener('change', markDirty);
    window.HomeworkWebviewHasUnsavedChanges = () => dirty && !submitting;
    window.HomeworkWebviewSubmissionStarted = () => { submitting = true; dirty = false; notify(); };
    form.addEventListener('submit', event => {
        queueMicrotask(() => {
            if (!event.defaultPrevented) window.HomeworkWebviewSubmissionStarted();
        });
    });
    window.addEventListener('beforeunload', event => {
        if (dirty && !submitting) { event.preventDefault(); event.returnValue = ''; }
    });
}
