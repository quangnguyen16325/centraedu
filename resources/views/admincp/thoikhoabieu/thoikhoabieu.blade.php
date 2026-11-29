@extends('sv.sv_master')
@section('content')

  <?php
  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  ?>

    <!-- page content -->
	
        <!-- top tiles -->
         <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Thời khóa biểu Học kỳ {!! $namhoc->hocky !!}, năm học {!! $namhoc->nambatdau !!} - {!! $namhoc->namketthuc !!}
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
					<th class="column-title">Thứ</th>
					<th class="column-title">Tiết</th>
				</tr>
				</thead>

				<tbody>
				<?php $stt=1; ?>
					@foreach($lophocphan as $item)
					<?php if ($item->thu != $weekday) continue;?>
						<tr class="even pointer">
							<td align="center" class="hidden-xs">{!! $stt++ !!}</td>
							<td class=" "><a href="<?php echo route('ad.themSinhvienLHP',$item->id); ?>">{!! $item->tenlop !!}</a></td>
							<td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
							<td align="left" class=" ">
							
<b>{!! $item->tuan !!}</b> <?php 
		
										if ($item->tuan != ""){
											$oth = explode(">", $item->tuan);
											try{
												if (count($oth) > 0){	
													$ketthuc = $oth[count($oth)-1]; 
													$down = (int)$ketthuc - $tuanhientai;
													if ($down <0){
														echo "<b style=color:#008000>Lớp đã kết thúc</b>";
													}else if ($down ==0){
																	echo "Đây là tuần học cuối cùng";
													}else if ($down <6){
														echo "Còn <b style='color: red'>".$down."</b> tuần nữa";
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
                                <th class="column-title">Thứ</th>
                                <th class="column-title">Tiết</th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; ?>
                                @foreach($lophocphan as $item)
								<?php
			if ($item->thu == $weekday) continue;
			?>
                                    <tr class="even pointer">
                                        <td align="center" class="hidden-xs">{!! $stt++ !!}</td>
                                        <td class=" "><a href="<?php echo route('ad.themSinhvienLHP',$item->id); ?>">{!! $item->tenlop !!}</a></td>
                                        <td align="left" class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                                        <td align="left" class=" ">
										
										
<b>{!! $item->tuan !!}</b> <?php 
					
													if ($item->tuan != ""){
														$oth = explode(">", $item->tuan);
														try{
															if (count($oth) > 0){	
																$ketthuc = $oth[count($oth)-1]; 
																$down = $ketthuc - $tuanhientai;
																if ($down <0){
																	echo "<b style=color:#008000>Lớp đã kết thúc</b>";
																}else if ($down ==0){
																	echo "Đây là tuần học cuối cùng";
																}else if($down < 6){
																	echo "Còn <b style='color: red'>".$down."</b> tuần nữa";
																}else{}
															}
														}catch(Exception $e) {
														}
													}
												?></td>
                                        <td align="left" class=" "><b>{!! $item->phong !!}</b></td>
                                        <td align="left" class=" "><b>{!! $item->thu !!}</b></td>
                                        <td align="left" class=" "><b>{!! $item->tiet !!}</b></td>
										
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