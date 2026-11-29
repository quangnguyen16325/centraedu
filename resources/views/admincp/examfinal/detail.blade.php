@extends('admincp.ad_master')
@section('content')
<style>
.ef-header { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.ef-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.ef-header .sub { opacity: 0.85; font-size: 13px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
.stats-row { display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap; }
.stat-card { flex:1; min-width:120px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:14px 16px; text-align:center; }
.stat-card .val { font-size:22px; font-weight:700; display:block; margin-bottom:2px; }
.stat-card .lbl { font-size:10px; color:#64748b; text-transform:uppercase; }
.tabs-nav { display:flex; gap:0; margin-bottom:16px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; overflow:hidden; }
.tab-btn { flex:1; padding:12px 14px; text-align:center; font-weight:600; font-size:12px; cursor:pointer; border:none; background:transparent; color:#64748b; transition:all .2s; border-bottom:3px solid transparent; }
.tab-btn.active { color:#dc2626; border-bottom-color:#dc2626; background:#fef2f2; }
.tab-btn:hover { background:#f8fafc; }
.tab-content { display:none; }
.tab-content.active { display:block; }
.section-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:18px 22px; margin-bottom:12px; }
.section-card h4 { margin:0 0 12px; font-size:14px; color:#1e293b; font-weight:600; border-bottom:2px solid #dc2626; padding-bottom:6px; display:flex; justify-content:space-between; align-items:center; }
.q-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 16px; margin-bottom:8px; }
.q-card:hover { border-color:#dc2626; }
.q-text { font-size:13px; color:#1e293b; margin-bottom:6px; }
.q-meta { display:flex; gap:6px; flex-wrap:wrap; align-items:center; font-size:11px; }
.q-tag { display:inline-block; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:600; }
.q-easy { background:#d1fae5; color:#065f46; } .q-medium { background:#fef3c7; color:#92400e; } .q-hard { background:#fee2e2; color:#991b1b; }
.q-type { background:#ede9fe; color:#7c3aed; } .q-chapter { background:#dbeafe; color:#1e40af; }
.q-options { display:flex; flex-wrap:wrap; gap:6px; margin-top:6px; }
.q-opt { padding:3px 10px; border-radius:6px; font-size:12px; background:#e2e8f0; color:#475569; }
.q-opt.correct { background:#d1fae5; color:#065f46; font-weight:600; }
.add-q-form { background:#f8fafc; border-radius:10px; padding:16px; border:1px solid #e2e8f0; }
.add-q-form label { font-size:12px; font-weight:600; color:#334155; margin-bottom:4px; }
.add-q-form .form-control { border-radius:8px; font-size:13px; }
.exam-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px 18px; margin-bottom:8px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; }
.exam-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.badge-sm { padding:2px 8px; border-radius:6px; font-size:10px; font-weight:500; }
.badge-draft { background:#fef3c7; color:#92400e; } .badge-published { background:#d1fae5; color:#065f46; } .badge-closed { background:#fee2e2; color:#991b1b; }
.toast-container { position:fixed; top:20px; right:20px; z-index:9999; }
.toast-msg { padding:12px 20px; border-radius:8px; color:#fff; font-size:13px; margin-bottom:8px; animation: fadeIn 0.3s; }
.toast-success { background:#059669; } .toast-info { background:#2563eb; } .toast-danger { background:#dc2626; }
@keyframes fadeIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
/* Matrix grid */
.matrix-tbl { width:100%; border-collapse:collapse; font-size:12px; }
.matrix-tbl th, .matrix-tbl td { border:1px solid #e2e8f0; padding:6px 8px; text-align:center; }
.matrix-tbl th { background:#1e3a5f; color:#fff; font-weight:600; }
.matrix-tbl input[type=number] { width:50px; text-align:center; border:1px solid #cbd5e1; border-radius:4px; padding:2px; }
.matrix-avail { font-size:10px; color:#64748b; display:block; }
.btn-xs-act { border-radius:4px; margin-left:2px; }
</style>

<div class="col-md-12">
    <div class="ef-header">
        <a href="{{ route('ad.examfinal.index') }}" class="back-link"><i class="fa fa-arrow-left"></i> Danh sách học phần</a>
        <h2 style="margin-top:8px"><i class="fa fa-graduation-cap"></i> {{ $hocphan->tenhocphan }}</h2>
        <div class="sub">{{ $hocphan->mahocphan }} • {{ $hocphan->sotc }} tín chỉ • Ngân hàng & Đề thi kết thúc HP</div>
        <div style="margin-top:8px; display:flex; gap:4px; flex-wrap:wrap">
            <a href="{{ route('ad.examfinal.analytics', $hocphan->id) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border-radius:6px; border:1px solid rgba(255,255,255,0.3)"><i class="fa fa-bar-chart"></i> Thống kê</a>
            <a href="{{ route('ad.examfinal.essayGrading', $hocphan->id) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border-radius:6px; border:1px solid rgba(255,255,255,0.3)"><i class="fa fa-edit"></i> Chấm tự luận</a>
            <a href="{{ route('ad.examfinal.exportExcel', $hocphan->id) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border-radius:6px; border:1px solid rgba(255,255,255,0.3)"><i class="fa fa-file-excel-o"></i> Excel</a>
            <a href="{{ route('ad.examfinal.exportCsv', $hocphan->id) }}" class="btn btn-sm" style="background:rgba(255,255,255,0.2); color:#fff; border-radius:6px; border:1px solid rgba(255,255,255,0.3)"><i class="fa fa-download"></i> CSV</a>
        </div>
    </div>

    @if(session('flash_message'))
    <div class="toast-container" id="toast-flash">
        <div class="toast-msg toast-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    </div>
    <script>setTimeout(() => document.getElementById('toast-flash')?.remove(), 4000);</script>
    @endif

    <div class="stats-row">
        <div class="stat-card"><span class="val" style="color:#7c3aed">{{ $totalQ }}</span><span class="lbl">Câu hỏi NH</span></div>
        <div class="stat-card"><span class="val" style="color:#059669">{{ count($chapters) }}</span><span class="lbl">Chương</span></div>
        <div class="stat-card"><span class="val" style="color:#dc2626">{{ $exams->count() }}</span><span class="lbl">Đề thi</span></div>
        <div class="stat-card"><span class="val" style="color:#2563eb">{{ $sessions->count() }}</span><span class="lbl">Suất thi</span></div>
        <div class="stat-card"><span class="val" style="color:#0891b2">{{ count($clos) }}</span><span class="lbl">CLO</span></div>
    </div>

    <div class="tabs-nav">
        <button class="tab-btn active" onclick="switchTab('tab-bank')"><i class="fa fa-database"></i> Ngân hàng ({{ $totalQ }})</button>
        <button class="tab-btn" onclick="switchTab('tab-matrix')"><i class="fa fa-th"></i> Ma trận & Tạo đề</button>
        <button class="tab-btn" onclick="switchTab('tab-exams')"><i class="fa fa-file-text"></i> Đề thi ({{ $exams->count() }})</button>
        <button class="tab-btn" onclick="switchTab('tab-sessions')"><i class="fa fa-calendar"></i> Suất thi ({{ $sessions->count() }})</button>
    </div>

    {{-- ===== TAB 1: Ngân hàng ===== --}}
    <div id="tab-bank" class="tab-content active">
        <div class="section-card">
            <h4><span><i class="fa fa-plus-circle"></i> Thêm câu hỏi</span>
                <button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('add-form').style.display=document.getElementById('add-form').style.display==='none'?'block':'none'"><i class="fa fa-chevron-down"></i> Mở/Đóng form</button>
            </h4>
            <div id="add-form" style="display:none">
                <form method="POST" action="{{ route('ad.examfinal.storeQuestion', $hocphan->id) }}" class="add-q-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-8"><label>Nội dung câu hỏi *</label><textarea name="question_text" class="form-control" required placeholder="Nhập nội dung câu hỏi..."></textarea></div>
                        <div class="col-md-4">
                            <label>Loại</label><select name="question_type" class="form-control" onchange="toggleOptions(this.value)"><option value="multiple_choice">Trắc nghiệm</option><option value="true_false">Đúng/Sai</option><option value="essay">Tự luận</option></select>
                            <label style="margin-top:8px">Độ khó</label><select name="difficulty" class="form-control"><option value="1">1 — Dễ</option><option value="2">2 — TB</option><option value="3">3 — Khó</option></select>
                        </div>
                    </div>
                    <div class="row" style="margin-top:10px">
                        <div class="col-md-4"><label>Chương</label><select name="noidung_id" class="form-control"><option value="">— Không chọn —</option>@foreach($chapters as $ch)<option value="{{ $ch->id }}">Buổi {{ $ch->buoi }}: {{ \Illuminate\Support\Str::limit($ch->noidung_chuong ?? '', 50) }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label>CLO</label><select name="clo_id" class="form-control"><option value="">— Không chọn —</option>@foreach($clos as $clo)<option value="{{ $clo->id }}">CLO{{ $clo->stt ?? $clo->id }}: {{ \Illuminate\Support\Str::limit($clo->noi_dung ?? '', 50) }}</option>@endforeach</select></div>
                        <div class="col-md-2"><label>Điểm</label><input type="number" name="default_score" class="form-control" value="1" min="0.25" step="0.25"></div>
                    </div>
                    <div id="mcq-options" style="margin-top:10px">
                        <label>Đáp án (radio = đáp án đúng)</label>
                        <div class="row">@for($i=0;$i<4;$i++)<div class="col-md-6" style="margin-bottom:6px"><div class="input-group"><span class="input-group-addon"><input type="radio" name="correct_option" value="{{ $i }}" {{ $i===0 ? 'checked' : '' }}></span><input type="text" name="option_text[]" class="form-control" placeholder="Đáp án {{ chr(65+$i) }}"></div></div>@endfor</div>
                    </div>
                    <div id="essay-answer" style="display:none; margin-top:10px"><label>Đáp án mẫu</label><textarea name="correct_answer" class="form-control" placeholder="Đáp án mẫu..."></textarea></div>
                    <div style="margin-top:10px"><label>Giải thích</label><textarea name="explanation" class="form-control" placeholder="Giải thích (tùy chọn)..." style="min-height:50px"></textarea></div>
                    <div style="margin-top:12px; text-align:right"><button type="submit" class="btn btn-danger" style="border-radius:8px"><i class="fa fa-plus"></i> Thêm câu hỏi</button></div>
                </form>
            </div>
        </div>

        <div class="section-card">
            <h4><span><i class="fa fa-upload"></i> Import CSV</span><button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('csv-form').style.display=document.getElementById('csv-form').style.display==='none'?'block':'none'"><i class="fa fa-chevron-down"></i></button></h4>
            <div id="csv-form" style="display:none">
                <p style="font-size:11px; color:#64748b; margin-bottom:8px">Format: <code>question_text, type(MCQ/TF/essay), opt_a, opt_b, opt_c, opt_d, correct(A-D), difficulty(1-3), chapter(buổi), clo</code></p>
                <form method="POST" action="{{ route('ad.examfinal.importCsv', $hocphan->id) }}" enctype="multipart/form-data" style="display:flex; gap:8px; align-items:center">@csrf<input type="file" name="csv_file" accept=".csv" class="form-control" style="border-radius:8px; max-width:300px" required><button type="submit" class="btn btn-success" style="border-radius:8px"><i class="fa fa-upload"></i> Import</button></form>
            </div>
        </div>

        <div class="section-card">
            <h4><span><i class="fa fa-archive"></i> Import SCORM/QTI (ZIP)</span><button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('scorm-form').style.display=document.getElementById('scorm-form').style.display==='none'?'block':'none'"><i class="fa fa-chevron-down"></i></button></h4>
            <div id="scorm-form" style="display:none">
                <p style="font-size:11px; color:#64748b; margin-bottom:8px">Upload file .zip chứa IMS QTI XML (SCORM package). Hệ thống sẽ tự phân tích và import câu hỏi.</p>
                <form method="POST" action="{{ route('ad.examfinal.importScorm', $hocphan->id) }}" enctype="multipart/form-data" style="display:flex; gap:8px; align-items:center">@csrf<input type="file" name="scorm_file" accept=".zip" class="form-control" style="border-radius:8px; max-width:300px" required><button type="submit" class="btn btn-info" style="border-radius:8px"><i class="fa fa-archive"></i> Import SCORM</button></form>
            </div>
        </div>

        <div class="section-card">
            <h4><span><i class="fa fa-list"></i> Danh sách ({{ $totalQ }})</span></h4>
            @if($totalQ > 0)
            <div style="margin-bottom:10px; display:flex; gap:6px; flex-wrap:wrap; font-size:11px">
                <span class="q-tag q-easy">Dễ: {{ ($qByDifficulty[1] ?? collect())->count() }}</span>
                <span class="q-tag q-medium">TB: {{ ($qByDifficulty[2] ?? collect())->count() }}</span>
                <span class="q-tag q-hard">Khó: {{ ($qByDifficulty[3] ?? collect())->count() }}</span>
            </div>
            @endif
            @forelse($questions as $q)
            @php $opts = $q->options ? json_decode($q->options, true) : []; @endphp
            <div class="q-card">
                <div class="q-text">{!! nl2br(e($q->question_text)) !!}</div>
                @if(!empty($opts))<div class="q-options">@foreach($opts as $opt)<span class="q-opt {{ $opt['is_correct'] ? 'correct' : '' }}">{{ $opt['is_correct'] ? '✓' : '' }} {{ $opt['text'] }}</span>@endforeach</div>@endif
                <div class="q-meta" style="margin-top:6px">
                    <span class="q-tag q-type">{{ $q->question_type === 'multiple_choice' ? 'MCQ' : ($q->question_type === 'true_false' ? 'Đ/S' : 'TL') }}</span>
                    <span class="q-tag {{ $q->difficulty == 1 ? 'q-easy' : ($q->difficulty == 2 ? 'q-medium' : 'q-hard') }}">{{ $q->difficulty == 1 ? 'Dễ' : ($q->difficulty == 2 ? 'TB' : 'Khó') }}</span>
                    @if($q->buoi)<span class="q-tag q-chapter">B{{ $q->buoi }}</span>@endif
                    <span style="color:#94a3b8; font-size:10px">{{ $q->default_score }} đ</span>
                    <a href="{{ route('ad.examfinal.deleteQuestion', $q->id) }}" class="btn btn-danger btn-xs" style="border-radius:4px; margin-left:auto" onclick="return confirm('Xóa câu hỏi này?')"><i class="fa fa-trash"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center; padding:30px; color:#94a3b8"><i class="fa fa-inbox" style="font-size:28px"></i><p>Chưa có câu hỏi. Thêm thủ công hoặc import CSV.</p></div>
            @endforelse
        </div>
    </div>

    {{-- ===== TAB 2: Ma trận & Tạo đề ===== --}}
    <div id="tab-matrix" class="tab-content">
        @php
            // Build inventory map: key = "noidung_id-difficulty" => count
            $invMap = [];
            foreach ($qInventory as $inv) {
                $key = ($inv->noidung_id ?: 0) . '-' . $inv->difficulty;
                $invMap[$key] = ($invMap[$key] ?? 0) + $inv->cnt;
            }
        @endphp

        <div class="section-card">
            <h4><span><i class="fa fa-magic"></i> Tạo đề tự động từ Ma trận</span></h4>
            <p style="font-size:12px; color:#64748b; margin-bottom:12px">
                Thiết lập số câu hỏi theo <strong>Chương × Độ khó</strong>, hệ thống sẽ tự chọn ngẫu nhiên từ ngân hàng.
                Con số <span class="matrix-avail" style="display:inline">(có sẵn)</span> bên dưới cho biết số câu hiện có.
            </p>

            <form method="POST" action="{{ route('ad.examfinal.autoGenerate', $hocphan->id) }}" class="add-q-form">
                @csrf
                <div class="row" style="margin-bottom:12px">
                    <div class="col-md-4"><label>Tên đề *</label><input type="text" name="title" class="form-control" value="Đề thi KT HP {{ $hocphan->tenhocphan }} {{ date('d/m') }}" required></div>
                    <div class="col-md-2"><label>Thời gian (phút)</label><input type="number" name="duration_minutes" class="form-control" value="60"></div>
                    <div class="col-md-2"><label>Tổng điểm</label><input type="number" name="total_score" class="form-control" value="10" step="0.5"></div>
                    <div class="col-md-2"><label>Điểm đạt</label><input type="number" name="pass_score" class="form-control" value="5" step="0.5"></div>
                    <div class="col-md-2" style="padding-top:24px">
                        <label><input type="checkbox" name="shuffle_questions" value="1" checked> Trộn CH</label><br>
                        <label><input type="checkbox" name="shuffle_options" value="1" checked> Trộn ĐA</label>
                    </div>
                </div>

                <table class="matrix-tbl">
                    <thead>
                        <tr>
                            <th style="text-align:left">Chương / Nội dung</th>
                            <th style="background:#059669">Dễ (1)</th>
                            <th style="background:#d97706">TB (2)</th>
                            <th style="background:#dc2626">Khó (3)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rowIdx = 0; @endphp
                        @foreach($chapters as $ch)
                        <tr>
                            <td style="text-align:left; font-size:12px">
                                <strong>B{{ $ch->buoi }}</strong>: {{ \Illuminate\Support\Str::limit($ch->noidung_chuong ?? '', 60) }}
                            </td>
                            @for($d = 1; $d <= 3; $d++)
                            @php $avail = $invMap[($ch->id).'-'.$d] ?? 0; @endphp
                            <td>
                                <input type="hidden" name="matrix[{{ $rowIdx }}][noidung_id]" value="{{ $ch->id }}">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][clo_id]" value="">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][difficulty]" value="{{ $d }}">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][total_score]" value="0">
                                <input type="number" name="matrix[{{ $rowIdx }}][question_count]" value="0" min="0" max="{{ $avail }}" class="matrix-input" data-avail="{{ $avail }}" onchange="updateMatrixTotals()">
                                <span class="matrix-avail">{{ $avail }} có</span>
                            </td>
                            @php $rowIdx++; @endphp
                            @endfor
                        </tr>
                        @endforeach
                        {{-- Chung (no chapter) --}}
                        <tr style="background:#f1f5f9">
                            <td style="text-align:left; font-size:12px"><strong>Chung</strong> (không thuộc chương)</td>
                            @for($d = 1; $d <= 3; $d++)
                            @php $avail = $invMap['0-'.$d] ?? 0; @endphp
                            <td>
                                <input type="hidden" name="matrix[{{ $rowIdx }}][noidung_id]" value="">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][clo_id]" value="">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][difficulty]" value="{{ $d }}">
                                <input type="hidden" name="matrix[{{ $rowIdx }}][total_score]" value="0">
                                <input type="number" name="matrix[{{ $rowIdx }}][question_count]" value="0" min="0" max="{{ $avail }}" class="matrix-input" data-avail="{{ $avail }}" onchange="updateMatrixTotals()">
                                <span class="matrix-avail">{{ $avail }} có</span>
                            </td>
                            @php $rowIdx++; @endphp
                            @endfor
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="font-weight:700; background:#f8fafc">
                            <td style="text-align:right">Tổng:</td>
                            <td id="total-easy">0</td>
                            <td id="total-medium">0</td>
                            <td id="total-hard">0</td>
                        </tr>
                        <tr style="font-weight:700; background:#fef2f2">
                            <td style="text-align:right">Tổng câu hỏi:</td>
                            <td colspan="3" id="total-all" style="font-size:16px; color:#dc2626">0</td>
                        </tr>
                    </tfoot>
                </table>
                <div style="margin-top:12px; text-align:right">
                    <button type="submit" class="btn btn-danger" style="border-radius:8px" {{ $totalQ == 0 ? 'disabled' : '' }}><i class="fa fa-magic"></i> Tạo đề tự động</button>
                </div>
            </form>
        </div>

        {{-- Manual exam creation --}}
        <div class="section-card">
            <h4><span><i class="fa fa-hand-pointer-o"></i> Tạo đề thủ công (chọn câu)</span>
                <button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('manual-exam').style.display=document.getElementById('manual-exam').style.display==='none'?'block':'none'"><i class="fa fa-chevron-down"></i></button>
            </h4>
            <div id="manual-exam" style="display:none">
                <form method="POST" action="{{ route('ad.examfinal.createExam', $hocphan->id) }}" class="add-q-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4"><label>Tên đề *</label><input type="text" name="title" class="form-control" value="Đề thi KT HP {{ $hocphan->tenhocphan }}" required></div>
                        <div class="col-md-2"><label>Thời gian (phút)</label><input type="number" name="duration_minutes" class="form-control" value="60"></div>
                        <div class="col-md-2"><label>Tổng điểm</label><input type="number" name="total_score" class="form-control" value="10" step="0.5"></div>
                        <div class="col-md-2"><label>Điểm đạt</label><input type="number" name="pass_score" class="form-control" value="5" step="0.5"></div>
                        <div class="col-md-2"><label>Điểm/câu</label><input type="number" name="question_score" class="form-control" value="1" step="0.25"></div>
                    </div>
                    @if($totalQ > 0)
                    <div style="max-height:250px; overflow-y:auto; border:1px solid #e2e8f0; border-radius:8px; padding:8px; margin-top:8px">
                        @foreach($questions as $q)
                        <label style="display:flex; gap:8px; padding:3px 6px; border-bottom:1px solid #f1f5f9; cursor:pointer; font-weight:normal; font-size:11px">
                            <input type="checkbox" name="question_ids[]" value="{{ $q->id }}">
                            <span style="flex:1">{{ \Illuminate\Support\Str::limit($q->question_text, 80) }}</span>
                            <span class="q-tag {{ $q->difficulty == 1 ? 'q-easy' : ($q->difficulty == 2 ? 'q-medium' : 'q-hard') }}">{{ $q->difficulty == 1 ? 'Dễ' : ($q->difficulty == 2 ? 'TB' : 'Khó') }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div style="margin-top:4px; font-size:11px; color:#64748b">
                        <a href="#" onclick="document.querySelectorAll('#manual-exam input[type=checkbox]').forEach(c=>c.checked=true); return false;">Chọn tất cả</a> |
                        <a href="#" onclick="document.querySelectorAll('#manual-exam input[type=checkbox]').forEach(c=>c.checked=false); return false;">Bỏ chọn</a>
                    </div>
                    @endif
                    <div style="margin-top:12px; text-align:right"><button type="submit" class="btn btn-danger" style="border-radius:8px" {{ $totalQ == 0 ? 'disabled' : '' }}><i class="fa fa-plus"></i> Tạo đề thủ công</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== TAB 3: Đề thi ===== --}}
    <div id="tab-exams" class="tab-content">
        <div class="section-card">
            <h4><span><i class="fa fa-file-text"></i> Danh sách đề thi ({{ $exams->count() }})</span></h4>
            @forelse($exams as $exam)
            @php $eqc = $examQuestionCounts[$exam->id] ?? null; @endphp
            <div class="exam-card">
                <div style="flex:1">
                    <div style="font-weight:600; font-size:14px; color:#1e293b">{{ $exam->title }}</div>
                    <div style="font-size:11px; color:#64748b; margin-top:4px">
                        <span class="badge-sm badge-{{ $exam->status }}">{{ $exam->status === 'draft' ? '📝 Nháp' : ($exam->status === 'published' ? '✅ Mở' : '🔒 Đóng') }}</span>
                        • {{ $exam->duration_minutes }} phút
                        • {{ $eqc ? $eqc->cnt : 0 }} câu
                        • {{ $eqc ? $eqc->total_score : 0 }} điểm
                        • Đạt: {{ $exam->pass_score }}
                        @if($exam->shuffle_questions) • 🔀CH @endif
                        @if($exam->shuffle_options) • 🔀ĐA @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('ad.examfinal.toggleExam', $exam->id) }}" class="btn btn-warning btn-xs btn-xs-act" title="Đổi trạng thái"><i class="fa fa-refresh"></i></a>
                    <a href="{{ route('ad.examfinal.deleteExam', $exam->id) }}" class="btn btn-danger btn-xs btn-xs-act" title="Xóa đề" onclick="return confirm('Xóa đề thi này và tất cả dữ liệu liên quan?')"><i class="fa fa-trash"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center; padding:30px; color:#94a3b8"><i class="fa fa-file-text-o" style="font-size:28px"></i><p>Chưa có đề thi. Vào tab "Ma trận & Tạo đề" để tạo.</p></div>
            @endforelse
        </div>
    </div>

    {{-- ===== TAB 4: Suất thi ===== --}}
    <div id="tab-sessions" class="tab-content">
        <div class="section-card">
            <h4><span><i class="fa fa-plus-circle"></i> Tạo suất thi mới</span>
                <button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('session-form').style.display=document.getElementById('session-form').style.display==='none'?'block':'none'"><i class="fa fa-chevron-down"></i></button>
            </h4>
            <div id="session-form" style="display:{{ $exams->count() > 0 ? 'none' : 'none' }}">
                @if($exams->count() > 0)
                <form method="POST" action="{{ route('ad.examfinal.storeSession', $hocphan->id) }}" class="add-q-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <label>Đề thi *</label>
                            <select name="exam_final_id" class="form-control" required>
                                @foreach($exams as $ex)<option value="{{ $ex->id }}">{{ $ex->title }} ({{ $ex->status }})</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Lớp học phần</label>
                            <select name="lophocphan_id" class="form-control">
                                <option value="">— Tất cả LHP —</option>
                                @foreach($lhpList as $lhp)<option value="{{ $lhp->id }}">{{ $lhp->tenlop }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-2"><label>Số lượt thi</label><input type="number" name="max_attempts" class="form-control" value="1" min="1"></div>
                        <div class="col-md-2">
                            <label>Chính sách điểm</label>
                            <select name="grading_policy" class="form-control">
                                <option value="highest">Điểm cao nhất</option>
                                <option value="latest">Lần cuối</option>
                                <option value="average">Trung bình</option>
                            </select>
                        </div>
                    </div>
                    <div class="row" style="margin-top:8px">
                        <div class="col-md-3"><label>Bắt đầu *</label><input type="datetime-local" name="start_time" class="form-control" required></div>
                        <div class="col-md-3"><label>Kết thúc *</label><input type="datetime-local" name="end_time" class="form-control" required></div>
                        <div class="col-md-2"><label>Override TG (phút)</label><input type="number" name="duration_override" class="form-control" placeholder="Mặc định"></div>
                        <div class="col-md-2"><label>Địa điểm</label><input type="text" name="location" class="form-control" placeholder="VD: Phòng 301"></div>
                        <div class="col-md-2"><label>Mật khẩu</label><input type="text" name="password" class="form-control" placeholder="(tùy chọn)"></div>
                    </div>
                    <div style="margin-top:12px; text-align:right"><button type="submit" class="btn btn-danger" style="border-radius:8px"><i class="fa fa-calendar-plus-o"></i> Tạo suất thi</button></div>
                </form>
                @else
                <p style="color:#94a3b8; font-size:12px">Tạo đề thi trước rồi mới tạo suất thi.</p>
                @endif
            </div>
        </div>

        <div class="section-card">
            <h4><span><i class="fa fa-calendar"></i> Suất thi ({{ $sessions->count() }})</span></h4>
            @forelse($sessions as $session)
            <div class="exam-card">
                <div style="flex:1">
                    <div style="font-weight:600; font-size:13px; color:#1e293b">
                        {{ $session->exam_title }} <span style="font-weight:normal; color:#64748b">— {{ $session->tenlop ?? 'Tất cả LHP' }}</span>
                    </div>
                    <div style="font-size:11px; color:#64748b; margin-top:4px">
                        @php
                            $sLabel = match($session->status) { 'scheduled' => '📅 Đã lên lịch', 'open' => '✅ Đang mở', 'closed' => '🔒 Đã đóng', default => $session->status };
                            $sBadge = match($session->status) { 'open' => 'badge-published', 'closed' => 'badge-closed', default => 'badge-draft' };
                        @endphp
                        <span class="badge-sm {{ $sBadge }}">{{ $sLabel }}</span>
                        • {{ \Carbon\Carbon::parse($session->start_time)->format('d/m/Y H:i') }} → {{ \Carbon\Carbon::parse($session->end_time)->format('d/m/Y H:i') }}
                        @if($session->location) • 📍 {{ $session->location }} @endif
                        • {{ $session->max_attempts }} lượt
                        @if($session->password) • 🔑 @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('ad.examfinal.notifyStudents', $session->id) }}" class="btn btn-info btn-xs btn-xs-act" title="Gửi thông báo SV" onclick="return confirm('Gửi thông báo cho tất cả SV trong LHP?')"><i class="fa fa-bell"></i></a>
                    <a href="{{ route('ad.examfinal.toggleSession', $session->id) }}" class="btn btn-warning btn-xs btn-xs-act" title="Đổi trạng thái"><i class="fa fa-refresh"></i></a>
                    <a href="{{ route('ad.examfinal.deleteSession', $session->id) }}" class="btn btn-danger btn-xs btn-xs-act" title="Xóa" onclick="return confirm('Xóa suất thi này?')"><i class="fa fa-trash"></i></a>
                </div>
            </div>
            @empty
            <div style="text-align:center; padding:30px; color:#94a3b8"><i class="fa fa-calendar-o" style="font-size:28px"></i><p>Chưa có suất thi.</p></div>
            @endforelse
        </div>

        {{-- Khaothi Integration --}}
        <div class="section-card">
            <h4><span><i class="fa fa-link"></i> Liên kết Khảo thí — Tạo suất thi từ Lịch thi</span>
                <button class="btn btn-xs btn-default" style="border-radius:6px" onclick="document.getElementById('khaothi-section').style.display=document.getElementById('khaothi-section').style.display==='none'?'block':'none'; loadLichThi();"><i class="fa fa-chevron-down"></i></button>
            </h4>
            <div id="khaothi-section" style="display:none">
                <div id="khaothi-list" style="font-size:12px; color:#64748b">Đang tải lịch thi...</div>
                @if($exams->count() > 0)
                <form method="POST" action="{{ route('ad.examfinal.createSessionFromKhaoThi', $hocphan->id) }}" class="add-q-form" style="margin-top:10px" id="khaothi-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4"><label>Lịch thi khảo thí</label><select name="lichthi_id" class="form-control" id="khaothi-select" required></select></div>
                        <div class="col-md-4"><label>Đề thi</label><select name="exam_final_id" class="form-control">@foreach($exams as $ex)<option value="{{ $ex->id }}">{{ $ex->title }}</option>@endforeach</select></div>
                        <div class="col-md-4" style="padding-top:24px"><button type="submit" class="btn btn-danger" style="border-radius:8px"><i class="fa fa-calendar-plus-o"></i> Tạo suất thi</button></div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    event.target.closest('.tab-btn') ? event.target.closest('.tab-btn').classList.add('active') : event.target.classList.add('active');
}
function toggleOptions(type) {
    document.getElementById('mcq-options').style.display = (type === 'essay') ? 'none' : 'block';
    document.getElementById('essay-answer').style.display = (type === 'essay') ? 'block' : 'none';
}
function updateMatrixTotals() {
    let inputs = document.querySelectorAll('.matrix-input');
    let easy = 0, med = 0, hard = 0;
    inputs.forEach((inp, idx) => {
        let v = parseInt(inp.value) || 0;
        let col = idx % 3;
        if (col === 0) easy += v;
        else if (col === 1) med += v;
        else hard += v;
    });
    document.getElementById('total-easy').textContent = easy;
    document.getElementById('total-medium').textContent = med;
    document.getElementById('total-hard').textContent = hard;
    document.getElementById('total-all').textContent = (easy + med + hard) + ' câu';
}
// Auto-switch tab from hash
if (window.location.hash === '#exams') switchTab('tab-exams');
if (window.location.hash === '#sessions') switchTab('tab-sessions');
if (window.location.hash === '#matrix') switchTab('tab-matrix');

// Khaothi integration
let lichThiLoaded = false;
function loadLichThi() {
    if (lichThiLoaded) return;
    lichThiLoaded = true;
    fetch("{{ route('ad.examfinal.getLichThi', $hocphan->id) }}")
        .then(r => r.json())
        .then(data => {
            let list = document.getElementById('khaothi-list');
            let select = document.getElementById('khaothi-select');
            if (data.length === 0) {
                list.innerHTML = '<p style="color:#dc2626">Không có lịch thi từ khảo thí cho học phần này.</p>';
                return;
            }
            list.innerHTML = '<p style="color:#059669">' + data.length + ' lịch thi từ phòng khảo thí:</p>';
            data.forEach(lt => {
                let opt = document.createElement('option');
                opt.value = lt.id;
                opt.textContent = 'Ngày ' + (lt.ngaythi || '') + ' — ' + (lt.tenhinhthuc || 'N/A') + ' (Tuần ' + (lt.tuanthi || '') + ')';
                select.appendChild(opt);
            });
        })
        .catch(e => {
            document.getElementById('khaothi-list').innerHTML = '<p style="color:#dc2626">Lỗi: ' + e.message + '</p>';
        });
}
</script>
@stop
