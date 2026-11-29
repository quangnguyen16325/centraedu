@extends('admincp.ad_master')

@section('content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Cập nhật danh mục thông báo</h3>
            </div>
        </div>
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Thông tin danh mục</h2>
                        <ul class="nav navbar-right panel_toolbox">
                            <li><a href="{{ route('ad.cms_category.index') }}" class="btn btn-secondary btn-sm" style="color: white;"><i class="fa fa-arrow-left"></i> Quay lại</a></li>
                            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{{ route('ad.cms_category.update', ['id' => $category->CategoryID]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="item form-group">
                                <label class="col-form-label col-md-3 col-sm-3 label-align" for="name">Tên danh mục <span class="required">*</span>
                                </label>
                                <div class="col-md-6 col-sm-6 ">
                                    <input type="text" id="name" name="name" required="required" class="form-control" value="{{ old('name', $category->CategoryName) }}">
                                </div>
                            </div>

                            <div class="item form-group">
                                <label class="col-form-label col-md-3 col-sm-3 label-align" for="slug">Slug (Bỏ trống để tự tạo)
                                </label>
                                <div class="col-md-6 col-sm-6 ">
                                    <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
                                </div>
                            </div>
                            
                            <div class="item form-group">
                                <label class="col-form-label col-md-3 col-sm-3 label-align">Phân quyền đăng bài
                                </label>
                                <div class="col-md-6 col-sm-6 ">
                                    <div class="checkbox">
                                        @foreach($roles as $key => $label)
                                            <label style="margin-right: 15px;">
                                                <input type="checkbox" name="allowed_roles[]" value="{{ $key }}" {{ (is_array(old('allowed_roles', $category->allowed_roles)) && in_array($key, old('allowed_roles', $category->allowed_roles))) ? 'checked' : '' }}> {{ $label }} ({{ $key }})
                                            </label>
                                        @endforeach
                                    </div>
                                    <small class="form-text text-muted">Trừ admin, các phòng ban/giảng viên được tick vào mới có quyền đăng bài vào danh mục này.</small>
                                </div>
                            </div>

                            <div class="ln_solid"></div>
                            <div class="item form-group">
                                <div class="col-md-6 col-sm-6 offset-md-3">
                                    <a href="{{ route('ad.cms_category.index') }}" class="btn btn-primary" type="button">Hủy</a>
                                    <button type="submit" class="btn btn-success">Cập nhật</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
