@php
    $hvBase = $hvBase ?? (config('app.is_center') ? '/hoc-vien' : '/sv/center');
    $defaultLayout = (session('is_center_sv') && empty($guestAccessToken))
        ? 'trungtam.center_sv_master'
        : 'center.frontend_master';
@endphp
@extends(request()->boolean('iframe') ? 'trungtam.hocvien.iframe_exam_master' : ($layout ?? $defaultLayout))
@section("title", "Xác thực mật khẩu bài thi — " . ($exam->title ?? 'Mật khẩu'))
@section("page_title", "Xác thực mật khẩu bài thi")

@section("content")
<style>
.tp-page .center-page-header {
    background: linear-gradient(105deg, #111827, #202a50 58%, #3730a3);
    margin-bottom: 24px;
}

.tp-page .center-page-header-copy {
    flex: 1 1 320px;
    min-width: 0;
}

.tp-page .center-page-header-copy > div:not(.center-page-header-icon) {
    flex: 1 1 auto;
    min-width: 0;
}

.tp-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 0 48px;
}

.tp-inner {
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
}

.tp-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
    text-align: center;
}

.tp-card__header {
    padding: 36px 32px 24px;
}

.tp-icon-box {
    width: 60px;
    height: 60px;
    background: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
    color: var(--primary-color, #0D1830);
    border: 1px solid rgba(var(--primary-rgb, 13, 24, 48), 0.18);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin: 0 auto 18px;
}

.tp-card__header h2 {
    font-size: 21px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 8px;
}

.tp-card__header p {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

.tp-card__body {
    padding: 0 32px 32px;
}

.tp-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 20px;
    text-align: left;
}

.tp-input-wrap {
    position: relative;
    margin-bottom: 20px;
}

.tp-input {
    width: 100%;
    height: 50px;
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    padding: 0 48px 0 18px;
    font-size: 17px;
    color: #0f172a;
    text-align: center;
    letter-spacing: 0.08em;
    transition: all 0.2s ease;
}

.tp-input:focus {
    background: #ffffff;
    border-color: var(--primary-color, #0D1830);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 13, 24, 48), 0.12);
    outline: none;
}

.tp-toggle-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border: none;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.tp-btn-submit {
    width: 100%;
    height: 48px;
    background: var(--primary-color, #0D1830);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.tp-btn-submit:hover {
    background: var(--primary-dark, #071026);
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 13, 24, 48), 0.25);
}

.tp-card__footer {
    padding: 18px 32px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
}

.tp-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #475569;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.tp-btn-back:hover {
    color: #0f172a;
    text-decoration: none;
}
</style>

<div class="tp-page">
    <x-center.page-header
        :title="$exam->title ?? 'Xác thực mật khẩu bài thi'"
        :description="$exam->ten_lop ?? 'Bài thi được bảo vệ bằng mật khẩu'"
        icon="fa-lock"
        :action-url="$hvBase . '/thi'"
        action-label="Danh sách bài thi"
        action-icon="fa-arrow-left"
    />

    <div class="tp-wrapper">
        <div class="tp-inner">
            <div class="tp-card">
                <div class="tp-card__header">
                    <div class="tp-icon-box">
                        <i class="fa fa-lock"></i>
                    </div>
                    <h2>Yêu cầu mật khẩu bài thi</h2>
                    <p>Bài thi <strong>"{{ $exam->title }}"</strong> yêu cầu mật khẩu để bắt đầu làm bài. Vui lòng nhập mật khẩu do giảng viên cung cấp.</p>
                </div>

                <div class="tp-card__body">
                    @if(request()->has('exam_password'))
                        <div class="tp-alert">
                            <i class="fa fa-exclamation-circle"></i>
                            <span>Mật khẩu không chính xác. Vui lòng kiểm tra và thử lại.</span>
                        </div>
                    @endif

                    <form action="" method="GET" class="tp-form">
                        @if(request()->boolean('iframe'))
                            <input type="hidden" name="iframe" value="1">
                        @endif
                        @if(request()->integer('class_id') > 0)
                            <input type="hidden" name="class_id" value="{{ request()->integer('class_id') }}">
                        @endif
                        <div class="tp-input-wrap">
                            <input
                                type="password"
                                name="exam_password"
                                id="exam_password"
                                class="tp-input"
                                placeholder="Nhập mật khẩu bài thi"
                                required
                                autofocus
                                autocomplete="off"
                            >
                            <button type="button" class="tp-toggle-btn" id="toggle_pass" onclick="togglePass()" title="Hiện/Ẩn mật khẩu">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>

                        <button type="submit" class="tp-btn-submit">
                            <span>Vào làm bài</span>
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <div class="tp-card__footer">
                    <a href="{{ $hvBase . '/thi' }}" class="tp-btn-back">
                        <i class="fa fa-arrow-left"></i> Quay lại danh sách bài thi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass() {
    var input = document.getElementById('exam_password');
    var icon = document.querySelector('#toggle_pass i');
    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
