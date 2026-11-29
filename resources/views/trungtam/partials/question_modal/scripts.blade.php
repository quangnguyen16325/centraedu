<script>
    const USE_RICH_QUESTION_EDITOR = @json($useRichQuestionEditor);
    const REQUIRE_QBANK_DIFFICULTY_SELECTION = @json($isQuestionBankPage);
    const QUESTION_BANK_FORM = @json($questionBankForm ?? []);
    const QUESTION_BANK_DEFAULT_STATUS = String(QUESTION_BANK_FORM.default_status ?? 'draft');
    const QUESTION_BANK_SAVE_ACTION = QUESTION_BANK_FORM.save_action_save || 'save';
    const QUESTION_BANK_SAVE_AND_CONTINUE = QUESTION_BANK_FORM.save_action_save_and_continue || 'save_and_continue';
    const QUESTION_BANK_MESSAGE_CREATED = QUESTION_BANK_FORM.message_created || 'Đã thêm câu hỏi';
    const QUESTION_BANK_MESSAGE_LOADING = QUESTION_BANK_FORM.message_save_continue_loading || 'Đang lưu...';
    const QUESTION_BANK_MESSAGE_SAVE_FAILED = QUESTION_BANK_FORM.message_save_continue_failed || 'Không thể lưu câu hỏi.';
    let questionEditorBootPromise = null;
    let questionContentEditor = null;
    const questionEditorInstances = {};
    const pendingQuestionEditorValues = new WeakMap();

    let __lastQuestionToastInfo = { text: '', time: 0 };

    function questionValidationFieldForMessage(message) {
        const text = String(message || '');
        if (/nội dung câu hỏi/i.test(text)) {
            return 'fNoiDung';
        }
        if (/độ khó/i.test(text)) {
            return 'fDoKho';
        }
        if (/đáp án|phương án/i.test(text)) {
            return 'optionsSection';
        }
        if (/ảnh nền|tọa độ vùng nóng/i.test(text)) {
            return /tọa độ/i.test(text) ? 'fHotspotCoords' : 'fHotspotImage';
        }
        if (/nguồn audio|file nghe|link audio/i.test(text)) {
            return 'audioSection';
        }
        return null;
    }

    function showQuestionToast(message, type) {
        if (!message) return;

        const validationField = type === 'error' && document.getElementById('m-addModal')?.classList.contains('show')
            ? questionValidationFieldForMessage(message)
            : null;
        if (validationField) {
            showQuestionFormErrors([{ message, fieldId: validationField }]);
            return;
        }

        const now = Date.now();
        if (__lastQuestionToastInfo.text === message && (now - __lastQuestionToastInfo.time) < 1500) {
            return;
        }
        __lastQuestionToastInfo = { text: message, time: now };

        if (window.toastr) {
            try {
                toastr.options = toastr.options || {};
                toastr.options.preventDuplicates = true;
                toastr.options.maxOpened = 2;
            } catch (e) {}
            if (type === 'success') toastr.success(message);
            else if (type === 'warning') toastr.warning(message);
            else toastr.error(message);

            return;
        }

        let container = document.getElementById('qbToastContainer');

        if (!container) {
            container = document.createElement('div');
            container.id = 'qbToastContainer';
            container.style.cssText = 'position:fixed;top:24px;right:24px;z-index:99999;display:flex;flex-direction:column;gap:10px;max-width:380px;pointer-events:none;';
            document.body.appendChild(container);
        }

        while (container.children.length >= 2) {
            container.removeChild(container.firstChild);
        }

        const toast = document.createElement('div');
        const isSuccess = type === 'success';
        const isWarning = type === 'warning';
        const bg = isSuccess ? 'linear-gradient(135deg, #10b981, #059669)' : (isWarning ? 'linear-gradient(135deg, #f59e0b, #d97706)' : 'linear-gradient(135deg, #ef4444, #dc2626)');
        const icon = isSuccess ? 'fa-check-circle' : (isWarning ? 'fa-exclamation-triangle' : 'fa-exclamation-circle');

        toast.style.cssText = `background:${bg};color:#ffffff;padding:12px 18px;border-radius:12px;font-size:13.5px;font-weight:600;box-shadow:0 10px 25px rgba(0,0,0,0.25);display:flex;align-items:center;gap:10px;pointer-events:auto;transform:translateY(-15px);opacity:0;transition:all 0.25s ease;`;
        toast.innerHTML = `<i class="fa ${icon}" style="font-size:16px"></i><span style="flex:1">${message}</span>`;

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });

        setTimeout(() => {
            toast.style.transform = 'translateY(-15px)';
            toast.style.opacity = '0';
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 250);
        }, 3200);
    }

    function syncQuestionBankUploadToAttachment(input) {
        const attachmentInput = document.getElementById('fQuestionAttachment');
        const file = input?.files?.[0];

        if (!attachmentInput) {
            return;
        }

        if (!file) {
            attachmentInput.value = '';
            if (typeof updateQuestionAttachmentPreview === 'function') {
                updateQuestionAttachmentPreview('');
            }
            return;
        }

        try {
            const transfer = new DataTransfer();
            transfer.items.add(file);
            attachmentInput.files = transfer.files;
        } catch (error) {
            return;
        }

        if (typeof handleQuestionAttachmentChange === 'function') {
            handleQuestionAttachmentChange(attachmentInput);
        }
    }

    function setQuestionBankStatus(statusValue) {
        const status = document.getElementById('fQuestionStatus');
        if (status) {
            status.value = statusValue === 'deactive' ? 'archived' : (statusValue ?? QUESTION_BANK_DEFAULT_STATUS);
        }
    }

    function resetQuestionBankMetaFields() {
        setQuestionBankStatus(QUESTION_BANK_DEFAULT_STATUS);

        const description = document.getElementById('fMoTa');

        if (description) {
            description.value = '';
        }

        const saveAction = document.getElementById('fSaveAction');

        if (saveAction) {
            saveAction.value = QUESTION_BANK_SAVE_ACTION;
        }

        const monhoc = document.getElementById('fMonhoc');

        if (monhoc) {
            monhoc.value = '';
        }

        const category = document.getElementById('fCat');

        if (category) {
            category.value = '';
        }
    }

    let __isSubmittingQuestionBankForm = false;

    function prepareQuestionBankSave(saveAndContinue) {
        if (__isSubmittingQuestionBankForm) {
            return false;
        }

        __isSubmittingQuestionBankForm = true;

        syncQuestionContentSource();

        const isPublishing = document.getElementById('fQuestionStatus')?.value === 'active';
        if (!isPublishing) {
            const rawContent = String(getQuestionContentValue() || '').trim();
            const questionText = new DOMParser().parseFromString(rawContent, 'text/html').body.textContent
                .replace(/[\u00a0\u200b-\u200d\ufeff]/g, ' ').trim();
            if (!questionText) {
                showQuestionFormErrors([{ message: 'Vui lòng nhập nội dung câu hỏi trước khi lưu.', fieldId: 'fNoiDung' }]);
                __isSubmittingQuestionBankForm = false;
                return false;
            }
        }
        if (typeof syncComplexQuestions === 'function' && !syncComplexQuestions(!isPublishing)) {
            __isSubmittingQuestionBankForm = false;
            return false;
        }

        const saveAction = document.getElementById('fSaveAction');

        if (saveAction) {
            saveAction.value = saveAndContinue
                ? QUESTION_BANK_SAVE_AND_CONTINUE
                : QUESTION_BANK_SAVE_ACTION;
        }

        return true;
    }

    async function submitQuestionBankForm(saveAndContinue) {
        const form = document.getElementById('questionForm');

        if (!form || !prepareQuestionBankSave(saveAndContinue)) {
            return false;
        }

        syncQuestionContentSource();

        const submitButton = document.getElementById(saveAndContinue ? 'btnSaveAndContinue' : 'btnSaveQuestionBank');
        const originalLabel = submitButton ? submitButton.innerHTML : '';

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = QUESTION_BANK_MESSAGE_LOADING;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok || payload.status === 'error') {
                if (showQuestionBankServerErrors(payload)) {
                    return false;
                }
                throw new Error(payload.message || QUESTION_BANK_MESSAGE_SAVE_FAILED);
            }

            if (!saveAndContinue) {
                window.location.assign(QUESTION_BANK_FORM.index_path || window.location.pathname);
                return false;
            }

            resetModalData();
            resetQuestionBankMetaFields();
            document.getElementById('bankOnlyFields').style.display = 'block';
            form.action = QUESTION_BANK_FORM.store_path || form.action;
            questionFormInitialSnapshot = getQuestionBankFormSnapshot();
            questionFormTouched = false;

            if (window.toastr) {
                toastr.success(payload.message || QUESTION_BANK_MESSAGE_CREATED);
            } else {
                showQuestionToast(payload.message || QUESTION_BANK_MESSAGE_CREATED, 'success');
            }
        } catch (error) {
            showQuestionToast(error.message || QUESTION_BANK_MESSAGE_SAVE_FAILED, 'error');
        } finally {
            __isSubmittingQuestionBankForm = false;
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalLabel;
            }
        }

        return false;
    }

    function getCKEditorBasePath(url) {
        if (!url) {
            return '';
        }

        let path = String(url).replace(/ckeditor\.js(?:\?.*)?$/i, '');

        if (path && !path.endsWith('/')) {
            path += '/';
        }

        return path;
    }

    function loadQuestionEditorScript(url) {
        return new Promise(function(resolve, reject) {
            const existing = document.querySelector('script[data-question-editor="' + url + '"]');
            
            if (existing) {
                if (existing.dataset.loaded === 'true' || typeof CKEDITOR !== 'undefined') {
                    resolve();

                    return;
                }
                existing.addEventListener('load', function() { resolve(); }, { once: true });
                existing.addEventListener('error', function() { reject(new Error('Không tải được trình soạn thảo')); }, { once: true });
                
                return;
            }

            const script = document.createElement('script');
            script.src = url;
            script.async = true;
            script.dataset.questionEditor = url;

            script.onload = function() {
                script.dataset.loaded = 'true';
                resolve();
            };
            
            script.onerror = function() { reject(new Error('Không tải được trình soạn thảo')); };
            document.head.appendChild(script);
        });
    }

    function ensureQuestionEditorLibrary() {
        if (!USE_RICH_QUESTION_EDITOR) return Promise.resolve(false);

        if (typeof CKEDITOR !== 'undefined') {
            if (!CKEDITOR.basePath && window.CKEDITOR_BASEPATH) {
                CKEDITOR.basePath = window.CKEDITOR_BASEPATH;
            }

            return Promise.resolve(true);
        }

        if (questionEditorBootPromise) return questionEditorBootPromise;

        const config = window.__questionContentEditorConfig || {};
        const localUrl = config.localScriptUrl || '/public/vendor/unisharp/laravel-ckeditor/ckeditor.js';
        const fallbackUrl = config.fallbackScriptUrl || 'https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js';

        window.CKEDITOR_BASEPATH = getCKEditorBasePath(localUrl);

        questionEditorBootPromise = loadQuestionEditorScript(localUrl)
            .catch(function() {
                const secondaryLocalUrl = '/vendor/unisharp/laravel-ckeditor/ckeditor.js';
                window.CKEDITOR_BASEPATH = getCKEditorBasePath(secondaryLocalUrl);

                return loadQuestionEditorScript(secondaryLocalUrl);
            })
            .catch(function() {
                window.CKEDITOR_BASEPATH = getCKEditorBasePath(fallbackUrl);

                if (typeof CKEDITOR !== 'undefined') {
                    CKEDITOR.basePath = window.CKEDITOR_BASEPATH;
                }

                return loadQuestionEditorScript(fallbackUrl);
            })
            .then(function() {
                if (typeof CKEDITOR === 'undefined') {
                    throw new Error('CKEditor chưa sẵn sàng sau khi tải script.');
                }

                if (window.CKEDITOR_BASEPATH && typeof CKEDITOR !== 'undefined') {
                    CKEDITOR.basePath = window.CKEDITOR_BASEPATH;
                }

                return true;
            })
            .catch(function(error) {
                console.error(error);
                questionEditorBootPromise = null;

                return false;
            });

        return questionEditorBootPromise;
    }

    function getQuestionEditorToolbar(profile) {
        if (profile === 'group-title') {
            return [
                { name: 'basicstyles', items: ['Bold', 'Underline', 'RemoveFormat'] },
                { name: 'clipboard', items: ['Undo', 'Redo'] }
            ];
        }

        if (profile === 'mini') {
            return [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'RemoveFormat'] }
            ];
        }

        return [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'RemoveFormat'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
            { name: 'links', items: ['Link', 'Unlink'] },
            { name: 'insert', items: ['Table', 'HorizontalRule', 'SpecialChar'] },
            { name: 'clipboard', items: ['Undo', 'Redo'] }
        ];
    }

    function getQuestionEditorHeight(textarea) {
        const profile = textarea.dataset.editorProfile || 'block';

        if (profile === 'group-title') {
            return 180;
        }

        if (profile === 'mini') {
            return 92;
        }

        return textarea.id === 'fNoiDung' ? 220 : 180;
    }

    function syncEditorTextarea(textarea, editor) {
        if (!textarea || !editor) return;
        if (pendingQuestionEditorValues.has(textarea)) return;

        textarea.value = editor.getData();
        textarea.dispatchEvent(new Event('input', { bubbles: true }));

        if (textarea.id === 'fNoiDung') {
            questionContentEditor = editor;
        }
    }

    function bootEditorForTextarea(textarea) {
        if (!textarea || !textarea.id) {
            return null;
        }

        if (typeof CKEDITOR === 'undefined') {
            return null;
        }

        if (CKEDITOR.instances[textarea.id]) {
            CKEDITOR.instances[textarea.id].destroy(true);
        }

        const editor = CKEDITOR.replace(textarea.id, {
            width: '100%',
            height: getQuestionEditorHeight(textarea),
            allowedContent: true,
            extraAllowedContent: 'ruby rt rp',
            removePlugins: 'elementspath',
            resize_enabled: false,
            toolbar: getQuestionEditorToolbar(textarea.dataset.editorProfile || 'block')
        });

        questionEditorInstances[textarea.id] = editor;

        editor.on('instanceReady', function() {
            syncEditorTextarea(textarea, editor);
        });
        editor.on('change', function() {
            if (editor.focusManager && editor.focusManager.hasFocus) {
                markQuestionFormTouched();
            }
            syncEditorTextarea(textarea, editor);
        });
        editor.on('blur', function() {
            syncEditorTextarea(textarea, editor);
        });

        return editor;
    }

    function initQuestionEditors(scope = document) {
        if (!USE_RICH_QUESTION_EDITOR) {
            return Promise.resolve([]);
        }

        return ensureQuestionEditorLibrary().then(function(ready) {
            if (!ready) return [];

            const textareas = Array.from(scope.querySelectorAll('textarea.js-rich-editor[id]'));
            return textareas.map(function(textarea) {
                const existing = CKEDITOR.instances[textarea.id];

                if (existing) {
                    const boundElement = existing.element && existing.element.$ ? existing.element.$ : null;

                    if (boundElement !== textarea) {
                        existing.destroy(true);
                        return bootEditorForTextarea(textarea);
                    }

                    questionEditorInstances[textarea.id] = existing;

                    if (textarea.id === 'fNoiDung') {
                        questionContentEditor = existing;
                    }

                    return existing;
                }

                return bootEditorForTextarea(textarea);
            }).filter(Boolean);
        });
    }

    function ensureQuestionContentEditor() {
        return initQuestionEditors(document).then(function() {
            return questionContentEditor;
        });
    }

    function syncQuestionContentSource() {
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances) {
            for (let name in CKEDITOR.instances) {
                try {
                    const field = document.getElementById(name);
                    if (field && pendingQuestionEditorValues.has(field)) continue;
                    CKEDITOR.instances[name].updateElement();
                    const el = document.getElementById(name);
                    if (el) {
                        el.value = CKEDITOR.instances[name].getData();
                    }
                } catch (e) {}
            }
        }
        if (window.questionEditorInstances) {
            for (let name in window.questionEditorInstances) {
                try {
                    const inst = window.questionEditorInstances[name];
                    if (inst) {
                        const field = document.getElementById(name);
                        if (field && pendingQuestionEditorValues.has(field)) continue;
                        if (typeof inst.updateElement === 'function') inst.updateElement();
                        const el = document.getElementById(name);
                        if (el && typeof inst.getData === 'function') {
                            el.value = inst.getData();
                        }
                    }
                } catch (e) {}
            }
        }
        return getQuestionFieldValue('fNoiDung');
    }

    function getQuestionFieldValue(id) {
        const field = document.getElementById(id);

        if (!field) {
            return '';
        }

        if (pendingQuestionEditorValues.has(field)) {
            return pendingQuestionEditorValues.get(field).value;
        }

        const editor = questionEditorInstances[id]
            || (typeof CKEDITOR !== 'undefined' ? CKEDITOR.instances[id] : null);

        if (editor) {
            try {
                editor.updateElement();
            } catch (e) {}
            field.value = editor.getData();
        }

        return field.value || '';
    }

    function setQuestionFieldValue(id, value) {
        const field = document.getElementById(id);
        const nextValue = value || '';

        if (!field) {
            return;
        }

        field.value = nextValue;

        const editor = questionEditorInstances[id]
            || (typeof CKEDITOR !== 'undefined' ? CKEDITOR.instances[id] : null);

        if (!editor) {
            return;
        }

        const pending = pendingQuestionEditorValues.get(field);

        if (pending && pending.editor === editor) {
            pending.value = nextValue;
            pending.revision++;
            return;
        }

        const state = { editor, value: nextValue, revision: 0 };
        pendingQuestionEditorValues.set(field, state);

        const applyValue = function() {
            const revision = state.revision;

            editor.setData(state.value, {
                callback: function() {
                    if (pendingQuestionEditorValues.get(field) !== state) return;

                    if (revision !== state.revision) {
                        applyValue();
                        return;
                    }

                    pendingQuestionEditorValues.delete(field);
                    syncEditorTextarea(field, editor);
                }
            });
        };

        applyValue();
    }

    function getQuestionContentValue() {
        return syncQuestionContentSource();
    }

    function setQuestionContentValue(value) {
        setQuestionFieldValue('fNoiDung', value);
    }

    let questionFormInitialSnapshot = null;
    let questionFormTouched = false;
    let questionModalPreviousWizardDirty = false;
    let questionModalPreviousEditingQuestion = false;

    function markQuestionFormTouched() {
        if (document.getElementById('m-addModal')?.classList.contains('show')) {
            questionFormTouched = true;
        }
    }

    function refreshQuestionFormInitialSnapshot() {
        if (!questionFormTouched && questionFormInitialSnapshot !== null
            && document.getElementById('m-addModal')?.classList.contains('show')) {
            questionFormInitialSnapshot = getQuestionBankFormSnapshot();
        }
    }

    const questionFormForDirtyCheck = document.getElementById('questionForm');
    if (questionFormForDirtyCheck) {
        ['input', 'change'].forEach(function(eventName) {
            questionFormForDirtyCheck.addEventListener(eventName, function(event) {
                if (event.isTrusted) markQuestionFormTouched();
            });
        });
        questionFormForDirtyCheck.addEventListener('click', function(event) {
            if (!event.isTrusted) return;
            if (event.target.closest('.center-form-select__option')) {
                markQuestionFormTouched();
                return;
            }
            const button = event.target.closest('button[onclick]');
            if (button && /^(?:add|remove)(?:Option|Pair|AudioChild|PassageChild|NestedChildOption|QuestionAttachmentFile)\(/.test(button.getAttribute('onclick') || '')) {
                markQuestionFormTouched();
            }
        }, true);
    }

    function getQuestionBankFormSnapshot() {
        const form = document.getElementById('questionForm');
        if (!form) {
            return '';
        }

        const fields = Array.from(form.querySelectorAll('input, select, textarea'))
            .filter(field => (field.name || field.id?.startsWith('f') || field.id === 'quickCategoryName')
                && !['hidden', 'button', 'submit'].includes(field.type))
            .map(field => {
                let value;
                if (field.type === 'file') {
                    value = Array.from(field.files || []).map(file => [file.name, file.size, file.lastModified]);
                } else if (field.type === 'checkbox' || field.type === 'radio') {
                    value = field.checked;
                } else if (field.classList.contains('js-rich-editor')) {
                    const html = String(field.value || '');
                    const body = new DOMParser().parseFromString(html, 'text/html').body;
                    const text = body.textContent.replace(/[\u00a0\u200b-\u200d\ufeff]/g, ' ').trim();
                    value = text || body.querySelector('img, audio, video, iframe, math')
                        ? body.innerHTML.trim()
                        : '';
                } else {
                    value = field.value;
                }

                return [field.name || field.id, value];
            });

        return JSON.stringify({ fields, options: _options, pairs: _pairs, audioChildren: _audioChildren, passageChildren: _passageChildren });
    }

    function openModal(id) {
        const el = document.getElementById(id);

        if (!el) return;

        el.style.display = 'flex';
        requestAnimationFrame(function () { el.classList.add('show'); });
        document.body.style.overflow = 'hidden';
        document.documentElement.style.overflow = 'hidden';
        document.body.classList.add('qb-modal-open');
        document.documentElement.classList.add('qb-modal-open');

        if (id === 'm-addModal') {
            window.JftQuestionTranslations.load(window._currentQ?.content_translations_json);
            initQuestionAttachmentDropzone();
            questionFormTouched = false;
            questionModalPreviousWizardDirty = !!window.__examWizardDirty;
            questionModalPreviousEditingQuestion = !!window.__isEditingQuestion;
            setTimeout(function() {
                if (typeof window.CenterFormSelect !== 'undefined') {
                    const modal = document.getElementById('m-addModal');
                    if (modal) {
                        modal.querySelectorAll('select').forEach(function(sel) {
                            window.CenterFormSelect.sync(sel);
                        });
                    }
                }
                initQuestionEditors(document).then(function() {
                    syncQuestionContentSource();
                    refreshQuestionFormInitialSnapshot();
                });
            }, 50);

            initQuestionEditors(document).then(function() {
                syncQuestionContentSource();
                refreshQuestionFormInitialSnapshot();
            });
            if (typeof updateMondaiDropdown === 'function') {
                updateMondaiDropdown();
            }
            questionFormInitialSnapshot = getQuestionBankFormSnapshot();
        }
    }

    function showExitConfirmModal() {
        const el = document.getElementById('qbExitConfirmModal');

        if (!el) return;

        el.style.display = 'flex';
        requestAnimationFrame(function () { el.classList.add('show'); });
    }

    function hideExitConfirmModal() {
        const el = document.getElementById('qbExitConfirmModal');

        if (!el) return;

        el.classList.remove('show');
        setTimeout(function () { el.style.display = 'none'; }, 200);
    }

    function confirmForceCloseAddModal() {
        hideExitConfirmModal();
        const form = document.getElementById('questionForm');
        if (form && form.dataset.localMode === 'group_builder') {
            delete form.dataset.localMode;
        }
        closeModal('m-addModal', true);
    }

    function closeModal(id, forceClose) {
        const hasUnsavedChanges = questionFormTouched && questionFormInitialSnapshot !== null
            && getQuestionBankFormSnapshot() !== questionFormInitialSnapshot;
        if (id === 'm-addModal' && !forceClose && hasUnsavedChanges) {
            showExitConfirmModal();

            return false;
        }

        const el = document.getElementById(id);

        if (!el) return;

        if (id === 'm-addModal') {
            window.__isEditingQuestion = questionModalPreviousEditingQuestion;
            window.__examWizardDirty = questionModalPreviousWizardDirty;
            const form = document.getElementById('questionForm');
            if (form && form.dataset.localMode === 'group_builder') {
                delete form.dataset.localMode;
            }
            questionFormInitialSnapshot = null;
            questionFormTouched = false;
        }

        el.classList.remove('show');
        setTimeout(function () { el.style.display = 'none'; }, 300);
        document.body.style.overflow = '';
        document.documentElement.style.overflow = '';
        document.body.classList.remove('qb-modal-open');
        document.documentElement.classList.remove('qb-modal-open');
    }

    function closeEdit() {
        closeModal('m-addModal');
    }

    window.openModal = openModal;
    window.closeModal = closeModal;

    window.modalSectionsData = @json($sections ?? []);
    window.modalMondaisData = @json($mondais ?? []);

    function updateMondaiDropdown() {
        const sectionSelect = document.getElementById('fSectionCode');
        const mondaiGroup = document.getElementById('fMondaiSelectGroup');
        const mondaiSelect = document.getElementById('fMondaiSelect');
        const fMondaiId = document.getElementById('fMondaiId');

        if (!sectionSelect || !mondaiSelect || !mondaiGroup) return;

        const selectedSectionCode = sectionSelect.value;

        if (!selectedSectionCode || !window.modalSectionsData || !window.modalMondaisData || window.modalMondaisData.length === 0) {
            mondaiGroup.style.display = 'none';
            mondaiSelect.innerHTML = '<option value="">-- Chọn Mondai / Phần con --</option>';
            if (fMondaiId) fMondaiId.value = '';

            if (typeof updateMondaiScoringUI === 'function') updateMondaiScoringUI();

            return;
        }

        const section = window.modalSectionsData.find(s => s.section_code === selectedSectionCode);

        if (!section) {
            mondaiGroup.style.display = 'none';

            if (typeof updateMondaiScoringUI === 'function') updateMondaiScoringUI();

            return;
        }

        const filteredMondais = window.modalMondaisData.filter(m => m.section_id === section.id);

        if (filteredMondais.length > 0) {
            mondaiSelect.innerHTML = '<option value="">-- Chọn Mondai / Phần con --</option>';

            filteredMondais.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id;
                opt.textContent = m.mondai_name;
                mondaiSelect.appendChild(opt);
            });
            mondaiGroup.style.display = 'block';

            if (fMondaiId && fMondaiId.value) {
                const exists = filteredMondais.some(m => String(m.id) === String(fMondaiId.value));

                if (exists) {
                    mondaiSelect.value = fMondaiId.value;
                } else {
                    mondaiSelect.value = filteredMondais[0].id;
                    fMondaiId.value = filteredMondais[0].id;
                }
            } else {
                mondaiSelect.value = filteredMondais[0].id;
                if (fMondaiId) fMondaiId.value = filteredMondais[0].id;
            }
        } else {
            mondaiGroup.style.display = 'none';
            mondaiSelect.innerHTML = '<option value="">-- Chọn Mondai / Phần con --</option>';

            if (fMondaiId) fMondaiId.value = '';
        }

        if (typeof updateMondaiScoringUI === 'function') {
            updateMondaiScoringUI();
        }
    }

    function updateMondaiScoringUI() {
        const mondaiSelect = document.getElementById('fMondaiSelect');
        const fMondaiId = document.getElementById('fMondaiId');

        if (!mondaiSelect) return;

        const selectedMondaiId = mondaiSelect.value;

        if (fMondaiId) fMondaiId.value = selectedMondaiId || '';

        const selectedMondai = window.modalMondaisData ? window.modalMondaisData.find(m => String(m.id) === String(selectedMondaiId)) : null;
        const diemGroup = document.getElementById('diemGroup');
        const ptsInput = document.getElementById('fPoints');

        if (diemGroup && ptsInput) {
            if (selectedMondai) {
                const configuredPoints = typeof selectedMondai.question_points_json === 'string'
                    ? JSON.parse(selectedMondai.question_points_json || 'null') : selectedMondai.question_points;
                if (Array.isArray(configuredPoints)) {
                    const state = typeof getTargetMondaiState === 'function' ? getTargetMondaiState(selectedMondai.id) : null;
                    diemGroup.style.display = 'block';
                    ptsInput.readOnly = true;
                    ptsInput.style.background = '#f1f5f9';
                    ptsInput.style.cursor = 'not-allowed';
                    ptsInput.value = window._currentQ?.points ?? configuredPoints[state?.currentCount || 0] ?? 0;
                } else if (selectedMondai.scoring_mode === 'custom') {
                    diemGroup.style.display = 'block';
                    ptsInput.removeAttribute('readonly');
                    ptsInput.style.background = '#ffffff';
                    ptsInput.style.cursor = 'text';

                    if (window._currentQ && Number(window._currentQ.points) > 0) {
                        ptsInput.value = window._currentQ.points;
                    } else {
                        ptsInput.value = selectedMondai.points_per_question || 1.0;
                    }
                } else {
                    diemGroup.style.display = 'none';
                    ptsInput.setAttribute('readonly', 'readonly');
                    ptsInput.style.background = '#f1f5f9';
                    ptsInput.style.cursor = 'not-allowed';
                    ptsInput.value = selectedMondai.points_per_question || 1.0;
                }
            } else {
                diemGroup.style.display = 'none';
                ptsInput.setAttribute('readonly', 'readonly');
                ptsInput.style.background = '#f1f5f9';
                ptsInput.style.cursor = 'not-allowed';
            }
        }

        const questionType = document.getElementById('fLoai')?.value;

        if (questionType === 'AUDIO_TRAC_NGHIEM' && _audioChildren.length) {
            rebalanceNestedChildPoints(_audioChildren);
            renderNestedChildren('audio');
        }

        if (questionType === 'DOC_DOAN_TRAC_NGHIEM' && _passageChildren.length) {
            rebalanceNestedChildPoints(_passageChildren);
            renderNestedChildren('passage');
        }
    }

    const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
    const QUESTION_MEDIA_UPLOAD_MAX_BYTES = 8 * 1024 * 1024;
    const GROUP_QUESTION_MEDIA_UPLOAD_MAX_BYTES = 10 * 1024 * 1024;
    const QUESTION_AUDIO_UPLOAD_EXTENSIONS = ['mp3', 'mp4'];
    const QUESTION_IMAGE_UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png'];
    const QUESTION_ATTACHMENT_UPLOAD_EXTENSIONS = ['mp3', 'mp4', 'jpg', 'jpeg', 'png'];
    const QUESTION_AUDIO_UPLOAD_MIME_PREFIXES = ['audio/'];
    const QUESTION_IMAGE_UPLOAD_MIME_TYPES = ['image/jpeg', 'image/png'];
    const SUPPORTS_NESTED_CHILD_POINTS = @json($supportsNestedChildPoints);
    let _options = [];
    let _pairs = [];
    let _audioChildren = [];
    let _passageChildren = [];
    let groupQuestionMediaFiles = [];
    const groupQuestionMediaObjectUrls = new WeakMap();

    function escHtml(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

    function decodeHtmlEntities(s) { const d = document.createElement('textarea'); d.innerHTML = String(s || ''); return d.value; }

    function escAttr(s) { return (s || '').toString().replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;'); }

    function genId() { return 'p-' + Date.now() + '-' + Math.random().toString(36).substr(2, 6); }

    function createDefaultChoiceOptions(count = 4, firstCorrect = false) {
        return Array.from({ length: count }, function(_, index) {
            return { text: '', is_correct: firstCorrect && index === 0 };
        });
    }

    function roundNestedChildPoints(value) {
        return Math.round(value * 10000) / 10000;
    }

    function getNestedChildDefaultPoints() {
        const points = parseFloat(document.getElementById('fPoints')?.value || '0');

        return points > 0 ? roundNestedChildPoints(points) : 1;
    }

    function normalizeNestedChildPointLock(child) {
        if (!child) {
            return;
        }

        child.points_locked = child.points_locked === true
            || child.points_locked === 1
            || child.points_locked === '1'
            || child.points_locked === 'true';
    }

    function normalizeNestedChildPoints(child) {
        if (!child || !SUPPORTS_NESTED_CHILD_POINTS) {
            return;
        }

        const parsedPoints = parseFloat(child.points);
        child.points = parsedPoints > 0 ? roundNestedChildPoints(parsedPoints) : getNestedChildDefaultPoints();
        normalizeNestedChildPointLock(child);
    }

    function getNestedChildrenStore(mode) {
        return mode === 'audio' ? _audioChildren : _passageChildren;
    }

    function getSelectedMondaiForNestedChildren() {
        const mondaiSelect = document.getElementById('fMondaiSelect');
        const hiddenMondaiId = document.getElementById('fMondaiId');
        const mondaiId = mondaiSelect?.value || hiddenMondaiId?.value || '';

        if (!mondaiId || !Array.isArray(window.modalMondaisData)) {
            return null;
        }

        return window.modalMondaisData.find((mondai) => String(mondai.id) === String(mondaiId)) || null;
    }

    function shouldAutoRebalanceNestedChildPoints(children) {
        if (!SUPPORTS_NESTED_CHILD_POINTS || !Array.isArray(children) || children.length === 0) {
            return false;
        }

        const mondai = getSelectedMondaiForNestedChildren();
        const totalScore = parseFloat(mondai?.total_score || 0);
        const questionCount = parseInt(mondai?.question_count || 0, 10) || 0;

        return !!mondai && totalScore > 0 && questionCount === children.length;
    }

    function rebalanceNestedChildPoints(children) {
        if (!shouldAutoRebalanceNestedChildPoints(children)) {
            return;
        }

        const mondai = getSelectedMondaiForNestedChildren();
        const totalUnits = Math.max(0, Math.round((parseFloat(mondai?.total_score || 0) || 0) * 10000));
        const unlockedChildren = [];
        let lockedUnits = 0;

        children.forEach(function(child) {
            normalizeNestedChildPoints(child);

            if (child.points_locked) {
                const pointsUnits = Math.max(0, Math.round((parseFloat(child.points || 0) || 0) * 10000));
                lockedUnits += pointsUnits;
                return;
            }

            unlockedChildren.push(child);
        });

        if (unlockedChildren.length === 0 || lockedUnits >= totalUnits) {
            return;
        }

        const remainingUnits = totalUnits - lockedUnits;
        const baseUnits = Math.floor(remainingUnits / unlockedChildren.length);
        const remainderUnits = remainingUnits % unlockedChildren.length;

        unlockedChildren.forEach(function(child, index) {
            child.points = roundNestedChildPoints((baseUnits + (index < remainderUnits ? 1 : 0)) / 10000);
        });
    }

    function updateNestedChildPoints(mode, childIndex, nextValue) {
        const target = getNestedChildrenStore(mode);
        const child = target[childIndex];

        if (!child) {
            return;
        }

        child.points = nextValue;
        child.points_locked = true;
        rebalanceNestedChildPoints(target);
        renderNestedChildren(mode);
    }

    function toggleNestedChildPointLock(mode, childIndex, checked) {
        const target = getNestedChildrenStore(mode);
        const child = target[childIndex];

        if (!child) {
            return;
        }

        child.points_locked = !!checked;
        rebalanceNestedChildPoints(target);
        renderNestedChildren(mode);
    }

    function getFileExtension(fileName) {
        const parts = String(fileName || '').toLowerCase().split('.');
        return parts.length > 1 ? parts.pop() : '';
    }

    function validateMediaFile(file, allowedExtensions, label, allowedMimeChecks = [], maxBytes = QUESTION_MEDIA_UPLOAD_MAX_BYTES) {
        if (!file) {
            return true;
        }

        const extension = getFileExtension(file.name);

        if (!allowedExtensions.includes(extension)) {
            showQuestionToast(`${label} chỉ hỗ trợ định dạng: ${allowedExtensions.join(', ')}.`, 'error');

            return false;
        }

        const mimeType = String(file.type || '').toLowerCase();

        if (allowedMimeChecks.length && mimeType) {
            const isMimeAllowed = allowedMimeChecks.some(function(check) {
                const normalizedCheck = String(check || '').toLowerCase().trim();

                if (!normalizedCheck) {
                    return false;
                }

                if (normalizedCheck.endsWith('/')) {
                    return mimeType.startsWith(normalizedCheck);
                }

                return mimeType === normalizedCheck;
            });

            if (!isMimeAllowed) {
                showQuestionToast(`${label} không đúng loại media cho phép.`, 'error');

                return false;
            }
        }

        const exceedsLimit = maxBytes === QUESTION_MEDIA_UPLOAD_MAX_BYTES
            ? (file.size || 0) >= maxBytes
            : (file.size || 0) > maxBytes;
        if (exceedsLimit) {
            showQuestionToast(maxBytes === GROUP_QUESTION_MEDIA_UPLOAD_MAX_BYTES
                ? `${label} không được vượt quá 10MB.`
                : `${label} phải nhỏ hơn 8MB.`, 'error');

            return false;
        }

        return true;
    }

    function handleAudioFileChange(input) {
        const file = input?.files?.[0];

        if (!file) {
            return;
        }

        if (!validateMediaFile(file, QUESTION_AUDIO_UPLOAD_EXTENSIONS, 'File audio', QUESTION_AUDIO_UPLOAD_MIME_PREFIXES)) {
            input.value = '';
            updateAudioPreview('');
            return;
        }

        updateAudioPreview(URL.createObjectURL(file));
    }

    function handleAudioImageChange(input) {
        const file = input?.files?.[0];

        if (!file) {
            return;
        }

        if (!validateMediaFile(file, QUESTION_IMAGE_UPLOAD_EXTENSIONS, 'Ảnh minh hoạ', QUESTION_IMAGE_UPLOAD_MIME_TYPES)) {
            input.value = '';
            updateAudioImagePreview('');
            return;
        }

        updateAudioImagePreview(URL.createObjectURL(file));
    }

    function shouldShowQuestionAttachmentSection(questionType = null) {
        const resolvedType = String(questionType || document.getElementById('fLoai')?.value || '').toUpperCase();

        return document.getElementById('questionForm')?.dataset.localMode === 'group_builder'
            || !['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'VUNG_NONG'].includes(resolvedType);
    }

    function renderGroupQuestionMediaList() {
        const list = document.getElementById('groupQuestionMediaList');
        if (!list) return;
        list.replaceChildren();
        groupQuestionMediaFiles.forEach((item, index) => {
            const row = document.createElement('div');
            row.style.cssText = 'display:flex;align-items:center;gap:12px;padding:10px;margin-bottom:8px;background:#fff;border:1px solid #dbe3ee;border-radius:10px';
            const number = document.createElement('strong');
            number.textContent = String(index + 1) + '.';
            const name = document.createElement('span');
            name.textContent = item.name || 'Tệp minh họa';
            name.style.cssText = 'flex:1;overflow-wrap:anywhere;font-size:13px;color:#334155';
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = 'Xóa';
            button.setAttribute('aria-label', 'Xóa tệp ' + (index + 1));
            button.style.cssText = 'border:0;background:#fee2e2;color:#b91c1c;border-radius:7px;padding:6px 10px;cursor:pointer';
            button.addEventListener('click', () => {
                groupQuestionMediaFiles.splice(index, 1);
                renderGroupQuestionMediaList();
            });
            row.append(number, name, button);
            list.appendChild(row);
            let url = normalizeMediaUrl(item.path);
            if (item.file) {
                if (!groupQuestionMediaObjectUrls.has(item.file)) {
                    groupQuestionMediaObjectUrls.set(item.file, URL.createObjectURL(item.file));
                }
                url = groupQuestionMediaObjectUrls.get(item.file);
            }
            const extension = String(item.name || item.path || '').split('?')[0].split('.').pop().toLowerCase();
            let preview = null;
            if (['jpg', 'jpeg', 'png'].includes(extension)) {
                preview = document.createElement('img');
                preview.alt = item.name || 'Ảnh minh họa';
                preview.style.cssText = 'display:block;max-width:220px;max-height:160px;margin:0 0 12px 24px;border-radius:8px';
            } else if (extension === 'mp3') {
                preview = document.createElement('audio');
                preview.controls = true;
                preview.style.cssText = 'display:block;width:min(100%,420px);margin:0 0 12px 24px';
            } else if (extension === 'mp4') {
                preview = document.createElement('video');
                preview.controls = true;
                preview.style.cssText = 'display:block;max-width:320px;max-height:180px;margin:0 0 12px 24px';
            }
            if (preview) {
                preview.src = url;
                list.appendChild(preview);
            }
        });
    }

    function restoreGroupQuestionMedia(items) {
        groupQuestionMediaFiles = Array.isArray(items) ? items.map(item => ({
            path: item.path || '',
            name: item.name || '',
            file: item.file instanceof File ? item.file : null
        })) : [];
        renderGroupQuestionMediaList();
    }

    function addGroupQuestionMediaFiles(files) {
        Array.from(files || []).forEach(file => {
            if (validateMediaFile(file, QUESTION_ATTACHMENT_UPLOAD_EXTENSIONS, 'File minh hoạ câu hỏi', [], GROUP_QUESTION_MEDIA_UPLOAD_MAX_BYTES)) {
                groupQuestionMediaFiles.push({ path: '', name: file.name, file: file });
            }
        });
        renderGroupQuestionMediaList();
        document.getElementById('fQuestionAttachment').value = '';
    }

    function collectGroupQuestionMedia() {
        return groupQuestionMediaFiles.map(item => ({ path: item.path || '', name: item.name || '', file: item.file || null }));
    }

    function renderQuestionAttachmentPreview(url, fileName = '') {
        const preview = document.getElementById('questionAttachmentPreview');
        const removeBtn = document.getElementById('btnRemoveQuestionAttachment');

        if (!preview) {
            return;
        }

        const normalizedUrl = normalizeMediaUrl(url);
        const lowerName = String(fileName || url || '').split(/[?#]/)[0].toLowerCase();

        if (!url) {
            preview.innerHTML = `
                <div class="qb-dropzone-prompt">
                    <i class="fa fa-cloud-upload" style="font-size:24px;color:#94a3b8;margin-bottom:6px;display:block"></i>
                    <span style="color:#334155;font-weight:600;font-size:13px;display:block">Nhấn để chọn tệp hoặc kéo thả file vào đây</span>
                    <span style="color:#94a3b8;font-size:11.5px">Hỗ trợ hình ảnh (PNG, JPG), âm thanh (MP3) hoặc video (MP4)</span>
                </div>
            `;
            if (removeBtn) removeBtn.style.display = 'none';
            initQuestionAttachmentDropzone();
            return;
        }

        if (removeBtn) removeBtn.style.display = 'inline-flex';

        if (/\.(png|jpe?g)$/i.test(lowerName) || lowerName.startsWith('data:image/')) {
            preview.innerHTML = `<img src="${escAttr(normalizedUrl)}" alt="Ảnh minh hoạ câu hỏi" style="max-width:100%;max-height:240px;border-radius:12px;object-fit:contain;box-shadow:0 4px 12px rgba(0,0,0,0.08)">`;
            return;
        }

        if (/\.mp4$/i.test(lowerName) || lowerName.startsWith('data:video/')) {
            preview.innerHTML = `<video controls style="display:block;max-width:100%;max-height:240px;margin:0 auto;border-radius:12px;background:#000;box-shadow:0 4px 12px rgba(0,0,0,0.15)"><source src="${escAttr(normalizedUrl)}" type="video/mp4"></video>`;
            return;
        }

        if (/\.mp3$/i.test(lowerName) || lowerName.startsWith('data:audio/')) {
            preview.innerHTML = `<audio controls style="display:block;width:100%;margin-top:4px"><source src="${escAttr(normalizedUrl)}" type="audio/mpeg"></audio>`;
            return;
        }

        preview.innerHTML = `<a href="${escAttr(normalizedUrl)}" target="_blank" style="display:inline-flex;align-items:center;gap:8px;color:#1E3A8A;font-weight:600;text-decoration:none"><i class="fa fa-paperclip"></i> Xem file đính kèm (${escHtml(fileName || 'Media')})</a>`;
    }

    function initQuestionAttachmentDropzone() {
        const preview = document.getElementById('questionAttachmentPreview');
        const input = document.getElementById('fQuestionAttachment');
        if (!preview || !input || preview.dataset.dropzoneBound === '1') return;
        preview.dataset.dropzoneBound = '1';

        ['dragenter', 'dragover'].forEach(eventName => {
            preview.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                preview.style.borderColor = 'var(--primary-color, #1E3A8A)';
                preview.style.background = 'rgba(30, 58, 138, 0.05)';
            });
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            preview.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                preview.style.borderColor = '#cbd5e1';
                preview.style.background = '#fff';
            });
        });

        preview.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            preview.style.borderColor = '#cbd5e1';
            preview.style.background = '#fff';

            const files = e.dataTransfer?.files;
            if (files && files.length > 0) {
                if (document.getElementById('questionForm')?.dataset.localMode === 'group_builder') {
                    addGroupQuestionMediaFiles(files);
                    return;
                }
                try {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    input.files = dt.files;
                } catch (err) {}
                handleQuestionAttachmentChange(input);
            }
        });

        preview.addEventListener('click', (e) => {
            if (e.target.closest('video, audio, a, button')) return;
            input.click();
        });
    }

    function removeQuestionAttachmentFile() {
        if (document.getElementById('questionForm')?.dataset.localMode === 'group_builder') {
            restoreGroupQuestionMedia([]);
            return;
        }
        const input1 = document.getElementById('fQuestionAttachment');
        const input2 = document.getElementById('fQuestionBankUpload');
        if (input1) input1.value = '';
        if (input2) input2.value = '';
        updateQuestionAttachmentPreview('');
    }

    function updateQuestionAttachmentPreview(url, fileName = '') {
        renderQuestionAttachmentPreview(url, fileName);
    }

    function renderQuestionAttachmentCard(url, label = 'Tệp minh hoạ câu hỏi') {
        const normalizedUrl = normalizeMediaUrl(url);
        const lowerName = String(url || '').split(/[?#]/)[0].toLowerCase();

        if (!url) {
            return '';
        }

        if (/\.(png|jpe?g)$/i.test(lowerName)) {
            return `
                <div style="margin:-4px 0 14px">
                    <img src="${normalizedUrl}" style="display:block;max-width:100%;max-height:260px;border-radius:12px;border:1px solid #e2e8f0;background:#fff;object-fit:contain">
                </div>
            `;
        }

        if (/\.mp4$/i.test(lowerName)) {
            return `
                <div style="margin:-4px 0 14px">
                    <video controls style="display:block;max-width:100%;border-radius:12px;background:#000"><source src="${normalizedUrl}" type="video/mp4"></video>
                </div>
            `;
        }

        if (/\.mp3$/i.test(lowerName)) {
            return `
                <div style="margin:-4px 0 14px">
                    <audio controls style="display:block;width:100%"><source src="${normalizedUrl}" type="audio/mpeg"></audio>
                </div>
            `;
        }

        return `
            <div style="margin:-4px 0 14px">
                <a href="${normalizedUrl}" target="_blank" style="display:inline-flex;align-items:center;gap:8px;color:#4f46e5;text-decoration:none">
                    <i class="fa fa-paperclip"></i> ${escHtml(label)}
                </a>
            </div>
        `;
    }

    function handleQuestionAttachmentChange(input) {
        if (document.getElementById('questionForm')?.dataset.localMode === 'group_builder') {
            addGroupQuestionMediaFiles(input?.files);
            return;
        }
        const file = input?.files?.[0];

        if (!file) {
            updateQuestionAttachmentPreview('');
            return;
        }

        if (!validateMediaFile(file, QUESTION_ATTACHMENT_UPLOAD_EXTENSIONS, 'File minh hoạ câu hỏi')) {
            input.value = '';
            updateQuestionAttachmentPreview('');
            return;
        }

        updateQuestionAttachmentPreview(URL.createObjectURL(file), file.name);
    }

    function isPictureChoiceType(questionType = null) {
        const resolvedType = String(questionType || document.getElementById('fLoai')?.value || '').toUpperCase();

        return resolvedType === 'AUDIO_CHON_TRANH' || resolvedType === 'CHON_HINH_ANH';
    }

    function isAudioPictureType() {
        return document.getElementById('fLoai')?.value === 'AUDIO_CHON_TRANH';
    }

    function wrapQuestionContentTag(tagName) {
        const input = document.getElementById('fNoiDung');

        if (!input) return;

        const start = input.selectionStart ?? 0;
        const end = input.selectionEnd ?? 0;
        const currentValue = input.value || '';
        const selectedText = currentValue.slice(start, end);
        const placeholderText = selectedText || 'từ cần gạch chân';
        const openTag = `<${tagName}>`;
        const closeTag = `</${tagName}>`;
        const replacement = `${openTag}${placeholderText}${closeTag}`;

        input.value = currentValue.slice(0, start) + replacement + currentValue.slice(end);
        input.focus();

        const selectionStart = start + openTag.length;
        const selectionEnd = selectionStart + placeholderText.length;
        input.setSelectionRange(selectionStart, selectionEnd);
    }

    function syncQuestionContentRequirement(questionType) {
        const input = document.getElementById('fNoiDung');

        if (!input) return;

        const label = document.getElementById('noiDungLabel');

        if (questionType === 'AUDIO_TRAC_NGHIEM' || questionType === 'AUDIO_CHON_TRANH' || questionType === 'CHON_HINH_ANH') {
            input.removeAttribute('required');
            input.placeholder = questionType === 'AUDIO_TRAC_NGHIEM'
                ? 'Có thể để trống với dạng nghe audio + câu hỏi con...'
                : (questionType === 'AUDIO_CHON_TRANH'
                    ? 'Nội dung câu hỏi (Không bắt buộc với dạng nghe chọn tranh)...'
                    : 'Nội dung câu hỏi (Không bắt buộc với dạng chọn hình ảnh)...');

            if (label) {
                label.innerHTML = 'Nội dung câu hỏi (Không bắt buộc)';
            }

            return;
        }

        input.setAttribute('required', 'required');
        input.placeholder = 'Nhập nội dung câu hỏi...';

        if (label) {
            label.innerHTML = 'Nội dung câu hỏi *';
        }
    }

    function createNestedChildState(defaultType = 'CHON_MOT') {
        const childType = defaultType === 'DUNG_SAI' ? 'DUNG_SAI' : defaultType;

        return {
            id: genId(),
            noi_dung: '',
            loai: childType,
            points: getNestedChildDefaultPoints(),
            points_locked: false,
            giai_thich: '',
            options: childType === 'DUNG_SAI'
                ? [
                    { text: 'Đúng', is_correct: true },
                    { text: 'Sai', is_correct: false }
                ]
                : [
                    { text: '', is_correct: true },
                    { text: '', is_correct: false },
                    { text: '', is_correct: false },
                    { text: '', is_correct: false }
                ]
        };
    }

    function normalizeNestedChildOptions(child) {
        if (!Array.isArray(child.options)) {
            child.options = [];
        }

        if ((child.loai || 'CHON_MOT') === 'DUNG_SAI') {
            const defaults = ['Đúng', 'Sai'];
            child.options = defaults.map(function(label, index) {
                const current = child.options[index] || {};
                return {
                    text: current.text || label,
                    is_correct: !!current.is_correct
                };
            });

            if (!child.options.some(function(option) { return option.is_correct; })) {
                child.options[0].is_correct = true;
            }

            return;
        }

        const nextOptions = child.options.slice(0, 6);

        while (nextOptions.length < 2) {
            nextOptions.push({ text: '', is_correct: false });
        }

        child.options = nextOptions.map(function(option) {
            return {
                text: option.text || '',
                is_correct: !!option.is_correct
            };
        });
    }

    function createOptionRow(opt, i, isMulti, isPictureChoice) {
        const row = document.createElement('div');
        row.className = 'opt-row' + (opt.is_correct ? ' correct-opt' : '');
        const imageUrl = opt.image_preview || opt.image || '';

        const imageHtml = isPictureChoice ? `
                <div style="width:170px;flex-shrink:0">
                    <div id="optionImagePreview_${i}" style="height:96px;border:1px dashed #cbd5e1;border-radius:10px;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:8px">
                        ${imageUrl ? `<img src="${escAttr(normalizeMediaUrl(imageUrl))}" alt="Ảnh phương án ${LETTERS[i] || i + 1}" style="width:100%;height:100%;object-fit:cover">` : '<span style="font-size:12px;color:#94a3b8">Chưa có ảnh</span>'}
                    </div>
                    <input type="file" name="option_images[${i}]" class="fc"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png" style="font-size:12px;padding:8px"
                        onchange="previewOptionImage(${i}, this)">
                </div>
            ` : '';

        row.innerHTML = `<span class="opt-label">${LETTERS[i] || '?'}</span>
            <textarea id="fOptionText_${i}" class="fc js-rich-editor" data-editor-profile="mini" style="min-height:72px;flex:1" placeholder="${isPictureChoice ? 'Mô tả ngắn cho hình ảnh...' : 'Lựa chọn...'}" oninput="_options[${i}].text=this.value;syncOptionsToForm()">${escHtml(opt.text)}</textarea>
            ${imageHtml}
            <input type="${isMulti ? 'checkbox' : 'radio'}" class="opt-check" name="__opt_correct_ui" ${opt.is_correct ? 'checked' : ''} onchange="toggleCorrect(${i}, this.checked, ${isMulti})">
            <button type="button" class="opt-del" onclick="removeOption(${i})"><i class="fa fa-times"></i></button>`;

        if (isPictureChoice && opt.image_file) {
            const fileInput = row.querySelector(`input[name="option_images[${i}]"]`);

            try {
                const transfer = new DataTransfer();
                transfer.items.add(opt.image_file);
                fileInput.files = transfer.files;
            } catch (error) {
            }
        }

        return row;
    }

    function buildOptionsHTML() {
        const list = document.getElementById('optionsList');
        list.innerHTML = '';
        const isMulti = document.getElementById('fLoai').value === 'CHON_NHIEU';
        const isPictureChoice = isPictureChoiceType();

        _options.forEach(function (opt, i) {
            const row = createOptionRow(opt, i, isMulti, isPictureChoice);
            list.appendChild(row);
        });

        syncOptionsToForm();
        document.getElementById('optCountBadge').textContent = _options.length + ' lựa chọn';
        initQuestionEditors(list);
    }

    function syncOptionsToForm() {
        document.querySelectorAll('[name^="options["]').forEach(el => el.remove());
        const form = document.getElementById('questionForm');

        _options.forEach((opt, i) => {
            const t = document.createElement('input'); t.type = 'hidden'; t.name = `options[${i}][text]`; t.value = opt.text || (isPictureChoiceType() ? `Ảnh ${LETTERS[i] || i + 1}` : '');
            form.appendChild(t);
            if (opt.image) {
                const img = document.createElement('input'); img.type = 'hidden'; img.name = `options[${i}][image]`; img.value = opt.image;
                form.appendChild(img);
            }
            if (opt.is_correct) {
                const c = document.createElement('input'); c.type = 'hidden'; c.name = `options[${i}][is_correct]`; c.value = '1';
                form.appendChild(c);
            }
        });
    }

    function toggleCorrect(idx, checked, isMulti) {
        if (!isMulti) _options.forEach((o, i) => _options[i].is_correct = false);

        _options[idx].is_correct = checked;

        document.querySelectorAll('#optionsList .opt-row').forEach((row, i) => {
            row.classList.toggle('correct-opt', !!_options[i]?.is_correct);
        });
        syncOptionsToForm();
    }

    function addOption() {
        const isPictureChoice = isPictureChoiceType();
        const nextOption = { text: '', is_correct: false };

        if (isPictureChoice) {
            nextOption.image = '';
        }

        _options.push(nextOption);

        const list = document.getElementById('optionsList');
        const isMulti = document.getElementById('fLoai').value === 'CHON_NHIEU';
        const row = createOptionRow(nextOption, _options.length - 1, isMulti, isPictureChoice);
        list.appendChild(row);
        syncOptionsToForm();
        document.getElementById('optCountBadge').textContent = _options.length + ' lựa chọn';
        initQuestionEditors(row);
    }

    function removeOption(idx) { _options.splice(idx, 1); buildOptionsHTML(); }

    function previewOptionImage(index, input) {
        if (!input.files || !input.files[0]) return;

        if (!validateMediaFile(
            input.files[0],
            QUESTION_IMAGE_UPLOAD_EXTENSIONS,
            `Ảnh phương án ${LETTERS[index] || index + 1}`,
            QUESTION_IMAGE_UPLOAD_MIME_TYPES
        )) {
            input.value = '';
            delete _options[index].image_file;
            delete _options[index].image_preview;
            const preview = document.getElementById(`optionImagePreview_${index}`);

            if (preview) {
                if (_options[index].image) {
                    preview.innerHTML = `<img src="${escAttr(normalizeMediaUrl(_options[index].image))}" alt="Ảnh phương án ${LETTERS[index] || index + 1}" style="width:100%;height:100%;object-fit:cover">`;
                } else {
                    preview.innerHTML = '<span style="font-size:12px;color:#94a3b8">Chưa có ảnh</span>';
                }
            }

            return;
        }

        const url = URL.createObjectURL(input.files[0]);
        _options[index].image_file = input.files[0];
        _options[index].image_preview = url;
        const preview = document.getElementById(`optionImagePreview_${index}`);

        if (preview) {
            preview.innerHTML = `<img src="${escAttr(url)}" alt="Ảnh phương án ${LETTERS[index] || index + 1}" style="width:100%;height:100%;object-fit:cover">`;
        }
    }

    function buildPairsHTML() {
        const list = document.getElementById('pairsList');
        list.innerHTML = '';

        _pairs.forEach((pair, i) => {
            const row = document.createElement('div'); row.className = 'pair-row';
            row.innerHTML = `<textarea id="fPairLeft_${i}" class="fc js-rich-editor" data-editor-profile="mini" style="min-height:72px" placeholder="Vế trái..." oninput="_pairs[${i}].left = this.value; syncPairsToForm()">${escHtml(pair.left)}</textarea>
            <span class="pair-arrow">→</span>
            <textarea id="fPairRight_${i}" class="fc js-rich-editor" data-editor-profile="mini" style="min-height:72px" placeholder="Vế phải..." oninput="_pairs[${i}].right = this.value; syncPairsToForm()">${escHtml(pair.right)}</textarea>
            <button type="button" class="pair-del" onclick="removePair(${i})"><i class="fa fa-times"></i></button>`;
            list.appendChild(row);
        });

        syncPairsToForm();
        document.getElementById('pairCountBadge').textContent = _pairs.length + ' cặp';
        initQuestionEditors(list);
    }

    function syncPairsToForm() {
        document.querySelectorAll('[name^="pairs["]').forEach(el => el.remove());
        const form = document.getElementById('questionForm');

        _pairs.forEach((pair, i) => {
            [['id', pair.id], ['left', pair.left || ''], ['right', pair.right || '']].forEach(f => {
                const inp = document.createElement('input'); inp.type = 'hidden'; inp.name = `pairs[${i}][${f[0]}]`; inp.value = f[1];
                form.appendChild(inp);
            });
        });
    }

    function addPair() { _pairs.push({ id: genId(), left: '', right: '' }); buildPairsHTML(); }
    function removePair(idx) { _pairs.splice(idx, 1); buildPairsHTML(); }

    function addAudioChild() {
        _audioChildren.push(createNestedChildState('CHON_MOT'));
        renderNestedChildren('audio');
    }

    function removeAudioChild(idx) {
        _audioChildren.splice(idx, 1);
        renderNestedChildren('audio');
    }

    function addPassageChild() {
        _passageChildren.push(createNestedChildState('CHON_MOT'));
        renderNestedChildren('passage');
    }

    function removePassageChild(idx) {
        _passageChildren.splice(idx, 1);
        renderNestedChildren('passage');
    }

    function updateNestedChildType(mode, childIndex, nextType) {
        const target = mode === 'audio' ? _audioChildren : _passageChildren;
        const child = target[childIndex];

        if (!child) return;

        child.loai = nextType;
        normalizeNestedChildOptions(child);

        if (nextType === 'CHON_MOT' && !child.options.some(function(option) { return option.is_correct; })) {
            child.options[0].is_correct = true;
        }

        renderNestedChildren(mode);
    }

    function toggleNestedChildCorrect(mode, childIndex, optionIndex, checked) {
        const target = mode === 'audio' ? _audioChildren : _passageChildren;
        const child = target[childIndex];

        if (!child) return;

        const isMulti = child.loai === 'CHON_NHIEU';

        if (!isMulti) {
            child.options.forEach(function(option, index) {
                option.is_correct = index === optionIndex ? checked : false;
            });
        } else {
            child.options[optionIndex].is_correct = checked;
        }

        if (!child.options.some(function(option) { return option.is_correct; })) {
            child.options[0].is_correct = true;
        }

        syncNestedChildrenToForm();
        renderNestedChildren(mode);
    }

    function addNestedChildOption(mode, childIndex) {
        const target = mode === 'audio' ? _audioChildren : _passageChildren;
        const child = target[childIndex];

        if (!child || child.loai === 'DUNG_SAI' || child.options.length >= 6) {
            return;
        }

        child.options.push({ text: '', is_correct: false });
        renderNestedChildren(mode);
    }

    function removeNestedChildOption(mode, childIndex, optionIndex) {
        const target = mode === 'audio' ? _audioChildren : _passageChildren;
        const child = target[childIndex];

        if (!child || child.options.length <= 2) {
            return;
        }

        child.options.splice(optionIndex, 1);

        if (!child.options.some(function(option) { return option.is_correct; })) {
            child.options[0].is_correct = true;
        }

        renderNestedChildren(mode);
    }

    function renderNestedChildren(mode) {
        const target = mode === 'audio' ? _audioChildren : _passageChildren;
        const list = document.getElementById(mode === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
        const theme = mode === 'audio'
            ? { border: '#fef08a', title: '#854d0e', bg: '#fffef7' }
            : { border: '#bfdbfe', title: '#1d4ed8', bg: '#ffffff' };

        if (!list) return;

        list.innerHTML = '';
        target.forEach(function(child) {
            normalizeNestedChildOptions(child);
            normalizeNestedChildPoints(child);
        });
        rebalanceNestedChildPoints(target);
        target.forEach((child, cIdx) => {
            const isMulti = child.loai === 'CHON_NHIEU';
            const isTrueFalse = child.loai === 'DUNG_SAI';
            const div = document.createElement('div');
            div.className = 'qb-nested-child-card';
            div.style.background = theme.bg;
            div.style.border = `1px solid ${theme.border}`;
            div.innerHTML = `
            <button type="button" class="qb-nested-child-remove" onclick="${mode === 'audio' ? 'removeAudioChild' : 'removePassageChild'}(${cIdx})"><i class="fa fa-times"></i></button>
            <div class="qb-nested-child-head">
                <div class="qb-nested-child-head-main">
                    <div class="qb-nested-child-head-title" style="color:${theme.title}">Câu hỏi #${cIdx + 1}</div>
                    <select class="fc" onchange="updateNestedChildType('${mode}', ${cIdx}, this.value)">
                    <option value="CHON_MOT" ${child.loai === 'CHON_MOT' ? 'selected' : ''}>1 lựa chọn đúng</option>
                    <option value="CHON_NHIEU" ${child.loai === 'CHON_NHIEU' ? 'selected' : ''}>Nhiều lựa chọn đúng</option>
                    <option value="DUNG_SAI" ${child.loai === 'DUNG_SAI' ? 'selected' : ''}>Đúng / Sai</option>
                    </select>
                </div>
                ${SUPPORTS_NESTED_CHILD_POINTS ? `
                    <div class="qb-nested-child-score">
                        <label class="qb-nested-child-score-label">Điểm câu con</label>
                        <input type="number" min="0.0001" step="0.0001" class="fc qb-nested-child-score-input" value="${escAttr(child.points || getNestedChildDefaultPoints())}" onchange="updateNestedChildPoints('${mode}', ${cIdx}, this.value)">
                        <label class="qb-nested-child-lock">
                            <input type="checkbox" ${child.points_locked ? 'checked' : ''} onchange="toggleNestedChildPointLock('${mode}', ${cIdx}, this.checked)">
                            Giữ điểm riêng
                        </label>
                    </div>
                ` : ''}
            </div>
            <textarea id="fNestedPrompt_${mode}_${cIdx}" class="fc js-rich-editor" data-editor-profile="block" style="min-height:110px;margin-bottom:10px" placeholder="${mode === 'audio' ? 'Có thể để trống với TOEIC Part 1...' : 'Nội dung câu hỏi...'}" oninput="${mode === 'audio' ? '_audioChildren' : '_passageChildren'}[${cIdx}].noi_dung=this.value">${escHtml(child.noi_dung)}</textarea>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">
                ${child.options.map((opt, oIdx) => `
                    <div style="display:flex;align-items:flex-start;gap:6px;background:#f8fafc;padding:8px 10px;border-radius:8px">
                        <input type="${isMulti ? 'checkbox' : 'radio'}" name="nested_child_${mode}_${child.id}_correct" ${opt.is_correct ? 'checked' : ''} onchange="toggleNestedChildCorrect('${mode}', ${cIdx}, ${oIdx}, this.checked)" style="margin-top:10px">
                        <textarea id="fNestedOption_${mode}_${cIdx}_${oIdx}" class="fc js-rich-editor" data-editor-profile="mini" style="min-height:72px;flex:1" placeholder="${isTrueFalse ? (oIdx === 0 ? 'Đúng' : 'Sai') : ('Đáp án ' + (LETTERS[oIdx] || (oIdx + 1)))}" oninput="${mode === 'audio' ? '_audioChildren' : '_passageChildren'}[${cIdx}].options[${oIdx}].text=this.value">${escHtml(opt.text)}</textarea>
                        ${isTrueFalse ? '' : `<button type="button" class="opt-del" onclick="removeNestedChildOption('${mode}', ${cIdx}, ${oIdx})"><i class="fa fa-times"></i></button>`}
                    </div>
                `).join('')}
            </div>
            ${isTrueFalse ? '' : `<button type="button" class="qb-btn qb-btn-outline" style="padding:8px 12px;font-size:12px;margin-bottom:10px" onclick="addNestedChildOption('${mode}', ${cIdx})"><i class="fa fa-plus"></i> Thêm đáp án</button>`}
            <label style="display:block;margin-bottom:6px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Giải thích đáp án cho câu con</label>
            <textarea id="fNestedExplain_${mode}_${cIdx}" class="fc js-rich-editor" data-editor-profile="mini" style="min-height:92px" placeholder="Nhập giải thích / chú thích cho riêng câu con này (không bắt buộc)" oninput="${mode === 'audio' ? '_audioChildren' : '_passageChildren'}[${cIdx}].giai_thich=this.value">${escHtml(child.giai_thich || '')}</textarea>
        `;
            list.appendChild(div);
        });
        syncNestedChildrenToForm();
        initQuestionEditors(list);
    }

    function syncNestedChildrenToForm() {
        document.querySelectorAll('[name^="audio_children["]').forEach(el => el.remove());
        document.querySelectorAll('[name^="passage_children["]').forEach(el => el.remove());
        const form = document.getElementById('questionForm');
        [['audio_children', _audioChildren], ['passage_children', _passageChildren]].forEach(function(entry) {
            const fieldPrefix = entry[0];
            const items = entry[1];

            items.forEach((child, childIndex) => {
                normalizeNestedChildPoints(child);
                const base = `${fieldPrefix}[${childIndex}]`;
                [
                    ['noi_dung', child.noi_dung || ''],
                    ['loai', child.loai || 'CHON_MOT'],
                    ['giai_thich', child.giai_thich || ''],
                    ['points', child.points || ''],
                    ['points_locked', child.points_locked ? '1' : '0']
                ].forEach(function(field) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `${base}[${field[0]}]`;
                    input.value = field[1];
                    form.appendChild(input);
                });

                (child.options || []).forEach((opt, optionIndex) => {
                    const optionText = document.createElement('input');
                    optionText.type = 'hidden';
                    optionText.name = `${base}[options][${optionIndex}][text]`;
                    optionText.value = opt.text || '';
                    form.appendChild(optionText);

                    if (opt.is_correct) {
                        const optionCorrect = document.createElement('input');
                        optionCorrect.type = 'hidden';
                        optionCorrect.name = `${base}[options][${optionIndex}][is_correct]`;
                        optionCorrect.value = '1';
                        form.appendChild(optionCorrect);
                    }
                });
            });
        });
    }

    function updateAnswerFields() {
        const t = document.getElementById('fLoai').value;
        const answerLabel = document.getElementById('dapAnDungLabel');
        syncQuestionContentRequirement(t);
        const ids = ['optionsSection', 'matchingSection', 'dapAnDungGroup', 'fillBlankHint', 'distractorSection', 'hotspotSection', 'mediaConfigSection', 'hotspotHint', 'audioSection', 'readingSection', 'questionAttachmentSection'];

        ids.forEach(id => {
            const el = document.getElementById(id); if (el) el.style.display = 'none';
        });

        if (shouldShowQuestionAttachmentSection(t)) {
            const attachmentSection = document.getElementById('questionAttachmentSection');

            if (attachmentSection) {
                attachmentSection.style.display = 'block';
            }
        }
        const groupBuilder = document.getElementById('questionForm')?.dataset.localMode === 'group_builder';
        const mediaList = document.getElementById('groupQuestionMediaList');
        const attachmentInput = document.getElementById('fQuestionAttachment');
        const attachmentSizeHint = document.getElementById('questionAttachmentSizeHint');
        const removeAttachment = document.getElementById('btnRemoveQuestionAttachment');
        if (mediaList) mediaList.style.display = groupBuilder ? 'block' : 'none';
        if (attachmentInput) attachmentInput.multiple = groupBuilder;
        if (attachmentSizeHint) attachmentSizeHint.textContent = `Chấp nhận MP3, MP4, JPG, JPEG, PNG; tối đa ${groupBuilder ? 10 : 8} MB mỗi tệp. Có thể nghe hoặc xem thử trực tiếp.`;
        if (groupBuilder && removeAttachment) removeAttachment.style.display = 'none';

        document.getElementById('fDapAnDung') && (document.getElementById('fDapAnDung').name = 'dap_an_dung');
        if (answerLabel) answerLabel.textContent = 'Đáp án / Gợi ý mẫu';

        if (t === 'CHON_MOT' || t === 'CHON_NHIEU' || t === 'DUNG_SAI') {
            document.getElementById('optionsSection').style.display = 'block';
            document.getElementById('fDapAnDung').name = '';
            const optionHint = document.getElementById('optionHint');

            if (optionHint) {
                optionHint.textContent = '(tick ✓ để chọn đáp án đúng)';
            }

            if (t === 'DUNG_SAI') {
                const isDungSaiPair = _options.length === 2
                    && _options[0].text === 'Đúng'
                    && _options[1].text === 'Sai';

                if (!isDungSaiPair) {
                    _options = [{ text: 'Đúng', is_correct: true }, { text: 'Sai', is_correct: false }];
                }
            }

            if (_options.length === 0) _options = createDefaultChoiceOptions(4);
            buildOptionsHTML();

            const addOptBtn = document.getElementById('addOptionBtn');
            if (addOptBtn) addOptBtn.style.display = (t === 'DUNG_SAI') ? 'none' : '';

            if (t === 'DUNG_SAI') {
                document.querySelectorAll('#optionsList .opt-del').forEach(el => el.style.display = 'none');
                document.querySelectorAll('#optionsList textarea.fc').forEach(el => el.readOnly = true);
            }
        } else if (t === 'NOI') {
            document.getElementById('matchingSection').style.display = 'block';
            const dapAnDungNoi = document.getElementById('fDapAnDung');
            if (dapAnDungNoi) dapAnDungNoi.name = '';
            if (_pairs.length === 0) _pairs = [{ id: genId(), left: '', right: '' }, { id: genId(), left: '', right: '' }];
            buildPairsHTML();
        } else if (t === 'DIEN_KHYET' || t === 'KEO_THA' || t === 'CHON_TU_DROP' || t === 'KEO_THA_CHU') {
            document.getElementById('fillBlankHint').style.display = 'block';
            document.getElementById('hintChonTu').style.display = (t === 'CHON_TU_DROP' ? 'block' : 'none');
            document.getElementById('hintDienKhyet').style.display = (t !== 'CHON_TU_DROP' ? 'block' : 'none');
            if (t === 'KEO_THA' || t === 'KEO_THA_CHU') document.getElementById('distractorSection').style.display = 'block';
        } else if (t === 'VUNG_NONG') {
            document.getElementById('hotspotSection').style.display = 'block';
            document.getElementById('hotspotHint').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'none';

            if (typeof _currentQ !== 'undefined' && _currentQ && _currentQ.options_json) {
                const opts = typeof _currentQ.options_json === 'string' ? JSON.parse(_currentQ.options_json) : _currentQ.options_json;
                if (opts.image) {
                    document.getElementById('hotspotImagePreview').innerHTML = `<img src="${opts.image}" style="max-width:100%; border-radius:8px; cursor:crosshair" onclick="setHotspotCoord(event)">`;
                    document.getElementById('fHotspotCoords').value = opts.coords_text || '';
                }
            }
        } else if (t === 'TAI_FILE') {
            document.getElementById('mediaConfigSection').style.display = 'block';
            document.getElementById('mcExt').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'block';
        } else if (t === 'GHI_AM') {
            document.getElementById('mediaConfigSection').style.display = 'block';
            document.getElementById('mcTime').style.display = 'block';
            document.getElementById('mcSampleAudio').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'block';
        } else if (t === 'AUDIO_CHON_TRANH' || t === 'CHON_HINH_ANH') {
            document.getElementById('audioSection').style.display = (t === 'AUDIO_CHON_TRANH') ? 'block' : 'none';
            document.getElementById('optionsSection').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'none';

            if (document.getElementById('audioImageBlock')) document.getElementById('audioImageBlock').style.display = 'none';

            if (document.getElementById('audioChildrenBlock')) document.getElementById('audioChildrenBlock').style.display = 'none';
            document.getElementById('fDapAnDung').name = '';
            const optionHint = document.getElementById('optionHint');

            if (optionHint) {
                optionHint.textContent = t === 'AUDIO_CHON_TRANH'
                    ? '(chọn đúng 1 bức tranh, mỗi phương án cần có ảnh)'
                    : '(chọn đúng 1 hình ảnh, mỗi phương án cần có ảnh)';
            }

            if (_options.length === 0) {
                _options = createDefaultChoiceOptions(4, true).map(function(option) {
                    option.image = '';

                    return option;
                });
            }

            buildOptionsHTML();
        } else if (t === 'AUDIO_TRAC_NGHIEM') {
            document.getElementById('audioSection').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'none';
            document.getElementById('audioImageBlock').style.display = 'block';
            document.getElementById('audioChildrenBlock').style.display = 'block';
            if (_audioChildren.length === 0) addAudioChild();
            renderNestedChildren('audio');
        } else if (t === 'DOC_DOAN_TRAC_NGHIEM') {
            document.getElementById('readingSection').style.display = 'block';
            document.getElementById('dapAnDungGroup').style.display = 'none';
            if (_passageChildren.length === 0) addPassageChild();
            renderNestedChildren('passage');
        } else {
            document.getElementById('dapAnDungGroup').style.display = 'block';

            if (answerLabel) {
                answerLabel.textContent = ['DICH_CAU', 'VIET_LAI_CAU'].includes(t)
                    ? 'Đáp án tham khảo / từ khóa chấm'
                    : (t === 'DICH_DOAN' ? 'Đáp án tham khảo / rubric ngắn' : 'Đáp án / Gợi ý mẫu');
            }
        }
    }

    function previewHotspotImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                document.getElementById('hotspotImagePreview').innerHTML = `<img src="${e.target.result}" style="max-width:100%; border-radius:8px; cursor:crosshair" onclick="setHotspotCoord(event)">`;
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function setHotspotCoord(event) {
        const img = event.target;
        const rect = img.getBoundingClientRect();
        const x = ((event.clientX - rect.left) / rect.width * 100).toFixed(2);
        const y = ((event.clientY - rect.top) / rect.height * 100).toFixed(2);

        document.getElementById('fHotspotCoords').value = `x=${x}, y=${y}, r=5`;

        const oldMarkers = img.parentElement.querySelectorAll('.hotspot-marker');
        oldMarkers.forEach(m => m.remove());

        const marker = document.createElement('div');
        marker.className = 'hotspot-marker';
        marker.style.position = 'absolute';
        marker.style.left = x + '%';
        marker.style.top = y + '%';
        marker.style.width = '20px';
        marker.style.height = '20px';
        marker.style.border = '3px solid #ef4444';
        marker.style.borderRadius = '50%';
        marker.style.backgroundColor = 'rgba(239, 68, 68, 0.4)';
        marker.style.transform = 'translate(-50%, -50%)';
        marker.style.pointerEvents = 'none';
        img.parentElement.style.position = 'relative';
        img.parentElement.appendChild(marker);
    }

    function toggleAudioSource() {
        const active = document.querySelector('input[name="audio_source"]:checked');
        const src = active ? active.value : 'upload';
        document.getElementById('audioUploadDiv').style.display = (src === 'upload' ? 'block' : 'none');
        document.getElementById('audioOnlineDiv').style.display = (src === 'online' ? 'block' : 'none');
        document.getElementById('audioLibraryDiv').style.display = (src === 'library' ? 'block' : 'none');
    }

    function normalizeMediaUrl(url) {
        const value = (url || '').toString().trim();

        if (!value) return '';

        try {
            const parsed = new URL(value);
            if (['dropbox.com', 'www.dropbox.com'].includes(parsed.hostname.toLowerCase())) {
                parsed.searchParams.delete('dl');
                parsed.searchParams.set('raw', '1');
                return parsed.href;
            }
        } catch (error) {}

        if (value.startsWith('http') || value.startsWith('//') || value.startsWith('blob:') || value.startsWith('data:') || value.startsWith('/storage/')) {
            return value;
        }

        return '/storage/' + value.replace(/^\/+/, '');
    }

    function renderGroupQuestionMedia(items) {
        if (!Array.isArray(items) || !items.length) return '';

        return '<div style="margin:0 0 14px">' + items.map(function(item, index) {
            let url = normalizeMediaUrl(item.path);
            if (item.file instanceof File) {
                if (!groupQuestionMediaObjectUrls.has(item.file)) {
                    groupQuestionMediaObjectUrls.set(item.file, URL.createObjectURL(item.file));
                }
                url = groupQuestionMediaObjectUrls.get(item.file);
            }
            if (!url) return '';

            const name = String(item.name || item.path?.split('/').pop() || 'Tệp minh họa');
            const extension = name.split('?')[0].split('.').pop().toLowerCase();
            const safeUrl = escAttr(url.replace(/&/g, '&amp;'));
            let preview = `<a href="${safeUrl}" target="_blank" rel="noopener">Mở tệp</a>`;
            if (['jpg', 'jpeg', 'png'].includes(extension)) {
                preview = `<a href="${safeUrl}" target="_blank" rel="noopener" title="Mở ảnh kích thước đầy đủ"><img src="${safeUrl}" alt="Tệp minh họa ${index + 1}" loading="lazy" style="display:block;max-width:220px;max-height:180px;object-fit:contain;border-radius:8px"></a>`;
            } else if (extension === 'mp3') {
                preview = `<audio controls preload="metadata" src="${safeUrl}" style="display:block;width:100%;max-width:440px"></audio>`;
            } else if (extension === 'mp4') {
                preview = `<video controls preload="metadata" src="${safeUrl}" style="display:block;max-width:320px;max-height:180px;border-radius:8px"></video>`;
            }

            return `<div style="margin-bottom:10px">${preview}</div>`;
        }).join('') + '</div>';
    }

    function validateGroupUploadLimits(form, errorElement) {
        const toBytes = function(value) {
            const match = String(value || '').trim().match(/^(\d+(?:\.\d+)?)\s*([KMG]?)B?$/i);
            if (!match) return 0;
            const multiplier = { '': 1, K: 1024, M: 1024 ** 2, G: 1024 ** 3 }[match[2].toUpperCase()];
            return Number(match[1]) * multiplier;
        };
        errorElement.style.display = 'none';
        const entries = Array.from(new FormData(form).values());
        const files = entries.filter(value => value instanceof File && value.size > 0);
        const fileLimit = toBytes(form.dataset.uploadMaxFile);
        const postLimit = toBytes(form.dataset.uploadMaxPost);
        const maxFiles = Number(form.dataset.uploadMaxFiles || 0);
        const oversizedFile = fileLimit > 0 && files.find(file => file.size > fileLimit);
        const postBytes = entries.reduce((total, value) => total + (value instanceof File ? value.size : new Blob([String(value)]).size) + 1024, 0);
        let message = '';

        if (oversizedFile) {
            message = `Máy chủ hiện chỉ nhận tệp tối đa ${form.dataset.uploadMaxFile}. Tệp "${oversizedFile.name}" chưa được gửi.`;
        } else if (maxFiles > 0 && files.length > maxFiles) {
            message = `Máy chủ hiện chỉ nhận tối đa ${maxFiles} tệp mỗi lần lưu. Dữ liệu chưa được gửi.`;
        } else if (postLimit > 0 && postBytes >= postLimit) {
            message = `Tổng dung lượng biểu mẫu vượt giới hạn ${form.dataset.uploadMaxPost} của máy chủ. Dữ liệu chưa được gửi.`;
        }

        if (!message) return true;
        errorElement.textContent = message + ' Vui lòng tăng giới hạn tải lên của máy chủ.';
        errorElement.style.display = 'block';
        errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }

    function setAudioPreview(url, previewId, containerId) {
        const preview = document.getElementById(previewId);
        const container = document.getElementById(containerId);
        const normalizedUrl = normalizeMediaUrl(url);

        if (url) {
            preview.src = normalizedUrl;
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
            preview.src = '';
        }
    }

    function updateAudioPreview(url) {
        setAudioPreview(url, 'audioPreview', 'currentAudio');
    }

    function setImagePreview(url, previewId, emptyHtml) {
        const preview = document.getElementById(previewId);

        if (!preview) return;

        const normalizedUrl = normalizeMediaUrl(url);

        if (url) {
            preview.innerHTML = `<img src="${escAttr(normalizedUrl)}" alt="Media preview" style="max-width:100%;max-height:240px;border-radius:10px;object-fit:contain;box-shadow:0 2px 10px rgba(0,0,0,0.06)">`;
        } else {
            preview.innerHTML = emptyHtml;
        }
    }

    function updateAudioImagePreview(url) {
        setImagePreview(
            url,
            'audioImagePreview',
            '<p style="color:#a16207; font-size:13px; margin:0">Chưa có ảnh minh hoạ. Có thể bỏ qua nếu không dùng dạng nghe tranh như TOEIC Part 1.</p>'
        );
    }

    function toggleSampleAudioSource() {
        const active = document.querySelector('input[name="sample_audio_source"]:checked');
        const src = active ? active.value : 'upload';
        document.getElementById('sampleAudioUploadDiv').style.display = (src === 'upload' ? 'block' : 'none');
        document.getElementById('sampleAudioOnlineDiv').style.display = (src === 'online' ? 'block' : 'none');
        document.getElementById('sampleAudioLibraryDiv').style.display = (src === 'library' ? 'block' : 'none');
    }

    function updateSampleAudioPreview(url) {
        setAudioPreview(url, 'sampleAudioPreview', 'currentSampleAudio');
    }

    function syncComplexQuestions(skipValidation = false) {
        const t = document.getElementById('fLoai').value;
        const form = document.getElementById('questionForm');

        if (!skipValidation && typeof validateQuestionForm === 'function' && !validateQuestionForm()) {
            return false;
        }

        if (['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'].includes(t)) {
            syncOptionsToForm();
        }

        if (['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU', 'VUNG_NONG'].includes(t)) {
            const content = getQuestionContentValue();
            const matches = [...content.matchAll(/\[(.*?)\]/g)];
            const answers = []; const config = [];

            matches.forEach(m => {
                let inner = m[1].trim();
                if (inner.includes('|')) {
                    const parts = inner.split('|').map(p => p.trim());
                    let correctObj = parts.find(p => p.startsWith('*')) || parts[0];
                    let correctVal = correctObj.replace(/^\*/, '').trim();
                    answers.push(correctVal);
                    config.push({ choices: parts.map(p => p.replace(/^\*/, '').trim()), correct: correctVal });
                } else {
                    answers.push(inner);
                    config.push({ choices: [inner], correct: inner });
                }
            });

            setQuestionFieldValue('fDapAnDung', answers.join('|'));
            const optionsJson = { extracted_answers: answers, type_config: config };

            if (t === 'VUNG_NONG') {
                const coordStr = document.getElementById('fHotspotCoords').value;
                const matchesCoord = coordStr.match(/x=([\d.]+), y=([\d.]+), r=([\d.]+)/);
                if (matchesCoord) {
                    optionsJson.coords = [{ x: parseFloat(matchesCoord[1]), y: parseFloat(matchesCoord[2]), r: parseFloat(matchesCoord[3]) }];
                    optionsJson.coords_text = coordStr;
                }
            }

            if (t === 'KEO_THA' || t === 'KEO_THA_CHU') optionsJson.extra_distractors = document.getElementById('fDistractors').value;

            let h = document.getElementById('fComplexOptions');

            if (!h) { h = document.createElement('input'); h.type = 'hidden'; h.id = 'fComplexOptions'; h.name = 'complex_options_json'; form.appendChild(h); }

            h.value = JSON.stringify(optionsJson);
        }

        if (t === 'AUDIO_TRAC_NGHIEM') {
            let h = document.getElementById('fComplexOptions');

            if (!h) {
                h = document.createElement('input');
                h.type = 'hidden';
                h.id = 'fComplexOptions';
                h.name = 'complex_options_json';
                form.appendChild(h);
            }

            let audioOptions = {};

            try {
                audioOptions = h.value ? JSON.parse(h.value) : {};
            } catch (e) {
                audioOptions = {};
            }

            const existingAudioImage = (document.getElementById('fAudioImageExisting')?.value || '').trim();

            if (existingAudioImage) audioOptions.image = existingAudioImage;
            else delete audioOptions.image;

            h.value = JSON.stringify(audioOptions);
            syncNestedChildrenToForm();
        }

        if (t === 'AUDIO_CHON_TRANH' || t === 'CHON_HINH_ANH') {
            let h = document.getElementById('fComplexOptions');

            if (!h) {
                h = document.createElement('input');
                h.type = 'hidden';
                h.id = 'fComplexOptions';
                h.name = 'complex_options_json';
                form.appendChild(h);
            }

            h.value = '{}';
        }

        if (t === 'DOC_DOAN_TRAC_NGHIEM') {
            let h = document.getElementById('fComplexOptions');

            if (!h) {
                h = document.createElement('input');
                h.type = 'hidden';
                h.id = 'fComplexOptions';
                h.name = 'complex_options_json';
                form.appendChild(h);
            }

            h.value = h.value && h.value.trim() !== '' ? h.value : '{}';
            syncNestedChildrenToForm();
        }

        if (t === 'NOI') {
            form.querySelectorAll('input[name^="pairs"]').forEach(el => el.remove());
            _pairs.forEach((p, i) => {
                const lInp = document.createElement('input'); lInp.type = 'hidden'; lInp.name = `pairs[${i}][left]`; lInp.value = p.left; form.appendChild(lInp);
                const rInp = document.createElement('input'); rInp.type = 'hidden'; rInp.name = `pairs[${i}][right]`; rInp.value = p.right; form.appendChild(rInp);
            });
        }

        return true;
    }

    function resetModalData() {
        clearQuestionFormErrors();
        window._currentQ = null;
        window.JftQuestionTranslations.load(null);
        setQuestionContentValue('');
        setQuestionFieldValue('fDapAnDung', '');
        setQuestionFieldValue('fGiaiThich', '');
        ['fTag', 'fDistractors', 'fParentId', 'fHotspotCoords', 'fAudioImageExisting', 'fSectionCode'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        const doKho = document.getElementById('fDoKho');

        if (doKho) doKho.value = REQUIRE_QBANK_DIFFICULTY_SELECTION ? '' : 'trung_binh';

        const pts = document.getElementById('fPoints');

        if (pts) pts.value = '1.0';

        const loai = document.getElementById('fLoai');

        if (loai) loai.value = 'CHON_MOT';

        const quickCategoryInput = document.getElementById('quickCategoryName');
        const quickCategoryStatus = document.getElementById('quickCategoryCreateStatus');
        if (quickCategoryInput) {
            quickCategoryInput.value = '';
        }
        if (quickCategoryStatus) {
            quickCategoryStatus.textContent = '';
            quickCategoryStatus.style.display = 'none';
        }

        const currImg = document.getElementById('currentHotspotImg');

        if (currImg) currImg.style.display = 'none';

        const preview = document.getElementById('hotspotImagePreview');

        if (preview) preview.innerHTML = '<p style="color:#64748b; font-size:13px; margin:0">Chưa có ảnh. Vui lòng chọn ảnh bên dưới.</p>';

        _options = []; _pairs = []; _audioChildren = []; _passageChildren = [];

        ['fAudioUrl', 'fAudioBaigiang', 'fSampleAudioUrl', 'fSampleAudioBaigiang'].forEach(id => {
            const el = document.getElementById(id); if (el) el.value = '';
        });
        ['fAudioFile', 'fAudioImage', 'fSampleAudioFile', 'fQuestionAttachment', 'fQuestionBankUpload'].forEach(id => {
            const el = document.getElementById(id); if (el) el.value = '';
        });
        restoreGroupQuestionMedia([]);

        const complexOptions = document.getElementById('fComplexOptions');

        if (complexOptions) complexOptions.value = '';

        const firstSource = document.querySelector('input[name="audio_source"][value="upload"]');

        if (firstSource) {
            firstSource.checked = true;

            if (typeof toggleAudioSource === 'function') toggleAudioSource();
        }

        const firstSampleSource = document.querySelector('input[name="sample_audio_source"][value="upload"]');

        if (firstSampleSource) {
            firstSampleSource.checked = true;

            if (typeof toggleSampleAudioSource === 'function') toggleSampleAudioSource();
        }

        const audPreview = document.getElementById('audioPreview');

        if (audPreview) audPreview.src = '';

        const currAud = document.getElementById('currentAudio');

        if (currAud) currAud.style.display = 'none';

        if (typeof updateAudioImagePreview === 'function') updateAudioImagePreview('');

        if (typeof updateQuestionAttachmentPreview === 'function') updateQuestionAttachmentPreview('');

        const sampleAudPreview = document.getElementById('sampleAudioPreview');

        if (sampleAudPreview) sampleAudPreview.src = '';

        const currSampleAud = document.getElementById('currentSampleAudio');

        if (currSampleAud) currSampleAud.style.display = 'none';

        document.querySelectorAll('[name^="options["],[name^="pairs["],[name^="audio_children["],[name^="passage_children["]').forEach(el => el.remove());

        if (typeof updateAnswerFields === 'function') updateAnswerFields();

        if (REQUIRE_QBANK_DIFFICULTY_SELECTION) {
            resetQuestionBankMetaFields();
        }
    }

    function upsertCategoryOption(select, category, shouldSelect) {
        if (!select || !category || !category.id) return;

        const categoryId = String(category.id);
        let option = Array.from(select.options).find((item) => String(item.value) === categoryId);

        if (!option) {
            option = document.createElement('option');
            option.value = categoryId;
            select.add(option);
        }

        option.text = category.label || category.ten || `Danh mục #${categoryId}`;

        if (shouldSelect) {
            select.value = categoryId;
        }

        select.dispatchEvent(new Event('change', { bubbles: true }));

        if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
            window.CenterFormSelect.sync(select);
        }
    }
    window.upsertCategoryOption = upsertCategoryOption;

    async function submitQuickCategoryCreate() {
        const input = document.getElementById('quickCategoryName');
        const button = document.getElementById('quickCategoryCreateButton');
        const status = document.getElementById('quickCategoryCreateStatus');
        const categorySelect = document.getElementById('fCat');

        if (!input || !status || !categorySelect) return;

        const name = input.value.trim();

        if (!name) {
            status.style.display = 'block';
            status.textContent = 'Vui lòng nhập tên danh mục.';
            input.focus();
            return;
        }

        input.disabled = true;
        if (button) {
            button.disabled = true;
        }
        status.style.display = 'block';
        status.textContent = 'Đang tạo danh mục...';

        try {
            const quickCatUrl = (typeof quickCategoryRoute !== 'undefined' && quickCategoryRoute)
                ? quickCategoryRoute
                : @json(route('ad.center.category.quick_create'));
            const response = await fetch(quickCatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                        || document.querySelector('#questionForm [name="_token"]')?.value || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    ten: name,
                    loai: 'cauhoi'
                })
            });

            const payload = await response.json().catch(() => null);

            if (!response.ok || !payload || !payload.success || !payload.id) {
                throw new Error(payload?.message || payload?.error || 'Không thể tạo danh mục mới.');
            }

            document.querySelectorAll('select[name="category_id"]').forEach((select) => {
                upsertCategoryOption(select, payload, select === categorySelect);
            });

            status.textContent = 'Đã thêm danh mục mới.';
            input.value = '';
        } catch (error) {
            status.textContent = error.message || 'Không thể tạo danh mục mới.';
            input.disabled = false;
            input.focus();
        } finally {
            input.disabled = false;
            if (button) {
                button.disabled = false;
            }
        }
    }

    document.getElementById('quickCategoryName')?.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            submitQuickCategoryCreate();
        }
    });

    function mapPreviewPayloadOptionsFromAnswers(answers = []) {
        if (!Array.isArray(answers)) {
            return [];
        }

        return answers.map(function(answer, index) {
            return {
                id: answer.id || 0,
                label: answer.label || String.fromCharCode(65 + index),
                text: answer.content || answer.text || '',
                image: answer.image || '',
                is_correct: !!answer.is_correct,
                match_content: answer.match_content || ''
            };
        });
    }

    function normalizeLocalPreviewQuestionPayload(question) {
        if (!question || typeof question !== 'object') {
            return null;
        }

        const children = Array.isArray(question.children) ? question.children : [];

        return {
            question: {
                ...question,
                loai: question.loai || question.type || '',
                noi_dung: question.noi_dung ?? question.content ?? '',
                giai_thich: question.giai_thich ?? question.explanation ?? '',
                options: Array.isArray(question.options) && question.options.length
                    ? question.options
                    : mapPreviewPayloadOptionsFromAnswers(question.answers || [])
            },
            children: children.map(function(child) {
                return {
                    ...child,
                    loai: child.loai || child.type || '',
                    noi_dung: child.noi_dung ?? child.content ?? '',
                    giai_thich: child.giai_thich ?? child.explanation ?? '',
                    options: Array.isArray(child.options) && child.options.length
                        ? child.options
                        : mapPreviewPayloadOptionsFromAnswers(child.answers || [])
                };
            })
        };
    }

    async function fetchQuestionDetailsPayload(q) {
        const needsGroupDetails = String(q?.source || '').toLowerCase() === 'group'
            && Number(q?.id) > 0
            && Number(q?.child_count) > 0
            && Array.isArray(q?.children)
            && q.children.length === 0;

        if (!needsGroupDetails && (q?.content !== undefined || q?.type !== undefined || Array.isArray(q?.children))) {
            const localPayload = normalizeLocalPreviewQuestionPayload(q);

            if (localPayload) {
                return localPayload;
            }
        }

        const id = q?.id;
        const source = q?.source || 'bank';
        const detailsUrl = (typeof QUESTION_BANK_FORM !== 'undefined' && QUESTION_BANK_FORM && QUESTION_BANK_FORM.details_path_prefix)
            ? `${QUESTION_BANK_FORM.details_path_prefix}${id}${QUESTION_BANK_FORM.details_path_suffix || ''}`
            : `/admincp/center/ngan-hang-cau-hoi/${id}/details?source=${source}`;
        const res = await fetch(detailsUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const raw = await res.text();
        let data;

        try {
            data = JSON.parse(raw);
        } catch (error) {
            throw new Error('Máy chủ không trả về JSON hợp lệ');
        }

        if (!res.ok || data.error) {
            throw new Error(data.error || data.message || `Không thể tải câu hỏi (${res.status})`);
        }

        return data;
    }

    async function previewQ(q) {
        const body = document.getElementById('pvBody');
        const id = q.id;
        document.getElementById('pvId').textContent = id ? '#' + id : 'Mới';

        body.innerHTML = `
            <div style="text-align:center;padding:40px">
                <div class="fa fa-spinner fa-spin" style="font-size:32px;color:var(--primary-color);margin-bottom:15px"></div>
                <div style="font-weight:600;color:#64748b">Đang tải chi tiết câu hỏi...</div>
            </div>
        `;
        openModal('m-previewModal');

        try {
            const data = await fetchQuestionDetailsPayload(q);

            const question = data.question;
            const children = Array.isArray(data.children) ? data.children : [];

            if (!question) {
                throw new Error('Không tìm thấy dữ liệu câu hỏi');
            }

            const singleChoiceTypes = ['CHON_MOT', '1_LUA_CHON', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'];
            const multiChoiceTypes = ['CHON_NHIEU', 'NHIEU_LUA_CHON'];
            const matchingTypes = ['MATCHING', 'NOI'];
            const essayTypes = ['TL_DAI', 'TL_NGAN', 'TU_LUAN', 'ESSAY', 'TRA_LOI_NGAN', 'SHORT_ANSWER', 'TEXT', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU'];
            const recordTypes = ['GHI_AM', 'RECORDING'];
            const fileTypes = ['TAI_FILE', 'UPLOAD'];
            const passageTypes = ['DOC_DOAN_TRAC_NGHIEM'];

            const normalizeType = (item) => {
                const current = String(item?.loai || item?.type || '').toUpperCase();

                if (current) return current;

                const legacy = String(item?.loai_cau_hoi || '').toUpperCase();
                const typeMap = {
                    TN1: 'CHON_MOT',
                    TN2: 'CHON_NHIEU',
                    TL_DAI: 'TL_DAI',
                    TL_NGAN: 'TL_NGAN',
                    TU_LUAN: 'TL_DAI',
                    MATCHING: 'NOI',
                };

                return typeMap[legacy] || legacy;
            };

            const parseJsonValue = (value, fallback) => {
                if (value === null || value === undefined || value === '') return fallback;
                if (typeof value === 'object') return value;

                try {
                    return JSON.parse(value);
                } catch (e) {
                    return fallback;
                }
            };

            const normalizeRichTextSpacing = (value) => {
                let text = decodeHtmlEntities(value);
                text = text.replace(/\*\*(.+?)\*\*/gs, '<b>$1</b>');
                text = text.replace(/__([^_\n]+?)__/gs, '<u>$1</u>');
                return text
                    .replace(/<p>(?:\s|&nbsp;|<br\s*\/?>)*<\/p>/gi, '')
                    .replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>')
                    .trim();
            };
            const hasRichContent = (value) => normalizeRichTextSpacing(value).replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim() !== '';
            const renderRichText = (value, emptyHtml = '<span style="color:#94a3b8">Chưa có nội dung</span>') => hasRichContent(value) ? normalizeRichTextSpacing(value) : emptyHtml;
            const renderPlainText = (value) => escHtml(String(value || '').replace(/<[^>]*>/g, '').trim());

            const normalizePairs = (item) => {
                const pairs = item.pairs || parseJsonValue(item.pairs_json, []);
                return Array.isArray(pairs) ? pairs : [];
            };

            const normalizeOptions = (item) => {
                if (Array.isArray(item.answers) && item.answers.length) {
                    return item.answers.map((answer, index) => ({
                        label: answer.label || String.fromCharCode(65 + index),
                        text: answer.content || answer.text || '',
                        image: answer.image || '',
                        is_correct: !!answer.is_correct,
                        match_content: answer.match_content || ''
                    }));
                }

                if (Array.isArray(item.options) && item.options.length) return item.options;

                const rawOptions = parseJsonValue(item.options_json, []);

                if (Array.isArray(rawOptions) && rawOptions.length && typeof rawOptions[0] === 'object' && rawOptions[0] !== null && Object.prototype.hasOwnProperty.call(rawOptions[0], 'text')) {
                    return rawOptions.map((opt, idx) => ({
                        label: opt.label || String.fromCharCode(65 + idx),
                        text: opt.text || '',
                        image: opt.image || '',
                        is_correct: !!opt.is_correct
                    }));
                }

                if (rawOptions && Array.isArray(rawOptions.options)) {
                    return rawOptions.options.map((opt, idx) => ({
                        label: opt.label || String.fromCharCode(65 + idx),
                        text: opt.text || '',
                        image: opt.image || '',
                        is_correct: !!opt.is_correct
                    }));
                }

                const answerText = String(item.dap_an_dung || '').toUpperCase();
                const options = [];
                ['a', 'b', 'c', 'd'].forEach((l, idx) => {
                    const text = item['dap_an_' + l];

                    if (text) {
                        options.push({
                            label: String.fromCharCode(65 + idx),
                            text,
                            is_correct: answerText.includes(l.toUpperCase())
                        });
                    }
                });

                return options;
            };

            const renderQuestionShell = (content, tone = 'default') => {
                const toneMap = {
                    default: ['#ffffff', '#e2e8f0', 'rgba(0,0,0,0.02)'],
                    success: ['#f0fdf4', '#a7f3d0', 'rgba(16,185,129,0.02)'],
                    warning: ['#fffbeb', '#fde68a', 'rgba(245,158,11,0.02)'],
                    info: ['#f0f9ff', '#bae6fd', 'rgba(37,99,235,0.02)'],
                    neutral: ['#f8fafc', '#cbd5e1', '0']
                };
                const [bg, border, shadow] = toneMap[tone] || toneMap.default;

                return `<div style="background:${bg};border:1.5px solid ${border};border-radius:18px;padding:20px 22px;margin-bottom:18px;box-shadow:${shadow}">${content}</div>`;
            };

            const renderTitle = (title, badge) => `
                <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;margin-bottom:14px">
                    <div class="pv-question-title" style="font-size:16px;font-weight:500;color:#0f172a;line-height:1.7">${renderRichText(title, '<span style="color:#94a3b8;font-style:italic;font-weight:500">Chưa có nội dung câu hỏi</span>')}</div>
                    ${badge ? `<span style="padding:6px 12px;border-radius:999px;font-size:11px;font-weight:800;text-transform:uppercase;background:rgba(var(--primary-rgb),0.05);color:var(--primary-color);border:1px solid rgba(var(--primary-rgb),0.2);white-space:nowrap">${escHtml(badge)}</span>` : ''}
                </div>
            `;

            const renderEmpty = (message) => `
                <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:14px;padding:18px;text-align:center;color:#64748b;font-size:13px">
                    <i class="fa fa-info-circle"></i> ${escHtml(message)}
                </div>
            `;

            const renderOptions = (opts, mode = 'single') => {
                if (!Array.isArray(opts) || opts.length === 0) return renderEmpty('Chưa có phương án trả lời');

                const icon = mode === 'multi' ? 'fa-check-square-o' : 'fa-dot-circle-o';
                let optHtml = '<div class="pv-opts" style="display:flex;flex-direction:column;gap:10px">';
                opts.forEach((opt) => {
                    const cardBg = opt.is_correct ? '#f0fdf4' : '#ffffff';
                    const cardBorder = opt.is_correct ? '#10b981' : '#e2e8f0';
                    const labelBg = opt.is_correct ? '#10b981' : '#f1f5f9';
                    const labelColor = opt.is_correct ? '#ffffff' : '#475569';
                    const labelBorder = opt.is_correct ? '#059669' : '#e2e8f0';

                    optHtml += `
                        <div class="pv-opt ${opt.is_correct ? 'correct' : ''}" style="padding:12px 14px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px;border-radius:14px;border:1.5px solid ${cardBorder};background:${cardBg};box-shadow:${opt.is_correct ? '0 4px 12px rgba(16,185,129,0.04)' : 'none'};transition:all 0.2s">
                            <div style="display:flex;align-items:flex-start;gap:10px;min-width:0">
                                <span style="width:30px;height:30px;border-radius:10px;background:${labelBg};color:${labelColor};border:1px solid ${labelBorder};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;flex-shrink:0">${escHtml(opt.label || '')}</span>
                                <div style="min-width:0">
                                    <div style="font-size:13px;color:#94a3b8;margin-bottom:4px"><i class="fa ${icon}"></i> Phương án</div>
                                    ${opt.image ? `<div style="margin-bottom:10px"><img src="${normalizeMediaUrl(opt.image)}" alt="Ảnh phương án ${escAttr(opt.label || '')}" style="max-width:220px;max-height:150px;border-radius:12px;border:1px solid #e2e8f0;object-fit:cover;background:#fff"></div>` : ''}
                                    <div style="font-size:14px;color:#0f172a;line-height:1.6">${renderRichText(opt.text || '', '<span style="color:#94a3b8;font-style:italic">Chưa có nội dung</span>')}</div>
                                </div>
                            </div>
                            ${opt.is_correct ? '<span style="font-size:11px;font-weight:800;color:#047857;background:#d1fae5;border:1px solid #a7f3d0;padding:5px 10px;border-radius:999px;white-space:nowrap"><i class="fa fa-check-circle"></i> Đáp án đúng</span>' : ''}
                        </div>`;
                });
                optHtml += '</div>';

                return optHtml;
            };

            const renderPairs = (pairs) => {
                if (!Array.isArray(pairs) || pairs.length === 0) return renderEmpty('Chưa có dữ liệu ghép nối');

                let rows = '';
                pairs.forEach((pair, index) => {
                    rows += `
                        <tr style="border-bottom:1px solid #f1f5f9">
                            <td style="padding:14px;font-size:13.5px;font-weight:700;color:#334155;background:#fcfdff">${index + 1}. ${renderRichText(pair.left || '', '<span style="color:#94a3b8">Trống</span>')}</td>
                            <td style="padding:14px;text-align:center;color:var(--primary-color);font-weight:700">→</td>
                            <td style="padding:14px;font-size:13.5px;color:#0f172a">${renderRichText(pair.right || '', '<span style="color:#94a3b8">Trống</span>')}</td>
                        </tr>`;
                });

                return `
                    <div style="overflow:hidden;border-radius:16px;border:1px solid #d1fae5;background:#fff">
                        <table style="width:100%;border-collapse:separate;border-spacing:0">
                            <thead>
                                <tr style="background:#ecfdf5">
                                    <th style="padding:14px;text-align:left;font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:1px;width:45%">Vế trái</th>
                                    <th style="padding:14px;text-align:center;width:10%;color:#94a3b8"><i class="fa fa-exchange"></i></th>
                                    <th style="padding:14px;text-align:left;font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;letter-spacing:1px;width:45%">Vế phải</th>
                                </tr>
                            </thead>
                            <tbody>${rows}</tbody>
                        </table>
                    </div>`;
            };

            const renderExplanation = (text) => text
                ? `<div style="margin-top:12px;padding:12px 14px;background:#fff;border-radius:12px;border:1px solid #dbeafe;color:#334155;font-size:13px;line-height:1.7"><b style="color:#1d4ed8">Giải thích:</b><div style="margin-top:6px">${renderRichText(text, '')}</div></div>`
                : '';

            const renderAudioPlayer = (url, title = 'Nghe audio', imageUrl = '') => renderQuestionShell(`
                ${imageUrl ? `
                <div style="margin-bottom:14px;text-align:center;background:#faf9fe;border:1px solid #e8e6f2;border-radius:14px;padding:12px;box-shadow:0 4px 12px rgba(124,58,237,0.04)">
                    <img src="${normalizeMediaUrl(imageUrl)}" alt="Ảnh minh hoạ câu nghe" style="max-width:100%;max-height:260px;border-radius:10px;object-fit:contain">
                </div>` : ''}
                <div style="display:flex;align-items:flex-start;gap:14px">
                    <div style="width:46px;height:46px;border-radius:14px;background:linear-gradient(135deg,#fef2f2,#fff1f2);color:#1E3A8A;border:1px solid #fca5a5;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0"><i class="fa fa-volume-up"></i></div>
                    <div style="flex:1">
                        <div style="font-weight:800;color:#0f172a;margin-bottom:6px">${escHtml(title)}</div>
                        ${url
                            ? `<audio src="${normalizeMediaUrl(url)}" controls style="width:100%;height:42px"></audio>`
                            : '<div style="font-size:13px;color:#7f1d1d;background:#fff;border:1px dashed #fecaca;padding:10px 12px;border-radius:10px">Chưa có file audio</div>'}
                    </div>
                </div>`, 'info');

            const renderManualInfo = (icon, title, description, tone, extra = '') => renderQuestionShell(`
                <div style="display:flex;align-items:flex-start;gap:14px">
                    <div style="width:44px;height:44px;border-radius:14px;background:#ffffff;color:#334155;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;border:1px solid #dbeafe"><i class="fa ${icon}"></i></div>
                    <div>
                        <div style="font-weight:800;color:#0f172a;margin-bottom:6px">${title}</div>
                        <div style="font-size:13px;color:#475569;line-height:1.7">${description}</div>
                        ${extra}
                    </div>
                </div>`, tone);

            const parseBlankChoiceParts = (rawValue) => {
                return String(rawValue || '')
                    .split('|')
                    .map(function(part) {
                        return String(part || '').replace(/^\*/, '').trim();
                    })
                    .filter(Boolean);
            };

            const renderBlankPreview = (item, type, optsJson) => {
                let content = String(optsJson.content || item.noi_dung || '');
                let blankIndex = 0;
                const optionPool = [];
                const isDropDown = type === 'CHON_TU_DROP';
                const isDragDrop = type === 'KEO_THA' || type === 'KEO_THA_CHU';

                content = content.replace(/\[([^\]]+)\]/g, function(match, inner) {
                    const normalizedInner = String(inner || '').trim();
                    const hasChoices = normalizedInner.includes('|');
                    const choices = hasChoices ? parseBlankChoiceParts(normalizedInner) : [normalizedInner.replace(/^\*/, '').trim()].filter(Boolean);

                    choices.forEach(function(choice) {
                        optionPool.push(choice);
                    });

                    blankIndex += 1;

                    if (isDropDown || (type === 'DIEN_KHYET' && hasChoices)) {
                        const optionsHtml = choices.map(function(choice) {
                            return `<option>${escHtml(choice)}</option>`;
                        }).join('');

                        return `<span style="display:inline-flex;vertical-align:middle;min-width:140px;margin:0 4px"><select disabled style="width:100%;height:38px;border-radius:10px;border:1px solid #c7d2fe;background:#eef2ff;color:#4338ca;padding:0 12px;font-size:13px;font-weight:600"><option>Chọn...</option>${optionsHtml}</select></span>`;
                    }

                    if (isDragDrop) {
                        return `<span style="display:inline-flex;align-items:center;justify-content:center;min-width:120px;min-height:40px;margin:0 4px;padding:8px 12px;border-radius:12px;border:1.5px dashed #f59e0b;background:#fff7ed;color:#b45309;font-size:12px;font-weight:700;vertical-align:middle">Thả vào đây ${blankIndex}</span>`;
                    }

                    return `<span style="display:inline-flex;align-items:center;min-width:120px;min-height:40px;margin:0 4px;padding:8px 12px;border-radius:12px;border:1.5px solid #86efac;background:#f0fdf4;color:#166534;font-size:12px;font-weight:700;vertical-align:middle">Điền đáp án</span>`;
                });

                if (optsJson.extra_distractors) {
                    String(optsJson.extra_distractors)
                        .split('|')
                        .map(function(part) {
                            return String(part || '').trim();
                        })
                        .filter(Boolean)
                        .forEach(function(choice) {
                            optionPool.push(choice);
                        });
                }

                const uniquePool = Array.from(new Set(optionPool.filter(Boolean)));
                let extraHtml = '';

                if (isDragDrop && uniquePool.length > 0) {
                    extraHtml = `
                        <div style="margin-top:16px">
                            <div style="font-size:12px;font-weight:800;color:#b45309;text-transform:uppercase;letter-spacing:.08em;margin-bottom:10px">Kho từ / cụm từ</div>
                            <div style="display:flex;flex-wrap:wrap;gap:10px">
                                ${uniquePool.map(function(choice) {
                                    return `<span style="display:inline-flex;align-items:center;padding:9px 12px;border-radius:999px;background:#ffffff;border:1px solid #fed7aa;color:#9a3412;font-size:13px;font-weight:700">${escHtml(choice)}</span>`;
                                }).join('')}
                            </div>
                        </div>`;
                }

                const modeLabel = type === 'DIEN_KHYET'
                    ? 'Điền vào chỗ trống'
                    : (type === 'CHON_TU_DROP'
                        ? 'Chọn từ trong danh sách'
                        : 'Kéo thả đáp án');

                return renderQuestionShell(`
                    <div style="font-size:12px;font-weight:800;color:#059669;margin-bottom:10px;text-transform:uppercase;letter-spacing:.08em">${modeLabel}</div>
                    <div style="font-size:14px;line-height:2;color:#1e293b">${renderRichText(content, '<span style="color:#94a3b8">Chưa có nội dung câu hỏi</span>')}</div>
                    ${extraHtml}
                `, 'success');
            };

            const renderChildQuestions = (items, title = 'Danh sách câu hỏi con') => {
                if (items.length === 0) {
                    return renderEmpty('Chưa có câu hỏi con');
                }

                let html = `<div style="font-weight:800;margin:8px 0 14px;color:#1e293b;font-size:14px;display:flex;align-items:center;gap:8px"><i class="fa fa-list-ol" style="color:#1E3A8A"></i> ${escHtml(title)} (${items.length})</div>`;

                items.forEach((child, index) => {
                    const childType = normalizeType(child);
                    const childPairs = normalizePairs(child);
                    const childMode = multiChoiceTypes.includes(childType) ? 'multi' : 'single';
                    let childHtml = `
                        <div class="pv-question-title" style="font-weight:500;color:#334155;font-size:14.5px;margin-bottom:12px;line-height:1.7">
                            <span style="display:inline-flex;width:28px;height:28px;border-radius:10px;align-items:center;justify-content:center;background:#fef2f2;color:#1E3A8A;border:1px solid #fca5a5;font-weight:700;margin-right:8px">${index + 1}</span>
                            ${renderRichText(child.noi_dung, '<span style="color:#94a3b8;font-style:italic;font-weight:500">Câu hỏi con chưa có nội dung</span>')}
                        </div>`;

                    if (matchingTypes.includes(childType)) {
                        childHtml += renderPairs(childPairs);
                    } else if (essayTypes.includes(childType)) {
                        childHtml += renderManualInfo('fa-align-left', 'Câu hỏi tự luận', 'Người học sẽ nhập câu trả lời bằng văn bản để giáo viên chấm.', 'info', child.dap_an_dung ? `<div style="margin-top:12px;padding:10px 12px;background:#fff;border-radius:10px;border:1px solid #bfdbfe;font-size:13px"><b style="color:#1d4ed8">Đáp án tham chiếu:</b> ${renderRichText(child.dap_an_dung, '')}</div>` : '');
                    } else if (recordTypes.includes(childType)) {
                        const childOpts = parseJsonValue(child.options_json, {});
                        childHtml += renderManualInfo('fa-microphone', 'Câu hỏi ghi âm', 'Học viên sẽ ghi âm trực tiếp trong lúc làm bài.', 'warning', `<div style="margin-top:12px;font-size:12px;color:#7f1d1d;background:#fff;border:1px solid #fecaca;padding:8px 10px;border-radius:10px;display:inline-block">Thời lượng tối đa: ${childOpts.max_duration || 300} giây</div>${childOpts.sample_audio ? `<div style="margin-top:12px"><audio src="${normalizeMediaUrl(childOpts.sample_audio)}" controls style="width:100%;height:38px"></audio></div>` : ''}`);
                    } else if (fileTypes.includes(childType)) {
                        const childOpts = parseJsonValue(child.options_json, {});
                        const extensions = Array.isArray(childOpts.allowed_extensions) ? childOpts.allowed_extensions.join(', ') : (childOpts.allowed_extensions || '.doc, .docx, .pdf');
                        childHtml += renderManualInfo('fa-paperclip', 'Câu hỏi tải file', 'Học viên sẽ nộp file đính kèm.', 'info', `<div style="margin-top:12px;font-size:12px;color:#1d4ed8;background:#fff;border:1px solid #bfdbfe;padding:8px 10px;border-radius:10px;display:inline-block">Định dạng: ${escHtml(extensions)}</div>`);
                    } else {
                        childHtml += renderOptions(normalizeOptions(child), childMode);
                    }

                    childHtml += renderExplanation(child.giai_thich);
                    html += renderQuestionShell(childHtml, 'info');
                });

                return html;
            };

            const renderMetaHeaderCard = (item) => {
                const categoryLabel = item.category_name || item.ten_danh_muc || (item.category ? item.category.ten : '') || '';
                const subjectLabel = item.monhoc_name || item.ten_monhoc || (item.monhoc ? item.monhoc.ten_monhoc : '') || '';
                const doKhoMap = { de: 'Dễ', trung_binh: 'Trung bình', kho: 'Khó' };
                const doKhoLabel = doKhoMap[item.do_kho] || item.do_kho || '';
                const status = item.trang_thai === 'deactive' ? 'archived' : item.trang_thai;
                const accessText = status === 'archived' ? 'Lưu trữ' : (status === 'active' && item.is_public == 1 ? '🌐 Công khai' : 'Bản nháp');
                const authorText = item.created_by_name || item.tac_gia || item.created_by || 'admin';
                const createdTime = item.created_at || '';

                return `
                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:12px 16px;margin-bottom:16px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;font-size:12px;color:#64748b">
                        ${subjectLabel ? `<span style="background:#fef2f2;color:#1E3A8A;border:1px solid #fca5a5;padding:4px 10px;border-radius:8px;font-weight:700"><i class="fa fa-book"></i> ${escHtml(subjectLabel)}</span>` : ''}
                        ${categoryLabel ? `<span style="background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;padding:4px 10px;border-radius:8px;font-weight:700"><i class="fa fa-folder"></i> ${escHtml(categoryLabel)}</span>` : ''}
                        ${doKhoLabel ? `<span style="background:#fffbeb;color:#b45309;border:1px solid #fde68a;padding:4px 10px;border-radius:8px;font-weight:700"><i class="fa fa-signal"></i> ${escHtml(doKhoLabel)}</span>` : ''}
                        <span style="background:#fff;color:#475569;border:1px solid #e2e8f0;padding:4px 10px;border-radius:8px;font-weight:600">${accessText}</span>
                        <span style="margin-left:auto;color:#64748b;font-weight:500"><i class="fa fa-user"></i> ${escHtml(authorText)} ${createdTime ? `• <i class="fa fa-clock-o"></i> ${escHtml(createdTime)}` : ''}</span>
                    </div>
                `;
            };

            const getQuestionTypeFriendlyLabel = (typeCode) => {
                const map = {
                    CHON_MOT: '1 Lựa chọn',
                    CHON_NHIEU: 'Nhiều lựa chọn',
                    DUNG_SAI: 'Đúng / Sai',
                    AUDIO_CHON_TRANH: 'Audio chọn tranh',
                    CHON_HINH_ANH: 'Chọn hình ảnh',
                    DIEN_KHYET: 'Điền khuyết',
                    KEO_THA: 'Kéo thả',
                    CHON_TU_DROP: 'Chọn từ thả xuống',
                    KEO_THA_CHU: 'Kéo thả chữ',
                    VUNG_NONG: 'Vùng nóng',
                    AUDIO_TRAC_NGHIEM: 'Audio trắc nghiệm',
                    DOC_DOAN_TRAC_NGHIEM: 'Đọc đoạn trắc nghiệm',
                    NOI: 'Nối vế',
                    MATCHING: 'Nối vế',
                    TL_DAI: 'Tự luận dài',
                    TL_NGAN: 'Tự luận ngắn',
                    TU_LUAN: 'Tự luận',
                    GHI_AM: 'Ghi âm',
                    TAI_FILE: 'Nộp File',
                };
                return map[typeCode] || typeCode;
            };

            const renderQuestionContent = (item, extraChildren = []) => {
                const type = normalizeType(item);
                const optsJson = parseJsonValue(item.options_json, {});
                const isSingleChoice = singleChoiceTypes.includes(type);
                const isMultiChoice = multiChoiceTypes.includes(type);
                const questionAttachmentUrl = item.local_file_preview || item.existing_file || item.media_url || item.media_file || item.file_dinh_kem || '';

                const isBlankType = ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'].includes(type);
                let titleContent = item.noi_dung || '';

                if (isBlankType) {
                    titleContent = 'Hệ thống đã nhận diện các vị trí tương tác (điền khuyết/kéo thả) như sau:';
                }

                let html = renderMetaHeaderCard(item);

                if (recordTypes.includes(type) && optsJson.sample_audio) {
                    html += renderAudioPlayer(optsJson.sample_audio, 'Audio mẫu cho học viên nghe');
                }

                if (questionAttachmentUrl && !['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'VUNG_NONG'].includes(type)) {
                    html += renderQuestionAttachmentCard(questionAttachmentUrl);
                }

                html += renderTitle(titleContent, getQuestionTypeFriendlyLabel(type));

                if (type === 'AUDIO_CHON_TRANH' || type === 'CHON_HINH_ANH') {
                    if (type === 'AUDIO_CHON_TRANH') {
                        html += renderAudioPlayer(optsJson.audio, 'Nguồn audio của câu hỏi');
                    }

                    html += renderQuestionShell(renderOptions(normalizeOptions(item), 'single'), 'default');
                } else if (type === 'AUDIO_TRAC_NGHIEM') {
                    html += renderAudioPlayer(optsJson.audio, 'Nguồn audio của câu hỏi', optsJson.image || '');
                    html += renderChildQuestions(extraChildren, 'Danh sách câu hỏi con');
                } else if (passageTypes.includes(type)) {
                    html += renderQuestionShell(`
                        <div style="font-size:12px;font-weight:800;color:#1d4ed8;margin-bottom:10px;text-transform:uppercase;letter-spacing:.08em">Đoạn văn chung</div>
                        <div style="font-size:14px;line-height:1.8;color:#1e293b">${renderRichText(item.noi_dung || '', '<span style="color:#94a3b8">Chưa có đoạn văn</span>')}</div>
                    `, 'info');
                    html += renderChildQuestions(extraChildren, 'Danh sách câu hỏi trắc nghiệm');
                } else if (extraChildren.length > 0 || type === 'CUM_CAU_HOI') {
                    html += renderQuestionShell(`
                        <div style="font-size:13px;color:#475569;line-height:1.7">
                            Đây là câu hỏi nhóm. Học viên sẽ làm lần lượt các câu con bên dưới.
                        </div>`, 'neutral');
                    html += renderChildQuestions(extraChildren, 'Câu hỏi trong nhóm');
                } else if (type === 'VUNG_NONG') {
                    html += renderQuestionShell(`
                        <div style="text-align:center;background:#fff;padding:14px;border-radius:16px;border:1px solid #e2e8f0">
                            ${optsJson.image ? `<img src="${optsJson.image}" style="max-width:100%;max-height:280px;border-radius:12px;object-fit:contain">` : '<div style="padding:32px;color:#94a3b8">Chưa có ảnh nền vùng nóng</div>'}
                            ${optsJson.coords ? `<div style="margin-top:12px;font-size:12px;color:#475569;background:#f8fafc;border:1px solid #e2e8f0;padding:8px 10px;border-radius:10px;display:inline-block"><b>Tọa độ mục tiêu:</b> ${escHtml(optsJson.coords)}</div>` : ''}
                        </div>`, 'neutral');
                } else if (['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'].includes(type)) {
                    html += renderBlankPreview(item, type, optsJson);
                } else if (matchingTypes.includes(type)) {
                    html += renderQuestionShell(renderPairs(normalizePairs(item)), 'success');
                } else if (essayTypes.includes(type)) {
                    html += renderManualInfo('fa-align-left', 'Câu hỏi tự luận', 'Người học sẽ nhập câu trả lời bằng văn bản. Nếu có đáp án mẫu, hệ thống sẽ dùng để tham chiếu khi chấm.', 'info', item.dap_an_dung ? `<div style="margin-top:12px;padding:12px 14px;background:#fff;border-radius:12px;border:1px solid #bfdbfe"><b style="color:#1d4ed8">Đáp án tham chiếu:</b><div style="margin-top:6px">${renderRichText(item.dap_an_dung, '')}</div></div>` : '');
                } else if (recordTypes.includes(type)) {
                    html += renderManualInfo('fa-microphone', 'Câu hỏi ghi âm', 'Người học sẽ ghi âm trực tiếp trên trình duyệt để nộp câu trả lời.', 'warning', `<div style="margin-top:12px;font-size:12px;color:#7f1d1d;background:#fff;border:1px solid #fecaca;padding:8px 10px;border-radius:10px;display:inline-block">Thời lượng tối đa: ${optsJson.max_duration || 300} giây</div>`);
                } else if (fileTypes.includes(type)) {
                    const extensions = Array.isArray(optsJson.allowed_extensions) ? optsJson.allowed_extensions.join(', ') : (optsJson.allowed_extensions || '.doc, .docx, .pdf');
                    html += renderManualInfo('fa-paperclip', 'Câu hỏi tải file', 'Người học sẽ nộp câu trả lời bằng tệp đính kèm.', 'info', `<div style="margin-top:12px;font-size:12px;color:#1d4ed8;background:#fff;border:1px solid #bfdbfe;padding:8px 10px;border-radius:10px;display:inline-block">Định dạng cho phép: ${escHtml(extensions)}</div>`);
                } else if (isBlankType) {
                    let processedContent = item.noi_dung || '';
                    processedContent = processedContent.replace(/\[([^\]]+)\]/g, (match, inner) => {
                        let display = '';
                        let isChoice = inner.includes('|');

                        if (isChoice) {
                            const parts = inner.split('|').map(p => p.trim());
                            let partsHtml = parts.map(p => {
                                let isCorrect = p.startsWith('*');
                                let text = isCorrect ? p.substring(1) : p;
                                if (isCorrect) return `<b style="text-decoration:underline">${text}</b>`;
                                return `<span style="opacity:0.6;font-weight:400">${text}</span>`;
                            });
                            display = partsHtml.join(' <span style="opacity:0.3;font-weight:400">/</span> ');
                        } else {
                            display = inner;
                        }

                        let style = '';
                        let icon = '';

                        if (type === 'CHON_TU_DROP') {
                            style = 'background:#f0f9ff;color:#0369a1;border-color:#7dd3fc;';
                            icon = '<i class="fa fa-chevron-circle-down" style="margin-left:6px;opacity:0.5"></i>';
                        } else if (type === 'KEO_THA' || type === 'KEO_THA_CHU') {
                            style = 'background:#fef2f2;color:#1E3A8A;border-color:#fca5a5;border-style:dashed;';
                            icon = '';
                        } else {
                            style = 'background:#f0fdf4;color:#166534;border-color:#86efac;';
                            icon = '';
                        }

                        return `<span style="display:inline-flex;align-items:center;padding:2px 10px;border-radius:8px;border:1.5px solid;font-weight:800;margin:0 4px;font-size:0.95em;${style}">${display}${icon}</span>`;
                    });

                    html += renderQuestionShell(`
                        <div style="font-size:15px;line-height:2.4;color:#0f172a">
                            ${processedContent}
                        </div>
                        <div style="margin-top:20px;padding-top:15px;border-top:1px dashed #e2e8f0;display:flex;gap:12px;flex-wrap:wrap">
                            <span style="font-size:12px;color:#64748b;display:flex;align-items:center;gap:5px"><i class="fa fa-info-circle"></i> Chú thích:</span>
                            <span class="qb-badge" style="background:#f0fdf4;color:#166534;border:1px solid #86efac">Ô điền nội dung</span>
                            <span class="qb-badge" style="background:#f0f9ff;color:#0369a1;border:1px solid #7dd3fc">Danh sách chọn</span>
                            <span class="qb-badge" style="background:#fef2f2;color:#1E3A8A;border:1px solid #fca5a5">Vùng kéo thả</span>
                        </div>
                    `, 'warning');
                } else if (isSingleChoice || isMultiChoice || normalizeOptions(item).length > 0) {
                    html += renderQuestionShell(renderOptions(normalizeOptions(item), isMultiChoice ? 'multi' : 'single'), 'default');
                } else {
                    html += renderEmpty(`Loại câu hỏi ${item.loai || item.loai_cau_hoi || 'không xác định'} chưa có cấu hình xem trước riêng`);
                }

                const explainText = item.giai_thich || item.mo_ta || item.explanation || '';
                if (explainText) {
                    html += `
                        <div style="margin-top:18px;padding:16px 20px;background:#fffbeb;border:1.5px solid #fde68a;border-radius:16px;box-shadow:0 4px 12px rgba(245,158,11,0.06)">
                            <div style="font-weight:800;font-size:13.5px;color:#b45309;margin-bottom:8px;display:flex;align-items:center;gap:8px">
                                <i class="fa fa-lightbulb-o" style="font-size:16px;color:#d97706"></i>
                                <span>Lời giải & Giải thích chi tiết</span>
                            </div>
                            <div style="font-size:14px;line-height:1.7;color:#334155">${renderRichText(explainText, '')}</div>
                        </div>
                    `;
                }

                return html;
            };

            body.innerHTML = renderQuestionContent(question, children);
        } catch (err) {
            body.innerHTML = `<div style="padding:30px;text-align:center;color:#ef4444"><i class="fa fa-exclamation-triangle" style="font-size:32px;margin-bottom:10px"></i><br>Lỗi khi tải dữ liệu: ${escHtml(err.message || 'Không xác định')}</div>`;
        }
    }

    function clearQuestionFormErrors() {
        const form = document.getElementById('questionForm');
        form?.querySelectorAll('.qb-question-field-error').forEach(error => error.remove());
        form?.querySelectorAll('.qb-question-invalid').forEach(field => field.classList.remove('qb-question-invalid'));
    }

    function showQuestionFormErrors(errors) {
        clearQuestionFormErrors();
        let firstField = null;

        errors.forEach(({ message, fieldId }) => {
            const field = document.getElementById(fieldId);
            const container = field?.closest('.fg') || field;
            if (!container) {
                return;
            }

            container.classList.add('qb-question-invalid');
            const error = document.createElement('div');
            error.className = 'qb-question-field-error';
            error.setAttribute('role', 'alert');
            error.textContent = message;
            if (container === field && field.matches('input, select, textarea')) {
                field.insertAdjacentElement('afterend', error);
            } else {
                container.appendChild(error);
            }
            if (!firstField) {
                firstField = container;
            }
        });

        if (firstField) {
            firstField.scrollIntoView({ behavior: 'auto', block: 'center' });
        }
    }

    function showQuestionBankServerErrors(payload) {
        const fieldIds = {
            noi_dung: 'fNoiDung',
            content_translations: 'jftPromptTranslationRows',
            do_kho: 'fDoKho',
            monhoc_id: 'fMonhoc',
            category_id: 'fCat',
            mo_ta: 'fMoTa',
            trang_thai: 'fQuestionStatus',
            question_attachment_file: 'fQuestionAttachment',
            question_bank_extra_file: 'fQuestionBankUpload',
            media_file: 'fAudioFile',
            options: 'optionsSection',
        };
        const errors = [];

        Object.entries(payload.errors || {}).forEach(([name, messages]) => {
            const fieldId = fieldIds[name.split('.')[0]];
            if (!fieldId) {
                return;
            }
            (Array.isArray(messages) ? messages : [messages]).forEach(message => {
                errors.push({ message: String(message), fieldId });
            });
        });

        if (!errors.length) {
            const message = String(payload.message || '');
            const fieldId = questionValidationFieldForMessage(message)
                || (/danh mục/i.test(message) ? 'fCat' : null)
                || (/môn học/i.test(message) ? 'fMonhoc' : null);
            if (fieldId) {
                errors.push({ message, fieldId });
            }
        }

        if (!errors.length) {
            return false;
        }
        showQuestionFormErrors(errors);
        return true;
    }

    function clearEditedQuestionFieldError(event) {
        const container = event.target.closest('.qb-question-invalid');
        if (!container) {
            return;
        }
        if (container.matches('input, select, textarea')) {
            let next = container.nextElementSibling;
            while (next?.classList.contains('qb-question-field-error')) {
                const error = next;
                next = error.nextElementSibling;
                error.remove();
            }
        } else {
            container.querySelectorAll('.qb-question-field-error').forEach(error => error.remove());
        }
        container.classList.remove('qb-question-invalid');
    }

    document.getElementById('questionForm')?.addEventListener('input', clearEditedQuestionFieldError);
    document.getElementById('questionForm')?.addEventListener('change', clearEditedQuestionFieldError);

    function validateQuestionForm() {
        clearQuestionFormErrors();
        const type = document.getElementById('fLoai')?.value || 'CHON_MOT';
        syncQuestionContentSource();

        const rawContent = String(getQuestionContentValue() || '').trim();
        const title = new DOMParser().parseFromString(rawContent, 'text/html').body.textContent
            .replace(/[\u00a0\u200b-\u200d\ufeff]/g, ' ').trim();
        const hasContent = title.length > 0;
        const errors = [];
        const addError = (message, fieldId) => errors.push({ message, fieldId });
        const audioFile = document.getElementById('fAudioFile')?.files?.[0];
        const audioImageFile = document.getElementById('fAudioImage')?.files?.[0];

        if (!hasContent && type !== 'AUDIO_TRAC_NGHIEM' && type !== 'AUDIO_CHON_TRANH' && type !== 'CHON_HINH_ANH') {
            showQuestionFormErrors([{ message: 'Vui lòng nhập nội dung câu hỏi.', fieldId: 'fNoiDung' }]);
            return false;
        }

        if (REQUIRE_QBANK_DIFFICULTY_SELECTION && !document.getElementById('fDoKho')?.value) {
            addError('Vui lòng chọn mức độ khó.', 'fDoKho');
        }

        if (['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'].includes(type)) {
            const validOptions = (_options || []).filter(function(option, index) {
                const optRaw = String(option.text || '').trim();
                const optHasMedia = /<(img|svg|iframe|audio|video|table|math|canvas)[^>]*>/i.test(optRaw);
                const text = optRaw.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
                const hasNewImage = document.querySelector(`input[name="option_images[${index}]"]`)?.files?.length;
                const hasOptImage = String(option.image || '').trim() !== '';

                return (text !== '' || optHasMedia || hasOptImage || hasNewImage);
            });

            if (validOptions.length < 2) {
                addError('Câu hỏi trắc nghiệm cần ít nhất 2 đáp án.', 'optionsSection');
            }

            if (!validOptions.some(function(option) { return !!option.is_correct; })) {
                addError('Câu hỏi trắc nghiệm cần ít nhất 1 đáp án đúng.', 'optionsSection');
            }
        }

        if (type === 'AUDIO_CHON_TRANH' || type === 'CHON_HINH_ANH') {
            const correctCount = (_options || []).filter(function(option) { return !!option.is_correct; }).length;
            let hasInvalidOptionImage = false;
            const missingImage = (_options || []).some(function(option, index) {
                const hasExistingImage = String(option.image || '').trim() !== '';
                const newImageFile = document.querySelector(`input[name="option_images[${index}]"]`)?.files?.[0];

                if (newImageFile && !validateMediaFile(
                    newImageFile,
                    QUESTION_IMAGE_UPLOAD_EXTENSIONS,
                    `Ảnh phương án ${LETTERS[index] || index + 1}`,
                    QUESTION_IMAGE_UPLOAD_MIME_TYPES
                )) {
                    hasInvalidOptionImage = true;
                }

                const hasNewImage = !!newImageFile;

                return !hasExistingImage && !hasNewImage;
            });

            if (hasInvalidOptionImage) {
                return false;
            }

            if (type === 'AUDIO_CHON_TRANH') {
                if (audioFile && !validateMediaFile(
                    audioFile,
                    QUESTION_AUDIO_UPLOAD_EXTENSIONS,
                    'File audio',
                    QUESTION_AUDIO_UPLOAD_MIME_PREFIXES
                )) {
                    return false;
                }

                const hasAudio = document.getElementById('fAudioFile')?.files?.length
                    || (document.getElementById('fAudioUrl')?.value || '').trim()
                    || (document.getElementById('fAudioBaigiang')?.value || '').trim()
                    || (document.getElementById('audioPreview')?.src || '').trim();

                if (!hasAudio) {
                    addError('Câu hỏi nghe audio chọn tranh cần có nguồn audio hợp lệ.', 'audioSection');
                }
            }

            if (correctCount !== 1) {
                addError(type === 'AUDIO_CHON_TRANH'
                    ? 'Câu hỏi nghe audio chọn tranh chỉ được chọn đúng 1 bức tranh.'
                    : 'Câu hỏi chọn hình ảnh chỉ được chọn đúng 1 hình.', 'optionsSection');
            }

            if (missingImage) {
                addError(type === 'AUDIO_CHON_TRANH'
                    ? 'Mỗi phương án của câu nghe audio chọn tranh cần có ảnh.'
                    : 'Mỗi phương án của câu chọn hình ảnh cần có ảnh.', 'optionsSection');
            }
        }

        if (type === 'NOI') {
            const validPairs = (_pairs || []).filter(function(pair) {
                const left = String(pair.left || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
                const right = String(pair.right || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
                return left !== '' && right !== '';
            });

            if (validPairs.length === 0) {
                addError('Câu hỏi nối cần ít nhất 1 cặp nối hoàn chỉnh (cả vế trái và vế phải).', 'matchingSection');
            }
        }

        if (['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'].includes(type)) {
            const matches = [...title.matchAll(/\[(.*?)\]/g)];
            if (matches.length === 0) {
                addError('Vui lòng nhập ít nhất một ô trống sử dụng cú pháp [...] trong nội dung câu hỏi.', 'fNoiDung');
            } else if (type === 'CHON_TU_DROP') {
                let missingOptions = false;
                let missingCorrect = false;
                matches.forEach(m => {
                    const inner = m[1].trim();
                    if (!inner.includes('|')) {
                        missingOptions = true;
                    } else {
                        const parts = inner.split('|').map(p => p.trim());
                        if (!parts.some(p => p.startsWith('*'))) {
                            missingCorrect = true;
                        }
                    }
                });
                if (missingOptions) {
                    addError('Cú pháp Chọn từ thả xuống yêu cầu các phương án ngăn cách bởi dấu | (VD: [Lựa chọn 1 | *Đáp án đúng]).', 'fNoiDung');
                } else if (missingCorrect) {
                    addError('Mỗi ô chọn từ thả xuống cần chỉ định 1 đáp án đúng bắt đầu bằng dấu * (VD: [*Đông | Tây]).', 'fNoiDung');
                }
            }
        }

        if (type === 'VUNG_NONG') {
            const hasHotspotImg = document.getElementById('fHotspotImage')?.files?.length
                || document.getElementById('hotspotImagePreview')?.querySelector('img')?.src;
            if (!hasHotspotImg) {
                addError('Vui lòng tải lên ảnh nền cho câu hỏi vùng nóng.', 'fHotspotImage');
            }
            const coords = (document.getElementById('fHotspotCoords')?.value || '').trim();
            if (!coords) {
                addError('Vui lòng click vào ảnh để chọn tọa độ vùng nóng.', 'fHotspotCoords');
            }
        }

        const validateNestedChildren = function(children, typeLabel, requireChildContent = true, requireOptionText = true) {
            if (!Array.isArray(children) || children.length === 0) {
                addError(`Câu hỏi ${typeLabel} cần ít nhất 1 câu hỏi con.`, typeLabel === 'audio' ? 'audioChildrenBlock' : 'readingChildrenList');
                return;
            }

            if (shouldAutoRebalanceNestedChildPoints(children)) {
                rebalanceNestedChildPoints(children);
            }

            children.forEach(function(child, index) {
                const childContent = String(child.noi_dung || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
                const validOptions = (child.options || []).filter(function(option) {
                    return String(option.text || '').replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim() !== '';
                });
                const optionCount = requireOptionText ? validOptions.length : (child.options || []).length;
                const childPoints = parseFloat(child.points || 0);

                if (requireChildContent && !childContent) {
                    addError(`Câu hỏi con #${index + 1} chưa có nội dung.`, typeLabel === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
                }

                if (SUPPORTS_NESTED_CHILD_POINTS && !(childPoints > 0)) {
                    addError(`Câu hỏi con #${index + 1} cần có điểm số lớn hơn 0.`, typeLabel === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
                }

                if (optionCount < 2) {
                    addError(`Câu hỏi con #${index + 1} cần ít nhất 2 đáp án.`, typeLabel === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
                }

                if (!(child.options || []).some(function(option) { return !!option.is_correct; })) {
                    addError(`Câu hỏi con #${index + 1} cần ít nhất 1 đáp án đúng.`, typeLabel === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
                }
            });

            if (shouldAutoRebalanceNestedChildPoints(children)) {
                const mondai = getSelectedMondaiForNestedChildren();
                const totalPoints = children.reduce(function(sum, child) {
                    return sum + (parseFloat(child.points || 0) || 0);
                }, 0);
                const expectedTotal = parseFloat(mondai?.total_score || 0) || 0;

                if (Math.abs(totalPoints - expectedTotal) > 0.05) {
                    addError(`Tổng điểm các câu con của ${typeLabel} phải bằng ${expectedTotal}.`, typeLabel === 'audio' ? 'audioChildrenList' : 'readingChildrenList');
                }
            }
        };

        if (type === 'AUDIO_TRAC_NGHIEM') {
            if (audioFile && !validateMediaFile(
                audioFile,
                QUESTION_AUDIO_UPLOAD_EXTENSIONS,
                'File audio',
                QUESTION_AUDIO_UPLOAD_MIME_PREFIXES
            )) {
                return false;
            }

            if (audioImageFile && !validateMediaFile(
                audioImageFile,
                QUESTION_IMAGE_UPLOAD_EXTENSIONS,
                'Ảnh minh hoạ',
                QUESTION_IMAGE_UPLOAD_MIME_TYPES
            )) {
                return false;
            }

            const hasAudio = document.getElementById('fAudioFile')?.files?.length
                || (document.getElementById('fAudioUrl')?.value || '').trim()
                || (document.getElementById('fAudioBaigiang')?.value || '').trim()
                || (document.getElementById('audioPreview')?.src || '').trim();

            if (!hasAudio) {
                addError('Câu hỏi audio cần có nguồn audio hợp lệ.', 'audioSection');
            }

            validateNestedChildren(_audioChildren, 'audio', false, false);
        }

        if (type === 'DOC_DOAN_TRAC_NGHIEM') {
            validateNestedChildren(_passageChildren, 'đọc đoạn văn', false, false);
        }

        if (errors.length > 0) {
            showQuestionFormErrors(errors);

            return false;
        }

        return true;
    }

    function renderQuestionCompact(q) {
        if (!q) return '';
        const source = String(q.source || q.question_source || '').toLowerCase() || 'bank';
        const rowKey = `${source}_${q.id}`;
        const refId = String(q.ref_id || '');
        const editIdentity = source === 'group_item' ? refId : String(q.id);
        const groupId = q.group_id || '';
        const itemId = q.item_id || '';
        const normalizeType = (item) => {
            const current = String(item?.loai || '').toUpperCase();
            if (current) return current;

            const legacy = String(item?.loai_cau_hoi || '').toUpperCase();
            const typeMap = {
                TN1: 'CHON_MOT',
                TN2: 'CHON_NHIEU',
                TL_DAI: 'TL_DAI',
                TL_NGAN: 'TL_NGAN',
                TU_LUAN: 'TL_DAI',
                MATCHING: 'NOI',
            };

            return typeMap[legacy] || legacy;
        };

        const type = normalizeType(q);
        const questionAttachmentUrl = q.local_file_preview || q.existing_file || '';
        const singleChoiceTypes = ['CHON_MOT', '1_LUA_CHON', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'];
        const multiChoiceTypes = ['CHON_NHIEU', 'NHIEU_LUA_CHON'];
        const matchingTypes = ['MATCHING', 'NOI'];
        const essayTypes = ['TL_DAI', 'TL_NGAN', 'TU_LUAN', 'ESSAY', 'TRA_LOI_NGAN', 'SHORT_ANSWER', 'TEXT', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU'];
        const recordTypes = ['GHI_AM', 'RECORDING'];
        const fileTypes = ['TAI_FILE', 'UPLOAD'];
        const passageTypes = ['DOC_DOAN_TRAC_NGHIEM'];

        const parseJsonValue = (value, fallback) => {
            if (value === null || value === undefined || value === '') return fallback;
            if (typeof value === 'object') return value;
            try {
                return JSON.parse(value);
            } catch (e) {
                return fallback;
            }
        };

        const normalizeOptions = (item) => {
            if (Array.isArray(item.options) && item.options.length) return item.options;
            const rawOptions = parseJsonValue(item.options_json, []);
            const isListArray = Array.isArray(rawOptions);
            if (isListArray && rawOptions.length && typeof rawOptions[0] === 'object' && rawOptions[0] !== null && Object.prototype.hasOwnProperty.call(rawOptions[0], 'text')) {
                return rawOptions.map((opt, idx) => ({
                    label: opt.label || String.fromCharCode(65 + idx),
                    text: opt.text || '',
                    image: opt.image || '',
                    is_correct: !!opt.is_correct
                }));
            }

            if (rawOptions && Array.isArray(rawOptions.options)) {
                return rawOptions.options.map((opt, idx) => ({
                    label: opt.label || String.fromCharCode(65 + idx),
                    text: opt.text || '',
                    image: opt.image || '',
                    is_correct: !!opt.is_correct
                }));
            }

            const answerText = String(item.dap_an_dung || '').toUpperCase();
            const options = [];
            ['a', 'b', 'c', 'd'].forEach((l, idx) => {
                const text = item['dap_an_' + l];
                if (text) {
                    options.push({
                        label: String.fromCharCode(65 + idx),
                        text,
                        is_correct: answerText.includes(l.toUpperCase())
                    });
                }
            });
            return options;
        };

        const normalizePairs = (item) => {
            const pairs = item.pairs || parseJsonValue(item.pairs_json, []);
            return Array.isArray(pairs) ? pairs : [];
        };

        const normalizeRichTextSpacing = (value) => {
            let text = decodeHtmlEntities(value);
            text = text.replace(/\*\*(.+?)\*\*/gs, '<b>$1</b>');
            text = text.replace(/__([^_\n]+?)__/gs, '<u>$1</u>');
            return text
                .replace(/<p>(?:\s|&nbsp;|<br\s*\/?>)*<\/p>/gi, '')
                .replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>')
                .trim();
        };
        const renderRichText = (value, emptyHtml = '<span style="color:#94a3b8">Chưa có nội dung</span>') => {
            const normalized = normalizeRichTextSpacing(value).replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
            return normalized !== '' ? normalizeRichTextSpacing(value) : emptyHtml;
        };

        const renderChildQuestions = (items, title, parent = null) => {
            if (!Array.isArray(items) || !items.length) {
                return `<div class="q-compact-note warning">Chưa có câu hỏi con cho ${escHtml(title || 'nhóm câu hỏi')}.</div>`;
            }

            return `<div class="q-compact-children">${items.map((child, idx) => `
                <div class="q-compact-child" data-group-child="${parent?.source === 'group' ? '1' : '0'}" data-child-ref-id="${escHtml(String(child.ref_id || ''))}" data-child-type="${escHtml(String(normalizeType(child) || ''))}">
                    <div class="q-compact-child-title">
                        <span class="q-compact-child-index">${idx + 1}</span>
                        <span>${renderRichText(child.noi_dung, 'Câu hỏi con')}</span>
                        ${parent?.source === 'group'
                            ? `<button type="button" class="q-compact-del" style="margin-left:auto" onclick="removeGroupChild('${rowKey}', '${String(child.ref_id || '')}')"><i class="fa fa-times"></i></button>`
                            : ''
                        }
                    </div>
                    ${matchingTypes.includes(String(normalizeType(child) || '').toUpperCase()) ? renderPairs(child) : renderOptions(child)}
                </div>
            `).join('')}</div>`;
        };

        const renderOptions = (item) => {
            const opts = normalizeOptions(item);

            if (!opts.length) {
                return `<div class="q-compact-note">Chưa có phương án trả lời.</div>`;
            }
            return `<div class="q-compact-options">${opts.map(opt => `
                <div class="q-opt ${opt.is_correct ? 'is-correct' : ''}">
                    <strong>${escHtml(opt.label || '')}.</strong>
                    ${opt.image ? `<div style="margin:8px 0"><img src="${normalizeMediaUrl(opt.image)}" alt="Ảnh phương án ${escAttr(opt.label || '')}" style="max-width:180px;max-height:120px;border-radius:10px;border:1px solid #e2e8f0;object-fit:cover;background:#fff"></div>` : ''}
                    ${renderRichText(opt.text || '', '<span style="color:#94a3b8">Trống</span>')}
                </div>
            `).join('')}</div>`;
        };

        const renderPairs = (item) => {
            const pairs = normalizePairs(item);
            if (!pairs.length) {
                return `<div class="q-compact-note">Chưa có cặp nối.</div>`;
            }
            return `
                <div class="q-compact-note success"><i class="fa fa-link"></i> Câu hỏi nối gồm ${pairs.length} cặp đáp án.</div>
                <div class="q-compact-pairs">${pairs.map(pair => `
                    <div class="q-compact-pair">
                        <div>${renderRichText(pair.left || '', '<span style="color:#94a3b8">Trống</span>')}</div>
                        <div class="q-compact-pair-arrow"><i class="fa fa-long-arrow-right"></i></div>
                        <div>${renderRichText(pair.right || '', '<span style="color:#94a3b8">Trống</span>')}</div>
                    </div>
                `).join('')}</div>
            `;
        };

        const renderManualCard = (tone, icon, title, text) => `
            <div class="q-compact-note ${tone}">
                <div style="font-weight:800;margin-bottom:6px"><i class="fa ${icon}"></i> ${title}</div>
                <div>${text}</div>
            </div>
        `;

        const getHomeworkModeSummary = (item) => {
            const itemType = normalizeType(item);
            const itemChildren = Array.isArray(item?.children) ? item.children : [];

            if (itemChildren.length) {
                return itemChildren.reduce((acc, child) => {
                    const childSummary = getHomeworkModeSummary(child);
                    acc.objective += childSummary.objective;
                    acc.essay += childSummary.essay;
                    return acc;
                }, { objective: 0, essay: 0 });
            }

            if (singleChoiceTypes.includes(itemType) || multiChoiceTypes.includes(itemType)) {
                return { objective: 1, essay: 0 };
            }

            return { objective: 0, essay: 1 };
        };

        const homeworkSummary = getHomeworkModeSummary(q);
        const homeworkMode = homeworkSummary.objective > 0 && homeworkSummary.essay === 0
            ? 'objective'
            : (homeworkSummary.essay > 0 && homeworkSummary.objective === 0 ? 'manual' : 'mixed');
        const childRefIds = Array.isArray(q.children)
            ? q.children
                .map(child => String(child?.ref_id || ''))
                .filter(Boolean)
            : [];

        const removeQuestionRow = () => `
            (function() {
                const row = document.getElementById('q_row_${rowKey}');
                if (row) row.remove();
                if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
                if (typeof updateQuizConfigSummary === 'function') updateQuizConfigSummary();
            })()
        `;

        const questionEditButton = window.programHomeworkId && window.programHomeworkQuestionsEditable && ['bank', 'group', 'group_item'].includes(source)
            ? `<button type="button" class="btn btn-xs btn-primary" style="margin:0 0 10px" onclick="toggleInlineProgramQuestionEditor(this, '${source}', '${escAttr(editIdentity)}')">Sửa câu hỏi</button>`
            : '';

        let html = `
            <div id="q_row_${rowKey}" class="q-compact-card" data-question-type="${escHtml(type)}" data-homework-mode="${homeworkMode}" data-objective-count="${homeworkSummary.objective}" data-essay-count="${homeworkSummary.essay}">
                <input type="hidden" name="selected_questions[${rowKey}][source]" value="${source}">
                <input type="hidden" name="selected_questions[${rowKey}][question_id]" value="${source === 'bank' ? q.id : ''}">
                <input type="hidden" name="selected_questions[${rowKey}][group_id]" value="${source === 'group' ? q.id : groupId}">
                <input type="hidden" name="selected_questions[${rowKey}][item_id]" value="${source === 'group_item' ? itemId : ''}">
                <input type="hidden" name="selected_questions[${rowKey}][ref_id]" value="${source === 'group_item' ? refId : ''}">
                <input type="hidden" name="selected_questions[${rowKey}][child_ref_ids_json]" value="${source === 'group' ? escHtml(JSON.stringify(childRefIds)) : ''}">
                <div class="q-compact-header">
                    <span class="q-id" data-question-order>Câu hỏi</span>
                    <span class="q-type-badge">${escHtml(q.loai || q.loai_cau_hoi || '')}</span>
                    <button type="button" class="q-compact-del" onclick="${removeQuestionRow()}"><i class="fa fa-times"></i></button>
                </div>
                <div class="q-compact-content">${renderRichText(q.noi_dung, '<span style="color:#94a3b8">Chưa có nội dung câu hỏi</span>')}</div>
                ${questionEditButton}
                <div class="q-copy-editor" style="display:none;margin:12px 0"></div>
        `;

        if (questionAttachmentUrl && !['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'VUNG_NONG'].includes(type)) {
            html += renderQuestionAttachmentCard(questionAttachmentUrl);
        }

        if (singleChoiceTypes.includes(type) || multiChoiceTypes.includes(type)) {
            html += renderOptions(q);
        } else if (matchingTypes.includes(type)) {
            html += renderPairs(q);
        } else if (essayTypes.includes(type)) {
            html += renderManualCard('info', 'fa-align-left', 'Câu hỏi tự luận', 'Học viên sẽ nhập câu trả lời bằng văn bản để làm bài.');
            if (q.dap_an_dung) {
                html += `<div class="q-compact-note info"><strong>Đáp án tham chiếu:</strong><div style="margin-top:6px">${escHtml(q.dap_an_dung)}</div></div>`;
            }
        } else if (recordTypes.includes(type)) {
            const opts = parseJsonValue(q.options_json, {});
            html += renderManualCard('warning', 'fa-microphone', 'Câu hỏi ghi âm', `Học viên sẽ ghi âm trực tiếp để nộp câu trả lời. Thời lượng tối đa: ${opts.max_duration || 300} giây.`);

            if (opts.sample_audio) {
                html += `
                    <div class="q-compact-audio">
                        <div style="font-size:12px;font-weight:800;color:#166534;text-transform:uppercase;letter-spacing:.4px">
                            <i class="fa fa-headphones"></i> Audio mẫu
                        </div>
                        <audio src="${normalizeMediaUrl(opts.sample_audio)}" controls></audio>
                    </div>
                `;
            }
        } else if (fileTypes.includes(type)) {
            const opts = parseJsonValue(q.options_json, {});
            const extensions = Array.isArray(opts.allowed_extensions) ? opts.allowed_extensions.join(', ') : (opts.allowed_extensions || '.doc, .docx, .pdf');
            html += renderManualCard('info', 'fa-paperclip', 'Câu hỏi tải file', `Học viên sẽ nộp file đính kèm. Định dạng cho phép: ${escHtml(extensions)}.`);
        } else if (type === 'VUNG_NONG') {
            const opts = parseJsonValue(q.options_json, {});
            if (opts.image) {
                html += `
                    <div class="q-compact-note">
                        <div style="font-weight:800;margin-bottom:8px"><i class="fa fa-image"></i> Câu hỏi vùng nóng</div>
                        <img src="${opts.image}" style="max-width:100%;max-height:220px;border-radius:12px;border:1px solid #e2e8f0;display:block">
                        ${opts.coords ? `<div style="margin-top:8px"><strong>Tọa độ:</strong> ${escHtml(opts.coords)}</div>` : ''}
                    </div>`;
            } else {
                html += renderManualCard('', 'fa-image', 'Câu hỏi vùng nóng', 'Câu hỏi sử dụng ảnh và vùng chọn mục tiêu.');
            }
        } else if (type === 'AUDIO_CHON_TRANH' || type === 'CHON_HINH_ANH') {
            const opts = parseJsonValue(q.options_json, {});

            if (type === 'AUDIO_CHON_TRANH') {
                html += `
                    <div class="q-compact-audio">
                        <div style="font-size:12px;font-weight:800;color:#854d0e;text-transform:uppercase;letter-spacing:.4px">
                            <i class="fa fa-volume-up"></i> Nghe audio rồi chọn tranh
                        </div>
                        ${opts.audio ? `<audio src="${normalizeMediaUrl(opts.audio)}" controls></audio>` : `<div class="q-compact-note warning" style="margin-top:10px">Chưa có file audio đính kèm.</div>`}
                    </div>
                `;
            } else {
                html += renderManualCard('info', 'fa-image', 'Chọn hình ảnh', 'Học viên sẽ quan sát các hình ảnh và chọn 1 đáp án đúng.');
            }

            html += renderOptions(q);
        } else if (type === 'AUDIO_TRAC_NGHIEM') {
            const opts = parseJsonValue(q.options_json, {});
            html += `
                <div class="q-compact-audio">
                    <div style="font-size:12px;font-weight:800;color:#854d0e;text-transform:uppercase;letter-spacing:.4px">
                        <i class="fa fa-volume-up"></i> Nghe audio + câu hỏi con
                    </div>
                    ${opts.image ? `<div style="margin-top:10px"><img src="${normalizeMediaUrl(opts.image)}" alt="Ảnh minh hoạ câu nghe" style="max-width:100%;max-height:220px;border-radius:12px;border:1px solid #fde68a;display:block;background:#fff"></div>` : ''}
                    ${opts.audio ? `<audio src="${normalizeMediaUrl(opts.audio)}" controls></audio>` : `<div class="q-compact-note warning" style="margin-top:10px">Chưa có file audio đính kèm.</div>`}
                </div>
            `;
            html += renderChildQuestions(q.children, 'audio trắc nghiệm');
        } else if (passageTypes.includes(type)) {
            html += renderManualCard('info', 'fa-book', 'Đọc đoạn văn + trắc nghiệm', 'Đoạn văn này sẽ hiển thị như phần nội dung chung, sau đó học viên trả lời lần lượt các câu hỏi con.');
            html += renderChildQuestions(q.children, 'đọc đoạn văn');
        } else if ((Array.isArray(q.children) && q.children.length) || type === 'CUM_CAU_HOI') {
            html += renderManualCard('info', 'fa-object-group', 'Câu hỏi nhóm', 'Bài tập sẽ hiển thị toàn bộ các câu con của nhóm này cho học viên.');
            html += renderChildQuestions(q.children, 'nhóm câu hỏi', { rowKey, source });
        } else {
            const opts = normalizeOptions(q);
            html += opts.length ? renderOptions(q) : `<div class="q-compact-note">Loại câu hỏi này chưa có layout chi tiết riêng.</div>`;
        }

        if (q.giai_thich) {
            html += `<div class="q-compact-note"><strong>Giải thích:</strong><div style="margin-top:6px">${renderRichText(q.giai_thich, '')}</div></div>`;
        }

        html += '</div>';
        return html;
    }

    function getProgramQuestionOptions(question) {
        if (Array.isArray(question.options)) return question.options;
        let parsed = question.options_json;
        if (typeof parsed === 'string') {
            try { parsed = JSON.parse(parsed); } catch (error) { parsed = []; }
        }
        if (parsed && !Array.isArray(parsed) && Array.isArray(parsed.options)) parsed = parsed.options;
        if (Array.isArray(parsed)) {
            return parsed.map((option, index) => typeof option === 'object' && option !== null
                ? { label: option.label || String.fromCharCode(65 + index), text: option.text || '', image: option.image || '', is_correct: !!option.is_correct }
                : { label: String.fromCharCode(65 + index), text: String(option || ''), image: '', is_correct: false });
        }
        return ['a', 'b', 'c', 'd'].filter(letter => question['dap_an_' + letter]).map((letter, index) => ({
            label: String.fromCharCode(65 + index),
            text: question['dap_an_' + letter] || '',
            image: '',
            is_correct: String(question.dap_an_dung || '').toUpperCase().includes(String.fromCharCode(65 + index))
        }));
    }

    function getProgramQuestionEditorHtml(value) {
        const decoded = decodeHtmlEntities(value || '');
        const editor = document.createElement('div');
        editor.innerHTML = /<\/?[a-z][\s\S]*>/i.test(decoded) ? decoded : escHtml(decoded);
        editor.querySelectorAll('script,style,iframe,object,embed').forEach(node => node.remove());
        editor.querySelectorAll('*').forEach(node => {
            Array.from(node.attributes).forEach(attribute => {
                if (/^on/i.test(attribute.name) || (/^(href|src)$/i.test(attribute.name) && /^\s*javascript:/i.test(attribute.value))) {
                    node.removeAttribute(attribute.name);
                }
            });
        });
        return editor.innerHTML;
    }

    function readProgramQuestionEditorHtml(node) {
        const html = node?.innerHTML?.trim() || '';
        return ['<div><br></div>', '<p><br></p>'].includes(html) ? '' : html;
    }

    function renderInlineProgramQuestionNode(question, path) {
        const options = getProgramQuestionOptions(question);
        let pairs = question.pairs || question.pairs_json || [];
        if (typeof pairs === 'string') {
            try { pairs = JSON.parse(pairs); } catch (error) { pairs = []; }
        }
        if (!Array.isArray(pairs)) pairs = [];
        const children = Array.isArray(question.children) ? question.children : [];
        return `<div class="q-inline-edit-node" data-q-path="${escAttr(path)}" style="padding:12px;border:1px solid #cbd5e1;border-radius:10px;margin:10px 0;background:#fff">
            <label style="display:block;font-weight:700;margin-bottom:5px">${path === 'root' ? 'Nội dung câu hỏi' : 'Câu hỏi con'}</label>
            <div data-q-field="noi_dung" class="form-control" contenteditable="true" style="min-height:90px;white-space:normal">${getProgramQuestionEditorHtml(question.noi_dung)}</div>
            <label style="display:block;font-weight:700;margin:10px 0 5px">Giải thích</label>
            <div data-q-field="giai_thich" class="form-control" contenteditable="true" style="min-height:64px;white-space:normal">${getProgramQuestionEditorHtml(question.giai_thich)}</div>
            <label style="display:block;font-weight:700;margin:10px 0 5px">Đáp án tham chiếu</label>
            <div data-q-field="dap_an_dung" class="form-control" contenteditable="true" style="min-height:64px;white-space:normal">${getProgramQuestionEditorHtml(question.dap_an_dung)}</div>
            ${options.length ? `<div style="margin-top:10px;font-weight:700">Đáp án</div>${options.map((option, index) => `<div style="display:flex;align-items:center;gap:8px;margin-top:6px"><span>${escHtml(option.label || String.fromCharCode(65 + index))}.</span><div class="form-control" data-q-option="${index}" contenteditable="true" style="flex:1;min-height:44px;white-space:normal">${getProgramQuestionEditorHtml(option.text || '')}</div><label style="display:flex;align-items:center;gap:4px;margin:0;white-space:nowrap"><input type="checkbox" data-q-correct="${index}" ${option.is_correct ? 'checked' : ''}> Đúng</label></div>`).join('')}` : ''}
            ${pairs.length ? `<div style="margin-top:10px;font-weight:700">Cặp nối</div>${pairs.map((pair, index) => `<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:6px"><div class="form-control" data-q-pair-left="${index}" contenteditable="true" style="white-space:normal">${getProgramQuestionEditorHtml(pair.left || '')}</div><div class="form-control" data-q-pair-right="${index}" contenteditable="true" style="white-space:normal">${getProgramQuestionEditorHtml(pair.right || '')}</div></div>`).join('')}` : ''}
            ${children.map((child, index) => renderInlineProgramQuestionNode(child, `${path}.children.${index}`)).join('')}
        </div>`;
    }

    function toggleInlineProgramQuestionEditor(button, source, id) {
        const card = button.closest('.q-compact-card');
        if (!card || !window.programHomeworkId) return;
        const editor = card.querySelector('.q-copy-editor');
        if (editor.style.display !== 'none') {
            editor.style.display = 'none';
            return;
        }
        const original = (window._homeworkQuestionData || {})[`${source}:${id}`];
        if (!original) return;
        editor.innerHTML = `${renderInlineProgramQuestionNode(original, 'root')}
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px">
                <button type="button" class="btn btn-default" onclick="this.closest('.q-copy-editor').style.display='none'">Hủy</button>
                <button type="button" class="btn btn-primary" onclick="saveInlineProgramQuestion(this, '${source}', '${escAttr(String(id))}')">Lưu câu hỏi</button>
            </div>`;
        editor.style.display = 'block';
    }

    function saveInlineProgramQuestion(button, source, id) {
        const card = button.closest('.q-compact-card');
        const editor = card?.querySelector('.q-copy-editor');
        const original = (window._homeworkQuestionData || {})[`${source}:${id}`];
        if (!card || !editor || !original || button.disabled) return;
        const question = JSON.parse(JSON.stringify(original));
        const resolveNode = path => path.split('.').slice(1).reduce((node, part, index, parts) => {
            if (part === 'children') return node.children[Number(parts[index + 1])];
            return node;
        }, question);
        editor.querySelectorAll('.q-inline-edit-node').forEach(node => {
            const target = resolveNode(node.dataset.qPath);
            target.noi_dung = readProgramQuestionEditorHtml(node.querySelector('[data-q-field="noi_dung"]'));
            target.giai_thich = readProgramQuestionEditorHtml(node.querySelector('[data-q-field="giai_thich"]'));
            target.dap_an_dung = readProgramQuestionEditorHtml(node.querySelector('[data-q-field="dap_an_dung"]'));
            const options = getProgramQuestionOptions(target);
            if (options.length) {
                options.forEach((option, index) => {
                    option.text = readProgramQuestionEditorHtml(node.querySelector(`[data-q-option="${index}"]`));
                    option.is_correct = !!node.querySelector(`[data-q-correct="${index}"]`)?.checked;
                });
                target.options = options;
                target.options_json = JSON.stringify(options);
            }
            const pairs = target.pairs || target.pairs_json || [];
            let normalizedPairs = pairs;
            if (typeof normalizedPairs === 'string') {
                try { normalizedPairs = JSON.parse(normalizedPairs); } catch (error) { normalizedPairs = []; }
            }
            if (Array.isArray(normalizedPairs) && normalizedPairs.length) {
                normalizedPairs = normalizedPairs.map((pair, index) => ({
                    ...pair,
                    left: readProgramQuestionEditorHtml(node.querySelector(`[data-q-pair-left="${index}"]`)),
                    right: readProgramQuestionEditorHtml(node.querySelector(`[data-q-pair-right="${index}"]`))
                }));
                target.pairs = normalizedPairs;
                target.pairs_json = JSON.stringify(normalizedPairs);
            }
        });
        button.disabled = true;
        button.textContent = 'Đang lưu...';
        fetch('/admincp/center/bai-tap/chuong-trinh/cau-hoi', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '',
                'Content-Type': 'application/json',
                Accept: 'application/json'
            },
            body: JSON.stringify({ homework_id: Number(window.programHomeworkId), question })
        }).then(response => response.json().then(data => {
            if (!response.ok || !data.success) throw new Error(data.error || 'Không lưu được nội dung câu hỏi.');
            return data;
        })).then(() => {
            window._homeworkQuestionData[`${source}:${id}`] = question;
            const replacement = document.createElement('div');
            replacement.innerHTML = renderQuestionCompact(question).trim();
            card.replaceWith(replacement.firstElementChild);
            if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
            if (typeof updateQuizConfigSummary === 'function') updateQuizConfigSummary();
            if (typeof showHomeworkSelectionToast === 'function') showHomeworkSelectionToast('Đã lưu câu hỏi riêng cho chương trình.');
        }).catch(error => {
            button.disabled = false;
            button.textContent = 'Lưu câu hỏi';
            if (typeof showHomeworkMessage === 'function') showHomeworkMessage(error.message, 'Không lưu được câu hỏi');
            else alert(error.message);
        });
    }

    function getCompactObjectiveTypes() {
        return ['CHON_MOT', '1_LUA_CHON', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH', 'CHON_NHIEU', 'NHIEU_LUA_CHON'];
    }

    function updateGroupCardCounts(row) {
        if (!row) return;

        const children = Array.from(row.querySelectorAll('[data-group-child="1"]'));
        const childRefInput = row.querySelector('input[name$="[child_ref_ids_json]"]');

        if (childRefInput) {
            childRefInput.value = JSON.stringify(children
                .map(child => String(child.getAttribute('data-child-ref-id') || ''))
                .filter(Boolean));
        }

        if (!children.length) {
            row.remove();
            if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
            if (typeof updateQuizConfigSummary === 'function') updateQuizConfigSummary();
            return;
        }

        let objective = 0;
        let essay = 0;
        const objectiveTypes = getCompactObjectiveTypes();

        children.forEach(child => {
            const type = String(child.getAttribute('data-child-type') || '').toUpperCase();
            if (objectiveTypes.includes(type)) {
                objective++;
            } else {
                essay++;
            }
        });

        row.dataset.objectiveCount = String(objective);
        row.dataset.essayCount = String(essay);
        row.dataset.homeworkMode = objective > 0 && essay === 0
            ? 'objective'
            : (essay > 0 && objective === 0 ? 'manual' : 'mixed');

        Array.from(row.querySelectorAll('.q-compact-child-index')).forEach((badge, index) => {
            badge.textContent = index + 1;
        });

        if (typeof updateQuizConfigSummary === 'function') updateQuizConfigSummary();
    }

    function removeGroupChild(rowKey, childRefId) {
        const row = document.getElementById(`q_row_${rowKey}`);
        if (!row) return;

        const child = Array.from(row.querySelectorAll('[data-group-child="1"]'))
            .find(item => String(item.getAttribute('data-child-ref-id') || '') === String(childRefId || ''));

        if (!child) return;

        child.remove();
        updateGroupCardCounts(row);
    }

    function refreshCompactQuestionLabels(containerSelector = '#btQuestionsContainer') {
        const container = document.querySelector(containerSelector);

        if (!container) return;

        Array.from(container.querySelectorAll('.q-compact-card')).forEach((card, index) => {
            const label = card.querySelector('[data-question-order]');

            if (label) {
                label.textContent = `Câu ${index + 1}`;
            }

        });
    }
    document.getElementById('questionForm').addEventListener('submit', function(event) {
        if (REQUIRE_QBANK_DIFFICULTY_SELECTION) {
            event.preventDefault();
            submitQuestionBankForm(false);
            return;
        }

        syncQuestionContentSource();
    });
</script>
