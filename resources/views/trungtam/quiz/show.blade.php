@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    .ctr-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 16px;
        margin-bottom: 12px
    }

    .ctr-card h4 {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin: 0 0 12px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 8px
    }

    .ctr-q {
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid #f1f5f9;
        margin-bottom: 8px;
        background: #fafbfc
    }

    .ctr-q:hover {
        border-color: #c4b5fd
    }

    .ctr-answer {
        padding: 4px 10px;
        margin: 2px 0;
        border-radius: 6px;
        font-size: 13px
    }

    .ctr-answer-correct {
        background: #d1fae5;
        border-left: 3px solid #10b981
    }

    .ctr-answer-wrong {
        background: #f8fafc;
        border-left: 3px solid #e2e8f0
    }

    .qc-type-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
        margin-top: 6px;
        margin-bottom: 16px
    }

    .qc-type-card {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        transition: all .2s;
        font-size: 11px;
        font-weight: 500;
        color: #64748b
    }

    .qc-type-card:hover {
        border-color: var(--primary-light, #3B82F6);
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.05)
    }

    .qc-type-card.active {
        border-color: var(--primary-color, #1E3A8A);
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
        color: var(--primary-color, #1E3A8A);
        font-weight: 700
    }

    .qc-type-card .icon {
        font-size: 24px;
        display: block;
        margin-bottom: 6px
    }

    .qc-type-card input {
        display: none
    }

    .qc-answer {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fafbfc;
        transition: border-color .2s
    }

    .qc-answer:hover {
        border-color: var(--primary-light, #3B82F6)
    }

    .qc-answer.correct {
        border-color: #10b981;
        background: #f0fdf4
    }

    .qc-answer input[type=text] {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 13px;
        outline: none
    }

    .qc-answer input[type=radio],
    .qc-answer input[type=checkbox] {
        accent-color: #10b981;
        width: 16px;
        height: 16px;
        cursor: pointer
    }

    .qc-answer .remove-ans {
        color: #ef4444;
        cursor: pointer;
        font-size: 12px;
        padding: 4px
    }

    .qp-option {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        margin-top: 8px;
        background: #fff;
        font-size: 14px;
        transition: all .2s
    }

    .qp-option.correct {
        border-color: #10b981;
        background: #f0fdf4
    }

    .qp-option.correct .qp-icon {
        color: #10b981
    }

    .qp-icon {
        margin-right: 10px;
        display: flex;
        align-items: center
    }

    .qp-type-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        text-transform: uppercase;
        margin-left: 6px
    }

    .qp-match-row {
        display: flex;
        gap: 12px;
        margin-top: 8px
    }

    .qp-match-left {
        flex: 1;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px
    }

    .qp-match-right {
        flex: 1;
        padding: 10px;
        background: #f0fdf4;
        border: 1.5px dashed #10b981;
        border-radius: 8px;
        font-size: 13px;
        color: #166534;
        font-weight: 500
    }
</style>

<div class="col-md-10 col-md-offset-1 center-management-responsive">
    <x-center.page-header
        :title="$quiz->title"
        :description="$quiz->ten_lop . ' · ' . $quiz->duration_minutes . 'p · Trắc nghiệm: ' . $mcCountLoaded . '/' . $quiz->mc_count . ' · Tự luận: ' . $essayCountLoaded . '/' . $quiz->essay_count"
        icon="fa-question-circle"
    >
        <x-slot name="actions">
            <form action="/admincp/center/quiz/{{ $quiz->id }}/shuffle" method="POST" style="display:inline;margin:0">
                @csrf
                <button type="submit" class="center-page-header-btn" title="Xáo trộn câu hỏi">
                    <i class="fa fa-random" aria-hidden="true"></i>
                    <span>Xáo đề</span>
                </button>
            </form>
            <a href="/admincp/center/quiz" class="center-page-header-btn" title="Quay lại">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Quay lại</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <div class="ctr-card" style="border-left:5px solid var(--primary-color, #1E3A8A)">
        <div style="display:flex;justify-content:space-between;align-items:start">
            <div>
                <h4 style="border:none;margin-bottom:8px"><i class="fa fa-info-circle"></i> Thông tin Cấu hình Đề</h4>
                <div style="display:flex;gap:20px;flex-wrap:wrap">
                    <div style="font-size:13px;color:#1e293b">⏱️ <strong>{{ $quiz->duration_minutes }}</strong> phút làm
                        bài</div>
                    <div style="font-size:13px;color:#4338ca">📝 TN: <strong>{{ $mcCountLoaded }} / {{ $quiz->mc_count
                            }}</strong> câu</div>
                    <div style="font-size:13px;color:#be123c">✍️ TL: <strong>{{ $essayCountLoaded }} / {{
                            $quiz->essay_count }}</strong> câu</div>
                    <div style="font-size:13px;color:#10b981">✅ <strong>{{ $quiz->pass_score }}%</strong> điểm đạt</div>
                    <div style="font-size:13px;color:#64748b">🔄 <strong>{{ $quiz->max_attempts }}</strong> lượt làm
                    </div>
                    @if($quiz->start_time)
                    <div style="font-size:13px;color:#10b981">📅 Mở: <strong>{{ date('H:i d/m/Y',
                            strtotime($quiz->start_time)) }}</strong></div>
                    @endif
                    @if($quiz->end_time)
                    <div style="font-size:13px;color:#ef4444">🔒 Đóng: <strong>{{ date('H:i d/m/Y',
                            strtotime($quiz->end_time)) }}</strong></div>
                    @endif
                    <div style="font-size:13px">
                        @if($quiz->status === 'published') <span class="badge" style="background:#10b981">Đang phát
                            hành</span>
                        @else <span class="badge" style="background:#94a3b8">Bản nháp</span> @endif
                    </div>
                </div>
            </div>
            <div style="display:flex; gap:8px; align-items:center">
                <form action="/admincp/center/quiz/{{ $quiz->id }}/recalculate" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-sm" style="border-radius:8px"
                        title="Đồng bộ lại điểm toàn bài">
                        <i class="fa fa-refresh"></i> Đồng bộ điểm
                    </button>
                </form>
                <button class="btn btn-default btn-sm" style="border-radius:8px" onclick="$('#settings_form').toggle()">
                    <i class="fa fa-cog"></i> Thay đổi thiết lập
                </button>
            </div>
        </div>

        <div id="settings_form" style="display:none; margin-top:20px; padding-top:20px; border-top:1px solid #f1f5f9">
            <form action="/admincp/center/quiz/{{ $quiz->id }}/sua" method="POST">@csrf @method('PUT')
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group"><label>⏱️ Thời gian (p)</label><input type="number"
                                name="duration_minutes" class="form-control" style="border-radius:8px"
                                value="{{ $quiz->duration_minutes }}"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>📝 Số câu TN</label><input type="number" name="mc_count"
                                class="form-control" style="border-radius:8px" value="{{ $quiz->mc_count }}"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>✍️ Số câu TL</label><input type="number" name="essay_count"
                                class="form-control" style="border-radius:8px" value="{{ $quiz->essay_count }}"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>✅ Điểm đạt (%)</label><input type="number" name="pass_score"
                                class="form-control" style="border-radius:8px" value="{{ $quiz->pass_score }}"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>📅 Mở đề</label>
                            <input type="datetime-local" name="start_time" class="form-control"
                                style="border-radius:8px"
                                value="{{ $quiz->start_time ? date('Y-m-d\TH:i', strtotime($quiz->start_time)) : '' }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>🔒 Đóng đề</label>
                            <input type="datetime-local" name="end_time" class="form-control" style="border-radius:8px"
                                value="{{ $quiz->end_time ? date('Y-m-d\TH:i', strtotime($quiz->end_time)) : '' }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>🔄 Lượt làm tối đa</label><input type="number"
                                name="max_attempts" class="form-control" style="border-radius:8px"
                                value="{{ $quiz->max_attempts }}"></div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"><label>🌐 Trạng thái</label><select name="status" class="form-control"
                                style="border-radius:8px">
                                <option value="draft" {{ $quiz->status=='draft'?'selected':'' }}>📝 Nháp</option>
                                <option value="published" {{ $quiz->status=='published'?'selected':'' }}>✅ Phát hành
                                </option>
                                <option value="closed" {{ $quiz->status=='closed'?'selected':'' }}>🔒 Đóng</option>
                            </select></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group"><label>📊 Công bố điểm</label><select name="publish_grade"
                                class="form-control" style="border-radius:8px">
                                <option value="0" {{ $quiz->publish_grade=='0'?'selected':'' }}>⏳ Chờ giáo viên công bố
                                </option>
                                <option value="1" {{ $quiz->publish_grade=='1'?'selected':'' }}>🚀 Hiển thị ngay sau khi
                                    nộp</option>
                            </select></div>
                    </div>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px">
                    <p style="margin:0; font-size:11px; color:#64748b">
                        <i class="fa fa-info-circle"></i> Quỹ điểm: TN ({{ $quiz->multiple_choice_score }}đ) + TL ({{
                        $quiz->essay_score }}đ) = {{ $quiz->total_score }}đ
                    </p>
                    <div style="display:flex; gap:10px">
                        <button type="button" class="btn btn-default btn-sm" style="border-radius:8px; padding:6px 20px"
                            onclick="$('#settings_form').hide()">Huỷ</button>
                        <button type="submit" class="btn btn-primary btn-sm"
                            style="border-radius:8px; padding:6px 20px"><i class="fa fa-save"></i> Lưu các thay
                            đổi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="ctr-card">
        <h4><i class="fa fa-list-ol"></i> Câu hỏi ({{ count($questions) }})</h4>
        @php $topLevel = $questions->whereNull('parent_id'); @endphp
        @foreach($topLevel as $i => $q)
        @php
        $children = $questions->where('parent_id', $q->id)->values();
        $optionData = json_decode($q->options_json ?? '[]', true) ?: [];
        $formatPoint = function ($value) {
            return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
        };
        $pointText = $formatPoint($q->points ?? 0) . ' điểm';
        if ($q->type === 'AUDIO_TRAC_NGHIEM' && $children->count() > 0) {
            $perChildPoint = (float) ($children->first()->points ?? 0);
            $totalChildPoints = (float) $children->sum(fn ($child) => (float) ($child->points ?? 0));
            $pointText = $formatPoint($perChildPoint) . ' điểm/câu con';

            if ($children->count() > 1) {
                $pointText .= ' · tổng ' . $formatPoint($totalChildPoints) . ' điểm';
            }

        }
        @endphp
        <div class="ctr-q" id="q-{{ $q->id }}">
            <div style="display:flex;justify-content:space-between;align-items:start">
                <div>
                    <strong style="color:var(--primary-color, #1E3A8A)">Câu {{ $i+1 }}.</strong> {{ $q->content }}
                    <span style="font-size:11px;color:#94a3b8">({{ $pointText }})</span>

                    @php
                    $loaiLabels = [
                    'single'=>'Một đáp án','multiple'=>'Nhiều đáp
                    án','matching'=>'Nối','short_answer'=>'Ngắn','long_answer'=>'Tự luận',
                    'VUNG_NONG'=>'Vùng nóng', 'AUDIO_TRAC_NGHIEM' => 'Nghe - Trắc nghiệm', 'CHON_TU_DROP' => 'Dropdown',
                    'KEO_THA' => 'Kéo thả', 'DIEN_KHYET' => 'Điền từ', 'GHI_AM' => 'Ghi âm', 'TAI_FILE' => 'Tải file'
                    ];
                    $loaiColors = [
                    'single'=>'#e0e7ff','multiple'=>'#dbeafe','matching'=>'#fef3c7','short_answer'=>'#f0fdf4','long_answer'=>'#fce7f3',
                    'AUDIO_TRAC_NGHIEM' => '#fff7ed', 'VUNG_NONG' => '#f1f5f9', 'CHON_TU_DROP' => '#fef3c7',
                    'KEO_THA' => '#f0fdf4', 'DIEN_KHYET' => '#f0fdf4', 'GHI_AM' => '#fce7f3', 'TAI_FILE' => '#fce7f3'
                    ];
                    $label = $loaiLabels[$q->type] ?? $q->type;
                    $color = $loaiColors[$q->type] ?? '#f8fafc';
                    @endphp

                    <span class="qp-type-badge"
                        style="background:{{ $color }};color:#1e3a8a;border:1px solid rgba(0,0,0,0.05)">{{ $label
                        }}</span>
                </div>
                <div style="display:flex;gap:4px">
                    <button class="btn btn-xs btn-default" style="border-radius:6px" onclick="previewQ({
                        id: {{ $q->id }},
                        source: 'quiz',
                        noi_dung: '{{ addslashes($q->content) }}',
                        loai: '{{ $q->type === 'short_answer' ? 'TL_NGAN' : ($q->type === 'long_answer' ? 'TL_DAI' : ($q->type === 'matching' ? 'NOI' : ($q->type === 'multiple' ? 'CHON_NHIEU' : ($q->type === 'single' ? 'CHON_MOT' : $q->type)))) }}',
                        giai_thich: '{{ addslashes($q->explanation) }}',
                        options_json: '{!! addslashes($q->options_json) !!}',
                        options: [ @foreach($q->answers as $a) { text: '{{ addslashes($a->content) }}', is_correct: {{ $a->is_correct ? 'true' : 'false' }} }, @endforeach ],
                        pairs: [ @foreach($q->answers as $a) { left: '{{ addslashes($a->content) }}', right: '{{ addslashes($a->match_content) }}' }, @endforeach ]
                    })"><i class="fa fa-eye"></i></button>

                    <button class="btn btn-xs btn-info" style="border-radius:6px" onclick="editQ({
                        id: {{ $q->id }},
                        content: '{{ addslashes($q->content) }}',
                        type: '{{ $q->type }}',
                        points: {{ $q->points }},
                        explanation: '{{ addslashes($q->explanation) }}',
                        options_json: '{!! addslashes($q->options_json) !!}',
                        children: [@foreach($children as $child){ content: '{{ addslashes($child->content) }}', type: '{{ $child->type }}', points: {{ $child->points }}, answers: [@foreach($child->answers as $a){ content: '{{ addslashes($a->content) }}', is_correct: {{ $a->is_correct ? 1 : 0 }} }, @endforeach] },@endforeach],
                        answers: [ @foreach($q->answers as $a) { id: {{ $a->id }}, content: '{{ addslashes($a->content) }}', is_correct: {{ $a->is_correct ? 1 : 0 }}, match_content: '{{ addslashes($a->match_content) }}' }, @endforeach ]
                    })"><i class="fa fa-edit"></i></button>
                    <button class="btn btn-xs btn-danger" style="border-radius:6px"
                        onclick="if(confirm('Xoá?'))$.post('/admincp/center/quiz/cau-hoi/{{ $q->id }}/xoa',{_token:'{{ csrf_token() }}'},function(){$('#q-{{ $q->id }}').fadeOut()})"><i
                            class="fa fa-trash"></i></button>
                </div>
            </div>

            <div class="qp-container" style="margin-top:10px">
                @if($q->type === 'matching')
                @foreach($q->answers as $a)
                <div class="qp-match-row">
                    <div class="qp-match-left">{{ $a->content }}</div>
                    <div class="qp-match-right">{{ $a->match_content }}</div>
                </div>
                @endforeach
                @elseif($q->type === 'AUDIO_TRAC_NGHIEM')
                @php
                $audio = $optionData['audio'] ?? null;
                $image = $optionData['image'] ?? null;

                if ($image && !str_starts_with($image, 'http') && !str_starts_with($image, '/storage/')) {
                    $image = '/storage/' . ltrim($image, '/');
                }
                @endphp

                @if($image)
                <div
                    style="margin-bottom:12px;background:#fff7ed;padding:12px;border-radius:12px;border:1px solid #fed7aa;text-align:center">
                    <div style="font-weight:700;color:#9a3412;margin-bottom:8px;font-size:11px"><i
                            class="fa fa-image"></i> ẢNH MINH HOẠ</div>
                    <img src="{{ $image }}" alt="Ảnh minh hoạ câu nghe"
                        style="max-width:100%;max-height:220px;border-radius:10px;object-fit:contain">
                </div>
                @endif
                @if($audio)
                <div
                    style="margin-bottom:15px;background:#fff7ed;padding:12px;border-radius:12px;border:1px solid #fed7aa;text-align:center">
                    <div style="font-weight:700;color:#9a3412;margin-bottom:6px;font-size:11px"><i
                            class="fa fa-volume-up"></i> FILE AUDIO</div>
                    <audio src="{{ $audio }}" controls style="width:100%;height:32px"></audio>
                </div>
                @endif
                @if($children->count() > 0)
                <div style="margin-bottom:10px;display:flex;gap:8px;flex-wrap:wrap">
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#ede9fe;color:#5b21b6;font-size:11px;font-weight:700">
                        <i class="fa fa-calculator"></i> Tính điểm theo từng câu con
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700">
                        <i class="fa fa-star"></i> {{ $pointText }}
                    </span>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px">
                    @foreach($children as $cIdx => $child)
                    <div style="padding:12px;border:1px solid #f1f5f9;border-radius:12px;background:#fafbfc">
                        <div
                            style="font-weight:700;margin-bottom:8px;color:#1e293b;font-size:13px;display:flex;gap:8px;align-items:flex-start;justify-content:space-between">
                            <div style="display:flex;gap:8px;align-items:flex-start">
                            <span style="color:#6366f1">Q{{ $cIdx + 1 }}.</span>
                            <span>{{ $child->content }}</span>
                            </div>
                            <span style="font-size:11px;font-weight:700;padding:4px 8px;border-radius:999px;background:#dbeafe;color:#1d4ed8;white-space:nowrap">{{ $formatPoint($child->points ?? 0) }} điểm</span>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;padding-left:28px">
                            @foreach($child->answers as $a)
                            <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}"
                                style="margin-top:0;padding:6px 10px;font-size:12px;border-radius:8px">
                                <div class="qp-icon" style="margin-right:6px">
                                    <i class="fa {{ $a->is_correct ? 'fa-check-circle' : 'fa-circle-o' }}"></i>
                                </div>
                                <span class="qp-option-label">{{ $a->content }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div
                    style="text-align:center;padding:15px;background:#f8fafc;border-radius:10px;color:#94a3b8;font-size:12px;border:1px dashed #e2e8f0;margin-top:10px">
                    <i class="fa fa-info-circle"></i> Chưa có câu hỏi con được đính kèm vào phần Audio này.
                </div>
                @endif
                @elseif($q->type === 'VUNG_NONG')
                @php $opts = json_decode($q->options_json, true) ?: []; @endphp
                @if(!empty($opts['image']))
                <div style="background:#000;border-radius:12px;overflow:hidden;margin-bottom:10px;text-align:center">
                    <img src="{{ $opts['image'] }}" style="max-width:100%;display:block;margin:0 auto">
                </div>
                <div style="font-size:11px;color:#64748b;text-align:center"><i>(Vùng nóng đã được thiết lập trên
                        ảnh)</i></div>
                @endif
                @if(!empty($opts['coords_text']))
                <div style="margin-top:10px;padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;font-size:12px;color:#475569">
                    <strong>Tọa độ:</strong> {{ $opts['coords_text'] }}
                </div>
                @endif
                @elseif(in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP']))

                @php
                $blankAnswers = $optionData['extracted_answers'] ?? [];
                $distractors = collect(explode(',', (string) ($optionData['extra_distractors'] ?? '')))
                    ->map(fn ($item) => trim($item))
                    ->filter()
                    ->values();
                @endphp

                <div style="padding:12px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0">
                    <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:10px">Xem nhanh cấu hình câu hỏi</div>
                    <div style="font-size:14px;line-height:1.8;color:#0f172a;background:#fff;border:1px dashed #cbd5e1;border-radius:10px;padding:12px 14px">
                        {!! nl2br(e($q->content)) !!}
                    </div>

                    @if(!empty($blankAnswers))
                    <div style="margin-top:12px">
                        <div style="font-size:12px;font-weight:700;color:#166534;margin-bottom:8px">Đáp án/giá trị đúng</div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px">

                            @foreach($blankAnswers as $answer)
                            <span style="padding:6px 10px;border-radius:999px;background:#dcfce7;color:#166534;font-size:12px;font-weight:700">{{ $answer }}</span>
                            @endforeach

                        </div>
                    </div>
                    @endif

                    @if($distractors->isNotEmpty())
                    <div style="margin-top:12px">
                        <div style="font-size:12px;font-weight:700;color:#9a3412;margin-bottom:8px">Từ gây nhiễu</div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px">

                            @foreach($distractors as $item)
                            <span style="padding:6px 10px;border-radius:999px;background:#ffedd5;color:#9a3412;font-size:12px;font-weight:700">{{ $item }}</span>
                            @endforeach

                        </div>
                    </div>
                    @endif

                </div>
                @elseif($q->type === 'GHI_AM')
                <div style="padding:14px;border-radius:12px;background:#fff7ed;border:1px solid #fed7aa">
                    <div style="display:flex;align-items:flex-start;gap:12px">
                        <div style="width:38px;height:38px;border-radius:12px;background:#fff;color:#b45309;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                            <i class="fa fa-microphone"></i>
                        </div>
                        <div style="flex:1">
                            <div style="font-size:13px;font-weight:700;color:#9a3412;margin-bottom:6px">Câu hỏi ghi âm</div>
                            <div style="font-size:12px;color:#7c2d12">Thời lượng tối đa: {{ $optionData['max_duration'] ?? 300 }} giây</div>

                            @if(!empty($optionData['sample_audio']))
                            <div style="margin-top:10px">
                                <div style="font-size:12px;font-weight:700;color:#166534;margin-bottom:6px">Audio mẫu</div>
                                <audio src="{{ $optionData['sample_audio'] }}" controls style="width:100%;height:32px"></audio>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
                @elseif($q->type === 'TAI_FILE')
                <div style="padding:14px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe">
                    <div style="display:flex;align-items:flex-start;gap:12px">
                        <div style="width:38px;height:38px;border-radius:12px;background:#fff;color:#2563eb;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                            <i class="fa fa-paperclip"></i>
                        </div>
                        <div style="flex:1">
                            <div style="font-size:13px;font-weight:700;color:#1d4ed8;margin-bottom:6px">Câu hỏi nộp file</div>
                            <div style="font-size:12px;color:#1e40af">Định dạng cho phép: {{ is_array($optionData['allowed_extensions'] ?? null) ? implode(', ', $optionData['allowed_extensions']) : ($optionData['allowed_extensions'] ?? '.doc, .docx, .pdf') }}</div>
                        </div>
                    </div>
                </div>
                @elseif($q->type === 'short_answer' || $q->type === 'long_answer')
                @foreach($q->answers as $a)
                <div style="margin-top:8px">
                    @if($q->type === 'short_answer')
                    <input type="text" class="form-control" value="{{ $a->content }}" disabled
                        style="border-radius:10px;background:#f0fdf4;border-color:#10b981;color:#166534;font-weight:600">
                    @else
                    <textarea class="form-control" rows="3" disabled
                        style="border-radius:10px;background:#f0fdf4;border-color:#10b981;color:#166534;font-weight:500">{{ $a->content }}</textarea>
                    @endif
                </div>
                @endforeach
                @else

                @if($q->answers->isEmpty())
                <div
                    style="text-align:center;padding:15px;background:#f8fafc;border-radius:10px;color:#94a3b8;font-size:12px;border:1px dashed #e2e8f0;margin-top:10px">
                    <i class="fa fa-info-circle"></i> Loại câu hỏi này không có danh sách đáp án cố định để hiển thị.
                </div>
                @endif

                @foreach($q->answers as $a)
                <div class="qp-option {{ $a->is_correct ? 'correct' : '' }}">
                    <div class="qp-icon">
                        @if($q->type === 'multiple')
                        <i class="fa {{ $a->is_correct ? 'fa-check-square' : 'fa-square-o' }}"></i>
                        @else
                        <i class="fa {{ $a->is_correct ? 'fa-check-circle' : 'fa-circle-o' }}"></i>
                        @endif
                    </div>
                    <span class="qp-option-label">{{ $a->content }}</span>
                </div>
                @endforeach
                @endif
            </div>

            @if($q->explanation)
            <div
                style="font-size:11px;color:#64748b;margin-top:10px;padding:8px;background:#f8fafc;border-radius:8px;border-left:3px solid #e2e8f0">
                <i class="fa fa-lightbulb-o"></i> <strong>Giải thích:</strong> {{ $q->explanation }}
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="ctr-card" style="text-align:center;padding:32px">
        <div style="font-size:32px;margin-bottom:12px">✨</div>
        <h4 style="border:none;margin-bottom:8px">Quản lý câu hỏi chuyên nghiệp</h4>
        <p style="color:#64748b;font-size:13px;margin-bottom:20px">Sử dụng bộ công cụ mới để tạo đa dạng 12 loại câu hỏi
            tương tác cao.</p>
        <button type="button" class="qb-btn qb-btn-primary" onclick="openAddModal()">
            <i class="fa fa-plus-circle"></i> Thêm câu hỏi mới
        </button>
    </div>

    @include('trungtam.partials.question_modal')

    <script>
        const quizMCPoint = {{ $quiz-> mc_count > 0 ? $quiz -> multiple_choice_score / $quiz -> mc_count : 0 }};
        const quizEssayPoint = {{ $quiz-> essay_count > 0 ? $quiz -> essay_score / $quiz -> essay_count : 0 }};
        const manualTypes = ['TL_DAI', 'TL_NGAN', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'GHI_AM', 'TAI_FILE', 'VIDEO'];

        function updatePointsByType() {
            const loai = document.getElementById('fLoai').value;
            const ptsInput = document.getElementById('fPoints');

            if (manualTypes.includes(loai)) {
                ptsInput.value = quizEssayPoint.toFixed(2);
            } else {
                ptsInput.value = quizMCPoint.toFixed(2);
            }

        }

        const originUpdateAnswerFields = window.updateAnswerFields;
        window.updateAnswerFields = function () {
            if (typeof originUpdateAnswerFields === 'function') originUpdateAnswerFields();
            updatePointsByType();
        };

        function openAddModal() {
            window._currentQ = null;
            resetModalData();
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-edit"></i> Thêm câu hỏi vào Quiz';
            document.getElementById('questionForm').action = '/admincp/center/quiz/{{ $quiz->id }}/them-cau-hoi';
            updatePointsByType();
            openModal('m-addModal');
        }

        function editQ(q) {
            window._currentQ = q;
            resetModalData();
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil"></i> Cập nhật câu hỏi';
            document.getElementById('questionForm').action = '/admincp/center/quiz/cau-hoi/' + q.id + '/sua';

            document.getElementById('fNoiDung').value = q.content || '';
            document.getElementById('fGiaiThich').value = q.explanation || '';

            const typeMap = {
                'single': 'CHON_MOT',
                'multiple': 'CHON_NHIEU',
                'matching': 'NOI',
                'short_answer': 'TL_NGAN',
                'long_answer': 'TL_DAI'
            };
            const loai = typeMap[q.type] || q.type || 'CHON_MOT';
            document.getElementById('fLoai').value = loai;
            document.getElementById('fPoints').value = loai === 'AUDIO_TRAC_NGHIEM' ? (quizMCPoint || q.points || 1.0) : (q.points || 1.0);
            let parsedOptions = {};
            if (q.options_json) {
                try { parsedOptions = JSON.parse(q.options_json); } catch (e) { parsedOptions = {}; }
            }

            if (loai === 'CHON_MOT' || loai === 'CHON_NHIEU') {

                if (q.options_json) {
                    try { _options = JSON.parse(q.options_json); } catch (e) { _options = []; }
                } else if (q.answers) {
                    _options = q.answers.map(a => ({ text: a.content, is_correct: !!a.is_correct }));
                }

            } else if (loai === 'NOI') {

                if (q.options_json) {
                    try { _pairs = JSON.parse(q.options_json); } catch (e) { _pairs = []; }
                } else if (q.answers) {
                    _pairs = q.answers.map(a => ({ id: 'p' + a.id, left: a.content, right: a.match_content }));
                }

            } else if (loai === 'AUDIO_TRAC_NGHIEM') {
                const source = parsedOptions.audio_source || (parsedOptions.baigiang_id ? 'library' : (parsedOptions.audio ? 'online' : 'upload'));
                const sourceRadio = document.querySelector(`input[name="audio_source"][value="${source}"]`) || document.querySelector('input[name="audio_source"][value="upload"]');
                if (sourceRadio) sourceRadio.checked = true;
                document.getElementById('fAudioUrl').value = source === 'online' ? (parsedOptions.audio || '') : '';
                document.getElementById('fAudioBaigiang').value = parsedOptions.baigiang_id || '';
                document.getElementById('fAudioImageExisting').value = parsedOptions.image || '';

                if (parsedOptions.image && typeof updateAudioImagePreview === 'function') {
                    updateAudioImagePreview(parsedOptions.image);
                }

                _audioChildren = Array.isArray(q.children) ? q.children.map(child => ({
                    noi_dung: child.content || '',
                    loai: child.type === 'multiple' ? 'CHON_NHIEU' : 'CHON_MOT',
                    options: Array.isArray(child.answers) ? child.answers.map(answer => ({
                        text: answer.content || '',
                        is_correct: !!answer.is_correct
                    })) : []
                })) : [];
                toggleAudioSource();
            } else if (loai === 'VUNG_NONG') {
                document.getElementById('fHotspotCoords').value = parsedOptions.coords_text || parsedOptions.coords || '';
            } else if (loai === 'TAI_FILE') {
                document.getElementById('fAllowedExt').value = parsedOptions.allowed_extensions || '.doc, .docx, .pdf';
            } else if (loai === 'GHI_AM') {
                document.getElementById('fMaxDuration').value = parsedOptions.max_duration || 300;
                const sampleSource = parsedOptions.sample_audio_source || (parsedOptions.sample_baigiang_id ? 'library' : (parsedOptions.sample_audio ? 'online' : 'upload'));
                const sampleSourceRadio = document.querySelector(`input[name="sample_audio_source"][value="${sampleSource}"]`) || document.querySelector('input[name="sample_audio_source"][value="upload"]');
                if (sampleSourceRadio) sampleSourceRadio.checked = true;
                document.getElementById('fSampleAudioUrl').value = sampleSource === 'online' ? (parsedOptions.sample_audio || '') : '';
                document.getElementById('fSampleAudioBaigiang').value = parsedOptions.sample_baigiang_id || '';
                toggleSampleAudioSource();
            } else {
                document.getElementById('fDapAnDung').value = q.dap_an_dung || (q.answers && q.answers[0] ? q.answers[0].content : '');

                if (loai === 'KEO_THA') document.getElementById('fDistractors').value = parsedOptions.extra_distractors || '';

            }

            updateAnswerFields();
            openModal('m-addModal');
        }
    </script>

    <div class="ctr-card">
        <h4><i class="fa fa-database"></i> Thêm câu hỏi từ nguồn có sẵn</h4>

        <div style="display:flex;gap:4px;margin-bottom:16px;border-bottom:2px solid #f1f5f9;padding-bottom:0">
            <button class="imp-tab active" onclick="showImportTab('random')" id="tab-random">
                <i class="fa fa-random"></i> Ngẫu nhiên
            </button>
            <button class="imp-tab" onclick="showImportTab('bank')" id="tab-bank">
                <i class="fa fa-database"></i> Ngân hàng
            </button>
            <button class="imp-tab" onclick="showImportTab('group')" id="tab-group">
                <i class="fa fa-object-group"></i> Nhóm câu hỏi
            </button>
            <button class="imp-tab" onclick="showImportTab('exam')" id="tab-exam">
                <i class="fa fa-file-text-o"></i> Từ đề thi
            </button>
        </div>

        <div id="imp-random">
            <div style="font-size:12px;color:#64748b;margin-bottom:10px">Ngân hàng: <strong>{{ $qbStats['total']
                    }}</strong> câu hỏi. Hệ thống sẽ lấy ngẫu nhiên theo bộ lọc.</div>
            <form action="/admincp/center/quiz/{{ $quiz->id }}/random" method="POST"
                style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                @csrf
                <input type="number" name="count" class="form-control"
                    style="border-radius:8px;width:90px;border:1.5px solid #e2e8f0" value="10" min="1" max="100"
                    placeholder="Số câu" required>
                <select name="monhoc_id" class="form-control"
                    style="border-radius:8px;width:180px;border:1.5px solid #e2e8f0">
                    <option value="">-- Tất cả môn --</option>
                    @foreach($subjects ?? [] as $s)
                    <option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>
                    @endforeach
                    @if(empty($subjects))
                    @foreach($qbStats['by_subject'] as $s)
                    <option value="{{ $s->monhoc_id }}">{{ $s->ten_monhoc ?? 'Môn #'.$s->monhoc_id }} ({{ $s->cnt }})
                    </option>
                    @endforeach
                    @endif
                </select>
                <select name="do_kho" class="form-control"
                    style="border-radius:8px;width:130px;border:1.5px solid #e2e8f0">
                    <option value="">-- Độ khó --</option>
                    @foreach($qbStats['by_difficulty'] as $d)
                    <option value="{{ $d->do_kho }}">{{ $d->do_kho ?? 'Chưa đặt' }} ({{ $d->cnt }})</option>
                    @endforeach
                </select>
                <button class="btn btn-success btn-sm" style="border-radius:8px;padding:8px 16px"><i
                        class="fa fa-random"></i> Import ngẫu nhiên</button>
            </form>
        </div>

        <div id="imp-bank" style="display:none">
            <div style="display:flex;gap:8px;margin-bottom:10px;align-items:center">
                <input type="text" id="bankSearch" placeholder="Tìm kiếm câu hỏi..." class="form-control"
                    style="border-radius:8px;border:1.5px solid #e2e8f0;width:280px" oninput="filterBank()">
                <button type="button" onclick="bankSelectAll(true)" class="btn btn-xs btn-default"
                    style="border-radius:6px">Chọn tất cả</button>
                <button type="button" onclick="bankSelectAll(false)" class="btn btn-xs btn-default"
                    style="border-radius:6px">Bỏ chọn</button>
                <span id="bankSelectedCount" style="font-size:12px;color:var(--primary-color, #1E3A8A);font-weight:600;margin-left:auto">0 câu
                    đã chọn</span>
            </div>
            <form action="/admincp/center/quiz/{{ $quiz->id }}/import-manual" method="POST">@csrf
                <div id="bankList"
                    style="max-height:360px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px">
                    @if($qbAll->isEmpty())
                    <div style="padding:24px;text-align:center;color:#94a3b8">Ngân hàng chưa có câu hỏi.</div>
                    @else
                    @foreach($qbAll as $qb)
                    @php
                        $bankQuestionPreview = html_entity_decode((string) ($qb->noi_dung ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $bankQuestionPreview = str_replace("\xc2\xa0", ' ', $bankQuestionPreview);
                        $bankQuestionPreview = trim(strip_tags($bankQuestionPreview));
                        $bankQuestionPreview = preg_replace('/\s+/u', ' ', $bankQuestionPreview) ?? $bankQuestionPreview;
                    @endphp
                    <label class="bank-item"
                        style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;border-bottom:1px solid #f8fafc;cursor:pointer;margin:0;transition:background .15s"
                        onmouseover="this.style.background='rgba(var(--primary-rgb, 30, 58, 138), 0.05)'" onmouseout="this.style.background='#fff'">
                        <input type="checkbox" name="qb_ids[]" value="{{ $qb->id }}" class="bank-cb"
                            onchange="updateBankCount()" style="margin-top:3px;accent-color:var(--primary-color, #1E3A8A)">
                        <div style="flex:1">
                            <div style="font-size:13px;font-weight:500;color:#1e293b;line-height:1.4">{{
                                \Illuminate\Support\Str::limit($bankQuestionPreview, 120) }}</div>
                            <div style="margin-top:4px;display:flex;gap:6px;flex-wrap:wrap">
                                @php $tmap=['CHON_MOT'=>['Một đáp án','#e0e7ff','#4338ca'],'DUNG_SAI'=>['Đúng / Sai','#e0f2fe','#0369a1'],'CHON_NHIEU'=>['Nhiều đáp
                                án','#dbeafe','#1d4ed8'],'NOI'=>['Nối cặp','#fef3c7','#b45309'],'TL_DAI'=>['Tự
                                luận','#fce7f3','#be185d'],'TL_NGAN'=>['Ngắn','#f0fdf4','#15803d'],'DICH_CAU'=>['Dịch câu','#ecfeff','#0f766e'],'DICH_DOAN'=>['Dịch đoạn','#f5f3ff','#6d28d9'],'VIET_LAI_CAU'=>['Viết lại câu','#eff6ff','#1d4ed8'],'KEO_THA_CHU'=>['Sắp xếp từ','#fff7ed','#c2410c']];
                                $t=$tmap[$qb->loai]??[$qb->loai,'#f1f5f9','#64748b']; @endphp
                                <span
                                    style="font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;background:{{ $t[1] }};color:{{ $t[2] }}">{{
                                    $t[0] }}</span>
                                @if($qb->do_kho)<span style="font-size:10px;color:#94a3b8;font-weight:500">{{
                                    $qb->do_kho }}</span>@endif
                                @if($qb->dap_an_a)<span style="font-size:10px;color:#10b981">✓ A: {{
                                    \Illuminate\Support\Str::limit($qb->dap_an_a, 30) }}</span>@endif
                            </div>
                        </div>
                    </label>
                    @endforeach
                    @endif
                </div>
                <button class="btn btn-primary btn-sm" style="background:var(--primary-color, #1E3A8A);border:none;border-radius:8px"><i
                        class="fa fa-plus"></i> Thêm câu đã chọn</button>
            </form>
        </div>

        <div id="imp-group" style="display:none">
            @if($allGroups->isEmpty())
            <div style="text-align:center;padding:24px;color:#94a3b8">Chưa có nhóm câu hỏi nào.</div>
            @else
            <div style="margin-bottom:12px;font-size:13px;color:#64748b">Nhấn vào nhóm để xem và chọn câu hỏi con. Chỉ
                các câu đã tích mới được thêm vào quiz.</div>
            <div id="groupList" style="display:flex;flex-direction:column;gap:8px">
                @foreach($allGroups as $g)
                <div class="group-card" style="border:1.5px solid #e2e8f0;border-radius:10px;overflow:hidden">
                    <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:#fafbfc;cursor:pointer"
                        onclick="toggleGroup({{ $g->id }},this)">
                        <div style="flex:1">
                            <span style="font-weight:600;color:#1e293b">{{ $g->ten_nhom }}</span>
                            <span id="group-count-{{ $g->id }}"
                                style="font-size:11px;color:var(--primary-color, #1E3A8A);margin-left:8px;font-weight:600">0/{{ $g->so_cau }}
                                đã chọn</span>
                        </div>
                        <span style="font-size:11px;color:#94a3b8">{{ $g->so_cau }} câu</span>
                        <i class="fa fa-chevron-down" id="group-chevron-{{ $g->id }}"
                            style="color:#94a3b8;transition:transform .2s"></i>
                    </div>
                    <div id="group-items-{{ $g->id }}" style="display:none;border-top:1px solid #f1f5f9;padding:8px">
                        <div style="text-align:center;padding:16px;color:#94a3b8;font-size:12px"
                            id="group-loading-{{ $g->id }}">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải...
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <form id="groupImportForm" action="/admincp/center/quiz/{{ $quiz->id }}/import-manual" method="POST"
                style="margin-top:12px">@csrf
                <div id="groupHiddenInputs"></div>
                <div style="display:flex;align-items:center;gap:12px">
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="background:var(--primary-color, #1E3A8A);border:none;border-radius:8px"><i class="fa fa-plus"></i> Thêm câu hỏi
                        đã chọn nhóm</button>
                    <span id="groupTotalCount" style="font-size:13px;color:var(--primary-color, #1E3A8A);font-weight:600">0 câu được
                        chọn</span>
                </div>
            </form>
            @endif
        </div>

        <div id="imp-exam" style="display:none">
            <div style="display:flex;gap:10px;margin-bottom:12px;align-items:center">
                <select id="examSelect" class="form-control"
                    style="border-radius:8px;border:1.5px solid #e2e8f0;width:320px" onchange="loadExamQuestions()">
                    <option value="">-- Chọn đề thi để xem câu hỏi --</option>
                </select>
                <span id="examLoading" style="font-size:12px;color:#94a3b8;display:none"><i
                        class="fa fa-spinner fa-spin"></i> Đang tải...</span>
            </div>
            <div id="examQuestionList"
                style="max-height:400px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px;display:none">
            </div>
            <form id="examImportForm" action="/admincp/center/quiz/{{ $quiz->id }}/import-from-exam" method="POST"
                style="display:none">@csrf
                <div id="examHiddenInputs"></div>
                <div style="display:flex;align-items:center;gap:12px">
                    <button type="submit" class="btn btn-primary btn-sm"
                        style="background:var(--primary-color, #1E3A8A);border:none;border-radius:8px"><i class="fa fa-plus"></i> Thêm câu đã
                        chọn từ đề thi</button>
                    <span id="examSelectedCount" style="font-size:13px;color:var(--primary-color, #1E3A8A);font-weight:600">0 câu được
                        chọn</span>
                    <button type="button" onclick="examSelectAll(true)" class="btn btn-xs btn-default"
                        style="border-radius:6px">Chọn tất cả</button>
                    <button type="button" onclick="examSelectAll(false)" class="btn btn-xs btn-default"
                        style="border-radius:6px">Bỏ chọn</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .imp-tab {
            border: none;
            background: none;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            border-radius: 6px 6px 0 0;
            transition: all .2s
        }

        .imp-tab:hover {
            color: var(--primary-color, #1E3A8A);
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.05)
        }

        .imp-tab.active {
            color: var(--primary-color, #1E3A8A);
            border-bottom-color: var(--primary-light, #3B82F6);
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
            font-weight: 700
        }

        .exam-q-item {
            padding: 10px 14px;
            border-bottom: 1px solid #f8fafc;
            cursor: pointer;
            transition: background .15s
        }

        .exam-q-item:hover {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.04)
        }

        .exam-q-item.selected {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.06);
            border-left: 3px solid var(--primary-light, #3B82F6)
        }

        .qp2-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-top: 5px;
            font-size: 12px;
            background: #fff
        }

        .qp2-option.correct {
            border-color: #10b981;
            background: #f0fdf4;
            color: #166534
        }
    </style>
    <script>
        const CSRF = '{{ csrf_token() }}';
        const QUIZ_ID = {{ $quiz-> id }};

        function showImportTab(tab) {
            ['random', 'bank', 'group', 'exam'].forEach(t => {
                document.getElementById('imp-' + t).style.display = t === tab ? 'block' : 'none';
                document.getElementById('tab-' + t).classList.toggle('active', t === tab);
            });
            if (tab === 'exam' && document.getElementById('examSelect').options.length <= 1) loadExamList();
        }

        function filterBank() {
            const q = document.getElementById('bankSearch').value.toLowerCase();
            document.querySelectorAll('.bank-item').forEach(el => {
                el.style.display = el.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        }
        function bankSelectAll(v) {
            document.querySelectorAll('.bank-cb').forEach(cb => { if (cb.closest('.bank-item').style.display !== 'none') cb.checked = v; });
            updateBankCount();
        }
        function updateBankCount() {
            const n = document.querySelectorAll('.bank-cb:checked').length;
            document.getElementById('bankSelectedCount').textContent = n + ' câu đã chọn';
        }

        const groupLoaded = {};
        const groupSelections = {};

        function toggleGroup(gId, header) {
            const box = document.getElementById('group-items-' + gId);
            const chev = document.getElementById('group-chevron-' + gId);
            const isOpen = box.style.display !== 'none';
            box.style.display = isOpen ? 'none' : 'block';
            chev.style.transform = isOpen ? '' : 'rotate(180deg)';
            if (!isOpen && !groupLoaded[gId]) {
                fetch('/admincp/center/quiz/ajax/group/' + gId + '/items')
                    .then(r => r.json()).then(items => {
                        groupLoaded[gId] = true;
                        document.getElementById('group-loading-' + gId).remove();
                        groupSelections[gId] = new Set();
                        let html = '<div style="display:flex;gap:6px;margin-bottom:8px;padding:0 4px">' +
                            '<button type="button" onclick="groupSelectAll(' + gId + ',true)" class="btn btn-xs btn-default" style="border-radius:5px">Chọn tất cả</button>' +
                            '<button type="button" onclick="groupSelectAll(' + gId + ',false)" class="btn btn-xs btn-default" style="border-radius:5px">Bỏ chọn</button></div>';
                        if (items.length === 0) { html = '<div style="padding:12px;color:#94a3b8;font-size:12px">Nhóm không có câu hỏi.</div>'; }
                        items.forEach((q, i) => {
                            const loaiMap = { 'CHON_MOT': 'Một đáp án', 'DUNG_SAI': 'Đúng / Sai', 'CHON_NHIEU': 'Nhiều đáp án', 'NOI': 'Nối', 'TL_DAI': 'Tự luận', 'TL_NGAN': 'Ngắn', 'DICH_CAU': 'Dịch câu', 'DICH_DOAN': 'Dịch đoạn', 'VIET_LAI_CAU': 'Viết lại câu', 'KEO_THA_CHU': 'Sắp xếp từ', 'single': 'Một đáp án', 'multiple': 'Nhiều đáp án', 'matching': 'Nối', 'long_answer': 'Tự luận', 'short_answer': 'Ngắn' };
                            const realType = q.loai || q.loai_cau_hoi || '?';
                            const loai = loaiMap[realType] || realType;
                            let answers = '';
                            if (realType === 'NOI' || realType === 'matching') {
                                let pairs = null;
                                try { pairs = JSON.parse(q.pairs_json || q.dap_an_json || '[]'); } catch (e) { }
                                if (pairs && Array.isArray(pairs)) {
                                    pairs.forEach(p => {
                                        const rightText = p.right || p.match_key || p.match_content || p.match || '';
                                        const leftText = p.left || p.text || p.content || '';
                                        if (leftText) answers += '<div class="qp2-option correct"><i class="fa fa-link"></i> ' + leftText + ' → ' + rightText + '</div>';
                                    });
                                }
                            } else if (realType === 'TL_DAI' || realType === 'TL_NGAN' || realType === 'long_answer' || realType === 'short_answer') {
                                answers += '<div class="qp2-option" style="color:#64748b"><i class="fa fa-pencil"></i> Học viên sẽ nhập nội dung trả lời.</div>';
                            } else {
                                ['a', 'b', 'c', 'd'].forEach(l => {
                                    const f = 'dap_an_' + l;
                                    if (q[f]) answers += '<div class="qp2-option ' + (q.dap_an_dung === l.toUpperCase() ? 'correct' : '') + '"><i class="fa ' + (q.dap_an_dung === l.toUpperCase() ? 'fa-check-circle' : 'fa-circle-o') + '"></i> ' + q[f] + '</div>';
                                });
                            }
                            html += '<label style="display:flex;align-items:flex-start;gap:10px;padding:10px 14px;border-bottom:1px solid #f8fafc;cursor:pointer;margin:0;transition:background .15s" onmouseover="this.style.background=\'rgba(var(--primary-rgb, 30, 58, 138), 0.05)\'" onmouseout="this.style.background=\'#fff\'">' +
                                '<input type="checkbox" data-group="' + gId + '" data-qid="' + q.question_id + '" class="group-cb" onchange="updateGroupCount(' + gId + ')" style="margin-top:3px;accent-color:var(--primary-color, #1E3A8A)">' +
                                '<div style="flex:1"><div style="font-size:13px;font-weight:500;color:#1e293b;margin-bottom:4px">Câu ' + (i + 1) + '. ' + q.noi_dung + '</div>' +
                                '<span style="font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;background:#e0e7ff;color:#4338ca">' + loai + '</span>' +
                                answers + '</div></label>';
                        });
                        document.getElementById('group-items-' + gId).innerHTML = html;
                    }).catch(() => { document.getElementById('group-loading-' + gId).textContent = 'Lỗi tải dữ liệu.'; });
            }
        }

        function groupSelectAll(gId, v) {
            document.querySelectorAll('[data-group="' + gId + '"]').forEach(cb => cb.checked = v);
            updateGroupCount(gId);
        }

        function updateGroupCount(gId) {
            const cbs = document.querySelectorAll('[data-group="' + gId + '"]:checked');
            document.getElementById('group-count-' + gId).textContent = cbs.length + '/' + document.querySelectorAll('[data-group="' + gId + '"]').length + ' đã chọn';
            const total = document.querySelectorAll('.group-cb:checked').length;
            document.getElementById('groupTotalCount').textContent = total + ' câu được chọn';
            const container = document.getElementById('groupHiddenInputs');
            container.innerHTML = '';
            document.querySelectorAll('.group-cb:checked').forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = 'qb_ids[]'; inp.value = cb.dataset.qid;
                container.appendChild(inp);
            });
        }

        function loadExamList() {
            document.getElementById('examLoading').style.display = '';
            fetch('/admincp/center/quiz/ajax/exams')
                .then(r => r.json()).then(exams => {
                    const sel = document.getElementById('examSelect');
                    exams.forEach(e => {
                        const opt = document.createElement('option');
                        opt.value = e.id; opt.textContent = e.title + ' (' + e.so_cau + ' câu)';
                        sel.appendChild(opt);
                    });
                    document.getElementById('examLoading').style.display = 'none';
                });
        }

        function loadExamQuestions() {
            const examId = document.getElementById('examSelect').value;
            const list = document.getElementById('examQuestionList');
            const form = document.getElementById('examImportForm');
            if (!examId) { list.style.display = 'none'; form.style.display = 'none'; return; }
            document.getElementById('examLoading').style.display = '';
            list.innerHTML = '<div style="padding:24px;text-align:center;color:#94a3b8"><i class="fa fa-spinner fa-spin"></i> Đang tải câu hỏi...</div>';
            list.style.display = 'block';
            fetch('/admincp/center/quiz/ajax/exam/' + examId + '/questions')
                .then(r => r.json()).then(questions => {
                    document.getElementById('examLoading').style.display = 'none';
                    if (questions.length === 0) { list.innerHTML = '<div style="padding:24px;text-align:center;color:#94a3b8">Đề thi này chưa có câu hỏi.</div>'; return; }
                    let html = '';
                    const typeLabels = { single: 'Một đáp án', multiple: 'Nhiều đáp án', matching: 'Nối cặp', short_answer: 'Trả lời ngắn', long_answer: 'Tự luận' };
                    questions.forEach((q, i) => {
                        const tl = typeLabels[q.type] || q.type;
                        let answers = '';
                        if (q.answers) q.answers.forEach(a => {
                            if (q.type === 'matching') {
                                answers += '<div class="qp2-option correct"><i class="fa fa-link"></i> ' + a.content + ' → ' + (a.match_content || '') + '</div>';
                            } else if (q.type === 'short_answer' || q.type === 'long_answer') {
                                if (a.content) answers += '<div class="qp2-option correct"><i class="fa fa-check-circle"></i> ' + a.content + '</div>';
                            } else {
                                answers += '<div class="qp2-option ' + (a.is_correct ? 'correct' : '') + '"><i class="fa ' + (a.is_correct ? 'fa-check-circle' : 'fa-circle-o') + '"></i> ' + a.content + '</div>';
                            }
                        });
                        html += '<div class="exam-q-item" id="exq-' + q.id + '" onclick="toggleExamQ(' + q.id + ', this)">' +
                            '<div style="display:flex;align-items:flex-start;gap:10px">' +
                            '<input type="checkbox" id="exqcb-' + q.id + '" class="exam-cb" data-qid="' + q.id + '" onchange="updateExamCount()" style="margin-top:3px;accent-color:var(--primary-color, #1E3A8A)" onclick="event.stopPropagation()">' +
                            '<div style="flex:1"><div style="font-size:13px;font-weight:500;color:#1e293b">Câu ' + (i + 1) + '. ' + q.content + '</div>' +
                            '<span style="font-size:10px;font-weight:700;padding:1px 6px;border-radius:4px;background:#e0e7ff;color:#4338ca">' + tl + '</span>' +
                            answers + '</div></div></div>';
                    });
                    list.innerHTML = html;
                    form.style.display = '';
                    updateExamCount();
                });
        }

        function toggleExamQ(id, el) {
            const cb = document.getElementById('exqcb-' + id);
            cb.checked = !cb.checked;
            el.classList.toggle('selected', cb.checked);
            updateExamCount();
        }

        function examSelectAll(v) {
            document.querySelectorAll('.exam-cb').forEach(cb => { cb.checked = v; cb.closest('.exam-q-item').classList.toggle('selected', v); });
            updateExamCount();
        }

        function updateExamCount() {
            const cbs = document.querySelectorAll('.exam-cb:checked');
            document.getElementById('examSelectedCount').textContent = cbs.length + ' câu được chọn';
            const container = document.getElementById('examHiddenInputs');
            container.innerHTML = '';
            cbs.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = 'exam_q_ids[]'; inp.value = cb.dataset.qid;
                container.appendChild(inp);
            });
        }
    </script>

    <div class="ctr-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h4 style="margin:0;border:none"><i class="fa fa-users"></i> Kết quả ({{ count($attempts) }} lượt)</h4>
            @if($quiz->quiz_type !== 'multiple_choice')
            <form action="/admincp/center/quiz/{{ $quiz->id }}/publish-grades" method="POST">
                @csrf
                @if($quiz->publish_grade)
                <input type="hidden" name="publish" value="0">
                <button class="btn btn-xs btn-warning" style="border-radius:6px"><i class="fa fa-eye-slash"></i> Ẩn điểm
                    bài thi</button>
                @else
                <input type="hidden" name="publish" value="1">
                <button class="btn btn-xs btn-success" style="border-radius:6px"><i class="fa fa-bullhorn"></i> Công bố
                    điểm</button>
                @endif
            </form>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-hover" style="font-size:13px">
                <thead>
                    <tr style="background:#f8fafc;color:#64748b">
                        <th>Sinh viên</th>
                        <th>Thời gian</th>
                        <th class="text-center">Số câu đúng</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-right">Điểm</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $a)
                    <tr>
                        <td>
                            <strong style="color:#6366f1">{{ $a->masv }}</strong><br>
                            {{ $a->hodem }} {{ $a->ten }}
                        </td>
                        <td style="font-size:11px;color:#94a3b8">
                            {{ date('H:i d/m', strtotime($a->submitted_at)) }}
                        </td>
                        <td class="text-center">
                            {{ $a->correct_count }}/{{ $a->total_questions }}
                        </td>
                        <td class="text-center">
                            @if(($a->grading_status ?? 'fully_graded') === 'pending_essay')
                            <span class="badge" style="background:#fef3c7;color:#92400e;font-size:10px">Chờ chấm</span>
                            @else
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:10px">Đã chấm</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <strong
                                style="font-size:15px;color:{{ $a->score >= $quiz->pass_score ? '#10b981' : '#ef4444' }}">{{
                                number_format($a->score, 2) }}</strong>
                        </td>
                        <td class="text-right">
                            <a href="/admincp/center/quiz/attempt/{{ $a->id }}" class="btn btn-xs btn-default"
                                style="border-radius:6px">Xem/Chấm</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding:40px;color:#94a3b8">Chưa có lượt làm</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (request('open_settings'))
            const settingsBox = document.getElementById('settings_form');
        if (settingsBox) settingsBox.style.display = 'block';
        @endif
    });
</script>
@stop
