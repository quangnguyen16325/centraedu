@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<?php
	$namhoc2 =  json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh.json'));
  
  $tuanbatdau2 = $namhoc2->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
 
?>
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

                    <h2>Thống kê tiến độ giảng dạy của Giảng viên {{$hk}} 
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
							
							<th>Lớp học phần</th>
							<th>Tên giảng viên</th>
							<th>TKB</th>
							<th>Tiến độ</th>
							<th>Số SV nghỉ</th>
							
							
							
							</tr>
						  </thead>

						  <tbody class="lophocphan">
						  <?php
						  $stt=0; $ten= "";

						  // === PRE-FETCH: Batch all N+1 queries ===
						  $allLhpIds = collect($dsLophp)->pluck('id')->unique()->toArray();
						  
						  // 1) Nội dung giảng dạy grouped by lhp_id
						  $noidungMap = [];
						  if (!empty($allLhpIds)) {
						    $placeholders = implode(',', array_fill(0, count($allLhpIds), '?'));
						    $noidungRows = DB::select("SELECT lhp_id, COUNT(DISTINCT DATE(ngaytao)) as sobuoi FROM table_lophocphan_noidung WHERE lhp_id IN ($placeholders) GROUP BY lhp_id", $allLhpIds);
						    foreach ($noidungRows as $r) { $noidungMap[$r->lhp_id] = $r->sobuoi; }
						  }
						  
						  // 2) Báo nghỉ count grouped by id_lhp
						  $baoNghiMap = [];
						  if (!empty($allLhpIds)) {
						    $bnRows = DB::select("SELECT id_lhp, COUNT(id) as cnt FROM table_baonghi WHERE id_lhp IN ($placeholders) GROUP BY id_lhp", $allLhpIds);
						    foreach ($bnRows as $r) { $baoNghiMap[$r->id_lhp] = $r->cnt; }
						  }
						  
						  // 3) Điểm danh count grouped by idlop
						  $diemdanhMap = [];
						  if (!empty($allLhpIds)) {
						    $ddRows = DB::select("SELECT idlop, COUNT(DISTINCT DATE(ngaynghi)) as sobuoi FROM table_diemdanh WHERE idlop IN ($placeholders) GROUP BY idlop", $allLhpIds);
						    foreach ($ddRows as $r) { $diemdanhMap[$r->idlop] = $r->sobuoi; }
						  }
						  // === END PRE-FETCH ===
						  ?>
								@foreach($dsLophp as $item)
								<?php
								$sobuoidiemdanh = isset($noidungMap[$item->id]) ? $noidungMap[$item->id] : 0;
								
								$item->tuan = Helper::convert_tuan($item->tuan);
				
								$test = explode(",", $item->tuan);
								$sobuoithucte = 0;
								foreach($test as $t){
									$sobuoithucte++;
									if ($tuanhientai == $t){
										break;
									}
								}
								
								
								//KIEM TRA < 7 BUOI
								if ($sobuoidiemdanh >=7) continue;
								//if ($sobuoithucte - $sobuoidiemdanh <=7) continue;
				
								if ($item->hocphan_id != 5 AND $item->hocphan_id != 17 AND $item->hocphan_id != 29  AND $item->hocphan_id != 32  AND $item->hocphan_id != 40 AND $item->hocphan_id != 48 AND $item->hocphan_id != 57 AND $item->hocphan_id != 66 AND $item->hocphan_id != 72 AND $item->hocphan_id != 84  AND $item->hocphan_id != 87 AND  $item->hocphan_id != 98  AND $item->hocphan_id != 102 AND $item->hocphan_id != 116 AND $item->hocphan_id != 118) {
									
								}else{
									continue;
								}
							
								?>
              <tr class="even pointer">
                <td class=" " align="center">
				<?php 
				if ($item->lhp_id == ""){
				?>
				{!! $stt++ !!}
				<?php 
				}
				?>	
				</td>
                
				<?php
				
					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten){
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
                
                
				<td class=" ">
				<?php 
				$nguoi = "<span style='cursor:pointer' title='".$item->phone. "'>".$item->chucdanh. " ".$item->hodem. " ".$item->ten. " <br/>";
				echo $nguoi;
				
				if (!empty($item->phong) && ($item->phong[0] == "A" || $item->phong[0] == "B")){
					$item->phong = "V.".$item->phong;
				}
				?></a></td>
				
				<td>Tuần <?php echo $item->tuan;?><br/>Thứ <?php echo $item->thu;?> | Tiết <?php echo $item->tiet;?>  | Phòng <?php echo $item->phong;?>
				</td>
                <td class=" ">
				<?php 
				
				
				$tuan22 = $item->tuan;
				
				
				//TH1= $item->tuan = 5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20 $tuanhientai = 13
				
				
				
				$baoNghiCount = isset($baoNghiMap[$item->id]) ? $baoNghiMap[$item->id] : 0;
				$nghi = $baoNghiCount ? "<br/><i>Báo nghỉ: ".$baoNghiCount." buổi</i>" : "";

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
				
				//DIEM DANH 
				
				$nguoidaydiemdanh_count = isset($diemdanhMap[$item->id]) ? $diemdanhMap[$item->id] : 0;		
				
				
				$progress2 = ($sobuoidiemdanh / $sobuoi) * 100;
				?>
				
				Đã dạy <?php echo $sobuoidiemdanh;?> buổi / <?php echo $sobuoithucte;?> buổi thực tế / <?php echo $sobuoi;?> tổng buổi
				<br/>
				<?php echo $nghi;?>
				</td>
				<!--
                <td class=" "><button style="margin:0px"  data-toggle="modal" data-target="#chitiet_<?php echo $item->id;?>"  class="btn btn-light">Xem</button>
				
			
						<div class="modal fade" id="chitiet_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document" style="width:80%">
						<div class="modal-content">
						  
						  <div class="modal-body">
							<div class='row border'>
									<div class='col-md-1'><b>Số buổi</b></div>
									<div class='col-md-5'><b>Nội dung đã dạy</b></div>
									<div class='col-md-2'><b>Thời gian</b></div>
									<div class='col-md-4'><b>Danh sách SV vắng</b></div>
								</div>
								<?php
								$ii=0;
								foreach($nguoidaynhapnoidung as $n){
								 break;
									$ii++;
									?>
								<div class='row'>
									<div class='col-md-1'><?php echo $ii;?></div>
									<div class='col-md-5'><?php echo $n->noidung;?></div>
									<div class='col-md-2'><?php echo $n->ngaytao;?></div>
									<div class='col-md-4'>
									 SV vắng: 
										<?php
										
										$date = date_create($n->ngaytao);
										$ngaytao = date_format($date, 'Y-m-d');
										
										$svvang = DB::select("SELECT DISTINCT a.masv, b.ten, b.hodem, b.masv FROM table_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND idlop=? AND DATE(ngaynghi) = ?  AND a.trangthai = 0", [$n->lhp_id, $ngaytao]);
										
										if (count($svvang) == 0) echo 0;
										else{
											echo count($svvang);
											foreach($svvang as $v){
												echo "<br/> - ".$v->hodem. " ".$v->ten . " - Mã SV: ".$v->masv;
												
											}
										}
										?>
									</div>
								</div>
								<?php
										
									}
								?>
						  </div>
						  <div class="modal-footer">
							
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					
				</td>
				-->
               </tr>
            @endforeach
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