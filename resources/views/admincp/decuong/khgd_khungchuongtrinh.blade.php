@extends('admincp.ad_master')
@section('content')

<style>
    .khgd-page {
        padding: 30px 15px;
        color: #212529;
        font-size: 1.15rem;
    }

    .khgd-page .page-header {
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
    .khgd-page .page-header h4 { margin: 0; font-size: 1.8rem; font-weight: 700; color: #0056b3; }
    .khgd-page .page-header .subtitle { font-size: 1.15rem; margin-top: 8px; font-weight: 500; color: #495057; }

    .khgd-page .filter-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        padding: 20px 30px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .khgd-page .filter-card label {
        font-weight: 700;
        color: #495057;
        font-size: 1.1rem;
        margin: 0;
        white-space: nowrap;
    }
    .khgd-page .filter-card select {
        flex: 1;
        padding: 10px 15px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        color: #212529;
        background: #f8f9fa;
        outline: none;
        transition: border-color 0.2s;
    }
    .khgd-page .filter-card select:focus {
        border-color: #0056b3;
    }

    .khgd-page .table-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        overflow: hidden;
        margin-bottom: 30px;
    }
    .khgd-page .table-card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 20px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .khgd-page .table-card-header h5 { margin: 0; font-weight: 700; color: #212529; font-size: 1.45rem; }

    .khgd-page .table-khgd { width: 100%; border-collapse: collapse; }
    .khgd-page .table-khgd thead th {
        background: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 16px 15px;
        border: 1px solid #004085;
        vertical-align: middle;
    }
    .khgd-page .table-khgd tbody td {
        padding: 14px 15px;
        font-size: 1.15rem;
        vertical-align: middle;
        border: 1px solid #dee2e6;
        color: #212529;
    }
    .khgd-page .table-khgd tbody tr:hover {
        background: #f1f8ff;
    }

    .khgd-page .table-khgd .hk-separator td {
        background: #e9ecef;
        font-weight: 800;
        color: #0056b3;
        font-size: 1.25rem;
        padding: 14px 20px;
        border: 1px solid #dee2e6;
    }

    .khgd-page .ma-hocphan {
        background: #e9ecef;
        color: #212529;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 4px;
        border: 1px solid #ced4da;
        display: inline-block;
        font-size: 1.1rem;
    }

    .khgd-page .td-actions .btn {
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 1.05rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="khgd-page">
    <div class="container-fluid px-0">
        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h4><i class="fa fa-calendar mr-3"></i>Kế hoạch giảng dạy</h4>
                <div class="subtitle">Quản lý kế hoạch giảng dạy theo khung chương trình</div>
            </div>
            <a href="/admincp/chuong-trinh-dao-tao" class="btn btn-outline-secondary" style="font-size:1.05rem; font-weight:600; padding:10px 20px; border-radius:8px;">
                <i class="fa fa-arrow-left mr-2"></i> Quay lại
            </a>
        </div>

        {{-- Filter --}}
        <div class="filter-card">
            <label><i class="fa fa-filter mr-2"></i> Chọn khung chương trình:</label>
            <select id="select_khungchuongtrinh">
                @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                <option value="{{$value_all_khungchuongtrinh->id}}" <?php if($id_khungchuongtrinh == $value_all_khungchuongtrinh->id) echo "selected" ?>>{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                @endforeach
            </select>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-card-header">
                <h5><i class="fa fa-list-alt mr-2 text-primary"></i>Danh sách học phần</h5>
                <span class="badge badge-secondary" style="padding:10px 15px; font-size:1.05rem;">
                    Tổng: {{count($all_kct_hocphan)}} học phần
                </span>
            </div>
            <div class="table-responsive">
                <table class="table-khgd">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:5%">STT</th>
                            <th style="width:12%">Mã HP</th>
                            <th style="width:25%">Tên học phần</th>
                            <th class="text-center" style="width:8%">Học kỳ</th>
                            <th class="text-center" style="width:12%">Khóa học</th>
                            <th class="text-center" style="width:20%">Kế hoạch giảng dạy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stt = 1;
                        $currentKy = null;
                        ?>
                        @foreach($all_kct_hocphan as $value_all_kct_hocphan)
                        @if($currentKy !== $value_all_kct_hocphan->hocky)
                        <tr class="hk-separator">
                            <td colspan="6"><i class="fa fa-bookmark mr-2"></i> Học kỳ {{$value_all_kct_hocphan->hocky}}</td>
                        </tr>
                        <?php $currentKy = $value_all_kct_hocphan->hocky; ?>
                        @endif
                        <tr>
                            <td class="text-center font-weight-bold">{{$stt++}}</td>
                            <td>
                                @if(!empty($value_all_kct_hocphan->mahocphan))
                                <span class="ma-hocphan">{{$value_all_kct_hocphan->mahocphan}}</span>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><strong>{{$value_all_kct_hocphan->tenhocphan}}</strong></td>
                            <td class="text-center font-weight-bold" style="font-size:1.15rem;">{{$value_all_kct_hocphan->hocky}}</td>
                            <td class="text-center">
                                <span class="badge badge-light border" style="padding:6px 10px; font-size:0.95rem;">
                                    {{$value_all_kct_hocphan->nambatdau.' - '.$value_all_kct_hocphan->namketthuc}}
                                </span>
                            </td>
                            <td class="text-center td-actions">
                                @if(isset($value_all_kct_hocphan->has_khgd))
                                <a href="{{URL::to('admin/decuong/sua-ke-hoach-giang-day-thu-gon/'.$value_all_kct_hocphan->id_hocphan.'/'.$value_all_kct_hocphan->id_khung)}}" class="btn btn-success">
                                    <i class="fa fa-edit"></i> Sửa KHGD
                                </a>
                                @else
                                <a href="{{URL::to('admin/decuong/them-ke-hoach-giang-day-thu-gon/'.$value_all_kct_hocphan->id_hocphan.'/'.$value_all_kct_hocphan->id_khung)}}" class="btn btn-warning">
                                    <i class="fa fa-plus-circle"></i> Thêm KHGD
                                </a>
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

<script>
    $(document).ready(function() {
        $('#select_khungchuongtrinh').on('change', function () {
            var url = $(this).val();
            if (url) {
                window.location.href = window.location.origin + '/admincp/decuong/khgd-khung-chuong-trinh/' + url;
            }
            return false;
        });
    });
</script>

@endsection
