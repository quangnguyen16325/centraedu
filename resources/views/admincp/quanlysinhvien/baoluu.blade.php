@extends('admincp.ad_master')
@section('content')

    <!-- page content -->
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Bảo lưu sinh viên</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <p>Nhập mã sinh viên cần bảo lưu</p>
                <input id="search" name="search" class="form-control" type="text" placeholder="Tìm theo mã sinh viên">
                <br>
                <div class="ds_sv">
            
                </div>
                <div class="selected" style="display: none">
                    <p>Mã sinh viên đã chọn: <b id="masv_selected"></b></p>
                    <button class="btn btn-dark" onclick="eventClickSelected()">Tiến hành bảo lưu</button class="btn btn-primare">
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-sm-12 col-xs-12 confirm">
        <div class="x_panel">
            <div class="x_title">
                <h2>Xác nhận bảo lưu</h2>
                <div class="clearfix"></div>
            </div>
            <input type="text" id="id" name="id" style="display: none">
            <div class="x_content">
                <div class="col-md-10 col-sm-10 col-xs-10 info"></div>
            </div>
        </div>
    </div>

    <!-- modal xác nhận bảo lưu -->
    <!-- thêm vào event button: data-toggle="modal" data-target="#myModal" -->
    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Xác nhận bảo lưu</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- <div class="modal-body">
                    
                </div> -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Hủy</button>
                    <a id="confirm" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Bảo lưu">Xác nhận</a>
                </div>
            </div>
        </div>
    </div>

<!-- search ajax -->
<script type="text/javascript">
    $('#search').on('keyup',function () {
        $value = $(this).val();
        $.ajax({
            type : 'get',
            url  : '{{ URL::to('admincp/quan-ly-sinh-vien/bao-luu/search') }}',
            data : {'search':$value},
            success:function (data) {
                $('.ds_sv').html(data);
            }
        })
    })
</script>

<script type="text/javascript">
    $(".confirm").css("display", "none");
    function baoluu(id, masv){
        $('#search').val('');
        $('.ds_sv').html('');
        $(".confirm").css("display", "block");
        $(".selected").css("display", "block");
        $('#id').val(id);
        $('#masv_selected').html(masv);
    }
</script>

<!-- ajax select thông tin sinh viên -->
<script type="text/javascript">
    function eventClickSelected(){
        $(".selected").css("display", "none");
        $value = $('#id').val();
        $.ajax({
            type : 'get',
            url  : '{{ URL::to('admincp/quan-ly-sinh-vien/bao-luu/selected') }}',
            data : {'id':$value},
            success:function (data) {
                $('.info').html(data);
            }
        })
    }
    // $('#id').on('input',function () {
        
    // })
</script>

<!-- validate input ngày bắt đầu/kết thúc -->
<script>
    // thông báo khi submit thành công
    var msg   = '{{Session::get('mess')}}';
    var error = '{{Session::get('error')}}';
    var exist = '{{Session::has('mess')}}';
    if(exist){
        alertify.success('<h4>'+ msg +'</h4>');
    } else if (error) {
        alertify.error('<h4>'+ error +'</h4>');
    }

    function validateForm(event) {
        var batdau  = document.getElementById("batdau").value;
        var ketthuc = document.getElementById("ketthuc").value;

        if(batdau == ""){
            $('.message-batdau').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập ngày bắt đầu!</p>');
            var mess = '<h4>Vui lòng nhập ngày bắt đầu!</h4>';
            alertify.error(mess);
            return false;
        }
        else if(ketthuc == "") {
            $('.message-batdau').html('');
            $('.message-ketthuc').html('<p class="text-danger mt-3" style="margin: 4px 12px">Vui lòng nhập ngày kết thúc!</p>');
            var mess = '<h4>Vui lòng nhập ngày kết thúc!</h4>';
            alertify.error(mess);
            return false;
        }
        else {
            var msg   = '{{Session::get('mess')}}';
            var exist = '{{Session::has('mess')}}';
            // $('#baoluuForm').submit();
            // return true;
            
            $('#myModal').modal('show');
        }
    }

    $('#confirm').on('click', function(){
        $('#baoluuForm').submit();
    });
</script>

<!-- /page content -->
@stop