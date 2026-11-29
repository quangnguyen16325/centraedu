@extends('trungtam.center_sv_master')
@section('page_title', 'Học tập trực tuyến')
@section('content')
<style>
.el-hero{background:linear-gradient(135deg,#0f172a 0%,#1e293b 50%,#312e81 100%);border-radius:20px;padding:36px 40px;color:#fff;margin-bottom:28px;position:relative;overflow:hidden}
.el-hero::before{content:'';position:absolute;top:-50%;right:-10%;width:500px;height:500px;background:radial-gradient(circle,rgba(99,102,241,.2),transparent 70%);border-radius:50%}
.el-progress-ring{width:90px;height:90px;position:relative;flex-shrink:0}
.el-progress-ring svg{transform:rotate(-90deg)}
.el-progress-ring .bg{fill:none;stroke:rgba(255,255,255,.1);stroke-width:6}
.el-progress-ring .fill{fill:none;stroke:var(--primary-light,#3B82F6);stroke-width:6;stroke-linecap:round;transition:stroke-dashoffset .6s ease}
.el-tabs{display:inline-flex;gap:6px;background:#f1f5f9;border-radius:12px;padding:5px;margin-bottom:24px;border:1px solid #e2e8f0}
.el-tab{padding:8px 18px;border-radius:8px;border:none;background:transparent;font-size:13px;font-weight:600;color:#64748b;cursor:pointer;transition:all .2s;outline:none;display:inline-flex;align-items:center;gap:6px;font-family:inherit}
.el-tab:hover{color:#1e293b;background:rgba(255,255,255,.6)}
.el-tab.active{background:#fff;color:var(--primary-color,#1E3A8A);font-weight:700;box-shadow:0 1px 4px rgba(0,0,0,.08)}
.el-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
.el-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;transition:all .2s;cursor:pointer;text-decoration:none;color:inherit}
.el-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.08);color:inherit;text-decoration:none}
.el-card-thumb{height:140px;display:flex;align-items:center;justify-content:center;position:relative}
.el-card-body{padding:14px 16px}
.el-card-title{font-size:14px;font-weight:700;color:#1e293b;margin:0 0 6px;line-height:1.3}
.el-card-meta{font-size:11px;color:#94a3b8;display:flex;gap:12px;align-items:center}
.el-card-progress{height:4px;background:#e2e8f0;border-radius:2px;margin-top:10px;overflow:hidden}
.el-card-progress-fill{height:100%;border-radius:2px;background:linear-gradient(90deg,var(--primary-color,#1E3A8A),var(--primary-light,#3B82F6))}
.el-type-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#fff}
.el-section{background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:16px;overflow:hidden}
.el-section-head{padding:14px 20px;border-bottom:1px solid #f1f5f9;font-weight:700;font-size:14px;color:#1e293b}
.el-item{padding:12px 20px;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:12px;transition:background .15s;cursor:pointer;text-decoration:none;color:inherit}
.el-item:last-child{border:none}
.el-item:hover{background:#f8fafc;text-decoration:none;color:inherit}
.el-done{color:#10b981;font-size:14px}
.el-not-done{color:#d1d5db;font-size:14px}
</style>

<x-center.page-header
    title="Học tập trực tuyến"
    :description="'Theo dõi ' . $stats['completed'] . '/' . $stats['total_lessons'] . ' bài đã hoàn thành.'"
    icon="fa-play-circle"
    :badge="$stats['progress_pct'] . '% hoàn thành'"
/>

{{-- Tabs --}}
<div class="el-tabs">
    <button class="el-tab active" onclick="showEL('lessons')">📹 Bài giảng</button>
    <button class="el-tab" onclick="showEL('docs')">📄 Tài liệu</button>
    <button class="el-tab" onclick="showEL('bysubject')">📖 Theo môn</button>
</div>

{{-- TAB: Lessons Grid --}}
<div id="el-lessons">
<div class="el-grid">
@foreach($lessons as $bg)
@php
    $colors = [
        'video' => ['var(--primary-dark, #172554)', 'var(--primary-color, #1E3A8A)'],
        'audio' => ['var(--primary-color, #1E3A8A)', 'var(--primary-light, #3B82F6)'],
        'scorm' => ['#6e1212', '#942626'],
        'xapi' => ['#500d0d', '#751818'],
    ];
    $c = $colors[$bg->loai] ?? ['var(--primary-color, #1E3A8A)', 'var(--primary-light, #3B82F6)'];
    $isDone = in_array($bg->id, $completedIds);
@endphp
<a href="{{ $hvBase }}/hoc-tap/{{ $bg->id }}" class="el-card">
    <div class="el-card-thumb" style="background:linear-gradient(135deg,{{ $c[0] }},{{ $c[1] }})">
        <i class="fa fa-{{ $bg->loai=='video'?'play-circle':($bg->loai=='audio'?'headphones':'file-code-o') }}" style="font-size:36px;color:rgba(255,255,255,.6)"></i>
        @if($isDone)<span style="position:absolute;top:8px;right:8px;background:#10b981;color:#fff;padding:2px 8px;border-radius:6px;font-size:10px;font-weight:700">✓ Hoàn thành</span>@endif
    </div>
    <div class="el-card-body">
        <h4 class="el-card-title">{{ $bg->tieu_de ?? $bg->ten ?? 'Bài giảng #'.$bg->id }}</h4>
        <div class="el-card-meta">
            <span><i class="fa fa-{{ $bg->loai=='video'?'film':'headphones' }}"></i> {{ strtoupper($bg->loai) }}</span>
            @if($bg->ten_monhoc ?? false)<span><i class="fa fa-book"></i> {{ Illuminate\Support\Str::limit($bg->ten_monhoc, 20) }}</span>@endif
        </div>
        <div class="el-card-progress">
            <div class="el-card-progress-fill" style="width:{{ $isDone ? 100 : 0 }}%"></div>
        </div>
    </div>
</a>
@endforeach
</div>
@if(count($lessons)==0)<div style="text-align:center;padding:60px;color:#94a3b8"><i class="fa fa-film" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>Chưa có bài giảng nào</div>@endif
</div>

{{-- TAB: Documents --}}
<div id="el-docs" style="display:none">
<div class="el-grid">
@foreach($docs as $doc)
@php
    $docUrl = $doc->file_url ?? $doc->file_path ?? '#';
    if ($docUrl && !str_starts_with($docUrl, 'http://') && !str_starts_with($docUrl, 'https://') && !str_starts_with($docUrl, '#')) {
        $docUrl = str_starts_with($docUrl, '/') ? $docUrl : '/storage/' . ltrim($docUrl, '/');
    }
@endphp
<a href="{{ $docUrl }}" target="_blank" class="el-card">
    <div class="el-card-thumb" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)">
        <i class="fa fa-file-{{ $doc->loai=='pdf'?'pdf-o':($doc->loai=='word'?'word-o':'text-o') }}" style="font-size:36px;color:rgba(255,255,255,.6)"></i>
    </div>
    <div class="el-card-body">
        <h4 class="el-card-title">{{ $doc->ten }}</h4>
        <div class="el-card-meta">
            <span><i class="fa fa-file"></i> {{ strtoupper($doc->loai ?? 'PDF') }}</span>
            <span><i class="fa fa-download"></i> {{ $doc->download_count ?? 0 }}</span>
        </div>
    </div>
</a>
@endforeach
</div>
@if(count($docs)==0)<div style="text-align:center;padding:60px;color:#94a3b8"><i class="fa fa-file-text" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>Chưa có tài liệu nào</div>@endif
</div>

{{-- TAB: By Subject --}}
<div id="el-bysubject" style="display:none">
@foreach($bySubject as $sub)
<div class="el-section">
    <div class="el-section-head"><i class="fa fa-graduation-cap" style="color:#6366f1"></i> {{ $sub->ten_monhoc }} <span style="font-weight:400;color:#94a3b8;font-size:12px">({{ $sub->lesson_count }} bài)</span></div>
    @foreach($sub->lessons ?? [] as $bg)
    @php $isDone2 = in_array($bg->id, $completedIds); @endphp
    <a href="{{ $hvBase }}/hoc-tap/{{ $bg->id }}" class="el-item">
        <span class="{{ $isDone2 ? 'el-done' : 'el-not-done' }}"><i class="fa fa-{{ $isDone2 ? 'check-circle' : 'circle-o' }}"></i></span>
        <div class="el-type-icon" style="background:{{ $bg->loai=='video'?'#6366f1':'#ec4899' }}"><i class="fa fa-{{ $bg->loai=='video'?'play':'headphones' }}"></i></div>
        <div style="flex:1">
            <div style="font-weight:500;font-size:13px;color:#1e293b">{{ $bg->tieu_de ?? $bg->ten ?? 'Bài #'.$bg->id }}</div>
            <div style="font-size:11px;color:#94a3b8">{{ strtoupper($bg->loai) }}</div>
        </div>
    </a>
    @endforeach
</div>
@endforeach
@if(count($bySubject)==0)<div style="text-align:center;padding:60px;color:#94a3b8">Chưa có dữ liệu</div>@endif
</div>

<script>
function showEL(t){
    ['lessons','docs','bysubject'].forEach(id=>{
        document.getElementById('el-'+id).style.display = id===t?'block':'none';
    });
    document.querySelectorAll('.el-tab').forEach((el,i)=>{
        el.classList.toggle('active', ['lessons','docs','bysubject'][i]===t);
    });
}
</script>
@endsection
