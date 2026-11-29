@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Thêm học viên mới - Edura')
@section('hide_top_errors', true)

@section('content')
<div class="bhtt-container bhtt-fade-in">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
.edura-hv-wrap{font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1e293b}
.edura-hv-wrap .center-page-header{margin-bottom:24px!important}
.edura-card{background:#fff;border-radius:18px;border:1px solid #e2e8f0;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.03);margin-bottom:20px;transition:all .2s ease}
.edura-card:hover{border-color:#cbd5e1;box-shadow:0 6px 24px rgba(15,23,42,.06)}
.edura-sec-title{font-size:14.5px;font-weight:700;color:#0f172a;margin-bottom:18px;padding-bottom:10px;border-bottom:1.5px solid #f1f5f9;display:flex;align-items:center;gap:8px}
.edura-sec-title i{font-size:16px;color:var(--primary-color,#8b1e1e)}
.edura-fg{margin-bottom:16px}
.edura-fg label{font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;display:block;line-height:1.2}
.edura-fg label .req{color:#ef4444;margin-left:2px;font-weight:700}
.edura-fg .form-control{border-radius:10px!important;border:1px solid #cbd5e1!important;padding:0 14px!important;font-size:13px!important;font-weight:600!important;color:#334155!important;width:100%!important;transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease!important;background:#fff!important;height:42px!important;min-height:42px!important;line-height:42px!important;box-sizing:border-box!important;box-shadow:none!important}
.edura-fg textarea.form-control{height:auto!important;min-height:84px!important;line-height:1.5!important;padding:10px 14px!important;resize:vertical!important}
.edura-fg .form-control:hover{border-color:#94a3b8!important}
.edura-fg .form-control:focus{background:#fff!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important;outline:none!important}
.edura-fg .form-control[disabled],.edura-fg .form-control[readonly]{background:#f8fafc!important;color:#64748b!important;font-weight:600!important;border-color:#cbd5e1!important;cursor:not-allowed!important}
.edura-fg .form-control::placeholder{color:#94a3b8!important;font-weight:400!important;opacity:1!important}
.edura-fg .center-form-select{width:100%}
.edura-fg .center-form-select__button{width:100%;height:42px;border-radius:10px}
.edura-fg select.form-control{appearance:none;-webkit-appearance:none;border-radius:10px!important;border:1px solid #cbd5e1!important;height:42px!important;font-size:13px!important;color:#334155!important;font-weight:600!important;padding:0 42px 0 14px!important;background-color:#fff!important}
.edura-fg select.form-control:focus{background:#fff!important;border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important}
.edura-hv-wrap .center-form-select__button:focus,
.edura-hv-wrap .center-form-select.is-open .center-form-select__button,
.edura-hv-wrap .center-form-date input:focus,
.edura-hv-wrap .center-form-date .flatpickr-input:focus{
    border-color:#94a3b8!important;
    box-shadow:0 0 0 3px rgba(148,163,184,.15)!important;
    background:#fff!important;
    outline:none!important;
}
.edura-fg .form-control.is-invalid,
.edura-fg select.form-control.is-invalid,
.edura-fg textarea.form-control.is-invalid{border-color:#ef4444!important;box-shadow:0 0 0 3px rgba(239,68,68,.15)!important}
.edura-invalid-feedback{display:none;color:#dc2626;font-size:11.5px;font-weight:600;margin-top:5px;line-height:1.4}
.edura-invalid-feedback.is-visible{display:flex!important;align-items:center;gap:5px}
.edura-row{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
.edura-row-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.edura-row-mixed{display:flex;gap:16px;flex-wrap:wrap;align-items:flex-start}
.edura-date-input{flex:1;min-width:200px;max-width:none;width:100%}
.edura-btn-primary{height:42px;box-sizing:border-box;background:var(--primary-color,#8b1e1e);color:#fff!important;border:1px solid transparent;padding:0 22px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;line-height:1;font-family:inherit;transition:all .2s ease;box-shadow:0 4px 14px rgba(139,30,30,.2);text-decoration:none!important}
.edura-btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(139,30,30,.28);background:var(--primary-dark,#6f1717);color:#fff!important}
.edura-btn-outline{height:42px;box-sizing:border-box;background:#fff;color:#475569!important;border:1px solid #cbd5e1;padding:0 20px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none!important;display:inline-flex;align-items:center;justify-content:center;gap:8px;line-height:1;font-family:inherit;transition:all .2s ease}
.edura-btn-outline:hover{background:#f8fafc;color:#0f172a!important;border-color:#94a3b8}
.bhtt-delete-overlay{display:none;position:fixed;z-index:1080;inset:0;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.5)}
.bhtt-delete-overlay.is-visible{display:flex}
.center-modal-action{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 20px;border-radius:10px;font-size:13px;font-weight:700;line-height:1;border:1px solid transparent;cursor:pointer;transition:all .15s ease;text-decoration:none!important}
.center-modal-action--secondary{border-color:#cbd5e1;background:#fff;color:#475569}
.center-modal-action--secondary:hover{border-color:#94a3b8;background:#f1f5f9;color:#0f172a}
.center-modal-action--primary{background:var(--primary-color,#8b1e1e);color:#fff!important;box-shadow:0 4px 12px rgba(139,30,30,.2)}
.center-modal-action--primary:hover{background:var(--primary-dark,#6f1717);color:#fff!important;box-shadow:0 6px 16px rgba(139,30,30,.3)}
.bhtt-button{height:40px;min-height:40px;padding:0 18px;border-radius:10px;font-size:13px;font-weight:700;border:1px solid #cbd5e1;background:#fff;color:#475569;cursor:pointer;transition:all .15s}
.bhtt-button:hover{background:#f1f5f9;color:#1e293b}
.bhtt-action-danger{border-color:var(--primary-color,#8b1e1e);background:var(--primary-color,#8b1e1e);color:#fff}
.bhtt-action-danger:hover{background:var(--primary-dark,#6f1717);color:#fff}
@media(max-width:768px){.edura-row,.edura-row-3{grid-template-columns:1fr}.edura-date-input{max-width:100%}}
@media(max-width:768px){
  .avatar-wrap{flex-direction:column!important;align-items:center!important;text-align:center}
  .avatar-wrap .avatar-info{width:100%!important;display:flex;flex-direction:column;align-items:center}
  .avatar-wrap .avatar-info label.edura-btn-outline{width:100%!important;justify-content:center!important;box-sizing:border-box}
  .form-footer-btns{flex-direction:column!important;align-items:stretch!important}
  .form-footer-btns a,.form-footer-btns button{width:100%!important;justify-content:center!important;box-sizing:border-box;text-align:center}
}
</style>

<div class="col-md-12 edura-hv-wrap">
    @php
        $genderOptions = [
            ['value' => '1', 'label' => 'Nam'],
            ['value' => '0', 'label' => 'Nữ'],
        ];
        $countryOptions = [
            ['value' => 'Việt Nam', 'label' => 'Việt Nam'],
            ['value' => 'Nhật Bản', 'label' => 'Nhật Bản'],
        ];
        $mentorOptions = collect($availableMentors ?? [])->map(function ($mentor) {
            $email = (string) data_get($mentor, 'email', '');
            $name = (string) data_get($mentor, 'ho_ten', '');

            return ['value' => $email, 'label' => trim($name . ' (' . $email . ')')];
        })->filter(fn ($option) => '' !== $option['value'])->values()->all();
    @endphp

    <x-center.page-header title="Thêm học viên mới" description="Khởi tạo hồ sơ học viên thống nhất theo chuẩn trung tâm Edura" icon="user-plus">
        <x-slot:actions>
            <a href="{{ route('ad.center.student.index') }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left"></i><span>Quay lại danh sách</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    @if($errors->any())
    <div style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:14px 20px;border-radius:14px;margin-bottom:20px;font-size:13px">
        <strong style="display:block;margin-bottom:4px"><i class="fa fa-exclamation-circle"></i> Vui lòng kiểm tra lại thông tin nhập:</strong>
        <ul style="margin:0;padding-left:20px">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('ad.center.student.store') }}" method="POST" id="studentCreateForm" novalidate>
        @csrf

        <div class="edura-card">
            <div class="edura-sec-title"><i class="fa fa-camera"></i> Ảnh đại diện học viên (Avatar)</div>
            <div class="avatar-wrap" style="display:flex;align-items:center;gap:20px;flex-wrap:wrap">
                <div style="position:relative">
                    <div id="avatar-preview-box" style="width:96px;height:96px;border-radius:14px;background:var(--primary-color,#8b1e1e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:32px;font-weight:800;overflow:hidden;border:3px solid #e2e8f0;box-shadow:0 4px 14px rgba(139,30,30,.18)">
                        <img id="avatar-preview-img" src="" style="width:100%;height:100%;object-fit:cover;display:none">
                        <span id="avatar-placeholder-text"><i class="fa fa-user"></i></span>
                    </div>
                </div>
                <div class="avatar-info">
                    <label class="edura-btn-outline" style="cursor:pointer;margin:0">
                        <i class="fa fa-upload"></i> Chọn ảnh Avatar
                        <input type="file" id="inputAvatar" accept=".jpg,.jpeg,.png,.gif,.webp" style="display:none">
                    </label>
                    <div style="font-size:12px;color:#64748b;margin-top:6px">Hỗ trợ JPG, PNG, WEBP. Hệ thống sẽ mở khung cắt ảnh chuẩn vuông trước khi chọn.</div>
                    <input type="hidden" name="avatar_base64" id="avatar_base64">
                </div>
            </div>
        </div>

        <div class="edura-card">
            <div class="edura-sec-title"><i class="fa fa-id-card"></i> 1. Thông tin cá nhân & Tài khoản</div>
            
            <div class="edura-row">
                <div class="edura-fg">
                    <label>Mã học viên <span class="req">*</span></label>
                    <input type="text" class="form-control @error('masv') is-invalid @enderror" name="masv" id="masv" value="{{ old('masv', '') }}" placeholder="Nhập mã học viên (VD: TT-2026-0001)">
                    @error('masv')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-masv"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
                <div class="edura-fg">
                    <label>Họ tên học viên <span class="req">*</span></label>
                    <input type="text" class="form-control @error('ho_ten') is-invalid @enderror" name="ho_ten" id="ho_ten" value="{{ old('ho_ten', '') }}" placeholder="Nguyễn Văn An">
                    @error('ho_ten')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-ho_ten"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
            </div>

            <div class="edura-row">
                <div class="edura-fg">
                    <label>Tên hiển thị <span style="font-size:12px;color:#64748b;font-weight:normal">(Tự động theo Mã học viên + Họ tên)</span></label>
                    <input type="text" class="form-control" name="ten_hien_thi" id="ten_hien_thi" value="{{ old('ten_hien_thi', '') }}" readonly style="background:#f8fafc;cursor:not-allowed;" placeholder="Tự động hiển thị: [Mã học viên] [Họ tên]">
                    <div class="edura-invalid-feedback" id="err-ten_hien_thi"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                </div>
                <div class="edura-fg">
                    <label>Email đăng nhập <span class="req">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="hocvien@edura.edu.vn">
                    @error('email')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-email"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
            </div>

            <div class="edura-row">
                <div class="edura-fg">
                    <label>Mật khẩu <span class="req">*</span></label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Tối thiểu 6 ký tự">
                    @error('password')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-password"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
                <div class="edura-fg">
                    <label>Nhập lại mật khẩu <span class="req">*</span></label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" placeholder="Xác nhận lại mật khẩu">
                    @error('password_confirmation')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-password_confirmation"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
            </div>

            <div class="edura-row-3">
                <div class="edura-fg">
                    <label>Ngày sinh</label>
                    <x-center.form-date
                        id="studentNgaysinh"
                        name="ngaysinh"
                        :value="old('ngaysinh')"
                        label="Ngày sinh"
                        :max="date('Y-m-d')"
                    />
                </div>
                <div class="edura-fg">
                    <label>Giới tính</label>
                    <x-center.form-select id="studentGender" name="gioitinh" :options="$genderOptions" :selected="(string) old('gioitinh', '1')" placeholder="Chọn giới tính" :required="false" :show-placeholder="false" />
                </div>
                <div class="edura-fg">
                    <label>Đang ở (Quốc gia)</label>
                    <x-center.form-select id="studentCountry" name="quoc_gia" :options="$countryOptions" :selected="(string) old('quoc_gia', 'Việt Nam')" placeholder="Chọn quốc gia" :required="false" :show-placeholder="false" />
                </div>
            </div>
        </div>

        <div class="edura-card">
            <div class="edura-sec-title"><i class="fa fa-share-alt"></i> 2. Thông tin liên hệ & Mạng xã hội</div>
            
            <div class="edura-row-3">
                <div class="edura-fg">
                    <label>SĐT / Zalo / Line</label>
                    <input type="text" class="form-control @error('sdt_zalo_line') is-invalid @enderror" name="sdt_zalo_line" value="{{ old('sdt_zalo_line') }}" placeholder="0901234567 / ID Line">
                    @error('sdt_zalo_line')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-sdt_zalo_line"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
                <div class="edura-fg">
                    <label>Link Facebook</label>
                    <input type="url" class="form-control @error('link_facebook') is-invalid @enderror" name="link_facebook" value="{{ old('link_facebook') }}" placeholder="https://facebook.com/username">
                    @error('link_facebook')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-link_facebook"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
                <div class="edura-fg">
                    <label>Link mã QR kết bạn</label>
                    <input type="url" class="form-control @error('link_qr_ket_ban') is-invalid @enderror" name="link_qr_ket_ban" value="{{ old('link_qr_ket_ban') }}" placeholder="https://domain.com/qr.png">
                    @error('link_qr_ket_ban')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-link_qr_ket_ban"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="edura-card">
            <div class="edura-sec-title"><i class="fa fa-graduation-cap"></i> 3. Thông tin học tập & Quản lý bàn giao</div>
            
            <div class="edura-row">
                <div class="edura-fg">
                    <label>Trình độ đầu vào</label>
                    <input type="text" class="form-control @error('trinh_do_dau_vao') is-invalid @enderror" name="trinh_do_dau_vao" value="{{ old('trinh_do_dau_vao') }}" placeholder="Ví dụ: N5 / Sơ cấp">
                    @error('trinh_do_dau_vao')
                        <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                    @else
                        <div class="edura-invalid-feedback" id="err-trinh_do_dau_vao"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                    @enderror
                </div>
                <div class="edura-fg">
                    <x-center.form-select id="studentMentor" name="mentor_email" label="Cố vấn học tập phụ trách" :options="$mentorOptions" :selected="(string) old('mentor_email', '')" placeholder="Chưa phân công Cố vấn" />
                    <small style="display:block;font-size:12px;color:#64748b;margin-top:6px;">Danh sách hiển thị nhân sự đang hoạt động có vai trò Cố vấn học tập tại <a href="{{ url('admincp/center/phong-dt') }}" target="_blank" style="color:var(--primary-color,#8b1e1e);text-decoration:underline;">Quản lý nhân sự</a>.</small>
                </div>
            </div>

            <div class="edura-fg" style="margin-top:4px">
                <label>Thông tin học viên bàn giao</label>
                <textarea class="form-control @error('thong_tin_ban_giao') is-invalid @enderror" name="thong_tin_ban_giao" id="thong_tin_ban_giao" rows="3" maxlength="2000" style="height:auto" placeholder="Nhập chi tiết ghi chú bàn giao học viên từ bộ phận tư vấn (tối đa 2000 ký tự)...">{{ old('thong_tin_ban_giao') }}</textarea>
                @error('thong_tin_ban_giao')
                    <div class="edura-invalid-feedback is-visible"><i class="fa fa-exclamation-triangle"></i> <span>{{ $message }}</span></div>
                @else
                    <div class="edura-invalid-feedback" id="err-thong_tin_ban_giao"><i class="fa fa-exclamation-triangle"></i> <span></span></div>
                @enderror
            </div>
        </div>

        <div class="form-footer-btns" style="display:flex;align-items:center;gap:12px;justify-content:flex-end;margin-bottom:40px">
            <a href="{{ route('ad.center.student.index') }}" class="edura-btn-outline" style="height:42px;min-height:42px;max-height:42px;box-sizing:border-box;display:inline-flex;align-items:center;justify-content:center;padding-top:0;padding-bottom:0">Hủy</a>
            <button type="submit" class="edura-btn-primary" style="height:42px;min-height:42px;max-height:42px;box-sizing:border-box;padding-top:0;padding-bottom:0;margin:0"><i class="fa fa-save"></i> Tạo học viên mới</button>
        </div>
    </form>
</div>

<div id="crop-avatar-modal" class="bhtt-delete-overlay">
    <div style="width:min(100%,520px);background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,0,0,.22)">
        <div style="background:#ffffff;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f1f5f9;border-radius:16px 16px 0 0">
            <h4 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:10px">
                <i class="fa fa-crop" style="color:var(--primary-color,#8b1e1e);font-size:17px"></i>
                <span>Cắt ảnh Avatar học viên</span>
            </h4>
            <button type="button" id="btn-cancel-crop-x" style="background:transparent;border:none;color:#94a3b8;font-size:22px;cursor:pointer;line-height:1;padding:4px 8px;border-radius:8px;transition:all .15s ease" onmouseover="this.style.color='#0f172a';this.style.background='#f1f5f9'" onmouseout="this.style.color='#94a3b8';this.style.background='transparent'">&times;</button>
        </div>
        <div style="padding:20px;text-align:center">
            <div style="max-height:360px;overflow:hidden;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0">
                <img id="image-to-crop" style="max-width:100%;display:block">
            </div>
        </div>
        <div style="padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px">
            <button type="button" id="btn-cancel-crop" class="center-modal-action center-modal-action--secondary">Hủy</button>
            <button type="button" id="btn-save-crop" class="center-modal-action center-modal-action--primary"><i class="fa fa-check"></i> Cắt & Sử dụng ảnh</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('studentCreateForm');
    const masvInput = document.querySelector('input[name="masv"]');
    const hoTenInput = document.querySelector('input[name="ho_ten"]');
    const tenHienThiInput = document.querySelector('input[name="ten_hien_thi"]');
    const emailInput = document.querySelector('input[name="email"]');
    const passInput = document.querySelector('input[name="password"]');
    const passConfirmInput = document.querySelector('input[name="password_confirmation"]');
    const sdtInput = document.querySelector('input[name="sdt_zalo_line"]');
    const fbInput = document.querySelector('input[name="link_facebook"]');
    const qrInput = document.querySelector('input[name="link_qr_ket_ban"]');
    const trinhDoInput = document.querySelector('input[name="trinh_do_dau_vao"]');
    const banGiaoInput = document.querySelector('textarea[name="thong_tin_ban_giao"]');

    const errMasv = document.getElementById('err-masv');
    const errHoTen = document.getElementById('err-ho_ten');
    const errTenHienThi = document.getElementById('err-ten_hien_thi');
    const errEmail = document.getElementById('err-email');
    const errPass = document.getElementById('err-password');
    const errPassConfirm = document.getElementById('err-password_confirmation');
    const errSdt = document.getElementById('err-sdt_zalo_line');
    const errFb = document.getElementById('err-link_facebook');
    const errQr = document.getElementById('err-link_qr_ket_ban');
    const errTrinhDo = document.getElementById('err-trinh_do_dau_vao');
    const errBanGiao = document.getElementById('err-thong_tin_ban_giao');

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const fbRegex = /^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i;
    const urlRegex = /^(https?:\/\/)[^\s$.?#].[^\s]*$/i;

    function setFieldError(input, errElem, message) {
        if (input) input.classList.add('is-invalid');
        if (errElem) {
            const span = errElem.querySelector('span');
            if (span) span.textContent = message;
            errElem.classList.add('is-visible');
        }
    }

    function clearFieldError(input, errElem) {
        if (input) input.classList.remove('is-invalid');
        if (errElem) {
            errElem.classList.remove('is-visible');
        }
    }

    function validateMasv() {
        if (!masvInput) return true;
        masvInput.value = masvInput.value.replace(/\s+/g, '');
        const val = masvInput.value.trim();
        if (!val) {
            setFieldError(masvInput, errMasv, 'Vui lòng nhập mã học viên.');
            return false;
        }
        if (val.length > 50) {
            setFieldError(masvInput, errMasv, 'Mã học viên không được quá 50 ký tự.');
            return false;
        }
        if (!/^[a-zA-Z0-9.@#_-]+$/.test(val)) {
            setFieldError(masvInput, errMasv, 'Mã học viên không được chứa khoảng trắng và chỉ được chứa chữ cái, chữ số cùng các ký tự . @ # _ -');
            return false;
        }
        clearFieldError(masvInput, errMasv);
        return true;
    }

    function validateHoTen() {
        if (!hoTenInput) return true;
        const val = hoTenInput.value.trim();
        if (!val) {
            setFieldError(hoTenInput, errHoTen, 'Vui lòng nhập họ tên học viên.');
            return false;
        }
        if (val.length > 255) {
            setFieldError(hoTenInput, errHoTen, 'Họ tên học viên không được quá 255 ký tự.');
            return false;
        }
        clearFieldError(hoTenInput, errHoTen);
        return true;
    }

    function validateEmailField() {
        if (!emailInput) return true;
        const val = emailInput.value.trim();
        if (!val) {
            setFieldError(emailInput, errEmail, 'Vui lòng nhập email đăng nhập.');
            return false;
        }
        if (!emailRegex.test(val)) {
            setFieldError(emailInput, errEmail, 'Email không đúng định dạng (Ví dụ: hocvien@edura.edu.vn).');
            return false;
        }
        clearFieldError(emailInput, errEmail);
        return true;
    }

    function validatePasswordField() {
        if (!passInput) return true;
        const val = passInput.value;
        if (!val) {
            setFieldError(passInput, errPass, 'Vui lòng nhập mật khẩu đăng nhập.');
            return false;
        }
        if (val.length < 6) {
            setFieldError(passInput, errPass, 'Mật khẩu phải có ít nhất 6 ký tự.');
            return false;
        }
        clearFieldError(passInput, errPass);

        if (passConfirmInput && passConfirmInput.value.length > 0) {
            validatePassConfirmField();
        }
        return true;
    }

    function validatePassConfirmField() {
        if (!passConfirmInput || !passInput) return true;
        const pVal = passInput.value;
        const pcVal = passConfirmInput.value;
        if (!pcVal) {
            setFieldError(passConfirmInput, errPassConfirm, 'Vui lòng nhập lại mật khẩu xác nhận.');
            return false;
        }
        if (pcVal !== pVal) {
            setFieldError(passConfirmInput, errPassConfirm, 'Mật khẩu xác nhận không trùng khớp.');
            return false;
        }
        clearFieldError(passConfirmInput, errPassConfirm);
        return true;
    }

    function validateSdt() {
        if (!sdtInput) return true;
        const val = sdtInput.value.trim();
        if (val && val.length < 5) {
            setFieldError(sdtInput, errSdt, 'Số điện thoại/Zalo tối thiểu 5 ký tự.');
            return false;
        }
        clearFieldError(sdtInput, errSdt);
        return true;
    }

    function validateFacebook() {
        if (!fbInput) return true;
        const val = fbInput.value.trim();
        if (val && !fbRegex.test(val)) {
            setFieldError(fbInput, errFb, 'Link Facebook phải là URL hợp lệ (Ví dụ: https://facebook.com/username).');
            return false;
        }
        clearFieldError(fbInput, errFb);
        return true;
    }

    function validateQr() {
        if (!qrInput) return true;
        const val = qrInput.value.trim();
        if (val && !urlRegex.test(val)) {
            setFieldError(qrInput, errQr, 'Link mã QR phải là URL hợp lệ (bắt đầu bằng http:// hoặc https://).');
            return false;
        }
        clearFieldError(qrInput, errQr);
        return true;
    }

    function validateTrinhDo() {
        if (!trinhDoInput) return true;
        const val = trinhDoInput.value.trim();
        if (val) {
            if (val.length > 100) {
                setFieldError(trinhDoInput, errTrinhDo, 'Trình độ đầu vào không được vượt quá 100 ký tự.');
                return false;
            }
            if (!/^[\p{L}0-9\s\-_.+\/]+$/u.test(val)) {
                setFieldError(trinhDoInput, errTrinhDo, 'Trình độ đầu vào không được chứa ký tự đặc biệt.');
                return false;
            }
        }
        clearFieldError(trinhDoInput, errTrinhDo);
        return true;
    }

    function validateBanGiao() {
        if (!banGiaoInput) return true;
        const val = banGiaoInput.value;
        if (val && val.length > 2000) {
            setFieldError(banGiaoInput, errBanGiao, 'Thông tin bàn giao không được vượt quá 2000 ký tự.');
            return false;
        }
        clearFieldError(banGiaoInput, errBanGiao);
        return true;
    }

    function updateDisplayName() {
        if (!tenHienThiInput) return;
        const masv = masvInput ? masvInput.value.replace(/\s+/g, '').trim() : '';
        const hoTen = hoTenInput ? hoTenInput.value.trim().replace(/\s+/g, ' ') : '';
        const combined = [masv, hoTen].filter(Boolean).join(' ');
        tenHienThiInput.value = combined;
        if (combined) {
            clearFieldError(tenHienThiInput, errTenHienThi);
        }
    }

    if (masvInput) {
        masvInput.addEventListener('input', function () {
            this.value = this.value.replace(/\s+/g, '');
            updateDisplayName();
            validateMasv();
        });
        masvInput.addEventListener('blur', validateMasv);
    }

    if (hoTenInput) {
        hoTenInput.addEventListener('input', function () {
            updateDisplayName();
            validateHoTen();
        });
        hoTenInput.addEventListener('blur', function () {
            this.value = this.value.trim().replace(/\s+/g, ' ');
            updateDisplayName();
            validateHoTen();
        });
    }

    updateDisplayName();

    if (emailInput) {
        emailInput.addEventListener('input', validateEmailField);
        emailInput.addEventListener('blur', validateEmailField);
    }

    if (passInput) {
        passInput.addEventListener('input', validatePasswordField);
        passInput.addEventListener('blur', validatePasswordField);
    }

    if (passConfirmInput) {
        passConfirmInput.addEventListener('input', validatePassConfirmField);
        passConfirmInput.addEventListener('blur', validatePassConfirmField);
    }

    if (sdtInput) {
        sdtInput.addEventListener('input', validateSdt);
    }

    if (fbInput) {
        fbInput.addEventListener('input', validateFacebook);
    }

    if (qrInput) {
        qrInput.addEventListener('input', validateQr);
    }

    if (trinhDoInput) {
        trinhDoInput.addEventListener('input', validateTrinhDo);
    }

    if (banGiaoInput) {
        banGiaoInput.addEventListener('input', validateBanGiao);
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            let isValid = true;
            let firstInvalid = null;

            if (!validateMasv()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = masvInput;
            }
            if (!validateHoTen()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = hoTenInput;
            }
            updateDisplayName();
            if (!validateEmailField()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = emailInput;
            }
            if (!validatePasswordField()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = passInput;
            }
            if (!validatePassConfirmField()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = passConfirmInput;
            }
            if (!validateSdt()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = sdtInput;
            }
            if (!validateFacebook()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = fbInput;
            }
            if (!validateQr()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = qrInput;
            }
            if (!validateTrinhDo()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = trinhDoInput;
            }
            if (!validateBanGiao()) {
                isValid = false;
                if (!firstInvalid) firstInvalid = banGiaoInput;
            }

            if (!isValid) {
                e.preventDefault();
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }
            }
        });
    }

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
                let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                if (!allowedTypes.includes(file.type)) {
                    alert('Ảnh đại diện chỉ chấp nhận JPEG, PNG, GIF hoặc WEBP.');
                    this.value = '';

                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('Ảnh đại diện không được vượt quá 5 MB.');
                    this.value = '';

                    return;
                }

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

            let canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
            let base64data = canvas.toDataURL('image/jpeg');

            applyCrop(base64data);
        });
    }

    function applyCrop(base64data) {
        if (avatarBase64Input) avatarBase64Input.value = base64data;
        if (avatarPreviewImg) { avatarPreviewImg.src = base64data; avatarPreviewImg.style.display = 'block'; }
        if (avatarPlaceholderText) avatarPlaceholderText.style.display = 'none';
        closeCropModal();
    }
});

</script>
@endsection

