@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.aig-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.aig-tbl{width:100%;border-collapse:collapse;font-size:13px}
.aig-tbl thead th{background:#f8fafc;padding:10px 14px;font-weight:600;color:#475569;border-bottom:2px solid #e2e8f0;text-align:left;white-space:nowrap}
.aig-tbl tbody td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle;color:#334155}
.aig-tbl tbody tr:hover td{background:#fafbff}
.status-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700}
.sb-done{background:#d1fae5;color:#065f46}
.sb-processing{background:#ede9fe;color:#5b21b6}
.sb-pending{background:#fef3c7;color:#92400e}
.sb-failed{background:#fee2e2;color:#991b1b}
.aig-btn{padding:5px 12px;border-radius:8px;font-size:11px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:4px;border:none;transition:.15s}
.aig-btn-primary{background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff}
.aig-btn-primary:hover{box-shadow:0 4px 10px rgba(139,92,246,.35);color:#fff;text-decoration:none}
.aig-btn-gray{background:#f1f5f9;color:#64748b}
.aig-btn-gray:hover{background:#e2e8f0;color:#475569;text-decoration:none}
.aig-score-inp{width:70px;border:1.5px solid #e2e8f0;border-radius:8px;padding:4px 8px;font-size:13px;text-align:center;outline:none}
.aig-score-inp:focus{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,.1)}
.aig-feedback{background:#f5f3ff;border-left:3px solid #8b5cf6;padding:8px 12px;border-radius:0 8px 8px 0;font-size:12px;color:#5b21b6;font-style:italic;margin-top:6px;max-width:320px}
.aig-no-key{background:#fffbeb;border:1.5px solid #fcd34d;border-radius:12px;padding:14px 18px;margin-bottom:16px;font-size:13px;color:#92400e;display:flex;align-items:center;gap:10px}
.aig-stats{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:16px}
.aig-stat-box{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;text-align:center;min-width:100px;flex:1}
.aig-stat-val{font-size:22px;font-weight:800;color:#8b5cf6}
.aig-stat-lbl{font-size:11px;color:#94a3b8;margin-top:2px}
</style>

<div class="col-md-11 col-md-offset-1 center-management-responsive">

<x-center.page-header
    title="Quản lý chấm điểm AI"
    description="Xem kết quả AI chấm điểm câu tự luận và ghi đè thủ công nếu cần."
    icon="fa-magic"
/>

@if(!$aiAvailable)
<div class="aig-no-key">
    <i class="fa fa-exclamation-triangle" style="font-size:18px;color:#d97706"></i>
    <div>
        <strong>GEMINI_API_KEY chua duoc cau hinh.</strong>
        AI cham diem bi tat. Them <code>GEMINI_API_KEY=<key></code> vao file <code>.env</code> de bat AI grading.
        <a href="https://aistudio.google.com/app/apikey" target="_blank" style="color:#d97706;margin-left:6px">Lay API key tai day →</a>
    </div>
</div>
@endif

<div class="aig-stats">
    <div class="aig-stat-box">
        <div class="aig-stat-val">{{ $stats['total'] }}</div>
        <div class="aig-stat-lbl">Tong bai co AI</div>
    </div>
    <div class="aig-stat-box">
        <div class="aig-stat-val" style="color:#10b981">{{ $stats['done'] }}</div>
        <div class="aig-stat-lbl">Da cham xong</div>
    </div>
    <div class="aig-stat-box">
        <div class="aig-stat-val" style="color:#f59e0b">{{ $stats['pending'] }}</div>
        <div class="aig-stat-lbl">Cho cham</div>
    </div>
    <div class="aig-stat-box">
        <div class="aig-stat-val" style="color:#ef4444">{{ $stats['failed'] }}</div>
        <div class="aig-stat-lbl">Loi</div>
    </div>
</div>

@if(session('flash_message'))
<div class="alert alert-success" style="border-radius:10px;border:none;background:#ecfdf5;color:#065f46">
    <i class="fa fa-check-circle"></i> {{ session('flash_message') }}
</div>
@endif

<div class="aig-card" style="padding:14px 20px">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <select name="status" class="form-control" style="width:160px;border-radius:8px;font-size:13px">
            <option value="">Tat ca trang thai</option>
            <option value="done" {{ request('status')==='done'?'selected':'' }}>Da cham</option>
            <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Cho cham</option>
            <option value="failed" {{ request('status')==='failed'?'selected':'' }}>Loi</option>
        </select>
        <button type="submit" class="aig-btn aig-btn-primary"><i class="fa fa-filter"></i> Loc</button>
        <a href="{{ url()->current() }}" class="aig-btn aig-btn-gray"><i class="fa fa-times"></i> Xoa loc</a>
    </form>
</div>

<div class="aig-card" style="padding:0">
    <div class="aig-table-wrap" style="overflow-x:auto">
        <table class="aig-tbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Hoc vien</th>
                    <th>Bai quiz</th>
                    <th>Diem AI</th>
                    <th>Trang thai AI</th>
                    <th>Feedback AI</th>
                    <th>Ghi de (admin)</th>
                    <th>Hanh dong</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attempts as $a)
                @php
                    $aiGrades = $a->ai_grades ? json_decode($a->ai_grades, true) : [];
                    $sfx = ['done'=>'sb-done','processing'=>'sb-processing','pending'=>'sb-pending','failed'=>'sb-failed'];
                    $statClass = $sfx[$a->ai_grading_status ?? ''] ?? 'sb-pending';
                    $statLabel = ['done'=>'Da cham','processing'=>'Dang cham','pending'=>'Cho cham','failed'=>'Loi AI'][$a->ai_grading_status ?? 'pending'] ?? 'Cho cham';
                @endphp
                <tr>
                    <td><span style="font-size:11px;color:#94a3b8">#{{ $a->id }}</span></td>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $a->masv }}</div>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:#1e293b">{{ $a->quiz_title ?? '—' }}</div>
                        <div style="font-size:11px;color:#94a3b8">{{ $a->submitted_at ? \Carbon\Carbon::parse($a->submitted_at)->format('d/m H:i') : '—' }}</div>
                    </td>
                    <td>
                        <span style="font-size:18px;font-weight:800;color:#8b5cf6">{{ number_format($a->score, 1) }}</span>
                        <span style="font-size:11px;color:#94a3b8">/10</span>
                    </td>
                    <td>
                        <span class="status-badge {{ $statClass }}">
                            <i class="fa {{ $a->ai_grading_status==='done'?'fa-check-circle':($a->ai_grading_status==='processing'?'fa-spinner fa-spin':'fa-clock-o') }}"></i>
                            {{ $statLabel }}
                        </span>
                    </td>
                    <td>
                        @if(!empty($aiGrades))
                        @foreach($aiGrades as $qId => $g)
                        <div class="aig-feedback" style="margin-bottom:4px">
                            <strong>Cau #{{ $qId }}:</strong> {{ $g['score'] ?? 0 }}d
                            @if(!empty($g['feedback'])) — {{ $g['feedback'] }} @endif
                        </div>
                        @endforeach
                        @else
                        <span style="color:#94a3b8;font-size:11px">Chua co</span>
                        @endif
                    </td>
                    <td>
                        <form action="/admincp/center/quiz/ai-grade/{{ $a->id }}/override" method="POST" style="display:flex;align-items:center;gap:6px">
                            @csrf
                            <input type="number" name="override_score" step="0.1" min="0" max="10"
                                value="{{ $a->admin_score ?? $a->score }}"
                                class="aig-score-inp" title="Diem ghi de">
                            <button type="submit" class="aig-btn aig-btn-primary" title="Luu diem">
                                <i class="fa fa-save"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap">
                            <a href="/admincp/center/quiz/attempt/{{ $a->id }}" class="aig-btn aig-btn-gray">
                                <i class="fa fa-eye"></i> Xem
                            </a>
                            @if($a->ai_grading_status !== 'done')
                            <form action="/admincp/center/quiz/ai-grade/{{ $a->id }}/retry" method="POST">
                                @csrf
                                <button type="submit" class="aig-btn aig-btn-primary">
                                    <i class="fa fa-refresh"></i> AI lai
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:#94a3b8">
                        <i class="fa fa-magic" style="font-size:32px;margin-bottom:10px;display:block;opacity:.3"></i>
                        Chua co bai nao duoc cham bang AI.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($attempts->hasPages())
    <div style="padding:14px 20px;border-top:1px solid #f1f5f9">
        {{ $attempts->appends(request()->query())->links() }}
    </div>
    @endif
</div>

</div>
@stop
