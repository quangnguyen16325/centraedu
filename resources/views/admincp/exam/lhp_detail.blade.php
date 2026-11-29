@extends('admincp.ad_master')
@section('content')
<style>
.detail-header { background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.detail-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.detail-header .sub { opacity: 0.85; font-size: 13px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
.lesson-list { display:flex; flex-direction:column; gap:10px; }
.lesson-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:16px 20px; display:flex; justify-content:space-between; align-items:center; transition: box-shadow 0.15s; }
.lesson-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.lesson-info { flex:1; }
.lesson-info .buoi { font-size:11px; color:#059669; font-weight:700; text-transform:uppercase; margin-bottom:2px; }
.lesson-info .title { font-size:14px; color:#1e293b; font-weight:500; }
.exam-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:8px; font-size:12px; font-weight:500; }
.has-exam { background:#d1fae5; color:#065f46; }
.no-exam { background:#f1f5f9; color:#94a3b8; }
.exam-stats { display:flex; gap:14px; align-items:center; margin-left:16px; }
.exam-stats .stat { text-align:center; font-size:11px; }
.exam-stats .stat .val { font-weight:700; font-size:15px; display:block; }
.exam-stats .stat .lbl { color:#94a3b8; }
.actions-col { display:flex; gap:6px; margin-left:12px; }
.section-title { font-size:14px; font-weight:600; color:#1e293b; margin:20px 0 10px; padding-bottom:6px; border-bottom:2px solid #059669; }
.status-draft { color:#92400e; }
.status-published { color:#059669; }
.status-closed { color:#dc2626; }
.badge-sm { padding:2px 8px; border-radius:6px; font-size:10px; font-weight:500; }
.badge-draft { background:#fef3c7; color:#92400e; }
.badge-published { background:#d1fae5; color:#065f46; }
.badge-closed { background:#fee2e2; color:#991b1b; }
.timing-info { font-size:11px; color:#64748b; margin-top:4px; }
</style>
<div class="col-md-12">
    <div class="detail-header">
        <a href="{{ route('ad.exam.index') }}" class="back-link"><i class="fa fa-arrow-left"></i> Về danh sách</a>
        <h2 style="margin-top:8px"><i class="fa fa-graduation-cap"></i> {{ $lhp->tenlop }}</h2>
        <div class="sub">{{ $lhp->tenhocphan }} ({{ $lhp->mahocphan }}) • {{ $enrolledCount }} sinh viên đăng ký</div>
    </div>
    @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    @endif

    {{-- General exams (not linked to specific lesson) --}}
    @if($generalExams->count())
    <div class="section-title"><i class="fa fa-file-text"></i> Đề kiểm tra tổng hợp</div>
    <div class="lesson-list" style="margin-bottom:20px">
        @foreach($generalExams as $ge)
        <div class="lesson-card">
            <div class="lesson-info">
                <div class="title"><strong>{{ $ge->title }}</strong></div>
                <div class="timing-info">
                    <span class="badge-sm badge-{{ $ge->status }}">{{ $ge->status == 'draft' ? '📝 Nháp' : ($ge->status == 'published' ? '✅ Mở' : '🔒 Đóng') }}</span>
                    • {{ $ge->duration_minutes }} phút
                    @if($ge->start_time) • Bắt đầu: {{ \Carbon\Carbon::parse($ge->start_time)->format('d/m/Y H:i') }} @endif
                    @if($ge->end_time) • Hết hạn: {{ \Carbon\Carbon::parse($ge->end_time)->format('d/m/Y H:i') }} @endif
                </div>
            </div>
            @php $st = $attemptStats[$ge->id] ?? null; @endphp
            @if($st)
            <div class="exam-stats">
                <div class="stat"><span class="val" style="color:#059669">{{ $st->student_count }}</span><span class="lbl">SV làm</span></div>
                <div class="stat"><span class="val" style="color:#2563eb">{{ number_format($st->avg_score, 1) }}</span><span class="lbl">TB</span></div>
                <div class="stat"><span class="val" style="color:#059669">{{ number_format($st->max_score, 1) }}</span><span class="lbl">Cao nhất</span></div>
            </div>
            @endif
            <div class="actions-col">
                <a href="{{ route('ad.exam.questions', $ge->id) }}" class="btn btn-primary btn-xs" title="Câu hỏi"><i class="fa fa-list"></i></a>
                <a href="{{ route('ad.exam.results', $ge->id) }}" class="btn btn-info btn-xs" title="Kết quả"><i class="fa fa-bar-chart"></i></a>
                <a href="{{ route('ad.exam.toggle', $ge->id) }}" class="btn btn-warning btn-xs" title="Đổi trạng thái"><i class="fa fa-refresh"></i></a>
                <a href="{{ route('ad.exam.edit', $ge->id) }}" class="btn btn-default btn-xs" title="Sửa"><i class="fa fa-pencil"></i></a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Lessons with exam status --}}
    <div class="section-title">
        <i class="fa fa-list-ol"></i> Nội dung bài học
        <a href="{{ route('ad.exam.create', ['hocphan_id' => $lhp->hocphan_id, 'lhp_id' => $lhp->id]) }}" class="btn btn-success btn-xs" style="float:right; border-radius:6px"><i class="fa fa-plus"></i> Tạo đề cho bài học</a>
    </div>
    <div class="lesson-list">
        @forelse($lessons as $lesson)
        @php
            $exam = $exams->get($lesson->id);
            $st = $exam ? ($attemptStats[$exam->id] ?? null) : null;
        @endphp
        <div class="lesson-card">
            <div class="lesson-info">
                <div class="buoi">Buổi {{ $lesson->buoi ?? '?' }}</div>
                <div class="title">{{ $lesson->noidung_chuong ?? 'Chưa có nội dung' }}</div>
                @if($exam)
                <div class="timing-info">
                    <strong>{{ $exam->title }}</strong> •
                    <span class="badge-sm badge-{{ $exam->status }}">{{ $exam->status == 'draft' ? '📝 Nháp' : ($exam->status == 'published' ? '✅ Mở' : '🔒 Đóng') }}</span>
                    • {{ $exam->duration_minutes }} phút
                    @if($exam->end_time) • Hạn: {{ \Carbon\Carbon::parse($exam->end_time)->format('d/m H:i') }} @endif
                </div>
                @endif
            </div>
            @if($exam)
                <span class="exam-badge has-exam"><i class="fa fa-check-circle"></i> Có kiểm tra</span>
                @if($st)
                <div class="exam-stats">
                    <div class="stat"><span class="val" style="color:#059669">{{ $st->student_count }}/{{ $enrolledCount }}</span><span class="lbl">SV làm</span></div>
                    <div class="stat"><span class="val" style="color:#2563eb">{{ number_format($st->avg_score, 1) }}</span><span class="lbl">Điểm TB</span></div>
                </div>
                @else
                <div class="exam-stats">
                    <div class="stat"><span class="val" style="color:#94a3b8">0</span><span class="lbl">SV làm</span></div>
                </div>
                @endif
                <div class="actions-col">
                    <a href="{{ route('ad.exam.questions', $exam->id) }}" class="btn btn-primary btn-xs" title="Câu hỏi"><i class="fa fa-list"></i></a>
                    <a href="{{ route('ad.exam.results', $exam->id) }}" class="btn btn-info btn-xs" title="Kết quả"><i class="fa fa-bar-chart"></i></a>
                    <a href="{{ route('ad.exam.toggle', $exam->id) }}" class="btn btn-warning btn-xs" title="Đổi trạng thái"><i class="fa fa-refresh"></i></a>
                </div>
            @else
                <span class="exam-badge no-exam"><i class="fa fa-minus-circle"></i> Chưa có</span>
                <a href="{{ route('ad.exam.create', ['hocphan_id' => $lhp->hocphan_id, 'hocphan_noidung_id' => $lesson->id, 'lhp_id' => $lhp->id]) }}" class="btn btn-success btn-xs" style="border-radius:6px; margin-left:8px"><i class="fa fa-plus"></i> Tạo đề</a>
            @endif
        </div>
        @empty
        <div style="text-align:center; padding:40px; color:#94a3b8">
            <i class="fa fa-inbox" style="font-size:32px"></i>
            <p>Học phần này chưa có nội dung bài học.</p>
        </div>
        @endforelse
    </div>
</div>
@stop
