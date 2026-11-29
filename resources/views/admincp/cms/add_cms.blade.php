@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thêm Thông báo mới</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ route('ad.add_cms') }}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên thông báo <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="giao-trinh" name="giaotrinh" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
                

                <div class="form-group">
                    <label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Nội dung</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea class="resizable_textarea form-control" placeholder="" name="mota"></textarea>
                    </div>
                </div>

                <!-- end editor -->



                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Files <span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                         <div class="input-group control-group increment" >
							  <input type="file" name="filename[]" class="form-control">
							  <div class="input-group-btn"> 
								<button class="btn btn-success btn-add-more" type="button"><i class="glyphicon glyphicon-plus"></i>Add</button>
							  </div>
							</div>
							<div class="clone hide">
							  <div class="control-group input-group" style="margin-top:10px">
								<input type="file" name="filename[]" class="form-control">
								<div class="input-group-btn"> 
								  <button class="btn btn-danger" type="button"><i class="glyphicon glyphicon-remove"></i> Remove</button>
								</div>
							  </div>
							</div>

<script type="text/javascript">

    $(document).ready(function() {

      $(".btn-add-more").click(function(){ 
          var html = $(".clone").html();
          $(".increment").after(html);
      });

      $("body").on("click",".btn-danger",function(){ 
          $(this).parents(".control-group").remove();
      });

    });

</script>
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" name="submit" class="btn btn-success">Thêm tin mới</button>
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