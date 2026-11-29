@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-7">
			<h2>So khớp lớp học phần với elearning <a target="_blank" href="https://elearning.vku.udn.vn/local/bulkenrol/index.php?page=0&perpage=1000&id=<?php echo $elearningid;?>"><?php echo $ten;?></a> | <a href="https://elearning.vku.udn.vn/local/bulkenrol/index.php?id=<?php echo $elearningid;?>">Thêm nhanh</a>
			          
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
		</div>
    </div>
  </div>

  <div class="row">
	<div class="col-md-6">
	  <h2>Danh sách email thiếu ở elearning <button onclick="copyEmail()" class="btn btn-primary" style="position: fixed;top: 550px;left: 550px;">Sao lưu</button></h2>
	  <div>
	  <?php
	  
	  $dsthieu_tren_elearning = array();
	  foreach ($dssvlhp as $s){
		  $co = false;
		  foreach($dselearning as $e){
			  
			  if ($e->email == $s->email || strtoupper($e->email) == strtoupper($s->email)){
				  $co = true;
				  break;
			  }
		  }
		  
		  if ($co == false){
			  $dsthieu_tren_elearning[] = $s->email;
		  }
	  }
	  echo "<textarea id='email' style='display:none'>";
	  foreach($dsthieu_tren_elearning as $hienthi){
		echo $hienthi."<br/>";  
	  }
	  echo "</textarea>";
	  
	  foreach($dsthieu_tren_elearning as $hienthi){
		echo $hienthi."<br/>";  
	  }
	  
	   
	  $ds_deu_elearning = array();
	  foreach ($dselearning as $e){
		  $co = false;
		  foreach($dssvlhp  as $s){
			  
			  if ($e->email == $s->email  || strtoupper($e->email) == strtoupper($s->email)){
				  $co = true;
				  break;
			  }
		  }
		  
		  if ($co == false){
			  if (!in_array(trim($e->email), $ds_deu_elearning)){
				$ds_deu_elearning[] = trim($e->email);
			  }
		  }
	  }
	  
	  $ds_deu_elearning = array_map("unserialize", array_unique(array_map("serialize", $ds_deu_elearning)));
	  
	  
	  ?>
	  </div>
	  </div>
	  
	  <div class="col-md-6">
	  <h2>Danh sách email dư ở elearning (cần remove) <a href="https://elearning.vku.udn.vn/user/remove_user.php?id=<?php echo $elearningid;?>&email=<?php 
	  $ii=0;
	  foreach($ds_deu_elearning as $hienthi){
		  $ii++;
		echo $hienthi;  
		if ($ii!= count($ds_deu_elearning)) echo "_";
	  }
	  $email;
	  
	  ?>"><button onclick="" class="btn btn-primary">Xóa</button></a></h2></a>
	  <div>
	  <?php
	 
	  echo "<textarea id='email_elearning' style='display:none'>";
	  foreach($ds_deu_elearning as $hienthi){
		echo $hienthi."<br/>";  
	  }
	  echo "</textarea>";
	  foreach($ds_deu_elearning as $hienthi){
		echo $hienthi."<br/>";  
	  }
	  
	  ?>
	  </div>
	  </div>
	</div>
</div>
  <script>
	function copyEmail() {
	  /* Get the text field */
	  var copyText = document.getElementById("email");

		copyToClipboard(document.getElementById("email").value);
		
		window.location.replace("https://elearning.vku.udn.vn/local/bulkenrol/index.php?id=<?php echo $elearningid;?>");
	  
	}
	
	function copyToClipboard(element)
{
		var $temp = $("<textarea>");
		$("body").append($temp);
		var x = element.replace(/<br\/>/g, '\n').replace(/<\/?[^>]+>/g, '');
		$temp.val(x).select();
		document.execCommand("copy");
		$temp.remove();
	}
	
	function copyEmailElearning() {
	  copyToClipboard(document.getElementById("email_elearning").value);
	  
	}
	</script>
	

  <!-- /top tiles -->
<!-- /page content -->
@stop