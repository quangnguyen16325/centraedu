@extends('admincp.ad_master')
@section('title', 'Double Check - Tất cả Tables')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2><i class="fa fa-database"></i> Double Check — Quản lý bảng dữ liệu</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <p class="text-muted" style="margin-bottom:20px;">
                    <i class="fa fa-info-circle"></i> Chức năng này cho phép bạn duyệt và quản lý trực tiếp các bảng dữ liệu master (danh mục, cấu hình) trong hệ thống.
                </p>

                @foreach($groups as $groupName => $items)
                <div class="x_panel" style="border-left: 3px solid #3498db; margin-bottom: 15px;">
                    <div class="x_title" style="border-bottom: 1px solid #e8e8e8; padding: 5px 10px;">
                        <h2 style="font-size: 15px; font-weight: 600;">{{ $groupName }}</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content" style="padding: 10px;">
                        <table class="table table-hover table-striped" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:40%">Table</th>
                                    <th style="width:30%">Tên hiển thị</th>
                                    <th style="width:15%">Số records</th>
                                    <th style="width:15%">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td>
                                        <code>{{ $item['name'] }}</code>
                                        @if(!$item['exists'])
                                            <span class="label label-danger">Chưa tồn tại</span>
                                        @endif
                                    </td>
                                    <td>{{ $item['label'] }}</td>
                                    <td>
                                        @if($item['exists'])
                                            <span class="badge" style="background:#3498db;">{{ $item['count'] }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item['exists'])
                                            <a href="{{ route('ad.doublecheck.browse', $item['name']) }}" class="btn btn-xs btn-primary">
                                                <i class="fa fa-eye"></i> Duyệt
                                            </a>
                                        @else
                                            <span class="text-muted text-sm">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
@endsection
