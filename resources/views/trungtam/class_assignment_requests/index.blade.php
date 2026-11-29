@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.car-page {
    padding: 20px 24px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: #0f172a;
}

.car-action-box {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 6px;
    width: 100%;
    max-width: 280px;
    margin: 0 auto;
}

.car-assign-form {
    width: 100%;
}

.car-assign-controls {
    display: flex;
    flex-direction: column;
    gap: 6px;
    width: 100%;
    align-items: stretch;
}

.car-form-select {
    width: 100%;
    min-width: 0;
    max-width: none;
    margin: 0;
}

.car-form-select .center-form-select__button {
    height: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    padding: 0 10px !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    border: 1.5px solid #cbd5e1 !important;
    background: #ffffff !important;
    color: #334155 !important;
    box-sizing: border-box !important;
}

.car-form-select .center-form-select__button:hover {
    border-color: #94a3b8 !important;
}

.car-form-select .center-form-select__button:focus,
.car-form-select.is-open .center-form-select__button {
    border-color: var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 0 0 2px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
}

.car-form-select .center-form-select__menu {
    font-size: 12px !important;
    border-radius: 10px !important;
    z-index: 100060 !important;
    max-height: 220px !important;
}

.car-form-select.is-open-up .center-form-select__menu,
.car-table tbody tr:nth-last-child(-n+3) .car-form-select .center-form-select__menu {
    top: auto !important;
    bottom: calc(100% + 4px) !important;
    box-shadow: 0 -14px 28px rgba(15, 23, 42, .16), 0 -4px 10px rgba(0, 0, 0, .06) !important;
}

.car-table tbody tr:has(.car-form-select.is-open) {
    position: relative;
    z-index: 100;
}

.car-form-select .center-form-select__option {
    padding: 7px 10px !important;
    font-size: 12px !important;
}

.car-assign-buttons {
    display: flex;
    gap: 6px;
    align-items: stretch;
    justify-content: flex-start;
    width: 100%;
}

.car-btn-assign,
.car-btn-create {
    height: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    box-sizing: border-box !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-family: inherit !important;
    line-height: 1 !important;
    margin: 0 !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
}

.car-btn-assign {
    flex: 0 0 auto;
    padding: 0 12px !important;
    font-weight: 700 !important;
    background: #059669 !important;
    color: #ffffff !important;
    border: 1px solid #059669 !important;
}

.car-btn-assign:hover {
    background: #047857 !important;
    border-color: #047857 !important;
    color: #ffffff !important;
    transform: translateY(-1px);
}

.car-btn-assign:disabled {
    opacity: 0.7 !important;
    cursor: not-allowed !important;
    transform: none !important;
}

.car-btn-create {
    flex: 1 1 auto;
    min-width: 0;
    padding: 0 10px !important;
    font-weight: 600 !important;
    background: #f8fafc !important;
    color: var(--primary-color, #1E3A8A) !important;
    border: 1px solid #cbd5e1 !important;
}

.car-btn-create:hover {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
    color: var(--primary-dark, #172554) !important;
    border-color: var(--primary-light, #3B82F6) !important;
}

.car-btn-create--primary {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
    border-color: var(--primary-light, #3B82F6) !important;
    font-weight: 700 !important;
}

.car-btn-create--primary:hover {
    background: var(--primary-color, #1E3A8A) !important;
    color: #ffffff !important;
}

.car-student-cell {
    max-width: 220px;
}

.car-student-name {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.35;
    white-space: normal !important;
    word-break: break-word !important;
    overflow-wrap: break-word !important;
}

.car-course-cell {
    max-width: 240px;
}

.car-course-name {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.35;
    white-space: normal !important;
    word-break: break-word !important;
    overflow-wrap: break-word !important;
}

.car-note-cell {
    min-width: 420px;
    max-width: 560px;
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.45;
    white-space: normal;
    word-break: normal;
    overflow-wrap: break-word;
}

.rpt-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
    letter-spacing: 0.2px;
}

.rpt-badge-yellow { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
.rpt-badge-blue { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
.rpt-badge-green { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.rpt-badge-red { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

.center-data-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 6px;
    margin: 0 0 10px;
    color: #64748b;
    font-size: 12px;
    font-weight: 500;
}

.car-table tbody tr.car-row-done {
    opacity: 0;
    transform: translateX(18px);
    transition: all 0.25s ease;
}

.car-toast {
    position: fixed;
    right: 24px;
    top: 88px;
    z-index: 9999;
    min-width: 280px;
    max-width: 440px;
    padding: 14px 18px;
    border-radius: 12px;
    background: #0f172a;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.25);
    opacity: 0;
    transform: translateY(-12px);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    pointer-events: none;
    display: flex;
    align-items: center;
    gap: 10px;
}

.car-toast.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

.car-toast.success {
    background: #15803d;
    border: 1px solid #22c55e;
}

.car-toast.error {
    background: #991b1b;
    border: 1px solid #ef4444;
}

#carResultsContainer.is-loading {
    opacity: 0.55;
    pointer-events: none;
}

@media (max-width: 768px) {
    .car-page {
        padding: 14px 12px;
    }
}
</style>

<div class="car-page">
    <div class="car-toast" id="carToast"></div>

    <x-center.page-header
        title="Quản lý Chờ Xếp Lớp"
        description="Học viên đã đăng ký/thanh toán khóa học nhưng chưa được phân công lớp học hoặc lịch học trực tuyến."
        icon="fa-user-clock"
    >
        <x-slot:actions>
            <button type="button" class="center-page-header-btn" id="btnSyncRequests" onclick="triggerSyncRequests()">
                <i class="fa fa-refresh" aria-hidden="true"></i> <span>Đồng bộ yêu cầu</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    @if(session('flash_message'))
        <div class="alert alert-success alert-dismissible" role="alert" style="border-radius:12px;margin-bottom:16px;">
            <i class="fa fa-check-circle" aria-hidden="true"></i> {{ session('flash_message') }}
        </div>
    @endif
    @if(session('flash_error'))
        <div class="alert alert-danger alert-dismissible" role="alert" style="border-radius:12px;margin-bottom:16px;">
            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{ session('flash_error') }}
        </div>
    @endif

    <x-center.stat-cards :items="$statCards" />

    <x-center.filter-bar
        :action="route('ad.center.class_assignment_requests.index')"
        id="carFilterForm"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tìm học viên, MASV, khóa học, mã đơn, email..."
        :reset-url="route('ad.center.class_assignment_requests.index')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="carStatusSelect"
                name="status"
                :options="$statusOptions"
                :selected="isset($filters['status']) ? (string)$filters['status'] : 'pending'"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    @include('trungtam.class_assignment_requests.partials.results')
</div>

<script>
const JS_CONSTANTS = @json($jsConstants);
let searchTimer = null;
let carFilterRequest = null;

function showToast(message, isError) {
    const toast = document.getElementById('carToast');

    if (!toast) return;

    toast.innerHTML = (isError ? '<i class="fa-times-circle fa" aria-hidden="true"></i> ' : '<i class="fa-check-circle fa" aria-hidden="true"></i> ') + (message || (isError ? 'Có lỗi xảy ra, vui lòng thử lại.' : 'Đã cập nhật thành công.'));
    toast.className = 'car-toast show ' + (isError ? 'error' : 'success');

    clearTimeout(toast.hideTimer);
    toast.hideTimer = setTimeout(function () {
        toast.classList.remove('show');
    }, 3200);
}

function bindAssignForms(root) {
    const scope = root || document;
    scope.querySelectorAll('.car-assign-form').forEach(function (form) {
        if (form.dataset.ajaxBound) return;

        form.dataset.ajaxBound = '1';
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const row = form.closest('tr');
            const requestId = row ? row.dataset.rowId : null;
            const originalHtml = button ? button.innerHTML : '';

            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>';
            }

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.ok) {
                        throw data;
                    }

                    return data;
                });
            })
            .then(function (data) {
                showToast(data.msg || 'Đã xếp lớp thành công.', false);

                if (requestId) {
                    const badge = document.getElementById('badge-' + requestId);
                    const actionBox = document.getElementById('action-box-' + requestId);

                    if (badge) {
                        badge.className = 'rpt-badge rpt-badge-green';
                        badge.innerHTML = '<i class="fa fa-check-circle" aria-hidden="true"></i> Đã xếp lớp';
                    }

                    if (actionBox) {
                        actionBox.innerHTML = '<span class="rpt-badge rpt-badge-green">Đã xếp lớp thành công</span>';
                    }

                    const currentStatus = document.getElementById('carStatusSelect')?.value;

                    if (currentStatus === 'pending') {
                        setTimeout(function () {
                            if (row) {
                                row.classList.add('car-row-done');
                                setTimeout(function () {
                                    row.remove();
                                    const tbody = document.querySelector('.car-table tbody');

                                    if (tbody && tbody.children.length === 0) {
                                        const container = document.getElementById('carResultsContainer');

                                        if (container) {
                                            container.innerHTML = '<div style="text-align:center;padding:50px 20px;color:#94a3b8"><i class="fa fa-inbox" style="font-size:42px;display:block;margin-bottom:12px;opacity:0.4"></i><span style="font-size:15px;font-weight:600">Tất cả yêu cầu đã được xếp lớp!</span></div>';
                                        }
                                    }
                                }, 300);
                            }
                        }, 1200);
                    }
                }
            })
            .catch(function (error) {
                showToast((error && error.msg) ? error.msg : 'Không thể xếp lớp lúc này. Vui lòng thử lại.', true);

                if (button) {
                    button.disabled = false;
                    button.innerHTML = originalHtml;
                }
            });
        });
    });
}

function triggerSyncRequests() {
    const btn = document.getElementById('btnSyncRequests');

    if (!btn) return;

    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang đồng bộ...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    fetch(JS_CONSTANTS.syncUrl, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(function (response) {
        return response.json();
    })
    .then(function (data) {
        showToast(data.msg || 'Đồng bộ hoàn tất.', false);
        loadCarResults(window.location.href, false);
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    })
    .catch(function () {
        showToast('Không thể đồng bộ yêu cầu lúc này.', true);
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}

function updateTableScrollHint() {
    const hint = document.getElementById('carScrollHint');
    const wrap = document.querySelector('#carResultsContainer .center-data-table-wrap');

    if (!hint || !wrap) return;

    if (wrap.scrollWidth > wrap.clientWidth + 1) {
        hint.style.display = 'flex';
    } else {
        hint.style.display = 'none';
    }
}

function buildCarPublicUrl(sourceUrl) {
    const url = new URL(sourceUrl, window.location.origin);
    url.searchParams.delete('ajax');

    return url;
}

function getCarFilterActionUrl() {
    const form = document.getElementById('carFilterForm');
    const url = new URL(form.action, window.location.origin);
    const data = new FormData(form);

    data.forEach(function (value, key) {
        if (key === 'status') {
            url.searchParams.set(key, value);
            return;
        }

        if (String(value).trim() === '') {
            url.searchParams.delete(key);
            return;
        }

        url.searchParams.set(key, value);
    });

    url.searchParams.delete('page');

    return url;
}

function syncCarFilterForm(sourceUrl) {
    const parsed = new URL(sourceUrl, window.location.origin);
    const form = document.getElementById('carFilterForm');

    if (!form) return;

    const search = form.querySelector('input[name="search"]');
    const status = document.getElementById('carStatusSelect');

    if (search) {
        search.value = parsed.searchParams.get('search') || '';
    }

    if (status) {
        status.value = parsed.searchParams.has('status')
            ? (parsed.searchParams.get('status') || '')
            : 'pending';

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(status);
        }
    }
}

function bindCarResults(container) {
    bindAssignForms(container);

    if (window.CenterFormSelect) {
        window.CenterFormSelect.initialize(container);
    }

    updateTableScrollHint();
    setTimeout(updateTableScrollHint, 250);
}

function loadCarResults(sourceUrl, shouldUpdateHistory) {
    const publicUrl = buildCarPublicUrl(sourceUrl);
    const requestUrl = new URL(publicUrl);
    requestUrl.searchParams.set('ajax', '1');

    if (carFilterRequest) {
        carFilterRequest.abort();
    }

    const container = document.getElementById('carResultsContainer');

    if (container) {
        container.classList.add('is-loading');
    }

    const controller = new AbortController();
    carFilterRequest = controller;

    return fetch(requestUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        signal: controller.signal,
    })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('filter failed');
            }

            return response.json();
        })
        .then(function (payload) {
            const parsed = new DOMParser().parseFromString(payload.html || '', 'text/html');
            const next = parsed.getElementById('carResultsContainer');
            const current = document.getElementById('carResultsContainer');

            if (!next || !current) {
                throw new Error('missing results');
            }

            current.replaceWith(next);

            if (shouldUpdateHistory !== false) {
                window.history.replaceState({}, '', publicUrl);
            }

            syncCarFilterForm(publicUrl);
            bindCarResults(next);
        })
        .catch(function (error) {
            if (error && error.name === 'AbortError') {
                return;
            }

            window.location.assign(publicUrl);
        })
        .finally(function () {
            if (carFilterRequest === controller) {
                carFilterRequest = null;
            }

            const latest = document.getElementById('carResultsContainer');

            if (latest) {
                latest.classList.remove('is-loading');
            }
        });
}

function isCarIndexUrl(sourceUrl) {
    const form = document.getElementById('carFilterForm');

    if (!form) {
        return false;
    }

    const target = new URL(sourceUrl, window.location.origin);
    const indexUrl = new URL(form.action, window.location.origin);

    return target.pathname === indexUrl.pathname;
}

document.addEventListener('DOMContentLoaded', function () {
    bindAssignForms(document);
    updateTableScrollHint();
    window.addEventListener('resize', updateTableScrollHint);
    window.addEventListener('orientationchange', updateTableScrollHint);
    setTimeout(updateTableScrollHint, 250);

    const filterForm = document.getElementById('carFilterForm');
    const statusSelect = document.getElementById('carStatusSelect');

    if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loadCarResults(getCarFilterActionUrl());
        });
    }

    if (statusSelect && filterForm) {
        statusSelect.addEventListener('change', function () {
            loadCarResults(getCarFilterActionUrl());
        });
    }

    const searchInput = filterForm ? filterForm.querySelector('input[name="search"]') : null;

    if (searchInput && filterForm) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                loadCarResults(getCarFilterActionUrl());
            }, 500);
        });
    }

    window.addEventListener('popstate', function () {
        loadCarResults(window.location.href, false);
    });

    document.addEventListener('click', function (e) {
        const resetLink = e.target.closest('#carFilterForm .center-filter-btn-reset');

        if (resetLink && resetLink.href) {
            e.preventDefault();
            loadCarResults(resetLink.href);
            return;
        }

        const pageLink = e.target.closest('#carResultsContainer .center-pagination a');

        if (pageLink && pageLink.href) {
            e.preventDefault();
            loadCarResults(pageLink.href);
            return;
        }

        const statCard = e.target.closest('.car-page a.center-stat-card');

        if (statCard && statCard.href && isCarIndexUrl(statCard.href)) {
            e.preventDefault();
            loadCarResults(statCard.href);
            return;
        }

        const btn = e.target.closest('.car-form-select .center-form-select__button');
        
        if (!btn) return;

        const picker = btn.closest('.car-form-select');
        const wrap = btn.closest('.center-data-table-wrap');
        
        if (!picker) return;

        if (wrap) {
            const wrapRect = wrap.getBoundingClientRect();
            const btnRect = btn.getBoundingClientRect();
            const spaceBelow = wrapRect.bottom - btnRect.bottom;

            if (spaceBelow < 190) {
                picker.classList.add('is-open-up');
            } else {
                picker.classList.remove('is-open-up');
            }
        }
    }, true);
});
</script>
@endsection
