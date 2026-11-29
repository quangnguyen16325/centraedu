@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')

<style>
.cert-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    border: 1px solid #e2e8f0;
    padding: 32px;
    max-width: 800px;
    margin: 0 auto 40px;
}
.form-group {
    margin-bottom: 24px;
}
.form-group label {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}
.form-group label i {
    color: var(--primary-color, #1E3A8A);
}
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 14px;
    color: #1e293b;
    background: #fff;
    transition: all 0.2s;
    box-sizing: border-box;
}
.form-control:focus {
    border-color: #cbd5e1 !important;
    background-color: #f8fafc !important;
    box-shadow: 0 0 0 3px rgba(203, 213, 225, 0.4) !important;
    outline: none !important;
}
.btn-submit {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff;
    border: none;
    padding: 12px 26px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
    transition: all 0.2s;
}
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(30, 58, 138, 0.3);
    color: #fff;
}
.btn-cancel {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s;
}
.btn-cancel:hover {
    background: #e2e8f0;
    color: #1e293b;
    text-decoration: none;
}
.class-checkbox-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.2s;
}
.class-checkbox-item:hover {
    background: #fff;
    border-color: #cbd5e1;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.class-checkbox-item input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: var(--primary-color, #1E3A8A);
}
@media (max-width: 767px) {
    .btn-submit,
    .btn-cancel {
        justify-content: center;
        width: 100%;
    }
    .cert-card {
        margin-bottom: 24px;
        padding: 18px;
    }
    .class-checkbox-item {
        align-items: flex-start;
        padding: 12px;
    }
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Tạo yêu cầu bảo lưu"
        description="Trung tâm đào tạo · Quản lý học viên và bảo lưu lớp học phần."
        icon="fa-pause-circle"
        action-url="/admincp/center/bao-luu"
        action-label="Quay lại danh sách"
        action-icon="fa-arrow-left"
    />

    <div class="cert-card">
        @if(session('error_message'))
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:24px;font-size:14px">
                <i class="fa fa-exclamation-triangle"></i> {{ session('error_message') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:24px;font-size:14px">
                <div style="font-weight:600;margin-bottom:4px"><i class="fa fa-exclamation-triangle"></i> Vui lòng kiểm tra lại thông tin nhập:</div>
                <ul style="margin:0;padding-left:20px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/admincp/center/bao-luu/them" method="POST" id="reservation_form">
            @csrf
            <div class="form-group" style="position:relative">
                <label><i class="fa fa-user"></i> Học viên *</label>
                <input type="text" id="masv_search" class="form-control" required
                    placeholder="Bấm hoặc gõ mã, họ tên học viên để tìm kiếm và chọn..."
                    autocomplete="off"
                    value="{{ old('masv') }}">
                <input type="hidden" name="masv" id="masv_hidden" value="{{ old('masv') }}">
                <div id="masv_dropdown" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:12px;box-shadow:0 12px 28px rgba(0,0,0,0.12);z-index:999;max-height:260px;overflow-y:auto;margin-top:4px"></div>
                @error('masv')
                    <span style="color:#ef4444;font-size:12px">{{ $message }}</span>
                @enderror
                <div id="masv_selected_info" style="display:none;margin-top:10px;padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;font-size:14px;color:#065f46"></div>
            </div>

            <div class="form-group">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <label style="margin-bottom:0"><i class="fa fa-graduation-cap"></i> Các lớp học viên đang theo học (có thể chọn nhiều lớp) *</label>
                    <div id="class_actions" style="display:none;font-size:13px">
                        <a href="javascript:void(0)" id="btn_select_all" style="color:var(--primary-color, #1E3A8A);text-decoration:none;font-weight:600;margin-right:14px">Chọn tất cả</a>
                        <a href="javascript:void(0)" id="btn_deselect_all" style="color:#64748b;text-decoration:none">Bỏ chọn</a>
                    </div>
                </div>
                <div id="classes_container" style="min-height:60px;border:1px dashed #cbd5e1;border-radius:12px;padding:20px;background:#f8fafc;color:#64748b;font-size:14px;text-align:center">
                    <i class="fa fa-arrow-up" style="display:block;font-size:18px;margin-bottom:6px;opacity:0.6"></i>
                    Vui lòng chọn học viên ở ô phía trên để hiển thị các lớp đang theo học...
                </div>
                @error('center_lhp_ids')
                    <span style="color:#ef4444;font-size:12px;display:block;margin-top:6px">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fa fa-pencil-square-o"></i> Lý do bảo lưu *</label>
                <textarea name="ly_do" class="form-control" rows="3" required placeholder="VD: Bận công tác đột xuất, lý do sức khoẻ...">{{ old('ly_do') }}</textarea>
            </div>

            <div style="display:flex;gap:20px;flex-wrap:wrap">
                <div class="form-group" style="flex:1;min-width:200px">
                    <label><i class="fa fa-calendar-plus-o"></i> Ngày bắt đầu bảo lưu *</label>
                    <input type="date" name="ngay_bat_dau" class="form-control" required value="{{ old('ngay_bat_dau') }}">
                    @error('ngay_bat_dau')
                        <span style="color:#ef4444;font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group" style="flex:1;min-width:200px">
                    <label><i class="fa fa-calendar-check-o"></i> Ngày kết thúc bảo lưu *</label>
                    <input type="date" name="ngay_ket_thuc" class="form-control" required value="{{ old('ngay_ket_thuc') }}">
                    @error('ngay_ket_thuc')
                        <span style="color:#ef4444;font-size:12px">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label><i class="fa fa-sticky-note-o"></i> Ghi chú thêm</label>
                <input type="text" name="ghi_chu" class="form-control" placeholder="Nhập ghi chú thêm nếu có..." value="{{ old('ghi_chu') }}">
            </div>

            <div style="margin-top: 32px;padding-top:24px;border-top:1px solid #f1f5f9;display:flex;gap:12px">
                <button type="submit" class="btn btn-submit"><i class="fa fa-check-circle"></i> Tạo yêu cầu bảo lưu</button>
                <a href="/admincp/center/bao-luu" class="btn btn-cancel"><i class="fa fa-times"></i> Huỷ</a>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const input          = document.getElementById('masv_search');
    const hidden         = document.getElementById('masv_hidden');
    const dropdown       = document.getElementById('masv_dropdown');
    const info           = document.getElementById('masv_selected_info');
    const classContainer = document.getElementById('classes_container');
    const classActions   = document.getElementById('class_actions');
    const btnSelectAll   = document.getElementById('btn_select_all');
    const btnDeselectAll = document.getElementById('btn_deselect_all');
    let timer            = null;

    function closeDropdown() {
        dropdown.style.display = 'none';
        dropdown.innerHTML = '';
    }

    function loadStudentClasses(masv) {
        classContainer.innerHTML = '<div style="color:#64748b;padding:12px"><i class="fa fa-spinner fa-spin"></i> Đang kiểm tra các lớp học phần học viên theo học...</div>';
        classActions.style.display = 'none';

        fetch('/admincp/center/bao-luu/hoc-vien/classes?masv=' + encodeURIComponent(masv))
            .then(r => r.json())
            .then(function (data) {
                if (!data || !data.length) {
                    classContainer.innerHTML = '<div style="color:#ef4444;padding:12px;background:#fef2f2;border-radius:8px">⚠ Học viên này hiện không có lớp học phần nào đang theo học (trạng thái active=0).</div>';
                    return;
                }

                let html = '';

                data.forEach(function (cls) {
                    html += '<label class="class-checkbox-item">'
                        + '<input type="checkbox" name="center_lhp_ids[]" value="' + cls.id + '">'
                        + '<div>'
                        + '<div style="font-weight:600;color:#0f172a;font-size:15px">' + cls.ten_lop + '</div>'
                        + (cls.ma_lop ? '<div style="font-size:13px;color:#64748b;margin-top:2px">' + cls.ma_lop + '</div>' : '')
                        + '</div>'
                        + '</label>';
                });

                classContainer.innerHTML = html;

                if (data.length > 1) {
                    classActions.style.display = 'block';
                }
            })
            .catch(function () {
                classContainer.innerHTML = '<div style="color:#ef4444;padding:12px">Lỗi tải danh sách lớp học. Vui lòng thử lại.</div>';
            });
    }

    function selectStudent(masv, hodem, ten) {
        input.value  = masv;
        hidden.value = masv;
        info.style.display = 'block';
        info.innerHTML = '✓ Đã chọn học viên: <strong style="font-size:15px">' + hodem + ' ' + ten + '</strong> &nbsp;·&nbsp; <code style="background:#dcfce7;padding:3px 8px;border-radius:6px;font-weight:700">' + masv + '</code>';
        closeDropdown();
        loadStudentClasses(masv);
    }

    function loadStudents() {
        const q = input.value.trim();

        fetch('/admincp/center/bao-luu/hoc-vien/search?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(function (data) {
                if (!data.length) {
                    dropdown.innerHTML = '<div style="padding:12px 16px;color:#94a3b8;font-size:14px">Không tìm thấy học viên nào phù hợp</div>';
                    dropdown.style.display = 'block';

                    return;
                }

                let html = '';

                data.forEach(function (sv) {
                    html += '<div class="sv-item" data-masv="' + sv.masv + '" data-hodem="' + sv.hodem + '" data-ten="' + sv.ten + '" '
                        + 'style="padding:12px 16px;cursor:pointer;border-bottom:1px solid #f1f5f9;font-size:14px;display:flex;align-items:center;gap:12px">'
                        + '<code style="background:#f1f5f9;color:#334155;padding:3px 8px;border-radius:6px;font-size:12px;font-weight:700;flex-shrink:0">' + sv.masv + '</code>'
                        + '<span style="color:#1e293b;font-weight:500">' + sv.hodem + ' ' + sv.ten + '</span>'
                        + '</div>';
                });

                dropdown.innerHTML = html;
                dropdown.style.display = 'block';

                dropdown.querySelectorAll('.sv-item').forEach(function (el) {
                    el.addEventListener('mouseenter', function () { this.style.background = '#f8fafc'; });
                    el.addEventListener('mouseleave', function () { this.style.background = ''; });
                    el.addEventListener('click', function () {
                        selectStudent(this.dataset.masv, this.dataset.hodem, this.dataset.ten);
                    });
                });
            });
    }

    input.addEventListener('focus', function () { loadStudents(); });
    input.addEventListener('click', function () { loadStudents(); });

    input.addEventListener('input', function () {
        const q = this.value.trim();
        hidden.value = q;
        info.style.display = 'none';
        clearTimeout(timer);
        timer = setTimeout(function () { loadStudents(); }, 200);
    });

    if (btnSelectAll) {
        btnSelectAll.addEventListener('click', function () {
            classContainer.querySelectorAll('input[type="checkbox"]').forEach(ch => ch.checked = true);
        });
    }

    if (btnDeselectAll) {
        btnDeselectAll.addEventListener('click', function () {
            classContainer.querySelectorAll('input[type="checkbox"]').forEach(ch => ch.checked = false);
        });
    }

    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) closeDropdown();
    });

    const oldMasv = hidden.value.trim();

    if (oldMasv) {
        loadStudentClasses(oldMasv);
    }
}());
</script>
@stop
