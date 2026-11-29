@extends('admincp.ad_master')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
.invite-page { font-family: 'Inter', -apple-system, sans-serif; max-width: 800px; margin: 0 auto; }

/* Header */
.inv-header {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    border-radius: 16px;
    padding: 24px 30px;
    margin-bottom: 24px;
    color: #fff;
    box-shadow: 0 10px 25px rgba(124, 58, 237, 0.2);
    position: relative;
    overflow: hidden;
}
.inv-header::after {
    content: '\f1d8';
    font-family: FontAwesome;
    position: absolute;
    right: 20px;
    top: -10px;
    font-size: 100px;
    opacity: 0.1;
    transform: rotate(-15deg);
}
.inv-header h2 { margin: 0; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
.inv-header p { margin: 6px 0 0; opacity: 0.85; font-size: 14px; }

/* Info Card */
.inv-info-card {
    background: #eff6ff;
    border-left: 4px solid #3b82f6;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 24px;
    color: #1e3a8a;
    font-size: 13.5px;
    line-height: 1.6;
}
.inv-info-card strong { color: #1e40af; }

/* Form Card */
.inv-form-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 28px;
}
.inv-form-group { margin-bottom: 20px; }
.inv-form-group label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 10px;
    font-size: 14px;
}
.inv-form-group textarea {
    width: 100%;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    padding: 14px;
    font-size: 14px;
    min-height: 160px;
    outline: none;
    transition: all .2s;
    font-family: 'Inter', monospace;
    resize: vertical;
}
.inv-form-group textarea:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
}

/* Actions */
.inv-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}
.inv-btn-submit {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: #fff;
    border: none;
    padding: 12px 24px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
}
.inv-btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(124, 58, 237, 0.3); }

.inv-btn-back {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    padding: 12px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.inv-btn-back:hover { background: #e2e8f0; color: #1e293b; }
</style>

<div class="invite-page">
    <div class="inv-header">
        <h2><i class="fa fa-envelope-open-o"></i> Công cụ Gửi lời mời & Kích hoạt</h2>
        <p>Gửi email hàng loạt kèm đường dẫn bảo mật để người dùng tạo mật khẩu</p>
    </div>

    <div class="inv-info-card">
        <i class="fa fa-info-circle"></i> <strong>Giải thích tính năng:</strong> Tính năng này dùng để cấp quyền truy cập hệ thống hàng loạt cho <strong>Sinh viên mới</strong> hoặc <strong>Giảng viên thỉnh giảng</strong>. Hệ thống sẽ gửi một email tự động tới các địa chỉ được nhập, kèm theo đường link để họ tự đặt mật khẩu và kích hoạt tài khoản. Nếu hiện tại chưa diễn ra kỳ tuyển sinh, tính năng này thường ít được dùng.
    </div>

    <div class="inv-form-card">
        <form method="POST" action="/admincp/invite/store">
            {{ csrf_field() }}
            
            <div class="inv-form-group">
                <label for="emails"><i class="fa fa-address-book-o" style="color:#7c3aed"></i> Nhập danh sách thư điện tử (Email)</label>
                <textarea name="emails" id="emails" placeholder="sv1@vku.udn.vn&#10;sv2@vku.udn.vn&#10;... (mỗi email một dòng hoặc cách nhau bằng dấu phẩy)"></textarea>
            </div>

            <div class="inv-actions">
                <button type="submit" class="inv-btn-submit"><i class="fa fa-paper-plane"></i> Gửi tự động</button>
                <a href="/admincp" class="inv-btn-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
            </div>
        </form>
    </div>
</div>
@stop