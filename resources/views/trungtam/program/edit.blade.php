@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-form-header{background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff}
.ctr-form-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:20px;margin-bottom:16px}
.ctr-form-card h4{font-size:16px;font-weight:600;color:#1e293b;margin:0 0 16px;border-bottom:1px solid #f1f5f9;padding-bottom:8px}
.ctr-form-card .form-control{border-radius:8px;border:1px solid #e2e8f0}
.ctr-form-card .form-control:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.1)}
</style>

<div class="col-md-10 col-md-offset-1">
    <x-center.page-header
        title="Chỉnh sửa chương trình"
        description="{{ $program->ten }}"
        icon="fa-pencil"
        action-url="/admincp/center/chuong-trinh/{{ $program->id }}"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @if($errors->any())
    <div class="alert alert-danger" style="border-radius:8px">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <form action="/admincp/center/chuong-trinh/{{ $program->id }}/sua" method="POST">
        @csrf
        @method('PUT')

        <div class="ctr-form-card">
            <h4><i class="fa fa-info-circle"></i> Thông tin chung</h4>
            <div class="form-group">
                <label>Tên chương trình <span style="color:red">*</span></label>
                <input type="text" name="ten" class="form-control" value="{{ old('ten', $program->ten) }}" required>
            </div>
            @if(isset($categories) && $categories->isNotEmpty())
            <div class="form-group">
                <label>Danh mục chương trình</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Không phân loại --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $program->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->ten }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="mota" class="form-control" rows="4">{{ old('mota', $program->mota) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tags</label>
                        <input type="text" name="tags" class="form-control" value="{{ old('tags', $program->tags) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="trang_thai" class="form-control">
                            <option value="active" {{ $program->trang_thai == 'active' ? 'selected' : '' }}>Công khai</option>
                            <option value="archived" {{ $program->trang_thai != 'active' ? 'selected' : '' }}>Cá nhân</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between">
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}" class="btn btn-default" style="border-radius:8px">Huỷ</a>
            <button type="submit" class="btn btn-primary" style="border-radius:8px">
                <i class="fa fa-save"></i> Lưu thay đổi
            </button>
        </div>
    </form>

    {{-- Danger zone --}}
    <div class="ctr-form-card" style="margin-top:16px;border-color:#fecaca">
        <h4 style="color:#dc2626"><i class="fa fa-exclamation-triangle"></i> Vùng nguy hiểm</h4>
        <form action="/admincp/center/chuong-trinh/{{ $program->id }}/xoa" method="POST" style="display:inline"
              onsubmit="return confirm('Xoá chương trình này? Hành động này không thể hoàn tác.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="border-radius:8px">
                <i class="fa fa-trash"></i> Xoá chương trình
            </button>
        </form>
    </div>
</div>
@stop
