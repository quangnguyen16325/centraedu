@section('pageTitle', 'Thống kê tình hình giảng dạy - Cổng Thông tin đào tạo')
@include('home.common.header') 

<?php 

?>
<style>

		
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
		
    <!-- page content -->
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
<h3 class="h3_title">
							
								
						
                    <span>Thống kê tình trạng báo nghỉ - dạy của Giảng viên {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh["id"]==$item['id'] && $nhHienhanh["hocky"]==$item['hocky'])
						Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
						@endif
					  @endforeach
                       
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
            
            
                    </span>
					</h3>
                    <div class="clearfix"></div>
                </div>
                
                <div class="row">
					
					<div class="col-md-12">
						
						<table class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							
							<th>Giảng viên</th>
							<th>Tình trạng báo nghỉ - bù</th>
							
							
							
							
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 $tongthieu = 0;
						 $baonghi = DB::select("SELECT DISTINCT(a.id_gv), c.username, a.id, c.id AS gv_id, a.tenlop, c.chucdanh, c.hodem, c.ten, c.email, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? ORDER BY c.ten DESC", [$nhHienhanh['id'], $nhHienhanh['hocky']]);
						 
						 $email = array();
						 $anh = array();
						 $tengv = array();
						 $idgv = array();
						 foreach($baonghi as $n){
							if (!in_array($n->id_gv, $idgv)){
								$idgv[] = $n->id_gv; 
								
								$tengv[] = $n->chucdanh." ".$n->hodem." ".$n->ten; 
								$anh[] = $n->username; 
								$email[] = $n->email; 
							}
						 }
						 
						 for ($i=0; $i<count($idgv); $i++){
							 
							 $tongnghi = 0;
							 $tongbu = 0;
							 
							 $j = $i+1;
							 
							 if ($anh[$i] == "tqtuan") continue;
							 if ($anh[$i] == "hntho") continue;
							 if ($anh[$i] == "hcphap") continue;
							 if ($anh[$i] == "lpclong") continue;
							 ?>
							 <tr>
								<td><?php echo $j;?></td>
								
								<td style="vertical-align:middle" align="center">
								<img src="<?php echo env('CDN_URL');?>/cocau/<?php echo $anh[$i];?>.png" height="100" /><br/>
								<?php echo $tengv[$i];?>
								
								</td>
								
								<td>
									<table id="tuan" class="table table-striped jambo_table bulk_action">
									  <thead>
									  <tr>
										<th class="">STT</th>
										<th>Tên lớp học phần</th>
										<th  class="hidden-xs" align="center" style="text-align:center">Lý do</th>
										<th  align="center" style="text-align:center">Ngày nghỉ</th>
										<th align="center" style="text-align:center">Số tiết nghỉ</th>
										<th align="center" style="text-align:center">Số tiết bù</th>
										<th class="hidden-xs" style=" text-align:center">Tình trạng</th>
										</tr>
									  </thead>

									  <tbody class="lophocphan">
									  <?php
									 $ii=0;
									 
									 $tongtongnghi = 0;
									 $tongtongbu = 0;
									 $tongnghi = 0;
									 $tongbu = 0;
									 $ten = "";
									 $id = "";
									 $array_bu = array();
									 $baonghi = DB::select("SELECT a.tuan, a.id_hocphan, a.thu, a.tiet, b.id AS bid, a.tiet AS tietnghi, a.phong, b.id_lhp, a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem,  b.sotietnghi,  b.huy, c.ten, b.ngaybaonghi, b.lydo, d.soTC FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? ORDER BY a.id_hocphan DESC, a.tenlop, b.ngaybaonghi DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'],$idgv[$i]]);
									 
									 //$baonghi = $baonghi->sortBy('tenlop');
									 
									 foreach($baonghi as $n){
										 
										 $id = $n->id;
										 $tenhientai = str_replace("_", "", $n->tenlop);
										 $tenhientai = str_replace("_", "",  $tenhientai);
										
										
										if ($ii!=0 && ($ten == "" || $tenhientai != $ten)){
											?>
											<tr style="">
												<td class="hidden-xs"></td>
												<td class="hidden-xs"></td>
												<td colspan="2" align="right"><b>Tổng</b></td>
												<td align="center"><b><?php echo $tongnghi;?></b></td>
												<td style=" text-align:center"><b><?php echo $tongbu;?></b></td>
												<td style=" text-align:center">
												<?php
												if ($tongbu < $tongnghi){
												?>
												<span class="hidden-xs"style="color: red">Còn thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
																					
												
												<?php
												}else{
													?>
													<span style="color: #008000">Đã bù đủ</span>
													
													<?php
												}
												?>
												</td>
											</tr>
											<tr style="background: #ddddcb">
												
												<td  class="hidden-xs"></td>
												<td colspan="8">&nbsp;</td>
											</tr>
											<?php
											$tongnghi = 0;
											$tongbu = 0;
										}?>
										 <tr>
											<td style="vertical-align:middle" title="Lý do: <?php echo $n->lydo." - ".$n->id_hocphan;?>" - <?php echo $n->bid;?>" align="center">
											<?php 
											$daco = true;
											$tenhientai = str_replace("_", "", $n->tenlop);
											$tenhientai = str_replace("_", "",  $tenhientai);
										
												
											if ($ten == "" || $tenhientai != $ten){
												$ii++;
												
												echo $ii;
											}else{
												
												$daco = false;
												echo $ii;
											}
											$idlast = $n->id;
											$tuanlast = $n->tuan;
											?>
											
											</td>
											<td style="vertical-align:middle" title="Tiết nghỉ: <?php echo $n->tietnghi;?>. Phòng: <?php echo $n->phong;?>. Với lý do: <?php echo $n->lydo;?>">
											<?php 
												$time = strtotime($n->ngaybaonghi);
												$myFormatForView = date("d/m/Y", $time);
												echo $myFormatForView;
												?>
											<input type="hidden" id="ngaybaonghi_<?php echo $n->id;?>" value="<?php echo $myFormatForView;?>" />
											<?php 
											
										$tenhientai = str_replace("_", "", $n->tenlop);
										$tenhientai = str_replace("_", "",  $tenhientai);
										$tenhientai = str_replace("_", "",  $tenhientai);
										if ($ten == "" || $tenhientai != $ten){
											
											$n->tenlop = str_replace("_", "", $n->tenlop);
											$ten = trim($n->tenlop);
											echo $n->tenlop;
										}else{
											$n->tenlop = str_replace("_", "", $n->tenlop);
											echo $n->tenlop;
										}
										?>
											</td>
											<td  class="hidden-xs" title="Lý do: <?php echo $n->lydo."-".$n->bid;?>"><?php echo $n->lydo;?></td>
											<td  align="center" style="vertical-align:middle" ><?php 
												$time = strtotime($n->ngaybaonghi);
												$myFormatForView = date("d/m/Y", $time);
												echo $myFormatForView;
												?></td>
											<td align="center" style="text-align:center; vertical-align:middle" >
												<?php
													$n->tietnghi = str_replace(">", "", $n->tietnghi);
													$tam = explode("-", $n->tietnghi);
													$sotc = $tam[1]-$tam[0]+1;
													
												if ($n->huy == 0){
													$tongnghi += $sotc;
													$tongtongnghi += $sotc;
												}
												echo $sotc;
												?>
											</td>
											<td style="vertical-align:middle; text-align:center" ><?php
											$baobu = DB::select("SELECT * FROM table_daybu WHERE id_lhp = ? AND huy = 0", [$n->id_lhp]);
											$tietnghi = 0;
											foreach($baobu as $b){
												if (!in_array($b->id, $array_bu)){
													$array_bu[] = $b->id;
													$tiets = explode("-",$b->tiet);
													if (count($tiets) > 1){
														$tietnghi += $tiets[1] - $tiets[0] + 1;
														
														
													}
												}
											}
											
											if ($tietnghi == 0) $tietnghi = "<span style='color: red'>0</span>";
											if ($daco){
												
												$tongbu += $tietnghi;
												$tongtongbu += $tietnghi;
											}else{
												
												
												if ($tongbu == 0 || $tietnghi != 0){
													
													$tongbu += $tietnghi;
													$tongtongbu += $tietnghi;
												}
												
											}
											
											echo $tietnghi."";
											
											?>
											<input type="hidden" id="tietnghi_<?php echo $n->id;?>" value="<?php echo $n->tiet;?>" />
											<input type="hidden" id="id_<?php echo $n->id;?>" value="<?php echo $n->bid;?>" />
											
										 </td>
										 </tr>
										 <?php
									 }
									?>
									 <?php
									if ($ii!=0){
									?>
									<tr style="">
									
										<td  class="hidden-xs"></td>
										<td  class="hidden-xs"></td>
										<td colspan="2" align="right" ><b>Tổng</b></td>
										<td align="center" style=" text-align:center"><b><?php echo $tongnghi;?></b></td>
										<td style=" text-align:center"><b><?php echo $tongbu;?></b></td>
										<td style=" text-align:center">
										<?php
										if ($tongbu < $tongnghi){
										?>
										
												<span style="color: red">Còn thiếu <?php echo $tongnghi - $tongbu;?> tiết</span><br/>
										
										<?php
										}else{
											?>
											<span style="color: #008000">Đã bù đủ</span>
												
											<?php
										}
										?>
										</td>
									</tr>
									<tr style="background: #ddddcb">
										<td colspan="7"></td>
									</tr>
									<?php
									}
									?>
									</tbody>
									</table>
								</td>
								
								<td>
									<?php
									//SO BUOI DA BU
									$baobu = DB::select("SELECT  a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, b.phong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ?  ORDER BY ngaybaobu DESC", [$nhHienhanh['id'], $nhHienhanh['hocky'], $idgv[$i]]);	
									?>
								</td>
								<td style="vertical-align:middle">
								<?php
								if ($tongtongnghi > $tongtongbu){
									$tongthieu += ($tongtongnghi - $tongtongbu);
									?>
									<span style="color: red">Thiếu <b><?php echo ($tongtongnghi - $tongtongbu);?></b> tiết</span>
									<?php
								}else{
									echo "Đã bù đủ";
								}
								
								
								?>
								</td>
								
								
									
								
								
								
							 </tr>
							 <?php
						 }
						?>
						
						</tbody>
						</table>
					</div>
                </div>
                <h3>Tổng số giờ thiếu: <?php echo $tongthieu;?> tiết</h3>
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
              
              loadModelsSelectNamhoc($hocky,$namhoc,$id_gv);
          });
        });
    </script>
	</div>
	</div>
	</div>


@include('home.common.footer') 