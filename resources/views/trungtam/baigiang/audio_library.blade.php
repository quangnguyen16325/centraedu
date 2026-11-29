@extends('trungtam.center_admin_master')
@section('title', 'Audio Library')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.al-nav{display:flex;gap:6px;margin-bottom:20px;background:#f1f5f9;border-radius:12px;padding:6px;overflow-x:auto;flex-wrap:nowrap;scrollbar-width:none;-ms-overflow-style:none;box-sizing:border-box}
.al-nav::-webkit-scrollbar{display:none}
.al-nav a{padding:9px 18px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none!important;color:#475569;transition:all .2s ease;white-space:nowrap;display:inline-flex;align-items:center;gap:8px}
.al-nav a:hover{background:#e2e8f0;color:#1e293b;text-decoration:none!important}
.al-nav a.active{background:#ffffff!important;color:var(--primary-color, #1E3A8A)!important;font-weight:700!important;box-shadow:0 4px 12px rgba(15,23,42,.08)!important}
.al-toolbar{display:flex;gap:12px;margin-bottom:20px;align-items:center;flex-wrap:wrap}
.al-toolbar input[type=text]{flex:1;min-width:200px;padding:10px 16px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px;transition:border .2s}
.al-toolbar input[type=text]:focus{outline:none;border-color:#3b82f6}
.al-toolbar select{padding:10px 14px;border:2px solid #e2e8f0;border-radius:12px;font-size:13px;background:#fff}
.al-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
.al-card{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06);transition:transform .2s,box-shadow .2s;border:1px solid #f1f5f9;padding:20px}
.al-card:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,.1)}
.al-card-top{display:flex;align-items:center;gap:14px;margin-bottom:12px}
.al-icon{width:56px;height:56px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.al-card h3{margin:0 0 4px;font-size:14px;font-weight:700;color:#1e293b;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.al-card-meta{font-size:11px;color:#94a3b8;display:flex;gap:8px;flex-wrap:wrap}
.al-player{margin-top:12px}
.al-player audio{width:100%;height:36px;border-radius:8px}
.al-actions{display:flex;gap:6px;margin-top:10px}
.al-actions a,.al-actions button{padding:6px 12px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:all .15s}
.al-act-play{background:#eff6ff;color:#2563eb}.al-act-play:hover{background:#2563eb;color:#fff}
.al-act-del{background:#fef2f2;color:#ef4444}.al-act-del:hover{background:#ef4444;color:#fff}
.al-act-edit{background:#f0fdf4;color:#16a34a}.al-act-edit:hover{background:#16a34a;color:#fff}
.al-empty{text-align:center;padding:60px 20px;color:#94a3b8}
.al-empty i{font-size:48px;margin-bottom:12px;display:block;opacity:.4}
.al-modal-overlay{display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);z-index:99999}
.al-modal{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:20px;width:92%;max-width:720px;max-height:90vh;display:none;flex-direction:column;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.3);z-index:100000}
.al-modal[style*="display: none"], .al-modal[style*="display:none"] {display:none!important}
#alFormStep, #audioForm {display:flex!important;flex-direction:column!important;flex:1!important;min-height:0!important;overflow:hidden!important;margin:0!important}
#alFormStep[style*="display: none"], #alFormStep[style*="display:none"] {display:none!important}
.al-picker{flex:1!important;min-height:0!important;overflow-y:auto!important;padding:32px 28px 24px;text-align:center}
.al-modal-head{padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-shrink:0!important}
.al-modal-head h2{margin:0;font-size:18px;font-weight:700;color:#1e293b}
.al-modal-close{background:none;border:none;font-size:20px;color:#94a3b8;cursor:pointer;padding:4px 8px;border-radius:8px}
.al-modal-body{padding:24px;flex:1!important;min-height:0!important;overflow-y:auto!important}
.al-field{margin-bottom:16px}
.al-field label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px}
.al-field input,.al-field textarea,.al-field select{width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;transition:border .2s;box-sizing:border-box}
.al-field input:focus,.al-field textarea:focus,.al-field select:focus{outline:none;border-color:#3b82f6}
.al-dropzone{border:2px dashed #cbd5e1;border-radius:14px;padding:36px 20px;text-align:center;cursor:pointer;transition:all .2s;background:#fafbff}
.al-dropzone:hover{border-color:#3b82f6;background:#eff6ff}
.al-dropzone i{font-size:36px;color:#3b82f6;margin-bottom:8px}
.al-dropzone p{margin:4px 0 0;font-size:13px;color:#64748b}
.al-dropzone .formats{font-size:11px;color:#94a3b8;margin-top:6px}
.al-row{display:flex;gap:12px}
.al-row .al-field{flex:1}
.al-modal-foot{padding:16px 24px;border-top:1px solid #f1f5f9;display:flex;justify-content:flex-end;gap:10px;flex-shrink:0!important;background:#fff!important}
.al-modal-foot button{padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all .15s}
.al-btn-cancel{background:#f1f5f9!important;color:#475569!important;border:1px solid #cbd5e1!important;border-radius:10px!important;padding:9px 22px!important;font-size:13px!important;font-weight:600!important;cursor:pointer!important;transition:all .2s ease!important;box-shadow:none!important;outline:none!important}
.al-btn-cancel:hover{background:#e2e8f0!important;color:#0f172a!important}
.al-btn-submit{background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:#fff}.al-btn-submit:hover{box-shadow:0 4px 15px rgba(37,99,235,.4)}
.al-progress{display:none;margin-top:12px;background:#f1f5f9;border-radius:10px;overflow:hidden;height:32px}
.al-progress-bar{height:100%;background:linear-gradient(90deg,#1d4ed8,#3b82f6);border-radius:10px;transition:width .3s;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;min-width:40px}
.al-progress-text{font-size:11px;color:#64748b;margin-top:4px;text-align:center}
.al-storage-note{border-radius:10px;padding:10px 14px;font-size:12px;margin-bottom:16px}
.al-picker{padding:32px 28px 24px;text-align:center}
.al-picker h2{font-size:22px;font-weight:800;color:#1e293b;margin:0 0 6px}
.al-picker>p{color:#64748b;font-size:13px;margin:0 0 28px}
.al-picker-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.al-pick-card{position:relative;border-radius:18px;padding:30px 20px 24px;cursor:pointer;transition:all .25s cubic-bezier(.4,0,.2,1);border:2px solid transparent;text-align:center;overflow:hidden}
.al-pick-card:hover{transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,0,0,.12)}
.al-pick-card .pick-icon{width:72px;height:72px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:34px;margin:0 auto 14px;transition:transform .3s}
.al-pick-card:hover .pick-icon{transform:scale(1.08)}
.al-pick-card h3{font-size:16px;font-weight:800;margin:0 0 4px}
.al-pick-card .pick-sub{font-size:11px;font-weight:600;letter-spacing:.3px;text-transform:uppercase;margin-bottom:10px}
.al-pick-card .pick-desc{font-size:12px;line-height:1.5;color:#64748b;margin:0}
.al-pick-r2{background:linear-gradient(145deg,#eff6ff,#dbeafe)}
.al-pick-r2:hover{border-color:#93c5fd}
.al-pick-r2 .pick-icon{background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:#fff;box-shadow:0 8px 24px rgba(29,78,216,.3)}
.al-pick-r2 h3{color:#1d4ed8}
.al-pick-r2 .pick-sub{color:#2563eb}
.al-pick-r2 .al-pick-badge{position:absolute;top:12px;right:12px;font-size:9px;font-weight:700;padding:3px 8px;border-radius:6px;background:#dbeafe;color:#1d4ed8;text-transform:uppercase;letter-spacing:.5px}
.al-pick-drive{background:linear-gradient(145deg,#f0fdf4,#dcfce7)}
.al-pick-drive:hover{border-color:#86efac}
.al-pick-drive .pick-icon{background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff;box-shadow:0 8px 24px rgba(22,163,74,.3)}
.al-pick-drive h3{color:#15803d}
.al-pick-drive .pick-sub{color:#16a34a}
.al-pick-public{background:linear-gradient(145deg,#eff6ff,#dbeafe)}
.al-pick-public:hover{border-color:#86efac}
.al-pick-public .pick-icon{background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff;box-shadow:0 8px 24px rgba(22,163,74,.3)}
.al-pick-public h3{color:#15803d}
.al-pick-public .pick-sub{color:#16a34a}
.al-back-btn{display:inline-flex;align-items:center;gap:6px;background:none;border:none;color:#64748b;font-size:12px;font-weight:600;cursor:pointer;padding:6px 12px;border-radius:8px;transition:all .15s;margin-right:auto}
.al-back-btn:hover{background:#f1f5f9;color:#1e293b}
</style>

@php
    $audioSubjectOptions = collect($subjects ?? [])->map(function ($subject) {
        return [
            'value' => (string)$subject->id,
            'label' => $subject->ten_monhoc,
        ];
    })->all();

    $audioCategoryOptions = collect($allCategories ?? [])->map(function ($category) {
        return [
            'value' => (string)$category->id,
            'label' => $category->ten,
        ];
    })->all();

    $audioSortOptions = [
        ['value' => 'created_at', 'label' => 'Mới nhất'],
        ['value' => 'ten', 'label' => 'Tên A-Z'],
        ['value' => 'duration_seconds', 'label' => 'Thời lượng'],
    ];

@endphp

<div class="center-management-responsive">

<div class="al-nav">
    <a href="/admincp/center/video-library">🎬 Video</a>
    <a href="/admincp/center/audio-library" class="active">🎵 Audio</a>
    <a href="/admincp/center/scorm-library">📦 SCORM</a>
    <a href="/admincp/center/xapi-library">🔗 xAPI</a>
</div>

<x-center.page-header
    title="Audio Library"
    description="Quản lý tư liệu audio bài giảng — Luyện nghe, Podcast, Audio lessons."
    icon="fa-volume-up"
    :badge="number_format($lectures->total())"
    action-label="Thêm Audio mới"
    action-icon="fa-plus-circle"
    action-on-click="openAudioModal()"
/>

<x-center.filter-bar
    action="/admincp/center/audio-library"
    id="al-filter-form"
    title="Bộ lọc"
    :collapsible="true"
    :default-collapsed="empty(array_filter([request('search'), request('monhoc_id'), request('category_id'), request('sort')]))"
    search-name="search"
    search-label="Tìm kiếm"
    :search-value="request('search') ?? ''"
    search-placeholder="Tìm tên audio, mô tả..."
    reset-url="/admincp/center/audio-library"
>
    <x-slot:fields>
        <x-center.form-select
            id="al-subject"
            name="monhoc_id"
            label="Môn học"
            placeholder="Tất cả môn học"
            :options="$audioSubjectOptions"
            :selected="(string)request('monhoc_id')"
        />
        <x-center.form-select
            id="al-category"
            name="category_id"
            label="Danh mục"
            placeholder="Tất cả danh mục"
            :options="$audioCategoryOptions"
            :selected="(string)request('category_id')"
        />
        <x-center.form-select
            id="al-sort"
            name="sort"
            label="Sắp xếp"
            :options="$audioSortOptions"
            :selected="(string)request('sort', 'created_at')"
            :show-placeholder="false"
        />
    </x-slot:fields>
</x-center.filter-bar>

@if($lectures->isEmpty())
<div class="al-empty"><i class="fa fa-music"></i><p>Chưa có audio nào.</p></div>
@else
<div class="al-grid">
    @foreach($lectures as $l)
    @php $dur = $l->duration_seconds ?? 0; @endphp
    <div class="al-card">
        <div class="al-card-top">
            <div class="al-icon">🎵</div>
            <div>
                <h3>{{ $l->ten }}</h3>
                <div class="al-card-meta">
                    <span>📘 {{ $l->ten_monhoc ?? 'Chưa gán' }}</span>
                    @if($dur > 0)<span>⏱ {{ floor($dur) }} phút</span>@endif
                    <span>🕐 {{ \Carbon\Carbon::parse($l->created_at)->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
        @if($l->url || $l->file_path)
        <div class="al-player"><audio controls preload="metadata"><source src="{{ $l->url ?: $l->file_path }}"></audio></div>
        @endif
        <div class="al-actions">
            @if($l->url || $l->file_path)<a href="{{ $l->url ?: $l->file_path }}" target="_blank" class="al-act-play">🎧 Nghe</a>@endif
            <a href="javascript:;" class="al-act-edit" onclick="editAudio({{ $l->id }})">✏️ Sửa</a>
            <button type="button" class="al-act-del" onclick="openAudioDeleteModal('/admincp/center/bai-giang/{{ $l->id }}/xoa', '{{ addslashes($l->ten ?? '') }}')">🗑 Xóa</button>
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:24px;display:flex;justify-content:center">{{ $lectures->appends(request()->query())->links() }}</div>
@endif

<div class="al-modal-overlay" id="audioOverlay"></div>
<div class="al-modal" id="audioModal" style="display:none">
    <div id="alPickerStep" class="al-picker">
        <h2>🎵 Chọn phương thức upload</h2>
        <p>Audio sẽ được lưu trữ và phân phối theo cách bạn chọn</p>
        <div class="al-picker-grid">
            <div class="al-pick-card al-pick-r2" onclick="alSelectStorage('r2_protected')">
                <span class="al-pick-badge">Khuyên dùng</span>
                <div class="pick-icon">🔒</div>
                <h3>R2 Protected</h3>
                <div class="pick-sub">Cloudflare R2</div>
                <p class="pick-desc">Audio được bảo vệ. Học viên nghe qua streaming, không thể tải xuống.</p>
            </div>
            <div class="al-pick-card al-pick-drive" onclick="alSelectStorage('google_drive')">
                <div class="pick-icon">☁️</div>
                <h3>Google Drive</h3>
                <div class="pick-sub">Drive Education</div>
                <p class="pick-desc">Lưu trên Google Drive Education. Xem qua Drive embed player.</p>
            </div>
            <div class="al-pick-card al-pick-public" onclick="alSelectStorage('public')">
                <div class="pick-icon">🌐</div>
                <h3>Public Link</h3>
                <div class="pick-sub">SoundCloud · URL</div>
                <p class="pick-desc">Paste link hoặc upload file công khai. Ai cũng có thể nghe.</p>
            </div>
        </div>
        <div style="margin-top:20px;text-align:right">
            <button type="button" class="al-btn-cancel" onclick="closeAudioModal()">Hủy</button>
        </div>
    </div>
    <div id="alFormStep" style="display:none">
    <div class="al-modal-head">
        <button type="button" class="al-back-btn" onclick="alBackToStep1()">← Đổi phương thức</button>
        <h2 id="alModalTitle">🎵 Upload Audio</h2>
        <button class="al-modal-close" onclick="closeAudioModal()">&times;</button>
    </div>
    <form method="POST" action="/admincp/center/bai-giang/them" enctype="multipart/form-data" id="audioForm" onsubmit="event.preventDefault(); doAudioUpload();">
    @csrf
    <input type="hidden" name="loai" value="audio">
    <input type="hidden" name="_redirect" value="/admincp/center/audio-library">
    <input type="hidden" name="storage_type" id="alStorageType" value="r2_protected">
    <div class="al-modal-body">
        <div id="al_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div id="alStorageNote" class="al-storage-note" style="background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af">🔒 Audio sẽ được bảo vệ — học viên chỉ nghe qua streaming</div>
        <div class="al-field" id="alUrlWrap" style="display:none">
            <label>🔗 Link audio (SoundCloud, URL trực tiếp)</label>
            <input type="text" name="url" placeholder="https://soundcloud.com/...">
            <div style="text-align:center;padding:8px 0;color:#94a3b8;font-size:11px">── hoặc upload file ──</div>
        </div>
        <div class="al-field">
            <label>📁 File audio</label>
            <div class="al-dropzone" onclick="document.getElementById('al_file').click()">
                <i class="fa fa-cloud-upload"></i>
                <p>Kéo thả hoặc <b>click để chọn</b></p>
                <div class="formats">.mp3, .wav, .ogg, .m4a — Tối đa 50MB</div>
            </div>
            <input type="file" name="file" id="al_file" accept="audio/*" style="display:none">
            <div id="al_fileInfo" style="display:none;background:#f8fafc;border-radius:10px;padding:10px 14px;margin-top:8px;font-size:12px;color:#334155">
                <span id="al_fi_name"></span> — <span id="al_fi_size"></span> <span id="al_fi_dur"></span>
            </div>
        </div>
        <div class="al-row">
            <div class="al-field"><label>📘 Môn học <span style="color:#ef4444">*</span></label><select name="monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="al-field"><label>📁 Danh mục</label><select name="category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="al-field"><label>📝 Tên audio <span style="color:#ef4444">*</span></label><input type="text" name="ten" required placeholder="VD: Bài nghe TOEIC Part 3"></div>
        <div class="al-row">
            <div class="al-field"><label>⏱ Thời lượng (giây)</label><input type="number" name="duration_seconds" id="al_durInput" min="0" value="0"></div>
            <div class="al-field"><label>📖 Mô tả</label><textarea name="mo_ta" rows="2" placeholder="Mô tả ngắn..."></textarea></div>
        </div>
        <div class="al-progress" id="al_progress"><div class="al-progress-bar" id="al_progressBar" style="width:0%">0%</div></div>
        <div class="al-progress-text" id="al_progressText" style="display:none"></div>
    </div>
    <div class="al-modal-foot">
        <button type="button" class="al-btn-cancel" id="al_cancelBtn" onclick="closeAudioModal()">Hủy</button>
        <button type="button" class="al-btn-submit" id="al_submitBtn" onclick="doAudioUpload()">🎵 Upload</button>
    </div>
    </form>
    </div>
</div>

<div class="al-modal-overlay" id="alEditOverlay"></div>
<div class="al-modal" id="alEditModal" style="display:none">
    <div class="al-modal-head">
        <h2 id="alEditTitle">✏️ Chỉnh sửa Audio</h2>
        <button class="al-modal-close" onclick="closeEditAudio()">&times;</button>
    </div>
    <div class="al-modal-body" id="alEditBody">
        <div id="alEd_errorBanner" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;font-size:12px;color:#b91c1c;margin-bottom:14px"></div>
        <div class="al-row">
            <div class="al-field"><label>📝 Tên audio <span style="color:#ef4444">*</span></label><input type="text" id="alEd_ten" required></div>
            <div class="al-field"><label>📖 Mô tả</label><textarea id="alEd_mo_ta" rows="2"></textarea></div>
        </div>
        <div class="al-row">
            <div class="al-field"><label>📘 Môn học</label><select id="alEd_monhoc_id"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div class="al-field"><label>📁 Danh mục</label><select id="alEd_category_id"><option value="">-- Chọn --</option>@foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <div class="al-row">
            <div class="al-field"><label>⏱ Thời lượng (giây)</label><input type="number" id="alEd_duration" min="0" value="0"></div>
            <div class="al-field"><label>🏷 Tags</label><input type="text" id="alEd_tags"></div>
        </div>
        <div class="al-row">
            <div class="al-field"><label>🖼 Thumbnail mới</label><input type="file" id="alEd_thumbnail" accept="image/*"></div>
            <div class="al-field"><label>📊 Trạng thái</label><select id="alEd_is_active"><option value="1">✅ Hoạt động</option><option value="0">❌ Tạm ẩn</option></select></div>
        </div>
        <input type="hidden" id="alEd_storage_type">
    </div>
    <div class="al-modal-foot">
        <button type="button" class="al-btn-cancel" onclick="closeEditAudio()">Hủy</button>
        <button type="button" class="al-btn-submit" id="alEditSubmitBtn" onclick="doEditAudioSubmit()">💾 Lưu thay đổi</button>
    </div>
</div>

</div>
@endsection
@section('scripts')
<script>
function setAudioFieldInvalid(input, errorMsg) {
    if (window.CenterValidation) {
        window.CenterValidation.showError(input, errorMsg);
    }
}

function openAudioModal() {
    let o = document.getElementById('audioOverlay'), m = document.getElementById('audioModal');
    document.body.appendChild(o); document.body.appendChild(m);
    document.getElementById('alPickerStep').style.display = 'block';
    document.getElementById('alFormStep').style.display = 'none';
    o.style.display = 'block'; m.style.display = 'flex';
}
function alSelectStorage(st) {
    document.getElementById('alStorageType').value = st;
    let note = document.getElementById('alStorageNote');
    let urlW = document.getElementById('alUrlWrap');
    let title = document.getElementById('alModalTitle');
    if(st==='r2_protected'){note.style.background='#eff6ff';note.style.borderColor='#bfdbfe';note.style.color='#1e40af';note.innerHTML='🔒 Audio sẽ được bảo vệ — học viên chỉ nghe qua streaming';urlW.style.display='none';title.textContent='🔒 Upload Audio — R2 Protected';}
    else if(st==='google_drive'){note.style.background='#f0fdf4';note.style.borderColor='#bbf7d0';note.style.color='#166534';note.innerHTML='☁️ Audio lưu trên Google Drive Education — xem qua Drive player';urlW.style.display='none';title.textContent='☁️ Upload Audio — Google Drive';}
    else{note.style.background='#f0fdf4';note.style.borderColor='#bbf7d0';note.style.color='#166534';note.innerHTML='🌐 Audio công khai — có thể paste link hoặc upload file';urlW.style.display='block';title.textContent='🌐 Thêm Audio — Public';}
    document.getElementById('alPickerStep').style.display = 'none';
    document.getElementById('alFormStep').style.display = 'flex';
}
function alBackToStep1() { document.getElementById('alFormStep').style.display='none'; document.getElementById('alPickerStep').style.display='block'; }
function closeAudioModal() { document.getElementById('audioOverlay').style.display='none'; document.getElementById('audioModal').style.display='none'; }

document.getElementById('al_file').addEventListener('change', function(e) {
    if(!e.target.files[0]) return;
    let f = e.target.files[0];
    let mb = (f.size/1024/1024).toFixed(2);
    document.getElementById('al_fi_name').textContent = f.name;
    document.getElementById('al_fi_size').textContent = mb + ' MB';
    document.getElementById('al_fileInfo').style.display = 'block';
    let audio = document.createElement('audio');
    audio.preload = 'metadata';
    audio.onloadedmetadata = function() {
        if(audio.duration && isFinite(audio.duration)) {
            let totalSec = Math.round(audio.duration);
            document.getElementById('al_durInput').value = totalSec;
            let mm = Math.floor(audio.duration/60), ss = Math.floor(audio.duration%60);
            document.getElementById('al_fi_dur').textContent = '| ⏱ ' + mm + ':' + (ss<10?'0':'') + ss;
        }
        URL.revokeObjectURL(audio.src);
    };
    audio.src = URL.createObjectURL(f);
    let nameInput = document.querySelector('#audioForm [name=ten]');
    if(!nameInput.value) nameInput.value = f.name.replace(/\.[^.]+$/,'').replace(/[_-]/g,' ');
});

let _alUploading = false;
function doAudioUpload() {
    if(_alUploading) return;
    let form = document.getElementById('audioForm');
    let tenInput = form.querySelector('[name=ten]');
    if(!tenInput || !tenInput.value.trim()) {
        setAudioFieldInvalid(tenInput, 'Vui lòng nhập tên audio bài giảng trước khi tiếp tục', 'al_errorBanner');
        return;
    }
    let fileInput = document.getElementById('al_file');
    let selectedFile = fileInput ? fileInput.files[0] : null;
    let storageType = document.getElementById('alStorageType').value;
    let urlVal = document.getElementById('alUrlField') ? document.getElementById('alUrlField').value.trim() : '';

    if (storageType === 'r2_protected' || storageType === 'google_drive') {
        if (!selectedFile) {
            let dropZone = document.getElementById('alDropZone');
            setAudioFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp audio để upload');
            return;
        }
    } else if (storageType === 'public') {
        if (!selectedFile && !urlVal) {
            let dropZone = document.getElementById('alDropZone');
            setAudioFieldInvalid(dropZone || fileInput, 'Vui lòng chọn tệp audio hoặc dán link URL');
            return;
        }
    }
    _alUploading = true;
    let btn = document.getElementById('al_submitBtn');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang upload...';
    document.getElementById('al_cancelBtn').style.display = 'none';
    let pDiv = document.getElementById('al_progress');
    let pBar = document.getElementById('al_progressBar');
    let pText = document.getElementById('al_progressText');
    pDiv.style.display = 'block'; pText.style.display = 'block';
    let formData = new FormData(form);
    let xhr = new XMLHttpRequest();
    let startTime = Date.now();
    xhr.upload.onprogress = function(e) {
        if(!e.lengthComputable) return;
        let pct = Math.round(e.loaded/e.total*100);
        pBar.style.width = pct+'%'; pBar.textContent = pct+'%';
        let elapsed = (Date.now()-startTime)/1000, speed = e.loaded/elapsed;
        let remaining = (e.total-e.loaded)/speed;
        let speedStr = speed>1048576?(speed/1048576).toFixed(1)+' MB/s':(speed/1024).toFixed(0)+' KB/s';
        pText.textContent = (e.loaded/1048576).toFixed(1)+'/'+(e.total/1048576).toFixed(1)+' MB • '+speedStr+' • ~'+Math.floor(remaining)+'s';
    };
    xhr.onload = function() {
        if(xhr.status>=200&&xhr.status<400) {
            pBar.style.width='100%'; pBar.textContent='✅ Hoàn thành!'; pBar.style.background='linear-gradient(90deg,#059669,#10b981)';
            setTimeout(function(){ window.location.href='/admincp/center/audio-library'; },1000);
        } else {
            pBar.style.background='#ef4444'; pBar.textContent='❌ Lỗi'; _alUploading=false; btn.disabled=false; btn.innerHTML='🎵 Upload'; document.getElementById('al_cancelBtn').style.display='';
            let banner = document.getElementById('al_errorBanner');
            if (banner) { banner.textContent = '⚠️ Upload audio thất bại. Vui lòng thử lại.'; banner.style.display = 'block'; }
        }
    };
    xhr.onerror = function() {
        pBar.style.background='#ef4444'; pBar.textContent='❌ Lỗi'; _alUploading=false; btn.disabled=false; btn.innerHTML='🎵 Upload'; document.getElementById('al_cancelBtn').style.display='';
        let banner = document.getElementById('al_errorBanner');
        if (banner) { banner.textContent = '⚠️ Lỗi kết nối tới máy chủ.'; banner.style.display = 'block'; }
    };
    xhr.open('POST', form.action);
    xhr.setRequestHeader('X-Requested-With','XMLHttpRequest');
    xhr.send(formData);
}
document.getElementById('audioOverlay').addEventListener('click', function(e) { if(e.target===this) closeAudioModal(); });
document.getElementById('alEditOverlay').addEventListener('click', function(e) { if(e.target===this) closeEditAudio(); });

let _alEditId = null;
let _alCsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function editAudio(id) {
    _alEditId = id;
    fetch('/admincp/center/bai-giang/'+id+'/json', {
        headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
    }).then(function(r) {
        if (!r.ok) throw new Error('Server error '+r.status);
        return r.json();
    }).then(function(d) {
        document.getElementById('alEd_ten').value = d.ten || '';
        document.getElementById('alEd_mo_ta').value = d.mo_ta || '';
        document.getElementById('alEd_monhoc_id').value = d.monhoc_id || '';
        document.getElementById('alEd_duration').value = d.duration_seconds || 0;
        document.getElementById('alEd_tags').value = d.tags || '';
        document.getElementById('alEd_is_active').value = d.is_active != null ? d.is_active : 1;
        document.getElementById('alEd_storage_type').value = d.storage_type || '';
        const catSel = document.getElementById('alEd_category_id');
        if (catSel) catSel.value = d.category_id || '';
        document.getElementById('alEditTitle').textContent = '✏️ ' + (d.ten || 'Chỉnh sửa Audio');
        const o = document.getElementById('alEditOverlay'), m = document.getElementById('alEditModal');
        document.body.appendChild(o); document.body.appendChild(m);
        o.style.display = 'block'; m.style.display = 'flex';
    }).catch(function(e) {
        let banner = document.getElementById('alEd_errorBanner');
        if (banner) { banner.textContent = '⚠️ Không thể tải thông tin audio: ' + e.message; banner.style.display = 'block'; }
    });
}

function closeEditAudio() {
    document.getElementById('alEditOverlay').style.display = 'none';
    document.getElementById('alEditModal').style.display = 'none';
    _alEditId = null;
}

function doEditAudioSubmit() {
    if (!_alEditId) return;
    let tenInput = document.getElementById('alEd_ten');
    if (!tenInput || !tenInput.value.trim()) {
        setAudioFieldInvalid(tenInput, 'Vui lòng nhập tên audio bài giảng', 'alEd_errorBanner');
        return;
    }
    const fd = new FormData();
    fd.append('_token', _alCsrfToken);
    fd.append('ten', tenInput.value);
    fd.append('mo_ta', document.getElementById('alEd_mo_ta').value || '');
    fd.append('loai', 'audio');
    fd.append('monhoc_id', document.getElementById('alEd_monhoc_id').value || '');
    fd.append('duration_seconds', document.getElementById('alEd_duration').value || '0');
    fd.append('tags', document.getElementById('alEd_tags').value || '');
    fd.append('is_active', document.getElementById('alEd_is_active').value);
    fd.append('storage_type', document.getElementById('alEd_storage_type').value);
    fd.append('_redirect', '/admincp/center/audio-library');
    const catSel = document.getElementById('alEd_category_id');
    if (catSel) fd.append('category_id', catSel.value || '');
    const thumbInput = document.getElementById('alEd_thumbnail');
    if (thumbInput && thumbInput.files[0]) fd.append('thumbnail', thumbInput.files[0]);

    const btn = document.getElementById('alEditSubmitBtn');
    btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
    const xhr = new XMLHttpRequest();
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 400) {
            try {
                const res = JSON.parse(xhr.responseText);
                if (res.success) {
                    closeEditAudio();
                    setTimeout(function() { window.location.href = res.redirect || '/admincp/center/audio-library'; }, 500);
                } else {
                    let banner = document.getElementById('alEd_errorBanner');
                    if (banner) { banner.textContent = '⚠️ ' + (res.message || 'Lỗi cập nhật'); banner.style.display = 'block'; }
                    btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
                }
            } catch(pe) { window.location.reload(); }
        } else {
            let banner = document.getElementById('alEd_errorBanner');
            if (banner) { banner.textContent = '⚠️ Lỗi máy chủ (' + xhr.status + ')'; banner.style.display = 'block'; }
            btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
        }
    };
    xhr.onerror = function() {
        let banner = document.getElementById('alEd_errorBanner');
        if (banner) { banner.textContent = '⚠️ Lỗi kết nối tới máy chủ'; banner.style.display = 'block'; }
        btn.disabled = false; btn.innerHTML = '💾 Lưu thay đổi';
    };
    xhr.open('POST', '/admincp/center/bai-giang/'+_alEditId+'/sua');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.send(fd);
}

function openAudioDeleteModal(deleteUrl, title) {
    document.getElementById('audioDeleteForm').action = deleteUrl;
    document.getElementById('audioDeleteTitle').textContent = '"' + title + '"';
    document.getElementById('audioDeleteOverlay').classList.add('show');
    document.getElementById('audioDeleteModal').style.display = 'block';
}

function closeAudioDeleteModal() {
    document.getElementById('audioDeleteOverlay').classList.remove('show');
    document.getElementById('audioDeleteModal').style.display = 'none';
}
</script>

<div class="al-modal-overlay" id="audioDeleteOverlay" onclick="closeAudioDeleteModal()"></div>
<div class="al-modal" id="audioDeleteModal" style="display:none;max-width:480px">
    <div class="al-modal-head" style="background:#fef2f2;border-bottom:1px solid #fee2e2">
        <h2 style="color:#dc2626"><i class="fa fa-exclamation-triangle"></i> Xác nhận xóa Audio</h2>
        <button class="al-modal-close" onclick="closeAudioDeleteModal()">&times;</button>
    </div>
    <form id="audioDeleteForm" method="POST" action="">
        @csrf
        <div style="padding:24px;text-align:center">
            <p style="font-size:15px;color:#1e293b">Bạn có chắc chắn muốn xóa bài giảng Audio <strong id="audioDeleteTitle" style="color:#dc2626"></strong>?</p>
            <p style="font-size:13px;color:#64748b;margin-top:6px">Hành động này không thể hoàn tác.</p>
        </div>
        <div class="al-modal-foot">
            <button type="button" class="al-btn-cancel" onclick="closeAudioDeleteModal()">Hủy</button>
            <button type="submit" class="al-btn-submit" style="background:#dc2626;border-color:#dc2626">Xác nhận xóa</button>
        </div>
    </form>
</div>
@endsection
