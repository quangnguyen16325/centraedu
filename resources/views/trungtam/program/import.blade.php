@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-import-header {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    color: #0f172a;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
}
.ctr-import-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}
.ctr-import-card h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 16px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 8px;
}
.guide-list {
    padding-left: 20px;
    margin-bottom: 16px;
    color: #475569;
    font-size: 13px;
    line-height: 1.8;
}
.guide-list li {
    margin-bottom: 6px;
}
.pg-btn {
    height: 38px;
    box-sizing: border-box !important;
    padding: 0 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all .15s;
}
.pg-btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb), .3);
}
.pg-btn-primary:hover {
    transform: translateY(-1px);
    opacity: 0.9;
}
.pg-btn-outline {
    background: #fff;
    color: var(--primary-color) !important;
    border: 1.5px solid var(--primary-color);
}
.pg-btn-outline:hover {
    background: rgba(var(--primary-rgb), 0.05);
}
.file-upload-wrapper {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    background: #f8fafc;
    transition: all 0.2s;
    margin-bottom: 20px;
}
.file-upload-wrapper:hover {
    border-color: var(--primary-color);
    background: #f1f5f9;
}
.file-upload-wrapper.is-invalid {
    border-color: #ef4444;
    background: #fef2f2;
}
.file-upload-error {
    display: none;
    margin-top: -18px;
    margin-bottom: 18px;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
}
.file-upload-error.is-visible {
    display: flex;
    align-items: center;
    gap: 6px;
}
@media(max-width: 767.98px) {
    .col-md-8.col-md-offset-2 {
        width: 100% !important;
        margin-left: 0 !important;
        float: none !important;
    }
    .ctr-import-header div[style*="display:flex"] {
        flex-wrap: wrap !important;
        gap: 12px !important;
    }
    .file-upload-wrapper {
        padding: 20px 16px !important;
    }
}
@media(max-width: 480px) {
    .ctr-import-header {
        padding: 16px !important;
    }
    .ctr-import-card {
        padding: 16px !important;
    }
    .ctr-import-card div[style*="display: flex"] {
        flex-wrap: wrap !important;
        justify-content: stretch !important;
    }
    .ctr-import-card div[style*="display: flex"] .pg-btn {
        flex: 1 1 100% !important;
        width: 100% !important;
    }
}
</style>

<div class="col-md-8 col-md-offset-2">
    @if(session('flash_message'))
    <div class="alert alert-{{ session('flash_level', 'success') }}" style="border-radius:8px">
        {{ session('flash_message') }}
    </div>
    @endif

    <x-center.page-header
        title="Nhập chương trình đào tạo"
        description="Nhập danh sách chương trình đào tạo hàng loạt từ tệp Excel hoặc CSV"
        icon="fa-upload"
        action-url="/admincp/center/chuong-trinh"
        action-label="Danh sách CT"
        action-icon="fa-arrow-left"
    />

    <div class="ctr-import-card">
        <h4><i class="fa fa-file-excel-o"></i> Tải lên tệp dữ liệu</h4>
        
        <form id="programImportForm" action="/admincp/center/chuong-trinh/import" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            
            <label for="fileInput" class="file-upload-wrapper" style="display: block !important; cursor: pointer !important; margin-bottom: 32px !important;">
                <div style="font-size:40px;margin-bottom:12px">📥</div>
                <p style="font-weight:600;color:#334155;margin:0 0 4px">Kéo thả tệp vào đây hoặc nhấn để chọn</p>
                <p style="font-size:12px;color:#64748b;margin:0 0 16px">Hỗ trợ các định dạng .xlsx, .xls, .csv</p>
                
                <div id="file-info" style="display: none; margin-top: 12px; padding: 8px 16px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #334155; font-weight: 600; gap: 8px; justify-content: center;">
                    <i class="fa fa-file-excel-o" style="color: #15803d; font-size: 16px;"></i> <span id="file-name">Tên tệp tin.xlsx</span>
                </div>
                
                <input type="file" id="fileInput" name="file" accept=".xlsx,.xls,.csv" required style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0;">
            </label>
            <div id="fileUploadError" class="file-upload-error" role="alert">
                <i class="fa fa-exclamation-circle"></i><span></span>
            </div>

            <div style="display: flex !important; gap: 12px !important; justify-content: flex-end !important; margin-top: 20px !important; flex-wrap: wrap !important;">
                <a href="https://docs.google.com/spreadsheets/d/1s9ni5JVAtCVo7h1YtfDw4V3ngZWjOuHS/export?format=xlsx" class="pg-btn pg-btn-outline" style="flex:1 1 auto; min-width:0;">
                    <i class="fa fa-download"></i> Tải file mẫu Excel
                </a>
                <button type="submit" class="pg-btn pg-btn-primary" style="flex:1 1 auto; min-width:0;">
                    <i class="fa fa-upload"></i> Bắt đầu nhập dữ liệu
                </button>
            </div>
        </form>
    </div>

    <div class="ctr-import-card">
        <h4><i class="fa fa-info-circle"></i> Hướng dẫn nhập dữ liệu</h4>
        <p style="color:#334155;font-size:13px;font-weight:600">Hệ thống hỗ trợ 2 định dạng file mẫu:</p>
        <div style="margin-bottom:16px;font-size:13px;color:#475569">
            <strong>1. Định dạng cơ bản (9 cột):</strong> Chỉ import danh sách thông tin chung của Chương trình.<br>
            <strong>2. Định dạng đầy đủ trọn gói (17 cột):</strong> Tự động khởi tạo Chương trình &rarr; Môn học &rarr; Bài học &rarr; Video/Bài giảng.
        </div>
        <p style="color:#334155;font-size:13px;font-weight:600">Chi tiết 17 cột trong tệp dữ liệu mẫu đầy đủ:</p>
        <ul class="guide-list">
            <li><strong>Cột 1 (STT):</strong> Số thứ tự của dòng (1, 2, 3...).</li>
            <li><strong>Cột 2 (Tên khóa học / Chương trình):</strong> Tên chương trình đào tạo (Điền ở dòng đầu tiên của chương trình).</li>
            <li><strong>Cột 3 (Tác giả):</strong> Tên tác giả hoặc đơn vị / giảng viên phụ trách.</li>
            <li><strong>Cột 4 (Ảnh đại diện):</strong> Đường dẫn URL ảnh đại diện chương trình (Nếu có).</li>
            <li><strong>Cột 5 (Mục tiêu khóa học):</strong> Mục tiêu chuẩn đầu ra tổng quan.</li>
            <li><strong>Cột 6 (Mô tả):</strong> Mô tả tóm tắt nội dung chương trình.</li>
            <li><strong>Cột 7 (Danh mục):</strong> Tên danh mục (Ví dụ: Sơ cấp N5, Luyện thi JLPT...).</li>
            <li><strong>Cột 8 (Quy định đăng ký):</strong> Quy định, điều kiện dành cho học viên đăng ký.</li>
            <li><strong>Cột 9 (Điều kiện tốt nghiệp):</strong> Điều kiện để hoàn thành và cấp chứng chỉ.</li>
            <li><strong>Cột 10 (Môn học):</strong> Tên môn học / học phần thuộc chương trình.</li>
            <li><strong>Cột 11 (Giáo trình):</strong> Tên hoặc đường dẫn giáo trình tài liệu.</li>
            <li><strong>Cột 12 (Bài học):</strong> Tên bài học / buổi học / chương (Ví dụ: Bài 1: Bảng chữ cái Hiragana).</li>
            <li><strong>Cột 13 (Tên video):</strong> Tiêu đề bài giảng / video chi tiết.</li>
            <li><strong>Cột 14 (Link video):</strong> URL đường dẫn video bài giảng (.mp4, stream...).</li>
            <li><strong>Cột 15 (Mô tả video):</strong> Nội dung tóm tắt của video bài giảng.</li>
            <li><strong>Cột 16 (Convert link):</strong> Điền <code>x</code> hoặc <code>1</code> nếu muốn tự động chuyển đổi định dạng HLS stream.</li>
            <li><strong>Cột 17 (Cho phép xem trước):</strong> Điền <code>x</code> hoặc <code>1</code> nếu bài học này cho phép học thử / xem trước miễn phí.</li>
        </ul>
        
        <div style="background:#fffbeb;border-left:4px solid #f59e0b;padding:12px;border-radius:0 8px 8px 0;font-size:12.5px;color:#b45309">
            <strong>Nguyên tắc kế thừa dòng:</strong> Với các video/bài học tiếp theo thuộc cùng một Môn học hoặc Chương trình, bạn chỉ cần điền thông tin Bài học & Video và để trống các cột Khóa học / Môn học phía trước. Hệ thống sẽ tự động gán vào Môn học và Chương trình tương ứng phía trên.
        </div>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'programImportNoticeModal',
    'titleId' => 'programImportNoticeModalTitle',
    'titleTextId' => 'programImportNoticeModalTitleText',
    'contentId' => 'programImportNoticeModalMessage',
    'confirmId' => 'programImportNoticeModalConfirm',
    'icon' => 'fa-info-circle',
    'title' => 'Thông báo',
    'message' => '',
    'confirmText' => 'Đã hiểu',
    'showCancel' => false,
])
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.querySelector('.file-upload-wrapper');
    const fileInput = document.getElementById('fileInput');
    const fileInfo = document.getElementById('file-info');
    const fileName = document.getElementById('file-name');
    const form = document.getElementById('programImportForm');
    const fileError = document.getElementById('fileUploadError');
    const noticeModal = document.getElementById('programImportNoticeModal');
    const noticeTitle = document.getElementById('programImportNoticeModalTitleText');
    const noticeMessage = document.getElementById('programImportNoticeModalMessage');
    const noticeConfirm = document.getElementById('programImportNoticeModalConfirm');

    if (!wrapper || !fileInput) return;

    const setFileError = message => {
        wrapper.classList.toggle('is-invalid', Boolean(message));
        fileError?.classList.toggle('is-visible', Boolean(message));

        if (message && fileError) {
            fileError.querySelector('span').textContent = message;
        }
    };

    const showNotice = (title, message) => {
        if (!noticeModal || !noticeTitle || !noticeMessage || !noticeConfirm) {
            return;
        }

        const close = () => {
            noticeModal.classList.remove('is-visible');
            noticeModal.setAttribute('aria-hidden', 'true');
        };

        noticeTitle.textContent = title;
        noticeMessage.textContent = message;
        noticeModal.classList.add('is-visible');
        noticeModal.setAttribute('aria-hidden', 'false');
        noticeConfirm.onclick = close;
        noticeModal.onclick = event => {
            if (event.target === noticeModal) {
                close();
            }
        };
    };

    const validateFile = () => {
        const file = fileInput.files[0];

        if (!file) {
            return 'Vui lòng chọn tệp dữ liệu trước khi bắt đầu nhập.';
        }

        const extension = file.name.split('.').pop()?.toLowerCase();

        if (!['xlsx', 'xls', 'csv'].includes(extension)) {
            return 'Tệp không đúng định dạng. Vui lòng chọn tệp .xlsx, .xls hoặc .csv.';
        }

        return '';
    };

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            fileName.textContent = e.target.files[0].name;
            fileInfo.style.display = 'inline-flex';
            fileInfo.style.alignItems = 'center';
        } else {
            fileInfo.style.display = 'none';
        }

        setFileError('');
    });

    wrapper.addEventListener('dragover', function(e) {
        e.preventDefault();
        wrapper.style.borderColor = 'var(--primary-color)';
        wrapper.style.background = '#f1f5f9';
    });

    wrapper.addEventListener('dragleave', function(e) {
        e.preventDefault();
        wrapper.style.borderColor = '#cbd5e1';
        wrapper.style.background = '#f8fafc';
    });

    wrapper.addEventListener('drop', function(e) {
        e.preventDefault();
        wrapper.style.borderColor = '#cbd5e1';
        wrapper.style.background = '#f8fafc';
        
        if (e.dataTransfer.files.length > 0) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    form?.addEventListener('submit', event => {
        const error = validateFile();

        if (!error) {
            return;
        }

        event.preventDefault();
        setFileError(error);
        showNotice('Chưa thể nhập dữ liệu', error);
    });
});
</script>
@endsection
