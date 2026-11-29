<link rel="stylesheet" href="{{ asset('css/class-program-schedule.css') }}?v={{ filemtime(public_path('css/class-program-schedule.css')) }}">
<script src="{{ asset('js/class-program-schedule.js') }}?v={{ filemtime(public_path('js/class-program-schedule.js')) }}" defer></script>
<details class="class-program-schedule class-edit-section" data-class-id="{{ $lhp->id }}" data-csrf="{{ csrf_token() }}" @if($scheduleExpanded ?? true) open @endif>
    <summary class="class-section-toggle">
        <span class="cps-heading"><span class="cps-heading-icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span><span><strong>Thông tin chương trình học</strong><small>Cấu trúc từng buổi học, ngày học tự động và lịch trực tuyến</small></span></span>
        <i class="fa fa-chevron-down" aria-hidden="true"></i>
    </summary>
    <div class="class-program-schedule-body">
        <p class="class-setup-field-error" data-cps-feedback role="alert" hidden></p>
        <div class="cps-stats">
            <div class="cps-stat"><span class="cps-stat-icon"><i class="fa fa-book" aria-hidden="true"></i></span><span><strong>{{ $programSchedule['class_session_count'] }}</strong><small>Bài học</small></span></div>
            <div class="cps-stat"><span class="cps-stat-icon cps-stat-icon-online"><i class="fa fa-video-camera" aria-hidden="true"></i></span><span><strong>{{ $programSchedule['online_count'] }}</strong><small>Buổi trực tuyến</small></span></div>
        </div>
        <p class="class-program-schedule-help">
            <span class="class-program-schedule-help-icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
            <span>Sau khi thiết lập lịch khai giảng và lịch học của lớp, hệ thống sẽ tự động cập nhật ngày tương ứng cho từng nội dung. Không cho thêm tài liệu hay chỉnh sửa chương trình tại đây.</span>
        </p>
        <div class="cps-session-list" role="region" aria-label="Danh sách bài học và lịch phát sinh" tabindex="0">
        @forelse($programSchedule['groups'] as $group)
            <details class="class-program-schedule-group" data-group-key="{{ $group['key'] }}" open>
                <summary class="class-section-toggle">
                    <span class="cps-session-heading cps-lesson-heading">
                        <span class="cps-lesson-title-row">
                            <strong>{{ $group['display_title'] }}</strong>
                        </span>
                        <small>{{ $group['program_name'] }} <span aria-hidden="true">/</span> {{ $group['subject_name'] }}</small>
                    </span>
                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="class-program-schedule-body cps-lesson-body">
                    <div class="cps-curriculum-rows">
                        {{-- 1. Chuẩn bị bài --}}
                        <div class="cps-curriculum-row" data-content-type="preparation">
                            <div class="cps-row-main">
                                <span class="cps-row-icon cps-icon-prep"><i class="fa fa-book" aria-hidden="true"></i></span>
                                <div class="cps-row-info">
                                    <div class="cps-row-label">Chuẩn bị bài
                                        @if(!empty($group['prep_date_label']))
                                            : <strong class="cps-computed-date">{{ $group['prep_date_label'] }}</strong>
                                        @endif
                                    </div>
                                    @if(!empty($group['prep_items']))
                                        <div class="cps-row-subitems">
                                            @foreach($group['prep_items'] as $item)
                                                <span class="cps-subitem-tag"><i class="fa {{ $item['icon'] }}"></i> {{ $item['name'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="cps-row-actions">
                                <button type="button" class="cps-action-link" data-cps-action="add-session" data-date="{{ $group['prep_date'] ?? '' }}" data-session-date="{{ $group['prep_date'] ?? '' }}" data-session-title="Buổi {{ $group['lesson_number'] }} - Chuẩn bị bài" title="Thêm buổi học trực tuyến mới">
                                    <i class="fa fa-plus-circle"></i> <span>Thêm buổi trực tuyến</span>
                                </button>
                                <button type="button" class="cps-action-btn cps-action-danger" data-cps-action="delete-session" data-session-id="" title="Xóa buổi trực tuyến">
                                    <i class="fa fa-trash-o"></i> <span>Xóa</span>
                                </button>
                            </div>
                        </div>

                        {{-- 2. Lớp trực tuyến --}}
                        <div class="cps-curriculum-row" data-content-type="online">
                            <div class="cps-row-main">
                                <span class="cps-row-icon cps-icon-online"><i class="fa fa-video-camera" aria-hidden="true"></i></span>
                                <div class="cps-row-info">
                                    <div class="cps-row-label">
                                        @if(!empty($group['online_session']))
                                            Lớp trực tuyến - #{{ $group['online_session']['id'] }} - {{ $group['online_session']['date_label'] }} {{ $group['online_session']['time_label'] }}
                                        @else
                                            Lớp trực tuyến
                                            @if(!empty($group['online_date_label']))
                                                : <strong class="cps-computed-date">{{ $group['online_date_label'] }}</strong>
                                            @endif
                                        @endif
                                    </div>
                                    @if(!empty($group['online_session']))
                                        <div class="cps-row-subitems">
                                            @if(!empty($group['online_session']['meeting_platform']))
                                                <span class="cps-subitem-tag"><i class="fa fa-desktop"></i> {{ strtoupper($group['online_session']['meeting_platform']) }}</span>
                                            @endif
                                            @if(!empty($group['online_session']['status_note']))
                                                <span class="cps-subitem-tag"><i class="fa fa-clock-o"></i> {{ $group['online_session']['status_note'] }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="cps-row-actions">
                                @if(!empty($group['online_session']) && $group['online_session']['can_edit'])
                                    <button type="button" class="cps-action-btn" data-cps-action="edit-session" data-session-id="{{ $group['online_session']['id'] }}" data-session-name="{{ $group['online_session']['noi_dung'] }}" data-session-date="{{ $group['online_session']['date'] }}" data-start-time="{{ $group['online_session']['start_time'] }}" data-end-time="{{ $group['online_session']['end_time'] }}" data-meeting-url="{{ $group['online_session']['meeting_url'] }}" data-meeting-platform="{{ $group['online_session']['meeting_platform'] }}" data-is-extra="{{ $group['online_session']['is_extra'] ? '1' : '0' }}" title="Sửa buổi trực tuyến"><i class="fa fa-pencil"></i> <span>Sửa</span></button>
                                @endif
                                <button type="button" class="cps-action-link" data-cps-action="add-session" data-date="{{ $group['online_date'] ?? '' }}" data-session-date="{{ $group['online_date'] ?? '' }}" data-session-title="Buổi {{ $group['lesson_number'] }} - Lớp trực tuyến" title="Thêm buổi học trực tuyến mới">
                                    <i class="fa fa-plus-circle"></i> <span>Thêm buổi trực tuyến</span>
                                </button>
                                @if(!empty($group['online_session']) && $group['online_session']['can_delete'])
                                    <button type="button" class="cps-action-btn cps-action-danger" data-cps-action="delete-session" data-session-id="{{ $group['online_session']['id'] }}" data-force-delete="{{ $group['online_session']['is_manual'] ? '1' : '0' }}" title="Xóa buổi trực tuyến"><i class="fa fa-trash-o"></i> <span>Xóa</span></button>
                                @else
                                    <button type="button" class="cps-action-btn cps-action-danger" data-cps-action="delete-session" data-session-id="" title="Xóa buổi trực tuyến"><i class="fa fa-trash-o"></i> <span>Xóa</span></button>
                                @endif
                            </div>
                        </div>

                        {{-- 3. Bài tập về nhà --}}
                        <div class="cps-curriculum-row" data-content-type="homework">
                            <div class="cps-row-main">
                                <span class="cps-row-icon cps-icon-hw"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
                                <div class="cps-row-info">
                                    <div class="cps-row-label">Bài tập về nhà
                                        @if(!empty($group['hw_date_label']))
                                            : <strong class="cps-computed-date">{{ $group['hw_date_label'] }}</strong>
                                        @endif
                                    </div>
                                    @if(!empty($group['hw_items']))
                                        <div class="cps-row-subitems">
                                            @foreach($group['hw_items'] as $item)
                                                <span class="cps-subitem-tag"><i class="fa {{ $item['icon'] }}"></i> {{ $item['name'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="cps-row-actions">
                                <button type="button" class="cps-action-link" data-cps-action="add-session" data-date="{{ $group['hw_date'] ?? '' }}" data-session-date="{{ $group['hw_date'] ?? '' }}" data-session-title="Buổi {{ $group['lesson_number'] }} - Bài tập về nhà" title="Thêm buổi học trực tuyến mới">
                                    <i class="fa fa-plus-circle"></i> <span>Thêm buổi trực tuyến</span>
                                </button>
                                <button type="button" class="cps-action-btn cps-action-danger" data-cps-action="delete-session" data-session-id="" title="Xóa buổi trực tuyến">
                                    <i class="fa fa-trash-o"></i> <span>Xóa</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </details>
        @empty
            <p class="cps-empty-content">Chưa có bài học trong chương trình của lớp.</p>
        @endforelse

        {{-- Các buổi trực tuyến còn dư đẩy dồn xuống dưới cùng --}}
        @if(!empty($programSchedule['extra_sessions']))
            <details class="class-program-schedule-group cps-extra-group" open>
                <summary class="class-section-toggle">
                    <span class="cps-session-heading"><span class="cps-session-index"><i class="fa fa-calendar-plus-o" aria-hidden="true"></i></span><span><strong>Buổi học trực tuyến chưa có nội dung</strong><small>{{ count($programSchedule['extra_sessions']) }} buổi trực tuyến không nằm trong số bài học</small></span></span>
                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="class-program-schedule-body cps-extra-grid">
                    @foreach($programSchedule['extra_sessions'] as $onlineSession)
                        <div class="class-program-online">
                            <span class="cps-online-icon"><i class="fa fa-video-camera" aria-hidden="true"></i></span>
                            <span class="cps-online-copy">
                                <strong>Lớp trực tuyến - #{{ $onlineSession['id'] }} - {{ $onlineSession['date_label'] }} {{ $onlineSession['time_label'] }}</strong>
                            </span>
                            @if($onlineSession['status_note'])
                                <span class="cps-online-status"><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $onlineSession['status_note'] }}</span>
                            @endif
                            <span class="cps-online-actions">
                                @if($onlineSession['can_edit'])
                                    <button type="button" class="cps-action-btn" data-cps-action="edit-session" data-session-id="{{ $onlineSession['id'] }}" data-session-name="{{ $onlineSession['noi_dung'] }}" data-session-date="{{ $onlineSession['date'] }}" data-start-time="{{ $onlineSession['start_time'] }}" data-end-time="{{ $onlineSession['end_time'] }}" data-meeting-url="{{ $onlineSession['meeting_url'] }}" data-meeting-platform="{{ $onlineSession['meeting_platform'] }}" data-is-extra="{{ $onlineSession['is_extra'] ? '1' : '0' }}" title="Sửa lịch">
                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                    </button>
                                @endif
                                @if($onlineSession['can_delete'])
                                    <button type="button" class="cps-action-btn cps-action-danger" data-cps-action="delete-session" data-session-id="{{ $onlineSession['id'] }}" data-force-delete="{{ $onlineSession['is_manual'] ? '1' : '0' }}" title="Xóa buổi trực tuyến">
                                        <i class="fa fa-trash-o" aria-hidden="true"></i> <span>Xóa</span>
                                    </button>
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </details>
        @endif
        </div>
    </div>
</details>
