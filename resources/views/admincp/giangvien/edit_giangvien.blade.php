@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
    <div class="page-title">
        <div class="title_left">
            <h3>Chỉnh sửa thông tin Nhân sự</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-8 col-sm-12 col-xs-12">
            <div class="x_panel rounded-lg shadow-sm">
                <div class="x_title">
                    <h2><i class="fa fa-edit mr-2"></i> Thông tin giảng viên: {!! $gv->hodem !!} {!! $gv->ten !!}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    @include('gv.blocks.error')
                    
                    <form id="edit-teacher-form" class="form-horizontal form-label-left" action="" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Personal Info -->
                            <div class="col-md-6 border-right">
                                <h4 class="section-title mb-4 text-primary"><i class="fa fa-info-circle mr-2"></i> Thông tin cơ bản</h4>
                                
                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="hodem">Họ đệm <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="hodem" required class="form-control rounded-sm" value="{!! old('hodem', $gv->hodem) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="ten">Tên <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="ten" required class="form-control rounded-sm" value="{!! old('ten', $gv->ten) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Ngày sinh</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="date" name="ngaysinh" class="form-control rounded-sm" value="{!! old('ngaysinh', $gv->ngaysinh ? date('Y-m-d', strtotime($gv->ngaysinh)) : '') !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Username <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="username" required class="form-control rounded-sm" value="{!! old('username', $gv->username) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Mật khẩu</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="password" name="password" class="form-control rounded-sm" placeholder="Để trống nếu không đổi">
                                    </div>
                                </div>
                            </div>

                            <!-- Work Info -->
                            <div class="col-md-6">
                                <h4 class="section-title mb-4 text-primary"><i class="fa fa-briefcase mr-2"></i> Thông tin công tác</h4>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Đơn vị <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <select name="donviId" class="form-control select2_single rounded-sm" required>
                                            @foreach ($dsDv as $item)
                                                <option value="{!! $item->id !!}" {!! $gv->donvi_id == $item->id ? 'selected' : '' !!}>{!! $item->tendonvi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Chức danh <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="chucdanh" required class="form-control rounded-sm" value="{!! old('chucdanh', $gv->chucdanh) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Ngạch</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="ngach" class="form-control rounded-sm" value="{!! old('ngach', $gv->ngach) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Phòng ban</label>
                                    <div class="col-md-9 col-sm-9">
                                        <select name="phongbanId" class="form-control select2_single rounded-sm">
                                            <option value="">Chọn phòng ban...</option>
                                            @foreach ($dsDv as $item)
                                                <option value="{!! $item->id !!}" {!! $gv->phongban_id == $item->id ? 'selected' : '' !!}>{!! $item->tendonvi !!}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Is GV?</label>
                                    <div class="col-md-9 col-sm-9 pt-2">
                                        <input type="hidden" name="isGv" value="0">
                                        <input type="checkbox" name="isGv" value="1" {!! $gv->is_gv ? 'checked' : '' !!} class="js-switch">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">GV Thỉnh giảng?</label>
                                    <div class="col-md-9 col-sm-9 pt-2">
                                        <input type="hidden" name="isThinhGiang" value="0">
                                        <input type="checkbox" name="isThinhGiang" value="1" {!! ($gv->is_thinh_giang ?? 0) ? 'checked' : '' !!} class="js-switch">
                                        <small class="text-muted" style="margin-left:8px;">Mặc định: GV chính thức</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <!-- Contact & Links -->
                            <div class="col-md-6 border-right">
                                <h4 class="section-title mb-4 text-primary"><i class="fa fa-envelope mr-2"></i> Liên hệ & Liên kết</h4>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Số điện thoại <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="phone" required class="form-control rounded-sm" value="{!! old('phone', $gv->phone) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Điện thoại CQ</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="phoneCq" class="form-control rounded-sm" value="{!! old('phone_cq', $gv->phone_cq) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Email <span class="text-danger">*</span></label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="email" name="email" required class="form-control rounded-sm" value="{!! old('email', $gv->email) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Website</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="url" name="website" class="form-control rounded-sm" placeholder="https://example.com" value="{!! old('website', $gv->website) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Google Scholar</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="url" name="scholar" class="form-control rounded-sm" value="{!! old('scholar', $gv->scholar) !!}">
                                    </div>
                                </div>
                            </div>

                            <!-- Positions & Fields -->
                            <div class="col-md-6">
                                <h4 class="section-title mb-4 text-primary"><i class="fa fa-tasks mr-2"></i> Chức trách & Nghiên cứu</h4>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Chức vụ Chính quyền</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="chucChinhquyen" class="form-control rounded-sm" value="{!! old('chuc_chinhquyen', $gv->chuc_chinhquyen) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Chức vụ Đoàn thể</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="chucDoanthe" class="form-control rounded-sm" value="{!! old('chuc_doanthe', $gv->chuc_doanthe) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Lĩnh vực NC</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="fields" class="form-control rounded-sm" placeholder="Cách nhau bằng dấu phẩy" value="{!! old('fields', $gv->fields) !!}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align">Lý lịch (SCV)</label>
                                    <div class="col-md-9 col-sm-9">
                                        <input type="text" name="scv" class="form-control rounded-sm" value="{!! old('scv', $gv->scv) !!}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ln_solid my-5"></div>
                        
                        <div class="form-group">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-success px-5 py-2 shadow-sm font-weight-bold"><i class="fa fa-save mr-2"></i> Cập nhật thông tin</button>
                                <a href="{!! route('ad.getgiangvien') !!}" class="btn btn-outline-secondary px-5 py-2">Quay lại</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Avatar Sidebar -->
        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="x_panel rounded-lg shadow-sm">
                <div class="x_title">
                    <h2><i class="fa fa-camera mr-2"></i> Ảnh đại diện</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content text-center">
                    <div id="avatar-preview-container" class="mb-4">
                        <div class="avatar-wrapper rounded-circle mx-auto shadow-sm" style="width: 200px; height: 200px; overflow: hidden; border: 4px solid #1abc9c;">
                            <img id="current-avatar" src="{{ \App\Helpers\AvatarHelper::getGvAvatar($gv) }}" 
                                 onerror="this.src='{!! url('images/user.png') !!}'"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <p class="text-muted mt-3">Ảnh đại diện hiện tại</p>
                    </div>

                    <div class="avatar-upload-zone p-4 border rounded bg-light">
                        <label class="btn btn-primary btn-block mb-0" for="inputImage">
                            <input type="file" class="sr-only" id="inputImage" name="file" accept="image/*">
                            <i class="fa fa-upload mr-2"></i> Chọn ảnh mới
                        </label>
                        <small class="text-muted d-block mt-2">Đinh dạng: JPG, PNG. Kích thước tối ưu: 400x400</small>
                    </div>

                    <div id="crop-area" style="display:none;" class="mt-4 animate__animated animate__fadeIn">
                        <div class="img-container mb-3" style="max-height: 300px; background: #eee;">
                            <img id="image-to-crop" src="" style="max-width: 100%;">
                        </div>
                        <div class="btn-group w-100">
                            <button type="button" class="btn btn-success" id="btn-crop-save">
                                <i class="fa fa-crop mr-2"></i> Cắt & Lưu
                            </button>
                            <button type="button" class="btn btn-default" id="btn-crop-cancel">Hủy</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Notification -->
<div class="modal fade" id="avatar-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Thông báo</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <p id="avatar-modal-message"></p>
                <button type="button" class="btn btn-primary" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">


<style>
    .rounded-lg { border-radius: 0.75rem !important; }
    .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important; }
    .section-title { font-size: 1.1rem; font-weight: 600; border-bottom: 2px solid #eee; padding-bottom: 8px; }
    .label-align { font-weight: 500; font-size: 0.95rem; }
</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        var $image = $('#image-to-crop');
        var $inputImage = $('#inputImage');
        var cropper;

        function startCropper(url) {
            $image.attr('src', url);
            $('#crop-area').show();
            $('#avatar-preview-container').hide();
            
            if (cropper) {
                cropper.destroy();
            }

            setTimeout(function() {
                cropper = new Cropper($image[0], {
                    aspectRatio: 1,
                    viewMode: 1,
                    background: false
                });
            }, 100);
        }

        $inputImage.change(function (e) {
            var files = e.target.files;
            if (files && files.length > 0) {
                var file = files[0];
                var reader = new FileReader();
                reader.onload = function (e) {
                    startCropper(reader.result);
                };
                reader.readAsDataURL(file);
                $inputImage.val('');
            }
        });

        $('#btn-crop-cancel').click(function() {
            $('#crop-area').hide();
            $('#avatar-preview-container').show();
            if (cropper) cropper.destroy();
        });

        $('#btn-crop-save').click(function () {
            if (!cropper) return;

            var canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 400,
            });

            canvas.toBlob(function (blob) {
                var reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = function() {
                    var base64data = reader.result;
                    
                    $('#btn-crop-save').attr('disabled', 'disabled').html('<i class="fa fa-spinner fa-spin"></i>...');

                    $.ajax({
                        url: "/admincp/giangvien/avatar/upload",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: "{{ $gv->id }}",
                            image: base64data
                        },
                        success: function (data) {
                            $('#btn-crop-save').removeAttr('disabled').html('<i class="fa fa-crop mr-2"></i> Cắt & Lưu');
                            $('#crop-area').hide();
                            $('#avatar-preview-container').show();
                            $('#current-avatar').attr('src', data.url + '?t=' + new Date().getTime());
                            $('#avatar-modal-message').text(data.message);
                            $('#avatar-modal').modal('show');
                        },
                        error: function(xhr) {
                            $('#btn-crop-save').removeAttr('disabled').html('<i class="fa fa-crop mr-2"></i> Cắt & Lưu');
                            alert('Lỗi: ' + (xhr.responseJSON ? xhr.responseJSON.message : 'Kkhông thể lưu ảnh'));
                        }
                    });
                }
            }, 'image/png');
        });
    });
</script>
@stop