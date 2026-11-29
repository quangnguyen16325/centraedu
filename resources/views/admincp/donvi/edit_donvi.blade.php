@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa Giảng viên</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên đơn vị<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-don-vi" name="tendonvi" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('tendonvi',isset($dv) ? $dv['tendonvi'] : null) !!}" />
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Email<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('email',isset($dv) ? $dv['email'] : null) !!}">
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label for="sdt" class="control-label col-md-3 col-sm-3 col-xs-12">Số điện thoại<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="sdt" name="sdt" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('sdt',isset($dv) ? $dv['sdt'] : null) !!}">
                    </div>
                </div>

                <!-- end editor -->

                <div class="form-group">
                    <label for="thinhgiang" class="control-label col-md-3 col-sm-3 col-xs-12">Đơn vị thỉnh giảng</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        @if($dv['is_tg']==1)
                            <input type="checkbox" id="thinhgiang" name="thinhgiang" class="flat" checked="checked">
                        @else
                            <input type="checkbox" id="thinhgiang" name="thinhgiang" class="flat" >
                        @endif
                        
                    </div>
                </div>

                <!-- end editor -->

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Thay đổi</button>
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