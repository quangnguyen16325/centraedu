@extends('admincp.ad_master')
@section('content')
<style>
.invite-page { font-family: inherit; }
.invite-header { background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.invite-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.invite-header .sub { color: rgba(255,255,255,0.8); font-size: 13px; }
.invite-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.invite-table table { width: 100%; }
.invite-table th { background: #f8fafc; padding: 10px 12px; font-size: 11px; color: #64748b; text-transform: uppercase; }
.invite-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.badge-pending { background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
.badge-accepted { background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
.badge-expired { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
</style>

<div class="invite-page" role="main">
    <div class="col-md-12">
        <div class="invite-header">
            <h2><i class="fa fa-envelope"></i> Quản lý lời mời kích hoạt</h2>
            <div class="sub">Gửi email kích hoạt tài khoản cho học viên</div>
            <a href="{{ route('ad.invite.create') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border:none; border-radius:8px; margin-top:8px"><i class="fa fa-plus"></i> Gửi lời mời mới</a>
        </div>

        @if(session('flash_message'))
            <div class="alert alert-{{ session('flash_level', 'info') }}" style="border-radius:8px; font-size:13px; word-break:break-all;">
                {{ session('flash_message') }}
            </div>
        @endif

        <div class="invite-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Trạng thái</th>
                        <th>Người gửi</th>
                        <th>Hết hạn</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invitations as $i => $inv)
                    <tr>
                        <td>{{ $invitations->firstItem() + $i }}</td>
                        <td><strong>{{ $inv->email }}</strong></td>
                        <td>{{ $inv->role }}</td>
                        <td>
                            @if($inv->status == 'pending')
                                <span class="badge-pending">⏳ Chờ kích hoạt</span>
                            @elseif($inv->status == 'accepted')
                                <span class="badge-accepted">✅ Đã kích hoạt</span>
                            @else
                                <span class="badge-expired">❌ Hết hạn</span>
                            @endif
                        </td>
                        <td>{{ $inv->invited_by }}</td>
                        <td>{{ $inv->expires_at ? \Carbon\Carbon::parse($inv->expires_at)->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $inv->created_at ? \Carbon\Carbon::parse($inv->created_at)->format('d/m/Y H:i') : '-' }}</td>
                        <td>
                            @if($inv->status != 'accepted')
                                <a href="{{ route('ad.invite.resend', $inv->id) }}" class="btn btn-warning btn-sm" style="font-size:11px"><i class="fa fa-refresh"></i> Gửi lại</a>
                            @endif
                            @if($inv->status == 'pending')
                                <a href="{{ url('/sv/auth/activate/' . $inv->token) }}" target="_blank" class="btn btn-info btn-sm" style="font-size:11px"><i class="fa fa-link"></i> Link</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center; color:#94a3b8; padding:30px">Chưa có lời mời nào</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px">{{ $invitations->links() }}</div>
    </div>
</div>
@stop
