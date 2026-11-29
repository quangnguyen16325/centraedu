<div id="cfg-truc-tuyen" class="class-mode-panel online" style="display:none">
    <div class="class-mode-panel-header">
        <span class="class-mode-panel-title"><i class="fa fa-video-camera"></i> Cấu hình học Trực tuyến</span>
    </div>

    <div class="class-mode-settings-grid">
        <div class="class-mode-section">
            <div class="class-mode-section-title">Nền tảng phòng học trực tuyến</div>
            <div class="class-mode-radio-pills">
                <label class="class-mode-radio-pill">
                    <input type="radio" name="room_type" value="{{ $zoomRoomType }}" {{ $selectedRoomType === $zoomRoomType ? 'checked' : '' }}>
                    <i class="fa fa-video-camera" aria-hidden="true"></i>
                    <span>Zoom (Tự động)</span>
                </label>
                <label class="class-mode-radio-pill">
                    <input type="radio" name="room_type" value="{{ $bbbRoomType }}" {{ $selectedRoomType === $bbbRoomType ? 'checked' : '' }}>
                    <i class="fa fa-building" aria-hidden="true"></i>
                    <span>BigBlueButton</span>
                </label>
            </div>
            <div class="class-mode-recording-option">
                <input type="hidden" name="tt_gv_dung_ghi_hinh" value="0">
                <label class="class-mode-recording-toggle">
                    <input type="checkbox" name="tt_gv_dung_ghi_hinh" value="1" {{ $onlineTeacherCanStopRecording ? 'checked' : '' }}>
                    <span>Cho phép giáo viên tạm dừng / dừng ghi hình</span>
                </label>
                <p class="class-mode-recording-hint">
                    <i class="fa fa-circle" aria-hidden="true"></i>
                    Mặc định tắt: buổi học BigBlueButton tự ghi hình từ đầu đến cuối, giáo viên không dừng được. Học viên luôn được thông báo buổi học đang ghi hình.
                </p>
            </div>
            <div class="class-mode-recording-option" id="zoomClassPublicSettings" @if($selectedRoomType !== $zoomRoomType) hidden @endif>
                <input type="hidden" name="tt_zoom_public" value="0">
                <label class="class-mode-recording-toggle">
                    <input id="zoomClassPublicEnabled" type="checkbox" name="tt_zoom_public" value="1" {{ $onlineZoomPublic ? 'checked' : '' }}>
                    <span>Cho phép khách vào Zoom bằng link</span>
                </label>
                <p class="class-mode-recording-hint">
                    <i class="fa fa-circle" aria-hidden="true"></i>
                    <span>Khách mở link và vào phòng mà không qua biểu mẫu đăng ký Zoom. Có thể sao chép link từ chi tiết lớp trước giờ học.</span>
                </p>
            </div>
            <div class="class-mode-recording-option" id="bbbClassPublicSettings" @if($selectedRoomType !== $bbbRoomType) hidden @endif>
                <input type="hidden" name="tt_bbb_public" value="0">
                <label class="class-mode-recording-toggle">
                    <input id="bbbClassPublicEnabled" type="checkbox" name="tt_bbb_public" value="1" {{ $onlineBbbPublic ? 'checked' : '' }}>
                    <span>Cho phép khách tham gia bằng link</span>
                </label>
                <p class="class-mode-recording-hint">
                    <i class="fa fa-circle" aria-hidden="true"></i>
                    <span>Áp dụng cho mọi buổi BBB của lớp. Khách chỉ cần nhập tên và được vào sớm như học viên.</span>
                </p>
                <div class="class-mode-guest-policy" id="bbbClassGuestPolicy" @if(!$onlineBbbPublic) hidden @endif>
                    <div class="form-group">
                        <label class="class-mode-panel-label" for="tt_bbb_guest_limit">Số khách tối đa mỗi buổi</label>
                        <input type="number" class="form-control" id="tt_bbb_guest_limit" name="tt_bbb_guest_limit"
                            min="1" max="{{ $onlineBbbGuestLimitMax }}" step="1" value="{{ $onlineBbbGuestLimit }}"
                            @disabled(!$onlineBbbPublic || $selectedRoomType !== $bbbRoomType) required>
                        <p class="class-mode-recording-hint">Tính riêng với sĩ số học viên. Mỗi khách giữ một chỗ đến hết buổi.</p>
                        @error('tt_bbb_guest_limit')
                            <span class="class-setup-field-error" data-class-setup-error-field="tt_bbb_guest_limit">{{ $message }}</span>
                        @enderror
                    </div>
                    <x-center.form-select id="tt_bbb_guest_policy" name="tt_bbb_guest_policy" label="Cách khách vào phòng" :show-placeholder="false"
                        :options="[['value' => 'ALWAYS_ACCEPT', 'label' => 'Vào ngay, không cần duyệt'], ['value' => 'ASK_MODERATOR', 'label' => 'Chờ giảng viên duyệt']]"
                        :selected="$onlineBbbGuestPolicy" />
                    <p class="class-mode-recording-hint">Cách duyệt mới áp dụng từ lần mở phòng tiếp theo.</p>
                </div>
            </div>
        </div>

        <div class="class-mode-section">
            <div class="class-mode-section-title">Thời gian vào lớp &amp; hoàn thành</div>
            <div class="class-mode-time-grid">
                <div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="class-mode-panel-label">Học viên vào trước</label>
                        <div class="input-group">
                            <input type="number" name="tt_sv_vao_truoc" class="form-control" min="0" value="{{ $onlineStudentJoinMinutes }}">
                            <span class="input-group-addon">phút</span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="class-mode-panel-label">HV học tối thiểu</label>
                        <div class="input-group">
                            <input type="number" name="tt_sv_hoan_thanh" class="form-control" min="0" value="{{ $onlineStudentCompletionMinutes }}">
                            <span class="input-group-addon">phút</span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="class-mode-panel-label">Giáo viên vào trước</label>
                        <div class="input-group">
                            <input type="number" name="tt_gv_vao_truoc" class="form-control" min="0" value="{{ $onlineTeacherJoinMinutes }}">
                            <span class="input-group-addon">phút</span>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="class-mode-panel-label">GV dạy tối thiểu</label>
                        <div class="input-group">
                            <input type="number" name="tt_gv_hoan_thanh" class="form-control" min="0" value="{{ $onlineTeacherCompletionMinutes }}">
                            <span class="input-group-addon">phút</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Lịch tạo buổi học</div>
        @include('trungtam.lophocphan.partials.schedule_generation_settings', [
            'prefix' => 'tt',
            'config' => $cfgTrucTuyen,
            'additionalSlots' => $onlineAdditionalScheduleSlots ?? [],
        ])
    </div>

    <div data-detailed-schedule-layout
         data-schedule-prefix="tt"
         data-schedule-mode-label="trực tuyến"
         data-recurring-layout="{{ $recurringScheduleLayout }}"
         data-detailed-layout="{{ $detailedScheduleLayout }}"
         data-cycle-layout="{{ $cycleScheduleLayout }}"
         data-weekday-labels='@json($weekdayLabels)'>
        <div class="class-schedule-toast-region" data-schedule-toast-region
             role="status" aria-live="polite" aria-atomic="true"></div>
        <input type="hidden" name="tt_schedule_layout" value="{{ $onlineScheduleLayout }}" data-schedule-layout-input>

    <div class="class-mode-section class-schedule-legacy-source" data-schedule-weekly="tt" data-recurring-schedule-panel hidden>
        <div class="class-mode-section-title">
            Lịch học trong tuần
            @error('tt_lich_thu')
                <span class="class-setup-field-error" data-class-setup-error-field="tt_lich_thu" style="display:inline;margin-left:8px">{{ $message }}</span>
            @enderror
            @if($errors->has('tt_lich_thu_gio.*'))
                <span class="class-setup-field-error" data-class-setup-error-field="tt_lich_thu_gio" style="display:inline;margin-left:8px">{{ $errors->first('tt_lich_thu_gio.*') }}</span>
            @endif
            <button type="button" class="class-schedule-copy-link" data-copy-schedule-time>
                <i class="fa fa-copy" aria-hidden="true"></i> Áp giờ ngày đầu cho các ngày đã tick
            </button>
        </div>
        <div class="class-weekly-schedule-grid">
            @foreach($weekdayLabels as $val => $label)
            <div class="class-weekly-schedule-row">
                <label class="class-weekly-schedule-day">
                    <input type="checkbox" name="tt_lich_thu[]" value="{{ $val }}"
                           id="chk_tt_{{ $val }}"
                           onchange="toggleThuGio('{{ $val }}', this.checked)"
                           {{ isset($onlineSelectedScheduleDays[$val]) ? 'checked' : '' }}>
                    <span>{{ $label }}</span>
                </label>
                <div id="gio_tt_{{ $val }}" class="class-weekly-schedule-times" style="display:{{ isset($onlineSelectedScheduleDays[$val]) ? 'flex' : 'none' }}">
                    <div class="class-weekly-schedule-slot">
                        <x-center.form-time
                            :id="'tt_schedule_start_'.$val"
                            :name="'tt_lich_thu_gio['.$val.'][bat_dau]'"
                            :value="old('tt_lich_thu_gio.'.$val.'.bat_dau', $onlineScheduleTimeMap[$val]['bat_dau'] ?? '08:00')"
                            :label="'Giờ bắt đầu '.$label"
                            class="class-weekly-schedule-time-input"
                        />
                        <span class="class-weekly-schedule-arrow">→</span>
                        <x-center.form-time
                            :id="'tt_schedule_end_'.$val"
                            :name="'tt_lich_thu_gio['.$val.'][ket_thuc]'"
                            :value="old('tt_lich_thu_gio.'.$val.'.ket_thuc', $onlineScheduleTimeMap[$val]['ket_thuc'] ?? '10:00')"
                            :label="'Giờ kết thúc '.$label"
                            class="class-weekly-schedule-time-input"
                        />
                        <button type="button" class="class-weekly-schedule-add-btn" data-add-extra-slot
                                title="Thêm ca khác giờ cho {{ $label }}">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div data-extra-schedule-slots
                         data-prefix="tt"
                         data-weekday="{{ $val }}"
                         data-slots='@json($onlineAdditionalScheduleSlotsByDay[$val] ?? [])'></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

        <div class="class-mode-section" data-detailed-schedule-panel>
            <div class="class-detailed-schedule-heading">
                <div>
                    <div class="class-mode-section-title">Lịch chu kỳ đầu tiên</div>
                    <p data-cycle-range-description>Chọn ngày và khung giờ làm mẫu cho chu kỳ lặp. Lịch thực tế chỉ được tạo trong thời gian tổ chức lớp.</p>
                </div>
                <div class="class-detailed-schedule-actions">
                    <button type="button" class="btn btn-default" data-preview-detailed-schedule>
                        <i class="fa fa-eye" aria-hidden="true"></i> Xem trước các buổi sẽ tạo
                    </button>
                </div>
            </div>
            @if($errors->has('tt_detailed_sessions'))
                <span class="class-setup-field-error">{{ $errors->first('tt_detailed_sessions') }}</span>
            @endif
            @if($errors->has('tt_detailed_sessions.*'))
                <span class="class-setup-field-error">{{ $errors->first('tt_detailed_sessions.*') }}</span>
            @endif
            <div class="class-detailed-schedule-empty" data-detailed-schedule-empty>
                <i class="fa fa-hand-pointer-o" aria-hidden="true"></i>
                <div>
                    <strong>Chọn ngày học trong chu kỳ đầu tiên</strong>
                    <span>Nhấn vào ngày học, thiết lập khung giờ và dùng nút sao chép khi nhiều ngày có cùng lịch.</span>
                </div>
            </div>
            <div class="class-detailed-weeks-toolbar" data-detailed-week-navigation hidden>
                <button type="button" class="class-detailed-page-button" data-detailed-week-previous>
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    <span>4 tuần trước</span>
                </button>
                <div class="class-detailed-page-summary">
                    <strong data-detailed-week-page-label></strong>
                    <span data-detailed-week-page-summary></span>
                </div>
                <button type="button" class="class-detailed-page-button" data-detailed-week-next>
                    <span>4 tuần tiếp</span>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <div data-detailed-schedule-weeks
                 data-sessions='@json($onlineDetailedScheduleRows)'></div>
            <div hidden data-detailed-schedule-hidden-inputs></div>
            <div hidden data-detailed-time-prototype>
                <x-center.form-time
                    id="tt_detailed_time_prototype"
                    value="08:00"
                    label="Chọn giờ học"
                />
            </div>
        </div>

        <div class="modal fade" id="onlineDetailedSchedulePreviewModal" tabindex="-1" role="dialog" aria-hidden="true"
             aria-labelledby="onlineDetailedSchedulePreviewTitle" data-detailed-preview-modal>
            <div class="modal-dialog class-detailed-preview-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                        <h4 class="modal-title" id="onlineDetailedSchedulePreviewTitle">
                            <i class="fa fa-calendar-check-o" aria-hidden="true"></i> Các buổi trực tuyến dự kiến tạo
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="class-detailed-preview-summary" data-detailed-preview-summary></div>
                        <div class="class-detailed-preview-list" data-detailed-preview-list></div>
                        <div class="class-detailed-preview-empty" data-detailed-preview-empty>
                            Chưa có buổi học nào được thiết lập.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

<script>
(() => {
    const zoomPanel = document.getElementById('zoomClassPublicSettings');
    const bbbPanel = document.getElementById('bbbClassPublicSettings');
    const enabled = document.getElementById('bbbClassPublicEnabled');
    const policy = document.getElementById('bbbClassGuestPolicy');
    const limit = document.getElementById('tt_bbb_guest_limit');
    const online = document.getElementById('chk_truc_tuyen');
    const update = () => {
        const roomType = document.querySelector('input[name="room_type"]:checked')?.value;
        zoomPanel.hidden = roomType !== @json($zoomRoomType);
        bbbPanel.hidden = roomType !== @json($bbbRoomType);
        policy.hidden = !enabled.checked;
        limit.disabled = bbbPanel.hidden || policy.hidden || !online.checked;
    };
    document.querySelectorAll('input[name="room_type"]').forEach(input => input.addEventListener('change', update));
    enabled.addEventListener('change', update);
    online.addEventListener('change', update);
    update();
})();
</script>
