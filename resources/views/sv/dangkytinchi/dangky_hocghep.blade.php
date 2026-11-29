@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Đăng ký học ghép
		</h2>
		<button style="display:none" data-toggle="modal" data-target="#myChoice" type="button" class="btnView btn-light">Xem</button>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		
<script>
$(document).ready(function () {
	$('.xem').click(function () {
		
		event.preventDefault();
		this.blur(); 
		
		$(".modal-body").html("<img src='<?php echo env('CDN_URL');?>/images/popup/loading.gif' style='width:64px;z-index:1000;margin-left:50%' />");
		idhocphan = $(this).data("id");
		
		$(".btnView").click();
		$.get("/sv/tin-chi-xem-chi-tiet?caithien=1&id="+idhocphan, function(html) {
			
			$(".modal-body").html(html);
	    });
	});
	  
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         id = $(this).attr("id");
		 $('#dialog'+id).dialog({width: 600});
        return false;
    });
});
</script>
<style>
.ui-dialog {min-width: 700px }
@media (max-width: 768px){
	.modal-body {padding:1px !important; overflow: scroll;}
	.modal-dialog {
		width: 100% !important;
		margin: 30px auto;
	}
}
</style>
	<div class="Khaosat">
		<?php
		if (count($dot) == 0){
			?>
			<h2>Hiện chưa có đợt mở đăng ký học lại - học cải thiện trong học kỳ này</h2>
			
			<hr/>
			- Để có cơ sở tổ chức các lớp học phần, Phòng đào tạo sẽ thường xuyên thông báo về việc khảo sát nhu cầu học của sinh viên muốn học lại, học ghép, học cải thiện, học vượt.<br/>- Sinh viên có nhu cầu thường xuyên theo dõi thông báo <a style="font-weight:bold; color: #000" href="//daotao.vku.udn.vn/sv/khao-sat-mo-lop">khảo sát mở lớp học phần</a> của nhà trường.
			<?php
		}else{

		?>
        <h2>Thời gian cho phép đăng ký học ghép từ ngày 
		<?php 
		$createdAt = Carbon::parse($dot[0]->ngaybatdau);
		echo $createdAt->format('d/m/Y H:i'); ?> - 
		<?php
		$createdAt = Carbon::parse($dot[0]->ngayketthuc);

		echo $createdAt->format('d/m/Y H:i'); ?></h2>
        
        <table  class="table table-striped jambo_table bulk_action">
            <tr><td></td>
                <td>Thời gian bắt đầu đăng ký: <span class="fa fa-fw fa-calendar"></span><b><?php 
		$createdAt = Carbon::parse($dot[0]->ngaybatdau);
		echo $createdAt->format('d/m/Y H:i'); ?></td>
            </tr>
            <tr>
                <td>Học kỳ:  <?php echo $nhHienhanh->hocky;?></b></td>
                <td>Thời gian kết thúc đăng ký: <span class="fa fa-fw fa-calendar"></span><b><?php
		$createdAt = Carbon::parse($dot[0]->ngayketthuc);

		echo $createdAt->format('d/m/Y H:i'); ?></b></td>
            </tr>
            
            
        </table>
		
		<div class="alert alert-success" role="alert" style="background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
			
		
		<table class="dkbs table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th class="hidden-xs" style="width: 40px;">STT</th>
				<th style="width: 10%;">Yêu cầu</th>
				<th class="hidden-xs"  style="width: 10%;">Mã học phần</th>
				<th width="30%">Tên học phần</th>
				<th style="width: 10%;">Giảng viên</th>
				<th style="width: 10%;">Số tín chỉ</th>
				<th style="width: 20%;">TKB</th>
				<th style="width: 20%;">Tùy chọn</th>
			</tr>
			</thead>
			<tbody>
			<script>
					function sortTable() {
					  var table, rows, switching, i, x, y, shouldSwitch;
					  table = document.getElementById("total_hp");
					  switching = true;
					  /* Make a loop that will continue until
					  no switching has been done: */
					  while (switching) {
						// Start by saying: no switching is done:
						switching = false;
						rows = table.rows;
						/* Loop through all table rows (except the
						first, which contains table headers): */
						for (i = 1; i < (rows.length - 1); i++) {
						  // Start by saying there should be no switching:
						  shouldSwitch = false;
						  /* Get the two elements you want to compare,
						  one from current row and one from the next: */
						  x = rows[i].getElementsByTagName("TD")[4];
						  y = rows[i + 1].getElementsByTagName("TD")[4];
						  
						  // Check if the two rows should switch place:
						  if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
							// If so, mark as a switch and break the loop:
							shouldSwitch = true;
							break;
						  }
						}
						if (shouldSwitch) {
						  /* If a switch has been marked, make the switch
						  and mark that a switch has been done: */
						  
						  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
						  switching = true;
						}
					  }
					}
					
					</script>
			<?php
			$i=0;
			$total_tc = 0;
		   foreach ($khao_sat_chitiet as $ks){
			   
					?>
				<tr>
				<td class="hidden-xs"  style="vertical-align:middle">
				<?php 
				if ($ks->lhp_id == ""){
				echo ++$i;
				}else{
					echo $i;
				}
				?>
				
				</td>
				<td style="vertical-align:middle">Học cải thiện, học ghép</td>
				<td class="hidden-xs" style="vertical-align:middle"><?php echo $ks->mahocphan;?></td>
				<td style="vertical-align:middle"><?php echo $ks->tenlop;?></td>
				<td style="vertical-align:middle"> <?php echo $ks->chucdanh." ".$ks->hodem." ".$ks->ten;?></td>
				<td style="vertical-align:middle"><?php echo $ks->soTC;?></td>
				<td><?php echo $ks->thu." | Tiết ".$ks->tiet." | ".$ks->tuan?></td>
				<td>
				<?php
				if ($ks->lhp_id == ""){
					$time = strtotime($dot[0]->ngayketthuc);
					if (time() < $time || session()->get("emailadmin") != ""){
				?>
				<a onclick="return confirm('Bạn có chắc chắn muốn xóa học phần <?php echo $ks->tenlop;?> không')" href="/sv/xoa-dang-ky-tung-lophp?caithien=1&id=<?php echo $ks->bid;?>"><button class="btn btn-warning">Hủy</button></a>
				<?php
					}
				}
				?>
				</td>
				</tr>
		   <?php 
			$total_tc +=$ks->soTC;
		   } ?>
		   
		  
			</tbody>
		</table>
		</div>
		<div class="modal fade" id="myChoice" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" style="width:70%" role="document">
			<div class="modal-content">
			  <div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">DANH SÁCH CÁC LỚP HỌC PHẦN HỌC GHÉP, CẢI THIỆN</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
			  <div class="modal-body">
			   
			  </div>
			
			  
			</div>
		  </div>
		</div>
        <h2 class="title-khaosat"><span class="fa fa-fw fa-th-list"></span> Danh sách học phần đang mở lớp!</h2>
		
		
        <?php
		
		if ( time() - strtotime($dot[0]->ngayketthuc) > 0 && session()->get("emailadmin") == ""){
			
				echo "Đã hết thời hạn đăng ký học ghép, học cải thiện";
			
		}else{
		
		
        //$total_ = round(count($chuongtrinh) / 2,0);
		$total = 77;
        ?>
        </ul>
        <div id="thongbao">
           
               <table id="total_hp" class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th class="hidden-xs" style="width: 40px;"><div style="">STT</div></th>
                        <th class="hidden-xs" style="width: 10%;"><div style="">Mã học phần</div></th>
                        <th align="center" width="30%"><div style="">Tên học phần</div></th>
                        <th class="hidden-xs" align="center" style="width: 5%;"><div style="text-align:center">Số tín chỉ</div></th>
                        <th align="center" style="width: 20%;"><div style="text-align:center">Trạng thái</div></th>
                         <th align="center" style="width: 8%"><div style="text-align:center">Điểm<br/>(nếu đã học)</div></th>
						 
                         
                        <th align="center" style="width: 20%;"><div style="text-align:center">Đăng ký <br/>học ghép</div></th>
                    </tr>
                    </thead>
                    <?php
					$ii=0;
					
                   foreach ($dsLophp as $h){
					   /*
					   if ($h->trangthai != "A" && $h->trangthai != "B" && $h->trangthai != "C" && $h->trangthai != "D" && $h->trangthai != "F" ){
						   continue;
						}
						*/
						if ($h->mahocphan == "" ){
							continue;
						}
					
					  //NEU LA LOP SINH HOAT HOAC SEMINAR
					  if ($h->id == 166 || $h->id == 167) continue;
					  
					  //NEU CAC LOP CHUA MO
						 $tinhtranglop = DB::select("SELECT id FROM table_lophocphan WHERE id_hocphan=? AND namhoc = ? AND hocky = ?", [$h->id, $nhHienhanh->id, $nhHienhanh->hocky]);
						 if  (count($tinhtranglop) == 0) continue;
						 
						 //NEU CAC MON DANG HOC
						 if ($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id) continue;
						 
						 //NEU KHAC KHUNG CHUONG TRINH
						 if ($h->namhoc == 0) continue;
						 $ii++;
								
                            ?>
						
                            <tr class="hk"<?php
							
							 
							?>>
                                 <td class="hidden-xs" > <?php echo $ii;?>  </td>
								 <td class="hidden-xs" ><?php echo $h->mahocphan;?> </td>
								 <td title="<?php echo $h->id;?>"><?php echo $h->tenhocphan;?></td>  
								 <td class="hidden-xs" align="center"><?php echo $h->soTC;?> TC</td>  
								 <td align="center">
								 <?php
								
									 $danghoc = true; 
									if ($h->hocky == $nhHienhanh->hocky && $h->namhoc == $nhHienhanh->id){
										echo "<span class='a' style='color: #008000'><b><span class='hidden-xs'>Đang học </span>";
										foreach($namhoc as $n){
											if ($n['id'] == $h->namhoc){
												echo "HK".$h->hocky."/".$n['nambatdau']."-".$n['namketthuc'];
												
											}
												
										}
										echo "</b></span>";
									}else{
										//CHƯA HỌC
										if ($h->namhoc == 0){
											echo "<span class='a' style='color: #000; font-style:italic'>Đợi</span>";
										}else{
											// ĐÃ HỌC
											echo "<span class='a' style='color: #000'><b><span class='hidden-xs'>Đã học </span>";
											foreach($namhoc as $n){
												if ($n['id'] == $h->namhoc){
													echo "HK".$h->hocky."/".$n['nambatdau']."-".$n['namketthuc'];
													break;
												}
											}
											echo "</b></span>"; 
										}
									}
								 ?>
								 </td>
								
								 
								<td align="center">
								 <?php 
									$danghoc = false;
									
									if ($h->trangthai == ""){
										
										//NHAP MON KY NANG MEM, DO AN, DE AN
										
										$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
									
										$doan_value = explode(",",$doan->values);
										if (!in_array($h->id, $doan_value)){
										}else{
											$diem_doan = DB::select("SELECT a.*, b.trangthai AS locked FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.hocphan_id=? AND  a.masv = ? AND b.lhp_id != '' ", [$h->id, $ttSv->masv]);
											
											if (count($diem_doan) > 0){
												//NEU MA QUA 1 HOC KY (TRU TRUONG HOP LA CHUA NHAP DIEM)
												if ($diem_doan[0]->locked == 1){
													$h->trangthai = $diem_doan[0]->diemchu ? $diem_doan[0]->diemchu : "F";
												}
											}
										}
									
									}
									
									if ($h->trangthai == "0"){
										
									}else{
										switch($h->trangthai){
											case "F" : echo "<span class='e' style='color: red'><b>F</b></span> (Nợ)"; break;
											case "D" : echo "<span class='f' style='color: red'><b>D</b></span>"; break;
											case "C" : echo "<span class='d' style='color: orange'><b>C</b></span>"; break;
											case "B" : echo "<span class='c' style='color: blue'><b>B</b></span>"; break;
											case "A" : echo "<span class='b' style='color: green'><b>A</b></span>"; break;
											case "E" : default: $h->trangthai; break;
										}
									}
									
									
									?></td>
									
								<td align="center">
								<?php
								//echo "SELECT * FROM table_svlophocphan WHERE masv=? AND hocphan_id = ".  $h->id;
								$cochua = DB::select("SELECT a.id FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv=? AND a.hocphan_id = ? AND a.trangthai = 0  AND b.lhp_id is null", [$ttSv->masv, $h->id]);
								
								if (count($cochua) > 0){
									
									$time_kt = strtotime($dot[0]->ngayketthuc);
									$time_bd = strtotime($dot[0]->ngaybatdau);
									if ((time() >= $time_bd &&  time() <= $time_kt) || session()->get("emailadmin") != ""){
			
								?>
								<button data-id="<?php echo $h->id;?>" class="xem btn btn-success">
								
								Xem</button>
								<?php 
									}else{
										echo "Chờ mở đăng ký";
									}
								} ?>
								</td>
                               </tr>
                       <?php
				   }
					?>				
                        
                      
                </table>
        
        </div>
		
		
        <?php
				   }
		}
				   ?>
		
    </div>
	
        
<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
	   function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(4),  td:nth-child(5), td:nth-child(6) ').each(function() {
			  var $this = $(this);
			  var col = $this.index();
			  var html = $this.html();
			  var row = $(this).parent()[0].rowIndex; 
			  var span = 1;
			  var cell_above = $($this.parent().prev().children()[col]);

			  // look for cells one above another with the same text
			  while (cell_above.html() === html) { // if the text is the same
				span += 1; // increase the span
				cell_above_old = cell_above; // store this cell
				cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
			  }

			  // if there are at least two columns with the same value, 
			  // set a new span to the first and hide the other
			  if (span > 1) {
				// console.log(span);
				$(cell_above_old).attr('rowspan', span);
				$this.hide();
			  }
			  
			});
		  });
		}

		
(function ($) {
				SummerizeTable(".dkbs");
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
</style>
</div>
</div>
</div>

  <div id="fb-root"></div>
      <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v8.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>

      <!-- Your Chat Plugin code -->
      <div class="fb-customerchat"
        attribution=setup_tool
        page_id="386727651879763"
  logged_in_greeting="Phòng Đào tạo có thể giúp gì về việc đăng ký học ghép cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay"
  logged_out_greeting="Phòng Đào tạo có thể giúp gì về việc đăng ký học ghép cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay">
      </div>	
  <!-- /top tiles -->
<!-- /page content -->
@stop