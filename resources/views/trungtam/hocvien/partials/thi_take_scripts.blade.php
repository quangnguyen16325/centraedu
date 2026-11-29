<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
@php
    $remaining = $currentSectionRemainingSeconds ?? null;

    if (!$hasSectionScreens) {
        $startTime = strtotime($attempt->started_at);
        $now = time();
        $elapsed = $now - $startTime;
        $durationSeconds = $exam->duration_minutes * 60;
        $remaining = $durationSeconds - $elapsed;

        if (!$teacherTrial && !empty($exam->end_time)) {
            $deadline = strtotime($exam->end_time);
            $timeUntilDeadline = $deadline - $now;
            if ($timeUntilDeadline < $remaining) {
                $remaining = $timeUntilDeadline;
            }
        }
    }

    if (($remaining ?? 0) < 0) {
        $remaining = 0;
    }
@endphp
let totalSeconds = {{ $remaining }};
const timerDisplays = Array.from(document.querySelectorAll('[data-countdown-display], #timer'));
const hasSectionScreens = @json($hasSectionScreens);
const usesJftSharedTimer = @json($isJftSingleQuestion && ($examConfig['jft_timing_mode'] ?? 'sections') === 'whole_exam');
let sectionState = @json($sectionState);
const sectionRuntime = @json($sectionRuntime->values()->all());
const sectionScreens = Array.from(document.querySelectorAll('[data-section-screen]'));
const sectionPickerCards = Array.from(document.querySelectorAll('[data-section-picker-card]'));
const mobileSubmitButton = document.getElementById('mobileSubmitBtn');
const sidebarSubmitButton = document.getElementById('sidebarSubmitBtn');
const draftConfig = {
    attemptId: {{ (int) $attemptId }},
    examId: {{ (int) $exam->id }},
    saveUrl: @json($draftSaveUrl ?? route('center.hv.exam.draft', ['id' => $exam->id])),
    storageKey: @json('center_exam_draft_' . $attemptId),
    serverAnswers: @json($savedAnswers ?? []),
    initialFlaggedQuestionIds: @json($flaggedQuestionIds ?? []),
    previewMode: @json((bool) $previewMode),
    csrfToken: document.querySelector('#examForm input[name="_token"]').value,
    guestAccessToken: @json($guestAccessToken ?? null)
};

@if(!$previewMode || $teacherTrial)
const interval = setInterval(function() {
    if (isListeningPrepTimerPaused()) {
        return;
    }

    if (totalSeconds <= 0) {
        totalSeconds = 0;

        if (hasSectionScreens && !usesJftSharedTimer) {
            if (!isSectionAdvancing && !sectionAdvanceRetryRequired && !isConfirmedExamSubmit) {
                autoAdvanceSection(true);
            }
        } else {
            clearInterval(interval);
            alert('⏰ Hết giờ! Bài thi sẽ được tự động nộp.');
            submitExamFormBypassModal();
        }
        return;
    }

    totalSeconds--;

    const m = Math.floor(totalSeconds / 60);
    const s = totalSeconds % 60;
    const timerText = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;

    timerDisplays.forEach(function (timerDisplay) {
        timerDisplay.textContent = timerText;
    });

    if (totalSeconds <= 300) {
        timerDisplays.forEach(function (timerDisplay) {
            timerDisplay.classList.add('warning');
        });
    } else {
        timerDisplays.forEach(function (timerDisplay) {
            timerDisplay.classList.remove('warning');
        });
    }
}, 1000);
@endif

let totalQ = {{ $initialQuestionTotal }};
const navigatorEl = document.getElementById('questionNavigator');
const mobileAudioDock = document.getElementById('mobileAudioDock');
const mobileAudioDockInner = document.getElementById('mobileAudioDockInner');

const headerDurationMeta = document.getElementById('headerDurationMeta');
const reviewMetaInputs = document.getElementById('reviewMetaInputs');
const navFlaggedCount = document.getElementById('navFlaggedCount');
let navigatorButtons = [];
let isApplyingDraft = false;
let draftSaveTimer = null;
let draftSaveInFlight = false;
let draftSavePromise = null;
let sectionAdvanceRetryRequired = false;
let queuedDraftSave = false;
let flaggedQuestionIds = new Set();
let lastServerDraftHash = buildDraftSnapshotHash(draftConfig.serverAnswers || {}, {
    flagged_question_ids: draftConfig.initialFlaggedQuestionIds || []
});
let isConfirmedExamSubmit = false;
let isSectionAdvancing = false;
let lastSectionAdvanceWasTimeout = false;
let listeningPrepOpenedAtMs = null;
let isSavingListeningPrepPause = false;
const examSubmitModal = document.getElementById('examSubmitModal');
const examSubmitDialog = document.getElementById('examSubmitDialog');
const examSubmitTitle = document.getElementById('examSubmitTitle');
const examSubmitMessage = document.getElementById('examSubmitMessage');
const examSubmitAnswered = document.getElementById('examSubmitAnswered');
const examSubmitUnanswered = document.getElementById('examSubmitUnanswered');
const examSubmitNote = document.getElementById('examSubmitNote');
const examSubmitCancel = document.getElementById('examSubmitCancel');
const examSubmitConfirm = document.getElementById('examSubmitConfirm');
const sectionTransitionModal = document.getElementById('sectionTransitionModal');
const sectionTransitionDialog = document.getElementById('sectionTransitionDialog');
const sectionTransitionTitle = document.getElementById('sectionTransitionTitle');
const sectionTransitionConfirm = document.getElementById('sectionTransitionConfirm');
const sectionTransitionMessage = document.getElementById('sectionTransitionMessage');
const listeningAudioTestButton = document.getElementById('listeningAudioTestButton');
const listeningAudioTest = document.getElementById('listeningAudioTest');
const listeningAudioTestStatus = document.getElementById('listeningAudioTestStatus');
const listeningSoundWave = document.getElementById('listeningSoundWave');
const imageLightbox = document.getElementById('imageLightbox');
const imageLightboxPreview = document.getElementById('imageLightboxPreview');
const imageLightboxClose = document.getElementById('imageLightboxClose');
const layoutEl = document.querySelector('.et-layout');
const sidebarEl = document.querySelector('.et-sidebar');
const navCardEl = document.querySelector('.et-nav-card');
const navDrawerToggle = document.getElementById('navDrawerToggle');
const navDrawerClose = document.getElementById('navDrawerClose');
const navDrawerBackdrop = document.getElementById('navDrawerBackdrop');
let activeDockedAudioRoot = null;
let activeExamAudioController = null;
const examAudioControllerRegistry = new Map();

function openPreviewImageLightbox(src, alt) {
    if (!imageLightbox || !imageLightboxPreview || !src) {
        return;
    }

    imageLightboxPreview.src = src;
    imageLightboxPreview.alt = alt || 'Anh phong to';
    imageLightbox.classList.add('is-open');
    imageLightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closePreviewImageLightbox() {
    if (!imageLightbox || !imageLightboxPreview) {
        return;
    }

    imageLightbox.classList.remove('is-open');
    imageLightbox.setAttribute('aria-hidden', 'true');
    imageLightboxPreview.src = '';
    document.body.style.overflow = '';
}

function installPreviewImageZoom() {
    const previewImages = document.querySelectorAll(
        '.et-rich-content img, .et-mondai-context-content img, .et-mondai-intro-content img, .et-audio-illustration-image, .et-question-support-media-image'
    );

    previewImages.forEach(function (image) {
        if (image.dataset.zoomReady === '1') {
            return;
        }

        image.dataset.zoomReady = '1';
        image.classList.add('et-preview-zoomable');
        image.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            openPreviewImageLightbox(image.getAttribute('src'), image.getAttribute('alt'));
        });
    });
}

function formatAudioPlayerTime(totalSeconds) {
    const safeSeconds = Math.max(0, Math.floor(Number(totalSeconds) || 0));
    const minutes = Math.floor(safeSeconds / 60).toString().padStart(2, '0');
    const seconds = (safeSeconds % 60).toString().padStart(2, '0');

    return minutes + ':' + seconds;
}

function getCurrentSectionIndex() {
    if (!sectionState || !Array.isArray(sectionState.sections)) {
        return 0;
    }

    return Math.max(0, parseInt(sectionState.current_section_index || 0, 10) || 0);
}

function getCurrentSectionState() {
    if (!sectionState || !Array.isArray(sectionState.sections)) {
        return null;
    }

    return sectionState.sections[getCurrentSectionIndex()] || null;
}

function getCurrentSectionScreen() {
    const currentSection = getCurrentSectionState();

    if (!currentSection) {
        return null;
    }

    return document.querySelector('[data-section-screen][data-section-code="' + currentSection.section_code + '"]');
}

function setTimerDisplay(seconds) {
    const safeSeconds = Math.max(0, parseInt(seconds || 0, 10) || 0);
    const minutes = Math.floor(safeSeconds / 60);
    const remainder = safeSeconds % 60;

    timerDisplays.forEach(function (timerDisplay) {
        timerDisplay.textContent = String(minutes).padStart(2, '0') + ':' + String(remainder).padStart(2, '0');
        timerDisplay.classList.toggle('warning', safeSeconds <= 300);
    });
}

function syncSectionJourneyUi() {
    if (!hasSectionScreens) {
        return;
    }

    const currentSection = getCurrentSectionState();

    sectionPickerCards.forEach(function (card) {
        const sectionCode = card.dataset.sectionCode;
        const section = Array.isArray(sectionState?.sections)
            ? sectionState.sections.find(function (item) {
                return item.section_code === sectionCode;
            })
            : null;
        const status = section?.status || 'pending';
        const badge = card.querySelector('.et-section-card-badge');
        const label = status === 'active'
            ? 'Đang làm'
            : (status === 'locked' ? 'Đã làm' : 'Chưa làm');

        card.classList.toggle('is-active', status === 'active');
        card.classList.toggle('is-locked', status === 'locked');
        card.classList.toggle('is-pending', status !== 'active' && status !== 'locked');
        card.setAttribute('aria-disabled', status === 'locked' ? 'true' : 'false');

        if (card.closest('.jft-section-journey')) {
            if (status === 'active') {
                card.setAttribute('aria-current', 'step');
            } else {
                card.removeAttribute('aria-current');
            }
        }

        if (badge) {
            badge.textContent = label;
        }
    });

}

function syncSectionHeaderUi(screen) {
    if (!hasSectionScreens || !screen) {
        return;
    }

    const questionTotal = screen.querySelectorAll('.et-question[data-question-number]').length
        || parseInt(screen.dataset.questionTotal || '0', 10)
        || 0;
    const durationSeconds = parseInt(screen.dataset.durationSeconds || '0', 10) || 0;
    const isLastScreen = screen.dataset.isLast === '1';
    const sectionSubmitLabel = @json($isJftSingleQuestion) ? 'Nộp phần này' : (isLastScreen ? 'Nộp bài' : 'Nộp phần này');

    totalQ = questionTotal;



    if (headerDurationMeta && !usesJftSharedTimer) {
        headerDurationMeta.innerHTML = '<i class="fa fa-clock-o"></i> ' + Math.max(1, Math.ceil(durationSeconds / 60)) + ' phút';
    }

    if (mobileSubmitButton) {
        mobileSubmitButton.type = isLastScreen ? 'submit' : 'button';
        if (isLastScreen) {
            delete mobileSubmitButton.dataset.submitIntent;
        } else {
            mobileSubmitButton.dataset.submitIntent = 'section';
        }
        mobileSubmitButton.textContent = draftConfig.previewMode
            ? (@json($teacherTrial) ? sectionSubmitLabel : 'Chỉ xem')
            : sectionSubmitLabel;
    }

    if (sidebarSubmitButton) {
        sidebarSubmitButton.type = isLastScreen ? 'submit' : 'button';
        if (isLastScreen) {
            delete sidebarSubmitButton.dataset.submitIntent;
        } else {
            sidebarSubmitButton.dataset.submitIntent = 'section';
        }
        sidebarSubmitButton.innerHTML = draftConfig.previewMode
            ? '<i class="fa fa-paper-plane"></i> ' + (@json($teacherTrial) ? sectionSubmitLabel : @js($previewAudience) + ' chỉ được xem')
            : '<i class="fa fa-paper-plane"></i> ' + sectionSubmitLabel;
    }
}

function activateSectionScreen(sectionCode, shouldScrollToTop = true) {
    if (!hasSectionScreens) {
        return;
    }

    sectionScreens.forEach(function (screen) {
        const isActive = screen.dataset.sectionCode === sectionCode;
        screen.hidden = !isActive;
        screen.classList.toggle('is-active', isActive);
    });

    const activeScreen = document.querySelector('[data-section-screen][data-section-code="' + sectionCode + '"]');
    syncSectionHeaderUi(activeScreen);
    syncSectionJourneyUi();
    if (activeScreen) {
        Array.from(activeScreen.querySelectorAll('.et-question[data-question-number]')).forEach(function (question) {
            syncChoiceStyles(question);
        });
    }
    renderNavigator();
    updateProgress();
    if (activeScreen && shouldScrollToTop) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    checkListeningSection();
}

function setExamAudioStatus(state, message, tone = '') {
    if (!state.status) {
        return;
    }

    state.status.textContent = message;
    state.status.classList.remove('is-warning', 'is-success');

    if (tone) {
        state.status.classList.add(tone);
    }
}

function getExamAudioController(state) {
    return state.controller || state;
}

function syncSharedExamAudioUi(controller) {
    (controller.states || []).forEach(function (playerState) {
        syncExamAudioUi(playerState);
    });
}

function updateExamAudioAvailability(state) {
    const controller = getExamAudioController(state);

    if (!state.playsLeft) {
        return;
    }

    if (controller.maxPlays > 0) {
        const remaining = Math.max(0, controller.maxPlays - controller.playsUsed);
        state.playsLeft.textContent = remaining > 0
            ? 'Còn ' + remaining + ' lượt phát cho audio này.'
            : 'Bạn đã dùng hết lượt phát cho audio này.';

        return;
    }

    state.playsLeft.textContent = 'Bạn có thể phát lại audio khi cần.';
}

function updateExamAudioProgress(state) {
    const controller = getExamAudioController(state);
    const audio = controller.audio;

    if (state.elapsed) {
        state.elapsed.textContent = formatAudioPlayerTime(audio.currentTime);
    }

    if (state.duration) {
        state.duration.textContent = formatAudioPlayerTime(audio.duration);
    }

    if (state.fill) {
        const ratio = audio.duration > 0
            ? Math.min(100, (audio.currentTime / audio.duration) * 100)
            : 0;
        state.fill.style.width = ratio + '%';
    }
}

function syncExamAudioUi(state) {
    const controller = getExamAudioController(state);
    const audio = controller.audio;

    if (!state.playButton || !state.playLabel) {
        return;
    }

    const hasReachedLimit = controller.maxPlays > 0 && controller.playsUsed >= controller.maxPlays;
    const isPlaying = !audio.paused && !audio.ended;

    state.root.classList.toggle('is-playing', isPlaying);
    state.root.classList.toggle('is-exhausted', hasReachedLimit && !isPlaying);

    if (isPlaying) {
        state.playButton.disabled = true;
        state.playLabel.textContent = 'Đang phát...';
        setExamAudioStatus(
            state,
            controller.maxPlays > 0
                ? 'Đang phát lần ' + controller.playsUsed + '/' + controller.maxPlays + '. Audio sẽ chạy liên tục đến hết bài.'
                : 'Đang phát audio. Audio sẽ chạy liên tục đến hết bài.'
        );
    } else if (hasReachedLimit) {
        state.playButton.disabled = true;
        state.playLabel.textContent = 'Đã hết lượt nghe';
        setExamAudioStatus(state, 'Audio đã dùng hết lượt phát được cấu hình.', 'is-warning');
    } else if (controller.hasStarted) {
        state.playButton.disabled = false;
        state.playLabel.textContent = 'Phát lại audio';
        setExamAudioStatus(state, 'Audio đã phát xong. Bạn có thể phát lại nếu vẫn còn lượt.');
    } else {
        state.playButton.disabled = false;
        state.playLabel.textContent = 'Phát audio';
        setExamAudioStatus(state, 'Chưa phát audio.');
    }

    updateExamAudioAvailability(state);
    updateExamAudioProgress(state);
}

function initExamAudioPlayers() {
    const playerRoots = Array.from(document.querySelectorAll('[data-exam-audio-player]'));

    playerRoots.forEach(function (root) {
        if (root.dataset.initialized === '1') {
            return;
        }

        const audio = root.querySelector('[data-audio-media]');
        const playButton = root.querySelector('[data-audio-play-btn]');
        const playLabel = root.querySelector('[data-audio-play-label]');
        const status = root.querySelector('[data-audio-status]');
        const playsLeft = root.querySelector('[data-audio-plays-left]');
        const progressTrack = root.querySelector('[data-audio-progress-track]');
        const progressFill = root.querySelector('[data-audio-progress-fill]');
        const elapsed = root.querySelector('[data-audio-elapsed]');
        const duration = root.querySelector('[data-audio-duration]');

        if (!audio || !playButton || !playLabel || !status || !playsLeft || !progressTrack || !progressFill || !elapsed || !duration) {
            return;
        }

        const sharedKey = String(root.dataset.sharedKey || root.dataset.audioSrc || root.dataset.playerId || '').trim();
        let controller = examAudioControllerRegistry.get(sharedKey);

        if (!controller) {
            controller = {
                key: sharedKey,
                audio,
                maxPlays: Math.max(0, parseInt(root.dataset.maxPlays || '0', 10) || 0),
                lockSeek: root.dataset.lockSeek === '1',
                playsUsed: 0,
                hasStarted: false,
                lastAllowedTime: 0,
                recoveringPause: false,
                states: [],
                bound: false
            };

            examAudioControllerRegistry.set(sharedKey, controller);
        } else if (audio !== controller.audio) {
            audio.pause();
            audio.removeAttribute('src');
            audio.load();
        }

        const state = {
            root,
            playButton,
            playLabel,
            status,
            playsLeft,
            progressTrack,
            fill: progressFill,
            elapsed,
            duration,
            controller
        };

        controller.states.push(state);
        root.dataset.initialized = '1';
        updateExamAudioProgress(state);
        syncExamAudioUi(state);

        if (!controller.bound) {
            controller.bound = true;

            controller.audio.addEventListener('loadedmetadata', function () {
                syncSharedExamAudioUi(controller);
            });

            controller.audio.addEventListener('timeupdate', function () {
                controller.lastAllowedTime = Math.max(controller.lastAllowedTime, controller.audio.currentTime);
                syncSharedExamAudioUi(controller);
            });

            controller.audio.addEventListener('seeking', function () {
                if (!controller.lockSeek) {
                    return;
                }

                const maxAllowedTime = controller.lastAllowedTime + 0.2;

                if (controller.audio.currentTime > maxAllowedTime || controller.audio.currentTime < controller.lastAllowedTime - 0.4) {
                    controller.audio.currentTime = controller.lastAllowedTime;
                    syncSharedExamAudioUi(controller);
                    (controller.states || []).forEach(function (playerState) {
                        setExamAudioStatus(playerState, 'Thanh tua đang bị khóa cho audio này.', 'is-warning');
                    });
                }
            });

            controller.audio.addEventListener('pause', function () {
                if (controller.recoveringPause || controller.audio.ended) {
                    return;
                }

                controller.recoveringPause = true;
                const resumePlayback = controller.audio.play();

                if (resumePlayback && typeof resumePlayback.catch === 'function') {
                    resumePlayback.catch(function () {
                        (controller.states || []).forEach(function (playerState) {
                            setExamAudioStatus(playerState, 'Audio đang trong chế độ phát liên tục và không thể tạm dừng.', 'is-warning');
                        });
                    }).finally(function () {
                        controller.recoveringPause = false;
                        syncSharedExamAudioUi(controller);
                    });
                } else {
                    controller.recoveringPause = false;
                    syncSharedExamAudioUi(controller);
                }
            });

            controller.audio.addEventListener('play', function () {
                controller.hasStarted = true;
                activeExamAudioController = controller;
                syncSharedExamAudioUi(controller);
            });

            controller.audio.addEventListener('ended', function () {
                controller.lastAllowedTime = 0;

                if (activeExamAudioController === controller) {
                    activeExamAudioController = null;
                }

                syncSharedExamAudioUi(controller);
            });
        }

        progressTrack.addEventListener('click', function (event) {
            if (controller.lockSeek || !controller.audio.duration) {
                return;
            }

            const rect = progressTrack.getBoundingClientRect();
            const ratio = rect.width > 0 ? (event.clientX - rect.left) / rect.width : 0;
            const nextTime = Math.max(0, Math.min(controller.audio.duration, controller.audio.duration * ratio));

            controller.audio.currentTime = nextTime;
            controller.lastAllowedTime = nextTime;
            syncSharedExamAudioUi(controller);
        });

        playButton.addEventListener('click', function () {
            if (
                activeExamAudioController
                && activeExamAudioController !== controller
                && !activeExamAudioController.audio.paused
                && !activeExamAudioController.audio.ended
            ) {
                setExamAudioStatus(state, 'Một audio khác đang phát. Hãy chờ phát xong trước khi mở audio này.', 'is-warning');
                return;
            }

            if (controller.maxPlays > 0 && controller.playsUsed >= controller.maxPlays) {
                syncSharedExamAudioUi(controller);
                return;
            }

            if (
                controller.audio.ended
                || controller.audio.currentTime >= Math.max(0, (controller.audio.duration || 0) - 0.2)
            ) {
                controller.audio.currentTime = 0;
            }

            controller.playsUsed += 1;
            controller.lastAllowedTime = 0;
            syncSharedExamAudioUi(controller);

            const playback = controller.audio.play();

            if (playback && typeof playback.catch === 'function') {
                playback.catch(function () {
                    controller.playsUsed = Math.max(0, controller.playsUsed - 1);
                    if (controller.playsUsed === 0) {
                        controller.hasStarted = false;
                    }
                    setExamAudioStatus(state, 'Không thể phát audio lúc này. Vui lòng thử lại.', 'is-warning');
                    syncSharedExamAudioUi(controller);
                });
            }
        });
    });
}

function isMobileViewport() {
    return window.matchMedia('(max-width: 768px)').matches;
}

function getNumericCssVar(name) {
    const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    const parsed = parseFloat(value);

    return Number.isFinite(parsed) ? parsed : 0;
}

function getScrollOffset() {
    let offset = getNumericCssVar('--et-nav-offset') + 24;

    if (isMobileViewport() && mobileAudioDock && !mobileAudioDock.classList.contains('is-empty')) {
        offset += mobileAudioDock.offsetHeight + 12;
    }

    return offset;
}

function getQuestionElements() {
    if (!hasSectionScreens) {
        return getAllQuestionElements();
    }

    const currentScreen = getCurrentSectionScreen();

    if (!currentScreen) {
        return [];
    }

    return Array.from(currentScreen.querySelectorAll('.et-question[data-question-number]'));
}

function getAllQuestionElements() {
    return Array.from(document.querySelectorAll('.et-question[data-question-number]'));
}

function extractQuestionId(questionDiv) {
    return questionDiv.id.replace('q-', '');
}

function isPlainObject(value) {
    return !!value && typeof value === 'object' && !Array.isArray(value);
}

function hasMeaningfulAnswer(value) {
    if (Array.isArray(value)) {
        return value.length > 0;
    }

    if (isPlainObject(value)) {
        return Object.keys(value).length > 0;
    }

    return value !== null && value !== undefined && value !== '';
}

function findFieldsByName(questionDiv, fieldName) {
    return Array.from(questionDiv.querySelectorAll('[name]')).filter((field) => field.name === fieldName);
}

function extractNestedAnswerKey(fieldName, qId) {
    const prefix = 'answers[' + qId + '][';

    if (!fieldName.startsWith(prefix) || !fieldName.endsWith(']')) {
        return null;
    }

    return fieldName.slice(prefix.length, -1);
}

function collectQuestionAnswer(questionDiv) {
    const qId = extractQuestionId(questionDiv);
    const directName = 'answers[' + qId + ']';
    const checkboxName = directName + '[]';
    const radioInputs = findFieldsByName(questionDiv, directName).filter((field) => field.type === 'radio');

    if (radioInputs.length > 0) {
        const selectedInput = radioInputs.find((field) => field.checked);

        return selectedInput ? selectedInput.value : null;
    }

    const checkboxInputs = findFieldsByName(questionDiv, checkboxName).filter((field) => field.type === 'checkbox');

    if (checkboxInputs.length > 0) {
        const selectedValues = checkboxInputs.filter((field) => field.checked).map((field) => field.value);

        return selectedValues.length > 0 ? selectedValues : null;
    }

    const nestedFields = Array.from(questionDiv.querySelectorAll('[name^="answers[' + qId + ']["]'));

    if (nestedFields.length > 0) {
        const nestedAnswer = {};

        nestedFields.forEach((field) => {
            const key = extractNestedAnswerKey(field.name, qId);

            if (key === null || field.value === '') {
                return;
            }

            nestedAnswer[key] = field.value;
        });

        return Object.keys(nestedAnswer).length > 0 ? nestedAnswer : null;
    }

    const directFields = findFieldsByName(questionDiv, directName).filter((field) => field.type !== 'radio' && field.type !== 'checkbox' && field.type !== 'file');

    for (const field of directFields) {
        if (field.value !== '') {
            return field.value;
        }
    }

    return null;
}

function buildDraftAnswers() {
    const answers = {};

    getAllQuestionElements().forEach((questionDiv) => {
        const answer = collectQuestionAnswer(questionDiv);

        if (hasMeaningfulAnswer(answer)) {
            answers[extractQuestionId(questionDiv)] = answer;
        }
    });

    return answers;
}

function normalizeQuestionIds(questionIds) {
    return (Array.isArray(questionIds) ? questionIds : [])
        .map((questionId) => parseInt(questionId, 10) || 0)
        .filter((questionId, index, items) => questionId > 0 && items.indexOf(questionId) === index);
}

function buildReviewMeta() {
    return {
        flagged_question_ids: Array.from(flaggedQuestionIds).sort((left, right) => left - right)
    };
}

function buildDraftSnapshot(answers, reviewMeta = buildReviewMeta(), pendingSync = true) {
    return {
        attempt_id: draftConfig.attemptId,
        exam_id: draftConfig.examId,
        answers: answers,
        review_meta: reviewMeta,
        pending_sync: pendingSync,
        saved_at: new Date().toISOString()
    };
}

function buildDraftSnapshotHash(answers, reviewMeta = buildReviewMeta()) {
    return JSON.stringify({
        answers: answers || {},
        review_meta: reviewMeta || {}
    });
}

function syncReviewMetaInputs() {
    if (!reviewMetaInputs) {
        return;
    }

    reviewMetaInputs.innerHTML = '';
    buildReviewMeta().flagged_question_ids.forEach((questionId) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'review_meta[flagged_question_ids][]';
        input.value = String(questionId);
        reviewMetaInputs.appendChild(input);
    });
}

function persistDraftToLocalStorage(answers, reviewMeta = buildReviewMeta(), pendingSync = true) {
    if (draftConfig.previewMode) {
        return;
    }

    try {
        localStorage.setItem(draftConfig.storageKey, JSON.stringify(buildDraftSnapshot(answers, reviewMeta, pendingSync)));
    } catch (error) {
        window.ExamSubmission.report(error, 'draft_storage');
    }
}

function loadDraftFromLocalStorage() {
    try {
        const rawDraft = localStorage.getItem(draftConfig.storageKey);

        if (!rawDraft) {
            return {
                answers: {},
                review_meta: {}
            };
        }

        const parsedDraft = JSON.parse(rawDraft);

        return {
            answers: isPlainObject(parsedDraft?.answers) ? parsedDraft.answers : {},
            review_meta: isPlainObject(parsedDraft?.review_meta) ? parsedDraft.review_meta : {},
            pending_sync: parsedDraft?.pending_sync === true
        };
    } catch (error) {
        console.warn('Unable to read draft from localStorage.', error);

        return {
            answers: {},
            review_meta: {}
        };
    }
}

function scheduleDraftSave() {
    if (draftConfig.previewMode || isApplyingDraft || isConfirmedExamSubmit) {
        return;
    }

    const answers = buildDraftAnswers();
    const reviewMeta = buildReviewMeta();

    persistDraftToLocalStorage(answers, reviewMeta);

    window.clearTimeout(draftSaveTimer);
    draftSaveTimer = window.setTimeout(function () {
        saveDraftToServer(answers);
    }, 2000);
}

async function saveDraftToServer(answers, force = false, extraPayload = {}) {
    if (draftConfig.previewMode || isApplyingDraft || isConfirmedExamSubmit) {
        return {ok: true, skipped: true};
    }

    const draftAnswers = answers || buildDraftAnswers();
    const reviewMeta = buildReviewMeta();
    const draftHash = buildDraftSnapshotHash(draftAnswers, reviewMeta);

    persistDraftToLocalStorage(draftAnswers, reviewMeta);

    if (!force && draftHash === lastServerDraftHash) {
        persistDraftToLocalStorage(draftAnswers, reviewMeta, false);
        return {ok: true, skipped: true};
    }

    if (draftSaveInFlight) {
        if (force) {
            await draftSavePromise;
            return saveDraftToServer(buildDraftAnswers(), true, extraPayload);
        }
        queuedDraftSave = true;
        return {ok: true, queued: true};
    }

    draftSaveInFlight = true;

    draftSavePromise = (async () => {
        try {
            const responseData = await window.ExamSubmission.request(draftConfig.saveUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': draftConfig.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    attempt_id: draftConfig.attemptId,
                    exam_id: draftConfig.examId,
                    answers: draftAnswers,
                    review_meta: reviewMeta,
                    guest_access_token: draftConfig.guestAccessToken,
                    current_section_code: hasSectionScreens ? (getCurrentSectionState()?.section_code || null) : null,
                    ...extraPayload
                }),
                credentials: 'same-origin'
            }, extraPayload.section_action || 'draft_save');

            if (responseData.completed) return {ok: true, completed: true};
            const responsePayload = isPlainObject(responseData?.data)
                ? responseData.data
                : (isPlainObject(responseData) ? responseData : {});
            const normalizedAnswers = isPlainObject(responsePayload?.answers) ? responsePayload.answers : draftAnswers;
            const normalizedFlaggedQuestionIds = normalizeQuestionIds(responsePayload?.flagged_question_ids || reviewMeta.flagged_question_ids);

            const latestAnswers = buildDraftAnswers();
            const latestReviewMeta = buildReviewMeta();
            const hasNewerAnswers = buildDraftSnapshotHash(latestAnswers, latestReviewMeta) !== draftHash;
            lastServerDraftHash = buildDraftSnapshotHash(normalizedAnswers, {
                flagged_question_ids: normalizedFlaggedQuestionIds
            });
            if (hasNewerAnswers) {
                persistDraftToLocalStorage(latestAnswers, latestReviewMeta);
                queuedDraftSave = true;
            } else {
                applyFlaggedQuestionIds(normalizedFlaggedQuestionIds);
                persistDraftToLocalStorage(normalizedAnswers, {flagged_question_ids: normalizedFlaggedQuestionIds}, false);
                applyDraftAnswers(normalizedAnswers);
            }

            if (hasSectionScreens && isPlainObject(responsePayload?.section_state)) {
                applyServerSectionState(responsePayload.section_state, parseInt(responsePayload?.current_section_remaining_seconds || 0, 10) || 0);

                if (responsePayload?.exam_finished && extraPayload.section_action !== 'advance') {
                    submitExamFormBypassModal();
                }
            }

            if (!hasNewerAnswers) window.ExamSubmission.recover(extraPayload.section_action || 'draft_save');

            return {ok: true, data: responsePayload};
        } catch (error) {
            if (extraPayload.section_action !== 'advance') {
                window.ExamSubmission.showFailure(error, () => saveDraftToServer(buildDraftAnswers(), true, extraPayload));
            }
            return {ok: false, error: error};
        } finally {
            draftSaveInFlight = false;

            if (queuedDraftSave && !isConfirmedExamSubmit) {
                queuedDraftSave = false;
                window.setTimeout(function () {
                    saveDraftToServer(buildDraftAnswers(), true);
                }, 150);
            }
        }
    })();
    return draftSavePromise;
}

function setFieldValueByName(questionDiv, fieldName, value) {
    findFieldsByName(questionDiv, fieldName).forEach((field) => {
        if (field.type === 'radio' || field.type === 'checkbox') {
            field.checked = String(field.value) === String(value);

            return;
        }

        if (field === document.activeElement) {
            return;
        }

        field.value = value;
    });
}

function createRestoredMatchItem(text, id = '') {
    const item = document.createElement('div');
    item.className = 'match-item';
    item.textContent = text;

    if (id !== '') {
        item.dataset.id = id;
    }

    return item;
}

function restoreMatchingVisual(qId, rowId, answerId) {
    const zone = document.getElementById('drop-' + qId + '-' + rowId);

    if (!zone) {
        return;
    }

    zone.querySelectorAll('.match-item').forEach((item) => item.remove());
    const placeholder = zone.querySelector('span');
    const poolItem = Array.from(document.querySelectorAll('#pool-' + qId + ' .match-item')).find((item) => item.dataset.id === String(answerId));
    const label = poolItem ? poolItem.textContent.trim() : String(answerId);

    zone.appendChild(createRestoredMatchItem(label, String(answerId)));

    if (placeholder) {
        placeholder.style.display = 'none';
    }
}

function restoreBlankDropVisual(qId, blankId, value) {
    const zone = document.querySelector('#q-' + qId + ' .blank-drop-zone[data-bid="' + blankId + '"]');

    if (!zone) {
        return;
    }

    zone.querySelectorAll('.match-item').forEach((item) => item.remove());
    zone.appendChild(createRestoredMatchItem(String(value)));

    const placeholder = zone.querySelector('span');
    if (placeholder) {
        placeholder.style.display = 'none';
    }
}

function restoreHotspotVisual(qId, value) {
    if (!isPlainObject(value) || value.x === undefined || value.y === undefined) {
        return;
    }

    const marker = document.getElementById('hotspot-marker-' + qId);

    if (!marker) {
        return;
    }

    marker.style.left = value.x + '%';
    marker.style.top = value.y + '%';
    marker.style.display = 'block';
}

function restoreAudioVisual(qId, value) {
    const hiddenInput = document.getElementById('ans_input_' + qId);
    const previewContainer = document.getElementById('preview_container_' + qId);
    const previewAudio = document.getElementById('audio_preview_' + qId);

    if (!hiddenInput || !previewContainer || !previewAudio || !value) {
        return;
    }

    hiddenInput.value = value;
    previewAudio.src = value;
    previewContainer.style.display = 'block';
}

function updateFileStatus(qId, value, fileName = '') {
    const status = document.getElementById('file-status-' + qId);

    if (!status) {
        return;
    }

    if (!value) {
        status.style.display = 'none';
        status.textContent = '';

        return;
    }

    let label = fileName;

    if (!label) {
        if (typeof value === 'string' && value.startsWith('http')) {
            const rawSegment = value.split('/').pop().split('?')[0];
            try {
                label = decodeURIComponent(rawSegment);
            } catch (_) {
                label = rawSegment;
            }
        } else {
            label = 'Da co tep dinh kem trong ban nhap';
        }
    }

    status.style.display = 'block';
    status.textContent = '';
    const icon = document.createElement('i');
    icon.className = 'fa fa-paperclip';
    const strong = document.createElement('strong');
    strong.textContent = String(label);
    status.append(icon, document.createTextNode(' Tep hien tai: '), strong);
}

function applyDraftAnswers(answers) {
    if (!isPlainObject(answers) || Object.keys(answers).length === 0) {
        return false;
    }

    isApplyingDraft = true;

    Object.entries(answers).forEach(([qId, value]) => {
        const questionDiv = document.getElementById('q-' + qId);

        if (!questionDiv) {
            return;
        }

        const directName = 'answers[' + qId + ']';
        const checkboxName = directName + '[]';

        if (Array.isArray(value)) {
            findFieldsByName(questionDiv, checkboxName).forEach((field) => {
                field.checked = value.map(String).includes(String(field.value));
            });
        } else if (isPlainObject(value)) {
            Object.entries(value).forEach(([key, nestedValue]) => {
                setFieldValueByName(questionDiv, 'answers[' + qId + '][' + key + ']', nestedValue);
                restoreMatchingVisual(qId, key, nestedValue);
                restoreBlankDropVisual(qId, key, nestedValue);
            });

            restoreHotspotVisual(qId, value);
        } else {
            const directRadioFields = findFieldsByName(questionDiv, directName).filter((field) => field.type === 'radio');

            if (directRadioFields.length > 0) {
                directRadioFields.forEach((field) => {
                    field.checked = String(field.value) === String(value);
                });
            } else {
                setFieldValueByName(questionDiv, directName, value);
            }

            restoreAudioVisual(qId, value);

            const fileHiddenInput = document.getElementById('file-hidden-' + qId);
            if (fileHiddenInput) {
                fileHiddenInput.value = value;
                updateFileStatus(qId, value);
            }
        }
    });

    isApplyingDraft = false;

    getAllQuestionElements().forEach((questionDiv) => {
        syncChoiceStyles(questionDiv);
        syncQuestionToolStates(questionDiv);
    });

    updateProgress();

    return true;
}

function applyServerSectionState(nextSectionState, remainingSeconds = null) {
    if (!hasSectionScreens || !isPlainObject(nextSectionState)) {
        return;
    }

    const previousSectionCode = getCurrentSectionState()?.section_code || null;
    sectionState = nextSectionState;

    const currentSection = getCurrentSectionState();

    if (!currentSection) {
        return;
    }

    activateSectionScreen(currentSection.section_code, previousSectionCode !== currentSection.section_code);

    if (typeof remainingSeconds === 'number' && Number.isFinite(remainingSeconds)) {
        totalSeconds = Math.max(0, remainingSeconds);
        setTimerDisplay(totalSeconds);
    }

    lastSectionAdvanceWasTimeout = false;
}

function resetExamSubmissionState() {
    isConfirmedExamSubmit = false;
}

function submitExamFormBypassModal() {
    if (isConfirmedExamSubmit || (draftConfig.previewMode && !@json($teacherTrial))) return;
    if (@json($teacherTrial)) {
        isConfirmedExamSubmit = true;
        closeExamSubmitModal();
        closeSectionTransitionModal();
        document.getElementById('examForm').submit();
        return;
    }
    persistDraftToLocalStorage(buildDraftAnswers(), buildReviewMeta());
    syncReviewMetaInputs();
    isConfirmedExamSubmit = true;
    window.clearTimeout(draftSaveTimer);
    closeExamSubmitModal();
    closeSectionTransitionModal();
    return window.ExamSubmission.submit(document.getElementById('examForm'), () => {
        isConfirmedExamSubmit = true;
        persistDraftToLocalStorage(buildDraftAnswers(), buildReviewMeta());
        return draftSavePromise;
    }, resetExamSubmissionState);
}

async function autoAdvanceSection(triggeredByTimer = false) {
    if (!hasSectionScreens || draftConfig.previewMode || isConfirmedExamSubmit) {
        return;
    }

    if (isSectionAdvancing) {
        return;
    }

    isSectionAdvancing = true;
    sectionAdvanceRetryRequired = false;
    window.ExamSubmission.setBusy(true, 'Đang nộp phần thi');
    lastSectionAdvanceWasTimeout = triggeredByTimer;

    const currentSection = getCurrentSectionState();
    const previousSectionCode = currentSection?.section_code || null;

    if (!currentSection) {
        isSectionAdvancing = false;
        submitExamFormBypassModal();

        return;
    }

    try {
        const saved = await saveDraftToServer(buildDraftAnswers(), true, {
            section_action: 'advance',
            current_section_code: currentSection.section_code
        });

        if (!saved.ok) throw saved.error;
        if (saved.completed) return;
        const responseData = saved.data;

        if (responseData?.exam_finished) {
            alert('⏰ Phần cuối đã hết giờ. Bài thi sẽ được tự động nộp.');
            submitExamFormBypassModal();

            return;
        }

        const nextSectionCode = getCurrentSectionState()?.section_code || null;

        if (previousSectionCode && nextSectionCode && previousSectionCode !== nextSectionCode && (triggeredByTimer || shouldShowListeningPrepForCurrentSection())) {
            openSectionTransitionModal(triggeredByTimer);
        }
    } catch (error) {
        sectionAdvanceRetryRequired = true;
        window.ExamSubmission.showFailure(error, () => autoAdvanceSection(triggeredByTimer));
    } finally {
        isSectionAdvancing = false;
        if (!isConfirmedExamSubmit) window.ExamSubmission.setBusy(false);
    }
}

function restoreInitialDraft() {
    const localDraft = loadDraftFromLocalStorage();
    const localAnswers = isPlainObject(localDraft?.answers) ? localDraft.answers : {};
    const localFlaggedQuestionIds = normalizeQuestionIds(localDraft?.review_meta?.flagged_question_ids);
    const serverFlaggedQuestionIds = normalizeQuestionIds(draftConfig.initialFlaggedQuestionIds);
    const hasServerDraft = hasMeaningfulAnswer(draftConfig.serverAnswers) || serverFlaggedQuestionIds.length > 0;

    if (localDraft.pending_sync === true) {
        applyDraftAnswers(localAnswers);
        applyFlaggedQuestionIds(localFlaggedQuestionIds);
        saveDraftToServer(localAnswers, true);
        return;
    }

    if (hasServerDraft) {
        applyDraftAnswers(draftConfig.serverAnswers);
        applyFlaggedQuestionIds(serverFlaggedQuestionIds);
        persistDraftToLocalStorage(draftConfig.serverAnswers, {flagged_question_ids: serverFlaggedQuestionIds}, false);
        return;
    }

    if (hasMeaningfulAnswer(localAnswers) || localFlaggedQuestionIds.length > 0) {
        applyDraftAnswers(localAnswers);
        applyFlaggedQuestionIds(localFlaggedQuestionIds);
        saveDraftToServer(localAnswers, true);
    }
}

function flushDraftBeforeUnload() {
    if (draftConfig.previewMode || isConfirmedExamSubmit || typeof navigator.sendBeacon !== 'function') {
        return;
    }

    const answers = buildDraftAnswers();
    const reviewMeta = buildReviewMeta();
    persistDraftToLocalStorage(answers, reviewMeta);

    const payload = new Blob([JSON.stringify({
        _token: draftConfig.csrfToken,
        attempt_id: draftConfig.attemptId,
        exam_id: draftConfig.examId,
        answers: answers,
        review_meta: reviewMeta,
        guest_access_token: draftConfig.guestAccessToken,
        current_section_code: hasSectionScreens ? (getCurrentSectionState()?.section_code || null) : null
    })], {
        type: 'application/json'
    });

    navigator.sendBeacon(draftConfig.saveUrl, payload);
}

function isQuestionAnswered(questionDiv) {
    const choices = Array.from(questionDiv.querySelectorAll('input[type="radio"], input[type="checkbox"]'));
    const textareas = Array.from(questionDiv.querySelectorAll('textarea'));
    const textInputs = Array.from(questionDiv.querySelectorAll('input:not([type="radio"]):not([type="checkbox"]):not([type="hidden"]):not([type="file"])'));
    const fileInputs = Array.from(questionDiv.querySelectorAll('input[type="file"]'));
    const selects = Array.from(questionDiv.querySelectorAll('select'));
    const hiddenInputs = Array.from(questionDiv.querySelectorAll('input[type="hidden"]'));

    if (choices.some((input) => input.checked)) {
        return true;
    }

    if (textareas.some((input) => input.value.trim() !== '')) {
        return true;
    }

    if (textInputs.some((input) => input.value.trim() !== '')) {
        return true;
    }

    if (fileInputs.some((input) => (input.files && input.files.length > 0) || input.value !== '')) {
        return true;
    }

    if (selects.some((input) => input.value !== '')) {
        return true;
    }

    if (hiddenInputs.some((input) => input.value !== '')) {
        return true;
    }

    return false;
}

function syncChoiceStyles(questionDiv) {
    questionDiv.querySelectorAll('.et-option').forEach((option) => {
        const input = option.querySelector('input[type="radio"], input[type="checkbox"]');
        option.classList.toggle('selected', !!input && input.checked);
    });
}

function isQuestionFlagged(questionId) {
    return flaggedQuestionIds.has(parseInt(questionId, 10) || 0);
}

function syncQuestionToolStates(questionDiv) {
    const qId = extractQuestionId(questionDiv);
    const hasSelectedRadio = questionDiv.querySelector('input[type="radio"]:checked') !== null;

    questionDiv.querySelectorAll('[data-flag-toggle]').forEach((button) => {
        const isFlagged = isQuestionFlagged(qId);
        const label = button.querySelector('[data-flag-label]');
        const icon = button.querySelector('i');

        button.classList.toggle('is-active', isFlagged);
        button.setAttribute('aria-pressed', isFlagged ? 'true' : 'false');

        if (label) {
            label.textContent = isFlagged ? 'Bỏ đánh dấu xem lại' : 'Đánh dấu xem lại';
        }

        if (icon) {
            icon.className = 'fa fa-flag';
        }
    });

    questionDiv.querySelectorAll('[data-clear-answer]').forEach((button) => {
        button.disabled = !hasSelectedRadio;
    });
}

function applyFlaggedQuestionIds(questionIds) {
    flaggedQuestionIds = new Set(normalizeQuestionIds(questionIds));
    syncReviewMetaInputs();
    getAllQuestionElements().forEach((questionDiv) => {
        syncQuestionToolStates(questionDiv);
    });
    updateProgress();
}

function toggleQuestionFlag(questionId) {
    const normalizedQuestionId = parseInt(questionId, 10) || 0;

    if (normalizedQuestionId <= 0) {
        return;
    }

    if (flaggedQuestionIds.has(normalizedQuestionId)) {
        flaggedQuestionIds.delete(normalizedQuestionId);
    } else {
        flaggedQuestionIds.add(normalizedQuestionId);
    }

    syncReviewMetaInputs();
    const questionDiv = document.getElementById('q-' + normalizedQuestionId);

    if (questionDiv) {
        syncQuestionToolStates(questionDiv);
    }

    updateProgress();
    scheduleDraftSave();
}

function clearSingleChoiceAnswer(questionId) {
    const questionDiv = document.getElementById('q-' + questionId);

    if (!questionDiv) {
        return;
    }

    questionDiv.querySelectorAll('input[type="radio"]').forEach((input) => {
        input.checked = false;
    });

    syncQuestionState(questionId);
}

function syncQuestionState(qId) {
    const questionDiv = document.getElementById('q-' + qId);

    if (!questionDiv) {
        return;
    }

    syncChoiceStyles(questionDiv);
    syncQuestionToolStates(questionDiv);
    questionDiv.classList.toggle('answered', isQuestionAnswered(questionDiv));
    updateProgress();

    if (!isApplyingDraft) {
        scheduleDraftSave();
    }
}

function restoreDockedAudioRoot(root) {
    if (!root) {
        return;
    }

    const media = root.querySelector('[data-audio-sticky-media]');
    const placeholder = root.querySelector('[data-audio-sticky-placeholder]');

    if (!media || !placeholder) {
        return;
    }

    if (media.parentNode === mobileAudioDockInner) {
        placeholder.insertAdjacentElement('afterend', media);
    }

    placeholder.hidden = true;
    placeholder.style.display = 'none';
    placeholder.style.height = '0px';
}

function setActiveDockedAudioRoot(root) {
    if (!mobileAudioDock || !mobileAudioDockInner) {
        return;
    }

    if (activeDockedAudioRoot === root) {
        return;
    }

    restoreDockedAudioRoot(activeDockedAudioRoot);
    activeDockedAudioRoot = root;

    if (!root) {
        mobileAudioDock.classList.add('is-empty');
        mobileAudioDockInner.innerHTML = '';

        return;
    }

    const media = root.querySelector('[data-audio-sticky-media]');
    const placeholder = root.querySelector('[data-audio-sticky-placeholder]');

    if (!media || !placeholder) {
        activeDockedAudioRoot = null;
        mobileAudioDock.classList.add('is-empty');
        mobileAudioDockInner.innerHTML = '';

        return;
    }

    placeholder.hidden = false;
    placeholder.style.display = 'block';
    placeholder.style.height = media.offsetHeight + 'px';
    mobileAudioDockInner.appendChild(media);
    mobileAudioDock.classList.remove('is-empty');
}

function syncMobileAudioDock() {
    if (!mobileAudioDock || !mobileAudioDockInner) {
        return;
    }

    if (!isMobileViewport()) {
        setActiveDockedAudioRoot(null);

        return;
    }

    const stickyRoots = Array.from(document.querySelectorAll('[data-audio-sticky-root]')).filter(function (root) {
        return !!root.querySelector('[data-audio-sticky-media]');
    });

    if (!stickyRoots.length) {
        setActiveDockedAudioRoot(null);

        return;
    }

    const offset = getNumericCssVar('--et-nav-offset') + 8;
    const activeRoot = stickyRoots.find(function (root) {
        const rect = root.getBoundingClientRect();

        return rect.top <= offset + 24 && rect.bottom > offset + 90;
    }) || stickyRoots.find(function (root) {
        const rect = root.getBoundingClientRect();

        return rect.top < window.innerHeight * 0.72 && rect.bottom > offset + 90;
    }) || null;

    setActiveDockedAudioRoot(activeRoot);
}

function selectOption(el, qId) {
    window.setTimeout(function () {
        syncQuestionState(qId);
    }, 0);
}

function resolveRadioInputFromEventTarget(target) {
    if (!target) {
        return null;
    }

    if (target.matches && target.matches('input[type="radio"]')) {
        return target;
    }

    const label = target.closest ? target.closest('label') : null;

    return label ? label.querySelector('input[type="radio"]') : null;
}

function renderNavigator() {
    const questions = getQuestionElements();

    navigatorEl.innerHTML = questions.map((question) => {
        const number = question.dataset.questionNumber;

        return '<button type="button" class="et-nav-item" data-target="' + question.id + '">' + number + '</button>';
    }).join('');

    navigatorButtons = Array.from(navigatorEl.querySelectorAll('.et-nav-item'));

    navigatorButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const target = document.getElementById(button.dataset.target);

            if (!target) {
                return;
            }

            closeQuestionDrawer();
            scrollToQuestion(target);
        });
    });
}

function closeQuestionDrawer() {
    if (!navDrawerToggle || !sidebarEl || !navDrawerBackdrop) {
        return;
    }

    sidebarEl.classList.remove('is-open');
    navDrawerBackdrop.classList.remove('is-open');
    navDrawerToggle.setAttribute('aria-expanded', 'false');
}

if (navDrawerToggle && sidebarEl && navDrawerBackdrop) {
    navDrawerToggle.addEventListener('click', function () {
        sidebarEl.classList.add('is-open');
        navDrawerBackdrop.classList.add('is-open');
        navDrawerToggle.setAttribute('aria-expanded', 'true');
        navDrawerClose?.focus();
    });

    navDrawerClose?.addEventListener('click', closeQuestionDrawer);
    navDrawerBackdrop.addEventListener('click', closeQuestionDrawer);
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeQuestionDrawer();
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 800) {
            closeQuestionDrawer();
        }
    });
}

function scrollToQuestion(target) {
    const targetTop = target.getBoundingClientRect().top + window.pageYOffset - getScrollOffset();

    window.scrollTo({
        top: Math.max(targetTop, 0),
        behavior: 'smooth'
    });

    setActiveNavigatorItem(target.id);
}

function setActiveNavigatorItem(questionId) {
    navigatorButtons.forEach((button) => {
        button.classList.toggle('is-active', button.dataset.target === questionId);
    });
}

function syncActiveQuestionFromScroll() {
    const questions = getQuestionElements();

    if (!questions.length) {
        return;
    }

    const scrollOffset = getScrollOffset();
    let closestQuestion = questions[0];
    let closestDistance = Number.POSITIVE_INFINITY;

    questions.forEach((question) => {
        const distance = Math.abs(question.getBoundingClientRect().top - scrollOffset - 8);

        if (distance < closestDistance) {
            closestDistance = distance;
            closestQuestion = question;
        }
    });

    setActiveNavigatorItem(closestQuestion.id);
}

function resetSidebarFollowState() {
    if (!sidebarEl || !navCardEl) {
        return;
    }

    sidebarEl.style.minHeight = '';
    sidebarEl.style.removeProperty('--et-sidebar-left');
    sidebarEl.style.removeProperty('--et-sidebar-width');
    navCardEl.style.removeProperty('--et-sidebar-top');
    navCardEl.classList.remove('is-floating', 'is-bottom');
    delete sidebarEl.dataset.originalTop;
}

function syncSidebarFollow() {
    if (!sidebarEl || !navCardEl || !layoutEl) {
        return;
    }

    if (@json($teacherTrial || $isJftSingleQuestion)) {
        resetSidebarFollowState();
        return;
    }

    if (window.innerWidth <= 1024) {
        resetSidebarFollowState();

        return;
    }

    const navCardHeight = navCardEl.offsetHeight;
    const floatingTop = Math.max(16, Math.floor((window.innerHeight - navCardHeight) / 2) - 16);
    const sidebarRect = sidebarEl.getBoundingClientRect();
    const scrollY = window.pageYOffset || window.scrollY || 0;
    const originalSidebarTop = null !== sidebarEl.dataset.originalTop
        ? parseFloat(sidebarEl.dataset.originalTop)
        : sidebarRect.top + scrollY;
    const layoutBottom = layoutEl.getBoundingClientRect().top + scrollY + layoutEl.offsetHeight;
    const sidebarTop = Number.isFinite(originalSidebarTop) ? originalSidebarTop : sidebarRect.top + scrollY;
    const startStickY = sidebarTop - floatingTop;
    const stopStickY = layoutBottom - floatingTop - navCardHeight;

    if (null === sidebarEl.dataset.originalTop) {
        sidebarEl.dataset.originalTop = String(sidebarTop);
    }

    sidebarEl.style.minHeight = navCardHeight + 'px';
    sidebarEl.style.setProperty('--et-sidebar-left', sidebarRect.left + 'px');
    sidebarEl.style.setProperty('--et-sidebar-width', sidebarRect.width + 'px');

    if (scrollY <= startStickY) {
        navCardEl.classList.remove('is-floating', 'is-bottom');
        return;
    }

    if (scrollY >= stopStickY) {
        navCardEl.classList.remove('is-floating');
        navCardEl.classList.add('is-bottom');
        return;
    }

    navCardEl.classList.remove('is-bottom');
    navCardEl.classList.add('is-floating');
}

function updateProgress() {
    const questions = getQuestionElements();
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const navAnsweredCount = document.getElementById('navAnsweredCount');
    const questionTotal = questions.length > 0 ? questions.length : totalQ;

    totalQ = questionTotal;

    let flaggedCount = 0;
    const answeredCount = questions.filter((question) => {
        const answered = isQuestionAnswered(question);
        const flagged = isQuestionFlagged(extractQuestionId(question));

        question.classList.toggle('answered', answered);
        question.classList.toggle('is-flagged', flagged);
        flaggedCount += flagged ? 1 : 0;

        const button = navigatorEl.querySelector('[data-target="' + question.id + '"]');
        if (button) {
            button.classList.toggle('is-answered', answered);
            button.classList.toggle('is-flagged', flagged);
        }

        return answered;
    }).length;

    const ratio = questionTotal > 0 ? (answeredCount / questionTotal * 100) : 0;

    if (progressBar) {
        progressBar.style.width = ratio + '%';
    }

    if (progressText) {
        progressText.textContent = 'Đã làm: ' + answeredCount + '/' + questionTotal;
    }

    if (navAnsweredCount) {
        navAnsweredCount.textContent = answeredCount + '/' + questionTotal;
    }

    const mobileAnsweredCount = document.getElementById('mobileAnsweredCount');
    if (mobileAnsweredCount) {
        mobileAnsweredCount.textContent = answeredCount + '/' + questionTotal;
    }

    if (navFlaggedCount) {
        navFlaggedCount.textContent = String(flaggedCount);
    }
}

function getAnsweredStats() {
    const questions = getQuestionElements();
    const answeredCount = questions.filter((question) => isQuestionAnswered(question)).length;

    return {
        total: questions.length,
        answered: answeredCount,
        unanswered: Math.max(0, questions.length - answeredCount)
    };
}

function openExamSubmitModal(stats) {
    if (!examSubmitModal || !examSubmitDialog) {
        window.ExamSubmission.report(new Error('Exam confirmation modal missing'), 'confirm_modal');
        if (window.confirm('Bạn có chắc chắn muốn nộp phần thi hoặc bài thi này?')) proceedExamSubmit();
        return;
    }

    if (examSubmitConfirm) {
        examSubmitConfirm.disabled = false;
        examSubmitConfirm.removeAttribute('disabled');
        examSubmitConfirm.setAttribute('aria-disabled', 'false');
    }

    const currentSection = getCurrentSectionState();
    const activeScreen = currentSection
        ? document.querySelector('[data-section-screen][data-section-code="' + currentSection.section_code + '"]')
        : null;
    const isFinalExamSubmit = !hasSectionScreens || activeScreen?.dataset.isLast === '1';
    const hasUnanswered = stats.unanswered > 0;

    examSubmitDialog.classList.toggle('is-warning', hasUnanswered);
    if (isFinalExamSubmit) {
        examSubmitTitle.textContent = 'Sẵn sàng nộp bài?';
        examSubmitMessage.textContent = hasUnanswered
            ? 'Bạn vẫn còn ' + stats.unanswered + ' câu chưa trả lời. Nếu nộp ngay, những câu này sẽ được tính là bỏ trống.'
            : 'Bạn đã hoàn thành toàn bộ câu hỏi. Hệ thống sẽ ghi nhận và chấm bài ngay sau khi bạn xác nhận.';
        examSubmitNote.innerHTML = hasUnanswered
            ? '<i class="fa fa-exclamation-triangle" style="margin-top:2px"></i><span>Bạn vẫn có thể quay lại để rà soát thêm trước khi nộp chính thức.</span>'
            : '<i class="fa fa-check-circle" style="margin-top:2px"></i><span>Bài làm đã đầy đủ. Hãy nộp khi bạn đã chắc chắn với các đáp án cuối cùng.</span>';
        examSubmitConfirm.textContent = 'Xác nhận nộp bài';
    } else {
        const sectionName = currentSection?.section_name || 'phần hiện tại';
        examSubmitTitle.textContent = 'Nộp ' + sectionName + '?';
        examSubmitMessage.textContent = hasUnanswered
            ? 'Bạn vẫn còn ' + stats.unanswered + ' câu chưa trả lời trong phần này. Nếu xác nhận, phần này sẽ bị khóa và hệ thống sẽ chuyển sang phần tiếp theo.'
            : 'Sau khi xác nhận, phần này sẽ được khóa và hệ thống sẽ chuyển bạn sang phần tiếp theo. Bạn sẽ không thể quay lại sửa đáp án của phần này.';
        examSubmitNote.innerHTML = '<i class="fa fa-lock" style="margin-top:2px"></i><span>Thao tác này chỉ nộp phần hiện tại. Các phần trước sẽ bị khóa và không thể mở lại.</span>';
        examSubmitConfirm.textContent = 'Xác nhận nộp phần';
    }

    examSubmitAnswered.textContent = stats.answered + '/' + stats.total;
    examSubmitUnanswered.textContent = stats.unanswered + '/' + stats.total;

    examSubmitModal.classList.add('is-open');
    examSubmitModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    window.setTimeout(function () {
        examSubmitConfirm?.focus();
    }, 30);
}

function triggerSubmitIntent(event) {
    event?.preventDefault();
    if (isConfirmedExamSubmit || isSectionAdvancing || (draftConfig.previewMode && !@json($teacherTrial))) {
        return;
    }

    event?.preventDefault();
    openExamSubmitModal(getAnsweredStats());
}

function closeExamSubmitModal() {
    if (!examSubmitModal) {
        return;
    }

    examSubmitModal.classList.remove('is-open');
    examSubmitModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

function normalizeSectionText(value) {
    return String(value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();
}

function getListeningPrepStorageKey(sectionCode) {
    return 'center_exam_listening_prep_' + draftConfig.attemptId + '_' + String(sectionCode || 'exam');
}

function hasAcknowledgedListeningPrep(sectionCode) {
    try {
        return sessionStorage.getItem(getListeningPrepStorageKey(sectionCode)) === '1';
    } catch (error) {
        return false;
    }
}

function markListeningPrepAcknowledged(sectionCode) {
    try {
        sessionStorage.setItem(getListeningPrepStorageKey(sectionCode), '1');
    } catch (error) {
        // Ignore unavailable storage; the modal can safely appear again after reload.
    }
}

function isListeningSectionScreen(screen) {
    if (!screen) {
        return false;
    }

    if (screen.querySelector('[data-exam-audio-player], [data-audio-media]')) {
        return true;
    }

    const sectionText = normalizeSectionText([
        screen.dataset.sectionName,
        screen.dataset.sectionCode
    ].join(' '));

    return sectionText.includes('nghe')
        || sectionText.includes('listening')
        || sectionText.includes('audio');
}

function shouldShowListeningPrepForCurrentSection() {
    const currentSection = getCurrentSectionState();
    const currentScreen = hasSectionScreens ? getCurrentSectionScreen() : document;
    const sectionCode = currentSection?.section_code || 'exam';

    if (hasAcknowledgedListeningPrep(sectionCode)) {
        return false;
    }

    if (hasSectionScreens) {
        return isListeningSectionScreen(currentScreen);
    }

    return !!document.querySelector('[data-exam-audio-player], [data-audio-media]');
}

function isListeningPrepTimerPaused() {
    return !usesJftSharedTimer && !!sectionTransitionModal?.classList.contains('is-open')
        && !!sectionTransitionDialog?.classList.contains('is-listening-prep');
}

function checkListeningSection(triggeredByTimer = false) {
    if ((draftConfig.previewMode && !@json($teacherTrial)) || !shouldShowListeningPrepForCurrentSection()) {
        return;
    }

    if (sectionTransitionModal?.classList.contains('is-open')) {
        return;
    }

    openSectionTransitionModal(triggeredByTimer, true);
}

async function persistListeningPrepPause() {
    if (usesJftSharedTimer) {
        listeningPrepOpenedAtMs = null;
        return;
    }

    if (!listeningPrepOpenedAtMs || isSavingListeningPrepPause) {
        return;
    }

    const pauseSeconds = Math.max(1, Math.ceil((Date.now() - listeningPrepOpenedAtMs) / 1000));
    listeningPrepOpenedAtMs = null;
    isSavingListeningPrepPause = true;

    try {
        await waitForDraftSaveIdle();
        await saveDraftToServer(buildDraftAnswers(), true, {
            section_action: 'pause_current_section',
            current_section_code: getCurrentSectionState()?.section_code || null,
            pause_seconds: pauseSeconds
        });
    } finally {
        isSavingListeningPrepPause = false;
    }
}

function waitForDraftSaveIdle(timeoutMs = 5000) {
    if (!draftSaveInFlight) {
        return Promise.resolve();
    }

    return new Promise(function (resolve) {
        const startedAt = Date.now();
        const timer = window.setInterval(function () {
            if (!draftSaveInFlight || Date.now() - startedAt >= timeoutMs) {
                window.clearInterval(timer);
                resolve();
            }
        }, 80);
    });
}

function setListeningPrepReady(isReady) {
    if (!sectionTransitionDialog?.classList.contains('is-listening-prep') || !sectionTransitionConfirm) {
        return;
    }

    sectionTransitionConfirm.disabled = !isReady;
    sectionTransitionConfirm.setAttribute('aria-disabled', isReady ? 'false' : 'true');
}

function setSectionTransitionMode(isListeningPrep, triggeredByTimer = false) {
    sectionTransitionModal?.classList.toggle('is-listening-prep', isListeningPrep);
    sectionTransitionDialog?.classList.toggle('is-listening-prep', isListeningPrep);

    if (!sectionTransitionTitle || !sectionTransitionMessage || !sectionTransitionConfirm) {
        return;
    }

    if (isListeningPrep) {
        sectionTransitionTitle.textContent = 'Sắp bắt đầu phần nghe';
        sectionTransitionMessage.textContent = triggeredByTimer
            ? 'Thời gian phần trước đã kết thúc. Trước khi vào phần nghe, hãy kiểm tra nhanh loa hoặc tai nghe của bạn.'
            : 'Vui lòng chuẩn bị loa hoặc tai nghe trước khi bắt đầu phần nghe.';
        sectionTransitionConfirm.textContent = 'Tôi đã nghe rõ & Bắt đầu làm bài';
        setListeningPrepReady(false);

        if (listeningAudioTestStatus) {
            listeningAudioTestStatus.textContent = 'Nếu không nghe thấy âm thanh, hãy bật loa/tai nghe, tắt mute và tăng âm lượng rồi thử lại.';
        }

        return;
    }

    sectionTransitionTitle.textContent = 'Chuyển phần thi tiếp theo';
    sectionTransitionMessage.textContent = triggeredByTimer
        ? 'Thời gian của phần trước đã kết thúc. Hệ thống đã khóa phần đó và chuyển sang phần tiếp theo để đảm bảo tính công bằng cho tất cả các học viên.'
        : 'Chúng tôi hiểu rằng việc giới hạn thời gian làm bài có thể gây áp lực. Tuy nhiên, điều này là cần thiết để đảm bảo tính công bằng cho tất cả các học viên.';
    sectionTransitionConfirm.textContent = 'Chuyển phần thi';
    sectionTransitionConfirm.disabled = false;
    sectionTransitionConfirm.removeAttribute('aria-disabled');
}

async function playListeningAudioTest() {
    if (!listeningAudioTestButton || !listeningAudioTestStatus || !listeningAudioTest) {
        return;
    }

    listeningAudioTestButton.disabled = true;
    listeningSoundWave?.classList.add('is-playing');
    listeningAudioTestStatus.textContent = 'Đang phát thử âm thanh...';
    setListeningPrepReady(false);

    listeningAudioTest.onended = function () {
        listeningSoundWave?.classList.remove('is-playing');
        setListeningPrepReady(true);
        listeningAudioTestStatus.textContent = 'Nếu bạn nghe rõ âm thanh, hãy nhấn "Tôi đã nghe rõ & Bắt đầu làm bài" để vào phần nghe.';
        listeningAudioTestButton.disabled = false;
    };

    listeningAudioTest.onerror = function () {
        listeningSoundWave?.classList.remove('is-playing');
        listeningAudioTestStatus.textContent = 'Trình duyệt chưa phát được âm thanh thử. Hãy kiểm tra loa/tai nghe và thử lại.';
        listeningAudioTestButton.disabled = false;
    };

    try {
        listeningAudioTest.currentTime = 0;
        await listeningAudioTest.play();
    } catch (error) {
        listeningSoundWave?.classList.remove('is-playing');
        listeningAudioTestStatus.textContent = 'Trình duyệt chưa phát được âm thanh thử. Hãy kiểm tra loa/tai nghe, quyền âm thanh và thử lại.';
        listeningAudioTestButton.disabled = false;
    }
}

function openSectionTransitionModal(triggeredByTimer = false, forceListeningPrep = false) {
    if (!sectionTransitionModal) {
        return;
    }

    const isListeningPrep = forceListeningPrep || shouldShowListeningPrepForCurrentSection();
    setSectionTransitionMode(isListeningPrep, triggeredByTimer);

    if (isListeningPrep) {
        listeningPrepOpenedAtMs = Date.now();
    }

    sectionTransitionModal.classList.add('is-open');
    sectionTransitionModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    window.setTimeout(function () {
        sectionTransitionConfirm?.focus();
    }, 30);
}

async function closeSectionTransitionModal() {
    if (!sectionTransitionModal) {
        return;
    }

    if (sectionTransitionDialog?.classList.contains('is-listening-prep')) {
        if (sectionTransitionConfirm) {
            sectionTransitionConfirm.disabled = true;
            sectionTransitionConfirm.textContent = 'Đang bắt đầu...';
        }
        await persistListeningPrepPause();
        markListeningPrepAcknowledged(getCurrentSectionState()?.section_code || 'exam');
    }

    sectionTransitionModal.classList.remove('is-open');
    sectionTransitionModal.classList.remove('is-listening-prep');
    sectionTransitionModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

function proceedExamSubmit() {
    if (isConfirmedExamSubmit) {
        return;
    }

    if (hasSectionScreens) {
        const currentSection = getCurrentSectionState();
        const activeScreen = currentSection
            ? document.querySelector('[data-section-screen][data-section-code="' + currentSection.section_code + '"]')
            : null;
        const isFinalExamSubmit = activeScreen?.dataset.isLast === '1';

        if (!isFinalExamSubmit) {
            closeExamSubmitModal();
            autoAdvanceSection(false);

            return;
        }
    }

    if (examSubmitConfirm) {
        examSubmitConfirm.disabled = true;
        examSubmitConfirm.textContent = 'Đang nộp...';
    }
    closeExamSubmitModal();

    submitExamFormBypassModal();
}

function checkInputAnswered(qId, el) {
    syncQuestionState(qId);
}

function installExamWorkspaceGuards() {
    const workspace = document.querySelector('[data-exam-workspace]');

    if (!workspace) {
        return;
    }

    function isEditableElement(element) {
        return !!element && element.matches('input, textarea, select, [contenteditable="true"]');
    }

    function isEditableTarget(target) {
        return !!target?.closest('input, textarea, select, [contenteditable="true"]');
    }

    function isSortableTarget(target) {
        return !!target?.closest('.match-item, .match-pool, .match-drop-zone, .blank-drop-zone, .matching-wrapper, .complex-pool, .complex-content, .match-row');
    }

    function hasEditableFocus() {
        return isEditableElement(document.activeElement);
    }

    const blockedEvents = ['contextmenu', 'copy', 'cut', 'paste', 'drop', 'dragstart'];

    blockedEvents.forEach(function (eventName) {
        document.addEventListener(eventName, function (event) {
            if (isEditableTarget(event.target)) {
                return;
            }

            if ((eventName === 'dragstart' || eventName === 'drop') && isSortableTarget(event.target)) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
        }, true);
    });

    workspace.addEventListener('selectstart', function (event) {
        if (isEditableTarget(event.target) || isSortableTarget(event.target)) {
            return;
        }

        event.preventDefault();
    }, true);

    document.addEventListener('selectionchange', function () {
        if (hasEditableFocus()) {
            return;
        }

        const selection = window.getSelection();

        if (!selection || selection.rangeCount === 0) {
            return;
        }

        const anchorNode = selection.anchorNode;
        const anchorElement = anchorNode && anchorNode.nodeType === Node.ELEMENT_NODE
            ? anchorNode
            : anchorNode?.parentElement;

        if (anchorElement && workspace.contains(anchorElement) && !isEditableTarget(anchorElement) && !isSortableTarget(anchorElement)) {
            selection.removeAllRanges();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (isEditableTarget(event.target)) {
            return;
        }

        const key = event.key.toLowerCase();
        const hasShortcutModifier = event.ctrlKey || event.metaKey;
        const blockedShortcutKeys = ['a', 'c', 'f', 'g', 'j', 'p', 's', 'u', 'v', 'x'];
        const isBlockedShortcut = hasShortcutModifier && blockedShortcutKeys.includes(key);
        const isDevToolShortcut = event.key === 'F12'
            || (hasShortcutModifier && event.shiftKey && ['c', 'i', 'j'].includes(key));

        if (isBlockedShortcut || isDevToolShortcut) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);
}

function createExamSortable(element, options) {
    runExamInitialization('sortable', () => {
        if (typeof Sortable !== 'function') throw new Error('Sortable library unavailable');
        new Sortable(element, options);
    });
}

function runExamInitialization(stage, initialize) {
    try { initialize(); } catch (error) { window.ExamSubmission.report(error, 'init_' + stage); }
}

document.addEventListener('DOMContentLoaded', function() {
    @if($previewMode && !$teacherTrial)
    document.getElementById('examForm').addEventListener('submit', function (event) {
        event.preventDefault();
    });
    @endif

    runExamInitialization('workspace', installExamWorkspaceGuards);
    runExamInitialization('audio', initExamAudioPlayers);
    runExamInitialization('image_zoom', installPreviewImageZoom);

    imageLightboxClose?.addEventListener('click', closePreviewImageLightbox);

    imageLightbox?.addEventListener('click', function (event) {
        if (event.target === imageLightbox) {
            closePreviewImageLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && imageLightbox?.classList.contains('is-open')) {
            closePreviewImageLightbox();
        }
    });

    if (hasSectionScreens && getCurrentSectionState()) {
        activateSectionScreen(getCurrentSectionState().section_code);
        syncSectionJourneyUi();
    } else {
        renderNavigator();
    }

    checkListeningSection();

    restoreInitialDraft();
    setTimerDisplay(totalSeconds);
    syncReviewMetaInputs();

    document.querySelectorAll('.et-question[data-question-number]').forEach((question) => {
        syncChoiceStyles(question);
        syncQuestionToolStates(question);
    });

    document.getElementById('examForm').addEventListener('mousedown', function (event) {
        const radioInput = resolveRadioInputFromEventTarget(event.target);

        if (radioInput) {
            radioInput.dataset.wasChecked = radioInput.checked ? '1' : '0';
        }
    });

    document.getElementById('examForm').addEventListener('keydown', function (event) {
        if (event.key !== ' ') {
            return;
        }

        const radioInput = resolveRadioInputFromEventTarget(event.target);

        if (radioInput) {
            radioInput.dataset.wasChecked = radioInput.checked ? '1' : '0';
        }
    });

    document.getElementById('examForm').addEventListener('click', function (event) {
        const submitIntentButton = event.target.closest('[data-submit-intent]');

        if (submitIntentButton && submitIntentButton.type === 'button') {
            triggerSubmitIntent(event);

            return;
        }

        const clearButton = event.target.closest('[data-clear-answer]');

        if (clearButton) {
            event.preventDefault();
            clearSingleChoiceAnswer(clearButton.dataset.questionId);

            return;
        }

        const flagButton = event.target.closest('[data-flag-toggle]');

        if (flagButton) {
            event.preventDefault();
            toggleQuestionFlag(flagButton.dataset.questionId);

            return;
        }

        const radioInput = resolveRadioInputFromEventTarget(event.target);

        if (!radioInput || radioInput.dataset.wasChecked !== '1') {
            return;
        }

        event.preventDefault();
        radioInput.checked = false;
        delete radioInput.dataset.wasChecked;

        const questionDiv = radioInput.closest('.et-question[data-question-number]');

        if (questionDiv) {
            syncQuestionState(extractQuestionId(questionDiv));
        }
    });

    document.getElementById('examForm').addEventListener('change', function (event) {
        const questionDiv = event.target.closest('.et-question[data-question-number]');

        if (questionDiv) {
            syncQuestionState(questionDiv.id.replace('q-', ''));
        }
    });

    document.getElementById('examForm').addEventListener('input', function (event) {
        const questionDiv = event.target.closest('.et-question[data-question-number]');

        if (questionDiv) {
            syncQuestionState(questionDiv.id.replace('q-', ''));
        }
    });

    @if(!$previewMode || $teacherTrial)
    document.getElementById('examForm').addEventListener('submit', function (event) {
        event.preventDefault();
        if (isConfirmedExamSubmit) return;
        triggerSubmitIntent(event);
    });

    examSubmitCancel?.addEventListener('click', function () {
        closeExamSubmitModal();
    });

    examSubmitConfirm?.addEventListener('click', function () {
        proceedExamSubmit();
    });

    sectionTransitionConfirm?.addEventListener('click', async function () {
        await closeSectionTransitionModal();
    });

    listeningAudioTestButton?.addEventListener('click', function () {
        playListeningAudioTest();
    });

    examSubmitModal?.addEventListener('click', function (event) {
        if (event.target === examSubmitModal) {
            closeExamSubmitModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && examSubmitModal?.classList.contains('is-open')) {
            closeExamSubmitModal();
        }
    });
    @endif

    if (getQuestionElements()[0]) {
        setActiveNavigatorItem(getQuestionElements()[0].id);
    }

    window.addEventListener('scroll', function () {
        syncActiveQuestionFromScroll();
        syncSidebarFollow();
        syncMobileAudioDock();
    }, { passive: true });
    window.addEventListener('resize', function () {
        syncSidebarFollow();
        syncMobileAudioDock();
    });
    window.addEventListener('beforeunload', flushDraftBeforeUnload);
    syncActiveQuestionFromScroll();
    syncSidebarFollow();
    syncMobileAudioDock();

    document.querySelectorAll('.complex-pool').forEach(pool => {
        createExamSortable(pool, {
            group: { name: 'complex-' + pool.dataset.qid, pull: 'clone', put: true },
            draggable: '.match-item',
            animation: 150,
            ghostClass: 'sortable-ghost',
            sort: false,
            onAdd: function(evt) {
                evt.item.remove();
            }
        });
    });

    document.querySelectorAll('.blank-drop-zone').forEach(zone => {
        createExamSortable(zone, {
            group: { name: 'complex-' + zone.dataset.qid, pull: true, put: true },
            draggable: '.match-item',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onAdd: function(evt) {
                zone.querySelectorAll('.match-item').forEach(item => {
                    if (item !== evt.item) {
                        item.remove();
                    }
                });
                const qId = zone.dataset.qid;
                const bid = zone.dataset.bid;
                const text = (evt.item.dataset.value || evt.item.textContent || '').trim();
                const inputEl = document.getElementById('blank-input-' + qId + '-' + bid)
                    || document.getElementById('blank-input-' + bid)
                    || zone.querySelector('input[type="hidden"]');
                if (inputEl) {
                    inputEl.value = text;
                }
                const placeholder = zone.querySelector('.drop-placeholder') || zone.querySelector(':scope > span');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
                checkComplexAnswered(qId);
            },
            onRemove: function() {
                const qId = zone.dataset.qid;
                const bid = zone.dataset.bid;
                if (zone.querySelectorAll('.match-item').length === 0) {
                    const inputEl = document.getElementById('blank-input-' + qId + '-' + bid)
                        || document.getElementById('blank-input-' + bid)
                        || zone.querySelector('input[type="hidden"]');
                    if (inputEl) {
                        inputEl.value = '';
                    }
                    const placeholder = zone.querySelector('.drop-placeholder') || zone.querySelector(':scope > span');
                    if (placeholder) {
                        placeholder.style.display = 'block';
                    }
                }
                checkComplexAnswered(qId);
            }
        });
    });

    document.querySelectorAll('.match-pool:not(.complex-pool)').forEach(pool => {
        createExamSortable(pool, {
            group: { name: 'match-' + pool.dataset.question, pull: 'clone', put: true },
            draggable: '.match-item',
            animation: 150,
            ghostClass: 'sortable-ghost',
            sort: false,
            onAdd: function(evt) {
                evt.item.remove();
            }
        });
    });

    document.querySelectorAll('.match-drop-zone:not(.blank-drop-zone)').forEach(zone => {
        createExamSortable(zone, {
            group: { name: 'match-' + zone.dataset.question, pull: true, put: true },
            draggable: '.match-item',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onAdd: function(evt) {
                zone.querySelectorAll('.match-item').forEach(item => {
                    if (item !== evt.item) {
                        item.remove();
                    }
                });
                const answerId = evt.item.dataset.id;
                const qId = zone.dataset.question;
                const rowId = zone.dataset.answerId;
                const inputEl = document.getElementById('input-' + qId + '-' + rowId);
                if (inputEl) {
                    inputEl.value = answerId;
                }
                const placeholder = zone.querySelector('.drop-placeholder') || zone.querySelector(':scope > span');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
                checkMatchingAnswered(qId);
            },
            onRemove: function() {
                const qId = zone.dataset.question;
                const rowId = zone.dataset.answerId;
                if (zone.querySelectorAll('.match-item').length === 0) {
                    const inputEl = document.getElementById('input-' + qId + '-' + rowId);
                    if (inputEl) {
                        inputEl.value = '';
                    }
                    const placeholder = zone.querySelector('.drop-placeholder') || zone.querySelector(':scope > span');
                    if (placeholder) {
                        placeholder.style.display = 'block';
                    }
                }
                checkMatchingAnswered(qId);
            }
        });
    });

    function checkMatchingAnswered(qId) {
        syncQuestionState(qId);
    }

    function checkAnswered(qId) {
        syncQuestionState(qId);
    }

    updateProgress();
    syncMobileAudioDock();
});

const mediaRecorders = {};
const audioChunks = {};
const recordTimers = {};
const recordSeconds = {};
const recordStreams = {};

function formatRecordTime(totalSeconds) {
    const minutes = Math.floor(totalSeconds / 60).toString().padStart(2, '0');
    const seconds = (totalSeconds % 60).toString().padStart(2, '0');
    return minutes + ':' + seconds;
}

async function startRecording(qId) {
    const wrapper = document.querySelector('.audio-recorder[data-qid="' + qId + '"]');
    const startBtn = document.getElementById('btn_rec_' + qId);
    const stopBtn = document.getElementById('btn_stop_' + qId);
    const timerEl = document.getElementById('timer_' + qId);
    const timerText = timerEl ? timerEl.querySelector('span') : null;
    const statusEl = document.getElementById('recording_status_' + qId);
    const maxDuration = Math.max(15, parseInt(wrapper?.dataset?.maxDuration || '300', 10) || 300);

    if (!wrapper || !startBtn || !stopBtn || !timerEl || !timerText || !statusEl) {
        return;
    }

    Object.keys(mediaRecorders).forEach((key) => {
        if (parseInt(key, 10) !== qId && mediaRecorders[key] && mediaRecorders[key].state === 'recording') {
            stopRecording(parseInt(key, 10));
        }
    });

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
        const recorder = new MediaRecorder(stream);
        mediaRecorders[qId] = recorder;
        recordStreams[qId] = stream;
        audioChunks[qId] = [];
        recordSeconds[qId] = 0;

        recorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                audioChunks[qId].push(event.data);
            }
        };

        recorder.onstop = async () => {
            clearInterval(recordTimers[qId]);
            timerEl.style.display = 'none';
            stopBtn.disabled = true;
            startBtn.disabled = false;
            startBtn.innerHTML = '<i class="fa fa-refresh"></i> Ghi âm lại';
            statusEl.innerHTML = 'Thời lượng tối đa: <strong>' + maxDuration + ' giây</strong>. Bạn có thể nghe lại bản ghi hoặc bấm <strong>Ghi âm lại</strong>.';

            const audioBlob = new Blob(audioChunks[qId], { type: 'audio/webm' });
            const reader = new FileReader();
            reader.readAsDataURL(audioBlob);
            reader.onloadend = () => {
                const base64Audio = reader.result;
                const hiddenInput = document.getElementById('ans_input_' + qId);
                const previewContainer = document.getElementById('preview_container_' + qId);
                const previewAudio = document.getElementById('audio_preview_' + qId);

                if (hiddenInput) {
                    hiddenInput.value = base64Audio;
                }

                if (previewAudio) {
                    previewAudio.src = URL.createObjectURL(audioBlob);
                }

                if (previewContainer) {
                    previewContainer.style.display = 'block';
                }

                syncQuestionState(qId);
            };

            if (recordStreams[qId]) {
                recordStreams[qId].getTracks().forEach((track) => track.stop());
                delete recordStreams[qId];
            }
        };

        recorder.start();
        startBtn.disabled = true;
        stopBtn.disabled = false;
        timerEl.style.display = 'inline-flex';
        timerText.textContent = formatRecordTime(0) + ' / ' + formatRecordTime(maxDuration);
        statusEl.innerHTML = '<span style="color:#b91c1c;font-weight:700"><i class="fa fa-circle fa-beat"></i> Đang ghi âm...</span> Bạn có thể dừng sớm bất kỳ lúc nào.';

        recordTimers[qId] = setInterval(() => {
            recordSeconds[qId] = (recordSeconds[qId] || 0) + 1;
            timerText.textContent = formatRecordTime(recordSeconds[qId]) + ' / ' + formatRecordTime(maxDuration);

            if (recordSeconds[qId] >= maxDuration) {
                stopRecording(qId);
            }
        }, 1000);
    } catch (err) {
        alert("Không thể truy cập micro của bạn. Vui lòng kiểm tra quyền trình duyệt.");
    }
}

function stopRecording(qId) {
    const recorder = mediaRecorders[qId];

    if (recorder && recorder.state === 'recording') {
        recorder.stop();
    }
}

function handleFileAnswerChange(qId, input) {
    const hiddenInput = document.getElementById('file-hidden-' + qId);

    if (!hiddenInput) {
        return;
    }

    const file = input.files && input.files[0] ? input.files[0] : null;

    if (!file) {
        hiddenInput.value = '';
        updateFileStatus(qId, '');
        syncQuestionState(qId);

        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        hiddenInput.value = event.target?.result || '';
        updateFileStatus(qId, hiddenInput.value, file.name);
        syncQuestionState(qId);
    };

    reader.onerror = function () {
        hiddenInput.value = '';
        updateFileStatus(qId, '');
        alert('Khong the doc tep de luu nhap. Vui long thu lai.');
        syncQuestionState(qId);
    };

    reader.readAsDataURL(file);
}

function markHotspot(event, qId) {
    const container = event.currentTarget;
    const rect = container.getBoundingClientRect();
    const x = ((event.clientX - rect.left) / rect.width) * 100;
    const y = ((event.clientY - rect.top) / rect.height) * 100;
    document.getElementById('hs-x-' + qId).value = x.toFixed(2);
    document.getElementById('hs-y-' + qId).value = y.toFixed(2);
    const marker = document.getElementById('hotspot-marker-' + qId);
    marker.style.left = x + '%'; marker.style.top = y + '%'; marker.style.display = 'block';
    syncQuestionState(qId);
}

function checkComplexAnswered(qId) {
    syncQuestionState(qId);
}
</script>
