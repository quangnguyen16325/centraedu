@section('pageTitle', 'Thời khóa biểu - Danh sách lớp học phần')
@include('home.common.header') 

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
<div class="container">
    <div class="row">
        
<!-- page content -->
  <!-- top tiles -->
 <?php
  
  $tuanbatdau2 = $nhHienhanh->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-5">
			<h2>THỜI KHÓA BIỂU - DANH SÁCH LỚP HỌC PHẦN</h2>
			</div>
			<div class="col-md-7 row">
			
			<select class="sapxep form-control col-md-2">
				 <?php
					$hocphan = "";
					$giangvien = "";
					$phong = "";
					
				  ?>
				 
					
				  @if (!isset($_GET["sapxep"]))
				  @endphp
				  @elseif ($_GET["sapxep"]=="sapxep_hocphan")
				  @php
					  $hocphan = "selected";
				  @endphp
				   @elseif ($_GET["sapxep"]=="sapxep_giangvien")
				  @php
					  $giangvien = "selected";
				  @endphp 
				  @elseif ($_GET["sapxep"]=="sapxep_phong")
				  @php
					  $phong = "selected";
				  @endphp
				  @endif
				<option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
				<option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
				<option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>

			</select>
			<select class="thu form-control  col-md-2" style="width:30%;" >
				 <?php
					$thu2 = "";
					$thu3 = "";
					$thu4 = "";
					$thu5 = "";
					$thu6 = "";
					$thu7 = "";
					?>
				  @if (!isset($_GET["thu"]))
				  @endphp
				  @elseif ($_GET["thu"]=="Hai")
				  @php
					  $thu2 = "selected";
				  @endphp
				  @elseif ($_GET["thu"]=="Ba")
				  @php
					  $thu3 = "selected";
				  @endphp

				  @elseif ($_GET["thu"]=="Tư")
				  @php
					  $thu4 = "selected";
				  @endphp
				  @elseif ($_GET["thu"]=="Năm")
				  @php
					  $thu5 = "selected";
				  @endphp
				  @elseif ($_GET["thu"]=="Sáu")
				  @php
					  $thu6 = "selected";
				  @endphp
				  @elseif ($_GET["thu"]=="Bảy")
				  @php
					  $thu7 = "selected";
				  @endphp
				 
				  @endif

					 <option {{$thu2}} value="">(Tất cả Thứ)</option>
					 <option {{$thu2}} value="Hai">Thứ Hai</option>
					 <option {{$thu3}} value="Ba">Thứ Ba</option>
					 <option {{$thu4}} value="Tư">Thứ Tư</option>
					 <option {{$thu5}} value="Năm">Thứ Năm</option>
					 <option {{$thu6}} value="Sáu">Thứ Sáu</option>
					 <option {{$thu7}} value="Bảy">Thứ Bảy</option>
					 
					  
								
			</select>
			
			<select name="chianhom" class="chianhom form-control  col-md-2" style="width:20%;" >
				<?php
				foreach ($chianhom as $ch){
				?>
					<option value="<?php echo $ch->chianhom;?>">Combo nhóm <?php echo $ch->chianhom;?></option>
				<?php
				}
				?>
			</select>
				<select class="hocky form-control col-md-2">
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
				<select class="namhoc form-control col-md-2">
				<?php
				
				if (!isset($_GET['hocky'])){
			
				$array = array();
			
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item->id, $array)) $array[] = $item->id;
					else continue;
					$namhientai = "";
					?>
					@if ($nhHienhanh->id==$item->id)
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item->id !!}">
					  Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
					</option>
				  @endforeach
				 <?php
				}else {
					$array = array();
				?>
				@foreach ($namhoc as $item)
				<?php
				
				if (!in_array($item->id, $array)) $array[] = $item->id;
				else continue;
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item->id) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item->id !!}">
                            Năm học {!! $item->nambatdau !!} - {!! $item->namketthuc !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
				<input type="text" name="giangvien" 
				<?php if (isset($_GET['giangvien'])){ echo 'value="'.htmlspecialchars($_GET['giangvien']).'"';}?> 
				class="giangvien form-control col-md-2" placeholder="Tìm theo tên Giảng viên" />
				<input type="text" name="hocphan" 
				<?php if (isset($_GET['hocphan'])){ echo 'value="'.htmlspecialchars($_GET['hocphan']).'"';}?> 
				class="hocphan form-control col-md-2" placeholder="Tìm theo tên học phần" />
				<button style="margin: 10px 0px 10px 10px" class="tim btn btn-lg btn-success">Hiển thị</button>
					
				
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table  style="margin-top:-20px;" id="datatable-buttons" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Tên lớp học phần</th>
            
            <th width="20%">Giảng viên</th>
            <th>Thời khóa biểu</th>
            <th>Phòng học</th>
			<th>Tuần học</th>
			<th style="text-align:center">Sỉ số</th>
			<th>Lịch trình giảng dạy</th>
			
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  $ten = "";
		  ?>
            @foreach($dsLophp as $item)
			<?php
				
				
				
				$down = 100;
				//TUAN
			
				if ($item->tuan != ""){
					
					$oth = explode(",", $item->tuan);
					try{
						if (count($oth) > 0){	
							$ketthuc = $oth[count($oth)-1]; 
							$down = (int)$ketthuc - $tuanhientai;
						}
					}catch(Exception $e) {
					}
					
				}
			$trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp',$item->id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso','table_trongso_lhp.trongso','table_trongso_lhp.trongso AS trongsothat','tentrongso','table_trongso.id')
            ->get();
			
			//NẾU LÀ HỌC PHẦN ĐỒ ÁN THÌ BỎ QUA
			$doan = false;
			foreach ($trongso as $i){
				if($i->id == 1 AND ($i->trongso == 0.5 OR $i->trongso == 0.3)){
					$doan = true;
					break;
				}
			}
			//if ($doan) continue;
				
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php
						$doan = false;
						if($item->lhp_id == ""){
							echo $stt." ";
							$stt++;
							$thuchanh = false;

						}else{
							$thuchanh = true;
						}
						
						//KIEM TRA MON DO AN THI BO QUA
						$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
						$hocphanId = explode(",", $doan->values);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
							$doan = true;
						}
						
						//KIEM TRA GDTC
						$hocphanId = array(8,18,33,50);
						if(in_array($item->hocphan_id, $hocphanId)){
							$thuchanh = true;
						}
						
					?>
				</td>
				<?php
				
					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten){
				?>
						<td style="vertical-align:middle" class=" "><a href="#">{!! $item->tenlop !!}</a>
						
					
						</td>
				<?php				
					}else{
					?>
						<td style="vertical-align:middle" class=" "><a href="#">{!! $item->tenlop !!}</a>
					<?php					
					}
					
					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;
					
				?>
                
                
				
				
                
                <td style="vertical-align:middle" class=" ">
				
				{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}
				
				</td>
				
                <td class=" ">
					
					
					Thứ <?php echo $item->thu ? $item->thu. " | " : "";?>
					<?php echo $item->tiet ? "Tiết ".$item->tiet. " " : "";?>
				
				</td>
				<td style="vertical-align:middle" >
					<?php
					
					if ($item->phong != ""){
						if ($item->phong[0] != "K" && $item->phong != "_"){
							echo "V.".$item->phong;
						}else{
							echo $item->phong ? $item->phong. "" : "";
						}
					}else{
						echo "Chưa xếp phòng";
					}
					
					?>
				</td>
				<td>
				<?php echo $item->tuan ? $item->tuan. "" : "";?>
				
				<?php
				/*
					if ($down <0){
						#ecf983
						echo "<br/><b style='color: #008000'><!--Lớp đã kết thúc--></b>";
					}else if($down == 0){
						echo "<br/>Đây là tuần học cuối cùng";
					}else if ($down <= 6){
					
						echo "<br/>Còn <b style='color: red'>".$down."</b> tuần nữa";
						}else{}
						*/
				?>
				</td>
				<td align="center">
				<?php 
				
				
				if ($item->soluong == ""){
					//$c = DB::select('SELECT count(id) AS total from table_svlophocphan WHERE idlop = '.$item->id);
				//echo $c != null ? $c[0]->total : "";
				
				}else{
					echo $item->soluong;
				}
				?>
				</td>
				<td align="center">
					<a href="/noidunggiangday/<?php echo $item->id;?>"><i class="fa fa-print" aria-hidden="true"></i></a>
				</td>
              
                
			
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">

    function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(2), td:nth-child(3), td:nth-child(5)').each(function() {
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

      $(document).ready(function(){
		SummerizeTable(".table");
		$(".tkb").addClass("active");
          $('.tim').click(function(){
              var sapxep = $(".sapxep").val();
              var chianhom = $(".chianhom").val();
              var thu = $(".thu").val();
              var hocky = $(".hocky").val();
              var namhoc = $(".namhoc").val();
              var giangvien = $(".giangvien").val();
              var hocphan = $(".hocphan").val();
			  window.location.href = "/thoi-khoa-bieu?sapxep="+sapxep+"&thu="+thu+"&hocky="+hocky+"&namhoc="+namhoc+"&giangvien="+giangvien+"&hocphan="+hocphan+"&chianhom="+chianhom; 
          });
		 
		$('.giangvien').on('keypress', function (e) {
				 if(e.which === 13){
					 $('.tim').click();
				 }
		   }); 
		   
		   $('.hocphan').on('keypress', function (e) {
				 if(e.which === 13){
					 $('.tim').click();
				 }
		   }); 
      });
  </script>

  <div class="hidden-xs" style="background: #FFF; padding:5px; -webkit-box-shadow: 9px 10px 31px -13px rgba(0,0,0,0.75);
-moz-box-shadow: 9px 10px 31px -13px rgba(0,0,0,0.75);
box-shadow: 9px 10px 31px -13px rgba(0,0,0,0.75); position: fixed; bottom:150px; font-size:12px; left:0">
		<u>Sáng</u><br/>
		Tiết 1: 07h30<br/>
		Tiết 2: 08h30<br/>
		Tiết 3: 09h30<br/>
		Tiết 4: 10h30<br/>
		Tiết 5: 11h30<br/>
		<hr/>
		<u>Chiều</u><br/>
		Tiết 6: 13h00<br/>
		Tiết 7: 14h00<br/>
		Tiết 8: 15h00<br/>
		Tiết 9: 16h00<br/>
		Tiết 10: 17h00<br/>
		<br/>
  </div>
  <!-- /top tiles -->
<!-- /page content -->
</div>
</div>
@include('home.common.footer') 