@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
  

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Báo cáo về tình hình họp lớp sinh hoạt Học kỳ {!! $namhh->hocky !!}, năm học {!! $namhh->nambatdau !!} - {!! $namhh->namketthuc !!} &nbsp;(Đổi  <i onclick="$('.user-profile').click(); $('.user-profile').parent().addClass('open')" class="fa fa-calendar"></i>)</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
		<style>
		#datatable-buttons {width: 100% !important}
		.btn-group {display:none }
		</style>
		
		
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
			
		<table style="background: #FFF" id="datatable-buttons2" class="table table-striped jambo_table bulk_action">
		  <thead>
          <tr>
            <th class="hidden-xs" style="text-align:center">STT</th>
            <th>Lớp sinh hoạt</th>
            <th class="hidden-xs" style="text-align:center">SL</th>
            <th class="hidden-xs" >Thời khóa biểu họp lớp</th>
            
            <th  align="center"><div style="text-align:center">Trạng thái - Báo cáo</div></th>
            <th class="hidden-xs" align="center"><div style="text-align:center">Tương tác với lớp</div></th>
            
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1;$ten = "";$i=0;
		  
		  ?>
		  
            @foreach($dsLophp as $item)
			
			
			<?php
			
			
			//ĐẾM SỐ LƯỢNG SV
			  $soluong = DB::select("SELECT COUNT(id) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			  
			  	//23,27,29,31, 33,35,37,39
				//27->39
				//21->24, 27->33
				
			
			$item->tuan2 = $item->tuan;
			$down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			$item->tuan = str_replace(" ", "", $item->tuan);
			
			
			$item->tuan = Helper::convert_tuan($item->tuan);
				
			
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $doan = DB::select("SELECT COUNT(id) AS num FROM table_doan_caidat WHERE doan_id = ".$item->id);					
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
				
				<td class=" ">
			
											<?php
				
												$tenhientai = str_replace("_", "", $item->tenlop);
												if ($ten == "" || $tenhientai != $ten || (strpos($ten, '-') !== false)){
													
													$item->tenlop = str_replace("_", "", $item->tenlop);
											?>
											
													
													<a style="font-size:17px;" href="#"><b>{!! $item->tenlop !!}</b></a><br/>
													<br/>
													GVCN: <b>
													<?php
														$gv = DB::select("SELECT chucdanh, hodem, ten FROM table_giangvien WHERE id = ?", [$item->id_gv]);
														echo $gv[0]->chucdanh." ".$gv[0]->hodem." ".$gv[0]->ten;
													?>
													</b>
													<br/>
													<!--<a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-lg btn-success">Điểm danh họp lớp</button></a>-->
													<br/>
													<?php
													$pieces = explode(' ', $item->tenlop);
													$lop = array_pop($pieces);
													$tenlop = DB::select("SELECT id FROM table_lopsh WHERE tenlop = ?", [$lop]);
													$lopid = $tenlop ? $tenlop[0]->id : "";
													
													?>
													<a href="/chunhiem/hoplop/danh-sach?lopid=<?php echo $lopid;?>"><button type="button" class="btn btn-lg btn-success">Ghi biên bản họp lớp</button></a>
													
													
												
											<?php				
												}else{
												?>
													
												<?php					
												}
												
												//DAT TEN CHO CAI SAU
												$ten = $item->tenlop;
												
											?><?php
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?>
				
				<div class="d-block hidden-sm hidden-lg"><hr/><b>Thời khóa biểu:</b><br/>{!! $item->tuan2 !!} <br/>{!! $item->phong !!}<br/> Thứ {!! $item->thu !!}<br/> {!! $item->tiet !!}</div>
				</td>
                <td class="hidden-xs" align="center"><div style="text-align:center">{!! $soluong!!}</div></td>
                <td class="hidden-xs">{!! $item->tuan2 !!}<br/>
				tại <b>Phòng {!! $item->phong !!}</b>
				<br/> vào <b>Thứ {!! $item->thu !!}</b>
				<br/> Tiết <b>{!! $item->tiet !!}</b></td>
                <td  >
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
								
								$item->tuan = Helper::convert_tuan($item->tuan);
								
								
								$ahientai = explode(",".$tuanhientai.",", $item->tuan);
								
								if (count($ahientai)>1){
									
									$aaa = explode(",", $ahientai[1]);
									$down = count($aaa);
									
								}else{
									//LAST
									$last = explode(",", $item->tuan);
									if ($item->tuan != ","){
										$down = (int)$last[count($last)-1] - (int)$tuanhientai;
									}else{
										//$down = 100;
									}
									
								}
								
								if ($down == 0){
									
									$tuanhientai2++;
									$ahientai = explode($tuanhientai.",", $item->tuan);
									if (count($ahientai)>1){
										
										$aaa = explode(",", $ahientai[1]);
										$down = count($aaa) - 1;
										
									}else{
										//LAST
										$last = explode(",", $item->tuan);
										$down = (int)$last[count($last)-1] - (int)$tuanhientai - 1;
									}
								}
								if ($down > 20){
									
								}else if ($down <0){
									//echo "<b style='color: #008000'>Lớp đã kết thúc</b>";
								}else if ($down == 0){
									//echo "Còn 1 buổi học cuối";
								}else{
									//echo "Còn <b style='color: red'>".$down."</b> buổi học";
								}
							}
							catch(Exception $e) {
								
							}
					}	
					?>
					<br/>
					<?php 
						$tuan22 = $item->tuan;
						$item->tuan = str_replace(", ", ",", $item->tuan);
						$item->tuan = Helper::convert_tuan($item->tuan);
						$test = explode(",", $item->tuan);
						$sobuoithucte = 0;
						foreach($test as $t){
							$sobuoithucte++;
							if ($tuanhientai == $t){
								break;
							}
						}
						
					$sobuoi = $item->tuan;
					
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
					
						$nguoidaynhapnoidung = DB::select("SELECT id FROM table_lophocphan_noidung WHERE lhp_id = ? GROUP BY DATE(ngaytao)", [$item->id]);		
						
						$sobuoidiemdanh = count($nguoidaynhapnoidung);
						
						$progress2 = ($sobuoidiemdanh / $sobuoi) * 100;
						
					?>
					<!--
					<center><b>TIẾN ĐỘ HỌP LỚP TRONG HỌC KỲ:</b> 
					<br/>Đã điểm danh <b><?php echo $sobuoidiemdanh;?></b> buổi / <b> <b><?php echo $sobuoi;?></b> tổng buổi của học kỳ</center>
					<br/>
						<div class="progress md-progress" style="margin:5px 0px">
							<div class="progress-bar" role="progressbar" style="background: red;width: <?php echo ($sobuoidiemdanh/$sobuoi) * 100;?>%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						<div class="progress md-progress" style="margin:5px 0px">
							<div class="progress-bar" role="progressbar" style="background: #1abb9c; width: <?php echo ($sobuoithucte/$sobuoi) * 100;?>%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						<div class="progress md-progress" style="margin:5px 0px; background: rgba(52,73,94,.94) !important;">
							<div style="" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						-->
				
                <?php
				if ($num > 0){
				?>
				<!--<a href="{!! URL::route('gv.getTonghopDD',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-light">Quá trình điểm danh</button></a>-->
				
				
				</td>
				<td align="center" class="row last hidden-xs" style="padding-left:0px;">
				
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
					<div class="col-md-5"  style="padding:0">
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Email</button>
					</div>
					<div class="col-md-5"  style="padding:0">
					  <div class="btn-group" style="display:block">
						<button type="button" class="btn btn-light dropdown-toggle" data-toggle="dropdown">
						Danh sách <span class="caret"></span></button>
						<ul style="margin:34px 0px 0px -30px" class="dropdown-menu" role="menu">
						  <li><a href="/gv/danh-sach-lop/<?php echo $item->id;?>">Bản in PDF</a></li>
						  <li><a href="/gv/danh-sach-lop-excel/<?php echo $item->id;?>">Excel</a></li>
						</ul>
					  </div>
					 </div>
					 <br/>
				
				<?php }else{?>
				<!--<a href="{!! URL::route('gv.getTonghopDD',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning">Quá trình điểm danh</span></button></a>-->
				</td>
				<td align="center" class="row last hidden-xs" style="padding-left:0px;">
				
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
					<div class="col-md-5"  style="padding:0">
						
						
						<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-light">Gửi email</button>
					</div>
					<div class="col-md-5"  style="padding:0">
					  <div class="btn-group" style="display:block">
						<button type="button" class="btn btn-light dropdown-toggle" data-toggle="dropdown">
						Danh sách <span class="caret"></span></button>
						<ul style="margin:34px 0px 0px -30px" class="dropdown-menu" role="menu">
						  <li><a href="/gv/danh-sach-lop/<?php echo $item->id;?>">Bản in PDF</a></li>
						  <li><a href="/gv/danh-sach-lop-excel/<?php echo $item->id;?>">Excel</a></li>
						</ul>
					  </div>
					 </div>
				</td>
				
				<?php } ?>
              </tr>
			  
			 
            @endforeach
          </tbody>
        </table>
		
		
      </div>
    </div>
  </div>

  <script type="text/javascript">
   
	function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(5)').each(function() {
			  var $this = $(this);
			  var col = $this.index();
			  var html = $this.html();
			  var row = $(this).parent()[0].rowIndex; 
			  var span = 1;
			  var cell_above = $($this.parent().prev().children()[col]);

			  // look for cells one above another with the same text
			  while (cell_above.html() === html) { // if the text is the same
				span += 1; // increase the span
				cell_above_old = cell_above; // store this cell
				cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
			  }

			  // if there are at least two columns with the same value, 
			  // set a new span to the first and hide the other
			  if (span > 1) {
				// console.log(span);
				$(cell_above_old).attr('rowspan', span);
				$this.hide();
			  }
			  
			});
		  });
		}

      $(document).ready(function(){
		 SummerizeTable("#datatable-buttons");
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop