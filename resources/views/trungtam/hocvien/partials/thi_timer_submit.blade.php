<div class="et-sidebar-timer">
    <div class="et-sidebar-timer-label">Thời gian còn lại</div>
    <div class="et-sidebar-timer-value" data-countdown-display>
        {{ $previewMode && !$teacherTrial ? 'PREVIEW' : sprintf('%02d:%02d', floor(($hasSectionScreens ? $currentSectionRemainingSeconds : ($exam->duration_minutes * 60)) / 60), ($hasSectionScreens ? $currentSectionRemainingSeconds : ($exam->duration_minutes * 60)) % 60) }}
    </div>
</div>
<button type="{{ $hasSectionScreens && ($currentSectionCode !== $lastSectionCode) ? 'button' : 'submit' }}" class="btn-submit et-sidebar-submit" id="sidebarSubmitBtn" @if($hasSectionScreens && ($currentSectionCode !== $lastSectionCode)) data-submit-intent="section" @endif {{ $previewMode && !$teacherTrial ? 'disabled' : '' }}>
    <i class="fa fa-paper-plane"></i> {{ $previewMode && !$teacherTrial ? $previewAudience . ' chỉ được xem' : $initialSubmitLabel }}
</button>
