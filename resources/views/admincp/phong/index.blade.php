@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Quản lý phòng</h2>
            <div class="pull-right">
                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#loaiPhongModal">
                    <i class="fa fa-list"></i> Quản lý loại phòng
                </button>
                <a href="{{ route('ad.phong.create') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Thêm phòng
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('error') }}
                </div>
            @endif

            <table id="datatable-phong" class="table table-striped table-bordered jambo_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên phòng</th>
                        <th>Khu</th>
                        <th>Loại phòng</th>
                        <th>Số chỗ</th>
                        <th>Máy chiếu</th>
                        <th>Điều hòa</th>
                        <th>Loa</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($phongs as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $p->tenphong }}</strong></td>
                        <td>{{ $p->tenkhu }}</td>
                        <td>
                            {{ $p->loai_mota ?? $p->loaiphong }}
                            @if($p->is_phong_lab)
                                <span class="label label-primary" style="font-size:10px">Lab</span>
                            @endif
                        </td>
                        <td>{{ $p->socho }}</td>
                        <td class="text-center">{!! $p->maychieu ? '<i class="fa fa-check text-success"></i>' : '' !!}</td>
                        <td class="text-center">{!! $p->dieuhoa ? '<i class="fa fa-check text-success"></i>' : '' !!}</td>
                        <td class="text-center">{!! $p->loa ? '<i class="fa fa-check text-success"></i>' : '' !!}</td>
                        <td>
                            <a href="{{ route('ad.phong.edit', $p->id) }}" class="btn btn-xs btn-warning" title="Sửa">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <form action="{{ route('ad.phong.destroy', $p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" title="Xóa">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Quản lý loại phòng -->
<div class="modal fade" id="loaiPhongModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Quản lý loại phòng</h4>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered" id="loaiPhongTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Mô tả</th>
                            <th>Phòng Lab</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loaiPhongs as $lp)
                        <tr>
                            <td>{{ $lp->id }}</td>
                            <td>{{ $lp->mota }}</td>
                            <td class="text-center">
                                @if($lp->is_phong_lab)
                                    <span class="label label-primary">Lab</span>
                                @else
                                    <span class="label label-default">Không</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr>
                <h5><i class="fa fa-plus"></i> Thêm loại phòng mới</h5>
                <form id="formAddLoaiPhong" class="form-inline">
                    @csrf
                    <div class="form-group">
                        <input type="text" class="form-control" name="mota" placeholder="Mô tả loại phòng" required style="width:300px">
                    </div>
                    <div class="form-group" style="margin-left:10px">
                        <label>
                            <input type="checkbox" name="is_phong_lab" value="1"> Phòng Lab
                        </label>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm" style="margin-left:10px">
                        <i class="fa fa-plus"></i> Thêm
                    </button>
                </form>
                <div id="addLoaiPhongResult" style="margin-top:10px"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $('#datatable-phong').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json"
        },
        "pageLength": 25
    });

    $('#formAddLoaiPhong').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            url: '{{ route("ad.phong.storeLoaiPhong") }}',
            method: 'POST',
            data: formData,
            success: function(res) {
                if (res.success) {
                    var lab = res.data.is_phong_lab ? '<span class="label label-primary">Lab</span>' : '<span class="label label-default">Không</span>';
                    $('#loaiPhongTable tbody').append(
                        '<tr><td>' + res.data.id + '</td><td>' + res.data.mota + '</td><td class="text-center">' + lab + '</td></tr>'
                    );
                    $('#formAddLoaiPhong')[0].reset();
                    $('#addLoaiPhongResult').html('<div class="alert alert-success">Thêm thành công!</div>');
                    setTimeout(function() { $('#addLoaiPhongResult').html(''); }, 2000);
                }
            },
            error: function() {
                $('#addLoaiPhongResult').html('<div class="alert alert-danger">Có lỗi xảy ra!</div>');
            }
        });
    });
});
</script>
<!-- /page content -->
@stop
