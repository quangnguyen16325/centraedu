@section('pageTitle', 'Thời khóa biểu giảng viên')
@include('home.common.header') 

<?php
  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
	
	$ngaybatdau2 = strtotime($tuanbatdau2);
	$khoangcach2 = time() - $ngaybatdau2;
	$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
   $bg = json_decode(setting("app.bg_colors", "[\"335237\",\"4d5233\",\"523333\",\"334552\",\"335237\",\"334b52\",\"524833\",\"52334d\"]"), true);
	
  
  if (isset($_GET['tuan'])){
	  $tuanhientai = $_GET['tuan'];
  }
  ?>
  
  
   <?php
  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;

	$ngaybatdau2 = strtotime($tuanbatdau2);
	$khoangcach2 = time() - $ngaybatdau2;
	$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  $tuanhientai2 = $tuanhientai;
  
  if (isset($_GET['tuan'])){
	  $tuanhientai = $_GET['tuan'];
  }
  
  
  
  $weekday = date("l");
	$weekday = strtolower($weekday);
	switch($weekday) {
		case 'monday':
			$weekday = 'Hai';
			$css = 1;
			break;
		case 'tuesday':
			$weekday = 'Ba';
			$css = 2;
			break;
		case 'wednesday':
			$weekday = 'Tư';
			$css = 3;
			break;
		case 'thursday':
			$weekday = 'Năm';
			$css = 4;
			break;
		case 'friday':
			$weekday = 'Sáu';
			$css = 5;
			break;
		case 'saturday':
			$weekday = 'Bảy';
			$css = 6;
			break;
		default:
			$weekday = 'CN';
			$css = 7;
			break;
	}
  ?>
  <div class="container">
    <div class="row">
	
<!-- page content -->
  <!-- top tiles --> <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
	  
	  
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
      <div class="x_title row">
        <script language="JavaScript" type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
			 
			<div class="col-md-5">
			<h2>Kế hoạch – Thời khóa biểu giảng viên	</h2>
			</div>
			<div class="col-md-7 row">
			
			<select style="width:30%" class="sapxep form-control col-md-2">
				 <?php
					$hocphan = "";
					$giangvien = "";
					$phong = "";
					
				  ?>
				 
					
				  @if (!isset($_GET["sapxep"]))
				  @endphp
				  @elseif ($_GET["sapxep"]=="sapxep_hocphan")
				  @php
					  $hocphan = "selected";
				  @endphp
				   @elseif ($_GET["sapxep"]=="sapxep_giangvien")
				  @php
					  $giangvien = "selected";
				  @endphp 
				  @elseif ($_GET["sapxep"]=="sapxep_phong")
				  @php
					  $phong = "selected";
				  @endphp
				  @endif
				<option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
				<option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
				<option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>

			</select>
			
				<select style="width:20%" class="hocky form-control col-md-2">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh["hocky"]==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh["hocky"]==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh["hocky"]==3)
				  @php
					  $hk3 = "selected";
				  @endphp
				  @endif

					 <option {{$hk1}} value="1">Học kỳ 1</option>
					  <option  {{$hk2}} value="2">Học kỳ 2</option>
					  <option  {{$hk3}} value="3">Học kỳ hè</option>
					<?php
					}else {
					?>
					  
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>				
				</select>
				
				
				<!-- Năm học -->
				<select style="width:30%" class="namhoc form-control col-md-2">
				<?php
			
				$array = array();
			
				if (!isset($_GET['hocky'])){
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item['id'], $array)) $array[] = $item['id'];
					else continue;
					$namhientai = "";
					?>
					@if ($nhHienhanh["id"]==$item['id'])
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item['id'] !!}">
					  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
					</option>
				  @endforeach
				 <?php
				}else {
						$array = array();
				?>
				@foreach ($namhoc as $item)
				<?php
			
				if (!in_array($item['id'], $array)) $array[] = $item['id'];
				else continue;
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
				<input type="text" name="giangvien" 
				<?php if (isset($_GET['giangvien'])){ echo 'value="'.htmlspecialchars($_GET['giangvien']).'"';}?> 
				class="giangvien form-control col-md-2" style="width:50%"  placeholder="Tìm theo tên Giảng viên" />
				<select style="width:30%" id="khoa" name="khoa" class="namhoc form-control col-md-2">
					<option value="">Chọn Khoa</option>
					<option value="3" <?php echo isset($_GET['khoa']) && $_GET['khoa'] == 3 ? "selected" : "";?>>Khoa Khoa học máy tính</option>
					<option value="5" <?php echo isset($_GET['khoa']) && $_GET['khoa'] == 5 ? "selected" : "";?>>Khoa Kỹ thuật máy tính và điện tử</option>
					<option value="4" <?php echo isset($_GET['khoa']) && $_GET['khoa'] == 4 ? "selected" : "";?>>Khoa Kinh tế số và TMĐT</option>
					<option value="14" <?php echo isset($_GET['khoa']) && $_GET['khoa'] == 14 ? "selected" : "";?>>Tổ cơ bản</option>
				</select>
				
				
				<button style="margin: 10px 0px 10px 10px"  class="tim btn btn-lg btn-success">Tìm kiếm</button>
					
				
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
	  
	  <center><div class="alert alert-success" role="alert" style="text-align:center;margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					<center>
						<?php
						$tuantruoc = $tuanhientai - 1;
						$tuansau = $tuanhientai + 1;
						?>
						<a href="?tuan=<?php echo $tuantruoc;?>" class="previous round">&#8249;&#8249; Tuần <?php echo $tuantruoc;?></a>
<b style="text-transform:uppercase; font-size:16px">Tuần thứ <?php echo $tuanhientai;?></b>

<a href="?tuan=<?php echo $tuansau;?>" class="next round">Tuần <?php echo $tuansau;?> &#8250;&#8250;</a>
					
					</center> 
					</div></center>
				<br/>	
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		<?php
			
				$ngaythu2 = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+7*60*60;
				$ngaythu3 = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+24*60*60+7*60*60;
				$ngaythu4 = $ngaybatdau2 +($tuanhientai - 1) *7* 24*60*60+2*24*60*60+7*60*60;
				$ngaythu5 = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+3*24*60*60+7*60*60;
				$ngaythu6 = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+4*24*60*60+7*60*60;
				$ngaythu7 = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+5*24*60*60+7*60*60;
				$ngaycn = $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+6*24*60*60+7*60*60;
				$week = array("Hai <br/>".gmdate("d/m/Y", $ngaythu2), 
				"Ba<br/>".gmdate("d/m/Y", $ngaythu3),
				"Tư<br/>".gmdate("d/m/Y", $ngaythu4), 
				"Năm<br/>".gmdate("d/m/Y", $ngaythu5), 
				"Sáu<br/>".gmdate("d/m/Y", $ngaythu6),  
				"Bảy<br/>".gmdate("d/m/Y", $ngaythu7), 
				"CN<br/>".gmdate("d/m/Y", $ngaycn));
				
		?>
        <table  style="margin-top:-20px;" class="table table-striped table-bordered">
          <thead>
          <tr class="GridHeader">
			<th rowspan="2" style="top:0px; width:100px;">Họ tên</th>
			<th rowspan="2" style="top:0px; width:30px;">Buổi</th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[0];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[1];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[2];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[3];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[4];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Thứ <?php echo $week[5];?></th>
			<th colspan="5" style="text-align:center;top:0px; width:70px;">Chủ Nhật <?php echo $week[6];?></th>
		</tr>
			<tr>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
			<th  style="width:40px;">1</th>
			<th  style="width:40px;">2</th>
			<th  style="width:40px;">3</th>
			<th  style="width:40px;">4</th>
			<th  style="width:40px;">5</th>
		</tr>
          </thead>

          <tbody class="lophocphan">
		  
		  @foreach($gvs as $gv)
		  <?php
		  $gvss = explode("_", $gv);
		  $id_gv = $gvss[0];
		  $ten = $gvss[1];
		  ?>
		  <tr class="GridRow <?php echo "t".$id_gv;?>">
				<td rowspan="3" style="font-weight:bold;"><?php echo $ten;?></br></td>
				<td>S</td>
				<td class="sang_hai_1"></td>
				<td class="sang_hai_2"></td>
				<td class="sang_hai_3"></td>
				<td class="sang_hai_4"></td>
				<td class="sang_hai_5"></td>
				<td class="sang_ba_1"></td>
				<td class="sang_ba_2"></td>
				<td class="sang_ba_3"></td>
				<td class="sang_ba_4"></td>
				<td class="sang_ba_5"></td>
				
				<td class="sang_tu_1"></td>
				<td class="sang_tu_2"></td>
				<td class="sang_tu_3"></td>
				<td class="sang_tu_4"></td>
				<td class="sang_tu_5"></td>
				
				<td class="sang_nam_1"></td>
				<td class="sang_nam_2"></td>
				<td class="sang_nam_3"></td>
				<td class="sang_nam_4"></td>
				<td class="sang_nam_5"></td>
				
				<td class="sang_sau_1"></td>
				<td class="sang_sau_2"></td>
				<td class="sang_sau_3"></td>
				<td class="sang_sau_4"></td>
				<td class="sang_sau_5"></td>
				
				<td class="sang_bay_1"></td>
				<td class="sang_bay_2"></td>
				<td class="sang_bay_3"></td>
				<td class="sang_bay_4"></td>
				<td class="sang_bay_5"></td>
				
				<td class="sang_cn_1"></td>
				<td class="sang_cn_2"></td>
				<td class="sang_cn_3"></td>
				<td class="sang_cn_4"></td>
				<td class="sang_cn_5"></td>
			</tr>
			<tr class="<?php echo "t".$id_gv;?>">
				<td>C</td>
				<td class="chieu_hai_6"></td>
				<td class="chieu_hai_7"></td>
				<td class="chieu_hai_8"></td>
				<td class="chieu_hai_9"></td>
				<td class="chieu_hai_10"></td>
				<td class="chieu_ba_6"></td>
				<td class="chieu_ba_7"></td>
				<td class="chieu_ba_8"></td>
				<td class="chieu_ba_9"></td>
				<td class="chieu_ba_10"></td>
				
				<td class="chieu_tu_6"></td>
				<td class="chieu_tu_7"></td>
				<td class="chieu_tu_8"></td>
				<td class="chieu_tu_9"></td>
				<td class="chieu_tu_10"></td>
				
				<td class="chieu_nam_6"></td>
				<td class="chieu_nam_7"></td>
				<td class="chieu_nam_8"></td>
				<td class="chieu_nam_9"></td>
				<td class="chieu_nam_10"></td>
				
				<td class="chieu_sau_6"></td>
				<td class="chieu_sau_7"></td>
				<td class="chieu_sau_8"></td>
				<td class="chieu_sau_9"></td>
				<td class="chieu_sau_10"></td>
				
				<td class="chieu_bay_6"></td>
				<td class="chieu_bay_7"></td>
				<td class="chieu_bay_8"></td>
				<td class="chieu_bay_9"></td>
				<td class="chieu_bay_10"></td>
				
				<td class="chieu_cn_6"></td>
				<td class="chieu_cn_7"></td>
				<td class="chieu_cn_8"></td>
				<td class="chieu_cn_9"></td>
				<td class="chieu_cn_10"></td>
			</tr>
			<tr class="<?php echo "t".$id_gv;?>">
				<td>T</td>
				<td class="toi_hai_11"></td>
				<td class="toi_hai_12"></td>
				<td class="toi_hai_13"></td>
				<td class="toi_hai_14"></td>
				<td class="toi_hai_15"></td>
				<td class="toi_ba_11"></td>
				<td class="toi_ba_12"></td>
				<td class="toi_ba_13"></td>
				<td class="toi_ba_14"></td>
				<td class="toi_ba_15"></td>
				
				<td class="toi_tu_11"></td>
				<td class="toi_tu_12"></td>
				<td class="toi_tu_13"></td>
				<td class="toi_tu_14"></td>
				<td class="toi_tu_15"></td>
				
				<td class="toi_nam_11"></td>
				<td class="toi_nam_12"></td>
				<td class="toi_nam_13"></td>
				<td class="toi_nam_14"></td>
				<td class="toi_nam_15"></td>
				
				<td class="toi_sau_11"></td>
				<td class="toi_sau_12"></td>
				<td class="toi_sau_13"></td>
				<td class="toi_sau_14"></td>
				<td class="toi_sau_15"></td>
				
				<td class="toi_bay_11"></td>
				<td class="toi_bay_12"></td>
				<td class="toi_bay_13"></td>
				<td class="toi_bay_14"></td>
				<td class="toi_bay_15"></td>
				
				<td class="toi_cn_11"></td>
				<td class="toi_cn_12"></td>
				<td class="toi_cn_13"></td>
				<td class="toi_cn_14"></td>
				<td class="toi_cn_15"></td>
			</tr>
		
		
            </tbody>
          <?php $stt=1; $temp=0; 
		  
				$bg_select = 0;
		  $ten = "";
		  
		  
		  ?>
		  
            @foreach($dsLophp as $item)
			<?php
				
				
				if ($item->id_gv != $id_gv) continue;
				$tuans = Helper::convert_tuan($item->tuan);
				if (strpos(",".$tuans.",", ",".$tuanhientai.",") !== false) {
					
				}else{
					continue;
				}
				?><style>
				<?php
				if ($item->thu == "Hai"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_hai_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_hai_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_hai_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_hai_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_hai_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_hai_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_hai_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_hai_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_hai_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_hai_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_hai_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_hai_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_hai_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_hai_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_hai_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_hai_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_hai_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_hai_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_hai_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_hai_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_hai_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				
				if ($item->thu == "Ba"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_ba_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_ba_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_ba_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_ba_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_ba_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_ba_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_ba_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_ba_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_ba_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_ba_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_ba_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_ba_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_ba_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_ba_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_ba_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_ba_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_ba_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_ba_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_ba_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_ba_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_ba_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				
				if ($item->thu == "Tư"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_tu_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_tu_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_tu_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_tu_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_tu_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_tu_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_tu_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_tu_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_tu_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_tu_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_tu_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_tu_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_tu_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_tu_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_tu_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_tu_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_tu_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_tu_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_tu_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_tu_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_tu_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				
				if ($item->thu == "Năm"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_nam_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_nam_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_nam_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_nam_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_nam_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_nam_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_nam_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_nam_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_nam_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_nam_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_nam_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_nam_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_nam_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_nam_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_nam_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_nam_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_nam_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_nam_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_nam_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_nam_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_nam_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				
				if ($item->thu == "Sáu"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_sau_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_sau_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_sau_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_sau_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_sau_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_sau_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_sau_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_sau_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_sau_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_sau_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_sau_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_sau_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_sau_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_sau_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_sau_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_sau_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_sau_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_sau_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_sau_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_sau_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_sau_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				
				if ($item->thu == "Bảy"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_bay_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_bay_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_bay_1 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_bay_2 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_bay_3 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_bay_4 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_bay_5 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_bay_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_bay_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_bay_6 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_bay_7 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_bay_8 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_bay_9 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_bay_10 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_bay_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_bay_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_bay_11 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_bay_12 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_bay_13 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_bay_14 {background: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_bay_15 {background: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
				if ($item->thu == "CN"){
					if ($item->tiet == "1->2") {
						echo ".t".$id_gv." .sang_cn_1 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->3") {
						echo ".t".$id_gv." .sang_cn_1 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "1->4") {
						echo ".t".$id_gv." .sang_cn_1 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->3") {
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->4") {
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "2->5") {
						echo ".t".$id_gv." .sang_cn_2 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_5 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->4") {
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "3->5") {
						echo ".t".$id_gv." .sang_cn_3 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_5 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "4->5") {
						echo ".t".$id_gv." .sang_cn_4 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .sang_cn_5 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->7") {
						echo ".t".$id_gv." .chieu_cn_6 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->8") {
						echo ".t".$id_gv." .chieu_cn_6 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "6->9") {
						echo ".t".$id_gv." .chieu_cn_6 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->8") {
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->9") {
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "7->10") {
						echo ".t".$id_gv." .chieu_cn_7 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_10 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->9") {
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "8->10") {
						echo ".t".$id_gv." .chieu_cn_8 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_10 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "9->10") {
						echo ".t".$id_gv." .chieu_cn_9 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .chieu_cn_10 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->12") {
						echo ".t".$id_gv." .toi_cn_11 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->13") {
						echo ".t".$id_gv." .toi_cn_11 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "11->14") {
						echo ".t".$id_gv." .toi_cn_11 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->13") {
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->14") {
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "12->15") {
						echo ".t".$id_gv." .toi_cn_12 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_15 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->14") {
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "13->15") {
						echo ".t".$id_gv." .toi_cn_13 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_15 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
					if ($item->tiet == "14->15") {
						echo ".t".$id_gv." .toi_cn_14 {cnckground: #".$bg[$bg_select]."}";
						echo ".t".$id_gv." .toi_cn_15 {cnckground: #".$bg[$bg_select]."}";
						$bg_select = $bg_select < count($bg) - 1 ? $bg_select+1 : 0; 
					}
				}
			?>
				</style>
			
                
                
			
            @endforeach
		 @endforeach
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">


      $(document).ready(function(){
		$(".tkb").addClass("active");
          $('.tim').click(function(){
              var sapxep = $(".sapxep").val() ? $(".sapxep").val() : "";
              var thu = $(".thu").val() ? $(".thu").val() : "";
              var hocky = $(".hocky").val() ? $(".hocky").val() : "";
              var namhoc = $(".namhoc").val() ? $(".namhoc").val() : "";
              var giangvien = $(".giangvien").val() ? $(".giangvien").val() : "";
              var hocphan = $(".hocphan").val() ? $(".hocphan").val() : "";
              var khoa = $("#khoa").val() ? $("#khoa").val() : "";
			  window.location.href = "/bieu-do-giang-day?sapxep="+sapxep+"&thu="+thu+"&hocky="+hocky+"&namhoc="+namhoc+"&giangvien="+giangvien+"&hocphan="+hocphan+"&khoa="+khoa; 
          });
		 
		$('.giangvien').on('keypress', function (e) {
				 if(e.which === 13){
					 $('.tim').click();
				 }
		   }); 
		   
		   $('.hocphan').on('keypress', function (e) {
				 if(e.which === 13){
					 $('.tim').click();
				 }
		   }); 
		   
      });
  </script>
<style>
.table          { overflow: auto; height: 100px; }
.table thead th{ position: sticky; top: 0; z-index: 1; background: #CCC}

.table thead th:not(first-child) { top: 56px; }


</style>
  <!-- /top tiles -->
<!-- /page content -->
</div>
</div>
@include('home.common.footer') 