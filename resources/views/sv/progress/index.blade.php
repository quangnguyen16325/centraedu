@extends('sv.sv_master')
@section('content')
<style>
.pg-header { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.stat-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 16px; text-align: center; }
.stat-card .stat-val { font-size: 28px; font-weight: 700; color: #0ea5e9; }
.stat-card .stat-label { font-size: 11px; color: #64748b; text-transform: uppercase; margin-top: 4px; }
.progress-bar-custom { height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden; }
.progress-bar-fill { height: 100%; border-radius: 4px; transition: width 0.5s; }
.class-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 10px; }
.upcoming-card { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 12px; margin-bottom: 8px; }
</style>
<div class="col-md-12">
    <div class="pg-header">
        <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-line-chart"></i> Tiến độ học tập</h2>
        <p style="margin:0; opacity:0.8; font-size:13px">Tổng quan tiến độ các lớp học phần đang tham gia</p>
    </div>

    {{-- Overview stats --}}
    <div class="row" style="margin-bottom:16px">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-val">{{ $totalClasses }}</div>
                <div class="stat-label">Lớp HP tham gia</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-val">{{ $totalCompletedAll }}/{{ $totalLessonsAll }}</div>
                <div class="stat-label">Bài học hoàn thành</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-val" style="color: {{ $overallPercent >= 70 ? '#059669' : ($overallPercent >= 40 ? '#d97706' : '#dc2626') }}">{{ $overallPercent }}%</div>
                <div class="stat-label">Tiến độ tổng quan</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-val">{{ $avgExamScore !== null ? number_format($avgExamScore, 1) : '-' }}</div>
                <div class="stat-label">Điểm TB kiểm tra</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <h4 style="font-size:14px; color:#475569; margin-bottom:12px"><i class="fa fa-book"></i> Tiến độ theo lớp</h4>
            @forelse($classProgress as $c)
            <div class="class-card">
                <div style="display:flex; justify-content:space-between; align-items:center">
                    <div>
                        <strong style="font-size:14px">{{ $c->tenhocphan ?? $c->tenlop }}</strong>
                        <span style="font-size:11px; color:#94a3b8; margin-left:8px">{{ $c->tenlop }} • {{ $c->soTC ?? '?' }} TC</span>
                    </div>
                    <span style="font-size:13px; font-weight:600; color: {{ $c->lesson_percent >= 70 ? '#059669' : ($c->lesson_percent >= 40 ? '#d97706' : '#dc2626') }}">
                        {{ $c->lesson_percent }}%
                    </span>
                </div>
                <div class="progress-bar-custom" style="margin:8px 0">
                    <div class="progress-bar-fill" style="width:{{ $c->lesson_percent }}%; background: {{ $c->lesson_percent >= 70 ? '#059669' : ($c->lesson_percent >= 40 ? '#d97706' : '#dc2626') }}"></div>
                </div>
                <div style="font-size:11px; color:#94a3b8; display:flex; justify-content:space-between">
                    <span>📚 {{ $c->completed_lessons }}/{{ $c->total_lessons }} bài học</span>
                    <span>
                        @if($c->best_score !== null)
                            🎯 Điểm thi: <strong style="color:{{ $c->best_score >= 5 ? '#059669' : '#dc2626' }}">{{ $c->best_score }}</strong>/10
                        @else
                            🎯 Chưa thi
                        @endif
                    </span>
                </div>
            </div>
            @empty
            <div class="class-card" style="text-align:center; color:#94a3b8; padding:30px">
                Chưa tham gia lớp học phần nào
            </div>
            @endforelse
        </div>

        <div class="col-md-4">
            <h4 style="font-size:14px; color:#475569; margin-bottom:12px"><i class="fa fa-clock-o"></i> Bài thi sắp tới</h4>
            @forelse($upcomingExams as $e)
            <div class="upcoming-card">
                <strong style="font-size:13px; color:#92400e">{{ $e->title }}</strong>
                <div style="font-size:11px; color:#a16207; margin-top:4px">
                    {{ $e->tenhocphan ?? $e->tenlop ?? '' }}<br>
                    ⏰ {{ $e->duration_minutes }} phút
                    @if($e->end_time)
                    • Hạn: {{ \Carbon\Carbon::parse($e->end_time)->format('d/m H:i') }}
                    @endif
                </div>
                <a href="{{ route('sv.exam.show', $e->id) }}" class="btn btn-warning btn-xs" style="margin-top:6px; border-radius:6px">Vào thi →</a>
            </div>
            @empty
            <div style="text-align:center; color:#94a3b8; padding:20px; font-size:13px">
                🎉 Không có bài thi sắp tới
            </div>
            @endforelse
        </div>
    </div>
</div>
@stop
