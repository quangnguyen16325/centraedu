@extends('gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên hội đồng 
         
		  </h2>
		  
		  
        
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
            <th>Ngày bắt đầu</th>
            <th>Giờ</th>
            <th>Thành viên hội đồng 1</th>
            <th>Thành viên hội đồng 2</th>
            
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
		 	
			foreach($danhsachchitiet as $s){
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php echo $stt;?>
				</td>
                <td>
					<?php echo $s->ten;?>
				</td>
				<td width="">
				
				<b><?php echo $s->tenphong;?></b> (Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?>
				</td>
				<td width="">
				
				<?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?>
				</td>
				
				<td width="">
				
				<?php echo $s->giovaosang;?>
				</td>
					
				
				<td width="">
				<?php echo $s->tenthanhvien1;?>
				
				</td>
				
			<td width="">
				<?php echo $s->tenthanhvien2;?>
				
				</td>
				
              
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
      </div>
	
  
	 <div class="x_title">
        <h2>Danh sách sinh viên</h2>
          
      </div>
	  <script>
	  function print(){
		  
				window.open('data:application/vnd.ms-excel,' + $('.download_danhsach').html());
				e.preventDefault();
			
	  }
	  </script>
	 <center><button type="button" onclick="print()" class="btn btn-success">In danh sách</span></center>
	   <div id="section-to-print">
	  <table width="100%" style="display:none" id="section-to-print">
        <tr>
            <td align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
            <td align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
            
        </tr>
        <tr>
            <td align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
            <td align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
            
        </tr>
        <tr>
            <td align="center">-----------------***-----------------</td>
            <td align="center">      -------------***-------------</td>
        </tr>
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>BẢNG ĐIỂM ĐỒ ÁN</b></span></td>
        </tr>

    </table>

    <table width="100%" style="display:none" id="section-to-print">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td width="50%"> </b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b></b>
          </td>
           
          <td>Số tín chỉ: <b></b></td>
        </tr>
        
    </table>
      <div class="x_content">
	  
	  <table border="1" class="download_danhsach">
          <thead>
				<tr>
				  <th rowspan="3" width="5%">STT</th>
				  <th colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
				  <th colspan="4" width="40%">TÌNH HÌNH THI</th>
				  <th rowspan="3" width="6%">GHI CHÚ</th>
				</tr>
				<tr>
				  <th rowspan="2" width="10%">SỐ THẺ</th>
				  <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
				  <th rowspan="2" width="9%">NGÀY SINH</th>
				  <th rowspan="2" width="5%">LỚP SH</th>
				  <th rowspan="2" width="5%">ĐỀ TÀI</th>
				  <th rowspan="2" width="8%">CHỮ KÝ SINH VIÊN DỰ THI</th>
				  
				  <th colspan="2">ĐIỂM</th>
				</tr>
				<tr>
				  <th width="5%">SỐ</th>
				  <th width="6%">CHỮ</th>
				</tr>
			  </thead>

		   <?php $stt=1;  ?>
           
          <tbody class="lophocphan">
		  <?php 
		  $dssinhvien_new = array();
		  
		 foreach($dssinhvien as $item){
			 
			 if ($item->nhom != ""){
				$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
				if (count($nhom) > 0) {
					$item->tendetai = $nhom[0]->tendetai."_";
					$item->dinhhuong = $nhom[0]->dinhhuong;
					$item->ketquadukien = $nhom[0]->ketquadukien;
					$item->filedecuong = $nhom[0]->filedecuong;
					$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
					$item->filebaocao = $nhom[0]->filebaocao;
					$item->chophepbaove = $nhom[0]->chophepbaove;
				}				
			}
			$new = $item;
			
			$dssinhvien_new[] = $new;
			
		 }
		 
		 
		 
		function cmp($a, $b)
		{
			return strcmp($a->tendetai, $b->tendetai);
		}
		usort($dssinhvien_new, "cmp");
		 
		foreach($dssinhvien_new as $item){
			if ($item->chophepbaove == "0") continue; 
			?>
		  <tr class="content">
            <td align="center">{!! $stt++ !!}</td>
            <td>{!! $item->masv !!}</td>
            <td>{!! $item->hodem !!}</td>
            <td class="name" >{!! $item->ten !!}</td>
            <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
            <td align="center">{!! $item->tenlop !!}</td>
            <td><div style="width:300px">{!! $item->tendetai !!}</div></td>
            <td></td>
            <td></td>
            <td></td>
            <td><?php
			if ($item->filebaocao == "") echo "Chưa nộp báo cáo";
			?></td>
          </tr>
		 <?php } ?>
         
			
          </tbody>
        </table>
		
	  </div>
	  <span style="display:none" id="section-to-print">* <i>Số lượng sinh viên dự thi: .....</i></span>
    <table width="100%" style="display:none" id="section-to-print">
      <tr>
        <th align="center">CÁC CÁN BỘ CHẤM THI</th>
        <th align="center">KHOA (BỘ MÔN) DUYỆT</th>
        <th align="center">CÁC CÁN BỘ COI THI</th>
      </tr>
      <tr>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
      </tr>
    </table>
	
	  </div>
	  <br/><br/><br/>
	
	<style>
	@media print {
  body * {
    visibility: hidden;
  }
  table {width: 100% !important}
  
  #section-to-print, #section-to-print * {
    visibility: visible !important;
	display:block  !important;
  }
 
}
	</style>
    </div>
	
    </div>
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@stop