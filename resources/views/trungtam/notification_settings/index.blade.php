@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<style>
    #notificationSettingPage{font-family:Inter,system-ui,-apple-system,sans-serif}
    #notificationSettingPage .center-form-select{z-index:2}
    #notificationSettingPage .center-form-select.is-open{z-index:30}
    .ns-intro{display:flex;gap:12px;align-items:flex-start;margin:0 0 16px;padding:14px 16px;border:1px solid #e2e8f0;border-radius:14px;background:#f8fafc;color:#475569;font-size:13px;line-height:1.6}
    .ns-intro i{color:#1E3A8A;font-size:18px;margin-top:2px}
    .ns-card{margin-bottom:16px;border:1px solid #e2e8f0;border-radius:16px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.04)}
    .ns-card-head{display:flex;gap:14px;align-items:flex-start;padding:16px 18px;border-bottom:1px solid #eef2f7}
    .ns-card-icon{flex:0 0 40px;height:40px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;background:rgba(30, 58, 138,.08);color:#1E3A8A;font-size:18px}
    .ns-card-title{margin:0 0 4px;color:#0f172a;font-size:15px;font-weight:800}
    .ns-vars{margin:0;color:#64748b;font-size:12px;line-height:1.8}
    .ns-vars code{display:inline-block;margin:0 2px 2px 0;padding:1px 6px;border-radius:6px;background:#f1f5f9;color:#475569;font-size:11px}
    .ns-recipients{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}
    .ns-recipient{padding:16px 18px;min-width:0}
    .ns-recipient+.ns-recipient{border-left:1px solid #eef2f7}
    .ns-recipient-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700}
    .ns-recipient-badge.is-student{background:#eff6ff;color:#1d4ed8}
    .ns-recipient-badge.is-teacher{background:#ecfdf5;color:#047857}
    .ns-trigger{margin:8px 0 12px;color:#64748b;font-size:12.5px;line-height:1.55;min-height:38px}
    .ns-toggles{display:flex;flex-wrap:wrap;gap:10px 18px;margin-bottom:12px}
    .ns-switch{position:relative;display:inline-flex;align-items:center;gap:9px;margin:0;color:#334155;font-size:13px;font-weight:600;cursor:pointer;user-select:none}
    .ns-switch input{position:absolute;opacity:0;width:1px;height:1px}
    .ns-switch-track{position:relative;flex:0 0 38px;height:22px;border-radius:999px;background:#cbd5e1;transition:background .2s}
    .ns-switch-track::after{content:"";position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.25);transition:transform .2s}
    .ns-switch input:checked+.ns-switch-track{background:#1E3A8A}
    .ns-switch input:checked+.ns-switch-track::after{transform:translateX(16px)}
    .ns-switch input:focus-visible+.ns-switch-track{box-shadow:0 0 0 3px rgba(30, 58, 138,.2)}
    .ns-template-label{display:block;margin-bottom:6px;color:#64748b;font-size:11px;font-weight:700;letter-spacing:.45px;text-transform:uppercase}
    .ns-template{transition:opacity .2s}
    .ns-template.is-muted{opacity:.55}
    .ns-template-actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:8px}
    .ns-link-btn{display:inline-flex;align-items:center;gap:6px;height:32px;padding:0 11px;border:1px solid #d7e0ec;border-radius:9px;background:#fff;color:#475569;font-size:12px;font-weight:700;text-decoration:none!important;cursor:pointer}
    .ns-link-btn:hover{border-color:#94a3b8;color:#0f172a}
    .ns-save-bar{position:sticky;bottom:0;z-index:5;display:flex;justify-content:flex-end;gap:10px;margin:4px 0 8px;padding:12px 0;background:linear-gradient(180deg,rgba(248,250,252,0),#f8fafc 35%)}
    .ns-save-btn{height:44px;min-width:170px;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:11px;background:linear-gradient(135deg,#681616,#1E3A8A);color:#fff;font-size:14px;font-weight:700;box-shadow:0 4px 10px rgba(30, 58, 138,.22);cursor:pointer}
    .ns-modal{position:fixed;inset:0;z-index:100100;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(15,23,42,.48)}
    .ns-modal.is-open{display:flex}
    .ns-modal-box{width:100%;max-width:440px;padding:20px;border-radius:16px;background:#fff;box-shadow:0 20px 60px rgba(0,0,0,.2)}
    .ns-modal-title{margin:0 0 4px;color:#0f172a;font-size:16px;font-weight:800}
    .ns-modal-sub{margin:0 0 14px;color:#64748b;font-size:12.5px}
    .ns-modal-input{box-sizing:border-box;width:100%;height:46px;padding:0 14px;border:1px solid #d7e0ec;border-radius:12px;color:#334155;font-size:14px;outline:0}
    .ns-modal-input:focus{border-color:#94a3b8;box-shadow:0 0 0 3px rgba(148,163,184,.15)}
    .ns-modal-message{display:none;margin-top:10px;font-size:13px}
    .ns-modal-message.is-error{display:block;color:#dc2626}
    .ns-modal-message.is-success{display:block;color:#047857}
    .ns-modal-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:18px}
    .ns-modal-btn{height:40px;min-width:100px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 15px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer}
    .ns-modal-cancel{border:1px solid #d7e0ec;background:#fff;color:#64748b}
    .ns-modal-submit{border:0;background:#1E3A8A;color:#fff}
    .ns-modal-submit[disabled]{opacity:.65;cursor:wait}
    @media(max-width:767px){
        .ns-recipients{grid-template-columns:minmax(0,1fr)}
        .ns-recipient+.ns-recipient{border-left:0;border-top:1px solid #eef2f7}
        .ns-trigger{min-height:0}
        .ns-save-btn{width:100%}
    }
</style>

<div class="col-md-12" id="notificationSettingPage">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-bell-o"
        :action-url="$emailTemplateIndexUrl"
        action-label="Quản lý mẫu email"
        action-icon="fa-envelope-o"
    />

    @if($loadError)
        <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">Không thể tải cài đặt đã lưu. Trang đang hiển thị cấu hình mặc định.</div>
    @endif

    <div class="ns-intro">
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        <div>Mỗi mục tiêu có cấu hình riêng cho <strong>Học viên</strong> và <strong>Giáo viên</strong>: bật thông báo trong hệ thống, bật gửi email và chọn mẫu email. Mẫu email được quản lý trong <strong>Mẫu Email</strong> (loại "Thông báo hệ thống") và có thể dùng các biến bên dưới tiêu đề mỗi mục.</div>
    </div>

    <form method="POST" action="{{ route($updateRoute) }}" id="notificationSettingForm">
        @csrf
        @foreach($events as $eventKey => $event)
            <section class="ns-card" data-event="{{ $eventKey }}">
                <header class="ns-card-head">
                    <span class="ns-card-icon"><i class="fa {{ $event['icon'] }}" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="ns-card-title">{{ $event['label'] }}</h3>
                        <p class="ns-vars">Biến dùng trong mẫu:
                            @foreach($event['variables'] as $variable => $variableLabel)
                                <code title="{{ $variableLabel }}">&#123;&#123;{{ $variable }}&#125;&#125;</code>
                            @endforeach
                        </p>
                    </div>
                </header>
                <div class="ns-recipients">
                    @foreach($event['recipients'] as $recipientKey => $setting)
                        @php
                            $fieldPrefix = "settings[{$eventKey}][{$recipientKey}]";
                            $templateSelectId = "nsTemplate_{$eventKey}_{$recipientKey}";
                            $emailEnabled = (bool)old("settings.{$eventKey}.{$recipientKey}.email", $setting['email']);
                        @endphp
                        <div class="ns-recipient" data-recipient="{{ $recipientKey }}">
                            <span class="ns-recipient-badge {{ 'student' === $recipientKey ? 'is-student' : 'is-teacher' }}">
                                <i class="fa {{ 'student' === $recipientKey ? 'fa-user' : 'fa-id-badge' }}" aria-hidden="true"></i> {{ $setting['label'] }}
                            </span>
                            <p class="ns-trigger">{{ $setting['trigger'] }}</p>
                            <div class="ns-toggles">
                                <label class="ns-switch">
                                    <input type="hidden" name="{{ $fieldPrefix }}[in_app]" value="0">
                                    <input type="checkbox" name="{{ $fieldPrefix }}[in_app]" value="1" @checked(old("settings.{$eventKey}.{$recipientKey}.in_app", $setting['in_app']))>
                                    <span class="ns-switch-track" aria-hidden="true"></span>
                                    Thông báo trong hệ thống
                                </label>
                                <label class="ns-switch">
                                    <input type="hidden" name="{{ $fieldPrefix }}[email]" value="0">
                                    <input type="checkbox" name="{{ $fieldPrefix }}[email]" value="1" class="ns-email-toggle" @checked($emailEnabled)>
                                    <span class="ns-switch-track" aria-hidden="true"></span>
                                    Gửi email
                                </label>
                            </div>
                            <div class="ns-template {{ $emailEnabled ? '' : 'is-muted' }}">
                                <span class="ns-template-label">Mẫu email</span>
                                <x-center.form-select
                                    :id="$templateSelectId"
                                    :name="$fieldPrefix . '[email_template_id]'"
                                    :options="$templateOptions"
                                    :selected="(string)old('settings.' . $eventKey . '.' . $recipientKey . '.email_template_id', $setting['email_template_id'])"
                                />
                                <div class="ns-template-actions">
                                    <button type="button" class="ns-link-btn" data-test-event="{{ $eventKey }}" data-test-recipient="{{ $recipientKey }}" data-test-select="{{ $templateSelectId }}" data-test-label="{{ $event['label'] }} – {{ $setting['label'] }}">
                                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i> Gửi thử
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="ns-save-bar">
            <button type="submit" class="ns-save-btn"><i class="fa fa-save" aria-hidden="true"></i> Lưu cài đặt</button>
        </div>
    </form>
</div>

<div class="ns-modal" id="nsTestModal" role="dialog" aria-modal="true" aria-labelledby="nsTestTitle">
    <div class="ns-modal-box">
        <h4 class="ns-modal-title" id="nsTestTitle">Gửi email thử</h4>
        <p class="ns-modal-sub" id="nsTestSubtitle"></p>
        <input type="email" class="ns-modal-input" id="nsTestEmail" placeholder="Nhập email nhận thử" autocomplete="email">
        <div class="ns-modal-message" id="nsTestMessage" role="status"></div>
        <div class="ns-modal-actions">
            <button type="button" class="ns-modal-btn ns-modal-cancel" id="nsTestCancel">Đóng</button>
            <button type="button" class="ns-modal-btn ns-modal-submit" id="nsTestSubmit"><i class="fa fa-paper-plane"></i> Gửi thử</button>
        </div>
    </div>
</div>

<script>
(function () {
    const testUrl = @json(route($testRoute));
    const csrfToken = document.querySelector('#notificationSettingForm input[name="_token"]').value;
    const modal = document.getElementById('nsTestModal');
    const emailInput = document.getElementById('nsTestEmail');
    const message = document.getElementById('nsTestMessage');
    const submitBtn = document.getElementById('nsTestSubmit');
    let current = null;

    document.querySelectorAll('.ns-email-toggle').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            toggle.closest('.ns-recipient').querySelector('.ns-template').classList.toggle('is-muted', !toggle.checked);
        });
    });

    function showMessage(text, isError) {
        message.textContent = text;
        message.className = 'ns-modal-message ' + (isError ? 'is-error' : 'is-success');
    }

    function closeModal() {
        modal.classList.remove('is-open');
        current = null;
    }

    document.querySelectorAll('[data-test-event]').forEach(function (button) {
        button.addEventListener('click', function () {
            current = {
                event: button.dataset.testEvent,
                recipient: button.dataset.testRecipient,
                select: document.getElementById(button.dataset.testSelect),
            };
            document.getElementById('nsTestSubtitle').textContent = button.dataset.testLabel + '. Email dùng dữ liệu mẫu và mẫu email đang chọn.';
            message.className = 'ns-modal-message';
            message.textContent = '';
            modal.classList.add('is-open');
            emailInput.focus();
        });
    });

    document.getElementById('nsTestCancel').addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    submitBtn.addEventListener('click', async function () {
        if (!current) {
            return;
        }

        submitBtn.disabled = true;

        try {
            const response = await fetch(testUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    event: current.event,
                    recipient: current.recipient,
                    email: emailInput.value.trim(),
                    email_template_id: current.select ? current.select.value : '',
                }),
            });
            const payload = await response.json().catch(function () { return {}; });

            if (response.ok && payload.status === 1) {
                showMessage(payload.message, false);
            } else {
                const firstError = payload.errors ? Object.values(payload.errors)[0] : null;
                showMessage(Array.isArray(firstError) ? firstError[0] : (payload.message || 'Không thể gửi email thử.'), true);
            }
        } catch (error) {
            showMessage('Không thể kết nối máy chủ. Vui lòng thử lại.', true);
        } finally {
            submitBtn.disabled = false;
        }
    });
})();
</script>
@endsection
