@extends('admincp.ad_master')
@section('content')
<div class="module">
    <div class="module-head">
        <h3>Cập nhật trang thông tin: {{$page->title}}</h3>
    </div>
    <div class="module-body">
        @if ($errors->any())
            <div class="alert alert-error">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <strong>Lỗi!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-horizontal row-fluid" action="{{route('ad.cms_page.update', $page->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="control-group">
                <label class="control-label" for="title">Tiêu đề trang</label>
                <div class="controls">
                    <input type="text" id="title" name="title" value="{{old('title', $page->title)}}" class="span8" required>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="status">Trạng thái</label>
                <div class="controls">
                    <label class="checkbox">
                        <input type="checkbox" name="status" id="status" value="1" {{ old('status', $page->status) ? 'checked' : '' }}>
                        Hiển thị
                    </label>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="content">Nội dung</label>
                <div class="controls">
                    <textarea class="span12 summernote" rows="10" name="content" id="content">{{old('content', $page->content)}}</textarea>
                </div>
            </div>

            <div class="control-group">
                <div class="controls">
                    <button type="submit" class="btn btn-primary">Thêm mới</button>
                    <a href="{{route('ad.cms_page.index')}}" class="btn">Hủy</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 400
        });
    });
</script>
@endsection
