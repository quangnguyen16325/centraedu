<div id="cfg-video" class="class-mode-panel video" style="display:none">
    <div class="class-mode-panel-header">
        <span class="class-mode-panel-title"><i class="fa fa-film"></i> Cấu hình học Video</span>
    </div>

    <div id="completion-condition-options" class="class-mode-section">
        <div class="class-mode-section-title">Điều kiện hoàn thành khóa học</div>
        <div class="row class-mode-radio-row">
            <div class="col-md-6">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Tiến trình học</label>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;margin:0;font-size:13px;color:#334155">
                            <input type="radio" name="vd_learning_flow" value="sequential" style="margin-top:2px" {{ old('vd_learning_flow', ($cfgVideo['completion_rules_enabled'] ?? false) ? ($cfgVideo['learning_flow'] ?? 'sequential') : 'free_flow') === 'sequential' ? 'checked' : '' }}>
                            <span><strong>Tuần tự (Sequential)</strong><br><small style="color:#64748b">Học xong bài trước mới mở bài sau.</small></span>
                        </label>
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;margin:0;font-size:13px;color:#334155">
                            <input type="radio" name="vd_learning_flow" value="free_flow" style="margin-top:2px" {{ old('vd_learning_flow', ($cfgVideo['completion_rules_enabled'] ?? false) ? ($cfgVideo['learning_flow'] ?? 'free_flow') : 'free_flow') === 'free_flow' ? 'checked' : '' }}>
                            <span><strong>Tự do (Free-flow)</strong><br><small style="color:#64748b">Học viên có thể mở bất kỳ bài nào.</small></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Ràng buộc Video</label>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;margin:0;font-size:13px;color:#334155">
                            <input type="radio" name="vd_video_completion_mode" value="strict" style="margin-top:2px" {{ old('vd_video_completion_mode', $cfgVideo['video_completion_mode'] ?? 'strict') === 'strict' ? 'checked' : '' }}>
                            <span><strong>Bắt buộc xem 100% (Strict Mode)</strong><br><small style="color:#64748b">Không cho phép tua nhanh video.</small></span>
                        </label>
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;margin:0;font-size:13px;color:#334155">
                            <input type="radio" name="vd_video_completion_mode" value="flexible" style="margin-top:2px" {{ old('vd_video_completion_mode', $cfgVideo['video_completion_mode'] ?? 'strict') === 'flexible' ? 'checked' : '' }}>
                            <span><strong>Không bắt buộc (Flexible)</strong><br><small style="color:#64748b">Được tua tự do hoặc đánh dấu hoàn thành thủ công.</small></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Thời gian &amp; điều kiện mở bài</div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Thời gian học</label>
                    <div class="class-mode-inner-box" style="display:flex;flex-direction:column;gap:6px">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0;font-size:13px">
                            <input type="radio" name="vd_thoi_gian_hoc" value="theo_lich"
                                   {{ old('vd_thoi_gian_hoc', $cfgVideo['thoi_gian_hoc'] ?? 'theo_lich') === 'theo_lich' ? 'checked' : '' }}>
                            <span>Theo lịch (T2 → CN)</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0;font-size:13px">
                            <input type="radio" name="vd_thoi_gian_hoc" value="tuy_thich"
                                   {{ old('vd_thoi_gian_hoc', $cfgVideo['thoi_gian_hoc'] ?? 'theo_lich') === 'tuy_thich' ? 'checked' : '' }}>
                            <span>Học thoải thích (bất kỳ lúc nào)</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">% tính hoàn thành</label>
                    <div class="input-group">
                        <input type="number" name="vd_phan_tram_hoan_thanh" class="form-control" min="1" max="100"
                               value="{{ old('vd_phan_tram_hoan_thanh', $cfgVideo['phan_tram_hoan_thanh'] ?? 80) }}">
                        <span class="input-group-addon">%</span>
                    </div>
                    <small style="color:var(--mode-color-dark);font-size:11px">Học viên hoàn thành khi đạt tỉ lệ này</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom:0">
                    <label class="class-mode-panel-label">Lịch mở bài</label>
                    <x-center.searchable-select
                        id="vd_lich_mo_select"
                        name="vd_lich_mo"
                        :selected="old('vd_lich_mo', $cfgVideo['lich_mo'] ?? 'luan_mo')"
                        :show-placeholder="false"
                        :options="collect(['luan_mo'=>'Luôn mở','theo_ngay'=>'Mở theo ngày định sẵn','hoc_xong_bai_cu'=>'Mở khi học xong bài cũ','qua_de_thi'=>'Mở khi qua đề thi'])->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()"
                    />
                </div>
            </div>
        </div>
    </div>

    <div class="class-mode-section">
        <div class="class-mode-section-title">Được học trong ngày lễ</div>
        <div class="class-mode-radio-pills">
            <label class="class-mode-radio-pill">
                <input type="radio" name="vd_hoc_ngay_le" value="1"
                       {{ (string)old('vd_hoc_ngay_le', (int)($cfgVideo['hoc_ngay_le'] ?? true)) === '1' ? 'checked' : '' }}>
                <span style="color:#16a34a;font-weight:600">✓ Có</span>
            </label>
            <label class="class-mode-radio-pill">
                <input type="radio" name="vd_hoc_ngay_le" value="0"
                       {{ (string)old('vd_hoc_ngay_le', (int)($cfgVideo['hoc_ngay_le'] ?? true)) === '0' ? 'checked' : '' }}>
                <span style="color:#dc2626;font-weight:600">✗ Không</span>
            </label>
        </div>
    </div>
</div>
