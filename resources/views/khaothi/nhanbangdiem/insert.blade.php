@extends('gv.master')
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
            @include('gv.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Họ đệm <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ho-dem" name="hodem" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('hodem',isset($gv) ? $gv->hodem : null) !!}" />
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ten">Tên<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten" name="ten" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('ten',isset($gv) ? $gv->ten : null) !!}">
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ten">Đơn vị<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="donvi" class="donvi select2_single form-control">
                            
                          @foreach ($dsDv as $item)
                            @if($gv->donvi_id == $item['id'])
                                 <option value="{!! $item['id'] !!}" selected="selected">
                                {!! $item['tendonvi'] !!}
                            </option>
                            @else
                            <option value="{!! $item['id'] !!}">
                              {!! $item['tendonvi'] !!}
                            </option>
                            @endif
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                
                       <input type="hidden" id="username" name="username" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('username',isset($gv) ? $gv->username : null) !!}">
                
                <!-- end editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Chức danh<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" placeholder="PGS. TS, TS, ThS, .." id="chucdanh" name="chucdanh" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('chucdanh',isset($gv) ? $gv->chucdanh : null) !!}">
                    </div>
                </div>

                <!-- end editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Điện thoại<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="phone" name="phone" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('phone',isset($gv) ? $gv->phone : null) !!}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">Email<span class="required">*</span></label>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('email',isset($gv) ? $gv->email : null) !!}">
						<br/>
						Chú ý đây là email để đăng nhập vào hệ thống, GV thỉnh giảng vui lòng chọn email của Google
                    </div>
                </div>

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