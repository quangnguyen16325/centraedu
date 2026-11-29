<article class="teacher-session-card {{ $large ?? false ? 'teacher-session-card-large' : '' }} teacher-session-card--{{ $session['learning_mode'] }} teacher-session-card--status-{{ $session['status'] }} {{ $session['color_class'] }}">
    <div class="teacher-session-primary">
        <div class="teacher-session-title" style="{{ ($session['status'] ?? '') === 'leave' ? 'color:#991b1b' : '' }}">
            <a class="teacher-session-title-link" href="{{ $session['class_url'] }}" title="{{ $session['class_name'] }}">{{ $session['class_name'] }}</a>
            @if(!empty($session['is_bu']))
            <span style="background:#d97706;color:#ffffff;font-size:10.5px;font-weight:700;padding:2px 6px;border-radius:4px;margin-left:4px;display:inline-flex;align-items:center;gap:3px;vertical-align:middle;" title="Buổi dạy bù">
                <i class="fa fa-refresh"></i> Dạy bù
            </span>
            @endif
            @if(($session['status'] ?? '') !== 'leave' && !empty($session['student_leave_label']))
            <span style="background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;font-size:10.5px;font-weight:700;padding:2px 6px;border-radius:4px;margin-left:4px;display:inline-flex;align-items:center;gap:3px;vertical-align:middle;" title="{{ $session['student_leave_title'] }}">
                <i class="fa fa-user-times"></i> {{ $session['student_leave_label'] }}
            </span>
            @endif
        </div>
        @if($large ?? false)
        <div class="teacher-session-meta">
            @if($session['subject_name'])
            <span><i class="fa fa-book"></i> {{ $session['subject_name'] }}</span>
            @endif
            @if($session['learning_mode'] === 'truc_tiep')
            <span><i class="fa fa-map-marker"></i> {{ $session['room'] ?: 'Chưa cập nhật phòng học' }}</span>
            @endif
            <span><i class="fa fa-users"></i> {{ $session['student_summary'] }}</span>
        </div>
        @else
        <div class="teacher-session-compact-details">
            <span class="teacher-session-compact-mode teacher-session-compact-mode--{{ $session['learning_mode'] }}">
                <i class="fa {{ $session['learning_mode'] === 'truc_tiep' ? 'fa-map-marker' : 'fa-video-camera' }}"></i>
                {{ $session['learning_mode_label'] }}
            </span>
            @if($session['learning_mode'] === 'truc_tiep')
            <span class="teacher-session-compact-room">
                · {{ $session['room'] ?: 'Chưa cập nhật phòng' }}
            </span>
            @endif
        </div>
        @endif
        @if(($large ?? false) && ($session['status'] ?? '') !== 'leave' && empty($session['meeting_view']['join_url']) && !($session['meeting_view']['access']['accessible'] ?? false) && !empty($session['meeting_view']['access']['message']))
        <span class="teacher-session-access-note">{{ $session['meeting_view']['access']['message'] }}</span>
        @endif
    </div>

    <div class="teacher-session-schedule">
        @if($large ?? false)
        <span class="teacher-session-mode teacher-session-mode--{{ $session['learning_mode'] }}">{{ $session['learning_mode_label'] }}</span>
        @endif
        <div class="teacher-session-time">
            <i class="fa fa-clock-o"></i> {{ $session['start_time'] }} - {{ $session['end_time'] }}
        </div>
        <div class="teacher-session-status" style="{{ ($session['status'] ?? '') === 'leave' ? 'color:#991b1b;font-weight:700' : '' }}">{{ $session['status_label'] }}</div>
    </div>

    @if(($session['status'] ?? '') !== 'leave' && (!empty($session['meeting_view']['join_url']) || (!($large ?? false) && ($session['status'] ?? '') !== 'closed' && !($session['meeting_view']['access']['accessible'] ?? false) && !empty($session['meeting_view']['access']['message']))))
    <div class="teacher-session-actions">
        @if(!empty($session['meeting_view']['join_url']))
        <a class="teacher-session-join" href="{{ $session['meeting_view']['join_url'] }}" target="_blank" rel="noopener">
            <i class="fa fa-sign-in"></i> Vào học
        </a>
        @elseif(!($session['meeting_view']['access']['accessible'] ?? false) && !empty($session['meeting_view']['access']['message']))
        <span class="teacher-session-message">{{ $session['meeting_view']['access']['message'] }}</span>
        @endif
        @if(!empty($session['meeting_view']['join_url']) && !($session['meeting_view']['is_closed'] ?? false))
        <form method="POST" action="{{ route('center.gv.session.finish', $session['id']) }}" onsubmit="return confirm('Kết thúc buổi học này và đóng link phòng học cho tất cả mọi người?')">
            @csrf
            <button type="submit" class="teacher-session-finish"><i class="fa fa-stop"></i> Kết thúc</button>
        </form>
        @endif
    </div>
    @endif
</article>
