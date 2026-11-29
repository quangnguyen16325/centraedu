
<?php
if (session()->get('emailgv') == null){
?>
	@extends('gv.master')
	<?php
}else{
?>
	
<?php	
}
?>
@section('content')
<!-- page content -->
  <!-- top tiles -->
  <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  ?>
<style>
body{background:#fff}
</style>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      
        <div class="col-md-7">
			<h2>Thống kê giờ giảng
			</div>
			<div class="col-md-5 row">
			
				
			</div>
			
			
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
		<!--
    	<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			 - Tổ Đào tạo thông báo, giảng viên tham gia giảng dạy học kỳ 1 năm học 2019-2020, vui lòng nhập điểm trước ngày <b>13/01/2020</b> để Khoa thực hiện xét học vụ đúng thời gian theo quy định. GV có thể nhập điểm tại <a href="/gv/lophp">đây</a>.
			  <br/>Tổ Đào tạo nhờ GV thông báo giúp cho sinh viên về thời gian nộp học phí HK2 năm học 2019-2020. Sau thời gian quy định, những sinh viên chưa nộp học phí sẽ bị loại khỏi danh sách các lớp học phần.
					<ul>
						<li>Thứ 3, ngày 07/01/2020 (đối với sinh viên khóa 17, 18)</li>
						<li>Thứ 3, ngày 11/02/2020 (đối với sinh viên khóa 19)</li>
					</ul>
				
			  
			</div>-->
    
        </p>
		<style>
		#datatable-buttons {width: 100% !important}
		.btn-group {display:none }
		.table td:nth-child(17) {background-color: #c2e2ec}
		</style>
		
		
		<?php
		$weekday = date("l");
		$weekday = strtolower($weekday);
		switch($weekday) {
			case 'monday':
				$weekday = 'Hai';
				break;
			case 'tuesday':
				$weekday = 'Ba';
				break;
			case 'wednesday':
				$weekday = 'Tư';
				break;
			case 'thursday':
				$weekday = 'Năm';
				break;
			case 'friday':
				$weekday = 'Sáu';
				break;
			case 'saturday':
				$weekday = 'Bảy';
				break;
			default:
				$weekday = 'CN';
				break;
		}
		
			
			?>
			
		
		
		
<table id="datatable-buttons2" class="table table-striped jambo_table bulk_action">
		
          <thead>
          <tr>
            <th class="" style="vertical-align: middle" rowspan="2">STT</th>
            <th rowspan="2" style="border-left: solid 1px #ababab;vertical-align: middle" colspan="2">HỌ  TÊN 
GIẢNG VIÊN</th>
<th rowspan="2" style="border-left: solid 1px #ababab;vertical-align: middle" >Chức danh</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2" >Tên lớp học phần</th>
            <th style="width:120px;border-left: solid 1px #ababab;vertical-align: middle; text-align:center;" rowspan="2" align="center">Số SV</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle; text-align:center" colspan="2" align="center">SỐ TIẾT</th>
            <th style="vertical-align: middle;  text-align:center"  colspan="4" align="center">HỆ SỐ TĂNG THÊM 			</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2">TỔNG HỆ SỐ		</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2">SỐ TIẾT QUI ĐỔI</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" style="margin-top: 50%;" rowspan="2">GHI CHÚ
		
</th>
            
          </tr>
          
          <tr>
            
            <th style="border-left: solid 1px #ababab; vertical-align: middle; text-align:center" >Lý thuyết</th>
            <th style="vertical-align: middle; text-align:center" >Thực hành</th>
			
            <th style="border-left: solid 1px #ababab;vertical-align: middle; text-align:center" >Chức danh</th>
			<th style="vertical-align: middle; text-align:center" >Đơn vị<br/> công tác	</th>
			<th style="vertical-align: middle; text-align:center" >Ban đêm,<br/> ngoài giờ	</th>
			<th style="border-right: solid 1px #ababab;vertical-align: middle; text-align:center" >Lớp đông / TA</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php 
		  $doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
			$hocphanId = explode(",", $doan->values);
			$doan2 = DB::table('table_hocphan_loai')->select('values')->where('type','7')->first();
			$hocphan_doantotnghiep_id = explode(",", $doan2->values);
			
			$stt=1;$ten = ""; $tong = 0; $lhp_array = array();?>
            @foreach($dsLophp as $item)
			
			
			<?php
			
			//THAY _
			$item->tenlop = str_replace("_", "", $item->tenlop);
			$item->tenlop = str_replace("*", " (CĐ)", $item->tenlop);

			//KIEM TRA LOAI CAC HOC PHAN KHAC RA
			$tenlop = $item->tenlop."_".$item->id_gv;
			
			//---------------------------------------------------BO RA
			//BO NHAP MON NGANH
			if(isset($item->id_hocphan) && $item->id_hocphan == 10) continue;
			
			//BO QUA LICH SINH HOAT LOP VA SEMINAR
			if (isset($item->id_hocphan) && ($item->id_hocphan == 166 || $item->id_hocphan == 167)) continue;
			
			//LOAI BO TEN CAC LOP TRUNG NHAU
			if(!in_array($tenlop, $lhp_array)){
				$lhp_array[] = $tenlop;
			}else{
				continue;
			}
			
			
			//THAM SO
			$heso = 1;
			$tonggio = 0;
			
			$phu = 0;
			//ĐẾM SỐ LƯỢNG SV
			$soluong = 0;
			if ($item->lhp_id == "lopsh"){
				$soluongnhaphoc = DB::select("SELECT COUNT(id) AS soluong FROM table_sinhvien  WHERE lopsh_id = ".$item->id);					
				$soluonghocvu = DB::select("SELECT COUNT(id) AS soluong FROM table_sinhvien AS a, table_hocvu_ketqua AS b WHERE  trangthai = 0 AND a.masv = b.masv AND a.lopsh_id = ".$item->id);
				$soluong = $soluongnhaphoc[0]->soluong - $soluonghocvu[0]->soluong;
				$soluong.= "<span style='line-height: inherit;font-style: italic;' title='Số sinh viên nhập học đầu năm là: ".$soluongnhaphoc[0]->soluong.". Số sinh viên bị xử lý học vụ là: ".$soluonghocvu[0]->soluong."'> (".$soluonghocvu[0]->soluong.")</span>";
			}else{	
			
			//	$soluong = DB::select("select id from `table_svlophocphan`  where idlop = ".$item->id." and `trangthai` = 0 ");	
				$tenlop = str_slug($tenlop);			
				$soluong = 0;
				
				if (\App\Helpers\CacheHelper::exists('giogiang/'.$nhHienhanh["id"].'_'.$nhHienhanh["hocky"].' '.$tenlop.'.json')){
					$soluong = json_decode(\App\Helpers\CacheHelper::getRaw('giogiang/'.$nhHienhanh["id"].'_'.$nhHienhanh["hocky"].' '.$tenlop.'.json'));
				}
				echo $soluong;
				
			//	$soluong = 0;
				//NEU LA DO AN
				/*
				$hocphanId = array(17,32,48,66,87,5,29,40,57,72,84,98,102, 116, 118, 53);
				if(in_array($item->id_hocphan, $hocphanId)){
					$soluong = DB::select("select `table_svlophocphan`.`masv` from `table_svlophocphan` where `table_svlophocphan`.`idlop` = ".$item->id."  group by `table_svlophocphan`.`masv`");
					$soluong = count($soluong);
				}
						
				//NEU LA LOP THUC HANH
				if ($item->lhp_id != ""){
					$soluong = DB::select("select `table_svlophocphan`.`masv` from `table_svlophocphan` where `table_svlophocphan`.`idlop` = ".$item->id."  group by `table_svlophocphan`.`masv`");
					$soluong = count($soluong);
				}
				
				//NEU LA LOP CAO DANG
				if (strpos($item->tenlop, '*') !== false){
					$soluong = DB::select("select `table_svlophocphan`.`masv` from `table_svlophocphan` where `table_svlophocphan`.`idlop` = ".$item->id."  group by `table_svlophocphan`.`masv`");
					$soluong = count($soluong);
				}
				*/
				
				/*
				$soluonghocvu = DB::select("SELECT COUNT(*) AS soluong FROM table_hocvu_ketqua AS a, table_svlophocphan AS b WHERE a.masv = b.masv AND b.trangthai = 0 AND b.idlop = ".$item->id);					
				
				$soluonghocvu = $soluonghocvu[0]->soluong;
				
				
				$soluong = $soluong - $soluonghocvu;
				*/
				
			}
			
			?>
              <tr class="even pointer">
                <td align="center">
				
				{!! $stt++ !!}
				
				</td>
				<td  style="border-left: solid 1px #ddd;">{!! $item->hodem !!}</td>
				<td title="<?php echo $tenlop;?>">{!! $item->ten !!}</td>
				<td style="border-left: solid 1px #ddd;"align="center">{!! $item->chucdanh !!}</td>
			
				<td style="border-left: solid 1px #ddd;"title="{!! $item->tenlop !!} ({!! $item->soTC !!}TC)" class=" ">{!! $item->tenlop !!} 
				
				</td>
			
                <td style="border-left: solid 1px #ddd;"align="center">
				
				<?php
				if(in_array($item->lhp_id, $hocphanId)){
					if(in_array($item->lhp_id, $hocphan_doantotnghiep_id)){						
						echo $soluong. " đề tài TN";
					}else{
						$temp = explode("-", $soluong);
						if (count($temp) > 1){
							if ($temp[0] != 0){
							echo "".$temp[0] ." nhóm >2sv";
							}
							if ($temp[1] != 0){
							echo "<br/>" . $temp[1]." nhóm 1sv";
							}
						}
					}
					
				}else{
					
					echo $soluong;
				}
				
				?>
				</td>
                <td style="border-left: solid 1px #ddd;" align="center">
				<?php 
				if($item->lhp_id == null){
					if ($item->soTC == 3) {
						
						
						//XEM CO TIET THUC HANH KHONG
						if ($item->trongso == '0.6') {
							echo 45;
							$tonggio = 45;
						}else{
							echo 30;
							$tonggio = 30;
						}
					}
					if ($item->soTC == 2) {
						if ($item->trongso == '0.6') {
							echo 30;
							$tonggio = 30;
						}else{
							echo 22.5;
							$tonggio = 22.5;
						}
					}
					if ($item->soTC == 1) {
						if ($item->trongso == '0.6') {
							echo 15;
							$tonggio = 15;
						}else{
							echo 7.5;
							$tonggio = 7.5;
						}
					}
					
				}
				else if ($item->lhp_id == "lopsh"){
					echo 22.5;
					$tonggio = 22.5;
				}
				?>				
				</td>
                <td align="center">
				<?php 
				if($item->lhp_id != null){
					
			
					if($item->lhp_id != null){
						if(in_array($item->lhp_id, $hocphanId)){
						}else{
							if ($item->soTC == 3) {
								if ($item->trongso == '0.6') {
									echo 30;
									$tonggio = 30;
								}else{
									echo 15;
									$tonggio = 15;
								}
							}
							if ($item->soTC == 2) {
								$tonggio=15;
								echo 15;
							}
							if ($item->soTC == 1) {
								$tonggio = 15;
								echo 15;
							}
						}
					}
				}
				?>	
				</td>
				<td style="border-left: solid 1px #ddd;"></td>
                
                <td></td>
                <td></td>
                
                <td style="border-right: solid 1px #ddd;"align="center">
				<?php 
				//CAC HOC PHẦN KHÔNG CÓ TIẾNG ANH
				if(in_array($item->lhp_id, $hocphan_doantotnghiep_id)){
					$heso+= 0.5;
						echo 0.5;
				}else if (strpos($item->tenlop, 'Tiếng anh') !== false || strpos($item->tenlop, 'Tiếng Anh') !== false) {
					if ($soluong > 50) {
						$heso+= 0.4;
						echo 0.4;
					}else if ($soluong > 35) {
						$heso+= 0.2;
						echo 0.2;
					}
				}else{
					if ($item->lhp_id == "lopsh"){
					}else if ($soluong > 80) {
						$heso+= 0.5;
						echo 0.5;
					}else if ($soluong > 70) {
						$heso+= 0.4;
						echo 0.4;
					}else if ($soluong > 60) {
						$heso+= 0.3;
						echo 0.3;
					}else if ($soluong > 50) {
						$heso+= 0.2;
						echo 0.2;
					}else if ($soluong > 40) {
						$heso+= 0.1;
						echo 0.1;
					}
				}
				?>
				</td>

				<td align="center"><?php echo number_format($heso, 2, '.', ' ');?></td>
				<td align="center" style="font-weight:bold;"><?php 
				if($item->lhp_id != null){
					if(in_array($item->lhp_id, $hocphanId)){
						if(in_array($item->lhp_id, $hocphan_doantotnghiep_id)){
							$tong+=$soluong*15*$heso;
							echo $soluong*15*$heso;
						}else{
							$temp = explode("-", $soluong);
							if (count($temp)>1){
								$soluong = $temp[0]*1.2 + $temp[1];
							}
							$tong+=$soluong*0.8;
							echo $soluong*0.8;
						}
					}else{
						$tong+= $tonggio*$heso  + $phu;
						echo $tonggio*$heso  + $phu;
					}
				}else{
					$tong+= $tonggio*$heso  + $phu;
						echo $tonggio*$heso  + $phu;
				}
				
				
				?></td>
				<td>
				<?php
				
				if ($item->id_gv2 != null && is_numeric($item->id_gv2)){
					if ($item->id_gv != $item->id_gv2){
					
						$gv = DB::select( "SELECT * from table_giangvien WHERE id = ?", [$item->id_gv2]);
						if (count($gv) > 0){
							if ($gv[0]->hodem." ".$gv[0]->ten == $item->hodem." ".$item->ten){
								$gv = DB::select( "SELECT * from table_giangvien WHERE id = ?", [$item->id_gv]);
								echo "Dạy cùng ".$gv[0]->chucdanh. " ".$gv[0]->hodem." ".$gv[0]->ten;
							}else{
								echo $gv[0]->chucdanh. " ".$gv[0]->hodem." ".$gv[0]->ten;
							}
						}
		
					?>
					<?php
					}
				}
				?>
				</td>
				
				
              </tr>
            @endforeach
			<tr>
				<td></td>
				<td colspan="4">
				<b>Tổng tiết qui đổi			</b>

				</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td align="center"><?php echo $tong;?></td>
				<td>
				
				</td>
			</tr>
          </tbody>
        </table>
		
		<div class="alert alert-info" role="alert">Khi gặp thắc mắc liên quan đến khối lượng, Quý thầy cô vui lòng liên lạc với chuyên viên Văn Vũ Ngọc Hân - Phòng Đào tạo <i>02363667113</i> hoặc zalo <i>0905334568</i></div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
	
	
	 function thugon(){
		 if ($(".more").html() == "-"){
			 $(".more").addClass("btn-success");
			 $(".more").removeClass("btn-warning");
			 $(".more").html("+");
			 $(".table tr:nth-child(1)>th:nth-child(7)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(7)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(6)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(8)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(9)").hide();
			 $(".table td:nth-child(15)").hide();
			 $(".table td:nth-child(12)").hide();
			 $(".table td:nth-child(13)").hide();
			 $(".table td:nth-child(14)").hide();
		 }else{
			 $(".more").addClass("btn-warning");
			 $(".more").removeClass("btn-success");
			 $(".more").html("-");
			 $(".table tr:nth-child(1)>th:nth-child(7)").show();
			 $(".table tr:nth-child(2)>th:nth-child(7)").show();
			 $(".table tr:nth-child(2)>th:nth-child(6)").show();
			 $(".table tr:nth-child(2)>th:nth-child(8)").show();
			 $(".table tr:nth-child(2)>th:nth-child(9)").show();
			 $(".table td:nth-child(15)").show();
			 $(".table td:nth-child(12)").show();
			 $(".table td:nth-child(13)").show();
			 $(".table td:nth-child(14)").show();
		 }
	 }

	 
	  $(document).ready(function(){
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = "?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = "?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
  </script>


  <!-- /top tiles -->
<!-- /page content -->
@stop