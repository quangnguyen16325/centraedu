@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
	<style>
	.dataTables_filter, .btn-group, .pagination {display :none}
	</style>
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
			<?php
                
                $item = "";
                $hk = "";
              ?>
			  
              @if ($nhHienhanh["hocky"]==1)
              @php
                  $hk = "Học kỳ 1";
              @endphp
              @elseif ($nhHienhanh["hocky"]==2)
              @php
                  $hk = "Học kỳ 2";
              @endphp

              @elseif ($nhHienhanh["hocky"]==3)
              @php
                  $hk = "Học kỳ hè";
              @endphp
              @endif

                <div class="x_title">

                    <h2>Báo nghỉ {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh["id"]==$item['id'])
						Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
						@endif
					  @endforeach
                       
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
            
            
                    </h2>
                    <div class="clearfix"></div>
                </div>
                
                <div class="row">
					<div class="col-md-5">
					
						<div class="alert alert-success">Danh sách lớp học phần</div>
						<table  class="table table-striped table-bordered">

							<thead>
							<tr>
								<th>Lớp học phần</th>
								<th>Giảng viên</th>
								<th width="20%">Thời khóa biểu</th>
								<th></th>
							</tr>
							</thead>

							<tbody class="lophocphan">

							<?php $stt=1;
							// Pre-load trongso_lhp for all classes to avoid N+1
							$allTrongso = DB::select("SELECT id_lhp, id_trongso FROM table_trongso_lhp WHERE id_lhp IN (" . implode(',', array_map(fn($x) => (int)$x->id, $dsLophp->toArray())) . ")");
							$trongsoMap = [];
							foreach ($allTrongso as $ts) {
								$trongsoMap[$ts->id_lhp][] = $ts->id_trongso;
							}
							// Pre-load namhoc_hocky once
							$_cachedNamhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");
							?>
							@foreach($dsLophp as $item)
							
							<?php
							$hide = "";
							//LOAI LOP DO AN - use pre-loaded data instead of N+1 query
							if (isset($trongsoMap[$item->id])) {
								if (in_array(6, $trongsoMap[$item->id])) {
									$hide = "style='display:none' ";
								}
							}
							?>
								<tr <?php echo $hide;?> class="even pointer">
									<td class=" ">{!! $item->tenlop !!}</td>
									<td class=" ">Thứ {!! $item->thu !!} - Tiết {!! $item->tiet !!}<br/>Phòng {!! $item->phong !!}</td>
									<td class=" ">
										
										<a style="color: #FFF"  data-toggle="modal" data-target="#baonghi_<?php echo $item->id;?>"><button type="button" class="btn btn-info">Báo nghỉ</button></a>
										
										 <!-- Modal BAO NGHI -->
										  <div class="modal fade" id="baonghi_<?php echo $item->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											<form action="<?php echo route('gv.setBaoNghi', $item->id);?>" onsubmit="if(document.getElementById('agree_<?php echo $item->id;?>').checked) { $('#loading').show(); return true; } else { alert('Vui lòng xác nhận đồng ý báo nghỉ trên hệ thống?'); return false; }" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu báo nghỉ</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr>
															<th style="width:30%">Tên LHP</th>     
															<th align="center" style="width:30%">Ngày xin nghỉ</th>
															<th align="center" style="width: 40%">Lý do xin nghỉ</th>
														</tr>
													</thead>
															<tbody><tr>
														<td>
															{!! $item->tenlop !!}
														</td>
														<td align="center">
														 <?php
										 // Use pre-loaded namhoc data
										 $namhoc_cached = $_cachedNamhoc;
											$tuanbatdau = $namhoc_cached[0]->batdaunamhoc;
											$ngaybatdau = strtotime($tuanbatdau) + 25200;
											
											$khoangcach = time() - $ngaybatdau;
															$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
															
														 if ($item->tuan != ""){
															$oth = explode(",", $item->tuan);
															try{
																if (count($oth) > 0){	
																	$ketthuc = $oth[count($oth)-1];  
																$down = (int)$ketthuc - $tuanhientai;
																$down2 ="<select align=center class=form-control name='ngaynghi' style=width:100%>";
																if ($down <0){
																	echo "<b style='color: #008000'>Lịch đã kết thúc</b>";
																}else{
																	switch($item->thu){
																		case 'Hai':  
																			$i=-1;
																			if (date('w')>1) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu2 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																			case 'Ba':  
																			$i=-1;
																			if (date('w')>2) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu3 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Tư':
																		$i=-1;
																			if (date('w')>3) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu4 = $ngaybatdau +($tuanhientai+$i)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Năm':
																			$i=-1;
																			if (date('w')>4) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu5 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Sáu':
																			$i=-1;
																			if (date('w')>5) $i++;
																			for (; $i<$down; $i++){
																				$thu6 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		case 'Bảy':
																		$i=-1;
																			if (date('w')>6) $i++;
																			
																			for (; $i<$down; $i++){
																				$thu7 = $ngaybatdau + ($tuanhientai+$i)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																				$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																			}
																			$down2 .= "</select>";
																			break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	echo $down2;
																}
																}
															}
															
															catch(Exception $e) {
															}
														}else{
															
																$item->tuan = str_replace(", ", ",", $item->tuan);
																$item->tuan = str_replace(" ", "", $item->tuan);
																
																
																$congatquangkhong = explode(",", $item->tuan);
																
																$down2 ="<select align=center class=form-control name='ngaynghi' style=width:100%>";
																for ($i=0; $i<count($congatquangkhong); $i++){
																	if ($congatquangkhong[$i]<$tuanhientai){
																		continue;
																	}
																	
																	
																	
																	switch($item->thu){
																		case 'Hai':  																		
																		$thu2 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu2).">(Thứ Hai) ".gmdate("Y-m-d", $thu2)."</option>";
																		break;
																			
																		case 'Ba':  
																		$thu3 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu3).">(Thứ Ba) ".gmdate("Y-m-d ", $thu3)."</option>";
																		break;
																		
																		case 'Tư':
																		$thu4 = $ngaybatdau +($congatquangkhong[$i] - 1)*7* 24*60*60 + 2*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu4).">(Thứ Tư) ".gmdate("Y-m-d ", $thu4)."</option>";
																		break;
																		
																		case 'Năm':
																		$thu5 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 3*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu5).">(Thứ Năm) ".gmdate("Y-m-d", $thu5)."</option>";
																		break;
																		
																		case 'Sáu':
																		$thu6 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 4*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu6).">(Thứ Sáu) ".gmdate("Y-m-d", $thu6)."</option>";
																		break;
																		
																		case 'Bảy':
																		$thu7 = $ngaybatdau + ($congatquangkhong[$i] - 1)*7* 24*60*60 + 5*24*60*60 + 7*60*60;
																		$down2 .= "<option value=".gmdate("Y-m-d h:m:s", $thu7).">(Thứ Bảy) ".gmdate("Y-m-d", $thu7)."</option>";
																		break;
																		
																	}
																	
																	
																	//echo "Còn <b style='color: red'>".$down."</b> tuần học.<br/>".$down2;
																	
																	
																	
																}
																	$down2 .="</select>";																
																	echo $down2;
														 }
													
														 ?>
														 
														</td>
														      
														<td><textarea placeholder="Bận họp, Đau ốm, Đi công tác,..." required class="form-control" style="width:100%"  name="lydo"></textarea>
														<input type="hidden" name="tenhocphan" value="{!! $item->tenlop !!}" />
														</td>
													</tr>
														</tbody></table>
													</div>
													<br/>
													<i>Chú ý:</i>
													<br/>
													
													- Khi không báo được trên hệ thống vì lý do đột xuất, GV vui lòng gửi email qua <b>daotao@vku.udn.vn</b> với thông tin như sau:
													<br/>
													<ul>
													<li>Tiêu đề: Ghi đầy đủ họ và tên Giảng viên và học phần giảng dạy.</li>
													<li>Tên giảng viên (Ghi đầy đủ họ và tên)</li>
													<li>Tên học phần giảng dạy (Ghi đầy đủ) ví dụ: - Tin học đại cương(2), Tin học đại cương(2)-Nhóm 1</li>
													<li>Ngày, tiết học phần nghỉ</li>
													<li>Lý do nghỉ</li>
													</ul>
													<p/>
													- Đối với các Giảng viên nghỉ dạy vì lý do đi họp thì vẫn báo nghỉ và dạy bù theo quy định. <br/>- Phòng Đào tạo đề nghị Giảng viên thực hiện đúng theo nội dung trên. Nếu thực hiện không đúng theo yêu cầu trên Phòng Đào tạo sẽ không ghi nhận việc báo nghỉ của Giảng viên.
																										
																										
												</div>
											
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $item->id;?>')" type="checkbox" name="checkbox" value="0" id="agree_<?php echo $item->id;?>" /> Tôi xác nhận đồng ý báo nghỉ
												<br/>
												<input type="checkbox" checked="checked" name="email" id="agree_<?php echo $item->id;?>" /> Tôi muốn gửi email cho sinh viên
												</div>

												<div class="col-md-6">
												  <button type="submit" disabled class="dongy btn btn-warning">Đồng ý báo nghỉ</button>
												  </div>
												</div>
												
												</div>
											  </div>
											  </form>
											</div>
										  </div>
										  
									</td>
								</tr>
							@endforeach
							</tbody>
						</table>
					</div>
					
					<div class="col-md-7">
						<div class="alert alert-warning">Danh sách buổi Giảng viên đã báo nghỉ / dạy bù</div>
						<table class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Lớp học phần</th>
							<th>GV</th>
							<th>Buổi báo nghỉ</th>
							
							<th>Số tiết nghỉ</th>
							<th>Lý do</th>
							<th>Báo bù</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 $baonghi = DB::select("SELECT DISTINCT(a.tenlop), a.id, c.id AS gv_id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaonghi, b.lydo, d.soTC, b.sotietnghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? ORDER BY b.ngaybaonghi DESC", [$nhHienhanh['id'], $nhHienhanh['hocky']]);						 
						 foreach($baonghi as $n){
							 $i++;
							 
							 ?>
							 <tr>
								<td><?php echo $i;?></td>
								<td><?php echo $n->tenlop;?></td>
								<td><a target="_blank" href="<?php echo route('ad.getDayBuGV',$n->gv_id); ?>"><?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?></a></td>
								<td><?php echo $n->ngaybaonghi;?>
									
								</td>
								<td><?php 
									$sotc = $n->soTC == 3 ? 2 : $n->soTC;
									$sotc = $n->sotietnghi ? $n->sotietnghi : $sotc;
									echo $sotc;
								?> tiết</td>
								<td><?php echo $n->lydo;?></td>
								
								<td>
								<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $n->id;?>" ><button type="button" class="btn btn-danger">Dạy bù</button></a>
								
										  <!-- Modal DAY BU -->
										  <div class="modal fade" id="daybu_<?php echo $n->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu dạy bù</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr>
															<th rowspan="2">Tên LHP</th>     
															<th rowspan="2" style="width: 90px;">Ngày xin day bù</th>
															<th  style="width:120px">Tiết dạy bù</th>
														</tr>
													</thead>
															<tbody><tr>
														<td width="40%">
															{!! $n->tenlop !!}
														</td>
														<td>
														<?php
														$datetime = new DateTime('tomorrow');
														?>
														 <input type="date" class="form-control"  onchange="motiet(<?php echo $n->id;?>)" id="ngaynghi_<?php echo $n->id;?>" name="bday">
														<td>
															<select style="display:none" onchange="get_phong(<?php echo $n->id;?>)" id="tiet_<?php echo $n->id;?>" name="tietdau" class="form-control tietdau">
																<option value="0">(Chọn tiết)</option>
																<option value="1-2">1->2</option>
																<option value="1-3">1->3</option>
																<option value="1-4">1->4</option>
																<option value="2-3">2->3</option>
																<option value="2-4">2->4</option>
																<option value="3-4">3->4</option>
																<option value="6-7">6->7</option>
																<option value="6-8">6->8</option>
																<option value="6-9">6->9</option>
																<option value="7-8">7->8</option>
																<option value="7-9">7->9</option>
																<option value="8-9">8->9</option>
																
															</select>
														</td>     
														
													</tr>
														</tbody></table>
													</div>
												</div>
												<div class="modal-footer">
												  <button type="button" class="btn btn-default">Đồng ý lịch dạy bù</button>
												</div>
											  </div>
											</div>
										  </div>
								</td>
							 </tr>
							 <?php
						 }
						?>
						
						</tbody>
						</table>
					</div>
                </div>
                
            </div>
        </div>


        <!-- /top tiles -->
    <script type="text/javascript">

	
	function check(a){
		ketqua = $('#'+a).is(':checked');
		if (ketqua){
			$(".dongy").attr("disabled", false);
		}else{
			$(".dongy").attr("disabled", true);
		}
	}
	
		function get_phong(id){
			ngay = $("#ngaynghi_"+id).val();
			tiet = $("#tiet_"+id).val();

			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				  $.each( data, function( key, val ) {
					  
					  $(".phong_"+id).append(new Option(val, key));
					  
				  });
				 
				});
	
			//2019-11-30 2
		}
		
		function motiet(id){
			$("#tiet_"+id).show();
		}
        function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
        {
            var url = "{{ url('get_ajax_hocky') }}";
            var token = '{{ csrf_token() }}';

            $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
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
              $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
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
	<img id="loading" src="/images/popup/loading.gif" style="width:64px;position: fixed; right:0px; bottom:0px;  z-index:10000 !important; top:0px; left:0px" />
    <!-- /page content -->
@stop