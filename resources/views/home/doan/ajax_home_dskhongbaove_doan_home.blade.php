
                <td class=" " align="center">
					
				</td>
                <td class=" ">{!! $tenlop !!}
				</td>
				<td width=""><?php echo $giangvien;?></td>
				
				
                <td class=" ">
					<?php
					$lydo = "";
						$i = 0;
						$danhsachchitiet = array();
						
						$danhsachchitiets = json_decode(\App\Helpers\CacheHelper::getRaw('config/lophocphan_lopdoan_'.$nhHienhanh->id.'_'.$nhHienhanh->hocky.'.json'));
						
						foreach ($danhsachchitiets as $ds){
							
							if ($ds->idlop == $id){
								$danhsachchitiet[] = $ds;
							}
						}
						
						
						$sosvhd = count($danhsachchitiet);
						if ($sosvhd > 0){
							$thoigianxacnhan = null;
							$thoigianxacnhans = json_decode(\App\Helpers\CacheHelper::getRaw('config/lophocphan_lopdoan_thoigian_'.$nhHienhanh->id.'_'.$nhHienhanh->hocky.'.json')); 
							foreach ($thoigianxacnhans as $t){
								if ($t->idlop == $danhsachchitiet[0]->idlop){
									$thoigianxacnhan = $t->thoigianxacnhan;
									break;
								}
							}
							
							foreach($danhsachchitiet as $s){
								
								$show = false;
								
								// DUOC XAC NHAN KHONG CHO BAO VE
								 $time2 = strtotime($thoigianxacnhan);

								if ($s->tendetai == "" && $time2 != "") {
									$show = true;
									$lydo = "Sinh viên không đăng ký đề tài với GVHD";
								}else if ($s->filedecuong == "" && $time2 != "") {
									$show = true;
									$time = strtotime($thoigianxacnhan);
									$lydo = "Sinh viên không nộp đề cương (".date('d-m-Y',$time).")";
								}else if ($s->xacnhandecuong == "0"  && $time2 != "") {
									$show = true;
									$lydo = "Giảng viên hướng dẫn không đồng ý duyệt đề cương chi tiết";
								}else if ($s->chophepbaove == "0") {
									$show = true;
									$lydo = "Giảng viên hướng dẫn không đồng ý cho bảo vệ";
								}
								else{
									//NEU CHUA NOP BAI BAO CAO
									if ($s->filebaocao == ""){
										$show = true;
										if (isset($item->thoigiannop)){
											$time = strtotime($item->thoigiannop);
											
											$lydo = "Sinh viên chưa nộp đồ án (".date('d-m-Y',$time).")";
										}else{
											$lydo = "Sinh viên chưa nộp báo cáo";
										}
									}
								}
								
								if ($show){
									$i++;
									
									$sv2 = DB::select("SELECT b.masv, b.hodem, b.ten, b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.id = ?", [$s->id]);
									
									if (count($sv2) > 0){
									?>
									<div class="row">
										<div class="col-md-5">
										<?php
										
										echo $sv2[0]->hodem." ".$sv2[0]->ten." ".$sv2[0]->masv;
										
										
										?>
										
										</div>
										<div class="col-md-7"><i>Lý do: <?php echo $lydo;?></i></div>
									</div>
									<?php
									}
								}
							}
						}
					?>
				</td>
               
			
              