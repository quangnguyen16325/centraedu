@extends('admincp.ad_master')
@section('content')
<style>
    .khgd-page { max-width: 1100px; margin: 0 auto; padding: 24px 16px; }
    .khgd-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff; border-radius: 12px; padding: 28px 32px; margin-bottom: 28px;
    }
    .khgd-header h2 { font-size: 22px; font-weight: 700; margin: 0 0 6px; }
    .khgd-header .meta { font-size: 15px; opacity: .85; }
    .khgd-section {
        background: #fff; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
        margin-bottom: 24px; overflow: hidden;
    }
    .khgd-section-title {
        font-size: 17px; font-weight: 700; padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 10px;
        color: #1e3a5f;
    }
    .khgd-section-title i { color: #2563eb; }
    .khgd-list { padding: 16px 24px; }
    .khgd-item {
        display: flex; align-items: center; gap: 12px;
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;
        padding: 12px 16px; margin-bottom: 10px; transition: all .15s;
    }
    .khgd-item:hover { border-color: #93c5fd; box-shadow: 0 2px 8px rgba(37,99,235,.08); }
    .khgd-item .order-badge {
        background: #2563eb; color: #fff; width: 32px; height: 32px;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 14px; flex-shrink: 0;
    }
    .khgd-item .content-select {
        flex: 1; font-size: 14px; padding: 8px 12px; border: 1px solid #cbd5e1;
        border-radius: 6px; background: #fff; color: #334155;
    }
    .khgd-item .content-select:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .khgd-item .btn-order {
        width: 32px; height: 32px; border: 1px solid #cbd5e1; border-radius: 6px;
        background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: all .15s; color: #64748b; font-size: 14px;
    }
    .khgd-item .btn-order:hover { background: #f1f5f9; border-color: #94a3b8; color: #334155; }
    .khgd-item .btn-remove {
        width: 32px; height: 32px; border: 1px solid #fecaca; border-radius: 6px;
        background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
        color: #ef4444; transition: all .15s; font-size: 14px;
    }
    .khgd-item .btn-remove:hover { background: #fef2f2; border-color: #f87171; }
    .btn-add-row {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        width: 100%; padding: 12px; border: 2px dashed #cbd5e1; border-radius: 8px;
        background: transparent; color: #64748b; font-size: 14px; font-weight: 600;
        cursor: pointer; transition: all .15s; margin-top: 4px;
    }
    .btn-add-row:hover { border-color: #2563eb; color: #2563eb; background: #eff6ff; }
    .khgd-footer { padding: 20px 24px; display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #e2e8f0; }
    .btn-submit {
        padding: 12px 32px; font-size: 15px; font-weight: 600; border: none;
        border-radius: 8px; cursor: pointer; transition: all .2s;
        background: linear-gradient(135deg, #2563eb, #1e40af); color: #fff;
    }
    .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.35); }
    .btn-cancel {
        padding: 12px 24px; font-size: 15px; font-weight: 600; border: 1px solid #cbd5e1;
        border-radius: 8px; background: #fff; color: #475569; cursor: pointer; text-decoration: none;
    }
    .btn-cancel:hover { background: #f1f5f9; color: #334155; text-decoration: none; }
</style>

<div class="khgd-page">
    <div class="khgd-header">
        <h2><i class="fa fa-edit"></i> Sửa Kế hoạch giảng dạy thu gọn</h2>
        <div class="meta">
            <strong>Khung CT:</strong> {{ $ten_khungchuongtrinh }}
            &nbsp;&bull;&nbsp;
            <strong>Học phần:</strong> {{ $ten_hocphan }}
        </div>
    </div>

    <form action="{{ URL::to('admincp/decuong/sua-ke-hoach-giang-day-thu-gon') }}" method="post" id="formKhgd">
        {{ csrf_field() }}
        <input type="hidden" name="id_khung" value="{{ $id_khung }}">
        <input type="hidden" name="id_hocphan" value="{{ $id_hocphan }}">

        {{-- Lý thuyết --}}
        <div class="khgd-section">
            <div class="khgd-section-title"><i class="fa fa-book"></i> Kế hoạch giảng dạy — Lý thuyết</div>
            <div class="khgd-list" id="list-lt">
                @foreach($all_edit_khgd as $item)
                <div class="khgd-item" data-type="lt">
                    <span class="order-badge">{{ $loop->iteration }}</span>
                    <select name="ke_hoach_giang_day[]" class="content-select" required>
                        <option value="">-- Chọn nội dung --</option>
                        @foreach($available_noidung_lt as $nd)
                            <option value="{{ $nd->id }}" {{ $nd->id == $item->id ? 'selected' : '' }}>
                                Buổi {{ $nd->buoi }} — {{ \Illuminate\Support\Str::limit(strip_tags($nd->noidung_chuong), 120) }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-order btn-up" title="Lên"><i class="fa fa-chevron-up"></i></button>
                    <button type="button" class="btn-order btn-down" title="Xuống"><i class="fa fa-chevron-down"></i></button>
                    <button type="button" class="btn-remove" title="Xóa"><i class="fa fa-times"></i></button>
                </div>
                @endforeach
            </div>
            <div style="padding: 0 24px 16px;">
                <button type="button" class="btn-add-row" onclick="addRow('lt')"><i class="fa fa-plus"></i> Thêm nội dung</button>
            </div>
        </div>

        {{-- Thực hành --}}
        <div class="khgd-section">
            <div class="khgd-section-title"><i class="fa fa-flask"></i> Kế hoạch giảng dạy — Thực hành</div>
            <div class="khgd-list" id="list-th">
                @foreach($all_edit_khgd_thuchanh as $item)
                <div class="khgd-item" data-type="th">
                    <span class="order-badge">{{ $loop->iteration }}</span>
                    <select name="ke_hoach_giang_day_thuchanh[]" class="content-select" required>
                        <option value="">-- Chọn nội dung --</option>
                        @foreach($available_noidung_th as $nd)
                            <option value="{{ $nd->id }}" {{ $nd->id == $item->id ? 'selected' : '' }}>
                                Buổi {{ $nd->buoi }} — {{ \Illuminate\Support\Str::limit(strip_tags($nd->noidung_chuong), 120) }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn-order btn-up" title="Lên"><i class="fa fa-chevron-up"></i></button>
                    <button type="button" class="btn-order btn-down" title="Xuống"><i class="fa fa-chevron-down"></i></button>
                    <button type="button" class="btn-remove" title="Xóa"><i class="fa fa-times"></i></button>
                </div>
                @endforeach
            </div>
            <div style="padding: 0 24px 16px;">
                <button type="button" class="btn-add-row" onclick="addRow('th')"><i class="fa fa-plus"></i> Thêm nội dung</button>
            </div>
        </div>

        <div class="khgd-section">
            <div class="khgd-footer">
                <a href="{{ URL::to('admincp/decuong/khgd-khung-chuong-trinh/' . $id_khung) }}" class="btn-cancel">
                    <i class="fa fa-arrow-left"></i> Quay lại
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fa fa-save"></i> Lưu kế hoạch giảng dạy
                </button>
            </div>
        </div>
    </form>
</div>

<script>
var optionsLt = @json($available_noidung_lt);
var optionsTh = @json($available_noidung_th);

// Disable already-selected options in sibling selects within the same list
function syncDisabledOptions(list) {
    var selects = list.querySelectorAll('.content-select');
    // Collect all selected values
    var selected = [];
    selects.forEach(function(sel) {
        if (sel.value) selected.push(sel.value);
    });
    // For each select, disable options that are selected in OTHER selects
    selects.forEach(function(sel) {
        var opts = sel.querySelectorAll('option');
        opts.forEach(function(opt) {
            if (!opt.value) return; // skip placeholder
            opt.disabled = (opt.value !== sel.value && selected.indexOf(opt.value) !== -1);
        });
    });
}

function addRow(type) {
    var list = document.getElementById('list-' + type);
    var items = list.querySelectorAll('.khgd-item');
    var num = items.length + 1;
    var selectName = type === 'lt' ? 'ke_hoach_giang_day[]' : 'ke_hoach_giang_day_thuchanh[]';
    var options = type === 'lt' ? optionsLt : optionsTh;

    var optionsHtml = '<option value="">-- Chọn nội dung --</option>';
    options.forEach(function(nd) {
        var label = 'Buổi ' + nd.buoi + ' — ' + (nd.noidung_chuong || '').replace(/<[^>]*>/g, '').substring(0, 120);
        optionsHtml += '<option value="' + nd.id + '">' + label + '</option>';
    });

    var div = document.createElement('div');
    div.className = 'khgd-item';
    div.setAttribute('data-type', type);
    div.innerHTML = '<span class="order-badge">' + num + '</span>' +
        '<select name="' + selectName + '" class="content-select" required>' + optionsHtml + '</select>' +
        '<button type="button" class="btn-order btn-up" title="Lên"><i class="fa fa-chevron-up"></i></button>' +
        '<button type="button" class="btn-order btn-down" title="Xuống"><i class="fa fa-chevron-down"></i></button>' +
        '<button type="button" class="btn-remove" title="Xóa"><i class="fa fa-times"></i></button>';

    list.appendChild(div);
    bindRowEvents(div);
    reorder(list);
    syncDisabledOptions(list);
}

function reorder(list) {
    var items = list.querySelectorAll('.khgd-item');
    items.forEach(function(item, i) {
        item.querySelector('.order-badge').textContent = i + 1;
    });
}

function bindRowEvents(row) {
    row.querySelector('.content-select').addEventListener('change', function() {
        syncDisabledOptions(row.parentNode);
    });
    row.querySelector('.btn-up').addEventListener('click', function() {
        var list = row.parentNode;
        var prev = row.previousElementSibling;
        if (prev && prev.classList.contains('khgd-item')) {
            list.insertBefore(row, prev);
            reorder(list);
        }
    });
    row.querySelector('.btn-down').addEventListener('click', function() {
        var list = row.parentNode;
        var next = row.nextElementSibling;
        if (next && next.classList.contains('khgd-item')) {
            list.insertBefore(next, row);
            reorder(list);
        }
    });
    row.querySelector('.btn-remove').addEventListener('click', function() {
        var list = row.parentNode;
        row.remove();
        reorder(list);
        syncDisabledOptions(list);
    });
}

// Bind events on existing rows + initial sync
document.querySelectorAll('.khgd-item').forEach(function(row) {
    bindRowEvents(row);
});
document.querySelectorAll('.khgd-list').forEach(function(list) {
    syncDisabledOptions(list);
});
</script>
@endsection