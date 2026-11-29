@extends('admincp.ad_master')
@section('content')

<style>
    .cdr-page { padding: 20px 0; }
    .cdr-page .page-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .cdr-page .gradient-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .cdr-page .gradient-header h2 {
        font-size: 20px; font-weight: 700; margin: 0;
        display: flex; align-items: center; gap: 10px;
    }
    .cdr-page .gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .cdr-page .section-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .cdr-page .section-header h5 {
        margin: 0; font-weight: 700; font-size: 15px; color: #1e293b;
    }
    .cdr-page .section-body { padding: 20px 24px; }
    .cdr-page .tbl { width: 100%; border-collapse: collapse; margin: 0; }
    .cdr-page .tbl thead th {
        background: #1e3a5f; color: #fff; font-weight: 600;
        padding: 12px 14px; font-size: 13px; border: 1px solid #15304f;
        text-align: center; vertical-align: middle;
    }
    .cdr-page .tbl tbody td {
        padding: 12px 14px; font-size: 13px; border: 1px solid #e2e8f0;
        vertical-align: middle; color: #1e293b;
    }
    .cdr-page .tbl tbody tr:hover { background: #f1f5f9; }
    .cdr-page .tbl tbody tr.inherited td { background: #fefce8; }

    .cdr-page .nganh-select {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0;
        overflow: hidden;
        background: #fff;
    }
    .cdr-page .nganh-select .nganh-item {
        padding: 10px 18px;
        font-size: 13px;
        color: #334155;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: all .15s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cdr-page .nganh-select .nganh-item:last-child { border-bottom: none; }
    .cdr-page .nganh-select .nganh-item:hover { background: #eff6ff; color: #1e3a5f; }
    .cdr-page .nganh-select .nganh-item.active {
        background: linear-gradient(135deg, #1e3a5f, #2563eb);
        color: #fff; font-weight: 600;
    }
    .cdr-page .nganh-select .nganh-item i { width: 16px; text-align: center; }

    .cdr-page .cdr-textarea {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13px;
        color: #1e293b;
        resize: vertical;
        min-height: 60px;
        transition: border-color .2s;
        font-family: inherit;
    }
    .cdr-page .cdr-textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .cdr-page .cdr-textarea:disabled {
        background: #fefce8;
        border-color: #e5e7eb;
        color: #6b7280;
    }

    .cdr-page .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all .2s;
    }
    .cdr-page .btn-edit { background: #dbeafe; color: #1e40af; }
    .cdr-page .btn-edit:hover { background: #bfdbfe; }
    .cdr-page .btn-delete { background: #fee2e2; color: #991b1b; }
    .cdr-page .btn-delete:hover { background: #fecaca; }
    .cdr-page .btn-add {
        background: linear-gradient(135deg, #059669, #10b981);
        color: #fff; padding: 8px 20px; border-radius: 8px; font-size: 13px;
    }
    .cdr-page .btn-add:hover { opacity: .9; transform: translateY(-1px); }

    .cdr-page .add-row {
        background: #f0fdf4;
        border: 2px dashed #86efac;
        border-radius: 10px;
        padding: 16px;
        margin-top: 12px;
    }
    .cdr-page .add-row h6 {
        font-size: 13px; font-weight: 700; color: #166534; margin: 0 0 10px 0;
    }

    .cdr-page .badge-inherited {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fef3c7; color: #92400e; font-size: 11px; font-weight: 600;
        padding: 2px 8px; border-radius: 20px;
    }
    .cdr-page .badge-own {
        display: inline-flex; align-items: center; gap: 4px;
        background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 600;
        padding: 2px 8px; border-radius: 20px;
    }

    .cdr-page .stats-bar {
        display: flex; gap: 16px; padding: 12px 24px;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    .cdr-page .stat-chip {
        display: flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;
    }
    .cdr-page .stat-chip.total { background: #eff6ff; color: #1e40af; }
    .cdr-page .stat-chip.editable { background: #f0fdf4; color: #166534; }
    .cdr-page .stat-chip.inherited { background: #fefce8; color: #92400e; }
</style>

<div class="cdr-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                {{-- Header --}}
                <div class="page-card">
                    <div class="gradient-header">
                        <div>
                            <h2><i class="fa fa-certificate"></i> Chuẩn đầu ra chung (PLO)</h2>
                            <div class="subtitle">Quản lý chuẩn đầu ra cấp chương trình đào tạo</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- Sidebar: Chọn ngành --}}
                    <div class="col-md-3">
                        <div class="page-card">
                            <div class="section-header">
                                <h5><i class="fa fa-sitemap mr-2 text-primary"></i>Chọn ngành</h5>
                            </div>
                            <div style="padding:8px; max-height:500px; overflow-y:auto;">
                                <div class="nganh-select">
                                    @foreach($all_nganh as $value_nganh)
                                    <div class="nganh-item {{ $value_nganh->id == $id_nganh ? 'active' : '' }}"
                                         onclick="window.location.href='{{ url('admincp/decuong/danh-sach-chuan-dau-ra-chung/'.$value_nganh->id) }}'">
                                        <i class="fa {{ $value_nganh->id_chuyennganh > 0 ? 'fa-angle-right' : 'fa-graduation-cap' }}"></i>
                                        {{ $value_nganh->tennganh }}
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Main: Danh sách PLO --}}
                    <div class="col-md-9">
                        <div class="page-card">
                            <div class="section-header">
                                <h5><i class="fa fa-list-ol mr-2 text-info"></i>Chuẩn đầu ra: {{ $ten_nganh }}</h5>
                                <span class="badge-own"><i class="fa fa-info-circle"></i> {{ count($data_chuandau_chung) }} PLO</span>
                            </div>

                            @php
                                $totalOwn = 0; $totalInherited = 0;
                                foreach($data_chuandau_chung as $d) {
                                    if($d->change == 1) $totalOwn++;
                                    else $totalInherited++;
                                }
                            @endphp
                            <div class="stats-bar">
                                <div class="stat-chip total"><i class="fa fa-bar-chart"></i> Tổng: {{ count($data_chuandau_chung) }}</div>
                                <div class="stat-chip editable"><i class="fa fa-edit"></i> Sửa được: {{ $totalOwn }}</div>
                                @if($totalInherited > 0)
                                <div class="stat-chip inherited"><i class="fa fa-link"></i> Kế thừa: {{ $totalInherited }}</div>
                                @endif
                            </div>

                            <div class="section-body" style="padding: 0;">
                                @if(count($data_chuandau_chung) > 0)
                                <table class="tbl">
                                    <thead>
                                        <tr>
                                            <th style="width:5%">#</th>
                                            <th style="width:12%">PLO</th>
                                            <th style="width: 63%">Nội dung chuẩn đầu ra</th>
                                            <th style="width:10%">Loại</th>
                                            <th style="width:10%">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $stt = 1; @endphp
                                        @foreach($data_chuandau_chung as $value_data)
                                        <tr class="{{ $value_data->change == 0 ? 'inherited' : '' }}">
                                            <td class="text-center">{{ $stt++ }}</td>
                                            <td class="text-center" style="font-weight:700; color:#1e3a5f;">
                                                PLO{{ $stt - 1 }}
                                            </td>
                                            <td>
                                                <textarea class="cdr-textarea" rows="2" id="noidung-cdr-{{ $value_data->id_cdr_chung }}"
                                                    {{ $value_data->change == 0 ? 'disabled' : '' }}>{{ $value_data->noidung_cdr_chung }}</textarea>
                                            </td>
                                            <td class="text-center">
                                                @if($value_data->change == 0)
                                                    <span class="badge-inherited"><i class="fa fa-link"></i> Kế thừa</span>
                                                @else
                                                    <span class="badge-own"><i class="fa fa-pencil"></i> Riêng</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($value_data->change == 1)
                                                <div style="display:flex; gap:4px; justify-content:center; flex-wrap:wrap;">
                                                    <button class="btn-action btn-edit edit-cdr" data-value="{{ $value_data->id_cdr_chung }}">
                                                        <i class="fa fa-save"></i> Lưu
                                                    </button>
                                                    <button class="btn-action btn-delete delete-cdr" data-value="{{ $value_data->id_cdr_chung }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @else
                                <div style="padding:40px; text-align:center; color:#94a3b8;">
                                    <i class="fa fa-inbox" style="font-size:40px; margin-bottom:12px; display:block;"></i>
                                    <p style="font-size:14px; margin:0;">Chưa có chuẩn đầu ra nào cho ngành này</p>
                                </div>
                                @endif
                            </div>

                            {{-- Add new PLO --}}
                            <div style="padding: 16px 24px;">
                                <div class="add-row">
                                    <h6><i class="fa fa-plus-circle mr-1"></i> Thêm chuẩn đầu ra mới</h6>
                                    <textarea class="cdr-textarea" rows="3" id="noidung-cdr" placeholder="Nhập nội dung chuẩn đầu ra mới..."></textarea>
                                    <div style="margin-top:10px; text-align:right;">
                                        <button class="btn-action btn-add add-cdr" data-value="{{ $id_nganh }}">
                                            <i class="fa fa-plus-circle"></i> Thêm PLO
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function showToast(msg, type) {
    var bg = type === 'error' ? '#dc2626' : '#1e3a5f';
    var t = $('<div style="position:fixed;top:20px;right:20px;background:'+bg+';color:#fff;padding:14px 28px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2)">' + msg + '</div>');
    $('body').append(t);
    setTimeout(function(){ t.fadeOut(500, function(){ t.remove(); }); }, 3000);
}

$(document).ready(function() {
    // Edit PLO
    $('.edit-cdr').on('click', function() {
        var id_cdr_chung = $(this).data('value');
        var noidung = $('#noidung-cdr-' + id_cdr_chung).val();
        if (noidung.trim() == '') {
            showToast('<i class="fa fa-exclamation-circle mr-1"></i> Nội dung trống!', 'error');
            return;
        }
        var _token = $('input[name="_token"]').val();
        $.ajax({
            url: "{{ URL::to('admincp/decuong/sua-chuan-dau-ra-chung') }}",
            method: 'post',
            data: { id_cdr_chung: id_cdr_chung, noidung: noidung, _token: _token },
            success: function(data) {
                showToast('<i class="fa fa-check-circle mr-1"></i> Cập nhật thành công');
                setTimeout(function(){ location.reload(); }, 800);
            }
        });
    });

    // Delete PLO
    $('.delete-cdr').on('click', function() {
        if (!confirm('Bạn có chắc chắn muốn xóa chuẩn đầu ra này?')) return;
        var id_cdr_chung = $(this).data('value');
        var _token = $('input[name="_token"]').val();
        $.ajax({
            url: "{{ URL::to('admincp/decuong/xoa-chuan-dau-ra-chung') }}",
            method: 'post',
            data: { id_cdr_chung: id_cdr_chung, _token: _token },
            success: function(data) {
                showToast('<i class="fa fa-check-circle mr-1"></i> Xóa thành công');
                setTimeout(function(){ location.reload(); }, 800);
            }
        });
    });

    // Add PLO
    $('.add-cdr').on('click', function() {
        var id_nganh = $(this).data('value');
        var noidung = $('#noidung-cdr').val();
        if (noidung.trim() == '') {
            showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng nhập nội dung!', 'error');
            return;
        }
        var _token = $('input[name="_token"]').val();
        $.ajax({
            url: "{{ URL::to('admincp/decuong/them-chuan-dau-ra-chung') }}",
            method: 'post',
            data: { id_nganh: id_nganh, noidung: noidung, _token: _token },
            success: function(data) {
                showToast('<i class="fa fa-check-circle mr-1"></i> Thêm thành công');
                setTimeout(function(){ location.reload(); }, 800);
            }
        });
    });
});
</script>

@endsection