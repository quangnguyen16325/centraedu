@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.cert-filter {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #cbd5e1;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}
.cert-filter-form {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-filter-item {
    flex: 1;
    min-width: 200px;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    height: 42px !important;
}
.cert-filter-item.search-item {
    flex: 1.5;
    min-width: 240px;
}
.cert-filter-btn-group {
    display: flex !important;
    gap: 8px !important;
    align-items: center !important;
    height: 42px !important;
    margin: 0 !important;
    padding: 0 !important;
}
.cert-form-control {
    width: 100%;
    height: 42px !important;
    line-height: normal !important;
    padding: 0 14px !important;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    color: #1e293b;
    background-color: #f8fafc;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    margin: 0 !important;
    vertical-align: middle !important;
    outline: none;
}
.cert-form-control:focus {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    box-shadow: 0 0 0 3px rgba(203, 213, 225, 0.4) !important;
    outline: none !important;
}
.cert-input-group {
    position: relative;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    height: 42px !important;
    margin: 0 !important;
}
.cert-input-group i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    z-index: 2;
}
.cert-input-group .cert-form-control {
    padding-left: 36px !important;
}
.cert-btn-filter {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 20px !important;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    color: #fff !important;
    border: none !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb), 0.2);
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
}
.cert-btn-filter:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(var(--primary-rgb), 0.3);
    color: #fff !important;
}
.cert-btn-reset {
    height: 42px !important;
    line-height: normal !important;
    padding: 0 16px !important;
    background: #f1f5f9;
    color: #64748b !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    text-decoration: none !important;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    white-space: nowrap;
    margin: 0 !important;
    vertical-align: middle !important;
}
.cert-btn-reset:hover {
    background: #e2e8f0;
    color: #334155 !important;
    border-color: #cbd5e1 !important;
}
.ph-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    padding: 0;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}
.ph-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}
.ph-table th {
    padding: 16px 20px;
    font-size: 11px;
    color: #475569;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: linear-gradient(to right, #f8fafc, #f1f5f9);
    border-bottom: 2px solid #e2e8f0;
}
.ph-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #cbd5e1;
    color: #1e293b;
    font-weight: 500;
    vertical-align: middle;
}
.ph-table tr:hover td {
    background: rgba(var(--primary-rgb), 0.04) !important;
}
.ph-table tr:last-child td {
    border-bottom: none;
}
.ph-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ph-badge-cha_me { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.ph-badge-ong_ba { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
.ph-badge-giam_ho { background: #f3e8ff; color: #7c3aed; border: 1px solid #d8b4fe; }

.cert-btn-action {
    width: 32px !important;
    height: 32px !important;
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 8px !important;
    cursor: pointer;
    font-size: 13px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease;
    box-sizing: border-box !important;
    outline: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    line-height: normal !important;
    vertical-align: middle !important;
}
.cert-btn-delete {
    background: #fef2f2;
    color: #ef4444 !important;
    border: 1px solid #fecaca;
}
.cert-btn-delete:hover {
    background: #fee2e2;
    color: #b91c1c !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.1);
}

.ph-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, .6);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}
.ph-modal {
    background: #fff;
    border-radius: 18px;
    padding: 28px;
    max-width: 500px;
    width: 92%;
    max-height: 80vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    animation: phSlideUp .3s ease;
    border: 1px solid #cbd5e1;
}
@keyframes phSlideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: none; }
}
.ph-modal .form-control {
    border-radius: 10px !important;
    padding: 10px 14px !important;
    height: auto !important;
    border: 1px solid #cbd5e1;
    transition: all 0.2s ease-in-out;
    font-size: 13.5px;
}
.ph-modal .form-control:focus,
.ph-modal input:focus,
.ph-modal textarea:focus,
.ph-modal select:focus {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    box-shadow: 0 0 0 3px rgba(203, 213, 225, 0.4) !important;
    outline: none !important;
}

.ph-modal, .ph-modal *, .ph-modal div {
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 transparent !important;
}
.ph-modal::-webkit-scrollbar, .ph-modal *::-webkit-scrollbar {
    width: 6px !important;
    height: 6px !important;
}
.ph-modal::-webkit-scrollbar-track, .ph-modal *::-webkit-scrollbar-track {
    background: transparent !important;
}
.ph-modal::-webkit-scrollbar-thumb, .ph-modal *::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 6px !important;
}
.ph-modal::-webkit-scrollbar-thumb:hover, .ph-modal *::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}
.ph-modal-submit {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
    transition: all 0.2s ease;
    margin-top: 10px;
}
.file-dropzone-box {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 24px 16px;
    background: #f8fafc;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-bottom: 16px;
}
.file-dropzone-box:hover {
    border-color: var(--primary-color, #1E3A8A);
    background: #fff;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.06);
}
.file-dropzone-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
    color: var(--primary-color, #1E3A8A);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 10px;
}
.file-dropzone-text strong {
    display: block;
    font-size: 14px;
    color: #1e293b;
    margin-bottom: 4px;
}
.file-dropzone-text span {
    font-size: 12px;
    color: #64748b;
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Quản lý Phụ huynh"
        description="Quản lý thông tin phụ huynh liên kết với học viên."
        icon="fa-users"
    >
        <x-slot name="actions">
            <button type="button" class="center-page-header-btn" onclick="document.getElementById('importModal').style.display='flex'">
                <i class="fa fa-upload" aria-hidden="true"></i>
                <span>Import CSV</span>
            </button>
            <button type="button" class="center-page-header-btn" onclick="document.getElementById('addModal').style.display='flex'">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Thêm PH</span>
            </button>
            <a href="/admincp/center/thong-bao" class="center-page-header-btn">
                <i class="fa fa-bell" aria-hidden="true"></i>
                <span>Thông báo</span>
            </a>
        </x-slot>
    </x-center.page-header>

    @if(session('flash_message'))
    <div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div>
    @endif

    {{-- Search --}}
    <div class="cert-filter">
        <form method="GET" class="cert-filter-form">
            <div class="cert-filter-item search-item">
                <div class="cert-input-group">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" class="cert-form-control" placeholder="Tìm theo họ tên phụ huynh, học viên, email, SĐT...">
                </div>
            </div>
            <div class="cert-filter-btn-group">
                <button type="submit" class="cert-btn-filter"><i class="fa fa-filter"></i> Lọc</button>
                @if(request('search'))
                    <a href="/admincp/center/phu-huynh" class="cert-btn-reset"><i class="fa fa-refresh"></i> Đặt lại</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="ph-card">
        @if($parents->isEmpty())
        <div style="text-align:center;padding:80px 0;color:#94a3b8">
            <i class="fa fa-users" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
            Chưa có phụ huynh nào. Hãy thêm bằng form hoặc import CSV.
        </div>
        @else
        <table class="ph-table">
            <thead>
            <tr>
                <th style="width: 5%">#</th>
                <th style="width: 20%">Họ tên PH</th>
                <th style="width: 15%">Quan hệ</th>
                <th style="width: 12%">Mã SV</th>
                <th style="width: 18%">Tên HV</th>
                <th style="width: 15%">Email</th>
                <th style="width: 10%">SĐT</th>
                <th style="text-align:center; width: 5%">Zalo</th>
                <th style="text-align:center; width: 5%"></th>
            </tr>
            </thead>
            <tbody>
            @foreach($parents as $i => $ph)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $ph->ho_ten }}</strong></td>
                <td>
                    <span class="ph-badge ph-badge-{{ $ph->moi_quan_he }}">
                        @if($ph->moi_quan_he == 'cha_me') 👨‍👩‍👦 Cha/Mẹ @elseif($ph->moi_quan_he == 'ong_ba') 👴 Ông/Bà @else 🤝 Giám hộ @endif
                    </span>
                </td>
                <td><code>{{ $ph->masv }}</code></td>
                <td>{{ $ph->ten_hoc_vien ?? '—' }}</td>
                <td>{{ $ph->email ?? '—' }}</td>
                <td>{{ $ph->dien_thoai ?? '—' }}</td>
                <td style="text-align:center">{{ $ph->zalo_uid ? '✅' : '—' }}</td>
                <td style="text-align:center; white-space:nowrap">
                    <form action="/admincp/center/phu-huynh/{{ $ph->id }}/xoa" method="POST" style="margin:0;display:inline-flex" onsubmit="return confirm('Xóa phụ huynh này?')">
                        @csrf
                        <button type="submit" class="cert-btn-action cert-btn-delete" title="Xóa phụ huynh">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div id="addModal" class="ph-modal-overlay" onclick="if(event.target===this)this.style.display='none'">
<div class="ph-modal">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h4 style="margin:0;font-weight:700"><i class="fa fa-user-plus" style="color:var(--primary-color)"></i> Thêm phụ huynh</h4>
        <button onclick="document.getElementById('addModal').style.display='none'" style="background:none;border:none;font-size:26px;cursor:pointer;color:#94a3b8;line-height:1;transition:color 0.2s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#94a3b8'">&times;</button>
    </div>
    <form action="/admincp/center/phu-huynh/them" method="POST">
        @csrf
        @php
            $studentSelectOptions = $students->map(function($sv) {
                return ['value' => $sv->masv, 'label' => $sv->masv . ' — ' . $sv->hoten];
            })->toArray();
        @endphp
        <div class="form-group" style="margin-bottom:16px">
            <label style="font-weight:600;font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Học viên <span style="color:#ef4444">*</span></label>
            <x-center.form-select
                id="add_ph_masv"
                name="masv"
                :options="$studentSelectOptions"
                placeholder="-- Chọn học viên --"
                :required="true"
            />
        </div>
        <div class="form-group" style="margin-bottom:16px">
            <label style="font-weight:600;font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Họ tên phụ huynh <span style="color:#ef4444">*</span></label>
            <input type="text" name="ho_ten" class="form-control" required placeholder="Nguyễn Văn A">
        </div>
        <div class="form-group" style="margin-bottom:16px">
            <label style="font-weight:600;font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px">Quan hệ</label>
            <x-center.form-select
                id="add_ph_moi_quan_he"
                name="moi_quan_he"
                :options="$relationOptions"
                selected="cha_me"
            />
        </div>
        <div style="display:flex;gap:12px">
            <div class="form-group" style="flex:1">
                <label style="font-weight:600;font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.5px">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com">
            </div>
            <div class="form-group" style="flex:1">
                <label style="font-weight:600;font-size:12px;color:#475569;text-transform:uppercase;letter-spacing:.5px">Số điện thoại</label>
                <input type="text" name="dien_thoai" class="form-control" placeholder="0901234567">
            </div>
        </div>
        <button type="submit" class="ph-modal-submit">
            <i class="fa fa-plus"></i> Thêm phụ huynh
        </button>
    </form>
</div>
</div>

{{-- Import Modal --}}
<div id="importModal" class="ph-modal-overlay" onclick="if(event.target===this)this.style.display='none'">
<div class="ph-modal">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h4 style="margin:0;font-weight:700"><i class="fa fa-upload" style="color:var(--primary-color)"></i> Import CSV</h4>
        <button onclick="document.getElementById('importModal').style.display='none'" style="background:none;border:none;font-size:26px;cursor:pointer;color:#94a3b8;line-height:1;transition:color 0.2s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#94a3b8'">&times;</button>
    </div>
    <div style="background:#f8fafc;border-radius:10px;padding:14px;font-size:12px;color:#64748b;margin-bottom:16px;line-height:1.7;border:1px solid #cbd5e1">
        <strong>Format CSV:</strong><br>
        <code style="background:#e2e8f0;padding:2px 6px;border-radius:4px;color:#1e293b;font-weight:600">masv, ho_ten, moi_quan_he, email, dien_thoai</code><br>
        Dòng đầu tiên là header (sẽ được bỏ qua).
    </div>
    <form action="/admincp/center/phu-huynh/import" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="file-dropzone-box" onclick="document.getElementById('ph_csv_file').click()">
            <input type="file" id="ph_csv_file" name="file" accept=".csv,.txt" required style="display:none" onchange="updatePhFileName(this)">
            <div class="file-dropzone-icon">
                <i class="fa fa-cloud-upload"></i>
            </div>
            <div class="file-dropzone-text" id="ph_file_label_text">
                <strong>Tải lên tệp CSV</strong>
                <span>Kéo thả file vào đây hoặc bấm để chọn tệp (.csv, .txt)</span>
            </div>
        </div>
        <button type="submit" class="ph-modal-submit" style="margin-top: 10px;">
            <i class="fa fa-upload"></i> Import
        </button>
    </form>
</div>
</div>

<script>
function updatePhFileName(input) {
    const labelText = document.getElementById('ph_file_label_text');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        labelText.innerHTML = '<strong style="color:var(--primary-color,#1E3A8A)"><i class="fa fa-file-text-o"></i> ' + file.name + '</strong>'
            + '<span style="color:#047857;font-weight:600">✓ Tệp đã được chọn (' + (file.size / 1024).toFixed(1) + ' KB)</span>';
    }
}
</script>
@endsection
