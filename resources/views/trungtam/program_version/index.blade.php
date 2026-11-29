@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Lịch sử phiên bản chương trình')

@section('content')
<style>
    .program-revision-page { color: #0f172a; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .program-revision-list { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03); }
    .program-revision-list.is-loading { opacity: .55; pointer-events: none; }
    .program-revision-list__heading { margin: 0 0 14px; font-size: 16px; font-weight: 800; }
    .program-revision-table th, .program-revision-table td { padding: 13px 15px; text-align: left; border-bottom: 1px solid #e9eef5; vertical-align: middle; }
    .program-revision-table th { background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .program-revision-table td { color: #334155; font-size: 13px; white-space: nowrap; }
    .program-revision-table th:nth-child(1), .program-revision-table td:nth-child(1) { min-width: 220px; }
    .program-revision-table th:nth-child(2), .program-revision-table td:nth-child(2) { min-width: 245px; }
    .program-revision-table th:nth-child(3), .program-revision-table td:nth-child(3) { min-width: 210px; }
    .program-revision-table th:nth-child(4), .program-revision-table td:nth-child(4) { min-width: 155px; }
    .program-revision-table th:nth-child(5), .program-revision-table td:nth-child(5) { min-width: 110px; }
    .program-revision-table th:last-child, .program-revision-table td:last-child { min-width: 350px; }
    .program-revision-table tr:last-child td { border-bottom: 0; }
    .program-revision-table__title { display: block; font-weight: 700; color: #0f172a; white-space: nowrap; }
    .program-revision-table__muted { display: block; margin-top: 3px; color: #64748b; font-size: 12px; white-space: nowrap; }
    .program-revision-state { display: inline-block; padding: 5px 9px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .program-revision-state--current { background: #e9fbf2; color: #047857; }
    .program-revision-state--latest { background: #eff6ff; color: #1d4ed8; }
    .program-revision-state--draft { background: #fff7ed; color: #c2410c; }
    .program-revision-actions { display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; }
    .program-revision-actions form { display: flex; align-items: center; height: 36px; margin: 0; }
    .program-revision-actions form::after { display: none !important; content: none !important; }
    .program-revision-publish { appearance: none; cursor: pointer; background: var(--primary-color, #1E3A8A); color: #fff !important; -webkit-text-fill-color: #fff; line-height: 1.2; }
    .program-revision-open { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 36px; margin: 0 !important; padding: 8px 10px; border: 1px solid #e0bcb8; border-radius: 8px; color: var(--primary-color, #1E3A8A); font-family: inherit; font-size: 12px; font-weight: 700; line-height: 1.2; text-decoration: none; white-space: nowrap; }
    .program-revision-open:hover { background: #fff0ed; color: var(--primary-dark, #172554); text-decoration: none; }
    .program-revision-publish:hover { background: var(--primary-dark, #172554); color: #fff !important; -webkit-text-fill-color: #fff; }
    .program-revision-page .center-filter-fields > .program-revision-state-filter { flex: 0 0 220px !important; min-width: 220px !important; max-width: 240px !important; }
    .program-revision-empty { padding: 36px 16px; text-align: center; color: #64748b; font-size: 13px; }
    @media (max-width: 767.98px) { .program-revision-page .center-filter-fields > .program-revision-state-filter { flex-basis: auto !important; min-width: 100% !important; max-width: 100% !important; } }
</style>

<div class="col-md-12 center-management-responsive program-revision-page">
    <x-center.page-header
        title="Lịch sử phiên bản chương trình"
        description="Bản nháp được lưu riêng; chương trình chỉ thay đổi khi bạn đặt bản nháp làm phiên bản chính thức."
        icon="fa-history"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.program.index_v2') }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i><span>Danh sách chương trình</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        ['count' => $historyStats['total'], 'label' => 'Tổng phiên bản', 'icon' => 'fa-history', 'type' => 'primary'],
        ['count' => $historyStats['programs'], 'label' => 'Chương trình có lịch sử', 'icon' => 'fa-book', 'type' => 'success'],
        ['count' => $historyStats['current'], 'label' => 'Đang sử dụng', 'icon' => 'fa-check-circle', 'type' => 'warning'],
        ['count' => $historyStats['drafts'], 'label' => 'Bản nháp', 'icon' => 'fa-pencil', 'type' => 'primary'],
    ]" />

    <x-center.filter-bar
        id="programRevisionFilter"
        :action="route('ad.center.program_version.index')"
        title="Bộ lọc"
        search-name="keyword"
        search-label="Tìm kiếm"
        :search-value="$historyFilters['keyword'] ?? ''"
        search-placeholder="Tên hoặc mã chương trình..."
        :reset-url="route('ad.center.program_version.index')"
    >
        <x-slot:fields>
            <x-center.form-select class="program-revision-state-filter" id="programRevisionState" name="state" label="Loại phiên bản" placeholder="Tất cả phiên bản" :options="$historyStateOptions" :selected="$historyFilters['state'] ?? ''" />
        </x-slot:fields>
    </x-center.filter-bar>

    <section id="program-revision-results" class="program-revision-list" aria-live="polite">
        <h2 class="program-revision-list__heading">Danh sách phiên bản ({{ number_format($revisions->total() + $drafts->count()) }})</h2>
        @if($revisions->isEmpty() && $drafts->isEmpty())
            <div class="program-revision-empty">
                <i class="fa fa-history" aria-hidden="true"></i>
                <p>Chưa có phiên bản phù hợp. Chương trình cũ sẽ có v1 sau lần lưu tiếp theo.</p>
            </div>
        @else
            <div class="center-data-table-scroll-hint" role="status">
                <i class="fa fa-arrows-h" aria-hidden="true"></i><span>Cuộn ngang để xem toàn bộ thông tin bảng</span>
            </div>
            <x-center.data-table min-width="1290" layout="auto" label="Danh sách phiên bản chương trình, cuộn ngang để xem các cột" table-class="program-revision-table">
                <x-slot:head>
                    <tr>
                        <th>Chương trình</th>
                        <th>Phiên bản</th>
                        <th>Trạng thái</th>
                        <th>Thời gian lưu</th>
                        <th>Người lưu</th>
                        <th>Thao tác</th>
                    </tr>
                </x-slot:head>
                @foreach($drafts as $draft)
                    <tr>
                        <td>
                            <span class="program-revision-table__title">{{ $draft->program_title }}</span>
                            <span class="program-revision-table__muted">{{ $draft->program_code ?: 'Chưa có mã' }}</span>
                        </td>
                        <td>
                            <span class="program-revision-table__title">v{{ $draft->next_revision_number }} · Bản nháp</span>
                            <span class="program-revision-table__muted">{{ $draft->title }}</span>
                        </td>
                        <td><span class="program-revision-state program-revision-state--draft">Bản nháp</span></td>
                        <td>{{ $draft->updated_at_display }}</td>
                        <td>{{ $draft->saved_by }}</td>
                        <td>
                            <div class="program-revision-actions">
                                <a class="program-revision-open" href="{{ route('ad.center.program.edit', ['id' => $draft->program_id]) }}">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> Tiếp tục sửa
                                </a>
                                <form method="POST" action="{{ route('ad.center.program_draft.publish', ['id' => $draft->program_id]) }}" class="program-revision-publish-form">
                                    @csrf
                                    <button type="button" class="program-revision-open program-revision-publish" data-program-title="{{ $draft->program_title }}">
                                        <i class="fa fa-check-circle" aria-hidden="true"></i> Đặt làm phiên bản chính thức
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @foreach($revisions as $revision)
                    <tr>
                        <td>
                            <span class="program-revision-table__title">{{ $revision->program_title }}</span>
                            <span class="program-revision-table__muted">{{ $revision->program_code ?: 'Chưa có mã' }}</span>
                        </td>
                        <td>
                            <span class="program-revision-table__title">v{{ $revision->revision_number }}</span>
                            <span class="program-revision-table__muted">Tên lúc lưu: {{ $revision->title }}</span>
                        </td>
                        <td>
                            @if($revision->is_current)
                                <span class="program-revision-state program-revision-state--current">Đang sử dụng</span>
                            @endif
                            @if($revision->is_latest)
                                <span class="program-revision-state program-revision-state--latest">Phiên bản mới nhất</span>
                            @endif
                            @if(!$revision->is_current && !$revision->is_latest)
                                <span class="program-revision-state">Phiên bản trước</span>
                            @endif
                        </td>
                        <td>{{ $revision->published_at_display }}</td>
                        <td>{{ $revision->published_by }}</td>
                        <td>
                            <div class="program-revision-actions">
                                <a class="program-revision-open" href="{{ route('ad.center.program_version.show_revision', ['programId' => $revision->program_id, 'revisionId' => $revision->id]) }}" aria-label="Xem cấu trúc phiên bản v{{ $revision->revision_number }} của {{ $revision->program_title }}">
                                    <i class="fa fa-eye" aria-hidden="true"></i> Xem cấu trúc
                                </a>
                                @if($revision->is_current)
                                    <a class="program-revision-open" href="{{ route('ad.center.program_version.synchronize', ['programId' => $revision->program_id, 'revisionId' => $revision->id]) }}">
                                        <i class="fa fa-refresh" aria-hidden="true"></i> Đồng bộ lớp
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>

            <x-center.pagination :paginator="$revisions" :query="request()->query()" item-label="phiên bản" class="mt-3" />
        @endif
    </section>

    <x-center.confirm-modal
        id="programRevisionPublishModal"
        type="success"
        title="Đặt làm phiên bản chính thức"
        message="Bản nháp sẽ được áp dụng và tạo thành phiên bản chính thức mới."
        confirmText="Áp dụng bản nháp"
        cancelText="Hủy"
    />
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('programRevisionFilter');
    let currentRequest = null;

    const updateScrollHint = () => {
        const results = document.getElementById('program-revision-results');
        const hint = results?.querySelector('.center-data-table-scroll-hint');
        const tableWrap = results?.querySelector('.center-data-table-wrap');

        if (hint && tableWrap) {
            hint.style.display = tableWrap.scrollWidth > tableWrap.clientWidth + 1 ? 'flex' : 'none';
        }
    };

    updateScrollHint();
    window.addEventListener('resize', updateScrollHint, { passive: true });

    const loadResults = async (url, pushHistory = true) => {
        currentRequest?.abort();
        const requestController = new AbortController();
        currentRequest = requestController;
        const results = document.getElementById('program-revision-results');
        results?.classList.add('is-loading');
        results?.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: requestController.signal,
            });

            if (!response.ok) {
                throw new Error('Unable to load program revision history.');
            }

            const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = documentResponse.getElementById('program-revision-results');

            if (!nextResults || !results) {
                throw new Error('Program revision results are unavailable.');
            }

            results.replaceWith(nextResults);
            window.requestAnimationFrame(updateScrollHint);

            if (pushHistory) {
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.assign(url);
            }
        } finally {
            if (currentRequest === requestController) {
                results?.classList.remove('is-loading');
                results?.removeAttribute('aria-busy');
            }
        }
    };

    form?.addEventListener('submit', event => {
        event.preventDefault();
        const url = new URL(form.action, window.location.origin);
        const params = new URLSearchParams(new FormData(form));
        params.forEach((value, key) => {
            if (value) {
                url.searchParams.set(key, value);
            }
        });
        loadResults(url.toString());
    });

    document.addEventListener('click', event => {
        const publishButton = event.target.closest('.program-revision-publish');
        const resetLink = event.target.closest('#programRevisionFilter .center-filter-btn-reset');
        const pageLink = event.target.closest('#program-revision-results .center-pagination a');

        if (publishButton) {
            event.preventDefault();
            const publishForm = publishButton.closest('.program-revision-publish-form');
            const programTitle = publishButton.dataset.programTitle || 'chương trình này';

            window.centerConfirmModal('programRevisionPublishModal', {
                message: `Áp dụng bản nháp của “${programTitle}” và tạo phiên bản chính thức mới?`,
            }).then(confirmed => {
                if (confirmed) {
                    publishForm?.submit();
                }
            });

            return;
        }

        if (!resetLink && !pageLink) {
            return;
        }

        event.preventDefault();

        if (resetLink) {
            form.reset();
            form.querySelector('input[name="keyword"]').value = '';
            const state = form.querySelector('select[name="state"]');
            state.value = '';
            window.CenterFormSelect?.sync(state);
        }

        loadResults((resetLink || pageLink).href);
    });

    window.addEventListener('popstate', () => window.location.reload());
});
</script>
@endsection
