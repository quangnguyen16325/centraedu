@extends("trungtam.center_gv_master")
@section("page_title", "Bảng xếp hạng")
@section("content")
<link rel="stylesheet" href="/css/leaderboard.css">

@php
    $curPeriod = $period ?? 'all';
    $selectedClassId = $selectedClassId ?? null;
    $podiumClasses = [1 => 'first', 2 => 'second', 3 => 'third'];
@endphp

<div class="lb-wrap">
    <div class="lb-hero">
        <h2><i class="fa fa-trophy"></i> Bảng xếp hạng học viên <span class="lb-role-badge">Giáo viên</span></h2>
        <p>Tổng điểm BXH = Điểm học thuật + Điểm chăm chỉ + Điểm tương tác. Dữ liệu được cache và cập nhật mỗi 15 phút.</p>
    </div>

    <div class="lb-filter-row">
        <div class="lb-select">
            <form method="GET">
                <input type="hidden" name="period" value="{{ $curPeriod }}">
                <select name="lhp_id" onchange="this.form.submit()">
                    <option value="">-- Tất cả lớp phụ trách --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ (int)$selectedClassId === (int)$class->id ? 'selected' : '' }}>{{ $class->ten_lop ?? $class->ma_lop }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="lb-period-select">
            <form method="GET">
                @if($selectedClassId)
                    <input type="hidden" name="lhp_id" value="{{ $selectedClassId }}">
                @endif
                <select name="period" onchange="this.form.submit()">
                    <option value="day" {{ $curPeriod === 'day' ? 'selected' : '' }}>Hôm nay</option>
                    <option value="week" {{ $curPeriod === 'week' ? 'selected' : '' }}>Tuần này</option>
                    <option value="month" {{ $curPeriod === 'month' ? 'selected' : '' }}>Tháng này</option>
                    <option value="all" {{ $curPeriod === 'all' ? 'selected' : '' }}>Tất cả</option>
                </select>
            </form>
        </div>
    </div>

    <div class="lb-note">
        <i class="fa fa-info-circle" style="margin-top:2px;color:#0f766e"></i>
        <div>
            Bảng này chỉ hiển thị học viên thuộc các lớp bạn phụ trách.
            @if(!empty($updatedAt)) Cập nhật gần nhất: {{ $updatedAt }}. @endif
        </div>
    </div>

    @if($rankings->isEmpty())
        <div class="lb-empty">
            <i class="fa fa-trophy" style="font-size:42px;color:#f59e0b;margin-bottom:10px"></i>
            <div style="font-weight:800;color:#111827">Chưa có dữ liệu xếp hạng</div>
            <div style="font-size:13px;margin-top:4px">Vui lòng chọn lớp học khác hoặc chờ hệ thống cập nhật điểm học tập.</div>
        </div>
    @else
        @if(count($rankings) >= 3)
            <div class="lb-podium">
                @foreach([2, 1, 3] as $rank)
                    @php $student = $rankings[$rank - 1]; @endphp
                    <div class="lb-podium-item">
                        <div class="lb-podium-card {{ $podiumClasses[$rank] }}">
                            <div class="lb-medal {{ $podiumClasses[$rank] }}">
                                @if($rank === 1)<i class="fa fa-trophy"></i>@else {{ $rank }} @endif
                            </div>
                            <div class="lb-name">{{ trim(($student['hodem'] ?? '') . ' ' . ($student['ten'] ?? '')) }}</div>
                            <div class="lb-code">{{ $student['masv'] }}</div>
                            <div class="lb-score">{{ number_format($student['total_points']) }} XP</div>
                        </div>
                        <div class="lb-podium-step {{ $podiumClasses[$rank] }}">{{ $rank }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="lb-list">
            <div class="lb-list-head">
                <div>Hạng</div>
                <div>Học viên</div>
                <div style="text-align:right">Học thuật</div>
                <div style="text-align:right">Chăm chỉ</div>
                <div style="text-align:right">Tương tác</div>
                <div style="text-align:right">Tổng XP</div>
            </div>
            @foreach($rankings as $student)
                @php
                    $rankClass = $student['rank'] <= 3 ? 'top-' . $student['rank'] : '';
                @endphp
                <div class="lb-row {{ $student['rank'] <= 3 ? 'lb-row-top-' . $student['rank'] : '' }}">
                    <div class="lb-rank {{ $rankClass }}">{{ $student['rank'] }}</div>
                    <div class="lb-student">
                        <div class="lb-avatar">{{ mb_strtoupper(mb_substr($student['ten'] ?? 'H', 0, 1)) }}</div>
                        <div class="lb-student-main">
                            <div class="lb-student-name">{{ trim(($student['hodem'] ?? '') . ' ' . ($student['ten'] ?? '')) }}</div>
                            <div class="lb-student-sub">
                                {{ $student['masv'] }}
                                @if(!empty($student['ten_lop'])) · {{ $student['ten_lop'] }} @endif
                                · Hoàn thành {{ $student['completed_lessons'] }} bài · Tham gia {{ $student['attendance_count'] }} buổi
                            </div>
                        </div>
                    </div>
                    <div class="lb-metric" title="XP học thuật lấy từ kết quả thi, quiz và bài tập đã nộp."><span class="lb-metric-value"><strong>{{ number_format($student['academic_points']) }}</strong>XP</span></div>
                    <div class="lb-metric" title="XP chăm chỉ lấy từ video/bài học đã hoàn thành."><span class="lb-metric-value"><strong>{{ number_format($student['diligence_points']) }}</strong>XP</span></div>
                    <div class="lb-metric" title="XP tương tác lấy từ số buổi học có điểm danh tham gia."><span class="lb-metric-value"><strong>{{ number_format($student['interaction_points']) }}</strong>XP</span></div>
                    <div class="lb-points">{{ number_format($student['total_points']) }} XP</div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
