@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
    <style>
        .lms-config-page { color: #1e293b; }
        .lms-config-add, .lms-config-action { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:38px; padding:0 14px; border:1px solid #cbd5e1; border-radius:10px; background:#fff; color:#334155; font-size:13px; font-weight:700; line-height:1; text-decoration:none; transition:.2s ease; }
        .lms-config-add { border-color:var(--primary-color, #1E3A8A); background:var(--primary-color, #1E3A8A); color:#fff; box-shadow:0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), .18); }
        .lms-config-add:hover { background:var(--primary-dark, #172554); color:#fff; transform:translateY(-1px); }
        .lms-config-list { display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 370px), 1fr)); gap:16px; align-items:stretch; }
        .lms-config-card { display:flex; flex-direction:column; min-width:0; overflow:hidden; background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 5px 18px rgba(15,23,42,.05); transition:border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
        .lms-config-card:hover { border-color:rgba(var(--primary-rgb, 30, 58, 138), .25); box-shadow:0 12px 28px rgba(15,23,42,.09); transform:translateY(-2px); }
        .lms-config-card__body { flex:1; padding:18px; }
        .lms-config-card__top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
        .lms-config-card__type, .lms-config-card__status { display:inline-flex; align-items:center; gap:6px; border-radius:999px; font-size:11px; font-weight:800; line-height:1; white-space:nowrap; }
        .lms-config-card__type { padding:7px 10px; background:rgba(var(--primary-rgb, 30, 58, 138), .08); color:var(--primary-color, #1E3A8A); }
        .lms-config-card__status { padding:6px 9px; }
        .lms-config-card__status--active { border:1px solid #a7f3d0; background:#ecfdf5; color:#047857; }
        .lms-config-card__status--inactive { border:1px solid #e2e8f0; background:#f8fafc; color:#64748b; }
        .lms-config-card h4 { overflow:hidden; margin:14px 0 5px; color:#0f172a; font-size:16px; font-weight:800; line-height:1.4; text-overflow:ellipsis; white-space:nowrap; }
        .lms-config-card__meta { display:flex; align-items:flex-start; gap:8px; margin-top:10px; color:#64748b; font-size:12px; line-height:1.5; overflow-wrap:anywhere; }
        .lms-config-card__meta i { width:14px; margin-top:2px; color:#94a3b8; text-align:center; }
        .lms-config-card__meta--class { color:#475569; font-weight:700; }
        .lms-config-card .lms-config-card__footer { display:grid !important; grid-template-columns:repeat(4, minmax(0, 1fr)) !important; gap:8px !important; padding:14px 18px; border-top:1px solid #f1f5f9; background:#f8fafc; }
        .lms-config-card__footer > * { align-self:stretch; box-sizing:border-box; width:100% !important; min-width:0 !important; min-height:40px; margin:0 !important; }
        .lms-config-hidden-form { display:none !important; }
        .lms-config-action { box-sizing:border-box; width:100%; height:38px; min-height:38px; overflow:hidden; padding:0 8px; gap:6px; font-size:12px; font-weight:700; border-radius:9px; border:1px solid transparent; text-overflow:ellipsis; white-space:nowrap; cursor:pointer; transition:all .2s ease; display:inline-flex; align-items:center; justify-content:center; }
        .lms-config-action i { flex:0 0 14px; width:14px; margin:0; text-align:center; font-size:13px; }
        .lms-config-action:hover { transform:translateY(-1px); }
        .lms-config-action--edit { background:#fff7ed; border-color:#fed7aa; color:#ea580c; }
        .lms-config-action--edit:hover { background:#ffedd5; border-color:#fb923c; color:#c2410c; }
        .lms-config-action--toggle-off { background:#f8fafc; border-color:#cbd5e1; color:#475569; }
        .lms-config-action--toggle-off:hover { background:#f1f5f9; border-color:#94a3b8; color:#1e293b; }
        .lms-config-action--toggle-on { background:#ecfdf5; border-color:#a7f3d0; color:#10b981; }
        .lms-config-action--toggle-on:hover { background:#d1fae5; border-color:#34d399; color:#047857; }
        .lms-config-action--test { background:#f0f9ff; border-color:#bae6fd; color:#0284c7; }
        .lms-config-action--test:hover { background:#e0f2fe; border-color:#7dd3fc; color:#0369a1; }
        .lms-config-action--test:disabled { background:#f8fafc; border-color:#e2e8f0; color:#94a3b8; cursor:not-allowed; opacity:.7; }
        .lms-config-action--test:disabled:hover { background:#f8fafc; border-color:#e2e8f0; color:#94a3b8; transform:none; }
        .lms-config-action--delete { background:#fef2f2; border-color:#fecaca; color:#ef4444; }
        .lms-config-action--delete:hover { background:#fee2e2; border-color:#fca5a5; color:#b91c1c; }
        .lms-config-empty { padding:54px 20px; border:1px dashed #cbd5e1; border-radius:16px; background:#fff; color:#64748b; text-align:center; }
        .lms-config-empty > i { display:inline-flex; align-items:center; justify-content:center; width:48px; height:48px; margin-bottom:12px; border-radius:14px; background:#f1f5f9; color:#94a3b8; font-size:20px; }
        .lms-config-empty h4 { margin:0; color:#334155; font-size:16px; font-weight:800; }
        .lms-config-empty p { margin:7px 0 16px; font-size:13px; }
        .lms-config-results { position:relative; min-height:120px; transition:opacity .2s ease; }
        .lms-config-result-summary { display:flex; align-items:center; gap:7px; margin:0 0 12px; color:#64748b; font-size:13px; font-weight:500; }
        .lms-config-result-summary strong { color:#0f172a; font-weight:800; }
        .lms-config-result-summary i { color:var(--primary-color, #1E3A8A); }
        .lms-config-results.is-loading { opacity:.55; pointer-events:none; }
        .lms-config-results.is-loading::after { position:absolute; top:28px; left:50%; width:28px; height:28px; margin-left:-14px; border:3px solid #e2e8f0; border-top-color:var(--primary-color, #1E3A8A); border-radius:50%; content:''; animation:lms-config-spin .7s linear infinite; }
        @keyframes lms-config-spin { to { transform:rotate(360deg); } }
        .lms-modal-backdrop { position:fixed; z-index:100040; inset:0; display:none; align-items:center; justify-content:center; padding:16px; background:rgba(15,23,42,.52); backdrop-filter:blur(4px); }
        .lms-modal-backdrop.is-visible { display:flex; }
        .lms-modal-card { display:flex; flex-direction:column; width:min(100%, 680px); max-height:calc(100dvh - 32px); overflow:hidden; border:1px solid #e2e8f0; border-radius:18px; background:#fff; box-shadow:0 24px 48px rgba(15,23,42,.22); }
        #lmsConfigForm { display:flex; flex:1; flex-direction:column; min-height:0; overflow:hidden; }
        .lms-modal-header, .lms-modal-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:16px 20px; }
        .lms-modal-header { flex-shrink:0; border-bottom:1px solid #e2e8f0; }
        .lms-modal-title { display:flex; align-items:center; gap:10px; margin:0; color:#0f172a; font-size:17px; font-weight:800; }
        .lms-modal-title i { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:10px; background:rgba(var(--primary-rgb, 30, 58, 138), .08); color:var(--primary-color, #1E3A8A); }
        .lms-modal-close { width:32px; height:32px; border:1px solid #e2e8f0; border-radius:9px; background:#fff; color:#64748b; font-size:22px; line-height:1; }
        .lms-modal-body { display:grid; flex:1; grid-template-columns:repeat(2, minmax(0, 1fr)); align-content:start; min-height:0; column-gap:16px; row-gap:12px; overflow-x:hidden; overflow-y:auto; overscroll-behavior:contain; padding:18px 20px; }
        .lms-field { min-width:0; }
        .lms-field-wide { grid-column:1 / -1; }
        .lms-field > label:not(.lms-checkbox) { display:block; margin-bottom:6px; color:#475569; font-size:12px; font-weight:700; }
        .lms-required, .lms-field-error { color:#dc2626; }
        .lms-control { box-sizing:border-box; width:100%; min-height:40px; padding:9px 12px; border:1px solid #cbd5e1; border-radius:10px; color:#0f172a; font-family:Inter, system-ui, -apple-system, sans-serif; font-size:13px; font-weight:500; }
        .lms-control::placeholder { color:#64748b; font-family:inherit; font-size:13px; font-weight:500; opacity:1; }
        .lms-secret-control { position:relative; }
        .lms-secret-control .lms-control { padding-right:42px; }
        .lms-secret-toggle { position:absolute; top:50%; right:8px; display:inline-flex; align-items:center; justify-content:center; width:30px; height:30px; padding:0; border:0; border-radius:8px; background:transparent; color:#94a3b8; transform:translateY(-50%); cursor:pointer; }
        .lms-secret-toggle:hover, .lms-secret-toggle:focus-visible { background:#f1f5f9; color:#475569; outline:none; }
        .lms-modal-card .center-form-select__button { color:#0f172a !important; font-family:Inter, system-ui, -apple-system, sans-serif !important; font-size:13px !important; font-weight:500 !important; }
        .lms-modal-card .center-form-select__option { font-family:Inter, system-ui, -apple-system, sans-serif !important; font-size:13px !important; font-weight:500 !important; }
        textarea.lms-control { min-height:88px; resize:vertical; }
        .lms-control:focus { border-color:#64748b; outline:none; box-shadow:0 0 0 3px rgba(100,116,139,.15); }
        .lms-field.is-invalid .lms-control, .lms-field.is-invalid .center-form-select__button { border-color:#ef4444 !important; }
        .lms-field-error { display:none; margin-top:4px; font-size:11px; line-height:1.4; }
        .lms-field.is-invalid .lms-field-error, .lms-field-error:not(:empty) { display:block; }
        .lms-credential-hint { margin:-6px 0 0; color:#64748b; font-size:12px; }
        .lms-checkbox { display:inline-flex; align-items:center; gap:8px; margin-top:2px; color:#334155; font-size:13px; font-weight:700; }
        .lms-checkbox input { width:16px; height:16px; accent-color:var(--primary-color, #1E3A8A); }
        .lms-modal-actions { flex-shrink:0; justify-content:flex-end; border-top:1px solid #e2e8f0; background:#f8fafc; }
        .lms-form-cancel, .lms-form-submit { min-height:38px; padding:0 16px; border-radius:10px; font-size:13px; font-weight:700; }
        .lms-form-cancel { border:1px solid #cbd5e1; background:#fff; color:#475569; }
        .lms-form-submit { display:inline-flex; align-items:center; gap:7px; border:1px solid var(--primary-color, #1E3A8A); background:var(--primary-color, #1E3A8A); color:#fff; }
        @media (max-width:767.98px) {
            .lms-config-list { grid-template-columns:1fr; }
            .lms-modal-backdrop { padding:12px; }
            .lms-modal-card { max-height:calc(100dvh - 24px); border-radius:16px; }
            .lms-modal-body { grid-template-columns:1fr; padding:14px 16px; }
            .lms-field-wide { grid-column:auto; }
            .lms-modal-header, .lms-modal-actions { padding:14px 16px; }
        }
        @media (max-width:479.98px) {
            .lms-config-card .lms-config-card__footer { grid-template-columns:repeat(4, minmax(0, 1fr)) !important; gap:6px !important; padding:10px 12px; }
            .lms-config-action { height:34px; min-height:34px; padding:0; }
            .lms-config-action span { display:none; }
        }
        @media (max-width:374.98px) {
            .lms-config-card__top { align-items:flex-start; flex-direction:column; gap:8px; }
            .lms-modal-backdrop { padding:8px; }
            .lms-modal-card { max-height:calc(100dvh - 16px); border-radius:14px; }
            .lms-modal-header, .lms-modal-actions { padding:12px; }
            .lms-modal-title { min-width:0; font-size:15px; }
            .lms-modal-title span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
            .lms-modal-close { flex-shrink:0; }
            .lms-modal-body { padding:12px; }
            .lms-form-cancel, .lms-form-submit { flex:1; padding:0 10px; font-size:12px; }
        }
        @media (max-height:599.98px) {
            .lms-modal-backdrop { padding:8px; }
            .lms-modal-card { max-height:calc(100dvh - 16px); }
            .lms-modal-header, .lms-modal-actions { padding-top:10px; padding-bottom:10px; }
            .lms-modal-body { padding-top:12px; padding-bottom:12px; }
        }
    </style>

    <div class="lms-config-page">
        <x-center.page-header title="Cấu hình hệ thống học" description="Thiết lập kết nối LMS và lớp học liên kết của trung tâm." icon="fa-plug">
            <x-slot:actions>
                <button type="button" class="center-page-header-btn" data-lms-add>
                    <i class="fa fa-plus-circle" aria-hidden="true"></i><span>Thêm kết nối</span>
                </button>
            </x-slot:actions>
        </x-center.page-header>

        <x-center.filter-bar id="lmsConfigFilter" :action="route('ad.center.lmsconfig.index')" title="Bộ lọc" search-name="keyword" search-label="Tìm kiếm" :search-value="$filters['keyword']" search-placeholder="Tìm theo tên hệ thống, API URL..." :reset-url="route('ad.center.lmsconfig.index')">
            <x-slot:fields>
                <div>
                    <label class="center-filter-label" for="lms_filter_type">Loại hệ thống</label>
                    <x-center.form-select id="lms_filter_type" name="loai" :options="$typeOptions" :selected="(string) ($filters['loai'] ?? '')" placeholder="Tất cả loại hệ thống" />
                </div>
                <div>
                    <label class="center-filter-label" for="lms_filter_status">Trạng thái</label>
                    <x-center.form-select id="lms_filter_status" name="trang_thai" :options="[['value' => '1', 'label' => 'Đang hoạt động'], ['value' => '0', 'label' => 'Ngưng hoạt động']]" :selected="isset($filters['trang_thai']) ? (string) $filters['trang_thai'] : ''" placeholder="Tất cả trạng thái" />
                </div>
            </x-slot:fields>
        </x-center.filter-bar>

        <div class="lms-config-results" data-lms-results aria-live="polite">
            <div class="lms-config-result-summary">
                <i class="fa fa-plug" aria-hidden="true"></i>
                <span><strong>{{ $configs->total() }}</strong> kết nối LMS</span>
            </div>
            @if($configs->isEmpty())
                <div class="lms-config-empty">
                    <i class="fa fa-plug" aria-hidden="true"></i>
                    <h4>Chưa có kết nối LMS phù hợp</h4>
                    <p>Thêm kết nối mới hoặc thay đổi bộ lọc để xem cấu hình hiện có.</p>
                    <button type="button" class="lms-config-add" data-lms-add><i class="fa fa-plus" aria-hidden="true"></i> Thêm kết nối</button>
                </div>
            @else
                <div class="lms-config-list">
                    @foreach($configs as $config)
                    <article class="lms-config-card">
                        <div class="lms-config-card__body">
                            <div class="lms-config-card__top">
                                <span class="lms-config-card__type">{{ $config->display_type }}</span>
                                <span class="lms-config-card__status {{ $config->is_active ? 'lms-config-card__status--active' : 'lms-config-card__status--inactive' }}">
                                    <i class="fa {{ $config->is_active ? 'fa-check-circle' : 'fa-pause-circle' }}" aria-hidden="true"></i>{{ $config->is_active ? 'Đang hoạt động' : 'Ngưng hoạt động' }}
                                </span>
                            </div>
                            <h4 title="{{ $config->ten_he_thong }}">{{ $config->ten_he_thong }}</h4>
                            @if($config->ten_lop)
                                <div class="lms-config-card__meta lms-config-card__meta--class"><i class="fa fa-users" aria-hidden="true"></i><span>{{ $config->ten_lop }}{{ $config->ma_lop ? ' (' . $config->ma_lop . ')' : '' }}</span></div>
                            @endif
                            @if($config->api_url)
                                <div class="lms-config-card__meta"><i class="fa fa-link" aria-hidden="true"></i><span title="{{ $config->api_url }}">{{ $config->display_url }}</span></div>
                            @endif
                            @if($config->ghi_chu)
                                <div class="lms-config-card__meta"><i class="fa fa-info-circle" aria-hidden="true"></i><span title="{{ $config->ghi_chu }}">{{ $config->display_notes }}</span></div>
                            @endif
                        </div>
                        <div class="lms-config-card__footer">
                            <button type="button" class="lms-config-action lms-config-action--edit" data-lms-edit="{{ json_encode($config->edit_data) }}" data-update-url="{{ route('ad.center.lmsconfig.update', ['id' => $config->id]) }}" aria-label="Sửa kết nối" title="Sửa">
                                <i class="fa fa-pencil" aria-hidden="true"></i><span>Sửa</span>
                            </button>
                            <button type="submit" form="lmsToggleForm{{ $config->id }}" class="lms-config-action {{ $config->is_active ? 'lms-config-action--toggle-off' : 'lms-config-action--toggle-on' }}" aria-label="{{ $config->is_active ? 'Tắt kết nối' : 'Bật kết nối' }}" title="{{ $config->is_active ? 'Tắt' : 'Bật' }}"><i class="fa fa-power-off" aria-hidden="true"></i><span>{{ $config->is_active ? 'Tắt' : 'Bật' }}</span></button>
                            <button type="button" class="lms-config-action lms-config-action--test" aria-label="Kiểm tra kết nối (chưa hỗ trợ)" title="Chức năng kiểm tra kết nối chưa được hỗ trợ" disabled><i class="fa fa-bolt" aria-hidden="true"></i><span>Kiểm tra</span></button>
                            <button type="submit" form="lmsDeleteForm{{ $config->id }}" class="lms-config-action lms-config-action--delete" aria-label="Xóa kết nối" title="Xóa"><i class="fa fa-trash" aria-hidden="true"></i><span>Xóa</span></button>
                        </div>
                        <form id="lmsToggleForm{{ $config->id }}" class="lms-config-hidden-form" action="{{ url('/admincp/center/lms-config/' . $config->id . '/toggle') }}" method="POST">
                            @csrf
                        </form>
                        <form id="lmsDeleteForm{{ $config->id }}" class="lms-config-hidden-form" action="{{ url('/admincp/center/lms-config/' . $config->id . '/xoa') }}" method="POST" data-lms-delete>
                            @csrf
                        </form>
                    </article>
                    @endforeach
                </div>
                <x-center.pagination :paginator="$configs" :query="request()->query()" item-label="kết nối LMS" />
            @endif
        </div>
    </div>

    <div id="addLms" class="lms-modal-backdrop" aria-hidden="true" data-reopen="{{ $reopenForm ? 'true' : 'false' }}">
        <div class="lms-modal-card" role="dialog" aria-modal="true" aria-labelledby="lmsModalTitle">
            <div class="lms-modal-header">
                <h4 class="lms-modal-title"><i class="fa fa-plug" aria-hidden="true"></i><span id="lmsModalTitle">{{ $formData['id'] ? 'Chỉnh sửa kết nối LMS' : 'Thêm kết nối LMS' }}</span></h4>
                <button type="button" class="lms-modal-close" data-lms-close aria-label="Đóng">&times;</button>
            </div>
            <form id="lmsConfigForm" action="{{ $formAction }}" method="POST" novalidate data-create-url="{{ url('/admincp/center/lms-config/them') }}" data-default-type="{{ $defaultType }}">
                @csrf
                <input type="hidden" name="_lms_form" value="1">
                <input type="hidden" name="_lms_id" value="{{ $formData['id'] }}">
                <div class="lms-modal-body">
                    <div class="lms-field lms-field-wide" data-field="ten_he_thong">
                        <label for="lms_ten_he_thong">Tên hệ thống LMS <span class="lms-required">*</span></label>
                        <input id="lms_ten_he_thong" name="ten_he_thong" type="text" class="lms-control" value="{{ $formData['ten_he_thong'] }}" maxlength="255" placeholder="Ví dụ: Moodle VKU" required aria-describedby="lms_ten_he_thong_error">
                        <small id="lms_ten_he_thong_error" class="lms-field-error" data-error="ten_he_thong" role="alert">@error('ten_he_thong'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field" data-field="loai">
                        <label for="lms_loai">Loại hệ thống</label>
                        <x-center.form-select id="lms_loai" name="loai" :options="$typeOptions" :selected="$formData['loai']" placeholder="Chọn loại hệ thống" />
                        <small class="lms-field-error" data-error="loai" role="alert">@error('loai'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field" data-field="center_lhp_id">
                        <label for="lms_center_lhp_id">Lớp học liên kết</label>
                        <x-center.form-select id="lms_center_lhp_id" name="center_lhp_id" :options="$classOptions" :selected="$formData['center_lhp_id']" placeholder="Chọn lớp học" />
                        <small class="lms-field-error" data-error="center_lhp_id" role="alert">@error('center_lhp_id'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field lms-field-wide" data-field="api_url">
                        <label for="lms_api_url">API URL / Endpoint</label>
                        <input id="lms_api_url" name="api_url" type="url" class="lms-control" value="{{ $formData['api_url'] }}" maxlength="500" placeholder="https://lms.example.com/api" aria-describedby="lms_api_url_error">
                        <small id="lms_api_url_error" class="lms-field-error" data-error="api_url" role="alert">@error('api_url'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field" data-field="api_key">
                        <label for="lms_api_key">API Key / Token</label>
                        <div class="lms-secret-control">
                            <input id="lms_api_key" name="api_key" type="password" class="lms-control" autocomplete="new-password" maxlength="255" placeholder="Nhập API Key / Token">
                            <button type="button" class="lms-secret-toggle" data-secret-toggle="lms_api_key" aria-label="Hiện API Key / Token" aria-pressed="false"><i class="fa fa-eye" aria-hidden="true"></i></button>
                        </div>
                        <small class="lms-field-error" data-error="api_key" role="alert">@error('api_key'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field" data-field="api_secret">
                        <label for="lms_api_secret">API Secret (tùy chọn)</label>
                        <div class="lms-secret-control">
                            <input id="lms_api_secret" name="api_secret" type="password" class="lms-control" autocomplete="new-password" maxlength="255" placeholder="Nhập API Secret nếu có">
                            <button type="button" class="lms-secret-toggle" data-secret-toggle="lms_api_secret" aria-label="Hiện API Secret" aria-pressed="false"><i class="fa fa-eye" aria-hidden="true"></i></button>
                        </div>
                        <small class="lms-field-error" data-error="api_secret" role="alert">@error('api_secret'){{ $message }}@enderror</small>
                    </div>
                    <p class="lms-credential-hint lms-field-wide" id="lmsCredentialHint" @if(!$formData['id']) hidden @endif>Để trống API Key / Token và API Secret để giữ nguyên thông tin đã lưu.</p>
                    <div class="lms-field lms-field-wide" data-field="ghi_chu">
                        <label for="lms_ghi_chu">Thông tin hệ thống / Ghi chú</label>
                        <textarea id="lms_ghi_chu" name="ghi_chu" class="lms-control" rows="3" maxlength="1000" placeholder="Ghi chú về hệ thống học hoặc lớp học liên kết...">{{ $formData['ghi_chu'] }}</textarea>
                        <small class="lms-field-error" data-error="ghi_chu" role="alert">@error('ghi_chu'){{ $message }}@enderror</small>
                    </div>
                    <div class="lms-field lms-field-wide" data-field="is_active">
                        <input type="hidden" name="is_active" value="0">
                        <label class="lms-checkbox" for="lms_is_active"><input id="lms_is_active" type="checkbox" name="is_active" value="1" @checked('1' === $formData['is_active'])> Kích hoạt kết nối</label>
                        <small class="lms-field-error" data-error="is_active" role="alert">@error('is_active'){{ $message }}@enderror</small>
                    </div>
                </div>
                <div class="lms-modal-actions">
                    <button type="button" class="lms-form-cancel" data-lms-close>Hủy</button>
                    <button type="submit" class="lms-form-submit"><i class="fa fa-save" aria-hidden="true"></i><span id="lmsSubmitLabel">{{ $formData['id'] ? 'Lưu thay đổi' : 'Thêm kết nối' }}</span></button>
                </div>
            </form>
        </div>
    </div>

    @include('center.partials.center_confirm_modal', ['id' => 'lmsDeleteModal', 'type' => 'danger', 'icon' => 'fa-trash', 'title' => 'Xác nhận xóa kết nối LMS', 'message' => 'Cấu hình kết nối này sẽ không thể khôi phục sau khi xóa.', 'cancelId' => 'lmsDeleteCancel', 'confirmId' => 'lmsDeleteConfirm', 'confirmText' => 'Xóa kết nối'])
    <script src="{{ asset('js/center-lms-config.js') }}" defer></script>
@endsection
