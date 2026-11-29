<style>
    .cpd-ov-card { padding: 22px 24px; }
    .cpd-ov-heading { margin: 0 0 14px; font-size: 15px; font-weight: 800; color: #0f172a; letter-spacing: .4px; display: flex; align-items: center; gap: 8px; }
    .cpd-ov-desc { color: #475569; font-size: 14px; line-height: 1.75; }
    .cpd-ov-empty { color: #94a3b8; font-size: 13px; }
    .cpd-ov-meta { margin-top: 16px; display: flex; flex-direction: column; gap: 8px; }
    .cpd-ov-meta-row { display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #334155; line-height: 1.55; }
    .cpd-ov-meta-row i { width: 16px; margin-top: 2px; color: var(--primary-color, #1E3A8A); text-align: center; }
    .cpd-ov-tags { display: flex; flex-wrap: wrap; gap: 6px; }
    .cpd-ov-tag { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; background: #fef2f2; color: var(--primary-color, #1E3A8A); font-size: 12px; font-weight: 700; }
    .cpd-ov-list { margin: 0; padding-left: 20px; color: #334155; font-size: 14px; line-height: 1.8; }
    .cpd-ov-list li { margin-bottom: 4px; }
</style>

<div class="cpd-card cpd-ov-card">
    <h4 class="cpd-ov-heading">{{ $overviewIntroTitle }}</h4>
    <div class="cpd-ov-desc">
        @if($overviewHasDescription)
            {!! $overviewDescriptionHtml !!}
        @else
            <span class="cpd-ov-empty">{{ $overviewEmptyDescription }}</span>
        @endif
    </div>
    <div class="cpd-ov-meta">
        <div class="cpd-ov-meta-row">
            <i class="{{ $overviewSessionIcon }}"></i>
            <span>{{ $overviewSessionText }}</span>
        </div>
        <div class="cpd-ov-meta-row">
            <i class="{{ $overviewFocusIcon }}"></i>
            <span>
                {{ $overviewFocusLabel }}
                @if($overviewHasFocusTags)
                    <span class="cpd-ov-tags">
                        @foreach($overviewFocusTags as $tag)
                            <span class="cpd-ov-tag">{{ $tag }}</span>
                        @endforeach
                    </span>
                @else
                    <span class="cpd-ov-empty">{{ $overviewEmptyFocus }}</span>
                @endif
            </span>
        </div>
        <div class="cpd-ov-meta-row">
            <i class="{{ $overviewClassFormatIcon }}"></i>
            <span>{{ $overviewClassFormat }}</span>
        </div>
    </div>
</div>

<div class="cpd-card cpd-ov-card">
    <h4 class="cpd-ov-heading">{{ $overviewGoalsTitle }}</h4>
    @if($overviewHasGoals)
        <ul class="cpd-ov-list">
            @foreach($overviewGoalItems as $goal)
                <li>{{ $goal }}</li>
            @endforeach
        </ul>
    @else
        <div class="cpd-ov-empty">{{ $overviewEmptyGoals }}</div>
    @endif
</div>

<div class="cpd-card cpd-ov-card">
    <h4 class="cpd-ov-heading">{{ $overviewStrengthsTitle }}</h4>
    @if($overviewHasStrengths)
        <ul class="cpd-ov-list">
            @foreach($overviewStrengthItems as $strength)
                <li>{{ $strength }}</li>
            @endforeach
        </ul>
    @else
        <div class="cpd-ov-empty">{{ $overviewEmptyStrengths }}</div>
    @endif
</div>
