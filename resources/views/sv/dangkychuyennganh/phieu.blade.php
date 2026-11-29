<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
		<meta name="google" value="notranslate">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" integrity="sha384-/Y6pD6FV/Vv2HJnA6t+vslU6fwYXjCFtcEpHbNJ0lyAFsXTsjBbfaDjzALeQsN6M" crossorigin="anonymous">
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
			<script>
			function an(a){
				$(a).parent().hide();
				
			}
			
			
			</script>
             <style>
			 @media print {
				   .indanhsach {display: block !important}
				   .btn {display: none !important}
				}

			 .indanhsach {display:none}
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
    <div class="indanhsach container">
	
        <div class="row">

<table class="in" width="100%">
            <td width="55%">
     <table style="font-size: 13px;">
         <tr>
            <td align="center" >ĐẠI HỌC ĐÀ NẴNG</td>
        </tr>
        <tr>
            <td align="center" style="font-weight:bold;" onclick="thaydoi()" id="thaydoi"><b>TRƯỜNG Đ<u>ẠI HỌC CNTT&TT</u> VIỆT - HÀN</b></td>
        </tr>
    </table>
</td>
<td width="45%" align="right">
    <table style="font-size: 13px;" >
       <tr>
            <td align="center" width="60%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
        </tr>
        <tr>
            <td align="center"><u><b>Độc lập - Tự do - Hạnh phúc</b></u></td>
        </tr>
    </table>
</td>
</tr>
</table>
</div>
<br/>
<div class="text-center">
    <span class="text-center title"><b>PHIẾU ĐĂNG KÝ CHUYÊN NGÀNH <br>             
    </b></span>
    </div>
    <b style="font-size: 12px">I. THÔNG TIN CÁ NHÂN</b>
    <table style="width: 100%; font-size: 11px;">
        <tr>
            <td width="50%"><h5>Họ và tên: <b>{{$sinhvien->hodem}} {{$sinhvien->ten}}</b></h5></td>
            <td width="50%"><h5>Mã sinh viên:<b>{{$sinhvien->masv}}</b></h5></td>
        </tr>
        <tr>
            <td>
                <h5>Ngày sinh: <b>
                    <?php
                       $date=date_create($sinhvien->ngaysinh);
                       echo date_format($date,"d/m/Y");
                    ?> 
                    </b></h5>
            </td>
            <td><h5>Lớp: <b style="padding-right: 20px">{{$sinhvien->tenlop}}</b> Khóa: <b>{{$sinhvien->khoahoc}}</b></h5></td>
        </tr>
        <tr>
            <td><h5>Ngành: <b> {{$sinhvien->tennganh}} </b></h5></td>
            <td><h5>Cấp đào tạo:<b style="padding-right: 20px"> Đại học</b> Hệ: <b>Chính quy</b></h5></td>
        </tr>
    </table>
    
   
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
    <style>
	.row {font-size: 12px !important;}
	</style>
	<b style="font-size: 12px">II. ĐĂNG KÝ CHUYÊN NGÀNH</b><br>
	<table width="100%" align="center" style="font-size: 12px;" border="1">
			<tr>
				<td><b>Nguyện vọng</b></td>
				<td><b>Tên ngành/chuyên ngành</b></td>
			</tr>
			<?php 
			
			$nganh = DB::select("SELECT * FROM table_nganh_chuyennganh");
			
			$dacodk = DB::select("SELECT * FROM table_nganh_chuyennganh_dangky WHERE masv=? and dot = 3", [$ttSv->masv]);
			
			if (count($dacodk) > 0) {	
				if ($dacodk[0]->nv1 != ""){
					?>
					<tr>
					<td >Nguyện vọng 1</td>
					<td>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv1){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</td>
					</tr>
			<?php
				}
				if ($dacodk[0]->nv2 != ""){
					?>
					<tr>
					<td >Nguyện vọng 2</td>
					<td>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv2){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</td>
					</tr>
			<?php
				}
				
				if ($dacodk[0]->nv3 != ""){
					?>
					<tr>
					<td >Nguyện vọng 3</td>
					<td>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv3){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</td>
					</tr>
			<?php
				}
				if ($dacodk[0]->nv4 != ""){
					?>
					<tr>
					<td >Nguyện vọng 4</td>
					<td>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv4){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</td>
					</tr>
			<?php
				}
				if ($dacodk[0]->nv5 != ""){
					?>
					<tr>
					<td >Nguyện vọng 5</td>
					<td>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv5){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				?>
					</td>
					</tr>
			<?php
				}
				
				
			}
			?>
			</table>
			Thời gian đăng ký: <i><?php echo $dacodk[0]->thoigianxacnhan;?></i>
			<br/>
	
    <b style="font-size: 12px">III. KẾT QUẢ HỌC TẬP</b><br>
    <table width="100%" align="left" style="font-size: 11px">
        <tr>
            <td>Khối lượng kiến thức học tập tích lũy: </td>
            <td><b><?php echo number_format((float)$ttctl, 0, '.', '')?></b></td>
            <td width="5%"></td>
            <td>Điểm trung bình tích lũy: </td>
            <td><b><?php 
			if ($ttctl != 0)
			echo number_format((float)$dtb/$ttctl, 2, '.', '')?></b> (theo thang 10)</td>
        </tr>

        <tr>
            <td>Khối lượng kiến thức học tập đã ĐK: </h6></td>
            <td><b><?php echo number_format((float)$ttc, 0, '.', '')?></b></td>
            <td></td>
            <td></td>
            <td><b><?php 
			if ($ttctl != 0)
			echo number_format((float)$dtbc/$ttctl, 2, '.', '')?></b> (theo thang 4)</td>           
        </tr>
    </table>

    <table width="100%" align="center" style="font-size: 12px">
        <tr>
            <td></td>
            <td></td>
            <td align="center"><i>Đà Nẵng,  ngày&nbsp;  <?php echo date("d");?></span>  &nbsp;tháng&nbsp;  <?php echo date("m");?></span>  &nbsp;năm {{$now['year']}}</i></td>
        </tr>
        <tr>
            <td align="center"><b>PHÒNG ĐÀO TẠO</b></td>
            <td align="center"><b>KHOA QUẢN LÝ CHUYÊN MÔN</b></td>
            <td align="center"><b>SINH VIÊN</b></td>
        </tr>
        <tr>
            <td align="center"></td>
            <td align="center"><b></b></td>
            <td align="center"><b></b></td>
        </tr>
         <tr>
            <td style="padding-top: 70px" align="center" onclick="change()"><b id="doiten"></b></td>
            <td style="padding-top: 70px" align="center"><b></b></td>
            <td style="padding-top: 70px" align="center"><b></b></td>
        </tr>
    </table>
	<script>
		function change(){
			var person = prompt("Đổi tên ?!");

			if (person != null) {
			  document.getElementById("doiten").innerHTML =
			  person;
			}
		}
	</script>
    </div>
	<br/><br/><br/>
	<center><button onclick="window.print()" class="btn btn-lg btn-success">In phiếu đăng ký chuyên ngành</button></center>
</body>
</html>
