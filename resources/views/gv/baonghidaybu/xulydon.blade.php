@extends('gv.master')
@section('content')
    <!-- page content -->
	 
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
					<div class="alert alert-warning">
                        <b>Theo dõi tình trạng chưa nộp đơn báo nghỉ (trong trường hợp báo trước 02 ngày hoặc nghỉ đột xuất)</b>
					</div>
						<br style="clear:both"/>
						Giảng viên có lý do chính đáng đã báo nghỉ dạy cần nộp phiếu báo nghỉ có xác nhận của khoa chuyên môn nộp cho phòng Đào tạo, tải mẫu báo nghỉ dạy <a href="http://vku.udn.vn/tai-nguyen" target="blank"><b>tại đây</b></a>.

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <table  class="table table-striped jambo_table bulk_action">
						  <tdead>
						  <tr>
							<td align="center">STT</td>
							<td>Tên GV </td>
							<td>Lớp báo nghỉ</td>
							<td>Lý do</td>
							<td>Thời điểm báo nghỉ</td>
							<td>Thời gian báo nghỉ</td>
							<td>Trễ hạn</td>

						  </tr>
						  </tdead>

						  <tbody>
						  <?php $stt=0; ?>
							<?php
							
							$email = session()->get('email');
							
							$chuanopdon = DB::select("SELECT b.tenlop, c.phone, c.chucdanh, c.hodem, c.ten, a.*, b.id as bid FROM table_baonghi AS a,table_lophocphan AS b,table_giangvien AS c WHERE a.id_lhp = b.id AND b.id_gv = c.id AND (a.daotao_nhandon = 1 OR a.daotao_nhandon = 0) AND date(a.ngaybaonghi) > '2021-10-07' AND c.email = ? ", [$email]);
							?>
							@foreach($chuanopdon as $item)
							<?php
							  
							  $date2 = new Datetime($item->thoidiembaonghi);
							  $date1 = new DateTime($item->ngaybaonghi);
								

								$a = $date1->diff($date2);
								 

							if ($a->days < 2){
							?>
							  <tr>
								<td align="center"><?php echo ++$stt;?></td>
								<td style="font-weight:bold"><?php echo $item->chucdanh." ".$item->hodem." ".$item->ten;?><br/>
								<i><?php echo $item->phone;?></i></td>
								<td><?php echo $item->tenlop;?></td>
								<td><?php echo $item->lydo;?></td>
								<td><?php echo  date_format(new DateTime($item->thoidiembaonghi), 'd/m/Y H:m:s')?>
								<?php
								if ($item->thanhtra_id != ""){
									?><br/>
								<b style="color: red">TT ghi nhận</b>
								<?php } ?>
								</td>
								<td><?php echo  date_format(new DateTime($item->ngaybaonghi), 'd/m/Y')?>
								<?php
								
								$temp = DB::select("SELECT * FROM table_thanhtra WHERE idlop = ? AND minhchung != ''", [$item->bid]);
								if (count($temp) > 0){
									$minhchung = str_replace("|", "", $temp[0]->minhchung);
									echo "<br/><a style='color: red' target='_blank' href='/uploads/".$minhchung."'>Xem minh chứng</a>";
								}
								
								
								?>
								
								</td>
								<td>
								<span style="color: red">
								<?php
								$now = time(); // or your date as well
								$your_date = strtotime($item->ngaybaonghi);
								$datediff = $now - $your_date;

								echo round($datediff / (60 * 60 * 24));
								
								?> ngày
								</span>
								</td>
								

							  </tr>
							<?php
							}
							?>
							 @endforeach

						  </tbody>
						</table>
                    </div>
                </div>
				
				<div class="x_panel">
                    <div class="x_title">
					<div class="alert alert-success">
                        <b>Theo dõi tình trạng Đã nộp đơn</b>
					</div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <table  class="table table-striped jambo_table bulk_action">
						  <tdead>
						  <tr>
							<td align="center">STT</td>
							<td>Tên GV </td>
							<td>Lớp báo nghỉ</td>
							<td>Lý do</td>
							<td>Thời gian báo nghỉ</td>
							<td>Trễ hạn</td>
							<td>Ghi nhận đơn ngày</td>

						  </tr>
						  </tdead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							$chuanopdon = DB::select("SELECT b.tenlop, c.phone, c.chucdanh, c.hodem, c.ten, a.* FROM table_baonghi AS a,table_lophocphan AS b,table_giangvien AS c WHERE a.id_lhp = b.id AND b.id_gv = c.id AND (a.daotao_nhandon = 2)  AND c.email = ? ", [$email]);
							?>
							@foreach($chuanopdon as $item)
							  <tr>
								<td align="center"><?php echo ++$stt;?></td>
								<td><?php echo $item->chucdanh." ".$item->hodem." ".$item->ten;?><br/>
								<i><?php echo $item->phone;?></i></td>
								<td><?php echo $item->tenlop;?></td>
								<td><?php echo $item->lydo;?></td>
								<td><?php echo  date_format(new DateTime($item->ngaybaonghi), 'd/m/Y')?></td>
								<td>
								<span style="color: red">
								<?php
								$now = time(); // or your date as well
								$your_date = strtotime($item->ngaybaonghi);
								$datediff = $now - $your_date;

								echo round($datediff / (60 * 60 * 24));
								
								?> ngày
								</span>
								</td>
								<td><?php echo  date_format(new DateTime($item->daotao_nhandon_time), 'd/m/Y')?></td>

							  </tr>
							 @endforeach

						  </tbody>
						</table>
                    </div>
                </div>
			

        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
   
@stop
