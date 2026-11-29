@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê lớp học phần triển khai</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
          <div class="x_content">
             <div class="alert alert-info">
                Dữ liệu được thống kê theo <b>Năm học {!! $nhHienhanh->id ?? $namhoc[0]['id'] !!} - Học kỳ {!! $nhHienhanh->hocky ?? 1 !!}</b> đã chọn ở thanh công cụ phía trên.
             </div>
          </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp học phần tổ chức trong <b>HK <?php echo $nhHienhanh->hocky;?></b></h2>
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Khoa/Tổ</th>
            <th>Số lượng hệ ĐH</th>
            <th>Số lượng hệ CĐ</th>
            
            <th>Ghi chú</th>
          
          </tr>
          </thead>
          <tbody class="lophocphan">
		  <?php
		  
			$cb = "Tổ CB";
			$kts = "KTS&TMĐT";
			$khmt = "KHMT";
			$ktmt = "KTMT&ĐT";
			$i=0;
			//KIỂM TRA SỐ HỌC PHẦN TRONG HỌC KỲ
			$khmts = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan NOT LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $khmt]);
			$khmts_cd = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $khmt]);
			
			$ktmts = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan NOT LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $ktmt]);
			$ktmts_cd = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $ktmt]);
			
			$ktss = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan NOT LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $kts]);
			$ktss_cd = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $kts]);
			
			$cbs = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan NOT LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $cb]);
			$cbs_cd = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky = ? AND id_hocphan IN(SELECT id FROM table_hocphan WHERE khoa = ? AND tenhocphan LIKE '%*%')", [$nhHienhanh->id, $nhHienhanh->hocky, $cb]);
			
				
			
		  ?>
			<tr>
			<td>1</td>
			<td>Khoa Khoa học máy tính</td>
			<td><?php echo count($khmts);?></td>
			<td><?php echo count($khmts_cd);?></td>
			
			<td></td>
            </tr>
			<tr>
			<td>2</td>
			<td>Khoa Kỹ thuật máy tính và Điện từ</td>
			<td><?php echo count($ktmts);?></td>
			<td><?php echo count($ktmts_cd);?></td>
			
			<td></td>
            </tr>
			<tr>
			<td>3</td>
			<td>Khoa Kinh tế số & TMĐT</td>
			<td><?php echo count($ktss);?></td>
			<td><?php echo count($ktss_cd);?></td>
			
			<td></td>
            </tr>
			<tr>
			<td>4</td>
			<td>Tổ Cơ bản</td>
			<td><?php echo count($cbs);?></td>
			<td><?php echo count($cbs_cd);?></td>
			
			<td></td>
            </tr>
			
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
  

  <!-- /top tiles -->
<!-- /page content -->
@stop