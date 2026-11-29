@extends("trungtam.center_gv_master")
@section("page_title", "Danh sách nộp bài - " . $hw->tieu_de)
@section("content")
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #0f172a;
            --accent: #2563eb;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --bg-main: #f8fafc;
            --border: #e2e8f0;
        }

        * {
            font-family: 'Inter', sans-serif
        }

        .submissions-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .sub-header {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .sub-header h2 {
            margin: 0;
            font-weight: 800;
            font-size: 24px;
            color: var(--primary);
        }

        .sub-header .meta {
            margin-top: 10px;
            display: flex;
            gap: 20px;
            color: #64748b;
            font-size: 14px;
        }

        .sub-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .sub-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sub-table th {
            background: #f8fafc;
            padding: 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        .sub-table td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .sub-table tr:last-child td {
            border-bottom: none;
        }

        .sub-table tr:hover {
            background: #fbfcfe;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-weight: 700;
            object-fit: cover;
        }

        .student-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--primary);
            line-height: 1.2;
        }

        .student-ms {
            font-size: 11px;
            color: #94a3b8;
        }

        .submission-preview {
            margin-top: 8px;
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
            max-width: 420px;
        }

        .submission-preview .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-right: 8px;
            margin-top: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .sub-badge {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
        }

        .sub-badge.not-submitted {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .sub-badge.submitted {
            background: #dcfce7;
            color: #059669;
        }

        .sub-badge.graded {
            background: #dcfce7;
            color: #059669;
        }

        .btn-grade {
            background: var(--accent);
            color: #fff;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.1s;
        }

        .btn-grade:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-view {
            background: #fff;
            color: #64748b;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-delete-sub {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 10px;
            background: #fef2f2; color: #dc2626; border: 1px solid #fca5a5;
            cursor: pointer; transition: all .2s ease;
        }
        .btn-delete-sub:hover {
            background: #dc2626; color: #fff; border-color: #dc2626;
            transform: translateY(-1px);
        }

        .hw-modal { position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; z-index: 999999 !important; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .hw-modal-backdrop { position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; background: rgba(15, 23, 42, 0.6) !important; backdrop-filter: blur(4px); animation: hw-fadeIn .2s ease-out; z-index: 1000000 !important; }
        .hw-modal-content { position: relative !important; z-index: 1000001 !important; width: 100%; max-width: 480px; background: #fff !important; border-radius: 20px !important; box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35) !important; border: 1px solid #e2e8f0 !important; overflow: hidden; animation: hw-scaleIn .2s ease-out; }
        @keyframes hw-fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes hw-scaleIn { from { opacity: 0; transform: scale(.95); } to { opacity: 1; transform: scale(1); } }
        .hw-modal-header { padding: 22px 24px 16px; display: flex; align-items: center; gap: 14px; border-bottom: 1px solid #f1f5f9; }
        .hw-modal-icon.danger { width: 44px; height: 44px; border-radius: 12px; background: #fef2f2; color: #dc2626; font-size: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .hw-modal-title { font-size: 18px; font-weight: 800; color: #0f172a; flex: 1; }
        .hw-modal-close { border: none; background: transparent; font-size: 24px; color: #94a3b8; cursor: pointer; padding: 0 4px; line-height: 1; transition: color .2s; }
        .hw-modal-close:hover { color: #0f172a; }
        .hw-modal-body { padding: 20px 24px; font-size: 14px; color: #334155; line-height: 1.6; }
        .hw-modal-footer { padding: 16px 24px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 12px; background: #f8fafc; border-top: 1px solid #f1f5f9; }
        .hw-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; }
        .hw-btn-ghost { background: #f8fafc; border: 1.5px solid #e2e8f0; color: #64748b; }
        .hw-btn-ghost:hover { background: #f1f5f9; color: #334155; }
        .hw-btn-danger { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #fff; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3); }
        .hw-btn-danger:hover { box-shadow: 0 6px 18px rgba(220, 38, 38, 0.4); transform: translateY(-1px); }

        .exam-result-row {
            display: grid;
            grid-template-columns: 2.2fr 1fr 2fr 1.6fr;
            gap: 20px;
            align-items: center;
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            transition: background .15s ease;
        }
        .exam-result-row:last-child { border-bottom: none; }
        .exam-result-row:hover { background: #fbfcfe; }
        .res-col-exam .res-exam-title {
            font-size: 15px; font-weight: 800; color: #0f172a; text-decoration: none;
            display: block; margin-bottom: 5px; line-height: 1.35;
        }
        .res-class-badge {
            font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px;
            display: flex; align-items: center; gap: 6px;
        }
        .res-class-badge i { color: #94a3b8; }
        .res-time {
            font-size: 11.5px; color: #94a3b8; display: flex; align-items: center; gap: 5px;
        }
        .res-col-meta { font-size: 12.5px; color: #64748b; line-height: 1.8; }
        .res-meta-line { display: flex; align-items: center; gap: 6px; }
        .res-meta-line i { color: #94a3b8; width: 14px; text-align: center; }
        .res-col-student .res-student-header { font-size: 14px; color: #1e293b; margin-bottom: 4px; }
        .res-col-student .res-student-header strong { color: #0f172a; font-weight: 800; margin-right: 4px; }
        .res-student-email { font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px; margin-bottom: 2px; }
        .res-student-dept { font-size: 11.5px; color: #94a3b8; display: flex; align-items: center; gap: 6px; }
        .res-col-score { display: flex; flex-direction: column; align-items: flex-end; }
        .res-score-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
        .res-check-icon { font-size: 18px; }
        .res-score-val { font-size: 15px; font-weight: 800; color: #0f172a; font-family: monospace; }
        .res-progress-wrap { width: 140px; height: 10px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .res-progress-bar { height: 100%; border-radius: 999px; transition: width .4s ease; }
        .res-view-link { font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none; }
        .res-view-link:hover { text-decoration: underline; }
        .center-form-select__button {
            height: 42px !important;
            min-height: 42px !important;
            border-radius: 10px !important;
            border-color: #dbe4f0 !important;
            background: #f8fafc !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #334155 !important;
        }
        .center-form-select.is-open .center-form-select__button {
            border-color: #2563eb !important;
            background: #fff !important;
        }
    </style>

    <div class="submissions-container">
        <div class="sub-header">
            <div style="display:flex; justify-content: space-between; align-items: center;">
                <div>
                    <a href="{{ route('center.gv.homework') }}"
                        style="color:var(--accent); text-decoration:none; font-size:13px; font-weight:600; display:flex; align-items:center; gap:5px; margin-bottom:12px">
                        <i class="fa fa-arrow-left"></i> Quay lại
                    </a>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
                        <span style="display:inline-block;width:5px;height:24px;background:#ea580c;border-radius:3px"></span>
                        <h2 style="margin:0;font-size:22px;font-weight:800;color:#1e293b">Quản lý Kết quả thi</h2>
                    </div>
                    @if(!empty($hw->is_jlpt))
                        <div style="display:inline-flex;align-items:center;gap:6px;background:#F2F4F7;color:#0D1830;border:1px solid #cbd5e1;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:8px">
                            <i class="fa fa-graduation-cap" style="color:#55708F"></i> Kết quả thi và kiểm tra JLPT
                        </div>
                    @endif
                    <h3 style="margin:0 0 6px;font-size:18px;font-weight:800;color:#0f172a">{{ $hw->tieu_de }}</h3>
                    @if(!empty($hw->is_jlpt))
                        <div style="font-size:13px;color:#55708F;margin-top:4px">
                            <i class="fa fa-info-circle"></i> Đề thi &amp; kiểm tra trắc nghiệm đã được hệ thống tự động ghi nhận và tính điểm. Giáo viên xem kết quả và chi tiết bài làm của học viên dưới đây.
                        </div>
                    @endif
                    <div class="meta">
                        <span><i class="fa fa-users"></i> {{ count($students) }} Học viên</span>
                        @if(!empty($hw->scope_label))
                            <span><i class="fa fa-sitemap"></i> {{ $hw->scope_label }}</span>
                        @endif

                        @if(!empty($hw->selected_class_name))
                            <span><i class="fa fa-university"></i> Lớp đang chấm: {{ $hw->selected_class_name }}</span>
                        @endif

                        <span><i class="fa fa-clock-o"></i> Hạn nộp:
                            {{ $hw->han_nop ? \Carbon\Carbon::parse($hw->han_nop)->format('H:i · d/m/Y') : '—' }}
                        </span>
                    </div>
                    @if(!empty($hw->scope_classes) && count($hw->scope_classes))
                        <div style="margin-top:10px;font-size:12px;color:#64748b">
                            Chọn lớp để chấm:
                            <span style="display:inline-flex;flex-wrap:wrap;gap:8px;vertical-align:middle;margin-left:6px">
                                @foreach($hw->scope_classes as $scopeClass)
                                    <a href="{{ $scopeClass->submission_link }}"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;text-decoration:none;font-weight:700;font-size:11px;border:1px solid {{ (int) $hw->selected_class_id === (int) $scopeClass->id ? '#2563eb' : '#cbd5e1' }};background:{{ (int) $hw->selected_class_id === (int) $scopeClass->id ? '#eff6ff' : '#fff' }};color:{{ (int) $hw->selected_class_id === (int) $scopeClass->id ? '#1d4ed8' : '#475569' }}">
                                        <span>{{ $scopeClass->ten_lop }}</span>
                                        <span style="background:{{ (int) $hw->selected_class_id === (int) $scopeClass->id ? '#dbeafe' : '#f1f5f9' }};color:{{ (int) $hw->selected_class_id === (int) $scopeClass->id ? '#1d4ed8' : '#64748b' }};padding:2px 6px;border-radius:999px">{{ $scopeClass->student_count }} HV</span>
                                    </a>
                                @endforeach

                                @if(!empty($hw->program_id))
                                    <a href="{{ route('center.gv.homework.submissions', ['id' => $hw->id]) }}"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;text-decoration:none;font-weight:700;font-size:11px;border:1px solid {{ empty($hw->selected_class_id) ? '#2563eb' : '#cbd5e1' }};background:{{ empty($hw->selected_class_id) ? '#eff6ff' : '#fff' }};color:{{ empty($hw->selected_class_id) ? '#1d4ed8' : '#475569' }}">
                                        Tất cả lớp
                                    </a>
                                @endif

                            </span>
                        </div>
                    @endif
                </div>
                <div style="text-align:right">
                    <div style="font-size:32px; font-weight:900; color:var(--success)">
                        {{ $students->filter(fn($s) => $s->submission && empty($s->is_orphan_submission))->count() }}/{{ $hw->active_student_count ?? count($students) }}</div>
                    <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase">Đã nộp bài</div>
                    @if(($hw->orphan_submission_count ?? 0) > 0)
                        <div style="margin-top:4px;font-size:11px;color:#b45309">{{ $hw->orphan_submission_count }} bài nộp không còn trong danh sách lớp</div>
                    @endif
                </div>
            </div>
        </div>

        <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;gap:14px;flex-wrap:wrap">
            <div style="position:relative;flex:1 1 280px">
                <i class="fa fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8"></i>
                <input
                    type="text"
                    id="subStudentSearch"
                    placeholder="Tìm kiếm theo mã học viên, họ và tên..."
                    style="width:100%;height:42px;border:1px solid #dbe4f0;border-radius:10px;padding:0 36px 0 38px;font-size:13px;background:#f8fafc;outline:none"
                >
                <button type="button" id="subSearchClear" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#94a3b8;cursor:pointer;display:none">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div style="min-width:210px">
                <x-center.form-select
                    id="subStatusFilter"
                    name="status_filter"
                    :options="[
                        ['value' => 'all', 'label' => 'Tất cả trạng thái'],
                        ['value' => 'submitted', 'label' => !empty($hw->is_jlpt) ? 'Đã có kết quả' : 'Đã nộp bài'],
                        ['value' => 'not-submitted', 'label' => 'Chưa nộp bài'],
                    ]"
                    selected="all"
                    :show-placeholder="false"
                />
            </div>

            <div id="subFilterCount" style="font-size:12px;font-weight:600;color:#64748b;white-space:nowrap;margin-left:auto">
                Hiển thị {{ count($students) }} / {{ count($students) }} học viên
            </div>
        </div>

        @if(!empty($hw->is_jlpt))
            <div class="exam-results-list" id="subItemsContainer" style="margin-top:14px">
                @foreach($students as $sv)
                    @php
                        $sub = $sv->submission;
                        $score = $sub ? ($sub->final_score ?? $sub->diem ?? $sub->auto_score ?? null) : null;
                        $maxScore = $sub ? ($sub->max_score ?? $hw->total_score ?? 10) : ($hw->total_score ?? 10);
                        if ($maxScore <= 0) $maxScore = 10;
                        $scoreFloat = null !== $score ? (float)$score : null;
                        $pct = null !== $scoreFloat ? (int)round(min(100, max(0, ($scoreFloat / $maxScore) * 100))) : 0;
                        $passed = null !== $scoreFloat && $scoreFloat >= ($hw->pass_score ?? ($maxScore * 0.5));
                        $scoreDisplay = null !== $scoreFloat
                            ? ((floor($scoreFloat) == $scoreFloat ? (int)$scoreFloat : number_format($scoreFloat, 1)) . '/' . (floor($maxScore) == $maxScore ? (int)$maxScore : $maxScore))
                            : '—';
                        $qCount = $sub->question_count ?? ($hw->total_questions ?: 10);
                        $duration = $sub->duration ?? '2 phút';
                        $attemptNo = $sub->attempt_no ?? 1;
                        $subTime = $sub ? date('Y-m-d H:i:s', strtotime($sub->ngay_nop ?? $sub->created_at)) : null;
                    @endphp
                    <div class="exam-result-row"
                         data-student-row
                         data-masv="{{ e(mb_strtolower($sv->masv)) }}"
                         data-fullname="{{ e(mb_strtolower(trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')))) }}"
                         data-status="{{ $sub ? 'submitted' : 'not-submitted' }}">

                        <div class="res-col res-col-exam">
                            <div class="res-exam-title">{{ $hw->tieu_de }}</div>
                            <div class="res-class-badge">
                                <i class="fa fa-id-card-o"></i> <strong>{{ $sv->ma_lop ?? ('LHP'.$sv->center_lhp_id) }}</strong>
                                <span class="res-class-name">- {{ $sv->ten_lop ?? $hw->scope_label }}</span>
                            </div>
                            <div class="res-time">
                                <i class="fa fa-clock-o"></i> Thời gian thi: {{ $subTime ?: 'Chưa nộp bài' }}
                            </div>
                        </div>

                        <div class="res-col res-col-meta">
                            <div class="res-meta-line"><i class="fa fa-question-circle-o"></i> <span>{{ $qCount }}câu</span></div>
                            <div class="res-meta-line"><i class="fa fa-clock-o"></i> <span>{{ $duration }}</span></div>
                            <div class="res-meta-line"><i class="fa fa-repeat"></i> <span>Lần thi: {{ $attemptNo }}</span></div>
                        </div>

                        <div class="res-col res-col-student">
                            <div class="res-student-header">
                                <strong>{{ $sv->masv }}</strong> {{ $sv->hodem }} {{ $sv->ten }}
                            </div>
                            <div class="res-student-email">
                                <i class="fa fa-envelope-o"></i> <span>{{ $sv->email ?? ($sv->masv . '@student.edu.vn') }}</span>
                            </div>
                            <div class="res-student-dept">
                                <i class="fa fa-users"></i> <span>chưa có chức vụ - {{ $sv->ten_lop ?? 'chưa có phòng ban' }}</span>
                            </div>
                        </div>

                        <div class="res-col res-col-score">
                            @if($sub)
                                <div class="res-score-row">
                                    <i class="fa fa-check-square res-check-icon" style="color:{{ $passed ? '#10b981' : '#cbd5e1' }}"></i>
                                    <span class="res-score-val">{{ $scoreDisplay }}</span>
                                </div>
                                <div class="res-progress-wrap">
                                    <div class="res-progress-bar" style="width:{{ max(4, $pct) }}%;background:{{ $passed ? '#10b981' : ($pct > 0 ? '#10b981' : '#cbd5e1') }}"></div>
                                </div>
                                <div style="margin-top:6px;display:flex;align-items:center;gap:10px">
                                    <a href="{{ route('center.gv.homework.grading', $sub->id) }}" class="res-view-link">Xem chi tiết <i class="fa fa-arrow-right"></i></a>
                                    @if(Route::has('center.gv.homework.delete_submission'))
                                        <button type="button" class="btn-delete-sub" style="width:28px;height:28px;font-size:11px" onclick="triggerDeleteSubmissionModal('{{ route('center.gv.homework.delete_submission', $sub->id) }}', '{{ e(trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? ''))) }}')" title="Xóa bài nộp">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            @else
                                <span class="sub-badge not-submitted" style="font-size:12px;padding:6px 14px">Chưa nộp bài</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="sub-card">
                <table class="sub-table">
                    <thead>
                        <tr>
                            <th>Học viên</th>
                            <th>Trạng thái</th>
                            <th>Ngày nộp</th>
                            <th>Điểm</th>
                            <th style="text-align:right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $sv)
                            @php
                                $sub = $sv->submission;
                                $gradingStatus = (string) ($sub->grading_status ?? '');
                                $isPublished = (int) ($sub->is_result_published ?? 0) === 1;
                            @endphp
                            <tr data-student-row
                                data-masv="{{ e(mb_strtolower($sv->masv)) }}"
                                data-fullname="{{ e(mb_strtolower(trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')))) }}"
                                data-status="{{ $sub ? 'submitted' : 'not-submitted' }}">
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar">{{ substr($sv->ten, 0, 1) }}</div>
                                        <div>
                                            <div class="student-name">{{ $sv->hodem }} {{ $sv->ten }}</div>
                                            <div class="student-ms">
                                                {{ $sv->masv }}
                                                @if(!empty($sv->ten_lop))· {{ $sv->ten_lop }}@endif
                                                @if(!empty($sub->attempt_no))· Lượt {{ $sub->attempt_no }}@endif
                                                @if(!empty($sv->is_orphan_submission))
                                                    <span style="color:#b45309;font-weight:700">· Không còn trong danh sách lớp</span>
                                                @endif
                                            </div>
                                            @if($sub)
                                                @php
                                                    $answerMap = json_decode($sub->quiz_answers ?? '{}', true) ?: [];
                                                    $hasText = filled($sub->noi_dung_bai_lam ?? null);
                                                    $hasFile = filled($sub->file_dinh_kem ?? null);
                                                    $answeredCount = collect($answerMap)->filter(function ($answer) {
                                                        if (is_array($answer)) {
                                                            return count(array_filter($answer, fn($item) => filled($item))) > 0;
                                                        }

                                                        return filled($answer);
                                                    })->count();
                                                @endphp
                                                <div class="submission-preview">
                                                    @if($hasText)
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($sub->noi_dung_bai_lam), 110) }}
                                                    @else
                                                        <span style="color:#94a3b8;font-style:italic">Không có phần mô tả văn bản.</span>
                                                    @endif

                                                    <div>
                                                        @if($hasFile)
                                                            <span class="pill"><i class="fa fa-paperclip"></i> Có file đính kèm</span>
                                                        @endif
                                                        @if($answeredCount > 0)
                                                            <span class="pill"><i class="fa fa-list-check"></i> {{ $answeredCount }} câu đã trả lời</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if(!$sub)
                                        <span class="sub-badge not-submitted">Chưa nộp</span>
                                    @elseif($isPublished)
                                        <span class="sub-badge graded">Đã chấm</span>
                                    @elseif($gradingStatus === 'pending_manual')
                                        <span class="sub-badge submitted">Chờ chấm tự luận</span>
                                    @elseif($gradingStatus === 'auto_graded')
                                        <span class="sub-badge submitted">Đã chấm</span>
                                    @elseif(in_array($gradingStatus, ['fully_graded'], true))
                                        <span class="sub-badge graded">Đã chấm, chờ công bố</span>
                                    @elseif($sub->ngay_cham)
                                        <span class="sub-badge graded">Đã chấm</span>
                                    @else
                                        <span class="sub-badge submitted">Mới nộp</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sub)
                                        <div style="font-size:13px; color:#334155">
                                            {{ \Carbon\Carbon::parse($sub->ngay_nop ?? $sub->created_at)->format('H:i · d/m/Y') }}</div>
                                    @else
                                        <span style="color:#cbd5e1">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sub && (($sub->final_score ?? null) !== null || $sub->diem !== null))
                                        <div style="font-size:16px; font-weight:800; color:var(--success)">{{ $sub->final_score ?? $sub->diem }}</div>
                                    @else
                                        <span style="color:#cbd5e1">—</span>
                                    @endif
                                </td>
                                <td style="text-align:right">
                                    @if($sub)
                                        <div style="display:inline-flex;align-items:center;gap:8px">
                                            <a href="{{ route('center.gv.homework.grading', $sub->id) }}" class="btn-grade">
                                                {{ in_array($gradingStatus, ['fully_graded', 'published'], true) || $sub->ngay_cham ? 'Xem / cập nhật' : 'Chấm điểm' }}
                                            </a>
                                            @if(Route::has('center.gv.homework.delete_submission'))
                                                <button type="button" class="btn-delete-sub" onclick="triggerDeleteSubmissionModal('{{ route('center.gv.homework.delete_submission', $sub->id) }}', '{{ e(trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? ''))) }}')" title="Xóa bài nộp">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span style="font-size:12px; color:#94a3b8; font-style:italic">Vắng mặt</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div id="deleteSubmissionModal" class="hw-modal" style="display:none">
        <div class="hw-modal-backdrop" onclick="closeDeleteSubmissionModal()"></div>
        <div class="hw-modal-content">
            <div class="hw-modal-header">
                <div class="hw-modal-icon danger">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <div class="hw-modal-title">Xác nhận xóa bài nộp</div>
                <button type="button" class="hw-modal-close" onclick="closeDeleteSubmissionModal()">&times;</button>
            </div>
            <div class="hw-modal-body">
                <p id="deleteModalMessage">Bạn có chắc chắn muốn xóa bài nộp về nhà này của học viên?</p>
                <small style="color:#64748b;display:block;margin-top:6px">Hành động này sẽ xóa triệt để dữ liệu bài nộp và các tệp đính kèm audio/file trên server. Dữ liệu không thể khôi phục sau khi xóa.</small>
            </div>
            <div class="hw-modal-footer">
                <button type="button" class="hw-btn hw-btn-ghost" onclick="closeDeleteSubmissionModal()">Hủy bỏ</button>
                <form id="deleteSubmissionForm" method="POST" style="margin:0">
                    @csrf
                    <button type="submit" class="hw-btn hw-btn-danger">
                        <i class="fa fa-trash"></i> Xóa bài nộp
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    (function () {
        const studentSearch = document.getElementById('subStudentSearch');
        const searchClear = document.getElementById('subSearchClear');
        const statusFilter = document.getElementById('subStatusFilter');
        const countDisplay = document.getElementById('subFilterCount');
        const rows = Array.from(document.querySelectorAll('[data-student-row]'));

        function applyFilter() {
            const query = (studentSearch ? studentSearch.value.trim().toLowerCase() : '');
            const selectedStatus = statusFilter ? statusFilter.value : 'all';

            if (searchClear) {
                searchClear.style.display = query !== '' ? 'block' : 'none';
            }

            let visible = 0;
            rows.forEach(function (row) {
                const masv = row.dataset.masv || '';
                const fullname = row.dataset.fullname || '';
                const status = row.dataset.status || '';

                const matchesQuery = query === '' || masv.includes(query) || fullname.includes(query);
                const matchesStatus = selectedStatus === 'all' || status === selectedStatus;

                if (matchesQuery && matchesStatus) {
                    row.style.display = '';
                    visible += 1;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countDisplay) {
                countDisplay.textContent = 'Hiển thị ' + visible + ' / ' + rows.length + ' học viên';
            }
        }

        if (studentSearch) {
            studentSearch.addEventListener('input', applyFilter);
        }

        if (searchClear) {
            searchClear.addEventListener('click', function () {
                studentSearch.value = '';
                studentSearch.focus();
                applyFilter();
            });
        }

        if (statusFilter) {
            statusFilter.addEventListener('change', applyFilter);
        }
    })();

    function triggerDeleteSubmissionModal(actionUrl, studentName) {
        const modal = document.getElementById('deleteSubmissionModal');
        const form = document.getElementById('deleteSubmissionForm');
        const msg = document.getElementById('deleteModalMessage');

        if (!modal || !form || !msg) return;

        form.action = actionUrl;
        msg.innerHTML = 'Bạn có chắc chắn muốn xóa bài nộp về nhà này của học viên <strong>' + (studentName || 'học viên') + '</strong>?';
        modal.style.display = 'flex';
    }

    function closeDeleteSubmissionModal() {
        const modal = document.getElementById('deleteSubmissionModal');

        if (modal) modal.style.display = 'none';
    }
    </script>
@endsection
