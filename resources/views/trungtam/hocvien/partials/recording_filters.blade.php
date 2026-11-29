<x-center.filter-bar id="recording-filter" :action="$filterAction" :title="isset($classOptions) ? 'Bộ lọc' : 'Tìm theo ngày học'" :default-collapsed="true" search-name="" :reset-url="$filterAction" :class="isset($classOptions) ? 'recording-student-filter' : 'recording-class-filter'">
    <x-slot:fields>
        @if(isset($classOptions))
            <x-center.form-select class="recording-filter-class" id="recording-class" name="class" :options="$classOptions" :selected="$filters['class']" placeholder="Tất cả lớp" label="Lớp học" />
            <x-center.form-select class="recording-filter-platform" id="recording-platform" name="platform" :options="$platformOptions" :selected="$filters['platform']" placeholder="Tất cả nền tảng" label="Nền tảng" />
        @endif
        <div class="recording-filter-date">
            <label class="recording-field-label" for="recording-date-from_visible">Từ ngày học</label>
            <x-center.form-date id="recording-date-from" name="date_from" :value="$filters['date_from']" label="Từ ngày học" />
        </div>
        <div class="recording-filter-date">
            <label class="recording-field-label" for="recording-date-to_visible">Đến ngày học</label>
            <x-center.form-date id="recording-date-to" name="date_to" :value="$filters['date_to']" label="Đến ngày học" />
        </div>
        @if(isset($classOptions))
            <div class="recording-keyword">
                <label class="recording-field-label" for="recording-keyword">Từ khóa</label>
                <input id="recording-keyword" type="search" name="keyword" value="{{ $filters['keyword'] }}" maxlength="100" placeholder="{{ $searchPlaceholder }}">
            </div>
        @endif
        <div id="recording-date-error" class="recording-date-error" role="alert" hidden>
            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            <span></span>
        </div>
    </x-slot:fields>
</x-center.filter-bar>
<div id="recording-error" class="recording-error" role="alert" hidden></div>
