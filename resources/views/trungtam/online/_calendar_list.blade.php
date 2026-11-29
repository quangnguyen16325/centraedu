@forelse($schedules as $s)
@php
    $isClosed = in_array($s->computed_status ?? $s->trang_thai ?? null, ['completed', 'cancelled', 'closed'], true);
    $learningMode = $s->learning_mode ?? 'online';
    $isOffline = $learningMode === 'offline';
    $modeLabel = $s->mode_label ?? ($isOffline ? 'Trực tiếp' : 'Trực tuyến');
    $pInfo = $s->platform_info ?? ['label' => $s->room_type_label ?? 'Trực tuyến', 'icon' => 'fa-globe', 'color' => '#64748b', 'bg' => '#f1f5f9'];
@endphp
<div class="ol-card" data-class="{{ $s->ten_lop }}" data-status="{{ $s->computed_status }}" data-learning-mode="{{ $learningMode }}">
    <div class="ol-card-inner">
        <div class="ol-card-accent ol-card-accent-{{ $s->accent_class }}"></div>
        <div class="ol-card-body">
            <div class="ol-card-top">
                <div>
                    <span class="ol-class-name">Lớp học: {{ $s->ten_lop }}</span>
                    @if($s->computed_status === 'live')<span class="ol-live-badge">Đang diễn ra</span>@endif
                </div>
                <span style="font-size:11px;color:#94a3b8">Mã buổi: #{{ $s->id }}</span>
            </div>
            <div class="ol-card-meta">
                <span><i class="fa fa-user"></i> Giảng viên: {{ $s->teacher_display_name ?? 'Chưa phân công' }}</span>
                <span><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}</span>
                <span><i class="fa fa-info-circle"></i> {{ $s->status_label }}</span>
                @if($isOffline)
                    <span><i class="fa fa-building"></i> Hình thức: {{ $modeLabel }}</span>
                    <span><i class="fa fa-map-marker"></i> Phòng học: {{ $s->phong_hoc ?? 'Phòng học' }}</span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:{{ $pInfo['bg'] }};color:{{ $pInfo['color'] }};font-weight:600">
                        <i class="fa {{ $pInfo['icon'] }}"></i> Hình thức trực tuyến: {{ $pInfo['label'] }}
                    </span>
                @endif
            </div>
            <div class="ol-card-session">
                <span><i class="fa fa-clock-o"></i></span>
                <span>Buổi {{ $modeLabel }}:</span>
                <span class="time">{{ substr($s->gio_bat_dau, 0, 5) }} - {{ substr($s->gio_ket_thuc, 0, 5) }}</span>
                <span style="font-size:11px;color:#94a3b8">{{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}</span>
            </div>
        </div>
        <div class="ol-card-actions">
            @if($isOffline)
            <span style="font-size:12px;color:#047857;text-align:center;font-weight:700"><i class="fa fa-building"></i><br>{{ $s->phong_hoc ?? 'Trực tiếp' }}</span>
            @elseif(!$isClosed && ($s->link_meeting || $s->uses_dynamic_meeting_link))
            <a href="{{ route('center.meet', ['sessionId' => $s->id], false) }}" target="_blank" class="ol-enter-btn"><i class="fa fa-sign-in"></i> Vào lớp</a>
            @elseif(in_array($s->room_type, ['webrtc', 'jitsi']))
            <a href="/admincp/center/classroom/class/{{ $s->center_lhp_id }}" class="ol-enter-btn"><i class="fa fa-globe"></i> Vào lớp ({{ $s->room_type === 'jitsi' ? 'Jitsi' : 'WebRTC' }})</a>
            @elseif($isClosed)
            <span style="font-size:12px;color:#94a3b8;text-align:center">Đã kết thúc</span>
            @else
            <span style="font-size:12px;color:#94a3b8;text-align:center">Chưa có<br>đường dẫn</span>
            @endif
        </div>
    </div>
</div>
@empty
<div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px 20px;min-height:240px;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#94a3b8">
    <i class="fa fa-calendar-o" style="font-size:36px;margin-bottom:12px;opacity:.4"></i>
    <span style="font-size:14px;font-weight:600">Chưa có buổi học nào cả</span>
</div>
@endforelse

@include('center.partials.center_pagination', ['paginator' => $schedules, 'itemLabel' => 'buổi dạy'])
