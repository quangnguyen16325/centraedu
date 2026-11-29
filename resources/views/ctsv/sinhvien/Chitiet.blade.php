@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- CSS VARIABLES & RESET --- */
        :root {
            --primary: #4e73df;
            --primary-dark: #224abe;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --white: #ffffff;
            --shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            --radius: 0.5rem;
        }

        /* Force box-sizing for consistent sizing */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif;
            background-color: #f0f2f5; 
            color: var(--dark);
            font-size: 14px;
        }

        /* --- UTILITY CLASSES (BS3 Missing Features) --- */
        .d-flex { display: -webkit-box; display: -ms-flexbox; display: flex; }
        .align-items-center { -webkit-box-align: center; -ms-flex-align: center; align-items: center; }
        .align-items-end { -webkit-box-align: end; -ms-flex-align: end; align-items: flex-end; }
        .justify-content-between { -webkit-box-pack: justify; -ms-flex-pack: justify; justify-content: space-between; }
        .justify-content-center { -webkit-box-pack: center; -ms-flex-pack: center; justify-content: center; }
        .flex-column { -webkit-box-orient: vertical; -webkit-box-direction: normal; -ms-flex-direction: column; flex-direction: column; }
        .flex-grow-1 { -webkit-box-flex: 1; -ms-flex-positive: 1; flex-grow: 1; }
        .mr-1 { margin-right: 0.25rem; }
        .mr-2 { margin-right: 0.5rem; }
        .ml-2 { margin-left: 0.5rem; }
        .mb-0 { margin-bottom: 0 !important; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .p-3 { padding: 1rem; }
        .p-4 { padding: 1.5rem; }
        .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important; }
        .border-0 { border: 0 !important; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-primary { color: var(--primary) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-muted { color: #858796 !important; }
        .font-weight-bold { font-weight: 700 !important; }
        .small { font-size: 85%; }

        /* --- CUSTOM COMPONENTS --- */
        
        /* Modern Card/Panel Replacement */
        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: var(--white);
            background-clip: border-box;
            border: 1px solid #e3e6f0;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }
        
        .card-header {
            padding: 1rem 1.25rem;
            margin-bottom: 0;
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
            color: var(--primary);
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }

        /* Profile Header Area */
        .profile-cover {
            height: 180px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-radius: var(--radius) var(--radius) 0 0;
            position: relative;
        }
        
        /* Avatar fixed absolute relative to card */
        .profile-avatar-wrapper {
            position: absolute;
            bottom: -40px;
            left: 40px;
            z-index: 10;
        }

        .profile-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 5px solid var(--white);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
            background-color: #fff;
            object-fit: cover;
        }

        .profile-info-block {
            padding-top: 10px; 
            padding-bottom: 20px;
        }
        
        /* Adjust layout for BS3 grid */
        .profile-content-row {
            margin-top: 50px; /* Space for avatar */
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: 700;
            color: #2e384d;
            margin-top: 0;
            margin-bottom: 5px;
        }

        /* Badges/Labels - overriding BS3 labels */
        .label {
            font-weight: 500;
            padding: 0.4em 0.8em;
            font-size: 85%;
            border-radius: 0.35rem;
        }
        .label-primary { background-color: var(--primary); }
        .label-info { background-color: var(--info); }
        .label-warning { background-color: var(--warning); }
        .label-success { background-color: var(--success); }
        .label-default { background-color: #858796; }

        /* Custom Tab Navigation */
        .nav-tabs-custom {
            border-bottom: 2px solid #eaecf4;
        }
        .nav-tabs-custom > li {
            margin-bottom: -2px;
        }
        .nav-tabs-custom > li > a {
            border: none;
            border-bottom: 2px solid transparent;
            color: var(--secondary);
            font-weight: 600;
            padding: 12px 20px;
            background: transparent;
        }
        .nav-tabs-custom > li.active > a, 
        .nav-tabs-custom > li.active > a:hover, 
        .nav-tabs-custom > li.active > a:focus {
            border: none;
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
            background: #fff;
        }
        .nav-tabs-custom > li > a:hover {
            color: var(--primary);
            background: transparent;
        }
        
        /* Info Tables/Rows */
        .info-row {
            display: flex;
            align-items: flex-start;
            padding: 8px 0;
            border-bottom: 1px dashed #eaecf4;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label {
            width: 140px;
            font-weight: 600;
            color: var(--secondary);
            flex-shrink: 0;
        }
        .info-value {
            color: #2e384d;
            font-weight: 500;
            flex-grow: 1;
        }

        /* Stats Cards */
        .stat-card {
            background: #fff;
            border-left: 4px solid var(--primary);
            border-radius: 4px;
            padding: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 20px;
        }
        .stat-title {
            color: var(--secondary);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .stat-value {
            color: #5a5c69;
            font-size: 20px;
            font-weight: 700;
        }
        
        /* Timeline */
        ul.timeline {
            list-style-type: none;
            position: relative;
            padding-left: 30px; 
        }
        ul.timeline:before {
            content: ' ';
            background: #d4d9df;
            display: inline-block;
            position: absolute;
            left: 10px; 
            width: 2px;
            height: 100%;
            z-index: 400;
        }
        ul.timeline > li {
            margin: 20px 0;
            padding-left: 20px;
        }
        ul.timeline > li:before {
            content: ' ';
            background: white;
            display: inline-block;
            position: absolute;
            border-radius: 50%;
            border: 3px solid var(--primary);
            left: 2px; 
            width: 18px;
            height: 18px;
            z-index: 400;
        }
        
        /* Extra Fixes for BS3 */
        .hidden-xs { display: block !important; }
        @media (max-width: 767px) {
            .hidden-xs { display: none !important; }
            .profile-avatar-wrapper { bottom: -30px; left: 50%; transform: translateX(-50%); }
            .profile-content-row { margin-top: 60px; text-align: center; }
            .d-flex.align-items-end { flex-direction: column; align-items: center; }
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <!-- HEADER CARD -->
            <div class="card mb-4" style="overflow: visible;">
                <div class="profile-cover">
                    <!-- Avatar Wrapper -->
                    <div class="profile-avatar-wrapper">
                         @php
                            $avatarUrl = $sinhvien->anhthe ?? null;
                            if (!$avatarUrl || !filter_var($avatarUrl, FILTER_VALIDATE_URL)) {
                                $avatarUrl = '/uploads/sinhvien/' . $sinhvien->masv . '.jpg';
                            }
                            $defaultAvatar = ($sinhvien->gioitinh ?? 0) ? '/images/avatar_female.png' : '/images/avatar_male.png';
                         @endphp
                         <img src="{{ $avatarUrl }}" class="profile-avatar" alt="Avatar" onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'">
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row profile-content-row">
                        <div class="col-sm-8 col-sm-offset-3 col-md-8 col-md-offset-3" style="padding-left: 30px;">
                             <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <h1 class="profile-name">{{$sinhvien->hodem . " " . $sinhvien->ten}}</h1>
                                    <div class="mb-2">
                                        <span class="label label-primary"><i class="fa fa-id-card"></i> {{$sinhvien->masv}}</span>
                                        <span class="label label-warning"><i class="fa fa-graduation-cap"></i> Khóa {{$sinhvien->khoahoc}}</span>
                                        <span class="label label-info"><i class="fa fa-users"></i> {{$sinhvien->tenlop}}</span>
                                    </div>
                                    <p class="text-muted"><i class="fa fa-university mr-1"></i> {{$sinhvien->tenNganh}} - {{$sinhvien->tenKhoa}}</p>
                                </div>
                                
                                <div class="hidden-xs">
                                     <a href="{{route('ad.suasinhvien.canhan', ['masv' => $sinhvien->masv])}}" class="btn btn-primary btn-sm"><i class="fa fa-pencil mr-1"></i> Cập nhật</a>
                                     <a href="{{route('ctsv.xuatlylich', ['masv' => $sinhvien->masv])}}" class="btn btn-default btn-sm"><i class="fa fa-print mr-1"></i> Lý lịch</a>
                                </div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END HEADER CARD -->
        </div>
    </div>

    <div class="row">
        <!-- LEFT COLUMN -->
        <div class="col-md-4 col-lg-3">
            
            <!-- STATS GRID -->
            <div class="row">
                <div class="col-xs-6 col-md-12">
                   <div class="stat-card" style="border-left-color: var(--primary);">
                       <div class="stat-title">Điểm Rèn Luyện</div>
                       <div class="d-flex justify-content-between align-items-center">
                           <div class="stat-value text-primary">{{ isset($renluyen) && count($renluyen) > 0 ? $renluyen[count($renluyen)-1]->diem : 'N/A' }}</div>
                           <i class="fa fa-trophy fa-2x text-primary" style="opacity: 0.3;"></i>
                       </div>
                   </div>
                </div>
                <div class="col-xs-6 col-md-12">
                    <div class="stat-card" style="border-left-color: var(--success);">
                       <div class="stat-title">Khen Thưởng</div>
                        <div class="d-flex justify-content-between align-items-center">
                           <div class="stat-value text-success">{{ count($khenthuong) }}</div>
                           <i class="fa fa-star fa-2x text-success" style="opacity: 0.3;"></i>
                       </div>
                   </div>
                </div>
            </div>

            <!-- CONTACT INFO -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fa fa-address-book mr-1"></i> Thông tin liên hệ
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-phone mr-2"></i> SĐT</div>
                        <div class="info-value">{{$sinhvien_chitiet->dienthoai}}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-envelope mr-2"></i> Email</div>
                        <div class="info-value">{{$sinhvien_chitiet->email_khac}}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-comments mr-2"></i> Zalo</div>
                        <div class="info-value">{{$sinhvien_chitiet->zalo}}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-facebook-official mr-2"></i> Facebook</div>
                        <div class="info-value">
                            <a href="{{$sinhvien_chitiet->facebook}}" target="_blank">Xem Link</a>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label"><i class="fa fa-home mr-2"></i> Gia đình</div>
                        <div class="info-value">{{$sinhvien_chitiet->dienthoaigiadinh}}</div>
                    </div>
                </div>
            </div>

            <!-- PLACEHOLDERS -->
            <div class="card mb-4" style="border-left: 4px solid var(--warning);">
                <div class="card-header" style="background: #fff; border-bottom: none;">
                    <i class="fa fa-info-circle mr-1 text-warning"></i> Thông tin mở rộng
                </div>
                <div class="card-body pt-0">
                    
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small">
                            <span>GPA (Tích lũy)</span>
                            <span class="label label-default" id="gpa-placeholder">Loading...</span>
                        </div>
                    </div>
                    <div class="mb-2">
                         <div class="d-flex justify-content-between small">
                            <span>Tín chỉ tích lũy</span>
                            <span class="label label-default" id="tinchi-placeholder">Loading...</span>
                        </div>
                    </div>
                    <div class="mb-2">
                         <div class="d-flex justify-content-between small">
                            <span>Nợ học phí</span>
                            <span class="label label-default" id="hocphi-placeholder">Loading...</span>
                        </div>
                    </div>
                     <div class="mb-0">
                         <div class="d-flex justify-content-between small">
                            <span>GVCN</span>
                            <span class="label label-default" id="gvcn-placeholder">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- END LEFT COLUMN -->

        <!-- RIGHT COLUMN -->
        <div class="col-md-8 col-lg-9">
            <div class="card">
                <!-- NAV TABS -->
                <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                    <li role="presentation" class="active"><a href="#bio" aria-controls="bio" role="tab" data-toggle="tab"><i class="fa fa-user mr-1"></i> Lý lịch</a></li>
                    <li role="presentation"><a href="#family" aria-controls="family" role="tab" data-toggle="tab"><i class="fa fa-users mr-1"></i> Gia đình</a></li>
                    <li role="presentation"><a href="#reward" aria-controls="reward" role="tab" data-toggle="tab"><i class="fa fa-star mr-1"></i> Khen thưởng</a></li>
                    <li role="presentation"><a href="#training" aria-controls="training" role="tab" data-toggle="tab"><i class="fa fa-line-chart mr-1"></i> Rèn luyện</a></li>
                    <li role="presentation"><a href="#residence" aria-controls="residence" role="tab" data-toggle="tab"><i class="fa fa-map-marker mr-1"></i> Tạm trú</a></li>
                    <li role="presentation"><a href="#activity" aria-controls="activity" role="tab" data-toggle="tab"><i class="fa fa-history mr-1"></i> Nhật ký</a></li>
                </ul>

                <div class="card-body">
                    <div class="tab-content">
                        
                        <!-- BIO TAB -->
                        <div role="tabpanel" class="tab-pane active fade in" id="bio">
                            <h4 class="text-primary mb-3 mt-0">Thông tin cơ bản</h4>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-row"><span class="info-label">Giới tính</span><span class="info-value">{{$sinhvien->gioitinh ? "Nữ" : "Nam"}}</span></div>
                                    <div class="info-row"><span class="info-label">Ngày sinh</span><span class="info-value">{{$sinhvien->ngaysinh}}</span></div>
                                    <div class="info-row"><span class="info-label">Nơi sinh</span><span class="info-value">{{$sinhvien_chitiet->noisinh}}</span></div>
                                    <div class="info-row"><span class="info-label">Dân tộc</span><span class="info-value">{{$sinhvien_chitiet->dantoc}}</span></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-row"><span class="info-label">Tôn giáo</span><span class="info-value">{{$sinhvien_chitiet->tongiao}}</span></div>
                                    <div class="info-row"><span class="info-label">Đoàn thể</span><span class="info-value">{{$sinhvien_chitiet->doanthe}}</span></div>
                                    <div class="info-row"><span class="info-label">Ngày kết nạp</span><span class="info-value">{{$sinhvien_chitiet->ngayketnap}}</span></div>
                                </div>
                            </div>
                            
                             <h4 class="text-primary mb-3 mt-4">Thông tin định danh</h4>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-row"><span class="info-label">CMND</span><span class="info-value">{{$sinhvien_chitiet->cmnd}}</span></div>
                                    <div class="info-row"><span class="info-label">Ngày cấp</span><span class="info-value">{{$sinhvien_chitiet->ngaycap}}</span></div>
                                    <div class="info-row"><span class="info-label">Nơi cấp</span><span class="info-value">{{$sinhvien_chitiet->noicap}}</span></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-row"><span class="info-label">CCCD</span><span class="info-value">{{$sinhvien_chitiet->cccd}}</span></div>
                                    <div class="info-row"><span class="info-label">Ngày cấp</span><span class="info-value">{{$sinhvien_chitiet->cccd_ngaycap}}</span></div>
                                    <div class="info-row"><span class="info-label">Nơi cấp</span><span class="info-value">{{$sinhvien_chitiet->cccd_noicap}}</span></div>
                                </div>
                            </div>

                             <h4 class="text-primary mb-3 mt-4">Địa chỉ</h4>
                             <div class="row">
                                 <div class="col-xs-12">
                                     <div class="info-row">
                                         <span class="info-label">HK Thường trú</span>
                                         <span class="info-value">{{$sinhvien_chitiet->thon_to}} - {{$sinhvien_chitiet->xa_phuong}} - {{$sinhvien_chitiet->quan_huyen}} - {{$sinhvien_chitiet->tinh_thanh}}</span>
                                     </div>
                                     <div class="info-row">
                                         <span class="info-label">Địa chỉ liên lạc</span>
                                         <span class="info-value">{{$sinhvien_chitiet->dia_chi_lien_lac}}</span>
                                     </div>
                                 </div>
                             </div>
                        </div>

                        <!-- FAMILY TAB -->
                        <div role="tabpanel" class="tab-pane fade" id="family">
                            <div class="row">
                                <div class="col-md-6">
                                     <div class="panel panel-default border-0 shadow-sm">
                                         <div class="panel-heading bg-gradient-primary" style="background:#eaf1ff; color:var(--primary); font-weight:bold;">
                                             <i class="fa fa-male mr-1"></i> Thông tin Cha
                                         </div>
                                         <div class="panel-body">
                                            <div class="info-row"><span class="info-label">Họ tên</span><span class="info-value">{{$sinhvien_chitiet->hotencha}}</span></div>
                                            <div class="info-row"><span class="info-label">Năm sinh</span><span class="info-value">{{$sinhvien_chitiet->namsinhcha}}</span></div>
                                            <div class="info-row"><span class="info-label">Nghề nghiệp</span><span class="info-value">{{$sinhvien_chitiet->nghenghiep_cha}}</span></div>
                                            <div class="info-row"><span class="info-label">SĐT</span><span class="info-value">{{$sinhvien_chitiet->sdt_cha}}</span></div>
                                         </div>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                     <div class="panel panel-default border-0 shadow-sm">
                                         <div class="panel-heading" style="background:#eafff5; color:var(--success); font-weight:bold;">
                                             <i class="fa fa-female mr-1"></i> Thông tin Mẹ
                                         </div>
                                         <div class="panel-body">
                                            <div class="info-row"><span class="info-label">Họ tên</span><span class="info-value">{{$sinhvien_chitiet->hotenme}}</span></div>
                                            <div class="info-row"><span class="info-label">Năm sinh</span><span class="info-value">{{$sinhvien_chitiet->namsinhme}}</span></div>
                                            <div class="info-row"><span class="info-label">Nghề nghiệp</span><span class="info-value">{{$sinhvien_chitiet->nghenghiep_me}}</span></div>
                                            <div class="info-row"><span class="info-label">SĐT</span><span class="info-value">{{$sinhvien_chitiet->sdt_me}}</span></div>
                                         </div>
                                     </div>
                                </div>
                            </div>
                            <h5 class="mt-4 font-weight-bold">Anh chị em ruột</h5>
                            @if($sinhvien_chitiet->thanhphangiadinh != null)
                                <ul class="list-group">
                                @foreach($sinhvien_chitiet->thanhphangiadinh as $value)
                                    <li class="list-group-item">{{$value}}</li>
                                @endforeach
                                </ul>
                            @else
                                <p class="text-muted">Không có thông tin ghi nhận</p>
                            @endif
                        </div>

                        <!-- REWARD TAB -->
                        <div role="tabpanel" class="tab-pane fade" id="reward">
                             <h4 class="text-success"><i class="fa fa-trophy mr-1"></i> Khen thưởng</h4>
                             <table class="table table-bordered table-striped">
                                <thead>
                                    <tr><th>#</th><th>Nội dung</th><th>Số QĐ</th><th>Cấp</th><th>Thời gian</th><th>Kỳ</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($khenthuong as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="text-primary font-weight-bold">{{ $item->noidung }}</td>
                                            <td>{{ $item->soquyetdinh }}</td>
                                            <td>{{ $item->capkhenthuong }}</td>
                                            <td>{{ $item->thoigian }}</td>
                                            <td>{{ $item->hocky }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted">Chưa có dữ liệu</td></tr>
                                    @endforelse
                                </tbody>
                             </table>

                             <h4 class="text-danger mt-4"><i class="fa fa-gavel mr-1"></i> Kỷ luật</h4>
                             <table class="table table-bordered table-striped">
                                <thead>
                                    <tr><th>#</th><th>Nội dung</th><th>Hình thức</th><th>Số QĐ</th><th>Thời gian</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($kyluat as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->noidung }}</td>
                                            <td><span class="label label-danger">{{ $item->hinhthuckyluat }}</span></td>
                                            <td>{{ $item->soquyetdinh }}</td>
                                            <td>{{ $item->thoigian}}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted">Chưa có dữ liệu</td></tr>
                                    @endforelse
                                </tbody>
                             </table>
                        </div>

                        <!-- TRAINING TAB -->
                        <div role="tabpanel" class="tab-pane fade" id="training">
                             <div class="row">
                                <div class="col-md-5">
                                    <h4 class="text-info mt-0">Chi tiết các kỳ</h4>
                                    <table class="table table-hover">
                                        <thead><tr><th>Học kỳ</th><th>Điểm</th><th>Xếp loại</th></tr></thead>
                                        <tbody>
                                            @forelse($renluyen as $item)
                                                <tr>
                                                    <td>HK{{ $item->hocky }} / {{ $item->nambatdau }}-{{ $item->namketthuc }}</td>
                                                    <td class="font-weight-bold text-primary">{{ $item->diem }}</td>
                                                    <td><span class="label label-info">{{ $item->xeploai }}</span></td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="3">Chưa có dữ liệu</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-7">
                                     <h4 class="text-info mt-0">Biểu đồ</h4>
                                     <div style="height: 300px;">
                                         <canvas id="line-chart"></canvas>
                                     </div>
                                </div>
                             </div>
                        </div>

                        <!-- RESIDENCE TAB -->
                        <div role="tabpanel" class="tab-pane fade" id="residence">
                            <table class="table table-hover">
                                <thead><tr><th>Địa chỉ</th><th>Thời gian</th><th>Chủ hộ</th><th>Status</th></tr></thead>
                                <tbody>
                                    @forelse($tamtru as $item)
                                        <tr>
                                            <td>
                                                {{$item->sonha .", ".$item->thonto.", ".$item->xaphuong.", ".$item->quanhuyen.", ".$item->tinhthanh}}
                                            </td>
                                            <td>HK{{$item->hocky}} ({{$item->nambatdau}}-{{$item->namketthuc}})</td>
                                            <td>{{$item->tenchuho}}<br><small>{{$item->sdtchuho}}</small></td>
                                            <td>
                                                {!! $item->trangthai ? '<span class="label label-success">Hiện tại</span>' : '<span class="label label-default">Đã cũ</span>' !!}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center">Chưa có dữ liệu</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                         <!-- ACTIVITY TAB -->
                        <div role="tabpanel" class="tab-pane fade" id="activity">
                             <ul class="timeline">
                                @forelse($log_sinhvien as $item)
                                    <li>
                                        <div class="timeline-content">
                                            <h5 class="text-primary font-weight-bold mt-0">{{$item->module}}</h5>
                                            <p class="mb-0">{{$item->action}}</p>
                                            <small class="text-muted">{{$item->created_at}}</small>
                                        </div>
                                    </li>
                                @empty
                                    <li>Chưa có hoạt động nào</li>
                                @endforelse
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ACADEMIC TABS PANEL -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-graduation-cap"></i> Thông tin học tập</h3>
                </div>
                <div class="panel-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="active"><a href="#grades" data-toggle="tab" data-url="{{ url('/api/ctsv/sinhvien/diem') }}/{{$sinhvien->masv}}"><i class="fa fa-bar-chart"></i> Kết quả học tập</a></li>
                        <li><a href="#progress" data-toggle="tab" data-url="{{ url('/api/ctsv/sinhvien/tien-do') }}/{{$sinhvien->masv}}"><i class="fa fa-tasks"></i> Tiến độ học tập</a></li>
                        <li><a href="#tuition" data-toggle="tab" data-url="{{ url('/api/ctsv/sinhvien/hoc-phi') }}/{{$sinhvien->masv}}"><i class="fa fa-money"></i> Lịch sử học phí</a></li>
                        <li><a href="#certificates" data-toggle="tab" data-url="{{ url('/api/ctsv/sinhvien/chung-chi') }}/{{$sinhvien->masv}}"><i class="fa fa-certificate"></i> Chứng chỉ</a></li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content" style="margin-top: 15px;">
                        <div class="tab-pane active" id="grades">
                            <div class="loading-spinner text-center" style="padding: 40px;">
                                <i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
                                <p style="margin-top: 10px;">Đang tải dữ liệu...</p>
                            </div>
                            <div class="content" style="display: none;"></div>
                        </div>
                        <div class="tab-pane" id="progress">
                            <div class="loading-spinner text-center" style="padding: 40px;">
                                <i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
                                <p style="margin-top: 10px;">Đang tải dữ liệu...</p>
                            </div>
                            <div class="content" style="display: none;"></div>
                        </div>
                        <div class="tab-pane" id="tuition">
                            <div class="loading-spinner text-center" style="padding: 40px;">
                                <i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
                                <p style="margin-top: 10px;">Đang tải dữ liệu...</p>
                            </div>
                            <div class="content" style="display: none;"></div>
                        </div>
                        <div class="tab-pane" id="certificates">
                            <div class="loading-spinner text-center" style="padding: 40px;">
                                <i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
                                <p style="margin-top: 10px;">Đang tải dữ liệu...</p>
                            </div>
                            <div class="content" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <!-- Using the path captured from ad_master -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Chart.js/dist/Chart.min.js"></script>
    <script>
        $(document).ready(function(){
            // Chart setup
            var ctx = document.getElementById("line-chart");
            if(ctx) {
                var labels = {!! json_encode($renluyen_chart['label'] ?? []) !!};
                var data = {!! json_encode($renluyen_chart['value'] ?? []) !!};
                
                // Only create chart if we have data
                if(labels.length > 0 && data.length > 0) {
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: "Điểm Rèn Luyện",
                                data: data,
                                borderColor: "#4e73df",
                                backgroundColor: "rgba(78, 115, 223, 0.1)",
                                pointBackgroundColor: "#4e73df",
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                yAxes: [{
                                    ticks: { beginAtZero: true, max: 100 }
                                }]
                            }
                        }
                    });
                }
            }
        });
        
        // AJAX Calls for Extra Data
        // Only run if we are in view mode
        var masv = "{{$sinhvien->masv}}";
        
        // 1. GPA & Credits
    $.ajax({
        url: "{{ url('/api/sinhvien/gpa') }}/" + masv, 
        type: "GET",
        success: function(response){
            if(response.gpa){
                $('#gpa-placeholder').text(parseFloat(response.gpa).toFixed(2));
                $('#tinchi-placeholder').text(response.tinchi);
            } else {
                 $('#gpa-placeholder').text('N/A');
                 $('#tinchi-placeholder').text('N/A');
            }
        },
        error: function(){
            $('#gpa-placeholder').text('Error');
            $('#tinchi-placeholder').text('Error');
        }
    });

    // 2. Tuition
    $.ajax({
        url: "{{ url('/api/sinhvien/hocphi') }}/" + masv,
        type: "GET",
        success: function(response){
             if(response.status){
                $('#hocphi-placeholder').html('<span class="label ' + response.class + '">' + response.status + '</span>');
            } else {
                $('#hocphi-placeholder').text('N/A');
            }
        },
        error: function(){
             $('#hocphi-placeholder').text('Error');
        }
    });

     // 3. Advisor
    $.ajax({
        url: "{{ url('/api/sinhvien/gvcn') }}/" + masv,
        type: "GET",
        success: function(response){
             if(response.name){
                let html = '<strong>' + response.name + '</strong><br>';
                if(response.phone) html += '<i class="fa fa-phone"></i> ' + response.phone + '<br>';
                if(response.email) html += '<i class="fa fa-envelope"></i> ' + response.email;
                $('#gvcn-placeholder').html(html);
            } else {
                 $('#gvcn-placeholder').text('Chưa cập nhật');
            }
        },
        error: function(){
             $('#gvcn-placeholder').text('Error');
        }
});

// AJAX Loading for Academic Tabs
$(document).ready(function(){
    // Load first tab (grades) on page load
    loadAcademicTab('#grades');
    
    // Handle tab clicks
    $('a[data-toggle="tab"][data-url]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr("href");
        loadAcademicTab(target);
    });
    
    function loadAcademicTab(target) {
        var $tab = $(target);
        
        // Check if already loaded
        if($tab.data('loaded')) {
            return;
        }
        
        var url = $('a[href="' + target + '"]').data('url');
        
        if(!url) return;
        
        $.ajax({
            url: url,
            type: "GET",
            success: function(html) {
                $tab.find('.loading-spinner').hide();
                $tab.find('.content').html(html).show();
                $tab.data('loaded', true);
            },
            error: function(xhr) {
                $tab.find('.loading-spinner').hide();
                $tab.find('.content').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fa fa-exclamation-triangle"></i> ' +
                    'Không thể tải dữ liệu. Vui lòng thử lại sau.' +
                    '</div>'
                ).show();
            }
        });
    }
    
    // Make tuition status clickable to switch to tuition tab
    $('#hocphi-placeholder').parent().css('cursor', 'pointer').on('click', function(){
        $('a[href="#tuition"]').tab('show');
    });
});
    </script>
@endsection
