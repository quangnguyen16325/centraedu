@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Thêm mẫu khảo sát')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    :root {--sky:var(--primary-color, #1E3A8A);--sky-light:var(--primary-light, #3B82F6);--border:#dadce0;--text-dark:#202124;--text-mid:#5f6368;--gray-bg:#f5f5f5;--white:#fff;--shadow:0 2px 6px rgba(0,0,0,.12), 0 1px 2px rgba(0,0,0,.08);--focus-ring:0 0 0 3px rgba(100,116,139,.15);}
    * { font-family:'Inter',sans-serif; box-sizing:border-box; }
    body { background:var(--gray-bg) !important; }
    .sv-page-header{background:linear-gradient(135deg,var(--primary-dark, #172554),var(--primary-color, #1E3A8A));padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:relative;top:auto;z-index:1;box-shadow:0 4px 14px rgba(var(--primary-rgb, 30, 58, 138),.2);}
    .sv-page-header h2{color:#fff;margin:0;font-size:18px;font-weight:700;}
    .sv-btn-back {color: #fff;text-decoration: none;font-size: 13px;display: flex;align-items: center;gap: 6px;opacity: .85;transition: opacity .15s;}
    .sv-btn-back:hover { opacity: 1; color: #fff; text-decoration: none; }
    .sv-btn-submit{background:#fff;color:var(--sky);border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;}
    .sv-btn-submit:hover{background:#f0f9ff;transform:translateY(-1px);}
    .sv-wrapper{max-width:860px;margin:16px auto 0;padding:0 16px 0;}
    .sv-card{background:var(--white);border-radius:12px;box-shadow:var(--shadow);margin-bottom:16px;overflow:hidden;}
    .sv-form-header{border-top:8px solid var(--sky);}
    .sv-form-header-body{padding:24px 28px;}
    .sv-brand-row {display: flex;align-items: flex-start;gap: 20px;margin-bottom: 20px;padding-bottom: 16px;border-bottom: 1px solid var(--border);}
    .sv-brand-logo {width: 52px;height: 52px;background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));border-radius: 10px;display: flex;align-items: center;justify-content: center;flex-shrink: 0;}
    .sv-brand-logo i { color: #fff; font-size: 22px; }
    .sv-brand-title {flex: 1;text-align: center;}
    .sv-brand-title h3 {font-size: 22px;font-weight: 700;color: var(--text-dark);margin: 0 0 4px;font-family: 'Inter', sans-serif;text-transform: uppercase;letter-spacing: .5px;}
    .sv-brand-title p {font-size: 12px;color: var(--text-mid);margin: 0;font-style: italic;}
    .sv-brand-meta {text-align: right;font-size: 11px;color: var(--text-mid);line-height: 1.7;flex-shrink: 0;}
    .sv-field-group{margin-bottom:14px;}
    .sv-field-group label{display:block;font-size:12px;font-weight:600;color:var(--text-mid);margin-bottom:5px;text-transform:uppercase;letter-spacing:.5px;}
    .sv-input,.sv-select,.sv-textarea{width:100%;border:1.5px solid var(--border);border-radius:8px;padding:9px 12px;font-size:14px;color:var(--text-dark);background:#fff;transition:border-color .2s,box-shadow .2s;font-family:'Inter',sans-serif;box-sizing:border-box;}
    .sv-input:focus,.sv-select:focus,.sv-textarea:focus{outline:none;border-color:#64748b;box-shadow:var(--focus-ring);}
    .sv-input.is-invalid,.sv-select.is-invalid,.sv-textarea.is-invalid{border-color:#e53e3e;}
    .sv-textarea{resize:vertical;min-height:72px;}
    .sv-row-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
    .sv-err-msg{font-size:11px;color:#e53e3e;margin-top:4px;display:none;}
    .sv-err-msg.show{display:block;}
    .sv-question-card{border:1px solid #e2e8f0;border-left:4px solid #cbd5e1;border-radius:12px;background:#fff;box-shadow:var(--shadow);margin-bottom:14px;transition:box-shadow .2s,border-color .2s;position:relative;z-index:1;}
    .sv-question-card:hover{box-shadow:0 4px 16px rgba(15,23,42,.08);border-left-color:#94a3b8;}
    .sv-question-card:has(.sq-type-picker.is-open){z-index:50;}
    .sq-header{display:flex;align-items:center;gap:12px;padding:16px 18px 12px;}
    .sq-index{flex-shrink:0;width:28px;height:28px;border-radius:8px;background:#f1f5f9;color:#475569;font-size:13px;font-weight:700;display:flex;align-items:center;justify-content:center;}
    .sq-title-input{flex:1;border:none;border-bottom:2px solid var(--border);border-radius:0;padding:6px 4px;font-size:14px;font-weight:500;color:var(--text-dark);background:transparent;font-family:'Inter',sans-serif;transition:border-color .2s;outline:none;}
    .sq-title-input:focus{border-bottom-color:#64748b;}
    .sq-title-input.is-invalid{border-bottom-color:#e53e3e;}
    .sq-type-select{flex-shrink:0;width:170px;border:1.5px solid var(--border);border-radius:8px;padding:6px 10px;font-size:12px;font-family:'Inter',sans-serif;color:var(--text-dark);cursor:pointer;transition:border-color .2s;outline:none;background:#fff;}
    .sq-type-select:focus{border-color:#64748b;}
    .sq-options{padding:0 18px 12px 58px;}
    .sq-option-row{display:flex;align-items:center;gap:8px;margin-bottom:8px;}
    .sq-option-row .sq-opt-icon{flex-shrink:0;color:#94a3b8;font-size:16px;width:18px;text-align:center;}
    .sq-option-row input[type="text"]{flex:1;border:none;border-bottom:1.5px solid var(--border);padding:5px 4px;font-size:13px;font-family:'Inter',sans-serif;color:var(--text-dark);background:transparent;outline:none;transition:border-color .2s;}
    .sq-option-row input[type="text"]:focus{border-bottom-color:#64748b;}
    .sq-option-del{flex-shrink:0;background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:2px 5px;border-radius:4px;transition:color .15s,background .15s;}
    .sq-option-del:hover{color:#e11d48;background:#fef2f2;}
    .sq-add-option{display:flex;align-items:center;gap:8px;margin-top:4px;}
    .sq-add-option-btn{background:none;border:none;color:var(--text-mid);font-size:13px;cursor:pointer;padding:4px 8px;border-radius:6px;transition:all .15s;font-family:'Inter',sans-serif;display:flex;align-items:center;gap:5px;}
    .sq-add-option-btn:hover{background:#f1f5f9;color:#334155;}
    .sq-text-placeholder{border-bottom:1.5px dashed var(--border);padding:6px 4px;font-size:13px;color:#94a3b8;font-style:italic;font-family:'Inter',sans-serif;}
    .sq-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-top:1px solid #f1f5f9;background:#fafbfc;border-radius:0 0 12px 12px;}
    .sq-del-btn{background:#fff;border:1px solid #fecaca;color:#e11d48;font-size:12.5px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;transition:all .15s;font-family:'Inter',sans-serif;line-height:1;}
    .sq-del-btn:hover{background:#fef2f2;border-color:#fca5a5;}
    .sq-required-label{display:inline-flex;align-items:center;gap:7px;font-size:12.5px;font-weight:600;color:var(--text-mid);cursor:pointer;user-select:none;font-family:'Inter',sans-serif;background:#fff;border:1px solid var(--border);padding:6px 12px;border-radius:8px;transition:all .15s;line-height:1;}
    .sq-required-label:has(input:checked){background:#fff1f2;border-color:#fecdd3;color:#be123c;}
    .sq-required-label input[type="checkbox"]{width:14px;height:14px;accent-color:#e11d48;cursor:pointer;margin:0;}
    .sv-add-q-btn{display:flex;align-items:center;gap:8px;margin:4px 0 20px;padding:12px 20px;background:#fff;border:2px dashed #cbd5e1;border-radius:10px;color:#475569;font-size:14px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;transition:all .2s;width:100%;justify-content:center;}
    .sv-add-q-btn:hover{background:#f8fafc;border-color:#94a3b8;border-style:solid;color:#334155;transform:translateY(-1px);}
    .sv-footer-card{background:#fff;border-radius:12px;box-shadow:var(--shadow);padding:14px 20px;text-align:center;color:var(--sky);font-size:14.5px;font-weight:600;font-family:'Inter',sans-serif;font-style:italic;margin-bottom:0 !important;}
    .sq-err{font-size:11px;color:#e53e3e;padding:2px 56px 6px;display:none;}
    .sq-err.show{display:block;}
    .sv-toast{position:fixed;bottom:28px;right:28px;display:flex;align-items:center;gap:10px;background:#fff;color:#1e293b;padding:12px 18px;border-radius:10px;border:1px solid #e2e8f0;border-left:4px solid #e11d48;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(15,23,42,.12);z-index:9999;transform:translateY(60px);opacity:0;transition:all .3s;}
    .sv-toast.show{transform:translateY(0);opacity:1;}
    .sv-toast::before{content:'\f071';font-family:FontAwesome;color:#e11d48;font-size:15px;}

    /* Loại bỏ khoảng trống thừa ở đáy chỉ riêng trang này */
    body:has(.survey-form-page) .right_col,
    .right_col:has(.survey-form-page) {
        min-height: auto !important;
        padding-bottom: 10px !important;
    }
    body:has(.survey-form-page) footer,
    .right_col:has(.survey-form-page) + footer,
    .right_col:has(.survey-form-page) ~ footer {
        margin-top: 0 !important;
        padding: 8px 16px !important;
    }

    /* Live Preview Styles */
    .sv-preview-section{background:#fff;border-radius:12px;box-shadow:var(--shadow);margin-bottom:20px;border:1px solid #cbd5e1;overflow:hidden;}
    .sv-preview-bar{background:#f8fafc;padding:12px 20px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
    .sv-preview-bar-title{display:flex;align-items:center;gap:8px;font-weight:700;font-size:14px;color:#1e293b;}
    .sv-preview-badge{background:#e0e7ff;color:#3730a3;font-size:11px;font-weight:600;padding:3px 8px;border-radius:6px;}
    .sv-preview-canvas{background:#f1f5f9;padding:20px;min-height:220px;}

    /* Style: Google Form */
    .gf-container{max-width:760px;margin:0 auto;display:flex;flex-direction:column;gap:14px;}
    .gf-header-card{background:#fff;border-radius:8px;border-top:9px solid #673ab7;padding:22px;box-shadow:0 1px 3px rgba(0,0,0,.1);}
    .gf-header-title{font-size:22px;font-weight:700;color:#202124;margin-bottom:8px;}
    .gf-header-desc{font-size:13px;color:#5f6368;line-height:1.6;white-space:pre-line;}
    .gf-card{background:#fff;border-radius:8px;border:1px solid #dadce0;padding:18px 20px;box-shadow:0 1px 2px rgba(0,0,0,.05);}
    .gf-q-title{font-size:14px;font-weight:600;color:#202124;margin-bottom:12px;}
    .gf-q-req{color:#d93025;margin-left:3px;}
    .gf-opt-row{display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:13px;color:#3c4043;}
    .gf-opt-bullet{width:16px;height:16px;border-radius:50%;border:2px solid #5f6368;flex-shrink:0;}
    .gf-opt-check{width:16px;height:16px;border-radius:3px;border:2px solid #5f6368;flex-shrink:0;}
    .gf-input-line{border-bottom:1px solid #dadce0;width:70%;padding-bottom:4px;font-size:13px;color:#9aa0a6;font-style:italic;}
    .gf-scale-row{display:flex;align-items:center;gap:16px;padding:8px 0;overflow-x:auto;}
    .gf-scale-item{display:flex;flex-direction:column;align-items:center;gap:6px;font-size:12px;color:#5f6368;}
    .gf-btn-submit{background:#673ab7;color:#fff;border:none;border-radius:4px;padding:8px 22px;font-size:13px;font-weight:600;width:fit-content;margin-top:6px;}

    /* Style: Phieu Dien */
    .pd-container{max-width:760px;margin:0 auto;background:#fff;border:1px solid #94a3b8;padding:28px 32px;box-shadow:0 4px 12px rgba(0,0,0,.08);color:#0f172a;}
    .pd-header{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #0f172a;padding-bottom:14px;margin-bottom:16px;}
    .pd-header-left{font-size:11px;font-weight:700;line-height:1.4;text-transform:uppercase;}
    .pd-header-right{font-size:11px;line-height:1.5;text-align:right;}
    .pd-title{text-align:center;font-size:18px;font-weight:800;text-transform:uppercase;margin:16px 0 6px;}
    .pd-desc{text-align:center;font-size:12px;font-style:italic;color:#334155;margin-bottom:18px;}
    .pd-user-info{border:1px dashed #cbd5e1;padding:10px 14px;margin-bottom:18px;font-size:12px;line-height:1.8;}
    .pd-q-item{margin-bottom:16px;font-size:13px;}
    .pd-q-title{font-weight:700;margin-bottom:6px;}
    .pd-opt-list{display:flex;flex-direction:column;gap:6px;padding-left:14px;}
    .pd-opt-item{display:flex;align-items:center;gap:8px;font-size:12.5px;}
    .pd-dotted-line{border-bottom:1px dotted #64748b;height:20px;margin:4px 0;}
    .pd-footer{display:flex;justify-content:space-between;margin-top:28px;padding-top:14px;font-size:12px;}
</style>
<link rel="stylesheet" href="{{ asset('css/center-survey.css') }}">

<div class="sv-wrapper center-management-responsive survey-page survey-form-page">
    <x-center.page-header title="Thêm mẫu khảo sát" description="Thiết lập thông tin và câu hỏi cho phiếu khảo sát." icon="fa-clipboard">
        <x-slot:actions>
            <a href="/admincp/center/khao-sat" class="center-page-header-btn"><i class="fa fa-arrow-left" aria-hidden="true"></i><span>Danh sách</span></a>
            <button type="button" class="center-page-header-btn" onclick="submitSurvey()"><i class="fa fa-save" aria-hidden="true"></i><span>Lưu khảo sát</span></button>
        </x-slot:actions>
    </x-center.page-header>

    <div class="sv-card sv-form-header survey-form-card">
        <div class="sv-form-header-body">

            <div class="sv-brand-row">
                <div class="sv-brand-logo">
                    <i class="fa fa-building"></i>
                </div>
                <div class="sv-brand-title">
                    <h3 id="form_brand_title">Phiếu khảo sát chất lượng đào tạo</h3>
                    <p id="form_brand_subtitle">Anh/Chị vui lòng cho biết đánh giá của mình về chất lượng Chương trình đào tạo</p>
                </div>
                <div class="sv-brand-meta">
                    <div>BM.06.01.ĐT</div>
                    <div>Ngày ban hành: {{ date('d/m/Y') }}</div>
                    <div>Lần ban hành/sửa đổi: 1/0</div>
                </div>
            </div>

            <div class="sv-field-group">
                <label>Tên khảo sát <span style="color:#e53e3e">*</span></label>
                <input type="text" id="sv_name" class="sv-input" placeholder="VD: Khảo sát chất lượng khóa học PHP">
                <div id="err_name" class="sv-err-msg">Vui lòng nhập tên khảo sát</div>
            </div>

            <div class="sv-field-group">
                <label>Mô tả <span style="color:#e53e3e">*</span></label>
                <textarea id="sv_desc" class="sv-textarea" placeholder="Mục đích và nội dung của khảo sát này..."></textarea>
                <div id="err_desc" class="sv-err-msg">Vui lòng nhập mô tả khảo sát</div>
            </div>

            <div class="sv-row-2">
                <div class="sv-field-group">
                    <label>Chương trình <span style="color:#e53e3e">*</span></label>
                    <x-center.form-select id="sv_program" name="survey_program" placeholder="Chọn chương trình" :options="$programSelectOptions" />
                    <div id="err_program" class="sv-err-msg">Vui lòng chọn chương trình</div>
                </div>
                <div class="sv-field-group">
                    <label>Trạng thái <span style="color:#e53e3e">*</span></label>
                    <x-center.form-select id="sv_status" name="survey_status" placeholder="Chọn trạng thái" :options="$surveyStatusSelectOptions" />
                    <div id="err_status" class="sv-err-msg">Vui lòng chọn trạng thái</div>
                </div>
            </div>

            <div class="sv-row-2">
                <div class="sv-field-group">
                    <label>Ngày bắt đầu <span style="color:#e53e3e">*</span></label>
                    <x-center.form-date id="sv_start" name="survey_start" label="Ngày bắt đầu" />
                    <div id="err_start" class="sv-err-msg">Vui lòng chọn ngày bắt đầu</div>
                </div>
                <div class="sv-field-group">
                    <label>Ngày kết thúc <span style="color:#e53e3e">*</span></label>
                    <x-center.form-date id="sv_end" name="survey_end" label="Ngày kết thúc" />
                    <div id="err_end" class="sv-err-msg">Vui lòng chọn ngày kết thúc</div>
                </div>
            </div>

            <div class="sv-field-group">
                <label>Định dạng form đánh giá <span style="color:#e53e3e">*</span></label>
                <x-center.form-select id="sv_form_style" name="survey_form_style" placeholder="Chọn định dạng form" :options="$formStyleSelectOptions" selected="google_form" />
                <div id="err_form_style" class="sv-err-msg">Vui lòng chọn định dạng form</div>
            </div>

        </div>
    </div>

    <div id="questions-container"></div>

    <button type="button" class="sv-add-q-btn" onclick="addQuestion(true)">
        <i class="fa fa-plus-circle"></i> Thêm câu hỏi
    </button>

    <!-- LIVE PREVIEW SECTION -->
    <div class="sv-preview-section" id="svPreviewBox">
        <div class="sv-preview-bar">
            <div class="sv-preview-bar-title">
                <i class="fa fa-eye" style="color:var(--sky)"></i>
                <span>Xem trước giao diện (Live Preview)</span>
                <span class="sv-preview-badge" id="previewBadge">Google Form Style</span>
            </div>
            <div style="font-size:12px;color:#64748b;">
                Tự động chuyển đổi giao diện xem trước ngay lập tức khi thay đổi định dạng
            </div>
        </div>
        <div class="sv-preview-canvas" id="previewCanvas">
            <!-- Rendered by JavaScript -->
        </div>
    </div>

    <div class="sv-footer-card">
        <i class="fa fa-heart" style="color:var(--sky-light);margin-right:6px"></i>
        Trân trọng cảm ơn!
    </div>
</div>

<form id="sv-form" method="POST" action="/admincp/center/khao-sat/them" style="display:none">
    @csrf
    <input type="hidden" name="ten" id="f_ten">
    <input type="hidden" name="mo_ta" id="f_mo_ta">
    <input type="hidden" name="program_id" id="f_program_id">
    <input type="hidden" name="trang_thai" id="f_trang_thai">
    <input type="hidden" name="form_style" id="f_form_style">
    <input type="hidden" name="ngay_bat_dau" id="f_ngay_bat_dau">
    <input type="hidden" name="ngay_ket_thuc" id="f_ngay_ket_thuc">
    <input type="hidden" name="questions_json" id="f_questions_json">
</form>

<div class="sv-toast" id="sv-toast"></div>
@endsection

@section('scripts')
<script>
    let questions = [];
    let qCounter = 0;

    const TYPE_LABELS = {
        'single_choice':   'Trắc nghiệm 1 lựa chọn',
        'multiple_choice': 'Hộp kiểm nhiều lựa chọn',
        'short_text':      'Trả lời ngắn',
        'linear_scale':    'Thang đo tuyến tính (1-5)',
    };

    const CHOICE_TYPES = ['single_choice', 'multiple_choice'];

    function getSelectedFormStyle() {
        const sel = document.getElementById('sv_form_style');
        return sel ? (sel.value || 'google_form') : 'google_form';
    }

    function addQuestion(autoScroll = true) {
        const id = ++qCounter;
        const q = {
            id,
            title: '',
            type: 'single_choice',
            required: true,
            options: ['Tùy chọn 1'],
        };

        questions.push(q);
        renderQuestion(q);
        updateLivePreview();

        if (autoScroll) {
            setTimeout(() => {
                const el = document.getElementById('q-card-' + id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 80);
        }
    }

    function removeQuestion(id) {
        if (questions.length === 1) {
            showToast('Phải có ít nhất 1 câu hỏi!');
            return;
        }

        questions = questions.filter(q => q.id !== id);
        const card = document.getElementById('q-card-' + id);

        if (card) {
            card.style.transition = 'all .25s';
            card.style.opacity = '0';
            card.style.transform = 'translateX(20px)';
            setTimeout(() => card.remove(), 250);
        }

        reindexCards();
        updateLivePreview();
    }

    function reindexCards() {
        questions.forEach((q, i) => {
            const idx = document.getElementById('q-idx-' + q.id);
            if (idx) idx.textContent = i + 1;
        });
    }

    function renderQuestion(q) {
        const container = document.getElementById('questions-container');
        const card = document.createElement('div');
        card.className = 'sv-question-card';
        card.id = 'q-card-' + q.id;
        card.innerHTML = buildQuestionHTML(q);
        card.style.opacity = '0';
        card.style.transform = 'translateY(12px)';
        container.appendChild(card);
        window.CenterFormSelect?.initialize(card);
        requestAnimationFrame(() => {
            card.style.transition = 'all .25s';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });

        setTimeout(() => {
            const ti = document.getElementById('q-title-' + q.id);
            if (ti) ti.focus();
        }, 100);
    }

    function buildQuestionHTML(q) {
        const idx = questions.findIndex(x => x.id === q.id) + 1;

        const typeOptions = Object.entries(TYPE_LABELS).map(([value, label]) =>
            `<option value="${value}"${q.type === value ? ' selected' : ''}>${label}</option>`
        ).join('');
        const typeMenuOptions = Object.entries(TYPE_LABELS).map(([value, label]) =>
            `<button type="button" class="center-form-select__option${q.type === value ? ' is-selected' : ''}" data-value="${value}" title="${label}">${label}</button>`
        ).join('');
        const typeLabel = TYPE_LABELS[q.type] || 'Chọn loại câu hỏi';

        const choiceType = CHOICE_TYPES.includes(q.type);
        let optionsHTML = '';

        if (choiceType) {
            const iconMap = {
                'single_choice': 'fa-circle-o',
                'multiple_choice': 'fa-square-o',
            };
            const icon = iconMap[q.type] || 'fa-circle-o';
            optionsHTML = q.options.map((opt, oi) => `
                <div class="sq-option-row" id="q-opt-row-${q.id}-${oi}">
                    <span class="sq-opt-icon"><i class="fa ${icon}"></i></span>
                    <input type="text" value="${escHtml(opt)}" placeholder="Tùy chọn ${oi + 1}"
                        oninput="updateOption(${q.id}, ${oi}, this.value)"
                        onkeydown="optKeydown(event, ${q.id}, ${oi})">
                    <button type="button" class="sq-option-del" onclick="removeOption(${q.id}, ${oi})" title="Xóa tùy chọn">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            `).join('');
            optionsHTML += `
                <div class="sq-add-option">
                    <button type="button" class="sq-add-option-btn" onclick="addOption(${q.id})">
                        <i class="fa fa-plus"></i> Thêm tùy chọn
                    </button>
                </div>
            `;
        } else if (q.type === 'linear_scale') {
            optionsHTML = `
                <div style="display:flex;align-items:center;gap:14px;padding:8px 0;">
                    <span style="font-size:12px;color:#64748b;">1 (Kém)</span>
                    <div style="display:flex;gap:12px;color:#cbd5e1;font-size:18px;">
                        <span style="display:inline-flex;flex-direction:column;align-items:center;font-size:12px;color:#475569;"><i class="fa fa-circle-o" style="font-size:18px;margin-bottom:3px;"></i>1</span>
                        <span style="display:inline-flex;flex-direction:column;align-items:center;font-size:12px;color:#475569;"><i class="fa fa-circle-o" style="font-size:18px;margin-bottom:3px;"></i>2</span>
                        <span style="display:inline-flex;flex-direction:column;align-items:center;font-size:12px;color:#475569;"><i class="fa fa-circle-o" style="font-size:18px;margin-bottom:3px;"></i>3</span>
                        <span style="display:inline-flex;flex-direction:column;align-items:center;font-size:12px;color:#475569;"><i class="fa fa-circle-o" style="font-size:18px;margin-bottom:3px;"></i>4</span>
                        <span style="display:inline-flex;flex-direction:column;align-items:center;font-size:12px;color:#475569;"><i class="fa fa-circle-o" style="font-size:18px;margin-bottom:3px;"></i>5</span>
                    </div>
                    <span style="font-size:12px;color:#64748b;">5 (Rất tốt)</span>
                </div>
                <div style="font-size:11.5px;color:#94a3b8;margin-top:4px;font-style:italic">Thang đo đánh giá cố định từ mức 1 đến 5</div>
            `;
        } else {
            optionsHTML = `<div class="sq-text-placeholder">Văn bản câu trả lời ngắn...</div>`;
        }

        return `
            <div class="sq-header">
                <span class="sq-index" id="q-idx-${q.id}">${idx}</span>
                <input type="text" class="sq-title-input" id="q-title-${q.id}"
                    placeholder="Nhập câu hỏi..." value="${escHtml(q.title)}"
                    oninput="updateTitle(${q.id}, this.value)">
                <div class="center-form-select sq-type-picker" data-center-form-select>
                    <select id="q-type-${q.id}" aria-label="Loại câu hỏi" onchange="changeType(${q.id}, this.value)">
                        ${typeOptions}
                    </select>
                    <button type="button" class="center-form-select__button" aria-haspopup="listbox" aria-expanded="false">
                        <span>${typeLabel}</span>
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="center-form-select__menu" role="listbox" hidden>${typeMenuOptions}</div>
                </div>
            </div>
            <div class="sq-err" id="q-err-${q.id}"></div>
            <div class="sq-options" id="q-opts-${q.id}">
                ${optionsHTML}
            </div>
            <div class="sq-footer">
                <button type="button" class="sq-del-btn" onclick="removeQuestion(${q.id})">
                    <i class="fa fa-trash"></i> Xóa
                </button>
                <label class="sq-required-label">
                    <input type="checkbox" id="q-req-${q.id}" ${q.required ? 'checked' : ''}
                        onchange="updateRequired(${q.id}, this.checked)">
                    Bắt buộc
                </label>
            </div>
        `;
    }

    function updateTitle(id, val) {
        const q = questions.find(x => x.id === id);
        if (q) q.title = val;

        const err = document.getElementById('q-err-' + id);
        const ti = document.getElementById('q-title-' + id);

        if (val.trim()) {
            if (err) { err.textContent = ''; err.classList.remove('show'); }
            if (ti) ti.classList.remove('is-invalid');
        }
        updateLivePreview();
    }

    function updateRequired(id, val) {
        const q = questions.find(x => x.id === id);
        if (q) q.required = val;
        updateLivePreview();
    }

    function changeType(id, type) {
        const q = questions.find(x => x.id === id);
        if (!q) return;

        const wasChoice = CHOICE_TYPES.includes(q.type);
        const isChoice = CHOICE_TYPES.includes(type);
        q.type = type;

        if (!wasChoice && isChoice) {
            q.options = ['Tùy chọn 1'];
        }

        const optsEl = document.getElementById('q-opts-' + id);
        if (optsEl) {
            const tmpCard = document.createElement('div');
            tmpCard.innerHTML = buildQuestionHTML(q);
            const newOpts = tmpCard.querySelector('#q-opts-' + id);
            optsEl.innerHTML = newOpts ? newOpts.innerHTML : '';
        }

        updateLivePreview();
    }

    function addOption(id) {
        const q = questions.find(x => x.id === id);
        if (!q) return;

        q.options.push('');
        reRenderOptions(q);
        setTimeout(() => {
            const inp = document.querySelector(`#q-opts-${id} .sq-option-row:last-child input`);
            if (inp) inp.focus();
        }, 60);
        updateLivePreview();
    }

    function removeOption(id, oi) {
        const q = questions.find(x => x.id === id);
        if (!q) return;
        if (q.options.length <= 1) { showToast('Phải có ít nhất 1 lựa chọn!'); return; }

        q.options.splice(oi, 1);
        reRenderOptions(q);
        updateLivePreview();
    }

    function updateOption(id, oi, val) {
        const q = questions.find(x => x.id === id);
        if (q && q.options[oi] !== undefined) {
            q.options[oi] = val;
            updateLivePreview();
        }
    }

    function reRenderOptions(q) {
        const optsEl = document.getElementById('q-opts-' + q.id);
        if (!optsEl) return;

        const tmpCard = document.createElement('div');
        tmpCard.innerHTML = buildQuestionHTML(q);
        const newOpts = tmpCard.querySelector('#q-opts-' + q.id);
        optsEl.innerHTML = newOpts ? newOpts.innerHTML : '';
    }

    function optKeydown(e, id, oi) {
        if (e.key === 'Enter') { e.preventDefault(); addOption(id); }
        if (e.key === 'Backspace' && e.target.value === '') { removeOption(id, oi); }
    }

    function updateLivePreview() {
        const style = getSelectedFormStyle();
        const badge = document.getElementById('previewBadge');
        const canvas = document.getElementById('previewCanvas');
        if (!canvas) return;

        const surveyTitle = (document.getElementById('sv_name')?.value || '').trim() || 'Tiêu đề khảo sát mẫu';
        const surveyDesc = (document.getElementById('sv_desc')?.value || '').trim() || 'Mô tả chi tiết nội dung khảo sát sẽ xuất hiện tại đây...';

        if (badge) {
            badge.textContent = style === 'phieu_dien' ? 'Phiếu điền (BM.06.01.ĐT)' : 'Google Form Style';
            badge.style.background = style === 'phieu_dien' ? '#fef3c7' : '#e0e7ff';
            badge.style.color = style === 'phieu_dien' ? '#92400e' : '#3730a3';
        }

        if (style === 'phieu_dien') {
            canvas.innerHTML = renderPhieuDienPreview(surveyTitle, surveyDesc);
        } else {
            canvas.innerHTML = renderGoogleFormPreview(surveyTitle, surveyDesc);
        }
    }

    function renderGoogleFormPreview(title, desc) {
        let qHtml = '';
        questions.forEach((q, idx) => {
            const qTitle = q.title.trim() || `Câu hỏi ${idx + 1}`;
            const reqMark = q.required ? '<span class="gf-q-req">*</span>' : '';
            let body = '';

            if (q.type === 'single_choice') {
                body = (q.options || []).map(opt => `
                    <div class="gf-opt-row">
                        <div class="gf-opt-bullet"></div>
                        <span>${escHtml(opt || 'Tùy chọn')}</span>
                    </div>
                `).join('');
            } else if (q.type === 'multiple_choice') {
                body = (q.options || []).map(opt => `
                    <div class="gf-opt-row">
                        <div class="gf-opt-check"></div>
                        <span>${escHtml(opt || 'Tùy chọn')}</span>
                    </div>
                `).join('');
            } else if (q.type === 'linear_scale') {
                body = `
                    <div class="gf-scale-row">
                        <span style="font-size:12px;color:#5f6368;">1</span>
                        ${[1, 2, 3, 4, 5].map(n => `
                            <div class="gf-scale-item">
                                <span>${n}</span>
                                <div class="gf-opt-bullet"></div>
                            </div>
                        `).join('')}
                        <span style="font-size:12px;color:#5f6368;">5</span>
                    </div>
                `;
            } else {
                body = `<div class="gf-input-line">Câu trả lời của bạn</div>`;
            }

            qHtml += `
                <div class="gf-card">
                    <div class="gf-q-title">${idx + 1}. ${escHtml(qTitle)} ${reqMark}</div>
                    ${body}
                </div>
            `;
        });

        return `
            <div class="gf-container">
                <div class="gf-header-card">
                    <div class="gf-header-title">${escHtml(title)}</div>
                    <div class="gf-header-desc">${escHtml(desc)}</div>
                </div>
                ${qHtml}
                <div style="padding-top:4px;">
                    <button type="button" class="gf-btn-submit" disabled>Gửi câu trả lời</button>
                </div>
            </div>
        `;
    }

    function renderPhieuDienPreview(title, desc) {
        let qHtml = '';
        questions.forEach((q, idx) => {
            const qTitle = q.title.trim() || `Câu hỏi ${idx + 1}`;
            const reqMark = q.required ? ' (*)' : '';
            let body = '';

            if (q.type === 'single_choice') {
                body = `
                    <div class="pd-opt-list">
                        ${(q.options || []).map((opt, i) => `
                            <div class="pd-opt-item">
                                <span>(&nbsp;&nbsp;)</span>
                                <span>${String.fromCharCode(65 + i)}. ${escHtml(opt || 'Tùy chọn')}</span>
                            </div>
                        `).join('')}
                    </div>
                `;
            } else if (q.type === 'multiple_choice') {
                body = `
                    <div class="pd-opt-list">
                        ${(q.options || []).map((opt, i) => `
                            <div class="pd-opt-item">
                                <span>[&nbsp;&nbsp;]</span>
                                <span>${String.fromCharCode(65 + i)}. ${escHtml(opt || 'Tùy chọn')}</span>
                            </div>
                        `).join('')}
                    </div>
                `;
            } else if (q.type === 'linear_scale') {
                body = `
                    <div style="margin: 6px 0 6px 14px; font-size:12px; display:flex; gap:18px;">
                        <span>Thang điểm: </span>
                        <span>[&nbsp;1&nbsp;] Rất kém</span>
                        <span>[&nbsp;2&nbsp;] Kém</span>
                        <span>[&nbsp;3&nbsp;] Trung bình</span>
                        <span>[&nbsp;4&nbsp;] Tốt</span>
                        <span>[&nbsp;5&nbsp;] Rất tốt</span>
                    </div>
                `;
            } else {
                body = `
                    <div style="padding-left:14px;">
                        <div class="pd-dotted-line"></div>
                        <div class="pd-dotted-line"></div>
                    </div>
                `;
            }

            qHtml += `
                <div class="pd-q-item">
                    <div class="pd-q-title">Câu ${idx + 1}: ${escHtml(qTitle)}${reqMark}</div>
                    ${body}
                </div>
            `;
        });

        return `
            <div class="pd-container">
                <div class="pd-header">
                    <div class="pd-header-left">
                        TRƯỜNG ĐẠI HỌC CNTT & TRUYỀN THÔNG VIỆT - HÀN<br>
                        TRUNG TÂM PHÁT TRIỂN PHẦN MỀM
                    </div>
                    <div class="pd-header-right">
                        <strong>Mã biểu mẫu: BM.06.01.ĐT</strong><br>
                        Ngày ban hành: {{ date('d/m/Y') }}<br>
                        Lần ban hành/sửa đổi: 1/0
                    </div>
                </div>
                <div class="pd-title">${escHtml(title)}</div>
                <div class="pd-desc">${escHtml(desc)}</div>
                <div class="pd-user-info">
                    <div>- Họ và tên người khảo sát: ............................................................................................</div>
                    <div>- Mã số học viên / sinh viên: ........................................... Lớp / Khóa: ...................................</div>
                    <div>- Ngày thực hiện đánh giá: ...... / ...... / 20......</div>
                </div>
                <div style="font-weight:700;margin-bottom:12px;text-decoration:underline;">NỘI DUNG ĐÁNH GIÁ:</div>
                ${qHtml}
                <div class="pd-footer">
                    <div></div>
                    <div style="text-align:center;">
                        <em>Đà Nẵng, ngày ..... tháng ..... năm 20.....</em><br>
                        <strong>Người điền phiếu khảo sát</strong><br>
                        <span style="font-size:11px;font-style:italic;">(Ký và ghi rõ họ tên)</span>
                        <div style="height:50px;"></div>
                    </div>
                </div>
            </div>
        `;
    }

    function showFieldError(fieldId, errId, msg) {
        const f = document.getElementById(fieldId);
        const e = document.getElementById(errId);
        const select = f?.closest('[data-center-form-select]');
        const date = f?.closest('.center-form-date');

        if (f) f.classList.add('is-invalid');
        select?.classList.add('is-invalid');
        date?.classList.add('is-invalid');
        if (e) { e.textContent = msg; e.classList.add('show'); }

        return false;
    }

    function clearFieldError(fieldId, errId) {
        const f = document.getElementById(fieldId);
        const e = document.getElementById(errId);
        const select = f?.closest('[data-center-form-select]');
        const date = f?.closest('.center-form-date');

        if (f) f.classList.remove('is-invalid');
        select?.classList.remove('is-invalid');
        date?.classList.remove('is-invalid');
        if (e) { e.textContent = ''; e.classList.remove('show'); }
    }

    function validateSurveyDateRange() {
        const start = document.getElementById('sv_start').value;
        const end = document.getElementById('sv_end').value;

        if (!start || !end) return true;

        clearFieldError('sv_end', 'err_end');

        if (end < start) {
            showFieldError('sv_end', 'err_end', 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu');
            showToast('Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu');
            return false;
        }

        return true;
    }

    function validateSurvey() {
        let ok = true;

        const name = document.getElementById('sv_name').value.trim();
        const desc = document.getElementById('sv_desc').value.trim();
        const program = document.getElementById('sv_program').value;
        const status = document.getElementById('sv_status').value;
        const start = document.getElementById('sv_start').value;
        const end = document.getElementById('sv_end').value;

        ['sv_name','sv_desc','sv_program','sv_status','sv_start','sv_end'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.classList.remove('is-invalid');
            el?.closest('[data-center-form-select]')?.classList.remove('is-invalid');
        });
        ['err_name','err_desc','err_program','err_status','err_start','err_end'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.textContent = ''; el.classList.remove('show'); }
        });

        if (!name) { showFieldError('sv_name','err_name','Vui lòng nhập tên khảo sát'); ok = false; }
        if (!desc) { showFieldError('sv_desc','err_desc','Vui lòng nhập mô tả khảo sát'); ok = false; }
        if (!program) { showFieldError('sv_program','err_program','Vui lòng chọn chương trình'); ok = false; }
        if (!status) { showFieldError('sv_status','err_status','Vui lòng chọn trạng thái'); ok = false; }
        if (!start) { showFieldError('sv_start','err_start','Vui lòng chọn ngày bắt đầu'); ok = false; }
        if (!end) { showFieldError('sv_end','err_end','Vui lòng chọn ngày kết thúc'); ok = false; }

        if (start && end && end < start) {
            showFieldError('sv_end','err_end','Ngày kết thúc phải >= ngày bắt đầu');
            ok = false;
        }

        questions.forEach(q => {
            const titleEl = document.getElementById('q-title-' + q.id);
            const errEl   = document.getElementById('q-err-' + q.id);
            let qOk = true;

            if (titleEl) titleEl.classList.remove('is-invalid');
            if (errEl) { errEl.textContent = ''; errEl.classList.remove('show'); }

            if (!q.title.trim()) {
                if (titleEl) titleEl.classList.add('is-invalid');
                if (errEl) { errEl.textContent = 'Vui lòng nhập nội dung câu hỏi'; errEl.classList.add('show'); }
                qOk = false;
            }

            if (CHOICE_TYPES.includes(q.type)) {
                const filled = q.options.filter(o => o.trim() !== '');
                if (filled.length < 1) {
                    if (errEl) { errEl.textContent = 'Phải có ít nhất 1 lựa chọn'; errEl.classList.add('show'); }
                    qOk = false;
                }
            }

            if (!qOk) ok = false;
        });

        if (!ok) {
            const firstErr = document.querySelector('.is-invalid, .sv-err-msg.show, .sq-err.show');
            if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            showToast('Vui lòng kiểm tra lại thông tin!');
        }

        return ok;
    }

    function submitSurvey() {
        if (!validateSurvey()) return;

        questions.forEach(q => {
            if (CHOICE_TYPES.includes(q.type)) {
                const optInputs = document.querySelectorAll(`#q-opts-${q.id} .sq-option-row input[type="text"]`);
                q.options = Array.from(optInputs).map(i => i.value);
            }
        });

        document.getElementById('f_ten').value          = document.getElementById('sv_name').value.trim();
        document.getElementById('f_mo_ta').value         = document.getElementById('sv_desc').value.trim();
        document.getElementById('f_program_id').value    = document.getElementById('sv_program').value;
        document.getElementById('f_trang_thai').value    = document.getElementById('sv_status').value;
        document.getElementById('f_form_style').value    = getSelectedFormStyle();
        document.getElementById('f_ngay_bat_dau').value  = document.getElementById('sv_start').value;
        document.getElementById('f_ngay_ket_thuc').value = document.getElementById('sv_end').value;
        document.getElementById('f_questions_json').value = JSON.stringify(questions.map((q, i) => ({
            title:    q.title.trim(),
            type:     q.type,
            required: q.required,
            options:  CHOICE_TYPES.includes(q.type) ? q.options.filter(o => o.trim()) : [],
            thu_tu:   i,
        })));

        document.getElementById('sv-form').submit();
    }

    function showToast(msg) {
        const t = document.getElementById('sv-toast');
        t.textContent = msg;
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const validationFields = [
            ['sv_name', 'err_name'],
            ['sv_desc', 'err_desc'],
            ['sv_program', 'err_program'],
            ['sv_status', 'err_status'],
            ['sv_start', 'err_start'],
            ['sv_end', 'err_end'],
        ];

        validationFields.forEach(([fieldId, errorId]) => {
            const field = document.getElementById(fieldId);
            field?.addEventListener('input', () => {
                clearFieldError(fieldId, errorId);
                updateLivePreview();
            });
            field?.addEventListener('change', () => {
                clearFieldError(fieldId, errorId);
                updateLivePreview();
            });
        });

        ['sv_start', 'sv_end'].forEach((fieldId) => {
            document.getElementById(fieldId)?.addEventListener('change', validateSurveyDateRange);
        });

        const formStyleSelect = document.getElementById('sv_form_style');
        if (formStyleSelect) {
            formStyleSelect.addEventListener('change', updateLivePreview);
        }

        function collapseBottomGap() {
            const rightCol = document.querySelector('.right_col');
            if (rightCol) {
                rightCol.style.setProperty('min-height', 'auto', 'important');
                rightCol.style.setProperty('padding-bottom', '10px', 'important');
            }
            const footer = document.querySelector('footer');
            if (footer) {
                footer.style.setProperty('margin-top', '0px', 'important');
                footer.style.setProperty('padding', '8px 16px', 'important');
            }
        }

        collapseBottomGap();
        window.addEventListener('load', collapseBottomGap);
        window.addEventListener('resize', collapseBottomGap);

        addQuestion(false);
        updateLivePreview();
    });
</script>
@endsection
