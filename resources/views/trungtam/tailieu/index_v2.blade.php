@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
:root{--tl-primary:#8b5cf6;--tl-primary-light:#ede9fe;--tl-gradient:linear-gradient(135deg,#8b5cf6,#6d28d9);--tl-radius:14px;--tl-card:#fff;--tl-border:#e2e8f0;--tl-bg:#f8fafc}

.right_col{overflow:visible !important;min-height:auto !important}
.tl-page{max-width:100%;overflow:hidden}

.tl-page{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start}
.tl-header{background:var(--tl-gradient);border-radius:var(--tl-radius);padding:24px 28px;color:#fff;margin-bottom:20px;box-shadow:0 8px 24px rgba(139,92,246,.25);grid-column:1/-1}
.tl-header h3{margin:0 0 4px;font-weight:700;font-size:20px}
.tl-header p{margin:0;opacity:.75;font-size:13px}
.tl-header-actions{display:flex;gap:8px}

.tl-table-card{background:var(--tl-card);border-radius:var(--tl-radius);border:1px solid var(--tl-border);overflow:hidden}
.tl-toolbar{padding:16px 20px;border-bottom:1px solid var(--tl-border);display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.tl-toolbar input,.tl-toolbar select{border:1.5px solid var(--tl-border);border-radius:8px;padding:7px 12px;font-size:12px;background:#fff;transition:border-color .2s}
.tl-toolbar input:focus,.tl-toolbar select:focus{outline:0;border-color:var(--tl-primary)}
.tl-toolbar input[type=text]{flex:1;min-width:180px}
.tl-tabs{display:flex;gap:4px;padding:0 20px 12px;flex-wrap:wrap}
.tl-tab{padding:5px 14px;border-radius:20px;font-size:11px;font-weight:600;border:1px solid var(--tl-border);background:#fff;cursor:pointer;text-decoration:none;color:#64748b;transition:all .15s}
.tl-tab:hover{border-color:var(--tl-primary);color:var(--tl-primary)}
.tl-tab.active{background:var(--tl-primary);color:#fff;border-color:var(--tl-primary)}

.tl-table{width:100%;border-collapse:collapse}
.tl-table th{background:#f8fafc;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:#64748b;padding:10px 14px;text-align:left;border-bottom:2px solid var(--tl-border);cursor:pointer;user-select:none;white-space:nowrap}
.tl-table th:hover{color:var(--tl-primary)}
.tl-table th .sort-icon{margin-left:4px;opacity:.4;font-size:10px}
.tl-table th.active-sort .sort-icon{opacity:1;color:var(--tl-primary)}
.tl-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#334155;vertical-align:middle}
.tl-table tr:hover td{background:#faf5ff}
.tl-table .tl-file-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.tl-file-pdf{background:#fef2f2;color:#dc2626}
.tl-file-word{background:#eff6ff;color:#2563eb}
.tl-file-ppt{background:#fef3c7;color:#d97706}
.tl-file-excel{background:#ecfdf5;color:#059669}
.tl-file-image{background:#fdf4ff;color:#a855f7}
.tl-file-other{background:#f1f5f9;color:#64748b}
.tl-name{font-weight:600;color:#1e293b;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.tl-name small{display:block;font-weight:400;color:#94a3b8;font-size:11px}

.tl-pagination{padding:12px 20px;display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--tl-border);font-size:12px;color:#64748b}
.tl-pagination .pagination{margin:0;display:flex;gap:4px}
.tl-pagination .pagination li a,.tl-pagination .pagination li span{padding:4px 10px;border-radius:6px;border:1px solid var(--tl-border);font-size:12px;color:#64748b;text-decoration:none}
.tl-pagination .pagination li.active span{background:var(--tl-primary);color:#fff;border-color:var(--tl-primary)}
.tl-pagination .pagination li a:hover{background:var(--tl-primary-light)}

.tl-sidebar{display:flex;flex-direction:column;gap:16px}
.tl-stat-card{background:var(--tl-card);border-radius:var(--tl-radius);border:1px solid var(--tl-border);padding:18px 20px}
.tl-stat-card h5{margin:0 0 14px;font-size:13px;font-weight:700;color:#1e293b}
.tl-stat-row{display:flex;justify-content:space-between;align-items:center;padding:6px 0;font-size:12px}
.tl-stat-row .label{color:#64748b;display:flex;align-items:center;gap:6px}
.tl-stat-row .value{font-weight:700;color:#1e293b}
.tl-bar{height:6px;border-radius:3px;background:#f1f5f9;flex:1;margin:0 10px;overflow:hidden}
.tl-bar-fill{height:100%;border-radius:3px;transition:width .4s ease}
.tl-storage-hero{text-align:center;padding:8px 0 16px}
.tl-storage-hero .big{font-size:28px;font-weight:800;color:var(--tl-primary);line-height:1}
.tl-storage-hero .sub{font-size:11px;color:#94a3b8;margin-top:4px}
.tl-donut-wrap{display:flex;justify-content:center;margin-bottom:12px}
.tl-legend{display:grid;grid-template-columns:1fr 1fr;gap:4px 12px}
.tl-legend-item{display:flex;align-items:center;gap:6px;font-size:11px;color:#64748b}
.tl-legend-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}

.tl-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.55);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.tl-overlay.show{display:flex}
.tl-modal{background:#fff;border-radius:20px;width:92%;max-width:800px;max-height:90vh;overflow-y:auto;box-shadow:0 25px 80px rgba(0,0,0,.3);animation:modalIn .25s ease}
@keyframes modalIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.tl-modal-header{background:var(--tl-gradient);color:#fff;padding:24px 32px;display:flex;justify-content:space-between;align-items:center;border-radius:20px 20px 0 0}
.tl-modal-header h4{margin:0;font-weight:700;font-size:18px}
.tl-modal-header .close-btn{background:rgba(255,255,255,.2);border:none;color:#fff;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:18px;transition:background .15s}
.tl-modal-header .close-btn:hover{background:rgba(255,255,255,.35)}
.tl-modal-body{padding:28px 32px}

.tl-drop-zone{border:2px dashed #c4b5fd;border-radius:16px;padding:40px 20px;text-align:center;background:linear-gradient(135deg,#faf5ff,#ede9fe);cursor:pointer;transition:all .2s;margin-bottom:20px}
.tl-drop-zone:hover,.tl-drop-zone.drag-over{border-color:var(--tl-primary);background:linear-gradient(135deg,#ede9fe,#ddd6fe);transform:scale(1.01)}
.tl-drop-zone .icon{font-size:48px;margin-bottom:12px;display:block}
.tl-drop-zone .title{font-size:15px;font-weight:700;color:#5b21b6;margin-bottom:4px}
.tl-drop-zone .desc{font-size:12px;color:#7c3aed}
.tl-drop-zone .file-info{margin-top:12px;padding:10px 16px;background:#fff;border-radius:10px;display:none;font-size:12px;font-weight:600;color:#059669}

.tl-form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.tl-form-group{margin-bottom:0}
.tl-form-group label{font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;display:block}
.tl-form-group .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;transition:border-color .2s;width:100%}
.tl-form-group .form-control:focus{border-color:var(--tl-primary);box-shadow:0 0 0 3px rgba(139,92,246,.12);outline:none}
.tl-form-group textarea{min-height:80px;resize:vertical}

.tl-subject-list{display:flex;flex-wrap:wrap;gap:6px;max-height:160px;overflow-y:auto;padding:8px 0}
.tl-subject-chip{padding:6px 14px;border-radius:20px;font-size:11px;font-weight:600;border:1.5px solid var(--tl-border);cursor:pointer;transition:all .15s;background:#fff;color:#64748b}
.tl-subject-chip:hover{border-color:#c4b5fd;color:var(--tl-primary)}
.tl-subject-chip.selected{background:var(--tl-primary);color:#fff;border-color:var(--tl-primary)}

.tl-modal-footer{padding:0 32px 28px;display:flex;justify-content:flex-end;gap:10px}
.tl-modal-footer .btn{border-radius:12px;padding:10px 24px;font-size:14px;font-weight:700}
.tl-btn-primary{background:var(--tl-gradient);color:#fff;border:none;box-shadow:0 4px 16px rgba(139,92,246,.3);transition:all .2s}
.tl-btn-primary:hover{box-shadow:0 6px 24px rgba(139,92,246,.4);transform:translateY(-1px)}

@media(max-width:1024px){.tl-page{grid-template-columns:1fr}.tl-sidebar{display:grid;grid-template-columns:1fr 1fr;gap:12px}}
@media(max-width:768px){
    .tl-page{grid-template-columns:1fr}
    .tl-sidebar{grid-template-columns:1fr}
    .tl-toolbar{flex-direction:column}
    .tl-toolbar input[type=text]{width:100%}
    .tl-table th:nth-child(n+5),.tl-table td:nth-child(n+5){display:none}
    .tl-form-row{grid-template-columns:1fr}
    .tl-modal{width:96%;max-width:none}
}
</style>

<div class="tl-page center-management-responsive">
    <div class="tl-header">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
                <h3>📚 Quản lý Tài liệu</h3>
                <p>Giáo trình, tài liệu bổ trợ, bài giảng — quản lý toàn bộ học liệu trung tâm</p>
            </div>
            <div class="tl-header-actions">
                <button onclick="openUploadModal()" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:none;border-radius:10px;padding:10px 20px;font-weight:700;font-size:13px">
                    <i class="fa fa-cloud-upload"></i> Upload tài liệu
                </button>
            </div>
        </div>
    </div>

    <div>
        <div class="tl-tabs">
            <a href="?{{ http_build_query(array_merge(request()->except('loai','page'), [])) }}" class="tl-tab {{ !$filters['loai'] ? 'active' : '' }}">Tất cả ({{ $typeCounts['all'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'), ['loai'=>'pdf'])) }}" class="tl-tab {{ $filters['loai']=='pdf' ? 'active' : '' }}">📕 PDF ({{ $typeCounts['pdf'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'), ['loai'=>'word'])) }}" class="tl-tab {{ $filters['loai']=='word' ? 'active' : '' }}">📘 Word ({{ $typeCounts['word'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'), ['loai'=>'ppt'])) }}" class="tl-tab {{ $filters['loai']=='ppt' ? 'active' : '' }}">📙 PPT ({{ $typeCounts['ppt'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'), ['loai'=>'excel'])) }}" class="tl-tab {{ $filters['loai']=='excel' ? 'active' : '' }}">📗 Excel ({{ $typeCounts['excel'] }})</a>
            <a href="?{{ http_build_query(array_merge(request()->except('page'), ['loai'=>'image'])) }}" class="tl-tab {{ $filters['loai']=='image' ? 'active' : '' }}">🖼 Ảnh ({{ $typeCounts['image'] }})</a>
        </div>

        @if(session('flash_message'))
        <div id="flashMsg" style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:12px;font-size:13px">✓ {{ session('flash_message') }}
            @if(session('public_link'))
            <div style="margin-top:8px;padding:8px 12px;background:#fff;border-radius:8px;display:flex;align-items:center;gap:8px;border:1px solid #a7f3d0">
                <i class="fa fa-link" style="color:#059669"></i>
                <input type="text" id="publicLink" value="{{ session('public_link') }}" readonly style="flex:1;border:none;background:transparent;font-size:12px;color:#1e293b;outline:none">
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('publicLink').value);this.innerHTML='✓ Copied!';setTimeout(()=>{this.innerHTML='<i class=\'fa fa-copy\'></i> Copy'},2000)" style="background:#059669;color:#fff;border:none;border-radius:6px;padding:4px 10px;font-size:11px;font-weight:600;cursor:pointer"><i class="fa fa-copy"></i> Copy</button>
            </div>
            @endif
        </div>
        <script>setTimeout(function(){const e=document.getElementById('flashMsg');if(e && !document.getElementById('publicLink'))e.style.display='none'},3000)</script>
        @endif

        <div class="tl-table-card">
            <form class="tl-toolbar" method="GET">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="🔍 Tìm theo tên tài liệu...">
                <select name="monhoc_id">
                    <option value="">— Môn học —</option>
                    @foreach($subjects as $s)
                    <option value="{{ $s->id }}" {{ $filters['monhoc_id']==$s->id ? 'selected' : '' }}>{{ $s->ten_monhoc }}</option>
                    @endforeach
                </select>
                <select name="program_id">
                    <option value="">— Chương trình —</option>
                    @foreach($programs as $p)
                    <option value="{{ $p->id }}" {{ $filters['program_id']==$p->id ? 'selected' : '' }}>{{ $p->ten }}</option>
                    @endforeach
                </select>
                @if($filters['loai'])<input type="hidden" name="loai" value="{{ $filters['loai'] }}">@endif
                <button type="submit" class="btn btn-xs btn-default" style="border-radius:8px;padding:7px 14px"><i class="fa fa-search"></i> Lọc</button>
                @if($filters['search'] || $filters['monhoc_id'] || $filters['program_id'])
                <a href="/admincp/center/tai-lieu{{ $filters['loai'] ? '?loai='.$filters['loai'] : '' }}" class="btn btn-xs btn-default" style="border-radius:8px;padding:7px 14px"><i class="fa fa-times"></i> Xóa lọc</a>
                @endif
            </form>

            <div style="overflow-x:auto">
            <table class="tl-table">
                <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort'=>'ten','dir'=>($filters['sort']=='ten' && $filters['dir']=='asc')?'desc':'asc'])) }}" style="color:inherit;text-decoration:none">
                            Tên tài liệu <span class="sort-icon">{{ $filters['sort']=='ten' ? ($filters['dir']=='asc' ? '▲' : '▼') : '⇅' }}</span>
                        </a>
                    </th>
                    <th>Loại</th>
                    <th>Môn học</th>
                    <th>
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort'=>'file_size','dir'=>($filters['sort']=='file_size' && $filters['dir']=='desc')?'asc':'desc'])) }}" style="color:inherit;text-decoration:none">
                            Dung lượng <span class="sort-icon">{{ $filters['sort']=='file_size' ? ($filters['dir']=='asc' ? '▲' : '▼') : '⇅' }}</span>
                        </a>
                    </th>
                    <th>
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort'=>'download_count','dir'=>($filters['sort']=='download_count' && $filters['dir']=='desc')?'asc':'desc'])) }}" style="color:inherit;text-decoration:none">
                            Tải <span class="sort-icon">{{ $filters['sort']=='download_count' ? ($filters['dir']=='asc' ? '▲' : '▼') : '⇅' }}</span>
                        </a>
                    </th>
                    <th>
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort'=>'created_at','dir'=>($filters['sort']=='created_at' && $filters['dir']=='desc')?'asc':'desc'])) }}" style="color:inherit;text-decoration:none">
                            Ngày upload <span class="sort-icon">{{ $filters['sort']=='created_at' ? ($filters['dir']=='asc' ? '▲' : '▼') : '⇅' }}</span>
                        </a>
                    </th>
                    <th style="width:90px">Thao tác</th>
                </tr>
                </thead>
                <tbody>
                @forelse($materials as $i => $m)
                @php
                    $icons = ['pdf'=>['📕','tl-file-pdf'],'word'=>['📘','tl-file-word'],'ppt'=>['📙','tl-file-ppt'],'excel'=>['📗','tl-file-excel'],'image'=>['🖼','tl-file-image']];
                    $ic = $icons[$m->loai] ?? ['📄','tl-file-other'];
                @endphp
                <tr>
                    <td style="color:#94a3b8;font-size:11px">{{ $materials->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="tl-file-icon {{ $ic[1] }}">{{ $ic[0] }}</div>
                            <div class="tl-name">
                                {{ $m->ten }}
                                <small>{{ $m->file_name ?? '—' }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;padding:2px 8px;border-radius:6px;background:{{ ['pdf'=>'#fef2f2','word'=>'#eff6ff','ppt'=>'#fef3c7','excel'=>'#ecfdf5','image'=>'#fdf4ff'][$m->loai] ?? '#f1f5f9' }};color:{{ ['pdf'=>'#dc2626','word'=>'#2563eb','ppt'=>'#d97706','excel'=>'#059669','image'=>'#a855f7'][$m->loai] ?? '#64748b' }}">{{ strtoupper($m->loai) }}</span></td>
                    <td style="font-size:12px;color:#64748b">{{ $m->ten_monhoc ?? '—' }}</td>
                    <td style="font-size:12px">
                        @if($m->file_size)
                            {{ $m->file_size > 1048576 ? number_format($m->file_size/1048576,1).' MB' : number_format($m->file_size/1024).' KB' }}
                        @else — @endif
                    </td>
                    <td style="font-size:12px"><i class="fa fa-download" style="color:#94a3b8"></i> {{ $m->download_count ?? 0 }}</td>
                    <td style="font-size:11px;color:#94a3b8">{{ $m->created_at ? \Carbon\Carbon::parse($m->created_at)->format('d/m/Y') : '—' }}</td>
                    <td>
                        <div style="display:flex;gap:4px">
                            @if($m->file_path)
                            @php
                                $isOffice = in_array(strtolower($m->loai ?? ''), ['word', 'ppt', 'excel', 'doc', 'docx', 'xls', 'xlsx', 'pptx']);
                                $previewUrl = $isOffice ? 'https://docs.google.com/viewer?url=' . urlencode(url($m->file_path)) : url($m->file_path);
                            @endphp
                            <a href="{{ $previewUrl }}" target="_blank" class="btn btn-xs btn-info" style="border-radius:6px" title="Xem trước"><i class="fa fa-eye"></i></a>
                            <a href="{{ $m->file_path }}" target="_blank" class="btn btn-xs btn-default" style="border-radius:6px" title="Tải xuống" onclick="trackDownload({{ $m->id }})"><i class="fa fa-download"></i></a>
                            @endif
                            <form action="/admincp/center/tai-lieu/{{ $m->id }}/xoa" method="POST" onsubmit="return confirm('Xóa tài liệu này?')" style="display:inline">@csrf
                                <button class="btn btn-xs btn-danger" style="border-radius:6px"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:60px;color:#94a3b8">
                    <div style="font-size:48px;margin-bottom:12px">📚</div>
                    Chưa có tài liệu nào
                </td></tr>
                @endforelse
                </tbody>
            </table>
            </div>

            <div class="tl-pagination">
                <span>Hiển thị {{ $materials->firstItem() ?? 0 }}–{{ $materials->lastItem() ?? 0 }} / {{ $materials->total() }} bản ghi</span>
                {{ $materials->appends(request()->all())->links() }}
            </div>
        </div>
    </div>

    <div class="tl-sidebar">
        <div class="tl-stat-card">
            <h5>💾 Tổng dung lượng</h5>
            <div class="tl-storage-hero">
                <div class="big">{{ $stats['total_size'] > 1073741824 ? number_format($stats['total_size']/1073741824, 1) . ' GB' : number_format($stats['total_size']/1048576, 1) . ' MB' }}</div>
                <div class="sub">{{ $typeCounts['all'] }} tài liệu · {{ $stats['recent_count'] }} mới trong 7 ngày</div>
            </div>
        </div>

        <div class="tl-stat-card">
            <h5>📊 Phân bổ theo loại</h5>
            <div class="tl-donut-wrap">
                <canvas id="typeChart" width="200" height="200"></canvas>
            </div>
            <div class="tl-legend">
                @php $colors = ['pdf'=>'#dc2626','word'=>'#2563eb','ppt'=>'#d97706','excel'=>'#059669','image'=>'#a855f7','other'=>'#94a3b8']; @endphp
                @foreach($stats['by_type'] as $t)
                <div class="tl-legend-item">
                    <span class="tl-legend-dot" style="background:{{ $colors[$t->loai] ?? '#94a3b8' }}"></span>
                    {{ strtoupper($t->loai) }} ({{ $t->cnt }})
                </div>
                @endforeach
            </div>
        </div>

        <div class="tl-stat-card">
            <h5>🏷 Top môn học</h5>
            @php $maxSubj = $stats['by_subject']->max('cnt') ?: 1; @endphp
            @foreach($stats['by_subject'] as $s)
            <div class="tl-stat-row">
                <span class="label" style="flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $s->ten_monhoc }}</span>
                <div class="tl-bar"><div class="tl-bar-fill" style="width:{{ round($s->cnt/$maxSubj*100) }}%;background:var(--tl-primary)"></div></div>
                <span class="value">{{ $s->cnt }}</span>
            </div>
            @endforeach
            @if($stats['by_subject']->isEmpty())
            <div style="text-align:center;color:#94a3b8;font-size:12px;padding:12px 0">Chưa có dữ liệu</div>
            @endif
        </div>

        <div class="tl-stat-card">
            <h5>🔥 Tải nhiều nhất</h5>
            @foreach($stats['top_downloaded'] as $d)
            <div class="tl-stat-row">
                <span class="label">
                    {{ ['pdf'=>'📕','word'=>'📘','ppt'=>'📙','excel'=>'📗','image'=>'🖼'][$d->loai] ?? '📄' }}
                    <span style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:inline-block">{{ $d->ten }}</span>
                </span>
                <span class="value">{{ $d->download_count }}</span>
            </div>
            @endforeach
            @if($stats['top_downloaded']->isEmpty())
            <div style="text-align:center;color:#94a3b8;font-size:12px;padding:12px 0">Chưa có lượt tải</div>
            @endif
        </div>
    </div>
</div>

<div class="tl-overlay" id="uploadOverlay" onclick="if(event.target===this)closeUploadModal()">
    <div class="tl-modal">
        <div class="tl-modal-header">
            <h4><i class="fa fa-cloud-upload"></i> Upload tài liệu mới</h4>
            <button class="close-btn" onclick="closeUploadModal()">&times;</button>
        </div>
        <form action="/admincp/center/tai-lieu/upload" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="tl-modal-body">
                <div class="tl-drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                    <span class="icon">📁</span>
                    <div class="title">Kéo thả file vào đây hoặc bấm để chọn</div>
                    <div class="desc">PDF, Word, Excel, PPT, Ảnh · Tối đa 50MB</div>
                    <div class="file-info" id="fileInfo"></div>
                    <input type="file" name="file" id="fileInput" style="display:none" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.mp4,.zip,.rar" required>
                </div>

                <div class="tl-form-row">
                    <div class="tl-form-group">
                        <label>Tên tài liệu <span style="color:#ef4444">*</span></label>
                        <input type="text" name="ten" class="form-control" required placeholder="Nhập tên tài liệu">
                    </div>
                    <div class="tl-form-group">
                        <label>Chương trình</label>
                        <select name="program_id" class="form-control">
                            <option value="">— Không chọn —</option>
                            @foreach($programs as $p)
                            <option value="{{ $p->id }}">{{ $p->ten }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="tl-form-group" style="margin-bottom:16px">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="3" placeholder="Mô tả ngắn về tài liệu..."></textarea>
                </div>

                <div class="tl-form-group">
                    <label>Chọn môn học</label>
                    <input type="hidden" name="monhoc_id" id="selectedMonhoc" value="">
                    <div class="tl-subject-list">
                        <div class="tl-subject-chip" data-id="" onclick="selectSubject(this)" style="border-style:dashed">🚫 Không chọn</div>
                        @foreach($subjects as $s)
                        <div class="tl-subject-chip" data-id="{{ $s->id }}" onclick="selectSubject(this)">{{ $s->ten_monhoc }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="tl-modal-footer">
                <button type="button" class="btn btn-default" onclick="closeUploadModal()" style="border-radius:12px">Hủy</button>
                <button type="submit" class="btn tl-btn-primary"><i class="fa fa-cloud-upload"></i> Upload</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
function openUploadModal(){document.getElementById('uploadOverlay').classList.add('show')}
function closeUploadModal(){document.getElementById('uploadOverlay').classList.remove('show')}

const dz=document.getElementById('dropZone'),fi=document.getElementById('fileInput');
['dragenter','dragover'].forEach(function(e){dz.addEventListener(e,function(ev){ev.preventDefault();dz.classList.add('drag-over')})});
['dragleave','drop'].forEach(function(e){dz.addEventListener(e,function(ev){ev.preventDefault();dz.classList.remove('drag-over')})});
dz.addEventListener('drop',function(e){fi.files=e.dataTransfer.files;showFileInfo()});
fi.addEventListener('change',showFileInfo);

function showFileInfo(){
    const f=fi.files[0]; if(!f) return;
    const info=document.getElementById('fileInfo');
    const size=f.size>1048576?(f.size/1048576).toFixed(1)+' MB':(f.size/1024).toFixed(0)+' KB';
    const icons={'pdf':'📕','doc':'📘','docx':'📘','ppt':'📙','pptx':'📙','xls':'📗','xlsx':'📗','jpg':'🖼','jpeg':'🖼','png':'🖼'};
    const ext=f.name.split('.').pop().toLowerCase();
    info.innerHTML=(icons[ext]||'📄')+' '+f.name+' <span style="color:#64748b">('+size+')</span>';
    info.style.display='block';
    const nameInput=document.querySelector('[name=ten]');
    if(!nameInput.value) nameInput.value=f.name.replace(/\.[^.]+$/,'').replace(/[-_]/g,' ');
}

function selectSubject(el){
    document.querySelectorAll('.tl-subject-chip').forEach(function(c){c.classList.remove('selected')});
    el.classList.add('selected');
    document.getElementById('selectedMonhoc').value=el.dataset.id;
}

function trackDownload(id){
    fetch('/admincp/center/tai-lieu/'+id+'/download',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}}).catch(function(){});
}

(function(){
    const ctx=document.getElementById('typeChart');
    if(!ctx) return;
    const data=@json($stats['by_type']);
    const colors={'pdf':'#dc2626','word':'#2563eb','ppt':'#d97706','excel':'#059669','image':'#a855f7','other':'#94a3b8','video':'#ec4899','archive':'#f59e0b'};
    new Chart(ctx,{
        type:'doughnut',
        data:{
            labels:data.map(function(d){return d.loai.toUpperCase()}),
            datasets:[{data:data.map(function(d){return d.cnt}),backgroundColor:data.map(function(d){return colors[d.loai]||'#94a3b8'}),borderWidth:2,borderColor:'#fff'}]
        },
        options:{
            cutout:'65%',
            plugins:{legend:{display:false},tooltip:{bodyFont:{size:12}}},
            responsive:false
        }
    });
})();
</script>
@endsection
