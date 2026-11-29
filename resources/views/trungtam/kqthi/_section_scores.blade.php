@once
<style>
.kq-section-scores{width:100%;border-collapse:collapse;font-size:13px;text-align:left;color:#334155}
.kq-section-scores th,.kq-section-scores td{padding:10px 12px;border-bottom:1px solid #edf1f7;white-space:normal}
.kq-section-scores th{background:#f8fafc;font-weight:700;color:#52627a}
.kq-section-scores td:nth-child(n+2){white-space:nowrap}
.kq-section-scores tr:last-child td{border-bottom:0}
</style>
@endonce
<table class="kq-section-scores" aria-label="Điểm từng phần">
    <thead><tr><th>Phần thi</th><th>Điểm</th><th>Số câu đúng</th></tr></thead>
    <tbody>
        @foreach($sectionRows as $section)
            <tr>
                <td>{{ $section['name'] }}</td>
                <td><strong>{{ $section['score'] }} / {{ $section['maximum'] }}</strong></td>
                <td>
                    {{ $section['correct'] }} / {{ $section['questions'] }}
                    @if($section['pending'] > 0)
                        <small>· {{ $section['pending'] }} câu chờ chấm</small>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
