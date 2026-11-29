@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Cấu hình phòng học — ' . ($classInfo->ten_lop ?? ''))
@section('content')
<style>
    .classroom-config-page { width: 100%; max-width: 1680px; margin: 0 auto; padding: 20px; box-sizing: border-box; color: #172033; font-family: Inter, system-ui, -apple-system, sans-serif; }
    .classroom-config-page [hidden] { display: none !important; }
    .classroom-config-page .center-page-header { margin-bottom: 16px !important; }
    .classroom-config-page .center-stat-cards { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; margin-bottom: 16px !important; }
    .classroom-config-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; align-items: stretch; }
    .cfg-card { position: relative; min-width: 0; padding: 20px; border: 1px solid #e2e8f0; border-radius: 16px; background: #fff; box-shadow: 0 8px 24px rgba(15, 23, 42, .04); box-sizing: border-box; }
    .cfg-card-wide, .cfg-actions, .cfg-recordings-card { grid-column: 1 / -1; }
    .cfg-card:has(.center-form-select.is-open) { z-index: 30; }
    .cfg-card-title { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; color: #172033; font-size: 15px; font-weight: 750; }
    .cfg-card-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 34px; width: 34px; height: 34px; border-radius: 9px; background: rgba(var(--primary-rgb, 30, 58, 138), .08); color: var(--primary-color, #1E3A8A); }
    .cfg-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .cfg-group { display: flex; min-width: 0; flex-direction: column; gap: 0; }
    .cfg-group + .cfg-group-stack { margin-top: 12px; }
    .cfg-group label, .cfg-group-label { margin: 0; color: #475569; font-size: 12px; font-weight: 600; line-height: 1.2; }
    .cfg-group input[type="text"], .cfg-group input[type="url"], .cfg-group input[type="number"] { width: 100%; height: 38px; margin: 0; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #334155; font-family: inherit; font-size: 13px; font-weight: 500; outline: none; box-shadow: none; box-sizing: border-box; }
    .cfg-group input:focus { border-color: #94a3b8; box-shadow: 0 0 0 3px rgba(148, 163, 184, .15); }
    .cfg-group .center-form-select__button { height: 38px; }
    .cfg-help { margin-top: 2px; color: #64748b; font-size: 11px; line-height: 1.5; }
    .cfg-platform-status { display: none; align-items: center; gap: 8px; margin-top: 14px; padding: 11px 13px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; color: #475569; font-size: 12px; font-weight: 600; }
    .cfg-platform-dot { width: 8px; height: 8px; flex: 0 0 8px; border-radius: 50%; }
    .cfg-toggle-list { display: grid; gap: 8px; }
    .cfg-toggle { display: flex; align-items: center; gap: 10px; min-height: 38px; padding: 0 12px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; }
    .cfg-toggle input { width: 17px; height: 17px; margin: 0 !important; accent-color: var(--primary-color, #1E3A8A); cursor: pointer; }
    .cfg-toggle label { flex: 1; margin: 0 !important; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; }
    .cfg-usage { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 14px; }
    .cfg-usage-item { padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; text-align: center; }
    .cfg-usage-number { color: var(--primary-color, #1E3A8A); font-size: 18px; font-weight: 800; line-height: 1.2; }
    .cfg-usage-label { margin-top: 3px; color: #64748b; font-size: 10px; font-weight: 700; text-transform: uppercase; }
    .cfg-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
    .cfg-button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 38px; margin: 0; padding: 0 15px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #475569 !important; font-family: inherit; font-size: 12px; font-weight: 700; line-height: 1; text-decoration: none !important; cursor: pointer; box-sizing: border-box; }
    .cfg-button:hover { border-color: #94a3b8; background: #f8fafc; color: #334155 !important; }
    .cfg-button-primary { border-color: var(--primary-color, #1E3A8A); background: var(--primary-color, #1E3A8A); color: #fff !important; box-shadow: 0 5px 12px rgba(var(--primary-rgb, 30, 58, 138), .18); }
    .cfg-button-primary:hover { border-color: var(--primary-dark, #172554); background: var(--primary-dark, #172554); color: #fff !important; }
    .cfg-alert { margin-bottom: 16px; padding: 11px 14px; border: 1px solid #bbf7d0; border-radius: 10px; background: #f0fdf4; color: #166534; font-size: 13px; font-weight: 600; }
    .cfg-recordings-scroll-note { display: none; margin: 0 0 8px; color: #64748b; font-size: 11px; }
    .cfg-recordings-wrap { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; -webkit-overflow-scrolling: touch; }
    .cfg-recordings-table { width: 100%; min-width: 720px; border-collapse: collapse; font-size: 12px; }
    .cfg-recordings-table th { padding: 11px 12px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 10px; font-weight: 750; letter-spacing: .03em; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .cfg-recordings-table td { padding: 11px 12px; border-bottom: 1px solid #eef2f7; color: #334155; vertical-align: middle; }
    .cfg-recordings-table tr:last-child td { border-bottom: 0; }
    .cfg-recording-status { display: inline-flex; align-items: center; justify-content: center; min-height: 26px; padding: 0 9px; border-radius: 999px; font-size: 10px; font-weight: 700; white-space: nowrap; }
    .cfg-recording-status.done { border: 1px solid #a7f3d0; background: #ecfdf5; color: #15803d; }
    .cfg-recording-status.processing { border: 1px solid #fde68a; background: #fffbeb; color: #b45309; }
    .cfg-recording-status.failed, .cfg-recording-status.recording { border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; }
    .cfg-recording-actions { display: flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: nowrap; }
    .cfg-recording-action, .cfg-recording-delete { display: inline-flex; align-items: center; justify-content: center; gap: 5px; height: 30px; margin: 0; padding: 0 9px; border: 1px solid #dbe3ee; border-radius: 8px; background: #f8fafc; color: #334155 !important; font-family: inherit; font-size: 10px; font-weight: 700; line-height: 1; text-decoration: none !important; white-space: nowrap; cursor: pointer; box-sizing: border-box; }
    .cfg-recording-action.play { border-color: var(--primary-color, #1E3A8A); background: var(--primary-color, #1E3A8A); color: #fff !important; }
    .cfg-recording-action.drive { border-color: #bfdbfe; background: #eff6ff; color: #2563eb !important; }
    .cfg-recording-delete { width: 30px; padding: 0; border-color: #fecaca; background: #fef2f2; color: #dc2626 !important; }
    .classroom-config-page .cwm-upload, .classroom-config-page .cwm-source .center-form-select__button { height: 38px; border-radius: 10px; }
    .classroom-config-page .cwm-actions .cwm-action { height: 30px; min-height: 30px; border-radius: 8px; }
    .classroom-config-page .cwm-pin { width: 30px; height: 30px; border-radius: 8px; }
    @media (max-width: 900px) {
        .classroom-config-form { grid-template-columns: 1fr; }
        .cfg-card-wide, .cfg-actions, .cfg-recordings-card { grid-column: 1; }
    }
    @media (max-width: 767.98px) {
        .classroom-config-page { padding: 12px; }
        .classroom-config-page .center-stat-cards { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
        .cfg-card { padding: 16px; border-radius: 14px; }
        .cfg-row { grid-template-columns: 1fr; }
        .cfg-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cfg-actions .cfg-button { width: 100%; }
        .cfg-actions .cfg-button-primary { grid-column: 1 / -1; }
        .cfg-recordings-scroll-note { display: block; }
    }
    @media (max-width: 440px) {
        .classroom-config-page { padding: 10px; }
        .classroom-config-page .center-stat-cards { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
        .cfg-card { padding: 14px 12px; }
        .cfg-actions { grid-template-columns: 1fr; }
        .cfg-actions .cfg-button-primary { grid-column: 1; }
    }
</style>

<div class="classroom-config-page">
    <x-center.page-header
        :title="'Cấu hình phòng học · ' . ($classInfo->ten_lop ?? 'Lớp #' . $classInfo->id)"
        :description="'Room: ' . $config->room_name . ' · Mã lớp: ' . ($classInfo->ma_lop ?? '—')"
        icon="fa-cog"
    >
        <x-slot name="actions">
            <a href="/admincp/center/lop-hoc/{{ $classInfo->id }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i><span>Quay lại lớp</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="$configStatCards" />

    @if(session('flash_message'))
        <div class="cfg-alert"><i class="fa fa-check-circle" aria-hidden="true"></i> {{ session('flash_message') }}</div>
    @endif

    <form class="classroom-config-form" method="POST" action="/admincp/center/classroom/config/{{ $classInfo->id }}">
        @csrf
        <input type="hidden" name="return_url" value="{{ url()->previous() }}">

        <section class="cfg-card cfg-card-wide">
            <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-video-camera" aria-hidden="true"></i></span>Loại phòng học</h2>
            <div class="cfg-row">
                <div class="cfg-group">
                    <x-center.form-select id="roomTypeSelect" name="room_type" :options="$roomTypeSelectOptions" :selected="$config->room_type" placeholder="Chọn phương thức học" label="Phương thức học trực tuyến" />
                </div>
                <div class="cfg-group">
                    <label for="maxParticipants">Số người tối đa</label>
                    <input id="maxParticipants" type="number" name="max_participants" value="{{ $config->max_participants }}" min="2" max="200">
                </div>
            </div>

            <div id="zoomLinkGroup" class="cfg-group cfg-group-stack" @if($config->room_type !== 'zoom') hidden @endif>
                <label for="zoomLink">Link Zoom cố định (tùy chọn)</label>
                <input id="zoomLink" type="url" name="zoom_link" value="{{ $config->zoom_link }}" placeholder="https://zoom.us/j/...">
                <small class="cfg-help">Nếu nhập, hệ thống sử dụng link này cho mọi buổi học thay vì tạo link tự động.</small>
            </div>

            <div id="jitsiStreamGroup" @if($config->room_type !== 'jitsi') hidden @endif>
                <div class="cfg-row" style="margin-top: 14px;">
                    <div class="cfg-group">
                        <label for="youtubeStreamKey">YouTube Stream Key</label>
                        <input id="youtubeStreamKey" type="text" name="youtube_stream_key" value="{{ $config->youtube_stream_key ?? '' }}" placeholder="xxxx-xxxx-xxxx-xxxx-xxxx" autocomplete="off">
                        <small class="cfg-help">Chỉ quản trị viên có thể xem và cập nhật khóa phát trực tiếp.</small>
                    </div>
                    <div class="cfg-group">
                        <label for="youtubeRtmpUrl">RTMP URL</label>
                        <input id="youtubeRtmpUrl" type="url" name="youtube_rtmp_url" value="{{ $config->youtube_rtmp_url ?? 'rtmp://a.rtmp.youtube.com/live2' }}" placeholder="rtmp://a.rtmp.youtube.com/live2">
                        <small class="cfg-help">Mặc định dùng YouTube Live; có thể thay bằng máy chủ RTMP khác.</small>
                    </div>
                </div>
            </div>

            <div id="zoomLivestreamGroup" @if($config->room_type !== 'zoom') hidden @endif>
                <div class="cfg-row" style="margin-top: 14px;">
                    <div class="cfg-group">
                        <label for="youtubeSessionId">Buổi học Zoom</label>
                        <select id="youtubeSessionId" name="youtube_session_id">
                            <option value="">-- Chọn buổi Zoom để livestream --</option>
                            @foreach($zoomSessions as $zoomSession)
                                <option value="{{ $zoomSession->id }}">{{ $zoomSession->ngay_hoc }} · {{ $zoomSession->gio_bat_dau }} · Buổi #{{ $zoomSession->id }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cfg-group">
                        <label for="youtubePageUrl">YouTube Watch URL</label>
                        <input id="youtubePageUrl" type="url" name="youtube_page_url" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                </div>
                <div class="cfg-row">
                    <div class="cfg-group">
                        <label for="youtubeLivestreamRtmpUrl">YouTube RTMP(S) URL</label>
                        <input id="youtubeLivestreamRtmpUrl" type="url" name="youtube_rtmp_url" value="rtmps://a.rtmps.youtube.com/live2" placeholder="rtmps://a.rtmps.youtube.com/live2">
                    </div>
                    <div class="cfg-group">
                        <label for="youtubeLivestreamStreamKey">YouTube Stream Key</label>
                        <input id="youtubeLivestreamStreamKey" type="password" name="youtube_stream_key" placeholder="Chỉ nhập khi cấu hình hoặc thay key" autocomplete="new-password">
                        <small class="cfg-help">Key được mã hóa ở máy chủ và không hiển thị lại sau khi lưu.</small>
                    </div>
                </div>
            </div>

            <div class="cfg-platform-status" id="platformStatus">
                <span class="cfg-platform-dot" id="platformStatusIndicator"></span>
                <span id="platformStatusText"></span>
            </div>
            <p class="cfg-help" style="margin: 10px 0 0;">Phòng được mở trước giờ học theo quyền của giảng viên và học viên, sau đó tự đóng theo cấu hình lịch.</p>
        </section>

        <section class="cfg-card">
            <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-circle" aria-hidden="true"></i></span>Ghi hình</h2>
            <div class="cfg-toggle" style="margin-bottom: 14px;">
                <input type="checkbox" name="auto_record" id="autoRec" value="1" {{ $config->auto_record ? 'checked' : '' }}>
                <label for="autoRec">Tự động ghi hình khi có người tham gia</label>
            </div>
            <div class="cfg-row">
                <div class="cfg-group">
                    <x-center.form-select id="recordingQuality" name="recording_quality" :options="$recordingQualitySelectOptions" :selected="$config->recording_quality" placeholder="Chọn chất lượng" label="Chất lượng" />
                </div>
                <div class="cfg-group">
                    <label for="retentionDays">Thời gian lưu (ngày)</label>
                    <input id="retentionDays" type="number" name="retention_days" value="{{ $config->retention_days }}" min="0" placeholder="0 = vĩnh viễn">
                </div>
            </div>
        </section>

        <section class="cfg-card">
            <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-cloud" aria-hidden="true"></i></span>Lưu trữ</h2>
            <div class="cfg-row">
                <div class="cfg-group">
                    <x-center.form-select id="storageProvider" name="storage_provider" :options="$storageProviderSelectOptions" :selected="$config->storage_provider" placeholder="Chọn nơi lưu trữ" label="Provider" />
                </div>
                <div class="cfg-group">
                    <label for="storageFolder">Thư mục (tùy chọn)</label>
                    <input id="storageFolder" type="text" name="storage_folder" value="{{ $config->storage_folder }}" placeholder="Tên thư mục tùy chỉnh">
                </div>
            </div>
            <div class="cfg-usage">
                <div class="cfg-usage-item"><div class="cfg-usage-number">{{ $storageUsage['total_mb'] ?? 0 }}</div><div class="cfg-usage-label">MB sử dụng</div></div>
                <div class="cfg-usage-item"><div class="cfg-usage-number">{{ $storageUsage['file_count'] ?? 0 }}</div><div class="cfg-usage-label">Bản ghi</div></div>
            </div>
        </section>

        <section class="cfg-card">
            <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-sliders" aria-hidden="true"></i></span>Tính năng</h2>
            <div class="cfg-toggle-list">
                <div class="cfg-toggle"><input type="checkbox" name="enable_chat" id="enChat" value="1" {{ $config->enable_chat ? 'checked' : '' }}><label for="enChat">Chat trong phòng</label></div>
                <div class="cfg-toggle"><input type="checkbox" name="enable_screen_share" id="enScreen" value="1" {{ $config->enable_screen_share ? 'checked' : '' }}><label for="enScreen">Chia sẻ màn hình</label></div>
                <div class="cfg-toggle"><input type="checkbox" name="enable_whiteboard" id="enWb" value="1" {{ $config->enable_whiteboard ? 'checked' : '' }}><label for="enWb">Bảng trắng</label></div>
            </div>
        </section>

        <section id="workspaceMaterialConfig" class="cfg-card" @if(!in_array($config->room_type, $workspaceMaterialPlatforms, true)) hidden @endif>
            <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-folder-open" aria-hidden="true"></i></span>Tài liệu theo buổi học</h2>
            <div class="cfg-group" style="margin-bottom: 14px;">
                <x-center.form-select id="workspaceSessionSelect" name="workspace_session_id" :options="$workspaceSessionSelectOptions" placeholder="Chọn buổi học" label="Buổi học trực tuyến" />
            </div>
            @include('trungtam.classroom.partials.material_manager')
        </section>

        <div class="cfg-actions">
            <a href="{{ route('ad.center.classroom.recordings', $classInfo->id) }}" class="cfg-button"><i class="fa fa-list" aria-hidden="true"></i>Quản lý bản ghi</a>
            <a href="/admincp/center/lop-hoc/{{ $classInfo->id }}" class="cfg-button"><i class="fa fa-arrow-left" aria-hidden="true"></i>Quay lại</a>
            <button type="submit" class="cfg-button cfg-button-primary"><i class="fa fa-floppy-o" aria-hidden="true"></i>Lưu cấu hình</button>
        </div>
    </form>

    @if($recordings->isNotEmpty())
        <section class="cfg-card cfg-recordings-card" style="margin-top: 16px;">
                <h2 class="cfg-card-title"><span class="cfg-card-icon"><i class="fa fa-video-camera" aria-hidden="true"></i></span>Bản ghi gần đây ({{ $recordings->count() }})</h2>
                <p class="cfg-recordings-scroll-note"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ bảng</p>
                <div class="cfg-recordings-wrap">
                    <table class="cfg-recordings-table">
                        <thead><tr><th>Ngày</th><th>Thời lượng</th><th>Kích thước</th><th>Lưu trữ</th><th>Trạng thái</th><th style="text-align:center;">Thao tác</th></tr></thead>
                        <tbody>
                        @foreach($recordings as $recording)
                            <tr>
                                <td>{{ $recording->display_recorded_at }}</td>
                                <td>{{ $recording->duration_minutes }} phút</td>
                                <td>{{ $recording->file_size_mb }} MB</td>
                                <td>{{ $recording->storage_label }}</td>
                                <td><span class="cfg-recording-status {{ $recording->status }}">{{ $recording->status_label }}</span></td>
                                <td>
                                    <div class="cfg-recording-actions">
                                        @if($recording->can_playback)
                                            <a class="cfg-recording-action play" href="{{ $recording->playback_route }}" target="_blank" rel="noopener"><i class="fa fa-play" aria-hidden="true"></i>Xem lại</a>
                                        @endif
                                        @if($recording->drive_url)
                                            <a class="cfg-recording-action drive" href="{{ $recording->drive_url }}" target="_blank" rel="noopener"><i class="fa fa-google" aria-hidden="true"></i>Bản sao</a>
                                        @endif
                                        @if($recording->can_delete)
                                            <form action="/admincp/center/classroom/recording/{{ $recording->record_id }}/delete" method="POST" class="cfg-recording-delete-form">
                                                @csrf
                                                <button class="cfg-recording-delete" type="submit" title="Xóa bản ghi" aria-label="Xóa bản ghi"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
        </section>
    @endif
</div>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'classroomRecordingDeleteModal',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'title' => 'Xác nhận xóa bản ghi',
    'message' => 'Bản ghi sẽ bị xóa và không thể khôi phục sau thao tác này.',
    'cancelText' => 'Hủy',
    'confirmText' => 'Xóa bản ghi',
    'cancelId' => 'classroomRecordingDeleteCancel',
    'confirmId' => 'classroomRecordingDeleteConfirm',
])

<script src="/js/classroom-workspace.js?v={{ filemtime(public_path('js/classroom-workspace.js')) }}"></script>
<script>
    const platformStatuses = @json($platformStatuses);
    const workspaceMaterialPlatforms = @json($workspaceMaterialPlatforms);
    let pendingDeleteForm = null;

    function updatePlatformInfo() {
        const roomType = document.getElementById('roomTypeSelect')?.value;
        const wrapper = document.getElementById('platformStatus');
        const indicator = document.getElementById('platformStatusIndicator');
        const textNode = document.getElementById('platformStatusText');
        const status = platformStatuses[roomType];

        document.getElementById('zoomLinkGroup').hidden = roomType !== 'zoom';
        document.getElementById('jitsiStreamGroup').hidden = roomType !== 'jitsi';
        document.getElementById('zoomLivestreamGroup').hidden = roomType !== 'zoom';
        document.getElementById('workspaceMaterialConfig').hidden = !workspaceMaterialPlatforms.includes(roomType);

        if (!status) {
            wrapper.style.display = 'none';
            return;
        }

        const ready = status.ok;
        wrapper.style.display = 'flex';
        indicator.style.background = ready ? status.colorReadyDot : status.colorErrorDot;
        textNode.style.color = ready ? status.colorReadyText : status.colorErrorText;
        textNode.textContent = status.name + ': ' + (ready ? status.textReady : status.textError);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const roomTypeSelect = document.getElementById('roomTypeSelect');
        const sessionSelect = document.getElementById('workspaceSessionSelect');
        const managerRoot = document.querySelector('#workspaceMaterialConfig [data-classroom-material-manager]');
        const deleteModal = document.getElementById('classroomRecordingDeleteModal');
        const deleteCancel = document.getElementById('classroomRecordingDeleteCancel');
        const deleteConfirm = document.getElementById('classroomRecordingDeleteConfirm');

        updatePlatformInfo();
        roomTypeSelect?.addEventListener('change', updatePlatformInfo);
        sessionSelect?.addEventListener('change', function () {
            managerRoot?.classroomMaterialManager?.setSession(this.value);
        });

        document.querySelectorAll('.cfg-recording-delete-form').forEach(form => {
            form.addEventListener('submit', event => {
                event.preventDefault();
                pendingDeleteForm = form;
                deleteModal?.classList.add('is-visible');
                deleteModal?.setAttribute('aria-hidden', 'false');
            });
        });

        deleteCancel?.addEventListener('click', () => {
            pendingDeleteForm = null;
            deleteModal?.classList.remove('is-visible');
            deleteModal?.setAttribute('aria-hidden', 'true');
        });
        deleteConfirm?.addEventListener('click', () => {
            pendingDeleteForm?.submit();
        });
    });
</script>
@stop
