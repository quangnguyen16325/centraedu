<?php

namespace App\Controller\GVCN;

use App\Controller\Base\AbstractGVCNController;
use Illuminate\Http\Request;
use App\Handler\GVCN\CoVanHandler;
use App\DTO\GV\HomeroomFilterDTO;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

use App\Helpers\CacheHelper;
class CoVanController extends AbstractGVCNController
{
    private $handler;

    public function __construct(CoVanHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function dangkykhoiluong($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        $ttGv = $this->handler->getGvByEmail($email);
        $lopsh = $this->handler->getLopsh((int)$id);
        $namHh = $this->handler->getNamHocHienHanh();

        if (null == $lopsh) {
            if (null != session()->get('emailadmin')) {
                $lopsh = $this->handler->getLopsh((int)$id);
            }
        }

        $ngayBatDau = 1 == $namHh->hocky ? $namHh->nambatdau . '-08-10' : ($namHh->nambatdau) . '-12-24';

        if (0 == $id) {
            $dssvlsh = $this->handler->getDsSvByLopshSimple((int)$id);
        } else {
            $dssvlsh = $this->handler->getDsSvByLopsh((int)$id);
        }

        $namhoc = $this->handler->getNamHocHienHanh();
        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = $namhoc->id;
        $dto->hocky = $namhoc->hocky;

        $dsdkKhoiLuong = $this->handler->getDsKhoiLuong($dto);
        $dsDaNoPHocPhi = $this->handler->getDsHocPhi($dto);

        return view('gvcn.covanhoctap.khoiluong', compact('lopsh', 'dssvlsh', 'id') + [
            'ttGv' => $ttGv,
            'dsdkkhoiluong' => $dsdkKhoiLuong,
            'dsdanophocphi' => $dsDaNoPHocPhi,
            'namhoc' => $namhoc,
            'ngaybatdau' => $ngayBatDau,
        ]);
    }

    public function xuatdangkykhoiluong($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        $ttGv = $this->handler->getGvByEmail($email);
        $lopsh = $this->handler->getLopsh((int)$id);

        if (null == $lopsh && null != session()->get('emailadmin')) {
            $lopsh = $this->handler->getLopsh((int)$id);
        }

        $namHh = $this->handler->getNamHocHienHanh();
        $ngayBatDau = 1 == $namHh->hocky ? $namHh->nambatdau . '-08-10' : ($namHh->nambatdau) . '-12-24';

        if (0 == $id) {
            $dssvlsh = $this->handler->getDsSvByLopshSimple((int)$id);
        } else {
            $dssvlsh = $this->handler->getDsSvByLopsh((int)$id);
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $lopsh = $this->handler->getLopsh((int)$id, ['id', 'tenlop', 'ghichu', 'loptruong_id', 'bithu_id', 'gv_id']);

        $gv = $this->handler->getGvForLopsh((int)$id);
        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = ($nhHienhanh->id ?? null);
        $dto->hocky = ($nhHienhanh->hocky ?? null);

        $dsdkKhoiLuong = $this->handler->getDsKhoiLuongPrint($dto);

        $daduyetList = $this->handler->getDaDuyet($dto);
        $daduyet2 = [];

        foreach ($dsdkKhoiLuong as $k1) {
            if (in_array($k1->masv, $daduyetList)) {
                $daduyet2[] = $k1;
            }
        }

        $output = '
				 <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
 
     <script src="' . asset('vendor/jquery/dist/jquery.min.js') . '"></script>
	<script src="' . asset('vendor/bootstrap/dist/js/bootstrap.min.js') . '"></script>


<div class="modal fade" id="myModal" style="background: #FFF; width:710px; right: 0px !important;left: inherit;">
    <div class="modal-header">
        <a class="close" data-dismiss="modal">×</a>
        <h3>Tạo nhanh chữ ký điện tử</h3>
    </div>
    <div class="modal-body">
        <div class="tools">
    <a href="#chuky" data-tool="marker">Ký trực tiếp</a> 
			<a href="#chuky" data-tool="eraser">Xóa</a>
		</div>
		<div style="border:solid 1px #000; width:700px; height:300px">
		<canvas id="chuky" width="700" height="300">
		</canvas>
		</div>
		<br/>
		<br/>
		
		<input class="btn btn-success" type="button" id="btnSave" value="Chèn chữ ký" />
		<input class="btn btn-primary" type="button" id="btnUp" value="Lưu" />
		
		<a class="close" data-dismiss="modal"><button class="btn btn-primary">Đóng</button></a>
    </div>
</div>

<script src="' . asset('public/js/sketch.min.js') . '" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {
        $("#chuky").sketch();
        $(".tools a").eq(0).attr("style", "color:#000;");
        $(".tools a").click(function () {
            $(".tools a").removeAttr("style");
            $(this).attr("style", "color:#000");
        });
        $("#btnSave").bind("click", function () {
            var base64 = $("#chuky")[0].toDataURL();
			
            $("#imgCapture").attr("src", base64);
            $("#imgCapture").show();
			$("#myModal").modal("hide");
			var $target = $("html,body"); 
			$target.animate({scrollTop: $target.height()}, 1000);
        });
		
		 $("#btnUp").bind("click", function () {
            var dataURL = $("#chuky")[0].toDataURL();
			
         
			$.ajax({
			  type: "POST",
			  url: "/gv/saveSign",
			  data: { imgBase64: dataURL }
			}).done(function() {
				alert( "success" );
			  })
			  .fail(function($xhr) {
				var data = $xhr.responseJSON;
				console.log(data);
				alert(data);
			});
			
        });
    });
</script>
<style>
body {color: #000 !important}
#chuky {
	color: darkblue;
    padding: 15px;
	cursor: url(http://findicons.com/files/icons/2770/ios_7_icons/128/one_finger.png) 50 10, progress;
	}
</style>

<script type="text/javascript">
    $(window).on("load", function() {
        $("#myModal").modal("show");
    });
</script>

 <table style="font-size: 12px; margin-bottom:5px; padding:0px; line-height: 1.2;" width="100%">
            <tr>
                <td align="center" >
                    ĐẠI HỌC ĐÀ NẴNG <br>
                    <b>TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN</b> <br>
                    <b>VÀ TR<span style="border-bottom: 1px solid #000;">UYỀN THÔNG VIỆT</span> - HÀN</b>
                </td>
                <td align="center" width="60%" style="vertical-align: top;">
                    <b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b><br>
                    <b style="border-bottom: 1px solid #000;">Độc lập - Tự do - Hạnh phúc</b>
                </td>
                
            </tr>
            
        </table>
		<table width="100%" cellpadding="0" style="font-family: Times !important">
		

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>BẢNG TỔNG HỢP KẾT QUẢ ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP <br/>HỌC KỲ ' . ($nhHienhanh->hocky ?? null) . ' NĂM HỌC ' . $nhHienhanh->nambatdau . '-' . $nhHienhanh->namketthuc . ' <br/> LỚP SINH HOẠT ' . $lopsh->tenlop . '
		<br/>
		<div style="text-transform: uppercase; font-size:15px;">Giáo viên chủ nhiệm: ' . ($gv[0]->chucdanh ?? '') . ' ' . ($gv[0]->hodem ?? '') . ' ' . ($gv[0]->ten ?? '') . '</div>
		</b></span></td>
		</tr>
		</table>
<br/>
<br/>
		<table border = "1"  style="font-family: Times !important" width="100%">
		
		<tr>
		<th  width="1%">STT</th>
		<th  width="10%">MÃ SV</th>
		<th width="300">HỌ VÀ TÊN</th>
		<th  width="150">NGÀY SINH</th>
		<th  width="100">GIỚI TÍNH</th>
		<th  width="120">TỔNG TC ĐĂNG KÝ</th>
		<th  width="">GHI CHÚ</th>
	
		</tr>
		
		';
        $stt = 0;
        $total = 0;

        $masvHc = CacheHelper::get('config/xulyhocvu.json');

        foreach ($dsdkKhoiLuong as $row) {
            foreach ($masvHc as $m) {
                if (isset($m[1]) && strtoupper($m[1]) == $row->masv) {
                    continue 2;
                }
            }

            $stt++;
            $total += $row->sotc;
            $row->gioitinh = !$row->gioitinh ? 'Nam' : 'Nữ';
            $output .= '
			<tr>
			<td align="center">' . $stt . '</td>
			<td>' . $row->masv . '</td><td> ' . $row->hodem . ' ' . $row->ten . '</td>
			<td align="center">' . date('d/m/Y', strtotime($row->ngaysinh)) . '</td>
			<td align="center">' . $row->gioitinh . '</td>
			<td align="center" width="">' . $row->sotc . '</td>
			<td width=""> </td>
			</tr>			';
        }

        $tong = count($dsdkKhoiLuong);
        $daduyet = count($daduyet2);

        $totalsv = $this->handler->getTotalStudents((int)$id);
        $chuaduyet = count($totalsv) - $daduyet;

        $output .= <<<EOF
			<tr>
				<td colspan="5"><b>Tổng</b></td>
				<td align="center"><b>{$total}</b></td>
				<td></td>
			</tr>
EOF;
        $tenGv = ($gv[0]->chucdanh ?? '') . '. ' . ($gv[0]->hodem ?? '') . ' ' . ($gv[0]->ten ?? '');
        $output .= '</table>';
        $output .= <<<EOF
	<style>
	body{margin-left:30px;}
	.in button {background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
	font-size: 18px;}
	@media print {
	  .in {display:none !important}
	  .in button{display:none !important}
	}
	</style>
	<div class="in" style="position:fixed; bottom:0px; right:0px;"><button onclick="window.print()">In BẢNG TỔNG HỢP</button></div>
	<div style="font-family: Times !important">
<br/>
<br/>- Tổng cộng danh sách có: {$tong} sinh viên							
<br/>- Số SV đã đăng ký khối lượng trong học kỳ: {$daduyet} sinh viên							
<br/>- Số SV chưa đăng ký khối lượng trong học kỳ: {$chuaduyet} sinh viên	
<br/>						
<br/>						
<br/>
&nbsp;&nbsp;&nbsp;&nbsp;Đà Nẵng, ngày … tháng … năm 20 ..		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

&nbsp;Đà Nẵng, ngày … tháng … năm 20 …
						<br/>
						
						<table>
							<tr>
								<td valign="top" align="center" width="400"><b>Khoa ....<b/></td>
								<td valign="top" align="center" width="700"><b>Cố vấn học tập<br/>
								<div style="height:120px">
								<img id = "imgCapture" alt = "" style = " width:300px;  display:none;" />
								</div>

{$tenGv}
</b>
								</td>
							</td>
						</table>
			
		</div>
<style>

body {width:700px; font-family:Times;}
</style>

EOF;

        echo $output;
    }

    public function danhSachBanCanSu($id)
    {
        if (null == session()->get('emailctsv')) {
            return redirect()->to('/admincp/');
        }
        $email = session()->get('email');

        $ttGv = $this->handler->getGvByEmail($email);
        $lopsh = $this->handler->getLopsh((int)$id, ['id', 'tenlop', 'ghichu', 'loptruong_id', 'bithu_id', 'gv_id']);

        if (null == $lopsh && null != session()->get('emailadmin')) {
            $lopsh = $this->handler->getLopsh((int)$id, ['id', 'tenlop', 'ghichu', 'loptruong_id', 'bithu_id', 'gv_id']);
        }

        $dssvlsh = $this->handler->getDsSvByLopsh((int)$id);

        return view('gvcn.chunhiem.bancansu', compact('lopsh', 'dssvlsh', 'id') + ['ttGv' => $ttGv]);
    }

    public function capnhatBanCanSu($id, $idloptruong)
    {
        $temp = explode('|', $idloptruong);
        $loptruong = $temp[0];
        $bithu = $temp[1];

        $this->handler->updateBanCanSu((int)$id, $loptruong, $bithu);

        Session::flash('flash_message', 'Lớp sinh hoạt đã được cập nhật ban cán sự lớp');

        return redirect()->to('/chunhiem/bancansu');
    }

    public function lylich($id)
    {
        ?>
        <script>
            window.print();
        </script>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <style>
                @page {
                    margin-top: 0.44in;
                    margin-bottom: 0.43in;
                    margin-left: 1.1in;
                    margin-right: 0.78in;
                    overflow-x: visible;
                }

                @media screen {
                    div.divHeader {
                        display: none;
                    }
                }

                @media print {
                    div.divHeader {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    }

                    div.divHeader img {
                        height: 52px;
                        width: auto;
                        margin-bottom: 16px;
                    }
                }

                body {
                    width: 700px;
                    line-height: 21px;
                    overflow-x: visible;
                }

                .conghoa {
                    font-size: 16px;
                    font-weight: bold;
                    text-align: center;
                }

                .tencv {
                    font-size: 21px;
                    font-weight: bold;
                    text-align: center;
                }

                .heading {
                    margin-left: 24px;
                    font-size: 17.333333333333332px;
                    font-weight: bold;
                    text-decoration: underline;
                }

                .ngaythang {
                    font-size: 16px;
                    text-align: right;
                    font-style: italic;
                    visibility: visible;
                }

                .f-12 {
                    font-size: 16px;
                }

                .line {
                    width: 100%;
                }

                .line::before {
                    content: "-";
                }

                .col {
                    display: inline-block;
                }

                .anhhoso {
                    right: 20px;
                    top: 50px;
                    width: 113.38582677px;
                    height: 151.18110236px;
                    border: 1px solid black;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    position: absolute;
                    visibility: visible;
                    clear: both;
                }

                .anhhoso img {
                    width: 100%;
                    height: 100%;
                    visibility: visible;
                }

                @media print {
                    .pagebreak {
                        clear: both;
                        page-break-after: always;
                    }
                }
            </style>
        </head>
        <?php
        $lop = $this->handler->getAllStudentsInLopsh((int)$id);

        foreach ($lop as $svTemp) {
            $masv = $svTemp->masv;
            $sinhvien = $this->handler->getSinhVienFromJson($masv);

            $ttSv = $this->handler->getSinhVienByMasv($masv);

            if (null == $ttSv) {
                continue;
            }

            if (null != $sinhvien) {
                $sinhvienChitiet = $this->handler->getSinhVienChitiet($masv);

                if (null != $sinhvienChitiet) {
                    if (null != $sinhvienChitiet->thanhphangiadinh) {
                        $sinhvienChitiet->thanhphangiadinh = explode('|', $sinhvienChitiet->thanhphangiadinh);
                    }
                }

                $sinhvienTamtru = $this->handler->getSinhVienTamTru($masv);

                $doanThe = 'Không';

                if ($sinhvienChitiet) {
                    switch ($sinhvienChitiet->doanthe) {
                        case 1:
                            $doanThe = 'Đoàn viên';
                            break;
                        case 2:
                            $doanThe = 'Đảng viên';
                            break;
                    }
                } ?>

                <body>
                    <div class="conghoa">
                        CỘNG HOÀ XÃ HỘI CHŨ NGHĨA VIỆT NAM<br />
                        Độc lập - Tự do - Hạnh phúc<br />
                        🙥 🕮 🙧
                    </div>
                    <div class="tencv">

                        LÝ LỊCH TRÍCH NGANG SINH VIÊN
                    </div>
                    <div class="ngaythang" style="display: block; position: relative;">
                        <br />
                        Đà Nẵng, ngày <?php echo \Carbon\Carbon::now()->format('d'); ?> tháng <?php echo \Carbon\Carbon::now()->format('m'); ?> năm <?php echo \Carbon\Carbon::now()->format('Y'); ?>
                        <div class="anhhoso">
                            <?php if ($sinhvien->anhthe) { ?>
                                <img style="width: 100%;" src="<?php echo $sinhvien->anhthe; ?>" />
                            <?php } else { ?>
                                Ảnh 3x4
                            <?php } ?>
                        </div>
                    </div>
                    <br />&nbsp;
                    <div class="heading">
                        I. PHẦN THÔNG TIN SINH VIÊN
                    </div>
                    <div style="width: 100%;">
                        <div class="line">
                            <div class="col f-12" style="width: 45%;">Họ và tên: <?php echo $sinhvien->hodem . ' ' . $sinhvien->ten; ?></div>
                            <div class="col f-12" style="width:30%">Giới tính: <?php echo $sinhvien->gioitinh ? 'Nữ' : 'Nam'; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width:30%;">Ngày sinh: <?php echo $sinhvien->ngaysinh ? \Carbon\Carbon::make($sinhvien->ngaysinh)->format('d-m-Y') : 'N/A'; ?></div>
                            <div class="col f-12" style="width:15%">Dân tộc: <?php echo $sinhvienChitiet->dantoc ?? ''; ?></div>
                            <div class="col f-12" style="width:20%">Tôn giáo: <?php echo $sinhvienChitiet->tongiao ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width:15%;">Lớp: <?php echo $sinhvien->tenlop; ?></div>
                            <div class="col f-12" style="width:25%">Mã sinh viên: <?php echo $sinhvien->masv; ?></div>
                            <div class="col f-12" style="width:30%">Ngành: <?php echo $sinhvien->tenNganh; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Nơi sinh: <?php echo $sinhvienChitiet->noisinh ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width:30%;">CMND: <?php echo $sinhvienChitiet->cmnd ?? ''; ?></div>
                            <div class="col f-12" style="width:22%">Ngày cấp: <?php echo $sinhvienChitiet->ngaycap ?? ''; ?></div>
                            <div class="col f-12" style="width:25%">Nơi cấp: <?php echo $sinhvienChitiet->noicap ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width:30%;">CCCD: <?php echo $sinhvienChitiet->cccd ?? ''; ?></div>
                            <div class="col f-12" style="width:22%">Ngày cấp CCCD: <?php echo $sinhvienChitiet->cccd_ngaycap ?? ''; ?></div>
                            <div class="col f-12" style="width:25%">Nơi cấp CCCD: <?php echo $sinhvienChitiet->cccd_noicap ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 60%">Hộ khẩu thường trú: Số nhà/đường: </div>
                            <div class="col f-12" style="width: 35%">Thôn/Tổ: <?php echo $sinhvienChitiet->thon_to ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 32%;">Xã phường: <?php echo $sinhvienChitiet->xa_phuong ?? ''; ?></div>
                            <div class="col f-12" style="width:32%">Quận huyện: <?php echo $sinhvienChitiet->quan_huyen ?? ''; ?></div>
                            <div class="col f-12" style="width:32%">Tỉnh/TP: <?php echo $sinhvienChitiet->tinh_thanh ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 47%;">Học tại trường THPT: </div>
                            <div class="col f-12" style="width:25%">Mã trường: </div>
                            <div class="col f-12" style="width:25%">Năm tốt nghiệp: </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 57%;">Khu vực tuyển sinh (KV1, KV2NT, KV2, KV3): </div>
                            <div class="col f-12" style="width:40%">Đối tượng (từ 01 đến 07): </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Thuộc diện chính sách (con liệt sĩ/thương, bệnh binh, cha mẹ bị
                                TNLĐ, mồ côi cha mẹ, hộ nghèo, cận nghèo): </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Mã số bảo hiểm y tế (ghi rõ cả phần chữ và số): <?php echo $sinhvienChitiet->ma_bhyt ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 56%;">Là Đoàn viên/Đảng viên: <?php echo $doanThe; ?></div>
                            <div class="col f-12" style="width:40%">Thời gian kết nạp: <?php echo (isset($sinhvienChitiet->ngayketnap) && $sinhvienChitiet->ngayketnap) ? \Carbon\Carbon::make($sinhvienChitiet->ngayketnap)->format('d-m-Y') : 'N/A'; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Nhập học theo hình thức xét tuyển (xét kết quả học tập, tuyển sinh
                                riêng, kết quả thi THPT):</div>
                        </div>
                    </div>
                    <br />
                    <div class="heading">II. PHẦN THÔNG TIN GIA ĐÌNH SINH VIÊN</div>
                    <div class="">
                        <div class="line">
                            <div class="col f-12" style="width: 55%;">Họ và tên Cha: <?php echo $sinhvienChitiet->hotencha ?? ''; ?></div>
                            <div class="col f-12" style="width:42%">Ngày sinh cha: <?php echo $sinhvienChitiet->namsinhcha ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 20%;">Dân tộc: <?php echo $sinhvienChitiet->dantoc_cha ?? ''; ?></div>
                            <div class="col f-12" style="width: 28%;">Nghề nghiệp: <?php echo $sinhvienChitiet->nghenghiep_cha ?? ''; ?></div>
                            <div class="col f-12" style="width:48%">Số CMND/CCCD: <?php echo $sinhvienChitiet->cmnd_cha ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Nơi ở: <?php echo $sinhvienChitiet->diachi_cha ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 48%;">Email (nếu có): <?php echo $sinhvienChitiet->email_cha ?? ''; ?></div>
                            <div class="col f-12" style="width:48%">Số điện thoại: <?php echo $sinhvienChitiet->sdt_cha ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 55%;">Họ và tên Mẹ: <?php echo $sinhvienChitiet->hotenme ?? ''; ?></div>
                            <div class="col f-12" style="width:42%">Ngày sinh Mẹ: <?php echo $sinhvienChitiet->namsinhme ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 20%;">Dân tộc: <?php echo $sinhvienChitiet->dantoc_me ?? ''; ?></div>
                            <div class="col f-12" style="width: 28%;">Nghề nghiệp: <?php echo $sinhvienChitiet->nghenghiep_me ?? ''; ?></div>
                            <div class="col f-12" style="width:48%">Số CMND/CCCD: <?php echo $sinhvienChitiet->cmnd_me ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Nơi ở: <?php echo $sinhvienChitiet->diachi_me ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 48%;">Email (nếu có): <?php echo $sinhvienChitiet->email_me ?? ''; ?></div>
                            <div class="col f-12" style="width:48%">Số điện thoại: <?php echo $sinhvienChitiet->sdt_me ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;">Thành phần gia đình gồm những ai (ghi rõ họ tên của anh/chị/em, ...):
                                <?php
                                if ($sinhvienChitiet && is_array($sinhvienChitiet->thanhphangiadinh)) {
                                    foreach ($sinhvienChitiet->thanhphangiadinh as $value) {
                                        echo $value . ' ';
                                    }
                                } ?>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="heading">III. PHẦN LIÊN LẠC VỚI SINH VIÊN:</div>
                    <div class="">
                        <div class="line">
                            <div class="col f-12" style="width: 55%;">Số điện thoại: <?php echo $sinhvienChitiet->dienthoai ?? ''; ?></div>
                            <div class="col f-12" style="width:42%">Email: <?php echo $sinhvienChitiet->email_khac ?? ''; ?></div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 98%;"> Địa chỉ liên lạc khi cần:
                                <?php if (null != $sinhvienTamtru) {
                                    echo $sinhvienTamtru->sonha . ', ' . $sinhvienTamtru->thonto . ', ' . $sinhvienTamtru->xaphuong . ' ' . $sinhvienTamtru->quanhuyen . ' ' . $sinhvienTamtru->tinhthanh;
                                } ?>
                            </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 55%;">Họ tên người nhận: <?php echo $sinhvien->hodem . ' ' . $sinhvien->ten; ?></div>
                            <div class="col f-12" style="width:42%">Số điện thoại: <?php echo $sinhvienChitiet->dienthoai ?? ''; ?> </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 55%;">Thôn (tổ dân phố, số nhà): <?php if (null != $sinhvienTamtru) {
                                    echo $sinhvienTamtru->thonto;
                                } ?> </div>
                            <div class="col f-12" style="width:42%">Xã (phường, đường): <?php if (null != $sinhvienTamtru) {
                                    echo $sinhvienTamtru->xaphuong;
                                } ?> </div>
                        </div>
                        <div class="line">
                            <div class="col f-12" style="width: 53%;">Huyện (quận): <?php if (null != $sinhvienTamtru) {
                                    echo $sinhvienTamtru->quanhuyen;
                                } ?> </div>
                            <div class="col f-12" style="width:42%">Tỉnh (thành phố): <?php if (null != $sinhvienTamtru) {
                                    echo $sinhvienTamtru->tinhthanh;
                                } ?> </div>
                        </div>

                        <div class="" style="">
                            <div class="col f-12" style="width: 98%;"> Tôi xin cam đoan những thông tin đã kê khai trên là đúng sự thật và xin chịu hoàn toàn trách nhiệm. </div>
                        </div>
                        <div class="">
                            <div class="col f-12" style="width: 55%;"></div>
                            <div class="col f-12" style="width:42%;text-align: center;"><b>NGƯỜI KHAI</b><br /></div>
                        </div>
                        <div class="">
                            <div class="col f-12" style="width: 55%;"></div>
                            <div class="col f-12" style="width:42%;text-align: center;">
                                <br /><br /><br /><br />
                                <b><?php echo $sinhvien->hodem . ' ' . $sinhvien->ten; ?></b>
                            </div>
                        </div>
                    </div>
                    <div class="pagebreak"> </div>
                </body>
<?php
            }
        }
    }

    public function danhsachlopExcel($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGvByEmail($email);

        if (null == session()->get('emailctsv')) {
            $lopsh = $this->handler->getLopsh((int)$id); // Original code used $ttGv->id to find lopsh, but then checked $lopsh->id != $id
        } else {
            $lopsh = $this->handler->getLopsh((int)$id);
        }

        if ($lopsh && $lopsh->id != $id) {
            $lopsh = $this->handler->getLopsh((int)$id);
        }

        $gv = $this->handler->getGvForLopsh((int)$id);
        $dssvlsh = $this->handler->getDsSvByLopshExcel((int)$id);

        $output = '
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="50%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="50%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DANH SÁCH SINH VIÊN LỚP SINH HOẠT - ' . ($lopsh->tenlop ?? '') . '
		<br/>
		<div style="text-transform: uppercase; font-size:15px;">Giáo viên chủ nhiệm: ' . ($gv[0]->chucdanh ?? '') . ' ' . ($gv[0]->hodem ?? '') . ' ' . ($gv[0]->ten ?? '') . '</div>
		</b></span></td>
		</tr>
		</table>
<br/>
		<table border = "1"  style="font-family: Times !important" width="100%">
		<tr>
		<th rowspan="3" width="1%">STT</th>
		<th colspan="7" width="30%">THÔNG TIN SINH VIÊN</th>
		<th rowspan="3" width="40%"><div style="width:200px !important">GHI CHÚ</div></th>
		</tr>
		<tr>
		<th rowspan="2" width="10%">SỐ THẺ</th>
		<th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
		<th rowspan="2" width="9%">NGÀY SINH</th>
		<th rowspan="2" width="1%">GIỚI TÍNH</th>
		<th rowspan="2" width="10">ĐIỆN THOẠI</th>
		<th rowspan="2" width="10">ĐIỆN THOẠI <br/>GIA ĐÌNH</th>
		<th rowspan="2" width="">EMAIL</th>
	
		</tr>
		<tr>
		</tr>
		';
        $stt = 0;

        foreach ($dssvlsh as $row) {
            $row->dienthoai = str_replace("'", '', $row->dienthoai);
            $row->gioitinh = $row->gioitinh ? 'Nữ' : 'Nam';

            if (!preg_match("/^\d+$/", $row->dienthoai)) {
                $row->dienthoai = $row->dienthoaigiadinh;
            }

            $stt++;
            $ghichu = $row->ghichu;

            $output .= '
			<tr>
			<td align="center">' . $stt . '</td>
			<td>' . $row->masv . '</td>
			<td>' . $row->hodem . '</td>
			<td>' . $row->ten . '</td>
			<td>' . $row->ngaysinh . '</td>
			<td>' . $row->gioitinh . '</td>
			<td>' . $row->dienthoai . '</td>
			<td>' . $row->dienthoaigiadinh . '</td>
			<td>' . $row->email . '</td>
			<td width="200">' . $ghichu . '</td>
			</tr>			';
        }
        $output .= '</table>';

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = danhsach-' . ($lopsh->tenlop ?? 'class') . '.xls');
        echo $output;
    }

    public function save_check_xacnhan()
    {
        $masv = $_GET['masv'];
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dto = new HomeroomFilterDTO(null, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $this->handler->insertDuyetDangKy($dto, $masv);
    }

    public function save_check_khongxacnhan()
    {
        $masv = $_GET['masv'];
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dto = new HomeroomFilterDTO(null, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $this->handler->deleteDuyetDangKy($dto, $masv);
    }
}
