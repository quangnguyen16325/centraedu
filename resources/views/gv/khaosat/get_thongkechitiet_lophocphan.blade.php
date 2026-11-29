@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $namhoc3 = "";
  
 
  ?>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-7">
			<h2>Thống kê khảo sát lớp học phần
			</div>
			<div class="col-md-5 row">
			
							@foreach ($namhoc as $item)
							<?php
						    if (isset($nhHienhanh['id']) == $item['id']) {
								$e = "selected";
								$namhoc3 = $item["nambatdau"]."-".$item["namketthuc"];
							}
						   ?>
						  @endforeach
					
				
				
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		<hr/>
		<style>  
	th, td {
	  padding: 15px;
	}
	</style>  
	
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script> 
	<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script> 
<script>
$(document).ready(function() {
    $('#diemd').DataTable( {
        dom: 'Bfrtip',
        buttons: [
           'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );
</script>
		<table id="diemd"  class="table-striped jambo_table bulk_action">
		<thead>
          <tr>
            <th colspan="3">
			<h3>KẾT QUẢ KHẢO SÁT SINH VIÊN VỀ LỚP HỌC PHẦN</h3>
			</th>
           
          </tr>
          </thead>
			<tr>
				<td colspan="3">
				
		Học kì: <b><?php echo $nhHienhanh["hocky"];?></b> &nbsp;&nbsp;&nbsp;Năm học:  <b><?php echo $namhoc3;?></b><br/>
		Họ và tên giảng viên:	<b><?php echo $dsLophp[0]->chucdanh.". ". $dsLophp[0]->hodem." ".$dsLophp[0]->ten;?></b><br/>
		Lớp học phần: <b><?php echo $dsLophp[0]->tenlop ;?></b><br/>
		
		  <?php
		  
		// 1189
		$thongkesv_dn = DB::select("SELECT DISTINCT(masv) AS masv FROM khaosat_traloi WHERE idlop =".$req->id);
		$thongke = null;
		$sv = "";
		
		if (count($thongkesv_dn)>0){
			
			foreach($thongkesv_dn as $n){
				$sv .= "'".$n->masv."',";
			}
			$sv = substr($sv, 0, -1);
			
			
			if ($sv && $sv != ""){
				
				
				$thongke = $sv ? DB::select("SELECT * FROM khaosat_traloi WHERE masv IN ($sv) AND idlop =".$req->id) : null;

			}
		
			$thongkesv = DB::select("SELECT COUNT(*) AS count FROM table_svlophocphan WHERE trangthai = 0 AND idlop =".$req->id);
			$diemtongtatca = 0;
			$countsv = 0;
			$trungbinh = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0, 0);
			$masv = array();
			$tluan = array();
			if (count($thongke) > 0)
			foreach ($thongke as $t){
				if (!in_array($t->masv, $masv)){
					$masv[] = $t->masv;
				}else{
					continue;
				}
				
				$countsv++;
				$diemtb = 0;
				$traloi = $t->traloi;
				$diem = explode(",", $traloi);


				
				$tluan[] = $t->tuluan;
				if (count($diem) <10) continue;
				$trungbinh[0] += $diem[0];
				$trungbinh[1] += $diem[1];
				$trungbinh[2] += $diem[2];
				$trungbinh[3] += $diem[3];
				$trungbinh[4] += $diem[4];
				$trungbinh[5] += $diem[5];
				$trungbinh[6] += $diem[6];
				$trungbinh[7] += $diem[7];
				$trungbinh[8] += $diem[8];
				$trungbinh[9] += $diem[9];
				$trungbinh[10] += $diem[10];
				$trungbinh[11] += $diem[11];
				$trungbinh[12] += $diem[12];
				$trungbinh[13] += $diem[13];
				$trungbinh[14] += $diem[14];
				$trungbinh[15] += $diem[15];
				$trungbinh[16] += $diem[16];
				$count = 0;
				foreach ($diem as $diemchitiet){
					$count++;
					$diemtb+=$diemchitiet;
				}
				
				$diemtong = $diemtb/$count;
				$diemtongtatca+=$diemtong;
			}
		
		if ($countsv == 0) return;
		$diemtotal = $diemtongtatca / $countsv;
		//echo $diemtotal;
		$diemtb2 = 0;
		for ($ii=0; $ii<17;$ii++){
			$diemtb2 += $trungbinh[$ii]/$countsv;
		}
		
		?>
		
Số SV:				<b><?php 
$tam2 = $countsv > $thongkesv[0]->count ? $thongkesv[0]->count : $countsv;
echo $tam2 ."/".$thongkesv[0]->count;?></b>		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tỉ lệ khảo sát:			<b><?php 
		if ($thongkesv[0]->count != 0){
			$tam = round(($countsv/$thongkesv[0]->count)*100, 2);
				echo $tam > 100 ? 100 : $tam;
		}
		?>	</b>		<br/>
		
Điểm đánh giá trung bình đối với giảng viên (Trung bình cộng điểm TB các học phần GV đó giảng dạy trong học kì): <b>
	<?php
	
		if (session()->get('emailkhaothi') != ""){
			
			$ds_lophp_gv = DB::select("SELECT a.* from table_khaosat_lophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND id_gv = ".$dsLophp[0]->gv_id. " AND b.namhoc = ".$dsLophp[0]->namhoc. " AND b.hocky = ".$dsLophp[0]->hocky );
		}else{
			$ds_lophp_gv = DB::select("SELECT a.* from table_khaosat_lophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND id_gv = ".$ttGv->id. " AND b.namhoc = ".$dsLophp[0]->namhoc. " AND b.hocky = ".$dsLophp[0]->hocky );
		}
		
		$tongtong = 0;
		foreach ($ds_lophp_gv as $r){
			$tongtong+=$r->diemtrungbinh;
		}
		if ( count($ds_lophp_gv) != 0){
			echo round($tongtong / count($ds_lophp_gv), 2);
		}else{ 
			echo "";
		}
	?></b>

						<br/>
Thứ tự xếp hạng đánh giá lớp học phần:						<br/>
				</td>
			</tr>
			<tr style="font-weight:bold;">
				<td width="1px">STT</td>
				<td>Nội dung tiêu chí</td>
				<td align="center">Điểm TB</td>
			</tr>
			
			
			<tr>
				<td colspan="2"><b>Điểm đánh giá trung bình đối với lớp học phần:(trung bình cộng điểm từ 1 đến 17)	</b></td>
				<td align="center"><b style="color: #008000"><?php echo round($diemtb2 / 17, 2);?> / 5</b></td>
			</tr>
			<tr>
				<td><b>I</b></td>
				<td colspan="2"><b>Thông tin về học phần</b>
				</td>
			</tr>
				
<tr><td>1</td><td>	Giảng viên trình bày rõ ràng mục tiêu, phương pháp học tập, kiểm tra, đánh giá học phần	</td><td align="center"><?php echo round($trungbinh[0]/$countsv, 2);?></td></tr>
<tr><td>2</td><td>		Giảng viên trình bày rõ ràng những yêu cầu về năng lực (khả năng) của sinh viên cần phải đạt được sau khi kết thúc học phần	</td><td align="center"><?php echo round($trungbinh[1]/$countsv, 2);?></td></tr>
<tr><td>3</td><td>		Học phần có giáo trình/bài giảng, tài liệu tham khảo đầy đủ	</td><td align="center"><?php echo round($trungbinh[2]/$countsv, 2);?></td></tr>
<tr><td>4</td><td>		Giáo trình/bài giảng của học phần được biên soạn rõ ràng và phù hợp với mục tiêu của học phần	</td><td align="center"><?php echo round($trungbinh[3]/$countsv, 2);?></td></tr>
<tr><td><b>II</b></td><td><b>		Hoạt động giảng dạy	</b></td><td></td></tr>
<tr><td>5</td><td>		Giảng viên đảm bảo giờ lên lớp, nội dung và kế hoạch giảng dạy 	</td><td align="center"><?php echo round($trungbinh[4]/$countsv, 2);?></td></tr>
<tr><td>6</td><td>		Giảng viên sử dụng thời gian trên lớp hiệu quả       	</td><td align="center"><?php echo round($trungbinh[5]/$countsv, 2);?></td></tr>
<tr><td>7</td><td>		Giảng viên giải thích về ý nghĩa và khả năng ứng dụng của kiến thức liên quan đến học phần  	</td><td align="center"><?php echo round($trungbinh[6]/$countsv, 2);?></td></tr>
<tr><td>8</td><td>		Giảng viên thể hiện sự nhiệt tình, tạo điều kiện thuận lợi để  sinh viên tiếp xúc, trao đổi.	</td><td align="center"><?php echo round($trungbinh[7]/$countsv, 2);?></td></tr>
<tr><td>9</td><td>		Giảng viên khuyến khích suy nghĩ độc lập và ý kiến phản biện của sinh viên, khơi dậy sự thích thú, sự động não của người học	</td><td align="center"><?php echo round($trungbinh[8]/$countsv, 2);?></td></tr>
<tr><td>10</td><td>		Giảng viên khuyến khích sự hợp tác thông qua làm việc nhóm, tạo nhiều cơ hội để sinh viên học thông qua các hoạt động.	</td><td align="center"><?php echo round($trungbinh[9]/$countsv, 2);?></td></tr>
<tr><td>11</td><td>		Giảng viên giải đáp kịp thời và thỏa đáng những yêu cầu, vướng mắc của sinh viên trong và ngoài giờ lên lớp.	</td><td align="center"><?php echo round($trungbinh[10]/$countsv, 2);?></td></tr>
<tr><td>12</td><td>		Giảng viên công bằng và hợp lý trong việc kiểm tra, đánh giá thường xuyên việc học tập của sinh viên	</td><td align="center"><?php echo round($trungbinh[11]/$countsv, 2);?></td></tr>
<tr><td>13</td><td>		Giảng viên trình bày nội dung học phần rõ ràng, dễ hiểu và lôi cuốn 	</td><td align="center"><?php echo round($trungbinh[12]/$countsv, 2);?></td></tr>
<tr><td>14</td><td>		Giảng viên sử dụng thiết bị, phương tiện hỗ trợ phù hợp để làm tăng hiệu quả giảng dạy	</td><td align="center"><?php echo round($trungbinh[13]/$countsv, 2);?></td></tr>
<tr><td>15</td><td>		Giảng viên thể hiện tốt tác phong, ứng xử sư phạm	</td><td align="center"><?php echo round($trungbinh[14]/$countsv, 2);?></td></tr>
<tr><td>16</td><td>		Anh/chị hài lòng với phương pháp giảng dạy của giảng viên	</td><td align="center"><?php echo round($trungbinh[15]/$countsv, 2);?></td></tr>
<tr><td>17</td><td>		Anh/chị hài lòng với phương pháp kiểm tra, đánh giá thường xuyên của giảng viên</td><td align="center"><?php echo round($trungbinh[16]/$countsv, 2);?></td></tr>	
<tr>
	<td colspan="2">
<h3>Các đề xuất cải tiến chất lượng:	</h3>
</td>
</tr>

		<tr>
	<td colspan="2">
<b>a	Về nội dung, cấu trúc của học phần: (độ khó; sự cần thiết; phân phối thời gian , …)</b>
	<?php
				if ($tluan != null && count($tluan) > 0) {
					foreach ($tluan as $tl){
						$tl = explode("][", $tl);
						if ($tl != null && count($tl) > 0) {
							if ($tl[0] != "") echo "<br/>- ". $tl[0];
						}
						
					}
					
				}
		?>
		</td>
</tr>
		<tr>
	<td colspan="2">
<b>b.	Về giáo trình, tài liệu phục vụ học phần (có đầy đủ, rõ ràng, phù hợp không; có dễ dàng tìm thấy trong thư viện hoặc từ nguồn khác không; có kịp thời cho việc chuẩn bị, ôn tập không,...)</b>
	
	<?php
				if ($tluan != null && count($tluan) > 0) {
					foreach ($tluan as $tl){
						$tl = explode("][", $tl);
						if ($tl != null && count($tl) > 1) {
							if ($tl[1] != "") echo "<br/>- ". $tl[1];
						}
						
					}
					
				}
		?>
		</td>
</tr>
		<tr>
	<td colspan="2">
<b>c.	Về hoạt động giảng dạy của giảng viên (sự hấp dẫn, rõ ràng trong truyền đạt; sự hợp lý, công bằng trong kiểm tra, đánh giá; sự nhiệt tình và thân thiện; ưu điểm nổi bật của giảng viên,....)</b>
	
	<?php
				if ($tluan != null && count($tluan) > 0) {
					foreach ($tluan as $tl){
						$tl = explode("][", $tl);
						if ($tl != null && count($tl) > 2) {
							if ($tl[2] != "") echo "<br/>- ". $tl[2];
						}
						
					}
					
				}
		?></td>
</tr>
		<tr>
	<td colspan="2">
<b>d.Về cơ sở vật chất phục vụ dạy và học (điều kiện phòng học; chất lượng trang thiết bị trong phòng; hiệu quả đáp ứng của cán bộ phục vụ,…)</b>
<?php
				if ($tluan != null && count($tluan) > 0) {
					foreach ($tluan as $tl){
						$tl = explode("][", $tl);
						if ($tl != null && count($tl) > 3) {
							if ($tl[3] != "") echo "<br/>- ". $tl[3];
						}
						
					}
					
				}
		?>
		</td>
</tr>
		</table>
      
		
		<?php
		}else{
			echo("Khảo sát chưa được tiến hành, vui lòng quay lại sau");
		}
		?>
      </div>
    </div>
  </div>

  <script type="text/javascript">

  
const MIN_RANDOM = 1000;
const MAX_RANDOM = 2000;
const RANDOM_STEP = 102;

function generateRandom(min, max, step) {
  const randomNum = min + Math.random() * (max - min);
  return Math.round(randomNum / step) * step;
}
function checklai(){
	  $(".loadinglai2").each(function(i){
        $(this).parent().click();
    });
	$(".loadinglai2").each(function(i){
        $(this).parent().click();
    });
	$(".loadinglai3").each(function(i){
        $(this).parent().click();
    });
	
	
}

		ii1=0;
		ii2=0;
		ii3=0;
		size1 = 0;
		size2 = 0;
		size3 = 0;
		next = false;
		var interval = null;
		 function startall(a){
			 $(a).hide();
			 size1 = $(".check3").size();
			 size2 = $(".check2").size();
			 size3 = $(".check1").size();
			 interval1 = setInterval(chay1,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
			 
			 
		 }
		 
		 function chay1(){
			 if (ii1 > size1) {
				 interval2 = setInterval(chay2,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
				 clearInterval(interval1);
				 return;
			 }
			 
			 $(".check3").eq(ii1).click();
			 ii1++;
		 }
		 function chay2(){
			 if (ii2 > size2) {
				 interval3 = setInterval(chay3,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
				 clearInterval(interval2);
				 return;
			 }
			 
			 $(".check2").eq(ii2).click();
			 ii2++;
		 }
		 function chay3(){
			 if (ii3 > size3) {
				 
				 clearInterval(interval3);
				 return;
			 }
			 
			 $(".check1").eq(ii3).click();
			 ii3++;
		 }
		 
		 
		 
   function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(2), td:nth-child(3)').each(function() {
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
		
function updateNote(id){
	 $("#loading").show();
	
	

		var url = "{{ url('save_note_khaothi') }}";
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
		SummerizeTable(".table");
			$( ".check1" ).click(function() {
			  link = $(this).data("link");
			  id = $(this).data("id");
			  $("#loading1_"+id).find("img").addClass("loadinglai1");
			  $("#loading1_"+id).show();
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading1_"+id).html(data);
				  }
				});
			});
			
			$( ".loading1" ).click(function() {
				
			  link = $(this).parent().find("button").data("link");
			  id = $(this).parent().find("button").data("id");
			  
			  $("#loading1_"+id).show();
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading1_"+id).html(data);
				  }
				});
			});
			$( ".loading2" ).click(function() {
				
			  link = $(this).parent().find("button").data("link");
			  id = $(this).parent().find("button").data("id");
			  
			  $("#loading2_"+id).show();
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading2_"+id).html(data);
				  }
				});
			});
			
			
			$( ".loading3" ).click(function() {
				
			  link = $(this).parent().find("button").data("link");
			  id = $(this).parent().find("button").data("id");
			  
			  $("#loading3_"+id).show();
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading3_"+id).html(data);
				  }
				});
			});
			
			
			
			

			$( ".check2" ).click(function() {
			  link = $(this).data("link");
			  id = $(this).data("id");
			  $("#loading2_"+id).show();
			  $("#loading2_"+id).find("img").addClass("loadinglai2");
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading2_"+id).html(data);
				  }
				});
			});

			$( ".check3" ).click(function() {
			  link = $(this).data("link");
			  id = $(this).data("id");
			  $("#loading3_"+id).show();
			  $("#loading3_"+id).find("img").addClass("loadinglai3");
			  $.get( link, function( data ) {
				  if (data != ""){
					  $("#loading3_"+id).html(data);
				  }
				});
			});

			
      $(document).ready(function(){
		  $('.btnclick').click();
          $('.tim').click(function(){
              var thu = $(".thu").val();
              var hocky = $(".hocky").val();
              var namhoc = $(".namhoc").val();
              var sapxep = $(".sapxep").val();
              
			  window.location.href = "/khaothi/danh-sach-lopHP?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		 
      });
  </script>
<img id="loading" src="<?php echo env('CDN_URL');?>/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
  <!-- /top tiles -->
<!-- /page content -->
@stop