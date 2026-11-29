@extends($reportLayout ?? 'trungtam.center_gv_master')
@section('page_title', 'Báo cáo kết quả học tập')
@section('content')
<style>
.assessment-report { --report-border:#e2e8f0; }
.assessment-report .report-panel { background:#fff; border:1px solid var(--report-border); border-radius:14px; padding:20px; }
.assessment-report > .center-pagination-wrapper { margin-top:16px; }
.assessment-report .report-picker { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; padding-bottom:18px; border-bottom:1px solid var(--report-border); }
.assessment-report .report-picker.has-line { grid-template-columns:minmax(0,.6fr) repeat(2,minmax(0,1fr)); }
.assessment-report .report-picker label { display:block; margin-bottom:7px; color:#475569; font-size:13px; font-weight:700; }
.assessment-report .report-picker select { width:100%; height:42px; padding:0 12px; border:1px solid #cbd5e1; border-radius:9px; background:#fff; color:#0d1b3d; font-size:13px; }
.assessment-report .report-picker select:disabled { background:#f8fafc; color:#94a3b8; }
.assessment-report .report-date-filter { display:flex; align-items:end; flex-wrap:wrap; gap:10px; padding:16px 0 0; }
.assessment-report .report-date-field { display:flex; flex-direction:column; gap:6px; }
.assessment-report .report-date-field label { color:#475569; font-size:12px; font-weight:700; }
.assessment-report .report-date-field .center-form-date { width:170px; }
.assessment-report .report-date-submit { min-height:38px; padding:0 16px; border:0; border-radius:9px; background:var(--primary-color); color:#fff; font-size:12px; font-weight:700; cursor:pointer; }
.assessment-report .report-date-submit:hover { opacity:.88; }
.assessment-report .report-date-field label { margin:0; }
.assessment-report .report-date-submit { box-sizing:border-box; height:42px; min-height:42px; margin:0; line-height:normal; }
.assessment-report .report-period-note { display:flex; align-items:center; gap:7px; margin:16px 0 0; padding-top:12px; border-top:1px solid var(--report-border); color:#64748b; font-size:12px; }
.assessment-report .report-period-note strong { color:#334155; }
.assessment-report .report-toolbar { display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; padding:16px 0; }
.assessment-report .report-search { position:relative; display:flex; gap:8px; flex:1 1 280px; max-width:520px; }
.assessment-report .report-search input { flex:1; min-width:0; height:38px; padding:0 12px 0 35px; border:1px solid #cbd5e1; border-radius:9px; font-size:13px; }
.assessment-report .report-search > .fa-search { position:absolute; top:12px; left:12px; color:#94a3b8; }
.assessment-report .report-search button,.assessment-report .report-export { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:38px; padding:0 14px; border:0; border-radius:9px; background:var(--primary-color); color:#fff; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap; cursor:pointer; }
.assessment-report .report-search button:hover,.assessment-report .report-export:hover { color:#fff; opacity:.88; text-decoration:none; }
.assessment-report .report-search-reset { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:0 14px; border:1px solid #cbd5e1; border-radius:9px; background:#fff; color:#475569; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap; }
.assessment-report .report-search-reset:hover,.assessment-report .report-search-reset:focus-visible { border-color:var(--primary-color); color:var(--primary-color); text-decoration:none; }
.assessment-report .report-count { color:#64748b; font-size:13px; }
.assessment-report .report-actions { display:flex; align-items:center; gap:15px; margin-left:auto; }
.assessment-report .report-export.is-disabled { background:#cbd5e1; cursor:default; }
.assessment-report .report-title { margin:0 0 12px; color:#0d1b3d; font-size:16px; font-weight:800; }
.assessment-report .report-note { margin:0 0 16px; color:#64748b; font-size:12px; line-height:1.5; }
.assessment-report .report-table th { text-align:center; white-space:nowrap; }
.assessment-report .report-table th:nth-child(2),.assessment-report .report-table th:nth-child(3),.assessment-report .report-table .report-student td:nth-child(2),.assessment-report .report-table .report-student td:nth-child(3) { text-align:left; }
.assessment-report .report-table td { text-align:center; white-space:nowrap; }
.assessment-report .report-table .report-correct { color:#166534; font-weight:800; }
.assessment-report .report-table .report-wrong { color:#b91c1c; font-weight:800; }
.assessment-report .report-table .report-muted { color:#94a3b8; }
.assessment-report .report-table .report-alert { background:#fee2e2 !important; color:#b91c1c; font-weight:800; }
.assessment-report .report-table .report-totals td { background:#f8fafc; font-weight:700; }
.assessment-report .report-table .report-totals td:first-child { text-align:left; }
.assessment-report .report-question-button { padding:0; border:0; background:none; color:var(--primary-color); font:inherit; font-weight:inherit; text-decoration:underline dotted; text-underline-offset:4px; cursor:pointer; }
.assessment-report .report-question-button:hover,.assessment-report .report-question-button:focus-visible { text-decoration-style:solid; }
.report-question-dialog { width:min(720px,calc(100vw - 292px)); max-height:min(80vh,800px); padding:0; border:0; border-radius:16px; box-shadow:0 24px 70px rgba(15,23,42,.24); color:#0d1b3d; transform:translateX(130px); }
.report-question-dialog::backdrop { background:rgba(15,23,42,.58); }
.report-question-dialog .report-dialog-header { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 22px; border-bottom:1px solid #e2e8f0; }
.report-question-dialog .report-dialog-header h2 { margin:0; font-size:19px; font-weight:800; }
.report-question-dialog .report-dialog-close { width:34px; height:34px; border:0; border-radius:8px; background:#f1f5f9; color:#475569; font-size:22px; cursor:pointer; }
.report-question-dialog .report-dialog-body { max-height:calc(min(80vh,800px) - 72px); overflow-y:auto; padding:22px; }
.report-question-dialog .report-question-label { margin:0 0 14px; color:#64748b; font-size:13px; font-weight:700; }
.report-question-dialog .report-question-content { margin-bottom:18px; font-size:16px; line-height:1.7; overflow-wrap:anywhere; }
.report-question-dialog .report-question-content img,.report-question-dialog .report-answer img { max-width:100%; height:auto; }
.report-question-dialog .report-answer-heading { margin:0 0 10px; color:#c87b37; font-size:14px; font-weight:700; }
.report-question-dialog .report-answer-list { display:grid; gap:10px; margin:0; padding:0; list-style:none; }
.report-question-dialog .report-answer { padding:12px 14px; border:1px solid #dbe2ea; border-radius:9px; font-size:14px; line-height:1.6; overflow-wrap:anywhere; }
.report-question-dialog .report-correct-answer { margin-top:18px; padding:14px 16px; border:1px solid #bbebca; border-radius:9px; background:#f0fdf4; color:#166534; font-size:14px; line-height:1.6; }
.report-question-dialog .report-correct-answer strong { display:block; margin-bottom:4px; }
.report-question-dialog .report-correct-answer-value + .report-correct-answer-value { margin-top:6px; }
.assessment-report .report-empty { display:flex; min-height:300px; flex-direction:column; align-items:center; justify-content:center; gap:13px; color:#94a3b8; text-align:center; }
.assessment-report .report-empty i { font-size:44px; }
.assessment-report .report-empty p { margin:0; font-size:17px; }
.assessment-report .report-empty small { font-size:13px; }
.report-loading-overlay { position:fixed; inset:0; z-index:10000; display:flex; align-items:center; justify-content:center; background:rgba(15,23,42,.18); }
.report-loading-overlay[hidden],.report-load-toast[hidden] { display:none; }
.report-loading-indicator { display:flex; align-items:center; gap:12px; padding:18px 24px; border-radius:14px; background:#fff; color:#0d1b3d; box-shadow:0 16px 40px rgba(15,23,42,.18); font-size:14px; font-weight:700; }
.report-loading-indicator i { color:var(--primary-color); font-size:22px; }
.report-load-toast { position:fixed; top:24px; right:24px; z-index:10001; display:flex; align-items:center; gap:9px; max-width:calc(100vw - 48px); padding:12px 16px; border:1px solid #a7f3d0; border-radius:10px; background:#ecfdf5; color:#047857; box-shadow:0 8px 24px rgba(15,23,42,.12); font-size:13px; font-weight:700; }
@media (max-width:700px) {
    .assessment-report .report-panel { padding:15px; }
    .assessment-report .report-picker { grid-template-columns:1fr; }
    .assessment-report .report-actions { margin-left:0; width:100%; justify-content:space-between; }
}
@media (max-width:768px) {
    .report-question-dialog { width:calc(100vw - 32px); transform:none; }
}
</style>

<div class="assessment-report">
    <x-center.page-header title="Báo cáo kết quả học tập" description="Theo dõi bài tập, bài kiểm tra và bài thi theo lớp học" icon="fa-bar-chart" />

    <div class="report-panel">
        <div class="report-picker {{ $showLineFilter ? 'has-line' : '' }}">
            @if($showLineFilter)
                <form method="get" action="{{ route($reportRoute) }}">
                    <label for="report-line">Chương trình</label>
                    <select id="report-line" name="line">
                        <option value="">Tất cả</option>
                        @foreach($lines as $lineKey => $lineLabel)
                            <option value="{{ $lineKey }}" @selected($activeLine === $lineKey)>{{ $lineLabel }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
            <form method="get" action="{{ route($reportRoute) }}">
                @if($activeLine)<input type="hidden" name="line" value="{{ $activeLine }}">@endif
                @if($from)<input type="hidden" name="from" value="{{ $from }}">@endif
                @if($to)<input type="hidden" name="to" value="{{ $to }}">@endif
                <x-center.searchable-select
                    id="report-class"
                    name="class_id"
                    label="Lớp học"
                    :placeholder="'Chọn lớp học'"
                    :options="$classes->map(fn ($item) => [
                        'value' => (string)$item->id,
                        'label' => $item->ten_lop . ' · ' . $item->ma_lop,
                        'keywords' => $item->ten_lop . ' ' . $item->ma_lop,
                    ])->values()->all()"
                    :selected="$class ? (string)$class->id : ''"
                    search-placeholder="Tìm tên hoặc mã lớp..."
                />
            </form>
            <form method="get" action="{{ route($reportRoute) }}">
                @if($activeLine)<input type="hidden" name="line" value="{{ $activeLine }}">@endif
                @if($class)<input type="hidden" name="class_id" value="{{ $class->id }}">@endif
                @if($from)<input type="hidden" name="from" value="{{ $from }}">@endif
                @if($to)<input type="hidden" name="to" value="{{ $to }}">@endif
                <label for="report-assessment">Bài đánh giá</label>
                <select id="report-assessment" name="assessment" @disabled(!$class)>
                    <option value="">Chọn bài tập, bài kiểm tra hoặc bài thi</option>
                    @foreach($assessments as $item)
                        <option value="{{ $item->key }}" @selected($assessment && $assessment->key === $item->key)>{{ $item->type_label }} · {{ $item->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($report)
            <form class="report-date-filter" method="get" action="{{ route($reportRoute) }}">
                @if($activeLine)<input type="hidden" name="line" value="{{ $activeLine }}">@endif
                <input type="hidden" name="class_id" value="{{ $class->id }}">
                <input type="hidden" name="assessment" value="{{ $assessment->key }}">
                @if(request('student_search'))<input type="hidden" name="student_search" value="{{ request('student_search') }}">@endif
                <div class="report-date-field">
                    <label for="report-from_visible">Từ ngày nộp</label>
                    <x-center.form-date id="report-from" name="from" label="Từ ngày nộp" :value="$from" />
                </div>
                <div class="report-date-field">
                    <label for="report-to_visible">Đến ngày nộp</label>
                    <x-center.form-date id="report-to" name="to" label="Đến ngày nộp" :value="$to" />
                </div>
                <button class="report-date-submit" type="submit">Lọc ngày</button>
                @if($from || $to)
                    <a class="report-search-reset" href="{{ route($reportRoute, array_filter(['line' => $activeLine, 'class_id' => $class->id, 'assessment' => $assessment->key, 'student_search' => request('student_search')])) }}">Đặt lại</a>
                @endif
            </form>
        @endif

        <div class="report-toolbar">
            @if($report)
                <form class="report-search" method="get" action="{{ route($reportRoute) }}">
                @if($activeLine)<input type="hidden" name="line" value="{{ $activeLine }}">@endif
                    <input type="hidden" name="class_id" value="{{ $class->id }}">
                    <input type="hidden" name="assessment" value="{{ $assessment->key }}">
                    @if($from)<input type="hidden" name="from" value="{{ $from }}">@endif
                    @if($to)<input type="hidden" name="to" value="{{ $to }}">@endif
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search" name="student_search" value="{{ request('student_search', '') }}" placeholder="Tìm mã hoặc tên học viên..." aria-label="Tìm học viên">
                    <button type="submit">Tìm</button>
                    @if(request('student_search'))
                        <a class="report-search-reset" href="{{ route($reportRoute, array_filter(['line' => $activeLine, 'class_id' => $class->id, 'assessment' => $assessment->key, 'from' => $from, 'to' => $to])) }}">Đặt lại</a>
                    @endif
                </form>
            @endif
            <div class="report-actions">
                <span class="report-count">Tổng số {{ $report ? $report['rows']->total() : 0 }} bản ghi</span>
                @if($report)
                    <a class="report-export" href="{{ route($exportRoute ?? 'center.gv.assessment-report.export', request()->only('line', 'class_id', 'assessment', 'student_search', 'from', 'to')) }}"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Xuất Excel</a>
                @else
                    <span class="report-export is-disabled" aria-disabled="true"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Xuất Excel</span>
                @endif
            </div>
        </div>

        @if(!$class || !$assessment)
            <div class="report-empty">
                <i class="fa fa-book" aria-hidden="true"></i>
                <p>{{ !$class ? 'Bạn chưa chọn lớp học' : 'Bạn chưa chọn bài đánh giá' }}</p>
                <small>{{ !$class ? 'Chọn lớp học ở phía trên để xem các bài của lớp.' : ($assessments->isEmpty() ? 'Lớp này chưa có bài tập, bài kiểm tra hoặc bài thi.' : 'Chọn một bài ở phía trên để xem báo cáo.') }}</small>
            </div>
        @else
            <h2 class="report-title">{{ $assessment->type_label }} · {{ $assessment->name }}</h2>
            <p class="report-note">Đ = đúng, S = sai, — = chưa có kết quả. Với bài tập, Đ/S chỉ áp dụng cho câu được chấm tự động. Mỗi học viên hiển thị lần nộp đầu tiên trong khoảng ngày lọc. Tỷ lệ đúng chia cho tổng học viên trong lớp; tỷ lệ sai gồm cả học viên chưa có kết quả. Tỷ lệ sai trên 40% được đánh dấu đỏ.</p>
            @if($report['rows']->isNotEmpty())
                <x-center.data-table :min-width="max(900, 550 + count($report['questions']) * 82)" layout="auto" label="Kết quả theo câu hỏi" table-class="report-table">
                    <x-slot:head>
                        <tr>
                            <th>STT</th><th>Mã học viên</th><th>Họ và tên</th><th>Số câu đúng / tổng số câu</th><th>Điểm</th>
                            @foreach($report['questions'] as $question)
                                <th><button type="button" class="report-question-button" data-report-question="{{ $loop->index }}" aria-haspopup="dialog" aria-label="Xem nội dung {{ $question['label'] }}" title="Nhấn để xem nội dung câu hỏi">{{ $question['label'] }}</button></th>
                            @endforeach
                        </tr>
                    </x-slot:head>
                    @foreach($report['rows'] as $student)
                        <tr class="report-student">
                            <td>{{ $report['rows']->firstItem() + $loop->index }}</td>
                            <td>{{ $student['masv'] }}</td>
                            <td>{{ $student['name'] }}</td>
                            <td><strong>{{ $student['correct'] }}/{{ $student['total'] }}</strong></td>
                            <td>{{ null === $student['score'] ? '—' : number_format((float)$student['score'], 2) }}</td>
                            @foreach($report['questions'] as $question)
                                @php($result = $student['results'][$question['key']] ?? null)
                                <td class="{{ null === $result ? 'report-muted' : ($result ? 'report-correct' : 'report-wrong') }}">{{ null === $result ? '—' : ($result ? 'Đ' : 'S') }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    @foreach(['correct' => 'Số học viên đúng', 'wrong' => 'Số học viên sai', 'correct_rate' => 'Tỷ lệ đúng', 'wrong_rate' => 'Tỷ lệ sai'] as $key => $label)
                        <tr class="report-totals">
                            <td colspan="5">{{ $label }}</td>
                            @foreach($report['questions'] as $question)
                                <td class="{{ 'wrong_rate' === $key && $question['needs_attention'] ? 'report-alert' : '' }}">
                                    {{ str_ends_with($key, '_rate') ? (null === $question[$key] ? '—' : number_format($question[$key], 1) . '%') : $question[$key] }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </x-center.data-table>
                <dialog id="report-question-dialog" class="report-question-dialog" aria-labelledby="report-question-dialog-title">
                    <div class="report-dialog-header">
                        <h2 id="report-question-dialog-title">Xem nội dung câu hỏi</h2>
                        <button type="button" class="report-dialog-close" aria-label="Đóng" onclick="this.closest('dialog').close()">&times;</button>
                    </div>
                    <div class="report-dialog-body">
                        @foreach($report['questions'] as $question)
                            <section class="report-question-panel" data-report-question-panel="{{ $loop->index }}" hidden>
                                <p class="report-question-label">{{ $question['label'] }}</p>
                                @php($questionContent = html_entity_decode($question['content'], ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                                <div class="report-question-content">{!! $questionContent !== strip_tags($questionContent) ? $questionContent : nl2br(e($questionContent)) !!}</div>
                                @if($question['answers'])
                                    <p class="report-answer-heading">Chọn đáp án đúng nhất.</p>
                                    <ul class="report-answer-list">
                                        @foreach($question['answers'] as $answer)
                                            @php($answerContent = html_entity_decode($answer, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                                            <li class="report-answer">{!! $answerContent !== strip_tags($answerContent) ? $answerContent : nl2br(e($answerContent)) !!}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if($question['correct_answers'])
                                    <div class="report-correct-answer">
                                        <strong>Đáp án đúng:</strong>
                                        @foreach($question['correct_answers'] as $correctAnswer)
                                            @php($correctAnswerContent = html_entity_decode($correctAnswer, ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                                            <div class="report-correct-answer-value">{!! $correctAnswerContent !== strip_tags($correctAnswerContent) ? $correctAnswerContent : nl2br(e($correctAnswerContent)) !!}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </section>
                        @endforeach
                    </div>
                </dialog>
            @else
                <div class="report-empty"><i class="fa fa-search" aria-hidden="true"></i><p>Không tìm thấy học viên phù hợp</p></div>
            @endif
            <p class="report-period-note">
                <i class="fa fa-calendar-o" aria-hidden="true"></i>
                <span>
                    @if($report['first_submission_date'])
                        Kết quả được ghi nhận từ ngày <strong>{{ date('d/m/Y', strtotime($periodFrom)) }}</strong> đến ngày <strong>{{ date('d/m/Y', strtotime($periodTo)) }}</strong>.
                    @else
                        Chưa có lượt nộp bài nào được ghi nhận
                        @if($from) từ ngày <strong>{{ date('d/m/Y', strtotime($from)) }}</strong> @endif
                        đến ngày <strong>{{ date('d/m/Y', strtotime($periodTo)) }}</strong>.
                    @endif
                </span>
            </p>
        @endif
    </div>
    @if($report && $report['rows']->isNotEmpty())
        <x-center.pagination :paginator="$report['rows']" :query="request()->except('page')" item-label="học viên" />
    @endif
</div>
<div class="report-loading-overlay" id="reportLoadingOverlay" role="status" aria-live="polite" hidden>
    <div class="report-loading-indicator"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang tải dữ liệu...</span></div>
</div>
<div class="report-load-toast" id="reportLoadToast" role="status" aria-live="polite" hidden>
    <i class="fa fa-check-circle" aria-hidden="true"></i><span>Đã tải dữ liệu thành công.</span>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const classSelect = document.getElementById('report-class');
    const assessmentSelect = document.getElementById('report-assessment');
    const loadingOverlay = document.getElementById('reportLoadingOverlay');
    const loadToast = document.getElementById('reportLoadToast');
    const storageKey = 'center-assessment-report-loading';

    function startLoading(type) {
        loadingOverlay.hidden = false;

        try {
            sessionStorage.setItem(storageKey, JSON.stringify({
                type,
                classId: classSelect.value,
                assessment: assessmentSelect.value,
                startedAt: Date.now()
            }));
        } catch (error) {}
    }

    function navigate(form, type) {
        startLoading(type);
        setTimeout(function () { form.submit(); }, 50);
    }

    function navigateLink(link) {
        startLoading('results');
        setTimeout(function () { window.location.assign(link.href); }, 50);
    }

    classSelect.addEventListener('change', function () {
        navigate(this.form, 'class');
    });

    const lineSelect = document.getElementById('report-line');
    if (lineSelect) {
        lineSelect.addEventListener('change', function () {
            navigate(this.form, 'class');
        });
    }

    assessmentSelect.addEventListener('change', function () {
        navigate(this.form, 'assessment');
    });

    const dateForm = document.querySelector('.assessment-report .report-date-filter');
    if (dateForm) {
        dateForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const from = this.elements.namedItem('from');
            const to = this.elements.namedItem('to');
            const toVisible = document.getElementById('report-to_visible');
            toVisible.setCustomValidity(from.value && to.value && from.value > to.value ? 'Ngày kết thúc phải từ ngày bắt đầu trở đi.' : '');
            if (!this.reportValidity()) return;
            navigate(this, 'results');
        });
        dateForm.elements.namedItem('to').addEventListener('change', function () {
            document.getElementById('report-to_visible').setCustomValidity('');
        });
    }

    const searchForm = document.querySelector('.assessment-report .report-search');
    if (searchForm) {
        searchForm.addEventListener('submit', function (event) {
            event.preventDefault();
            navigate(this, 'results');
        });
    }

    document.querySelectorAll('.assessment-report .report-search-reset, .assessment-report .center-pagination-wrapper a').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            navigateLink(this);
        });
    });

    let pending = null;
    try {
        pending = JSON.parse(sessionStorage.getItem(storageKey) || 'null');
        sessionStorage.removeItem(storageKey);
    } catch (error) {}

    const hasLoadedSelection = pending && Date.now() - pending.startedAt < 30000
        && pending.classId !== ''
        && pending.classId === classSelect.value
        && (pending.type === 'class' || pending.assessment === assessmentSelect.value)
        && (pending.type !== 'assessment' || document.querySelector('.assessment-report .report-title'));

    if (hasLoadedSelection) {
        loadToast.hidden = false;
        setTimeout(function () { loadToast.hidden = true; }, 3200);
    }

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            loadingOverlay.hidden = true;
            loadToast.hidden = true;
        }
    });

    const dialog = document.getElementById('report-question-dialog');

    if (!dialog) return;

    document.querySelectorAll('[data-report-question]').forEach(function (button) {
        button.addEventListener('click', function () {
            dialog.querySelectorAll('[data-report-question-panel]').forEach(function (panel) {
                panel.hidden = panel.dataset.reportQuestionPanel !== button.dataset.reportQuestion;
            });
            dialog.showModal();
        });
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });
});
</script>
@endsection
