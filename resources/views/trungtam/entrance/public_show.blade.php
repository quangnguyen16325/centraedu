@extends('center.frontend_master')

@section('title', $test->title . ' — Kiểm tra đầu vào')

@section('content')
<style>
.pt-public-container{max-width:880px;margin:36px auto;padding:0 20px;font-family:Inter,system-ui,-apple-system,sans-serif;color:#0f172a}
.pt-card{background:#fff;border-radius:18px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,.05);overflow:hidden}
.pt-hero-banner{position:relative;width:100%;height:240px;background:#1e293b;overflow:hidden}
.pt-hero-banner img{width:100%;height:100%;object-fit:cover;opacity:.9}
.pt-hero-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(15,23,42,.85) 0%,rgba(15,23,42,.2) 100%);display:flex;align-items:flex-end;padding:24px 28px}
.pt-hero-title{color:#fff;font-size:24px;font-weight:800;margin:0 0 6px;line-height:1.3}
.pt-hero-subtitle{color:#cbd5e1;font-size:13px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}

.pt-body{padding:28px}
.pt-info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px}
.pt-info-card{display:flex;align-items:center;gap:12px;padding:14px 16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px}
.pt-info-icon{width:40px;height:40px;border-radius:10px;background:#fee2e2;color:var(--primary-color,#1E3A8A);display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.pt-info-label{font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
.pt-info-value{font-size:14px;font-weight:700;color:#1e293b}

.pt-desc{font-size:14px;line-height:1.6;color:#475569;margin-bottom:28px;padding-bottom:24px;border-bottom:1px solid #f1f5f9;white-space:pre-line}

.pt-alert{display:flex;align-items:flex-start;gap:14px;padding:18px 20px;border-radius:12px;margin-bottom:24px}
.pt-alert-danger{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
.pt-alert-warning{background:#fffbeb;border:1px solid #fde68a;color:#92400e}
.pt-alert-info{background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af}
.pt-alert-icon{font-size:22px;flex-shrink:0;margin-top:2px}
.pt-alert-title{font-size:15px;font-weight:700;margin:0 0 4px}
.pt-alert-msg{font-size:13px;line-height:1.5;margin:0}

.pt-form-section{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:24px}
.pt-form-title{font-size:16px;font-weight:700;color:#1e293b;margin:0 0 16px;display:flex;align-items:center;gap:8px}
.pt-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.pt-form-group{margin:0}
.pt-form-group.full{grid-column:1/-1}
.pt-form-group label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px}
.pt-form-control{width:100%;height:44px;padding:0 14px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;color:#0f172a;background:#fff;transition:border-color .15s ease}
.pt-form-control:focus{border-color:var(--primary-color,#1E3A8A);outline:none;box-shadow:0 0 0 3px rgba(30, 58, 138,.12)}
.pt-btn-start{width:100%;height:48px;border:none;border-radius:10px;background:var(--primary-color,#1E3A8A);color:#fff;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;margin-top:20px;box-shadow:0 6px 16px rgba(30, 58, 138,.2);transition:background .15s ease}
.pt-btn-start:hover{background:var(--primary-dark,#172554)}

.pt-resume-box{background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.pt-resume-title{font-size:14px;font-weight:700;color:#065f46;margin:0 0 2px}
.pt-resume-sub{font-size:12px;color:#047857;margin:0}
.pt-btn-resume{height:40px;padding:0 20px;border-radius:8px;background:#059669;color:#fff;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.pt-btn-resume:hover{background:#047857;color:#fff}

.pt-tabs-nav{display:flex;background:#e2e8f0;padding:4px;border-radius:10px;gap:4px;margin-bottom:18px}
.pt-tab-btn{flex:1;height:42px;border:none;border-radius:8px;background:transparent;font-size:14px;font-weight:700;color:#64748b;display:inline-flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:all .15s ease}
.pt-tab-btn:hover{color:#1e293b;background:rgba(255,255,255,.5)}
.pt-tab-btn.active{background:#fff;color:var(--primary-color,#1E3A8A);box-shadow:0 2px 6px rgba(0,0,0,.06)}
.pt-tab-content{margin-top:6px}
.pt-tab-pane{display:none}
.pt-tab-pane.active{display:block}
.pt-tab-notice{font-size:13px;color:#475569;background:#f1f5f9;border-left:3px solid var(--primary-color,#1E3A8A);padding:10px 14px;border-radius:0 8px 8px 0;margin-bottom:16px;line-height:1.5}

@media(max-width:767px){
    .pt-info-grid{grid-template-columns:1fr;gap:10px}
    .pt-form-grid{grid-template-columns:1fr}
    .pt-hero-banner{height:180px}
    .pt-hero-title{font-size:19px}
    .pt-body{padding:20px 16px}
}
</style>

<div class="pt-public-container">
    @if(session('error'))
        <div class="pt-alert pt-alert-danger">
            <i class="fa fa-exclamation-circle pt-alert-icon" aria-hidden="true"></i>
            <div>
                <h4 class="pt-alert-title">Thông báo</h4>
                <p class="pt-alert-msg">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="pt-card">
        <div class="pt-hero-banner">
            <img src="{{ $imageUrl }}" alt="{{ $test->title }}" onerror="this.src='/images/default-exam.png'">
            <div class="pt-hero-overlay">
                <div>
                    <h1 class="pt-hero-title">{{ $test->title }}</h1>
                    <div class="pt-hero-subtitle">
                        <span><i class="fa fa-calendar" aria-hidden="true"></i> Thời gian mở: {{ $test->start_at ? \Carbon\Carbon::parse($test->start_at)->format('H:i d/m/Y') : '—' }} – {{ $test->end_at ? \Carbon\Carbon::parse($test->end_at)->format('H:i d/m/Y') : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-body">
            <div class="pt-info-grid">
                <div class="pt-info-card">
                    <div class="pt-info-icon"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
                    <div>
                        <div class="pt-info-label">Thời lượng</div>
                        <div class="pt-info-value">{{ $test->duration_minutes ?? ($exam->duration_minutes ?? 60) }} phút</div>
                    </div>
                </div>
                <div class="pt-info-card">
                    <div class="pt-info-icon"><i class="fa fa-list-ol" aria-hidden="true"></i></div>
                    <div>
                        <div class="pt-info-label">Số câu hỏi</div>
                        <div class="pt-info-value">{{ $questionCount > 0 ? $questionCount . ' câu' : 'Theo đề thi' }}</div>
                    </div>
                </div>
                <div class="pt-info-card">
                    <div class="pt-info-icon"><i class="fa fa-star" aria-hidden="true"></i></div>
                    <div>
                        <div class="pt-info-label">Thang điểm</div>
                        <div class="pt-info-value">{{ $totalPoints }} điểm</div>
                    </div>
                </div>
            </div>

            @if(!empty($test->description))
                <div class="pt-desc">
                    {!! nl2br(e($test->description)) !!}
                </div>
            @endif

            @if(!$availability['can_take'])
                @php
                    $alertClass = match($availability['status']) {
                        'not_started' => 'pt-alert-warning',
                        'expired' => 'pt-alert-danger',
                        'private' => 'pt-alert-info',
                        default => 'pt-alert-danger'
                    };
                    $alertIcon = match($availability['status']) {
                        'not_started' => 'fa-clock-o',
                        'expired' => 'fa-calendar-times-o',
                        'private' => 'fa-lock',
                        default => 'fa-exclamation-triangle'
                    };
                @endphp
                <div class="pt-alert {{ $alertClass }}">
                    <i class="fa {{ $alertIcon }} pt-alert-icon" aria-hidden="true"></i>
                    <div>
                        <h4 class="pt-alert-title">{{ $availability['title'] }}</h4>
                        <p class="pt-alert-msg">{{ $availability['message'] }}</p>
                    </div>
                </div>
            @else
                @if($activeAttempt)
                    <div class="pt-resume-box">
                        <div>
                            <h4 class="pt-resume-title">Bạn có bài làm dở dang đang diễn ra</h4>
                            <p class="pt-resume-sub">Lượt làm bài bắt đầu lúc {{ \Carbon\Carbon::parse($activeAttempt->started_at)->format('H:i d/m/Y') }}. Bạn có thể tiếp tục làm ngay.</p>
                        </div>
                        <a href="{{ route('center.placement_test.take', ['token' => $test->token, 'attemptId' => $activeAttempt->id]) }}" class="pt-btn-resume">
                            <i class="fa fa-arrow-right" aria-hidden="true"></i> Tiếp tục làm bài
                        </a>
                    </div>
                @endif

                <div class="pt-form-section">
                    <h3 class="pt-form-title">
                        <i class="fa fa-user-circle text-muted" aria-hidden="true"></i> Thông tin thí sinh tham gia kiểm tra
                    </h3>

                    @php
                        $selectedTab = old('candidate_type', 'student');
                    @endphp

                    <div class="pt-tabs-nav" role="tablist">
                        <button type="button" class="pt-tab-btn {{ $selectedTab === 'student' ? 'active' : '' }}" data-tab="student" onclick="switchCandidateTab('student')">
                            <i class="fa fa-graduation-cap" aria-hidden="true"></i> Học viên
                        </button>
                        <button type="button" class="pt-tab-btn {{ $selectedTab === 'guest' ? 'active' : '' }}" data-tab="guest" onclick="switchCandidateTab('guest')">
                            <i class="fa fa-user-o" aria-hidden="true"></i> Khách
                        </button>
                    </div>

                    <form action="{{ $startUrl }}" method="POST" id="placementStartForm">
                        @csrf
                        <input type="hidden" name="candidate_type" id="candidateTypeInput" value="{{ $selectedTab }}">

                        <div class="pt-tab-content">
                            <!-- TAB HỌC VIÊN -->
                            <div class="pt-tab-pane {{ $selectedTab === 'student' ? 'active' : '' }}" id="pane-student">
                                <div class="pt-tab-notice">
                                    <i class="fa fa-info-circle" aria-hidden="true"></i> Dành cho học viên trung tâm. Đăng nhập bằng email hoặc mã học viên và mật khẩu để bắt đầu làm bài.
                                </div>
                                <div class="pt-form-grid">
                                    <div class="pt-form-group">
                                        <label for="student_login">Email hoặc mã học viên <span class="text-danger">*</span></label>
                                        <input type="text" id="student_login" name="student_login" class="pt-form-control" value="{{ $selectedTab === 'student' ? old('student_login', $defaultEmail ?: $defaultMasv) : '' }}" placeholder="hocvien@domain.com hoặc HV001" {{ $selectedTab === 'student' ? 'required' : 'disabled' }}>
                                    </div>
                                    <div class="pt-form-group">
                                        <label for="student_password">Mật khẩu <span class="text-danger">*</span></label>
                                        <input type="password" id="student_password" name="password" class="pt-form-control" autocomplete="current-password" placeholder="Nhập mật khẩu" {{ $selectedTab === 'student' ? 'required' : 'disabled' }}>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB KHÁCH -->
                            <div class="pt-tab-pane {{ $selectedTab === 'guest' ? 'active' : '' }}" id="pane-guest">
                                <div class="pt-tab-notice">
                                    <i class="fa fa-info-circle" aria-hidden="true"></i> Dành cho thí sinh tự do hoặc chưa đăng ký tài khoản học viên tại trung tâm.
                                </div>
                                <div class="pt-form-grid">
                                    <div class="pt-form-group">
                                        <label for="guest_ho_ten">Họ và tên thí sinh <span class="text-danger">*</span></label>
                                        <input type="text" id="guest_ho_ten" name="ho_ten" class="pt-form-control" value="{{ $selectedTab === 'guest' ? old('ho_ten', $defaultName) : '' }}" placeholder="Nguyễn Văn A" {{ $selectedTab === 'guest' ? 'required' : 'disabled' }}>
                                    </div>
                                    <div class="pt-form-group">
                                        <label for="guest_email">Địa chỉ Email <span class="text-danger">*</span></label>
                                        <input type="email" id="guest_email" name="email" class="pt-form-control" value="{{ $selectedTab === 'guest' ? old('email') : '' }}" placeholder="email@domain.com" {{ $selectedTab === 'guest' ? 'required' : 'disabled' }}>
                                    </div>
                                    <div class="pt-form-group full">
                                        <label for="guest_phone">Số điện thoại liên hệ <span class="text-muted" style="font-weight:normal;font-size:12px">(không bắt buộc)</span></label>
                                        <input type="tel" id="guest_phone" name="phone" class="pt-form-control" value="{{ old('phone', $defaultPhone) }}" placeholder="0912345678" {{ $selectedTab === 'guest' ? '' : 'disabled' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="pt-btn-start">
                            <i class="fa fa-play" aria-hidden="true"></i> Bắt đầu làm bài kiểm tra
                        </button>
                    </form>
                </div>

                <script>
                function switchCandidateTab(tab) {
                    const candidateTypeInput = document.getElementById('candidateTypeInput');
                    if (candidateTypeInput) {
                        candidateTypeInput.value = tab;
                    }

                    const tabButtons = document.querySelectorAll('.pt-tab-btn');
                    tabButtons.forEach(function(btn) {
                        if (btn.getAttribute('data-tab') === tab) {
                            btn.classList.add('active');
                        } else {
                            btn.classList.remove('active');
                        }
                    });

                    const studentPane = document.getElementById('pane-student');
                    const guestPane = document.getElementById('pane-guest');
                    const studentLogin = document.getElementById('student_login');
                    const studentPassword = document.getElementById('student_password');
                    const guestHoTen = document.getElementById('guest_ho_ten');
                    const guestEmail = document.getElementById('guest_email');
                    const guestPhone = document.getElementById('guest_phone');

                    if (tab === 'student') {
                        if (studentPane) studentPane.classList.add('active');
                        if (guestPane) guestPane.classList.remove('active');

                        if (studentLogin) {
                            studentLogin.disabled = false;
                            studentLogin.required = true;
                        }
                        if (studentPassword) {
                            studentPassword.disabled = false;
                            studentPassword.required = true;
                        }
                        if (guestHoTen) {
                            guestHoTen.disabled = true;
                            guestHoTen.required = false;
                        }
                        if (guestEmail) {
                            guestEmail.disabled = true;
                            guestEmail.required = false;
                        }
                        if (guestPhone) {
                            guestPhone.disabled = true;
                        }
                    } else {
                        if (studentPane) studentPane.classList.remove('active');
                        if (guestPane) guestPane.classList.add('active');

                        if (studentLogin) {
                            studentLogin.disabled = true;
                            studentLogin.required = false;
                        }
                        if (studentPassword) {
                            studentPassword.disabled = true;
                            studentPassword.required = false;
                        }
                        if (guestHoTen) {
                            guestHoTen.disabled = false;
                            guestHoTen.required = true;
                        }
                        if (guestEmail) {
                            guestEmail.disabled = false;
                            guestEmail.required = true;
                        }
                        if (guestPhone) {
                            guestPhone.disabled = false;
                        }
                    }
                }
                </script>
            @endif
        </div>
    </div>
</div>
@endsection
