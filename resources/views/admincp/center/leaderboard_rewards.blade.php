@extends('trungtam.center_admin_master')
@section('content')
<style>
.reward-wrap {
    padding: 24px 30px;
    font-family: 'Inter', system-ui, sans-serif;
    color: #0f172a;
}
.reward-hero {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    border-radius: 16px;
    padding: 24px 28px;
    color: #fff;
    margin-bottom: 24px;
    box-shadow: 0 8px 24px rgba(var(--primary-rgb, 30, 58, 138), .2);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.reward-hero::before {
    content: ''; position: absolute; top: -40px; right: -20px;
    width: 180px; height: 180px;
    background: radial-gradient(circle, rgba(255, 255, 255, .08), transparent 70%);
    border-radius: 50%;
}
.reward-hero h2 { margin: 0; font-weight: 700; color: #fff !important; font-size: 20px; display: flex; align-items: center; gap: 10px; }
.reward-hero h2 i { color: #fff !important; }
.reward-hero p { margin: 6px 0 0; opacity: .85; font-size: 13px; color: #fff !important; }

.reward-sections-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}
@media (max-width: 991px) {
    .reward-sections-grid {
        grid-template-columns: 1fr;
    }
}

.reward-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}

.reward-item-row {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 16px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    position: relative;
    transition: all 0.2s ease;
}
.reward-item-row:hover {
    border-color: #fca5a5;
    background: #fff;
    box-shadow: 0 4px 16px rgba(30, 58, 138, 0.04);
}

.rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 800;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.rank-badge.rank-1 {
    background: #fffbeb;
    color: #d97706;
    border: 1px solid #fde68a;
}
.rank-badge.rank-2 {
    background: #f8fafc;
    color: #64748b;
    border: 1px solid #e2e8f0;
}
.rank-badge.rank-3 {
    background: #fff7ed;
    color: #c2410c;
    border: 1px solid #ffedd5;
}

.switch-toggle {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 24px;
    margin: 0;
}
.switch-toggle input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #cbd5e1;
    transition: .3s ease;
    border-radius: 24px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 18px; width: 18px;
    left: 3px; bottom: 3px;
    background-color: white;
    transition: .3s ease;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.switch-toggle input:checked + .slider {
    background-color: var(--primary-color, #1E3A8A);
}
.switch-toggle input:checked + .slider:before {
    transform: translateX(22px);
}

.reward-input {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 13px;
    background: #fff;
    outline: none;
    transition: all 0.2s ease;
}
.reward-input:focus {
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12);
}

.reward-help {
    font-size: 12px;
    color: #64748b;
    line-height: 1.5;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px dashed #e2e8f0;
}

.reward-actions {
    display: flex;
    justify-content: center;
    margin-top: 24px;
}
.reward-btn {
    border: none;
    border-radius: 10px;
    padding: 0 20px;
    height: 42px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    gap: 7px;
    align-items: center;
    transition: all 0.2s ease;
    text-decoration: none;
}
.reward-btn-light {
    background: #fff !important;
    color: var(--primary-color, #1E3A8A) !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.reward-btn-light:hover {
    background: #fffcfc !important;
    color: var(--primary-dark, #172554) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    text-decoration: none !important;
}
.reward-btn-light i {
    color: var(--primary-color, #1E3A8A) !important;
}
.reward-btn-light:hover i {
    color: var(--primary-dark, #172554) !important;
}
.reward-submit-btn {
    height: 48px;
    padding: 0 32px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.3);
    transition: all 0.2s ease;
}
.reward-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(var(--primary-rgb, 30, 58, 138), 0.4);
}
@media (max-width: 767px) {
    .reward-wrap {
        padding: 14px 10px;
    }
    .reward-hero {
        padding: 20px;
        align-items: flex-start;
        flex-direction: column;
        gap: 14px;
    }
    .reward-hero .reward-btn {
        width: 100%;
        justify-content: center;
    }
    .reward-card {
        border-radius: 14px;
        padding: 14px;
    }
    .reward-item-row > div:first-child,
    .reward-item-row > div:nth-child(2) {
        align-items: flex-start !important;
        flex-direction: column !important;
    }
    .reward-item-row > div:nth-child(2) {
        display: grid !important;
        grid-template-columns: 1fr !important;
    }
    .reward-submit-btn {
        width: 100%;
    }
}
</style>

<div class="reward-wrap">
    <x-center.page-header
        title="Cấu hình thưởng xếp hạng"
        description="Chọn huy hiệu và voucher mẫu cho Top 1/2/3 khi cron chốt bảng xếp hạng tuần hoặc tháng."
        icon="fa-trophy"
        action-url="/admincp/center/leaderboard"
        action-label="Bảng xếp hạng"
        action-icon="fa-arrow-left"
    />

    @if($errors->any())
        <div class="reward-card" style="border-color:#fecaca;background:#fef2f2;color:#991b1b;margin-bottom:20px;border-radius:12px">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/admincp/center/leaderboard/rewards">
        @csrf
        <div class="reward-sections-grid">
            @foreach($periods as $periodKey => $periodLabel)
                <div class="reward-card">
                    <h3 style="margin:0 0 16px;font-size:18px;font-weight:900;color:var(--primary-color,#1E3A8A);display:flex;align-items:center;gap:8px">
                        <i class="fa {{ $periodKey === 'month' ? 'fa-calendar' : 'fa-calendar-minus-o' }}"></i> {{ $periodLabel }}
                    </h3>

                    @foreach($ranks as $rank)
                        @php
                            $config = optional(optional($configs->get($periodKey))->get($rank));
                            $defaultAchievementCode = $periodKey === 'month' ? 'top3_leaderboard_month' : 'top3_leaderboard_week';
                            $achievementCode = old("configs.{$periodKey}.{$rank}.achievement_code", $config->achievement_code ?? $defaultAchievementCode);
                            $couponCode = old("configs.{$periodKey}.{$rank}.coupon_template_code", $config->coupon_template_code ?? '');
                            $isActive = old("configs.{$periodKey}.{$rank}.is_active", (string)($config->is_active ?? 1));
                        @endphp
                        
                        <div class="reward-item-row">
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <span class="rank-badge rank-{{ $rank }}">Hạng {{ $rank }}</span>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <span style="font-size:12px;color:#64748b;font-weight:700">Khen thưởng</span>
                                    <label class="switch-toggle">
                                        <input type="checkbox" name="configs[{{ $periodKey }}][{{ $rank }}][is_active]" value="1" {{ $isActive ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                            
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                                <div>
                                    <label style="display:block;font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.04em;margin-bottom:6px">Huy hiệu</label>
                                    <select name="configs[{{ $periodKey }}][{{ $rank }}][achievement_code]" class="reward-input">
                                        <option value="">Không trao huy hiệu</option>
                                        @foreach($achievements as $achievement)
                                            <option value="{{ $achievement->code }}" {{ $achievementCode === $achievement->code ? 'selected' : '' }}>
                                                🏆 {{ $achievement->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label style="display:block;font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.04em;margin-bottom:6px">Voucher mẫu</label>
                                    <select name="configs[{{ $periodKey }}][{{ $rank }}][coupon_template_code]" class="reward-input">
                                        <option value="">Không phát voucher</option>
                                        @foreach($coupons as $coupon)
                                            <option value="{{ $coupon->code }}" {{ $couponCode === $coupon->code ? 'selected' : '' }}>
                                                🎫 {{ $coupon->code }} ({{ $coupon->type === 'percent' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') . '%' : number_format($coupon->value) . 'đ' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="reward-help">
                        💡 <strong>Lưu ý:</strong> Nếu chọn voucher mẫu, hệ thống sẽ tự động tạo mã voucher dạng <code>EDURA-RANDOM</code> phát riêng cho từng học viên đạt giải thưởng. Nếu không chọn voucher, chỉ có huy hiệu thành tích được ghi nhận.
                    </div>
                </div>
            @endforeach
        </div>

        <div class="reward-actions">
            <button type="submit" class="reward-submit-btn"><i class="fa fa-save"></i> Lưu lại cấu hình</button>
        </div>
    </form>
</div>
@endsection
