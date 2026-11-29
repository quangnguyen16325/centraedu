@extends('admincp.ad_master')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Modern Admin Unit List CSS */
.admin-page { font-family: 'Inter', -apple-system, sans-serif; }

/* Header */
.admin-header {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 24px;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 25px rgba(37, 99, 235, 0.15);
}
.admin-header h2 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
.admin-header p { margin: 6px 0 0; opacity: 0.85; font-size: 14px; }
.admin-header .btn-add {
    background: #fff;
    color: #2563eb;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all .2s;
    display: flex;
    align-items: center;
    gap: 8px;
}
.admin-header .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    background: #f8fafc;
}

/* Table Card */
.admin-table-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 24px;
    margin-bottom: 30px;
}

/* DataTables Overrides */
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border-radius: 8px !important;
    border: 1.5px solid #cbd5e1 !important;
    padding: 6px 12px !important;
    outline: none !important;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
}
.dataTables_wrapper .dataTables_filter input:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1) !important;
}

/* Custom Table Styles */
.table.custom-datatable {
    width: 100% !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    margin-top: 16px !important;
    margin-bottom: 24px !important;
    border: none !important;
}
.table.custom-datatable thead tr { background: #f8fafc !important; }
.table.custom-datatable thead th {
    padding: 14px 16px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #64748b !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    border: none !important;
    border-bottom: 2px solid #e2e8f0 !important;
    white-space: nowrap !important;
}
.table.custom-datatable thead th:first-child { border-top-left-radius: 12px; }
.table.custom-datatable thead th:last-child { border-top-right-radius: 12px; }

.table.custom-datatable tbody td {
    padding: 16px 16px !important;
    font-size: 14px !important;
    color: #334155 !important;
    border: none !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
    font-weight: 500;
}
.table.custom-datatable tbody tr { transition: all .2s ease !important; background: #fff !important; }
.table.custom-datatable tbody tr:hover { 
    background: #f8fafc !important; 
    transform: translateY(-1px); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.03); 
    position: relative; z-index: 10; 
}
.table.custom-datatable tbody tr td.sorting_1 { background: transparent !important; } /* Override Datatables default odd/even highlight */

/* Action tags & text */
.tag-thinhgiang {
    background: #fdf4ff;
    color: #c026d3;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #fae8ff;
    white-space: nowrap;
}
.action-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    padding: 6px 12px;
    border-radius: 8px;
    background: #f1f5f9;
    transition: all .2s;
    text-decoration: none !important;
    white-space: nowrap;
}
.action-link:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.action-link.delete { color: #ef4444; background: #fef2f2; }
.action-link.delete:hover { background: #fee2e2; color: #b91c1c; }
.action-link.edit { color: #3b82f6; background: #eff6ff; }
.action-link.edit:hover { background: #dbeafe; color: #1d4ed8; }

.table-responsive { border: none !important; }
</style>

<div class="admin-page">
    <div class="admin-header">
        <div>
            <h2><i class="fa fa-building-o"></i> Danh sách Đơn vị</h2>
            <p>Quản lý các khoa, phòng ban và đơn vị trực thuộc</p>
        </div>
        <a href="<?php echo route('ad.themdonvi'); ?>" style="text-decoration:none;">
            <button class="btn-add"><i class="fa fa-plus"></i> Thêm Đơn vị</button>
        </a>
    </div>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table id="datatable" class="table custom-datatable">
                <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">STT</th>
                    <th>Tên đơn vị</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Loại</th> 
                    <th style="text-align:right;">Hành động</th>
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                @if($dsDv == NULL || $dsDv=="")
                    <tr><td colspan="6" style="text-align:center; padding: 40px; color:#94a3b8;">Chưa có dữ liệu đơn vị</td></tr>
                @else
                    @foreach($dsDv as $item)
                        <tr>
                            <td style="text-align: center; color: #94a3b8;">{!! $stt++ !!}</td>
                            <td style="font-weight: 600; color: #1e293b;">{!! $item['tendonvi'] !!}</td>
                            <td>
                                @if($item['email'])
                                    <span style="color: #64748b;"><i class="fa fa-envelope-o" style="margin-right:6px; color:#94a3b8;"></i>{!! $item['email'] !!}</span>
                                @else
                                    <span style="color: #cbd5e1; font-style: italic;">Chưa có</span>
                                @endif
                            </td>
                            <td>
                                @if($item['sdt'])
                                    <span style="color: #64748b;"><i class="fa fa-phone" style="margin-right:6px; color:#94a3b8;"></i>{!! $item['sdt'] !!}</span>
                                @else
                                    <span style="color: #cbd5e1; font-style: italic;">Chưa có</span>
                                @endif
                            </td>
                            <td>
                                @if($item['is_tg'] == 1)
                                    <span class="tag-thinhgiang"><i class="fa fa-star-o" style="margin-right:4px;"></i> Đơn vị thỉnh giảng</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <a href="{!! URL::route('ad.editdonvi',$item['id']) !!}" class="action-link edit"><i class="fa fa-pencil"></i> Sửa</a>
                                <a onclick="return confirm('Bạn có chắc chắn muốn vô hiệu hóa đơn vị này?')" href="{!! URL::route('ad.getDVDelete',$item['id']) !!}" class="action-link delete" style="margin-left: 6px;"><i class="fa fa-ban"></i> Vô hiệu hóa</a>
                            </td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop