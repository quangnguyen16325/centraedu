@extends("trungtam.center_sv_master")
@section("page_title", "Bài học")
@section("content")
<style>
/* ── Filter Bar ── */
.lrn-filter-bar{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:20px 24px;margin-bottom:20px}
.lrn-filter-row{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.lrn-search{position:relative;flex:1;min-width:220px}
.lrn-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px}
.lrn-search input{width:100%;padding:10px 14px 10px 40px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:inherit;outline:none;transition:border-color .2s;box-sizing:border-box}
.lrn-search input:focus{border-color:#3b82f6}
.lrn-select{padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:inherit;outline:none;background:#fff;cursor:pointer;min-width:160px;transition:border-color .2s;-webkit-appearance:none}
.lrn-select:focus{border-color:#3b82f6}
.lrn-filter-btn{padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:6px;transition:all .2s}
.lrn-filter-btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border:none;box-shadow:0 2px 8px rgba(59,130,246,.2)}
.lrn-filter-btn-primary:hover{box-shadow:0 4px 16px rgba(59,130,246,.35);transform:translateY(-1px)}
.lrn-filter-btn-ghost{background:#fff;color:#64748b;border:2px solid #e2e8f0}
.lrn-filter-btn-ghost:hover{border-color:#94a3b8;color:#334155}
.lrn-status-pills{display:flex;gap:6px;flex-wrap:wrap}
.lrn-pill{padding:7px 16px;border-radius:20px;font-size:12px;font-weight:600;cursor:pointer;border:2px solid #e2e8f0;background:#fff;color:#64748b;transition:all .2s;text-decoration:none}
.lrn-pill:hover{border-color:#93c5fd;color:#2563eb;text-decoration:none}
.lrn-pill.active{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border-color:transparent;box-shadow:0 2px 8px rgba(59,130,246,.25)}

/* ── Header ── */
.lrn-header{background:linear-gradient(135deg,#1e293b,#334155);border-radius:16px;padding:28px 32px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.lrn-header::before{content:'';position:absolute;top:-50px;right:-30px;width:200px;height:200px;border-radius:50%;background:rgba(59,130,246,.12)}
.lrn-header::after{content:'';position:absolute;bottom:-40px;left:40%;width:150px;height:150px;border-radius:50%;background:rgba(139,92,246,.08)}

/* ── Cards ── */
.lrn-card{background:#fff;border-radius:14px;border:1.5px solid #e2e8f0;margin-bottom:10px;transition:all .25s;overflow:hidden}
.lrn-card:hover{border-color:#93c5fd;box-shadow:0 4px 20px rgba(59,130,246,.08);transform:translateY(-1px)}
.lrn-card-body{display:flex;align-items:center;gap:14px;padding:16px 20px}
.lrn-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.lrn-icon-video{background:linear-gradient(135deg,#fee2e2,#fecaca);color:#dc2626}
.lrn-icon-doc{background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb}
.lrn-icon-quiz{background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706}
.lrn-icon-default{background:linear-gradient(135deg,#f1f5f9,#e2e8f0);color:#64748b}
.lrn-info{flex:1;min-width:0}
.lrn-title{font-size:14px;font-weight:600;color:#1e293b;margin-bottom:3px;line-height:1.35}
.lrn-meta{font-size:11px;color:#94a3b8;display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.lrn-meta .class-tag{background:#eff6ff;color:#2563eb;padding:1px 8px;border-radius:6px;font-weight:500;font-size:10px}
.lrn-actions{display:flex;gap:8px;align-items:center;flex-shrink:0}
.lrn-check{width:30px;height:30px;border-radius:8px;cursor:pointer;border:2px solid #d1d5db;display:flex;align-items:center;justify-content:center;transition:all .2s;background:#fff}
.lrn-check:hover{border-color:#3b82f6;background:#eff6ff}
.lrn-check.done{background:linear-gradient(135deg,#10b981,#059669);border-color:#10b981;color:#fff}
.lrn-check i{font-size:12px}
.lrn-link{padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .15s;display:inline-flex;align-items:center;gap:4px}
.lrn-link-blue{color:#3b82f6;background:#eff6ff}.lrn-link-blue:hover{background:#dbeafe;color:#1d4ed8;text-decoration:none}
.lrn-link-amber{color:#d97706;background:#fef3c7}.lrn-link-amber:hover{background:#fde68a;color:#b45309;text-decoration:none}

/* ── Progress ── */
.lrn-progress-wrap{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:18px 22px;margin-bottom:16px;display:flex;align-items:center;gap:20px}
.lrn-pbar{flex:1;height:8px;background:#e2e8f0;border-radius:8px;overflow:hidden}
.lrn-pfill{height:100%;border-radius:8px;background:linear-gradient(90deg,#3b82f6,#8b5cf6);transition:width .5s}

/* ── Empty ── */
.lrn-empty{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:80px 40px;text-align:center;color:#94a3b8}
.lrn-empty i{font-size:56px;display:block;margin-bottom:16px;color:#cbd5e1}

/* ── Content preview ── */
.lrn-content-preview{padding:0 20px 16px;margin-top:-6px}
.lrn-content-preview div{font-size:13px;color:#475569;line-height:1.6;background:#f8fafc;border-radius:10px;padding:12px 16px;border-left:4px solid #3b82f6}

/* ── Results info ── */
.lrn-results{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;font-size:13px;color:#64748b}
.lrn-results strong{color:#1e293b}
</style>

{{-- ═══ HEADER ═══ --}}
<div class="lrn-header">
    <div style="display:flex;justify-content:space-between;align-items:center;position:relative;z-index:1;flex-wrap:wrap;gap:12px">
        <div>
            <h3 style="margin:0 0 4px;font-size:20px;font-weight:800">📖 Bài học của tôi</h3>
            <p style="margin:0;opacity:.6;font-size:13px">Nội dung bài học từ các khóa đã đăng ký</p>
        </div>
        <div style="display:flex;gap:16px">
            @php
                $total = count($lessons);
                $completed = collect($lessons)->filter(fn($l) => in_array($l->id, $progressIds))->count();
                $pct = $total > 0 ? round($completed / $total * 100) : 0;
            @endphp
            <div style="text-align:center">
                <div style="font-size:24px;font-weight:800">{{ $completed }}/{{ $total }}</div>
                <div style="font-size:10px;opacity:.5;text-transform:uppercase;letter-spacing:.5px">Hoàn thành</div>
            </div>
            <div style="text-align:center">
                <div style="font-size:24px;font-weight:800;color:#818cf8">{{ $pct }}%</div>
                <div style="font-size:10px;opacity:.5;text-transform:uppercase;letter-spacing:.5px">Tiến độ</div>
            </div>
        </div>
    </div>
    @if($total > 0)
    <div style="position:relative;z-index:1;margin-top:16px;max-width:500px">
        <div style="height:6px;background:rgba(255,255,255,.1);border-radius:3px;overflow:hidden">
            <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#818cf8,#a78bfa);border-radius:3px;transition:width .8s"></div>
        </div>
    </div>
    @endif
</div>

{{-- ═══ FILTER BAR ═══ --}}
<div class="lrn-filter-bar">
    <form method="GET" id="filterForm">
        <div class="lrn-filter-row">
            <div class="lrn-search">
                <i class="fa fa-search"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm bài học, tên lớp...">
            </div>
            <select name="class_id" class="lrn-select" onchange="this.form.submit()">
                <option value="">📚 Tất cả lớp</option>
                @foreach($enrolledClasses as $cl)
                <option value="{{ $cl->id }}" {{ $classFilter == $cl->id ? 'selected' : '' }}>{{ $cl->ten_lop }}</option>
                @endforeach
            </select>
            <select name="sort" class="lrn-select" onchange="this.form.submit()">
                <option value="newest" {{ $sortBy=='newest' ? 'selected' : '' }}>🕐 Mới nhất</option>
                <option value="oldest" {{ $sortBy=='oldest' ? 'selected' : '' }}>📅 Cũ nhất</option>
                <option value="class" {{ $sortBy=='class' ? 'selected' : '' }}>📖 Theo lớp</option>
            </select>
            <button type="submit" class="lrn-filter-btn lrn-filter-btn-primary"><i class="fa fa-search"></i> Tìm</button>
            @if($search || $classFilter || $statusFilter || $sortBy != 'newest')
            <a href="{{ $hvBase }}/bai-hoc" class="lrn-filter-btn lrn-filter-btn-ghost"><i class="fa fa-times"></i> Xóa lọc</a>
            @endif
        </div>

        {{-- Status pills --}}
        <div style="margin-top:14px">
            <div class="lrn-status-pills">
                <a href="{{ $hvBase }}/bai-hoc?{{ http_build_query(array_merge(request()->except('status','page'), ['status'=>''])) }}"
                   class="lrn-pill {{ $statusFilter=='' ? 'active' : '' }}">Tất cả</a>
                <a href="{{ $hvBase }}/bai-hoc?{{ http_build_query(array_merge(request()->except('status','page'), ['status'=>'pending'])) }}"
                   class="lrn-pill {{ $statusFilter=='pending' ? 'active' : '' }}">⏳ Chưa hoàn thành</a>
                <a href="{{ $hvBase }}/bai-hoc?{{ http_build_query(array_merge(request()->except('status','page'), ['status'=>'done'])) }}"
                   class="lrn-pill {{ $statusFilter=='done' ? 'active' : '' }}">✅ Đã hoàn thành</a>
            </div>
        </div>

        {{-- Preserve other params --}}
        <input type="hidden" name="status" value="{{ $statusFilter }}">
    </form>
</div>

{{-- ═══ RESULTS INFO ═══ --}}
@if($search || $classFilter || $statusFilter)
<div class="lrn-results">
    <span>Tìm thấy <strong>{{ count($lessons) }}</strong> bài học
        @if($search) cho "<strong>{{ $search }}</strong>" @endif
    </span>
</div>
@endif

{{-- ═══ LESSON LIST ═══ --}}
@if($lessons->isEmpty())
<div class="lrn-empty">
    <i class="fa fa-book"></i>
    <h4 style="color:#475569;font-weight:700;margin-bottom:6px">Không tìm thấy bài học</h4>
    <p style="font-size:14px">{{ $search ? 'Thử thay đổi từ khóa hoặc bộ lọc' : 'Chưa có nội dung bài học nào.' }}</p>
    @if($search || $classFilter || $statusFilter)
    <a href="{{ $hvBase }}/bai-hoc" style="display:inline-block;margin-top:12px;padding:10px 24px;background:#3b82f6;color:#fff;border-radius:10px;font-weight:600;font-size:13px;text-decoration:none">Xóa bộ lọc</a>
    @endif
</div>
@else
@foreach($lessons as $i => $l)
@php
    $isDone = in_array($l->id, $progressIds);
    $iconClass = 'lrn-icon-default'; $iconEmoji = '📄';
    $type = strtolower($l->content_type ?? $l->loai ?? $l->type ?? '');
    if (str_contains($type, 'video')) { $iconClass = 'lrn-icon-video'; $iconEmoji = '🎬'; }
    elseif (str_contains($type, 'quiz')) { $iconClass = 'lrn-icon-quiz'; $iconEmoji = '📝'; }
    elseif (str_contains($type, 'doc') || str_contains($type, 'pdf')) { $iconClass = 'lrn-icon-doc'; $iconEmoji = '📄'; }
@endphp
<div class="lrn-card" id="lesson-{{ $l->id }}" style="{{ $isDone ? 'opacity:.65' : '' }}">
    <div class="lrn-card-body">
        <div class="lrn-icon {{ $iconClass }}">{{ $iconEmoji }}</div>
        <div class="lrn-info">
            <div class="lrn-title" style="{{ $isDone ? 'text-decoration:line-through;color:#94a3b8' : '' }}">
                {{ $l->tieu_de ?? $l->title ?? $l->ten ?? "Bài ".($i+1) }}
            </div>
            <div class="lrn-meta">
                <span class="class-tag"><i class="fa fa-book"></i> {{ $l->ten_lop }}</span>
                @if($l->content_type ?? false)<span>{{ ucfirst($l->content_type) }}</span>@endif
                @if($l->created_at)<span><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($l->created_at)->locale('vi')->diffForHumans() }}</span>@endif
                @if($isDone)<span style="color:#10b981;font-weight:600"><i class="fa fa-check-circle"></i> Đã hoàn thành</span>@endif
            </div>
        </div>
        <div class="lrn-actions">
            @if($l->content_url ?? $l->url ?? false)
            <a href="{{ $l->content_url ?? $l->url }}" target="_blank" class="lrn-link lrn-link-blue"><i class="fa fa-play"></i> Xem</a>
            @endif
            @if($l->file_dinh_kem ?? false)
            <a href="/storage/{{ $l->file_dinh_kem }}" target="_blank" class="lrn-link lrn-link-amber"><i class="fa fa-download"></i> Tải</a>
            @endif
            <div class="lrn-check {{ $isDone ? 'done' : '' }}" onclick="toggleLesson({{ $l->id }}, this)"
                 title="{{ $isDone ? 'Đã hoàn thành' : 'Đánh dấu hoàn thành' }}">
                <i class="fa {{ $isDone ? 'fa-check' : '' }}"></i>
            </div>
        </div>
    </div>
    @if($l->noi_dung ?? false)
    <div class="lrn-content-preview">
        <div>{!! nl2br(e(\Illuminate\Support\Str::limit($l->noi_dung, 200))) !!}</div>
    </div>
    @endif
</div>
@endforeach
@endif

<script>
function toggleLesson(lessonId, el) {
    var isDone = el.classList.contains('done');
    var newState = isDone ? 0 : 1;
    $.post('{{ $hvBase }}/progress', {
        _token: '{{ csrf_token() }}',
        item_type: 'lesson',
        item_id: lessonId,
        completed: newState
    }, function(res) {
        if (res.success) {
            if (newState) {
                el.classList.add('done');
                el.innerHTML = '<i class="fa fa-check"></i>';
                el.closest('.lrn-card').style.opacity = '.65';
                var title = el.closest('.lrn-card').querySelector('.lrn-title');
                if(title) title.style.cssText = 'text-decoration:line-through;color:#94a3b8';
            } else {
                el.classList.remove('done');
                el.innerHTML = '<i class="fa"></i>';
                el.closest('.lrn-card').style.opacity = '1';
                var title = el.closest('.lrn-card').querySelector('.lrn-title');
                if(title) title.style.cssText = '';
            }
        }
    });
}
</script>
@endsection
