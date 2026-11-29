@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
/* ── Layout ── */
.lr-wrap{max-width:900px;margin:0 auto;padding:0 4px}
/* ── Filter tabs ── */
.lr-tabs{display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap}
.lr-tab{padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;border:1px solid #e2e8f0;text-decoration:none;color:#64748b;background:#fff;transition:.15s}
.lr-tab:hover{border-color:#6366f1;color:#6366f1}
.lr-tab.active-all{background:#6366f1;color:#fff;border-color:#6366f1}
.lr-tab.active-pending{background:#f59e0b;color:#fff;border-color:#f59e0b}
.lr-tab.active-approved{background:#10b981;color:#fff;border-color:#10b981}
.lr-tab.active-rejected{background:#ef4444;color:#fff;border-color:#ef4444}
/* ── Card ── */
.lr-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:10px;transition:.15s}
.lr-card:hover{border-color:#a5b4fc;box-shadow:0 2px 12px rgba(99,102,241,.08)}
.lr-card-body{padding:14px 16px}
/* ── Student info row ── */
.lr-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px}
.lr-masv{font-weight:700;color:#6366f1;font-size:13px}
.lr-name{font-size:13px;color:#1e293b}
.lr-class{font-size:11px;color:#94a3b8;background:#f1f5f9;padding:2px 7px;border-radius:6px}
.lr-date-reason{font-size:12px;color:#475569;margin-bottom:8px}
.lr-date-reason .lr-date{font-weight:500;color:#334155}
/* ── Leave balance bar ── */
.lr-balance{display:flex;gap:10px;margin:8px 0 10px;flex-wrap:wrap;align-items:center}
.lr-bal-item{display:flex;flex-direction:column;align-items:center;min-width:80px;padding:7px 12px;border-radius:10px;font-size:11px;font-weight:600;text-align:center}
.lr-bal-quota{background:#ede9fe;color:#6d28d9}
.lr-bal-used{background:#fef3c7;color:#92400e}
.lr-bal-ok{background:#d1fae5;color:#065f46}
.lr-bal-warn{background:#fee2e2;color:#991b1b}
.lr-bal-unknown{background:#f1f5f9;color:#64748b}
.lr-bal-item .big{font-size:18px;font-weight:700;line-height:1.2}
.lr-bal-item .lbl{font-size:10px;opacity:.8;margin-top:1px}
/* Progress bar */
.lr-prog-wrap{flex:1;min-width:120px}
.lr-prog-label{font-size:10px;color:#64748b;margin-bottom:3px}
.lr-prog-bar{height:6px;border-radius:3px;background:#e2e8f0;overflow:hidden}
.lr-prog-fill{height:100%;border-radius:3px;transition:.3s}
/* ── Actions ── */
.lr-actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
/* ── Badge ── */
.lr-badge{padding:3px 10px;border-radius:10px;font-size:11px;font-weight:600;display:inline-flex;align-items:center;gap:4px}
.lr-badge-pending{background:#fef3c7;color:#92400e}
.lr-badge-approved{background:#d1fae5;color:#065f46}
.lr-badge-rejected{background:#fee2e2;color:#991b1b}
/* ── Empty ── */
.lr-empty{text-align:center;padding:48px;color:#94a3b8;background:#fff;border-radius:14px;border:1px solid #e2e8f0}
/* ── Flash ── */
.lr-flash{background:#d1fae5;color:#065f46;padding:10px 14px;border-radius:10px;margin-bottom:14px;font-size:13px}
</style>

<div class="col-md-12">
<div class="lr-wrap">

<x-center.page-header
    title="Phê duyệt đơn xin nghỉ"
    description="Lớp trực tuyến · Quản lý và xét duyệt đơn nghỉ học viên."
    icon="fa-envelope-open-o"
/>

{{-- Flash --}}
@if(session('flash_message'))
<div class="lr-flash"><i class="fa fa-check-circle"></i> {{ session('flash_message') }}</div>
@endif

{{-- Filter tabs --}}
<div class="lr-tabs">
    <a href="/admincp/center/don-xin-nghi"
       class="lr-tab {{ !$status ? 'active-all' : '' }}">Tất cả ({{ count($leaves) }})</a>
    <a href="?trang_thai=pending"
       class="lr-tab {{ $status=='pending' ? 'active-pending' : '' }}">⏳ Chờ duyệt</a>
    <a href="?trang_thai=approved"
       class="lr-tab {{ $status=='approved' ? 'active-approved' : '' }}">✅ Đã duyệt</a>
    <a href="?trang_thai=rejected"
       class="lr-tab {{ $status=='rejected' ? 'active-rejected' : '' }}">❌ Từ chối</a>
</div>

{{-- List --}}
@forelse($leaves as $l)
@php
    $quota     = (int)($l->leave_quota ?? 0);
    $used      = (int)($l->leave_used  ?? 0);
    $remaining = $l->leave_remaining;
    $pct       = $quota > 0 ? min(100, round($used / $quota * 100)) : 0;
    $barColor  = $pct >= 100 ? '#ef4444' : ($pct >= 70 ? '#f59e0b' : '#10b981');
    $remClass  = is_null($remaining) ? 'lr-bal-unknown'
                 : ($remaining <= 0  ? 'lr-bal-warn' : 'lr-bal-ok');
@endphp
<div class="lr-card">
    <div class="lr-card-body">
        {{-- Student + class info --}}
        <div class="lr-meta">
            <span class="lr-masv">{{ $l->masv }}</span>
            <span class="lr-name">{{ $l->hodem }} {{ $l->ten }}</span>
            <span class="lr-class">{{ $l->ten_lop ?? '' }}</span>
            @if($l->trang_thai == 'pending')
                <span class="lr-badge lr-badge-pending">⏳ Chờ duyệt</span>
            @elseif($l->trang_thai == 'approved')
                <span class="lr-badge lr-badge-approved">✅ Đã duyệt</span>
            @else
                <span class="lr-badge lr-badge-rejected">❌ Từ chối</span>
            @endif
        </div>

        {{-- Date + reason --}}
        <div class="lr-date-reason">
            <i class="fa fa-calendar" style="color:#6366f1"></i>
            <span class="lr-date">{{ \Carbon\Carbon::parse($l->ngay_nghi)->format('d/m/Y') }}</span>
            @if($l->ly_do)
                <span style="margin-left:10px;color:#64748b">· {{ $l->ly_do }}</span>
            @endif
            <span style="margin-left:10px;font-size:11px;color:#94a3b8">{{ \Carbon\Carbon::parse($l->created_at)->diffForHumans() }}</span>
        </div>

        {{-- Leave balance --}}
        <div class="lr-balance">
            {{-- Quota --}}
            <div class="lr-bal-item lr-bal-quota">
                <span class="big">{{ $quota > 0 ? $quota : '—' }}</span>
                <span class="lbl">Phép nghỉ</span>
            </div>
            {{-- Used --}}
            <div class="lr-bal-item lr-bal-used">
                <span class="big">{{ $used }}</span>
                <span class="lbl">Đã nghỉ</span>
            </div>
            {{-- Remaining --}}
            <div class="lr-bal-item {{ $remClass }}">
                <span class="big">{{ is_null($remaining) ? '—' : $remaining }}</span>
                <span class="lbl">Còn lại</span>
            </div>
            {{-- Progress bar (only when quota configured) --}}
            @if($quota > 0)
            <div class="lr-prog-wrap">
                <div class="lr-prog-label">Tỉ lệ đã nghỉ {{ $pct }}%</div>
                <div class="lr-prog-bar">
                    <div class="lr-prog-fill" style="width:{{ $pct }}%;background:{{ $barColor }}"></div>
                </div>
                @if($remaining !== null && $remaining <= 0)
                    <div style="font-size:10px;color:#ef4444;margin-top:3px;font-weight:600">⚠ Đã hết phép nghỉ</div>
                @endif
            </div>
            @else
            <div style="font-size:11px;color:#94a3b8;align-self:center">
                <i class="fa fa-info-circle"></i> Chương trình chưa cấu hình số buổi nghỉ tối đa
            </div>
            @endif
        </div>

        {{-- Action buttons --}}
        @if($l->trang_thai == 'pending')
        <div class="lr-actions">
            <form action="/admincp/center/don-xin-nghi/{{ $l->id }}/duyet" method="POST" style="margin:0">
                @csrf
                <button class="btn btn-sm btn-success" style="border-radius:8px;padding:5px 16px;font-size:12px;font-weight:600">
                    <i class="fa fa-check"></i> Phê duyệt
                </button>
            </form>
            <form action="/admincp/center/don-xin-nghi/{{ $l->id }}/tu-choi" method="POST"
                  onsubmit="return confirm('Từ chối đơn nghỉ của {{ $l->hodem }} {{ $l->ten }}?')" style="margin:0">
                @csrf
                <button class="btn btn-sm btn-danger" style="border-radius:8px;padding:5px 16px;font-size:12px;font-weight:600">
                    <i class="fa fa-times"></i> Từ chối
                </button>
            </form>
        </div>
        @else
        <div style="font-size:11px;color:#94a3b8">
            @if($l->xu_ly_boi) Xử lý bởi: <strong>{{ $l->xu_ly_boi }}</strong> @endif
        </div>
        @endif
    </div>
</div>
@empty
<div class="lr-empty">
    <i class="fa fa-inbox" style="font-size:36px;display:block;margin-bottom:10px;color:#c7d2fe"></i>
    Chưa có đơn xin nghỉ nào
</div>
@endforelse

</div>{{-- /lr-wrap --}}
</div>{{-- /col --}}
@stop
