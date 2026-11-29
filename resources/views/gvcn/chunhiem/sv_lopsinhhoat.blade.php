@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<!-- page content -->
<style>
.svlsh-page { font-family: inherit; }
.svlsh-header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; }
.svlsh-header h2 { color: #fff; margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.svlsh-header .sub { color: rgba(255,255,255,0.8); font-size: 13px; }
.svlsh-toolbar { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
.svlsh-toolbar .btn { border-radius: 8px; font-size: 12px; padding: 6px 14px; font-weight: 500; border: none; cursor: pointer; }
.svlsh-toolbar .btn-w { background: rgba(255,255,255,0.2); color: #fff; }
.svlsh-toolbar .btn-w:hover { background: rgba(255,255,255,0.3); color: #fff; }
.svlsh-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.svlsh-table table { width: 100%; }
.svlsh-table th { background: #f8fafc; padding: 10px 12px; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; }
.svlsh-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: top; }
.svlsh-table tr:hover td { background: #fafbfe; }
.svlsh-table .btn-sm { font-size: 11px; padding: 3px 8px; border-radius: 4px; margin: 1px; }
.nghihoc td { opacity: 0.5; }
.ui-dialog { width: 50% !important; }
.note-area { width: 100%; padding: 6px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; color: #dc2626; resize: vertical; }
.modal .modal-content { border-radius: 10px; }
.modal .modal-header { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; border-radius: 10px 10px 0 0; }
.modal .modal-header h5 { color: #fff; font-weight: 600; }
.modal .modal-header .close { color: #fff; opacity: 0.8; }
.svlsh-summary { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px; padding: 12px 16px; background: #f0fdf4; border-radius: 8px; border: 1px solid #bbf7d0; font-size: 13px; color: #166534; }
</style>
<div class="svlsh-page" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
		@php
		$cache_giangvien = \App\Helpers\CacheHelper::get('config/giangvien.json');
		$cache_lopsh = \App\Helpers\CacheHelper::get('config/lopsh.json');
		$gv = array('','','');
		@endphp
		@if(isset($id))
		@foreach($cache_lopsh ?? [] as $lsh)
			@if($lsh->id == $id)
				@foreach($cache_giangvien ?? [] as $gvs)
					@if($gvs->id == $lsh->gv_id)
						@php $gv[0] = $gvs->chucdanh; $gv[1] = $gvs->hodem; $gv[2] = $gvs->ten; @endphp
						@break
					@endif
				@endforeach
			@endif
		@endforeach
		@endif

		<div class="svlsh-header">
			<h2><i class="fa fa-users"></i> Sinh viên lớp: <b><u>{!! $lopsh['tenlop'] !!}</u></b></h2>
			<div class="sub">GVCN: {!! $gv[0] !!} {!! $gv[1] !!} {!! $gv[2] !!}</div>
			<div class="svlsh-toolbar">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"><button type="button" class="btn btn-w"><i class="fa fa-envelope"></i> Gửi email</button></a>
				<ul style="margin-left:-90px; margin-top:0px" class="dropdown-menu" role="menu">
					<li><a data-toggle="modal" data-target="#email" id="mailbutton">DS sinh viên thực học</a></li>
					<li><a data-toggle="modal" data-target="#email4">DS mã sinh viên thực học</a></li>
					<li><a data-toggle="modal" data-target="#email2">Chưa xác nhận khối lượng</a></li>
					<li><a data-toggle="modal" data-target="#email5">Đăng ký &lt; 14TC</a></li>
					<li><a data-toggle="modal" data-target="#email3">Chưa nộp học phí</a></li>
				</ul>
				@if(isset($id))
				<a href="/chunhiem/danh-sach-lop-excel/{{ $id }}"><button class="btn btn-w"><i class="fa fa-file-excel-o"></i> Excel</button></a>
				@endif
				<button class="btn btn-w" id="hienthi2"><i class="fa fa-filter"></i> SV thiếu TC</button>
				<button class="btn btn-w" id="hienthi"><i class="fa fa-eye"></i> Hiển thị thực học</button>
			</div>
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
            <th width="15%">Thông tin SV</th>
            <th >Email</th>
            
            <th width="8%">Tình hình chuyên cần</th>
            <th width="12%" style="text-align:center">Khối lượng</th>
            <th width="12%" style="text-align:center">Học phí</th>
			<th>Hành động</th>
			<th width="25%">Liên lạc</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; 
		  
		  $sv = \App\Helpers\CacheHelper::getList('config/xulyhocvu.json');
		  
		  $email_tv = "";
		  $count=0;
		  $count2=0;
		  $count3=0;
		  $count5=0;
		  
		  $email_chuaxacnhan = "";
		  $email_dangkythieu = "";
		  $email_chuahocphi = "";
		  $student_ids = "";
		  ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlsh as $item)
			
			<?php
			
				$results = DB::select("SELECT DISTINCT(DATE(a.ngaynghi)) AS ngaynghi, a.ngaynghi AS ngaynghi2, b.tenlop FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '$item->masv' AND a.ngaynghi > '$ngaybatdau' AND a.trangthai = 0");
				$songaynghi = count($results);
				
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
					$student_ids .= $item->masv."\r\n";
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
				  <a href="/ctsv/quan-ly-sinh-vien/<?php echo $item->masv;?>/xem"><button class="btn btn-light">Lý lịch</button></a>
                </td>
				<td class=" ">
                  <a target="_blank" href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $item->email;?>&su=Thông báo đến sinh viên {!! $item->hodem !!} {!! $item->ten !!}"><span class="glyphicon glyphicon-envelope"></span></a> {!! $item->email !!}
                </td>
				
                <td class=" " align="center">
					<?php if ($nghihoc){
						echo "<span style='color: red'>SV đã nghỉ học</span>";
					}else{
					?>
                       Vắng {!! $songaynghi !!}
					<br/>
					<?php if ($songaynghi != 0) { ?>
				  <code id="{!! $item->masv !!}" style="cursor:pointer" class="dialog_link"> Chi tiết</code>
				  
				    <div class="{!! $item->masv !!}-solannghi">
                       
						<div id="dialog{!! $item->masv !!}" title="Chi tiết" style="width:50%;display:none">
							<table width="100%">
								<tr>
									<td width="40%"><b>Ngày vắng</b></td>
									<td width="60%"><b>Môn vắng</b></td>
								</tr>
								<?php 
								foreach ($results as $v){
									?>
								<tr>
									<td>{{\Carbon\Carbon::parse($v->ngaynghi2)->format("h:i:s d-m-Y")}}</td>
									<td><?php echo $v->tenlop;?></td>
								</tr>
								<?php
								}
								?>
							</table>
						</div> 
                       
                    </div>
					<?php } ?>
					<?php } ?>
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
						echo "<span class='label label-success'>Đã xác nhận ".$v->sotc. "TC</span>";
						
						?>
						<br/>
						<a  target="_blank" href="/admincp/xac-nhan-hoc?masv=<?php echo $v->masv;?>"><code style="cursor:pointer"> Chi tiết</code></a>
						<?php
						break;
					}
				}
				
						if (!$xacnhankhoiluong) {
							echo "<span class='label label-warning'>Chưa xác nhận</span>";
							//@ GET DANH SÁCH EMAIL CHUA XAC NHAN KHOI LUONG
							$email_chuaxacnhan .= $item->email.", ";
							$count2++;
						}
					}
				?>
				
				</td>
					<td align="center">
				
				<?php if ($nghihoc){
						echo "<span class='label label-danger'>SV đã nghỉ học</span>";
					}else{
					
				if ($xacnhankhoiluong){
				$nophocphi = false;
				foreach ($dsdanophocphi as $v){
					
					if ($v->masv == $item->masv){
						$nophocphi = true;
						echo "<span class='label label-success'>Đã nộp học phí</span>";
						?>
						<br/>
						<!--<code style="cursor:pointer"> Chi tiết</code>-->
						<?php
					}
				}
						if (!$nophocphi) {
							echo "<span class='label label-warning'>Chưa nộp học phí</span>";
							//@ GET DANH SÁCH EMAIL CHUA NOP HOC PHI
							$email_chuahocphi .= $item->email.", ";
							$count3++;
						}
				}
					}
				?>
				
				</td>
				<td width="10%">
				<?php 
				if (!$nghihoc){
					?>
				<div style="display:flex; flex-direction:column; gap:6px;">
						<a target="_blank" href="/admincp/diem/1?masv={!! $item->masv !!}" class="btn btn-warning btn-sm" style="margin:0; text-align:left; background:#f59e0b; border-color:#f59e0b"><i class="fa fa-search"></i> Tra cứu điểm</a>
						<a target="_blank" href="/admincp/xac-nhan-hoc?masv={!! $item->masv !!}" class="btn btn-success btn-sm" style="margin:0; text-align:left"><i class="fa fa-book"></i> Khối lượng học tập</a>
						<div style="display:flex; gap:6px">
							<a target="_blank" href="/chunhiem/lich-hoc?masv={!! $item->masv !!}" class="btn btn-info btn-sm" style="margin:0; flex:1; background:#0ea5e9; border-color:#0ea5e9"><i class="fa fa-calendar"></i> TKB</a>
							<a target="_blank" href="/chunhiem/tkb?masv={!! $item->masv !!}" class="btn btn-primary btn-sm" style="margin:0; flex:1; background:#3b82f6; border-color:#3b82f6"><i class="fa fa-calendar-check-o"></i> Tuần</a> 
						</div>
					</div>
				</td>
				<td>
					<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px; margin-bottom:8px">
						<div style="font-size:12px; margin-bottom:4px"><i class="fa fa-phone" style="color:#64748b; width:16px"></i> SĐT: <strong><?php echo $item->dienthoai;?></strong></div>
						<div style="font-size:12px"><i class="fa fa-users" style="color:#64748b; width:16px"></i> Gia đình: <strong><?php echo $item->dienthoaigiadinh;?></strong></div>
					</div>
					<textarea class="note-area" id="note_<?php echo $item->masv;?>" onchange="updateNote('<?php echo $item->masv;?>')" placeholder="✏️ Ghi chú chăm sóc sinh viên..." name="ghichu"><?php echo $item->ghichu;?></textarea>
				<?php } ?>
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
				  
				<textarea class="form-control" rows="8"><?php echo $student_ids;?></textarea>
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
  <img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop