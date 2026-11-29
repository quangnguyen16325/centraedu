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

?>

 <table style="font-size: 12px; margin-bottom:5px; padding:0px; line-height: 1.2;" width="100%">
            <tr>
                <td align="center" >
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
		
    <table width="100%" id="table3" >
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>DANH SÁCH SINH VIÊN DỰ THI VÀ KẾT QUẢ THI GIỮA HỌC KỲ</b></span></td>
        </tr>
    </table>
    <table width="100%" id="table2">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $nhHienhanh["hocky"] !!} Năm học {!! $nhHienhanh["nambatdau"] !!}-{!! $nhHienhanh["namketthuc"] !!}</b>
          </td>
          
          <td width="50%">Ngày thi: </td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b>{!! $lophp["tenlop"] !!}</b>
          </td>
           
          <td>Giờ thi: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Phòng thi:</td>
        </tr>
        <tr>
          <td>
            Số tín chỉ: <b>{!! $sotc["soTC"] !!}</b>
          </td>
           
          <td>Khoa CNTT-TT:         </td>
        </tr>
    </table>
    <table width="100%" id="table1">
      <thead>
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
      </thead>
        <?php $stt=1; ?>
        @foreach($dssvlhp as $item)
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
          @endforeach
    </table>
    <span>* <i>Số lượng sinh viên dự thi: .....</i></span>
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
</body>
</html>
