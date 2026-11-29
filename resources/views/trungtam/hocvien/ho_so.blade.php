@extends("trungtam.center_sv_master")
@section("page_title", "Hồ sơ cá nhân")
@section("content")
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
.pf-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,.06);margin-bottom:16px}
.pf-hero{background:linear-gradient(135deg,#1e40af,#3b82f6);border-radius:16px;padding:32px;color:#fff;text-align:center;margin-bottom:20px;position:relative;overflow:hidden}
.pf-hero::after{content:'';position:absolute;top:-40%;right:-10%;width:200px;height:200px;background:radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);pointer-events:none}
.pf-avatar{width:88px;height:88px;border-radius:14px;background:rgba(255,255,255,.2);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;border:3px solid rgba(255,255,255,.3);overflow:hidden;object-fit:cover;margin:0 auto 12px}
.pf-row{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-radius:10px;font-size:13px;transition:background .15s}
.pf-row:hover{background:#f8fafc}
.pf-row .lbl{color:#64748b;display:flex;align-items:center;gap:6px}
.pf-row .lbl i{width:16px;color:#3b82f6}
.pf-row .val{font-weight:600;color:#1e293b}
.pf-row--program{align-items:flex-start}
.pf-program-values{display:grid;gap:5px;text-align:right}
.pf-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin-bottom:20px}
.pf-stats .st{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:14px;text-align:center}
.pf-stats .st .num{font-size:22px;font-weight:700;line-height:1}.pf-stats .st .lb{font-size:10px;color:#64748b;margin-top:4px;text-transform:uppercase}
.pf-course-list{display:grid;gap:10px}
.pf-course-item{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:14px;border:1px solid #e2e8f0;border-radius:12px;background:#fff}
.pf-course-name{font-size:13px;font-weight:700;color:#1e293b}
.pf-course-meta{margin-top:4px;font-size:11px;color:#64748b;line-height:1.5}
.pf-course-status{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700}
.pf-course-status.pending,.pf-course-status.assigned,.pf-course-status.registered{color:#1d4ed8;background:#dbeafe}
.pf-course-status.learning,.pf-course-status.completed{color:#047857;background:#d1fae5}
.pf-course-status.disabled{color:#b91c1c;background:#fee2e2}
@media(max-width:575.98px){.pf-course-item{flex-direction:column;gap:9px}.pf-course-status{align-self:flex-start}}
.pf-edit-form .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:8px 14px;font-size:13px;transition:all .2s}
.pf-edit-form .form-control:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
.pf-edit-form label{font-size:12px;font-weight:600;color:#334155;margin-bottom:4px}
.bhtt-delete-overlay{display:none;position:fixed;z-index:1080;inset:0;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.5)}
.bhtt-delete-overlay.is-visible{display:flex}
.bhtt-button{height:34px;min-height:34px;padding:0 13px;border-radius:6px;font-size:12px;font-weight:700;border:1px solid #cbd5e1;background:#fff;color:#475569;cursor:pointer;transition:all .15s}
.bhtt-button:hover{background:#f1f5f9;color:#1e293b}
.bhtt-action-danger{border-color:#1e40af;background:linear-gradient(135deg,#1e40af,#3b82f6);color:#fff}
.bhtt-action-danger:hover{background:#1d4ed8;color:#fff}
</style>

@php
    $rawAvatar = $sv->anhthe ?? $sv->avatar ?? $sv->avatar_url ?? null;
    $anhtheValid = false;
    $anhtheSrc = null;

    if (!empty($rawAvatar)) {
        $anhtheValid = true;

        if (str_starts_with($rawAvatar, 'http://') || str_starts_with($rawAvatar, 'https://')) {
            $anhtheSrc = $rawAvatar;
        } else {
            $anhtheSrc = asset(ltrim($rawAvatar, '/'));
        }
    }

    $hodem = $sv->hodem ?? '';
    $ten = $sv->ten ?? '';
    $displayName = $sv->ten_hien_thi ?? trim($hodem.' '.$ten);
    $initials = mb_strtoupper(mb_substr($ten ?: $displayName, 0, 1, 'UTF-8'));
    $phone = $sv->sdt_zalo_line ?? $sv->dienthoai ?? '';
    $genderOptions = [
        ['value' => '1', 'label' => 'Nam'],
        ['value' => '0', 'label' => 'Nữ'],
    ];
    $countryOptions = collect(['Việt Nam', 'Nhật Bản', 'Hàn Quốc', 'Đài Loan', 'Úc', 'Mỹ', 'Khác'])
        ->map(fn ($country) => ['value' => $country, 'label' => $country])
        ->all();
@endphp

<div class="pf-hero">
    @if($anhtheValid && !empty($anhtheSrc))
        <img src="{{ $anhtheSrc }}" class="pf-avatar" alt="{{ $displayName }}" onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';">
        <div class="pf-avatar" style="display:none">{{ $initials }}</div>
    @else
        <div class="pf-avatar">{{ $initials }}</div>
    @endif
    <h3 style="margin:12px 0 4px;font-weight:700;font-size:20px;color:#fff!important">{{ $displayName }}</h3>
    <p style="margin:0;opacity:.8;font-size:13px;color:#fff!important">Học viên Trung tâm · {{ $sv->masv ?? "—" }}</p>
</div>

{{-- QUICK STATS --}}
<div class="pf-stats">
    <div class="st"><div class="num" style="color:#3b82f6">{{ $registeredCourseCount ?? 0 }}</div><div class="lb">Khóa học</div></div>
    <div class="st"><div class="num" style="color:#059669">{{ $completedLessons ?? 0 }}</div><div class="lb">Bài đã học</div></div>
    <div class="st"><div class="num" style="color:#8b5cf6">{{ $quizAttempts ?? 0 }}</div><div class="lb">Lượt quiz</div></div>
    <div class="st"><div class="num" style="color:#f59e0b">{{ $certCount ?? 0 }}</div><div class="lb">Chứng chỉ</div></div>
</div>

<div id="viewSection" style="{{ $errors->any() ? 'display:none' : 'display:block' }}">
    <div class="pf-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <h5 style="margin:0;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
                <i class="fa fa-user" style="color:#3b82f6"></i> Thông tin cá nhân & Tài khoản
            </h5>
            <button type="button" onclick="toggleEditSection()" style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:11px;font-weight:600;cursor:pointer"><i class="fa fa-pencil"></i> Sửa hồ sơ</button>
        </div>
        <div style="display:grid;gap:4px">
            <div class="pf-row"><span class="lbl"><i class="fa fa-id-badge"></i> Mã sinh viên</span><span class="val">{{ $sv->masv ?? "—" }}</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-user-circle"></i> Họ đệm & Tên</span><span class="val">{{ trim(($sv->hodem ?? '').' '.($sv->ten ?? '')) ?: "—" }}</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-vcard"></i> Tên hiển thị</span><span class="val">{{ $displayName }}</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-envelope"></i> Email</span><span class="val">{{ $sv->email ?? "—" }}</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-birthday-cake"></i> Ngày sinh</span><span class="val">{{ $sv->ngaysinh ? \Carbon\Carbon::parse($sv->ngaysinh)->format('d/m/Y') : "—" }}</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-venus-mars"></i> Giới tính</span><span class="val">@if(($sv->gioitinh ?? null) !== null){{ in_array((string)$sv->gioitinh, ['1', 'Nam'], true) ? 'Nam' : 'Nữ' }}@else — @endif</span></div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-globe"></i> Quốc gia đang ở</span><span class="val">{{ $sv->quoc_gia ?? "Việt Nam" }}</span></div>
        </div>
    </div>

    <div class="pf-card">
        <h5 style="margin:0 0 14px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
            <i class="fa fa-share-alt" style="color:#059669"></i> Thông tin liên hệ & Mạng xã hội
        </h5>
        <div style="display:grid;gap:4px">
            <div class="pf-row"><span class="lbl"><i class="fa fa-phone"></i> SĐT / Zalo / Line</span><span class="val">{{ $phone ?: "—" }}</span></div>
            <div class="pf-row">
                <span class="lbl"><i class="fa fa-facebook-official"></i> Link Facebook</span>
                <span class="val">
                    @if($sv->link_facebook ?? false)
                        <a href="{{ $sv->link_facebook }}" target="_blank" style="color:#3b82f6;text-decoration:none">Xem đường dẫn <i class="fa fa-external-link"></i></a>
                    @else — @endif
                </span>
            </div>
            <div class="pf-row">
                <span class="lbl"><i class="fa fa-qrcode"></i> Link QR kết bạn</span>
                <span class="val">
                    @if($sv->link_qr_ket_ban ?? false)
                        <a href="{{ $sv->link_qr_ket_ban }}" target="_blank" style="color:#3b82f6;text-decoration:none">Xem mã QR <i class="fa fa-external-link"></i></a>
                    @else — @endif
                </span>
            </div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-map-marker"></i> Địa chỉ</span><span class="val">{{ $sv->diachi ?? "—" }}</span></div>
        </div>
    </div>

    <div class="pf-card">
        <h5 style="margin:0 0 14px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
            <i class="fa fa-graduation-cap" style="color:#8b5cf6"></i> Thông tin học tập & Quản lý bàn giao
        </h5>
        <div style="display:grid;gap:4px">
            <div class="pf-row pf-row--program">
                <span class="lbl"><i class="fa fa-sitemap"></i> Chương trình học</span>
                <span class="val pf-program-values">
                    @forelse(($learningPrograms ?? collect())->pluck('name')->filter() as $programName)
                        <span>{{ $programName }}</span>
                    @empty
                        <span>—</span>
                    @endforelse
                </span>
            </div>
            <div class="pf-row"><span class="lbl"><i class="fa fa-bar-chart"></i> Trình độ đầu vào</span><span class="val">{{ $sv->trinh_do_dau_vao ?? "—" }}</span></div>
            @if($sv->thong_tin_ban_giao ?? false)
            <div style="margin-top:8px;background:#f8fafc;border-radius:10px;padding:12px;border:1px solid #e2e8f0">
                <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:4px"><i class="fa fa-file-text-o"></i> Thông tin học viên bàn giao:</div>
                <div style="font-size:13px;color:#1e293b;white-space:pre-line">{{ $sv->thong_tin_ban_giao }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="pf-card">
        <h5 style="margin:0 0 14px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
            <i class="fa fa-book" style="color:#3b82f6"></i> Khóa học đã đăng ký
        </h5>
        <div class="pf-course-list">
            @forelse(($registeredCourses ?? collect()) as $course)
                <div class="pf-course-item">
                    <div>
                        <div class="pf-course-name">
                            {{ $course->course_name }}
                            @if(!empty($course->course_code))
                                <span style="font-weight:500;color:#64748b">({{ $course->course_code }})</span>
                            @endif
                        </div>
                        @if(($course->programs ?? collect())->isNotEmpty())
                            <div class="pf-course-meta">Chương trình: {{ $course->programs->pluck('name')->filter()->implode(', ') }}</div>
                        @endif
                        @if(($course->classes ?? collect())->isNotEmpty())
                            <div class="pf-course-meta">Lớp: {{ $course->classes->pluck('ten_lop')->filter()->implode(', ') }}</div>
                        @endif
                    </div>
                    <span class="pf-course-status {{ $course->status_key }}">{{ $course->status_label }}</span>
                </div>
            @empty
                <div style="padding:16px;text-align:center;color:#64748b;font-size:13px;border:1px dashed #cbd5e1;border-radius:12px">
                    Học viên chưa đăng ký khóa học nào.
                </div>
            @endforelse
        </div>
    </div>
</div>


<div id="editSection" style="{{ $errors->any() ? 'display:block' : 'display:none' }}">
<div class="pf-card pf-edit-form">
    <h5 style="margin:0 0 16px;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px">
        <i class="fa fa-pencil" style="color:#f59e0b"></i> Chỉnh sửa thông tin cá nhân
    </h5>

    @if($errors->any())
    <div style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:14px 20px;border-radius:12px;margin-bottom:20px;font-size:13px">
        <strong style="display:block;margin-bottom:6px"><i class="fa fa-exclamation-circle"></i> Vui lòng kiểm tra và sửa lại các thông tin chưa hợp lệ:</strong>
        <ul style="margin:0;padding-left:20px">
            @foreach($errors->all() as $err)
            <li style="margin-bottom:2px">{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form novalidate action="{{ $hvBase }}/ho-so/cap-nhat" method="POST">
        @csrf

        <div style="margin-bottom:20px;padding:16px;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;display:flex;align-items:center;gap:16px">
            <div style="position:relative">
                <div id="avatar-preview-box" style="width:72px;height:72px;border-radius:14px;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;font-weight:700;overflow:hidden;border:2px solid #bfdbfe">
                    @if($anhtheValid && !empty($anhtheSrc))
                        <img id="avatar-preview-img" src="{{ $anhtheSrc }}" style="width:100%;height:100%;object-fit:cover" onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='block';">
                        <span id="avatar-placeholder-text" style="display:none">{{ $initials }}</span>
                    @else
                        <img id="avatar-preview-img" src="" style="width:100%;height:100%;object-fit:cover;display:none">
                        <span id="avatar-placeholder-text">{{ $initials }}</span>
                    @endif
                </div>
            </div>
            <div>
                <label style="background:#fff;color:#1e40af;border:1.5px solid #cbd5e1;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;margin:0;display:inline-block">
                    <i class="fa fa-upload"></i> Chọn ảnh Avatar mới
                    <input type="file" id="inputAvatar" accept="image/*" style="display:none">
                </label>
                <input type="hidden" name="avatar_base64" id="avatar_base64">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group"><label>Họ đệm<span style="color:#ef4444">*</span></label><input type="text" name="hodem" id="inputHodem" class="form-control" value="{{ old('hodem', $sv->hodem ?? '') }}" required></div>
            <div class="form-group"><label>Tên<span style="color:#ef4444">*</span></label><input type="text" name="ten" id="inputTen" class="form-control" value="{{ old('ten', $sv->ten ?? '') }}" required></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group"><label>Tên hiển thị<span style="color:#ef4444">*</span></label><input type="text" name="ten_hien_thi" id="inputTenHienThi" class="form-control" value="{{ old('ten_hien_thi', $displayName) }}" required></div>
            <div class="form-group">
                <label>Email đăng nhập<span style="color:#ef4444">*</span></label>
                <input type="email" name="email" id="inputEmail" class="form-control" value="{{ old('email', $sv->email ?? '') }}" required>
                <div class="edura-err-text" id="err-email" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> Email không đúng định dạng (Ví dụ: hocvien@centra-edu.vn)</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
                <label>SĐT / Zalo / Line</label>
                <input type="text" name="sdt_zalo_line" id="inputPhone" class="form-control" value="{{ old('sdt_zalo_line', $phone) }}" placeholder="Ví dụ: 0912345678">
                <div class="edura-err-text" id="err-phone" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> SĐT không đúng định dạng (Ví dụ: 0912345678 - 10 chữ số)</div>
            </div>
            <div class="form-group"><label>Ngày sinh</label><input type="date" name="ngaysinh" class="form-control" value="{{ old('ngaysinh', ($sv->ngaysinh && $sv->ngaysinh !== '0000-00-00') ? \Carbon\Carbon::parse($sv->ngaysinh)->format('Y-m-d') : '') }}"></div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
                <label>Mật khẩu mới (Bỏ trống nếu giữ nguyên)</label>
                <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Nhập nếu muốn đổi (tối thiểu 6 ký tự)">
                <div class="edura-err-text" id="err-password" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> Mật khẩu phải có ít nhất 6 ký tự</div>
            </div>
            <div class="form-group">
                <label>Nhập lại mật khẩu mới</label>
                <input type="password" name="password_confirmation" id="inputPasswordConfirm" class="form-control" placeholder="Xác nhận mật khẩu mới">
                <div class="edura-err-text" id="err-password-confirm" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> Mật khẩu xác nhận không khớp</div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
                <x-center.form-select id="profileGender" name="gioitinh" label="Giới tính" :options="$genderOptions" :selected="(string) old('gioitinh', $sv->gioitinh ?? '1')" :show-placeholder="false" />
            </div>
            <div class="form-group">
                <x-center.form-select id="profileCountry" name="quoc_gia" label="Đang ở (Quốc gia)" :options="$countryOptions" :selected="old('quoc_gia', $sv->quoc_gia ?? 'Việt Nam')" :show-placeholder="false" />
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div class="form-group">
                <label>Link Facebook</label>
                <input type="url" name="link_facebook" id="inputFacebook" class="form-control" value="{{ old('link_facebook', $sv->link_facebook ?? '') }}" placeholder="https://facebook.com/username">
                <div class="edura-err-text" id="err-facebook" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> Link Facebook không hợp lệ (Ví dụ: https://facebook.com/username)</div>
            </div>
            <div class="form-group">
                <label>Link mã QR kết bạn</label>
                <input type="url" name="link_qr_ket_ban" id="inputQr" class="form-control" value="{{ old('link_qr_ket_ban', $sv->link_qr_ket_ban ?? '') }}" placeholder="https://...">
                <div class="edura-err-text" id="err-qr" style="display:none;color:#dc2626;font-size:11px;font-weight:600;margin-top:3px"><i class="fa fa-exclamation-triangle"></i> Link QR kết bạn phải là URL hợp lệ (Ví dụ: https://...)</div>
            </div>
        </div>

        <div class="form-group"><label>Địa chỉ</label><input type="text" name="diachi" class="form-control" value="{{ old('diachi', $sv->diachi ?? '') }}"></div>

        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px">
            <button type="button" onclick="toggleEditSection()" style="background:#f1f5f9;color:#64748b;border:none;border-radius:10px;padding:8px 20px;font-size:13px;cursor:pointer">Huỷ</button>
            <button type="submit" style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;border:none;border-radius:10px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer"><i class="fa fa-save"></i> Lưu thay đổi</button>
        </div>
    </form>
</div>
</div>

<div id="crop-avatar-modal" class="bhtt-delete-overlay">
    <div style="width:min(100%,520px);background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,0,0,.22)">
        <div style="background:linear-gradient(135deg,#1e40af,#3b82f6);color:#fff;padding:16px 20px;display:flex;justify-content:space-between;align-items:center">
            <h4 style="margin:0;font-size:15px;font-weight:700;color:#fff"><i class="fa fa-crop"></i> Cắt ảnh Avatar học viên</h4>
            <button type="button" id="btn-cancel-crop-x" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;line-height:1">&times;</button>
        </div>
        <div style="padding:20px;text-align:center">
            <div style="max-height:360px;overflow:hidden;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0">
                <img id="image-to-crop" style="max-width:100%;display:block">
            </div>
        </div>
        <div style="padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px">
            <button type="button" id="btn-cancel-crop" class="bhtt-button">Hủy bỏ</button>
            <button type="button" id="btn-save-crop" class="bhtt-button bhtt-action-danger"><i class="fa fa-check"></i> Cắt & Sử dụng ảnh</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
function toggleEditSection() {
    let viewSec = document.getElementById('viewSection');
    let editSec = document.getElementById('editSection');

    if (viewSec && editSec) {
        if (editSec.style.display === 'none') {
            editSec.style.display = 'block';
            viewSec.style.display = 'none';
        } else {
            editSec.style.display = 'none';
            viewSec.style.display = 'block';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    let hodemInput = document.querySelector('input[name="hodem"]');
    let tenInput = document.querySelector('input[name="ten"]');
    let tenHienThiInput = document.querySelector('input[name="ten_hien_thi"]');

    if (hodemInput && tenInput && tenHienThiInput) {
        let autoVal = (hodemInput.value.trim() + ' ' + tenInput.value.trim()).trim();
        let isCustomized = tenHienThiInput.value.trim() !== '' && tenHienThiInput.value.trim() !== autoVal;

        tenHienThiInput.addEventListener('input', function () {
            let currentAuto = (hodemInput.value.trim() + ' ' + tenInput.value.trim()).trim();
            isCustomized = tenHienThiInput.value.trim() !== '' && tenHienThiInput.value.trim() !== currentAuto;
        });

        function updateDisplayName() {
            if (!isCustomized) {
                let hodem = hodemInput.value.trim();
                let ten = tenInput.value.trim();
                let combined = (hodem + ' ' + ten).trim();
                tenHienThiInput.value = combined;
            }
        }

        hodemInput.addEventListener('input', updateDisplayName);
        tenInput.addEventListener('input', updateDisplayName);
    }

    let emailInput = document.querySelector('input[name="email"]');
    let errEmail = document.getElementById('err-email');
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function validateEmailField() {
        if (!emailInput) return true;

        let val = emailInput.value.trim();

        if (val !== '' && !emailRegex.test(val)) {
            if (errEmail) errEmail.style.display = 'block';

            emailInput.style.borderColor = '#ef4444';

            return false;
        } else {
            if (errEmail) errEmail.style.display = 'none';

            emailInput.style.borderColor = '#e2e8f0';

            return true;
        }
    }

    if (emailInput) {
        emailInput.addEventListener('blur', validateEmailField);
    }


    let pwdInput = document.querySelector('input[name="password"]');
    let pwdConfirmInput = document.querySelector('input[name="password_confirmation"]');
    let errPwd = document.getElementById('err-password');
    let errPwdConfirm = document.getElementById('err-password-confirm');

    function validatePasswordField() {
        if (!pwdInput) return true;

        let val = pwdInput.value;

        if (val !== '' && val.length < 6) {
            if (errPwd) errPwd.style.display = 'block';

            pwdInput.style.borderColor = '#ef4444';

            return false;
        } else {
            if (errPwd) errPwd.style.display = 'none';

            pwdInput.style.borderColor = '#e2e8f0';

            return true;
        }
    }

    function validatePasswordConfirmField() {
        if (!pwdConfirmInput || !pwdInput) return true;

        let pVal = pwdInput.value;
        let cVal = pwdConfirmInput.value;

        if (pVal !== '' && cVal !== '' && pVal !== cVal) {
            if (errPwdConfirm) errPwdConfirm.style.display = 'block';

            pwdConfirmInput.style.borderColor = '#ef4444';

            return false;
        } else {
            if (errPwdConfirm) errPwdConfirm.style.display = 'none';

            pwdConfirmInput.style.borderColor = '#e2e8f0';

            return true;
        }
    }

    if (pwdInput) pwdInput.addEventListener('blur', validatePasswordField);

    if (pwdConfirmInput) pwdConfirmInput.addEventListener('blur', validatePasswordConfirmField);

    let inputAvatar = document.getElementById('inputAvatar');
    let cropModal = document.getElementById('crop-avatar-modal');
    let imageToCrop = document.getElementById('image-to-crop');
    let btnSaveCrop = document.getElementById('btn-save-crop');
    let btnCancelCrop = document.getElementById('btn-cancel-crop');
    let btnCancelCropX = document.getElementById('btn-cancel-crop-x');
    let avatarPreviewImg = document.getElementById('avatar-preview-img');
    let avatarPlaceholderText = document.getElementById('avatar-placeholder-text');
    let avatarBase64Input = document.getElementById('avatar_base64');
    let cropper = null;

    if (inputAvatar) {
        inputAvatar.addEventListener('change', function (e) {
            let files = e.target.files;

            if (files && files.length > 0) {
                let file = files[0];
                let reader = new FileReader();

                reader.onload = function (evt) {
                    imageToCrop.src = evt.target.result;
                    if (cropModal) cropModal.classList.add('is-visible');

                    if (cropper) {
                        cropper.destroy();
                    }

                    setTimeout(function () {
                        cropper = new Cropper(imageToCrop, {
                            aspectRatio: 1,
                            viewMode: 1,
                            background: false,
                            autoCropArea: 0.9
                        });
                    }, 150);
                };

                reader.readAsDataURL(file);
                inputAvatar.value = '';
            }
        });
    }

    function closeCropModal() {
        if (cropModal) cropModal.classList.remove('is-visible');

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    if (btnCancelCrop) btnCancelCrop.addEventListener('click', closeCropModal);

    if (btnCancelCropX) btnCancelCropX.addEventListener('click', closeCropModal);

    if (btnSaveCrop) {
        btnSaveCrop.addEventListener('click', function () {
            if (!cropper) return;

            let canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300
            });

            let base64data = canvas.toDataURL('image/png');

            if (avatarBase64Input) avatarBase64Input.value = base64data;

            if (avatarPreviewImg) {
                avatarPreviewImg.src = base64data;
                avatarPreviewImg.style.display = 'block';
            }

            if (avatarPlaceholderText) avatarPlaceholderText.style.display = 'none';

            closeCropModal();
        });
    }


    let profileForm = document.querySelector('#editSection form');

    if (profileForm) {
        let phoneInput = document.getElementById('inputPhone');
        let fbInput = document.getElementById('inputFacebook');
        let qrInput = document.getElementById('inputQr');
        let pwdInput = document.getElementById('inputPassword');
        let pwdConfirmInput = document.getElementById('inputPasswordConfirm');

        let errPhone = document.getElementById('err-phone');
        let errFb = document.getElementById('err-facebook');
        let errQr = document.getElementById('err-qr');
        let errPwd = document.getElementById('err-password');
        let errPwdConfirm = document.getElementById('err-password-confirm');

        profileForm.addEventListener('submit', function(e) {
            let hasErr = false;

            if (errPhone) errPhone.style.display = 'none';

            if (errFb) errFb.style.display = 'none';

            if (errQr) errQr.style.display = 'none';

            if (errPwd) errPwd.style.display = 'none';

            if (errPwdConfirm) errPwdConfirm.style.display = 'none';

            if (phoneInput) phoneInput.style.borderColor = '#cbd5e1';

            if (fbInput) fbInput.style.borderColor = '#cbd5e1';

            if (qrInput) qrInput.style.borderColor = '#cbd5e1';

            if (pwdInput) pwdInput.style.borderColor = '#cbd5e1';

            if (pwdConfirmInput) pwdConfirmInput.style.borderColor = '#cbd5e1';

            if (phoneInput && phoneInput.value.trim() !== '') {
                let phoneRegex = /^0[35789][0-9]{8}$/;

                if (!phoneRegex.test(phoneInput.value.trim())) {
                    hasErr = true;

                    if (errPhone) errPhone.style.display = 'block';
                    phoneInput.style.borderColor = '#ef4444';
                }
            }

            if (fbInput && fbInput.value.trim() !== '') {
                let fbRegex = /^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i;

                if (!fbRegex.test(fbInput.value.trim())) {
                    hasErr = true;
                    if (errFb) errFb.style.display = 'block';
                    fbInput.style.borderColor = '#ef4444';
                }
            }

            if (qrInput && qrInput.value.trim() !== '') {
                try {
                    new URL(qrInput.value.trim());
                } catch (_) {
                    hasErr = true;

                    if (errQr) errQr.style.display = 'block';
                    qrInput.style.borderColor = '#ef4444';
                }
            }

            if (pwdInput && pwdInput.value !== '') {
                if (pwdInput.value.length < 6) {
                    hasErr = true;

                    if (errPwd) errPwd.style.display = 'block';
                    pwdInput.style.borderColor = '#ef4444';
                }

                if (pwdConfirmInput && pwdInput.value !== pwdConfirmInput.value) {
                    hasErr = true;

                    if (errPwdConfirm) errPwdConfirm.style.display = 'block';

                    pwdConfirmInput.style.borderColor = '#ef4444';
                }
            }

            if (hasErr) {
                e.preventDefault();
            }
        });
    }
});
</script>

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    let viewSec = document.getElementById('viewSection');
    let editSec = document.getElementById('editSection');

    if (viewSec && editSec) {
        viewSec.style.display = 'none';
        editSec.style.display = 'block';
    }
});
</script>
@endif
@endsection

