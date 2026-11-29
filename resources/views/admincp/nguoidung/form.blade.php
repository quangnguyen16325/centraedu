@extends('admincp.ad_master')
@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>
                <i class="fa fa-user"></i>
                {{ isset($record) ? 'Sửa quyền người dùng' : 'Thêm người dùng phân quyền' }}
            </h2>
            <a href="{{ route('ad.nguoidung.index') }}">
                <button style="float:right" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Quay lại
                </button>
            </a>
            <div class="clearfix"></div>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level') == 'success' ? 'success' : 'danger' }}">
            {{ session('flash_message') }}
        </div>
        @endif

        <div class="x_content">
            <form method="POST"
                action="{{ isset($record) ? route('ad.nguoidung.update', $record->id) : route('ad.nguoidung.store') }}"
                class="form-horizontal">
                @csrf
                @if(isset($record)) @method('PUT') @endif

                {{-- EMAIL --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">Email <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $record->email ?? '') }}"
                            placeholder="vd: natuan@vku.udn.vn" required>
                    </div>
                </div>

                {{-- GIẢNG VIÊN --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">Giảng viên</label>
                    <div class="col-sm-5">
                        <select name="id_gv" class="form-control">
                            <option value="">— Không chọn (tài khoản chức năng) —</option>
                            @foreach($dsGv as $gv)
                            <option value="{{ $gv->id }}"
                                {{ old('id_gv', $record->id_gv ?? '') == $gv->id ? 'selected' : '' }}>
                                {{ $gv->hodem }} {{ $gv->ten }} ({{ $gv->username }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- VAI TRÒ --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">Vai trò <span class="text-danger">*</span></label>
                    <div class="col-sm-5">
                        <select name="login_role" id="loginRole" class="form-control" required>
                            @foreach($roles as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('login_role', $record->login_role ?? '') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ROUTE REDIRECT (dropdown) --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">
                        Trang sau đăng nhập <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-6">
                        <select name="redirect_route" id="redirectRoute" class="form-control" required>
                            @foreach($routeOptions as $routeKey => $routeLabel)
                            <option value="{{ $routeKey }}"
                                {{ old('redirect_route', $record->redirect_route ?? '') == $routeKey ? 'selected' : '' }}>
                                {{ $routeLabel }}
                            </option>
                            @endforeach
                        </select>
                        <span class="help-block" style="margin-bottom:0">
                            Route name: <code id="routeNameHint">{{ old('redirect_route', $record->redirect_route ?? '') }}</code>
                        </span>
                    </div>
                </div>

                {{-- SESSION FLAGS --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">Session flags</label>
                    <div class="col-sm-10">
                        <p class="help-block">
                            Chọn session key cần set khi đăng nhập.<br>
                            <code>email</code> = email người dùng &nbsp;|&nbsp;
                            <code>admin</code> = chuỗi 'admin' (dùng cho <em>emailadmin</em>) &nbsp;|&nbsp;
                            <code>—</code> = null (không set)
                        </p>
                        @php
                        $flagKeys = [
                        'emailgv' => 'emailgv — Email GV (tab gv/)',
                        'emailtv' => 'emailtv — Tài vụ',
                        'emailvku' => 'emailvku — Nhân viên trường',
                        'emailkhaothi' => 'emailkhaothi — Khảo thí',
                        'emailthanhtra' => 'emailthanhtra — Thanh tra',
                        'emailctsv' => 'emailctsv — Công tác SV',
                        'emailkhoa' => 'emailkhoa — Khoa',
                        'emailbgh' => 'emailbgh — Ban Giám hiệu',
                        'emailcsvc' => 'emailcsvc — Cơ sở vật chất',
                        'emailtchc' => 'emailtchc — Hành chính',
                        'emailphutrach' => 'emailphutrach',
                        'emailadmin' => 'emailadmin — Khoá chức năng admin (chọn "admin")',
                        ];
                        $currentFlags = isset($record) && $record->session_flags ? $record->session_flags : [];
                        @endphp
                        <table class="table table-condensed table-bordered" style="max-width:560px">
                            <thead>
                                <tr>
                                    <th>Session key</th>
                                    <th style="width:140px">Giá trị</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($flagKeys as $key => $desc)
                                <tr>
                                    <td>
                                        <code>{{ explode(' —', $desc)[0] }}</code>
                                        <small class="text-muted"> — {{ trim(explode(' —', $desc)[1] ?? '') }}</small>
                                    </td>
                                    <td>
                                        <select name="flags[{{ $key }}]" class="form-control input-sm">
                                            <option value="" {{ (old("flags.$key", $currentFlags[$key] ?? '') === null || old("flags.$key", $currentFlags[$key] ?? '') === '') ? 'selected' : '' }}>— null</option>
                                            <option value="email" {{ old("flags.$key", $currentFlags[$key] ?? '') === 'email' ? 'selected' : '' }}>email</option>
                                            <option value="admin" {{ old("flags.$key", $currentFlags[$key] ?? '') === 'admin' ? 'selected' : '' }}>admin</option>
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- IS ACTIVE --}}
                <div class="form-group">
                    <label class="col-sm-2 control-label">Kích hoạt</label>
                    <div class="col-sm-5">
                        <label>
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $record->is_active ?? 1) ? 'checked' : '' }}>
                            Active (bỏ check = vô hiệu hoá tạm)
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-offset-2 col-sm-5">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Lưu
                        </button>
                        <a href="{{ route('ad.nguoidung.index') }}" class="btn btn-default">Huỷ</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Map vai trò → route mặc định (từ PHP)
    var defaultRoutes = @json($defaultRoutes);
    var routeOptions = @json($routeOptions); // { routeKey: routeLabel }

    var loginRole = document.getElementById('loginRole');
    var redirectSel = document.getElementById('redirectRoute');
    var routeHint = document.getElementById('routeNameHint');

    // Khi chọn vai trò → tự động điền redirect_route mặc định
    loginRole.addEventListener('change', function() {
        var preferred = defaultRoutes[this.value];
        if (preferred && redirectSel.querySelector('option[value="' + preferred + '"]')) {
            redirectSel.value = preferred;
        }
        updateHint();
    });

    // Cập nhật hint route name khi đổi dropdown
    redirectSel.addEventListener('change', updateHint);

    function updateHint() {
        routeHint.textContent = redirectSel.value;
    }

    // Khởi tạo hint lúc load
    updateHint();
</script>
@stop