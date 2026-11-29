@extends('sv.sv_master')
@section('content')
<style>
.exam-list-header { background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.exam-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 12px; transition: box-shadow 0.2s; }
.exam-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.exam-card h4 { margin: 0 0 8px; font-size: 15px; color: #1e293b; }
.exam-meta { font-size: 12px; color: #64748b; margin-bottom: 8px; }
.exam-meta span { margin-right: 16px; }
.badge-pass { background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
.badge-fail { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
.badge-pending { background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
</style>
<div class="col-md-12">
    <div class="exam-list-header">
        <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-file-text"></i> Bài kiểm tra theo nội dung</h2>
        <p style="margin:0; opacity:0.8; font-size:13px">Kiểm tra bài tập theo nội dung bài học</p>
    </div>
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @forelse($exams as $e)
    @php
        $attempt = $attempts[$e->id] ?? null;
        $hasCompleted = $attempt && in_array($attempt->status, ['submitted', 'graded']);
    @endphp
    <div class="exam-card">
        <div style="display:flex; justify-content:space-between; align-items:start; flex-wrap:wrap">
            <div style="flex:1">
                <h4>{{ $e->title }}</h4>
                <div class="exam-meta">
                    <span><i class="fa fa-book"></i> {{ $e->tenhocphan ?? '' }} ({{ $e->tenlop ?? '' }})</span>
                    <span><i class="fa fa-clock-o"></i> {{ $e->duration_minutes }} phút</span>
                    @if($e->end_time)
                    <span><i class="fa fa-calendar"></i> Hạn: {{ \Carbon\Carbon::parse($e->end_time)->format('d/m/Y H:i') }}</span>
                    @endif
                </div>
                @if($e->description)
                <p style="font-size:13px; color:#475569; margin:0">{{ $e->description }}</p>
                @endif
            </div>
            <div style="text-align:right; min-width:140px">
                @if($hasCompleted)
                    <span class="{{ $attempt->score >= $e->pass_score ? 'badge-pass' : 'badge-fail' }}">
                        Điểm: {{ $attempt->score }}/10
                    </span>
                    <br><a href="{{ route('sv.exam.result', $attempt->id) }}" class="btn btn-info btn-xs" style="margin-top:6px; border-radius:6px"><i class="fa fa-eye"></i> Xem kết quả</a>
                @else
                    <span class="badge-pending">Chưa thi</span>
                    <br><a href="{{ route('sv.exam.show', $e->id) }}" class="btn btn-primary btn-sm" style="margin-top:6px; border-radius:6px"><i class="fa fa-pencil"></i> Vào thi</a>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="exam-card" style="text-align:center; color:#94a3b8; padding:40px">
        <i class="fa fa-inbox" style="font-size:36px; margin-bottom:12px; display:block"></i>
        Hiện chưa có bài kiểm tra nào cho bạn
    </div>
    @endforelse
</div>
@stop
