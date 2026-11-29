@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT id, hocky, batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 2");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-7">
			<h2>Danh sách lớp học phần <a href="?cache=true">#</a>
			</div>
			<div class="col-md-5 row">
			<select class="sapxep form-control  col-md-6" style="width:50% !important">
				 <?php
					$hocphan = "";
					$giangvien = "";
					$phong = "";
					$ngaytao = "";
					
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
				  @elseif ($_GET["sapxep"]=="sapxep_ngaytao")
				  @php
					  $ngaytao = "selected";
				  @endphp
				  @endif
				<option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
				<option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
				<option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
				<option {{$ngaytao}} value="sapxep_phong">Ngày tạo</option>

			</select>
			<select class="thu form-control  col-md-6" style="width:50% !important" >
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
				<select class="hocky form-control col-md-5"  style="width:30% !important">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh["hocky"]==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh["hocky"]==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh["hocky"]==3)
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
				
				
			<select class="namhoc form-control col-md-5" style="width:45% !important">
				<?php
				
				if (!isset($_GET['hocky'])){
					$array = array();
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item['id'], $array)) $array[] = $item['id'];
					else continue;
					$namhientai = "";
					?>
					@if ($nhHienhanh["id"]==$item['id'])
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
				<div class="col-md-2"  style="width:20% !important">
					<button class="tim btn btn-success">Tìm</button>
					
				</div>
				
				</div>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            <th width="20%">Giảng viên</th>
            <th>Thời khóa biểu</th>
			<th>Tuần học</th>
			<th>Sỉ số</th>
			<th>Lịch trình giảng dạy</th>
			
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  $ten = "";
		  
		  $all = DB::select("SELECT id, idlop FROM table_svlophocphan WHERE namhoc= ? and hocky = ?", [$namhoc2[0]->id, $namhoc2[0]->hocky]);
		  ?>
            @foreach($dsLophp as $item)
			<?php
				
				
				
		
			
				$count = 0;
					foreach ($all as $a){
						if ($a->idlop == $item->id) $count++;
					}
				if ($item->lhp_id == ""){
					?>
					<tr>
						<td colspan="9" style="height:1px; background: #CCC"></td>
					</tr>
					<?php
				}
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
						//HUY CAO DANG
						//if ($item->chianhom == 100 && !isset($_GET['caodang'])) continue;
						
						
						
					
						
					?>
				</td>
				<?php
				
					$tenhientai = str_replace("_", "", $item->tenlop);
					if ($ten == "" || $tenhientai != $ten){
				?>
						<td class=" "><a href="#">{!! $item->tenlop !!}</a>
						
						
						</td>
				<?php				
					}else{
					?>
						<td></td>
					<?php					
					}
					
					//DAT TEN CHO CAI SAU
					$ten = $item->tenlop;
					
				?>
                
                
				
				
                
                <td class=" ">
				
				<a href="<?php echo route('canbo.viewcanbo',$item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a>
				
				<?php
				if ($item->ten2 != ""){
				?>
				<br/>
				<a href="<?php echo route('canbo.viewcanbo',$item->gv_id2); ?>">{!! $item->chucdanh2 !!}.{!! $item->hodem2 !!} {!! $item->ten2 !!}</a>
				<?php
				}
				?>
				</td>
				
                <td class=" ">
					
					
					<?php echo $item->thu ? $item->thu. " | " : "";?>
					<?php echo $item->tiet ? $item->tiet. " | " : "";?>
					<?php echo $item->phong ? $item->phong. "" : "";?>
				</td>
				<td>
				<?php echo $item->tuan ? $item->tuan. "" : "";?>
				
				
				</td>
				
				
				<td align="center">
				<?php if ($count > 0){
					if ($count < 20 || $count > $item->soluong) {
						echo "CB <span style='color: red'>".$count."</span>";
						
					}else{
						echo $count;
					}
				}else{
					echo "CB <span style='color: red'>Chưa có</span>";
				}
				?>
				
				/ 
				<?php echo $item->soluong;?>
				</td>
				<td>
				<a href="<?php echo route('ad.themSinhvienLHP',$item->id); ?>"><button style="cursor:pointer" class="btn btn-primary">Quản lý</button></a>
				<a href="<?php echo route('ad.getLichSuDangKy',$item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Xem lịch sử</button></a>
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">

    

      $(document).ready(function(){
          $('.tim').click(function(){
              var thu = $(".thu").val();
              var hocky = $(".hocky").val();
              var namhoc = $(".namhoc").val();
              var sapxep = $(".sapxep").val();
              
			  window.location.href = "/admincp/danh-sach-lopHP?thu="+thu+"&hocky="+hocky+"&namhoc="+namhoc+"&sapxep="+sapxep;
              
          });
		 
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop