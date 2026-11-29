@section('pageTitle', 'Thời khóa biểu - Kế hoạch – Thời khóa biểu giảng viên')
@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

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
<!-- page content -->
  <!-- top tiles --> <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
	  
	  
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-5">
                <h2>Kế hoạch – Thời khóa biểu giảng viên</h2>
            </div>
            <div class="col-md-7" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                
                <select class="sapxep form-control" style="width: auto; display: inline-block;">
                     <?php
                        $hocphan = "";
                        $giangvien = "";
                        $phong = "";
                      ?>
                      @if (!isset($_GET["sapxep"]))
                      @elseif ($_GET["sapxep"]=="sapxep_hocphan")
                      @php $hocphan = "selected"; @endphp
                      @elseif ($_GET["sapxep"]=="sapxep_giangvien")
                      @php $giangvien = "selected"; @endphp 
                      @elseif ($_GET["sapxep"]=="sapxep_phong")
                      @php $phong = "selected"; @endphp
                      @endif
                    <option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
                    <option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
                    <option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
                </select>

                <input type="text" name="giangvien" 
				<?php if (isset($_GET['giangvien'])){ echo 'value="'.$_GET['giangvien'].'"';}?> 
				class="giangvien form-control" style="width: 200px; display: inline-block;"  placeholder="Tìm theo tên Giảng viên" />
				
				<button class="tim btn btn-success" style="margin-bottom: 0;">Tìm kiếm</button>
				
				<?php
					$current_params = $_GET;
					if(isset($filter_empty) && $filter_empty == 1) {
						unset($current_params['filter_empty']);
						$query_string = http_build_query($current_params);
						$filter_url = '?' . ($query_string ? $query_string : '');
					} else {
						$current_params['filter_empty'] = 1;
						$query_string = http_build_query($current_params);
						$filter_url = '?' . $query_string;
					}
				?>
				
				@if(isset($filter_empty) && $filter_empty == 1)
					<a href="{{ $filter_url }}" class="btn btn-warning" style="margin-bottom: 0;">
						<i class="fa fa-eye"></i> Hiện tất cả GV
					</a>
				@else
					<a href="{{ $filter_url }}" class="btn btn-info" style="margin-bottom: 0;">
						<i class="fa fa-filter"></i> Chỉ hiện GV có tiết
					</a>
				@endif

            </div>
        </div>
        <div class="clearfix"></div>
      </div>
		<center><div class="alert alert-success" role="alert" style="text-align:center;margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					<center>
					<?php
					$tuantruoc = $tuanhientai - 1;
					$tuansau = $tuanhientai + 1;
					if ($tuantruoc >= 1){
					?>
					<a href="?tuan=<?php echo $tuantruoc;?>" class="previous round">&#8249;&#8249; Tuần <?php echo $tuantruoc;?></a>
					<?php
					}
					?>
					
<b style="text-transform:uppercase; font-size:16px">Tuần thứ </b>
<input type="number" id="inputTuan" value="<?php echo $tuanhientai;?>" min="1" style="width:60px; text-align:center; font-size:16px; font-weight:bold; border:1px solid #ccc; border-radius:4px; padding:2px 4px;" onkeydown="if(event.key==='Enter'){var v=this.value;if(v>0){var params=new URLSearchParams(window.location.search);params.set('tuan',v);window.location.search=params.toString();}}" />
<button onclick="var v=document.getElementById('inputTuan').value;if(v>0){var params=new URLSearchParams(window.location.search);params.set('tuan',v);window.location.search=params.toString();}" class="btn btn-xs btn-success" style="margin-left:4px;padding:3px 8px;">Go</button>

<a href="?tuan=<?php echo $tuansau;?>" class="next round">Tuần <?php echo $tuansau;?> &#8250;&#8250;</a>
				
					</center> 
					</div></center>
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
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table  style="margin-top:-20px;" class="table table-striped table-bordered">
          <thead>
          <tr class="GridHeader">
			<th rowspan="2" style="width:100px;">Họ tên</th>
			<th rowspan="2" style="width:30px;">Buổi</th>
			<th colspan="5" style="width:70px;"><?php echo $week[0];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[1];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[2];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[3];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[4];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[5];?></th>
			<th colspan="5" style="width:70px;"><?php echo $week[6];?></th>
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
			<th  style="40px;">2</th>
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
	 
	 <?php
	 // Function to normalize Vietnamese day names to ASCII
	 function normalize_day($day) {
		 $map = [
			 'Hai' => 'hai',
			 'Ba' => 'ba', 
			 'Tư' => 'tu',
			 'Năm' => 'nam',
			 'Sáu' => 'sau',
			 'Bảy' => 'bay',
			 'CN' => 'cn'
		 ];
		 return isset($map[$day]) ? $map[$day] : strtolower($day);
	 }
	 
	 // Build class info for JavaScript
	 $class_info_js = [];
	 foreach ($gvs as $gv) {
		 $gvss = explode("_", $gv);
		 $id_gv = $gvss[0];
		 $teacher_key = 't' . $id_gv;
		 
		 foreach ($dsLophp as $item) {
			 if ($item->id_gv != $id_gv) continue;
			 
			 $tuans = Helper::convert_tuan($item->tuan);
			 if (strpos(",".$tuans.",", ",".$tuanhientai.",") === false) continue;
			 
			 $class_key = normalize_day($item->thu) . '_' . str_replace("->", "_", $item->tiet);
			 
			 if (!isset($class_info_js[$teacher_key])) {
				 $class_info_js[$teacher_key] = [];
			 }
			 
			 $class_info_js[$teacher_key][$class_key] = [
				 'tenlop' => $item->tenlop,
				 'phong' => $item->phong,
				 'thu' => $item->thu,
				 'tiet' => $item->tiet,
				 'soluong' => $item->soluong ?? 0,
				 'tiet' => $item->tiet,
				 'soluong' => $item->soluong ?? 0,
				 'lhp_id' => $item->id,
				 'giangvien' => $item->hodem . ' ' . $item->ten,
				 'buoi' => (explode("->", $item->tiet)[0] >= 6 && explode("->", $item->tiet)[0] <= 10) ? 'C' : ((explode("->", $item->tiet)[0] > 10) ? 'T' : 'S'),
				 'ngay' => date('d/m/Y', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + (array_search($item->thu, ["Hai", "Ba", "Tư", "Năm", "Sáu", "Bảy", "CN"]) !== false ? array_search($item->thu, ["Hai", "Ba", "Tư", "Năm", "Sáu", "Bảy", "CN"]) : 0) * 24 * 60 * 60 + 7 * 60 * 60)
			 ];
		 }
	 }
	 ?>
	 
	 <style>
		.session-badge {
			position: absolute;
			top: 2px;
			left: 2px;
			font-size: 10px;
			font-weight: bold;
			color: #fff;
			padding: 1px 4px;
			border-radius: 3px;
			z-index: 10;
		}
		.badge-session-S { background-color: #f0ad4e; } /* Orange for Morning */
		.badge-session-C { background-color: #337ab7; } /* Blue for Afternoon */
		.badge-session-T { background-color: #333; }    /* Black for Evening */
		
		.attendance-check {
			position: absolute;
			top: 2px;
			right: 2px;
			font-size: 14px;
			color: #26b99a; /* Green */
			z-index: 10;
		}
		
		td { position: relative; } /* Ensure absolute positioning works relative to cell */
	 </style>
	 
	 <script>
	 window.classInfo = <?php echo json_encode($class_info_js); ?>;
	 console.log('Injected classInfo:', window.classInfo);
	 </script>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal for class details -->
  <div class="modal fade" id="classDetailModal" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
	  <div class="modal-content">
					<div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
						<button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.8;">&times;</button>
						<h4 class="modal-title">
							<i class="fa fa-info-circle"></i> <span id="modal-class-name">Chi tiết lớp học phần</span>
						</h4>
					</div>
					<div class="modal-body">
						<!-- Class Info Section (outside tabs) -->
						<div class="well well-sm" style="background: #f9f9f9; margin-bottom: 20px;">
							<div class="row">
								<div class="col-md-6">
									<p><strong><i class="fa fa-book"></i> Tên lớp:</strong> <span id="modal-class-name-detail"></span></p>
									<p><strong><i class="fa fa-user"></i> Giảng viên:</strong> <span id="modal-teacher"></span></p>
									<p><strong><i class="fa fa-calendar"></i> Thời gian:</strong> <span id="modal-schedule"></span></p>
								</div>
								<div class="col-md-6">
									<p><strong><i class="fa fa-map-marker"></i> Phòng:</strong> <span id="modal-room"></span></p>
									<p><strong><i class="fa fa-users"></i> Sĩ số:</strong> <span id="modal-student-count"></span></p>
									<p><strong><i class="fa fa-check-circle"></i> Điểm danh:</strong> <span id="modal-attendance-status"></span></p>
								</div>
							</div>
							
							<div class="text-center" style="margin-top: 10px;">
								<div class="btn-group" role="group">
									<button type="button" class="btn btn-sm btn-primary" id="btn-download-students">
										<i class="fa fa-file-excel-o"></i> Tải danh sách SV
									</button>
									<button type="button" class="btn btn-sm btn-success" id="btn-view-attendance">
										<i class="fa fa-check-square-o"></i> Xem điểm danh
									</button>
								</div>
							</div>
						</div>
						
						<!-- Nav tabs -->
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation" class="active">
								<a href="#tab-students" aria-controls="tab-students" role="tab" data-toggle="tab">
									<i class="fa fa-users"></i> Danh sách SV
								</a>
							</li>
							<li role="presentation">
								<a href="#tab-absent" aria-controls="tab-absent" role="tab" data-toggle="tab">
									<i class="fa fa-user-times"></i> Sinh viên vắng <span class="badge" id="absent-count">0</span>
								</a>
							</li>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content" style="margin-top: 15px;">
							<!-- Tab 1: Danh sách sinh viên -->
							<div role="tabpanel" class="tab-pane active" id="tab-students">
								<div id="modal-all-students-list">
									<p class="text-muted text-center"><i class="fa fa-spinner fa-spin"></i> Đang tải...</p>
								</div>
							</div>

							<!-- Tab 2: Sinh viên vắng -->
							<div role="tabpanel" class="tab-pane" id="tab-absent">
								<div id="modal-absent-list">
									<p class="text-muted text-center"><i class="fa fa-spinner fa-spin"></i> Đang tải...</p>
								</div>
							</div>
						</div>
					</div>
		<div class="modal-footer">
		  <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-times"></i> Đóng</button>
		</div>
	  </div>
	</div>
  </div>

  <script type="text/javascript">


      $(document).ready(function(){
		$(".tkb").addClass("active");
		
          $('.tim').click(function(){
              var sapxep = $(".sapxep").val();
              var giangvien = $(".giangvien").val();
              
              // Get current URL parameters
              var urlParams = new URLSearchParams(window.location.search);
              urlParams.set('sapxep', sapxep);
              urlParams.set('giangvien', giangvien);
              
              // Construct new URL
              var baseUrl = "{{ route('ad.getTKBGV') }}";
			  window.location.href = baseUrl + "?" + urlParams.toString(); 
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
		   
		   // Add tooltips and click handlers for schedule cells
		   console.log('Class Info:', window.classInfo);
		   console.log('Total teachers in classInfo:', Object.keys(window.classInfo || {}).length);
		   
		   var cellsMatched = 0;
		   
		   // Iterate through each teacher's class info
		   $.each(window.classInfo || {}, function(teacherClass, classes) {
			   // Iterate through each class for this teacher
			   $.each(classes, function(classKey, classData) {
				   // classKey format: "hai_1_2" (day_period1_period2)
				   var parts = classKey.split('_');
				   if (parts.length < 2) return;
				   
				   var day = parts[0]; // hai, ba, tu, nam, sau, bay, cn
				   var periods = parts.slice(1); // [1, 2] or [6, 7], etc.
				   
				   // For each period in this class, find and attach handler
				   $.each(periods, function(idx, period) {
					   // Try all three sessions: sang, chieu, toi
					   $.each(['sang', 'chieu', 'toi'], function(idx, session) {
						   var cellClass = session + '_' + day + '_' + period;
						   var selector = '.' + teacherClass + ' .' + cellClass;
						   var $cells = $(selector);
						   
						   if ($cells.length > 0) {
							   $cells.each(function() {
								   var $cell = $(this);
								   
								   // Check if already has handler (avoid duplicates)
								   if ($cell.data('hasHandler')) return;
								   
								   cellsMatched++;
								   
								   // Add tooltip
								   $cell.attr('title', classData.tenlop);
								   $cell.css('cursor', 'pointer');
								   $cell.data('hasHandler', true);
								   $cell.data('lhp_id', classData.lhp_id); // Store ID for attendance check
								   
								   // Add click handler - use closure to capture classData
								   $cell.on('click', (function(info) {
									   return function() {
										   // Set basic info in tab 1
										   $('#modal-class-name').text(info.tenlop);
										   $('#modal-class-name-detail').text(info.tenlop);
										   $('#modal-teacher').text(info.giangvien || 'Đang tải...');
										   $('#modal-schedule').text('Thứ ' + info.thu + ' ' + info.ngay + ', Tiết ' + info.tiet);
										   $('#modal-room').text(info.phong);
										   $('#modal-student-count').text(info.soluong);
										   $('#modal-attendance-status').html('<i class="fa fa-spinner fa-spin"></i> Đang tải...');
										   $('#modal-absent-list').html('<p class="text-muted text-center"><i class="fa fa-spinner fa-spin"></i> Đang tải...</p>');
										   $('#absent-count').text('0');

										   // Set up action buttons
										   $('#btn-download-students').off('click').on('click', function() {
											   if (info.lhp_id) window.open('/gv/danh-sach-lop-excel/' + info.lhp_id, '_blank');
										   });
										   $('#btn-view-attendance').off('click').on('click', function() {
											   if (info.lhp_id) window.open('/admincp/diem-danh/' + info.lhp_id, '_blank');
										   });
										   
										   // Show modal
										   $('#classDetailModal').modal('show');
										   
										   // Load additional data via AJAX if lhp_id is available
										   if (info.lhp_id) {
											   // Get current week from URL
											   var urlParams = new URLSearchParams(window.location.search);
											   var tuan = urlParams.get('tuan') || '';
											   
											   // Load student list and attendance status
											   $.ajax({
												   url: '/admincp/api/lophocphan/' + info.lhp_id + '/details',
												   method: 'GET',
												   data: {
													   thu: info.thu,
													   tuan: tuan
												   },
												   success: function(response) {
													   // Update attendance status
													   if (response.diemdanh) {
														   $('#modal-attendance-status').html('<span class="label label-success">Đã điểm danh</span>');
													   } else {
														   $('#modal-attendance-status').html('<span class="label label-default">Chưa điểm danh</span>');
													   }
													   
													   // Count absent students
													   var absentStudents = [];
													   if (response.sinhvien && response.sinhvien.length > 0) {
														   absentStudents = response.sinhvien.filter(function(sv) {
															   return sv.trangthai !== 'Có mặt';
														   });
													   }
													   
													   // Update absent count badge
													   $('#absent-count').text(absentStudents.length);
													   
													   // Update absent students list (Tab 3)
													   if (absentStudents.length > 0) {
														   var html = '<table class="table table-striped table-condensed"><thead><tr><th>STT</th><th>MSSV</th><th>Họ tên</th><th>Trạng thái</th><th>Thời điểm</th></tr></thead><tbody>';
														   $.each(absentStudents, function(idx, sv) {
															   var statusBadge = '';
															   if (sv.trangthai === 'Vắng') {
																   statusBadge = '<span class="label label-danger">Vắng</span>';
															   } else if (sv.trangthai === 'Vắng có phép') {
																   statusBadge = '<span class="label label-primary">Vắng có phép</span>';
															   } else if (sv.trangthai === 'Đi trễ') {
																   statusBadge = '<span class="label label-warning">Đi trễ</span>';
															   }
															   html += '<tr><td>' + (idx + 1) + '</td><td>' + sv.masv + '</td><td>' + sv.hoten + '</td><td>' + statusBadge + '</td><td>' + (sv.thoidiem || '') + '</td></tr>';
														   });
														   html += '</tbody></table>';
														   $('#modal-absent-list').html(html);
													   } else {
														   $('#modal-absent-list').html('<div class="alert alert-success text-center"><i class="fa fa-check-circle"></i> Không có sinh viên vắng</div>');
													   }
													   
													   // Update all students list (Tab 1)
													   if (response.all_students && response.all_students.length > 0) {
														   var allHtml = '<table class="table table-striped table-condensed"><thead><tr><th>STT</th><th>MSSV</th><th>Họ tên</th><th>Giới tính</th><th>Ngày sinh</th><th>Điện thoại</th><th>Thao tác</th></tr></thead><tbody>';
														   $.each(response.all_students, function(idx, sv) {
															   var ngaysinh = sv.ngaysinh ? sv.ngaysinh : '';
															   var dienthoai = sv.dienthoai ? sv.dienthoai : '';
															   var genderIcon = '';
															   if (sv.gioitinh == 1 || sv.gioitinh == 'Nam') {
																   genderIcon = '<i class="fa fa-mars text-primary"></i> Nam';
															   } else if (sv.gioitinh == 0 || sv.gioitinh == 'Nữ') {
																   genderIcon = '<i class="fa fa-venus text-danger"></i> Nữ';
															   } else {
																   genderIcon = '';
															   }
															   
															   var detailLink = '<a href="/ctsv/quan-ly-sinh-vien/' + sv.masv + '/xem" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-search"></i></a>';
															   
															   allHtml += '<tr><td>' + (idx + 1) + '</td><td>' + sv.masv + '</td><td>' + sv.hoten + '</td><td>' + genderIcon + '</td><td>' + ngaysinh + '</td><td>' + dienthoai + '</td><td>' + detailLink + '</td></tr>';
														   });
														   allHtml += '</tbody></table>';
														   $('#modal-all-students-list').html(allHtml);
													   } else {
														   $('#modal-all-students-list').html('<div class="alert alert-info text-center"><i class="fa fa-info-circle"></i> Không có sinh viên</div>');
													   }
												   },
												   error: function() {
													   $('#modal-attendance-status').html('<span class="label label-danger">Lỗi tải dữ liệu</span>');
													   $('#modal-absent-list').html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Không thể tải danh sách</div>');
												   }
											   });
										   } else {
											   $('#modal-attendance-status').html('<span class="label label-info">Không có thông tin</span>');
											   $('#modal-absent-list').html('<div class="alert alert-info"><i class="fa fa-info-circle"></i> Không có thông tin lớp học phần</div>');
										   }
									   };
								   })(classData));
							   });
						   }
					   });
				   });
			   });
		   });
		   
		   console.log('Total cells matched:', cellsMatched);
		   
		   // CHECK ATTENDANCE STATUS
		   var performAttendanceCheck = function() {
			   var lhp_ids = [];
			   $.each(window.classInfo || {}, function(t, classes) {
				   $.each(classes, function(k, c) {
					   if (c.lhp_id) lhp_ids.push(c.lhp_id);
				   });
			   });
			   lhp_ids = [...new Set(lhp_ids)]; // Unique IDs
			   
			   if (lhp_ids.length === 0) return;
			   
			   // Calculate start/end date of current week (approximate from PHP passed date or similar)
			   // Simplification: We need dates for the query.
			   // In the PHP loop, we calculated 'ngay' for each class. 
			   // We can find min and max date from classInfo.
			   
			   var minDate = null;
			   var maxDate = null;
			   
			   // Helper to parse d/m/Y to Date object
			   function parseDate(dateStr) {
				   var parts = dateStr.split('/');
				   return new Date(parts[2], parts[1] - 1, parts[0]);
			   }
			   
			   function formatDate(date) {
				   var d = new Date(date),
					   month = '' + (d.getMonth() + 1),
					   day = '' + d.getDate(),
					   year = d.getFullYear();

				   if (month.length < 2) month = '0' + month;
				   if (day.length < 2) day = '0' + day;

				   return [year, month, day].join('-');
			   }

			   $.each(window.classInfo || {}, function(t, classes) {
				   $.each(classes, function(k, c) {
					   if (c.ngay) {
						   var d = parseDate(c.ngay);
						   if (!minDate || d < minDate) minDate = d;
						   if (!maxDate || d > maxDate) maxDate = d;
					   }
				   });
			   });
			   
			   if (!minDate || !maxDate) return;
			   
			   $.ajax({
					url: '{{ route("ad.api.checkAttendance") }}',
					method: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						lhp_ids: lhp_ids,
						start_date: formatDate(minDate),
						end_date: formatDate(maxDate)
					},
					success: function(response) {
						// Response: [{idlop: 123, ngay: "2021-12-27"}, ...]
						if (response && response.length > 0) {
							$.each(response, function(idx, item) {
								// Find cells with this lhp_id
								// We used .data('lhp_id') earlier
								var dateStr = item.ngay.split(' ')[0]; // ensure just date part
								
								// We need to match precise date if possible, but for now matching ID is good 
								// if we assume unique class per week per ID.
								// Better: iterate classes to find match.
								
								// Find all cells with this ID
								// Since we stored data('lhp_id'), we can filter
								// This might be slow if many cells, but acceptable.
								
								// Optimization: We know the ID.
								// Using jQuery filter
								$('td').filter(function() {
									return $(this).data('lhp_id') == item.idlop;
								}).each(function() {
									// Double check date if strictly needed, but lhp_id + week context usually unique enough for weekly view
									// But lhp_id stays same across weeks? Yes.
									// So we MUST check date match or assume the view is for ONE week.
									// The view IS for one week.
									// But "ngay" in item must match the "ngay" we calculated for that class.
									
									// We don't have date on the cell easily unless we add it. 
									// BUT, we know this view displays ONLY the current selected week.
									// And the API returned attendance for "lhp_ids" within "start_date" and "end_date" (which covers this week).
									// So if we get a record for this LHP_ID in this date range, it means it was attended THIS WEEK.
									// (Assuming one session per week per LHP ID, or if multiple, the API returns specific dates).
									// For strictness: compare item.ngay with class info if possible.
									
									if ($(this).find('.attendance-check').length === 0) {
										$(this).append('<span class="attendance-check"><i class="fa fa-check-circle"></i></span>');
									}
								});
							});
						}
					}
			   });
		   };
		   
		   performAttendanceCheck();
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->

@stop