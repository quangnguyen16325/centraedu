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
        <h2>Danh sách Sinh viên đăng ký thiếu tín chỉ</h2>
		<div style="float:right">
		<div  style="float:right"  class="dropdown">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="true"><button type="submit" class="btn btn-primary" style="float:right;">Gửi email</button></a>
			
			<ul style="margin-left:-90px; margin-top:0px" class="dropdown-menu" role="menu">
			  <li><a data-toggle="modal" data-target="#email" id="mailbutton">Danh sách sinh viên thực học</a></li>
			  <li><a data-toggle="modal" data-target="#email4" id="mailbutton2">Danh sách mã sinh viên thực học</a></li>
			  <li><a data-toggle="modal" data-target="#email2" id="mailbutton2">Chưa xác nhận khối lượng học tập</a></li>
			  <li><a data-toggle="modal" data-target="#email3" id="mailbutton2">Chưa nộp học phí</a></li>
			  
			  
			</ul>
		  </div>
			
			<button class="btn btn-success" id="hienthi">Hiển thị thực học</button>
		</div>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">

<script>

$(document).ready(function () {
	
	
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
});
</script>
	

        <table  id="datatable-fixed-header" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th width="7%">STT</th>
            <th >Thông tin SV</th>
            <th >Email</th>
            
            <th width="20%" style="text-align:center">Khối lượng</th>
            <th width="20%" style="text-align:center">Học phí</th>
			<th>Hành động</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; 
		  
		  $sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
		  
		  
		  $email_tv = "";
		  $count=0;
		  $count2=0;
		  $count3=0;
		  
		  $email_chuaxacnhan = "";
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
			
				$results = DB::select("SELECT DISTINCT(DATE(a.ngaynghi)) AS ngaynghi, b.tenlop FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '$item->masv' AND a.ngaynghi > '$ngaybatdau' AND a.trangthai = 0");
				$songaynghi = count($results);
				
				$nghihoc = false;
				foreach ($sv as $s){
					if ($s->masv == $item->masv) {
						$nghihoc = true;
						break;
					}
				}
				
				
				?>
              <tr class="<?php echo $nghihoc ? "nghihoc" : "";?>" class="even pointer">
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
					
					}
				?>
				
				</td>
				<td width="10%">
				<a target="_blank" href="/admincp/diem/1?masv={!! $item->masv !!}" name="dslhp"><button class="btn btn-warning">Tra cứu điểm</button></a><br/>
				<a target="_blank" href="/chunhiem/xac-nhan-hoc?masv={!! $item->masv !!}" name="dslhp"><button class="btn btn-success">Xem khối lượng học tâp</button></a><br/>
				<a target="_blank" href="/chunhiem/lich-hoc?masv={!! $item->masv !!}" name="dslhp"><button class="btn btn-success">Xem TKB</button></a>
				<a target="_blank" href="/chunhiem/tkb?masv={!! $item->masv !!}" name="dslhp"><button class="btn btn-primary">Xem Tuần</button></a> 
				<br/>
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
		</div>
		
      </div>
    </div>
  </div>
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop