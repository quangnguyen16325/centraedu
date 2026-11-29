
@extends('gv.master')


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

                <div>

                    <h2>Xem phòng trống - Cập nhật lịch gặp sinh viên - TKB rảnh -  {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh["id"]==$item['id'])
						Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
						@endif
					  @endforeach
                       <br/>
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
            
            
                    </h2>
					
                </div>
                
                <div class="row">	
					<div class="col-md-12">
						<table class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							<th>Lớp học phần</th>
							
							<th>Lịch gặp sinh viên</th>
							<th>Thao tác</th>
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 $baonghi = DB::select("SELECT * from table_lophocphan WHERE namhoc = ? AND hocky = ? AND id_gv = ?", [$nhHienhanh['id'], $nhHienhanh['hocky'], $ttGv['id']]);						 
						 foreach($baonghi as $n){
							 
							 //LOAI RA CAC LOP HOC PHAN KHONG PHAI DO AN
							 
							$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
							$hocphanId = explode(",", $doan->values);
							if(!in_array($n->id_hocphan, $hocphanId)){
								continue;
							}
									
							 $i++;
							 
							 ?>
							 <tr>
								<td><?php echo $i;?></td>
								<td><?php echo $n->tenlop;?></td>
								<td>
								<?php
								if ($n->thu == "_" || $n->tiet == "_" || $n->phong == "_"){
								?>
								Chưa có
							
								<?php
								}else{
								?>
								{!! $n->thu !!} | {!! $n->tiet !!} | {!! $n->phong !!}
								<?php
								}
								?>
								</td>
								
								
								<td>
								<a style="color: #FFF" data-toggle="modal" data-target="#daybu_<?php echo $n->id;?>" ><button type="button" class="btn btn-success">Cập nhật lịch</button></a>
								<!--<a href="#" data-toggle="modal" data-target="#email" aria-expanded="true"><button type="submit" class="btn btn-primary">Gửi email</button></a>-->
					
								<?php 

								$email_sv = "";
								$dssvlhp =  DB::select("SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?",  [$n->id]);				
									foreach($dssvlhp as $d){
										
										$email_sv .= $d->email.", ";
										
									}
									
									
								?>
								<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
								  <div class="modal-dialog" role="document">
									<div class="modal-content">
									  <div class="modal-header">
										<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho lớp học phần </h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										  <span aria-hidden="true">&times;</span>
										</button>
									  </div>
									
										<form action="{{route('gv.sendmail')}}" method="post">
										
									  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
									  <div class="modal-body">
									   <div class="form-group">
										  <label for="comment">Email sinh viên:</label>
										  
										<textarea class="form-control" rows="8"><?php echo $email_sv;?></textarea>
										<input type="hidden" name="email_sv" value="<?php echo $email_sv;?>" />
										
										</div>
									
									  </div>
									  <div class="modal-footer">
										<?php $title = "Thông báo học bù lớp học phần";?>
										<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
										<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_sv;?>&su=<?php echo $title;?>" target="_blank">
											<button type="button" class="btn btn-success">Gửi Thông Báo</button>
										</a>
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
										
									  </div>
									  </form>
									</div>
								  </div>
								</div>
							</div>
								<form action="<?php echo route('gv.setDangKyLich');?>" method="POST">
											 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
											
										  <!-- Modal DAY BU -->
										  <div class="modal fade" id="daybu_<?php echo $n->id;?>" role="dialog">
											<div class="modal-dialog modal-lg">
											  <div class="modal-content">
												<div class="modal-header">
												  <button type="button" class="close" data-dismiss="modal">&times;</button>
												  <h4 class="modal-title">Yêu cầu xem TKB rảnh lớp <?php echo  $n->tenlop;;?> (<?php echo $n->thu;?> | Tiết <?php echo $n->tiet;?> | Phòng <?php echo $n->phong;?>)</h4>
												</div>
												<div class="modal-body">
												<div class="table-responsive">
												  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
													<thead>
														<tr>
															<th rowspan="2">Tên LHP</th>     
															<th rowspan="2" style="width: 90px;">Ngày xem</th>
															<th  style="width:120px">Tiết dạy</th>
															<th  style="width:120px">Phòng trống</th>
														</tr>
													</thead>
															<tbody><tr>
														<td width="40%">
															{!! $n->tenlop !!}
														</td>
														<td>
														<select onchange="get_phong(<?php echo $n->id;?>)" id="ngaybu_<?php echo $n->id;?>" name="thu" class="form-control tietdau">
															<option value="_">(Chọn Thứ)</option>
															<option value="2020-11-02">Hai</option>
															<option value="2020-11-03">Ba</option>
															<option value="2020-11-04">Tư</option>
															<option value="2020-11-05">Năm</option>
															<option value="2020-11-06">Sáu</option>
															<option value="2020-11-07">Bảy</option>
															
														</select>
														</td>
														<td>
															<select  onchange="get_phong(<?php echo $n->id;?>)" id="tiet_<?php echo $n->id;?>" name="tietdau" class="form-control tietdau">
																<option value="0">(Chọn tiết)</option>
																<option value="1">Tiết 1 (7h30 - 8h30)</option>
																<option value="2">Tiết 2 (8h30 - 9h30)</option>
																<option value="3">Tiết 3 (9h30 - 10h30)</option>
																<option value="4">Tiết 4  (10h30 - 11h30)</option>
																
																<option value="6">Tiết 6 (13h00 - 14h00)</option>
																<option value="7">Tiết 7 (14h00 - 15h00)</option>
																<option value="8">Tiết 8 (15h00 - 16h00)</option>
																<option value="9">Tiết 9 (16h00 - 17h00)</option>
																
																
															</select>
														</td>
														      
<td>
<select style="display:none" id="phongdaybu" name="phong" class="form-control phongphong phong_<?php echo $n->id;?>">


																</select>
</td>															  
													</tr>
														</tbody></table>
													</div>
													
												</div>
												
												<div class="modal-footer">
												<div class="row">
												<div class="col-md-6" style="text-align:left">
												<input onclick="check('agree_<?php echo $n->id;?>')" type="checkbox" name="checkbox" value="0" class="dy" id="agree_<?php echo $n->id;?>" /> Tôi xác nhận đồng ý 
												<br/>
												<input type="hidden" checked name="email" />
												<!--<input type="checkbox" checked name="email" /> Tôi muốn gửi email cho sinh viên được biết-->
												</div>

												
												<div class="col-md-6">
												
														<input type="hidden" name="tenhocphan" value="{!! $n->tenlop !!}" />
														
												  <button type="submit" id="guiyeucau" class="yeucau_<?php echo $n->id;?> btn btn-warning dongy">Cập nhật lịch</button>
												  </div>
												</div>
												
												</div>
												
											  </div>
											</div>
										  </div>
										  </form>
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
		
		temp = $('#'+a).attr("id").split("_");
		id = temp[1];
		
		
		 if ($(".phong_"+id). children("option:selected"). val() == null || $(".phong_"+id). children("option:selected"). val() == "undefined"){
		 
			 alert("Vui lòng chọn đầy đủ thông tin: Ngày báo bù, tiết và phòng");
			 $('#'+a).attr("checked", false);
			 
			 return;
		 }
		if ($(".phong_"+id). children("option:selected"). val() == "0"){
			alert("Vui lòng chọn phòng học dạy bù.\nGiảng viên nên chọn lại phòng học theo thời khóa biểu");
			$('#'+a).attr("checked", false);
			return;
			}

		if (ketqua){
			
			
			$(".dongy").attr("disabled", false);
		}else{
			$(".dongy").attr("disabled", true);
		}
	}
		function get_phong(id){
			ngay = $("#ngaybu_"+id).val();
			tiet = $("#tiet_"+id).val();

			if (tiet == 0){					
				$(".dongy").attr("disabled", true);
			}else{
				if($(".dy").is(':checked')){
					$(".dongy").attr("disabled", false);
				}else {
					$(".dongy").attr("disabled", true);
				}
			}
			
			$("#loading").show();
			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				  $.each( data, function( key, val ) {
					  
					  temp = val.split("_");
					  if (temp.length==2){
						$(".phong_"+id).append(new Option(temp[1], temp[0]));  
					  }else{
						  $(".phong_"+id).append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));
						
					  }
				  });
				 
				});
				
					setTimeout(an, 500);
	
			//2019-11-30 2
		}
		
		function motiet(id){
			
			// XOA PHONG
			$(".phong_"+id).empty();
			// XOA TIET
			$("#tiet_"+id).empty();
			
			//DISABLE
			//$(".dongy").attr("disabled", false);
			
			var url = "{{ url('get_ajax_tiet_ranh') }}?time="+$.now();
            
			array_tiet = "";
			ngay = $("#ngaybu_"+id).val();
			var myDate = new Date(ngay);
			var day = "";
			switch(myDate.getDay()){
				case 0: day = "Chủ nhật"; break;
				case 1: day = "Hai"; break;
				case 2: day = "Ba"; break;
				case 3: day = "Tư"; break;
				case 4: day = "Năm"; break;
				case 5: day = "Sáu"; break;
				case 6: day = "Bảy"; break;
				default: day = "Chủ nhật";
			}
			$("#loading").show();
			
			 $.ajax({
				type: "GET",
				url: url,
				cache: 'false',
				data: {id:id, day:day},
				success: function (data) {
					
					console.log(data);		
					array_tiet = data.split(",");

					
					$("#tiet_"+id)
						.empty()
						.append('<option value="0">(Chọn tiết)</option>')
						.append('<option value="1-2">1->2</option>')
						.append('<option value="1-3">1->3</option>')
						.append('<option value="1-4">1->4</option>')
						.append('<option value="2-3">2->3</option>')
						.append('<option value="2-4">2->4</option>')
						.append('<option value="3-4">3->4</option>')
						.append('<option value="6-7">6->7</option>')
						.append('<option value="6-8">6->8</option>')
						.append('<option value="6-9">6->9</option>')
						.append('<option value="7-8">7->8</option>')
						.append('<option value="7-9">7->9</option>')
						.append('<option value="8-9">8->9</option>')
					;

						
					$("#tiet_"+id+"  > option").each(function() {
						no = true;
						for (i=0;i<array_tiet.length;i++){
							
							if ($(this).text() == array_tiet[i]){
								no = false;
							}
						}
							
						if (!no){
							$(this).text(this.text+" (sinh viên cấn)");
							$(this).attr('disabled', true);
						}
					});
					
					$("#tiet_"+id).show();
					setTimeout(an, 500);
				}
			});
			
			
			
			
			
			
		}
		function an(){
			
			$("#loading").hide();
			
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
			
			

            $('.phongphong').change(function(){
                phong_id = $(this).val();
                $id_gv = "{!! $ttGv['id'] !!}";
				
				if (phong_id == 0){					
					$(".dongy").attr("disabled", true);
				}else{
					if($(".dy").is(':checked')){
						
						$(".dongy").attr("disabled", false);
					}else {
						
						$(".dongy").attr("disabled", true);
					}
				}
            });
			
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
			
			
			$("#guiyeucau").click(function() {
				var ten = $(this).attr("class");
				tens = ten.split(" ");
				id = tens[0];
				tens = id.split("_");
				id = tens[1];
				var phong = $(".phong_"+id).val();
				
				var tiet = $("#tiet_"+id).val();
				var ngaybu = $("#ngaybu_"+id).val();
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
	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
    <!-- /page content -->
@stop