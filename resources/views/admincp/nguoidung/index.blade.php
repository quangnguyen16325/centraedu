@extends('admincp.ad_master')
@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-key"></i> Quản lý người dùng phân cấp</h2>
            <a href="{{ route('ad.nguoidung.create') }}">
                <button style="float:right" class="btn btn-success">
                    <i class="fa fa-plus"></i> Thêm người dùng
                </button>
            </a>
            <div class="clearfix"></div>
        </div>

        @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level') == 'success' ? 'success' : 'danger' }}">
            {{ session('flash_message') }}
        </div>
        @endif

        {{-- FILTER BAR --}}
        <div class="x_content" style="padding-bottom:0">
            <div class="row" style="margin-bottom:12px">
                <div class="col-sm-4">
                    <input type="text" id="filterText"
                        class="form-control"
                        placeholder="🔍  Tìm email, tên giảng viên...">
                </div>
                <div class="col-sm-3">
                    <select id="filterRole" class="form-control">
                        <option value="">— Tất cả vai trò —</option>
                        @foreach($roles as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-2">
                    <select id="filterStatus" class="form-control">
                        <option value="">— Tất cả trạng thái —</option>
                        <option value="1">Active</option>
                        <option value="0">Disabled</option>
                    </select>
                </div>
                <div class="col-sm-1">
                    <button class="btn btn-default" onclick="resetFilter()">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <div class="col-sm-2 text-right text-muted" style="padding-top:7px">
                    <small>Tổng: <strong id="countVisible">{{ $list->count() }}</strong> tài khoản</small>
                </div>
            </div>
        </div>

        {{-- GROUPED BY PHÒNG BAN --}}
        <div class="x_content" id="groupedList">
            @php
            // Nhóm theo login_role, giữ thứ tự theo roles map
            $grouped = collect($list)->groupBy('login_role');
            @endphp

            @foreach($roles as $roleKey => $roleLabel)
            @php $group = $grouped->get($roleKey, collect([])); @endphp
            @if($group->isNotEmpty())
            <div class="role-section" data-role="{{ $roleKey }}" style="margin-bottom:24px">
                <h4 style="border-bottom:2px solid #e8e8e8; padding-bottom:6px; color:#555">
                    <i class="fa fa-users"></i>
                    {{ $roleLabel }}
                    <span class="badge" style="background:#73879C">{{ $group->count() }}</span>
                </h4>
                <table class="table table-condensed table-bordered" style="margin-bottom:0">
                    <thead style="background:#f5f5f5">
                        <tr>
                            <th style="width:30px">#</th>
                            <th>Email</th>
                            <th>Họ tên</th>
                            <th style="width:200px">Redirect sau đăng nhập</th>
                            <th style="width:90px">Trạng thái</th>
                            <th style="width:240px">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($group as $i => $item)
                        <tr class="user-row {{ $item->is_active ? '' : 'text-muted' }}"
                            data-email="{{ strtolower($item->email) }}"
                            data-name="{{ strtolower(trim($item->ten_gv)) }}"
                            data-role="{{ $item->login_role }}"
                            data-active="{{ $item->is_active }}"
                            style="{{ $item->is_active ? '' : 'opacity:.55' }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong>{{ $item->email }}</strong>
                            </td>
                            <td>{{ trim($item->ten_gv) ?: '—' }}</td>
                            <td>
                                @php
                                $routeLabels = \App\Handler\Admin\UserPermissionHandler::getRouteOptions();
                                @endphp
                                <span title="{{ $item->redirect_route }}" style="cursor:help">
                                    {{ $routeLabels[$item->redirect_route] ?? $item->redirect_route }}
                                </span>
                            </td>
                            <td>
                                @if($item->is_active)
                                <span class="label label-success">Active</span>
                                @else
                                <span class="label label-default">Disabled</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('ad.nguoidung.edit', $item->id) }}"
                                    class="btn btn-primary btn-xs">
                                    <i class="fa fa-pencil"></i> Sửa
                                </a>
                                @php
                                $activeFlags = array_filter($item->session_flags ?? [], fn($v) => $v !== null && $v !== '');
                                @endphp
                                <button type="button"
                                    class="btn btn-xs btn-nhapvai"
                                    style="background:#7a4fa3;color:#fff"
                                    data-id="{{ $item->id }}"
                                    data-email="{{ $item->email }}"
                                    data-ten="{{ trim($item->ten_gv) ?: '—' }}"
                                    data-role="{{ $roles[$item->login_role] ?? $item->login_role }}"
                                    data-url="{{ route('ad.nguoidung.nhapvai', $item->id) }}"
                                    data-flags='@json($activeFlags)'>
                                    <i class="fa fa-user-secret"></i> Nhập vai
                                </button>
                                <a href="{{ route('ad.nguoidung.toggle', $item->id) }}"
                                    class="btn btn-warning btn-xs"
                                    onclick="return confirm('{{ $item->is_active ? 'Vô hiệu hoá' : 'Kích hoạt' }} {{ $item->email }}?')">
                                    <i class="fa fa-toggle-{{ $item->is_active ? 'on' : 'off' }}"></i>
                                    {{ $item->is_active ? 'Tắt' : 'Bật' }}
                                </a>
                                <form method="POST"
                                    action="{{ route('ad.nguoidung.destroy', $item->id) }}"
                                    style="display:inline"
                                    onsubmit="return confirm('Xoá quyền của {{ $item->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
            @endforeach

            {{-- Vai trò không nằm trong map (nếu có) --}}
            @php $unknown = $grouped->except(array_keys($roles)); @endphp
            @if($unknown->isNotEmpty())
            <div class="role-section" data-role="__other__" style="margin-bottom:24px">
                <h4 style="border-bottom:2px solid #e8e8e8; padding-bottom:6px; color:#999">
                    <i class="fa fa-question-circle"></i> Vai trò khác
                </h4>
                <table class="table table-condensed table-bordered">
                    <tbody>
                        @foreach($unknown->flatten() as $i => $item)
                        <tr class="user-row"
                            data-email="{{ strtolower($item->email) }}"
                            data-name="{{ strtolower(trim($item->ten_gv)) }}"
                            data-role="{{ $item->login_role }}"
                            data-active="{{ $item->is_active }}">
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $item->email }}</strong></td>
                            <td>{{ trim($item->ten_gv) ?: '—' }}</td>
                            <td><code>{{ $item->login_role }}</code></td>
                            <td><code>{{ $item->redirect_route }}</code></td>
                            <td>
                                <a href="{{ route('ad.nguoidung.edit', $item->id) }}" class="btn btn-primary btn-xs">
                                    <i class="fa fa-pencil"></i> Sửa
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>{{-- /x_content --}}
    </div>
</div>

<script>
    function doFilter() {
        var text = document.getElementById('filterText').value.toLowerCase();
        var role = document.getElementById('filterRole').value;
        var status = document.getElementById('filterStatus').value;

        var rows = document.querySelectorAll('.user-row');
        var visible = 0;

        rows.forEach(function(row) {
            var matchText = !text || row.dataset.email.includes(text) || row.dataset.name.includes(text);
            var matchRole = !role || row.dataset.role === role;
            var matchStatus = status === '' || row.dataset.active === status;

            var show = matchText && matchRole && matchStatus;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('countVisible').textContent = visible;

        // Ẩn/hiện cả section nếu không còn row nào
        document.querySelectorAll('.role-section').forEach(function(section) {
            var hasVisible = section.querySelectorAll('.user-row:not([style*="display: none"])').length > 0;
            // Kiểm tra kỹ hơn
            var rows = section.querySelectorAll('.user-row');
            var anyVisible = false;
            rows.forEach(function(r) {
                if (r.style.display !== 'none') anyVisible = true;
            });
            section.style.display = anyVisible ? '' : 'none';
        });
    }

    function resetFilter() {
        document.getElementById('filterText').value = '';
        document.getElementById('filterRole').value = '';
        document.getElementById('filterStatus').value = '';
        doFilter();
    }

    document.getElementById('filterText').addEventListener('input', doFilter);
    document.getElementById('filterRole').addEventListener('change', doFilter);
    document.getElementById('filterStatus').addEventListener('change', doFilter);

    // ── MODAL NHẬP VAI ──────────────────────────────────────────────────────
    var flagLabels = {
        'emailgv': 'Giảng viên (emailgv)',
        'emailtv': 'Tài vụ (emailtv)',
        'emailvku': 'Nhân viên trường (emailvku)',
        'emailkhaothi': 'Khảo thí (emailkhaothi)',
        'emailthanhtra': 'Thanh tra (emailthanhtra)',
        'emailctsv': 'Công tác sinh viên (emailctsv)',
        'emailkhoa': 'Khoa (emailkhoa)',
        'emailbgh': 'Ban Giám hiệu (emailbgh)',
        'emailcsvc': 'Cơ sở vật chất (emailcsvc)',
        'emailtchc': 'Hành chính TCHC (emailtchc)',
        'emailphutrach': 'Phụ trách (emailphutrach)',
        'emailadmin': '🔑 Admin (emailadmin)',
    };
    var valueLabels = {
        'email': 'email người dùng',
        'admin': 'chuỗi "admin"'
    };
    var badgeColors = {
        'email': '#2ea44f',
        'admin': '#d73a49'
    };

    document.querySelectorAll('.btn-nhapvai').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var flags = JSON.parse(this.dataset.flags || '{}');
            var email = this.dataset.email;
            var ten = this.dataset.ten;
            var role = this.dataset.role;
            var url = this.dataset.url;

            document.getElementById('nv-email').textContent = email;
            document.getElementById('nv-ten').textContent = ten;
            document.getElementById('nv-role').textContent = role;
            document.getElementById('nv-btn-confirm').href = url;

            // Render danh sách flags
            var container = document.getElementById('nv-flags');
            container.innerHTML = '';

            var keys = Object.keys(flags);
            if (keys.length === 0) {
                container.innerHTML = '<em class="text-muted">Không có session flag nào</em>';
            } else {
                keys.forEach(function(k) {
                    var v = flags[k];
                    var lbl = flagLabels[k] || k;
                    var vlbl = valueLabels[v] || v;
                    var color = badgeColors[v] || '#555';

                    var row = document.createElement('div');
                    row.style.cssText = 'display:flex;align-items:center;margin-bottom:6px;gap:8px';

                    var badge = document.createElement('span');
                    badge.style.cssText = 'display:inline-block;min-width:220px;font-size:12px;font-weight:600;padding:2px 8px;border-radius:3px;background:#f0f0f0;color:#333;font-family:monospace';
                    badge.textContent = lbl;

                    var arrow = document.createElement('span');
                    arrow.style.color = '#999';
                    arrow.textContent = '→';

                    var val = document.createElement('span');
                    val.style.cssText = 'font-size:12px;padding:2px 8px;border-radius:3px;color:#fff;font-weight:600;background:' + color;
                    val.textContent = vlbl;

                    row.appendChild(badge);
                    row.appendChild(arrow);
                    row.appendChild(val);
                    container.appendChild(row);
                });
            }

            $('#modalNhapVai').modal('show');
        });
    });
</script>

{{-- MODAL NHẬP VAI --}}
<div class="modal fade" id="modalNhapVai" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#7a4fa3;color:#fff;border-radius:4px 4px 0 0">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:1">
                    <span>&times;</span>
                </button>
                <h4 class="modal-title">
                    <i class="fa fa-user-secret"></i> Xác nhận nhập vai
                </h4>
            </div>
            <div class="modal-body">
                <table class="table table-condensed" style="margin-bottom:12px">
                    <tr>
                        <td style="width:100px;color:#888;font-weight:600">Email</td>
                        <td><strong id="nv-email"></strong></td>
                    </tr>
                    <tr>
                        <td style="color:#888;font-weight:600">Họ tên</td>
                        <td id="nv-ten"></td>
                    </tr>
                    <tr>
                        <td style="color:#888;font-weight:600">Vai trò</td>
                        <td><span class="label label-info" id="nv-role"></span></td>
                    </tr>
                </table>

                <p style="font-weight:600;margin-bottom:8px;color:#555">
                    <i class="fa fa-key"></i> Quyền sẽ được set vào session:
                </p>
                <div id="nv-flags" style="padding:8px 12px;background:#fafafa;border:1px solid #e8e8e8;border-radius:4px"></div>

                <div class="alert alert-warning" style="margin-top:12px;margin-bottom:0;font-size:12px">
                    <i class="fa fa-info-circle"></i>
                    Session admin (<code>emailadmin</code>) vẫn được giữ lại — bạn có thể quay về admincp bất cứ lúc nào.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Huỷ</button>
                <a id="nv-btn-confirm" href="#" class="btn" style="background:#7a4fa3;color:#fff">
                    <i class="fa fa-user-secret"></i> Nhập vai ngay
                </a>
            </div>
        </div>
    </div>
</div>
@stop