@extends("trungtam.center_gv_master")
@section('title', 'Bài nộp đề thi')
@section("page_title", "Bài nộp đề thi")
@section("content")
<style>
    .ea-header { background: #fff; padding: 20px 24px; border-radius: 16px; border: 1px solid #e2e8f0; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; }
    .ea-card { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; }
    .ea-meta { font-size: 12px; color: #64748b; margin-top: 4px; }
    .table th { background: #f8fafc; color: #64748b; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; border-top: none !important; }
    .table td { vertical-align: middle !important; font-size: 14px; }
    .ea-score { font-weight: 800; color: var(--text); }
    .ea-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 800; background: #f1f5f9; color: #475569; }
</style>

<x-center.page-header title="Bài nộp đề thi" icon="fa-inbox" />

<div class="ea-header">
    <div style="display:flex; align-items:flex-start; gap:14px">
        <x-center.form-button :href="$classId ? route('center.gv.kiemtra.class', ['classId' => $classId]) : (request('from') === 'marking' ? route('center.gv.marking_list') : route('center.gv.kiemtra'))"><i class="fa fa-arrow-left"></i> {{ $classId ? 'Bài thi của lớp' : 'Quản lý bài thi' }}</x-center.form-button>
        <div>
            <div style="font-size:18px; font-weight:900; color:#1e293b">{{ $exam->title ?? 'Đề thi' }}</div>
            <div class="ea-meta">{{ $className ?: ($exam->display_ten_lop ?: ($exam->ten_lop ?: 'Lớp độc lập')) }} · <span class="ea-pill">{{ $attempts->count() }} bài nộp</span></div>
        </div>
    </div>
    <a href="/admincp/center/thi/{{ $exam->id }}" class="btn btn-sm btn-default" style="border-radius:10px">Mở trang quản lý đề</a>
</div>

<x-center.filter-bar
    :action="route('center.gv.exam.attempts', ['examId' => $exam->id])"
    title="Tìm bài nộp"
    search-name="student_search"
    search-label="Học viên hoặc mã học viên"
    :search-value="$studentSearch"
    search-placeholder="Nhập tên hoặc mã học viên..."
    :reset-url="route('center.gv.exam.attempts', ['examId' => $exam->id, 'class_id' => $classId])"
>
    @if($classId)
        <x-slot name="fields"><input type="hidden" name="class_id" value="{{ $classId }}"></x-slot>
    @endif
</x-center.filter-bar>

<div class="ea-card">
    <div class="table-responsive">
        <table class="table" style="margin:0">
            <thead>
                <tr>
                    <th style="padding-left:24px">Học viên</th>
                    <th class="text-center">MSV</th>
                    <th class="text-center">Nộp lúc</th>
                    <th class="text-center">Điểm</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-right" style="padding-right:24px">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attempts as $attempt)
                    <tr>
                        <td style="padding-left:24px">
                            <div style="font-weight:800; color:#1e293b">{{ ($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '') }}</div>
                        </td>
                        <td class="text-center" style="font-family:monospace; font-weight:700">{{ $attempt->masv }}</td>
                        <td class="text-center" style="color:#64748b">
                            {{ !empty($attempt->submitted_at) ? date('H:i d/m/Y', strtotime($attempt->submitted_at)) : '—' }}
                        </td>
                        <td class="text-center">
                            @if(!$attempt->is_pending_manual_grading && $attempt->score !== null)
                                <div class="ea-score">{{ number_format((float)$attempt->score, 1) }}%</div>
                            @elseif($attempt->is_pending_manual_grading && $attempt->score !== null)
                                <div class="ea-score">{{ number_format((float)$attempt->score, 1) }}% <small>Tạm tính</small></div>
                            @else
                                <span style="color:#cbd5e1">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($attempt->is_pending_manual_grading)
                                <span class="ea-pill" style="background:#fef3c7;color:#92400e">Chờ chấm tự luận</span>
                            @elseif($attempt->score !== null)
                                <span class="ea-pill" style="background:#d1fae5;color:#065f46">Đã có điểm</span>
                            @else
                                <span class="ea-pill">Chưa có kết quả</span>
                            @endif
                        </td>
                        <td class="text-right" style="padding-right:24px">
                            <a href="{{ route('center.gv.exam.attempt', ['examId' => $exam->id, 'attemptId' => $attempt->id, 'from' => request('from'), 'class_id' => $classId]) }}" class="btn btn-xs btn-primary" style="border-radius:8px; background:var(--primary-color); border:none">
                                {{ $attempt->is_pending_manual_grading ? 'Xem/Chấm' : 'Xem bài làm' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:28px; color:#94a3b8">{{ $studentSearch ? 'Không tìm thấy học viên phù hợp.' : 'Chưa có bài nộp.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
