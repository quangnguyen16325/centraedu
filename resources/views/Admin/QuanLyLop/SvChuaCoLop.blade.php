@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
  <div class="page-title">
    <div class="title_left">
      <h3><i class="fa fa-users-slash"></i> Sinh viên chưa có lớp sinh hoạt</h3>
    </div>
    <div class="title_right">
      <a href="{{ route('admin.quanlylop.danhsach') }}" class="btn btn-default pull-right">
        <i class="fa fa-arrow-left"></i> Quay lại danh sách lớp
      </a>
      <a href="{{ route('ctsv.sinhvien.import') }}" class="btn btn-primary pull-right" style="margin-right:5px;">
        <i class="fa fa-file-import"></i> Import / Gán lớp
      </a>
    </div>
  </div>
  <div class="clearfix"></div>

  <div class="row">
    <div class="col-md-12">
      <div class="x_panel">
        <div class="x_title">
          <h4>Danh sách sinh viên chưa có lớp sinh hoạt
            <span class="badge" style="background:#d9534f;">{{ count($sinhvien) }}</span>
          </h4>
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          @if(count($sinhvien) === 0)
            <div class="alert alert-success">
              <i class="fa fa-check-circle"></i> Tất cả sinh viên đã được gán vào lớp sinh hoạt!
            </div>
          @else
            <p class="text-muted">Đây là các sinh viên chưa được phân vào lớp sinh hoạt nào. Bạn có thể vào trang <a href="{{ route('ctsv.sinhvien.import') }}">Import</a> để gán lớp hàng loạt.</p>
            <div class="table-responsive">
              <table class="table table-bordered table-hover table-striped" id="tbl-sv">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Mã SV</th>
                    <th>Họ đệm</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Ngày sinh</th>
                    <th>Giới tính</th>
                    <th>Hành động</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($sinhvien as $i => $sv)
                    <tr>
                      <td>{{ $i + 1 }}</td>
                      <td><a href="{{ route('ad.chitietsv', $sv->masv) }}">{{ $sv->masv }}</a></td>
                      <td>{{ $sv->hodem }}</td>
                      <td>{{ $sv->ten }}</td>
                      <td>{{ $sv->email }}</td>
                      <td>{{ $sv->ngaysinh }}</td>
                      <td>{{ $sv->gioitinh }}</td>
                      <td>
                        <a href="{{ route('ad.suasinhvien.canhan', $sv->masv) }}" class="btn btn-xs btn-warning">
                          <i class="fa fa-edit"></i> Sửa
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  jQuery(document).ready(function () {
    jQuery('#tbl-sv').DataTable({
      language: { url: '//cdn.datatables.net/plug-ins/1.12.1/i18n/vi.json' },
      pageLength: 25,
      order: [[2, 'asc']]
    });
  });
</script>
@endsection
