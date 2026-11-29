@if(!empty($activeFilters))
    <div class="qb-active-filters">
        @foreach($activeFilters as $af)
            <span class="qb-active-pill"><i class="fa {{ $af['icon'] }}"></i> {{ $af['text'] }}</span>
        @endforeach
    </div>
@endif
