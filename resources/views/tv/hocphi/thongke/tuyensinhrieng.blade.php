@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê danh sách sinh viên tuyển sinh riêng</h2>

        <div class="clearfix"></div>
      </div>

      <div class="x_content">
        <!-- Học kỳ -->
        <form method="GET" action="/admincp/hoc-phi/thongkeTuyenSinhRieng" class="form-horizontal form-label-left">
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
                        else if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected"; ?> value="3">Học kỳ hè</option>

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
$tsrGroups = [];
$totalStudents = 0;
foreach($tsr as $t) {
    if (isset($tsr_details[$t->masv]['dstsr'][0])) {
         $target = $tsr_details[$t->masv]['dstsr'][0]->ghichu;
         if(!$target) $target = 'Khác';
         if(!isset($tsrGroups[$target])) {
             $tsrGroups[$target] = 0;
         }
         $tsrGroups[$target]++;
         $totalStudents++;
    }
}
$labels = json_encode(array_keys($tsrGroups), JSON_UNESCAPED_UNICODE);
$dataCount = json_encode(array_values($tsrGroups));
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
            <div class="count" style="font-size:30px; font-weight:bold; color:#333;">{{count($tsrGroups)}}</div>
            <h3 style="font-size:16px; color:#777; margin-top:10px;">Nhóm đối tượng</h3>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="x_panel" style="border-radius:10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div class="x_title">
                <h2 style="font-size: 16px; font-weight: bold; color: #273272;"><i class="fa fa-bar-chart"></i> Thống kê theo đối tượng</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <canvas id="tsrChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('tsrChart').getContext('2d');
    var tsrChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $labels !!},
            datasets: [{
                label: 'Số lượng sinh viên',
                data: {!! $dataCount !!},
                backgroundColor: 'rgba(39, 50, 114, 0.7)',
                borderColor: 'rgba(39, 50, 114, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            },
            plugins: {
                legend: { display: false }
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
        <button style="float:right" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-success">Thêm trường hợp TSR</button>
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
              <td>Giới tính</td>
              <td>Đối tượng xét tuyển</td>
              <td>Mức hỗ trợ</td>
              <td>Số TC đang học</td>
              <td>Số TC được miễn</td>
              <td>Ghi chú</td>

              <td width="13%">Hành động</td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <?php
              $i = 0;
              $_GET['hocky'] = isset($_GET['hocky']) ? $_GET['hocky'] : 1;
              $_GET['namhoc'] = isset($_GET['namhoc']) ? $_GET['namhoc'] : 5;
              foreach ($tsr as $t) {
                // DANH SACH SINH VIEN TUYEN SINH RIENG 
                $dstsr = $tsr_details[$t->masv]['dstsr'];

                $dstsr_loaitru_tienganhdubi = $tsr_details[$t->masv]['dstsr_loaitru_tienganhdubi'];
                $dstsr_loaitru_gdtc = $tsr_details[$t->masv]['dstsr_loaitru_gdtc'];
              ?>
            <tr>
              <td><?php echo ++$i; ?></td>
              <td><?php echo $dstsr[0]->masv; ?></td>
              <td><?php echo $dstsr[0]->hodem; ?> <?php echo $dstsr[0]->ten; ?></td>
              <td><?php echo $dstsr[0]->ngaysinh; ?></td>
              <td><?php echo $dstsr[0]->tenlop; ?></td>
              <td><?php echo !$dstsr[0]->gioitinh ? "Nam" : "Nữ"; ?></td>

              <td><?php echo $dstsr[0]->ghichu; ?></td>
              <td><?php echo $dstsr[0]->muchotro; ?></td>
              <td><?php echo $dstsr[0]->sum; ?></td>
              <td><?php echo ($dstsr[0]->sum - $dstsr_loaitru_tienganhdubi[0]->sum - $dstsr_loaitru_gdtc[0]->sum); ?></td>
              <td><?php echo $dstsr_loaitru_tienganhdubi[0]->tenlophp; ?>
                <?php echo $dstsr_loaitru_tienganhdubi[0]->tenlophp ? ", " . $dstsr_loaitru_gdtc[0]->tenlophp : ""; ?>
              </td>
              <td> <button style="margin:0px" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-primary">Sửa</button>
                <button style="margin:0px" onclick="alert('Bạn chưa được cấp quyền')" class="btn btn-danger">Xóa</button>
              </td>
            </tr>
          <?php
              }


          ?>
          </tr>

          </tbody>
        </table>

      </div>
    </div>

  </div>
</div>


@stop