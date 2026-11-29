@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ch-header{background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px;box-shadow:0 8px 24px rgba(99,102,241,.25);position:relative;overflow:hidden}
.ch-header::before{content:'';position:absolute;top:-40px;right:-20px;width:180px;height:180px;background:radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);border-radius:50%}
.ch-stats{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.ch-stat{flex:1;min-width:80px;background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:14px;text-align:center;cursor:pointer;transition:all .15s}
.ch-stat:hover{border-color:#818cf8;transform:translateY(-1px)}
.ch-stat .num{font-size:24px;font-weight:700;line-height:1}.ch-stat .lbl{font-size:9px;color:#64748b;margin-top:3px;text-transform:uppercase;letter-spacing:.4px}
.ch-filter{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:12px 16px;margin-bottom:14px;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.ch-filter input,.ch-filter select{border:1.5px solid #e2e8f0;border-radius:10px;padding:8px 12px;font-size:13px}
.ch-filter input:focus,.ch-filter select:focus{border-color:#6366f1;outline:none;box-shadow:0 0 0 3px rgba(99,102,241,.1)}
.ch-type-tabs{display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap}
.ch-type-tab{padding:6px 14px;border-radius:10px;background:#fff;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;color:#64748b;transition:all .15s}
.ch-type-tab:hover,.ch-type-tab.active{border-color:#6366f1;color:#6366f1;background:#eef2ff}
.ch-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden}
.ch-table{width:100%;border-collapse:collapse;font-size:13px}
.ch-table th{text-align:left;padding:12px 14px;font-size:10px;color:#64748b;text-transform:uppercase;border-bottom:2px solid #f1f5f9;font-weight:600;letter-spacing:.4px}
.ch-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;color:#334155}
.ch-table tr:hover td{background:#eef2ff}
.ch-diff-de{background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700}
.ch-diff-tb{background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700}
.ch-diff-kho{background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700}
.ch-type-badge{padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700}
.ch-type-TN1{background:#dbeafe;color:#1e40af}.ch-type-TNN{background:#e0e7ff;color:#3730a3}
.ch-type-DAI{background:#fce7f3;color:#9d174d}.ch-type-NGAN{background:#fdf4ff;color:#7e22ce}
.ch-type-NOI{background:#f0fdfa;color:#115e59}
/* ═══ Wizard ═══ */
.wz-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;align-items:flex-start;justify-content:center;overflow-y:auto;backdrop-filter:blur(3px);padding:30px 20px}
.wz-panel{background:#fff;border-radius:16px;width:100%;max-width:700px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.3)}
.wz-header{background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;padding:18px 24px;display:flex;justify-content:space-between;align-items:center}
.wz-header h4{margin:0;font-weight:700;font-size:16px}
.wz-body{padding:24px;max-height:70vh;overflow-y:auto}
.wz-fg{margin-bottom:14px}
.wz-fg label{font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;display:block}
.wz-fg .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;width:100%}
.wz-fg .form-control:focus{border-color:#6366f1;outline:none;box-shadow:0 0 0 3px rgba(99,102,241,.12)}
.wz-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.wz-row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
.wz-type-cards{display:grid;grid-template-columns:repeat(5,1fr);gap:8px}
.wz-type-card{text-align:center;padding:12px 6px;border-radius:10px;border:2px solid #e2e8f0;cursor:pointer;transition:all .15s;font-size:11px;font-weight:600}
.wz-type-card:hover{border-color:#818cf8}
.wz-type-card.selected{border-color:#6366f1;background:#eef2ff;box-shadow:0 2px 8px rgba(99,102,241,.2)}
.wz-type-icon{font-size:24px;display:block;margin-bottom:4px}
.wz-diff-cards{display:flex;gap:8px}
.wz-diff-card{flex:1;text-align:center;padding:10px;border-radius:10px;border:2px solid #e2e8f0;cursor:pointer;transition:all .15s;font-size:12px;font-weight:600}
.wz-diff-card:hover{border-color:#818cf8}
.wz-diff-card.selected{box-shadow:0 2px 8px rgba(0,0,0,.1)}
.wz-diff-de.selected{border-color:#059669;background:#d1fae5}.wz-diff-tb.selected{border-color:#d97706;background:#fef3c7}.wz-diff-kho.selected{border-color:#dc2626;background:#fee2e2}
.wz-answers{background:#f8fafc;border-radius:12px;padding:16px;margin-top:4px;border:1px solid #f1f5f9}
.wz-ans-row{display:flex;gap:8px;align-items:center;margin-bottom:8px}.wz-ans-label{font-weight:700;font-size:14px;width:24px;color:#6366f1;flex-shrink:0}
.wz-btn{border:none;padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer}
.wz-btn-primary{background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff}
.wz-btn-gray{background:#f1f5f9;color:#64748b}
/* ═══ Import Modal ═══ */
.imp-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(3px)}
.imp-panel{background:#fff;border-radius:16px;width:90%;max-width:500px;padding:28px;box-shadow:0 20px 50px rgba(0,0,0,.3)}
.cat-add-btn{background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap}
</style>

<div class="col-md-12">
{{-- Header --}}
<div class="ch-header">
    <div style="display:flex;justify-content:space-between;align-items:center;position:relative">
        <div>
            <h3 style="margin:0 0 4px;font-weight:800;font-size:22px"><i class="fa fa-database"></i> Ngân hàng câu hỏi đơn</h3>
            <p style="margin:0;opacity:.7;font-size:13px">Tài nguyên đào tạo · Quản lý câu hỏi</p>
        </div>
        <div style="display:flex;gap:8px">
            <button onclick="document.getElementById('impOverlay').style.display='flex'" style="background:rgba(255,255,255,.15);color:#fff;border:none;border-radius:10px;padding:10px 16px;font-weight:600;font-size:13px;cursor:pointer"><i class="fa fa-upload"></i> Import</button>
            <button onclick="openAddQ()" style="background:rgba(255,255,255,.2);color:#fff;border:none;border-radius:10px;padding:10px 20px;font-weight:600;font-size:13px;cursor:pointer"><i class="fa fa-plus"></i> Thêm câu hỏi</button>
        </div>
    </div>
</div>
@if(session('flash_message'))<div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div>@endif

{{-- Stats --}}
<div class="ch-stats">
    <div class="ch-stat" onclick="location.href='/admincp/center/ngan-hang-cau-hoi'"><div class="num" style="color:#6366f1">{{ count($questions) }}</div><div class="lbl">Tổng câu</div></div>
    <div class="ch-stat" onclick="location.href='?loai=TN1'"><div class="num" style="color:#2563eb">{{ $questions->where('loai_cau_hoi','TN1')->count() }}</div><div class="lbl">1 đáp án</div></div>
    <div class="ch-stat" onclick="location.href='?loai=TNN'"><div class="num" style="color:#4f46e5">{{ $questions->where('loai_cau_hoi','TNN')->count() }}</div><div class="lbl">Nhiều ĐA</div></div>
    <div class="ch-stat" onclick="location.href='?loai=DAI'"><div class="num" style="color:#be185d">{{ $questions->where('loai_cau_hoi','DAI')->count() }}</div><div class="lbl">Tự luận dài</div></div>
    <div class="ch-stat" onclick="location.href='?loai=NGAN'"><div class="num" style="color:#7c3aed">{{ $questions->where('loai_cau_hoi','NGAN')->count() }}</div><div class="lbl">TL ngắn</div></div>
    <div class="ch-stat" onclick="location.href='?loai=NOI'"><div class="num" style="color:#0d9488">{{ $questions->where('loai_cau_hoi','NOI')->count() }}</div><div class="lbl">CH nối</div></div>
</div>

{{-- Filter --}}
<form method="GET" class="ch-filter">
    <input type="text" name="search" placeholder="🔍 Tìm câu hỏi..." value="{{ request('search') }}" style="flex:1;min-width:150px">
    <select name="do_kho"><option value="">-- Độ khó --</option><option value="de" {{ request('do_kho')=='de'?'selected':'' }}>🟢 Dễ</option><option value="trung_binh" {{ request('do_kho')=='trung_binh'?'selected':'' }}>🟡 Trung bình</option><option value="kho" {{ request('do_kho')=='kho'?'selected':'' }}>🔴 Khó</option></select>
    <select name="loai"><option value="">-- Loại --</option><option value="TN1" {{ request('loai')=='TN1'?'selected':'' }}>TN1: 1 đáp án đúng</option><option value="TNN" {{ request('loai')=='TNN'?'selected':'' }}>TNN: Nhiều đáp án</option><option value="DAI" {{ request('loai')=='DAI'?'selected':'' }}>DAI: Tự luận dài</option><option value="NGAN" {{ request('loai')=='NGAN'?'selected':'' }}>NGAN: TL ngắn</option><option value="NOI" {{ request('loai')=='NOI'?'selected':'' }}>NOI: Câu hỏi nối</option></select>
    <select name="monhoc_id"><option value="">-- Môn học --</option>@foreach($subjects as $s)<option value="{{ $s->id }}" {{ request('monhoc_id')==$s->id?'selected':'' }}>{{ $s->ten_monhoc }}</option>@endforeach</select>
    <button class="wz-btn wz-btn-primary" style="padding:8px 14px"><i class="fa fa-search"></i></button>
    <a href="/admincp/center/ngan-hang-cau-hoi" style="padding:8px 14px;border-radius:10px;background:#f1f5f9;color:#64748b;text-decoration:none;font-size:12px;font-weight:600">Reset</a>
</form>

{{-- Table --}}
<div class="ch-card">
@if($questions->isEmpty())
<div style="text-align:center;padding:60px;color:#94a3b8">
    <i class="fa fa-database" style="font-size:48px;display:block;margin-bottom:12px;color:#a5b4fc"></i>Chưa có câu hỏi nào
    <div style="margin-top:12px"><button onclick="openAddQ()" style="background:#6366f1;color:#fff;border:none;padding:8px 20px;border-radius:10px;font-weight:600;cursor:pointer"><i class="fa fa-plus"></i> Thêm câu hỏi đầu tiên</button></div>
</div>
@else
<div style="padding:10px 14px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
    <span style="font-size:12px;color:#64748b;font-weight:600">{{ count($questions) }} câu hỏi</span>
    <a href="https://docs.google.com/spreadsheets/d/1LbYhP5P8KExt2JmrEHng6K4O684BCHkCrcesCtgFGBM/edit?gid=1632016826" target="_blank" style="font-size:11px;color:#6366f1;text-decoration:none"><i class="fa fa-download"></i> Tải file mẫu import</a>
</div>
<table class="ch-table"><thead><tr><th>#</th><th>Loại</th><th style="width:35%">Nội dung</th><th>Đáp án đúng</th><th>Độ khó</th><th>Môn / DM</th><th>Chương</th><th></th></tr></thead><tbody>
@foreach($questions as $i => $q)
@php
    $typeLabel = match($q->loai_cau_hoi ?? 'TN1') { 'TN1' => '1 ĐA', 'TNN' => 'Nhiều ĐA', 'DAI' => 'TL dài', 'NGAN' => 'TL ngắn', 'NOI' => 'Nối', default => $q->loai_cau_hoi };
    $diffLabel = match($q->do_kho ?? 'trung_binh') { 'de' => 'Dễ', 'kho' => 'Khó', default => 'TB' };
    $diffClass = match($q->do_kho ?? 'trung_binh') { 'de' => 'de', 'kho' => 'kho', default => 'tb' };
@endphp
<tr>
<td>{{ $q->id }}</td>
<td><span class="ch-type-badge ch-type-{{ $q->loai_cau_hoi ?? 'TN1' }}">{{ $typeLabel }}</span></td>
<td>{{ \Illuminate\Support\Str::limit($q->noi_dung, 60) }}
    @if($q->file_dinh_kem) <a href="{{ asset('storage/'.$q->file_dinh_kem) }}" target="_blank" style="color:#6366f1"><i class="fa fa-paperclip"></i></a>@endif
</td>
<td style="font-size:12px;color:#059669;font-weight:600">{{ \Illuminate\Support\Str::limit($q->dap_an_dung, 30) }}</td>
<td><span class="ch-diff-{{ $diffClass }}">{{ $diffLabel }}</span></td>
<td style="font-size:11px">
    @if($q->ten_monhoc)<span style="color:#6366f1">{{ $q->ten_monhoc }}</span>@endif
    @if($q->ten_danhmuc)<br><span style="color:#94a3b8">{{ $q->ten_danhmuc }}</span>@endif
</td>
<td style="font-size:11px;color:#94a3b8">{{ $q->chuong ?? '—' }}</td>
<td><a href="/admincp/center/ngan-hang-cau-hoi/{{ $q->id }}/sua" target="_blank" style="color:#6366f1;margin-right:8px" title="Sửa"><i class="fa fa-pencil"></i></a><form action="/admincp/center/ngan-hang-cau-hoi/{{ $q->id }}/xoa" method="POST" onsubmit="return confirm('Xóa câu hỏi?')" style="display:inline">@csrf<button style="background:none;border:none;color:#94a3b8;cursor:pointer"><i class="fa fa-trash"></i></button></form></td>
</tr>
@endforeach
</tbody></table>
@endif
</div>
</div>

{{-- ═══ Add Question Wizard ═══ --}}
<div class="wz-overlay" id="addQOverlay">
<div class="wz-panel">
<div class="wz-header"><h4><i class="fa fa-plus-circle"></i> Thêm câu hỏi đơn</h4><button onclick="closeAddQ()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer">&times;</button></div>
<div class="wz-body">
<form action="/admincp/center/ngan-hang-cau-hoi/them" method="POST" enctype="multipart/form-data" id="addQForm">
@csrf

{{-- Loại câu hỏi --}}
<div class="wz-fg">
    <label>Dạng câu hỏi *</label>
    <div class="wz-type-cards">
        <div class="wz-type-card selected" onclick="selectType('TN1',this)"><span class="wz-type-icon">🔘</span>1 lựa chọn đúng</div>
        <div class="wz-type-card" onclick="selectType('TNN',this)"><span class="wz-type-icon">☑️</span>Nhiều lựa chọn</div>
        <div class="wz-type-card" onclick="selectType('DAI',this)"><span class="wz-type-icon">📝</span>Tự luận dài</div>
        <div class="wz-type-card" onclick="selectType('NGAN',this)"><span class="wz-type-icon">✏️</span>Tự luận ngắn</div>
        <div class="wz-type-card" onclick="selectType('NOI',this)"><span class="wz-type-icon">🔗</span>Câu hỏi nối</div>
    </div>
    <input type="hidden" name="loai_cau_hoi" id="selType" value="TN1">
</div>

{{-- Nội dung --}}
<div class="wz-fg"><label>Nội dung câu hỏi *</label><textarea name="noi_dung" class="form-control" rows="3" required placeholder="Nhập nội dung câu hỏi..."></textarea></div>

{{-- Đáp án (visible khi TN1/TNN/NOI) --}}
<div id="ansSection">
    <div class="wz-fg">
        <label>Đáp án</label>
        <div class="wz-answers">
            <div class="wz-ans-row"><span class="wz-ans-label">A</span><input type="text" name="dap_an_a" class="form-control" placeholder="Đáp án A"></div>
            <div class="wz-ans-row"><span class="wz-ans-label">B</span><input type="text" name="dap_an_b" class="form-control" placeholder="Đáp án B"></div>
            <div class="wz-ans-row"><span class="wz-ans-label">C</span><input type="text" name="dap_an_c" class="form-control" placeholder="Đáp án C"></div>
            <div class="wz-ans-row"><span class="wz-ans-label">D</span><input type="text" name="dap_an_d" class="form-control" placeholder="Đáp án D"></div>
        </div>
    </div>
</div>

{{-- Đáp án đúng --}}
<div class="wz-fg"><label id="correctLabel">Đáp án đúng (VD: A hoặc A, B, D)</label><input type="text" name="dap_an_dung" class="form-control" placeholder="A"></div>

{{-- Độ khó --}}
<div class="wz-fg">
    <label>Độ khó *</label>
    <div class="wz-diff-cards">
        <div class="wz-diff-card wz-diff-de" onclick="selectDiff('de',this)"><span style="font-size:18px">🟢</span><br>Dễ</div>
        <div class="wz-diff-card wz-diff-tb selected" onclick="selectDiff('trung_binh',this)"><span style="font-size:18px">🟡</span><br>Trung bình</div>
        <div class="wz-diff-card wz-diff-kho" onclick="selectDiff('kho',this)"><span style="font-size:18px">🔴</span><br>Khó</div>
    </div>
    <input type="hidden" name="do_kho" id="selDiff" value="trung_binh">
</div>

{{-- File upload --}}
<div class="wz-fg">
    <label>File đính kèm (<8MB: mp3, mp4, jpg, jpeg, png)</label>
    <input type="file" name="file_dinh_kem" class="form-control" accept=".mp3,.mp4,.jpg,.jpeg,.png">
</div>

{{-- Môn học + Danh mục + Chương --}}
<div class="wz-row3">
    <div class="wz-fg"><label>Môn học</label><select name="monhoc_id" class="form-control"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
    <div class="wz-fg">
        <label>Danh mục <button type="button" class="cat-add-btn" onclick="addCategory()" style="float:right"><i class="fa fa-plus"></i></button></label>
        <select name="category_id" class="form-control" id="catSelect"><option value="">-- Chọn --</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select>
    </div>
    <div class="wz-fg"><label>Chương</label><input type="text" name="chuong" class="form-control" placeholder="VD: Chương 1"></div>
</div>

<div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
    <button type="button" class="wz-btn wz-btn-gray" onclick="closeAddQ()">Hủy</button>
    <button type="submit" class="wz-btn wz-btn-primary"><i class="fa fa-check"></i> Thêm câu hỏi</button>
</div>
</form>
</div>
</div>
</div>

{{-- ═══ Import Modal ═══ --}}
<div class="imp-overlay" id="impOverlay">
<div class="imp-panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px"><h4 style="margin:0;font-weight:700"><i class="fa fa-upload" style="color:#6366f1"></i> Import câu hỏi từ file</h4><button onclick="document.getElementById('impOverlay').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer">&times;</button></div>
    <div style="background:#eef2ff;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:12px;color:#4338ca">
        <strong>📋 Cấu trúc file CSV:</strong><br>
        <code style="font-size:11px">noi_dung, loai_cau_hoi (TN1/TNN/DAI/NGAN/NOI), dap_an_a, dap_an_b, dap_an_c, dap_an_d, dap_an_dung, do_kho (1=dễ/2=TB/3=khó), chuong</code><br>
        <a href="https://docs.google.com/spreadsheets/d/1LbYhP5P8KExt2JmrEHng6K4O684BCHkCrcesCtgFGBM/edit?gid=1632016826" target="_blank" style="color:#6366f1;font-weight:600">📥 Tải file mẫu</a>
    </div>
    <form action="/admincp/center/ngan-hang-cau-hoi/import" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom:12px"><label style="font-size:13px;font-weight:600">File CSV *</label><input type="file" name="file" class="form-control" accept=".csv,.txt,.xlsx" required style="border-radius:10px;margin-top:4px"></div>
        <div style="display:flex;gap:10px;margin-bottom:12px">
            <div style="flex:1"><label style="font-size:13px;font-weight:600">Môn học</label><select name="monhoc_id" class="form-control" style="border-radius:10px;margin-top:4px"><option value="">-- Gán cho tất cả --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
            <div style="flex:1"><label style="font-size:13px;font-weight:600">Danh mục</label><select name="category_id" class="form-control" style="border-radius:10px;margin-top:4px"><option value="">-- Gán cho tất cả --</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
        </div>
        <button type="submit" style="width:100%;padding:12px;border-radius:12px;font-size:14px;font-weight:600;border:none;cursor:pointer;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff"><i class="fa fa-upload"></i> Import câu hỏi</button>
    </form>
</div>
</div>

<script>
function openAddQ(){ document.getElementById('addQOverlay').style.display='flex'; }
function closeAddQ(){ document.getElementById('addQOverlay').style.display='none'; }

function selectType(type, el) {
    document.querySelectorAll('.wz-type-card').forEach(function(c){c.classList.remove('selected');});
    el.classList.add('selected');
    document.getElementById('selType').value = type;
    var ansSection = document.getElementById('ansSection');
    var correctLabel = document.getElementById('correctLabel');
    if (type === 'TN1') {
        ansSection.style.display = 'block';
        correctLabel.textContent = 'Đáp án đúng (VD: A)';
    } else if (type === 'TNN') {
        ansSection.style.display = 'block';
        correctLabel.textContent = 'Đáp án đúng (VD: A, B, D)';
    } else if (type === 'NOI') {
        ansSection.style.display = 'block';
        correctLabel.textContent = 'Đáp án nối (VD: 1-Táo, 2-Chuối, 3-Cam)';
    } else if (type === 'NGAN') {
        ansSection.style.display = 'none';
        correctLabel.textContent = 'Đáp án đúng (câu trả lời ngắn)';
    } else {
        ansSection.style.display = 'none';
        correctLabel.textContent = 'Hướng dẫn chấm (tự luận)';
    }
}

function selectDiff(diff, el) {
    document.querySelectorAll('.wz-diff-card').forEach(function(c){c.classList.remove('selected');});
    el.classList.add('selected');
    document.getElementById('selDiff').value = diff;
}

function addCategory() {
    var name = prompt('Tên danh mục mới:');
    if (!name) return;
    fetch('/admincp/center/danh-muc/them-nhanh', {
        method: 'POST', headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('[name=_token]').value},
        body: JSON.stringify({ten: name, loai: 'cauhoi'})
    }).then(function(r){return r.json()}).then(function(d) {
        var opt = document.createElement('option');
        opt.value = d.id; opt.text = d.ten; opt.selected = true;
        document.getElementById('catSelect').add(opt);
    });
}

(function() {
    function refreshDataSilently() {
        const url = window.location.href;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newCard = doc.querySelector('.ch-card');
                const oldCard = document.querySelector('.ch-card');
                
                if (newCard && oldCard) {
                    oldCard.innerHTML = newCard.innerHTML;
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
