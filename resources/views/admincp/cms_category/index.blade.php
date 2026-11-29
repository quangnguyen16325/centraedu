@extends('admincp.ad_master')

@section('content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Quản lý danh mục thông báo</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Danh sách danh mục</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a href="{{ route('ad.cms_category.create') }}" class="btn btn-primary btn-sm" style="color: white;"><i class="fa fa-plus"></i> Thêm mới</a></li>
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box table-responsive">
                                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Mã DM</th>
                                                <th>Tên DM</th>
                                                <th>Slug</th>
                                                <th>Quyền đăng bài</th>
                                                <th class="text-center">Số lượng bài</th>
                                                <th>Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($categories as $category)
                                            <tr>
                                                <td>{{ $category->CategoryID }}</td>
                                                <td>{{ $category->CategoryName }}</td>
                                                <td>
                                                    <a href="{{ url('vku-'.$category->slug) }}" target="_blank" title="Xem trên trang chủ" class="text-primary" style="font-weight: 500;">
                                                        <i class="fa fa-external-link-square"></i> {{ $category->slug }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @if(is_array($category->allowed_roles))
                                                        @foreach($category->allowed_roles as $role)
                                                            <span class="badge badge-info">{{ $roles[$role] ?? $role }}</span>
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-success" style="font-size: 14px;"><i class="fa fa-file-text-o"></i> {{ $category->posts_count }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('ad.cms.get.list', ['category_id' => $category->CategoryID]) }}" class="btn btn-outline-info btn-xs" title="Quản lý bài viết"><i class="fa fa-list"></i> Bài viết</a>
                                                    <a href="{{ route('ad.cms_category.edit', ['id' => $category->CategoryID]) }}" class="btn btn-outline-primary btn-xs" title="Sửa"><i class="fa fa-edit"></i> Sửa</a>
                                                    @if($category->posts_count == 0)
                                                    <form action="{{ route('ad.cms_category.destroy', ['id' => $category->CategoryID]) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn ẩn danh mục \'{{ $category->CategoryName }}\'?\n\nDanh mục sẽ bị ẩn (không xóa vĩnh viễn).');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-warning btn-xs" title="Ẩn danh mục"><i class="fa fa-eye-slash"></i> Ẩn</button>
                                                    </form>
                                                    @else
                                                    <button type="button" class="btn btn-outline-secondary btn-xs" disabled title="Không thể ẩn: có {{ $category->posts_count }} bài viết"><i class="fa fa-lock"></i></button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
