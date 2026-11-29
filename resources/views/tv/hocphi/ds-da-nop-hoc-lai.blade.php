@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách đã nộp học phí HỌC LẠI</h2>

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
                @foreach ($namhoc as $item)
                <?php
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

          <!-- Lớp SH -->
          <div class="form-group">
            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
            </label>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <select name="tenlop" style="width:50%; float:left;" class="namhoc select2_single form-control">
                <option value="">Chọn lớp</option>
                <?php
                // $lop passed from controller
                ?>

                @foreach ($lop as $item)
                <?php
                if (isset($_GET['tenlop']) && $item->id == $_GET['tenlop']) $e = "selected";
                else $e = "";
                ?>
                <option <?php echo $e; ?> value="{!! $item->id !!}">
                  Lớp {!! $item->tenlop !!}
                </option>
                @endforeach

              </select>
              <div style="width:50%; float:left;">
                <input type="text" placeholder="yyyy-mm-dd. (2020-01-07)" name="ngaythu" class="form-control" value="<?php echo isset($_GET['ngaythu']) ? $_GET['ngaythu'] : ""; ?>">
              </div>
            </div>
          </div>
          <div class="ln_solid"></div>
          <div class="form-group">
            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
              <button type="submit" class="btn btn-primary">Xem danh sách đã nộp học phí</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@if($dsdanop!=null)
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

          <tr>
            <td>STT</td>
            <td>Mã SV</td>
            <td>Lớp</td>
            <td>Tên Sinh viên</td>
            <td>Đơn giá</td>
            <td>Tổng số TC</td>
            <td>Số biên lai</td>
            <td>Ngày thu</td>

            <td>Học phí học lại</td>

            <td>Ghi chú</td>
          </tr>

          <?php $tonghoclai = 0;
          $tonghocmoi = 0;
          $tonghoantien = 0;
          $tongbaohiemyte = 0;
          $tongquocphong = 0; ?>
          @foreach ($dsdanop as $key=>$item)
          <?php
          $stt = 0;
          $co = true;
          foreach ($dsdanophoclai as $i) {
            if ($item->masv == $i->masv) {
              $co = false;
            }
          }
          ?>
          @continue($co)
          <?php


          $tong = 0;
          ?>
          <tr class="an_<?php echo $item->masv; ?>">
            <td> {{++$stt}} </td>
            <td> {{$item->masv}}</td>
            <td> {{$item->tl}}</td>
            <td> {{$item->hodem." ".$item->ten}}</td>
            <td> {{($item->dongia)}}</td>
            <td>{{$item->slmonlai}}</td>
            <td>{{$item->sobienlai}}</td>
            <td>{{date_format(new DateTime($item->ngaythu), 'd/m/Y')}}</td>

            <td class="hoclai"><?php

                                foreach ($dsdanophoclai as $i) {
                                  if ($item->masv == $i->masv) {
                                    echo ($i->sotien);

                                    $tonghoclai += $i->sotien;
                                    $tong += $i->sotien;
                                  }
                                }

                                ?>
            </td>

            <td>
              <?php
              if ($item->nguoithu == 823) {
                echo "Lâm";
              }
              if ($item->nguoithu == 822) {
                echo "Thành";
              }
              if ($item->nguoithu == 963) {
                echo "Hồng";
              }
              ?>
            </td>
          </tr>
          @endforeach
          <?php

          $thuhocphi = $tonghoclai + $tonghocmoi - $tonghoantien;

          $tong = $thuhocphi + $tongbaohiemyte + $tongquocphong;
          ?>
          </tbody>
        </table>

        <div style="text-align:right">
          <h2>Tổng thu học phí : <span style="color:red">{{number_format($thuhocphi)}}</span> </h2>
          (trong đó: học mới <span style="color:green">{{number_format($tonghocmoi)}}</span> - học lại: <span style="color:green">{{number_format($tonghoclai)}}</span> - hoàn tiền 5%: <span style="color:green">{{number_format($tonghoantien)}}</span>
          <!--<h2 >Tổng thu học phí (đã giảm 5%) : <span style="color:red">{{number_format($thuhocphi*0.95)}}</span> </h2>-->

          <h2>Tổng thu BYHT : <span style="color:red">{{number_format($tongbaohiemyte)}}</span> </h2>
          <!--<h2 >Tổng thu GDGP : <span style="color:red">{{number_format($tongquocphong)}}</span> </h2>-->

          ----------------
          <h3>Tổng thu: <span style="color:red">{{number_format($tong)}}</span></h3>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  // $('#reportrange_right').data('daterangepicker');
  $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
    console.log(ev);
    $('#daterange').val('');
  });
  $('#hudoacucmanh').click(function(event) {
    submit_post_via_hidden_form(
      '{!!route("ad.postCamThiDoHocPhi")!!}', {
        _token: '{{ csrf_token() }}',
        hocky: <?= (isset($_GET['namhoc'])) ? $_GET['namhoc'] : "" ?>,
        namhoc: <?= (isset($_GET['hocky'])) ? $_GET['hocky'] : "" ?>
      }
    );
  });

  function submit_post_via_hidden_form(url, params) {
    var f = $("<form target='_blank' method='POST' style='display:none;'></form>").attr({
      action: url
    }).appendTo(document.body);

    for (var i in params) {
      if (params.hasOwnProperty(i)) {
        $('<input type="hidden" />').attr({
          name: i,
          value: params[i]
        }).appendTo(f);
      }
    }

    f.submit();

    f.remove();
  }
</script>
<style>
  td:nth-child(9),
  td:nth-child(10),
  td:nth-child(11),
  td:nth-child(12) {
    background: #CCC
  }
</style>
@endif
@stop