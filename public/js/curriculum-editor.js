(function (window, document) {
    'use strict';
    const CONTENT_TYPES = ['video', 'audio', 'scorm', 'xapi', 'doc', 'flashcard', 'dialogue', 'vocabulary', 'center_exam', 'hw'];
    const FILE_ACCEPT_MAP = {
        video: '.mp4,.webm,.mov,.avi,.mkv',
        audio: '.mp3,.wav,.m4a,.aac',
        scorm: '.zip',
        xapi: '.zip',
        doc: '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx',
        center_exam: '.json,.zip',
        hw: '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar',
    };
    const MAX_UPLOAD_SIZE = 50 * 1024 * 1024;
    const CURRICULUM_MATERIAL_EXTENSIONS = ['docx', 'doc', 'pdf', 'xls', 'xlsx', 'zip'];
    const CURRICULUM_MATERIAL_ACCEPT = CURRICULUM_MATERIAL_EXTENSIONS.map(function (extension) {
        return '.' + extension;
    }).join(',');
    const FILE_UPLOAD_HINT_MAP = {
        video: 'Định dạng: MP4, WEBM, MOV, AVI, MKV · Tối đa 50 MB',
        audio: 'Định dạng: MP3, WAV, M4A, AAC · Tối đa 50 MB',
        scorm: 'Định dạng: ZIP · Tối đa 50 MB',
        xapi: 'Định dạng: ZIP · Tối đa 50 MB',
        doc: 'Định dạng: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX · Tối đa 50 MB',
        hw: 'Định dạng: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, ZIP, RAR · Tối đa 50 MB',
    };

    // Icons & Colors mapped strictly
    const CONTENT_ICON_MAP = {
        video: { icon: 'fa-video-camera', cls: 'ce-cnt-icon-video' },
        live: { icon: 'fa-podcast', cls: 'ce-cnt-icon-live' },
        live_class: { icon: 'fa-podcast', cls: 'ce-cnt-icon-live' },
        audio: { icon: 'fa-volume-up', cls: 'ce-cnt-icon-audio' },
        pdf: { icon: 'fa-file-pdf-o', cls: 'ce-cnt-icon-pdf' },
        doc: { icon: 'fa-file-text-o', cls: 'ce-cnt-icon-doc' },
        text: { icon: 'fa-file-text-o', cls: 'ce-cnt-icon-doc' },
        ppt: { icon: 'fa-file-powerpoint-o', cls: 'ce-cnt-icon-ppt' },
        slide_ppt: { icon: 'fa-file-powerpoint-o', cls: 'ce-cnt-icon-ppt' },
        youtube: { icon: 'fa-youtube-play', cls: 'ce-cnt-icon-youtube' },
        drive: { icon: 'fa-google', cls: 'ce-cnt-icon-drive' },
        flashcard: { icon: 'fa-clone', cls: 'ce-cnt-icon-flashcard' },
        dialogue: { icon: 'fa-comments', cls: 'ce-cnt-icon-dialogue' },
        vocabulary: { icon: 'fa-font', cls: 'ce-cnt-icon-vocabulary' },
        scorm: { icon: 'fa-cube', cls: 'ce-cnt-icon-scorm' },
        xapi: { icon: 'fa-link', cls: 'ce-cnt-icon-xapi' },
        homework_template: { icon: 'fa-bars', cls: 'ce-cnt-icon-template' },
        speaking_prompt: { icon: 'fa-microphone', cls: 'ce-cnt-icon-mic' },
        ai_prompt: { icon: 'fa-magic', cls: 'ce-cnt-icon-ai' },
        center_exam: { icon: 'fa-pencil-square-o', cls: 'ce-cnt-icon-exam' },
        exam: { icon: 'fa-pencil-square-o', cls: 'ce-cnt-icon-exam' },
        hw: { icon: 'fa-book', cls: 'ce-cnt-icon-hw' },
    };

    const UPLOAD_ENDPOINTS = {
        video: '/admincp/center/bai-giang/upload-ajax',
        audio: '/admincp/center/bai-giang/upload-ajax',
        scorm: '/admincp/center/bai-giang/upload-ajax',
        xapi: '/admincp/center/bai-giang/upload-ajax',
        doc: '/admincp/center/tai-lieu/upload-ajax',
        hw: '/admincp/center/bai-tap/them-ajax',
    };

    function escHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function escAttr(str) {
        return escHtml(str).replace(/'/g, '&#039;');
    }

    function isExamContentType(type) {
        return type === 'exam' || type === 'center_exam';
    }

    function getContentIcon(type) {
        type = String(type || '').toLowerCase();

        return CONTENT_ICON_MAP[type] || { icon: 'fa-file-text-o', cls: 'ce-cnt-icon-doc' };
    }

    function getMaterialIcon(fileName) {
        const cleanName = String(fileName || '').split(/[?#]/)[0];
        const extension = cleanName.includes('.') ? cleanName.split('.').pop().toLowerCase() : '';

        if (extension === 'pdf') return { icon: 'fa-file-pdf-o', color: '#ef4444' };
        if (extension === 'doc' || extension === 'docx') return { icon: 'fa-file-word-o', color: '#2563eb' };
        if (extension === 'xls' || extension === 'xlsx') return { icon: 'fa-file-excel-o', color: '#10b981' };
        if (extension === 'zip') return { icon: 'fa-file-archive-o', color: '#f59e0b' };

        return { icon: 'fa-file-text-o', color: '#64748b' };
    }

    function getSimpleVideoEmbedUrl(url) {
        try {
            const parsed = new URL(url, window.location.origin);
            const host = parsed.hostname.toLowerCase();
            const path = parsed.pathname.replace(/^\/+/, '');

            if (host.includes('youtu.be')) {
                return 'https://www.youtube-nocookie.com/embed/' + (path.split('/')[0] || '') + '?autoplay=1';
            }

            if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
                const v = parsed.searchParams.get('v') || path.split('/')[1] || '';

                return 'https://www.youtube-nocookie.com/embed/' + v + '?autoplay=1';
            }

            if (host.includes('vimeo.com')) {
                const m = path.match(/(?:video\/)?(\d+)/);

                if (m) {
                    return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
                }
            }

            return '';
        } catch (e) {
            return '';
        }
    }

    const EDITOR_SCRIPT_SRC = (document.currentScript && document.currentScript.src) || '';
    const HLS_SCRIPT_SOURCES = [
        EDITOR_SCRIPT_SRC.includes('/js/curriculum-editor.js')
            ? EDITOR_SCRIPT_SRC.split('/js/curriculum-editor.js')[0] + '/vendor/hls.js/hls.min.js'
            : '/vendor/hls.js/hls.min.js',
        'https://cdn.jsdelivr.net/npm/hls.js@1.7.3/dist/hls.min.js',
    ];
    let hlsLoader = null;

    function isHlsUrl(url) {
        try {
            return new URL(url, window.location.origin).pathname.toLowerCase().endsWith('.m3u8');
        } catch (e) {
            return String(url || '').toLowerCase().split(/[?#]/)[0].endsWith('.m3u8');
        }
    }

    function loadHlsLibrary() {
        if (window.Hls) return Promise.resolve(window.Hls);

        if (hlsLoader) return hlsLoader;

        hlsLoader = HLS_SCRIPT_SOURCES.reduce(function (chain, src) {
            return chain.catch(function () {
                return new Promise(function (resolve, reject) {
                    const script = document.createElement('script');

                    script.src = src;
                    script.async = true;
                    script.onload = function () { window.Hls ? resolve(window.Hls) : reject(new Error('hls')); };
                    script.onerror = function () { script.remove(); reject(new Error('hls')); };
                    document.head.appendChild(script);
                });
            });
        }, Promise.reject(new Error('hls'))).catch(function (error) {
            hlsLoader = null;

            throw error;
        });

        return hlsLoader;
    }

    function destroyPreviewHls(box) {
        if (box && box.__ceHls) {
            box.__ceHls.destroy();
            box.__ceHls = null;
        }
    }

    function resolveLegacyCloudworksSegmentUrl(context, hls) {
        try {
            const segmentUrl = new URL(context.url);

            if (segmentUrl.hostname !== 'log.v2.vod.ows.vn' || !context.frag || !hls) {
                return context.url;
            }

            const level = hls.levels[context.frag.level];
            let levelUrl = level ? level.url : '';

            if (Array.isArray(levelUrl)) {
                levelUrl = levelUrl[0] || '';
            }

            const playlistUrl = new URL(levelUrl);

            if (playlistUrl.hostname !== 'storage.cluster.cloudworks.asia') {
                return context.url;
            }

            const playlistName = playlistUrl.pathname.split('/').pop() || '';
            const qualityName = playlistName.replace(/\.m3u8$/i, '');

            if (!qualityName || qualityName === playlistName) {
                return context.url;
            }

            return new URL(qualityName + '_' + String(context.frag.sn).padStart(3, '0') + '.ts', playlistUrl).toString();
        } catch (e) {
            return context.url;
        }
    }

    function renderHlsPreview(url, box) {
        box.innerHTML = '<video controls playsinline style="width:100%;border-radius:8px;background:#000;max-height:500px"></video>';
        const video = box.querySelector('video');
        const showError = function (detail) {
            box.innerHTML = '<div style="padding:16px;border-radius:8px;background:#fef2f2;color:#b91c1c;font-size:13px">Không phát được video HLS từ link này. Vui lòng kiểm tra lại link hoặc quyền truy cập của kho video.'
                + (detail ? ' <span style="color:#94a3b8">(' + escHtml(detail) + ')</span>' : '') + '</div>';
        };
        const playNative = function () {
            if (!video.canPlayType('application/vnd.apple.mpegurl')) {
                showError('hls-not-supported');

                return;
            }

            video.src = url;
            video.addEventListener('error', function () {
                showError('native-media-error-' + (video.error ? video.error.code : 'unknown'));
            }, { once: true });
        };

        loadHlsLibrary().then(function (Hls) {
            if (!video.isConnected) return;

            if (!Hls.isSupported()) {
                playNative();

                return;
            }

            let recoveryAttempts = 0;
            let hls = null;
            class CloudworksLoader extends Hls.DefaultConfig.loader {
                load(context, config, callbacks) {
                    context.url = resolveLegacyCloudworksSegmentUrl(context, hls);
                    super.load(context, config, callbacks);
                }
            }

            hls = new Hls({
                loader: CloudworksLoader,
                startLevel: 0,
                capLevelToPlayerSize: true,
            });
            box.__ceHls = hls;
            hls.on(Hls.Events.ERROR, function (event, data) {
                if (!data || !data.fatal) return;

                if (data.type === Hls.ErrorTypes.NETWORK_ERROR && recoveryAttempts < 1) {
                    recoveryAttempts++;
                    hls.startLoad();

                    return;
                }

                if (data.type === Hls.ErrorTypes.MEDIA_ERROR && recoveryAttempts < 1) {
                    recoveryAttempts++;
                    hls.recoverMediaError();

                    return;
                }

                destroyPreviewHls(box);
                showError(data.details + (data.response && data.response.code ? '-http-' + data.response.code : ''));
            });
            hls.loadSource(url);
            hls.attachMedia(video);
        }).catch(playNative);
    }

    function renderPreviewForUrl(url, type, box) {
        if (!url) {
            alert('Vui lòng nhập link để xem trước.');

            return;
        }

        destroyPreviewHls(box);
        box.style.display = 'block';
        type = String(type || '').toLowerCase();

        if (type === 'video') {
            const embedUrl = getSimpleVideoEmbedUrl(url);

            if (embedUrl) {
                box.innerHTML = '<div style="position:relative;padding-top:56.25%;width:100%;"><iframe src="' + escAttr(embedUrl) + '" style="position:absolute;inset:0;width:100%;height:100%;border:none;border-radius:8px" allowfullscreen></iframe></div>';
            } else if (isHlsUrl(url)) {
                renderHlsPreview(url, box);
            } else {
                box.innerHTML = '<video controls style="width:100%;border-radius:8px;background:#000;max-height:500px" preload="metadata"><source src="' + escAttr(url) + '"></video>';
            }
        } else if (type === 'audio') {
            box.innerHTML = '<audio controls style="width:100%"><source src="' + escAttr(url) + '"></audio>';
        } else if (type === 'doc') {
            if (url.toLowerCase().endsWith('.pdf')) {
                const pdfUrl = url.includes('#') ? url : url + '#toolbar=0';

                box.innerHTML = '<iframe src="' + escAttr(pdfUrl) + '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
            } else {
                const encodedUrl = encodeURIComponent(url);
                const isOffice = url.match(/\.(doc|docx|xls|xlsx|ppt|pptx)$/i);
                const viewerUrl = isOffice
                    ? 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodedUrl
                    : 'https://docs.google.com/gview?url=' + encodedUrl + '&embedded=true';

                box.innerHTML = '<iframe src="' + escAttr(viewerUrl) + '" style="width:100%;height:500px;border:none;border-radius:8px"></iframe>';
            }
        } else {
            box.innerHTML = '<iframe src="' + escAttr(url) + '" style="width:100%;height:600px;border:none;border-radius:8px;background:#fff"></iframe>';
        }
    }

    function createInstance(wrapperEl, options) {
        const isReadOnly = !!options.readOnly || wrapperEl.dataset.readonly === 'true';
        const mode = options.mode === 'flat' ? 'flat' : 'nested';
        const lessonTerminology = options.sessionLabel === 'Bài học';
        const sessionLabel = lessonTerminology ? 'Bài học' : 'Buổi';
        const getData = options.getData;
        const onChange = options.onChange || function () {};
        const contentLibrary = options.contentLibrary || {};
        const onAttachExtra = options.onAttachExtra || function (formData) { return formData; };
        const hooks = options.hooks || {};
        const csrfToken = options.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '';
        const curriculumArchiveMaxMb = Number(wrapperEl.dataset.curriculumArchiveMaxMb || 200);

        const el = {
            wrap: wrapperEl.querySelector('[data-curr-wrap]'),
            modal: document.getElementById(wrapperEl.id + 'ContentModal'),
            libModal: document.getElementById(wrapperEl.id + 'LibraryModal'),
            giaoTrinhPreviewModal: document.getElementById(wrapperEl.id + 'GiaoTrinhPreviewModal'),
        };

        [el.modal, el.libModal].forEach(function (modal) {
            if (modal && modal.closest('form')) {
                document.body.appendChild(modal);
            }
        });

        const subjectSummaryEl = document.querySelector('[data-curr-subject-summary]');
        const standaloneExamsEl = document.querySelector('[data-curr-standalone-exams]');
        const programSurveysEl = document.querySelector('[data-curr-program-surveys]');

        let selectedType = '';
        let modalSelectedFiles = [];
        let modalUploadedItems = [];
        let currentSubjectIdx = 0;
        let currentSessionIdx = 0;
        let activeSubjectIdxForLib = null;
        let uploadInProgress = false;
        let activeCurriculumUploads = 0;
        const curriculumUploadStatuses = new Map();
        const pendingSessions = new WeakSet();

        function notifyUser(message, type) {
            if (typeof hooks.onNotify === 'function') {
                hooks.onNotify(message, type || 'success');
            }
        }

        function resetContentFileSelection() {
            modalSelectedFiles = [];
            modalUploadedItems = [];

            const input = el.modal.querySelector('#uploadPanel input[type="file"]');

            if (input) {
                input.value = '';

                const fileRoot = input.closest('[data-center-form-file]');

                if (fileRoot && window.CenterFormFile) {
                    window.CenterFormFile.setFileLabel(fileRoot, fileRoot.dataset.emptyLabel || 'Chưa chọn tệp', false);
                }
            }

            const preview = el.modal.querySelector('#uploadFilePreview');

            if (preview) preview.innerHTML = '';
        }

        function setContentUploadStatus(state, title, message) {
            const status = el.modal.querySelector('[data-curr-upload-status]');

            if (!status) return;

            status.hidden = state === 'idle';
            status.classList.toggle('is-loading', state === 'loading');
            status.classList.toggle('is-success', state === 'success');
            status.classList.toggle('is-error', state === 'error');

            const icon = status.querySelector('[data-curr-upload-status-icon]');
            const titleEl = status.querySelector('[data-curr-upload-status-title]');
            const messageEl = status.querySelector('[data-curr-upload-status-message]');

            if (icon) {
                icon.innerHTML = state === 'success'
                    ? '<i class="fa fa-check" aria-hidden="true"></i>'
                    : state === 'error'
                        ? '<i class="fa fa-exclamation" aria-hidden="true"></i>'
                        : '';
            }

            if (titleEl && title) titleEl.textContent = title;
            if (messageEl && message) messageEl.textContent = message;
        }

        function wait(milliseconds) {
            return new Promise(function (resolve) {
                window.setTimeout(resolve, milliseconds);
            });
        }

        function runContentUpload(promise, messages) {
            const confirmBtn = el.modal.querySelector('#modalFooterActions .ce-btn-primary');
            const originalHtml = confirmBtn ? confirmBtn.innerHTML : '';
            uploadInProgress = true;
            setContentUploadStatus(
                'loading',
                messages.loadingTitle || 'Đang tải tệp lên',
                messages.loadingMessage || 'Vui lòng không đóng cửa sổ này.'
            );

            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang tải...';
            }

            return promise.then(function (result) {
                setContentUploadStatus(
                    'success',
                    messages.successTitle || 'Tải lên thành công',
                    messages.successMessage || 'Tệp đã sẵn sàng để thêm vào bài học.'
                );

                return wait(700).then(function () { return result; });
            }).catch(function (error) {
                setContentUploadStatus('error', 'Tải lên thất bại', error.message || 'Không thể tải tệp lên.');

                return wait(900).then(function () { throw error; });
            }).finally(function () {
                uploadInProgress = false;
                setContentUploadStatus('idle');

                if (confirmBtn) {
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalHtml;
                }
            });
        }

        function showValidationNotice(title, message) {
            if (typeof hooks.onValidationNotice === 'function') {
                hooks.onValidationNotice(title, message);

                return;
            }

            alert(message);
        }

        function getStandaloneExams() {
            return (typeof hooks.getStandaloneExams === 'function') ? (hooks.getStandaloneExams() || []) : [];
        }

        function getProgramSurveys() {
            return (typeof hooks.getProgramSurveys === 'function') ? (hooks.getProgramSurveys() || []) : [];
        }

        function renderSubjectSummary() {
            if (!subjectSummaryEl) return;
            const subjectList = subjects();
            const syncMarker = '<input type="hidden" name="curriculum_subjects_synced" value="1">';

            if (!subjectList.length || mode === 'flat') {
                subjectSummaryEl.innerHTML = mode === 'flat' ? '' : syncMarker;

                return;
            }

            subjectSummaryEl.innerHTML = syncMarker + subjectList.map(function (s) {
                const subjId = s.subject_id || s.id || 0;
                const name = s.subject_name || s.name || s.ten_monhoc || 'Môn học';
                const code = s.ma_monhoc || s.ma || s.subject_code || '';

                return '<div class="ce-attached-chip">'
                    + '<i class="fa fa-book" aria-hidden="true" style="color:#2563eb;"></i>'
                    + '<span class="ce-attached-name">' + escHtml(name) + (code ? ' (' + escHtml(code) + ')' : '') + '</span>'
                    + '<input type="hidden" name="hocphan_ids[]" value="' + escAttr(String(subjId)) + '">'
                    + '</div>';
            }).join('');
        }

        function renderStandaloneExams() {
            if (!standaloneExamsEl) {
                return;
            }

            const exams = getStandaloneExams();

            if (!exams.length) {
                standaloneExamsEl.innerHTML = '';

                return;
            }

            standaloneExamsEl.innerHTML = exams.map(function (exam, index) {
                return '<div class="ce-attached-chip">'
                    + '<i class="fa fa-file-text-o" aria-hidden="true" style="color:var(--primary-color, #801c1c);"></i>'
                    + '<span class="ce-attached-name">' + escHtml(exam.name || exam.ten || '') + '</span>'
                    + '<input type="hidden" name="standalone_exam_ids[]" value="' + escAttr(String(exam.id)) + '">'
                    + '<button type="button" class="ce-attached-del" data-curr-remove-standalone-exam="' + index + '" title="Gỡ bài thi">&times;</button>'
                    + '</div>';
            }).join('');
        }

        function renderProgramSurveys() {
            if (!programSurveysEl) {
                return;
            }

            const surveys = getProgramSurveys();

            if (!surveys.length) {
                programSurveysEl.innerHTML = '';

                return;
            }

            programSurveysEl.innerHTML = surveys.map(function (s, idx) {
                return '<div class="ce-attached-chip">'
                    + '<i class="fa fa-bar-chart" aria-hidden="true" style="color:#d97706;"></i>'
                    + '<span class="ce-attached-name">' + escHtml(s.name || s.tenmau || '') + '</span>'
                    + '<input type="hidden" name="program_survey_ids[]" value="' + escAttr(String(s.id)) + '">'
                    + '<button type="button" class="ce-attached-del" data-curr-remove-program-survey="' + idx + '" title="Gỡ khảo sát">&times;</button>'
                    + '</div>';
            }).join('');
        }

        function attachSubjectFromSelect() {
            const sel = document.getElementById('hocphanSelect');

            if (!sel || !sel.value) {
                showValidationNotice('Chưa chọn môn học', 'Vui lòng chọn một môn học có sẵn trước khi gắn vào chương trình.');

                return;
            }

            if (typeof hooks.onAttachSubject === 'function') {
                hooks.onAttachSubject(sel);
            }
        }

        function toggleNewSubjectForm() {
            const form = document.getElementById('newSubjectForm');

            if (!form) {
                return;
            }

            const isClosing = form.style.display !== 'none' && form.style.display !== '';

            form.style.display = isClosing ? 'none' : 'block';

            const nameInput = document.getElementById('newSubjName');
            const nameReqMsg = document.getElementById('newSubjNameReqMsg');

            if (nameInput) {
                nameInput.style.borderColor = '';

                if (!isClosing) nameInput.focus();
            }

            if (nameReqMsg) nameReqMsg.style.display = 'none';
        }

        function createSubjectInline(button) {
            const nameInput = document.getElementById('newSubjName');
            const nameReqMsg = document.getElementById('newSubjNameReqMsg');
            const name = nameInput ? nameInput.value.trim() : '';

            if (!name) {
                if (nameReqMsg) {
                    nameReqMsg.style.display = 'block';
                }

                if (nameInput) {
                    nameInput.style.borderColor = '#ef4444';
                    nameInput.focus();
                }

                return;
            }

            if (nameReqMsg) nameReqMsg.style.display = 'none';
            if (nameInput) nameInput.style.borderColor = '';

            if (typeof hooks.onCreateSubject === 'function') {
                const ma = (document.getElementById('newSubjMa') || {}).value || '';

                hooks.onCreateSubject({ name: name, ma: ma.trim() }, button);
            }
        }

        function attachStandaloneExamFromSelect() {
            const sel = document.getElementById('standaloneExamSelect');

            if (!sel || !sel.value) {
                showValidationNotice('Chưa chọn bài thi', 'Vui lòng chọn bài thi trước khi gắn vào chương trình.');

                return;
            }

            if (typeof hooks.onAttachStandaloneExam === 'function') {
                hooks.onAttachStandaloneExam(sel);
            }
        }

        function attachProgramSurveyFromSelect() {
            const sel = document.getElementById('programSurveySelect');

            if (!sel || !sel.value) {
                showValidationNotice('Chưa chọn mẫu khảo sát', 'Vui lòng chọn một mẫu khảo sát từ thư viện trước khi đính kèm.');

                return;
            }

            if (typeof hooks.onAttachProgramSurvey === 'function') {
                hooks.onAttachProgramSurvey(sel);
            }
        }

        function openExamConfigModal(context) {
            if (typeof hooks.onOpenExamConfigModal === 'function') {
                hooks.onOpenExamConfigModal(context);
            } else {
                const modal = document.getElementById('examConfigModal');

                if (modal) {
                    modal.classList.add('show');
                    modal.classList.add('is-visible');
                }
            }
        }

        function populateCurriculumLibSelect() {
            const sel = document.getElementById('currLibSelect');

            if (!sel) return;

            const items = contentLibrary.doc || contentLibrary.tailieu || [];

            if (items.length > 0 && sel.options.length <= 1) {
                let optionsHtml = '<option value="">── Chọn tài liệu ──</option>';

                items.forEach(function (doc) {
                    const id = doc.id || '';
                    const name = doc.ten || doc.name || doc.title || 'Tài liệu';
                    const url = doc.url || doc.file_path || '';

                    optionsHtml += '<option value="' + escAttr(url || id) + '" data-name="' + escAttr(name) + '">' + escHtml(name) + '</option>';
                });

                sel.innerHTML = optionsHtml;

                if (window.CenterSearchableSelect && typeof window.CenterSearchableSelect.sync === 'function') {
                    window.CenterSearchableSelect.sync(sel);
                }
            }
        }

        function openCurriculumLibModal(subjectIdx) {
            activeSubjectIdxForLib = subjectIdx;

            populateCurriculumLibSelect();

            if (typeof hooks.onOpenCurriculumLib === 'function') {
                hooks.onOpenCurriculumLib(subjectIdx);

                return;
            }

            const modal = el.libModal;

            if (modal) {
                modal.classList.add('show');
                modal.classList.add('is-visible');
            }
        }

        function closeCurriculumLibModal() {
            const modal = el.libModal;

            if (modal) {
                modal.classList.remove('show');
                modal.classList.remove('is-visible');
            }

            activeSubjectIdxForLib = null;
        }

        function confirmCurriculumLibSelect() {
            const sel = document.getElementById('currLibSelect');

            if (!sel || !sel.value) {
                alert('Vui lòng chọn một tài liệu từ kho!');

                return;
            }

            const val = sel.value;
            const opt = sel.options[sel.selectedIndex];
            const name = opt ? (opt.dataset.name || opt.text || val) : val;

            if (activeSubjectIdxForLib !== null) {
                const subjectList = subjects();
                const subj = subjectList[activeSubjectIdxForLib];

                if (subj) {
                    if (!subj.giao_trinh_add_lib) subj.giao_trinh_add_lib = [];
                    subj.giao_trinh_add_lib.push({ val: val, name: name });
                    render();
                    notifyChange();
                    notifyUser('Đã gắn tài liệu từ kho.', 'success');
                }
            }

            sel.value = '';

            if (window.CenterSearchableSelect && typeof window.CenterSearchableSelect.sync === 'function') {
                window.CenterSearchableSelect.sync(sel);
            }

            closeCurriculumLibModal();
        }

        function updateGiaoTrinhUploadStatus(subjectIdx, state, message) {
            curriculumUploadStatuses.set(subjectIdx, { state: state, message: message });
            const status = el.wrap.querySelector('[data-curr-giao-trinh-status="' + subjectIdx + '"]');

            if (!status) return;

            const icon = state === 'success'
                ? '<span class="ce-upload-circle is-success"><i class="fa fa-check" aria-hidden="true"></i></span>'
                : state === 'error'
                    ? '<span class="ce-upload-circle is-error"><i class="fa fa-exclamation" aria-hidden="true"></i></span>'
                    : '<span class="ce-upload-circle is-loading" aria-hidden="true"></span>';

            status.className = 'ce-giao-trinh-upload-status is-visible is-' + state;
            status.innerHTML = icon + '<span>' + escHtml(message) + '</span>';
        }

        async function curriculumArchiveRequest(url, options) {
            const response = await fetch(url, options);
            const data = await response.json().catch(function () { return {}; });

            if (!response.ok) {
                throw new Error(data.error || data.message || 'Không thể xử lý giáo trình.');
            }

            return data;
        }

        async function uploadCurriculumArchive(file, subjectIdx) {
            const endpoint = '/admincp/center/tai-lieu/curriculum-archive';
            const signed = await curriculumArchiveRequest(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: JSON.stringify({ name: file.name, size: file.size }),
            });

            let upload;

            try {
                upload = await fetch(signed.url, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/zip' },
                    body: file,
                });
            } catch (error) {
                throw new Error('Không thể tải ZIP lớn trực tiếp lên kho tài liệu. Vui lòng báo quản trị viên kiểm tra quyền tải lên từ trình duyệt.');
            }

            if (!upload.ok) {
                throw new Error('Kho tài liệu từ chối ZIP lớn. Vui lòng báo quản trị viên kiểm tra quyền tải lên.');
            }

            updateGiaoTrinhUploadStatus(subjectIdx, 'loading', 'Đang giải nén giáo trình...');
            await curriculumArchiveRequest(endpoint + '/' + encodeURIComponent(signed.id) + '/complete', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
            });

            let pollErrors = 0;

            for (let attempt = 0; attempt < 720; attempt++) {
                await new Promise(function (resolve) { setTimeout(resolve, 2500); });
                let result;

                try {
                    result = await curriculumArchiveRequest(endpoint + '/' + encodeURIComponent(signed.id), {
                        headers: { Accept: 'application/json' },
                    });
                } catch (error) {
                    pollErrors++;
                    if (pollErrors < 4) continue;
                    throw error;
                }

                pollErrors = 0;

                if (result.status === 'completed') return result.items || [];
                if (result.status === 'failed') throw new Error(result.error || 'Không thể giải nén giáo trình.');
            }

            throw new Error('Giải nén mất quá nhiều thời gian. Vui lòng tải lại trang để kiểm tra.');
        }

        async function uploadCurriculumDocument(file) {
            const fd = new FormData();

            fd.append('_token', csrfToken);
            fd.append('file', file);
            fd.append('ten', file.name);
            fd.append('upload_context', 'curriculum_material');

            const response = await fetch('/admincp/center/tai-lieu/upload-ajax', {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: fd,
            });
            const data = await response.json().catch(function () { return {}; });

            if (!response.ok || !data.success) {
                if (response.status === 413) {
                    throw new Error('Máy chủ từ chối tệp quá lớn. Cần tăng giới hạn tải lên trên máy chủ.');
                }

                throw new Error(data.message || data.error || 'Không thể tải lên ' + file.name + '.');
            }

            return Array.isArray(data.items) ? data.items : [data];
        }

        function handleGiaoTrinhUpload(input, subjectIdx) {
            const files = Array.from(input.files || []);

            if (!files.length) return;

            for (const file of files) {
                const extension = file.name.includes('.') ? file.name.split('.').pop().toLowerCase() : '';
                const maxMb = extension === 'zip' ? curriculumArchiveMaxMb : 50;

                if (file.size > maxMb * 1024 * 1024) {
                    notifyUser('Tệp "' + file.name + '" vượt quá dung lượng tối đa ' + maxMb + ' MB.', 'error');
                    input.value = '';

                    return;
                }

                if (CURRICULUM_MATERIAL_EXTENSIONS.indexOf(extension) === -1) {
                    notifyUser('Tệp "' + file.name + '" không đúng định dạng. Chỉ chấp nhận DOCX, DOC, PDF, XLS, XLSX hoặc ZIP.', 'error');
                    input.value = '';

                    return;
                }
            }

            const subjectList = subjects();
            const subj = subjectList[subjectIdx];

            if (!subj) return;

            if (!subj.giao_trinh_add_lib) subj.giao_trinh_add_lib = [];

            const uploadButton = input.closest('label');
            const uploadMessage = 'Đang tải ' + files.length + ' tài liệu giáo trình...';
            input.disabled = true;

            if (uploadButton) {
                uploadButton.classList.add('is-uploading');
            }

            updateGiaoTrinhUploadStatus(subjectIdx, 'loading', uploadMessage);
            notifyUser(uploadMessage, 'info');

            activeCurriculumUploads++;

            (async function () {
                let total = 0;

                for (const file of files) {
                    const extension = file.name.split('.').pop().toLowerCase();
                    const directArchive = extension === 'zip' && file.size > MAX_UPLOAD_SIZE;

                    if (extension === 'zip' && !directArchive) {
                        updateGiaoTrinhUploadStatus(subjectIdx, 'loading', 'Đang tải và giải nén giáo trình...');
                    }

                    const uploaded = directArchive
                        ? await uploadCurriculumArchive(file, subjectIdx)
                        : await uploadCurriculumDocument(file);

                    for (const item of uploaded) {
                        const url = item.url || item.file_url || '';

                        if (!url) throw new Error('Tài liệu ' + (item.ten || file.name) + ' không có đường dẫn hợp lệ.');

                        const name = item.ten || file.name;
                        subj.giao_trinh_add_lib.push({ id: item.id || '', val: url, name: name, fileName: name });
                        if (!Array.isArray(contentLibrary.doc)) contentLibrary.doc = [];
                        contentLibrary.doc.push({ id: item.id, ten: name, file_name: name, file_path: url });
                        total++;
                    }

                    render();
                    notifyChange();
                    updateGiaoTrinhUploadStatus(subjectIdx, 'loading', 'Đã xử lý ' + total + ' tài liệu. Đang tiếp tục...');
                }

                const successMessage = 'Đã tải lên ' + total + ' tài liệu giáo trình.';
                updateGiaoTrinhUploadStatus(subjectIdx, 'success', successMessage);
                notifyUser(successMessage, 'success');
            })().catch(function (error) {
                const message = error.message || 'Không thể tải lên tài liệu giáo trình.';

                updateGiaoTrinhUploadStatus(subjectIdx, 'error', message);
                notifyUser(message, 'error');
            }).finally(function () {
                activeCurriculumUploads--;
                input.disabled = false;
                input.value = '';
                el.wrap.querySelectorAll('[data-curr-giao-trinh-upload]').forEach(function (element) {
                    element.disabled = activeCurriculumUploads > 0;
                });

                if (uploadButton) {
                    uploadButton.classList.remove('is-uploading');
                }
            });
        }

        function subjects() {
            const data = getData() || [];

            if (mode === 'flat') {
                return [{ subject_id: 0, subject_name: '', program_name: '', sessions: data }];
            }

            return data;
        }

        function sessionsOf(subjectIdx) {
            if (mode === 'flat') {
                return getData() || [];
            }

            return (subjects()[subjectIdx] || {}).sessions || (subjects()[subjectIdx] || {}).lessons || [];
        }

        function contentsOf(session) {
            if (!session) {
                return [];
            }

            if (!Array.isArray(session.comps)) {
                session.comps = Array.isArray(session.items) ? session.items : [];
            }

            session.comps.forEach(function (item) {
                if (item.type === 'doc' && (contentLibrary.flashcard || []).some(function (card) {
                    return String(card.id) === String(item.sourceId);
                })) {
                    item.type = 'flashcard';
                }
                if (item.type === 'doc' && (contentLibrary.dialogue || []).some(function (dialogue) {
                    return String(dialogue.id) === String(item.sourceId);
                })) {
                    item.type = 'dialogue';
                }
                if (item.type === 'doc' && (contentLibrary.vocabulary || []).some(function (wordList) {
                    return String(wordList.id) === String(item.sourceId);
                })) {
                    item.type = 'vocabulary';
                }
            });

            return session.comps;
        }

        function showFlashcardPreview(subjectIdx, sessionIdx, compIdx) {
            const item = contentsOf(sessionsOf(subjectIdx)[sessionIdx])[compIdx];
            const panel = document.getElementById('flashcard-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx);

            if (!item || !panel) return;
            if (panel.style.display !== 'none') {
                panel.style.display = 'none';
                panel.replaceChildren();
                return;
            }

            const material = (contentLibrary.flashcard || []).find(function (card) {
                return String(card.id) === String(item.sourceId);
            });
            let payload = (item.class_copy || item.programFlashcardCopy || item.program_flashcard_copy) && item.flashcards_payload
                ? item.flashcards_payload
                : (material?.payload || {});
            if (typeof payload === 'string') {
                try { payload = JSON.parse(payload); } catch (error) { payload = {}; }
            }
            const cards = Array.isArray(payload.cards) ? payload.cards.filter(function (card) {
                return card && String(card.front || '').trim() && String(card.back || '').trim();
            }) : [];

            panel.style.display = 'block';
            if (!cards.length) {
                panel.textContent = 'Bộ Flashcard này chưa có thẻ để xem.';
                return;
            }

            panel.innerHTML = '<div style="color:#64748b;font-size:12px;font-weight:700;margin-bottom:10px" data-flashcard-progress></div>' +
                '<button type="button" data-flashcard-card style="display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px;width:100%;min-height:190px;padding:24px;border:1px solid #dbe4ef;border-radius:16px;background:#fff;cursor:pointer;box-shadow:0 10px 24px rgba(15,23,42,.06)"><span data-flashcard-side style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase"></span><span data-flashcard-text style="font-size:clamp(20px,3vw,30px);font-weight:800;white-space:pre-wrap;overflow-wrap:anywhere"></span><span style="font-size:12px;color:#64748b">Bấm để lật thẻ</span></button>' +
                '<div style="display:flex;justify-content:center;gap:10px;margin-top:12px"><button type="button" data-flashcard-prev class="ce-btn ce-btn-outline">← Thẻ trước</button><button type="button" data-flashcard-next class="ce-btn ce-btn-outline">Thẻ sau →</button></div>';

            let index = 0;
            let flipped = false;
            const previous = panel.querySelector('[data-flashcard-prev]');
            const next = panel.querySelector('[data-flashcard-next]');
            const renderCard = function () {
                panel.querySelector('[data-flashcard-progress]').textContent = 'Thẻ ' + (index + 1) + ' / ' + cards.length;
                panel.querySelector('[data-flashcard-side]').textContent = flipped ? 'Mặt sau' : 'Mặt trước';
                panel.querySelector('[data-flashcard-text]').textContent = flipped ? cards[index].back : cards[index].front;
                previous.disabled = index === 0;
                next.disabled = index === cards.length - 1;
            };
            panel.querySelector('[data-flashcard-card]').addEventListener('click', function () { flipped = !flipped; renderCard(); });
            previous.addEventListener('click', function () { index--; flipped = false; renderCard(); });
            next.addEventListener('click', function () { index++; flipped = false; renderCard(); });
            renderCard();
        }

        function showDialoguePreview(subjectIdx, sessionIdx, compIdx) {
            const item = contentsOf(sessionsOf(subjectIdx)[sessionIdx])[compIdx];
            const panel = document.getElementById('dialogue-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx);
            if (!item || !panel) return;
            if (panel.style.display !== 'none') {
                panel.style.display = 'none';
                panel.replaceChildren();
                return;
            }
            const material = (contentLibrary.dialogue || []).find(function (dialogue) {
                return String(dialogue.id) === String(item.sourceId);
            });
            panel.style.display = 'block';
            const privatePayload = item.class_dialogue_copy
                ? item.dialogue_payload
                : (item.programDialogueCopy || item.program_dialogue_copy
                    ? (item.program_dialogue_payload || item.dialogue_payload)
                    : null);
            window.CenterDialogueViewer.render(panel, privatePayload || material?.payload || '', material?.file_path || '', item.name || material?.ten || 'Mẫu hội thoại');
        }

        function showVocabularyPreview(subjectIdx, sessionIdx, compIdx) {
            const item = contentsOf(sessionsOf(subjectIdx)[sessionIdx])[compIdx];
            const panel = document.getElementById('vocabulary-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx);
            if (!item || !panel) return;
            if (panel.style.display !== 'none') {
                panel.style.display = 'none';
                panel.replaceChildren();
                return;
            }
            const material = (contentLibrary.vocabulary || []).find(function (entry) {
                return String(entry.id) === String(item.sourceId);
            });
            const privatePayload = item.class_vocabulary_copy
                ? item.vocabulary_payload
                : (item.programVocabularyCopy || item.program_vocabulary_copy
                    ? (item.program_vocabulary_payload || item.vocabulary_payload)
                    : null);
            panel.style.display = 'block';
            const pdfUrl = material?.id ? '/admincp/center/tai-lieu/' + encodeURIComponent(material.id) + '/preview-pdf' : '';
            window.CenterVocabularyEditor.preview(panel, privatePayload || material?.payload || '', material?.file_path || '', pdfUrl);
        }

        function onlineSchedulesOf(session) {
            if (!session) {
                return [];
            }

            if (Array.isArray(session.online_sessions)) {
                return session.online_sessions.filter(Boolean);
            }

            return session.online_session ? [session.online_session] : [];
        }

        function notifyChange() {
            onChange(getData());
        }

        function toggleSubjectCollapse(subjectIdx) {
            const subject = subjects()[subjectIdx];

            if (!subject) return;

            subject._collapsed = !subject._collapsed;

            const bodyNode = el.wrap.querySelector('[data-curr-subject-body="' + subjectIdx + '"]');
            const iconNode = el.wrap.querySelector('[data-curr-subject-toggle-icon="' + subjectIdx + '"]');

            if (bodyNode) {
                bodyNode.style.display = subject._collapsed ? 'none' : 'block';
            }

            if (iconNode) {
                iconNode.className = subject._collapsed ? 'fa fa-chevron-right' : 'fa fa-chevron-down';
            }
        }

        function toggleSessionCollapse(subjectIdx, sessionIdx) {
            const sessions = sessionsOf(subjectIdx);
            const session = sessions[sessionIdx];

            if (!session) return;

            session._collapsed = !session._collapsed;

            const bodyNode = el.wrap.querySelector('[data-curr-session-body="' + subjectIdx + ':' + sessionIdx + '"]');
            const iconNode = el.wrap.querySelector('[data-curr-session-toggle-icon="' + subjectIdx + ':' + sessionIdx + '"]');

            if (bodyNode) {
                bodyNode.style.display = session._collapsed ? 'none' : 'block';
            }

            if (iconNode) {
                iconNode.className = session._collapsed ? 'fa fa-chevron-right' : 'fa fa-chevron-down';
            }
        }

        function render() {
            if (!el.wrap) {
                return;
            }

            const subjectList = subjects();

            renderSubjectSummary();

            if (!subjectList.length) {
                el.wrap.innerHTML = '<div class="ce-empty-state"><i class="fa fa-inbox" aria-hidden="true" style="font-size:28px;"></i><span>Chưa có nội dung nào. Thêm môn học hoặc tạo ' + (lessonTerminology ? 'bài học' : 'buổi học') + ' để bắt đầu.</span></div>';

                return;
            }

            let html = '';

            subjectList.forEach(function (subject, subjectIdx) {
                const showHeader = mode === 'nested';
                const subjId = subject.subject_id || subject.id || 0;
                const subjName = subject.subject_name || subject.name || subject.ten_monhoc || 'Môn học';
                const subjCode = subject.ma_monhoc || subject.ma || subject.subject_code || subject.mahocphan || ('MH0' + (subjectIdx + 1));
                const isCollapsed = !!subject._collapsed;
                const chevronClass = isCollapsed ? 'fa fa-chevron-right' : 'fa fa-chevron-down';
                const addSessionBtn = isReadOnly ? '' : '<button type="button" class="ce-btn ce-btn-primary ce-btn-full" style="margin-top:12px;" data-curr-add-session="' + subjectIdx + '"><i class="fa fa-plus-circle" aria-hidden="true"></i> Thêm ' + (lessonTerminology ? 'bài học' : 'buổi học') + ' mới</button>';

                if (showHeader) {
                    html += '<div class="ce-subject-block"><div class="ce-subject-head" data-curr-toggle-subject="' + subjectIdx + '" title="Click để thu gọn / mở rộng môn học">'
                        + '<div class="ce-subj-title-wrap">'
                        + '<button type="button" class="ce-subj-toggle-btn" aria-label="Thu gọn"><i class="' + chevronClass + '" data-curr-subject-toggle-icon="' + subjectIdx + '"></i></button>'
                        + '<span class="ce-subj-num">' + (subjectIdx + 1) + '</span>'
                        + '<span class="ce-subj-title">' + escHtml(subjName) + '</span>'
                        + '<span class="ce-subj-code-badge">&lt;/&gt; Mã: ' + escHtml(subjCode) + '</span>'
                        + '</div>'
                        + (isReadOnly ? '' : '<div><button type="button" class="ce-btn ce-btn-danger-outline ce-btn-sm" data-curr-remove-subject="' + subjectIdx + '"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa môn</button></div>')
                        + '</div><div class="ce-subj-body" data-curr-subject-body="' + subjectIdx + '" style="display:' + (isCollapsed ? 'none' : 'block') + ';">';

                    // Render Redesigned Giáo Trình Môn Học Component Box (Item 2 Fix)
                    html += renderGiaoTrinhBoxHtml(subject, subjectIdx, subjId);
                }

                html += renderSessionsHtml(subjectIdx);
                html += addSessionBtn;

                if (showHeader) {
                    html += '</div></div>';
                }
            });

            el.wrap.innerHTML = html;
            el.wrap.querySelectorAll('[data-curr-giao-trinh-upload]').forEach(function (input) {
                input.disabled = activeCurriculumUploads > 0;
            });
            curriculumUploadStatuses.forEach(function (status, subjectIdx) {
                updateGiaoTrinhUploadStatus(subjectIdx, status.state, status.message);
            });
        }

        function renderGiaoTrinhBoxHtml(subject, subjectIdx, subjId) {
            let html = '<div class="ce-giao-trinh-section"><div class="ce-giao-trinh-card">'
                + '<div class="ce-giao-trinh-header">'
                + '<span class="ce-giao-trinh-icon-badge"><i class="fa fa-book" aria-hidden="true"></i></span>'
                + '<span>Giáo trình môn học</span>'
                + '</div>';
            let fileListHtml = '<div class="ce-file-chips-wrap">';

            // Existing files or library files
            let rawFiles = subject.giao_trinh_files || subject.giao_trinh || '';
            const existingFiles = typeof rawFiles === 'string' ? rawFiles.split(',').filter(Boolean) : (Array.isArray(rawFiles) ? rawFiles : []);
            const libFiles = subject.giao_trinh_add_lib || subject.giao_trinh_lib || [];

            existingFiles.forEach(function (fileUrl, fIdx) {
                if (!fileUrl) return;

                const material = (contentLibrary.doc || []).find(function (doc) {
                    return (doc.url || doc.file_path || '') === fileUrl;
                });
                const storedName = String(fileUrl).split('/').pop() || fileUrl;
                const fileName = material
                    ? (material.file_name || material.ten || material.name || storedName)
                    : storedName;
                const fileIcon = getMaterialIcon(fileName || fileUrl);

                fileListHtml += '<span class="ce-file-chip"><i class="fa ' + fileIcon.icon + '" aria-hidden="true" style="color:' + fileIcon.color + ';"></i> <span>' + escHtml(fileName) + '</span>'
                    + '<button type="button" class="ce-file-preview" data-curr-preview-giao-trinh-file="' + subjectIdx + ':' + fIdx + '" title="Xem trước" aria-label="Xem trước ' + escAttr(fileName) + '"><i class="fa fa-eye" aria-hidden="true"></i></button>'
                    + (isReadOnly ? '' : '<button type="button" class="ce-file-del" data-curr-remove-giao-trinh-file="' + subjectIdx + ':' + fIdx + '" title="Xóa file"><i class="fa fa-trash-o" aria-hidden="true"></i></button>') + '</span>';
            });

            libFiles.forEach(function (lib, lidx) {
                const name = typeof lib === 'object' ? (lib.name || lib.val) : lib;
                const value = typeof lib === 'object' ? (lib.val || lib.url || '') : lib;
                const fileIcon = getMaterialIcon(name || value);

                fileListHtml += '<span class="ce-file-chip"><i class="fa ' + fileIcon.icon + '" aria-hidden="true" style="color:' + fileIcon.color + ';"></i> <span>' + escHtml(name) + '</span>'
                    + '<button type="button" class="ce-file-preview" data-curr-preview-giao-trinh-lib="' + subjectIdx + ':' + lidx + '" title="Xem trước" aria-label="Xem trước ' + escAttr(name) + '"><i class="fa fa-eye" aria-hidden="true"></i></button>'
                    + (isReadOnly ? '' : '<button type="button" class="ce-file-del" data-curr-remove-giao-trinh-lib="' + subjectIdx + ':' + lidx + '" title="Xóa file"><i class="fa fa-trash-o" aria-hidden="true"></i></button>') + '</span>';
                fileListHtml += '<input type="hidden" name="add_giao_trinh_lib_' + escAttr(String(subjId)) + '[]" value="' + escAttr(value) + '">';
            });

            (subject.giao_trinh_remove || []).forEach(function (fileUrl) {
                fileListHtml += '<input type="hidden" name="remove_giao_trinh_' + escAttr(String(subjId)) + '[]" value="' + escAttr(fileUrl) + '">';
            });

            if (!isReadOnly) {
                html += '<div class="ce-giao-trinh-actions">';
                html += '<label class="ce-btn ce-btn-outline ce-btn-sm" style="cursor:pointer;"><i class="fa fa-cloud-upload" aria-hidden="true"></i> Tải lên giáo trình<input type="file" name="giao_trinh_' + subjId + '[]" accept="' + CURRICULUM_MATERIAL_ACCEPT + '" multiple style="display:none" data-curr-giao-trinh-upload="' + subjectIdx + '"></label>';
                html += '<button type="button" class="ce-btn ce-btn-outline ce-btn-sm" style="color:#2563eb;border-color:#bfdbfe;background:#eff6ff;" data-curr-open-curriculum-lib="' + subjectIdx + '"><i class="fa fa-folder-open" aria-hidden="true"></i> Chọn từ kho tài liệu</button>';
                html += '<span class="ce-giao-trinh-upload-status" data-curr-giao-trinh-status="' + subjectIdx + '" role="status" aria-live="polite"></span>';
                html += '</div>';
                html += '<span class="ce-giao-trinh-note">(DOCX, DOC, PDF, XLS, XLSX tối đa 50 MB; ZIP tối đa ' + curriculumArchiveMaxMb + ' MB)</span>';
            }
            if (existingFiles.length + libFiles.length) {
                html += '<div class="ce-giao-trinh-list-title">Tài liệu giáo trình (' + (existingFiles.length + libFiles.length) + ')</div>';
            }
            html += fileListHtml + '</div></div></div>';

            return html;
        }

        function closeGiaoTrinhPreview() {
            const modal = el.giaoTrinhPreviewModal;

            if (!modal) return;

            modal.classList.remove('show');
            modal.querySelector('[data-curr-giao-trinh-preview-body]')?.replaceChildren();
        }

        function openGiaoTrinhPreview(subjectIdx, fileIdx, fromLibrary) {
            const subject = subjects()[subjectIdx];

            if (!subject || !el.giaoTrinhPreviewModal) return;

            const rawFiles = subject.giao_trinh_files || subject.giao_trinh || '';
            const existingFiles = Array.isArray(rawFiles) ? rawFiles : String(rawFiles).split(',').filter(Boolean);
            const libraryFiles = subject.giao_trinh_add_lib || subject.giao_trinh_lib || [];
            const file = fromLibrary ? libraryFiles[fileIdx] : existingFiles[fileIdx];
            const url = typeof file === 'object' ? (file.val || file.url || '') : file;

            if (!url) return;

            const material = (contentLibrary.doc || []).find(function (doc) {
                return (doc.url || doc.file_path || '') === url;
            });
            const name = typeof file === 'object'
                ? (file.name || material?.file_name || material?.ten || String(url).split('/').pop())
                : (material?.file_name || material?.ten || String(url).split('/').pop());
            const materialId = (typeof file === 'object' ? file.id : null) || material?.id;
            let fileUrl;

            try {
                fileUrl = new URL(url, window.location.origin);
            } catch (error) {
                notifyUser('Đường dẫn tài liệu không hợp lệ.', 'error');

                return;
            }

            if (!['http:', 'https:'].includes(fileUrl.protocol)) {
                notifyUser('Đường dẫn tài liệu không hợp lệ.', 'error');

                return;
            }

            const modal = el.giaoTrinhPreviewModal;
            const body = modal.querySelector('[data-curr-giao-trinh-preview-body]');
            const link = modal.querySelector('[data-curr-giao-trinh-preview-link]');
            const extension = String(name || '').split('.').pop().toLowerCase();
            const isPdf = extension === 'pdf';
            const isOffice = ['doc', 'docx', 'xls', 'xlsx'].includes(extension);

            modal.querySelector('[data-curr-giao-trinh-preview-title]').textContent = name || 'Tài liệu giáo trình';
            link.href = fileUrl.href;
            body.replaceChildren();

            if (isPdf || isOffice) {
                const frame = document.createElement('iframe');
                frame.title = name || 'Xem trước tài liệu';
                frame.src = isPdf
                    ? (materialId ? '/admincp/center/tai-lieu/' + encodeURIComponent(materialId) + '/preview-pdf' : fileUrl.href)
                    : 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(fileUrl.href);
                frame.setAttribute('allowfullscreen', '');
                body.appendChild(frame);
            } else {
                const message = document.createElement('p');
                message.textContent = 'Định dạng này chưa hỗ trợ xem trước. Bạn có thể mở file gốc bằng liên kết bên dưới.';
                body.appendChild(message);
            }

            modal.classList.add('show');
        }

        function renderSessionsHtml(subjectIdx) {
            const sessions = sessionsOf(subjectIdx);
            let html = '';

            sessions.forEach(function (session, sessionIdx) {
                const sid = sessionIdx + 1;
                if (lessonTerminology && /^Buổi \d+$/.test(String(session.title || ''))) {
                    session.title = sessionLabel + ' ' + sid;
                }
                const sessionTitle = session.title || (sessionLabel + ' ' + sid);
                const isCollapsed = !!session._collapsed;
                const chevronClass = isCollapsed ? 'fa fa-chevron-right' : 'fa fa-chevron-down';
                const schedules = onlineSchedulesOf(session);
                const scheduleDateLabel = session.schedule_date_label
                    || (schedules.length ? (schedules[0].date_label || '') : '');
                const onlineSessionIds = schedules.map(function (schedule) {
                    return String(schedule.id || '');
                });

                const extraSessionActions = (typeof hooks.renderSessionHeaderActions === 'function')
                    ? (hooks.renderSessionHeaderActions(subjectIdx, sessionIdx, session, pendingSessions.has(session)) || '')
                    : '';
                const headClass = 'ce-lesson-head' + (extraSessionActions ? ' has-extra-actions' : '');

                html += '<div class="ce-lesson-block" data-sid="' + sid + '">';
                html += '<div class="' + headClass + '" data-curr-toggle-session="' + subjectIdx + ':' + sessionIdx + '" title="Click để thu gọn / mở rộng ' + (lessonTerminology ? 'bài học' : 'buổi học') + '">';
                html += '<div class="ce-session-title-wrap">';
                html += '<button type="button" class="ce-session-toggle-btn" aria-label="Thu gọn"><i class="' + chevronClass + '" data-curr-session-toggle-icon="' + subjectIdx + ':' + sessionIdx + '"></i></button>';
                if (isReadOnly) {
                    html += '<span class="ce-session-title-text" style="font-weight:700;font-size:14px;color:#1e293b;margin-left:4px;">' + escHtml(sessionTitle) + '</span>';
                } else {
                    html += '<input type="text" class="ce-session-title-input" size="' + Math.min(Math.max(sessionTitle.length, 6), 45) + '" value="' + escAttr(sessionTitle) + '" data-curr-session-title="' + subjectIdx + ':' + sessionIdx + '" onclick="event.stopPropagation()" placeholder="Nhập tiêu đề ' + (lessonTerminology ? 'bài học' : 'buổi học') + '...">';
                }
                if (scheduleDateLabel && !contentsOf(session).length) {
                    html += '<span class="ce-session-date"><i class="fa fa-calendar-o" aria-hidden="true"></i> ' + escHtml(scheduleDateLabel) + '</span>';
                }
                html += '</div>';
                if (extraSessionActions && !isReadOnly) {
                    html += '<div class="ce-session-extra-actions">' + extraSessionActions + '</div>';
                }
                if (!isReadOnly) {
                    html += '<button type="button" class="ce-btn ce-btn-danger-outline ce-btn-sm ce-session-remove-btn" data-curr-remove-session="' + subjectIdx + ':' + sessionIdx + '" title="Xóa ' + (lessonTerminology ? 'bài học' : 'buổi') + '"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa ' + (lessonTerminology ? 'bài học' : 'buổi') + '</button>';
                }
                html += '</div>';
                html += '<div class="ce-lesson-body" data-curr-session-body="' + subjectIdx + ':' + sessionIdx + '" style="display:' + (isCollapsed ? 'none' : 'block') + ';">';

                html += '<input type="hidden" name="lesson_subj[]" value="' + subjectIdx + '">';
                html += '<input type="hidden" name="lesson_title[]" value="' + escAttr(session.title || '') + '">';

                const items = contentsOf(session);

                items.forEach(function (comp, compIdx) {
                    const info = getContentIcon(comp.type);
                    const isLiveType = (comp.type === 'live' || comp.type === 'live_class');

                    if (isLiveType && onlineSessionIds.includes(String(comp.sourceId || ''))) {
                        return;
                    }

                    const previewClass = comp.cho_phep_xem_truoc ? 'is-preview' : '';
                    const previewTitle = comp.cho_phep_xem_truoc ? 'Đang cho phép xem thử' : 'Bật xem thử';
                    const previewIcon = comp.cho_phep_xem_truoc ? 'fa-eye' : 'fa-eye-slash';
                    html += '<div class="ce-cnt-item">';
                    html += '<div class="ce-cnt-icon ' + info.cls + '"><i class="fa ' + info.icon + '" aria-hidden="true"></i></div>';
                    html += '<div class="ce-cnt-info">' + escHtml(comp.name || comp.ten || '') + '</div>';
                    if (comp.session_date_label) {
                        html += '<span class="ce-cnt-date">' + escHtml(comp.session_date_label) + '</span>';
                    }
                    html += '<div class="ce-cnt-actions">';
                    html += '<span class="ce-cnt-meta">' + ((comp.type === 'flashcard' && (comp.class_copy || comp.programFlashcardCopy || comp.program_flashcard_copy)) || (comp.type === 'dialogue' && (comp.class_dialogue_copy || comp.programDialogueCopy || comp.program_dialogue_copy)) || (comp.type === 'vocabulary' && (comp.class_vocabulary_copy || comp.programVocabularyCopy || comp.program_vocabulary_copy)) ? 'BẢN RIÊNG' : escHtml(String(comp.type || '').toUpperCase())) + '</span>';
                    if (comp.type === 'flashcard') {
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-view" data-curr-view-flashcard="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="Xem bộ thẻ"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>';
                    } else if (comp.type === 'dialogue') {
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-view" data-curr-view-dialogue="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="Xem hội thoại"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>';
                    } else if (comp.type === 'vocabulary') {
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-view" data-curr-view-vocabulary="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="Xem từ vựng"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>';
                    }
                    if (!isLiveType) {
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-preview ' + previewClass + '" data-curr-toggle-preview="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="' + previewTitle + '"><i class="fa ' + previewIcon + '" aria-hidden="true"></i></button>';
                    }
                    if (!isReadOnly) {
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-edit" data-curr-edit-content="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="' + (isLiveType ? 'Sửa buổi trực tuyến' : 'Sửa nội dung') + '"><i class="fa fa-pencil" aria-hidden="true"></i></button>';
                        html += '<button type="button" class="ce-cnt-act-btn ce-cnt-act-btn-del" data-curr-remove-content="' + subjectIdx + ':' + sessionIdx + ':' + compIdx + '" title="' + (isLiveType ? 'Xóa buổi trực tuyến' : 'Xóa') + '"><i class="fa fa-trash-o" aria-hidden="true"></i></button>';
                    }
                    html += '</div>';

                    // Hidden Form Inputs for submitting wizard form
                    html += '<input type="hidden" name="content_subj[]" value="' + subjectIdx + '">';
                    html += '<input type="hidden" name="content_lesson[]" value="' + sessionIdx + '">';
                    html += '<input type="hidden" name="content_type[]" value="' + escAttr(comp.type || 'doc') + '">';
                    html += '<input type="hidden" name="content_name[]" value="' + escAttr(comp.name || comp.ten || '') + '">';
                    html += '<input type="hidden" name="content_source_id[]" value="' + escAttr(comp.sourceId || '') + '">';
                    html += '<input type="hidden" name="content_program_copy[]" value="' + (comp.programCopy ? 1 : 0) + '">';
                    html += '<input type="hidden" name="content_flashcard_copy[]" value="' + (comp.type === 'flashcard' && (comp.programFlashcardCopy || comp.program_flashcard_copy) ? 1 : 0) + '">';
                    html += '<input type="hidden" name="content_flashcards_payload[]" value="' + escAttr(comp.type === 'flashcard' ? (comp.flashcards_payload || '') : '') + '">';
                    html += '<input type="hidden" name="content_dialogue_copy[]" value="' + (comp.type === 'dialogue' && (comp.programDialogueCopy || comp.program_dialogue_copy) ? 1 : 0) + '">';
                    html += '<input type="hidden" name="content_dialogue_payload[]" value="' + escAttr(comp.type === 'dialogue' ? (comp.dialogue_payload || '') : '') + '">';
                    html += '<input type="hidden" name="content_vocabulary_copy[]" value="' + (comp.type === 'vocabulary' && (comp.programVocabularyCopy || comp.program_vocabulary_copy) ? 1 : 0) + '">';
                    html += '<input type="hidden" name="content_vocabulary_payload[]" value="' + escAttr(comp.type === 'vocabulary' ? (comp.vocabulary_payload || '') : '') + '">';
                    html += '<input type="hidden" name="content_auto_snapshot[]" value="' + (comp.autoSnapshot ? 1 : 0) + '">';
                    html += '<input type="hidden" name="content_snapshot_source_id[]" value="' + escAttr(comp.snapshotSourceId || '') + '">';
                    html += '<input type="hidden" name="content_url[]" value="' + escAttr(comp.cloudUrl || comp.url || '') + '">';
                    html += '<input type="hidden" name="content_description[]" value="' + escAttr(comp.mo_ta || '') + '">';
                    html += '<input type="hidden" name="content_preview[]" value="' + (comp.cho_phep_xem_truoc ? 1 : 0) + '">';

                    html += '</div>';
                    html += '<div id="inline-edit-' + subjectIdx + '-' + sessionIdx + '-' + compIdx + '" data-curr-inline-editor style="display:none;margin:0 0 12px 0;padding:0 4px"></div>';
                    if (comp.type === 'flashcard') {
                        html += '<div id="flashcard-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx + '" style="display:none;margin:0 4px 14px;padding:18px;border:1px solid #dbe4ef;border-radius:14px;background:#f8fafc"></div>';
                    } else if (comp.type === 'dialogue') {
                        html += '<div id="dialogue-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx + '" style="display:none;margin:0 4px 14px;padding:18px;border:1px solid #dbe4ef;border-radius:14px;background:#f8fafc"></div>';
                    } else if (comp.type === 'vocabulary') {
                        html += '<div id="vocabulary-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx + '" style="display:none;margin:0 4px 14px;padding:18px;border:1px solid #dbe4ef;border-radius:14px;background:#f8fafc"></div>';
                    }
                });

                if (Object.prototype.hasOwnProperty.call(session, 'online_session')) {
                    if (schedules.length) {
                        schedules.forEach(function (schedule) {
                            const timeLabel = String(schedule.time_label || '')
                                .replace(/\s*[–—-]\s*/g, ' - ');
                            const configuredName = String(schedule.noi_dung || '').trim();
                            const displayName = (!configuredName || /^Buổi học trực tuyến(?: cho .*)?$/.test(configuredName))
                                ? 'Buổi học trực tuyến'
                                : configuredName;
                            const statusNote = String(schedule.status_note || '').trim();
                            const onlineSessionActions = (typeof hooks.renderOnlineSessionActions === 'function')
                                ? (hooks.renderOnlineSessionActions(subjectIdx, sessionIdx, schedule) || '')
                                : '';
                            html += '<div class="ce-cnt-item ce-online-session-item" role="note">';
                            html += '<div class="ce-cnt-icon ce-cnt-icon-live"><i class="fa fa-video-camera" aria-hidden="true"></i></div>';
                            html += '<div class="ce-cnt-info">' + escHtml(displayName + (timeLabel ? ' - ' + timeLabel : '')) + '</div>';
                            if (statusNote) {
                                html += '<span class="ce-online-session-status"><i class="fa fa-clock-o" aria-hidden="true"></i> ' + escHtml(statusNote) + '</span>';
                            }
                            if (schedule.date_label) {
                                html += '<span class="ce-cnt-date">' + escHtml(schedule.date_label) + '</span>';
                            }
                            if (onlineSessionActions && !isReadOnly) {
                                html += '<div class="ce-cnt-actions ce-online-session-actions">' + onlineSessionActions + '</div>';
                            }
                            html += '</div>';
                        });
                    }
                }

                if (pendingSessions.has(session) && !isReadOnly && typeof hooks.renderPendingSessionNotice === 'function') {
                    html += hooks.renderPendingSessionNotice(subjectIdx, sessionIdx, session) || '';
                }

                if (!isReadOnly) {
                    html += '<button type="button" class="ce-btn ce-btn-outline ce-btn-full" style="border-style:dashed!important;margin-top:8px;" data-curr-open-modal="' + subjectIdx + ':' + sessionIdx + '">+ Thêm nội dung cho ' + (lessonTerminology ? 'bài học' : 'buổi học') + ' này</button>';
                }
                html += '</div></div>';
            });

            return html;
        }

        function removeSubject(subjectIdx) {
            const list = subjects();

            if (list[subjectIdx]) {
                if (typeof hooks.onRemoveSubject === 'function') {
                    hooks.onRemoveSubject(subjectIdx);
                } else {
                    list.splice(subjectIdx, 1);
                    render();
                    notifyChange();
                }
            }
        }

        function addSession(subjectIdx) {
            const sessions = sessionsOf(subjectIdx);

            if (sessions.length > 0) {
                const last = sessions[sessions.length - 1];
                const comps = contentsOf(last);
                const onlineSchedules = onlineSchedulesOf(last);

                if (!comps.length && !onlineSchedules.length) {
                    alert('Vui lòng chọn nội dung cho ' + (lessonTerminology ? 'bài học' : 'buổi học') + ' trước khi thêm ' + (lessonTerminology ? 'bài học' : 'buổi') + ' mới.');

                    return;
                }
            }

            const session = { title: sessionLabel + ' ' + (sessions.length + 1), comps: [] };

            pendingSessions.add(session);
            sessions.push(session);
            render();
            notifyChange();
        }

        function removeSession(subjectIdx, sessionIdx) {
            const sessions = sessionsOf(subjectIdx);

            sessions.splice(sessionIdx, 1);
            render();
            notifyChange();
            notifyUser('Đã xóa ' + (lessonTerminology ? 'bài học' : 'buổi học') + '. Bấm Lưu để xác nhận thay đổi.', 'success');
        }

        function removeContent(subjectIdx, sessionIdx, compIdx) {
            const sessions = sessionsOf(subjectIdx);

            if (sessions[sessionIdx]) {
                const list = contentsOf(sessions[sessionIdx]);
                const item = list && list[compIdx];

                if (typeof hooks.onRemoveContent === 'function') {
                    hooks.onRemoveContent(item, subjectIdx, sessionIdx, compIdx, function () {
                        list.splice(compIdx, 1);
                        render();
                        notifyChange();
                    });

                    return;
                }

                list.splice(compIdx, 1);
                render();
                notifyChange();
            }
        }

        function togglePreview(subjectIdx, sessionIdx, compIdx) {
            const sessions = sessionsOf(subjectIdx);
            const list = contentsOf(sessions[sessionIdx]);
            const item = list && list[compIdx];

            if (!item) {
                return;
            }

            item.cho_phep_xem_truoc = !item.cho_phep_xem_truoc;
            render();
            notifyChange();
        }

        function updateSessionTitle(subjectIdx, sessionIdx, value) {
            const sessions = sessionsOf(subjectIdx);

            if (sessions[sessionIdx]) {
                sessions[sessionIdx].title = value;
                const titleInput = el.wrap.querySelector('[data-curr-session-title="' + subjectIdx + ':' + sessionIdx + '"]');
                const hiddenTitleInput = titleInput?.closest('.ce-lesson-block')?.querySelector('input[name="lesson_title[]"]');

                if (hiddenTitleInput) {
                    hiddenTitleInput.value = value;
                }
                notifyChange();
            }
        }

        function openContentModal(subjectIdx, sessionIdx) {
            if (!el.modal) {
                return;
            }

            currentSubjectIdx = subjectIdx;
            currentSessionIdx = sessionIdx;
            selectedType = '';
            resetContentFileSelection();
            setContentUploadStatus('idle');

            const subjIdxInput = el.modal.querySelector('#cm_subjIdx');
            const sessionIdxInput = el.modal.querySelector('#cm_lessonIdx');

            if (subjIdxInput) subjIdxInput.value = subjectIdx;
            if (sessionIdxInput) sessionIdxInput.value = sessionIdx;

            ['contentSource', 'libraryPanel', 'uploadPanel', 'createExamPanel', 'createHwPanel'].forEach(function (id) {
                const node = el.modal.querySelector('#' + id);

                if (node) node.style.display = 'none';
            });

            const examPanel = el.modal.querySelector('#createExamPanel');
            const hwPanel = el.modal.querySelector('#createHwPanel');

            if (examPanel) { examPanel.dataset.loaded = ''; examPanel.innerHTML = ''; }
            if (hwPanel) { hwPanel.innerHTML = ''; }

            const footer = el.modal.querySelector('#modalFooterActions');

            if (footer) footer.style.display = 'flex';

            ['upName', 'upUrl'].forEach(function (id) {
                const node = el.modal.querySelector('#' + id);

                if (node) node.value = '';
            });

            const upFile = el.modal.querySelector('#uploadPanel input[type="file"]');

            if (upFile) upFile.removeAttribute('accept');

            const preview = el.modal.querySelector('#uploadUrlPreview');

            if (preview) { preview.style.display = 'none'; preview.innerHTML = ''; }

            el.modal.querySelectorAll('.ce-type-card').forEach(function (c) { c.classList.remove('selected'); });
            el.modal.classList.add('show');
            el.modal.classList.add('is-visible');
        }

        function closeContentModal() {
            if (uploadInProgress) return;

            if (el.modal) {
                el.modal.querySelectorAll('audio, video').forEach(function (media) {
                    media.pause();

                    try {
                        media.currentTime = 0;
                    } catch (error) {
                        // Media metadata may not be available yet.
                    }
                });

                el.modal.querySelectorAll('iframe').forEach(function (iframe) {
                    iframe.src = 'about:blank';
                });

                const preview = el.modal.querySelector('#uploadUrlPreview');

                if (preview) {
                    preview.style.display = 'none';
                    preview.innerHTML = '';
                }

                el.modal.classList.remove('show');
                el.modal.classList.remove('is-visible');
            }
        }

        function selectContentType(type) {
            if (selectedType && selectedType !== type) {
                resetContentFileSelection();
            }

            selectedType = type;

            el.modal.querySelectorAll('.ce-type-card').forEach(function (c) {
                c.classList.toggle('selected', c.dataset.type === type);
            });

            const contentSource = el.modal.querySelector('#contentSource');

            if (contentSource) contentSource.style.display = 'block';

            const btnUpload = el.modal.querySelector('#btnUpload');
            const btnCreateExam = el.modal.querySelector('#btnCreateExam');
            const btnCreateHw = el.modal.querySelector('#btnCreateHw');
            const isExam = isExamContentType(type);

            if (btnUpload) btnUpload.style.display = isExam || ['flashcard', 'dialogue', 'vocabulary'].includes(type) ? 'none' : 'block';
            if (btnCreateExam) btnCreateExam.style.display = isExam ? 'block' : 'none';
            if (btnCreateHw) btnCreateHw.style.display = type === 'hw' ? 'block' : 'none';

            const upFile = el.modal.querySelector('#uploadPanel input[type="file"]');

            if (upFile) {
                if (FILE_ACCEPT_MAP[type]) upFile.setAttribute('accept', FILE_ACCEPT_MAP[type]);
                else upFile.removeAttribute('accept');
            }

            const fileHint = el.modal.querySelector('#upFileHint');

            if (fileHint) {
                fileHint.textContent = FILE_UPLOAD_HINT_MAP[type] || 'Dung lượng tối đa 50 MB mỗi tệp.';
            }

            if (isExam) {
                showSource('create_exam');
            } else if (type === 'hw') {
                showSource('create_hw');
            } else {
                showSource('library');
            }
        }

        function showSource(source) {
            if ((isExamContentType(selectedType) || ['flashcard', 'dialogue', 'vocabulary'].includes(selectedType)) && source === 'upload') {
                source = 'library';
            }

            const panelMap = {
                library: 'libraryPanel',
                upload: 'uploadPanel',
                create_exam: 'createExamPanel',
                create_hw: 'createHwPanel',
            };

            Object.keys(panelMap).forEach(function (key) {
                const node = el.modal.querySelector('#' + panelMap[key]);

                if (node) node.style.display = key === source ? 'block' : 'none';
            });

            const btnMap = { library: 'btnLibrary', upload: 'btnUpload', create_exam: 'btnCreateExam', create_hw: 'btnCreateHw' };

            Object.keys(btnMap).forEach(function (key) {
                const node = el.modal.querySelector('#' + btnMap[key]);

                if (node) node.classList.toggle('active', key === source);
            });

            const footer = el.modal.querySelector('#modalFooterActions');

            if (footer) footer.style.display = (source === 'library' || source === 'upload') ? 'flex' : 'none';

            if (source === 'library') populateLibrary(selectedType);
            if (source === 'create_exam') runHook('onOpenExamCreator', defaultExamCreatorPanel);
            if (source === 'create_hw') runHook('onOpenHomeworkCreator');
        }

        function runHook(name, fallback) {
            const panel = name === 'onOpenExamCreator'
                ? el.modal.querySelector('#createExamPanel')
                : el.modal.querySelector('#createHwPanel');

            if (typeof hooks[name] === 'function') {
                hooks[name](panel);

                return;
            }

            if (typeof fallback === 'function') {
                fallback(panel);
            }
        }

        function defaultExamCreatorPanel(panel) {
            if (!panel || panel.dataset.loaded === '1') {
                return;
            }

            panel.dataset.loaded = '1';
            panel.innerHTML = '<div style="position:relative;width:100%;height:760px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;overflow:hidden">'
                + '<div class="curr-exam-loader" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:#f8fafc;z-index:2;color:#475569;font-weight:700"><i class="fa fa-spinner fa-spin" style="margin-right:8px;color:var(--primary-color, #801c1c)"></i> Đang tải giao diện tạo bài thi...</div>'
                + '<iframe onload="this.previousElementSibling.style.display=\'none\'" src="' + escAttr(options.examCreateUrl || '/admincp/center/thi/them?embed=program') + '" style="width:100%;height:100%;border:none;background:#fff"></iframe>'
                + '</div>';
        }

        function populateLibrary(type) {
            const select = el.modal.querySelector('#librarySelect');

            if (!select) {
                return;
            }

            const items = typeof hooks.getLibraryItems === 'function'
                ? (hooks.getLibraryItems(type, currentSubjectIdx) || [])
                : (contentLibrary[type] || []);

            select.innerHTML = '<option value="">── Chọn nội dung ──</option>' + items.map(function (item) {
                const name = item.ten || item.title || item.name || 'Chưa đặt tên';
                const id = item.id || item.sourceId || '';
                const url = item.url || item.file_path || item.cloudUrl || '';

                const keywords = [name, item.code, item.ma, id].filter(Boolean).join(' ');
                const plainKeywords = keywords.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D');

                return '<option value="' + escAttr(id) + '" data-name="' + escAttr(name) + '" data-url="' + escAttr(url)
                    + '" data-keywords="' + escAttr(keywords + ' ' + plainKeywords) + '">' + escHtml(name) + '</option>';
            }).join('');

            if (window.CenterSearchableSelect && typeof window.CenterSearchableSelect.sync === 'function') {
                window.CenterSearchableSelect.sync(select);
            }
        }

        function selectLibraryItem(type, id) {
            if (selectedType !== type) selectContentType(type);

            showSource('library');

            const select = el.modal.querySelector('#librarySelect');

            if (!select) return;

            select.value = String(id);
            window.CenterSearchableSelect?.sync(select);

            const examPanel = el.modal.querySelector('#createExamPanel');

            if (examPanel && type === 'center_exam') {
                examPanel.innerHTML = '';
                examPanel.dataset.loaded = '';
            }
        }

        function handleFileSelect(input) {
            modalSelectedFiles = Array.from(input.files || []);
            modalUploadedItems = [];
            const fileError = getUploadFileError(modalSelectedFiles, selectedType);
            const fileRoot = input.closest('[data-center-form-file]');

            if (fileError) {
                modalSelectedFiles = [];
                input.value = '';

                if (fileRoot && window.CenterFormFile) {
                    window.CenterFormFile.setFileLabel(fileRoot, fileRoot.dataset.emptyLabel || 'Chưa chọn tệp', false);
                }

                notifyUser(fileError, 'error');
            }

            const preview = el.modal.querySelector('#uploadFilePreview');

            if (preview) {
                preview.innerHTML = modalSelectedFiles.map(function (file) {
                    return '<div style="font-size:12px;color:#475569;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px">' + escHtml(file.name) + '</div>';
                }).join('');
            }

            if (!modalSelectedFiles.length) return;

            const files = modalSelectedFiles.slice();
            const type = selectedType;
            const name = (el.modal.querySelector('#upName')?.value || '').trim();
            const uploadPromise = Promise.all(files.map(function (file) {
                return uploadContentFile(file, type, name, currentSubjectIdx);
            })).then(function (items) {
                modalUploadedItems = items;

                if (preview) {
                    preview.innerHTML = items.map(function (item) {
                        return '<div class="ce-uploaded-file"><i class="fa fa-check-circle" aria-hidden="true"></i><span>'
                            + escHtml(item.name) + '</span></div>';
                    }).join('');
                }

                return items;
            });

            runContentUpload(uploadPromise, {
                loadingTitle: 'Đang tải tệp lên',
                loadingMessage: 'Đang tải ' + files.length + ' tệp lên hệ thống. Vui lòng chờ.',
                successTitle: 'Tải lên thành công',
                successMessage: 'Đã tải lên ' + files.length + ' tệp. Bấm “Thêm vào ' + (lessonTerminology ? 'bài học' : 'buổi học') + '” để hoàn tất.',
            }).then(function (items) {
                notifyUser('Đã tải lên ' + items.length + ' tệp thành công.', 'success');
            }).catch(function (error) {
                resetContentFileSelection();
                notifyUser(error.message || 'Không thể tải tệp lên.', 'error');
            });
        }

        function getUploadFileError(files, type) {
            const allowedExtensions = (FILE_ACCEPT_MAP[type] || '')
                .split(',')
                .map(function (extension) { return extension.trim().toLowerCase(); })
                .filter(Boolean);

            for (const file of files) {
                if (file.size > MAX_UPLOAD_SIZE) {
                    return 'Tệp "' + file.name + '" vượt quá dung lượng tối đa 50 MB.';
                }

                const dotIndex = file.name.lastIndexOf('.');
                const extension = dotIndex >= 0 ? file.name.slice(dotIndex).toLowerCase() : '';

                if (allowedExtensions.length && !allowedExtensions.includes(extension)) {
                    return 'Tệp "' + file.name + '" không đúng định dạng cho loại nội dung đã chọn.';
                }
            }

            return '';
        }

        function uploadContentFile(file, type, customName, subjectIdx) {
            const endpoint = UPLOAD_ENDPOINTS[type] || UPLOAD_ENDPOINTS.doc;
            const fd = new FormData();

            fd.append('_token', csrfToken);

            const finalName = customName
                ? (modalSelectedFiles.length > 1 ? customName + ' - ' + file.name : customName)
                : file.name;

            fd.append('ten', finalName);

            if (endpoint.includes('bai-giang')) {
                fd.append('file', file);
                fd.append('loai', type);
                fd.append('storage_type', 'r2');
            } else if (type === 'hw') {
                fd.append('loai_bai_tap', 'file');
                fd.append('files[0][file]', file);
                fd.append('files[0][ghi_chu]', '');
            } else {
                fd.append('file', file);
            }

            const finalFd = onAttachExtra(fd, type, subjectIdx) || fd;

            return fetch(endpoint, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: finalFd,
            }).then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (!response.ok || data.error || !data.success) {
                        throw new Error(data.error || data.message || 'Không thể tải tệp lên.');
                    }

                    return {
                        type: type,
                        name: data.ten || finalName,
                        sourceId: String(data.id || ''),
                        cloudUrl: data.url || data.file_url || '',
                        cho_phep_xem_truoc: type === 'video',
                    };
                });
            });
        }

        function createLectureFromUrl(type, name, url, subjectIdx) {
            const fd = new FormData();

            fd.append('_token', csrfToken);
            fd.append('ten', name || url);
            fd.append('loai', type);
            fd.append('storage_type', 'url');
            fd.append('url', url);

            const finalFd = onAttachExtra(fd, type, subjectIdx) || fd;

            return fetch(UPLOAD_ENDPOINTS[type] || UPLOAD_ENDPOINTS.video, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: finalFd,
            }).then(function (r) { return r.json(); }).then(function (data) {
                if (data.error) {
                    throw new Error(data.error);
                }

                return {
                    type: type,
                    name: data.ten || name || url,
                    sourceId: String(data.id || ''),
                    cloudUrl: data.url || url,
                    cho_phep_xem_truoc: type === 'video',
                };
            });
        }

        function confirmAddContent() {
            if (!selectedType) {
                alert('Chọn loại nội dung trước.');

                return;
            }

            const sessions = sessionsOf(currentSubjectIdx);
            const session = sessions[currentSessionIdx];

            if (!session) {
                alert('Không xác định được ' + (lessonTerminology ? 'bài học' : 'buổi học') + '.');

                return;
            }

            const contents = contentsOf(session);

            const libraryPanel = el.modal.querySelector('#libraryPanel');

            if (libraryPanel && libraryPanel.style.display !== 'none') {
                const sel = el.modal.querySelector('#librarySelect');

                if (!sel || !sel.value) {
                    alert('Chọn một mục từ kho.');

                    return;
                }

                const opt = sel.options[sel.selectedIndex];

                contents.push({
                    type: selectedType,
                    name: opt.dataset.name,
                    sourceId: sel.value,
                    cloudUrl: opt.dataset.url || '',
                    cho_phep_xem_truoc: selectedType === 'video',
                });
                render();
                notifyChange();
                closeContentModal();

                return;
            }

            const name = (el.modal.querySelector('#upName')?.value || '').trim();
            const url = (el.modal.querySelector('#upUrl')?.value || '').trim();

            if (modalUploadedItems.length > 0) {
                modalUploadedItems.forEach(function (item) {
                    contents.push(Object.assign({}, item, { name: name || item.name }));
                });
                render();
                notifyChange();
                closeContentModal();

                return;
            }

            if (modalSelectedFiles.length > 0) {
                notifyUser('Tệp chưa tải lên hoàn tất. Vui lòng thử chọn lại tệp.', 'error');

                return;
            }

            if (!name && !url) {
                alert('Nhập tên nội dung hoặc thêm tệp/URL.');

                return;
            }

            if (['video', 'audio', 'scorm', 'xapi'].indexOf(selectedType) !== -1 && url) {
                runContentUpload(
                    createLectureFromUrl(selectedType, name, url, currentSubjectIdx),
                    {
                        loadingTitle: 'Đang tạo nội dung',
                        loadingMessage: 'Đang xử lý nội dung từ đường dẫn.',
                        successTitle: 'Tạo nội dung thành công',
                        successMessage: 'Nội dung đã sẵn sàng để thêm vào ' + (lessonTerminology ? 'bài học' : 'buổi học') + '.',
                    }
                ).then(function (item) {
                    contents.push(item);
                    render();
                    notifyChange();
                    closeContentModal();
                }).catch(function (err) {
                    alert('Lỗi khi tạo bài giảng từ URL: ' + err.message);
                });

                return;
            }

            contents.push({
                type: selectedType,
                name: name || url || 'Chưa đặt tên',
                sourceId: '',
                cloudUrl: url,
                cho_phep_xem_truoc: selectedType === 'video',
            });
            render();
            notifyChange();
            closeContentModal();
        }

        function editContent(subjectIdx, sessionIdx, compIdx) {
            const container = document.getElementById('inline-edit-' + subjectIdx + '-' + sessionIdx + '-' + compIdx);

            if (!container) {
                return;
            }

            const isOpen = container.style.display !== 'none';
            const key = subjectIdx + ':' + sessionIdx + ':' + compIdx;
            const viewButton = el.wrap.querySelector('[data-curr-view-flashcard="' + key + '"], [data-curr-view-dialogue="' + key + '"], [data-curr-view-vocabulary="' + key + '"]');
            const preview = document.getElementById('flashcard-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx)
                || document.getElementById('dialogue-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx)
                || document.getElementById('vocabulary-preview-' + subjectIdx + '-' + sessionIdx + '-' + compIdx);

            if (!isOpen && preview) {
                preview.style.display = 'none';
                preview.replaceChildren();
            }

            if (viewButton) viewButton.style.display = isOpen ? '' : 'none';

            container.style.display = isOpen ? 'none' : 'block';

            if (!isOpen && typeof hooks.onEditContent === 'function') {
                const sessions = sessionsOf(subjectIdx);
                const list = contentsOf(sessions[sessionIdx]);
                const item = list && list[compIdx];

                hooks.onEditContent(item, subjectIdx, sessionIdx, compIdx, container);
            }
        }

        function bindDelegatedEvents() {
            if (!el.wrap) {
                return;
            }

            el.wrap.addEventListener('click', function (e) {
                const toggleSubjectHead = e.target.closest('[data-curr-toggle-subject]');
                const toggleSessionHead = e.target.closest('[data-curr-toggle-session]');
                const removeSubjectBtn = e.target.closest('[data-curr-remove-subject]');
                const addSessionBtn = e.target.closest('[data-curr-add-session]');
                const removeSessionBtn = e.target.closest('[data-curr-remove-session]');
                const removeContentBtn = e.target.closest('[data-curr-remove-content]');
                const togglePreviewBtn = e.target.closest('[data-curr-toggle-preview]');
                const editContentBtn = e.target.closest('[data-curr-edit-content]');
                const viewFlashcardBtn = e.target.closest('[data-curr-view-flashcard]');
                const viewDialogueBtn = e.target.closest('[data-curr-view-dialogue]');
                const viewVocabularyBtn = e.target.closest('[data-curr-view-vocabulary]');
                const openModalBtn = e.target.closest('[data-curr-open-modal]');
                const previewGiaoTrinhFileBtn = e.target.closest('[data-curr-preview-giao-trinh-file]');
                const previewGiaoTrinhLibBtn = e.target.closest('[data-curr-preview-giao-trinh-lib]');
                const removeGiaoTrinhFileBtn = e.target.closest('[data-curr-remove-giao-trinh-file]');
                const removeGiaoTrinhLibBtn = e.target.closest('[data-curr-remove-giao-trinh-lib]');
                const openCurriculumLibBtn = e.target.closest('[data-curr-open-curriculum-lib]');

                if (isReadOnly && (removeSubjectBtn || removeSessionBtn || addSessionBtn || removeContentBtn || editContentBtn || openModalBtn || removeGiaoTrinhFileBtn || removeGiaoTrinhLibBtn || openCurriculumLibBtn)) {
                    return;
                }

                if (removeSubjectBtn) {
                    removeSubject(parseInt(removeSubjectBtn.dataset.currRemoveSubject, 10));
                } else if (removeSessionBtn) {
                    const [si, ii] = removeSessionBtn.dataset.currRemoveSession.split(':').map(Number);

                    removeSession(si, ii);
                } else if (toggleSubjectHead) {
                    toggleSubjectCollapse(parseInt(toggleSubjectHead.dataset.currToggleSubject, 10));
                } else if (toggleSessionHead) {
                    const [si, ii] = toggleSessionHead.dataset.currToggleSession.split(':').map(Number);

                    toggleSessionCollapse(si, ii);
                } else if (addSessionBtn) {
                    addSession(parseInt(addSessionBtn.dataset.currAddSession, 10));
                } else if (removeContentBtn) {
                    const [si, ii, ci] = removeContentBtn.dataset.currRemoveContent.split(':').map(Number);

                    removeContent(si, ii, ci);
                } else if (togglePreviewBtn) {
                    const [si, ii, ci] = togglePreviewBtn.dataset.currTogglePreview.split(':').map(Number);

                    togglePreview(si, ii, ci);
                } else if (viewFlashcardBtn) {
                    const [si, ii, ci] = viewFlashcardBtn.dataset.currViewFlashcard.split(':').map(Number);

                    showFlashcardPreview(si, ii, ci);
                } else if (viewDialogueBtn) {
                    const [si, ii, ci] = viewDialogueBtn.dataset.currViewDialogue.split(':').map(Number);

                    showDialoguePreview(si, ii, ci);
                } else if (viewVocabularyBtn) {
                    const [si, ii, ci] = viewVocabularyBtn.dataset.currViewVocabulary.split(':').map(Number);

                    showVocabularyPreview(si, ii, ci);
                } else if (editContentBtn) {
                    const [si, ii, ci] = editContentBtn.dataset.currEditContent.split(':').map(Number);

                    editContent(si, ii, ci);
                } else if (openModalBtn) {
                    const [si, ii] = openModalBtn.dataset.currOpenModal.split(':').map(Number);

                    openContentModal(si, ii);
                } else if (previewGiaoTrinhFileBtn) {
                    const [si, fi] = previewGiaoTrinhFileBtn.dataset.currPreviewGiaoTrinhFile.split(':').map(Number);

                    openGiaoTrinhPreview(si, fi, false);
                } else if (previewGiaoTrinhLibBtn) {
                    const [si, fi] = previewGiaoTrinhLibBtn.dataset.currPreviewGiaoTrinhLib.split(':').map(Number);

                    openGiaoTrinhPreview(si, fi, true);
                } else if (removeGiaoTrinhFileBtn) {
                    const [si, fi] = removeGiaoTrinhFileBtn.dataset.currRemoveGiaoTrinhFile.split(':').map(Number);
                    const subj = subjects()[si];

                    if (subj) {
                        const storedFiles = subj.giao_trinh_files || subj.giao_trinh || [];
                        const files = Array.isArray(storedFiles)
                            ? storedFiles.slice()
                            : String(storedFiles).split(',').filter(Boolean);
                        const removedFile = files[fi];

                        files.splice(fi, 1);
                        subj.giao_trinh_files = Array.isArray(storedFiles) ? files : files.join(',');
                        subj.giao_trinh = subj.giao_trinh_files;

                        if (removedFile) {
                            if (!Array.isArray(subj.giao_trinh_remove)) subj.giao_trinh_remove = [];
                            if (subj.giao_trinh_remove.indexOf(removedFile) === -1) subj.giao_trinh_remove.push(removedFile);
                        }

                        render();
                        notifyChange();
                        notifyUser('Đã gỡ tài liệu. Bấm Lưu để xác nhận thay đổi.', 'success');
                    }
                } else if (removeGiaoTrinhLibBtn) {
                    const [si, fi] = removeGiaoTrinhLibBtn.dataset.currRemoveGiaoTrinhLib.split(':').map(Number);

                    const subjList = subjects();
                    const subj = subjList[si];

                    if (subj && subj.giao_trinh_add_lib) {
                        subj.giao_trinh_add_lib.splice(fi, 1);
                        render();
                        notifyChange();
                        notifyUser('Đã gỡ tài liệu khỏi danh sách.', 'success');
                    } else if (typeof hooks.onRemoveGiaoTrinhLib === 'function') {
                        hooks.onRemoveGiaoTrinhLib(si, fi);
                    }
                } else if (openCurriculumLibBtn) {
                    const si = parseInt(openCurriculumLibBtn.dataset.currOpenCurriculumLib, 10);

                    openCurriculumLibModal(si);
                }
            });

            el.wrap.addEventListener('change', function (e) {
                const titleInput = e.target.closest('[data-curr-session-title]');
                const giaoTrinhUploadInput = e.target.closest('[data-curr-giao-trinh-upload]');

                if (titleInput) {
                    const [si, ii] = titleInput.dataset.currSessionTitle.split(':').map(Number);

                    updateSessionTitle(si, ii, titleInput.value);
                } else if (giaoTrinhUploadInput) {
                    const si = parseInt(giaoTrinhUploadInput.dataset.currGiaoTrinhUpload, 10);

                    handleGiaoTrinhUpload(giaoTrinhUploadInput, si);
                }
            });
        }

        function bindProgramLevelEvents() {
            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-curr-add-subject]')) {
                    attachSubjectFromSelect();
                } else if (e.target.closest('[data-curr-toggle-new-subject]')) {
                    toggleNewSubjectForm();
                } else if (e.target.closest('[data-curr-create-subject]')) {
                    createSubjectInline(e.target.closest('[data-curr-create-subject]'));
                } else if (e.target.closest('[data-curr-attach-standalone-exam]')) {
                    attachStandaloneExamFromSelect();
                } else if (e.target.closest('[data-curr-attach-survey]')) {
                    attachProgramSurveyFromSelect();
                } else if (e.target.closest('[data-curr-open-exam-config]')) {
                    openExamConfigModal(e.target.closest('[data-curr-open-exam-config]').dataset.currOpenExamConfig);
                } else if (e.target.closest('[data-curr-remove-standalone-exam]')) {
                    const idx = parseInt(e.target.closest('[data-curr-remove-standalone-exam]').dataset.currRemoveStandaloneExam, 10);

                    if (typeof hooks.onRemoveStandaloneExam === 'function') hooks.onRemoveStandaloneExam(idx);
                } else if (e.target.closest('[data-curr-remove-program-survey]')) {
                    const idx = parseInt(e.target.closest('[data-curr-remove-program-survey]').dataset.currRemoveProgramSurvey, 10);

                    if (typeof hooks.onRemoveProgramSurvey === 'function') hooks.onRemoveProgramSurvey(idx);
                } else if (e.target.closest('[data-curr-close-lib-modal]')) {
                    closeCurriculumLibModal();
                } else if (e.target.closest('[data-curr-confirm-lib-select]')) {
                    confirmCurriculumLibSelect();
                }
            });
        }

        function bindModalEvents() {
            if (el.giaoTrinhPreviewModal) {
                el.giaoTrinhPreviewModal.querySelector('[data-curr-close-giao-trinh-preview]')?.addEventListener('click', closeGiaoTrinhPreview);
                el.giaoTrinhPreviewModal.addEventListener('click', function (event) {
                    if (event.target === el.giaoTrinhPreviewModal) closeGiaoTrinhPreview();
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && el.giaoTrinhPreviewModal.classList.contains('show')) closeGiaoTrinhPreview();
                });
            }

            if (!el.modal) {
                return;
            }

            el.modal.querySelectorAll('.ce-type-card[data-type]').forEach(function (card) {
                card.addEventListener('click', function () { selectContentType(card.dataset.type); });
            });

            const closeBtn = el.modal.querySelector('.ce-modal-close');
            const cancelBtn = el.modal.querySelector('[data-curr-close-modal]');

            if (closeBtn) closeBtn.addEventListener('click', closeContentModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeContentModal);

            const btnLibrary = el.modal.querySelector('#btnLibrary');
            const btnUpload = el.modal.querySelector('#btnUpload');
            const btnCreateExam = el.modal.querySelector('#btnCreateExam');
            const btnCreateHw = el.modal.querySelector('#btnCreateHw');

            if (btnLibrary) btnLibrary.addEventListener('click', function () { showSource('library'); });
            if (btnUpload) btnUpload.addEventListener('click', function () { showSource('upload'); });
            if (btnCreateExam) btnCreateExam.addEventListener('click', function () { showSource('create_exam'); });
            if (btnCreateHw) btnCreateHw.addEventListener('click', function () { showSource('create_hw'); });

            const upFile = el.modal.querySelector('#uploadPanel input[type="file"]');

            if (upFile) upFile.addEventListener('change', function () { handleFileSelect(upFile); });

            const previewBtn = el.modal.querySelector('[data-curr-preview-url]');

            if (previewBtn) {
                previewBtn.addEventListener('click', function () {
                    const urlInput = el.modal.querySelector('#upUrl');
                    const box = el.modal.querySelector('#uploadUrlPreview');

                    if (urlInput && box) {
                        renderPreviewForUrl(urlInput.value.trim(), selectedType || 'video', box);
                    }
                });
            }

            const confirmBtn = el.modal.querySelector('[data-curr-confirm-add]');

            if (confirmBtn) confirmBtn.addEventListener('click', confirmAddContent);
        }

        const curriculumForm = wrapperEl.closest('form');

        if (curriculumForm) {
            curriculumForm.addEventListener('submit', function (event) {
                if (!activeCurriculumUploads) return;

                event.preventDefault();
                event.stopImmediatePropagation();
                notifyUser('Vui lòng chờ giải nén giáo trình xong trước khi lưu chương trình.', 'error');
            }, true);
        }

        window.addEventListener('beforeunload', function (event) {
            if (!activeCurriculumUploads) return;

            event.preventDefault();
            event.returnValue = '';
        });

        bindDelegatedEvents();
        bindProgramLevelEvents();
        bindModalEvents();
        render();
        renderStandaloneExams();
        renderProgramSurveys();

        return {
            render: render,
            addSession: addSession,
            removeSession: removeSession,
            removeContent: removeContent,
            togglePreview: togglePreview,
            openContentModal: openContentModal,
            closeContentModal: closeContentModal,
            openCurriculumLibModal: openCurriculumLibModal,
            closeCurriculumLibModal: closeCurriculumLibModal,
            selectContentType: selectContentType,
            selectLibraryItem: selectLibraryItem,
            confirmAddContent: confirmAddContent,
            renderStandaloneExams: renderStandaloneExams,
            renderProgramSurveys: renderProgramSurveys,
            hasPendingCurriculumUploads: function () { return activeCurriculumUploads > 0; },
            toggleSubjectCollapse: toggleSubjectCollapse,
            toggleSessionCollapse: toggleSessionCollapse,
            escHtml: escHtml,
            escAttr: escAttr,
        };
    }

    window.CurriculumEditor = {
        init: function (wrapperId, options) {
            const wrapperEl = document.getElementById(wrapperId);

            if (!wrapperEl) {
                return null;
            }

            return createInstance(wrapperEl, options || {});
        },
        escHtml: escHtml,
        escAttr: escAttr,
        getContentIcon: getContentIcon,
        getSimpleVideoEmbedUrl: getSimpleVideoEmbedUrl,
        renderPreviewForUrl: renderPreviewForUrl,
        CONTENT_TYPES: CONTENT_TYPES,
    };
})(window, document);
