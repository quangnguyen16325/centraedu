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

if (strpos($ttSv->masv, '21BA') !== false) {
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
	
	<div class="row">
	<h2>Nguyên tắc xét tuyển</h2>
	<div>
	<b>2.1. Nguyên tắc đăng ký chuyên ngành: </b></br>
	- Sinh viên đăng ký bằng hình thức trực tuyến tại hệ thống quản lý đào tạo của Nhà trường.</br>
	- Sinh viên trúng tuyển vào ngành nào thì được đăng ký vào các chuyên ngành thuộc ngành đó, không được đăng ký sang các chuyên ngành thuộc ngành khác. Sinh viên bắt buộc đăng ký tất cả các chuyên ngành của ngành đào tạo tương ứng (đăng ký 05 chuyên ngành đối với ngành Công nghệ thông tin, đăng ký 02 chuyên ngành đối với ngành Quản trị kinh doanh), sắp xếp nguyện vọng theo thứ tự ưu tiên từ cao xuống thấp. </br>
	- Sinh viên không được điều chỉnh nguyện vọng đăng ký chuyên ngành sau khi đã xác nhận trên hệ thống đăng ký trực tuyến.</br>
	<b>2.2.	Nguyên tắc xét chuyên ngành: </b></br>
	- Đối với mỗi sinh viên, việc xét chuyên ngành được thực hiện theo thứ tự ưu tiên của các nguyện vọng; sinh viên chỉ được xét vào 01 nguyện vọng ưu tiên cao nhất có thể trong danh sách các nguyện vọng đã đăng ký. </br>
	- Điểm xét chuyên ngành là điểm trung bình học kỳ 1 năm học 2021-2022 theo thang 10. </br>
	- Tiêu chí phụ đối với các sinh viên bằng điểm xét chuyên ngành ở cuối danh sách: </br>
	+ Đối với ngành Công nghệ thông tin là điểm học phần Tin học đại cương;</br>
	+ Đối với ngành Quản trị kinh doanh là điểm học phần Nhập môn kinh doanh.</br>
	<b>2.3. Điều kiện mở lớp chuyên ngành: </b>
	- Căn cứ vào số liệu đăng ký, chuyên ngành có số lượng đăng ký dưới 40 sẽ bị hủy và sinh viên đăng ký chuyên ngành này sẽ chuyển sang chuyên ngành đã đăng ký ở nguyện vọng tiếp theo. Nếu có những vấn đề phát sinh trong quá trình triển khai, nhà trường sẽ có những điều chỉnh phù hợp.</br>
	
	<b>3. Tổ chức đăng ký</b>
<br/>
3.1. Đối tượng đăng ký: Tất cả sinh viên từ lớp 21IT1 đến 21IT8 ngành Công nghệ thông tin và sinh viên lớp 21BA1, 21BA2, 21BA3 ngành Quản trị kinh doanh. Sinh viên các lớp chương trình toàn cầu không đăng ký chuyên ngành.
<br/>
3.2. Hình thức đăng ký:
<br/>
- Sinh viên đăng nhập vào trang website: <a href="https://daotao.vku.udn.vn/sv/">https://daotao.vku.udn.vn/sv/</a> để đăng ký chuyên ngành.
<br/>
- Sinh viên in phiếu đăng ký chuyên ngành (ký và ghi rõ họ tên), nộp về Khoa quản lý đào tạo.
<br/>
3.3. Thời gian đăng ký: Từ ngày 09/05/2022 đến ngày 12/05/2022.
<br/>
Sau thời gian trên, những sinh viên không đăng ký sẽ không được xếp lớp và chịu hoàn toàn trách nhiệm về các vấn đề phát sinh.

	</div>
	<h2>Đăng ký chuyên ngành</h2>
	</div>
	
	<form action="" method="POST">
	<input type="hidden" name="_token" value="{!! csrf_token() !!}" >
					
	<div class="row">
	<div class="">Nguyện vọng 1:  
	<select name="nv1" class="select form-control nv1">
	  <?php
	  $qtkd = "";
	  $cntt = "";
	  if (strpos($ttSv->masv, '21IT') !== false) {
		  $cntt =  '<option value="0">(Chọn)</option>';
		  
		  $cntt .=  '<option value="18">Kỹ thuật phần mềm</option>';
		  $cntt .=  '<option value="19">Kỹ thuật phần mềm (tăng cường tiếng Nhật)</option>';
		  $cntt .=  '<option value="20">Mạng và an toàn thông tin</option>';
		  $cntt .=  '<option value="21">IoT-Robotics</option>';
		  $cntt .=  '<option value="22">Truyền thông đa phương tiện</option>';
		  
		  
		  
	  }
	  
	  if (strpos($ttSv->masv, '21BA') !== false) {
		  
		  $qtkd =  '<option value="0">(Chọn)</option>';
		  $qtkd .=  '<option value="23">Quản trị thương mại điện tử</option>';
		  $qtkd .=  '<option value="24">Digital marketing</option>';
	
	  }
	  
	  ?>
	  <?php echo $cntt.$qtkd;?>
	</select>
	</div>
	<br/>Nguyện vọng 2: 
	<select name="nv2" class="select form-control nv2">
	  <?php echo $cntt.$qtkd;?>
	  
	</select>
	
	<div class="qtkd">
	<br/>Nguyện vong 3:
	<select name="nv3" class="select form-control nv3">
	  <?php echo $cntt.$qtkd;?>
	</select>
	<br/>Nguyện vong 4:
	<select name="nv4" class="select form-control nv4">
	  <?php echo $cntt.$qtkd;?>
	</select>
	<br/>Nguyện vong 5:
	<select name="nv5" class="select form-control nv5">
	  <?php echo $cntt.$qtkd;?>
	</select>
	
	
	</div>
	<br/><br/>
	<div class="row">
		<div class="col-md-6" style="text-align:left">
		<input onclick="check()" type="checkbox" name="checkbox" value="0" class="dy" id="agree" /> Tôi xác nhận đăng ký theo đúng thông tin trên và chịu trách nhiệm với việc đăng ký chuyên ngành này
		<br/>
		
		</div>

		<div class="col-md-6">
			<input type="hidden" name="masv" value="20IT001" />
			<button type="submit" disabled onclick="return confirm('Tôi đã cân nhắc rất kỹ và xác nhận đăng ký theo đúng thông tin trên, không thay đổi kết quả đăng ký chuyên ngành. Tôi chịu trách nhiệm với việc đăng ký chuyên ngành này')" class=" btn btn-success dongy">Đăng ký chuyên ngành</button>
		  </div>
	</div>
	</div>

</div>
<script>
current = null;
function check(){
	
	<?php
	
	if (strpos($ttSv->masv, '21BA') !== false) {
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
	     alert("Vui lòng chọn đầy đủ và đúng thứ tự tất cả nguyện vọng");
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
		$('.nv2').find('option[value="'+val+'"]').attr("disabled",null);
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
    $(".nv1").change(function(){
		remove(current);
		val = $(".nv1").val();
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		
	});
	
	$(".nv2").change(function(){
		remove(current);
		val = $(".nv2").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		
	});
	$(".nv3").change(function(){
		remove(current);
		val = $(".nv3").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		
	});
	$(".nv4").change(function(){
		remove(current);
		val = $(".nv4").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv5').find('option[value="'+val+'"]').attr("disabled","disabled");
		
	});
	$(".nv5").change(function(){
		remove(current);
		val = $(".nv5").val();
		$('.nv1').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv3').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv4').find('option[value="'+val+'"]').attr("disabled","disabled");
		$('.nv2').find('option[value="'+val+'"]').attr("disabled","disabled");
		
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