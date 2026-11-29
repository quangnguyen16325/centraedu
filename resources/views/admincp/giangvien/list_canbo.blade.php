@extends('admincp.ad_master')
@section('content')

<style>
    .stats-card {
        background: #fff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        border-left: 4px solid #1abc9c;
    }
    .stats-card h4 {
        margin: 0 0 10px 0;
        font-size: 14px;
        color: #7f8c8d;
        text-transform: uppercase;
        font-weight: bold;
    }
    .stats-card .value {
        font-size: 24px;
        font-weight: bold;
        color: #2c3e50;
    }
    .filter-panel {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #eee;
    }
    .teacher-card {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.2s;
        height: 100%;
        border: 1px solid #eee;
    }
    .teacher-card:hover {
        transform: translateY(-5px);
    }
    .teacher-card img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        margin-bottom: 15px;
        border: 3px solid #1abc9c;
    }
    .teacher-card .name {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 5px;
        color: #2c3e50;
    }
    .teacher-card .title {
        color: #1abc9c;
        font-size: 13px;
        margin-bottom: 10px;
        font-weight: 500;
    }
    .teacher-card .info {
        font-size: 13px;
        color: #7f8c8d;
        margin-bottom: 15px;
    }
</style>

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Giảng viên - Cán bộ</h2>
            <div class="pull-right">
                <a href="{{ route('ad.themgiangvien') }}" class="btn btn-success"><i class="fa fa-plus"></i> Thêm mới</a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <!-- Table View -->
            <table id="datatable" class="table table-striped table-bordered bulk_action">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Điện thoại</th>
                        <th>Email</th>   
                        <th>Thao tác</th>                
                    </tr>
                </thead>
                <tbody>
                    @if($dsGv->isEmpty())
                        <tr><td colspan="5" class="text-center">Chưa có Cán bộ</td></tr>
                    @else
                        @foreach($dsGv as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="text-align:center">
                                    <img src="{{ \App\Helpers\AvatarHelper::getGvAvatar($item) }}" 
                                         onerror="this.src='{{ asset('images/avatar_neutral.svg') }}'"
                                         style="width:50px; height:50px; object-fit: cover;" class="img-circle">
                                    <br/>
                                    <strong>{{ $item->chucdanh }}. {{ $item->hodem }} {{ $item->ten }}</strong>
                                    @if($item->is_f0)
                                        <br><span class='label label-danger'>Đang là F0</span>
                                    @endif
                                </td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->email }}<br><small class="text-muted">{{ $item->username }}</small></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('ad.editgiangvien', $item->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> Sửa</a>
                                        <a href="/gv/tkb?email={{ $item->email }}" class="btn btn-success btn-xs">Xem TKB</a>
                                        <a target="_blank" href="/admincp/doi?email={{ str_replace('@vku.udn.vn', '', $item->email) }}" class="btn btn-warning btn-xs">Nhập vai</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

            @if($dsGv->hasPages())
                <div class="text-center" style="margin-top: 20px;">
                    {!! $dsGv->links() !!}
                </div>
            @endif
        </div>
    </div>
</div>
@stop