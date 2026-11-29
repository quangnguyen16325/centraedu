@extends('gv.master')

@section('title', 'Báo cáo tình trạng covid')
@section('header')
@endsection
@section('content')
    
	<div class="col-md-1">&nbsp;</div>
		<div class="col-md-3">
			<img src="https://images01.nicepage.com/c461c07a441a5d220e8feb1a/cfa6c99854355bbe9657839a/r-min.jpg" width="100%" />
		</div>
		<div class="col-xs-12 col-md-7">
			
			<div class="alert alert-success">
			  <strong>Khai báo tình hình giảng viên F0, F1 và vùng dịch cấp độ 4</strong> 
			</div>
			
			
				<?php
				
				$sv = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$id]);
				
				
				?>
				<div class="row">
				<div class="col-md-9">
						<div class="profile_pic">
						 <img src="<?php 
							$hinh = str_replace("@vku.udn.vn", "", $sv[0]->email);
							
							echo "https://vku.udn.vn/uploads/cocau/".$hinh.".png";
							?>" class="img-circle profile_img">
					  </div>
					 </div>
			  
					<div class="col-md-9">
						Họ và tên:  <b><?php echo $sv[0]->chucdanh." ".$sv[0]->hodem." ".$sv[0]->ten;?></b>
					</div>
					<div class="col-md-9">
						Điện thoại:  <b><?php echo $sv[0]->phone;?></b>
					</div>
					<div class="col-md-9">
						Email:  <b><?php echo $sv[0]->email;?></b>
					</div>
					
					
					
				<br style="clear:both"/>
				<hr/>
				<?php
				$nhiemcovid = DB::select("SELECT * FROM table_giangvien_covid WHERE id_giangvien = ? AND trangthai = 0", [$id]);
				if ($nhiemcovid != null){
				?>
				<div class="row">
					<div class="col-md-4">
				<h3> Trạng thái sức khỏe
				</div>
				<div class="col-md-8 col-xs-12">
				
				<h3 style="color:red">Đang là F0, F1 hoặc ở vùng dịch cấp 4</h3>
				
					
				</div>
				</div>
				
				
				<div class="row">
					<div class="col-md-4">
				<h3> Ngày cập nhật
				</div>
				<div class="col-md-8 col-xs-12">
				
				<h3 style="color:red"><?php echo  Carbon::parse($nhiemcovid[0]->ngaymacbenh);?></h3>
				
					
				</div>
				</div>
				
				<?php
				
				
				?>
				
				<div class="row">
					<div class="col-md-4">
				<h3> Trạng thái khai báo đang  là</h3>
				</div>
				<div class="col-md-8 col-xs-12">
				<h3> 
				Hết là F0, F1 hoặc không ở vùng dịch cấp độ 4
				</h3>
				</div>
				</div>
				<br/>
				
				
				</h3>
				<br/>
				<center>
				<?php
				$ngaymacbenh = strtotime($nhiemcovid[0]->ngaymacbenh);
				
				if (time() - $ngaymacbenh < 86400){
				?>
				<a onclick="return confirm('Tôi cam kết khai báo trung thực và chịu trách nhiệm về khai báo của mình.\nNếu phát hiện gian dối trong khai báo, tôi xin chịu hoàn toàn trách nhiệm với Nhà trường')" href="/canhan/huy-khai-bao-covid/<?php echo $id;?>">
				<button class="btn btn-lg btn-warning">Hủy khai báo do nhầm</button></a>
				<?php
				}
				?>
				
				<a onclick="return confirm('Tôi cam kết khai báo trung thực và chịu trách nhiệm về khai báo của mình.\nNếu phát hiện gian dối trong khai báo, tôi xin chịu hoàn toàn trách nhiệm với Nhà trường')" href="/canhan/cap-nhat-covid/<?php echo $id;?>">
				<button class="btn btn-lg btn-success">Khai báo hết là F0 <br class="visible-xs"/>hoặc không còn ở vùng dịch cấp độ 4</button></a>
				
				<a onclick="return confirm('Tôi cam kết khai báo trung thực và chịu trách nhiệm về khai báo của mình.\nNếu phát hiện gian dối trong khai báo, tôi xin chịu hoàn toàn trách nhiệm với Nhà trường')" href="/canhan/cap-nhat-covid<?php echo $id;?>">
				<button class="btn btn-lg btn-success">Khai báo hết là F1</button></a>
				
				</center>
				
				
				<?php
				}else{
				?>
				<div class="row">
					<div class="col-md-4">
				<h3> Trạng thái sức khỏe
				</div>
				<div class="col-md-8 col-xs-12">
				
				<h3 style="color:blue">Bình thường</h3>
				
					
				</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
				<h3> Tôi xin khai báo đang ở trạng thái là</h3>
				</div>
				<div class="col-md-8 col-xs-12">
				<h3> 
				F0 hoặc F1 hoặc ở vùng dịch cấp độ 4
				</h3>
				</div>
				</div>
				<br/>
				
				</h3>
				<br/>
				<center>
				<a onclick="return confirm('Tôi cam kết khai báo trung thực và chịu trách nhiệm về khai báo của mình')" href="/canhan/cap-nhat-covid/<?php echo $id;?>">
				<button class="btn btn-lg btn-danger">Khai báo đang là F0 hoặc F1 hoặc ở vùng dịch cấp độ 4</button></a></center>
				<?php
				}
				?>
				
				<br/>
				<br/>
				<div style="padding:10px; margin:10px;color: #856404;background-color: #fff3cd;border-color: #ffeeba;" role="alert">
				  <strong>Ghi chú!</strong> <br/>Sinh viên trong diện sau sẽ không được đến trường học trực tiếp: <br/>
								- F0<br/>
								- F1<br/>
								- Đang ở tại vùng dịch cấp độ 4<br/>
								
								<br/>
								Sinh viên phải cam kết khai báo trung thực và chịu trách nhiệm về khai báo của mình
				 
				</div>




				
				

				<hr/>
				<div class="alert alert-warning">
			  <strong>Các lớp học phần của SV sẽ tự động chuyển sang chế độ học online cho đến khi SV cập nhật lại tình trạng</strong> 
			  
			  </div>
			  <?php
			  $nhHienhanh = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
			  
			  $tuanhientai = isset($_GET['tuan']) ? $_GET['tuan'] : $tuanhientai;
			  $tuanhientai = (int)$tuanhientai;
			  $tuanhientai2 = $tuanhientai;
			  
			  
			  
			$dsLophp = DB::select( "SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.id = ".$id."  AND a.hocky= ".$nhHienhanh->hocky." AND a.namhoc = ".$nhHienhanh->id." ORDER BY a.id_hocphan ");
			
			if ($tuanhientai >= 20 && $tuanhientai <= 25){
				$dsLophp = DB::select( "SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.id = ".$id." AND a.namhoc = ".$nhHienhanh->id." ORDER BY tenlop, lhp_id ");
			}
			
			if ($nhHienhanh->hocky == 2){
				$ds_lophp2 = DB::select( "SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email LIKE ".$id." AND a.hocky= 3 AND a.namhoc = ".$nhHienhanh->id." ORDER BY a.id_hocphan ");
				$dsLophp = array_merge($ds_lophp2, $dsLophp);
			}
			
			  $nhHienhanh = App\Entity\Namhoc::select('id','nambatdau','namketthuc','hocky','trangthai')->where('hienhanh',1)->first();
			

			$tuanbatdau2 = $nhHienhanh->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
			  
			  $tuanhientai = isset($_GET['tuan']) ? $_GET['tuan'] : $tuanhientai;
			  $tuanhientai = (int)$tuanhientai;
			  $tuanhientai2 = $tuanhientai;
			  
			  
			  
			  $ngaythu2 = gmdate("Y-m-d", $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+7*60*60);
			  $ngaythu7 = gmdate("Y-m-d", $ngaybatdau2 + ($tuanhientai - 1) *7* 24*60*60+7*24*60*60+7*60*60);
			  
			$baonghi2 = DB::select("SELECT DISTINCT(a.tenlop),  a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten,a.phong AS tenphong, a.tiet,  b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= '".$ngaythu2."' AND DATE(b.ngaybaonghi) < '".$ngaythu7."' AND b.huy = 0 ORDER BY b.ngaybaonghi DESC", [$nhHienhanh->id, $nhHienhanh->hocky]);		
			
			$baonghi = array();
			$baobu = array();
			foreach ($baonghi2 as $b){
				foreach($dsLophp as $l){
					if ($b->id == $l->id){
						$baonghi[] = $b;
						$l->tenlop = $l->tenlop;
					}
				}
			}
			
			$baobu2 = DB::select("SELECT DISTINCT(a.tenlop),  a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) >= '".$ngaythu2."' AND DATE(b.ngaybaobu) < '".$ngaythu7."' AND b.huy = 0  ORDER BY ngaybaobu DESC", [$nhHienhanh->id, $nhHienhanh->hocky]);		
			
			
			$array_id = array();
			foreach ($baobu2 as $b){
				foreach($dsLophp as $l){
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
						$b->id_hocphan = "";
						$b->lhp_id = "";
						$b->thu = $thu;
						$b->tuan = (string)$tuanhientai2;
						$b->phong = $b->tenphong;
						$b->tiet = str_replace("-->", "->", str_replace("-", "->", $b->tiet));
						
						if (!in_array($b->bid, $array_id)){
							$array_id[] = $b->bid;
							$b->tenlop = $b->tenlop;
							$baobu[] = $b;
							$dsLophp[] = $b;
						}
					}
				}
			}
			
			
			$slsv_lhp = json_decode(\App\Helpers\CacheHelper::getRaw('config/slsv_lhp.json'));
			
			foreach ($dsLophp as $lhp){
					foreach ($slsv_lhp as $sl){
						if ($lhp->id == $sl->idlop){
							$lhp->soluong = $sl->soluong;
							break;
						}
					}
			}
			
			
			  ?>
			  
			  
			  <div class="table-responsive">
                      <table class="table table-striped jambo_table bulk_action">
                      <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Lớp học phần</th>
            <th class="hidden-xs">Số lượng</th>
            <th>Thời khóa biểu</th>
            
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
					
				</td>
				
				<?php } ?>
              </tr>
            @endforeach
          </tbody>
                      </table>
                    </div>
			</div>
			
			

		</div>

@endsection
