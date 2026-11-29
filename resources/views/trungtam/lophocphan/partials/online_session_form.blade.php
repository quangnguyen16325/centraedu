@php
    $defaultTeacherEmail = $defaultTeacherEmail ?? '';
    $defaultMeetingPlatform = $classroomRoomType ?? $selectedRoomType ?? $zoomRoomType;
    $defaultMeetingPlatform = in_array($defaultMeetingPlatform, [$zoomRoomType, $bbbRoomType], true)
        ? $defaultMeetingPlatform
        : $zoomRoomType;
@endphp
<div class="modal fade cps-session-modal" id="createSessionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('ad.center.lhp.sessions.store', $lhp->id) }}" data-store-action="{{ route('ad.center.lhp.sessions.store', $lhp->id) }}" data-default-meeting-platform="{{ $defaultMeetingPlatform }}" id="createSessionForm" novalidate>
                @csrf
                <input type="hidden" name="_method" id="create_session_method" value="PUT" disabled>
                <input type="hidden" name="learning_mode" value="{{ $onlineMode }}">
                <input type="hidden" name="is_bu" value="1">
                <input type="hidden" name="email_gv" value="{{ $defaultTeacherEmail }}">
                <input type="hidden" name="allow_schedule_conflicts" value="0">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" data-cps-session-close aria-label="Đóng">&times;</button>
                    <h4 class="modal-title">
                        <i class="fa fa-video-camera" aria-hidden="true"></i> <span class="js-session-form-title">Thêm buổi học trực tuyến</span>
                    </h4>
                </div>
                <div class="modal-body">
                    <div id="create_session_target_badge" class="cps-session-target" style="display:none">
                        <i class="fa fa-book" aria-hidden="true"></i>
                        <span>Thuộc buổi: <strong class="js-target-session-title"></strong></span>
                    </div>

                    <div class="form-group">
                        <label class="manual-session-label">Nền tảng phòng học trực tuyến</label>
                        <div class="class-mode-radio-pills cps-platform-options">
                            <label class="class-mode-radio-pill custom-radio-pill {{ $defaultMeetingPlatform === $zoomRoomType ? 'is-active' : '' }}">
                                <input type="radio" name="meeting_platform" value="{{ $zoomRoomType }}" {{ $defaultMeetingPlatform === $zoomRoomType ? 'checked' : '' }}>
                                <i class="fa fa-video-camera cps-platform-zoom" aria-hidden="true"></i>
                                <span>{{ $zoomLabel }}</span>
                            </label>
                            <label class="class-mode-radio-pill custom-radio-pill {{ $defaultMeetingPlatform === $bbbRoomType ? 'is-active' : '' }}">
                                <input type="radio" name="meeting_platform" value="{{ $bbbRoomType }}" {{ $defaultMeetingPlatform === $bbbRoomType ? 'checked' : '' }}>
                                <i class="fa fa-building cps-platform-bbb" aria-hidden="true"></i>
                                <span>{{ $bbbLabel }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="create_session_noi_dung" class="manual-session-label">Tên buổi học trực tuyến</label>
                        <input type="text" name="noi_dung" id="create_session_noi_dung" class="form-control" placeholder="Ví dụ: Ôn tập cuối khóa" maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="create_session_meeting_url" class="manual-session-label">Link phòng học trực tuyến <small>(Tùy chọn)</small></label>
                        <input type="url" name="meeting_url" id="create_session_meeting_url" class="form-control" placeholder="https://..." maxlength="500">
                        <small class="cps-session-help">Hệ thống sẽ tự động tạo phòng Zoom/BBB khi đến giờ học nếu để trống.</small>
                    </div>

                    <div class="form-group">
                        <label class="manual-session-label">Ngày học <span class="cps-required">*</span></label>
                        <x-center.form-date
                            id="create_session_date"
                            name="session_date"
                            :value="date('Y-m-d')"
                            :min="date('Y-m-d')"
                            required
                        />
                    </div>

                    <div class="cps-session-time-grid">
                        <div class="form-group">
                            <label for="create_session_start" class="manual-session-label">Giờ bắt đầu <span class="cps-required">*</span></label>
                            <x-center.form-time
                                id="create_session_start"
                                name="start_time"
                                value="18:00"
                                label="Giờ bắt đầu"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label for="create_session_end" class="manual-session-label">Giờ kết thúc <span class="cps-required">*</span></label>
                            <x-center.form-time
                                id="create_session_end"
                                name="end_time"
                                value="19:30"
                                label="Giờ kết thúc"
                                required
                            />
                        </div>
                    </div>

                    <p class="cps-shared-session-error" role="alert"></p>
                    <div class="teacher-conflict-feedback" style="display:none">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <span class="conflict-message"></span>
                    </div>
                    <div class="cps-session-note">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <span class="js-session-form-note">Buổi trực tuyến này sẽ tự động gắn vào buổi học, thêm vào lịch lớp và được đánh dấu Phát sinh / Bù.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <x-center.form-button type="button" variant="secondary" data-dismiss="modal" data-cps-session-close>Đóng</x-center.form-button>
                    <x-center.form-button type="submit" variant="primary">
                        <i class="fa fa-save" aria-hidden="true"></i> <span class="js-session-submit-label">Lưu</span>
                    </x-center.form-button>
                </div>
            </form>
        </div>
    </div>
</div>
