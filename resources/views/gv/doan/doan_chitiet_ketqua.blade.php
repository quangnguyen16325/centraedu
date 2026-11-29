@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Nộp đồ án giúp cho sinh viên
          <small>

            
          </small>
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	  
	  <?php
	  if (Session::get("flash_message") != ""){
		  ?>
	  <div class="alert alert-danger">
    <strong>Thông báo </strong> <?php echo Session::get("flash_message");?></div>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
	  
        <p class="text-muted font-13 m-b-30">
					
					
	  <?php
	  if (Session::get("flash_message") != ""){
		  ?>
		  <div class="modal hide fade" id="alert" style="wid">
		  
		  <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
	  
			  <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Thông báo</h4>
        </div>
			  <div class="modal-body">
				 <div class="alert alert-danger">
    <?php echo Session::get("flash_message");?></div>
			  </div>
			</div>
</div>
</div>	 
		  <script type="text/javascript">
			$(window).on('load',function(){
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
			});
			
			$( document ).ready(function() {
					$('body').on('click', 'a#pop2', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var link = $(this).data("link")
						var id = $(this).data("id")
						var doan_id = $(this).data("id2")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							width: $(window).width()-80,
							height: $(window).height()-80,
							title: pagetitle,
							   buttons: [
									{
										text: "TẢI BÁO CÁO",
										icons: { primary: "ui-icon-document" },
										click: function( e ) {
											window.location = link;
										}
									},
									{
										text: "ĐỒNG Ý CHO BẢO VỆ",
										icons: { primary: "ui-icon-check" },
										click: function( e ) {
											window.location = "/gv/duyet-bao-cao/"+doan_id;
										}
									},
									{
										text: "YÊU CẦU SỬA BÁO CÁO",
										icon: "ui-icon-help",
										click: function( e ) {
											window.open("https://mail.google.com/mail/?view=cm&fs=1&tf=1&to="+ id+"&su=Yêu cầu chỉnh sửa báo cáo: "+pagetitle, "_newtab");
											
										}
									}
								]
						});
						$dialog.dialog('open');
				
				});
				
				$( ".close" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				});
			});
			
		</script>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
						<form action="<?php echo route('gv.capnhatDoAnKetQua',$item->doan_chitiet_id); ?>" method="post" enctype="multipart/form-data">
						{{ csrf_field() }}
								<div class="row">
									<div class="control-group col-md-12">
										<label class="control-label" for="basicinput">Nộp file báo cáo (*.doc, *.docx) (mẫu xem <a href="http://vku.udn.vn/tai-nguyen/dao-tao/" target="_blank">tại đây</a>)
										<br/>Báo cáo phải được duyệt bởi giảng viên hướng dẫn trước khi Bảo vệ trước Hội đồng.
										</label>
										<div class="controls">
											<input  required="required" class="form-control" type="file" id="file" tabindex="3" name="Attachment" class="span8 img-upload">
											
										</div>
										Thao tác:<br/>
										<?php 
										$item->filebaocao = str_replace("|", "",$item->filebaocao);
										if ($item->filebaocao != ""){
										echo "<br/><a style='color: blue; font-weight:bold;' href='/uploads/".$item->filebaocao."'>- Tải file báo cáo</a>";
										?>
										<br/>- 
										<a style="color: #008000; font-weight:bold;" id="pop2" data-id2="<?php echo $item->doan_chitiet_id;?>" data-id="<?php echo $item->email;?>" data-link="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>">Xem báo cáo</a>
										<?php
										}
										?>
										
									</div>
									<br/>
									<br/>
									
										<div class="control-group col-md-12">		
<br/>										
										<label class="control-label" for="basicinput">Đường dẫn slide báo cáo và mã nguồn, CSDL ở chế độ share public (google drive). <a target="_blank" href="https://www.youtube.com/watch?v=3CdfdTmPvj8">Xem hướng dẫn tại đây</a>.<br/>Trong trường hợp tài nguyên, mã nguồn (nếu có) chưa được cấp quyền để tải theo hướng dẫn, trường hợp này coi như sinh viên không nộp mã nguồn
										<br/></label>
											<div class="controls">
												<input  value="<?php echo $item->urlmanguon ? $item->urlmanguon: "";?>" name="urlmanguon" tabindex="1" type="text" class="form-control"  placeholder="Điền Url Google drive mã nguồn" >
											</div>
										</div>
										<br/>
										
									<div class="control-group col-md-12">
									<br/>
										<input type="submit" style="cursor:pointer" class="dialog_link btn btn-success" value="Cập nhật báo cáo" />
										
									</div>
								</div>	
							</div>
						</form>
						
	  <script>
document.forms[0].addEventListener('submit', function( evt ) {
    var file = document.getElementById('file').files[0];

    if(file && file.size < 20485760) { 
        //Submit form        
    } else {
		alert("File báo cáo quá nặng, vui lòng điều chỉnh lại báo cáo về < 20MB");
        //Prevent default and display error
        evt.preventDefault();
    }
}, false);
</script>
@stop