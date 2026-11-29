@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê tình hình sử dụng các phòng
          <small>
          </small>
		  </h2>
        <div class="pull-right">
            <a href="{{ route('ad.csvc.dashboard') }}" class="btn btn-default btn-sm"><i class="fa fa-tachometer"></i> Dashboard</a>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <div class="row" style="margin-bottom:15px">
            <div class="col-md-4">
                <label>Lọc theo loại phòng:</label>
                <select class="form-control" id="filterLoaiPhong" onchange="filterByLoai(this.value)">
                    <option value="">-- Tất cả --</option>
                    @if(isset($loaiPhongs))
                    @foreach($loaiPhongs as $lp)
                        <option value="{{ $lp->id }}" {{ (isset($selectedLoai) && $selectedLoai == $lp->id) ? 'selected' : '' }}>
                            {{ $lp->mota }}
                            @if($lp->is_phong_lab) (Lab) @endif
                        </option>
                    @endforeach
                    @endif
                </select>
            </div>
        </div>
        <script>
        function filterByLoai(val) {
            var url = '{{ route("ad.dsphonghoc") }}';
            if (val) url += '?loai=' + val;
            window.location.href = url;
        }
        </script>
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Phòng</th>
            <th>Tên lớp học phần</th>
            <th>Thứ / Tiết</th>
            <th align="center"><div style="text-align:center">Sử dụng trong tuần</div></th>
            <th>Thời gian rảnh khác</th>
            <th>Hành động</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke as $item)
			
			
		     <tr class="even pointer">
                <td class=" " align="center">
					<?php
						echo $stt." ";
						$stt++;												
					?>
				</td>
                <td class=" ">
					@php 
						$roomId = (trim($item->phong) == '' || $item->phong == '_') ? 'chuaxep' : $item->phong; 
					@endphp
					<a href="<?php echo route("ad.dsphong", $roomId);?>"><?php echo ($item->phong == "" || $item->phong == "_") ? "Chưa xếp" : $item->phong;?></a>
				</td>
				<td>
				<?php
				$solop = 0;
				$sql2 = "SELECT * FROM table_lophocphan WHERE namhoc = ".$nhHienhanh->id." AND  hocky = ".$nhHienhanh->hocky. " AND phong LIKE '".$item->phong."' ORDER BY FIELD(thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_')";
				$chitiet = DB::select($sql2);
				foreach ($chitiet as $lhp){
					$solop++;
					echo $lhp->tenlop."<br/>";
				}
				
				?>
				</td>
                <td class=" ">
				
				<?php 
				foreach ($chitiet as $lhp){
					echo ($lhp->thu == "" || $lhp->thu == "_") ? "Chưa xếp" : $lhp->thu;
					echo " | ";
					echo ($lhp->tiet == "" || $lhp->tiet == "_") ? "Chưa xếp" : $lhp->tiet;
					echo "<br/>";
				}
				?>
				</td>
				<td align="center">
				<?php 
				if ($solop > 14){
				echo '<h2><span class="label label-warning">'.$solop.' lớp</span></h2>';
				}else{
					echo '<h2><span class="label label-success">'.$solop.' lớp</span></h2>';
				}
				?>
				
				</td>
				<td>
				<?php
				if ($item->phong != "_"){
				?>
				
				<?php } ?>
				</td>
				<td class=" ">
				@php 
					$roomId = (trim($item->phong) == '' || $item->phong == '_') ? 'chuaxep' : $item->phong; 
				@endphp
				<a href="<?php echo route("ad.dsphong", $roomId);?>"><button class="btn btn-primary">Xem chi tiết</button></a>
				<br/>
				<a href="<?php echo route("ad.dsphongHienThi", $roomId);?>"><button class="btn btn-success">Hiển thị</button></a>
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
				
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
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop