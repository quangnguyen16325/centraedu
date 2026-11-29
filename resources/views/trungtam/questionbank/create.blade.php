@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.qc-header{background:linear-gradient(135deg,#14b8a6,#0d9488);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px;box-shadow:0 8px 24px rgba(20,184,166,.25)}
.qc-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;margin-bottom:16px}
.qc-card h4{font-size:15px;font-weight:700;color:#1e293b;margin:0 0 16px;display:flex;align-items:center;gap:8px;border-bottom:2px solid #f1f5f9;padding-bottom:10px}
.qc-card .form-group{margin-bottom:14px}
.qc-card .form-group label{font-size:13px;font-weight:500;color:#374151;margin-bottom:4px}
.qc-card .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;transition:border-color .2s}
.qc-card .form-control:focus{border-color:#14b8a6;box-shadow:0 0 0 3px rgba(20,184,166,.1)}

.qc-type-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px;margin-top:6px}
.qc-type-card{border:2px solid #e2e8f0;border-radius:10px;padding:12px 8px;text-align:center;cursor:pointer;transition:all .2s;font-size:11px;font-weight:500;color:#64748b}
.qc-type-card:hover{border-color:#14b8a6;background:#f0fdfa}
.qc-type-card.active{border-color:#14b8a6;background:#f0fdfa;color:#0d9488;font-weight:700}
.qc-type-card .icon{font-size:24px;display:block;margin-bottom:6px}
.qc-type-card input{display:none}

.qc-diff-group{display:flex;gap:8px;margin-top:4px}
.qc-diff-radio{flex:1;padding:10px;text-align:center;border:2px solid #e2e8f0;border-radius:10px;cursor:pointer;font-size:12px;font-weight:600;transition:all .2s}
.qc-diff-radio:hover{border-color:#14b8a6}
.qc-diff-radio.active-de{border-color:#10b981;background:#d1fae5;color:#065f46}
.qc-diff-radio.active-tb{border-color:#f59e0b;background:#fef3c7;color:#92400e}
.qc-diff-radio.active-kho{border-color:#ef4444;background:#fee2e2;color:#991b1b}
.qc-diff-radio input{display:none}

.qc-answer{display:flex;align-items:center;gap:10px;margin-bottom:8px;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fafbfc;transition:border-color .2s}
.qc-answer:hover{border-color:#14b8a6}
.qc-answer.correct{border-color:#10b981;background:#f0fdf4}
.qc-answer input[type=text]{flex:1;border:none;background:transparent;font-size:13px;outline:none}
.qc-answer input[type=radio],.qc-answer input[type=checkbox]{accent-color:#10b981;width:16px;height:16px;cursor:pointer}
.qc-answer .remove-ans{color:#ef4444;cursor:pointer;font-size:12px;padding:4px}

.qc-nav{display:flex;justify-content:space-between;margin-top:16px;padding-bottom:30px}
.qc-nav .btn{border-radius:10px;padding:10px 22px;font-weight:600}
</style>

<div class="col-md-10 col-md-offset-1 center-management-responsive">
    <div class="qc-header">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
                <h3 style="margin:0 0 4px;font-weight:700"><i class="fa fa-plus-circle"></i> Thêm câu hỏi mới</h3>
                <p style="margin:0;opacity:.75;font-size:13px">Ngân hàng câu hỏi đơn</p>
            </div>
            <a href="/admincp/center/ngan-hang-cau-hoi" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:none;border-radius:10px">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger" style="border-radius:10px">@foreach($errors->all() as $e)<div>⚠ {{ $e }}</div>@endforeach</div>
    @endif

    <form action="/admincp/center/ngan-hang-cau-hoi/them" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="qc-card">
            <h4><i class="fa fa-list-ul" style="color:#14b8a6"></i> Chọn loại câu hỏi</h4>
            <div class="qc-type-grid">
                <label class="qc-type-card active" onclick="switchType('tu_luan_dai')">
                    <input type="radio" name="loai" value="tu_luan_dai" checked>
                    <span class="icon">📝</span>Tự luận dài
                </label>
                <label class="qc-type-card" onclick="switchType('tu_luan_ngan')">
                    <input type="radio" name="loai" value="tu_luan_ngan">
                    <span class="icon">✏️</span>Tự luận ngắn
                </label>
                <label class="qc-type-card" onclick="switchType('trac_nghiem')">
                    <input type="radio" name="loai" value="trac_nghiem">
                    <span class="icon">🔘</span>Một đáp án đúng
                </label>
                <label class="qc-type-card" onclick="switchType('nhieu_dap_an')">
                    <input type="radio" name="loai" value="nhieu_dap_an">
                    <span class="icon">☑️</span>Nhiều đáp án đúng
                </label>
                <label class="qc-type-card" onclick="switchType('noi_cap')">
                    <input type="radio" name="loai" value="noi_cap">
                    <span class="icon">🔗</span>Nối cặp
                </label>
            </div>
        </div>

        <div class="qc-card">
            <h4><i class="fa fa-edit" style="color:#14b8a6"></i> Nội dung câu hỏi</h4>
            <div class="form-group">
                <label>Câu hỏi <span style="color:#ef4444">*</span></label>
                <textarea name="noi_dung" class="form-control" rows="4" required placeholder="Nhập nội dung câu hỏi...">{{ old('noi_dung') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Giải thích đáp án</label>
                        <textarea name="giai_thich" class="form-control" rows="2" placeholder="Giải thích tại sao đáp án đúng...">{{ old('giai_thich') }}</textarea>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Môn học</label>
                        <select name="monhoc_id" class="form-control">
                            <option value="">-- Chọn --</option>
                            @foreach($subjects as $s)
                            <option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>File đính kèm</label>
                        <input type="file" name="file" class="form-control" accept=".jpg,.png,.mp3,.mp4,.pdf">
                        <div style="font-size:10px;color:#94a3b8;margin-top:2px">jpg, png, mp3, mp4, pdf</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-card">
            <h4><i class="fa fa-bar-chart" style="color:#14b8a6"></i> Độ khó</h4>
            <div class="qc-diff-group">
                <label class="qc-diff-radio" onclick="setDiff(this,'de')">
                    <input type="radio" name="do_kho" value="de"> 🟢 Dễ
                </label>
                <label class="qc-diff-radio active-tb" onclick="setDiff(this,'tb')">
                    <input type="radio" name="do_kho" value="trung_binh" checked> 🟡 Trung bình
                </label>
                <label class="qc-diff-radio" onclick="setDiff(this,'kho')">
                    <input type="radio" name="do_kho" value="kho"> 🔴 Khó
                </label>
            </div>
        </div>

        <div class="qc-card" id="answerSection" style="display:none">
            <h4><i class="fa fa-check-circle" style="color:#14b8a6"></i> Đáp án <span id="answerHint" style="font-size:11px;color:#94a3b8;font-weight:400;margin-left:8px">(Chọn đáp án đúng bằng radio)</span></h4>
            
            <div id="answersContainer">
                <div class="qc-answer" data-idx="0">
                    <input type="radio" name="dap_an_dung" value="0" title="Đáp án đúng">
                    <span style="font-weight:700;color:#14b8a6;width:20px">A</span>
                    <input type="text" name="answers[]" placeholder="Nhập đáp án A...">
                    <span class="remove-ans" onclick="removeAnswer(this)" title="Xóa">✕</span>
                </div>
                <div class="qc-answer" data-idx="1">
                    <input type="radio" name="dap_an_dung" value="1" title="Đáp án đúng">
                    <span style="font-weight:700;color:#14b8a6;width:20px">B</span>
                    <input type="text" name="answers[]" placeholder="Nhập đáp án B...">
                    <span class="remove-ans" onclick="removeAnswer(this)" title="Xóa">✕</span>
                </div>
                <div class="qc-answer" data-idx="2">
                    <input type="radio" name="dap_an_dung" value="2" title="Đáp án đúng">
                    <span style="font-weight:700;color:#14b8a6;width:20px">C</span>
                    <input type="text" name="answers[]" placeholder="Nhập đáp án C...">
                    <span class="remove-ans" onclick="removeAnswer(this)" title="Xóa">✕</span>
                </div>
                <div class="qc-answer" data-idx="3">
                    <input type="radio" name="dap_an_dung" value="3" title="Đáp án đúng">
                    <span style="font-weight:700;color:#14b8a6;width:20px">D</span>
                    <input type="text" name="answers[]" placeholder="Nhập đáp án D...">
                    <span class="remove-ans" onclick="removeAnswer(this)" title="Xóa">✕</span>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-default" style="border-radius:8px;margin-top:8px" onclick="addAnswer()">
                <i class="fa fa-plus"></i> Thêm đáp án
            </button>
        </div>

        <div class="qc-card" id="matchingSection" style="display:none">
            <h4><i class="fa fa-link" style="color:#14b8a6"></i> Nối cặp <span style="font-size:11px;color:#94a3b8;font-weight:400;margin-left:8px">(Nhập vế trái → vế phải)</span></h4>
            <div id="matchingContainer">
                <div class="qc-answer" data-pair="0">
                    <span style="font-weight:700;color:#14b8a6;width:20px">1</span>
                    <input type="text" name="match_left[]" placeholder="Vế trái..." style="flex:1">
                    <span style="font-size:16px;color:#94a3b8">→</span>
                    <input type="text" name="match_right[]" placeholder="Vế phải..." style="flex:1">
                    <span class="remove-ans" onclick="removeMatchPair(this)" title="Xóa">✕</span>
                </div>
                <div class="qc-answer" data-pair="1">
                    <span style="font-weight:700;color:#14b8a6;width:20px">2</span>
                    <input type="text" name="match_left[]" placeholder="Vế trái..." style="flex:1">
                    <span style="font-size:16px;color:#94a3b8">→</span>
                    <input type="text" name="match_right[]" placeholder="Vế phải..." style="flex:1">
                    <span class="remove-ans" onclick="removeMatchPair(this)" title="Xóa">✕</span>
                </div>
                <div class="qc-answer" data-pair="2">
                    <span style="font-weight:700;color:#14b8a6;width:20px">3</span>
                    <input type="text" name="match_left[]" placeholder="Vế trái..." style="flex:1">
                    <span style="font-size:16px;color:#94a3b8">→</span>
                    <input type="text" name="match_right[]" placeholder="Vế phải..." style="flex:1">
                    <span class="remove-ans" onclick="removeMatchPair(this)" title="Xóa">✕</span>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-default" style="border-radius:8px;margin-top:8px" onclick="addMatchPair()">
                <i class="fa fa-plus"></i> Thêm cặp
            </button>
        </div>

        <div class="qc-card">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="is_active" class="form-control">
                            <option value="1">✅ Hoạt động</option>
                            <option value="0">⛔ Khóa</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Quyền truy cập</label>
                        <select name="access" class="form-control">
                            <option value="public">🌐 Công khai</option>
                            <option value="private">🔒 Riêng tư</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-nav">
            <a href="/admincp/center/ngan-hang-cau-hoi" class="btn btn-default">Hủy</a>
            <button type="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#14b8a6,#0d9488);border:none">
                <i class="fa fa-save"></i> Lưu câu hỏi
            </button>
        </div>
    </form>
</div>

<script>
let answerIdx = 4;
const letters = 'ABCDEFGHIJKLMNOP';

function switchType(type) {
    document.querySelectorAll('.qc-type-card').forEach(function(c) { c.classList.remove('active'); });
    event.currentTarget.classList.add('active');

    const ansSection = document.getElementById('answerSection');
    const matchSection = document.getElementById('matchingSection');
    const hint = document.getElementById('answerHint');

    if (type === 'tu_luan_dai' || type === 'tu_luan_ngan') {
        ansSection.style.display = 'none';
        matchSection.style.display = 'none';
    } else if (type === 'noi_cap') {
        ansSection.style.display = 'none';
        matchSection.style.display = '';
    } else {
        ansSection.style.display = '';
        matchSection.style.display = 'none';
    }

    if (type === 'nhieu_dap_an') {
        hint.textContent = '(Chọn nhiều đáp án đúng bằng checkbox)';
        document.querySelectorAll('#answersContainer input[type=radio]').forEach(function(r) {
            const cb = document.createElement('input');
            cb.type = 'checkbox'; cb.name = 'dap_an_dung[]'; cb.value = r.value;
            cb.style.cssText = 'accent-color:#10b981;width:16px;height:16px;cursor:pointer';
            r.replaceWith(cb);
        });
    } else if (type === 'trac_nghiem') {
        hint.textContent = '(Chọn đáp án đúng bằng radio)';
        document.querySelectorAll('#answersContainer input[type=checkbox]').forEach(function(cb) {
            const r = document.createElement('input');
            r.type = 'radio'; r.name = 'dap_an_dung'; r.value = cb.value;
            r.style.cssText = 'accent-color:#10b981;width:16px;height:16px;cursor:pointer';
            cb.replaceWith(r);
        });
    }
}

let matchPairIdx = 3;
function addMatchPair() {
    const container = document.getElementById('matchingContainer');
    const div = document.createElement('div');
    div.className = 'qc-answer';
    div.dataset.pair = matchPairIdx;
    div.innerHTML = '<span style="font-weight:700;color:#14b8a6;width:20px">' + (matchPairIdx + 1) + '</span>' +
        '<input type="text" name="match_left[]" placeholder="Vế trái..." style="flex:1">' +
        '<span style="font-size:16px;color:#94a3b8">→</span>' +
        '<input type="text" name="match_right[]" placeholder="Vế phải..." style="flex:1">' +
        '<span class="remove-ans" onclick="removeMatchPair(this)" title="Xóa">✕</span>';
    container.appendChild(div);
    matchPairIdx++;
}
function removeMatchPair(el) {
    const pairs = document.querySelectorAll('#matchingContainer .qc-answer');
    if (pairs.length <= 2) return alert('Cần ít nhất 2 cặp');
    el.closest('.qc-answer').remove();
    // reindex
    document.querySelectorAll('#matchingContainer .qc-answer').forEach(function(p, i) {
        p.querySelector('span[style*="font-weight"]').textContent = (i + 1);
    });
}

function addAnswer() {
    const container = document.getElementById('answersContainer');
    const isMulti = document.querySelector('input[name=loai]:checked').value === 'nhieu_dap_an';
    const letter = letters[answerIdx] || (answerIdx + 1);
    const inputType = isMulti ? 'checkbox' : 'radio';
    const inputName = isMulti ? 'dap_an_dung[]' : 'dap_an_dung';

    const div = document.createElement('div');
    div.className = 'qc-answer';
    div.dataset.idx = answerIdx;
    div.innerHTML = '<input type="' + inputType + '" name="' + inputName + '" value="' + answerIdx + '" style="accent-color:#10b981;width:16px;height:16px;cursor:pointer">' +
        '<span style="font-weight:700;color:#14b8a6;width:20px">' + letter + '</span>' +
        '<input type="text" name="answers[]" placeholder="Nhập đáp án ' + letter + '...">' +
        '<span class="remove-ans" onclick="removeAnswer(this)" title="Xóa">✕</span>';
    container.appendChild(div);
    answerIdx++;
}

function removeAnswer(el) {
    const answers = document.querySelectorAll('#answersContainer .qc-answer');
    if (answers.length <= 2) return alert('Cần ít nhất 2 đáp án');
    el.closest('.qc-answer').remove();
    reindexAnswers();
}

function reindexAnswers() {
    document.querySelectorAll('#answersContainer .qc-answer').forEach(function(ans, i) {
        ans.dataset.idx = i;
        const letter = letters[i] || (i + 1);
        ans.querySelector('span[style*="font-weight"]').textContent = letter;
        const sel = ans.querySelector('input[type=radio],input[type=checkbox]');
        if (sel) sel.value = i;
    });
}

function setDiff(el, level) {
    document.querySelectorAll('.qc-diff-radio').forEach(function(r) {
        r.className = 'qc-diff-radio';
    });
    el.classList.add('active-' + level);
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action*="/ngan-hang-cau-hoi"]');
    
    if (form) {
        form.addEventListener('submit', function() {
            try {
                if (window.BroadcastChannel) {
                    const bc = new BroadcastChannel('vku_data_updates');
                    bc.postMessage({ type: 'item_updated', timestamp: Date.now() });
                }
                
                localStorage.setItem('vku_item_updated', Date.now().toString());
            } catch(err) {}
        });
    }
});
</script>
@endsection
