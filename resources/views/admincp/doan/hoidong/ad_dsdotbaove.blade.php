@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Đợt bảo vệ &nbsp;&nbsp;
          
		  </h2>
		  <a style="float:right" href="/admincp/hoi-dong/them-dot-bao-ve"><button class="btn btn-success">Thêm đợt bảo vệ</button></a>
		   
		  
		  
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Tên đợt bảo vệ</th>
			<th>Ngày bắt đầu</th>
            <th>Ngày kết thúc</th>
            <th>Học kỳ - Năm học</th>
            
            <th>Thao tác</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php
			$khoa = session()->get('emailphutrach') == "" ? null : session()->get('emailphutrach');
			
		
			$danhsachdot = DB::select("SELECT a.id AS iddot, a.*, b.* FROM table_doan_dot AS a, table_namhoc_hocky AS b WHERE a.namhoc = b.id AND a.hocky = b.hocky AND a.namhoc = ? AND a.hocky = ? ORDER BY a.namhoc DESC, a.hocky DESC", [$nhHienhanh['id'], $nhHienhanh['hocky']]);
			
			
			foreach($danhsachdot as $s){
				
			
			
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php echo $stt; $stt++;?>
				</td>
                <td>
					<?php echo $s->ten;?>
				</td>
				<td width="">
				
				<?php echo $s->ngaybatdau;?>
				</td>
				
				<td width="">
				
				<?php echo $s->ngayketthuc;?>
				</td>
					
				
				<td width="">
				Học kỳ <?php echo $s->hocky;?> Năm học <?php echo $s->nambatdau;?>-<?php echo $s->namketthuc;?>
				</td>
				
			
				
               
                <td>
				<a href="/admincp/hoi-dong/danh-sach-hoi-dong/<?php echo $s->iddot;?>"><button class="btn btn-success">Xem chi tiết</button></a>

				<a href="/admincp/hoi-dong/sua-dot-bao-ve/<?php echo $s->iddot;?>"><button class="btn btn-primary">Sửa</button></a>
				<?php
				if (session()->get('email') == "ttthuy@vku.udn.vn" || session()->get('email') == "nttngan@vku.udn.vn" || session()->get('email') == "natuan@vku.udn.vn"){?>
				<a onclick="return confirm('Bạn có chắc chắn muốn xóa không ? Đây là hành đông rất nguy hiểm')" href="/admincp/hoi-dong/xoa-dot-bao-ve/<?php echo $s->iddot;?>"><button class="btn btn-danger">Xóa</button></a>
				<br/>
				<?php } ?>
				<br/>
				<a target="_blank" href="/danh-sach-khong-cho-bao-ve/<?php echo $s->iddot;?>"><button class="btn btn-danger">Danh sách không được bảo vệ</button></a>
				<a target="_blank" href="/danh-sach-cho-bao-ve/<?php echo $s->iddot;?>"><button class="btn btn-primary">Danh sách bảo vệ</button></a>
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