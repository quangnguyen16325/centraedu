@extends('trungtam.center_sv_master')
@section('title', 'Bản ghi buổi học — ' . ($classInfo->ten_lop ?? ''))
@section('page_title', 'Bản ghi buổi học')
@section('content')
<link rel="stylesheet" href="/css/center-recordings.css?v={{ filemtime(public_path('css/center-recordings.css')) }}">
<div class="recording-page recording-page--student">
    <x-center.page-header title="Bản ghi buổi học" :description="$classInfo->ten_lop . ' · ' . $classInfo->ma_lop" icon="fa-video-camera" :action-url="$recordingOverviewUrl" action-label="Tất cả bản ghi" action-icon="fa-arrow-left" />
    @include('trungtam.hocvien.partials.recording_filters', [
        'filterAction' => $hvBase . '/recordings/' . $classInfo->id,
        'filters' => $filters,
    ])
    <div id="recording-results" aria-live="polite">
        @if($recordings->isEmpty())
            <x-center.empty-state icon="fa-video-camera" title="Chưa có bản ghi phù hợp" description="Thử thay đổi bộ lọc. Bản ghi chỉ xuất hiện sau khi hoàn tất xử lý." />
        @else
            <div class="recording-panel recording-student-panel">
                <div class="recording-panel-head">
                    <strong>Danh sách bản ghi</strong>
                    <span>Hiển thị {{ number_format($recordings->total()) }} bản ghi hoàn tất, mới nhất trước</span>
                </div>
                <div class="recording-list">
                    @foreach($recordings as $recording)
                        <article class="recording-card">
                            <div class="recording-icon"><i class="fa fa-film" aria-hidden="true"></i></div>
                            <div class="recording-info">
                                <h3>{{ $recording->display_session }}</h3>
                                <div class="recording-student-meta">
                                    <span><i class="fa fa-video-camera" aria-hidden="true"></i> {{ $recording->platform_label }}</span>
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ (int)$recording->duration_minutes }} phút</span>
                                    <span><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Ghi lúc {{ $recording->display_recorded_at }}</span>
                                    @if($recording->room_name)
                                        <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $recording->room_name }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="recording-actions">
                                <a class="recording-action play" href="{{ $recording->playback_url }}" target="_blank" rel="noopener" @if($recording->can_seek) data-recording-player data-recording-title="{{ $recording->display_session }}" @endif><i class="fa fa-play" aria-hidden="true"></i> Xem lại</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
            <x-center.pagination :paginator="$recordings" :query="request()->query()" item-label="bản ghi" />
        @endif
    </div>
</div>
@include('trungtam.classroom.partials.recording_player')
<script src="/js/center-recordings.js?v={{ filemtime(public_path('js/center-recordings.js')) }}" defer></script>
@endsection
