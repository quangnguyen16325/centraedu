@extends('sv.sv_master')
@section('content')

<style>
    .sv-profile { padding: 0; }
    .sv-profile .hero-card {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #3b82f6 100%);
        border-radius: 16px;
        padding: 28px 32px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 20px;
        box-shadow: 0 8px 32px rgba(30,58,95,.25);
        position: relative;
        overflow: hidden;
    }
    .sv-profile .hero-card::before {
        content: '';
        position: absolute; right: -40px; top: -40px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .sv-profile .hero-avatar {
        width: 90px; height: 90px;
        border-radius: 50%;
        border: 3px solid rgba(255,255,255,.4);
        object-fit: cover;
        flex-shrink: 0;
        background: rgba(255,255,255,.1);
    }
    .sv-profile .hero-info h2 { font-size: 22px; font-weight: 700; margin: 0 0 6px 0; }
    .sv-profile .hero-info .hero-meta {
        display: flex; gap: 12px; flex-wrap: wrap; font-size: 13px; opacity: .9;
    }
    .sv-profile .hero-info .hero-meta span {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(255,255,255,.15); padding: 3px 10px; border-radius: 20px;
    }
    .sv-profile .hero-actions { margin-left: auto; display: flex; gap: 8px; flex-shrink: 0; }
    .sv-profile .hero-actions .btn-hero {
        padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        transition: all .2s; border: none; cursor: pointer;
    }
    .sv-profile .hero-actions .btn-hero.primary { background: #fff; color: #1e3a5f; }
    .sv-profile .hero-actions .btn-hero.primary:hover { background: #f0f4ff; transform: translateY(-1px); }
    .sv-profile .hero-actions .btn-hero.secondary { background: rgba(255,255,255,.15); color: #fff; }
    .sv-profile .hero-actions .btn-hero.secondary:hover { background: rgba(255,255,255,.25); }

    .sv-profile .sidebar-card {
        background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
        overflow: hidden; margin-bottom: 20px;
    }
    .sv-profile .sidebar-card .sidebar-title {
        padding: 14px 18px; font-size: 12px; font-weight: 700; color: #94a3b8;
        text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #f1f5f9;
    }
    .sv-profile .nav-menu { list-style: none; padding: 6px; margin: 0; }
    .sv-profile .nav-menu li a {
        display: flex; align-items: center; gap: 10px; padding: 10px 14px;
        border-radius: 8px; color: #475569; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .15s;
    }
    .sv-profile .nav-menu li a:hover { background: #f1f5f9; color: #1e3a5f; }
    .sv-profile .nav-menu li.active a {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #1e40af; font-weight: 600;
    }
    .sv-profile .nav-menu li a i { width: 18px; text-align: center; font-size: 14px; }

    .sv-profile .content-card {
        background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
        overflow: hidden; margin-bottom: 16px;
    }
    .sv-profile .card-header-bar {
        padding: 16px 22px; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; gap: 10px;
    }
    .sv-profile .card-header-bar h5 {
        margin: 0; font-size: 15px; font-weight: 700; color: #1e293b;
    }
    .sv-profile .card-header-bar .icon-circle {
        width: 32px; height: 32px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }
    .sv-profile .icon-blue { background: #dbeafe; color: #2563eb; }
    .sv-profile .icon-green { background: #dcfce7; color: #16a34a; }
    .sv-profile .icon-amber { background: #fef3c7; color: #d97706; }
    .sv-profile .icon-purple { background: #f3e8ff; color: #9333ea; }
    .sv-profile .icon-rose { background: #ffe4e6; color: #e11d48; }

    .sv-profile .card-body-inner { padding: 18px 22px; }
    .sv-profile .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px; }
    .sv-profile .info-item {
        display: flex; flex-direction: column; gap: 4px;
    }
    .sv-profile .info-item .info-label {
        font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: .3px;
    }
    .sv-profile .info-item .info-value {
        font-size: 14px; color: #1e293b; font-weight: 500;
    }
    .sv-profile .info-item .form-control {
        border: 2px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;
        font-size: 13px; transition: border-color .2s;
    }
    .sv-profile .info-item .form-control:focus {
        border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); outline: none;
    }
    .sv-profile .info-item .form-control:disabled {
        background: #f8fafc; color: #94a3b8; border-color: #f1f5f9;
    }

    .sv-profile .section-divider {
        font-size: 13px; font-weight: 700; color: #1e3a5f;
        padding: 10px 0 8px; margin: 6px 0 12px;
        border-bottom: 2px solid #eff6ff;
        display: flex; align-items: center; gap: 8px;
    }
    .sv-profile .section-divider i { color: #2563eb; }

    .sv-profile .parent-block {
        background: #f8fafc; border-radius: 10px; padding: 16px; margin-bottom: 10px;
        border-left: 3px solid #2563eb;
    }
    .sv-profile .parent-block.mother { border-left-color: #10b981; }
    .sv-profile .parent-block h6 {
        font-size: 13px; font-weight: 700; color: #1e293b; margin: 0 0 12px 0;
    }

    .sv-profile .form-actions {
        padding: 16px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0;
        display: flex; justify-content: space-between; align-items: center;
    }
    .sv-profile .btn-save {
        background: linear-gradient(135deg, #1e3a5f, #2563eb);
        color: #fff; border: none; padding: 10px 28px; border-radius: 8px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px; transition: all .2s;
    }
    .sv-profile .btn-save:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.3); }

    .sv-profile .alert-info-bar {
        background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px;
        padding: 10px 16px; font-size: 12px; color: #1e40af; margin: 0;
    }
    .sv-profile .alert-info-bar a { color: #1e40af; font-weight: 600; text-decoration: underline; }
</style>

<div class="sv-profile">
    {{-- Hero Card --}}
    <div class="hero-card">
        <img src="https://daotao.vku.udn.vn/uploads/sinhvien/{!! $ttSv['masv'] !!}.jpg"
             class="hero-avatar" alt="Avatar"
             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect fill=%22%231e3a5f%22 width=%22100%22 height=%22100%22/><text x=%2250%22 y=%2255%22 font-size=%2240%22 text-anchor=%22middle%22 fill=%22white%22>{{ substr($sinhvien->ten, 0, 1) }}</text></svg>'">
        <div class="hero-info">
            <h2>{{ $sinhvien->hodem . ' ' . $sinhvien->ten }}</h2>
            <div class="hero-meta">
                <span><i class="fa fa-id-badge"></i> {{ $sinhvien->masv }}</span>
                <span><i class="fa fa-graduation-cap"></i> {{ $sinhvien->tenNganh ?? '' }}</span>
                <span><i class="fa fa-users"></i> {{ $sinhvien->tenlop ?? '' }}</span>
            </div>
        </div>
        <div class="hero-actions">
            <a href="{{ route('xemhoso') }}" class="btn-hero secondary"><i class="fa fa-eye"></i> Xem hồ sơ</a>
        </div>
    </div>

    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-3 col-xs-12">
            <div class="sidebar-card">
                <div class="sidebar-title">Chỉnh sửa hồ sơ</div>
                <ul class="nav-menu" id="leftmenu">
                    <li class="active"><a href="#canhan" data-toggle="tab"><i class="fa fa-user"></i> Thông tin cá nhân</a></li>
                    <li><a href="#giadinh" data-toggle="tab"><i class="fa fa-home"></i> Thông tin gia đình</a></li>
                    <li><a href="#diachi" data-toggle="tab"><i class="fa fa-map-marker"></i> Địa chỉ & thường trú</a></li>
                    <li><a href="#lienhe" data-toggle="tab"><i class="fa fa-phone"></i> Thông tin liên hệ</a></li>
                </ul>
            </div>
            <div class="sidebar-card" style="padding:14px 18px;">
                <div class="alert-info-bar">
                    <i class="fa fa-info-circle" style="margin-right:4px;"></i>
                    Liên hệ <a href="https://www.facebook.com/ctsv.vku.udn.vn">Phòng CTSV</a> hoặc <a href="tel:02363667129">0236 3667 129</a> để thay đổi thông tin bị khoá.
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-9 col-xs-12">
            <form method="post" action="{{ route('suahosoStore') }}">
                {{ csrf_field() }}

                @if($errors->any())
                <div class="content-card" style="border-left: 3px solid #ef4444; margin-bottom: 16px;">
                    <div class="card-body-inner" style="padding: 14px 18px;">
                        <div style="color:#991b1b; font-size:13px; font-weight:600;">
                            <i class="fa fa-exclamation-triangle" style="margin-right:4px;"></i> Có lỗi xảy ra:
                        </div>
                        <ul style="margin:6px 0 0; padding-left:20px; color:#991b1b; font-size:13px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <div class="tab-content">
                    {{-- Tab: Cá nhân --}}
                    <div class="tab-pane active" id="canhan">
                        <div class="content-card">
                            <div class="card-header-bar">
                                <div class="icon-circle icon-blue"><i class="fa fa-user"></i></div>
                                <h5>Thông tin cá nhân</h5>
                            </div>
                            <div class="card-body-inner">
                                <div class="section-divider"><i class="fa fa-id-card"></i> Thông tin cơ bản</div>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">Họ và tên</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->hodem . ' ' . $sinhvien->ten }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Giới tính</span>
                                        <select class="form-control" disabled>
                                            <option {{ $sinhvien->gioitinh ? 'selected' : '' }}>Nữ</option>
                                            <option {{ $sinhvien->gioitinh ? '' : 'selected' }}>Nam</option>
                                        </select>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Ngày sinh</span>
                                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($sinhvien->ngaysinh)->format('d-m-Y') }}" disabled>
                                    </div>
                                </div>
                                <div class="info-grid" style="margin-top:14px;">
                                    <div class="info-item" style="grid-column: span 2;">
                                        <span class="info-label">Nơi sinh</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->noisinh }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Dân tộc</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->dantoc }}" disabled>
                                    </div>
                                </div>

                                <div class="section-divider" style="margin-top:18px;"><i class="fa fa-credit-card"></i> Giấy tờ tùy thân</div>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">CMND</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->cmnd }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Ngày cấp</span>
                                        <input type="date" class="form-control" value="{{ $sinhvien->ngaycap }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Nơi cấp</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->noicap }}" disabled>
                                    </div>
                                </div>
                                <div class="info-grid" style="margin-top:14px;">
                                    <div class="info-item">
                                        <span class="info-label">CCCD</span>
                                        <input type="text" name="cccd" class="form-control" value="{{ $sinhvien->cccd }}">
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Ngày cấp CCCD</span>
                                        <input type="date" name="cccd_ngaycap" class="form-control" value="{{ $sinhvien->cccd_ngaycap }}">
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Nơi cấp CCCD</span>
                                        <input type="text" name="cccd_noicap" class="form-control" value="{{ $sinhvien->cccd_noicap }}">
                                    </div>
                                </div>

                                <div class="section-divider" style="margin-top:18px;"><i class="fa fa-flag"></i> Đoàn thể & tôn giáo</div>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">Đoàn thể</span>
                                        <select name="doanthe" class="form-control">
                                            <option {{ ($sinhvien->doanthe ?? '') == 'Đoàn viên' ? 'selected' : '' }} value="Đoàn viên">Đoàn viên</option>
                                            <option {{ ($sinhvien->doanthe ?? '') == 'Đảng viên' ? 'selected' : '' }} value="Đảng viên">Đảng viên</option>
                                            <option {{ ($sinhvien->doanthe ?? '') == 'Không' ? 'selected' : '' }} value="Không">Không</option>
                                        </select>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Ngày kết nạp</span>
                                        <input type="date" name="ngayketnap" class="form-control" value="{{ $sinhvien->ngayketnap }}">
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Tôn giáo</span>
                                        <input type="text" name="tongiao" class="form-control" value="{{ $sinhvien->tongiao }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-actions">
                                <span style="font-size:12px; color:#94a3b8;"><i class="fa fa-lock" style="margin-right:4px;"></i> Các trường bị mờ không thể chỉnh sửa</span>
                                <button type="submit" class="btn-save"><i class="fa fa-save"></i> Lưu thay đổi</button>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Gia đình --}}
                    <div class="tab-pane" id="giadinh">
                        <div class="content-card">
                            <div class="card-header-bar">
                                <div class="icon-circle icon-green"><i class="fa fa-home"></i></div>
                                <h5>Thông tin gia đình</h5>
                            </div>
                            <div class="card-body-inner">
                                <div class="row">
                                    <div class="col-lg-6 col-xs-12">
                                        <div class="parent-block">
                                            <h6><i class="fa fa-male" style="color:#2563eb; margin-right:6px;"></i> Thông tin Cha</h6>
                                            <div class="info-grid" style="grid-template-columns: 1fr;">
                                                <div class="info-item"><span class="info-label">Họ tên</span><input type="text" name="hotencha" class="form-control" value="{{ $sinhvien->hotencha }}"></div>
                                                <div class="info-item"><span class="info-label">Năm sinh</span><input type="text" name="namsinhcha" class="form-control" value="{{ $sinhvien->namsinhcha }}"></div>
                                                <div class="info-item"><span class="info-label">Dân tộc</span><input type="text" name="dantoc_cha" class="form-control" value="{{ $sinhvien->dantoc_cha }}"></div>
                                                <div class="info-item"><span class="info-label">CMND/CCCD</span><input type="text" name="cmnd_cha" class="form-control" value="{{ $sinhvien->cmnd_cha }}"></div>
                                                <div class="info-item"><span class="info-label">Nghề nghiệp</span><input type="text" name="nghenghiep_cha" class="form-control" value="{{ $sinhvien->nghenghiep_cha }}"></div>
                                                <div class="info-item"><span class="info-label">Nơi ở</span><input type="text" name="diachi_cha" class="form-control" value="{{ $sinhvien->diachi_cha }}"></div>
                                                <div class="info-item"><span class="info-label">Email</span><input type="text" name="email_cha" class="form-control" value="{{ $sinhvien->email_cha }}"></div>
                                                <div class="info-item"><span class="info-label">SĐT</span><input type="text" name="sdt_cha" class="form-control" value="{{ $sinhvien->sdt_cha }}"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-xs-12">
                                        <div class="parent-block mother">
                                            <h6><i class="fa fa-female" style="color:#10b981; margin-right:6px;"></i> Thông tin Mẹ</h6>
                                            <div class="info-grid" style="grid-template-columns: 1fr;">
                                                <div class="info-item"><span class="info-label">Họ tên</span><input type="text" name="hotenme" class="form-control" value="{{ $sinhvien->hotenme }}"></div>
                                                <div class="info-item"><span class="info-label">Năm sinh</span><input type="text" name="namsinhme" class="form-control" value="{{ $sinhvien->namsinhme }}"></div>
                                                <div class="info-item"><span class="info-label">Dân tộc</span><input type="text" name="dantoc_me" class="form-control" value="{{ $sinhvien->dantoc_me }}"></div>
                                                <div class="info-item"><span class="info-label">CMND/CCCD</span><input type="text" name="cmnd_me" class="form-control" value="{{ $sinhvien->cmnd_me }}"></div>
                                                <div class="info-item"><span class="info-label">Nghề nghiệp</span><input type="text" name="nghenghiep_me" class="form-control" value="{{ $sinhvien->nghenghiep_me }}"></div>
                                                <div class="info-item"><span class="info-label">Nơi ở</span><input type="text" name="diachi_me" class="form-control" value="{{ $sinhvien->diachi_me }}"></div>
                                                <div class="info-item"><span class="info-label">Email</span><input type="text" name="email_me" class="form-control" value="{{ $sinhvien->email_me }}"></div>
                                                <div class="info-item"><span class="info-label">SĐT</span><input type="text" name="sdt_me" class="form-control" value="{{ $sinhvien->sdt_me }}"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top:14px;">
                                    <div class="section-divider"><i class="fa fa-users"></i> Anh chị em</div>
                                    <div class="info-item">
                                        <span class="info-label">Anh chị em ruột</span>
                                        <input type="text" name="thanhphangiadinh" class="form-control" value="{{ $sinhvien->thanhphangiadinh }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-actions">
                                <span></span>
                                <button type="submit" class="btn-save"><i class="fa fa-save"></i> Lưu thay đổi</button>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Địa chỉ --}}
                    <div class="tab-pane" id="diachi">
                        <div class="content-card">
                            <div class="card-header-bar">
                                <div class="icon-circle icon-amber"><i class="fa fa-map-marker"></i></div>
                                <h5>Thường trú và địa chỉ</h5>
                            </div>
                            <div class="card-body-inner">
                                <div class="section-divider"><i class="fa fa-home"></i> Hộ khẩu thường trú</div>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">Thôn/Tổ</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->thon_to }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Xã/Phường</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->xa_phuong }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Quận/Huyện</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->quan_huyen }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Tỉnh/Thành phố</span>
                                        <input type="text" class="form-control" value="{{ $sinhvien->tinh_thanh }}" disabled>
                                    </div>
                                </div>
                                <div class="section-divider" style="margin-top:18px;"><i class="fa fa-envelope"></i> Địa chỉ liên lạc</div>
                                <div class="info-item">
                                    <span class="info-label">Địa chỉ</span>
                                    <input type="text" class="form-control" value="{{ $sinhvien->dia_chi_lien_lac }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab: Liên hệ --}}
                    <div class="tab-pane" id="lienhe">
                        <div class="content-card">
                            <div class="card-header-bar">
                                <div class="icon-circle icon-purple"><i class="fa fa-phone"></i></div>
                                <h5>Thông tin liên hệ</h5>
                            </div>
                            <div class="card-body-inner">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">Email khác</span>
                                        <input type="text" name="email_khac" class="form-control" value="{{ $sinhvien->email_khac }}">
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Điện thoại</span>
                                        <input type="text" name="dienthoai" class="form-control" value="{{ $sinhvien->dienthoai }}">
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Zalo</span>
                                        <input type="text" name="zalo" class="form-control" value="{{ $sinhvien->zalo }}">
                                    </div>
                                </div>
                                <div class="info-grid" style="margin-top:14px;">
                                    <div class="info-item">
                                        <span class="info-label">Điện thoại gia đình</span>
                                        <input type="text" name="dienthoaigiadinh" class="form-control" value="{{ $sinhvien->dienthoaigiadinh }}" disabled>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Facebook cá nhân</span>
                                        <input type="text" name="facebook" class="form-control" placeholder="https://facebook.com/..." value="{{ $sinhvien->facebook }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-actions">
                                <span></span>
                                <button type="submit" class="btn-save"><i class="fa fa-save"></i> Lưu thay đổi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#leftmenu a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');
        $('#leftmenu li').removeClass('active');
        $(this).parent().addClass('active');
        $('.tab-pane').removeClass('active');
        $(target).addClass('active');
    });
});
</script>

@endsection