@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
    .ctdt-page { padding: 10px 0; }
    .ctdt-header-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
        margin-bottom: 16px;
    }
    .ctdt-gradient-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .ctdt-gradient-header h2 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ctdt-gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .ctdt-switch-btn {
        padding: 8px 18px;
        border: 1.5px solid rgba(255,255,255,.35);
        border-radius: 8px;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
        backdrop-filter: blur(4px);
    }
    .ctdt-switch-btn:hover {
        background: rgba(255,255,255,.25);
        border-color: rgba(255,255,255,.6);
        text-decoration: none;
        color: #fff;
    }
    .ctdt-toolbar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding: 14px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        align-items: center;
    }
    .ctdt-toolbar .toolbar-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        align-items: center;
    }
    .ctdt-toolbar .toolbar-sep {
        width: 1px;
        height: 24px;
        background: #e2e8f0;
        margin: 0 4px;
    }
    .ctdt-info-body {
        padding: 20px 24px;
    }
    .ctdt-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 20px;
    }
    .ctdt-info-item { font-size: 13px; color: #64748b; margin-bottom: 6px; }
    .ctdt-info-item strong { color: #1e293b; display: block; margin-top: 2px; }
    .ctdt-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        background: #f0fdf4;
        color: #166534;
    }
    .ctdt-badge i { font-size: 10px; }
    @media (max-width: 768px) {
        .ctdt-info-grid { grid-template-columns: 1fr; }
        .ctdt-gradient-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="quan-ly-chuong-trinh-dao-tao ctdt-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12 nopadding">

                {{-- MODERN HEADER --}}
                <div class="ctdt-header-card">
                    <div class="ctdt-gradient-header">
                        <div>
                            <h2><i class="fa fa-sitemap"></i> Quản lý chương trình đào tạo</h2>
                            <div class="subtitle">{{ $khungchuongtrinh->tenkhungchuongtrinh }}</div>
                        </div>
                        <span class="ctdt-switch-btn" id="doi-khung-chuong-trinh">
                            <i class="fa fa-exchange"></i> Đổi khung chương trình
                        </span>
                    </div>

                    <div class="ctdt-toolbar">
                        <div class="toolbar-group">
                            <a href="/admincp/quan-ly/them-khung-chuong-trinh" class="btn btn-sm btn-success"><i class="fa fa-plus-circle mr-1"></i> Tạo CTĐT mới</a>
                            <a href="/admincp/quan-ly/sua-khung-chuong-trinh/<?php echo $idKhung; ?>" class="btn btn-sm btn-primary"><i class="fa fa-edit mr-1"></i> Sửa CTĐT</a>
                        </div>
                        <div class="toolbar-sep"></div>
                        <div class="toolbar-group">
                            <a href="/admincp/quan-ly/khung-chuong-trinh/<?php echo $idKhung; ?>" class="btn btn-sm" style="background:#7c3aed;color:#fff;font-weight:600"><i class="fa fa-book mr-1"></i> Đề cương chi tiết</a>
                            <a href="/admincp/quan-ly/quan-ly-plo/<?php echo $idKhung; ?>" class="btn btn-sm" style="background:#0891b2;color:#fff;font-weight:600"><i class="fa fa-check-square mr-1"></i> Chuẩn đầu ra</a>
                            <a href="/admincp/exam-course?khung_id=<?php echo $idKhung; ?>" class="btn btn-sm" style="background:#dc2626;color:#fff;font-weight:600"><i class="fa fa-tasks mr-1"></i> Kiểm tra</a>
                        </div>
                        <div class="toolbar-sep"></div>
                        <div class="toolbar-group">
                            <button class="btn btn-sm btn-outline-danger" id="xoa-ctdt"><i class="fa fa-trash mr-1"></i> Xóa CTĐT</button>
                            <button class="btn btn-sm btn-outline-warning" id="xoa-noi-dung-ctdt"><i class="fa fa-minus-square mr-1"></i> Xóa nội dung</button>
                            <button class="btn btn-sm btn-outline-info" id="copy-noi-dung-tu-ctdt-khac"><i class="fa fa-copy mr-1"></i> Sao chép</button>
                        </div>
                    </div>

                    <div class="ctdt-info-body">
                        <?php
                        $tinchi = DB::select("SELECT * FROM table_khungchuongtrinh_khoiluongkienthuc_chitiet WHERE id_khung = ?", [(int)$khungchuongtrinh->id]);
                        $tcbb = 0;
                        $tctc = 0;
                        foreach ($tinchi as $tc) {
                            if ($tc->sotc_batbuoc != "") $tcbb += $tc->sotc_batbuoc;
                            if ($tc->sotc_tuchon != "") $tctc += $tc->sotc_tuchon;
                        }
                        ?>
                        <div class="ctdt-info-grid">
                            <div>
                                <div class="ctdt-info-item">Tên chương trình <strong>{{ $khungchuongtrinh->tenkhungchuongtrinh }}</strong></div>
                                <div class="ctdt-info-item">Ngành <strong>{{ $khungchuongtrinh->tennganh }}</strong></div>
                                <div class="ctdt-info-item">Loại hình <strong>Chính quy</strong></div>
                            </div>
                            <div>
                                <div class="ctdt-info-item">Tổng TC tích lũy <strong>{{ $khungchuongtrinh->soTCTCbatbuoc }}</strong></div>
                                <div class="ctdt-info-item">TC bắt buộc <strong><?php echo $tcbb; ?></strong></div>
                                <div class="ctdt-info-item">TC tự chọn <strong><?php echo $tctc; ?></strong></div>
                            </div>
                            <div>
                                <div class="ctdt-badge"><i class="fa fa-check-circle"></i> Đào tạo tín chỉ</div>
                                <br><br>
                                <div class="ctdt-badge"><i class="fa fa-check-circle"></i> Đang sử dụng</div>
                            </div>
                        </div>
                        @if($khungchuongtrinh->muctieu)
                        <div class="ctdt-info-item" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #f1f5f9;">
                            Mục tiêu <strong>{{ $khungchuongtrinh->muctieu }}</strong>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- MODALS (unchanged functionality) --}}
                <div id="modal-doi-khung-chuong-trinh" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="table-modal-doi-khung-chuong-trinh">
                            <h4>Đổi khung chương trình</h4>
                            <hr>
                            <p><i>Chọn khung chương trình cần đổi</i> <br> </p>
                            <span><i style="color:#3d9af9;" class="fa fa-check-circle"></i> : Khung chương trình đang chọn</span>
                            <div class="table-scroll">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <td style="width:3%;">#</td>
                                            <td style="width:55%;">Khung chương trình</td>
                                            <td style="width:5%;">Cấu hình</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $stt = 1; ?>
                                        @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                                        @if ($value_all_khungchuongtrinh->hasChild == 0)
                                        <tr>
                                            <td>{{$stt++}}</td>
                                            <td style="width:55%;text-align:left;">
                                                <a href="<?php echo url('admincp/quan-ly/chuong-trinh-dao-tao/' . $value_all_khungchuongtrinh->id); ?>">{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</a>
                                            </td>
                                            <td>
                                                @if ($value_all_khungchuongtrinh->id == $idKhung)
                                                <i style="color:#3d9af9;" class="fa fa-check-circle"></i>
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="modal-sao-chep-noi-dung-khung-chuong-trinh" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="table-modal-sao-chep-noi-dung-khung-chuong-trinh">
                            <div id="layout-sao-chep-1">
                                <h4>Vui lòng chọn Khung chương trình và các hạng mục muốn sao chép</h4>
                                <table>
                                    <tr><td colspan="2"><strong>1. Chọn Khung chương trình muốn sao chép</strong></td></tr>
                                    <tr>
                                        <td colspan="2" id="td-sao-chep-select-chon-khung">
                                            <select name="" id="chon-khung-muon-sao-chep">
                                                <option value="0">None</option>
                                                @foreach ($cackhungkhac as $value_cackhungkhac)
                                                <option value="{{$value_cackhungkhac->id}}">{{$value_cackhungkhac->tenkhungchuongtrinh}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr><td colspan="2"><strong>2. Chọn các hạng mục muốn sao chép</strong></td></tr>
                                    <tr><td><input type="checkbox" class="checktieptucsaochep" id="sao-chep-po"></td><td>PO</td></tr>
                                    <tr><td><input type="checkbox" class="checktieptucsaochep" id="sao-chep-plo"></td><td>PLO</td></tr>
                                    <tr><td><input type="checkbox" class="checktieptucsaochep" id="sao-chep-hoc-phan"></td><td>Học phần trong khung</td></tr>
                                    <tr><td><input type="checkbox" class="checktieptucsaochep" id="sao-chep-de-cuong"></td><td>Đề cương chi tiết của các học phần</td></tr>
                                </table>
                                <button class="btn btn-info" id="tiep-tuc">Tiếp tục</button>
                            </div>
                            <div style="display:none" id="layout-sao-chep-2">
                                <h4>Xác nhận</h4>
                                <p id="text-thay-doi"></p>
                                <button class="btn btn-danger" id="quay-lai">Quay lại</button>
                                <button class="btn btn-success" id="tien-hanh-sao-chep">Sao Chép</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Confirm Xóa nội dung --}}
                <div id="modal-confirm-xoa-noidung" class="modal">
                    <div class="modal-content" style="width:40%!important;border-radius:12px">
                        <span class="close-modal">&times;</span>
                        <div style="padding:24px">
                            <h4 style="color:#dc2626;font-size:18px;font-weight:700"><i class="fa fa-exclamation-triangle mr-2"></i>Xóa toàn bộ nội dung CTĐT</h4>
                            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:14px;margin:16px 0;font-size:13px;color:#991b1b">
                                <strong>⚠ Cảnh báo:</strong> Thao tác này sẽ xóa TẤT CẢ học phần, khối kiến thức, mối quan hệ HP trong khung chương trình <strong>{{ $khungchuongtrinh->tenkhungchuongtrinh }}</strong>.
                                <br><br>Dữ liệu đã xóa <strong>không thể khôi phục</strong>.
                            </div>
                            <div style="text-align:right;margin-top:16px">
                                <button class="btn btn-secondary btn-sm close-modal" style="border-radius:20px;padding:6px 20px">Hủy</button>
                                <button class="btn btn-danger btn-sm" id="confirm-xoa-noidung" style="border-radius:20px;padding:6px 20px;font-weight:600"><i class="fa fa-trash mr-1"></i>Xác nhận xóa nội dung</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Confirm Xóa CTĐT --}}
                <div id="modal-confirm-xoa-ctdt" class="modal">
                    <div class="modal-content" style="width:40%!important;border-radius:12px">
                        <span class="close-modal">&times;</span>
                        <div style="padding:24px">
                            <h4 style="color:#dc2626;font-size:18px;font-weight:700"><i class="fa fa-exclamation-triangle mr-2"></i>Xóa chương trình đào tạo</h4>
                            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:14px;margin:16px 0;font-size:13px;color:#991b1b">
                                <strong>⚠ Cực kỳ nguy hiểm:</strong> Thao tác này sẽ xóa HOÀN TOÀN chương trình đào tạo <strong>{{ $khungchuongtrinh->tenkhungchuongtrinh }}</strong> bao gồm toàn bộ học phần, đề cương, PLO, PO và mọi cấu hình liên quan.
                                <br><br>Nếu có sinh viên đang theo học CTĐT này, dữ liệu sẽ bị ảnh hưởng nghiêm trọng.
                            </div>
                            <div style="text-align:right;margin-top:16px">
                                <button class="btn btn-secondary btn-sm close-modal" style="border-radius:20px;padding:6px 20px">Hủy</button>
                                <button class="btn btn-danger btn-sm" id="confirm-xoa-ctdt" style="border-radius:20px;padding:6px 20px;font-weight:600"><i class="fa fa-trash mr-1"></i>Xác nhận xóa CTĐT</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SUBJECT TABLE --}}
                <div class="ctdt-header-card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2" style="padding: 14px 24px; border-bottom: 1px solid #e2e8f0;">
                        <div class="list-action d-flex flex-wrap gap-2" style="gap: 8px;">
                            <button class="btn btn-sm btn-outline-primary" id="thay-doi-tinh-chat-hoc-phan"><i class="fa fa-exchange mr-1"></i>Đổi tính chất</button>
                            <button class="btn btn-sm btn-outline-danger" id="xoa-hoc-phan"><i class="fa fa-trash mr-1"></i>Xóa</button>
                            <button class="btn btn-sm btn-outline-info" id="thiet-lap-moi-quan-he-hoc-phan"><i class="fa fa-link mr-1"></i>Mối quan hệ</button>
                            <button class="btn btn-sm btn-outline-secondary" id="quan-ly-nhom-hoc-phan" data-href='{{url("/admincp/quan-ly/them-khoi-luong-kien-thuc-khung-chuong-trinh/".$idKhung)}}'><i class="fa fa-th-large mr-1"></i>Nhóm HP</button>
                            <?php if ($khungchuongtrinh->isKhungnangcao == 0) { ?>
                                <button class="btn btn-sm btn-outline-dark" id="quan-ly-nhom-hoc-phan-chuyen-nganh" data-href='{{url("/admincp/quan-ly/them-khoi-luong-kien-thuc-chuyen-nganh-khung-chuong-trinh/".$idKhung)}}'><i class="fa fa-graduation-cap mr-1"></i>ĐH Chuyên ngành</button>
                            <?php } ?>
                        </div>
                        <a href="/admincp/decuong/them-hoc-phan-khung-chuong-trinh?id=<?php echo $idKhung; ?>" class="btn btn-sm btn-success"><i class="fa fa-plus mr-1"></i>Thêm học phần</a>
                    </div>

                    <div class="card-body bg-light pt-2 pb-2" style="padding: 10px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="form-group mb-0 d-flex align-items-center">
                                    <label class="mr-2 mb-0 text-secondary font-weight-bold" id="text-hoc-ky-du-kien">Học kì:</label>
                                    <select class="form-control form-control-sm" style="width: auto;" id="select-hoc-ky-du-kien">
                                        <option value="0">Tất cả</option>
                                        @foreach($list_hocky as $value_list_hocky)
                                        <option value="{{$value_list_hocky->hocky}}" <?php if ($value_list_hocky->hocky == 1) echo "selected"; ?>>Học kỳ {{$value_list_hocky->hocky}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8 text-right">
                                <div class="custom-control custom-switch d-inline-block">
                                    <input type="checkbox" class="custom-control-input" id="hien-thi-theo-nhom-hoc-phan">
                                    <label class="custom-control-label text-secondary" for="hien-thi-theo-nhom-hoc-phan" style="cursor: pointer;">Hiển thị theo nhóm học phần</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0 table-khung-chuong-trinh" style="overflow:auto">
                        <table class="table table-bordered table-hover table-striped mb-0">
                            <thead>
                                <tr style="background:#1e3a5f;color:#fff">
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px">#</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px;text-align:left">Mã HP</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px;text-align:left;width:45%">Tên học phần</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px">Số TC</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px">Học kỳ</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px">Bắt buộc</th>
                                    <th class="align-middle" style="font-size:12px;font-weight:600;padding:10px">Tích lũy</th>
                                </tr>
                            </thead>
                            <tbody id="body-table-hocphan-khungchuongtrinh">
                                <!-- AJAX Content -->
                            </tbody>
                            <input type="hidden" name="" id="id-hocphan-clicked">
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function showToast(msg,type){
        var bg = type === 'error' ? '#dc2626' : '#1e3a5f';
        var t = $('<div style="position:fixed;top:20px;right:20px;background:'+bg+';color:#fff;padding:14px 28px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2)">' + msg + '</div>');
        $('body').append(t);
        setTimeout(function(){ t.fadeOut(500, function(){ t.remove(); }); }, 3000);
    }
    $(document).ready(function() {
        var height = $(window).height();
        height2 = height - 400;
        $(".table-khung-chuong-trinh").css("height", height2);

        $('#thay-doi-tinh-chat-hoc-phan').click(function() {

            let id_hocphan_clicked = $("#id-hocphan-clicked").val();
            let id_khung = "{{$idKhung}}";

            if (id_hocphan_clicked.trim().length) {
                window.location.href = window.location.origin + '/admincp/quan-ly/sua-hoc-phan-khung-chuong-trinh/' + id_hocphan_clicked + '/' + id_khung;
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $('#xoa-hoc-phan').click(function() {

            let id_hocphan_clicked = $("#id-hocphan-clicked").val();
            let id_khung = "{{$idKhung}}";

            if (id_hocphan_clicked.trim().length) {
                window.location.href = window.location.origin + '/admincp/decuong/xoa-hoc-phan-khung-chuong-trinh/' + id_hocphan_clicked + '/' + id_khung;
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $('#select-hoc-ky-du-kien').on('change', function() {
            var hocky = $(this).val();
            if (hocky) {
                load_hocphan_khungchuongtrinh(hocky);
            }
            return false;
        });

        load_hocphan_khungchuongtrinh(0);

        function load_hocphan_khungchuongtrinh(hocky) {

            let id_khung = "{{$idKhung}}";

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-hoc-phan-khung-chuong-trinh')}}",
                method: 'GET',
                data: {
                    hocky: hocky,
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#body-table-hocphan-khungchuongtrinh').html(data);
                    }
                }
            });
        }

        function xoa_hocphan(id) {

            let id_hocphan_clicked = $("#id-hocphan-clicked").val();

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-hoc-phan-khung-chuong-trinh')}}",
                method: 'GET',
                success: function(data) {
                    if (data != null) {
                        $('#body-table-hocphan-khungchuongtrinh').html(data);
                    }
                }
            });
        }

        $(".table-khung-chuong-trinh").on('click', 'table tbody tr.click-hocphan', function() {
            $(".click-hocphan").removeClass('active');
            $(this).addClass("active");
            $("#id-hocphan-clicked").val($(this).attr('data-value'));
        });

        $('#thiet-lap-moi-quan-he-hoc-phan').click(function() {

            let id_hocphan_clicked = $("#id-hocphan-clicked").val();
            let id_khung = "{{$idKhung}}";

            if (id_hocphan_clicked.trim().length) {

                window.location.href = window.location.origin + '/admincp/quan-ly/thiet-lap-moi-quan-he-hoc-phan/' + id_khung + '/' + id_hocphan_clicked;

            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });


        $('#quan-ly-nhom-hoc-phan').click(function() {
            window.location.href = $(this).data("href");
        });


        $('#quan-ly-nhom-hoc-phan-chuyen-nganh').click(function() {
            window.location.href = $(this).data("href");
        });


        check_view();

        $("#hien-thi-theo-nhom-hoc-phan").click(function() {
            check_view();
        });

        function check_view() {
            if ($("#hien-thi-theo-nhom-hoc-phan").prop('checked') == true) {

                document.getElementById("select-hoc-ky-du-kien").style.display = 'None';
                document.getElementById("text-hoc-ky-du-kien").style.display = 'None';

                let id_khung = "{{$idKhung}}";

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/load-hoc-phan-khung-chuong-trinh-theo-nhom-hoc-phan')}}",
                    method: 'GET',
                    data: {
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {
                            $('#body-table-hocphan-khungchuongtrinh').html(data);
                        }
                    }
                });

            } else {
                document.getElementById("select-hoc-ky-du-kien").style.display = 'Block';
                document.getElementById("text-hoc-ky-du-kien").style.display = 'Block';
                load_hocphan_khungchuongtrinh(0);
            }
        }


        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });

        $('.close-modal').click(function() {
            var modals = document.querySelectorAll('.ctdt-page .modal');
            modals.forEach(function(m) { m.style.display = 'none'; });
        });

        window.onclick = function(event) {
            var modals = document.querySelectorAll('.ctdt-page .modal');
            modals.forEach(function(m) {
                if (event.target == m) m.style.display = 'none';
            });
        }
        let id_khung_sao_chep = 0;
        let sao_chep_po = false;
        let sao_chep_plo = false;
        let sao_chep_hocphan = false;
        let sao_chep_decuong = false;
        $('#copy-noi-dung-tu-ctdt-khac').on('click', function() {
            document.getElementById("modal-sao-chep-noi-dung-khung-chuong-trinh").style.display = "block";
        });
        $(".table-modal-sao-chep-noi-dung-khung-chuong-trinh").on('click', 'button#tiep-tuc', function() {
            let nambatdau = "{{$nambatdau}}";
            let id_khung_hien_tai = "{{$idKhung}}";
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/check-tiep-tuc-sao-chep-cac-hang-muc-khung-chuong-trinh')}}",
                method: 'GET',
                data: {
                    id_khung_hien_tai: id_khung_hien_tai,
                    nambatdau: nambatdau,
                    id_khung_sao_chep: id_khung_sao_chep,
                    sao_chep_po: sao_chep_po,
                    sao_chep_plo: sao_chep_plo,
                    sao_chep_hocphan: sao_chep_hocphan,
                    sao_chep_decuong: sao_chep_decuong
                },
                success: function(data) {
                    if (data != null) {

                        $('#text-thay-doi').html(data);
                        document.getElementById("layout-sao-chep-1").style.display = 'None';
                        document.getElementById("layout-sao-chep-2").style.display = 'Block';
                    }
                }
            });
        });
        $(".table-modal-sao-chep-noi-dung-khung-chuong-trinh").on('click', 'button#quay-lai', function() {
            document.getElementById("layout-sao-chep-1").style.display = 'Block';
            document.getElementById("layout-sao-chep-2").style.display = 'None';
        });
        $("#chon-khung-muon-sao-chep").change(function() {
            id_khung_sao_chep = this.value;
            checktieptuc();
        });

        function checktieptuc() {
            var checked = document.querySelectorAll('input.checktieptucsaochep:checked');
            if (checked.length === 0 || id_khung_sao_chep == 0) {
                $('#tiep-tuc').attr("disabled", true);
            } else {
                $('#tiep-tuc').attr("disabled", false);
            }
        }
        checktieptuc();
        $("#sao-chep-po").change(function() {
            checktieptuc();
            if (this.checked) {
                sao_chep_po = true;
            } else {
                sao_chep_po = false;
            }
        });
        $("#sao-chep-plo").change(function() {
            checktieptuc();
            if (this.checked) {
                sao_chep_plo = true;
            } else {
                sao_chep_plo = false;
            }
        });
        $("#sao-chep-hoc-phan").change(function() {
            checktieptuc();
            if (this.checked) {
                sao_chep_hocphan = true;
            } else {
                sao_chep_hocphan = false;
            }
        });
        $("#sao-chep-de-cuong").change(function() {
            checktieptuc();
            if (this.checked) {
                sao_chep_decuong = true;
            } else {
                sao_chep_decuong = false;
            }
        });
        $("#layout-sao-chep-2").on('click', 'button#tien-hanh-sao-chep', function() {
            let nambatdau = "{{$nambatdau}}";
            let id_khung_hien_tai = "{{$idKhung}}";
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/tien-hanh-sao-chep-cac-hang-muc-khung-chuong-trinh')}}",
                method: 'GET',
                data: {
                    id_khung_hien_tai: id_khung_hien_tai,
                    nambatdau: nambatdau,
                    id_khung_sao_chep: id_khung_sao_chep,
                    sao_chep_po: sao_chep_po,
                    sao_chep_plo: sao_chep_plo,
                    sao_chep_hocphan: sao_chep_hocphan,
                    sao_chep_decuong: sao_chep_decuong
                },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> ' + data);
                        id_khung_sao_chep = 0;
                        sao_chep_po = false;
                        sao_chep_plo = false;
                        sao_chep_hocphan = false;
                        sao_chep_decuong = false;
                        $('#chon-khung-muon-sao-chep').prop('selectedIndex', 0);
                        $('#sao-chep-po').prop('checked', false);
                        $('#sao-chep-plo').prop('checked', false);
                        $('#sao-chep-hoc-phan').prop('checked', false);
                        $('#sao-chep-de-cuong').prop('checked', false);

                        document.getElementById("layout-sao-chep-1").style.display = 'Block';
                        document.getElementById("layout-sao-chep-2").style.display = 'None';
                        $('#tiep-tuc').attr("disabled", true);
                        document.getElementById("modal-sao-chep-noi-dung-khung-chuong-trinh").style.display = "None";
                        load_hocphan_khungchuongtrinh(0);
                    }
                }
            });
        });
        $('#xoa-noi-dung-ctdt').on('click', function() {
            document.getElementById('modal-confirm-xoa-noidung').style.display = 'block';
        });
        $('#confirm-xoa-noidung').on('click', function() {
            document.getElementById('modal-confirm-xoa-noidung').style.display = 'none';
            let id_khung_hien_tai = "{{$idKhung}}";
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/xoa-noi-dung-ctdt')}}",
                method: 'GET',
                data: { id_khung_hien_tai: id_khung_hien_tai },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> ' + data);
                        setTimeout(function(){ location.reload(); }, 1500);
                    }
                }
            });
        });
        $('#xoa-ctdt').on('click', function() {
            document.getElementById('modal-confirm-xoa-ctdt').style.display = 'block';
        });
        $('#confirm-xoa-ctdt').on('click', function() {
            document.getElementById('modal-confirm-xoa-ctdt').style.display = 'none';
            let id_khung_hien_tai = "{{$idKhung}}";
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/xoa-ctdt')}}",
                method: 'GET',
                data: { id_khung_hien_tai: id_khung_hien_tai },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> ' + data);
                        setTimeout(function(){ window.location.href = "{{URL::to('admincp/quan-ly/chuong-trinh-dao-tao/142')}}"; }, 1500);
                    }
                }
            });
        });




    });
</script>


@endsection
