@extends('admincp.ad_master')
@section('content')
<!-- page content -->

<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách điểm sinh viên lớp {!! $lop->tenlop !!}</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">

            <table class="table table-striped jambo_table bulk_action">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Họ đệm</th>
                        <th>Tên</th>
                        <th>Số buổi vắng</th>
                        <th>Tổng ĐD thực tế</th>
                        <th>Điểm CC (Trọng số: {!! count($dsSv) > 0 ? $dsSv[0]['trongso_cc'] : 0 !!})</th>
                        <th class="text-center"><i class="fa fa-list fa-fw"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $stt = 1; ?>
                    @foreach($dsSv as $item)
                    <tr>
                        <th scope="row">{!! $stt++ !!}</th>
                        <td>{!! $item['masv'] !!}</td>
                        <td>{!! $item['hodem'] !!}</td>
                        <td>{!! $item['ten'] !!}</td>
                        <td>
                            @if($item['so_lan_nghi'] > 0)
                            <a href="#" class="view-absences" data-toggle="modal" data-target="#absenceModal" data-name="{!! $item['hodem'] !!} {!! $item['ten'] !!}" data-masv="{!! $item['masv'] !!}" data-absences='{{ json_encode($item['chitiet_vang']) }}'>
                                <span class="badge bg-danger" style="background-color: #d9534f; font-size: 14px;">{!! $item['so_lan_nghi'] !!} buổi</span>
                            </a>
                            @else
                            <span class="badge bg-success" style="background-color: #5cb85c; font-size: 14px;">0 buổi</span>
                            @endif
                        </td>
                        <td><span class="badge bg-info" style="background-color: #5bc0de; font-size: 14px;">{!! $item['max_nghi'] !!}</span></td>
                        <td>
                            @if($item['diem_cc'] !== '' && $item['diem_cc'] !== null)
                            <b>{!! $item['diem_cc'] !!}</b>
                            @else
                            <span class="text-warning"><i class="fa fa-lock fa-fw"></i> Chưa nhập điểm</span>
                            @endif
                        </td>
                        <td class="text-center"><a href="{!! URL::route('ad.getDiemdanhSV',$item['masv']) !!}" title="Chi tiết môn học"><i class="fa fa-info-circle fa-lg text-primary"></i></a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>


<!-- Absence Details Modal -->
<div class="modal fade" id="absenceModal" tabindex="-1" role="dialog" aria-labelledby="absenceModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="absenceModalLabel">Chi tiết vắng - <span id="modalStudentName"></span> (<span id="modalStudentId"></span>)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Thời gian vắng</th>
                            <th>Nội dung bài học</th>
                        </tr>
                    </thead>
                    <tbody id="absenceTableBody">
                        <!-- Rows populated by JS -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.view-absences').on('click', function() {
            var name = $(this).data('name');
            var masv = $(this).data('masv');
            var absences = $(this).data('absences');

            $('#modalStudentName').text(name);
            $('#modalStudentId').text(masv);

            var tbody = $('#absenceTableBody');
            tbody.empty();

            if (absences && absences.length > 0) {
                var stt = 1;
                absences.forEach(function(abs) {
                    var timeStr = abs.ngaynghi ? abs.ngaynghi : 'N/A';
                    var noidung = abs.noidung ? abs.noidung : '<i>(Chưa cập nhật)</i>';
                    tbody.append('<tr><td>' + (stt++) + '</td><td>' + timeStr + '</td><td>' + noidung + '</td></tr>');
                });
            } else {
                tbody.append('<tr><td colspan="3" class="text-center">Dữ liệu trống</td></tr>');
            }
        });
    });
</script>

<!-- /page content -->
@stop