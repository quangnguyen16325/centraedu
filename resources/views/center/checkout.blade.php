@extends('center.frontend_master')
@section('title', 'Thanh toán — ' . $order->order_code)
@section('content')
@php
    $cp = ['primary' => setting('center.primary_color', '#0D1B3D')];
    $isConfirmed = $order->trang_thai === 'confirmed';
    $isPaid = $order->trang_thai === 'paid';
    $isPending = $order->trang_thai === 'pending';
    $isFree = ($order->thanh_toan ?? 0) <= 0;
    $centerBase = config('app.is_center') ? '' : '/center';
    $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);

    // Payment methods enabled
    $vnpayEnabled = setting('center.vnpay_enabled') && setting('center.vnpay_tmn_code');
    $momoEnabled = setting('center.momo_enabled') && setting('center.momo_partner_code') && setting('center.momo_access_key') && setting('center.momo_secret_key');
    $payosEnabled = !empty(config('services.payos.client_id'))
        && !empty(config('services.payos.api_key'))
        && !empty(config('services.payos.checksum_key'));
    $bankEnabled = setting('center.bank_enabled', '1');
    $zalopayQrEnabled = !empty($zalopayPhone);
@endphp

<div class="container-ud" style="padding-top:32px;padding-bottom:48px;max-width:1000px">
    {{-- Flash messages --}}
    @if(session('flash_message'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#065f46">✓ {{ session('flash_message') }}</div>
    @endif
    @if(session('flash_error'))
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991b1b">✗ {{ session('flash_error') }}</div>
    @endif

    {{-- Header --}}
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px">
        <div style="width:48px;height:48px;border-radius:12px;background:{{ $isConfirmed ? '#059669' : ($isPaid ? '#3b82f6' : 'var(--primary)') }};display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px">
            <i class="fa-solid {{ $isConfirmed ? 'fa-check-circle' : ($isPaid ? 'fa-hourglass-half' : 'fa-receipt') }}"></i>
        </div>
        <div>
            <h1 style="font-size:24px;font-weight:800;margin:0">{{ $isConfirmed ? 'Thanh toán thành công!' : ($isPaid ? 'Đang xác nhận thanh toán' : ($isFree ? 'Đăng ký thành công!' : 'Thanh toán đơn hàng')) }}</h1>
            <p style="font-size:13px;color:var(--text-muted);margin:0">Mã đơn: <strong>{{ $order->order_code }}</strong> · {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</p>
        </div>
        <span style="margin-left:auto;padding:6px 16px;border-radius:20px;font-size:12px;font-weight:700;
            {{ $isConfirmed ? 'background:#d1fae5;color:#065f46' : ($isPaid ? 'background:#dbeafe;color:#1d4ed8' : ($isFree ? 'background:#d1fae5;color:#065f46' : 'background:#fef3c7;color:#92400e')) }}">
            {{ $isConfirmed ? '✅ Đã xác nhận' : ($isPaid ? '⏳ Chờ xác nhận' : ($isFree ? '✅ Miễn phí' : '💰 Chờ thanh toán')) }}
        </span>
    </div>

    {{-- Steps indicator --}}
    @if(!$isFree)
    <div style="display:flex;align-items:center;gap:0;margin-bottom:32px;padding:0 20px">
        @php $steps = [['Đặt hàng','fa-cart-shopping',true], ['Chọn phương thức','fa-credit-card',$isPaid||$isConfirmed||$isPending], ['Thanh toán','fa-money-bill-wave',$isPaid||$isConfirmed], ['Xác nhận','fa-check-circle',$isConfirmed]]; @endphp
        @foreach($steps as $i => $s)
        <div style="flex:1;text-align:center">
            <div style="width:40px;height:40px;border-radius:50%;{{ $s[2] ? 'background:var(--primary);color:#fff' : 'background:#e5e7eb;color:#9ca3af' }};display:flex;align-items:center;justify-content:center;margin:0 auto 6px;font-size:16px;transition:.3s"><i class="fa-solid {{ $s[1] }}"></i></div>
            <div style="font-size:11px;font-weight:{{ $s[2] ? '600' : '400' }};color:{{ $s[2] ? 'var(--text)' : 'var(--text-light)' }}">{{ $s[0] }}</div>
        </div>
        @if($i < 3)<div style="flex:2;height:3px;{{ $steps[$i+1][2] ? 'background:var(--primary)' : 'background:#e5e7eb' }};border-radius:2px;margin-bottom:20px"></div>@endif
        @endforeach
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 420px;gap:28px">
        {{-- LEFT: Order Items --}}
        <div>
            <div style="background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden">
                <div style="padding:16px 20px;background:#f9fafb;border-bottom:1px solid var(--border);font-weight:700;font-size:14px">Chi tiết đơn hàng</div>
                @foreach($items as $item)
                <div style="display:flex;gap:14px;padding:14px 20px;border-bottom:1px solid #f3f4f6;align-items:center">
                    <div style="width:80px;height:50px;border-radius:6px;background:#dbeafe;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                        @if(!empty($item->thumbnail_url))
                        <img src="{{ $item->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                        <i class="fa-solid fa-graduation-cap" style="color:var(--primary-light);font-size:18px"></i>
                        @endif
                    </div>
                    <div style="flex:1">
                        <div style="font-weight:600;font-size:14px">{{ $item->ten_khoa_hoc }}</div>
                        <div style="font-size:12px;color:var(--text-light)">x{{ $item->so_luong }}</div>
                    </div>
                    <div style="font-weight:700;color:var(--text)">{{ $item->thanh_tien > 0 ? number_format($item->thanh_tien).'₫' : 'Miễn phí' }}</div>
                </div>
                @endforeach
                <div style="padding:16px 20px;background:#f0f4ff">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <span style="font-size:14px;color:var(--text-muted)">Tạm tính</span>
                        <span style="font-weight:700">{{ number_format($order->tong_tien ?? 0) }}₫</span>
                    </div>
                    @if($discountAmount > 0 || !empty($order->coupon_code))
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;color:#059669">
                        <span style="font-size:14px">Giảm giá{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span>
                        <span style="font-weight:800">-{{ number_format($discountAmount) }}₫</span>
                    </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px dashed #c7d2fe;padding-top:10px">
                        <span style="font-weight:800;font-size:16px">Tổng thanh toán</span>
                        <span style="font-weight:900;font-size:20px;color:var(--primary)">{{ $order->thanh_toan > 0 ? number_format($order->thanh_toan).'₫' : 'Miễn phí' }}</span>
                    </div>
                </div>
            </div>

            {{-- Confirmed: Class info --}}
            @if($isConfirmed || $isFree)
            <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:24px;margin-top:20px">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                    <div style="font-size:32px">🎉</div>
                    <div>
                        <h3 style="font-weight:700;color:#065f46;margin:0 0 2px">{{ $isFree ? 'Đăng ký thành công!' : 'Thanh toán đã được xác nhận!' }}</h3>
                        <p style="font-size:13px;color:#047857;margin:0">Khóa học đã được mở khóa. Bạn có thể truy cập ngay.</p>
                    </div>
                </div>

                @foreach($items as $item)
                @if(!empty($item->classes) && count($item->classes) > 0)
                <div style="background:#fff;border-radius:8px;padding:16px;margin-bottom:10px;border:1px solid #a7f3d0">
                    <div style="font-weight:700;font-size:14px;margin-bottom:8px">📚 {{ $item->ten_khoa_hoc }}</div>
                    @foreach($item->classes as $cl)
                    <div style="display:flex;gap:12px;font-size:13px;color:#374151;padding:6px 0;{{ !$loop->last ? 'border-bottom:1px solid #e5e7eb' : '' }}">
                        <span><i class="fa-solid fa-chalkboard" style="color:var(--primary-light);margin-right:3px"></i> {{ $cl->ten_lop }}</span>
                        @if($cl->gv_name)<span><i class="fa-solid fa-user" style="color:var(--primary-light);margin-right:3px"></i> {{ $cl->gv_name }}</span>@endif
                        @if($cl->phong)<span><i class="fa-solid fa-location-dot" style="color:var(--primary-light);margin-right:3px"></i> {{ $cl->phong }}</span>@endif
                    </div>
                    @endforeach
                </div>
                @endif
                @endforeach

                @php $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center'; @endphp
                <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap">
                    <a href="{{ $hvBase }}" class="btn-solid" style="font-size:13px;padding:10px 20px;border-radius:var(--radius-sm);background:#059669;border:none">
                        <i class="fa-solid fa-play"></i> Vào học ngay
                    </a>
                    <a href="{{ $centerBase }}/khoa-hoc" class="btn-ghost" style="font-size:13px;padding:10px 20px;border-radius:var(--radius-sm);border-color:#059669;color:#059669">
                        <i class="fa-solid fa-arrow-right"></i> Khám phá thêm
                    </a>
                </div>
            </div>
            @endif
        </div>

        {{-- RIGHT: Payment Methods --}}
        <div>
            @if($isPending && !$isFree)
            <div style="background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden">
                <div style="padding:16px 20px;background:#f9fafb;border-bottom:1px solid var(--border);font-weight:700;font-size:15px">
                    <i class="fa-solid fa-wallet" style="color:var(--primary)"></i> Chọn phương thức thanh toán
                </div>

                <div style="padding:20px" id="paymentMethods">

                    {{-- ══ SECTION 1: Thanh toán tự động (Gateway) ══ --}}
                    @if($vnpayEnabled || $payosEnabled || $momoEnabled)
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                            <i class="fa-solid fa-bolt" style="color:#f59e0b"></i> Thanh toán tự động
                            <span style="background:#fef3c7;color:#92400e;font-size:9px;padding:2px 6px;border-radius:4px;font-weight:700">Nhanh nhất</span>
                        </div>

                        @if($payosEnabled)
                        <a href="{{ $centerBase }}/thanh-toan/{{ $order->id }}/payos" class="pm-card" data-color="#1e40af">
                            <div class="pm-icon" style="background:linear-gradient(135deg,#1e40af,#3b82f6)">
                                <i class="fa-solid fa-building-columns" style="font-size:20px"></i>
                            </div>
                            <div class="pm-info">
                                <div class="pm-name">PayOS — VietQR</div>
                                <div class="pm-desc">Chuyển khoản ngân hàng · Xác nhận tự động · QR code</div>
                            </div>
                            <div class="pm-badge" style="color:#1e40af">
                                <i class="fa-solid fa-shield-halved" style="font-size:10px"></i> Tự động
                                <i class="fa-solid fa-chevron-right" style="font-size:9px;margin-left:4px"></i>
                            </div>
                        </a>
                        @endif

                        @if($vnpayEnabled)
                        <a href="{{ $centerBase }}/thanh-toan/{{ $order->id }}/vnpay" class="pm-card" data-color="#1a56db">
                            <div class="pm-icon" style="background:linear-gradient(135deg,#1e3a5f,#2563eb)">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect width="24" height="24" rx="4" fill="white" fill-opacity="0.2"/><text x="4" y="17" font-size="10" font-weight="bold" fill="white">VN</text></svg>
                            </div>
                            <div class="pm-info">
                                <div class="pm-name">VNPay</div>
                                <div class="pm-desc">ATM nội địa · Visa · MasterCard · JCB · QR Pay</div>
                            </div>
                            <div class="pm-badge" style="color:#2563eb">
                                <i class="fa-solid fa-shield-halved" style="font-size:10px"></i> Tự động
                                <i class="fa-solid fa-chevron-right" style="font-size:9px;margin-left:4px"></i>
                            </div>
                        </a>
                        @endif

                        @if($momoEnabled)
                        <a href="{{ $centerBase }}/thanh-toan/{{ $order->id }}/momo" class="pm-card" data-color="#d82d8b">
                            <div class="pm-icon" style="background:linear-gradient(135deg,#a50064,#d82d8b)">
                                <i class="fa-solid fa-wallet" style="font-size:20px"></i>
                            </div>
                            <div class="pm-info">
                                <div class="pm-name">MoMo</div>
                                <div class="pm-desc">Ví MoMo · Gateway riêng · Xác nhận tự động</div>
                            </div>
                            <div class="pm-badge" style="color:#d82d8b">
                                <i class="fa-solid fa-shield-halved" style="font-size:10px"></i> Tự động
                                <i class="fa-solid fa-chevron-right" style="font-size:9px;margin-left:4px"></i>
                            </div>
                        </a>
                        @endif

                    </div>
                    @endif

                    {{-- ══ SECTION 2: Ví điện tử QR (Manual QR) ══ --}}
                    @if($zalopayQrEnabled)
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                            <i class="fa-solid fa-qrcode" style="color:#8b5cf6"></i> Quét mã QR ví điện tử
                        </div>

                        @if($zalopayQrEnabled)
                        <div class="pm-card pm-expandable" onclick="togglePayment('zalopayQr')">
                            <div class="pm-icon" style="background:linear-gradient(135deg,#004baf,#0068ff)">
                                <span style="font-size:14px;font-weight:800;color:#fff">Zalo</span>
                            </div>
                            <div class="pm-info">
                                <div class="pm-name">ZaloPay</div>
                                <div class="pm-desc">Quét mã chuyển tiền qua ZaloPay</div>
                            </div>
                            <i class="fa-solid fa-chevron-down pm-chevron" id="zalopayQrChevron" style="color:var(--text-light);font-size:11px;transition:transform .2s"></i>
                        </div>
                        <div class="pm-detail" id="zalopayQrDetail">
                            <div style="text-align:center;padding:16px">
                                <img src="{{ $zalopayQrUrl }}" alt="ZaloPay QR" style="max-width:200px;border-radius:12px;border:2px solid #dbeafe">
                                <div style="margin-top:10px;background:#eff6ff;border-radius:8px;padding:12px;font-size:13px;text-align:left">
                                    <div><strong>Số ZaloPay:</strong> <span style="font-family:monospace;font-weight:700;color:#0068ff">{{ $zalopayPhone }}</span>
                                        <button onclick="navigator.clipboard.writeText('{{ $zalopayPhone }}');this.textContent='✓'" style="border:none;background:#dbeafe;color:#2563eb;font-size:10px;padding:2px 8px;border-radius:4px;cursor:pointer;margin-left:4px">Copy</button>
                                    </div>
                                    <div><strong>Tên:</strong> {{ $zalopayName }}</div>
                                    <div><strong>Số tiền:</strong> <span style="font-weight:700;color:#dc2626">{{ number_format($order->thanh_toan) }}₫</span></div>
                                    <div><strong>Nội dung:</strong> <code style="background:#dbeafe;padding:2px 6px;border-radius:4px;font-weight:700">{{ $order->order_code }}</code></div>
                                </div>
                            </div>
                            @include('center.partials._upload_proof', ['method' => 'zalopay_qr'])
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- ══ SECTION 3: Chuyển khoản ngân hàng ══ --}}
                    @if($bankEnabled)
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                            <i class="fa-solid fa-building-columns" style="color:#3b82f6"></i> Chuyển khoản ngân hàng
                        </div>

                        <div class="pm-card pm-expandable" onclick="togglePayment('bank')">
                            <div class="pm-icon" style="background:linear-gradient(135deg,#1e40af,#3b82f6)">💳</div>
                            <div class="pm-info">
                                <div class="pm-name">Chuyển khoản / VietQR</div>
                                <div class="pm-desc">Quét QR ngân hàng · Xác nhận thủ công 1-24h</div>
                            </div>
                            <i class="fa-solid fa-chevron-down pm-chevron" id="bankChevron" style="color:var(--text-light);font-size:11px;transition:transform .2s"></i>
                        </div>
                        <div class="pm-detail" id="bankDetail">
                            <div style="text-align:center;padding:16px">
                                <img src="{{ $vietQrUrl }}" alt="VietQR" style="max-width:200px;border-radius:12px;border:2px solid #dbeafe">
                                <p style="font-size:11px;color:var(--text-light);margin-top:6px">Quét mã QR bằng app Ngân hàng / Banking</p>
                            </div>
                            <div style="background:#f9fafb;border-radius:8px;padding:14px;font-size:13px;line-height:2.2;margin:0 16px">
                                <div><i class="fa-solid fa-building-columns" style="color:var(--primary-light);width:18px"></i> <strong>Ngân hàng:</strong> {{ $bankInfo['bank_name'] }}</div>
                                <div><i class="fa-solid fa-hashtag" style="color:var(--primary-light);width:18px"></i> <strong>Số TK:</strong> <span style="font-family:monospace;font-weight:700;color:var(--primary)">{{ $bankInfo['bank_account'] }}</span>
                                    <button onclick="navigator.clipboard.writeText('{{ $bankInfo['bank_account'] }}');this.textContent='✓ Copied'" style="border:none;background:#dbeafe;color:#1d4ed8;font-size:10px;padding:2px 8px;border-radius:4px;cursor:pointer;margin-left:4px">Copy</button>
                                </div>
                                <div><i class="fa-solid fa-user" style="color:var(--primary-light);width:18px"></i> <strong>Chủ TK:</strong> {{ $bankInfo['bank_holder'] }}</div>
                                @if($bankInfo['bank_branch'])
                                <div><i class="fa-solid fa-location-dot" style="color:var(--primary-light);width:18px"></i> <strong>Chi nhánh:</strong> {{ $bankInfo['bank_branch'] }}</div>
                                @endif
                                <div><i class="fa-solid fa-file-lines" style="color:var(--primary-light);width:18px"></i> <strong>Nội dung CK:</strong> <code style="background:#dbeafe;padding:2px 8px;border-radius:4px;font-weight:700">{{ $order->order_code }}</code>
                                    <button onclick="navigator.clipboard.writeText('{{ $order->order_code }}');this.textContent='✓ Copied'" style="border:none;background:#dbeafe;color:#1d4ed8;font-size:10px;padding:2px 8px;border-radius:4px;cursor:pointer;margin-left:4px">Copy</button>
                                </div>
                                <div><i class="fa-solid fa-coins" style="color:#dc2626;width:18px"></i> <strong>Số tiền:</strong> <span style="font-weight:800;color:#dc2626;font-size:15px">{{ number_format($order->thanh_toan) }}₫</span></div>
                            </div>
                            @include('center.partials._upload_proof', ['method' => 'bank_transfer'])
                        </div>
                    </div>
                    @endif

                    {{-- No methods enabled --}}
                    @if(!$vnpayEnabled && !$payosEnabled && !$momoEnabled && !$bankEnabled && !$zalopayQrEnabled)
                    <div style="text-align:center;padding:20px;color:var(--text-muted)">
                        <i class="fa-solid fa-exclamation-triangle" style="font-size:24px;color:#f59e0b;margin-bottom:8px;display:block"></i>
                        <p style="font-size:13px">Chưa có phương thức thanh toán nào được cấu hình. Vui lòng liên hệ admin.</p>
                    </div>
                    @endif
                </div>

                {{-- Security badge --}}
                <div style="padding:12px 20px;background:#f8fafc;border-top:1px solid var(--border);display:flex;align-items:center;gap:8px;font-size:11px;color:var(--text-muted)">
                    <i class="fa-solid fa-shield-halved" style="color:#22c55e"></i>
                    Thanh toán được bảo mật · SSL 256-bit
                </div>
            </div>

            {{-- Accepted methods logos --}}
            <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-top:14px;flex-wrap:wrap">
                <span style="font-size:10px;color:var(--text-light)">Chấp nhận:</span>
                @foreach(['Visa','MasterCard','JCB','VNPay','MoMo','ZaloPay','VietQR'] as $logo)
                <span style="padding:3px 8px;border:1px solid var(--border);border-radius:4px;font-size:10px;font-weight:600;color:var(--text-muted);background:#fff">{{ $logo }}</span>
                @endforeach
            </div>

            @elseif($isPaid)
            <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:28px;text-align:center">
                <div style="font-size:48px;margin-bottom:10px">⏳</div>
                <h3 style="font-weight:700;color:#1d4ed8;margin-bottom:6px;font-size:16px">Đang chờ xác nhận</h3>
                <p style="font-size:13px;color:#3b82f6;line-height:1.6">Chúng tôi đã nhận được thông tin thanh toán. Đơn hàng sẽ được xác nhận trong vòng <strong>24 giờ làm việc</strong>.</p>
                @if($order->bank_ref)
                <div style="margin-top:12px;font-size:12px;color:var(--text-muted)">Mã GD: <strong>{{ $order->bank_ref }}</strong></div>
                @endif
            </div>
            @endif

            {{-- Contact support --}}
            <div style="background:#fff;border:1px solid var(--border);border-radius:12px;padding:20px;margin-top:16px">
                <h4 style="font-size:14px;font-weight:700;margin-bottom:10px"><i class="fa-solid fa-headset" style="color:var(--primary);margin-right:4px"></i> Cần hỗ trợ?</h4>
                <div style="font-size:13px;color:var(--text-muted);line-height:2">
                    @if($contactInfo['phone'])<div><i class="fa-solid fa-phone" style="width:16px;color:var(--primary-light)"></i> <a href="tel:{{ $contactInfo['phone'] }}" style="color:var(--primary);font-weight:500">{{ $contactInfo['phone'] }}</a></div>@endif
                    @if($contactInfo['email'])<div><i class="fa-solid fa-envelope" style="width:16px;color:var(--primary-light)"></i> <a href="mailto:{{ $contactInfo['email'] }}" style="color:var(--primary);font-weight:500">{{ $contactInfo['email'] }}</a></div>@endif
                    @if($contactInfo['address'])<div><i class="fa-solid fa-location-dot" style="width:16px;color:var(--primary-light)"></i> {{ $contactInfo['address'] }}</div>@endif
                </div>
            </div>

            <div style="margin-top:16px;text-align:center">
                <a href="{{ $centerBase }}/don-hang" style="font-size:13px;color:var(--primary);font-weight:500"><i class="fa-solid fa-arrow-left"></i> Xem tất cả đơn hàng</a>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
/* Payment method cards */
.pm-card {
    display:flex;align-items:center;gap:14px;padding:14px 16px;
    border:2px solid #e2e8f0;border-radius:12px;margin-bottom:10px;
    text-decoration:none;color:var(--text);transition:all .2s;cursor:pointer;
    background:#fff;
}
.pm-card:hover { border-color:var(--primary);background:#f8faff;transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,.06); }
.pm-icon {
    width:44px;height:44px;border-radius:10px;display:flex;align-items:center;
    justify-content:center;color:#fff;font-size:18px;flex-shrink:0;
}
.pm-info { flex:1;min-width:0; }
.pm-name { font-weight:700;font-size:14px; }
.pm-desc { font-size:11px;color:var(--text-muted);margin-top:1px; }
.pm-badge { display:flex;align-items:center;gap:3px;font-size:11px;font-weight:600;flex-shrink:0; }
.pm-detail {
    display:none;border:1px solid var(--border);border-top:none;border-radius:0 0 12px 12px;
    margin-top:-12px;margin-bottom:10px;background:#fff;overflow:hidden;
}
.pm-detail.show { display:block; }
.pm-expandable.active { border-bottom-left-radius:0;border-bottom-right-radius:0;border-color:var(--primary);margin-bottom:0; }

@media(max-width:768px) {
    div[style*="grid-template-columns:1fr 420px"] { grid-template-columns:1fr !important; }
    .pm-desc { display:none; }
}
</style>
@endsection

<script>
function togglePayment(id) {
    var detail = document.getElementById(id + 'Detail');
    var chevron = document.getElementById(id + 'Chevron');
    var card = detail.previousElementSibling;
    var isOpen = detail.classList.contains('show');

    // Close all
    document.querySelectorAll('.pm-detail').forEach(function(d) { d.classList.remove('show'); });
    document.querySelectorAll('.pm-expandable').forEach(function(c) { c.classList.remove('active'); });
    document.querySelectorAll('.pm-chevron').forEach(function(ch) { ch.style.transform = ''; });

    if (!isOpen) {
        detail.classList.add('show');
        card.classList.add('active');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    }
}
</script>
@stop
