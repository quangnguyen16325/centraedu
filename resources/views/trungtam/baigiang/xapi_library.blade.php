@extends('trungtam.center_admin_master')
@section('title', 'xAPI Library')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.xl-nav{display:flex;gap:6px;margin-bottom:20px;background:#f1f5f9;border-radius:12px;padding:6px;overflow-x:auto;flex-wrap:nowrap;scrollbar-width:none;-ms-overflow-style:none;box-sizing:border-box}
.xl-nav::-webkit-scrollbar{display:none}
.xl-nav a{padding:9px 18px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none!important;color:#475569;transition:all .2s ease;white-space:nowrap;display:inline-flex;align-items:center;gap:8px}
.xl-nav a:hover{background:#e2e8f0;color:#1e293b;text-decoration:none!important}
.xl-nav a.active{background:#ffffff!important;color:var(--primary-color, #1E3A8A)!important;font-weight:700!important;box-shadow:0 4px 12px rgba(15,23,42,.08)!important}
.xl-toolbar{display:flex;gap:12px;margin-bottom:20px;align-items:center;flex-wrap:wrap}
.xl-toolbar input[type=text]{flex:1;min-width:200px;padding:10px 16px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px}
.xl-toolbar input[type=text]:focus{outline:none;border-color:#14b8a6}
.xl-toolbar select{padding:10px 14px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px;background:#fff}
.xl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
.xl-card{background:#fff;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:transform .2s;border:1px solid #f1f5f9;padding:20px}
.xl-card:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,.1)}
.xl-card-top{display:flex;align-items:center;gap:14px;margin-bottom:12px}
.xl-icon{width:56px;height:56px;background:linear-gradient(135deg,#ccfbf1,#99f6e4);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.xl-card h3{margin:0 0 4px;font-size:14px;font-weight:700;color:#1e293b}
.xl-card-meta{font-size:11px;color:#94a3b8;display:flex;gap:8px}
.xl-info{margin-top:10px;background:#f0fdfa;border:1px solid #99f6e4;border-radius:10px;padding:10px 14px;font-size:11px;color:#115e59}
.xl-actions{display:flex;gap:6px;margin-top:10px}
.xl-actions a,.xl-actions button{padding:6px 12px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:all .15s}
.xl-act-launch{background:#f0fdfa;color:#0d9488}.xl-act-launch:hover{background:#0d9488;color:#fff}
.xl-act-del{background:#fef2f2;color:#ef4444}.xl-act-del:hover{background:#ef4444;color:#fff}
.xl-act-edit{background:#f0fdf4;color:#16a34a}.xl-act-edit:hover{background:#16a34a;color:#fff}
.xl-empty{text-align:center;padding:60px 20px;color:#94a3b8}
.xl-modal-overlay{display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);z-index:99999}
.xl-modal{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:20px;width:92%;max-width:700px;max-height:90vh;box-shadow:0 25px 60px rgba(0,0,0,.3);z-index:100000;display:none;flex-direction:column;overflow:hidden}
.xl-modal[style*="display: none"], .xl-modal[style*="display:none"] {display:none!important}
#xapiForm, #xlEditModal form {display:flex!important;flex-direction:column!important;flex:1!important;min-height:0!important;overflow:hidden!important;margin:0!important}
.xl-modal-head{padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-shrink:0!important}
.xl-modal-head h2{margin:0;font-size:18px;font-weight:700;color:#1e293b}
.xl-modal-close{background:none;border:none;font-size:20px;color:#94a3b8;cursor:pointer}
.xl-modal-body{padding:24px;flex:1!important;min-height:0!important;overflow-y:auto!important}
.xl-field{margin-bottom:16px}
.xl-field label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px}
.xl-field input,.xl-field textarea,.xl-field select{width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;box-sizing:border-box}
.xl-field input:focus,.xl-field select:focus{outline:none;border-color:#14b8a6}
.xl-dropzone{border:2px dashed #cbd5e1;border-radius:14px;padding:36px 20px;text-align:center;cursor:pointer;background:#f0fdfa}
.xl-dropzone:hover{border-color:#14b8a6;background:#ccfbf1}
.xl-dropzone i{font-size:36px;color:#0d9488;margin-bottom:8px}
.xl-row{display:flex;gap:12px}.xl-row .xl-field{flex:1}
.xl-modal-foot{padding:16px 24px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;gap:10px;flex-shrink:0!important;background:#fff!important}
.xl-modal-foot button{padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;border:none}
.xl-btn-cancel{background:#f1f5f9!important;color:#475569!important;border:1px solid #cbd5e1!important;border-radius:10px!important;padding:9px 22px!important;font-size:13px!important;font-weight:600!important;cursor:pointer!important;transition:all .2s ease!important;box-shadow:none!important;outline:none!important}
.xl-btn-cancel:hover{background:#e2e8f0!important;color:#0f172a!important}
.xl-btn-submit{background:linear-gradient(135deg,#0f766e,#0d9488);color:#fff}
.xl-progress{display:none;margin-top:12px;background:#f1f5f9;border-radius:10px;overflow:hidden;height:32px}
.xl-progress-bar{height:100%;background:linear-gradient(90deg,#0f766e,#14b8a6);border-radius:10px;transition:width .3s;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;min-width:40px}
.xl-progress-text{font-size:11px;color:#64748b;margin-top:4px;text-align:center}
</style>

@php
    $xapiSubjectOptions = collect($subjects ?? [])->map(function ($subject) {
        return [
            'value' => (string)$subject->id,
            'label' => $subject->ten_monhoc,
        ];
    })->all();

    $xapiSortOptions = [
        ['value' => 'created_at', 'label' => 'Mới nhất'],
        ['value' => 'ten', 'label' => 'Tên A-Z'],
    ];

@endphp

<div class="center-management-responsive">

<div class="xl-nav">
    <a href="/admincp/center/video-library">🎬 Video</a>
    <a href="/admincp/center/audio-library">🎵 Audio</a>
    <a href="/admincp/center/scorm-library">📦 SCORM</a>
    <a href="/admincp/center/xapi-library" class="active">🔗 xAPI</a>
</div>

<x-center.page-header
    title="xAPI Library"
    description="Quản lý xAPI modules — Experience API content và learning activities."
    icon="fa-link"
    :badge="number_format($lectures->total())"
    action-label="Thêm xAPI mới"
    action-icon="fa-plus-circle"
    action-on-click="openXapiModal()"
/>

<x-center.filter-bar
    action="/admincp/center/xapi-library"
    id="xl-filter-form"
    title="Bộ lọc"
    :collapsible="true"
    :default-collapsed="empty(array_filter([request('search'), request('monhoc_id'), request('sort')]))"
    search-name="search"
    search-label="Tìm kiếm"
    :search-value="request('search') ?? ''"
    search-placeholder="Tìm xAPI module, tên..."
    reset-url="/admincp/center/xapi-library"
>
    <x-slot:fields>
        <x-center.form-select
            id="xl-subject"
            name="monhoc_id"
            label="Môn học"
            placeholder="Tất cả môn học"
            :options="$xapiSubjectOptions"
            :selected="(string)request('monhoc_id')"
        />
        <x-center.form-select
            id="xl-sort"
            name="sort"
            label="Sắp xếp"
            :options="$xapiSortOptions"
            :selected="(string)request('sort', 'created_at')"
            :show-placeholder="false"
        />
    </x-slot:fields>
</x-center.filter-bar>

@if($lectures->isEmpty())
<div class="xl-empty"><i class="fa fa-plug" style="font-size:48px;opacity:.4"></i><p>Chưa có xAPI module nào.</p></div>
@else
<div class="xl-grid">
    @foreach($lectures as $l)
    @php $url = $l->url ?? $l->file_path ?? ''; @endphp
    <div class="xl-card">
        <div class="xl-card-top">
            <div class="xl-icon">🔗</div>
            <div style="flex:1">
                <h3>{{ $l->ten }}</h3>
                <div class="xl-card-meta"><span>📘 {{ $l->ten_monhoc ?? 'Chưa gán' }}</span><span>🕐 {{ \Carbon\Carbon::parse($l->created_at)->format('d/m/Y') }}</span></div>
            </div>
        </div>
        <div class="xl-info"><strong>🔗</strong> {{ $l->mo_ta ? Str::limit($l->mo_ta,100) : 'xAPI learning activity' }}</div>
        <div class="xl-actions">
            @if($url)<a href="{{ $url }}" target="_blank" class="xl-act-launch">🚀 Chạy thử</a>@endif
            <a href="javascript:;" class="xl-act-edit" onclick="editXapi({{ $l->id }})">✏️ Sửa</a>
            <button type="button" class="xl-act-del" onclick="openXapiDeleteModal('/admincp/center/bai-giang/{{ $l->id }}/xoa', '{{ addslashes($l->ten ?? '') }}')">🗑 Xóa</button>
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:24px;display:flex;justify-content:center">{{ $lectures->appends(request()->query())->links() }}</div>
@endif

<div class="xl-modal-overlay" id="xapiOverlay"></div>
<div class="xl-modal" id="xapiModal">
    <div class="xl-modal-head"><h2>🔗 Upload xAPI Module</h2><button class="xl-modal-close" onclick="closeXapiModal()">&times;</button></div>
    <form method="POST" action="/admincp/center/bai-giang/them" enctype="multipart/form-data" id="xapiForm" onsubmit="event.preventDefault(); doXapiUpload();">
    @csrf
    <input type="hidden" name="loai" value="xapi">
    <input type="hidden" name="_redirect" value="/admincp/center/xapi-library">
    <div class="xl-modal-body">
        <div id="xl_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div style="background:#f0fdfa;border:1px solid #99f6e4;border-radius:10px;padding:10px 14px;font-size:12px;color:#115e59;margin-bottom:16px">🔗 Upload xAPI package (.zip) hoặc nhập URL endpoint</div>
        <div class="xl-field">
            <label>📁 File xAPI hoặc URL</label>
            <div class="xl-dropzone" onclick="document.getElementById('xl_file').click()">
                <i class="fa fa-cloud-upload"></i>
                <p>Kéo thả hoặc <b>click để chọn</b></p>
                <div style="font-size:11px;color:#94a3b8;margin-top:6px">.zip — xAPI package</div>
            </div>
            <input type="file" name="file" id="xl_file" accept=".zip" style="display:none">
            <div id="xl_fileInfo" style="display:none;background:#f8fafc;border-radius:10px;padding:10px;margin-top:8px;font-size:12px;color:#334155"></div>
            <div style="text-align:center;padding:8px 0;color:#94a3b8;font-size:11px">── hoặc nhập URL ──</div>
            <input type="text" name="url" placeholder="https://example.com/xapi-module" style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;box-sizing:border-box">
        </div>
        <div class="xl-row">
            <div class="xl-field"><label>📘 Môn học</label><select name="monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="xl-field"><label>📁 Danh mục</label><select name="category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="xl-field"><label>📝 Tên <span style="color:#ef4444">*</span></label><input type="text" name="ten" required placeholder="VD: xAPI Module - Kỹ năng giao tiếp"></div>
        <div class="xl-field"><label>📖 Mô tả</label><textarea name="mo_ta" rows="2" placeholder="Mô tả..."></textarea></div>
        <div class="xl-progress" id="xl_progress"><div class="xl-progress-bar" id="xl_progressBar" style="width:0%">0%</div></div>
        <div class="xl-progress-text" id="xl_progressText" style="display:none"></div>
    </div>
    <div class="xl-modal-foot">
        <button type="button" class="xl-btn-cancel" id="xl_cancelBtn" onclick="closeXapiModal()">Hủy</button>
        <button type="button" class="xl-btn-submit" id="xl_submitBtn" onclick="doXapiUpload()">🔗 Upload</button>
    </div>
    </form>
</div>

<div class="xl-modal-overlay" id="xlEditOverlay"></div>
<div class="xl-modal" id="xlEditModal" style="display:none">
    <div class="xl-modal-head"><h2 id="xlEditTitle">✏️ Chỉnh sửa xAPI</h2><button class="xl-modal-close" onclick="closeEditXapi()">&times;</button></div>
    <div class="xl-modal-body">
        <div id="xlEd_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div class="xl-row">
            <div class="xl-field"><label>📝 Tên <span style="color:#ef4444">*</span></label><input type="text" id="xlEd_ten" required></div>
            <div class="xl-field"><label>📖 Mô tả</label><textarea id="xlEd_mo_ta" rows="2"></textarea></div>
        </div>
        <div class="xl-row">
            <div class="xl-field"><label>📘 Môn học</label><select id="xlEd_monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="xl-field"><label>📁 Danh mục</label><select id="xlEd_category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="xl-row">
            <div class="xl-field"><label>🏷 Tags</label><input type="text" id="xlEd_tags"></div>
            <div class="xl-field"><label>📊 Trạng thái</label><select id="xlEd_is_active"><option value="1">✅ Hoạt động</option><option value="0">❌ Tạm ẩn</option></select></div>
        </div>
        <div class="xl-field">
            <label>🔗 URL xAPI</label>
            <input type="text" id="xlEd_url" placeholder="https://example.com/xapi-module">
        </div>
        <input type="hidden" id="xlEd_storage_type">
    </div>
    <div class="xl-modal-foot">
        <button type="button" class="xl-btn-cancel" onclick="closeEditXapi()">Hủy</button>
        <button type="button" class="xl-btn-submit" id="xlEditSubmitBtn" onclick="doEditXapiSubmit()">💾 Lưu thay đổi</button>
    </div>
</div>

</div>

<script>
function setXapiFieldInvalid(input, errorMsg) {
    if (window.CenterValidation) {
        window.CenterValidation.showError(input, errorMsg);
    }
}

function openXapiModal(){
    let o = document.getElementById('xapiOverlay'), m = document.getElementById('xapiModal');
    if (!o || !m) return;
    document.body.appendChild(o);
    document.body.appendChild(m);
    o.style.display = 'block';
    m.style.display = 'flex';
}
function closeXapiModal(){
    let o = document.getElementById('xapiOverlay'), m = document.getElementById('xapiModal');
    if (o) o.style.display = 'none';
    if (m) m.style.display = 'none';
}
document.getElementById('xl_file').addEventListener('change',function(e){if(!e.target.files[0])return;let f=e.target.files[0];document.getElementById('xl_fileInfo').style.display='block';document.getElementById('xl_fileInfo').textContent=f.name+' — '+(f.size/1048576).toFixed(2)+' MB';let n=document.querySelector('#xapiForm [name=ten]');if(!n.value)n.value=f.name.replace(/\.[^.]+$/,'').replace(/[_-]/g,' ');});
let _xlUp=false;
function doXapiUpload(){
    if(_xlUp)return;
    let form=document.getElementById('xapiForm');
    let tenInput = form.querySelector('[name=ten]');
    if(!tenInput || !tenInput.value.trim()){
        setXapiFieldInvalid(tenInput, 'Vui lòng nhập tên xAPI module trước khi tiếp tục', 'xl_errorBanner');
        return;
    }
    let fileInput = document.getElementById('xl_file');
    let urlInput = form.querySelector('[name=url]');
    let hasFile = fileInput && fileInput.files.length > 0;
    let hasUrl = urlInput && urlInput.value.trim() !== '';

    if (!hasFile && !hasUrl) {
        let dropZone = document.querySelector('.xl-dropzone');
        setXapiFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp xAPI (.zip) hoặc nhập link URL trước khi upload');
        return;
    }
    _xlUp=true;
    let btn=document.getElementById('xl_submitBtn');
    btn.disabled=true;
    btn.innerHTML='<i class="fa fa-spinner fa-spin"></i> Uploading...';
    document.getElementById('xl_cancelBtn').style.display='none';
    let pD=document.getElementById('xl_progress'),pB=document.getElementById('xl_progressBar'),pT=document.getElementById('xl_progressText');
    pD.style.display='block';pT.style.display='block';
    let fd=new FormData(form),xhr=new XMLHttpRequest(),st=Date.now();
    xhr.upload.onprogress=function(e){if(!e.lengthComputable)return;let p=Math.round(e.loaded/e.total*100);pB.style.width=p+'%';pB.textContent=p+'%';let el=(Date.now()-st)/1000,sp=e.loaded/el;pT.textContent=(e.loaded/1048576).toFixed(1)+'/'+(e.total/1048576).toFixed(1)+' MB';};
    xhr.onload=function(){
        if(xhr.status>=200&&xhr.status<400){
            pB.style.width='100%';pB.textContent='✅';pB.style.background='linear-gradient(90deg,#059669,#10b981)';
            setTimeout(function(){window.location.href='/admincp/center/xapi-library';},1000);
        }else{
            pB.style.background='#ef4444';_xlUp=false;btn.disabled=false;btn.innerHTML='🔗 Upload';document.getElementById('xl_cancelBtn').style.display='';
            let errBanner = document.getElementById('xl_errorBanner');
            if(errBanner){ errBanner.textContent = '⚠️ Upload thất bại. Vui lòng kiểm tra lại file hoặc thông tin.'; errBanner.style.display='block'; }
        }
    };
    xhr.onerror=function(){
        pB.style.background='#ef4444';_xlUp=false;btn.disabled=false;btn.innerHTML='🔗 Upload';document.getElementById('xl_cancelBtn').style.display='';
        let errBanner = document.getElementById('xl_errorBanner');
        if(errBanner){ errBanner.textContent = '⚠️ Lỗi kết nối máy chủ.'; errBanner.style.display='block'; }
    };
    xhr.open('POST',form.action);
    xhr.setRequestHeader('X-Requested-With','XMLHttpRequest');
    xhr.send(fd);
}
document.getElementById('xapiOverlay').addEventListener('click',function(e){if(e.target===this)closeXapiModal();});
document.getElementById('xlEditOverlay').addEventListener('click',function(e){if(e.target===this)closeEditXapi();});

let _xlEditId = null;
let _xlCsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function editXapi(id) {
    _xlEditId = id;
    fetch('/admincp/center/bai-giang/'+id+'/json', {
        headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
    }).then(function(r) {
        if (!r.ok) throw new Error('Server error '+r.status);
        return r.json();
    }).then(function(d) {
        document.getElementById('xlEd_ten').value = d.ten || '';
        document.getElementById('xlEd_mo_ta').value = d.mo_ta || '';
        document.getElementById('xlEd_monhoc_id').value = d.monhoc_id || '';
        document.getElementById('xlEd_tags').value = d.tags || '';
        document.getElementById('xlEd_is_active').value = d.is_active != null ? d.is_active : 1;
        document.getElementById('xlEd_storage_type').value = d.storage_type || '';
        document.getElementById('xlEd_url').value = d.url || d.file_path || '';
        const catSel = document.getElementById('xlEd_category_id');
        if (catSel) catSel.value = d.category_id || '';
        document.getElementById('xlEditTitle').textContent = '✏️ ' + (d.ten || 'Chỉnh sửa xAPI');
        const o = document.getElementById('xlEditOverlay'), m = document.getElementById('xlEditModal');
        document.body.appendChild(o); document.body.appendChild(m);
        o.style.display = 'block'; m.style.display = 'flex';
    }).catch(function(e) {
        let banner = document.getElementById('xlEd_errorBanner');
        if (banner) { banner.textContent = '⚠️ Không thể tải thông tin xAPI: ' + e.message; banner.style.display = 'block'; }
    });
}

function closeEditXapi() {
    document.getElementById('xlEditOverlay').style.display = 'none';
    document.getElementById('xlEditModal').style.display = 'none';
    _xlEditId = null;
}

function doEditXapiSubmit() {
    if (!_xlEditId) return;
    let tenInput = document.getElementById('xlEd_ten');
    if (!tenInput || !tenInput.value.trim()) {
        setXapiFieldInvalid(tenInput, 'Vui lòng nhập tên xAPI module', 'xlEd_errorBanner');
        return;
    }
    const fd = new FormData();
    fd.append('_token', _xlCsrfToken);
    fd.append('ten', tenInput.value);
    fd.append('mo_ta', document.getElementById('xlEd_mo_ta').value || '');
    fd.append('loai', 'xapi');
    fd.append('monhoc_id', document.getElementById('xlEd_monhoc_id').value || '');
    fd.append('tags', document.getElementById('xlEd_tags').value || '');
    fd.append('is_active', document.getElementById('xlEd_is_active').value);
    fd.append('storage_type', document.getElementById('xlEd_storage_type').value);
    fd.append('url', document.getElementById('xlEd_url').value || '');
    fd.append('_redirect', '/admincp/center/xapi-library');
    const catSel = document.getElementById('xlEd_category_id');
    if (catSel) fd.append('category_id', catSel.value || '');

    const btn = document.getElementById('xlEditSubmitBtn');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    const xhr = new XMLHttpRequest();
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 400) {
            try {
                const res = JSON.parse(xhr.responseText);
                if (res.success) {
                    closeEditXapi();
                    setTimeout(function() { window.location.href = res.redirect || '/admincp/center/xapi-library'; }, 500);
                } else {
                    let banner = document.getElementById('xlEd_errorBanner');
                    if(banner){ banner.textContent = '⚠️ ' + (res.message || 'Lỗi cập nhật'); banner.style.display='block'; }
                    btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
                }
            } catch(pe) { window.location.reload(); }
        } else {
            let banner = document.getElementById('xlEd_errorBanner');
            if(banner){ banner.textContent = '⚠️ Lỗi máy chủ (' + xhr.status + ')'; banner.style.display='block'; }
            btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
        }
    };
    xhr.onerror = function() {
        let banner = document.getElementById('xlEd_errorBanner');
        if(banner){ banner.textContent = '⚠️ Lỗi kết nối máy chủ'; banner.style.display='block'; }
        btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
    };
    xhr.open('POST', '/admincp/center/bai-giang/'+_xlEditId+'/sua');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(fd);
}

function openXapiDeleteModal(deleteUrl, title) {
    document.getElementById('xapiDeleteForm').action = deleteUrl;
    document.getElementById('xapiDeleteTitle').textContent = '"' + title + '"';
    document.getElementById('xapiDeleteOverlay').classList.add('show');
    document.getElementById('xapiDeleteModal').style.display = 'block';
}

function closeXapiDeleteModal() {
    document.getElementById('xapiDeleteOverlay').classList.remove('show');
    document.getElementById('xapiDeleteModal').style.display = 'none';
}
</script>

<div class="xl-modal-overlay" id="xapiDeleteOverlay" onclick="closeXapiDeleteModal()"></div>
<div class="xl-modal" id="xapiDeleteModal" style="display:none;max-width:480px">
    <div class="xl-modal-head" style="background:#fef2f2;border-bottom:1px solid #fee2e2">
        <h2 style="color:#dc2626"><i class="fa fa-exclamation-triangle"></i> Xác nhận xóa xAPI</h2>
        <button class="xl-modal-close" onclick="closeXapiDeleteModal()">&times;</button>
    </div>
    <form id="xapiDeleteForm" method="POST" action="">
        @csrf
        <div style="padding:24px;text-align:center">
            <p style="font-size:15px;color:#1e293b">Bạn có chắc chắn muốn xóa bài giảng xAPI <strong id="xapiDeleteTitle" style="color:#dc2626"></strong>?</p>
            <p style="font-size:13px;color:#64748b;margin-top:6px">Hành động này không thể hoàn tác.</p>
        </div>
        <div class="xl-modal-foot">
            <button type="button" class="xl-btn-cancel" onclick="closeXapiDeleteModal()">Hủy</button>
            <button type="submit" class="xl-btn-submit" style="background:#dc2626;border-color:#dc2626">Xác nhận xóa</button>
        </div>
    </form>
</div>
@endsection
