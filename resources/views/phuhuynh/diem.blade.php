@extends('phuhuynh.sv_master')
@section('content')
    <!-- page content -->
<?php
//var_dump($ttSv->khoahoc_id);
$khoahoc = DB::select("SELECT b.nambatdau, c.id AS id FROM table_sinhvien AS a, table_khoahoc AS b, table_namhoc_hocky AS c WHERE  c.nambatdau = b.nambatdau AND a.khoahoc_id = b.id AND a.masv LIKE ?", [$ttSv->masv]);
if ($khoahoc == null){
	die();
}else{
	$nambatdau = $khoahoc[0]->nambatdau;
	$id_namhocbatdau = $khoahoc[0]->id;
	
}

$miengiams = json_decode(\App\Helpers\CacheHelper::getRaw('config/miengiam_full.json'));
$miengiam = array();
foreach ($miengiams as $m){
	$miengiam[] = $m->masv."_".$m->namhoc."_".$m->hocky;
}

?>
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Thông tin chung

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>

					<header class="masthead"  id="info">
						<section class="page-section">
							<div class="container">
								<div class="text-center">
									<h2 class="section-heading text-uppercase">Thông tin sinh viên</h2>
									
								</div>
								<?php
								
								$svchitiet = json_decode(\App\Helpers\CacheHelper::getRaw('config/sinhvien_full2.json'));	
								$svchitiet2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/sinhvien_full.json'));	
								$tenlop = "";
								$tennganh = "";
								$ngaysinh = "";
								$khoaK = "";
								$cmnd = "";
								$tenkhoa = "";
								$diachi = "";
								foreach ($svchitiet as $sv){
									if ($sv->masv == $ttSv->masv){
										$tenlop = $sv->tenlop;
										$tennganh = $sv->tennganh;
										$tenchuyennganh = $sv->tenchuyennganh;
										$ngaysinh = $sv->ngaysinh;
										$khoaK = $sv->khoaK;
										$cmnd = $sv->cmnd;
										break;
									}
								}
								
								
								foreach ($svchitiet2 as $sv){
									if ($sv->masv == $ttSv->masv){
										$tenkhoa = $sv->tenKhoa;
										
										break;
									}
								}
								
								
								//$diachi = $masvs 
								
								?>
								<div class="row">
									<div class="row">
										<div class="col-lg-4 text-center">
											<div class="team-member">
												<img style="max-height:200px" class="rounded-circle" src="<?php echo env('CDN_URL');?>/sinhvien/{!! $ttSv['masv']  !!}.jpg" alt="..." />
												<h4><?php echo $ttSv->hodem;?> <?php echo $ttSv->ten;?></h4>                               
											</div>
										</div>
										<div class="col-lg-8">
											<div class="team-member">
												<table class="table" style="text-align: left">
													<tbody>
													  <tr>
														<td>Mã Sinh viên:</td>
														<td><?php echo $ttSv->masv;?></td>
													  </tr>
													  <tr>
														<td>Lớp sinh hoạt:</td>
														<td><?php 
														echo $tenlop;
														
														?></td>
													  </tr>
													  <tr>
														<td>Ngành/Chuyên ngành</td>
														<td><?php echo $tenchuyennganh;?></td>
													  </tr>
													  <tr>
														<td>Khoa:</td>
														<td><?php echo $tenkhoa;?></td>
													  </tr>
													  <tr>
													  <tr>
														<td>Khóa học:</td>
														<td><?php echo $khoaK;?></td>
													  </tr>
													  <tr>
														<td>Ngày sinh:</td>
														<td><?php echo $ngaysinh;?></td>
													  </tr>
													  <tr>
														<td>CMND/CCCD</td>
														<td><?php echo $cmnd;?></td>
													  </tr>
													  
													 
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
					</header>
				</div>
				<div class="x_title">
                    <h2>Thông tin học phí, chuyên cần, rèn luyện

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
				<section class="page-section" id="about">
            <div class="container">
              <?php
			  
			  $sinhvien_simple = json_decode(\App\Helpers\CacheHelper::getRaw('config/sinhvien.json'));
			  $nhHienhanh = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh.json'));
			$nh_hienhanh2 = App\Entity\Namhoc::select('id','batdau','ketthuc','hocky','trangthai')->where('hienhanh',1)->first();
			
			$ngaynghi = DB::select("SELECT masv, COUNT(masv) AS c FROM table_diemdanh WHERE trangthai = 0 AND ngaynghi > ? AND ngaynghi < ? GROUP BY masv", [$nh_hienhanh2->batdau, $nh_hienhanh2->ketthuc]);
			  $songaynghi = 0;
				$hocphi = Helper::nohocphi($sinhvien_simple, $nhHienhanh, $ttSv->masv);
				foreach ($ngaynghi as $n){
					if ($n->masv == $sv->masv) {
						$songaynghi = $n->c;
						break;
					}
				}
			  
			  ?>
                <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Thông tin sinh viên</th>
                        <th><?php echo $ttSv->hodem;?> <?php echo $ttSv->ten;?></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Tiền học phí đã nộp</td>
                        <td>0 đ</td>
                      </tr>
                      <tr>
                        <td>Tiền học phí còn nợ</td>
                        <td><?php echo $hocphi;?> đ</td>
                      </tr>
                      <tr>
                        <td>Số buổi vắng</td>
                        <td><?php echo $songaynghi;?></td>
                      </tr>
                      <tr>
                        <td>Chi tiết buổi vắng</td>
                        <td>...</td>
                      </tr>
                      <tr>
                        <td>Khen thưởng</td>
                        <td>Không</td>
                      </tr>
                      <tr>
                        <td>Kỷ luật</td>
                        <td>Không</td>
                      </tr>
                    </tbody>
                  </table>
            </div>
            
        </section>
		</div>
				<div class="x_title">
                    <h2>Điểm tổng kết

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>
	
                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title"># </th>
                                <th class="column-title">Học kỳ</th>
                                
                                <th class="column-title">Điểm 4</th>
                                <th class="column-title">Điểm 10</th>
                                
                                
                                <th class="column-title">Xếp loại</th>
                                <th class="column-title">Điểm 4 TL</th>
                                <th class="column-title">Điểm 10 TL</th>
                                
                                <th class="bulk-actions" colspan="5">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; 
							if ($hocvu == null){
							?>
							<tr>
								<td colspan="10" align="center">Hiện tại chưa có kết quả học vụ</td>
							</tr>
							<?php
							}
							?>
                            @foreach($hocvu as $item)
                                <tr class="even pointer">
                                    <td align="center" class=" ">{!! $stt++ !!}</td>
                                    <?php $namhochocky = DB::table('table_namhoc_hocky')->select('nambatdau','namketthuc','hocky')->where('id',$item['namhoc'])->first(); ?>
                                    <td class=" ">Học kỳ {!! $item['hocky'] !!}, năm {!! $namhochocky->nambatdau !!} - {!! $namhochocky->namketthuc !!}</td>
                                    
                                    <td class=" "><b><code>{!! $item['diemTB4'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTB10'] !!}</td>
                                    
                                    
                                    <td class=" "><b><code>{!! $item['xeploai'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTL4'] !!}</td>
                                    <td class=" ">{!! $item['diemTL10'] !!}</td>
                                    
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Điểm các lớp học phần</h2><br style="clear:both"/>
					<center>Để xem điểm thành phần, sau khi Phòng KT&ĐBCLGD chốt điểm, sinh viên phải thực hiện đánh giá lớp học phần và sự cần thiết của học phần.</center>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>

                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title"># </th>
                                <th class="column-title">Tên lớp học phần </th>
                                
                                <th class="column-title">Lần học </th>
                                <th class="column-title">Điểm CC / GVHD</th>
                                <th class="column-title">Điểm Bài tập </th>
                                <th class="column-title">Điểm Giữa kỳ </th>
                                <th class="column-title">Điểm Cuối kỳ / Đồ Án</th>
                                <th class="column-title">Điểm T10 </th>
                                <th class="column-title">Điểm Chữ </th>
								<th class="column-title"></th>
								
                            </tr>
                            </thead>

                            <tbody>
							<tr>
								<td colspan="10" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold"> Học kỳ riêng - Quy đổi</td>
							</tr>
							<?php $stt=1;?>
							@foreach($diemkhac as $item)
								 <tr class="even pointer" <?php
									if  (isset($_GET['hocphan']) && $_GET['hocphan'] == $item->hocphan_id) echo "style='background: #fff188'";
									?>>
                                        <td align="center" title="{!! $item->idlop !!}" class=" ">{!! $stt++ !!}</td>
                                        <td class=" ">{!! $item->tenhocphan !!} </td>
                                        
                                        <td align="center" class=" ">{!! $item->lanhoc !!}</td>
										<?php 
										$diem_item = explode(",", $item->diem_phu);
										if (count($diem_item) < 4){
											$item->diem = ",,,,";
											$diem_item = explode(",", $item->diem);
										}
										?>
										<td align="center" class=" ">{!! $diem_item[0] !!}</td>
										<td align="center" class=" ">{!! $diem_item[1] !!}</td>
										<td align="center" class=" ">{!! $diem_item[2] !!}</td>
										<td align="center" class=" ">{!! $diem_item[3] !!}</td>
										
										<td align="center" class=" ">{!! $item->diemt10 !!}</td>
										<td align="center" class=" " data-toggle="tooltip" data-placement="bottom"  title="Điểm học phần được miễn học và công nhận tín chỉ">{!! $item->diemchu !!}</td>
										<td align="center" class=" "></td>
										
										
										
										
                                    </tr>
							@endforeach
							
                            <?php 
							$stt=1; 
							
							$doan = json_decode(\App\Helpers\CacheHelper::getRaw('config/string_doan.json'));	
							$doan_value2 = explode(",",$doan->values);
							$array_doan = array();
							foreach ($doan_value2 as $da){
								if (!in_array($da, $array_doan)){
									$array_doan[] = $da;
								}
							}
							
							foreach($diem as $item){
								//if ($item->tenhocphan = "Tiếng Anh 3") var_dump($item);
								//die();
							}

							
							foreach($nnn as $nn){
								$trhead = false;
								
								
								
								foreach($diem as $item){
							
									if (!in_array($item->hocphan_id, $array_doan)){
									}else{
										//KIEM TRA LAN HOC LA BAO NHIEU
										$lanhoc = DB::select("SELECT lanhoc, trangthai FROM table_svlophocphan WHERE namhoc = ? AND hocky = ? AND lanhoc = 2 AND hocphan_id = ? AND masv = ?", [$item->namhoc, $item->hocky, $item->hocphan_id, $item->masv]);
										if (count($lanhoc)>0) {
											$item->lanhoc = $lanhoc[0]->lanhoc;
											$item->trangthai = $lanhoc[0]->trangthai;
										}
									}
							
									if($nn == $item->namhoc."_".$item->hocky){
										if ($nn == "2_1") {
											//var_dump($item);
											//die();
										}
										if (!$trhead){
									?>
										<tr>
											<td colspan="10" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
											<?php 
											switch ($item->hocky){
												case 1: echo "Học kỳ 1 - "; break;
												case 2: echo "Học kỳ 2 - "; break;
												case 3: echo "Học kỳ hè - "; break;
											}
											foreach ($namhoc as $nh){
												if ($nh['id'] == $item->namhoc && $nh['hocky'] == $item->hocky){
													echo ($nh['nambatdau'])."-".($nh['namketthuc']);
													break;
												}
											}
											?>
											</td>
										</tr>
									<?php
										$trhead = true;
										}
											
										//NẾU LÀ LỚP ĐỒ ÁN MÀ CHƯA CÓ CON
										
										if (in_array($item->hocphan_id, $doan_value2)){
											if ($item->diem_phu == ",,,," && $item->lhp_id == null) continue;
										}
										
										if (!isset($item->ltrangthai)){ $item->ltrangthai = null;}
										$xacnhan = DB::select("SELECT * FROM table_khaothi_khoanhapdiem WHERE idlop=? AND xacnhancuoiky is not null",[$item->idlop]);
										
										?>								
										<tr class="even pointer" <?php if  (isset($_GET['hocphan']) && $_GET['hocphan'] == $item->hocphan_id) echo "style='background: #fff188'";?>>
											<td align="center" title="{!! $item->idlop !!}" class=" ">{!! $stt++ !!}</td>
											<td class=" ">{!! $item->tenhocphan !!}
											<?php if (true){?>
											<span title="Học phần này đã được phòng Khảo thí Đảm bảo chất lượng chốt điểm cuối cùng vào <?php echo $item->khaothi_sokhop;?>" class="glyphicon glyphicon-ok"></span>
											<?php } ?>
											</td>
											
											<td align="center" class=" ">{!! $item->lanhoc !!}</td>
											<?php 
											
											$diem_item = explode(",", $item->diem_phu);
											if (count($diem_item) < 4){
												$item->diem = ",,,,";
												$diem_item = explode(",", $item->diem);
											}
											
											//NEU SV DA DANH GIA 
											if($item->isdanhgia || session()->get("emailadmin") != "" || session()->get("emailgv") != ""){
												$danhsachchitiet = DB::select("SELECT id FROM table_khaosat_hocphan WHERE hocphan_id = ? AND masv = ?", [$item->hocphan_id, $item->masv]);
												if (count($danhsachchitiet) > 0 ||  session()->get("emailadmin") != "" ||  session()->get("emailgv") != ""){
											?>
											<td align="center" class=" ">{!! $diem_item[0] !!}
											<?php
												if (!in_array($item->hocphan_id, $array_doan)){
												}else{
													if ($item->diemt10 != ""){
														$trongso = DB::table('table_trongso_lhp')
														->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
														->where('table_trongso_lhp.id_lhp',$item->idlop)
														->where('table_trongso_lhp.trongso', '<>', 0)
														->where('table_trongso_lhp.id_trongso', '=', 1)
														->orderBy('table_trongso.trongso')
														->select('table_trongso_lhp.trongso','tentrongso')
														->get();
														if (count($trongso) == 0) {
														}else{
															echo $diem_item[0] ? "" : "0";
														}
													}
												}
												?>
											</td>
											<td align="center" class=" ">{!! $diem_item[1] !!}</td>
											<td align="center" class=" ">{!! $diem_item[2] !!}</td>
											
											<?php if ($item->trangthai == 1 && ($diem_item[0]  == "" || $diem_item[3]  != "") && !in_array($item->hocphan_id, $doan_value2) && !in_array($item->masv."_".$item->namhoc."_".$item->hocky, $miengiam)){
												?> 
											<td align="center" class=" " colspan="3">
											<span style="color: red">Chưa nộp HP, kết quả bị hủy</span>
											</td>
											<?php } else if ($item->trangthai == 1 && !in_array($item->hocphan_id, $doan_value2) && $item->lanhoc == 2){ ?>
											<td align="center" class=" " colspan="3">
											<span style="color: red">Chưa nộp HP, kết quả bị hủy</span>
											</td>
											<?php } else { ?>
											<td align="center" class=" ">
											{!! $diem_item[3] !!}

											</td>
											<td align="center" class=" "><b>{!! $item->diemt10 !!}</b></td>
											<td align="center" class=" "><b <?php
											//KIEM TRA XEM CO BI HOAN KHONG 
											$hoan = DB::select("SELECT id FROM table_hoanthi WHERE masv = ? AND idlop = ?", [$ttSv->masv, $item->idlop]);
											if ($hoan != null){
												?>
												data-toggle="tooltip" data-placement="bottom"  title="Điểm chưa hoàn thiện do được phép hoãn thi, kiểm tra">I
											<?php
											}else if (true)  {
												if ($item->diemchu == "A") echo "style='color: #008000'>".$item->diemchu;
												else if ($item->diemchu == "B") echo "style='color: blue'>".$item->diemchu;
												else if ($item->diemchu == "C") echo "style=''>".$item->diemchu;
												else if ($item->diemchu == "D") echo "style='color: orange'>".$item->diemchu;
												else if ($item->diemchu == "F") echo "style='color: red'>".$item->diemchu;
											}else{
												echo " title='Điểm chưa hoàn thiện do chưa đủ dữ liệu hoặc GV chưa nộp bảng điểm'>X";
											}
											?>
											
											</b></td>
											<?php } ?>
											
											
											<?php
												}else if($item->diem_phu == ",,,,"){?>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												
												<?php
												}
											}else{
											?>
												<td align="center" class=" ">{!! $diem_item[0] !!}</td>
												<td align="center" class=" ">{!! $diem_item[1] !!}</td>
												<td align="center" class=" ">{!! $diem_item[2] !!}</td>
												<?php 
												if (($xacnhan != "" && count($xacnhan) > 0) || $item->ltrangthai == 1 || $item->ltrangthai == 2){?>
												
												<td>{!! $diem_item[3] !!}</td>
												<td><b>{!! $item->diemt10 !!}</b></td>
												<td><b>{!! $item->diemchu !!}</b></td>
												<td></td>
												<?php }else{ ?>
												<td></td>
												<td></td>
												<td></td>
												<td></td>
												<?php }?>
											<?php } ?>
										</tr>
                            <?php 
										
									}
								}
							} 
							?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
		

@stop