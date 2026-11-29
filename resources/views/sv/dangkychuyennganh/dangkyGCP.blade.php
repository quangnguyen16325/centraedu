@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        
		
	<div class="DangKy">
        
       
<style>
<?php

if (strpos($ttSv->masv, '20BA') !== false) {
	?>
	.qtkd {display:none}
	<?php
}
?>
	option {font-weight:bold; color: #008000; font-size:15px;}
	option:disabled {
	  font-style: italic; color: #000;font-size:13px;
	}
</style>	
<div class="container">
<div class="alert alert-success">
		  <strong>Các ưu điểm khi tham gia chương trình GCP:</strong> 
		</div>

	<ul>
	<li>Tất cả sinh viên có kết quả xếp loại học tập từ loại Giỏi trở lên được cấp học bổng khuyến khích học tập theo quy định.</li>
<li>Trường hợp sinh viên có xếp loại học tập đạt loại khá nhưng không được cấp học bổng khuyến khích học tập thì hỗ trợ tài chính tương đương 50% học phí.</li>
<li>Sinh viên được đào tạo tăng cường tiếng Anh thông qua việc bổ sung các học phần tiếng Anh chuyên ngành và giảng dạy các học phần chuyên môn bằng tiếng Anh;</li>

<li>Được tạo điều kiện, hỗ trợ nghiên cứu khoa học, tham gia các câu lạc bộ chuyên môn, các cuộc thi sinh viên giỏi, cuộc thi về ý tưởng sáng tạo, khởi nghiệp và tham gia các chương trình hợp tác đào tạo quốc tế của Nhà trường như chương trình trao đổi sinh viên (chương trình 2+2, 2+3, 3+1…), chương trình thực tập sinh quốc tế;</li>

<li>Sau khi tốt nghiệp sinh viên được tư vấn, hỗ trợ giới thiệu việc làm tại những doanh nghiệp, tập đoàn lớn có hợp tác đào tạo với Nhà trường;</li>

<li>Giảng viên giảng dạy được đào tạo đại học, thạc sỹ, tiến sỹ toàn thời gian ở nước ngoài, có trình độ chuyên môn cao, có kinh nghiệm, uy tín trong giảng dạy và nghiên cứu khoa học;</li>

<li>Tài liệu học tập và tham khảo bằng Tiếng Anh, cung cấp miễn phí.</li>
</ul>
<hr/>
<br/>
	<div class="">
	<center><h2>ĐƠN ĐĂNG KÝ HỌC CHƯƠNG TRÌNH ĐÀO TẠO KỸ SƯ/CỬ NHÂN TOÀN CẦU (GCP)</h2></center>
	<div>
	<br/>
	<hr/>
	Kính gửi:
<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Hiệu trưởng Trường Đại học CNTT&TT Việt - Hàn;<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Phòng Đào tạo;<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Khoa <?php
	if (strpos($ttSv->masv, '20IT') !== false) {
		echo "Khoa học máy tính";
	}else{
		echo "Kinh tế số và Thương mại điện tử";
	}

?>;<br/><br/><hr/>

	<?php
	
	$tt = DB::select("SELECT b.*, c.* FROM table_sinhvien AS a, table_lopsh AS b, table_nganh AS c WHERE a.masv = ? AND a.lopsh_id = b.id AND a.nganh_id = c.id", [$ttSv->masv]);
	
	?>
	Em đã trúng tuyển đại học và đã nhập học vào Trường năm 2020, với thông tin như sau: <br/>
	- Ngành trúng tuyển: <b><?php echo $tt[0]->tennganh;?></b>
	<br/>
	- Lớp: <b><?php echo $tt[0]->tenlop;?></b>
	<hr/>
	<br/>
	Theo thông báo của Hiệu trưởng Trường Đại học CNTT&TT Việt - Hàn về việc đăng ký học chương trình đào tạo kỹ sư/cử nhân toàn cầu (GCP), nay em làm Đơn này để đăng ký theo học chương trình đào tạo GCP của Nhà trường
	
	
	</div>
	
	<form action="" method="POST">
	<input type="hidden" name="_token" value="{!! csrf_token() !!}" >
					
	<div class="row">
	<div class="">&nbsp;Tại lớp GCP ngành:  
	<select name="nv1" class="select form-control nv1">
	  <?php
	  $qtkd = "";
	  $cntt = "";
	  if (strpos($ttSv->masv, '20IT') !== false) {
		  $cntt =  '<option value="0">(Chọn)</option>';
		  
		  $cntt .=  '<option value="16">Công nghệ Thông tin</option>';
		  
		  
	  }
	  
	  if (strpos($ttSv->masv, '20BA') !== false) {
		  
		  $qtkd =  '<option value="0">(Chọn)</option>';
		  $qtkd .=  '<option value="17">Quản trị kinh doanh</option>';
		  
	
	  }
	  
	  ?>
	  <?php echo $cntt.$qtkd;?>
	</select>
	</div>
	
	</div>
	<br/><br/>
	<div class="row">
		<div class="col-md-6" style="text-align:left">
		<input onclick="check()" type="checkbox" name="checkbox" value="0" class="dy" id="agree" /> Tôi hoàn toàn tự nguyện và tự chịu trách nhiệm với thông tin đã đăng ký. Nếu được bố trí học tập theo nguyện vọng, tôi cam kết sẽ tuân thủ quy định chương trình đào tạo kỹ sư/cử nhân toàn cầu (GCP) và các quy định khác của Nhà trường.
		<br/>
		
		</div>

		<div class="col-md-6">
			<button type="submit" disabled class=" btn btn-lg btn-success dongy">Đăng ký</button>
			<a href="/sv/lich-hoc?cancel=true"><button type="button" class=" btn btn-lg btn-warning dongy">Bỏ qua</button>
		  </div>
	</div>
	</div>

</div>
<script>
current = null;
function check(){
	
	<?php
	
	if (strpos($ttSv->masv, '20BA') !== false) {
		?>
		if ($(".nv1").val() == 0 || $(".nv2").val() == 0 ){
		<?php
	}else{
	?>
		
	 //if ($(".nv1").val() == 0 || $(".nv2").val() == 0 || $(".nv3").val() == 0 || $(".nv4").val() == 0 || $(".nv5").val() == 0 || $(".nv6").val() == 0){
		if ($(".nv1").val() == 0 || $(".nv2").val() == 0){
	 <?php
	 }
	 ?>
	     alert("Vui lòng chọn ngành đăng ký kỹ sư/cử nhân toàn cầu");
		 $("#agree").attr("checked", false);
		 return;
	 }
	ketqua = $('#agree').is(':checked'); 
	if (ketqua){
		
		$(".dongy").attr("disabled", false);
	}else{
		$(".dongy").attr("disabled", true);
	}
}

function remove(val){
		$('.nv1').find('option[value="'+val+'"]').attr("disabled",null);
		
		//$('.nv3').find('option[value="'+val+'"]').attr("disabled",null);
		//$('.nv4').find('option[value="'+val+'"]').attr("disabled",null);
		//$('.nv5').find('option[value="'+val+'"]').attr("disabled",null);
		//$('.nv6').find('option[value="'+val+'"]').attr("disabled",null);
		
}
$(document).ready(function() {    
	$(".nv1").click(function(){
		current = $(".nv1").val();
	});
	$(".nv2").click(function(){
		current = $(".nv2").val();
	});
	$(".nv3").click(function(){
		current = $(".nv3").val();
	});
	$(".nv4").click(function(){
		current = $(".nv4").val();
	});
	$(".nv5").click(function(){
		current = $(".nv5").val();
	});
	$(".nv6").click(function(){
		current = $(".nv6").val();
	});
	
    $(".nv1").change(function(){
		remove(current);
		val = $(".nv1").val();
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv6').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
	
	$(".nv2").change(function(){
		remove(current);
		val = $(".nv2").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv6').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
	$(".nv3").change(function(){
		remove(current);
		val = $(".nv3").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv6').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
	$(".nv4").change(function(){
		remove(current);
		val = $(".nv4").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv6').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
	$(".nv5").change(function(){
		remove(current);
		val = $(".nv5").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv6').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
	
	$(".nv6").change(function(){
		remove(current);
		val = $(".nv6").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
	});
})


</script>
		
        
		
    </div>
    </div>
    </div>
    </div>
    </div>
	
<style>
.ui-dialog {min-width: 700px }
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop