<div class="et-section-summary" style="width: 100%; margin-top: 8px;">
    <div class="et-section-picker" id="sectionPicker">
        @foreach($sectionRuntime as $sectionIndex => $sectionMeta)
            @php
                $pickerState = collect($sectionState['sections'] ?? [])->firstWhere('section_code', $sectionMeta['section_code']) ?? [];
                $pickerStatus = (string) ($pickerState['status'] ?? ($sectionIndex === 0 ? 'active' : 'pending'));
                $pickerLabel = 'active' === $pickerStatus
                    ? 'Đang làm'
                    : ('locked' === $pickerStatus ? 'Đã làm' : 'Chưa làm');
                $sectionTitle = $sectionMeta['section_name'];
                $pickerTitle = $isJftSingleQuestion ? match ($sectionMeta['section_code']) {
                    'jft_moji_goi' => 'Chữ và từ vựng',
                    'jft_kaiwa' => 'Hội thoại và diễn đạt',
                    'jft_choukai' => 'Nghe hiểu',
                    'jft_dokkai' => 'Đọc hiểu',
                    default => $sectionTitle,
                } : $sectionTitle;
            @endphp
            <div
                class="et-section-card {{ 'active' === $pickerStatus ? 'is-active' : ('locked' === $pickerStatus ? 'is-locked' : 'is-pending') }}"
                data-section-picker-card
                data-section-code="{{ $sectionMeta['section_code'] }}"
                data-section-index="{{ $sectionIndex }}">
                <span class="et-section-card-title" @if($isJftSingleQuestion) title="{{ $sectionTitle }}" @endif>{{ $pickerTitle }}</span>
                <span class="et-section-card-badge">{{ $pickerLabel }}</span>
            </div>
        @endforeach
    </div>
</div>
