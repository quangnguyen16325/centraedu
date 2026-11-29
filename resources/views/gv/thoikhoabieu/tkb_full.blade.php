@extends('gv.master')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style class="tkb-modern-css">
/* === TKB Full Modern Redesign === */
.x_panel { font-family: 'Inter', -apple-system, sans-serif; border: none !important; box-shadow: none !important; background: transparent !important; }
.x_title, .x_content > .text-muted { display: none !important; }
.x_content { padding: 0 !important; }

/* Header banner */
.tkb-header {
  background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
  border-radius: 16px;
  padding: 24px 28px;
  margin-bottom: 24px;
  color: #fff;
  box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15);
}
.tkb-header h2 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
.tkb-header p { margin: 6px 0 0; opacity: 0.85; font-size: 14px; }

/* Section alerts */
.alert-success, .alert-warning {
  border: none !important;
  border-radius: 12px !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  padding: 14px 20px !important;
  margin-bottom: 16px !important;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
}
.alert-success { background: linear-gradient(135deg, #059669, #10b981) !important; color: #fff !important; }
.alert-warning { background: linear-gradient(135deg, #d97706, #f59e0b) !important; color: #fff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }

/* Tables Polish */
.table-responsive { overflow-x: auto; border-radius: 14px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); background: #fff; margin-bottom: 30px; }
.table { margin-bottom: 0 !important; background: #fff; width: 100% !important; border-collapse: separate !important; border-spacing: 0 !important; }
table.jambo_table.table { border: none !important; }

/* Thead */
.table thead tr, table.jambo_table thead { background: #f1f5f9 !important; color: #475569 !important; }
.table thead th, table.jambo_table thead th {
  padding: 16px 20px !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  border: none !important;
  border-bottom: 2px solid #e2e8f0 !important;
  white-space: nowrap !important;
}
/* Force first/last th radius if needed */
.table thead th:first-child { border-top-left-radius: 14px; }
.table thead th:last-child { border-top-right-radius: 14px; }

/* Tbody */
.table tbody td {
  padding: 16px 20px !important;
  font-size: 14px !important;
  color: #334155 !important;
  border: none !important;
  border-bottom: 1px solid #f1f5f9 !important;
  vertical-align: middle !important;
  font-weight: 500;
}
.table tbody tr { transition: all .2s ease !important; background: #fff !important; }
.table tbody tr:hover { background: #f8fafc !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.03); position: relative; z-index: 10; cursor: default; }

/* Striped rows override - make it extremely subtle or transparent */
.table-striped > tbody > tr:nth-of-type(odd),
table.jambo_table tbody tr.even { background-color: #fdfdfd !important; }
.table-striped > tbody > tr:nth-of-type(odd):hover,
table.jambo_table tbody tr.even:hover { background-color: #f8fafc !important; }

/* Better Links */
.table tbody td a { color: #2563eb !important; text-decoration: none !important; transition: color .15s !important; }
.table tbody td a:hover { color: #1d4ed8 !important; text-decoration: underline !important; }

/* Status text (b tags) */
.table b[style*="color: red"] { color: #ef4444 !important; background: #fef2f2; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; border: 1px solid #fee2e2; }
.table b[style*="color: #008000"] { color: #059669 !important; background: #ecfdf5; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; border: 1px solid #d1fae5; }
.table span[style*="font-style:italic"] { color: #64748b; font-size: 13px; }

/* Buttons in table */
.table .btn {
  border-radius: 8px !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  padding: 8px 16px !important;
  border: none !important;
  transition: all .2s cubic-bezier(0.4, 0, 0.2, 1) !important;
  white-space: nowrap !important;
  font-family: 'Inter', sans-serif !important;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
}
.table .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important; }
.table .btn-primary { background: linear-gradient(135deg, #3b82f6, #2563eb) !important; }
.table .btn-success { background: linear-gradient(135deg, #10b981, #059669) !important; }
.table .btn-warning { background: linear-gradient(135deg, #f59e0b, #d97706) !important; color: #fff !important; }
.table .btn-light { background: #fff !important; color: #475569 !important; border: 1px solid #cbd5e1 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important; }
.table .btn-light:hover { background: #f8fafc !important; color: #0f172a !important; border-color: #94a3b8 !important; }

/* DataTables specific overrides */
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px !important; border: 1px solid #e2e8f0 !important; background: #fff !important; color: #475569 !important; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #2563eb !important; color: #fff !important; border-color: #2563eb !important; }
.dataTables_wrapper .dataTables_filter input { border-radius: 8px !important; border: 1px solid #cbd5e1 !important; padding: 6px 12px !important; outline: none; }
.dataTables_wrapper .dataTables_filter input:focus { border-color: #3b82f6 !important; box-shadow: 0 0 0 3px rgba(59,130,246,0.1) !important; }

/* Modal tweaks to ensure they still look good */
.btn-group { display: inline-flex !important; gap: 6px; }

/* Sub-row tweaks for grouped classes */
.table tbody td:first-child { color: #94a3b8 !important; font-weight: 600; }
</style>

<!-- page content -->
  <!-- top tiles -->
  <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  ?>

  <div class="tkb-header">
  <h2><i class="fa fa-calendar"></i> Danh sách lớp học phần</h2>
  <p>Thời khóa biểu toàn bộ học kỳ</p>
</div>
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thời khóa biểu của giảng viên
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
            
          </small>
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
		<!--
    	<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			 - Tổ Đào tạo thông báo, giảng viên tham gia giảng dạy học kỳ 1 năm học 2019-2020, vui lòng nhập điểm trước ngày <b>13/01/2020</b> để Khoa thực hiện xét học vụ đúng thời gian theo quy định. GV có thể nhập điểm tại <a href="/gv/lophp">đây</a>.
			  <br/>Tổ Đào tạo nhờ GV thông báo giúp cho sinh viên về thời gian nộp học phí HK2 năm học 2019-2020. Sau thời gian quy định, những sinh viên chưa nộp học phí sẽ bị loại khỏi danh sách các lớp học phần.
					<ul>
						<li>Thứ 3, ngày 07/01/2020 (đối với sinh viên khóa 17, 18)</li>
						<li>Thứ 3, ngày 11/02/2020 (đối với sinh viên khóa 19)</li>
					</ul>
				
			  
			</div>-->
    
        </p>
		<style>
		.btn-group {display:none }
		</style>
		
		<?php
		
			$baobu = array();
			foreach ($baobu2 as $b){
				
				foreach($dsLophp as $l){
					if ($b->id == $l->id){
						$baobu[] = $b;
					}
				}
			}
			$baonghi = array();
			foreach ($baonghi2 as $b){
				foreach($dsLophp as $l){
					if ($b->id == $l->id){
						$baonghi[] = $b;
					}
				}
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
		$cotiet = false;
		
		
			foreach($dsLophp as $item){
				if ($item->thu == $weekday) { 
					$cotiet = true;
					break;
				}
			}
			if ($cotiet){ ?>
			<div class="alert alert-success">
		  <strong>Quản lý lớp học phần ngày hôm nay (Tuần <?php echo $tuanhientai;?>)</strong> 
		</div>
		
		
		
        <div class="table-responsive"><table id="datatable-buttons2" class="table table-striped jambo_table bulk_action">
		
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Lớp học phần</th>
            <th class="hidden-xs">Số lượng</th>
            <th>Thời khóa biểu</th>
            <th>Thời gian kết thúc</th>
            <th colspan="2" align="center"><div style="text-align:center">Quản lý lớp</div></th>
          </tr>
          </thead>
				
          <tbody class="lophocphan">
          <?php $stt=1; 
		  
		  ?>
            @foreach($dsLophp as $item)
			
			
			<?php
			$item->tuan = str_replace(" ", "", $item->tuan);
			//ĐẾM SỐ LƯỢNG SV
			  $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			 
			$down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			$item->tuan = str_replace(" ", ",", $item->tuan);
			
			$item->tuan2 = $item->tuan;
			
			$item->tuan = Helper::convert_tuan($item->tuan);
		
					
			if (strpos(",".$item->tuan.",", ",".$tuanhientai.",") !== false) {
				
			}else{
				continue;
			}
			

			
			if ($item->thu != $weekday) continue;
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $doan = DB::select("SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ".$item->id);					
			  $num = $doan[0]->num;
			?>
              <tr class="even pointer">
                <td  class="hidden-xs" align="center">{!! $stt++ !!}</td>
                <td class=" ">
				
				
				<?php
				if ($item->lhp_id == "" || ($item->lhp_id != "" && $num > 0)){
				?>
					<span>{!! $item->tenlop !!}</span>
				<?php
				}else{
				?>
					<span style="font-style:italic">{!! $item->tenlop !!}</span>
				
				<?php
				}
				?>
				</td>
                <td class="hidden-xs">{!! $soluong!!}</td><?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
                <td class=" ">Tuần {!! $item->tuan2 !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
                <td>
				  <?php
				  
				   if ($item->tuan != ""){
							$tuanhientai2 = $tuanhientai;
							try{
								switch($item->thu){
									case "Hai": if (date('w')<1) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Ba": if (date('w')<2) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Tư": if (date('w')<3) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Năm": if (date('w')<4) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Sáu": if (date('w')<5) $tuanhientai2 = (int)$tuanhientai-1; break;
									case "Bảy": if (date('w')<6) $tuanhientai2 = (int)$tuanhientai-1; break;
								}
								
								$ahientai = explode(",".$tuanhientai2.",", $item->tuan);
								
								if (count($ahientai)>1){
									
									$aaa = explode(",", $ahientai[1]);
									$down = count($aaa);
								}else{
									//LAST
									$last = explode(",", $item->tuan);
									$down = (int)$last[count($last)-1] - (int)$tuanhientai2;
								}
								
								if ($down == 0){
									
									$tuanhientai2++;
									$ahientai = explode($tuanhientai2.",", $item->tuan);
									if (count($ahientai)>1){
										
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa);
										
									}else{
										//LAST
										$last = explode(",", $item->tuan);
										$down = (int)$last[count($last)-1] - (int)$tuanhientai2;
									}
								}
								
								if ($down <0){
									echo "<b style='color: #008000'><!--Lớp đã kết thúc--></b>";
								}else if ($down == 0){
									echo "<!--Đây là tuần học cuối cùng-->";
								}else{
									echo "Còn <b style='color: red'>".$down."</b> tuần học";
								}
							}
							catch(Exception $e) {
								
							}
					}	
					?>
				  </td>
                <?php
				if ($num > 0){
				?>
				<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
				
				</td>
				<td align="center" >
				<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
                </td>
				
				<?php }else{?>
				<td align="center" class=" last"><a class="hidden-xs" href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-success">Lịch trình<span class="hidden-xs"> giảng day</span></button></a></td>
				<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
				
				
				
				<div class="modal fade" id="email_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 
							$dslop = DB::table('table_svlophocphan')
								->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
								->where('table_svlophocphan.idlop',$item->id)
								->select('table_sinhvien.email')
								->get();
							
							$email_tv = "";
							foreach($dslop as $d){
								
								try{
									if ($d->email != null){
										$email_tv .= $d->email."; ";
									}
								}catch(Exception $e) {
								}
							}
							
							?>
							<form action="#" method="post">
							
                          
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo lớp học phần ".$item->tenlop;?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					<a href="#">
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Gửi email</button>
					</a>
					<a href="/gv/danh-sach-lop/<?php echo $item->id;?>">
						<button type="button" class="btn btn-light">Danh sách lớp</button>
					</a>
				</td>
				
				<?php } ?>
              </tr>
            @endforeach
          </tbody>
        </table>
</div>
		<?php
			}
			
			if ($cotiet){
			?>
			
		<div class="alert alert-warning">
		  <strong>Quản lý lớp học phần các ngày khác</strong> 
		</div>
		<?php
			}
			?>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Lớp học phần</th>
            <th class="hidden-xs">Số lượng</th>
            <th>Thời khóa biểu</th>
            <th>Thời gian kết thúc</th>
			
            <th colspan="2" align="center"><div style="text-align:center">Quản lý lớp</div></th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $ten=""; ?>
            @foreach($dsLophp as $item)
			<?php
			
			$item->tuan = str_replace(" ", "", $item->tuan);
			
			  $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			  
			  $down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			$item->tuan = str_replace(" ", ",", $item->tuan);
						
			if (!isset($item->tuan2)){
				$item->tuan2 = $item->tuan;
			}
			
			
			$item->tuan = Helper::convert_tuan($item->tuan);

			
			if ($item->thu == $weekday) continue;
			
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $doan = DB::select("SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ".$item->id);					
			  $num = $doan[0]->num;
			?>
              <tr class="even pointer">
                 <td class="hidden-xs" align="center">
				<?php 
				$daco = true;
				$tenhientai = str_replace("_", "", $item->tenlop);
				$tenhientai = str_replace("_", "",  $tenhientai);
			
					
				if ($ten == "" || $tenhientai != $ten){
					$i++;
					
					echo $i;
				}else{
					
					$daco = false;
					echo $i;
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
                <td class="hidden-xs">{!! $soluong !!}</td>
				<?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
                <td class=" ">Tuần {!! $item->tuan2 !!} | {!! $item->phong !!} | {!! $item->thu !!} | {!! $item->tiet !!}</td>
				 <td>
				  <?php
				   if ($item->tuan != ""){
					   
							$tuanhientai2 = $tuanhientai;
							
							try{
								
								switch($item->thu){
									case "Hai": if (date('w')<1) $tuanhientai2 = $tuanhientai-1; break;
									case "Ba": if (date('w')<2) $tuanhientai2 = $tuanhientai-1; break;
									case "Tư": if (date('w')<3) $tuanhientai2 = $tuanhientai-1; break;
									case "Năm": if (date('w')<4) $tuanhientai2 = $tuanhientai-1; break;
									case "Sáu": if (date('w')<5) $tuanhientai2 = $tuanhientai-1; break;
									case "Bảy": if (date('w')<6) $tuanhientai2 = $tuanhientai-1; break;
								}
								
								
								$ahientai = explode(",".$tuanhientai2.",", $item->tuan);
								
								if (count($ahientai)>1){
									$aaa = explode(",", $ahientai[1]);
									$down = count($aaa);

								}
								else{
									//LAST
									$last = explode(",", $item->tuan);
									$down = $last[count($last)-1] - $tuanhientai2;
									
									
								}
								
								
								
								if ($down == 0){
									
									$tuanhientai2++;
									$ahientai = explode($tuanhientai2.",", $item->tuan);
									if (count($ahientai)>1){
										
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa);
									}
								}
								if ($down <0){
									echo "<b style='color: #008000'><!--Lớp đã kết thúc--></b>";
								}else if ($down == 0){
									echo "<!--Đây là tuần học cuối cùng-->";
								}else{
									echo "Còn <b style='color: red'>".$down."</b> tuần học";
								}
							}
							catch(Exception $e) {
							}
					}	
					?>
				  </td>
                
				
				<?php
				if ($num > 0){
				?>
				<td align="center" class="hidden-xs">
				
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
                </td>
<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')" class="btn btn-light">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
<div class="visible-xs">
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
</div>

</td>
				
				
				
				<?php }else{?>
				<td align="center" class=" last"><a class="hidden-xs" href="{!! URL::route('gv.getNoiDungGiangDay',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-success">Lịch trình<span class="hidden-xs"> giảng day</span></button></a></td>
				<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')"  class="btn btn-light">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
				
				</td>
				
				<?php } ?>
              </tr>
            @endforeach
          </tbody>
        </table>
</div>
		
      </div>
    </div>
  </div>

  <script type="text/javascript">
   

      function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
      {
          var url = "{{ url('get_ajax_hocky') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 2, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky = $(this).val();
              $namhoc = $('.namhoc').val();
              $id_gv = "{!! $ttGv['id'] !!}";
              loadModelsSelectHocky($hocky,$namhoc,$id_gv);
          });
      });

      function loadModelsSelectNamhoc(_hocky,_namhoc,_id_gv)
      {
          var url = "{{ url('get_ajax_namhoc') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 2, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.namhoc').change(function(){
              $hocky = $('.hocky').val();
              $namhoc = $(this).val();
              $id_gv = "{!! $ttGv['id'] !!}";
              loadModelsSelectNamhoc($hocky,$namhoc,$id_gv);
          });
      });
  </script>
  
  
  <!-- /top tiles -->
<!-- /page content -->
@stop