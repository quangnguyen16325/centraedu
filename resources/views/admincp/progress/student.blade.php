@extends('admincp.ad_master')
@section('content')
<style>
.sv-header { background: linear-gradient(135deg, #8b5cf6, #6d28d9); border-radius: 14px; padding: 24px 28px; margin-bottom: 20px; color: #fff; }
.sv-section { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.sv-table { width: 100%; border-collapse: collapse; }
.sv-table th { background: #f8fafc; padding: 10px 14px; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
.sv-table td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
.sv-table tr:hover { background: #f8fafc; }

.progress-sm { height: 6px; border-radius: 3px; background: #e2e8f0; overflow: hidden; display: inline-block; width: 60px; vertical-align: middle; margin-left: 6px; }
.progress-sm-fill { height: 100%; border-radius: 3px; }

.tag { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
.tag-green { background: #d1fae5; color: #065f46; }
.tag-amber { background: #fef3c7; color: #92400e; }
.tag-red { background: #fee2e2; color: #991b1b; }
.tag-gray { background: #f1f5f9; color: #94a3b8; }
</style>

<div class="col-md-12">
    {{-- Header --}}
    <div class="sv-header">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap">
            <div>
                <h2 style="margin:0 0 6px; font-size:20px; font-weight:700">
                    <i class="fa fa-user"></i> {{ ($sv->hodem ?? '') . ' ' . ($sv->ten ?? '') }}
                </h2>
                <p style="margin:0; opacity:0.85; font-size:13px">
                    Mã SV: {{ $masv }} • Email: {{ $sv->email ?? '-' }}
                </p>
            </div>
            <a href="{{ route('ad.progress.index') }}" class="btn btn-default" style="border-radius:8px; color:#333">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>

    <h4 style="font-size:14px; color:#1e293b; margin-bottom:14px; font-weight:600">
        <i class="fa fa-book"></i> Danh sách lớp HP tham gia ({{ $classes->count() }})
    </h4>

    <div class="sv-section">
        <table class="sv-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lớp HP</th>
                    <th>Học phần</th>
                    <th>Giảng viên</th>
                    <th style="text-align:center">Tiến độ dạy</th>
                    <th style="text-align:center">Chuyên cần</th>
                    <th style="text-align:center">Điểm CK</th>
                    <th style="text-align:center">Xếp loại</th>
                </tr>
            </thead>
            <tbody>
            @foreach($classes as $i => $c)
            @php
                $totalS = ($syllabusCountByLhp[$c->lhp_id] ?? 0) ?: ($syllabusCountByHp[$c->hocphan_id] ?? 0);
                $taught = $taughtCounts[$c->lhp_id] ?? 0;
                $teachPct = $totalS > 0 ? round(($taught / $totalS) * 100) : 0;

                $absences = $absenceCounts[$c->lhp_id] ?? 0;
                $attendPct = $totalS > 0 ? round(100 - (($absences / $totalS) * 100)) : 100;
                $attendPct = max(0, $attendPct);
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $c->tenlop }}</strong></td>
                <td>{{ $c->tenhocphan ?? '-' }}</td>
                <td style="font-size:12px; color:#475569">{{ trim($c->ten_gv ?? '') ?: '-' }}</td>
                <td style="text-align:center">
                    <span style="font-weight:600; color:{{ $teachPct >= 80 ? '#059669' : ($teachPct >= 50 ? '#d97706' : '#dc2626') }}">
                        {{ $taught }}/{{ $totalS }}
                    </span>
                    <div class="progress-sm">
                        <div class="progress-sm-fill" style="width:{{ $teachPct }}%; background:{{ $teachPct >= 80 ? '#059669' : ($teachPct >= 50 ? '#d97706' : '#dc2626') }}"></div>
                    </div>
                </td>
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
                    @if($c->diemt10 !== null)
                        <span style="font-weight:600; color:{{ $c->diemt10 >= 5 ? '#059669' : '#dc2626' }}">
                            {{ $c->diemt10 }}/10
                        </span>
                    @elseif(isset($examResults[$c->hocphan_id]))
                        <span style="color:#64748b">
                            {{ $examResults[$c->hocphan_id] }}/10 <small>(online)</small>
                        </span>
                    @else
                        <span class="tag tag-gray">Chưa có</span>
                    @endif
                </td>
                <td style="text-align:center">
                    @if($c->diemchu)
                        <span class="tag {{ in_array($c->diemchu, ['A','B+','B']) ? 'tag-green' : (in_array($c->diemchu, ['C+','C']) ? 'tag-amber' : 'tag-red') }}">
                            {{ $c->diemchu }}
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
