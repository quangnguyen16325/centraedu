@php
    $playerId = $playerId ?? ('exam-audio-' . uniqid());
    $lockSeek = (bool) ($audioSeekLockEnabled ?? false);
    $maxPlays = max(0, (int) ($audioMaxPlays ?? 0));
    $sharedKey = $sharedKey ?? sha1((string) ($audioSrc ?? ''));
    $playsLabel = $maxPlays > 0 ? $maxPlays . ' lượt phát' : 'Không giới hạn lượt phát';
    $playsHint = $maxPlays > 0
        ? 'Còn tối đa ' . $maxPlays . ' lượt phát cho audio này.'
        : 'Bạn có thể phát lại audio khi cần.';
@endphp
<div
    class="et-exam-audio-player{{ $lockSeek ? ' is-seek-locked' : '' }}"
    data-exam-audio-player
    data-player-id="{{ $playerId }}"
    data-audio-src="{{ $audioSrc }}"
    data-shared-key="{{ $sharedKey }}"
    data-lock-seek="{{ $lockSeek ? 1 : 0 }}"
    data-max-plays="{{ $maxPlays }}"
>
    <audio src="{{ $audioSrc }}" preload="metadata" class="et-exam-audio-element" data-audio-media></audio>

    <div class="et-exam-audio-toprow">
        <button type="button" class="et-audio-playbtn" data-audio-play-btn>
            <i class="fa fa-play"></i>
            <span data-audio-play-label>Phát audio</span>
        </button>

        <div class="et-audio-policy">
            <span class="et-audio-pill{{ $lockSeek ? ' is-locked' : '' }}">
                <i class="fa {{ $lockSeek ? 'fa-lock' : 'fa-unlock-alt' }}"></i>
                {{ $lockSeek ? 'Khóa tua' : 'Cho phép tua' }}
            </span>
            <span class="et-audio-pill">
                <i class="fa fa-repeat"></i>
                {{ $playsLabel }}
            </span>
        </div>
    </div>

    <div class="et-audio-progress-wrap">
        <button
            type="button"
            class="et-audio-progress{{ $lockSeek ? ' is-locked' : '' }}"
            data-audio-progress-track
            aria-label="{{ $lockSeek ? 'Thanh tua đã bị khóa' : 'Thanh tiến trình audio' }}"
        >
            <span class="et-audio-progress-fill" data-audio-progress-fill></span>
        </button>
        <div class="et-audio-times">
            <span data-audio-elapsed>00:00</span>
            <span data-audio-duration>00:00</span>
        </div>
    </div>

    <div class="et-audio-foot">
        <div class="et-audio-status" data-audio-status>Chưa phát audio.</div>
        <div class="et-audio-plays-left" data-audio-plays-left>{{ $playsHint }}</div>
    </div>
</div>
