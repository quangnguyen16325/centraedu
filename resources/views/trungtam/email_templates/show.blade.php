@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<style>
    #emailTemplateShowPage{font-family:Inter,system-ui,-apple-system,sans-serif}
    #emailTemplateShowPage .email-detail-card{overflow:hidden;margin-bottom:20px;border:1px solid #e2e8f0;border-radius:16px;background:#fff;box-shadow:0 4px 14px rgba(15,23,42,.04)}
    #emailTemplateShowPage .email-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0}
    #emailTemplateShowPage .email-detail-item{padding:18px 20px;border-bottom:1px solid #edf1f6}
    #emailTemplateShowPage .email-detail-item:nth-child(odd){border-right:1px solid #edf1f6}
    #emailTemplateShowPage .email-detail-label{display:block;margin-bottom:7px;color:#64748b;font-size:12px;font-weight:700;letter-spacing:.4px;text-transform:uppercase}
    #emailTemplateShowPage .email-detail-value{color:#1e293b;font-size:14px;font-weight:600;word-break:break-word}
    #emailTemplateShowPage .email-preview{padding:20px}
    #emailTemplateShowPage .email-preview-title{margin:0 0 12px;color:#1e293b;font-size:15px;font-weight:800}
    #emailTemplateShowPage .email-preview-frame{box-sizing:border-box;width:100%;min-height:420px;border:1px solid #d7e0ec;border-radius:12px;background:#fff}
    #emailTemplateShowPage .email-detail-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:18px}
    #emailTemplateShowPage .email-detail-btn{height:42px;min-width:130px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 18px;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none!important;transition:transform .2s,box-shadow .2s}
    #emailTemplateShowPage .email-detail-btn:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(15,23,42,.15)}
    #emailTemplateShowPage .email-detail-back{border:1px solid #d7e0ec;background:#fff;color:#64748b}
    #emailTemplateShowPage .email-detail-edit{border:0;background:#1E3A8A;color:#fff}
    @media(max-width:767px){#emailTemplateShowPage .email-detail-grid{grid-template-columns:1fr}#emailTemplateShowPage .email-detail-item:nth-child(odd){border-right:0}#emailTemplateShowPage .email-detail-actions{display:grid;grid-template-columns:1fr 1fr}.email-detail-btn{min-width:0!important}}
</style>

<div class="col-md-12" id="emailTemplateShowPage">
    <x-center.page-header
        title="Xem mẫu Email"
        :description="$template->name_display"
        icon="fa-eye"
    />

    <div class="email-detail-card">
        <div class="email-detail-grid">
            <div class="email-detail-item">
                <span class="email-detail-label">Ngôn ngữ</span>
                <span class="email-detail-value">{{ $template->language_label }}</span>
            </div>
            <div class="email-detail-item">
                <span class="email-detail-label">Trạng thái</span>
                <span class="rpt-badge {{ $template->status_badge_class }}">{{ $template->status_label }}</span>
            </div>
            <div class="email-detail-item">
                <span class="email-detail-label">Tên mẫu</span>
                <span class="email-detail-value">{{ $template->name_display }}</span>
            </div>
            <div class="email-detail-item">
                <span class="email-detail-label">Tiêu đề Email</span>
                <span class="email-detail-value">{{ $template->subject_display }}</span>
            </div>
            <div class="email-detail-item">
                <span class="email-detail-label">Thời gian tạo</span>
                <span class="email-detail-value">{{ $template->created_at_display }}</span>
            </div>
            <div class="email-detail-item">
                <span class="email-detail-label">Thời gian cập nhật</span>
                <span class="email-detail-value">{{ $template->updated_at_display }}</span>
            </div>
        </div>
        <div class="email-preview">
            <h3 class="email-preview-title">Nội dung Email</h3>
            @php
                $previewBody = (string) ($template->body ?? '');
                $previewDocument = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><base target="_blank">'
                    . '<style>body{margin:0;padding:24px;color:#1e293b;background:#fff;font:14px/1.6 Arial,sans-serif;word-break:break-word}'
                    . 'h1,h2,h3,h4,h5,h6{margin:0 0 14px;line-height:1.3}p{margin:0 0 12px}'
                    . 'figure{margin:16px auto}.image{text-align:center}.image img{display:block;max-width:100%;height:auto;margin:auto}'
                    . '.table{overflow-x:auto}.table table,table{width:100%;border-collapse:collapse}.table td,.table th,td,th{padding:9px 11px;border:1px solid #cbd5e1;text-align:left;vertical-align:top}'
                    . 'blockquote{margin:16px 0;padding:10px 16px;border-left:4px solid #94a3b8;background:#f8fafc;color:#475569}'
                    . 'a{color:#2563eb}ul,ol{padding-left:24px}</style></head><body>'
                    . $previewBody
                    . '</body></html>';
            @endphp
            <iframe
                class="email-preview-frame"
                title="Nội dung mẫu Email"
                sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox"
                srcdoc="{!! htmlspecialchars($previewDocument, ENT_QUOTES, 'UTF-8') !!}"
            ></iframe>
        </div>
    </div>

    <div class="email-detail-actions">
        <a href="{{ route($indexRoute) }}" class="email-detail-btn email-detail-back"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <a href="{{ route($editRoute, ['id' => $template->id]) }}" class="email-detail-btn email-detail-edit"><i class="fa fa-pencil"></i> Chỉnh sửa</a>
    </div>
</div>
@endsection
