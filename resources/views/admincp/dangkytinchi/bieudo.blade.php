@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách cấu hình và lịch chi tiết đăng ký tín chỉ <a href="/admincp/bieudoserver/<?php echo $id;?>"><button class="btn btn-success" style="float:right">Phân bố server</button></a>

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="">

                    </p>
					
					<?php
					$moc = array();
					
					?>
                    <table style="display:none" id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</td>
                            <td>Tên Khóa</td>
                            <td>Tên Ngành</td>
                            <td>Ghi chú</td>
                            <td>Nhóm, khóa bắt đầu</td>
                            <td>Nhóm, khóa kết thúc</td>
                            
                            <td>Toàn trường bắt đầu</td>
                            <td>Toàn trường kết thúc</td>
                            <td>Hiệu chỉnh bắt đầu</td>
                            <td>Hiệu chỉnh kết thúc</td>
                            
                            <td>Server</td>
                            <td>#</td>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; 
						
						//LIST TAT CA CAC LOP KHOA
						//3->10
						$array_khoaid = array();
						
						$all = DB::select("SELECT * FROM table_sinhvien");
						foreach($all as $a){
							if ($a->khoahoc_id < 3 || $a->khoahoc_id > 10) continue;
							if (!in_array($a->khoahoc_id."_".$a->nganh_id, $array_khoaid)){
								$array_khoaid[] = $a->khoahoc_id."_".$a->nganh_id;
							}
						}
						//$array_khoaid;
						
						
						$dot = DB::select("SELECT c.id AS cid, c.khoahoc, c.tenkhoa, b.tennganh, a.ghichu, a.* FROM table_dangkytinchi_dot_nganh AS a, table_nganh AS b, table_khoahoc AS c WHERE a.nganh_id = b.id AND a.khoahoc_id = c.id");
						$all_nganh = DB::select("SELECT * FROM  table_nganh ");
						$all_khoahoc = DB::select("SELECT * FROM  table_khoahoc ");
						?>
                        @foreach($dot as $item)
						<?php
						if ($item->dot_id != $id) continue;
						foreach (array_keys($array_khoaid, $item->khoahoc_id."_".$item->nganh_id, true) as $key) {
							unset($array_khoaid[$key]);
						}
						
						if (!in_array($item->thoigianbatdau, $moc)){
							$moc[] = $item->thoigianbatdau;
						}
						?>
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                
								<td>Khóa <?php echo $item->tenkhoa."<br/> ".$item->khoahoc;?></td>
								<td><?php echo $item->tennganh;?></td>
								<td><?php echo $item->ghichu;?></td>
								<td><?php echo $item->thoigianbatdau;?></td>
								<td><?php echo $item->thoigianketthuc;?></td>
								
								<td><?php echo $item->thoigiantoantruongbatdau;?></td>
								<td><?php echo $item->thoigiantoantruongketthuc;?></td>
								
								<td><?php echo $item->thoigianhieuchinhbatdau;?></td>
								<td><?php echo $item->thoigianhieuchinhketthuc;?></td>
								<!--
								<td><?php echo $item->batbuoc_combo ? "X" : "";?></td>
								<td><?php echo $item->chohoc_caithien ? "X" : "";?></td>
								<td><?php echo $item->dangkychung_combo ? "X" : "";?></td>
								-->
								<td><?php echo $item->server;?></td>
								<td class=" last"><a href="/admincp/chinh-dot-dang-ky-tin-chi/<?php echo $item->id;?>" name="dslhp"><button class="btn btn-success">Chỉnh sửa</button></a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					<hr/>
					<h2>Các mốc thời gian</h2>
					<script type="text/javascript">
						var popup;
						function SelectName(khoa, nganh) {
							
							popup = window.open("/admincp/bieudo-test/"+khoa+"-"+nganh, "Popup", "width=800,height=9900"); 
							popup.focus();
						}
					</script>
					<?php
					foreach ($moc as $m){
						?>
						
						
						<?php
						$dottt = DB::select("SELECT c.id AS cid, c.khoahoc, c.tenkhoa, b.tennganh, a.ghichu, a.* FROM table_dangkytinchi_dot_nganh AS a, table_nganh AS b, table_khoahoc AS c WHERE a.nganh_id = b.id AND a.khoahoc_id = c.id AND a.thoigianbatdau = ?", [$m]);
						
						$dk1 = 0;
						$dk2 = 0;
						$dk3 = 0;
						?>
						<br/>- <?php echo count($dottt);?> lớp đăng ký cùng lúc vào: <b><?php echo $m;?></b>
						
						<div class="row">
						<div class="col-md-6">
						<?php
						
						
						echo ' <table id="datatable-fixed-header" class="table table-striped table-bordered">';
						$total = 0;
						foreach ($dottt as $dt){
							echo "<tr><td><a  onclick='SelectName(".$dt->khoahoc_id.",".$dt->nganh_id.")'>".$dt->ghichu."</td><td>".$dt->server."</a></td>";
							$slsv = DB::select("SELECT * FROM table_sinhvien WHERE khoahoc_id =? AND nganh_id = ? AND masv NOT IN (SELECT masv FROM table_hocvu_ketqua WHERE type != 7)", [$dt->khoahoc_id, $dt->nganh_id]);
							echo "<td>".count($slsv)."</td>";
							?>
							<td class=" last"><a href="/admincp/chinh-dot-dang-ky-tin-chi/<?php echo $dt->id;?>" name="dslhp"><button class="btn btn-success">Chỉnh sửa</button></a>
							<?php
							echo "<a  onclick='SelectName(".$dt->khoahoc_id.",".$dt->nganh_id.")'><button class='btn btn-warning'>Đăng ký giúp</button></a></td>";
							?>
							<?php
							echo "</tr>";
							$total+=count($slsv);
							
							if ($dt->server == "dk1.vku.udn.vn") $dk1 += count($slsv);
							if ($dt->server == "dk2.vku.udn.vn") $dk2 += count($slsv);
							if ($dt->server == "dk3.vku-udn.edu.vn") $dk3 += count($slsv);
							
						}
						echo "<tr style='font-weight:bold;'><td colspan=2>Tổng cùng lúc</td><td>".$total."</td><td></td></tr>";
						echo "</table>";
						
						$dk1n = ($dk1+$dk2+$dk3) != 0 ? round(($dk1 / ($dk1+$dk2+$dk3))*100,2) : "NaN";
						$dk2n = ($dk1+$dk2+$dk3) != 0 ? round(($dk2 / ($dk1+$dk2+$dk3))*100,2) : "NaN";
						$dk3n = ($dk1+$dk2+$dk3) != 0 ? round(($dk3 / ($dk1+$dk2+$dk3))*100,2) : "NaN";
						?>
						</div>
						<div class="col-md-6">
						
						<table cellspacing="2"  cellpadding="2" border="1" class="table table-striped">
							<thead style="background: #4b77a9; color: #FFF">
								<th>Server</th>
								<th>Số CCU</th>
								<th>%</th>
							</thead>
							<tr>
								<td>dk1.vku.udn.vn:</td>
								<td><?php echo $dk1;?></td>
								<td><?php echo $dk1n;?></td>
							</tr>
							<tr>
								<td>dk2.vku.udn.vn:</td>
								<td><?php echo $dk2;?></td>
								<td><?php echo $dk2n;?></td>
							</tr>
							<tr>
								<td>dk3.vku-udn.edu.vn:</td>
								<td><?php echo $dk3;?></td>
								<td><?php echo $dk3n;?></td>
							</tr>
							
							<tr style="font-weight:bold;">
								<td>Tổng</td>
								<td><?php echo $dk1+$dk2+$dk3;?></td>
								<td>100%</td>
							</tr>
						</table>
						
					
						</div>
						</div>
						<hr/>
						<?php
					}
					
					?>
					
					
					
					
					
					
					
					
					
					
					
					
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop