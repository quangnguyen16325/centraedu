	<?php
	 $namhoc22 = "";
	$hocky = "";
	$hocky_hienhanh = json_decode(\App\Helpers\CacheHelper::getRaw("config/namhh3.json"));
	foreach ($hocky_hienhanh as $h){				
		if($h->email == $email){
			$namhoc22 = $h->namhoc;
			$hocky = $h->hocky;
			break;
		}
	}
	
	
	$nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  
  
  if (isset($_GET['tuan'])){
	  $tuanhientai = $_GET['tuan'];
  }
  $tuanhientai2 = $tuanhientai;
  
	  ?>
			<!-- top tiles -->
			 <div class="col-md-12 col-sm-12 col-xs-12">
				<div class="x_panel">

					<div class="x_title">
					
					<center><div class="tuan_<?php echo $tuanhientai;?> alert alert-success" role="alert" style="text-align:center;margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;"><center>Tuần <?php echo $tuanhientai2+1;?></center> </div></center>
					
					</div>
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
						<li<?php echo $bonus;?>><a href=""><?php echo $n->tenlop;?> - <?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y');?> <br/>tại phòng {!! $n->tenphong !!} Thứ {!! $n->thu !!} <?php echo $n->tiet;?></a> 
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
						$max_tiet = 9;
						
						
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
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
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
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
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
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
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
												
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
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
												
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
												echo "<td class='color' style='background: #".$bg[$bg_select]." !important' rowspan='".$rowspan."'><h2>".$item->tenlop."</h2>".$item->phong."</td>";
												$hang++;
												$bg_select++;
												$thu7 = true;
												
											}else if ($i >$tietbd && $i<=$tietketthuc){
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
												
												
												$item->phong = $item->phong == "(Chọn)" ? "Link trên elearning" : $item->phong;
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
					
				</table>
			</div>
			</div>

		
		
	</div>


        <!-- /top tiles -->

    <!-- /page content -->
