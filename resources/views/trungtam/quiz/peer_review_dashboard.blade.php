@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.prd-wrap{max-width:900px}
.prd-table{width:100%;border-collapse:collapse;font-size:13px}
.prd-table{min-width:760px}
.prd-table-wrap{max-width:100%;overflow-x:auto !important;overflow-y:hidden;-webkit-overflow-scrolling:touch}
.prd-table th,
.prd-table td{white-space:nowrap}
.prd-table thead th{background:#f8fafc;padding:10px 14px;font-weight:600;color:#475569;border-bottom:2px solid #e2e8f0;text-align:left}
.prd-table tbody td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle}
.prd-table tbody tr:hover td{background:#fafbff}
.prd-btn{padding:5px 12px;border-radius:8px;font-size:11px;font-weight:700;border:none;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:4px;transition:.15s}
.prd-btn-primary{background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff}
.prd-btn-primary:hover{box-shadow:0 4px 10px rgba(139,92,246,.3);color:#fff;text-decoration:none}
.prd-badge{display:inline-flex;align-items:center;gap:3px;padding:2px 9px;border-radius:12px;font-size:10px;font-weight:700}
.gm-peer{background:#f5f3ff;color:#5b21b6}
</style>

<div class="prd-wrap col-md-11 col-md-offset-1 center-management-responsive">

<x-center.page-header
    title="Quản lý Peer Review"
    description="Phân công reviewer và theo dõi tiến độ đánh giá chéo."
    icon="fa-users"
/>

@if(session('flash_message'))
<div class="alert alert-success" style="border-radius:10px;background:#ecfdf5;border:none;color:#065f46">
    <i class="fa fa-check-circle"></i> {{ session('flash_message') }}
</div>
@endif

<div class="prd-table-wrap" style="background:#fff;border-radius:14px;border:1px solid #e2e8f0">
    <table class="prd-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Bai tap</th>
                <th>Han nop</th>
                <th>So bai nop</th>
                <th>So reviewer/bai</th>
                <th>Tien do</th>
                <th>Hanh dong</th>
            </tr>
        </thead>
        <tbody>
            @forelse($baiTaps as $bt)
            <tr>
                <td><span style="font-size:11px;color:#94a3b8">#{{ $bt->id }}</span></td>
                <td>
                    <div style="font-weight:600">{{ $bt->title }}</div>
                    <span class="prd-badge gm-peer"><i class="fa fa-users"></i> Peer Review</span>
                </td>
                <td>
                    <div style="font-size:12px">{{ $bt->due_date }}</div>
                    @if($bt->is_overdue)
                    <span style="color:#ef4444;font-size:10px"><i class="fa fa-exclamation-circle"></i> Da qua han</span>
                    @endif
                </td>
                <td style="text-align:center;font-weight:700">{{ $bt->submission_count }}</td>
                <td style="text-align:center">
                    {{ $bt->assignment_count > 0 ? round($bt->assignment_count / max($bt->submission_count, 1), 1) : '—' }}
                </td>
                <td>
                    @if($bt->assignment_count > 0)
                    <div style="font-size:12px;color:#1e293b"><strong>{{ $bt->completed_count }}</strong>/{{ $bt->assignment_count }} hoan thanh</div>
                    <div style="background:#e2e8f0;border-radius:8px;height:6px;overflow:hidden;margin-top:4px">
                        <div style="background:#8b5cf6;height:100%;width:{{ $bt->assignment_count > 0 ? round($bt->completed_count / $bt->assignment_count * 100) : 0 }}%;border-radius:8px"></div>
                    </div>
                    @else
                    <span style="color:#94a3b8;font-size:12px">Chua phan cong</span>
                    @endif
                </td>
                <td>
                    <form action="/admincp/center/bai-tap/{{ $bt->id }}/assign-reviewers" method="POST" style="display:flex;align-items:center;gap:6px">
                        @csrf
                        <select name="num_reviewers" style="border:1px solid #e2e8f0;border-radius:7px;padding:3px 6px;font-size:11px">
                            <option value="1">1 reviewer</option>
                            <option value="2" selected>2 reviewer</option>
                            <option value="3">3 reviewer</option>
                        </select>
                        <button type="submit" class="prd-btn prd-btn-primary" onclick="return confirm('Phan cong reviewer cho bai nay?')">
                            <i class="fa fa-user-plus"></i> Phan cong
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:40px;color:#94a3b8">
                    <i class="fa fa-users" style="font-size:28px;display:block;margin-bottom:8px;opacity:.3"></i>
                    Chua co bai tap Peer Review nao.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($baiTaps->hasPages())
    <div style="padding:14px 20px;border-top:1px solid #f1f5f9">{{ $baiTaps->links() }}</div>
    @endif
</div>

</div>
@stop
