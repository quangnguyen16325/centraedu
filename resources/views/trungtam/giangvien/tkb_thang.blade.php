@extends('trungtam.center_gv_master')
@section('page_title', 'Lịch giảng dạy theo tháng')
@section('styles')<link rel="stylesheet" href="{{ asset('css/teacher-timetable.css') }}?v=20261021.14">@endsection
@section('content')
@include('trungtam.giangvien.partials.timetable_session_styles')
<div class="teacher-timetable-page">
    <x-center.page-header title="Lịch giảng dạy theo tháng" :description="'Tháng ' . $monthLabel . ' · Các buổi dạy của lớp được phân công'" icon="fa-calendar-o" badge="Theo tháng">
        <x-slot name="actions">
            <a href="{{ $previousMonthUrl }}" class="center-page-header-btn" title="Xem tháng trước"><i class="fa fa-angle-left"></i><span>Tháng trước</span></a>
            <a href="{{ $currentMonthUrl }}" class="center-page-header-btn" title="Quay về tháng hiện tại"><i class="fa fa-dot-circle-o"></i><span>Tháng hiện tại</span></a>
            <a href="{{ $nextMonthUrl }}" class="center-page-header-btn" title="Xem tháng sau"><span>Tháng sau</span><i class="fa fa-angle-right"></i></a>
            <a href="{{ $weeklyUrl }}" class="center-page-header-btn" title="Chuyển sang lịch tuần"><i class="fa fa-th-list"></i><span>Theo tuần</span></a>
            <a href="{{ route('center.gv.tkb') }}" class="center-page-header-btn" title="Xem thời khóa biểu tổng thể"><i class="fa fa-calendar"></i><span>Tổng thể</span></a>
        </x-slot>
    </x-center.page-header>
    <x-center.filter-bar :action="route('center.gv.tkb_thang')" id="teacher-month-filter" title="Lọc lịch giảng dạy" search-name="search" search-label="Tìm lớp hoặc môn học" :search-value="$search" search-placeholder="Tên lớp, mã lớp, môn học..." :reset-url="route('center.gv.tkb_thang', ['month' => $monthValue])" :default-collapsed="!$search && !$selectedClassId">
        <x-slot name="fields">
            <div class="teacher-filter-month">
                <label for="teacher-month-picker_visible">Tháng</label>
                <x-center.form-date id="teacher-month-picker" name="month_picker" :value="$monthValue . '-01'" label="Tháng" />
                <input id="teacher-month-value" type="hidden" name="month" value="{{ $monthValue }}">
            </div>
            <x-center.form-select id="teacher-month-class" name="class_id" :options="$classOptions" :selected="$selectedClassId ? (string) $selectedClassId : ''" placeholder="Tất cả lớp được phân công" label="Lớp giảng dạy" />
        </x-slot>
    </x-center.filter-bar>
    @if(!$hasSessions)<div class="teacher-timetable-panel teacher-timetable-empty"><i class="fa fa-calendar-o"></i>Chưa có buổi dạy trong tháng này.</div>@endif
    <div class="teacher-timetable-panel teacher-month-scroll"><div class="teacher-month-calendar">@foreach($dayNames as $dayName)<div class="teacher-month-weekday">{{ $dayName }}</div>@endforeach @foreach($days as $day)<section class="teacher-month-day {{ $day['is_current_month'] ? '' : 'is-outside' }} {{ $day['is_today'] ? 'is-today' : '' }} {{ $day['session_count'] ? 'has-sessions' : '' }}"><div class="teacher-month-day__head"><span>{{ $day['day'] }}</span>@if($day['session_count'])<span>{{ $day['session_count'] }} buổi</span>@endif</div><div class="teacher-month-day__sessions">@foreach($day['visible_sessions'] as $session)@include('trungtam.giangvien.partials.timetable_session', ['session' => $session])@endforeach @if($day['has_more_sessions'])<button type="button" class="teacher-month-more" data-day-target="teacher-day-{{ $day['date'] }}">Xem tất cả ({{ $day['session_count'] }})</button>@endif</div></section>@endforeach</div></div>
    @foreach($days as $day)@if($day['has_more_sessions'])<div id="teacher-day-{{ $day['date'] }}" class="teacher-day-modal" hidden><div class="teacher-day-modal__card" role="dialog" aria-modal="true" aria-label="Buổi dạy ngày {{ $day['label'] }}"><div class="teacher-day-modal__head"><span>Buổi dạy ngày {{ $day['label'] }}</span><button type="button" class="teacher-day-modal__close" data-close-day="teacher-day-{{ $day['date'] }}" aria-label="Đóng">&times;</button></div>@foreach($day['sessions'] as $session)@include('trungtam.giangvien.partials.timetable_session', ['session' => $session, 'large' => true])@endforeach</div></div>@endif @endforeach
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const monthPicker = document.getElementById('teacher-month-picker');
        const monthValue = document.getElementById('teacher-month-value');
        const visibleInput = document.getElementById('teacher-month-picker_visible');

        if (!monthPicker || !monthValue || !visibleInput) {
            return;
        }

        const syncMonth = function () {
            if (!monthPicker.value) {
                monthValue.value = '';
                visibleInput.value = '';
                return;
            }

            const parts = monthPicker.value.split('-');

            if (parts.length !== 3) {
                return;
            }

            monthValue.value = parts.slice(0, 2).join('-');
            visibleInput.value = 'Tháng ' + parts[1] + '/' + parts[0];
        };

        const setupMonthPicker = function () {
            const datepicker = monthPicker._centerFormDate;

            if (!datepicker) {
                window.setTimeout(setupMonthPicker, 0);
                return;
            }

            datepicker.update({
                view: 'months',
                minView: 'months',
            });
            visibleInput.readOnly = true;
            syncMonth();
        };

        monthPicker.addEventListener('change', syncMonth);
        document.getElementById('teacher-month-filter').addEventListener('submit', function () {
            monthPicker.removeAttribute('name');
        });
        setupMonthPicker();
    });

    document.querySelectorAll('[data-day-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            const modal = document.getElementById(button.dataset.dayTarget);

            if (modal) {
                modal.hidden = false;
            }
        });
    });
    document.querySelectorAll('[data-close-day]').forEach(function (button) {
        button.addEventListener('click', function () {
            const modal = document.getElementById(button.dataset.closeDay);

            if (modal) {
                modal.hidden = true;
            }
        });
    });
    document.querySelectorAll('.teacher-day-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.hidden = true;
            }
        });
    });
</script>
@endsection
