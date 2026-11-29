@extends('admincp.ad_master')
@section('content')
<style>
.detail-header { background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.detail-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.detail-header .sub { opacity: 0.85; font-size: 13px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
.tabs-nav { display:flex; gap:0; margin-bottom:16px; background:#fff; border-radius:10px; border:1px solid #e2e8f0; overflow:hidden; }
.tab-btn { flex:1; padding:12px 16px; text-align:center; font-weight:600; font-size:13px; cursor:pointer; border:none; background:transparent; color:#64748b; transition:all .2s; border-bottom:3px solid transparent; }
.tab-btn.active { color:#7c3aed; border-bottom-color:#7c3aed; background:#faf5ff; }
.tab-btn:hover { background:#f8fafc; }
.tab-content { display:none; }
.tab-content.active { display:block; }
.lesson-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:14px 18px; margin-bottom:8px; display:flex; justify-content:space-between; align-items:center; transition: box-shadow 0.15s; }
.lesson-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.lesson-info { flex:1; }
.lesson-info .buoi { font-size:11px; color:#7c3aed; font-weight:700; text-transform:uppercase; margin-bottom:2px; }
.lesson-info .title { font-size:14px; color:#1e293b; font-weight:500; }
.exam-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:8px; font-size:12px; font-weight:500; }
.has-exam { background:#d1fae5; color:#065f46; }
.no-exam { background:#f1f5f9; color:#94a3b8; }
.actions-col { display:flex; gap:4px; margin-left:10px; }
.badge-sm { padding:2px 8px; border-radius:6px; font-size:10px; font-weight:500; }
.badge-draft { background:#fef3c7; color:#92400e; }
.badge-published { background:#d1fae5; color:#065f46; }
.badge-closed { background:#fee2e2; color:#991b1b; }
.exam-stats-mini { display:flex; gap:10px; align-items:center; margin-left:12px; font-size:11px; }
.exam-stats-mini .stat { text-align:center; }
.exam-stats-mini .stat .val { font-weight:700; font-size:13px; display:block; }
.exam-stats-mini .stat .lbl { color:#94a3b8; font-size:10px; }
.section-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:18px 22px; margin-bottom:12px; }
.section-card h4 { margin:0 0 12px; font-size:14px; color:#1e293b; font-weight:600; border-bottom:2px solid #7c3aed; padding-bottom:6px; }
.session-row { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f1f5f9; }
.session-row:last-child { border-bottom:none; }
.badge-scheduled { background:#dbeafe; color:#1e40af; }
.badge-open { background:#d1fae5; color:#065f46; }
.badge-session-closed { background:#fee2e2; color:#991b1b; }
.q-count { display:inline-flex; align-items:center; gap:3px; background:#ede9fe; color:#7c3aed; padding:2px 8px; border-radius:6px; font-size:11px; font-weight:600; }
.timing { font-size:11px; color:#64748b; margin-top:3px; }
</style>

<div class="col-md-12">
    <div class="detail-header">
        <a href="{{ route('ad.examcourse.index') }}" class="back-link"><i class="fa fa-arrow-left"></i> Về danh sách học phần</a>
        <h2 style="margin-top:8px"><i class="fa fa-book"></i> {{ $hocphan->tenhocphan }}</h2>
        <div class="sub">{{ $hocphan->mahocphan }} • {{ $hocphan->sotc }} tín chỉ • {{ count($lessons) }} nội dung giảng dạy</div>
    </div>

    @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    @endif

    {{-- Tabs Navigation --}}
    <div class="tabs-nav">
        <button class="tab-btn active" onclick="switchTab('tab-baitap')"><i class="fa fa-list-ol"></i> Kiểm tra bài tập theo nội dung</button>
        <a href="{{ route('ad.examfinal.detail', $hocphan->id) }}" class="tab-btn" style="text-decoration:none"><i class="fa fa-graduation-cap"></i> Ngân hàng & Thi kết thúc HP →</a>
    </div>

    {{-- ===== TAB 1: Kiểm tra bài tập ===== --}}
    <div id="tab-baitap" class="tab-content active">
        <div class="section-card">
            <h4><i class="fa fa-list-ol"></i> Nội dung bài học & Kiểm tra
                <a href="{{ route('ad.exam.create', ['hocphan_id' => $hocphan->id]) }}" class="btn btn-success btn-xs" style="float:right; border-radius:6px"><i class="fa fa-plus"></i> Tạo đề kiểm tra mới</a>
            </h4>
            @forelse($lessons as $lesson)
            @php $exams = $lessonExams->get($lesson->id, collect()); @endphp
            <div class="lesson-card">
                <div class="lesson-info">
                    <div class="buoi">Buổi {{ $lesson->buoi ?? '?' }}</div>
                    <div class="title">
                        @php
                            $content = $lesson->noidung_chuong ?? 'Chưa có nội dung';
                            // Decode HTML entities and parse underscore-separated content
                            $content = html_entity_decode($content);
                            $content = str_replace(['_Bài tập', '_bài tập'], "\nBài tập", $content);
                            $content = preg_replace('/(\d+\.\d+\.\s)/', "\n$1", $content);
                        @endphp
                        {!! nl2br(e($content)) !!}
                    </div>
                    @foreach($exams as $exam)
                    <div class="timing">
                        <strong>{{ $exam->title }}</strong> •
                        <span class="badge-sm badge-{{ $exam->status }}">{{ $exam->status == 'draft' ? '📝 Nháp' : ($exam->status == 'published' ? '✅ Mở' : '🔒 Đóng') }}</span>
                        • {{ $exam->duration_minutes }} phút
                        • <span class="q-count"><i class="fa fa-question-circle"></i> {{ $questionCounts[$exam->id] ?? 0 }} câu</span>
                        @php $st = $lessonAttemptStats[$exam->id] ?? null; @endphp
                        @if($st)
                        • {{ $st->student_count }} SV đã làm • TB: {{ number_format($st->avg_score, 1) }}
                        @endif
                        <a href="{{ route('ad.exam.questions', $exam->id) }}" class="btn btn-primary btn-xs" style="border-radius:4px; margin-left:6px" title="Câu hỏi"><i class="fa fa-list"></i></a>
                        <a href="{{ route('ad.exam.results', $exam->id) }}" class="btn btn-info btn-xs" style="border-radius:4px" title="Kết quả"><i class="fa fa-bar-chart"></i></a>
                        <a href="{{ route('ad.exam.toggle', $exam->id) }}" class="btn btn-warning btn-xs" style="border-radius:4px" title="Đổi trạng thái"><i class="fa fa-refresh"></i></a>
                        <a href="{{ route('ad.exam.edit', $exam->id) }}" class="btn btn-default btn-xs" style="border-radius:4px" title="Sửa"><i class="fa fa-pencil"></i></a>
                    </div>
                    @endforeach
                </div>
                @if($exams->count())
                    <span class="exam-badge has-exam"><i class="fa fa-check-circle"></i> {{ $exams->count() }} đề</span>
                @else
                    <span class="exam-badge no-exam"><i class="fa fa-minus-circle"></i> Chưa có</span>
                    <a href="{{ route('ad.exam.create', ['hocphan_id' => $hocphan->id, 'hocphan_noidung_id' => $lesson->id]) }}" class="btn btn-success btn-xs" style="border-radius:6px; margin-left:6px"><i class="fa fa-plus"></i> Tạo đề</a>
                @endif
            </div>
            @empty
            <div style="text-align:center; padding:40px; color:#94a3b8">
                <i class="fa fa-inbox" style="font-size:32px"></i>
                <p>Học phần này chưa có nội dung bài học. <a href="{{ route('ad.getDSHocPhanNoiDung', $hocphan->id) }}">Thêm nội dung</a></p>
            </div>
            @endforelse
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
</script>
@stop
