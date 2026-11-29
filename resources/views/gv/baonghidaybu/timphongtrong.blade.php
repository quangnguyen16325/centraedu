@extends('gv.master')

@section('content')

  <?php
  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  $weekday = date("l");
	$weekday = strtolower($weekday);
	switch($weekday) {
		case 'monday':
			$weekday = 'Hai';
			$css = 2;
			break;
		case 'tuesday':
			$weekday = 'Ba';
			$css = 3;
			break;
		case 'wednesday':
			$weekday = 'Tư';
			$css = 4;
			break;
		case 'thursday':
			$weekday = 'Năm';
			$css = 5;
			break;
		case 'friday':
			$weekday = 'Sáu';
			$css = 6;
			break;
		case 'saturday':
			$weekday = 'Bảy';
			$css = 7;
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
                    <h2>Quản lý sử dụng phòng học - Học kỳ {!! $namhoc->hocky !!}, năm học {!! $namhoc->nambatdau !!} - {!! $namhoc->namketthuc !!}</h2>
				 <div class="clearfix"></div>
                </div>
					<center><div class="alert alert-success" role="alert" style="text-align:center;margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
					Tiết 1: <b>07h30</b> - Tiết 6: <b>13h00</b> - Tiết 10: <b>17h00</b>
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
				
				
				$ngaythu2 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+7*60*60;
				$ngaythu3 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+24*60*60+7*60*60;
				$ngaythu4 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+2*24*60*60+7*60*60;
				$ngaythu5 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+3*24*60*60+7*60*60;
				$ngaythu6 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+4*24*60*60+7*60*60;
				$ngaythu7 = $ngaybatdau2 + $tuanhientai *7* 24*60*60+5*24*60*60+7*60*60;
				$ngaycn = $ngaybatdau2 + $tuanhientai *7* 24*60*60+6*24*60*60+7*60*60;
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
				
					foreach($phong as $p){
				?>	
					<tr>
						<td colspan="6">
						$khongcothu = true;
						for($i = 1; $i <= 9; $i++)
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu2 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu2 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."<br/>(".$item->loaiphong.")</td>";
												$hang++;
												$bg_select++;
												$thu3 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu3 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu4 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu4 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu5 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu5 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu6 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu6 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu7 = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$thu7 = true;
											}
											else{
												
												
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
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$cn = true;
												
											}else if ($i > $tietbd && $i<=$tietketthuc){
												$cn = true;
											}
											else{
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
						</td>
					</tr>
					<?php
					
						?>
				
			</table>
		</div>
		
		<!--
			<div class="table-responsive">
			<table class="table table-striped jambo_table bulk_action">
				<thead>
					<tr>
						<th>Tiết</th>
						<?php 
						for($i = 1; $i <= 16; $i++)
						{?>
							<th rowspan="2" style="width: 5.5%;">Tiết <?php echo $i?></th>
						<?php
						}
						?>
					</tr>
					<tr>
						<th>Thứ/ Ngày</th>
					</tr>
				</thead>
				<tr>
				 <tr>
					<td class="first">
						Thứ 2<br>
						10/10/2020<br>
					</td>
					 <td class="color" align="center" colspan="2">
						
						Phòng: B205
					</td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				</tr>
			</table>
		</div>
		-->
	</div>


        <!-- /top tiles -->

    <!-- /page content -->
@stop