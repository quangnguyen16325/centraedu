@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
  <div class="page-title">
    <div class="title_left">
      <h3><i class="fa fa-eye"></i> Xem trước dữ liệu Import</h3>
    </div>
    <div class="title_right">
      <a href="{{ route('ctsv.sinhvien.import') }}" class="btn btn-default pull-right">
        <i class="fa fa-arrow-left"></i> Upload lại
      </a>
    </div>
  </div>
  <div class="clearfix"></div>

  <div class="row">
    <div class="col-md-12">

      {{-- Summary cards --}}
      @php
        $totalRows   = count($rows);
        $validRows   = collect($rows)->filter(fn($r) => $r->isValid())->count();
        $invalidRows = $totalRows - $validRows;
        $dupRows     = collect($rows)->filter(fn($r) => $r->isDuplicate)->count();
      @endphp
      <div class="row" style="margin-bottom:15px;">
        <div class="col-sm-3">
          <div class="x_panel" style="text-align:center;padding:15px;">
            <div style="font-size:28px;font-weight:bold;color:#31708f;">{{ $totalRows }}</div>
            <small>Tổng dòng</small>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="x_panel" style="text-align:center;padding:15px;">
            <div style="font-size:28px;font-weight:bold;color:#5cb85c;">{{ $validRows }}</div>
            <small>Hợp lệ</small>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="x_panel" style="text-align:center;padding:15px;">
            <div style="font-size:28px;font-weight:bold;color:#f0ad4e;">{{ $dupRows }}</div>
            <small>Trùng mã SV</small>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="x_panel" style="text-align:center;padding:15px;">
            <div style="font-size:28px;font-weight:bold;color:#d9534f;">{{ $invalidRows }}</div>
            <small>Có lỗi</small>
          </div>
        </div>
      </div>

      {{-- Confirm form --}}
      <div class="x_panel">
        <div class="x_title">
          <h4>Tùy chọn Import</h4>
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <form method="POST" action="{{ route('ctsv.sinhvien.csv-confirm') }}" id="confirm-form">
            @csrf
            <div class="row">
              <div class="col-md-5">
                <div class="form-group">
                  <label>Gán vào lớp sinh hoạt <small class="text-muted">(tùy chọn, áp dụng cho toàn batch)</small></label>
                  <select name="lopsh_id" class="form-control">
                    <option value="">-- Không gán lớp --</option>
                    @foreach($lopsh as $lop)
                      <option value="{{ $lop->id }}">{{ $lop->tenlop }} {{ $lop->khoaK ? '(K'.$lop->khoaK.')' : '' }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Xử lý khi trùng mã SV</label>
                  <div>
                    <label class="radio-inline">
                      <input type="radio" name="overwrite" value="0" checked> <span style="color:#d9534f;font-weight:bold;">Bỏ qua</span> (không ghi đè)
                    </label>
                    &nbsp;&nbsp;
                    <label class="radio-inline">
                      <input type="radio" name="overwrite" value="1"> <span style="color:#f0ad4e;font-weight:bold;">Ghi đè</span> dữ liệu cũ
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <label>&nbsp;</label><br>
                  <button type="submit" class="btn btn-success btn-lg" onclick="return confirmImport()">
                    <i class="fa fa-check"></i> Xác nhận Import {{ $validRows }} sinh viên
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      {{-- Preview table --}}
      <div class="x_panel">
        <div class="x_title">
          <h4>Dữ liệu sẽ được import <small>({{ $totalRows }} dòng)</small></h4>
          <ul class="nav navbar-right panel_toolbox">
            <li><a href="{{ route('ctsv.sinhvien.import') }}" class="btn btn-xs btn-default"><i class="fa fa-times"></i> Hủy</a></li>
          </ul>
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <div class="table-responsive">
            <table class="table table-bordered table-hover table-condensed" style="font-size:12px;">
              <thead class="thead-default">
                <tr>
                  <th>#</th>
                  <th>Mã SV</th>
                  <th>Họ đệm</th>
                  <th>Tên</th>
                  <th>Email</th>
                  <th>Ngày sinh</th>
                  <th>Giới tính</th>
                  <th>Điện thoại</th>
                  <th>Địa chỉ</th>
                  <th>Trạng thái</th>
                </tr>
              </thead>
              <tbody>
                @foreach($rows as $i => $row)
                  @php
                    $rowClass = '';
                    if (!$row->isValid())       $rowClass = 'danger';
                    elseif ($row->isDuplicate)  $rowClass = 'warning';
                  @endphp
                  <tr class="{{ $rowClass }}">
                    <td>{{ $i + 2 }}</td>
                    <td><strong>{{ $row->masv }}</strong></td>
                    <td>{{ $row->hodem }}</td>
                    <td>{{ $row->ten }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->ngaysinh }}</td>
                    <td>{{ $row->gioitinh }}</td>
                    <td>{{ $row->dienthoai }}</td>
                    <td>{{ $row->diachi }}</td>
                    <td>
                      @if(!$row->isValid())
                        <span class="label label-danger"><i class="fa fa-times"></i> Lỗi</span>
                        <ul class="mb-0 pl-3" style="font-size:11px;">
                          @foreach($row->errors as $err)
                            <li>{{ $err }}</li>
                          @endforeach
                        </ul>
                      @elseif($row->isDuplicate)
                        <span class="label label-warning"><i class="fa fa-exclamation-triangle"></i> Đã tồn tại</span>
                      @else
                        <span class="label label-success"><i class="fa fa-check"></i> Mới</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div style="margin-top:10px;font-size:12px;">
            <span class="label label-success">&nbsp;</span> Mới &nbsp;
            <span class="label label-warning">&nbsp;</span> Đã tồn tại (sẽ bỏ qua hoặc ghi đè) &nbsp;
            <span class="label label-danger">&nbsp;</span> Có lỗi (sẽ bị bỏ qua)
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function confirmImport() {
  var validCount = {{ $validRows }};
  var overwriteEl = document.querySelector('input[name="overwrite"]:checked');
  var overwrite = overwriteEl ? overwriteEl.value === '1' : false;
  var dupCount = {{ $dupRows }};
  var newCount = validCount - dupCount;

  var msg = 'Xác nhận import:\n';
  msg += '- ' + newCount + ' SV mới sẽ được thêm vào\n';
  if (dupCount > 0) {
    msg += '- ' + dupCount + ' SV trùng sẽ ' + (overwrite ? 'Ghi đè' : 'Bị bỏ qua') + '\n';
  }
  msg += '\nBạn có chắc muốn tiếp tục?';
  return confirm(msg);
}
</script>
@endsection
