@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thêm phòng thi
			<?php
			
			?>
			</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('gv.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên danh sách thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="ten_danh_sach" required="required" class="form-control col-md-7 col-xs-12" />
						<input type="hidden" name="lichthi_id" value="<?php echo $id;?>" />
                    </div>
                </div> 
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Ngày thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input onchange="get_phong()"    type="date" class="form-control ngay_thi" name="ngay_thi">
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Lớp thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input onchange="get_phong()" type="text" name="suat" required="required" class="form-control col-md-7 col-xs-12" />
						
                    </div>
                </div>
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Thời gian thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select onchange="get_phong()"   name="xuat_thi" class="xuat_thi form-control">
							<option value="_">(Chọn)</option>
							<option value="1->2">1->2</option>
							<option value="1->3">1->3</option>
							<option value="1->4">1->4</option>
							<option value="2->3">2->3</option>
							<option value="2->4">2->4</option>
							<option value="3->4">3->4</option>
							<option value="3->5">3->5</option>
							<option value="6->7">6->7</option>
							<option value="6->8">6->8</option>
							<option value="6->9">6->9</option>
							<option value="7->8">7->8</option>
							<option value="7->9">7->9</option>
							<option value="8->9">8->9</option>
							<option value="8->10">8->10</option>
							<option value="8->10">9->10</option>
							<option value="_">Thông báo Sau</option>

						</select>
                    </div>
                </div>
                
				<div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Phòng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<select id="phongdaybu" name="phong" class="form-control phongphong"></select>
                    </div>
                </div>
                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Thêm mới</button>
                    </div>
                </div>
                

            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">

function get_phong(){
	ngay = $(".ngay_thi").val();
	tiet = $(".xuat_thi").val();
	tiet = tiet.replace(">", "");
	

	
	$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
		$(".phongphong").show();
		$(".phongphong").html("");
		  $.each( data, function( key, val ) {
			  
			  temp = val.split("_");
			  if (temp.length==2){
				$(".phongphong").append(new Option(temp[1], temp[0]));  
			  }else{
				  $(".phongphong").append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)------------------------------------------------").css("background", "#CCC"));
				  
				
			  }
		  });
		 
		});
	

	//2019-11-30 2
}

    $(document).ready(function () {
    $('select').first().focus();
});
</script>
@stop