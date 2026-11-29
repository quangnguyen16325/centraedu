@extends('sv.sv_master')
@section('content')
    <!-- page content -->

      
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Đánh giá sự cần thiết của các học phần đã học</h2>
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
                                <!--<th class="column-title">Thời gian học </th>
                                -->
								<th class="column-title">Nội dung </th>
                                <!--<th class="column-title">Trọng số</th>
                                --><th class="column-title">Đánh giá sự cần thiết của học phần</th>
                                <th class="column-title">Góp ý thêm</th>
                                
                                <th class="bulk-actions" colspan="7">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; 
							$namhoc=0;
							$hocky=0;
							$hocphan= "";
							$hocphan_array = array();
								?>
							
                                @foreach($diem as $item)
								
								
								<?php
								if (!in_array($item->hocphan_id, $hocphan_array)){
									$hocphan_array[] = $item->hocphan_id;
								}else continue;
								
								if (isset($_GET['id']) && $_GET['id'] != $item->hocphan_id) {

									continue;
								}else{
									$hocphan= "?hocphan=".$item->hocphan_id;		
								}
								//MON KHONG CO TRONG SO
								 $trongso = DB::table('table_trongso_lhp')
								->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
								->where('table_trongso_lhp.id_lhp',$item->idlop)
								->orderBy('table_trongso.trongso')
								->select('table_trongso.matrongso','table_trongso.trongso','tentrongso','table_trongso.id')
								->get();
								
								
								//if(count($trongso) == 0) continue;
								
								//CHUA NOP HOC PHI THI CHO QUA
								
								
								//NHAP MON KY NANG MEM, DO AN, DE AN
								if ($item->lhp_id != null){
									$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
									
									$doan_value = explode(",",$doan->values);
									foreach ($doan_value as $da){
										 //53,5,17,29,32,40,48,57,66,72,84,87,98,102,116,118,170,171
										if ($item->hocphan_id == $da) {
											continue;
										}
									}
								}
								//LOAI MON GIAO DUC THE CHAT
								
								//LOAI MON GIAO DUC THE CHAT
								$gdtc = DB::table('table_hocphan_loai')->select('values')->where('type','2')->first();
									
								$gdtc_value = explode(",",$gdtc->values);
								foreach ($gdtc_value as $da){
									if ($item->hocphan_id == $da) {
										continue;
									}
								}
								
								//if ($item->namhoc == $nhHienhanh->id && $item->hocky == $nhHienhanh->hocky)  continue;
								//TRUONG HOP NHAP MON NGANH
								if ($item->diemchu == "" && $item->hocphan_id == 10) continue;
								if ($item->diemchu == "" && $item->hocphan_id != 10) {
									
									
									?>
									<tr>
									<td colspan="11" style="background: #ccc0; color: #000;">Kết quả học phần <b><?php echo $item->tenhocphan;?></b> này chưa có điểm.</td>
									</tr>
									<?php
									//continue;
								}
								if ($namhoc == 0){
									$namhoc = $item->namhoc;
									$hocky = $item->hocky;
									
									?>
									<tr>
										<td colspan="11" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
										<?php 
										switch ($hocky){
											case 0: echo "Học kỳ riêng - "; break;
											case 1: echo "Học kỳ 1 - "; break;
											case 2: echo "Học kỳ 2 - "; break;
											case 3: echo "Học kỳ hè - "; break;
										}
										switch ($namhoc){
											case 0: echo "Quy đổi"; break;
											case 1: echo "2017-2018"; break;
											case 2: echo "2018-2019"; break;
											case 3: echo "2019-2020"; break;
											case 4: echo "2020-2021"; break;
											case 5: echo "2021-2022"; break;
										}
										?>
										</td>
									</tr>
									<?php
								}
								if ($item->hocky != $hocky){
									$namhoc = $item->namhoc;
									$hocky = $item->hocky;
									$stt = 1;
									?>
									<tr>
										<td colspan="11" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
										<?php 
										switch ($hocky){
											case 1: echo "Học kỳ 1 - "; break;
											case 2: echo "Học kỳ 2 - "; break;
											case 3: echo "Học kỳ hè - "; break;
										}
										switch ($namhoc){
											case 1: echo "2017-2018"; break;
											case 2: echo "2018-2019"; break;
											case 3: echo "2019-2020"; break;
											case 4: echo "2020-2021"; break;
											case 5: echo "2021-2022"; break;
										}
										?>
										</td>
									</tr>
									<?php
								}
								?>								
                                    <tr class="even pointer">
                                        <td align="center" title="{!! $item->idlop !!}" class=" ">{!! $stt++ !!}</td>
                                        <td class=" ">{!! $item->tenhocphan !!}</td>
                                        <td  class=" ">{!! $item->sotc !!}</td>
                                        <!--<td  class=" "><?php echo $item->sotc*15;?> buổi</td>-->
                                        <td>
										<a href="/noidunggiangday-hocphan/<?php echo $item->hocphan_id;?>"><i class="fa fa-print" aria-hidden="true"></i></a>
										</td>
										<!--
										<td>
										<?php 
										foreach ($trongso as $t){
											if ($t->trongso == 0) continue;
											if ($t->trongso == 1) continue;
											echo "".$t->tentrongso ." ".$t->trongso;
											echo "&nbsp;&nbsp;&nbsp;";
											
										}
										?>
										</td>
										-->
										<td align="center">
										<div class="row">
											<?php
											$ratcanthiet = "";
											$canthiet =  "";
											$khongcanthiet = ""; 
											$ghichu = "";
											$daco = DB::select("SELECT level, ghichu FROM table_khaosat_hocphan WHERE  masv = ? AND hocphan_id = ?", [$ttSv['masv'], $item->hocphan_id]);
											if (count($daco) > 0){
												$ghichu = $daco[0]->ghichu;
												if ($daco[0]->level == 2){
													$ratcanthiet = "checked";
												}
												if ($daco[0]->level == 1){
													$canthiet = "checked";
												}
												if ($daco[0]->level == 0){
													$khongcanthiet = "checked";
												}
											}
			
											?>
											<div class="form-check col-md-4">
											  <input class="form-check-input" <?php echo $khongcanthiet;?> onclick="update('<?php echo $item->hocphan_id;?>', 0)" name="group<?php echo $item->hocphan_id;?>" id="radio2-<?php echo $item->hocphan_id;?>" type="radio" value="0"><br/>
											  <label class="form-check-label" for="radio2-<?php echo $item->hocphan_id;?>"><img src="<?php echo env('CDN_URL');?>/public/img/khaosat/khongdongy.png" />
											  Không cần thiết</label>
											</div>
											<div class="form-check col-md-4">
											  <input class="form-check-input" <?php echo $canthiet;?> onclick="update('<?php echo $item->hocphan_id;?>', 1)" name="group<?php echo $item->hocphan_id;?>" id="radio1-<?php echo $item->hocphan_id;?>" type="radio" value="1"><br/>
											  
											  <label class="form-check-label" for="radio1-<?php echo $item->hocphan_id;?>"><img src="<?php echo env('CDN_URL');?>/public/img/khaosat/dongymotphan.png" /><br/>
											  Cần thiết</label>
											</div>

											<div class="form-check col-md-4">
											  <input class="form-check-input" <?php echo $ratcanthiet;?> onclick="update('<?php echo $item->hocphan_id;?>', 2)" name="group<?php echo $item->hocphan_id;?>" type="radio" id="radio-<?php echo $item->hocphan_id;?>" value="2">
											  <br/>
											  
											  <label class="form-check-label" for="radio-<?php echo $item->hocphan_id;?>"><img src="<?php echo env('CDN_URL');?>/public/img/khaosat/dongy.png" />
											  Rất cần thiết</label>
											</div>

										</div>
										</td>
										<td>
											<textarea id="ghichu<?php echo $item->hocphan_id;?>" onchange="updateGhiChu('<?php echo $item->hocphan_id;?>')" placeholder="Ghi chú góp ý thêm cho môn học tại đây"><?php
											echo $ghichu;
											?></textarea>
										</td>
                                        
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
						
						<center><button onclick="window.location.replace('/sv/diem<?php echo $hocphan;?>');" style="text-align:center" class="btn btn-success">Cập nhật</button></center>
						<i>Lưu ý: Bạn chưa thể đánh giá được đối với các học phần chưa hoàn thành và chưa có điểm kết thúc học phần</i>
                    </div>
                </div>
            </div>
        </div>
	<script>
	function update(hocphan_id, value){
		url = "/sv/cap-nhat-khao-sat-hoc-phan";
		$.ajax({
				type: "GET",
				url: url,
				cache: 'false',
				data: {hocphan_id:hocphan_id, value:value},
				success: function (data) {
					
					setTimeout(an, 500);
				}
		});
	}
	
	function updateGhiChu(hocphan_id){
		ghichu = $("#ghichu"+hocphan_id).val();
		
		url = "/sv/cap-nhat-ghi-chu-khao-sat-hoc-phan";
		$.ajax({
				type: "GET",
				url: url,
				cache: 'false',
				data: {hocphan_id:hocphan_id, ghichu:ghichu},
				success: function (data) {
					
					setTimeout(an, 500);
				}
		});
	}
	
	
	function an(){
		
		$("#loading").hide();
		
	}
	</script>

        <!-- /top tiles -->
<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
    <!-- /page content -->
@stop