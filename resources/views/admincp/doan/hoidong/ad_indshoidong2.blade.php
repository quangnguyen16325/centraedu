<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            .title{
                font-size: 20px;
                padding-top:50px;
            }
            table {
                border-collapse: collapse;
            }
            #table3 td{
              font-size: 14px;
            }

             #table2 th, td{
              font-size: 16px;
            }

            #table1 td {
                
                font-size: 12.5px;
                border: 1px solid black;
            }

            #table1 th{
                
                font-size: 10px;
                border: 1px solid black;
            }

            #table1 td.name{
              border-left-style: none;
            }

            #table4{
              margin-top:40px;
            }
            #table4 th, td{           
                font-size: 13px;               
            }
            .indanhsach{
                page-break-after:always;
            }
        </style>

    </head>
<body>
	  <table width="100%"  id="table3" id="section-to-print">
	 
        <tr>
            <td align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
            <td align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
            
        </tr>
        <tr>
            <td align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
            <td align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
            		<?php 
					
	$svid = $dssinhvien[0]->sv_lophocphan_id;
	
	$chitiet = DB::select("SELECT a.*, b.* FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.id=?", [$svid]);
		 ?>
		 <?php
		 foreach($danhsachchitiet as $s){
		?>
        </tr>
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b style="text-transform: uppercase">CHI TIẾT <?php echo $chitiet[0]->tenhocphan;?> - <?php echo $s->ten;?></b></span></td>
        </tr>

    </table>
    	
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
         <b>  Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td>Ngày thi: <?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?></b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần:<b><?php echo $chitiet[0]->tenhocphan;?> - <?php echo $s->ten;?></b>
          </td>
           
          <td width="50%">Giờ thi: <?php echo $s->giovaosang;?>    		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Phòng thi: <?php echo $s->tenphong;?>   </td>
        </tr>
           <tr>
          <td>
            Số tín chỉ: <?php echo $chitiet[0]->soTC;?>
          </td>
           
          <td>Thành viên HĐ: <?php echo $s->tenthanhvien1;?> - <?php echo $s->tenthanhvien2;?></td>
        </tr>
        
    </table>
      
	   <?php

			}
			?>
			<style>
			@media print{@page {size: landscape}}
			</style>
	   <table border="1" id="table1">
          <thead>
				<tr>
				  <th rowspan="3" width="1%">STT</th>
				  <th colspan="4" width="40%">THÔNG TIN SINH VIÊN</th>
				  <th colspan="4" width="50%">TÌNH HÌNH THI</th>
				  <th rowspan="3" width="6%">GHI CHÚ</th>
				</tr>
				<tr>
				  <th rowspan="2" >SỐ THẺ</th>
				  <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
				  <th rowspan="2" width="5%">LỚP SH</th>
				  <th rowspan="2" width="5%">ĐỀ TÀI</th>
				  
				  
				  <th colspan="2">ĐIỂM</th>
				  
				  <th rowspan="2">Quá trình làm đồ án</th>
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
				$nhom = DB::select("SELECT  a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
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
            <td><div style="width:1px">{!! strtoupper($item->masv) !!}</div></td>
            <td>{!! $item->hodem !!}</td>
            <td class="name" >{!! $item->ten !!}</td>
            <td align="center">{!! $item->tenlop !!}</td>
            <td><div style="width:300px">{!! $item->tendetai !!}</div></td>
            <td></td>
            <td></td>
            <td>
			
			<?php
			$nhom = DB::select("SELECT  *  FROM table_svlophocphan WHERE id = ?", [$item->sv_lophocphan_id]);
				if (count($nhom) > 0) {
					if ($nhom[0]->diem_phu == ",,,,"){
						
					}
					else{
						
						
						$nhom[0]->diem_phu = explode(",", $nhom[0]->diem_phu);
						$nhom[0]->diem_phu = $nhom[0]->diem_phu[0];
						echo 'Điểm của GVHD: '.$nhom[0]->diem_phu;
					}
				}
			
			?>
			
			<br/>
			
			
			<?php
			 $ngay = str_replace("|", "", $item->filebaocao);
			 if ($ngay != ""){
				$ngay = explode("-", $ngay)[0];
				$ngays = explode("/", $ngay);
				$ngay = $ngays[count($ngays)-1];
				$thoigianupbaocao = gmdate("d/m/Y H:i", $ngay);
			 }
			 
			if ($item->filebaocao == "") {}
			else{
			?>
			
			Nộp báo cáo vào <?php echo $thoigianupbaocao;?>
			
			<?php } ?>
			
			</td>
            <td><?php
			if ($item->filebaocao == "") echo "<div style='text-align:center;width:100px'>Chưa nộp báo cáo</div>";
			?></td>
          </tr>
		 <?php } ?>
         
          </tbody>
        </table>
		
	  
	  <span style="" id="section-to-print">* <i>Số lượng sinh viên dự thi: .....</i></span>
    <table width="100%" id="table4">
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
	