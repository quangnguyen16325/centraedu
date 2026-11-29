@extends('admincp.ad_master')
@section('content')
<style>
    .khgd-container { padding: 20px; }
    .khgd-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
    }
    .khgd-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }
    .khgd-header h2 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .khgd-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .khgd-select-wrap {
        position: relative;
    }
    .khgd-select-wrap select {
        padding: 9px 36px 9px 14px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: rgba(255,255,255,.15);
        color: #fff;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        min-width: 280px;
        max-width: 100%;
        backdrop-filter: blur(4px);
    }
    .khgd-select-wrap select option { color: #1e293b; background: #fff; }
    .khgd-select-wrap::after {
        content: '▾';
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255,255,255,.7);
        pointer-events: none;
        font-size: 14px;
    }
    .khgd-body { padding: 0; }
    .khgd-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .khgd-table thead th {
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 12px 14px;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .khgd-table thead th:first-child { text-align: center; width: 50px; }
    .khgd-table thead th:last-child { text-align: center; width: 140px; }
    .khgd-table tbody td {
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
    }
    .khgd-table tbody td:first-child { text-align: center; color: #94a3b8; font-weight: 600; }
    .khgd-table tbody td:last-child { text-align: center; }
    .khgd-table tbody tr:hover { background: #f8fafc; }
    .khgd-table tbody tr.hk-separator td {
        background: linear-gradient(90deg, #e2e8f0 0%, #f1f5f9 100%);
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        color: #1e40af;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 2px solid #cbd5e1;
    }
    .btn-khgd {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
    }
    .btn-khgd-edit {
        background: #eff6ff;
        color: #2563eb;
    }
    .btn-khgd-edit:hover {
        background: #2563eb;
        color: #fff;
        text-decoration: none;
    }
    .btn-khgd-add {
        background: #fef2f2;
        color: #dc2626;
    }
    .btn-khgd-add:hover {
        background: #dc2626;
        color: #fff;
        text-decoration: none;
    }
    .khgd-stats {
        display: flex;
        gap: 16px;
        padding: 16px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    .khgd-stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .khgd-stat-total { background: #eff6ff; color: #1e40af; }
    .khgd-stat-done { background: #f0fdf4; color: #166534; }
    .khgd-stat-pending { background: #fef2f2; color: #991b1b; }
    .mahp-code {
        font-family: 'Courier New', monospace;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }
    .khgd-scroll {
        max-height: calc(100vh - 300px);
        overflow-y: auto;
    }
</style>

<div class="khgd-container">
    <div class="khgd-card">
        <div class="khgd-header">
            <div>
                <h2><i class="fa fa-calendar-check-o"></i> Kế hoạch giảng dạy</h2>
                <div class="subtitle">Quản lý KHGD theo khung chương trình đào tạo</div>
            </div>
            <div class="khgd-select-wrap">
                <select id="select_khungchuongtrinh">
                    @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                    <option value="{{$value_all_khungchuongtrinh->id}}" <?php if($id_khungchuongtrinh == $value_all_khungchuongtrinh->id) echo "selected" ?>>{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @php
            $totalHP = count($all_kct_hocphan);
            $doneCount = 0;
            $pendingCount = 0;
            foreach ($all_kct_hocphan as $hp) {
                if (isset($hp->has_khgd)) $doneCount++;
                else $pendingCount++;
            }
        @endphp

        <div class="khgd-stats">
            <div class="khgd-stat-chip khgd-stat-total">
                <i class="fa fa-book"></i> Tổng: {{ $totalHP }} học phần
            </div>
            <div class="khgd-stat-chip khgd-stat-done">
                <i class="fa fa-check-circle"></i> Đã có KHGD: {{ $doneCount }}
            </div>
            <div class="khgd-stat-chip khgd-stat-pending">
                <i class="fa fa-exclamation-circle"></i> Chưa có: {{ $pendingCount }}
            </div>
        </div>

        <div class="khgd-body">
            <div class="khgd-scroll">
                <table class="khgd-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã HP</th>
                            <th>Tên học phần</th>
                            <th>Khóa học</th>
                            <th>Kế hoạch GD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $current_hk = 0; $stt = 1; @endphp
                        @foreach($all_kct_hocphan as $value_all_kct_hocphan)
                            @if($value_all_kct_hocphan->hocky != $current_hk)
                                <tr class="hk-separator">
                                    <td colspan="5">
                                        <i class="fa fa-bookmark"></i> Học kỳ {{ $value_all_kct_hocphan->hocky }}
                                    </td>
                                </tr>
                                @php $current_hk = $value_all_kct_hocphan->hocky; @endphp
                            @endif
                            <tr>
                                <td>{{ $stt++ }}</td>
                                <td><span class="mahp-code">{{ $value_all_kct_hocphan->mahocphan }}</span></td>
                                <td>{{ $value_all_kct_hocphan->tenhocphan }}</td>
                                <td>{{ $value_all_kct_hocphan->nambatdau.' - '.$value_all_kct_hocphan->namketthuc }}</td>
                                <td>
                                    @if(isset($value_all_kct_hocphan->has_khgd))
                                        <a href="{{URL::to('admincp/decuong/sua-ke-hoach-giang-day-thu-gon/'.$value_all_kct_hocphan->id_hocphan.'/'.$value_all_kct_hocphan->id_khung)}}" class="btn-khgd btn-khgd-edit">
                                            <i class="fa fa-pencil"></i> Sửa KHGD
                                        </a>
                                    @else
                                        <a href="{{URL::to('admincp/decuong/them-ke-hoach-giang-day-thu-gon/'.$value_all_kct_hocphan->id_hocphan.'/'.$value_all_kct_hocphan->id_khung)}}" class="btn-khgd btn-khgd-add">
                                            <i class="fa fa-plus"></i> Thêm KHGD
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