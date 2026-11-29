@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
    .card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 1.25rem;
        border-top-left-radius: 10px !important;
        border-top-right-radius: 10px !important;
    }

    .card-title {
        color: #333;
        font-weight: 700;
        margin: 0;
        font-size: 1.1rem;
    }

    .card-body {
        padding: 1.5rem;
    }

    .table thead th {
        background-color: #1e3a5f;
        border-top: none;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #fff;
    }

    .click-hocphan {
        cursor: pointer;
        transition: background 0.2s;
    }

    .click-hocphan:hover {
        background-color: #f1f4f9 !important;
    }

    .click-hocphan.active {
        background-color: #e7f1ff !important;
        border-left: 4px solid #007bff;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
        padding: 1rem;
    }

    .close-modal {
        font-size: 2rem;
        font-weight: 300;
        transition: color 0.2s;
    }

    .close-modal:hover {
        color: #dc3545;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2c3e50;
        border-left: 5px solid #007bff;
        padding-left: 1rem;
    }

    .btn-action {
        position: absolute;
        right: 1.5rem;
        top: 1rem;
    }
</style>

<div class="container-fluid py-4">
    <!-- Header Card -->
    <div class="card bg-white shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-1">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Thêm KLKT</li>
                        </ol>
                    </nav>
                    <h3 class="font-weight-bold mb-1" style="color:#1e3a5f">Thiết lập Khối lượng kiến thức</h3>
                    <p class="text-muted mb-0">Tên khung chương trình: <span class="text-primary font-weight-bold">{{$khungchuongtrinh->tenkhungchuongtrinh}}</span></p>
                </div>
                <div class="col-md-4 text-right">
                    <button class="btn btn-primary px-4 shadow-sm" id="add-khoi-luong-kien-thuc">
                        <i class="fa fa-plus-circle mr-2"></i>Thêm KLKT nhóm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-12">
            <!-- Group KLKT Summary Section -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title"><i class="fa fa-list-alt mr-2 text-primary"></i>Danh mục KLKT đã thiết lập</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="table-khoi-luong-kien-thuc-cua-khung" class="table table-hover table-sm mb-0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th colspan="2" style="background:#1e3a5f;color:#fff;padding:10px 14px;font-size:12px;font-weight:600;text-align:left">Tên KLKT</th>
                                    <th style="background:#1e3a5f;color:#fff;padding:10px 14px;font-size:12px;font-weight:600;text-align:center;width:100px">TC Lý thuyết</th>
                                    <th style="background:#1e3a5f;color:#fff;padding:10px 14px;font-size:12px;font-weight:600;text-align:center;width:100px">TC Thực hành</th>
                                    <th style="background:#1e3a5f;color:#fff;padding:10px 14px;font-size:12px;font-weight:600;text-align:center;width:60px">BB</th>
                                    <th style="background:#1e3a5f;color:#fff;padding:10px 14px;font-size:12px;font-weight:600;text-align:center;width:60px">Xóa</th>
                                </tr>
                            </thead>
                            <!-- Dynamically loaded body -->
                        </table>
                    </div>
                </div>
            </div>

            <!-- Subjects by KLKT Group section -->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title"><i class="fa fa-book mr-2 text-success"></i>Học phần theo nhóm học phần</h5>
                        </div>
                        <div class="col text-right">
                            <button id="sua-khoi-luong-kien-thuc-kct" class="btn btn-outline-success btn-sm">
                                <i class="fa fa-edit mr-1"></i>Sửa KLKT
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">#</th>
                                    <th>Mã học phần</th>
                                    <th style="width:50%;">Tên học phần</th>
                                    <th>Số TC</th>
                                    <th class="pr-4">Học kỳ</th>
                                </tr>
                            </thead>
                            <tbody id="body-danh-sach-hoc-phan-khoi-luong-kien-thuc">
                                <!-- Dynamically loaded -->
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="" id="id-hp-dshp-klkt">
                </div>
            </div>

            <!-- Subjects without KLKT section -->
            <div class="card border-warning">
                <div class="card-header bg-warning-light">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title text-dark"><i class="fa fa-exclamation-triangle mr-2 text-warning"></i>Học phần chưa phân nhóm KLKT</h5>
                        </div>
                        <div class="col text-right">
                            <button id="them-khoi-luong-kien-thuc-kct" class="btn btn-warning shadow-sm btn-sm">
                                <i class="fa fa-plus mr-1"></i>Gán nhóm KLKT
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">#</th>
                                    <th>Mã học phần</th>
                                    <th style="width:50%;">Tên học phần</th>
                                    <th>Số TC</th>
                                    <th class="pr-4">Học kỳ</th>
                                </tr>
                            </thead>
                            <tbody id="body-danh-sach-hoc-phan-chua-them-khoi-kien-thuc">
                                <!-- Dynamically loaded -->
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="" id="id-hp-dshp-chua-them-klkt">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div id="modal-list-khoi-luong-kien-thuc" class="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold">Danh sách Khối lượng kiến thức</h5>
                <button type="button" class="close close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="table-list-khoi-luong-kien-thuc" class="table table-sm table-hover border">
                        <!-- Dynamically loaded -->
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-danh-sach-hoc-phan-khoi-luong-kien-thuc" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold">Thay đổi Khối lượng kiến thức</h5>
                <button type="button" class="close close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="list-dshp-klkt" class="p-2">
                    <!-- Dynamically loaded select -->
                </div>
                <div class="mt-3 text-muted small">
                    <i class="fa fa-info-circle mr-1"></i> Chọn một nhóm kiến thức từ danh sách trên để cập nhật.
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold">Gán Khối lượng kiến thức</h5>
                <button type="button" class="close close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="list-dshp-chua-them-klkt" class="p-2">
                    <!-- Dynamically loaded select -->
                </div>
                <div class="mt-3 text-muted small">
                    <i class="fa fa-info-circle mr-1"></i> Chọn một nhóm kiến thức để gán cho học phần đã chọn.
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function showToast(msg,type){
        var bg = type === 'error' ? '#dc2626' : '#1e3a5f';
        var t = $('<div style="position:fixed;top:20px;right:20px;background:'+bg+';color:#fff;padding:14px 28px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2)">' + msg + '</div>');
        $('body').append(t);
        setTimeout(function(){ t.fadeOut(500, function(){ t.remove(); }); }, 3000);
    }
    $(document).ready(function() {

        load_list_khoiluongkienthuc();

        function load_list_khoiluongkienthuc() {

            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-list-khoi-luong-kien-thuc')}}",
                method: 'GET',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#table-list-khoi-luong-kien-thuc').html(data);
                    }
                }
            });
        }

        load_khoiluongkienthuc_cuakhung();

        function load_khoiluongkienthuc_cuakhung() {

            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-khoi-luong-kien-thuc-cua-khung')}}",
                method: 'GET',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#table-khoi-luong-kien-thuc-cua-khung').html(data);
                    }
                }
            });
        }

        $('#table-list-khoi-luong-kien-thuc').on('click', 'tr td span', function() {

            let id_klkt_kct_chitiet = $(this).attr('data-value');
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/add-khoi-luong-kien-thuc-cua-khung')}}",
                method: 'GET',
                data: {
                    id_khung: id_khung,
                    id_klkt_kct_chitiet: id_klkt_kct_chitiet
                },
                success: function(data) {
                    if (data != null) {
                        load_list_khoiluongkienthuc();
                        load_khoiluongkienthuc_cuakhung();
                        load_danhsachhocphan_khoiluongkienthuc();
                        showToast('<i class="fa fa-check-circle mr-1"></i> Thêm thành công KLKT khung CT');
                        document.getElementById("modal-list-khoi-luong-kien-thuc").style.display = "none";
                    }
                }
            });

        });

        $('#table-khoi-luong-kien-thuc-cua-khung').on('click', '.delete-klkt', function() {

            let answer = window.confirm("Bạn có chắc chắn muốn xóa không?");

            if (answer) {
                let id_klkt_kct_chitiet = $(this).attr('data-value');
                let id_khung = <?php echo $khungchuongtrinh->id; ?>;

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/delete-khoi-luong-kien-thuc-cua-khung')}}",
                    method: 'GET',
                    data: {
                        id_khung: id_khung,
                        id_klkt_kct_chitiet: id_klkt_kct_chitiet
                    },
                    success: function(data) {
                        if (data != null) {
                            load_list_khoiluongkienthuc();
                            load_khoiluongkienthuc_cuakhung();
                            load_danhsachhocphan_khoiluongkienthuc();
                            showToast('<i class="fa fa-check-circle mr-1"></i> Xóa thành công KLKT khung CT');
                        }
                    }
                });
            }

        });

        $('#add-khoi-luong-kien-thuc').click(function() {
            document.getElementById("modal-list-khoi-luong-kien-thuc").style.display = "block";
        });

        $('.close-modal').click(function() {
            document.getElementById("modal-list-khoi-luong-kien-thuc").style.display = "none";
            document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-kien-thuc").style.display = "none";
            document.getElementById("modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc").style.display = "none";
        });

        window.onclick = function(event) {
            let modal = document.getElementById("modal-list-khoi-luong-kien-thuc");
            if (event.target == modal) {
                document.getElementById("modal-list-khoi-luong-kien-thuc").style.display = "none";
            }

            let modal2 = document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-kien-thuc");
            if (event.target == modal2) {
                document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-kien-thuc").style.display = "none";
            }

            let modal3 = document.getElementById("modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc");
            if (event.target == modal3) {
                document.getElementById("modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc").style.display = "none";
            }
        }

        load_danhsachhocphan_khoiluongkienthuc();

        function load_danhsachhocphan_khoiluongkienthuc() {
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-danh-sach-hoc-phan-khoi-luong-kien-thuc')}}",
                method: 'GET',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#body-danh-sach-hoc-phan-khoi-luong-kien-thuc').html(data);
                    }
                }
            });
        }

        $(".danh-sach-hoc-phan-khoi-luong-kien-thuc").on('click', 'table tbody tr.click-hocphan', function() {
            $(".click-hocphan").removeClass('active');
            $(this).addClass("active");
            $("#id-hp-dshp-klkt").val($(this).attr('data-value'));
        });

        $('#sua-khoi-luong-kien-thuc-kct').click(function() {

            let id_hocphan_clicked = $("#id-hp-dshp-klkt").val();
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            if (id_hocphan_clicked.trim().length) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/khoi-luong-kien-thuc-hoc-phan')}}",
                    method: 'GET',
                    data: {
                        id_hocphan_clicked: id_hocphan_clicked,
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {
                            $('#list-dshp-klkt').html(data);
                            document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-kien-thuc").style.display = "block";
                            $("#list-dshp-klkt select").attr("size", $("#list-dshp-klkt select option").length);
                        }
                    }
                });

            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }
        });

        $('#list-dshp-klkt').on('click', 'select option', function() {

            let id_klkt_sua = $(this).val();
            let id_hocphan = $(this).parent('select').attr('data-value');
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            if (id_klkt_sua) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/sua-khoi-luong-kien-thuc-hoc-phan')}}",
                    method: 'GET',
                    data: {
                        id_klkt_sua: id_klkt_sua,
                        id_hocphan: id_hocphan,
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {
                            showToast('<i class="fa fa-check-circle mr-1"></i> Sửa KLKT học phần thành công');
                            document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-kien-thuc").style.display = "none";
                            load_danhsachhocphan_khoiluongkienthuc();
                        }
                    }
                });
            }

        });

        load_danhsachhocphan_chuathem_khoiluongkienthuc();

        function load_danhsachhocphan_chuathem_khoiluongkienthuc() {
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-danh-sach-hoc-phan-chua-them-khoi-luong-kien-thuc')}}",
                method: 'GET',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#body-danh-sach-hoc-phan-chua-them-khoi-kien-thuc').html(data);
                    }
                }
            });
        }

        $(".danh-sach-hoc-phan-chua-them-khoi-kien-thuc").on('click', 'table tbody tr.click-hocphan', function() {
            $(".click-hocphan").removeClass('active');
            $(this).addClass("active");
            $("#id-hp-dshp-chua-them-klkt").val($(this).attr('data-value'));
        });

        $('#them-khoi-luong-kien-thuc-kct').click(function() {

            let id_hocphan = $("#id-hp-dshp-chua-them-klkt").val();
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            if (id_hocphan.trim().length) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/load-them-khoi-luong-kien-thuc-hoc-phan')}}",
                    method: 'GET',
                    data: {
                        id_hocphan: id_hocphan,
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {
                            $('#list-dshp-chua-them-klkt').html(data);
                            document.getElementById("modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc").style.display = "block";
                            $("#list-dshp-chua-them-klkt select").attr("size", $("#list-dshp-chua-them-klkt select option").length);
                        }
                    }
                });

            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }
        });

        $('#list-dshp-chua-them-klkt').on('click', 'select option', function() {

            let id_klkt_them = $(this).val();
            let id_hocphan = $(this).parent('select').attr('data-value');
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;

            if (id_klkt_them) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/them-khoi-luong-kien-thuc-hoc-phan')}}",
                    method: 'GET',
                    data: {
                        id_klkt_them: id_klkt_them,
                        id_hocphan: id_hocphan,
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {
                            showToast('<i class="fa fa-check-circle mr-1"></i> Thêm KLKT học phần thành công');
                            document.getElementById("modal-danh-sach-hoc-phan-chua-them-khoi-kien-thuc").style.display = "none";
                            load_danhsachhocphan_khoiluongkienthuc();
                            load_danhsachhocphan_chuathem_khoiluongkienthuc();
                        }
                    }
                });
            }

        });
        $('#table-khoi-luong-kien-thuc-cua-khung').on('change', 'input.tinchi_lt', function() {
            let val2 = $(this).val();
            let id_klkt = $(this).data("value");
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/cap-nhat-khoi-luong-kien-thuc-cua-khung')}}",
                method: 'GET',
                data: { id_khung: id_khung, id_klkt: id_klkt, field: 'sotinchi_lt', value: val2 },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> Đã cập nhật TC lý thuyết');
                    }
                }
            });
        });

        $('#table-khoi-luong-kien-thuc-cua-khung').on('change', 'input.tinchi_th', function() {
            let val2 = $(this).val();
            let id_klkt = $(this).data("value");
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/cap-nhat-khoi-luong-kien-thuc-cua-khung')}}",
                method: 'GET',
                data: { id_khung: id_khung, id_klkt: id_klkt, field: 'sotinchi_th', value: val2 },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> Đã cập nhật TC thực hành');
                    }
                }
            });
        });

        $('#table-khoi-luong-kien-thuc-cua-khung').on('change', 'input.batbuoc', function() {
            let val2 = $(this).is(':checked') ? 1 : 0;
            let id_klkt = $(this).data("value");
            let id_khung = <?php echo $khungchuongtrinh->id; ?>;
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/cap-nhat-khoi-luong-kien-thuc-cua-khung')}}",
                method: 'GET',
                data: { id_khung: id_khung, id_klkt: id_klkt, field: 'batbuoc', value: val2 },
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> Đã cập nhật bắt buộc');
                    }
                }
            });
        });

    });
</script>

@endsection