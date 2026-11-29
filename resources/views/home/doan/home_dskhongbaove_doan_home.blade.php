@section('pageTitle', 'Danh sách không cho bảo vệ')
@include('home.common.header') 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.8.0/jquery.min.js"></script>
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách sinh viên Không được bảo vệ </h2>
          
<select class="form-control" id="doan">
				
				<option value="0">Tất cả đồ án cơ sở/ đề án</option>
				<?php
				$array_name = array();
				
				$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
				
				$doan_value2 = DB::select("SELECT id, tenhocphan FROM table_hocphan WHERE id IN(".$doan->values.")  ORDER BY tenhocphan");
		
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
				  $(location).attr("href", "/danh-sach-khong-cho-bao-ve/"+this.value);
			  }else{
				  $(location).attr("href", "/danh-sach-khong-cho-bao-ve/");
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
            <th>STT</th>
            <th>Lớp học phần</th>
			<th>Giảng viên</th>
            <th>Đồ án không đạt yêu cầu</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsLophp as $item)
			
			<tr class="even pointer tr_<?php echo $item->id;?>">
				<td><?php $item->id;?></td>
				
				<td colspan="2"><img style="width:20px" id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" /></td>
				<td>
					<button onclick="get(<?php echo $item->id;?>, '<?php echo $item->tenlop;?>', '{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}', '<?php echo $item->thoigianxacnhan;?>')" class="btnchay btn btn-success">Xem thông tin chi tiết nhóm {!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</button>
				</td>
			</tr>			
			<?php 
			
			$sosvhd = 0;
			$sodexuat = 0;
			$soduocuyet = 0;
			$sobaocao = 0;
			$socam = 0;
	
			$soduocduyet = 0;
			$sodetai = 0;
			$sodanopbaocao = 0;
			$chophepbaove = 0;
			
			?>
            @endforeach
          </tbody>
        </table>
      </div>
	
	
	
    </div>
	<div class="alert alert-success">
	  - Tổng sinh viên không được bảo vệ  <strong></strong><br/>
	  
	</div>  
  </div>
<script>

const MIN_RANDOM = 1000;
const MAX_RANDOM = 2000;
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
				 
				 clearInterval(interval);
				 if (size > 0)  startall();
				 return;
			 }
			 
			 $(".btnchay").eq(ii).click();
			 //ii++;
		 }
		 
		  $(document).ready(function(){
				startall();
		  });
function get(id, tenlop, giangvien){
	
	$.get("/ajax-danh-sach-khong-cho-bao-ve/"+id+"?tenlop="+tenlop+"&giangvien="+giangvien, function(data, status){
		$(".tr_"+id).html(data);
	  });
	
}
</script>
@include('home.common.footer') 