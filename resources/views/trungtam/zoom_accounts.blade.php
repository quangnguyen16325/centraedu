@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
<link href="{{ asset('css/center-zoom-accounts.css') }}" rel="stylesheet">

<div class="col-md-12 center-zoom-account-page">
    <x-center.page-header
        title="Quản lý pool tài khoản Zoom"
        description="Tự động phân bổ phòng Zoom cho các buổi học sắp diễn ra và tránh trùng lịch host."
        icon="fa-video-camera"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="openZoomModal('add')">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Thêm phòng Zoom</span>
            </button>
        </x-slot>
    </x-center.page-header>

    <x-center.filter-bar
        action="/admincp/center/zoom-accounts"
        id="zoom-account-filter-form"
        title="Bộ lọc"
        :collapsible="true"
        :default-collapsed="empty(array_filter([$filters['search'], $filters['status'], $filters['recording_mode']]))"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tên phòng, email, Account ID hoặc Client ID..."
        reset-url="/admincp/center/zoom-accounts"
    >
        <x-slot name="fields">
            <x-center.form-select
                id="zoom-filter-status"
                name="status"
                :options="$statusSelectOptions"
                :selected="$filters['status']"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />
            <x-center.form-select
                id="zoom-filter-recording-mode"
                name="recording_mode"
                :options="$recordingModeSelectOptions"
                :selected="$filters['recording_mode']"
                placeholder="Tất cả chế độ lưu trữ"
                label="Chế độ lưu trữ"
            />
        </x-slot>
    </x-center.filter-bar>

    <x-center.stat-cards :items="[
        ['count' => $statsData['total'], 'label' => 'Tổng phòng', 'icon' => 'fa-video-camera', 'type' => 'primary'],
        ['count' => $statsData['active'], 'label' => 'Đang bật', 'icon' => 'fa-check', 'type' => 'success'],
        ['count' => $statsData['inactive'], 'label' => 'Tạm tắt', 'icon' => 'fa-power-off', 'type' => 'muted'],
        ['count' => $statsData['meetings'], 'label' => 'Meeting sắp tới', 'icon' => 'fa-calendar', 'type' => 'info'],
    ]" />

    <section class="zoom-account-guide" aria-labelledby="zoomAccountGuideTitle">
        <button type="button" class="zoom-account-guide-header" aria-expanded="false" aria-controls="zoomAccountGuideBody">
            <span>
                <i class="fa fa-info-circle" aria-hidden="true"></i>
                <strong id="zoomAccountGuideTitle">Hướng dẫn cấu hình và vận hành</strong>
            </span>
            <i class="fa fa-chevron-down zoom-account-guide-chevron" aria-hidden="true"></i>
        </button>
        <div id="zoomAccountGuideBody" class="zoom-account-guide-body" hidden>
            <ol>
                <li>
                    <strong>Thêm và kiểm tra tài khoản:</strong>
                    <span>Thêm tài khoản Zoom Server-to-Server OAuth, sau đó bấm “Kiểm tra” trước khi kích hoạt.</span>
                </li>
                <li>
                    <strong>Cấu hình xác thực trên Zoom:</strong>
                    <span>
                        Trong Zoom Portal, đặt Authentication Option thành
                        <em>Signed in to account associated with invited email</em>.
                    </span>
                </li>
                <li>
                    <strong>Cấp quyền tham gia lớp:</strong>
                    <span>Hệ thống tự đồng bộ email học viên vào buổi Zoom và tạo đường dẫn tham gia riêng khi học viên vào lớp.</span>
                </li>
                <li>
                    <strong>Tự động tạo meeting:</strong>
                    <span>Hệ thống kiểm tra mỗi phút và tạo meeting khi đến khung thời gian được phép vào sớm.</span>
                </li>
                <li>
                    <strong>Tránh trùng lịch:</strong>
                    <span>Một tài khoản Zoom không được phân cho hai buổi học có thời gian trùng nhau.</span>
                </li>
                <li>
                    <strong>Áp dụng chế độ lưu trữ:</strong>
                    <span>Chế độ lưu trữ được cố định khi meeting được tạo; thay đổi sau đó chỉ áp dụng cho meeting mới.</span>
                </li>
                <li>
                    <strong>Lưu trữ trên YouTube:</strong>
                    <span>Chỉ hoạt động khi YouTube API đã được cấu hình hợp lệ, tính năng tự động livestream được bật và queue worker đang chạy.</span>
                </li>
            </ol>
        </div>
    </section>

    <div id="zoom-account-list-container">
        @include('trungtam.partials.zoom_accounts_list')
    </div>
</div>

<div id="zoomModal" class="zoom-account-modal-overlay" aria-hidden="true">
    <div class="zoom-account-modal" role="dialog" aria-modal="true" aria-labelledby="zoomModalTitle">
        <div class="zoom-account-modal-header">
            <div class="zoom-account-modal-heading">
                <span class="zoom-account-modal-icon"><i class="fa fa-video-camera" aria-hidden="true"></i></span>
                <div>
                    <h4 id="zoomModalTitle">Thêm phòng Zoom</h4>
                    <p>Cấu hình Server-to-Server OAuth và chế độ lưu trữ cho phòng.</p>
                </div>
            </div>
            <button class="zoom-account-modal-close" type="button" onclick="closeZoomModal()" aria-label="Đóng">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <form method="POST" action="/admincp/center/zoom-accounts/store" id="zoomAccountForm">
            @csrf
            <input id="zoom_account_id" type="hidden" name="id">

            <div class="zoom-account-modal-body">
                @if($errors->any())
                    <div class="zoom-account-validation" role="alert">
                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Vui lòng kiểm tra lại thông tin.</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="zoom-account-form-grid">
                    <div class="zoom-account-field zoom-account-field-full">
                        <label for="ten">Tên phòng <span>*</span></label>
                        <input id="ten" type="text" name="ten" required placeholder="Ví dụ: Phòng Zoom 01">
                    </div>
                    <div class="zoom-account-field zoom-account-field-full">
                        <label for="email">Email tài khoản Zoom</label>
                        <input id="email" type="email" name="email" placeholder="zoom.room01@example.edu.vn">
                    </div>
                    <div class="zoom-account-field">
                        <label for="account_id">Account ID <span>*</span></label>
                        <input id="account_id" type="text" name="account_id" required placeholder="Nhập Account ID">
                    </div>
                    <div class="zoom-account-field">
                        <label for="client_id">Client ID <span>*</span></label>
                        <input id="client_id" type="text" name="client_id" required placeholder="Nhập Client ID">
                    </div>
                    <div class="zoom-account-field zoom-account-field-full">
                        <label for="client_secret">Client Secret <span>*</span></label>
                        <div class="zoom-account-secret-field">
                            <input id="client_secret" type="password" name="client_secret" required placeholder="Nhập Client Secret mới">
                            <button type="button" data-secret-toggle aria-label="Hiện Client Secret">
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="zoom-account-field zoom-account-field-full">
                        <x-center.form-select
                            id="recording_mode"
                            name="recording_mode"
                            :options="$recordingModeSelectOptions"
                            selected="both"
                            placeholder="Chọn chế độ lưu trữ"
                            label="Lưu trữ bản ghi *"
                            :show-placeholder="false"
                            :required="true"
                        />
                        <small>Chỉ áp dụng cho meeting tạo mới. YouTube cần được bật trong cấu hình hệ thống.</small>
                    </div>
                </div>

                <label class="zoom-account-check">
                    <input id="is_active" type="checkbox" name="is_active" checked>
                    <span>Kích hoạt ngay sau khi lưu</span>
                </label>
            </div>

            <div class="zoom-account-modal-actions">
                <button class="zoom-account-button is-secondary" type="button" onclick="closeZoomModal()">Hủy</button>
                <button class="zoom-account-button is-primary" type="submit">
                    <i class="fa fa-save" aria-hidden="true"></i>
                    Lưu phòng Zoom
                </button>
            </div>
        </form>
    </div>
</div>

<div id="zoomDeleteModal" class="zoom-account-modal-overlay" aria-hidden="true">
    <div class="zoom-account-modal zoom-account-delete-modal" role="dialog" aria-modal="true" aria-labelledby="zoomDeleteModalTitle">
        <div class="zoom-account-modal-header">
            <div class="zoom-account-modal-heading">
                <span class="zoom-account-modal-icon is-danger"><i class="fa fa-trash" aria-hidden="true"></i></span>
                <div>
                    <h4 id="zoomDeleteModalTitle">Xóa phòng Zoom</h4>
                    <p>Thao tác này không thể hoàn tác.</p>
                </div>
            </div>
            <button class="zoom-account-modal-close" type="button" onclick="closeZoomDeleteModal()" aria-label="Đóng">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="zoom-account-delete-content">
            Bạn có chắc chắn muốn xóa phòng Zoom này khỏi pool tài khoản?
        </div>
        <div class="zoom-account-modal-actions">
            <button class="zoom-account-button is-secondary" type="button" onclick="closeZoomDeleteModal()">Hủy</button>
            <button id="zoomDeleteConfirmButton" class="zoom-account-button is-danger" type="button" onclick="confirmDeleteZoomAccount()">
                <i class="fa fa-trash" aria-hidden="true"></i>
                Xóa phòng Zoom
            </button>
        </div>
    </div>
</div>

<div id="testResult" class="zoom-account-toast" role="status" aria-live="polite"></div>

<script>
let zoomAccounts = {};
let pendingZoomDeleteId = null;

function hydrateZoomAccounts() {
    const payload = document.getElementById('zoomAccountsPayload');

    if (!payload) {
        zoomAccounts = {};

        return;
    }

    try {
        zoomAccounts = JSON.parse(payload.textContent || '{}');
    } catch (error) {
        zoomAccounts = {};
    }
}

function setInputValue(id, value) {
    const element = document.getElementById(id);

    if (!element) {
        return;
    }

    element.value = value ?? '';

    if ('recording_mode' === id) {
        window.CenterFormSelect?.sync(element);
    }
}

function openZoomModal(mode = 'add', id = null) {
    const modal = document.getElementById('zoomModal');

    if (!modal) {
        return;
    }

    if ('edit' === mode && id) {
        const account = zoomAccounts[id];

        if (!account) {
            showZoomToast('error', 'Không tìm thấy dữ liệu', 'Tài khoản Zoom này không còn trong danh sách.');

            return;
        }

        setInputValue('zoom_account_id', account.id);
        setInputValue('ten', account.ten);
        setInputValue('email', account.email);
        setInputValue('account_id', account.account_id);
        setInputValue('client_id', account.client_id);
        setInputValue('recording_mode', account.recording_mode);
        setInputValue('client_secret', '');
        document.getElementById('client_secret').required = false;
        document.getElementById('is_active').checked = account.is_active;
        document.getElementById('zoomModalTitle').textContent = 'Chỉnh sửa phòng Zoom';
    } else {
        resetZoomForm();
        document.getElementById('zoomModalTitle').textContent = 'Thêm phòng Zoom';
    }

    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    requestAnimationFrame(() => modal.classList.add('is-visible'));
    document.body.style.overflow = 'hidden';
}

function closeZoomModal() {
    const modal = document.getElementById('zoomModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-visible');
    modal.setAttribute('aria-hidden', 'true');
    setTimeout(() => {
        modal.style.display = 'none';
    }, 180);
    document.body.style.overflow = '';
}

function editZoomAccount(id) {
    openZoomModal('edit', id);
}

function resetZoomForm() {
    const form = document.getElementById('zoomAccountForm');

    if (form) {
        form.reset();
    }

    setInputValue('zoom_account_id', '');
    setInputValue('recording_mode', 'both');
    document.getElementById('client_secret').type = 'password';
    document.getElementById('client_secret').required = true;
    document.getElementById('is_active').checked = true;
}

function refreshZoomAccountList(url = null) {
    const form = document.getElementById('zoom-account-filter-form');
    const container = document.getElementById('zoom-account-list-container');

    if (!form || !container) {
        return;
    }

    const query = new URLSearchParams(new FormData(form)).toString();
    const requestUrl = url || (window.location.pathname + (query ? '?' + query : ''));
    container.classList.add('is-loading');

    fetch(requestUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load Zoom accounts');
            }

            return response.text();
        })
        .then(html => {
            container.innerHTML = html;
            hydrateZoomAccounts();
            window.history.pushState({}, '', requestUrl);
        })
        .catch(() => {
            showZoomToast('error', 'Không thể tải dữ liệu', 'Vui lòng thử lại sau.');
        })
        .finally(() => {
            container.classList.remove('is-loading');
        });
}

function deleteZoomAccount(id) {
    const modal = document.getElementById('zoomDeleteModal');

    if (!modal) {
        return;
    }

    pendingZoomDeleteId = id;
    modal.style.display = 'flex';
    modal.setAttribute('aria-hidden', 'false');
    requestAnimationFrame(() => modal.classList.add('is-visible'));
    document.body.style.overflow = 'hidden';
}

function closeZoomDeleteModal() {
    const modal = document.getElementById('zoomDeleteModal');

    if (modal) {
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 180);
    }

    pendingZoomDeleteId = null;
    document.body.style.overflow = '';
}

function confirmDeleteZoomAccount() {
    const id = pendingZoomDeleteId;
    const confirmButton = document.getElementById('zoomDeleteConfirmButton');

    if (!id) {
        return;
    }

    if (confirmButton) {
        confirmButton.disabled = true;
        confirmButton.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang xóa';
    }

    fetch('/admincp/center/zoom-accounts/' + id + '/delete', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to delete Zoom account');
            }

            closeZoomDeleteModal();
            showZoomToast('success', 'Đã xóa tài khoản', 'Danh sách phòng Zoom đã được cập nhật.');
            refreshZoomAccountList(window.location.href);
        })
        .catch(() => {
            showZoomToast('error', 'Xóa thất bại', 'Không thể xóa tài khoản Zoom. Vui lòng thử lại.');
        })
        .finally(() => {
            if (confirmButton) {
                confirmButton.disabled = false;
                confirmButton.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i> Xóa phòng Zoom';
            }
        });
}

function showZoomToast(type, title, message) {
    const result = document.getElementById('testResult');

    if (!result) {
        return;
    }

    result.className = 'zoom-account-toast ' + ('success' === type ? 'is-success' : 'is-error');
    result.replaceChildren();

    const heading = document.createElement('strong');
    heading.textContent = title;
    result.appendChild(heading);
    result.appendChild(document.createTextNode(message));
    result.style.display = 'flex';

    setTimeout(() => {
        result.style.display = 'none';
    }, 5000);
}

function testZoom(id) {
    showZoomToast('success', 'Đang kiểm tra', 'Đang kết nối đến Zoom...');

    fetch('/admincp/center/zoom-accounts/' + id + '/test', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showZoomToast(
                    'success',
                    'Kết nối thành công',
                    'Tài khoản Zoom thuộc loại ' + (data.license_label || 'đã xác minh') + '.'
                );
                refreshZoomAccountList(window.location.href);

                return;
            }

            showZoomToast('error', 'Kết nối thất bại', data.error || 'Không nhận được phản hồi hợp lệ.');
        })
        .catch(() => {
            showZoomToast('error', 'Kết nối thất bại', 'Không thể gửi yêu cầu kiểm tra.');
        });
}

document.addEventListener('DOMContentLoaded', () => {
    hydrateZoomAccounts();

    document.querySelectorAll('.zoom-account-modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', event => {
            if (event.target !== overlay) {
                return;
            }

            if ('zoomDeleteModal' === overlay.id) {
                closeZoomDeleteModal();
                return;
            }

            closeZoomModal();
        });
    });

    const filterForm = document.getElementById('zoom-account-filter-form');
    const resetButton = filterForm?.querySelector('.center-filter-btn-reset');
    const guideButton = document.querySelector('.zoom-account-guide-header');
    const guideBody = document.getElementById('zoomAccountGuideBody');
    const secretToggle = document.querySelector('[data-secret-toggle]');

    filterForm?.addEventListener('submit', event => {
        event.preventDefault();
        refreshZoomAccountList();
    });

    resetButton?.addEventListener('click', event => {
        event.preventDefault();
        filterForm.reset();
        filterForm.querySelectorAll('select').forEach(select => window.CenterFormSelect?.sync(select));
        refreshZoomAccountList('/admincp/center/zoom-accounts');
    });

    document.getElementById('zoom-account-list-container')?.addEventListener('click', event => {
        const paginationLink = event.target.closest('.center-pagination a');

        if (!paginationLink) {
            return;
        }

        event.preventDefault();
        refreshZoomAccountList(paginationLink.href);
    });

    guideButton?.addEventListener('click', () => {
        const expanded = 'true' === guideButton.getAttribute('aria-expanded');
        guideButton.setAttribute('aria-expanded', String(!expanded));
        guideBody.hidden = expanded;
    });

    secretToggle?.addEventListener('click', () => {
        const input = document.getElementById('client_secret');
        const icon = secretToggle.querySelector('i');
        const shouldShow = 'password' === input.type;
        input.type = shouldShow ? 'text' : 'password';
        icon.className = shouldShow ? 'fa fa-eye-slash' : 'fa fa-eye';
        secretToggle.setAttribute('aria-label', shouldShow ? 'Ẩn Client Secret' : 'Hiện Client Secret');
    });

    document.addEventListener('keydown', event => {
        if ('Escape' !== event.key) {
            return;
        }

        closeZoomModal();
        closeZoomDeleteModal();
    });

    @if($errors->any() || old('ten'))
        openZoomModal('add');
        setInputValue('zoom_account_id', @json(old('id', '')));
        setInputValue('ten', @json(old('ten', '')));
        setInputValue('email', @json(old('email', '')));
        setInputValue('account_id', @json(old('account_id', '')));
        setInputValue('client_id', @json(old('client_id', '')));
        setInputValue('recording_mode', @json(old('recording_mode', 'both')));
        document.getElementById('client_secret').required = !@json((bool)old('id'));
        document.getElementById('is_active').checked = @json((bool)old('is_active'));

        if (@json((bool)old('id'))) {
            document.getElementById('zoomModalTitle').textContent = 'Chỉnh sửa phòng Zoom';
        }
    @endif
});
</script>
@endsection
