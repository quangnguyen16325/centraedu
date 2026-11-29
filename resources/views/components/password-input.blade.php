@props(['id' => 'login-password'])

<style>
.auth-password-field{position:relative}
.auth-password-field input{width:100%;padding:10px 44px 10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;font-family:Inter,sans-serif}
.auth-password-field input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1)}
.auth-password-field button.auth-password-toggle{position:absolute;top:50%;right:12px;transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:24px;height:24px;margin:0;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none;color:#64748b;cursor:pointer;appearance:none}
.auth-password-field button.auth-password-toggle:hover,.auth-password-field button.auth-password-toggle:focus,.auth-password-field button.auth-password-toggle:active{background:transparent;box-shadow:none}
.auth-password-field button.auth-password-toggle:hover{color:#334155}
.auth-password-field button.auth-password-toggle:focus-visible{outline:2px solid #3b82f6;outline-offset:2px}
.auth-password-toggle svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.auth-password-toggle svg[hidden]{display:none}
</style>

<div class="auth-password-field">
    <input id="{{ $id }}" type="password" name="password" placeholder="Nhập mật khẩu" autocomplete="current-password" enterkeyhint="done" required>
    <button type="button" class="auth-password-toggle" aria-label="Hiện mật khẩu" aria-controls="{{ $id }}" aria-pressed="false" title="Hiện mật khẩu">
        <svg data-eye-show viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg data-eye-hide viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m3 3 18 18"/><path d="M10.6 5.1A11 11 0 0 1 12 5c6.5 0 10 7 10 7a14.6 14.6 0 0 1-3.2 4.1M6.1 6.1C3.5 7.9 2 12 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.2-.8"/><path d="M10 10a3 3 0 0 0 4 4"/></svg>
    </button>
</div>
<script>
document.currentScript.previousElementSibling.querySelector('.auth-password-toggle').addEventListener('click', function () {
    const input = this.parentElement.querySelector('input');
    const showPassword = input.type === 'password';
    input.type = showPassword ? 'text' : 'password';
    this.setAttribute('aria-label', showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    this.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
    this.title = showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu';
    this.querySelector('[data-eye-show]').hidden = showPassword;
    this.querySelector('[data-eye-hide]').hidden = !showPassword;
});
</script>
