@extends('trungtam.center_sv_master')
@section('page_title', 'Trình phát bài học')
@section('content')
<style>
.pl-wrap{display:flex;gap:0;height:calc(100vh - 80px);margin:-15px}
.pl-main{flex:1;display:flex;flex-direction:column;background:var(--primary-dark,#172554)}
.pl-video{flex:1;display:flex;align-items:center;justify-content:center;position:relative;min-height:400px}
.pl-video iframe,.pl-video video,.pl-video audio{width:100%;height:100%;border:none}
.pl-video-placeholder{text-align:center;color:rgba(255,255,255,.4);padding:40px}
.pl-info{background:var(--primary-color,#1E3A8A);padding:12px 24px;color:#fff;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.pl-title{font-size:15px;font-weight:700;margin:0}
.pl-actions{display:flex;gap:6px;flex-wrap:wrap}
.pl-btn{padding:7px 14px;border-radius:8px;border:none;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:5px;text-decoration:none}
.pl-btn-done{background:#10b981;color:#fff}.pl-btn-done:hover{background:#059669}
.pl-btn-done.completed{background:#6b7280;cursor:default}
.pl-btn-next{background:var(--primary-light,#3B82F6);color:#fff}.pl-btn-next:hover{background:var(--primary-dark,#172554)}
.pl-btn-back{background:rgba(255,255,255,.1);color:#fff}.pl-btn-back:hover{background:rgba(255,255,255,.2)}
/* Speed Control */
.pl-speed{position:relative;display:inline-flex}
.pl-speed-btn{padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.06);color:#fff;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s;display:flex;align-items:center;gap:4px}
.pl-speed-btn:hover{background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.3)}
.pl-speed-menu{position:absolute;bottom:100%;left:50%;transform:translateX(-50%);margin-bottom:8px;background:#1e293b;border:1px solid #334155;border-radius:10px;padding:6px 0;min-width:100px;box-shadow:0 8px 24px rgba(0,0,0,.4);display:none;z-index:100}
.pl-speed-menu.open{display:block}
.pl-speed-opt{padding:7px 16px;font-size:12px;color:#cbd5e1;cursor:pointer;text-align:center;transition:all .15s;font-weight:500}
.pl-speed-opt:hover{background:#334155;color:#fff}
.pl-speed-opt.active{color:var(--primary-light,#3B82F6);font-weight:700}
/* Fullscreen */
.pl-wrap.fullscreen{position:fixed;inset:0;z-index:9999;height:100vh !important;margin:0 !important}
.pl-wrap.fullscreen .pl-sidebar{display:none}
.pl-fs-btn{padding:7px 12px;border-radius:8px;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.06);color:#fff;font-size:12px;cursor:pointer;transition:all .2s}
.pl-fs-btn:hover{background:rgba(255,255,255,.15)}
/* Sidebar */
.pl-sidebar{width:340px;background:#fff;border-left:1px solid #e2e8f0;display:flex;flex-direction:column;flex-shrink:0}
.pl-side-head{padding:14px 16px;border-bottom:1px solid #e2e8f0;font-weight:700;font-size:14px;color:#1e293b;display:flex;justify-content:space-between;align-items:center;flex-shrink:0}
.pl-side-search{padding:10px 16px;border-bottom:1px solid #e2e8f0;flex-shrink:0}
.pl-side-search input{width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;outline:none;font-family:inherit;transition:border .2s}
.pl-side-search input:focus{border-color:#818cf8}
.pl-side-list{overflow-y:auto;flex:1}
.pl-lesson{padding:10px 16px;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:10px;font-size:13px;cursor:pointer;transition:background .1s;text-decoration:none;color:inherit}
.pl-lesson:hover{background:#f8fafc;text-decoration:none;color:inherit}
.pl-lesson.current{background:rgba(var(--primary-rgb,30, 58, 138),.08);border-left:3px solid var(--primary-color,#1E3A8A)}
.pl-lesson.hidden{display:none}
.pl-lesson-check{font-size:14px}
.pl-done{color:#10b981}.pl-pending{color:#d1d5db}
.pl-lesson-icon{width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff;flex-shrink:0}
.pl-lesson-title{flex:1;font-weight:500;color:#334155}
.pl-lesson-dur{font-size:10px;color:#94a3b8;flex-shrink:0}
/* Keyboard hint */
.pl-keys{position:absolute;bottom:12px;left:12px;display:flex;gap:6px;opacity:0;transition:opacity .3s;z-index:10}
.pl-video:hover .pl-keys{opacity:1}
.pl-key{padding:2px 8px;background:rgba(0,0,0,.5);border:1px solid rgba(255,255,255,.2);border-radius:4px;font-size:9px;color:rgba(255,255,255,.6);font-family:monospace;font-weight:700}
/* Progress bar at top */
.pl-progress-top{height:3px;background:rgba(255,255,255,.1);flex-shrink:0}
.pl-progress-top-fill{height:100%;background:linear-gradient(90deg,#6366f1,#8b5cf6);transition:width .3s}

/* ═══ Dynamic Watermark ═══ */
.pl-watermark{
    position:absolute;
    z-index:2147483647; /* MAX Z-INDEX */
    color:#fff;
    background:rgba(0,0,0,0.5); /* Black background for contrast */
    border-radius:4px;
    font-size:16px; /* Larger font */
    font-weight:900;
    pointer-events:none;
    white-space:nowrap;
    padding:6px 12px;
    transition:all 1s ease-in-out;
    box-shadow: 0 0 10px rgba(0,0,0,0.8);
    border: 1px solid rgba(255,255,255,0.2);
}
</style>

<div class="pl-wrap" id="playerWrap">
{{-- Top progress --}}
<div style="display:flex;flex-direction:column;flex:1">
<div class="pl-progress-top">
    <div class="pl-progress-top-fill" style="width:{{ ($completedCount ?? 0) > 0 && count($playlist) > 0 ? round($completedCount/count($playlist)*100) : 0 }}%"></div>
</div>

{{-- Main player --}}
<div class="pl-main">
    <div class="pl-video" id="videoContainer">
        @php
            $rawVideoUrl = trim((string)($lesson->url ?: $lesson->file_path));
            $isYoutube = str_contains($rawVideoUrl, 'youtube.com') || str_contains($rawVideoUrl, 'youtu.be');
            $isGoogleDrive = str_contains($rawVideoUrl, 'drive.google.com') || ($lesson->storage_type ?? '') === 'google_drive';
            $isR2Protected = ($lesson->storage_type ?? 'public') === 'r2_protected';
            $resolvedDirectUrl = $rawVideoUrl;
            if (!$isYoutube && !$isGoogleDrive && !$isR2Protected && $rawVideoUrl) {
                if (!str_starts_with($rawVideoUrl, 'http://') && !str_starts_with($rawVideoUrl, 'https://')) {
                    $resolvedDirectUrl = str_starts_with($rawVideoUrl, '/') ? $rawVideoUrl : '/storage/' . ltrim($rawVideoUrl, '/');
                }
            }
            $isDirectHls = !$isYoutube && !$isGoogleDrive && !$isR2Protected && str_contains(strtolower($resolvedDirectUrl), '.m3u8');
        @endphp

        @if($lesson->loai == 'video' || ($lesson->loai == 'audio' && $isYoutube))
            @if($isYoutube)
                @php
                    preg_match('/(?:v=|youtu\.be\/|embed\/)([a-zA-Z0-9_-]{11})/', $rawVideoUrl, $m);
                    $ytId = $m[1] ?? '';
                @endphp
                @if($ytId)
                    <iframe id="ytPlayer" src="https://www.youtube.com/embed/{{ $ytId }}?autoplay=1&rel=0&enablejsapi=1" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                @else
                    <div class="pl-video-placeholder"><i class="fa fa-exclamation-triangle" style="font-size:36px;display:block;margin-bottom:8px"></i>Không phân tích được link YouTube</div>
                @endif
            @elseif($isGoogleDrive && preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $rawVideoUrl, $gdm))
                <iframe src="https://drive.google.com/file/d/{{ $gdm[1] }}/preview" allow="autoplay" allowfullscreen style="width:100%;height:100%;border:none"></iframe>
            @elseif($isR2Protected)
                {{-- Protected video (R2): load via server proxy + Blob URL or HLS --}}
                <video controls autoplay id="htmlVideo" preload="metadata"
                       controlsList="nodownload noremoteplayback"
                       disablePictureInPicture
                       oncontextmenu="return false"
                       style="max-height:100%;max-width:100%;outline:none">
                    <p style="color:rgba(255,255,255,.5);padding:20px">Đang tải video...</p>
                </video>
            @elseif($isDirectHls)
                <video controls autoplay id="htmlVideo" playsinline style="max-height:100%;max-width:100%;outline:none">
                    <p style="color:rgba(255,255,255,.5);padding:20px">Đang tải video HLS...</p>
                </video>
            @elseif($resolvedDirectUrl)
                <video controls autoplay id="htmlVideo" playsinline src="{{ $resolvedDirectUrl }}" style="max-height:100%;max-width:100%;outline:none">
                    <source src="{{ $resolvedDirectUrl }}" type="{{ str_ends_with(strtolower(parse_url($resolvedDirectUrl, PHP_URL_PATH) ?? ''), '.webm') ? 'video/webm' : 'video/mp4' }}">
                    Trình duyệt không hỗ trợ định dạng video này.
                </video>
            @else
                <div class="pl-video-placeholder"><i class="fa fa-play-circle" style="font-size:64px;display:block;margin-bottom:16px"></i>Chưa có nội dung video</div>
            @endif
        @elseif($lesson->loai == 'audio')
            @php
                $audioUrl = $rawVideoUrl;
                if ($audioUrl && !str_starts_with($audioUrl, 'http://') && !str_starts_with($audioUrl, 'https://')) {
                    $audioUrl = str_starts_with($audioUrl, '/') ? $audioUrl : '/storage/' . ltrim($audioUrl, '/');
                }
            @endphp
            <div style="padding:40px;text-align:center;width:100%">
                <div style="color:rgba(255,255,255,.3);font-size:80px;margin-bottom:16px"><i class="fa fa-headphones"></i></div>
                @if($audioUrl)
                    <audio controls autoplay id="htmlAudio" style="width:80%;max-width:600px"><source src="{{ $audioUrl }}">Không hỗ trợ âm thanh.</audio>
                @else
                    <div class="pl-video-placeholder">Chưa có nội dung âm thanh</div>
                @endif
            </div>
        @elseif($lesson->loai == 'scorm')
            @php
                $scormUrl = $rawVideoUrl;
                if ($scormUrl && !str_starts_with($scormUrl, 'http://') && !str_starts_with($scormUrl, 'https://')) {
                    $scormUrl = str_starts_with($scormUrl, '/') ? $scormUrl : '/storage/' . ltrim($scormUrl, '/');
                }
            @endphp
            @if($scormUrl)
                <div style="position:relative;width:100%;height:100%;min-height:540px;background:#0f172a">
                    <iframe id="scormFrame" src="{{ $scormUrl }}" style="width:100%;height:100%;min-height:540px;border:none" allowfullscreen></iframe>
                    <div id="scormFallbackNotice" style="display:none;position:absolute;inset:0;background:#0f172a;color:#fff;flex-direction:column;align-items:center;justify-content:center;padding:32px;text-align:center;z-index:5">
                        <i class="fa fa-exclamation-triangle" style="font-size:48px;color:#f59e0b;margin-bottom:16px"></i>
                        <h4 style="color:#fff;margin:0 0 8px;font-size:18px;font-weight:700">Gói bài giảng SCORM chưa sẵn sàng</h4>
                        <p style="color:#94a3b8;font-size:13px;max-width:460px;margin:0 0 20px;line-height:1.5">Tệp nội dung bài giảng tương tác này hiện không tìm thấy trên máy chủ lưu trữ (404 Not Found). Vui lòng liên hệ giảng viên hoặc ban quản lý đào tạo.</p>
                        @if($nextLesson)
                            <a href="{{ $hvBase }}/hoc-tap/{{ $nextLesson->id }}" class="pl-btn pl-btn-next" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;background:var(--primary-color, #1E3A8A);color:#fff;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600">
                                <span>Chuyển sang bài tiếp theo</span> <i class="fa fa-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <script>
                    (function(){
                        try {
                            fetch('{{ $scormUrl }}')
                                .then(function(r) {
                                    if (r.status === 404) {
                                        var notice = document.getElementById('scormFallbackNotice');
                                        var frame = document.getElementById('scormFrame');
                                        if (notice) notice.style.display = 'flex';
                                        if (frame) frame.style.display = 'none';
                                    }
                                })
                                .catch(function() {});
                        } catch(e) {}
                    })();
                </script>
            @else
                <div class="pl-video-placeholder"><i class="fa fa-file-archive-o" style="font-size:64px;display:block;margin-bottom:16px"></i>Chưa có gói SCORM</div>
            @endif
        @elseif($lesson->loai == 'file' && str_contains($rawVideoUrl, '.pdf'))
            <iframe src="{{ $resolvedDirectUrl }}" style="width:100%;height:100%;min-height:500px;border:none"></iframe>
        @else
            <div class="pl-video-placeholder">
                <i class="fa fa-file-code-o" style="font-size:64px;display:block;margin-bottom:16px"></i>
                <p style="font-size:14px">Nội dung: {{ $lesson->loai }}</p>
                @if($resolvedDirectUrl)<a href="{{ $resolvedDirectUrl }}" target="_blank" style="color:#818cf8">Mở nội dung →</a>@endif
            </div>
        @endif

        {{-- Keyboard hints --}}
        <div class="pl-keys">
            <span class="pl-key">Space</span>
            <span class="pl-key">←→</span>
            <span class="pl-key">J/L</span>
        </div>

        {{-- Dynamic Watermark --}}
        <div id="playerWatermark" class="pl-watermark">
            {{ session('masv') ?? session('emailtrungtam') ?? 'V-Study Protected' }}
        </div>
    </div>

    {{-- Info bar --}}
    <div class="pl-info">
        <div style="flex:1;min-width:0">
            <h3 class="pl-title">{{ $lesson->tieu_de ?? $lesson->ten ?? 'Bài giảng' }}</h3>
            <div style="font-size:11px;color:#94a3b8;margin-top:3px">{{ $lesson->ten_monhoc ?? '' }} · {{ strtoupper($lesson->loai) }} · {{ $completedCount ?? 0 }}/{{ count($playlist) }} bài</div>
        </div>
        <div class="pl-actions">
            <a href="{{ $hvBase }}/hoc-tap" class="pl-btn pl-btn-back"><i class="fa fa-arrow-left"></i> <span class="hide-sm">Quay lại</span></a>

            {{-- Speed control --}}
            <div class="pl-speed">
                <button class="pl-speed-btn" id="speedBtn" onclick="toggleSpeedMenu()">
                    <i class="fa fa-tachometer"></i> <span id="speedLabel">1x</span>
                </button>
                <div class="pl-speed-menu" id="speedMenu">
                    @foreach([0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] as $speed)
                    <div class="pl-speed-opt {{ $speed == 1 ? 'active' : '' }}" data-speed="{{ $speed }}" onclick="setSpeed({{ $speed }})">{{ $speed }}x</div>
                    @endforeach
                </div>
            </div>

            {{-- Quality control --}}
            <div class="pl-speed" id="qualityControl" style="display:none">
                <button class="pl-speed-btn" id="qualityBtn" onclick="toggleQualityMenu()">
                    <i class="fa fa-cog"></i> <span id="qualityLabel">Auto</span>
                </button>
                <div class="pl-speed-menu" id="qualityMenu">
                    <!-- populated by js -->
                </div>
            </div>

            {{-- Fullscreen --}}
            <button class="pl-fs-btn" onclick="toggleFullscreen()" title="Fullscreen (F)"><i class="fa fa-expand"></i></button>

            @if(!$isCompleted)
            <button class="pl-btn pl-btn-done" onclick="markComplete()"><i class="fa fa-check"></i> <span class="hide-sm">Hoàn thành</span></button>
            @else
            <span class="pl-btn pl-btn-done completed"><i class="fa fa-check-circle"></i> <span class="hide-sm">Đã xong</span></span>
            @endif

            @if($nextLesson)
            <a href="{{ $hvBase }}/hoc-tap/{{ $nextLesson->id }}" class="pl-btn pl-btn-next">Tiếp <i class="fa fa-arrow-right"></i></a>
            @endif
        </div>
    </div>
</div>
</div>

{{-- Sidebar playlist --}}
<div class="pl-sidebar" id="sidebarPanel">
    <div class="pl-side-head">
        <span>📋 Danh sách bài</span>
        <span style="font-weight:400;color:#94a3b8;font-size:12px">{{ $completedCount }}/{{ count($playlist) }}</span>
    </div>
    <div class="pl-side-search">
        <input type="text" id="lessonSearch" placeholder="🔍 Tìm bài giảng..." oninput="filterLessons(this.value)">
    </div>
    <div class="pl-side-list">
    @foreach($playlist as $pl)
    <a href="{{ $hvBase }}/hoc-tap/{{ $pl->id }}" class="pl-lesson {{ $pl->id == $lesson->id ? 'current' : '' }}" data-title="{{ strtolower($pl->tieu_de ?? $pl->ten ?? '') }}">
        <span class="pl-lesson-check {{ in_array($pl->id, $completedIds) ? 'pl-done' : 'pl-pending' }}">
            <i class="fa fa-{{ in_array($pl->id, $completedIds) ? 'check-circle' : 'circle-o' }}"></i>
        </span>
        <span class="pl-lesson-icon" style="background:{{ $pl->loai=='video'?'#6366f1':($pl->loai=='audio'?'#ec4899':'#f59e0b') }}">
            <i class="fa fa-{{ $pl->loai=='video'?'play':($pl->loai=='audio'?'headphones':'file-text-o') }}"></i>
        </span>
        <span class="pl-lesson-title">{{ Illuminate\Support\Str::limit($pl->tieu_de ?? $pl->ten ?? 'Bài #'.$pl->id, 35) }}</span>
        @if($pl->duration_minutes ?? 0)
        <span class="pl-lesson-dur">{{ $pl->duration_minutes }}'</span>
        @endif
    </a>
    @endforeach
    </div>
</div>
</div>

<script src="{{ asset('vendor/hls.js/hls.min.js') }}"></script>
<script>
if (typeof Hls === 'undefined') {
    var hlsScript = document.createElement('script');
    hlsScript.src = 'https://cdn.jsdelivr.net/npm/hls.js@latest';
    document.head.appendChild(hlsScript);
}
</script>
<script>
// ─── Quality Control ───
function toggleQualityMenu(){ document.getElementById('qualityMenu').classList.toggle('open'); }
document.addEventListener('click', e => {
    if(!e.target.closest('#qualityControl')) {
        const qm = document.getElementById('qualityMenu');
        if(qm) qm.classList.remove('open');
    }
});

// ─── Speed Control ───
let currentSpeed = parseFloat(localStorage.getItem('pl_speed') || '1');
function toggleSpeedMenu(){ document.getElementById('speedMenu').classList.toggle('open'); }
function setSpeed(s){
    currentSpeed = s;
    localStorage.setItem('pl_speed', s);
    document.getElementById('speedLabel').textContent = s + 'x';
    document.querySelectorAll('.pl-speed-opt').forEach(el => {
        el.classList.toggle('active', parseFloat(el.dataset.speed) === s);
    });
    const v = document.getElementById('htmlVideo') || document.getElementById('htmlAudio');
    if(v) v.playbackRate = s;
    toggleSpeedMenu();
}
// Apply saved speed on load
(function(){
    if(currentSpeed !== 1){
        document.getElementById('speedLabel').textContent = currentSpeed + 'x';
        document.querySelectorAll('.pl-speed-opt').forEach(el => {
            el.classList.toggle('active', parseFloat(el.dataset.speed) === currentSpeed);
        });
    }
    const v = document.getElementById('htmlVideo') || document.getElementById('htmlAudio');
    if(v){ v.onloadeddata = () => { v.playbackRate = currentSpeed; }; }
})();
// Close speed menu on outside click
document.addEventListener('click', e => {
    if(!e.target.closest('.pl-speed')) document.getElementById('speedMenu').classList.remove('open');
});

// ─── Fullscreen ───
function toggleFullscreen(){
    document.getElementById('playerWrap').classList.toggle('fullscreen');
}

// ─── Keyboard Shortcuts ───
document.addEventListener('keydown', function(e){
    if(e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
    const v = document.getElementById('htmlVideo') || document.getElementById('htmlAudio');
    switch(e.key){
        case ' ':case 'k': e.preventDefault(); if(v){ v.paused ? v.play() : v.pause(); } break;
        case 'ArrowLeft': e.preventDefault(); if(v) v.currentTime = Math.max(0, v.currentTime - 5); break;
        case 'ArrowRight': e.preventDefault(); if(v) v.currentTime = Math.min(v.duration, v.currentTime + 5); break;
        case 'j': case 'J': e.preventDefault(); if(v) v.currentTime = Math.max(0, v.currentTime - 10); break;
        case 'l': case 'L': e.preventDefault(); if(v) v.currentTime = Math.min(v.duration, v.currentTime + 10); break;
        case 'f': case 'F': e.preventDefault(); toggleFullscreen(); break;
        case 'Escape': document.getElementById('playerWrap').classList.remove('fullscreen'); break;
        case 'm': case 'M': e.preventDefault(); if(v) v.muted = !v.muted; break;
    }
});

// ─── Mark Complete ───
let markCompleteCalled = false;
function markComplete(){
    if(markCompleteCalled) return;
    markCompleteCalled = true;
    fetch('{{ $hvBase }}/hoc-tap/progress', {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body:JSON.stringify({baigiang_id:{{ $lesson->id }}})
    }).then(r=>r.json()).then(d=>{
        if(d.ok){
            const btn = document.querySelector('.pl-btn-done');
            if(btn){
                btn.className = 'pl-btn pl-btn-done completed';
                btn.onclick = null;
                btn.innerHTML = '<i class="fa fa-check-circle"></i> <span class="hide-sm">Đã xong</span>';
            }
            const currentItem = document.querySelector('.pl-lesson.current .pl-lesson-check');
            if(currentItem){
                currentItem.className = 'pl-lesson-check pl-done';
                currentItem.innerHTML = '<i class="fa fa-check-circle"></i>';
            }
        }
    }).catch(()=>{ markCompleteCalled = false; });
}

// ─── Auto-complete when 80% watched ───
const vid = document.getElementById('htmlVideo');
if(vid){
    vid.addEventListener('timeupdate', function(){
        if(this.currentTime / this.duration > 0.8 && !{{ $isCompleted ? 'true' : 'false' }}){
            markComplete();
        }
    });
    // Resume from saved position
    const savedTime = localStorage.getItem('pl_pos_{{ $lesson->id }}');
    if(savedTime){
        vid.addEventListener('loadeddata', function(){ this.currentTime = parseFloat(savedTime); }, {once:true});
    }
    // Save position every 5 seconds
    setInterval(()=>{
        if(vid.currentTime > 0) localStorage.setItem('pl_pos_{{ $lesson->id }}', vid.currentTime);
    }, 5000);
    // Stay on current page when video ends; mark complete silently
    vid.addEventListener('ended', function(){
        if(!{{ $isCompleted ? 'true' : 'false' }}){
            markComplete();
        }
    });
}

// ─── Filter Lessons ───
function filterLessons(q){
    q = q.toLowerCase();
    document.querySelectorAll('.pl-lesson').forEach(el => {
        const title = el.dataset.title || '';
        el.classList.toggle('hidden', q.length > 0 && !title.includes(q));
    });
}


// ─── Protected Video: HLS Streaming + Legacy Fallback ───
@if(in_array($lesson->storage_type ?? 'public', ['r2_protected', 'google_drive']))
(function(){
    const video = document.getElementById('htmlVideo');
    if (!video) return;

    let currentBlobUrl = null;
    let hlsInstance = null;
    const STREAM_BASE = '{{ $hvBase }}/api/center/video-stream/{{ $lesson->id }}';
    const TOKEN_URL = '{{ $hvBase }}/api/center/video-token/{{ $lesson->id }}';
    const HLS_INFO_URL = '{{ $hvBase }}/api/center/hls-info/{{ $lesson->id }}';
    const HLS_KEY_URL = '{{ $hvBase }}/api/center/hls-key/{{ $lesson->id }}';
    const BLOB_SIZE_LIMIT = 100 * 1024 * 1024; // 100MB

    // Show loading state
    const loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'videoLoadingOverlay';
    loadingOverlay.style.cssText = 'position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,0.95);z-index:10;flex-direction:column;gap:12px;cursor:pointer;';
    loadingOverlay.innerHTML = '<div style="width:40px;height:40px;border:3px solid rgba(255,255,255,0.1);border-top-color:#818cf8;border-radius:50%;animation:spin 0.8s linear infinite"></div><div style="color:rgba(255,255,255,0.6);font-size:13px" id="videoLoadingText">Đang tải video bảo mật...</div>';
    loadingOverlay.addEventListener('click', function() {
        this.remove();
        video.play().catch(()=>{});
    });
    if(!document.getElementById('spinStyle')) {
        const style = document.createElement('style');
        style.id = 'spinStyle';
        style.textContent = '@keyframes spin{to{transform:rotate(360deg)}}';
        document.head.appendChild(style);
    }
    video.parentElement.appendChild(loadingOverlay);
    video.addEventListener('error', function() {
        const loadingText = document.getElementById('videoLoadingText');
        if (loadingText) {
            loadingText.textContent = 'Không thể phát video này. Vui lòng tải lại trang hoặc liên hệ hỗ trợ.';
        }
    });

    function populateQualityMenu(hls, levels) {
        const qc = document.getElementById('qualityControl');
        const qm = document.getElementById('qualityMenu');
        if(!qc || !qm) return;
        
        qc.style.display = 'inline-flex';
        let html = `<div class="pl-speed-opt active" data-level="-1" onclick="setQuality(-1)">Auto</div>`;
        levels.forEach((lvl, i) => {
            html += `<div class="pl-speed-opt" data-level="${i}" onclick="setQuality(${i})">${lvl.height}p</div>`;
        });
        qm.innerHTML = html;

        window.setQuality = function(levelIndex) {
            hls.currentLevel = levelIndex;
            document.querySelectorAll('#qualityMenu .pl-speed-opt').forEach(el => {
                el.classList.toggle('active', parseInt(el.dataset.level) === levelIndex);
            });
            const label = levelIndex === -1 ? 'Auto' : levels[levelIndex].height + 'p';
            document.getElementById('qualityLabel').textContent = label;
            toggleQualityMenu();
        };
    }

    async function loadProtectedVideo() {
        try {
            // Check HLS Info first
            const hlsRes = await fetch(HLS_INFO_URL, {
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const hlsData = await hlsRes.json();

            if (!hlsRes.ok || hlsData.error) {
                throw new Error(hlsData.error || 'Unable to load video stream.');
            }
            const savedTime = parseFloat(localStorage.getItem('pl_pos_{{ $lesson->id }}') || '0');

            if (hlsData.hls_available) {
                const loadingText = document.getElementById('videoLoadingText');
                if (loadingText) loadingText.textContent = 'Đang tải stream chất lượng cao...';

                // Setup HLS.js custom loader for AES key with short-lived token
                class CustomLoader extends Hls.DefaultConfig.loader {
                    constructor(config) { super(config); }
                    load(context, config, callbacks) {
                        if (context.keyInfo || (context.url && context.url.indexOf('/hls-key/') !== -1)) {
                            if (context.url.indexOf('token=') === -1) {
                                const sep = context.url.indexOf('?') === -1 ? '?' : '&';
                                context.url = context.url + sep + 'token=' + encodeURIComponent(hlsData.hls_key_token);
                            }
                        }
                        super.load(context, config, callbacks);
                    }
                }

                if (Hls.isSupported()) {
                    let fallbackTimer = setTimeout(function() {
                        const overlay = document.getElementById('videoLoadingOverlay');
                        if (overlay && hlsInstance && video.paused && video.currentTime === 0) {
                            console.warn('HLS stream buffering timeout, attempting fallback stream...');
                            try { hlsInstance.destroy(); } catch(e) {}
                            loadLegacyFallback(hlsData.fallback_stream_url);
                        }
                    }, 25000);

                    hlsInstance = new Hls({
                        loader: CustomLoader,
                        xhrSetup: function(xhr, url) {
                            xhr.withCredentials = true;
                        }
                    });
                    hlsInstance.loadSource(hlsData.hls_url);
                    hlsInstance.attachMedia(video);

                    const removeOverlay = function() {
                        clearTimeout(fallbackTimer);
                        const overlay = document.getElementById('videoLoadingOverlay');
                        if (overlay) overlay.remove();
                    };

                    video.addEventListener('canplay', removeOverlay, { once: true });
                    video.addEventListener('playing', removeOverlay, { once: true });
                    video.addEventListener('loadeddata', removeOverlay, { once: true });

                    hlsInstance.on(Hls.Events.MANIFEST_PARSED, function (event, data) {
                        if(data.levels && data.levels.length > 0) {
                            populateQualityMenu(hlsInstance, data.levels);
                        }
                        if (savedTime > 0) video.currentTime = savedTime;
                        video.playbackRate = currentSpeed;
                        removeOverlay();
                        video.play().catch(()=>{});
                    });
                    hlsInstance.on(Hls.Events.ERROR, function (event, data) {
                        if (data.fatal) {
                            clearTimeout(fallbackTimer);
                            switch (data.type) {
                                case Hls.ErrorTypes.NETWORK_ERROR:
                                    hlsInstance.startLoad();
                                    break;
                                case Hls.ErrorTypes.MEDIA_ERROR:
                                    hlsInstance.recoverMediaError();
                                    break;
                                default:
                                    hlsInstance.destroy();
                                    loadLegacyFallback(hlsData.fallback_stream_url);
                                    break;
                            }
                        }
                    });
                } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                    // Safari native HLS
                    video.src = hlsData.hls_url;
                    video.addEventListener('loadedmetadata', function() {
                        if (savedTime > 0) video.currentTime = savedTime;
                        video.playbackRate = currentSpeed;
                        const overlay = document.getElementById('videoLoadingOverlay');
                        if (overlay) overlay.remove();
                        video.play().catch(()=>{});
                    });
                } else {
                    loadLegacyFallback(hlsData.fallback_stream_url);
                }
            } else {
                loadLegacyFallback(hlsData.fallback_stream_url);
            }

        } catch (err) {
            console.warn('Protected video load failed, trying fallback...', err);
            loadLegacyFallback(STREAM_BASE);
        }
    }

    async function loadLegacyFallback(streamUrl) {
        const loadingText = document.getElementById('videoLoadingText');
        if (loadingText) loadingText.textContent = 'Đang chuẩn bị video...';
        
        try {
            const tokenRes = await fetch(TOKEN_URL, {
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            if (tokenRes.ok) {
                const tokenData = await tokenRes.json();
                streamUrl = STREAM_BASE + '?token=' + tokenData.token;
            }
        } catch(e) {}

        video.src = streamUrl;
        video.load();
        const savedTime = parseFloat(localStorage.getItem('pl_pos_{{ $lesson->id }}') || '0');
        const hideLoadingOverlay = function() {
            const overlay = document.getElementById('videoLoadingOverlay');
            if (overlay) overlay.remove();
        };
        video.addEventListener('loadeddata', function() {
            if (savedTime > 0) this.currentTime = savedTime;
            this.playbackRate = currentSpeed;
            hideLoadingOverlay();
        }, { once: true });
        video.addEventListener('canplay', function() {
            hideLoadingOverlay();
            this.play().catch(() => {});
        }, { once: true });
        video.addEventListener('playing', hideLoadingOverlay, { once: true });
        setTimeout(hideLoadingOverlay, 8000);
    }

    loadProtectedVideo();

    window.addEventListener('beforeunload', function() {
        if (currentBlobUrl) URL.revokeObjectURL(currentBlobUrl);
        if (hlsInstance) hlsInstance.destroy();
    });
})();
@endif

@if($isDirectHls)
(function(){
    function initDirectHls() {
        const video = document.getElementById('htmlVideo');
        if (!video) return;
        const hlsUrl = @json($resolvedDirectUrl);
        const savedTime = parseFloat(localStorage.getItem('pl_pos_{{ $lesson->id }}') || '0');

        function startHls() {
            if (typeof Hls !== 'undefined' && Hls.isSupported()) {
                const hls = new Hls({
                    startLevel: 0,
                    capLevelToPlayerSize: true
                });
                hls.loadSource(hlsUrl);
                hls.attachMedia(video);
                hls.on(Hls.Events.MANIFEST_PARSED, function(event, data) {
                    if (data.levels && data.levels.length > 0 && typeof populateQualityMenu === 'function') {
                        populateQualityMenu(hls, data.levels);
                    }
                    if (savedTime > 0) video.currentTime = savedTime;
                    video.playbackRate = currentSpeed;
                    video.play().catch(function() {});
                });
                hls.on(Hls.Events.ERROR, function(event, data) {
                    if (data.fatal) {
                        switch (data.type) {
                            case Hls.ErrorTypes.NETWORK_ERROR:
                                hls.startLoad();
                                break;
                            case Hls.ErrorTypes.MEDIA_ERROR:
                                hls.recoverMediaError();
                                break;
                            default:
                                hls.destroy();
                                break;
                        }
                    }
                });
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = hlsUrl;
                video.addEventListener('loadedmetadata', function() {
                    if (savedTime > 0) video.currentTime = savedTime;
                    video.playbackRate = currentSpeed;
                    video.play().catch(function() {});
                });
            }
        }

        if (typeof Hls === 'undefined') {
            setTimeout(startHls, 300);
        } else {
            startHls();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDirectHls);
    } else {
        initDirectHls();
    }
})();
@endif

// ─── Download Prevention (applies to all videos) ───
(function(){
    // Block right-click on video
    document.querySelector('#videoContainer').addEventListener('contextmenu', e => e.preventDefault());

    // Block Ctrl+S / Cmd+S
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
            e.preventDefault();
            return false;
        }
    });
})();

// ─── Dynamic Watermark Logic ───
(function(){
    const wm = document.getElementById('playerWatermark');
    if (!wm) return;
    const container = document.getElementById('videoContainer');

    function moveWatermark() {
        if (!container || !wm) return;
        const maxX = Math.max(0, container.clientWidth - wm.clientWidth - 50);
        const maxY = Math.max(0, container.clientHeight - wm.clientHeight - 50);
        
        const randomX = Math.floor(Math.random() * maxX);
        const randomY = Math.floor(Math.random() * maxY);
        
        wm.style.left = randomX + 'px';
        wm.style.top = randomY + 'px';
        wm.style.opacity = '1'; // Force high opacity
    }

    moveWatermark();
    setInterval(moveWatermark, 4000); // Move faster (4s)
})();

// ─── Anti-DevTools & Protection ───
(function(){
    // Block Right Click
    document.addEventListener('contextmenu', e => e.preventDefault());
})();

// Scroll to current lesson
document.querySelector('.pl-lesson.current')?.scrollIntoView({block:'center',behavior:'smooth'});
</script>
@endsection
