@extends('trungtam.center_sv_master')

@section('title', 'Bảo lưu kết quả học tập')

@section('content')
@php
    $pdtEmail = setting('app.support_email', 'support@centra-edu.vn');
    $pdtPhone = setting('app.phone', '1900 6868');
    $pdtMailBody = "Kính gửi Phòng Đào tạo,\n\nTôi cần được hướng dẫn thủ tục bảo lưu kết quả học tập.\n\nHọ và tên:\nMã học viên:\nLớp học:\nLý do cần bảo lưu:\n\nTrân trọng,";
    $pdtGmailComposeUrl = $pdtEmail
        ? 'https://mail.google.com/mail/?' . http_build_query([
            'view' => 'cm',
            'fs' => '1',
            'to' => $pdtEmail,
            'su' => 'Yêu cầu hướng dẫn bảo lưu kết quả học tập',
            'body' => $pdtMailBody,
        ], '', '&', PHP_QUERY_RFC3986)
        : null;
@endphp

<div class="reservation-contact-page">
    <x-center.page-header
        title="Bảo lưu kết quả học tập"
        description="Phòng Đào tạo tiếp nhận và xử lý hồ sơ bảo lưu của học viên."
        icon="fa-pause-circle-o"
    />

    <section class="reservation-contact-card" aria-labelledby="reservationContactTitle">
        <div class="reservation-contact-icon" aria-hidden="true">
            <i class="fa fa-building-o"></i>
        </div>
        <div class="reservation-contact-content">
            <span class="reservation-contact-eyebrow">LIÊN HỆ PHÒNG ĐÀO TẠO</span>
            <h2 id="reservationContactTitle">Bảo lưu không thực hiện trực tuyến</h2>
            <p>
                Việc bảo lưu liên quan đến hồ sơ và tình trạng học tập của từng học viên.
                Vui lòng liên hệ trực tiếp Phòng Đào tạo để được hướng dẫn hồ sơ, thời hạn và quy trình xử lý.
            </p>

            <div class="reservation-contact-steps">
                <div class="reservation-contact-step">
                    <span>1</span>
                    <div><strong>Chuẩn bị thông tin</strong><small>Mã học viên, lớp học và lý do cần bảo lưu.</small></div>
                </div>
                <div class="reservation-contact-step">
                    <span>2</span>
                    <div><strong>Liên hệ Phòng Đào tạo</strong><small>Nhận hướng dẫn về hồ sơ cần nộp.</small></div>
                </div>
                <div class="reservation-contact-step">
                    <span>3</span>
                    <div><strong>Chờ xác nhận</strong><small>Trạng thái học tập được cập nhật sau khi hồ sơ được xử lý.</small></div>
                </div>
            </div>

            @if($pdtEmail || $pdtPhone)
                <div class="reservation-contact-channels">
                    @if($pdtEmail)
                        <a href="{{ $pdtGmailComposeUrl }}" target="_blank" rel="noopener"><i class="fa fa-envelope-o"></i> Soạn email đến {{ $pdtEmail }}</a>
                    @endif
                    @if($pdtPhone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $pdtPhone) }}"><i class="fa fa-phone"></i> {{ $pdtPhone }}</a>
                    @endif
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .reservation-contact-page { max-width: 1040px; margin: 0 auto; }
    .reservation-contact-card { display:flex; gap:24px; padding:32px; background:#fff; border:1px solid var(--border); border-radius:16px; box-shadow:0 10px 28px rgba(15,23,42,.06); }
    .reservation-contact-icon { width:56px; height:56px; flex:0 0 56px; display:flex; align-items:center; justify-content:center; border-radius:14px; background:rgba(var(--primary-rgb),.1); color:var(--primary); font-size:24px; }
    .reservation-contact-content { min-width:0; }
    .reservation-contact-eyebrow { display:block; margin-bottom:7px; color:var(--primary); font-size:11px; font-weight:800; letter-spacing:.08em; }
    .reservation-contact-content h2 { margin:0 0 10px; color:var(--text); font-size:21px; font-weight:800; }
    .reservation-contact-content > p { max-width:720px; margin:0; color:var(--text-muted); font-size:14px; line-height:1.7; }
    .reservation-contact-steps { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-top:24px; }
    .reservation-contact-step { display:flex; gap:10px; padding:14px; border:1px solid var(--border); border-radius:12px; background:var(--bg); }
    .reservation-contact-step > span { width:24px; height:24px; flex:0 0 24px; display:flex; align-items:center; justify-content:center; border-radius:50%; background:var(--primary); color:#fff; font-size:12px; font-weight:800; }
    .reservation-contact-step strong,.reservation-contact-step small { display:block; }
    .reservation-contact-step strong { color:var(--text); font-size:13px; }
    .reservation-contact-step small { margin-top:3px; color:var(--text-muted); font-size:12px; line-height:1.45; }
    .reservation-contact-channels { display:flex; flex-wrap:wrap; gap:10px; margin-top:20px; }
    .reservation-contact-channels a { display:inline-flex; align-items:center; gap:7px; padding:9px 12px; border-radius:8px; background:rgba(var(--primary-rgb),.08); color:var(--primary); font-size:13px; font-weight:700; text-decoration:none; }
    .reservation-contact-channels a:hover { background:rgba(var(--primary-rgb),.14); }
    @media (max-width:767px) { .reservation-contact-card { padding:22px; gap:16px; } .reservation-contact-steps { grid-template-columns:1fr; } }
</style>
@endsection
