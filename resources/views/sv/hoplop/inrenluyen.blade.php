<?php 
$gv = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$bancansu[0]->gv_id]);
$khoa = DB::select("SELECT * FROM table_khoa WHERE id = ?", [$bancansu[0]->khoa_id]);

?>

<table style="font-size: 12px; margin-bottom:5px; padding:0px; line-height: 1.2;" width="100%">
            <tr>
                <td align="center" width="50%">
                    
                    <b>TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN</b> <br>
                    <b>VÀ TRUYỀN THÔNG VIỆT - HÀN</b>
					<br/><b><span style='text-transform:uppercase; border-bottom: 1px solid #000; '><?php echo $khoa[0]->tenKhoa;?></span></b>
                </td>
                <td align="center" width="60%" style="vertical-align: top;">
                    <b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b><br>
                    <b style='border-bottom: 1px solid #000; '>Độc lập - Tự do - Hạnh phúc</b>
                </td>
                
            </tr>
            
        </table>
		
		<center>
		<h3>BIÊN BẢN</h3>
		<b>Về việc họp đánh giá kết quả rèn luyện của sinh viên, <br/>học kỳ ...., năm học .........</b>
		<br/><br/>
		</center>


<p class=MsoNormal align=left style='text-align:left;text-indent:.5in'><span
lang=VI style='mso-ansi-language:VI'>Hôm <span class=SpellE>này</span> <span
class=SpellE>vào</span> <span class=SpellE>lúc</span> …… giờ …… phút, ngày ……
tháng …… năm …………, tại phòng học …… Giảng đường …… của Trường Đại học Công nghệ
Thông tin và Truyền thông Việt – Hàn.<o:p></o:p></span></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 467.8pt'><span
lang=VI style='mso-ansi-language:VI'>Tập thể lớp: <?php echo $bancansu[0]->tenlop;?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span
style='mso-tab-count:1 dotted'>&nbsp;&nbsp;<?php echo $khoa[0]->tenKhoa;?> </span>
<o:p></o:p></span></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 495.0pt'><span
lang=VI style='mso-ansi-language:VI'>Tiến hành họp xét đánh giá kết quả rèn
luyện: Học kỳ: ……… Năm học: 202…. – 202….<o:p></o:p></span></p>

<p class=MsoNormal><b style='mso-bidi-font-weight:normal'><span lang=VI
style='mso-ansi-language:VI'>1. Thành phần tham dự cuộc hộp:<o:p></o:p></span></b></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 467.8pt'><span
lang=VI style='mso-ansi-language:VI'>1.1. Cố vấn học tập/Giảng viên chủ nhiệm:<span
style='mso-tab-count:1 dotted'>


<?php

echo $gv[0]->chucdanh." ".$gv[0]->hodem." ".$gv[0]->ten;

?>

</span><o:p></o:p></span></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in 494.65pt'><i
style='mso-bidi-font-style:normal'>1.2. Ban cán sự Lớp gồm:<o:p></o:p></i></p>


<?php 
				if ($cansu != null){
					foreach($cansu as $item){
						if ($item == null) continue;
				?>
                <p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in 467.8pt'>-
				Họ và tên:<span style='mso-tab-count:1 dotted'>&nbsp;&nbsp;{{$item->hodem." ".$item->ten}} </span>Chức
				vụ:<span style='mso-tab-count:1 dotted'>&nbsp;&nbsp;{{$item->chucvu}} </span></p>

              
                
				<?php 
					}
				} ?>
				

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in 494.65pt'>1.3.<i
style='mso-bidi-font-style:normal'> BCH Chi đoàn gồm:<o:p></o:p></i></p>


<?php 
				if ($bch != null){
					foreach($bch as $item){
						if ($item == null) continue;
				?>
                <p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in 467.8pt'>-
				Họ và tên:<span style='mso-tab-count:1 dotted'>&nbsp;&nbsp;{{$item->hodem." ".$item->ten}} </span>Chức
				vụ:<span style='mso-tab-count:1 dotted'>&nbsp;&nbsp;{{$item->chucvu}} </span></p>

              
                
				<?php 
					}
				} ?>
				
<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 467.8pt'><i
style='mso-bidi-font-style:normal'>1.4 Thư ký cuộc họp:<span style='mso-tab-count:
1 dotted'>...................................................................................................................... </span><o:p></o:p></i></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in 494.65pt'>

	Sinh viên vắng: <?php
				$count = DB::select("SELECT a.id, a.masv, b.hodem, b.ten FROM table_lopsh_diemdanh AS a, table_sinhvien AS b WHERE a.hoplop_id = ? AND a.masv = b.masv", [$id]);
				?>
				<br/>
-
HSSV trong lớp: Có mặt: …… / …… Vắng: <?php echo count($count);?> </p>
<?php
if (count($count) == 0) echo "0";
else {
	
	foreach ($count as $c){
		?>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ SV <?php echo $c->hodem;?> <?php echo $c->ten;?> - Mã SV: <?php echo $c->masv;?> <br/>
		<?php
	}
} ?>
<p class=MsoNormal style='tab-stops:dotted 495.0pt'><b style='mso-bidi-font-weight:
normal'>2. Nội dung cuộc họp:<o:p></o:p></b></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><b style='mso-bidi-font-weight:
normal'>2.1. Ý kiến của lớp trưởng:<o:p></o:p></b></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><b style='mso-bidi-font-weight:
normal'>2.2. Ý kiến của các SV trong lớp:<o:p></o:p></b></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal align=left style='text-align:left'><b style='mso-bidi-font-weight:
normal'>2.3. Ý kiến trả lời của Lớp trưởng</b>:</p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 495.0pt'><span
style='mso-tab-count:1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal><b style='mso-bidi-font-weight:normal'>2.4. Ý kiến kết luận
của Giảng viên chủ nhiệm:<o:p></o:p></b></p>

<p class=MsoNormal style='tab-stops:dotted 495.0pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 494.65pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 494.65pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal style='tab-stops:dotted 494.65pt'><span style='mso-tab-count:
1 dotted'>.................................................................................................................................................................... </span></p>

<p class=MsoNormal align=left style='text-align:left;tab-stops:dotted 4.5in'><b
style='mso-bidi-font-weight:normal'>3. Kết quả cuộc họp:<o:p></o:p></b></p>


<?php

$namhoc_xet = $data->hocky == 1 ? $data->namhoc - 1 : $data->namhoc;
$hocky_xet = $data->hocky == 2 ? 1 : 2;



$hocky = DB::select("SELECT id FROM table_drl_dm_dotdanhgia WHERE HocKy_Id = (SELECT namhoc_key FROM table_namhoc_hocky WHERE id = ? AND hocky = ?)", [$namhoc_xet,$hocky_xet]);


$xs = 0;
$tot = 0;
$kha = 0;
$tb = 0;
$yeu = 0;
$kem = 0;

$svs = DB::select("SELECT * FROM table_sinhvien WHERE lopsh_id = ?  ", [$data->lopsh]);
$tong = 0;

foreach ($svs as $sv){
	
	$tongdiem = DB::select("SELECT TongSoDiem FROM table_drl_danhgiachitiet WHERE HocKy_Id = ? AND MaSV = ?", [$hocky[0]->id, $sv->masv]);
	if ($tongdiem == null) continue;
	if ($tongdiem[0]->TongSoDiem >= 90 && $tongdiem[0]->TongSoDiem <= 100){
		$xs++;
		$tong++;
	}
	else if ($tongdiem[0]->TongSoDiem >= 80 && $tongdiem[0]->TongSoDiem < 90){
		$tot++;
		$tong++;
	}
	else if ($tongdiem[0]->TongSoDiem >= 65 && $tongdiem[0]->TongSoDiem < 80){
		$kha++;
		$tong++;
	}

	else if ($tongdiem[0]->TongSoDiem >= 50 && $tongdiem[0]->TongSoDiem < 65){
		$tb++;
		$tong++;
	}
	else if ($tongdiem[0]->TongSoDiem >= 35 && $tongdiem[0]->TongSoDiem < 50){
		$yeu++;
		$tong++;
	}
	else if ($tongdiem[0]->TongSoDiem >= 0){
		$kem++;
		$tong++;
	}
}

?>
<p class=MsoNormal align=left style='text-align:left;text-indent:.5in;
tab-stops:dotted 467.8pt'>Đồng ý thông qua bảng tổng hợp đánh giá KQRL của lớp <i
style='mso-bidi-font-style:normal'>(theo danh sách đính kèm) </i>Trong đó:</p>

<p class=MsoNormal align=center style='margin-top:3.0pt;margin-right:12.45pt;
margin-bottom:3.0pt;margin-left:0in;text-align:center'><i style='mso-bidi-font-style:
normal'><span lang=IT style='mso-bidi-font-size:13.0pt;line-height:115%;
mso-ansi-language:IT'>(Tổng cộng danh sách có: <?php echo $tong;?> sinh viên
được đánh giá kết quả rèn luyện)<o:p></o:p></span></i></p>

<p class=MsoNormal style='margin-right:12.55pt'><b style='mso-bidi-font-weight:
normal'><span lang=IT style='mso-bidi-font-size:13.0pt;line-height:115%;
mso-ansi-language:IT'><span style='mso-tab-count:1'>            </span></span></b><span
lang=IT style='mso-bidi-font-size:13.0pt;line-height:115%;mso-ansi-language:
IT'>Trong đó:<b style='mso-bidi-font-weight:normal'> </b><o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Xuất sắc: <?php echo $xs;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($xs/$tong, 2)*100;?> (%);<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Tốt: <?php echo $tot;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($tot/$tong, 2)*100;?> (%);<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Khá: <?php echo $kha;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($kha/$tong, 2)*100;?> (%);<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Trung bình: <?php echo $tb;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($tb/$tong, 2)*100;?> (%);<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Yếu: <?php echo $yeu;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($yeu/$tong, 2)*100;?> (%);<o:p></o:p></span></p>

<p class=MsoNormal style='margin-right:12.55pt'><span lang=IT style='mso-bidi-font-size:
13.0pt;line-height:115%;mso-ansi-language:IT'><span style='mso-tab-count:2'>                        </span>Loại
Kém: <?php echo $kem;?> sinh viên, chiếm tỷ lệ: <?php echo number_format($kem/$tong, 2)*100;?> (%).<o:p></o:p></span></p>


<p class=MsoNormal style='text-indent:.5in'><span lang=IT style='mso-ansi-language:
IT'>Cuộc họp kết thúc vào lúc …… giờ …… phút cùng ngày./.<o:p></o:p></span></p>

<p class=MsoNormal style='text-indent:.5in'><span lang=IT style='mso-ansi-language:
IT'><o:p>&nbsp;</o:p></span></p>

<table class=MsoTableGrid border=0 cellspacing=0 cellpadding=0 width=648
 style='width:486.1pt;border-collapse:collapse;border:none;mso-yfti-tbllook:
 1184;mso-padding-alt:0in 5.4pt 0in 5.4pt;mso-border-insideh:none;mso-border-insidev:
 none'>
 <tr style='mso-yfti-irow:0;mso-yfti-firstrow:yes;mso-yfti-lastrow:yes;
  height:159.05pt'>
  <td width=198 valign=top style='width:148.6pt;padding:0in 5.4pt 0in 5.4pt;
  height:159.05pt'>
  <p class=MsoNormal align=center style='text-align:center'><b
  style='mso-bidi-font-weight:normal'><span lang=IT style='mso-ansi-language:
  IT'>Thư ký<o:p></o:p></span></b></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'>(ký ghi rõ họ và tên)<o:p></o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'><o:p>&nbsp;</o:p></span></i></p>
  <p class=MsoNormal align=center style='text-align:center'><span lang=IT
  style='mso-ansi-language:IT'><o:p>&nbsp;</o:p></span></p>
  </td>
  <td width=217 valign=top style='width:163.0pt;padding:0in 5.4pt 0in 5.4pt;
  height:159.05pt'>
  <p class=MsoNormal align=center style='text-align:center'><b
  style='mso-bidi-font-weight:normal'><span lang=IT style='mso-ansi-language:
  IT'>Lớp trưởng<o:p></o:p></span></b></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'>(ký ghi rõ họ và tên)<o:p></o:p></span></i></p>
  </td>
  <td width=233 valign=top style='width:174.5pt;padding:0in 5.4pt 0in 5.4pt;
  height:159.05pt'>
  <p class=MsoNormal align=center style='text-align:center'><b
  style='mso-bidi-font-weight:normal'><span lang=IT style='mso-ansi-language:
  IT'>Giảng viên chủ nhiệm/Cố vấn học tập<o:p></o:p></span></b></p>
  <p class=MsoNormal align=center style='text-align:center'><i
  style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:
  IT'>(ký ghi rõ họ và tên)<o:p></o:p></span></i></p>
  </td>
 </tr>
</table>

<p class=MsoNormal style='text-indent:.5in'><span lang=IT style='mso-ansi-language:
IT'><o:p>&nbsp;</o:p></span></p>

<p class=MsoNormal style='tab-stops:center 5.0in left dotted 495.0pt'><i
style='mso-bidi-font-style:normal'><span lang=IT style='mso-ansi-language:IT'><span
style='mso-spacerun:yes'> </span><o:p></o:p></span></i></p>

