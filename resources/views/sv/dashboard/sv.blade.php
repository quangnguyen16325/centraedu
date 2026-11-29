@extends('sv.sv_master')
@section('content')

  <?php
	/*
    $covids = DB::select("SELECT masv FROM table_sinhvien_covid WHERE ngaymacbenh != '' AND type != 2 AND (ngaykhoibenh is null OR (ngaykhoibenh is not null AND trangthai = 0))");
	$covids_array = array();
	foreach ($covids as $c){
		$covids_array[] = $c->masv;
	}
	*/
	// COVID data logic removed
	
    $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
	
	$ngaybatdau2 = strtotime($tuanbatdau2);
	$khoangcach2 = time() - $ngaybatdau2;
	$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  
  //TRUY VAN THOI GIAN KHOA HE THONG
  $trangthai = json_decode(\App\Helpers\CacheHelper::getRaw('config/hocphi_khoahethong.json'));
  
  //$trangthai = DB::select("SELECT thoigiankhoa, `except` FROM table_hocphi_thoigiankhoa WHERE namhoc = ".$namhoc2[0]->id." AND hocky = ".$namhoc2[0]->hocky);

  $thoigiankhoa = null;
  $except = null;
  
  if (count($trangthai)>0){
	$thoigiankhoa = strtotime($trangthai[0]->thoigiankhoa);
	$except = $trangthai[0]->except;
  }
  ?>

    <!-- page content -->
	
        <!-- top tiles -->
		<div class="row">
			<div class="col-md-7"></div>
			<div class="col-md-5"></div>
		</div>
         <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Thời khóa biểu <?php echo session()->get("hk");?>
					</h2>
                    <div class="clearfix"></div>
                </div>
				<?php
					if ($tuanhientai >=15 && $tuanhientai <=20 && $namhoc->hocky == 1){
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
					<?php
					$baobu = array();
					foreach ($baobu as $b){
						foreach($lophocphan as $l){
							if ($b->id == $l->id){
								$dayofweek = date('w', strtotime($b->ngaybaobu));
								$thu = "";
								switch($dayofweek){
									case 0: $thu = "CN"; break;
									case 1: $thu = "Hai"; break;
									case 2: $thu = "Ba"; break;
									case 3: $thu = "Tư"; break;
									case 4: $thu = "Năm"; break;
									case 5: $thu = "Sáu"; break;
									case 6: $thu = "Bảy"; break;
								}
								$b->thu = $thu;
								$b->tuan = $tuanhientai;
								$b->phong = $b->tenphong;
								$b->tiet = str_replace("-->", "->", str_replace("-", "->", $b->tiet));
								
								$baobu[] = $b;
							}
						}
					}
					$baonghi = array();
					foreach ($baonghi2 as $b){
						foreach($lophocphan as $l){
							if ($b->id == $l->id){
								$baonghi[] = $b;
							}
						}
					}
					
					
					?>
					
		<div class="alert alert-success today">
		  <strong>Lịch học ngày hôm nay</strong> 
		</div>
		<div class="table-responsive today">
                        <table class="table table-striped jambo_table bulk_action">
				<thead>
				<tr class="headings">
					<th class="column-title hidden-xs"># </th>
					<th class="column-title">Tên lớp học phần </th>
					<th class="column-title"align="center" style="text-align:center">Chế độ lớp học </th>
					<th class="column-title">Giảng viên</th>
					<th class="column-title">Tuần</th>
					<th class="column-title">Phòng</th>
					<th class="column-title">Thứ</th>
					<th class="column-title">Tiết</th>
				</tr>
				</thead>

				<tbody>
				<?php 
				$stt=1; 
				
				?>
					@foreach($lophocphan as $item)
					<?php
					$item->tuan2 = Helper::convert_tuan($item->tuan);
					
					if (Helper::lockStudent($thoigiankhoa, $except, $item->trangthai, $item->masv)){
						//NẾU KHÔNG LÀ HỌC HÈ
						if ($item->hocky != 3) {
							if (!in_array($item->masv, $miengiam) && !in_array($item->masv, $giahan)){
								continue;
							}
						}
					}
					
					$tuans = $item->tuan2;
				
					if (strpos(",".$tuans.",", ",".$tuanhientai.",") !== false) {
					}else{
						continue;
					}
					if ($item->thu != $weekday) continue;?>
					
						<tr class="even pointer">
							<td align="center" class="hidden-xs">{!! $stt++ !!}</td>
							<td class=" ">
							<?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
							<a href="/sv/noi-dung-hoc-tap/<?php echo $item->id;?>"><?php echo $item->tenlop;?></a></td>
							  <td>
								Lớp học trực tiếp
							  </td>
							<td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
							<td align="left" class=" ">
							
<b>{!! $item->tuan !!}</b><?php 
		
										if ($item->tuan != ""){
											$oth = explode(",", $item->tuan2);
											try{
												if (count($oth) > 0){	
													$ketthuc = $oth[count($oth)-1]; 
													$down = (int)$ketthuc - $tuanhientai;
													if ($down <0){
														echo ". <b style=color:#008000>Lịch đã kết thúc</b>";
													}else if ($down ==0){
														echo ". Đây là tuần học cuối cùng";
													}else if ($down <6){
														echo ". Còn <b style='color: red'>".$down."</b> tuần nữa";
													}else{}
												}
											}catch(Exception $e) {
											}
										}
									?>
									</td>
							<td align="left" class=" "><b>{!! $item->phong !!}</b></td>
							<td align="left" class=" "><b>{!! $item->thu !!}</b></td>
							<td align="left" class=" "><b>{!! $item->tiet !!}</b></td>
							
						</tr>
					@endforeach

					<?php
					if ($baobu != null){
				
					 foreach($baobu as $item){
					
						 $bonus = "";
						 
						?>
						<tr class="even pointer" style="background: #aaf1ff">
						<td align="center" class="hidden-xs">{!! $stt++ !!}</td>
						<td class=" "><a href="/sv/noi-dung-hoc-tap/<?php echo $item->id;?>"><img src="<?php echo env('CDN_URL');?>/images/new.gif" /><b>Dạy bù </b><?php echo $item->tenlop;?></a></td>
							<td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
							<td align="left" class=" ">
							<img src="<?php echo env('CDN_URL');?>/images/new.gif" /> <b>Dạy bù</b> Tuần <?php echo $tuanhientai;?>
									</td>
							<td align="left" class=" "><b>{!! $item->tenphong !!}</b></td>
							<td align="left" class=" "><b>{!! $weekday !!}</b></td>
							<td align="left" class=" "><b><?php echo str_replace("-->", "->", str_replace("-", "->", $item->tiet));?></b></td>
						</tr>
					<?php
					 }
					
					}
					 ?>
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
                                <th class="column-title" align="center" style="text-align:center">Chế độ lớp học</th>
                                <th class="column-title">Giáo viên</th>
                                <th class="column-title">Tuần</th>
                                <th class="column-title">Phòng</th>
                                <th class="column-title">Thứ</th>
                                <th class="column-title">Tiết</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; $ten = ""; $id_hocphanhientai = ""; $id_hocphanhientai2 = ""; $id_hocphanhientai3 = ""; 
							?>
                                @foreach($lophocphan as $item)
								<?php
								
								$item->tuan2 = Helper::convert_tuan($item->tuan);
							
								if (Helper::lockStudent($thoigiankhoa, $except, $item->trangthai, $item->masv)){
									//NẾU KHÔNG LÀ HỌC HÈ
									if ($item->hocky != 3) {
										if (!in_array($item->masv, $miengiam) && !in_array($item->masv, $giahan)){
											continue;
										}
									}
								}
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
									<td class=" ">
									<?php
									 foreach($baonghi as $item2){
										 if ($item->tenlop == $item2->tenlop){
											echo '<img src="'.env('CDN_URL').'/images/new.gif" /> <span style="color: red">NGHỈ HỌC</span> ';
										 }
										 ?>
										 <?php
									 }
												$tenhientai = $item->tenlop;
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){													
													$item->tenlop = $item->tenlop;
											?>
													<a href="/sv/noi-dung-hoc-tap/<?php echo $item->id;?>">{!! $item->tenlop !!}</a>
											</td>
											<?php				
												}else{
												?><a href="/sv/noi-dung-hoc-tap/<?php echo $item->id;?>">{!! $item->tenlop !!}</a>
													
												
													</td>
												<?php					
												}
												
												//DAT TEN CHO CAI SAU
												$ten = $item->tenlop;
												
											?>
										  <td>
											Lớp học trực tiếp
										  </td>
                                        <td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                                        <td align="left" class=" ">
										
										
<b>{!! $item->tuan !!}</b><?php 
					
													if ($item->tuan != ""){
														$oth = explode(",", $item->tuan2);
														try{
															if (count($oth) > 0){	
																$ketthuc = $oth[count($oth)-1]; 
																$down = (int)$ketthuc - $tuanhientai;
																if ($down <0){
																	echo ". <b style=color:#008000>Lịch đã kết thúc</b>";
																}else if ($down ==0){
																	echo ". Đây là tuần học cuối cùng";
																}else if($down < 6){
																	echo ". Còn <b style='color: red'>".$down."</b> tuần nữa";
																}else{}
															}
														}catch(Exception $e) {
														}
													}
												?></td>
                                        <td align="left" class=" "><b><?php echo $item->phong == "(Chọn)" ? "<a href='https://elearning.vku.udn.vn'>Link trên elearning</a>" : $item->phong;?></b></td>
                                        <td align="left" class=" "><b>{!! $item->thu !!}</b></td>
                                        <td align="left" class=" "><b>{!! $item->tiet !!}</b></td>
										
                                    </tr>
                                @endforeach
								<?php
					if ($baobu != null){
				
					 foreach($baobu as $item){
					if ($item->thu == $weekday) {
						continue;
					}
						 $bonus = "";
						 
						?>
						<tr class="even pointer" style="background: #aaf1ff">
						<td align="center" class="hidden-xs">{!! $stt++ !!}</td>
						<td class=" "><a href="/sv/noi-dung-hoc-tap/<?php echo $item->id;?>"><img src="<?php echo env('CDN_URL');?>/images/new.gif" /><b>Dạy bù </b><?php echo $item->tenlop;?></a></td>
							<td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
							<td align="left" class=" ">
							<img src="<?php echo env('CDN_URL');?>/images/new.gif" /> <b>Dạy bù</b> Tuần <?php echo $tuanhientai;?>
									</td>
							<td align="left" class=" "><b>{!! $item->tenphong !!}</b></td>
							<td align="left" class=" "><b>{!! $weekday !!}</b></td>
							<td align="left" class=" "><b><?php echo str_replace("-->", "->", str_replace("-", "->", $item->tiet));?></b></td>
						</tr>
					<?php
					 }
					
					}
					 ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- /top tiles -->

    <!-- /page content -->
	<script>
	function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2)').each(function() {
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
		 SummerizeTable(".table");
		 
		 
	});
	</script>
@stop