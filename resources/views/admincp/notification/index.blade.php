@extends('admincp.ad_master')
@section('content')
<style>
.an-header { background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.an-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.an-table table { width: 100%; }
.an-table th { background: #f8fafc; padding: 10px 12px; font-size: 11px; color: #64748b; text-transform: uppercase; }
.an-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.badge-type { padding: 3px 8px; border-radius: 10px; font-size: 11px; }
</style>
<div class="col-md-12">
    <div class="an-header">
        <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-bell"></i> Quản lý thông báo</h2>
        <div style="margin-top:8px">
            <a href="{{ route('ad.notification.create') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:8px"><i class="fa fa-plus"></i> Gửi thông báo</a>
            <a href="{{ route('ad.notification.reminders') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:8px"><i class="fa fa-clock-o"></i> Tạo nhắc nhở deadline</a>
        </div>
    </div>

    @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    @endif

    <div style="margin-bottom:12px">
        <form method="GET" class="form-inline">
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Tìm mã SV hoặc tiêu đề..." style="border-radius:8px; width:300px; margin-right:8px">
            <button type="submit" class="btn btn-primary" style="border-radius:8px"><i class="fa fa-search"></i></button>
        </form>
    </div>

    <div class="an-table">
        <table>
            <thead><tr><th>#</th><th>Mã SV</th><th>Loại</th><th>Tiêu đề</th><th>Trạng thái</th><th>Thời gian</th></tr></thead>
            <tbody>
            @forelse($notifications as $i => $n)
            <tr>
                <td>{{ $notifications->firstItem() + $i }}</td>
                <td>{{ $n->recipient_masv ?? '-' }}</td>
                <td>
                    @php
                        $typeColors = ['exam_reminder' => '#fef3c7;color:#92400e', 'score' => '#d1fae5;color:#065f46', 'deadline' => '#fee2e2;color:#991b1b', 'system' => '#e0e7ff;color:#3730a3'];
                    @endphp
                    <span class="badge-type" style="background:{{ explode(';', $typeColors[$n->type] ?? '#f1f5f9;color:#475569')[0] }};{{ explode(';', $typeColors[$n->type] ?? '#f1f5f9;color:#475569')[1] ?? '' }}">{{ $n->type }}</span>
                </td>
                <td>{{ \Illuminate\Support\Str::limit($n->title, 50) }}</td>
                <td>
                    @if($n->is_read) <span style="color:#059669">✅ Đã đọc</span>
                    @else <span style="color:#d97706">🔔 Chưa đọc</span> @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($n->created_at)->format('d/m H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; color:#94a3b8; padding:30px">Chưa có thông báo</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px">{{ $notifications->appends(request()->query())->links() }}</div>
</div>
@stop
