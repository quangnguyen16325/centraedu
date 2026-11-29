@extends("trungtam.center_sv_master")
@section("page_title", "Thông tin Quiz")
@section("content")
<style>
.details-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
.details-header { background: linear-gradient(135deg, #1e293b, #334155); color: #fff; padding: 40px; }
.details-body { padding: 40px; }
.stat-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; text-align: center; }
.stat-val { font-size: 20px; font-weight: 700; color: #1e293b; display: block; }
.stat-label { font-size: 12px; font-weight: 500; color: #64748b; text-transform: uppercase; }
.attempt-row { padding: 16px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
.attempt-row:last-child { border-bottom: none; }
.status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.status-submitted { background: #dcfce7; color: #166534; }
.status-pending { background: #fef3c7; color: #92400e; }
</style>

<div class="details-card">
    <div class="details-header">
        <div style="display:flex; justify-content:space-between; align-items:center">
            <div>
                <h2 style="margin:0; font-weight:800; font-size:28px">{{ $quiz->title }}</h2>
                <p style="margin:8px 0 0; opacity:.85; font-size:15px">{{ $quiz->ten_lop }}</p>
            </div>
            <div style="text-align:right">
                @if(count($attempts) < $quiz->max_attempts)
                    <a href="/sv/center/quiz/{{ $quiz->id }}/bat-dau" class="btn btn-lg" style="background:linear-gradient(135deg,#10b981,#059669); color:#fff; border-radius:14px; font-weight:700; padding:12px 30px; box-shadow:0 10px 15px rgba(16,185,129,0.3)">
                        🚀 Bắt đầu làm bài
                    </a>
                @else
                    <span class="btn btn-lg disabled" style="background:#475569; color:#fff; border-radius:14px; font-weight:700; opacity:.6">
                        🔒 Hết lượt làm bài
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="details-body">
        <div class="row" style="margin-bottom:40px">
            <div class="col-md-3">
                <div class="stat-box">
                    <span class="stat-val">{{ $quiz->duration_minutes }} phút</span>
                    <span class="stat-label">Thời gian</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <span class="stat-val">{{ count($questions) }}</span>
                    <span class="stat-label">Số câu hỏi</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <span class="stat-val">{{ $quiz->max_attempts }} lượt</span>
                    <span class="stat-label">Giới hạn lượt</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <span class="stat-val">{{ $quiz->pass_score }}%</span>
                    <span class="stat-label">Điểm để đạt</span>
                </div>
            </div>
        </div>

        <h4 style="margin:0 0 20px; font-weight:700; color:#1e293b"><i class="fa fa-history"></i> Lịch sử làm bài ({{ count($attempts) }}/{{ $quiz->max_attempts }})</h4>

        @if(count($attempts) > 0)
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden">
                @foreach($attempts as $idx => $att)
                    <div class="attempt-row">
                        <div>
                            <span style="font-weight:700; color:#1e293b">Lần {{ count($attempts) - $idx }}</span>
                            <span style="color:#94a3b8; font-size:13px; margin-left:12px">{{ date('H:i d/m/Y', strtotime($att->submitted_at)) }}</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:24px">
                            @if((int)$quiz->publish_grade === 1)

                                @if(($att->grading_status ?? '') === 'pending_essay')
                                    <span class="status-badge status-pending">Đang chờ chấm</span>
                                    <span style="font-weight:700; color:#f59e0b">{{ number_format($att->score, 1) }}đ</span>
                                @else
                                    <span class="status-badge status-submitted">Hoàn thành</span>
                                    @php $isPass = (($att->score / ($quiz->total_score ?: 10)) * 100) >= $quiz->pass_score; @endphp
                                    <span style="font-weight:700; color:{{ $isPass ? '#10b981' : '#ef4444' }}">
                                        {{ number_format($att->score, 1) }} / {{ $quiz->total_score }}đ ({{ round(($att->score / ($quiz->total_score ?: 10)) * 100) }}%)
                                    </span>
                                @endif
                                <a href="/sv/center/quiz/attempt/{{ $att->id }}/review" class="btn btn-default btn-xs" style="border-radius:6px">Xem lại</a>

                            @else
                                <span class="status-badge status-pending" style="background:#f1f5f9; color:#64748b"><i class="fa fa-clock-o"></i> Chờ công bố điểm</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <div style="text-align:center; padding:40px; background:#f8fafc; border-radius:16px; color:#64748b; font-style:italic">
                Bạn chưa thực hiện lượt làm bài nào cho đề quiz này.
            </div>
        @endif

    </div>
</div>

<div style="margin-top:20px">
    <a href="/sv/center/quiz" style="color:#64748b; text-decoration:none; font-size:14px"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
</div>
@endsection
