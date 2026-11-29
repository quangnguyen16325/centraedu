@extends("trungtam.center_sv_master")
@section("page_title", "Phần thưởng của tôi")
@section("content")
<style>
.reward-page{padding-bottom:32px}
.reward-hero{background:#0f766e;border-radius:14px;padding:26px 30px;color:#fff;margin-bottom:20px;border:1px solid #0d6b63}
.reward-hero h2{margin:0 0 6px;font-size:24px;font-weight:800;display:flex;align-items:center;gap:10px}
.reward-hero p{margin:0;color:rgba(255,255,255,.9);font-size:13px}
.reward-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:20px}
.reward-stat{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:16px;box-shadow:0 1px 2px rgba(15,23,42,.04)}
.reward-stat strong{display:block;font-size:22px;color:#0f172a;margin-bottom:3px}
.reward-stat span{font-size:12px;color:#64748b;font-weight:700;text-transform:uppercase;letter-spacing:.04em}
.reward-section{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:20px;margin-bottom:18px}
.reward-section-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px}
.reward-section h3{margin:0;font-size:18px;font-weight:900;color:#0f172a;display:flex;align-items:center;gap:8px}
.reward-section p{margin:5px 0 0;color:#64748b;font-size:12px}
.reward-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
.coupon-card{border:1px solid #dbe7ef;border-radius:12px;padding:13px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.04)}
.coupon-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:9px}
.coupon-code-row{display:flex;align-items:center;gap:8px;min-width:0}
.coupon-code{font-size:13px;font-weight:900;color:#0f766e;letter-spacing:.035em;background:#ecfdf5;border:1px dashed #99f6e4;border-radius:9px;padding:7px 9px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:170px}
.coupon-badge{border-radius:999px;padding:4px 9px;font-size:10px;font-weight:900;white-space:nowrap}
.coupon-badge.available{background:#dcfce7;color:#166534}
.coupon-badge.pending{background:#e0f2fe;color:#075985}
.coupon-badge.expired,.coupon-badge.used,.coupon-badge.off{background:#fee2e2;color:#991b1b}
.coupon-value{font-size:20px;font-weight:900;color:#0f172a;margin-bottom:3px}
.coupon-desc{font-size:12px;color:#475569;line-height:1.35;min-height:32px}
.coupon-meta{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:11px;font-size:11.5px;color:#64748b}
.coupon-meta-item{background:#f8fafc;border-radius:8px;padding:7px 8px}
.coupon-meta-item span{display:block;color:#94a3b8;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.reward-btn{border:none;border-radius:9px;padding:9px 13px;font-size:12px;font-weight:800;display:inline-flex;align-items:center;gap:7px;text-decoration:none;cursor:pointer}
.reward-btn-copy{background:#0f766e;color:#fff;padding:8px 10px;flex-shrink:0}
.reward-btn-copy:hover{background:#0d6b63;color:#fff}
.achievement-card{display:flex;gap:12px;align-items:flex-start;border:1px solid #e2e8f0;border-radius:12px;padding:15px;background:#fff}
.achievement-icon{width:42px;height:42px;border-radius:12px;background:#fef3c7;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.achievement-name{font-size:14px;font-weight:900;color:#0f172a;margin-bottom:3px}
.achievement-desc{font-size:12px;color:#64748b;line-height:1.4}
.achievement-meta{font-size:11px;color:#94a3b8;margin-top:7px}
.history-table{width:100%;border-collapse:collapse;font-size:13px}
.history-table th{background:#f8fafc;color:#64748b;text-transform:uppercase;letter-spacing:.04em;font-size:11px;text-align:left;padding:11px;border-bottom:1px solid #e2e8f0}
.history-table td{padding:12px 11px;border-bottom:1px solid #f1f5f9;color:#334155}
.rank-pill{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:999px;background:#fef3c7;color:#92400e;font-weight:900}
.reward-empty{border:1px dashed #cbd5e1;border-radius:12px;padding:28px;text-align:center;color:#94a3b8;background:#f8fafc}
.reward-empty i{font-size:34px;margin-bottom:8px;color:#cbd5e1}
@media(max-width:760px){.reward-stats{grid-template-columns:1fr}.reward-hero{padding:22px}.history-table{display:block;overflow-x:auto;white-space:nowrap}}
</style>

@php
    $availableCoupons = $coupons->filter(fn ($coupon) => ($coupon->status['class'] ?? '') === 'available')->count();
@endphp

<div class="reward-page">
    <div class="reward-hero">
        <h2><i class="fa fa-gift"></i> Phần thưởng của tôi</h2>
        <p>Voucher cá nhân và huy hiệu bạn nhận được từ bảng xếp hạng tuần/tháng.</p>
    </div>

    <div class="reward-stats">
        <div class="reward-stat">
            <strong>{{ $availableCoupons }}</strong>
            <span>Voucher có thể dùng</span>
        </div>
        <div class="reward-stat">
            <strong>{{ $achievements->count() }}</strong>
            <span>Huy hiệu đã nhận</span>
        </div>
        <div class="reward-stat">
            <strong>{{ $rewardHistory->count() }}</strong>
            <span>Lần nhận thưởng BXH</span>
        </div>
    </div>

    <div class="reward-section">
        <div class="reward-section-head">
            <div>
                <h3><i class="fa fa-ticket"></i> Voucher cá nhân</h3>
                <p>Mã voucher riêng chỉ áp dụng cho tài khoản học viên của bạn.</p>
            </div>
            <a href="{{ $hvBase }}/bang-xep-hang" class="reward-btn" style="background:#f8fafc;color:#334155;border:1px solid #cbd5e1"><i class="fa fa-trophy"></i> Bảng xếp hạng</a>
        </div>

        @if($coupons->isEmpty())
            <div class="reward-empty">
                <i class="fa fa-ticket"></i>
                <div>Chưa có voucher thưởng nào.</div>
            </div>
        @else
            <div class="reward-grid">
                @foreach($coupons as $coupon)
                    <div class="coupon-card">
                        <div class="coupon-top">
                            <div class="coupon-code-row">
                                <div class="coupon-code" title="{{ $coupon->code }}">{{ $coupon->code }}</div>
                                @if(($coupon->status['class'] ?? '') === 'available')
                                    <button type="button" class="reward-btn reward-btn-copy" data-code="{{ $coupon->code }}" title="Copy mã"><i class="fa fa-copy"></i></button>
                                @endif
                            </div>
                            <span class="coupon-badge {{ $coupon->status['class'] }}">{{ $coupon->status['label'] }}</span>
                        </div>
                        <div class="coupon-value">
                            @if($coupon->type === 'percent')
                                Giảm {{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}%
                            @else
                                Giảm {{ number_format($coupon->value) }}đ
                            @endif
                        </div>
                        <div class="coupon-desc">{{ $coupon->description ?: 'Voucher thưởng từ bảng xếp hạng' }}</div>
                        <div class="coupon-meta">
                            <div class="coupon-meta-item"><span>Đơn tối thiểu</span>{{ number_format($coupon->min_order) }}đ</div>
                            @if($coupon->max_discount)
                                <div class="coupon-meta-item"><span>Giảm tối đa</span>{{ number_format($coupon->max_discount) }}đ</div>
                            @endif
                            <div class="coupon-meta-item"><span>Lượt dùng</span>{{ $coupon->used_count }}/{{ $coupon->max_uses ?: 'Không giới hạn' }}</div>
                            <div class="coupon-meta-item"><span>Hạn dùng</span>{{ $coupon->expires_at ? date('d/m/Y H:i', strtotime($coupon->expires_at)) : 'Không hết hạn' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="reward-section">
        <div class="reward-section-head">
            <div>
                <h3><i class="fa fa-medal"></i> Huy hiệu đã nhận</h3>
                <p>Huy hiệu ghi nhận thành tích học tập và thứ hạng nổi bật.</p>
            </div>
        </div>

        @if($achievements->isEmpty())
            <div class="reward-empty">
                <i class="fa fa-medal"></i>
                <div>Chưa có huy hiệu nào.</div>
            </div>
        @else
            <div class="reward-grid">
                @foreach($achievements as $achievement)
                    <div class="achievement-card">
                        <div class="achievement-icon">{{ $achievement->icon ?: '🏆' }}</div>
                        <div>
                            <div class="achievement-name">
                                {{ $achievement->name }}
                                @if((int)($achievement->earned_count ?? 1) > 1)
                                    <span style="display:inline-flex;align-items:center;margin-left:6px;padding:2px 8px;border-radius:999px;background:#ecfeff;color:#0f766e;font-size:11px;font-weight:900">x{{ $achievement->earned_count }}</span>
                                @endif
                            </div>
                            <div class="achievement-desc">{{ $achievement->description ?: 'Thành tích học tập' }}</div>
                            <div class="achievement-meta">
                                Nhận gần nhất {{ $achievement->earned_at ? date('d/m/Y H:i', strtotime($achievement->earned_at)) : 'chưa rõ' }}
                                @if((int)$achievement->xp_reward > 0)
                                    · +{{ number_format($achievement->xp_reward) }} XP thưởng
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="reward-section">
        <div class="reward-section-head">
            <div>
                <h3><i class="fa fa-clock-o"></i> Lịch sử thưởng BXH</h3>
                <p>Các lần hệ thống chốt bảng xếp hạng và phát thưởng cho bạn.</p>
            </div>
        </div>

        @if($rewardHistory->isEmpty())
            <div class="reward-empty">
                <i class="fa fa-clock-o"></i>
                <div>Chưa có lịch sử nhận thưởng bảng xếp hạng.</div>
            </div>
        @else
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Hạng</th>
                        <th>Kỳ chốt</th>
                        <th>XP</th>
                        <th>Huy hiệu</th>
                        <th>Voucher</th>
                        <th>Ngày nhận</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rewardHistory as $reward)
                        <tr>
                            <td><span class="rank-pill">{{ $reward->rank }}</span></td>
                            <td>
                                {{ $reward->period_type === 'month' ? 'Tháng' : 'Tuần' }}
                                {{ date('d/m/Y', strtotime($reward->period_start)) }} - {{ date('d/m/Y', strtotime($reward->period_end)) }}
                            </td>
                            <td>{{ number_format($reward->xp_total) }} XP</td>
                            <td>{{ $reward->achievement_code ?: 'Không có' }}</td>
                            <td>{{ $reward->coupon_code ?: 'Không có' }}</td>
                            <td>{{ $reward->awarded_at ? date('d/m/Y H:i', strtotime($reward->awarded_at)) : 'Chưa rõ' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<script>
document.querySelectorAll('.reward-btn-copy').forEach((button) => {
    button.addEventListener('click', () => {
        const code = button.dataset.code || '';
        navigator.clipboard.writeText(code).then(() => {
            const oldText = button.innerHTML;
            button.innerHTML = '<i class="fa fa-check"></i> Đã copy';
            setTimeout(() => {
                button.innerHTML = oldText;
            }, 1400);
        });
    });
});
</script>
@endsection
