@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Tạo mới phiếu khảo sát</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.getMaukhaosat') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tenmau">Tên mẫu phiếu <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-mau-phieu" name="tenmau" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="namhoc">Năm học
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select id="namhoc" name="namhoc" class="namhoc select2_single form-control">
                            @foreach ($namhoc as $item)
                            <option value="{!! $item['id'] !!}">
                                Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocky">Học kỳ
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select id="hocky" name="hocky" class="hocky select2_single form-control">
                        @if ($nhHienhanh["hocky"]==1)
                            <option value="1">Học kỳ 1</option>
                            <option value="2">Học kỳ 2</option>
                            <option value="3">Học kỳ hè</option>
                        @elseif ($nhHienhanh["hocky"]==2)
                            <option value="2">Học kỳ 2</option>
                            <option value="1">Học kỳ 1</option>
                            <option value="3">Học kỳ hè</option>
                        @elseif ($nhHienhanh["hocky"]==3)
                            <option value="3">Học kỳ hè</option>
                            <option value="1">Học kỳ 1</option>
                            <option value="2">Học kỳ 2</option>
                        @endif
                    </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Thêm mới</button>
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