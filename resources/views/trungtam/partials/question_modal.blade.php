@php
    $subjects = $subjects ?? collect();
    $categories = $categories ?? collect();
    $audioLectures = $audioLectures ?? collect();
    $useRichQuestionEditor = $useRichQuestionEditor ?? true;
    $allowPassageMultipleChoice = $allowPassageMultipleChoice ?? false;
    $isQuestionBankPage = $isQuestionBankPage ?? false;
    $supportsNestedChildPoints = $supportsNestedChildPoints ?? false;
    $questionBankForm = $questionBankForm ?? [];
@endphp

@once('center-form-select-assets')
    <link rel="stylesheet" href="/css/center-form-select.css">
    <script src="/js/center-form-select.js"></script>
@endonce

@include('trungtam.partials.question_modal.styles')

<div id="m-addModal" class="qb-modal-overlay" onclick="if(event.target===this)closeModal('m-addModal')">
    <div class="qb-modal m-add">
        <div class="qb-modal-head">
            <h4 id="modalTitle"><i class="fa fa-plus" style="margin-right:6px"></i> Thêm câu hỏi mới</h4>
            <button type="button" class="mh-modal-close" onclick="closeEdit()" aria-label="Đóng">&times;</button>
        </div>
        <form id="questionForm" class="qb-form qb-modal-body" method="POST" enctype="multipart/form-data">@csrf
            <input type="hidden" name="parent_id" id="fParentId">
            <input type="hidden" name="mondai_id" id="fMondaiId">
            @if($isQuestionBankPage)
            <input type="hidden" name="save_action" id="fSaveAction" value="{{ $questionBankForm['save_action_save'] ?? 'save' }}">
            @endif
            <div class="grid-3">
                <div class="fg"><label>Loại câu hỏi</label>
                    <select name="loai" class="fc" id="fLoai" onchange="updateAnswerFields()">
                        <optgroup label="Trắc nghiệm (Hệ thống chấm)">
                            <option value="CHON_MOT">1 lựa chọn đúng</option>
                            <option value="CHON_NHIEU">Nhiều lựa chọn đúng</option>
                            <option value="DUNG_SAI">Đúng / Sai</option>
                            <option value="NOI">Câu hỏi nối</option>
                            <option value="DIEN_KHYET">Điền vào chỗ trống</option>
                            <option value="KEO_THA">Kéo thả vào chỗ trống</option>
                            <option value="KEO_THA_CHU">Sắp xếp thứ tự câu / từ</option>
                            <option value="CHON_TU_DROP">Chọn từ trong danh sách thả xuống</option>
                            <option value="VUNG_NONG">Vùng nóng (Hotspot)</option>
                            <option value="CHON_HINH_ANH">Chọn hình ảnh</option>
                            <option value="AUDIO_CHON_TRANH">Nghe audio rồi chọn bức tranh đúng</option>
                            <option value="AUDIO_TRAC_NGHIEM">Nghe audio + câu hỏi con</option>
                            @if($allowPassageMultipleChoice)
                            <option value="DOC_DOAN_TRAC_NGHIEM">Đọc đoạn văn + trắc nghiệm</option>
                            @endif
                        </optgroup>
                        <optgroup label="Ngôn ngữ (Viết/biến đổi câu)">
                            <option value="DICH_CAU">Dịch câu</option>
                            <option value="DICH_DOAN">Dịch đoạn</option>
                            <option value="VIET_LAI_CAU">Viết lại câu</option>
                        </optgroup>
                        <optgroup label="Tự luận (Giáo viên chấm)">
                            <option value="TL_NGAN">Tự luận ngắn</option>
                            <option value="TL_DAI">Tự luận dài (Đoạn văn)</option>
                            <option value="TAI_FILE">Tải file lên (Word/PDF/File hình/...)</option>
                            <option value="GHI_AM">Ghi âm trực tiếp</option>
                        </optgroup>
                    </select>
                </div>
                <div class="fg"><label>Mức độ khó @if($isQuestionBankPage)<span style="color:#ef4444;font-weight:700;margin-left:2px">*</span>@endif</label>
                    <select name="do_kho" class="fc" id="fDoKho">
                        @if($isQuestionBankPage)
                        <option value="">-- Chọn độ khó --</option>
                        @endif
                        <option value="de">Dễ</option>
                        <option value="trung_binh" {{ !$isQuestionBankPage ? 'selected' : '' }}>Trung bình</option>
                        <option value="kho">Khó</option>
                    </select>
                </div>
                <div class="fg" id="dapAnDungGroup">
                    <label id="dapAnDungLabel">Đáp án / Gợi ý mẫu</label>
                    <textarea name="dap_an_dung" class="fc js-rich-editor" data-editor-profile="mini" id="fDapAnDung"
                        placeholder="Keywords..."></textarea>
                </div>
            </div>

            @if(isset($sections) && count($sections) > 0)
            <div class="fg">
                <label>Phần thi</label>
                <select name="section_code" class="fc" id="fSectionCode" onchange="typeof updateMondaiDropdown === 'function' && updateMondaiDropdown()">
                    <option value="">-- Chọn phần thi --</option>

                    @foreach($sections as $section)
                    <option value="{{ $section->section_code }}">
                        {{ $section->section_name }}{{ $section->skill_code ? ' · ' . $section->skill_code : '' }}
                    </option>
                    @endforeach

                </select>
                <div style="margin-top:6px;font-size:12px;color:#64748b;line-height:1.6">
                    Hãy chọn phần thi trước khi lưu câu hỏi. Bạn cũng có thể chọn phần thi ngoài màn hình để hệ thống tự điền sẵn.
                </div>
                <div id="fSectionLogicAlert"
                    style="display:none;margin-top:10px;padding:12px 14px;border-radius:12px;font-size:12px;line-height:1.65;border:1px solid #dbeafe;background:#eff6ff;color:#1d4ed8">
                </div>
            </div>

            <div class="fg" id="fMondaiSelectGroup" style="display:none">
                <label>Mondai / Phần con</label>
                <select class="fc" id="fMondaiSelect" onchange="typeof updateMondaiScoringUI === 'function' && updateMondaiScoringUI()">
                    <option value="">-- Chọn Mondai / Phần con --</option>
                </select>
                <div style="margin-top:6px;font-size:12px;color:#64748b;line-height:1.6">
                    Chọn phần con cụ thể thuộc phần thi để hệ thống phân bổ đúng cấu trúc và điểm số.
                </div>
            </div>
            @endif

            <div class="fg" id="diemGroup" style="display:none">
                <label>Điểm số cho câu hỏi này (Tự động tính)</label>
                <input type="number" step="0.0001" name="points" class="fc" id="fPoints" value="1.0" readonly
                    style="background:#f1f5f9;cursor:not-allowed">
            </div>

            <div class="fg">
                <label id="noiDungLabel">Nội dung câu hỏi <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>

                @if($useRichQuestionEditor)
                <div class="qb-editor-shell">
                @else
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px">
                    <button type="button" class="qb-btn qb-btn-outline" style="padding:6px 12px;font-size:12px" onclick="wrapQuestionContentTag('u')">
                        <i class="fa fa-underline"></i> Gạch chân
                    </button>
                    <span style="font-size:12px;color:#64748b">Bôi đen từ cần nhấn mạnh rồi bấm gạch chân. Hệ thống sẽ chèn dạng <code>&lt;u&gt;...&lt;/u&gt;</code>.</span>
                </div>
                @endif
                <textarea name="noi_dung" class="fc js-rich-editor" data-editor-profile="block" id="fNoiDung"
                    placeholder="Nhập nội dung câu hỏi..."></textarea>
                @if($useRichQuestionEditor)
                </div>
                @endif

            </div>

            <div class="fg">
                <input type="hidden" name="content_translations_enabled" value="0">
                <label><input type="checkbox" name="content_translations_enabled" value="1" id="jftPromptTranslationsEnabled" onchange="document.getElementById('jftPromptTranslationPanel').hidden = !this.checked; document.querySelectorAll('#jftPromptTranslationRows textarea').forEach(field => field.disabled = !this.checked);"> Nội dung câu hỏi đa ngôn ngữ (JFT)</label>
                <div id="jftPromptTranslationPanel" hidden>
                    <small>Chỉ dịch nội dung câu hỏi. Giữ nguyên đáp án, đoạn đọc và audio.</small>
                    <div id="jftPromptTranslationRows"></div>
                    <button type="button" class="qb-btn qb-btn-outline" onclick="window.JftQuestionTranslations.add(); initQuestionEditors(document);">+ Thêm ngôn ngữ</button>
                </div>
            </div>
            <script src="{{ asset('js/jft-question-translations.js') }}"></script>
            <link rel="stylesheet" href="{{ asset('css/jft-exam-config.css') }}">

            <div id="questionAttachmentSection"
                style="margin-bottom:18px;background:#f8fafc;border:1.5px solid #e2e8f0;padding:18px;border-radius:14px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <label style="color:#334155;margin:0"><i class="fa fa-paperclip"></i> Tệp minh họa (ảnh, âm thanh, video)</label>
                    <button type="button" id="btnRemoveQuestionAttachment" class="qb-btn qb-btn-outline qb-btn-sm" style="display:none;color:#ef4444;border-color:#fee2e2;background:#fef2f2" onclick="removeQuestionAttachmentFile()">
                        <i class="fa fa-trash"></i> Xóa file
                    </button>
                </div>
                <div id="questionAttachmentPreview"
                    class="qb-dropzone"
                    style="margin:10px 0 12px; border:1.5px dashed #cbd5e1; border-radius:12px; padding:14px; text-align:center; background:#fff; cursor:pointer; transition:all 0.2s ease;">
                    <div class="qb-dropzone-prompt">
                        <i class="fa fa-cloud-upload" style="font-size:24px;color:#94a3b8;margin-bottom:6px;display:block"></i>
                        <span style="color:#334155;font-weight:600;font-size:13px;display:block">Nhấn để chọn tệp hoặc kéo thả file vào đây</span>
                        <span style="color:#94a3b8;font-size:11.5px">Hỗ trợ hình ảnh (PNG, JPG), âm thanh (MP3) hoặc video (MP4)</span>
                    </div>
                </div>
                <input type="file" name="question_attachment_file" id="fQuestionAttachment" class="fc"
                    accept=".mp4,.mp3,.png,.jpg,.jpeg,image/jpeg,image/png,audio/mpeg,audio/mp3,video/mp4"
                    style="margin-bottom:8px"
                    onchange="handleQuestionAttachmentChange(this)">
                <small id="questionAttachmentSizeHint" style="color:#64748b; display:block">Chấp nhận MP3, MP4, JPG, JPEG, PNG; tối đa 8 MB mỗi tệp. Có thể nghe hoặc xem thử trực tiếp.</small>
                <div id="groupQuestionMediaList" style="display:none;margin-top:14px"></div>
            </div>

            <div id="optionsSection" style="display:none;margin-bottom:18px">
                <label
                    style="font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center">
                    <span>Các lựa chọn <span id="optionHint"
                            style="font-weight:500;text-transform:none;opacity:.7">(tick ✓ để chọn đáp án
                            đúng)</span></span>
                    <span id="optCountBadge"
                        style="background:#e2e8f0;color:#475569;padding:2px 10px;border-radius:20px;font-size:11px"></span>
                </label>
                <div id="optionsList"></div>
                <button type="button" id="addOptionBtn" onclick="addOption()"><i class="fa fa-plus"></i> Thêm lựa
                    chọn</button>
            </div>

            <div id="matchingSection" style="display:none;margin-bottom:18px">
                <label
                    style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center">
                    <span>Các cặp nối <span style="font-weight:500;text-transform:none;opacity:.7">(vế trái → vế
                            phải)</span></span>
                    <span id="pairCountBadge"
                        style="background:#dcfce7;color:#065f46;padding:2px 10px;border-radius:20px;font-size:11px"></span>
                </label>
                <div id="pairsList"></div>
                <button type="button" id="addPairBtn" onclick="addPair()"><i class="fa fa-plus"></i> Thêm cặp
                    nối</button>
            </div>

            <div id="fillBlankHint"
                style="display:none;margin-bottom:18px;background:#fffbeb;border:1px dashed #fcd34d;padding:12px 16px;border-radius:12px;color:#92400e;font-size:13px">
                <div id="hintDienKhyet">
                    <div style="font-weight:700;margin-bottom:6px"><i class="fa fa-info-circle"></i> Cú pháp tạo chỗ
                        trống (Điền từ/Kéo thả/Sắp xếp):</div>
                    Sử dụng <code>[Đáp án]</code> trong văn bản. <br>
                    Ví dụ: <code>Thủ đô của Việt Nam là [Hà Nội].</code>
                </div>
                <div id="hintChonTu" style="display:none">
                    <div style="font-weight:700;margin-bottom:6px"><i class="fa fa-info-circle"></i> Cú pháp Chọn từ thả
                        xuống:</div>
                    Dùng <code>[Lựa chọn 1 | Lựa chọn 2 | *Đáp án đúng]</code> (Đáp án đúng có dấu <strong>*</strong>).
                    <br>
                    Ví dụ: <code>Mặt trời mọc ở hướng [Tây | *Đông | Nam].</code>
                </div>
            </div>

            <div id="hotspotHint"
                style="display:none;margin-bottom:18px;background:#f0f9ff;border:1px dashed #7dd3fc;padding:12px 16px;border-radius:12px;color:#0369a1;font-size:13px">
                <div style="font-weight:700;margin-bottom:6px"><i class="fa fa-info-circle"></i> Hướng dẫn Vùng nóng
                    (Hotspot):</div>
                1. Tải lên một hình ảnh minh họa (vật thể, bản đồ, sơ đồ...). <br>
                2. Click chuột trực tiếp vào vị trí đáp án đúng trên ảnh phía dưới. <br>
                3. Hệ thống sẽ ghi nhận tọa độ chính xác để chấm điểm tự động.
            </div>

            <div id="distractorSection"
                style="display:none;margin-bottom:18px;background:#fef2f2;border:1px solid #fee2e2;padding:16px;border-radius:14px">
                <label style="font-weight:700;color:#991b1b;font-size:12px;display:block;margin-bottom:8px">Từ gây nhiễu
                    (Dành cho Kéo thả)</label>
                <input type="text" name="extra_distractors" id="fDistractors" class="fc"
                    placeholder="VD: Đáp án sai 1 | Đáp án sai 2">
            </div>

            <div id="hotspotSection"
                style="display:none;margin-bottom:18px;background:#f8fafc;border:1.5px solid #e2e8f0;padding:18px;border-radius:14px">
                <label>Tải ảnh gốc (Vùng nóng) <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>
                <div id="currentHotspotImg" style="margin-bottom:10px;display:none">
                    <span style="font-size:12px;color:#64748b">Ảnh hiện tại:</span>
                    <a href="#" target="_blank" id="hotspotImgLink"
                        style="font-size:12px;color:#3b82f6;text-decoration:underline">Xem ảnh</a>
                </div>
                <label>Ảnh nền vùng nóng</label>
                <div id="hotspotImagePreview"
                    style="margin-bottom:12px; border:1px dashed #cbd5e1; border-radius:10px; padding:10px; text-align:center; background:#fff">
                    <p style="color:#64748b; font-size:13px; margin:0">Chưa có ảnh. Vui lòng chọn ảnh bên dưới.</p>
                </div>
                <input type="file" name="hotspot_image" id="fHotspotImage" class="fc" accept="image/*"
                    style="margin-bottom:10px" onchange="previewHotspotImage(this)">

                <label>Tọa độ mục tiêu (Click vào ảnh phía trên để chọn)</label>
                <input type="text" name="hotspot_coords" id="fHotspotCoords" class="fc" readonly
                    placeholder="Tọa độ sẽ tự động điền khi click vào ảnh">
                <small style="color:#64748b">Hệ thống sẽ tự động tính toán tỉ lệ (%) để đảm bảo hiển thị đúng trên mọi
                    thiết bị.</small>
            </div>

            <div id="audioSection"
                style="display:none;margin-bottom:18px;background:#fefce8;border:1.5px solid #fef08a;padding:18px;border-radius:14px">
                <label style="color:#854d0e"><i class="fa fa-music"></i> Nguồn audio <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>
                <div
                    style="display:flex; gap:15px; margin-bottom:15px; background:rgba(254,240,138,0.3); padding:8px 12px; border-radius:10px">
                    <label
                        style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#854d0e; cursor:pointer">
                        <input type="radio" name="audio_source" value="upload" checked onchange="toggleAudioSource()">
                        Tải file
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#854d0e; cursor:pointer">
                        <input type="radio" name="audio_source" value="online" onchange="toggleAudioSource()"> Link
                        Online
                    </label>
                    <label
                        style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#854d0e; cursor:pointer">
                        <input type="radio" name="audio_source" value="library" onchange="toggleAudioSource()"> Kho bài
                        giảng
                    </label>
                </div>

                <div id="audioUploadDiv">
                    <input type="file" name="audio_file" id="fAudioFile" class="fc"
                        accept=".mp3,audio/mpeg,audio/mp3,audio/mp4"
                        style="margin-bottom:10px"
                        onchange="handleAudioFileChange(this)">
                </div>
                <div id="audioOnlineDiv" style="display:none">
                    <input type="text" name="audio_url" id="fAudioUrl" class="fc"
                        placeholder="https://example.com/audio.mp3" style="margin-bottom:10px"
                        oninput="updateAudioPreview(this.value)">
                    <small style="color:#854d0e; display:block; margin-top:-5px; margin-bottom:10px">Dán link trực tiếp
                        đến file audio hỗ trợ mp3 hoặc mp4.</small>
                </div>
                <div id="audioLibraryDiv" style="display:none">
                    <select name="audio_baigiang_id" id="fAudioBaigiang" class="fc" style="margin-bottom:10px"
                        onchange="updateAudioPreview(this.options[this.selectedIndex].getAttribute('data-url'))">
                        <option value="">-- Chọn bài giảng audio từ kho --</option>
                        @foreach($audioLectures as $al)

                        @php
                            $lectureAudioUrl = $al->url ?? $al->file_path ?? '';

                            if ($lectureAudioUrl && !str_starts_with($lectureAudioUrl, 'http') && !str_starts_with($lectureAudioUrl, '/storage/')) {
                                $lectureAudioUrl = '/storage/' . ltrim($lectureAudioUrl, '/');
                            }
                        @endphp

                        <option value="{{ $al->id }}" data-url="{{ $lectureAudioUrl }}">{{ $al->ten }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="currentAudio" style="margin-bottom:10px;display:none">
                    <span style="font-size:12px;color:#64748b">Audio hiện tại:</span>
                    <audio id="audioPreview" controls
                        style="display:block;margin-top:5px;height:30px;width:100%"></audio>
                </div>

                <div id="audioImageBlock"
                    style="margin:14px 0 10px;padding-top:14px;border-top:1px dashed rgba(133,77,14,0.25)">
                    <label style="color:#854d0e"><i class="fa fa-image"></i> Ảnh minh hoạ (tuỳ chọn)</label>
                    <input type="hidden" name="audio_image_existing" id="fAudioImageExisting">
                    <div id="audioImagePreview"
                        style="margin:10px 0 12px; border:1px dashed #fcd34d; border-radius:10px; padding:12px; text-align:center; background:#fffdf5">
                        <p style="color:#a16207; font-size:13px; margin:0">Chưa có ảnh minh hoạ. Có thể bỏ qua nếu không dùng dạng nghe tranh như TOEIC Part 1.</p>
                    </div>
                    <input type="file" name="audio_image" id="fAudioImage" class="fc"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png" style="margin-bottom:8px"
                        onchange="handleAudioImageChange(this)">
                    <small style="color:#854d0e; display:block">Ảnh này sẽ hiển thị cùng audio để học viên quan sát tranh rồi chọn đáp án. Chỉ nhận jpg, jpeg, png và nhỏ hơn 8MB.</small>
                </div>

                <div id="audioChildrenBlock" style="margin-top:15px">
                    <label style="color:#854d0e;display:flex;justify-content:space-between">
                        <span>Danh sách câu hỏi phụ</span>
                        <button type="button" class="qb-btn qb-btn-success-sm" onclick="addAudioChild()"><i
                                class="fa fa-plus"></i> Thêm câu hỏi</button>
                    </label>
                    <div id="audioChildrenList" style="margin-top:10px;display:flex;flex-direction:column;gap:12px">
                    </div>
                </div>
            </div>

            <div id="readingSection"
                style="display:none;margin-bottom:18px;background:#eff6ff;border:1.5px solid #bfdbfe;padding:18px;border-radius:14px">
                <label style="color:#1d4ed8"><i class="fa fa-book"></i> Câu hỏi đọc đoạn văn</label>
                <div style="margin-bottom:12px;color:#475569;font-size:13px;line-height:1.7">
                    Nội dung câu hỏi phía trên sẽ đóng vai trò là <strong>đoạn văn chung</strong>. Bên dưới là danh sách các câu hỏi trắc nghiệm con liên quan đến đoạn văn này.
                </div>
                <div style="margin-top:15px">
                    <label style="color:#1d4ed8;display:flex;justify-content:space-between">
                        <span>Danh sách câu hỏi con</span>
                        <button type="button" class="qb-btn qb-btn-success-sm" onclick="addPassageChild()"><i
                                class="fa fa-plus"></i> Thêm câu hỏi</button>
                    </label>
                    <div id="readingChildrenList" style="margin-top:10px;display:flex;flex-direction:column;gap:12px">
                    </div>
                </div>
            </div>

            <div id="mediaConfigSection"
                style="display:none;margin-bottom:18px;background:#f0fdf4;border:1.5px solid #bbf7d0;padding:18px;border-radius:14px">
                <div id="mcExt" style="display:none">
                    <label>Định dạng file cho phép nộp <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>
                    <input type="text" name="allowed_extensions" id="fAllowedExt" class="fc"
                        placeholder="VD: .doc, .docx, .pdf" value=".doc, .docx, .pdf">
                </div>
                <div id="mcTime" style="display:none">
                    <label>Thời lượng thu âm tối đa (giây) <span style="color:#ef4444;font-weight:700;margin-left:2px">*</span></label>
                    <input type="number" name="max_duration" id="fMaxDuration" class="fc" value="300">
                </div>
                <div id="mcSampleAudio"
                    style="display:none;margin-top:16px;padding-top:16px;border-top:1px dashed #86efac">
                    <label style="color:#166534"><i class="fa fa-headphones"></i> Audio mẫu cho học viên nghe</label>
                    <div
                        style="display:flex; gap:15px; margin-bottom:15px; background:rgba(187,247,208,0.35); padding:8px 12px; border-radius:10px; flex-wrap:wrap">
                        <label
                            style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#166534; cursor:pointer">
                            <input type="radio" name="sample_audio_source" value="upload" checked onchange="toggleSampleAudioSource()">
                            Tải file
                        </label>
                        <label
                            style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#166534; cursor:pointer">
                            <input type="radio" name="sample_audio_source" value="online" onchange="toggleSampleAudioSource()">
                            Link Online
                        </label>
                        <label
                            style="display:flex; align-items:center; gap:6px; font-weight:600; text-transform:none; color:#166534; cursor:pointer">
                            <input type="radio" name="sample_audio_source" value="library" onchange="toggleSampleAudioSource()">
                            Kho bài giảng
                        </label>
                    </div>

                    <div id="sampleAudioUploadDiv">
                        <input type="file" name="sample_audio_file" id="fSampleAudioFile" class="fc" accept="audio/*"
                            style="margin-bottom:10px"
                            onchange="if(this.files[0]) updateSampleAudioPreview(URL.createObjectURL(this.files[0]))">
                    </div>
                    <div id="sampleAudioOnlineDiv" style="display:none">
                        <input type="text" name="sample_audio_url" id="fSampleAudioUrl" class="fc"
                            placeholder="https://example.com/audio-mau.mp3" style="margin-bottom:10px"
                            oninput="updateSampleAudioPreview(this.value)">
                        <small style="color:#166534; display:block; margin-top:-5px; margin-bottom:10px">Dán link trực tiếp
                            đến file audio mẫu mà học viên sẽ nghe trước khi ghi âm.</small>
                    </div>
                    <div id="sampleAudioLibraryDiv" style="display:none">
                        <select name="sample_audio_baigiang_id" id="fSampleAudioBaigiang" class="fc" style="margin-bottom:10px"
                            onchange="updateSampleAudioPreview(this.options[this.selectedIndex].getAttribute('data-url'))">
                            <option value="">-- Chọn bài giảng audio từ kho --</option>
                            @foreach($audioLectures as $al)
                            @php
                                $lectureAudioUrl = $al->url ?? $al->file_path ?? '';
                                if ($lectureAudioUrl && !str_starts_with($lectureAudioUrl, 'http') && !str_starts_with($lectureAudioUrl, '/storage/')) {
                                    $lectureAudioUrl = '/storage/' . ltrim($lectureAudioUrl, '/');
                                }
                            @endphp
                            <option value="{{ $al->id }}" data-url="{{ $lectureAudioUrl }}">{{ $al->ten }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="currentSampleAudio" style="margin-bottom:10px;display:none">
                        <span style="font-size:12px;color:#64748b">Audio mẫu hiện tại:</span>
                        <audio id="sampleAudioPreview" controls
                            style="display:block;margin-top:5px;height:30px;width:100%"></audio>
                    </div>
                    <small style="color:#166534;display:block">Không bắt buộc. Học viên sẽ nghe audio này trước khi bấm ghi âm.</small>
                </div>
            </div>

            <div class="fg"><label>Giải thích đáp án</label><textarea name="giai_thich" class="fc js-rich-editor" data-editor-profile="block" id="fGiaiThich"
                    placeholder="Giải thích sau khi làm bài..."></textarea></div>

            <div id="bankOnlyFields" style="display:none">
                <div class="grid-3" style="grid-template-columns:repeat(2,minmax(0,1fr))">
                    <div class="fg"><label>Môn học</label><select name="monhoc_id" class="fc" id="fMonhoc">
                            <option value="">-- Không --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">
                                {{ $s->ten_monhoc }}
                            </option>@endforeach
                        </select></div>
                    <div class="fg">
                        <label for="fCat">Danh mục</label>
                        <select name="category_id" class="fc" id="fCat">
                            <option value="">-- Bỏ qua --</option>@foreach($categories as $c)<option
                                value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach
                        </select>
                        @if($isQuestionBankPage)
                        <div id="quickCategoryCreateBox" class="qb-quick-create-box">
                            <div class="qb-quick-create-row">
                                <input type="text" id="quickCategoryName" class="fc" aria-label="Tên danh mục câu hỏi mới" placeholder="Nhập tên danh mục câu hỏi mới">
                                <x-center.form-button variant="primary" id="quickCategoryCreateButton" onclick="submitQuickCategoryCreate()"><i class="fa fa-plus" aria-hidden="true"></i> Tạo nhanh</x-center.form-button>
                            </div>
                            <div id="quickCategoryCreateStatus" class="qb-quick-create-status" style="display:none" role="status" aria-live="polite"></div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="fg"><label>Thẻ Tag</label><input type="text" name="tag" class="fc" id="fTag"
                        placeholder="VD: toeic, reading"></div>

                @if($isQuestionBankPage)
                <div id="questionBankMetaSection" style="margin-top:14px;padding-top:14px;border-top:1px dashed #e2e8f0">
                    <div class="fg" id="questionBankAccessGroup">
                        <label for="fQuestionStatus">Trạng thái câu hỏi</label>
                        <select name="trang_thai" class="fc" id="fQuestionStatus">
                            <option value="draft" selected>Bản nháp</option>
                            <option value="active">Công khai</option>
                            <option value="archived">Lưu trữ</option>
                        </select>
                        <div class="qb-quick-create-hint">Chỉ câu hỏi công khai mới cần hoàn thiện đầy đủ và hiển thị cho học viên.</div>
                    </div>
                    <div class="fg" id="questionBankDescriptionGroup" style="margin-bottom:0">
                        <label for="fMoTa">{{ $questionBankForm['label_description'] ?? 'Mô tả câu hỏi' }}</label>
                        <textarea name="mo_ta" class="fc" id="fMoTa" rows="3"
                            placeholder="Nhập mô tả ngắn cho câu hỏi..."></textarea>
                    </div>
                </div>
                @endif
            </div>

            <div class="qb-form-actions">
                <button type="button" class="qb-btn-cancel-custom" onclick="closeModal('m-addModal')">
                    {{ $isQuestionBankPage ? ($questionBankForm['label_cancel'] ?? 'Hủy') : 'Hủy' }}
                </button>
                @if($isQuestionBankPage)
                <button type="button" class="qb-btn-save-main" id="btnSaveQuestionBank"
                    onclick="return submitQuestionBankForm(false)">
                    <i class="fa fa-save"></i> {{ $questionBankForm['label_save'] ?? 'Lưu câu hỏi' }}
                </button>
                @else
                <button type="submit" class="qb-btn-save-main"
                    onclick="return this.form.dataset.localMode === 'group_builder' || syncComplexQuestions()"><i class="fa fa-save"></i> Lưu thông tin</button>
                @endif
            </div>
        </form>
    </div>
</div>

<div id="m-previewModal" class="qb-modal-overlay" onclick="if(event.target===this)closeModal('m-previewModal')">
    <div class="qb-modal m-preview">
        <div class="qb-modal-head">
            <h4><i class="fa fa-desktop"></i> Xem trước câu hỏi <span id="pvId"
                    style="background:rgba(255,255,255,.2);padding:2px 8px;border-radius:6px;font-size:14px;margin-left:8px"></span>
            </h4>
            <button class="qb-modal-close" onclick="closeModal('m-previewModal')">&times;</button>
        </div>
        <div class="qb-modal-body" id="pvBody"></div>
    </div>
</div>

<div id="qbExitConfirmModal" class="qb-modal-overlay qb-exit-confirm-overlay" onclick="if(event.target===this)hideExitConfirmModal()">
    <div class="qb-exit-confirm-card">
        <div class="qb-exit-confirm-icon">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <h4 class="qb-exit-confirm-title">Thoát mà không lưu?</h4>
        <p class="qb-exit-confirm-desc">
            Câu hỏi có thay đổi chưa lưu. Những thay đổi này sẽ bị mất khi bạn thoát.
        </p>
        <div class="qb-exit-confirm-actions">
            <button type="button" class="qb-exit-btn-cancel" onclick="hideExitConfirmModal()">
                Tiếp tục chỉnh sửa
            </button>
            <button type="button" class="qb-exit-btn-confirm" onclick="confirmForceCloseAddModal()">
                Thoát không lưu
            </button>
        </div>
    </div>
</div>

@if($useRichQuestionEditor)
<script>
    window.__questionContentEditorConfig = {
        enabled: true,
        localScriptUrl: @json(asset($questionBankForm['ckeditor_local_relative_path'] ?? 'vendor/unisharp/laravel-ckeditor/ckeditor.js')),
        fallbackScriptUrl: @json($questionBankForm['ckeditor_fallback_url'] ?? 'https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js')
    };
</script>
@endif

@include('trungtam.partials.question_modal.scripts')
