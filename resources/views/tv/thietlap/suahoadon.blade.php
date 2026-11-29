@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thiết lập hóa đơn</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.postSuaHoaDon') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Mẫu số
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="mauso" value="{{$hoadon->mauso}}" name="mauso" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Kí hiệu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" value="{{$hoadon->kihieu}}" name="kihieu" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                 <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Số hóa đơn 
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" value="{{$hoadon->sohoadon}}" name="sohoadon" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                 @foreach ($nganh as $item)
                -------------{{$item->tennganh}}----------
                 <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giá tín chỉ học mới
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="hidden" name="idnganh[]" value="{{$item->id}}">
                        <input type="text" id="hocphan" value="{{$item->dongia_hocmoi}}" name="dongia_hocmoi[]" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                 <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Giá tín chỉ học lại 
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="hocphan" value="{{$item->dongia_hoclai}}" name="dongia_hoclai[]" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                @endforeach
               

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Thiết lập</button>
                        <button class="btn btn-primary" type="reset">Nhập lại</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop