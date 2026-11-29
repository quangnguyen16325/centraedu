@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
<div class="" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
		<div class="row">
		<?php
		$cache_giangvien = json_decode(\App\Helpers\CacheHelper::getRaw('config/giangvien.json'));
		$cache_lopsh = json_decode(\App\Helpers\CacheHelper::getRaw('config/lopsh.json'));
		$gv = array();
		foreach ($cache_lopsh as $lsh){
			if ($lsh->id == $id){
				foreach ($cache_giangvien as $gvs){
					if ($gvs->id == $lsh->gv_id){
						$gv[] = $gvs->chucdanh;
						$gv[] = $gvs->hodem;
						$gv[] = $gvs->ten;
						break;
					}
				}
			}
		}
		?>
		
			<div class="col-md-6"><h2>Xác nhận đăng ký khối lượng học tập của lớp: <b><u>{!! $lopsh['tenlop'] !!}</u></b> - Giáo viên chủ nhiệm: <b>{!! $gv[0] !!} {!! $gv[1] !!} {!! $gv[2] !!}</b> </h2>
		
		
			<br style="clear:both"/>
			
			
			<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="true"><button type="button" class="btn btn-primary">Gửi email</button></a>
			
			<ul style="margin-left:-90px; margin-top:0px" class="dropdown-menu" role="menu">
			  <li><a data-toggle="modal" data-target="#email" id="mailbutton">Danh sách sinh viên thực học</a></li>
			  <li><a data-toggle="modal" data-target="#email4" id="mailbutton2">Danh sách mã sinh viên thực học</a></li>
			  <li><a data-toggle="modal" data-target="#email2" id="mailbutton2">Chưa xác nhận khối lượng học tập</a></li>
			  <li><a data-toggle="modal" data-target="#email5" id="mailbutton2">Đăng ký < 14TC</a></li>
			  <li><a data-toggle="modal" data-target="#email3" id="mailbutton2">Chưa nộp học phí</a></li>
			  
			  
			</ul>
			<a href="/chunhiem/danh-sach-lop-excel/<?php echo $id;?>"><button type="button" class="btn btn-dark">Danh sách Excel</button></a>
			<button class="btn btn-success" id="hienthi2">Sv thiếu TC</button>
			<button class="btn btn-success" id="hienthi">Hiển thị thực học</button>
			
			</div>
			<div class="col-md-6" style="text-align:right">
		 
				<a href="/chunhiem/xuat-dang-ky-khoi-luong/<?php echo $id;?>"><button class="btn btn-lg btn-primary">Xuất khối lượng đăng ký của lớp</button></a>
			</div>
		</div>
		</div>
        <div class="clearfix"></div>
      </div>
	  <!-- Datatables -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
	
<?php if(isset($_GET['mail'])){
			?>
			
	<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
 
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />
		  <script type="text/javascript">
			
			$( document ).ready(function() {
			$('#email').modal('show');
				$('#email').attr('class', 'modal show fade in')
				
				$( ".close" ).click(function() {
				  $( "#email" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				});
				$( "#email" ).click(function() {
				  $( "#email" ).remove();
				  $( ".modal-backdrop" ).remove();
				  $( ".modal-open" ).removeClass("modal-open");
				  
				});
				});
			
		</script>
			<?php
			
		}?>
      <div class="x_content">

<script>

function updateNote(id){
	 $("#loading").show();
	
	

		var url = "{{ url('save_note_sinhvien') }}";
		var token = '{{ csrf_token() }}';
		var note = $.trim($("#note_"+id).val());
		

		//var a = parseFloat(document.getElementById('diem-hoc-phan').value);

		$.post(url, {
			note: note,
			id: id,
			_token: token
		}, function (data) {
			
			 $("#loading").hide();
		});
}
$.noConflict();
	jQuery( document ).ready(function( $ ) {
	
		masv = "<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>";
		
		if (masv != ""){
			$(".sv"+masv).css("background", "yellow");
			 $([document.documentElement, document.body]).animate({
				scrollTop: $(".sv"+masv).offset().top
			}, 2000);
		}
			
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         masv = $(this).attr("id");
		 $('#dialog'+masv).dialog();
        return false;
    }); 
	$('#hienthi').click(function () {
		if ($(this).html() == "Hiển thị thực học"){
			$(this).html("Hiển thị tất cả");
			$(this).removeClass("btn-success");
			$(this).addClass("btn-warning");
			$(".nghihoc").hide();
		}else{
			$(this).html("Hiển thị thực học");
			$(this).removeClass("btn-warning");
			$(this).addClass("btn-success");
			$(".nghihoc").show();
		}
    });
	$('#hienthi2').click(function () {
		if ($(this).html() == "Sv thiếu TC"){
			$(this).html("Hiển thị tất cả");
			$(this).removeClass("btn-success");
			$(this).addClass("btn-warning");
			$(".thieutc").hide();
			$(".nghihoc").hide();
		}else{
			$(this).html("Sv thiếu TC");
			$(this).removeClass("btn-warning");
			$(this).addClass("btn-success");
			$(".thieutc").show();
			$(".nghihoc").show();
		}
    });
});
</script>
	

        <table  id="datatable-fixed-header" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th width="1%">STT</th>
            <th width="15%" >Thông tin SV</th>
            <th >Email</th>
            
            
            <th width="10%" style="text-align:center">Khối lượng đăng ký</th>
            <th style="text-align:center">Tra cứu điểm tích lũy</th>
            
			<th width="20%">Hành động duyệt giảng viên</th>
			<th>Liên lạc</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; 
		  
		  $sv = json_decode(\App\Helpers\CacheHelper::getRaw('config/xulyhocvu.json'));
		  
		  $email_tv = "";
		  $count=0;
		  $count2=0;
		  $count3=0;
		  $count5=0;
		  
		  $email_chuaxacnhan = "";
		  $email_dangkythieu = "";
		  $email_chuahocphi = "";
		  $id = "";
		  ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlsh as $item)
			
			<?php
			
				$nghihoc = false;
				
				foreach ($sv as $s){
					if ($s[1] == $item->masv) {
						$nghihoc = true;
						break;
					}
				}
				
				//GET DANH SACH EMAIL 
				//@ GET DANH SÁCH EMAIL THUC HOC				
				if ($item->email != null && !$nghihoc){
					
					$count++;
					$email_tv .= $item->email.", ";
					$id .= $item->masv."\r\n";
				}
			
				$sotc = 0;
				foreach ($dsdkkhoiluong as $v){	
					if ($v->masv == $item->masv){
						$sotc = $v->sotc;
						break;
					}
				}
				?>
              <tr class="<?php echo $sotc >= 14 ? "thieutc " : "";?><?php echo $nghihoc ? "nghihoc" : "";?> even pointer sv<?php echo $item->masv;?>">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">
                  {!! $item->masv !!} <br>
                  <b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br>
                </td>
				<td class=" ">
                  <a target="_blank" href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $item->email;?>&su=Thông báo đến sinh viên {!! $item->hodem !!} {!! $item->ten !!}"><span class="glyphicon glyphicon-envelope"></span></a> {!! $item->email !!}
                </td>
				
               
				<td align="center">
				
				<?php if ($nghihoc){
						echo "<span class='label label-danger'>SV đã nghỉ học</span>";
					}else{
					
				$xacnhankhoiluong = false;
				foreach ($dsdkkhoiluong as $v){
					
					if ($v->masv == $item->masv){
						if ($v->sotc < 14) {
							$email_dangkythieu .= $item->email.", ";
							$count5++;
						}
						$xacnhankhoiluong = true;
						echo "<span class='label label-success'>SV đã đăng ký ".$v->sotc. "TC</span>";
						
						?>
						<br/>
						<a  target="_blank" href="/admincp/xac-nhan-hoc?masv=<?php echo $v->masv;?>"><code style="cursor:pointer"> Chi tiết</code></a>
						<?php
						break;
					}
				}
				
						if (!$xacnhankhoiluong) {
							echo "<span class='label label-warning'>Chưa đăng ký</span>";
							//@ GET DANH SÁCH EMAIL CHUA XAC NHAN KHOI LUONG
							$email_chuaxacnhan .= $item->email.", ";
							$count2++;
						}
					}
				?></td>
				<td align="left">
				<?php
					$diem = DB::select("SELECT diemTB4, diemTL4 FROM table_hocvu WHERE masv LIKE ? ORDER BY ID DESC LIMIT 0, 1",[$item->masv]);
					if (count($diem) > 0){
						$de = "success";
						echo "- Điểm TL T4 học kỳ: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class='badge badge-".$de."'>".$diem[0]->diemTB4."</span>";
						echo "<br/>- Điểm TL T4 Toàn khóa: &nbsp;&nbsp;<span class='badge badge-".$de."'>".$diem[0]->diemTL4."</span>";
					}
					
				?>
				
				<center><a target="_blank" href="/admincp/diem/1?masv={!! $item->masv !!}" name="dslhp"><button class="btn btn-light">Xem bảng điểm</button></a></center>
				</td>
					
				<td width="20%">
				<?php
				$xacnhan = DB::select("SELECT id FROM table_gvcn_duyetdangky WHERE masv = '$item->masv' AND namhoc = ".$namhoc->id." AND hocky = ".$namhoc->hocky);
				if (!$nghihoc){
				?>
				@if(count($xacnhan) > 0)
                      <a href="javascript:;" style="min-width: 100px;
							padding: 0px;
						font-size: 14px;display: none;" class="{!! $item->masv !!}-khong-btn khong-btn" role="button" data-id="{!! $item->masv !!}" >
											  <button class=" btn btn-danger">GV không đồng ý xác nhận khối lượng</button>
										  </a>
										  <a href="javascript:;" style="min-width: 100px;
							padding: 0px;
						font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-co-btn co-btn" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
											  <button class="btn btn-success">GV đã đồng ý xác nhận khối lượng</button>
										  </a>
										@else
											<?php
										
											
											?>
										  <a href="javascript:;" style="min-width: 100px;
						padding: 0px;
						font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-khong-btn khong-btn" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
											  <button class=" btn btn-danger">GV chưa đồng ý xác nhận khối lượng</button>
										  </a>
										  <a href="javascript:;" style="min-width: 100px; padding: 0px; font-size: 14px; display: none;" class="{!! $item->masv !!}-co-btn co-btn" role="button"  data-id="{!! $item->masv !!}" >
											  <button class="btn btn-success">GV đồng ý xác nhận khối lượng</button>
										  </a>
										@endif
				<?php } ?>		
			
				</td>
				<td>
					SĐT: <?php echo $item->dienthoai;?>|<?php echo $item->dienthoaigiadinh;?><br/>
					<textarea style="color:red; height:38px" id="note_<?php echo $item->masv;?>" onchange="updateNote('<?php echo $item->masv;?>')" placeholder="Ghi chú" name="ghichu"><?php echo $item->ghichu;?></textarea>
				</td>
              </tr>
             @endforeach
          </tbody>
        </table>
		
		<!-- EMAIL TOAN SINH VIEN -->
		<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
			  
				<h5 class="modal-title" id="exampleModalLabel">Danh sách Email sinh viên còn thực học: <?php echo $count;?> sinh viên</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
				<form action="{{route('gv.sendmail')}}" method="post">
				
			  <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Email sinh viên:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo";?>
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			  </form>
			</div>
		  </div>
		</div>
		
		
		<!-- EMAIL TOAN SINH VIEN CHUA XAC NHAN -->
		<div class="modal fade" id="email2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
			  
				<h5 class="modal-title" id="exampleModalLabel">Danh sách Email sinh viên chưa xác nhận khối lượng học tập <?php echo $count2;?> sinh viên</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
				<form action="#" method="post">
				
			  
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Email sinh viên:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $email_chuaxacnhan;?></textarea>
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo chưa xác nhận khối lượng học tập";?>
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_chuaxacnhan;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			  </form>
			</div>
		  </div>
		</div>
		
		<!-- EMAIL TOAN SINH VIEN DANG KY THIEU TC-->
		<div class="modal fade" id="email5" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
			  
				<h5 class="modal-title" id="exampleModalLabel">Danh sách Email sinh viên đăng ký khối lượng < 14TC <?php echo $count5;?> sinh viên</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
				<form action="#" method="post">
				
			  
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Email sinh viên:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $email_dangkythieu;?></textarea>
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo chưa xác nhận khối lượng học tập";?>
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_dangkythieu;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			  </form>
			</div>
		  </div>
		</div>
		
		<!-- EMAIL TOAN SINH VIEN CHUA NOP HOC PHI -->
		<div class="modal fade" id="email3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
			  
				<h5 class="modal-title" id="exampleModalLabel">Danh sách Email sinh viên chưa nộp học phí <?php echo $count3;?> sinh viên</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
				<form action="#" method="post">
				
			  
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Email sinh viên:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $email_chuahocphi;?></textarea>
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo chưa nộp học phí";?>
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_chuahocphi;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			  </form>
			</div>
		  </div>
		</div>
		
		<!-- EMAIL MA SINH VIEN THUC HOC -->
		<div class="modal fade" id="email4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
			  
				<h5 class="modal-title" id="exampleModalLabel">Danh sách mã sinh viên <?php echo $count3;?> sinh viên</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
				<form action="#" method="post">
				
			  
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Mã sinh viên:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $id;?></textarea>
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo chưa nộp học phí";?>
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_chuahocphi;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			  </form>
			</div>
		  </div>
		</div>
		
		<div>
		- Tổng số Sinh viên thực học: <?php echo $count;?><br/>
		- Tổng số sinh viên chưa đăng ký khối lượng học tập: <?php echo $count2;?><br/>
		- Tổng số sinh viên chưa đăng ký đủ < 14TC: <?php echo $count5;?><br/>
		- Tổng số sinh viên chưa nộp học phí: <?php echo $count3;?><br/>
		</div>
		
      </div>
    </div>
  </div>
  <img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <script>
   $('.co-btn').click(function () {
          // lấy id
		  $(this).hide();
		  $("#loading").show();
		  
          idHocSinh = $(this).data('id');
          var idlophp = "3817";
            
              $.ajax({
                  type: "GET",
                  url: "//daotao.vku.udn.vn/chunhiem/save_check_khongxacnhan",
				  				  data:{'masv':idHocSinh},
				  			
                  success: function (data) {
					  
                      $('.' + idHocSinh + '-khong-btn').show();
                      $('.' + idHocSinh + '-co-btn').hide();
                      
					  $(this).show();
					  $("#loading").hide();
                  }
              });
			  
			  
      });
	
      $('.khong-btn').click(function () {
		  
		  
		  $(this).hide();
		  $("#loading").show();
		  
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = "3817";
         
			
          $.ajax({
              type: "GET",
              url: "//daotao.vku.udn.vn/chunhiem/save_check_xacnhan",
			  				  data:{'masv':idHocSinh},
				  				  
              
              success: function (data) {
				  
				  
                  $('.' + idHocSinh + '-khong-btn').hide();
                  $('.' + idHocSinh + '-co-btn').show();
                
				  $(this).hide();
				  $("#loading").hide();
              }
          });
      });
  </script>
  <img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop