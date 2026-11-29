@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
@php $tam = DB::select("SELECT * FROM table_khungchuongtrinh_khoiluongkienthuc_chuyennganh WHERE idkhung = ?", [$khungchuongtrinh->id ?? 0]); $tam = $tam ?: []; @endphp
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
    .klkt-cn-page { padding: 20px 0; }
    .klkt-cn-page .page-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .klkt-cn-page .gradient-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .klkt-cn-page .gradient-header h2 {
        font-size: 20px; font-weight: 700; margin: 0;
        display: flex; align-items: center; gap: 10px;
    }
    .klkt-cn-page .gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .klkt-cn-page .section-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .klkt-cn-page .section-header h5 {
        margin: 0; font-weight: 700; font-size: 15px; color: #1e293b;
    }
    .klkt-cn-page .section-body { padding: 0; }
    .klkt-cn-page .tbl { width: 100%; border-collapse: collapse; margin: 0; }
    .klkt-cn-page .tbl thead th {
        background: #1e3a5f; color: #fff; font-weight: 600;
        padding: 12px 14px; font-size: 13px; border: 1px solid #15304f;
        text-align: center; vertical-align: middle;
    }
    .klkt-cn-page .tbl tbody td {
        padding: 10px 14px; font-size: 13px; border: 1px solid #e2e8f0;
        vertical-align: middle; color: #1e293b;
    }
    .klkt-cn-page .tbl tbody tr:hover { background: #f1f5f9; }
    .klkt-cn-page .tbl tbody tr.active { background: #dbeafe; }
    .klkt-cn-page .tbl tbody tr.click-hocphan { cursor: pointer; }
    .klkt-cn-page .group-row td {
        background: #e0edff !important; font-weight: 700; color: #1e3a5f;
        font-size: 13px; padding: 10px 20px !important;
    }
    .klkt-cn-page .group-row td i { margin-right: 8px; }
    .klkt-cn-page .unsorted-row td {
        background: #fef3c7 !important; font-weight: 700; color: #92400e;
        font-size: 13px; padding: 10px 20px !important;
    }
    /* Modal overrides */
    .klkt-cn-page .modal .modal-content { width: 60% !important; border-radius: 12px; }
    .klkt-cn-page .modal .modal-content .modal-inner { padding: 24px; }
    .klkt-cn-page .modal .modal-content .modal-inner h4 { color: #1e3a5f; font-size: 18px; font-weight: 700; margin-bottom: 16px; }
</style>

<div class="them-khoi-luong-kien-thuc-khung-chuong-trinh klkt-cn-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12 nopadding">

                {{-- Header --}}
                <div class="page-card">
                    <div class="gradient-header">
                        <div>
                            <h2><i class="fa fa-graduation-cap"></i> Khối lượng kiến thức chuyên ngành</h2>
                            <div class="subtitle">{{ $khungchuongtrinh->tenkhungchuongtrinh }}</div>
                        </div>
                        <a href="{{ url('admincp/quan-ly/chuong-trinh-dao-tao/'.$khungchuongtrinh->id) }}" class="btn btn-sm btn-light" style="font-weight:600;">
                            <i class="fa fa-arrow-left mr-1"></i> Quay lại CTĐT
                        </a>
                    </div>
                </div>

                {{-- Khối kiến thức đã thêm --}}
                <div class="page-card">
                    <div class="section-header">
                        <h5><i class="fa fa-cubes mr-2 text-primary"></i>Khối chuyên ngành đã thiết lập</h5>
                        <button class="btn btn-sm btn-success" id="add-khoi-luong-kien-thuc">
                            <i class="fa fa-plus-circle mr-1"></i> Thêm khối kiến thức chuyên ngành
                        </button>
                    </div>
                    <div class="section-body">
                        <table id="table-khoi-luong-kien-thuc-cua-khung" class="tbl">
                            {{-- AJAX content --}}
                        </table>
                    </div>
                </div>

                {{-- Modal thêm khối kiến thức --}}
                <div id="modal-list-khoi-luong-chuyen-nganh" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="modal-inner">
                            <h4><i class="fa fa-plus-circle mr-2"></i>Quản lý khối kiến thức chuyên ngành</h4>
                            <div class="row">
                                <div class="col-md-6" style="border-right:1px solid #e2e8f0">
                                    <h6 style="font-weight:700;color:#1e3a5f;font-size:14px;margin-bottom:12px;border-left:3px solid #2563eb;padding-left:10px">Thêm mới</h6>
                                    <form action="/admincp/quan-ly/them-khoi-luong-kien-thuc-chuyen-nganh" method="post">
                                        {{ csrf_field() }}
                                        <div class="form-group">
                                            <label class="font-weight-bold" style="font-size:13px;color:#475569">Tên khối kiến thức chuyên ngành</label>
                                            <input type="text" name="ten" class="form-control" placeholder="Nhập tên..." required style="border-radius:8px" />
                                        </div>
                                        <input type="hidden" name="idkhung" value="<?php echo $khungchuongtrinh->id;?>" />
                                        <button type="submit" class="btn btn-success btn-sm" name="submit" style="border-radius:20px;padding:6px 20px;font-weight:600"><i class="fa fa-check mr-1"></i> Thêm</button>
                                    </form>
                                </div>
                                <div class="col-md-6">
                                    <h6 style="font-weight:700;color:#1e3a5f;font-size:14px;margin-bottom:12px;border-left:3px solid #10b981;padding-left:10px">Đang có ({{count($tam)}} mục)</h6>
                                    @if(count($tam) > 0)
                                    <div style="max-height:250px;overflow-y:auto">
                                        @foreach($tam as $idx => $cnItem)
                                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:{{$idx%2==0?'#f8fafc':'#fff'}};border-radius:6px;margin-bottom:4px;font-size:13px">
                                            <span style="color:#1e293b;font-weight:500"><i class="fa fa-bookmark mr-2" style="color:#2563eb"></i>{{$cnItem->tendinhhuongchuyennganh}}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-muted" style="font-size:13px">Chưa có khối kiến thức nào</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Danh sách HP theo chuyên ngành --}}
                <div class="page-card">
                    <div class="section-header">
                        <h5><i class="fa fa-list-alt mr-2 text-info"></i>Danh sách học phần theo khối chuyên ngành</h5>
                        <button class="btn btn-sm btn-primary" id="sua-khoi-luong-kien-thuc-kct">
                            <i class="fa fa-edit mr-1"></i> Sửa định hướng chuyên ngành
                        </button>
                    </div>
                    <div class="section-body" style="overflow:auto; max-height:700px;">
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th style="width:5%">#</th>
                                    <th style="width:12%; text-align:left;">Mã HP</th>
                                    <th style="width:45%; text-align:left;">Tên học phần</th>
                                    <th style="width:8%">Số TC</th>
                                    <th style="width:8%">Học kỳ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tam = DB::select("SELECT * FROM table_khungchuongtrinh_khoiluongkienthuc_chuyennganh WHERE idkhung = ?", [$khungchuongtrinh->id]);
                                $sttHP = 1;
                                foreach ($tam as $t){
                                ?>
                                <tr class="group-row"><td></td><td colspan="4" style="text-align:left;"><i class="fa fa-bookmark"></i> ĐỊNH HƯỚNG <?php echo $t->tendinhhuongchuyennganh;?></td></tr>
                                <?php
                                $tam3 = DB::select("SELECT b.id as aid, a.*, b.* FROM table_khungchuongtrinh_hocphan AS a, table_hocphan AS b WHERE a.id_hocphan = b.id AND a.id_khung = ? AND a.khoikienthuc = 6 AND ( a.khoikienthuc_chuyennganh =? OR a.khoikienthuc_chuyennganh LIKE '%_".$t->id."_%')", [$khungchuongtrinh->id, $t->id]);
                                foreach ($tam3 as $t){
                                ?>
                                <tr class="click-hocphan" data-value="<?php echo $t->aid;?>">
                                    <td class="text-center"><?php echo $sttHP++;?></td>
                                    <td style="text-align:left;"><?php echo $t->mahocphan;?></td>
                                    <td style="text-align:left;"><?php echo $t->tenhocphan;?></td>
                                    <td class="text-center"><?php echo $t->soTC;?></td>
                                    <td class="text-center"><?php echo $t->hocky;?></td>
                                </tr>
                                <?php
                                }
                                }
                                ?>
                                <tr class="unsorted-row"><td></td><td colspan="4" style="text-align:left;"><i class="fa fa-exclamation-triangle"></i> HỌC PHẦN CHƯA SẮP XẾP VÀO CHUYÊN NGÀNH CỤ THỂ</td></tr>
                                <?php
                                $tam2 = DB::select("SELECT b.id as aid, a.*, b.* FROM table_khungchuongtrinh_hocphan AS a, table_hocphan AS b WHERE a.id_hocphan = b.id AND a.id_khung = ? AND a.khoikienthuc = 6 AND (a.khoikienthuc_chuyennganh is null OR a.khoikienthuc_chuyennganh like '')", [$khungchuongtrinh->id]);
                                foreach ($tam2 as $t){
                                ?>
                                <tr class="click-hocphan" data-value="<?php echo $t->aid;?>">
                                    <td class="text-center"><?php echo $sttHP++;?></td>
                                    <td style="text-align:left;"><?php echo $t->mahocphan;?></td>
                                    <td style="text-align:left;"><?php echo $t->tenhocphan;?></td>
                                    <td class="text-center"><?php echo $t->soTC;?></td>
                                    <td class="text-center"><?php echo $t->hocky;?></td>
                                </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="" id="id-hp-dshp-klkt">
                </div>

                {{-- Modal sửa định hướng --}}
                <div id="modal-danh-sach-hoc-phan-khoi-luong-chuyen-nganh" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="modal-inner modal-dshp-klkt">
                            <h4><i class="fa fa-edit mr-2"></i>Sửa định hướng chuyên ngành</h4>
                            <div id="list-dshp-klkt"></div>
                        </div>
                    </div>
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

        load_khoiluongkienthuc_cuakhung();

        function load_khoiluongkienthuc_cuakhung() {
            let id_khung = {{$khungchuongtrinh->id}};
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-khoi-luong-kien-thuc-chuyen-nganh-cua-khung')}}",
                method: 'GET',
                data: {id_khung: id_khung},
                success: function(data) {
                    if (data != null) {
                        $('#table-khoi-luong-kien-thuc-cua-khung').html(data);
                    }
                }
            });
        }

        // Delete khối kiến thức
        $('#table-khoi-luong-kien-thuc-cua-khung').on('click', 'tr td span', function() {
            let answer = window.confirm("Bạn có chắc chắn muốn xóa không?");
            let id_klkt_kct_chitiet = $(this).attr('data-value');
            let id_khung = {{$khungchuongtrinh->id}};
            if (answer) {
                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/delete-khoi-luong-kien-thuc-chuyen-nganh')}}",
                    method: 'GET',
                    data: {id_khung: id_khung, id_klkt_kct_chitiet: id_klkt_kct_chitiet},
                    success: function(data) {
                        if (data != null) {
                            showToast('<i class="fa fa-check-circle mr-1"></i> Xóa thành công');
                            location.reload();
                        }
                    }
                });
            }
        });

        // Open modal thêm
        $('#add-khoi-luong-kien-thuc').click(function() {
            document.getElementById("modal-list-khoi-luong-chuyen-nganh").style.display = "block";
        });

        // Close modals
        $('.close-modal').click(function() {
            var modals = document.querySelectorAll('.klkt-cn-page .modal');
            modals.forEach(function(m) { m.style.display = "none"; });
        });

        window.onclick = function(event) {
            var modals = document.querySelectorAll('.klkt-cn-page .modal');
            modals.forEach(function(m) {
                if (event.target == m) m.style.display = "none";
            });
        }

        // Click HP row
        $(".klkt-cn-page").on('click', 'table tbody tr.click-hocphan', function() {
            $(".click-hocphan").removeClass('active');
            $(this).addClass("active");
            $("#id-hp-dshp-klkt").val($(this).attr('data-value'));
        });

        // Sửa định hướng chuyên ngành
        $('#sua-khoi-luong-kien-thuc-kct').click(function() {
            let id_hocphan_clicked = $("#id-hp-dshp-klkt").val();
            let id_khung = {{$khungchuongtrinh->id}};
            if (id_hocphan_clicked && id_hocphan_clicked.trim().length) {
                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/khoi-luong-kien-thuc-chuyen-nganh')}}",
                    method: 'GET',
                    data: {id_hocphan_clicked: id_hocphan_clicked, id_khung: id_khung},
                    success: function(data) {
                        if (data != null) {
                            $('#list-dshp-klkt').html(data);
                            document.getElementById("modal-danh-sach-hoc-phan-khoi-luong-chuyen-nganh").style.display = "block";
                        }
                    }
                });
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }
        });

        // Cập nhật
        $('#list-dshp-klkt').on('click', '.capnhat', function() {
            var id_klkt_sua = "";
            var selected = $("#list-dshp-klkt .cn-option:checked").map((_, e) => e.value).get();
            if (selected.length == 1) id_klkt_sua = selected[0];
            else if (selected.length > 1) {
                for (var s of selected) {
                    id_klkt_sua += "_" + s;
                }
                id_klkt_sua = id_klkt_sua + "_";
            }
            let id_hocphan = $(this).attr('data-value');
            let id_khung = {{$khungchuongtrinh->id}};
            if (id_klkt_sua) {
                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/sua-khoi-luong-kien-thuc-chuyen-nganh')}}",
                    method: 'GET',
                    data: {id_klkt_sua: id_klkt_sua, id_hocphan: id_hocphan, id_khung: id_khung},
                    success: function(data) {
                        if (data != null) {
                            showToast('<i class="fa fa-check-circle mr-1"></i> Sửa chuyên ngành thành công');
                            location.reload();
                        }
                    }
                });
            }
        });

    });
</script>

@endsection
