@extends('admincp.ad_master')
@section('content')
<div class="col-md-10 col-md-offset-1">
    <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff">
        <h3 style="margin:0">📊 Kết quả Quiz: {{ $quiz->title }}</h3>
    </div>
    <div style="background:#fff;border-radius:10px;border:1px solid #e2e8f0;overflow:hidden">
        <table style="width:100%"><thead><tr style="background:#f8fafc"><th style="padding:10px 12px;font-size:11px;color:#64748b">Mã SV</th><th style="padding:10px 12px;font-size:11px;color:#64748b">Họ tên</th><th style="padding:10px 12px;font-size:11px;color:#64748b">Điểm</th><th style="padding:10px 12px;font-size:11px;color:#64748b">Đúng</th><th style="padding:10px 12px;font-size:11px;color:#64748b">Thời gian</th></tr></thead>
        <tbody>
        @forelse($attempts as $a)
        <tr><td style="padding:10px 12px;font-size:13px">{{ $a->masv }}</td><td style="padding:10px 12px;font-size:13px">{{ $a->hodem ?? '' }} {{ $a->ten ?? '' }}</td>
            <td style="padding:10px 12px;font-size:13px;font-weight:600;color:{{ $a->score >= $quiz->pass_score ? '#059669' : '#dc2626' }}">{{ $a->score }}/10</td>
            <td style="padding:10px 12px;font-size:13px">{{ $a->correct_count }}/{{ $a->total_questions }}</td>
            <td style="padding:10px 12px;font-size:12px;color:#94a3b8">{{ $a->submitted_at ? \Carbon\Carbon::parse($a->submitted_at)->format('d/m H:i') : '-' }}</td></tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:30px;color:#94a3b8">Chưa có lượt thi</td></tr>
        @endforelse
        </tbody></table>
    </div>
</div>
@stop
