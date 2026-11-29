@extends('trungtam.center_gv_master')
@section('page_title', 'Kết quả bài thi')
@section('content')
<style>
.exam-results .res-back { margin-bottom:14px; }
.exam-results .res-heading { background:#fff; border:1px solid var(--border); border-radius:14px; padding:17px 20px; margin-bottom:16px; }
.exam-results .res-heading h2 { margin:0; font-size:18px; font-weight:800; line-height:1.4; overflow-wrap:anywhere; }
.exam-results .res-heading p { margin:6px 0 0; font-size:12px; color:#64748b; }
.exam-results .res-card { background:#fff; border:1px solid var(--border); border-radius:14px; overflow:hidden; }
.exam-results .res-table { width:100%; min-width:760px; border-collapse:collapse; }
.exam-results .res-table th { background:#f8fafc; color:#64748b; font-size:12px; text-align:left; padding:12px 14px; }
.exam-results .res-table td { padding:13px 14px; border-top:1px solid var(--border); font-size:13px; vertical-align:middle; }
.exam-results .res-table td strong { color:var(--text); }
.exam-results .res-muted { color:#64748b; }
.exam-results .res-state { display:inline-block; border-radius:999px; padding:5px 9px; font-size:11px; font-weight:700; background:#eef2f7; color:#475569; }
.exam-results .res-state.pass { background:#e8f7ef; color:#166534; }
.exam-results .res-state.fail { background:#fef2f2; color:#b91c1c; }
.exam-results .res-state.pending { background:#fff7ed; color:#9a3412; }
.exam-results .res-link { display:inline-flex; align-items:center; gap:6px; border-radius:8px; padding:7px 10px; background:var(--primary-color); color:#fff; text-decoration:none; font-size:12px; font-weight:700; white-space:nowrap; }
.exam-results .res-link:hover { color:#fff; opacity:.85; text-decoration:none; }
.exam-results .res-empty { padding:25px 15px; text-align:center; color:#64748b; }
</style>

<div class="exam-results">
    <x-center.page-header title="Kết quả bài thi" icon="fa-bar-chart" />
    <x-center.form-button class="res-back" :href="$classId ? route('center.gv.kiemtra.class', ['classId' => $classId]) : route('center.gv.kiemtra')"><i class="fa fa-arrow-left"></i> {{ $classId ? 'Bài thi của lớp' : 'Quản lý bài thi' }}</x-center.form-button>

    <div class="res-heading">
        <h2>{{ $test->title }}</h2>
        <p>{{ $class ? $class->ten_lop . ' · ' : '' }}{{ $attempts->count() }} lượt nộp{{ $type === 'exam' ? ' · Điểm đạt: ' . $test->pass_score . '%' : '' }}</p>
    </div>

    <x-center.filter-bar
        :action="route('center.gv.kiemtra.results', ['type' => $type, 'id' => $test->id])"
        title="Tìm kết quả học viên"
        search-name="student_search"
        search-label="Học viên hoặc mã học viên"
        :search-value="$studentSearch"
        search-placeholder="Nhập tên hoặc mã học viên..."
        :reset-url="route('center.gv.kiemtra.results', ['type' => $type, 'id' => $test->id, 'class_id' => $classId])"
    >
        @if($classId)
            <x-slot name="fields"><input type="hidden" name="class_id" value="{{ $classId }}"></x-slot>
        @endif
    </x-center.filter-bar>

    <div class="res-card table-responsive">
        <table class="res-table">
            <thead><tr><th>Học viên</th><th>Mã học viên</th><th>Mã lượt thi</th><th>Điểm</th><th>Kết quả</th><th>Nộp lúc</th><th></th></tr></thead>
            <tbody>
                @forelse($attempts as $attempt)
                    <tr>
                        <td><strong>{{ $attempt->hodem }} {{ $attempt->ten }}</strong></td>
                        <td class="res-muted">{{ $attempt->masv }}</td>
                        <td class="res-muted">#{{ $attempt->id }}</td>
                        <td><strong>{{ $attempt->score_points !== null ? number_format((float)$attempt->score_points, 1) . ($attempt->total_points > 0 ? ' / ' . number_format((float)$attempt->total_points, 1) : '') . ' điểm' : '—' }}</strong>@if($attempt->is_pending_manual_grading) <span class="res-muted">(tạm tính)</span> @endif</td>
                        <td>
                            @if($attempt->is_pending_manual_grading)
                                <span class="res-state pending">Chờ chấm tự luận</span>
                            @elseif($attempt->passed === null)
                                <span class="res-state">Chưa có kết quả</span>
                            @else
                                <span class="res-state {{ $attempt->passed ? 'pass' : 'fail' }}">{{ $attempt->passed ? 'Đạt' : 'Chưa đạt' }}</span>
                            @endif
                        </td>
                        <td class="res-muted">{{ $attempt->submitted_at ? date('d/m/Y H:i', strtotime($attempt->submitted_at)) : '—' }}</td>
                        <td>@if($type === 'exam')<a class="res-link" href="{{ route('center.gv.exam.attempt', ['examId' => $test->id, 'attemptId' => $attempt->id, 'class_id' => $classId, 'from' => 'results']) }}">Xem bài làm <i class="fa fa-angle-right"></i></a>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="res-empty">{{ $studentSearch ? 'Không tìm thấy học viên phù hợp.' : 'Chưa có bài làm được nộp.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
