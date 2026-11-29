@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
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
			$weekday = 'Chủ nhật';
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
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê tình hình sử dụng phòng <?php echo $id;?>
          <small>

            <select class="hocky">
              <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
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
            </select>
            <!-- Năm học -->
            <select class="namhoc">
			<?php
			$array = array();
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
            </select>
          </small>
		  </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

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
        </p>
        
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
				
					//MAX: 
					$max_tiet = 9;
					foreach($lophocphan as $item){
						$tiets = explode("->",$item->tiet);
						if (count($tiets) > 1){
							$max_tiet = $max_tiet > $tiets[1] ? $max_tiet : $tiets[1];
						}
					}
					$khongcothu = true;
					for($i = 1; $i <=$max_tiet; $i++)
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
											echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2></td>";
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
				
			</table>
			
      </div>
	
   
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
				
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop