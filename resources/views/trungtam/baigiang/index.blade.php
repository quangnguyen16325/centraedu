@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.bg-header{background:linear-gradient(135deg,#f43f5e,#e11d48);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px;box-shadow:0 8px 24px rgba(244,63,94,.25)}
.bg-tabs{display:flex;gap:6px;margin-bottom:16px;flex-wrap:wrap}
.bg-tab{padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;border:1px solid #e2e8f0;cursor:pointer;text-decoration:none;color:#64748b;background:#fff;transition:all .15s}
.bg-tab:hover{border-color:#f43f5e;color:#f43f5e}
.bg-tab.active{background:#f43f5e;color:#fff;border-color:#f43f5e}

.bg-inline-form{background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:20px;overflow:hidden;display:none}
.bg-inline-form.show{display:block}
.bg-inline-form-header{background:linear-gradient(135deg,#f43f5e,#e11d48);color:#fff;padding:12px 20px;font-size:14px;font-weight:700}
.bg-inline-form-body{padding:20px}
.bg-inline-form .form-group{margin-bottom:14px}
.bg-inline-form .form-group label{font-size:13px;font-weight:500;color:#374151;margin-bottom:4px}
.bg-inline-form .form-group label span{color:#ef4444}
.bg-inline-form .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;transition:border-color .2s}
.bg-inline-form .form-control:focus{border-color:#f43f5e;box-shadow:0 0 0 3px rgba(244,63,94,.1)}
.bg-inline-form textarea.form-control{min-height:70px}
.bg-inline-buttons{display:flex;justify-content:flex-end;gap:8px;padding:0 20px 16px}
.bg-inline-buttons .btn{border-radius:10px;padding:8px 18px;font-size:13px;font-weight:600}
.bg-upload-alt{color:#3b82f6;font-size:12px;cursor:pointer;margin-top:4px;display:inline-flex;align-items:center;gap:4px}
.bg-upload-alt:hover{text-decoration:underline}
.bg-danh-muc-add{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:4px;background:#10b981;color:#fff;font-size:11px;cursor:pointer;margin-left:4px;border:none}

.bg-filter{background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:10px 16px;margin-bottom:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.bg-filter input,.bg-filter select{border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px}
.bg-filter-status{display:flex;gap:8px;align-items:center;margin-left:auto}
.bg-status-dot{width:14px;height:14px;border-radius:50%;cursor:pointer;border:2px solid #e2e8f0}
.bg-status-dot.green{background:#10b981}
.bg-status-dot.red{background:#ef4444}

.bg-row{display:flex;align-items:center;gap:16px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 16px;margin-bottom:10px;transition:all .2s}
.bg-row:hover{border-color:#fda4af;box-shadow:0 2px 10px rgba(244,63,94,.08)}
.bg-thumb{width:120px;height:80px;border-radius:10px;background:linear-gradient(135deg,#fef2f2,#fee2e2);display:flex;align-items:center;justify-content:center;font-size:28px;position:relative;flex-shrink:0;overflow:hidden}
.bg-thumb img{width:100%;height:100%;object-fit:cover}
.bg-thumb .bg-duration{position:absolute;bottom:4px;right:4px;background:rgba(0,0,0,.75);color:#fff;font-size:10px;font-weight:700;padding:2px 6px;border-radius:4px}
.bg-thumb .bg-play{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:32px;height:32px;background:rgba(255,255,255,.9);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;color:#f43f5e;opacity:0;transition:opacity .2s}
.bg-row:hover .bg-play{opacity:1}
.bg-info{flex:1;min-width:0}
.bg-title{font-size:14px;font-weight:600;color:#1e293b;margin-bottom:4px}
.bg-meta{font-size:11px;color:#94a3b8;display:flex;gap:10px;flex-wrap:wrap}
.bg-type-badge{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:2px 8px;border-radius:6px;display:inline-block;margin-bottom:4px}
.bg-type-video{background:#fee2e2;color:#dc2626}
.bg-type-audio{background:#dbeafe;color:#2563eb}
.bg-type-scorm{background:#dcfce7;color:#16a34a}
.bg-type-xapi{background:#ede9fe;color:#7c3aed}
.bg-usage{font-size:11px;color:#94a3b8;text-align:right;flex-shrink:0}
.bg-actions{display:flex;gap:4px;flex-shrink:0}
.bg-actions .btn-xs{border-radius:6px}

.bg-thumb-video{background:linear-gradient(135deg,#fff1f2,#ffe4e6);color:#f43f5e}
.bg-thumb-audio{background:linear-gradient(135deg,#eff6ff,#dbeafe);color:#3b82f6}
.bg-thumb-scorm{background:linear-gradient(135deg,#f0fdf4,#dcfce7);color:#10b981}
.bg-thumb-xapi{background:linear-gradient(135deg,#f5f3ff,#ede9fe);color:#8b5cf6}

.bg-preview-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.75);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.bg-preview-overlay.show{display:flex!important}
.bg-preview-box{background:#fff;border-radius:16px;width:95%;max-width:1000px;max-height:95vh;display:flex;flex-direction:column;box-shadow:0 20px 60px rgba(0,0,0,.4);position:relative;animation:popIn .3s ease-out}
.bg-preview-header{display:flex;justify-content:space-between;align-items:center;padding:16px 24px;border-bottom:1px solid #e2e8f0;flex-shrink:0}
.bg-preview-header h5{margin:0;font-size:15px;font-weight:600;color:#1e293b}
.bg-preview-close{background:none;border:none;font-size:22px;cursor:pointer;color:#94a3b8;padding:0}
.bg-preview-body{flex:1;overflow-y:auto;padding:24px;background:#f8fafc;position:relative}
.bg-preview-body iframe {width:100%;height:75vh;border:none;border-radius:8px;}
.bg-preview-body img, .bg-preview-body video {max-width:100%;height:auto;border-radius:8px;max-height: 80vh; object-fit: contain; margin: 0 auto; display: block;}
@keyframes popIn { from {opacity:0;transform:scale(0.95)} to {opacity:1;transform:scale(1)} }

@media(max-width:768px){
    .bg-header{padding:16px;border-radius:12px}
    .bg-header h3{font-size:16px}
    .bg-header p{font-size:11px}
    .bg-tabs{gap:4px}
    .bg-tab{padding:5px 10px;font-size:11px}
    .bg-filter{flex-direction:column;gap:6px}
    .bg-filter input{width:100%}
    .bg-filter-status{margin-left:0}
    .bg-row{flex-wrap:wrap;padding:10px;gap:10px}
    .bg-thumb{width:80px;height:56px;border-radius:8px}
    .bg-thumb .bg-play{width:24px;height:24px;font-size:10px}
    .bg-info{min-width:calc(100% - 96px)}
    .bg-title{font-size:13px}
    .bg-meta{font-size:10px;gap:6px}
    .bg-usage{display:none}
    .bg-actions{width:100%;justify-content:flex-end;border-top:1px solid #f1f5f9;padding-top:8px}
    .bg-inline-form-body .row .col-md-4,.bg-inline-form-body .row .col-md-8{width:100%;padding:0 15px}
}
@media(max-width:480px){
    .bg-header{padding:12px}
    .bg-row{padding:8px}
    .bg-thumb{width:60px;height:42px}
    .bg-info{min-width:calc(100% - 76px)}
    .bg-title{font-size:12px}
    .bg-meta span:nth-child(n+3){display:none}
}
.lrn-watermark {
    position: absolute;
    z-index: 2147483647;
    color: rgba(255, 255, 255, 0.4);
    background: rgba(0,0,0,0.3);
    border-radius: 4px;
    font-size: 14px;
    font-weight: 700;
    pointer-events: none;
    white-space: nowrap;
    padding: 4px 10px;
    transition: all 1s ease-in-out;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
}
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        title="Bài giảng đa phương tiện"
        description="Video, Audio, SCORM, xAPI"
        icon="fa-play-circle"
        action-label="Thêm mới"
        action-icon="fa-plus"
        action-on-click="toggleInlineForm()"
    />

    <div class="bg-inline-form {{ $errors->any() ? 'show' : '' }}" id="inlineForm">
        @php $activeLectureType = in_array(request('loai'), ['video', 'audio', 'scorm', 'xapi']) ? request('loai') : 'video'; @endphp
        <form action="/admincp/center/bai-giang/them" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-inline-form-header" id="formHeader">
                <span id="formHeaderText">Thêm mới {{ $activeLectureType === 'scorm' ? 'SCORM' : ($activeLectureType === 'xapi' ? 'xAPI' : $activeLectureType) }}</span>
            </div>
            <div class="bg-inline-form-body">
                <div class="form-group">
                    <label>Loại bài giảng</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:4px">
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:12px;font-weight:500;transition:all .15s" class="type-radio-label {{ $activeLectureType === 'video' ? 'active' : '' }}" data-type="video">
                            <input type="radio" name="loai" value="video" {{ $activeLectureType === 'video' ? 'checked' : '' }} style="display:none"> 🎬 Video
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:12px;font-weight:500;transition:all .15s" class="type-radio-label {{ $activeLectureType === 'audio' ? 'active' : '' }}" data-type="audio">
                            <input type="radio" name="loai" value="audio" {{ $activeLectureType === 'audio' ? 'checked' : '' }} style="display:none"> 🎵 Audio
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:12px;font-weight:500;transition:all .15s" class="type-radio-label {{ $activeLectureType === 'scorm' ? 'active' : '' }}" data-type="scorm">
                            <input type="radio" name="loai" value="scorm" {{ $activeLectureType === 'scorm' ? 'checked' : '' }} style="display:none"> 📦 SCORM
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:12px;font-weight:500;transition:all .15s" class="type-radio-label {{ $activeLectureType === 'xapi' ? 'active' : '' }}" data-type="xapi">
                            <input type="radio" name="loai" value="xapi" {{ $activeLectureType === 'xapi' ? 'checked' : '' }} style="display:none"> 🔗 xAPI
                        </label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label id="nameLabel">Tên bài giảng <span class="text-danger">*</span></label>
                            <input type="text" name="ten" class="form-control" placeholder="Tên bài giảng ..." required id="bgTen">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="3" placeholder="Mô tả bài giảng">{{ old('mo_ta') }}</textarea>
                </div>

                <div class="form-group" id="urlField">
                    <label id="urlLabel">Tải file hoặc link dẫn tới video</label>
                    <input type="text" name="url" id="urlInput" class="form-control" placeholder="Link video (YouTube/Vimeo/URL trực tiếp)" value="{{ old('url') }}">
                    <div class="bg-upload-alt" onclick="document.getElementById('fileUpload').click()" id="altUploadBtn">
                        <i class="fa fa-cloud-upload"></i> Hoặc tải lên file
                    </div>
                </div>

                <div class="form-group" id="fileField" style="display:none">
                    <label id="fileLabel">Tải file <span>*</span></label>
                    <input type="file" name="file" id="fileUpload" class="form-control" accept="video/*,.mp4,.mov,.avi,.mkv,.webm">
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px">
                        <span id="fileHint">Video: .mp4, .mov, .avi, .mkv, .webm</span>
                    </div>
                    <div id="altUrlWrapper" style="margin-top:6px">
                        <label style="font-size:12px;color:#64748b">Hoặc nhập link:</label>
                        <input type="text" name="alt_url" class="form-control" placeholder="Link audio/SCORM trực tiếp" style="margin-top:2px">
                    </div>
                </div>

                <div id="fileSelectedDisplay" style="display:none; margin-top:-10px; margin-bottom:14px; padding:10px 14px; background:#f1f5f9; border-radius:10px; font-size:13px; color:#334155; border:1px dashed #cbd5e1; align-items:center;">
                    <i class="fa fa-file-video-o" style="color:#f43f5e; margin-right:8px; font-size:16px;"></i>
                    <div style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        <strong id="fileNameSpan">filename.mp4</strong>
                        <div id="fileSizeSpan" style="font-size:11px; color:#64748b; margin-top:2px;"></div>
                    </div>
                    <button type="button" onclick="clearFileSelection()" style="background:none;border:none;color:#ef4444;cursor:pointer;padding:4px;" title="Xóa file đã chọn">
                        <i class="fa fa-times"></i>
                    </button>
                    <div id="fileWarningSpan" style="width:100%; font-size:11px; color:#ef4444; margin-top:4px; display:none; padding:8px; background:#fef2f2; border:1px solid #fecaca; border-radius:6px;">
                        ⚠️ Kích thước file lớn. Cấu hình upload_max_filesize hiện tại là 2MB. Vui lòng chọn file dưới đính kèm dưới 2MB.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Thời lượng (phút)</label>
                            <input type="number" name="duration_seconds" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    @if(isset($categories) && $categories->isNotEmpty())
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Danh mục nội dung</label>
                            <select name="category_id" class="form-control" id="bgCategorySelect" data-selected="{{ old('category_id') }}">
                                <option value="">-- Không phân loại --</option>
                            </select>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="is_active" class="form-control">
                                <option value="1">✅ Hoạt động</option>
                                <option value="0">⛔ Tắt</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" id="storageTypeWrapper">
                        <div class="form-group">
                            <label>Loại lưu trữ video <small style="color:#94a3b8">(chỉ áp dụng khi upload file)</small></label>
                            <select name="storage_type" id="storageTypeSelect" class="form-control">
                                <option value="r2_protected" selected>🔒 R2 Protected (học viên xem qua streaming)</option>
                                <option value="google_drive">☁️ Google Drive (Education)</option>
                                <option value="public">🌐 Public Storage (link trực tiếp)</option>
                            </select>
                        </div>
                    </div>
            </div>
        </div>

        <div class="bg-inline-buttons">
            <button type="button" class="btn btn-default" onclick="toggleInlineForm()">✕ Hủy</button>
            <button type="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#f43f5e,#e11d48);border:none">
                <i class="fa fa-save"></i> Lưu
            </button>
        </div>
    </form>
</div>

    <div class="bg-tabs">
        <a href="/admincp/center/bai-giang" class="bg-tab {{ !request('loai') ? 'active' : '' }}">Tất cả ({{ $total_count }})</a>
        <a href="/admincp/center/video-library" class="bg-tab {{ request('loai')=='video' ? 'active' : '' }}">🎬 Video ({{ $video_count }})</a>
        <a href="/admincp/center/audio-library" class="bg-tab {{ request('loai')=='audio' ? 'active' : '' }}">🎵 Audio ({{ $audio_count }})</a>
        <a href="/admincp/center/scorm-library" class="bg-tab {{ request('loai')=='scorm' ? 'active' : '' }}">📦 SCORM ({{ $scorm_count }})</a>
        <a href="/admincp/center/xapi-library" class="bg-tab {{ request('loai')=='xapi' ? 'active' : '' }}">🔗 xAPI ({{ $xapi_count }})</a>
    </div>

    @if(request('loai') === 'video')
    @php $sc = $storageCounts ?? []; @endphp
    <div style="display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap">
        <a href="?loai=video" class="bg-tab {{ !request('storage_type') ? 'active' : '' }}" style="font-size:11px;padding:4px 12px">
            📁 Tất cả ({{ array_sum($sc) }})
        </a>
        <a href="?loai=video&storage_type=r2_protected" class="bg-tab {{ request('storage_type')=='r2_protected' ? 'active' : '' }}" style="font-size:11px;padding:4px 12px">
            🔒 R2 Protected ({{ $sc['r2_protected'] ?? 0 }})
        </a>
        <a href="?loai=video&storage_type=google_drive" class="bg-tab {{ request('storage_type')=='google_drive' ? 'active' : '' }}" style="font-size:11px;padding:4px 12px">
            ☁️ Google Drive ({{ $sc['google_drive'] ?? 0 }})
        </a>
        <a href="?loai=video&storage_type=public" class="bg-tab {{ request('storage_type')=='public' ? 'active' : '' }}" style="font-size:11px;padding:4px 12px">
            🌐 Public ({{ $sc['public'] ?? 0 }})
        </a>
    </div>
    @endif

    <form id="filterForm" method="GET" action="{{ url()->current() }}">
        @if(request('loai'))
            <input type="hidden" name="loai" value="{{ request('loai') }}">
        @endif
        @if(request('storage_type'))
            <input type="hidden" name="storage_type" value="{{ request('storage_type') }}">
        @endif
        <div class="bg-filter">
            <input type="text" name="search" id="bgSearch" value="{{ request('search') }}" placeholder="🔍 Tìm kiếm ..." style="flex:1;min-width:200px">

            <div class="bg-filter-status">
                Trạng thái:
                <select name="is_active" onchange="document.getElementById('filterForm').submit()" style="border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px;min-width:120px">
                    <option value="">Tất cả</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>✅ Hoạt động</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>⛔ Tắt</option>
                </select>
            </div>
            <div style="display:flex;align-items:center;gap:6px">
                <span style="font-size:12px;color:#94a3b8">Môn học:</span>
                <select name="monhoc_id" onchange="document.getElementById('filterForm').submit()" style="border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px;min-width:130px">
                    <option value="">Tất cả</option>
                    @foreach($subjects ?? [] as $subject)
                        <option value="{{ $subject->id }}" {{ request('monhoc_id') == $subject->id ? 'selected' : '' }}>{{ $subject->ten_monhoc }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;align-items:center;gap:6px">
                <span style="font-size:12px;color:#94a3b8">Danh mục:</span>
                <select name="category_id" onchange="document.getElementById('filterForm').submit()" style="border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px;min-width:130px">
                    <option value="">Tất cả</option>
                    @foreach($allCategories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->ten }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex;align-items:center;gap:6px">
                <span style="font-size:12px;color:#94a3b8">Sắp xếp:</span>
                <select name="sort" onchange="document.getElementById('filterForm').submit()" style="border:1px solid #e2e8f0;border-radius:8px;padding:6px 10px;font-size:13px">
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="ten" {{ request('sort') == 'ten' ? 'selected' : '' }}>Tên A-Z</option>
                    <option value="view_count" {{ request('sort') == 'view_count' ? 'selected' : '' }}>Lượt xem</option>
                </select>
            </div>

            <button type="button" class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('advancedFilter').classList.toggle('show')">
                <i class="fa fa-sliders"></i> Lọc nâng cao
            </button>
            <button type="submit" class="btn btn-xs" style="display:none"></button>

            @if(request('search') || request('is_active') != '' || request('sort') || request('monhoc_id'))
                <a href="?loai={{ request('loai') }}" class="btn btn-xs btn-danger" style="border-radius:6px" title="Reset">
                    <i class="fa fa-times"></i> Reset
                </a>
            @endif
        </div>

        <div id="advancedFilter" class="bg-inline-form" style="display: {{ request('monhoc_id') ? 'block' : 'none' }}; margin-bottom: 16px;">
            <div class="bg-inline-form-body" style="padding: 15px;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="font-size:12px;font-weight:600;margin-bottom:4px">Môn học</label>
                        <select name="monhoc_id" class="form-control" onchange="document.getElementById('filterForm').submit()">
                            <option value="">-- Tất cả môn học --</option>
                            @foreach($subjects ?? [] as $subject)
                                <option value="{{ $subject->id }}" {{ request('monhoc_id') == $subject->id ? 'selected' : '' }}>{{ $subject->ten_monhoc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div style="font-size:12px;color:#94a3b8;margin-bottom:10px">Tổng số <strong>{{ $lectures->total() }}</strong> bản ghi</div>

    @forelse($lectures as $l)
    <div class="bg-row" data-name="{{ strtolower($l->ten) }}">
        <div class="bg-thumb {{ 'bg-thumb-' . $l->loai }}">
            @if($l->loai == 'video')
                @if($l->url && (str_contains($l->url, 'youtube') || str_contains($l->url, 'youtu.be')))
                @php
                    preg_match('/(?:v=|\/embed\/|\.be\/)([a-zA-Z0-9_-]+)/', $l->url, $m);
                    $ytId = $m[1] ?? '';
                @endphp
                    @if($ytId)
                    <img src="https://img.youtube.com/vi/{{ $ytId }}/mqdefault.jpg" alt="">
                    @else
                    <i class="fa fa-play-circle" style="color:#f43f5e"></i>
                    @endif
                @else
                <i class="fa fa-play-circle" style="color:#f43f5e"></i>
                @endif
                <div class="bg-play"><i class="fa fa-play"></i></div>
            @elseif($l->loai == 'audio')
                <i class="fa fa-music"></i>
            @elseif($l->loai == 'scorm')
                <i class="fa fa-archive"></i>
            @else
                🔗
            @endif
            @if($l->duration_seconds)
            <span class="bg-duration">{{ floor($l->duration_seconds / 60) }}:{{ str_pad($l->duration_seconds % 60, 2, '0', STR_PAD_LEFT) }}</span>
            @endif
        </div>

        <div class="bg-info">
            <span class="bg-type-badge bg-type-{{ $l->loai }}">{{ strtoupper($l->loai) }}</span>
            <div class="bg-title">{{ $l->ten }}</div>
            @if($l->mo_ta)
            <div style="font-size:12px;color:#64748b;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.4">
                {{ $l->mo_ta }}
            </div>
            @endif
            <div class="bg-meta">
                @if($l->ten_monhoc)<span>📘 {{ $l->ten_monhoc }}</span>@else<span>📘 Chưa có môn học</span>@endif
                @if($l->ten_danhmuc ?? null)<span>🏷️ {{ $l->ten_danhmuc }}</span>@endif
                <span>👤 {{ $l->created_by ?: 'Admin' }}</span>
                <span>🕐 {{ $l->created_at ? \Carbon\Carbon::parse($l->created_at)->format('H:i:s d/m/Y') : '—' }}</span>
                @if(($l->storage_type ?? 'public') === 'r2_protected')
                    <span style="background:#fef3c7;color:#d97706;padding:1px 8px;border-radius:12px;font-size:10px;font-weight:700">🔒 PROTECTED</span>
                @elseif(($l->storage_type ?? '') === 'google_drive')
                    <span style="background:#dbeafe;color:#2563eb;padding:1px 8px;border-radius:12px;font-size:10px;font-weight:700">☁️ GOOGLE DRIVE</span>
                @else
                    <span style="background:#dcfce7;color:#16a34a;padding:1px 8px;border-radius:12px;font-size:10px;font-weight:700">🌐 PUBLIC</span>
                @endif
            </div>
        </div>

        <div class="bg-usage">
            <div style="font-size:14px;color:#64748b"><i class="fa fa-eye"></i> {{ $l->view_count }}</div>
            <div style="font-size:10px">Đã sử dụng</div>
        </div>

        <div class="bg-actions">
            @php $mediaPath = $l->url ?: $l->file_path; @endphp

            @php $isProtected = ($l->storage_type ?? 'public') === 'r2_protected'; @endphp
            @php $isDrive = ($l->storage_type ?? '') === 'google_drive'; @endphp

            @if($isProtected || $isDrive || $mediaPath)
            <button type="button" class="btn btn-xs btn-warning" style="border-radius:6px" title="Xem trước"
                onclick="previewMedia({{ json_encode($l->ten ?? '') }}, '{{ $l->loai }}', {{ json_encode($mediaPath ?? '') }}, {{ $l->id }}, {{ $isProtected ? 'true' : 'false' }}, '{{ $l->storage_type ?? 'public' }}')">
                <i class="fa fa-eye"></i>
            </button>
            @endif

            <a href="/admincp/center/bai-giang/{{ $l->id }}/sua" target="_blank" class="btn btn-xs btn-info" style="border-radius:6px" title="Sửa">
                <i class="fa fa-pencil"></i>
            </a>
            <form action="/admincp/center/bai-giang/{{ $l->id }}/xoa" method="POST" onsubmit="return confirm('Xóa bài giảng này?')" style="display:inline">
                @csrf
                <button class="btn btn-xs btn-danger" style="border-radius:6px" title="Xóa"><i class="fa fa-trash"></i></button>
            </form>
            @if($l->is_active)
            <span style="width:10px;height:10px;border-radius:50%;background:#10b981;display:inline-block;margin-left:4px" title="Hoạt động"></span>
            @else
            <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block;margin-left:4px" title="Tắt"></span>
            @endif
        </div>
    </div>
    @empty
    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px;text-align:center;color:#94a3b8">
        <i class="fa fa-play-circle" style="font-size:48px;display:block;margin-bottom:12px;color:#fda4af"></i>
        Chưa có bài giảng nào
    </div>
    @endforelse

    @if(method_exists($lectures, 'links'))
    <div style="margin-top:20px;display:flex;justify-content:center">
        {{ $lectures->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

<div class="bg-preview-overlay" id="previewOverlay" onclick="closePreview(event)">
    <div class="bg-preview-box">
        <div class="bg-preview-header">
            <h5 id="previewTitle">Preview</h5>
            <div style="display:flex;gap:8px;align-items:center">
                <div id="previewModeToggle" style="display:none;gap:6px">
                    <button id="btnModeStream" onclick="switchPreviewMode('stream')"
                        style="padding:5px 12px;border-radius:8px;border:1.5px solid #6366f1;background:#ede9fe;color:#6366f1;font-size:12px;font-weight:600;cursor:pointer">
                        🔒 Streaming
                    </button>
                    <button id="btnModeDirect" onclick="switchPreviewMode('direct')"
                        style="padding:5px 12px;border-radius:8px;border:1.5px solid #e2e8f0;background:#fff;color:#64748b;font-size:12px;font-weight:600;cursor:pointer">
                        🔗 Link gốc
                    </button>
                </div>
                <button class="bg-preview-close" onclick="closePreview()">&#215;</button>
            </div>
        </div>
        <div class="bg-preview-body" id="previewBody"></div>
    </div>
</div>

<script>
(function() {
    const mockApi = {
        Initialize: () => "true", LMSInitialize: () => "true",
        Terminate: () => "true", LMSFinish: () => "true",
        GetValue: (k) => "", LMSGetValue: (k) => "",
        SetValue: (k, v) => "true", LMSSetValue: (k, v) => "true",
        Commit: () => "true", LMSCommit: () => "true",
        GetLastError: () => 0, LMSGetLastError: () => 0,
        GetErrorString: () => "No error", LMSGetErrorString: () => "No error",
        GetDiagnostic: () => "Diagnostic info", LMSGetDiagnostic: () => "Diagnostic info"
    };
    window.API = mockApi;
    window.API_1484_11 = mockApi;
})();

let categoryOptionsByType = @json(collect($categoryOptionsByType ?? [])->map(fn($items) => collect($items)->map(fn($cat) => ['id' => $cat->id, 'ten' => $cat->ten])->values())->toArray());
let initialLectureType = @json($activeLectureType ?? 'video');

function toggleInlineForm() {
    let form = document.getElementById('inlineForm');
    form.classList.toggle('show');

    if (form.classList.contains('show')) {
        form.querySelector('form').action = '/admincp/center/bai-giang/them';
        form.querySelector('form').reset();
        applyLectureType(initialLectureType, '');
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function renderCategoryOptions(type, selectedValue) {
    let select = document.getElementById('bgCategorySelect');

    if (!select) return;

    let normalizedType = ['video', 'audio', 'scorm', 'xapi'].indexOf(type) >= 0 ? type : 'video';
    let options = categoryOptionsByType[normalizedType] || [];
    let html = '<option value="">-- Khong phan loai --</option>';

    options.forEach(function(option) {
        let selected = String(selectedValue || '') === String(option.id) ? ' selected' : '';
        html += '<option value="' + option.id + '"' + selected + '>' + option.ten + '</option>';
    });

    select.innerHTML = html;
}

function applyLectureType(type, selectedCategoryId) {
    document.querySelectorAll('.type-radio-label').forEach(function(l) {
        l.classList.remove('active');
        l.style.borderColor = '#e2e8f0';
        l.style.background = '#fff';

        if (l.dataset.type === type) {
            l.classList.add('active');
            l.style.borderColor = '#f43f5e';
            l.style.background = '#fef2f2';
            l.querySelector('input').checked = true;
        }
    });

    let headers = { video: 'Thêm mới video', audio: 'Thêm mới audio', scorm: 'Thêm SCORM', xapi: 'Thêm xAPI' };
    let nameLabels = { video: 'Tên video', audio: 'Tên audio', scorm: 'Tên SCORM', xapi: 'Tên xAPI' };
    document.getElementById('formHeaderText').textContent = headers[type] || 'Thêm mới';
    document.getElementById('nameLabel').innerHTML = (nameLabels[type] || 'Tên') + ' <span>*</span>';

    if (type === 'video') {
        document.getElementById('urlField').style.display = '';
        document.getElementById('fileField').style.display = 'none';
        document.getElementById('urlLabel').textContent = 'Link video hoặc tải file video lên';
        document.getElementById('urlInput').placeholder = 'Link video (YouTube/Video/URL trực tiếp)';
        document.getElementById('altUploadBtn').style.display = '';
        document.getElementById('fileUpload').accept = 'video/*,.mp4,.mov,.avi,.mkv,.webm';
        document.getElementById('fileHint').textContent = 'Video: .mp4, .mov, .avi, .mkv, .webm';
        let stw = document.getElementById('storageTypeWrapper');
        if (stw) stw.style.display = '';
    } else if (type === 'xapi') {
        document.getElementById('urlField').style.display = '';
        document.getElementById('fileField').style.display = 'none';
        document.getElementById('urlLabel').textContent = 'Tải xAPI: file xAPI hoặc link xAPI';
        document.getElementById('urlInput').placeholder = 'Link xAPI endpoint';
        document.getElementById('altUploadBtn').style.display = '';
        let stw = document.getElementById('storageTypeWrapper');
        if (stw) stw.style.display = 'none';
    } else if (type === 'audio') {
        document.getElementById('urlField').style.display = 'none';
        document.getElementById('fileField').style.display = '';
        document.getElementById('fileLabel').innerHTML = 'Tải audio: file audio hoặc link audio <span>*</span>';
        document.getElementById('fileHint').textContent = 'Audio: .mp3, .wav, .ogg';
        document.getElementById('fileUpload').accept = '.mp3,.wav,.ogg';
        let stw = document.getElementById('storageTypeWrapper');
        if (stw) stw.style.display = 'none';
    } else if (type === 'scorm') {
        document.getElementById('urlField').style.display = 'none';
        document.getElementById('fileField').style.display = '';
        document.getElementById('fileLabel').innerHTML = 'Tải SCORM: file SCORM <span>*</span>';
        document.getElementById('fileHint').textContent = 'SCORM: .zip (gói SCORM 1.2/2004)';
        document.getElementById('fileUpload').accept = '.zip';
        let stw = document.getElementById('storageTypeWrapper');
        if (stw) stw.style.display = 'none';
    }

    renderCategoryOptions(type, selectedCategoryId || '');
}

document.querySelectorAll('.type-radio-label').forEach(function(label) {
    label.addEventListener('click', function() {
        applyLectureType(label.dataset.type, '');
    });
});

document.getElementById('fileUpload').addEventListener('change', function(e) {
    let file = e.target.files[0];
    let displayBox = document.getElementById('fileSelectedDisplay');
    let warningBox = document.getElementById('fileWarningSpan');
    let activeType = document.querySelector('.type-radio-label.active')?.dataset.type || 'video';

    if (file) {
        let allowedVideoTypes = ['video/mp4','video/quicktime','video/x-msvideo','video/x-matroska','video/webm'];
        let allowedVideoExts  = ['.mp4','.mov','.avi','.mkv','.webm'];
        let fileExt = '.' + file.name.split('.').pop().toLowerCase();

        if (activeType === 'video') {

            if (!allowedVideoTypes.includes(file.type) && !allowedVideoExts.includes(fileExt)) {
                alert('⚠️ Chỉ chấp nhận file video! Định dạng hợp lệ: .mp4, .mov, .avi, .mkv, .webm');
                this.value = '';
                displayBox.style.display = 'none';
                return;
            }
        }

        displayBox.style.display = 'flex';
        displayBox.style.flexWrap = 'wrap';
        document.getElementById('fileNameSpan').textContent = file.name;

        let sizeMB = (file.size / 1024 / 1024).toFixed(2);
        document.getElementById('fileSizeSpan').textContent = 'Kích thước: ' + sizeMB + ' MB';
        warningBox.style.display = 'none';

        if (parseFloat(sizeMB) > 200) {
            warningBox.textContent = '⚠️ File vượt quá 200MB (' + sizeMB + 'MB). Vui lòng chọn file nhỏ hơn 200MB!';
            warningBox.style.display = 'block';
            this.value = '';
            document.getElementById('fileSelectedDisplay').style.display = 'none';
            return;
        }

        if (activeType === 'video') {
            document.getElementById('urlInput').value = '';

            // ── Auto-detect video duration (client-side) ──
            let tempVideo = document.createElement('video');
            tempVideo.preload = 'metadata';
            tempVideo.onloadedmetadata = function() {
                window.URL.revokeObjectURL(tempVideo.src);
                if (tempVideo.duration && isFinite(tempVideo.duration)) {
                    let totalSec = Math.round(tempVideo.duration);
                    let durationInput = document.querySelector('[name=duration_seconds]');
                    if (durationInput && (!durationInput.value || durationInput.value === '0')) {
                        durationInput.value = totalSec;
                    }
                    let secs = Math.floor(tempVideo.duration % 60);
                    let mins = Math.floor(tempVideo.duration / 60);
                    document.getElementById('fileSizeSpan').textContent += ' | ⏱️ ' + mins + ':' + (secs < 10 ? '0' : '') + secs;
                }
            };
            tempVideo.src = URL.createObjectURL(file);
        }
    } else {
        displayBox.style.display = 'none';
        warningBox.style.display = 'none';
    }
});

function clearFileSelection() {
    document.getElementById('fileUpload').value = '';
    document.getElementById('fileSelectedDisplay').style.display = 'none';

    if(document.getElementById('fileWarningSpan')) {
        document.getElementById('fileWarningSpan').style.display = 'none';
    }
}

let searchTimeout = null;
const searchInput = document.getElementById('bgSearch');

if (searchInput) {
    searchInput.addEventListener('input', function() {
        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }

        searchTimeout = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 800);
    });
}

function initMovingWatermark() {
    const wm = document.getElementById('lrnWatermark');
    if (!wm) return;
    const container = document.getElementById('lrnVideoContainer');
    if (!container) return;

    function move() {
        if (!wm || !container) return;
        const maxX = container.clientWidth - wm.clientWidth - 40;
        const maxY = container.clientHeight - wm.clientHeight - 40;
        const x = Math.max(20, Math.floor(Math.random() * maxX));
        const y = Math.max(20, Math.floor(Math.random() * maxY));
        wm.style.left = x + 'px';
        wm.style.top = y + 'px';
    }
    move();
    if (window._wmInterval) clearInterval(window._wmInterval);
    window._wmInterval = setInterval(move, 5000);
}

applyLectureType(initialLectureType, document.getElementById('bgCategorySelect')?.dataset.selected || '');

function editBaiGiang(id, ten, mota, loai, url, duration, categoryId, isActive, storageType) {
    let form = document.getElementById('inlineForm');
    form.classList.add('show');
    form.querySelector('form').action = '/admincp/center/bai-giang/' + id + '/sua';
    document.getElementById('formHeaderText').textContent = 'Sửa bài giảng: ' + ten;
    form.querySelector('[name=ten]').value = ten;
    form.querySelector('[name=mo_ta]').value = mota;

    if (url) form.querySelector('[name=url]').value = url;

    form.querySelector('[name=duration_seconds]').value = duration;
    form.querySelector('[name=is_active]').value = isActive;
    let stSelect = document.getElementById('storageTypeSelect');

    if (stSelect) stSelect.value = storageType || 'r2_protected';

    applyLectureType(loai, categoryId);
    clearFileSelection();
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function getExtension(url) {
    if (!url) return '';

    let urlWithoutParams = url.split('?')[0];
    let parts = urlWithoutParams.split('.');

    return parts.length > 1 ? parts.pop().toLowerCase() : '';
}

// Current preview state
let _previewVideoId = null;
let _previewDirectUrl = null;
let _previewCurrentMode = 'stream';

function previewMedia(title, type, link, videoId, isProtected, storageType) {
    document.getElementById('previewTitle').textContent = title;
    let body = document.getElementById('previewBody');
    body.innerHTML = '';
    let toggleBar = document.getElementById('previewModeToggle');

    _previewVideoId = videoId || null;
    _previewDirectUrl = link || null;
    _previewCurrentMode = 'stream';

    // Google Drive: render iframe embed directly
    if (storageType === 'google_drive' && link) {
        toggleBar.style.display = 'none';
        let embedUrl = link;
        if (!link.includes('/preview')) {
            let match = link.match(/\/d\/([a-zA-Z0-9_-]+)/);
            if (match) embedUrl = 'https://drive.google.com/file/d/' + match[1] + '/preview';
        }
        body.innerHTML = '<iframe src="' + embedUrl + '" style="width:100%;height:75vh;border:none;border-radius:8px" allowfullscreen></iframe>' +
            '<div style="margin-top:8px;font-size:12px;color:#64748b">☁️ Google Drive Embed | <a href="' + link.replace('/preview', '/view') + '" target="_blank" style="color:#2563eb">Mở trên Drive</a></div>';
        document.getElementById('previewOverlay').classList.add('show');
        return;
    }

    // R2 Protected: show streaming toggle
    if (type === 'video' && isProtected && videoId) {
        toggleBar.style.display = 'flex';
        loadPreviewStream(body, videoId);
    } else {
        toggleBar.style.display = 'none';
        renderPreviewContent(body, title, type, link, videoId);
    }

    document.getElementById('previewOverlay').classList.add('show');
}

function switchPreviewMode(mode) {
    _previewCurrentMode = mode;
    let body = document.getElementById('previewBody');
    let btnStream = document.getElementById('btnModeStream');
    let btnDirect = document.getElementById('btnModeDirect');

    if (mode === 'stream') {
        btnStream.style.background = '#ede9fe'; btnStream.style.borderColor = '#6366f1'; btnStream.style.color = '#6366f1';
        btnDirect.style.background = '#fff'; btnDirect.style.borderColor = '#e2e8f0'; btnDirect.style.color = '#64748b';
        body.innerHTML = '<div style="padding:20px;text-align:center;color:#6366f1"><i class="fa fa-spinner fa-spin"></i> Đang tải signed URL...</div>';
        loadPreviewStream(body, _previewVideoId);
    } else {
        btnStream.style.background = '#fff'; btnStream.style.borderColor = '#e2e8f0'; btnStream.style.color = '#64748b';
        btnDirect.style.background = '#ede9fe'; btnDirect.style.borderColor = '#6366f1'; btnDirect.style.color = '#6366f1';
        // Show direct R2 admin URL (admin only, no protection)
        fetch('{{ route("ad.center.video.admin_preview", "") }}/' + _previewVideoId)
            .then(r => r.json())
            .then(d => {
                if (d.public_url) {
                    body.innerHTML = '<div style="position:relative;overflow:hidden" id="lrnVideoContainer"><video controls autoplay style="width:100%;border-radius:8px" preload="metadata"><source src="' + d.public_url + '"></video> <div id="lrnWatermark" class="lrn-watermark">{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study' }}</div></div>' +
                        '<div style="margin-top:8px;font-size:12px;color:#64748b">🔗 Link gốc: <a href="' + d.public_url + '" target="_blank" style="color:#6366f1">Mở tab mới</a></div>';
                    initMovingWatermark();
                } else if (d.signed_url) {
                    // Protected: open signed URL directly
                    body.innerHTML = '<div style="position:relative;overflow:hidden" id="lrnVideoContainer"><video controls autoplay style="width:100%;border-radius:8px" preload="metadata"><source src="' + d.signed_url + '"></video> <div id="lrnWatermark" class="lrn-watermark">{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study' }}</div></div>' +
                        '<div style="margin-top:8px;font-size:12px;color:#94a3b8">⚠️ File đang được bảo vệ, không có link gốc công khai. Hiển thị bằng Signed URL (admin 30 phút)</div>';
                    initMovingWatermark();
                } else {
                    body.innerHTML = '<div style="padding:40px;text-align:center;color:#94a3b8">Không lấy được link gốc</div>';
                }
            }).catch(() => {
                body.innerHTML = '<div style="padding:40px;text-align:center;color:#ef4444">Lỗi khi lấy link gốc</div>';
            });
    }
}

function loadPreviewStream(body, videoId) {
    fetch('{{ route("ad.center.video.url", "") }}/' + videoId)
        .then(r => r.json())
        .then(d => {
            if (d.url) {
                body.innerHTML = '<div style="position:relative;overflow:hidden" id="lrnVideoContainer"><video controls autoplay style="width:100%;border-radius:8px" preload="metadata" controlsList="nodownload"><source src="' + d.url + '"></video> <div id="lrnWatermark" class="lrn-watermark">{{ session('masv') ?? session('emailtrungtam') ?? 'V-Study' }}</div></div>';
                initMovingWatermark();
            } else {
                body.innerHTML = '<div style="padding:40px;text-align:center;color:#ef4444">Không lấy được stream URL</div>';
            }
        }).catch(() => {
            body.innerHTML = '<div style="padding:40px;text-align:center;color:#ef4444">Lỗi kết nối</div>';
        });
}


function renderPreviewContent(body, title, type, link, id) {
    if (type === 'scorm' || type === 'xapi') {
        let playerUrl = '/admincp/center/scorm/player/' + id;
        let isZip = link && (link.toLowerCase().endsWith('.zip') || link.toLowerCase().endsWith('.rar'));

        if (isZip) {
            body.innerHTML = `
            <div style="text-align:center;padding:60px 20px;background:#f8fafc;border-radius:12px;">
                <i class="fa fa-file-archive-o" style="font-size:48px;color:#f59e0b;margin-bottom:16px;"></i>
                <h5 style="color:#334155;margin-bottom:8px;">Gói chuẩn SCORM / xAPI</h5>
                <p style="color:#64748b;font-size:13px;margin-bottom:16px;">Gói bài giảng này chưa được giải nén thành công, vui lòng tải về để sử dụng.</p>
                <a class="btn btn-primary" href="${link}" download><i class="fa fa-download"></i> Tải về</a>
            </div>`;
        } else {
            body.style.padding = '0';
            body.innerHTML = `
            <iframe src="${playerUrl}?preview=1" style="width:100%;height:80vh;border:none;border-radius:0 0 16px 16px;background:#0f172a" allowfullscreen></iframe>`;
        }

        document.getElementById('previewOverlay').classList.add('show');
        return;
    }
    if (!link) {
        body.innerHTML = '<div style="padding:40px;text-align:center;color:#94a3b8">Không có link hay tệp đính kèm để xem trước</div>';
        return;
    }
    if (type === 'video') {
        let embedUrl = getBaigiangEmbedUrl(link);

        if (embedUrl) {
            body.innerHTML = '<iframe src="'+embedUrl+'" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>';
        } else {
            body.innerHTML = '<video controls autoplay style="width:100%; border-radius:8px;" preload="metadata"><source src="'+link+'"></video>';
        }
    } else if (type === 'audio') {
        body.innerHTML = '<div style="padding:60px 20px;text-align:center"><div style="font-size:64px;margin-bottom:24px">🎵</div><audio controls autoplay style="width:100%" preload="metadata"><source src="'+link+'"></audio></div>';
    } else if (type === 'scorm' || type === 'xapi') {
        let isZip = link && (link.toLowerCase().endsWith('.zip') || link.toLowerCase().endsWith('.rar'));
        let typeLabel = type === 'scorm' ? '📦 SCORM Package' : '🔗 xAPI Module';
        if (isZip) {
            body.innerHTML = `
            <div style="text-align:center;padding:60px 20px;background:linear-gradient(135deg,#fefce8,#fef3c7);border-radius:16px;">
                <i class="fa fa-file-archive-o" style="font-size:56px;color:#f59e0b;margin-bottom:16px;"></i>
                <h4 style="color:#92400e;margin-bottom:8px;font-weight:700">${typeLabel}</h4>
                <p style="color:#78350f;font-size:13px;margin-bottom:20px;">Gói bài giảng chưa được giải nén. Tải về để sử dụng trên LMS.</p>
                <a class="btn btn-warning" href="${link}" download style="border-radius:10px;font-weight:600;padding:10px 24px">
                    <i class="fa fa-download"></i> Tải về gói ${type.toUpperCase()}
                </a>
            </div>`;
        } else {
            body.innerHTML = `
            <div style="text-align:center;padding:20px 20px 10px;">
                <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:12px">
                    <span style="background:${type==='scorm'?'#f59e0b':'#8b5cf6'};color:#fff;padding:4px 12px;border-radius:8px;font-size:11px;font-weight:700">${type.toUpperCase()}</span>
                    <span style="font-size:13px;color:#64748b">🚀 Chạy thử module</span>
                </div>
            </div>
            <iframe src="${link}" style="width:100%;height:600px;border:none;border-radius:0 0 12px 12px;background:#f1f5f9" allowfullscreen></iframe>
            <div style="padding:10px 20px;font-size:11px;color:#94a3b8;text-align:center">
                <a href="${link}" target="_blank" style="color:#6366f1">🔗 Mở trong tab mới</a>
            </div>`;
        }
    } else {
        let ext = getExtension(link);
        let absoluteLink = link.startsWith('http') ? link : window.location.origin + link;
        if (['pdf'].includes(ext)) {
            body.innerHTML = `<iframe src="${link}#toolbar=0" type="application/pdf"></iframe>`;
        } else if (['doc','docx','xls','xlsx','ppt','pptx'].includes(ext)) {
            let officeUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(absoluteLink);
            body.innerHTML = `<iframe src="${officeUrl}"></iframe><div style="text-align:center;margin-top:10px;"><a href="${link}" class="btn btn-xs btn-primary" download>Tải về</a></div>`;
        } else if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
            body.innerHTML = `<img src="${link}" alt="preview">`;
        } else {
            body.innerHTML = `<div style="padding:40px;text-align:center"><i class="fa fa-file-text-o" style="font-size:48px;color:#94a3b8;margin-bottom:16px;"></i><p>Định dạng <code>.${ext}</code> không hỗ trợ xem trực tiếp.</p><a class="btn btn-primary" href="${link}" download>Tải xuống</a></div>`;
        }
    }
}

function getBaigiangEmbedUrl(url) {
    return getBaigiangYoutubeEmbedUrl(url) || getBaigiangVimeoEmbedUrl(url);
}

function getBaigiangYoutubeEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let host = parsed.hostname.toLowerCase();
        let path = parsed.pathname.replace(/^\/+/, '');
        let videoId = '';

        if (host.includes('youtu.be')) {
            videoId = path.split('/')[0] || '';
        } else if (host.includes('youtube.com') || host.includes('youtube-nocookie.com')) {
            if (path.startsWith('embed/')) {
                videoId = path.split('/')[1] || '';
            } else if (path.startsWith('shorts/')) {
                videoId = path.split('/')[1] || '';
            } else {
                videoId = parsed.searchParams.get('v') || '';
            }
        }

        if (!/^[a-zA-Z0-9_-]+$/.test(videoId)) {
            return '';
        }

        return 'https://www.youtube-nocookie.com/embed/' + videoId + '?autoplay=1&rel=0';
    } catch (error) {
        return '';
    }
}

function getBaigiangVimeoEmbedUrl(url) {
    try {
        let parsed = new URL(url, window.location.origin);
        let match = parsed.pathname.match(/\/(?:video\/)?(\d+)/);

        if (!parsed.hostname.toLowerCase().includes('vimeo.com') || !match) {
            return '';
        }

        return 'https://player.vimeo.com/video/' + match[1] + '?autoplay=1';
    } catch (error) {
        return '';
    }
}



function closePreview(e) {
    if (e && e.target !== document.getElementById('previewOverlay')) return;
    document.getElementById('previewOverlay').classList.remove('show');
    let body = document.getElementById('previewBody');
    body.innerHTML = '';
    body.style.padding = '';
}

document.addEventListener('keydown', function(e) {
    let modal = document.getElementById('previewOverlay');

    if (!modal || !modal.classList.contains('show')) return;

    let media = modal.querySelector('video, audio');

    if (!media) return;

    if (e.code === 'Space') {
        e.preventDefault();

        if (media.paused) media.play();

        else media.pause();

    } else if (e.code === 'ArrowRight') {
        media.currentTime += 5;
    } else if (e.code === 'ArrowLeft') {
        media.currentTime -= 5;
    }
});

(function() {
    function refreshDataSilently() {
        const url = window.location.href;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newRows = doc.querySelectorAll('.bg-row');
                const oldContainer = document.querySelector('.bg-row')?.parentElement;
                
                if (newRows.length && oldContainer) {
                    oldContainer.querySelectorAll('.bg-row').forEach(function(el) { el.remove(); });
                    newRows.forEach(function(row) { oldContainer.appendChild(row); });
                }
            })
            .catch(function(err) { console.error(err); });
    }

    if (window.BroadcastChannel) {
        const bc = new BroadcastChannel('vku_data_updates');
        bc.onmessage = function() { refreshDataSilently(); };
    }

    window.addEventListener('storage', function(e) {
        if (e.key === 'vku_item_updated') refreshDataSilently();
    });
    window.addEventListener('focus', function() {
        const lastUpdated = localStorage.getItem('vku_item_updated');
        
        if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
            window._lastHandledUpdate = parseInt(lastUpdated);
            refreshDataSilently();
        }
    });
})();
</script>
@endsection
