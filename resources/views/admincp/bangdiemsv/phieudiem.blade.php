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
			<script>
			function an(a){
				$(a).parent().hide();
				$(".diem table").css("width", "100%");
			}
			
			function thaydoi(){
				$("#thaydoi").html("KHOA CÔNG <u>NGHỆ THÔNG TIN VÀ TRUY</u>ỀN THÔNG");
			}
			</script>
             <style>
            body{
                font-family: "Times New Roman", Times, serif;
                margin-left:20px;
            }
            .title{
                font-size: 20px;
                padding-top:0px;
            }
            h5{
                font-size: 12px !important;
            }
            .diem table {
              border: 1px solid black;
              text-align: center;
            } 
            .diem th, .diem td {
              border: 1px solid black;
              text-align: center;
              padding-right: 7px;
              padding-left: 7px; 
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
<table width="100%">
 <td width="55%">
     <table style="font-size: 14px;" >
         <tr>
            <td align="center" style="padding:-3px">ĐẠI HỌC ĐÀ NẴNG</td>
        </tr>
        <tr style="font-size: 14px;">
            <td align="center" style="font-weight:bold; padding:-3px" onclick="thaydoi()" id="thaydoi"><b>TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN <BR>VÀ TR<u>UYỀN THÔNG VIỆT</u> - HÀN</b></td>
        </tr>
    </table>
</td>
<td width="45%" align="right">
    <table style="font-size: 14px;" >
       <tr>
            <td align="center" width="60%" style="padding:-3px"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
        </tr>
        <tr>
            <td align="center" style="padding:-3px"><u><b>Độc lập - Tự do - Hạnh phúc</b></u></td>
        </tr>
    </table>
</td>
</tr>
</table>
</div>
<div class="text-center" style="margin-top:5px;">
    <span class="text-center title" ><b>KẾT QUẢ HỌC TẬP<br>{{$tk}}                 
    </b></span>
</div>
    <b style="font-size: 12px">I. THÔNG TIN CÁ NHÂN</b>
    <table style="width: 100%; font-size: 12px;">
        <tr>
            <td width="60%">Họ và tên: <b>{{$sinhvien->hodem}} {{$sinhvien->ten}}</b></td>
            <td width="5%"></td>
            <td width="35%">Mã sinh viên: <b>{{$sinhvien->masv}}</b></td>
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
            <td></td>
            <td>Lớp: <b style="padding-right: 20px">{{$sinhvien->tenlop}}</b> Khóa: <b>{{$sinhvien->khoahoc}}</b></td>
        </tr>
        <tr><?php
		
			if ($sinhvien->id_chuyennganh == null){
				?>
                <td>Ngành: <b> {{$sinhvien->tennganh}} </b></td>
                <td></td>
                <td style="vertical-align: top;">Trình độ đào tạo:<b style="padding-right: 20px"> Đại học</b> Hệ: <b>Chính quy</b></td>
        </tr>
			<?php
			     }else{
			?>
            <tr>
			     <td>
    			<?php
    			
    			$sinhvien2 = DB::select("SELECT * FROM table_nganh WHERE id = ?", [$sinhvien->id_chuyennganh]);
    				$sinhvien->tennganh = str_replace("Chuyên ngành ", "",$sinhvien->tennganh);
    			?>
    			 Ngành: <b> {{$sinhvien2[0]->tennganh}} </b>
    			</td>
                <td></td>
			    <td style="vertical-align: top;">Trình độ đào tạo:<b style="padding-right: 20px"> Đại học</b></td>
            </tr>
            
            <tr>
                @if($sinhvien->tennganh == 'Chuyên ngành Kỹ sư toàn cầu Công nghệ thông tin' || $sinhvien->tennganh == 'Chuyên ngành Cử nhân toàn cầu Quản trị kinh doanh')
                    <td>Chuyên ngành: <b> {{$sinhvien->tennganh}} </b></td>
                @else
                    <td></td>
                @endif
                <td></td>
                <td>Hệ: <b>Chính quy</b></td>
            </tr>
            
            <?php } ?>
        

    </table>
    
    <b style="font-size: 12px">II. ĐIỂM HỌC PHẦN</b>
    <?php 
         $dtb  = 0;
         $dtbc  = 0;
         $ttc = 0;
         $ttctl = 0;
     ?>
    @foreach($diem as $key=>$value)
		<?php
		
	  $ttc += $value->soTC;
	  
		if ($value->diemchu!="F"){
            $ttctl += $value->soTC;
        }else{
			continue;
        }
		$dtb += $value->diemt10*$value->soTC;
	  $dtbc+= $value->diemt4*$value->soTC;
		  
        ?>
        
    @endforeach
    <div class="container" style="padding:0px">
    @if ($tk!="" || $tk != NULL)
        
            <div class="diem row">
                <table style="width: 100%; font-size: 10px; page-break-after:always;">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên học phần</th>
                            <th rowspan="2">Số tín chỉ</th>
                            <th colspan="3">Điểm</th>
                        </tr>
                        <tr>
                            <th>Thang 10</th>
                            <th>Thang chữ</th>
                            <th>Thang 4</th>
                        </tr>
                    </thead>
                     <?php 
                         $duoi  = 0;
                         $tren  = 24;
                         $count = 0;
                     ?>
                    <?php $key ?>
                    @foreach($diem as $key=>$value)
                        
						
                        <tr>
                            <td>{{$key+1}}</td>
                            <td class="tenmon">{{$value->tenhocphan}}</td>
                             <td>{{$value->soTC}}</td>
                            <td>{{$value->diemt10}}</td>
                             <td>{{$value->diemchu}}</td>
                              <td>{{$value->diemt4}}</td>
                              
                        </tr>

                    @endforeach
                    <tr>
                        <td colspan="2"><b>Tổng số tín chỉ: </b></td>
               
                        <td><b> {{$ttc}}</b> </td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        @else
            <div class="diem row" style="width: 100%; float:left; margin:0 auto">
                <table style="width: 49%; font-size: 10px; page-break-after:always;">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên học phần</th>
                            <th style="width: 8%;" rowspan="2">Số tín chỉ</th>
                            <th colspan="3">Điểm</th>
                        </tr>
                        <tr>
                            <th style="width: 3%;">Thang 10</th>
                            <th style="width: 3%;">Thang chữ</th>
                            <th style="width: 3%;">Thang 4</th>
                        </tr>
                    </thead>
                     <?php 
            
                         $ttc1   = 0; 
                         $duoi  = 0;
                         $tren  = 24;
                         $count = 0;
                     ?>
                    <?php $key ?>
                    @foreach($diem as $key=>$value)
					
                        @if($key < $tren)
                            <tr>
                                <td style="cursor:pointer" onclick="an(this)">{{$key+1}}</td>
                                <td class="tenmon">{{$value->tenhocphan}}</td>
                                <td>{{$value->soTC}}</td>
                                <td>{{$value->diemt10}}</td>
                                <td>{{$value->diemchu}}</td>
                                <td>{{$value->diemt4}}</td>
                                <!-- <td>{{$value->lanhoc}}</td>-->
                                  
                            </tr>
                            <?php 
                                $count++;
                                unset($diem[$count-1]); 
                            ?>
                        @endif
                    @endforeach
                        <?php                     
                            
                            $key = $key;
                        ?>
                </table>

                @if($count==24)
                
                <table style="width: 49%; font-size: 10px; page-break-after:always; margin-left:10px;">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên học phần</th>
                            <th style="width: 8%;" rowspan="2">Số tín chỉ</th>
                            <th colspan="3">Điểm</th>
                        </tr>
                        <tr>
                            <th style="width: 3%;">Thang 10</th>
                            <th style="width: 3%;">Thang chữ</th>
                            <th style="width: 3%;">Thang 4</th>
                        </tr>
                    </thead>
                     <?php $ttc2 = 0 ?>
                    
                    @foreach($diem as $key=>$value)
					<?php
					
						if ($value->diem == ",,,,"){
							continue;
						}
						?>
                    <tr>
                        <td>{{$key+1}}</td>
                        <td class="tenmon">{{$value->tenhocphan}}</td>
                        <td>{{$value->soTC}}</td>
                        <td>{{$value->diemt10}}</td>
                        <td>{{$value->diemchu}}</td>
                        <td>{{$value->diemt4}}</td>
                        <!--<td>{{$value->lanhoc}}</td>  -->
                    </tr>
                    @endforeach
                </table>
                @endif
            </div>
        @endif
        <br><br>
       
        <div style="margin-top:10px">   
            
        </div>
    </div>

    <b style="font-size: 12px">III. KẾT QUẢ HỌC TẬP</b><br>
    <table width="100%" align="left" style="font-size: 12px">
        <tr>
            <td>Khối lượng kiến thức học tập tích lũy: </td>
            <td><b><?php echo number_format((float)$ttctl, 0, '.', '')?></b></td>
            <td width="5%"></td>
            <td>Điểm trung bình tích lũy: </td>
            <td>
                <?php 
                if ($ttctl != 0){ ?>
                <b><?php echo number_format((float)$dtb/$ttctl, 2, '.', '')?></b> (theo thang 10)
                <?php } ?>
            </td>
        </tr>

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

        <tr>
            <td>Xếp loại học tập: </h6></td>
            <td><b><?php echo $xeploai ?></b></td>
            <td></td>
            <td></td>
            <td><b><?php echo number_format((float)$dtbc/$ttctl, 2, '.', '')?></b> (theo thang 4)</td>           
        </tr>
    </table>

    <table width="100%" align="center" style="font-size: 12px">
        <tr>
            <td></td>
            <td align="center"><i>Đà Nẵng,  ngày&nbsp;  <?php echo date("d");?></span>  &nbsp;tháng&nbsp;  <?php echo date("m");?></span>  &nbsp;năm {{$now['year']}}</i></td>
        </tr>
        <tr>
            <td align="center"><b>NGƯỜI LẬP BẢNG</b></td>
            <td align="center"><b>TL. HIỆU TRƯỞNG</b></td>
        </tr>
        <tr>
            <td align="center"></td>
            <td align="center"><b>TRƯỞNG PHÒNG ĐÀO TẠO</b></td>
        </tr>
         <tr>
            <td style="padding-top: 65px" align="center" onclick="change()"><b id="doiten">ThS. Lê Song Toàn</b></td>
            <td style="padding-top: 65px" align="center" onclick="change()"><b id="doiten2">TS. Huỳnh Ngọc Thọ</b></td>
        </tr>
    </table>
	<script>
		function change(){
			var person1 = prompt("Đổi tên ?!");
            var person2 = prompt("Đổi tên KT?!");

			if (person1 != null) {
			  document.getElementById("doiten").innerHTML =
			  person1;
			}

            if (person2 != null) {
              document.getElementById("doiten2").innerHTML =
              person2;
            }
		}
	</script>
    </p>
</body>
</html>
