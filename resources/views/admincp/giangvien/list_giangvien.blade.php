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
    .view-mode-btn {
        padding: 8px 15px;
        border-radius: 4px;
        margin-left: 5px;
    }
    .view-mode-btn.active {
        background-color: #1abc9c;
        color: #fff;
    }
</style>

<div class="col-md-12 col-sm-12 col-xs-12">
    <!-- Statistics Section -->
    <div class="row">
        <div class="col-md-3">
            <div class="stats-card">
                <h4>Tổng số giảng viên</h4>
                <div class="value">{{ $statistics['total'] }}</div>
            </div>
        </div>
        @foreach($statistics['byTitle']->take(3) as $stat)
        <div class="col-md-3">
            <div class="stats-card" style="border-left-color: #3498db;">
                <h4>Trình độ: {{ $stat->chucdanh }}</h4>
                <div class="value">{{ $stat->total }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="x_panel">
        <div class="x_title">
            <h2>Quản lý Giảng viên</h2>
            <div class="pull-right">
                <a href="{{ route('ad.themgiangvien') }}" class="btn btn-success"><i class="fa fa-plus"></i> Thêm mới giảng viên</a>
            </div>
            <div class="clearfix"></div>
        </div>

        <div class="x_content">
            <!-- Filter Section -->
            <div class="filter-panel">
                <form action="{{ route('ad.getgiangvien') }}" method="GET" class="form-horizontal">
                    <input type="hidden" name="mode" value="{{ $filter->mode }}">
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="col-md-12">Tìm kiếm:</label>
                                <div class="col-md-12">
                                    <input type="text" name="search" value="{{ $filter->search }}" class="form-control" placeholder="Tên, Email, Username...">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="col-md-12">Đơn vị:</label>
                                <div class="col-md-12">
                                    <select name="donvi_id" class="form-control select2">
                                        <option value="">-- Tất cả đơn vị --</option>
                                        @foreach($dsDv as $dv)
                                            <option value="{{ $dv->id }}" {{ $filter->donvi_id == $dv->id ? 'selected' : '' }}>{{ $dv->tendonvi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="col-md-12">Chức danh/Học vị:</label>
                                <div class="col-md-12">
                                    <select name="chucdanh" class="form-control">
                                        <option value="">-- Tất cả --</option>
                                        @foreach($dsChucdanh as $cd)
                                            <option value="{{ $cd }}" {{ $filter->chucdanh == $cd ? 'selected' : '' }}>{{ $cd }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="col-md-12">&nbsp;</label>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Lọc dữ liệu</button>
                                    <a href="{{ route('ad.getgiangvien', ['mode' => $filter->mode]) }}" class="btn btn-default">Xóa lọc</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr style="margin: 10px 0;">

                    <div class="row">
                        <div class="col-md-12">
                            <div style="background: #e7f3fe; border: 1px solid #bce8f1; padding: 10px; border-radius: 5px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4 style="margin: 5px 0; color: #31708f;"><i class="fa fa-info-circle"></i> CHỌN CHẾ ĐỘ HIỂN THỊ</h4>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <div class="btn-group" role="group">
                                            <a href="{{ request()->fullUrlWithQuery(['mode' => 'table']) }}" class="btn btn-sm {{ $filter->mode == 'table' ? 'btn-primary active' : 'btn-info' }}">
                                                <i class="fa fa-list"></i> DẠNG BẢNG (Data Table)
                                            </a>
                                            <a href="{{ request()->fullUrlWithQuery(['mode' => 'card']) }}" class="btn btn-sm {{ $filter->mode == 'card' ? 'btn-primary active' : 'btn-info' }}">
                                                <i class="fa fa-th"></i> DẠNG THẺ (Title Mode)
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            @if($dsGv->isEmpty())
                <div class="alert alert-info text-center">Không tìm thấy giảng viên nào phù hợp với điều kiện lọc.</div>
            @else
                @if($filter->mode == 'table')
                    <!-- Table Mode -->
                    <table class="table table-striped table-bordered datatable">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Ảnh</th>
                                <th>Thông tin</th>
                                <th>Liên hệ</th>
                                <th>Đơn vị</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dsGv as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="text-center">
                                <img src="{{ \App\Helpers\AvatarHelper::getGvAvatar($item) }}" 
                                     onerror="this.src='{{ asset('images/avatar_neutral.svg') }}'"
                                     style="width:50px; height:50px; object-fit: cover;" class="img-circle">
                            </td>
                                    <td>
                                        <strong>{{ $item->chucdanh }} {{ $item->hodem }} {{ $item->ten }}</strong><br>
                                        <small class="text-muted">Username: {{ $item->username }}</small>
                                    </td>
                                    <td>
                                        <i class="fa fa-phone"></i> {{ $item->phone }}<br>
                                        <i class="fa fa-envelope"></i> {{ $item->email }}
                                    </td>
                                    <td>{{ $item->tendonvi }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown">
                                                Tác vụ <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                <li><a href="{{ route('ad.editgiangvien', $item->id) }}"><i class="fa fa-edit"></i> Sửa thông tin</a></li>
                                                <li><a href="/gv/tkb?email={{ $item->email }}"><i class="fa fa-calendar"></i> Xem TKB</a></li>
                                                <li class="divider"></li>
                                                <li><a target="_blank" href="/admincp/doi?email={{ str_replace('@vku.udn.vn', '', $item->email) }}"><i class="fa fa-user-secret"></i> Nhập vai</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <!-- Card Mode -->
                    <div class="row">
                        @foreach($dsGv as $item)
                            <div class="col-md-3 col-sm-6">
                                <div class="teacher-card">
                                    <img src="{{ \App\Helpers\AvatarHelper::getGvAvatar($item) }}" 
                                         onerror="this.src='{{ asset('images/avatar_neutral.svg') }}'"
                                         class="img-circle">
                                    <div class="title">{{ $item->chucdanh }}</div>
                                    <div class="name">{{ $item->hodem }} {{ $item->ten }}</div>
                                    <div class="info">
                                        <p><i class="fa fa-building"></i> {{ $item->tendonvi }}</p>
                                        <p><i class="fa fa-envelope"></i> {{ $item->email }}</p>
                                        <p><i class="fa fa-phone"></i> {{ $item->phone }}</p>
                                    </div>
                                    <div class="actions">
                                        <a href="{{ route('ad.editgiangvien', $item->id) }}" class="btn btn-xs btn-primary" title="Sửa"><i class="fa fa-pencil"></i></a>
                                        <a href="/gv/tkb?email={{ $item->email }}" class="btn btn-xs btn-success" title="TKB"><i class="fa fa-calendar"></i></a>
                                        <a target="_blank" href="/admincp/doi?email={{ str_replace('@vku.udn.vn', '', $item->email) }}" class="btn btn-xs btn-warning" title="Nhập vai"><i class="fa fa-user-secret"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif

            @if($dsGv->hasPages())
                <div class="text-center" style="margin-top: 20px;">
                    {!! $dsGv->appends(request()->query())->links() !!}
                </div>
            @endif
        </div>
    </div>
</div>

@stop