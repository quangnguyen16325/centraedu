@extends('trungtam.center_admin_master')

@section('title', 'Quản Lý Thông Tin Công Ty')

@section('content')
<style>
    .ci-wrapper {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        padding-bottom: 40px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .ci-card-header {
        background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
        border-radius: 20px;
        padding: 28px 32px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px -5px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .ci-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .ci-header-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }

    .ci-card-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.3;
    }

    .ci-card-header p {
        margin: 4px 0 0 0;
        color: rgba(255, 255, 255, 0.85);
        font-size: 13.5px;
    }

    .ci-form-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e8edf5;
        padding: 32px;
        box-shadow: 0 8px 32px rgba(148, 163, 184, 0.1);
    }

    .ci-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        padding-bottom: 12px;
        border-bottom: 1.5px solid #f1f5f9;
        margin-bottom: 20px;
        margin-top: 10px;
    }

    .ci-section-title i {
        color: var(--primary-color, #1E3A8A);
        font-size: 16px;
    }

    .ci-form-group {
        margin-bottom: 22px;
    }

    .ci-label {
        font-weight: 700;
        font-size: 13.5px;
        color: #334155;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ci-label .required-star {
        color: #dc2626;
        font-weight: 800;
    }

    .ci-input {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: block !important;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 12px 16px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        background: #f8fafc;
        font-family: inherit;
    }

    .ci-textarea {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        padding: 12px 16px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        background: #f8fafc;
        font-family: inherit;
    }

    .ci-textarea[style*="display: none"] {
        display: none !important;
    }

    .ci-input:focus, .ci-textarea:focus {
        border-color: #94a3b8 !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.25) !important;
        outline: none !important;
    }

    .ck-editor__editable_inline {
        min-height: 240px;
        border-radius: 0 0 12px 12px !important;
        font-size: 14px;
        color: #0f172a;
    }

    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
        border-color: #cbd5e1 !important;
    }

    .ck.ck-editor__main>.ck-editor__editable.ck-focused {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.25) !important;
    }

    .ck-toolbar {
        border-radius: 12px 12px 0 0 !important;
        border-color: #cbd5e1 !important;
        background: #f8fafc !important;
    }

    .ci-input.is-invalid, .ci-textarea.is-invalid {
        border-color: #dc2626 !important;
        background: #fef2f2 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
    }

    .ci-avatar-section {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px;
        background: #fffcfc;
        border-radius: 16px;
        border: 1.5px dashed #fca5a5;
        transition: all 0.2s ease;
    }

    .ci-avatar-preview {
        width: 96px;
        height: 96px;
        border-radius: 16px;
        object-fit: contain;
        background: #ffffff;
        border: 2px solid #fee2e2;
        padding: 6px;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.06);
        flex-shrink: 0;
    }

    .ci-avatar-upload-btn {
        background: #fef2f2;
        color: var(--primary-color, #1E3A8A) !important;
        border: 1.5px solid #fca5a5;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .ci-avatar-upload-btn i {
        color: var(--primary-color, #1E3A8A);
        font-size: 15px;
    }

    .ci-avatar-upload-btn:hover {
        background: var(--primary-color, #1E3A8A);
        border-color: var(--primary-color, #1E3A8A);
        color: #ffffff !important;
    }

    .ci-avatar-upload-btn:hover i {
        color: #ffffff;
    }

    .ci-btn-submit {
        background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 14px 36px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
        transition: all 0.2s ease;
    }

    .ci-btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 22px rgba(var(--primary-rgb, 30, 58, 138), 0.4);
    }

    .invalid-feedback {
        color: #dc2626;
        font-size: 13px;
        margin-top: 7px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        line-height: 1.45;
    }

    .invalid-feedback i {
        font-size: 14px;
        flex-shrink: 0;
    }

    .ci-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
        display: block;
    }
</style>

<div class="ci-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" style="border-radius: 14px; margin-bottom: 24px; background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; padding: 14px 18px;">
            <button type="button" class="close" data-dismiss="alert" onclick="this.closest('.alert').remove()" style="right: 12px !important; color: #15803d">&times;</button>
            <i class="fa fa-circle-check" style="font-size: 16px; margin-right: 6px"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 14px; margin-bottom: 24px; background: #fef2f2; border: 1px solid #fca5a5; color: #dc2626; padding: 14px 18px;">
            <button type="button" class="close" data-dismiss="alert" onclick="this.closest('.alert').remove()" style="right: 12px !important; color: #dc2626">&times;</button>
            <i class="fa fa-triangle-exclamation" style="font-size: 16px; margin-right: 6px"></i> {{ session('error') }}
        </div>
    @endif

    <x-center.page-header
        title="Thông tin công ty"
        description="Cập nhật tên, logo, số điện thoại, hotline, email, địa chỉ và bài giới thiệu công ty."
        icon="fa-building"
    />

    <div class="ci-form-card">
        <form id="companyInfoForm" action="{{ route('ad.center.company_info.update') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="ci-section-title">
                <i class="fa fa-id-card"></i> Nhận diện công ty & Logo
            </div>

            <div class="ci-form-group">
                <label class="ci-label">Ảnh đại diện / Logo công ty</label>
                <div class="ci-avatar-section">
                    <img id="avatarPreview"
                         src="{{ !empty($company['avatar']) ? $company['avatar'] : asset('images/logo_site.png') }}"
                         alt="Logo công ty"
                         class="ci-avatar-preview"
                         onerror="this.src='{{ asset('images/logo_site.png') }}'">
                    <div>
                        <label for="avatarInput" class="ci-avatar-upload-btn">
                            <i class="fa fa-cloud-arrow-up"></i> Chọn ảnh đại diện mới
                        </label>
                        <input type="file"
                               name="avatar"
                               id="avatarInput"
                               style="display:none"
                               accept="image/jpeg,image/png,image/webp,image/svg+xml,image/gif"
                               onchange="previewImage(this)">
                        <span class="ci-hint">Hỗ trợ: JPG, PNG, WEBP, SVG, GIF (Dung lượng tối đa 5MB)</span>
                    </div>
                </div>
                @error('avatar')
                    <div class="invalid-feedback"><i class="fa fa-circle-exclamation"></i> <span>{{ $message }}</span></div>
                @enderror
            </div>

            <div class="ci-form-group">
                <label for="name" class="ci-label">Tên công ty / Trung tâm <span class="required-star">*</span></label>
                <input type="text"
                       name="name"
                       id="name"
                       class="ci-input @error('name') is-invalid @enderror"
                       value="{{ old('name', $company['name'] ?? '') }}"
                       placeholder="Nhập tên chính thức của công ty..."
                       required>
                <div class="invalid-feedback" id="nameError" style="display:none">
                    <i class="fa fa-circle-exclamation"></i>
                    <span id="nameErrorText">Vui lòng nhập tên chính thức của công ty.</span>
                </div>
                @error('name')
                    <div class="invalid-feedback"><i class="fa fa-circle-exclamation"></i> <span>{{ $message }}</span></div>
                @enderror
            </div>


            <div class="ci-section-title" style="margin-top: 32px">
                <i class="fa fa-headset"></i> Thông tin liên hệ & Địa chỉ
            </div>

            <div class="ci-form-group">
                <label for="phone" class="ci-label">
                    <i class="fa fa-phone" style="color: var(--primary-color, #1E3A8A); font-size: 12px"></i> Số điện thoại liên hệ
                </label>
                <input type="text"
                       name="phone"
                       id="phone"
                       class="ci-input @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $company['phone'] ?? '') }}"
                       placeholder="VD: 0236 312 3456 hoặc 0905 123 456">
                <span class="ci-hint">Hỗ trợ số điện thoại cố định hoặc di động (8 - 20 chữ số).</span>
                <div class="invalid-feedback" id="phoneError" style="{{ $errors->has('phone') ? 'display:flex' : 'display:none' }}">
                    <i class="fa fa-circle-exclamation"></i>
                    <span id="phoneErrorText">{{ $errors->first('phone') ?? 'Số điện thoại không đúng định dạng. Vui lòng nhập từ 8-20 chữ số (VD: 0236 312 3456 hoặc 0905 123 456).' }}</span>
                </div>
            </div>

            <div class="ci-form-group">
                <label for="hotline" class="ci-label">
                    <i class="fa fa-phone-volume" style="color: var(--primary-color, #1E3A8A); font-size: 12px"></i> Hotline tư vấn
                </label>
                <input type="text"
                       name="hotline"
                       id="hotline"
                       class="ci-input @error('hotline') is-invalid @enderror"
                       value="{{ old('hotline', $company['hotline'] ?? '') }}"
                       placeholder="VD: 1900 6789 hoặc 0905 123 456">
                <span class="ci-hint">Hỗ trợ đầu số tổng đài hoặc di động hotline.(8 - 20 chữ số).</span>
                <div class="invalid-feedback" id="hotlineError" style="{{ $errors->has('hotline') ? 'display:flex' : 'display:none' }}">
                    <i class="fa fa-circle-exclamation"></i>
                    <span id="hotlineErrorText">{{ $errors->first('hotline') ?? 'Hotline không đúng định dạng. Vui lòng nhập lại(VD: 1900 6789 hoặc 0905 123 456).' }}</span>
                </div>
            </div>

            <div class="ci-form-group">
                <label for="email" class="ci-label">
                    <i class="fa fa-envelope" style="color: var(--primary-color, #1E3A8A); font-size: 12px"></i> Email chính thức
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       class="ci-input @error('email') is-invalid @enderror"
                       value="{{ old('email', $company['email'] ?? '') }}"
                       placeholder="VD: contact@company.edu.vn">
                <span class="ci-hint">Địa chỉ email để nhận thông tin liên hệ chính thức.</span>
                <div class="invalid-feedback" id="emailError" style="{{ $errors->has('email') ? 'display:flex' : 'display:none' }}">
                    <i class="fa fa-circle-exclamation"></i>
                    <span id="emailErrorText">{{ $errors->first('email') ?? 'Địa chỉ email không đúng định dạng. Vui lòng nhập đúng cấu trúc email (VD: contact@company.edu.vn).' }}</span>
                </div>
            </div>

            <div class="ci-form-group">
                <label for="address" class="ci-label">
                    <i class="fa fa-location-dot" style="color: var(--primary-color, #1E3A8A); font-size: 12px"></i> Địa chỉ trụ sở / Trụ sở chính
                </label>
                <input type="text"
                       name="address"
                       id="address"
                       class="ci-input @error('address') is-invalid @enderror"
                       value="{{ old('address', $company['address'] ?? '') }}"
                       placeholder="Nhập địa chỉ trụ sở đầy đủ...">
                <span class="ci-hint">Địa chỉ trụ sở chính hoặc cơ sở hoạt động chính của công ty.</span>
                @error('address')
                    <div class="invalid-feedback"><i class="fa fa-circle-exclamation"></i> <span>{{ $message }}</span></div>
                @enderror
            </div>

            <div class="ci-section-title" style="margin-top: 32px">
                <i class="fa fa-file-pen"></i> Bài viết giới thiệu công ty
            </div>

            <div class="ci-form-group">
                <label for="introduction" class="ci-label">Nội dung bài giới thiệu chung</label>
                <textarea name="introduction"
                          id="introduction"
                          rows="8"
                          class="ci-textarea @error('introduction') is-invalid @enderror"
                          placeholder="Mô tả tầm nhìn, sứ mệnh, lịch sử hình thành và giới thiệu tổng quan về trung tâm / công ty...">{{ old('introduction', $company['introduction'] ?? '') }}</textarea>
                @error('introduction')
                    <div class="invalid-feedback"><i class="fa fa-circle-exclamation"></i> <span>{{ $message }}</span></div>
                @enderror
            </div>

            <div style="margin-top: 32px; text-align: right;">
                <button type="submit" class="ci-btn-submit">
                    <i class="fa fa-floppy-disk"></i> Lưu Thông Tin Công Ty
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
    let companyIntroEditor = null;

    if (document.querySelector('#introduction')) {
        ClassicEditor.create(document.querySelector('#introduction'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', 'strikethrough', '|',
                'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|',
                'undo', 'redo'
            ]
        }).then(editor => {
            companyIntroEditor = editor;
        }).catch(err => {
            console.error('CKEditor init error:', err);
        });
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('companyInfoForm');
        const phoneInput = document.getElementById('phone');
        const hotlineInput = document.getElementById('hotline');
        const emailInput = document.getElementById('email');
        const nameInput = document.getElementById('name');

        const phoneRegex = /^[0-9\+\-\.\s\(\)]{8,20}$/;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        const phoneMsg = 'Số điện thoại không đúng định dạng';
        const hotlineMsg = 'Hotline không đúng định dạng';
        const emailMsg = 'Địa chỉ email không đúng định dạng.';

        function validatePhone(input, errorEl, textEl, defaultMsg) {
            const val = input.value.trim();

            if (val === '') {
                input.classList.remove('is-invalid');

                if (errorEl) errorEl.style.display = 'none';

                return true;
            }

            if (!phoneRegex.test(val)) {
                input.classList.add('is-invalid');

                if (textEl) textEl.innerText = defaultMsg;

                if (errorEl) errorEl.style.display = 'flex';

                return false;
            }

            input.classList.remove('is-invalid');

            if (errorEl) errorEl.style.display = 'none';

            return true;
        }

        function validateEmail(input, errorEl, textEl, defaultMsg) {
            const val = input.value.trim();

            if (val === '') {
                input.classList.remove('is-invalid');

                if (errorEl) errorEl.style.display = 'none';

                return true;
            }

            if (!emailRegex.test(val)) {
                input.classList.add('is-invalid');

                if (textEl) textEl.innerText = defaultMsg;

                if (errorEl) errorEl.style.display = 'flex';

                return false;
            }

            input.classList.remove('is-invalid');

            if (errorEl) errorEl.style.display = 'none';

            return true;
        }

        function validateName(input, errorEl) {
            if (input.value.trim() === '') {
                input.classList.add('is-invalid');

                if (errorEl) errorEl.style.display = 'flex';

                return false;
            }

            input.classList.remove('is-invalid');

            if (errorEl) errorEl.style.display = 'none';

            return true;
        }

        if (phoneInput) {
            phoneInput.addEventListener('blur', function() {
                validatePhone(phoneInput, document.getElementById('phoneError'), document.getElementById('phoneErrorText'), phoneMsg);
            });

            phoneInput.addEventListener('input', function() {
                if (phoneInput.classList.contains('is-invalid')) {
                    validatePhone(phoneInput, document.getElementById('phoneError'), document.getElementById('phoneErrorText'), phoneMsg);
                }
            });
        }

        if (hotlineInput) {
            hotlineInput.addEventListener('blur', function() {
                validatePhone(hotlineInput, document.getElementById('hotlineError'), document.getElementById('hotlineErrorText'), hotlineMsg);
            });

            hotlineInput.addEventListener('input', function() {
                if (hotlineInput.classList.contains('is-invalid')) {
                    validatePhone(hotlineInput, document.getElementById('hotlineError'), document.getElementById('hotlineErrorText'), hotlineMsg);
                }
            });
        }

        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                validateEmail(emailInput, document.getElementById('emailError'), document.getElementById('emailErrorText'), emailMsg);
            });

            emailInput.addEventListener('input', function() {
                if (emailInput.classList.contains('is-invalid')) {
                    validateEmail(emailInput, document.getElementById('emailError'), document.getElementById('emailErrorText'), emailMsg);
                }
            });
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                if (companyIntroEditor) {
                    document.getElementById('introduction').value = companyIntroEditor.getData();
                }

                let valid = true;

                if (!validateName(nameInput, document.getElementById('nameError'))) {
                    valid = false;
                }

                if (!validatePhone(phoneInput, document.getElementById('phoneError'), document.getElementById('phoneErrorText'), phoneMsg)) {
                    valid = false;
                }

                if (!validatePhone(hotlineInput, document.getElementById('hotlineError'), document.getElementById('hotlineErrorText'), hotlineMsg)) {
                    valid = false;
                }

                if (!validateEmail(emailInput, document.getElementById('emailError'), document.getElementById('emailErrorText'), emailMsg)) {
                    valid = false;
                }

                if (!valid) {
                    e.preventDefault();
                    e.stopPropagation();
                    const firstInvalid = form.querySelector('.is-invalid');

                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        }
    });
</script>
@endsection
