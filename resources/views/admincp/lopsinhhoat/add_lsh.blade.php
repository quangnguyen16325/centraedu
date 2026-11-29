@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thêm Giảng viên</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.themlopsh') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hodem">Tên lớp<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-lop" name="tenlop" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
        
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giangvien">Giảng viên<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="giangvien" class="giangvien select2_single form-control">
                          @foreach ($dsGv as $item)
                            <option value="{!! $item['id'] !!}">
                              {!! $item["chucdanh"] !!}. {!! $item["hodem"] !!} {!! $item["ten"] !!}
                            </option>
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Email<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="khoahoc">Khóa học<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="khoahoc" class="khoahoc select2_single form-control">
                          @foreach ($ds_khoahoc as $item)
                            <option value="{!! $item['id'] !!}">
                              {!! $item["khoahoc"] !!}
                            </option>
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="namhoc">Năm học<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="namhoc" class="namhoc select2_single form-control">
                          @foreach ($ds_namhoc as $item)
                            <option value="{!! $item['id'] !!}">
                              {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                            </option>
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Thêm</button>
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