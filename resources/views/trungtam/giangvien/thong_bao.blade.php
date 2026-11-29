@extends("trungtam.center_gv_master")
@section("page_title", $notificationPageTitle)
@section("content")
<style>
.nb-header{background:linear-gradient(135deg,#059669,#10b981);border-radius:18px;padding:24px 28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.nb-header::after{content:'';position:absolute;right:-30px;top:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.nb-header h2{margin:0 0 4px;font-size:20px;font-weight:800}
.nb-header p{margin:0;opacity:.7;font-size:13px}
.nb-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:18px 20px;margin-bottom:10px;transition:all .2s;cursor:pointer;display:flex;gap:14px;align-items:flex-start}
.nb-card:hover{border-color:#6ee7b7;box-shadow:0 4px 14px rgba(16,185,129,.1)}
.nb-card.unread{border-left:4px solid #10b981;background:#f0fdf4}
.nb-card.read{opacity:.8}
.nb-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:16px}
.nb-content{flex:1;min-width:0}
.nb-title-row{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px}
.nb-title{font-size:14px;font-weight:600;color:#1e293b}
.nb-unread-dot{width:8px;height:8px;background:#10b981;border-radius:50%;display:inline-block;flex-shrink:0}
.nb-time{font-size:11px;color:#94a3b8;flex-shrink:0}
.nb-preview{font-size:12px;color:#64748b;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;margin-top:2px}
.nb-meta{display:flex;flex-wrap:wrap;gap:8px 16px;margin-top:10px;font-size:11px;color:#64748b}
.nb-meta span{display:inline-flex;align-items:center;gap:4px}
.nb-meta i{color:#94a3b8}
.nb-badges{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:8px}
.nb-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:999px;background:#f8fafc;font-size:10px;font-weight:700;text-transform:uppercase}
.nb-action{display:inline-flex;align-items:center;gap:6px;margin-top:10px;color:#059669;font-size:12px;font-weight:700;text-decoration:none}
.nb-action:hover,.nb-action:focus{color:#047857;text-decoration:none}
.nb-expand{display:none;padding:10px 0 0;border-top:1px solid #f1f5f9;margin-top:10px;font-size:13px;color:#475569;line-height:1.7}
.nb-card.expanded .nb-expand{display:block}
.nb-card.expanded .nb-preview{display:none}
.nb-empty{background:#fff;border-radius:14px;border:1.5px dashed #e2e8f0;padding:60px;text-align:center;color:#94a3b8}
</style>

<div class="nb-header">
    <div style="position:relative;z-index:1;display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px">
        <div>
            <h2><i class="fa fa-bell"></i> {{ $notificationPageTitle }}</h2>
            <p>{{ $notificationPanelTitle }}</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <span style="background:rgba(16,185,129,.35);color:#d1fae5;padding:4px 13px;border-radius:20px;font-size:11px;font-weight:700">
                {{ $unreadCount }} {{ $notificationUnreadLabel }}
            </span>
            <span style="background:rgba(255,255,255,.15);color:#fff;padding:4px 13px;border-radius:20px;font-size:11px;font-weight:700">
                {{ $notifications->count() }} {{ $notificationTotalLabel }}
            </span>
        </div>
    </div>
</div>

@if($notifications->isEmpty())
<div class="nb-empty">
    <i class="fa fa-bell-slash-o" style="font-size:48px;display:block;margin-bottom:12px;color:#6ee7b7"></i>
    <div style="font-weight:600;color:#475569;margin-bottom:4px">{{ $notificationEmptyMessage }}</div>
</div>
@else
@foreach($notifications as $n)
<div class="nb-card {{ $n->card_class }}" onclick="toggleNotif(this, {{ $n->id }})">
    <div class="nb-icon" style="background:#f8fafc;color:{{ $n->badge_color }}">
        <i class="fa {{ $n->type_icon }}"></i>
    </div>
    <div class="nb-content">
        <div class="nb-title-row">
            <strong class="nb-title">{{ $n->title }}</strong>
            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
                @if($n->is_unread)<span class="nb-unread-dot"></span>@endif
                <span class="nb-time">{{ $n->created_at_human }}</span>
            </div>
        </div>
        @if($n->content_preview !== '')
        <div class="nb-preview">{{ $n->content_preview }}</div>
        @endif
        <div class="nb-meta">
            <span><i class="fa fa-user"></i> {{ $n->sender_label }}</span>
            <span><i class="fa fa-paper-plane"></i> {{ $n->delivery_method_label }}</span>
        </div>
        <div class="nb-badges">
            <span class="nb-badge" style="color:{{ $n->badge_color }}"><i class="fa {{ $n->category_icon }}"></i>{{ $n->category_label }}</span>
            <span class="nb-badge nb-read-status">{{ $n->read_status_label }}</span>
        </div>
        <div class="nb-expand">{!! $n->content_html !!}</div>
        @if($n->category !== \App\Constants\CenterNotificationConstants::CATEGORY_GENERAL)
            <a class="nb-action" href="{{ $n->url }}" data-notification-id="{{ $n->id }}" onclick="openNotificationAction(event, this)">
                Xem nội dung liên quan <i class="fa fa-arrow-right"></i>
            </a>
        @endif
    </div>
</div>
@endforeach
@endif

<script>
function toggleNotif(el, id) {
    el.classList.toggle('expanded');
    if (el.classList.contains('unread')) {
        el.classList.remove('unread');
        el.classList.add('read');
        const url = @json(route($notificationReadRouteName, ['id' => 0]));

        fetch(url.replace(/\/0\/doc$/, '/' + id + '/doc'), {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'}
        });
        
        el.querySelectorAll('.nb-unread-dot').forEach(dot => {
            dot.style.display = 'none';
        });
        const readStatus = el.querySelector('.nb-read-status');
        if (readStatus) readStatus.textContent = @json($notificationReadLabel);
    }
}

function openNotificationAction(event, link) {
    event.stopPropagation();
    const card = link.closest('.nb-card');

    if (!card || !card.classList.contains('unread')) return;

    event.preventDefault();
    const url = @json(route($notificationReadRouteName, ['id' => 0]));
    fetch(url.replace(/\/0\/doc$/, '/' + link.dataset.notificationId + '/doc'), {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'}
    }).finally(function () {
        window.location.href = link.href;
    });
}
</script>
@endsection
