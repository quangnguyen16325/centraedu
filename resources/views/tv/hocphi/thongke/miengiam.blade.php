@extends('admincp.ad_master')
@section('content')
<?php

use App\Entity\Hocphi;
use App\Entity\Nganh;

?>
<!-- page content -->
<!-- top tiles -->
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê danh sách sinh viên miễn giảm học phí</h2>

        <div class="clearfix"></div>
      </div>

      <div class="x_content">
        <!-- Học kỳ -->
        <form method="GET" action="{{route('ad.getMienGiamHocPhi')}}" class="form-horizontal form-label-left">
          <div class="form-group">
            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
            </label>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">

                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected";
                        else if (isset($nhHienhanh) && $nhHienhanh->hocky == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected";
                        else if (isset($nhHienhanh) && $nhHienhanh->hocky == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected";
                        else  if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected"; ?> value="3">Học kỳ hè</option>

              </select>
              <select name="namhoc" style="width:50%; float:left;" class="col-md-6 namhoc select2_single form-control">
                <?php
                $array = array();
                ?>
                @foreach ($namhoc as $item)
                <?php
                if (!in_array($item['id'], $array)) {
                  $array[] = $item['id'];
                } else continue;
                if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
                else $e = "";
                ?>
                <option <?php echo $e; ?> value="{!! $item['id'] !!}">
                  Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                </option>
                @endforeach
              </select>
            </div>
          </div>


          <div class="ln_solid"></div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
              <button type="submit" class="btn btn-primary">Xem danh sách</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
$mgGroups = [];
$totalStudents = 0;
foreach($miengiam as $item) {
    $reason = $item->description;
    if(!$reason) $reason = 'Khác';
    if(!isset($mgGroups[$reason])) {
        $mgGroups[$reason] = 0;
    }
    $mgGroups[$reason]++;
    $totalStudents++;
}
$labels = json_encode(array_keys($mgGroups), JSON_UNESCAPED_UNICODE);
$dataCount = json_encode(array_values($mgGroups));
?>

<div class="row">
    <!-- Statistic Cards -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="tile-stats" style="border-radius:10px; padding: 20px; text-align: center; border-left: 5px solid #273272; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="icon" style="float: right; font-size: 35px; color:#273272;"><i class="fa fa-users"></i></div>
            <div class="count" style="font-size:30px; font-weight:bold; color:#333;">{{$totalStudents}}</div>
            <h3 style="font-size:16px; color:#777; margin-top:10px;">Tổng sinh viên</h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="tile-stats" style="border-radius:10px; padding: 20px; text-align: center; border-left: 5px solid #26B99A; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="icon" style="float: right; font-size: 35px; color:#26B99A;"><i class="fa fa-tags"></i></div>
            <div class="count" style="font-size:30px; font-weight:bold; color:#333;">{{count($mgGroups)}}</div>
            <h3 style="font-size:16px; color:#777; margin-top:10px;">Lý do miễn giảm</h3>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="x_panel" style="border-radius:10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="x_title">
                <h2 style="font-size: 16px; font-weight: bold; color: #273272;"><i class="fa fa-pie-chart"></i> Tỷ lệ lý do miễn giảm</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content" style="display:flex; justify-content:center;">
                <canvas id="mgChart" height="220" style="max-height: 220px;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var ctx = document.getElementById('mgChart').getContext('2d');
    var mgChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! $labels !!},
            datasets: [{
                data: {!! $dataCount !!},
                backgroundColor: [
                    'rgba(39, 50, 114, 0.8)',
                    'rgba(38, 185, 154, 0.8)',
                    'rgba(240, 173, 78, 0.8)',
                    'rgba(217, 83, 79, 0.8)',
                    'rgba(91, 192, 222, 0.8)',
                    'rgba(119, 119, 119, 0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'right'
            }
        }
    });
});
</script>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê danh sách</h2>
        <button style="float:right" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-success">Thêm trường hợp miễn giảm</button>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <table id="1datatable" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>STT</th>
              <td>Mã SV</td>
              <td>Tên Sinh viên</td>
              <td>Ngày sinh</td>
              <td>Tên lớp</td>
              <td>Miễn giảm</td>
              <td>Lý do</td>
              <td>Học kỳ - Năm học</td>
              <td>Số TC<br />đăng ký</td>
              <td>Tiền giảm</td>
              <td>Tiền HP</td>
              <td>Tiền phải nộp</td>
              <td width="13%">Hành động</td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <?php $tongtien = 0;
              $tongtienphainop = 0;
              $tonghoclai = 0;
              $tonghocmoi = 0;
              $tongbaohiemyte = 0;
              $tongquocphong = 0;
              $i = 0; ?>
              @foreach ($miengiam as $item)
              <?php
              $tong = 0;
              $i++;
              ?>
              <td> {{$i}} </td>
              <td> {{$item->masv}}</td>

              <td> {{$item->hodem." ".$item->ten}}</td>


              <td>{{date_format(new DateTime($item->ngaysinh), 'd/m/Y')}}</td>
              <td> {{$item->tenlop}}</td>

              <td>{{$item->mien}}</td>
              <td>{{$item->description}}</td>

              <td>{{$item->hocky}} - {{$nhHienhanh->nambatdau}}-{{$nhHienhanh->namketthuc}}</td>
              <td align="center">
                <?php
                $sotc = isset($miengiam_details[$item->masv]['sotc']) ? $miengiam_details[$item->masv]['sotc'] : 0;
                echo $sotc;
                ?>

              </td>
              <td>
                <?php
                $dongia_hocmoi = isset($miengiam_details[$item->masv]['dongia_hocmoi']) ? $miengiam_details[$item->masv]['dongia_hocmoi'] : 0;
                $tong = $sotc * $dongia_hocmoi;
                $tong2 = $tong;
                $tongtienphainop += $tong;

                $tong = $tong * ($item->mien / 100);

                $tongtien += $tong;
                echo number_format($tong) . " đ";
                ?>
              </td>
              <td>
                <?php
                echo number_format($tong2) . " đ";
                ?>

              </td>
              <td>
                <?php
                echo number_format($tong2 - $tong) . " đ";
                ?>

              </td>
              <td>

                <a target="_blank" href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $nhHienhanh->hocky; ?>&namhoc=<?php echo $nhHienhanh->id; ?>&maSV={{$item->masv}}"><button class="btn btn-warning">Check</button></a>


                <button style="margin:0px" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-primary">Sửa</button>
                <button style="margin:0px" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-danger">Xóa</button>


              </td>
            </tr>
            @endforeach
            <?php
            $thuhocphi = $tonghoclai + $tonghocmoi;

            $tong = $thuhocphi + $tongbaohiemyte + $tongquocphong;
            ?>
          </tbody>
        </table>
        <h2>Tổng số tiền sinh viên phải nộp: <?php echo number_format($tongtienphainop); ?> đ</h2>
        <h2>Tổng số tiền miễn giảm: <?php echo number_format($tongtien); ?> đ</h2>
      </div>
    </div>

  </div>
</div>


@stop