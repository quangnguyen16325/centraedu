@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Bản ghi buổi học — ' . ($classInfo->ten_lop ?? ''))
@section('content')
<link rel="stylesheet" href="/css/center-recordings.css?v={{ filemtime(public_path('css/center-recordings.css')) }}">
<div class="recording-page">
    <x-center.page-header title="Bản ghi buổi học" :description="($classInfo->ten_lop ?? '') . ' · ' . ($classInfo->ma_lop ?? '')" icon="fa-video-camera" :action-url="route('ad.center.recordings.index', ['class' => $classInfo->id])" action-label="Lọc bản ghi của lớp" action-icon="fa-filter" />
    <x-center.stat-cards :items="$statCards" />
    <div class="recording-detail-actions">
        <a class="recording-action" href="/admincp/center/classroom/config/{{ $classInfo->id }}"><i class="fa fa-cog" aria-hidden="true"></i> Cấu hình</a>
        <a class="recording-action" href="/admincp/center/lop-hoc/{{ $classInfo->id }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Chi tiết lớp</a>
    </div>
    <div id="recording-results">
        <div class="recording-list">
            @forelse($recordings as $recording)
                <article class="recording-card">
                    <div class="recording-icon"><i class="fa fa-film" aria-hidden="true"></i></div>
                    <div class="recording-info">
                        <h3>{{ $recording->display_session }}</h3>
                        <p>{{ $recording->room_name }} · {{ $recording->platform_label }}</p>
                        <p>{{ $recording->display_recorded_at }} · {{ $recording->duration_minutes }} phút · {{ number_format((float)$recording->file_size_mb, 1) }} MB</p>
                        <p>{{ $recording->storage_label }}</p>
                        <span class="recording-badge {{ $recording->status }}">{{ $recording->status_label }}</span>
                        @if($recording->status_detail)
                            <p>{{ $recording->status_detail }}</p>
                        @endif
                    </div>
                    <div class="recording-actions recording-admin-actions">
                        @if($recording->can_playback)
                            <a href="{{ $recording->playback_route }}" class="recording-action play" target="_blank" rel="noopener" @if($recording->can_seek) data-recording-player data-recording-title="{{ $recording->display_session }}" @endif><i class="fa fa-play" aria-hidden="true"></i> Xem lại</a>
                        @endif

                        @if($recording->drive_url)
                            <a href="{{ $recording->drive_url }}" target="_blank" rel="noopener" class="recording-action drive" title="Bản sao lưu trên Google Drive"><i class="fa fa-google" aria-hidden="true"></i> Bản sao</a>
                        @endif

                        @if($recording->can_download)
                            <a class="recording-action" href="{{ route('ad.center.recordings.download', $recording->record_id) }}"><i class="fa fa-download" aria-hidden="true"></i> Tải xuống</a>
                        @endif

                        @if($recording->can_delete)
                            <form action="/admincp/center/classroom/recording/{{ $recording->record_id }}/delete" method="POST" data-recording-delete>
                                @csrf
                                <button class="recording-action delete" type="submit"><i class="fa fa-trash" aria-hidden="true"></i> Xóa</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <x-center.empty-state icon="fa-video-camera" title="Chưa có bản ghi cho lớp này" description="Bản ghi sẽ xuất hiện sau khi buổi học được ghi lại." />
            @endforelse
        </div>
        <x-center.pagination :paginator="$recordings" :query="request()->query()" item-label="bản ghi" />
    </div>
</div>
@include('center.partials.center_confirm_modal', [
    'modalId' => 'recording-delete-modal',
    'title' => 'Xác nhận xóa bản ghi',
    'message' => 'Bản ghi này sẽ không thể khôi phục sau khi xóa.',
    'type' => 'danger',
    'icon' => 'fa-trash',
    'cancelId' => 'recording-delete-cancel',
    'confirmId' => 'recording-delete-confirm',
    'confirmText' => 'Xóa bản ghi',
])
@include('trungtam.classroom.partials.recording_player')
<script src="/js/center-recordings.js?v={{ filemtime(public_path('js/center-recordings.js')) }}" defer></script>
@endsection
