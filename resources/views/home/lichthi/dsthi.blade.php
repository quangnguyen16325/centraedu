@section('pageTitle', 'Thời khóa biểu - Danh sách lớp học phần')
@include('home.common.header') 

<div class="container">
    <div class="row">
        
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>

<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
		
			<h2>DANH SÁCH DỰ THI KẾT THÚC HỌC PHẦN</h2>
			
			
            <div class="clearfix"></div>
        </div>
	</div>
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
      
	  
	  
    ?>
    
    <p class="indanhsach">
    <table width="100%" id="table3" >
        <tr>
            <td align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
            <td align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
        </tr>
        <tr>
            <td align="center"><b>TRƯỜNG Đ<u>ẠI HỌC CNTT&TT</u> VIỆT - HÀN</b></td>
            <td align="center"><u><b>Độc lập - Tự do - Hạnh phúc</b></u></td>
        </tr>
        
        <tr>
            
              
              <td align="center" colspan="2" height="100">
              <span class="title"><b>DANH SÁCH SINH VIÊN DỰ THI KẾT THÚC HỌC KỲ</b></span>
            </td>
            
        </tr>
    </table>
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td width="50%">Ngày thi: <b>{!! $ngaythi !!}</b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b>{!! $lopthi !!}</b>
          </td>
           
          <td>Giờ thi: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>{!! $giothi !!}</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Phòng thi: <b>{!! $phongthi !!}</b></td>
        </tr>
        <tr>
          <td>
            Số tín chỉ: <b>{!! $sotc["soTC"] !!}</b>
          </td>
           
          <td>Phòng KT&ĐBCL:   </td>
        </tr>
    </table>
    <table width="100%" id="table1" border="1">
      <thead>
        @if($loai==2)
         <tr style="text-align:center">
            <th rowspan="3" width="5%">STT</th>
            <th style="text-align:center" colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
            
            <th rowspan="3" width="6%">GHI CHÚ</th>
          </tr>
          <tr style="text-align:center">
            <th style="text-align:center"rowspan="2" width="10%">SỐ THẺ</th>
            <th style="text-align:center"rowspan="2" colspan="2">HỌ VÀ TÊN</th>
            <th style="text-align:center"rowspan="2" width="9%">NGÀY SINH</th>
            <th style="text-align:center"rowspan="2" width="5%">LỚP SH</th>
            
            
          </tr>
          <tr style="text-align:center">
            <th style="text-align:center"width="5%">SỐ</th>
            <th style="text-align:center"width="6%">CHỮ</th>
          </tr>
        @else
          <tr style="text-align:center">
            <th rowspan="3" width="5%">STT</th>
            <th style="text-align:center" colspan="5" width="50%">THÔNG TIN SINH VIÊN</th>
            
            <th style="text-align:center"rowspan="3" width="6%">GHI CHÚ</th>
          </tr>
          <tr style="text-align:center">
            <th style="text-align:center"rowspan="2" width="9%">SỐ THẺ</th>
            <th style="text-align:center"rowspan="2" colspan="2">HỌ VÀ TÊN</th>
            <th style="text-align:center"rowspan="2" width="10%">NGÀY SINH</th>
            <th style="text-align:center"rowspan="2" width="5%">LỚP SH</th>
           
          </tr>
        
        @endif
      </thead>
        <?php 
		$stt = 1;?>
        @foreach($dssvlhp as $item)
		<?php
		//NEU CHUA CO THI INSERT
		
		
		
		
		if ($Request->clear != ""){
			$item->diem_phu  = ",,,,";
		}
		?>
          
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
                  
                @elseif($trongso == 5)
                  
                @elseif($trongso == 4)
                  
                @else
                  
                @endif
                @if($trongso!=2 && $trongso!=1)
                @endif
                @if ($trongso!=1)
                <td></td>
				@endif
				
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
			  <?php
		
			?>
            
			
          @endif
        @endforeach

        <?php 
          
        ?>
    </table>
    
  </p>
   </div>
   </div>
   </div>
   
@include('home.common.footer') 