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
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-4">
                <h2>Danh sách lớp học phần</h2>
            </div>
            <div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                
                <select class="sapxep form-control" style="width: auto; display: inline-block;">
                     <?php
                        $hocphan = "";
                        $giangvien = "";
                        $phong = "";
                        $ngaytao = "";
                      ?>
                      @if (!isset($_GET["sapxep"]))
                      @elseif ($_GET["sapxep"]=="sapxep_hocphan")
                      @php $hocphan = "selected"; @endphp
                      @elseif ($_GET["sapxep"]=="sapxep_giangvien")
                      @php $giangvien = "selected"; @endphp 
                      @elseif ($_GET["sapxep"]=="sapxep_phong")
                      @php $phong = "selected"; @endphp
                      @elseif ($_GET["sapxep"]=="sapxep_ngaytao")
                      @php $ngaytao = "selected"; @endphp
                      @endif
                    <option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
                    <option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
                    <option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
                    <option {{$ngaytao}} value="sapxep_phong">Ngày tạo</option>

                </select>
                
                <select class="thu form-control" style="width: auto; display: inline-block;">
                     <?php
                        $thu2 = ""; $thu3 = ""; $thu4 = ""; $thu5 = ""; $thu6 = ""; $thu7 = "";
                        ?>
                      @if (!isset($_GET["thu"]))
                      @elseif ($_GET["thu"]=="Hai") @php $thu2 = "selected"; @endphp
                      @elseif ($_GET["thu"]=="Ba") @php $thu3 = "selected"; @endphp
                      @elseif ($_GET["thu"]=="Tư") @php $thu4 = "selected"; @endphp
                      @elseif ($_GET["thu"]=="Năm") @php $thu5 = "selected"; @endphp
                      @elseif ($_GET["thu"]=="Sáu") @php $thu6 = "selected"; @endphp
                      @elseif ($_GET["thu"]=="Bảy") @php $thu7 = "selected"; @endphp
                      @endif
    
                         <option {{$thu2}} value="">(Tất cả Thứ)</option>
                         <option {{$thu2}} value="Hai">Thứ Hai</option>
                         <option {{$thu3}} value="Ba">Thứ Ba</option>
                         <option {{$thu4}} value="Tư">Thứ Tư</option>
                         <option {{$thu5}} value="Năm">Thứ Năm</option>
                         <option {{$thu6}} value="Sáu">Thứ Sáu</option>
                         <option {{$thu7}} value="Bảy">Thứ Bảy</option>
                </select>

                <button class="tim btn btn-success" style="margin-bottom: 0;">Tìm</button>
                <button onclick="window.location.replace('/admincp/danh-sach-lopHP-check?admin');" class="tim btn btn-primary" style="margin-bottom: 0;">Lọc</button>

            </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table class="table ">
          <thead>
          <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            
            <th width="1%">Giảng viên</th>
            <th>Thời khóa biểu</th>
            <th>Sỉ số</th>
			<th>Lớp dự kiến</th>
			<th>Ghi chú</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  $ten = "";
		  ?>
            @foreach($dsLophp as $item)
			<?php
				
			$ghichu = "";
				
			// Use pre-fetched duplicate students data
			$du = isset($duplicates[$item->id]) ? $duplicates[$item->id] : collect();					
  
  
			// Use pre-fetched grading weights data
			$trongso = isset($grading_weights[$item->id]) ? $grading_weights[$item->id] : collect();
			
			
				
			
			// Use pre-fetched student count data
			$c = isset($student_counts[$item->id]) ? (object)['total' => $student_counts[$item->id]] : null;
			
			
			
			//LOAI BO CAO DANG
			if (strpos($item->tenlop, '*') !== false) {
				continue;
			}
				
				
			//KIEM TRA LOAI BO
			if (isset($_GET['admin'])) {
				if ($c != null){
					
					//NEU THAP HON 25
					if ($c->total > 25) continue;
				}else {
					continue;
				}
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
						
						//KIEM TRA MON DO AN THI BO QUA (Use pre-fetched data)
						// $doan_course_ids is pre-fetched from controller
						if(in_array($item->hocphan_id, $doan_course_ids)){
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
					<br/>
					<?php echo $item->tuan ? $item->tuan. "" : "";?>
				</td>
				<td>
				<?php 
						if ($c != null){
							if ($c->total < 20){
								$canhbao = "DỰ KIẾN HỦY";
								echo "<span style='orange'>".$c->total.'/'.$item->soluong.'</span>';
							}else{
								echo "<span>".$c->total.'/'.$item->soluong.'</span>';
							}
						}else{
							$canhbao = "HỦY";
							echo "<span style='color: red'>Chưa có</span>";
						}
					?>
					
				</td>
				<td>
				<?php
				if ($du != null){
					foreach ($du as $n){
						echo $n->masv.", ";
					}
				}
				?>
				</td>
				
				
				<td align="center">
					<?php echo $ghichu;?>
					<a href="<?php echo route('ad.themSinhvienLHP',$item->id); ?>"><button style="cursor:pointer" class="btn btn-light">Quản lý</button></a><br/>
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
              var sapxep = $(".sapxep").val();
              
			  window.location.href = window.location.pathname+"?thu="+thu+"&sapxep="+sapxep;
              
          });
		 
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop