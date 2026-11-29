@extends('admincp.ad_master')
@section('content')
    <link rel="stylesheet" href="/public/css/survey-builder.css">

    {{-- Page Header --}}
    <div class="survey-builder-header">
        <h4><i class="fa fa-poll-h"></i> Quản lý Mẫu Khảo Sát</h4>
        <div class="breadcrumb-trail">
            <a href="/admincp"><i class="fa fa-home"></i> Trang chủ</a>
            <span class="mx-2">›</span>
            <span>Mẫu khảo sát</span>
        </div>
    </div>

    <div class="sb-card">
        <div class="sb-card-title" style="justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-list"></i> Danh sách mẫu khảo sát
                <span class="count-num" style="background: #1abc9c; color: #fff; width: 24px; height: 24px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;">{{ count($ds_mau) }}</span>
            </div>
            <a href="{{route('admin.khaosat.taokhaosat')}}" class="sb-btn-save" style="padding: 8px 20px; font-size: 13px;">
                <i class="fa fa-plus-circle"></i> Tạo mẫu khảo sát
            </a>
        </div>

        @if(count($ds_mau) === 0)
            <div style="text-align: center; padding: 60px 20px; color: #b0bec5;">
                <i class="fa fa-inbox" style="font-size: 48px; display: block; margin-bottom: 16px; opacity: 0.4;"></i>
                <div style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">Chưa có mẫu khảo sát nào</div>
                <div style="font-size: 13px;">Nhấn "Tạo mẫu khảo sát" để bắt đầu</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="sb-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">#</th>
                            <th>Tên mẫu</th>
                            <th style="width: 170px;">Ngày tạo</th>
                            <th style="width: 170px;">Cập nhật</th>
                            <th style="width: 280px; text-align: center;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ds_mau as $key => $item)
                            <tr>
                                <td style="text-align: center; font-weight: 600; color: #8899aa;">{{ $key + 1 }}</td>
                                <td>
                                    <div style="font-weight: 600; color: #2c3e50;">{{ $item->tenmau }}</div>
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: #8899aa;">
                                        <i class="fa fa-clock mr-1"></i>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '—' }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size: 12px; color: #8899aa;">
                                        <i class="fa fa-sync-alt mr-1"></i>{{ $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->format('d/m/Y H:i') : '—' }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
                                        <a href="{{route('admin.khaosat.suakhaosat', ['id' => $item->id])}}" class="sb-action-btn sb-action-edit" title="Chỉnh sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="{{route('admin.khaosat.baocao', ['id' => $item->id])}}" class="sb-action-btn sb-action-report" title="Xem báo cáo điểm">
                                            <i class="fa fa-chart-bar"></i>
                                        </a>
                                        <a href="{{route('admin.khaosat.baocao', ['id' => $item->id, 'xem' => 'chart'])}}" class="sb-action-btn sb-action-chart" title="Xem biểu đồ">
                                            <i class="fa fa-chart-pie"></i>
                                        </a>
                                        <a href="{{route('admin.khaosat.baocao2', ['id' => $item->id])}}" class="sb-action-btn sb-action-download" title="Xem báo cáo trả lời">
                                            <i class="fa fa-file-alt"></i>
                                        </a>
                                        <button type="button" class="sb-action-btn sb-action-delete" onclick="confirmDelete('{{route('admin.khaosat.xoakhaosat', ['id' => $item->id])}}')" title="Xoá">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; border: none; padding: 20px 24px;">
                    <h5 class="modal-title" style="font-weight: 700;"><i class="fa fa-exclamation-triangle mr-2"></i> Xác nhận xoá</h5>
                    <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 24px; font-size: 15px; color: #2c3e50;">
                    <i class="fa fa-info-circle mr-2" style="color: #ef4444;"></i>
                    Bạn có chắc chắn muốn xoá mẫu khảo sát này? <br>
                    <small class="text-muted">Thay đổi này không thể hoàn tác!</small>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f0f3f8; padding: 16px 24px;">
                    <button type="button" class="btn btn-sm" data-dismiss="modal" style="padding: 8px 20px; border-radius: 8px; font-weight: 600;">Quay lại</button>
                    <a id="delete_link" href="" class="btn btn-sm" style="background: #ef4444; color: #fff; padding: 8px 20px; border-radius: 8px; font-weight: 600;">
                        <i class="fa fa-trash mr-1"></i> Xác nhận xoá
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Table styles */
        .sb-table thead th {
            background: #f8fafb;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border-bottom: 2px solid #eef1f6;
        }
        .sb-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #f0f3f8;
            vertical-align: middle;
            transition: background 0.2s;
        }
        .sb-table tbody tr:hover td {
            background: #f8fafb;
        }
        .sb-table tbody tr:last-child td {
            border-bottom: none;
        }
        /* Action buttons */
        .sb-action-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        .sb-action-btn:hover {
            transform: scale(1.1);
            text-decoration: none;
        }
        .sb-action-edit {
            background: #eff6ff;
            color: #3b82f6;
        }
        .sb-action-edit:hover { background: #3b82f6; color: #fff; }
        .sb-action-report {
            background: #f0fdf4;
            color: #22c55e;
        }
        .sb-action-report:hover { background: #22c55e; color: #fff; }
        .sb-action-chart {
            background: #fefce8;
            color: #eab308;
        }
        .sb-action-chart:hover { background: #eab308; color: #fff; }
        .sb-action-download {
            background: #f5f3ff;
            color: #8b5cf6;
        }
        .sb-action-download:hover { background: #8b5cf6; color: #fff; }
        .sb-action-delete {
            background: #fef2f2;
            color: #ef4444;
        }
        .sb-action-delete:hover { background: #ef4444; color: #fff; }
    </style>

    <script>
        function confirmDelete(link) {
            document.getElementById('delete_link').setAttribute('href', link);
            $('#deleteModal').modal('show');
        }
    </script>
@endsection