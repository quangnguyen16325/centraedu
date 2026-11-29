<div class="ctr-form-card" id="teacher-assignment" data-class-setup-step-panel="{{ $setupStepKeys[2] }}">
    <h4>
        <span class="ctr-form-card-icon"><i class="fa fa-user" aria-hidden="true"></i></span> {{ $sectionTitle ?? 'Giảng viên' }}
        <span class="class-inline-form-actions">
            <x-center.form-button type="button" data-refresh-teachers><i class="fa fa-refresh" aria-hidden="true"></i> Tải lại danh sách</x-center.form-button>
            <span data-refresh-teachers-status role="status"></span>
            <x-center.form-button type="button"
                                  variant="primary"
                                  data-toggle="modal"
                                  data-target="#quickAddGvModal">
                <i class="fa fa-user-plus" aria-hidden="true"></i> Thêm giảng viên mới
            </x-center.form-button>
        </span>
    </h4>
    <div class="row class-teacher-columns">
        <div class="col-md-6">
            <div class="class-teacher-column">
                <div class="form-group">
                    <label>Giảng viên chính</label>
                    <x-center.searchable-select
                        id="{{ $primarySelectId }}"
                        name="_gv_chinh_picker"
                        placeholder="-- Chọn GV chính --"
                        search-placeholder="Tìm theo tên, mã GV hoặc email..."
                        :options="collect($giangvien)->map(function($gv) use ($selectedPrimaryTeacherIds, $selectedSecondaryTeacherIds) {
                            $code = trim((string)($gv->ma_gv ?? ''));
                            $name = trim(($gv->chucdanh ? $gv->chucdanh . ' ' : '') . $gv->hodem . ' ' . $gv->ten);
                            $email = trim((string)($gv->email ?? ''));
                            $label = ($code !== '' ? $code . ' - ' : '') . $name . ($email !== '' ? ' (' . $email . ')' : '');
                            return [
                                'value' => $gv->id,
                                'label' => $label,
                                'title' => $label,
                                'keywords' => implode(' ', array_filter([$code, $name, $email, $gv->hodem ?? '', $gv->ten ?? ''])),
                                'attributes' => (in_array((int)$gv->id, $selectedPrimaryTeacherIds, true) || in_array((int)$gv->id, $selectedSecondaryTeacherIds, true)) ? ['disabled' => 'disabled'] : [],
                            ];
                        })->values()"
                    />
                </div>
                <div id="selected-gv-chinh-container" class="class-teacher-list-container">
                    <label class="class-teacher-list-label">Danh sách Giảng viên chính</label>
                    <div id="selected-gv-chinh-list" class="class-teacher-list">
                        @foreach($selectedPrimaryTeacherIds as $gvId)
                            @if(isset($teacherOptionsById[(int)$gvId]))
                                <div id="gv_row_{{ $gvId }}" data-id="{{ $gvId }}" class="gv-row">
                                    <input type="hidden" name="gv_chinh_select[]" value="{{ $gvId }}">
                                    <span class="gv-row-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    <div class="gv-row-body">
                                        <span class="gv-row-name">{{ $teacherOptionsById[(int)$gvId]->chucdanh }} {{ $teacherOptionsById[(int)$gvId]->hodem }} {{ $teacherOptionsById[(int)$gvId]->ten }}</span>
                                        <span class="gv-row-badge gv-row-badge-primary">GV Chính</span>
                                    </div>
                                    <button type="button" class="gv-row-remove" onclick="removeGvRow('{{ $gvId }}')" aria-label="Bỏ giảng viên này"><i class="fa fa-times" aria-hidden="true"></i></button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <p class="class-teacher-list-empty" data-teacher-list-empty="chinh" {{ count($selectedPrimaryTeacherIds) ? 'hidden' : '' }}>Chưa chọn giảng viên chính.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="class-teacher-column">
                <div class="form-group">
                    <label>Giảng viên phụ (tuỳ chọn)</label>
                    <x-center.searchable-select
                        id="{{ $secondarySelectId }}"
                        name="_gv_phu_picker"
                        placeholder="-- Chọn GV phụ --"
                        search-placeholder="Tìm theo tên, mã GV hoặc email..."
                        :options="collect($giangvien)->map(function($gv) use ($selectedPrimaryTeacherIds, $selectedSecondaryTeacherIds) {
                            $code = trim((string)($gv->ma_gv ?? ''));
                            $name = trim(($gv->chucdanh ? $gv->chucdanh . ' ' : '') . $gv->hodem . ' ' . $gv->ten);
                            $email = trim((string)($gv->email ?? ''));
                            $label = ($code !== '' ? $code . ' - ' : '') . $name . ($email !== '' ? ' (' . $email . ')' : '');
                            return [
                                'value' => $gv->id,
                                'label' => $label,
                                'title' => $label,
                                'keywords' => implode(' ', array_filter([$code, $name, $email, $gv->hodem ?? '', $gv->ten ?? ''])),
                                'attributes' => (in_array((int)$gv->id, $selectedPrimaryTeacherIds, true) || in_array((int)$gv->id, $selectedSecondaryTeacherIds, true)) ? ['disabled' => 'disabled'] : [],
                            ];
                        })->values()"
                    />
                </div>
                <div id="selected-gv-phu-container" class="class-teacher-list-container">
                    <label class="class-teacher-list-label">Danh sách Giảng viên phụ</label>
                    <div id="selected-gv-phu-list" class="class-teacher-list">
                        @foreach($selectedSecondaryTeacherIds as $gvId)
                            @if(isset($teacherOptionsById[(int)$gvId]))
                                <div id="gv_row_{{ $gvId }}" data-id="{{ $gvId }}" class="gv-row">
                                    <input type="hidden" name="gv_phu_select[]" value="{{ $gvId }}">
                                    <span class="gv-row-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    <div class="gv-row-body">
                                        <span class="gv-row-name">{{ $teacherOptionsById[(int)$gvId]->chucdanh }} {{ $teacherOptionsById[(int)$gvId]->hodem }} {{ $teacherOptionsById[(int)$gvId]->ten }}</span>
                                        <span class="gv-row-badge gv-row-badge-secondary">GV Phụ</span>
                                    </div>
                                    <button type="button" class="gv-row-remove" onclick="removeGvRow('{{ $gvId }}')" aria-label="Bỏ giảng viên này"><i class="fa fa-times" aria-hidden="true"></i></button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <p class="class-teacher-list-empty" data-teacher-list-empty="phu" {{ count($selectedSecondaryTeacherIds) ? 'hidden' : '' }}>Chưa chọn giảng viên phụ.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="teacher-availability-panel" hidden>
        <div class="teacher-availability-panel-title"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Lịch đã phân công của giảng viên đã chọn</div>
        <div class="teacher-availability-scroll" data-teacher-availability-panel></div>
    </div>
</div>
