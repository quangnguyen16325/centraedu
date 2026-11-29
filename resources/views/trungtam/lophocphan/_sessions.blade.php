<div class="session-scroll-region">
    <div class="session-list">
        @forelse($sessions as $session)
            <div class="session-row">
                <div class="session-date">
                    <strong>{{ $session['date'] }}</strong>
                    <span>{{ $session['start_time'] }} - {{ $session['end_time'] }}</span>
                </div>
                <div class="session-info">
                    <strong>{{ $session['mode_label'] }}</strong>
                    <span>{{ $session['platform_label'] }}</span>
                </div>
                <span class="session-status session-status-{{ $session['status'] }}">
                    {{ $session['status_label'] }}
                    @if($session['completion_note'])
                        <br><small>{{ $session['completion_note'] }}</small>
                    @endif
                </span>
                @if($session['join_url'])
                    <a href="{{ $session['join_url'] }}" class="session-join-button">
                        <i class="fa fa-sign-in"></i>
                        Vào lớp
                    </a>
                @endif
            </div>
        @empty
            <div class="session-empty">Chưa có buổi học</div>
        @endforelse
    </div>
</div>

@if($totalSessions > 0)
    <div class="session-list-footer">
        <span>Đã hiển thị {{ $displayedSessions }}/{{ $totalSessions }} buổi học</span>
        @if($hasMoreSessions)
            <button
                type="button"
                class="session-load-more"
                data-next-offset="{{ $nextOffset }}"
            >
                Xem thêm
            </button>
        @endif
    </div>
@endif
