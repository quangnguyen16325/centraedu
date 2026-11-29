@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Duyệt yêu cầu chỉnh sửa hồ sơ học viên - Edura')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.req-wrap{font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1e293b}
.nb-header{display:none}
.req-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:20px}
.tab-nav{display:flex;gap:8px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;padding-bottom:12px}
.tab-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;min-height:40px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;color:#64748b;background:#f8fafc;border:1px solid #e2e8f0;text-decoration:none;transition:all .15s;white-space:nowrap}
.tab-btn:hover,.tab-btn.active{background:var(--primary-color,#1E3A8A);color:#fff;border-color:var(--primary-color,#1E3A8A)}
.tab-badge{background:rgba(255,255,255,.25);color:#fff;padding:2px 6px;border-radius:10px;font-size:11px;margin-left:4px}
.badge-status{padding:4px 10px;border-radius:6px;font-size:11.5px;font-weight:700;display:inline-block}
.status-pending{background:#fef3c7;color:#b45309;border:1px solid #fde68a}
.status-approved{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0}
.status-rejected{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.detail-row{display:flex;padding:12px 14px;border-bottom:1px solid #f1f5f9;align-items:center}
.detail-row:last-child{border-bottom:none}
.detail-label{font-weight:700;color:#475569;width:160px;font-size:12.5px;flex-shrink:0}
.detail-val{color:#0f172a;font-size:13px;word-break:break-all;flex-grow:1}
.detail-avatar-preview{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.detail-avatar-preview img{width:96px;height:96px;border-radius:16px;object-fit:cover;border:1px solid #cbd5e1;box-shadow:0 8px 20px rgba(15,23,42,.12)}
.profile-reject-note{max-width:160px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:11px;color:#991b1b;margin-top:4px;line-height:1.35;word-break:break-word}

.style-table tbody tr:hover,
.style-table tbody tr:active,
.style-table tbody tr:hover > td,
.style-table tbody tr:active > td {
    background-color: #f8fafc !important;
}

.btn-edura-view{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:700;box-shadow:0 2px 6px rgba(30, 58, 138,.22);cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all .15s}
.btn-edura-view:hover{background:linear-gradient(135deg,var(--primary-color,#1E3A8A),var(--primary-dark,#172554));color:#fff}

.btn-edura-approve{background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:700;box-shadow:0 2px 6px rgba(16,185,129,.25);cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all .15s}
.btn-edura-approve:hover{background:linear-gradient(135deg,#059669,#047857);color:#fff}

.btn-edura-reject{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all .15s}
.btn-edura-reject:hover{background:#fee2e2;color:#7f1d1d}
.req-table-wrap{width:100%;overflow-x:auto;overflow-y:hidden;-webkit-overflow-scrolling:touch;scrollbar-gutter:stable;scrollbar-width:thin;scrollbar-color:#94a3b8 #f1f5f9}
.req-table-wrap::-webkit-scrollbar{height:8px}
.req-table-wrap::-webkit-scrollbar-track{background:#f1f5f9}
.req-table-wrap::-webkit-scrollbar-thumb{background:#94a3b8;border-radius:999px}
.req-table{width:100%;min-width:1000px;margin-bottom:0}

@media (max-width:767px){
    .req-card{padding:12px;border-radius:14px}
    .tab-nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
    .tab-btn{width:100%;padding:8px 10px;white-space:normal;text-align:center;line-height:1.25}
    .req-table{min-width:920px}
}

@media (max-width:420px){
    .req-wrap .center-page-header{border-radius:16px!important}
    .req-card{padding:10px}
}
</style>

<div class="req-wrap">
    <x-center.page-header
        title="Duyệt yêu cầu chỉnh sửa hồ sơ học viên"
        description="Quản lý và phê duyệt các yêu cầu cập nhật thông tin cá nhân từ phía học viên Trung tâm"
        icon="vcard-o"
        :badge="method_exists($requests, 'total') ? number_format($requests->total()) : null"
    />

    <div class="nb-header">
        <h2><i class="fa fa-vcard-o"></i> Duyệt Yêu cầu Chỉnh sửa Hồ sơ Học viên</h2>
        <p>Quản lý và phê duyệt các yêu cầu cập nhật thông tin cá nhân từ phía học viên Trung tâm</p>
    </div>

    @if(session('success'))
    <div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div style="background:#fef2f2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600">⚠ {{ session('error') }}</div>
    @endif

    <div class="req-card">
        <div class="tab-nav">
            <a href="/admincp/center/duyet-ho-so?status=pending" class="tab-btn {{ ($status ?? 'pending') === 'pending' ? 'active' : '' }}">
                <i class="fa fa-clock-o"></i> Chờ duyệt @if(($pendingCount ?? 0) > 0)<span class="tab-badge">{{ $pendingCount }}</span>@endif
            </a>
            <a href="/admincp/center/duyet-ho-so?status=approved" class="tab-btn {{ ($status ?? '') === 'approved' ? 'active' : '' }}"><i class="fa fa-check-circle"></i> Đã duyệt</a>
            <a href="/admincp/center/duyet-ho-so?status=rejected" class="tab-btn {{ ($status ?? '') === 'rejected' ? 'active' : '' }}"><i class="fa fa-times-circle"></i> Từ chối</a>
            <a href="/admincp/center/duyet-ho-so?status=all" class="tab-btn {{ ($status ?? '') === 'all' ? 'active' : '' }}"><i class="fa fa-list"></i> Tất cả</a>
        </div>

        @if($requests->count() === 0)
        <div style="text-align:center;padding:40px 20px;color:#64748b;font-size:13.5px">
            <i class="fa fa-folder-open-o" style="font-size:36px;opacity:.5;display:block;margin-bottom:8px"></i>
            Không có yêu cầu chỉnh sửa hồ sơ nào trong trạng thái này.
        </div>
        @else
        <div class="table-responsive req-table-wrap">
            <table class="table table-hover style-table req-table" style="font-size:13px;vertical-align:middle">
                <thead style="background:#f8fafc;color:#475569">
                    <tr>
                        <th style="width:60px">#ID</th>
                        <th style="width:220px">Học viên</th>
                        <th style="width:200px">Nội dung thay đổi</th>
                        <th style="width:140px">Thời gian gửi</th>
                        <th style="width:120px">Trạng thái</th>
                        <th style="width:180px;text-align:right">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    @php
                        $changes = json_decode($req->changes, true) ?: [];
                        $svName = trim(($req->sv_hodem ?? '').' '.($req->sv_ten ?? ''));

                        $parsedItems = [];

                        foreach ($changes as $key => $val) {
                            if ($val === null || $val === '') continue;

                            $label = match($key) {
                                'hodem' => 'Họ đệm',
                                'ten' => 'Tên',
                                'ten_hien_thi' => 'Tên hiển thị',
                                'email' => 'Email đăng nhập',
                                'sdt_zalo_line' => 'SĐT / Zalo / Line',
                                'ngaysinh' => 'Ngày sinh',
                                'gioitinh' => 'Giới tính',
                                'quoc_gia' => 'Quốc gia',
                                'link_facebook' => 'Link Facebook',
                                'link_qr_ket_ban' => 'Link QR kết bạn',
                                'diachi' => 'Địa chỉ',
                                'password' => 'Mật khẩu mới',
                                'avatar_temp' => 'Ảnh đại diện mới',
                                default => $key,
                            };

                            $displayVal = match($key) {
                                'password' => '[Đổi mật khẩu mới]',
                                'gioitinh' => in_array((string)$val, ['1', 'Nam'], true) ? 'Nam' : 'Nữ',
                                'ngaysinh' => \Carbon\Carbon::parse($val)->format('d/m/Y'),
                                default => (string)$val,
                            };

                            $parsedItems[] = [
                                'key' => $key,
                                'label' => $label,
                                'val' => $displayVal,
                                'raw' => $val,
                            ];
                        }
                    @endphp
                    <tr>
                        <td><strong>#{{ $req->id }}</strong></td>
                        <td>
                            <div style="font-weight:700;color:#0f172a">{{ $svName ?: $req->masv }}</div>
                            <div style="font-size:11.5px;color:#64748b">Mã SV: <code>{{ $req->masv }}</code></div>
                            <div style="font-size:11.5px;color:#64748b">{{ $req->sv_email }}</div>
                        </td>
                        <td>
                            <button type="button" class="btn-edura-view" onclick="openDetailModal({{ json_encode([
                                'id' => $req->id,
                                'masv' => $req->masv,
                                'sv_name' => $svName ?: $req->masv,
                                'sv_email' => $req->sv_email,
                                'status' => $req->status,
                                'created_at' => \Carbon\Carbon::parse($req->created_at)->format('H:i d/m/Y'),
                                'changes' => $parsedItems,
                            ]) }})">
                                <i class="fa fa-eye"></i> Xem chi tiết
                            </button>
                        </td>
                        <td style="font-size:12px;color:#64748b">
                            {{ \Carbon\Carbon::parse($req->created_at)->format('H:i d/m/Y') }}
                            <div style="font-size:10.5px;color:#94a3b8">{{ \Carbon\Carbon::parse($req->created_at)->diffForHumans() }}</div>
                        </td>
                        <td>
                            @if($req->status === 'pending')
                                <span class="badge-status status-pending"><i class="fa fa-clock-o"></i> Chờ duyệt</span>
                            @elseif($req->status === 'approved')
                                <span class="badge-status status-approved"><i class="fa fa-check"></i> Đã duyệt</span>
                            @else
                                <span class="badge-status status-rejected"><i class="fa fa-times"></i> Từ chối</span>
                                @if($req->admin_note)
                                <div class="profile-reject-note" title="{{ $req->admin_note }}">{{ \Illuminate\Support\Str::limit($req->admin_note, 80) }}</div>
                                @endif
                            @endif
                        </td>
                        <td style="text-align:right">
                            @if($req->status === 'pending')
                            <div style="display:flex;gap:6px;justify-content:flex-end">
                                <form action="/admincp/center/duyet-ho-so/{{ $req->id }}/duyet" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-edura-approve">
                                        <i class="fa fa-check"></i> Phê duyệt
                                    </button>
                                </form>
                                <button type="button" onclick="openRejectModal({{ $req->id }})" class="btn-edura-reject">
                                    <i class="fa fa-times"></i> Từ chối
                                </button>
                            </div>
                            @else
                            <div style="font-size:11px;color:#64748b">
                                Duyệt bởi: <strong>{{ $req->approved_by ?: 'Admin' }}</strong>
                                <div>{{ $req->approved_at ? \Carbon\Carbon::parse($req->approved_at)->format('H:i d/m/Y') : '' }}</div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    @if(method_exists($requests, 'total') && $requests->total() > 15)
        @include('center.partials.center_pagination', [
            'paginator' => $requests,
            'itemLabel' => 'yêu cầu',
        ])
    @endif
</div>

<div id="detailModal" style="display:none;position:fixed;inset:0;z-index:1090;background:rgba(15,23,42,.5);align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:18px;width:min(92%,580px);box-shadow:0 24px 48px rgba(0,0,0,.2);overflow:hidden">
        <div style="background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));color:#fff;padding:18px 24px;display:flex;justify-content:space-between;align-items:center">
            <h4 style="margin:0;font-size:16px;font-weight:800;color:#fff"><i class="fa fa-vcard-o"></i> Chi tiết Yêu cầu Chỉnh sửa Hồ sơ</h4>
            <button type="button" onclick="closeDetailModal()" style="background:none;border:none;color:#fff;font-size:22px;cursor:pointer;line-height:1">&times;</button>
        </div>
        <div style="padding:20px 24px;max-height:75vh;overflow-y:auto">
            <div id="detailHeaderBox" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:18px">
                <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px" id="detailSvName"></div>
                <div style="font-size:12px;color:#64748b">
                    Mã SV: <code id="detailMasv"></code> | Email: <span id="detailSvEmail"></span>
                </div>
                <div style="font-size:12px;color:#64748b;margin-top:2px">
                    Thời gian gửi yêu cầu: <span id="detailCreatedAt" style="font-weight:600;color:#334155"></span>
                </div>
            </div>

            <h5 style="margin:0 0 10px;font-size:13px;font-weight:700;color:#334155"><i class="fa fa-list-alt"></i> Các trường thông tin học viên thay đổi:</h5>
            <div id="detailList" style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden"></div>
        </div>
        <div style="padding:14px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center" id="detailModalFooter">
            <button type="button" onclick="closeDetailModal()" class="btn btn-default" style="font-size:12.5px;font-weight:600">Đóng</button>
            <div id="detailActionGroup" style="display:flex;gap:8px"></div>
        </div>
    </div>
</div>

<div id="rejectModal" style="display:none;position:fixed;inset:0;z-index:1095;background:rgba(15,23,42,.5);align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:16px;padding:24px;width:min(90%,440px);box-shadow:0 20px 25px -5px rgba(0,0,0,.1)">
        <h4 style="margin:0 0 12px;font-size:16px;font-weight:700;color:#991b1b"><i class="fa fa-times-circle"></i> Từ chối Yêu cầu Chỉnh sửa</h4>
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div style="margin-bottom:16px">
                <label style="font-size:12px;font-weight:600;color:#334155;margin-bottom:4px;display:block">Lý do từ chối (Ghi chú):</label>
                <textarea name="admin_note" class="form-control" rows="5" maxlength="255" placeholder="Nhập lý do từ chối yêu cầu..." style="font-size:13px;min-height:120px"></textarea>
                <div style="font-size:11px;color:#94a3b8;margin-top:4px">Tối đa 255 ký tự.</div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeRejectModal()" class="btn btn-default" style="font-size:12px;font-weight:600">Hủy bỏ</button>
                <button type="submit" class="btn-edura-reject" style="font-size:12px">Xác nhận Từ chối</button>
            </div>
        </form>
    </div>
</div>

<script>
function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, function(char) {
        return {"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"}[char];
    });
}

function escapeAttr(value) {
    return escapeHtml(value).replace(/`/g, "&#096;");
}

function openDetailModal(data) {
    document.getElementById('detailSvName').innerText = data.sv_name;
    document.getElementById('detailMasv').innerText = data.masv;
    document.getElementById('detailSvEmail').innerText = data.sv_email;
    document.getElementById('detailCreatedAt').innerText = data.created_at;

    let listHtml = '';

    if (data.changes && data.changes.length > 0) {
        data.changes.forEach(function(item) {
            listHtml += '<div class="detail-row">';
            listHtml += '<div class="detail-label">' + item.label + ':</div>';
            listHtml += '<div class="detail-val">';

            if (item.key === 'avatar_temp') {
                const avatarUrl = item.raw || item.val;
                listHtml += '<div class="detail-avatar-preview">';
                listHtml += '<a href="' + escapeAttr(avatarUrl) + '" target="_blank" style="color:#2563eb;font-weight:700">Xem ảnh mới <i class="fa fa-external-link"></i></a>';
                listHtml += '<img src="' + escapeAttr(avatarUrl) + '" alt="Ảnh đại diện mới">';
                listHtml += '</div>';
            } else if (item.key === 'link_facebook' || item.key === 'link_qr_ket_ban') {
                listHtml += '<a href="' + item.val + '" target="_blank" style="color:#2563eb;font-weight:600">' + item.val + ' <i class="fa fa-external-link"></i></a>';
            } else if (item.key === 'password') {
                listHtml += '<code>[Đổi mật khẩu mới]</code>';
            } else {
                listHtml += item.val;
            }
            listHtml += '</div></div>';
        });
    } else {
        listHtml = '<div style="padding:20px;text-align:center;color:#64748b">Không có thông tin thay đổi.</div>';
    }

    document.getElementById('detailList').innerHTML = listHtml;

    const actionGroup = document.getElementById('detailActionGroup');

    if (data.status === 'pending') {
        actionGroup.innerHTML = ''
            + '<form action="/admincp/center/duyet-ho-so/' + data.id + '/duyet" method="POST">'
            + '   <input type="hidden" name="_token" value="{{ csrf_token() }}">'
            + '   <button type="submit" class="btn-edura-approve">'
            + '       <i class="fa fa-check"></i> Phê duyệt ngay'
            + '   </button>'
            + '</form>'
            + '<button type="button" onclick="closeDetailModal();openRejectModal(' + data.id + ')" class="btn-edura-reject">'
            + '   <i class="fa fa-times"></i> Từ chối'
            + '</button>';
    } else {
        actionGroup.innerHTML = '';
    }

    const modal = document.getElementById('detailModal');

    if (modal) modal.style.display = 'flex';
}

function closeDetailModal() {
    const modal = document.getElementById('detailModal');

    if (modal) modal.style.display = 'none';
}

function openRejectModal(id) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');

    if (form) form.action = '/admincp/center/duyet-ho-so/' + id + '/tu-choi';

    if (modal) modal.style.display = 'flex';
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');

    if (modal) modal.style.display = 'none';
}
</script>
@endsection
