@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<div class="chuan-dau-ra-chung mt-4">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm">
                    <h4 class="mb-0 text-dark font-weight-bold">
                        <i class="fa fa-cogs text-primary mr-2"></i>Quản lý PO
                    </h4>
                    <button class="btn btn-outline-primary font-weight-bold" id="doi-khung-chuong-trinh">
                        Khung: {{$khungchuongtrinh->tenkhungchuongtrinh}} <i class="fa fa-exchange-alt ml-1"></i>
                    </button>
                </div>

                <div id="modal-doi-khung-chuong-trinh" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="table-modal-doi-khung-chuong-trinh">
                            <h4 class="text-primary border-bottom pb-2 mb-3">Đổi khung chương trình</h4>
                            <p class="text-muted mb-2"><i class="fa fa-info-circle mr-1"></i> Chọn khung chương trình cần đổi</p>
                            <span class="badge badge-success mb-3"><i class="fa fa-check-circle"></i> Khung chương trình đang chọn</span>
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-bordered table-hover shadow-sm">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width:5%;" class="text-center">#</th>
                                            <th style="width:75%;">Khung chương trình</th>
                                            <th style="width:20%;" class="text-center">Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $stt = 1; ?>
                                        @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                                        <tr>
                                            <td class="text-center">{{$stt++}}</td>
                                            <td>
                                                <a href="<?php echo url('admincp/quan-ly/quan-ly-po/' . $value_all_khungchuongtrinh->id); ?>" class="text-decoration-none font-weight-bold">{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</a>
                                            </td>
                                            <td class="text-center">
                                                @if ($value_all_khungchuongtrinh->id == $idKhung)
                                                <i class="fa fa-check-circle text-success" title="Đang chọn"></i>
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

        <div class="row">
            <div class="col-md-12">

                <div class="card shadow mb-4 border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0 font-weight-bold">
                            <i class="fa fa-bullseye mr-2"></i>Danh sách Mục tiêu PO
                        </h5>
                        <div class="list-action">
                            <button class="btn btn-sm btn-light text-success font-weight-bold shadow-sm mr-1" id="show-them-muc-tieu-ctdt"><i class="fa fa-plus-circle mr-1"></i> Thêm PO</button>
                            <button class="btn btn-sm btn-light text-primary font-weight-bold shadow-sm mr-1" id="show-sua-muc-tieu-ctdt"><i class="fa fa-edit mr-1"></i> Sửa PO</button>
                            <button class="btn btn-sm btn-light text-danger font-weight-bold shadow-sm" id="xoa-muc-tieu-ctdt"><i class="fa fa-trash-alt mr-1"></i> Xóa PO</button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th class="align-middle" style="width: 5%">#</th>
                                        <th class="align-middle" style="width: 15%">Tên PO</th>
                                        <th class="align-middle" style="text-align: left;">Nội dung chi tiết</th>
                                    </tr>
                                </thead>

                                <tbody id="body-muc-tieu-ctdt">
                                    <!-- AJAX Content -->
                                </tbody>

                                <input type="hidden" name="" id="id-muc-tieu-ctdt">
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Modals -->
                <div id="modal-them-po" class="modal">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title"><i class="fa fa-plus-circle mr-2"></i>Thêm Mục tiêu CTĐT</h5>
                            <button type="button" class="close close-modal text-white" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body content-modal-them-plo">
                            <div class="form-group">
                                <label for="noi-dung-muc-tieu-ctdt-them" class="font-weight-bold text-secondary">Nội dung Mục tiêu (PO):</label>
                                <textarea class="form-control" name="" id="noi-dung-muc-tieu-ctdt-them" rows="4" placeholder="Nhập chi tiết Mục tiêu Chương trình đào tạo..."></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" data-value="{{$idKhung}}" id="them-muc-tieu-ctdt" class="btn btn-success px-4 font-weight-bold"><i class="fa fa-save mr-1"></i> Lưu PO Mới</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="modal-sua-po" class="modal">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title"><i class="fa fa-edit mr-2"></i>Sửa Mục tiêu CTĐT</h5>
                            <button type="button" class="close close-modal text-white" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body content-modal-them-plo">
                            <div class="form-row align-items-center mb-3">
                                <div class="col-auto">
                                    <label class="sr-only" for="stt-muc-tieu-ctdt-sua">STT</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text font-weight-bold">PO</div>
                                        </div>
                                        <input type="number" class="form-control" id="stt-muc-tieu-ctdt-sua" style="width: 80px;" min="1">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="noi-dung-muc-tieu-ctdt-sua" class="font-weight-bold text-secondary">Nội dung chi tiết:</label>
                                <textarea class="form-control" id="noi-dung-muc-tieu-ctdt-sua" rows="4"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" id="sua-muc-tieu-ctdt" class="btn btn-primary px-4 font-weight-bold"><i class="fa fa-save mr-1"></i> Cập nhật PO</button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="card shadow mb-5 border-0">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0 font-weight-bold">
                            <i class="fa fa-link mr-2"></i>Mối liên hệ giữa PO và PLO
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 table-moi-lien-he-po-plo">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th class="align-middle" style="width: 5%">#</th>
                                        <th class="align-middle" style="width: 15%">Tên PO</th>
                                        <th class="align-middle" style="text-align: left;">Liên kết PLO (Chuẩn đầu ra)</th>
                                    </tr>
                                </thead>
                                <tbody id="body-moilienhe-po-plo">
                                    <!-- AJAX Content -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {

        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });

        $('.close-modal').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
            document.getElementById("modal-them-po").style.display = "none";
            document.getElementById("modal-sua-po").style.display = "none";
        });

        window.onclick = function(event) {
            let modal1 = document.getElementById("modal-doi-khung-chuong-trinh");
            if (event.target == modal1) {
                document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
            }

            let modal2 = document.getElementById("modal-them-po");
            if (event.target == modal2) {
                document.getElementById("modal-them-po").style.display = "none";
            }

            let modal3 = document.getElementById("modal-sua-po");
            if (event.target == modal3) {
                document.getElementById("modal-sua-po").style.display = "none";
            }

        }

        $('.list-action').on('click', '#show-them-muc-tieu-ctdt', function() {
            document.getElementById("modal-them-po").style.display = "block";
        });

        load_po();

        function load_po() {

            let id_khung = "{{$idKhung}}";

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-po')}}",
                method: 'get',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#body-muc-tieu-ctdt').html(data);
                    }
                }
            });
        }

        $('.content-modal-them-plo').on('click', 'button#them-muc-tieu-ctdt', function() {

            var id_khung = this.dataset.value;
            var noidung = document.getElementById("noi-dung-muc-tieu-ctdt-them").value;

            if (noidung.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung để tiếp tục");
            } else {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/them-po')}}",
                    method: 'get',
                    data: {
                        id_khung: id_khung,
                        noidung: noidung
                    },
                    success: function(data) {
                        if (data != null) {

                            alert(data);

                            load_po();
                            document.getElementById("modal-them-po").style.display = "none";
                            document.getElementById("noi-dung-muc-tieu-ctdt-them").value = '';
                            load_moilienhe_po_plo();
                        }
                    }
                });

            }
        });

        $('#body-muc-tieu-ctdt').on('click', 'tr', function() {
            $(".click-plo").removeClass('active');
            $(this).addClass("active");
            $("#id-muc-tieu-ctdt").val($(this).attr('data-value'));
        });


        $('.list-action').on('click', '#show-sua-muc-tieu-ctdt', function() {

            let id_muctieu = $("#id-muc-tieu-ctdt").val();

            if (id_muctieu.trim().length) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/load-sua-po')}}",
                    method: 'GET',
                    data: {
                        id_muctieu: id_muctieu
                    },
                    success: function(data) {
                        if (data != null) {
                            //console.log(data);
                            document.getElementById("modal-sua-po").style.display = "block";

                            $('#stt-muc-tieu-ctdt-sua').val(data['ten_po']);
                            $('#noi-dung-muc-tieu-ctdt-sua').val(data['noidung_po']);
                            $('#sua-muc-tieu-ctdt').attr("data-value", data['id'])

                        }
                    },
                    dataType: "json"
                });

            } else {
                alert("Vui lòng chọn PO cần sửa và tiếp tục !!!");
            }
        });

        $('.content-modal-them-plo').on('click', 'button#sua-muc-tieu-ctdt', function() {

            var id_muctieu = this.dataset.value;
            var stt_muctieu = document.getElementById("stt-muc-tieu-ctdt-sua").value;
            var noidung = document.getElementById("noi-dung-muc-tieu-ctdt-sua").value;

            if (noidung.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung để tiếp tục");
            } else {
                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/sua-po')}}",
                    method: 'get',
                    data: {
                        id_muctieu: id_muctieu,
                        stt_muctieu: stt_muctieu,
                        noidung: noidung
                    },
                    success: function(data) {
                        if (data != null) {

                            alert(data);
                            load_po();

                            document.getElementById("modal-sua-po").style.display = "none";
                            $("#id-muc-tieu-ctdt").val('');

                            load_moilienhe_po_plo();
                        }
                    }
                });
            }
        });


        $('.list-action').on('click', '#xoa-muc-tieu-ctdt', function() {

            let id_muctieu = $("#id-muc-tieu-ctdt").val();

            if (id_muctieu.trim().length) {

                var answer = window.confirm("Bạn có chắc chắn muốn xóa không?");
                if (answer) {
                    $.ajax({
                        url: "{{URL::to('admincp/quan-ly/xoa-po')}}",
                        method: 'get',
                        data: {
                            id_muctieu: id_muctieu
                        },
                        success: function(data) {
                            if (data != null) {
                                alert(data);
                                load_po();
                                $("#id-muc-tieu-ctdt").val('');
                                load_moilienhe_po_plo();
                            }
                        }
                    });
                }

            } else {
                alert("Vui lòng chọn PO cần Xóa và tiếp tục !!!");
            }
        });


        load_moilienhe_po_plo();

        function load_moilienhe_po_plo() {

            let id_khung = "{{$idKhung}}";

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-moilienhe-po-plo')}}",
                method: 'get',
                data: {
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#body-moilienhe-po-plo').html(data);
                    }
                }
            });
        }



        $('#body-moilienhe-po-plo').on('click', 'tr td .line-them-moi-lien-he div span#them-moilienhe-po-plo', function() {

            let id_po = this.dataset.value;
            let id_plo_them = $(this).parent('div').children('input').val();
            let id_khung = "{{$idKhung}}";

            if (id_plo_them.trim().length) {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/them-moilienhe-po-plo')}}",
                    method: 'get',
                    data: {
                        id_po: id_po,
                        id_plo_them: id_plo_them,
                        id_khung: id_khung
                    },
                    success: function(data) {
                        if (data != null) {

                            alert(data);
                            load_po();
                            load_moilienhe_po_plo();
                        }
                    }
                });

            } else {
                alert("Vui lòng chọn PLO cần thêm mối liên hệ và tiếp tục !!!");
            }
        });


        $('#body-moilienhe-po-plo').on('change', 'tr td .line-them-moi-lien-he select#select_plo', function() {
            var id_plo_them = $(this).val();
            $(this).parent('div').children('div').children('input').val(id_plo_them);
        });

        $('#body-moilienhe-po-plo').on('click', 'tr td .line-sua-moi-lien-he span#xoa-moi-lien-he-po-plo', function() {

            let id_moilienhe = this.dataset.value;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/xoa-moilienhe-po-plo')}}",
                method: 'get',
                data: {
                    id_moilienhe: id_moilienhe
                },
                success: function(data) {
                    if (data != null) {

                        alert(data);
                        load_po();
                        load_moilienhe_po_plo();
                    }
                }
            });
        });


        $('#body-moilienhe-po-plo').on('change', 'tr td .line-sua-moi-lien-he select#select_sua_plo', function() {

            let moilienhe = $(this).val().toString().split('_');

            let id_moilienhe = moilienhe[0];
            let id_po = moilienhe[1];
            let id_plo = moilienhe[2];
            let id_khung = "{{$idKhung}}";

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/sua-moilienhe-po-plo')}}",
                method: 'get',
                data: {
                    id_moilienhe: id_moilienhe,
                    id_po: id_po,
                    id_plo: id_plo,
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        alert(data);
                        load_po();
                        load_moilienhe_po_plo();
                    }
                }
            });
        });



    });
</script>


@endsection
