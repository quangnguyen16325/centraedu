@extends('trungtam.center_admin_master')
@section('title', 'SCORM Library')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.sl-nav{display:flex;gap:6px;margin-bottom:20px;background:#f1f5f9;border-radius:12px;padding:6px;overflow-x:auto;flex-wrap:nowrap;scrollbar-width:none;-ms-overflow-style:none;box-sizing:border-box}
.sl-nav::-webkit-scrollbar{display:none}
.sl-nav a{padding:9px 18px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none!important;color:#475569;transition:all .2s ease;white-space:nowrap;display:inline-flex;align-items:center;gap:8px}
.sl-nav a:hover{background:#e2e8f0;color:#1e293b;text-decoration:none!important}
.sl-nav a.active{background:#ffffff!important;color:var(--primary-color, #1E3A8A)!important;font-weight:700!important;box-shadow:0 4px 12px rgba(15,23,42,.08)!important}
.sl-toolbar{display:flex;gap:12px;margin-bottom:20px;align-items:center;flex-wrap:wrap}
.sl-toolbar input[type=text]{flex:1;min-width:200px;padding:10px 16px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px;transition:border .2s}
.sl-toolbar input[type=text]:focus{outline:none;border-color:#f59e0b}
.sl-toolbar select{padding:10px 14px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px;background:#fff}
.sl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
.sl-card{background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:transform .2s,box-shadow .2s;border:1px solid #f1f5f9;padding:20px}
.sl-card:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,.1)}
.sl-card-top{display:flex;align-items:center;gap:14px;margin-bottom:12px}
.sl-icon{width:56px;height:56px;background:linear-gradient(135deg,#fef3c7,#fde68a);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.sl-card h3{margin:0 0 4px;font-size:14px;font-weight:700;color:#1e293b;line-height:1.3}
.sl-card-meta{font-size:11px;color:#94a3b8;display:flex;gap:8px;flex-wrap:wrap}
.sl-info{margin-top:10px;background:#fffbeb;border-radius:10px;padding:10px 14px;font-size:11px;color:#92400e}
.sl-actions{display:flex;gap:6px;margin-top:10px}
.sl-actions a,.sl-actions button{padding:6px 12px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:all .15s}
.sl-act-preview{background:#fff7ed;color:#c2410c}
.sl-act-preview:hover{background:#f97316;color:#fff}
.sl-act-launch{background:#fffbeb;color:#d97706}.sl-act-launch:hover{background:#d97706;color:#fff}
.sl-act-del{background:#fef2f2;color:#ef4444}.sl-act-del:hover{background:#ef4444;color:#fff}
.sl-act-edit{background:#f0fdf4;color:#16a34a}.sl-act-edit:hover{background:#16a34a;color:#fff}
.sl-empty{text-align:center;padding:60px 20px;color:#94a3b8}
.sl-modal-overlay{display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);z-index:99999}
.sl-modal{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:20px;width:92%;max-width:700px;max-height:90vh;box-shadow:0 25px 60px rgba(0,0,0,.3);z-index:100000;display:none;flex-direction:column;overflow:hidden}
.sl-modal[style*="display: none"], .sl-modal[style*="display:none"] {display:none!important}
#scormForm, #slEditModal form {display:flex!important;flex-direction:column!important;flex:1!important;min-height:0!important;overflow:hidden!important;margin:0!important}
.sl-modal-head{padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-shrink:0!important}
.sl-modal-head h2{margin:0;font-size:18px;font-weight:700;color:#1e293b}
.sl-modal-close{background:none;border:none;font-size:20px;color:#94a3b8;cursor:pointer}
.sl-modal-body{padding:24px;flex:1!important;min-height:0!important;overflow-y:auto!important}
.sl-field{margin-bottom:16px}
.sl-field label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px}
.sl-field input,.sl-field textarea,.sl-field select{width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;box-sizing:border-box}
.sl-field input:focus,.sl-field select:focus{outline:none;border-color:#f59e0b}
.sl-dropzone{border:2px dashed #cbd5e1;border-radius:14px;padding:36px 20px;text-align:center;cursor:pointer;background:#fffdf7}
.sl-dropzone:hover{border-color:#f59e0b;background:#fffbeb}
.sl-dropzone i{font-size:36px;color:#f59e0b;margin-bottom:8px}
.sl-row{display:flex;gap:12px}.sl-row .sl-field{flex:1}
.sl-modal-foot{padding:16px 24px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;gap:10px;flex-shrink:0!important;background:#fff!important}
.sl-modal-foot button{padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;border:none}
.sl-btn-cancel{background:#f1f5f9;color:#475569}
.sl-btn-submit{background:linear-gradient(135deg,#b45309,#d97706);color:#fff}
.sl-progress{display:none;margin-top:12px;background:#f1f5f9;border-radius:10px;overflow:hidden;height:32px}
.sl-progress-bar{height:100%;background:linear-gradient(90deg,#b45309,#f59e0b);border-radius:10px;transition:width .3s;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;min-width:40px}
.sl-progress-text{font-size:11px;color:#64748b;margin-top:4px;text-align:center}
.sl-preview-overlay{display:none;position:fixed;inset:0;background:rgba(15,23,42,.78);z-index:100100;backdrop-filter:blur(4px)}
.sl-preview-modal{display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);width:96%;max-width:1280px;height:90vh;background:#0f172a;border-radius:22px;overflow:hidden;box-shadow:0 24px 80px rgba(15,23,42,.45);z-index:100101;border:1px solid rgba(148,163,184,.18)}
.sl-preview-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 18px;background:linear-gradient(135deg,#1e293b,#0f172a);color:#fff;border-bottom:1px solid rgba(148,163,184,.2)}
.sl-preview-head h3{margin:0;font-size:15px;font-weight:700;display:flex;align-items:center;gap:10px}
.sl-preview-head p{margin:3px 0 0;font-size:11px;color:#94a3b8}
.sl-preview-badge{display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;background:#16a34a;color:#fff;font-size:10px;font-weight:700;letter-spacing:.4px;text-transform:uppercase}
.sl-preview-actions{display:flex;align-items:center;gap:8px}
.sl-preview-open{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:10px;background:rgba(255,255,255,.08);color:#e2e8f0;text-decoration:none;font-size:12px;font-weight:600;border:1px solid rgba(255,255,255,.08)}
.sl-preview-open:hover{background:rgba(255,255,255,.16);color:#fff;text-decoration:none}
.sl-preview-close{width:36px;height:36px;border:none;border-radius:10px;background:rgba(255,255,255,.08);color:#fff;font-size:20px;cursor:pointer}
.sl-preview-close:hover{background:rgba(255,255,255,.16)}
.sl-preview-body{position:relative;height:calc(90vh - 72px);background:#020617}
.sl-preview-frame{width:100%;height:100%;border:none;background:#fff}
.sl-preview-loading{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle at center,rgba(30,41,59,.95),rgba(2,6,23,.98));color:#e2e8f0;z-index:2;transition:opacity .25s ease}
.sl-preview-loading.hidden{opacity:0;pointer-events:none}
.sl-preview-loading-card{text-align:center;padding:24px 28px;border-radius:18px;background:rgba(15,23,42,.72);border:1px solid rgba(148,163,184,.15);min-width:280px}
.sl-preview-spinner{width:46px;height:46px;border-radius:50%;margin:0 auto 14px;border:4px solid rgba(148,163,184,.18);border-top-color:#f59e0b;animation:slSpin .8s linear infinite}
@keyframes slSpin{to{transform:rotate(360deg)}}
body.sl-preview-opened{overflow:hidden}
@media (max-width:768px){
    .sl-preview-modal{width:100%;height:100vh;max-width:none;border-radius:0}
    .sl-preview-body{height:calc(100vh - 72px)}
    .sl-preview-head{padding:12px}
    .sl-preview-actions{gap:6px}
    .sl-preview-open{padding:7px 10px;font-size:11px}
}
.sl-btn-cancel{background:#f1f5f9!important;color:#475569!important;border:1px solid #cbd5e1!important;border-radius:10px!important;padding:9px 22px!important;font-size:13px!important;font-weight:600!important;cursor:pointer!important;transition:all .2s ease!important;box-shadow:none!important;outline:none!important}
.sl-btn-cancel:hover{background:#e2e8f0!important;color:#0f172a!important}
</style>

@php
    $scormSubjectOptions = collect($subjects ?? [])->map(function ($subject) {
        return [
            'value' => (string)$subject->id,
            'label' => $subject->ten_monhoc,
        ];
    })->all();

    $scormSortOptions = [
        ['value' => 'created_at', 'label' => 'Mới nhất'],
        ['value' => 'ten', 'label' => 'Tên A-Z'],
    ];

@endphp

<div class="center-management-responsive">

<div class="sl-nav">
    <a href="/admincp/center/video-library">🎬 Video</a>
    <a href="/admincp/center/audio-library">🎵 Audio</a>
    <a href="/admincp/center/scorm-library" class="active">📦 SCORM</a>
    <a href="/admincp/center/xapi-library">🔗 xAPI</a>
</div>

<x-center.page-header
    title="SCORM Library"
    description="Quản lý gói SCORM — Upload, chạy thử và phân phối trên LMS."
    icon="fa-archive"
    :badge="number_format($lectures->total())"
    action-label="Thêm SCORM mới"
    action-icon="fa-plus-circle"
    action-on-click="openScormModal()"
/>

<x-center.filter-bar
    action="/admincp/center/scorm-library"
    id="sl-filter-form"
    title="Bộ lọc"
    :collapsible="true"
    :default-collapsed="empty(array_filter([request('search'), request('monhoc_id'), request('sort')]))"
    search-name="search"
    search-label="Tìm kiếm"
    :search-value="request('search') ?? ''"
    search-placeholder="Tìm gói SCORM, tên..."
    reset-url="/admincp/center/scorm-library"
>
    <x-slot:fields>
        <x-center.form-select
            id="sl-subject"
            name="monhoc_id"
            label="Môn học"
            placeholder="Tất cả môn học"
            :options="$scormSubjectOptions"
            :selected="(string)request('monhoc_id')"
        />
        <x-center.form-select
            id="sl-sort"
            name="sort"
            label="Sắp xếp"
            :options="$scormSortOptions"
            :selected="(string)request('sort', 'created_at')"
            :show-placeholder="false"
        />
    </x-slot:fields>
</x-center.filter-bar>

@if($lectures->isEmpty())
<div class="sl-empty"><i class="fa fa-archive" style="font-size:48px;opacity:.4"></i><p>Chưa có gói SCORM nào.</p></div>
@else
<div class="sl-grid">
    @foreach($lectures as $l)
    @php $url = $l->url ?? $l->file_path ?? ''; $isZip = $url && (str_ends_with(strtolower($url),'.zip')||str_ends_with(strtolower($url),'.rar')); @endphp
    <div class="sl-card">
        <div class="sl-card-top">
            <div class="sl-icon">📦</div>
            <div style="flex:1">
                <h3>{{ $l->ten }}</h3>
                <div class="sl-card-meta">
                    <span>📘 {{ $l->ten_monhoc ?? 'Chưa gán' }}</span>
                    <span>🕐 {{ \Carbon\Carbon::parse($l->created_at)->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
        <div class="sl-info"><strong>📋</strong> {{ $isZip ? 'ZIP archive — cần giải nén trước khi chạy' : 'Đã extract — sẵn sàng chạy thử' }}</div>
        <div class="sl-actions">
            @if(!$isZip && $url)
                <button type="button" class="sl-act-preview js-scorm-preview" data-id="{{ $l->id }}" data-title="{{ e($l->ten) }}">👁 Xem trước</button>
                <a href="{{ url('/admincp/center/scorm/player/' . $l->id . '?preview=1') }}" target="_blank" class="sl-act-launch">🚀 Mở riêng</a>
            @endif
            <a href="javascript:;" class="sl-act-edit" onclick="editScorm({{ $l->id }})">✏️ Sửa</a>
            <button type="button" class="sl-act-del" onclick="openScormDeleteModal('/admincp/center/bai-giang/{{ $l->id }}/xoa', '{{ addslashes($l->ten ?? '') }}')">🗑 Xóa</button>
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:24px;display:flex;justify-content:center">{{ $lectures->appends(request()->query())->links() }}</div>
@endif

<div class="sl-modal-overlay" id="scormOverlay"></div>
<div class="sl-modal" id="scormModal">
    <div class="sl-modal-head"><h2>📦 Upload SCORM Package</h2><button class="sl-modal-close" onclick="closeScormModal()">&times;</button></div>
    <form method="POST" action="/admincp/center/bai-giang/them" enctype="multipart/form-data" id="scormForm" onsubmit="event.preventDefault(); doScormUpload();">
    @csrf
    <input type="hidden" name="loai" value="scorm">
    <input type="hidden" name="_redirect" value="/admincp/center/scorm-library">
    <div class="sl-modal-body">
        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 14px;font-size:12px;color:#92400e;margin-bottom:16px">📦 Upload file SCORM (.zip) — hệ thống sẽ tự giải nén và cấu hình</div>
        <div class="sl-field">
            <label>📁 File SCORM</label>
            <div class="sl-dropzone" onclick="document.getElementById('sl_file').click()">
                <i class="fa fa-cloud-upload"></i>
                <p>Kéo thả hoặc <b>click để chọn</b></p>
                <div style="font-size:11px;color:#94a3b8;margin-top:6px">.zip — SCORM 1.2 / SCORM 2004</div>
            </div>
            <input type="file" name="file" id="sl_file" accept=".zip" style="display:none">
            <div id="sl_fileInfo" style="display:none;background:#f8fafc;border-radius:10px;padding:10px 14px;margin-top:8px;font-size:12px;color:#334155"></div>
        </div>
        <div class="sl-row">
            <div class="sl-field"><label>📘 Môn học</label><select name="monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="sl-field"><label>📁 Danh mục</label><select name="category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="sl-field"><label>📝 Tên <span style="color:#ef4444">*</span></label><input type="text" name="ten" required placeholder="VD: Module 1 - An toàn lao động"></div>
        <div class="sl-field"><label>📖 Mô tả</label><textarea name="mo_ta" rows="2" placeholder="Mô tả ngắn..."></textarea></div>
        <div class="sl-progress" id="sl_progress"><div class="sl-progress-bar" id="sl_progressBar" style="width:0%">0%</div></div>
        <div class="sl-progress-text" id="sl_progressText" style="display:none"></div>
        <div id="sl_errorText" style="display:none;margin-top:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c"></div>
    </div>
    <div class="sl-modal-foot">
        <button type="button" class="sl-btn-cancel" id="sl_cancelBtn" onclick="closeScormModal()">Hủy</button>
        <button type="button" class="sl-btn-submit" id="sl_submitBtn" onclick="doScormUpload()">📦 Upload</button>
    </div>
    </form>
</div>

<div class="sl-preview-overlay" id="scormPreviewOverlay"></div>
<div class="sl-preview-modal" id="scormPreviewModal">
    <div class="sl-preview-head">
        <div>
            <h3>
                <span>📦 Xem Trước SCORM</span>
                <span class="sl-preview-badge">Inline Preview</span>
            </h3>
            <p id="scormPreviewTitle">Đang chuẩn bị bài giảng...</p>
        </div>
        <div class="sl-preview-actions">
            <a href="#" target="_blank" class="sl-preview-open" id="scormPreviewOpenLink">↗ Mở trang riêng</a>
            <button type="button" class="sl-preview-close" onclick="closeScormPreview()">&times;</button>
        </div>
    </div>
    <div class="sl-preview-body">
        <div class="sl-preview-loading" id="scormPreviewLoading">
            <div class="sl-preview-loading-card">
                <div class="sl-preview-spinner"></div>
                <div style="font-size:15px;font-weight:700;margin-bottom:4px">Đang tải SCORM preview...</div>
                <div style="font-size:12px;color:#94a3b8" id="scormPreviewLoadingText">Vui lòng đợi trong giây lát</div>
            </div>
        </div>
        <iframe id="scormPreviewFrame" class="sl-preview-frame" src="about:blank" allow="fullscreen; autoplay; microphone; camera" allowfullscreen></iframe>
    </div>
</div>

<div class="sl-modal-overlay" id="slEditOverlay"></div>
<div class="sl-modal" id="slEditModal" style="display:none">
    <div class="sl-modal-head"><h2 id="slEditTitle">✏️ Chỉnh sửa SCORM</h2><button class="sl-modal-close" onclick="closeEditScorm()">&times;</button></div>
    <div class="sl-modal-body">
        <div id="slEd_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div class="sl-row">
            <div class="sl-field"><label>📝 Tên <span style="color:#ef4444">*</span></label><input type="text" id="slEd_ten" required></div>
            <div class="sl-field"><label>📖 Mô tả</label><textarea id="slEd_mo_ta" rows="2"></textarea></div>
        </div>
        <div class="sl-row">
            <div class="sl-field"><label>📘 Môn học</label><select id="slEd_monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="sl-field"><label>📁 Danh mục</label><select id="slEd_category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="sl-row">
            <div class="sl-field"><label>🏷 Tags</label><input type="text" id="slEd_tags"></div>
            <div class="sl-field"><label>📊 Trạng thái</label><select id="slEd_is_active"><option value="1">✅ Hoạt động</option><option value="0">❌ Tạm ẩn</option></select></div>
        </div>
        <input type="hidden" id="slEd_storage_type">
    </div>
    <div class="sl-modal-foot">
        <button type="button" class="sl-btn-cancel" onclick="closeEditScorm()">Hủy</button>
        <button type="button" class="sl-btn-submit" id="slEditSubmitBtn" onclick="doEditScormSubmit()">💾 Lưu thay đổi</button>
    </div>
</div>

</div>
@endsection
@section('scripts')
<script>
function setScormFieldInvalid(input, errorMsg) {
    if (window.CenterValidation) {
        window.CenterValidation.showError(input, errorMsg);
    }
}

function openScormModal(){
    let o = document.getElementById('scormOverlay'), m = document.getElementById('scormModal');
    if (!o || !m) return;
    document.body.appendChild(o);
    document.body.appendChild(m);
    o.style.display = 'block';
    m.style.display = 'flex';
}
function closeScormModal(){
    let o = document.getElementById('scormOverlay'), m = document.getElementById('scormModal');
    if (o) o.style.display = 'none';
    if (m) m.style.display = 'none';
}
function openScormPreview(id,title){let overlay=document.getElementById('scormPreviewOverlay');let modal=document.getElementById('scormPreviewModal');let frame=document.getElementById('scormPreviewFrame');let loading=document.getElementById('scormPreviewLoading');let openLink=document.getElementById('scormPreviewOpenLink');let previewUrl='/admincp/center/scorm/player/'+id+'?preview=1';document.getElementById('scormPreviewTitle').textContent=title||'SCORM Preview';document.getElementById('scormPreviewLoadingText').textContent=title||'Vui lòng đợi trong giây lát';openLink.href=previewUrl;loading.classList.remove('hidden');frame.src='about:blank';document.body.classList.add('sl-preview-opened');overlay.style.display='block';modal.style.display='block';setTimeout(function(){frame.src=previewUrl;},40);}
function closeScormPreview(){let overlay=document.getElementById('scormPreviewOverlay');let modal=document.getElementById('scormPreviewModal');let frame=document.getElementById('scormPreviewFrame');document.body.classList.remove('sl-preview-opened');overlay.style.display='none';modal.style.display='none';frame.src='about:blank';document.getElementById('scormPreviewLoading').classList.remove('hidden');}
function setScormError(message){let errorBox=document.getElementById('sl_errorText');if(!message){errorBox.style.display='none';errorBox.textContent='';return;}errorBox.textContent=message;errorBox.style.display='block';}
document.getElementById('sl_file').addEventListener('change',function(e){if(!e.target.files[0])return;let f=e.target.files[0];document.getElementById('sl_fileInfo').style.display='block';document.getElementById('sl_fileInfo').textContent=f.name+' — '+(f.size/1048576).toFixed(2)+' MB';let n=document.querySelector('#scormForm [name=ten]');if(!n.value)n.value=f.name.replace(/\.[^.]+$/,'').replace(/[_-]/g,' ');setScormError('');});
let _slUp=false;
function doScormUpload(){
    if(_slUp)return;
    let form=document.getElementById('scormForm');
    let fileInput=document.getElementById('sl_file');
    let tenInput=form.querySelector('[name=ten]');
    if(!tenInput || !tenInput.value.trim()){
        setScormFieldInvalid(tenInput, 'Vui lòng nhập tên gói SCORM trước khi tiếp tục', 'sl_errorText');
        return;
    }
    if(!fileInput.files.length){
        let dropZone = document.querySelector('.sl-dropzone');
        setScormFieldInvalid(dropZone || fileInput, 'Vui lòng chọn file SCORM .zip trước khi upload', 'sl_errorText');
        return;
    }
    _slUp=true;
    setScormError('');
    let btn=document.getElementById('sl_submitBtn');
    btn.disabled=true;
    btn.innerHTML='<i class="fa fa-spinner fa-spin"></i> Uploading...';
    document.getElementById('sl_cancelBtn').style.display='none';
    let pD=document.getElementById('sl_progress'),pB=document.getElementById('sl_progressBar'),pT=document.getElementById('sl_progressText');
    pD.style.display='block';pT.style.display='block';
    let fd=new FormData(form),xhr=new XMLHttpRequest(),st=Date.now();
    xhr.upload.onprogress=function(e){if(!e.lengthComputable)return;let p=Math.round(e.loaded/e.total*100);pB.style.width=p+'%';pB.textContent=p+'%';let el=(Date.now()-st)/1000,sp=e.loaded/el;pT.textContent=(e.loaded/1048576).toFixed(1)+'/'+(e.total/1048576).toFixed(1)+' MB • '+(sp>1048576?(sp/1048576).toFixed(1)+' MB/s':(sp/1024).toFixed(0)+' KB/s');};
    xhr.onload=function(){let response={};try{response=JSON.parse(xhr.responseText||'{}');}catch(e){}if(xhr.status>=200&&xhr.status<400){pB.style.width='100%';pB.textContent='✅ Done!';pB.style.background='linear-gradient(90deg,#059669,#10b981)';setTimeout(function(){window.location.href=response.redirect||'/admincp/center/scorm-library';},1000);}else{pB.style.background='#ef4444';pB.textContent='❌';setScormError(response.message||'⚠️ Upload SCORM thất bại. Vui lòng kiểm tra lại file ZIP.');_slUp=false;btn.disabled=false;btn.innerHTML='📦 Upload';document.getElementById('sl_cancelBtn').style.display='';}};
    xhr.onerror=function(){pB.style.background='#ef4444';setScormError('⚠️ Không thể kết nối tới máy chủ trong lúc upload SCORM.');_slUp=false;btn.disabled=false;btn.innerHTML='📦 Upload';document.getElementById('sl_cancelBtn').style.display='';};
    xhr.open('POST',form.action);
    xhr.setRequestHeader('X-Requested-With','XMLHttpRequest');
    xhr.send(fd);
}
document.getElementById('scormOverlay').addEventListener('click',function(e){if(e.target===this)closeScormModal();});
document.getElementById('scormPreviewOverlay').addEventListener('click',function(e){if(e.target===this)closeScormPreview();});
document.getElementById('scormPreviewFrame').addEventListener('load',function(){document.getElementById('scormPreviewLoading').classList.add('hidden');});
document.querySelectorAll('.js-scorm-preview').forEach(function(button){button.addEventListener('click',function(){openScormPreview(button.dataset.id,button.dataset.title);});});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){closeScormPreview();}});
document.getElementById('slEditOverlay').addEventListener('click',function(e){if(e.target===this)closeEditScorm();});

let _slEditId = null;
let _slCsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function editScorm(id) {
    _slEditId = id;
    fetch('/admincp/center/bai-giang/'+id+'/json', {
        headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
    }).then(function(r) {
        if (!r.ok) throw new Error('Server error '+r.status);
        return r.json();
    }).then(function(d) {
        document.getElementById('slEd_ten').value = d.ten || '';
        document.getElementById('slEd_mo_ta').value = d.mo_ta || '';
        document.getElementById('slEd_monhoc_id').value = d.monhoc_id || '';
        document.getElementById('slEd_tags').value = d.tags || '';
        document.getElementById('slEd_is_active').value = d.is_active != null ? d.is_active : 1;
        document.getElementById('slEd_storage_type').value = d.storage_type || '';
        const catSel = document.getElementById('slEd_category_id');
        if (catSel) catSel.value = d.category_id || '';
        document.getElementById('slEditTitle').textContent = '✏️ ' + (d.ten || 'Chỉnh sửa SCORM');
        const o = document.getElementById('slEditOverlay'), m = document.getElementById('slEditModal');
        document.body.appendChild(o); document.body.appendChild(m);
        o.style.display = 'block'; m.style.display = 'flex';
    }).catch(function(e) {
        let banner = document.getElementById('slEd_errorBanner');
        if (banner) { banner.textContent = '⚠️ Không thể tải thông tin SCORM: ' + e.message; banner.style.display = 'block'; }
    });
}

function closeEditScorm() {
    document.getElementById('slEditOverlay').style.display = 'none';
    document.getElementById('slEditModal').style.display = 'none';
    _slEditId = null;
}

function doEditScormSubmit() {
    if (!_slEditId) return;
    let tenInput = document.getElementById('slEd_ten');
    if (!tenInput || !tenInput.value.trim()) {
        setScormFieldInvalid(tenInput, 'Vui lòng nhập tên gói SCORM', 'slEd_errorBanner');
        return;
    }
    const fd = new FormData();
    fd.append('_token', _slCsrfToken);
    fd.append('ten', tenInput.value);
    fd.append('mo_ta', document.getElementById('slEd_mo_ta').value || '');
    fd.append('loai', 'scorm');
    fd.append('monhoc_id', document.getElementById('slEd_monhoc_id').value || '');
    fd.append('tags', document.getElementById('slEd_tags').value || '');
    fd.append('is_active', document.getElementById('slEd_is_active').value);
    fd.append('storage_type', document.getElementById('slEd_storage_type').value);
    fd.append('_redirect', '/admincp/center/scorm-library');
    const catSel = document.getElementById('slEd_category_id');
    if (catSel) fd.append('category_id', catSel.value || '');

    const btn = document.getElementById('slEditSubmitBtn');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    const xhr = new XMLHttpRequest();
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 400) {
            try {
                const res = JSON.parse(xhr.responseText);
                if (res.success) {
                    closeEditScorm();
                    setTimeout(function() { window.location.href = res.redirect || '/admincp/center/scorm-library'; }, 500);
                } else {
                    let banner = document.getElementById('slEd_errorBanner');
                    if (banner) { banner.textContent = '⚠️ ' + (res.message || 'Lỗi cập nhật'); banner.style.display = 'block'; }
                    btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
                }
            } catch(pe) { window.location.reload(); }
        } else {
            let banner = document.getElementById('slEd_errorBanner');
            if (banner) { banner.textContent = '⚠️ Lỗi máy chủ (' + xhr.status + ')'; banner.style.display = 'block'; }
            btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
        }
    };
    xhr.onerror = function() {
        let banner = document.getElementById('slEd_errorBanner');
        if (banner) { banner.textContent = '⚠️ Lỗi kết nối tới máy chủ'; banner.style.display = 'block'; }
        btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
    };
    xhr.open('POST', '/admincp/center/bai-giang/'+_slEditId+'/sua');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(fd);
}

function openScormDeleteModal(deleteUrl, title) {
    document.getElementById('scormDeleteForm').action = deleteUrl;
    document.getElementById('scormDeleteTitle').textContent = '"' + title + '"';
    document.getElementById('scormDeleteOverlay').classList.add('show');
    document.getElementById('scormDeleteModal').style.display = 'block';
}

function closeScormDeleteModal() {
    document.getElementById('scormDeleteOverlay').classList.remove('show');
    document.getElementById('scormDeleteModal').style.display = 'none';
}
</script>

<div class="sl-modal-overlay" id="scormDeleteOverlay" onclick="closeScormDeleteModal()"></div>
<div class="sl-modal" id="scormDeleteModal" style="display:none;max-width:480px">
    <div class="sl-modal-head" style="background:#fef2f2;border-bottom:1px solid #fee2e2">
        <h2 style="color:#dc2626"><i class="fa fa-exclamation-triangle"></i> Xác nhận xóa SCORM</h2>
        <button class="sl-modal-close" onclick="closeScormDeleteModal()">&times;</button>
    </div>
    <form id="scormDeleteForm" method="POST" action="">
        @csrf
        <div style="padding:24px;text-align:center">
            <p style="font-size:15px;color:#1e293b">Bạn có chắc chắn muốn xóa bài giảng SCORM <strong id="scormDeleteTitle" style="color:#dc2626"></strong>?</p>
            <p style="font-size:13px;color:#64748b;margin-top:6px">Hành động này không thể hoàn tác.</p>
        </div>
        <div class="sl-modal-foot">
            <button type="button" class="sl-btn-cancel" onclick="closeScormDeleteModal()">Hủy</button>
            <button type="submit" class="sl-btn-submit" style="background:#dc2626;border-color:#dc2626">Xác nhận xóa</button>
        </div>
    </form>
</div>
@endsection
