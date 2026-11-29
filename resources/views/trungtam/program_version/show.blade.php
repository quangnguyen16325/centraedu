@extends('trungtam.center_admin_master')

@section('title', 'Phiên bản v' . $revision['number'] . ' — ' . ($revision['program']['ten'] ?? 'Chương trình'))

@section('content')
@php
    $program = $revision['program'];
    $sessionCount = array_sum(array_map(static fn (array $subject): int => count($subject['sessions']), $revision['subjects']));
    $contentCount = array_sum(array_map(
        static fn (array $subject): int => array_sum(array_map(static fn (array $session): int => count($session['items']), $subject['sessions'])),
        $revision['subjects']
    ));
    $statusLabels = ['draft' => 'Công khai', 'active' => 'Công khai', 'archived' => 'Cá nhân'];
    $contentTypeLabels = ['video' => 'Video', 'audio' => 'Âm thanh', 'doc' => 'Tài liệu', 'hw' => 'Bài tập', 'exam' => 'Đề thi', 'quiz' => 'Trắc nghiệm', 'scorm' => 'SCORM', 'xapi' => 'xAPI'];
    $extraFields = array_filter([
        'Mã chương trình' => $program['ma'] ?? null,
        'Quyền hiển thị lúc lưu' => isset($program['trang_thai']) ? ($statusLabels[$program['trang_thai']] ?? $program['trang_thai']) : null,
        'Loại chương trình' => $program['program_line'] ?? null,
        'Tác giả / phụ trách' => $program['tac_gia'] ?? null,
        'Số buổi học theo cấu hình' => $program['so_buoi_hoc'] ?? null,
        'Số buổi nghỉ tối đa' => $program['so_buoi_nghi_toi_da'] ?? null,
        'Học phí từ' => isset($program['gia_tu']) ? number_format((float)$program['gia_tu'], 0, ',', '.') . ' VNĐ' : null,
        'Điểm mạnh' => $program['diem_manh'] ?? null,
        'Yêu cầu chương trình' => $program['yeu_cau_chuong_trinh'] ?? null,
        'Quy định đăng ký' => $program['quy_dinh_dang_ky'] ?? null,
        'Điều kiện hoàn thành' => !empty($revision['completionConfig'])
            ? $revision['completionConfig']['name'] . "\n" . implode("\n", $revision['completionConfig']['lines'])
            : null,
        (!empty($revision['completionConfig']) ? 'Ghi chú bổ sung' : 'Điều kiện tốt nghiệp') => $program['dieu_kien_tot_nghiep'] ?? null,
        'Chứng chỉ' => $program['cert_name'] ?? null,
        'Mô tả chứng chỉ' => $program['cert_desc'] ?? null,
    ], static fn ($value): bool => $value !== null && $value !== '');
@endphp
<style>
    @if(!empty($embedded))
    .left_col, .top_nav, footer, .center-admin-sidebar-backdrop { display: none !important; }
    body.nav-md .container-fluid.body .right_col,
    body.nav-sm .container-fluid.body .right_col,
    .container-fluid.body .right_col,
    body .right_col { width: 100% !important; min-height: 100vh !important; margin: 0 !important; padding: 12px 16px 16px !important; }
    .revision-view { margin-top: 0 !important; padding-top: 0 !important; }
    .revision-view__meta { margin-top: 0 !important; }
    @endif
    .revision-view, .revision-restore-modal { color: #1e293b; font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
    .revision-view button, .revision-view input, .revision-view select, .revision-view textarea,
    .revision-restore-modal button, .revision-restore-modal input, .revision-restore-modal select, .revision-restore-modal textarea { font-family: inherit; }
    .revision-view__meta { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: -3px 0 18px; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 14px; background: rgba(255, 255, 255, .88); box-shadow: 0 4px 16px rgba(15, 23, 42, .035); }
    .revision-view__meta-title { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .revision-view__meta-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; background: #f7ecea; color: var(--primary-color, #1E3A8A); }
    .revision-view__meta-title strong, .revision-view__meta-title small { display: block; }
    .revision-view__meta-title strong { color: #0f172a; font-size: 12px; font-weight: 800; }
    .revision-view__meta-title small { margin-top: 2px; color: #64748b; font-size: 10px; }
    .revision-view__meta-pills { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 7px; }
    .revision-view__pill { display: inline-flex; align-items: center; gap: 6px; padding: 7px 11px; border: 1px solid #e2e8f0; border-radius: 999px; background: #fff; color: #475569; font-size: 12px; font-weight: 600; }
    .revision-view__pill--accent { color: var(--primary-color, #1E3A8A); border-color: #edcfcb; background: #fff8f6; }
    .revision-view__pill--green { color: #047857; border-color: #bbf7d0; background: #ecfdf5; }
    .revision-view__layout { display: grid; grid-template-columns: minmax(0, 1.72fr) minmax(310px, 1fr); align-items: start; gap: 18px; }
    .revision-view__stack { min-width: 0; }
    @if(empty($embedded))
    .revision-view__sidebar { position: sticky; top: 88px; }
    @endif
    .revision-view__card { margin-bottom: 18px; padding: 22px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 7px 22px rgba(15, 23, 42, .045); }
    .revision-view__card--warning { border-color: #fed7aa; background: linear-gradient(180deg, #fffdfa, #fff); }
    .revision-view__heading { display: flex; align-items: center; gap: 10px; margin-bottom: 17px; padding-bottom: 14px; border-bottom: 1px solid #eef2f7; }
    .revision-view__icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; background: #f7ecea; color: var(--primary-color, #1E3A8A); }
    .revision-view__heading h2 { margin: 0; color: #0f172a; font-size: 15px; font-weight: 800; }
    .revision-view__heading small { margin-left: auto; padding: 5px 9px; border-radius: 999px; background: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 700; }
    .revision-view__prose { margin: 0; color: #475569; font-size: 13px; line-height: 1.7; white-space: pre-wrap; overflow-wrap: anywhere; }
    .revision-view__intro { padding: 14px 16px; border-left: 3px solid #d8a8a1; border-radius: 0 11px 11px 0; background: #fcfaf9; }
    .revision-view__intro-label { display: block; margin-bottom: 5px; color: var(--primary-color, #1E3A8A); font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
    .revision-view__subheading { display: block; margin: 17px 0 7px; color: #64748b; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
    .revision-view__facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: 18px; }
    .revision-view__fact { display: flex; align-items: center; gap: 11px; padding: 13px 14px; border: 1px solid #e8edf4; border-radius: 12px; background: #f8fafc; }
    .revision-view__fact-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; background: #e8f1ff; color: #2563eb; }
    .revision-view__fact:nth-child(2) .revision-view__fact-icon { background: #ecfdf5; color: #059669; }
    .revision-view__fact:nth-child(3) .revision-view__fact-icon { background: #f5f3ff; color: #7c3aed; }
    .revision-view__fact strong { display: block; color: #0f172a; font-size: 17px; line-height: 1.2; }
    .revision-view__fact span:not(.revision-view__fact-icon) { display: block; margin-top: 3px; color: #64748b; font-size: 11px; }
    .revision-view__disclosure { border: 1px solid #dfe6ef; border-radius: 12px; background: #fff; overflow: hidden; transition: border-color .2s ease, box-shadow .2s ease; }
    .revision-view__disclosure:hover { border-color: #d2dae6; box-shadow: 0 4px 13px rgba(15, 23, 42, .04); }
    .revision-view__disclosure + .revision-view__disclosure { margin-top: 10px; }
    .revision-view__disclosure summary { display: flex; align-items: center; gap: 10px; padding: 14px 16px; cursor: pointer; list-style: none; }
    .revision-view__disclosure summary::-webkit-details-marker { display: none; }
    .revision-view__disclosure summary:focus-visible { outline: 2px solid var(--primary-color, #1E3A8A); outline-offset: -2px; }
    .revision-view__disclosure summary > i:first-child { color: var(--primary-color, #1E3A8A); }
    .revision-view__disclosure summary > span { min-width: 0; flex: 1; font-size: 13px; font-weight: 700; overflow-wrap: anywhere; }
    .revision-view__disclosure summary > .revision-view__subject-index { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; flex: 0 0 26px; border-radius: 8px; background: var(--primary-color, #1E3A8A); color: #fff; font-size: 11px; font-weight: 800; }
    .revision-view__disclosure summary small { padding: 4px 8px; border-radius: 999px; background: #f1f5f9; color: #64748b; font-size: 10px; font-weight: 700; white-space: nowrap; }
    .revision-view__disclosure summary .fa-chevron-down { color: #94a3b8; transition: transform .2s ease; }
    .revision-view__disclosure[open] > summary .fa-chevron-down { transform: rotate(180deg); }
    .revision-view__disclosure[open] > summary { border-bottom: 1px solid #e9eef5; background: #fcfaf9; }
    .revision-view__body { padding: 15px 16px 17px; }
    .revision-view__session { padding: 11px 12px; border: 1px solid #e8edf4; border-radius: 10px; background: #fbfcfe; }
    .revision-view__session + .revision-view__session { margin-top: 8px; }
    .revision-view__session summary { padding: 0; }
    .revision-view__session[open] > summary { border: 0; background: transparent; }
    .revision-view__session .revision-view__body { padding: 9px 0 0; }
    .revision-view__item { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px solid #f1f5f9; color: #475569; font-size: 12px; overflow-wrap: anywhere; }
    .revision-view__item:first-child { border-top: 0; }
    .revision-view__item em { flex: 0 0 auto; padding: 3px 7px; border-radius: 999px; background: #eef2ff; color: #4338ca; font-size: 9px; font-style: normal; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; }
    .revision-view__mini-list { margin: 0; padding: 0; list-style: none; }
    .revision-view__mini-list li { margin-top: 8px; padding: 11px 12px; border: 1px solid #edf1f7; border-radius: 10px; background: #f8fafc; color: #475569; font-size: 12px; line-height: 1.5; overflow-wrap: anywhere; }
    .revision-view__mini-list li:first-child { margin-top: 0; }
    .revision-view__mini-list strong { display: block; margin-bottom: 2px; color: #0f172a; font-size: 12px; }
    .revision-view__empty { margin: 0; color: #94a3b8; font-size: 12px; }
    .revision-view__mini-list .revision-view__empty { border-style: dashed; background: #fff; text-align: center; }
    .revision-view__link-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .revision-view__link-group { min-width: 0; padding: 13px; border: 1px solid #edf1f7; border-radius: 11px; background: #fafbfc; }
    .revision-view__link-group .revision-view__subheading { margin-top: 0; }
    .revision-view__detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 18px; }
    .revision-view__detail-grid div { padding: 11px 0; border-top: 1px solid #f1f5f9; color: #334155; font-size: 12px; white-space: pre-wrap; overflow-wrap: anywhere; }
    .revision-view__detail-grid strong { display: block; margin-bottom: 4px; color: #94a3b8; font-size: 10px; text-transform: uppercase; }
    .revision-view__footnote { color: #64748b; font-size: 12px; line-height: 1.6; }
    .revision-restore { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 38px; padding: 8px 14px; border: 0; border-radius: 9px; background: var(--primary-color, #1E3A8A); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .revision-restore:hover { background: var(--primary-dark, #172554); }
    .revision-restore-modal { position: fixed; inset: 0; z-index: 1055; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(15, 23, 42, .58); }
    .revision-restore-modal.is-open { display: flex; }
    .revision-restore-modal__dialog { width: min(520px, 100%); max-height: calc(100vh - 40px); overflow-y: auto; scrollbar-width: none; border-radius: 16px; background: #fff; box-shadow: 0 24px 60px rgba(15, 23, 42, .28); }
    .revision-restore-modal__dialog::-webkit-scrollbar { width: 0; height: 0; display: none; }
    .revision-restore-modal__header, .revision-restore-modal__body, .revision-restore-modal__footer { padding: 18px 20px; }
    .revision-restore-modal__header { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; }
    .revision-restore-modal__header h2 { margin: 0; color: #0f172a; font-size: 17px; font-weight: 800; }
    .revision-restore-modal__close { width: 34px; height: 34px; border: 0; border-radius: 9px; background: #f1f5f9; color: #64748b; cursor: pointer; }
    .revision-restore-modal__versions { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 9px; margin: 16px 0; }
    .revision-restore-modal__version { padding: 12px; border: 1px solid #e2e8f0; border-radius: 11px; background: #f8fafc; text-align: center; }
    .revision-restore-modal__version span { display: block; color: #64748b; font-size: 10px; font-weight: 700; text-transform: uppercase; }
    .revision-restore-modal__version strong { display: block; margin-top: 4px; color: #0f172a; font-size: 17px; }
    .revision-restore-modal__warning { padding: 12px 14px; border: 1px solid #fed7aa; border-radius: 10px; background: #fff7ed; color: #9a3412; font-size: 12px; line-height: 1.55; }
    .revision-restore-modal__footer { display: flex; justify-content: flex-end; gap: 9px; border-top: 1px solid #e2e8f0; }
    .revision-restore-modal__cancel { min-height: 38px; padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; color: #475569; font-size: 13px; font-weight: 700; cursor: pointer; }
    @media (max-width: 1100px) { .revision-view__layout { grid-template-columns: 1fr; } .revision-view__sidebar { position: static; } }
    @media (max-width: 767.98px) { .revision-view__meta { align-items: flex-start; flex-direction: column; } .revision-view__meta-pills { justify-content: flex-start; } .revision-view__facts { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 600px) { .revision-view__card { padding: 16px; } .revision-view__facts, .revision-view__detail-grid, .revision-view__link-grid, .revision-restore-modal__versions { grid-template-columns: 1fr; } .revision-view__disclosure summary { flex-wrap: wrap; } .revision-view__disclosure summary > .revision-view__subject-index { flex: 0 0 26px; } .revision-view__disclosure summary small { margin-left: 36px; } .revision-view__session summary small { margin-left: 0; } .revision-restore-modal__footer { flex-direction: column-reverse; } .revision-restore-modal__footer button { width: 100%; } }
</style>

<div class="col-md-12 center-management-responsive revision-view">
    @if(empty($embedded))
    <x-center.page-header
        :title="($program['ten'] ?? 'Chương trình') . ' — v' . $revision['number']"
        description="Cấu trúc chương trình tại thời điểm lưu phiên bản."
        icon="fa-history"
    >
        <x-slot name="actions">
            <a href="{{ route('ad.center.program_version.index') }}" class="center-page-header-btn"><i class="fa fa-arrow-left" aria-hidden="true"></i><span>Lịch sử phiên bản</span></a>
            <a href="{{ route('ad.center.program.detail_page', ['id' => $programId, 'tab' => 'version']) }}" class="center-page-header-btn"><i class="fa fa-book" aria-hidden="true"></i><span>Chương trình hiện tại</span></a>
            @if($isCurrent)
                <a href="{{ route('ad.center.program_version.synchronize', ['programId' => $programId, 'revisionId' => $revisionId]) }}" class="center-page-header-btn"><i class="fa fa-refresh" aria-hidden="true"></i><span>Đồng bộ lớp</span></a>
            @else
                <button type="button" class="center-page-header-btn" id="openRevisionRestore"><i class="fa fa-history" aria-hidden="true"></i><span>Áp dụng phiên bản này</span></button>
            @endif
        </x-slot>
    </x-center.page-header>
    @endif

    <div class="revision-view__meta" aria-label="Thông tin phiên bản">
        <div class="revision-view__meta-title">
            <span class="revision-view__meta-icon"><i class="fa fa-archive" aria-hidden="true"></i></span>
            <span><strong>Thông tin bản lưu</strong><small>Dữ liệu tại thời điểm phiên bản được tạo</small></span>
        </div>
        <div class="revision-view__meta-pills">
            <span class="revision-view__pill revision-view__pill--accent"><i class="fa fa-code-fork" aria-hidden="true"></i> Phiên bản v{{ $revision['number'] }}</span>
            <span class="revision-view__pill {{ $isCurrent ? 'revision-view__pill--green' : '' }}"><i class="fa fa-circle" aria-hidden="true"></i> {{ $isCurrent ? 'Đang sử dụng' : 'Phiên bản trước' }}</span>
            <span class="revision-view__pill"><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $revision['savedAt'] }}</span>
            <span class="revision-view__pill"><i class="fa fa-user-o" aria-hidden="true"></i> {{ $revision['savedBy'] }}</span>
            <span class="revision-view__pill"><i class="fa fa-lock" aria-hidden="true"></i> Chỉ xem</span>
        </div>
    </div>

    <div class="revision-view__layout">
        <main class="revision-view__stack">
            <section class="revision-view__card" aria-labelledby="revision-overview-title">
                <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span><h2 id="revision-overview-title">Tổng quan</h2></div>
                <div class="revision-view__intro">
                    <span class="revision-view__intro-label">Mô tả chương trình</span>
                    @if(!empty($program['mota']))
                        <p class="revision-view__prose">{{ $program['mota'] }}</p>
                    @else
                        <p class="revision-view__empty">Chưa có mô tả chương trình.</p>
                    @endif
                </div>
                @if(!empty($program['muc_tieu']))
                    <span class="revision-view__subheading">Mục tiêu</span>
                    <p class="revision-view__prose">{{ $program['muc_tieu'] }}</p>
                @endif
                <div class="revision-view__facts">
                    <div class="revision-view__fact"><span class="revision-view__fact-icon"><i class="fa fa-book" aria-hidden="true"></i></span><div><strong>{{ count($revision['subjects']) }}</strong><span>Môn học</span></div></div>
                    <div class="revision-view__fact"><span class="revision-view__fact-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></span><div><strong>{{ $sessionCount }}</strong><span>Buổi trong lộ trình</span></div></div>
                    <div class="revision-view__fact"><span class="revision-view__fact-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span><div><strong>{{ $contentCount }}</strong><span>Nội dung học</span></div></div>
                </div>
            </section>

            <section class="revision-view__card" aria-labelledby="revision-curriculum-title">
                <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-book" aria-hidden="true"></i></span><h2 id="revision-curriculum-title">Lộ trình học</h2><small>{{ count($revision['subjects']) }} môn</small></div>
                @forelse($revision['subjects'] as $subject)
                    <details class="revision-view__disclosure" {{ $loop->first ? 'open' : '' }}>
                        <summary>
                            <span class="revision-view__subject-index">{{ $loop->iteration }}</span>
                            <span>{{ $subject['name'] }}</span>
                            <small>{{ count($subject['sessions']) }} buổi{{ $subject['required'] ? '' : ' · Tự chọn' }}</small>
                            <i class="fa fa-chevron-down" aria-hidden="true"></i>
                        </summary>
                        <div class="revision-view__body">
                            @if($subject['code'] || $subject['description'])
                                <p class="revision-view__footnote">{{ $subject['code'] }}{{ $subject['code'] && $subject['description'] ? ' · ' : '' }}{{ $subject['description'] }}</p>
                            @endif
                            @forelse($subject['sessions'] as $session)
                                <details class="revision-view__disclosure revision-view__session">
                                    <summary><i class="fa fa-calendar-o" aria-hidden="true"></i><span>{{ str_starts_with(mb_strtolower($session['title']), 'buổi') ? $session['title'] : 'Buổi ' . $loop->iteration . ' · ' . $session['title'] }}</span><small>{{ count($session['items']) }} nội dung</small><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                                    <div class="revision-view__body">
                                        @forelse($session['items'] as $item)
                                            <div class="revision-view__item"><span>{{ $item['name'] ?: 'Nội dung không tên' }}</span><em>{{ $contentTypeLabels[$item['type']] ?? $item['type'] }}</em></div>
                                        @empty
                                            <p class="revision-view__empty">Chưa có nội dung.</p>
                                        @endforelse
                                    </div>
                                </details>
                            @empty
                                <p class="revision-view__empty">Chưa có buổi học.</p>
                            @endforelse
                        </div>
                    </details>
                @empty
                    <p class="revision-view__empty">Phiên bản này chưa có môn học.</p>
                @endforelse
            </section>

            @if($extraFields)
                <section class="revision-view__card" aria-labelledby="revision-extra-title">
                    <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-sliders" aria-hidden="true"></i></span><h2 id="revision-extra-title">Thông tin bổ sung</h2></div>
                    <details class="revision-view__disclosure"><summary><i class="fa fa-list-alt" aria-hidden="true"></i><span>Xem thông tin chi tiết lúc lưu</span><small>{{ count($extraFields) }} mục</small><i class="fa fa-chevron-down" aria-hidden="true"></i></summary><div class="revision-view__body revision-view__detail-grid">@foreach($extraFields as $label => $value)<div><strong>{{ $label }}</strong>{{ $value }}</div>@endforeach</div></details>
                </section>
            @endif
        </main>

        <aside class="revision-view__stack revision-view__sidebar" aria-label="Thông tin liên kết">
            <section class="revision-view__card" aria-labelledby="revision-outcomes-title">
                <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-check-circle" aria-hidden="true"></i></span><h2 id="revision-outcomes-title">Chuẩn đầu ra</h2><small>{{ count($revision['cdrs']) }}</small></div>
                <ul class="revision-view__mini-list">@forelse($revision['cdrs'] as $cdr)<li><strong>{{ $cdr['ten_cdr'] ?? 'Chuẩn đầu ra' }}</strong>{{ $cdr['noidung'] ?? '—' }}</li>@empty<li class="revision-view__empty">Chưa có chuẩn đầu ra.</li>@endforelse</ul>
            </section>

            <section class="revision-view__card" aria-labelledby="revision-links-title">
                <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-link" aria-hidden="true"></i></span><h2 id="revision-links-title">Nội dung liên kết</h2></div>
                <div class="revision-view__link-grid">
                    <div class="revision-view__link-group">
                        <span class="revision-view__subheading">Đề thi · {{ count($revision['exams']) }}</span>
                        <ul class="revision-view__mini-list">@forelse($revision['exams'] as $exam)<li>{{ $exam }}</li>@empty<li class="revision-view__empty">Chưa có đề thi.</li>@endforelse</ul>
                    </div>
                    <div class="revision-view__link-group">
                        <span class="revision-view__subheading">Khảo sát · {{ count($revision['surveys']) }}</span>
                        <ul class="revision-view__mini-list">@forelse($revision['surveys'] as $survey)<li>{{ $survey }}</li>@empty<li class="revision-view__empty">Chưa có khảo sát.</li>@endforelse</ul>
                    </div>
                </div>
            </section>

            @if(!empty($snapshot['faqs']))
                <section class="revision-view__card" aria-labelledby="revision-faq-title">
                    <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-question-circle" aria-hidden="true"></i></span><h2 id="revision-faq-title">Câu hỏi thường gặp</h2><small>{{ count($snapshot['faqs']) }}</small></div>
                    @foreach($snapshot['faqs'] as $faq)
                        <details class="revision-view__disclosure"><summary><i class="fa fa-question" aria-hidden="true"></i><span>{{ $faq['cau_hoi'] ?? 'Câu hỏi' }}</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary><div class="revision-view__body revision-view__prose">{{ $faq['tra_loi'] ?? '—' }}</div></details>
                    @endforeach
                </section>
            @endif

            @if($revision['externalUrlCount'] || $revision['managedPathCount'] || $revision['missingReferenceCount'])
                <section class="revision-view__card revision-view__card--warning" aria-labelledby="revision-notes-title">
                    <div class="revision-view__heading"><span class="revision-view__icon"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></span><h2 id="revision-notes-title">Lưu ý bản lưu</h2></div>
                    <details class="revision-view__disclosure"><summary><i class="fa fa-info-circle" aria-hidden="true"></i><span>Tệp và liên kết ngoài</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary><div class="revision-view__body revision-view__footnote">@if($revision['externalUrlCount'])<p>{{ $revision['externalUrlCount'] }} liên kết ngoài có thể thay đổi hoặc mất truy cập.</p>@endif @if($revision['managedPathCount'])<p>{{ $revision['managedPathCount'] }} đường dẫn tệp được lưu, nhưng tệp không được sao chép. Tệp gốc bị thay hoặc xóa có thể không mở được.</p>@endif @if($revision['missingReferenceCount'])<p>{{ $revision['missingReferenceCount'] }} nội dung liên kết đã thiếu lúc lưu.</p>@endif</div></details>
                </section>
            @endif
        </aside>
    </div>
</div>

@if(empty($embedded) && !$isCurrent)
    <div class="revision-restore-modal" id="revisionRestoreModal" role="dialog" aria-modal="true" aria-labelledby="revisionRestoreTitle">
        <div class="revision-restore-modal__dialog">
            <div class="revision-restore-modal__header">
                <h2 id="revisionRestoreTitle">Xác nhận áp dụng phiên bản</h2>
                <button type="button" class="revision-restore-modal__close" data-close-restore aria-label="Đóng"><i class="fa fa-times" aria-hidden="true"></i></button>
            </div>
            <div class="revision-restore-modal__body">
                <p class="revision-view__prose">Hệ thống sẽ chuyển phiên bản đang sử dụng về đúng phiên bản đã chọn và khôi phục cấu trúc chương trình tại thời điểm đó.</p>
                <div class="revision-restore-modal__versions">
                    <div class="revision-restore-modal__version"><span>Đang dùng</span><strong>v{{ $currentRevisionNumber }}</strong></div>
                    <div class="revision-restore-modal__version"><span>Chọn quay về</span><strong>v{{ $revision['number'] }}</strong></div>
                    <div class="revision-restore-modal__version"><span>Sau áp dụng</span><strong>v{{ $revision['number'] }}</strong></div>
                </div>
                <div class="revision-restore-modal__warning"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Chương trình chính sẽ chuyển từ v{{ $currentRevisionNumber }} về v{{ $revision['number'] }}. Các lớp học chưa thay đổi cho đến khi bạn chọn và xác nhận đồng bộ ở bước tiếp theo.</div>
            </div>
            <form method="POST" action="{{ route('ad.center.program_version.restore', ['programId' => $programId, 'revisionId' => $revisionId]) }}">
                @csrf
                <input type="hidden" name="expected_current_revision_id" value="{{ $currentRevisionId }}">
                <div class="revision-restore-modal__footer">
                    <button type="button" class="revision-restore-modal__cancel" data-close-restore>Hủy</button>
                    <button type="submit" class="revision-restore"><i class="fa fa-check" aria-hidden="true"></i> Quay về v{{ $revision['number'] }}</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        (() => {
            const modal = document.getElementById('revisionRestoreModal');
            const openButton = document.getElementById('openRevisionRestore');
            const closeButtons = modal.querySelectorAll('[data-close-restore]');

            const closeModal = () => {
                modal.classList.remove('is-open');
                openButton.focus();
            };

            openButton.addEventListener('click', () => {
                modal.classList.add('is-open');
                modal.querySelector('[data-close-restore]').focus();
            });
            closeButtons.forEach((button) => button.addEventListener('click', closeModal));
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });
            document.addEventListener('keydown', (event) => {
                if ('Escape' === event.key && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });
        })();
    </script>
@endif
@endsection
