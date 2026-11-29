@extends('trungtam.center_gv_master')
@section('page_title', $program->ten)
@section('content')
@php
    $learningHost = strtolower(request()->getHost());
    $isKotoraLearning = $learningHost === 'kotora.edu.vn'
        || str_ends_with($learningHost, '.kotora.edu.vn')
        || $learningHost === 'kotora.test'
        || (in_array($learningHost, ['127.0.0.1', 'localhost', '::1'], true) && request()->getPort() === 8001);
    $materialGroups = $subjects->map(function (array $subject): array {
        return [
            'name' => $subject['name'],
            'items' => collect($subject['materials'] ?? [])->concat(collect($subject['sessions'])
                ->flatMap(fn (array $session) => $session['items'])
                ->filter(fn (array $item) => in_array($item['type'], ['doc', 'flashcard', 'dialogue', 'vocabulary'], true)))
                ->unique(fn (array $item) => $item['preview_url'] ?: $item['name'])
                ->values(),
        ];
    })->filter(fn (array $group) => $group['items']->isNotEmpty())->values();
    $materialCount = $materialGroups->sum(fn (array $group) => $group['items']->count());
    $contentCount = $subjects->sum(fn (array $subject) => collect($subject['sessions'])->sum(fn (array $session) => count($session['items'])));
@endphp
<style>
.tpl-page{--tpl-primary:#1E3A8A;--tpl-dark:#172554;display:flex;height:calc(100vh - 92px);min-height:560px;background:#fff;border:1px solid #dfe6ef;border-radius:16px;overflow:hidden;box-shadow:0 6px 24px rgba(15,23,42,.05)}
.tpl-page--kotora{--tpl-primary:#0d1830;--tpl-dark:#071026}
.tpl-sidebar{display:flex;flex-direction:column;flex:0 0 30%;width:30%;min-width:0;border-right:1px solid #dfe6ef;background:#fff;transition:flex-basis .2s,width .2s}
.tpl-page.is-collapsed .tpl-sidebar{flex-basis:0;width:0;border-right:0;overflow:hidden}
.tpl-sidebar-head{padding:18px 20px;border-bottom:1px solid #e5eaf1}
.tpl-back{display:inline-flex;align-items:center;gap:7px;padding:8px 11px;border:1px solid #cbd5e1;border-radius:9px;color:#334155;font-size:12px;font-weight:800;text-decoration:none}
.tpl-back:hover{color:var(--tpl-primary);border-color:var(--tpl-primary);text-decoration:none}
.tpl-sidebar-head h2{margin:17px 0 5px;color:#17233b;font-size:18px;font-weight:800;line-height:1.35}
.tpl-sidebar-head p{margin:0;color:#94a3b8;font-size:12px}
.tpl-search-wrap{padding:14px 20px;border-bottom:1px solid #e5eaf1}
.tpl-search{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#17233b;font-size:13px}
.tpl-search:focus{outline:none;border-color:var(--tpl-primary);box-shadow:0 0 0 3px rgba(15,23,42,.08)}
.tpl-tabs{display:flex;gap:5px;padding:10px;border-bottom:1px solid #e5eaf1;background:#f8fafc}
.tpl-tab{flex:1;display:inline-flex;justify-content:center;align-items:center;gap:5px;padding:9px 5px;border:1px solid transparent;border-radius:9px;background:transparent;color:#64748b;font-size:11px;font-weight:800;cursor:pointer;white-space:nowrap}
.tpl-tab[aria-selected="true"]{border-color:rgba(15,23,42,.15);background:#fff;color:var(--tpl-primary)}
.tpl-tab-count{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 4px;border-radius:6px;background:#e2e8f0;color:#475569;font-size:10px}
.tpl-tab[aria-selected="true"] .tpl-tab-count{background:rgba(30, 58, 138,.12);color:var(--tpl-primary)}
.tpl-tab-panel{flex:1;min-height:0;overflow-y:auto}
.tpl-tab-panel[hidden]{display:none}
.tpl-subject{border-bottom:1px solid #e5eaf1}
.tpl-subject>summary{display:flex;align-items:center;gap:8px;padding:14px 16px;background:#f8fafc;color:#17233b;font-size:13px;font-weight:800;cursor:pointer;list-style:none}
.tpl-subject>summary::-webkit-details-marker,.tpl-session>summary::-webkit-details-marker{display:none}
.tpl-subject>summary i,.tpl-session>summary i{margin-left:auto;color:#94a3b8}
.tpl-session{border-top:1px solid #eef2f7}
.tpl-session>summary{display:flex;align-items:center;gap:8px;padding:12px 18px;color:#334155;font-size:12px;font-weight:700;cursor:pointer;list-style:none}
.tpl-session>summary:hover,.tpl-subject>summary:hover{background:#f1f5f9}
.tpl-item{display:flex;align-items:center;gap:9px;width:100%;padding:12px 18px 12px 28px;border:0;border-left:4px solid transparent;background:#fff;color:#475569;text-align:left;font-size:12px;cursor:pointer}
.tpl-item:hover{background:#f8fafc;color:var(--tpl-primary)}
.tpl-item.is-active{border-left-color:var(--tpl-primary);background:rgba(15,23,42,.055);color:var(--tpl-primary);font-weight:800}
.tpl-item[hidden]{display:none}
.tpl-item i{flex:0 0 16px;text-align:center}
.tpl-item span{min-width:0;overflow-wrap:anywhere}
.tpl-muted{padding:17px 20px;color:#94a3b8;font-size:12px}
.tpl-material-list{padding:10px}
.tpl-material-list .tpl-item{border:1px solid #e5eaf1;border-radius:9px;margin-bottom:8px;padding:11px}
.tpl-material-group{margin-bottom:9px;border:1px solid #e5eaf1;border-radius:10px;overflow:hidden}
.tpl-material-group>summary{display:flex;align-items:center;gap:9px;padding:12px;color:#17233b;font-size:12px;font-weight:800;cursor:pointer;list-style:none}
.tpl-material-group>summary::-webkit-details-marker{display:none}
.tpl-material-group>summary i:last-child{margin-left:auto;color:#94a3b8}
.tpl-material-group-items{padding:9px;background:#f8fafc;border-top:1px solid #e5eaf1}
.tpl-main{display:flex;flex:1;min-width:0;flex-direction:column;background:#fff}
.tpl-main-head{display:flex;align-items:center;gap:12px;min-height:58px;padding:10px 16px;background:linear-gradient(110deg,var(--tpl-dark),var(--tpl-primary));color:#fff}
.tpl-main-head strong{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:14px}
.tpl-control{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:7px 10px;border:1px solid rgba(255,255,255,.35);border-radius:8px;background:rgba(255,255,255,.12);color:#fff;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap}
.tpl-control:hover{background:rgba(255,255,255,.23)}
.tpl-stage{position:relative;display:flex;flex:1;min-height:0;align-items:center;justify-content:center;background:#334155}
.tpl-placeholder{text-align:center;color:#cbd5e1;padding:30px;max-width:500px}
.tpl-placeholder i{display:block;margin-bottom:15px;font-size:45px;color:#94a3b8}
.tpl-placeholder h3{color:#fff;font-size:18px}
.tpl-exam-intro{width:100%;height:100%;overflow:auto;padding:36px 24px;background:#f8fafc}
.tpl-exam-intro[hidden]{display:none}
.tpl-exam-card{max-width:840px;margin:0 auto;padding:34px;border:1px solid #e2e8f0;border-radius:14px;background:#fff;color:#17233b;text-align:center}
.tpl-exam-icon{display:inline-flex;align-items:center;justify-content:center;width:58px;height:58px;margin-bottom:16px;border-radius:14px;background:#fff1f2;color:#be123c;font-size:25px}
.tpl-exam-card h3{margin:0 0 12px;font-size:25px}
.tpl-exam-card p{color:#64748b;line-height:1.6}
.tpl-exam-meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1px;margin:24px 0;background:#e2e8f0;border:1px solid #e2e8f0;text-align:left}
.tpl-exam-meta div{padding:17px;background:#f8fafc}
.tpl-exam-meta span{display:block;margin-bottom:7px;color:#94a3b8;font-size:12px}
.tpl-exam-meta strong{color:#334155;font-size:15px}
.tpl-exam-start{padding:12px 34px;border:0;border-radius:9px;background:var(--tpl-primary);color:#fff;font-size:14px;font-weight:800;cursor:pointer}
.tpl-frame{display:block;width:100%;height:100%;border:0;background:#fff}
.tpl-frame[hidden],.tpl-placeholder[hidden]{display:none}
.tpl-media{display:block;width:100%;height:100%;background:#0f172a;object-fit:contain}
.tpl-media[hidden]{display:none}
.tpl-audio-wrap{display:flex;align-items:center;justify-content:center;width:100%;height:100%;padding:24px;background:#0f172a}
.tpl-audio-wrap[hidden]{display:none}
.tpl-audio-wrap audio{width:min(100%,720px)}
.tpl-pdf-reader{width:100%;height:100%;overflow:auto;background:#334155;padding:18px;box-sizing:border-box}
.tpl-pdf-reader[hidden]{display:none}
.tpl-pdf-status{position:sticky;top:-18px;z-index:1;margin:-18px -18px 18px;padding:9px 16px;background:#1e293b;color:#fff;font-size:12px;text-align:center}
.tpl-pdf-page{display:block;max-width:100%;height:auto;margin:0 auto 18px;background:#fff;box-shadow:0 2px 12px rgba(0,0,0,.24)}
.tpl-footer{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:11px 16px;border-top:1px solid #e5eaf1;background:#fff}
.tpl-nav{display:flex;gap:8px;margin-left:auto}
.tpl-nav button{padding:9px 13px;border:1px solid var(--tpl-primary);border-radius:9px;background:#fff;color:var(--tpl-primary);font-size:12px;font-weight:800;cursor:pointer}
.tpl-nav button:last-child{background:var(--tpl-primary);color:#fff}
.tpl-nav button:disabled{opacity:.45;cursor:default}
.tpl-main:fullscreen{width:100vw;height:100vh}
@media(max-width:900px){.tpl-sidebar{flex-basis:32%;width:32%}}
@media(max-width:700px){.tpl-page{height:calc(100vh - 80px)}.tpl-sidebar{flex-basis:44%;width:44%}.tpl-sidebar-head{padding:12px}.tpl-sidebar-head h2{font-size:14px}.tpl-search-wrap{padding:9px}.tpl-tabs{padding:5px;gap:2px}.tpl-tab{font-size:0}.tpl-tab i{font-size:14px}.tpl-main-head{gap:6px;padding:8px}.tpl-control{padding:7px;font-size:0}.tpl-control i{font-size:13px}.tpl-footer{padding:9px}.tpl-nav button{padding:7px;font-size:11px}}
</style>

<div class="tpl-page {{ $isKotoraLearning ? 'tpl-page--kotora' : '' }}" id="teacherProgramPlayer">
    <aside class="tpl-sidebar" id="teacherProgramSidebar">
        <div class="tpl-sidebar-head">
            <a class="tpl-back" href="{{ route('center.gv.program.detail', ['id' => $program->id]) }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Chi tiết chương trình</a>
            <h2>{{ $program->ten }}</h2>
            <p><i class="fa fa-user" aria-hidden="true"></i> {{ $program->tac_gia ?: 'Chưa cập nhật' }} &nbsp;·&nbsp; <i class="fa fa-calendar" aria-hidden="true"></i> {{ $sessionNumber }} buổi học</p>
        </div>
        <div class="tpl-search-wrap"><input class="tpl-search" id="teacherProgramSearch" type="search" placeholder="Tìm nội dung bài học..." aria-label="Tìm nội dung bài học"></div>
        <div class="tpl-tabs" role="tablist" aria-label="Nội dung học">
            <button class="tpl-tab" type="button" role="tab" aria-selected="true" data-player-tab="content"><i class="fa fa-file-text-o" aria-hidden="true"></i> Nội dung <span class="tpl-tab-count">{{ $contentCount }}</span></button>
            <button class="tpl-tab" type="button" role="tab" aria-selected="false" data-player-tab="materials"><i class="fa fa-book" aria-hidden="true"></i> Giáo trình <span class="tpl-tab-count">{{ $materialCount }}</span></button>
            <button class="tpl-tab" type="button" role="tab" aria-selected="false" data-player-tab="comments"><i class="fa fa-comment-o" aria-hidden="true"></i> Bình luận</button>
        </div>
        <div class="tpl-tab-panel" data-player-panel="content" id="tpl-content-list">
            @forelse($subjects as $subject)
                <details class="tpl-subject" @if($loop->first) open @endif>
                    <summary><span>{{ $subject['name'] }}</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                    @forelse($subject['sessions'] as $session)
                        <details class="tpl-session" @if($loop->first && $loop->parent->first) open @endif>
                            <summary><span>Buổi {{ $session['number'] }}: {{ $session['title'] }}</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                            @forelse($session['items'] as $item)
                                <button class="tpl-item" type="button" data-learning-item data-type="{{ $item['type'] }}" data-preview-url="{{ $item['preview_url'] }}" data-content-url="{{ $item['content_url'] }}" data-file-ext="{{ $item['file_ext'] }}" data-title="{{ $item['name'] }}" data-description="{{ $item['description'] }}" data-duration="{{ $item['exam_meta']['duration'] ?? 0 }}" data-attempts="{{ $item['exam_meta']['attempts'] ?? 0 }}" data-pass-score="{{ $item['exam_meta']['pass_score'] ?? 0 }}" data-questions="{{ $item['exam_meta']['questions'] ?? 0 }}"><i class="fa {{ $item['preview_url'] ? 'fa-file-text-o' : 'fa-file-o' }}" aria-hidden="true"></i><span>{{ $item['name'] }}</span></button>
                            @empty
                                <div class="tpl-muted">Buổi này chưa có nội dung.</div>
                            @endforelse
                        </details>
                    @empty
                        <div class="tpl-muted">Môn học này chưa có kế hoạch từng buổi.</div>
                    @endforelse
                </details>
            @empty
                <div class="tpl-muted">Chương trình này chưa có nội dung học.</div>
            @endforelse
            @if($standaloneExams->isNotEmpty())
                <details class="tpl-subject"><summary><span>Bài thi của chương trình</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                    @foreach($standaloneExams as $exam)
                        <button class="tpl-item" type="button" data-learning-item data-type="center_exam" data-preview-url="{{ $exam['preview_url'] }}" data-title="{{ $exam['name'] }}" data-description="{{ $exam['description'] }}" data-duration="{{ $exam['exam_meta']['duration'] }}" data-attempts="{{ $exam['exam_meta']['attempts'] }}" data-pass-score="{{ $exam['exam_meta']['pass_score'] }}" data-questions="{{ $exam['exam_meta']['questions'] }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i><span>{{ $exam['name'] }}</span></button>
                    @endforeach
                </details>
            @endif
        </div>
        <div class="tpl-tab-panel" data-player-panel="materials" hidden><div class="tpl-material-list">
            @forelse($materialGroups as $group)
                <details class="tpl-material-group"><summary><i class="fa fa-book" aria-hidden="true"></i><span>{{ $group['name'] }}</span><span class="tpl-tab-count">{{ $group['items']->count() }}</span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary><div class="tpl-material-group-items">
                    @foreach($group['items'] as $item)
                        <button class="tpl-item" type="button" data-material-item data-type="{{ $item['type'] }}" data-preview-url="{{ $item['preview_url'] }}" data-content-url="{{ $item['content_url'] }}" data-file-ext="{{ $item['file_ext'] }}" data-title="{{ $item['name'] }}" data-description="{{ $item['description'] }}"><i class="fa fa-file-text-o" aria-hidden="true"></i><span>{{ $item['name'] }}</span></button>
                    @endforeach
                </div></details>
            @empty
                <div class="tpl-muted">Chưa có tài liệu giáo trình.</div>
            @endforelse
        </div></div>
        <div class="tpl-tab-panel" data-player-panel="comments" hidden><div class="tpl-muted">Tính năng bình luận sẽ được bổ sung sau.</div></div>
    </aside>
    <main class="tpl-main" id="teacherProgramMain">
        <div class="tpl-main-head">
            <button class="tpl-control" type="button" id="teacherProgramToggle" aria-label="Thu gọn danh sách"><i class="fa fa-bars" aria-hidden="true"></i> Danh sách</button>
            <strong id="teacherProgramTitle">{{ $program->ten }}</strong>
            <button class="tpl-control" type="button" id="teacherProgramFullscreen" aria-label="Phóng to bài học"><i class="fa fa-expand" aria-hidden="true"></i> Phóng to</button>
        </div>
        <div class="tpl-stage">
            <div class="tpl-placeholder" id="teacherProgramPlaceholder"><i class="fa fa-play-circle-o" aria-hidden="true"></i><h3>{{ $program->ten }}</h3><p>Chọn nội dung từ danh sách bên trái để bắt đầu.</p></div>
            <div class="tpl-exam-intro" id="teacherProgramExamIntro" hidden><div class="tpl-exam-card"><span class="tpl-exam-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span><h3 id="teacherProgramExamName"></h3><p id="teacherProgramExamDescription"></p><div class="tpl-exam-meta"><div><span>Thời gian</span><strong id="teacherProgramExamDuration"></strong></div><div><span>Số lần tham dự tối đa</span><strong id="teacherProgramExamAttempts"></strong></div><div><span>Điểm đạt</span><strong id="teacherProgramExamPass"></strong></div><div><span>Số câu hỏi</span><strong id="teacherProgramExamQuestions"></strong></div></div><button class="tpl-exam-start" type="button" id="teacherProgramExamStart">Bắt đầu</button></div></div>
            <div class="tpl-pdf-reader" id="teacherProgramPdf" hidden><div class="tpl-pdf-status" id="teacherProgramPdfStatus">Đang tải tài liệu...</div><div id="teacherProgramPdfPages"></div></div>
            <video class="tpl-media" id="teacherProgramVideo" controls playsinline controlsList="nodownload" disablePictureInPicture hidden></video>
            <div class="tpl-audio-wrap" id="teacherProgramAudioWrap" hidden><audio id="teacherProgramAudio" controls controlsList="nodownload"></audio></div>
            <img class="tpl-media" id="teacherProgramImage" alt="" hidden>
            <iframe class="tpl-frame" id="teacherProgramFrame" title="Nội dung chương trình" hidden></iframe>
        </div>
        <div class="tpl-footer">
            <div class="tpl-nav"><button type="button" id="teacherProgramPrevious">← BÀI TRƯỚC</button><button type="button" id="teacherProgramNext">BÀI TIẾP →</button></div>
        </div>
    </main>
</div>

<script>
(function () {
    const player = document.getElementById('teacherProgramPlayer');
    const main = document.getElementById('teacherProgramMain');
    const items = Array.from(document.querySelectorAll('[data-learning-item]'));
    const frame = document.getElementById('teacherProgramFrame');
    const placeholder = document.getElementById('teacherProgramPlaceholder');
    const title = document.getElementById('teacherProgramTitle');
    const pdfReader = document.getElementById('teacherProgramPdf');
    const pdfStatus = document.getElementById('teacherProgramPdfStatus');
    const pdfPages = document.getElementById('teacherProgramPdfPages');
    const examIntro = document.getElementById('teacherProgramExamIntro');
    const examStart = document.getElementById('teacherProgramExamStart');
    const video = document.getElementById('teacherProgramVideo');
    const audioWrap = document.getElementById('teacherProgramAudioWrap');
    const audio = document.getElementById('teacherProgramAudio');
    const image = document.getElementById('teacherProgramImage');
    const previous = document.getElementById('teacherProgramPrevious');
    const next = document.getElementById('teacherProgramNext');
    let selectedIndex = -1;
    let pdfLoader;
    let renderVersion = 0;
    let pendingExamUrl = '';

    examStart.addEventListener('click', function () {
        if (!pendingExamUrl) return;
        examIntro.hidden = true;
        frame.hidden = false;
        frame.src = pendingExamUrl;
    });

    function videoEmbedUrl(url) {
        try {
            const parsed = new URL(url);
            const host = parsed.hostname.toLowerCase();
            let id = '';
            if (host === 'youtu.be' || host === 'www.youtu.be') id = parsed.pathname.split('/')[1] || '';
            else if (['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'].includes(host)) {
                id = parsed.searchParams.get('v') || parsed.pathname.match(/^\/(?:embed|shorts|live)\/([^/]+)/)?.[1] || '';
            }
            if (/^[a-zA-Z0-9_-]{11}$/.test(id)) return 'https://www.youtube-nocookie.com/embed/' + id + '?rel=0';
            if (host === 'vimeo.com' || host === 'www.vimeo.com' || host === 'player.vimeo.com') {
                const vimeoId = parsed.pathname.match(/(?:video\/)?(\d+)/)?.[1];
                if (vimeoId) return 'https://player.vimeo.com/video/' + vimeoId;
            }
        } catch (error) {}
        return '';
    }

    async function renderPdf(url, version) {
        pdfReader.hidden = false;
        pdfPages.replaceChildren();
        pdfStatus.textContent = 'Đang tải tài liệu...';

        try {
            pdfLoader ??= import(@js(asset('js/pdf.min.js'))).then(function (pdfjsLib) {
                pdfjsLib.GlobalWorkerOptions.workerSrc = @js(asset('js/pdf.worker.min.js'));
                return pdfjsLib;
            });
            const pdfjsLib = await pdfLoader;
            const response = await fetch(url, { credentials: 'same-origin' });
            if (!response.ok) throw new Error('Preview failed');
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('text/html')) {
                if (version !== renderVersion) return;
                pdfReader.hidden = true;
                frame.hidden = false;
                frame.src = url;
                return;
            }
            if (!contentType.includes('application/pdf')) throw new Error('Unsupported preview');
            const pdf = await pdfjsLib.getDocument({ data: await response.arrayBuffer() }).promise;

            for (let pageNo = 1; pageNo <= pdf.numPages; pageNo++) {
                if (version !== renderVersion) return;
                const page = await pdf.getPage(pageNo);
                const viewport = page.getViewport({ scale: 1.35 });
                const canvas = document.createElement('canvas');
                canvas.className = 'tpl-pdf-page';
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                pdfPages.appendChild(canvas);
                await page.render({ canvasContext: canvas.getContext('2d'), viewport: viewport }).promise;
                pdfStatus.textContent = pageNo + '/' + pdf.numPages + ' trang';
            }
        } catch (error) {
            if (version === renderVersion) pdfStatus.textContent = 'Không thể hiển thị tài liệu PDF.';
        }
    }

    frame.addEventListener('load', function () {
        try {
            const loadedUrl = new URL(frame.contentWindow.location.href);
            if (loadedUrl.pathname !== window.location.pathname) return;
            frame.removeAttribute('src');
            frame.hidden = true;
            placeholder.hidden = false;
            placeholder.querySelector('p').textContent = 'Nội dung này hiện chưa mở được trong trang học.';
        } catch (error) {}
    });

    function selectItem(item) {
        document.querySelectorAll('.tpl-item.is-active').forEach(function (active) { active.classList.remove('is-active'); });
        item.classList.add('is-active');
        selectedIndex = items.indexOf(item);
        title.textContent = item.dataset.title || 'Nội dung chương trình';
        const previewUrl = item.dataset.previewUrl || '';
        const contentUrl = item.dataset.contentUrl || '';
        const type = item.dataset.type || '';
        const documentExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'];
        const isDocument = documentExtensions.includes(item.dataset.fileExt) && !!previewUrl;
        const isExam = ['test', 'quiz', 'exam', 'center_exam'].includes(type) && !!previewUrl;
        const embedUrl = videoEmbedUrl(contentUrl);
        const isVideo = ['bg', 'video'].includes(type) && !!contentUrl && !embedUrl && !previewUrl;
        const isAudio = type === 'audio' && !!contentUrl && !previewUrl;
        const isImage = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'].includes(item.dataset.fileExt) && !!contentUrl;
        const frameUrl = isDocument || isExam || isVideo || isAudio || isImage ? '' : (previewUrl || embedUrl || contentUrl);
        renderVersion++;
        pendingExamUrl = isExam ? previewUrl : '';
        examIntro.hidden = !isExam;
        if (isExam) {
            document.getElementById('teacherProgramExamName').textContent = title.textContent;
            document.getElementById('teacherProgramExamDescription').textContent = item.dataset.description || 'Hãy đọc kỹ yêu cầu và đáp án trước khi làm bài.';
            document.getElementById('teacherProgramExamDuration').textContent = (item.dataset.duration || 0) + ' phút';
            document.getElementById('teacherProgramExamAttempts').textContent = Number(item.dataset.attempts) ? item.dataset.attempts : 'Không giới hạn';
            document.getElementById('teacherProgramExamPass').textContent = (item.dataset.passScore || 0) + '%';
            document.getElementById('teacherProgramExamQuestions').textContent = item.dataset.questions || 0;
        }
        pdfReader.hidden = !isDocument;
        pdfPages.replaceChildren();
        video.pause();
        video.removeAttribute('src');
        video.hidden = !isVideo;
        audio.pause();
        audio.removeAttribute('src');
        audioWrap.hidden = !isAudio;
        image.removeAttribute('src');
        image.hidden = !isImage;
        frame.hidden = !frameUrl;
        placeholder.hidden = isDocument || isExam || isVideo || isAudio || isImage || !!frameUrl;
        frame.removeAttribute('src');
        if (frameUrl) frame.src = frameUrl;
        if (isVideo) video.src = contentUrl;
        if (isAudio) audio.src = contentUrl;
        if (isImage) { image.src = contentUrl; image.alt = title.textContent; }
        if (isDocument) renderPdf(previewUrl, renderVersion);
        placeholder.querySelector('h3').textContent = title.textContent;
        placeholder.querySelector('p').textContent = item.dataset.description || 'Nội dung này chưa có bản xem trước.';
        previous.disabled = selectedIndex <= 0;
        next.disabled = selectedIndex < 0 || selectedIndex >= items.length - 1;
    }

    document.querySelectorAll('[data-learning-item], [data-material-item]').forEach(function (item) {
        item.addEventListener('click', function () { selectItem(item); });
    });
    previous.addEventListener('click', function () { if (selectedIndex > 0) selectItem(items[selectedIndex - 1]); });
    next.addEventListener('click', function () { if (selectedIndex >= 0 && selectedIndex < items.length - 1) selectItem(items[selectedIndex + 1]); });
    document.getElementById('teacherProgramToggle').addEventListener('click', function () { player.classList.toggle('is-collapsed'); });
    document.getElementById('teacherProgramFullscreen').addEventListener('click', function () {
        if (document.fullscreenElement) document.exitFullscreen(); else main.requestFullscreen();
    });
    document.querySelectorAll('[data-player-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('[data-player-tab]').forEach(function (button) { button.setAttribute('aria-selected', button === tab ? 'true' : 'false'); });
            document.querySelectorAll('[data-player-panel]').forEach(function (panel) { panel.hidden = panel.dataset.playerPanel !== tab.dataset.playerTab; });
        });
    });
    document.getElementById('teacherProgramSearch').addEventListener('input', function (event) {
        const query = event.target.value.trim().toLocaleLowerCase();
        items.forEach(function (item) {
            item.hidden = query !== '' && !item.dataset.title.toLocaleLowerCase().includes(query);
        });
        document.querySelectorAll('#tpl-content-list .tpl-subject, #tpl-content-list .tpl-session').forEach(function (group) {
            group.open = query !== '' ? !!group.querySelector('.tpl-item:not([hidden])') : group.open;
        });
    });
    previous.disabled = true;
    next.disabled = true;
    const firstItem = items.find(function (item) { return item.dataset.previewUrl || item.dataset.contentUrl; }) || items[0];
    if (firstItem) selectItem(firstItem);
})();
</script>
@endsection
