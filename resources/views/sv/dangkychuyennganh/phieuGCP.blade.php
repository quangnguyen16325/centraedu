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
            h4{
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
            <td align="center" style="font-weight:bold;" id="thaydoi"><b>TRƯỜNG Đ<u>ẠI HỌC CNTT&TT</u> VIỆT - HÀN</b></td>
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
    <span class="text-center title"><b>ĐƠN ĐĂNG KÝ HỌC
<br/>
CHƯƠNG TRÌNH ĐÀO TẠO KỸ SƯ/CỬ NHÂN TOÀN CẦU (GCP)<br>             
    </b></span>
    </div>
	
	
	<br/>
	Kính gửi:
<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Hiệu trưởng Trường Đại học CNTT&TT Việt - Hàn;<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Phòng Đào tạo;<br/>
&nbsp;&nbsp;&nbsp;&nbsp;- Khoa <?php
	if (strpos($ttSv->masv, '20IT') !== false) {
		echo "Khoa học máy tính";
	}else{
		echo "Kinh tế số và Thương mại điện tử";
		
	}

?>;<br/><br/>
	<?php
	$tt = DB::select("SELECT a.email, b.*, c.* FROM table_sinhvien AS a, table_lopsh AS b, table_nganh AS c WHERE a.masv = ? AND a.lopsh_id = b.id AND a.nganh_id = c.id", [$ttSv->masv]);
	
	?>
	
    <table style="width: 100%;">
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
            <td>Email: <b>{{$ttSv->email}}</b></td>
        </tr>
      
    </table>
	<hr/>
	Em đã trúng tuyển đại học và đã nhập học vào Trường năm 2020, với thông tin như sau: <br/>
	- Ngành trúng tuyển: <b><?php echo $tt[0]->tennganh;?></b>
	<br/>
	- Lớp: <b><?php echo $tt[0]->tenlop;?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Khóa: <b>{{$sinhvien->khoahoc}}</b> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cấp đào tạo:<b style="padding-right: 20px"> Đại học</b> Hệ: <b>Chính quy</b>
	<hr/>
		
	Theo thông báo của Hiệu trưởng Trường Đại học CNTT&TT Việt - Hàn về việc đăng ký học chương trình đào tạo kỹ sư/cử nhân toàn cầu (GCP), nay em làm Đơn này để đăng ký theo học chương trình đào tạo GCP của Nhà trường
	
	
    
   <?php
			
			$nganh = DB::select("SELECT * FROM table_nganh_chuyennganh");
			
			$dacodk = DB::select("SELECT * FROM table_nganh_chuyennganh_dangky WHERE masv=? AND dot=2", [$ttSv->masv]);
			
			if (count($dacodk) > 0) {	
				if ($dacodk[0]->nv1 != ""){
					?>
					<b>
					<?php
					foreach ($nganh as $n){
						if ($n->id == $dacodk[0]->nv1){
							echo $n->tenChuyenNganh;
							break;
						}
					}					
				
				}
			}
			?>
			</b>
			</table>
			<br/>
			<br/>
	Em hoàn toàn tự nguyện và tự chịu trách nhiệm với thông tin đã đăng ký. Nếu được bố trí học tập theo nguyện vọng, em cam kết sẽ tuân thủ quy định chương trình đào tạo kỹ sư/cử nhân toàn cầu (GCP) và các quy định khác của Nhà trường./.  
        
<br/>
    <table width="100%" align="center">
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
	<center><button onclick="window.print()" class="btn btn-lg btn-success">IN ĐƠN ĐĂNG KÝ</button></center>
	<center><a href="/sv/xac-nhan-dang-ky-chuyen-nganh-GCP"><button class="btn btn-lg btn-primary">QUAY VỀ</button></center>
</body>
</html>
