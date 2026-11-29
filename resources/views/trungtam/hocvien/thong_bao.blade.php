@extends("trungtam.center_sv_master")
@section("page_title", "Thông báo")
@section("content")
<style>
    .notification-row { cursor: pointer; }
    .notification-row:hover { background: #f8fafc; }
    .notification-row.is-unread { background: #f8fafc; }
    .notification-row.is-unread > td:first-child { border-left: 3px solid var(--primary-color, #1E3A8A); }
    .notification-row .notification-detail { display: none; margin-top: 8px; color: #475569; font-size: 13px; line-height: 1.6; }
    .notification-row.is-expanded .notification-detail { display: block; }
    .notification-row.is-expanded .notification-preview { display: none; }
</style>

@php
    $notificationStats = [
        ['label' => 'Tổng thông báo', 'count' => $notifications->count(), 'type' => 'info', 'icon' => 'fa-inbox'],
        ['label' => 'Chưa đọc', 'count' => $unreadCount, 'type' => 'warning', 'icon' => 'fa-bell'],
    ];
@endphp

<x-center.page-header
    title="Thông báo"
    description="Theo dõi các thông báo từ trung tâm và giảng viên của bạn."
    icon="fa-bell"
/>

<x-center.stat-cards :items="$notificationStats" />

@if($notifications->isEmpty())
<x-center.empty-state
    icon="fa-bell-slash-o"
    title="Không có thông báo nào"
    description="Các thông báo từ trung tâm và giảng viên sẽ hiển thị tại đây."
    style="display: block;"
/>
@else
<x-center.data-table min-width="760" layout="auto" label="Danh sách thông báo">
    <x-slot:head>
        <tr>
            <th style="width: 64px;">Loại</th>
            <th>Thông báo</th>
            <th style="width: 150px;">Thời gian</th>
            <th style="width: 120px;">Trạng thái</th>
        </tr>
    </x-slot:head>
    @foreach($notifications as $n)
        @php
            $tone = match ($n->loai ?? 'info') {
                'warning' => 'amber',
                'success' => 'green',
                'urgent' => 'red',
                default => 'blue',
            };
            $icon = match ($n->loai ?? 'info') {
                'warning' => 'fa-exclamation-triangle',
                'success' => 'fa-check-circle',
                'urgent' => 'fa-fire',
                default => 'fa-info-circle',
            };
        @endphp
        <tr class="notification-row {{ $n->read_at ? 'is-read' : 'is-unread' }}" tabindex="0" role="button" onclick="toggleNotif(this, {{ $n->id }})" onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); toggleNotif(this, {{ $n->id }}); }">
            <td><x-center.badge :tone="$tone"><i class="fa {{ $icon }}"></i></x-center.badge></td>
            <td>
                <strong style="color: #1e293b;">{{ $n->title }}</strong>
                @if($n->content ?? null)
                    <div class="notification-preview" style="margin-top: 4px; color: #64748b; font-size: 12px;">{{ \Illuminate\Support\Str::limit($n->content, 110) }}</div>
                    <div class="notification-detail">{!! nl2br(e($n->content)) !!}</div>
                @endif
                @if(!empty($n->link_url))
                    <a href="{{ $n->link_url }}" onclick="event.stopPropagation(); toggleNotif(this.closest('tr'), {{ $n->id }});" style="display:inline-block;margin-top:6px;font-size:12px;font-weight:600;color:var(--primary-color, #1E3A8A);">Xem chi tiết <i class="fa fa-angle-right"></i></a>
                @endif
            </td>
            <td style="color: #64748b; font-size: 12px;">{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</td>
            <td>
                <x-center.badge :tone="$n->read_at ? 'neutral' : 'blue'" class="notification-read-status">{{ $n->read_at ? 'Đã đọc' : 'Chưa đọc' }}</x-center.badge>
            </td>
        </tr>
    @endforeach
</x-center.data-table>
@endif

<script>
let unreadCount = {{ $unreadCount }};

async function toggleNotif(el, id) {
    el.classList.toggle('is-expanded');

    if (!el.classList.contains('is-unread') || el.dataset.markingRead === 'true') {
        return;
    }

    el.dataset.markingRead = 'true';

    try {
        const response = await fetch('{{ $hvBase }}/thong-bao/' + id + '/doc', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'},
            credentials: 'same-origin'
        });

        const result = await response.json();

        if (!response.ok || !result.ok) {
            throw new Error('Unable to mark notification as read.');
        }

        el.classList.remove('is-unread');
        el.classList.add('is-read');
        unreadCount = Math.max(0, unreadCount - 1);

        const readStatus = el.querySelector('.notification-read-status');
        if (readStatus) {
            readStatus.textContent = 'Đã đọc';
        }

        const sidebarBadge = document.querySelector('[data-unread-badge]');
        if (sidebarBadge) {
            sidebarBadge.textContent = unreadCount;
            if (unreadCount === 0) {
                sidebarBadge.remove();
            }
        }
    } catch (error) {
        el.classList.remove('is-expanded');
    } finally {
        delete el.dataset.markingRead;
    }
}
</script>
@endsection
