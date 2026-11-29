@extends('admincp.ad_master')
@section('content')
<style>
.res-header { background: linear-gradient(135deg, #059669, #047857); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.res-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.res-table table { width: 100%; }
.res-table th { background: #f8fafc; padding: 10px 12px; font-size: 11px; color: #64748b; text-transform: uppercase; }
.res-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.score-pass { color: #059669; font-weight: 700; }
.score-fail { color: #dc2626; font-weight: 700; }
</style>
<div class="col-md-12">
    <div class="res-header">
        <h2><i class="fa fa-bar-chart"></i> Kết quả: {{ $exam->title }}</h2>
        <p style="margin:4px 0 0; opacity:0.8; font-size:13px">{{ $exam->tenhocphan ?? '' }} ({{ $exam->mahocphan ?? '' }}) • {{ $attempts->count() }} lượt thi</p>
    </div>
    <div class="res-table">
        <table>
            <thead><tr><th>#</th><th>Mã SV</th><th>Họ tên</th><th>Điểm</th><th>Đúng</th><th>Thời gian nộp</th><th>Trạng thái</th></tr></thead>
            <tbody>
            @forelse($attempts as $i => $a)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $a->masv }}</td>
                <td>{{ ($a->hodem ?? '') . ' ' . ($a->ten ?? '') }}</td>
                <td class="{{ $a->score >= $exam->pass_score ? 'score-pass' : 'score-fail' }}">{{ $a->score ?? '-' }}/10</td>
                <td>{{ $a->correct_count }}/{{ $a->total_questions }}</td>
                <td>{{ $a->submitted_at ? \Carbon\Carbon::parse($a->submitted_at)->format('d/m/Y H:i') : '-' }}</td>
                <td>{{ $a->status }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:30px">Chưa có SV nào thi</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ route('ad.exam.index') }}" class="btn btn-default" style="border-radius:8px; margin-top:16px">← Quay lại</a>
</div>
@stop
