@extends('trungtam.center_admin_master')

@section('title', 'Đồng bộ chương trình cho lớp học')
@section('hide_top_errors', true)

@section('content')
<style>
    .program-sync { color: #0f172a; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .program-sync__summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
    .program-sync__stat { padding: 16px; border: 1px solid #e2e8f0; border-radius: 13px; background: #fff; }
    .program-sync__stat span { display: block; color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .program-sync__stat strong { display: block; margin-top: 5px; color: #0f172a; font-size: 21px; }
    .program-sync__card { margin-bottom: 18px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 4px 14px rgba(15, 23, 42, .04); overflow: hidden; }
    .program-sync__section { padding: 20px; }
    .program-sync__section + .program-sync__section { border-top: 1px solid #e2e8f0; }
    .program-sync__heading { margin: 0 0 6px; color: #0f172a; font-size: 15px; font-weight: 800; }
    .program-sync__hint { margin: 0; color: #64748b; font-size: 12px; line-height: 1.55; }
    .program-sync__modes { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 15px; }
    .program-sync__mode { position: relative; display: block; padding: 16px 16px 16px 46px; border: 1px solid #dbe3ed; border-radius: 12px; cursor: pointer; }
    .program-sync__mode:has(input:checked) { border-color: var(--primary-color, #1E3A8A); background: #fff8f6; box-shadow: 0 0 0 2px rgba(30, 58, 138, .08); }
    .program-sync__mode input { position: absolute; top: 18px; left: 17px; width: 17px; height: 17px; accent-color: var(--primary-color, #1E3A8A); }
    .program-sync__mode strong { display: block; color: #0f172a; font-size: 13px; }
    .program-sync__mode span { display: block; margin-top: 5px; color: #64748b; font-size: 12px; line-height: 1.5; }
    .program-sync__restart-confirm { display: none; margin-top: 12px; padding: 12px 14px; border: 1px solid #fed7aa; border-radius: 10px; background: #fff7ed; color: #9a3412; font-size: 12px; }
    .program-sync__restart-confirm.is-visible { display: block; }
    .program-sync__restart-confirm label { display: flex; align-items: flex-start; gap: 9px; margin: 0; cursor: pointer; }
    .program-sync__restart-confirm input { margin-top: 2px; accent-color: #c2410c; }
    .program-sync__toolbar { display: flex; align-items: center; gap: 10px; margin: 15px 0; }
    .program-sync__search { min-width: 0; flex: 1; height: 40px; padding: 0 13px; border: 1px solid #cbd5e1; border-radius: 10px; }
    .program-sync__search-button, .program-sync__select-all { min-height: 40px; padding: 8px 13px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #475569; font-size: 12px; font-weight: 700; cursor: pointer; white-space: nowrap; }
    .program-sync__list { max-height: 520px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
    .program-sync__class { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 12px; padding: 14px 16px; border-bottom: 1px solid #edf1f7; cursor: pointer; }
    .program-sync__class--synced { background: linear-gradient(90deg, rgba(236, 253, 245, .62), #fff 36%); }
    .program-sync__class[hidden] { display: none; }
    .program-sync__class:last-child { border-bottom: 0; }
    .program-sync__class:hover { background: #f8fafc; }
    .program-sync__class input { width: 17px; height: 17px; accent-color: var(--primary-color, #1E3A8A); }
    .program-sync__class strong { display: block; color: #0f172a; font-size: 13px; overflow-wrap: anywhere; }
    .program-sync__class small { display: block; margin-top: 3px; color: #64748b; font-size: 11px; }
    .program-sync__class-meta { display: flex; align-items: flex-end; flex-direction: column; gap: 6px; }
    .program-sync__students, .program-sync__sync-state { padding: 5px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .program-sync__students { background: #f1f5f9; color: #475569; }
    .program-sync__sync-state { background: #dcfce7; color: #166534; }
    .program-sync__version-state { padding: 5px 9px; border-radius: 999px; background: #e0f2fe; color: #075985; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .program-sync__custom-state { padding: 5px 9px; border-radius: 999px; background: #ffedd5; color: #9a3412; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .program-sync__sync-detail { color: #64748b; font-size: 10px; text-align: right; }
    .program-sync__selection { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; padding: 13px 15px; border-radius: 11px; background: #f8fafc; }
    .program-sync__selection strong { color: var(--primary-color, #1E3A8A); }
    .program-sync__submit { min-height: 42px; padding: 9px 16px; border: 0; border-radius: 10px; background: var(--primary-color, #1E3A8A); color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; }
    .program-sync__submit:disabled { opacity: .45; cursor: not-allowed; }
    .program-sync__result { margin-bottom: 18px; padding: 15px 17px; border: 1px solid #bbf7d0; border-radius: 12px; background: #ecfdf5; color: #065f46; font-size: 13px; }
    .program-sync__result--warning { border-color: #fed7aa; background: #fff7ed; color: #9a3412; }
    .program-sync__failures { margin: 9px 0 0; padding-left: 19px; }
    .program-sync__failures li + li { margin-top: 4px; }
    .program-sync__modal { position: fixed; inset: 0; z-index: 1055; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(15, 23, 42, .6); }
    .program-sync__modal.is-open { display: flex; }
    .program-sync__dialog { width: min(500px, 100%); padding: 22px; border-radius: 16px; background: #fff; box-shadow: 0 24px 60px rgba(15, 23, 42, .28); }
    .program-sync__dialog--loading { width: min(420px, 100%); padding: 30px 24px; text-align: center; }
    .program-sync__dialog--result { width: min(640px, 100%); max-height: min(720px, calc(100vh - 40px)); overflow-y: auto; }
    .program-sync__dialog h2 { margin: 0 0 8px; font-size: 17px; font-weight: 800; }
    .program-sync__dialog-summary { margin: 16px 0; padding: 14px; border-radius: 11px; background: #f8fafc; color: #475569; font-size: 13px; line-height: 1.7; }
    .program-sync__overwrite-warning { display: none; margin: 0 0 16px; padding: 13px 14px; border: 1px solid #fdba74; border-radius: 11px; background: #fff7ed; color: #9a3412; font-size: 12px; line-height: 1.55; }
    .program-sync__overwrite-warning.is-visible { display: block; }
    .program-sync__overwrite-warning label { display: flex; align-items: center; gap: 9px; margin: 10px 0 0; color: #7c2d12; cursor: pointer; font-weight: 700; line-height: 18px; }
    .program-sync__overwrite-warning label span { display: block; min-width: 0; }
    .program-sync__overwrite-warning input[type="checkbox"] { flex: 0 0 16px; width: 16px; height: 16px; margin: 0 !important; accent-color: #c2410c; }
    .program-sync__dialog-actions { display: flex; justify-content: flex-end; gap: 9px; }
    .program-sync__cancel { min-height: 42px; padding: 9px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #475569; font-weight: 700; cursor: pointer; }
    .program-sync__loading-icon { display: grid; width: 62px; height: 62px; margin: 0 auto 18px; border: 5px solid #fee2e2; border-top-color: var(--primary-color, #1E3A8A); border-radius: 50%; animation: program-sync-spin .85s linear infinite; place-items: center; }
    .program-sync__loading-note { margin: 10px 0 0; color: #64748b; font-size: 12px; line-height: 1.55; }
    .program-sync__result-head { display: flex; align-items: flex-start; gap: 13px; margin-bottom: 18px; }
    .program-sync__result-icon { display: grid; flex: 0 0 44px; width: 44px; height: 44px; border-radius: 50%; background: #dcfce7; color: #15803d; font-size: 20px; place-items: center; }
    .program-sync__result-icon--warning { background: #ffedd5; color: #c2410c; }
    .program-sync__result-icon--error { background: #fee2e2; color: #b91c1c; }
    .program-sync__result-list { display: grid; gap: 9px; margin: 0 0 18px; padding: 0; list-style: none; }
    .program-sync__result-item { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 12px 14px; border: 1px solid #dbe5ef; border-radius: 11px; background: #f8fafc; }
    .program-sync__result-item strong { display: block; color: #0f172a; font-size: 13px; }
    .program-sync__result-item small { display: block; margin-top: 3px; color: #64748b; font-size: 11px; }
    .program-sync__result-item > span:last-child { flex: 0 0 auto; color: #166534; font-size: 11px; font-weight: 800; }
    .program-sync__result-item--failed { border-color: #fed7aa; background: #fff7ed; }
    .program-sync__result-item--failed > span:last-child { color: #c2410c; }
    .program-sync__empty { padding: 34px 18px; text-align: center; color: #64748b; font-size: 13px; }
    @keyframes program-sync-spin { to { transform: rotate(360deg); } }
    @media (max-width: 767.98px) {
        .program-sync__summary, .program-sync__modes { grid-template-columns: 1fr; }
        .program-sync__summary { gap: 8px; margin-bottom: 12px; }
        .program-sync__stat { padding: 13px 14px; }
        .program-sync__section { padding: 16px 14px; }
        .program-sync__toolbar { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .program-sync__search { grid-column: 1 / -1; width: 100%; }
        .program-sync__search-button, .program-sync__select-all { width: 100%; padding-inline: 8px; white-space: normal; }
        .program-sync__list { max-height: none; overflow: visible; }
        .program-sync__class { grid-template-columns: auto minmax(0, 1fr); align-items: flex-start; gap: 9px 11px; padding: 14px 12px; }
        .program-sync__class > input { grid-row: 1 / span 2; margin-top: 3px; }
        .program-sync__class > span:nth-child(2) { min-width: 0; }
        .program-sync__class strong { line-height: 1.4; overflow-wrap: break-word; }
        .program-sync__class small { line-height: 1.45; }
        .program-sync__class-meta { grid-column: 2; align-items: center; flex-direction: row; flex-wrap: wrap; gap: 6px; min-width: 0; }
        .program-sync__students, .program-sync__sync-state, .program-sync__version-state, .program-sync__custom-state { max-width: 100%; white-space: normal; }
        .program-sync__sync-detail { flex-basis: 100%; text-align: left; }
        .program-sync__selection { align-items: stretch; flex-direction: column; padding: 12px; }
        .program-sync__submit { width: 100%; }
        .program-sync__modal { align-items: flex-end; padding: 10px; }
        .program-sync__dialog { max-height: calc(100vh - 20px); padding: 18px 16px; border-radius: 16px 16px 12px 12px; overflow-y: auto; }
        .program-sync__dialog-actions { flex-direction: column-reverse; }
        .program-sync__dialog-actions button { width: 100%; }
        .program-sync__result-item { flex-direction: column; }
    }
    @media (max-width: 389.98px) {
        .program-sync__toolbar { grid-template-columns: 1fr; }
        .program-sync__search { grid-column: auto; }
    }
</style>

<div class="col-md-12 center-management-responsive program-sync">
    <x-center.page-header
        title="Đồng bộ chương trình cho lớp học"
        description="Chọn chính xác các lớp cần nhận cấu trúc chương trình mới."
        icon="fa-refresh"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.program_version.show_revision', ['programId' => $programId, 'revisionId' => $revisionId]) }}" class="center-page-header-btn"><i class="fa fa-eye" aria-hidden="true"></i><span>Xem phiên bản</span></a>
            <a href="{{ route('ad.center.program_version.index') }}" class="center-page-header-btn"><i class="fa fa-history" aria-hidden="true"></i><span>Lịch sử phiên bản</span></a>
        </x-slot>
    </x-center.page-header>

    @if($syncResult)
        <div class="program-sync__result {{ !empty($syncResult['failed']) ? 'program-sync__result--warning' : '' }}">
            <strong>
                @if($syncResult['status'] === 'completed')
                    Đồng bộ hoàn tất.
                @elseif($syncResult['status'] === 'processing')
                    Yêu cầu đồng bộ đang được xử lý.
                @elseif($syncResult['status'] === 'failed')
                    Đồng bộ không thành công.
                @else
                    Đồng bộ đã xử lý một phần.
                @endif
            </strong>
            {{ $syncResult['class_count'] }} lớp và {{ $syncResult['student_count'] }} học viên đã được cập nhật.
            @if(!empty($syncResult['failed']))
                <ul class="program-sync__failures">
                    @foreach($syncResult['failed'] as $failure)
                        <li><strong>Lớp #{{ $failure['class_id'] }}:</strong> {{ $failure['reason'] }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="program-sync__summary">
        <div class="program-sync__stat"><span>Phiên bản đích</span><strong>v{{ $revisionNumber }}</strong></div>
        <div class="program-sync__stat"><span>Lớp đủ điều kiện</span><strong>{{ $eligibleClassCount }}</strong></div>
        <div class="program-sync__stat"><span>Học viên trong kết quả</span><strong>{{ $eligibleStudentCount }}</strong></div>
    </div>

    <form method="POST" action="{{ route('ad.center.program_version.synchronize_classes', ['programId' => $programId, 'revisionId' => $revisionId]) }}" id="programSyncForm">
        @csrf
        <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">
        <div class="program-sync__card">
            <section class="program-sync__section">
                <h2 class="program-sync__heading">1. Chọn chế độ đồng bộ</h2>
                <p class="program-sync__hint">Điểm, bài nộp và lịch sử thi luôn được bảo toàn. Chế độ học lại chỉ reset tiến độ nội dung sau khi đã lưu bản đối soát.</p>
                <div class="program-sync__modes">
                    <label class="program-sync__mode">
                        <input type="radio" name="mode" value="preserve_history" @checked(old('mode', 'preserve_history') === 'preserve_history')>
                        <strong>Giữ lại lịch sử học tập</strong>
                        <span>Cập nhật cấu trúc theo v{{ $revisionNumber }} và giữ tiến độ đã hoàn thành theo định danh nội dung ổn định.</span>
                    </label>
                    <label class="program-sync__mode">
                        <input type="radio" name="mode" value="restart_learning" @checked(old('mode') === 'restart_learning')>
                        <strong>Học lại từ đầu</strong>
                        <span>Cập nhật cấu trúc và reset tiến độ nội dung của học viên trong các lớp được chọn.</span>
                    </label>
                </div>
                <div class="program-sync__restart-confirm {{ old('mode') === 'restart_learning' ? 'is-visible' : '' }}" id="restartConfirmation">
                    <label><input type="checkbox" name="restart_confirmed" value="1" id="restartConfirmed" @checked(old('restart_confirmed'))> <span>Tôi hiểu tiến độ nội dung hiện tại sẽ được lưu vào nhật ký đối soát rồi reset. Điểm, bài thi và bài nộp không bị xóa.</span></label>
                </div>
            </section>

            <section class="program-sync__section">
                <h2 class="program-sync__heading">2. Chọn lớp học</h2>
                <p class="program-sync__hint">“Chọn tất cả” chỉ áp dụng cho danh sách kết quả đang hiển thị. Lớp có tùy chỉnh riêng sẽ cần xác nhận trước khi ghi đè.</p>
                <div class="program-sync__toolbar">
                    <input type="search" class="program-sync__search" id="classSearch" value="{{ $keyword }}" placeholder="Tìm theo mã hoặc tên lớp..." aria-label="Tìm lớp học">
                    <button type="button" class="program-sync__search-button" id="clearClassSearch"><i class="fa fa-times" aria-hidden="true"></i> Xóa tìm kiếm</button>
                    <button type="button" class="program-sync__select-all" id="toggleAllClasses"><i class="fa fa-check-square-o" aria-hidden="true"></i> Chọn tất cả kết quả</button>
                </div>
                <div class="program-sync__list" id="classList">
                    @forelse($classes as $class)
                        <label class="program-sync__class {{ $class->is_synced ? 'program-sync__class--synced' : '' }}" data-search="{{ mb_strtolower($class->ma_lop . ' ' . $class->ten_lop) }}">
                            <input type="checkbox" name="class_ids[]" value="{{ $class->id }}" data-students="{{ $class->student_count }}" data-customized="{{ $class->has_class_customizations ? '1' : '0' }}" @checked(in_array($class->id, old('class_ids', [])))>
                            <span><strong>{{ $class->ma_lop }} · {{ $class->ten_lop }}</strong><small>{{ $class->ngay_bat_dau ?: 'Chưa có ngày bắt đầu' }} — {{ $class->ngay_ket_thuc ?: 'Chưa có ngày kết thúc' }} · Trạng thái: {{ match($class->trang_thai) { 'active', 'dang_dien_ra' => 'Đang diễn ra', 'locked', 'completed' => 'Đã hoàn thành', 'draft' => 'Chưa diễn ra', default => $class->trang_thai } }}</small></span>
                            <span class="program-sync__class-meta">
                                <span class="program-sync__students">{{ $class->student_count }} học viên</span>
                                @if($class->class_revision_state === 'follows_current')
                                    <span class="program-sync__version-state"><i class="fa fa-code-fork" aria-hidden="true"></i> Đang dùng v{{ $class->class_revision_number }}</span>
                                @elseif($class->class_revision_state === 'versioned')
                                    <span class="program-sync__version-state"><i class="fa fa-code-fork" aria-hidden="true"></i> Đang dùng v{{ $class->class_revision_number ?: '?' }}</span>
                                @else
                                    <span class="program-sync__custom-state"><i class="fa fa-pencil" aria-hidden="true"></i> Có tùy chỉnh riêng</span>
                                @endif
                                @if($class->has_class_customizations && $class->class_revision_state !== 'unknown')
                                    <span class="program-sync__custom-state"><i class="fa fa-pencil" aria-hidden="true"></i> Có tùy chỉnh riêng</span>
                                @endif
                                @if($class->is_synced)
                                    <span class="program-sync__sync-state"><i class="fa fa-check-circle" aria-hidden="true"></i> Đã đồng bộ</span>
                                    <span class="program-sync__sync-detail">{{ $class->synced_mode === 'restart_learning' ? 'Học lại từ đầu' : 'Giữ lịch sử' }} · {{ date('d/m/Y H:i', strtotime($class->synced_at)) }}</span>
                                @endif
                            </span>
                        </label>
                    @empty
                        <div class="program-sync__empty">Không có lớp nào đang sử dụng chương trình này.</div>
                    @endforelse
                </div>
                <div class="program-sync__selection">
                    <div>Đã chọn <strong id="selectedClassCount">0 lớp</strong> · ảnh hưởng <strong id="selectedStudentCount">0 học viên</strong></div>
                    <button type="button" class="program-sync__submit" id="openSyncConfirmation" disabled><i class="fa fa-refresh" aria-hidden="true"></i> Xác nhận đồng bộ</button>
                </div>
            </section>
        </div>
    </form>
</div>

@if($errors->any())
    <div class="program-sync__modal" id="programSyncErrorModal" role="alertdialog" aria-modal="true" aria-live="assertive" aria-labelledby="programSyncErrorTitle">
        <div class="program-sync__dialog program-sync__dialog--result">
            <div class="program-sync__result-head">
                <span class="program-sync__result-icon program-sync__result-icon--error"><i class="fa fa-exclamation" aria-hidden="true"></i></span>
                <div>
                    <h2 id="programSyncErrorTitle">Chưa thể đồng bộ chương trình</h2>
                    <p class="program-sync__hint">Vui lòng kiểm tra các thông tin dưới đây rồi thử lại.</p>
                </div>
            </div>
            <ul class="program-sync__result-list">
                @foreach($errors->all() as $error)
                    <li class="program-sync__result-item program-sync__result-item--failed">
                        <span><strong>{{ $error }}</strong></span>
                        <span><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Cần kiểm tra</span>
                    </li>
                @endforeach
            </ul>
            <div class="program-sync__dialog-actions">
                <button type="button" class="program-sync__submit" id="closeSyncError">Quay lại kiểm tra</button>
            </div>
        </div>
    </div>
@endif

<div class="program-sync__modal" id="programSyncModal" role="dialog" aria-modal="true" aria-labelledby="programSyncModalTitle">
    <div class="program-sync__dialog">
        <h2 id="programSyncModalTitle">Xác nhận đồng bộ chương trình</h2>
        <p class="program-sync__hint">Kiểm tra lại phạm vi trước khi cập nhật dữ liệu lớp học.</p>
        <div class="program-sync__dialog-summary" id="programSyncSummary"></div>
        <div class="program-sync__overwrite-warning" id="customOverwriteWarning">
            <strong><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Có lớp đang dùng cấu trúc tùy chỉnh riêng</strong>
            <div id="customOverwriteSummary"></div>
            <div>Các môn học, buổi học, bài thi và khảo sát riêng thuộc chương trình này sẽ được thay bằng phiên bản đích. Snapshot hiện tại vẫn được lưu trong nhật ký đối soát.</div>
            <label>
                <input type="checkbox" name="overwrite_custom_confirmed" value="1" form="programSyncForm" id="overwriteCustomConfirmed" @checked(old('overwrite_custom_confirmed'))>
                <span>Tôi đã hiểu và đồng ý ghi đè cấu trúc tùy chỉnh của các lớp đã chọn.</span>
            </label>
        </div>
        <div class="program-sync__dialog-actions">
            <button type="button" class="program-sync__cancel" id="cancelProgramSync">Quay lại kiểm tra</button>
            <button type="submit" form="programSyncForm" class="program-sync__submit" id="submitProgramSync"><i class="fa fa-check" aria-hidden="true"></i> Đồng bộ ngay</button>
        </div>
    </div>
</div>

<div class="program-sync__modal" id="programSyncLoadingModal" role="dialog" aria-modal="true" aria-live="assertive" aria-labelledby="programSyncLoadingTitle">
    <div class="program-sync__dialog program-sync__dialog--loading">
        <div class="program-sync__loading-icon" aria-hidden="true"></div>
        <h2 id="programSyncLoadingTitle">Đang đồng bộ chương trình</h2>
        <p class="program-sync__hint">Hệ thống đang cập nhật lần lượt các lớp đã chọn.</p>
        <p class="program-sync__loading-note"><i class="fa fa-info-circle" aria-hidden="true"></i> Vui lòng không đóng hoặc tải lại trang cho đến khi có kết quả.</p>
    </div>
</div>

@if($syncResult)
    <div class="program-sync__modal" id="programSyncResultModal" role="dialog" aria-modal="true" aria-live="polite" aria-labelledby="programSyncResultTitle">
        <div class="program-sync__dialog program-sync__dialog--result">
            <div class="program-sync__result-head">
                <span class="program-sync__result-icon {{ !empty($syncResult['failed']) ? 'program-sync__result-icon--warning' : '' }}">
                    <i class="fa {{ !empty($syncResult['failed']) ? 'fa-exclamation-triangle' : 'fa-check' }}" aria-hidden="true"></i>
                </span>
                <div>
                    <h2 id="programSyncResultTitle">
                        @if($syncResult['status'] === 'completed')
                            Đồng bộ thành công
                        @elseif($syncResult['status'] === 'processing')
                            Yêu cầu đang được xử lý
                        @elseif($syncResult['status'] === 'failed')
                            Không thể đồng bộ các lớp đã chọn
                        @else
                            Đồng bộ hoàn tất một phần
                        @endif
                    </h2>
                    <p class="program-sync__hint">Đã cập nhật {{ $syncResult['class_count'] }} lớp, ảnh hưởng {{ $syncResult['student_count'] }} học viên.</p>
                </div>
            </div>

            @if(!empty($syncResult['completed']))
                <h3 class="program-sync__heading">Lớp đã đồng bộ</h3>
                <ul class="program-sync__result-list">
                    @foreach($syncResult['completed'] as $completedClass)
                        <li class="program-sync__result-item">
                            <span>
                                <strong>{{ $completedClass['class_code'] ?? ('Lớp #' . $completedClass['class_id']) }}{{ !empty($completedClass['class_name']) ? ' · ' . $completedClass['class_name'] : '' }}</strong>
                                <small>{{ $completedClass['student_count'] }} học viên{{ !empty($completedClass['progress_reset_count']) ? ' · ' . $completedClass['progress_reset_count'] . ' tiến độ đã reset' : '' }}{{ !empty($completedClass['customizations_overwritten']) ? ' · Tùy chỉnh riêng đã được lưu đối soát và ghi đè' : '' }}</small>
                            </span>
                            <span><i class="fa fa-check-circle" aria-hidden="true"></i> Thành công</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if(!empty($syncResult['failed']))
                <h3 class="program-sync__heading">Lớp chưa đồng bộ</h3>
                <ul class="program-sync__result-list">
                    @foreach($syncResult['failed'] as $failure)
                        <li class="program-sync__result-item program-sync__result-item--failed">
                            <span>
                                <strong>{{ $failure['class_code'] ?? ('Lớp #' . $failure['class_id']) }}{{ !empty($failure['class_name']) ? ' · ' . $failure['class_name'] : '' }}</strong>
                                <small>{{ $failure['reason'] }}</small>
                            </span>
                            <span><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Chưa đồng bộ</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="program-sync__dialog-actions">
                <button type="button" class="program-sync__submit" id="closeSyncResult"><i class="fa fa-check" aria-hidden="true"></i> Đã hiểu</button>
            </div>
        </div>
    </div>
@endif

<script>
    (() => {
        const form = document.getElementById('programSyncForm');
        const search = document.getElementById('classSearch');
        const clearSearch = document.getElementById('clearClassSearch');
        const list = document.getElementById('classList');
        const rows = Array.from(list.querySelectorAll('.program-sync__class'));
        const checkboxes = rows.map((row) => row.querySelector('input[type="checkbox"]'));
        const toggleAll = document.getElementById('toggleAllClasses');
        const classCount = document.getElementById('selectedClassCount');
        const studentCount = document.getElementById('selectedStudentCount');
        const openConfirmation = document.getElementById('openSyncConfirmation');
        const modal = document.getElementById('programSyncModal');
        const cancelConfirmation = document.getElementById('cancelProgramSync');
        const summary = document.getElementById('programSyncSummary');
        const customOverwriteWarning = document.getElementById('customOverwriteWarning');
        const customOverwriteSummary = document.getElementById('customOverwriteSummary');
        const overwriteCustomConfirmed = document.getElementById('overwriteCustomConfirmed');
        const restartConfirmation = document.getElementById('restartConfirmation');
        const restartConfirmed = document.getElementById('restartConfirmed');
        const submit = document.getElementById('submitProgramSync');
        const loadingModal = document.getElementById('programSyncLoadingModal');
        const errorModal = document.getElementById('programSyncErrorModal');
        const closeError = document.getElementById('closeSyncError');
        const resultModal = document.getElementById('programSyncResultModal');
        const closeResult = document.getElementById('closeSyncResult');

        const visibleRows = () => rows.filter((row) => !row.hidden);
        const updateSelection = () => {
            const selected = checkboxes.filter((checkbox) => checkbox.checked);
            const students = selected.reduce((total, checkbox) => total + Number(checkbox.dataset.students || 0), 0);
            classCount.textContent = `${selected.length} lớp`;
            studentCount.textContent = `${students} học viên`;
            openConfirmation.disabled = 0 === selected.length;
            const visible = visibleRows();
            const allVisibleSelected = visible.length > 0 && visible.every((row) => row.querySelector('input').checked);
            toggleAll.innerHTML = allVisibleSelected
                ? '<i class="fa fa-square-o" aria-hidden="true"></i> Bỏ chọn kết quả'
                : '<i class="fa fa-check-square-o" aria-hidden="true"></i> Chọn tất cả kết quả';
        };
        const filterRows = () => {
            const keyword = search.value.trim().toLocaleLowerCase('vi');
            rows.forEach((row) => {
                row.hidden = '' !== keyword && !row.dataset.search.includes(keyword);
            });
            updateSelection();
        };

        search.addEventListener('input', filterRows);
        clearSearch.addEventListener('click', () => {
            search.value = '';
            filterRows();
            search.focus();
        });
        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateSelection));
        toggleAll.addEventListener('click', () => {
            const visible = visibleRows();
            const select = !visible.every((row) => row.querySelector('input').checked);
            visible.forEach((row) => {
                row.querySelector('input').checked = select;
            });
            updateSelection();
        });
        form.querySelectorAll('input[name="mode"]').forEach((radio) => radio.addEventListener('change', () => {
            const restart = 'restart_learning' === form.querySelector('input[name="mode"]:checked').value;
            restartConfirmation.classList.toggle('is-visible', restart);
            restartConfirmed.required = restart;

            if (!restart) {
                restartConfirmed.checked = false;
            }
        }));
        restartConfirmed.required = 'restart_learning' === form.querySelector('input[name="mode"]:checked').value;
        openConfirmation.addEventListener('click', () => {
            const selected = checkboxes.filter((checkbox) => checkbox.checked);
            const students = selected.reduce((total, checkbox) => total + Number(checkbox.dataset.students || 0), 0);
            const customized = selected.filter((checkbox) => '1' === checkbox.dataset.customized);
            const mode = form.querySelector('input[name="mode"]:checked').value;

            if ('restart_learning' === mode && !restartConfirmed.checked) {
                restartConfirmed.focus();
                return;
            }

            summary.innerHTML = `<strong>Phiên bản đích:</strong> v{{ $revisionNumber }}<br><strong>Chế độ:</strong> ${'restart_learning' === mode ? 'Học lại từ đầu' : 'Giữ lại lịch sử học tập'}<br><strong>Phạm vi:</strong> ${selected.length} lớp · ${students} học viên`;
            customOverwriteWarning.classList.toggle('is-visible', customized.length > 0);
            customOverwriteSummary.textContent = `${customized.length} lớp có tùy chỉnh riêng sẽ bị ghi đè.`;
            overwriteCustomConfirmed.required = customized.length > 0;

            if (0 === customized.length) {
                overwriteCustomConfirmed.checked = false;
            }

            modal.classList.add('is-open');
            cancelConfirmation.focus();
        });
        cancelConfirmation.addEventListener('click', () => {
            modal.classList.remove('is-open');
            openConfirmation.focus();
        });
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                cancelConfirmation.click();
            }
        });
        form.addEventListener('submit', () => {
            modal.classList.remove('is-open');
            loadingModal.classList.add('is-open');
            submit.disabled = true;
            submit.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Đang đồng bộ...';
        });
        if (resultModal && closeResult) {
            resultModal.classList.add('is-open');
            closeResult.focus();
            closeResult.addEventListener('click', () => {
                resultModal.classList.remove('is-open');
            });
            resultModal.addEventListener('click', (event) => {
                if (event.target === resultModal) {
                    closeResult.click();
                }
            });
        }
        if (errorModal && closeError) {
            errorModal.classList.add('is-open');
            closeError.focus();
            closeError.addEventListener('click', () => {
                errorModal.classList.remove('is-open');
            });
            errorModal.addEventListener('click', (event) => {
                if (event.target === errorModal) {
                    closeError.click();
                }
            });
        }
        updateSelection();
    })();
</script>
@endsection
