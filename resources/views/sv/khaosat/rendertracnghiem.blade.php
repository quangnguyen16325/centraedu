<style>
    .question-card {
        background: #fff;
        border: 1px solid #edf2f7;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .question-card:hover {
        border-color: #1abc9c;
        box-shadow: 0 4px 12px rgba(26, 188, 156, 0.1);
    }
    .question-text {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    .question-text i {
        color: #1abc9c;
        margin-right: 8px;
    }
    .question-option-group {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        background: #f8fafc;
        padding: 15px;
        border-radius: 8px;
    }
    .option-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        flex: 1;
        cursor: pointer;
        transition: all 0.2s;
    }
    .option-item:hover {
        transform: scale(1.05);
    }
    .option-item img {
        width: 32px;
        height: 32px;
        margin-bottom: 8px;
        transition: filter 0.3s;
    }
    .option-item input[type="radio"] {
        margin-top: 5px;
        cursor: pointer;
    }
    .option-label {
        font-size: 11px;
        color: #718096;
        margin-top: 5px;
        max-width: 80px;
        line-height: 1.2;
    }
    .textarea-custom {
        border: 2px solid #edf2f7;
        border-radius: 8px;
        padding: 15px;
        font-size: 14px;
        width: 100%;
        transition: border-color 0.3s;
        resize: vertical;
        min-height: 100px;
    }
    .textarea-custom:focus {
        border-color: #1abc9c;
        outline: none;
    }
    .section-divider {
        background: #e7f3fe;
        color: #31708f;
        padding: 15px 20px;
        border-radius: 8px;
        margin: 40px 0 20px 0;
        font-weight: bold;
        text-transform: uppercase;
        border-left: 5px solid #31708f;
    }
    
    /* iCheck override for better look */
    .icheck-primary > input:first-child:checked + label::before {
        background-color: #1abc9c !important;
        border-color: #1abc9c !important;
    }

    @media (max-width: 600px) {
        .question-option-group {
            flex-direction: column;
            align-items: flex-start;
        }
        .option-item {
            flex-direction: row;
            width: 100%;
            justify-content: flex-start;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f7;
        }
        .option-item:last-child { border-bottom: none; }
        .option-item img { margin-bottom: 0; margin-right: 15px; width: 24px; height: 24px; }
        .option-label { display: block; max-width: none; text-align: left; margin-top: 0; margin-left: 10px; }
    }
</style>

<?php
switch($item['loai'] ?? 0){
    case 1: // Header style question (Not a real question usually, but content)
    ?>
    <div class="question-card">
        <div class="question-text">
            <i class="fa fa-info-circle"></i> {{ $item['cauhoi'] }}
        </div>
        <div class="question-option-group">
            @php $options = [
                ['val' => 1, 'img' => 'hoantoankhongdongy.png', 'label' => 'Hoàn toàn không đồng ý'],
                ['val' => 2, 'img' => 'khongdongy.png', 'label' => 'Không đồng ý'],
                ['val' => 3, 'img' => 'dongymotphan.png', 'label' => 'Đồng ý một phần'],
                ['val' => 4, 'img' => 'dongy.png', 'label' => 'Đồng ý'],
                ['val' => 5, 'img' => 'hoantoandongy.png', 'label' => 'Hoàn toàn đồng ý']
            ]; @endphp
            @foreach($options as $opt)
                <div class="option-item">
                    <img title="{{ $opt['label'] }}" src="{{ env('CDN_URL') }}/public/img/khaosat/{{ $opt['img'] }}">
                    <div class="option-label">{{ $opt['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <?php
    break;

    case 2: // Textarea / Open-ended
    ?>
    <div class="question-card">
        <div class="question-text">
            <i class="fa fa-comment-dots"></i> {{ $item['cauhoi'] }}
        </div>
        <textarea class="textarea-custom" name="tuluan[]">@if(isset($item['traloi'])) {{ trim($item['traloi']) }} @endif</textarea>
    </div>
    <?php
    break;

    case 3: // Simple text/label
    ?>
    <div class="section-divider">
        <i class="fa fa-chevron-right mr-2"></i> {{ $item['cauhoi'] }}
    </div>
    <?php
    break;

    case 4: // Standard Satisfaction Question (Radios with Emoticons)
    ?>
    <div class="question-card">
        <div class="question-text">
            <i class="fa fa-question-circle"></i> {{ $item['cauhoi'] }}
        </div>
        <div class="question-option-group">
            @php $options = [
                ['val' => 1, 'img' => 'hoantoankhongdongy.png', 'label' => 'Hoàn toàn không đồng ý'],
                ['val' => 2, 'img' => 'khongdongy.png', 'label' => 'Không đồng ý'],
                ['val' => 3, 'img' => 'dongymotphan.png', 'label' => 'Đồng ý một phần'],
                ['val' => 4, 'img' => 'dongy.png', 'label' => 'Đồng ý'],
                ['val' => 5, 'img' => 'hoantoandongy.png', 'label' => 'Hoàn toàn đồng ý']
            ]; @endphp
            @foreach($options as $opt)
                <label class="option-item">
                    <img title="{{ $opt['label'] }}" src="{{ env('CDN_URL') }}/public/img/khaosat/{{ $opt['img'] }}">
                    <input type="radio" class="flat" name="traloi[{!! $item['id'] !!}]" value="{{ $opt['val'] }}" 
                        @if(isset($item['traloi']) && $item['traloi'] == $opt['val']) checked @endif required>
                    <div class="option-label">{{ $opt['label'] }}</div>
                </label>
            @endforeach
        </div>
    </div>
    <?php
    break;

    case 5: // Success Alert/Box
    ?>
    <div class="section-divider" style="background-color: #dff0d8; border-color: #d6e9c6; color: #3c763d;">
        <i class="fa fa-star mr-2"></i> {{ $item['cauhoi'] }}
    </div>
    <?php
    break;

    case 8: // Dynamic Radio Options
    ?>
    <div class="question-card">
        <div class="question-text">
            <i class="fa fa-list-ul"></i> {{ $item['cauhoi'] }}
        </div>
        <div style="padding-left: 20px;">
            @forelse($item['dapan'] as $key => $value)
                <label style="display: block; font-weight: 500; cursor: pointer; margin-bottom: 8px;">
                    <input type="radio" class="flat" name="traloi[{!! $item['id'] !!}]" value="{{ $value->id }}" 
                        @if(isset($item['traloi']) && $item['traloi'] == $value->id) checked @endif>
                    <span style="margin-left: 10px;">{{ $value->dapan }}</span>
                </label>
            @empty
                <p class="text-muted">Không có tùy chọn.</p>
            @endforelse
        </div>
    </div>
    <?php
    break;

    default: break;
}
?>