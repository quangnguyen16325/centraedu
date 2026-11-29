@extends('admincp.ad_master')
@section('content')
<style>
    .gg-page { padding: 20px 0; }
    .gg-page .page-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 20px; }
    .gg-page .gradient-header { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); color: #fff; padding: 22px 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
    .gg-page .gradient-header h2 { font-size: 20px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px; }
    .gg-page .gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .gg-page .filter-bar { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 14px 24px; display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }
    .gg-page .filter-bar label { font-weight: 600; font-size: 13px; color: #64748b; margin: 0; }
    .gg-page .filter-bar select { border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 12px; font-size: 13px; background: #fff; color: #1e293b; }
</style>

<div class="col-md-12 col-sm-12 col-xs-12 gg-page">
    <div class="page-card">
        <div class="gradient-header">
            <div>
                <h2><i class="fa fa-clock-o"></i> Thống kê giờ giảng</h2>
                <div class="subtitle">Tổng hợp giờ giảng và hệ số qui đổi theo học kỳ</div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <button class="btn-toggle more" onclick="thugon()"><i class="fa fa-compress mr-1"></i> Thu gọn</button>
                <a href="?cache=true" class="btn-toggle" style="text-decoration:none;"><i class="fa fa-refresh mr-1"></i> Load Cache</a>
            </div>
        </div>
        <div class="filter-bar">
            <label><i class="fa fa-calendar mr-1"></i> Học kỳ:</label>
            <select class="hocky">
                <?php $hk1="";$hk2="";$hk3=""; if(!isset($_GET['hocky'])){ ?>
                @if ($nhHienhanh["hocky"]==1) @php $hk1="selected"; @endphp
                @elseif ($nhHienhanh["hocky"]==2) @php $hk2="selected"; @endphp
                @elseif ($nhHienhanh["hocky"]==3) @php $hk3="selected"; @endphp
                @endif
                <option {{$hk1}} value="1">Học kỳ 1</option>
                <option {{$hk2}} value="2">Học kỳ 2</option>
                <option {{$hk3}} value="3">Học kỳ hè</option>
                <?php }else{ ?>
                <option <?php if(isset($_GET['hocky'])&&$_GET['hocky']=="1") echo "selected"; ?> value="1">Học kỳ 1</option>
                <option <?php if(isset($_GET['hocky'])&&$_GET['hocky']=="2") echo "selected"; ?> value="2">Học kỳ 2</option>
                <option <?php if(isset($_GET['hocky'])&&$_GET['hocky']=="3") echo "selected"; ?> value="3">Học kỳ hè</option>
                <?php } ?>
            </select>
            <label><i class="fa fa-graduation-cap mr-1"></i> Năm học:</label>
            <select class="namhoc">
                <?php if(!isset($_GET['hocky'])){ $array=array(); ?>
                @foreach ($namhoc as $item)
                <?php if(!in_array($item['id'],$array)) $array[]=$item['id']; else continue; $namhientai=""; ?>
                @if ($nhHienhanh["id"]==$item['id']) @php $namhientai="selected"; @endphp
                @else $namhientai="";
                @endif
                <option {{$namhientai}} value="{!! $item['id'] !!}">Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}</option>
                @endforeach
                <?php }else{ $array=array(); ?>
                @foreach ($namhoc as $item)
                <?php if(!in_array($item['id'],$array)) $array[]=$item['id']; else continue;
                if(isset($_GET['namhoc'])&&$_GET['namhoc']!=null&&$_GET['namhoc']==$item['id']) $e="selected"; else $e=""; ?>
                <option <?php echo $e;?> value="{!! $item['id'] !!}">Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}</option>
                @endforeach
                <?php } ?>
            </select>
        </div>
        <div style="overflow:auto;">

		
			
		
		
		
        <table class="tbl">
          <thead>
          <tr>
            <th rowspan="2" style="width:4%">STT</th>
            <th rowspan="2" colspan="2">HỌ TÊN GIẢNG VIÊN</th>
            <th rowspan="2">Chức vụ</th>
            <th rowspan="2">Tên lớp học phần</th>
            <th rowspan="2" style="width:6%">Số SV</th>
            <th colspan="2">SỐ TIẾT</th>
            <th colspan="4">HỆ SỐ TĂNG THÊM</th>
            <th rowspan="2">TỔNG HỆ SỐ</th>
            <th rowspan="2">SỐ TIẾT QUI ĐỔI</th>
            <th rowspan="2">GHI CHÚ</th>
          </tr>
          <tr>
            <th>Lý thuyết</th>
            <th>Thực hành</th>
            <th>Chức danh</th>
            <th>Đơn vị công tác</th>
            <th>Ban đêm, ngoài giờ</th>
            <th>Lớp đông / TA</th>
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
					//dd($soluong);	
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
				
				if ($item->id_gv2 != null && $item->id_gv2 != "" && is_numeric($item->id_gv2)){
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
			<tr class="summary-row">
				<td></td>
				<td colspan="4"><b>Tổng tiết qui đổi</b></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td align="center" style="font-size:14px;"><?php echo number_format($tong, 1);?></td>
				<td></td>
			</tr>
          </tbody>
        </table>

      </div>
    </div>
  </div>

  <script type="text/javascript">
   
	 var collapsed = false;
	 function thugon(){
		 if (!collapsed){
			 collapsed = true;
			 $(".more").html('<i class="fa fa-expand mr-1"></i> Mở rộng');
			 $(".tbl tr:nth-child(1)>th:nth-child(7)").hide();
			 $(".tbl tr:nth-child(2)>th:nth-child(7)").hide();
			 $(".tbl tr:nth-child(2)>th:nth-child(6)").hide();
			 $(".tbl tr:nth-child(2)>th:nth-child(8)").hide();
			 $(".tbl tr:nth-child(2)>th:nth-child(9)").hide();
			 $(".tbl td:nth-child(15)").hide();
			 $(".tbl td:nth-child(12)").hide();
			 $(".tbl td:nth-child(13)").hide();
			 $(".tbl td:nth-child(14)").hide();
		 }else{
			 collapsed = false;
			 $(".more").html('<i class="fa fa-compress mr-1"></i> Thu gọn');
			 $(".tbl tr:nth-child(1)>th:nth-child(7)").show();
			 $(".tbl tr:nth-child(2)>th:nth-child(7)").show();
			 $(".tbl tr:nth-child(2)>th:nth-child(6)").show();
			 $(".tbl tr:nth-child(2)>th:nth-child(8)").show();
			 $(".tbl tr:nth-child(2)>th:nth-child(9)").show();
			 $(".tbl td:nth-child(15)").show();
			 $(".tbl td:nth-child(12)").show();
			 $(".tbl td:nth-child(13)").show();
			 $(".tbl td:nth-child(14)").show();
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