@extends('sv.sv_master')
@section('content')
    <!-- page content -->

    <!-- top tiles -->
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row">
                      <div class="x_title row">
        <?php
		
		
		if (count($db) == 0) die();
		?>
			 
			<div class="col-md-5">
			
			<h2>Danh sách lớp sinh hoạt <?php echo $db[0]->tenlop;?></h2>
			</div>
			            
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
		
        <table  style="margin-top:-20px;" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Ảnh</th>
            <th>Họ đêm</th>
            <th>Tên</th> <th>mã sv</th>
            <th>Ngày sinh</th>
            <th>Giới tính</th>
            <th width="20%">Tên lớp sinh hoạt</th>
            <th>Điện thoại</th>
            <th>Email</th>
            <th>Ghi chú</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
			<?php
				$i=0;
				foreach ($db as $d){
					?>
						<tr>
						<td><?php echo ++$i;?></td>
						<td align="center"><img height="96" src='<?php echo env('CDN_URL');?>/sinhvien/{!! $d->masv  !!}.jpg' alt=""></td>
						<td><?php echo $d->hodem;?></td>
						<td><?php echo $d->ten;?></td><td><?php echo $d->masv;?></td>
						<td><?php echo $d->ngaysinh;?></td>
						<td><?php echo $d->gioitinh ? "Nữ" : "Nam";?></td>
						<td><?php echo $d->tenlop;?></td>
						<td><?php echo $d->dienthoai;?></td>
						<td><?php echo $d->aemail;?></td>
						<td>Đang cập nhật</td>
						</tr>
					<?php
				}
			?>
          </tbody>
		</table>
  </div>
  
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>


    <!-- /top tiles -->

    <!-- /page content -->
@stop