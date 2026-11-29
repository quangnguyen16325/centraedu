@extends('admincp.ad_master')
@section('content')
<?php

use App\Entity\Nganh;
?>
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
<div class="" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên nợ học phí </h2>
				
		
				
				
        <div class="clearfix"></div>
      </div>
	  <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="" class="form-horizontal form-label-left">
              <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">
                        	
                           <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected";?> value="2">Học kỳ 2</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
                        
                      </select>
					  <select name="namhoc"  style="width:50%; float:left;"  class="col-md-6 namhoc select2_single form-control">
                        @foreach ($namhoc as $item)
						<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                
                  <div class="ln_solid"></div>
                  <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                      <!--<button type="submit" class="btn btn-primary">Xem danh sách nợ học phí</button>-->
                    </div>
                  </div>  
      </form>
    </div>
      <div class="x_content">

<script>
result = "";
function cache(){
	
	var lines = $('#masv').val().split(/\n/);
	$("#tong").html(lines.length);
	
	
	for (i=0; i<lines.length;i++){
		jQuery.ajax({
			type: 'GET',
			data: {masv:lines[i], hocky:2, namhoc:4} ,
			url: '/admincp/hoc-phi/ajax_cache',
			success: function (res) {
				result = res;
				settimeout(upd, 1000);
			},
			async: false
		});
	}
	
	
}

function upd(){
	$("#dangchay").html(result);
}

$(document).ready(function () {
	
	
	
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         masv = $(this).attr("id");
		 $('#dialog'+masv).dialog();
        return false;
    });
});
</script>
		<textarea id="masv" class="form-control" style="height:300px"><?php
		foreach($dssvlsh as $item){
			echo $item->masv."\r\n";
		}
		
		?></textarea>
			<br/>
			<button onclick="cache()" class="btn btn-primary">Lưu Cache</button>
			
			<br/>
			<style>
			#myProgress {
			  width: 100%;
			  background-color: grey;
			}

			#myBar {
			  width: 1%;
			  height: 30px;
			  background-color: green;
			}
			</style>
			<span id="dangchay"><span>/<span id="tong"><span>
      </div>
    </div>
  </div>
  
  
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop