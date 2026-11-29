@extends("trungtam.center_gv_master")
@section("page_title", $filter_labels['page_title'])
@section("content")
@php
    $teacherProgramHost = strtolower(request()->getHost());
    $isKotoraTeacherProgram = $teacherProgramHost === 'kotora.edu.vn'
        || str_ends_with($teacherProgramHost, '.kotora.edu.vn')
        || $teacherProgramHost === 'kotora.test'
        || (in_array($teacherProgramHost, ['127.0.0.1', 'localhost', '::1'], true) && request()->getPort() === 8001);
@endphp
<style>
.gcp-page{--gcp-primary:#1E3A8A;--gcp-dark:#172554;--gcp-light:#3B82F6;--gcp-rgb:30, 58, 138}
.gcp-page--kotora{--gcp-primary:#0d1830;--gcp-dark:#071026;--gcp-light:#1a2e5a;--gcp-rgb:13,24,48}
.gcp-hero{background:linear-gradient(135deg,var(--gcp-dark),var(--gcp-primary) 65%,var(--gcp-light));border-radius:18px;padding:28px 30px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.gcp-hero:after{content:'';position:absolute;right:-50px;top:-40px;width:220px;height:220px;background:radial-gradient(circle,rgba(255,255,255,.18),transparent 70%)}
.gcp-hero h3{margin:0 0 8px;font-size:22px;font-weight:800;position:relative}
.gcp-hero p{margin:0;opacity:.85;font-size:13px;max-width:760px;position:relative}
.gcp-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:18px 0 20px}
.gcp-stat{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px}
.gcp-stat .num{font-size:28px;font-weight:800;color:#0f172a;line-height:1}
.gcp-stat .lbl{font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-top:6px}
.gcp-shell{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:18px 20px}
.gcp-shell h4{margin:0 0 6px;font-size:16px;font-weight:800;color:#1e293b}
.gcp-shell p{margin:0 0 16px;color:#64748b;font-size:13px}
.gcp-filters{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:18px}
.gcp-filters input,.gcp-filters select{border:1px solid #e2e8f0;border-radius:10px;padding:9px 12px;font-size:13px;background:#f8fafc;min-width:180px}
.gcp-filters .gcp-btn{border:none;border-radius:10px;padding:9px 14px;font-size:13px;font-weight:700;cursor:pointer}
.gcp-btn-primary{background:var(--gcp-primary);color:#fff}
.gcp-btn-primary:hover{background:var(--gcp-dark);color:#fff}
.gcp-btn-clear{background:#f1f5f9;color:#64748b;text-decoration:none;display:inline-flex;align-items:center}
.gcp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
.gcp-card{display:flex;flex-direction:column;background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;box-shadow:0 2px 4px rgba(15,23,42,.04);transition:box-shadow .2s,transform .2s;text-decoration:none;color:inherit}
.gcp-card:hover{border-color:rgba(var(--gcp-rgb),.35);box-shadow:0 10px 20px rgba(15,23,42,.08);transform:translateY(-2px);text-decoration:none;color:inherit}
.gcp-cover{height:148px;position:relative;background-position:center;background-size:cover;background-repeat:no-repeat;background-color:#f1f5f9}
.gcp-cover-badges{position:absolute;left:10px;right:10px;bottom:10px;display:flex;justify-content:space-between;gap:8px}
.gcp-cover-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:999px;background:rgba(var(--gcp-rgb),.85);color:#fff;font-size:11px;font-weight:700}
.gcp-body{padding:14px 14px 16px;display:flex;flex-direction:column;gap:8px;flex:1}
.gcp-title{margin:0;font-size:15px;font-weight:800;color:#0f172a;line-height:1.35;min-height:40px}
.gcp-meta{font-size:12px;color:#64748b;font-weight:600}
.gcp-author{font-size:12px;color:#334155;font-weight:600}
.gcp-desc{font-size:12px;color:#64748b;line-height:1.55;min-height:38px}
.gcp-footer{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:auto;padding-top:10px;border-top:1px solid #f1f5f9}
.gcp-stars{color:#f59e0b;font-size:13px;font-weight:700;letter-spacing:1px}
.gcp-rating-count{color:#64748b;font-weight:600;font-size:12px;margin-left:4px}
.gcp-students{color:#64748b;font-size:12px;font-weight:600;white-space:nowrap}
.gcp-empty{padding:60px 18px;text-align:center;color:#94a3b8;border:1px dashed #cbd5e1;border-radius:16px;background:#fff}
.gcp-empty i{font-size:42px;display:block;margin-bottom:12px;color:var(--gcp-primary)}
@media(max-width:640px){.gcp-filters input,.gcp-filters select{min-width:100%;flex:1 1 100%}}
</style>

<div class="gcp-page {{ $isKotoraTeacherProgram ? 'gcp-page--kotora' : '' }}">
<div class="gcp-hero">
    <h3>{{ $filter_labels['page_title'] }}</h3>
    <p>{{ $filter_labels['page_subtitle'] }}</p>
</div>

<div class="gcp-stats">
    <div class="gcp-stat"><div class="num">{{ $stats['program_count'] }}</div><div class="lbl">{{ $stats['program_label'] }}</div></div>
    <div class="gcp-stat"><div class="num">{{ $stats['class_count'] }}</div><div class="lbl">{{ $stats['class_label'] }}</div></div>
    <div class="gcp-stat"><div class="num">{{ $stats['student_count'] }}</div><div class="lbl">{{ $stats['student_label'] }}</div></div>
    <div class="gcp-stat"><div class="num">{{ $stats['material_count'] }}</div><div class="lbl">{{ $stats['material_label'] }}</div></div>
</div>

<div class="gcp-shell">
    <h4>{{ $filter_labels['list_title'] }}</h4>
    <p>{{ $filter_labels['list_subtitle'] }}</p>

    <form class="gcp-filters" method="GET" action="{{ $filter_labels['form_action'] }}">
        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="{{ $filter_labels['search_placeholder'] }}">
        <select name="category_id">
            <option value="">{{ $filter_labels['category_all_label'] }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int) ($filters['category_id'] ?? 0) === (int) $category->id)>{{ $category->ten }}</option>
            @endforeach
        </select>
        <select name="sort" aria-label="{{ $filter_labels['sort_label'] }}">
            @foreach($filter_labels['sort_options'] as $sortValue => $sortLabel)
                <option value="{{ $sortValue }}" @selected(($filters['sort'] ?? '') === $sortValue)>{{ $sortLabel }}</option>
            @endforeach
        </select>
        <button type="submit" class="gcp-btn gcp-btn-primary"><i class="fa fa-filter"></i> {{ $filter_labels['filter_submit_label'] }}</button>
        @if($has_active_filters)
            <a class="gcp-btn gcp-btn-clear" href="{{ $filter_labels['clear_url'] }}"><i class="fa fa-refresh"></i> {{ $filter_labels['filter_clear_label'] }}</a>
        @endif
    </form>

    @if($programs->isEmpty())
        <div class="gcp-empty">
            <i class="fa {{ $filter_labels['empty_icon'] }}"></i>
            {{ $empty_display_message }}
        </div>
    @else
        <div class="gcp-grid">
            @foreach($programs as $program)
                <a class="gcp-card" href="{{ $program['card_url'] }}">
                    <div class="gcp-cover" style="background-image:url('{{ $program['thumbnail_url'] }}');">
                        <div class="gcp-cover-badges">
                            <span class="gcp-cover-badge"><i class="fa {{ $program['lesson_badge_icon'] }}"></i> {{ $program['lesson_count'] }}</span>
                            <span class="gcp-cover-badge"><i class="fa {{ $program['duration_badge_icon'] }}"></i> {{ $program['duration_label'] }}</span>
                        </div>
                    </div>
                    <div class="gcp-body">
                        <h5 class="gcp-title">{{ $program['name'] }}</h5>
                        <div class="gcp-meta">{{ $program['version_label'] }}</div>
                        <div class="gcp-author">{{ $program['author_label'] }}</div>
                        <div class="gcp-desc">{{ $program['description'] }}</div>
                        <div class="gcp-footer">
                            <div>
                                <span class="gcp-stars">{{ $program['rating_stars'] }}</span>
                                <span class="gcp-rating-count">{{ $program['rating_score'] }} ({{ $program['rating_count'] }})</span>
                            </div>
                            <div class="gcp-students"><i class="fa {{ $program['student_badge_icon'] }}"></i> {{ $program['student_count'] }}</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
</div>
@endsection
