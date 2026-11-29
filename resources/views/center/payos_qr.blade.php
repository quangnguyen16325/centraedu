@extends('center.frontend_master')
@section('title', 'Thanh toán PayOS — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#991b1b'),
        'accent' => setting('center.accent_color', '#E60012'),
    ];
    $discountAmount = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
    $bankBin = $finalBankId;
    $bankNames = [
        '970436' => 'Vietcombank', '970415' => 'VietinBank', '970418' => 'BIDV', '970405' => 'Agribank',
        '970448' => 'OCB', '970422' => 'MBBank', '970407' => 'Techcombank', '970416' => 'ACB',
        '970432' => 'VPBank', '970423' => 'TPBank', '970403' => 'Sacombank', '970437' => 'HDBank',
        '970441' => 'VIB', '970443' => 'SHB', '970426' => 'MSB', '970431' => 'Eximbank', '970406' => 'DongA',
        'VCB' => 'Vietcombank', 'TCB' => 'Techcombank', 'MB' => 'MB Bank',
    ];
    $bankName = $bankNames[$bankBin] ?? $bankBin;
@endphp

<section style="background:linear-gradient(180deg,#f0f4ff 0%,#f5f7fa 100%);min-height:calc(100vh - 64px);padding:48px 0 80px">
    <div class="container-ud" style="max-width:1200px">

        {{-- Header --}}
        <div style="text-align:center;margin-bottom:36px">
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,{{ $cp['primary'] }},{{ $cp['primary_dark'] }});display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <i class="fa-solid fa-qrcode" style="font-size:28px;color:#fff"></i>
            </div>
            <h1 style="font-size:26px;font-weight:900;letter-spacing:-0.3px;margin-bottom:6px;text-transform:uppercase">Thanh toán tự động PayOS</h1>
            <p style="font-size:14px;color:#6b7280">Vui lòng chuyển khoản theo thông tin bên dưới để tự động kích hoạt khóa học</p>
        </div>

        {{-- Main content: 3 columns --}}
        <div style="display:grid;grid-template-columns:1.1fr 1fr 1fr;gap:28px;align-items:stretch">

            {{-- LEFT: Thông tin tài khoản --}}
            <div style="background:#fff;border-radius:20px;box-shadow:0 8px 40px rgba(0,0,0,.08);overflow:hidden;border:1px solid #e5e7eb">
                <div style="padding:18px 24px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;background:#fafbfc">
                    <div style="display:flex;align-items:center;gap:10px">
                        <i class="fa-solid fa-building-columns" style="color:{{ $cp['primary'] }};font-size:16px"></i>
                        <span style="font-size:15px;font-weight:700">Thông tin tài khoản</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;background:#fef3c7;padding:6px 14px;border-radius:20px">
                        <i class="fa-solid fa-clock" style="color:#f59e0b;font-size:12px"></i>
                        <span id="countdown" style="font-size:14px;font-weight:800;color:#92400e">15:00</span>
                    </div>
                </div>

                <div style="padding:24px">
                    {{-- Ngân hàng --}}
                    <div style="margin-bottom:18px">
                        <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Ngân hàng</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px">
                            <span style="font-size:16px;font-weight:800;color:#111827">{{ $bankName ?: 'N/A' }}</span>
                        </div>
                    </div>

                    {{-- Số tài khoản --}}
                    <div style="margin-bottom:18px">
                        <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Số tài khoản</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px">
                            <span style="font-size:18px;font-weight:900;color:#111827;font-family:monospace;letter-spacing:1px">{{ $finalBankAccount ?? 'N/A' }}</span>
                            <button type="button" onclick="copyText('{{ $finalBankAccount ?? '' }}', this)" class="copy-btn">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Tên tài khoản --}}
                    <div style="margin-bottom:18px">
                        <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Tên tài khoản</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px">
                            <span style="font-size:15px;font-weight:700;color:#111827">{{ $finalBankHolder ?? 'N/A' }}</span>
                        </div>
                    </div>

                    {{-- Số tiền --}}
                    <div style="margin-bottom:18px">
                        <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Số tiền</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#fff7ed;border:1px solid #fed7aa;border-radius:10px">
                            <span style="font-size:22px;font-weight:900;color:{{ $cp['accent'] }}">{{ number_format($order->thanh_toan) }}₫</span>
                            <button type="button" onclick="copyText('{{ intval($order->thanh_toan) }}', this)" class="copy-btn">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Nội dung CK --}}
                    <div>
                        <div style="font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Nội dung chuyển khoản</div>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:#f0f4ff;border:1px solid #c7d2fe;border-radius:10px">
                            <span style="font-size:18px;font-weight:900;color:{{ $cp['primary'] }};font-family:monospace;letter-spacing:2px">{{ $transferContent }}</span>
                            <button type="button" onclick="copyText('{{ $transferContent }}', this)" class="copy-btn">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: QR Code --}}
            <div style="background:#fff;border-radius:20px;box-shadow:0 8px 40px rgba(0,0,0,.08);overflow:hidden;border:1px solid #e5e7eb">
                <div style="padding:18px 24px;border-bottom:1px solid #e5e7eb;background:#fafbfc;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:8px">
                        <i class="fa-solid fa-qrcode" style="color:{{ $cp['primary'] }};font-size:16px"></i>
                        <span style="font-size:15px;font-weight:700">Quét mã QR</span>
                    </div>
                    <div style="font-size:12px;color:#6b7280;margin-top:4px">Mở ứng dụng Ngân hàng để quét mã bên dưới</div>
                </div>

                <div style="padding:32px 24px;text-align:center">
                    @if(!empty($payosData['qrCode']))
                        <div style="padding:0">
                            <img src="{{ $payosData['qrCode'] }}" alt="PayOS QR" style="width:260px;height:auto;border-radius:8px" id="qrImage">
                        </div>
                    @else
                        <div style="padding:20px;background:#fff7ed;border:1px solid #fed7aa;border-radius:14px;color:#9a3412;font-size:14px;line-height:1.6">
                            PayOS chưa trả mã QR cho đơn này.
                            @if(!empty($payosData['checkoutUrl']))
                                <br>
                                <a href="{{ $payosData['checkoutUrl'] }}" target="_blank" style="color:#1d4ed8;font-weight:700">Mở trang thanh toán PayOS</a>
                            @endif
                        </div>
                    @endif

                    {{-- Auto-check status --}}
                    <div style="margin-top:20px;padding:14px 20px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;display:flex;align-items:center;gap:10px;justify-content:center">
                        <i class="fa-solid fa-rotate fa-spin" style="color:#059669;font-size:14px" id="pollSpinner"></i>
                        <span style="font-size:13px;color:#065f46;font-weight:500">Hệ thống sẽ tự động kích hoạt ngay sau khi nhận được thanh toán.</span>
                    </div>
                </div>
            </div>
            {{-- Order details --}}
            <div style="background:#fff;border-radius:20px;box-shadow:0 8px 40px rgba(0,0,0,.08);overflow:hidden;border:1px solid #e5e7eb;display:flex;flex-direction:column">
                <div style="padding:18px 24px;border-bottom:1px solid #e5e7eb;background:#fafbfc">
                    <div style="display:flex;align-items:center;gap:10px">
                        <i class="fa-solid fa-list" style="color:{{ $cp['primary'] }};font-size:16px"></i>
                        <span style="font-size:15px;font-weight:700">Chi tiết đơn hàng</span>
                    </div>
                </div>
                <div style="padding:24px;display:flex;flex-direction:column;flex-grow:1">
                    <div style="font-size:13px;font-weight:700;color:#374151;margin-bottom:16px;background:#f9fafb;padding:10px 14px;border-radius:8px;border:1px solid #e5e7eb">
                        Mã đơn: <span style="color:{{ $cp['primary'] }}">{{ $order->order_code }}</span>
                    </div>
                    @foreach($items as $item)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;{{ !$loop->last ? 'border-bottom:1px dashed #e5e7eb;' : '' }}">
                        <div style="font-size:13px;color:#374151;line-height:1.4;padding-right:12px">{{ $item->ten_khoa_hoc }}</div>
                        <div style="font-size:14px;font-weight:700;color:#374151;white-space:nowrap">{{ number_format($item->thanh_tien) }}₫</div>
                    </div>
                    @endforeach
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 0 0;margin-top:auto;border-top:2px solid #e5e7eb">
                        <span style="font-size:13px;font-weight:700;color:#6b7280">Tạm tính</span>
                        <span style="font-size:14px;font-weight:800;color:#374151">{{ number_format($order->tong_tien ?? $order->thanh_toan + $discountAmount) }}₫</span>
                    </div>
                    @if($discountAmount > 0)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0 0">
                        <span style="font-size:13px;font-weight:700;color:#059669">
                            Giảm giá
                            @if(!empty($order->coupon_code))
                                <span style="font-weight:800">({{ $order->coupon_code }})</span>
                            @endif
                        </span>
                        <span style="font-size:14px;font-weight:800;color:#059669">-{{ number_format($discountAmount) }}₫</span>
                    </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0 0;margin-top:10px;border-top:1px dashed #e5e7eb">
                        <span style="font-size:15px;font-weight:800">Tổng thanh toán</span>
                        <span style="font-size:22px;font-weight:900;color:{{ $cp['accent'] }}">{{ number_format($order->thanh_toan) }}₫</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Back --}}
        <div style="margin-top:20px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a href="{{ $centerBase }}/khoa-hoc" style="padding:12px 28px;border:2px solid #d1d5db;border-radius:10px;background:#fff;color:#374151;font-weight:600;font-size:14px;text-decoration:none;display:flex;align-items:center;gap:6px;transition:.2s"
               onmouseover="this.style.borderColor='{{ $cp['primary'] }}'" onmouseout="this.style.borderColor='#d1d5db'">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>
</section>

@section('styles')
<style>
.copy-btn {
    padding:6px 14px;border:1px solid #d1d5db;border-radius:8px;background:#fff;cursor:pointer;font-size:14px;color:#6b7280;transition:.15s;font-family:inherit;
}
.copy-btn:hover { border-color:#3b82f6;color:#3b82f6;background:#eff6ff; }
@media(max-width:992px) {
    div[style*="grid-template-columns:1.1fr 1fr 1fr"] { grid-template-columns:1fr !important; }
}
</style>
@endsection

@section('scripts')
<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check" style="color:#059669"></i>';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}

// Countdown 15 minutes
(function() {
    let seconds = 15 * 60;
    const el = document.getElementById('countdown');
    const tick = setInterval(() => {
        seconds--;
        if (seconds <= 0) {
            clearInterval(tick);
            el.textContent = '00:00';
            el.style.color = '#dc2626';
            return;
        }
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        el.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        if (seconds < 60) el.style.color = '#dc2626';
    }, 1000);
})();

// Poll PayOS status immediately after the page is shown.
(function() {
    const statusUrl = '{{ $centerBase }}/thanh-toan/{{ $order->id }}/payos-status';
    const successUrl = '{{ $centerBase }}/thanh-toan/thanh-cong?order_code={{ urlencode($order->order_code) }}';
    const spinner = document.getElementById('pollSpinner');
    let inFlight = false;
    let finished = false;

    function showConfirmed() {
        finished = true;

        if (spinner) {
            spinner.className = 'fa-solid fa-check-circle';
            spinner.style.animation = 'none';
            spinner.parentElement.style.background = '#ecfdf5';
            spinner.parentElement.querySelector('span').textContent = 'Thanh toán thành công! Đang chuyển hướng...';
        }

        setTimeout(() => {
            window.location.href = successUrl;
        }, 500);
    }

    function checkPayOsStatus() {
        if (inFlight || finished) {
            return;
        }

        inFlight = true;

        fetch(statusUrl + '?_=' + Date.now(), {
            headers: {
                'Accept': 'application/json',
            },
        })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'confirmed') {
                    showConfirmed();
                }
            })
            .catch(() => {})
            .finally(() => {
                inFlight = false;
            });
    }

    checkPayOsStatus();
    const pollInterval = setInterval(checkPayOsStatus, 1000);

    setTimeout(() => clearInterval(pollInterval), 900000);
})();
</script>
@endsection
@stop
