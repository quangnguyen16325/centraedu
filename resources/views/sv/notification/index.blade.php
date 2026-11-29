@extends('sv.sv_master')
@section('content')
<style>
.notif-header { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; display: flex; justify-content: space-between; align-items: center; }
.notif-item { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 14px 16px; margin-bottom: 8px; transition: all 0.15s; display: flex; gap: 12px; }
.notif-item:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.notif-item.unread { border-left: 4px solid #3b82f6; background: #f8fafc; }
.notif-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.notif-icon.exam_reminder { background: #fef3c7; }
.notif-icon.score { background: #d1fae5; }
.notif-icon.deadline { background: #fee2e2; }
.notif-icon.system { background: #e0e7ff; }
.notif-body { flex: 1; }
.notif-title { font-size: 14px; font-weight: 500; color: #1e293b; margin-bottom: 2px; }
.notif-msg { font-size: 12px; color: #64748b; line-height: 1.5; }
.notif-time { font-size: 11px; color: #94a3b8; margin-top: 4px; }
</style>
<div class="col-md-10 col-md-offset-1">
    <div class="notif-header">
        <div>
            <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-bell"></i> Thông báo</h2>
            <span style="opacity:0.8; font-size:13px">{{ $notifications->total() }} thông báo</span>
        </div>
        <a href="{{ route('sv.notification.readAll') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:8px">
            <i class="fa fa-check-double"></i> Đánh dấu tất cả đã đọc
        </a>
    </div>

    @forelse($notifications as $n)
    @php
        $icons = ['exam_reminder' => '⏰', 'score' => '🎯', 'deadline' => '🔥', 'system' => '📢'];
    @endphp
    <a href="{{ route('sv.notification.read', $n->id) }}" style="text-decoration:none">
        <div class="notif-item {{ !$n->is_read ? 'unread' : '' }}">
            <div class="notif-icon {{ $n->type }}">{{ $icons[$n->type] ?? '📌' }}</div>
            <div class="notif-body">
                <div class="notif-title">{{ $n->title }}</div>
                <div class="notif-msg">{{ $n->message }}</div>
                <div class="notif-time">{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</div>
            </div>
            @if(!$n->is_read)
            <span style="width:8px; height:8px; border-radius:50%; background:#3b82f6; flex-shrink:0; margin-top:6px"></span>
            @endif
        </div>
    </a>
    @empty
    <div style="text-align:center; color:#94a3b8; padding:40px; font-size:14px">
        <i class="fa fa-bell-slash" style="font-size:36px; display:block; margin-bottom:12px"></i>
        Chưa có thông báo nào
    </div>
    @endforelse

    <div style="margin-top:12px">{{ $notifications->links() }}</div>
</div>
@stop
