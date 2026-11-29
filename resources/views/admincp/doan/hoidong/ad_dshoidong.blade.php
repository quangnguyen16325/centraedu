@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
	  <?php
	  
	  $temp = DB::select("SELECT a.namhoc AS anamhoc, a.hocky AS ahocky, a.*, b.* FROM table_doan_dot AS a, table_namhoc_hocky AS b WHERE a.hocky = b.hocky AND a.namhoc = b.id AND a.id = ?", [$id]);
	  if ($temp != null){
		  
	  ?>
        <h2>Danh sách Các hội đồng của  <?php echo $temp[0]->ten?> - học kỳ <?php echo $temp[0]->hocky;?>- năm học <?php echo $temp[0]->nambatdau." ".$temp[0]->namketthuc;?></h2>
	  
		  
		 <div style="float:right">
			<?php if ($temp[0]->anamhoc >= $nhHienhanh['id'] && $temp[0]->ahocky >= $nhHienhanh['hocky']){?>
			<a href="<?php echo route("ad.getThemHoiDong");?>?id=<?php echo $id;?>"><button class="btn btn-success">Thêm</button></a>
			<?php } ?>
		 </div>
		 <?php } ?>  
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Tên hội đồng</th>
			<th>Phòng</th>
			<th>Số lượng</th>
            <th>Ngày bắt đầu</th>
            <th>Giờ</th>
            <th>Thành viên hội đồng </th>
            
            <th>Thao tác</th>
            <th>So khớp / Khóa điểm</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
			$tong = 0;
			
			foreach($danhsachchitiet as $s){
				
			
			
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php echo $stt++;?>
				</td>
                <td>
					
					<?php echo $s->ten;?>
					<br/>
					<?php if ($temp[0]->namhoc >= $nhHienhanh['id'] && $temp[0]->hocky >= $nhHienhanh['hocky']){?>
					<a href="{{ route('ad.getSuaHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-success">Cập nhật</button></a>
					<a onclick="return confirm('Bạn có chắc chắn muốn xóa hay không? Đây là hành động rất nguy hiểm và không thể khôi phục?')" href="{{ route('ad.getXoaHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-danger">Xóa</button></a>
					<?php } ?>
					<br/>
					<?php
					$select = DB::select("SELECT * FROM table_doan  WHERE hoidong_id = ? ", [$s->idhoidong]);
						echo count($select)." sinh viên";
					
					?>
				</td>
				<td width="">
				
				<b><?php echo $s->tenphong;?></b>
				(Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?></br>
				<a target="_blank" href="<?php echo $s->phongonline;?>">Link phòng online</a>
				</td>
				
				<td width="">
					<?php
					$sl = DB::select("SELECT COUNT(doan_chitiet_id) AS sl FROM table_doan WHERE hoidong_id = ".$s->idhoidong);
					echo $sl[0]->sl;
					$tong+=$sl[0]->sl;
			
			
			?>
				
				</td>
				<td width="">
				
				<?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?>
				</td>
				
				<td width="">
				
				<?php echo $s->giovaosang;?>
				</td>
					
				
				<td width="">
				<?php echo $s->tenthanhvien1;?>
				<br/>
				<?php echo $s->tenthanhvien2;?>
				<br/>
				<?php 
				if ($s->thanhvien3 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien3]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				
				if ($s->thanhvien4 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien4]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				
				if ($s->thanhvien5 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien5]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				?>
				
				</td>
                <td>
				
				<a href="{{ route('ad.getInDSHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-primary">Xem danh sách</button></a>
				<a target="_blank" href="{{ route('home.getInDSHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-warning">Danh sách web</button></a>
				<a href="{{ route('ad.getInDSHoiDong2', ['id' => $s->idhoidong]) }}"><button class="btn btn-primary">In chi tiết</button></a>
				<a href="{{ route('ad.getInDSHoiDong3', ['id' => $s->idhoidong]) }}"><button class="btn btn-primary">In danh sách thi</button></a>
				<a href="{{ route('ad.getXemDiemHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-success">Xem lại điểm</button></a>
				<br/>
				<?php
				if ($s->atrangthai == 0){
				?>
				<a href="{{ route('ad.getNhapDiemHoiDong', ['id' => $s->idhoidong]) }}"><button class="btn btn-success">Nhập điểm hội đồng</button></a>
				<?php } ?>
				<br/>
				
				</td>
				<td>
					<?php 
					if (session()->get('emailphutrach') == ""){
						if ($s->atrangthai == 0){
						
						
						?>
						<a href="{{ route('ad.sokhopdoan', ['id' => $s->idhoidong]) }}"><button class="btn btn-warning">Khảo thí<br/>so khớp KHÓA</button></a>
					<?php } else if ($s->atrangthai == 1){?>
					<a href="{{ route('ad.mokhoadoan', ['id' => $s->idhoidong]) }}"><button class="btn btn-success">Khảo thí<br/>mở điểm</button></a>
					<?php 
						}
					} ?>
				</td>
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
		
		
		Danh sách dư án được bảo vệ là: <?php echo $tong;?>
		
      </div>
	
   
  
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@stop