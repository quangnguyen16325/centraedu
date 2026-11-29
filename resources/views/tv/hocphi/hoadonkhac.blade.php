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
            <td width="560">
                <table>
                    <tr>
                        <td align="center"><b>Đơn vị: Đại học Đà Nẵng</b></td>
                    </tr>
                    <tr>
                        <td align="center"><b>Trường Đại học CNTT&TT Việt - Hàn</b></td>
                    </tr>
                    <!-- <tr>
            <td align="center"><b>Mã số thuế: 040047853</b></td>
        </tr>-->
                </table>
            </td>
            <td width="20%" align="right">
                <table>
                    <tr>
                        <td align="left"><b>Mẫu số: {{$mauso}}</b></td>
                    </tr>
                    <tr>
                        <td align="left"><b>Kí hiệu: {{$kyhieu}}</b></td>
                    </tr>
                    <tr>

                        <td align="left"><b>Số: {{sprintf('%0' . 5 . 's', $so)}}</b></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table width="80%" align="center">
        <tr>
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>PHIẾU THU</b></span><br>
                Ngày {{$now['day']}} tháng {{$now['month']}} năm {{$now['year']}}
            </td>
        </tr>
        <tr>
            <td>Họ và Tên người nộp:</td>
            <td> <b>{{$sinhvien->hodem}} {{$sinhvien->ten}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mã SV: {{$sinhvien->masv}}</b></b></td>
        </tr>
        <tr>
            <td>Địa chỉ:</td>
            <td>Lớp: {{$sinhvien->tenlop}} - Ngành: {{$sinhvien->tennganh}} </td>
        </tr>
        <tr>
            <td>Nội dung thu:</td>
            <td width="80%">Thu {{$dshp}}</td>
        </tr>
        <?php
        if ($dshp == "tiền giáo dục quốc phòng") {
            $tongkinhphi = "700000";
            $bangchu = "Bảy trăm ngàn";
        }

        ?>
        <tr>
            <td>Số tiền thu</td>
            <td>{{number_format($tongkinhphi)}} VNĐ</td>
        </tr>
        <tr>
            <td>Số tiền bằng chữ</td>
            <td>{{$bangchu}} đồng y.</td>
        </tr>
        <?php
        if ($sobienlais == null) die("Liên lạc với Tuấn ngay");
        $sobienlai = $sobienlais[0]->sobienlai;
        if (strpos($sobienlai, 'Online') !== false) {
        ?>
            <tr>
                <td>Hình thức nộp:</td>
                <td>Chuyển khoản</td>
            </tr>
        <?php
        } else if (strpos($sobienlai, 'Agribank') !== false  || $sobienlais[0]->nguoithu == "0") {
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
        ?>
        <tr>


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