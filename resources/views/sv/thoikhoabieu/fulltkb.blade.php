@extends('sv.sv_master')
@section('content')

  <?php
  $nhHienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $nhHienhanh2->batdaunamhoc;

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

    <!-- page content -->
	<style>
	.color {background: #CCC; vertical-align: middle !important; text-align:center; padding: .75em;  padding: var(--space-sm);
	
-webkit-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
-moz-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);color: #FFF;  
}



.backgroundH {background: #f8ffdc}
th, td { 
                padding: 20px; 
                background-color:none; 
				
    vertical-align: middle !important;
            } 
table>tr:hover, table>tr>td:hover {
	background: none;
}
	.table>thead>tr>th {
    vertical-align: middle;
	}
	</style>
	<script>
	
	$(function() {
	
    var totalSeconds = <?php echo date("h") * 3600 + date("m") * 60 + date("s");?>;
    
	
    var colToGet = <?php echo $css;?>;

    var offsets = [];
    var skips = [1];

    function incrementOffset(index) {
        if (offsets[index]) {
            offsets[index]++;
        } else {
            offsets[index] = 1;
        }
    }

    function getOffset(index) {
        return offsets[index] || 0;
    }

    $("tr").each(function(rowIndex) {

        var thisOffset = getOffset(rowIndex);

        $(this).children().each(function(tdIndex) {

            var rowspan = $(this).attr("rowspan");

            if (tdIndex + thisOffset >= colToGet) {
                if(skips[rowIndex]) return false;
				
                 $(this).css("border-left", "solid 2px #e2f1a6");
                $(this).css("border-right", "solid 2px #e2f1a6");
                $(this).addClass("backgroundH");
                if (rowspan > 1) {
                    for (var i = 1; i < rowspan; i++) {
                        skips[rowIndex + i] = true;
                    }
                }

                return false;
            }

            if (rowspan > 1) {
                for (var i = 1; i < rowspan; i++) {
                    incrementOffset(rowIndex + i);
                }
            }
        });
    });
});
	</script>
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Thời khóa biểu <?php echo session()->get("hk");?> - Hôm nay là Thứ <?php echo  $weekday;?> - <a href="?tuan=<?php echo $tuanhientai2;?>">thuộc tuần học <?php echo $tuanhientai2;?></a></h2> 
					<a href="/sv/toan-bo-tkb/"><button style="float:right" class="btn btn-primary">Thời khóa biểu Mở rộng</button></a>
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
					
                   
				<?php
					if ($tuanhientai >=15 && $tuanhientai <=20){
					?>
					<div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					  Hiện nay là tuần học thứ <?php echo $tuanhientai?>.
					  Bạn chú ý thời gian học, một số lớp học phần đã kết thúc lớp.
					</div>
					<?php
					}
					?>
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
				
				$bg = json_decode(setting("app.bg_colors", "[\"335237\",\"4d5233\",\"523333\",\"334552\",\"335237\",\"334b52\",\"524833\",\"52334d\"]"), true);
				$bg_select = 0;
				
			?>
			<div class="row">
			<div class="col-md-4">
			<?php
			 if ($baonghi != null){
			  //KIEM TRA CO AI NGHI HOM NAY KHONG
			  echo '<h3 class="h3">Báo nghỉ</h3>';
			  echo "<ul> ";
				
				 foreach($baonghi as $n){
					 $bonus = "";
					 
					?>
					<li<?php echo $bonus;?>><a href="">Nghỉ <?php echo $n->tenlop;?> - <?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?> - <?php echo date_format(new DateTime($n->ngaybaonghi), 'd/m/Y');?></a> 
					<?php
						$timestamp = strtotime($n->ngaybaonghi);
						if (time() - $timestamp  < 172800){
					?>
					<img src="<?php echo env('CDN_URL');?>/images/new.gif" />
					<?php
						}
					?>
					</li>
				<?php
				 }
				 echo "</ul>";
			 }
			?>
			</div>
			<div class="col-md-4">
			<?php
			 if ($baobu != null){
			  //KIEM TRA CO AI NGHI HOM NAY KHONG
			  echo '<h3 class="h3">Báo bù</h3>';
			  echo "<ul> ";
				
				 foreach($baobu as $n){
					 $bonus = "";
					 
					?>
					<li<?php echo $bonus;?>><a href=""><?php echo $n->tenlop;?> - <?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y');?> <br/>tại phòng {!! $n->phong !!} Thứ {!! $n->thu !!} <?php echo $n->tiet;?></a> 
					<?php
						$timestamp = strtotime($n->ngaybaobu);
						if (time() - $timestamp  < 172800){
					?>
					<img src="<?php echo env('CDN_URL');?>/images/new.gif" />
					<?php
						}
					?>
					</li>
				<?php
				 }
				 echo "</ul>";
			 }
			?>
			</div>
			<div class="col-md-4">
			<?php
			 if ($monbitrung != null){
			  //KIEM TRA CO AI NGHI HOM NAY KHONG
			  echo '<h3 class="h3">Môn học bị trùng lịch</h3>';
			  echo "<ul> ";
				
				 foreach($monbitrung as $n){
					 $bonus = "";
					?>
					<li<?php echo $bonus;?>><a href=""><?php echo $n;?></a></li>
				<?php
				 }
				 echo "</ul>";
			 }
			?>
			</div>
			</div>
			
			</div>
			<div class="table-responsive">
			<table class="table table-striped  bulk_action">
				<thead>
					<tr>
						<th></th>
						<?php
						$i=0;
						foreach($week as $w){
							$i++;
							$p = 15;
							if ($i== count($week)){
								$p = 3;
							}
							echo "<th align=center width='".$p."%'><div style='text-align:center; text-transform:uppercase'>".$w."</div></th>";
						}
						?>
					</tr>
					
				</thead>
			
			 
				<?php 
				//TRUNG TIET
				
				
				//MAX: 
				
					$iii=0;
					$max_tiet = 10;
					
					
					foreach($lophocphan as $item){
					
						$item->tuan2 = "";
						
						
						
						$tiets = explode("->",$item->tiet);
						if (count($tiets) > 1){
							$max_tiet = $max_tiet > $tiets[1] ? $max_tiet : $tiets[1];
						}
						
						
					}
				
				$iiii=0;
				
				
				foreach ($lophocphan as $l){
					$l->tuan = Helper::convert_tuan($l->tuan);
				
					//XOA HET CAC PHAN KHONG CUNG TRONG TUAN
					
					
					if (strpos(",".$l->tuan.",", ",".$tuanhientai.",") !== false) {
						
					}else{
						unset($lophocphan[$iiii]);
						$iiii++;
						continue;
					}
					$iiii++;
				}
				
				$tkb_array = array();
				$lophocphan_copy = $lophocphan;
				$i=0;
				foreach($lophocphan_copy as $item){
					$tkb = $item->thu."_".$item->tiet;
					if (!in_array($tkb, $tkb_array)){
						$tkb_array[] = $tkb;
					}else{
						unset($lophocphan[$i]);  
					}
					$i++;
				}
				
				
				
				
					$khongcothu = true;
					for($i = 1; $i <= 10; $i++)
					{
						$hang = 0;
						
					?>
						<tr>
							<td align="center" style="font-weight:bold; width:4%; text-transform: uppercase">Tiết <?php echo $i?></td>
							
							<?php
							
							//CHECK THU 2
							$thu2 = false;
							
							foreach($lophocphan as $item){
								
								
								
								if ($item->thu == "Hai"){
									
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu2 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu2 = true;
										}
										
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu2 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu2 = true;
										}
									}
								}
							}
							
							if (!$thu2){
								echo "<td></td>";
							}
							
							//CHECK THU 3
							$thu3 = false;
							foreach($lophocphan as $item){
								
								
								if ($item->thu == "Ba"){
									
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu3 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu3 = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu3 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu3 = true;
										}
									}
								}
							}
							if (!$thu3){
								echo "<td></td>";
							}
							
							
							
							//CHECK THU 4
							$thu4 = false;
							foreach($lophocphan as $item){
								
								if ($item->thu == "Tư"){
									
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu4 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu4 = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu4 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu4 = true;
										}
									}
								}
							}
							if (!$thu4){
								echo "<td></td>";
							}
							
							//CHECK THU 5
							$thu5 = false;
							foreach($lophocphan as $item){
								
								if ($item->thu == "Năm"){
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu5 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu5 = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu5 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu5 = true;
										}
									}
								}
							}
							if (!$thu5){
								echo "<td></td>";
							}
							
							
							//CHECK THU 6
							$thu6 = false;
							foreach($lophocphan as $item){
								
								if ($item->thu == "Sáu"){
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu6 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu6 = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu6 = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$thu6 = true;
										}
									}
								}
							}
							if (!$thu6){
								echo "<td></td>";
							}
							
							//CHECK THU 7
							$thu7 = false;
							foreach($lophocphan as $item){
								
								if ($item->thu == "Bảy"){
									
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
	
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu7 = true;
											
										}else if ($i >$tietbd && $i<=$tietketthuc){
											$thu7 = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$thu7 = true;
											
										}else if ($i >$tietbd && $i<=$tietketthuc){
											$thu7 = true;
										}
									}
								}
							}
							if (!$thu7){
								echo "<td></td>";
							}
							
							//CHECK CN
							$cn = false;
							
							foreach($lophocphan as $item){
								
								if ($item->thu == "CN"){
									$chia = explode("->",$item->tiet);
									if (count($chia)>1){
										
										$tietbd = $chia[0];
										$tietketthuc = $chia[1];
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$cn = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$cn = true;
										}
										
									}else{
										$tietbd = $item->tiet;
										$tietketthuc = $item->tiet;
										$rowspan = $tietketthuc - $tietbd + 1;
										if ($i == $tietbd ){
											
											
											$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
											$hang++;
											$bg_select++;
											$cn = true;
											
										}else if ($i > $tietbd && $i<=$tietketthuc){
											$cn = true;
										}
									}
								}
							}
							if (!$cn){
								echo "<td></td>";
							}
							?>
						</tr>
					<?php
					}
					?>
				
			</table>
		</div>
		<div class="row">
			
			<div class="col-md-8">
			<?php
			if ($lopdoan != null){
			
				
				?>
			<div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			<center>
			<b>LỊCH GẶP HƯỚNG DẪN ĐỒ ÁN - THỰC TẬP</b>
			</center>
			
			
			<?php 
			$i = 0;
			$i0 = 0;
			foreach($lopdoan as $item){
				
				$item->tuan = str_replace(", ", ",", $item->tuan);
						$item->tuan = str_replace(" ", ",", $item->tuan);
						$item->tuan2 = $item->tuan;
						
						
						$item->tuan = Helper::convert_tuan($item->tuan);
						
						
						if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
							
						}else{
							
							continue;
						}
						
				$i0++;
			 $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			  
			$item->tenlop = str_replace("_", "", $item->tenlop);
			echo "<br/>- <b>".$i0.". ".$item->tenlop;
			?></b>: 
			Tuần {!! $item->tuan2 !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}
			
			
			<?php
			}
			}
			?>
			</div>
			</div>
			<div class="col-md-2">
			<u>Sáng</u><br>
			Tiết 1: 07h30<br>
			Tiết 2: 08h30<br>
			Tiết 3: 09h30<br>
			Tiết 4: 10h30<br>
			Tiết 5: 11h30<br>
			</div>
			<div class="col-md-2">
			<u>Chiều</u><br>
			Tiết 6: 13h00<br>
			Tiết 7: 14h00<br>
			Tiết 8: 15h00<br>
			Tiết 9: 16h00<br>
			Tiết 10: 17h00<br>
			<br>
			</div>
			
		
	  </div>
		
	</div>


        <!-- /top tiles -->

    <!-- /page content -->
@stop