@extends('admincp.ad_master')
@section('content')
<style>
.exam-header { background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; display:flex; justify-content:space-between; align-items:center; }
.exam-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.search-bar { display:flex; gap:8px; align-items:center; }
.search-bar input { border:none; border-radius:8px; padding:8px 14px; font-size:13px; width:250px; background:rgba(255,255,255,0.15); color:#fff; }
.search-bar input::placeholder { color:rgba(255,255,255,0.6); }
.search-bar button { border:none; border-radius:8px; padding:8px 14px; font-size:13px; background:rgba(255,255,255,0.2); color:#fff; cursor:pointer; }
.lhp-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap:14px; }
.lhp-card { background:#fff; border-radius:12px; border:1px solid #e2e8f0; padding:18px 20px; transition: box-shadow 0.2s, transform 0.2s; cursor:pointer; text-decoration:none; color:inherit; display:block; }
.lhp-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); transform: translateY(-2px); text-decoration:none; color:inherit; }
.lhp-card h4 { margin:0 0 4px; font-size:15px; color:#1e293b; }
.lhp-card .hp-name { font-size:12px; color:#64748b; margin-bottom:12px; }
.lhp-card .stats { display:flex; gap:16px; }
.stat-item { text-align:center; }
.stat-item .num { font-size:20px; font-weight:700; color:#059669; display:block; }
.stat-item .label { font-size:10px; color:#94a3b8; text-transform:uppercase; }
.empty-state { text-align:center; padding:60px 20px; color:#94a3b8; }
.empty-state i { font-size:48px; margin-bottom:12px; display:block; }
</style>
<div class="col-md-12">
    <div class="exam-header">
        <div>
            <h2><i class="fa fa-file-text"></i> Quản lý đề kiểm tra</h2>
            <p style="margin:4px 0 0; opacity:0.8; font-size:13px">Danh sách lớp học phần có triển khai kiểm tra</p>
        </div>
        <div class="search-bar">
            <form method="GET" style="display:flex; gap:6px">
                <input type="text" name="search" placeholder="Tìm LHP, học phần..." value="{{ $search ?? '' }}">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
            <a href="{{ route('ad.exam.create') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:8px"><i class="fa fa-plus"></i> Tạo đề mới</a>
        </div>
    </div>
    @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    @endif
    <div class="lhp-grid">
        @forelse($classes as $c)
        <a href="{{ route('ad.exam.lhpDetail', $c->id) }}" class="lhp-card">
            <h4>{{ $c->tenlop }}</h4>
            <div class="hp-name"><i class="fa fa-book"></i> {{ $c->tenhocphan }} ({{ $c->mahocphan }})</div>
            <div class="stats">
                <div class="stat-item">
                    <span class="num">{{ $c->exam_count }}</span>
                    <span class="label">Đề kiểm tra</span>
                </div>
                <div class="stat-item">
                    <span class="num">{{ $c->student_count }}</span>
                    <span class="label">SV đã làm</span>
                </div>
            </div>
        </a>
        @empty
        <div class="empty-state" style="grid-column: 1/-1">
            <i class="fa fa-inbox"></i>
            <p>Chưa có lớp học phần nào có đề kiểm tra.<br>
            <a href="{{ route('ad.exam.create') }}">Tạo đề kiểm tra đầu tiên</a></p>
        </div>
        @endforelse
    </div>
    <div style="margin-top:14px">{{ $classes->appends(request()->query())->links() }}</div>
</div>
@stop
