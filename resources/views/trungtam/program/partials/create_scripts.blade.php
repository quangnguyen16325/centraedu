    <script>
        window.serverProgramDraft = @json($programDraft ?? null);

        function switchProgramRevisionMode(mode) {
            const draftEditor = document.getElementById('programDraftEditor');
            const officialPreview = document.getElementById('programOfficialPreview');
            const title = document.getElementById('programRevisionModeTitle');
            const description = document.getElementById('programRevisionModeDescription');

            if (!draftEditor || !officialPreview) return;

            const showOfficial = mode === 'official';
            draftEditor.style.display = showOfficial ? 'none' : '';
            officialPreview.style.display = showOfficial ? 'block' : 'none';
            document.querySelectorAll('[data-program-mode]').forEach(function(button) {
                button.classList.toggle('is-active', button.dataset.programMode === mode);
            });
            const hasOfficialRevision = {{ !empty($programCurrentRevisionId) ? 'true' : 'false' }};
            title.textContent = showOfficial
                ? (hasOfficialRevision ? 'Bản đang sử dụng' : 'Chưa có bản đang sử dụng')
                : 'Bản nháp đang sửa';
            description.textContent = showOfficial
                ? (hasOfficialRevision
                    ? 'Chỉ xem. Phiên bản này đang được áp dụng cho chương trình.'
                    : 'Đây là v1 · Bản nháp và chưa được áp dụng làm phiên bản chính thức.')
                : 'Các thay đổi chưa ảnh hưởng đến phiên bản đang sử dụng.';
        }

        @php
            $programDocumentLibrary = $allTaiLieu->whereNotIn('loai', ['flashcard', 'dialogue', 'vocabulary'])->values();
        @endphp
        let contentLibrary = {
            video: @json($allBaiGiang->where('loai', 'video')->values()),
            audio: @json($allBaiGiang->where('loai', 'audio')->values()),
            scorm: @json($allBaiGiang->where('loai', 'scorm')->values()),
            xapi: @json($allBaiGiang->where('loai', 'xapi')->values()),
            pdf: @json($allTaiLieu->where('loai', 'pdf')->values()),
            ppt: @json($allTaiLieu->whereIn('loai', ['ppt', 'slide_ppt'])->values()),
            youtube: @json($allTaiLieu->where('loai', 'youtube')->values()),
            drive: @json($allTaiLieu->where('loai', 'drive')->values()),
            flashcard: @json($allTaiLieu->where('loai', 'flashcard')->values()),
            dialogue: @json($allTaiLieu->where('loai', 'dialogue')->values()),
            vocabulary: @json($allTaiLieu->where('loai', 'vocabulary')->values()),
            homework_template: @json($allTaiLieu->where('loai', 'homework_template')->values()),
            speaking_prompt: @json($allTaiLieu->where('loai', 'speaking_prompt')->values()),
            ai_prompt: @json($allTaiLieu->where('loai', 'ai_prompt')->values()),
            doc: @json($programDocumentLibrary),
            exam: @json($allDeThi->values()),
            center_exam: @json(($allCenterExamLibrary ?? collect())->values()),
            hw: @json($allBaiTap->values())
        };


        let subjects = Array.isArray(window.subjects) ? window.subjects : [];
        window.subjects = subjects;

        let standaloneExams = Array.isArray(window.standaloneExams) ? window.standaloneExams : [];
        window.standaloneExams = standaloneExams;

        let programSurveys = Array.isArray(window.programSurveys) ? window.programSurveys : [];
        window.programSurveys = programSurveys;

        let subjectCounter = 0;
        let isMaValid = true;
        let curriculumEditorInstance = null;

        function isExamContentType(type) {
            return type === 'exam' || type === 'center_exam';
        }

        function addSubjectFromSelect(sel) {
            sel = sel || document.getElementById('hocphanSelect');
            
            if (!sel || !sel.value) return;
            
            const opt = sel.options[sel.selectedIndex];
            const id = sel.value;
            const name = opt.dataset.name || opt.text;
            const ma = opt.dataset.ma || '';
            let initialLessons = [];
            try {
                if (opt.dataset.sessions) {
                    initialLessons = JSON.parse(opt.dataset.sessions);
                }
            } catch(e) {}
            const initialGiaoTrinh = opt.dataset.giao_trinh || '';
            addSubject(id, name, ma, initialLessons, initialGiaoTrinh);
        }

        function attachProgramStandaloneExamFromSelect(sel) {
            sel = sel || document.getElementById('standaloneExamSelect');
            
            if (!sel || !sel.value) return;
            
            const opt = sel.options[sel.selectedIndex];
            const examId = sel.value;
            const examName = opt.text;
            
            if (standaloneExams.some(e => e.id == examId)) {
                showStep2Notice('Bài thi đã tồn tại', 'Bài thi này đã được gắn vào chương trình.');
                return;
            }

            standaloneExams.push({ id: examId, name: examName });
            renderSubjects();
            saveWizardDraft();
            sel.value = '';

            if (window.CenterSearchableSelect && typeof window.CenterSearchableSelect.sync === 'function') {
                window.CenterSearchableSelect.sync(sel);
            }

            showWzNotice('Đã gắn bài thi vào chương trình.', 'success');
        }

        function attachProgramLevelSurveyFromSelect(sel) {
            sel = sel || document.getElementById('programSurveySelect');
            
            if (!sel || !sel.value) return;
            
            const opt = sel.options[sel.selectedIndex];
            const surveyId = sel.value;
            const surveyName = opt.text;
            
            if (programSurveys.some(s => s.id == surveyId)) {
                showStep2Notice('Mẫu khảo sát đã tồn tại', 'Mẫu khảo sát này đã được đính kèm vào chương trình.');
                return;
            }

            programSurveys.push({ id: surveyId, name: surveyName });
            renderSubjects();
            saveWizardDraft();
            sel.value = '';

            if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
                window.CenterFormSelect.sync(sel);
            }

            showWzNotice('Đã đính kèm mẫu khảo sát vào chương trình.', 'success');
        }

        function removeProgramStandaloneExam(idx) {
            standaloneExams.splice(idx, 1);
            renderSubjects();
            saveWizardDraft();
            showWzNotice('Đã gỡ bài thi khỏi chương trình.', 'success');
        }

        function removeProgramLevelSurvey(idx) {
            programSurveys.splice(idx, 1);
            renderSubjects();
            saveWizardDraft();
            showWzNotice('Đã gỡ mẫu khảo sát khỏi chương trình.', 'success');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const legacyHomeworkPanel = document.getElementById('legacyCreateHwPanel');
            const programHomeworkFormMarkup = legacyHomeworkPanel?.innerHTML || '';

            if (legacyHomeworkPanel) legacyHomeworkPanel.innerHTML = '';

            if (window.CurriculumEditor) {
                curriculumEditorInstance = window.CurriculumEditor.init('subjectsContainer', {
                    mode: 'nested',
                    sessionLabel: 'Bài học',
                    getData: function () { return subjects; },
                    onChange: function () { saveWizardDraft(); },
                    contentLibrary: contentLibrary,
                    onAttachExtra: function (formData, type, subjectIdx) {
                        const subject = subjects[subjectIdx] || {};

                        if (subject.id && !formData.has('monhoc_id')) formData.append('monhoc_id', subject.id);

                        return formData;
                    },
                    examCreateUrl: '/admincp/center/thi/them?embed=program&program_exam_new=1',
                    hooks: {
                        onOpenHomeworkCreator: function (panel) {
                            if (!panel) return;

                            panel.innerHTML = programHomeworkFormMarkup;
                            panel.querySelectorAll('[data-center-searchable-select]').forEach(picker => {
                                picker.removeAttribute('data-initialized');
                            });
                            window.CenterSearchableSelect?.initialize(panel);
                            panel.querySelector('#search_mon_hoc')?.addEventListener('change', () => {
                                searchQuestions(panel.querySelector('#qSearchInput')?.value || '');
                            });
                            editors = {};
                            bindHomeworkSelectionUI(panel);
                            bindHomeworkScoreInputs();
                            syncHomeworkModeUI();
                        },
                        onEditContent: function (item, subjectIdx, sessionIdx, itemIdx, container) {
                            editContent(item, subjectIdx, sessionIdx, itemIdx, container);
                        },
                        getStandaloneExams: function () { return standaloneExams; },
                        getProgramSurveys: function () { return programSurveys; },
                        onAttachSubject: function (sel) { addSubjectFromSelect(sel); },
                        onCreateSubject: function (data, button) { createSubjectInline(button); },
                        onAttachStandaloneExam: function (sel) { attachProgramStandaloneExamFromSelect(sel); },
                        onAttachProgramSurvey: function (sel) { attachProgramLevelSurveyFromSelect(sel); },
                        onOpenExamConfigModal: function (context) { openExamConfigModal(context); },
                        onRemoveStandaloneExam: function (idx) { removeProgramStandaloneExam(idx); },
                        onRemoveProgramSurvey: function (idx) { removeProgramLevelSurvey(idx); },
                        onRemoveSubject: function (idx) { removeSubject(idx); },
                        onNotify: function (message, type) { showWzNotice(message, type); },
                        onValidationNotice: function (title, message) { showStep2Notice(title, message); },
                    }
                });
            }

            let maInput = document.getElementById('maChuongTrinh');
            const maReqMsgOnLoad = document.getElementById('maReqMsg');

            if (maInput && isProgramCodeLocked(maInput) && maReqMsgOnLoad) {
                maReqMsgOnLoad.style.display = 'none';
            }

            if (maInput && !maInput.hasAttribute('readonly')) {
                maInput.addEventListener('input', function() {
                    isMaValid = true;
                    const errDiv = document.getElementById('maError');

                    if (errDiv) errDiv.style.display = 'none';

                    maInput.style.borderColor = '#e2e8f0';
                    maInput.style.backgroundColor = '';
                });

                maInput.addEventListener('blur', function() {
                    let val = this.value.trim();

                    if (!val) {
                        isMaValid = true;
                        document.getElementById('maError').style.display = 'none';

                        return;
                    }

                    fetch('/admincp/center/chuong-trinh/check-ma', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            ma: val
                        })
                    }).then(r => r.json()).then(data => {
                        if (data.exists) {
                            isMaValid = false;
                            document.getElementById('maError').style.display = 'block';
                            maInput.style.borderColor = '#ef4444';
                            maInput.style.backgroundColor = '#fef2f2';
                        } else {
                            isMaValid = true;
                            document.getElementById('maError').style.display = 'none';

                            if (document.activeElement === maInput) {
                                maInput.style.borderColor = '#10b981';
                            }
                        }
                    }).catch(function() {
                        isMaValid = true;
                    });
                });
            }

            document.getElementById('programForm').addEventListener('submit', function(e) {
                if (!validateStep1()) {
                    e.preventDefault();
                }
            });
        });

        function showWzNotice(msg, type) {
            type = type || 'warning';

            if (typeof toastr !== 'undefined') {
                if (type === 'danger' || type === 'error') {
                    toastr.error(msg);
                } else if (type === 'success') {
                    toastr.success(msg);
                } else {
                    toastr.warning(msg);
                }
            }

            let toast = document.getElementById('wzToastNotice');

            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'wzToastNotice';
                toast.style.cssText = 'position:fixed;top:24px;right:24px;z-index:999999;padding:14px 22px;border-radius:12px;font-size:13.5px;font-weight:700;box-shadow:0 10px 30px rgba(15,23,42,0.18);transition:all 0.3s cubic-bezier(0.4, 0, 0.2, 1);display:flex;align-items:center;pointer-events:none;';
                document.body.appendChild(toast);
            }

            const bgColor = (type === 'danger' || type === 'error') ? '#fef2f2' : (type === 'success' ? '#f0fdf4' : '#fffbe6');
            const borderColor = (type === 'danger' || type === 'error') ? '#fca5a5' : (type === 'success' ? '#86efac' : '#ffe58f');
            const textColor = (type === 'danger' || type === 'error') ? '#991b1b' : (type === 'success' ? '#166534' : '#873800');
            toast.style.background = bgColor;
            toast.style.border = '1.5px solid ' + borderColor;
            toast.style.color = textColor;
            toast.innerHTML = '<span>' + (typeof escapeHtml === 'function' ? escapeHtml(msg) : msg) + '</span>';
            toast.style.display = 'flex';
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';

            clearTimeout(window.wzToastTimer);
            window.wzToastTimer = setTimeout(function() {
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-12px)';
                    setTimeout(function() { toast.style.display = 'none'; }, 300);
                }
            }, 4000);
        }

        function showWzConfirm(title, msg, onConfirm, okText) {
            let modal = document.getElementById('customWzConfirmModal');

            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'customWzConfirmModal';
                modal.style.cssText = 'position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.65);backdrop-filter:blur(6px);z-index:999999;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s ease;';
                modal.innerHTML = `
                    <div style="background:#ffffff;border-radius:18px;max-width:420px;width:90%;padding:24px;box-shadow:0 20px 40px rgba(0,0,0,0.25);transform:scale(0.92);transition:transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);" id="customWzConfirmCard">
                        <div style="display:flex;align-items:center;gap:14px;margin-bottom:14px">
                            <div style="width:42px;height:42px;border-radius:12px;background:#fef2f2;color:#ef4444;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:bold;flex-shrink:0">⚠️</div>
                            <h5 style="margin:0;font-weight:700;color:#0f172a;font-size:16px;line-height:1.3" id="wzConfirmTitle">Xác nhận</h5>
                        </div>
                        <p style="color:#475569;font-size:13.5px;line-height:1.5;margin:0 0 20px 0" id="wzConfirmMsg"></p>
                        <div style="display:flex;justify-content:flex-end;gap:10px">
                            <button type="button" id="wzConfirmCancelBtn" style="padding:9px 16px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#475569;font-weight:600;font-size:13px;cursor:pointer;transition:all 0.2s">Hủy bỏ</button>
                            <button type="button" id="wzConfirmOkBtn" style="padding:9px 16px;border-radius:10px;border:none;background:#ef4444;color:#ffffff;font-weight:600;font-size:13px;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,0.3);transition:all 0.2s">Xác nhận</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
            }

            document.getElementById('wzConfirmTitle').textContent = title || 'Xác nhận';
            document.getElementById('wzConfirmMsg').textContent = msg || '';

            const okBtn = document.getElementById('wzConfirmOkBtn');

            if (okBtn) {
                okBtn.textContent = okText || 'Đồng ý';
            }

            modal.style.display = 'flex';
            setTimeout(function() {
                modal.style.opacity = '1';
                const card = document.getElementById('customWzConfirmCard');

                if (card) card.style.transform = 'scale(1)';
            }, 10);

            const closeBtn = document.getElementById('wzConfirmCancelBtn');

            closeBtn.onclick = function() {
                modal.style.opacity = '0';
                const card = document.getElementById('customWzConfirmCard');

                if (card) card.style.transform = 'scale(0.92)';

                setTimeout(function() { modal.style.display = 'none'; }, 200);
            };

            okBtn.onclick = function() {
                modal.style.opacity = '0';
                const card = document.getElementById('customWzConfirmCard');

                if (card) card.style.transform = 'scale(0.92)';

                setTimeout(function() {
                    modal.style.display = 'none';

                    if (typeof onConfirm === 'function') onConfirm();
                }, 200);
            };
        }

        function showStep2DeleteConfirm(title, message, confirmText, onConfirm) {
            const modal = document.getElementById('programWizardDeleteModal');
            const titleEl = document.getElementById('programWizardDeleteModalTitleText');
            const messageEl = document.getElementById('programWizardDeleteModalMessage');
            const cancelBtn = document.getElementById('programWizardDeleteModalCancel');
            const confirmBtn = document.getElementById('programWizardDeleteModalConfirm');

            if (!modal || !titleEl || !messageEl || !cancelBtn || !confirmBtn) {
                showWzConfirm(title, message, onConfirm, confirmText);

                return;
            }

            const close = function() {
                modal.classList.remove('is-visible');
                modal.setAttribute('aria-hidden', 'true');
            };

            titleEl.textContent = title;
            messageEl.textContent = message;
            confirmBtn.textContent = confirmText;
            modal.classList.add('is-visible');
            modal.setAttribute('aria-hidden', 'false');

            cancelBtn.onclick = close;
            confirmBtn.onclick = function() {
                close();
                onConfirm();
            };
            modal.onclick = function(event) {
                if (event.target === modal) {
                    close();
                }
            };
        }

        function showStep2Notice(title, message, type = 'info') {
            const modal = document.getElementById('programWizardNoticeModal');
            const titleEl = document.getElementById('programWizardNoticeModalTitleText');
            const messageEl = document.getElementById('programWizardNoticeModalMessage');
            const confirmBtn = document.getElementById('programWizardNoticeModalConfirm');
            const iconSpan = modal?.querySelector('.center-confirm-icon');
            const iconI = iconSpan?.querySelector('i');

            if (!modal || !titleEl || !messageEl || !confirmBtn) {
                return;
            }

            if (iconSpan && iconI) {
                if (type === 'success') {
                    iconSpan.className = 'center-confirm-icon success';
                    iconI.className = 'fa fa-check-circle';
                    
                    if (confirmBtn) confirmBtn.className = 'center-confirm-button center-confirm-button-primary success';
                } else if (type === 'danger' || type === 'error') {
                    iconSpan.className = 'center-confirm-icon danger';
                    iconI.className = 'fa fa-exclamation-triangle';
                    
                    if (confirmBtn) confirmBtn.className = 'center-confirm-button center-confirm-button-primary danger';
                } else {
                    iconSpan.className = 'center-confirm-icon';
                    iconI.className = 'fa fa-info-circle';
                    
                    if (confirmBtn) confirmBtn.className = 'center-confirm-button center-confirm-button-primary';
                }
            }

            const close = function() {
                modal.classList.remove('is-visible');
                modal.setAttribute('aria-hidden', 'true');
            };

            titleEl.textContent = title || 'Thông báo';
            messageEl.textContent = message || '';
            modal.classList.add('is-visible');
            modal.setAttribute('aria-hidden', 'false');
            confirmBtn.onclick = close;
            modal.onclick = function(event) {
                if (event.target === modal) {
                    close();
                }
            };
        }

        function checkStep1Validity() {
            const maInput = document.getElementById('maChuongTrinh');
            const tenInput = document.getElementById('fTen');

            const isMaLocked = isProgramCodeLocked(maInput);
            const isMaOk = isMaLocked || (maInput && maInput.value.trim() !== '' && isMaValid);
            const isTenOk = tenInput && tenInput.value.trim() !== '' && tenInput.value.trim().length <= 100;

            const ptPreviewEl = document.getElementById('ptPreview');
            const hasExistingThumbnail = ptPreviewEl && ptPreviewEl.getAttribute('src') && ptPreviewEl.getAttribute('src').trim() !== '';
            const ptInput = document.getElementById('ptInput');
            const hasSelectedThumbnail = ptInput && ptInput.files && ptInput.files.length > 0;
            const isThumbOk = hasExistingThumbnail || hasSelectedThumbnail;

            return {
                isMaOk: !!isMaOk,
                isTenOk: !!isTenOk,
                isThumbOk: !!isThumbOk,
                isValid: !!(isMaOk && isTenOk && isThumbOk)
            };
        }

        function updateStep1NextButtonState() {
            const btn = document.getElementById('btnStep1Next');

            if (!btn) return;

            btn.disabled = false;
            btn.style.opacity = '1';
            btn.style.cursor = 'pointer';
            btn.style.background = '';
            btn.style.borderColor = '';
            btn.style.color = '';
            btn.title = 'Bấm để chuyển sang Bước 2: Xây dựng nội dung';
        }

        function highlightAndFocusInput(inputEl, msgEl) {
            if (!inputEl) return;

            if (inputEl.style) {
                inputEl.style.borderColor = '#ef4444';
            }

            if (msgEl) {
                msgEl.style.display = 'block';
            }

            setTimeout(function() {
                try {
                    inputEl.focus();
                    inputEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } catch(e) {}
            }, 50);
        }

        function isProgramCodeLocked(maInput) {
            return !!(maInput && (
                maInput.hasAttribute('readonly')
                || maInput.disabled
                || document.querySelector('input[name="_edit_mode"]')
            ));
        }

        function validateStep1(requireThumbnail = true) {
            const maInput = document.getElementById('maChuongTrinh');
            const tenInput = document.getElementById('fTen');
            const maReqMsg = document.getElementById('maReqMsg');
            const maErrDiv = document.getElementById('maError');
            const tenReqMsg = document.getElementById('tenReqMsg');
            const tenLengthMsg = document.getElementById('tenLengthMsg');
            const ptReqMsg = document.getElementById('ptReqMsg');

            if (maInput) maInput.style.borderColor = '#dbe3ee';
            
            if (tenInput) tenInput.style.borderColor = '#dbe3ee';
            
            if (maReqMsg) maReqMsg.style.display = 'none';
            
            if (tenReqMsg) tenReqMsg.style.display = 'none';

            if (tenLengthMsg) tenLengthMsg.style.display = 'none';

            if (maInput && !isProgramCodeLocked(maInput)) {
                const maVal = maInput.value.trim();

                if (maVal === '') {
                    if (maErrDiv) maErrDiv.style.display = 'none';
                    
                    highlightAndFocusInput(maInput, maReqMsg);
                    
                    return false;
                }

                const isMaErrorVisible = maErrDiv && maErrDiv.style.display !== 'none';

                if (isMaErrorVisible) {
                    highlightAndFocusInput(maInput, maErrDiv);
                    
                    return false;
                }
            }

            if (tenInput && tenInput.value.trim() === '') {
                highlightAndFocusInput(tenInput, tenReqMsg);
                
                return false;
            }

            if (tenInput && tenInput.value.trim().length > 100) {
                highlightAndFocusInput(tenInput, tenLengthMsg);

                return false;
            }

            const ptPreviewEl = document.getElementById('ptPreview');
            const hasExistingThumbnail = ptPreviewEl && ptPreviewEl.getAttribute('src') && ptPreviewEl.getAttribute('src').trim() !== '' && !ptPreviewEl.getAttribute('src').includes('placeholder');
            const ptInput = document.getElementById('ptInput');
            const hasSelectedThumbnail = ptInput && ptInput.files && ptInput.files.length > 0;

            if (requireThumbnail && !hasExistingThumbnail && !hasSelectedThumbnail) {
                if (ptReqMsg) ptReqMsg.style.display = 'block';

                const ptUploadLabel = document.querySelector('label[for="ptInput"]') || (ptInput ? ptInput.parentElement : null);

                if (ptUploadLabel) {
                    ptUploadLabel.style.border = '2px solid #ef4444';
                    ptUploadLabel.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.25)';
                    setTimeout(function() {
                        ptUploadLabel.style.border = '';
                        ptUploadLabel.style.boxShadow = '';
                    }, 3500);
                }

                if (document.activeElement && typeof document.activeElement.blur === 'function') {
                    try { document.activeElement.blur(); } catch(e) {}
                }

                const ptCard = document.getElementById('ptReqMsg') || ptInput || ptUploadLabel;

                if (ptCard) {
                    try { ptCard.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch(e) {}
                }

                return false;
            }

            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                try { document.activeElement.blur(); } catch(e) {}
            }

            return true;
        }

        function goStep(n) {
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                try { document.activeElement.blur(); } catch(e) {}
            }

            const activePanel = document.querySelector('.wz-panel.active');
            const currentStep = activePanel ? parseInt(activePanel.id.replace('step', '')) : 1;

            if (currentStep === 1 && n > 1) {
                if (!validateStep1()) {
                    return;
                }
            }

            document.querySelectorAll('.wz-panel').forEach(function(p) {
                p.classList.remove('active');
            });

            document.getElementById('step' + n).classList.add('active');

            document.querySelectorAll('.wz-step').forEach(function(s, i) {
                s.classList.remove('active', 'done');

                if (i + 1 < n) s.classList.add('done');

                if (i + 1 === n) s.classList.add('active');

                const numEl = s.querySelector('.num');

                if (numEl) {
                    numEl.textContent = i + 1 < n ? '✓' : (i + 1);
                }
            });

            document.querySelectorAll('.wz-line').forEach(function(l, i) {
                l.classList.toggle('done', i < n - 1);
            });

            if (n === 3) {
                renderCertConditions();
                if (typeof renderSelectedCertTemplatePreview === 'function') {
                    setTimeout(renderSelectedCertTemplatePreview, 60);
                }
            }

            if (n === 4) updateSummary();

            saveWizardDraft();

            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                try { document.activeElement.blur(); } catch(e) {}
            }

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function updateSummary() {
            renderSummaryCard();
        }

        function escapeHtml(str) {
            if (!str) return '';

            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function getProgramFormData() {
            const nameEl = document.getElementById('fTen');
            const maEl = document.getElementById('maChuongTrinh') || document.getElementById('fMa');
            const categoryEl = document.querySelector('[name="category_id"]');
            const teacherEl = document.querySelector('[name="tac_gia"]') || document.getElementById('fTacGia');
            const statusEl = document.querySelector('[name="trang_thai"]');

            const soBuoiHocEl = document.querySelector('[name="so_buoi_hoc"]') || document.getElementById('fSoBuoiHoc');
            const tagsEl = document.querySelector('[name="tags"]');
            const quyDinhEl = document.querySelector('[name="quy_dinh_dang_ky"]') || document.getElementById('fQuyDinhDangKy');
            const dieuKienTotNghiepEl = document.querySelector('[name="dieu_kien_tot_nghiep"]') || document.getElementById('fDieuKienTotNghiep');
            const motaEl = document.querySelector('[name="mota"]') || document.getElementById('fMota');
            const mucTieuEl = document.querySelector('[name="muc_tieu"]') || document.getElementById('fMucTieu');
            const diemManhEl = document.querySelector('[name="diem_manh"]') || document.getElementById('fDiemManh');

            const progName = nameEl ? nameEl.value.trim() || 'Chưa đặt tên' : '—';
            const progMa = maEl ? maEl.value.trim() || '—' : '—';

            const categoryName = categoryEl && categoryEl.selectedIndex >= 0 && categoryEl.options[categoryEl.selectedIndex] ? categoryEl.options[categoryEl.selectedIndex].text.replace(/^[-\s]+/, '').trim() : 'Không phân loại';
            const teacherName = teacherEl ? teacherEl.value.trim() || 'Chưa chỉ định' : 'Chưa chỉ định';
            const statusVal = statusEl ? statusEl.value : 'draft';

            const soBuoiHoc = soBuoiHocEl ? soBuoiHocEl.value || '0' : '0';
            const tagsText = tagsEl ? tagsEl.value.trim() : '';
            const quyDinhText = quyDinhEl ? quyDinhEl.value.trim() : '';
            const dieuKienNote = dieuKienTotNghiepEl ? dieuKienTotNghiepEl.value.trim() : '';
            const completionSummary = window.ProgramCompletionConfig?.summary() || '';
            const dieuKienText = [completionSummary, dieuKienNote].filter(Boolean).join('\n');
            const motaText = motaEl ? motaEl.value.trim() : '';
            const mucTieuText = mucTieuEl ? mucTieuEl.value.trim() : '';
            const diemManhText = diemManhEl ? diemManhEl.value.trim() : '';

            const ptPreviewEl = document.getElementById('ptPreview');
            const thumbnailSrc = (ptPreviewEl && ptPreviewEl.style.display !== 'none' && ptPreviewEl.getAttribute('src')) ? ptPreviewEl.getAttribute('src') : '';

            let totalLessons = 0;
            let totalItems = 0;
            let learningContentCount = 0;
            let homeworkCount = 0;
            let embeddedExamCount = 0;
            const subjectDetails = [];

            if (typeof subjects !== 'undefined' && Array.isArray(subjects)) {
                subjects.forEach(function(s) {
                    let sLessonCount = 0;
                    let sItemCount = 0;
                    let sLearningContentCount = 0;
                    let sHomeworkCount = 0;
                    let sExamCount = 0;
                    const lessonsList = [];

                    if (Array.isArray(s.lessons)) {
                        s.lessons.forEach(function(l, lIdx) {
                            const lessonItems = Array.isArray(l.comps)
                                ? l.comps
                                : (Array.isArray(l.items) ? l.items : []);

                            sLessonCount++;
                            totalLessons++;
                            sItemCount += lessonItems.length;
                            totalItems += lessonItems.length;

                            lessonItems.forEach(function(item) {
                                const itemType = String(item && item.type ? item.type : '').toLowerCase();

                                if (itemType === 'hw' || itemType === 'homework') {
                                    homeworkCount++;
                                    sHomeworkCount++;
                                } else if (itemType === 'exam' || itemType === 'center_exam') {
                                    embeddedExamCount++;
                                    sExamCount++;
                                } else {
                                    learningContentCount++;
                                    sLearningContentCount++;
                                }
                            });

                            lessonsList.push({
                                index: lIdx + 1,
                                title: l.title || ('Bài học ' + (lIdx + 1)),
                                items: lessonItems
                            });
                        });
                    }

                    const attachedDocs = [];
                    
                    if (Array.isArray(s.giao_trinh_uploads)) {
                        s.giao_trinh_uploads.forEach(function(f) {
                            const fname = typeof f === 'string' ? f : (f && f.name ? f.name : '');
                            
                            if (fname) attachedDocs.push(fname);
                        });
                    }

                    if (Array.isArray(s.giao_trinh_add_lib)) {
                        s.giao_trinh_add_lib.forEach(function(lib) {
                            const lname = typeof lib === 'string' ? lib : (lib && lib.name ? lib.name : '');
                            
                            if (lname) attachedDocs.push(lname);
                        });
                    }

                    if (s.name) {
                        subjectDetails.push({
                            name: s.name,
                            code: s.ma || '',
                            lessonsCount: sLessonCount,
                            itemsCount: sItemCount,
                            learningContentCount: sLearningContentCount,
                            homeworkCount: sHomeworkCount,
                            examCount: sExamCount,
                            lessons: lessonsList,
                            docs: attachedDocs
                        });
                    }
                });
            }

            const standaloneList = (typeof standaloneExams !== 'undefined' && Array.isArray(standaloneExams)) ? standaloneExams : [];
            const standaloneCount = standaloneList.length;
            const examCount = embeddedExamCount + standaloneCount;

            const surveyList = (typeof programSurveys !== 'undefined' && Array.isArray(programSurveys)) ? programSurveys : [];
            const surveyCount = surveyList.length;

            const certNameEl = document.querySelector('[name="cert_name"]');
            const certDescEl = document.querySelector('[name="cert_desc"]');
            const certTemplateEl = document.getElementById('certTemplateSelect');

            const certName = certNameEl ? certNameEl.value.trim() : '';
            const certDesc = certDescEl ? certDescEl.value.trim() : '';
            const certTemplateSelected = Boolean(certTemplateEl && certTemplateEl.value);
            let certTemplateName = 'Chưa chọn phôi';

            if (certTemplateEl && certTemplateEl.selectedIndex >= 0 && certTemplateEl.options[certTemplateEl.selectedIndex]) {
                const optText = certTemplateEl.options[certTemplateEl.selectedIndex].text;

                if (optText && !optText.includes('Chọn phôi')) {
                    certTemplateName = optText;
                }
            }

            const certConds = [];
            document.querySelectorAll('#certConditionsContainer input[type="checkbox"]:checked').forEach(function(cb) {
                const label = cb.closest('label') || cb.parentElement;

                if (label) certConds.push(label.textContent.trim());
            });

            return {
                progName: progName,
                progMa: progMa,
                categoryName: categoryName,
                teacherName: teacherName,
                statusVal: statusVal,
                soBuoiHoc: soBuoiHoc,
                tagsText: tagsText,
                quyDinhText: quyDinhText,
                dieuKienText: dieuKienText,
                motaText: motaText,
                mucTieuText: mucTieuText,
                diemManhText: diemManhText,
                thumbnailSrc: thumbnailSrc,
                totalLessons: totalLessons,
                totalItems: totalItems,
                learningContentCount: learningContentCount,
                homeworkCount: homeworkCount,
                examCount: examCount,
                subjectDetails: subjectDetails,
                standaloneList: standaloneList,
                standaloneCount: standaloneCount,
                surveyList: surveyList,
                surveyCount: surveyCount,
                certName: certName,
                certDesc: certDesc,
                certTemplateName: certTemplateName,
                certTemplateSelected: certTemplateSelected,
                certConds: certConds
            };
        }

        function renderSummaryTextItem(label, value, isWide = false) {
            return `
                <div class="summary-detail-item${isWide ? ' is-wide' : ''}">
                    <span class="summary-detail-label">${escapeHtml(label)}</span>
                    <div class="summary-detail-value${value ? '' : ' is-empty'}">${value ? escapeHtml(value) : 'Chưa cung cấp'}</div>
                </div>
            `;
        }

        function renderSummaryEmptyState(icon, title, description) {
            return `
                <div class="summary-empty-state">
                    <i class="fa ${escapeHtml(icon)}" aria-hidden="true"></i>
                    <strong>${escapeHtml(title)}</strong>
                    <span>${escapeHtml(description)}</span>
                </div>
            `;
        }

        function renderSummarySectionHeader(icon, title, description, step) {
            return `
                <div class="summary-review-header">
                    <div class="summary-review-heading">
                        <span class="summary-review-icon"><i class="fa ${escapeHtml(icon)}" aria-hidden="true"></i></span>
                        <div>
                            <h5>${escapeHtml(title)}</h5>
                            <p>${escapeHtml(description)}</p>
                        </div>
                    </div>
                    <button type="button" class="wz-btn-edit-quick" onclick="goStep(${step})">
                        <i class="fa fa-pencil" aria-hidden="true"></i> Chỉnh sửa
                    </button>
                </div>
            `;
        }

        function getSummaryContentLabel(item) {
            const labels = {
                audio: 'Audio',
                center_exam: 'Bài thi',
                dialogue: 'Mẫu hội thoại',
                doc: 'Tài liệu',
                drive: 'Google Drive',
                exam: 'Bài thi',
                flashcard: 'Flashcard',
                homework: 'BTVN',
                homework_template: 'Mẫu BTVN',
                hw: 'BTVN',
                pdf: 'PDF',
                ppt: 'Slide',
                scorm: 'SCORM',
                speaking_prompt: 'Luyện nói',
                video: 'Video',
                vocabulary: 'Từ vựng',
                xapi: 'xAPI',
                youtube: 'YouTube'
            };
            const type = String(item && item.type ? item.type : '').toLowerCase();

            return item && item.name ? item.name : (labels[type] || 'Nội dung');
        }

        function renderSummaryCard() {
            const container = document.getElementById('summaryCardContainer');

            if (!container) return;

            const d = getProgramFormData();
            const generalMissing = [];
            const certificateMissing = [];
            const certificateConfigured = Boolean(d.certName || d.certDesc || d.certTemplateSelected || d.certConds.length > 0);

            if (!d.motaText) generalMissing.push('mô tả chương trình');
            if (!d.mucTieuText) generalMissing.push('mục tiêu khóa học');
            if (!d.diemManhText) generalMissing.push('điểm mạnh');
            if (!d.quyDinhText) generalMissing.push('quy định đăng ký');
            if (!d.dieuKienText) generalMissing.push('điều kiện tốt nghiệp');
            if (!d.certName) certificateMissing.push('tên chứng chỉ');
            if (!d.certTemplateSelected) certificateMissing.push('phôi chứng chỉ');
            if (d.certConds.length === 0) certificateMissing.push('môn học hoặc bài thi bắt buộc');

            const subjectHtml = d.subjectDetails.length > 0
                ? d.subjectDetails.map((subject, subjectIndex) => `
                    <div class="summary-subject-item">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;flex-wrap:wrap">
                            <div style="display:flex;align-items:flex-start;gap:8px;min-width:0;flex:1 1 240px">
                                <span style="width:24px;height:24px;border-radius:8px;background:var(--primary-color,#1E3A8A);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex:0 0 24px">${subjectIndex + 1}</span>
                                <div style="min-width:0">
                                    <div style="color:#0f172a;font-size:13.5px;font-weight:800;overflow-wrap:anywhere">${escapeHtml(subject.name)}</div>
                                    ${subject.code ? `<div style="color:#64748b;font-size:11.5px;margin-top:2px">Mã môn: ${escapeHtml(subject.code)}</div>` : ''}
                                </div>
                            </div>
                            <span class="summary-code-badge">${subject.lessonsCount} bài học · ${subject.learningContentCount} nội dung · ${subject.homeworkCount} BTVN · ${subject.examCount} bài thi</span>
                        </div>
                        ${subject.docs.length > 0 ? `
                            <div class="summary-chip-list">
                                ${subject.docs.map(doc => `<span class="summary-chip"><i class="fa fa-paperclip" aria-hidden="true"></i>${escapeHtml(doc)}</span>`).join('')}
                            </div>
                        ` : ''}
                        ${subject.lessons.length > 0 ? `
                            <div class="summary-lesson-list">
                                ${subject.lessons.map(lesson => `
                                    <div class="summary-lesson-row">
                                        <strong>Bài học ${lesson.index}${lesson.title === 'Bài học ' + lesson.index ? '' : ': ' + escapeHtml(lesson.title)}</strong>
                                        ${lesson.items.length > 0
                                            ? ` — ${lesson.items.map(item => escapeHtml(getSummaryContentLabel(item))).join(', ')}`
                                            : ' — Chưa có nội dung'}
                                    </div>
                                `).join('')}
                            </div>
                        ` : `
                            <div class="summary-missing-note">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                                <span>Môn học này chưa có bài học. Quay lại bước 2 để hoàn thiện lộ trình.</span>
                            </div>
                        `}
                    </div>
                `).join('')
                : renderSummaryEmptyState('fa-book', 'Chưa có môn học', 'Quay lại bước 2 để thêm môn học, bài học và nội dung cho chương trình.');

            const html = `
                <div class="summary-review-list">
                    <section class="summary-review-section">
                        ${renderSummarySectionHeader('fa-info-circle', 'Thông tin chung & quy chế', 'Thông tin nhận diện, mô tả và các chính sách của chương trình.', 1)}
                        <div class="summary-review-body">
                            <div class="summary-program-identity">
                                <div class="summary-program-thumb">
                                    ${d.thumbnailSrc
                                        ? `<img src="${escapeHtml(d.thumbnailSrc)}" alt="Ảnh đại diện chương trình">`
                                        : '<i class="fa fa-graduation-cap" aria-hidden="true"></i>'}
                                </div>
                                <div style="min-width:0;flex:1 1 auto">
                                    <div class="summary-program-title">${escapeHtml(d.progName)}</div>
                                    <div class="summary-program-meta">
                                        <span class="summary-code-badge"><i class="fa fa-tag" aria-hidden="true"></i>${escapeHtml(d.progMa)}</span>
                                        <span class="summary-status-badge ${d.statusVal === 'active' ? 'is-public' : 'is-private'}">
                                            <i class="fa ${d.statusVal === 'active' ? 'fa-globe' : 'fa-lock'}" aria-hidden="true"></i>
                                            ${d.statusVal === 'active' ? 'Công khai' : 'Cá nhân'}
                                        </span>
                                        <span><i class="fa fa-user" aria-hidden="true"></i>${escapeHtml(d.teacherName)}</span>
                                        <span><i class="fa fa-folder-open" aria-hidden="true"></i>${escapeHtml(d.categoryName)}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="summary-policy-grid is-single">
                                <div class="summary-policy-item"><strong>${escapeHtml(d.soBuoiHoc)}</strong><span>BUỔI THEO CẤU HÌNH</span></div>
                            </div>

                            <div class="summary-detail-grid">
                                ${renderSummaryTextItem('Mô tả chương trình', d.motaText, true)}
                                ${renderSummaryTextItem('Mục tiêu khóa học', d.mucTieuText)}
                                ${renderSummaryTextItem('Điểm mạnh', d.diemManhText)}
                                ${renderSummaryTextItem('Quy định đăng ký', d.quyDinhText)}
                                ${renderSummaryTextItem('Điều kiện tốt nghiệp', d.dieuKienText)}
                                ${renderSummaryTextItem('Tags', d.tagsText, true)}
                            </div>
                            ${generalMissing.length > 0 ? `
                                <div class="summary-missing-note">
                                    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                    <span>Còn thiếu ${escapeHtml(generalMissing.join(', '))}. Chọn “Chỉnh sửa” để bổ sung tại bước 1.</span>
                                </div>
                            ` : ''}
                        </div>
                    </section>

                    <section class="summary-review-section">
                        ${renderSummarySectionHeader('fa-sitemap', 'Cấu trúc nội dung chương trình', 'Số liệu được tính từ các môn học và nội dung thực tế đã thêm ở bước 2.', 2)}
                        <div class="summary-review-body">
                            <div class="summary-metric-grid">
                                <div class="summary-metric-item is-primary"><strong>${d.subjectDetails.length}</strong><span>MÔN HỌC</span></div>
                                <div class="summary-metric-item"><strong>${d.totalLessons}</strong><span>BUỔI HỌC</span></div>
                                <div class="summary-metric-item"><strong>${d.learningContentCount}</strong><span>NỘI DUNG HỌC</span></div>
                                <div class="summary-metric-item"><strong>${d.homeworkCount}</strong><span>BTVN</span></div>
                                <div class="summary-metric-item"><strong>${d.examCount}</strong><span>BÀI THI</span></div>
                                <div class="summary-metric-item"><strong>${d.surveyCount}</strong><span>KHẢO SÁT</span></div>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:10px">
                                ${subjectHtml}
                            </div>

                            ${d.standaloneList.length > 0 ? `
                                <div class="summary-section-subtitle">Bài thi cấp chương trình</div>
                                <div class="summary-chip-list">
                                    ${d.standaloneList.map(exam => `<span class="summary-chip"><i class="fa fa-file-text-o" aria-hidden="true"></i>${escapeHtml(exam.name || 'Bài thi')}</span>`).join('')}
                                </div>
                            ` : ''}

                            ${d.surveyList.length > 0 ? `
                                <div class="summary-section-subtitle">Khảo sát cấp chương trình</div>
                                <div class="summary-chip-list">
                                    ${d.surveyList.map(survey => `<span class="summary-chip"><i class="fa fa-list-alt" aria-hidden="true"></i>${escapeHtml(survey.name || 'Mẫu khảo sát')}</span>`).join('')}
                                </div>
                            ` : ''}
                        </div>
                    </section>

                    <section class="summary-review-section">
                        ${renderSummarySectionHeader('fa-certificate', 'Chứng chỉ & điều kiện tốt nghiệp', 'Kiểm tra thông tin chứng chỉ và các điều kiện bắt buộc trước khi lưu.', 3)}
                        <div class="summary-review-body">
                            ${certificateConfigured ? `
                                <div class="summary-detail-grid">
                                    ${renderSummaryTextItem('Loại chứng chỉ', 'Chứng chỉ hoàn thành chương trình')}
                                    ${renderSummaryTextItem('Trạng thái thiết lập', certificateMissing.length === 0 ? 'Đã hoàn tất' : 'Chưa hoàn tất')}
                                    ${renderSummaryTextItem('Tên chứng chỉ', d.certName)}
                                    ${renderSummaryTextItem('Phôi chứng chỉ', d.certTemplateSelected ? d.certTemplateName : '')}
                                    ${renderSummaryTextItem('Mô tả chứng chỉ', d.certDesc, true)}
                                    ${renderSummaryTextItem('Điều kiện tốt nghiệp', d.dieuKienText, true)}
                                </div>

                                ${d.certConds.length > 0 ? `
                                    <div class="summary-section-subtitle">Môn học / bài thi bắt buộc</div>
                                    <div class="summary-chip-list">
                                        ${d.certConds.map(condition => `<span class="summary-chip"><i class="fa fa-check-circle" aria-hidden="true"></i>${escapeHtml(condition)}</span>`).join('')}
                                    </div>
                                ` : renderSummaryEmptyState('fa-check-square-o', 'Chưa chọn điều kiện cấp chứng chỉ', 'Quay lại bước 3 để chọn môn học hoặc bài thi bắt buộc.')}

                                ${certificateMissing.length > 0 ? `
                                    <div class="summary-missing-note">
                                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                        <span>Cấu hình chứng chỉ còn thiếu ${escapeHtml(certificateMissing.join(', '))}. Chọn “Chỉnh sửa” để hoàn thiện tại bước 3.</span>
                                    </div>
                                ` : ''}
                            ` : renderSummaryEmptyState('fa-certificate', 'Chưa thiết lập chứng chỉ', 'Chương trình hiện chưa cấu hình cấp chứng chỉ. Chọn “Chỉnh sửa” nếu muốn bổ sung tại bước 3.')}
                        </div>
                    </section>
                </div>
            `;

            container.innerHTML = html;
        }

        function renderProgramPreviewModal() {
            const body = document.getElementById('programPreviewModalBody');

            if (!body) return;

            const d = getProgramFormData();

            let html = `
                <div class="program-preview-wrap" style="display:flex;flex-direction:column;gap:18px">
                    <div class="summary-hero-banner preview-hero-banner" style="background:linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);color:#ffffff;box-shadow:0 8px 24px rgba(var(--primary-rgb, 30, 58, 138),0.2);position:relative;overflow:hidden">
                        <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;background:rgba(255,255,255,0.06);border-radius:50%;pointer-events:none"></div>
                        
                        <div class="summary-hero-header">
                            <div class="summary-hero-badge-title">
                                <span>✨ XEM TRƯỚC</span>
                            </div>
                            <div class="summary-hero-badge-status">
                                <span class="summary-status-pill">
                                    ${d.statusVal === 'publish' ? '🟢 Xuất bản' : '🟡 Bản nháp'}
                                </span>
                            </div>
                        </div>

                        <div class="summary-hero-main">
                            ${d.thumbnailSrc ? `
                                <div class="summary-hero-thumb">
                                    <img src="${escapeHtml(d.thumbnailSrc)}" alt="Ảnh chương trình">
                                </div>
                            ` : `
                                <div class="summary-hero-thumb summary-hero-thumb-empty">
                                    🎓
                                </div>
                            `}
                            <div class="summary-hero-info">
                                <div class="summary-hero-title-row">
                                    <span class="summary-hero-title">${escapeHtml(d.progName)}</span>
                                    <span class="summary-hero-code">Mã: ${escapeHtml(d.progMa)}</span>
                                </div>
                                <div class="summary-hero-meta">
                                    <span><i class="fa fa-user"></i> ${escapeHtml(d.teacherName)}</span>
                                    <span><i class="fa fa-folder-open"></i> ${escapeHtml(d.categoryName)}</span>
                                </div>
                            </div>
                        </div>

                        <div class="preview-hero-chips" style="display:flex;gap:6px;flex-wrap:wrap;padding-top:12px;border-top:1px solid rgba(255,255,255,0.15)">
                            <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                📚 <strong>${d.subjectDetails.length}</strong> môn học
                            </span>
                            <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                🕒 <strong>${d.totalLessons}</strong> bài học (${d.soBuoiHoc} buổi học cấu hình)
                            </span>
                            <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                📁 <strong>${d.totalItems}</strong> nội dung
                            </span>
                            ${d.standaloneCount > 0 ? `
                                <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                    📝 <strong>${d.standaloneCount}</strong> bài thi CT
                                </span>
                            ` : ''}
                            ${d.surveyCount > 0 ? `
                                <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                    📋 <strong>${d.surveyCount}</strong> khảo sát
                                </span>
                            ` : ''}
                            <span style="background:rgba(255,255,255,0.12);padding:4px 10px;border-radius:8px;font-size:11.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px">
                                🏆 <strong>${d.certName ? 'Cấp chứng chỉ' : 'Không chứng chỉ'}</strong>
                            </span>
                        </div>
                    </div>

                    <div class="preview-dashboard-grid">
                        <div style="display:flex;flex-direction:column;gap:16px;min-width:0">
                            <div class="preview-card">
                                <div class="preview-card-header">
                                    <span style="font-size:15px">📚</span>
                                    <span>KHUNG CHƯƠNG TRÌNH & MÔN HỌC</span>
                                </div>

                                ${d.subjectDetails.length > 0 ? `
                                    <div style="display:flex;flex-direction:column;gap:10px">
                                        ${d.subjectDetails.map((s, idx) => `
                                            <div class="summary-subject-item" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px">
                                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;flex-wrap:wrap">
                                                    <div style="display:flex;align-items:center;gap:8px;font-weight:800;color:#0f172a;font-size:13.5px;min-width:0;flex:1 1 auto">
                                                        <span style="width:22px;height:22px;border-radius:50%;background:var(--primary-color,#1E3A8A);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0">${idx + 1}</span>
                                                        <span style="word-break:break-word;overflow-wrap:anywhere">${escapeHtml(s.name)}</span>
                                                        ${s.code ? `<span style="font-size:11px;background:#e2e8f0;padding:2px 8px;border-radius:6px;color:#475569;white-space:nowrap">${escapeHtml(s.code)}</span>` : ''}
                                                    </div>
                                                    <span style="font-size:11.5px;color:var(--primary-color,#1E3A8A);font-weight:700;background:rgba(var(--primary-rgb, 30, 58, 138), 0.06);padding:3px 8px;border-radius:6px;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.18);white-space:nowrap">
                                                        ${s.lessonsCount} buổi · ${s.itemsCount} nội dung
                                                    </span>
                                                </div>

                                                ${s.docs && s.docs.length > 0 ? `
                                                    <div style="font-size:11.5px;color:#64748b;margin-bottom:6px;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                                                        <span style="font-weight:700;color:#475569">📁 Tài liệu môn:</span>
                                                        ${s.docs.map(doc => `<span style="background:#ffffff;padding:2px 6px;border-radius:4px;border:1px solid #e2e8f0;word-break:break-word">${escapeHtml(doc)}</span>`).join('')}
                                                    </div>
                                                ` : ''}

                                                ${s.lessons && s.lessons.length > 0 ? `
                                                    <div style="display:flex;flex-direction:column;gap:4px;margin-top:6px;padding-left:10px;border-left:2px solid #e2e8f0">
                                                        ${s.lessons.map(les => `
                                                            <div style="font-size:12px;color:#334155;padding:3px 0;word-break:break-word;overflow-wrap:anywhere">
                                                                <strong style="color:#0f172a">Bài học ${les.index}</strong>${les.title === 'Bài học ' + les.index ? '' : ': ' + escapeHtml(les.title)}
                                                                ${les.items && les.items.length > 0 ? `
                                                                    <span style="color:#64748b">(${les.items.length} nội dung: ${les.items.map(it => escapeHtml(it.name || it.type)).join(', ')})</span>
                                                                ` : '<span style="color:#94a3b8;font-style:italic">(Chưa có nội dung)</span>'}
                                                            </div>
                                                        `).join('')}
                                                    </div>
                                                ` : ''}
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : '<div style="font-size:12px;color:#94a3b8;font-style:italic;padding:8px 0">Chưa thêm môn học nào</div>'}

                                ${d.standaloneList.length > 0 ? `
                                    <div style="margin-top:14px;background:rgba(var(--primary-rgb, 30, 58, 138), 0.04);padding:12px 14px;border-radius:12px;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.16)">
                                        <div style="font-size:12px;font-weight:800;color:var(--primary-dark,#172554);margin-bottom:8px">📝 Bài thi cấp Chương trình (${d.standaloneCount}):</div>
                                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                                            ${d.standaloneList.map(e => `<span style="background:#ffffff;color:var(--primary-color,#1E3A8A);padding:4px 10px;border-radius:6px;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.22);font-size:12px;font-weight:700">📄 ${escapeHtml(e.name || 'Bài thi')}</span>`).join('')}
                                        </div>
                                    </div>
                                ` : ''}

                                ${d.surveyList.length > 0 ? `
                                    <div style="margin-top:10px;background:#fffbeb;padding:12px 14px;border-radius:12px;border:1px solid #fef3c7">
                                        <div style="font-size:12px;font-weight:800;color:#b45309;margin-bottom:8px">📋 Mẫu khảo sát cấp Chương trình (${d.surveyCount}):</div>
                                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                                            ${d.surveyList.map(s => `<span style="background:#ffffff;color:#b45309;padding:4px 10px;border-radius:6px;border:1px solid #fde68a;font-size:12px;font-weight:700">📋 ${escapeHtml(s.name || 'Mẫu khảo sát')}</span>`).join('')}
                                        </div>
                                    </div>
                                ` : ''}
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:16px;min-width:0">
                            <div class="preview-card">
                                <div class="preview-card-header">
                                    <span style="font-size:15px">🏆</span>
                                    <span>CHỨNG CHỈ & ĐIỀU KIỆN TỐT NGHIỆP</span>
                                </div>

                                ${d.certName ? `
                                    <div style="font-size:15px;font-weight:800;color:#0f172a;margin-bottom:4px;word-break:break-word;overflow-wrap:anywhere">🎓 ${escapeHtml(d.certName)}</div>
                                    ${d.certDesc ? `<div style="font-size:12.5px;color:#64748b;margin-bottom:10px;line-height:1.4;word-break:break-word;overflow-wrap:anywhere">${escapeHtml(d.certDesc)}</div>` : ''}
                                    <div style="font-size:12px;color:var(--primary-dark,#172554);font-weight:700;background:rgba(var(--primary-rgb, 30, 58, 138), 0.06);padding:8px 12px;border-radius:8px;display:inline-block;margin-bottom:10px;border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.18)">
                                        📜 Phôi chứng chỉ: ${escapeHtml(d.certTemplateName)}
                                    </div>
                                ` : '<div style="font-size:12.5px;color:#94a3b8;font-style:italic;margin-bottom:8px">Chưa thiết lập chứng chỉ</div>'}

                                ${d.dieuKienText ? `
                                    <div style="font-size:12px;color:#0f172a;background:#f8fafc;padding:10px 12px;border-radius:10px;border-left:3px solid var(--primary-color,#1E3A8A);border-top:1px solid #e2e8f0;border-right:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;margin-bottom:10px;word-break:break-word;overflow-wrap:anywhere">
                                        🎯 <strong>Điều kiện tốt nghiệp:</strong> ${escapeHtml(d.dieuKienText)}
                                    </div>
                                ` : ''}

                                ${d.certConds.length > 0 ? `
                                    <div>
                                        <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:5px">✅ Môn / bài thi bắt buộc hoàn thành:</div>
                                        <div style="display:flex;flex-direction:column;gap:4px">
                                            ${d.certConds.map(cond => `<div style="font-size:12px;color:#1e293b;background:#f8fafc;padding:6px 10px;border-radius:6px;border:1px solid #e2e8f0;font-weight:500;word-break:break-word;overflow-wrap:anywhere">✓ ${escapeHtml(cond)}</div>`).join('')}
                                        </div>
                                    </div>
                                ` : ''}
                            </div>

                            ${(d.mucTieuText || d.motaText || d.quyDinhText) ? `
                                <div class="preview-card">
                                    <div class="preview-card-header">
                                        <span style="font-size:15px">🎯</span>
                                        <span>MỤC TIÊU & GIỚI THIỆU</span>
                                    </div>
                                    ${d.mucTieuText ? `
                                        <div style="margin-bottom:12px">
                                            <div style="font-size:11.5px;font-weight:700;color:var(--primary-color,#1E3A8A);margin-bottom:3px">🎯 Mục tiêu đào tạo:</div>
                                            <div style="font-size:12.5px;color:#334155;line-height:1.45;white-space:pre-line;background:#f8fafc;padding:8px 12px;border-radius:8px;border:1px solid #f1f5f9;word-break:break-word;overflow-wrap:anywhere">${escapeHtml(d.mucTieuText)}</div>
                                        </div>
                                    ` : ''}
                                    ${d.motaText ? `
                                        <div style="margin-bottom:12px">
                                            <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:3px">📝 Giới thiệu chương trình:</div>
                                            <div style="font-size:12.5px;color:#334155;line-height:1.45;white-space:pre-line;background:#f8fafc;padding:8px 12px;border-radius:8px;border:1px solid #f1f5f9;word-break:break-word;overflow-wrap:anywhere">${escapeHtml(d.motaText)}</div>
                                        </div>
                                    ` : ''}
                                    ${d.quyDinhText ? `
                                        <div>
                                            <div style="font-size:11.5px;font-weight:700;color:#b45309;margin-bottom:3px">📜 Quy định đăng ký:</div>
                                            <div style="font-size:12.5px;color:#451a03;line-height:1.45;background:#fffbeb;padding:8px 12px;border-radius:8px;border:1px solid #fef3c7;word-break:break-word;overflow-wrap:anywhere">${escapeHtml(d.quyDinhText)}</div>
                                        </div>
                                    ` : ''}
                                </div>
                            ` : ''}

                            <div class="preview-card">
                                <div class="preview-card-header">
                                    <span style="font-size:15px">⚙️</span>
                                    <span>QUY CHẾ & THỜI LƯỢNG</span>
                                </div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:12.5px;margin-bottom:10px">
                                    <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;border:1px solid #f1f5f9">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;display:block">Số buổi học:</span>
                                        <strong style="color:#0f172a">${d.soBuoiHoc} buổi</strong>
                                    </div>
                                    <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;border:1px solid #f1f5f9">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;display:block">Nghỉ tối đa:</span>
                                        <strong style="color:#0f172a">${d.soBuoiNghi} buổi</strong>
                                    </div>
                                </div>
                                <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;border:1px solid #f1f5f9;font-size:12.5px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center">
                                    <span style="color:#64748b;font-weight:600">Thời gian bảo lưu:</span>
                                    <strong style="color:var(--primary-color,#1E3A8A)">${d.soNgayBaoLuu} ngày</strong>
                                </div>
                                ${d.tagsText ? `
                                    <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;border:1px solid #f1f5f9;font-size:12.5px">
                                        <span style="color:#64748b;font-weight:600;display:block;margin-bottom:3px">Thẻ Tags:</span>
                                        <span style="color:#334155;font-weight:600;word-break:break-word;overflow-wrap:anywhere">${escapeHtml(d.tagsText)}</span>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;

            body.innerHTML = html;
        }

        function openProgramPreviewModal() {
            const modal = document.getElementById('programPreviewModal');

            if (!modal) return;

            renderProgramPreviewModal();

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeProgramPreviewModal() {
            const modal = document.getElementById('programPreviewModal');

            if (modal) {
                modal.style.display = 'none';
            }

            document.body.style.overflow = '';
        }

        function submitProgram(revisionAction = '{{ isset($editProgram) ? 'save_draft' : 'save_program' }}') {
            if (curriculumEditorInstance?.hasPendingCurriculumUploads()) {
                showWzNotice('Vui lòng chờ giải nén giáo trình xong trước khi lưu chương trình.', 'danger');
                return;
            }

            const revisionActionEl = document.getElementById('revisionAction');

            if (revisionActionEl) {
                revisionActionEl.value = revisionAction;
            }

            const isDraftSave = revisionAction === 'save_draft';

            if (!validateStep1(!isDraftSave)) {
                closeProgramPreviewModal();
                goStep(1);
                showWzNotice('Vui lòng kiểm tra lại các thông tin bắt buộc ở Bước 1!', 'danger');
                return;
            }

            const form = document.getElementById('programForm');

            if (form) {
                saveWizardDraft();
                isFormSubmitting = true;
                isWizardDirty = false;
                clearWizardDraft();
                form.submit();
            }
        }

        const WZ_DRAFT_KEY = 'vku_program_wizard_draft_' + (document.querySelector('input[name="_edit_mode"]') ? 'edit' : 'new');
        const WZ_DRAFT_SAVE_DELAY = 400;
        let isWizardDirty = false;
        let isFormSubmitting = false;
        let wizardDraftSaveTimer = null;

        function scheduleWizardDraftSave() {
            window.clearTimeout(wizardDraftSaveTimer);
            wizardDraftSaveTimer = window.setTimeout(saveWizardDraft, WZ_DRAFT_SAVE_DELAY);
        }

        function saveWizardDraft() {
            if (isFormSubmitting) return;

            window.clearTimeout(wizardDraftSaveTimer);
            wizardDraftSaveTimer = null;

            try {
                const formDataObj = {};
                const activePanel = document.querySelector('.wz-panel.active');
                const activeStepNum = activePanel ? parseInt(activePanel.id.replace('step', '')) : 1;

                if (typeof jQuery !== 'undefined') {
                    $('#programForm').serializeArray().forEach(function(item) {
                        if (
                            item.name
                            && item.name !== '_token'
                            && item.name !== 'thumbnail'
                            && item.name !== 'editor_state_json'
                        ) {
                            formDataObj[item.name] = item.value;
                        }
                    });
                }

                const serializableSubjects = (typeof subjects !== 'undefined' ? subjects : []).map(function(s) {
                    const cleanSubj = Object.assign({}, s);

                    if (cleanSubj.giao_trinh_uploads && Array.isArray(cleanSubj.giao_trinh_uploads)) {
                        cleanSubj.giao_trinh_uploads = cleanSubj.giao_trinh_uploads.map(function(f) {
                            const fname = typeof f === 'string' ? f : (f && (f.name || f.filename) ? (f.name || f.filename) : '');
                            const fsize = typeof f === 'object' && f && f.size ? f.size : 0;
                            return {
                                name: fname,
                                size: fsize,
                                requiresReupload: true
                            };
                        }).filter(function(f) { return f.name && f.name.trim() !== ''; });
                    }

                    if (cleanSubj.giao_trinh_add_lib && Array.isArray(cleanSubj.giao_trinh_add_lib)) {
                        cleanSubj.giao_trinh_add_lib = cleanSubj.giao_trinh_add_lib.map(function(lib) {
                            const libName = typeof lib === 'string' ? lib : (lib && lib.name ? lib.name : '');
                            const libVal = typeof lib === 'string' ? lib : (lib && lib.val ? lib.val : libName);
                            return { val: libVal, name: libName };
                        }).filter(function(l) { return l.name && l.name.trim() !== ''; });
                    }
                    return cleanSubj;
                });

                const draftObj = {
                    timestamp: new Date().getTime(),
                    savedAtText: new Date().toLocaleTimeString('vi-VN') + ' ' + new Date().toLocaleDateString('vi-VN'),
                    currentStep: activeStepNum,
                    formData: formDataObj,
                    step1: {
                        ten: $('[name="ten"]').val() || $('#fTen').val() || '',
                        ma: $('[name="ma"]').val() || $('#maChuongTrinh').val() || '',
                        tac_gia: $('[name="tac_gia"]').val() || $('#fTacGia').val() || '',
                        muc_tieu: $('[name="muc_tieu"]').val() || $('#fMucTieu').val() || '',
                        mota: $('[name="mota"]').val() || $('#fMota').val() || '',
                        category_id: $('[name="category_id"]').val() || $('#fCategoryId').val() || '',
                        program_line: $('#fProgramLine').val() || '',
                        completion_config_id: $('#fCompletionConfig').val() || '',
                        cap_do: $('[name="cap_do"]').val() || '',
                        gia_tu: $('[name="gia_tu"]').val() || $('#fGiaTu').val() || '',
                        thoi_luong_gio: $('[name="thoi_luong_gio"]').val() || '',
                        thoi_luong_thang: $('[name="thoi_luong_thang"]').val() || '',
                        so_buoi_hoc: $('[name="so_buoi_hoc"]').val() || $('#fSoBuoiHoc').val() || '',
                        quy_dinh_dang_ky: $('[name="quy_dinh_dang_ky"]').val() || $('#fQuyDinhDangKy').val() || '',
                        dieu_kien_tot_nghiep: $('[name="dieu_kien_tot_nghiep"]').val() || $('#fDieuKienTotNghiep').val() || '',
                        tags: $('[name="tags"]').val() || '',
                        trang_thai: $('[name="trang_thai"]').val() || '',
                        loai: $('[name="loai"]').val() || '',
                        is_combo: $('[name="is_combo"]').is(':checked') ? 1 : 0
                    },
                    subjects: serializableSubjects,
                    standaloneExams: typeof standaloneExams !== 'undefined' ? standaloneExams : [],
                    programSurveys: typeof programSurveys !== 'undefined' ? programSurveys : [],
                    step3: {
                        cert_name: $('[name="cert_name"]').val() || '',
                        cert_desc: $('[name="cert_desc"]').val() || '',
                        cert_template_id: $('[name="cert_template_id"]').val() || '',
                        cert_required_subjects: $('input[name="cert_required_subjects[]"]:checked, input[name="cert_req_subjects[]"]:checked').map(function() { return this.value; }).get(),
                        cert_req_subjects: $('input[name="cert_required_subjects[]"]:checked, input[name="cert_req_subjects[]"]:checked').map(function() { return this.value; }).get(),
                        cert_req_exams: $('input[name="cert_req_exams[]"]:checked').map(function() { return this.value; }).get(),
                        coordinates_json: $('#coordinatesJson').val() || '',
                        cert_bg_image: $('#certBgImage').val() || ''
                    }
                };

                const editorState = document.getElementById('editorStateJson');

                if (editorState) {
                    editorState.value = JSON.stringify(draftObj);
                } else {
                    localStorage.setItem(WZ_DRAFT_KEY, JSON.stringify(draftObj));
                }
                isWizardDirty = true;
            } catch(e) {
                console.warn('Draft save error:', e);
            }
        }

        function restoreWizardDraft() {
            try {
                const serverDraft = window.serverProgramDraft;
                const raw = localStorage.getItem(WZ_DRAFT_KEY);
                const submittedState = @json(old('editor_state_json'));
                const draft = @json(session()->hasOldInput())
                    ? (submittedState ? JSON.parse(submittedState) : null)
                    : (serverDraft && serverDraft.editor_state
                        ? serverDraft.editor_state
                        : (raw ? JSON.parse(raw) : null));

                if (!draft) return false;

                if (serverDraft && !draft.savedAtText) {
                    draft.savedAtText = serverDraft.updated_at;
                }

                if (draft.formData) {
                    Object.keys(draft.formData).forEach(function(key) {
                        if (key === 'editor_state_json') return;

                        const val = draft.formData[key];
                        const $input = $('[name="' + key + '"]');

                        if ($input.length > 0) {
                            if ($input.attr('type') === 'checkbox') {
                                $input.prop('checked', !!val);
                            } else if ($input.attr('type') === 'radio') {
                                $('[name="' + key + '"][value="' + val + '"]').prop('checked', true);
                            } else {
                                $input.val(val);
                            }
                        }
                    });
                }

                if (draft.step1) {
                    Object.entries(draft.step1).forEach(function([key, val]) {
                        if (val === null || typeof val === 'undefined' || val === '') return;

                        const $elem = $('[name="' + key + '"]');

                        if (!$elem.length) return;

                        if ($elem.attr('type') === 'checkbox') {
                            $elem.prop('checked', Boolean(val));
                        } else {
                            $elem.val(val);
                        }
                    });
                }

                if (draft.step1 && draft.step1.thumbnail_url) {
                    $('#ptPreview').attr('src', draft.step1.thumbnail_url).show();
                    $('#ptPlaceholder').hide();
                }

                window.ProgramCompletionConfig?.refresh(
                    draft.formData?.completion_config_id ?? draft.step1?.completion_config_id ?? document.getElementById('fCompletionConfig').value
                );

                window.CenterSearchableSelect?.sync(document.getElementById('fCategoryId'));
                document.querySelectorAll('#fTrangThai, #fProgramLine').forEach(function(select) {
                    window.CenterFormSelect?.sync(select);
                });

                if (Array.isArray(draft.subjects) && draft.subjects.length > 0) {
                    subjects = draft.subjects.map(function(s) {
                        if (!s.giao_trinh_remove) s.giao_trinh_remove = [];
                        
                        if (!s.giao_trinh_add_lib) s.giao_trinh_add_lib = [];
                        
                        if (!s.giao_trinh_uploads) s.giao_trinh_uploads = [];

                        s.giao_trinh_uploads = s.giao_trinh_uploads.map(function(f) {
                            const fname = typeof f === 'string' ? f : (f && (f.name || f.filename) ? (f.name || f.filename) : '');
                            
                            return {
                                name: fname,
                                size: f && f.size ? f.size : 0,
                                requiresReupload: true
                            };
                        }).filter(function(f) { return f.name && f.name.trim() !== ''; });

                        s.giao_trinh_add_lib = s.giao_trinh_add_lib.map(function(lib) {
                            const libName = typeof lib === 'string' ? lib : (lib && lib.name ? lib.name : '');
                            const libVal = typeof lib === 'string' ? lib : (lib && lib.val ? lib.val : libName);
                            
                            return { val: libVal, name: libName };
                        }).filter(function(l) { return l.name && l.name.trim() !== ''; });

                        return s;
                    });
                    window.subjects = subjects;

                    if (typeof renderSubjects === 'function') renderSubjects();
                }

                if (Array.isArray(draft.standaloneExams) && draft.standaloneExams.length > 0) {
                    standaloneExams = draft.standaloneExams;
                    window.standaloneExams = standaloneExams;

                    if (typeof renderStandaloneExams === 'function') renderStandaloneExams();
                }

                if (Array.isArray(draft.programSurveys) && draft.programSurveys.length > 0) {
                    programSurveys = draft.programSurveys;
                    window.programSurveys = programSurveys;

                    if (typeof renderProgramSurveys === 'function') renderProgramSurveys();
                }

                if (typeof renderCertConditions === 'function') {
                    renderCertConditions();
                }

                if (draft.step3) {
                    if (typeof draft.step3.cert_name !== 'undefined') $('[name="cert_name"]').val(draft.step3.cert_name);

                    if (typeof draft.step3.cert_desc !== 'undefined') $('[name="cert_desc"]').val(draft.step3.cert_desc);

                    if (typeof draft.step3.cert_template_id !== 'undefined') {
                        $('[name="cert_template_id"]').val(draft.step3.cert_template_id);
                        document.querySelectorAll('#certTemplateSelect').forEach(function(select) {
                            window.CenterFormSelect?.sync(select);
                            
                            if (typeof renderSelectedCertTemplatePreview === 'function') renderSelectedCertTemplatePreview();
                        });
                    }

                    if (Array.isArray(draft.step3.cert_required_subjects || draft.step3.cert_req_subjects)) {
                        const savedSubjs = draft.step3.cert_required_subjects || draft.step3.cert_req_subjects;
                        $('input[name="cert_required_subjects[]"], input[name="cert_req_subjects[]"]').prop('checked', false);
                        savedSubjs.forEach(function(val) {
                            $('input[name="cert_required_subjects[]"][value="' + CSS.escape(val) + '"], input[name="cert_req_subjects[]"][value="' + CSS.escape(val) + '"]').prop('checked', true);
                        });
                    }

                    if (Array.isArray(draft.step3.cert_req_exams)) {
                        $('input[name="cert_req_exams[]"]').prop('checked', false);
                        draft.step3.cert_req_exams.forEach(function(val) {
                            $('input[name="cert_req_exams[]"][value="' + CSS.escape(val) + '"]').prop('checked', true);
                        });
                    }

                    if (draft.step3.coordinates_json) {
                        $('#coordinatesJson').val(draft.step3.coordinates_json);
                        
                        if (typeof initCertEditor === 'function') initCertEditor();
                    }

                    if (draft.step3.cert_bg_image) {
                        $('#certBgImage').val(draft.step3.cert_bg_image);
                        
                        if (typeof setCertCanvasBackground === 'function') setCertCanvasBackground(draft.step3.cert_bg_image);
                    }
                }

                if (typeof renderSummaryCard === 'function') renderSummaryCard();

                window.restoredDraftTargetStep = (draft.currentStep && draft.currentStep >= 1 && draft.currentStep <= 4) ? draft.currentStep : 1;

                if (draft.savedAtText) {
                    $('#wzDraftTimeText').text('(' + draft.savedAtText + ')');
                }

                if (window.restoredDraftTargetStep > 1) {
                    $('#wzDraftTargetStep').text(window.restoredDraftTargetStep);
                    $('#btnResumeDraftStep').show();
                }

                $('#wzDraftRestoreAlert').slideDown();

                const ptPreviewEl = document.getElementById('ptPreview');
                const hasExistingThumbnail = ptPreviewEl && ptPreviewEl.getAttribute('src') && ptPreviewEl.getAttribute('src').trim() !== '';
                const ptInputEl = document.getElementById('ptInput');
                const hasSelectedThumbnail = ptInputEl && ptInputEl.files && ptInputEl.files.length > 0;
                const hasThumbnail = hasExistingThumbnail || hasSelectedThumbnail;

                if (hasThumbnail && window.restoredDraftTargetStep > 1) {
                    goStep(window.restoredDraftTargetStep);
                }

                isWizardDirty = true;
                return true;
            } catch(e) {
                console.warn('Draft restore error:', e);

                return false;
            }
        }

        function resumeDraftTargetStep() {
            if (typeof window.restoredDraftTargetStep !== 'undefined' && window.restoredDraftTargetStep > 1) {
                goStep(window.restoredDraftTargetStep);
            }
        }

        function clearWizardDraft() {
            try {
                window.clearTimeout(wizardDraftSaveTimer);
                wizardDraftSaveTimer = null;

                if (!document.querySelector('input[name="_edit_mode"]')) {
                    localStorage.removeItem(WZ_DRAFT_KEY);
                }
                isWizardDirty = false;
            } catch(e){}
        }

        function showDraftBadge(text) {
        }

        if (typeof jQuery !== 'undefined') {
            jQuery(document).ready(function($) {
                restoreWizardDraft();
                window.ProgramCompletionConfig?.refresh();
                updateStep1NextButtonState();

                $('#maChuongTrinh').on('input change keyup', function() {
                    if (this.value.trim() !== '') {
                        const maReqMsg = document.getElementById('maReqMsg');
                        
                        if (maReqMsg) maReqMsg.style.display = 'none';
                        
                        this.style.borderColor = '#dbe3ee';
                    }
                    updateStep1NextButtonState();
                });

                $('#fTen').on('input change keyup', function() {
                    const value = this.value.trim();
                    const tenReqMsg = document.getElementById('tenReqMsg');
                    const tenLengthMsg = document.getElementById('tenLengthMsg');

                    if (tenReqMsg) tenReqMsg.style.display = value === '' ? 'block' : 'none';
                    if (tenLengthMsg) tenLengthMsg.style.display = value.length > 100 ? 'block' : 'none';

                    this.style.borderColor = value !== '' && value.length <= 100 ? '#dbe3ee' : '#ef4444';
                    updateStep1NextButtonState();
                });

                $('#ptInput').on('change', function() {
                    if (this.files && this.files.length > 0) {
                        const ptReqMsg = document.getElementById('ptReqMsg');
                        
                        if (ptReqMsg) ptReqMsg.style.display = 'none';
                    }

                    updateStep1NextButtonState();
                });

                $(document).on('click', '#btnStep1NextWrapper', function(e) {
                    const btn = document.getElementById('btnStep1Next');

                    if (btn && btn.disabled) {
                        e.preventDefault();
                        e.stopPropagation();
                        validateStep1();
                    }
                });

                $('#programForm').on('input change', 'input, select, textarea', function() {
                    isWizardDirty = true;
                    scheduleWizardDraftSave();
                    updateStep1NextButtonState();
                });

                $('#programForm').on('submit', function() {
                    isFormSubmitting = true;
                    isWizardDirty = false;
                    clearWizardDraft();
                });
            });
        }

        function renderCertConditions() {
            let container = document.getElementById('certConditionsContainer');

            if (!container) return;

            const existingSubjChecked = {};
            const existingExamsChecked = {};
            const hasExisting = container.querySelectorAll('input[type="checkbox"]').length > 0;

            if (hasExisting) {
                container.querySelectorAll('input[name="cert_required_subjects[]"], input[name="cert_req_subjects[]"]').forEach(function(cb) {
                    existingSubjChecked[String(cb.value)] = cb.checked;
                });
                container.querySelectorAll('input[name="cert_req_exams[]"]').forEach(function(cb) {
                    existingExamsChecked[String(cb.value)] = cb.checked;
                });
            } else if (Array.isArray(window.editCertRequiredSubjects) && window.editCertRequiredSubjects.length > 0) {
                window.editCertRequiredSubjects.forEach(function(id) {
                    existingSubjChecked[String(id)] = true;
                });
            }

            let subjectsHtml = '';
            let examsHtml = '';
            let totalExams = [];

            subjects.forEach(function(subj, si) {
                (Array.isArray(subj.lessons) ? subj.lessons : []).forEach(function(les, li) {
                    const items = Array.isArray(les?.comps) ? les.comps : (Array.isArray(les?.items) ? les.items : []);

                    items.forEach(function(item, ii) {
                        if (isExamContentType(item.type)) {
                            totalExams.push({
                                id: 'subj_exam_' + si + '_' + li + '_' + ii,
                                name: item.name
                            });
                        }
                    });
                });
            });

            standaloneExams.forEach(function(exam) {
                totalExams.push({
                    id: 'sa_exam_' + exam.id,
                    name: exam.name || 'Bài thi'
                });
            });

            if (subjects.length > 0) {
                subjectsHtml +=
                    '<div style="border:1px solid #e2e8f0;border-radius:10px;margin-bottom:16px;background:#fff;overflow:hidden;">';
                subjectsHtml +=
                    '<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 16px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:600;font-size:13px;color:#1e293b">';
                subjectsHtml += '<span>Các môn học bắt buộc (' + subjects.length + ')</span>';
                subjectsHtml +=
                    '<label style="display:inline-flex;align-items:center;gap:6px;margin:0;cursor:pointer;font-weight:600;font-size:12.5px;color:#475569"><input type="checkbox" onchange="checkAllCertConditions(this, \'.cert-subj-cb\')" checked style="margin:0;width:15px;height:15px;cursor:pointer;accent-color:#2563eb;flex-shrink:0;"> Chọn tất cả <span style="font-size:10px;color:#94a3b8">&#9660;</span></label>';
                subjectsHtml += '</div>';
                subjectsHtml +=
                    '<div style="padding:12px 16px;display:grid;grid-template-columns:1fr;gap:10px;max-height:200px;overflow-y:auto;">';

                subjects.forEach(function(subj) {
                    let isChecked = true;
                    
                    if (hasExisting) {
                        isChecked = existingSubjChecked[String(subj.id)] !== false;
                    } else if (Array.isArray(window.editCertRequiredSubjects) && window.editCertRequiredSubjects.length > 0) {
                        isChecked = window.editCertRequiredSubjects.includes(Number(subj.id)) || window.editCertRequiredSubjects.includes(String(subj.id));
                    }

                    subjectsHtml +=
                        '<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;margin:0;cursor:pointer;color:#334155;font-weight:500;line-height:1.4;">';
                    subjectsHtml +=
                        '<input type="checkbox" class="cert-subj-cb" name="cert_required_subjects[]" value="' + subj.id +
                        '" ' + (isChecked ? 'checked' : '') + ' onchange="saveWizardDraft()" style="margin:0;width:15px;height:15px;cursor:pointer;accent-color:#2563eb;flex-shrink:0;">';
                    subjectsHtml += '<span>' + esc(subj.name) + ' (' + (Array.isArray(subj.lessons) ? subj.lessons.length : 0) + ' buổi)</span>';
                    subjectsHtml += '</label>';
                });

                subjectsHtml += '</div></div>';
            }

            if (totalExams.length > 0) {
                examsHtml +=
                    '<div style="border:1px solid #e2e8f0;border-radius:10px;margin-bottom:16px;background:#fff;overflow:hidden;">';
                examsHtml +=
                    '<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 16px;border-bottom:1px solid #e2e8f0;background:#f8fafc;font-weight:600;font-size:13px;color:#1e293b">';
                examsHtml += '<span>Các bài thi bắt buộc (' + totalExams.length + ')</span>';
                examsHtml +=
                    '<label style="display:inline-flex;align-items:center;gap:6px;margin:0;cursor:pointer;font-weight:600;font-size:12.5px;color:#475569"><input type="checkbox" onchange="checkAllCertConditions(this, \'.cert-exam-cb\')" checked style="margin:0;width:15px;height:15px;cursor:pointer;accent-color:#2563eb;flex-shrink:0;"> Chọn tất cả <span style="font-size:10px;color:#94a3b8">&#9660;</span></label>';
                examsHtml += '</div>';
                examsHtml +=
                    '<div style="padding:12px 16px;display:grid;grid-template-columns:1fr 1fr;gap:10px;max-height:200px;overflow-y:auto;">';

                totalExams.forEach(function(ex) {
                    const isChecked = hasExisting ? (existingExamsChecked[String(ex.name)] !== false) : true;
                    examsHtml +=
                        '<label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;margin:0;cursor:pointer;color:#334155;font-weight:500;line-height:1.4;">';
                    examsHtml += '<input type="checkbox" class="cert-exam-cb" name="cert_req_exams[]" value="' +
                        esc(ex.name) + '" ' + (isChecked ? 'checked' : '') + ' style="margin:0;width:15px;height:15px;cursor:pointer;accent-color:#2563eb;flex-shrink:0;">';
                    examsHtml += '<span>' + esc(ex.name) + '</span>';
                    examsHtml += '</label>';
                });

                examsHtml += '</div></div>';
            }

            if (subjects.length === 0 && totalExams.length === 0) {
                container.innerHTML =
                    '<div class="ctr-empty-state" style="display:block;width:100%;text-align:center;padding:24px 16px;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;margin:0;"><div style="font-size:32px;color:#94a3b8;margin-bottom:8px;"><i class="fa fa-book"></i></div><h4 style="font-size:14px;font-weight:700;color:#1e293b;margin:0 0 4px;">Chưa có môn học hoặc bài thi nào</h4><p style="font-size:12.5px;color:#64748b;margin:0;">Vui lòng quay lại Bước 2 để thêm môn học vào chương trình.</p></div>';
            } else {
                container.innerHTML = subjectsHtml + examsHtml;
            }
        }

        function checkAllCertConditions(mainCb, childSelector) {
            let ctxt = mainCb.closest('div').nextElementSibling;

            ctxt.querySelectorAll(childSelector).forEach(function(cb) {
                cb.checked = mainCb.checked;
            });
            saveWizardDraft();
        }

        function addSubjectFromSelect() {
            let sel = document.getElementById('hocphanSelect');

            if (!sel.value) {
                showStep2Notice('Chưa chọn môn học', 'Vui lòng chọn một môn học có sẵn trước khi gắn vào chương trình.');

                return;
            }

            let opt = sel.options[sel.selectedIndex];
            let lessons = [];

            try {
                let sessionsStr = opt.dataset.sessions || '[]';
                let parsed = JSON.parse(sessionsStr);

                if (Array.isArray(parsed)) {
                    parsed.forEach(function(les) {
                        let items = [];
                        let lessonItems = les.comps || les.items || [];

                        if (Array.isArray(lessonItems)) {
                            lessonItems.forEach(function(item) {
                                items.push({
                                    type: item.type || 'doc',
                                    name: item.name || '',
                                    sourceId: item.source_id || item.sourceId || '',
                                    programCopy: false,
                                    cloudUrl: item.url || item.cloudUrl || '',
                                    cho_phep_xem_truoc: !!(item.cho_phep_xem_truoc || item
                                        .free_demo)
                                });
                            });
                        }

                        lessons.push({
                            title: les.title || 'Bài học',
                            comps: items
                        });
                    });
                }
            } catch (e) {
                console.error('Error parsing sessions_json', e);
            }

            let giaoTrinh = opt.dataset.giao_trinh || '';

            addSubject(sel.value, opt.dataset.name, opt.dataset.ma, lessons, giaoTrinh);
            sel.value = '';
            window.CenterSearchableSelect?.sync(sel);
        }

        function resetNewSubjectFormErrors() {
            const nameInput = document.getElementById('newSubjName');
            const maInput = document.getElementById('newSubjMa');
            const nameReqMsg = document.getElementById('newSubjNameReqMsg');
            const maReqMsg = document.getElementById('newSubjMaReqMsg');

            if (nameInput) nameInput.style.borderColor = '';
            if (maInput) maInput.style.borderColor = '';
            if (nameReqMsg) { nameReqMsg.style.display = 'none'; nameReqMsg.textContent = ''; }
            if (maReqMsg) { maReqMsg.style.display = 'none'; maReqMsg.textContent = ''; }
        }

        function toggleNewSubject() {
            const form = document.getElementById('newSubjectForm');
            const isClosing = form.style.display !== 'none';
            form.style.display = isClosing ? 'none' : 'block';

            resetNewSubjectFormErrors();

            const nameInput = document.getElementById('newSubjName');
            if (nameInput && !isClosing) {
                nameInput.focus();
            }
        }

        async function createSubjectInline(button) {
            const nameInput = document.getElementById('newSubjName');
            const maInput = document.getElementById('newSubjMa');
            const nameReqMsg = document.getElementById('newSubjNameReqMsg');
            const maReqMsg = document.getElementById('newSubjMaReqMsg');

            resetNewSubjectFormErrors();

            const name = nameInput ? nameInput.value.trim() : '';

            if (!name) {
                if (nameReqMsg) {
                    nameReqMsg.style.display = 'block';
                    nameReqMsg.textContent = 'Vui lòng nhập tên môn học trước khi tạo!';
                }
                if (nameInput) {
                    nameInput.style.borderColor = '#ef4444';
                    nameInput.focus();
                }

                return;
            }

            const ma = maInput ? maInput.value.trim() : '';
            
            if (button.disabled) {
                return;
            }

            const fd = new FormData();
            fd.append('ten_monhoc', name);
            fd.append('ma_monhoc', ma);
            fd.append('so_tin_chi', 0);
            fd.append('_token', document.querySelector('[name=_token]').value);
            const originalContent = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo';

            try {
                const response = await fetch('/admincp/center/mon-hoc/them-nhanh', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: fd
                });
                const contentType = response.headers.get('content-type') || '';
                const result = contentType.includes('application/json')
                    ? await response.json()
                    : {};

                if (!response.ok) {
                    const validationMessage = result.error
                        || result.message
                        || (result.errors && (
                            (result.errors.ma_monhoc && result.errors.ma_monhoc[0])
                            || (result.errors.ten_monhoc && result.errors.ten_monhoc[0])
                            || Object.values(result.errors).flat()[0]
                        ))
                        || 'Vui lòng kiểm tra lại thông tin môn học.';

                    const isCodeError = (result.errors && result.errors.ma_monhoc)
                        || (typeof validationMessage === 'string' && (
                            validationMessage.toLowerCase().includes('mã môn')
                            || validationMessage.toLowerCase().includes('ma_monhoc')
                        ));

                    if (isCodeError && maInput) {
                        if (maReqMsg) {
                            maReqMsg.style.display = 'block';
                            maReqMsg.textContent = validationMessage;
                        }
                        maInput.style.borderColor = '#ef4444';
                        maInput.focus();
                    } else if (nameInput) {
                        if (nameReqMsg) {
                            nameReqMsg.style.display = 'block';
                            nameReqMsg.textContent = validationMessage;
                        }
                        nameInput.style.borderColor = '#ef4444';
                        nameInput.focus();
                    }

                    return;
                }

                addSubject(result.id, result.name, result.code);
                const subjectSelect = document.getElementById('hocphanSelect');

                if (subjectSelect) {
                    const option = document.createElement('option');
                    option.value = result.id;
                    option.textContent = (result.code ? result.code + ' — ' : '') + result.name;
                    option.dataset.name = result.name;
                    option.dataset.ma = result.code;
                    option.dataset.sessions = '[]';
                    option.dataset.giao_trinh = '';
                    subjectSelect.appendChild(option);
                    window.CenterSearchableSelect?.sync(subjectSelect);
                }

                toggleNewSubject();
                document.getElementById('newSubjName').value = '';
                document.getElementById('newSubjMa').value = '';
            } catch (error) {
                showStep2Notice('Không thể tạo môn học', 'Có lỗi xảy ra khi tạo môn học. Vui lòng thử lại.');
            } finally {
                button.disabled = false;
                button.innerHTML = originalContent;
            }
        }

        function addSubject(id, name, ma, initialLessons = [], initialGiaoTrinh = '') {
            for (let i = 0; i < subjects.length; i++)
                if (subjects[i].id == id) {
                    showStep2Notice('Môn học đã tồn tại', 'Môn học này đã được gắn vào chương trình.');

                    return;
                }

            subjectCounter++;
            subjects.push({
                id: id,
                name: name,
                ma: ma,
                lessons: initialLessons,
                giao_trinh: initialGiaoTrinh,
                giao_trinh_add_lib: [],
                giao_trinh_remove: [],
                giao_trinh_uploads: []
            });
            renderSubjects();
            saveWizardDraft();
        }

        function removeSubject(idx) {
            const subject = subjects[idx];

            if (!subject) return;

            showStep2DeleteConfirm(
                'Xác nhận xóa môn học',
                'Bạn có chắc chắn muốn xóa môn "' + subject.name + '" cùng tất cả bài học và nội dung?',
                'Xóa môn',
                function() {
                    subjects.splice(idx, 1);
                    renderSubjects();
                    saveWizardDraft();
                }
            );
        }

        function getFileIconHtml(filename) {
            let ext = String(filename || '').split('.').pop().toLowerCase();
            
            if (ext === 'doc' || ext === 'docx') {
                return '<i class="fa fa-file-word-o" style="color:#2563eb;font-size:13px"></i>';
            } else if (ext === 'pdf') {
                return '<i class="fa fa-file-pdf-o" style="color:#ef4444;font-size:13px"></i>';
            } else if (ext === 'xls' || ext === 'xlsx') {
                return '<i class="fa fa-file-excel-o" style="color:#10b981;font-size:13px"></i>';
            } else if (ext === 'zip' || ext === 'rar') {
                return '<i class="fa fa-file-archive-o" style="color:#f59e0b;font-size:13px"></i>';
            }

            return '<i class="fa fa-file-text-o" style="color:#2563eb;font-size:13px"></i>';
        }

        function renderSubjects() {
            subjects.forEach(function(subject) {
                (subject.lessons || []).forEach(function(lesson) {
                    const items = Array.isArray(lesson.comps) ? lesson.comps : (lesson.items || []);
                    items.forEach(function(item) {
                        if (item.type === 'doc' && (contentLibrary.flashcard || []).some(card => String(card.id) === String(item.sourceId))) {
                            item.type = 'flashcard';
                        }
                        if (item.type === 'doc' && (contentLibrary.dialogue || []).some(dialogue => String(dialogue.id) === String(item.sourceId))) {
                            item.type = 'dialogue';
                        }
                        if (item.type === 'doc' && (contentLibrary.vocabulary || []).some(material => String(material.id) === String(item.sourceId))) {
                            item.type = 'vocabulary';
                        }
                    });
                });
            });
            if (curriculumEditorInstance) {
                curriculumEditorInstance.render();
                curriculumEditorInstance.renderStandaloneExams();
                curriculumEditorInstance.renderProgramSurveys();
            }
        }

        function addLesson(si) {
            let lessons = subjects[si].lessons;

            if (lessons.length > 0) {
                let lastLesson = lessons[lessons.length - 1];

                if (!lastLesson.items || lastLesson.items.length === 0) {
                    showWzNotice('Vui lòng chọn nội dung cho bài học trước khi thêm bài học mới.', 'warning');

                    return;
                }
            }

            lessons.push({
                title: 'Bài học ' + (lessons.length + 1),
                items: []
            });
            renderSubjects();
            saveWizardDraft();
        }

        function removeLesson(si, li) {
            const subject = subjects[si];
            const lesson = subject?.lessons?.[li];

            if (!lesson) return;

            showStep2DeleteConfirm(
                'Xác nhận xóa bài học',
                'Bạn có chắc chắn muốn xóa "' + lesson.title + '" cùng toàn bộ nội dung của bài học này?',
                'Xóa bài học',
                function() {
                    subject.lessons.splice(li, 1);
                    renderSubjects();
                    saveWizardDraft();
                }
            );
        }

        function toggleContentPreview(si, li, ii) {
            let item = subjects[si] && subjects[si].lessons[li] && subjects[si].lessons[li].items[ii];

            if (!item) return;

            item.cho_phep_xem_truoc = !item.cho_phep_xem_truoc;
            renderSubjects();
            saveWizardDraft();
        }

        function updateLessonTitle(si, li, val) {
            subjects[si].lessons[li].title = val;
            saveWizardDraft();
        }

        let selectedType = '';
        let modalSelectedFiles = [];

        function handleFileSelect(input) {
            for (let i = 0; i < input.files.length; i++) {
                modalSelectedFiles.push(input.files[i]);
            }

            input.value = '';
            renderFilePreview();
        }

        function renderFilePreview() {
            let preview = document.getElementById('uploadFilePreview');

            if (!preview) return;

            preview.innerHTML = '';

            modalSelectedFiles.forEach(function(f, idx) {
                let item = document.createElement('div');
                item.style.cssText =
                    'display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding:6px 12px; border:1px solid #e2e8f0; border-radius:8px; font-size:12px; font-weight:600; color:#475569;';
                item.innerHTML =
                    '<span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-right:10px;">📄 ' +
                    esc(f.name) + '</span>' +
                    '<button type="button" onclick="removeSelectedFile(' + idx +
                    ')" style="background:none; border:none; color:#ef4444; cursor:pointer; font-weight:bold; font-size:16px; padding:0; line-height:1;">&times;</button>';
                preview.appendChild(item);
            });
        }

        function removeSelectedFile(idx) {
            modalSelectedFiles.splice(idx, 1);
            renderFilePreview();
        }

        function openContentModal(si, li) {
            document.getElementById('cm_subjIdx').value = si;
            document.getElementById('cm_lessonIdx').value = li;

            let sub = subjects[si];

            if (sub) {
                let txt = document.getElementById('exaVisibleMonHocText');

                if (txt) txt.value = sub.name;

                let hid = document.getElementById('exaHiddenMonHocId');

                if (hid) hid.value = sub.id;
            }

            selectedType = '';

            document.querySelectorAll('.type-card').forEach(function(c) {
                c.classList.remove('selected');
            });

            document.getElementById('contentSource').style.display = 'none';

            document.getElementById('upName').value = '';
            document.getElementById('upUrl').value = '';
            document.getElementById('upFile').value = '';
            document.getElementById('librarySelect').value = '';

            modalSelectedFiles = [];
            renderFilePreview();

            document.getElementById('contentModal').classList.add('show');
            document.getElementById('contentModal').setAttribute('aria-hidden', 'false');
        }

        function closeContentModal() {
            document.getElementById('contentModal').classList.remove('show');
            document.getElementById('contentModal').setAttribute('aria-hidden', 'true');
        }

        function selectContentType(type) {
            selectedType = type;

            document.querySelectorAll('.type-card').forEach(function(c) {
                c.classList.toggle('selected', c.dataset.type === type);
            });

            document.getElementById('contentSource').style.display = 'block';

            let btnUpload = document.getElementById('btnUpload');

            if (btnUpload) {
                btnUpload.style.display = isExamContentType(type) || ['flashcard', 'dialogue', 'vocabulary'].includes(type) ? 'none' : 'block';
            }

            showSource(isExamContentType(type) || ['flashcard', 'dialogue', 'vocabulary'].includes(type) ? 'library' : 'upload');

            let btnCreateExam = document.getElementById('btnCreateExam');

            if (btnCreateExam) {
                btnCreateExam.style.display = isExamContentType(type) ? 'block' : 'none';
            }

            let btnCreateHw = document.getElementById('btnCreateHw');

            if (btnCreateHw) {
                btnCreateHw.style.display = (type === 'hw') ? 'block' : 'none';
            }

            let fileAcceptMap = {
                'video': '.mp4,.webm,.mov,.mkv',
                'audio': '.mp3,.wav,.m4a,.aac',
                'scorm': '.zip',
                'xapi': '.zip',
                'doc': '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx',
                'exam': '.json,.zip',
                'center_exam': '.json,.zip',
                'hw': '.pdf,.doc,.docx,.zip,.xlsx'
            };

            let upFile = document.getElementById('upFile');

            if (upFile) {
                if (fileAcceptMap[type]) upFile.setAttribute('accept', fileAcceptMap[type]);

                else upFile.removeAttribute('accept');
            }

            populateLibrary(type);

            if (isExamContentType(type) || ['flashcard', 'dialogue', 'vocabulary'].includes(type)) showSource('library');
        }

        function populateLibrary(type) {
            let sel = document.getElementById('librarySelect');
            sel.innerHTML = '<option value="">Chọn từ kho</option>';

            (contentLibrary[type] || []).forEach(function(it) {
                let opt = document.createElement('option');
                opt.value = it.id;
                opt.dataset.name = it.ten || '';
                opt.dataset.url = it.url || it.file_path || '';
                opt.textContent = (it.ten || '—') + (it.loai ? ' [' + it.loai + ']' : '');
                sel.appendChild(opt);
            });

            window.CenterFormSelect?.sync(sel);
        }

        function positionLibrarySelectMenu() {
            const modal = document.querySelector('#contentModal .pg-modal');
            const picker = document.querySelector('#contentModal .wz-library-select.is-open');
            const button = picker?.querySelector('.center-form-select__button');
            const menu = picker?.querySelector('.center-form-select__menu');

            if (!modal || !picker || !button || !menu) {
                return;
            }

            const modalBounds = modal.getBoundingClientRect();
            const buttonBounds = button.getBoundingClientRect();
            const availableBelow = modalBounds.bottom - buttonBounds.bottom - 12;
            const availableAbove = buttonBounds.top - modalBounds.top - 12;
            const shouldOpenUp = availableAbove > availableBelow;
            const menuHeight = Math.max(120, Math.min(280, shouldOpenUp ? availableAbove : availableBelow));

            menu.style.position = 'fixed';
            menu.style.left = buttonBounds.left + 'px';
            menu.style.width = buttonBounds.width + 'px';
            menu.style.maxHeight = menuHeight + 'px';
            menu.style.zIndex = '100060';
            menu.style.bottom = 'auto';
            menu.style.top = (shouldOpenUp ? buttonBounds.top - menuHeight - 6 : buttonBounds.bottom + 6) + 'px';
        }

        document.addEventListener('click', function(event) {
            if (!event.target.closest('#contentModal .wz-library-select__button')) {
                return;
            }

            window.requestAnimationFrame(positionLibrarySelectMenu);
        });

        window.addEventListener('resize', positionLibrarySelectMenu);

        function showSource(src) {
            document.getElementById('libraryPanel').style.display = src === 'library' ? 'block' : 'none';
            document.getElementById('uploadPanel').style.display = src === 'upload' ? 'block' : 'none';

            let hwPanel = document.getElementById('createHwPanel');

            if (hwPanel) hwPanel.style.display = src === 'create_hw' ? 'block' : 'none';

            let examPanel = document.getElementById('createExamPanel');

            if (examPanel) examPanel.style.display = src === 'create_exam' ? 'block' : 'none';

            document.getElementById('btnLibrary').classList.toggle('active', src === 'library');
            document.getElementById('btnUpload').classList.toggle('active', src === 'upload');
            let btnCreateHw = document.getElementById('btnCreateHw');

            if (btnCreateHw) btnCreateHw.classList.toggle('active', src === 'create_hw');

            let btnCreateExam = document.getElementById('btnCreateExam');

            if (btnCreateExam) btnCreateExam.classList.toggle('active', src === 'create_exam');

            let modalFooterActions = document.getElementById('modalFooterActions');

            if (modalFooterActions) {
                modalFooterActions.style.display = (src === 'library' || src === 'upload') ? 'flex' : 'none';
            }

            if (src === 'create_exam') {
                renderEmbeddedExamCreator();
            }
        }

        function renderEmbeddedExamCreator() {
            let examPanel = document.getElementById('createExamPanel');

            if (!examPanel || examPanel.dataset.loaded === '1') return;

            examPanel.dataset.loaded = '1';
            examPanel.innerHTML =
                '<iframe src="/admincp/center/thi/them?embed=program&program_exam_new=1" style="width:100%;height:760px;border:1px solid #e2e8f0;border-radius:12px;background:#fff"></iframe>';
        }

        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin || !event.data || event.data.type !==
                'program-exam-created') {
                return;
            }

            let title = event.data.title || 'Bài thi';

            if (!contentLibrary.center_exam) contentLibrary.center_exam = [];

            const existingExam = contentLibrary.center_exam.find(function(exam) {
                return String(exam.id) === String(event.data.id);
            });

            if (existingExam) {
                existingExam.ten = title;
                if (event.data.status) existingExam.status = event.data.status;
            } else {
                contentLibrary.center_exam.push({ id: event.data.id, ten: title, status: event.data.status || 'draft' });
            }

            if (event.data.status === 'published') {
                const standaloneSelect = document.getElementById('standaloneExamSelect');

                if (standaloneSelect && !Array.from(standaloneSelect.options).some(function(option) {
                    return String(option.value) === String(event.data.id);
                })) {
                    const option = new Option(title, String(event.data.id));
                    option.dataset.name = title;
                    standaloneSelect.add(option);
                    window.CenterSearchableSelect?.sync(standaloneSelect);
                }
            }

            curriculumEditorInstance?.selectLibraryItem('center_exam', event.data.id);
            showWzNotice(event.data.status === 'published'
                ? 'Đề đã phát hành và có trong mục Bài thi lớn. Bấm “Thêm vào buổi học” nếu muốn gắn đề vào bài học này.'
                : 'Đã lưu bản nháp vào kho. Bấm “Thêm vào buổi học” để gắn bài thi đã chọn.', 'success');
        });

        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin || event.data?.type !== 'program-exam-finished') return;

            const item = getProgramLessonItem(Number(event.data.si), Number(event.data.li), Number(event.data.ii));

            if (!item?.programCopy || String(event.data.id) !== String(item.sourceId)) return;

            item.name = event.data.title || item.name;
            renderSubjects();
            saveWizardDraft();
            showWzNotice('Đã lưu đề thi riêng. Hãy cập nhật chương trình nếu bạn đổi tên hiển thị.', 'success');
        });

        window.addEventListener('message', function(event) {
            if (event.origin !== window.location.origin || event.data?.action !== 'homework_updated') return;

            const si = Number(event.data.si);
            const li = Number(event.data.li);
            const ii = Number(event.data.ii);
            const item = getProgramLessonItem(si, li, ii);

            if (!item?.programCopy || String(event.data.id) !== String(item.sourceId)) return;

            item.name = event.data.name || item.name;
            renderSubjects();
            saveWizardDraft();
            showWzNotice('Đã lưu bài tập riêng. Hãy cập nhật chương trình nếu bạn đổi tên hiển thị.', 'success');
        });

        function uploadContentFile(f, selectedType, name, si) {
            let csrfToken = document.querySelector('input[name="_token"]').value;
            let fd = new FormData();
            let uploadEndpoint = '/admincp/center/tai-lieu/upload-ajax';
            let itemType = selectedType;
            let finalName = name ? (modalSelectedFiles.length > 1 ? name + ' - ' + f.name : name) : f.name;

            fd.append('_token', csrfToken);

            if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1) {
                uploadEndpoint = '/admincp/center/bai-giang/upload-ajax';
                fd.append('file', f);
                fd.append('ten', finalName);
                fd.append('loai', selectedType);
                fd.append('storage_type', 'r2');

                if (subjects[si] && subjects[si].id) {
                    fd.append('monhoc_id', subjects[si].id);
                }
            } else if (selectedType === 'hw') {
                uploadEndpoint = '/admincp/center/bai-tap/them-ajax';
                fd.append('ten', finalName);
                fd.append('loai_bai_tap', 'file');
                fd.append('files[0][file]', f);
                fd.append('files[0][ghi_chu]', 'File đính kèm từ Program Creator');

                if (subjects[si] && subjects[si].id) {
                    fd.append('monhoc_id', subjects[si].id);
                }

                fd.append('program_id', "{{ isset($program) ? $program->id : '' }}");
            } else if (selectedType === 'exam') {
                uploadEndpoint = '/admincp/center/de-thi/them-ajax';
                fd.append('ten', finalName);
                fd.append('loai', 'trac_nghiem');
                fd.append('nguon_cau_hoi', 'manual');

                if (subjects[si] && subjects[si].id) {
                    fd.append('monhoc_id', subjects[si].id);
                }
            } else {
                fd.append('file', f);
                fd.append('ten', finalName);
                itemType = 'doc';
            }

            return fetch(uploadEndpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: fd
            }).then(function(r) {
                return r.json();
            }).then(function(data) {
                if (data.error || data.message) throw new Error(data.error || data.message);

                if (!data.id) throw new Error('Upload thành công nhưng không nhận được ID từ server.');

                return {
                    type: itemType,
                    name: name ? (modalSelectedFiles.length > 1 ? name + ' - ' + f.name : name) : f.name,
                    sourceId: String(data.id),
                    cloudUrl: data.url,
                    cho_phep_xem_truoc: itemType === 'video'
                };
            });
        }

        function createLectureFromUrl(selectedType, name, url, si) {
            let csrfToken = document.querySelector('input[name="_token"]').value;
            let fd = new FormData();
            let finalName = name || url;

            fd.append('_token', csrfToken);
            fd.append('ten', finalName);
            fd.append('loai', selectedType);
            fd.append('url', url);
            fd.append('storage_type', (url.includes('youtube.com') || url.includes('youtu.be')) ? 'public' : 'r2');

            if (subjects[si] && subjects[si].id) {
                fd.append('monhoc_id', subjects[si].id);
            }

            return fetch('/admincp/center/bai-giang/upload-ajax', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: fd
            }).then(function(r) {
                return r.json();
            }).then(function(data) {
                if (data.error || data.message) throw new Error(data.error || data.message);

                if (!data.id) throw new Error('Tao bai giang thanh cong nhung khong nhan duoc ID tu server.');

                return {
                    type: selectedType,
                    name: data.ten || finalName,
                    sourceId: String(data.id),
                    cloudUrl: data.url || url,
                    cho_phep_xem_truoc: selectedType === 'video'
                };
            });
        }

        function confirmAddContent() {
            if (!selectedType) return alert('Chọn loại nội dung trước');

            let si = parseInt(document.getElementById('cm_subjIdx').value);
            let li = parseInt(document.getElementById('cm_lessonIdx').value);
            let libP = document.getElementById('libraryPanel'),
                upP = document.getElementById('uploadPanel');
            let name = '',
                sourceId = '';

            if (libP.style.display !== 'none') {
                let sel = document.getElementById('librarySelect');

                if (!sel.value) {
                    showStep2Notice('Chưa chọn nội dung', 'Vui lòng chọn một mục từ kho trước khi thêm vào bài học.');

                    return;
                }

                name = sel.options[sel.selectedIndex].dataset.name;
                sourceId = sel.value;
                subjects[si].lessons[li].items.push({
                    type: selectedType,
                    name: name,
                    sourceId: sourceId,
                    cloudUrl: sel.options[sel.selectedIndex].dataset.url || '',
                    cho_phep_xem_truoc: selectedType === 'video'
                });
            } else if (upP.style.display !== 'none') {
                name = document.getElementById('upName').value.trim();

                if (modalSelectedFiles.length > 0) {
                    let btn = document.getElementById('btnConfirmAddContent') || document.querySelector(
                        '#modalFooterActions .wz-btn-primary');

                    if (btn) {
                        btn.dataset.originalHtml = btn.innerHTML;
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Uploading...';
                    }

                    Promise.all(modalSelectedFiles.map(function(f) {
                        return uploadContentFile(f, selectedType, name, si);
                    })).then(function(items) {
                        items.forEach(function(item) {
                            subjects[si].lessons[li].items.push(item);
                        });

                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
                        }

                        renderSubjects();
                        closeContentModal();
                        saveWizardDraft();
                    }).catch(function(err) {
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
                        }

                        alert('Loi upload file: ' + err.message);
                    });
                    return;
                } else {
                    let url = document.getElementById('upUrl').value.trim();

                    if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1 && url) {
                        let btn = document.getElementById('btnConfirmAddContent') || document.querySelector(
                            '#modalFooterActions .wz-btn-primary');

                        if (btn) {
                            btn.dataset.originalHtml = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Dang luu...';
                        }

                        createLectureFromUrl(selectedType, name, url, si).then(function(item) {
                            subjects[si].lessons[li].items.push(item);

                            if (!contentLibrary[selectedType]) contentLibrary[selectedType] = [];

                            contentLibrary[selectedType].push({
                                id: item.sourceId,
                                ten: item.name,
                                url: item.cloudUrl,
                                loai: selectedType
                            });

                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
                            }

                            renderSubjects();
                            closeContentModal();
                            saveWizardDraft();
                        }).catch(function(err) {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
                            }

                            alert('Loi khi tao bai giang: ' + err.message);
                        });
                        return;
                    }

                    if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1) {
                        return alert('Vui long nhap link URL hoac upload file de tao bai giang trong kho quan ly.');
                    }

                    if (!name && !document.getElementById('upUrl').value.trim()) return alert(
                        'Nhập tên nội dung hoặc thêm tệp');

                    if (!name) name = document.getElementById('upUrl').value.trim() ? "Link liên kết" : "Chưa đặt tên";

                    subjects[si].lessons[li].items.push({
                        type: selectedType,
                        name: name,
                        sourceId: '',
                        cho_phep_xem_truoc: selectedType === 'video'
                    });
                }
            } else return alert('Chọn "Từ kho" hoặc "Upload mới"');

            renderSubjects();
            closeContentModal();
            saveWizardDraft();
        }

        function removeContent(si, li, ii) {
            subjects[si].lessons[li].items.splice(ii, 1);
            renderSubjects();
            saveWizardDraft();
        }

        function getProgramLessonItem(si, li, ii) {
            const subject = subjects[si];
            const lessons = subject?.sessions || subject?.lessons;
            const lesson = lessons?.[li];
            const items = Array.isArray(lesson?.comps) ? lesson.comps : lesson?.items;

            return Array.isArray(items) ? items[ii] : null;
        }

        function programSnapshotPosition(si, li, ii) {
            return {
                subject_id: subjects[si]?.id,
                lesson_index: li,
                item_index: ii
            };
        }

        function editContent(item, si, li, ii, container) {
            if (!item || !container) return;

            if (item.type === 'doc' && (contentLibrary.flashcard || []).some(card => String(card.id) === String(item.sourceId))) {
                item.type = 'flashcard';
            }
            if (item.type === 'doc' && (contentLibrary.dialogue || []).some(dialogue => String(dialogue.id) === String(item.sourceId))) {
                item.type = 'dialogue';
            }
            if (item.type === 'doc' && (contentLibrary.vocabulary || []).some(material => String(material.id) === String(item.sourceId))) {
                item.type = 'vocabulary';
            }

            if (item.type === 'flashcard') {
                container.innerHTML = renderInlineFlashcardEditor(si, li, ii, item);
                renderProgramFlashcardSourcePreview(si, li, ii);
            } else if (item.type === 'dialogue') {
                container.innerHTML = renderInlineDialogueEditor(si, li, ii, item);
                renderProgramDialogueSourcePreview(si, li, ii);
            } else if (item.type === 'vocabulary') {
                container.innerHTML = renderInlineVocabularyEditor(si, li, ii, item);
                renderProgramVocabularySourcePreview(si, li, ii);
                if (item.programVocabularyCopy || item.program_vocabulary_copy) CenterVocabularyEditor.bind(container);
            } else if (item.type === 'center_exam' || item.type === 'exam') {
                if (!item.sourceId) {
                    container.style.display = 'none';
                    showStep2Notice('Thiếu đề thi', 'Không tìm thấy ID đề thi.');
                    return;
                }

                container.innerHTML = renderInlineExamEditor(si, li, ii, item);
            } else if (item.type === 'hw' || item.type === 'homework') {
                if (!item.sourceId) {
                    container.style.display = 'none';
                    showStep2Notice('Thiếu bài tập', 'Không tìm thấy ID bài tập.');
                    return;
                }

                container.innerHTML = renderInlineHomeworkEditor(si, li, ii, item);
            } else if (['video', 'audio', 'scorm', 'xapi', 'doc'].includes(item.type)) {
                container.innerHTML = renderInlineGenericEditor(si, li, ii, item);
            } else {
                container.style.display = 'none';
                showStep2Notice('Chưa hỗ trợ', 'Chức năng sửa trực tiếp chưa hỗ trợ loại nội dung này.');
                return;
            }
        }

        function renderInlineVocabularyEditor(si, li, ii, item) {
            if ((item.programVocabularyCopy || item.program_vocabulary_copy) && item.vocabulary_payload) {
                return renderProgramVocabularyCopyEditor(si, li, ii, item);
            }
            const options = (contentLibrary.vocabulary || []).map(function(material) {
                const selected = String(material.id) === String(item.sourceId) ? ' selected' : '';
                return '<option value="' + escHtml(material.id) + '"' + selected + '>' + escHtml(material.ten || 'Từ vựng') + '</option>';
            }).join('');
            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-book" aria-hidden="true"></i><div><h5>Từ vựng trong bài học</h5><p>Chọn và xem danh sách từ kho học liệu</p></div></div>' +
                '<select id="inline-vocabulary-select-' + si + '-' + li + '-' + ii + '" class="form-control" onchange="renderProgramVocabularySourcePreview(' + si + ',' + li + ',' + ii + ')"><option value="">-- Chọn từ vựng --</option>' + options + '</select>' +
                '<div id="program-vocabulary-preview-' + si + '-' + li + '-' + ii + '" class="program-flashcard-preview"></div>' +
                '<div class="program-flashcard-note"><i class="fa fa-info-circle"></i><span>Bản riêng chỉ áp dụng cho chương trình này. Danh sách trong Kho học liệu giữ nguyên.</span></div>' +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('create-copy', 'startProgramVocabularyCopy(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('update', 'saveInlineVocabulary(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function renderProgramVocabularySourcePreview(si, li, ii) {
            const select = document.getElementById('inline-vocabulary-select-' + si + '-' + li + '-' + ii);
            const preview = document.getElementById('program-vocabulary-preview-' + si + '-' + li + '-' + ii);
            if (!select || !preview) return;
            const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === select.value);
            preview.replaceChildren();
            if (source) CenterVocabularyEditor.preview(preview, source.payload, source.file_path, '/admincp/center/tai-lieu/' + encodeURIComponent(source.id) + '/preview-pdf');
        }

        function renderProgramVocabularyCopyEditor(si, li, ii, item) {
            const content = CenterVocabularyEditor.content(item.vocabulary_payload);
            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-book"></i><div><h5>Bản từ vựng riêng của chương trình</h5><p>' + (content ? 'Sửa nội dung từ vựng' : 'Sửa danh sách trong bảng') + '</p></div></div>' +
                '<p class="program-flashcard-copy-note">Nội dung này chỉ áp dụng cho chương trình này. Danh sách gốc vẫn giữ nguyên.</p>' +
                (content ? CenterVocabularyEditor.textEditor(content) : CenterVocabularyEditor.editor(CenterVocabularyEditor.parse(item.vocabulary_payload))) +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('use-library', 'useLibraryProgramVocabulary(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('save-copy', 'saveProgramVocabularyCopy(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function startProgramVocabularyCopy(si, li, ii) {
            const select = document.getElementById('inline-vocabulary-select-' + si + '-' + li + '-' + ii);
            const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === select?.value);
            if (!source) return showStep2Notice('Chưa chọn từ vựng', 'Vui lòng chọn danh sách từ kho trước khi tạo bản riêng.');
            if (source.file_path && !CenterVocabularyEditor.parse(source.payload).length && !CenterVocabularyEditor.content(source.payload).trim()) {
                return showStep2Notice('Từ vựng dạng file', 'File gốc được xem trực tiếp. Chọn dùng danh sách từ kho để giữ nguyên file.');
            }
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            container.dataset.vocabularySourceId = String(source.id);
            container.innerHTML = renderProgramVocabularyCopyEditor(si, li, ii, {vocabulary_payload: source.payload});
            CenterVocabularyEditor.bind(container);
        }

        function saveProgramVocabularyCopy(si, li, ii) {
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            const textInput = container.querySelector('[data-vocabulary-copy-text]');
            const words = textInput ? null : CenterVocabularyEditor.read(container);
            if (textInput && !textInput.value.trim()) return showStep2Notice('Danh sách chưa hợp lệ', 'Vui lòng nhập nội dung từ vựng.');
            if (!textInput && (!words.length || words.length > 500)) return showStep2Notice('Danh sách chưa hợp lệ', 'Cần có từ 1 đến 500 dòng từ vựng.');
            const source = (contentLibrary.vocabulary || []).find(entry => String(entry.id) === (container.dataset.vocabularySourceId || getProgramLessonItem(si, li, ii)?.sourceId));
            if (!source) return showStep2Notice('Không tìm thấy tài liệu gốc', 'Vui lòng chọn lại danh sách từ kho.');
            const item = getProgramLessonItem(si, li, ii);
            item.type = 'vocabulary';
            item.sourceId = String(source.id);
            item.name = source.ten || 'Từ vựng';
            item.url = source.file_path || '';
            item.cloudUrl = item.url;
            item.programVocabularyCopy = true;
            item.program_vocabulary_copy = true;
            item.vocabulary_payload = JSON.stringify(textInput ? {content: textInput.value} : {words: words});
            renderSubjects();
            saveWizardDraft();
        }

        function useLibraryProgramVocabulary(si, li, ii) {
            const item = getProgramLessonItem(si, li, ii);
            item.programVocabularyCopy = false;
            item.program_vocabulary_copy = false;
            delete item.vocabulary_payload;
            renderSubjects();
            saveWizardDraft();
        }

        function saveInlineVocabulary(si, li, ii) {
            const id = document.getElementById('inline-vocabulary-select-' + si + '-' + li + '-' + ii)?.value;
            const material = (contentLibrary.vocabulary || []).find(function(entry) { return String(entry.id) === id; });
            if (!material) return alert('Vui lòng chọn danh sách từ vựng từ kho.');
            const item = getProgramLessonItem(si, li, ii);
            item.type = 'vocabulary';
            item.sourceId = String(material.id);
            item.name = material.ten || 'Từ vựng';
            item.url = material.file_path || '';
            item.cloudUrl = item.url;
            item.programVocabularyCopy = false;
            item.program_vocabulary_copy = false;
            delete item.vocabulary_payload;
            renderSubjects();
            saveWizardDraft();
        }

        function renderInlineFlashcardEditor(si, li, ii, item) {
            if (item.programFlashcardCopy && item.flashcards_payload) {
                return renderProgramFlashcardCardEditor(si, li, ii, getProgramFlashcardCards(item.flashcards_payload));
            }

            const options = (contentLibrary.flashcard || []).map(function(card) {
                const selected = String(card.id) === String(item.sourceId) || (!item.sourceId && card.ten === item.name) ? ' selected' : '';
                return '<option value="' + escHtml(card.id) + '"' + selected + '>' + escHtml(card.ten || 'Flashcard') + '</option>';
            }).join('');

            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-clone" aria-hidden="true"></i><div><h5>Flashcard trong bài học</h5><p>Chọn và xem bộ thẻ trước khi đưa vào chương trình</p></div></div>' +
                '<label class="program-flashcard-label" for="inline-flashcard-select-' + si + '-' + li + '-' + ii + '">Bộ thẻ từ kho</label>' +
                '<select id="inline-flashcard-select-' + si + '-' + li + '-' + ii + '" class="form-control" onchange="renderProgramFlashcardSourcePreview(' + si + ',' + li + ',' + ii + ')"><option value="">-- Chọn Flashcard --</option>' + options + '</select>' +
                '<div id="program-flashcard-preview-' + si + '-' + li + '-' + ii + '" class="program-flashcard-preview"></div>' +
                '<div class="program-flashcard-note"><i class="fa fa-info-circle" aria-hidden="true"></i><span>Đang dùng bộ thẻ từ Kho học liệu. Muốn sửa thẻ chỉ cho chương trình này, hãy tạo bản riêng; bộ thẻ gốc và các chương trình khác sẽ giữ nguyên.</span></div>' +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('create-copy', 'startProgramFlashcardCopy(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('update', 'saveInlineFlashcard(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function renderProgramFlashcardButton(action, handler) {
            const button = document.getElementById('programFlashcardButtonsTemplate').content.querySelector('[data-program-flashcard-action="' + action + '"]').cloneNode(true);
            if (handler) button.setAttribute('onclick', handler);
            return button.outerHTML;
        }

        function renderInlineDialogueEditor(si, li, ii, item) {
            if ((item.programDialogueCopy || item.program_dialogue_copy) && item.dialogue_payload) {
                return renderProgramDialogueCopyEditor(si, li, ii, item);
            }
            const options = (contentLibrary.dialogue || []).map(function(dialogue) {
                return '<option value="' + escHtml(String(dialogue.id)) + '"' + (String(dialogue.id) === String(item.sourceId) ? ' selected' : '') + '>' + escHtml(dialogue.ten || 'Mẫu hội thoại') + '</option>';
            }).join('');
            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-comments-o" aria-hidden="true"></i><div><h5>Mẫu hội thoại trong bài học</h5><p>Chọn và xem hội thoại từ Kho học liệu</p></div></div>' +
                '<label class="program-flashcard-label" for="inline-dialogue-select-' + si + '-' + li + '-' + ii + '">Mẫu hội thoại từ kho</label>' +
                '<select id="inline-dialogue-select-' + si + '-' + li + '-' + ii + '" class="form-control" onchange="renderProgramDialogueSourcePreview(' + si + ',' + li + ',' + ii + ')"><option value="">-- Chọn mẫu hội thoại --</option>' + options + '</select>' +
                '<div id="program-dialogue-preview-' + si + '-' + li + '-' + ii + '" class="program-flashcard-preview"></div>' +
                '<div class="program-flashcard-note"><i class="fa fa-info-circle" aria-hidden="true"></i><span>Đang dùng mẫu từ Kho học liệu. Muốn sửa chỉ cho chương trình này, hãy tạo bản riêng; mẫu gốc và các chương trình khác vẫn giữ nguyên.</span></div>' +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('create-copy', 'startProgramDialogueCopy(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('update', 'saveInlineDialogue(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function getProgramDialogueContent(payload) {
            if (typeof payload === 'string') {
                try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
            }
            if (typeof payload?.content === 'string') return payload.content;
            return Array.isArray(payload?.turns) ? payload.turns.map(turn => (turn.speaker || '') + '：' + (turn.text || '')).join('\n') : '';
        }

        function renderProgramDialogueCopyEditor(si, li, ii, item) {
            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-comments-o" aria-hidden="true"></i><div><h5>Bản hội thoại riêng của chương trình</h5><p>Sửa nguyên đoạn trong một ô</p></div></div>' +
                '<p class="program-flashcard-copy-note">Nội dung này chỉ áp dụng cho chương trình này. Mẫu trong Kho học liệu vẫn giữ nguyên.</p>' +
                '<textarea id="program-dialogue-copy-' + si + '-' + li + '-' + ii + '" class="form-control program-dialogue-copy-text" maxlength="65535" placeholder="Dán hoặc sửa nguyên đoạn hội thoại">' + escHtml(getProgramDialogueContent(item.dialogue_payload)) + '</textarea>' +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('use-library', 'useLibraryProgramDialogue(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('save-copy', 'saveProgramDialogueCopy(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function startProgramDialogueCopy(si, li, ii) {
            const select = document.getElementById('inline-dialogue-select-' + si + '-' + li + '-' + ii);
            const source = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select?.value);
            if (!source) return showStep2Notice('Chưa chọn mẫu hội thoại', 'Vui lòng chọn mẫu từ kho trước khi tạo bản riêng.');
            const item = getProgramLessonItem(si, li, ii);
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            container.dataset.dialogueSourceId = String(source.id);
            container.innerHTML = renderProgramDialogueCopyEditor(si, li, ii, {dialogue_payload: source.payload});
        }

        function saveProgramDialogueCopy(si, li, ii) {
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            const text = container.querySelector('.program-dialogue-copy-text')?.value.trim() || '';
            if (!text || text.length > 65535) return showStep2Notice('Nội dung chưa hợp lệ', 'Nhập đoạn hội thoại, tối đa 65.535 ký tự.');
            const sourceId = container.dataset.dialogueSourceId || getProgramLessonItem(si, li, ii)?.sourceId;
            const source = (contentLibrary.dialogue || []).find(entry => String(entry.id) === String(sourceId));
            if (!source) return showStep2Notice('Không tìm thấy mẫu gốc', 'Vui lòng chọn lại mẫu hội thoại từ kho.');
            const item = getProgramLessonItem(si, li, ii);
            item.type = 'dialogue';
            item.sourceId = String(source.id);
            item.name = source.ten || 'Mẫu hội thoại';
            item.url = source.file_path || '';
            item.cloudUrl = item.url;
            item.programDialogueCopy = true;
            item.program_dialogue_copy = true;
            item.dialogue_payload = JSON.stringify({content: text});
            renderSubjects();
            saveWizardDraft();
        }

        function useLibraryProgramDialogue(si, li, ii) {
            const item = getProgramLessonItem(si, li, ii);
            item.programDialogueCopy = false;
            item.program_dialogue_copy = false;
            delete item.dialogue_payload;
            renderSubjects();
            saveWizardDraft();
        }

        function renderProgramDialogueSourcePreview(si, li, ii) {
            const select = document.getElementById('inline-dialogue-select-' + si + '-' + li + '-' + ii);
            const preview = document.getElementById('program-dialogue-preview-' + si + '-' + li + '-' + ii);
            if (!select || !preview) return;
            const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select.value);
            preview.replaceChildren();
            if (dialogue) window.CenterDialogueViewer.render(preview, dialogue.payload || '', dialogue.file_path || '', dialogue.ten || 'Mẫu hội thoại');
        }

        function saveInlineDialogue(si, li, ii) {
            const select = document.getElementById('inline-dialogue-select-' + si + '-' + li + '-' + ii);
            const dialogue = (contentLibrary.dialogue || []).find(entry => String(entry.id) === select?.value);
            if (!dialogue) {
                showStep2Notice('Chưa chọn mẫu hội thoại', 'Vui lòng chọn một mẫu hội thoại từ kho.');
                return;
            }
            const item = getProgramLessonItem(si, li, ii);
            if (!item) return;
            const keepCopy = (item.programDialogueCopy || item.program_dialogue_copy) && String(item.sourceId) === String(dialogue.id);
            item.type = 'dialogue';
            item.sourceId = String(dialogue.id);
            item.name = dialogue.ten || 'Mẫu hội thoại';
            item.url = dialogue.file_path || '';
            item.cloudUrl = item.url;
            if (!keepCopy) {
                item.programDialogueCopy = false;
                item.program_dialogue_copy = false;
                delete item.dialogue_payload;
            }
            renderSubjects();
            saveWizardDraft();
        }

        function getProgramFlashcardCards(payload) {
            if (typeof payload === 'string') {
                try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
            }
            return Array.isArray(payload?.cards) ? payload.cards.filter(function(card) {
                return card && String(card.front || '').trim() && String(card.back || '').trim();
            }) : [];
        }

        function renderProgramFlashcardSourcePreview(si, li, ii) {
            const select = document.getElementById('inline-flashcard-select-' + si + '-' + li + '-' + ii);
            const preview = document.getElementById('program-flashcard-preview-' + si + '-' + li + '-' + ii);
            if (!select || !preview) return;

            const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === select.value; });
            const cards = getProgramFlashcardCards(material?.payload);
            if (!cards.length) {
                preview.textContent = material ? 'Bộ thẻ này chưa có nội dung.' : '';
                return;
            }

            preview.innerHTML = '<div class="program-flashcard-preview-stage"><div class="program-flashcard-preview-head"><strong>Xem trước bộ thẻ</strong><span class="program-flashcard-preview-progress" data-card-progress></span></div>' +
                '<button type="button" data-card-flip class="program-flashcard-preview-card" aria-label="Lật thẻ"><span data-card-side class="program-flashcard-preview-side"></span><span data-card-text class="program-flashcard-preview-text"></span><span class="program-flashcard-preview-hint"><i class="fa fa-refresh" aria-hidden="true"></i> Bấm để lật thẻ</span></button>' +
                '<div class="program-flashcard-preview-nav">' + renderProgramFlashcardButton('previous') + renderProgramFlashcardButton('next') + '</div></div>';
            let index = 0;
            let flipped = false;
            const cardButton = preview.querySelector('[data-card-flip]');
            const previous = preview.querySelector('[data-card-prev]');
            const next = preview.querySelector('[data-card-next]');
            const render = function() {
                preview.querySelector('[data-card-progress]').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
                preview.querySelector('[data-card-side]').textContent = flipped ? 'MẶT SAU' : 'MẶT TRƯỚC';
                preview.querySelector('[data-card-text]').textContent = flipped ? cards[index].back : cards[index].front;
                cardButton.classList.toggle('is-flipped', flipped);
                previous.disabled = index === 0;
                next.disabled = index === cards.length - 1;
            };
            cardButton.addEventListener('click', function() { flipped = !flipped; render(); });
            previous.addEventListener('click', function() { index--; flipped = false; render(); });
            next.addEventListener('click', function() { index++; flipped = false; render(); });
            render();
        }

        function startProgramFlashcardCopy(si, li, ii) {
            const select = document.getElementById('inline-flashcard-select-' + si + '-' + li + '-' + ii);
            const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === select?.value; });
            const cards = getProgramFlashcardCards(material?.payload);
            if (!material || !cards.length) {
                showStep2Notice('Không thể tạo bản riêng', 'Vui lòng chọn một bộ Flashcard có nội dung từ kho.');
                return;
            }

            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            container.dataset.flashcardSourceId = String(material.id);
            container.innerHTML = renderProgramFlashcardCardEditor(si, li, ii, cards);
        }

        function renderProgramFlashcardRow(card, index) {
            return '<div data-program-flashcard-row class="program-flashcard-row">' +
                '<div class="program-flashcard-row-head"><div class="program-flashcard-row-title"><i class="fa fa-clone" aria-hidden="true"></i><strong>Thẻ ' + (index + 1) + '</strong></div>' + renderProgramFlashcardButton('remove', 'removeProgramFlashcardCard(this)') + '</div>' +
                '<div class="program-flashcard-row-fields"><label class="program-flashcard-row-field"><span>Mặt trước *</span><textarea data-card-front class="form-control" maxlength="2000" rows="3" placeholder="Nhập nội dung mặt trước">' + escHtml(card.front || '') + '</textarea></label>' +
                '<label class="program-flashcard-row-field"><span>Mặt sau *</span><textarea data-card-back class="form-control" maxlength="2000" rows="3" placeholder="Nhập nội dung mặt sau">' + escHtml(card.back || '') + '</textarea></label></div></div>';
        }

        function renderProgramFlashcardCardEditor(si, li, ii, cards) {
            return '<div class="inline-editor-card program-flashcard-editor">' +
                '<div class="program-flashcard-editor-head"><i class="fa fa-clone" aria-hidden="true"></i><div><h5>Bản riêng của chương trình</h5><p>Chỉnh từng thẻ cho chương trình này</p></div></div>' +
                '<p class="program-flashcard-copy-note">Các thay đổi dưới đây chỉ áp dụng cho chương trình này. Bộ thẻ trong Kho học liệu vẫn giữ nguyên.</p>' +
                '<div data-program-flashcard-list>' + cards.map(renderProgramFlashcardRow).join('') + '</div>' +
                renderProgramFlashcardButton('add', 'addProgramFlashcardCard(this)') +
                '<div class="program-flashcard-copy-actions">' + renderProgramFlashcardButton('use-library', 'useLibraryProgramFlashcard(' + si + ',' + li + ',' + ii + ')') +
                '<div class="program-flashcard-copy-actions-end">' + renderProgramFlashcardButton('cancel', 'closeInlineEditor(' + si + ',' + li + ',' + ii + ')') +
                renderProgramFlashcardButton('save-copy', 'saveProgramFlashcardCopy(' + si + ',' + li + ',' + ii + ')') + '</div></div></div>';
        }

        function updateProgramFlashcardNumbers(list) {
            list.querySelectorAll('[data-program-flashcard-row]').forEach(function(row, index) {
                row.querySelector('strong').textContent = 'Thẻ ' + (index + 1);
            });
        }

        function addProgramFlashcardCard(button) {
            const list = button.parentElement.querySelector('[data-program-flashcard-list]');
            if (list.querySelectorAll('[data-program-flashcard-row]').length >= 200) {
                showStep2Notice('Đã đủ thẻ', 'Mỗi bộ Flashcard có tối đa 200 thẻ.');
                return;
            }
            const wrapper = document.createElement('div');
            wrapper.innerHTML = renderProgramFlashcardRow({front: '', back: ''}, 0);
            list.appendChild(wrapper.querySelector('[data-program-flashcard-row]'));
            updateProgramFlashcardNumbers(list);
        }

        function removeProgramFlashcardCard(button) {
            const list = button.closest('[data-program-flashcard-list]');
            if (list.querySelectorAll('[data-program-flashcard-row]').length <= 1) {
                showStep2Notice('Không thể xóa', 'Bộ Flashcard cần ít nhất một thẻ.');
                return;
            }
            button.closest('[data-program-flashcard-row]').remove();
            updateProgramFlashcardNumbers(list);
        }

        function saveProgramFlashcardCopy(si, li, ii) {
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            const cards = Array.from(container.querySelectorAll('[data-program-flashcard-row]')).map(function(row) {
                return {front: row.querySelector('[data-card-front]').value.trim(), back: row.querySelector('[data-card-back]').value.trim()};
            });
            if (!cards.length || cards.length > 200 || cards.some(function(card) {
                return !card.front || !card.back || card.front.length > 2000 || card.back.length > 2000;
            })) {
                showStep2Notice('Nội dung thẻ chưa hợp lệ', 'Mỗi thẻ cần đủ hai mặt, tối đa 2000 ký tự mỗi mặt và 200 thẻ.');
                return;
            }

            const item = getProgramLessonItem(si, li, ii);
            const sourceId = container.dataset.flashcardSourceId || item?.sourceId;
            const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === String(sourceId); });
            if (!item || !material) {
                showStep2Notice('Không tìm thấy bộ thẻ', 'Bộ Flashcard gốc không còn trong kho. Vui lòng tải lại trang.');
                return;
            }

            item.type = 'flashcard';
            item.sourceId = String(material.id);
            item.name = material.ten || item.name || 'Flashcard';
            item.cloudUrl = material.file_path || '';
            item.url = item.cloudUrl;
            item.programFlashcardCopy = true;
            item.flashcards_payload = JSON.stringify({cards: cards});
            renderSubjects();
            saveWizardDraft();
            showStep2Notice('Đã tạo bản riêng', 'Bản Flashcard riêng đã được thêm vào chương trình. Hãy lưu chương trình để áp dụng.');
        }

        function useLibraryProgramFlashcard(si, li, ii) {
            const item = getProgramLessonItem(si, li, ii);
            if (!item) return;
            if (item.programFlashcardCopy) {
                const material = (contentLibrary.flashcard || []).find(function(card) { return String(card.id) === String(item.sourceId); });
                if (!material) {
                    showStep2Notice('Không tìm thấy bộ thẻ gốc', 'Bản riêng vẫn có thể dùng nhưng bộ thẻ gốc không còn trong kho.');
                    return;
                }
                item.programFlashcardCopy = false;
                delete item.flashcards_payload;
                renderSubjects();
                saveWizardDraft();
                showStep2Notice('Đã dùng bản từ kho', 'Chương trình sẽ dùng lại bộ Flashcard từ Kho học liệu sau khi lưu.');
                return;
            }

            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            delete container.dataset.flashcardSourceId;
            container.innerHTML = renderInlineFlashcardEditor(si, li, ii, item);
            renderProgramFlashcardSourcePreview(si, li, ii);
        }

        function saveInlineFlashcard(si, li, ii) {
            const select = document.getElementById('inline-flashcard-select-' + si + '-' + li + '-' + ii);
            const card = (contentLibrary.flashcard || []).find(entry => String(entry.id) === select?.value);

            if (!card) {
                showStep2Notice('Chưa chọn Flashcard', 'Vui lòng chọn một bộ thẻ từ kho.');
                return;
            }

            const item = getProgramLessonItem(si, li, ii);
            if (!item) return;
            item.type = 'flashcard';
            item.sourceId = String(card.id);
            item.name = card.ten || 'Flashcard';
            item.url = card.file_path || '';
            item.cloudUrl = item.url;
            item.programFlashcardCopy = false;
            delete item.flashcards_payload;
            renderSubjects();
            saveWizardDraft();
        }

        function renderInlineGenericEditor(si, li, ii, item) {
            let safeN = escHtml(item.name || '').replace(/'/g, "&apos;").replace(/"/g, "&quot;");
            let derivedUrl = item.url || item.cloudUrl || '';

            if (!derivedUrl && item.sourceId && contentLibrary[item.type]) {
                let libItem = contentLibrary[item.type].find(x => String(x.id) === String(item.sourceId));

                if (libItem) {
                    derivedUrl = libItem.url || libItem.file_path || '';
                }
            }

            let safeUrl = escHtml(derivedUrl).replace(/'/g, "&apos;").replace(/"/g, "&quot;");
            let typeName = 'Video';
            let typeIcon = 'fa-play';
            let typeColor = '#ef4444';
            let linkLabel = 'Link đến video';
            let libLabel = 'Chọn video có sẵn';
            let isVideo = item.type === 'video';

            if (item.type === 'scorm') {
                typeName = 'SCORM';
                typeIcon = 'fa-cube';
                typeColor = '#a855f7';
                linkLabel = 'Link file scorm';
                libLabel = 'Chọn scorm từ thư viện';
            } else if (item.type === 'xapi') {
                typeName = 'xAPI';
                typeIcon = 'fa-link';
                typeColor = '#3b82f6';
                linkLabel = 'Link file xapi';
                libLabel = 'Chọn xapi từ thư viện';
            } else if (item.type === 'doc') {
                typeName = 'Tài liệu';
                typeIcon = 'fa-file-pdf-o';
                typeColor = '#f97316';
                linkLabel = 'Link tài liệu';
                libLabel = 'Chọn tài liệu từ thư viện';
            } else if (item.type === 'audio') {
                typeName = 'Audio';
                typeIcon = 'fa-music';
                typeColor = '#10b981';
                linkLabel = 'Link audio';
                libLabel = 'Chọn audio từ thư viện';
            }

            let libOptionsHtml = '<option value="">-- Chọn file --</option>';
            let availableLibs = contentLibrary[item.type] || [];

            availableLibs.forEach(function(libItem) {
                let val = libItem.url || libItem.file_path || libItem.file_name || '';
                let id = libItem.id || '';
                let name = libItem.ten || '';
                let safeName = escHtml(name).replace(/"/g, "&quot;");
                let safeUrl = escHtml(val).replace(/"/g, "&quot;");
                libOptionsHtml += '<option value="' + escHtml(id).replace(/"/g, "&quot;") + '" data-url="' + safeUrl + '" data-name="' + safeName + '">' + safeName +
                    '</option>';
            });

            let acceptTypes = '';

            if (item.type === 'video') acceptTypes = '.mp4,.mov,.avi,.mkv,.webm';

            else if (item.type === 'audio') acceptTypes = '.mp3,.wav,.ogg';
            else if (item.type === 'doc') acceptTypes = '.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf';
            else if (item.type === 'scorm' || item.type === 'xapi') acceptTypes = '.zip';

            let html = `
    <div class="inline-editor-card">
        <h5 class="inline-editor-head">
            <span style="background:#3b82f6;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa ${typeIcon}"></i></span>
            Sửa Nội Dung ${typeName}
        </h5>

        <div class="inline-editor-field">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:5px;">Tên bài học/Nội dung *</label>
            <input type="text" id="inline-gen-name-${si}-${li}-${ii}" class="form-control" value="${safeN}" style="border-radius:8px">
        </div>

        <div class="inline-editor-url-row">
            <div class="inline-editor-url-field">
                <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:5px;">${linkLabel}</label>
                <input type="text" id="inline-gen-url-${si}-${li}-${ii}" class="form-control" value="${safeUrl}" style="border-radius:8px">
            </div>
            <button type="button" class="inline-editor-preview-btn btn btn-default" onclick="previewInlineGeneric(${si},${li},${ii}, '${item.type}')"><i class="fa fa-play"></i> Xem trước</button>
        </div>

        <div id="inline-gen-preview-box-${si}-${li}-${ii}" class="inline-editor-preview-box">
        </div>

        <div class="inline-editor-sources-row">
            <label class="inline-editor-chip inline-editor-chip-upload" id="inline-gen-upload-btn-${si}-${li}-${ii}">
                <i class="fa fa-cloud-upload"></i> Upload (Tải lên)
                <input type="file" style="display:none" accept="${acceptTypes}" onchange="handleInlineUpload(this, ${si}, ${li}, ${ii})">
            </label>
            <span class="inline-editor-or">Hoặc</span>
            <a href="javascript:void(0)" class="inline-editor-chip inline-editor-chip-lib" onclick="toggleInlineLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> ${libLabel}</a>
        </div>

        <div id="inline-gen-lib-container-${si}-${li}-${ii}" class="inline-editor-lib-container">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:8px;">Chọn từ thư viện hệ thống</label>
            <div class="inline-editor-lib-row">
                <select id="inline-gen-lib-select-${si}-${li}-${ii}" class="form-control inline-editor-lib-select">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary inline-editor-lib-btn" onclick="applyInlineLibraryFile(${si},${li},${ii})">Chọn</button>
            </div>
        </div>
        `;

            if (item.type === 'doc' && (contentLibrary.flashcard || []).length) {
                html += '<button type="button" class="btn btn-default" style="margin:12px 0;color:#15803d;border-color:#bbf7d0" onclick="showInlineFlashcardChoice(' + si + ',' + li + ',' + ii + ')"><i class="fa fa-clone"></i> Dùng Flashcard từ kho</button>';
            }

            if (isVideo) {
                let safeDesc = escHtml(item.mo_ta || '');
                let isPreview = item.cho_phep_xem_truoc ? 'checked' : '';
                html += `
        <div style="margin-bottom:15px; display:flex; align-items:center;">
            <label class="inline-checkbox-label">
                <input type="checkbox" id="inline-gen-convert-${si}-${li}-${ii}" checked disabled>
                <span>Convert link (Luôn bật)</span>
            </label>
        </div>
        <div style="margin-bottom:15px">
            <label style="font-size:13px; font-weight:600; color:#334155; display:block; margin-bottom:6px;">Mô tả video</label>
            <textarea id="inline-gen-desc-${si}-${li}-${ii}" class="form-control" rows="3" style="border-radius:10px" placeholder="Nhập mô tả cho video">${safeDesc}</textarea>
        </div>
        <div style="margin-bottom:20px; display:flex; align-items:center;">
            <label class="inline-checkbox-label">
                <input type="checkbox" id="inline-gen-preview-allowed-${si}-${li}-${ii}" ${isPreview}>
                <span>Cho phép xem trước</span>
            </label>
        </div>
        `;
            }

            html += `
        <div class="inline-editor-footer" style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px; padding-top:16px; border-top:1px solid #f1f5f9;">
            <button type="button" class="btn btn-default" style="border-radius:10px; font-weight:600; background:#f1f5f9; border:1px solid #cbd5e1; color:#475569; padding:8px 20px;" onclick="closeInlineEditor(${si},${li},${ii})">Hủy</button>
            <button type="button" class="btn btn-primary" style="border-radius:10px; font-weight:700; background:#3b82f6; border:1px solid #3b82f6; color:#fff; padding:8px 24px; box-shadow:0 4px 14px rgba(59,130,246,0.25);" onclick="saveInlineGeneric(${si},${li},${ii})">Cập nhật</button>
        </div>
    </div>
    `;
            return html;
        }

        function showInlineFlashcardChoice(si, li, ii) {
            const item = getProgramLessonItem(si, li, ii);
            const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
            if (item && container) container.innerHTML = renderInlineFlashcardEditor(si, li, ii, item);
        }

        function renderInlineHomeworkEditor(si, li, ii, item) {
            let libOptionsHtml = '<option value="">-- Chọn bài tập --</option>';

            if (contentLibrary['hw']) {
                contentLibrary['hw'].forEach(libItem => {
                    let safeName = escHtml(libItem.ten);
                    let sel = (libItem.id == item.sourceId) ? 'selected' : '';
                    libOptionsHtml += '<option value="' + libItem.id + '" data-name="' + safeName + '" ' + sel +
                        '>' + safeName + '</option>';
                });
            }

            let html = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); position:relative; margin-top:8px;">
        <h5 style="margin-top:0; font-weight:700; color:#1e293b; margin-bottom:16px;">
            <span style="background:#8b5cf6;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa fa-book"></i></span>
            Sửa Nội Dung Bài Tập Về Nhà
            <button type="button" class="btn btn-xs btn-default pull-right" onclick="closeInlineEditor(${si},${li},${ii})" style="border-radius:6px"><i class="fa fa-times"></i> Đóng</button>
        </h5>

        <div style="display:flex; justify-content:center; gap:20px; margin-bottom:15px; font-size:13px; font-weight:600; padding-bottom:15px; border-bottom:1px solid #e2e8f0;">
            <a href="javascript:void(0)" style="color:#2563eb" onclick="toggleInlineHwLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> Chọn bài tập từ thư viện</a>
            <span style="color:#94a3b8">|</span>
            <label style="color:#8b5cf6; cursor:pointer; margin:0; font-weight:600">
                <i class="fa fa-upload"></i> Upload từ máy (Tạo mới)
                <input type="file" style="display:none" accept=".doc,.docx,.pdf,.xls,.xlsx,.zip" onchange="handleInlineHomeworkUpload(this, ${si}, ${li}, ${ii})">
            </label>
        </div>

        <div id="inline-hw-lib-container-${si}-${li}-${ii}" style="display:none; margin-bottom:15px; background:#eff6ff; padding:15px; border-radius:8px; border:1px dashed #bfdbfe;">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:5px;">Chọn từ thư viện hệ thống</label>
            <div style="display:flex; gap:10px;">
                <select id="inline-hw-lib-select-${si}-${li}-${ii}" class="form-control" style="border-radius:8px; flex:1">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary" style="border-radius:8px;" onclick="applyInlineLibraryHw(${si},${li},${ii})">Thay đổi</button>
            </div>
            <small style="display:block; color:#64748b; margin-top:5px;">Lưu ý: Bạn có thể chọn bài tập khác để thay thế bài tập hiện tại.</small>
        </div>

        ${item.programCopy ? '<p style="font-size:13px;color:#475569;margin:0 0 12px">BTVN riêng của chương trình này. Bạn có thể sửa trực tiếp.</p>' : ''}
        ${item.autoSnapshot ? '<p style="font-size:13px;color:#475569;margin:0 0 12px">Bài tập đã lưu vào kho. Bạn có thể tạo bản riêng để chỉnh sửa cho chương trình này.</p>' : ''}
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px">
            <button type="button" class="btn btn-default" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:38px;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:600;line-height:1.2" onclick="toggleInlineCurrentContentPreview(${si},${li},${ii},'hw',this)"><i class="fa fa-eye"></i> Xem bản hiện tại</button>
            <button type="button" class="btn btn-primary" style="display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:600;line-height:1.2" onclick="createOrEnableProgramHomeworkCopy(${si},${li},${ii},this)">Tạo bản riêng</button>
        </div>
        <div id="inline-current-preview-${si}-${li}-${ii}" style="display:none;margin-bottom:14px"></div>
        ${item.programCopy ? `
            <div style="height:750px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#fff">
                <iframe title="Sửa bản sao bài tập" src="/admincp/center/bai-tap/${encodeURIComponent(item.sourceId)}/sua?embed=program&si=${si}&li=${li}&ii=${ii}&program_id={{ $editProgram->id ?? '' }}" style="width:100%;height:100%;border:0"></iframe>
            </div>
        ` : item.autoSnapshot ? '' : `
            <div style="padding:14px;border:1px solid #e9d5ff;border-radius:10px;background:#faf5ff;color:#6b21a8;font-size:12px;line-height:1.6">
                Bài tập này có thể đang được dùng ở nơi khác. Tạo bản riêng và gắn với chương trình trước khi sửa.
            </div>
        `}
    </div>
    `;
            return html;
        }

        function toggleInlineCurrentContentPreview(si, li, ii, kind, button) {
            const item = getProgramLessonItem(si, li, ii);
            const preview = document.getElementById('inline-current-preview-' + si + '-' + li + '-' + ii);

            if (!item?.sourceId || !preview) return;

            if (preview.style.display !== 'none') {
                preview.style.display = 'none';
                preview.innerHTML = '';
                button.innerHTML = '<i class="fa fa-eye"></i> Xem bản hiện tại';
                return;
            }

            const sourceId = encodeURIComponent(item.sourceId);
            const url = kind === 'hw'
                ? '/admincp/center/bai-tap/' + sourceId + '/lam-thu?preview=1'
                : '/admincp/center/thi/' + sourceId + '/preview-student';

            preview.innerHTML = '<iframe title="Xem bản hiện tại" src="' + url + '" style="display:block;width:100%;height:680px;border:1px solid #e2e8f0;border-radius:10px;background:#fff"></iframe>';
            preview.style.display = 'block';
            button.innerHTML = '<i class="fa fa-times"></i> Đóng bản xem';
        }

        function createOrEnableProgramHomeworkCopy(si, li, ii, button) {
            const item = getProgramLessonItem(si, li, ii);

            if (item?.programCopy) {
                enableInlineProgramQuestionEditing(si, li, ii, button);
                return;
            }

            copyInlineHomeworkForProgram(si, li, ii, button);
        }

        function enableInlineProgramQuestionEditing(si, li, ii, button) {
            const item = getProgramLessonItem(si, li, ii);
            if (!item?.sourceId || button.disabled) return;

            button.disabled = true;
            button.textContent = 'Đang bật chỉnh sửa...';
            requestProgramQuestionEditing(item.sourceId).then(() => {
                const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);
                const editor = container?.querySelector('iframe[title="Sửa bản sao bài tập"]');
                if (editor) editor.src = editor.src;
                button.disabled = false;
                button.textContent = 'Tạo bản riêng';
                showWzNotice('Đã bật chỉnh sửa riêng cho bài tập này. Câu hỏi chỉ lưu trong chương trình.', 'success');
            }).catch(error => {
                button.disabled = false;
                button.textContent = 'Tạo bản riêng';
                showStep2Notice('Không thể bật chỉnh sửa câu hỏi', error.message);
            });
        }

        function requestProgramQuestionEditing(homeworkId) {
            return fetch('/admincp/center/bai-tap/chuong-trinh/cau-hoi', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '',
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify({ homework_id: Number(homeworkId), enable_editing: true })
            }).then(response => response.json().then(data => {
                if (!response.ok || !data.success) throw new Error(data.error || 'Không bật được chỉnh sửa câu hỏi.');
                return data;
            }));
        }

        function copyInlineHomeworkForProgram(si, li, ii, button) {
            const programId = Number(@json($editProgram->id ?? 0));
            const item = getProgramLessonItem(si, li, ii);

            if (!programId) {
                showStep2Notice('Lưu chương trình trước', 'Hãy lưu chương trình rồi mở lại để tạo bản sao bài tập riêng.');
                return;
            }

            if (!item?.sourceId || button.disabled) return;

            button.disabled = true;
            button.textContent = 'Đang tạo bản riêng...';

            fetch('/admincp/center/chuong-trinh/' + programId + '/bai-tap/' + encodeURIComponent(item.sourceId) + '/sao-chep', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '',
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify(programSnapshotPosition(si, li, ii))
            }).then(response => response.json().then(data => {
                if (!response.ok || !data.success) throw new Error(data.error || 'Không tạo được bản sao bài tập.');

                return data;
            })).then(data => requestProgramQuestionEditing(data.id).then(() => data)).then(data => {
                const originalId = item.sourceId;
                item.sourceId = String(data.id);
                item.name = data.ten;
                item.programCopy = true;
                item.autoSnapshot = false;
                item.snapshotSourceId = originalId;
                renderSubjects();
                saveWizardDraft();

                const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);

                if (container) {
                    container.style.display = 'block';
                    container.innerHTML = renderInlineHomeworkEditor(si, li, ii, item);
                }

                showWzNotice('Bản riêng đã gắn với chương trình. Bạn có thể sửa bài tập ngay.', 'success');
            }).catch(error => {
                button.disabled = false;
                button.textContent = 'Tạo bản riêng';
                showStep2Notice('Không thể sao chép bài tập', error.message);
            });
        }

        function toggleInlineHwLibrarySelect(si, li, ii) {
            let libBox = document.getElementById('inline-hw-lib-container-' + si + '-' + li + '-' + ii);
            libBox.style.display = libBox.style.display === 'none' ? 'block' : 'none';
        }

        function applyInlineLibraryHw(si, li, ii) {
            let select = document.getElementById('inline-hw-lib-select-' + si + '-' + li + '-' + ii);

            if (!select.value) return alert('Vui lòng chọn một bài tập từ thư viện');

            let opt = select.options[select.selectedIndex];
            let newId = select.value;
            let newName = opt.dataset.name;
            let item = subjects[si].lessons[li].items[ii];
            item.sourceId = newId;
            item.name = newName;
            item.programCopy = false;
            item.autoSnapshot = false;
            item.snapshotSourceId = '';

            renderSubjects();
            alert('Đã đổi sang bài tập: ' + newName);
            saveWizardDraft();
        }

        function handleInlineHomeworkUpload(input, si, li, ii) {
            if (!input.files || !input.files[0]) return;

            let file = input.files[0];
            let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector(
                'input[name="_token"]')?.value;
            let fd = new FormData();
            fd.append('_token', csrfToken);
            fd.append('ten', file.name.split('.').slice(0, -1).join('.'));
            fd.append('loai_bai_tap', 'file');
            fd.append('files[0][file]', file);
            fd.append('files[0][ghi_chu]', '');

            if (subjects[si] && subjects[si].id) {
                fd.append('monhoc_id', subjects[si].id);
            }

            fd.append('program_id', "{{ $editProgram->id ?? '' }}");
            if (@json((bool)($editProgram->id ?? false))) {
                fd.append('create_program_snapshot', '1');
            }
            fetch('/admincp/center/bai-tap/them-ajax', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: fd
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) throw new Error(data.error);

                    if (!data.id) throw new Error('Không nhận được ID bài tập.');

                    let item = subjects[si].lessons[li].items[ii];
                    item.sourceId = String(data.id);
                    item.name = data.ten;
                    item.programCopy = !!data.original_id;
                    item.autoSnapshot = !data.original_id;
                    item.snapshotSourceId = data.original_id ? String(data.original_id) : '';

                    if (!contentLibrary['hw']) contentLibrary['hw'] = [];

                    contentLibrary['hw'].push({
                        id: String(data.original_id || data.id),
                        ten: data.ten
                    });

                    alert('Upload thành công! Đã tạo bài tập mới từ file của bạn.');
                    closeInlineEditor(si, li, ii);
                    renderSubjects();
                    saveWizardDraft();
                })
                .catch(err => {
                    alert('Lỗi upload: ' + err.message);
                });

            input.value = '';
        }

        function escHtml(str) {
            return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g,
                '&quot;');
        }

        function closeInlineEditor(si, li, ii) {
            let container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);

            if (container) {
                container.style.display = 'none';
                container.innerHTML = '';
            }
            const viewButton = document.querySelector('[data-curr-view-flashcard="' + si + ':' + li + ':' + ii + '"], [data-curr-view-dialogue="' + si + ':' + li + ':' + ii + '"], [data-curr-view-vocabulary="' + si + ':' + li + ':' + ii + '"]');
            if (viewButton) viewButton.style.display = '';
        }

        function renderInlineExamEditor(si, li, ii, item) {
            let libOptionsHtml = '<option value="">-- Chọn đề thi --</option>';
            let itemType = String(item.type || '').toLowerCase();
            let examLibs = itemType === 'center_exam' ? (contentLibrary['center_exam'] || []) : (contentLibrary['exam'] ||
            []);

            examLibs.forEach(libItem => {
                let safeName = escHtml(libItem.ten);
                let sel = (libItem.id == item.sourceId) ? 'selected' : '';
                libOptionsHtml += '<option value="' + libItem.id + '" data-name="' + safeName + '" ' + sel + '>' +
                    safeName + '</option>';
            });

            let html = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); position:relative; margin-top:8px;">
        <h5 style="margin-top:0; font-weight:700; color:#1e293b; margin-bottom:16px;">
            <span style="background:#ef4444;color:#fff;border-radius:50%;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;margin-right:8px;font-size:12px"><i class="fa fa-file-text-o"></i></span>
            Chỉnh sửa hoặc thay đề thi
            <button type="button" class="btn btn-xs btn-default pull-right" onclick="closeInlineEditor(${si},${li},${ii})" style="border-radius:6px"><i class="fa fa-times"></i> Đóng</button>
        </h5>

        <div style="display:flex; justify-content:center; gap:20px; margin-bottom:15px; font-size:13px; font-weight:600; padding-bottom:15px; border-bottom:1px solid #e2e8f0;">
            <a href="javascript:void(0)" style="color:#2563eb" onclick="toggleInlineExamLibrarySelect(${si},${li},${ii})"><i class="fa fa-list"></i> Chọn đề thi từ thư viện</a>

        </div>

        <div id="inline-exam-lib-container-${si}-${li}-${ii}" style="display:none; margin-bottom:15px; background:#eff6ff; padding:15px; border-radius:8px; border:1px dashed #bfdbfe;">
            <label style="font-size:12px; font-weight:600; color:#1e40af; display:block; margin-bottom:5px;">Chọn từ thư viện hệ thống</label>
            <div style="display:flex; gap:10px;">
                <select id="inline-exam-lib-select-${si}-${li}-${ii}" class="form-control" style="border-radius:8px; flex:1">
                    ${libOptionsHtml}
                </select>
                <button type="button" class="btn btn-primary" style="border-radius:8px;" onclick="applyInlineLibraryExam(${si},${li},${ii})">Thay đổi</button>
            </div>
            <small style="display:block; color:#64748b; margin-top:5px;">Lưu ý: Bạn có thể chọn đề thi khác để thay thế đề thi hiện tại.</small>
        </div>

        ${itemType === 'center_exam' ? `
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px">
                <button type="button" class="btn btn-default" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:38px;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:600;line-height:1.2" onclick="toggleInlineCurrentContentPreview(${si},${li},${ii},'exam',this)"><i class="fa fa-eye"></i> Xem bản hiện tại</button>
                ${item.programCopy ? '' : `<button type="button" class="btn btn-primary" style="display:inline-flex;align-items:center;justify-content:center;min-height:38px;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:600;line-height:1.2" onclick="copyInlineExamForProgram(${si},${li},${ii},this)">Tạo bản riêng và sửa</button>`}
            </div>
            <div id="inline-current-preview-${si}-${li}-${ii}" style="display:none;margin-bottom:14px"></div>
            ${item.programCopy ? `
            <p style="font-size:12px;color:#475569;margin:0 0 12px;">Đây là bản riêng đã gắn với chương trình. Các thay đổi không sửa đề gốc.</p>
            <div style="height:800px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#fff">
                <iframe title="Sửa bản sao đề thi" src="/admincp/center/thi/${encodeURIComponent(item.sourceId)}?embed=program&si=${si}&li=${li}&ii=${ii}" style="width:100%;height:100%;border:0"></iframe>
            </div>
        ` : `
            <div style="padding:14px;border:1px solid #e9d5ff;border-radius:10px;background:#faf5ff;color:#6b21a8;font-size:12px;line-height:1.6">
                Đề thi này có thể đang được dùng ở nơi khác. Tạo bản riêng và gắn với chương trình trước khi sửa.
            </div>
        `}` : `
            <p style="font-size:12px;color:#64748b;margin:0;">Đề thi cũ là tài nguyên dùng chung. Bạn có thể chọn đề khác hoặc tạo đề mới trong kho để thay thế.</p>
        `}
    </div>
    `;
            return html;
        }

        function copyInlineExamForProgram(si, li, ii, button) {
            const programId = Number(@json($editProgram->id ?? 0));
            const item = getProgramLessonItem(si, li, ii);

            if (!programId) {
                showStep2Notice('Lưu chương trình trước', 'Hãy lưu chương trình rồi mở lại để tạo bản sao đề thi riêng.');
                return;
            }

            if (!item?.sourceId || button.disabled) return;

            button.disabled = true;
            button.textContent = 'Đang tạo bản riêng...';

            fetch('/admincp/center/chuong-trinh/' + programId + '/de-thi/' + encodeURIComponent(item.sourceId) + '/sao-chep', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value || '',
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify(programSnapshotPosition(si, li, ii))
            }).then(response => response.json().then(data => {
                if (!response.ok || !data.success) throw new Error(data.error || 'Không tạo được bản sao đề thi.');

                return data;
            })).then(data => {
                item.sourceId = String(data.id);
                item.name = data.title;
                item.programCopy = true;
                contentLibrary.center_exam.push({ id: data.id, ten: data.title });
                renderSubjects();
                saveWizardDraft();

                const container = document.getElementById('inline-edit-' + si + '-' + li + '-' + ii);

                if (container) {
                    container.style.display = 'block';
                    container.innerHTML = renderInlineExamEditor(si, li, ii, item);
                }

                showWzNotice('Bản riêng đã gắn với chương trình. Bạn có thể sửa đề thi ngay.', 'success');
            }).catch(error => {
                button.disabled = false;
                button.textContent = 'Tạo bản riêng và sửa';
                showStep2Notice('Không thể sao chép đề thi', error.message);
            });
        }

        function toggleInlineExamLibrarySelect(si, li, ii) {
            let libBox = document.getElementById('inline-exam-lib-container-' + si + '-' + li + '-' + ii);
            libBox.style.display = libBox.style.display === 'none' ? 'block' : 'none';
        }

        function applyInlineLibraryExam(si, li, ii) {
            let select = document.getElementById('inline-exam-lib-select-' + si + '-' + li + '-' + ii);

            if (!select.value) return alert('Vui lòng chọn một đề thi!');

            let opt = select.options[select.selectedIndex];
            let newId = select.value;
            let newName = opt.dataset.name;
            let item = subjects[si].lessons[li].items[ii];
            item.sourceId = newId;
            item.name = newName;
            item.programCopy = false;

            renderSubjects();
            alert('Đã đổi sang đề thi: ' + newName);
            saveWizardDraft();
        }

        function toggleInlineLibrarySelect(si, li, ii) {
            let libBox = document.getElementById('inline-gen-lib-container-' + si + '-' + li + '-' + ii);
            
            if (!libBox) return;
            
            let isHidden = libBox.style.display === 'none';
            libBox.style.display = isHidden ? 'block' : 'none';
            
            if (isHidden && window.CenterFormSelect) {
                let sel = document.getElementById('inline-gen-lib-select-' + si + '-' + li + '-' + ii);
                
                if (sel) window.CenterFormSelect.sync(sel);
            }
        }

        function applyInlineLibraryFile(si, li, ii) {
            let select = document.getElementById('inline-gen-lib-select-' + si + '-' + li + '-' + ii);
            let urlInput = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii);
            let nameInput = document.getElementById('inline-gen-name-' + si + '-' + li + '-' + ii);

            if (!select || !select.value) return alert('Vui lòng chọn một file từ thư viện');

            let opt = select.options[select.selectedIndex];
            let selectedUrl = opt.dataset.url || '';
            let selectedName = opt.dataset.name || opt.textContent || selectedUrl;
            if (!selectedUrl) return showStep2Notice('Thiếu đường dẫn', 'Nội dung đã chọn chưa có link để xem trước.');

            if (urlInput) {
                urlInput.value = selectedUrl;
                urlInput.dataset.sourceId = select.value;
            }
            if (nameInput) nameInput.value = selectedName;

            let previewBox = document.getElementById('inline-gen-preview-box-' + si + '-' + li + '-' + ii);
            if (previewBox) {
                previewBox.innerHTML = '';
                previewBox.style.display = 'none';
            }

            document.getElementById('inline-gen-lib-container-' + si + '-' + li + '-' + ii).style.display = 'none';
        }

        function saveInlineGeneric(si, li, ii) {
            let item = getProgramLessonItem(si, li, ii);
            if (!item) return showStep2Notice('Không tìm thấy nội dung', 'Vui lòng tải lại trang và thử lại.');
            let newName = document.getElementById('inline-gen-name-' + si + '-' + li + '-' + ii).value.trim();
            let urlInput = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii);
            let newUrl = urlInput.value.trim();

            if (!newName) return showStep2Notice('Thiếu thông tin', 'Vui lòng nhập tên bài học/nội dung.');

            if (!newUrl) return showStep2Notice('Thiếu thông tin', 'Vui lòng nhập link URL nội dung.');

            item.name = newName;
            item.url = newUrl;
            item.cloudUrl = newUrl;
            if (urlInput.dataset.sourceId) item.sourceId = urlInput.dataset.sourceId;

            if (item.type === 'video') {
                let isPreviewAllowed = document.getElementById('inline-gen-preview-allowed-' + si + '-' + li + '-' + ii)
                    .checked;
                let newDesc = document.getElementById('inline-gen-desc-' + si + '-' + li + '-' + ii).value.trim();

                item.convert_link = true;
                item.cho_phep_xem_truoc = isPreviewAllowed;
                item.mo_ta = newDesc;
            }

            if (item.sourceId && ['video', 'audio', 'scorm', 'xapi'].includes(item.type)) {
                let isYouTube = newUrl.includes('youtube.com') || newUrl.includes('youtu.be');
                let stType = isYouTube ? 'public' : 'r2';
                let fd = new FormData();

                fd.append('_token', document.querySelector('input[name="_token"]').value);
                fd.append('ten', newName);
                fd.append('url', newUrl);
                fd.append('loai', item.type);
                fd.append('storage_type', stType);

                if (item.mo_ta) {
                    fd.append('mo_ta', item.mo_ta);
                }

                fetch('/admincp/center/bai-giang/' + item.sourceId + '/sua', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: fd
                }).catch(err => console.error('Error updating library data:', err));
            }

            renderSubjects();
            saveWizardDraft();
        }

        function getSimpleVideoEmbedUrl(url) {
            try {
                let parsed = new URL(url, window.location.origin);
                let host = parsed.hostname.toLowerCase();
                let path = parsed.pathname.replace(/^\/+/, '');

                if (host.includes('youtu.be')) return 'https://www.youtube-nocookie.com/embed/' + (path.split('/')[0] ||
                    '') + '?autoplay=1';

                if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
                    let v = parsed.searchParams.get('v') || path.split('/')[1] || '';
                    
                    return 'https://www.youtube-nocookie.com/embed/' + v + '?autoplay=1';
                }

                if (host.includes('vimeo.com')) {
                    let m = path.match(/(?:video\/)?(\d+)/);

                    if (m) return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
                }

                return '';
            } catch (e) {
                return '';
            }
        }

        function previewInlineGeneric(si, li, ii, type) {
            let url = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii).value.trim();
            let box = document.getElementById('inline-gen-preview-box-' + si + '-' + li + '-' + ii);

            if (!url) return showStep2Notice('Thiếu link URL', 'Vui lòng nhập link đường dẫn trước khi xem thử.');

            if (type === 'video' && window.CurriculumEditor && window.CurriculumEditor.renderPreviewForUrl) {
                window.CurriculumEditor.renderPreviewForUrl(url, type, box);
            } else if (type === 'video') {
                box.style.display = 'block';
                let embedUrl = getSimpleVideoEmbedUrl(url);

                if (embedUrl) {
                    box.innerHTML = '<div style="position:relative;padding-top:56.25%;width:100%;"><iframe src="' +
                        embedUrl +
                        '" style="position:absolute;inset:0;width:100%;height:100%;border:none;border-radius:8px" allowfullscreen></iframe></div>';
                } else {
                    box.innerHTML =
                        '<video controls style="width:100%;border-radius:8px;background:#000;max-height:400px" preload="metadata"><source src="' +
                        url + '"></video>';
                }
            } else if (type === 'audio') {
                box.style.display = 'block';
                box.innerHTML = '<audio controls style="width:100%"><source src="' + url + '"></audio>';
            } else if (type === 'doc') {
                box.style.display = 'block';

                if (url.toLowerCase().endsWith('.pdf')) {
                    let pdfUrl = url.includes('#') ? url : url + '#toolbar=0';
                    box.innerHTML = '<iframe src="' + pdfUrl +
                        '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
                } else {
                    let viewerUrl = 'https://docs.google.com/gview?url=' + encodeURIComponent(url) + '&embedded=true';
                    box.innerHTML = '<iframe src="' + viewerUrl +
                        '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
                }
            } else {
                box.style.display = 'block';
                box.innerHTML = '<iframe src="' + url +
                    '" style="width:100%;height:600px;border:none;border-radius:8px;background:#fff"></iframe>';
            }
        }

        let modalBtItemIndex = 1;
        let modalBtFileIndex = 1;
        let modalEditors = {};
        let btItemIndex = 0;
        let btFileIndex = 0;
        let editors = {};
        let homeworkRecentlyRemovedKeys = new Set();
        let visibleHomeworkQuestions = [];
        let homeworkBulkSelectionBusy = false;
        let homeworkSelectionToastTimer;
        window._questionPickerFilter = 'all';

        function initEditors() {
            if (typeof ClassicEditor !== 'undefined') {
                const textareas = document.querySelectorAll('#btItemsContainer textarea');

                textareas.forEach(ta => {
                    if (!editors[ta.id]) {
                        ClassicEditor.create(document.getElementById(ta.id))
                            .then(editor => {
                                editors[ta.id] = editor;
                            })
                            .catch(error => console.error(error));
                    }
                });
            }
        }

        function addBtItem() {
            const uid = Date.now() + '_' + btItemIndex++;
            const html = `
                        <div class="bt-item-row" id="row_item_${uid}" style="background:#fff;padding:16px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:12px">
                            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                                <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội dung mới</span>
                                <button type="button" class="bt-icon-delete-btn" title="Xóa nội dung" onclick="removeBtItem('${uid}')"><i class="fa fa-trash"></i></button>
                            </div>
                            <textarea name="items[${uid}][noi_dung]" id="editor_${uid}" class="form-control" rows="3"></textarea>
                            <input type="text" name="items[${uid}][ghi_chu]" class="form-control" placeholder="Ghi chú thêm cho nội dung này (không bắt buộc)..." style="margin-top:10px;border-radius:8px;font-size:12px">
                        </div>
                    `;
            document.getElementById('btItemsContainer').insertAdjacentHTML('beforeend', html);

            if (typeof ClassicEditor !== 'undefined') {
                ClassicEditor.create(document.getElementById('editor_' + uid))
                    .then(editor => {
                        editors['editor_' + uid] = editor;
                    })
                    .catch(error => console.error(error));
            }
        }

        function removeBtItem(uid) {
            if (editors['editor_' + uid]) {
                editors['editor_' + uid].destroy();
                delete editors['editor_' + uid];
            }

            const row = document.getElementById('row_item_' + uid);

            if (row) row.remove();
        }

        function addBtFile() {
            const uid = Date.now() + '_' + btFileIndex++;
            const filePicker = window.CenterFormFile.createHtml({
                id: `homework_file_${uid}`,
                name: `files[${uid}][file]`,
                accept: '.pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip,.rar,.ppt,.pptx',
                chooseLabel: 'Chọn tệp',
                emptyLabel: 'Chưa chọn tệp',
                inputAttrs: { required: 'required' },
            });
            const html = `
                        <div class="bt-file-row" id="row_file_${uid}">
                            <div class="bt-file-picker">${filePicker}</div>
                            <input type="text" name="files[${uid}][ghi_chu]" class="form-control" placeholder="Mô tả ngắn gọn về file...">
                            <button type="button" class="bt-icon-delete-btn bt-file-delete" title="Xóa file" onclick="document.getElementById('row_file_${uid}').remove()"><i class="fa fa-trash"></i></button>
                        </div>
                    `;
            document.getElementById('btFilesContainer').insertAdjacentHTML('beforeend', html);
            window.CenterFormFile.bind(document.getElementById(`row_file_${uid}`));
        }

        function getHomeworkMode() {
            return document.querySelector('#formCreateHw input[name="loai_bai_tap"]:checked')?.value || 'file';
        }

        function roundQuizValue(value) {
            return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
        }

        function updatePassScorePreview() {
            const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
            const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
            const hint = document.getElementById('homeworkPassHint');

            if (!hint) return;

            if (!(totalScore > 0)) {
                hint.textContent = 'Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.';
                return;
            }

            const passScore = roundQuizValue(totalScore * Math.max(0, Math.min(100, passPercent)) / 100);
            hint.textContent =
                `Điểm đạt tối thiểu: ${passScore} / ${roundQuizValue(totalScore)} điểm (${Math.max(0, Math.min(100, passPercent))}%).`;
        }

        function detectQuizQuestionTypeCounts() {
            const cards = Array.from(document.querySelectorAll('#btQuestionsContainer .q-compact-card'));
            let objective = 0;
            let essay = 0;

            cards.forEach(card => {
                const objectiveCount = parseInt(card.getAttribute('data-objective-count') || '0', 10);
                const essayCount = parseInt(card.getAttribute('data-essay-count') || '0', 10);
                objective += Number.isNaN(objectiveCount) ? 0 : objectiveCount;
                essay += Number.isNaN(essayCount) ? 0 : essayCount;
            });

            return {
                total: objective + essay,
                objective,
                essay
            };
        }

        function showHomeworkSelectionToast(message, removed = false, undo = null) {
            let host = document.getElementById('btHomeworkToastHost');

            if (!host) {
                host = document.createElement('div');
                host.id = 'btHomeworkToastHost';
                host.className = 'bt-homework-toast-host';
                host.setAttribute('aria-live', 'polite');
                document.documentElement.appendChild(host);
            }

            let toast = document.getElementById('btHomeworkSelectionToast');

            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'btHomeworkSelectionToast';
                toast.setAttribute('role', 'status');
                host.appendChild(toast);
            }

            toast.className = `bt-homework-toast${removed ? ' bt-homework-toast--removed' : ''}`;
            toast.replaceChildren();
            const label = document.createElement('span');
            label.textContent = message;
            toast.appendChild(label);

            if (undo) {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = 'Hoàn tác';
                button.addEventListener('click', () => {
                    toast.remove();
                    undo();
                }, { once: true });
                toast.appendChild(button);
            }

            clearTimeout(homeworkSelectionToastTimer);
            homeworkSelectionToastTimer = setTimeout(() => toast.remove(), 5000);
        }

        function refreshHomeworkBankStates() {
            document.querySelectorAll('#qSearchResults [data-question-source][data-question-id]').forEach(button => {
                const source = button.dataset.questionSource;
                const key = `${source}_${button.dataset.questionId}`;
                const ref = button.dataset.questionRef;
                const selectedAsChild = source === 'group_item' && ref && Array.from(document.querySelectorAll('#btQuestionsContainer [data-group-child="1"]'))
                    .some(child => child.dataset.childRefId === ref);
                const selected = Boolean(document.getElementById(`q_row_${key}`)) || selectedAsChild;
                const label = button.querySelector('span');

                button.disabled = selected;
                button.setAttribute('aria-pressed', selected ? 'true' : 'false');
                if (label) label.textContent = selected ? 'Đã chọn' : (homeworkRecentlyRemovedKeys.has(key) ? 'Chọn lại' : (button.classList.contains('bt-select-whole-group') ? 'Chọn cả nhóm' : (source === 'group' ? 'Chọn nhóm' : 'Chọn')));
            });

            refreshHomeworkBulkActions();
        }

        function isHomeworkQuestionSelected(question) {
            return Boolean(document.getElementById(`q_row_${getQuestionRowKey(question)}`));
        }

        function refreshHomeworkBulkActions() {
            const selectButton = document.getElementById('qSelectVisible');
            const deselectButton = document.getElementById('qDeselectVisible');
            const summary = document.getElementById('qBulkSummary');

            if (!selectButton || !deselectButton || !summary) return;

            const total = visibleHomeworkQuestions.length;
            const selected = visibleHomeworkQuestions.filter(isHomeworkQuestionSelected).length;
            const remaining = total - selected;

            selectButton.disabled = homeworkBulkSelectionBusy || remaining === 0;
            deselectButton.disabled = homeworkBulkSelectionBusy || selected === 0;
            selectButton.querySelector('span').textContent = homeworkBulkSelectionBusy
                ? 'Đang chọn câu hỏi...'
                : `Chọn tất cả đang hiển thị${remaining ? ` (${remaining})` : ''}`;
            deselectButton.querySelector('span').textContent = `Bỏ chọn đang hiển thị${selected ? ` (${selected})` : ''}`;
            summary.textContent = total
                ? `${selected}/${total} kết quả đang hiển thị đã được chọn.`
                : 'Không có kết quả đang hiển thị để thao tác.';
        }

        async function selectVisibleHomeworkQuestions() {
            const questions = visibleHomeworkQuestions.filter(question => !isHomeworkQuestionSelected(question));

            if (!questions.length || homeworkBulkSelectionBusy) return;

            homeworkBulkSelectionBusy = true;
            refreshHomeworkBulkActions();
            let added = 0;
            let failed = 0;

            for (const question of questions) {
                try {
                    let selectedQuestion = question;

                    if (isQuestionGroupItem(question) && (!Array.isArray(question.children) || !question.children.length)) {
                        selectedQuestion = await fetchQuestionDetails(question.id, 'group');
                    }

                    const result = await addQuestionToBt(selectedQuestion, { silent: true });

                    if (result?.added) added++;
                } catch (error) {
                    console.error(error);
                    failed++;
                }
            }

            homeworkBulkSelectionBusy = false;
            refreshHomeworkSelectionUI();
            const total = detectQuizQuestionTypeCounts().total;
            const failureMessage = failed ? ` ${failed} mục không thể tải.` : '';
            showHomeworkSelectionToast(`Đã thêm ${added} mục từ kết quả đang hiển thị. Hiện có ${total} câu.${failureMessage}`);
        }

        function deselectVisibleHomeworkQuestions() {
            if (homeworkBulkSelectionBusy) return;

            const rows = visibleHomeworkQuestions
                .map(question => document.getElementById(`q_row_${getQuestionRowKey(question)}`))
                .filter(Boolean);

            if (!rows.length) return;

            const before = detectQuizQuestionTypeCounts().total;
            rows.forEach(row => row.remove());

            if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();

            updateQuizConfigSummary();
            refreshHomeworkSelectionUI();
            const total = detectQuizQuestionTypeCounts().total;
            showHomeworkSelectionToast(`Đã bỏ ${rows.length} mục (${Math.max(0, before - total)} câu) trong kết quả đang hiển thị. Hiện còn ${total} câu.`, true);
        }

        function refreshHomeworkSelectionUI() {
            const container = document.getElementById('btQuestionsContainer');

            if (!container) return;

            const cards = Array.from(container.querySelectorAll(':scope > .q-compact-card'));
            const count = cards.reduce((total, card) => total + Number(card.dataset.objectiveCount || 0) + Number(card.dataset.essayCount || 0), 0);
            const itemCount = document.getElementById('btSelectedItemCount');
            const questionCount = document.getElementById('btSelectedQuestionCount');
            const selectedTab = document.getElementById('btQuestionSelectedTab');
            const empty = document.getElementById('btSelectedEmpty');

            if (itemCount) itemCount.textContent = `${cards.length} mục`;
            if (questionCount) questionCount.textContent = `${count} câu hỏi`;
            if (selectedTab) selectedTab.textContent = `Đã chọn (${count})`;
            if (empty) empty.style.display = cards.length ? 'none' : 'block';

            cards.forEach(card => {
                if (card.classList.contains('bt-selected-card')) return;

                card.classList.add('bt-selected-card', 'is-collapsed');
                const header = card.querySelector('.q-compact-header');
                const remove = header?.querySelector('.q-compact-del');

                if (!header || !remove) return;

                const summary = document.createElement('span');
                summary.className = 'bt-selected-summary';
                summary.textContent = (card.querySelector('.q-compact-content')?.textContent || '').replace(/\s+/g, ' ').trim() || 'Câu hỏi chưa có nội dung';
                summary.title = summary.textContent;
                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'bt-selected-detail-toggle';
                toggle.textContent = 'Chi tiết';
                toggle.setAttribute('aria-expanded', 'false');
                toggle.addEventListener('click', () => {
                    const expanded = card.classList.toggle('is-collapsed') === false;
                    toggle.textContent = expanded ? 'Thu gọn' : 'Chi tiết';
                    toggle.setAttribute('aria-expanded', String(expanded));
                });
                header.insertBefore(summary, remove);
                header.insertBefore(toggle, remove);
            });

            refreshHomeworkBankStates();
        }

        function switchHomeworkQuestionTab(tab) {
            const bank = tab === 'bank';
            const bankPanel = document.getElementById('btQuestionBankPanel');
            const selectedPanel = document.getElementById('btQuestionSelectedPanel');
            const picker = document.getElementById('questionPicker');
            const bankTab = document.getElementById('btQuestionBankTab');
            const selectedTab = document.getElementById('btQuestionSelectedTab');

            if (!bankPanel || !selectedPanel || !picker) return;

            bankPanel.style.display = bank ? 'block' : 'none';
            selectedPanel.style.display = bank ? 'none' : 'block';
            picker.style.display = bank ? 'block' : 'none';
            bankTab.classList.toggle('is-active', bank);
            selectedTab.classList.toggle('is-active', !bank);
            bankTab.setAttribute('aria-selected', String(bank));
            selectedTab.setAttribute('aria-selected', String(!bank));
            document.getElementById('toggleQuestionPickerButton')?.setAttribute('aria-expanded', String(bank));

            if (bank && !picker.dataset.loaded) {
                picker.dataset.loaded = '1';
                updateQuestionFilterButtons();
                searchQuestions(document.getElementById('qSearchInput')?.value || '');
            }
        }

        function bindHomeworkSelectionUI(panel) {
            homeworkRecentlyRemovedKeys = new Set();
            visibleHomeworkQuestions = [];
            homeworkBulkSelectionBusy = false;
            panel.querySelector('#btQuestionsContainer')?.addEventListener('click', event => {
                const remove = event.target.closest('.q-compact-del');

                if (!remove) return;

                const card = remove.closest('.q-compact-card');
                const child = remove.closest('[data-group-child="1"]');

                if (!card) return;

                const cardParent = card.parentNode;
                const cardNext = card.nextSibling;
                const childParent = child?.parentNode;
                const childNext = child?.nextSibling;
                const key = child?.dataset.childRefId
                    ? `group_item_g_${child.dataset.childRefId.replace(':', '_')}`
                    : card.id.replace(/^q_row_/, '');
                const label = child
                    ? (child.querySelector('.q-compact-child-title')?.textContent || 'câu con').replace(/\s+/g, ' ').trim()
                    : (card.querySelector('.q-compact-content')?.textContent || 'câu hỏi').replace(/\s+/g, ' ').trim();
                const before = detectQuizQuestionTypeCounts().total;

                setTimeout(() => {
                    if (child ? child.isConnected : card.isConnected) return;

                    homeworkRecentlyRemovedKeys.add(key);
                    refreshHomeworkSelectionUI();
                    const removedCount = Math.max(1, before - detectQuizQuestionTypeCounts().total);
                    showHomeworkSelectionToast(`Đã bỏ ${label.slice(0, 48)}${label.length > 48 ? '…' : ''} (${removedCount} câu).`, true, () => {
                        if (!card.isConnected) cardParent.insertBefore(card, cardNext?.isConnected ? cardNext : null);
                        if (child && !child.isConnected) childParent.insertBefore(child, childNext?.isConnected ? childNext : null);
                        if (child && typeof updateGroupCardCounts === 'function') updateGroupCardCounts(card);
                        if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
                        updateQuizConfigSummary();
                        homeworkRecentlyRemovedKeys.delete(key);
                        refreshHomeworkSelectionUI();
                        showHomeworkSelectionToast('Đã hoàn tác thao tác bỏ câu hỏi.');
                    });
                }, 0);
            }, true);
            refreshHomeworkSelectionUI();
        }

        function syncQuizPublishMode(summary) {
            const publishSelect = document.getElementById('quiz_result_publish_mode');
            const hint = document.getElementById('quizPublishModeHint');

            if (!publishSelect) return;

            const hasEssay = summary.essay > 0;
            const afterManualOption = publishSelect.querySelector('option[value="after_manual_grade"]');
            const autoOption = publishSelect.querySelector('option[value="immediate_auto"]');
            const manualOption = publishSelect.querySelector('option[value="manual_publish"]');

            if (afterManualOption) afterManualOption.disabled = !hasEssay;

            if (autoOption) autoOption.disabled = hasEssay;

            if (manualOption) manualOption.disabled = false;

            if (hasEssay) {
                if (publishSelect.value === 'immediate_auto') publishSelect.value = 'after_manual_grade';
            } else {
                if (publishSelect.value === 'after_manual_grade') publishSelect.value = 'manual_publish';
            }

            if (hint) {
                hint.textContent = hasEssay ?
                    'Bài có câu chấm tay: chọn công bố sau khi chấm xong hoặc để giáo viên tự chọn lúc lưu điểm.' :
                    'Với bài chỉ có câu trắc nghiệm tự động, bạn có thể chọn hiển thị ngay sau khi nộp hoặc chờ công bố.';
            }
        }

        function updateQuizConfigSummary(changedField = null) {
            const summary = detectQuizQuestionTypeCounts();
            refreshHomeworkSelectionUI();
            const totalQuestionsInput = document.getElementById('quiz_total_questions');
            const totalScoreInput = document.getElementById('homework_total_score');
            const autoCountInput = document.getElementById('quiz_auto_question_count');
            const essayCountInput = document.getElementById('quiz_essay_question_count');
            const autoScoreInput = document.getElementById('quiz_auto_score_max');
            const essayScoreInput = document.getElementById('quiz_essay_score_max');
            const summaryText = document.getElementById('quizConfigSummaryText');

            if (totalQuestionsInput) totalQuestionsInput.value = summary.total;

            if (autoCountInput) autoCountInput.value = summary.objective;

            if (essayCountInput) essayCountInput.value = summary.essay;

            if (!totalScoreInput || !autoScoreInput || !essayScoreInput) {
                updatePassScorePreview();
                syncQuizPublishMode(summary);

                return summary;
            }

            const totalScore = roundQuizValue(parseFloat(totalScoreInput.value) || 0);
            const hasMixed = summary.objective > 0 && summary.essay > 0;
            autoScoreInput.disabled = summary.objective === 0;
            essayScoreInput.disabled = summary.essay === 0;
            autoScoreInput.style.background = summary.objective === 0 ? '#f8fafc' : '#fff';
            essayScoreInput.style.background = summary.essay === 0 ? '#f8fafc' : '#fff';

            if (summary.objective === 0) autoScoreInput.value = '';

            if (summary.essay === 0) essayScoreInput.value = '';

            if (summary.total === 0) {
                autoScoreInput.value = '';
                essayScoreInput.value = '';
            } else if (!hasMixed) {
                if (summary.objective > 0) {
                    autoScoreInput.value = totalScore > 0 ? totalScore : '';
                    essayScoreInput.value = '';
                } else {
                    autoScoreInput.value = '';
                    essayScoreInput.value = totalScore > 0 ? totalScore : '';
                }
            } else {
                const totalSafe = totalScore > 0 ? totalScore : summary.total;

                if (changedField === 'auto') {
                    const autoScore = roundQuizValue(parseFloat(autoScoreInput.value) || 0);
                    essayScoreInput.value = autoScore <= totalSafe ? roundQuizValue(totalSafe - autoScore) : '';
                } else if (changedField === 'essay') {
                    const essayScore = roundQuizValue(parseFloat(essayScoreInput.value) || 0);
                    autoScoreInput.value = essayScore <= totalSafe ? roundQuizValue(totalSafe - essayScore) : '';
                } else {
                    const currentAuto = parseFloat(autoScoreInput.value);
                    const currentEssay = parseFloat(essayScoreInput.value);
                    const shouldRedistribute = !(currentAuto > 0) || !(currentEssay > 0) || changedField === 'total';

                    if (shouldRedistribute) {
                        const autoScore = roundQuizValue(totalSafe * (summary.objective / summary.total));
                        autoScoreInput.value = autoScore;
                        essayScoreInput.value = roundQuizValue(totalSafe - autoScore);
                    } else if (currentAuto > 0 && !(currentEssay > 0)) {
                        essayScoreInput.value = roundQuizValue(totalSafe - currentAuto);
                    } else if (currentEssay > 0 && !(currentAuto > 0)) {
                        autoScoreInput.value = roundQuizValue(totalSafe - currentEssay);
                    }
                }
            }
            
            updatePassScorePreview();
            syncQuizPublishMode(summary);

            if (summaryText) {
                if (summary.total === 0) {
                    summaryText.textContent = 'Chưa có câu hỏi nào trong bài trắc nghiệm.';
                } else if (summary.objective > 0 && summary.essay > 0) {
                    summaryText.textContent =
                        `Bài trắc nghiệm hỗn hợp gồm ${summary.objective} câu tự động và ${summary.essay} câu chấm tay.`;
                } else if (summary.objective > 0) {
                    summaryText.textContent = `Bài trắc nghiệm tự động gồm ${summary.objective} câu.`;
                } else {
                    summaryText.textContent = `Bài trên hệ thống gồm ${summary.essay} câu cần chấm tay.`;
                }
            }

            return summary;
        }

        function syncHomeworkModeUI() {
            const mode = getHomeworkMode();
            const quizSection = document.getElementById('modeQuiz');
            const quizConfigPanel = document.getElementById('quizConfigPanel');

            if (quizConfigPanel) quizConfigPanel.style.display = mode === 'quiz' ? 'block' : 'none';
            if (quizSection) quizSection.style.display = mode === 'quiz' ? 'block' : 'none';

            if (mode === 'quiz') updateQuizConfigSummary();

            else updatePassScorePreview();
        }

        function showHomeworkValidationMessage(message) {
            if (typeof window.showCenterAlertModal === 'function') {
                window.showCenterAlertModal({ title: 'Cần kiểm tra BTVN', message, type: 'warning' });
                return;
            }

            showStep2Notice('Cần kiểm tra BTVN', message, 'warning');
        }

        function validateHomeworkForm() {
            const mode = getHomeworkMode();
            const summary = updateQuizConfigSummary();
            const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
            const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
            const autoScore = parseFloat(document.getElementById('quiz_auto_score_max')?.value || 0);
            const essayScore = parseFloat(document.getElementById('quiz_essay_score_max')?.value || 0);

            if (mode === 'file' && summary.total > 0) {
                showHomeworkValidationMessage('Bài tập dạng file không được tạo câu hỏi trắc nghiệm trên hệ thống.');
                return false;
            }

            if (mode === 'quiz' && summary.total === 0) {
                showHomeworkValidationMessage('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.');
                return false;
            }

            if (!(totalScore > 0)) {
                showHomeworkValidationMessage('Vui lòng cấu hình tổng số điểm của bài tập lớn hơn 0.');
                return false;
            }

            if (passPercent < 0 || passPercent > 100) {
                showHomeworkValidationMessage('Phần trăm đạt phải nằm trong khoảng từ 0 đến 100.');
                return false;
            }

            if (mode === 'quiz' && summary.objective > 0 && summary.essay > 0) {
                if (!(autoScore > 0) || !(essayScore > 0)) {
                    showHomeworkValidationMessage('Bài trắc nghiệm hỗn hợp phải có điểm cho cả phần tự động và phần chấm tay.');
                    return false;
                }

                if (Math.abs(roundQuizValue(autoScore + essayScore) - roundQuizValue(totalScore)) > 0.01) {
                    showHomeworkValidationMessage('Tổng điểm phần tự động và phần chấm tay phải bằng tổng số điểm toàn bài.');
                    return false;
                }
            }

            return true;
        }

        function toggleQuestionPicker() {
            const bankIsOpen = document.getElementById('btQuestionBankPanel')?.style.display === 'block';
            switchHomeworkQuestionTab(bankIsOpen ? 'selected' : 'bank');
        }

        function setQuestionPickerFilter(filter) {
            window._questionPickerFilter = filter || 'all';
            updateQuestionFilterButtons();

            if (!Array.isArray(window._searchData) || window._searchData.length === 0) {
                searchQuestions(document.getElementById('qSearchInput')?.value || '');
                return;
            }

            renderQuestionSearchResults(window._searchData || []);
        }

        function updateQuestionFilterButtons() {
            ['all', 'group', 'single'].forEach(key => {
                const btn = document.getElementById(`qFilter_${key}`);

                if (!btn) return;

                const active = window._questionPickerFilter === key;
                btn.style.background = active ? 'rgba(30, 58, 138, .08)' : '#fff';
                btn.style.borderColor = active ? '#1E3A8A' : '#dbe3ee';
                btn.style.color = active ? '#1E3A8A' : '#475569';
            });
        }

        function isQuestionGroupItem(item) {
            return String(item?.source || '').toLowerCase() === 'group';
        }

        function getQuestionRowKey(item) {
            const source = String(item?.source || item?.question_source || '').toLowerCase() || 'bank';
            return `${source}_${item?.id}`;
        }

        function getQuestionPreviewText(content) {
            const holder = document.createElement('div');
            holder.innerHTML = String(content || '');
            return (holder.textContent || holder.innerText || '').replace(/\s+/g, ' ').trim();
        }

        function renderGroupChildren(group, idx) {
            const children = Array.isArray(group.children) ? group.children : [];

            if (!children.length)
            return '<div style="padding:12px 16px;color:#94a3b8;font-size:12px">Bấm mở nhóm để tải danh sách câu hỏi con.</div>';

            return `
        <div style="padding:0 14px 14px">
            <div style="display:flex;justify-content:flex-end;margin:8px 0 10px">
                <button type="button" class="btn btn-xs bt-select-whole-group" data-question-source="group" data-question-id="${escHtml(group.id)}" onclick="addAllQuestionsFromGroup(window._searchData[${idx}])" style="border-radius:999px;padding:6px 12px;background:#334155;color:#fff;border:none;font-weight:700">
                    <i class="fa fa-object-group"></i> <span>Chọn cả nhóm</span>
                </button>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px">
                ${children.map((child, childIdx) => `
                        <div class="bt-question-result-row" style="padding:10px 12px;border-radius:10px;background:#fff;border:1px solid #e2e8f0">
                            <div style="flex:1;min-width:0">
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                                    <span style="font-size:10px;font-weight:800;color:#334155;background:#f1f5f9;padding:2px 6px;border-radius:999px">Câu ${childIdx + 1}</span>
                                    <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:2px 6px;border-radius:999px">${escHtml(child.loai || '')}</span>
                                </div>
                                <div style="font-size:12.5px;color:#1e293b;line-height:1.5">${escHtml(getQuestionPreviewText(child.noi_dung || ''))}</div>
                            </div>
                            <button type="button" class="btn bt-question-action bt-question-action--choose" data-question-source="group_item" data-question-id="${escHtml(child.id)}" data-question-ref="${escHtml(child.ref_id || '')}" onclick="addQuestionToBt(window._searchData[${idx}].children[${childIdx}])">
                                <i class="fa fa-plus"></i><span>Chọn</span>
                            </button>
                        </div>
                    `).join('')}
            </div>
        </div>
    `;
        }

        function renderQuestionSearchResults(data) {
            const resultsEl = document.getElementById('qSearchResults');
            const summaryEl = document.getElementById('qSearchSummary');

            if (!resultsEl) return;

            const allQuestions = Array.isArray(data) ? data : [];
            const grouped = [];
            const single = [];

            allQuestions.forEach((item, idx) => {
                const isGroup = isQuestionGroupItem(item);
                const entry = {
                    item,
                    idx
                };

                if (isGroup) grouped.push(entry);

                else single.push(entry);
            });

            const filter = window._questionPickerFilter || 'all';
            let filtered = allQuestions.map((item, idx) => ({
                item,
                idx
            }));

            if (filter === 'group') filtered = grouped;

            if (filter === 'single') filtered = single;

            visibleHomeworkQuestions = filtered.map(entry => entry.item);

            if (summaryEl) {
                const summaryMap = {
                    all: `Hiển thị ${filtered.length} câu hỏi: ${grouped.length} câu hỏi nhóm, ${single.length} câu hỏi đơn.`,
                    group: `Đang lọc ${filtered.length} câu hỏi nhóm để chọn nhanh theo cụm.`,
                    single: `Đang lọc ${filtered.length} câu hỏi đơn để lướt và chọn từng câu.`
                };
                summaryEl.textContent = summaryMap[filter] || summaryMap.all;
            }

            if (!filtered.length) {
                resultsEl.innerHTML =
                    '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Không tìm thấy câu hỏi phù hợp với bộ lọc hiện tại</div>';
                refreshHomeworkBulkActions();
                return;
            }

            const renderItem = ({
                item: q,
                idx
            }) => {
                const childCount = Number(q.child_count || 0);
                const isGroup = isQuestionGroupItem(q);
                const childrenHtml = isGroup ? renderGroupChildren(q, idx) : '';
                return `
            <div style="border-bottom:1px solid #f1f5f9">
                <div class="bt-question-result-row" style="padding:12px;border-bottom:0">
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;flex-wrap:wrap">
                            <span style="font-size:10px;font-weight:800;color:#64748b;background:#f1f5f9;padding:1px 5px;border-radius:4px">#${q.id}</span>
                            <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:1px 5px;border-radius:4px">${q.loai}</span>
                            <span style="font-size:9px;font-weight:700;color:${isGroup ? '#334155' : '#0f766e'};background:${isGroup ? '#f1f5f9' : '#ecfeff'};padding:1px 5px;border-radius:4px">${isGroup ? `Nhóm ${childCount} câu` : 'Câu đơn'}</span>
                            ${q.mon_hoc_ten ? `<span style="font-size:9px;font-weight:700;color:#059669;background:#ecfdf5;padding:1px 5px;border-radius:4px">${q.mon_hoc_ten}</span>` : ''}
                        </div>
                        <div style="font-size:12.5px;color:#1e293b;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${escHtml(getQuestionPreviewText(q.noi_dung || ''))}">${escHtml(getQuestionPreviewText(q.noi_dung || ''))}</div>
                    </div>
                    <div class="bt-question-row-actions">
                        <button type="button" class="btn bt-question-action bt-question-action--view" onclick="previewQ(window._searchData[${idx}])" title="Xem câu hỏi"><i class="fa fa-eye"></i></button>
                        ${isGroup ? `<button type="button" class="btn bt-question-action bt-question-action--group" onclick="toggleGroupPickerDetail(${idx})"><i class="fa fa-list"></i> Câu trong nhóm</button>` : ''}
                        <button type="button" class="btn bt-question-action bt-question-action--choose" data-question-source="${escHtml(q.source || 'bank')}" data-question-id="${escHtml(q.id)}" onclick="${isGroup ? `addAllQuestionsFromGroup(window._searchData[${idx}])` : `addQuestionToBt(window._searchData[${idx}])`}"><i class="fa fa-plus"></i><span>${isGroup ? 'Chọn nhóm' : 'Chọn'}</span></button>
                    </div>
                </div>
                ${isGroup ? `<div id="group_picker_children_${idx}" style="display:none;background:#f8fafc;border-top:1px solid #e2e8f0">${childrenHtml}</div>` : ''}
            </div>
        `;
            };
            const sections = [];

            if (filter === 'all' || filter === 'group') {
                if (grouped.length) {
                    sections.push(`
                <div style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;margin-bottom:${filter === 'all' && single.length ? '12px' : '0'}">
                    <div style="padding:10px 12px;background:#f8fafc;color:#334155;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span><i class="fa fa-object-group"></i> Câu hỏi nhóm</span>
                        <span>${grouped.length} mục</span>
                    </div>
                    ${grouped.map(renderItem).join('')}
                </div>
            `);
                }
            }

            if (filter === 'all' || filter === 'single') {
                if (single.length) {
                    sections.push(`
                <div style="border:1px solid #ccfbf1;border-radius:10px;overflow:hidden">
                    <div style="padding:10px 12px;background:#f0fdfa;color:#0f766e;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span><i class="fa fa-list"></i> Câu hỏi đơn</span>
                        <span>${single.length} mục</span>
                    </div>
                    ${single.map(renderItem).join('')}
                </div>
            `);
                }
            }

            resultsEl.innerHTML = sections.join('');
            refreshHomeworkBankStates();
        }

        async function fetchQuestionDetails(id, source = 'bank') {
            source = String(source || 'bank').toLowerCase();
            const url = source === 'group' ?
                `/admincp/center/nhom-cau-hoi/${id}/details` :
                `/admincp/center/ngan-hang-cau-hoi/${id}/details`;
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();

            if (!res.ok || data.error || !data.question) throw new Error(data.error || data.message ||
                'Không thể tải chi tiết câu hỏi');
            return {
                ...data.question,
                source: data.question?.source || source,
                children: Array.isArray(data.children) ? data.children : []
            };
        }

        async function addQuestionToBt(q, options = {}) {
            if (!q) return null;

            const rowKey = getQuestionRowKey(q);
            const selectedAsChild = q.source === 'group_item' && q.ref_id && Array.from(document.querySelectorAll('#btQuestionsContainer [data-group-child="1"]'))
                .some(child => child.dataset.childRefId === String(q.ref_id));

            if (document.getElementById(`q_row_${rowKey}`) || selectedAsChild) {
                if (!options.silent) showHomeworkSelectionToast('Câu hỏi này đã có trong BTVN.');
                return { added: false, row: document.getElementById(`q_row_${rowKey}`) };
            }

            let question = q;
            try {
                const type = String(q.loai || q.loai_cau_hoi || '').toUpperCase();
                const isGrouped = isQuestionGroupItem(q) || type === 'CUM_CAU_HOI';
                const needsDetail = !Array.isArray(q.children) || isGrouped || (!q.pairs_json && !q.pairs && ['NOI',
                    'MATCHING'
                ].includes(type)) || (!q.options && !q.dap_an_a && ['AUDIO_TRAC_NGHIEM', 'GHI_AM', 'TAI_FILE',
                    'UPLOAD', 'VUNG_NONG'
                ].includes(type));

                if (q.id && needsDetail) question = await fetchQuestionDetails(q.id, q.source);
            } catch (err) {
                console.error(err);
            }
            const previousTotal = detectQuizQuestionTypeCounts().total;
            const html = renderQuestionCompact(question);
            document.getElementById('btQuestionsContainer').insertAdjacentHTML('beforeend', html);

            if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();

            updateQuizConfigSummary();
            homeworkRecentlyRemovedKeys.delete(rowKey);
            const total = detectQuizQuestionTypeCounts().total;
            const addedCount = Math.max(1, total - previousTotal);
            const preview = getQuestionPreviewText(question.noi_dung || '').slice(0, 48);
            if (!options.silent) {
                showHomeworkSelectionToast(`Đã thêm ${isQuestionGroupItem(question) ? 'nhóm' : 'câu'} ${preview || `#${q.id}`}${preview.length === 48 ? '…' : ''} (${addedCount} câu). Hiện có ${total} câu.`);
            }

            return {
                added: true,
                row: document.getElementById(`q_row_${getQuestionRowKey(question)}`)
            };
        }

        function toggleGroupPickerDetail(idx) {
            const box = document.getElementById(`group_picker_children_${idx}`);

            if (!box) return;

            const isHidden = box.style.display === 'none';
            box.style.display = isHidden ? 'block' : 'none';

            if (!isHidden) return;

            const group = (window._searchData || [])[idx];

            if (!group || String(group.source || '').toLowerCase() !== 'group') return;

            if (Array.isArray(group.children) && group.children.length) return;

            box.innerHTML =
                '<div style="padding:12px 16px;color:#7c3aed;font-size:12px"><i class="fa fa-spinner fa-spin"></i> Đang tải câu hỏi trong nhóm...</div>';
            fetchQuestionDetails(group.id, 'group')
                .then(fullGroup => {
                    if (!window._searchData || !window._searchData[idx]) return;

                    window._searchData[idx] = {
                        ...window._searchData[idx],
                        ...fullGroup,
                        children: fullGroup.children || []
                    };
                    box.innerHTML = renderGroupChildren(window._searchData[idx], idx);
                    refreshHomeworkBankStates();
                })
                .catch(err => {
                    console.error(err);
                    box.innerHTML =
                        '<div style="padding:12px 16px;color:#dc2626;font-size:12px">Không tải được câu hỏi trong nhóm.</div>';
                });
        }

        async function addAllQuestionsFromGroup(group) {
            if (!group) return;

            let fullGroup = group;

            if (!Array.isArray(group.children) || !group.children.length) {
                fullGroup = await fetchQuestionDetails(group.id, 'group');
            }

            await addQuestionToBt(fullGroup);
        }

        function bindQuickHomeworkQuestionForm() {
            const form = document.getElementById('questionForm');

            if (!form || form.dataset.quickHomeworkBound === '1') return;

            form.addEventListener('submit', function(e) {
                if (this.dataset.submitMode !== 'quick-homework') return;

                e.preventDefault();

                if (!validateQuestionForm()) return;

                const fd = new FormData(this);
                const btn = this.querySelector('button[type="submit"]');
                const oldText = btn.innerHTML;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
                btn.disabled = true;

                if (typeof syncComplexQuestions === 'function') syncComplexQuestions();

                fetch(this.action, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(async res => {
                        const isJson = res.headers.get('content-type')?.includes('application/json');
                        const data = isJson ? await res.json() : null;

                        if (!res.ok) throw new Error(data?.message || data?.error ||
                            'Lỗi từ hệ thống (Status: ' + res.status + ')');
                        return data;
                    })
                    .then(async res => {
                        if (res.status === 'success' && res.question) {
                            this.dataset.submitMode = 'default';
                            await addQuestionToBt(res.question);
                            closeModal('m-addModal', true);
                            switchHomeworkQuestionTab('selected');
                        } else {
                            alert('Lỗi: ' + (res.message || 'Không thể lưu câu hỏi'));
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Lỗi: ' + err.message);
                    })
                    .finally(() => {
                        btn.innerHTML = oldText;
                        btn.disabled = false;
                    });
            });
            form.dataset.quickHomeworkBound = '1';
        }

        function openQuickAddQuestion() {
            bindQuickHomeworkQuestionForm();
            resetModalData();
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Tạo nhanh câu hỏi';
            const form = document.getElementById('questionForm');
            form.action = '/admincp/center/ngan-hang-cau-hoi/them';
            form.dataset.submitMode = 'quick-homework';
            openModal('m-addModal');
        }

        function submitAjaxHw(e) {
            e.preventDefault();
            for (const uid in editors) {
                document.getElementById(uid).value = editors[uid].getData();
            }

            if (!validateHomeworkForm()) return;

            let form = document.getElementById('formCreateHw');
            let fd = new FormData(form);

            const autoScoreInput = document.getElementById('quiz_auto_score_max');
            const essayScoreInput = document.getElementById('quiz_essay_score_max');

            if (autoScoreInput && autoScoreInput.disabled) fd.append('auto_score_max', autoScoreInput.value);

            if (essayScoreInput && essayScoreInput.disabled) fd.append('essay_score_max', essayScoreInput.value);

            let si = readContentTargetIndex('cm_subjIdx');

            if (subjects[si] && subjects[si].id) {
                fd.append('monhoc_id', subjects[si].id);
            }

            let programId = "{{ $editProgram->id ?? '' }}";

            if (programId) {
                fd.append('program_id', programId);
                fd.append('create_program_snapshot', '1');
            }

            let btn = document.getElementById('btnSubmitHwAjax');
            btn.disabled = true;
            btn.innerHTML = 'Đang lưu...';

            fetch('/admincp/center/bai-tap/them-ajax', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: fd
                })
                .then(r => r.json())
                .then(d => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-plus"></i> Tạo & Thêm bài tập';

                    if (d.error) {
                        alert(d.error);
                    } else if (d.success) {
                        const si = readContentTargetIndex('cm_subjIdx');
                        const li = readContentTargetIndex('cm_lessonIdx');
                        const lesson = subjects[si]?.lessons?.[li];
                        const items = Array.isArray(lesson?.comps) ? lesson.comps : lesson?.items;

                        if (!Array.isArray(items)) {
                            showStep2Notice('Không thể gắn bài tập', 'Không xác định được bài học. Bài tập đã được tạo trong kho.');
                            return;
                        }

                        items.push({
                            type: 'hw',
                            name: d.ten,
                            sourceId: d.id + '',
                            programCopy: !!d.original_id,
                            autoSnapshot: !d.original_id,
                            snapshotSourceId: d.original_id ? String(d.original_id) : ''
                        });

                        if (!contentLibrary.hw) contentLibrary.hw = [];

                        contentLibrary.hw.push({
                            id: d.original_id || d.id,
                            ten: d.ten
                        });

                        renderSubjects();
                        curriculumEditorInstance?.closeContentModal();
                        saveWizardDraft();
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-plus"></i> Tạo & Thêm bài tập';
                    alert('Lỗi khi tạo bài tập: ' + err);
                });
        }

        function bindHomeworkScoreInputs() {
            ['homework_total_score', 'homework_pass_percent', 'quiz_auto_score_max', 'quiz_essay_score_max'].forEach
                (id => {
                    const input = document.getElementById(id);

                    if (!input) return;

                    input.addEventListener('input', function() {
                        const changedField = id === 'homework_total_score' ? 'total' : (id ===
                            'quiz_auto_score_max' ? 'auto' : 'essay');

                        if (id === 'homework_pass_percent') {
                            updatePassScorePreview();
                            return;
                        }

                        updateQuizConfigSummary(changedField);
                    });
                });
        }

        function goExamStep(n) {
            document.getElementById('examStep1').style.display = 'none';
            document.getElementById('examStep2').style.display = 'none';
            document.getElementById('examStep3').style.display = 'none';
            document.getElementById('examStep' + n).style.display = 'block';

            document.getElementById('ews1').classList.remove('active', 'done');
            document.getElementById('ews2').classList.remove('active', 'done');
            document.getElementById('ews3').classList.remove('active', 'done');
            document.getElementById('ewl1').classList.remove('done');
            document.getElementById('ewl2').classList.remove('done');

            if (n === 3) examUpdateSummary();

            if (n >= 1) document.getElementById('ews1').classList.add(n === 1 ? 'active' : 'done');

            if (n >= 2) {
                document.getElementById('ewl1').classList.add('done');
                document.getElementById('ews2').classList.add(n === 2 ? 'active' : 'done');
            }

            if (n >= 3) {
                document.getElementById('ewl2').classList.add('done');
                document.getElementById('ews3').classList.add('active');
            }
        }

        function updateExamDistBar() {
            let d = parseInt(document.getElementById('exaDistDe').value) || 0;
            let tb = parseInt(document.getElementById('exaDistTb').value) || 0;
            let k = parseInt(document.getElementById('exaDistKho').value) || 0;
            let total = d + tb + k;
            let bar = document.getElementById('exaDistBar');

            if (total > 0) {
                bar.children[0].style.width = (d / total * 100) + '%';
                bar.children[1].style.width = (tb / total * 100) + '%';
                bar.children[2].style.width = (k / total * 100) + '%';
            } else {
                bar.children[0].style.width = '33.3%';
                bar.children[1].style.width = '33.3%';
                bar.children[2].style.width = '33.3%';
            }
            let tEl = document.getElementById('exaDistTotal');
            tEl.innerText = 'Tổng: ' + total + '%';
            tEl.style.color = (total === 100) ? '#10b981' : '#ef4444';
        }

        function examSwitchSource(src) {
            document.getElementById('exaSrcManual').style.cssText = src === 'manual' ?
                'padding:10px 18px;border-radius:10px;border:2px solid #dc2626;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff5f5;color:#dc2626;flex:1;justify-content:center;cursor:pointer' :
                'padding:10px 18px;border-radius:10px;border:2px solid #e2e8f0;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff;color:#64748b;flex:1;justify-content:center;cursor:pointer';
            document.getElementById('exaSrcAuto').style.cssText = src === 'auto' ?
                'padding:10px 18px;border-radius:10px;border:2px solid #dc2626;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff5f5;color:#dc2626;flex:1;justify-content:center;cursor:pointer' :
                'padding:10px 18px;border-radius:10px;border:2px solid #e2e8f0;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff;color:#64748b;flex:1;justify-content:center;cursor:pointer';

            document.getElementById('exaAutoInfo').style.display = src === 'auto' ? 'block' : 'none';
            document.getElementById('exaQTypeTabs').style.display = src === 'manual' ? 'flex' : 'none';

            if (src === 'auto') {
                document.getElementById('exaQTabSingle').style.display = 'none';
                document.getElementById('exaQTabGroup').style.display = 'none';
            } else {
                let activeTab = document.querySelector('#exaQTypeTabs .active');
                examSwitchQTab(activeTab.innerText.includes('nhóm') ? 'group' : 'single', activeTab);
            }
        }

        function examSwitchQTab(tab, btn) {
            document.querySelectorAll('#exaQTypeTabs .exa-qc-filter').forEach(function(el) {
                el.classList.remove('active');
            });

            btn.classList.add('active');
            document.getElementById('exaQTabSingle').style.display = tab === 'single' ? 'block' : 'none';
            document.getElementById('exaQTabGroup').style.display = tab === 'group' ? 'block' : 'none';
        }

        function examFilterQ(diff, btn) {
            let p = btn.parentElement;

            p.querySelectorAll('.exa-qc-filter').forEach(function(el) {
                el.classList.remove('active');
            });

            btn.classList.add('active');
            let rows = document.querySelectorAll('.exa-qc-q-item');

            rows.forEach(function(r) {
                if (diff === 'all' || r.dataset.diff === diff) {
                    let catActive = document.querySelector('#exaQTabSingle > div:nth-child(3) .active');
                    let catFilter = catActive ? catActive.innerText.includes('Tất cả') ? 'all' : catActive.onclick
                        .toString().match(/'(.+?)'/)[1] : 'all';

                    if (catFilter === 'all' || r.dataset.cat === catFilter) r.style.display = 'flex';

                    else r.style.display = 'none';
                } else {
                    r.style.display = 'none';
                }
            });
        }

        function examFilterCat(cat, btn) {
            let p = btn.parentElement;

            p.querySelectorAll('.exa-qc-filter').forEach(function(el) {
                el.classList.remove('active');
            });

            btn.classList.add('active');
            let diffFilter = document.querySelector('.exa-qc-filters .active').onclick.toString().match(/'(.+?)'/)[1];
            let rows = document.querySelectorAll('.exa-qc-q-item');

            rows.forEach(function(r) {
                if (cat === 'all' || r.dataset.cat === cat) {
                    if (diffFilter === 'all' || r.dataset.diff === diffFilter) r.style.display = 'flex';

                    else r.style.display = 'none';
                } else {
                    r.style.display = 'none';
                }
            });
        }

        function examUpdateSelectedQ() {
            let count = document.querySelectorAll('.exa-qc-q-item input:checked').length;
            document.getElementById('exaQSelectedCount').innerText = 'Đã chọn: ' + count + ' câu hỏi';
        }

        function examUpdateSelectedG() {
            let count = document.querySelectorAll('.exa-qc-g-item input:checked').length;
            document.getElementById('exaGSelectedCount').innerText = 'Đã chọn: ' + count + ' bộ';
        }

        function examUpdateSummary() {
            let name = document.getElementById('exaTen').value || 'Chưa đặt tên';
            let time = document.getElementById('exaThoiGian').value;
            let amount = document.getElementById('exaSoCau').value;
            let manualSrc = document.querySelector('input[name="nguon_cau_hoi"]:checked').value;
            let modeText = manualSrc === 'manual' ? 'Thủ công' : 'Tự động';
            let qCount = document.querySelectorAll('.exa-qc-q-item input:checked').length;
            let gCount = document.querySelectorAll('.exa-qc-g-item input:checked').length;

            let sumHtml = '<div style="margin-bottom:8px"><strong>Tên đề:</strong> ' + name + '</div>';
            sumHtml += '<div style="margin-bottom:8px"><strong>Thời gian:</strong> ' + time + ' phút</div>';
            sumHtml += '<div style="margin-bottom:8px"><strong>Số câu dự kiến:</strong> ' + amount + ' (Nguồn: ' +
                modeText + ')</div>';

            if (manualSrc === 'manual') {
                sumHtml += '<div><strong>Đã chọn:</strong> ' + qCount + ' câu rời, ' + gCount + ' bộ nhóm.</div>';
            } else {
                sumHtml += '<div><strong>Đã chọn:</strong> Tự động bốc thăm phân bổ độ khó.</div>';
            }
            document.getElementById('examWzSummary').innerHTML = sumHtml;
        }

        function readContentTargetIndex(id) {
            const inputs = Array.from(document.querySelectorAll('[id="' + id + '"]'));
            const active = inputs.find(function (input) {
                return input.closest('.ce-modal.show');
            });
            const input = active || inputs[0];

            return input ? parseInt(input.value, 10) : NaN;
        }

        function submitAjaxExam(e) {
            e.preventDefault();
            let form = document.getElementById('formCreateExam');
            let fd = new FormData(form);
            let si = readContentTargetIndex('cm_subjIdx');

            if (subjects[si] && subjects[si].id) {
                fd.append('monhoc_id', subjects[si].id);
            }

            let programId = "{{ $editProgram->id ?? '' }}";

            if (programId) {
                fd.append('program_id', programId);
            }

            let btn = document.getElementById('btnSubmitExamAjax');
            btn.disabled = true;
            btn.innerHTML = 'Đang lưu...';

            fetch('/admincp/center/de-thi/them-ajax', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: fd
                })
                .then(r => r.json())
                .then(d => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-check"></i> Tạo bài thi';

                    if (d.error) {
                        alert(d.error);
                    } else if (d.success) {
                        let si = readContentTargetIndex('cm_subjIdx');
                        let li = readContentTargetIndex('cm_lessonIdx');
                        subjects[si].lessons[li].items.push({
                            type: 'exam',
                            name: d.ten,
                            sourceId: d.id + ''
                        });

                        if (!contentLibrary.exam) contentLibrary.exam = [];

                        contentLibrary.exam.push({
                            id: d.id,
                            ten: d.ten
                        });

                        renderSubjects();
                        closeContentModal();
                        saveWizardDraft();
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-check"></i> Tạo bài thi';
                    alert('Lỗi khi tạo bài thi: ' + err);
                });
        }

        function addStandaloneExam() {
            openExamConfigModal('standalone');
        }

        function attachProgramSurveyFromSelect() {
            let sel = document.getElementById('programSurveySelect');
            
            if (!sel || !sel.value) return showStep2Notice('Chưa chọn mẫu khảo sát', 'Vui lòng chọn một mẫu khảo sát từ thư viện trước khi đính kèm.');

            let id = sel.value;
            let opt = sel.options[sel.selectedIndex];
            let name = opt.dataset.name || opt.text;

            for (let i = 0; i < programSurveys.length; i++) {
                if (programSurveys[i].id == id) return showStep2Notice('Đã chọn mẫu khảo sát', 'Mẫu khảo sát này đã được đính kèm ở cấp Chương trình.');
            }

            programSurveys.push({ id: id, name: name });
            renderProgramSurveys();
            saveWizardDraft();
            sel.value = '';
            const selectWrapper = sel.closest('.center-form-select');

            if (selectWrapper && window.CenterFormSelect && window.CenterFormSelect.sync) {
                window.CenterFormSelect.sync(selectWrapper);
            }
        }

        function removeProgramSurvey(idx) {
            programSurveys.splice(idx, 1);
            renderProgramSurveys();
            saveWizardDraft();
        }

        function renderProgramSurveys() {
            const container = document.getElementById('programSurveys');
            
            if (!container) return;

            if (programSurveys.length === 0) {
                container.innerHTML = '<p class="wz-program-card-empty">Chưa đính kèm mẫu khảo sát nào ở cấp Chương trình.</p>';
                return;
            }

            let html = '';

            programSurveys.forEach(function(s, idx) {
                html += '<div class="cnt-item" style="border-color:#fcd34d;background:#fffbeb;">';
                html += '<div class="cnt-icon" style="background:#fef3c7;color:#d97706">📋</div>';
                html += '<div class="cnt-info">' + esc(s.name) + '</div>';
                html += '<input type="hidden" name="program_survey_ids[]" value="' + s.id + '">';
                html += '<button type="button" class="cnt-act-btn cnt-act-btn-del" onclick="removeProgramSurvey(' + idx + ')" title="Xóa mẫu khảo sát"><i class="fa fa-trash-o" aria-hidden="true"></i></button>';
                html += '</div>';
            });

            container.innerHTML = html;
        }

        function attachStandaloneExamFromSelect() {
            let sel = document.getElementById('standaloneExamSelect');
            
            if (!sel || !sel.value) return showStep2Notice('Chưa chọn bài thi', 'Vui lòng chọn bài thi trước khi gắn vào chương trình.');

            let id = sel.value;
            let opt = sel.options[sel.selectedIndex];
            let name = opt.dataset.name || opt.text;

            for (let i = 0; i < standaloneExams.length; i++) {
                if (String(standaloneExams[i].id) === String(id)) {
                    return showStep2Notice('Đã chọn bài thi', 'Bài thi này đã được gắn ở cấp Chương trình.');
                }
            }

            standaloneExams.push({
                id: id,
                name: name
            });
            renderStandaloneExams();
            saveWizardDraft();
            sel.value = '';
            const selectWrapper = sel.closest('.center-form-select');

            if (selectWrapper && window.CenterFormSelect && window.CenterFormSelect.sync) {
                window.CenterFormSelect.sync(selectWrapper);
            }
        }

        function openExamConfigModal(context, si, li) {
            document.getElementById('ecm_targetContext').value = context || 'standalone';
            document.getElementById('ecm_subjIdx').value = (si !== undefined) ? si : '';
            document.getElementById('ecm_lessonIdx').value = (li !== undefined) ? li : '';

            document.getElementById('ecm_ten').value = '';

            const visSelect = document.getElementById('ecm_visibility');

            if (visSelect) {
                visSelect.value = 'public';
                const w = visSelect.closest('.center-form-select');

                if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
            }

            document.getElementById('ecm_thoi_gian_phut').value = '60';
            document.getElementById('ecm_so_lan_thi_toi_da').value = '1';
            document.getElementById('ecm_diem_dung').value = '1.0';
            document.getElementById('ecm_diem_sai').value = '0.0';
            document.getElementById('ecm_diem_toi_da').value = '10.0';

            const diffSelect = document.getElementById('ecm_do_kho');

            if (diffSelect) {
                diffSelect.value = 'trung_binh';
                const w = diffSelect.closest('.center-form-select');

                if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
            }

            document.getElementById('ecm_so_cau').value = '10';

            const srcSelect = document.getElementById('ecm_nguon_de');

            if (srcSelect) {
                srcSelect.value = 'manual';
                const w = srcSelect.closest('.center-form-select');

                if (w && window.CenterFormSelect && window.CenterFormSelect.sync) window.CenterFormSelect.sync(w);
            }

            const modal = document.getElementById('examConfigModal');
            modal.classList.add('is-visible');
            modal.classList.add('show');
        }

        function closeExamConfigModal() {
            const modal = document.getElementById('examConfigModal');
            modal.classList.remove('is-visible');
            modal.classList.remove('show');
        }

        async function submitExamConfigForm(event) {
            event.preventDefault();
            let btn = document.getElementById('btnSubmitExamConfig');
            let originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo...';

            let fd = new FormData(document.getElementById('formConfigExam'));
            fd.append('_token', document.querySelector('input[name="_token"]').value);

            try {
                let res = await fetch('/admincp/center/chuong-trinh/tao-de-thi-ajax', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: fd
                });
                let result = await res.json();

                if (!res.ok || !result.success) {
                    showStep2Notice('Không thể tạo bài thi', result.error || 'Lỗi khi tạo bài thi', 'danger');
                    return;
                }

                let exam = result.exam;
                let context = document.getElementById('ecm_targetContext').value;

                let selStandalone = document.getElementById('standaloneExamSelect');
                
                if (selStandalone) {
                    let opt = document.createElement('option');
                    opt.value = exam.id;
                    opt.textContent = exam.ten;
                    opt.dataset.name = exam.ten;
                    selStandalone.appendChild(opt);
                    const selectWrapper = selStandalone.closest('.center-form-select');

                    if (selectWrapper && window.CenterFormSelect && window.CenterFormSelect.sync) {
                        window.CenterFormSelect.sync(selectWrapper);
                    }
                }

                if (!contentLibrary.center_exam) contentLibrary.center_exam = [];
                contentLibrary.center_exam.push({ id: exam.id, ten: exam.ten });

                if (!contentLibrary.exam) contentLibrary.exam = [];
                contentLibrary.exam.push({ id: exam.id, ten: exam.ten });

                if (context === 'standalone') {
                    standaloneExams.push({
                        id: exam.id,
                        name: exam.ten
                    });
                    renderStandaloneExams();
                } else if (context === 'lesson') {
                    let si = parseInt(document.getElementById('ecm_subjIdx').value);
                    let li = parseInt(document.getElementById('ecm_lessonIdx').value);
                    
                    if (subjects[si] && subjects[si].lessons[li]) {
                        subjects[si].lessons[li].items.push({
                            type: 'center_exam',
                            name: exam.ten,
                            sourceId: String(exam.id)
                        });
                        renderSubjects();
                        closeContentModal();
                    }
                }

                saveWizardDraft();
                closeExamConfigModal();
                showStep2Notice('Thành công', 'Đã tạo và gắn bài thi thành công!', 'success');
            } catch (err) {
                showStep2Notice('Lỗi kết nối', 'Lỗi kết nối khi tạo bài thi: ' + err, 'danger');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        function confirmSE(btn) {
            let row = btn.closest('.se-row'),
                sel = row.querySelector('.se-sel');

            if (!sel || !sel.value) {
                showStep2Notice('Chưa chọn bài thi', 'Vui lòng chọn bài thi trước khi thêm.');

                return;
            }

            let name = sel.options[sel.selectedIndex].dataset.name,
                id = sel.value;
            standaloneExams.push({
                id: id,
                name: name
            });
            renderStandaloneExams();
            saveWizardDraft();
        }

        function renderStandaloneExams() {
            const container = document.getElementById('standaloneExams');

            if (!container) return;

            container.innerHTML = standaloneExams.map(function(exam, index) {
                return '<div class="cnt-item"><div class="cnt-icon cnt-icon-exam">📝</div><div class="cnt-info">' +
                    esc(exam.name) + '</div>' +
                    '<input type="hidden" name="standalone_exam_ids[]" value="' + esc(String(exam.id)) +
                    '"><button type="button" class="cnt-act-btn cnt-act-btn-del" onclick="removeStandaloneExam(' + index + ')" title="Xóa bài thi"><i class="fa fa-trash-o"></i></button></div>';
            }).join('');
        }

        function removeStandaloneExam(index) {
            standaloneExams.splice(index, 1);
            renderStandaloneExams();
            saveWizardDraft();
        }

        function esc(s) {
            let d = document.createElement('div');
            d.textContent = s;
            
            return d.innerHTML;
        }

        @if (isset($editSubjects) && $editSubjects->count() > 0)
            (function() {
                let rawSubjects = @json($editSubjects);

                rawSubjects.forEach(function(s) {
                    let lessons = [];

                    if (s.sessions_json) {
                        try {
                            let parsed = (typeof s.sessions_json === 'string') ?
                                JSON.parse(s.sessions_json) :
                                s.sessions_json;

                            if (Array.isArray(parsed)) {
                                parsed.forEach(function(les) {
                                    let items = [];
                                    let lessonItems = les.comps || les.items || [];

                                    if (Array.isArray(lessonItems)) {
                                        lessonItems.forEach(function(item) {
                                            let tType = item.type || 'doc';
                                            let tSourceId = item.source_id || item.sourceId ||
                                                '';
                                            let tCloudUrl = item.url || item.cloudUrl || '';
                                            let tProgramCopy = item.program_copy ?? item
                                                .programCopy ?? false;
                                            let tProgramFlashcardCopy = item.program_flashcard_copy ?? item
                                                .programFlashcardCopy ?? false;
                                            let tProgramDialogueCopy = item.program_dialogue_copy ?? item
                                                .programDialogueCopy ?? false;
                                            let tProgramVocabularyCopy = item.program_vocabulary_copy ?? item
                                                .programVocabularyCopy ?? false;
                                            let tAutoSnapshot = item.auto_snapshot ?? item
                                                .autoSnapshot ?? false;
                                            let tSnapshotSourceId = item.snapshot_source_id || item
                                                .snapshotSourceId || '';

                                            if (!tCloudUrl && tSourceId && contentLibrary[
                                                tType]) {
                                                let libItem = contentLibrary[tType].find(x =>
                                                    String(x.id) === String(tSourceId));

                                                if (libItem) {
                                                    tCloudUrl = libItem.url || libItem
                                                        .file_path || '';
                                                }
                                            }
                                            items.push({
                                                type: tType,
                                                name: item.name || '',
                                                sourceId: tSourceId,
                                                cloudUrl: tCloudUrl,
                                                programCopy: tProgramCopy === true ||
                                                    tProgramCopy === 1 || tProgramCopy === '1',
                                                programFlashcardCopy: tProgramFlashcardCopy === true ||
                                                    tProgramFlashcardCopy === 1 || tProgramFlashcardCopy === '1',
                                                flashcards_payload: item.flashcards_payload || null,
                                                programDialogueCopy: tProgramDialogueCopy === true ||
                                                    tProgramDialogueCopy === 1 || tProgramDialogueCopy === '1',
                                                dialogue_payload: item.dialogue_payload || null,
                                                programVocabularyCopy: tProgramVocabularyCopy === true ||
                                                    tProgramVocabularyCopy === 1 || tProgramVocabularyCopy === '1',
                                                vocabulary_payload: item.vocabulary_payload || null,
                                                autoSnapshot: tAutoSnapshot === true ||
                                                    tAutoSnapshot === 1 || tAutoSnapshot === '1',
                                                snapshotSourceId: tSnapshotSourceId ? String(
                                                    tSnapshotSourceId) : '',
                                                cho_phep_xem_truoc: !!(item
                                                    .cho_phep_xem_truoc || item
                                                    .free_demo)
                                            });
                                        });
                                    }

                                    lessons.push({
                                        title: les.title || 'Bài học',
                                        comps: items
                                    });
                                });
                            }
                        } catch (e) {}
                    }

                    subjects.push({
                        id: s.id,
                        name: s.tenhocphan || '',
                        ma: s.mahocphan || '',
                        lessons: lessons,
                        giao_trinh: s.giao_trinh_files || '',
                        giao_trinh_add_lib: [],
                        giao_trinh_remove: [],
                        giao_trinh_uploads: []
                    });
                });

                subjectCounter = subjects.length;
            })();
        @endif

        @if (isset($editStandaloneExams) && $editStandaloneExams->count() > 0)
            (function() {
                const rawExams = @json($editStandaloneExams);

                standaloneExams = rawExams.map(function(exam) {
                    return {
                        id: exam.exam_id,
                        name: exam.ten
                    };
                });
                renderStandaloneExams();
            })();
        @endif

        @if (isset($editProgramSurveys) && $editProgramSurveys->count() > 0)
            (function() {
                let rawSurveys = @json($editProgramSurveys);

                rawSurveys.forEach(function(s) {
                    programSurveys.push({
                        id: s.survey_id,
                        name: s.tenmau
                    });
                });
                renderProgramSurveys();
            })();
        @else
            renderProgramSurveys();
        @endif

        renderSubjects();

        window.editCertRequiredSubjects = @json(isset($editProgram->cert_required_subjects) && !empty($editProgram->cert_required_subjects) ? (is_array(json_decode($editProgram->cert_required_subjects, true)) ? json_decode($editProgram->cert_required_subjects, true) : []) : []);
        window.editCoordinatesJson = @json(isset($editProgram->coordinates_json) ? $editProgram->coordinates_json : null);
        window.editCertBgImage = @json(isset($editProgram->cert_bg_image) ? $editProgram->cert_bg_image : '');

        function formatCertFileUrl(path) {
            if (!path) return '';
            if (typeof path !== 'string') return '';
            if (path.startsWith('data:') || path.startsWith('blob:') || path.startsWith('http://') || path.startsWith('https://')) {
                return path;
            }
            let clean = path.replace(/^\/+/, '');
            if (clean.startsWith('storage/')) {
                return '/' + clean;
            }
            return '/storage/' + clean;
        }

        function prepareCertTemplateHtml(html, data) {
            let res = html || '';
            res = res.replace(/^[\s\S]*?(<!doctype|<html)/i, '$1');
            res = res.replace(/{hoten}/gi, data.studentName)
                     .replace(/{masv}/gi, 'HV-20260901')
                     .replace(/{chuong_trinh}/gi, data.programName)
                     .replace(/{ten_chuong_trinh}/gi, data.programName)
                     .replace(/{program_name}/gi, data.programName)
                     .replace(/{tieude}/gi, data.programName)
                     .replace(/{ngay_cap}/gi, data.dateStr)
                     .replace(/{ma_chung_chi}/gi, data.certNo)
                     .replace(/{xeploai}/gi, 'Giỏi')
                     .replace(/%u%/gi, data.studentName)
                     .replace(/%p%/gi, data.programName)
                     .replace(/%c%/gi, data.certNo)
                     .replace(/%d%/gi, data.dateStr);

            res = res.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');
            res = res.replace(/\bon[a-z]+\s*=\s*(['"])[^'"]*\1/gi, '');
            return res;
        }

        function getSelectedCertTemplate() {
            const select = document.getElementById('certTemplateSelect');
            if (!select || !select.value) return null;
            const templateId = select.value;
            if (window.certTemplatesData && window.certTemplatesData[templateId]) {
                return window.certTemplatesData[templateId];
            }
            return null;
        }

        function renderSelectedCertTemplatePreview() {
            const template = getSelectedCertTemplate();
            const emptyState = document.getElementById('certPreviewEmptyState');
            const previewWrapper = document.getElementById('certPreviewWrapper');
            const titleEl = document.getElementById('certPreviewTemplateTitle');
            const metaBadge = document.getElementById('certPreviewMetaBadge');
            const canvasOuter = document.getElementById('certPreviewCanvasOuter');
            const canvasInner = document.getElementById('certPreviewCanvasInner');

            if (!template) {
                if (emptyState) emptyState.style.display = 'block';
                if (previewWrapper) previewWrapper.style.display = 'none';
                return;
            }

            if (emptyState) emptyState.style.display = 'none';
            if (previewWrapper) previewWrapper.style.display = 'block';

            if (titleEl) titleEl.textContent = template.ten || 'Phôi chứng chỉ';
            if (metaBadge) {
                const orientText = template.orientation === 'portrait' ? 'Khổ dọc' : 'Khổ ngang';
                const paperText = (template.paper_size || 'A4').toUpperCase();
                metaBadge.textContent = `${orientText} · ${paperText}`;
            }

            const coordHidden = document.getElementById('coordinatesJson');
            if (coordHidden) coordHidden.value = template.coordinates_json || '';
            const bgHidden = document.getElementById('certBgImage');
            if (bgHidden) bgHidden.value = template.template_file_path || '';

            const programTitleInput = document.querySelector('input[name="ten"]') || document.getElementById('fTen');
            const programName = (programTitleInput && programTitleInput.value.trim()) ? programTitleInput.value.trim() : 'Khóa học tiếng Nhật N3';
            const studentName = 'NGUYỄN VĂN A';
            const today = new Date();
            const dateStr = today.getDate().toString().padStart(2, '0') + '/' + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + '/' + 
                            today.getFullYear();
            const certNo = 'CC-' + today.getFullYear() + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + 
                            today.getDate().toString().padStart(2, '0') + '-0001';

            const filePath = template.template_file_path || '';
            const isPdf = filePath.toLowerCase().endsWith('.pdf');
            const isHtml = Boolean(template.html_content && template.html_content.trim() && !filePath);
            const isPortrait = template.orientation === 'portrait';

            // 1. PDF phôi
            if (isPdf) {
                const fullUrl = formatCertFileUrl(filePath);
                canvasInner.innerHTML = `<iframe src="${fullUrl}" style="width:100%; height:450px; border:none; border-radius:6px; background:#ffffff;"></iframe>`;
                canvasInner.style.backgroundImage = 'none';
                canvasInner.style.backgroundColor = '#ffffff';
                canvasInner.style.width = '100%';
                canvasInner.style.height = '450px';
                canvasInner.style.transform = 'none';
                return;
            }

            // 2. HTML phôi
            if (isHtml) {
                const logicalWidth = isPortrait ? 794 : 1123;
                const logicalHeight = isPortrait ? 1123 : 794;

                canvasInner.style.width = logicalWidth + 'px';
                canvasInner.style.height = logicalHeight + 'px';
                canvasInner.style.minWidth = logicalWidth + 'px';
                canvasInner.style.minHeight = logicalHeight + 'px';
                canvasInner.style.backgroundImage = 'none';
                canvasInner.style.backgroundColor = '#ffffff';
                canvasInner.classList.remove('cert-default-frame');

                const preparedHtml = prepareCertTemplateHtml(template.html_content, {
                    studentName: studentName,
                    programName: programName,
                    dateStr: dateStr,
                    certNo: certNo
                });

                canvasInner.innerHTML = `<iframe id="certPreviewHtmlIframe" style="width:${logicalWidth}px;height:${logicalHeight}px;border:none;background:#ffffff;display:block;pointer-events:none;border-radius:6px;" sandbox="allow-same-origin"></iframe>`;

                const iframe = document.getElementById('certPreviewHtmlIframe');
                if (iframe) {
                    const doc = iframe.contentDocument || iframe.contentWindow.document;
                    doc.open();
                    doc.write(preparedHtml);
                    doc.close();
                }

                function fitHtmlCertScale() {
                    if (!canvasOuter || !canvasInner) return;
                    const outerW = canvasOuter.clientWidth - 36;
                    const outerH = Math.max(380, canvasOuter.clientHeight - 36);
                    if (outerW > 0 && outerH > 0) {
                        const scale = Math.min(outerW / logicalWidth, outerH / logicalHeight, 1);
                        canvasInner.style.transform = `scale(${scale})`;
                    }
                }
                fitHtmlCertScale();
                setTimeout(fitHtmlCertScale, 50);
                return;
            }

            // 3. Image phôi có tọa độ
            const canvasW = isPortrait ? 565 : 800;
            const canvasH = isPortrait ? 800 : 565;

            canvasInner.style.width = canvasW + 'px';
            canvasInner.style.height = canvasH + 'px';
            canvasInner.style.minWidth = canvasW + 'px';
            canvasInner.style.minHeight = canvasH + 'px';
            canvasInner.style.backgroundColor = '#ffffff';

            if (filePath) {
                const fullUrl = formatCertFileUrl(filePath);
                canvasInner.style.backgroundImage = `url("${fullUrl}")`;
                canvasInner.classList.remove('cert-default-frame');
            } else {
                canvasInner.style.backgroundImage = 'none';
                canvasInner.classList.add('cert-default-frame');
            }

            let layers = [];
            try {
                layers = typeof template.coordinates_json === 'string' ? JSON.parse(template.coordinates_json) : (template.coordinates_json || []);
            } catch(e) {
                layers = [];
            }

            if (!layers || layers.length === 0) {
                layers = [
                    { id: 'layer_u', type: 'placeholder', code: '%u%', text: '%u%', x: 240, y: 220, fontSize: 26, color: '#1e3a8a', fontWeight: 'bold', width: 320, align: 'center' },
                    { id: 'layer_p', type: 'placeholder', code: '%p%', text: '%p%', x: 365, y: 268, fontSize: 16, color: '#1e3a8a', fontWeight: 'bold', width: 100, align: 'center' },
                    { id: 'layer_c', type: 'placeholder', code: '%c%', text: 'Số hiệu: %c%', x: 60, y: 490, fontSize: 13, color: '#64748b', fontWeight: 'normal', width: 240, align: 'left' },
                    { id: 'layer_d', type: 'placeholder', code: '%d%', text: 'Ngày cấp: %d%', x: 520, y: 490, fontSize: 13, color: '#64748b', fontWeight: 'normal', width: 220, align: 'right' }
                ];
            }

            function escapeCertHtml(str) {
                if (!str) return '';
                return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            let layersHtml = '';
            layers.forEach(function(layer) {
                const lType = layer.type || 'placeholder';
                const lX = layer.x || 0;
                const lY = layer.y || 0;
                const lWidth = layer.width ? `width:${layer.width}px; min-width:${layer.width}px;` : '';
                const lAlign = layer.align || 'left';

                if (lType === 'image') {
                    const imgWidth = layer.width || 80;
                    const imgSrc = layer.src ? formatCertFileUrl(layer.src) : '';
                    layersHtml += `<div style="position:absolute; left:${lX}px; top:${lY}px; width:${imgWidth}px; pointer-events:none;">`
                        + `<img src="${imgSrc}" style="width:${imgWidth}px; height:auto; display:block; border-radius:4px;"></div>`;
                } else {
                    let txt = layer.text || layer.code || '';
                    txt = txt.replace(/%u%/g, studentName)
                             .replace(/%p%/g, programName)
                             .replace(/%c%/g, certNo)
                             .replace(/%d%/g, dateStr)
                             .replace(/\{hoten\}/gi, studentName)
                             .replace(/\{chuong_trinh\}/gi, programName)
                             .replace(/\{program_name\}/gi, programName)
                             .replace(/\{ten_chuong_trinh\}/gi, programName)
                             .replace(/\{tieude\}/gi, programName)
                             .replace(/\{ngay_cap\}/gi, dateStr)
                             .replace(/\{ma_chung_chi\}/gi, certNo);

                    const fSize = layer.fontSize || 14;
                    const fWeight = layer.fontWeight || 'normal';
                    const fColor = layer.color || '#1e293b';

                    layersHtml += `<div style="position:absolute; left:${lX}px; top:${lY}px; ${lWidth} text-align:${lAlign}; white-space:nowrap; pointer-events:none;">`
                        + `<span style="font-size:${fSize}px; font-weight:${fWeight}; color:${fColor}; font-family:'Times New Roman', 'Inter', serif; display:inline-block; width:100%;">${escapeCertHtml(txt)}</span></div>`;
                }
            });

            canvasInner.innerHTML = layersHtml;

            function fitCertScale() {
                if (!canvasOuter || !canvasInner) return;
                const outerW = canvasOuter.clientWidth - 36;
                const outerH = Math.max(380, canvasOuter.clientHeight - 36);
                if (outerW > 0 && outerH > 0) {
                    const scale = Math.min(outerW / canvasW, outerH / canvasH, 1);
                    canvasInner.style.transform = `scale(${scale})`;
                }
            }

            fitCertScale();
            setTimeout(fitCertScale, 50);
        }

        window.openSelectedCertLightbox = function() {
            const template = getSelectedCertTemplate();
            if (!template) return;

            const modal = document.getElementById('certPreviewLightboxModal');
            const content = document.getElementById('certLightboxContent');
            const title = document.getElementById('certLightboxTitle');
            if (!modal || !content) return;

            if (title) title.textContent = 'Bản xem trước: ' + (template.ten || 'Phôi chứng chỉ');

            const filePath = template.template_file_path || '';
            const isPdf = filePath.toLowerCase().endsWith('.pdf');
            const isHtml = Boolean(template.html_content && template.html_content.trim() && !filePath);
            const isPortrait = template.orientation === 'portrait';

            const programTitleInput = document.querySelector('input[name="ten"]') || document.getElementById('fTen');
            const programName = (programTitleInput && programTitleInput.value.trim()) ? programTitleInput.value.trim() : 'Khóa học tiếng Nhật N3';
            const studentName = 'NGUYỄN VĂN A';
            const today = new Date();
            const dateStr = today.getDate().toString().padStart(2, '0') + '/' + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + '/' + 
                            today.getFullYear();
            const certNo = 'CC-' + today.getFullYear() + 
                            (today.getMonth() + 1).toString().padStart(2, '0') + 
                            today.getDate().toString().padStart(2, '0') + '-0001';

            if (isPdf) {
                const fullUrl = formatCertFileUrl(filePath);
                content.innerHTML = `<iframe src="${fullUrl}" style="width:920px; max-width:95vw; height:80vh; border:none; border-radius:8px; background:#fff;"></iframe>`;
            } else if (isHtml) {
                const logicalWidth = isPortrait ? 794 : 1123;
                const logicalHeight = isPortrait ? 1123 : 794;
                const preparedHtml = prepareCertTemplateHtml(template.html_content, {
                    studentName: studentName,
                    programName: programName,
                    dateStr: dateStr,
                    certNo: certNo
                });

                content.innerHTML = `
                    <div style="width:${logicalWidth}px; max-width:94vw; height:${logicalHeight}px; max-height:85vh; margin:auto; background:#ffffff; border-radius:8px; box-shadow:0 20px 50px rgba(0,0,0,0.3); overflow:hidden;">
                        <iframe id="certLightboxHtmlIframe" style="width:100%; height:100%; border:none; background:#ffffff;" sandbox="allow-same-origin"></iframe>
                    </div>
                `;
                const iframe = document.getElementById('certLightboxHtmlIframe');
                if (iframe) {
                    const doc = iframe.contentDocument || iframe.contentWindow.document;
                    doc.open();
                    doc.write(preparedHtml);
                    doc.close();
                }
            } else {
                const canvasW = isPortrait ? 565 : 800;
                const canvasH = isPortrait ? 800 : 565;
                const innerHtml = document.getElementById('certPreviewCanvasInner')?.innerHTML || '';
                const bgUrl = filePath ? formatCertFileUrl(filePath) : '';

                content.innerHTML = `
                    <div style="position:relative; width:${canvasW}px; height:${canvasH}px; min-width:${canvasW}px; min-height:${canvasH}px; margin:20px auto; background-color:#ffffff; background-image:${bgUrl ? `url('${bgUrl}')` : 'none'}; background-size:cover; background-position:center; background-repeat:no-repeat; border-radius:8px; box-shadow:0 20px 50px rgba(0,0,0,0.3); overflow:hidden;">
                        ${innerHtml}
                    </div>
                `;
            }
            modal.style.display = 'flex';
        };

        window.closeSelectedCertLightbox = function() {
            const modal = document.getElementById('certPreviewLightboxModal');
            if (modal) modal.style.display = 'none';
        };

        document.getElementById('certTemplateSelect')?.addEventListener('change', function() {
            renderSelectedCertTemplatePreview();
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
        });

        window.addEventListener('resize', function() {
            const wrapper = document.getElementById('certPreviewWrapper');
            if (wrapper && wrapper.style.display !== 'none') {
                const template = getSelectedCertTemplate();
                if (!template) return;
                const filePath = template.template_file_path || '';
                const isPdf = filePath.toLowerCase().endsWith('.pdf');
                if (isPdf) return;

                const isHtml = Boolean(template.html_content && template.html_content.trim() && !filePath);
                const isPortrait = template.orientation === 'portrait';
                const canvasW = isHtml ? (isPortrait ? 794 : 1123) : (isPortrait ? 565 : 800);
                const canvasH = isHtml ? (isPortrait ? 1123 : 794) : (isPortrait ? 800 : 565);

                const canvasOuter = document.getElementById('certPreviewCanvasOuter');
                const canvasInner = document.getElementById('certPreviewCanvasInner');
                if (canvasOuter && canvasInner) {
                    const outerW = canvasOuter.clientWidth - 36;
                    const outerH = Math.max(380, canvasOuter.clientHeight - 36);
                    if (outerW > 0 && outerH > 0) {
                        const scale = Math.min(outerW / canvasW, outerH / canvasH, 1);
                        canvasInner.style.transform = `scale(${scale})`;
                    }
                }
            }
        });

        setTimeout(renderSelectedCertTemplatePreview, 80);
    </script>
