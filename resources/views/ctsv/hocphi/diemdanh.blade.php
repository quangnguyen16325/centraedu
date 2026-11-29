@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách sinh viên chưa đóng HP - thiếu điểm danh</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
					<?php

				$trangthai = json_decode(\App\Helpers\CacheHelper::getRaw('config/hocphi_khoahethong.json'));
				$thoigiankhoa = null;
				  $except = null;
				  
				  if (count($trangthai)>0){
					$thoigiankhoa = strtotime($trangthai[0]->thoigiankhoa);
					$except = $trangthai[0]->except;
				  }
				  
				foreach ($dsLophp as $l){
					?>
					<br/>
					<h2><?php echo $l->tenlop;?></h2>
					<?php
					
					// Use pre-computed data from handler instead of DB::select
					$classData = isset($diemdanhData[$l->id]) ? $diemdanhData[$l->id] : ['unpaidStudents' => [], 'attendanceMap' => []];
					$ds_nohp = $classData['unpaidStudents'];
					$attendanceMap = $classData['attendanceMap'];

					$count = 0;
					foreach ($ds_nohp as $item){
						echo "<br/> - ".$item->masv;
						$hasAttendance = isset($attendanceMap[$item->masv]);
						if (!$hasAttendance){
							?>
							 <a href="javascript:;" style="min-width: 100px;padding: 0px;font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-id="{!! $item->masv !!}" data-idlop="{!! $l->id !!}" >
										  Vắng
									  </a>
									  <a href="javascript:;" style="min-width: 100px;
							padding: 0px;
						font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-id="{!! $item->masv !!}" data-idlop="{!! $l->id !!}" >
										  Có <span  class="hidden-xs">mặt</span>
									  </a>
							<?php
						}else{
						?>
						 <a href="javascript:;" style="min-width: 100px;padding: 0px;font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-id="{!! $item->masv !!}" data-idlop="{!! $l->id !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px; padding: 0px; font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button"  data-id="{!! $item->masv !!}"data-idlop="{!! $l->id !!}"  >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
						<?php
						}
						$count++;
					}
					echo "Tong.".$count;
				}
				
				?>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
	<script>
	
      $('.co-mat-btn').click(function () {
          // lấy id
		  $(this).hide();
		  $("#loading").show();
		  
		  
			
          idHocSinh = $(this).data('id');
          var idlophp = $(this).data('idlop');
          
		  
              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_vatmat') }}",
				  <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp},
				  <?php
				  }
				  ?>
				  
                  success: function (data) {
					  
                      $('.' + idHocSinh + '-vang-btn').show();
                      $('.' + idHocSinh + '-co-mat-btn').hide();
                    
					  $(this).show();
					  $("#loading").hide();
                  }
              });
			  
			  dem(-1);
			  
      });


	
      $('.vang-btn').click(function () {
		  
		  $(this).hide();
		  $("#loading").show();
		  
		
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = $(this).data('idlop');
          
		  
			
          $.ajax({
              type: "GET",
              url: "{{ url('save_check_comat') }}",
			  <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp},
				  <?php
				  }
				  ?>
				  
              
              success: function (data) {
				  console.log(data);
                  $('.' + idHocSinh + '-vang-btn').hide();
                  $('.' + idHocSinh + '-co-mat-btn').show();
                  
				  $(this).hide();
				  $("#loading").hide();
              }
          });
      });
	  
	</script>
	<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
    <!-- /page content -->
@stop