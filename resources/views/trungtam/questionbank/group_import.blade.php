@once('center-searchable-select-styles')
    <link rel="stylesheet" href="{{ asset('css/center-searchable-select.css') }}">
@endonce

<style>
.group-bank-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px;margin-bottom:16px;box-shadow:0 1px 4px rgba(15,23,42,.04)}
.group-bank-card h4{font-size:15px;font-weight:700;color:#1e293b;margin:0 0 8px;display:flex;align-items:center;gap:8px}
.group-bank-tabs{display:flex;gap:6px;border-bottom:2px solid #eef2f7;margin:8px 0 16px;overflow-x:auto}
.group-bank-tab{border:0;border-bottom:3px solid transparent;background:transparent;color:#64748b;padding:10px 14px;white-space:nowrap;font-size:13px;font-weight:700;cursor:pointer}
.group-bank-tab.active{color:#334155;border-color:#94a3b8;background:#f1f5f9;border-radius:8px 8px 0 0}
.group-bank-hint{font-size:12px;color:#64748b;margin:0 0 14px;line-height:1.5}
.group-bank-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px}
.group-bank-search{width:min(100%,360px);border:1.5px solid #dbe3ee;border-radius:9px;padding:9px 12px;font-size:13px}
.group-bank-search:focus{border-color:#94a3b8;outline:none}
.group-bank-count{margin-right:auto;font-size:12px;font-weight:700;color:var(--primary-color,#1E3A8A)}
.group-bank-list{max-height:320px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;background:#fff}
.group-source-list{max-height:560px}
.group-bank-item{display:flex;align-items:flex-start;gap:10px;padding:10px 12px;border-bottom:1px solid #f1f5f9;margin:0;cursor:pointer}
.group-bank-item:last-child{border-bottom:0}
.group-bank-item:hover{background:#f8fafc}
.group-bank-item input{margin-top:3px;accent-color:var(--primary-color,#1E3A8A)}
.group-bank-item span{color:#334155;font-size:13px;line-height:1.45;overflow-wrap:anywhere}
.group-source-card{border-bottom:1px solid #e2e8f0}
.group-source-card:last-child{border-bottom:0}
.group-source-header{display:flex;align-items:center;gap:10px;width:100%;border:0;background:#f8fafc;text-align:left;padding:12px;color:#1e293b;font-size:13px;font-weight:700;cursor:pointer}
.group-source-header:hover,.group-source-header:focus-visible{background:#f1f5f9}
.group-source-header>span{flex:1;min-width:0;overflow-wrap:anywhere}
.group-source-header small{margin-left:auto;color:#64748b;font-size:11px;font-weight:600}
.group-source-chevron{flex:0 0 auto;color:#94a3b8;font-size:12px;transition:transform .2s ease}
.group-source-header.is-open .group-source-chevron{transform:rotate(180deg)}
.group-source-body{padding:12px 16px;display:none}
.group-source-body .group-bank-item{gap:14px;padding:16px 8px}
.group-source-body .group-bank-item>input{flex:0 0 18px;width:18px;height:18px;margin:3px 0 0}
.group-source-question-content{flex:1;min-width:0}
.group-source-body .group-source-question-title{display:block;color:#1e293b;font-size:15px;font-weight:700;line-height:1.55}
.group-source-tools{display:flex;gap:8px;margin-bottom:8px}
.group-source-tools button{border:1px solid #dbe3ee;border-radius:7px;background:#fff;padding:5px 9px;color:#475569;font-size:11px;cursor:pointer}
.group-source-type{font-size:12px;color:#64748b;margin:7px 0 10px;font-weight:600}
.group-source-body .group-source-answer{display:block;width:min(100%,960px);margin-top:8px;padding:10px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#fff;color:#475569;font-size:14px;line-height:1.5}
.group-source-answer.correct{border-color:#86efac;background:#f0fdf4;color:#166534}
.group-source-answer img{display:block;max-width:220px;max-height:150px;margin-top:8px;border:1px solid #e2e8f0;border-radius:8px;object-fit:contain;background:#fff}
.group-source-answer audio{display:block;width:min(100%,440px);margin-top:8px}
.group-source-media{display:block;max-width:100%;margin:8px 0;border-radius:8px}
.group-source-media img{display:block;max-width:220px;max-height:150px;border:1px solid #e2e8f0;border-radius:8px;object-fit:contain;background:#fff}
.group-source-media audio{display:block;width:min(100%,440px)}
.group-source-media video{display:block;max-width:min(100%,440px);max-height:240px}
.group-source-media a{color:var(--primary-color,#1E3A8A)}
.group-bank-empty{padding:20px;text-align:center;color:#94a3b8;font-size:12px}
.group-bank-actions{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:12px}
.group-bank-actions button{background:var(--primary-color,#1E3A8A);border:0;border-radius:9px;color:#fff;padding:9px 15px;font-size:12px;font-weight:700;cursor:pointer}
.group-bank-actions button:disabled{opacity:.5;cursor:not-allowed}
.group-bank-status{font-size:12px;color:#64748b}
.center-ms__option{display:flex;align-items:center;gap:10px;width:100%;min-height:38px;padding:8px 12px;border-radius:8px;color:#334155;font-size:13px;font-weight:600;cursor:pointer;box-sizing:border-box}
.center-ms__option:hover,.center-ms__option:has(input:checked){background:#f1f5f9}
.center-ms__option input{flex:0 0 16px;width:16px;height:16px;margin:0;accent-color:var(--primary-color,#1E3A8A)}
.center-ms__option span{min-width:0;white-space:normal;overflow-wrap:anywhere}
.center-ms__option[hidden]{display:none!important}
@media(max-width:640px){
    .group-bank-toolbar{flex-direction:column;align-items:stretch}
    .group-bank-search{width:100%!important}
    .group-bank-actions{flex-direction:column;align-items:stretch}
    .group-bank-actions button{width:100%}
}
</style>

@php
    $isTeacherGroup = session('emailgv') && !session('emailtrungtam');
    $groupApiBase = $isTeacherGroup ? url('/gv/center/ngan-hang-cauhoi/nhom') : url('/admincp/center/nhom-cau-hoi');
    $groupBankSubjectOptions = collect($subjects ?? [])->map(function ($subject) {
        return [
            'value' => (string) $subject->id,
            'label' => $subject->ten_monhoc,
        ];
    })->values()->all();
@endphp

<div class="group-bank-card" data-target-group-id="{{ isset($group) ? (int) $group->id : '' }}">
    <h4><i class="fa fa-database" style="color:var(--primary-color,#1E3A8A)"></i> Thêm câu hỏi từ nguồn có sẵn</h4>
    <div class="group-bank-tabs" role="tablist" aria-label="Nguồn câu hỏi">
        <button type="button" id="groupBankTabBank" class="group-bank-tab active" role="tab" aria-selected="true"><i class="fa fa-database"></i> Ngân hàng câu hỏi đơn</button>
        <button type="button" id="groupBankTabGroup" class="group-bank-tab" role="tab" aria-selected="false"><i class="fa fa-object-group"></i> Nhóm câu hỏi</button>
    </div>
    <p class="group-bank-hint">Lấy câu hỏi đơn từ ngân hàng hoặc chọn câu cụ thể từ nhóm có sẵn. Câu được sao chép vào nhóm, không tự trộn khi học viên làm bài.</p>
    <div id="groupBankPanelBank" role="tabpanel">
        <div class="group-bank-toolbar">
            <input id="groupBankSearch" class="group-bank-search" type="search" placeholder="Tìm theo nội dung câu hỏi..." aria-label="Tìm câu hỏi trong ngân hàng">
            <div class="center-ss center-ms" data-center-multi-select data-count-label="môn học">
                <select id="groupBankSubjects" multiple aria-label="Tất cả môn học">
                    @foreach($groupBankSubjectOptions as $option)
                        <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                    @endforeach
                </select>
                <button type="button" class="center-ss__button" aria-haspopup="dialog" aria-expanded="false">
                    <span>Tất cả môn học</span>
                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="center-ss__menu" role="dialog" aria-label="Tất cả môn học" hidden>
                    <div class="center-ss__search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" class="center-ss__search-input" placeholder="Tìm môn học..." autocomplete="off">
                    </div>
                    <div class="center-ss__options">
                        @foreach($groupBankSubjectOptions as $option)
                            <label class="center-ms__option" data-keywords="{{ mb_strtolower($option['label']) }}" title="{{ $option['label'] }}">
                                <input type="checkbox" value="{{ $option['value'] }}">
                                <span>{{ $option['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="center-ss__empty" hidden>Không tìm thấy môn học phù hợp</div>
                </div>
            </div>
        </div>
        <div id="groupBankList" class="group-bank-list" aria-live="polite"><div class="group-bank-empty">Đang tải câu hỏi...</div></div>
    </div>
    <div id="groupBankPanelGroup" role="tabpanel" hidden>
        <div class="group-bank-toolbar">
            <input id="groupSourceSearch" class="group-bank-search" type="search" placeholder="Tìm theo tên nhóm..." aria-label="Tìm nhóm câu hỏi">
        </div>
        <div id="groupSourceList" class="group-bank-list group-source-list" aria-live="polite"><div class="group-bank-empty">Mở tab để tải nhóm câu hỏi.</div></div>
    </div>
    <div class="group-bank-actions" id="groupBankActions">
        <span id="groupBankSelectedCount" class="group-bank-count">0 câu đã chọn</span>
        <span id="groupBankStatus" class="group-bank-status">Hiển thị tối đa 20 câu gần nhất. Tìm kiếm để chọn câu khác.</span>
        <button id="groupBankAddButton" type="button" disabled><i class="fa fa-plus"></i> Thêm câu đã chọn</button>
    </div>
</div>

<script>
(function() {
    const groupApiBase = @json($groupApiBase);
    const chosen = new Map();
    const groupChosen = new Map();
    const card = document.querySelector('.group-bank-card');
    const targetGroupId = Number(card.dataset.targetGroupId) || null;
    const search = document.getElementById('groupBankSearch');
    const subjectFilter = document.getElementById('groupBankSubjects');
    const list = document.getElementById('groupBankList');
    const groupSearch = document.getElementById('groupSourceSearch');
    const groupList = document.getElementById('groupSourceList');
    const bankTab = document.getElementById('groupBankTabBank');
    const groupTab = document.getElementById('groupBankTabGroup');
    const bankPanel = document.getElementById('groupBankPanelBank');
    const groupPanel = document.getElementById('groupBankPanelGroup');
    const count = document.getElementById('groupBankSelectedCount');
    const status = document.getElementById('groupBankStatus');
    const addButton = document.getElementById('groupBankAddButton');
    let timer;
    let groupTimer;
    let searchVersion = 0;
    let groupSearchVersion = 0;
    let activeTab = 'bank';
    let groupsLoaded = false;
    let adding = false;

    function closeSubjectPicker(picker) {
        picker.classList.remove('is-open', 'is-open-up');
        picker.querySelector('.center-ss__button').setAttribute('aria-expanded', 'false');
        picker.querySelector('.center-ss__menu').hidden = true;
    }

    function initializeSubjectPicker() {
        const picker = subjectFilter.closest('[data-center-multi-select]');
        const button = picker.querySelector('.center-ss__button');
        const label = button.querySelector('span');
        const menu = picker.querySelector('.center-ss__menu');
        const searchInput = picker.querySelector('.center-ss__search-input');
        const options = Array.from(picker.querySelectorAll('.center-ms__option'));
        const empty = picker.querySelector('.center-ss__empty');
        const placeholder = label.textContent;

        function sync() {
            const selected = Array.from(subjectFilter.selectedOptions);
            label.textContent = selected.length === 0
                ? placeholder
                : selected.length === 1 ? selected[0].textContent : selected.length + ' môn học đã chọn';
            options.forEach(function(option) {
                const checkbox = option.querySelector('input');
                checkbox.checked = Array.from(subjectFilter.options).some(function(subject) {
                    return subject.value === checkbox.value && subject.selected;
                });
            });
        }

        button.addEventListener('click', function() {
            if (!menu.hidden) {
                closeSubjectPicker(picker);
                return;
            }
            picker.classList.toggle('is-open-up', window.innerHeight - button.getBoundingClientRect().bottom < 280);
            picker.classList.add('is-open');
            button.setAttribute('aria-expanded', 'true');
            menu.hidden = false;
            searchInput.focus();
        });

        options.forEach(function(option) {
            option.querySelector('input').addEventListener('change', function(event) {
                const subject = Array.from(subjectFilter.options).find(function(candidate) {
                    return candidate.value === event.target.value;
                });
                if (!subject) {
                    return;
                }
                subject.selected = event.target.checked;
                sync();
                subjectFilter.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });

        searchInput.addEventListener('input', function() {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visible = 0;
            options.forEach(function(option) {
                option.hidden = !option.dataset.keywords.includes(query);
                if (!option.hidden) {
                    visible++;
                }
            });
            empty.hidden = visible !== 0;
        });
        subjectFilter.addEventListener('change', sync);
        document.addEventListener('click', function(event) {
            if (!picker.contains(event.target)) {
                closeSubjectPicker(picker);
            }
        });
        picker.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSubjectPicker(picker);
                button.focus();
            }
        });
        sync();
    }

    initializeSubjectPicker();

    function updateCount() {
        const selectedCount = activeTab === 'bank' ? chosen.size : groupChosen.size;
        count.textContent = selectedCount + ' câu đã chọn';
        addButton.disabled = selectedCount === 0 || adding;
    }

    function showMessage(container, message) {
        container.replaceChildren();
        const empty = document.createElement('div');
        empty.className = 'group-bank-empty';
        empty.textContent = message;
        container.appendChild(empty);
    }

    function plainText(value) {
        return (new DOMParser().parseFromString(String(value || ''), 'text/html').body.textContent || '').trim();
    }

    function answerOptions(item) {
        try {
            const parsed = typeof item.options_json === 'string' ? JSON.parse(item.options_json) : item.options_json;
            const options = Array.isArray(parsed) ? parsed : (Array.isArray(parsed?.options) ? parsed.options : []);
            if (options.some(function(option) { return option?.image || option?.audio; })) {
                return options;
            }
            if (Array.isArray(item.dap_an) && item.dap_an.length) {
                return item.dap_an;
            }
            return options;
        } catch (error) {
            return Array.isArray(item.dap_an) ? item.dap_an : [];
        }
    }

    function mediaUrl(value) {
        const url = String(value || '').trim();
        if (!url) {
            return '';
        }
        if (/^(https?:|\/\/|blob:|data:|\/storage\/)/i.test(url)) {
            return url;
        }
        return '/storage/' + url.replace(/^\/+/, '');
    }

    function appendMedia(content, tag, source, label) {
        const url = mediaUrl(source);
        if (!url) {
            return;
        }

        const wrapper = document.createElement('span');
        wrapper.className = 'group-source-media';
        const media = document.createElement(tag);
        if (tag === 'a') {
            media.href = url;
            media.target = '_blank';
            media.rel = 'noopener noreferrer';
            media.textContent = label;
        } else {
            media.src = url;
            if (tag === 'img') {
                media.alt = label;
            } else {
                media.controls = true;
            }
        }
        wrapper.appendChild(media);
        content.appendChild(wrapper);
    }

    function appendQuestionMedia(content, item) {
        let options = {};
        try {
            options = typeof item.options_json === 'string' ? JSON.parse(item.options_json) : (item.options_json || {});
        } catch (error) {
        }

        if (!Array.isArray(options)) {
            appendMedia(content, 'img', options.image, 'Ảnh minh họa câu hỏi');
            appendMedia(content, 'audio', options.audio || options.sample_audio, 'Audio câu hỏi');
        }

        const attachment = item.existing_file || item.media_file;
        if (!attachment || (!Array.isArray(options) && [options.image, options.audio, options.sample_audio].includes(attachment))) {
            return;
        }
        const path = String(attachment).split(/[?#]/)[0].toLowerCase();
        const tag = /\.(png|jpe?g|gif|webp)$/.test(path) ? 'img'
            : /\.(mp3|wav|ogg|m4a)$/.test(path) ? 'audio'
            : /\.(mp4|webm)$/.test(path) ? 'video' : 'a';
        appendMedia(content, tag, attachment, 'File đính kèm câu hỏi');
    }

    function appendQuestionAnswers(content, item) {
        answerOptions(item).forEach(function(answer, answerIndex) {
            if (!answer || (!answer.text && !answer.image && !answer.audio)) {
                return;
            }
            const option = document.createElement('span');
            const label = answer.label || String.fromCharCode(65 + answerIndex);
            const correctLabels = String(item.dap_an_dung || '').split(',').map(function(value) { return value.trim().toUpperCase(); });
            const correct = !!answer.is_correct || correctLabels.includes(String(label).toUpperCase());
            option.className = 'group-source-answer' + (correct ? ' correct' : '');
            option.appendChild(document.createTextNode((correct ? '✓ ' : '') + label + '. ' + plainText(answer.text)));
            if (answer.image) {
                const image = document.createElement('img');
                image.src = mediaUrl(answer.image);
                image.alt = 'Ảnh phương án ' + label;
                option.appendChild(image);
            }
            if (answer.audio) {
                const audio = document.createElement('audio');
                audio.src = mediaUrl(answer.audio);
                audio.controls = true;
                option.appendChild(audio);
            }
            content.appendChild(option);
        });
    }

    async function loadBankQuestions() {
        const version = ++searchVersion;
        const params = new URLSearchParams({ q: search.value.trim() });
        Array.from(subjectFilter.selectedOptions).forEach(function(option) {
            params.append('monhoc_ids[]', option.value);
        });
        showMessage(list, 'Đang tìm câu hỏi...');
        try {
            const response = await fetch(groupApiBase + '/search-bank-questions?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error('Không tải được câu hỏi từ ngân hàng.');
            }
            const results = await response.json();
            if (version !== searchVersion) {
                return;
            }
            list.replaceChildren();
            if (!Array.isArray(results) || !results.length) {
                showMessage(list, 'Không tìm thấy câu hỏi phù hợp.');
                return;
            }
            results.forEach(function(question) {
                const id = Number(question.id);
                const row = document.createElement('label');
                row.className = 'group-bank-item';
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.checked = chosen.has(id);
                checkbox.addEventListener('change', function() {
                    if (checkbox.checked) {
                        if (chosen.size >= 50) {
                            checkbox.checked = false;
                            status.textContent = 'Mỗi lần chỉ thêm tối đa 50 câu.';
                            return;
                        }
                        chosen.set(id, question);
                    } else {
                        chosen.delete(id);
                    }
                    updateCount();
                });
                const content = document.createElement('div');
                content.className = 'group-source-question-content';
                const title = document.createElement('span');
                title.className = 'group-source-question-title';
                title.textContent = plainText(question.noi_dung).slice(0, 180) || 'Câu hỏi #' + id;
                content.appendChild(title);
                appendQuestionMedia(content, question);
                if (['CHON_HINH_ANH', 'AUDIO_CHON_TRANH'].includes(String(question.loai || '').toUpperCase())) {
                    appendQuestionAnswers(content, question);
                }
                row.append(checkbox, content);
                list.appendChild(row);
            });
        } catch (error) {
            if (version === searchVersion) {
                showMessage(list, error.message);
            }
        }
    }

    function selectedInGroup(groupId) {
        return Array.from(groupChosen.values()).filter(function(value) { return value.groupId === groupId; }).length;
    }

    async function loadGroupItems(group, body, header) {
        showMessage(body, 'Đang tải câu hỏi...');
        try {
            const response = await fetch(groupApiBase + '/source-group/' + group.id + '/items', {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error('Không tải được câu hỏi trong nhóm.');
            }
            const items = await response.json();
            body.replaceChildren();
            if (!Array.isArray(items) || !items.length) {
                showMessage(body, 'Nhóm này chưa có câu hỏi.');
                return;
            }

            const tools = document.createElement('div');
            tools.className = 'group-source-tools';
            ['Chọn tất cả', 'Bỏ chọn'].forEach(function(label, index) {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                button.addEventListener('click', function() {
                    body.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
                        if (checkbox.checked === (index === 0)) {
                            return;
                        }
                        checkbox.checked = index === 0;
                        checkbox.dispatchEvent(new Event('change'));
                    });
                });
                tools.appendChild(button);
            });
            body.appendChild(tools);

            items.forEach(function(item, index) {
                const id = Number(item.id);
                const row = document.createElement('label');
                row.className = 'group-bank-item';
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.checked = groupChosen.has(id);
                checkbox.addEventListener('change', function() {
                    if (checkbox.checked) {
                        if (groupChosen.size >= 50) {
                            checkbox.checked = false;
                            status.textContent = 'Mỗi lần chỉ thêm tối đa 50 câu.';
                            return;
                        }
                        groupChosen.set(id, { groupId: Number(group.id), item: item });
                    } else {
                        groupChosen.delete(id);
                    }
                    header.querySelector('small').textContent = selectedInGroup(Number(group.id)) + '/' + items.length + ' đã chọn';
                    updateCount();
                });
                const content = document.createElement('div');
                content.className = 'group-source-question-content';
                const title = document.createElement('span');
                title.className = 'group-source-question-title';
                title.textContent = 'Câu ' + (index + 1) + '. ' + (plainText(item.noi_dung) || 'Chưa có nội dung');
                content.appendChild(title);
                const type = document.createElement('div');
                type.className = 'group-source-type';
                const typeLabels = {
                    CHON_MOT: 'Một đáp án', CHON_NHIEU: 'Nhiều đáp án', DUNG_SAI: 'Đúng / Sai',
                    NOI: 'Nối cặp', TL_NGAN: 'Trả lời ngắn', TL_DAI: 'Tự luận'
                };
                type.textContent = typeLabels[item.loai_cau_hoi] || item.loai_cau_hoi || 'Câu hỏi';
                content.appendChild(type);
                appendQuestionMedia(content, item);
                appendQuestionAnswers(content, item);
                row.append(checkbox, content);
                body.appendChild(row);
            });
            header.querySelector('small').textContent = selectedInGroup(Number(group.id)) + '/' + items.length + ' đã chọn';
        } catch (error) {
            delete body.dataset.loaded;
            showMessage(body, error.message);
        }
    }

    async function loadGroups() {
        const version = ++groupSearchVersion;
        showMessage(groupList, 'Đang tìm nhóm câu hỏi...');
        const params = new URLSearchParams({ q: groupSearch.value.trim() });
        if (targetGroupId) {
            params.set('except_id', targetGroupId);
        }
        try {
            const response = await fetch(groupApiBase + '/search-source-groups?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error('Không tải được danh sách nhóm.');
            }
            const groups = await response.json();
            if (version !== groupSearchVersion) {
                return;
            }
            groupList.replaceChildren();
            if (!Array.isArray(groups) || !groups.length) {
                showMessage(groupList, 'Không tìm thấy nhóm câu hỏi phù hợp.');
                return;
            }
            groups.forEach(function(group) {
                const wrapper = document.createElement('div');
                wrapper.className = 'group-source-card';
                const header = document.createElement('button');
                header.type = 'button';
                header.className = 'group-source-header';
                header.setAttribute('aria-expanded', 'false');
                const title = document.createElement('span');
                title.textContent = group.ten_nhom || 'Nhóm #' + group.id;
                const counter = document.createElement('small');
                counter.textContent = selectedInGroup(Number(group.id)) + '/' + Number(group.question_count || 0) + ' đã chọn';
                const chevron = document.createElement('i');
                chevron.className = 'fa fa-chevron-down group-source-chevron';
                chevron.setAttribute('aria-hidden', 'true');
                header.append(title, counter, chevron);
                const body = document.createElement('div');
                body.className = 'group-source-body';
                body.id = 'groupSourceItems-' + group.id;
                header.setAttribute('aria-controls', body.id);
                header.addEventListener('click', function() {
                    const opening = body.style.display !== 'block';
                    body.style.display = opening ? 'block' : 'none';
                    header.classList.toggle('is-open', opening);
                    header.setAttribute('aria-expanded', String(opening));
                    if (opening && !body.dataset.loaded) {
                        body.dataset.loaded = '1';
                        loadGroupItems(group, body, header);
                    }
                });
                wrapper.append(header, body);
                groupList.appendChild(wrapper);
            });
        } catch (error) {
            groupsLoaded = false;
            if (version === groupSearchVersion) {
                showMessage(groupList, error.message);
            }
        }
    }

    function selectTab(tab) {
        activeTab = tab;
        bankPanel.hidden = tab !== 'bank';
        groupPanel.hidden = tab !== 'group';
        bankTab.classList.toggle('active', tab === 'bank');
        groupTab.classList.toggle('active', tab === 'group');
        bankTab.setAttribute('aria-selected', tab === 'bank');
        groupTab.setAttribute('aria-selected', tab === 'group');
        status.textContent = tab === 'bank'
            ? 'Hiển thị tối đa 20 câu gần nhất. Tìm kiếm để chọn câu khác.'
            : 'Mở nhóm để xem câu con và chọn câu cần sao chép.';
        updateCount();
        if (tab === 'group' && !groupsLoaded) {
            groupsLoaded = true;
            loadGroups();
        }
    }

    search.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(loadBankQuestions, 250);
    });
    subjectFilter.addEventListener('change', loadBankQuestions);
    groupSearch.addEventListener('input', function() {
        clearTimeout(groupTimer);
        groupTimer = setTimeout(loadGroups, 250);
    });
    bankTab.addEventListener('click', function() { selectTab('bank'); });
    groupTab.addEventListener('click', function() { selectTab('group'); });

    async function requestPreview(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('#groupForm input[name="_token"]').value
            },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || 'Không thể thêm câu hỏi.');
        }
        return result.questions || [];
    }

    addButton.addEventListener('click', async function() {
        const source = activeTab;
        if (adding || (source === 'bank' ? !chosen.size : !groupChosen.size)) {
            return;
        }
        const saveButton = document.querySelector('#groupForm button[type="submit"]');
        const bankIds = source === 'bank' ? Array.from(chosen.keys()) : [];
        const groupEntries = source === 'group' ? Array.from(groupChosen.entries()) : [];
        adding = true;
        updateCount();
        if (saveButton) {
            saveButton.disabled = true;
        }
        status.textContent = 'Đang chuẩn bị câu hỏi...';
        try {
            let imported;
            if (source === 'bank') {
                imported = await requestPreview(groupApiBase + '/preview-bank-questions', { ids: bankIds });
            } else {
                const idsByGroup = new Map();
                groupEntries.forEach(function(entry) {
                    const groupId = entry[1].groupId;
                    if (!idsByGroup.has(groupId)) {
                        idsByGroup.set(groupId, []);
                    }
                    idsByGroup.get(groupId).push(entry[0]);
                });
                const responses = await Promise.all(Array.from(idsByGroup).map(function(entry) {
                    return requestPreview(groupApiBase + '/preview-group-items', {
                        source_group_id: entry[0],
                        target_group_id: targetGroupId,
                        ids: entry[1]
                    });
                }));
                const byId = new Map(responses.flat().map(function(question) {
                    return [Number(question.source_group_item_id), question];
                }));
                imported = groupEntries.map(function(entry) { return byId.get(entry[0]); }).filter(Boolean);
            }
            let added = 0;
            imported.forEach(function(question) {
                const duplicate = questions.some(function(item) {
                    return source === 'bank'
                        ? Number(item.bank_question_id) === Number(question.bank_question_id)
                        : Number(item.source_group_item_id) === Number(question.source_group_item_id);
                });
                if (duplicate) {
                    return;
                }
                questions.push(normalizeGroupQuestion(question));
                added++;
            });
            bankIds.forEach(function(id) { chosen.delete(id); });
            groupEntries.forEach(function(entry) { groupChosen.delete(entry[0]); });
            updateCount();
            if (typeof markGroupCreateDraftDirty === 'function') {
                markGroupCreateDraftDirty();
            }
            if (typeof markGroupEditDraftDirty === 'function') {
                markGroupEditDraftDirty();
            }
            renderQuestions();
            if (source === 'bank') {
                loadBankQuestions();
            } else {
                loadGroups();
            }
            status.textContent = added ? 'Đã thêm ' + added + ' câu vào nhóm. Lưu nhóm để hoàn tất.' : 'Các câu đã chọn đều có trong nhóm.';
        } catch (error) {
            status.textContent = error.message;
        } finally {
            adding = false;
            updateCount();
            if (saveButton) {
                saveButton.disabled = false;
            }
        }
    });

    document.addEventListener('DOMContentLoaded', loadBankQuestions);
})();
</script>
