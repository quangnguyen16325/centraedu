<div data-session-access @if($session->access['status'] !== 'upcoming') hidden @endif>
    @if($session->access['status'] === 'upcoming')
        <div class="bhtt-open-countdown" data-opens-at="{{ $session->access['opens_at'] }}" data-server-time="{{ $session->access['server_time'] }}">
            <i class="fa fa-clock-o" aria-hidden="true"></i>
            <span><span data-countdown-prefix>Mở sau</span> <strong data-countdown-value>Đang tính…</strong></span>
        </div>
    @endif
</div>
<div data-session-join @if($session->access['status'] === 'upcoming') hidden @endif>
    @if($session->join_url && ($session->access['accessible'] || $isAdmin))
        <a href="{{ $session->join_url }}" class="bhtt-action bhtt-action-primary" @if(!$session->is_internal_join) target="_blank" rel="noopener" @endif>
            <i class="fa fa-sign-in"></i> Vào lớp
        </a>
    @elseif($session->platform === 'zoom' && $session->access['accessible'])
        <a href="{{ route('center.meet', ['sessionId' => $session->id]) }}" class="bhtt-action bhtt-action-primary">
            <i class="fa fa-sign-in"></i> Vào lớp
        </a>
    @elseif($session->is_closed)
        <span class="bhtt-action bhtt-action-disabled"><i class="fa fa-lock"></i> Đã kết thúc</span>
    @elseif($session->access['message'])
        <span class="bhtt-action bhtt-action-disabled"><i class="fa fa-clock-o"></i> {{ $session->access['message'] }}</span>
    @else
        <span class="bhtt-action bhtt-action-disabled">Chưa có link</span>
    @endif
</div>
