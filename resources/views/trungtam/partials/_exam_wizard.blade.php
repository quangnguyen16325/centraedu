<style>
.ex-wizard-wrapper {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.ex-wizard-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.ex-wizard-item {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none !important;
    color: #64748b;
    font-size: 13px;
    font-weight: 700;
    transition: all 0.2s ease;
    background: transparent;
    border: none;
    padding: 0;
}
.ex-wizard-item.clickable {
    cursor: pointer;
}
.ex-wizard-item.clickable:hover .ex-wizard-num {
    transform: scale(1.05);
}
.ex-wizard-item.clickable:hover .ex-wizard-lbl {
    color: #1e293b;
}
.ex-wizard-num {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 800;
    background: #f1f5f9;
    color: #64748b;
    border: 2px solid #cbd5e1;
    transition: all 0.25s ease;
    flex-shrink: 0;
}
.ex-wizard-item.active {
    color: #2563eb;
}
.ex-wizard-item.active .ex-wizard-num {
    background: #2563eb;
    color: #ffffff;
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
}
.ex-wizard-item.done {
    color: #10b981;
}
.ex-wizard-item.done .ex-wizard-num {
    background: #10b981;
    color: #ffffff;
    border-color: #10b981;
}
.ex-wizard-info {
    display: flex;
    flex-direction: column;
}
.ex-wizard-step-tag {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    line-height: 1;
}
.ex-wizard-item.active .ex-wizard-step-tag {
    color: #2563eb;
}
.ex-wizard-item.done .ex-wizard-step-tag {
    color: #10b981;
}
.ex-wizard-lbl {
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    margin-top: 3px;
    line-height: 1.2;
}
.ex-wizard-item.active .ex-wizard-lbl {
    color: #0f172a;
}
.ex-wizard-connector {
    flex: 1;
    height: 4px;
    background: #e2e8f0;
    border-radius: 999px;
    margin: 0 16px;
    transition: all 0.3s ease;
}
.ex-wizard-connector.done {
    background: linear-gradient(90deg, #10b981, #34d399);
}
@media (max-width: 768px) {
    .ex-wizard-nav {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .ex-wizard-connector {
        display: none;
    }
}
</style>

@php
    $examId = isset($exam) && !empty($exam->id) ? (int)$exam->id : null;
    $currentStep = isset($step) ? (int)$step : 1;
    $step1Url = $examId ? "/admincp/center/thi/{$examId}/sua" : null;
    $step2Url = $examId ? "/admincp/center/thi/{$examId}" : null;
    $step3Url = $examId ? "/admincp/center/thi/{$examId}/finish" : null;
@endphp

<div class="ex-wizard-wrapper" id="threeStepWizard">
    <div class="ex-wizard-nav">
        @if($step1Url)
            <a href="{{ $step1Url }}" onclick="return confirmWizardNavigation(event)" class="ex-wizard-item clickable {{ $currentStep === 1 ? 'active' : 'done' }}" id="tsw1">
        @else
            <div class="ex-wizard-item {{ $currentStep === 1 ? 'active' : '' }}" id="tsw1">
        @endif
            <div class="ex-wizard-num" id="tswn1">
                @if($currentStep > 1) <i class="fa fa-check"></i> @else 1 @endif
            </div>
            <div class="ex-wizard-info">
                <span class="ex-wizard-step-tag">Bước 1</span>
                <span class="ex-wizard-lbl">Thông tin tổng quan đề thi</span>
            </div>
        @if($step1Url)
            </a>
        @else
            </div>
        @endif

        <div class="ex-wizard-connector {{ $currentStep > 1 ? 'done' : '' }}" id="tswl1"></div>

        @if($step2Url)
            <a href="{{ $step2Url }}" onclick="return confirmWizardNavigation(event)" class="ex-wizard-item clickable {{ $currentStep === 2 ? 'active' : ($currentStep > 2 ? 'done' : '') }}" id="tsw2">
        @else
            <div class="ex-wizard-item {{ $currentStep === 2 ? 'active' : '' }}" id="tsw2">
        @endif
            <div class="ex-wizard-num" id="tswn2">
                @if($currentStep > 2) <i class="fa fa-check"></i> @else 2 @endif
            </div>
            <div class="ex-wizard-info">
                <span class="ex-wizard-step-tag">Bước 2</span>
                <span class="ex-wizard-lbl">Thêm/quản lý danh sách câu hỏi &amp; cấu hình phần thi</span>
            </div>
        @if($step2Url)
            </a>
        @else
            </div>
        @endif

        <div class="ex-wizard-connector {{ $currentStep > 2 ? 'done' : '' }}" id="tswl2"></div>

        @if($step3Url)
            <a href="{{ $step3Url }}" onclick="return confirmWizardNavigation(event)" class="ex-wizard-item clickable {{ $currentStep === 3 ? 'active' : '' }}" id="tsw3">
        @else
            <div class="ex-wizard-item {{ $currentStep === 3 ? 'active' : '' }}" id="tsw3">
        @endif
            <div class="ex-wizard-num" id="tswn3">3</div>
            <div class="ex-wizard-info">
                <span class="ex-wizard-step-tag">Bước 3</span>
                <span class="ex-wizard-lbl">Hoàn thành &amp; Xem trước</span>
            </div>
        @if($step3Url)
            </a>
        @else
            </div>
        @endif
    </div>
</div>

<script>
function confirmWizardNavigation(e) {
    if (window.__examWizardBeforeUnload && window.__examWizardDirty) {
        if (!confirm('Bạn đang có thay đổi chưa lưu. Bạn có chắc chắn muốn chuyển trang?')) {
            e.preventDefault();
            return false;
        }
        window.__examWizardDirty = false;
    }
    return true;
}

function setWizardStep(n){
    for(let i = 1; i <= 3; i++){
        let el = document.getElementById('tsw' + i);
        let numEl = document.getElementById('tswn' + i);

        if(!el) continue;

        el.className = 'ex-wizard-item' + (el.classList.contains('clickable') ? ' clickable' : '') + (i < n ? ' done' : (i === n ? ' active' : ''));

        if(numEl) {
            if(i < n) {
                numEl.innerHTML = '<i class="fa fa-check"></i>';
            } else {
                numEl.innerText = i;
            }
        }
    }

    let l1 = document.getElementById('tswl1');
    let l2 = document.getElementById('tswl2');

    if (l1) l1.className = 'ex-wizard-connector' + (n > 1 ? ' done' : '');

    if (l2) l2.className = 'ex-wizard-connector' + (n > 2 ? ' done' : '');
}


window.setThreeStepWizard = setWizardStep;

window.addEventListener('beforeunload', function(e){
    if(window.__examWizardBeforeUnload && window.__examWizardDirty){
        e.preventDefault();
        e.returnValue = 'Bạn có thay đổi chưa lưu.';

        return e.returnValue;
    }
});
</script>
