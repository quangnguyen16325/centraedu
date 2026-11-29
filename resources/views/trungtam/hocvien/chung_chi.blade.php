@extends("trungtam.center_sv_master")
@section("page_title", "Chứng chỉ của tôi")
@section("content")
<style>
.cer-header{background:linear-gradient(135deg,#78350f,#f59e0b);border-radius:18px;padding:28px 32px;color:#fff;margin-bottom:24px;position:relative;overflow:hidden}
.cer-header::after{content:'';position:absolute;right:-40px;top:-40px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.cer-header h2{margin:0 0 4px;font-size:22px;font-weight:800}
.cer-header p{margin:0;opacity:.75;font-size:13px}
.cer-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
.cer-card{background:#fff;border-radius:14px;border:1.5px solid #e2e8f0;padding:22px;transition:all .22s;position:relative;overflow:hidden}
.cer-card:hover{border-color:#f59e0b;box-shadow:0 6px 24px rgba(245,158,11,.14);transform:translateY(-3px)}
.cer-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#f59e0b,#d97706)}
.cer-type{display:inline-flex;align-items:center;gap:5px;padding:3px 11px;border-radius:20px;font-size:11px;font-weight:700;margin-bottom:12px}
.cer-type-completion{background:#d1fae5;color:#065f46}
.cer-type-excellence{background:#fef3c7;color:#92400e}
.cer-type-participation{background:#dbeafe;color:#1e40af}
.cer-title{font-size:15px;font-weight:700;color:#1e293b;margin-bottom:10px;line-height:1.4}
.cer-meta{font-size:12px;color:#64748b;margin-bottom:5px;display:flex;align-items:center;gap:7px}
.cer-meta i{color:#f59e0b;width:14px;flex-shrink:0}
.cer-actions{margin-top:16px;display:flex;gap:8px;flex-wrap:wrap}
.cer-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;border:none;cursor:pointer;font-family:inherit}
.cer-btn-print{background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff}
.cer-btn-print:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(245,158,11,.35);color:#fff;text-decoration:none}
.cer-empty{background:#fff;border-radius:16px;border:1.5px dashed #e2e8f0;padding:64px;text-align:center;color:#94a3b8}
.cer-empty i{font-size:52px;display:block;margin-bottom:14px;color:#fbbf24}
.cer-empty h4{color:#475569;font-weight:700;margin-bottom:6px}
</style>

<div class="cer-header">
    <div style="position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
        <div>
            <h2><i class="fa fa-certificate"></i> Chứng chỉ của tôi</h2>
            <p>Các chứng chỉ bạn đã nhận được từ trung tâm</p>
        </div>
        <span style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3);color:#fff;padding:6px 16px;border-radius:20px;font-size:13px;font-weight:700;">
            {{ count($certs) }} chứng chỉ
        </span>
    </div>
</div>

@if($certs->isEmpty())
<div class="cer-empty">
    <i class="fa fa-certificate"></i>
    <h4>Chưa có chứng chỉ nào</h4>
    <p style="font-size:13px;margin-bottom:18px">Hoàn thành khóa học để nhận chứng chỉ của bạn</p>
    <a href="{{ $hvBase }}/khoa-hoc" style="display:inline-flex;align-items:center;gap:6px;padding:10px 24px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border-radius:10px;font-weight:600;font-size:13px;text-decoration:none">
        <i class="fa fa-book"></i> Xem khóa học
    </a>
</div>
@else
<div class="cer-grid">
    @foreach($certs as $c)
    <div class="cer-card">
        <span class="cer-type cer-type-{{ $c->loai ?? 'completion' }}">
            @if(($c->loai ?? '') === 'completion') <i class="fa fa-trophy"></i> Hoàn thành
            @elseif(($c->loai ?? '') === 'excellence') <i class="fa fa-star"></i> Xuất sắc
            @else <i class="fa fa-medal"></i> Tham gia
            @endif
        </span>
        <div class="cer-title">{{ $c->title }}</div>
        @if($c->ten_chuong_trinh ?? null)
        <div class="cer-meta"><i class="fa fa-graduation-cap"></i> {{ $c->ten_chuong_trinh }}</div>
        @endif
        @if($c->ten_khoa_hoc ?? null)
        <div class="cer-meta"><i class="fa fa-book"></i> {{ $c->ten_khoa_hoc }}</div>
        @endif
        <div class="cer-meta"><i class="fa fa-calendar"></i> Cấp ngày: {{ \Carbon\Carbon::parse($c->issue_date)->format('d/m/Y') }}</div>
        <div class="cer-meta"><i class="fa fa-barcode"></i> Mã: {{ $c->certificate_no }}</div>
        @php
            $certificateNote = trim((string)($c->ghi_chu ?? ''));
            $isAutoIssueNote = str_contains($certificateNote, 'Cấp tự động khi học viên hoàn thành toàn bộ nội dung học')
                || str_contains($certificateNote, 'Cáº¥p tá»± Ä‘á»™ng khi há»c viÃªn hoÃ n thÃ nh toÃ n bá»™ ná»™i dung há»c');
            if ($certificateNote === '' || $isAutoIssueNote) {
                $certificateNote = 'Chúc mừng bạn đã hoàn thành khóa học tại CENTRA EDU. Thành tích này là minh chứng cho sự kiên trì, chủ động và nỗ lực không ngừng trong quá trình học tập. Chúc bạn tiếp tục phát triển kỹ năng, mở rộng tri thức và đạt được những mục tiêu lớn hơn trên hành trình phía trước.';
            }
        @endphp
        @if($certificateNote)
        <div class="cer-meta"><i class="fa fa-sticky-note-o"></i> {{ $certificateNote }}</div>
        @endif
        @php
            $hasTemplate = !empty($c->cert_template_id) || !empty($c->program_cert_template_id);
        @endphp
        <div class="cer-actions">
            <a href="{{ $hvBase }}/chung-chi/{{ $c->id }}/in" class="cer-btn cer-btn-print">
                <i class="fa fa-print"></i> In chứng chỉ
            </a>
            @if($hasTemplate)
                <a href="{{ $hvBase }}/chung-chi/{{ $c->id }}/in?action=download_png" target="_blank"
                   style="padding:8px 16px;border-radius:10px;background:#f1f5f9;color:#475569;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:5px;"
                   onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    <i class="fa fa-download"></i> Tải PNG
                </a>
            @else
                <a href="{{ $hvBase }}/chung-chi/{{ $c->id }}/tai"
                   style="padding:8px 16px;border-radius:10px;background:#f1f5f9;color:#475569;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:5px;"
                   onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                    <i class="fa fa-download"></i> Tải PNG
                </a>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
