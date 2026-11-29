@extends('admincp.ad_master')
@section('content')

<style>
    .dtHorizontalExampleWrapper {
        max-width: 600px;
        margin: 0 auto;
    }

    #dtHorizontalExample th, td {
        white-space: nowrap;
    }

    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_asc_disabled:after,
    table.dataTable thead .sorting_asc_disabled:before,
    table.dataTable thead .sorting_desc:after,
    table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting_desc_disabled:after,
    table.dataTable thead .sorting_desc_disabled:before {
        bottom: .5em;
    }
</style>
    <!-- page content -->

        <!-- top tiles -->
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp {!! $lop->tenlop !!}</h2>

                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm jambo_table bulk_action" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Họ đệm</th>
                        <th>Tên</th>
                        <th>Ngành</th>
                        <th>E-mail</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th>SĐT</th>
                        <th>Dân tộc</th>
                        <th>Tôn giáo</th>
                        <th>CMND</th>
                        <th>Trường THPT</th>
                        <th>Họ tên bố</th>
                        <th>Họ tên mẹ</th>
                        <th>SĐT liên hệ</th>
                        <th>Địa chỉ liên hệ</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $stt=1; ?>
                    @foreach($dsSv as $item)
                        <tr>
                            <td scope="row">{!! $stt++ !!}</td>
                            <td>{!! $item['masv'] !!}</td>
                            <td>{!! $item['hodem'] !!}</td>
                            <td>{!! $item['ten'] !!}</td>
                            <td>{!! $item['tennganh'] !!}</td>
                            <td>{!! $item['email'] !!}</td>
                            <td>{!! $item['ngaysinh'] !!}</td>
                            <td>
                                <?php if ($item['gioitinh'] == 0) { echo 'Nam'; } else { echo 'Nữ'; }?>
                            </td>
                            <td>{!! $item['sodt'] !!}</td>
                            <td>{!! $item['dantoc'] !!}</td>
                            <td>{!! $item['tongiao'] !!}</td>
                            <td>{!! $item['cmnd'] !!}</td>
                            <td>{!! $item['truongTHPT'] !!}</td>
                            <td>{!! $item['hotenbo'] !!}</td>
                            <td>{!! $item['hotenme'] !!}</td>
                            <td>{!! $item['sodt_lh'] !!}</td>
                            <td>{!! $item['diachi_lh'] !!}</td>
                            <td>
                                <a href="{!! URL::route('ad.getChinhSuaThongTinSV',$item['id']) !!}" class="btn btn-outline-danger btn-xs">Chỉnh sửa</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

<!-- Scroll -->
<script>
    $(document).ready(function () {
        $('#dtHorizontalExample').DataTable({
            "scrollX": true
        });
        $('.dataTables_length').addClass('bs-select');
    });
</script>

        <!-- /top tiles -->

    <!-- /page content -->
@stop