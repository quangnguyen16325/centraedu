@extends('sv.sv_master')
@section('content')
    <!-- page content -->
<?php
//var_dump($ttSv->khoahoc_id);
$khoahoc = DB::select("SELECT b.nambatdau, c.id AS id FROM table_sinhvien AS a, table_khoahoc AS b, table_namhoc_hocky AS c WHERE  c.nambatdau = b.nambatdau AND a.khoahoc_id = b.id AND a.masv LIKE ?", [$ttSv['masv']]);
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
                                <th class="column-title">Số TC-ĐK</th>
                                <th class="column-title">Số TC-ĐK Mới</th>
                                <th class="column-title">Điểm 4</th>
                                <th class="column-title">Điểm 10</th>
                                <th class="column-title">Điểm HB</th>
                                <th class="column-title">TC TL HK</th>
                                <th class="column-title">Xếp loại</th>
                                <th class="column-title">Điểm 4 TL</th>
                                <th class="column-title">Điểm 10 TL</th>
                                <th class="column-title">TC Tích lũy</th>
                                <th class="bulk-actions" colspan="7">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php 
							$stt=1; 
							
							if ($hocvu == null){
							?>
							<tr>
								<td colspan="13" align="center">Hiện tại chưa có kết quả học vụ</td>
							</tr>
							<?php
							}
							?>
                            @foreach($hocvu as $item)
                                <tr class="even pointer">
                                    <td align="center" class=" ">{!! $stt++ !!}</td>
                                    <?php 
										$nam_bd_kt = "";
										foreach ($namhoc as $nnn){
											if ($nnn->id == $item['namhoc']){
												$nam_bd_kt = $nnn->nambatdau ." - ".$nnn->namketthuc;
												break;
											}
										}
									?>
                                    <td class=" ">Học kỳ {!! $item['hocky'] !!}, năm {!! $nam_bd_kt !!}</td>
                                    <td class=" ">{!! $item['sotcDK'] !!}</td>
                                    <td class=" ">{!! $item['soTCMoi'] !!}</td>
                                    <td class=" "><b><code>{!! $item['diemTB4'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTB10'] !!}</td>
                                    <td class=" ">{!! $item['diemHB'] !!}</td>
                                    <td class=" ">{!! $item['soTCTLhocki'] !!}</td>
                                    <td class=" "><b><code>{!! $item['xeploai'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTL4'] !!}</td>
                                    <td class=" ">{!! $item['diemTL10'] !!}</td>
                                    <td class=" ">{!! $item['soTCTL'] !!}</td>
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
					<center>Để xem điểm thành phần, sau khi GV xác nhận nhập điểm đồng thời Phòng KT&ĐBCLGD chốt điểm với với bản chính, sinh viên phải thực hiện đánh giá lớp học phần và sự cần thiết của học phần.</center>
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
                                <th class="column-title">Số TC </th>
                                <th class="column-title">Lần học </th>
                                <th class="column-title">Điểm CC / GVHD</th>
                                <th class="column-title">Điểm Bài tập </th>
                                <th class="column-title">Điểm Giữa kỳ </th>
                                <th class="column-title">Điểm Cuối kỳ / Đồ Án</th>
                                <th class="column-title">Điểm T10 </th>
                                <th class="column-title">Điểm Chữ </th>
								<th class="column-title"></th>
								<th class="column-title"></th>
								<th class="column-title"></th>
                            </tr>
                            </thead>
                            <tbody>
							<tr>
								<td colspan="13" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold"> Học kỳ riêng - Quy đổi</td>
							</tr>
							<?php $stt=1;?>
							@foreach($diemkhac as $item)
								 <tr class="even pointer" <?php
									if  (isset($_GET['hocphan']) && $_GET['hocphan'] == $item->hocphan_id) echo "style='background: #fff188'";
									?>>
                                        <td align="center" title="{!! $item->idlop !!}" class=" ">{!! $stt++ !!}</td>
                                        <td class=" ">{!! $item->tenhocphan !!} </td>
                                        <td align="center" class=" ">{!! $item->sotc !!}</td>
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
										<td align="center" class=" "></td>
										<td align="center" class=" "></td>
                                    </tr>
							@endforeach
                            <?php 
							$stt=1; 
							
							$doan = json_decode(\App\Helpers\CacheHelper::getRaw('config/string_doan.json'));	
							$miengiams = json_decode(\App\Helpers\CacheHelper::getRaw('config/miengiam_full.json'));
							$miengiam = array();
							foreach ($miengiams as $m){
								$miengiam[] = $m->masv."_".$m->namhoc."_".$m->hocky;
							}
							
							$doan_value2 = explode(",",$doan->values);
							$array_doan = array();
							foreach ($doan_value2 as $da){
								if (!in_array($da, $array_doan)){
									$array_doan[] = $da;
								}
							}
							
							foreach($diem as $a){
								if ($a->hocky == 3) $a->hocky = 2;
							}
							
							foreach($n as $nn){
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
										}
										if (!$trhead){
									?>
										<tr>
											<td colspan="13" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
											<?php 
											switch ($item->hocky){
												case 1: echo "Học kỳ 1 - "; break;
												case 2: echo "Học kỳ 2 - "; break;
												case 3: echo "Học kỳ hè - "; break;
											}
											foreach ($namhoc as $nh){
												if ($nh->id == $item->namhoc && $nh->hocky == $item->hocky){
													echo ($nh->nambatdau)."-".($nh->namketthuc);
													break;
												}
											}
											?>
											</td>
										</tr>
										<?php $trhead = true;}
										
										$xacnhan = null;
										//NẾU LÀ LỚP ĐỒ ÁN MÀ CHƯA CÓ CON
										if (in_array($item->hocphan_id, $doan_value2)){
											$xacnhan = array();
											if ($item->diem_phu == ",,,," && $item->lhp_id == null) continue;
										}else{
											$xacnhan = DB::select("SELECT id FROM table_khaothi_khoanhapdiem WHERE idlop=? AND xacnhancuoiky is not null",[$item->idlop]);
										}
										
										if (!isset($item->ltrangthai)){ $item->ltrangthai = null;}
										
										
										
										
										?>								
										<tr class="even pointer" <?php if  (isset($_GET['hocphan']) && $_GET['hocphan'] == $item->hocphan_id) echo "style='background: #fff188'";?>>
											<td align="center" title="{!! $item->idlop !!}" class=" ">{!! $stt++ !!}</td>
											<td class="">{!! $item->tenhocphan !!} <?php if ($xacnhan != null || $item->ltrangthai == 1 || $item->ltrangthai == 2){?><span title="Học phần này đã được phòng Khảo thí Đảm bảo chất lượng chốt điểm cuối cùng vào <?php echo $item->khaothi_sokhop;?>" class="glyphicon glyphicon-ok"></span><?php } 
											if ($xacnhan != null){ ?>
												<span title="GV đã hoàn thành xác nhận nhập điểm" class="glyphicon glyphicon-inbox"></span>
											<?php } 
											if ($item->trangthai != 0 && !in_array($item->masv."_".$item->namhoc."_".$item->hocky, $miengiam)) echo "<span title='SV chưa xác nhận khối lượng học tập' style='color:red'>!!</span>";
											
											?></td>
											<td align="center" class=" ">{!! $item->sotc !!}</td>
											<td align="center" class=" ">{!! $item->lanhoc !!}</td>
											<?php 
											$diem_item = explode(",", $item->diem_phu);
											if (count($diem_item) < 4){
												$item->diem = ",,,,";
												$diem_item = explode(",", $item->diem);
											}
											
											//NEU SV DA DANH GIA HOAC LA ADMIN, GV THI CHO XEM DIEM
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
													<td align="center" class=" " colspan="3"><span style="color: red">Chưa nộp HP, kết quả bị hủy</span></td>
												<?php } else if ($item->trangthai == 1 && !in_array($item->hocphan_id, $doan_value2) && $item->lanhoc == 2){ ?>
													<td align="center" class=" " colspan="3"><span style="color: red">Chưa nộp HP, kết quả bị hủy</span></td>
												<?php } else { ?>
												<td align="center" class=" ">{!! $diem_item[3] !!}</td>
												<td align="center" class=" "><b>{!! $item->diemt10 !!}</b></td>
												<td align="center" class=" "><b <?php
												//KIEM TRA XEM CO BI HOAN KHONG 
												$hoan = DB::select("SELECT id FROM table_hoanthi WHERE masv = ? AND idlop = ?", [$ttSv['masv'], $item->idlop]);
												if ($hoan != null){?> data-toggle="tooltip" data-placement="bottom"  title="Điểm chưa hoàn thiện do được phép hoãn thi, kiểm tra">I
												<?php
												}else if ($xacnhan != null || $item->ltrangthai == 1 || $item->ltrangthai == 2)  {
													if ($item->diemchu == "A") echo "style='color: #008000'>".$item->diemchu;
													else if ($item->diemchu == "B") echo "style='color: blue'>".$item->diemchu;
													else if ($item->diemchu == "C") echo "style=''>".$item->diemchu;
													else if ($item->diemchu == "D") echo "style='color: orange'>".$item->diemchu;
													else if ($item->diemchu == "F") echo "style='color: red'>".$item->diemchu;
													
												}else{
													if (!in_array($item->hocphan_id, $array_doan)){
														echo " title='Điểm chưa hoàn thiện do chưa đủ dữ liệu hoặc GV chưa nộp bảng điểm'>X";
													}else{
														echo ">".$item->diemchu;
													}
												}
												?></b></td>
												<?php } 
												}else if($item->diem_phu == ",,,,"){?>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td></td>
												<td></td>
												<?php
												}else{?>
												<td align="center" class=" ">{!! $diem_item[0] !!}</td>
												<td align="center" class=" ">{!! $diem_item[1] !!}</td>
												<td align="center" class=" ">{!! $diem_item[2] !!}</td>
												
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td><?php 
													//KIÊM TRA XEM GIANG VIEN DA XAC NHAN DIEM CUOI KY CHUA
													if (($xacnhan != null) || $item->ltrangthai == 1 || $item->ltrangthai == 2){?>
												<a href="/sv/khao-sat-hoc-phan?id=<?php echo $item->hocphan_id;?>"><button type="button" class="btn btn-success">Đánh giá sự cần thiết<br/> của Học phần</button></a>
												<?php }?></td>
												<td></td>
												<?php
												}
											}else{
											?>
												<td align="center" class=" ">{!! $diem_item[0] !!}</td>
												<td align="center" class=" ">{!! $diem_item[1] !!}</td>
												<td align="center" class=" ">{!! $diem_item[2] !!}</td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td align="center" class=" "></td>
												<td><?php 
													if (($xacnhan != null) || $item->ltrangthai == 1 || $item->ltrangthai == 2){?>
												<a href="{!! URL::route('sv.getCauhoikhaosat',$item->idlop) !!}"><button type="button" class="btn btn-primary">Đánh giá lớp học phần</button></a>
												<?php }?></td>
												<td></td>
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