@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('page_title', 'Bảng xếp hạng')
@section('content')
<link rel="stylesheet" href="/css/leaderboard.css">
<style>
.lb-hero {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%) !important;
    border-radius: 16px !important;
    padding: 26px 28px !important;
    color: #fff !important;
    margin-bottom: 20px !important;
    border: none !important;
    box-shadow: 0 8px 24px rgba(var(--primary-rgb, 30, 58, 138), .2) !important;
    position: relative;
    overflow: hidden;
}
.lb-hero::before {
    content: ''; position: absolute; top: -40px; right: -20px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(255, 255, 255, .1), transparent 70%);
    border-radius: 50%;
}
.lb-hero h2 {
    font-size: 22px !important;
    font-weight: 800 !important;
    margin-bottom: 6px !important;
}
.lb-hero p {
    font-size: 13px !important;
    opacity: 0.9;
}

.lb-tabs {
    display: inline-flex !important;
    background: #f1f5f9 !important;
    padding: 4px !important;
    border-radius: 12px !important;
    gap: 4px !important;
    margin: 0 0 20px !important;
    border: 1px solid #e2e8f0 !important;
    flex-wrap: nowrap !important;
}
.lb-tab {
    flex: none !important;
    min-width: auto !important;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    background: transparent !important;
    color: #64748b !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    transition: all 0.2s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
}
.lb-tab:hover {
    color: var(--primary-color, #1E3A8A) !important;
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
    text-decoration: none !important;
}
.lb-tab.active {
    background: #fff !important;
    color: var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08) !important;
}

.lb-filter-row {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 12px !important;
    margin-bottom: 20px !important;
    background: #fff !important;
    padding: 16px 20px !important;
    border-radius: 16px !important;
    border: 1px solid #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02) !important;
}
.lb-filter-row > div {
    display: flex !important;
    gap: 12px !important;
}
.lb-select {
    margin-bottom: 0 !important;
}
.lb-select select,
.lb-period-select select {
    height: 48px !important;
    padding: 0 42px 0 16px !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 12px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    background-color: #fff !important;
    background-image: linear-gradient(45deg, transparent 50%, #94a3b8 50%), linear-gradient(135deg, #94a3b8 50%, transparent 50%) !important;
    background-position: calc(100% - 18px) 50%, calc(100% - 12px) 50% !important;
    background-size: 6px 6px, 6px 6px !important;
    background-repeat: no-repeat !important;
    appearance: none !important;
    -webkit-appearance: none !important;
    outline: none !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
    min-width: 210px !important;
}
.lb-select select:focus,
.lb-period-select select:focus {
    border-color: var(--primary-color, #1E3A8A) !important;
    background-color: #fff !important;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
}

.lb-note {
    display: flex !important;
    gap: 10px !important;
    align-items: flex-start !important;
    background: #fffcfc !important;
    border: 1px solid #fee2e2 !important;
    border-left: 4px solid var(--primary-color, #1E3A8A) !important;
    border-radius: 12px !important;
    padding: 14px 18px !important;
    margin-bottom: 24px !important;
    color: #64748b !important;
    font-size: 13px !important;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.02) !important;
}

.lb-podium {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 30px;
    padding-top: 20px;
}
.lb-podium-item {
    flex: 1;
    max-width: 240px;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}
.lb-podium-card {
    background: #fff;
    border-radius: 16px 16px 0 0;
    padding: 24px 20px;
    width: 100%;
    text-align: center;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    border: 1px solid #e2e8f0;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    z-index: 2;
}
.lb-podium-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
}
.lb-podium-card.first {
    border-color: #fbbf24;
    background: linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);
    box-shadow: 0 15px 35px rgba(245, 158, 11, 0.15);
}
.lb-podium-card.second {
    border-color: #cbd5e1;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}
.lb-podium-card.third {
    border-color: #fdba74;
    background: linear-gradient(180deg, #fff7ed 0%, #ffffff 100%);
}
.lb-podium-step {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 900;
    color: #fff;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
    z-index: 1;
}
.lb-podium-step.first {
    height: 100px;
    background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
}
.lb-podium-step.second {
    height: 70px;
    background: linear-gradient(135deg, #cbd5e1 0%, #64748b 100%);
}
.lb-podium-step.third {
    height: 50px;
    background: linear-gradient(135deg, #fdba74 0%, #c2410c 100%);
}
.lb-medal {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 12px;
    color: #fff;
    font-weight: 800;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
.lb-medal.first {
    background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
}
.lb-medal.second {
    background: linear-gradient(135deg, #cbd5e1 0%, #64748b 100%);
}
.lb-medal.third {
    background: linear-gradient(135deg, #fdba74 0%, #c2410c 100%);
}
.lb-name {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.lb-code {
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 8px;
}
.lb-score {
    font-size: 18px;
    font-weight: 900;
    color: var(--primary-color, #1E3A8A) !important;
}

.lb-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}
.lb-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}
.lb-table th {
    padding: 14px 16px;
    font-size: 11px;
    color: #475569;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: linear-gradient(to right, #f8fafc, #f1f5f9);
    border-bottom: 2px solid #e2e8f0;
}
.lb-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b;
    font-weight: 500;
    vertical-align: middle;
}
.lb-table tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04) !important;
}
.lb-table tr:last-child td {
    border-bottom: none;
}
.lb-avatar {
    background: var(--primary-color, #1E3A8A) !important;
}

.lb-row-top-1 {
    border-left: 4px solid #fbbf24 !important;
}
.lb-row-top-2 {
    border-left: 4px solid #cbd5e1 !important;
}
.lb-row-top-3 {
    border-left: 4px solid #fdba74 !important;
}
.lb-metric {
    text-align: center !important;
}
.lb-metric-detail-list {
    justify-content: center !important;
}
.lb-rank {
    margin: 0 auto !important;
}
@media (max-width: 767px) {
    .lb-admin-page {
        padding: 0 10px !important;
    }
    .lb-hero {
        padding: 20px !important;
        border-radius: 14px !important;
    }
    .lb-tabs,
    .lb-filter-row,
    .lb-filter-row > div {
        width: 100% !important;
    }
    .lb-tabs {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        overflow: visible !important;
        width: 100% !important;
    }
    .lb-tab {
        justify-content: center;
        min-width: 0 !important;
        padding: 9px 8px !important;
    }
    .lb-filter-row,
    .lb-filter-row > div {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .lb-filter-row {
        padding: 14px !important;
    }
    .lb-select,
    .lb-period-select {
        width: 100% !important;
    }
    .lb-select select,
    .lb-period-select select {
        width: 100% !important;
    }
    .lb-podium {
        gap: 8px !important;
        align-items: flex-end !important;
    }
    .lb-podium-card {
        min-width: 0 !important;
        padding: 14px 8px !important;
    }
    .lb-podium-item {
        min-width: 0 !important;
    }
    .lb-card {
        overflow: visible !important;
    }
    .lb-table-scroll {
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }
    .lb-table {
        min-width: 720px !important;
    }
}
</style>

@php
    $scopeId = $scopeId ?? null;
    $curScope = $scope ?? 'all';
    $curPeriod = $period ?? 'all';
    $podiumClasses = [1 => 'first', 2 => 'second', 3 => 'third'];
@endphp

<div class="col-md-12 lb-admin-page">
    <div class="lb-wrap">
        <x-center.page-header
            title="Bảng xếp hạng học viên"
            description="Tổng điểm BXH = Điểm học thuật + Điểm chăm chỉ + Điểm tương tác. Dữ liệu được cache và cập nhật mỗi 15 phút."
            icon="fa-trophy"
            badge="Quản trị"
        />
        <div class="lb-tabs">
            <a href="?scope=all&period={{ $curPeriod }}" class="lb-tab {{ $curScope === 'all' ? 'active' : '' }}"><i class="fa fa-globe"></i> Toàn trung tâm</a>
            <a href="?scope=program&period={{ $curPeriod }}" class="lb-tab {{ $curScope === 'program' ? 'active' : '' }}"><i class="fa fa-sitemap"></i> Chương trình</a>
            <a href="?scope=class&period={{ $curPeriod }}" class="lb-tab {{ $curScope === 'class' ? 'active' : '' }}"><i class="fa fa-users"></i> Lớp học</a>
        </div>

        <div class="lb-filter-row">
            @if($curScope === 'program' && isset($programs) && $programs->isNotEmpty())
                <div class="lb-select">
                    <form method="GET">
                        <input type="hidden" name="scope" value="program">
                        <input type="hidden" name="period" value="{{ $curPeriod }}">
                        <select name="scope_id" onchange="this.form.submit()">
                            <option value="">-- Chọn chương trình --</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}" {{ $scopeId == $program->id ? 'selected' : '' }}>{{ $program->ten }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @elseif($curScope === 'class' && isset($classes) && $classes->isNotEmpty())
                <div class="lb-select">
                    <form method="GET">
                        <input type="hidden" name="scope" value="class">
                        <input type="hidden" name="period" value="{{ $curPeriod }}">
                        <select name="scope_id" onchange="this.form.submit()">
                            <option value="">-- Chọn lớp --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $scopeId == $class->id ? 'selected' : '' }}>{{ $class->ten_lop ?? $class->ma_lop }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif

            <div class="lb-period-select">
                <form method="GET">
                    <input type="hidden" name="scope" value="{{ $curScope }}">
                    @if($scopeId)
                        <input type="hidden" name="scope_id" value="{{ $scopeId }}">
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
            <i class="fa fa-info-circle" style="margin-top:2px;color:var(--primary-color)"></i>
            <div>
                Điểm học thuật quy đổi từ bài thi, quiz và bài tập; điểm chăm chỉ từ video/bài học đã hoàn thành; điểm tương tác từ điểm danh Zoom/WebRTC/Jitsi hoặc buổi học có ghi nhận tham gia.
                @if(!empty($updatedAt)) Cập nhật gần nhất: {{ $updatedAt }}. @endif
            </div>
        </div>

        @if($ranking->isEmpty())
            <div class="lb-empty">
                <i class="fa fa-trophy" style="font-size:42px;color:#fbbf24;margin-bottom:10px"></i>
                <div style="font-weight:800;color:#111827">Chưa có dữ liệu xếp hạng</div>
                <div style="font-size:13px;margin-top:4px">Hãy chọn phạm vi khác hoặc chờ hệ thống cập nhật điểm học tập.</div>
            </div>
        @else
            @if($ranking->currentPage() == 1 && $ranking->count() >= 3)
                <div class="lb-podium">
                    @foreach([2, 1, 3] as $rank)
                        @php $student = $ranking[$rank - 1]; @endphp
                        <div class="lb-podium-item">
                            <div class="lb-podium-card {{ $podiumClasses[$rank] }}">
                                <div style="font-size: 28px; margin-bottom: 6px; line-height: 1">
                                    @if($rank === 1)👑@elseif($rank === 2)🥈@else🥉@endif
                                </div>
                                <div class="lb-medal {{ $podiumClasses[$rank] }}">
                                    @if($rank === 1)<i class="fa fa-trophy"></i>@else {{ $rank }} @endif
                                </div>
                                <div class="lb-name">
                                    <a href="{{ route('ad.center.student.show', ['masv' => $student['masv']]) }}" style="color:inherit;text-decoration:none;font-weight:800">
                                        {{ trim(($student['hodem'] ?? '') . ' ' . ($student['ten'] ?? '')) }}
                                    </a>
                                </div>
                                <div class="lb-code">{{ $student['masv'] }}</div>
                                <div class="lb-score">{{ number_format($student['total_points']) }} XP</div>
                            </div>
                            <div class="lb-podium-step {{ $podiumClasses[$rank] }}">{{ $rank }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="lb-card">
                <div class="lb-table-scroll">
                    <table class="lb-table">
                    <thead>
                        <tr>
                            <th style="text-align:center;width:8%">Hạng</th>
                            <th style="width:40%">Học viên</th>
                            <th style="text-align:center;width:13%">Học thuật</th>
                            <th style="text-align:center;width:13%">Chăm chỉ</th>
                            <th style="text-align:center;width:13%">Tương tác</th>
                            <th style="text-align:center;width:13%">Tổng XP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $student)
                            @php
                                $rankClass = $student['rank'] <= 3 ? 'top-' . $student['rank'] : '';
                            @endphp
                            <tr class="{{ $student['rank'] <= 3 ? 'lb-row-top-' . $student['rank'] : '' }}">
                                <td style="text-align:center">
                                    <span class="lb-rank {{ $rankClass }}">{{ $student['rank'] }}</span>
                                </td>
                                <td>
                                    <div class="lb-student">
                                        <div class="lb-avatar">{{ mb_strtoupper(mb_substr($student['ten'] ?? 'H', 0, 1)) }}</div>
                                        <div class="lb-student-main">
                                            <div class="lb-student-name">
                                                <a href="{{ route('ad.center.student.show', ['masv' => $student['masv']]) }}" style="font-weight:800;color:#111827;text-decoration:none">
                                                    {{ trim(($student['hodem'] ?? '') . ' ' . ($student['ten'] ?? '')) }}
                                                </a>
                                            </div>
                                            <div class="lb-student-sub">{{ $student['masv'] }} · Hoàn thành {{ $student['completed_lessons'] }} bài · Tham gia {{ $student['attendance_count'] }} buổi</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align:center">
                                    <div class="lb-metric" title="XP học thuật lấy từ kết quả thi, quiz và bài tập đã nộp.">
                                        <strong>{{ number_format($student['academic_points']) }}</strong>
                                        <span class="lb-metric-detail-list" style="justify-content: center;display:flex;gap:6px;font-size:10px;color:#64748b">
                                            <span title="Thi">Thi {{ $student['exam_avg'] }}%</span>
                                            <span title="Quiz">Quiz {{ $student['quiz_avg'] }}%</span>
                                            <span title="Bài tập">BT {{ $student['hw_pct'] }}%</span>
                                        </span>
                                    </div>
                                </td>
                                <td style="text-align:center">
                                    <div class="lb-metric" title="XP chăm chỉ lấy từ video/bài học đã hoàn thành.">
                                        <strong>{{ number_format($student['diligence_points']) }}</strong>
                                        <span class="lb-metric-detail-list" style="justify-content: center;display:flex;gap:6px;font-size:10px;color:#64748b">
                                            <span title="Video">Video {{ $student['progress_pct'] }}%</span>
                                        </span>
                                    </div>
                                </td>
                                <td style="text-align:center">
                                    <div class="lb-metric" title="XP tương tác lấy từ số buổi học có điểm danh tham gia.">
                                        <strong>{{ number_format($student['interaction_points']) }}</strong>
                                        <span class="lb-metric-detail-list" style="justify-content: center;display:flex;gap:6px;font-size:10px;color:#64748b">
                                            <span title="Tham gia">Zoom {{ $student['attendance_count'] }} b</span>
                                        </span>
                                    </div>
                                </td>
                                <td style="text-align:center;font-size:15px;font-weight:900;color:var(--primary-color)">
                                    {{ number_format($student['total_points']) }} XP
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
            </div>

            @if(!$ranking->isEmpty())
                @include('center.partials.center_pagination', ['paginator' => $ranking, 'itemLabel' => 'học viên'])
            @endif
        @endif
    </div>
</div>
@stop
