@extends('admincp.ad_master')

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

        /* --- UTILITY CLASSES --- */
        .d-flex { display: -webkit-box; display: -ms-flexbox; display: flex; }
        .align-items-center { -webkit-box-align: center; -ms-flex-align: center; align-items: center; }
        .justify-content-between { -webkit-box-pack: justify; -ms-flex-pack: justify; justify-content: space-between; }
        .mr-2 { margin-right: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .p-4 { padding: 1.5rem; }
        .text-primary { color: var(--primary) !important; }
        .text-muted { color: #858796 !important; }
        .font-weight-bold { font-weight: 700 !important; }

        /* --- COMPONENTS --- */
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

        /* Profile Header */
        .profile-cover {
            height: 180px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-radius: var(--radius) var(--radius) 0 0;
            position: relative;
        }
        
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

        .profile-content-row {
            margin-top: 50px;
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: 700;
            color: #2e384d;
            margin-top: 50px;
            margin-bottom: 5px;
        }

        /* Form Controls */
        label {
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-control {
            display: block;
            width: 100%;
            height: calc(1.5em + 0.75rem + 2px);
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #6e707e;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
        
        .form-control:focus {
            color: #6e707e;
            background-color: #fff;
            border-color: #bac8f3;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,.25);
        }

        .is-invalid {
            border-color: var(--danger);
        }

        .invalid-feedback {
            width: 100%;
            margin-top: 0.25rem;
            font-size: 80%;
            color: var(--danger);
        }

        .btn-primary {
            color: #fff;
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        /* Checkbox styling */
        .form-check-label {
             color: var(--dark);
             margin-left: 0.5rem;
        }

         /* Responsive */
        @media (max-width: 767px) {
            .profile-avatar-wrapper { bottom: -30px; left: 50%; transform: translateX(-50%); }
            .profile-content-row { margin-top: 60px; text-align: center; }
            .profile-name { margin-top: 0; }
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            
             @if (session('error'))
                <div class="alert alert-danger shadow-sm border-0" role="alert">
                    <i class="fa fa-exclamation-circle mr-2"></i> {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success shadow-sm border-0" role="alert">
                    <i class="fa fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm border-0">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{route('ad.suasinhvien.canhan.store', ['masv' => $sinhvien->masv])}}" enctype="multipart/form-data">
                {{@csrf_field()}}
                
                <!-- HEADER CARD -->
                <div class="card mb-4" style="overflow: visible;">
                    <div class="profile-cover">
                        <div class="profile-avatar-wrapper">
                             <img src="{{ $sinhvien->anhthe ?? $sinhvien_static->anhthe ?? 'https://iptc.org/wp-content/uploads/2018/05/avatar-anonymous-300x300.png' }}" class="profile-avatar" alt="Avatar">
                             <div style="margin-top: 10px; background: rgba(255,255,255,0.9); padding: 5px; border-radius: 4px; border: 1px solid #ddd; text-align: center;">
                                <label for="anhthe_input" style="cursor: pointer; margin-bottom: 0; font-size: 12px;">
                                    <i class="fa fa-camera"></i> Đổi ảnh
                                </label>
                                <input type="file" id="anhthe_input" name="anhthe" style="display: none;" accept="image/*" onchange="previewImage(this)">
                             </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                         <div class="row">
                            <div class="col-sm-8 col-sm-offset-3 col-md-9 col-md-offset-3" style="padding-left: 30px;">
                                 <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h1 class="profile-name">{{$sinhvien->hodem . " " . $sinhvien->ten}} ({{$sinhvien->masv}})</h1>
                                        <p class="text-muted"><i class="fa fa-university mr-2"></i>Chỉnh sửa hồ sơ sinh viên</p>
                                    </div>
                                    <div class="hidden-xs">
                                         <button type="submit" class="btn btn-primary"><i class="fa fa-save mr-2"></i> Lưu thay đổi</button>
                                         <a href="{{route('ad.chitietsv', ['masv' => $sinhvien->masv])}}" class="btn btn-default"><i class="fa fa-arrow-left mr-2"></i> Quay lại</a>
                                    </div>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- LEFT COLUMN -->
                    <div class="col-md-4">
                         <!-- Contact Info -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fa fa-address-book mr-2"></i> Thông tin liên hệ
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Email khác</label>
                                    <input type="email" class="form-control {{ $errors->has('data.chitiet.lienlac.email_khac') ? 'is-invalid' : '' }}" name="data[chitiet][lienlac][email_khac]" value="{{old('data.chitiet.lienlac.email_khac', $sinhvien->email_khac)}}">
                                </div>
                                <div class="form-group">
                                    <label>Điện thoại</label>
                                    <input type="text" class="form-control" name="data[chitiet][lienlac][dienthoai]" value="{{old('data.chitiet.lienlac.dienthoai', $sinhvien->dienthoai)}}">
                                </div>
                                <div class="form-group">
                                    <label>Zalo</label>
                                    <input type="text" class="form-control" name="data[chitiet][lienlac][zalo]" value="{{old('data.chitiet.lienlac.zalo', $sinhvien->zalo)}}">
                                </div>
                                <div class="form-group">
                                    <label>Facebook (Link)</label>
                                    <input type="text" class="form-control" name="data[chitiet][lienlac][facebook]" value="{{old('data.chitiet.lienlac.facebook', $sinhvien->facebook)}}">
                                </div>
                                <div class="form-group">
                                    <label>Điện thoại gia đình</label>
                                    <input type="text" class="form-control" name="data[chitiet][lienlac][dienthoaigiadinh]" value="{{old('data.chitiet.lienlac.dienthoaigiadinh', $sinhvien->dienthoaigiadinh)}}">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- RIGHT COLUMN -->
                    <div class="col-md-8">
                        <!-- Personal Info -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fa fa-user mr-2"></i> Thông tin cơ bản & Định danh
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Họ đệm <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="data[sinhvien][hodem]" value="{{old('data.sinhvien.hodem', $sinhvien->hodem)}}" required>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Tên <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="data[sinhvien][ten]" value="{{old('data.sinhvien.ten', $sinhvien->ten)}}" required>
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Giới tính</label>
                                        <select class="form-control" name="data[sinhvien][gioitinh]">
                                            <option value="0" {{$sinhvien->gioitinh == 0 ? "selected" : ""}}>Nam</option>
                                            <option value="1" {{$sinhvien->gioitinh == 1 ? "selected" : ""}}>Nữ</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>Ngày sinh</label>
                                        <input type="date" class="form-control" name="data[sinhvien][ngaysinh]" value="{{old('data.sinhvien.ngaysinh', $sinhvien->ngaysinh)}}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Nơi sinh</label>
                                        <input type="text" class="form-control" name="data[chitiet][canhan][noisinh]" value="{{old('data.chitiet.canhan.noisinh', $sinhvien->noisinh)}}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Dân tộc</label>
                                        <input type="text" class="form-control" name="data[chitiet][canhan][dantoc]" value="{{old('data.chitiet.canhan.dantoc', $sinhvien->dantoc)}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>Tôn giáo</label>
                                        @php
                                            $religions = ['Không', 'Phật giáo', 'Công giáo', 'Tin lành', 'Hồi giáo', 'Cao Đài', 'Hòa Hảo'];
                                            $currentReligion = old('data.chitiet.canhan.tongiao', $sinhvien->tongiao);
                                            // Ensure current value is in the list to avoid data loss
                                            if ($currentReligion && !in_array($currentReligion, $religions)) {
                                                $religions[] = $currentReligion;
                                            }
                                        @endphp
                                        <select class="form-control" name="data[chitiet][canhan][tongiao]">
                                            <option value="">-- Chọn tôn giáo --</option>
                                            @foreach($religions as $religion)
                                                <option value="{{ $religion }}" {{ $currentReligion == $religion ? 'selected' : '' }}>{{ $religion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Đoàn thể</label>
                                        <select class="form-control" name="data[chitiet][canhan][doanthe]">
                                            <option value="0" {{$sinhvien->doanthe == 0 ? "selected" : ""}}>Không</option>
                                            <option value="1" {{$sinhvien->doanthe == 1 ? "selected" : ""}}>Đoàn viên</option>
                                            <option value="2" {{$sinhvien->doanthe == 2 ? "selected" : ""}}>Đảng viên</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Ngày kết nạp</label>
                                        <input type="date" class="form-control" name="data[chitiet][canhan][ngayketnap]" value="{{old('data.chitiet.canhan.ngayketnap', $sinhvien->ngayketnap)}}">
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>CMND/CCCD</label>
                                        <input type="text" class="form-control" name="data[chitiet][canhan][cmnd]" value="{{old('data.chitiet.canhan.cmnd', $sinhvien->cmnd)}}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Ngày cấp</label>
                                        <input type="date" class="form-control" name="data[chitiet][canhan][ngaycap]" value="{{old('data.chitiet.canhan.ngaycap', $sinhvien->ngaycap)}}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Nơi cấp</label>
                                        <input type="text" class="form-control" name="data[chitiet][canhan][noicap]" value="{{old('data.chitiet.canhan.noicap', $sinhvien->noicap)}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                         <!-- Address Info -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fa fa-map-marker mr-2"></i> Hộ khẩu & Địa chỉ
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Thôn / Tổ</label>
                                        <input type="text" class="form-control" name="data[chitiet][diachi][thon_to]" value="{{old('data.chitiet.diachi.thon_to', $sinhvien->thon_to)}}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Xã / Phường</label>
                                        <input type="text" class="form-control" name="data[chitiet][diachi][xa_phuong]" value="{{old('data.chitiet.diachi.xa_phuong', $sinhvien->xa_phuong)}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Quận / Huyện</label>
                                        <input type="text" class="form-control" name="data[chitiet][diachi][quan_huyen]" value="{{old('data.chitiet.diachi.quan_huyen', $sinhvien->quan_huyen)}}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Tỉnh / Thành phố</label>
                                        <input type="text" class="form-control" name="data[chitiet][diachi][tinh_thanh]" value="{{old('data.chitiet.diachi.tinh_thanh', $sinhvien->tinh_thanh)}}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Địa chỉ liên lạc hiện tại</label>
                                    <input type="text" class="form-control" name="data[chitiet][diachi][dia_chi_lien_lac]" value="{{old('data.chitiet.diachi.dia_chi_lien_lac', $sinhvien->dia_chi_lien_lac)}}">
                                </div>
                            </div>
                        </div>

                         <!-- Family Info -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fa fa-users mr-2"></i> Thông tin gia đình
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs nav-tabs-custom mb-3">
                                    <li class="active"><a data-toggle="tab" href="#father">Thông tin Cha</a></li>
                                    <li><a data-toggle="tab" href="#mother">Thông tin Mẹ</a></li>
                                    <li><a data-toggle="tab" href="#siblings">Anh chị em</a></li>
                                </ul>

                                <div class="tab-content">
                                    <div id="father" class="tab-pane fade in active">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Họ tên Cha</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][hotencha]" value="{{old('data.chitiet.giadinh.hotencha', $sinhvien->hotencha)}}">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Năm sinh</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][namsinhcha]" value="{{old('data.chitiet.giadinh.namsinhcha', $sinhvien->namsinhcha)}}">
                                            </div>
                                        </div>
                                         <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Nghề nghiệp</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][nghenghiep_cha]" value="{{old('data.chitiet.giadinh.nghenghiep_cha', $sinhvien->nghenghiep_cha)}}">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Số điện thoại</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][sdt_cha]" value="{{old('data.chitiet.giadinh.sdt_cha', $sinhvien->sdt_cha)}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="mother" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Họ tên Mẹ</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][hotenme]" value="{{old('data.chitiet.giadinh.hotenme', $sinhvien->hotenme)}}">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                 <label>Năm sinh</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][namsinhme]" value="{{old('data.chitiet.giadinh.namsinhme', $sinhvien->namsinhme)}}">
                                            </div>
                                        </div>
                                         <div class="row">
                                            <div class="col-md-6 form-group">
                                                <label>Nghề nghiệp</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][nghenghiep_me]" value="{{old('data.chitiet.giadinh.nghenghiep_me', $sinhvien->nghenghiep_me)}}">
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>Số điện thoại</label>
                                                <input type="text" class="form-control" name="data[chitiet][giadinh][sdt_me]" value="{{old('data.chitiet.giadinh.sdt_me', $sinhvien->sdt_me)}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div id="siblings" class="tab-pane fade">
                                        <div id="thanhphan-container">
                                            @if($sinhvien->thanhphangiadinh != null)
                                                @foreach($sinhvien->thanhphangiadinh as $item)
                                                    <div class="form-group d-flex mb-2">
                                                        <input type="text" class="form-control mr-2" value="{{$item}}" name="data[chitiet][giadinh][thanhphangiadinh][]">
                                                        <button class="btn btn-danger btn-sm" type="button" onclick="this.parentNode.remove()">Xoá</button>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <button type="button" class="btn btn-success btn-sm mt-2" id="btn_add_thanhphan">
                                            <i class="fa fa-plus"></i> Thêm thành viên
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('.profile-avatar').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $(document).ready(function() {
            $('#btn_add_thanhphan').click(function() {
                var html = `
                    <div class="form-group d-flex mb-2">
                        <input type="text" class="form-control mr-2" name="data[chitiet][giadinh][thanhphangiadinh][]" placeholder="Nhập tên thành viên...">
                        <button class="btn btn-danger btn-sm" type="button" onclick="this.parentNode.remove()">Xoá</button>
                    </div>
                `;
                $('#thanhphan-container').append(html);
            });
        });
    </script>
@endsection
