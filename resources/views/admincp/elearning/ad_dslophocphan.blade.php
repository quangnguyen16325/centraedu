 <!-- Bootstrap -->
 <style>
 body {background: #FFF !important}
 </style>
 
    <link href="//daotao.vku.udn.vn/vendor/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="//daotao.vku.udn.vn/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="//daotao.vku.udn.vn/vendor/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="//daotao.vku.udn.vn/vendor/iCheck/skins/flat/green.css" rel="stylesheet">
	
    <!-- bootstrap-progressbar -->
    <link href="//daotao.vku.udn.vn/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="//daotao.vku.udn.vn/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="//daotao.vku.udn.vn/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="//daotao.vku.udn.vn/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="//daotao.vku.udn.vn/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="//daotao.vku.udn.vn/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="//daotao.vku.udn.vn/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="//daotao.vku.udn.vn/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

    <!-- jquery -->
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="//daotao.vku.udn.vn/public/gv/build/css/custom.min.css" rel="stylesheet">
    <link href="//daotao.vku.udn.vn/public/css/custom.css" rel="stylesheet">
      <!-- <meta name="csrf-token" content="6DlapwpDMBLCCC54srEEMQqXWoCRpvu5kYTLuGyE" /> -->
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">


<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>
<script>
function changeContent(abc, value){
				
				id = $(abc).data("id");
				
				link = "/admincp/update-elearning/"+id+"?id_elearning="+value;
				
				$.get( link, function( data ) {
					$(this).hide();
				});
		  }
		  </script>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-7">
			<h2>Danh sách lớp học phần elearning</h2>
			<a target="_blank" href="/admincp/danh-sach-getElearningThieu"><button class="btn btn-success">DS elearning bị thiếu</button></a>
			</div>
			<div class="col-md-5 row">
				<select class="hocky form-control col-md-5"  style="width:45% !important"">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh->hocky==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh->hocky==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh->hocky==3)
				  @php
					  $hk3 = "selected";
				  @endphp
				  @endif

					 <option {{$hk1}} value="1">Học kỳ 1</option>
					  <option  {{$hk2}} value="2">Học kỳ 2</option>
					  <option  {{$hk3}} value="3">Học kỳ hè</option>
					<?php
					}else {
					?>
					  
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>				
				</select>
				
				
				<!-- Năm học -->
				<select class="namhoc form-control col-md-5" style="width:45% !important">
				<?php
				
				if (!isset($_GET['hocky'])){
				?>
				  @foreach ($namhoc as $item)
					<?php
					$namhientai = "";
					?>
					@if ($nhHienhanh->id==$item['id'])
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item['id'] !!}">
					  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
					</option>
				  @endforeach
				 <?php
				}else {
				?>
				@foreach ($namhoc as $item)
				<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
				
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table  class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            <th>Sỉ số</th>
            <th width="1%">Giảng viên</th>
            <th>Thời khóa biểu</th>
			<th width="30%" colspan="2">Tùy chọn</th>
			<td><button onclick="startall()" class="btn btn-warning">Kiểm tra</button></td>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  
		  ?>
            @foreach($dsLophp as $item)
			<?php
			
			
				
				$down = 100;
				//TUAN
			
				
			$c = DB::table('table_svlophocphan')
			->where('idlop',$item->id)
			->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php
						$doan = false;
							echo $stt." ";
							$stt++;
					?>
				</td>
                <td class=" "><a href="#">{!! $item->tenlop !!}</a></td>
				<td align="center">
				<?php echo $c != null ? $c->total : "<span style='color: red'>Chưa có</span>";?><br/>
				<a target="_blank" href="<?php echo route('ad.getDSEmailPublic',$item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Lấy Email</button></a>
				</td><td class=" "><a href="<?php echo route('canbo.viewcanbo',$item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a><?php
				if ($item->ten2 != ""){
				?>
				<br/>
				<a href="<?php echo route('canbo.viewcanbo',$item->gv_id2); ?>">{!! $item->chucdanh2 !!}.{!! $item->hodem2 !!} {!! $item->ten2 !!}</a>
				<?php
				}
				?>
				</td>
                <td class=" ">
					<br/>
					<?php echo $item->tuan ? $item->tuan. " | " : "";?>
					<?php echo $item->thu ? $item->thu. " | " : "";?>
					<?php echo $item->tiet ? $item->tiet. " | " : "";?>
					<?php echo $item->phong ? $item->phong. "" : "";?>
				</td>
                <td colspan="2" class=" ">
				<?php
				if ($item->id_elearning != ""){
				?>
				<a target="_blank" href="//elearning.vku.udn.vn/course/view.php?id=<?php echo $item->id_elearning; ?>"><button style="cursor:pointer" class="btn btn-light">Xem lớp</button></a>
				<a target="_blank" href="//elearning.vku.udn.vn/user/index.php?id=<?php echo $item->id_elearning; ?>"><button style="cursor:pointer" class="btn btn-light">Quản lý SV</button></a>
				<a target="_blank" href="<?php echo route('ad.getDSEmailPublicElearning',$item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Kiểm tra SL</button></a>
				<?php
				}
				
				?>
				
				</td>
				<td>
					<?php
					if ($item->id_elearning != ""){
					?>
					<button id="button_<?php echo $item->id;?>" class="btn btn-success check btncheck check_<?php echo $item->id;?>" data-id="<?php echo $item->id;?>" data-link="<?php echo route('ad.getCheckNhanhElearning',$item->id); ?>" style="cursor:pointer">Check nhanh</button>
					<br/>
					<div style="display:none" id="loading_<?php echo $item->id;?>" >
					<img width="32" src="/images/popup/loading.gif" />
					</div>
					<?php
					}else{
					?>
					<input type="text" tabindex=0 class="thaydoi" data-id="<?php echo $item->id;?>" onchange="changeContent(this, this.value)" />
					<?php 
					}
					?>
				</td>
                
              </tr>
            @endforeach
          </tbody>
        </table>
		Thiếu: <textarea id="result"></textarea>
		<br/>
		Dư: <textarea id="result2"></textarea>
		
		
		
		
      </div>
    </div>
  </div>

  <script type="text/javascript">

const MIN_RANDOM = 200;
const MAX_RANDOM = 800;
const RANDOM_STEP = 550;

function generateRandom(min, max, step) {
  const randomNum = min + Math.random() * (max - min);
  return Math.round(randomNum / step) * step;
}

		ii=0;
		size = 0;
		next = false;
		var interval = null;
		 function startall(){
			 
			ii=0;
			 
			 size = $(".btncheck").size();
			 
			 interval = setInterval(chay,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
		 }
		 
		 function chay(){
			 if (ii > size) {
				 alert("Đã tới giới hạn");
				 clearInterval(interval);
				 return;
			 }
			 
			 $(".btncheck").eq(ii).click();
			 ii++;
		 }
		 
      $(document).ready(function(){
		 
		  
		  $( ".check" ).click(function() {
			  
			  link = $(this).data("link");
			  id = $(this).data("id");
			  	  
			  $("#loading_"+id).show();
			  
			  $.get( link, function( data ) {
				  if (data == "1"){
					  $("#loading_"+id).html("OK");
					  $("#button_"+id).remove();
					  ii--;
					  
					  
				  }else if (data == "2"){
					  
					  current = $("#result").html();
					  $("#result").html(current+"\r\nhttps://daotao.vku.udn.vn/admincp/danh-sach-email-elearning/"+id);
					  
					  $("#loading_"+id).html("<span><a style='color: red' target='_blank' href='//daotao.vku.udn.vn/admincp/danh-sach-email-elearning/"+id+"'>Gặp vấn đề</a></span>");
				  }else{
					  current = $("#result2").html();
					  $("#result2").html(current+"\r\nhttps://daotao.vku.udn.vn/admincp/danh-sach-email-elearning/"+id);
					  
					  $("#loading_"+id).html("<span><a style='color: orange' target='_blank' href='//daotao.vku.udn.vn/admincp/danh-sach-email-elearning/"+id+"'>Dư</a></span>");
					  $("#button_"+id).remove();
					  ii--;
				  }
				  
				});
			});


          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
