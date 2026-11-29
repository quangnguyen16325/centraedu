@extends('trungtam.center_admin_master')
@section('content')
@php
    $type = (string) ($question->loai ?: 'CHON_MOT');
    $isChoice = in_array($type, ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true);
    $isMultiple = $type === 'CHON_NHIEU';
    $storedOptions = json_decode((string) ($question->options_json ?? ''), true);
    $storedOptions = is_array($storedOptions) ? $storedOptions : [];
    $answerOptions = array_is_list($storedOptions) ? $storedOptions : ($storedOptions['options'] ?? []);
    $correctLetters = preg_split('/[\s,;|\/]+/', strtoupper((string) ($question->dap_an_dung ?? ''))) ?: [];

    if ($type === 'DUNG_SAI' && !$answerOptions) {
        $answerOptions = [
            ['text' => $question->dap_an_a ?: 'Đúng', 'is_correct' => in_array('A', $correctLetters, true)],
            ['text' => $question->dap_an_b ?: 'Sai', 'is_correct' => in_array('B', $correctLetters, true)],
        ];
    }

    if ($isChoice && !$answerOptions) {
        foreach (range('A', 'D') as $letter) {
            $text = $question->{'dap_an_' . strtolower($letter)} ?? '';
            if ($text !== '' || in_array($letter, ['A', 'B'], true) || in_array($letter, $correctLetters, true)) {
                $answerOptions[] = [
                    'text' => $text,
                    'is_correct' => in_array($letter, $correctLetters, true),
                ];
            }
        }
    }

    $answerOptions = old('options', $answerOptions);
    $pairs = old('pairs', json_decode((string) ($question->pairs_json ?? ''), true) ?: [['left' => '', 'right' => '']]);
    $attachment = $question->media_file ?? $question->file_dinh_kem ?? null;
    $currentStatus = old('trang_thai', $question->trang_thai ?? 'draft');
    $currentStatus = $currentStatus === 'deactive' ? 'archived' : $currentStatus;
    $currentStatus = !session()->hasOldInput('trang_thai') && $currentStatus === 'active' && isset($question->is_public) && !$question->is_public
        ? 'draft'
        : $currentStatus;
@endphp
<style>
    .qb-edit-page{max-width:1040px;margin:0 auto;padding:0 16px 32px}
    .qb-edit-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:22px;margin-bottom:16px}
    .qb-edit-card h3{margin:0 0 18px;font-size:16px;font-weight:700;color:#1e293b}
    .qb-edit-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
    .qb-edit-field{display:flex;flex-direction:column;gap:7px;min-width:0}
    .qb-edit-field.wide{grid-column:1/-1}
    .qb-edit-field label{color:#64748b;font-size:13px;font-weight:600}
    .qb-edit-input,.qb-edit-page .center-form-select select{width:100%}
    .qb-edit-input{min-height:44px;border:1px solid #dbe3f3;border-radius:10px;background:#fff;color:#0f172a;padding:10px 12px;font-size:14px}
    .qb-edit-input:focus{outline:2px solid rgba(112,28,40,.14);border-color:var(--primary-color,#1E3A8A)}
    .qb-edit-file-control{min-height:44px;width:100%;padding:6px 10px;border:1px solid #dbe3f3;border-radius:10px;background:#fff}
    textarea.qb-edit-input{resize:vertical}
    .qb-edit-static{min-height:44px;display:flex;align-items:center;padding:10px 12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;color:#334155}
    .qb-edit-option,.qb-edit-pair{display:grid;grid-template-columns:38px minmax(0,1fr) auto;align-items:center;gap:10px;margin-bottom:10px}
    .qb-edit-pair{grid-template-columns:minmax(0,1fr) auto minmax(0,1fr) auto}
    .qb-edit-option-letter{display:grid;place-items:center;width:36px;height:36px;border-radius:9px;background:#e2e8f0;color:#475569;font-weight:700}
    .qb-edit-option-actions{display:flex;align-items:center;gap:10px}
    .qb-edit-option-actions label{display:flex;align-items:center;gap:5px;margin:0;white-space:nowrap;color:#334155;font-size:13px}
    .qb-edit-option-actions input{accent-color:#16a34a}
    .qb-edit-remove{width:36px;height:36px;border:1px solid #fecaca;border-radius:9px;background:#fff;color:#b91c1c;cursor:pointer}
    .qb-edit-add{border:1px solid #dbe3f3;border-radius:9px;background:#fff;color:#475569;padding:8px 12px;font-weight:600;cursor:pointer}
    .qb-edit-actions{display:flex;justify-content:flex-end;gap:12px}
    .qb-edit-actions .center-form-button{min-width:150px;box-shadow:none}
    .qb-edit-error{border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;padding:12px 16px;margin-bottom:16px}
    .qb-edit-note{color:#64748b;font-size:12px;margin:8px 0 0}
    @media(max-width:700px){.qb-edit-grid{grid-template-columns:1fr}.qb-edit-option{grid-template-columns:36px minmax(0,1fr)}.qb-edit-option-actions{grid-column:2}.qb-edit-pair{grid-template-columns:1fr auto 1fr}.qb-edit-pair .qb-edit-remove{grid-column:1/-1;justify-self:end}}
</style>

<div class="qb-edit-page">
    <x-center.page-header
        :title="'Chỉnh sửa câu hỏi #' . $question->id"
        description="Cập nhật câu hỏi đơn trong ngân hàng câu hỏi."
        icon="fa-pencil"
        :action-url="route('ad.center.qbank.index')"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @if($errors->any())
        <div class="qb-edit-error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form id="qbEditForm" action="{{ route('ad.center.qbank.edit', $question->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="loai" value="{{ $type }}">
        <input type="hidden" name="parent_id" value="{{ old('parent_id', $question->parent_id ?? '') }}">
        @if($isChoice)
            <input type="hidden" id="qbEditCorrectAnswer" name="dap_an_dung" value="{{ old('dap_an_dung', $question->dap_an_dung) }}">
        @endif
        @if(!in_array($type, ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'NOI'], true))
            <input type="hidden" name="complex_options_json" value="{{ old('complex_options_json', $question->options_json ?? '') }}">
        @endif

        <section class="qb-edit-card">
            <h3>Nội dung câu hỏi</h3>
            <div class="qb-edit-grid">
                <div class="qb-edit-field">
                    <label>Loại câu hỏi</label>
                    <div class="qb-edit-static">{{ $typeLabels[$type] ?? $type }}</div>
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditDifficulty">Độ khó *</label>
                    <x-center.form-select id="qbEditDifficulty" name="do_kho"
                        :options="[
                            ['value' => 'de', 'label' => 'Dễ'],
                            ['value' => 'trung_binh', 'label' => 'Trung bình'],
                            ['value' => 'kho', 'label' => 'Khó'],
                        ]"
                        :selected="(string) old('do_kho', $question->do_kho)"
                        placeholder="Chọn độ khó" />
                </div>
                <div class="qb-edit-field wide">
                    <label for="qbEditContent">Câu hỏi *</label>
                    <textarea id="qbEditContent" name="noi_dung" class="qb-edit-input" rows="4">{{ old('noi_dung', $question->noi_dung) }}</textarea>
                </div>
                <div class="qb-edit-field wide">
                    <label for="qbEditExplanation">Giải thích đáp án</label>
                    <textarea id="qbEditExplanation" name="giai_thich" class="qb-edit-input" rows="3">{{ old('giai_thich', $question->giai_thich) }}</textarea>
                </div>
            </div>
        </section>

        @if($isChoice)
            <section class="qb-edit-card">
                <h3>Phương án trả lời</h3>
                <div id="qbEditOptions">
                    @foreach($answerOptions as $index => $option)
                        <div class="qb-edit-option">
                            <span class="qb-edit-option-letter">{{ chr(65 + $index) }}</span>
                            <div>
                                <input class="qb-edit-input" type="text" name="options[{{ $index }}][text]" value="{{ $option['text'] ?? '' }}" placeholder="Nội dung đáp án">
                                @if(!empty($option['image']))
                                    <input type="hidden" name="options[{{ $index }}][image]" value="{{ $option['image'] }}">
                                    <a class="qb-edit-note" href="{{ $option['image'] }}" target="_blank" rel="noopener noreferrer">Xem ảnh hiện tại</a>
                                @endif
                            </div>
                            <div class="qb-edit-option-actions">
                                @if($isMultiple)
                                    <label><input type="checkbox" name="options[{{ $index }}][is_correct]" value="1" @checked(!empty($option['is_correct']))> Đúng</label>
                                @else
                                    <input type="hidden" name="options[{{ $index }}][is_correct]" value="{{ !empty($option['is_correct']) ? '1' : '0' }}">
                                    <label><input type="radio" name="correct_option" value="{{ $index }}" @checked(!empty($option['is_correct']))> Đúng</label>
                                @endif
                                <button type="button" class="qb-edit-remove" aria-label="Xóa đáp án" title="Xóa đáp án"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($type !== 'DUNG_SAI')
                    <button type="button" id="qbEditAddOption" class="qb-edit-add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm đáp án</button>
                @endif
            </section>
        @elseif($type === 'NOI')
            <section class="qb-edit-card">
                <h3>Các cặp nối</h3>
                <div id="qbEditPairs">
                    @foreach($pairs as $index => $pair)
                        <div class="qb-edit-pair">
                            <input class="qb-edit-input" type="text" name="pairs[{{ $index }}][left]" value="{{ $pair['left'] ?? '' }}" placeholder="Vế trái">
                            <span>→</span>
                            <input class="qb-edit-input" type="text" name="pairs[{{ $index }}][right]" value="{{ $pair['right'] ?? '' }}" placeholder="Vế phải">
                            <button type="button" class="qb-edit-remove" aria-label="Xóa cặp nối" title="Xóa cặp nối"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="qbEditAddPair" class="qb-edit-add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm cặp nối</button>
            </section>
        @else
            <section class="qb-edit-card">
                <h3>Đáp án / gợi ý mẫu</h3>
                <textarea name="dap_an_dung" class="qb-edit-input" rows="3">{{ old('dap_an_dung', $question->dap_an_dung) }}</textarea>
            </section>
        @endif

        <section class="qb-edit-card">
            <h3>Phân loại</h3>
            <div class="qb-edit-grid">
                <div class="qb-edit-field">
                    <label for="qbEditSubject">Môn học</label>
                    <x-center.form-select id="qbEditSubject" name="monhoc_id"
                        :options="$subjects->map(fn ($subject) => ['value' => (string) $subject->id, 'label' => $subject->ten_monhoc])->all()"
                        :selected="(string) old('monhoc_id', $question->monhoc_id)"
                        placeholder="-- Không gán --" />
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditCategory">Danh mục</label>
                    <x-center.form-select id="qbEditCategory" name="category_id"
                        :options="$categories->map(fn ($category) => ['value' => (string) $category->id, 'label' => $category->ten])->all()"
                        :selected="(string) old('category_id', $question->category_id)"
                        placeholder="-- Không gán --" />
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditTag">Từ khóa</label>
                    <input id="qbEditTag" class="qb-edit-input" name="tag" value="{{ old('tag', $question->tag) }}">
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditDescription">Mô tả</label>
                    <textarea id="qbEditDescription" class="qb-edit-input" name="mo_ta" rows="2">{{ old('mo_ta', $question->mo_ta) }}</textarea>
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditAttachment">Tệp đính kèm</label>
                    <x-center.form-file id="qbEditAttachment" name="question_attachment_file"
                        accept=".mp3,.mp4,.jpg,.jpeg,.png" class="qb-edit-file-control" />
                    @if($attachment)
                        <span class="qb-edit-note">Hiện tại: {{ basename($attachment) }}</span>
                    @endif
                </div>
                <div class="qb-edit-field">
                    <label for="qbEditStatus">Trạng thái câu hỏi</label>
                    <x-center.form-select id="qbEditStatus" name="trang_thai"
                        :options="[
                            ['value' => 'draft', 'label' => 'Bản nháp'],
                            ['value' => 'active', 'label' => 'Công khai'],
                            ['value' => 'archived', 'label' => 'Lưu trữ'],
                        ]"
                        :selected="(string) $currentStatus"
                        :show-placeholder="false" />
                    <span class="qb-edit-note">Chỉ câu hỏi công khai mới cần hoàn thiện đầy đủ và hiển thị cho học viên.</span>
                </div>
            </div>
        </section>

        <div class="qb-edit-actions">
            <x-center.form-button :href="route('ad.center.qbank.index')" variant="secondary">Hủy</x-center.form-button>
            <x-center.form-button type="submit" variant="primary"><i class="fa fa-save" aria-hidden="true"></i> Lưu câu hỏi</x-center.form-button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('qbEditForm');
        const options = document.getElementById('qbEditOptions');
        const pairs = document.getElementById('qbEditPairs');
        const letters = 'ABCDEFGH';

        function syncOptions() {
            if (!options) {
                return;
            }

            const rows = [...options.querySelectorAll('.qb-edit-option')];
            rows.forEach((row, index) => {
                row.querySelector('.qb-edit-option-letter').textContent = letters[index];
                row.querySelectorAll('[name^="options["]').forEach(input => {
                    input.name = input.name.replace(/options\[\d+\]/, `options[${index}]`);
                });
                const radio = row.querySelector('input[name="correct_option"]');
                if (radio) {
                    radio.value = index;
                }
            });
            const add = document.getElementById('qbEditAddOption');
            if (add) {
                add.disabled = rows.length >= letters.length;
            }
        }

        function syncCorrectOption(event) {
            if (!options) {
                return;
            }

            const selected = options.querySelector('input[name="correct_option"]:checked');
            const correctAnswer = document.getElementById('qbEditCorrectAnswer');
            const checked = [...options.querySelectorAll('input[type="checkbox"]:checked')];
            if (selected) {
                correctAnswer.value = letters[Number(selected.value)];
            }

            if (checked.length) {
                correctAnswer.value = checked.map(input =>
                    input.closest('.qb-edit-option').querySelector('.qb-edit-option-letter').textContent
                ).join(',');
            }

            if (event?.type === 'change' && !selected && !checked.length) {
                correctAnswer.value = '';
            }

            options.querySelectorAll('.qb-edit-option').forEach((row, index) => {
                const hidden = row.querySelector('input[name$="[is_correct]"]');
                if (hidden && hidden.type === 'hidden') {
                    hidden.value = selected && Number(selected.value) === index ? '1' : '0';
                }
            });
        }

        if (options) {
            options.addEventListener('change', syncCorrectOption);
            options.addEventListener('click', event => {
                const button = event.target.closest('.qb-edit-remove');
                if (!button) {
                    return;
                }

                if (options.querySelectorAll('.qb-edit-option').length <= 2) {
                    return;
                }

                button.closest('.qb-edit-option').remove();
                syncOptions();
                syncCorrectOption({ type: 'change' });
            });
            document.getElementById('qbEditAddOption')?.addEventListener('click', () => {
                const rows = options.querySelectorAll('.qb-edit-option');
                if (rows.length >= letters.length) {
                    return;
                }

                const row = rows[rows.length - 1].cloneNode(true);
                row.querySelectorAll('input').forEach(input => {
                    if (input.type === 'text' || input.type === 'hidden') {
                        input.value = '';
                    }

                    if (input.type === 'radio' || input.type === 'checkbox') {
                        input.checked = false;
                    }

                    if (input.name.endsWith('[image]')) {
                        input.remove();
                    }
                });
                row.querySelector('a')?.remove();
                options.appendChild(row);
                syncOptions();
                syncCorrectOption();
            });
            syncOptions();
            syncCorrectOption();
        }

        if (pairs) {
            function syncPairs() {
                pairs.querySelectorAll('.qb-edit-pair').forEach((row, index) => {
                    row.querySelectorAll('input').forEach(input => {
                        input.name = input.name.replace(/pairs\[\d+\]/, `pairs[${index}]`);
                    });
                });
            }
            pairs.addEventListener('click', event => {
                const button = event.target.closest('.qb-edit-remove');
                if (!button) {
                    return;
                }

                if (pairs.querySelectorAll('.qb-edit-pair').length <= 1) {
                    return;
                }

                button.closest('.qb-edit-pair').remove();
                syncPairs();
            });
            document.getElementById('qbEditAddPair')?.addEventListener('click', () => {
                const last = pairs.querySelector('.qb-edit-pair:last-child');
                if (!last) {
                    return;
                }
                const row = last.cloneNode(true);
                row.querySelectorAll('input').forEach(input => input.value = '');
                pairs.appendChild(row);
                syncPairs();
            });
        }

        form.addEventListener('submit', syncCorrectOption);
    });
</script>
@endsection
