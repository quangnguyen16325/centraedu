<div class="center-evaluation-tabs-nav" role="tablist" aria-label="Phân loại quản lý đánh giá">
    <a href="{{ route('ad.center.danhgia.index') }}"
       class="center-evaluation-tab-btn {{ ($activeTab ?? 'overview') === 'overview' ? 'active' : '' }}"
       role="tab"
       aria-selected="{{ ($activeTab ?? 'overview') === 'overview' ? 'true' : 'false' }}">
        <i class="fa fa-list" aria-hidden="true"></i>
        <span>Tất cả đánh giá (Kiểm duyệt)</span>
    </a>
    <a href="{{ route('ad.center.danhgia.classes') }}"
       class="center-evaluation-tab-btn {{ ($activeTab ?? '') === 'classes' ? 'active' : '' }}"
       role="tab"
       aria-selected="{{ ($activeTab ?? '') === 'classes' ? 'true' : 'false' }}">
        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
        <span>Đánh giá theo lớp học</span>
    </a>
</div>
