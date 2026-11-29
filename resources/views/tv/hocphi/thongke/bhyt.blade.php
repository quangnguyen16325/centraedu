@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách BHYT</h2>

        <div class="clearfix"></div>
      </div>

      <div class="x_content">
        <!-- Học kỳ -->
        <form method="GET" action="{{route('ad.getHPThongKe')}}" class="form-horizontal form-label-left">
          <div class="form-group">
            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
            </label>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">

                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected";
                        if (isset($nhHienhanh) && $nhHienhanh->hocky == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected";
                        if (isset($nhHienhanh) && $nhHienhanh->hocky == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected";
                        if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected"; ?> value="3">Học kỳ hè</option>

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
              <button type="submit" class="btn btn-primary">Xem danh sách đã nộp BHYT</button>
              <div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Danh sách Mã sinh viên đã hoàn thành học phí BHYT</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <?php

                    $masv = "";
                    foreach ($khoankhac as $d) {
                      $masv .= $d->masv . "\r\n";
                    }

                    $email_gv = "";

                    ?>
                    <form action="{{route('gv.sendmail')}}" method="post">

                      <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                      <div class="modal-body">
                        <div class="form-group">
                          <label for="comment">Mã sinh viên:</label>

                          <textarea class="form-control" rows="8"><?php echo $masv; ?></textarea>
                        </div>

                      </div>

                    </form>
                  </div>
                </div>
              </div>

              <button data-toggle="modal" data-target="#email" id="mailbutton" type="button" class="btn btn-warning">Xuất danh sách</button>

            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        Danh sách hóa đơn:
        <table id="1datatable" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>STT</th>
              <td>Mã SV</td>
              <td>Tên Sinh viên</td>

              <td>Lớp</td>

              <td>Số biên lai</td>
              <td>Ngày thu</td>

              <td>Số tiền</td>
              <td>Nội dung thu</td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <?php $tonghoclai = 0;
              $tonghocmoi = 0;
              $tongbaohiemyte = 0;
              $tong = 0;
              $i = 0;
              $tong = 0; ?>
              @foreach ($khoankhac as $item)
              <?php

              $i++;
              ?>
              <td> {{$i}} </td>
              <td> {{$item->masv}}</td>

              <td> {{$item->hodem." ".$item->ten}}</td>
              <td> {{$item->tenlop}}</td>


              <td>{{$item->sobienlai}}</td>
              <td>{{date_format(new DateTime($item->ngaythu), 'd/m/Y')}}</td>


              <td><?php
                  echo number_format($item->sotien);
                  $tong += $item->sotien;

                  ?></td>
              <td>Thu tiền BHYT (<?php
                                  echo isset($bhyt_diengiai[$item->masv]) ? $bhyt_diengiai[$item->masv] : '';
                                  ?>)</td>
              </td>
            </tr>
            @endforeach
            <?php
            $thuhocphi = $tonghoclai + $tonghocmoi;

            ?>
          </tbody>
        </table>
        <div style="text-align:right">

          <h2>Tổng thu BHYT : <span style="color:red">{{number_format($tong)}}</span> </h2>


        </div>
      </div>
    </div>
  </div>
</div>


@stop