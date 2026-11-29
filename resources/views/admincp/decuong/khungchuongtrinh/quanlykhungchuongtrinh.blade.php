@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
{{-- chuongtrinhdaotao.css removed: this page has its own self-contained styles --}}

<style>
    .qlkct-page {
        padding: 30px 15px;
        color: #212529;
        font-size: 1.15rem;
    }

    /* Page Header */
    .qlkct-page .page-header {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px 35px;
        color: #1a1a1a;
        margin-bottom: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 5px solid #0056b3;
    }

    .qlkct-page .page-header h4 { margin: 0; font-size: 1.8rem; font-weight: 700; color: #0056b3; }
    .qlkct-page .page-header .subtitle { font-size: 1.25rem; margin-top: 8px; font-weight: 500; color: #495057; }
    
    .qlkct-page .btn-switch {
        background: #0056b3;
        border: 2px solid #0056b3;
        color: #fff;
        padding: 10px 25px;
        border-radius: 8px;
        font-size: 1.15rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .qlkct-page .btn-switch:hover {
        background: #004085;
    }

    /* Meta Info Card */
    .qlkct-page .info-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        padding: 25px 30px;
        margin-bottom: 25px;
    }
    .qlkct-page .info-label {
        font-size: 1.05rem;
        color: #6c757d;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .qlkct-page .info-value {
        font-size: 1.35rem;
        color: #212529;
        font-weight: 700;
        line-height: 1.5;
    }

    /* Independent Stat Cards */
    .qlkct-page .stat-cards-wrapper {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }
    .qlkct-page .stat-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
    }
    .qlkct-page .stat-icon {
        width: 55px; height: 55px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin-right: 20px;
    }
    .qlkct-page .stat-card.c-blue .stat-icon { background: #e6f2ff; color: #0056b3; }
    .qlkct-page .stat-card.c-pink .stat-icon { background: #fdf2f8; color: #d63384; }
    .qlkct-page .stat-card.c-orange .stat-icon { background: #fff8e6; color: #fd7e14; }
    .qlkct-page .stat-card.c-green .stat-icon { background: #e8f5e9; color: #28a745; }

    .qlkct-page .stat-details .stat-num { font-size: 2rem; font-weight: 800; color: #212529; line-height: 1; margin-bottom: 6px; }
    .qlkct-page .stat-details .stat-label { font-size: 1.1rem; color: #6c757d; font-weight: 600; }

    /* Modern Table */
    .qlkct-page .table-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        overflow: hidden;
        margin-bottom: 30px;
    }
    .qlkct-page .table-card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 20px 30px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .qlkct-page .table-card-header h5 { margin: 0; font-weight: 700; color: #212529; font-size: 1.45rem; }
    
    .qlkct-page .table-kct { width: 100%; border-collapse: collapse; }
    .qlkct-page .table-kct thead th {
        background: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 16px 15px;
        border: 1px solid #004085;
        vertical-align: middle;
    }
    .qlkct-page .table-kct tbody td {
        padding: 14px 15px;
        font-size: 1.15rem;
        vertical-align: middle;
        border: 1px solid #dee2e6;
        color: #212529;
    }
    .qlkct-page .table-kct tbody tr:not(.hk-separator):hover {
        background: #f1f8ff;
    }
    
    /* Semester Ribbon */
    .qlkct-page .table-kct .hk-separator td {
        background: #e9ecef;
        font-weight: 800;
        color: #0056b3;
        font-size: 1.25rem;
        padding: 14px 20px;
        border: 1px solid #dee2e6;
    }

    /* Elements */
    .qlkct-page .ma-hocphan {
        background: #e9ecef;
        color: #212529;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 4px;
        border: 1px solid #ced4da;
        display: inline-block;
        font-size: 1.1rem;
    }
    .qlkct-page .ten-hocphan { font-weight: 600; color: #212529; display:block; padding-top:4px; }
    
    /* Action Buttons (Solid buttons for visibility) */
    .qlkct-page .td-chucnang { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
    .qlkct-page .td-chucnang .btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 1.05rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    /* Mix styles for Modals to fit Bootstrap native if possible */
    .qlkct-page .modal { background: rgba(0, 0, 0, 0.6); }
    .qlkct-page .modal .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    }
    .qlkct-page .modal-close {
        position: absolute; right: 20px; top: 20px;
        background: #e9ecef; color: #495057;
        width: 35px; height: 35px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 1.2rem;
    }
    .qlkct-page .modal-close:hover { background: #ced4da; color: #000; }
    
    .hp-tag { font-family: monospace; font-size: 1rem; font-weight: 700; padding: 4px 8px; border-radius: 4px; border: 1px solid #ced4da; display: inline-block; margin-bottom: 4px;}
</style>

<div class="qlkct-page">
    <div class="container-fluid px-0">
        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h4><i class="fa fa-sitemap mr-3"></i>Quản lý Đề cương chi tiết</h4>
                <div class="subtitle">{{$khungchuongtrinh->tenkhungchuongtrinh}}</div>
            </div>
            <button class="btn-switch" id="doi-khung-chuong-trinh">
                <i class="fa fa-exchange-alt mr-2"></i> Đổi khung
            </button>
        </div>

        {{-- Toolbar --}}
        <div class="info-card" style="padding: 14px 25px;">
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <a href="{{url('admincp/quan-ly/chuong-trinh-dao-tao/'.$idKhung)}}" class="btn btn-sm btn-primary" style="font-weight:600;">
                    <i class="fa fa-th-large mr-1"></i> Quản lý CTĐT
                </a>
                <a href="{{url('admincp/quan-ly/sua-khung-chuong-trinh/'.$idKhung)}}" class="btn btn-sm btn-info" style="font-weight:600;">
                    <i class="fa fa-edit mr-1"></i> Sửa CTĐT
                </a>
                <span style="width:1px; height:24px; background:#dee2e6; margin:0 4px;"></span>
                <a href="{{url('admincp/quan-ly/quan-ly-plo/'.$idKhung)}}" class="btn btn-sm btn-secondary" style="font-weight:600;">
                    <i class="fa fa-check-square mr-1"></i> CĐR (PLO/PO)
                </a>
                <a href="{{url('admincp/quan-ly/danh-sach-khung-chuong-trinh-hoc-phan/'.$idKhung)}}" class="btn btn-sm btn-secondary" style="font-weight:600;">
                    <i class="fa fa-list-ol mr-1"></i> Thứ tự HP
                </a>
                <span style="width:1px; height:24px; background:#dee2e6; margin:0 4px;"></span>
                <a href="{{url('admincp/quan-ly/them-khung-chuong-trinh')}}" class="btn btn-sm btn-success" style="font-weight:600;">
                    <i class="fa fa-plus-circle mr-1"></i> Tạo CTĐT mới
                </a>
            </div>
        </div>

        {{-- Switch Khung Modal --}}
        <div id="modal-doi-khung-chuong-trinh" class="modal" style="display:none; position:fixed; z-index:9999; top:0; left:0; width:100%; height:100%;">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px; margin: 50px auto;">
                <div class="modal-content">
                    <div class="modal-close close-modal"><i class="fa fa-times"></i></div>
                    <div style="padding: 30px;">
                        <h4 class="font-weight-bold" style="color:#0056b3; font-size:1.4rem; margin-bottom: 25px;">
                            <i class="fa fa-exchange-alt mr-2"></i>Đổi khung chương trình
                        </h4>
                        <div class="table-responsive" style="max-height: 450px; border:1px solid #dee2e6;">
                            <table class="table table-bordered table-hover mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th style="width:10%;" class="text-center font-weight-bold">#</th>
                                        <th class="font-weight-bold">Khung chương trình</th>
                                        <th style="width:20%;" class="text-center font-weight-bold">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $stt = 1; ?>
                                    @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                                    @if ($value_all_khungchuongtrinh->hasChild == 0)
                                    <tr>
                                        <td class="text-center align-middle font-weight-bold">{{$stt++}}</td>
                                        <td class="align-middle">
                                            <a href="<?php echo url('admincp/quan-ly/khung-chuong-trinh/' . $value_all_khungchuongtrinh->id); ?>" 
                                               style="color: #212529; font-weight:600; text-decoration:none; display:block; padding:5px 0; font-size:1.1rem;">
                                                {{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}
                                            </a>
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($value_all_khungchuongtrinh->id == $idKhung)
                                            <span class="badge badge-success" style="padding:8px 12px; font-size: 0.95rem;">
                                                <i class="fa fa-check mr-1"></i> Đang mở
                                            </span>
                                            @else
                                            <a href="<?php echo url('admincp/quan-ly/khung-chuong-trinh/' . $value_all_khungchuongtrinh->id); ?>"
                                               class="btn btn-sm btn-outline-primary" style="font-weight:600; padding:6px 12px;">Chọn</a>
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
        </div>

        {{-- Info Card --}}
        <div class="info-card">
            <div class="row align-items-center">
                <div class="col-md-7 border-right">
                    <div class="info-label">Tên chương trình</div>
                    <div class="info-value" style="font-size: 1.4rem;">{{$khungchuongtrinh->tenkhungchuongtrinh}}</div>
                    <div class="mt-3">
                        <span class="badge badge-primary mr-2" style="padding:8px 12px; font-size:0.95rem;">
                            <i class="fa fa-graduation-cap mr-1"></i> Chính quy
                        </span>
                        <span class="badge badge-info" style="padding:8px 12px; font-size:0.95rem;">
                            <i class="fa fa-check-square mr-1"></i> Tín chỉ
                        </span>
                    </div>
                </div>
                <div class="col-md-5 pl-md-4">
                    <div class="info-label">Ngành đào tạo</div>
                    <div class="info-value mb-3">{{$khungchuongtrinh->tennganh}}</div>
                    <div class="info-label">Mục tiêu</div>
                    <div class="info-value" style="font-weight: 500; font-size: 1.05rem;">
                        {{$khungchuongtrinh->muctieu ?? 'Đang cập nhật mục tiêu đào tạo cho chương trình này.'}}
                    </div>
                </div>
            </div>
        </div>

        {{-- Independent Stat Cards --}}
        <div class="stat-cards-wrapper">
            <div class="stat-card c-blue">
                <div class="stat-icon"><i class="fa fa-cubes"></i></div>
                <div class="stat-details">
                    <div class="stat-num">{{$khungchuongtrinh->soTCTCbatbuoc ?? 0}}</div>
                    <div class="stat-label">Tổng số TC</div>
                </div>
            </div>
            
            <div class="stat-card c-pink">
                <div class="stat-icon"><i class="fa fa-lock"></i></div>
                <div class="stat-details">
                    <div class="stat-num">{{$khungchuongtrinh->batbuoc ?? 0}}</div>
                    <div class="stat-label">TC Bắt buộc</div>
                </div>
            </div>

            <div class="stat-card c-orange">
                <div class="stat-icon"><i class="fa fa-hand-pointer-o"></i></div>
                <div class="stat-details">
                    <div class="stat-num">{{$khungchuongtrinh->tuchoncosonganh ?? 0}}</div>
                    <div class="stat-label">TC Tự chọn</div>
                </div>
            </div>

            <div class="stat-card c-green">
                <div class="stat-icon"><i class="fa fa-check-circle"></i></div>
                <div class="stat-details">
                    <div class="stat-num text-success" style="font-size: 1.4rem;">Kích hoạt</div>
                    <div class="stat-label">Trạng thái</div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-card-header">
                <h5><i class="fa fa-list-alt mr-2 text-primary"></i>Danh sách học phần</h5>
                <span class="badge badge-secondary" style="padding:10px 15px; font-size:1.05rem;">
                    Tổng: {{count($all_kct_hocphan)}} học phần
                </span>
            </div>
            <div class="table-responsive" style="overflow-x: auto;">
                <table class="table-kct table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 5%">STT</th>
                            <th style="width: 12%">Mã HP</th>
                            <th style="width: 20%">Tên Học phần</th>
                            <th class="text-center" style="width: 5%">HK</th>
                            <th style="width: 20%">HP Liên Quan <div style="font-size:0.85rem; font-weight:normal; margin-top:4px;">(a) tiên quyết - (b) trước - (c) song hành</div></th>
                            <th class="text-center" style="width: 8%">Tự chọn</th>
                            <th class="text-center" style="width: 10%">Khóa học</th>
                            <th class="text-center" style="width: 20%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stt_kct = 1;
                        $currentKy = null;
                        ?>
                        @foreach($all_kct_hocphan as $value_all_kct_hocphan)
                        @if($currentKy !== $value_all_kct_hocphan->hocky)
                        <tr class="hk-separator">
                            <td colspan="8"><i class="fa fa-bookmark mr-2"></i> Học kỳ {{$value_all_kct_hocphan->hocky}}</td>
                        </tr>
                        <?php $currentKy = $value_all_kct_hocphan->hocky; ?>
                        @endif
                        <tr>
                            <td class="text-center font-weight-bold">{{$stt_kct++}}</td>
                            <td>
                                @if(!empty($value_all_kct_hocphan->mahocphan))
                                <span class="ma-hocphan">{{$value_all_kct_hocphan->mahocphan}}</span>
                                @else
                                <span class="text-muted">Chưa có mã</span>
                                @endif
                            </td>
                            <td>
                                <span class="ten-hocphan">{{$value_all_kct_hocphan->tenhocphan}}</span>
                            </td>
                            <td class="text-center font-weight-bold" style="font-size: 1.15rem;">{{$value_all_kct_hocphan->hocky}}</td>
                            <td id="dshplq-{{$value_all_kct_hocphan->id_hocphan}}">
                                <script type="text/javascript">
                                    var dataenc = <?php echo json_encode(html_entity_decode($value_all_kct_hocphan->ds_hocphan_lienquan, ENT_QUOTES, "utf-8")); ?>;
                                    dataenc = dataenc.replace(/style="color:#3e64ff;"/g, 'class="hp-tag" style="background:#e6f2ff; color:#0056b3;"');
                                    dataenc = dataenc.replace(/style="color:#ffc000;"/g, 'class="hp-tag" style="background:#fff3cd; color:#856404;"');
                                    dataenc = dataenc.replace(/style="color:red;"/g, 'class="hp-tag" style="background:#f8d7da; color:#721c24;"');
                                    $('#dshplq-{{$value_all_kct_hocphan->id_hocphan}}').html(dataenc);
                                </script>
                            </td>
                            @if($value_all_kct_hocphan->tuchon == 1)
                            <td class="text-center"><i class="fa fa-check-circle text-success" style="font-size:1.4rem;"></i></td>
                            @else
                            <td class="text-center text-muted font-weight-bold" style="font-size:1.2rem;">—</td>
                            @endif
                            <td class="text-center">
                                <span class="badge badge-light border" style="padding:6px 10px; font-size:0.95rem;">
                                    {{$value_all_kct_hocphan->nambatdau.' - '.$value_all_kct_hocphan->namketthuc}}
                                </span>
                            </td>

                            <td class="text-center td-chucnang">
                                <a href="{{url('admincp/quan-ly/sua-hoc-phan-khung-chuong-trinh/'.$value_all_kct_hocphan->id_hocphan.'/'.$idKhung)}}" class="btn btn-warning" title="Sửa học phần trong khung CT">
                                    <i class="fa fa-cog"></i> Sửa HP
                                </a>
                                @if($value_all_kct_hocphan->has_decuong == 1)
                                <a href="{{url('admincp/quan-ly/xem-de-cuong/'.$value_all_kct_hocphan->id_decuong)}}" class="btn btn-success" target="_blank">
                                    <i class="fa fa-eye"></i> Xem ĐCCT
                                </a>
                                <button class="btn btn-primary btn-sua-de-cuong" data-value="{{$value_all_kct_hocphan->id_decuong}}" title="Sửa đề cương">
                                    <i class="fa fa-edit"></i> Sửa ĐCCT
                                </button>
                                <a href="{{url('admincp/quan-ly/ma-tran-lien-ket-plo-pi-clo/'.$idKhung.'/'.$value_all_kct_hocphan->id_hocphan)}}" class="btn btn-info" title="Ma trận PLO-PI-CLO" target="_blank">
                                    <i class="fa fa-th"></i> Ma trận
                                </a>
                                @else
                                <button class="btn btn-secondary btn-nhan-ban-de-cuong" data-value="{{$value_all_kct_hocphan->id_hocphan}}" title="Thêm/Nhân bản đề cương">
                                    <i class="fa fa-plus-circle"></i> Thêm ĐCCT
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modals for edit/clone --}}
        <div id="modal-sua-de-cuong" class="modal" style="display:none; position:fixed; z-index:9999; top:0; left:0; width:100%; height:100%;">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 800px; margin: 50px auto;">
                <div class="modal-content">
                    <div class="modal-close close-modal"><i class="fa fa-times"></i></div>
                    <div style="padding: 30px;">
                        <h4 class="font-weight-bold" style="color:#0056b3; font-size:1.4rem; margin-bottom: 25px;">
                            <i class="fa fa-edit mr-2"></i>Chọn danh mục cần sửa
                        </h4>
                        <div id="content-modal-sua-de-cuong" style="border:1px solid #dee2e6; border-radius:12px; overflow:hidden;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div id="modal-nhan-ban-de-cuong" class="modal" style="display:none; position:fixed; z-index:9999; top:0; left:0; width:100%; height:100%;">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 800px; margin: 50px auto;">
                <div class="modal-content">
                    <div class="modal-close close-modal"><i class="fa fa-times"></i></div>
                    <div style="padding: 30px;">
                        <h4 class="font-weight-bold" style="color:#0056b3; font-size:1.4rem; margin-bottom: 25px;">
                            <i class="fa fa-plus-circle mr-2"></i>Thêm mới đề cương
                        </h4>
                        <div id="content-modal-nhan-ban-de-cuong" style="border:1px solid #dee2e6; border-radius:12px; overflow:hidden;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {

        $('.table-kct').on('click', '.btn-sua-de-cuong', function() {
            document.getElementById("modal-sua-de-cuong").style.display = "block";

            var id_decuong = this.dataset.value;

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/get-modal-sua-de-cuong')}}",
                method: 'GET',
                data: {
                    id_decuong: id_decuong
                },
                success: function(data) {
                    if (data != null) {
                        $('#content-modal-sua-de-cuong').html(data);
                    }
                }
            });
        });

        $('.table-kct').on('click', '.btn-nhan-ban-de-cuong', function() {
            document.getElementById("modal-nhan-ban-de-cuong").style.display = "block";

            var id_hocphan = this.dataset.value;
            var id_khung = "{{ $idKhung }}";

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/get-modal-nhan-ban-de-cuong')}}",
                method: 'GET',
                data: {
                    id_hocphan: id_hocphan,
                    id_khung: id_khung
                },
                success: function(data) {
                    if (data != null) {
                        $('#content-modal-nhan-ban-de-cuong').html(data);
                    }
                }
            });
        });

        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });

        $('.close-modal').click(function() {
            document.getElementById("modal-sua-de-cuong").style.display = "none";
            document.getElementById("modal-nhan-ban-de-cuong").style.display = "none";
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
        });

        $('#modal-sua-de-cuong').on('click', 'div div table tbody tr td#xoa-de-cuong-chi-tiet', function() {
            var answer = window.confirm("Bạn có chắc chắn muốn xóa không?");
            if (answer) {
                let link_href = $(this).attr('data-value');
                window.location.href = link_href;
            }
        });

        window.onclick = function(event) {
            let modals = ["modal-sua-de-cuong", "modal-nhan-ban-de-cuong", "modal-doi-khung-chuong-trinh"];
            modals.forEach(function(id) {
                let modal = document.getElementById(id);
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            });
        }
    });
</script>

@endsection