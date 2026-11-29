<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
             <style>
            body{
                font-family: "Times New Roman", Times, serif;
                margin-left:20px;
            }
            .title{
                font-size: 22px;
                padding-top:50px;
            }
            h5{
                font-size: 12px !important;
            }
            .diem table {
              border: 0.5px solid black;
              text-align: center;
            } 
            .diem th, .diem td {
              border: 1px solid black;
              text-align: center;
              padding-right: 3px;
              padding-left: 3px; 
              padding-top: 0px; 
              padding-bottom: 0px; 
            }
            .tenmon{
                 text-align: left !important;
            }
            .indanhsach{
                page-break-after:always;
            }

        </style>
    </head>
<body>
    <div class="container">
        <div class="row">
<p class="indanhsach">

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

</div>
<div class="text-center">
    <span class="text-center title"><b>KẾT QUẢ HỌC TẬP TOÀN KHÓA</b></span>
    </div>
    <b style="font-size: 12px">I. THÔNG TIN CÁ NHÂN</b>
    <table style="width: 100%; font-size: 11.5px; line-height: 1.2; padding: 1rem" >
        <tr>
            <td width="50%">Họ và tên: <b>{{$sinhvien->hodem}} {{$sinhvien->ten}}</b></td>
            <td width="50%">Mã sinh viên: <b>{{$sinhvien->masv}}</b></td>
        </tr>
        <tr>
            <td>
                Ngày sinh: <b>
                    <?php
                       $date=date_create($sinhvien->ngaysinh);
                       echo date_format($date,"d/m/Y");
                    ?> 
                    </b>
            </td>
            <td>Lớp: <b style="padding-right: 20px">{{$sinhvien->tenlop}}</b> Khóa học: <b>{{$sinhvien->khoahoc}}</b></td>
        </tr>
        <tr>
            <td>Nơi sinh: <b style="padding-right: 20px">{{$sinhvien->noisinh}}</b></td>
            <td>Trình độ: <b style="padding-right: 20px">Đại học</b> Hình thức đào tạo: <b>Chính quy</b></td>
        </tr>
        <tr>
            <td>Dân tộc: <b style="padding-right: 20px">{{$sinhvien->dantoc}}</b> Quốc tịch: <b>Việt Nam</b></td>
            <td>Ngành: <b> {{$sinhvien->tennganh}} </b></td>
        </tr>
    </table>

    
    <b style="font-size: 12px">II. ĐIỂM HỌC PHẦN</b>
    <?php 
         $dtb  = 0;
         $dtbc  = 0;
         $ttc = 0;
         $ttctl = 0;
     ?>
    @foreach($ds as $key=>$value)
        <?php $dtb+= $value->diemt10*$value->soTC;
              $dtbc+= $value->diemt4*$value->soTC;
              $ttc += $value->soTC;
        ?>
        @if ($value->diemchu=="A" || $value->diemchu=="B" || $value->diemchu=="C" || $value->diemchu=="D")
            <?php $ttctl += $value->soTC;?>
        @endif
    @endforeach
    
            <div class="diem row" style="width: 100%; float:left; margin:0 auto">
                <table style="width: 49%; font-size: 11px; page-break-after:always; line-height: 1.5; padding: 1rem">
                    <thead>
                        <tr style="">
                            <th style="width: 1%; font-size:9.5px;" rowspan="2">TT</th>
                            <th rowspan="2"  style="font-size:9.5px;">Tên học phần</th>
                            <th style="width: 5%; padding:1px 0px 0px 0px; font-size:9.5px;  line-height: 1.2;" rowspan="2">Số tín chỉ</th>
                            <th colspan="3" style="font-size:9.5px;">Điểm học phần</th>
                        </tr>
                        <tr>
                            <th style="width: 7%; padding:1px 0px 0px 0px; line-height: 1.2; font-size:9px;">Điểm 10</th>
                            <th style="width: 7%; padding:1px 0px 0px 0px; line-height: 1.2;font-size:9px;">Điểm chữ</th>
                            <th style="width: 7%; padding:1px 0px 0px 0px; line-height: 1.2; font-size:9px;">Điểm 4</th>
                        </tr>
                    </thead>
                     <?php 
            
                         $ttc1   = 0; 
                         $duoi  = 0;
                         $tren  = $sl/2;
                         //$tren  = 33;
                         $count = 0;
                     ?>
                    <?php $key ?>
                    @foreach($ds as $key=>$value)
                        @if($key < $tren)
                            <tr style="">
                                <td>{{$key+1}}</td>
                                <td class="tenmon" style="line-height: 1.2;">
                                    @if($value->noidung_bangdiem != '' || $value->noidung_bangdiem != NULL)
                                        {{$value->ghichu}} - {{$value->noidung_bangdiem}}
                                    @else
                                        {{$value->ghichu}}
                                    @endif
                                </td>
                                <td>{{$value->soTC}}</td>
                                <?php 
                                    $diemt10_cv = str_replace(".",",",$value->diemt10); 
                                    if($diemt10_cv == 10)
                                    {
                                                $diemt10_cv = 10;                
                                    }
                                    else
                                    {
                                        $diemt10_cv= str_replace(".",",",number_format((float)$value->diemt10/1, 1, '.', '')); 
                                    }                        
                                ?>
                                <td>{{$diemt10_cv}}</td>                        
                                <td>{{$value->diemchu}}</td>
                                <td>{{$value->diemt4}}</td>
                            </tr>
                            <?php 
                                $count++;
                                unset($ds[$count-1]); 
                            ?>
                        @endif
                    @endforeach
                        <?php                     
                            
                            $key = $key;
                        ?>
                </table>

                
                <table style="width: 49%; font-size: 11px; page-break-after:always; margin-left:10px; line-height: 1.5; padding: 1rem">
                    <thead>
                        <tr style="">
                            <th style="width: 1%; font-size:9.5px;" rowspan="2">TT</th>
                            <th rowspan="2" style="font-size:9.5px;">Tên học phần</th>
                            <th style="width: 5%; padding:1px 0px 0px 0px;  line-height: 1.2; font-size:9.5px;" rowspan="2">Số tín chỉ</th>
                            <th colspan="3" style="font-size:9.5px;">Điểm học phần</th>
                        </tr>
                        <tr>
                            <th style="width: 7%; padding:1px 0px 0px 0px;  line-height: 1.2; font-size:9px;"><span>Điểm </span>10</th>
                            <th style="width: 7%; padding:1px 0px 0px 0px;  line-height: 1.2; font-size:9px;">Điểm chữ</th>
                            <th style="width: 7%; padding:1px 0px 0px 0px;  line-height: 1.2; font-size:9px;">Điểm 4</th>
                        </tr>
                    </thead>
                     <?php $ttc2 = 0 ?>
                    
                    @foreach($ds as $key=>$value)
                    <tr>
                        <td>{{$key+1}}</td>
                        <td class="tenmon" style="line-height: 1.2;">
                            @if($value->noidung_bangdiem != '' || $value->noidung_bangdiem != NULL)
                                        {{$value->ghichu}} - {{$value->noidung_bangdiem}}
                                    @else
                                        {{$value->ghichu}}
                                    @endif
                        </td>
                        <td>{{$value->soTC}}</td>
                        <?php 
                            $diemt10_cv = str_replace(".",",",$value->diemt10); 
                            if($diemt10_cv == 10)
                            {
                                        $diemt10_cv = 10;                
                            }
                            else
                            {
                                $diemt10_cv= str_replace(".",",",number_format((float)$value->diemt10/1, 1, '.', '')); 
                            }                        
                        ?>
                        <td>{{$diemt10_cv}}</td>
                        <td>{{$value->diemchu}}</td>
                        <td>{{$value->diemt4}}</td>
                    </tr>
                    @endforeach
                </table>
                
            </div>
        <br><br>
       
        <div style="margin-top:10px">   
            
            
            
        </div>

	<b style="font-size: 12px">III. KẾT QUẢ TỐT NGHIỆP</b><br>
    <table width="100%" align="left" style="font-size: 11px" >

        <?php 
            $d = number_format((float)$dtbc/$ttctl, 2, '.', '');
            if($d<2)
                $xeploai = 'Yếu';
            elseif($d<2.5)
                $xeploai = 'Trung bình';
            elseif($d<3.2)
                $xeploai = 'Khá';
            elseif($d<3.6)
                $xeploai = 'Giỏi';
            else
                $xeploai = 'Xuất sắc';
        ?>

        <tr width="49%">
            <td>Khối lượng học tập tích lũy: </td>
            <td><b><?php echo number_format((float)$ttctl, 0, '.', '')?></b></td>
            <td width="2%"></td>
            <td>Xếp hạng tốt nghiệp: </h6></td>
            <td width="12%"><b><?php echo $xeploai ?></b></td>
            
            <td width="2%"></td>
            <td>Xếp hạng rèn luyện: </td>
            <td onclick="change()"><b id="doiketqua">Tốt</b></td>
            
        </tr>

       

        <tr width="49%">
            <?php $diemtb10_cv= str_replace(".",",",number_format((float)$dtb/$ttc, 2, '.', '')); ?>
            <td>Điểm trung bình chung tích lũy (Thang điểm 10): </td>
            <td><b><?php echo $diemtb10_cv ?></b></td>
            <td width="2%"></td>
            <td>Điểm trung bình chung tích lũy (Thang điểm 4): </td>
            <?php $diemtb14_cv= str_replace(".",",",number_format((float)$dtbc/$ttc, 2, '.', '')); ?>
            <td><b><?php echo $diemtb14_cv; ?></b></td>     
            <td width="2%"></td>   
            <td></td>   
            <td></td>
          
        </tr>
    </table>
    

    

    <table width="100%" align="center" style="font-size: 12px; line-height: 1.2; margin-top:5px;">
        <tr>
            <td></td>
            <td width="15%"></td>
            <td align="center"><i>Đà Nẵng,  ngày&nbsp;  24  &nbsp;tháng&nbsp;  <?php echo date("m");?></span>  &nbsp;năm {{$now['year']}}</i></td>
        </tr>
        <tr>
            <td align="center"></td>
            <td width="10%"></td>
            <td align="center"><b>TL. HIỆU TRƯỞNG</b></td>
        </tr>
        <tr>
            <td align="center"><b>NGƯỜI LẬP BẢNG</b></td>
            <td width="10%"></td>
            <td align="center"><b>TRƯỞNG PHÒNG ĐÀO TẠO</b></td>
        </tr>
         <tr>
            <td style="padding-top: 65px" align="center"><b id="doiten">Lê Văn Hiền</b></td>
            <td width="10%"></td>
            <td style="padding-top: 65px" align="center"><b>TS. Huỳnh Ngọc Thọ</b></td>
        </tr>
    </table>
    <script>
		function change(){
			
            var renluyen = prompt("doiketqua ?!");


            if (renluyen != null) {
              document.getElementById("doiketqua").innerHTML =
              renluyen  ;
            }
		}
	</script>
    </p>
</body>
</html>
