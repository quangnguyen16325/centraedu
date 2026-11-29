@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-4">
                <h2>Kết quả xét học vụ</h2>
            </div>
            <div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <!-- Filters removed as they are now global -->
            </div>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
		<div class="alert alert-success">
		  <strong>Danh sách Buộc thôi học</strong> 
		</div>
		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp sinh hoạt</th>
            <th>Tình trạng</th>
            <th>Mô tả chi thiết</th>
            <th>Số quyết định</th>
			</tr>
          </thead>

		
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($ketqua as $item)
			<?php
			if ($item->type != 2 && $item->type != 5) continue;
			?>
				<tr>
				 <th><?php echo ++$stt;?></th>
            <th><?php echo $item->masv;?></th>
            <th><?php echo $item->hodem;?></th>
            <th><?php echo $item->ten;?></th>
            <th><?php echo $item->tenlop;?></th>
            <th><?php echo $item->status;?></th>
            <th><?php echo $item->description;?></th>
            <th><?php echo $item->id_quyetdinh_1;?></th>

				</tr>
            @endforeach
          </tbody>
        </table>
		
		
		<div class="alert alert-warning">
		  <strong>Danh sách Xin thôi học</strong> 
		</div>
		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp sinh hoạt</th>
            <th>Tình trạng</th>
            <th>Mô tả chi thiết</th>
            <th>Số quyết định</th>
			</tr>
          </thead>

		
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($ketqua as $item)
			<?php
			if ($item->type != 4) continue;
			?>
				<tr>
				 <th><?php echo ++$stt;?></th>
            <th><?php echo $item->masv;?></th>
            <th><?php echo $item->hodem;?></th>
            <th><?php echo $item->ten;?></th>
            <th><?php echo $item->tenlop;?></th>
            <th><?php echo $item->status;?></th>
            <th><?php echo $item->description;?></th>
            <th><?php echo $item->id_quyetdinh_1;?></th>

				</tr>
            @endforeach
          </tbody>
        </table>
		
		<div class="alert alert-warning">
		  <strong>Danh sách Xin tạm dừng</strong> 
		</div>
		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp sinh hoạt</th>
            <th>Tình trạng</th>
            <th>Mô tả chi thiết</th>
            <th>Số quyết định</th>
			</tr>
          </thead>

		
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($ketqua as $item)
			<?php
			if ($item->type != 3) continue;
			?>
				<tr>
				 <th><?php echo ++$stt;?></th>
            <th><?php echo $item->masv;?></th>
            <th><?php echo $item->hodem;?></th>
            <th><?php echo $item->ten;?></th>
            <th><?php echo $item->tenlop;?></th>
            <th><?php echo $item->status;?></th>
            <th><?php echo $item->description;?></th>
            <th><?php echo $item->id_quyetdinh_1;?></th>

				</tr>
            @endforeach
          </tbody>
        </table>
		
		<div class="alert alert-success">
		  <strong>Danh sách Xin quay trở lại</strong> 
		</div>
		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp sinh hoạt</th>
            <th>Tình trạng</th>
            <th>Mô tả chi thiết</th>
            <th>Số quyết định</th>
			</tr>
          </thead>

		
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($ketqua as $item)
			<?php
			if ($item->type != 7) continue;
			?>
				<tr>
				 <th><?php echo ++$stt;?></th>
            <th><?php echo $item->masv;?></th>
            <th><?php echo $item->hodem;?></th>
            <th><?php echo $item->ten;?></th>
            <th><?php echo $item->tenlop;?></th>
            <th><?php echo $item->status;?></th>
            <th><?php echo $item->description;?></th>
            <th><?php echo $item->id_quyetdinh_1;?></th>

				</tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
	
  <script type="text/javascript">

    
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop