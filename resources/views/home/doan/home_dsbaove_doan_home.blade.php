@section('pageTitle', 'Danh sách sinh viên cho bảo vệ')
@include('home.common.header') 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách sinh viên được bảo vệ </h2>
          
<select class="form-control" id="doan">
				
				<option value="0">Tất cả đồ án cơ sở/ đề án</option>
				<?php
				$array_name = array();
				
				$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
				
				$doan_value2 = DB::select("SELECT id, tenhocphan FROM table_hocphan WHERE id IN(".$doan->values.") ORDER BY tenhocphan");
		
				foreach ($doan_value2 as $da){
					?>
					<option <?php echo $id == $da->id ? "selected" : "";?> value="<?php echo $da->id;?>"><?php echo $da->tenhocphan;?></option>
					<?php
				}
				?>
				
            </select>
		 
		  <script>
		  $( document ).ready(function() {
			$('#doan').on('change', function() {
			  if ( this.value != 0){
				  $(location).attr("href", "/danh-sach-cho-bao-ve/"+this.value);
			  }else{
				  $(location).attr("href", "/danh-sach-cho-bao-ve/");
			  }
			});
		});
		  
		  </script>
		  
		  
		 
			
			</div>
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="col-md-2" style="width:1%">STT</th>
            <th class="col-md-2" style="width:10%">Lớp học phần</th>
			<th class="col-md-2" style="width:15%">Giảng viên</th>
            <th class="col-md-2" style="width:15%">Tên sinh viên</th>
            <th class="col-md-2" style="width:10%">Mã sinh viên</th>
            <th class="col-md-2" style="width:20%">Tên đề tài</th>
            <th class="col-md-2" style="width:5%">Điểm hướng dẫn</th>
            <th class="col-md-2" style="width:10%">Ghi chú trong quá trình hướng dẫn</th>
			</tr>
          </thead>

		  <?php 
		  $total_sosvhd = 0;
		  $total_sodexuat = 0;
		  $total_soduocuyet = 0;
		  $total_sobaocao = 0;
		  $total_socam = 0;
		 ?>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsLophp as $item)
			
			<tr class="even pointer tr_<?php echo $item->id;?>">
				<td ><?php $item->id;?></td>
				<td colspan="2"><img style="width:20px" id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" /></td>
				
				<td>
				
					<button onclick="get(<?php echo $item->id;?>, '<?php echo $item->tenlop;?>', '{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}')" class="btnchay btn btn-success">Xem thông tin chi tiết nhóm {!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</button>
				</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>		
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
	<div class="alert alert-success">
	  - Tổng sinh viên được bảo vệ  <strong><?php echo $total_socam;?></strong><br/>
	  
	</div>  
  </div>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	<script type="text/javascript">
				$(document).ready(function () {
					
					
					$('body').on('click', 'a#pop2', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var link = $(this).data("link")
						var id = $(this).data("id")
						var doan_id = $(this).data("id2")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							width: $(window).width()-80,
							height: $(window).height()-80,
							title: pagetitle,
							   buttons: [
									{
										text: "TẢI BÁO CÁO",
										icons: { primary: "ui-icon-document" },
										click: function( e ) {
											window.location = link;
										}
									}
								]
						});
						$dialog.dialog('open');
					});
				});
				</script>
				
				
				<script>

const MIN_RANDOM = 200;
const MAX_RANDOM = 800;
const RANDOM_STEP = 100;

function generateRandom(min, max, step) {
  const randomNum = min + Math.random() * (max - min);
  return Math.round(randomNum / step) * step;
}

		ii=0;
		size = 0;
		next = false;
		var interval = null;
		 function startall(){
			 
			 
			 
			 size = $(".btnchay").size();
			 
			 interval = setInterval(chay,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
		 }
		 
		 function chay(){
			 if (ii > size) {
				 //alert("Đã tới giới hạn");
				 
				 clearInterval(interval);
				 
				 size = $(".btnchay").size();
				 if (size > 0)  startall();
				 return;
			 }
			 
			 $(".btnchay").eq(ii).click();
			// ii++;
		 }
		 
		  $(document).ready(function(){
				startall();
		  });
function get(id, tenlop, giangvien){
	
	$.get("/ajax-danh-sach-cho-bao-ve/"+id+"?tenlop="+tenlop+"&giangvien="+giangvien, function(data, status){
		
		$(".tr_"+id).html(data);
	  });
	
}
</script>
@include('home.common.footer') 