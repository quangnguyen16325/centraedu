@extends('admincp.ad_master')
@section('content')
<style>
.dt-header { background: linear-gradient(135deg, #0ea5e9, #0369a1); border-radius: 14px; padding: 24px 28px; margin-bottom: 20px; color: #fff; }
.dt-stat-row { display: flex; gap: 14px; margin-bottom: 20px; flex-wrap: wrap; }
.dt-stat { flex: 1; min-width: 160px; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 16px 18px; text-align: center; }
.dt-stat .val { font-size: 26px; font-weight: 700; line-height: 1.1; }
.dt-stat .lbl { font-size: 11px; color: #64748b; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.3px; }
.dt-stat.blue .val { color: #0369a1; }
.dt-stat.green .val { color: #059669; }
.dt-stat.amber .val { color: #d97706; }
.dt-stat.red .val { color: #dc2626; }

.dt-section { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 20px; }
.dt-section-title { padding: 14px 20px; font-size: 14px; font-weight: 600; color: #1e293b; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }

.dt-table { width: 100%; border-collapse: collapse; }
.dt-table th { background: #f8fafc; padding: 10px 14px; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
.dt-table td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
.dt-table tr:hover { background: #f8fafc; }

.progress-sm { height: 6px; border-radius: 3px; background: #e2e8f0; overflow: hidden; display: inline-block; width: 60px; vertical-align: middle; margin-left: 6px; }
.progress-sm-fill { height: 100%; border-radius: 3px; transition: width 0.4s ease; }

.score-pass { color: #059669; font-weight: 600; }
.score-fail { color: #dc2626; font-weight: 600; }

.tag { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
.tag-green { background: #d1fae5; color: #065f46; }
.tag-amber { background: #fef3c7; color: #92400e; }
.tag-red { background: #fee2e2; color: #991b1b; }

.taught-timeline { display: flex; flex-wrap: wrap; gap: 6px; padding: 14px 20px; }
.taught-item { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 6px 12px; font-size: 12px; }
.taught-item .date { color: #059669; font-weight: 600; }
</style>

<div class="col-md-12">
    {{-- Header --}}
    <div class="dt-header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap">
            <div>
                <h2 style="margin:0 0 6px; font-size:20px; font-weight:700">
                    <i class="fa fa-users"></i> {{ $lhp->tenlop }}
                </h2>
                <p style="margin:0; opacity:0.85; font-size:13px">
                    {{ $lhp->tenhocphan ?? '' }}
                    @if(trim($lhp->ten_gv ?? ''))
                        • GV: {{ trim($lhp->ten_gv) }}
                    @endif
                </p>
            </div>
            <a href="{{ route('ad.progress.index') }}" class="btn btn-default" style="border-radius:8px; color:#333">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="dt-stat-row">
        <div class="dt-stat green">
            <div class="val">{{ $taughtSessions }}/{{ $totalSessions }}</div>
            <div class="lbl">Buổi đã dạy ({{ $teachingPct }}%)</div>
        </div>
        <div class="dt-stat blue">
            <div class="val">{{ $totalStudents }}</div>
            <div class="lbl">Sinh viên</div>
        </div>
        <div class="dt-stat amber">
            <div class="val">{{ $avgAbsences }}</div>
            <div class="lbl">Vắng TB / SV</div>
        </div>
        <div class="dt-stat {{ $gradedStudents > 0 ? 'green' : 'red' }}">
            <div class="val">{{ $gradedStudents }}/{{ $totalStudents }}</div>
            <div class="lbl">Đã có điểm CK</div>
        </div>
    </div>

    {{-- Teaching Timeline --}}
    @if($taughtDates->count() > 0)
    <div class="dt-section">
        <div class="dt-section-title">
            <i class="fa fa-calendar"></i> Lịch sử giảng dạy ({{ $taughtDates->count() }} buổi)
        </div>
        <div class="taught-timeline">
            @foreach($taughtDates as $t)
            <div class="taught-item" title="{{ $t->noidung }}">
                <span class="date">{{ \Carbon\Carbon::parse($t->teach_date)->format('d/m') }}</span>
                <span style="color:#475569">{{ \Illuminate\Support\Str::limit($t->noidung, 40) }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Student Table --}}
    <div class="dt-section">
        <div class="dt-section-title">
            <i class="fa fa-list"></i> Chi tiết tiến độ từng sinh viên
        </div>
        <table class="dt-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th style="text-align:center">Chuyên cần</th>
                    <th style="text-align:center">Bài học</th>
                    <th style="text-align:center">Điểm thi online</th>
                    <th style="text-align:center">Điểm cuối kỳ</th>
                    <th style="text-align:center">Xếp loại</th>
                </tr>
            </thead>
            <tbody>
            @foreach($students as $i => $s)
            @php
                $absences = $absenceCounts[$s->masv] ?? 0;
                $attendPct = $totalSessions > 0 ? round(100 - (($absences / $totalSessions) * 100)) : 100;
                $attendPct = max(0, $attendPct);

                $completed = $lessonCompletions[$s->masv] ?? 0;
                $lessonPct = $totalLessons > 0 ? round(($completed / $totalLessons) * 100) : 0;

                $exam = $examResults[$s->masv] ?? null;
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-weight:600">{{ $s->masv }}</td>
                <td>{{ ($s->hodem ?? '') . ' ' . ($s->ten ?? '') }}</td>
                <td style="text-align:center">
                    @if($absences > 0)
                        <span class="tag {{ $attendPct >= 80 ? 'tag-green' : ($attendPct >= 60 ? 'tag-amber' : 'tag-red') }}">
                            {{ $attendPct }}% <small>(vắng {{ $absences }})</small>
                        </span>
                    @else
                        <span class="tag tag-green">100%</span>
                    @endif
                </td>
                <td style="text-align:center">
                    {{ $completed }}/{{ $totalLessons }}
                    <div class="progress-sm">
                        <div class="progress-sm-fill" style="width:{{ $lessonPct }}%; background:{{ $lessonPct >= 70 ? '#059669' : ($lessonPct >= 40 ? '#d97706' : '#dc2626') }}"></div>
                    </div>
                </td>
                <td style="text-align:center" class="{{ $exam && $exam->best_score >= 5 ? 'score-pass' : ($exam ? 'score-fail' : '') }}">
                    {{ $exam ? $exam->best_score . '/10' : '-' }}
                    @if($exam)
                        <small style="color:#94a3b8">({{ $exam->attempts }} lượt)</small>
                    @endif
                </td>
                <td style="text-align:center">
                    @if($s->diemt10 !== null)
                        <span class="{{ $s->diemt10 >= 5 ? 'score-pass' : 'score-fail' }}">{{ $s->diemt10 }}</span>
                    @else
                        <span style="color:#94a3b8">-</span>
                    @endif
                </td>
                <td style="text-align:center">
                    @if($s->diemchu)
                        <span class="tag {{ in_array($s->diemchu, ['A','B+','B']) ? 'tag-green' : (in_array($s->diemchu, ['C+','C']) ? 'tag-amber' : 'tag-red') }}">
                            {{ $s->diemchu }}
                        </span>
                    @else
                        <span style="color:#94a3b8">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop
