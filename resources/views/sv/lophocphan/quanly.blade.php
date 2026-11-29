@extends('sv.sv_master')
@section('content')

  <?php  
  $namhoc2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $namhoc2->batdaunamhoc;
	
	$ngaybatdau2 = strtotime($tuanbatdau2);
	$khoangcach2 = time() - $ngaybatdau2;
	$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  //TRUY VAN THOI GIAN KHOA HE THONG
  //$trangthai = json_decode(\App\Helpers\CacheHelper::getRaw('config/hocphi_khoahethong.json'));
  $trangthai = DB::select("SELECT thoigiankhoa, `except` FROM table_hocphi_thoigiankhoa WHERE namhoc = ".$namhoc2->id." AND hocky = ".$namhoc2->hocky);
  
  $thoigiankhoa = count($trangthai) > 0 ? strtotime($trangthai[0]->thoigiankhoa) : time();
  $except = count($trangthai) > 0 ? $trangthai[0]->except : '';
  
  ?>

    <!-- page content -->
	
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Các lớp học phần {!! $namhoc->hocky !!}, năm học {!! $namhoc->nambatdau !!} - {!! $namhoc->namketthuc !!}
					</h2>
                    <div class="clearfix"></div>
                </div>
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
        </div>
		
                <div class="x_content">
                    <p></p>
		<div class="alert alert-success">
		  <strong>Lịch học ngày hôm nay</strong> 
		</div>
		<div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
				<thead>
				<tr class="headings">
					<th class="column-title hidden-xs"># </th>
					<th class="column-title">Tên lớp học phần </th>
					<th class="column-title">Giáo viên</th>
					<th class="column-title">Tuần</th>
					<th class="column-title">Phòng</th>
					<th class="column-title">Thứ / Tiết</th>
					<th class="column-title">Lịch trình môn học</th>
				</tr>
				</thead>

				<tbody>
				<?php $stt=1;$ten = ""; ?>
					@foreach($lophocphan as $item)
					<?php 
					
					$item->tuan2 = Helper::convert_tuan($item->tuan);
					/*
					if (Helper::lockStudent($thoigiankhoa, $except, $item->trangthai, $item->masv)){
						
						//NẾU KHÔNG LÀ HỌC HÈ
						if ($item->hocky != 3) continue;
					}
					*/
					$tuans = $item->tuan2;
					if (strpos(",".$tuans.",", ",".$tuanhientai.",") !== false) {
					}else{
						continue;
					}
					
					
					if ($item->thu != $weekday) continue;?>
						<tr class="even pointer">
											<td class="hidden-xs" align="center">
				<?php 
				if ($item->lhp_id == ""){
				?>
				{!! $stt++ !!}
				<?php 
				}
				?>
				</td>
											<?php
				
												$tenhientai = str_replace("_", "", $item->tenlop);
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){
													
													$item->tenlop = str_replace("_", "", $item->tenlop);
											?>
											
													<td class=" "><a href="#">{!! $item->tenlop !!}</a>
													
												
													</td>
											<?php				
												}else{
												?>
													<td></td>
												<?php					
												}
												
												//DAT TEN CHO CAI SAU
												$ten = $item->tenlop;
												
											?>
										<td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
							<td align="left" class=" ">
							
<b>{!! $item->tuan !!}</b><?php 
		
										if ($item->tuan != ""){
											$oth = explode(",", $item->tuan);
											try{
												if (count($oth) > 0){	
													$ketthuc = $oth[count($oth)-1]; 
													$down = (int)$ketthuc - $tuanhientai;
													if ($down <0){
														//echo "<b style=color:#008000> Lớp đã kết thúc</b>";
													}else if ($down ==0){
														echo "Đây là tuần học cuối cùng";
													}else if ($down <6){
														echo ". Còn <b style='color: red'>".$down."</b> tuần nữa";
													}else{}
												}
											}catch(Exception $e) {
											}
										}
									?></td>
							<td align="left" class=" "><b>{!! $item->phong !!}</b></td>
							<td align="left" class=" "><b>{!! $item->thu !!} / {!! $item->tiet !!}</b></td>
							<td align="left" class=" "><a href="<?php echo route('sv.noiDungHocTap',$item->id); ?>"><button type="submit" class="btn btn-success">Nội dung học tập</button></a></td>
							
						</tr>
					@endforeach

				</tbody>
			</table>
		
		</div>
		</div>
		
                <div class="x_content">
                    <p></p>
<div class="alert alert-warning">
		  <strong>Lịch học các ngày khác!</strong> 
		</div>
                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title hidden-xs"># </th>
                                <th class="column-title">Tên lớp học phần </th>
                                <th class="column-title">Giáo viên</th>
                                <th class="column-title">Tuần</th>
                                <th class="column-title">Phòng</th>
                                <th class="column-title">Thứ / Tiết</th>
                                <th class="column-title">Lịch trình môn học</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1;$ten = ""; $id_hocphanhientai = ""; $id_hocphanhientai2 = ""; $id_hocphanhientai3 = "";
							
							?>
                                @foreach($lophocphan as $item)
								<?php
								$item->tuan2 = Helper::convert_tuan($item->tuan);
								/*
								if (Helper::lockStudent($thoigiankhoa, $except, $item->trangthai, $item->masv)){
									//NẾU KHÔNG LÀ HỌC HÈ
									if ($item->hocky != 3) continue;
								}
								*/
								// NẾU LÀ NGÀY HÔM NAY HOẶC CÙNG TUẦN
								if (strpos(",".$item->tuan2.",", ",".$tuanhientai.",") !== false) {									
									if ($item->thu == $weekday) {
										continue;
									}
								}
								
								
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				
			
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
                                    <tr class="even pointer">
                                       <td class="hidden-xs" align="center">
				<?php 
				if ($item->lhp_id == ""){
				?>
				{!! $stt++ !!}
				<?php 
				}
				?>
				</td>
											<?php
				
												$tenhientai = str_replace("_", "", $item->tenlop);
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){
													
													$item->tenlop = str_replace("_", "", $item->tenlop);
											?>
											
													<td class=" "><a href="#">{!! $item->tenlop !!}</a>
													
												
													</td>
											<?php				
												}else{
												?>
													<td></td>
												<?php					
												}
												
												//DAT TEN CHO CAI SAU
												$ten = $item->tenlop;
												
											?>
                                        <td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                                        <td align="left" class=" ">
										
										
<b>{!! $item->tuan !!}</b><?php 
					
													if ($item->tuan != ""){
														$oth = explode(",", $item->tuan);
														try{
															if (count($oth) > 0){	
																$ketthuc = $oth[count($oth)-1]; 
																$down = (int)$ketthuc - $tuanhientai;
																if ($down <0){
																	//echo "<b style=color:#008000>Lớp đã kết thúc</b>";
																}else if ($down ==0){
																	echo "Đây là tuần học cuối cùng";
																}else if($down < 6){
																	echo ". Còn <b style='color: red'>".$down."</b> tuần nữa";
																}else{}
															}
														}catch(Exception $e) {
														}
													}
												?></td>
                                        <td align="left" class=" "><b>{!! $item->phong !!}</b></td>
                                        <td align="left" class=" "><b>{!! $item->thu !!} / {!! $item->tiet !!}</b></td>
                                        <td align="left" class=" "><a href="<?php echo route('sv.noiDungHocTap',$item->id); ?>"><button type="submit" class="btn btn-success">Nội dung học tập</button></a></td>
										
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- /top tiles -->

    <!-- /page content -->
@stop