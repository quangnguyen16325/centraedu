@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa Lớp sinh hoạt</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tenlop">Tên lớp <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-lop" name="tenlop" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('tenlop',isset($lsh) ? $lsh->tenlop : null) !!}" />
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giangvien">Giảng viên<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="giangvien" class="giangvien select2_single form-control">
                          @foreach ($dsGv as $item)
                            @if($lsh->gv_id == $item['id'])
                                 <option value="{!! $item['id'] !!}" selected="selected">
                                {!! $item["chucdanh"] !!}. {!! $item["hodem"] !!} {!! $item["ten"] !!}
                            </option>
                            @else
                            <option value="{!! $item['id'] !!}">
                              {!! $item["chucdanh"] !!}. {!! $item["hodem"] !!} {!! $item["ten"] !!}
                            </option>
                            @endif
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">Email<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('email',isset($lsh) ? $lsh->email : null) !!}">
                    </div>
                </div>
                <!-- end editor -->
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="khoahoc">Khóa học<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="khoahoc" class="khoahoc select2_single form-control">
                          @foreach ($ds_khoahoc as $item)
                            @if($lsh->khoahoc_id == $item['id'])
                                <option value="{!! $item['id'] !!}" selected="selected">
                                    Khóa học {!! $item["khoahoc"] !!}
                                </option>
                            @else
                                <option value="{!! $item['id'] !!}">
                                    Khóa học {!! $item["khoahoc"] !!}
                                </option>
                            @endif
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
                            @if($lsh->namhoc == $item['id'])
                                <option value="{!! $item['id'] !!}" selected="selected">
                                    {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                                </option>
                            @else
                                <option value="{!! $item['id'] !!}">
                                    {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                                </option>
                            @endif
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->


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
<script type="text/javascript">
    $(document).ready(function () {
    $('select').first().focus();
});
</script>
@stop