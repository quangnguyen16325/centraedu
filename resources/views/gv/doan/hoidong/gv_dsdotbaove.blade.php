@extends('gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách các đợt bảo vệ đồ án học phần <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
            
				
              @foreach ($namhoc as $item)
                <?php
                $namhientai = "";
                
                if (Session::get('namhoc')==$item['id']){
                    echo "năm học ".$item['nambatdau'] ." - ". $item['namketthuc'];
					break;
				}
				?>
              @endforeach
		  </h2>
		  
		 <?php
		 
			//$monkhoaluan = DB::select("SELECT values FROM table_hocphan_loai WHERE type=7");
			$khoaluan = "170,171";
			$danhsachdot = DB::select("SELECT DISTINCT(a.id) AS iddot, a.*, b.* FROM table_doan_dot AS a, table_namhoc_hocky AS b, table_doan_hoidong AS c WHERE a.namhoc = b.id AND a.hocky = b.hocky AND c.dot_id = a.id AND (c.thanhvien1 = ".$ttGv->id." OR c.thanhvien2 = ".$ttGv->id." OR c.thanhvien3 = ".$ttGv->id." OR c.thanhvien4 = ".$ttGv->id." OR c.thanhvien5 = ".$ttGv->id.") AND a.id_hocphan NOT IN(".$khoaluan.")");
			
			$danhsachdotkhoaluan = DB::select("SELECT DISTINCT(a.id) AS iddot, a.*, b.* FROM table_doan_dot AS a, table_namhoc_hocky AS b, table_doan_hoidong AS c WHERE a.namhoc = b.id AND a.hocky = b.hocky AND c.dot_id = a.id AND (c.thanhvien1 = ".$ttGv->id." OR c.thanhvien2 = ".$ttGv->id." OR c.thanhvien3 = ".$ttGv->id." OR c.thanhvien4 = ".$ttGv->id." OR c.thanhvien5 = ".$ttGv->id.") AND a.id_hocphan IN(".$khoaluan.")");
			
		 ?>
        
        <div class="clearfix"></div>
      </div>
	  
	  
	  <?php
	  if (count($danhsachdotkhoaluan) > 0){
		 ?>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
			<div class="alert alert-success"><i class="fa fa-table"></i><b> HỘI ĐỒNG KHÓA LUẬN TỐT NGHIỆP</b></div>
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Tên đợt bảo vệ</th>
			<th>Ngày bắt đầu</th>
            <th class="hidden-xs">Ngày kết thúc</th>
            <th class="hidden-xs">Học kỳ - Năm học</th>
            
            <th>Thao tác</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
		 
			
			foreach($danhsachdotkhoaluan as $s){
				
			
			?>
              <tr class="even pointer">
                <td class="hidden-xs " align="center">
					<?php echo $stt; $stt++;?>
				</td>
                <td>
					<?php echo $s->ten;?>
					
					<?php
					
					$time = strtotime($s->ngayketthuc);
					
					
					if (time()  > $time + 24*3600){
						echo "<br/><span style='color: red'>Buổi chấm đồ án đã diễn ra thành công</span>";
					}else if (time()  > $time){
						echo "<br/><span style='color: blue; font-weight:bold;'>Hôm nay tổ chức hội đồng</span>";
					}else{
						$tru = $time - time();
						$ngay = round($tru / 3600 / 24);
						echo "<br/><span style='color: #008000'>Còn <span class='badge badge-warning'>".$ngay."</span> ngày nữa diễn ra</span>";
					}
					?>
				</td>
				<td width="">
				
				<span class="badge"><?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?></span>
				</td>
				
				<td class="hidden-xs" width="">
				
				<span class="badge"><?php echo date_format(new DateTime($s->ketthuc), "d/m/Y");?>
				</span>
				</td>
					
				
				<td class="hidden-xs" width="">
				
				Học kỳ <?php echo $s->hocky;?> - <?php echo $s->nambatdau;?>-<?php echo $s->namketthuc;?>
				</td>
				
			
				
               
                <td>
				
				<a href="/gv/danh-sach-hoi-dong/<?php echo $s->iddot;?>">
					<button class="btn btn-<?php
				if (time()  > $time + 24*3600){
						echo "light";
					}else if (time()  > $time){
						echo "primary";
					}else{
					echo "success";
				}
				?>">Xem chi tiết</button>
				</a>
				</td>
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
      </div>
	  
	  <?php 
	  }
	  ?>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
			<div class="alert alert-success"><i class="fa fa-table"></i><b> Hội đồng Đồ án học phần</b></div>
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Tên đợt bảo vệ</th>
			<th>Ngày bắt đầu</th>
            <th class="hidden-xs">Ngày kết thúc</th>
            <th class="hidden-xs">Học kỳ - Năm học</th>
            
            <th>Thao tác</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
		 
			
			foreach($danhsachdot as $s){
				
			
			?>
              <tr class="even pointer">
                <td class="hidden-xs " align="center">
					<?php echo $stt; $stt++;?>
				</td>
                <td>
					<?php echo $s->ten;?>
					
					<?php
					
					$time = strtotime($s->ngayketthuc);
					
					
					if (time()  > $time + 24*3600){
						echo "<br/><span style='color: red'>Buổi chấm đồ án đã diễn ra thành công</span>";
					}else if (time()  > $time){
						echo "<br/><span style='color: blue; font-weight:bold;'>Hôm nay tổ chức hội đồng</span>";
					}else{
						$tru = $time - time();
						$ngay = round($tru / 3600 / 24);
						echo "<br/><span style='color: #008000'>Còn <span class='badge badge-warning'>".$ngay."</span> ngày nữa diễn ra</span>";
					}
					?>
				</td>
				<td width="">
				
				<span class="badge"><?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?></span>
				</td>
				
				<td class="hidden-xs" width="">
				
				<span class="badge"><?php echo date_format(new DateTime($s->ketthuc), "d/m/Y");?>
				</span>
				</td>
					
				
				<td class="hidden-xs" width="">
				
				Học kỳ <?php echo $s->hocky;?> - <?php echo $s->nambatdau;?>-<?php echo $s->namketthuc;?>
				</td>
				
			
				
               
                <td>
				
				<a href="/gv/danh-sach-hoi-dong/<?php echo $s->iddot;?>">
					<button class="btn btn-<?php
				if (time()  > $time + 24*3600){
						echo "light";
					}else if (time()  > $time){
						echo "primary";
					}else{
					echo "success";
				}
				?>">Xem chi tiết</button>
				</a>
				</td>
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@stop