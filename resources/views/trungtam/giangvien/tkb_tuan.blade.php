@extends('trungtam.center_gv_master')
@section('page_title', 'Lịch giảng dạy theo tuần')
@section('styles')<link rel="stylesheet" href="{{ asset('css/teacher-timetable.css') }}?v=20261027.1">@endsection
@section('content')
@include('trungtam.giangvien.partials.timetable_session_styles')
@php
    $isDayView = $viewMode === 'day';
    $filterResetUrl = $isDayView
        ? route('center.gv.tkb_tuan', ['week' => $weekValue, 'date' => $selectedDate, 'mode' => 'day'])
        : route('center.gv.tkb_tuan', ['week' => $weekValue]);
@endphp
<div class="teacher-timetable-page">
    <x-center.page-header :title="$isDayView ? 'Lịch giảng dạy theo ngày' : 'Lịch giảng dạy theo tuần'" :description="$isDayView ? $selectedDateLabel : $weekStartLabel . ' - ' . $weekEndLabel" icon="fa-calendar" :badge="$isDayView ? 'Theo ngày' : 'Theo tuần'">
        <x-slot name="actions">
            @if(!$isDayView)
                <a href="{{ $prevWeekUrl }}" class="center-page-header-btn" title="Xem tuần trước"><i class="fa fa-angle-left"></i><span>Tuần trước</span></a>
                <a href="{{ $currentWeekUrl }}" class="center-page-header-btn" title="Quay về tuần hiện tại"><i class="fa fa-dot-circle-o"></i><span>Tuần hiện tại</span></a>
                <a href="{{ $nextWeekUrl }}" class="center-page-header-btn" title="Xem tuần sau"><span>Tuần sau</span><i class="fa fa-angle-right"></i></a>
            @else
                <a href="{{ $previousDayUrl }}" class="center-page-header-btn" title="Xem ngày trước"><i class="fa fa-angle-left"></i><span>Ngày trước</span></a>
                <a href="{{ $nextDayUrl }}" class="center-page-header-btn" title="Xem ngày sau"><span>Ngày sau</span><i class="fa fa-angle-right"></i></a>
                <a href="{{ $weekViewUrl }}" class="center-page-header-btn" title="Chuyển sang lịch tuần"><i class="fa fa-th-list"></i><span>Xem cả tuần</span></a>
            @endif
            <a href="{{ $monthlyUrl }}" class="center-page-header-btn" title="Chuyển sang lịch tháng"><i class="fa fa-calendar-o"></i><span>Theo tháng</span></a>
            <a href="{{ route('center.gv.tkb') }}" class="center-page-header-btn" title="Xem thời khóa biểu tổng thể"><i class="fa fa-calendar"></i><span>Tổng thể</span></a>
        </x-slot>
    </x-center.page-header>
    <x-center.filter-bar :action="route('center.gv.tkb_tuan')" id="teacher-week-filter" title="Lọc lịch giảng dạy" search-name="search" search-label="Tìm lớp hoặc môn học" :search-value="$search" search-placeholder="Tên lớp, mã lớp, môn học..." :reset-url="$filterResetUrl" :default-collapsed="!$search && !$selectedClassId">
        <x-slot name="fields">
            <x-center.form-select id="teacher-week-class" name="class_id" :options="$classOptions" :selected="$selectedClassId ? (string) $selectedClassId : ''" placeholder="Tất cả lớp được phân công" label="Lớp giảng dạy" />
            <input type="hidden" name="week" value="{{ $weekValue }}"><input type="hidden" name="date" value="{{ $selectedDate }}"><input type="hidden" name="mode" value="{{ $viewMode }}">
        </x-slot>
    </x-center.filter-bar>
    @if(!empty($leaveNotices))
        <div class="teacher-leave-notices" role="status" aria-label="Thông báo báo nghỉ">
            <div class="teacher-leave-notices__heading"><i class="fa fa-bell-o" aria-hidden="true"></i> Thông báo báo nghỉ</div>
            <div class="teacher-leave-notices__list">
                @foreach($leaveNotices as $notice)
                    <div class="teacher-leave-notices__item">
                        <i class="fa fa-ban" aria-hidden="true"></i>
                        <span>Đã báo nghỉ lớp <strong>{{ $notice['class_name'] }}</strong> ngày <strong>{{ $notice['date_label'] }}</strong>, {{ $notice['start_time'] }}–{{ $notice['end_time'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    @if($viewMode === 'week')
        @if(empty($weekRows))<div class="teacher-timetable-panel teacher-timetable-empty"><i class="fa fa-calendar-o"></i>Chưa có buổi dạy phù hợp với bộ lọc.</div>
        @else<div class="teacher-timetable-panel teacher-week-scroll"><table class="teacher-week-table"><thead><tr><th>Khung giờ</th>@foreach($weekHeaders as $header)<th class="{{ $header['is_today'] ? 'is-today' : '' }}"><a class="teacher-week-table__day-link" href="{{ route('center.gv.tkb_tuan', array_filter(['week' => $weekValue, 'mode' => 'day', 'date' => $header['value'], 'search' => $search, 'class_id' => $selectedClassId], static fn ($value): bool => null !== $value && '' !== $value)) }}" title="Xem lịch ngày {{ $header['name'] }}, {{ $header['date'] }}">{{ $header['name'] }}<small>{{ $header['date'] }}</small><span>Xem ngày</span></a></th>@endforeach</tr></thead><tbody>@foreach($weekRows as $row)<tr><td class="is-time">{{ $row['label'] }}</td>@foreach($row['days'] as $daySessions)<td>@foreach($daySessions as $session)@include('trungtam.giangvien.partials.timetable_session', ['session' => $session])@endforeach</td>@endforeach</tr>@endforeach</tbody></table></div>@endif
    @else
        @if(empty($daySessions))<div class="teacher-timetable-panel teacher-timetable-empty"><i class="fa fa-calendar-o"></i>Chưa có buổi dạy trong ngày này.</div>@else<div class="teacher-timetable-panel teacher-day-list">@foreach($daySessions as $session)@include('trungtam.giangvien.partials.timetable_session', ['session' => $session, 'large' => true])@endforeach</div>@endif
    @endif
</div>
@endsection
