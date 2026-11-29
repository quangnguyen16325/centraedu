    <div class="ctr-card ex-section-anchor" id="examActionBoard">
        <div class="ex-command-cta">
            <div class="ex-command-cta-inner">
                <div class="ex-command-cta-copy">
                    <span class="ex-command-cta-icon"><i class="fa fa-plus"></i></span>
                    <div>
                        <strong>{{ isset($sections) && count($sections) > 0 ? 'Thêm câu hỏi vào phần thi đã chọn' : 'Thao tác thêm câu hỏi' }}</strong>
                        <span id="examActionHint">{{ isset($sections) && count($sections) > 0 ? 'Tick phần thi ở trên để bắt đầu.' : 'Tạo câu hỏi mới hoặc lấy từ nguồn có sẵn.' }}</span>
                    </div>
                </div>
                <div class="ex-command-cta-actions">
                @if(!$isRandomPerStudent)
                <button type="button" class="ex-btn ex-btn-primary" data-requires-section-selection onclick="openAddModal()" @if(isset($sections) && count($sections) > 0) disabled @endif>
                    <i class="fa fa-plus-circle"></i> Thêm câu hỏi
                </button>
                @endif
                @if($isRandomPerStudent)
                <button type="button" class="ex-btn ex-btn-primary" onclick="toggleSettingsPanel(true)">
                    <i class="fa fa-random"></i> Cấu hình nguồn
                </button>
                @endif
                <button type="button" class="ex-btn ex-btn-soft" data-requires-section-selection onclick="toggleImportSources()" @if(isset($sections) && count($sections) > 0) disabled @endif>
                    <i class="fa fa-database"></i> {{ $isRandomPerStudent ? 'Mở nguồn nhập' : 'Nhập từ nguồn có sẵn' }}
                </button>
                </div>
            </div>
        </div>
    </div>

    <div id="import_tabs_container" class="ex-import-container ex-section-anchor">
        <div class="ctr-card">
            <div class="ex-card-head">
                <div>
                    <h4><i class="fa fa-database" style="color:#2563eb"></i> Chọn nguồn nhập câu hỏi</h4>
                    <p>
                        {{ $isRandomPerStudent
                            ? 'Đề thi ngẫu nhiên chỉ dùng nguồn theo danh mục hoặc nhóm câu. Nếu cần phối nhiều danh mục và chia số câu, hãy mở phần cấu hình phần thi ở trên.'
                            : 'Lựa chọn nguồn phù hợp để bổ sung câu hỏi cho đề thi mà không phải nhập lại thủ công toàn bộ.' }}
                    </p>
                </div>
            </div>

            <div id="targetSectionBar" class="ex-target-bar">
                <div style="flex:1">
                    <div style="font-size:12px;font-weight:800;color:#1d4ed8;text-transform:uppercase;letter-spacing:.04em">Đang nhập vào phần thi</div>
                    <div id="targetSectionText" style="margin-top:4px;font-size:14px;font-weight:800;color:#0f172a"></div>
                    <div id="targetSectionMeta" style="margin-top:4px;font-size:12px;color:#64748b"></div>
                </div>
                <div id="targetMondaiWrapper" style="display:none;min-width:260px;margin-right:16px">
                    <label style="display:block;font-size:11px;font-weight:800;color:#1d4ed8;text-transform:uppercase;margin-bottom:4px">Dạng bài (Mondai) <span class="is-required">*</span></label>
                    <select id="targetMondaiSelect" class="form-control" onchange="syncTargetMondaiInputs(this.value)" style="border:1.5px solid #93c5fd;border-radius:8px;padding:6px 12px;height:auto">
                        <option value="">-- Tự động phân bổ --</option>
                    </select>
                </div>
                @if(isset($sections) && count($sections) > 1)
                <button type="button" class="ex-btn" style="min-width:unset;padding:8px 14px" onclick="clearTargetSection()">
                    <i class="fa fa-times"></i> Bỏ chọn
                </button>
                @endif
            </div>

            @if($isRandomPerStudent)
            <div id="randomPoolStatus" role="status" style="display:none;margin-bottom:14px;padding:12px 14px;border-radius:10px;border:1px solid #fcd34d;background:#fffbeb;color:#92400e;font-size:12px;line-height:1.7;white-space:pre-line"></div>
            @endif

            <div class="ex-import-tabs">
                @if(!$isRandomPerStudent)
                <button type="button" class="imp-tab active" onclick="showImportTab('random')" id="tab-random"><i
                        class="fa fa-random"></i> Ngẫu nhiên</button>
                @endif
                <button type="button" class="imp-tab" onclick="showImportTab('category')" id="tab-category"><i class="fa fa-tag"></i>
                    Theo danh mục</button>
                @if(!$isRandomPerStudent)
                <button type="button" class="imp-tab" onclick="showImportTab('bank')" id="tab-bank"><i class="fa fa-file-text-o"></i>
                    Câu hỏi đơn</button>
                @endif
                <button type="button" class="imp-tab" onclick="showImportTab('group')" id="tab-group"><i
                        class="fa fa-object-group"></i> Câu hỏi nhóm</button>

            </div>

            <div id="imp-category" style="{{ $isRandomPerStudent ? '' : 'display:none' }}">
                @php
                    $examPctEasy   = (int)($exam->pct_easy   ?? 0);
                    $examPctMedium = (int)($exam->pct_medium ?? 0);
                    $examPctHard   = (int)($exam->pct_hard   ?? 0);
                    $hasPct        = ($examPctEasy + $examPctMedium + $examPctHard) > 0;
                @endphp

                @php
                    $catInvJs = [];
                    foreach ($categoryQuestionInventory as $catId => $inv) {
                        $catInvJs[$catId] = [
                            'total'  => (int) $inv->total,
                            'easy'   => (int) $inv->easy,
                            'medium' => (int) $inv->medium,
                            'hard'   => (int) $inv->hard,
                        ];
                    }
                    $oldCategoryMode = old('cat_mode_sel', old('mode', 'auto'));
                    if (!in_array($oldCategoryMode, ['auto', 'manual', 'detail'], true)) {
                        $oldCategoryMode = 'auto';
                    }
                    $oldCategoryId = (string) old('category_id', '');
                @endphp

                <script>
                const categoryInventory = {!! json_encode($catInvJs) !!};
                const categoryDifficultyProfile = {
                    easy: {{ (int) $examPctEasy }},
                    medium: {{ (int) $examPctMedium }},
                    hard: {{ (int) $examPctHard }},
                };
                </script>

                <div class="ex-cat-shell">
                    <div class="ex-cat-summary-grid">
                        <div class="ex-cat-summary-card is-profile">
                            <div class="ex-cat-summary-head">
                                <span class="ex-cat-summary-icon"><i class="fa fa-bar-chart"></i></span>
                                <div>
                                    <div>Cấu hình phân bổ độ khó của đề</div>
                                    <div style="margin-top:4px;font-size:11px;font-weight:600;color:#64748b">{{ $hasPct ? 'Hệ thống dùng tỷ lệ này để chia câu theo tổng bạn nhập.' : 'Chưa có tỷ lệ độ khó được lưu cho đề thi này.' }}</div>
                                </div>
                            </div>
                            @if($hasPct)
                            <div class="ex-cat-summary-items">
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#16a34a"></i> Dễ <strong>{{ $examPctEasy }}%</strong></span>
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#d97706"></i> Trung bình <strong>{{ $examPctMedium }}%</strong></span>
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#e11d48"></i> Khó <strong>{{ $examPctHard }}%</strong></span>
                            </div>
                            @endif
                            @if(!$hasPct)
                                <div style="margin-top:10px;font-size:11px;color:#b91c1c;font-weight:700"><i class="fa fa-exclamation-triangle"></i> Chưa cấu hình phân bổ. Bạn có thể nhập số câu từng mức độ khó bên dưới hoặc thiết lập tỷ lệ trong Cài đặt.</div>
                            @endif
                        </div>

                        <div id="cat_inventory_bar" class="ex-cat-summary-card is-inventory" style="display:none">
                            <div class="ex-cat-summary-head">
                                <span class="ex-cat-summary-icon"><i class="fa fa-database"></i></span>
                                <div>
                                    <div>Tồn kho ngân hàng theo danh mục</div>
                                    <div style="margin-top:4px;font-size:11px;font-weight:600;color:#64748b">Chỉ thống kê các câu trắc nghiệm có thể import vào đề này.</div>
                                </div>
                            </div>
                            <div class="ex-cat-summary-items">
                                <span class="ex-cat-pill">Tổng <strong id="inv_total">0</strong> câu</span>
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#16a34a"></i> Dễ <strong id="inv_easy">0</strong></span>
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#d97706"></i> Trung bình <strong id="inv_medium">0</strong></span>
                                <span class="ex-cat-pill"><i class="fa fa-circle" style="color:#e11d48"></i> Khó <strong id="inv_hard">0</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="ex-cat-mode-switch">
                        <label class="ex-cat-mode-chip {{ $oldCategoryMode === 'auto' ? 'is-active' : '' }}">
                            <input type="radio" name="cat_mode_sel" value="auto" {{ $oldCategoryMode === 'auto' ? 'checked' : '' }} onchange="setCatMode('auto')">
                            <i class="fa fa-magic"></i> Tự động
                        </label>
                        <label class="ex-cat-mode-chip {{ $oldCategoryMode === 'manual' ? 'is-active' : '' }}">
                            <input type="radio" name="cat_mode_sel" value="manual" {{ $oldCategoryMode === 'manual' ? 'checked' : '' }} onchange="setCatMode('manual')">
                            <i class="fa fa-sliders"></i> Theo tổng câu + phân bổ
                        </label>
                        <label class="ex-cat-mode-chip {{ $oldCategoryMode === 'detail' ? 'is-active' : '' }}">
                            <input type="radio" name="cat_mode_sel" value="detail" {{ $oldCategoryMode === 'detail' ? 'checked' : '' }} onchange="setCatMode('detail')">
                            <i class="fa fa-list-ul"></i> Chọn câu hỏi chi tiết
                        </label>
                    </div>

                    <form id="catAutoForm" action="/admincp/center/thi/{{ $exam->id }}/import-by-category" method="POST" class="ex-cat-form js-requires-target-section" data-require-target-section-label="import theo danh mục" style="{{ $oldCategoryMode === 'auto' ? '' : 'display:none' }}">
                        @csrf
                        <input type="hidden" name="mode" value="auto">
                        <input type="hidden" name="cat_mode_sel" value="auto">
                        <input type="hidden" name="target_section_code" class="js-target-section-input">
                        <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">
                        <div class="ex-cat-auto-grid">
                            <div class="ex-cat-field">
                                <label>Danh mục <span class="is-required">*</span></label>
                                <select name="category_id" id="catAutoSelect" class="form-control" required onchange="updateCatInventory(this.value)">
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($questionBankCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ $oldCategoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->ten }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Chọn nhóm câu hỏi nguồn trước khi để hệ thống tự rút ngẫu nhiên.</div>
                            </div>
                            <div class="ex-cat-field">
                                <label>Tổng số câu</label>
                                <input type="number" name="count" id="catAutoTotalInput" class="form-control" value="{{ old('count', 0) }}" min="0" max="200">
                                <div id="catAutoTotalMeta" class="field-meta" style="color:#2563eb">Hệ thống sẽ tự chia theo tỷ lệ độ khó của đề.</div>
                            </div>
                            <div class="ex-cat-submit">
                                <button type="submit" class="ex-btn ex-btn-primary"><i class="fa fa-magic"></i> Lấy tự động</button>
                            </div>
                        </div>
                    </form>

                    <form id="catManualForm" action="/admincp/center/thi/{{ $exam->id }}/import-by-category" method="POST" class="ex-cat-form js-requires-target-section" data-require-target-section-label="import theo danh mục" style="{{ $oldCategoryMode === 'manual' ? '' : 'display:none' }}">
                        @csrf
                        <input type="hidden" name="mode" value="manual">
                        <input type="hidden" name="cat_mode_sel" value="manual">
                        <input type="hidden" name="target_section_code" class="js-target-section-input">
                        <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">

                        <div class="ex-cat-manual-grid">
                            <div class="ex-cat-field">
                                <label>1. Danh mục <span class="is-required">*</span></label>
                                <select name="category_id" id="catManualSelect" class="form-control" required onchange="updateCatInventory(this.value)">
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($questionBankCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ $oldCategoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->ten }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Danh mục này quyết định tồn kho hiện có theo từng mức độ khó.</div>
                            </div>

                            <div class="ex-cat-field">
                                <label>2. Tổng số câu muốn lấy</label>
                                <input type="number" name="manual_total_count" id="catManualTotalInput" class="form-control" value="{{ old('manual_total_count', 0) }}" min="0" max="200" placeholder="Nhập tổng số câu">
                                <div id="catTotalMeta" class="field-meta" style="color:#2563eb">0/0 câu trắc nghiệm đang có</div>
                            </div>

                            <div class="ex-cat-field">
                                <label><i class="fa fa-circle" style="color:#16a34a"></i> 3. Câu dễ</label>
                                <input type="number" name="count_easy" id="catEasyInput" class="form-control" value="{{ old('count_easy', 0) }}" min="0" max="200" placeholder="0 / ?">
                                <div id="catEasyMeta" class="field-meta" style="color:#16a34a">0/0 câu dễ đang có</div>
                            </div>

                            <div class="ex-cat-field">
                                <label><i class="fa fa-circle" style="color:#d97706"></i> 4. Câu trung bình</label>
                                <input type="number" name="count_medium" id="catMediumInput" class="form-control" value="{{ old('count_medium', 0) }}" min="0" max="200" placeholder="0 / ?">
                                <div id="catMediumMeta" class="field-meta" style="color:#d97706">0/0 câu trung bình đang có</div>
                            </div>

                            <div class="ex-cat-field">
                                <label><i class="fa fa-circle" style="color:#e11d48"></i> 5. Câu khó</label>
                                <input type="number" name="count_hard" id="catHardInput" class="form-control" value="{{ old('count_hard', 0) }}" min="0" max="200" placeholder="0 / ?">
                                <div id="catHardMeta" class="field-meta" style="color:#e11d48">0/0 câu khó đang có</div>
                            </div>

                            <div class="ex-cat-submit">
                                <button type="submit" class="ex-btn ex-btn-primary"><i class="fa fa-plus"></i> Thêm câu hỏi</button>
                            </div>
                        </div>

                        <p class="ex-cat-form-note"><i class="fa fa-info-circle"></i> @if($hasPct) Chọn danh mục và nhập tổng số câu cần lấy. Hệ thống sẽ chia theo tỷ lệ đã cấu hình: Dễ {{ $examPctEasy }}% · Trung bình {{ $examPctMedium }}% · Khó {{ $examPctHard }}%. @else Chọn danh mục, nhập tổng số câu và tự nhập số câu dễ, trung bình, khó. Hệ thống chỉ tự chia khi đề đã có tỷ lệ độ khó được lưu. @endif</p>
                    </form>

                    <div id="categoryQuestionPickerPanel" class="ex-cat-picker-panel" style="{{ $oldCategoryMode === 'detail' ? '' : 'display:none' }}">
                        <div class="ex-cat-picker-head">
                            <div>
                                <div style="font-size:14px;font-weight:800;color:var(--ex-text)"><i class="fa fa-list-ul"></i> Xem chi tiết và chọn câu hỏi trong danh mục</div>
                                <div class="ex-cat-picker-note">Danh sách này hiển thị trực tiếp các câu trắc nghiệm của danh mục đang chọn. Bấm <strong>Xem chi tiết</strong> để mở đầy đủ đáp án, giải thích và media mà không cần sang màn hình chỉnh sửa.</div>
                            </div>
                            <span id="categoryQuestionPickerMeta" class="ex-counter">Chưa chọn danh mục</span>
                        </div>

                        <form id="categoryQuestionPickerForm" action="/admincp/center/thi/{{ $exam->id }}/import-manual" method="POST" class="js-requires-target-section" data-require-target-section-label="chọn câu từ danh mục">
                            @csrf
                            <input type="hidden" name="cat_mode_sel" value="detail">
                            <input type="hidden" name="category_id" id="categoryQuestionPickerCategoryInput" value="{{ $oldCategoryId }}">
                            <input type="hidden" name="target_section_code" class="js-target-section-input">
                            <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">

                            <div class="ex-cat-field" style="margin-bottom:14px">
                                <label>Danh mục <span class="is-required">*</span></label>
                                <select id="categoryQuestionPickerSelect" class="form-control" onchange="updateCatInventory(this.value)">
                                    <option value="">-- Chọn danh mục để xem câu hỏi --</option>
                                    @foreach($questionBankCategories as $cat)
                                    <option value="{{ $cat->id }}" {{ $oldCategoryId === (string) $cat->id ? 'selected' : '' }}>{{ $cat->ten }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Chọn danh mục trước, hệ thống sẽ lọc ra toàn bộ câu hỏi thuộc danh mục đó để bạn xem chi tiết và chọn thủ công.</div>
                            </div>

                            <div class="ex-list-toolbar">
                                <div class="ex-search-field">
                                    <input type="text" id="categoryQuestionPickerSearch" class="form-control" placeholder="Tìm câu hỏi trong danh mục đang chọn..." oninput="filterCategoryQuestionPicker()">
                                </div>
                                <div class="ex-list-toolbar-actions">
                                    <button type="button" class="ex-btn" onclick="selectCategoryQuestionPicker(true)">Chọn tất cả</button>
                                    <button type="button" class="ex-btn" onclick="selectCategoryQuestionPicker(false)">Bỏ chọn</button>
                                    <button type="button" class="ex-btn" onclick="refreshCategoryQuestionPicker()"><i class="fa fa-refresh"></i> Tải lại</button>
                                    <span id="categoryQuestionPickerCount" class="ex-counter">0 câu đã chọn</span>
                                </div>
                            </div>

                            <div id="categoryQuestionPickerList" class="ex-cat-picker-list">
                                <div class="ex-cat-picker-empty">Chọn danh mục để tải danh sách câu hỏi.</div>
                            </div>

                            <div class="ex-cat-picker-actions">
                                <button type="submit" id="categoryQuestionPickerSubmit" class="ex-btn ex-btn-primary" disabled><i class="fa fa-plus"></i> Thêm các câu đã chọn</button>
                                <span class="ex-cat-picker-note">Chỉ hiển thị các câu gốc thuộc nhóm trắc nghiệm / chấm tự động để bám sát luồng import theo danh mục.</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @if(!$isRandomPerStudent)
            <div id="imp-random">
                <form action="/admincp/center/thi/{{ $exam->id }}/random" method="POST"
                    class="ex-import-panel ex-inline-form js-requires-target-section" data-require-target-section-label="import ngẫu nhiên"
                    id="randomImportForm">
                    @csrf
                    <input type="hidden" name="target_section_code" class="js-target-section-input">
                    <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">
                    <div style="flex:1">
                        <label style="display:block;font-size:12px;color:#64748b;margin-bottom:4px">Số lượng câu</label>
                        <input type="number" name="count" id="randomImportCountInput" class="form-control"
                            value="10" min="1" max="100">
                    </div>
                    <div style="flex:2">
                        <label style="display:block;font-size:12px;color:#64748b;margin-bottom:4px">Môn học</label>
                        <select name="monhoc_id" class="form-control">
                            <option value="">-- Tất cả môn --</option>
                            @foreach($subjects ?? [] as $s) <option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="padding-top:20px">
                        <button type="submit" class="ex-btn ex-btn-primary"><i
                                class="fa fa-random"></i> Import ngẫu nhiên</button>
                    </div>
                </form>
            </div>
            @endif

            @if(!$isRandomPerStudent)
            <div id="imp-bank" style="display:none">
                <div class="ex-list-toolbar">
                    <div class="ex-search-field">
                        <input type="text" id="bankSearch" placeholder="Tìm câu hỏi đơn..."
                            class="form-control"
                            oninput="filterBank()">
                    </div>
                    <div class="ex-list-toolbar-actions">
                        <button type="button" onclick="bankSelectAll(true)" class="ex-btn">Chọn tất cả</button>
                        <button type="button" onclick="bankSelectAll(false)" class="ex-btn">Bỏ chọn</button>
                        <span id="bankSelectedCount" class="ex-counter">0 câu đã chọn</span>
                    </div>
                </div>
                <form action="/admincp/center/thi/{{ $exam->id }}/import-manual" method="POST" id="bankImportForm" class="js-requires-target-section" data-require-target-section-label="lấy câu hỏi đơn">@csrf
                    <input type="hidden" name="target_section_code" class="js-target-section-input">
                    <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">
                    <div id="bankList" class="ex-selectable-list ex-cat-picker-list" style="margin-bottom:12px">
                        @foreach(($bankQuestions ?? collect()) as $qb)
                        @php
                            $bankQuestionPreview = html_entity_decode((string) ($qb->noi_dung ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            $bankQuestionPreview = str_replace("\xc2\xa0", ' ', $bankQuestionPreview);
                            $bankQuestionPreview = trim(strip_tags($bankQuestionPreview));
                            $bankQuestionPreview = preg_replace('/\s+/u', ' ', $bankQuestionPreview) ?? $bankQuestionPreview;
                        @endphp
                        <label class="bank-item ex-cat-picker-item"
                            style="border-bottom:1px solid #f1f5f9">
                            <input type="checkbox" name="qb_ids[]" value="{{ $qb->id }}" class="bank-cb"
                                onchange="updateBankCount()" style="accent-color:#7c3aed">
                            <div style="flex:1;min-width:0">
                                <div class="ex-cat-picker-title">
                                    {{ \Illuminate\Support\Str::limit($bankQuestionPreview, 180) }}
                                </div>
                                <div class="ex-cat-picker-meta">
                                    @php
                                        $tmap = [
                                            'CHON_MOT' => ['Một đáp án', '#eef2ff', '#4338ca'],
                                            'DUNG_SAI' => ['Đúng / Sai', '#eff6ff', '#1d4ed8'],
                                            'CHON_NHIEU' => ['Nhiều đáp án', '#dbeafe', '#1e40af'],
                                            'NOI' => ['Nối cặp', '#fef3c7', '#92400e'],
                                            'TL_DAI' => ['Tự luận', '#fce7f3', '#9d174d'],
                                            'TL_NGAN' => ['Ngắn', '#f0fdf4', '#166534'],
                                            'DICH_CAU' => ['Dịch câu', '#ecfeff', '#0f766e'],
                                            'DICH_DOAN' => ['Dịch đoạn', '#f5f3ff', '#6d28d9'],
                                            'VIET_LAI_CAU' => ['Viết lại câu', '#eff6ff', '#1d4ed8'],
                                            'KEO_THA_CHU' => ['Sắp xếp câu / từ', '#fff7ed', '#c2410c'],
                                        ];
                                        $t = $tmap[$qb->loai] ?? [$qb->loai, '#f1f5f9', '#64748b'];
                                        $difficultyMap = [
                                            'de' => ['Dễ', '#dcfce7', '#166534'],
                                            'trung_binh' => ['Trung bình', '#fef3c7', '#92400e'],
                                            'kho' => ['Khó', '#fee2e2', '#991b1b'],
                                        ];
                                        $difficulty = $difficultyMap[$qb->do_kho] ?? [$qb->do_kho, '#f1f5f9', '#64748b'];
                                    @endphp
                                    <span class="ex-cat-picker-badge" style="background:{{ $t[1] }};color:{{ $t[2] }}">{{ $t[0] }}</span>
                                    @if(!empty($qb->do_kho))
                                    <span class="ex-cat-picker-badge" style="background:{{ $difficulty[1] }};color:{{ $difficulty[2] }}"><i class="fa fa-signal"></i> {{ $difficulty[0] }}</span>
                                    @endif
                                    @if(!empty($qb->chuong))
                                    <span class="ex-cat-picker-badge" style="background:#f8fafc;color:#475569">{{ $qb->chuong }}</span>
                                    @endif
                                    @if(!empty($qb->tag))
                                    <span class="ex-cat-picker-badge" style="background:#fdf2f8;color:#be185d"><i class="fa fa-tag"></i> {{ $qb->tag }}</span>
                                    @endif
                                    <span class="ex-cat-picker-badge" style="background:#f8fafc;color:#64748b">#{{ $qb->id }}</span>
                                </div>
                                <div class="ex-cat-picker-inline-actions">
                                    <button type="button" class="ex-btn" style="min-width:unset;padding:8px 14px" onclick="event.preventDefault(); event.stopPropagation(); previewQ({ id: {{ $qb->id }}, source: 'bank' })">
                                        <i class="fa fa-eye"></i> Xem chi tiết
                                    </button>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <div class="ex-form-footer">
                        <p class="ex-form-footer-meta"><i class="fa fa-info-circle"></i> Điểm câu hỏi
                            sẽ được tự động đồng bộ theo cấu hình TN/TL của đề.</p>
                        <button class="ex-btn ex-btn-primary"><i
                                class="fa fa-plus-circle"></i> Thêm các câu đã chọn</button>
                    </div>
                </form>
            </div>
            @endif

            <div id="imp-group" style="display:none">
                @if(session('group_import_message'))
                <div class="alert alert-success" role="status" style="border-radius:10px;margin-bottom:12px">{{ session('group_import_message') }}</div>
                @endif
                @if(session('group_import_error'))
                <div class="alert alert-danger" role="alert" style="border-radius:10px;margin-bottom:12px">{{ session('group_import_error') }}</div>
                @endif
                <div style="margin-bottom:12px;font-size:13px;color:#64748b">Nhập số câu muốn lấy từ nhóm. Hệ thống tự áp dụng phân bổ độ khó đã cấu hình; nếu chưa có phân bổ, câu hỏi sẽ được lấy ngẫu nhiên. Nếu nhóm không đủ câu phù hợp, hệ thống lấy số hiện có rồi báo phần còn thiếu. Bạn cũng có thể mở nhóm để chọn từng câu.</div>
                <div class="ex-list-toolbar">
                    <form class="ex-group-filter-form" role="search" onsubmit="event.preventDefault(); filterGroups()">
                        <input type="search" id="groupSearch" class="form-control" placeholder="Tìm theo tên hoặc nội dung nhóm câu..." aria-label="Tìm nhóm câu hỏi">
                        <x-center.form-button type="submit" variant="primary"><i class="fa fa-filter" aria-hidden="true"></i> Lọc</x-center.form-button>
                    </form>
                    <span id="groupSearchCount" class="ex-counter" aria-live="polite"></span>
                </div>
                <div id="groupList" class="ex-group-list">
                    @foreach(($questionGroups ?? collect()) as $g)
                    @php
                        $groupTitleText = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) ($g->tieu_de ?: $g->ten_nhom), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?? '');
                        $groupNameText = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) ($g->ten_nhom ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?? '');
                        $groupPreviewText = $groupTitleText ?: ($groupNameText ?: 'Nhóm câu #' . $g->id);
                    @endphp
                    <div class="group-card" data-group-search="{{ $groupPreviewText . ' ' . $groupNameText }}">
                        <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:#fafbfc;cursor:pointer"
                            onclick="toggleGroup({{ $g->id }},this)">
                            <div style="flex:1;min-width:0">
                                <div class="ex-group-title" title="{{ $groupPreviewText }}">{{ $groupPreviewText }}</div>
                                @if(!empty($g->tieu_de) && !empty($g->ten_nhom) && $g->tieu_de !== $g->ten_nhom)
                                <div class="ex-group-name" title="{{ $groupNameText }}">{{ $groupNameText }}</div>
                                @endif
                                <span id="group-count-{{ $g->id }}"
                                    style="font-size:11px;color:#7c3aed;margin-left:8px;font-weight:600">0/{{ $g->so_cau
                                    }} đã chọn</span>
                            </div>
                            <form action="/admincp/center/thi/{{ $exam->id }}/import-group" method="POST" class="js-requires-target-section" data-require-target-section-label="lấy câu từ nhóm" style="margin:0;display:flex;align-items:center;gap:8px;flex-wrap:wrap" onclick="event.stopPropagation()">
                                @csrf
                                <input type="hidden" name="group_id" value="{{ $g->id }}">
                                <input type="hidden" name="target_section_code" class="js-target-section-input">
                                <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">
                                <input type="number" name="requested_count" min="1" required placeholder="Số câu" aria-label="Số câu muốn lấy từ nhóm {{ strip_tags((string) ($g->tieu_de ?: $g->ten_nhom)) }}" style="width:84px;padding:8px;border:1px solid #cbd5e1;border-radius:8px">
                                <button type="submit" class="ex-btn ex-btn-soft" style="min-width:unset;padding:8px 14px">
                                    <i class="fa fa-plus-circle"></i> Lấy câu
                                </button>
                            </form>
                            <span style="font-size:11px;color:#94a3b8">{{ $g->so_cau }} câu</span>
                            <i class="fa fa-chevron-down" id="group-chevron-{{ $g->id }}"
                                style="color:#94a3b8;transition:transform .2s"></i>
                        </div>
                        <div id="group-items-{{ $g->id }}"
                            style="display:none;border-top:1px solid #f1f5f9;padding:8px">
                            <div style="text-align:center;padding:16px;color:#94a3b8;font-size:12px"
                                id="group-loading-{{ $g->id }}">
                                <i class="fa fa-spinner fa-spin"></i> Đang tải danh sách câu hỏi...
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div id="groupSearchEmpty" class="ex-group-empty" style="display:none">Không tìm thấy nhóm câu hỏi phù hợp. Thử từ khóa khác nhé.</div>
                @if(!$isRandomPerStudent)
                    <form id="groupImportForm" action="/admincp/center/thi/{{ $exam->id }}/import-manual" method="POST" class="js-requires-target-section" data-require-target-section-label="lấy câu hỏi nhóm"
                        style="margin-top:12px">@csrf
                        <input type="hidden" name="target_section_code" class="js-target-section-input">
                        <input type="hidden" name="target_mondai_id" class="js-target-mondai-input">
                        <div id="groupHiddenInputs"></div>
                        <div class="ex-form-footer">
                            <button type="submit" class="ex-btn ex-btn-primary"><i class="fa fa-plus"></i> Thêm các
                                câu đã chọn từ nhóm</button>
                            <span id="groupTotalCount" class="ex-counter">0 câu được chọn</span>
                        </div>
                    </form>
                @endif
            </div>


        </div>
    </div>

