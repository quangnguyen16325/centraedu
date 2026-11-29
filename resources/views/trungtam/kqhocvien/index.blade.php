@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', $pageTitle)

@section('content')
<style>
.lr-page{font-family:Inter,system-ui,-apple-system,sans-serif;color:#0f172a}
.lr-search{display:flex;gap:8px;margin:0 0 16px;flex-wrap:wrap}
.lr-search input{flex:1;min-width:220px;height:40px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;font-size:14px}
.lr-search button,.lr-search a{height:40px;border-radius:10px;padding:0 16px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.lr-search button{border:0;background:#8b1e28;color:#fff}
.lr-search a{border:1px solid #cbd5e1;color:#475569;background:#fff}
.lr-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:14px}
.lr-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px;display:flex;flex-direction:column;gap:10px}
.lr-card-head{display:flex;justify-content:space-between;gap:8px;align-items:flex-start}
.lr-card-name{font-size:15px;font-weight:800;line-height:1.35;margin:0}
.lr-card-course{margin:6px 0 0;font-size:13px;font-weight:600;color:#475569;line-height:1.4}
.lr-card-code{display:inline-block;margin-top:4px;font-size:12px;font-weight:700;color:#475569;background:#f1f5f9;border-radius:6px;padding:2px 8px}
.lr-card-meta{display:flex;gap:14px;flex-wrap:wrap;font-size:13px;color:#64748b}
.lr-card-actions{display:flex;gap:8px;margin-top:auto}
.lr-card-actions a{flex:1;display:inline-flex;justify-content:center;align-items:center;gap:6px;height:38px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;border:1px solid #e2e8f0;color:#334155;background:#fff}
.lr-card-actions a:hover{border-color:#8b1e28;color:#8b1e28;text-decoration:none}
.lr-empty{background:#fff;border:1px dashed #cbd5e1;border-radius:14px;padding:40px 16px;text-align:center;color:#64748b}
</style>

<div class="col-md-12 lr-page">
    <x-center.page-header
        title="{{ $pageTitle }}"
        description="{{ $pageSubtitle }}"
        icon="fa-trophy"
    />

    <form class="lr-search" method="GET" action="{{ $indexUrl }}">
        <input type="text" name="q" value="{{ $search }}" maxlength="100" placeholder="Tìm tên hoặc mã lớp..." aria-label="Tìm lớp">
        <button type="submit"><i class="fa fa-search"></i> Tìm</button>
        @if('' !== $search)
            <a href="{{ $indexUrl }}"><i class="fa fa-refresh"></i> Đặt lại</a>
        @endif
    </form>

    @if(empty($classes))
        <div class="lr-empty"><i class="fa fa-folder-open-o"></i> Chưa có lớp nào thuộc nhóm này.</div>
    @else
        <div class="lr-grid">
            @foreach($classes as $class)
                <article class="lr-card">
                    <div class="lr-card-head">
                        <div>
                            <h3 class="lr-card-name">{{ $class['name'] }}</h3>
                            @if($class['code'])
                                <span class="lr-card-code">{{ $class['code'] }}</span>
                            @endif
                            @if($class['course_name'])
                                <p class="lr-card-course"><i class="fa fa-book"></i> {{ $class['course_name'] }}</p>
                            @endif
                        </div>
                        @if($class['status_label'])
                            <span class="cd-badge {{ $class['status_badge'] }}">{{ $class['status_label'] }}</span>
                        @endif
                    </div>
                    <div class="lr-card-meta">
                        <span><i class="fa fa-calendar"></i> {{ $class['date_range'] }}</span>
                        <span><i class="fa fa-users"></i> {{ $class['students'] }} học viên</span>
                        <span><i class="fa fa-file-text-o"></i> {{ $class['attempts'] }} lượt thi</span>
                    </div>
                    <div class="lr-card-actions">
                        <a href="{{ $class['detail_url'] }}"><i class="fa fa-eye"></i> Xem chi tiết</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
