@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
	<style>
.btn {padding:0px; margin:0px}
.table tr:hover {background: #e6ff1359 !important}
</style>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp: <b><u>{!! $lophp['tenlop'] !!}</u> <i>(TKB: <?php echo $lophp->thu." ".$lophp->tuan." ".$lophp->tiet;?>)</i></b> 
		
		
		
		<?php if ($max_vangnghi['0']->maxnghi != null) {?>
		<i>Giảng viên đã điểm danh {{json_encode($max_vangnghi['0']->maxnghi)}} buổi học</i>
		<?php } ?>
		
		
		</h2>
		<?php $title = "Thông báo cho lớp ".$lophp['tenlop'];?>
		<?php $title_vang = "Thông báo cho sinh viên vắng học lớp ".$lophp['tenlop'];?>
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
			try{
				$ttGv->email;
			}catch(Exception $e) {
				}
			?>
		
		
		<div style="float:right;" class="btn btn-primary btn-group">
		  <button type="button" style="border:none;  padding:10px" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"><span class="glyphicon glyphicon-envelope"></span> Gửi email</button>
		  
		  <ul style="left: -90px" class="dropdown-menu " role="menu">
			<li><a data-toggle="modal" data-target="#email" id="mailbutton" >Toàn thể sinh viên</a></li>
			<li><a data-toggle="modal" data-target="#email2" id="mailbutton2" >Sinh viên vắng ngày hôm nay</a></li>
		  </ul>
		</div>
		<a href="{!! URL::route('gv.getDSSVLHP', $id) !!}">
		<button style="float:right; margin-right: 10px; padding:10px" class="btn btn-success">
		
		<svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-grid-3x2-gap-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
		  <path d="M1 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V4zM1 9a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V9z"/>
		</svg>
		Điểm danh rút gọn
		
		
		</button>
		</a>
		

		
		<!-- Modal -->
					<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho lớp học phần {!! $lophp['tenlop'] !!}</h5>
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
							<h5 class="modal-title" id="exampleModalLabel">Giảng viên thông báo email cho sinh viên vắng học {!! $lophp['tenlop'] !!}</h5>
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
	  <!--
	  <div class="alert alert-success" role="alert">
			Thông báo: Đã có danh sách thi giữa kỳ, mời Quý thầy cô cho nhận danh sách bản cứng tại:
				<ul>
					<li> Khu A: Phòng nước A404</li>
					<li> Khu B: Tổ Đào tạo B103</li>
				</ul>
			
		</div>
		-->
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
		
		
		<?php
		$cacngaynghi = array();
		foreach($results as $r){
			
			if (!in_array($r->ngaynghi_format, $cacngaynghi)){
				$cacngaynghi[] = $r->ngaynghi_format;
			}
		}
		
		sort($cacngaynghi);
		
		?>
      <div class="x_content">

        <table  class=" table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th style="text-align:center">STT</th>
            <th>Tên SV</th>
            <th>Lớp SH</th>
			@foreach($cacngaynghi as $r)
			       
                <td align="center" class=" "><a style="color: #FFF; font-weight:bold;" href="/gv/diemdanh/<?php echo $id;?>?currentDate=<?php echo $r;?>"><i style="color: #FFF" class="fa fa-edit"></i> {!! $r !!}
				<br/>Sửa</a> </td>
				
               
              
				@endforeach
				
            <th <?php
				if (session()->get('namhoc') == $namhh->id && session()->get('hocky') == $namhh->hocky){
				}else { echo " style='display:none'";}
				?>>Điểm danh hôm nay</th>
				
            <th>Ghi chú</th>
            <th>Ghi chú giảng viên</th>
          </tr>
          </thead>

          <tbody>
          <?php $stt=1;$comat=1; $email_vang = "";?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlhp as $item)
			
			
			<?php
			//SELECT CAC NGAY CỦA THANG NAY

			$results_ngayvang = DB::select("SELECT DATE(ngaynghi) AS ngaynghi, trangthai FROM table_diemdanh WHERE masv LIKE '$item->masv' AND idlop = $id");
			//HIEN THI NGAY NGHI
			$results = DB::select("SELECT DISTINCT(a.ngaynghi) FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '".$item->masv."' AND b.id = ".$lophp['id']." ");
			
			?>
			<tr class="even pointer">
				<td align="center" class=" ">{!! $stt++ !!}</td>
				  <td class=" ">

                  <b style="font-size:15px" title="{!! $item->masv !!}">{!! $item->hodem !!} {!! $item->ten !!}  <br/><i>{!! $item->masv !!}</i></b> <br/>
				  
                </td>
				<td>
				{!! $item->tenlop !!}<br>
				</td>
				
				@foreach($cacngaynghi as $r1)
				<td class=" " align="center">
				<?php
				$ngay = array();
				?>
					@foreach($results_ngayvang as $r2)
			       
				   <?php
				   
				   if ($r1 == $r2->ngaynghi && ($r2->trangthai == 0 || $r2->trangthai == 2 || $r2->trangthai == 3)){
					   if (!in_array($r2->ngaynghi, $ngay)){
						   if ($r2->trangthai == 0) echo "Vắng";
						   if ($r2->trangthai == 2) echo "Vắng phép";
						   if ($r2->trangthai == 3) echo "Di trễ";
					   ?>
					
					<?php
						$ngay[] = $r2->ngaynghi;
					   }
				   }else{
				   ?>
				   
				   <?php
				   }
				   ?>
				
					@endforeach
					</td>
				@endforeach
				
				<td class=" " <?php
				if (session()->get('namhoc') == $namhh->id && session()->get('hocky') == $namhh->hocky){
				}else { echo " style='display:none'";}
				?>align="left">
                  <div class="x_content" style="margin:0px; padding:0px">
                    @if($item->ngay ==0)
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px;display: none;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px;
        padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có mặt
                      </a>
                    @else
						<?php
					
						$email_vang.= $item->email.", ";
						?>
                      <a href="javascript:;" style="min-width: 100px;
    padding: 0px;
    font-size: 14px; display: inline-block;" class="{!! $item->masv !!}-vang-btn vang-btn btn-xs btn btn-danger" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Vắng
                      </a>
                      <a href="javascript:;" style="min-width: 100px; padding: 0px; font-size: 14px; display: none;" class="{!! $item->masv !!}-co-mat-btn co-mat-btn btn-xs btn btn-success" role="button" data-email="{!! $item->email !!}" data-id="{!! $item->masv !!}" >
                          Có mặt
                      </a>
                    @endif
					
					<div id="dialog{!! $item->masv !!}" title="Chi tiết" style="display:none">
						<table width="100%">
							<tr>
								<td width="100%"><b>Ngày vắng điểm danh</b></td>
							</tr>
							<?php 
							foreach ($results as $v){
								?>
							<tr>
								<td><?php echo $v->ngaynghi;?></td>
							</tr>
							<?php
							}
							?>
						</table>
					</div>
                  </div>
                </td>
				<td>
				
                  
                  Lần nghỉ:
                  <span id="{!! $item->masv !!}" style="cursor:pointer; line-height:inherit" class="dialog_link {!! $item->masv !!}-solannghi">
                    @if( $item->lannghi >=3 )
                      <b><code style="color: red"> {!! $item->lannghi !!} </code> Chi tiết</b>
                    @elseif( $item->lannghi >=1 )
                      <b><code style="color: orange"> {!! $item->lannghi !!} </code> Chi tiết</b>
                    @elseif( $item->lannghi == 0 ) 0
                    @else <b> {!! $item->lannghi !!} Chi tiết</b>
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
				<td>
					<?php echo $item->ghichu;?>
				</td>
				
				</tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script type="text/javascript">
  
      $('.co-mat-btn').click(function () {
          // lấy id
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
          var idlophp = "{!! $lophp['id'] !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;
		  
              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_vatmat') }}",
                  data:{'masv':idHocSinh,'idlop':idlophp},
                  success: function (data) {
					  
                      $('.' + idHocSinh + '-vang-btn').show();
                      $('.' + idHocSinh + '-co-mat-btn').hide();
                      if(solannghi >= 3)
                          $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                      else
                          $('.' + idHocSinh + '-solannghi').text(solannghi);
					  $("#loading").hide();
                  }
              });
			  
			  dem(-1);
			  
      });

      $('.vang-btn').click(function () {
		  $("#loading").show();
		  
		  email_vang = $("#allmail_vang").val();
		  
		  email_vang = email_vang.replace($(this).data('email'), "");
		  email_vang = email_vang.replace(", ,", "");
		  
		  email_vang = email_vang.replace(/\r?\n/g, "<br />");
		  $("#allmail_vang").val(email_vang);
		  $("#href_vang").attr("href", "https://mail.google.com/mail/?view=cm&fs=1&tf=1&su=<?php echo $title_vang;?>&to="+email_vang);
			
			
			
          idHocSinh = $(this).data('id');
		  
          var idlophp = "{!! $lophp['id'] !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi - 1;

		  
			
          $.ajax({
              type: "GET",
              url: "{{ url('save_check_comat') }}",
              data:{'masv':idHocSinh,'idlop':idlophp},
              success: function (data) {
				  
                  $('.' + idHocSinh + '-vang-btn').hide();
                  $('.' + idHocSinh + '-co-mat-btn').show();
                  if(solannghi >= 3)
                      $('.' + idHocSinh + '-solannghi').text(solannghi).css({color:"red"});
                  else
                      $('.' + idHocSinh + '-solannghi').text(solannghi);
				  $("#loading").hide();
              }
          });
		  dem(1);
      });
	  
	  function dem(count){
		  
		  $(".co-mat-btn").each(function( index ) {
			  if ($(this).css('display') == "inline-block"){
				  count++;
			  }
			});
			
			$("#total").html(count);
		
	  } 
	  function didongdu(){
		  
		  idHocSinh = $("#daydu").html();
		  
		  var idlophp = "{!! $lophp['id'] !!}";
          solannghi = parseInt($('.' + idHocSinh + '-solannghi').text());
          solannghi = solannghi + 1;

          // gọi ajax làm gì đó
              $.ajax({
                  type: "GET",
                  url: "{{ url('save_check_vatmat') }}",
                  data:{'masv':idHocSinh,'idlop':idlophp, 'trangthai': 1},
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
			dem(0);
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 $(".ui-dialog").remove();
					 masv = $(this).attr("id");
					 $('#dialog'+masv).dialog();
					return false;
				 }
		});
		});
		
		
	 
  </script>
	<div style="text-align:center">
		Tổng sinh viên có mặt hôm nay <b><?php echo date('d/m/Y');?></b> là: <span onclick="dem()" id="total" style="font-size:18px"></span> sinh viên
		<br/>
		<button onclick="didongdu()" type="button" style="padding:10px" class="btn btn-success">Trường hợp Lớp không vắng ai, GV vui lòng click vào đây </button>
	</div>
	
	<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
<!-- /page content -->
@stop