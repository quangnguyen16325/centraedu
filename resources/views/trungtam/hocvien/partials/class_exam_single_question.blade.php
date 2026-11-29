<style>
.is-jft-single .jft-step-hidden { display: none !important; }
.is-jft-single .et-section-actions .et-section-next-btn:not(.jft-step-btn),
.is-jft-single .et-section-actions .btn-submit { display: none; }
.jft-step-actions { display: flex; gap: 12px; margin-left: auto; flex-wrap: wrap; }
.jft-step-actions .jft-step-btn:disabled { opacity: .5; cursor: not-allowed; }
.is-jft-single .et-audio-group > div .et-rich-content {
    max-height: 36vh;
    overflow-y: auto;
}
@media (min-width: 769px) {
    .is-jft-single .et-audio-group > div .et-rich-content {
        position: sticky;
        top: 16px;
        z-index: 2;
    }
}
@media (max-width: 768px) {
    .jft-step-actions { width: 100%; margin-left: 0; }
    .jft-step-actions .jft-step-btn { flex: 1 1 0; justify-content: center; }
    .is-jft-single .et-audio-group > .et-rich-content,
    .is-jft-single .et-mondai-context-content,
    .is-jft-single .et-group-header-content { max-height: 38vh; overflow-y: auto; }
}
</style>
<script>
(function () {
    const HIDDEN_CLASS = 'jft-step-hidden';
    const originalActivateSectionScreen = activateSectionScreen;
    const originalRestoreInitialDraft = restoreInitialDraft;
    const originalUpdateProgress = updateProgress;
    let activeStepKey = '';
    let isStepSaving = false;

    function resolveStepKey(question) {
        return question.id;
    }

    function getSteps() {
        const steps = [];

        getQuestionElements().forEach(function (question) {
            const key = resolveStepKey(question);
            const lastStep = steps[steps.length - 1];

            if (lastStep && lastStep.key === key) {
                lastStep.questions.push(question);

                return;
            }

            steps.push({key: key, questions: [question]});
        });

        return steps;
    }

    function getActiveStep() {
        return getSteps().find(function (step) {
            return step.key === activeStepKey;
        }) || null;
    }

    function resolveResumeStep() {
        const steps = getSteps();

        return steps.find(function (step) {
            return step.questions.some(function (question) {
                return !isQuestionAnswered(question);
            });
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
        const list = step.questions[0].closest('.et-questions-list');
        const containsStep = function (element) {
            return step.questions.some(function (question) {
                return element.contains(question);
            });
        };

        list.querySelectorAll('.et-question[data-question-number], .et-audio-group, .et-group-block, .et-mondai-block').forEach(function (element) {
            element.classList.toggle(HIDDEN_CLASS, !containsStep(element));
        });
        list.querySelectorAll('.et-mondai-title-box').forEach(function (title) {
            const block = title.nextElementSibling;

            title.classList.toggle(HIDDEN_CLASS, !(block && containsStep(block)));
        });
    }

    function syncStepButtons() {
        const step = getActiveStep();
        const canAnswer = !!step && (draftConfig.previewMode || step.questions.every(isQuestionAnswered));

        document.querySelectorAll('[data-jft-step-answer]').forEach(function (button) {
            button.disabled = isStepSaving || !step;
        });
        document.querySelectorAll('[data-jft-step-previous]').forEach(function (button) {
            const steps = getSteps();
            const currentIndex = steps.findIndex(function (candidate) {
                return candidate.key === activeStepKey;
            });
            button.disabled = isStepSaving || currentIndex <= 0;
        });
    }

    function showStep(step, shouldScroll = true) {
        if (!step) {
            return;
        }

        activeStepKey = step.key;
        applyStepVisibility(step);
        stopHiddenAudio();
        setActiveNavigatorItem(step.questions[0].id);
        syncMobileAudioDock();
        syncStepButtons();

        if (shouldScroll) {
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    }

    function finishCurrentSection() {
        const screen = getCurrentSectionScreen();
        const sectionButton = screen
            ? screen.querySelector('.et-section-actions .et-section-next-btn:not(.jft-step-btn), .et-section-actions .btn-submit')
            : document.querySelector('#examForm .et-actions .btn-submit');
        const finishButton = sectionButton || document.getElementById('sidebarSubmitBtn');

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

    function goToPreviousStep() {
        const steps = getSteps();
        const currentIndex = steps.findIndex(function (step) {
            return step.key === activeStepKey;
        });

        if (currentIndex > 0) {
            showStep(steps[currentIndex - 1]);
        }
    }

    function continueStep() {
        const step = getActiveStep();

        if (step && step.questions.every(isQuestionAnswered)) {
            answerAndContinue();

            return;
        }

        goToNextStep();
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
            wrapper.innerHTML = '<button type="button" class="et-submit-btn et-submit-btn-secondary jft-step-btn" data-jft-step-previous>Câu trước</button>'
                + '<button type="button" class="et-section-next-btn jft-step-btn" data-jft-step-answer>Câu tiếp</button>';
            wrapper.querySelector('[data-jft-step-previous]').addEventListener('click', goToPreviousStep);
            wrapper.querySelector('[data-jft-step-answer]').addEventListener('click', continueStep);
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
        const key = resolveStepKey(target);

        showStep(getSteps().find(function (step) {
            return step.key === key;
        }));
        setActiveNavigatorItem(target.id);
    };

    syncActiveQuestionFromScroll = function () {
        const step = getActiveStep();

        if (step && !navigatorButtons.some(function (button) {
            return button.classList.contains('is-active') && step.questions.some(function (question) {
                return question.id === button.dataset.target;
            });
        })) {
            setActiveNavigatorItem(step.questions[0].id);
        }
    };

    mountStepButtons();
})();
</script>
