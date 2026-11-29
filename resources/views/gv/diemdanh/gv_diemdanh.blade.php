@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
	<style>
	.div_avatar img {
		cursor:pointer;
	  transition: transform .5s ease;
	}

	.div_avatar:hover img {
	  transform: scale(3.5);
	}

	textarea {resize: auto; height: 70px; width:125px; padding:0px; }
.btn {padding:0px; margin:0px}
.table tr:hover {background: #e6ff1359 !important}
input[list] {
	width: 100%;
}

#noidunglist {width:100%}

@media (min-width: 768px){
.modal-dialog {
    width: 1000px !important;
    margin: 30px auto;
}
}

/* ===== Lesson Content Modal Enhancements ===== */
.lesson-modal .modal-content {
    border: none; border-radius: 16px; overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.lesson-modal .modal-header {
    background: linear-gradient(135deg, #1e3a5f 0%, #2a5298 60%, #3b82f6 100%);
    padding: 24px 28px; border: none;
}
.lesson-modal .modal-header h1,
.lesson-modal .modal-header h4 {
    color: #fff; margin: 0; font-weight: 700;
}
.lesson-modal .modal-header .modal-subtitle {
    color: rgba(255,255,255,0.7); font-size: 13px; margin-top: 4px;
}
.lesson-modal .modal-header .close {
    color: #fff; opacity: 0.8; text-shadow: none; font-size: 28px;
}
.lesson-modal .modal-header .close:hover { opacity: 1; }
.lesson-modal .modal-body {
    padding: 24px 28px;
}
.lesson-modal .lesson-input-wrap {
    position: relative; margin-bottom: 16px;
}
.lesson-modal .lesson-input-wrap input[type="text"] {
    width: 100%; padding: 14px 18px; border: 2px solid #e2e8f0;
    border-radius: 10px; font-size: 15px; transition: border-color 0.2s;
    background: #f8fafc;
}
.lesson-modal .lesson-input-wrap input[type="text"]:focus {
    border-color: #3b82f6; outline: none; background: #fff;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.lesson-modal .lesson-input-label {
    font-size: 12px; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.5px; color: #64748b; margin-bottom: 8px;
}
.lesson-modal .modal-footer {
    padding: 16px 28px; border-top: 1px solid #f1f5f9;
    display: flex; gap: 10px; justify-content: flex-end;
}
.lesson-modal .btn-lesson-submit {
    background: linear-gradient(135deg, #059669, #10b981); color: #fff;
    border: none; border-radius: 10px; padding: 12px 28px;
    font-size: 14px; font-weight: 600; cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s;
}
.lesson-modal .btn-lesson-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5,150,105,0.3);
}
.lesson-modal .btn-lesson-close {
    background: #f1f5f9; color: #475569;
    border: none; border-radius: 10px; padding: 12px 24px;
    font-size: 14px; font-weight: 500; cursor: pointer;
}
.lesson-modal .btn-lesson-close:hover { background: #e2e8f0; }

/* Suggestion cards in the AJAX-loaded area */
.lesson-suggest-section { margin-top: 12px; }
.lesson-suggest-title {
    font-size: 12px; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.5px; color: #94a3b8; margin-bottom: 10px;
    display: flex; align-items: center; gap: 6px;
}
.lesson-suggest-cards {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
    max-height: 240px; overflow-y: auto; padding-right: 4px;
}
.lesson-suggest-card {
    background: #f0f9ff; border: 1px solid #bae6fd;
    border-radius: 8px; padding: 10px 14px; cursor: pointer;
    transition: all 0.15s; font-size: 13px; color: #0c4a6e;
    line-height: 1.4;
}
.lesson-suggest-card:hover {
    background: #dbeafe; border-color: #93c5fd;
    transform: translateY(-1px);
}
.lesson-suggest-card .sg-buoi {
    font-size: 10px; font-weight: 700; text-transform: uppercase;
    color: #3b82f6; margin-bottom: 4px;
}
.lesson-suggest-card.sg-selected {
    background: #dbeafe; border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.2);
}

/* History table in modal */
.lesson-history { margin-top: 20px; }
.lesson-history h5 {
    font-size: 14px; font-weight: 600; color: #334155;
    margin-bottom: 10px; display: flex; align-items: center; gap: 6px;
}
.lesson-history table { font-size: 13px; }
.lesson-history thead th {
    background: #f8fafc; font-weight: 600; font-size: 12px;
    text-transform: uppercase; letter-spacing: 0.3px; color: #64748b;
}

@media (max-width: 768px) {
    .lesson-suggest-cards { grid-template-columns: 1fr; }
}
</style>



		
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp: <b><u>{!! $lophp->tenlop !!}</u></b> 
		
		<?php
		$sv = DB::select("SELECT masv FROM table_svlophocphan WHERE idlop = ?", [$id]);	
		$total = 0;
		?>
		
		
		
		</h2>
		<br class="clearfix"/>
		<br class="clearfix"/>
		<div style="clear:both">
		<div style="float:left; margin-top:0px"><h2 >
		
		<?php
				echo $lophp->id_hocphan == 166 ? "Nội dung sinh hoạt lớp" : "📚 Quản lý bài học";
			?>
		<img data-toggle="modal" <?php if (session('emailadmin')) { echo 'data-backdrop="true" data-keyboard="true"'; } else { echo 'data-backdrop="static" data-keyboard="false"'; } ?> data-target="#modaledit" width="16" src="/images/edit.png" style="cursor:pointer" />
		</h2>
		
			
		<?php
		$date = date("Y-m-d");
		if (isset($_GET['currentDate'])){
			$date = $_GET['currentDate'];
		}
		$noidungdagui = DB::select("SELECT noidung FROM table_lophocphan_noidung WHERE lhp_id = ? AND DATE(ngaytao) = ?", [$id, $date]);
		 if(count($noidungdagui) == 0){
		 
		?>
		 <button class="btn btn-primary btn-modal kekhainoidung" style="margin-left:5px; padding:5px; border-radius:6px" data-toggle="modal" <?php if (session('emailadmin')) { echo 'data-backdrop="true" data-keyboard="true"'; } else { echo 'data-backdrop="static" data-keyboard="false"'; } ?> data-target="#fsModal">
			📝 Khai báo nội dung bài học
			</button>
			<?php
			if (!isset($_GET['currentDate'])){
				?>
			<script>
			$(document).ready(function(){
				$.get( "/gv/diemdanh-ajax?id=<?php echo $lophp->id;?>&id_hocphan=<?php echo $lophp->id_hocphan;?>", function( data ) {
					$(".load").html(data);
					$(".kekhainoidung").click();
				});
				
			});
		</script>
		<?php 
			}
			?>
		
<!-- modal - Khai báo nội dung bài học -->
<div id="fsModal" class="modal animated bounceIn lesson-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="width:95%;max-width:1400px">
    <div class="modal-content">
      <div class="modal-header">
        <?php if (session('emailadmin')) { ?>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <?php } ?>
        <h4 id="myModalLabel" class="modal-title">
          <?php echo $lophp->id_hocphan == 166 ? "📋 Nội dung sinh hoạt lớp" : "📚 Quản lý bài học"; ?>
        </h4>
        <div class="modal-subtitle">
          <?php echo $lophp->id_hocphan == 166 
            ? "Điền nội dung sinh hoạt lớp theo hướng dẫn CTSV" 
            : "Khai báo nội dung bài giảng hôm nay — chọn gợi ý hoặc tự nhập"; ?>
        </div>
      </div>
      <form action="<?php echo route('gv.postNoiDungGiangDay',$id); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
        <input type="hidden" name="_token" value="{!! csrf_token() !!}">
          <div class="load"></div>
        <div class="modal-footer">
          <?php if (session('emailadmin')) { ?>
          <button type="button" class="btn-lesson-close" data-dismiss="modal">Đóng</button>
          <?php } ?>
          <button type="submit" class="btn-lesson-submit">✓ Xác nhận nội dung</button>
        </div>
      </form>
    </div>
  </div>
</div>
		<?php
		 }else{
			 ?>
			 <script>
			$(document).ready(function(){
				$.get( "/gv/diemdanh-ajax2?id=<?php echo $lophp->id;?>&id_hocphan=<?php echo $lophp->id_hocphan;?>", function( data ) {
					$(".load").html(data);
				});
				
			});
		</script>
		
		<div id="modaledit" class="modal animated bounceIn lesson-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">
          <?php echo $lophp->id_hocphan == 166 ? "📋 Chỉnh sửa nội dung sinh hoạt" : "📚 Chỉnh sửa bài học"; ?>
        </h4>
        <div class="modal-subtitle">Cập nhật nội dung bài giảng đã khai báo</div>
      </div>
      <form action="<?php echo route('gv.postEditNoiDungGiangDay',$id); ?>" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
        <input type="hidden" name="_token" value="{!! csrf_token() !!}">
        <div class="modal-body">
          <input type="hidden" name="lhp_id" value="<?php echo $id;?>" />
          <div class="lesson-input-label">Nội dung hiện tại</div>
          <div class="lesson-input-wrap">
            <input class="form-control" type="text" placeholder="Nhập nội dung mới..." required name="noidung" value="<?php 
              if ($noidungdagui != null){ echo $noidungdagui[0]->noidung; }
            ?>" list="noidunglist" autocomplete="off">
          </div>
          <div class="load"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-lesson-close" data-dismiss="modal">Đóng</button>
          <button type="submit" class="btn-lesson-submit">✓ Cập nhật</button>
        </div>
      </form>
    </div>
  </div>
</div>
			 <?php
			 if (strlen($noidungdagui[0]->noidung) > 100){
				echo "<br/>&nbsp;&nbsp;<h2 style='font-size:14px !important'><b>".$noidungdagui[0]->noidung."</b></h2>";
			 }else{
				 echo "<br/>&nbsp;&nbsp;<h2 style=''><b>".$noidungdagui[0]->noidung."</b></h2>";
			 }
		 }
		?>
		
		</div>
		</div>
		<?php $title = "Thông báo cho lớp ".$lophp->tenlop;?>
		<?php $title_vang = "Thông báo cho sinh viên vắng học lớp ".$lophp->tenlop;?>
		<?php 

			$email_tv = "";
			
			foreach($dssvlhp as $d){
				try{
					if ($d->email != null)
					$email_tv .= $d->email.", ";
				}catch(Exception $e) {
				}
			}
			
			$email_gv = "";
			?>
	
		<div style="float:right;" class="btn btn-primary btn-group">
		  <button type="button" style="border:none;  padding:10px" class="btn btn-primary dropdown-toggle" data-toggle="modal" data-target="#email" ><span class="glyphicon glyphicon-envelope"></span> Gửi email</button>
		  
		  <!--
		  <ul style="left: -90px" class="dropdown-menu " role="menu">
			<li><a data-toggle="modal" data-target="#email" id="mailbutton" >Toàn thể sinh viên</a></li>
			<li><a data-toggle="modal" data-target="#email2" id="mailbutton2" >Sinh viên vắng ngày hôm nay</a></li>
		  </ul>
		  -->
		</div>
		
		
			 <!--
		<a href="http://meet.google.com" target="_blank">
		<button style="float:right; margin-right: 10px; padding:10px" class="btn btn-warning">
		Phòng
		</button>
		</a>
		-->
		<a href="{!! URL::route('gv.getTonghopDD', $id) !!}">
		<button style="float:right; margin-right: 10px; padding:10px" class="hidden-xs btn btn-success">
			<svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-grid-3x2-gap-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
			  <path d="M1 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4zM1 9a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V9z"/>
			</svg>
			Điểm danh chi tiết
		</button>
		</a>
		

		
		<!-- Modal -->
					<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho lớp học phần {!! $lophp->tenlop !!}</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email sinh viên:</label>
							  
							<textarea id="allmail" class="form-control" rows="20"><?php echo $email_tv;?></textarea>
							
							</div>
							
						  <div class="modal-footer">
							
<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank"><button style="padding:5px; margin:5px" data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-success">Gửi email thông báo cho lớp</button></a>
							
							<button type="button" style="padding:5px; margin:5px" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  
						</div>
					  </div>
					</div>
					</div>
					
					
					<!-- HAY VANG NGHI -->
					<div class="modal fade" id="email2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho sinh viên vắng học {!! $lophp->tenlop !!}</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email sinh viên:</label>
							  
							<textarea id="allmail_vang" class="form-control" rows="20"></textarea>
							
							</div>
							
						  <div class="modal-footer">
							
<a id="href_vang" href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title;?>&to=" target="_blank"><button style="padding:5px; margin:5px" data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-success">Gửi email thông báo cho sinh viên vắng học</button></a>
							
							<button type="button" style="padding:5px; margin:5px" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  
						</div>
					  </div>
					</div>
					</div>
					
        <div class="clearfix"></div>
      </div>
		<script>
		function copy(selector){
			  var $temp = $("<div>");
			  $("body").append($temp);
			  $temp.attr("contenteditable", true)
				   .html($(selector).html()).select()
				   .on("focus", function() { document.execCommand('selectAll',false,null); })
				   .focus();
			  document.execCommand("copy");
			  $temp.remove();
			  alert("Copies All OK");
			}
		</script>
      <div class="x_content">

        <table  class=" table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th  class="hidden-xs"style="text-align:center">STT			
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-toggle-on" viewBox="0 0 16 16" style="padding-top: 4px;display: inline;">
				  <path d="M5 3a5 5 0 0 0 0 10h6a5 5 0 0 0 0-10H5zm6 9a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"></path>
				</svg>
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" style="padding-top: 4px;display:none" class="bi bi-toggle-off" viewBox="0 0 16 16">
				  <path d="M11 4a4 4 0 0 1 0 8H8a4.992 4.992 0 0 0 2-4 4.992 4.992 0 0 0-2-4h3zm-6 8a4 4 0 1 1 0-8 4 4 0 0 1 0 8zM0 8a5 5 0 0 0 5 5h6a5 5 0 0 0 0-10H5a5 5 0 0 0-5 5z"></path>
				</svg>
			</th>
            <th class="hidden-xs">Mã SV</th>
            <th>Tên SV</th>
            <th>Lớp SH</th>
			<th>Điểm danh</th>
            <th>Ghi chú</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1;$comat=1; $email_vang = "";
		  
		    //TRUY VAN THOI GIAN KHOA HE THONG
			$trangthai = json_decode(\App\Helpers\CacheHelper::getRaw('config/hocphi_khoahethong.json'));
			
			$thoigiankhoa = null;
			$except = null;
			if ($trangthai != null){
				$thoigiankhoa = strtotime($trangthai[0]->thoigiankhoa);
				$except = $trangthai[0]->except;
			}
			//DANH SACH CAC SINH VIEN DUOC GIAM HOC PHI
			/*
			$dsmiengiam = DB::table('table_svlophocphan')
				->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
				->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
				->join('table_hocphi_miengiam','table_hocphi_miengiam.masv','=','table_sinhvien.masv')
				->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
				->where('table_svlophocphan.idlop',$id)
				->orderBy('table_svlophocphan.masv')
				->select('table_svlophocphan.masv')
				->distinct('masv')
				->get()->toArray();
			
			//DANH SACH CAC SINH VIEN GIA HAN
			$dsmiengiahan = DB::table('table_svlophocphan')
				->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
				->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
				->join('table_hocphi_giahan','table_hocphi_giahan.masv','=','table_sinhvien.masv')
				->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
				->where('table_svlophocphan.idlop',$id)
				->orderBy('table_svlophocphan.masv')
				->select('table_svlophocphan.masv')
				->distinct('masv')
				->get()->toArray();
				*/
		  
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
				
                ?>
            @foreach($dssvlhp as $item)
			
			<?php
			//HIEN THI NGAY NGHI
			$results = DB::select("SELECT DISTINCT(DATE(a.ngaynghi)), a.ngaynghi AS ngaynghi, a.trangthai FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '".$item->masv."' AND b.id = ".$lophp->id." ");
			
			//NEU LA HOC PHAN THUC HANH
			$thuchanh = $lophp->lhp_id ? true : false;
			
			
		//DANH SACH CAC SINH VIEN DUOC GIAM HOC PHI
		$dsmiengiam = null;
		$dsmiengiahan = null;
		
		
			//NEU LA THUC HANH THI HIEN THI HET
			if (!$thuchanh){
				if ($thoigiankhoa != null && time() > $thoigiankhoa){
					
					if ($item->trangthai == "1") {
						
						if ($dsmiengiam == null || $dsmiengiahan == null){
							//GIA HAN
							$dsmiengiams = DB::table('table_svlophocphan')
								->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
								->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
								->join('table_hocphi_miengiam','table_hocphi_miengiam.masv','=','table_sinhvien.masv')
								->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
								->where('table_svlophocphan.idlop',$id)
								->where('table_svlophocphan.trangthai', "1")
								->where('table_hocphi_miengiam.namhoc', $namhh->id)
								->where('table_hocphi_miengiam.hocky', $namhh->hocky)
								->orderBy('table_svlophocphan.masv')
								->select('table_svlophocphan.masv')
								->distinct('masv')
								->get()->toArray();
								foreach ($dsmiengiams as $ds){
									$dsmiengiam[] = $ds->masv;
								}
							
							
							//DANH SACH CAC SINH VIEN GIA HAN
							$dsmiengiahans = DB::table('table_svlophocphan')
								->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
								->join('table_lopsh','table_lopsh.id','=','table_sinhvien.lopsh_id')
								->join('table_hocphi_giahan','table_hocphi_giahan.masv','=','table_sinhvien.masv')
								->leftjoin('table_hocphi','table_hocphi.masv','=','table_svlophocphan.masv')
								->where('table_svlophocphan.idlop',$id)
								->where('table_svlophocphan.trangthai', "1")
								->where('table_hocphi_giahan.namhoc', $namhh->id)
								->where('table_hocphi_giahan.hocky', $namhh->hocky)
								->orderBy('table_svlophocphan.masv')
								->select('table_svlophocphan.masv')
								->distinct('masv')
								->get()->toArray();
								foreach ($dsmiengiahans as $ds){
									$dsmiengiahan[] = $ds->masv;
								}
						}
						
						$khoa = substr($item->masv, 0, 2);
						
						if ($except != "" && $khoa != $except){
							
							if ($item->hocky != 3) {
								if ($dsmiengiam != null && in_array($item->masv, $dsmiengiam)) { 
								
								}else if ($dsmiengiahan != null && in_array($item->masv, $dsmiengiahan)){
								}else{
									continue;
								}
							}
						}
					}
				}
				//NẾU TRANG THÁI LÀ 1 HOẶC 2 THÌ CONTINUE
				/*
				if ($trangthai[0]->trangthai == "1" || $trangthai[0]->trangthai == "2") {
					
					//AP DUNG CHO KHOA 17, 18
					$search1 = '17ce';
					$search2 = '17CE';
					$search3 = '17ba';
					$search4 = '17BA';
					$search5 = '17it';
					$search6 = '17IT';
					$search7 = '18ce';
					$search8 = '18CE';
					$search9 = '18ba';
					$search10 = '18BA';
					$search11 = '18it';
					$search12 = '18IT';
					if(preg_match("/{$search1}/i", $item->masv) || preg_match("/{$search2}/i", $item->masv) || preg_match("/{$search3}/i", $item->masv) || preg_match("/{$search4}/i", $item->masv) || preg_match("/{$search5}/i", $item->masv) || preg_match("/{$search6}/i", $item->masv) || preg_match("/{$search7}/i", $item->masv) || preg_match("/{$search8}/i", $item->masv) || preg_match("/{$search9}/i", $item->masv) || preg_match("/{$search10}/i", $item->masv) || preg_match("/{$search11}/i", $item->masv) || preg_match("/{$search12}/i", $item->masv)  ) {
						continue;
					}
				}
				*/
			}
			
			?>
              <tr class="even pointer">
                <td align="center" class="hidden-xs">
					<div class="div_stt">
					{!! $stt++ !!}
					</div>
					<div class="div_avatar" style="display:none">
						<img src="https://daotao.vku.udn.vn/uploads/sinhvien/<?php echo $item->masv;?>.jpg" height="30" />
					</div>
				</td>
				<?php
				if ($stt == 2){
					echo '<span style="display:none" id="daydu">'.$item->masv.'</span>';
				}
				?>
					<td class="hidden-xs ">
				  
                  <b style="font-size:15px" title="{!! $item->masv !!}">{!! $item->masv !!}</b> <br/>
				  
				  
                </td>
                <td class=" ">
				  
                  <b style="font-size:15px" title="{!! $item->masv !!}">{!! $item->hodem !!} {!! $item->ten !!}</b> <br/>
				  
				  
                </td>
			
				<td>
				
				{!! $item->tenlop !!}<br>
				</td>

                <td class=" " align="left">
                  <div class="x_content" style="margin:0px; padding:0px">
                    <?php 
					if($item->ngay ==0){
					?>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
					   <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-vang-phep-btn vang-phep-btn btn-xs btn btn-primary" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng phép
                      </a>
					  
					  
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-di-tre-btn di-tre-btn btn-xs btn btn-warning" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Đi trễ
                      </a>
                    <?php 
					}else if($item->ngay ==2){
						?>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                        Vắng
                      </a>
                      
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
					  <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-vang-phep-btn vang-phep-btn btn-xs btn btn-primary" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng phép
                      </a>
					  
					  
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-di-tre-btn di-tre-btn btn-xs btn btn-warning" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Đi trễ
                      </a>
					  
						<?php
					}else if($item->ngay ==3){
						?>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                        Vắng
                      </a>
                      
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
					  <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-none;" class="{!! $item->masv !!}-vang-phep-btn vang-phep-btn btn-xs btn btn-primary" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng phép
                      </a>
					  
					  
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-di-tre-btn di-tre-btn btn-xs btn btn-warning" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Đi trễ
                      </a>
					  
						<?php
					}else{
						$email_vang.= $item->email.", ";
						?>
                      <a href="javascript:;" style="min-width: 100px;
    padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px; padding: 0px; font-size: 14px; display: none;" class="{!! $item->masv !!}-vang-phep-btn vang-phep-btn btn-xs btn btn-primary" role="button" data-email="{!! $item->email !!}"  data-id="{!! $item->masv !!}" >
                          Vắng phép
                      </a>
					    
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có <span  class="hidden-xs">mặt</span>
                      </a>
					  
                    <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: none;" class="{!! $item->masv !!}-di-tre-btn di-tre-btn btn-xs btn btn-warning" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Đi trễ
                      </a>
                    <?php } ?>
					
					<div id="dialog{!! $item->masv !!}" title="Chi tiết" style="display:none">
						<table width="100%">
							<tr>
								<td width="100%"><b>Ngày vắng điểm danh</b></td>
							</tr>
							<?php 
							foreach ($results as $v){
								?>
							<tr>
								<td><?php echo $v->ngaynghi;?>
								
								<?php if ($v->trangthai == 2) echo "<span style='color: red'>Vắng có phép</span>";?>
								</td>
							</tr>
							<?php
							}
							?>
						</table>
					</div>
                  </div>
                </td>
				<td>
				<span onclick="$('#note_<?php echo $item->id;?>').parent().show(); $(this).hide()" style="cursor:pointer" class="glyphicon glyphicon-pencil"></span>
				<div style="<?php
				if ($item->ghichu == ""){
					echo "display:none";
				}
				?>">
				
				<textarea title="Nhập ghi chú về sinh viên (ví dụ: vắng có phép, điểm cộng,...)" id="note_<?php echo $item->id;?>" onchange="updateNote('<?php echo $item->id;?>')" placeholder="Ghi chú về sinh viên (ví dụ: vắng có phép, điểm cộng,...)" name="ghichu"><?php echo $item->ghichu;?></textarea><br/>
				</div>
                  
                  Lần nghỉ:
                  <span id="{!! $item->masv !!}" style="cursor:pointer; line-height:inherit" class="dialog_link {!! $item->masv !!}-solannghi">
                    @if( $item->lannghi >=3 )
                      <b><code style="color: red"> {!! $item->lannghi !!} </code> <svg width="1em" height="1em" viewBox="0 0 16 16" class="hidden-xs bi bi-three-dots" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
</svg></b>
                    @elseif( $item->lannghi >=1 )
                      <b><code style="color: orange"> {!! $item->lannghi !!} </code> <svg width="1em" height="1em" viewBox="0 0 16 16" class="hidden-xs bi bi-three-dots" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
</svg></b>
                    @elseif( $item->lannghi == 0 ) 0
                    @else <b> {!! $item->lannghi !!} <svg  width="1em" height="1em" viewBox="0 0 16 16" class="hidden-xs bi bi-three-dots" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
</svg></b>
                    @endif
					
					<?php
					if ($item->trangthai != 0){
					?>
					<!--<span style="color: red">Chưa nộp hoc phí</span>-->
					<?php
					}				
					?>
                  </span>
				</td>
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script type="text/javascript">
	comat = 
      $('.co-mat-btn').click(function () {
          // lấy id
		  $(this).hide();
		  $("#loading").show();
		  
		  if ($("#allmail_vang").val() == ""){
			  email_vang = $(this).data('email');
		  }else{
			email_vang = $("#allmail_vang").val()+", "+$(this).data('email');
		  }
		  email_vang = email_vang.replace(", ,", ",");
		  $("#allmail_vang").val(email_vang);
		  $("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			
			
			
          idHocSinh = $(this).data('id');
          var idlophp = "{!! $lophp->id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;
		  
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
                      if(solannghi >= 3)
                          $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                      else
                          $('.' + idHocSinh + '-solannghi').text(solannghi);
					  
					  $(this).show();
					  $("#loading").hide();
                  }
              });
			  
			  dem();
			  
      });

	  function updateNote(id){
		 $("#loading").show();
		
		

			var url = "{{ url('save_note_gv') }}";
			var token = '{{ csrf_token() }}';
			var note = $.trim($("#note_"+id).val());

			$.post(url, {
				note: note,
				id: id,
				_token: token
			}, function (data) {
				
				 $("#loading").hide();
			});
		

	}
	
      $('.vang-btn').click(function () {
		  
		  $(this).hide();
		  $("#loading").show();
		  
		  email_vang = $("#allmail_vang").val();
		  
		  email_vang = email_vang.replace($(this).data('email'), "");
		  email_vang = email_vang.replace(", ,", "");
		  $("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			
			
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = "{!! $lophp->id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi - 0.5;

		  
			
          $.ajax({
              type: "GET",
              url: "{{ url('save_check_phep') }}",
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
                  $('.' + idHocSinh + '-vang-phep-btn').show();
                  if(solannghi >= 3)
                      $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                  else
                      $('.' + idHocSinh + '-solannghi').text(solannghi);
				  $(this).hide();
				  $("#loading").hide();
              }
          });
		  dem();
      });
	  
	  $('.vang-phep-btn').click(function () {
		  
		  $(this).hide();
		  $("#loading").show();
		  
		  email_vang = $("#allmail_vang").val();
		  
		  email_vang = email_vang.replace($(this).data('email'), "");
		  email_vang = email_vang.replace(", ,", "");
		  $("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			
			
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = "{!! $lophp->id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi;

		  
			
          $.ajax({
              type: "GET",
              url: "{{ url('save_check_ditre') }}",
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
                  $('.' + idHocSinh + '-vang-phep-btn').hide();
                  $('.' + idHocSinh + '-di-tre-btn').show();
                  if(solannghi >= 3)
                      $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                  else
                      $('.' + idHocSinh + '-solannghi').text(solannghi);
				  $(this).hide();
				  $("#loading").hide();
              }
          });
		  dem();
      });
	  
	  $('.di-tre-btn').click(function () {
		  
		  $(this).hide();
		  $("#loading").show();
		  
		  email_vang = $("#allmail_vang").val();
		  
		  email_vang = email_vang.replace($(this).data('email'), "");
		  email_vang = email_vang.replace(", ,", "");
		  $("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			
			
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = "{!! $lophp->id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi;

		  
			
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
                  $('.' + idHocSinh + '-di-tre-btn').hide();
                  $('.' + idHocSinh + '-co-mat-btn').show();
                  if(solannghi >= 3)
                      $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                  else
                      $('.' + idHocSinh + '-solannghi').text(solannghi);
				  $(this).hide();
				  $("#loading").hide();
              }
          });
		  dem();
      });
	  
	  function dem(){
		  
		  count = 0;
		  comat = 0;
		  vangmat = 0;
		  vangphep = 0;
		  ditre = 0;
		  $(".co-mat-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  comat++;
				  count++;
			  }
			});
			
			$(".di-tre-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  count++;
				  ditre++;
			  }
			});
			
			$(".vang-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  vangmat++;
			  }
			});
			$(".vang-phep-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  vangphep++;
			  }
			});
			
			
			
			$("#c_comat").html(comat);
			$("#c_vangmat").html(vangmat);
			$("#c_vangphep").html(vangphep);
			$("#c_ditre").html(ditre);
			
			
			$("#total").html(count);
		
	  } 
	  
	  function xoadiemdanh(id, ngay){
		  
		   $.get( "/gv/xoa-diem-danh/"+id+"?currentDate="+ngay, function( data ) {
				alert("Da vao"+data);

			});
	  }
	  
	  function didongdu(){
		  
		  idHocSinh = $("#daydu").html();
		  
		  var idlophp = "{!! $lophp->id !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;

              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_vatmat') }}",
				   <?php
				  if (isset($_GET['currentDate'])){
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp, 'trangthai': 1, 'currentDate': '<?php echo $_GET['currentDate'];?>'},
				  <?php
				  }
				  else{
				  ?>
				  data:{'masv':idHocSinh,'idlop':idlophp, 'trangthai': 1},
				  <?php
				  }
				  ?>
				  
                  success: function (data) {
                      alert("Đã cập nhật trạng thái lớp đầy đủ");
                  }
              });
		
	  }
	  $( document ).ready(function() {
		  
			$(".side-menu li:nth-child(4) ul").show();
			$(".side-menu li:nth-child(4) ul li:nth-child(1)").addClass("current-page");
			
			<?php 
			$email_vang = trim(preg_replace('/\s\s+/', ' ', $email_vang));
			?>
			var email_vang = '<?php echo $email_vang;?>';
			
			$("#allmail_vang").val(email_vang);
			$("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			dem();
			
			 $('.bi-toggle-off').click(function () {
				 $(".bi-toggle-off").hide();
				$(".bi-toggle-on").show();
				$(".div_stt").show();
				$(".div_avatar").hide();
			 });
			 $('.bi-toggle-on').click(function () {
				$(".bi-toggle-on").hide();
				$(".bi-toggle-off").show();
				$(".div_stt").hide();
				$(".div_avatar").show();
			 });
			
			
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 $(".ui-dialog").remove();
					 masv = $(this).attr("id");
					 $('#dialog'+masv).dialog();
					return false;
				 }
			});
			
			
			<?php if ($stt > 20){ ?>
			var counter = 120;
			
			didaydu = $(".didaydu").html();
			quatrinhdiemdanh = setInterval(function(){
			  $(".didaydu").html(didaydu+" - Còn "+counter+" giây để mở");
			  counter--
			  if (counter === -1) {
				clearInterval(quatrinhdiemdanh);
				$(".didaydu").html(didaydu);
				$(".didaydu").prop("disabled", false);
			  }
			}, 1000);
			<?php }else{ ?>
			$(".didaydu").prop("disabled", false);
			<?php } ?>
		});
		
		
		
  </script>
	<div style="text-align:center">
		<div class="row">
		<div class="col-md-6">
		<br/>
		<button onclick="didongdu()"  disabled type="button" style="padding:10px" class="didaydu btn btn-success">Trường hợp Lớp không vắng ai, GV vui lòng click vào đây </button>
		
		<?php
			if (isset($_GET['currentDate'])){
		?>
			<button onclick="xoadiemdanh('<?php echo $id;?>', '<?php echo $_GET['currentDate'];?>')" type="button" style="padding:10px" class="btn btn-success">Xóa điểm danh </button>
		<?php
			}
		?>
		<hr/>
		<h4><i class="icon fa fa-info"></i>
		
		<?php if ($max_vangnghi['0']->maxnghi != null) {?>
		<i>Giảng viên đã điểm danh {{json_encode($max_vangnghi['0']->maxnghi)}} <?php
				echo $lophp->id_hocphan == 166 ? "buổi sinh hoạt lớp trong học kỳ" : "buổi học";
			?></i>
		<?php } ?>
		</h4>
		</div>
		<div class="col-md-6"  style="text-align:left">
			<div class="x_panel">
				<div class="card-header">
					<h3 class="card-title">
					<i class="fa fa-bullhorn"></i>
					Thống kê tình hình lớp hôm nay
					</h3>
				</div>
				<div class="card-body">
				Tổng sinh viên có mặt hôm nay <b><?php echo date('d/m/Y');?></b> là: <span onclick="dem()" id="total" style="font-size:18px"></span> sinh viên. <br/>
				
					<div>
						- <button class="btn btn-success">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="c_comat"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button> Có mặt&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						- <button class="btn btn-danger">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="c_vangmat"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button> Vắng</br>
						- <button class="btn btn-primary">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="c_vangphep"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button> Vắng có phép&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						- <button class="btn btn-warning">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="c_ditre"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button> Đi trễ</br>
					</div>
				</div>
			</div>
		</div>
		</div>
				
	</div>
	
	<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
<!-- /page content -->
@stop