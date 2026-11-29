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
                <h2>Danh sách sinh viên bảo lưu</h2>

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
                        <th>Giới tính</th>
                        <th>Ngành</th>
                        <th>Bắt đầu</th>
                        <th>Kết thúc</th>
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
                            <td>
                                <?php if ($item['gioitinh'] == 0) { echo 'Nam'; } else { echo 'Nữ'; }?>
                            </td>
                            <td>{!! $item['tennganh'] !!}</td>
                            <td>{!! $item['batdau'] !!}</td>
                            <td>{!! $item['ketthuc'] !!}</td>
                            <td>
                                <a id="quayLaiHoc" onclick="quayLaiHoc({!! $item['id'] !!} ,'{!! $item['masv'] !!}', '{!! $item['hodem'] !!}', '{!! $item['ten'] !!}')" class="btn btn-outline-danger btn-xs" data-toggle="modal" data-target="#confirmModal">Quay lại học</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Xác nhận quay lại học</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <span class="infoSV"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Hủy</button>
                    <a id="hrefQLH" href="" class="btn btn-success"  data-toggle="tooltip" data-placement="top" title="Quay lại học">Xác nhận</a>
                </div>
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

    // thông báo khi quay lại học thành công
    var msg   = '{{Session::get('mess')}}';
    var error = '{{Session::get('error')}}';
    var exist = '{{Session::has('mess')}}';
    if(exist){
        alertify.success('<h4>'+ msg +'</h4>');
    } else if (error) {
        alertify.error('<h4>'+ error +'</h4>');
    }
</script>

<script>
    // popup modal quay lại học
    function quayLaiHoc(id, masv, hodem, ten){
        // console.log(id + masv + hodem + ten);
        $('.infoSV').html('<p>Bạn chắc chắn muốn sinh viên<b> ' + masv + ' - ' + hodem + ' ' + ten + '</b> quay lại học?</p>');
        // $('#hrefQLH').attr("href", "{!! URL::route('ad.postQuayLaiHoc',"id") !!}");
        $('#hrefQLH').attr("href", "../quan-ly-sinh-vien/quay-lai-hoc/"+id);
    }
</script>

        <!-- /top tiles -->

    <!-- /page content -->
@stop