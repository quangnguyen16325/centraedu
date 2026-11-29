@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Mẫu khảo sát')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/center-survey.css') }}">

    <div class="col-md-12 center-management-responsive survey-page">
        <x-center.page-header
            title="Mẫu khảo sát"
            description="Tạo và quản lý khảo sát chương trình đào tạo."
            icon="fa-clipboard"
            action-url="/admincp/center/khao-sat/them"
            action-label="Tạo mới"
            action-icon="fa-plus"
        />

        <x-center.stat-cards :items="[
            ['count' => $stats['total'] ?? 0, 'label' => 'Tổng khảo sát', 'icon' => 'fa-clipboard', 'type' => 'primary'],
            ['count' => $stats['active'] ?? 0, 'label' => 'Đang mở', 'icon' => 'fa-check', 'type' => 'success'],
            ['count' => $stats['responses'] ?? 0, 'label' => 'Phản hồi', 'icon' => 'fa-comments', 'type' => 'warning'],
        ]" />

        <x-center.filter-bar
            id="surveyFilterForm"
            :action="url('/admincp/center/khao-sat')"
            title="Bộ lọc"
            search-name="keyword"
            search-label="Tìm kiếm"
            :search-value="$filters['keyword'] ?? ''"
            search-placeholder="Tên hoặc mô tả khảo sát"
            :reset-url="url('/admincp/center/khao-sat')"
            class="survey-filter-ajax-form"
        >
            <x-slot:fields>
                <x-center.form-select id="survey-status" name="status" label="Trạng thái" placeholder="Tất cả trạng thái" :options="$surveyStatusSelectOptions" :selected="$filters['status'] ?? ''" />
                <x-center.form-select id="survey-program" name="program_id" label="Chương trình" placeholder="Tất cả chương trình" :options="$programSelectOptions" :selected="$filters['program_id'] ?? ''" />
            </x-slot:fields>
        </x-center.filter-bar>

        <div id="survey-results" aria-live="polite">
            @if($surveys->isEmpty())
                <section class="survey-empty">
                    <i class="fa fa-clipboard" aria-hidden="true"></i>
                    <strong>Không tìm thấy khảo sát nào</strong>
                    <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm để xem các khảo sát khác.</p>
                </section>
            @else
                <section class="survey-list" aria-label="Danh sách khảo sát">
                    @foreach($surveys as $survey)
                        <article class="survey-card">
                            <div class="survey-card__body">
                                <div class="survey-card__content">
                                    <div class="survey-card__title-row">
                                        <span class="survey-card__title">{{ $survey->ten }}</span>
                                        <span class="{{ $survey->trang_thai_badge_class }}">{{ $survey->trang_thai_label }}</span>
                                        @if(!empty($survey->form_style_label))
                                            <span class="survey-badge" style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;"><i class="fa {{ ($survey->form_style ?? '') === 'phieu_dien' ? 'fa-file-text-o' : 'fa-list-alt' }}" style="margin-right:4px;"></i>{{ $survey->form_style_label }}</span>
                                        @endif
                                    </div>
                                    <div class="survey-card__meta">
                                        <span><i class="fa fa-graduation-cap" aria-hidden="true"></i>{{ $survey->ten_ct ?? 'Chung' }}</span>
                                        <span><i class="fa fa-list" aria-hidden="true"></i>{{ $survey->so_cau }} câu hỏi</span>
                                        <span><i class="fa fa-comments" aria-hidden="true"></i>{{ $survey->so_phanhoi }} phản hồi</span>
                                        @if($survey->survey_period_short)
                                            <span><i class="fa fa-calendar" aria-hidden="true"></i>{{ $survey->survey_period_short }}</span>
                                        @endif
                                    </div>
                                    @if($survey->description_preview)
                                        <p class="survey-card__description">{{ $survey->description_preview }}</p>
                                    @endif
                                </div>
                                <div class="survey-card__actions">
                                    <a href="/admincp/center/khao-sat/{{ $survey->id }}/chi-tiet" class="pg-act-btn pg-act-btn-view" title="Chi tiết" aria-label="Chi tiết khảo sát {{ $survey->ten }}"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                    <a href="/admincp/center/khao-sat/{{ $survey->id }}/sua" class="pg-act-btn pg-act-btn-edit" title="Chỉnh sửa" aria-label="Chỉnh sửa khảo sát {{ $survey->ten }}"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                                    <form action="/admincp/center/khao-sat/{{ $survey->id }}/xoa" method="POST" class="survey-delete-form" data-survey-name="{{ $survey->ten }}">
                                        @csrf
                                        <button type="submit" class="pg-act-btn pg-act-btn-del" title="Xóa" aria-label="Xóa khảo sát {{ $survey->ten }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                <x-center.pagination :paginator="$surveys" :query="request()->query()" item-label="khảo sát" class="mt-3" />
            @endif
        </div>
    </div>

    @include('center.partials.center_confirm_modal', [
        'id' => 'surveyDeleteModal',
        'title' => 'Xác nhận xóa khảo sát',
        'message' => 'Hành động này không thể hoàn tác.',
        'icon' => 'fa-trash',
        'type' => 'danger',
        'cancelId' => 'surveyDeleteCancel',
        'confirmId' => 'surveyDeleteConfirm',
        'confirmText' => 'Xóa khảo sát',
    ])
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterForm = document.getElementById('surveyFilterForm');
            const deleteModal = document.getElementById('surveyDeleteModal');
            const deleteCancel = document.getElementById('surveyDeleteCancel');
            const deleteConfirm = document.getElementById('surveyDeleteConfirm');
            const deleteMessage = deleteModal?.querySelector('.center-confirm-content');
            let activeDeleteForm = null;
            let currentRequest = null;

            const fetchSurveyResults = async (url) => {
                currentRequest?.abort();
                currentRequest = new AbortController();

                const results = document.getElementById('survey-results');
                results?.classList.add('is-loading');
                results?.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: currentRequest.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load surveys.');
                    }

                    const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextResults = documentResponse.getElementById('survey-results');

                    if (!results || !nextResults) {
                        throw new Error('Survey results are unavailable.');
                    }

                    results.replaceWith(nextResults);
                    window.history.replaceState({}, '', url);
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        window.location.assign(url);
                    }
                } finally {
                    const currentResults = document.getElementById('survey-results');
                    currentResults?.classList.remove('is-loading');
                    currentResults?.removeAttribute('aria-busy');
                }
            };

            const applyFilters = (page = null) => {
                if (!filterForm) {
                    return;
                }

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

                fetchSurveyResults(url.toString());
            };

            const closeDeleteModal = () => {
                deleteModal?.classList.remove('is-visible');
                deleteModal?.setAttribute('aria-hidden', 'true');
                activeDeleteForm = null;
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
                const paginationLink = event.target.closest('#survey-results .center-pagination a');

                if (!paginationLink) {
                    return;
                }

                event.preventDefault();
                fetchSurveyResults(paginationLink.href);
            });
            document.addEventListener('submit', (event) => {
                const form = event.target.closest('.survey-delete-form');

                if (!form) {
                    return;
                }

                event.preventDefault();
                activeDeleteForm = form;
                const surveyName = form.dataset.surveyName;

                if (deleteMessage) {
                    deleteMessage.textContent = `Bạn có chắc chắn muốn xóa khảo sát “${surveyName}”? Hành động này không thể hoàn tác.`;
                }

                deleteModal?.classList.add('is-visible');
                deleteModal?.setAttribute('aria-hidden', 'false');
                deleteConfirm?.focus();
            });

            deleteCancel?.addEventListener('click', closeDeleteModal);
            deleteConfirm?.addEventListener('click', () => activeDeleteForm?.submit());
            deleteModal?.addEventListener('click', (event) => {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeDeleteModal();
                }
            });
        });
    </script>
@endsection
