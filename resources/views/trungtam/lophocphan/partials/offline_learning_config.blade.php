<div id="cfg-truc-tiep" class="class-mode-panel offline" style="display:none">
    <div class="class-mode-panel-header">
        <span class="class-mode-panel-title"><i class="fa fa-building"></i> Cấu hình học Trực tiếp (Offline)</span>
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Lịch tạo buổi học</div>
        @include('trungtam.lophocphan.partials.schedule_generation_settings', [
            'prefix' => 'of',
            'config' => $cfgOffline,
            'additionalSlots' => $offlineAdditionalScheduleSlots ?? [],
        ])
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Địa điểm học</div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Cơ sở đào tạo</label>
                    <x-center.searchable-select
                        id="of_co_so_id_select"
                        name="of_co_so_id"
                        placeholder="-- Chọn cơ sở --"
                        :selected="old('of_co_so_id', $cfgOffline['co_so_id'] ?? '')"
                        :options="collect($trainingFacilities)->map(fn($facility) => ['value' => $facility['id'], 'label' => $facility['ten']])->values()"
                    />
                    <input type="hidden" name="of_co_so" value="{{ old('of_co_so', $cfgOffline['co_so'] ?? '') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Phòng học offline</label>
                    <input type="text" name="of_phong_hoc" class="form-control"
                           placeholder="VD: P.301, Tòa A"
                           value="{{ old('of_phong_hoc', $cfgOffline['phong_hoc'] ?? '') }}">
                </div>
            </div>
        </div>
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Quy chế điểm danh trực tiếp tại lớp</div>
        <div class="class-mode-radio-pills">
            @foreach($attendanceRules as $ruleKey => $ruleLabel)
                <label class="class-mode-radio-pill">
                    <input type="radio" name="of_quy_che_diem_danh" value="{{ $ruleKey }}"
                           {{ old('of_quy_che_diem_danh', $cfgOffline['quy_che_diem_danh'] ?? 'strict') === $ruleKey ? 'checked' : '' }}>
                    <span style="line-height:1.2;display:inline-block">{{ $ruleLabel }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div data-detailed-schedule-layout
         data-schedule-prefix="of"
         data-schedule-mode-label="trực tiếp"
         data-recurring-layout="{{ $recurringScheduleLayout }}"
         data-detailed-layout="{{ $detailedScheduleLayout }}"
         data-cycle-layout="{{ $cycleScheduleLayout }}"
         data-weekday-labels='@json($weekdayLabels)'>
        <div class="class-schedule-toast-region" data-schedule-toast-region
             role="status" aria-live="polite" aria-atomic="true"></div>
        <input type="hidden" name="of_schedule_layout" value="{{ $offlineScheduleLayout }}" data-schedule-layout-input>

    <div class="class-mode-section class-schedule-legacy-source" data-schedule-weekly="of" data-recurring-schedule-panel hidden>
        <div class="class-mode-section-title">
            Lịch học trực tiếp trong tuần
            @error('of_lich_thu')
                <span class="class-setup-field-error" data-class-setup-error-field="of_lich_thu" style="display:inline;margin-left:8px">{{ $message }}</span>
            @enderror
            @if($errors->has('of_lich_thu_gio.*'))
                <span class="class-setup-field-error" data-class-setup-error-field="of_lich_thu_gio" style="display:inline;margin-left:8px">{{ $errors->first('of_lich_thu_gio.*') }}</span>
            @endif
            <button type="button" class="class-schedule-copy-link" data-copy-schedule-time>
                <i class="fa fa-copy" aria-hidden="true"></i> Áp giờ ngày đầu cho các ngày đã tick
            </button>
        </div>
        <div class="class-weekly-schedule-grid">
            @foreach($weekdayLabels as $val => $label)
            @php
                $ofChecked = in_array(
                    $val,
                    $errors->any() ? old('of_lich_thu', []) : ($cfgOffline['lich_thu'] ?? []),
                    true
                );
                $ofExtraForDay = collect(old('of_extra_slots', $offlineAdditionalScheduleSlots ?? []))
                    ->filter(fn ($slot) => ($slot['thu'] ?? null) === $val)
                    ->values();
            @endphp
            <div class="class-weekly-schedule-row">
                <label class="class-weekly-schedule-day">
                    <input type="checkbox" name="of_lich_thu[]" value="{{ $val }}"
                           id="chk_of_{{ $val }}"
                           onchange="toggleOfflineThuGio('{{ $val }}', this.checked)"
                           {{ $ofChecked ? 'checked' : '' }}>
                    <span>{{ $label }}</span>
                </label>
                <div
                    id="gio_of_{{ $val }}"
                    class="class-weekly-schedule-times"
                    style="display:{{ $ofChecked ? 'flex' : 'none' }}"
                >
                    <div class="class-weekly-schedule-slot">
                        <x-center.form-time
                            :id="'of_schedule_start_'.$val"
                            :name="'of_lich_thu_gio['.$val.'][bat_dau]'"
                            :value="old('of_lich_thu_gio.'.$val.'.bat_dau', $offlineScheduleTimeMap[$val]['bat_dau'] ?? '08:00')"
                            :label="'Giờ bắt đầu '.$label"
                            class="class-weekly-schedule-time-input"
                        />
                        <span class="class-weekly-schedule-arrow">→</span>
                        <x-center.form-time
                            :id="'of_schedule_end_'.$val"
                            :name="'of_lich_thu_gio['.$val.'][ket_thuc]'"
                            :value="old('of_lich_thu_gio.'.$val.'.ket_thuc', $offlineScheduleTimeMap[$val]['ket_thuc'] ?? '10:00')"
                            :label="'Giờ kết thúc '.$label"
                            class="class-weekly-schedule-time-input"
                        />
                        <button type="button" class="class-weekly-schedule-add-btn" data-add-extra-slot
                                title="Thêm ca khác giờ cho {{ $label }}">
                            <i class="fa fa-plus" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div data-extra-schedule-slots
                         data-prefix="of"
                         data-weekday="{{ $val }}"
                         data-slots='@json($ofExtraForDay)'></div>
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
            @if($errors->has('of_detailed_sessions'))
                <span class="class-setup-field-error">{{ $errors->first('of_detailed_sessions') }}</span>
            @endif
            @if($errors->has('of_detailed_sessions.*'))
                <span class="class-setup-field-error">{{ $errors->first('of_detailed_sessions.*') }}</span>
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
                 data-sessions='@json($offlineDetailedScheduleRows)'></div>
            <div hidden data-detailed-schedule-hidden-inputs></div>
            <div hidden data-detailed-time-prototype>
                <x-center.form-time
                    id="of_detailed_time_prototype"
                    value="08:00"
                    label="Chọn giờ học"
                />
            </div>
        </div>

        <div class="modal fade" id="offlineDetailedSchedulePreviewModal" tabindex="-1" role="dialog" aria-hidden="true"
             aria-labelledby="offlineDetailedSchedulePreviewTitle" data-detailed-preview-modal>
            <div class="modal-dialog class-detailed-preview-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                        <h4 class="modal-title" id="offlineDetailedSchedulePreviewTitle">
                            <i class="fa fa-calendar-check-o" aria-hidden="true"></i> Các buổi trực tiếp dự kiến tạo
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

    <div class="class-mode-section">
        <div class="class-mode-section-title">Thời gian vào lớp &amp; hoàn thành</div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Học viên vào trước</label>
                    <div class="input-group">
                        <input type="number" name="of_sv_vao_truoc" class="form-control" min="0"
                               value="{{ old('of_sv_vao_truoc', $cfgOffline['sv_vao_truoc'] ?? 10) }}">
                        <span class="input-group-addon">phút</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">HV hoàn thành khi học</label>
                    <div class="input-group">
                        <input type="number" name="of_sv_hoan_thanh" class="form-control" min="0"
                               value="{{ old('of_sv_hoan_thanh', $cfgOffline['sv_hoan_thanh'] ?? 30) }}">
                        <span class="input-group-addon">phút</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Giáo viên vào trước</label>
                    <div class="input-group">
                        <input type="number" name="of_gv_vao_truoc" class="form-control" min="0"
                               value="{{ old('of_gv_vao_truoc', $cfgOffline['gv_vao_truoc'] ?? 15) }}">
                        <span class="input-group-addon">phút</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">GV hoàn thành khi dạy</label>
                    <div class="input-group">
                        <input type="number" name="of_gv_hoan_thanh" class="form-control" min="0"
                               value="{{ old('of_gv_hoan_thanh', $cfgOffline['gv_hoan_thanh'] ?? 30) }}">
                        <span class="input-group-addon">phút</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
