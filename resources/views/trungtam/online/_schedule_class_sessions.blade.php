@forelse($sessions as $session)
    <div class="bhtt-session" data-online-session="{{ $session->id }}">
        <div>
            <div class="bhtt-session-date">{{ $session->date }}</div>
            <div class="bhtt-session-time">{{ $session->start_time }} - {{ $session->end_time }}</div>
        </div>
        <div>
            <div class="bhtt-session-title">
                Buổi học trực tuyến
                @if(!empty($session->is_bu))
                    <span class="bhtt-platform" style="color:#92400e;background:#fef3c7;border:1px solid #fde68a">
                        <i class="fa fa-refresh"></i> Phát sinh / Bù
                    </span>
                @endif
                <span class="bhtt-platform" style="color:{{ $session->platform_info['color'] }};background:{{ $session->platform_info['bg'] }}">
                    <i class="fa {{ $session->platform_info['icon'] }}"></i> {{ $session->platform_info['label'] }}
                </span>
                <span class="bhtt-status bhtt-status-{{ $session->status }}">{{ $session->status_label }}</span>
            </div>
            <div class="bhtt-session-subtitle">
                <span><i class="fa fa-sticky-note-o"></i> {{ $session->room }}</span>
                @if($isAdmin && $session->meeting_link_display)
                    <span><i class="fa fa-link"></i> {{ $session->meeting_link_display }}</span>
                @endif
            </div>
        </div>
        <div class="bhtt-session-actions">
            @if($isAdmin && !$session->is_closed)
                @include('trungtam.online._session_presence', ['presenceUrl' => $session->presence_url])
            @endif
            @include('trungtam.online._session_entry')
            @if($isAdmin && $session->can_manage_materials)
                <button
                    type="button"
                    class="bhtt-action bhtt-action-material js-toggle-materials"
                    aria-expanded="false"
                    data-material-panel-id="bhtt-materials-panel-{{ $class->id }}"
                    data-material-host-id="bhtt-materials-host-{{ $class->id }}"
                    data-material-session-id="{{ $session->id }}"
                    data-has-materials="{{ $session->material_count > 0 ? 'true' : 'false' }}"
                    title="Quản lý tài liệu"
                >
                    <i class="fa fa-folder-open-o"></i> <span data-material-count>{{ $session->material_count }}</span> tài liệu
                </button>
            @endif
            @if($isAdmin)
                <div class="bhtt-session-icon-actions">
                    @if($session->can_create_zoom)
                        <form method="POST" action="{{ $session->zoom_url }}">
                            @csrf
                            <button type="submit" class="bhtt-action" title="Tạo link Zoom"><i class="fa fa-video-camera"></i></button>
                        </form>
                    @endif
                    <a href="{{ $session->attendance_url }}" class="bhtt-action bhtt-action-success" title="Điểm danh"><i class="fa fa-check-square-o"></i></a>
                    @if(!$session->is_closed)
                        <button type="button" class="bhtt-action js-finish-session" title="Kết thúc buổi học" data-finish-url="{{ $session->finish_url }}"><i class="fa fa-stop"></i></button>
                    @endif
                    <button type="button" class="bhtt-action bhtt-action-danger js-delete-session" title="Xóa buổi học" data-delete-url="{{ $session->delete_url }}" data-delete-message="{{ $session->delete_message }}">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="bhtt-empty">Không có buổi học nào trong khoảng lọc hiện tại.</div>
@endforelse

@if($isAdmin && $hasMaterialSession)
    <div id="bhtt-materials-host-{{ $class->id }}" class="bhtt-material-host">
        <div id="bhtt-materials-panel-{{ $class->id }}" class="bhtt-material-panel" hidden>
            @include('trungtam.classroom.partials.material_manager', [
                'workspaceSessionId' => '',
                'workspaceBaseTemplate' => '/admincp/center/classroom/{sessionId}/workspace',
                'workspaceCanManage' => true,
                'workspaceCanPresent' => false,
            ])
        </div>
    </div>
@endif
