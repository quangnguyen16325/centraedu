@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.imp-container {
    font-family: Arial, Helvetica, sans-serif;
    padding: 10px 0;
}

.imp-header {
    background: linear-gradient(135deg, var(--primary-dark, #450a0a) 0%, var(--primary-color, #1E3A8A) 50%, var(--primary-light, #991b1b) 100%);
    border-radius: 24px;
    padding: 32px 36px;
    color: #fff;
    margin-bottom: 24px;
    box-shadow: 0 20px 40px -15px rgba(30, 58, 138, 0.3);
    position: relative;
    overflow: hidden;
}

.imp-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(239, 68, 68, 0.2) 0%, transparent 70%);
    pointer-events: none;
}

.imp-header h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #fff !important;
    font-size: 22px;
    font-weight: 800;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    line-height: 1.2;
}

.imp-header p {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: rgba(255, 255, 255, 0.8) !important;
    font-size: 13px;
    font-weight: 500;
    margin: 6px 0 0;
    opacity: 1;
    line-height: 1.5;
}

.imp-header i {
    color: #fff !important;
}

.imp-stats-strip {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.imp-stat-card {
    background: #fff;
    border: 2px solid var(--primary-color, #1E3A8A);
    border-radius: 24px;
    padding: 16px 18px;
    min-height: 108px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    text-align: center;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
    transition: all 0.2s ease;
}

.imp-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
    border-color: var(--primary-dark, #172554);
}

.imp-stat-info {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.imp-stat-info strong {
    font-size: 24px;
    color: var(--primary-color, #1E3A8A);
    line-height: 1;
    font-weight: 800;
}

.imp-stat-info span {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.imp-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    transition: all 0.3s ease;
}

.imp-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    border-color: #cbd5e1;
}

.imp-card-title {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 12px;
}

.imp-card-title-flat {
    border-bottom: none;
    margin-bottom: 0;
}

.imp-card-title h4 {
    margin: 0;
    font-weight: 700;
    font-size: 16px;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.btn-imp-template {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    text-decoration: none !important;
    white-space: nowrap;
    justify-self: end;
}

.btn-imp-template:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.imp-theme-question {
    --theme-color: #d97706;
}

.imp-theme-program {
    --theme-color: #8b5cf6;
}

.imp-theme-result {
    --theme-color: #dc2626;
}

.imp-theme-student {
    --theme-color: #0284c7;
}

.imp-theme-question .btn-imp-template {
    background: #fef3c7;
    border-color: #fde68a;
    color: #b45309;
}

.imp-theme-program .btn-imp-template {
    background: #f3e8ff;
    border-color: #e9d5ff;
    color: #6d28d9;
}

.imp-theme-student .btn-imp-template {
    background: #e0f2fe;
    border-color: #bae6fd;
    color: #0369a1;
}

.imp-upload-area {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 12px;
}

.imp-file-input-wrapper {
    position: relative;
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.2s ease;
}

.imp-file-input-wrapper:hover {
    border-color: var(--theme-color, #0f766e);
    background: color-mix(in srgb, var(--theme-color, #0f766e) 5%, white);
}

.imp-file-input-wrapper input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.imp-upload-placeholder {
    color: #64748b;
    font-size: 13px;
    font-weight: 500;
}

.imp-upload-placeholder i {
    font-size: 28px;
    color: var(--theme-color, #0f766e);
    margin-bottom: 8px;
    display: block;
}

.imp-file-name {
    display: none;
    font-weight: 700;
    color: var(--theme-color, #0f766e);
    font-size: 14px;
    word-break: break-all;
}

.imp-form-controls {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.imp-select-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 240px;
}

.imp-select {
    height: 44px;
    padding: 0 16px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    background-color: #f8fafc;
    color: #1e293b;
    font-size: 13px;
    font-weight: 600;
    outline: none;
    transition: all 0.2s ease;
    box-sizing: border-box;
    min-width: 240px;
}

.imp-select:focus {
    border-color: var(--theme-color, #0f766e);
    background-color: #fff;
}

.imp-select.is-invalid,
.imp-file-input-wrapper.is-invalid {
    border-color: #dc2626 !important;
    background-color: #fff7f7 !important;
}

.imp-file-feedback,
.imp-select-feedback {
    display: none;
    margin-top: 0;
    font-size: 12px;
    font-weight: 600;
    color: #dc2626;
    text-align: left;
}

.imp-file-feedback.show,
.imp-select-feedback.show {
    display: block;
}

.btn-imp-submit {
    background: var(--theme-color, #0f766e);
    color: #fff;
    border: none;
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    height: 44px;
    box-sizing: border-box;
}

.btn-imp-submit:hover {
    opacity: 0.9;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.btn-imp-submit:disabled {
    background: #cbd5e1 !important;
    color: #94a3b8 !important;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

.imp-tip-text {
    font-size: 11px;
    color: #64748b;
    font-weight: 500;
    display: block;
    margin-top: 10px;
}

.imp-tip-text code {
    background: #f1f5f9;
    color: #0f172a;
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
}

.imp-tip-block {
    display: block;
    margin-top: 12px;
}

.imp-result-box {
    margin-top: 16px;
    border-radius: 12px;
    padding: 16px;
    display: none;
    animation: fadeIn 0.2s ease;
}

.imp-result-box.success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #15803d;
}

.imp-result-box.error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

.imp-result-title {
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.imp-result-message {
    font-weight: 600;
    margin-bottom: 8px;
}

.imp-result-summary {
    font-size: 12px;
    margin-bottom: 12px;
    opacity: 0.95;
    padding-top: 4px;
}

.imp-result-summary-success {
    color: #16a34a;
}

.imp-result-summary-error {
    color: #b91c1c;
}

.imp-result-summary-danger {
    color: #dc2626;
}

.imp-result-summary-muted {
    color: #7f1d1d;
}

.imp-error-list {
    margin-top: 10px;
    background: #fff;
    border: 1px solid #fee2e2;
    border-radius: 8px;
    padding: 12px;
    max-height: 180px;
    overflow-y: auto;
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: #991b1b;
    list-style: none;
    margin-bottom: 0;
}

.imp-error-list li {
    padding: 3px 0;
    border-bottom: 1px dashed #fee2e2;
}

.imp-error-list li:last-child {
    border-bottom: none;
}

@media (max-width: 768px) {
    .imp-header {
        padding: 20px 24px;
        border-radius: 16px;
        margin-bottom: 16px;
    }
    .imp-stats-strip {
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 16px;
    }
    .imp-stat-card {
        min-height: 94px;
        padding: 12px 12px;
    }
    .imp-stat-info strong {
        font-size: 18px;
    }
    .imp-stat-info span {
        font-size: 11px;
    }
    .imp-card {
        padding: 16px;
        margin-bottom: 16px;
    }
    .imp-card-title {
        margin-bottom: 16px;
        padding-bottom: 8px;
    }
    .imp-form-controls {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .imp-select {
        width: 100%;
        min-width: 0;
    }
    .btn-imp-submit {
        width: 100%;
        justify-content: center;
    }

    .imp-card-title {
        grid-template-columns: 1fr;
        justify-items: start;
    }

    .btn-imp-template {
        width: 100%;
        justify-content: center;
        justify-self: stretch;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="imp-container col-md-12">
    <x-center.page-header
        title="Nhập dữ liệu"
        description="Đồng bộ nhanh chương trình, khóa học, ngân hàng câu hỏi và điểm thi."
        icon="fa-cloud-upload"
    />

    <div class="imp-stats-strip">
        <div class="imp-stat-card">
            <div class="imp-stat-info">
                <strong>{{ number_format($stats['programs'] ?? 0) }}</strong>
                <span>Chương trình</span>
            </div>
        </div>
        <div class="imp-stat-card">
            <div class="imp-stat-info">
                <strong>{{ number_format($stats['courses'] ?? 0) }}</strong>
                <span>Khóa học</span>
            </div>
        </div>
        <div class="imp-stat-card">
            <div class="imp-stat-info">
                <strong>{{ number_format($stats['students'] ?? 0) }}</strong>
                <span>Học viên</span>
            </div>
        </div>
        <div class="imp-stat-card">
            <div class="imp-stat-info">
                <strong>{{ number_format($stats['questions'] ?? 0) }}</strong>
                <span>Ngân hàng CH</span>
            </div>
        </div>
        <div class="imp-stat-card">
            <div class="imp-stat-info">
                <strong>{{ number_format($stats['exams'] ?? 0) }}</strong>
                <span>Đề thi</span>
            </div>
        </div>
    </div>

    <div class="imp-card imp-theme-question">
        <div class="imp-card-title imp-card-title-flat">
            <h4><i class="fa fa-question-circle"></i> Import Ngân hàng câu hỏi</h4>
            <a href="{{ route('ad.center.qbank.index') }}" class="btn-imp-template">
                Đi tới Ngân hàng câu hỏi <i class="fa fa-arrow-right"></i>
            </a>
        </div>
        <span class="imp-tip-text imp-tip-block">
            Sử dụng chức năng Import tại trang Ngân hàng câu hỏi để đảm bảo dữ liệu được đồng bộ chính xác và áp dụng cấu hình phân loại môn học phù hợp.
        </span>
    </div>

    <div class="imp-card imp-theme-program">
        <div class="imp-card-title imp-card-title-flat">
            <h4><i class="fa fa-sitemap"></i> Import Chương trình & Khóa học (JSON)</h4>
            <a href="{{ route('ad.center.program.import_view') }}" class="btn-imp-template">
                Đi tới Import Chương trình <i class="fa fa-arrow-right"></i>
            </a>
        </div>
        <span class="imp-tip-text imp-tip-block">
            Hệ thống đã có màn hình import chuyên biệt để tự động xử lý và phân tách Chương trình học -> Khóa học -> Bài giảng từ Edura crawler.
        </span>
    </div>

    <div class="imp-card imp-theme-result">
        <div class="imp-card-title">
            <h4><i class="fa fa-trophy"></i> Import Kết quả thi cử</h4>
            <a href="{{ route('ad.center.import.template', 'results') }}" class="btn-imp-template">
                <i class="fa fa-download"></i> Tải Template CSV
            </a>
        </div>
        <form action="{{ route('ad.center.import.results') }}" method="POST" enctype="multipart/form-data" class="imp-ajax-form" novalidate>
            @csrf
            <div class="imp-upload-area">
                <div class="imp-file-input-wrapper">
                    <div class="imp-upload-placeholder">
                        <i class="fa fa-file-text-o"></i>
                        Kéo thả hoặc click để chọn file kết quả (.csv)
                    </div>
                    <div class="imp-file-name"></div>
                    <input type="file" name="file" accept=".csv" required>
                    <div class="invalid-feedback imp-file-feedback"></div>
                </div>
                <div class="imp-form-controls">
                    <div class="imp-select-field">
                        <select name="exam_id" class="imp-select" required>
                            <option value="">-- Chọn đề thi --</option>
                            @foreach($exams ?? [] as $e)
                                <option value="{{ $e->id }}">{{ $e->title }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback imp-select-feedback"></div>
                    </div>
                    <button type="submit" class="btn-imp-submit">
                        <i class="fa fa-upload"></i> Bắt đầu Import
                    </button>
                    <span class="imp-tip-text">Định dạng file cho phép: <strong>CSV</strong>. Dung lượng tối đa: <strong>5MB</strong>.</span>
                </div>
            </div>
            <div class="imp-result-box"></div>
        </form>
    </div>

    <div class="imp-card imp-theme-student">
        <div class="imp-card-title imp-card-title-flat">
            <h4><i class="fa fa-users"></i> Import danh sách Học viên</h4>
            <a href="{{ route('ad.center.student.index') }}" class="btn-imp-template">
                Đi tới Quản lý Học viên <i class="fa fa-arrow-right"></i>
            </a>
        </div>
        <span class="imp-tip-text imp-tip-block">
            Đi tới trang Quản lý học viên, chọn lớp học phần tương ứng và sử dụng tính năng "Import Học viên" từ file Excel.
        </span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getFieldParts(field) {
        const wrapper = field ? (field.closest('.imp-file-input-wrapper') || field.closest('.imp-select-field')) : null;
        const feedback = wrapper ? wrapper.querySelector('.invalid-feedback') : null;

        return { wrapper, feedback };
    }

    function setFieldError(field, message) {
        if (!field) {
            return;
        }

        const parts = getFieldParts(field);
        field.classList.add('is-invalid');

        if (parts.wrapper) {
            parts.wrapper.classList.add('is-invalid');
        }

        if (parts.feedback) {
            parts.feedback.textContent = message || '';
            parts.feedback.classList.add('show');
        }
    }

    function clearFieldError(field) {
        if (!field) {
            return;
        }

        const parts = getFieldParts(field);
        field.classList.remove('is-invalid');

        if (parts.wrapper) {
            parts.wrapper.classList.remove('is-invalid');
        }

        if (parts.feedback) {
            parts.feedback.textContent = '';
            parts.feedback.classList.remove('show');
        }
    }

    function clearValidation(form) {
        form.querySelectorAll('.is-invalid').forEach(function(el) {
            el.classList.remove('is-invalid');
        });

        form.querySelectorAll('.invalid-feedback').forEach(function(el) {
            el.textContent = '';
            el.classList.remove('show');
        });
    }

    document.querySelectorAll('.imp-file-input-wrapper input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const wrapper = this.closest('.imp-file-input-wrapper');
            const fileNameDiv = wrapper.querySelector('.imp-file-name');
            const placeholder = wrapper.querySelector('.imp-upload-placeholder');
            clearFieldError(this);
            
            if (this.files && this.files.length > 0) {
                fileNameDiv.innerHTML = '<i class="fa fa-file-text-o"></i> ' + this.files[0].name;
                fileNameDiv.style.display = 'block';
                placeholder.style.display = 'none';
                wrapper.style.borderColor = 'var(--theme-color)';
                wrapper.style.background = 'color-mix(in srgb, var(--theme-color, #0f766e) 5%, white)';
            } else {
                fileNameDiv.style.display = 'none';
                placeholder.style.display = 'block';
                wrapper.style.borderColor = '#cbd5e1';
                wrapper.style.background = '#f8fafc';
            }
        });

        input.addEventListener('input', function() {
            clearFieldError(this);
        });

        input.addEventListener('blur', function() {
            clearFieldError(this);
        });
    });

    document.querySelectorAll('.imp-select').forEach(function(select) {
        select.addEventListener('change', function() {
            clearFieldError(this);
        });

        select.addEventListener('input', function() {
            clearFieldError(this);
        });

        select.addEventListener('blur', function() {
            clearFieldError(this);
        });
    });

    document.querySelectorAll('.imp-ajax-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.btn-imp-submit');
            const resultBox = this.querySelector('.imp-result-box');
            const fileInput = this.querySelector('input[type="file"][name="file"]');
            const examSelect = this.querySelector('select[name="exam_id"]');

            clearValidation(this);
            resultBox.style.display = 'none';
            resultBox.className = 'imp-result-box';
            resultBox.innerHTML = '';

            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                setFieldError(fileInput, 'Vui lòng tải file lên.');
                fileInput?.focus();
                return;
            }

            if (!examSelect || !examSelect.value) {
                setFieldError(examSelect, 'Vui lòng chọn đề thi.');
                examSelect?.focus();
                return;
            }

            const inputs = this.querySelectorAll('input, select, button');
            
            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xử lý...';
            const formData = new FormData(this);
            inputs.forEach(el => el.disabled = true);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(async response => {
                const data = await response.json();

                if (!response.ok && response.status === 422 && data && data.errors) {
                    if (data.errors.file && data.errors.file.length > 0) {
                        setFieldError(fileInput, data.errors.file[0]);
                    }
                    if (data.errors.exam_id && data.errors.exam_id.length > 0) {
                        setFieldError(examSelect, data.errors.exam_id[0]);
                    }

                    if (!data.errors.file && !data.errors.exam_id) {
                        resultBox.classList.add('error');
                        resultBox.innerHTML = `
                            <div class="imp-result-title"><i class="fa fa-times-circle"></i> Thất bại</div>
                            <div class="imp-result-message">${data.message || 'Có lỗi xảy ra trong quá trình xử lý.'}</div>
                        `;
                        resultBox.style.display = 'block';
                    }

                    return;
                }
                
                if (response.ok && data.ok !== false) {
                    resultBox.classList.add('success');
                    resultBox.innerHTML = `
                        <div class="imp-result-title">
                            <i class="fa fa-check-circle"></i> 
                            ${data.failed > 0 ? 'Hoàn thành một phần' : 'Thành công'}
                        </div>
                        <div class="imp-result-message">${data.message || 'Import dữ liệu thành công!'}</div>
                        <div class="imp-result-summary">
                            <i class="fa fa-info-circle"></i> Tổng số dòng: <strong>${data.total ?? 0}</strong> | 
                            Thành công: <strong class="imp-result-summary-success">${data.success ?? 0}</strong> |
                            Bỏ qua: <strong>${data.skipped ?? 0}</strong> | 
                            Thất bại: <strong class="${data.failed > 0 ? 'imp-result-summary-danger' : ''}">${data.failed ?? 0}</strong>
                        </div>
                    `;
                    resultBox.style.display = 'block';
                    
                    if (data.failed > 0 && data.errors && data.errors.length > 0) {
                        let errorHtml = '<ul class="imp-error-list">';
                        data.errors.forEach(err => {
                            errorHtml += `<li>${escapeHtml(err)}</li>`;
                        });
                        errorHtml += '</ul>';
                        resultBox.innerHTML += errorHtml;
                    }

                    this.reset();
                    const wrapper = this.querySelector('.imp-file-input-wrapper');
                    wrapper.querySelector('.imp-file-name').style.display = 'none';
                    wrapper.querySelector('.imp-upload-placeholder').style.display = 'block';
                    wrapper.style.borderColor = '#cbd5e1';
                    wrapper.style.background = '#f8fafc';
                    clearValidation(this);
                } else {
                    resultBox.classList.add('error');
                    let html = `
                        <div class="imp-result-title"><i class="fa fa-times-circle"></i> Thất bại</div>
                        <div class="imp-result-message">${data.message || 'Có lỗi xảy ra trong quá trình xử lý.'}</div>
                        <div class="imp-result-summary imp-result-summary-muted">
                            <i class="fa fa-info-circle"></i> Tổng số dòng: <strong>${data.total ?? 0}</strong> | 
                            Thành công: <strong class="imp-result-summary-success">${data.success ?? 0}</strong> |
                            Bỏ qua: <strong>${data.skipped ?? 0}</strong> | 
                            Thất bại: <strong class="imp-result-summary-error">${data.failed ?? 0}</strong>
                        </div>
                    `;
                    
                    if (data.errors && data.errors.length > 0) {
                        html += '<ul class="imp-error-list">';
                        data.errors.forEach(err => {
                            html += `<li>${escapeHtml(err)}</li>`;
                        });
                        html += '</ul>';
                    }
                    
                    resultBox.innerHTML = html;
                    resultBox.style.display = 'block';
                }
            })
            .catch(error => {
                resultBox.classList.add('error');
                resultBox.innerHTML = `
                    <div class="imp-result-title"><i class="fa fa-exclamation-triangle"></i> Lỗi hệ thống</div>
                    <div>Không thể kết nối đến máy chủ hoặc tệp tin quá giới hạn cho phép. Vui lòng thử lại.</div>
                `;
                resultBox.style.display = 'block';
            })
            .finally(() => {
                submitBtn.innerHTML = originalBtnHtml;
                inputs.forEach(el => el.disabled = false);
            });
        });
    });
});
</script>
@stop
