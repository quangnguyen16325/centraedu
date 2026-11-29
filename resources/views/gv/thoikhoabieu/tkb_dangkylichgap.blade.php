@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->


  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Đăng ký thời gian gặp sinh viên hướng dẫn đồ án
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
		
		
		
        <table id="datatable-buttons2" class="table table-striped jambo_table bulk_action">
		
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
          <?php $stt=1; ?>
            @foreach($dsLophp as $item)
			
			
			<?php
			
			//ĐẾM SỐ LƯỢNG SV
			  $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			  
			  	//23,27,29,31, 33,35,37,39
				//27->39
				//21->24, 27->33
				
			
			
			$down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			$item->tuan2 = $item->tuan;
			
			$item->tuan = Helper::convert_tuan($item->tuan);
			
			if ($item->thu != $weekday) continue;
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $doan = DB::select("SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ".$item->id);					
			  $num = $doan[0]->num;
			  
			  if ($num == 0) continue;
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
                <td class="hidden-xs">{!! $soluong!!}</td>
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
									echo "Đây là tuần học cuối cùng";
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
				<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-primary">Điểm danh<span class="hidden-xs">lớp</span></button></a>
				
				</td>
				<td align="center" >
				<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
                </td>
				
				<?php }?>
              </tr>
            @endforeach
          </tbody>
        </table>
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
			
			
			
			  $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ".$item->id);					
			  $soluong = $soluong[0]->soluong;
			  
			  $down = -1;
			$item->tuan = str_replace(", ", ",", $item->tuan);
			
			if (!isset($item->tuan2)){
				$item->tuan2 = $item->tuan;
			}
			
			
			
			$congatquangkhong = explode(",", $item->tuan);
			if (count($congatquangkhong) <= 1){
				for ($i=0; $i<count($congatquangkhong); $i++){
					$tchange = "";
					$bb = explode("->", trim($congatquangkhong[$i]));
					if (count($bb)>1){
						
						for ($ii = $bb[0]; $ii<=$bb[1]; $ii++){
							
							$tchange .= $ii.",";
							
						}
						
					}
					$tchange = substr($tchange, 0, -1);
					
					
					
					$item->tuan = str_replace($congatquangkhong[$i], $tchange, $item->tuan);
				}	
			}
			

			
			if ($item->thu == $weekday) continue;
			
			
			//KIEM TRA CO PHAI DAY LA MON DO AN KHONG
			  $doan = DB::select("SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ".$item->id);					
			  $num = $doan[0]->num;
			  if ($num == 0) continue;
			?>
              <tr class="even pointer">
                 <td class="hidden-xs" align="center">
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
									$down = (int)$last[count($last)-1] - (int)$tuanhientai2;
									
									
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
									echo "Đây là tuần học cuối cùng";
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
<td align="center" class=" last"><a href="{!! URL::route('gv.getDSSVLHP',$item->id) !!}" name="dslhp"><button type="button"onclick="return confirm('Hôm nay không có tiết học phần này, bạn có chắc chắn muốn điểm danh hay không?')" class="btn btn-light">Điểm danh<span class="hidden-xs"> lớp</span></button></a>
<div class="visible-xs">
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
</div>
</td>
				
				<td align="center" class="hidden-xs">
				
<a href="{!! URL::route('gv.quanlySinhvienLHP',$item->id) !!}" name="dslhp"><button type="button" class="btn btn-warning"><span class="hidden-xs">Quản lý </span>Đồ án</button></a>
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