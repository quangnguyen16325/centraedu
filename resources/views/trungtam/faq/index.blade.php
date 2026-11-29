@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'FAQ Chương trình')

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-survey.css') }}">
<style>
.faq-page { margin: 0 auto; max-width: 1440px; padding: 0 12px 36px; }
.faq-list-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; box-shadow: 0 4px 16px rgba(15, 23, 42, .03); padding: 20px; }
.faq-list-card__heading { border-bottom: 1px solid #edf2f7; margin-bottom: 16px; padding: 0 2px 14px; }
.faq-list-card__heading h2 { color: #172033; font-size: 17px; font-weight: 800; margin: 0; }
.faq-list-card__heading p { color: #64748b; font-size: 13px; font-weight: 600; margin: 4px 0 0; }
.faq-item {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-bottom: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    transition: all 0.2s ease;
}
.faq-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
}
.faq-item.active {
    border-color: #94a3b8;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
}
.faq-q {
    padding: 16px 20px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 600;
    font-size: 14px;
    color: #1e293b;
    background: #fff;
    border: 0;
    text-align: left;
    width: 100%;
    transition: background 0.2s ease;
}
.faq-q:hover {
    background: #f8fafc;
}
.faq-q__text {
    align-items: flex-start;
    display: flex;
    flex: 1 1 0;
    gap: 10px;
    min-width: 0;
    overflow-wrap: anywhere;
}
.faq-q__text b {
    align-items: center;
    background: #eff6ff;
    border-radius: 7px;
    color: #2563eb;
    display: inline-flex;
    flex: 0 0 27px;
    font-size: 11px;
    height: 27px;
    justify-content: center;
    font-weight: 700;
}
.faq-q__actions {
    align-items: center;
    display: flex;
    flex: 0 0 auto;
    flex-wrap: nowrap;
    gap: 6px;
}
.faq-q__actions form {
    flex: 0 0 auto;
    margin: 0;
    display: inline;
}
.chevron-icon {
    color: #94a3b8;
    font-size: 12px;
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    margin-left: 6px;
}
.faq-item.active .chevron-icon {
    transform: rotate(180deg);
}
.faq-a {
    max-height: 0;
    overflow: hidden;
    padding: 0 20px;
    font-size: 13.5px;
    color: #334155;
    line-height: 1.7;
    border-top: 1px solid transparent;
    background: #fafafb;
    transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), padding 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s ease;
}
.faq-a.show {
    max-height: 1000px;
    padding: 16px 20px 20px;
    border-top: 1px solid #f1f5f9;
}
.faq-a-content {
    margin-bottom: 12px;
    white-space: pre-line;
}
.faq-meta {
    display: flex;
    align-items: center;
    margin-top: 8px;
}
.faq-meta-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f1f5f9;
    color: #475569;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.3px;
    border: 1px solid #e2e8f0;
}
.faq-empty {
    align-items: center;
    color: #94a3b8;
    display: flex;
    flex-direction: column;
    font-size: 14px;
    font-weight: 600;
    gap: 10px;
    padding: 52px 20px;
    text-align: center;
    background: #fff;
    border-radius: 12px;
}
.faq-empty i {
    color: #cbd5e1;
    font-size: 42px;
}
.faq-modal-overlay {
    align-items: center;
    background: rgba(15, 23, 42, 0.55);
    display: none;
    inset: 0;
    justify-content: center;
    padding: 20px;
    position: fixed;
    z-index: 10010;
}
.faq-modal-overlay.is-visible { display: flex; }
.faq-modal {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
    max-height: min(740px, calc(100vh - 40px));
    max-width: 560px;
    overflow: auto;
    width: min(100%, 560px);
}
.faq-modal-header {
    align-items: center;
    background: #fff;
    border-bottom: 1px solid #e9eef5;
    display: flex;
    justify-content: space-between;
    padding: 20px 24px;
}
.faq-modal-title {
    align-items: center;
    color: #1e293b;
    display: inline-flex;
    font-size: 18px;
    font-weight: 800;
    gap: 8px;
    margin: 0;
}
.faq-modal-title i {
    align-items: center;
    background: #eff6ff;
    border-radius: 8px;
    color: #2563eb;
    display: inline-flex;
    font-size: 14px;
    height: 30px;
    justify-content: center;
    width: 30px;
}
.faq-modal-close {
    align-items: center;
    background: #f8fafc;
    border: 0;
    border-radius: 50%;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    font-size: 18px;
    height: 32px;
    justify-content: center;
    transition: background 0.2s ease, color 0.2s ease;
    width: 32px;
}
.faq-modal-close:hover {
    background: #e2e8f0;
    color: #1e293b;
}
.faq-form {
    background: #fff;
    padding: 22px 24px;
}
.faq-form-group {
    margin-bottom: 16px;
}
.faq-form-group label {
    color: #475569;
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.2px;
    margin-bottom: 7px;
}
.faq-form-group label span,
.faq-field-error { color: #e11d48; }
.faq-field-error { display: block; font-size: 11px; font-weight: 700; margin-top: 5px; }
.faq-field-error[hidden] { display: none; }
.faq-form-control {
    background: #fff;
    border: 1px solid #dbe3ee;
    border-radius: 10px;
    box-shadow: none;
    color: #1e293b;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    min-height: 42px;
    padding: 10px 13px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    width: 100%;
}
.faq-form-control.is-invalid { border-color: #e11d48; box-shadow: 0 0 0 3px rgba(225, 29, 72, .12); }
.faq-form-control:focus {
    background: #fff;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    outline: 0;
}
.faq-modal textarea.faq-form-control {
    line-height: 1.55;
    min-height: 76px;
    resize: vertical;
}
.faq-modal textarea.faq-answer-control {
    min-height: 106px;
}
.faq-modal .center-form-select { width: 100%; }
.faq-modal .center-form-select.is-open .center-form-select__menu { bottom: calc(100% + 6px); top: auto; z-index: 101; }
.faq-modal-actions {
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 22px;
    padding-top: 18px;
}
.faq-modal-cancel,
.faq-modal-actions .faq-form-submit {
    align-items: center;
    border-radius: 8px;
    display: inline-flex;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 700;
    height: 38px;
    justify-content: center;
    margin: 0;
    padding: 0 16px;
    width: auto;
}
.faq-modal-cancel { background: #fff; border: 1px solid #dbe3ee; color: #475569; }
.faq-modal-cancel:hover { background: #f8fafc; color: #1e293b; }
.faq-form-submit {
    background: #2563eb;
    border: 0;
    color: #fff;
    cursor: pointer;
    gap: 7px;
    transition: background 0.2s ease;
}
.faq-form-submit:hover {
    background: #1d4ed8;
    color: #fff;
}

#faq-results.is-loading {
    opacity: 0.5;
    pointer-events: none;
    transition: opacity 0.2s ease;
}

@media (max-width: 480px) {
    .faq-page { padding: 0 12px 24px; }
    .faq-list-card { border-radius: 15px; padding: 14px; }
    .faq-list-card__heading { padding-bottom: 12px; }
    .faq-q { align-items: flex-start; gap: 8px; padding: 14px; }
    .faq-q__text { font-size: 13px; }
    .faq-modal-overlay { padding: 12px; }
    .faq-modal-header,
    .faq-form { padding-left: 18px; padding-right: 18px; }
    .faq-modal-actions { display: grid; grid-template-columns: 1fr 1fr; }
    .faq-modal-cancel,
    .faq-modal-actions .faq-form-submit { width: 100%; }
}
</style>

<div class="col-md-12 center-management-responsive faq-page">
    <x-center.page-header
        title="FAQ Chương trình"
        description="Quản lý câu hỏi thường gặp cho học viên và chương trình đào tạo."
        icon="fa-question-circle"
    >
        <x-slot:actions>
            <button type="button" onclick="openFaqModal('addFaq')" class="center-page-header-btn">
                <i class="fa fa-plus" aria-hidden="true"></i><span>Thêm FAQ</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        ['count' => $stats['total'] ?? 0, 'label' => 'Tổng số FAQ', 'icon' => 'fa-question-circle', 'type' => 'primary'],
        ['count' => $stats['by_program'] ?? 0, 'label' => 'Theo chương trình', 'icon' => 'fa-graduation-cap', 'type' => 'success'],
        ['count' => $stats['general'] ?? 0, 'label' => 'FAQ chung', 'icon' => 'fa-info-circle', 'type' => 'warning'],
    ]" />

    <x-center.filter-bar
        id="faqFilterForm"
        :action="url('/admincp/center/faq')"
        title="Bộ lọc"
        search-name="keyword"
        search-label="Tìm kiếm"
        :search-value="$filters['keyword'] ?? ''"
        search-placeholder="Câu hỏi hoặc câu trả lời"
        :reset-url="url('/admincp/center/faq')"
        class="faq-filter-ajax-form"
    >
        <x-slot:fields>
            <x-center.form-select id="faq-program" name="program_id" label="Chương trình" placeholder="Tất cả chương trình" :options="$programSelectOptions ?? []" :selected="$filters['program_id'] ?? ''" />
        </x-slot:fields>
    </x-center.filter-bar>

    <div id="faq-results" aria-live="polite">
        <section class="faq-list-card">
            <div class="faq-list-card__heading">
                <div>
                    <h2>Danh sách FAQ</h2>
                    <p>{{ $faqs->total() }} câu hỏi đang hiển thị trong hệ thống.</p>
                </div>
            </div>
            @if($faqs->isEmpty())
                <div class="faq-empty">
                    <i class="fa fa-question-circle" aria-hidden="true"></i>
                    <strong>Không tìm thấy FAQ nào</strong>
                    <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm để xem các câu hỏi khác.</p>
                </div>
            @else
                @foreach($faqs as $faq)
                    <div class="faq-item">
                        <div class="faq-q" onclick="toggleFaqItem(this)">
                            <span class="faq-q__text"><b>Hỏi</b>{{ $faq->cau_hoi }}</span>
                            <div class="faq-q__actions">
                                <button type="button" class="pg-act-btn pg-act-btn-edit" onclick="event.stopPropagation(); openEditFaq({{ json_encode($faq) }})" title="Chỉnh sửa FAQ" aria-label="Chỉnh sửa FAQ"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                <form action="/admincp/center/faq/{{ $faq->id }}/xoa" method="POST" class="faq-delete-form" style="display:inline">
                                    @csrf
                                    <button type="button" class="pg-act-btn pg-act-btn-del" onclick="event.stopPropagation(); openFaqDeleteModal(this.form)" title="Xóa FAQ" aria-label="Xóa FAQ"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                </form>
                                <i class="fa fa-chevron-down chevron-icon"></i>
                            </div>
                        </div>
                        <div class="faq-a">
                            <div class="faq-a-content">{{ $faq->tra_loi }}</div>
                            <div class="faq-meta">
                                <span class="faq-meta-label">
                                    <i class="fa fa-tag"></i> {{ $faq->ten_ct ?? 'Chương trình chung' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($faqs->lastPage() > 1)
                    <x-center.pagination :paginator="$faqs" :query="request()->query()" item-label="FAQ" class="mt-3" />
                @endif
            @endif
        </section>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'faqDeleteModal',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa FAQ',
    'message' => 'Câu hỏi và câu trả lời này sẽ không thể khôi phục sau khi xóa.',
    'cancelId' => 'faqDeleteCancel',
    'confirmId' => 'faqDeleteConfirm',
    'confirmText' => 'Xóa FAQ',
])

<div id="addFaq" class="faq-modal-overlay" aria-hidden="true">
    <div class="faq-modal" role="dialog" aria-modal="true" aria-labelledby="addFaqTitle">
        <div class="faq-modal-header">
            <h2 id="addFaqTitle" class="faq-modal-title"><i class="fa fa-question-circle" aria-hidden="true"></i>Thêm FAQ</h2>
            <button type="button" onclick="closeFaqModal('addFaq')" class="faq-modal-close" aria-label="Đóng">&times;</button>
        </div>
        <form action="/admincp/center/faq/them" method="POST" class="faq-form" novalidate>
            @csrf
            <div class="faq-form-group">
                <label for="add_cau_hoi">Câu hỏi <span>*</span></label>
                <textarea id="add_cau_hoi" name="cau_hoi" class="faq-form-control" rows="2" placeholder="Ví dụ: Trung tâm có những chương trình nào?" required></textarea>
                <small class="faq-field-error" hidden>Vui lòng nhập câu hỏi.</small>
            </div>
            <div class="faq-form-group">
                <label for="add_tra_loi">Trả lời <span>*</span></label>
                <textarea id="add_tra_loi" name="tra_loi" class="faq-form-control faq-answer-control" rows="4" placeholder="Nhập câu trả lời rõ ràng, đầy đủ cho học viên..." required></textarea>
                <small class="faq-field-error" hidden>Vui lòng nhập câu trả lời.</small>
            </div>
            <div class="faq-form-group">
                <x-center.form-select id="add_program_id" name="program_id" label="Chương trình" placeholder="Chương trình chung" :options="$programSelectOptions ?? []" selected="" />
            </div>
            <div class="faq-modal-actions">
                <button type="button" class="faq-modal-cancel" onclick="closeFaqModal('addFaq')">Hủy</button>
                <button type="submit" class="faq-form-submit"><i class="fa fa-plus" aria-hidden="true"></i><span>Thêm FAQ</span></button>
            </div>
        </form>
    </div>
</div>

<div id="editFaq" class="faq-modal-overlay" aria-hidden="true">
    <div class="faq-modal" role="dialog" aria-modal="true" aria-labelledby="editFaqTitle">
        <div class="faq-modal-header">
            <h2 id="editFaqTitle" class="faq-modal-title"><i class="fa fa-pencil" aria-hidden="true"></i>Chỉnh sửa FAQ</h2>
            <button type="button" onclick="closeFaqModal('editFaq')" class="faq-modal-close" aria-label="Đóng">&times;</button>
        </div>
        <form id="editFaqForm" action="" method="POST" class="faq-form" novalidate>
            @csrf
            <div class="faq-form-group">
                <label for="edit_cau_hoi">Câu hỏi <span>*</span></label>
                <textarea id="edit_cau_hoi" name="cau_hoi" class="faq-form-control" rows="2" required></textarea>
                <small class="faq-field-error" hidden>Vui lòng nhập câu hỏi.</small>
            </div>
            <div class="faq-form-group">
                <label for="edit_tra_loi">Trả lời <span>*</span></label>
                <textarea id="edit_tra_loi" name="tra_loi" class="faq-form-control faq-answer-control" rows="4" required></textarea>
                <small class="faq-field-error" hidden>Vui lòng nhập câu trả lời.</small>
            </div>
            <div class="faq-form-group">
                <x-center.form-select id="edit_program_id" name="program_id" label="Chương trình" placeholder="Chương trình chung" :options="$programSelectOptions ?? []" selected="" />
            </div>
            <div class="faq-form-group">
                <label for="edit_thu_tu">Thứ tự</label>
                <input type="number" id="edit_thu_tu" name="thu_tu" class="faq-form-control" min="0">
            </div>
            <div class="faq-modal-actions">
                <button type="button" class="faq-modal-cancel" onclick="closeFaqModal('editFaq')">Hủy</button>
                <button type="submit" class="faq-form-submit"><i class="fa fa-save" aria-hidden="true"></i><span>Lưu thay đổi</span></button>
            </div>
        </form>
    </div>
</div>

<script>
let faqDeleteForm = null;

function toggleFaqItem(button) {
    const item = button.closest('.faq-item');
    const answer = item.querySelector('.faq-a');
    const isShow = answer.classList.toggle('show');

    item.classList.toggle('active', isShow);
}

function openFaqDeleteModal(form) {
    faqDeleteForm = form;
    document.getElementById('faqDeleteModal').classList.add('is-visible');
}

function openFaqModal(id) {
    const modal = document.getElementById(id);
    const form = modal.querySelector('.faq-form');

    form.querySelectorAll('[required]').forEach(input => {
        input.classList.remove('is-invalid');
        input.parentElement.querySelector('.faq-field-error').hidden = true;
    });

    modal.classList.add('is-visible');
    modal.setAttribute('aria-hidden', 'false');
    window.CenterFormSelect?.initialize(modal);
}

function closeFaqModal(id) {
    const modal = document.getElementById(id);

    modal.classList.remove('is-visible');
    modal.setAttribute('aria-hidden', 'true');
}

function validateFaqForm(form) {
    let isValid = true;

    form.querySelectorAll('[required]').forEach(input => {
        const error = input.parentElement.querySelector('.faq-field-error');
        const hasValue = input.value.trim().length > 0;

        input.classList.toggle('is-invalid', !hasValue);
        error.hidden = hasValue;
        isValid = isValid && hasValue;
    });

    return isValid;
}

document.querySelectorAll('.faq-form').forEach(form => {
    form.addEventListener('submit', event => {
        if (!validateFaqForm(form)) {
            event.preventDefault();
        }
    });

    form.querySelectorAll('[required]').forEach(input => {
        input.addEventListener('input', () => {
            if (input.value.trim().length > 0) {
                input.classList.remove('is-invalid');
                input.parentElement.querySelector('.faq-field-error').hidden = true;
            }
        });
    });
});

document.querySelectorAll('.faq-modal-overlay').forEach(modal => {
    modal.addEventListener('click', event => {
        if (event.target === modal) {
            closeFaqModal(modal.id);
        }
    });
});

document.getElementById('faqDeleteCancel').addEventListener('click', () => {
    document.getElementById('faqDeleteModal').classList.remove('is-visible');
    faqDeleteForm = null;
});

document.getElementById('faqDeleteConfirm').addEventListener('click', () => {
    if (faqDeleteForm) {
        faqDeleteForm.submit();
    }
});

function openEditFaq(faq) {
    document.getElementById('editFaqForm').action = '/admincp/center/faq/' + faq.id + '/sua';
    document.getElementById('edit_cau_hoi').value = faq.cau_hoi;
    document.getElementById('edit_tra_loi').value = faq.tra_loi;
    document.getElementById('edit_program_id').value = faq.program_id || '';
    window.CenterFormSelect?.sync(document.getElementById('edit_program_id'));
    document.getElementById('edit_thu_tu').value = faq.thu_tu || 0;
    openFaqModal('editFaq');
}

document.addEventListener('DOMContentLoaded', () => {
    const filterForm = document.getElementById('faqFilterForm');
    let currentRequest = null;

    const fetchFaqResults = async (url) => {
        currentRequest?.abort();
        currentRequest = new AbortController();

        const results = document.getElementById('faq-results');
        results?.classList.add('is-loading');
        results?.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: currentRequest.signal,
            });

            if (!response.ok) {
                throw new Error('Unable to load FAQs.');
            }

            const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = documentResponse.getElementById('faq-results');

            if (!results || !nextResults) {
                throw new Error('FAQ results are unavailable.');
            }

            results.replaceWith(nextResults);
            window.history.replaceState({}, '', url);
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.assign(url);
            }
        } finally {
            const currentResults = document.getElementById('faq-results');
            currentResults?.classList.remove('is-loading');
            currentResults?.removeAttribute('aria-busy');
        }
    };

    const applyFilters = (page = null) => {
        if (!filterForm) return;

        const url = new URL(filterForm.action, window.location.origin);
        const params = new URLSearchParams(new FormData(filterForm));

        params.forEach((value, key) => {
            if (value) {
                url.searchParams.set(key, value);
            }
        });

        if (page) {
            url.searchParams.set('page', page);
        }

        fetchFaqResults(url.toString());
    };

    filterForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        applyFilters();
    });

    filterForm?.querySelector('.center-filter-btn-reset')?.addEventListener('click', (event) => {
        event.preventDefault();
        filterForm.reset();
        document.querySelectorAll('[data-center-form-select] select').forEach((select) => window.CenterFormSelect?.sync(select));
        applyFilters();
    });

    document.addEventListener('click', (event) => {
        const paginationLink = event.target.closest('#faq-results .center-pagination a');
        if (!paginationLink) return;

        event.preventDefault();
        fetchFaqResults(paginationLink.href);
    });
});
</script>
@endsection
