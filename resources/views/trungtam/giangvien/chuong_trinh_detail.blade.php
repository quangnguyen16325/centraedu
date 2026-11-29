@extends('trungtam.center_gv_master')
@section('page_title', 'Chương trình giảng dạy')
@section('content')
@php
    $teacherProgramHost = strtolower(request()->getHost());
    $isKotoraTeacherProgram = $teacherProgramHost === 'kotora.edu.vn'
        || str_ends_with($teacherProgramHost, '.kotora.edu.vn')
        || $teacherProgramHost === 'kotora.test'
        || (in_array($teacherProgramHost, ['127.0.0.1', 'localhost', '::1'], true) && request()->getPort() === 8001);
@endphp
<style>
.tp-page{--primary-color:#1E3A8A;--primary-dark:#172554;--primary-light:#3B82F6;--primary-rgb:30, 58, 138;--tp-primary:#1E3A8A;--tp-dark:#172554;color:#17233b;width:100%;padding-bottom:40px}
.tp-page--kotora{--primary-color:#0d1830;--primary-dark:#071026;--primary-light:#1a2e5a;--primary-rgb:13,24,48;--tp-primary:#0d1830;--tp-dark:#071026}
.tp-page .center-page-header{margin-bottom:22px!important}
.tp-page .center-page-header-desc{max-width:100%!important}
.tp-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:24px}
.tp-stat{display:flex;align-items:center;gap:14px;min-height:86px;padding:16px 18px;border:1px solid #e2e8f0;border-radius:16px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.03)}
.tp-stat-icon{display:grid;place-items:center;flex:0 0 46px;width:46px;height:46px;border-radius:14px;font-size:19px}
.tp-stat-icon.red{background:rgba(var(--primary-rgb),.08);color:var(--tp-primary)}.tp-stat-icon.green{background:#ecfdf5;color:#10b981}.tp-stat-icon.amber{background:#fff7ed;color:#d97706}.tp-stat-icon.blue{background:#eff6ff;color:#3b82f6}.tp-stat-icon.purple{background:#f5f3ff;color:#8b5cf6}.tp-stat-icon.magenta{background:#fae8ff;color:#c026d3}
.tp-stat strong{display:block;color:#0f172a;font-size:26px;font-weight:900;line-height:1.1}
.tp-stat small{display:block;margin-top:4px;color:#64748b;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.4px}
.tp-summary{display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 24px}
.tp-tabs{display:flex;flex-wrap:nowrap;gap:8px;margin:0 0 20px;padding:8px;border:1px solid #dfe6ef;border-radius:17px;background:#fff;overflow-x:auto}
.tp-tab{display:inline-flex;align-items:center;justify-content:center;gap:9px;flex:1 0 auto;padding:12px 10px;border:0;border-radius:11px;background:transparent;color:#64748b;font-weight:800;cursor:pointer;text-align:center;white-space:nowrap}
.tp-tab:hover{background:#f8fafc;color:#17233b}
.tp-tab[aria-selected="true"]{background:var(--tp-primary);color:#fff}
.tp-tab-panel[hidden]{display:none}
.tp-overview .cpd-card,.tp-tab-panel>.cpd-card{margin-bottom:20px;border:1px solid #dfe6ef;border-radius:20px;background:#fff;box-shadow:0 8px 28px rgba(15,23,42,.04)}
.tp-overview .cpd-ov-card{padding:28px 30px}
.tp-overview .cpd-ov-heading{padding-bottom:15px;border-bottom:1px solid #e7ecf3;font-size:19px}
.tp-overview .cpd-ov-meta{margin-top:22px}
.tp-overview .cpd-ov-meta-row{font-size:15px}
.tp-info-table,.tp-version-table{width:100%;border-collapse:collapse;font-size:14px}
.tp-info-table td,.tp-version-table th,.tp-version-table td{padding:13px 16px;border-bottom:1px solid #e7ecf3;text-align:left}
.tp-info-table td:first-child{width:35%;background:#f8fafc;color:#475569;font-weight:700}
.tp-info-table tr:last-child td,.tp-version-table tr:last-child td{border-bottom:0}
.tp-version-table th{background:#f8fafc;color:#64748b;font-size:12px;font-weight:800}
.tp-version-table td{color:#334155}
.tp-version-current{color:var(--tp-primary);font-weight:800}
.tp-version-wrap{overflow-x:auto}
.tp-pill{display:inline-flex;align-items:center;gap:8px;padding:9px 13px;border:1px solid #e0e7ef;border-radius:10px;background:#fff;color:#475569;font-size:13px;font-weight:700}
.tp-pill i{color:var(--tp-primary)}
.tp-panel{border:1px solid #dfe6ef;border-radius:20px;background:#fff;box-shadow:0 8px 28px rgba(15,23,42,.04);overflow:hidden}
.tp-panel-head{padding:23px 28px;border-bottom:1px solid #e7ecf3}
.tp-panel-head h2{margin:0 0 5px;font-size:21px;font-weight:800;color:#17233b}
.tp-panel-head p{margin:0;color:#64748b;font-size:13px}
.tp-subject{border-bottom:1px solid #e7ecf3}
.tp-subject:last-child{border-bottom:0}
.tp-subject>summary{display:flex;align-items:center;gap:12px;padding:19px 26px;cursor:pointer;list-style:none;font-size:16px;font-weight:800;color:#17233b}
.tp-subject>summary::-webkit-details-marker,.tp-session>summary::-webkit-details-marker{display:none}
.tp-subject>summary:hover,.tp-session>summary:hover{background:#faf6f6}
.tp-subject>summary .fa-book{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:rgba(var(--primary-rgb),.08);color:var(--tp-primary)}
.tp-chevron{margin-left:auto;color:#8895a7;transition:transform .2s}
.tp-subject[open]>summary .tp-chevron,.tp-session[open]>summary .tp-chevron{transform:rotate(180deg)}
.tp-subject-body{padding:0 26px 20px}
.tp-subject-desc{margin:0 0 14px;color:#64748b;white-space:pre-wrap;line-height:1.6}
.tp-session{margin:10px 0;border:1px solid #dfe6ef;border-radius:13px;background:#fff;overflow:hidden}
.tp-session>summary{display:flex;align-items:center;gap:12px;padding:14px 17px;cursor:pointer;list-style:none;font-weight:700;color:#1f2b3d}
.tp-session-number{display:grid;place-items:center;min-width:29px;height:29px;padding:0 5px;border-radius:9px;background:rgba(var(--primary-rgb),.1);color:var(--tp-primary);font-size:12px}
.tp-item-list{padding:4px 17px 16px;border-top:1px solid #edf0f5;background:#fcfdff}
.tp-item{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:11px;padding:12px 14px;border:1px solid #e4e9f1;border-radius:11px;background:#fff}
.tp-item-info{min-width:0}
.tp-item-type{display:block;margin-bottom:3px;color:var(--tp-primary);font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.06em}
.tp-item-name{font-weight:700;overflow-wrap:anywhere}
.tp-item-desc{margin:5px 0 0;color:#64748b;font-size:12px;line-height:1.5;white-space:pre-wrap}
.tp-preview-btn{flex-shrink:0;display:inline-flex;align-items:center;gap:7px;padding:9px 13px;border:1px solid var(--tp-primary);border-radius:9px;background:var(--tp-primary);color:#fff;font-size:12px;font-weight:800;cursor:pointer;text-decoration:none}
.tp-preview-btn:hover{background:var(--tp-dark);color:#fff}
.tp-muted{padding:10px 2px;color:#94a3b8;font-size:13px}
.tp-exams{padding:5px 26px 23px;border-top:1px solid #e7ecf3}
.tp-exams h3{margin:20px 0 10px;font-size:16px;font-weight:800}
.tp-preview{position:fixed;inset:0;z-index:10000000;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(15,23,42,.7)}
.tp-preview.is-open{display:flex}
.tp-preview-dialog{display:flex;flex-direction:column;width:min(1100px,100%);height:min(850px,95vh);border-radius:18px;background:#fff;overflow:hidden;box-shadow:0 30px 90px rgba(0,0,0,.25)}
.tp-preview-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 20px;border-bottom:1px solid #e2e8f0}
.tp-preview-head strong{font-size:15px}
.tp-preview-head small{display:block;margin-top:3px;color:#64748b}
.tp-preview-close{border:0;border-radius:8px;background:#f1f5f9;color:#334155;width:34px;height:34px;font-size:19px;cursor:pointer}
.tp-preview iframe{display:block;flex:1;width:100%;border:0;background:#fff}
.tp-page .cpd-rules-item.open,.tp-page .cpd-faq-item.open{border-color:var(--tp-primary);box-shadow:0 4px 16px rgba(var(--primary-rgb),.08)}
.tp-page .cpd-rules-item.open .cpd-rules-header,.tp-page .cpd-faq-item.open .cpd-faq-header{background:rgba(var(--primary-rgb),.04)}
.tp-page .cpd-rules-arrow,.tp-page .cpd-faq-arrow{background:rgba(var(--primary-rgb),.09);color:var(--tp-primary)}
.tp-page .cpd-rules-item.open .cpd-rules-arrow,.tp-page .cpd-faq-item.open .cpd-faq-arrow{background:var(--tp-primary);color:#fff}
.tp-page .cpd-rules-preview-link{color:var(--tp-primary);background:rgba(var(--primary-rgb),.05);border-color:rgba(var(--primary-rgb),.18)}
.tp-page .cpd-rules-preview-link:hover{background:var(--tp-primary);border-color:var(--tp-primary);color:#fff}
.tp-page .cpd-faq-search:focus{border-color:var(--tp-primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.12)}
.tp-page .cpd-contact-btn-primary,.tp-page .cpd-contact-header-icon{background:linear-gradient(135deg,var(--tp-primary),var(--tp-dark));color:#fff}
.tp-page .cpd-contact-btn-primary:hover{background:var(--tp-dark);color:#fff;box-shadow:0 4px 12px rgba(var(--primary-rgb),.25)}
.tp-page .cpd-contact-btn-secondary{color:var(--tp-primary);border-color:rgba(var(--primary-rgb),.2)}
.tp-page .cpd-contact-btn-secondary:hover{background:var(--tp-primary);border-color:var(--tp-primary);color:#fff}
.tp-page .cpd-contact-header-card{background:rgba(var(--primary-rgb),.04);border-color:rgba(var(--primary-rgb),.15)}
.tp-page .cpd-contact-item:hover{background:rgba(var(--primary-rgb),.04);border-color:rgba(var(--primary-rgb),.2)}
@media(max-width:640px){.tp-page .cpd-contact-header-icon{background:linear-gradient(135deg,var(--tp-primary),var(--tp-dark))!important}}
@media(max-width:700px){.tp-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.tp-stat{padding:12px;gap:8px}.tp-stat-icon{flex-basis:38px;width:38px;height:38px}.tp-stat strong{font-size:21px}.tp-stat small{font-size:10px}.tp-subject>summary{padding:15px}.tp-subject-body,.tp-exams{padding-left:14px;padding-right:14px}.tp-item{align-items:flex-start;flex-direction:column}.tp-preview-btn{width:100%;justify-content:center}}
</style>

<div class="tp-page {{ $isKotoraTeacherProgram ? 'tp-page--kotora' : '' }}">
    <x-center.page-header :title="$program->ten" :thumbnail="$headerThumbnailUrl" :description="$headerDescription ?: null">
        <x-slot name="meta">
            @if($program->ma)<span class="center-page-header-chip"><i class="fa fa-code" aria-hidden="true"></i> {{ $program->ma }}</span>@endif
            @if($headerCreatedAt)<span class="center-page-header-chip"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $headerCreatedAt }}</span>@endif
            @if($program->tac_gia)<span class="center-page-header-chip"><i class="fa fa-user" aria-hidden="true"></i> {{ $program->tac_gia }}</span>@endif
            @if($programCurrentRevisionNumber)<span class="center-page-header-chip"><i class="fa fa-history" aria-hidden="true"></i> Phiên bản: v{{ $programCurrentRevisionNumber }}</span>@endif
        </x-slot>
        <x-slot name="actions">
            <a href="{{ route('center.gv.program') }}" class="center-page-header-btn"><i class="fa fa-arrow-left" aria-hidden="true"></i><span>Danh sách CT</span></a>
            <a href="{{ $headerLearnUrl }}" class="center-page-header-btn center-page-header-btn--primary"><i class="fa fa-play" aria-hidden="true"></i><span>Vào học</span></a>
        </x-slot>
    </x-center.page-header>

    <div class="tp-stats" aria-label="Thống kê chương trình">
        <div class="tp-stat"><span class="tp-stat-icon red"><i class="fa fa-book" aria-hidden="true"></i></span><span><strong>{{ $detailStats['subjects'] }}</strong><small>Môn học</small></span></div>
        <div class="tp-stat"><span class="tp-stat-icon green"><i class="fa fa-check-circle" aria-hidden="true"></i></span><span><strong>{{ $detailStats['outcomes'] }}</strong><small>Chuẩn ĐR</small></span></div>
        <div class="tp-stat"><span class="tp-stat-icon amber"><i class="fa fa-users" aria-hidden="true"></i></span><span><strong>{{ $detailStats['classes'] }}</strong><small>Lớp đang dạy</small></span></div>
        <div class="tp-stat"><span class="tp-stat-icon blue"><i class="fa fa-file-text-o" aria-hidden="true"></i></span><span><strong>{{ $detailStats['lectures'] }}</strong><small>Bài giảng</small></span></div>
        <div class="tp-stat"><span class="tp-stat-icon purple"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span><span><strong>{{ $detailStats['exercises'] }}</strong><small>BT / Bài thi</small></span></div>
        <div class="tp-stat"><span class="tp-stat-icon magenta"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span><span><strong>{{ $detailStats['students'] }}</strong><small>Học viên</small></span></div>
    </div>

    <div class="tp-tabs" role="tablist" aria-label="Nội dung chương trình">
        <button class="tp-tab" type="button" role="tab" id="tp-tab-overview" aria-controls="tp-panel-overview" aria-selected="true" data-program-tab="overview"><i class="fa fa-th-large" aria-hidden="true"></i> Tổng quan</button>
        <button class="tp-tab" type="button" role="tab" id="tp-tab-content" aria-controls="tp-panel-content" aria-selected="false" data-program-tab="content"><i class="fa fa-book" aria-hidden="true"></i> Thông tin chương trình</button>
        <button class="tp-tab" type="button" role="tab" id="tp-tab-rules" aria-controls="tp-panel-rules" aria-selected="false" data-program-tab="rules"><i class="fa fa-file-text-o" aria-hidden="true"></i> Quy định học tập</button>
        <button class="tp-tab" type="button" role="tab" id="tp-tab-faq" aria-controls="tp-panel-faq" aria-selected="false" data-program-tab="faq"><i class="fa fa-question-circle-o" aria-hidden="true"></i> Câu hỏi thường gặp</button>
        <button class="tp-tab" type="button" role="tab" id="tp-tab-contact" aria-controls="tp-panel-contact" aria-selected="false" data-program-tab="contact"><i class="fa fa-phone" aria-hidden="true"></i> Liên hệ</button>
        <button class="tp-tab" type="button" role="tab" id="tp-tab-version" aria-controls="tp-panel-version" aria-selected="false" data-program-tab="version"><i class="fa fa-history" aria-hidden="true"></i> Phiên bản</button>
    </div>

    <div class="tp-tab-panel tp-overview" id="tp-panel-overview" role="tabpanel" aria-labelledby="tp-tab-overview">
        @include($overviewPartial)
    </div>

    <div class="tp-tab-panel" id="tp-panel-content" role="tabpanel" aria-labelledby="tp-tab-content" hidden>
    <div class="tp-summary">
        <span class="tp-pill"><i class="fa fa-book" aria-hidden="true"></i> {{ $subjects->count() }} môn học</span>
        <span class="tp-pill"><i class="fa fa-graduation-cap" aria-hidden="true"></i> {{ $classes->count() }} lớp đang giảng dạy</span>
        @foreach($classes as $class)
            <span class="tp-pill">{{ $class->ten_lop }}</span>
        @endforeach
    </div>

    <section class="tp-panel" style="margin-bottom:20px">
        <div class="tp-panel-head"><h2>Thông tin chung</h2></div>
        <table class="tp-info-table"><tbody>
            <tr><td>Chứng chỉ</td><td>{{ $programInfo['certificate'] }}</td></tr>
            <tr><td>Thời gian bắt đầu - kết thúc</td><td>{{ $programInfo['time'] }}</td></tr>
            <tr><td>Loại chương trình</td><td>{{ $programInfo['type'] }}</td></tr>
            <tr><td>Danh mục</td><td>{{ $programInfo['category'] }}</td></tr>
            <tr><td>Thời lượng</td><td>{{ $programInfo['duration'] }}</td></tr>
            <tr><td>Số lượng học viên/lớp</td><td>{{ $programInfo['student_limit'] }}</td></tr>
            <tr><td>Học phí</td><td>{{ $programInfo['tuition'] }}</td></tr>
            <tr><td>Quy định chương trình</td><td>{{ $programInfo['rules'] }}</td></tr>
            <tr><td>Đội ngũ xây dựng</td><td>{{ $programInfo['team'] }}</td></tr>
            <tr><td>Phụ trách</td><td>{{ $programInfo['owner'] }}</td></tr>
        </tbody></table>
    </section>

    <section class="tp-panel" style="margin-bottom:20px">
        <div class="tp-panel-head"><h2>Chuẩn đầu ra ({{ $cdrs->count() }})</h2></div>
        @forelse($cdrs as $cdr)
            <div class="tp-item" style="margin:14px 24px"><div class="tp-item-info"><strong>{{ $cdr->ten_cdr }}</strong>@if($cdr->noidung)<p class="tp-item-desc">{{ $cdr->noidung }}</p>@endif</div></div>
        @empty
            <p class="tp-muted" style="padding:20px 28px">Chưa có chuẩn đầu ra.</p>
        @endforelse
    </section>

    <section class="tp-panel">
        <div class="tp-panel-head"><h2>Kế hoạch giảng dạy</h2><p>Chọn một môn học và buổi học để xem nội dung tương ứng.</p></div>
        @forelse($subjects as $subject)
            <details class="tp-subject" @if($loop->first) open @endif>
                <summary><i class="fa fa-book" aria-hidden="true"></i><span>{{ $subject['name'] }}</span><i class="fa fa-chevron-down tp-chevron" aria-hidden="true"></i></summary>
                <div class="tp-subject-body">
                    @if($subject['description'])<p class="tp-subject-desc">{{ $subject['description'] }}</p>@endif
                    @forelse($subject['sessions'] as $session)
                        <details class="tp-session" @if($loop->first && $loop->parent->first) open @endif>
                            <summary><span class="tp-session-number">{{ $session['number'] }}</span><span>{{ $session['title'] }}</span><i class="fa fa-chevron-down tp-chevron" aria-hidden="true"></i></summary>
                            <div class="tp-item-list">
                                @forelse($session['items'] as $item)
                                    <div class="tp-item">
                                        <div class="tp-item-info"><span class="tp-item-type">{{ $item['label'] }}</span><div class="tp-item-name">{{ $item['name'] }}</div>@if($item['description'])<p class="tp-item-desc">{{ $item['description'] }}</p>@endif</div>
                                        @if($item['preview_url'])<button type="button" class="tp-preview-btn" data-preview-url="{{ $item['preview_url'] }}" data-preview-title="{{ $item['name'] }}"><i class="fa fa-play" aria-hidden="true"></i> Làm thử</button>@endif
                                        @if($item['content_url'])<a class="tp-preview-btn" href="{{ $item['content_url'] }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" aria-hidden="true"></i> Mở nội dung</a>@endif
                                    </div>
                                @empty
                                    <p class="tp-muted">Buổi này chưa có nội dung.</p>
                                @endforelse
                            </div>
                        </details>
                    @empty
                        <p class="tp-muted">Môn học này chưa có kế hoạch từng buổi.</p>
                    @endforelse
                </div>
            </details>
        @empty
            <p class="tp-muted" style="padding:26px">Chương trình này chưa có kế hoạch giảng dạy.</p>
        @endforelse
        @if($standaloneExams->isNotEmpty())
            <div class="tp-exams"><h3>Bài thi của chương trình</h3>
                @foreach($standaloneExams as $exam)
                    <div class="tp-item"><div class="tp-item-info"><span class="tp-item-type">Bài thi</span><div class="tp-item-name">{{ $exam['name'] }}</div>@if($exam['description'])<p class="tp-item-desc">{{ $exam['description'] }}</p>@endif</div><button type="button" class="tp-preview-btn" data-preview-url="{{ $exam['preview_url'] }}" data-preview-title="{{ $exam['name'] }}"><i class="fa fa-play" aria-hidden="true"></i> Làm thử</button></div>
                @endforeach
            </div>
        @endif
    </section>
    </div>

    <div class="tp-tab-panel" id="tp-panel-rules" role="tabpanel" aria-labelledby="tp-tab-rules" hidden>@include($learningRulesPartial)</div>
    <div class="tp-tab-panel" id="tp-panel-faq" role="tabpanel" aria-labelledby="tp-tab-faq" hidden>@include($faqPartial)</div>
    <div class="tp-tab-panel" id="tp-panel-contact" role="tabpanel" aria-labelledby="tp-tab-contact" hidden>@include($contactPartial)</div>
    <div class="tp-tab-panel" id="tp-panel-version" role="tabpanel" aria-labelledby="tp-tab-version" hidden>
        <section class="tp-panel">
            <div class="tp-panel-head"><h2><i class="fa fa-history" aria-hidden="true"></i> Lịch sử phiên bản chương trình</h2><p>Các bản lưu của chương trình hiện tại.</p></div>
            <div class="tp-version-wrap">
                <table class="tp-version-table">
                    <thead><tr><th>Phiên bản</th><th>Tên chương trình lúc lưu</th><th>Ngày lưu</th><th>Người lưu</th></tr></thead>
                    <tbody>
                        @forelse($programRevisionRows as $revision)
                            <tr><td><strong>v{{ $revision['number'] }}</strong> @if($revision['isCurrent'])<span class="tp-version-current">· Đang sử dụng</span>@endif @if($revision['isLatest'])<span>· Mới nhất</span>@endif</td><td>{{ $revision['title'] }}</td><td>{{ $revision['savedAt'] }}</td><td>{{ $revision['savedBy'] }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="tp-muted">Chưa có phiên bản đã lưu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @if($programRevisionPagination->hasPages())
            {{ $programRevisionPagination->links() }}
        @endif
    </div>
</div>

<div class="tp-preview" id="teacherProgramPreview" role="dialog" aria-modal="true" aria-labelledby="teacherProgramPreviewTitle">
    <div class="tp-preview-dialog">
        <div class="tp-preview-head"><div><strong id="teacherProgramPreviewTitle">Làm thử bài tập</strong><small>Chế độ trải nghiệm, kết quả không được lưu.</small></div><button type="button" class="tp-preview-close" id="teacherProgramPreviewClose" aria-label="Đóng">&times;</button></div>
        <iframe id="teacherProgramPreviewFrame" title="Trải nghiệm bài tập"></iframe>
    </div>
</div>
<script>
(function () {
    const tabs = Array.from(document.querySelectorAll('[data-program-tab]'));
    function selectTab(name) {
        if (!tabs.some(function (tab) { return tab.dataset.programTab === name; })) name = 'overview';
        tabs.forEach(function (tab) {
            const active = tab.dataset.programTab === name;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            document.getElementById('tp-panel-' + tab.dataset.programTab).hidden = !active;
        });
    }
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            selectTab(tab.dataset.programTab);
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab.dataset.programTab);
            window.history.replaceState({}, '', url);
        });
    });
    selectTab(new URLSearchParams(window.location.search).get('tab') || 'overview');
    const modal = document.getElementById('teacherProgramPreview');
    const frame = document.getElementById('teacherProgramPreviewFrame');
    const title = document.getElementById('teacherProgramPreviewTitle');
    const closeButton = document.getElementById('teacherProgramPreviewClose');
    function closePreview() {
        modal.classList.remove('is-open');
        frame.removeAttribute('src');
        document.body.style.overflow = '';
    }
    document.querySelectorAll('[data-preview-url]').forEach(function (button) {
        button.addEventListener('click', function () {
            title.textContent = button.dataset.previewTitle || 'Làm thử bài tập';
            frame.src = button.dataset.previewUrl;
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            closeButton.focus();
        });
    });
    closeButton.addEventListener('click', closePreview);
    modal.addEventListener('click', function (event) { if (event.target === modal) closePreview(); });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && modal.classList.contains('is-open')) closePreview(); });
})();
</script>
@endsection
