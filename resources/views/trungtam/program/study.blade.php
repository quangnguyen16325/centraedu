@extends('trungtam.center_admin_master')
@section('title', 'Vào học: ' . $program->ten)
@section('content')
<style>
/* ═══ Study Layout ═══ */
.st-container{display:grid;grid-template-columns:280px 1fr;gap:0;min-height:calc(100vh - 60px);margin:-15px 0 0;width:100%;max-width:100%}
.st-sidebar{background:#fff;border-right:1px solid #e2e8f0;overflow-y:auto;max-height:calc(100vh - 60px);position:sticky;top:60px}
.st-main{padding:24px;background:#f8fafc;overflow-y:auto}

/* ═══ Sidebar Header ═══ */
.st-header{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;padding:16px 18px;position:relative;overflow:hidden}
.st-header::before{content:'';position:absolute;top:-40px;right:-20px;width:130px;height:130px;background:radial-gradient(circle,rgba(255,255,255,.1),transparent 70%);border-radius:50%}
.st-header h5{margin:0;font-size:14px;font-weight:700;position:relative}
.st-header p{margin:4px 0 0;opacity:.7;font-size:11px;position:relative}
.st-back{display:flex;align-items:center;gap:6px;color:rgba(255,255,255,.8);font-size:12px;text-decoration:none;margin-bottom:8px;position:relative}
.st-back:hover{color:#fff;text-decoration:none}

/* ═══ Session Items ═══ */
.st-session{border-bottom:1px solid #f1f5f9}
.st-session-head{display:flex;align-items:center;gap:10px;padding:12px 18px;cursor:pointer;font-size:13px;font-weight:600;color:#1e293b;transition:all .15s}
.st-session-head:hover{background:#f8fafc}
.st-session-head.active{background:#eef2ff;color:#6366f1;border-left:3px solid #6366f1}
.st-session-num{width:24px;height:24px;background:#e2e8f0;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0}
.st-session-head.active .st-session-num{background:#6366f1;color:#fff}
.st-session-items{display:none;padding:0 0 8px}
.st-session-items.show{display:block}
.st-item{display:flex;align-items:center;gap:10px;padding:8px 18px 8px 52px;font-size:12px;color:#475569;cursor:pointer;transition:all .15s}
.st-item:hover{background:#f0f4ff;color:#6366f1}
.st-item.active{background:#eef2ff;color:#6366f1;font-weight:600}
.st-item-icon{width:20px;height:20px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:10px;flex-shrink:0}
.st-item-icon.test{background:#d1fae5;color:#059669}
.st-item-icon.video{background:#dbeafe;color:#1d4ed8}
.st-item-icon.doc{background:#fef3c7;color:#92400e}

/* ═══ Main Content ═══ */
.st-content-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.st-content-title{font-size:18px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:10px}
.st-breadcrumb{font-size:12px;color:#94a3b8}

.st-content-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:32px;text-align:center;margin-bottom:16px}
.st-content-card h3{font-size:20px;font-weight:700;color:#1e293b;margin:0 0 8px}
.st-content-card .desc{color:#64748b;font-size:14px;margin-bottom:20px;line-height:1.7}
.st-start-btn{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff;padding:14px 36px;border-radius:12px;font-size:16px;font-weight:700;border:none;cursor:pointer;box-shadow:0 6px 20px rgba(220,38,38,.3);transition:all .2s;text-decoration:none}
.st-start-btn:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(220,38,38,.4);color:#fff;text-decoration:none}

.st-info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(110px,1fr));gap:12px;margin-bottom:20px}
.st-info-item{background:#f8fafc;border-radius:10px;padding:12px 16px;border:1px solid #e2e8f0;text-align:center}
.st-info-item .label{font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px}
.st-info-item .value{font-size:15px;font-weight:700;color:#1e293b;margin-top:2px}

/* ═══ Empty State ═══ */
.st-empty{text-align:center;padding:60px 24px}
.st-empty i{font-size:48px;color:#c4b5fd;display:block;margin-bottom:12px}
.st-empty p{color:#94a3b8;font-size:14px;margin:0}

/* ═══ Mobile Off-canvas Drawer & Fluid Responsive ═══ */
.st-sidebar-toggle{
    display:none;
    position:fixed;
    bottom:24px;
    left:16px;
    z-index:200;
    width:44px;
    height:44px;
    border-radius:50%;
    background:#6366f1;
    color:#fff;
    border:none;
    font-size:18px;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(99,102,241,.35);
    align-items:center;
    justify-content:center
}
.st-sidebar-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.4);
    z-index:150;
    backdrop-filter:blur(2px)
}
.st-sidebar-overlay.show{display:block}

@media(max-width:768px){
    .st-container{grid-template-columns:1fr;margin:0;min-height:auto}
    .st-sidebar{
        position:fixed;
        top:0;
        left:0;
        bottom:0;
        width:min(280px,85vw);
        z-index:160;
        transform:translateX(-105%);
        transition:transform .28s cubic-bezier(.4,0,.2,1);
        box-shadow:4px 0 24px rgba(0,0,0,.18);
        max-height:100vh;
        display:block!important
    }
    .st-sidebar.is-open{transform:translateX(0)}
    .st-sidebar-toggle{display:inline-flex}
    .st-main{padding:16px}
    .st-content-header{flex-direction:column;align-items:flex-start;gap:6px}
    .st-content-card{padding:20px 16px}
    .st-start-btn{padding:12px 24px;font-size:14px;width:100%;justify-content:center}
}
</style>

<div class="st-sidebar-overlay" id="stOverlay" onclick="stCloseSidebar()"></div>
<button class="st-sidebar-toggle" aria-label="Mở danh sách bài học" onclick="stToggleSidebar()"><i class="fa fa-list"></i></button>

<div class="st-container">
    {{-- ═══ Sidebar ═══ --}}
    <div class="st-sidebar" id="stSidebar">
        <div class="st-header">
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}" class="st-back"><i class="fa fa-arrow-left"></i> Chi tiết khóa học</a>
            <h5>{{ $program->ten }}</h5>
            <p>{{ $monhocs->count() + $baiGiangs->count() + $quizzes->count() }} thành phần</p>
        </div>

        {{-- Lessons / Bài giảng --}}
        @if($baiGiangs->count() > 0)
        <div class="st-session">
            <div class="st-session-head active" onclick="toggleSession(this)">
                <span class="st-session-num">📖</span>
                <span>Bài giảng ({{ $baiGiangs->count() }})</span>
                <i class="fa fa-chevron-down" style="margin-left:auto;font-size:10px;color:#94a3b8"></i>
            </div>
            <div class="st-session-items show">
                @foreach($baiGiangs as $bg)
                <div class="st-item" onclick="selectItem('baigiang', {{ $bg->id }}, '{{ addslashes($bg->ten ?? 'Bài giảng ' . $bg->id) }}', this)">
                    <span class="st-item-icon video">🎬</span>
                    <span>{{ $bg->ten ?? 'Bài giảng ' . $bg->id }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Quizzes / Bài kiểm tra --}}
        @if($quizzes->count() > 0)
        <div class="st-session">
            <div class="st-session-head" onclick="toggleSession(this)">
                <span class="st-session-num">📝</span>
                <span>Bài kiểm tra ({{ $quizzes->count() }})</span>
                <i class="fa fa-chevron-down" style="margin-left:auto;font-size:10px;color:#94a3b8"></i>
            </div>
            <div class="st-session-items">
                @foreach($quizzes as $qz)
                <div class="st-item" onclick="selectItem('quiz', {{ $qz->id }}, '{{ addslashes($qz->ten ?? 'Quiz ' . $qz->id) }}', this)">
                    <span class="st-item-icon test">📝</span>
                    <span>{{ $qz->ten ?? 'Quiz ' . $qz->id }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Môn học --}}
        @if($monhocs->count() > 0)
        <div class="st-session">
            <div class="st-session-head" onclick="toggleSession(this)">
                <span class="st-session-num">📚</span>
                <span>Môn học ({{ $monhocs->count() }})</span>
                <i class="fa fa-chevron-down" style="margin-left:auto;font-size:10px;color:#94a3b8"></i>
            </div>
            <div class="st-session-items">
                @foreach($monhocs as $mh)
                <div class="st-item" onclick="selectItem('monhoc', {{ $mh->id }}, '{{ addslashes($mh->tenhocphan ?? 'Môn ' . $mh->id) }}', this)">
                    <span class="st-item-icon doc">📄</span>
                    <span>{{ $mh->tenhocphan ?? 'Môn ' . $mh->id }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($baiGiangs->count() == 0 && $quizzes->count() == 0 && $monhocs->count() == 0)
        <div style="padding:30px 18px;text-align:center;color:#94a3b8;font-size:12px">
            Chưa có nội dung nào
        </div>
        @endif
    </div>

    {{-- ═══ Main Content Area ═══ --}}
    <div class="st-main">
        <div class="st-content-header">
            <div class="st-content-title" id="contentTitle">
                <i class="fa fa-book" style="color:#6366f1"></i>
                {{ $program->ten }}
            </div>
            <div class="st-breadcrumb" id="contentBreadcrumb">
                Chương trình học <i class="fa fa-chevron-right" style="font-size:9px"></i> {{ $program->ten }}
            </div>
        </div>

        {{-- Default content --}}
        <div id="contentArea">
            <div class="st-content-card">
                <div style="font-size:64px;margin-bottom:16px">📚</div>
                <h3>{{ $program->ten }}</h3>
                <div class="desc">
                    {{ $program->mota ?? 'Chưa có mô tả chương trình.' }}
                </div>

                @if($program->muc_tieu)
                <div style="text-align:left;background:#f0fdf4;border-radius:12px;padding:16px 20px;border:1px solid #d1fae5;margin-bottom:20px">
                    <strong style="color:#059669;font-size:13px">🎯 Mục tiêu khoá học</strong>
                    <div style="color:#475569;font-size:13px;margin-top:6px;line-height:1.7;white-space:pre-line">{{ $program->muc_tieu }}</div>
                </div>
                @endif

                <div class="st-info-grid">
                    <div class="st-info-item">
                        <div class="label">Bài giảng</div>
                        <div class="value">{{ $baiGiangs->count() }}</div>
                    </div>
                    <div class="st-info-item">
                        <div class="label">Bài kiểm tra</div>
                        <div class="value">{{ $quizzes->count() }}</div>
                    </div>
                    <div class="st-info-item">
                        <div class="label">Môn học</div>
                        <div class="value">{{ $monhocs->count() }}</div>
                    </div>
                </div>

                @if($baiGiangs->count() > 0)
                <a href="javascript:void(0)" onclick="selectFirstItem()" class="st-start-btn">
                    <i class="fa fa-play-circle"></i> BẮT ĐẦU HỌC
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function toggleSession(el) {
    const items = el.nextElementSibling;
    if (items) items.classList.toggle('show');
    el.classList.toggle('active');
}

function selectItem(type, id, name, el) {
    // Highlight sidebar item
    document.querySelectorAll('.st-item').forEach(function(i) { i.classList.remove('active'); });
    el.classList.add('active');
    stCloseSidebar();

    // Update title
    document.getElementById('contentTitle').innerHTML = '<i class="fa fa-' + (type === 'quiz' ? 'pencil-square-o' : type === 'baigiang' ? 'play-circle' : 'book') + '" style="color:#6366f1"></i> ' + name;
    document.getElementById('contentBreadcrumb').innerHTML = '{{ $program->ten }} <i class="fa fa-chevron-right" style="font-size:9px"></i> ' + name;

    // Generate content
    const area = document.getElementById('contentArea');
    if (type === 'quiz') {
        area.innerHTML = '<div class="st-content-card">'
            + '<div style="font-size:64px;margin-bottom:16px">📝</div>'
            + '<h3>' + name + '</h3>'
            + '<div class="desc">Bài kiểm tra thuộc chương trình {{ $program->ten }}</div>'
            + '<div class="st-info-grid"><div class="st-info-item"><div class="label">Loại</div><div class="value">Bài kiểm tra</div></div>'
            + '<div class="st-info-item"><div class="label">Trạng thái</div><div class="value" style="color:#10b981">Sẵn sàng</div></div>'
            + '<div class="st-info-item"><div class="label">Số lần làm</div><div class="value">0</div></div></div>'
            + '<a href="/admincp/center/quiz/' + id + '/lam-bai" class="st-start-btn"><i class="fa fa-play-circle"></i> BẮT ĐẦU</a></div>';
    } else if (type === 'baigiang') {
        area.innerHTML = '<div class="st-content-card">'
            + '<div style="font-size:64px;margin-bottom:16px">🎬</div>'
            + '<h3>' + name + '</h3>'
            + '<div class="desc">Bài giảng thuộc chương trình {{ $program->ten }}</div>'
            + '<div class="st-info-grid"><div class="st-info-item"><div class="label">Loại</div><div class="value">Video / SCORM</div></div>'
            + '<div class="st-info-item"><div class="label">Trạng thái</div><div class="value" style="color:#10b981">Sẵn sàng</div></div>'
            + '<div class="st-info-item"><div class="label">Tiến độ</div><div class="value">0%</div></div></div>'
            + '<a href="/admincp/center/bai-giang/' + id + '/xem" class="st-start-btn"><i class="fa fa-play-circle"></i> BẮT ĐẦU HỌC</a></div>';
    } else {
        area.innerHTML = '<div class="st-content-card">'
            + '<div style="font-size:64px;margin-bottom:16px">📚</div>'
            + '<h3>' + name + '</h3>'
            + '<div class="desc">Môn học thuộc chương trình {{ $program->ten }}</div></div>';
    }
}

function selectFirstItem() {
    const firstItem = document.querySelector('.st-item');
    if (firstItem) firstItem.click();
}

function stToggleSidebar() {
    const sb = document.getElementById('stSidebar');
    const ov = document.getElementById('stOverlay');
    if (sb) sb.classList.toggle('is-open');
    if (ov) ov.classList.toggle('show');
}
function stCloseSidebar() {
    const sb = document.getElementById('stSidebar');
    const ov = document.getElementById('stOverlay');
    if (sb) sb.classList.remove('is-open');
    if (ov) ov.classList.remove('show');
}

</script>
@endsection
