@extends('admincp.ad_master')
@section('content')
<style>
.detail-header { background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.detail-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.detail-header .sub { opacity: 0.85; font-size: 13px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
.info-cards { display:flex; gap:10px; margin-bottom:16px; flex-wrap:wrap; }
.info-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:14px 18px; flex:1; min-width:150px; }
.info-card .lbl { font-size:10px; color:#94a3b8; text-transform:uppercase; font-weight:600; }
.info-card .val { font-size:18px; font-weight:700; color:#1e293b; margin-top:2px; }
.student-table { background:#fff; border-radius:10px; border:1px solid #e2e8f0; overflow:hidden; }
.student-table table { width:100%; }
.student-table th { background:#f8fafc; padding:10px 12px; font-size:11px; color:#64748b; text-transform:uppercase; border-bottom:2px solid #e2e8f0; }
.student-table td { padding:10px 12px; border-bottom:1px solid #f1f5f9; font-size:13px; }
.student-table tbody tr:hover { background:#f8fafc; }
.badge-sm { padding:2px 8px; border-radius:6px; font-size:10px; font-weight:500; }
.badge-pass { background:#d1fae5; color:#065f46; }
.badge-fail { background:#fee2e2; color:#991b1b; }
.badge-pending { background:#fef3c7; color:#92400e; }
.score-high { color:#059669; font-weight:700; }
.score-low { color:#dc2626; font-weight:700; }
</style>

<div class="col-md-12">
    <div class="detail-header">
        <a href="{{ route('ad.examcourse.detail', $session->hp_id) }}#cuoiky" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-users"></i> Danh sách sinh viên — Đợt thi</h2>
        <div class="sub">
            {{ $session->tenhocphan }} ({{ $session->mahocphan }}) — {{ $session->exam_title }} — {{ $session->tenlop }}
        </div>
    </div>

    <div class="info-cards">
        <div class="info-card">
            <div class="lbl">Thời gian</div>
            <div class="val" style="font-size:13px">{{ \Carbon\Carbon::parse($session->start_time)->format('d/m/Y H:i') }} → {{ \Carbon\Carbon::parse($session->end_time)->format('d/m/Y H:i') }}</div>
        </div>
        @if($session->location)
        <div class="info-card">
            <div class="lbl">Địa điểm</div>
            <div class="val" style="font-size:14px">📍 {{ $session->location }}</div>
        </div>
        @endif
        <div class="info-card">
            <div class="lbl">Số SV</div>
            <div class="val">{{ $students->count() }}</div>
        </div>
        <div class="info-card">
            <div class="lbl">Đã làm bài</div>
            <div class="val" style="color:#059669">{{ $attempts->count() }}</div>
        </div>
        @if($proctors->count())
        <div class="info-card">
            <div class="lbl">Người coi thi</div>
            <div class="val" style="font-size:12px">{{ $proctors->pluck('name')->join(', ') }}</div>
        </div>
        @endif
    </div>

    <div class="student-table">
        <table>
            <thead>
                <tr>
                    <th width="40" style="text-align:center">STT</th>
                    <th width="100">MASV</th>
                    <th>Họ tên</th>
                    <th width="100" style="text-align:center">Số lượt thi</th>
                    <th width="100" style="text-align:center">Điểm</th>
                    <th width="100" style="text-align:center">Trạng thái</th>
                    <th width="120" style="text-align:center">Thời gian nộp</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; @endphp
                @foreach($students as $sv)
                @php
                    $svAttempts = $attempts->get($sv->masv, collect());
                    if (!($svAttempts instanceof \Illuminate\Support\Collection)) {
                        $svAttempts = collect(is_array($svAttempts) ? $svAttempts : [$svAttempts]);
                    }
                    $bestAttempt = null;
                    $bestScore = null;
                    if ($svAttempts->count() > 0) {
                        if ($session->grading_policy === 'highest') {
                            $bestAttempt = $svAttempts->sortByDesc('score')->first();
                        } elseif ($session->grading_policy === 'latest') {
                            $bestAttempt = $svAttempts->sortByDesc('submitted_at')->first();
                        } else {
                            $bestAttempt = $svAttempts->first();
                        }
                        if ($session->grading_policy === 'average' && $svAttempts->count() > 0) {
                            $bestScore = round($svAttempts->avg('score'), 1);
                        } else {
                            $bestScore = $bestAttempt ? $bestAttempt->score : null;
                        }
                    }
                @endphp
                <tr>
                    <td style="text-align:center">{{ $stt++ }}</td>
                    <td><strong>{{ $sv->masv }}</strong></td>
                    <td>{{ $sv->hodem }} {{ $sv->ten }}</td>
                    <td style="text-align:center">{{ $svAttempts->count() }} / {{ $session->max_attempts }}</td>
                    <td style="text-align:center">
                        @if($bestScore !== null)
                        <span class="{{ $bestScore >= 5 ? 'score-high' : 'score-low' }}">{{ number_format($bestScore, 1) }}</span>
                        @else
                        <span style="color:#94a3b8">—</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        @if($svAttempts->count() == 0)
                        <span class="badge-sm badge-pending">Chưa thi</span>
                        @elseif($bestScore !== null && $bestScore >= 5)
                        <span class="badge-sm badge-pass">Đạt</span>
                        @elseif($bestScore !== null)
                        <span class="badge-sm badge-fail">Không đạt</span>
                        @else
                        <span class="badge-sm badge-pending">Đang thi</span>
                        @endif
                    </td>
                    <td style="text-align:center; font-size:11px; color:#64748b">
                        @if($bestAttempt && $bestAttempt->submitted_at)
                        {{ \Carbon\Carbon::parse($bestAttempt->submitted_at)->format('d/m H:i') }}
                        @else
                        —
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop
