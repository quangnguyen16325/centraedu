@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
    <div class="page-title">
        <div class="title_left">
            <h3>Quản lý Nhân sự</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel" style="border-radius: 0.75rem; box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);">
                <div class="x_title">
                    <h2><i class="fa fa-user-plus"></i> Thêm Nhân sự mới</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    @include('admincp.blocks.error')
                    
                    <form id="add-teacher-form" class="form-horizontal form-label-left" action="{!! route('ad.themgiangvien') !!}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- ============================================================ --}}
                        {{-- SECTION 1: AUTH & IDENTITY (Top priority) --}}
                        {{-- ============================================================ --}}
                        <div class="row">
                            <div class="col-md-8 col-md-offset-2">
                                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 25px 30px; margin-bottom: 30px; color: #fff;">
                                    <h4 style="margin: 0 0 20px 0; font-weight: 600; font-size: 1.15rem;"><i class="fa fa-shield"></i> &nbsp; Thông tin đăng nhập & Chứng thực</h4>
                                    
                                    <div class="form-group row" style="margin-bottom: 15px;">
                                        <label class="col-md-3" style="padding-top:7px; font-weight:500; color: rgba(255,255,255,0.9);">Email <span style="color:#ffd54f;">*</span></label>
                                        <div class="col-md-9">
                                            <input type="email" name="email" required class="form-control" style="border-radius: 6px;" placeholder="example@vku.udn.vn">
                                        </div>
                                    </div>

                                    <div class="form-group row" style="margin-bottom: 15px;">
                                        <label class="col-md-3" style="padding-top:7px; font-weight:500; color: rgba(255,255,255,0.9);">Username <span style="color:#ffd54f;">*</span></label>
                                        <div class="col-md-9">
                                            <input type="text" name="username" required class="form-control" style="border-radius: 6px;" placeholder="Tên đăng nhập">
                                        </div>
                                    </div>

                                    <div class="form-group row" style="margin-bottom: 0;">
                                        <label class="col-md-3" style="padding-top:7px; font-weight:500; color: rgba(255,255,255,0.9);">Mật khẩu</label>
                                        <div class="col-md-9">
                                            <input type="password" name="password" class="form-control" style="border-radius: 6px;" placeholder="Để trống nếu dùng Google Auth">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ============================================================ --}}
                        {{-- SECTION 2: PERSONAL + WORK INFO --}}
                        {{-- ============================================================ --}}
                        <div class="row">
                            <!-- Left: Personal Info -->
                            <div class="col-md-6" style="border-right: 1px solid #eee;">
                                <h4 class="gv-section-title"><i class="fa fa-info-circle"></i> Thông tin cá nhân</h4>
                                
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label" for="hodem">Họ đệm <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="hodem" required class="form-control" style="border-radius:4px;">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label" for="ten">Tên <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="ten" required class="form-control" style="border-radius:4px;">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Ngày sinh</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="date" name="ngaysinh" class="form-control" style="border-radius:4px;">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">SĐT cá nhân <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="phone" required class="form-control" style="border-radius:4px;">
                                    </div>
                                </div>

                                <!-- Avatar -->
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Ảnh đại diện</label>
                                    <div class="col-md-9 col-sm-9">
                                        <div style="display:flex; align-items:center; gap:15px;">
                                            <div id="avatarCircle" style="width:60px; height:60px; border-radius:50%; background:#f0f0f0; display:flex; align-items:center; justify-content:center; overflow:hidden; border:2px solid #ddd; flex-shrink:0;">
                                                <img id="imagePreview" src="" style="width:100%; height:100%; object-fit:cover; display:none;">
                                                <i id="avatarPlaceholder" class="fa fa-user" style="font-size:28px; color:#bbb;"></i>
                                            </div>
                                            <label for="avatar_upload" class="btn btn-default btn-sm" style="margin:0; cursor:pointer; border-radius:4px;"><i class="fa fa-camera"></i> Chọn ảnh</label>
                                            <input type="file" id="avatar_upload" name="avatar_file" accept=".png,.jpg,.jpeg" style="display:none;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Work Info -->
                            <div class="col-md-6">
                                <h4 class="gv-section-title"><i class="fa fa-briefcase"></i> Thông tin công tác</h4>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Là Giảng viên?</label>
                                    <div class="col-md-9 col-sm-9" style="padding-top:6px;">
                                        <label style="font-weight:normal; cursor:pointer;">
                                            <input type="hidden" name="isGv" value="0">
                                            <input type="checkbox" name="isGv" value="1" checked id="isGvCheckbox" style="transform:scale(1.3); margin-right:5px;">
                                            <span id="isGvLabel" style="color:#27ae60; font-weight:600;">Giảng viên</span>
                                        </label>
                                        <small class="text-muted" style="display:block; margin-top:4px;">Bỏ chọn nếu là cán bộ / nhân viên</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">GV Thỉnh giảng?</label>
                                    <div class="col-md-9 col-sm-9" style="padding-top:6px;">
                                        <label style="font-weight:normal; cursor:pointer;">
                                            <input type="hidden" name="isThinhGiang" value="0">
                                            <input type="checkbox" name="isThinhGiang" value="1" style="transform:scale(1.3); margin-right:5px;">
                                            <span style="color:#8e44ad; font-weight:600;">Thỉnh giảng</span>
                                        </label>
                                        <small class="text-muted" style="display:block; margin-top:4px;">Đánh dấu nếu là giảng viên thỉnh giảng (mặc định: GV chính thức)</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Đơn vị <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <select name="donviId" class="form-control select2_single" required style="border-radius:4px;">
                                            @foreach ($dsDv as $item)
                                                <option value="{!! $item->id !!}">{!! $item->tendonvi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Chức danh <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="chucdanh" required class="form-control" style="border-radius:4px;" placeholder="VD: Giảng viên, Trưởng phòng,...">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Phòng ban</label>
                                    <div class="col-md-9 col-sm-9">
                                        <select name="phongbanId" class="form-control select2_single" style="border-radius:4px;">
                                            <option value="">-- Chọn phòng ban --</option>
                                            @foreach ($dsDv as $item)
                                                <option value="{!! $item->id !!}">{!! $item->tendonvi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Đoàn thể</label>
                                    <div class="col-md-9 col-sm-9">
                                        <select name="doantheId" class="form-control select2_single" style="border-radius:4px;">
                                            <option value="">-- Chọn --</option>
                                            @foreach ($dsDv as $item)
                                                <option value="{!! $item->id !!}">{!! $item->tendonvi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 gv-label">Ngạch</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="ngach" class="form-control" style="border-radius:4px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ============================================================ --}}
                        {{-- SECTION 3: SHOW MORE (Less-used fields) --}}
                        {{-- ============================================================ --}}
                        <div style="margin: 20px 0;">
                            <a href="javascript:void(0)" onclick="toggleMore()" id="toggleMoreBtn" style="color:#667eea; font-weight:500; text-decoration:none;">
                                <i class="fa fa-chevron-down" id="toggleIcon"></i> Hiện thêm thông tin (Liên hệ, Chức trách, Nghiên cứu)
                            </a>
                        </div>

                        <div id="moreFields" style="display:none; border-top:1px solid #eee; padding-top:20px;">
                            <div class="row">
                                <!-- Left: Contact & Links -->
                                <div class="col-md-6" style="border-right: 1px solid #eee;">
                                    <h4 class="gv-section-title"><i class="fa fa-envelope"></i> Liên hệ & Liên kết</h4>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">ĐT cơ quan</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="text" name="phoneCq" class="form-control" style="border-radius:4px;">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Website</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="url" name="website" class="form-control" style="border-radius:4px;" placeholder="https://example.com">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Google Scholar</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="url" name="scholar" class="form-control" style="border-radius:4px;">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Lý lịch (SCV)</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="text" name="scv" class="form-control" style="border-radius:4px;">
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: Positions & Research -->
                                <div class="col-md-6">
                                    <h4 class="gv-section-title"><i class="fa fa-tasks"></i> Chức trách & Nghiên cứu</h4>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Chức vụ CQ</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="text" name="chucChinhquyen" class="form-control" style="border-radius:4px;" placeholder="VD: Trưởng khoa, Phó phòng,...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Chức vụ ĐT</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="text" name="chucDoanthe" class="form-control" style="border-radius:4px;" placeholder="VD: Bí thư, Chủ tịch CĐ,...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 gv-label">Lĩnh vực NC</label>
                                        <div class="col-md-9 col-sm-9">
                                            <input type="text" name="fields" class="form-control" style="border-radius:4px;" placeholder="Cách nhau bằng dấu phẩy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ============================================================ --}}
                        {{-- SUBMIT --}}
                        {{-- ============================================================ --}}
                        <div style="border-top: 1px solid #eee; padding-top: 25px; margin-top: 15px;">
                            <div class="text-center">
                                <button type="submit" class="btn btn-success" style="padding: 10px 40px; font-weight:600; border-radius:6px; box-shadow: 0 2px 8px rgba(39,174,96,.3);"><i class="fa fa-save"></i> Lưu Nhân sự</button>
                                <a href="{!! route('ad.getgiangvien') !!}" class="btn btn-default" style="padding: 10px 40px; margin-left:10px; border-radius:6px;">Hủy</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<style>
    .gv-section-title { font-size: 1.1rem; font-weight: 600; border-bottom: 2px solid #eee; padding-bottom: 8px; margin-bottom: 20px; color: #2c3e50; }
    .gv-label { font-weight: 500; font-size: 0.95rem; }
</style>

<script>
    // Avatar preview
    $(document).ready(function() {
        $("#avatar_upload").change(function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').attr('src', e.target.result).show();
                    $('#avatarPlaceholder').hide();
                }
                reader.readAsDataURL(this.files[0]);
            }
        });

        // isGV toggle label
        $('#isGvCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('#isGvLabel').text('Giảng viên').css('color', '#27ae60');
            } else {
                $('#isGvLabel').text('Cán bộ / Nhân viên').css('color', '#e67e22');
            }
        });
    });

    // Show more toggle
    function toggleMore() {
        var el = document.getElementById('moreFields');
        var icon = document.getElementById('toggleIcon');
        var btn = document.getElementById('toggleMoreBtn');
        if (el.style.display === 'none') {
            el.style.display = 'block';
            icon.className = 'fa fa-chevron-up';
            btn.innerHTML = '<i class="fa fa-chevron-up" id="toggleIcon"></i> Ẩn bớt';
        } else {
            el.style.display = 'none';
            icon.className = 'fa fa-chevron-down';
            btn.innerHTML = '<i class="fa fa-chevron-down" id="toggleIcon"></i> Hiện thêm thông tin (Liên hệ, Chức trách, Nghiên cứu)';
        }
    }
</script>
@stop