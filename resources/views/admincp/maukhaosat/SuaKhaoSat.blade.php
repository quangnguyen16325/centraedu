@extends('admincp.ad_master')
@section('content')
    <link rel="stylesheet" href="/public/css/survey-builder.css">

    {{-- Page Header --}}
    <div class="survey-builder-header">
        <h4><i class="fa fa-edit"></i> Sửa Mẫu Khảo Sát</h4>
        <div class="breadcrumb-trail">
            <a href="/admincp"><i class="fa fa-home"></i> Trang chủ</a>
            <span class="mx-2">›</span>
            <a href="/admincp/khao-sat/danh-sach-mau">Mẫu khảo sát</a>
            <span class="mx-2">›</span>
            <span>{{ $mau->tenmau }}</span>
        </div>
    </div>

    <form method="post" action="{{route('admin.khaosat.suakhaosat.post', ['id' => $mau->id])}}" id="surveyForm">
        {{csrf_field()}}
        <input id="delete_key_input" name="delete_key" type="hidden">
        <div class="row">
            {{-- Left Column: Builder --}}
            <div class="col-lg-7 col-md-12">

                {{-- Survey Info Card --}}
                <div class="sb-card">
                    <div class="sb-card-title">
                        <i class="fa fa-info-circle"></i> Thông tin khảo sát
                    </div>
                    <div class="sb-form-group">
                        <label>Tên mẫu khảo sát <span class="required-dot">*</span></label>
                        <input id="tenmau" name="tenmau" placeholder="Nhập tên mẫu khảo sát..." type="text" required class="sb-input" value="{{$mau->tenmau}}" oninput="generateSlug(this.value)">
                    </div>
                    <div class="sb-form-group">
                        <label>Slug <span class="required-dot">*</span></label>
                        <div class="sb-slug-wrapper">
                            <input id="slug" name="slug" placeholder="tu-dong-tao-slug" type="text" required class="sb-input" value="{{$mau->slug}}" style="padding-right: 80px;">
                            <span class="slug-auto-badge" id="slugAutoBadge" onclick="toggleSlugAuto()">
                                <i class="fa fa-edit mr-1"></i> Thủ công
                            </span>
                        </div>
                    </div>
                    <div class="sb-form-group">
                        <label>Mô tả khảo sát</label>
                        <textarea id="mota" name="mota" rows="5" class="sb-input" style="min-height: 100px;">{{$mau->mota}}</textarea>
                    </div>
                </div>

                {{-- Questions Section --}}
                <div class="sb-card">
                    <div class="sb-card-title">
                        <i class="fa fa-list-ol"></i> Nội dung câu hỏi
                    </div>
                    <div class="sb-question-count">
                        <span class="count-num" id="questionCountBadge">{{ count($ds_cauhoi) }}</span> câu hỏi
                    </div>

                    <div id="noidungkhaosat" class="sb-question-list">
                        @foreach($ds_cauhoi as $key => $item)
                            <div class="sb-question-card" data-cauhoi-id="{{$item->id}}">
                                <div class="sb-question-header">
                                    <div class="sb-question-number">
                                        <span class="num-badge">{{$key + 1}}</span> Câu hỏi
                                    </div>
                                    <div class="sb-question-actions">
                                        <input type="hidden" id="quest{{$item->id}}" value="{{$item->id}}">
                                        <button type="button" class="sb-btn-delete" onclick="removeExistingQuestion(this, quest{{$item->id}})" title="Xoá câu hỏi">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="sb-question-body">
                                    <div class="question-input-wrap">
                                        <input type="hidden" name="cauhoi_id[]" value="{{$item->id}}">
                                        <input name="noidungcauhoi[]" placeholder="Nhập nội dung câu hỏi..." type="text" required value="{{$item->cauhoi}}" class="sb-question-input" oninput="updatePreview()">
                                    </div>
                                    <div class="question-type-wrap">
                                        <select name="loai[]" class="sb-type-select" onchange="updatePreview()">
                                            @foreach($ds_loai as $value)
                                                <option value="{{$value->id}}" {{$item->loai == $value->id ? "selected" : ""}}>{{$value->tenloai}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Add Question Button --}}
                    <div class="sb-add-question" id="btn_themcauhoi" onclick="addQuestion()">
                        <i class="fa fa-plus-circle"></i> Thêm câu hỏi mới
                    </div>
                </div>

                {{-- Save Bar --}}
                <div class="sb-save-bar text-center">
                    <button type="submit" class="sb-btn-save">
                        <i class="fa fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </div>

            {{-- Right Column: Live Preview --}}
            <div class="col-lg-5 col-md-12">
                <div class="sb-preview-panel">
                    <div class="sb-preview-card">
                        <div class="sb-preview-header">
                            <i class="fa fa-eye"></i> Xem trước khảo sát
                        </div>
                        <div class="sb-preview-body" id="previewBody">
                            <div class="sb-preview-empty" id="previewEmpty" style="display:none;">
                                <i class="fa fa-file-alt"></i>
                                <div>Thêm câu hỏi để xem bản xem trước</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#mota'))
            .catch(error => console.error(error));
    </script>

    <script>
        // === Question type options HTML (from server) ===
        const loaiOptionsHtml = `@foreach($ds_loai as $value)<option value="{{$value->id}}">{{$value->tenloai}}</option>@endforeach`;

        // === Delete tracking (for existing questions) ===
        let removeIds = [];
        function removeExistingQuestion(btn, element_id) {
            let deleteKey = element_id.value;
            removeIds.push(deleteKey);
            document.getElementById('delete_key_input').value = removeIds.join(',');
            const card = btn.closest('.sb-question-card');
            card.classList.add('sb-question-removing');
            setTimeout(() => {
                card.remove();
                renumberQuestions();
                updatePreview();
            }, 280);
        }

        // === Question type map for preview ===
        const typePreviewMap = {
            1: 'satisfaction-label',
            2: 'essay',
            3: 'label',
            4: 'satisfaction',
            5: 'section',
            8: 'multiple-choice'
        };

        // === Slug auto-generation ===
        let slugAutoMode = false; // Edit mode starts with manual
        function generateSlug(text) {
            if (!slugAutoMode) return;
            const slug = text
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/Đ/g, 'D')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s]+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            document.getElementById('slug').value = slug;
        }
        function toggleSlugAuto() {
            slugAutoMode = !slugAutoMode;
            const badge = document.getElementById('slugAutoBadge');
            if (slugAutoMode) {
                badge.innerHTML = '<i class="fa fa-magic mr-1"></i> Tự động';
                badge.style.background = '#e8f8f5';
                badge.style.color = '#1abc9c';
                generateSlug(document.getElementById('tenmau').value);
            } else {
                badge.innerHTML = '<i class="fa fa-edit mr-1"></i> Thủ công';
                badge.style.background = '#fff3cd';
                badge.style.color = '#856404';
            }
        }

        // === Add new question (uses different field names for backend) ===
        let questionCounter = {{ count($ds_cauhoi) }};
        function addQuestion() {
            questionCounter++;
            const card = document.createElement('div');
            card.className = 'sb-question-card';
            card.dataset.newQuestion = 'true';
            card.innerHTML = `
                <div class="sb-question-header">
                    <div class="sb-question-number">
                        <span class="num-badge">${questionCounter}</span> Câu hỏi
                    </div>
                    <div class="sb-question-actions">
                        <span style="font-size: 11px; color: #1abc9c; font-weight: 600; margin-right: 4px;">MỚI</span>
                        <button type="button" class="sb-btn-delete" onclick="removeNewQuestion(this)" title="Xoá câu hỏi">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="sb-question-body">
                    <div class="question-input-wrap">
                        <input name="noidungcauhoi_add[]" placeholder="Nhập nội dung câu hỏi..." type="text" required class="sb-question-input" oninput="updatePreview()">
                    </div>
                    <div class="question-type-wrap">
                        <select name="loai_add[]" class="sb-type-select" onchange="updatePreview()">
                            ${loaiOptionsHtml}
                        </select>
                    </div>
                </div>
            `;
            document.getElementById('noidungkhaosat').appendChild(card);
            renumberQuestions();
            updatePreview();
            card.querySelector('.sb-question-input').focus();
        }

        // === Remove new question (not tracked in delete_key) ===
        function removeNewQuestion(btn) {
            const card = btn.closest('.sb-question-card');
            card.classList.add('sb-question-removing');
            setTimeout(() => {
                card.remove();
                renumberQuestions();
                updatePreview();
            }, 280);
        }

        // === Renumber questions ===
        function renumberQuestions() {
            const cards = document.querySelectorAll('#noidungkhaosat .sb-question-card');
            cards.forEach((card, i) => {
                const badge = card.querySelector('.num-badge');
                if (badge) badge.textContent = i + 1;
            });
            const countBadge = document.getElementById('questionCountBadge');
            if (countBadge) countBadge.textContent = cards.length;
        }

        // === Preview emojis ===
        const satisfactionEmojis = ['😡', '😟', '😐', '🙂', '😍'];
        const satisfactionLabels = ['Hoàn toàn\nkhông đồng ý', 'Không\nđồng ý', 'Đồng ý\nmột phần', 'Đồng ý', 'Hoàn toàn\nđồng ý'];

        // === Live Preview ===
        function updatePreview() {
            const previewBody = document.getElementById('previewBody');
            const emptyMsg = document.getElementById('previewEmpty');
            const cards = document.querySelectorAll('#noidungkhaosat .sb-question-card');
            
            previewBody.querySelectorAll('.sb-pv-question, .sb-pv-section, .sb-pv-label').forEach(el => el.remove());
            
            if (cards.length === 0) {
                if (emptyMsg) emptyMsg.style.display = '';
                return;
            }
            if (emptyMsg) emptyMsg.style.display = 'none';

            cards.forEach((card, i) => {
                const input = card.querySelector('.sb-question-input');
                const select = card.querySelector('.sb-type-select');
                const text = input ? input.value || `Câu hỏi ${i + 1}` : `Câu hỏi ${i + 1}`;
                const typeId = select ? parseInt(select.value) : 4;
                const typeKey = typePreviewMap[typeId] || 'satisfaction';

                let el;
                switch(typeKey) {
                    case 'section':
                        el = document.createElement('div');
                        el.className = 'sb-pv-section';
                        el.innerHTML = `<i class="fa fa-chevron-right mr-1"></i> ${text}`;
                        break;
                    case 'label':
                    case 'satisfaction-label':
                        el = document.createElement('div');
                        el.className = typeKey === 'label' ? 'sb-pv-label' : 'sb-pv-question';
                        if (typeKey === 'satisfaction-label') {
                            el.innerHTML = `
                                <div class="sb-pv-question-text"><i class="fa fa-info-circle"></i> ${text}</div>
                                <div class="sb-pv-options">
                                    ${satisfactionEmojis.map((e, j) => `
                                        <div class="sb-pv-option">
                                            <div class="emoji-circle">${e}</div>
                                            <span>${satisfactionLabels[j].replace('\n', '<br>')}</span>
                                        </div>
                                    `).join('')}
                                </div>
                            `;
                        } else {
                            el.innerHTML = `<i class="fa fa-tag mr-1"></i> ${text}`;
                        }
                        break;
                    case 'essay':
                        el = document.createElement('div');
                        el.className = 'sb-pv-question';
                        el.innerHTML = `
                            <div class="sb-pv-question-text"><i class="fa fa-comment-dots"></i> ${text}</div>
                            <textarea class="sb-pv-textarea" disabled placeholder="Sinh viên nhập câu trả lời..."></textarea>
                        `;
                        break;
                    case 'satisfaction':
                        el = document.createElement('div');
                        el.className = 'sb-pv-question';
                        el.innerHTML = `
                            <div class="sb-pv-question-text"><i class="fa fa-question-circle"></i> ${text}</div>
                            <div class="sb-pv-options">
                                ${satisfactionEmojis.map((e, j) => `
                                    <div class="sb-pv-option">
                                        <div class="emoji-circle">${e}</div>
                                        <span>${satisfactionLabels[j].replace('\n', '<br>')}</span>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                        break;
                    case 'multiple-choice':
                        el = document.createElement('div');
                        el.className = 'sb-pv-question';
                        el.innerHTML = `
                            <div class="sb-pv-question-text"><i class="fa fa-list-ul"></i> ${text}</div>
                            <div style="padding-left: 8px; font-size: 12px; color: #8899aa;">
                                <div style="margin-bottom: 6px;"><i class="fa fa-circle" style="font-size:6px; margin-right:6px;"></i> Lựa chọn A</div>
                                <div style="margin-bottom: 6px;"><i class="fa fa-circle" style="font-size:6px; margin-right:6px;"></i> Lựa chọn B</div>
                                <div><i class="fa fa-circle" style="font-size:6px; margin-right:6px;"></i> Lựa chọn C</div>
                            </div>
                        `;
                        break;
                    default:
                        el = document.createElement('div');
                        el.className = 'sb-pv-question';
                        el.innerHTML = `<div class="sb-pv-question-text"><i class="fa fa-question-circle"></i> ${text}</div>`;
                }
                previewBody.appendChild(el);
            });
        }

        // Initial preview on page load
        document.addEventListener('DOMContentLoaded', () => updatePreview());
    </script>
@endsection