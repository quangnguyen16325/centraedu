@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
    :root{--bg-primary:#0f172a;--bg-gradient:linear-gradient(135deg,#0f172a,#1e1b4b);--accent:#818cf8;--accent2:#6366f1;--radius:16px;--card:#fff;--border:#e2e8f0}

    .right_col{overflow:visible !important;min-height:auto !important}
    .bg-page{max-width:100%;overflow:hidden}

    .bg-page{display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start}
    .bg-header{background:let(--bg-gradient);border-radius:let(--radius);padding:28px 32px;color:#fff;margin-bottom:20px;grid-column:1/-1;box-shadow:0 10px 30px rgba(15,23,42,.35);position:relative;overflow:hidden}
    .bg-header::before{content:'';position:absolute;top:-60px;right:-40px;width:300px;height:300px;background:radial-gradient(circle,rgba(129,140,248,.15),transparent 70%);border-radius:50%}
    .bg-header h3{margin:0 0 4px;font-weight:800;font-size:22px;position:relative}
    .bg-header p{margin:0;opacity:.65;font-size:13px;position:relative}

    .bg-hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:20px;position:relative}
    .bg-hero-stat{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:14px 16px;text-align:center;backdrop-filter:blur(4px)}
    .bg-hero-stat .num{font-size:22px;font-weight:800;color:#fff}
    .bg-hero-stat .lbl{font-size:10px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.6px;margin-top:2px}

    .bg-tabs{display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap}
    .bg-tab{padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;border:1.5px solid let(--border);background:#fff;cursor:pointer;text-decoration:none;color:#64748b;transition:all .15s}
    .bg-tab:hover{border-color:let(--accent);color:let(--accent)}
    .bg-tab.active{background:let(--accent2);color:#fff;border-color:let(--accent2)}

    .bg-toolbar{display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;align-items:center}
    .bg-toolbar input,.bg-toolbar select{border:1.5px solid let(--border);border-radius:10px;padding:7px 12px;font-size:12px}
    .bg-toolbar input:focus,.bg-toolbar select:focus{outline:0;border-color:let(--accent)}
    .bg-toolbar input[type=text]{flex:1;min-width:160px}

    .bg-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;margin-bottom:16px}
    .bg-card{background:let(--card);border:1px solid let(--border);border-radius:14px;overflow:hidden;transition:all .2s;position:relative}
    .bg-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.1);transform:translateY(-3px)}
    .bg-card-thumb{height:140px;background:linear-gradient(135deg,#1e1b4b,#312e81);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
    .bg-card-thumb .play-icon{width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;backdrop-filter:blur(4px);border:2px solid rgba(255,255,255,.3)}
    .bg-card-thumb .duration{position:absolute;bottom:8px;right:8px;background:rgba(0,0,0,.7);color:#fff;font-size:10px;font-weight:700;padding:2px 8px;border-radius:6px}
    .bg-card-thumb .type-badge{position:absolute;top:8px;left:8px;font-size:10px;font-weight:700;padding:3px 10px;border-radius:8px;text-transform:uppercase}
    .type-video{background:rgba(239,68,68,.9);color:#fff}
    .type-audio{background:rgba(59,130,246,.9);color:#fff}
    .type-scorm{background:rgba(16,185,129,.9);color:#fff}
    .type-xapi{background:rgba(168,85,247,.9);color:#fff}
    .bg-card-body{padding:14px 16px}
    .bg-card-title{font-size:14px;font-weight:700;color:#1e293b;margin-bottom:4px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .bg-card-meta{display:flex;gap:8px;align-items:center;font-size:11px;color:#94a3b8;margin-bottom:8px;flex-wrap:wrap}
    .bg-card-meta .dot{width:3px;height:3px;border-radius:50%;background:#cbd5e1}
    .bg-card-desc{font-size:12px;color:#64748b;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:10px}
    .bg-card-footer{display:flex;justify-content:space-between;align-items:center;padding:10px 16px;border-top:1px solid #f1f5f9}
    .bg-card-footer .views{font-size:11px;color:#94a3b8}
    .bg-card-footer .actions{display:flex;gap:4px}
    .bg-card-footer .actions .btn{border-radius:6px;font-size:10px;padding:4px 8px}
    .bg-card .status-dot{position:absolute;top:8px;right:8px;width:10px;height:10px;border-radius:50%;border:2px solid #fff;z-index:2}
    .bg-card .status-active{background:#10b981}.bg-card .status-inactive{background:#ef4444}

    .bg-pagination{display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#64748b}
    .bg-pagination .pagination{margin:0;display:flex;gap:4px}
    .bg-pagination .pagination li a,.bg-pagination .pagination li span{padding:4px 10px;border-radius:6px;border:1px solid let(--border);font-size:12px;color:#64748b;text-decoration:none}
    .bg-pagination .pagination li.active span{background:let(--accent2);color:#fff;border-color:let(--accent2)}

    .bg-sidebar{display:flex;flex-direction:column;gap:14px}
    .bg-stat-card{background:let(--card);border-radius:14px;border:1px solid let(--border);padding:18px 20px}
    .bg-stat-card h5{margin:0 0 14px;font-size:13px;font-weight:700;color:#1e293b}
    .bg-stat-row{display:flex;justify-content:space-between;align-items:center;padding:5px 0;font-size:12px}
    .bg-stat-row .label{color:#64748b;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .bg-stat-row .value{font-weight:700;color:#1e293b;margin-left:8px}
    .bg-bar{height:5px;border-radius:3px;background:#f1f5f9;flex:1;margin:0 8px;overflow:hidden}
    .bg-bar-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,let(--accent),let(--accent2));transition:width .4s}
    .bg-legend{display:grid;grid-template-columns:1fr 1fr;gap:4px 12px}
    .bg-legend-item{display:flex;align-items:center;gap:6px;font-size:11px;color:#64748b}
    .bg-legend-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}

    .bg-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
    .bg-overlay.show{display:flex}
    .bg-modal{background:#fff;border-radius:20px;width:92%;max-width:760px;max-height:90vh;overflow-y:auto;box-shadow:0 25px 80px rgba(0,0,0,.35);animation:bgIn .25s ease}
    @keyframes bgIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
    .bg-modal-head{background:let(--bg-gradient);color:#fff;padding:24px 28px;border-radius:20px 20px 0 0;display:flex;justify-content:space-between;align-items:center}
    .bg-modal-head h4{margin:0;font-weight:700;font-size:18px}
    .bg-modal-body{padding:24px 28px}
    .bg-form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px}
    .bg-form-group{margin-bottom:0}
    .bg-form-group label{font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;display:block}
    .bg-form-group .form-control{border-radius:10px;border:1.5px solid let(--border);padding:9px 14px;font-size:13px;width:100%}
    .bg-form-group .form-control:focus{border-color:let(--accent);outline:none;box-shadow:0 0 0 3px rgba(99,102,241,.12)}
    .bg-drop{border:2px dashed #c7d2fe;border-radius:14px;padding:32px;text-align:center;background:linear-gradient(135deg,#eef2ff,#e0e7ff);cursor:pointer;transition:all .2s;margin-bottom:14px}
    .bg-drop:hover{border-color:let(--accent);transform:scale(1.01)}
    .bg-drop .icon{font-size:40px;display:block;margin-bottom:8px}
    .bg-drop .file-info{margin-top:8px;display:none;font-size:12px;font-weight:600;color:#059669;background:#fff;border-radius:8px;padding:6px 12px}
    .bg-modal-foot{padding:0 28px 24px;display:flex;justify-content:flex-end;gap:10px}
    .bg-btn-primary{background:let(--bg-gradient);color:#fff;border:none;border-radius:12px;padding:10px 24px;font-weight:700;box-shadow:0 4px 16px rgba(15,23,42,.3)}

    .bg-preview-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.8);z-index:10000;align-items:center;justify-content:center;backdrop-filter:blur(6px)}
    .bg-preview-overlay.show{display:flex}
    .bg-preview-card{background:#0f172a;border-radius:20px;width:92%;max-width:1000px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,0.5)}
    .bg-preview-head{padding:16px 20px;display:flex;justify-content:space-between;align-items:center;color:#fff}
    .bg-preview-head h4{margin:0;font-weight:700}
    .bg-preview-body{padding:0 20px 20px}
    .bg-preview-body iframe,.bg-preview-body video,.bg-preview-body audio{width:100%;border-radius:12px;max-height:80vh}

    @media(max-width:1024px){.bg-page{grid-template-columns:1fr}.bg-sidebar{display:grid;grid-template-columns:1fr 1fr;gap:12px}}
    @media(max-width:768px){
        .bg-page{grid-template-columns:1fr}.bg-sidebar{grid-template-columns:1fr}
        .bg-hero-stats{grid-template-columns:1fr 1fr}
        .bg-grid{grid-template-columns:1fr}
        .bg-form-row{grid-template-columns:1fr}
        .bg-toolbar{flex-direction:column}
    }
</style>

<div class="bg-page">
    <div class="bg-header">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;position:relative">
            <div>
                <h3>🎬 Bài giảng & Học liệu</h3>
                <p>Video, Audio, SCORM — toàn bộ nội dung giảng dạy trung tâm</p>
            </div>
            <button onclick="openAddModal()" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:10px 20px;font-weight:700;font-size:13px;position:relative">
                <i class="fa fa-plus"></i> Thêm bài giảng
            </button>
        </div>
        <div class="bg-hero-stats">
            <div class="bg-hero-stat"><div class="num">{{ $stats['total'] }}</div><div class="lbl">Tổng bài giảng</div></div>
            <div class="bg-hero-stat"><div class="num">{{ number_format($stats['totalViews']) }}</div><div class="lbl">Lượt xem</div></div>
            <div class="bg-hero-stat"><div class="num">{{ number_format($stats['totalDuration']/60,1) }}h</div><div class="lbl">Tổng thời lượng</div></div>
            <div class="bg-hero-stat"><div class="num">{{ $stats['recentCount'] }}</div><div class="lbl">Mới 7 ngày</div></div>
        </div>
    </div>

    <div>
        <div class="bg-tabs">
            <a href="?{{ http_build_query(array_merge(request()->except('loai','page'),[])) }}" class="bg-tab {{ !$filters['loai'] ? 'active' : '' }}">Tất cả ({{ $typeCounts['all'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'),['loai'=>'video'])) }}" class="bg-tab {{ $filters['loai']=='video' ? 'active' : '' }}">🎬 Video ({{ $typeCounts['video'] ?? 0 }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'),['loai'=>'audio'])) }}" class="bg-tab {{ $filters['loai']=='audio' ? 'active' : '' }}">🎧 Audio ({{ $typeCounts['audio'] ?? 0 }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'),['loai'=>'scorm'])) }}" class="bg-tab {{ $filters['loai']=='scorm' ? 'active' : '' }}">📦 SCORM ({{ $typeCounts['scorm'] ?? 0 }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'),['loai'=>'xapi'])) }}" class="bg-tab {{ $filters['loai']=='xapi' ? 'active' : '' }}">⚡ xAPI ({{ $typeCounts['xapi'] ?? 0 }})</a>
        </div>

        @if(session('flash_message'))
        <div id="flashMsg" style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:12px;font-size:13px">✓ {{ session('flash_message') }}</div>
        <script>setTimeout(function(){let e=document.getElementById('flashMsg');if(e)e.style.display='none'},3000)</script>
        @endif

        <form class="bg-toolbar" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="🔍 Tìm bài giảng...">
            <select name="program_id" onchange="this.form.submit()">
                <option value="">— Chương trình —</option>
                @foreach($programs as $p)<option value="{{ $p->id }}" {{ $filters['program_id']==$p->id?'selected':'' }}>{{ $p->ten }}</option>@endforeach
            </select>
            <select name="monhoc_id" onchange="this.form.submit()">
                <option value="">— Môn học —</option>
                @foreach($subjects as $s)<option value="{{ $s->id }}" {{ $filters['monhoc_id']==$s->id?'selected':'' }}>{{ $s->ten_monhoc }}</option>@endforeach
            </select>
            <select name="is_active" onchange="this.form.submit()">
                <option value="">— Trạng thái —</option>
                <option value="1" {{ $filters['is_active']==='1'?'selected':'' }}>✓ Active</option>
                <option value="0" {{ $filters['is_active']==='0'?'selected':'' }}>✗ Ẩn</option>
            </select>
            <select name="sort" onchange="this.form.submit()">
                <option value="created_at" {{ ($filters['sort']??'created_at')=='created_at'?'selected':'' }}>🕐 Mới nhất</option>
                <option value="ten" {{ ($filters['sort']??'')==='ten'?'selected':'' }}>🔤 Tên A-Z</option>
                <option value="view_count" {{ ($filters['sort']??'')==='view_count'?'selected':'' }}>👁 Xem nhiều</option>
                <option value="duration_seconds" {{ ($filters['sort']??'')==='duration_seconds'?'selected':'' }}>⏱ Thời lượng</option>
            </select>
            @if($filters['loai'])<input type="hidden" name="loai" value="{{ $filters['loai'] }}">@endif
            <button type="submit" class="btn btn-xs btn-default" style="border-radius:8px;padding:7px 14px"><i class="fa fa-search"></i></button>
            @if($filters['search']||$filters['monhoc_id']||$filters['program_id']||$filters['is_active']!==''||($filters['sort']??'created_at')!=='created_at')
            <a href="/admincp/center/bai-giang{{ $filters['loai']?'?loai='.$filters['loai']:'' }}" class="btn btn-xs btn-default" style="border-radius:8px"><i class="fa fa-times"></i> Xóa lọc</a>
            @endif
        </form>

        <div class="bg-grid">
        @forelse($lectures as $l)
        @php
            $typeClass = 'type-'.($l->loai ?? 'video');
            $typeIcon  = ['video'=>'🎬','audio'=>'🎧','scorm'=>'📦','xapi'=>'⚡'][$l->loai] ?? '📁';
            $thumb_colors = ['video'=>'#312e81','audio'=>'#1e3a5f','scorm'=>'#064e3b','xapi'=>'#4c1d95'];
            $bgColor = $thumb_colors[$l->loai] ?? '#1e293b';
        @endphp
        <div class="bg-card">
            <div class="bg-card-thumb" style="background:linear-gradient(135deg,{{ $bgColor }},{{ $bgColor }}dd)">
                <span class="status-dot {{ $l->is_active ? 'status-active' : 'status-inactive' }}"></span>
                <span class="type-badge {{ $typeClass }}">{{ $typeIcon }} {{ strtoupper($l->loai) }}</span>
                @if($l->url || $l->file_path)
                <div class="play-icon" style="cursor:pointer" onclick='previewLecture(@json($l))'>▶</div>
                @else
                <div class="play-icon" style="opacity:.4">▶</div>
                @endif
                @if($l->duration_seconds)
                <span class="duration">{{ floor($l->duration_seconds / 60) }}:{{ str_pad($l->duration_seconds % 60, 2, '0', STR_PAD_LEFT) }}</span>
                @endif
            </div>
            <div class="bg-card-body">
                <div class="bg-card-title">{{ $l->ten }}</div>
                <div class="bg-card-meta">
                    @if($l->ten_chuong_trinh)<span>{{ Illuminate\Support\Str::limit($l->ten_chuong_trinh,20) }}</span><span class="dot"></span>@endif
                    @if($l->ten_monhoc)<span>{{ Illuminate\Support\Str::limit($l->ten_monhoc,18) }}</span><span class="dot"></span>@endif
                    <span>{{ $l->created_at ? \Carbon\Carbon::parse($l->created_at)->diffForHumans() : '' }}</span>
                </div>
                @if($l->mo_ta)
                <div class="bg-card-desc">{{ $l->mo_ta }}</div>
                @endif
            </div>
            <div class="bg-card-footer">
                <span class="views"><i class="fa fa-eye"></i> {{ number_format($l->view_count ?? 0) }} lượt xem</span>
                <div class="actions">
                    @if($l->url || $l->file_path)
                    <button class="btn btn-xs btn-default" onclick='previewLecture(@json($l))' title="Xem"><i class="fa fa-play"></i></button>
                    @endif
                    <button class="btn btn-xs btn-info" onclick='editLecture(@json($l))' title="Sửa"><i class="fa fa-pencil"></i></button>
                    <form action="/admincp/center/bai-giang/{{ $l->id }}/toggle" method="POST" style="display:inline">@csrf
                        <button class="btn btn-xs {{ $l->is_active ? 'btn-warning' : 'btn-success' }}" title="{{ $l->is_active ? 'Ẩn' : 'Kích hoạt' }}"><i class="fa fa-{{ $l->is_active ? 'eye-slash' : 'check' }}"></i></button>
                    </form>
                    <form action="/admincp/center/bai-giang/{{ $l->id }}/xoa" method="POST" style="display:inline" onsubmit="return confirm('Xóa?')">@csrf
                        <button class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:80px 0;color:#94a3b8">
            <div style="font-size:56px;margin-bottom:16px">🎬</div>
            <div style="font-size:16px;font-weight:600">Chưa có bài giảng nào</div>
        </div>
        @endforelse
        </div>

        <div class="bg-pagination">
            <span>{{ $lectures->firstItem() ?? 0 }}–{{ $lectures->lastItem() ?? 0 }} / {{ $lectures->total() }}</span>
            {{ $lectures->appends(request()->all())->links() }}
        </div>
    </div>

    <div class="bg-sidebar">
        <div class="bg-stat-card">
            <h5>📊 Phân bổ nội dung</h5>
            <div style="display:flex;justify-content:center;margin-bottom:12px"><canvas id="typeChart" width="180" height="180"></canvas></div>
            <div class="bg-legend">
                @php $tColors=['video'=>'#ef4444','audio'=>'#3b82f6','scorm'=>'#10b981','xapi'=>'#a855f7']; @endphp
                @foreach($stats['byType'] as $t)
                <div class="bg-legend-item">
                    <span class="bg-legend-dot" style="background:{{ $tColors[$t->loai] ?? '#94a3b8' }}"></span>
                    {{ strtoupper($t->loai) }} ({{ $t->cnt }}) · {{ $t->total_min }}p
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-stat-card">
            <h5>🏫 Theo chương trình</h5>
            @php $maxP = $stats['byProgram']->max('cnt') ?: 1; @endphp
            @foreach($stats['byProgram'] as $p)
            <div class="bg-stat-row">
                <span class="label">{{ Illuminate\Support\Str::limit($p->ten, 22) }}</span>
                <div class="bg-bar"><div class="bg-bar-fill" style="width:{{ round($p->cnt/$maxP*100) }}%"></div></div>
                <span class="value">{{ $p->cnt }}</span>
            </div>
            @endforeach
            @if($stats['byProgram']->isEmpty())
            <div style="text-align:center;color:#94a3b8;font-size:12px;padding:12px 0">Chưa gán chương trình</div>
            @endif
        </div>

        <div class="bg-stat-card">
            <h5>🔥 Xem nhiều nhất</h5>
            @foreach($stats['topViewed'] as $i => $d)
            <div class="bg-stat-row">
                <span class="label">
                    <span style="font-weight:800;color:let(--accent);margin-right:4px">#{{ $i+1 }}</span>
                    {{ Illuminate\Support\Str::limit($d->ten, 20) }}
                </span>
                <span class="value">{{ number_format($d->view_count) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="bg-overlay" id="addOverlay" onclick="if(event.target===this)closeAddModal()">
    <div class="bg-modal">
        <div class="bg-modal-head">
            <h4 id="modalTitle"><i class="fa fa-plus"></i> Thêm bài giảng mới</h4>
            <button onclick="closeAddModal()" style="background:rgba(255,255,255,.2);border:none;color:#fff;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:18px">&times;</button>
        </div>
        <form id="lectureForm" action="/admincp/center/bai-giang/them" method="POST" enctype="multipart/form-data">@csrf
        <div class="bg-modal-body">
            <div class="bg-form-row">
                <div class="bg-form-group"><label>Tên bài giảng <span style="color:#ef4444">*</span></label><input type="text" name="ten" id="fTen" class="form-control" required></div>
                <div class="bg-form-group"><label>Loại</label>
                    <select name="loai" id="fLoai" class="form-control" onchange="updateUrlLabel()">
                        <option value="video">🎬 Video</option><option value="audio">🎧 Audio</option>
                        <option value="scorm">📦 SCORM</option><option value="xapi">⚡ xAPI</option>
                    </select>
                </div>
            </div>
            <div class="bg-form-group" style="margin-bottom:14px"><label id="urlLabel">Link video (YouTube/Vimeo/URL trực tiếp)</label><input type="text" name="url" id="fUrl" class="form-control" placeholder="https://..."></div>
            <div class="bg-drop" id="dropZone" onclick="document.getElementById('fileInput').click()">
                <span class="icon">📁</span>
                <div style="font-weight:700;color:#4338ca;font-size:14px">Kéo thả file hoặc bấm để chọn</div>
                <div style="font-size:11px;color:#7c3aed">MP4, MP3, ZIP (SCORM) · Tối đa 200MB</div>
                <div class="file-info" id="fileInfo"></div>
                <input type="file" name="file" id="fileInput" style="display:none" accept=".mp4,.mp3,.wav,.zip,.rar">
            </div>
            <div class="bg-form-row">
                <div class="bg-form-group"><label>Thời lượng (giây)</label><input type="number" name="duration_seconds" id="fDuration" class="form-control" min="0" value="0"></div>
                <div class="bg-form-group"><label>Trạng thái</label>
                    <select name="is_active" id="fActive" class="form-control"><option value="1">✓ Active</option><option value="0">✗ Ẩn</option></select>
                </div>
            </div>
            <div class="bg-form-row">
                <div class="bg-form-group"><label>Chương trình</label>
                    <select name="program_id" id="fProgram" class="form-control"><option value="">— Không chọn —</option>@foreach($programs as $p)<option value="{{ $p->id }}">{{ $p->ten }}</option>@endforeach</select>
                </div>
                <div class="bg-form-group"><label>Môn học</label>
                    <select name="monhoc_id" id="fMonhoc" class="form-control"><option value="">— Không chọn —</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select>
                </div>
            </div>
            <div class="bg-form-group"><label>Mô tả</label><textarea name="mo_ta" id="fMota" class="form-control" rows="3"></textarea></div>
        </div>
        <div class="bg-modal-foot">
            <button type="button" class="btn btn-default" onclick="closeAddModal()" style="border-radius:10px">Hủy</button>
            <button type="submit" class="btn bg-btn-primary"><i class="fa fa-save"></i> Lưu</button>
        </div>
        </form>
    </div>
</div>

<div class="bg-preview-overlay" id="previewOverlay" onclick="if(event.target===this)closePreview()">
    <div class="bg-preview-card">
        <div class="bg-preview-head">
            <h4 id="previewTitle">Xem bài giảng</h4>
            <button onclick="closePreview()" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:18px">&times;</button>
        </div>
        <div class="bg-preview-body" id="previewBody"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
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
    window.API = mockApi; // SCORM 1.2
    window.API_1484_11 = mockApi; // SCORM 2004
})();

    let urlLabels={'video':'Link video (YouTube/Vimeo/URL trực tiếp)','audio':'Link audio (SoundCloud/URL trực tiếp)','scorm':'Link SCORM (URL gói SCORM)','xapi':'Link xAPI (endpoint URL)'};
    let urlPlaceholders={'video':'https://youtube.com/watch?v=...','audio':'https://soundcloud.com/...','scorm':'https://lms.example.com/scorm/...','xapi':'https://lrs.example.com/xapi/...'};

    function updateUrlLabel(){
        let t=document.getElementById('fLoai').value;
        document.getElementById('urlLabel').textContent=urlLabels[t]||'URL';
        document.getElementById('fUrl').placeholder=urlPlaceholders[t]||'https://...';
    }
    function openAddModal(){
        document.getElementById('modalTitle').innerHTML='<i class="fa fa-plus"></i> Thêm bài giảng mới';
        document.getElementById('lectureForm').action='/admincp/center/bai-giang/them';
        ['fTen','fUrl','fMota'].forEach(function(id){document.getElementById(id).value=''});
        document.getElementById('fLoai').value='video';
        document.getElementById('fDuration').value='0';
        document.getElementById('fActive').value='1';
        document.getElementById('fProgram').value='';
        document.getElementById('fMonhoc').value='';
        updateUrlLabel();
        document.getElementById('addOverlay').classList.add('show');
    }
    function editLecture(l){
        document.getElementById('modalTitle').innerHTML='<i class="fa fa-pencil"></i> Sửa: '+l.ten;
        document.getElementById('lectureForm').action='/admincp/center/bai-giang/'+l.id+'/sua';
        document.getElementById('fTen').value=l.ten||'';
        document.getElementById('fUrl').value=l.url||'';
        document.getElementById('fMota').value=l.mo_ta||'';
        document.getElementById('fLoai').value=l.loai||'video';
        document.getElementById('fDuration').value=l.duration_seconds||0;
        document.getElementById('fActive').value=l.is_active?'1':'0';
        document.getElementById('fProgram').value=l.program_id||'';
        document.getElementById('fMonhoc').value=l.monhoc_id||'';
        updateUrlLabel();
        document.getElementById('addOverlay').classList.add('show');
    }
    function closeAddModal(){document.getElementById('addOverlay').classList.remove('show')}

    // Preview
    function previewLecture(l){
        let h='';
        let path = l.file_path || l.url;

        if(l.url && l.url.match(/youtube\.com|youtu\.be/)){
            let vid=l.url.match(/(?:v=|youtu\.be\/)([^&?]+)/);
            if(vid) h='<iframe src="https://www.youtube.com/embed/'+vid[1]+'?autoplay=1" width="100%" height="560" frameborder="0" allowfullscreen style="border-radius:12px;max-height:75vh"></iframe>';
        } else if(path && l.loai==='video'){
            h='<video controls autoplay style="border-radius:12px;width:100%" preload="metadata"><source src="'+path+'" type="video/mp4"></video>';
        } else if(path && l.loai==='audio'){
            h='<div style="text-align:center;padding:40px"><div style="font-size:64px;margin-bottom:16px">🎧</div><audio controls autoplay style="width:100%"><source src="'+path+'"></audio></div>';
        } else if(path && l.loai==='scorm'){
            h='<div style="text-align:center;padding:40px"><div style="font-size:64px;margin-bottom:16px">📦</div><a href="'+path+'" target="_blank" style="color:#818cf8;font-size:16px;font-weight:600">Mở gói / Tải SCORM</a></div>';
        } else if(l.url){
            h='<div style="text-align:center;padding:40px"><a href="'+l.url+'" target="_blank" style="color:#818cf8;font-size:16px;font-weight:600">🔗 Mở liên kết ngoài</a></div>';
        } else if(l.file_path) {
            h='<div style="text-align:center;padding:40px"><a href="'+l.file_path+'" target="_blank" style="color:#818cf8;font-size:16px;font-weight:600">🔗 Mở / Tải file</a></div>';
        } else {
            h='<div style="text-align:center;padding:40px;color:#94a3b8">Không có nội dung xem trước</div>';
        }

        document.getElementById('previewTitle').textContent=l.ten;
        document.getElementById('previewBody').innerHTML=h;
        document.getElementById('previewOverlay').classList.add('show');
    }
    function closePreview(){document.getElementById('previewOverlay').classList.remove('show');document.getElementById('previewBody').innerHTML=''}

    // Drag & drop
    let dz=document.getElementById('dropZone'),fi=document.getElementById('fileInput');
    ['dragenter','dragover'].forEach(function(e){dz.addEventListener(e,function(ev){ev.preventDefault();dz.style.borderColor='let(--accent)'})});
    ['dragleave','drop'].forEach(function(e){dz.addEventListener(e,function(ev){ev.preventDefault();dz.style.borderColor='#c7d2fe'})});
    dz.addEventListener('drop',function(e){fi.files=e.dataTransfer.files;showFI()});
    fi.addEventListener('change',showFI);

    function showFI(){let f=fi.files[0];if(!f)return;let s=f.size>1048576?(f.size/1048576).toFixed(1)+' MB':(f.size/1024).toFixed(0)+' KB';let info=document.getElementById('fileInfo');info.innerHTML='📎 '+f.name+' ('+s+')';info.style.display='block'}

    // Chart
    (function(){
        let ctx=document.getElementById('typeChart'); if(!ctx)return;
        let data=@json($stats['byType']);
        let colors={'video':'#ef4444','audio':'#3b82f6','scorm':'#10b981','xapi':'#a855f7'};
        new Chart(ctx,{type:'doughnut',data:{labels:data.map(function(d){return d.loai.toUpperCase()}),datasets:[{data:data.map(function(d){return d.cnt}),backgroundColor:data.map(function(d){return colors[d.loai]||'#94a3b8'}),borderWidth:2,borderColor:'#fff'}]},options:{cutout:'65%',plugins:{legend:{display:false}},responsive:false}});
    })();
</script>
@endsection
