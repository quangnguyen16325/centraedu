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


 <table style="font-size: 12px; margin-bottom:5px; padding:0px; line-height: 1.2;" width="100%">
            <tr>
                <td width="60%" align="center" >
                    ĐẠI HỌC ĐÀ NẴNG <br>
                    <b>TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN</b> <br>
                    <b>VÀ TR<span style='border-bottom: 1px solid #000; '>UYỀN THÔNG VIỆT</span> - HÀN</b>
                </td>
                <td align="center" width="60%" style="vertical-align: top;">
                    <b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b><br>
                    <b style='border-bottom: 1px solid #000; '>Độc lập - Tự do - Hạnh phúc</b>
                </td>
                
            </tr>
            
        </table>
		
	  <table width="100%"  id="table3" id="section-to-print">
       
     
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>DANH SÁCH SINH VIÊN DỰ THI KẾT THÚC HỌC PHẦN</b></span></td>
        </tr>

    </table>
	<?php 
	if (count($dssinhvien) == 0) return;
	
	$thieudiem = 0;
	
	$svid = $dssinhvien[0]->sv_lophocphan_id;
	$chitiet = DB::select("SELECT a.*, b.* FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.id=?", [$svid]);
		 
		 foreach($danhsachchitiet as $s){
		?>
             
			
				
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
         <b>  Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td>Ngày thi: <?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?></b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b><?php echo $chitiet[0]->tenhocphan;?> - <?php echo $s->ten;?></b>
          </td>
           
          <td width="50%">Giờ thi: <?php echo $s->giovaosang;?>    		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Phòng thi: <?php echo $s->tenphong;?> 

<?php
if ($s->online != "") {
	$s->online = str_replace("https://meet.google.com/", "", $s->online);
	echo " - Code: ".$s->online;
}

?>		  </td>
        </tr>
           <tr>
          <td>
            Số tín chỉ: <?php echo $chitiet[0]->soTC;?>
          </td>
           
          <td>Hội đồng: <?php echo $s->tenthanhvien1;?> - <?php echo $s->tenthanhvien2;?></td>
        </tr>
        
    </table>
      
	  <?php
function convert_number_to_words($number) {
 
$hyphen      = ' ';
$conjunction = '  ';
$separator   = ' ';
$negative    = 'âm ';
$decimal     = ' phẩy ';
$dictionary  = array(
0                   => 'Không',
1                   => 'Một',
2                   => 'Hai',
3                   => 'Ba',
4                   => 'Bốn',
5                   => 'Năm',
6                   => 'Sáu',
7                   => 'Bảy',
8                   => 'Tám',
9                   => 'Chín',
10                  => 'Mười',
11                  => 'Mười một',
12                  => 'Mười hai',
13                  => 'Mười ba',
14                  => 'Mười bốn',
15                  => 'Mười năm',
16                  => 'Mười sáu',
17                  => 'Mười bảy',
18                  => 'Mười tám',
19                  => 'Mười chín',
20                  => 'Hai mươi',
30                  => 'Ba mươi',
40                  => 'Bốn mươi',
50                  => 'Năm mươi',
60                  => 'Sáu mươi',
70                  => 'Bảy mươi',
80                  => 'Tám mươi',
90                  => 'Chín mươi',
100                 => 'trăm',
1000                => 'ngàn',
1000000             => 'triệu',
1000000000          => 'tỷ',
1000000000000       => 'nghìn tỷ',
1000000000000000    => 'ngàn triệu triệu',
1000000000000000000 => 'tỷ tỷ'
);
 
if (!is_numeric($number)) {
return false;
}
 
if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
// overflow
trigger_error(
'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
E_USER_WARNING
);
return false;
}
 
if ($number < 0) {
return $negative . convert_number_to_words(abs($number));
}
 
$string = $fraction = null;
 
if (strpos($number, '.') !== false) {
list($number, $fraction) = explode('.', $number);
}
 
switch (true) {
case $number < 21:
$string = $dictionary[$number];
break;
case $number < 100:
$tens   = ((int) ($number / 10)) * 10;
$units  = $number % 10;
$string = $dictionary[$tens];
if ($units) {
$string .= $hyphen . $dictionary[$units];
}
break;
case $number < 1000:
$hundreds  = $number / 100;
$remainder = $number % 100;
$string = $dictionary[$hundreds] . ' ' . $dictionary[100];
if ($remainder) {
$string .= $conjunction . convert_number_to_words($remainder);
}
break;
default:
$baseUnit = pow(1000, floor(log($number, 1000)));
$numBaseUnits = (int) ($number / $baseUnit);
$remainder = $number % $baseUnit;
$string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
if ($remainder) {
$string .= $remainder < 100 ? $conjunction : $separator;
$string .= convert_number_to_words($remainder);
}
break;
}
 
if (null !== $fraction && is_numeric($fraction)) {
$string .= $decimal;
$words = array();
foreach (str_split((string) $fraction) as $number) {
$words[] = $dictionary[$number];
}
$string .= implode(' ', $words);
}
 
return $string;
}
?>
				
            <?php

			}
			?>
	  <table border="1" id="table1">
          <thead>
				<tr>
				  <th rowspan="3" width="5%">STT</th>
				  <th colspan="4" width="50%">THÔNG TIN SINH VIÊN</th>
				  <th colspan="4" width="40%">TÌNH HÌNH THI</th>
				  <th rowspan="3" width="6%">GHI CHÚ</th>
				</tr>
				<tr>
				  <th rowspan="2" width="10%">SỐ THẺ</th>
				  <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
				  <th rowspan="2" width="9%">NGÀY SINH</th>
				  <th rowspan="2" width="5%">LỚP SH</th>
				  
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
            <td>{!! strtoupper($item->masv) !!}</td>
            <td>{!! $item->hodem !!}</td>
            <td class="name" >{!! $item->ten !!}</td>
            <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
            <td align="center">{!! $item->tenlop !!}</td>
            
            <td></td>
            
			<?php $diem_item = explode(",",$item->diem_phu); ?>
            <td align="center">{!! $diem_item[3] !!}</td>
			<td align="center"><span style="font-size: 12px;"><?php echo convert_number_to_words($diem_item[3]); ?><span></td>  
            <td><?php
			//if ($item->filebaocao == "") echo "Chưa nộp báo cáo";
			
			if ($diem_item[3] == ""){
						  $thieudiem++;
					}
			?></td>
          </tr>
		 <?php } ?>
         
			
          </tbody>
        </table>
		
	  
	  <span id="section-to-print">* <i>Số lượng sinh viên dự thi: .....</i></span>
    <table width="100%" id="table4">
      <tr>
        <th align="center">CÁC CÁN BỘ CHẤM THI</th>
        <th align="center">KHOA (BỘ MÔN) DUYỆT</th>
        
      </tr>
      <tr>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        
      </tr>
    </table>
	<script type="text/javascript">
   <?php
                         if ($thieudiem > 0){
                          ?>
                          alert("Có <?php echo $thieudiem;?> sinh viên thiếu điểm. Đề nghị GV kiểm tra lại trước khi in bảng điểm.\r\nLưu ý: \r\n- Nếu SV vắng thi không có lý do phải điền 0 điểm.\r\n- Nếu được duyệt vắng thi, hoãn thi thì để trống.");
						  window.print();
                          <?php
                          }else{
                          ?>
  window.print();
						  <?php } ?>
</script>
	
  </div>
