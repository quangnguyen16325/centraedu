
@extends('gv.master')

@section('content')


<!-- page content -->
  <!-- top tiles -->
  
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp học phần
			<?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
              @if (Session::get('hocky')==1)
              @php
                  $hk1 = "Học kỳ 1";
              @endphp
              @elseif (Session::get('hocky')==2)
              @php
                  $hk2 = "Học kỳ 2";
              @endphp

              @elseif (Session::get('hocky')==3)
              @php
                  $hk3 = "Học kỳ hè";
              @endphp
              @endif
				{{$hk1}}{{$hk2}}{{$hk3}}
				
            @if (!empty($namhoc) && count($namhoc) > 0)
              @foreach ($namhoc as $item)
                <?php
                $namhientai = "";
                
                if (Session::get('namhoc')==$item['id']){
                    echo "năm học ".$item['nambatdau'] ." - ". $item['namketthuc'];
					break;
				}
				?>
              @endforeach
            @endif
          
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
		<?php

		
		// COVID data logic removed
		
		?>
        </p>
		<style>
		#datatable-buttons {width: 100% !important}
		.btn-group {display:none }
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
		$cotiet = false;
		
		if (!empty($dsLophp) && is_array($dsLophp)) {
		foreach($dsLophp as $item){
			if ($item->thu == $weekday) { 
				$cotiet = true;
				break;
			}
		}
		}
			
			
			if ($cotiet){ ?>
			<div class="alert alert-success">
		  <strong>Quản lý lớp học phần ngày hôm nay (Tuần <?php echo $tuanhientai;?>)</strong> 
		</div>
		
		
		
        <table id="datatable-buttons2" style="background: #FFF" class="table table-striped jambo_table bulk_action">
		
          <thead>
          <tr>
            <th class="hidden-xs" style="text-align:center">STT</th>
            <th>Lớp học phần</th>
            <!--<th class="hidden-xs" style="text-align:center">SL</th>-->
            <th>Thời khóa biểu</th>
            <th class="hidden-xs" >Trạng thái</th>
            <th colspan="2" align="center"><div style="text-align:center">Quản lý lớp</div></th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1;$ten = ""; $array_comat = array();
		  ?>
            @if (!empty($dsLophp) && count($dsLophp) > 0)
            @foreach($dsLophp as $item)
			<?php
			//$soluong = $item->soluong;
			//TUANTUAN
			$soluong = 0;
			//$soluong = 0;
			//23,27,29,31, 33,35,37,39
			//27->39
			//21->24, 27->33
			
			$item->tuan2 = $item->tuan;
			$down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			$item->tuan = str_replace(" ", "", $item->tuan);
			$item->tuan = Helper::convert_tuan($item->tuan);
			
			if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {	
			}else{
				continue;
			}
			
			$namhoc = session()->get("namhoc");
			$hocky = session()->get("hocky");
						
			if ($item->thu != $weekday) {
				continue;
			}
			
			if ($namhh->id != session()->get("namhoc") || $namhh->hocky != session()->get("hocky")){
				continue;
			}
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $num = $doanCountMap[$item->id] ?? 0;
			?>
              <tr class="even pointer">
                <td class="hidden-xs" align="center">
				
				{!! $stt++ !!}
				
				</td>
				
				<td class=" ">
											<?php
				
												$tenhientai = str_replace("_", "", $item->tenlop);
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){
													
													$item->tenlop = str_replace("_", "", $item->tenlop);
											?>
											
													
													<span <?php if (strpos($item->tenlop, 'Nhóm') !== false) echo "style='font-style:italic;'>&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-menu-right'></span";?>>{!! $item->tenlop !!}<span>
													
												
													</td>
											<?php				
												}else{
												?>
													</td>
												<?php					
												}
												
												//DAT TEN CHO CAI SAU
												$ten = $item->tenlop;
												
											?><?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
                <!--<td class="hidden-xs" align="center"><div style="text-align:center">{!! $soluong!!}</div></td>-->
                <td class=" "> <b>{!! $item->thu !!}</b> <?php echo $item->phong == "(Chọn)" ? "| <a href='https://elearning.vku.udn.vn'>Link trên elearning</a>" : "| ".$item->phong;?> | tiêt {!! $item->tiet !!} |<br/> {!! $item->tuan2 !!}</td>
                <td class="hidden-xs" >
				  <?php
					
					if ($item->id_hocphan == 166) {}else if ($item->tuan != ""){
							$tuanhientai2 = $tuanhientai;
							try{
								switch($item->thu){
									case "Hai": if (date('w')<1) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Ba": if (date('w')<2) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Tư": if (date('w')<3) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Năm": if (date('w')<4) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Sáu": if (date('w')<5) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Bảy": if (date('w')<6) $tuanhientai2 = (int)$tuanhientai-1; break;
								}
								
								
								
								$item->tuan = Helper::convert_tuan($item->tuan);
								
								
								$ahientai = explode(",".$tuanhientai.",", $item->tuan);
								
								if (count($ahientai)>1){
									
									$aaa = explode(",", $ahientai[1]);
									$down = count($aaa);
									
								}else{
									//LAST
									$last = explode(",", $item->tuan);
									if ($item->tuan != ","){
										$down = (int)$last[count($last)-1] - (int)$tuanhientai;
									}else{
										//$down = 100;
									}
									
								}
								
								if ($down == 0){
									
									$tuanhientai2++;
									$ahientai = explode($tuanhientai.",", $item->tuan);
									if (count($ahientai)>1){
										
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa) - 1;
										
									}else{
										//LAST
										$last = explode(",", $item->tuan);
										$down = (int)$last[count($last)-1] - (int)$tuanhientai - 1;
									}
								}
								
								if ($down <0){
									//echo "<b style='color: #008000'>Lớp đã kết thúc</b>";
								}else if ($down == 0){
									echo "Còn 1 buổi học cuối";
								}else{
									echo "Còn <b style='color: red'>".$down."</b> buổi học";
								}
							}
							catch(Exception $e) {
								
							}
					}	
					?>
				  </td>
                <?php
				if ($num > 0){
				?>
				<td align="center" id="diemdanh<?php echo $item->id;?>" class=" last">
					<a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh</button></a>
				</td>
				<td align="center" >
				<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
                </td>
				
				<?php }else if($item->id == 0){
					
				?>
				<td colspan="4" align="center"  style="vertical-align:middle">
					<a href="/gv/danh-sach-hoi-dong/<?php echo $item->ghichu;?>"><button class="btn btn-info">Xem danh sách sinh viên bảo vệ</button></a>
				</td>
				<?php }else{?>
				<td align="center" class=" last">
					<?php
					if ($item->id_hocphan == 166) {?>
					<a href="/chunhiem/hoplop" name="dslhp"><button type="button" class="btn btn-success">Quản lý họp lớp</button></span></a>
					<?php }else {
						if ($namhh->id != session()->get("namhoc") || $namhh->hocky != session()->get("hocky")){}else{
						?>
					<a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh</button></a><a href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" class="hidden-xs" name="dslhp"><button type="button" class="btn btn-success">Lịch trình</button></span></a>
					<?php 
						}
					} ?>
				</td>
				<td align="center" class="row last hidden-xs" style="padding-left:0px;">
				
				<div class="modal fade" id="email_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 
							$email_tv = implode('; ', $studentEmailMap[$item->id] ?? []);
							if ($email_tv) $email_tv .= '; ';
							
							?>
							<form action="#" method="post">
							
                          
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo lớp học phần ".$item->tenlop;?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					<div class="col-md-5"  style="padding:0">
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Gửi email</button>
					</div>
					<div class="col-md-5"  style="padding:0">
					  <div class="btn-group" style="display:block">
						<button type="button" class="btn btn-light dropdown-toggle" data-toggle="dropdown">
						Danh sách <span class="caret"></span></button>
						<ul style="margin:34px 0px 0px -30px" class="dropdown-menu" role="menu">
						  <li><a href="/gv/danh-sach-lop/<?php echo $item->id;?>">Bản in PDF</a></li>
						  <li><a href="/gv/danh-sach-lop-excel/<?php echo $item->id;?>">Excel</a></li>
						</ul>
					  </div>
					 </div>
				</td>
				
				<?php } ?>
				
				
              </tr>
			  
			 
            @endforeach
            @endif
          </tbody>
        </table>
		<?php
			}
			
			if ($cotiet){
			?>
			
		<div class="alert alert-warning">
		  <strong>Quản lý lớp học phần các ngày khác!</strong> 
		</div>
		<?php
			}
			?>
			
			
        <table id="datatable-buttons" style="background: #FFF" class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs" style="text-align:center">STT</th>
            <th>Lớp học phần</th>
            <!--<th class="hidden-xs" style="text-align:center">SL</th>-->
            <th>Thời khóa biểu</th>
            <th class="hidden-xs" style="text-align:center">Trạng thái</th>
			
            <th colspan="2" align="center"><div style="text-align:center">Quản lý lớp</div></th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=0; $ten ="";$id_hocphanhientai = ""; $id_hocphanhientai2 = ""; $id_hocphanhientai3 = ""; ?>
            @if (!empty($dsLophp) && count($dsLophp) > 0)
            @foreach($dsLophp as $item)
			<?php
				
			  //TUANTUAN
				//$soluong = $item->soluong;
				$soluong = 0;
			  
			  $down = -1;
			
			if (!isset($item->tuan2)){
				$item->tuan2 = $item->tuan;
			}
			
						
			$item->tuan = str_replace(", ", ",", $item->tuan);
			
			$item->tuan = Helper::convert_tuan($item->tuan);	
			
			//XOA KY TU DAU, KY TU CUOI ,
			if (!empty($item->tuan) && $item->tuan[0] == ","){
				$item->tuan = substr($item->tuan, 1); 
			}
			if (substr($item->tuan, -1) == ","){
				$item->tuan = substr($item->tuan, 0, -1); 
			}
			
			
			if ($item->thu == $weekday) {
				if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
			//		continue;
				}else{
					
				}
			}
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $num = $doanCountMap[$item->id] ?? 0;
			  
			  
			?>
			<?php
			
			if ($item->id_hocphan != $id_hocphanhientai2){
				if ($id_hocphanhientai2 != ""){
				?>
				<tr style="background: #ddddcb">
					<td colspan="8"></td>
				</tr>
			<?php
				}
				$id_hocphanhientai2 = $item->id_hocphan;
			}
			
			if (isset($item->lhp_id) && $item->lhp_id == null){
				if ($id_hocphanhientai3 != ""){
					if ($id_hocphanhientai2 == $id_hocphanhientai3){
					$stt++;
					}
				?>
				<tr style="background: #38acb2;">
					<td style="padding:2px" colspan="8">
					<?php
					
					
					?>
					
					</td>
				</tr>
			<?php
				}
				$id_hocphanhientai3 = $item->id_hocphan;
			}
			?>
			
              <tr class="even pointer" id="lop<?php echo $item->id;?>">
                <td style="vertical-align:middle" class="hidden-xs" align="center">
				<?php 
							
								$daco = true;
								if ($item->id_hocphan != $id_hocphanhientai){
									$stt++;
									
									echo $stt;
									$id_hocphanhientai = $item->id_hocphan;
								}else{
									//echo $ten."-".$tenhientai;
									$daco = false;
									echo $stt;
								}
								?>
								
				</td>
											<?php
				
												$tenhientai = str_replace("_", "", $item->tenlop);
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){
													
													$item->tenlop = str_replace("_", "", $item->tenlop);
											?>
											
													<td style="vertical-align:middle" class=" "><span <?php if (strpos($item->tenlop, 'Nhóm') !== false) echo "style='font-style:italic;'>&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-menu-right'></span";?>>{!! $item->tenlop !!}<span></td>
											<?php				
												}else{
													$item->tenlop = str_replace("_", "", $item->tenlop);
												?>
													<td style="vertical-align:middle" class=" "><span <?php if (strpos($item->tenlop, 'Nhóm') !== false) echo "style='font-style:italic;'>&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-menu-right'></span";?>>{!! $item->tenlop !!}<span></td>
												<?php					
												}
												
					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;
				?>
                <!--<td style="vertical-align:middle" class="hidden-xs" align="center">{!! $soluong !!}</td>-->
                <td style="vertical-align:middle" class=" ">
				<?php echo $item->thu != "_" ? "<b>".$item->thu."</b> | " : "";
				
				echo $item->phong == "(Chọn)" ? "<a href='https://elearning.vku.udn.vn'>Link trên elearning</a>" : $item->phong;
				
				
				
				echo $item->tiet != "_" ? " |<br/> Tiết ".$item->tiet : "";?>
				Tuần {!! $item->tuan2 !!} 
				<?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
				
				</td>
				 <td class="hidden-xs" style="text-align:center; vertical-align:middle" >
				  <?php
				   if ($item->tuan != ""){
							
							$tuanhientai2 = $tuanhientai;
							try{
								switch($item->thu){
									case "Hai": if (date('w')<1) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Ba": if (date('w')<2) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Tư": if (date('w')<3) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Năm": if (date('w')<4) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Sáu": if (date('w')<5) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Bảy": if (date('w')<6) $tuanhientai2 = (int)$tuanhientai-1; break;
								}
								
								$item->tuan = Helper::convert_tuan($item->tuan);
								
								$ahientai = explode(",".$tuanhientai.",", $item->tuan);
								
								if (count($ahientai)>1){
									
									$aaa = explode(",", $ahientai[1]);
									$down = count($aaa) - 1;
								}
								else{
									//LAST
									
									$last = explode(",", $item->tuan);
									$down = (int)$last[count($last)-1] - (int)$tuanhientai2;
								}
								
								
								if ($down == 0){
									
									$tuanhientai2++;
									$ahientai = explode($tuanhientai.",", $item->tuan);
									
									
									if (count($ahientai)>1){
										
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa) - 1;
									}
								}
								if ($down <0){
									//$stt--;
									if ($item->tuan == "") {
										
									}else{
										if ($item->tuan == ",") {
											
												
										}else{
											$temp = explode(",", $item->tuan);
											if (count($temp) > 2 && $down > 0){
												echo "Còn <b style='color: red'>".$down."</b> tuần";
												echo "<style>#diemdanh".$item->id." {display:none}</style><b style='color: #008000'>";
												
												echo $num > 0 ? "Thời gian hướng dẫn đã hết" : "Lịch đã kết thúc";
												
												echo "</b>";
											}else{
												echo "<style>#diemdanh".$item->id." {display:none}</style><b style='color: #008000'>Lịch đã kết thúc</b>";
											}
										}
									}
								}else if ($down == 0){
									//LAY TUAN CUOI CUNG
									
									$tam = explode(",",$item->tuan);
									
									if ($tam != null && count($tam) > 2){
										$ketqua = (int)$tam[count($tam)-1] - (int)$tuanhientai;
									}else if (count($tam) == 1){
									}else{
										echo "<style>#diemdanh".$item->id." {display:none}</style><b style='color: #008000'>Lớp đã kết thúc</b>";
									}
								}
								else{
									if (is_numeric($item->tuan)) {
									}else{
									//	echo "Còn <b style='color: red'>".$down."</b> buổi học";
									}
								}
							}
							catch(Exception $e) {
							}
					}	
					?>
				  </td>
                
				
				<?php
				if ($num > 0){
					if ($namhh->id != session()->get("namhoc") || $namhh->hocky != session()->get("hocky")){}else{
				?>
				<td align="center" class="hidden-xs">
				<a id="diemdanh<?php echo $item->id;?>" href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')" class="btn btn-light">Điểm danh</button></a>
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
                </td>
<td align="center" class="row last "  style="padding-left:0px;">
<div class="visible-xs" style="text-align:center">
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
</div>


				<div class="modal fade" id="email_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 
							$email_tv = implode(', ', $studentEmailMap[$item->id] ?? []);
							if ($email_tv) $email_tv .= ', ';
							?>
							<form action="#" method="post">
							
                          
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo lớp học phần ".$item->tenlop;?>
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					
					<div class="col-md-5" style="padding:0">
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Gửi mail</button>
					</div>
					<div class="col-md-5" style="padding:0">
					  <div class="btn-group" style="display:block">
						<button type="button" class="btn btn-light dropdown-toggle" data-toggle="dropdown">
						Danh sách <span class="caret"></span></button>
						<ul style="margin:34px 0px 0px -30px" class="dropdown-menu" role="menu">
						  <li><a href="/gv/danh-sach-lop/<?php echo $item->id;?>">Bản in PDF</a></li>
						  <li><a href="/gv/danh-sach-lop-excel/<?php echo $item->id;?>">Excel</a></li>
						</ul>
					  </div>
					 </div>
</td>
				
				
				
				<?php }
				}else if($item->id == 0){
					//BAO VE HOI DONG
				?>
				<td colspan="4" align="center"  style="vertical-align:middle">
					<a href="/gv/danh-sach-hoi-dong/<?php echo $item->ghichu;?>"><button class="btn btn-info">Xem danh sách sinh viên bảo vệ</button></a>
				</td>
				
				<?php
				}else{?>
				<td align="center" class=" last">
				<?php
				if (strpos($item->tenlop, 'NGHỈ') !== false) {
				}else{
					if ($item->id_hocphan == 166) {?>
					<a href="/chunhiem/hoplop" name="dslhp"><button type="button" class="btn btn-success">Quản lý họp lớp</button></span></a>
					<?php }else {
						if ($namhh->id != session()->get("namhoc") || $namhh->hocky != session()->get("hocky")){}else{
						?>
				<a id="diemdanh<?php echo $item->id;?>" href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')"  class="btn btn-light">Điểm danh</button></a>
				<a href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" name="dslhp" class="hidden-xs"><button type="button" class="btn btn-success">Lịch trình</button></a>
						<?php }
						} ?>
				
				<?php
				}
				?>
				
				<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="visible-xs-block btn btn-light">Gửi mail</button>
				</td>
				<td style="vertical-align:middle" align="center" class="row last hidden-xs"  style="padding-left:0px; min-width:180px">
				
				<div class="modal fade" id="email_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 
							$email_tv = implode(', ', $studentEmailMap[$item->id] ?? []);
							if ($email_tv) $email_tv .= ', ';
							
							?>
							<form action="#" method="post">
							
                          
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo lớp học phần ".$item->tenlop;?>
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					<div class="col-md-5" style="padding:0px">
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Gửi mail</button>
					</div>
					<div class="col-md-5" style="padding:0px">
					  <div class="btn-group" style="display:block">
						<button type="button" class="btn btn-light dropdown-toggle" data-toggle="dropdown">
						Danh sách <span class="caret"></span></button>
						<ul style="margin:34px 0px 0px -30px" class="dropdown-menu" role="menu">
						  <li><a href="/gv/danh-sach-lop/<?php echo $item->id;?>">Bản in PDF</a></li>
						  <li><a href="/gv/danh-sach-lop-excel/<?php echo $item->id;?>">Excel</a></li>
						</ul>
					  </div>
					 </div>
					  </td>
				
				<?php } ?>
				 
              </tr>
            @endforeach
            @endif
          </tbody>
        </table>
		
      </div>
    </div>
  </div>

  <script type="text/javascript">
   
	function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(5)').each(function() {
			  var $this = $(this);
			  var col = $this.index();
			  var html = $this.html();
			  var row = $(this).parent()[0].rowIndex; 
			  var span = 1;
			  var cell_above = $($this.parent().prev().children()[col]);

			  // look for cells one above another with the same text
			  while (cell_above.html() === html) { // if the text is the same
				span += 1; // increase the span
				cell_above_old = cell_above; // store this cell
				cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
			  }

			  // if there are at least two columns with the same value, 
			  // set a new span to the first and hide the other
			  if (span > 1) {
				// console.log(span);
				$(cell_above_old).attr('rowspan', span);
				$this.hide();
			  }
			  
			});
		  });
		}

      $(document).ready(function(){
		 SummerizeTable("#datatable-buttons");
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop
