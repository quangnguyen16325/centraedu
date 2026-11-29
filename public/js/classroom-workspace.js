const ClassroomWorkspaceEventTypes = Object.freeze({
    PRESENTATION_OPEN: 'presentation_open',
    PRESENTATION_PAGE: 'presentation_page',
    PRESENTATION_CLOSE: 'presentation_close',
    PRESENTATION_STATE_REQUEST: 'presentation_state_request',
    PRESENTATION_STATE_RESPONSE: 'presentation_state_response',
    ANNOTATION_DELTA: 'annotation_delta',
    ANNOTATION_ACTION_BEGIN: 'annotation_action_begin',
    ANNOTATION_SNAPSHOT: 'annotation_snapshot',
    ANNOTATION_REFRESH: 'annotation_refresh',
    ANNOTATION_PERMISSION_UPDATED: 'annotation_permission_updated',
    SHARED_NOTE_UPDATED: 'shared_note_updated'
});
const ClassroomWhiteboardMaterialType = 'whiteboard';

class ClassroomMaterialManager {
    constructor(root) {
        this.root = root;
        this.baseTemplate = root.dataset.baseTemplate;
        this.canManage = root.dataset.canManage === '1';
        this.canPresent = root.dataset.canPresent !== '0';
        this.canSetPrimary = root.dataset.canSetPrimary !== '0';
        this.sessionId = root.dataset.sessionId || '';
        this.workspace = null;
        this.sources = null;
        this.loading = false;
        this.sessionVersion = 0;
        this.removeModal = root.parentElement.querySelector('[data-workspace-remove-modal]');
        this.pendingRemovalMaterialId = null;
        this.removeTrigger = null;
        this.errorMessage = '';
        this.libraryQuery = '';
        this.librarySearched = false;
        this.librarySearching = false;
        this.extraPanel = '';
        this.linkDraft = {name: '', url: ''};
        this.bind();

        if (this.sessionId) {
            this.load();
        }
    }

    setSession(sessionId) {
        this.sessionVersion += 1;
        this.sessionId = String(sessionId || '');
        this.root.dataset.sessionId = this.sessionId;
        this.workspace = null;
        this.sources = null;
        this.libraryQuery = '';
        this.librarySearched = false;
        this.librarySearching = false;
        this.extraPanel = '';
        this.linkDraft = {name: '', url: ''};
        this.loading = false;
        this.closeRemoveModal(false);

        if (this.sessionId) {
            this.load();
        } else {
            this.render();
        }
    }

    async load() {
        if (!this.sessionId || this.loading) {
            return;
        }

        const sessionVersion = this.sessionVersion;
        this.loading = true;
        this.render();

        try {
            const requests = [this.request('')];

            if (this.canManage) {
                requests.push(this.request('/sources'));
            }

            const results = await Promise.all(requests);

            if (sessionVersion !== this.sessionVersion) {
                return;
            }

            this.workspace = results[0];
            this.sources = results[1] || null;
            this.errorMessage = '';
            this.notify();
        } catch (error) {
            if (sessionVersion !== this.sessionVersion) {
                return;
            }

            this.workspace = { error: error.message, materials: [] };
        } finally {
            if (sessionVersion !== this.sessionVersion) {
                return;
            }

            this.loading = false;
            this.render();
        }
    }

    bind() {
        this.root.addEventListener('keydown', event => {
            if (event.key === 'Enter' && event.target.matches('[data-library-query]')) {
                event.preventDefault();
                this.root.querySelector('[data-workspace-action="library-search"]')?.click();
            }
        });
        this.root.addEventListener('click', async event => {
            const action = event.target.closest('[data-workspace-action]');

            if (!action) {
                return;
            }

            const materialId = Number(action.dataset.materialId || 0);
            const actionName = action.dataset.workspaceAction;

            if (actionName === 'toggle-extra') {
                const panel = action.dataset.extraPanel;
                if (!['library', 'link'].includes(panel)) return;
                this.linkDraft = {
                    name: this.root.querySelector('[data-link-name]')?.value ?? this.linkDraft.name,
                    url: this.root.querySelector('[data-link-url]')?.value ?? this.linkDraft.url
                };
                this.libraryQuery = this.root.querySelector('[data-library-query]')?.value ?? this.libraryQuery;
                this.extraPanel = this.extraPanel === panel ? '' : panel;
                this.render();
                this.root.querySelector('[data-extra-panel="' + panel + '"]')?.focus();
                return;
            }

            if (actionName === 'library-search') {
                const version = this.sessionVersion;
                this.libraryQuery = this.root.querySelector('[data-library-query]').value.trim().slice(0, 100);
                this.librarySearching = true;
                this.librarySearched = false;
                this.render();
                try {
                    const sources = await this.request('/sources?q=' + encodeURIComponent(this.libraryQuery));
                    if (version !== this.sessionVersion) return;
                    this.sources = sources;
                    this.librarySearched = true;
                    this.errorMessage = '';
                } catch (error) {
                    if (version !== this.sessionVersion) return;
                    this.errorMessage = error.message;
                }
                this.librarySearching = false;
                if (this.extraPanel === 'library') this.render();
                return;
            }

            if (actionName === 'library-attach') {
                action.disabled = true;
                await this.mutate('/materials/attach', {
                    source_type: 'document',
                    source_id: Number(action.dataset.sourceId),
                    is_primary: false
                });
                return;
            }

            if (actionName === 'external-link') {
                const name = this.root.querySelector('[data-link-name]').value.trim();
                const url = this.root.querySelector('[data-link-url]').value.trim();
                this.linkDraft = {name, url};
                if (!name || !url) {
                    this.errorMessage = 'Nhập tên tài liệu và liên kết HTTPS trước khi gắn.';
                    this.render();
                    return;
                }
                action.disabled = true;
                await this.mutate('/materials/link', {name, url});
                return;
            }

            if (actionName === 'open') {
                const material = this.workspace.materials.find(item => item.id === materialId);
                this.root.dispatchEvent(new CustomEvent('workspace:open-material', {
                    bubbles: true,
                    detail: material
                }));
                return;
            }

            if (actionName === 'primary') {
                const primaryMaterialId = action.dataset.primaryMaterialId;
                await this.mutate('/materials/primary', {
                    material_id: primaryMaterialId ? Number(primaryMaterialId) : null
                });
                return;
            }

            if (actionName === 'remove') {
                this.openRemoveModal(materialId, action);
            }
        });

        this.root.addEventListener('change', async event => {
            if (event.target.matches('[data-workspace-upload]')) {
                const file = event.target.files[0];

                if (file) {
                    const formData = new FormData();
                    formData.append('file', file);
                    await this.mutate('/materials/upload', formData);
                    event.target.value = '';
                }
            }

            if (event.target.matches('[data-workspace-source]') && event.target.value) {
                const [sourceType, sourceId] = event.target.value.split(':');
                await this.mutate('/materials/attach', {
                    source_type: sourceType,
                    source_id: Number(sourceId)
                });
                event.target.value = '';
            }

        });

        this.removeModal?.addEventListener('click', async event => {
            const action = event.target.closest('[data-workspace-remove-modal-action]');

            if (action?.dataset.workspaceRemoveModalAction === 'confirm') {
                await this.confirmRemoveMaterial(action);
                return;
            }

            if (action?.dataset.workspaceRemoveModalAction === 'cancel' || event.target === this.removeModal) {
                this.closeRemoveModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && this.removeModal?.classList.contains('is-visible')) {
                this.closeRemoveModal();
            }
        });
    }

    openRemoveModal(materialId, trigger) {
        if (!this.removeModal || !materialId) {
            return;
        }

        this.pendingRemovalMaterialId = materialId;
        this.removeTrigger = trigger;
        this.removeModal.classList.add('is-visible');
        this.removeModal.setAttribute('aria-hidden', 'false');
        this.removeModal.querySelector('[data-workspace-remove-modal-action="confirm"]')?.focus();
    }

    closeRemoveModal(restoreFocus = true) {
        if (!this.removeModal) {
            return;
        }

        this.removeModal.classList.remove('is-visible');
        this.removeModal.setAttribute('aria-hidden', 'true');
        this.pendingRemovalMaterialId = null;

        if (restoreFocus) {
            this.removeTrigger?.focus();
        }

        this.removeTrigger = null;
    }

    async confirmRemoveMaterial(button) {
        if (!this.pendingRemovalMaterialId || button.disabled) {
            return;
        }

        button.disabled = true;
        const removed = await this.mutate('/materials/' + this.pendingRemovalMaterialId, null, 'DELETE');

        if (removed) {
            this.closeRemoveModal(false);
        }

        button.disabled = false;
    }

    async mutate(path, body, method = 'POST') {
        if (this.loading) {
            return false;
        }

        const sessionVersion = this.sessionVersion;
        this.loading = true;
        this.render();

        try {
            const workspace = await this.request(path, { method, body });

            if (sessionVersion !== this.sessionVersion) {
                return false;
            }

            this.workspace = workspace;
            if (path === '/materials/link') this.linkDraft = {name: '', url: ''};
            this.notify();
            return true;
        } catch (error) {
            if (sessionVersion !== this.sessionVersion) {
                return false;
            }

            this.errorMessage = error.message;
            return false;
        } finally {
            if (sessionVersion !== this.sessionVersion) {
                return;
            }

            this.loading = false;
            this.render();
        }
    }

    async request(path, options = {}) {
        const method = options.method || 'GET';
        const headers = {
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        };
        let body = options.body;

        if (body && !(body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify(body);
        }

        const response = await fetch(this.baseUrl() + path, {
            method,
            headers,
            body,
            credentials: 'same-origin'
        });
        const payload = await response.json().catch(() => ({}));

        if (!response.ok) {
            const validationMessage = payload.errors
                ? Object.values(payload.errors).flat()[0]
                : null;
            throw new Error(validationMessage || payload.message || 'Không thể cập nhật tài liệu buổi học.');
        }

        return payload;
    }

    baseUrl() {
        return this.baseTemplate.replace('{sessionId}', this.sessionId);
    }

    downloadUrl(materialId) {
        return this.baseUrl() + '/materials/' + materialId + '/download';
    }

    notify() {
        this.root.dispatchEvent(new CustomEvent('workspace:updated', {
            bubbles: true,
            detail: this.workspace
        }));
    }

    render() {
        if (!this.sessionId) {
            this.root.innerHTML = '<div class="cwm-empty">Chọn một buổi học để quản lý tài liệu.</div>';
            return;
        }

        if (this.loading && !this.workspace) {
            this.root.innerHTML = '<div class="cwm-empty">Đang tải dữ liệu buổi học...</div>';
            return;
        }

        if (this.workspace?.error) {
            this.root.innerHTML = '<div class="cwm-error">' + this.escape(this.workspace.error) + '</div>';
            return;
        }

        if (!this.workspace) {
            return;
        }

        const materials = (this.workspace.materials || [])
            .filter(material => material.type !== ClassroomWhiteboardMaterialType);
        const controls = this.canManage ? this.renderControls() : '';
        const message = this.errorMessage
            ? '<div class="cwm-error" role="alert">' + this.escape(this.errorMessage) + '</div>'
            : '';
        const list = materials.length
            ? materials.map(material => this.renderMaterial(material)).join('')
            : '<div class="cwm-empty">Buổi học chưa có tài liệu đính kèm.</div>';

        this.root.innerHTML = message + '<div class="cwm-controls">' + controls + '</div>'
            + '<div class="cwm-list">' + list + '</div>';
        window.CenterFormSelect?.initialize(this.root);
    }

    renderControls() {
        const options = [{
            value: '',
            label: 'Gắn tài liệu có sẵn'
        }];

        (this.sources?.documents || []).forEach(source => {
            options.push({
                value: 'document:' + source.id,
                label: 'Tài liệu: ' + source.name
            });
        });
        (this.sources?.homeworks || []).forEach(source => {
            options.push({
                value: 'homework:' + source.id,
                label: 'Bài tập: ' + source.name
            });
        });
        const nativeOptions = options.map(option => '<option value="' + this.escape(option.value) + '">'
            + this.escape(option.label) + '</option>').join('');
        const menuOptions = options.map((option, index) => '<button type="button" class="center-form-select__option'
            + (index === 0 ? ' is-selected' : '') + '" data-value="' + this.escape(option.value)
            + '" title="' + this.escape(option.label) + '">' + this.escape(option.label) + '</button>').join('');

        return '<div class="cwm-toolbar"><label class="cwm-upload"><input type="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.zip" data-workspace-upload><i class="fa fa-upload" aria-hidden="true"></i> Tải tệp lên</label>'
            + '<div class="cwm-source center-form-select" data-center-form-select><select data-workspace-source aria-label="Gắn tài liệu có sẵn">'
            + nativeOptions + '</select><button type="button" class="center-form-select__button" aria-haspopup="listbox" aria-expanded="false"><span>Gắn tài liệu có sẵn</span><i class="fa fa-chevron-down" aria-hidden="true"></i></button>'
            + '<div class="center-form-select__menu" role="listbox" hidden>' + menuOptions + '</div></div>'
            + '<button type="button" class="cwm-extra-toggle" data-workspace-action="toggle-extra" data-extra-panel="library" aria-expanded="' + (this.extraPanel === 'library') + '" title="Tìm tài liệu từ thư viện / chương trình khác"><i class="fa fa-search" aria-hidden="true"></i> Tìm thư viện</button>'
            + '<button type="button" class="cwm-extra-toggle" data-workspace-action="toggle-extra" data-extra-panel="link" aria-expanded="' + (this.extraPanel === 'link') + '" title="Gắn liên kết tài liệu bên ngoài"><i class="fa fa-link" aria-hidden="true"></i> Gắn liên kết</button></div>'
            + (this.extraPanel === 'library' ? '<div class="cwm-extra"><strong>Tìm tài liệu từ thư viện / chương trình khác</strong><div class="cwm-extra-row"><input class="cwm-input" data-library-query maxlength="100" aria-label="Tên tài liệu trong thư viện" placeholder="Tên tài liệu hoặc chương trình…" value="' + this.escape(this.libraryQuery) + '"><button type="button" class="cwm-action" data-workspace-action="library-search"' + (this.librarySearching ? ' disabled' : '') + '><i class="fa ' + (this.librarySearching ? 'fa-spinner fa-spin' : 'fa-search') + '" aria-hidden="true"></i>' + (this.librarySearching ? 'Đang tìm…' : 'Tìm tài liệu') + '</button></div>' + this.renderLibraryResults() + '<small>Chỉ hiển thị tài liệu bạn có quyền sử dụng, tối đa 30 kết quả. Gắn vào buổi học không thay đổi chương trình gốc.</small></div>' : '')
            + (this.extraPanel === 'link' ? '<div class="cwm-extra"><strong>Gắn liên kết tài liệu bên ngoài</strong><div class="cwm-extra-row"><input class="cwm-input" data-link-name maxlength="180" aria-label="Tên tài liệu liên kết" placeholder="Tên tài liệu" value="' + this.escape(this.linkDraft.name) + '"><input class="cwm-input" type="url" data-link-url maxlength="2048" aria-label="Liên kết HTTPS của tài liệu" placeholder="https://…" value="' + this.escape(this.linkDraft.url) + '"><button type="button" class="cwm-action" data-workspace-action="external-link">Gắn liên kết</button></div><small>Người học mở liên kết ở tab mới. Quyền xem tệp tại nguồn do nơi chia sẻ tài liệu quyết định.</small></div>' : '');
    }

    renderLibraryResults() {
        if (this.librarySearching) return '<div class="cwm-library-message" role="status">Đang tìm tài liệu…</div>';
        if (!this.librarySearched) return '<div class="cwm-library-message">Nhập tên tài liệu hoặc chương trình rồi bấm “Tìm tài liệu”.</div>';
        const documents = this.sources?.library_documents || [];
        if (!documents.length) return '<div class="cwm-library-message" role="status">Không tìm thấy tài liệu phù hợp. Hãy thử tên khác.</div>';
        const attached = new Set((this.workspace?.materials || [])
            .filter(material => material.source_type === 'document')
            .map(material => Number(material.source_id)));
        return '<div class="cwm-library-message" role="status">Tìm thấy ' + documents.length + ' tài liệu. Bấm “Gắn” để thêm vào buổi học.</div>'
            + '<div class="cwm-library-results" role="region" aria-label="Kết quả tìm tài liệu" tabindex="0">' + documents.map(source => {
                const id = Number(source.id);
                const selected = attached.has(id);
                return '<div class="cwm-library-item"><div><strong>' + this.escape(source.name) + '</strong><small>'
                    + this.escape(source.program_name || 'Thư viện') + ' · #' + id + '</small></div>'
                    + '<button type="button" class="cwm-action" data-workspace-action="library-attach" data-source-id="' + id + '"'
                    + (selected ? ' disabled' : '') + '><i class="fa ' + (selected ? 'fa-check' : 'fa-paperclip') + '" aria-hidden="true"></i>'
                    + (selected ? 'Đã gắn' : 'Gắn') + '</button></div>';
            }).join('') + '</div>';
    }

    renderMaterial(material) {
        const isPrimary = Number(this.workspace.primary_material_id) === material.id;
        const canOpen = material.type === 'pdf' || material.type === 'pptx';
        const actions = [
            this.canManage && this.canPresent && canOpen
                ? '<button type="button" class="cwm-action cwm-action-open" data-workspace-action="open" data-material-id="' + material.id + '"><i class="fa fa-play" aria-hidden="true"></i><span>Trình chiếu</span></button>'
                : '',
            '<a class="cwm-action cwm-action-download" href="' + this.downloadUrl(material.id) + '"' + (material.type === 'link' ? ' target="_blank" rel="noopener noreferrer"' : '') + '><i class="fa ' + (material.type === 'link' ? 'fa-external-link' : 'fa-download') + '" aria-hidden="true"></i><span>' + (material.type === 'link' ? 'Mở liên kết' : 'Tải xuống') + '</span></a>',
            this.canManage
                ? '<button type="button" class="cwm-action cwm-danger" data-workspace-action="remove" data-material-id="' + material.id + '"><i class="fa fa-trash" aria-hidden="true"></i><span>Gỡ</span></button>'
                : ''
        ].join('');
        const pin = this.canManage && this.canSetPrimary && canOpen
            ? '<button type="button" class="cwm-pin' + (isPrimary ? ' cwm-pin-active' : '') + '" data-workspace-action="primary" data-primary-material-id="' + (isPrimary ? '' : material.id) + '" title="' + (isPrimary ? 'Bỏ ghim slide chính' : 'Đặt làm slide chính') + '" aria-label="' + (isPrimary ? 'Bỏ ghim slide chính' : 'Đặt làm slide chính') + '">' + (isPrimary ? '<span class="cwm-unpin-icon" aria-hidden="true"><i class="fa fa-thumb-tack"></i></span>' : '<i class="fa fa-thumb-tack" aria-hidden="true"></i>') + '</button>'
            : '';
        const primaryBadge = isPrimary
            ? '<span class="cwm-badge cwm-badge-primary"><i class="fa fa-thumb-tack" aria-hidden="true"></i> Slide chính</span>'
            : '';

        return '<div class="cwm-item">' + pin + '<div class="cwm-file"><div class="cwm-file-icon"><i class="fa fa-file-o" aria-hidden="true"></i></div>'
            + '<div class="cwm-file-details"><strong>' + this.escape(material.name) + '</strong><div class="cwm-meta">'
            + '<span class="cwm-badge">' + this.escape(material.type.toUpperCase()) + '</span>' + primaryBadge
            + '</div></div></div><div class="cwm-actions">'
            + actions + '</div></div>';
    }

    escape(value) {
        const element = document.createElement('div');
        element.textContent = String(value || '');
        return element.innerHTML;
    }
}

window.ClassroomMaterialManager = ClassroomMaterialManager;
window.ClassroomWorkspaceEventTypes = ClassroomWorkspaceEventTypes;
window.ClassroomWhiteboardMaterialType = ClassroomWhiteboardMaterialType;
window.initializeClassroomMaterialManagers = root => {
    const scope = root || document;

    scope.querySelectorAll('[data-classroom-material-manager]').forEach(element => {
        if (!element.classroomMaterialManager) {
            element.classroomMaterialManager = new ClassroomMaterialManager(element);
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    window.initializeClassroomMaterialManagers(document);
});
