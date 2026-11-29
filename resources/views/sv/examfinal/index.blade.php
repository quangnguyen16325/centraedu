@extends('sv.sv_master')
@section('content')
<style>
.ef-sv-header { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.ef-sv-header h2 { margin: 0; font-size: 18px; font-weight: 600; }
.session-card { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:16px 20px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
.session-card:hover { box-shadow:0 2px 12px rgba(0,0,0,0.06); }
.badge-sm { padding:3px 10px; border-radius:6px; font-size:11px; font-weight:600; }
.badge-open { background:#d1fae5; color:#065f46; } .badge-scheduled { background:#fef3c7; color:#92400e; } .badge-closed { background:#fee2e2; color:#991b1b; }
.toast-container { position:fixed; top:20px; right:20px; z-index:9999; }
.toast-msg { padding:12px 20px; border-radius:8px; color:#fff; font-size:13px; animation: fadeIn 0.3s; }
.toast-success { background:#059669; } .toast-danger { background:#dc2626; } .toast-info { background:#2563eb; }
@keyframes fadeIn { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
</style>

<div class="col-md-12">
    <div class="ef-sv-header">
        <h2><i class="fa fa-graduation-cap"></i> Kỳ thi kết thúc học phần</h2>
        <div style="opacity:0.8; font-size:12px; margin-top:4px">Danh sách các suất thi được lên lịch cho bạn</div>
    </div>

    @if(session('flash_message'))
    <div class="toast-container" id="toast-flash"><div class="toast-msg toast-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div></div>
    <script>setTimeout(() => document.getElementById('toast-flash')?.remove(), 4000);</script>
    @endif

    @forelse($sessions as $s)
    @php
        $sAttempts = $attempts[$s->id] ?? collect();
        $completedCount = $sAttempts->whereIn('status', ['submitted', 'graded'])->count();
        $inProgress = $sAttempts->where('status', 'in_progress')->first();
        $bestScore = $sAttempts->max('score');
        $now = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::parse($s->start_time);
        $end = \Carbon\Carbon::parse($s->end_time);
        $canTake = $s->status === 'open' && $now->gte($start) && $now->lte($end) && $completedCount < $s->max_attempts;
    @endphp
    <div class="session-card">
        <div style="flex:1">
            <div style="font-weight:600; font-size:14px; color:#1e293b">{{ $s->tenhocphan ?? 'Môn học' }} — {{ $s->exam_title }}</div>
            <div style="font-size:11px; color:#64748b; margin-top:4px">
                @php
                    $statusLabel = match($s->status) { 'open' => '✅ Đang mở', 'closed' => '🔒 Đã đóng', default => '📅 Chưa mở' };
                    $statusClass = match($s->status) { 'open' => 'badge-open', 'closed' => 'badge-closed', default => 'badge-scheduled' };
                @endphp
                <span class="badge-sm {{ $statusClass }}">{{ $statusLabel }}</span>
                <span style="margin-left:6px">⏰ {{ $start->format('d/m H:i') }} → {{ $end->format('d/m H:i') }}</span>
                <span style="margin-left:6px">⏱ {{ $s->duration_override ?? $s->duration_minutes }} phút</span>
                @if($s->tenlop) <span style="margin-left:6px">📚 {{ $s->tenlop }}</span> @endif
                @if($s->location) <span style="margin-left:6px">📍 {{ $s->location }}</span> @endif
                <span style="margin-left:6px">🔄 {{ $completedCount }}/{{ $s->max_attempts }} lượt</span>
                @if($bestScore !== null) <span style="margin-left:6px; font-weight:600; color:#059669">🏆 {{ $bestScore }}/{{ $s->total_score }}</span> @endif
            </div>
        </div>
        <div>
            @if($inProgress)
                <a href="{{ route('sv.examfinal.take', $s->id) }}" class="btn btn-warning btn-sm" style="border-radius:8px"><i class="fa fa-play"></i> Tiếp tục</a>
            @elseif($canTake)
                <a href="{{ route('sv.examfinal.take', $s->id) }}" class="btn btn-danger btn-sm" style="border-radius:8px"><i class="fa fa-pencil"></i> Vào thi</a>
            @endif
            @if($bestScore !== null)
                @php $lastGraded = $sAttempts->whereIn('status', ['submitted','graded'])->sortByDesc('end_time')->first(); @endphp
                @if($lastGraded)
                <a href="{{ route('sv.examfinal.result', $lastGraded->id) }}" class="btn btn-info btn-sm" style="border-radius:8px"><i class="fa fa-eye"></i> Xem KQ</a>
                @endif
            @endif
        </div>
    </div>
    @empty
    <div style="text-align:center; padding:40px; color:#94a3b8; background:#fff; border-radius:10px; border:1px solid #e2e8f0">
        <i class="fa fa-inbox" style="font-size:32px"></i>
        <p style="margin-top:8px">Hiện chưa có kỳ thi nào được lên lịch cho bạn.</p>
    </div>
    @endforelse
</div>
@stop
