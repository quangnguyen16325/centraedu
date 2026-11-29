    <div id="currLibraryModal" class="faq-modal-overlay" style="align-items:center;justify-content:center;padding:20px" aria-hidden="true">
        <div class="faq-modal" role="dialog" aria-modal="true" aria-labelledby="currLibraryTitle">
            <div class="faq-modal-header">
                <h2 id="currLibraryTitle" class="faq-modal-title"><i class="fa fa-folder-open" aria-hidden="true"></i>Chọn từ kho tài liệu</h2>
                <button type="button" onclick="closeCurriculumLibraryProgram()" class="faq-modal-close" aria-label="Đóng">&times;</button>
            </div>
            <div class="faq-form" style="padding:22px">
                <div class="faq-form-group" style="margin-bottom:16px">
                    <x-center.form-select id="currLibSelect" name="currLibSelect" label="Tài liệu" placeholder="-- Chọn tài liệu --" :options="$tailieuSelectOptions" selected="" />
                </div>
                <div class="faq-modal-actions" style="margin-top:0">
                    <button type="button" class="faq-modal-cancel" onclick="closeCurriculumLibraryProgram()">Hủy</button>
                    <button type="button" class="faq-form-submit" onclick="confirmSelectCurriculumProgram()"><i class="fa fa-plus" aria-hidden="true"></i><span>Thêm vào giáo trình</span></button>
                </div>
            </div>
        </div>
    </div>
    <div id="certPreviewLightboxModal" class="faq-modal-overlay" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,0.85);z-index:99999;align-items:center;justify-content:center;padding:24px;" onclick="if(event.target===this)closeSelectedCertLightbox()" aria-hidden="true">
        <div style="background:#fff;border-radius:16px;max-width:980px;width:100%;max-height:92vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);">
            <div style="padding:14px 20px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;background:#f8fafc;">
                <h5 style="margin:0;font-size:15px;font-weight:700;color:#0f172a;" id="certLightboxTitle">Bản xem trước phôi chứng chỉ</h5>
                <button type="button" onclick="closeSelectedCertLightbox()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#64748b;line-height:1;padding:0 4px;">&times;</button>
            </div>
            <div id="certLightboxContent" style="padding:24px;display:flex;justify-content:center;align-items:center;background:#f8fafc;overflow:auto;flex:1;">
            </div>
        </div>
    </div>

    <script>
        let uploadedGiaoTrinhFilesProgram = {};

        function showUploadedFilesProgram(input, si) {
            let subj = subjects[si];

            if (!subj.giao_trinh_uploads) subj.giao_trinh_uploads = [];

            let addedCount = 0;
            
            for (let i = 0; i < input.files.length; i++) {
                const f = input.files[i];
                subj.giao_trinh_uploads.push({
                    name: f.name,
                    size: f.size,
                    fileObj: f
                });
                addedCount++;
            }

            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();

            if (addedCount > 0 && typeof showWzNotice === 'function') {
                showWzNotice('Tải lên ' + addedCount + ' file giáo trình thành công!', 'success');
            }
        }

        function removeUploadedGiaoTrinhProgram(si, idx) {
            subjects[si].giao_trinh_uploads.splice(idx, 1);
            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
        }

        function removeExistingFileProgram(si, filename) {
            let subj = subjects[si];

            if (!subj.giao_trinh_remove) subj.giao_trinh_remove = [];

            if (!subj.giao_trinh_remove.includes(filename)) {
                subj.giao_trinh_remove.push(filename);
            }

            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
        }

        function undoRemoveFileProgram(si, filename) {
            let subj = subjects[si];

            if (subj.giao_trinh_remove) {
                let idx = subj.giao_trinh_remove.indexOf(filename);

                if (idx > -1) subj.giao_trinh_remove.splice(idx, 1);
            }

            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
        }

        function removeLibFileProgram(si, idx) {
            subjects[si].giao_trinh_add_lib.splice(idx, 1);
            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
        }

        let activeSubjectIdxForLib = null;

        function openCurriculumLibraryProgram(si) {
            activeSubjectIdxForLib = si;
            const modal = document.getElementById('currLibraryModal');
            modal.classList.add('is-visible');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeCurriculumLibraryProgram() {
            const modal = document.getElementById('currLibraryModal');
            modal.classList.remove('is-visible');
            modal.setAttribute('aria-hidden', 'true');
            activeSubjectIdxForLib = null;
        }

        function confirmSelectCurriculumProgram() {
            let sel = document.getElementById('currLibSelect');
            let val = sel.value;
            let name = sel.options[sel.selectedIndex] ? (sel.options[sel.selectedIndex].dataset.name || val) : val;

            if (!val) {
                if (typeof showWzNotice === 'function') showWzNotice('Vui lòng chọn một tài liệu từ kho!', 'warning');
                else alert('Hãy chọn một tài liệu');
                return;
            }

            if (activeSubjectIdxForLib === null) return closeCurriculumLibraryProgram();

            let subj = subjects[activeSubjectIdxForLib];

            if (!subj.giao_trinh_add_lib) subj.giao_trinh_add_lib = [];

            subj.giao_trinh_add_lib.push({
                val: val,
                name: name
            });

            sel.value = '';
            closeCurriculumLibraryProgram();
            renderSubjects();
            
            if (typeof saveWizardDraft === 'function') saveWizardDraft();
            
            if (typeof showWzNotice === 'function') {
                showWzNotice('Đã đính kèm giáo trình từ kho tài liệu thành công!', 'success');
            }
        }

        function handleInlineUpload(input, si, li, ii) {
            if (!input.files || input.files.length === 0) return;

            let file = input.files[0];
            let item = subjects[si].lessons[li].items[ii];
            let nameInput = document.getElementById('inline-gen-name-' + si + '-' + li + '-' + ii);
            let name = nameInput ? nameInput.value.trim() : item.name;

            if (!name) name = file.name;

            let btn = document.getElementById('inline-gen-upload-btn-' + si + '-' + li + '-' + ii);
            let originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tải lên...';
            btn.style.pointerEvents = 'none';

            uploadContentFile(file, item.type, name, si).then(function(newItem) {
                btn.innerHTML = originalHtml;
                btn.style.pointerEvents = 'auto';

                let urlInput = document.getElementById('inline-gen-url-' + si + '-' + li + '-' + ii);

                if (urlInput) urlInput.value = newItem.cloudUrl || newItem.url;

                if (!contentLibrary[item.type]) contentLibrary[item.type] = [];

                contentLibrary[item.type].push({
                    id: newItem.sourceId,
                    ten: newItem.name,
                    url: newItem.cloudUrl || newItem.url,
                    loai: item.type
                });

                let sel = document.getElementById('inline-gen-lib-select-' + si + '-' + li + '-' + ii);

                if (sel) {
                    let opt = document.createElement('option');
                    opt.value = newItem.sourceId;
                    opt.dataset.url = newItem.cloudUrl || newItem.url;
                    opt.dataset.name = newItem.name;
                    opt.text = newItem.name;
                    sel.appendChild(opt);
                }

                item.sourceId = newItem.sourceId;
                input.value = '';
                showStep2Notice('Tải lên thành công',
                    'Tải lên thành công! Đã tự động điền đường dẫn, bạn có thể bấm Xem trước hoặc Cập nhật để hoàn tất.', 'success');
            }).catch(function(err) {
                btn.innerHTML = originalHtml;
                btn.style.pointerEvents = 'auto';
                input.value = '';
                showStep2Notice('Lỗi tải lên', err.message, 'danger');
            });
        }
    </script>

    <div id="cpDrawer"
        style="position:fixed;top:0;right:0;bottom:0;width:520px;max-width:95vw;background:#fff;box-shadow:-8px 0 32px rgba(0,0,0,.18);z-index:9999;transform:translateX(100%);transition:transform .3s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column">
        <style>
            #cpDrawer.show {
                transform: translateX(0)
            }
        </style>
        <div
            style="display:flex;align-items:center;justify-content:space-between;padding:18px 24px;border-bottom:2px solid #f1f5f9;flex-shrink:0;background:linear-gradient(135deg,#1e293b,#334155)">
            <div>
                <div
                    style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;letter-spacing:.5px;text-transform:uppercase">
                    Xem trước nội dung</div>
                <div id="cpDrawerTitle" style="font-size:15px;font-weight:700;color:#fff;margin-top:2px"></div>
            </div>
            <button type="button" onclick="closeCpDrawer()"
                style="border:none;background:rgba(255,255,255,.1);color:#fff;width:36px;height:36px;border-radius:10px;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center">✕</button>
        </div>
        <div id="cpDrawerBody" style="flex:1;overflow-y:auto;padding:24px"></div>
    </div>
    <div id="cpDrawerBackdrop" onclick="closeCpDrawer()"
        style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:9998"></div>
    <script>
        document.getElementById('cpDrawer').addEventListener('transitionend', function() {
            document.getElementById('cpDrawerBackdrop').style.display = this.classList.contains('show') ? 'block' :
                'none';
        });

        window.addEventListener('message', function(e) {
            if (e.data && e.data.action === 'homework_updated') {
                let hwId = String(e.data.id);
                let hwName = e.data.name;
                let si = parseInt(e.data.si);
                let li = parseInt(e.data.li);
                let ii = parseInt(e.data.ii);

                if (contentLibrary['hw']) {
                    let libItem = contentLibrary['hw'].find(x => String(x.id) === hwId);

                    if (libItem) {
                        libItem.ten = hwName;
                    }
                }

                if (!isNaN(si) && !isNaN(li) && !isNaN(ii) && subjects[si] && subjects[si].lessons[li] && subjects[
                        si].lessons[li].items[ii]) {
                    subjects[si].lessons[li].items[ii].name = hwName;
                    closeInlineEditor(si, li, ii);
                    renderSubjects();
                    saveWizardDraft();
                    setTimeout(() => {
                        let theLi = document.querySelector(
                            `.edit-content-container[data-si="${si}"][data-li="${li}"]`).closest(
                            'li.dd-item');

                        if (theLi && theLi.dataset.id) {
                            saveEditContent(theLi.dataset.id, theLi);
                        }
                    }, 300);
                } else {
                    renderSubjects();
                }

                alert('Đã lưu bài tập thành công!');
            } else if (e.data && e.data.action === 'close_iframe') {
                let si = parseInt(e.data.si);
                let li = parseInt(e.data.li);
                let ii = parseInt(e.data.ii);

                if (!isNaN(si) && !isNaN(li) && !isNaN(ii)) {
                    closeInlineEditor(si, li, ii);
                }
            }
        });

    </script>
    <script src="{{ asset('js/homework-question-picker-pagination.js') }}"></script>
    @include('trungtam.partials.question_modal')
