@extends('gv.master')
@section('content')
    <!-- page content -->
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title row">

					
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
				
              @foreach ($namhoc as $item)
                <?php
                $namhientai = "";
                
                if (Session::get('namhoc')==$item['id']){
                    echo "năm học ".$item['nambatdau'] ." - ". $item['namketthuc'];
					break;
				}
				?>
              @endforeach
				</h2>
            
                        
				
				  <input type="hidden" name="_token" value="{{ csrf_token() }}">
				
					
                    
                   
                </div>
                <!-- đoạn cần ajax -->
                <div class="x_content">

                    <p class="text-muted font-13 m-b-30"></p>
                    <table  class="table table-striped table-bordered">

                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Lớp học phần</th>
                            <th>Số lượng SV</th>
                            <th>Thời khóa biểu</th>
                            <th>Nhập điểm giữa kỳ</th>
                            <th>Nhập điểm thành phần</th>
                            <th>Nhập điểm cuối kỳ</th>
                            <th>In và xem bảng điểm</th>
                        </tr>
                        </thead>

                        <tbody class="lophocphan">

                        <?php $stt=1;
							$delay = 14;
							$array_canhbao = array(3);
							$array_canhbao[0] = array();
							$array_canhbao[1] = array();
							$array_canhbao[2] = array();
							
						?>
                        @foreach($dsLophp as $item)
						
						<?php
						if ($item->chianhom == 100) continue;
						$soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
						$soluong = $soluong[0]->soluong;
						$soluong2 = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE trangthai = 0 AND idlop = ".$item->id);					
						$soluong2 = $soluong2[0]->soluong;
			  
						$dsmiengiam = DB::table('table_svlophocphan')
						->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
						->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
						->join('table_hocphi_miengiam','table_hocphi_miengiam.masv','=','table_sinhvien.masv')
						->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
						->where('table_svlophocphan.idlop',$item->id)
						->orderBy('table_svlophocphan.masv')
						->select('table_svlophocphan.masv')
						->distinct('masv')
						->get();
						$soluong3 = "";
						if ($dsmiengiam != null && count($dsmiengiam) > 0){
							$soluong3 = "<br/>- ". count($dsmiengiam)." được miễn giảm HP";
						}
						
						$dsmiengiahan = DB::table('table_svlophocphan')
						->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
						->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
						->join('table_hocphi_giahan','table_hocphi_giahan.masv','=','table_sinhvien.masv')
						->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
						->where('table_svlophocphan.idlop',$item->id)
						->where('table_svlophocphan.trangthai', "1")
						->orderBy('table_svlophocphan.masv')
						->select('table_svlophocphan.masv')
						->distinct('masv')
						->get();
						$soluong4 = "";
						if ($dsmiengiahan != null && count($dsmiengiahan) > 0){
							$soluong4 = "<br/>- ". count($dsmiengiahan)." được gia hạn HP";
						}
						$s = $soluong - $soluong2 - count($dsmiengiam) - count($dsmiengiahan);
						if ($s <= 0){
							$soluong5 = "";
						}else{
							$soluong5 = "<br/><span style='color:red'>- ". $s." chưa nộp HP</span>";
						}
						
						if ($item->lhp_id != null) continue;
						
							$khoanhapdiem = DB::select("SELECT * FROM table_khaothi_khoanhapdiem WHERE idlop = ?", [$item->id]);
							if(count($khoanhapdiem) > 0){
								$giuaky = Carbon::parse($khoanhapdiem[0]->khoagiuaky);
								$thanhphan = Carbon::parse($khoanhapdiem[0]->khoathanhphan);
								$cuoiky = Carbon::parse($khoanhapdiem[0]->khoacuoiky);
								
								$giuaky_giahan = Carbon::parse($khoanhapdiem[0]->khoagiuaky_giahan);
								$thanhphan_giahan = Carbon::parse($khoanhapdiem[0]->khoathanhphan_giahan);
								$cuoiky_giahan = Carbon::parse($khoanhapdiem[0]->khoacuoiky_giahan);
							}
							?>
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item->tenlop !!}</td>
                                <td class=" ">
								- <?php echo $soluong;?> SV đã đăng ký<br/>
								- <?php echo $soluong2;?> đã nộp HP
								<?php echo $soluong3;?>
								<?php echo $soluong4;?>
								<?php echo $soluong5;?>
								</td>
                                <td class=" "> Phòng <?php echo $item->phong == "" || $item->phong == "(Chọn)" ? "Online" : $item->phong;?>  <br /> Thứ {!! $item->thu !!} <br> Tiết {!! $item->tiet !!}</td>
								
                                <td class=" ">
								<?php if(count($khoanhapdiem) > 0){ ?>
									
										<i class="fa fa-calendar" aria-hidden="true"></i> Ngày khóa nhập điểm: <br/><span style="color: red"><b><?php echo $giuaky->format('d/m/yy');?></b>
									</span>
									
									  <?php
									if ($item->trangthai == 1){
									}else if ($item->trangthai == 2){
									}else{
										//KIEM TRA NEU CHUA THAY DOI
										if ($khoanhapdiem[0]->xacnhangiuaky != null){
										?>
										<br/><span style="color: #008000">Đã nhập điểm <br/>vào <?php echo gmdate("H:i:s d/m/Y",strtotime($khoanhapdiem[0]->xacnhangiuaky)+7*3600);?></span>
										<?php }else{
											$time = strtotime($giuaky);
											$time_giahan = strtotime($giuaky_giahan);
											if (time() < $time){
												
												if (time() > $time - 24*3600*$delay){
													$array_temp = array();
													$array_temp[] = $item->tenlop;
													$array_temp[] = $giuaky->format('d/m/yy');
													$array_temp[] = $item->id;
													$array_canhbao[0][] = $array_temp;
												}
											?><br/>
											
											<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=gk" name="diem"><button type="button" class="btn btn-success">Nhập điểm</button></a>
											<?php
											}else{
												$array_temp = array();
												$array_temp[] = $item->tenlop;
												$array_temp[] = $giuaky->format('d/m/yy');
												$array_temp[] = $item->id;
												$array_canhbao[0][] = $array_temp;
												if (time() > $time_giahan +24*3600){
													echo "<br/><span style='color:red'>Đã quá hạn</span>";
												}else{
													?><br/>
													<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=gk" name="diem"><button type="button" class="btn btn-success">Đã gia hạn đến <?php echo $giuaky_giahan->format('d/m/yy');?><br/> Nhập điểm ngay <img src="/public/images/new.gif" /></button></a>
													<?php
												}
											}
											}
										}
									}
								 ?>
								</td>
								
								<td class=" ">
								<?php if(count($khoanhapdiem) > 0){ ?>
									
										<i class="fa fa-calendar" aria-hidden="true"></i> Ngày khóa nhập điểm: <br/><span style="color: red"><b><?php echo $thanhphan->format('d/m/yy');?></b>
									</span>
									
									
									  <?php
									if ($item->trangthai == 1){
									}else if ($item->trangthai == 2){
									}else{
										//KIEM TRA NEU CHUA THAY DOI
										if ($khoanhapdiem[0]->xacnhanthanhphan != null){
										?>
										<br/><span style="color: #008000">Đã nhập điểm <br/>vào <?php echo gmdate("H:i:s d/m/Y",strtotime($khoanhapdiem[0]->xacnhanthanhphan)+7*3600);?></span></span> 
										<?php }else{
										
											$time = strtotime($thanhphan);
											$time_giahan = strtotime($thanhphan_giahan);
											if (time() < $time){
												
												if (time() > $time - 24*3600*$delay){
													
													$array_temp = array();
													$array_temp[] = $item->tenlop;
													$array_temp[] = $thanhphan->format('d/m/yy');
													$array_temp[] = $item->id;
													$array_canhbao[1][] = $array_temp;
												}
											?><br/>
											
											<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=tp" name="diem"><button type="button" class="btn btn-success">Nhập điểm</button></a>
											<?php
											}else{
												$array_temp = array();
												$array_temp[] = $item->tenlop;
												$array_temp[] = $thanhphan->format('d/m/yy');
												$array_temp[] = $item->id;
												$array_canhbao[1][] = $array_temp;
												if (time() > $time_giahan +24*3600){
													echo "<br/><span style='color:red'>Đã quá hạn</span>";
												}else{
													?><br/>
													<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=tp" name="diem"><button type="button" class="btn btn-success">Đã gia hạn đến <?php echo $thanhphan_giahan->format('d/m/yy');?><br/> Nhập điểm ngay <img src="/public/images/new.gif" /></button></a>
													<?php
												}
											}
										}
									}
								}
								 ?>
								
								</td>
								
								<td class=" ">
								<?php if(count($khoanhapdiem) > 0){ ?>
									
										<i class="fa fa-calendar" aria-hidden="true"></i> Ngày khóa nhập điểm: <span style="color: red"><br/><b><?php echo $cuoiky->format('d/m/yy');?></b>
									</span>
									
									
									  <?php
									if ($item->trangthai == 1){
									}else if ($item->trangthai == 2){
									}else{
										//KIEM TRA NEU CHUA THAY DOI
										if ($khoanhapdiem[0]->xacnhancuoiky != null){
										?>
										<br/><span style="color: #008000">Đã nhập điểm <br/>vào <?php echo gmdate("H:i:s d/m/Y",strtotime($khoanhapdiem[0]->xacnhancuoiky)+7*3600);?></span></span>
										<?php }else{
											$time = strtotime($cuoiky);
											$time_giahan = strtotime($cuoiky_giahan);
											if (time() < $time){
												if (time() > $time - 24*3600*$delay){
													$array_temp = array();
													$array_temp[] = $item->tenlop;
													$array_temp[] = $cuoiky->format('d/m/yy');
													$array_temp[] = $item->id;
													$array_canhbao[2][] = $array_temp;
												}
											?><br/>
											
											<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=ck" name="diem"><button type="button" class="btn btn-success">Nhập điểm</button></a>
											<?php
											}else{
												$array_temp = array();
												$array_temp[] = $item->tenlop;
												$array_temp[] = $cuoiky->format('d/m/yy');
												$array_temp[] = $item->id;
												$array_canhbao[2][] = $array_temp;
												if (time() > $time_giahan +24*3600){
													echo "<br/><span style='color:red'>Đã quá hạn</span>";
												}else{
													?><br/>
													<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}?nhap=ck" name="diem"><button type="button" class="btn btn-success">Đã gia hạn đến <?php echo $cuoiky_giahan->format('d/m/yy');?><br/> Nhập điểm ngay <img src="/public/images/new.gif" /></button></a>
													<?php
												}
											}
										}
									}
									}
								 ?>
								
								</td>
								
                                <td class=" " style="text-align:center">
								
                                    <?php
									if ($item->trangthai == 1){
									?>
									Phòng KT&ĐBCL đã so khớp và khóa điểm vào <i><?php echo $item->khaothi_sokhop;?></i><br/>
									<a href="/gv/bang-diem-giua-ky/<?php echo $item->id; ?>"><button class="btn btn-warning">In bảng điểm thành phần</button></a><br/>
									<a href="/gv/bang-diem-cuoi-ky/<?php echo $item->id; ?>"><button class="btn btn-warning">In bảng điểm Cuối kỳ</button></a>
									<br/>
									
									<?php
									}else if ($item->trangthai == 2){
									?>
									Phòng Đào tạo đã so khớp và khóa điểm vào <i><?php echo $item->khaothi_sokhop;?></i><br/>
									<a href="/gv/bang-diem-giua-ky/<?php echo $item->id; ?>"><button class="btn btn-warning">In bảng điểm thành phần</button></a><br/>
									<a href="/gv/bang-diem-cuoi-ky/<?php echo $item->id; ?>"><button class="btn btn-warning">In bảng điểm Cuối kỳ</button></a>
									<br/>
									
									<?php
									}else{
									?>
										<a href="/gv/bang-du-thi-giua-ky/<?php echo $item->id; ?>"><button class="btn btn-primary">In DS thi Giữa kỳ</button></a><br/>
									<?php
										if(count($khoanhapdiem) > 0){
										if ($khoanhapdiem[0]->xacnhanthanhphan != null && $khoanhapdiem[0]->xacnhangiuaky != null){
										?>
										<a data-toggle="GV click vào đây để in điểm giữa kỳ và điểm thành phần" href="{!! URL::route('gv.bangDiemgiuaky',$item->id) !!}"><button class="btn btn-warning">In bảng điểm thành phần</button></a><br/>
										<?php }else {
											?>
											<a data-toggle="GV chưa xác nhận khóa điểm nên chưa thể in" href="#"><button disabled class="btn btn-warning">In bảng điểm thành phần</button></a><br/>
										<?php }
										
										if ($khoanhapdiem[0]->xacnhancuoiky != null){
										?>
										<a data-toggle="GV click vào đây để in điểm cuối kỳ" href="{!! URL::route('gv.bangDiemcuoiky',$item->id) !!}"><button class="btn btn-warning">In bảng điểm cuối kỳ</button></a><br/>
										<?php }else {
											?>
											<a data-toggle="GV chưa xác nhận khóa điểm nên chưa thể in" href="#"><button disabled class="btn btn-warning">In bảng điểm cuối kỳ</button></a><br/>
										<?php }
										}
									}

									//KIEM TRA XEM THU CO SV BI HOAN KHONG
									//$db = DB::select("SELECT id FROM table_hoanthi WHERE masv IN (SELECT masv FROM table_svlophocphan WHERE idlop = ?)  AND namhoc= ? AND hocky= ?",[$item->id, Session::get('namhoc'), Session::get('hocky')]);
									$db = DB::select ("select a.* from (SELECT * FROM table_hoanthi) a where a.masv IN (SELECT masv FROM table_svlophocphan WHERE idlop = ?) and a.idlop = ?",[$item->id,$item->id]);
									//$dn = null;
									if (count($db) > 0){
										?>

                                    <a href="{!! URL::route('gv.getNhapdiemHoanThi',$item->id) !!}" name="diem"><button type="button" class="btn btn-warning">Nhập điểm thi SV hoẵn thi</button></a>
										<?php
									}

									?>
									
                                	<a href="/gv/diem-hoc-phan/<?php echo $item->id; ?>"><button class="btn btn-success">Xem điểm tổng hợp</button></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<!--
						<div class="alert alert-danger" role="alert">
				  Các lớp trong quá khứ chưa vào điểm - nộp bản điểm
				</div>
				<table  class="table table-striped table-bordered">

					<thead>
					<tr>
						<th>STT</th>
						<th>Lớp học phần</th>
						<th>Học kỳ - Năm học</th>
						<th></th>
					</tr>
					</thead>

					<tbody class="lophocphan">

					<?php $stt=1; ?>
					@foreach($ds_lophp_da_tochuc as $item)
					
					<?php
					
					
					if ($item->lhp_id != null) continue;
					if ($item->trangthai == 1) continue;
					?>
						<tr class="even pointer">
							<td class=" " align="center">{!! $stt++ !!}</td>
							<td class=" ">{!! $item->tenlop !!}</td>
							<td class=" ">Học kỳ 21- 2019-2020</td>
							<td class=" ">
								<a href="{!! URL::route('gv.getTrongso',$item->id) !!}" name="trongso">Trọng số</a> <br />
								<a href="{!! URL::route('gv.getNhapdiem',$item->id) !!}" name="diem"><button type="button" class="btn btn-primary">Nhập điểm</button></a>
								
								<code><a href="{!! URL::route('gv.bangDiemgiuaky',$item->id) !!}" name="diem">Xem điểm giữa kỳ</a></code><br/>
								<code><a href="{!! URL::route('gv.bangDiemcuoiky',$item->id) !!}" name="diem">Xem điểm cuối kỳ</a></code>
								
							</td>
						</tr>
					@endforeach
					</tbody>
				</table>
				-->
                </div>
                <!-- đoạn cần ajax -->
				
			
            </div>
      
		<br/>
		<br/>
		<br/>
		<div class="alert alert-primary" role="alert" style="color: #004085;background-color: #cce5ff;border-color: #b8daff;">
			  <span class="glyphicon glyphicon-alert"></span> <b> Chú ý</b>:<br/>

		- Giảng viên cần chú ý các mốc thời gian nhập điểm Giữa kỳ, Thành Phần, Cuối kỳ.<br/>- Trường hợp khi bị nhỡ quá thời hạn nhập điểm, giảng viên liên lạc ngay với Phòng KT&ĐBCLGD - Cô Ngân (02366 277 868) để gia hạn thời gian nhập điểm.<br/>
		- Giảng viên chỉ nhập điểm được khi thỏa mãn đồng thời 2 điều kiện: Chưa hết hạn nhập điểm và bảng điểm chưa bị khóa.<br/>
		
		- Giảng viên chỉ in được bảng điểm khi bảng điểm được xác nhận nhập điểm.<br/
			</div>
  </div>
        <!-- /top tiles -->
    <script type="text/javascript">

        $(document).ready(function(){
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = "/gv/lophp?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = "/gv/lophp?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
	  

    </script>
	
    <!-- /page content -->
@stop