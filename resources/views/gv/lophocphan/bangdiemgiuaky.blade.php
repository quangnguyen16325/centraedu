<!DOCTYPE html>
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
                
                font-size: 14px;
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
        </style>
    </head>
<body>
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
if (isset($dictionary[$number])){
	$string = $dictionary[$number];
}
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


 <table style="font-size: 12px; margin-bottom:5px; padding:0px; line-height: 1.2;" width="100%">
            <tr>
                <td align="center" width="50%">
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
		<img src="https://daotao.vku.udn.vn/gv/bang-diem-giua-ky-qr/<?php echo $id;?>" style="position:absolute; top: 50px; right:0px; margin-right: 20px; height:150px" />
    <table width="100%" id="table3" >
        
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>BẢNG ĐIỂM THÀNH PHẦN</b></span></td>
        </tr>

    </table>
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td width="50%"> </td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b>{!! $lophp["tenlop"] !!}</b>
          </td>
           <?php
		   
		   ?>
          <td>Số tín chỉ: <b>{!! $sotc["soTC"] !!}</b> </td>
        </tr>
        <tr>
          <td>
            
          </td>
           
          <td></td>
        </tr>
    </table>
    <table width="100%" id="table1">
      <thead>
        <tr>
          <th rowspan="3" width="5%">STT</th>
          <th colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
		  <?php
		  if (count($trongso) >= 4) {
				  ?>
				  <th colspan="3" width="50%">ĐIỂM</th>
				  <?php
			  }	
			  else if (count($trongso) == 3) {
				  ?>
				  <th colspan="2">ĐIỂM</th>
				  <?php
			  }		  
		  ?>
          
          
          <th rowspan="3" width="6%">GHI CHÚ</th>
        </tr>
        <tr>
          <th rowspan="2" width="9%">SỐ THẺ</th>
          <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
          <th rowspan="2" width="10%">NGÀY SINH</th>
          <th rowspan="2" width="5%">LỚP SH</th>
		  
		  <?php
		  
		  if (count($trongso) == 3) {
			  ?>
			  <th rowspan="2" width="4%">CHUYÊN CẦN (20%)</th>
			<th rowspan="2" width="4%">GIỮA KỲ (20%)</th>
			  <?php
			  // 226
		  }
		  
		  else if (count($trongso) >= 4) {
			  // 1225
			  
			 ?>
          <th rowspan="2" width="4%">CHUYÊN CẦN (10%)</th>
          <th rowspan="2" width="4%">BT/TH/TL (20%)</th>
          <th rowspan="2" width="4%">GIỮA KỲ (20%)</th>
			 <?php
		  }
		  else if (count($trongso) == 1) {
			  // 1
		  }
		  ?>

          
          
        </tr>
       
      </thead>
        <?php $stt=1; $thieudiem = 0;?>
        @foreach($dssvlhp as $item)
		<?php
		
		
		if ($req->clear != ""){
			$item->diem_phu  = ",,,,";
		}
		
		?>
          <tr class="content">
            <td align="center">{!! $stt++ !!}</td>
            <td align="center">{!! $item->masv !!}</td>
            <td>{!! $item->hodem !!}</td>
            <td class="name" >{!! $item->ten !!}</td>
            <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
            <td align="center">{!! $item->tenlop !!}</td>
            <?php $diem_item = explode(",",$item->diem_phu); ?>
			<?php
		  
			  if (count($trongso) == 3) {
				  ?>
				  <td align="center">{!! $diem_item[0] !!}</td>
					<td align="center">{!! $diem_item[2] !!}</td>
				  <?php
				  
					
					if ($diem_item[0] == "" || $diem_item[2] == ""){
						  $thieudiem++;
					}
				  // 226
			  }
			  
			  else if (count($trongso) >= 4) {
					if ($diem_item[0] == "" || $diem_item[2] == "" || $diem_item[3] == ""){
						  $thieudiem++;
					}
				  // 1225
				 ?>
			  <td align="center">{!! $diem_item[0] !!}</td>
            <td align="center">{!! $diem_item[1] !!}</td>
			<td align="center">{!! $diem_item[2] !!}</td>
				 <?php
			  }
			  else if (count($trongso) == 1) {
				  // 1
			  }
			  
			  
			  ?>
            
           
            
            
            <td></td>
          </tr>
          @endforeach
    </table>
    <span>* <i>Số lượng sinh viên dự thi: .....</i></span>
    <table width="100%" id="table4">
      <tr>
        <th align="center">CÁC CÁN BỘ CHẤM THI</th>
        <th align="center">KHOA (BỘ MÔN) DUYỆT</th>
        <th align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </th>
      </tr>
      <tr>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</i></td>
      </tr>
    </table>
<script type="text/javascript">

 <?php
                         if ($thieudiem > 0){
                          ?>
                          alert("Có <?php echo $thieudiem;?> sinh viên thiếu điểm CC/BT/GK. Đề nghị GV kiểm tra lại trước khi in bảng điểm.\r\nLưu ý: \r\n- Nếu SV vắng thi không có lý do phải điền 0 điểm.\r\n- Nếu được duyệt vắng thi, hoãn thi thì để trống.");
						  window.print();
                          <?php
                          }else{
                          ?>
  window.print();
						  <?php } ?>
</script>
</body>
</html>
