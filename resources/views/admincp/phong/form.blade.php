@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>{{ $phong ? 'Sửa phòng: ' . $phong->tenphong : 'Thêm phòng mới' }}</h2>
            <div class="pull-right">
                <a href="{{ route('ad.phong.index') }}" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Quay lại
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <form method="POST" action="{{ $phong ? route('ad.phong.update', $phong->id) : route('ad.phong.store') }}" class="form-horizontal form-label-left">
                @csrf

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên phòng <span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tenphong" class="form-control" value="{{ $phong->tenphong ?? '' }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Khu</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tenkhu" class="form-control" value="{{ $phong->tenkhu ?? '' }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Loại phòng <span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="loai" class="form-control" required>
                            <option value="">-- Chọn loại phòng --</option>
                            @foreach($loaiPhongs as $lp)
                                <option value="{{ $lp->id }}" {{ ($phong && $phong->loai == $lp->id) ? 'selected' : '' }}>
                                    {{ $lp->mota }}
                                    @if($lp->is_phong_lab) (Lab) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Số chỗ</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="socho" class="form-control" value="{{ $phong->socho ?? '' }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Phòng online</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="phongonline" class="form-control" value="{{ $phong->phongonline ?? '' }}" placeholder="Link phòng online">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Trang thiết bị</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="maychieu" value="1" {{ ($phong && $phong->maychieu) ? 'checked' : '' }}> Máy chiếu
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="dieuhoa" value="1" {{ ($phong && $phong->dieuhoa) ? 'checked' : '' }}> Điều hòa
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="loa" value="1" {{ ($phong && $phong->loa) ? 'checked' : '' }}> Loa
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Ghi chú</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea name="ghichu" class="form-control" rows="3">{{ $phong->ghichu ?? '' }}</textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Trạng thái</label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="trangthai" value="1" {{ ($phong && $phong->trangthai) ? 'checked' : '' }}> Đang hoạt động
                        </label>
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <a href="{{ route('ad.phong.index') }}" class="btn btn-default">Hủy</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> {{ $phong ? 'Cập nhật' : 'Thêm mới' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /page content -->
@stop
