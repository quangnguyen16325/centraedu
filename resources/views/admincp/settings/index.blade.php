@extends('admincp.ad_master')

@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Cấu hình hệ thống <small>Thay đổi các thông tin cơ bản</small></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            {{-- TAB NAVIGATION --}}
            <ul class="nav nav-tabs" role="tablist" style="margin-bottom:20px">
                <li role="presentation" class="{{ (!request('tab') || request('tab')=='general') ? 'active' : '' }}">
                    <a href="#tab-general" aria-controls="tab-general" role="tab" data-toggle="tab" style="font-weight:600">
                        <i class="fa fa-cog"></i> Cấu hình chung
                    </a>
                </li>
                <li role="presentation" class="{{ request('tab')=='center' ? 'active' : '' }}">
                    <a href="#tab-center" aria-controls="tab-center" role="tab" data-toggle="tab" style="font-weight:600">
                        <i class="fa fa-building"></i> Center Portal
                        <span style="background:linear-gradient(135deg,#2563eb,#3b82f6);color:#fff;padding:2px 8px;border-radius:10px;font-size:10px;margin-left:4px">NEW</span>
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- ═══ TAB 1: GENERAL SETTINGS ═══ --}}
                <div role="tabpanel" class="tab-pane {{ (!request('tab') || request('tab')=='general') ? 'active' : '' }}" id="tab-general">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                        @csrf
                        @method('PUT')

                        @foreach($groups as $groupName => $groupSettings)
                            @if(!str_starts_with($groupName, 'center_'))
                            <div class="ln_solid"></div>
                            <h3>Nhóm: {{ ucfirst($groupName) }}</h3>
                            
                            @foreach($groupSettings as $setting)
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="setting_{{ $setting->id }}">
                                        {{ $setting->label ?: $setting->key }} <span class="required">*</span>
                                    </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        @if(\Illuminate\Support\Str::contains($setting->key, ['text', 'description', 'colors', 'footer']))
                                            <textarea id="setting_{{ $setting->id }}" name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                                        @elseif(\Illuminate\Support\Str::contains($setting->key, ['avatar', 'favicon', 'logo', 'image', 'icon', 'banner']))
                                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                                @if($setting->value)
                                                    <div>
                                                        <img src="{{ \Illuminate\Support\Str::startsWith($setting->value, ['http://', 'https://']) ? $setting->value : asset($setting->value) }}" alt="Preview" style="max-height: 100px; max-width: 200px; object-fit: contain; border: 1px solid #ddd; padding: 4px; border-radius: 4px;">
                                                    </div>
                                                @endif
                                                <input type="text" id="setting_{{ $setting->id }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control" placeholder="Hoặc nhập URL hình ảnh">
                                                <input type="file" name="settings_files[{{ $setting->key }}]" class="form-control" accept="image/*">
                                            </div>
                                        @else
                                            <input type="text" id="setting_{{ $setting->id }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control col-md-7 col-xs-12">
                                        @endif
                                        <p class="help-block">Key: <code>{{ $setting->key }}</code></p>
                                    </div>
                                </div>
                            @endforeach
                            @endif
                        @endforeach

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <button type="submit" class="btn btn-success">Lưu thay đổi</button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- ═══ TAB 2: CENTER PORTAL SETTINGS ═══ --}}
                <div role="tabpanel" class="tab-pane {{ request('tab')=='center' ? 'active' : '' }}" id="tab-center">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_redirect_tab" value="center">

                        @php
                            $centerGroups = [
                                'center_branding' => ['title' => '🎨 Bảng màu', 'icon' => 'fa-paint-brush', 'desc' => 'Tùy chỉnh màu sắc giao diện portal'],
                                'center_identity' => ['title' => '🏷️ Thương hiệu', 'icon' => 'fa-id-card', 'desc' => 'Logo, tên, slogan trung tâm'],
                                'center_contact' => ['title' => '📞 Liên hệ', 'icon' => 'fa-phone', 'desc' => 'Thông tin liên hệ hiển thị trên portal'],
                                'center_payment' => ['title' => '💳 Thanh toán', 'icon' => 'fa-credit-card', 'desc' => 'Thông tin ngân hàng để học viên thanh toán'],
                                'center_footer' => ['title' => '📄 Footer', 'icon' => 'fa-columns', 'desc' => 'Nội dung chân trang'],
                            ];

                            $colorKeys = ['center.primary_color','center.primary_dark','center.primary_light','center.accent_color','center.bg_color','center.text_color','center.nav_bg','center.footer_bg'];
                        @endphp

                        {{-- Live Preview Banner --}}
                        <div id="centerPreview" style="background:linear-gradient(135deg, var(--cp-primary, #E8443A), var(--cp-primary-dark, #C43730));border-radius:16px;padding:28px 32px;color:#fff;margin-bottom:28px;position:relative;overflow:hidden">
                            <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.06)"></div>
                            <div style="display:flex;align-items:center;gap:16px;position:relative;z-index:1">
                                <div id="previewLogo" style="width:56px;height:56px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center">
                                    <i class="fa fa-building" style="font-size:24px"></i>
                                </div>
                                <div>
                                    <h3 style="margin:0 0 4px;font-weight:700;font-size:18px">
                                        <i class="fa fa-eye"></i> Xem trước giao diện Center Portal
                                    </h3>
                                    <p style="margin:0;opacity:.75;font-size:13px">Thay đổi màu bên dưới → preview tự động cập nhật</p>
                                </div>
                            </div>
                        </div>

                        @foreach($centerGroups as $groupKey => $groupInfo)
                            @if(isset($groups[$groupKey]))
                            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:24px;margin-bottom:20px">
                                <h4 style="font-size:16px;font-weight:700;color:#1e293b;margin:0 0 4px;display:flex;align-items:center;gap:8px">
                                    {{ $groupInfo['title'] }}
                                </h4>
                                <p style="font-size:13px;color:#94a3b8;margin:0 0 20px">{{ $groupInfo['desc'] }}</p>

                                @foreach($groups[$groupKey] as $setting)
                                <div class="form-group" style="margin-bottom:16px">
                                    <label style="font-weight:600;font-size:13px;color:#334155;display:block;margin-bottom:6px">
                                        {{ $setting->label ?: $setting->key }}
                                    </label>

                                    @if(in_array($setting->key, $colorKeys))
                                        {{-- Color picker --}}
                                        <div style="display:flex;align-items:center;gap:12px">
                                            <input type="color" 
                                                   name="settings[{{ $setting->key }}]" 
                                                   value="{{ $setting->value ?: '#2563eb' }}"
                                                   data-color-key="{{ $setting->key }}"
                                                   onchange="updateCenterPreview()"
                                                   style="width:48px;height:38px;border:2px solid #e2e8f0;border-radius:8px;cursor:pointer;padding:2px">
                                            <input type="text" 
                                                   value="{{ $setting->value ?: '#2563eb' }}" 
                                                   class="form-control" 
                                                   style="max-width:140px;font-family:monospace;font-size:13px"
                                                   oninput="this.previousElementSibling.value=this.value;updateCenterPreview()"
                                                   data-hex-input="{{ $setting->key }}">
                                            <code style="font-size:11px;color:#94a3b8">{{ $setting->key }}</code>
                                        </div>

                                    @elseif(\Illuminate\Support\Str::contains($setting->key, ['logo', 'favicon', 'avatar', 'image', 'thumbnail']))
                                        {{-- Image upload --}}
                                        <div style="display:flex;flex-direction:column;gap:8px">
                                            @if($setting->value)
                                            <div style="display:flex;align-items:center;gap:12px">
                                                <img src="{{ \Illuminate\Support\Str::startsWith($setting->value, ['http://', 'https://']) ? $setting->value : asset($setting->value) }}" 
                                                     style="max-height:60px;max-width:180px;object-fit:contain;border:1px solid #e2e8f0;padding:4px;border-radius:8px;background:#fff">
                                                <span style="font-size:11px;color:#94a3b8">Hiện tại</span>
                                            </div>
                                            @endif
                                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control" placeholder="URL hình ảnh (hoặc upload bên dưới)" style="max-width:500px">
                                            <input type="file" name="settings_files[{{ $setting->key }}]" class="form-control" accept="image/*" style="max-width:500px">
                                        </div>

                                    @elseif(\Illuminate\Support\Str::contains($setting->key, ['desc', 'description', 'footer_text', 'tagline', 'hero_desc']))
                                        <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3" style="max-width:600px;resize:vertical">{{ $setting->value }}</textarea>

                                    @else
                                        <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control" style="max-width:500px">
                                    @endif

                                    <p style="font-size:11px;color:#cbd5e1;margin:4px 0 0">Key: <code>{{ $setting->key }}</code></p>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        @endforeach

                        <div style="position:sticky;bottom:0;background:#fff;padding:16px 0;border-top:1px solid #e2e8f0;text-align:right">
                            <button type="submit" class="btn btn-primary btn-lg" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;border-radius:10px;padding:10px 32px;font-weight:600">
                                <i class="fa fa-save"></i> Lưu cấu hình Center Portal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateCenterPreview() {
    var primary = document.querySelector('[data-color-key="center.primary_color"]');
    var primaryDark = document.querySelector('[data-color-key="center.primary_dark"]');
    var preview = document.getElementById('centerPreview');
    if (primary && primaryDark && preview) {
        preview.style.background = 'linear-gradient(135deg, ' + primary.value + ', ' + primaryDark.value + ')';
    }
    // Sync hex text inputs
    document.querySelectorAll('[data-color-key]').forEach(function(el) {
        var hex = document.querySelector('[data-hex-input="' + el.dataset.colorKey + '"]');
        if (hex) hex.value = el.value;
    });
}
</script>
@endsection
