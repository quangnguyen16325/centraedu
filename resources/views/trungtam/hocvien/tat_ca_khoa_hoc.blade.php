@extends("trungtam.center_sv_master")
@section("page_title", "Tất cả khóa học")
@section("content")
<style>
.cat-header{background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:16px;padding:28px 32px;color:#fff;margin-bottom:24px;box-shadow:0 8px 24px rgba(99,102,241,.25);position:relative;overflow:hidden}
.cat-header::before{content:'';position:absolute;top:-60px;right:-40px;width:250px;height:250px;background:radial-gradient(circle,rgba(255,255,255,.1),transparent 70%);border-radius:50%}
.cat-header::after{content:'';position:absolute;bottom:-40px;left:20%;width:160px;height:160px;background:radial-gradient(circle,rgba(255,255,255,.06),transparent 70%);border-radius:50%}
.cat-header h3{margin:0 0 4px;font-weight:800;font-size:20px;position:relative}
.cat-header p{margin:0;opacity:.75;font-size:13px;position:relative}
.cat-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:20px;position:relative}
.cat-stat{background:rgba(255,255,255,.12);border-radius:12px;padding:14px 18px;text-align:center;backdrop-filter:blur(4px);transition:background .2s}
.cat-stat:hover{background:rgba(255,255,255,.18)}
.cat-stat .num{font-size:24px;font-weight:800;color:#fff}.cat-stat .lbl{font-size:10px;color:rgba(255,255,255,.6);margin-top:3px;text-transform:uppercase;letter-spacing:.5px}

/* ── Search bar ── */
.cat-search{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:16px 20px;margin-bottom:20px;display:flex;gap:12px;align-items:center}
.cat-search-input{position:relative;flex:1}
.cat-search-input i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px}
.cat-search-input input{width:100%;padding:10px 14px 10px 40px;border:2px solid #e2e8f0;border-radius:10px;font-size:13px;font-family:inherit;outline:none;transition:border-color .2s;box-sizing:border-box}
.cat-search-input input:focus{border-color:#6366f1}
.cat-search-btn{padding:10px 22px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:6px;transition:all .2s}
.cat-search-btn:hover{box-shadow:0 4px 16px rgba(99,102,241,.35);transform:translateY(-1px)}

/* ── Programs ── */
.cat-program{background:#fff;border-radius:14px;border:1.5px solid #e2e8f0;margin-bottom:16px;overflow:hidden;transition:all .25s}
.cat-program:hover{border-color:#a78bfa;box-shadow:0 4px 16px rgba(139,92,246,.08)}
.cat-prog-head{padding:18px 22px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;border-bottom:1px solid transparent;transition:all .2s}
.cat-prog-head.open{border-bottom:1px solid #e2e8f0;background:#f5f3ff}
.cat-prog-head h5{margin:0;font-weight:700;font-size:15px;color:#1e293b;display:flex;align-items:center;gap:8px}
.cat-prog-head .meta{font-size:12px;color:#64748b;margin-top:2px}
.cat-prog-body{display:none;padding:0}
.cat-prog-body.visible{display:block}
.cat-class{display:flex;align-items:center;gap:14px;padding:14px 22px;border-bottom:1px solid #f8fafc;transition:background .15s}
.cat-class:last-child{border-bottom:none}
.cat-class:hover{background:#faf5ff}
.cat-class-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.cat-class-info{flex:1;min-width:0}
.cat-class-name{font-size:14px;font-weight:600;color:#1e293b}
.cat-class-meta{font-size:11px;color:#94a3b8;display:flex;gap:10px;flex-wrap:wrap;margin-top:2px}
.cat-enrolled{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;padding:5px 14px;border-radius:20px}
.cat-enrolled-yes{background:#d1fae5;color:#065f46}
.cat-enrolled-no .register-btn{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s;font-family:inherit;display:inline-flex;align-items:center;gap:4px}
.cat-enrolled-no .register-btn:hover{box-shadow:0 2px 12px rgba(99,102,241,.3);transform:translateY(-1px)}
.cat-badge{display:inline-block;padding:4px 12px;border-radius:8px;font-size:10px;font-weight:600}
.cat-chevron{transition:transform .2s;color:#94a3b8;font-size:12px}
.cat-prog-head.open .cat-chevron{transform:rotate(180deg)}

.cat-empty{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:80px 40px;text-align:center;color:#94a3b8}
.cat-empty i{font-size:56px;display:block;margin-bottom:16px;color:#c4b5fd}

/* ── No results ── */
.cat-no-results{display:none;background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:40px;text-align:center;color:#94a3b8}
</style>

<div class="cat-header">
    <h3>📚 Tất cả khóa học</h3>
    <p>Khám phá các khóa học và lớp học hiện có</p>
    <div class="cat-stats">
        <div class="cat-stat">
            <div class="num">{{ count($courses) }}</div>
            <div class="lbl">Khóa học</div>
        </div>
        <div class="cat-stat">
            <div class="num">{{ $courses->sum('total_classes') + count($orphanClasses) }}</div>
            <div class="lbl">Tổng lớp học của các khóa học </div>
        </div>
        <div class="cat-stat">
            <div class="num">{{ count($enrolledLhpIds) }}</div>
            <div class="lbl">Đã đăng ký</div>
        </div>
    </div>
</div>

{{-- Search bar --}}
<div class="cat-search">
    <div class="cat-search-input">
        <i class="fa fa-search"></i>
        <input type="text" id="catSearchInput" placeholder="Tìm kiếm khóa học, lớp học, giảng viên..."
               oninput="filterCatalog(this.value)">
    </div>
</div>

<div id="catalogResults">
{{-- Courses with classes --}}
@foreach($courses as $p)
@if($p->total_classes > 0)
<div class="cat-program" data-search="{{ mb_strtolower($p->ten . ' ' . ($p->ma ?? '')) }}">
    <div class="cat-prog-head" onclick="toggleProgram(this)">
        <div>
            <h5>
                <span style="width:8px;height:28px;border-radius:4px;background:linear-gradient(180deg,#6366f1,#a78bfa);display:inline-block"></span>
                {{ $p->ten }}
            </h5>
            <div class="meta">{{ $p->ma ?? '' }} · {{ $p->total_classes }} lớp · {{ $p->total_sv }} học viên</div>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <span class="cat-badge" style="background:#ede9fe;color:#7c3aed">{{ $p->total_classes }} lớp</span>
            <i class="fa fa-chevron-down cat-chevron"></i>
        </div>
    </div>
    <div class="cat-prog-body">
        @foreach($p->classes as $cl)
        <div class="cat-class" data-search="{{ mb_strtolower($cl->ten_lop . ' ' . ($cl->ten_gv ?? '') . ' ' . ($cl->ma_lop ?? '')) }}">
            <div class="cat-class-icon" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe)">📖</div>
            <div class="cat-class-info">
                <div class="cat-class-name">{{ $cl->ten_lop }}</div>
                <div class="cat-class-meta">
                    @if($cl->ten_gv)<span><i class="fa fa-user"></i> {{ $cl->ten_gv }}</span>@endif
                    <span><i class="fa fa-users"></i> {{ $cl->so_hv }} HV</span>
                    <span><i class="fa fa-code"></i> {{ $cl->ma_lop ?? '' }}</span>
                </div>
            </div>
            @if($cl->is_enrolled)
            <span class="cat-enrolled cat-enrolled-yes">✅ Đã đăng ký</span>
            @else
            <span class="cat-enrolled-no">
                <form action="{{ $hvBase }}/dang-ky-khoa-hoc/{{ $cl->id }}" method="POST" style="display:inline" onsubmit="return confirm('Đăng ký lớp {{ $cl->ten_lop }}?')">@csrf
                <button type="submit" class="register-btn">📝 Đăng ký</button>
                </form>
            </span>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif
@endforeach

{{-- Classes without program --}}
@if($orphanClasses->isNotEmpty())
<div class="cat-program" data-search="lớp học khác">
    <div class="cat-prog-head open" style="border-bottom:1px solid #e2e8f0">
        <div>
            <h5>
                <span style="width:8px;height:28px;border-radius:4px;background:linear-gradient(180deg,#94a3b8,#cbd5e1);display:inline-block"></span>
                Lớp học khác
            </h5>
            <div class="meta">Các lớp không thuộc chương trình cụ thể</div>
        </div>
        <span class="cat-badge" style="background:#f1f5f9;color:#64748b">{{ count($orphanClasses) }} lớp</span>
    </div>
    <div class="cat-prog-body visible">
        @foreach($orphanClasses as $cl)
        <div class="cat-class" data-search="{{ mb_strtolower($cl->ten_lop . ' ' . ($cl->ten_gv ?? '')) }}">
            <div class="cat-class-icon" style="background:linear-gradient(135deg,#f1f5f9,#e2e8f0)">📖</div>
            <div class="cat-class-info">
                <div class="cat-class-name">{{ $cl->ten_lop }}</div>
                <div class="cat-class-meta">
                    @if($cl->ten_gv)<span><i class="fa fa-user"></i> {{ $cl->ten_gv }}</span>@endif
                    <span><i class="fa fa-users"></i> {{ $cl->so_hv }} HV</span>
                </div>
            </div>
            @if($cl->is_enrolled)
            <span class="cat-enrolled cat-enrolled-yes">✅ Đã đăng ký</span>
            @else
            <span class="cat-enrolled-no">
                <form action="{{ $hvBase }}/dang-ky-khoa-hoc/{{ $cl->id }}" method="POST" style="display:inline" onsubmit="return confirm('Đăng ký lớp {{ $cl->ten_lop }}?')">@csrf
                <button type="submit" class="register-btn">📝 Đăng ký</button>
                </form>
            </span>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif

@if($courses->every(fn($p) => $p->total_classes == 0) && $orphanClasses->isEmpty())
<div class="cat-empty">
    <i class="fa fa-book"></i>
    <h4 style="color:#475569;font-weight:700;margin-bottom:6px">Chưa có khóa học nào</h4>
    <p style="font-size:14px">Hệ thống chưa có khóa học nào trong danh mục.</p>
</div>
@endif
</div>

<div class="cat-no-results" id="noResults">
    <i class="fa fa-search" style="font-size:36px;display:block;margin-bottom:12px;color:#c4b5fd"></i>
    <h5 style="color:#475569;margin-bottom:4px">Không tìm thấy kết quả</h5>
    <p style="font-size:13px">Thử tìm với từ khóa khác</p>
</div>

<script>
function toggleProgram(el) {
    el.classList.toggle('open');
    var body = el.nextElementSibling;
    body.classList.toggle('visible');
}

function filterCatalog(keyword) {
    keyword = keyword.toLowerCase().trim();
    var programs = document.querySelectorAll('.cat-program');
    var anyVisible = false;

    programs.forEach(function(prog) {
        var progSearch = prog.getAttribute('data-search') || '';
        var classes = prog.querySelectorAll('.cat-class');
        var progMatch = progSearch.indexOf(keyword) !== -1;
        var classVisible = 0;

        classes.forEach(function(cl) {
            var clSearch = cl.getAttribute('data-search') || '';
            if (keyword === '' || progMatch || clSearch.indexOf(keyword) !== -1) {
                cl.style.display = '';
                classVisible++;
            } else {
                cl.style.display = 'none';
            }
        });

        if (keyword === '' || progMatch || classVisible > 0) {
            prog.style.display = '';
            anyVisible = true;
            if (keyword && !prog.querySelector('.cat-prog-head').classList.contains('open')) {
                prog.querySelector('.cat-prog-head').classList.add('open');
                prog.querySelector('.cat-prog-body').classList.add('visible');
            }
        } else {
            prog.style.display = 'none';
        }
    });

    document.getElementById('noResults').style.display = anyVisible || keyword === '' ? 'none' : 'block';
}
</script>
@endsection
