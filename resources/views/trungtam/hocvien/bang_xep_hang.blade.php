@extends("trungtam.center_sv_master")
@section("page_title", "Bảng xếp hạng")
@section("content")
<link rel="stylesheet" href="/css/leaderboard.css">

@php
    $isGroup = $isGroupStudent ?? (!empty($classes) && count($classes) > 0);
    $curScope = $scope ?? 'program';
    $curPeriod = $period ?? 'all';
    $myMasv = session('masv');
    $podiumClasses = [1 => 'first', 2 => 'second', 3 => 'third'];
    $leaderboardUrl = route('center.hv.leaderboard');
    $classOptions = collect($classes ?? [])->map(function ($class) {
        $classLabel = $class->ten_lop ?: $class->ma_lop;

        return [
            'value' => (string) $class->id,
            'label' => $classLabel,
            'title' => $classLabel,
        ];
    })->values()->all();
    $periodOptions = [
        ['value' => 'day', 'label' => 'Hôm nay'],
        ['value' => 'week', 'label' => 'Tuần này'],
        ['value' => 'month', 'label' => 'Tháng này'],
        ['value' => 'all', 'label' => 'Tất cả thời gian'],
    ];
@endphp

<div class="lb-wrap lb-wrap-student">
    <style>
        .lb-wrap .center-page-header-btn.lb-scope-tab.is-active {
            background: #ffffff !important;
            border-color: #ffffff !important;
            color: var(--primary-color, #1E3A8A) !important;
        }

        .lb-wrap .center-page-header-btn.lb-scope-tab.is-active i {
            color: inherit !important;
        }

        #leaderboard-filter-form .center-filter-fields > .lb-class-filter {
            flex: 1 1 280px !important;
            max-width: 420px !important;
        }

        #leaderboard-filter-form .center-filter-fields > .lb-period-filter {
            flex: 0 1 180px !important;
            max-width: 220px !important;
        }

        #leaderboard-filter-form .center-form-select__menu {
            min-width: 100% !important;
        }
    </style>

    @if(!$isGroup)
        <x-center.page-header
            title="Bảng xếp hạng học viên"
            description="Tính năng xếp hạng kết quả học tập dành cho học viên lớp nhóm."
            icon="fa-trophy"
            badge="Học viên"
        />

        <div class="lb-empty" style="background:#fff;border-radius:12px;padding:56px 24px;border:1px solid #e2e8f0;text-align:center;margin-top:20px">
            <i class="fa fa-users" style="font-size:48px;color:var(--primary-color,#1E3A8A);margin-bottom:12px"></i>
            <div style="font-weight:700;font-size:16px;color:#1e293b">Bảng xếp hạng chỉ dành cho học viên lớp nhóm</div>
            <div style="font-size:13px;color:#64748b;margin-top:6px;max-width:480px;margin-left:auto;margin-right:auto">
                Bảng xếp hạng chỉ áp dụng cho học viên tham gia các lớp học nhóm đang hoạt động. Hiện tại bạn chưa có lớp học nhóm nào để tham gia xếp hạng.
            </div>
        </div>
    @else
        <x-center.page-header
            title="Bảng xếp hạng học viên"
            description="So sánh kết quả học tập trong chương trình hoặc lớp học bạn đang theo học."
            icon="fa-trophy"
            badge="Học viên"
        >
            <x-slot:actions>
                @if($selectedClass && $selectedClass->program_id)
                    <a href="{{ $leaderboardUrl }}?scope=program&period={{ $curPeriod }}&class_id={{ $selectedClass->id }}" class="center-page-header-btn lb-scope-tab {{ $curScope === 'program' ? 'is-active' : '' }}"><i class="fa fa-sitemap"></i> Theo chương trình</a>
                @endif
                <a href="{{ $leaderboardUrl }}?scope=class&period={{ $curPeriod }}@if($selectedClass)&class_id={{ $selectedClass->id }}@endif" class="center-page-header-btn lb-scope-tab {{ $curScope === 'class' ? 'is-active' : '' }}"><i class="fa fa-users"></i> Theo lớp học</a>
            </x-slot:actions>
        </x-center.page-header>

        <x-center.filter-bar
            id="leaderboard-filter-form"
            :action="$leaderboardUrl"
            title="Bộ lọc bảng xếp hạng"
            :search-name="''"
            :reset-url="$leaderboardUrl . '?scope=' . $curScope . ($selectedClass ? '&class_id=' . $selectedClass->id : '')"
        >
            <x-slot:fields>
                <input type="hidden" name="scope" value="{{ $curScope }}">
                @if(count($classOptions) > 1)
                    <x-center.form-select
                        class="lb-class-filter"
                        id="leaderboard-class"
                        name="class_id"
                        label="Lớp học"
                        :options="$classOptions"
                        :selected="(string) ($selectedClass->id ?? '')"
                        placeholder="Chọn lớp học"
                        :show-placeholder="false"
                    />
                @elseif($selectedClass)
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                @endif
                <x-center.form-select
                    class="lb-period-filter"
                    id="leaderboard-period"
                    name="period"
                    label="Thời gian"
                    :options="$periodOptions"
                    :selected="$curPeriod"
                    placeholder="Chọn thời gian"
                    :show-placeholder="false"
                />
            </x-slot:fields>
        </x-center.filter-bar>

        <div class="lb-note">
            <i class="fa fa-info-circle" style="margin-top:2px;color:#0f766e"></i>
            <div>
                @if($selectedClass)
                    @if($curScope === 'program')
                        Đang xem xếp hạng theo <strong>chương trình {{ $selectedProgramName }}</strong> (lớp {{ $selectedClass->ten_lop ?? $selectedClass->ma_lop }}).
                    @else
                        Đang xem xếp hạng theo <strong>lớp học {{ $selectedClass->ten_lop ?? $selectedClass->ma_lop }}</strong> (chương trình {{ $selectedProgramName }}).
                    @endif
                @endif
                Bảng xếp hạng dành cho học viên lớp nhóm. Điểm học thuật quy đổi từ bài thi, quiz và bài tập; điểm chăm chỉ từ video/bài học đã hoàn thành; điểm tương tác từ buổi học trực tuyến có tham gia.
                @if(!empty($updatedAt)) Cập nhật gần nhất: {{ $updatedAt }}. @endif
            </div>
        </div>

        @if(empty($ranking))
            <div class="lb-empty">
                <i class="fa fa-trophy" style="font-size:42px;color:#f59e0b;margin-bottom:10px"></i>
                <div style="font-weight:800;color:#111827">Chưa có dữ liệu xếp hạng</div>
                <div style="font-size:13px;margin-top:4px">Chưa có dữ liệu điểm XP cho khoảng thời gian này. Hãy hoàn thành bài học và bài kiểm tra để tích lũy điểm!</div>
            </div>
        @else
            @if(count($ranking) >= 3)
                <div class="lb-podium">
                    @foreach([2, 1, 3] as $rank)
                        @php $student = $ranking[$rank - 1]; @endphp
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
                @foreach($ranking as $student)
                    @php
                        $isMe = $myMasv && (string)$student['masv'] === (string)$myMasv;
                        $rankClass = $student['rank'] <= 3 ? 'top-' . $student['rank'] : '';
                    @endphp
                    <div class="lb-row {{ $isMe ? 'is-me' : '' }} {{ $student['rank'] <= 3 ? 'lb-row-top-' . $student['rank'] : '' }}">
                        <div class="lb-rank {{ $rankClass }}">{{ $student['rank'] }}</div>
                        <div class="lb-student">
                            <div class="lb-avatar">{{ mb_strtoupper(mb_substr($student['ten'] ?? 'H', 0, 1)) }}</div>
                            <div class="lb-student-main">
                                <div class="lb-student-name">
                                    {{ trim(($student['hodem'] ?? '') . ' ' . ($student['ten'] ?? '')) }}
                                    @if($isMe)<span class="lb-me-tag">Bạn</span>@endif
                                </div>
                                <div class="lb-student-sub">{{ $student['masv'] }} · Hoàn thành {{ $student['completed_lessons'] }} bài · Tham gia {{ $student['attendance_count'] }} buổi</div>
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

        @if(!empty($myRank))
            <div class="lb-sticky">
                <div>
                    <div class="lb-sticky-title">Vị trí của bạn</div>
                    <div class="lb-sticky-value">Hạng {{ $myRank['rank'] }} · {{ number_format($myRank['total_points']) }} XP</div>
                </div>
                <div class="lb-sticky-gap">
                    @if(($myRank['points_to_next'] ?? 0) > 0)
                        Còn {{ number_format($myRank['points_to_next']) }} XP để vượt người xếp trên
                    @else
                        Bạn đang dẫn đầu bảng này
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
