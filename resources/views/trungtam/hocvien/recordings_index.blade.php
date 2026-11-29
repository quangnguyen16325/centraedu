@extends('trungtam.center_sv_master')
@section('title', 'Bản ghi buổi học')
@section('page_title', 'Bản ghi buổi học')
@section('content')
<link rel="stylesheet" href="/css/center-recordings.css?v={{ filemtime(public_path('css/center-recordings.css')) }}">
<div class="recording-page recording-page--student">
    <x-center.page-header title="Bản ghi buổi học" description="Xem lại các buổi học đã hoàn tất của những lớp bạn đang theo học." icon="fa-video-camera" />
    @include('trungtam.hocvien.partials.recording_filters', [
        'filterAction' => $hvBase . '/recordings',
        'searchPlaceholder' => 'Tên lớp, mã lớp hoặc phòng học',
        'filters' => $filters,
        'classOptions' => $classOptions,
        'platformOptions' => $platformOptions,
    ])
    <div id="recording-results" aria-live="polite">
        @if($classes->isEmpty())
            <x-center.empty-state icon="fa-video-camera" title="Chưa có bản ghi phù hợp" description="Thử thay đổi bộ lọc hoặc quay lại sau khi buổi học hoàn tất." />
        @else
            <div class="recording-panel recording-student-panel">
                <div class="recording-panel-head">
                    <strong>Danh sách lớp có bản ghi</strong>
                    <span>Hiển thị {{ number_format($classes->total()) }} lớp phù hợp với bộ lọc</span>
                </div>
                <div class="recording-grid">
                    @foreach($classes as $class)
                        <article class="recording-card recording-class-card">
                            <div class="recording-class-head">
                                <div class="recording-icon"><i class="fa fa-film" aria-hidden="true"></i></div>
                                <div class="recording-info">
                                    <h3>{{ $class->class_name ?: 'Lớp #' . $class->center_lhp_id }}</h3>
                                    <p><i class="fa fa-tag" aria-hidden="true"></i> {{ $class->class_code ?: 'Chưa có mã lớp' }}</p>
                                </div>
                                <span class="recording-class-count">
                                    <i class="fa fa-video-camera" aria-hidden="true"></i>
                                    {{ $class->recording_count }} bản ghi
                                </span>
                            </div>
                            <div class="recording-class-footer">
                                <span class="recording-class-latest">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    Mới nhất: {{ $class->display_latest_recorded_at }}
                                </span>
                                <a class="recording-action play" href="{{ $class->recordings_url }}">
                                    Xem bản ghi <i class="fa fa-angle-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
            <x-center.pagination :paginator="$classes" :query="request()->query()" item-label="lớp học" />
        @endif
    </div>
</div>
<script src="/js/center-recordings.js?v={{ filemtime(public_path('js/center-recordings.js')) }}" defer></script>
@endsection
