@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-data-table.css') }}">

<style>
.placement-test-page{display:flex;flex-direction:column;gap:20px;color:#0f172a;font-family:Inter,system-ui,-apple-system,sans-serif}
.placement-test-page .center-page-header,.placement-test-page .center-stat-cards,.placement-test-page .center-filter-bar,.placement-test-page .center-alert{margin-bottom:0!important}
.placement-test-results{display:flex;flex-direction:column;gap:20px}
.placement-test-results.is-loading{opacity:.58;pointer-events:none}
.placement-test-ajax-error{padding:11px 14px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:13px;font-weight:600}
.placement-test-ajax-error[hidden]{display:none}
.placement-test-page .center-filter-fields>.placement-test-status-filter{flex-basis:180px!important;max-width:200px!important}
.placement-test-page .center-filter-fields>.placement-test-date-filter{position:relative;flex-basis:160px!important;max-width:180px!important}
.placement-test-date-error{position:absolute;top:calc(100% + 5px);left:0;width:100%;margin:0;color:#b91c1c;font-size:11px;line-height:16px;font-weight:600}
.placement-test-date-error[hidden]{display:none}
.placement-test-page .center-filter-bar:has(.placement-test-date-error:not([hidden])) .center-filter-content{padding-bottom:44px!important}

.placement-test-list{display:flex;flex-direction:column;gap:12px}
.placement-test-card{display:grid;grid-template-columns:110px minmax(0,1fr) auto;align-items:center;gap:18px;padding:16px 18px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;transition:border-color .15s ease,box-shadow .15s ease}
.placement-test-card:hover{border-color:#cbd5e1;box-shadow:0 4px 12px rgba(15,23,42,.04);background:#fbfcfe}

.placement-test-thumb-wrap{position:relative;width:110px;height:74px;border-radius:8px;overflow:hidden;background:#f1f5f9;border:1px solid #e2e8f0;flex-shrink:0}
.placement-test-thumb{width:100%;height:100%;object-fit:cover;display:block}

.placement-test-badge{position:absolute;bottom:4px;left:4px;right:4px;display:inline-flex;align-items:center;justify-content:center;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:700;text-align:center;white-space:nowrap;letter-spacing:.2px}
.placement-test-badge--open{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.placement-test-badge--upcoming{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
.placement-test-badge--ended{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
.placement-test-badge--private{background:#f1f5f9;color:#475569;border:1px solid #cbd5e1}
.placement-test-badge--no_exam{background:#fffbeb;color:#b45309;border:1px solid #fde68a}

.placement-test-main{display:flex;flex-direction:column;gap:8px;min-width:0}
.placement-test-title-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.placement-test-title{color:var(--primary-color,#1E3A8A);font-size:15px;font-weight:700;line-height:1.3;text-decoration:none;overflow-wrap:anywhere}
.placement-test-title:hover{color:var(--primary-dark,#172554);text-decoration:underline}
.placement-test-status-pill{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:700;line-height:1.2}
.placement-test-status-pill.is-public{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.placement-test-status-pill.is-private{background:#f1f5f9;color:#64748b;border:1px solid #cbd5e1}

.placement-test-meta-grid{display:flex;align-items:center;flex-wrap:wrap;gap:14px 22px;font-size:12px;color:#475569}
.placement-test-meta-item{display:inline-flex;align-items:center;gap:6px;min-width:0}
.placement-test-meta-label{color:#64748b;font-weight:500}
.placement-test-meta-val{color:#1e293b;font-weight:600}
.placement-test-exam-link{color:var(--primary-color,#1E3A8A);font-weight:600;text-decoration:none;display:inline-block;max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.placement-test-exam-link:hover{text-decoration:underline;color:var(--primary-dark,#172554)}

.placement-test-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.placement-test-actions .center-act-btn{height:36px;padding:0 12px;border-radius:8px;font-size:12px;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;white-space:nowrap;border:1px solid #cbd5e1;background:#fff;color:#334155;text-decoration:none;transition:all .15s ease}
.placement-test-actions .center-act-btn:hover{background:#f8fafc;border-color:#94a3b8;color:#0f172a}
.placement-test-actions .center-act-btn-copy{border-color:#cbd5e1;color:#0284c7;padding:0 10px}
.placement-test-actions .center-act-btn-copy:hover{border-color:#0284c7;background:#e0f2fe;color:#0369a1}
.placement-test-actions .center-act-btn-toggle.is-public{border-color:#a7f3d0;background:#ecfdf5;color:#065f46}
.placement-test-actions .center-act-btn-toggle.is-private{border-color:#e2e8f0;background:#f8fafc;color:#64748b}
.placement-test-actions .center-act-btn-toggle{width:36px;padding:0;justify-content:center}
.placement-test-actions .center-act-btn-view{padding:0 10px}
.placement-test-actions .center-act-btn-edit{border-color:var(--primary-color,#1E3A8A);color:var(--primary-color,#1E3A8A);padding:0 10px}
.placement-test-actions .center-act-btn-edit:hover{border-color:#0ea5e9;background:#e0f2fe;color:#0369a1}
.placement-test-actions .center-act-btn-delete{border-color:#fecaca;color:#dc2626;padding:0 10px}
.placement-test-actions .center-act-btn-delete:hover{background:#dc2626;color:#fff}

.placement-toast{position:fixed;bottom:24px;right:24px;z-index:99999;padding:12px 18px;border-radius:10px;background:#0f172a;color:#fff;font-size:13px;font-weight:600;box-shadow:0 10px 25px rgba(0,0,0,.2);display:flex;align-items:center;gap:10px;opacity:0;transform:translateY(12px);transition:all .25s ease;pointer-events:none}
.placement-toast.show{opacity:1;transform:translateY(0)}

@media(max-width:1024px){
    .placement-test-page .center-stat-cards{grid-template-columns:repeat(2,minmax(0,1fr))!important}
    .placement-test-card{grid-template-columns:100px minmax(0,1fr);grid-template-areas:"thumb main" "actions actions"}
    .placement-test-thumb-wrap{grid-area:thumb}
    .placement-test-main{grid-area:main}
    .placement-test-actions{grid-area:actions;justify-content:flex-start;border-top:1px solid #f1f5f9;padding-top:12px;margin-top:4px}
}
@media(max-width:767px){
    .placement-test-page{gap:16px}
    .placement-test-page .center-filter-fields>.placement-test-status-filter,.placement-test-page .center-filter-fields>.placement-test-date-filter{flex-basis:auto!important;max-width:100%!important}
    .placement-test-card{grid-template-columns:1fr;grid-template-areas:"thumb" "main" "actions";gap:12px}
    .placement-test-thumb-wrap{width:100%;height:140px}
    .placement-test-meta-grid{flex-direction:column;align-items:flex-start;gap:6px}
    .placement-test-actions{width:100%}
    .placement-test-actions .center-act-btn{flex:1;justify-content:center}
}
</style>

<div class="col-md-12 placement-test-page" id="placementTestPage">
    <x-center.page-header
        title="Quản lý bài kiểm tra đầu vào"
        description="Admin tạo, quản lý và lấy link kiểm tra đầu vào gửi học viên JLPT."
        icon="fa-clipboard"
    >
        <x-slot:actions>
            <a href="{{ route('ad.center.kqdauvao.index') }}" class="center-page-header-btn">
                <i class="fa fa-bar-chart" aria-hidden="true"></i> <span>Kết quả kiểm tra</span>
            </a>
            <a href="/admincp/center/kiem-tra-dau-vao/them" class="center-page-header-btn">
                <i class="fa fa-plus" aria-hidden="true"></i> <span>Tạo bài kiểm tra</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <div class="placement-test-ajax-error" id="placementTestAjaxError" role="alert" hidden>
        Không thể tải danh sách bài kiểm tra. Vui lòng thử lại.
    </div>

    @if(session('flash_message'))
        <x-center.alert type="success" :message="session('flash_message')" />
    @endif

    <div id="placementTestStats">
        <x-center.stat-cards :items="$statItems" />
    </div>

    <x-center.filter-bar
        id="placementTestFilter"
        :action="route('ad.center.kiemtradauvao.manage')"
        title="Bộ lọc"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$search"
        search-placeholder="Tìm theo tên bài kiểm tra..."
        :reset-url="route('ad.center.kiemtradauvao.manage')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="placementTestStatus"
                name="status"
                label="Trạng thái"
                placeholder="Tất cả trạng thái"
                :options="$statusOptions"
                :selected="$status"
                class="placement-test-status-filter"
            />
            <div class="placement-test-date-filter">
                <label class="center-filter-label" for="placementTestFrom_visible">Từ ngày</label>
                <x-center.form-date id="placementTestFrom" name="from" label="Từ ngày" :value="$from" />
                <p id="placementTestFromError" class="placement-test-date-error" role="alert" hidden></p>
            </div>
            <div class="placement-test-date-filter">
                <label class="center-filter-label" for="placementTestTo_visible">Đến ngày</label>
                <x-center.form-date id="placementTestTo" name="to" label="Đến ngày" :value="$to" />
                <p id="placementTestToError" class="placement-test-date-error" role="alert" hidden></p>
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="placement-test-results" id="placementTestResults" aria-live="polite">
        @if($tests->isEmpty())
            <x-center.empty-state
                id="placementTestEmpty"
                icon="fa-clipboard"
                :title="$emptyMessage"
                :description="$emptyDescription"
                style="display:block;margin:0"
            />
        @else
            <section class="center-data-table-panel" aria-label="Danh sách bài kiểm tra đầu vào">
                <div class="center-data-table-panel-head">
                    <strong class="center-data-table-panel-title">Danh sách bài kiểm tra ({{ number_format($tests->total()) }})</strong>
                    <span class="center-data-table-panel-meta">Quản lý link kiểm tra và trạng thái mở đề</span>
                </div>
                <div class="placement-test-list">
                    @foreach($tests as $test)
                        <article class="placement-test-card" id="test-card-{{ $test->id }}">
                            <div class="placement-test-thumb-wrap">
                                <img src="{{ $test->image_url }}" alt="{{ $test->title }}" class="placement-test-thumb" onerror="this.src='/images/default-exam.png'">
                                <span class="placement-test-badge placement-test-badge--{{ $test->status_state }}" id="status-badge-{{ $test->id }}">
                                    {{ $test->status_label }}
                                </span>
                            </div>
                            <div class="placement-test-main">
                                <div class="placement-test-title-row">
                                    <a href="/admincp/center/kiem-tra-dau-vao/{{ $test->id }}" class="placement-test-title">
                                        {{ $test->title }}
                                    </a>
                                    <span class="placement-test-status-pill {{ $test->is_public_state ? 'is-public' : 'is-private' }}" id="status-pill-{{ $test->id }}" title="{{ $test->is_public_state ? 'Trạng thái: Công khai (Public)' : 'Trạng thái: Riêng tư (Private)' }}">
                                        <i class="fa {{ $test->is_public_state ? 'fa-globe' : 'fa-lock' }}" aria-hidden="true"></i>
                                        <span>{{ $test->is_public_state ? 'Public' : 'Private' }}</span>
                                    </span>
                                </div>
                                <div class="placement-test-meta-grid">
                                    <div class="placement-test-meta-item" title="Thời gian mở đề">
                                        <i class="fa fa-calendar-check-o text-muted" aria-hidden="true"></i>
                                        <span class="placement-test-meta-label">Thời gian:</span>
                                        <span class="placement-test-meta-val">{{ $test->open_period_label }}</span>
                                    </div>
                                    <div class="placement-test-meta-item" title="Đề thi nguồn">
                                        <i class="fa fa-file-text-o text-muted" aria-hidden="true"></i>
                                        <span class="placement-test-meta-label">Đề nguồn:</span>
                                        @if($test->linked_exam_id)
                                            <a href="/admincp/center/thi/{{ $test->linked_exam_id }}" class="placement-test-exam-link">
                                                {{ $test->linked_exam_title }}
                                            </a>
                                        @else
                                            <span class="text-muted">Chưa liên kết</span>
                                        @endif
                                    </div>
                                    <div class="placement-test-meta-item" title="Số lượng bài làm đã nộp">
                                        <i class="fa fa-users text-muted" aria-hidden="true"></i>
                                        <span class="placement-test-meta-label">Số lượt làm bài:</span>
                                        <strong class="placement-test-meta-val">{{ number_format($test->attempt_count) }} lượt</strong>
                                    </div>
                                    <div class="placement-test-meta-item" title="Thời gian cập nhật gần nhất">
                                        <i class="fa fa-clock-o text-muted" aria-hidden="true"></i>
                                        <span class="placement-test-meta-label">Cập nhật:</span>
                                        <span class="placement-test-meta-val">{{ $test->latest_updated_label }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="placement-test-actions">
                                <button
                                    type="button"
                                    class="center-act-btn center-act-btn-copy"
                                    onclick="copyPlacementLink('{{ $test->public_url }}')"
                                    title="Sao chép link làm bài"
                                    aria-label="Sao chép link làm bài"
                                >
                                    <i class="fa fa-clone" aria-hidden="true"></i>
                                </button>

                                <button
                                    type="button"
                                    class="center-act-btn center-act-btn-toggle {{ $test->is_public_state ? 'is-public' : 'is-private' }}"
                                    id="toggle-btn-{{ $test->id }}"
                                    onclick="togglePlacementStatus({{ $test->id }}, this)"
                                    title="{{ $test->is_public_state ? 'Chuyển sang Private' : 'Bật Public' }}"
                                    aria-label="{{ $test->is_public_state ? 'Chuyển sang Private' : 'Bật Public' }}"
                                >
                                    <i class="fa {{ $test->is_public_state ? 'fa-globe' : 'fa-lock' }}" aria-hidden="true"></i>
                                </button>

                                <a href="/admincp/center/kiem-tra-dau-vao/{{ $test->id }}" class="center-act-btn center-act-btn-edit" title="Chỉnh sửa bài kiểm tra">
                                    <i class="fa fa-pencil" aria-hidden="true"></i>
                                </a>

                                <button
                                    type="button"
                                    class="center-act-btn center-act-btn-delete"
                                    onclick="confirmDeletePlacementTest({{ $test->id }}, '{{ addslashes($test->title) }}')"
                                    title="Xóa bài kiểm tra"
                                >
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            <x-center.pagination :paginator="$tests" :query="request()->query()" item-label="bài kiểm tra" />
        @endif
    </div>
</div>

<form id="deletePlacementTestForm" method="POST" style="display:none">
    @csrf
</form>

<x-center.confirm-modal
    id="deletePlacementTestModal"
    title="Xác nhận xóa bài kiểm tra"
    confirm-text="Xóa bài kiểm tra"
    cancel-text="Hủy"
    type="danger"
/>

<div id="placementToast" class="placement-toast">
    <i class="fa fa-check-circle text-success" aria-hidden="true"></i>
    <span id="placementToastText">Đã cập nhật trạng thái!</span>
</div>

<script>
function showPlacementToast(message) {
    const toast = document.getElementById('placementToast');
    const text = document.getElementById('placementToastText');
    if (!toast || !text) return;
    text.textContent = message;
    toast.classList.add('show');
    setTimeout(() => { toast.classList.remove('show'); }, 2500);
}

function copyPlacementLink(url) {
    if (!url) return;
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(() => {
            showPlacementToast('Đã sao chép link bài kiểm tra!');
        }).catch(() => {
            fallbackCopy(url);
        });
    } else {
        fallbackCopy(url);
    }
}

function fallbackCopy(url) {
    const tempInput = document.createElement('input');
    tempInput.value = url;
    document.body.appendChild(tempInput);
    tempInput.select();
    try {
        document.execCommand('copy');
        showPlacementToast('Đã sao chép link bài kiểm tra!');
    } catch (e) {
        prompt('Sao chép đường link bên dưới:', url);
    }
    document.body.removeChild(tempInput);
}

async function togglePlacementStatus(testId, btn) {
    if (!testId || !btn) return;
    btn.disabled = true;
    try {
        const response = await fetch(`/admincp/center/kiem-tra-dau-vao/${testId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        });
        const result = await response.json();
        if (result.success && result.data) {
            const isPublic = result.data.is_public === 1;
            btn.className = `center-act-btn center-act-btn-toggle ${isPublic ? 'is-public' : 'is-private'}`;
            btn.title = isPublic ? 'Chuyển sang Private' : 'Bật Public';
            btn.setAttribute('aria-label', btn.title);
            const icon = btn.querySelector('i');
            if (icon) {
                icon.className = `fa ${isPublic ? 'fa-globe' : 'fa-lock'}`;
            }
            const badge = document.getElementById(`status-badge-${testId}`);
            if (badge) {
                badge.className = `placement-test-badge placement-test-badge--${isPublic ? 'open' : 'private'}`;
                badge.textContent = isPublic ? 'Đang mở' : 'Private';
            }
            const pill = document.getElementById(`status-pill-${testId}`);
            if (pill) {
                pill.className = `placement-test-status-pill ${isPublic ? 'is-public' : 'is-private'}`;
                pill.innerHTML = `<i class="fa ${isPublic ? 'fa-globe' : 'fa-lock'}" aria-hidden="true"></i> <span>${isPublic ? 'Public' : 'Private'}</span>`;
            }
            showPlacementToast(`Đã chuyển trạng thái sang ${result.data.status_label}`);
        } else {
            alert(result.message || 'Không thể đổi trạng thái bài kiểm tra.');
        }
    } catch (e) {
        alert('Lỗi kết nối khi cập nhật trạng thái.');
    } finally {
        btn.disabled = false;
    }
}

async function confirmDeletePlacementTest(testId, title) {
    if (!window.centerConfirmModal) {
        if (confirm(`Bạn có chắc muốn xóa bài kiểm tra "${title}"?`)) {
            const form = document.getElementById('deletePlacementTestForm');
            form.action = `/admincp/center/kiem-tra-dau-vao/${testId}/xoa`;
            form.submit();
        }
        return;
    }

    const confirmed = await window.centerConfirmModal('deletePlacementTestModal', {
        message: `Bạn có chắc chắn muốn xóa bài kiểm tra "${title}"? Mọi câu hỏi và kết quả làm bài liên quan sẽ bị xóa.`
    });

    if (confirmed) {
        const form = document.getElementById('deletePlacementTestForm');
        form.action = `/admincp/center/kiem-tra-dau-vao/${testId}/xoa`;
        form.submit();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    let activeRequest = null;

    const setDateError = (field, message) => {
        const error = document.getElementById(field === 'from' ? 'placementTestFromError' : 'placementTestToError');
        if (error) {
            error.textContent = message || '';
            error.hidden = !message;
        }
    };

    const clearDateErrors = () => {
        setDateError('from', '');
        setDateError('to', '');
    };

    const validateDateRange = (form) => {
        clearDateErrors();
        const from = form.elements.from.value.trim();
        const to = form.elements.to.value.trim();
        const validDate = (value) => {
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
                return false;
            }
            const date = new Date(value + 'T00:00:00');
            return date.getFullYear() === Number(value.slice(0, 4))
                && date.getMonth() + 1 === Number(value.slice(5, 7))
                && date.getDate() === Number(value.slice(8, 10));
        };
        const matchesVisibleDate = (id, value) => {
            const visible = document.getElementById(id + '_visible').value.trim();
            if (!visible && !value) {
                return true;
            }
            return validDate(value) && visible === `${value.slice(8, 10)}/${value.slice(5, 7)}/${value.slice(0, 4)}`;
        };
        let valid = true;

        if (!matchesVisibleDate('placementTestFrom', from)) {
            setDateError('from', 'Từ ngày không hợp lệ.');
            valid = false;
        }
        if (!matchesVisibleDate('placementTestTo', to)) {
            setDateError('to', 'Đến ngày không hợp lệ.');
            valid = false;
        }
        if (valid && from && to && to < from) {
            setDateError('to', 'Đến ngày phải bằng hoặc sau Từ ngày.');
            valid = false;
        }

        return valid;
    };

    const loadResults = async (url, updateHistory = true, syncFilters = false) => {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;

        const results = document.getElementById('placementTestResults');
        const stats = document.getElementById('placementTestStats');

        results?.classList.add('is-loading');
        results?.setAttribute('aria-busy', 'true');
        document.getElementById('placementTestAjaxError')?.setAttribute('hidden', '');

        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: request.signal,
            });

            if (response.status === 422) {
                const errors = (await response.json()).errors || {};
                setDateError('from', errors.from?.[0] || '');
                setDateError('to', errors.to?.[0] || '');
                return;
            }

            if (!response.ok) {
                throw new Error('Unable to load placement tests.');
            }

            const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = responseDocument.getElementById('placementTestResults');
            const nextStats = responseDocument.getElementById('placementTestStats');

            if (!results || !nextResults || !stats || !nextStats) {
                throw new Error('Placement test content is unavailable.');
            }

            stats.replaceWith(nextStats);
            results.replaceWith(nextResults);

            if (syncFilters) {
                const filter = document.getElementById('placementTestFilter');
                if (filter) {
                    const parameters = new URL(url, window.location.origin).searchParams;
                    filter.elements.search.value = parameters.get('search') || '';
                    filter.elements.status.value = parameters.get('status') || '';
                    window.CenterFormSelect?.sync(filter.elements.status);
                    ['from', 'to'].forEach((field) => {
                        filter.elements[field].value = parameters.get(field) || '';
                        window.CenterFormDate?.sync(filter.elements[field]);
                    });
                }
            }

            clearDateErrors();

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            if ('AbortError' !== error.name) {
                document.getElementById('placementTestAjaxError')?.removeAttribute('hidden');
            }
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                const currentResults = document.getElementById('placementTestResults');
                currentResults?.classList.remove('is-loading');
                currentResults?.removeAttribute('aria-busy');
            }
        }
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('#placementTestFilter');

        if (!form) {
            return;
        }

        event.preventDefault();
        if (!validateDateRange(form)) {
            return;
        }
        const url = new URL(form.action, window.location.origin);

        new FormData(form).forEach((value, key) => {
            if (typeof value === 'string' && value.trim()) {
                url.searchParams.set(key, value.trim());
            }
        });

        loadResults(url.toString());
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('#placementTestFilter .center-filter-btn-reset, #placementTestResults .center-pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();
        clearDateErrors();
        loadResults(link.href, true, true);
    });

    window.addEventListener('popstate', () => {
        loadResults(window.location.href, false, true);
    });
});
</script>
@stop
