@extends('admincp.ad_master')
@section('content')
<div class="col-md-12">
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-book"></i> Danh sách đề cương <small>{{$ten_khoa}} — {{$ten_khungchuongtrinh}}</small></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">

            @if(Session::has('response_faild'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    {!! Session::get('response_faild') !!}
                    <?php session()->forget('response_faild'); ?>
                </div>
            @endif

            @if(Session::has('response_succ'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    {!! Session::get('response_succ') !!}
                    <?php session()->forget('response_succ'); ?>
                </div>
            @endif

            {{-- Filters --}}
            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-3">
                    <label class="control-label">Khoa</label>
                    <select class="form-control" id="select_khoa">
                        <option value="0">Tất cả</option>
                        <option value="1" <?php if($id_khoa == 1) echo "selected" ?>>Khoa Khoa học máy tính</option>
                        <option value="2" <?php if($id_khoa == 2) echo "selected" ?>>Khoa Kỹ thuật máy tính</option>
                        <option value="3" <?php if($id_khoa == 3) echo "selected" ?>>Khoa Kinh tế số và TMĐT</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="control-label">Khung chương trình</label>
                    <select class="form-control" id="select_khungchuongtrinh">
                        @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                        <option value="{{$value_all_khungchuongtrinh->id}}" <?php if($khungchuongtrinh == $value_all_khungchuongtrinh->id) echo "selected" ?>>{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="control-label">Tìm kiếm</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-search"></i></span>
                        <input type="text" class="form-control" id="nhap_tim_kiem_de_cuong" placeholder="Nhập tên đề cương hoặc giáo viên phụ trách...">
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" style="font-size: 13px;">
                    <thead>
                        <tr class="headings" style="background: #2a3f54; color: #fff;">
                            <th style="width: 40px; text-align: center;">STT</th>
                            <th>Tên đề cương</th>
                            <th style="width: 180px;">GV phụ trách</th>
                            <th style="width: 180px;">Đánh giá HP</th>
                            <th style="width: 200px;">KH giảng dạy</th>
                            <th style="width: 50px; text-align: center;">Xem</th>
                            <th style="width: 50px; text-align: center;">Sửa</th>
                            <th style="width: 50px; text-align: center;">Xoá</th>
                        </tr>
                    </thead>
                    <tbody id="body-danh-sach-de-cuong">
                        <?php $stt_dsdc = 1; ?>
                        @foreach($all_decuong as $value_decuong)
                        <tr>
                            <td style="text-align: center;">{{$stt_dsdc}}</td>
                            <td><strong>{{$value_decuong->tenhocphan}}</strong></td>
                            <td>{{$value_decuong->hodem}} {{$value_decuong->ten}}</td>
                            <td>
                                @if($value_decuong->has_dghp == 0)
                                    <a href="{{URL::to('admincp/quan-ly/danh-gia-hoc-phan/'.$value_decuong->id_decuong)}}" class="btn btn-success btn-xs"><i class="fa fa-plus"></i> Thêm ĐGHP</a>
                                @else
                                    <a href="{{URL::to('admincp/quan-ly/edit-danh-gia-hoc-phan/'.$value_decuong->id_decuong)}}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i> Sửa ĐGHP</a>
                                @endif
                            </td>
                            <td>
                                @if($value_decuong->has_khgd == 0)
                                    <a href="{{URL::to('admincp/quan-ly/ke-hoach-giang-day/'.$value_decuong->id_decuong)}}" class="btn btn-success btn-xs"><i class="fa fa-plus"></i> Thêm KHGD</a>
                                @else
                                    <a href="{{URL::to('admincp/quan-ly/edit-ke-hoach-giang-day/'.$value_decuong->id_decuong)}}" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i> Sửa KHGD</a>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="{{URL::to('admincp/quan-ly/xem-de-cuong/'.$value_decuong->id_decuong)}}" class="btn btn-info btn-xs" title="Xem đề cương"><i class="fa fa-eye"></i></a>
                            </td>
                            <td style="text-align: center;">
                                <a href="{{URL::to('admincp/quan-ly/edit-de-cuong/'.$value_decuong->id_decuong)}}" class="btn btn-primary btn-xs" title="Sửa đề cương"><i class="fa fa-pencil"></i></a>
                            </td>
                            <td style="text-align: center;">
                                <a href="{{URL::to('admincp/quan-ly/delete-de-cuong/'.$value_decuong->id_decuong)}}" class="btn btn-danger btn-xs" title="Xoá đề cương" onclick="return confirm('Bạn có chắc chắn muốn xoá?');"><i class="fa fa-trash"></i></a>
                            </td>
                            <?php $stt_dsdc++; ?>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($all_decuong) == 0)
                <div class="alert alert-info" style="text-align: center;">
                    <i class="fa fa-info-circle"></i> Chưa có đề cương nào trong danh sách.
                </div>
            @endif

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#select_khoa').on('change', function () {
            var url = $(this).val();
            var idnh = $('#select_khungchuongtrinh').val();
            if (url) {
                window.location.href = window.location.origin + '/admincp/decuong/danh-sach-de-cuong/' + url + '/' + idnh;
            }
            return false;
        });

        $('#select_khungchuongtrinh').on('change', function () {
            var idnh = $(this).val();
            var url = $('#select_khoa').val();
            if (idnh) {
                window.location.href = window.location.origin + '/admincp/decuong/danh-sach-de-cuong/' + url + '/' + idnh;
            }
            return false;
        });

        $('#nhap_tim_kiem_de_cuong').keyup(function() {
            var query = this.value;
            var id_khoa = {{$id_khoa}};
            var namhoc = $('#select_namhoc').val();
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/tim-kiem-de-cuong')}}",
                method: 'get',
                data: {query: query, id_khoa: id_khoa, namhoc: namhoc, _token: _token},
                success: function(data) {
                    if (data != null) {
                        $('#body-danh-sach-de-cuong').html(data);
                    }
                }
            });
        });
    });
</script>
@endsection