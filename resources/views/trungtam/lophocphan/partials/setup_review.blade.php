<div class="ctr-form-card" data-class-setup-step-panel="{{ $setupStepKeys[4] }}">
    <h4><span class="ctr-form-card-icon"><i class="fa fa-check-circle" aria-hidden="true"></i></span> Kết quả xếp lớp</h4>
    <p class="class-setup-review-intro">Kiểm tra lại thông tin trước khi xác nhận.</p>
    <input type="hidden" name="allow_schedule_conflicts" value="0" data-schedule-conflict-override>

    @if($errors->has('schedule_conflict'))
        <div class="class-setup-conflict-warning" data-schedule-conflict-warning role="alert" tabindex="-1">
            <span class="class-setup-conflict-warning-icon">
                <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            </span>
            <div class="class-setup-conflict-warning-content">
                <strong>Cần kiểm tra lịch học</strong>
                <p>{{ $errors->first('schedule_conflict') }}</p>
                <small>Chỉ tiếp tục nếu đã xác nhận học bù hoặc lịch đặc biệt. Lịch hiện có được giữ nguyên.</small>
            </div>
            <x-center.form-button variant="secondary" class="class-setup-conflict-confirm" data-schedule-conflict-confirm>
                Xác nhận lưu <i class="fa fa-angle-right" aria-hidden="true"></i>
            </x-center.form-button>
        </div>
    @endif

    <div class="class-setup-review" data-class-setup-review></div>
</div>

<x-center.confirm-modal
    id="classScheduleConflictConfirmModal"
    title="Xác nhận lưu lịch bị trùng"
    message="Lịch hiện có sẽ không bị thay đổi. Bạn có chắc chắn muốn lưu thêm lịch này cho trường hợp học bù hoặc sắp xếp đặc biệt?"
    confirm-text="Vẫn lưu lịch"
    cancel-text="Kiểm tra lại"
    type="warning"
/>
