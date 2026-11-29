<style>
.et-wrapper.is-jft-single {
    --to-primary: var(--primary, #e60012);
    --to-primary-dark: var(--primary-dark, #b8000e);
    --to-secondary: var(--primary-light, #ff3344);
    background: #fff;
    padding-top: 12px;
}
.is-jft-single .jft-exam-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
    padding: 12px 0 16px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e2e8f0;
}
.is-jft-single .jft-exam-heading { flex: 1 1 280px; min-width: 0; }
.is-jft-single .jft-exam-title {
    margin: 0;
    color: #0f172a;
    font-size: clamp(16px, 1.65vw, 20px);
    font-weight: 750;
    line-height: 1.35;
    overflow-wrap: anywhere;
}
.is-jft-single .jft-exam-kicker { margin: 0 0 3px; color: var(--to-primary-dark); font-size: 12px; font-weight: 800; }
.is-jft-single .jft-exam-progress { margin: 4px 0 0; color: #475569; font-size: 13px; font-weight: 600; line-height: 1.45; }
.jft-dialog {
    --to-primary: var(--primary, #e60012);
    --to-primary-dark: var(--primary-dark, #b8000e);
    --to-primary-soft: rgba(var(--primary-rgb, 230, 0, 18), .08);
    width: min(580px, calc(100% - 24px));
    max-height: min(85vh, 720px);
    margin: auto;
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    color: #0f172a;
    box-shadow: 0 16px 40px rgb(15 23 42 / 18%);
    overflow: auto;
}
.jft-dialog::backdrop { background: rgb(15 23 42 / 48%); }
#jftQuestionMapDialog {
    scrollbar-width: none;
    overscroll-behavior: contain;
}
#jftQuestionMapDialog::-webkit-scrollbar { display: none; }
.jft-dialog-heading { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
.jft-dialog-heading h2 { margin: 0; font-size: 18px; font-weight: 750; }
.jft-dialog-close {
    width: 44px;
    height: 44px;
    border: 0;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    font-size: 20px;
    cursor: pointer;
}
.jft-dialog p { margin: 4px 0 12px; color: #475569; font-size: 13px; }
.jft-dialog .et-nav-legend { justify-content: flex-start; margin-bottom: 16px; }
.jft-map-group + .jft-map-group { margin-top: 16px; }
.jft-map-group h3 { margin: 0 0 6px; font-size: 14px; font-weight: 700; }
.jft-map-group .et-nav-grid { grid-template-columns: repeat(auto-fill, minmax(44px, 1fr)); margin: 0; }
.jft-map-group .et-nav-item { min-height: 44px; }
.jft-map-group .et-nav-item:disabled { cursor: default; opacity: .64; }
.jft-review-content { display: grid; gap: 12px; }
.jft-dialog [data-jft-review-back] { min-height: 44px; margin-top: 8px; }
.jft-language-list { display: grid; gap: 8px; margin-top: 12px; }
.jft-language-choice {
    display: grid;
    gap: 3px;
    min-height: 44px;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #0f172a;
    text-align: start;
    cursor: pointer;
}
.jft-language-choice:hover,
.jft-language-choice[aria-pressed="true"] { border-color: var(--to-primary); background: var(--to-primary-soft); }
.jft-language-choice small { color: #475569; }
.jft-dialog :is(.jft-dialog-close, .jft-language-choice):focus-visible { outline: 2px solid var(--to-primary-dark); outline-offset: 2px; }
.is-jft-single .jft-exam-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; }
.is-jft-single .jft-exam-controls .et-sidebar-timer {
    display: flex;
    gap: 8px;
    align-items: center;
    margin: 0;
    padding: 0;
    border: 0;
    background: transparent;
}
.is-jft-single .jft-exam-controls .et-sidebar-timer-value {
    min-width: 0;
    padding: 4px 8px;
    background: var(--to-primary-soft);
    color: var(--to-primary-dark);
    font-size: 19px;
    font-variant-numeric: tabular-nums;
    box-shadow: none;
}
.is-jft-single .jft-exam-controls .et-sidebar-timer-value.warning {
    border-color: var(--to-primary-dark);
    background: var(--to-primary-dark);
    color: #fff;
}
.is-jft-single .jft-exam-controls .et-sidebar-submit {
    width: auto;
    height: auto;
    min-height: 36px;
    margin: 0;
    padding: 6px 10px;
    gap: 6px;
    border-radius: 8px;
    background: var(--to-primary-dark);
    font-size: 12px;
    font-weight: 700;
    box-shadow: none;
}
.is-jft-single .jft-exam-controls .et-sidebar-submit:hover:not(:disabled) { background: var(--to-primary); }
.is-jft-single .et-mobile-submitbar { display: none; }
.et-wrapper.is-jft-single .et-nav-card {
    padding: 0;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}
.is-jft-single .jft-nav-panels { gap: 12px; padding: 0; }
.is-jft-single .jft-section-column { display: grid; min-width: 0; gap: 8px; }
.is-jft-single .jft-nav-panels :is(.jft-section-journey, .jft-question-map) {
    padding: 14px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
}
.is-jft-single .jft-nav-panels .et-nav-title {
    margin: 0 0 10px;
    color: #0f172a;
    font-size: 14px;
    line-height: 1.5;
}
.is-jft-single .jft-nav-panels .jft-section-journey { background: #f8fafc; }
.is-jft-single .jft-question-map .et-nav-grid {
    grid-template-columns: repeat(auto-fill, minmax(38px, 1fr));
    gap: 6px;
    margin: 0;
}
@media (max-width: 1024px) {
    .et-wrapper.is-jft-single.is-embedded .et-nav-card {
        padding: 12px;
        background: #f8fafc;
    }
}
.is-jft-single .et-mondai-block { padding: 0; background: transparent; border: 0; }
.is-jft-single .et-mondai-title-box {
    margin: 0 0 14px;
    padding: 0 0 11px;
    border: 0;
    border-bottom: 1px solid #e2e8f0;
    border-radius: 0;
    background: transparent;
    color: #475569;
    font-size: 14px;
}
.is-jft-single .et-question[data-question-number] {
    padding: 0;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}
.is-jft-single .et-question-text { gap: 10px; margin-bottom: 6px; }
.is-jft-single .et-question-num {
    flex: 0 0 28px;
    border-color: transparent;
    background: var(--to-primary-soft);
    color: var(--to-primary-dark);
}
.is-jft-single .et-question-tools { gap: 8px; margin: 0 0 16px; padding-inline-start: 38px; }
.is-jft-single .et-question-tool { border-color: #e2e8f0; background: #fff; }
.is-jft-single .et-option {
    min-height: 48px;
    align-items: center;
    border-radius: 10px;
    background: #f8fafc;
}
.is-jft-single .et-option input { margin-top: 0; }
.is-jft-single .et-option:hover { background: #f1f5f9; }
.is-jft-single .et-option.selected { background: var(--to-primary-soft); box-shadow: none; }
.is-jft-single .et-option:has(input:focus-visible) {
    outline: 2px solid var(--to-primary-dark);
    outline-offset: -4px;
}
.is-jft-single .et-question-support-media--ordered { justify-items: center; }
:is(.is-jft-single .et-questions-list, .jft-review-content) img {
    max-width: 100% !important;
    height: auto !important;
}
:is(.is-jft-single .et-questions-list, .jft-review-content) :is(.et-question-support-media-image, .et-audio-illustration-image) {
    width: auto;
    max-height: none;
}
:is(.is-jft-single .et-questions-list, .jft-review-content) table {
    display: table;
    width: 100%;
    table-layout: fixed;
    overflow-wrap: anywhere;
}
:is(.is-jft-single .et-questions-list, .jft-review-content) :is(th, td, pre) {
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}
.is-jft-single .et-child-question > div:first-child > div { min-width: 0; }
.is-jft-single .jft-step-hidden { display: none !important; }
.is-jft-single .et-section-actions .et-section-next-btn:not(.jft-step-btn),
.is-jft-single .et-section-actions .btn-submit { display: none; }
.is-jft-single .et-section-actions {
    margin-top: 20px;
    padding-top: 14px;
    border-top: 1px solid #e2e8f0;
}
.jft-step-actions { display: flex; gap: 12px; margin-left: auto; flex-wrap: wrap; }
.is-jft-single .jft-map-trigger {
    justify-self: start;
    max-width: 100%;
    min-height: 36px;
    justify-content: center;
    gap: 6px;
    padding-inline: 10px;
    border-radius: 9px;
    font-size: 11px;
}
.is-jft-single .jft-map-trigger i { color: var(--to-primary-dark); }
.is-jft-single .jft-step-btn { height: 44px; border-radius: 10px; box-shadow: none; }
.is-jft-single .jft-step-btn.et-submit-btn-secondary { border: 1px solid #e2e8f0; background: #fff; color: #334155; }
.is-jft-single .jft-step-btn.et-section-next-btn { background: var(--to-primary-dark); }
.is-jft-single .jft-step-btn:disabled { background: #f1f5f9; color: #64748b; opacity: 1; cursor: not-allowed; }
.is-jft-single .jft-section-journey .et-section-picker { display: grid; gap: 6px; }
.is-jft-single .jft-section-journey .et-section-card {
    --jft-section-marker: #cbd5e1;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 3px 6px;
    min-width: 0;
    min-height: 60px;
    padding-block: 8px;
    padding-inline: 22px 8px;
    border: 0;
    border-radius: 8px;
    background: #fff;
    box-shadow: none;
    text-align: left;
}
.is-jft-single .jft-section-journey .et-section-card::before {
    content: '';
    position: absolute;
    inset-block: 0;
    inset-inline-start: 8px;
    width: 7px;
    height: 42px;
    margin-block: auto;
    border-radius: 999px;
    background: var(--jft-section-marker);
}
.is-jft-single .jft-section-journey .et-section-card.is-active {
    --jft-section-marker: var(--to-primary-dark);
    background: rgba(var(--primary-rgb, 230, 0, 18), .06);
}
.is-jft-single .jft-section-journey .et-section-card.is-locked { --jft-section-marker: #15803d; opacity: 1; }
.is-jft-single .jft-section-journey .et-section-card-title { font-size: 12px; line-height: 1.35; overflow-wrap: anywhere; }
.is-jft-single .jft-section-journey .et-section-card-badge {
    flex-shrink: 0;
    min-width: 0;
    margin: 0;
    padding: 0;
    background: transparent;
    color: #475569;
    font-size: 11px;
    line-height: 1.25;
}
.is-jft-single .jft-section-journey .is-active .et-section-card-badge { color: var(--primary-dark, var(--to-primary)); }
.is-jft-single .jft-section-journey .is-locked .et-section-card-badge { color: #166534; }
.is-jft-single .jft-nav-stats { display: none; }
.is-jft-single .et-nav-legend {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 6px 12px;
    padding: 0 4px;
    border: 0;
    color: #475569;
    font-size: 11px;
}
.is-jft-single .et-nav-legend > div {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}
.is-jft-single .et-nav-legend .et-nav-dot {
    width: 7px;
    height: 7px;
    margin: 0;
}
.is-jft-single .et-nav-item {
    min-height: 40px;
    aspect-ratio: auto;
    border: 1px solid transparent;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
}
.is-jft-single .et-nav-item.is-answered { border-color: var(--to-primary); background: var(--to-primary-soft); color: var(--to-primary-dark); box-shadow: none; }
.is-jft-single .et-nav-item.is-flagged { background: #fffbeb; color: #92400e; border-color: #f59e0b; box-shadow: none; }
.is-jft-single .et-nav-item.is-flagged::after { top: 0; right: 0; }
.is-jft-single .et-nav-item.is-active { transform: none; border-color: var(--to-primary-dark); background: var(--to-primary-dark); color: #fff; box-shadow: none; }
.is-jft-single .et-nav-item:focus-visible { outline: 2px solid var(--to-primary-dark); outline-offset: 2px; }
.is-jft-single .et-question .et-option-list { grid-template-columns: minmax(0, 1fr); }
@media (min-width: 1025px) {
    .et-wrapper.is-jft-single .et-layout {
        grid-template-columns: 240px minmax(0, 1fr);
        gap: clamp(24px, 3vw, 40px);
    }
    .et-wrapper.is-jft-single .et-layout > .et-sidebar { grid-column: 1; grid-row: 1; }
    .et-wrapper.is-jft-single .et-layout > .et-main { grid-column: 2; grid-row: 1; }
    .is-jft-single .jft-nav-panels {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 88px;
        align-items: start;
        gap: 10px;
    }
    .is-jft-single .jft-nav-panels :is(.jft-section-journey, .jft-question-map) { padding: 12px 10px; }
    .is-jft-single .jft-nav-panels .et-nav-title { font-size: 13px; }
    .is-jft-single .jft-question-map .et-nav-title { text-align: center; }
    .is-jft-single .jft-question-map .et-nav-grid {
        grid-template-columns: minmax(0, 1fr);
        justify-items: center;
        gap: 4px;
        max-height: min(60vh, 448px);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
        scrollbar-gutter: stable both-edges;
        padding: 4px 0;
    }
    .is-jft-single .jft-question-map .et-nav-item {
        width: 44px;
        min-height: 32px;
        border-radius: 999px;
    }
    .is-jft-single .jft-nav-panels .et-nav-legend { grid-column: 1 / -1; }
    .is-jft-single .jft-section-journey .et-section-card {
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
    }
}
@media (max-width: 768px) {
    .et-wrapper.is-jft-single { padding-bottom: max(32px, env(safe-area-inset-bottom)); }
    .is-jft-single .jft-exam-toolbar { padding: 8px 0 12px; margin-bottom: 16px; }
    .is-jft-single .jft-exam-heading { flex-basis: 100%; }
    .is-jft-single .jft-map-trigger { min-height: 44px; }
    .is-jft-single .jft-exam-controls { width: 100%; justify-content: space-between; }
    .is-jft-single .jft-exam-controls .et-sidebar-timer {
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
    }
    .is-jft-single .jft-exam-controls .et-sidebar-timer-label { font-size: 10px; }
    .is-jft-single .jft-exam-controls .et-sidebar-submit { min-height: 44px; }
    .is-jft-single:not(.is-embedded) .et-layout > .et-sidebar { order: 0; margin-bottom: 0; }
    .is-jft-single .jft-nav-panels :is(.jft-section-journey, .jft-question-map) { padding: 12px; }
    .is-jft-single .jft-section-journey .et-section-picker {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        justify-content: stretch;
    }
    .is-jft-single .jft-section-journey .et-section-card {
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
    }
    .is-jft-single .et-question-tools {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: minmax(0, 1fr);
        align-items: stretch;
        gap: 6px;
        padding-inline-start: 0;
    }
    .is-jft-single .et-question-tools .et-question-tool {
        min-width: 0;
        min-height: 48px;
        justify-content: center;
        gap: 4px;
        padding: 6px;
        border-radius: 9px;
        font-size: 11px;
        line-height: 1.25;
        text-align: center;
    }
    .is-jft-single .et-question-tools .et-question-tool i { flex-shrink: 0; }
    .is-jft-single .jft-question-map .et-nav-grid { grid-template-columns: repeat(auto-fill, minmax(44px, 1fr)); }
    .is-jft-single .et-nav-item { min-height: 44px; }
    .jft-step-actions {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: minmax(0, 1fr);
        gap: 8px;
        width: 100%;
        margin-left: 0;
    }
    .is-jft-single .jft-step-actions .jft-step-btn {
        min-width: 0;
        justify-content: center;
        padding-inline: 4px;
        font-size: 12px;
        white-space: nowrap;
    }
    .jft-dialog { padding: 14px; max-height: 85dvh; }
}
</style>
<dialog class="jft-dialog" id="jftQuestionMapDialog" aria-labelledby="jftQuestionMapTitle">
    <div class="jft-dialog-heading">
        <h2 id="jftQuestionMapTitle">Danh sách câu</h2>
        <button type="button" class="jft-dialog-close" data-jft-close aria-label="Đóng danh sách câu">&times;</button>
    </div>
    <p data-jft-map-progress></p>
    <div class="et-nav-legend">
        <div><i class="et-nav-dot is-answered" aria-hidden="true"></i> Đã làm</div>
        <div><i class="et-nav-dot" aria-hidden="true"></i> Chưa làm</div>
        <div><i class="et-nav-dot is-flagged" aria-hidden="true"></i> Xem lại</div>
    </div>
    <div data-jft-map-groups></div>
</dialog>
<dialog class="jft-dialog" id="jftLanguageDialog" aria-labelledby="jftLanguageTitle">
    <div class="jft-dialog-heading">
        <h2 id="jftLanguageTitle">Ngôn ngữ câu hỏi</h2>
        <button type="button" class="jft-dialog-close" data-jft-close aria-label="Đóng chọn ngôn ngữ">&times;</button>
    </div>
    <div class="jft-language-list" data-jft-language-choices></div>
</dialog>
<dialog class="jft-dialog" id="jftReviewDialog" aria-labelledby="jftReviewTitle">
    <div class="jft-dialog-heading">
        <h2 id="jftReviewTitle"></h2>
        <button type="button" class="jft-dialog-close" data-jft-close aria-label="Đóng xem lại câu">&times;</button>
    </div>
    <p data-jft-review-section></p>
    <div class="jft-review-content" data-jft-review-content></div>
    <button type="button" class="et-question-tool" data-jft-review-back>Về danh sách câu</button>
</dialog>
<script>
(function () {
    const HIDDEN_CLASS = 'jft-step-hidden';
    const originalActivateSectionScreen = activateSectionScreen;
    const originalRestoreInitialDraft = restoreInitialDraft;
    const originalUpdateProgress = updateProgress;
    const questionProgress = document.querySelector('[data-jft-question-progress]');
    const mapDialog = document.getElementById('jftQuestionMapDialog');
    const languageDialog = document.getElementById('jftLanguageDialog');
    const reviewDialog = document.getElementById('jftReviewDialog');
    let activeStepKey = '';
    let isStepSaving = false;
    let preferredLanguage = '';

    function getSteps() {
        return getQuestionElements().map(function (question) {
            return {key: question.id, question};
        });
    }

    function getActiveStep() {
        return getSteps().find(function (step) {
            return step.key === activeStepKey;
        }) || null;
    }

    function applyPromptLanguage(prompt) {
        const template = [...prompt.querySelectorAll('template[data-jft-language]')].find(function (item) {
            return item.dataset.jftLanguage === preferredLanguage;
        });
        const selected = prompt.querySelector('[data-jft-prompt-selected]');

        prompt.querySelector('[data-jft-prompt-default]').hidden = !!template;
        selected.hidden = !template;
        selected.lang = template && preferredLanguage !== 'original' ? preferredLanguage : '';
        selected.replaceChildren(...(template ? [template.content.cloneNode(true)] : []));
    }

    function openLanguages(prompt) {
        const choices = languageDialog.querySelector('[data-jft-language-choices]');
        choices.replaceChildren();

        const templates = [...prompt.querySelectorAll('template[data-jft-language]')];
        const currentLanguage = templates.some(item => item.dataset.jftLanguage === preferredLanguage)
            ? preferredLanguage : prompt.dataset.defaultLanguage;

        templates.forEach(function (template) {
            const code = template.dataset.jftLanguage;
            const button = document.createElement('button');
            const label = document.createElement('strong');
            const text = document.createElement('small');
            button.type = 'button';
            button.className = 'jft-language-choice';
            button.setAttribute('aria-pressed', String(code === currentLanguage));
            label.textContent = template.dataset.label;
            text.lang = code === 'original' ? '' : code;
            text.textContent = template.content.textContent.trim();
            button.append(label, text);
            button.addEventListener('click', function () {
                preferredLanguage = code;
                applyPromptLanguage(prompt);
                languageDialog.close();
            });
            choices.appendChild(button);
        });
        languageDialog.showModal();
    }

    function openReviewedQuestion(question, number, screen) {
        const content = reviewDialog.querySelector('[data-jft-review-content]');
        const copy = question.cloneNode(true);
        const groupId = question.closest('[data-step-group-member]')?.dataset.stepGroupMember;
        const context = question.closest('.et-group-block')?.querySelector('.et-group-header-content')
            || (groupId && screen.querySelector('.et-mondai-context[data-step-group="' + CSS.escape(groupId) + '"] .et-mondai-context-content'));
        copy.removeAttribute('id');
        copy.removeAttribute('data-question-number');
        copy.classList.remove(HIDDEN_CLASS);
        const prompt = copy.querySelector('[data-jft-prompt]');
        if (prompt) {
            applyPromptLanguage(prompt);
        }
        copy.querySelectorAll('button, audio, video, iframe, .et-question-tools, .et-audio-card, .et-exam-audio-player').forEach(element => element.remove());
        copy.querySelectorAll('[id], [for], [name], [form], [onclick], [onchange], [oninput]').forEach(function (element) {
            ['id', 'for', 'name', 'form', 'onclick', 'onchange', 'oninput'].forEach(attribute => element.removeAttribute(attribute));
        });
        copy.querySelectorAll('input, textarea, select').forEach(element => { element.disabled = true; });
        reviewDialog.querySelector('h2').textContent = 'Xem lại câu ' + number;
        reviewDialog.querySelector('[data-jft-review-section]').textContent = screen.dataset.sectionName + ' · Phần đã nộp';
        content.replaceChildren(...(context ? [context.cloneNode(true), copy] : [copy]));
        mapDialog.close();
        reviewDialog.showModal();
    }

    function openQuestionMap() {
        const currentScreen = getCurrentSectionScreen();
        const groups = mapDialog.querySelector('[data-jft-map-groups]');
        const screens = hasSectionScreens ? sectionScreens : [null];
        let number = 0;
        let answered = 0;
        groups.replaceChildren();

        screens.forEach(function (screen) {
            const questions = screen
                ? [...screen.querySelectorAll('.et-question[data-question-number]')]
                : getQuestionElements();
            if (!questions.length) {
                return;
            }
            const group = document.createElement('section');
            const heading = document.createElement('h3');
            const grid = document.createElement('div');
            const available = !screen || screen === currentScreen;
            const submitted = !available && Number(screen.dataset.sectionIndex) < Number(currentScreen?.dataset.sectionIndex);
            group.className = 'jft-map-group';
            grid.className = 'et-nav-grid';
            heading.textContent = screen?.dataset.sectionName || 'Câu hỏi';
            group.appendChild(heading);
            if (!available) {
                const status = document.createElement('p');
                status.textContent = submitted ? 'Phần đã nộp · Có thể xem lại' : 'Phần chưa mở';
                group.appendChild(status);
            }

            questions.forEach(function (question) {
                const button = document.createElement('button');
                const isAnswered = isQuestionAnswered(question);
                const flagged = isQuestionFlagged(extractQuestionId(question));
                const active = activeStepKey === question.id;
                const questionNumber = ++number;
                answered += Number(isAnswered);
                button.type = 'button';
                button.disabled = (!available && !submitted) || isStepSaving;
                button.className = 'et-nav-item';
                button.textContent = questionNumber;
                button.classList.toggle('is-answered', isAnswered);
                button.classList.toggle('is-flagged', flagged);
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-label', 'Câu ' + questionNumber + ', ' + (isAnswered ? 'đã làm' : 'chưa làm') + (flagged ? ', xem lại' : ''));
                if (active) {
                    button.setAttribute('aria-current', 'step');
                }
                button.addEventListener('click', function () {
                    if (submitted) {
                        openReviewedQuestion(question, questionNumber, screen);
                        return;
                    }
                    mapDialog.close();
                    scrollToQuestion(question);
                });
                grid.appendChild(button);
            });
            group.appendChild(grid);
            groups.appendChild(group);
        });
        mapDialog.querySelector('[data-jft-map-progress]').textContent = 'Đã làm ' + answered + '/' + number + ' câu. Chọn một số để mở câu hỏi.';
        mapDialog.showModal();
    }

    function resolveResumeStep() {
        const steps = getSteps();

        return steps.find(function (step) {
            return !isQuestionAnswered(step.question);
        }) || steps[0] || null;
    }

    function stopHiddenAudio() {
        const controller = activeExamAudioController;

        if (!controller || controller.audio.paused) {
            return;
        }

        const isVisible = (controller.states || []).some(function (state) {
            return state.root.offsetParent !== null;
        });

        if (isVisible) {
            return;
        }

        // The player resumes on every pause event unless recoveringPause is set.
        controller.recoveringPause = true;
        controller.audio.addEventListener('pause', function () {
            controller.recoveringPause = false;
            controller.lastAllowedTime = 0;
            controller.audio.currentTime = 0;
            activeExamAudioController = null;
            syncSharedExamAudioUi(controller);
        }, {once: true});
        controller.audio.pause();
    }

    function applyStepVisibility(step) {
        const list = step.question.closest('.et-questions-list');
        const groupHost = step.question.closest('[data-step-group-member]');
        const groupId = groupHost ? groupHost.dataset.stepGroupMember : '';
        const containsStep = function (element) {
            return element.contains(step.question);
        };

        list.querySelectorAll('.et-question[data-question-number], .et-audio-group, .et-group-block, .et-mondai-block').forEach(function (element) {
            element.classList.toggle(HIDDEN_CLASS, !containsStep(element));
        });
        list.querySelectorAll('.et-mondai-title-box').forEach(function (title) {
            const block = title.nextElementSibling;

            title.classList.toggle(HIDDEN_CLASS, !(block && containsStep(block)));
        });
        list.querySelectorAll('[data-step-group]').forEach(function (element) {
            element.classList.toggle(HIDDEN_CLASS, element.dataset.stepGroup !== groupId);
        });
    }

    function syncStepButtons() {
        const step = getActiveStep();
        const canAnswer = !!step && (draftConfig.previewMode || isQuestionAnswered(step.question));
        const hasPrevious = getQuestionElements().some(function (question, index) {
            return index > 0 && question.id === activeStepKey;
        });

        document.querySelectorAll('[data-jft-step-previous]').forEach(function (button) {
            button.disabled = isStepSaving || !hasPrevious;
        });
        document.querySelectorAll('[data-jft-step-answer]').forEach(function (button) {
            button.disabled = isStepSaving || !canAnswer;
        });
        document.querySelectorAll('[data-jft-step-skip]').forEach(function (button) {
            button.disabled = isStepSaving || !step;
        });
    }

    function showStep(step, shouldScroll = true) {
        if (!step) {
            return;
        }

        activeStepKey = step.key;
        applyStepVisibility(step);
        const prompt = step.question.querySelector('[data-jft-prompt]');
        if (prompt) {
            applyPromptLanguage(prompt);
        }
        if (questionProgress) {
            const questions = getQuestionElements();
            const position = questions.indexOf(step.question) + 1;
            const sectionName = getCurrentSectionScreen()?.dataset.sectionName;
            questionProgress.textContent = 'Câu ' + position + '/' + questions.length + (sectionName ? ' · ' + sectionName : '');
        }
        stopHiddenAudio();
        setActiveNavigatorItem(step.question.id);
        syncMobileAudioDock();
        syncStepButtons();

        if (shouldScroll) {
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    }

    function finishCurrentSection() {
        const screen = getCurrentSectionScreen();
        const finishButton = screen
            ? screen.querySelector('.et-section-actions .et-section-next-btn:not(.jft-step-btn), .et-section-actions .btn-submit')
            : document.querySelector('#examForm .et-actions .btn-submit');

        if (finishButton && !finishButton.disabled) {
            finishButton.click();
        }
    }

    function goToNextStep() {
        const steps = getSteps();
        const currentIndex = steps.findIndex(function (step) {
            return step.key === activeStepKey;
        });

        if (currentIndex < 0) {
            showStep(resolveResumeStep());

            return;
        }

        if (steps[currentIndex + 1]) {
            showStep(steps[currentIndex + 1]);

            return;
        }

        finishCurrentSection();
    }

    async function answerAndContinue() {
        if (isStepSaving) {
            return;
        }

        isStepSaving = true;
        syncStepButtons();
        const saved = await saveDraftToServer(buildDraftAnswers(), true);
        isStepSaving = false;
        syncStepButtons();

        if (saved && saved.ok) {
            goToNextStep();
        }
    }

    function mountStepButtons() {
        document.querySelectorAll(hasSectionScreens ? '[data-section-screen] .et-section-actions' : '#examForm .et-actions').forEach(function (actions) {
            const wrapper = document.createElement('div');

            wrapper.className = 'jft-step-actions';
            wrapper.innerHTML = '<button type="button" class="et-submit-btn et-submit-btn-secondary jft-step-btn" data-jft-step-previous disabled>Câu trước</button>'
                + '<button type="button" class="et-submit-btn et-submit-btn-secondary jft-step-btn" data-jft-step-skip>Bỏ qua</button>'
                + '<button type="button" class="et-section-next-btn jft-step-btn" data-jft-step-answer disabled>Trả lời</button>';
            wrapper.querySelector('[data-jft-step-previous]').addEventListener('click', function () {
                const steps = getSteps();
                const index = steps.findIndex(step => step.key === activeStepKey);
                showStep(steps[index - 1]);
            });
            wrapper.querySelector('[data-jft-step-skip]').addEventListener('click', goToNextStep);
            wrapper.querySelector('[data-jft-step-answer]').addEventListener('click', answerAndContinue);
            actions.appendChild(wrapper);
        });
    }

    activateSectionScreen = function (sectionCode, shouldScrollToTop = true) {
        originalActivateSectionScreen(sectionCode, shouldScrollToTop);
        showStep(getActiveStep() || resolveResumeStep(), false);
    };

    restoreInitialDraft = function () {
        originalRestoreInitialDraft();
        activeStepKey = '';
        showStep(resolveResumeStep(), false);
    };

    updateProgress = function () {
        originalUpdateProgress();
        syncStepButtons();
    };

    scrollToQuestion = function (target) {
        showStep(getSteps().find(function (step) {
            return step.key === target.id;
        }));
    };

    syncActiveQuestionFromScroll = function () {
        const step = getActiveStep();

        if (step && !navigatorButtons.some(function (button) {
            return button.classList.contains('is-active') && step.question.id === button.dataset.target;
        })) {
            setActiveNavigatorItem(step.question.id);
        }
    };

    document.querySelector('.jft-map-trigger').addEventListener('click', openQuestionMap);

    document.querySelectorAll('[data-jft-open-languages]').forEach(function (button) {
        const prompt = button.closest('[data-jft-prompt]');
        const tools = button.closest('[data-question-number]')?.querySelector('.et-question-tools');
        if (tools) {
            tools.appendChild(button);
        }
        button.addEventListener('click', function () {
            openLanguages(prompt);
        });
    });
    reviewDialog.querySelector('[data-jft-review-back]').addEventListener('click', function () {
        reviewDialog.close();
        openQuestionMap();
    });
    reviewDialog.addEventListener('close', function () {
        reviewDialog.querySelector('[data-jft-review-content]').replaceChildren();
    });
    [mapDialog, languageDialog, reviewDialog].forEach(function (dialog) {
        dialog.querySelector('[data-jft-close]').addEventListener('click', function () {
            dialog.close();
        });
    });
    mountStepButtons();
})();
</script>
