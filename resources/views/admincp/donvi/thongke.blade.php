@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Thống kê tình hình giảng dạy của Đơn vị "Trường ĐH Ngoại Ngữ - Đại học Đà Nẵng"</u></b> </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
		
		<?php
					$i=1;
					foreach ($a as $gv){
						?>
						<b><center><h2><?php echo $gv->chucdanh." ".$gv->hodem." ".$gv->ten;?></h2></center></b>
						
            <table class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Lớp học phần</th>
                    <th>Năm học / học kỳ</th>
                    <th>Điểm danh</th>                
                    <th>Nội dung giảng dạy</th>
                    <th>Báo nghỉ / bù</th>
                    <th>Elearning</th>
                </tr>
                </thead>

                <tbody>
					<?php
					$i=1;
					$sql = "SELECT DISTINCT(a.id), a.*, b.* FROM table_lophocphan AS a, table_namhoc_hocky AS b WHERE a.namhoc = b.id AND a.hocky = b.hocky AND a.id_gv = ".$gv->id. " ORDER BY a.namhoc DESC, a.hocky DESC" ;
					$aa = DB::select($sql);
					
					foreach ($aa as $lhp){
						?>
						<tr>
						<td><?php echo $i++;?></td>
						<td><?php echo $lhp->tenlop;?></td>
						<td>HK <?php echo $lhp->hocky;?> / <?php echo $lhp->nambatdau;?>-<?php echo $lhp->namketthuc;?></td>
						<td><?php
						$max_vangnghi = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi FROM  table_diemdanh WHERE idlop = ".$lhp->id." AND trangthai = 0 ");
						?>
						
							<?php if ($max_vangnghi['0']->maxnghi != null) {?>
							<i>Giảng viên đã điểm danh {{json_encode($max_vangnghi['0']->maxnghi)}} buổi học</i>
							<?php }else{
								echo "GV chưa dùng hệ thống điểm danh";
							}?>
						</td>
						<td>
						<?php 
						$tuan22 = $lhp->tuan;
						$lhp->tuan = str_replace(", ", ",", $lhp->tuan);
						
						$lhp->tuan = Helper::convert_tuan($lhp->tuan);
						
						
					
						
						$baonghi = DB::select("SELECT id FROM table_baonghi WHERE id_lhp = ?", [$lhp->id]);		
						$nghi = count($baonghi) ? "<br/><i>Báo nghỉ: ".count($baonghi)." buổi</i>" : "";

						$sobuoi = $lhp->tuan;
						
						$tuan1 = explode("->", $sobuoi);
						$tuan2 = explode(",", $sobuoi);
						//TRUONG HOP ->
						if (count($tuan1) > 1){
							$sobuoi = (int)$tuan1[1]-(int)$tuan1[0]+1;
						}
						//TRUONG HOP ,
						else if (count($tuan2) > 1){
							$sobuoi = count($tuan2);
						}else{
							$sobuoi = 1;
						}
						
						//DIEM DANH 
						$nguoidaynhapnoidung = DB::select("SELECT * FROM table_lophocphan_noidung WHERE lhp_id = ? GROUP BY DATE(ngaytao)", [$lhp->id]);		
						$nguoidaydiemdanh = DB::select("SELECT * FROM table_diemdanh WHERE idlop = ? GROUP BY DATE(ngaynghi)", [$lhp->id]);		
						$sobuoidiemdanh = count($nguoidaynhapnoidung);
						
						$progress2 = ($sobuoidiemdanh / $sobuoi) * 100;
						
						
						?>
						
						<center><b>TIẾN ĐỘ:</b> Đã dạy <b><?php echo $sobuoidiemdanh;?></b> buổi <b><?php echo $sobuoi;?></b> tổng buổi</center>
						</td>
						<td>
						
									<?php
									$tongnghi = 0;
							 $tongbu = 0;
							 $tongthieu = 0;
							 
									//SO BUOI DA NGHI
									$baonghi = DB::select("SELECT COUNT(d.soTC) AS c, a.id, a.lhp_id, a.tiet AS tietnghi, a.phong, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaonghi, b.lydo, d.soTC FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? AND b.huy = 0 GROUP BY a.tenlop ORDER BY b.ngaybaonghi DESC", [$lhp->id, $lhp->hocky, $lhp->id_gv]);			
									$iii=0;
									foreach($baonghi as $bn){
										$bn->tietnghi = str_replace(">", "", $bn->tietnghi);
										$tam = explode("-", $bn->tietnghi);
										$sotietnghi = $tam[1]-$tam[0]+1;
										
											echo ++$iii.". ".$bn->tenlop." đã nghỉ ".$bn->c." buổi";
											
											// KHONG CO THUC HANH
											if ($bn->lhp_id == ""){
												//MON 3 TIN CHI
												
													echo "- ".($bn->c*$sotietnghi)."  tiết lý thuyết";
													$tongnghi +=($bn->c*$sotietnghi);
												
											// MON CO THUC HANH
											}else{
												
												echo " - ".($bn->c*$sotietnghi)." tiết";
												$tongnghi +=$bn->c*$sotietnghi;
										
											}
											echo ".<br/>";
											
											///CHI TIET RA
											$baonghichitiet = DB::select("SELECT a.*, b.tiet FROM table_baonghi AS a, table_lophocphan  AS b WHERE a.id_lhp = b.id AND a.id_lhp = ?", [$bn->id]);	
											foreach ($baonghichitiet as $bnchitiet){
												$tietnghi2 = str_replace(">", "", $bnchitiet->tiet);
												$tam2 = explode("-", $tietnghi2);
												$sotietnghi2 = $tam2[1]-$tam2[0]+1;
												echo " &nbsp; - Báo nghỉ ngày <b>".substr ($bnchitiet->ngaybaonghi,0, 10)."</b> từ tiết ".$bnchitiet->tiet." (".$sotietnghi2." tiết). Lý do: ".$bnchitiet->lydo."<br/>";
											}
											
									}
									?>
									<?php
									
									//SO BUOI DA BU
									$baobu = DB::select("SELECT  a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, b.phong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ?  ORDER BY ngaybaobu DESC",  [$lhp->id, $lhp->hocky, $lhp->id_gv]);	
									foreach($baobu as $bn){
										
										$bn->tiet = str_replace(">", "", $bn->tiet);
										$tam = explode("-", $bn->tiet);
										if (count($tam) > 1){
										$sotietbu = $tam[1]-$tam[0]+1;
										}
										else{
											//var_dump($tam)."-";
											
										}
										
										
										echo "- ".$bn->tenlop." đã bù ".count($baobu)." buổi";
										if ($bn->lhp_id == ""){
												$tongbu +=$sotietbu;
												echo "-". $sotietbu." tiết lý thuyết";
											
										}else{
											echo "-". $sotietbu." tiết";
											$tongbu +=$sotietbu;
										}
										echo "<br/>";
										
										
										///CHI TIET RA
										$baobuchitiet = DB::select("SELECT a.*, b.tiet FROM table_daybu AS a, table_lophocphan  AS b WHERE a.id_lhp = b.id AND a.id_lhp = ?", [$bn->id]);	
										foreach ($baonghichitiet as $bnchitiet){
											$tietnghi2 = str_replace(">", "", $bnchitiet->tiet);
											$tam2 = explode("-", $tietnghi2);
											$sotietnghi2 = $tam2[1]-$tam2[0]+1;
											//echo " &nbsp; - Báo bù ngày <b>".substr ($bnchitiet->ngaybaobu,0, 10)."</b> từ tiết ".$bnchitiet->tiet." (".$sotietnghi2." tiết)<br/>";
										}
									}
									?>
								<?php
								if ($tongnghi > $tongbu){
									$tongthieu += ($tongnghi - $tongbu);
									?>
									<span style="color: red">Thiếu <b><?php echo ($tongnghi - $tongbu);?></b> tiết</span>
									<?php
								}else{
									echo "Đã bù đủ";
								}
								
								
								?>
								
						</td>
						<td>
						<?php
						if ($lhp->id_elearning != ""){
							?>
						<a target="_blank" href="//elearning.vku.udn.vn/course/view.php?id={!! $lhp->id_elearning !!}">
						Link</a>
						<?php } ?>
						Không sử dụng
						</td>
						</tr>
						<?php
					}
					?>
                </tbody>
            </table>
				<?php 
					}
					?>
				
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop