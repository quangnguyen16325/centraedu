@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->


  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-7">
			<h2>Danh sách lớp học phần thực tập
			</div>
			<div class="col-md-5 row">
				<select class="hocky form-control col-md-5"  style="width:45% !important"">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh["hocky"]==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh["hocky"]==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh["hocky"]==3)
				  @php
					  $hk3 = "selected";
				  @endphp
				  @endif

					 <option {{$hk1}} value="1">Học kỳ 1</option>
					  <option  {{$hk2}} value="2">Học kỳ 2</option>
					  <option  {{$hk3}} value="3">Học kỳ hè</option>
					<?php
					}else {
					?>
					  
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>				
				</select>
				
				
				<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách Email giảng viên tham gia giảng dạy học kỳ này</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 

							$email_tv = "";
							foreach($dsLophp as $d){
								
								try{
									if ($d->email != null)
									if ( strstr( $email_tv, $d->email ) ) {
									}else{
										$email_tv .= $d->email.",";
									}
								}catch(Exception $e) {
								}
							}
							
							
							?>
							<form action="{{route('gv.sendmail')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email giảng viên:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo";?>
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
				<!-- Năm học -->
				<select class="namhoc form-control col-md-5" style="width:45% !important">
				<?php
				
				if (!isset($_GET['hocky'])){
					$array = array();
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item['id'], $array)) $array[] = $item['id'];
					else continue;
					$namhientai = "";
					?>
					@if ($nhHienhanh["id"]==$item['id'])
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item['id'] !!}">
					  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
					</option>
				  @endforeach
				 <?php
				}else {
				?>
				@foreach ($namhoc as $item)
				<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
				<div class="col-md-2"  style="width:10% !important">
					<button  data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-warning">Gửi email</button>
				</div>
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            <th  >SL</th>
            <th >Giảng viên</th>
            
			<th colspan="2">Quản lý</th>
			
			
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  
		  ?>
            @foreach($dsLophp as $item)
			<?php
				
				
				
				$down = 100;
				//TUAN
			
			
			$trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp',$item->id)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso','table_trongso_lhp.trongso','tentrongso','table_trongso.id')
            ->get();
			
		
				
			$c = DB::table('table_svlophocphan')
			->where('idlop',$item->id)
			->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php
						$doan = false;
						if($item->lhp_id == ""){
							echo $stt." ";
							$stt++;
							$thuchanh = false;

						}else{
							$thuchanh = true;
						}
						
						//KIEM TRA MON DO AN THI BO QUA
						$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
						$hocphanId = explode(",", $doan->values);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
							$doan = true;
						}
						
						//KIEM TRA GDTC
						$hocphanId = array(8,18,33,50);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
						}
						
					?>
				</td>
                <td class=" "><a href="<?php echo route('ad.getDiemHocPhan',$item->id); ?>">{!! $item->tenlop !!}</a>
				
				<br/>
				<?php if (!$thuchanh) {?>
				Trọng số: <i>
				<?php
				if (count($trongso) == 0) echo "<a href='trong-so/".$item->id."' style='color:red'>Chưa có</a>";
				?>
				@foreach($trongso as $t)
				{!! $t->trongso != 0 ? $t->trongso : "" !!}
				@endforeach
				</i>
				<a href='trong-so/<?php echo $item->id;?>'>_</a>
				<?php } ?>
				
				</td>
				<td>
				<?php echo $c != null ? $c->total : "<span style='color: red'>0</span>";?>
				
				</td>
                
                <td class=" ">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
				
             
				
                
				<td class=" "><a href="/gv/nhapdiem/<?php echo $item->id; ?>"><button class="btn btn-primary">Nhập điểm</button></a>
				
				
				<a  href="/admincp/them-sinh-vien-lhp/<?php echo $item->id;?>"><button class="btn btn-success">Danh sách</button></a>
								</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">

      function loadModelsSelectHocky(_hocky,_namhoc,_page)
      {
          var url = "{{ url('get_ajax_hocky_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop