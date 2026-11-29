@extends('trungtam.center_admin_master')
@section('page_title', 'Bản ghi buổi học')
@section('content')
<link rel="stylesheet" href="/css/center-recordings.css?v={{ filemtime(public_path('css/center-recordings.css')) }}">
<div class="recording-page">
    <x-center.page-header title="Bản ghi buổi học" description="Quản lý bản ghi và bản sao lưu của các buổi học trực tuyến." icon="fa-video-camera" />
    <div id="recording-stats" data-recording-static-stats><x-center.stat-cards :items="$statCards" /></div>

    <x-center.filter-bar id="recording-filter" :action="route('ad.center.recordings.index')" title="Bộ lọc nâng cao" :default-collapsed="true" search-name="" :reset-url="route('ad.center.recordings.index')">
        <x-slot:fields>
            <x-center.form-select id="recording-class" name="class" :options="$classSelectOptions" :selected="$filterClass" placeholder="Tất cả lớp" label="Lớp học" />
            <x-center.form-select id="recording-platform" name="platform" :options="$platformSelectOptions" :selected="$filterPlatform" placeholder="Tất cả nền tảng" label="Nền tảng" />
            <x-center.form-select id="recording-source" name="source" :options="$sourceSelectOptions" :selected="$filterSource" placeholder="Tất cả nguồn" label="Nguồn" />
            <x-center.form-select id="recording-provider" name="provider" :options="$providerSelectOptions" :selected="$filterProvider" placeholder="Tất cả lưu trữ" label="Lưu trữ" />
            <x-center.form-select id="recording-status" name="status" :options="$statusSelectOptions" :selected="$filterStatus" placeholder="Tất cả trạng thái" label="Trạng thái" />
            <div>
                <label class="recording-field-label" for="recording-date-from_visible">Từ ngày</label>
                <x-center.form-date id="recording-date-from" name="date_from" :value="$filterDateFrom" label="Từ ngày" />
            </div>
            <div>
                <label class="recording-field-label" for="recording-date-to_visible">Đến ngày</label>
                <x-center.form-date id="recording-date-to" name="date_to" :value="$filterDateTo" label="Đến ngày" />
            </div>
            <div class="recording-keyword">
                <label class="recording-field-label" for="recording-keyword">Từ khóa</label>
                <input id="recording-keyword" type="search" name="keyword" value="{{ $filterKeyword }}" maxlength="100" placeholder="Lớp, mã lớp, phòng...">
            </div>
            <div id="recording-date-error" class="recording-date-error" role="alert" hidden>
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                <span></span>
            </div>
        </x-slot:fields>
    </x-center.filter-bar>
    <div id="recording-error" class="recording-error" role="alert" hidden></div>
    <div id="recording-results" aria-live="polite">
        @if($recordings->isEmpty())
            <x-center.empty-state icon="fa-video-camera" title="Chưa có bản ghi phù hợp" description="Thử thay đổi bộ lọc hoặc quay lại sau khi buổi học hoàn tất." />
        @else
            <div class="center-data-table-panel recording-panel">
                <div class="center-data-table-panel-head recording-panel-head">
                    <div>
                        <strong class="center-data-table-panel-title">Danh sách bản ghi</strong>
                        <span class="center-data-table-panel-meta">Hiển thị {{ number_format($recordings->total()) }} kết quả theo bộ lọc</span>
                    </div>
                </div>
                <div class="center-data-table-scroll-hint recording-scroll-hint"><i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng</div>
                <x-center.data-table table-class="recording-table" wrapper-class="recording-table-wrap" label="Danh sách bản ghi, cuộn ngang để xem hành động">
                    <x-slot:head>
                        <tr>
                            <th>Lớp</th><th>Buổi học</th><th>Nền tảng</th><th>Nguồn</th><th>Thời lượng</th>
                            <th>Dung lượng</th><th>Ngày ghi</th><th>Trạng thái</th><th>Hành động</th>
                        </tr>
                    </x-slot:head>
                    @foreach($recordings as $recording)
                                <tr>
                                    <td>
                                        <span class="recording-cell-main" title="{{ $recording->class_name }}">{{ $recording->class_name ?: 'Lớp #' . $recording->center_lhp_id }}</span>
                                        <span class="recording-cell-sub" title="{{ $recording->class_code }}">{{ $recording->class_code ?: '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="recording-cell-main" title="{{ $recording->display_session }}">{{ $recording->display_session }}</span>
                                        <span class="recording-cell-sub" title="{{ $recording->room_name }}">{{ $recording->room_name ?: '—' }}</span>
                                    </td>
                                    <td><span class="recording-platform"><i class="fa fa-video-camera" aria-hidden="true"></i>{{ $recording->platform_label }}</span></td>
                                    <td><span class="recording-source"><i class="fa fa-database" aria-hidden="true"></i>{{ $recording->source_label }}</span></td>
                                    <td><span class="recording-metric"><i class="fa fa-clock-o" aria-hidden="true"></i>{{ (int)$recording->duration_minutes }} phút</span></td>
                                    <td><span class="recording-metric"><i class="fa fa-hdd-o" aria-hidden="true"></i>{{ number_format((float)$recording->file_size_mb, 1) }} MB</span></td>
                                    <td><span class="recording-date"><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $recording->display_recorded_at }}</span></td>
                                    <td>
                                        <span class="recording-badge {{ $recording->status }}">{{ $recording->status_label }}</span>
                                        @if($recording->status_detail)
                                            <br><span class="muted">{{ $recording->status_detail }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="recording-actions">
                                            @if($recording->can_playback)
                                                <a class="recording-action play" href="{{ $recording->playback_route }}" target="_blank" rel="noopener" @if($recording->can_seek) data-recording-player data-recording-title="{{ $recording->display_session }}" @endif><i class="fa fa-play" aria-hidden="true"></i> Xem lại</a>
                                            @endif

                                            @if($recording->drive_url)
                                                <a class="recording-action drive" href="{{ $recording->drive_url }}" target="_blank" rel="noopener" title="Bản sao lưu trên Google Drive"><i class="fa fa-google" aria-hidden="true"></i> Bản sao</a>
                                            @endif

                                            @if($recording->can_download)
                                                <a class="recording-action" href="{{ route('ad.center.recordings.download', $recording->record_id) }}"><i class="fa fa-download" aria-hidden="true"></i> Tải xuống</a>
                                            @endif

                                            @if(!$recording->can_playback && !$recording->drive_url)
                                                <span class="muted">Không khả dụng</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                    @endforeach
                </x-center.data-table>
            </div>
            <x-center.pagination :paginator="$recordings" :query="request()->query()" item-label="bản ghi" />
        @endif
    </div>
</div>
@include('trungtam.classroom.partials.recording_player')
<script src="/js/center-recordings.js?v={{ filemtime(public_path('js/center-recordings.js')) }}" defer></script>
@endsection
