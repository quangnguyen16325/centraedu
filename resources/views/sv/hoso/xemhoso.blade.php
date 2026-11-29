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
    .sv-profile .icon-teal { background: #ccfbf1; color: #0d9488; }
    .sv-profile .icon-cyan { background: #cffafe; color: #0891b2; }

    .sv-profile .card-body-inner { padding: 18px 22px; }
    .sv-profile .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px; }
    .sv-profile .info-item { display: flex; flex-direction: column; gap: 4px; }
    .sv-profile .info-item .info-label {
        font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: .3px;
    }
    .sv-profile .info-item .info-value {
        font-size: 14px; color: #1e293b; font-weight: 500;
        padding: 8px 12px; background: #f8fafc; border-radius: 8px;
        border: 1px solid #f1f5f9; min-height: 38px;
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

    .sv-profile .tbl {
        width: 100%; border-collapse: collapse;
    }
    .sv-profile .tbl thead th {
        background: #1e3a5f; color: #fff; font-weight: 600;
        padding: 10px 14px; font-size: 12px; text-align: center;
        border: 1px solid #15304f;
    }
    .sv-profile .tbl tbody td {
        padding: 10px 14px; font-size: 13px; border: 1px solid #e2e8f0;
        color: #1e293b; vertical-align: middle;
    }
    .sv-profile .tbl tbody tr:hover { background: #f8fafc; }

    .sv-profile .empty-state {
        padding: 30px; text-align: center; color: #94a3b8;
    }
    .sv-profile .empty-state i { font-size: 28px; margin-bottom: 8px; display: block; }

    .sv-profile .timeline-item {
        display: flex; gap: 14px; padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .sv-profile .timeline-item:last-child { border-bottom: none; }
    .sv-profile .timeline-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: #2563eb; margin-top: 6px; flex-shrink: 0;
    }
    .sv-profile .timeline-content .tl-module {
        display: inline-block; font-size: 10px; font-weight: 600;
        background: #dbeafe; color: #1e40af; padding: 2px 8px;
        border-radius: 12px; margin-bottom: 4px;
    }
    .sv-profile .timeline-content .tl-action { font-size: 13px; color: #1e293b; font-weight: 500; }
    .sv-profile .timeline-content .tl-time { font-size: 11px; color: #94a3b8; margin-top: 2px; }

    .sv-profile .status-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 20px;
    }
    .sv-profile .status-badge.active { background: #dcfce7; color: #166534; }
    .sv-profile .status-badge.inactive { background: #fee2e2; color: #991b1b; }

    .sv-profile .chart-container {
        background: #f8fafc; border-radius: 10px; padding: 16px;
        margin-top: 16px;
    }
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
                <span><i class="fa fa-calendar"></i> Khoá {{ $sinhvien->khoahoc ?? '' }}</span>
                <span><i class="fa fa-building"></i> {{ $sinhvien->tenKhoa ?? '' }}</span>
            </div>
        </div>
        <div class="hero-actions">
            <a href="{{ route('suahoso') }}" class="btn-hero primary"><i class="fa fa-edit"></i> Sửa hồ sơ</a>
            <a href="{{ route('sv.getlylich', ['masv' => $sinhvien->masv]) }}" class="btn-hero secondary"><i class="fa fa-file-pdf-o"></i> Xuất lý lịch</a>
        </div>
    </div>

    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-3 col-xs-12">
            <div class="sidebar-card">
                <div class="sidebar-title">Hồ sơ sinh viên</div>
                <ul class="nav-menu" id="leftmenu">
                    <li class="active"><a href="#canhan" data-toggle="tab"><i class="fa fa-user"></i> Cá nhân</a></li>
                    <li><a href="#khenthuongkyluat" data-toggle="tab"><i class="fa fa-star"></i> Khen thưởng & kỷ luật</a></li>
                    <li><a href="#renluyen" data-toggle="tab"><i class="fa fa-check-circle"></i> Rèn luyện</a></li>
                    <li><a href="#tamtru" data-toggle="tab"><i class="fa fa-map-marker"></i> Tạm trú</a></li>
                    <li><a href="#nhatkyhoatdong" data-toggle="tab"><i class="fa fa-history"></i> Nhật ký hoạt động</a></li>
                </ul>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-lg-9 col-xs-12">
            <div class="tab-content">
                {{-- Tab: Cá nhân --}}
                <div class="tab-pane active" id="canhan">
                    {{-- Thông tin cá nhân --}}
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-blue"><i class="fa fa-user"></i></div>
                            <h5>Thông tin cá nhân</h5>
                        </div>
                        <div class="card-body-inner">
                            <div class="info-grid">
                                <div class="info-item"><span class="info-label">Họ và tên</span><div class="info-value">{{ $sinhvien->hodem . ' ' . $sinhvien->ten }}</div></div>
                                <div class="info-item"><span class="info-label">Ngày sinh</span><div class="info-value">{{ $sinhvien->ngaysinh }}</div></div>
                                <div class="info-item"><span class="info-label">Giới tính</span><div class="info-value">{{ $sinhvien->gioitinh ? 'Nữ' : 'Nam' }}</div></div>
                            </div>
                            <div class="info-grid" style="margin-top:14px;">
                                <div class="info-item"><span class="info-label">Nơi sinh</span><div class="info-value">{{ $sinhvien_chitiet->noisinh ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Dân tộc</span><div class="info-value">{{ $sinhvien_chitiet->dantoc ?? '' }}</div></div>
                            </div>
                            <div class="section-divider" style="margin-top:18px;"><i class="fa fa-credit-card"></i> Giấy tờ tùy thân</div>
                            <div class="info-grid">
                                <div class="info-item"><span class="info-label">CMND</span><div class="info-value">{{ $sinhvien_chitiet->cmnd ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Ngày cấp</span><div class="info-value">{{ $sinhvien_chitiet->ngaycap ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Nơi cấp</span><div class="info-value">{{ $sinhvien_chitiet->noicap ?? '' }}</div></div>
                            </div>
                            <div class="info-grid" style="margin-top:14px;">
                                <div class="info-item"><span class="info-label">CCCD</span><div class="info-value">{{ $sinhvien_chitiet->cccd ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Ngày cấp CCCD</span><div class="info-value">{{ $sinhvien_chitiet->cccd_ngaycap ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Nơi cấp CCCD</span><div class="info-value">{{ $sinhvien_chitiet->cccd_noicap ?? '' }}</div></div>
                            </div>
                            <div class="section-divider" style="margin-top:18px;"><i class="fa fa-flag"></i> Đoàn thể & tôn giáo</div>
                            <div class="info-grid">
                                <div class="info-item"><span class="info-label">Đoàn thể</span><div class="info-value">{{ $sinhvien_chitiet->doanthe ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Ngày kết nạp</span><div class="info-value">{{ $sinhvien_chitiet->ngayketnap ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Tôn giáo</span><div class="info-value">{{ $sinhvien_chitiet->tongiao ?? '' }}</div></div>
                            </div>
                        </div>
                    </div>

                    {{-- Thông tin gia đình --}}
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-green"><i class="fa fa-home"></i></div>
                            <h5>Thông tin gia đình</h5>
                        </div>
                        <div class="card-body-inner">
                            <div class="row">
                                <div class="col-lg-6 col-xs-12">
                                    <div class="parent-block">
                                        <h6><i class="fa fa-male" style="color:#2563eb; margin-right:6px;"></i> Cha</h6>
                                        <div class="info-grid" style="grid-template-columns:1fr;">
                                            <div class="info-item"><span class="info-label">Họ tên</span><div class="info-value">{{ $sinhvien_chitiet->hotencha ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">Năm sinh</span><div class="info-value">{{ $sinhvien_chitiet->namsinhcha ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">Nghề nghiệp</span><div class="info-value">{{ $sinhvien_chitiet->nghenghiep_cha ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">SĐT</span><div class="info-value">{{ $sinhvien_chitiet->sdt_cha ?? '' }}</div></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-xs-12">
                                    <div class="parent-block mother">
                                        <h6><i class="fa fa-female" style="color:#10b981; margin-right:6px;"></i> Mẹ</h6>
                                        <div class="info-grid" style="grid-template-columns:1fr;">
                                            <div class="info-item"><span class="info-label">Họ tên</span><div class="info-value">{{ $sinhvien_chitiet->hotenme ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">Năm sinh</span><div class="info-value">{{ $sinhvien_chitiet->namsinhme ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">Nghề nghiệp</span><div class="info-value">{{ $sinhvien_chitiet->nghenghiep_me ?? '' }}</div></div>
                                            <div class="info-item"><span class="info-label">SĐT</span><div class="info-value">{{ $sinhvien_chitiet->sdt_me ?? '' }}</div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if(!empty($sinhvien_chitiet->thanhphangiadinh))
                            <div style="margin-top:10px;">
                                <div class="section-divider"><i class="fa fa-users"></i> Anh chị em ruột</div>
                                @if(is_array($sinhvien_chitiet->thanhphangiadinh) || is_object($sinhvien_chitiet->thanhphangiadinh))
                                    @foreach($sinhvien_chitiet->thanhphangiadinh as $value)
                                    <div class="info-value" style="margin-bottom:4px;">{{ $value }}</div>
                                    @endforeach
                                @else
                                    <div class="info-value">{{ $sinhvien_chitiet->thanhphangiadinh }}</div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Thường trú & Địa chỉ --}}
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-amber"><i class="fa fa-map-marker"></i></div>
                            <h5>Thường trú và địa chỉ</h5>
                        </div>
                        <div class="card-body-inner">
                            <div class="section-divider"><i class="fa fa-home"></i> Hộ khẩu thường trú</div>
                            <div class="info-grid">
                                <div class="info-item"><span class="info-label">Thôn/Tổ</span><div class="info-value">{{ $sinhvien_chitiet->thon_to ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Xã/Phường</span><div class="info-value">{{ $sinhvien_chitiet->xa_phuong ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Quận/Huyện</span><div class="info-value">{{ $sinhvien_chitiet->quan_huyen ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Tỉnh/Thành phố</span><div class="info-value">{{ $sinhvien_chitiet->tinh_thanh ?? '' }}</div></div>
                            </div>
                            <div class="section-divider" style="margin-top:16px;"><i class="fa fa-envelope"></i> Địa chỉ liên lạc</div>
                            <div class="info-item"><span class="info-label">Địa chỉ</span><div class="info-value">{{ $sinhvien_chitiet->dia_chi_lien_lac ?? '' }}</div></div>
                        </div>
                    </div>

                    {{-- Liên hệ --}}
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-purple"><i class="fa fa-phone"></i></div>
                            <h5>Thông tin liên hệ</h5>
                        </div>
                        <div class="card-body-inner">
                            <div class="info-grid">
                                <div class="info-item"><span class="info-label">Email khác</span><div class="info-value">{{ $sinhvien_chitiet->email_khac ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Điện thoại</span><div class="info-value">{{ $sinhvien_chitiet->dienthoai ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Zalo</span><div class="info-value">{{ $sinhvien_chitiet->zalo ?? '' }}</div></div>
                            </div>
                            <div class="info-grid" style="margin-top:14px;">
                                <div class="info-item"><span class="info-label">ĐT gia đình</span><div class="info-value">{{ $sinhvien_chitiet->dienthoaigiadinh ?? '' }}</div></div>
                                <div class="info-item"><span class="info-label">Facebook</span><div class="info-value">{{ $sinhvien_chitiet->facebook ?? '' }}</div></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab: Khen thưởng kỷ luật --}}
                <div class="tab-pane" id="khenthuongkyluat">
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-amber"><i class="fa fa-trophy"></i></div>
                            <h5>Khen thưởng</h5>
                        </div>
                        <div class="card-body-inner" style="padding:0;">
                            @if(count($khenthuong) > 0)
                            <table class="tbl">
                                <thead>
                                    <tr>
                                        <th style="width:5%">#</th>
                                        <th>Nội dung</th>
                                        <th>Số QĐ</th>
                                        <th>Cấp QĐ</th>
                                        <th>Thời gian</th>
                                        <th>Năm học</th>
                                        <th>HK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($khenthuong as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td>{{ $item->noidung }}</td>
                                        <td class="text-center">{{ $item->soquyetdinh }}</td>
                                        <td class="text-center">{{ $item->capkhenthuong }}</td>
                                        <td class="text-center">{{ $item->thoigian }}</td>
                                        <td class="text-center">{{ $item->nambatdau }}-{{ $item->namketthuc }}</td>
                                        <td class="text-center">{{ $item->hocky }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="empty-state"><i class="fa fa-trophy"></i>Chưa có thông tin khen thưởng</div>
                            @endif
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-rose"><i class="fa fa-exclamation-triangle"></i></div>
                            <h5>Kỷ luật</h5>
                        </div>
                        <div class="card-body-inner" style="padding:0;">
                            @if(count($kyluat) > 0)
                            <table class="tbl">
                                <thead>
                                    <tr>
                                        <th style="width:5%">#</th>
                                        <th>Nội dung</th>
                                        <th>Số QĐ</th>
                                        <th>Hình thức</th>
                                        <th>Thời gian</th>
                                        <th>Năm học</th>
                                        <th>HK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kyluat as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td>{{ $item->noidung }}</td>
                                        <td class="text-center">{{ $item->soquyetdinh }}</td>
                                        <td class="text-center">{{ $item->hinhthuckyluat }}</td>
                                        <td class="text-center">{{ $item->thoigian }}</td>
                                        <td class="text-center">{{ $item->nambatdau }}-{{ $item->namketthuc }}</td>
                                        <td class="text-center">{{ $item->hocky }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="empty-state"><i class="fa fa-check-circle" style="color:#10b981;"></i>Không có thông tin kỷ luật</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tab: Rèn luyện --}}
                <div class="tab-pane" id="renluyen">
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-teal"><i class="fa fa-line-chart"></i></div>
                            <h5>Kết quả rèn luyện</h5>
                        </div>
                        <div class="card-body-inner" style="padding:0;">
                            @if(count($renluyen) > 0)
                            <table class="tbl">
                                <thead>
                                    <tr>
                                        <th style="width:5%">#</th>
                                        <th>Năm học</th>
                                        <th>Học kì</th>
                                        <th>Điểm</th>
                                        <th>Xếp loại</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($renluyen as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td class="text-center">{{ $item->nambatdau }}-{{ $item->namketthuc }}</td>
                                        <td class="text-center">{{ $item->hocky }}</td>
                                        <td class="text-center" style="font-weight:700; color:#2563eb;">{{ $item->diem }}</td>
                                        <td class="text-center">{{ $item->xeploai }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="empty-state"><i class="fa fa-bar-chart"></i>Chưa có đánh giá rèn luyện</div>
                            @endif
                        </div>
                    </div>
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-cyan"><i class="fa fa-area-chart"></i></div>
                            <h5>Biểu đồ điểm rèn luyện</h5>
                        </div>
                        <div class="card-body-inner">
                            <div class="chart-container">
                                <canvas id="line-chart" style="width:100%; height:250px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab: Tạm trú --}}
                <div class="tab-pane" id="tamtru">
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-amber"><i class="fa fa-map-marker"></i></div>
                            <h5>Thông tin tạm trú</h5>
                        </div>
                        <div class="card-body-inner" style="padding:0; overflow-x:auto;">
                            @if(count($tamtru) > 0)
                            <table class="tbl">
                                <thead>
                                    <tr>
                                        <th style="width:4%">#</th>
                                        <th>Địa chỉ</th>
                                        <th>Năm học</th>
                                        <th>HK</th>
                                        <th>Chủ hộ</th>
                                        <th>SĐT chủ hộ</th>
                                        <th>Từ ngày</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày khai báo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tamtru as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td style="font-size:12px;">{{ $item->sonha }}, {{ $item->thonto }}, {{ $item->xaphuong }}, {{ $item->quanhuyen }}, {{ $item->tinhthanh }}</td>
                                        <td class="text-center">{{ $item->nambatdau }}-{{ $item->namketthuc }}</td>
                                        <td class="text-center">{{ $item->hocky }}</td>
                                        <td>{{ $item->tenchuho }}</td>
                                        <td class="text-center">{{ $item->sdtchuho }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::make($item->thoigianbatdau)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            @if($item->trangthai)
                                                <span class="status-badge active"><i class="fa fa-check-circle"></i> Hiện tại</span>
                                            @else
                                                <span class="status-badge inactive"><i class="fa fa-times-circle"></i> Chỗ ở cũ</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ \Carbon\Carbon::make($item->created_at)->format('d-m-Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <div class="empty-state"><i class="fa fa-map-marker"></i>Chưa có thông tin tạm trú</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tab: Nhật ký --}}
                <div class="tab-pane" id="nhatkyhoatdong">
                    <div class="content-card">
                        <div class="card-header-bar">
                            <div class="icon-circle icon-purple"><i class="fa fa-history"></i></div>
                            <h5>Nhật ký hoạt động</h5>
                        </div>
                        <div class="card-body-inner">
                            @forelse($log_sinhvien as $item)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <span class="tl-module">{{ $item->module }}</span>
                                    <div class="tl-action">{{ $item->action }}</div>
                                    <div class="tl-time"><i class="fa fa-clock-o" style="margin-right:3px;"></i> {{ $item->created_at }}</div>
                                </div>
                            </div>
                            @empty
                            <div class="empty-state"><i class="fa fa-history"></i>Chưa có hoạt động được ghi nhận</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
<script>
$(document).ready(function() {
    // Tab switching
    $('#leftmenu a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');
        $('#leftmenu li').removeClass('active');
        $(this).parent().addClass('active');
        $('.tab-pane').removeClass('active');
        $(target).addClass('active');
    });

    // Chart
    let label = {!! json_encode($renluyen_chart['label']) !!};
    let data = {!! json_encode($renluyen_chart['value']) !!};
    if (label.length == 1) {
        label.push(""); label.unshift("");
        data.push(null); data.unshift(null);
    }
    if (document.getElementById('line-chart')) {
        new Chart(document.getElementById('line-chart'), {
            type: 'line',
            data: {
                labels: label,
                datasets: [{
                    data: data,
                    label: 'Điểm rèn luyện',
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                    fill: true,
                    pointBackgroundColor: '#2563eb',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    tension: 0.3,
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: false },
                scales: {
                    xAxes: [{ display: true, scaleLabel: { display: true, labelString: 'Học kỳ' }, gridLines: { color: '#f1f5f9' } }],
                    yAxes: [{ display: true, ticks: { beginAtZero: false, max: 100, min: 50 }, scaleLabel: { display: true, labelString: 'Điểm' }, gridLines: { color: '#f1f5f9' } }]
                },
            }
        });
    }
});
</script>

@endsection