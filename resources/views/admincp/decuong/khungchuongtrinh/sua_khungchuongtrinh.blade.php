@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">


<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-primary" style="border-top-width: 3px !important;">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-primary font-weight-bold"><i class="fa fa-edit mr-2"></i>Sửa Khung Chương Trình Đào Tạo</h5>
                </div>
                <div class="card-body bg-light">
                    <form action="<?php echo url('admincp/quan-ly/sua-khung-chuong-trinh/' . $idKhung); ?>" method="POST" class="needs-validation" novalidate>
                        {{ csrf_field() }}

                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="tenkhungchuongtrinh">Tên khung chương trình <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="input_tenkhungchuongtrinh" id="tenkhungchuongtrinh" value="{{$getkhungchuongtrinh->tenkhungchuongtrinh}}" required>
                                    <div class="invalid-feedback">Vui lòng nhập tên chương trình.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="thuoc_khoa">Thuộc Khoa <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_khoa" id="thuoc_khoa" required>
                                        <option value="" disabled>-- Chọn Khoa --</option>
                                        @foreach ($all_khoa as $value_all_khoa)
                                        <option value="{{$value_all_khoa->id}}" {{ ($getkhungchuongtrinh->id_khoa == $value_all_khoa->id) ? 'selected' : '' }}>{{$value_all_khoa->tenKhoa}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn Khoa.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="thuoc_nganh">Thuộc Ngành <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_nganh" id="thuoc_nganh" required>
                                        <option value="" disabled>-- Chọn Ngành --</option>
                                        @foreach ($all_nganh as $value_all_nganh)
                                        <option value="{{$value_all_nganh->id}}" {{ ($getkhungchuongtrinh->id_nganh == $value_all_nganh->id) ? 'selected' : '' }}>{{$value_all_nganh->tennganh}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn Ngành.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="tddaotao">Trình độ đào tạo <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_trinhdodaotao" id="tddaotao" required>
                                        <option value="" disabled>-- Chọn trình độ --</option>
                                        @foreach ($all_trinhdo as $value_all_trinhdo)
                                        <option value="{{$value_all_trinhdo->id}}" {{ ($getkhungchuongtrinh->id_trinhdo == $value_all_trinhdo->id) ? 'selected' : '' }}>{{$value_all_trinhdo->trinhdo}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn Trình độ đào tạo.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="htdaotao">Hình thức đào tạo <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_hinhthucdaotao" id="htdaotao" required>
                                        <option value="" disabled>-- Chọn hình thức --</option>
                                        @foreach ($all_hinhthuc as $value_all_hinhthuc)
                                        <option value="{{$value_all_hinhthuc->id}}" {{ ($getkhungchuongtrinh->id_htdaotao == $value_all_hinhthuc->id) ? 'selected' : '' }}>{{$value_all_hinhthuc->tenHinhThuc}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn Hình thức đào tạo.</div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="khoa_hoc">Khóa học <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_khoahoc" id="khoa_hoc" required>
                                        <option value="" disabled>-- Chọn khóa học --</option>
                                        @foreach ($all_khoahoc as $value_all_khoahoc)
                                        <option value="{{$value_all_khoahoc->id}}" {{ ($getkhungchuongtrinh->id_khoahoc == $value_all_khoahoc->id) ? 'selected' : '' }}>{{$value_all_khoahoc->khoahoc}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn Khóa học.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="thuoc_ctdt">Thuộc CTĐT (Tùy chọn)</label>
                                    <select class="form-control select2" name="select_thuocctdt" id="thuoc_ctdt">
                                        <option value="0" {{ ($getkhungchuongtrinh->isKhungnangcao == 0) ? 'selected' : '' }}>-- Không có --</option>
                                        @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                                        <option value="{{$value_all_khungchuongtrinh->id}}" {{ ($getkhungchuongtrinh->isKhungnangcao == $value_all_khungchuongtrinh->id) ? 'selected' : '' }}>{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold text-secondary" for="sotcbatbuoc">Số TC Bắt buộc <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="input_sotcbatbuoc" id="sotcbatbuoc" value="{{$getkhungchuongtrinh->soTCTCbatbuoc}}" required min="0">
                                        <div class="invalid-feedback">Nhập số TC.</div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold text-secondary" for="sotctoithieu">Số TC Tối thiểu <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="input_sotctoithieu" id="sotctoithieu" value="{{$getkhungchuongtrinh->sotctoithieu}}" required min="0">
                                        <div class="invalid-feedback">Nhập số TC.</div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="thoigiandaotao">Thời gian đào tạo (Năm) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.5" class="form-control" name="input_thoigiandaotao" id="thoigiandaotao" value="{{$getkhungchuongtrinh->thoigian}}" required min="1">
                                    <div class="invalid-feedback">Vui lòng nhập thời gian đào tạo hợp lệ.</div>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold text-secondary" for="namapdung">Năm áp dụng <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="select_namapdung" id="namapdung" required>
                                        <option value="" disabled>-- Chọn năm áp dụng --</option>
                                        @foreach ($all_namhoc_hocky as $value_all_namhoc_hocky)
                                        <option value="{{$value_all_namhoc_hocky->id}}" {{ ($getkhungchuongtrinh->id_namapdung == $value_all_namhoc_hocky->id) ? 'selected' : '' }}>{{$value_all_namhoc_hocky->nambatdau .' - '. $value_all_namhoc_hocky->namketthuc}}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Vui lòng chọn năm áp dụng.</div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-center mt-3">
                            <a href="/admincp/quan-ly/quan-ly-chuong-trinh-dao-tao/<?php echo $idKhung; ?>" class="btn btn-secondary mr-2"><i class="fa fa-arrow-left mr-1"></i> Quay lại</a>
                            <button class="btn btn-success" type="submit"><i class="fa fa-save mr-1"></i> Lưu Thay Đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize Select2 if available
        if ($.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });
        }

        // Bootstrap form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    });
</script>


@endsection
