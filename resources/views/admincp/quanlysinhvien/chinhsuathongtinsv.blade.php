@extends('admincp.ad_master')
@section('content')

<div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Chỉnh sửa thông tin của sinh viên: <b>{!! $info->hodem !!} {!! $info->ten !!}</b></h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form action="{!! URL::route('ad.postChinhSuaThongTinSV', $info->id) !!}"  id="editForm" method="POST" role="form" >
                    {{ csrf_field() }}
                    <div class="form-group row">
                        <label for="masv" class="col-sm-2 col-form-label">Mã sinh viên <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="masv" name="masv" value="{!! $info->masv !!}" placeholder="Mã sinh viên">
                            <div class="message-masv"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="hodem" class="col-sm-2 col-form-label">Họ đệm <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="hodem" name="hodem" value="{!! $info->hodem !!}" placeholder="Họ đệm">
                            <div class="message-hodem"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ten" class="col-sm-2 col-form-label">Tên <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="ten" name="ten" value="{!! $info->ten !!}" placeholder="Tên">
                            <div class="message-ten"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nganh_id" class="col-sm-2 col-form-label">Ngành <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <select class="form-control" id="nganh_id" name="nganh_id">
                                @foreach($nganh as $item)
                                    <option value="{!! $item->id !!}" <?php if($info->nganh_id == $item->id){ echo 'selected'; } ?>>{!! $item->tennganh !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="lopsh_id" class="col-sm-2 col-form-label">Lớp sinh hoạt <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <select class="form-control" id="lopsh_id" name="lopsh_id">
                                @foreach($lopsh as $item)
                                    <option value="{!! $item->id !!}" <?php if($info->lopsh_id == $item->id){ echo 'selected'; } ?>>{!! $item->tenlop !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="khoahoc_id" class="col-sm-2 col-form-label">Khóc học <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <select class="form-control" id="khoahoc_id" name="khoahoc_id">
                                @foreach($khoahoc as $item)
                                    <option value="{!! $item->id !!}" <?php if($info->khoahoc_id == $item->id){ echo 'selected'; } ?>>{!! $item->khoahoc !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email" class="col-sm-2 col-form-label">E-mail <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control" id="email" name="email" value="{!! $info->email !!}" placeholder="E-mail">
                            <div class="message-email"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="cmnd" class="col-sm-2 col-form-label">Số CMND/Thẻ căn cước <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" id="cmnd" name="cmnd" value="{!! $info->cmnd !!}" placeholder="Số CMND">
                            <div class="message-cmnd"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sodt" class="col-sm-2 col-form-label">Số điện thoại <i style="color: red; font-size: 18px">*</i></label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" id="sodt" name="sodt" value="{!! $info->sodt !!}" placeholder="Số điện thoại">
                            <div class="message-sodt"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ngaysinh" class="col-sm-2 col-form-label">Ngày sinh</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" value="{!! $info->ngaysinh !!}" placeholder="Ngày sinh">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="gioitinh" class="col-sm-2 col-form-label">Giới tính</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="gioitinh" name="gioitinh">
                                <option value="0" <?php if($info->gioitinh == 0){ echo 'selected'; } ?>>Nam</option>
                                <option value="1" <?php if($info->gioitinh == 1){ echo 'selected'; } ?>>Nữ</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="dantoc" class="col-sm-2 col-form-label">Dân tộc</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="dantoc_id" name="dantoc_id">
                                @foreach($dantoc as $item)
                                    <option value="{!! $item->id !!}" <?php if($info->dantoc_id == $item->id){ echo 'selected'; } ?>>{!! $item->dantoc !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tongiao" class="col-sm-2 col-form-label">Tôn giáo</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="tongiao_id" name="tongiao_id">
                                @foreach($tongiao as $item)
                                    <option value="{!! $item->id !!}" <?php if($info->tongiao_id == $item->id){ echo 'selected'; } ?>>{!! $item->tongiao !!}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="truongTHPT" class="col-sm-2 col-form-label">Trường THPT</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="truongTHPT" name="truongTHPT" value="{!! $info->truongTHPT !!}" placeholder="Trường THPT">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="hotenbo" class="col-sm-2 col-form-label">Họ tên bố</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="hotenbo" name="hotenbo" value="{!! $info->hotenbo !!}" placeholder="Họ tên bố">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="hotenme" class="col-sm-2 col-form-label">Họ tên mẹ</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="hotenme" name="hotenme" value="{!! $info->hotenme !!}" placeholder="Họ tên mẹ">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sodt_lh" class="col-sm-2 col-form-label">Số điện thoại liên hệ</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="sodt_lh" name="sodt_lh" value="{!! $info->sodt_lh !!}" placeholder="Số điện thoại liên hệ">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="diachi_lh" class="col-sm-2 col-form-label">Địa chỉ liên hệ</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="diachi_lh" name="diachi_lh" value="{!! $info->diachi_lh !!}" placeholder="Địa chỉ liên hệ">
                        </div>
                    </div><br>
                    <div class="form-group row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <button type="button" onclick = "return validateForm(event)" class="btn btn-primary">Lưu thay đổi</button>
                            <a href="{!! URL::route('ad.getDanhSachSV',$info->lopsh_id) !!}" type="submit" class="btn btn-danger">Hủy</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- sửa đổi thành công, xác nhận ở lại trang hay không -->

<script type = "text/javascript">
    var msg   = '{{Session::get('mess')}}';
    var exist = '{{Session::has('mess')}}';
    if(exist){
        alertify.success('<h4>'+ msg +'</h4>');
    }

    function validateForm(event) {
        var masv  = document.getElementById("masv").value;
        var hodem = document.getElementById("hodem").value;
        var ten   = document.getElementById("ten").value;
        var email = document.getElementById("email").value;
        var cmnd  = document.getElementById("cmnd").value;
        var sodt  = document.getElementById("sodt").value;

        if(masv == ""){
            $('.message-masv').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập mã sinh viên!</p>');
            var mess = '<h4>Vui lòng nhập mã sinh viên!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(hodem == "") {
            $('.message-masv').html('');
            $('.message-hodem').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập họ đệm!</p>');
            var mess = '<h4>Vui lòng nhập họ đệm!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(ten == "") {
            $('.message-hodem').html('');
            $('.message-ten').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập tên!</p>');
            var mess = '<h4>Vui lòng nhập tên!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(email == "") {
            $('.message-ten').html('');
            $('.message-email').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập e-mail!</p>');
            var mess = '<h4>Vui lòng nhập e-mail!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(cmnd == "") {
            $('.message-email').html('');
            $('.message-cmnd').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập số cmnd/số thẻ căn cước!</p>');
            var mess = '<h4>Vui lòng nhập số cmnd/số thẻ căn cước!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(sodt == "") {
            $('.message-cmnd').html('');
            $('.message-sodt').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập số điện thoại!</p>');
            var mess = '<h4>Vui lòng nhập số điện thoại!</h4>';
            alertify.error(mess);
            return false;
        }
        else {
            var msg   = '{{Session::get('mess')}}';
            var exist = '{{Session::has('mess')}}';
            // var mess1  = '<div class="text-center">'+
            //                 '<h3>Lưu sửa đổi thành công!</h3>'+
            //                 '<h4>Bạn có muốn quay lại danh sách lớp không?</h4>'+
            //             '</div><br>';
            // var mess2  = '<h3>Lưu sửa đổi thành công!</h3>';
            // alertify.set({ labels: { ok: "Có", cancel: "Không" } });
            // alertify.confirm( mess1, function (e) {
            //     if (e) {
            //         alertify.success("You've clicked OK");
            //         $('#editForm').submit();
            //     } else {
            //         return false;
            //         alertify.error("You've clicked Cancel");
            //     }
            // });
            $('#editForm').submit();
            return true;
        }
    }
</script>

@stop