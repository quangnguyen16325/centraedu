@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:20px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
</style>
<div class="col-md-8 col-md-offset-2 col-sm-12" style="padding-top:10px;padding-bottom:30px">
    <x-center.page-header
        title="Tạo bài kiểm tra đầu vào"
        description="Thiết lập thông tin, thời gian mở và đề thi liên kết."
        icon="fa-plus"
        action-url="/admincp/center/kiem-tra-dau-vao/quan-ly"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />
    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:8px;margin-bottom:16px">
            <ul style="margin:0 0 0 16px;padding:0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="ctr-card">
        <form action="/admincp/center/kiem-tra-dau-vao/them" method="POST" enctype="multipart/form-data">
            @csrf
            @include('trungtam.entrance.partials.form-fields')
            <div class="ctr-form-actions">
                <a href="/admincp/center/kiem-tra-dau-vao/quan-ly" class="ctr-btn-cancel">Hủy</a>
                <button type="submit" class="ctr-btn-save"><i class="fa fa-save"></i> Tạo bài kiểm tra</button>
            </div>
        </form>
    </div>
</div>
@stop
