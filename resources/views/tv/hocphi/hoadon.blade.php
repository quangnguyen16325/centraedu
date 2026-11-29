<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .title {
            font-size: 22px;
            padding-top: 50px;
        }
    </style>
</head>

<body>
    <!--
    <table width="100%">
        <tr>
            <td align="center" width="60%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
        </tr>
        <tr>
            <td align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
        </tr>
    </table>
	-->
    <table>
        <tr>
            <td width="80%">
                <table>
                    <tr>
                        <td align="center"><b>Đơn vị: Đại học Đà Nẵng</b></td>
                    </tr>
                    <tr>
                        <td align="center"><b>Trường Đại học CNTT&TT Việt - Hàn</b></td>
                    </tr>
                    <tr>
                        <td align="center"><b>Mã số thuế: 0402037673</b></td>
                    </tr>

                </table>
            </td>
            <td width="22%" align="right">
                <table>
                    <tr>
                        <td align="left"><b>Mẫu số: {{$hoadon->mauso}}</b></td>
                    </tr>
                    <tr>
                        <td align="left"><b>Kí hiệu: {{$hoadon->kihieu}}</b></td>
                    </tr>
                    <tr>
                        <td align="left"><b>Số: <?php
                                                if (strpos($so, 'Online') !== false) {
                                                    echo "Online";
                                                } else {
                                                    if ($so == "ibank") {
                                                        echo $hoadon->sohoadon;
                                                    } else {
                                                        echo $so;
                                                    }
                                                }

                                                ?></b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    <table width="80%" align="center">
        <tr>
        <tr>
            <script>
                function doingay() {
                    a = prompt("Nhap ngay");
                    document.getElementById("day").innerHTML = a;
                }

                function doithang() {
                    a = prompt("Nhap thang");
                    document.getElementById("month").innerHTML = a;
                }
            </script>
            <td align="center" colspan="2" height="100"><span class="title"><b>PHIẾU THU</b></span><br>
                Ngày <span onclick='doingay()' id="day">{{$now['day']}}</span> tháng <span onclick="doithang()" id="month">{{$now['month']}}</span> năm {{$now['year']}}
            </td>
        </tr>
        <tr>
            <td>Họ và Tên:</td>
            <td> <b>{{$sinhvien->hodem}} {{$sinhvien->ten}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mã SV: {{$sinhvien->masv}}</b></b></td>
        </tr>
        <tr>
            <td valign="top">Địa chỉ:</td>
            <td>Lớp: {{$sinhvien->tenlop}} - Ngành: {{$sinhvien->tennganh}} </td>
        </tr>
        <tr>
            <td valign="top">Nội dung thu:</td>
            <td width="80%">Thu học phí Học kỳ {{$nhHienhanh->hocky}} năm học {{$nhHienhanh->nambatdau}}-{{$nhHienhanh->namketthuc}}<br /> {{$dshp}}</td>
        </tr>

        <tr>
            <td valign="top">Số tiền học phí:</td>
            <td>{{number_format($tongkinhphi)}} VNĐ</td>
        </tr>
        <?php

        if (count($hoanlai) > 0) {
            $tiengiam = $hoanlai[0]->tiengiam;


            $tong = $tongkinhphi - $tiengiam;
        ?>


            <?php

            ?>
            <tr>
                <td valign="top">Số tiền hoàn lại:</td>
                <td>{{number_format($tiengiam)}} VNĐ</td>
            </tr>
            <tr>
                <td valign="top">Số tiền nộp:</td>
                <td>{{number_format($tong)}} VNĐ</td>
            </tr>

            <tr>
                <td>Viết bằng chữ:</td>
                <td style="font-weight:bold;">{{$bangchu}} đồng y.</td>
            </tr>
            <?php
            if (strpos($sobienlai, 'Online') !== false) {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>Chuyển khoản</td>
                </tr>
            <?php
            } else if (strpos($sobienlai, 'Agribank') !== false) {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>App Agribank</td>
                </tr>
            <?php
            } else {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>Tiền mặt</td>
                </tr>
            <?php
            }
        } else {
            ?>
            <tr>
                <td valign="top">Số tiền thu:</td>
                <td>{{number_format($tongkinhphi)}} VNĐ</td>
            </tr>
            <tr>
                <td>Viết bằng chữ:</td>
                <td>{{$bangchu}} đồng y.</td>
            </tr>
            <?php

            if (strpos($sobienlai, 'Online') !== false) {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>Chuyển khoản</td>
                </tr>
            <?php
            } else if (strpos($sobienlai, 'Agribank') !== false) {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>App Agribank</td>
                </tr>
            <?php
            } else {
            ?>
                <tr>
                    <td>Hình thức nộp:</td>
                    <td>Tiền mặt</td>
                </tr>
        <?php
            }
        }
        ?>
        <tr>
            <!--
        <tr>
            <td></td>
                <td align="center"><i>Đà Nẵng,  </i></td>
        </tr>
		-->
        <tr>
            <td align="center"><b>Người nộp tiền</b></td>
            <td align="center"><b>Người thu tiền</b></td>
        </tr>

        <tr>


            <?php
            if ($ttGv == null) {
                \Auth::logout();
                session()->flush();
                session()->regenerate();
                return redirect()->guest(('/gv'));
            }
            ?>



            <td align="center">
                <div style="width:200px"><br /><br /><br />{{$sinhvien->hodem}} {{$sinhvien->ten}}</div>
            </td>
            <td align="center"><br /><br /><br /><!--{!! $ttGv['hodem'] !!} {!! $ttGv['ten']  !!}--></td>
        </tr>
    </table>
</body>

</html>