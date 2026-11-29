<div class="class-schedule-settings class-setup-controls"
     data-schedule-settings="{{ $prefix }}"
     data-automatic-mode="{{ $automaticScheduleMode }}">
    <div class="row">
        <div class="col-md-3">
            <div class="form-group class-schedule-field" style="margin-bottom:0">
                <label class="class-mode-panel-label">Cách tạo buổi học</label>
                <x-center.form-select
                    id="{{ $prefix }}_schedule_mode_select"
                    name="{{ $prefix }}_schedule_mode"
                    :show-placeholder="false"
                    :selected="old($prefix . '_schedule_mode', $config['schedule_mode'] ?? $automaticScheduleMode)"
                    :options="collect($scheduleModes)->map(fn($label, $mode) => ['value' => $mode, 'label' => $label])->values()"
                />
                @if($errors->has($prefix . '_schedule_mode'))
                    <span class="class-setup-field-error">{{ $errors->first($prefix . '_schedule_mode') }}</span>
                @endif
            </div>
        </div>
        <div class="col-md-3" data-automatic-schedule-field>
            <div class="form-group class-schedule-field" style="margin-bottom:0">
                <label class="class-mode-panel-label">Áp dụng từ</label>
                <x-center.form-date
                    id="{{ $prefix }}_effective_date"
                    name="{{ $prefix }}_effective_date"
                    :value="old($prefix . '_effective_date', $config['effective_date'] ?? $lhp->ngay_bat_dau ?? '')"
                    :min="date('Y-m-d')"
                />
                @if($errors->has($prefix . '_effective_date'))
                    <span class="class-setup-field-error">{{ $errors->first($prefix . '_effective_date') }}</span>
                @endif
            </div>
        </div>
        <div class="col-md-3" data-automatic-schedule-field>
            <div class="form-group class-schedule-field" style="margin-bottom:0">
                <label class="class-mode-panel-label">Số tuần trong chu kỳ</label>
                <x-center.form-select
                    id="{{ $prefix }}_recurrence_weeks_select"
                    name="{{ $prefix }}_recurrence_weeks"
                    :show-placeholder="false"
                    :selected="(string)old($prefix . '_recurrence_weeks', $config['recurrence_weeks'] ?? 1)"
                    :options="collect($recurrenceOptions)->map(fn($label, $weeks) => ['value' => (string)$weeks, 'label' => $label])->values()"
                />
                @if($errors->has($prefix . '_recurrence_weeks'))
                    <span class="class-setup-field-error">{{ $errors->first($prefix . '_recurrence_weeks') }}</span>
                @endif
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group class-schedule-field class-schedule-field-limit" style="margin-bottom:0">
                <label class="class-mode-panel-label">Số buổi tối đa</label>
                <input type="number" name="{{ $prefix }}_max_sessions" class="form-control" min="0" max="{{ $scheduleSessionMaximum }}" value="{{ old($prefix . '_max_sessions', $config['max_sessions'] ?? 0) }}">
                <small style="color:#64748b">Nhập 0 để không giới hạn.</small>
                @if($errors->has($prefix . '_max_sessions'))
                    <span class="class-setup-field-error">{{ $errors->first($prefix . '_max_sessions') }}</span>
                @endif
            </div>
        </div>
    </div>
    <div class="class-schedule-cycle-note" data-automatic-schedule-field>
        <i class="fa fa-info-circle" aria-hidden="true"></i>
        <span>Thiết lập lịch cho chu kỳ đầu tiên. Hệ thống sẽ lặp lại đúng chu kỳ này đến ngày kết thúc lớp.</span>
    </div>
    <div data-manual-schedule-message style="display:none;color:#64748b;font-size:13px">
        Buổi học sẽ được thêm thủ công tại trang chi tiết lớp sau khi lưu.
    </div>
</div>
