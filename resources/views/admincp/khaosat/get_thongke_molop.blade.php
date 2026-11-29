@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="x_title">
      <h2>Thống kê mở lớp
        <small>

          <select class="hocky">
            <?php
            $hk1 = "";
            $hk2 = "";
            $hk3 = "";
            ?>
            @if ($nhHienhanh["hocky"]==1)
            @php
            $hk1 = "selected";
            @endphp
            @elseif ($nhHienhanh["hocky"]==2)
            @php
            $hk2 = "selected";
            @endphp

            @elseif ($nhHienhanh["hocky"]==3)
            @php
            $hk3 = "selected";
            @endphp
            @endif

            <option {{$hk1}} value="1">Học kỳ 1</option>
            <option {{$hk2}} value="2">Học kỳ 2</option>
            <option {{$hk3}} value="3">Học kỳ hè</option>
          </select>
          <!-- Năm học -->
          <select class="namhoc">
            <?php
            $array = array();
            ?>
            @foreach ($namhoc as $item)
            @if(in_array($item['id'], $array))
            @continue
            @endif
            <?php
            $array[] = $item['id'];
            $namhientai = "";
            ?>
            @if ($nhHienhanh["id"]==$item['id'])
            @php
            $namhientai = "selected";
            @endphp
            @else
            $namhientai = "";
            @endif
            <option {{$namhientai}} value="{!! $item['id'] !!}">
              Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
            </option>
            @endforeach
          </select>
        </small>
      </h2>
      <div class="clearfix"></div>
    </div>
    <div class="x_content">
      <p class="text-muted font-13 m-b-30">

      </p>
      <table class="table table-striped jambo_table bulk_action">
        <thead>
          <tr>
            <th>STT</th>
            <th>Lớp học phần</th>
            <th>Số lượng đăng ký</th>
            <th>Đồng ý cho mở lớp</th>
            <th>Hành động</th>
          </tr>
        </thead>

        <tbody class="lophocphan">
          <?php $stt = 1;
          $temp = 0; ?>
          @foreach($thongke as $item)

          <tr class="even pointer">
            <td class=" " align="center">
              <?php
              echo $stt . " ";
              $stt++;
              ?>
            </td>
            <td class=" ">{!! $item->tenhocphan !!}</td>
            <td>
              {!! $item->dem !!}
            </td>
            <td align="center">
              <?php
              if ($item->has_details) {
                if ($item->trangthai == null) {
                  echo "<span style='color:red'>Chưa</span><br/>";
                  echo "<a href='/admincp/khao-sat/bat-trang-thai/" . $item->hp_id . "'><button class='btn btn-primary'>Bật trạng thái</button></a>";
                } else {
                  echo "<span style='color:#008000'>SV đã được thấy thông báo duyệt</span><br/>";
                }
              }
              ?>
            </td>
            <td class=" ">

              <div class="modal fade" id="email_<?php echo $item->hp_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Danh sách sinh viên đã đăng ký mở lớp mới</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <?php
                    $email_tv = $item->email_tv;
                    ?>


                    <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                    <div class="modal-body">
                      <div class="form-group">
                        <label for="comment">Email sinh viên đề nghị mở lớp HP này:</label>

                        <textarea class="form-control" rows="8"><?php echo $email_tv; ?></textarea>
                        <input type="hidden" name="email_tv" value="<?php echo $email_tv; ?>" />
                      </div>

                    </div>
                    <div class="modal-footer">
                      <?php $title = "Thông báo"; ?>
                      <!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
                      <a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv; ?>&su=<?php echo $title; ?>" target="_blank">
                        <button type="button" class="btn btn-success">Gửi Thông Báo</button>
                      </a>
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>

                    </div>

                  </div>
                </div>
              </div>

              <a href="/admincp/lop-hoc-phan/them-lop-hp"><button class="btn btn-primary">Mở lớp học phần mới</button></a><br />
              <a href="/admincp/khao-sat/danh-sach-yeu-cau-excel/<?php echo $item->hp_id; ?>"><button class="btn btn-success">Download Excel</button></a><a href="/admincp/khao-sat/danh-sach-masv/<?php echo $item->hp_id; ?>"><button class="btn btn-success">Lấy mã sinh viên</button></a><a href="/admincp/khao-sat/tim-thoi-gian/<?php echo $item->hp_id; ?>"><button class="btn btn-success">Tìm thời gian trống</button></a><br />
              <a href="/admincp/them-sinh-vien-lhp/1166?masv=1234-5678"><button class="btn btn-success">Thêm sinh viên vào lớp học phần</button></a><br />
              <a href="#"><button data-toggle="modal" data-target="#email_<?php echo $item->hp_id; ?>" class="btn btn-warning">Phản hồi email cho sinh viên</button></a><br />

            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>




  </div>
</div>


<!-- /top tiles -->
<!-- /page content -->
@stop