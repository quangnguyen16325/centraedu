<div class="class-setup-header-actions">
    <button type="button" class="ctr-form-header-btn ctr-form-header-btn-ghost" data-class-setup-back hidden>
        <i class="fa fa-arrow-left"></i> <span>Bước trước</span>
    </button>
    <button type="button" class="ctr-form-header-btn ctr-form-header-btn-solid" data-class-setup-next>
        <span>Tiếp tục</span> <i class="fa fa-arrow-right"></i>
    </button>
    <button
        type="submit"
        id="{{ $submitButtonId }}"
        class="ctr-form-header-btn ctr-form-header-btn-solid"
        data-class-setup-submit
        hidden
    >
        <i class="{{ $submitIcon }}"></i> <span>{{ $submitLabel }}</span>
    </button>
</div>
