@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px}
.ctr-btn-save{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 28px;border:none;border-radius:12px;background:linear-gradient(135deg,#172554,#1E3A8A);color:#fff;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 6px 16px rgba(30, 58, 138,.25)}
.ctr-btn-save:hover{opacity:.92;color:#fff}
.ctr-btn-cancel{display:inline-flex;align-items:center;height:42px;padding:0 20px;border-radius:12px;background:#f1f5f9;color:#475569;font-size:14px;font-weight:600;text-decoration:none}
.ctr-btn-cancel:hover{background:#e2e8f0;color:#334155;text-decoration:none}
.ctr-form-actions{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:8px}
</style>
@php
    $classSelectOptions = $classes->map(fn ($c) => [
        'value' => (string) $c->id,
        'label' => ($c->ma_lop ? $c->ma_lop.' — ' : '').$c->ten_lop,
    ]);
@endphp
<div class="col-md-8 col-md-offset-2">
    <x-center.page-header
        title="Tạo bài tập mới"
        description="Giao bài tập về nhà cho lớp học phần."
        icon="fa-plus"
    />
    @if($errors->any())<div class="alert alert-danger" style="border-radius:8px">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <div class="ctr-card">
        <form action="/admincp/center/bai-tap/them" method="POST">@csrf
        <div class="form-group"><label>Tiêu đề *</label><input type="text" name="tieu_de" class="form-control" style="border-radius:8px" value="{{ old('tieu_de') }}" required></div>
        <div class="form-group">
            <x-center.form-select
                id="homework-class-id"
                name="center_lhp_id"
                label="Lớp *"
                placeholder="-- Chọn --"
                :options="$classSelectOptions"
                :selected="old('center_lhp_id')"
                :required="true"
            />
        </div>
        <div class="form-group"><label>Nội dung</label><textarea name="noi_dung" class="form-control" style="border-radius:8px" rows="4">{{ old('noi_dung') }}</textarea></div>
        <div class="form-group"><label>Hạn nộp</label><input type="datetime-local" name="han_nop" class="form-control" style="border-radius:8px" value="{{ old('han_nop') }}"></div>
        <div class="ctr-form-actions">
            <a href="/admincp/center/bai-tap" class="ctr-btn-cancel">Huỷ</a>
            <button type="submit" class="ctr-btn-save"><i class="fa fa-save"></i> Tạo</button>
        </div>
        </form>
    </div>
</div>
@stop
