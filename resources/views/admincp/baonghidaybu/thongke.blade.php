@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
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
			  
              @if ($nhHienhanh->hocky==1)
              @php
                  $hk = "Học kỳ 1";
              @endphp
              @elseif ($nhHienhanh->hocky==2)
              @php
                  $hk = "Học kỳ 2";
              @endphp

              @elseif ($nhHienhanh->hocky==3)
              @php
                  $hk = "Học kỳ hè";
              @endphp
              @endif

                <div class="x_title">

                    <h2>Thống kê tình trạng báo nghỉ - dạy của Giảng viên {{$hk}} 
					  @foreach ($namhoc as $item)
						@if ($nhHienhanh->id==$item->id)
						Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
						@endif
					  @endforeach
                       
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            
            
            
                    </h2>
                    <div class="clearfix"></div>
                </div>
                
                <div class="row">
					
					<div class="col-md-12">
						
						<table class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th>STT</th>
							
							<th>Giảng viên</th>
							<th>Tình trạng báo nghỉ</th>
							<th>Tình trạng dạy bù</th>
							<th>Số tiết còn thiếu</th>
							<th>Chi tiết</th>
							
							
							
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						 $i=0;
						 $bonus = "";
						 if ($khoa != null){
							 $bonus = " AND c.phongban_id = ".$khoa." ";
						 }
						 $baonghi = DB::select("SELECT DISTINCT(a.id_gv), a.id, c.id AS gv_id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? ".$bonus." ORDER BY c.ten DESC", [$nhHienhanh->id, $nhHienhanh->hocky]);
						 
						 $tengv = array();
						 $idgv = array();
						 foreach($baonghi as $n){
							if (!in_array($n->id_gv, $idgv)){
								$idgv[] = $n->id_gv; 
								$tengv[] = $n->chucdanh." ".$n->hodem." ".$n->ten; 
							}
						 }
						 
						 for ($i=0; $i<count($idgv); $i++){
							 
							 $tongnghi = 0;
							 $tongbu = 0;
							 
							 $j = $i+1;
							 
							 ?>
							 <tr>
								<td><?php echo $j;?></td>
								
								<td><?php echo $tengv[$i];?></td>
								
								<td>
									<?php
									//SO BUOI DA NGHI
									$baonghi = DB::select("SELECT COUNT(d.soTC) AS c, a.lhp_id, a.tiet AS tietnghi, a.phong, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaonghi, b.lydo, d.soTC FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c, table_hocphan AS d WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ? GROUP BY a.tenlop ORDER BY b.ngaybaonghi DESC", [$nhHienhanh->id, $nhHienhanh->hocky, $idgv[$i]]);			
									foreach($baonghi as $bn){
										$bn->tietnghi = str_replace(">", "", $bn->tietnghi);
										$tam = explode("-", $bn->tietnghi);
										$sotietnghi = isset($tam[1]) ? ($tam[1]-$tam[0]+1) : 1;
										
											echo "- ".$bn->tenlop." đã nghỉ ".$bn->c." buổi ";
											
											// KHONG CO THUC HANH
											if ($bn->lhp_id == ""){
												//MON 3 TIN CHI
												
													echo "- ".($bn->c*$sotietnghi)."  tiết lý thuyết";
													$tongnghi +=($bn->c*$sotietnghi);
												
											// MON CO THUC HANH
											}else{
												
												echo " - ".($bn->c*$sotietnghi)." tiết thực hành";
												$tongnghi +=$bn->c*$sotietnghi;
										
											}
											echo ".<br/>";
									}
									?>
								</td>
								
								<td>
									<?php
									//SO BUOI DA BU
									$baobu = DB::select("SELECT COUNT(d.soTC) AS c, a.lhp_id, a.id, a.tenlop, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, b.phong, b.tiet, e.tenphong FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_hocphan AS d, table_phong AS e WHERE a.id_hocphan = d.id AND a.id = b.id_lhp AND b.phong = e.id AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND c.id = ?  GROUP BY a.tenlop  ORDER BY ngaybaobu DESC", [$nhHienhanh->id, $nhHienhanh->hocky, $idgv[$i]]);	
									foreach($baobu as $bn){
										
										$bn->tiet = str_replace(">", "", $bn->tiet);
										$tam = explode("-", $bn->tiet);
										$sotietbu = isset($tam[1]) ? ($tam[1]-$tam[0]+1) : 1;
										
										echo "- ".$bn->tenlop." đã bù ".$bn->c." buổi ";
										if ($bn->lhp_id == ""){
												$tongbu +=$bn->c*$sotietbu;
												echo "-". $bn->c*$sotietbu." tiết lý thuyết";
											
										}else{
											echo "-". $bn->c*$sotietbu." tiết thực hành";
											$tongbu +=$bn->c*$sotietbu;
										}
										echo ".<br/>";
									}
									?>
								</td>
								<td>
								<?php
								if ($tongnghi > $tongbu){
									?>
									<span style="color: red">Thiếu <b><?php echo ($tongnghi - $tongbu);?></b> tiết</span>
									<?php
								}else{
									echo "Đã bù đủ";
								}
								
								
								?>
								</td>
								<td><a target="_blank" href="<?php echo route('ad.getDayBuGV',$idgv[$i]); ?>"><button type="button" class="btn btn-danger">Xem chi tiết</button></a></td>
								
									
								
								
								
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
    <!-- /page content -->
@stop