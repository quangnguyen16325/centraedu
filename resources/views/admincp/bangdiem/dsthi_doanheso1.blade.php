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
      $count = 1; 
      $duoi=0;
      $tren=is_array($soluongsv) ? $soluongsv[0] : 0;  
      $temp=1;
      array_push($soluongsv, "10");
    ?>
    @for($i=0; $i<$solop; $i++) 
    <p class="indanhsach">
    <table width="100%" id="table3" >
        <tr>
            <td align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
            <td align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
        </tr>
        <tr>
            <td align="center"><b>KHOA CÔNG <u>NGHỆ THÔNG TIN VÀ TRUY</u>ỀN THÔNG</b></td>
            <td align="center"><u><b>Độc lập - Tự do - Hạnh phúc</b></u></td>
        </tr>
        
        <tr>
            @if($loai==2)
              <td align="center" colspan="2" height="100"><span class="title"><b>DANH SÁCH SINH VIÊN DỰ THI VÀ KẾT QUẢ THI GIỮA HỌC KỲ</b></span></td>
            @else
              <td align="center" colspan="2" height="100">
              <span class="title"><b>DANH SÁCH SINH VIÊN DỰ THI KẾT THÚC HỌC KỲ</b></span>
            </td>
            @endif
        </tr>
    </table>
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td width="50%">Ngày thi: <b>{!! $ngaythi[$i] !!}</b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b>{!! $lopthi[$i] !!}</b>
          </td>
           
          <td>Giờ thi: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>{!! $giothi[$i] !!}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Phòng thi: <b>{!! $phongthi[$i] !!}</b></td>
        </tr>
        <tr>
          <td>
            Số tín chỉ: <b>{!! $sotc["soTC"] !!}</b>
          </td>
           
          <td>Khoa CNTT-TT:   </td>
        </tr>
    </table>
    <table width="100%" id="table1">
      <thead>
        @if($loai==2)
          <tr>
            <th rowspan="3" width="5%">STT</th>
            <th colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
            <th colspan="5" width="40%">TÌNH HÌNH THI</th>
            <th rowspan="3" width="6%">GHI CHÚ</th>
          </tr>
          <tr>
            <th rowspan="2" width="10%">SỐ THẺ</th>
            <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
            <th rowspan="2" width="9%">NGÀY SINH</th>
            <th rowspan="2" width="5%">LỚP SH</th>
            <th rowspan="2" width="5%">MÃ ĐỀ THI</th>
            <th rowspan="2" width="8%">CHỮ KÝ SINH VIÊN DỰ THI</th>
            <th rowspan="2" width="5%">HÌNH THỨC XỬ LÝ VI PHẠM KỶ LUẬT</th>
            <th colspan="2">ĐIỂM</th>
          </tr>
          <tr>
            <th width="5%">SỐ</th>
            <th width="6%">CHỮ</th>
          </tr>
        @else
			
          <tr>
            <th rowspan="3" width="5%">STT</th>
            <th colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
            @if($trongso==2)
              <th colspan="2" width="50%">GIẢNG VIÊN HD</th>
			@elseif($trongso==5)
            @else
              <th colspan="2" width="50%">ĐIỂM</th>
            @endif
            @if($trongso==2)
              <th colspan="3" width="40%">THI KẾT THÚC</th>
            @elseif($trongso==4)
              <th colspan="5" width="40%">THI KẾT THÚC</th>
            @elseif($trongso==5)
              <th colspan="3" width="40%">THI KẾT THÚC</th>
            @else
              <th colspan="4" width="40%">THI KẾT THÚC</th>
            @endif
            <th rowspan="3" width="6%">GHI CHÚ</th>
          </tr>
          <tr>
            <th rowspan="2" width="9%">SỐ THẺ</th>
            <th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
            <th rowspan="2" width="10%">NGÀY SINH</th>
            <th rowspan="2" width="5%">LỚP SH</th>
			
			 @if($trongso==2)
              <th colspan="2" width="5%">ĐIỂM KẾT THÚC</th>
              <th rowspan="2" width="8%">CHỮ KÝ SINH VIÊN DỰ THI</th>            
			@elseif($trongso==5)
				
              <th rowspan="2" width="8%">CHỮ KÝ SINH VIÊN DỰ THI</th>            
			  <th colspan="2" width="5%">ĐIỂM KẾT THÚC</th>
            @else
              <th rowspan="2" width="8%">CHỮ KÝ SINH VIÊN DỰ THI</th>
              <th colspan="2" width="5%">ĐIỂM KẾT THÚC</th>
            @endif
			
			
            @if($trongso==2)
              <th rowspan="2" width="5%">SỐ</th>
              <th rowspan="2" width="8%">CHỮ</th>
            @elseif($trongso==5)
              
            @elseif($trongso==4)
              <th rowspan="2" width="4%">CHUYÊN CẦN (10%)</th>
              <th rowspan="2" width="4%">BT/TH/TL (20%)</th>
            @else
              <th rowspan="2" width="4%">CHUYÊN CẦN (20%)</th>
            @endif

            @if($trongso!=2 && $trongso!=5)
            <th rowspan="2" width="5%">MÃ ĐỀ THI</th>
            <th rowspan="2" width="5%">SỐ TỜ GIẤY THI</th>
            @endif

           
            
          </tr>
          <tr>
            <th width="5%">SỐ</th>
            <th width="8%">CHỮ</th>
          </tr>
        @endif
      </thead>
        <?php $stt=1;
		?>
        @foreach($dssvlhp as $item)
          @if($count <= $tren)
            @if($loai==2)
              <tr class="content">
                <td align="center">{!! $stt++ !!}</td>
                <td>{!! $item->masv !!}</td>
                <td>{!! $item->hodem !!}</td>
                <td class="name" >{!! $item->ten !!}</td>
                <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
                <td align="center">{!! $item->tenlop !!}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
            @else
              <tr class="content">
                <td align="center">{!! $stt++ !!}</td>
                <td align="center">{!! $item->masv !!}</td>
                <td>{!! $item->hodem !!}</td>
                <td class="name" >{!! $item->ten !!}</td>
                <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
                <td align="center">{!! $item->tenlop !!}</td>
                @if($trongso == 2)
                  <td align="center"></td>
                  <td align="center"></td>
				@elseif($trongso==5)
              
                @elseif($trongso == 4)
                  <td align="center"></td>
                  <td align="center"></td>
                @else
                  <td align="center"></td>
                @endif
                @if($trongso!=2 && $trongso!=5)
                  <td></td>
                  <td></td>
                @endif
                
                
                <td></td>
                <td align="center"></td>
                <td align="center"><span style="font-size: 7px;"></td>            
                <td align="center">
                  @if($item->trangthai == 1)
                  <span style="font-size: 7px;">***<span>
                  @elseif($item->trangthai == 2)
                  <span style="font-size: 7px;">Bổ sung HP</span>
                  @endif
				  
                </td>
              </tr>
            @endif
            <?php $count++; unset($dssvlhp[$count-2]); ?>              
          @endif
        @endforeach

        <?php 
          array_splice($soluongsv, 0, 1);
          $tren = $count+$soluongsv[0]-1;
        ?>
    </table>
    <span>* <i>Số lượng sinh viên dự thi: ..... </i></span>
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
  </p>
    @endfor
</body>
</html>
