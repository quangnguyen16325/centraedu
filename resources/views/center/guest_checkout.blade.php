@extends('center.frontend_master')
@section('title', 'Thanh toán — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#991b1b'),
        'accent' => setting('center.accent_color', '#E60012'),
    ];
    $centerBase = ($is_center_domain ?? false) ? '' : '/center';
    $isLoggedIn = $isLoggedIn ?? false;
    $lead = $lead ?? null;
    $momoEnabled = $momoEnabled ?? false;
@endphp

<section style="background:#f5f7fa;min-height:calc(100vh - 64px);padding:36px 0 64px">
    <div class="container-ud">
        <form method="POST" action="{{ $centerBase }}/mua-hang" id="guestCheckoutForm">
            @csrf
            <input type="hidden" name="coupon_code" value="{{ $couponInfo->code ?? '' }}">
            <div style="display:grid;grid-template-columns:1fr 380px;gap:32px;align-items:start">
                {{-- ═══ LEFT: Tabs ═══ --}}
                <div>
                    {{-- Tab navigation --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;margin-bottom:24px;background:#e5e7eb;border-radius:12px;padding:4px;overflow:hidden">
                        <button type="button" id="tabBtn1" onclick="switchTab(1)"
                                style="padding:14px 0;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.25s;font-family:inherit;background:{{ $cp['primary'] }};color:#fff">
                            <i class="fa-solid fa-user"></i> 1. Thông tin
                        </button>
                        <button type="button" id="tabBtn2" onclick="switchTab(2)"
                                style="padding:14px 0;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:.25s;font-family:inherit;background:transparent;color:#6b7280">
                            <i class="fa-solid fa-credit-card"></i> 2. Thanh toán
                        </button>
                    </div>

                    {{-- ═══ Tab 1: Thông tin người mua ═══ --}}
                    <div id="tabContent1">
                        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:28px;margin-bottom:20px">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                                <div style="display:flex;align-items:center;gap:10px">
                                    <i class="fa-solid fa-user" style="color:{{ $cp['primary'] }}"></i>
                                    <h3 style="font-size:16px;font-weight:700">Thông tin người mua</h3>
                                </div>
                                @if($isLoggedIn)
                                    <span style="font-size:12px;color:#059669;font-weight:600;display:flex;align-items:center;gap:4px">
                                        <i class="fa-solid fa-check-circle"></i> Đã đăng nhập
                                    </span>
                                @else
                                    <a href="{{ $centerBase }}/dang-nhap" style="font-size:13px;color:{{ $cp['primary'] }};font-weight:600">
                                        Bạn có tài khoản? <span style="text-decoration:underline">Đăng nhập</span>
                                    </a>
                                @endif
                            </div>

                            <div style="margin-bottom:16px">
                                <label style="font-size:13px;color:#6b7280;font-weight:500;display:block;margin-bottom:6px">
                                    Họ tên <span style="color:#ef4444">*</span>
                                </label>
                                <input type="text" name="ho_ten" value="{{ old('ho_ten', $lead->ho_ten ?? '') }}" {{ $isLoggedIn ? '' : 'required' }}
                                       placeholder="Nhập họ tên đầy đủ" {{ $isLoggedIn ? 'readonly' : '' }}
                                       style="width:100%;padding:14px 16px;border:1px solid #d1d5db;border-radius:10px;font-size:14px;outline:none;font-family:inherit;transition:.2s;box-sizing:border-box;{{ $isLoggedIn ? 'background:#f9fafb;color:#6b7280' : '' }}"
                                       onfocus="this.style.borderColor='{{ $cp['primary'] }}';this.style.boxShadow='0 0 0 3px {{ $cp['primary'] }}15'"
                                       onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'">
                            </div>

                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                                <div>
                                    <label style="font-size:13px;color:#6b7280;font-weight:500;display:block;margin-bottom:6px">
                                        Số điện thoại <span style="color:#ef4444">*</span>
                                    </label>
                                    <input type="tel" id="guestPhone" name="phone" value="{{ old('phone', $lead->phone ?? '') }}" {{ $isLoggedIn ? '' : 'required' }}
                                           placeholder="0901234567" {{ $isLoggedIn ? 'readonly' : '' }}
                                           style="width:100%;padding:14px 16px;border:1px solid #d1d5db;border-radius:10px;font-size:14px;outline:none;font-family:inherit;transition:.2s;box-sizing:border-box;{{ $isLoggedIn ? 'background:#f9fafb;color:#6b7280' : '' }}"
                                           onfocus="this.style.borderColor='{{ $cp['primary'] }}';this.style.boxShadow='0 0 0 3px {{ $cp['primary'] }}15'"
                                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'">
                                    <div id="guestPhoneError" class="guest-field-error" style="display:{{ $errors->has('phone') ? 'block' : 'none' }}">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>{{ $errors->first('phone') }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label style="font-size:13px;color:#6b7280;font-weight:500;display:block;margin-bottom:6px">
                                        Email <span style="color:#ef4444">*</span>
                                    </label>
                                    <input type="email" id="guestEmail" name="email" value="{{ old('email', $lead->email ?? '') }}" {{ $isLoggedIn ? '' : 'required' }}
                                           placeholder="email@example.com" {{ $isLoggedIn ? 'readonly' : '' }}
                                           style="width:100%;padding:14px 16px;border:1px solid #d1d5db;border-radius:10px;font-size:14px;outline:none;font-family:inherit;transition:.2s;box-sizing:border-box;{{ $isLoggedIn ? 'background:#f9fafb;color:#6b7280' : '' }}"
                                           onfocus="this.style.borderColor='{{ $cp['primary'] }}';this.style.boxShadow='0 0 0 3px {{ $cp['primary'] }}15'"
                                           onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'">
                                    <div id="guestEmailError" class="guest-field-error" style="display:{{ $errors->has('email') ? 'block' : 'none' }}">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>{{ $errors->first('email') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ghi chú --}}
                        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:28px">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
                                <i class="fa-regular fa-message" style="color:{{ $cp['primary'] }}"></i>
                                <h3 style="font-size:16px;font-weight:700">Ghi chú</h3>
                            </div>
                            <textarea name="ghi_chu" rows="3" placeholder="Nhập ghi chú nếu có"
                                      style="width:100%;padding:14px 16px;border:1px solid #d1d5db;border-radius:10px;font-size:14px;outline:none;font-family:inherit;resize:vertical;transition:.2s;box-sizing:border-box"
                                      onfocus="this.style.borderColor='{{ $cp['primary'] }}';this.style.boxShadow='0 0 0 3px {{ $cp['primary'] }}15'"
                                      onblur="this.style.borderColor='#d1d5db';this.style.boxShadow='none'">{{ old('ghi_chu') }}</textarea>
                        </div>

                        <div style="margin-top:20px;text-align:right">
                            <button type="button" onclick="switchTab(2)" class="btn-solid"
                                    style="padding:14px 32px;font-size:15px;border-radius:10px;background:{{ $cp['primary'] }}">
                                Tiếp tục <i class="fa-solid fa-arrow-right" style="margin-left:6px"></i>
                            </button>
                        </div>
                    </div>

                    {{-- ═══ Tab 2: Thanh toán ═══ --}}
                    <div id="tabContent2" style="display:none">
                        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:28px;margin-bottom:20px">
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
                                <i class="fa-solid fa-credit-card" style="color:{{ $cp['primary'] }}"></i>
                                <h3 style="font-size:16px;font-weight:700">Phương thức thanh toán</h3>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:0">
                                {{-- PayOS --}}
                                <label style="display:flex;align-items:center;gap:14px;padding:16px 18px;border:2px solid {{ $momoEnabled ? '#e5e7eb' : $cp['primary'] }};border-radius:12px;cursor:pointer;transition:.2s;background:{{ $momoEnabled ? 'transparent' : $cp['primary'] . '05' }};margin-bottom:12px" id="bankLabel">
                                    <input type="radio" name="phuong_thuc" value="bank_transfer" {{ $momoEnabled ? '' : 'checked' }}
                                           style="width:20px;height:20px;accent-color:{{ $cp['primary'] }}"
                                           onchange="highlightMethod(this)">
                                    <span style="flex:1">
                                        <span style="font-size:14px;font-weight:600;display:block">Thanh toán PayOS</span>
                                        <span style="font-size:11px;color:#6b7280">Quét QR PayOS · Tự động xác nhận</span>
                                    </span>
                                    <span style="display:flex;align-items:center;gap:6px">
                                        <span style="background:#dbeafe;color:#1e40af;font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px">Phổ biến</span>
                                        <i class="fa-solid fa-building-columns" style="font-size:20px;color:#1e40af"></i>
                                    </span>
                                </label>

                                {{-- MoMo wallet --}}
                                @if($momoEnabled)
                                <label style="display:flex;align-items:center;gap:14px;padding:16px 18px;border:2px solid {{ $cp['primary'] }};border-radius:12px;cursor:pointer;transition:.2s;background:{{ $cp['primary'] }}05;margin-bottom:12px" id="momoLabel">
                                    <input type="radio" name="phuong_thuc" value="momo" checked
                                           style="width:20px;height:20px;accent-color:{{ $cp['primary'] }}"
                                           onchange="highlightMethod(this)">
                                    <span style="flex:1">
                                        <span style="font-size:14px;font-weight:600;display:block">Ví điện tử MoMo</span>
                                    </span>
                                    <span style="display:flex;align-items:center;gap:6px">
                                        <span style="color:#d82d8b;font-size:16px;font-weight:800">MoMo</span>
                                    </span>
                                </label>
                                @endif

                                {{-- Visa/Master (disabled - future) --}}
                                <label style="display:flex;align-items:center;gap:14px;padding:16px 18px;border:2px solid #e5e7eb;border-radius:12px;cursor:not-allowed;opacity:.5;margin-bottom:12px">
                                    <input type="radio" disabled style="width:20px;height:20px">
                                    <span style="flex:1;font-size:14px;font-weight:600">Thẻ Visa / Master</span>
                                    <span style="display:flex;gap:4px">
                                        <i class="fa-brands fa-cc-visa" style="font-size:24px;color:#1a1f71"></i>
                                        <i class="fa-brands fa-cc-mastercard" style="font-size:24px;color:#eb001b"></i>
                                    </span>
                                </label>

                                {{-- PayPal (disabled - future) --}}
                                <label style="display:flex;align-items:center;gap:14px;padding:16px 18px;border:2px solid #e5e7eb;border-radius:12px;cursor:not-allowed;opacity:.5">
                                    <input type="radio" disabled style="width:20px;height:20px">
                                    <span style="flex:1;font-size:14px;font-weight:600">Ví điện tử Paypal</span>
                                    <i class="fa-brands fa-paypal" style="font-size:24px;color:#003087"></i>
                                </label>
                            </div>
                        </div>

                        {{-- VAT Invoice --}}
                        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:20px 28px">
                            <label style="display:flex;align-items:center;gap:12px;cursor:pointer">
                                <input type="checkbox" name="vat_requested" value="1" id="vatCheckbox"
                                       style="width:18px;height:18px;accent-color:{{ $cp['primary'] }}"
                                       onchange="toggleVatFields(this.checked)" {{ old('vat_requested', ($lastVatOrder ?? null) ? 1 : 0) ? 'checked' : '' }}>
                                <span style="font-size:14px;font-weight:600">Xuất hóa đơn VAT</span>
                                <span style="margin-left:auto;font-size:12px;color:#6b7280">Giá đã gồm VAT</span>
                            </label>

                            <div id="vatFields" style="display:{{ old('vat_requested', ($lastVatOrder ?? null) ? 1 : 0) ? 'block' : 'none' }};margin-top:18px;padding-top:18px;border-top:1px solid #e5e7eb">
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px">
                                    <div>
                                        <label style="font-size:12px;color:#6b7280;font-weight:500;display:block;margin-bottom:4px">Tên công ty</label>
                                        <input type="text" name="vat_company_name" value="{{ old('vat_company_name', $lastVatOrder->vat_company_name ?? '') }}" placeholder="Công ty TNHH..."
                                               style="width:100%;padding:12px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box">
                                    </div>
                                    <div>
                                        <label style="font-size:12px;color:#6b7280;font-weight:500;display:block;margin-bottom:4px">Mã số thuế</label>
                                        <input type="text" name="vat_tax_code" value="{{ old('vat_tax_code', $lastVatOrder->vat_tax_code ?? '') }}" placeholder="0123456789"
                                               style="width:100%;padding:12px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box">
                                    </div>
                                </div>
                                <div style="margin-bottom:14px">
                                    <label style="font-size:12px;color:#6b7280;font-weight:500;display:block;margin-bottom:4px">Địa chỉ công ty</label>
                                    <input type="text" name="vat_address" value="{{ old('vat_address', $lastVatOrder->vat_address ?? '') }}" placeholder="Số 123, Đường ABC..."
                                           style="width:100%;padding:12px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box">
                                </div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                                    <div>
                                        <label style="font-size:12px;color:#6b7280;font-weight:500;display:block;margin-bottom:4px">Email nhận hóa đơn</label>
                                        <input type="email" name="vat_email" value="{{ old('vat_email', $lastVatOrder->vat_email ?? '') }}" placeholder="ketoan@company.com"
                                               style="width:100%;padding:12px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box">
                                    </div>
                                    <div>
                                        <label style="font-size:12px;color:#6b7280;font-weight:500;display:block;margin-bottom:4px">Số điện thoại liên hệ</label>
                                        <input type="text" name="vat_phone" value="{{ old('vat_phone', $lastVatOrder->vat_phone ?? '') }}" placeholder="0901234567"
                                               style="width:100%;padding:12px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top:20px;display:flex;gap:12px;justify-content:space-between">
                            <button type="button" onclick="switchTab(1)"
                                    style="padding:14px 28px;font-size:14px;border-radius:10px;border:2px solid #d1d5db;background:#fff;color:#374151;font-weight:600;cursor:pointer;font-family:inherit;display:flex;align-items:center;gap:6px;transition:.2s"
                                    onmouseover="this.style.borderColor='{{ $cp['primary'] }}';this.style.color='{{ $cp['primary'] }}'"
                                    onmouseout="this.style.borderColor='#d1d5db';this.style.color='#374151'">
                                <i class="fa-solid fa-arrow-left"></i> Quay lại
                            </button>
                            <button type="submit" id="submitBtn"
                                    style="padding:14px 36px;font-size:15px;border-radius:10px;border:none;background:{{ $cp['accent'] }};color:#fff;font-weight:800;cursor:pointer;font-family:inherit;display:flex;align-items:center;gap:8px;transition:.2s;text-transform:uppercase;letter-spacing:.5px"
                                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(232,68,58,.35)'"
                                    onmouseout="this.style.transform='';this.style.boxShadow=''">
                                THANH TOÁN NGAY <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ═══ RIGHT: Giỏ hàng ═══ --}}
                <div>
                    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:16px;overflow:hidden;position:sticky;top:80px">
                        <div style="padding:18px 20px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;gap:8px;background:#fafbfc">
                            <i class="fa-solid fa-shopping-cart" style="color:{{ $cp['accent'] }}"></i>
                            <h3 style="font-size:15px;font-weight:700">Giỏ hàng</h3>
                            <span style="font-size:12px;color:#6b7280">({{ $courses->count() }} sản phẩm)</span>
                        </div>

                        <div style="padding:16px 20px">
                            @foreach($courses as $c)
                            <div style="display:flex;gap:12px;padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid #f3f4f6;' : '' }}">
                                <div style="width:64px;height:48px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#f3f4f6">
                                    @if(!empty($c->thumbnail_url))
                                        <img src="{{ $c->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center">
                                            <i class="fa-solid fa-graduation-cap" style="color:#d1d5db;font-size:16px"></i>
                                        </div>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:0">
                                    <div style="font-size:13px;font-weight:600;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $c->ten }}</div>
                                    <div style="font-size:12px;color:#6b7280;margin-top:2px">1 × {{ number_format($c->hoc_phi) }}₫</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div style="padding:16px 20px;border-top:2px solid #e5e7eb;display:flex;flex-direction:column;gap:8px">
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <span style="font-size:14px;color:#6b7280">Tạm tính</span>
                                <span style="font-size:14px;font-weight:600">{{ number_format($total) }}₫</span>
                            </div>
                            @if(isset($discountAmount) && $discountAmount > 0)
                            <div style="display:flex;justify-content:space-between;align-items:center;color:#10b981">
                                <span style="font-size:14px">Giảm giá {{ $couponInfo ? '('.$couponInfo->code.')' : '' }}</span>
                                <span style="font-size:14px;font-weight:600">-{{ number_format($discountAmount) }}₫</span>
                            </div>
                            @endif
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;padding-top:8px;border-top:1px dashed #e5e7eb">
                                <span style="font-size:14px;font-weight:600">Tổng thanh toán</span>
                                <span style="font-size:22px;font-weight:900;color:{{ $cp['accent'] }}">{{ number_format($finalTotal ?? $total) }}₫</span>
                            </div>
                        </div>
                    </div>

                    {{-- Trust signals --}}
                    <div style="margin-top:16px;padding:16px 20px;background:#fff;border:1px solid #e5e7eb;border-radius:12px">
                        <div style="display:flex;flex-direction:column;gap:10px;font-size:12px;color:#6b7280">
                            <div style="display:flex;align-items:center;gap:8px">
                                <i class="fa-solid fa-shield-check" style="color:#059669"></i>
                                <span>Thanh toán an toàn & bảo mật</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <i class="fa-solid fa-clock-rotate-left" style="color:#3b82f6"></i>
                                <span>Truy cập khóa học ngay sau thanh toán</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <i class="fa-solid fa-envelope" style="color:#8b5cf6"></i>
                                <span>Thông tin tài khoản gửi qua email</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

{{-- Validation errors --}}
@if(session('flash_error'))
<div id="checkoutFlashError" style="position:fixed;top:80px;right:24px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:16px 20px;z-index:9999;max-width:420px;box-shadow:0 10px 30px rgba(0,0,0,.1);animation:fadeIn .3s ease">
    <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:#dc2626;font-size:14px">
        <i class="fa-solid fa-circle-exclamation"></i> {{ session('flash_error') }}
    </div>
</div>
<script>setTimeout(()=>document.getElementById('checkoutFlashError').style.display='none',7000)</script>
@endif

@if($errors->any())
<div id="validationErrors" style="position:fixed;top:80px;right:24px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:16px 20px;z-index:9999;max-width:360px;box-shadow:0 10px 30px rgba(0,0,0,.1);animation:fadeIn .3s ease">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;font-weight:700;color:#dc2626;font-size:14px">
        <i class="fa-solid fa-circle-exclamation"></i> Vui lòng kiểm tra lại
    </div>
    @foreach($errors->all() as $err)
    <div style="font-size:13px;color:#b91c1c;padding:2px 0">• {{ $err }}</div>
    @endforeach
</div>
<script>setTimeout(()=>document.getElementById('validationErrors').style.display='none',6000)</script>
@endif

@section('styles')
<style>
.guest-field-error {
    margin-top:6px;
    color:#dc2626;
    font-size:12px;
    font-weight:600;
}
.guest-field-error i {
    margin-right:4px;
}
@media(max-width:768px) {
    section > .container-ud > form > div {
        grid-template-columns:1fr !important;
    }
    section > .container-ud > form > div > div:last-child > div:first-child {
        position:static !important;
    }
}
</style>
@endsection

@section('scripts')
<script>
function switchTab(tab) {
    const btn1 = document.getElementById('tabBtn1');
    const btn2 = document.getElementById('tabBtn2');
    const content1 = document.getElementById('tabContent1');
    const content2 = document.getElementById('tabContent2');

    if (tab === 2) {
        const form = document.getElementById('guestCheckoutForm');
        const required = form.querySelectorAll('#tabContent1 input[required]');
        let valid = true;
        required.forEach(inp => {
            if (!inp.value.trim()) {
                inp.style.borderColor = '#ef4444';
                inp.style.boxShadow = '0 0 0 3px rgba(239,68,68,.15)';
                valid = false;
            } else {
                inp.style.borderColor = '#d1d5db';
                inp.style.boxShadow = 'none';
            }
        });
        if (!valid) return;
    }

    if (tab === 1) {
        content1.style.display = 'block';
        content2.style.display = 'none';
        btn1.style.background = '{{ $cp["primary"] }}';
        btn1.style.color = '#fff';
        btn2.style.background = 'transparent';
        btn2.style.color = '#6b7280';
    } else {
        content1.style.display = 'none';
        content2.style.display = 'block';
        btn2.style.background = '{{ $cp["primary"] }}';
        btn2.style.color = '#fff';
        btn1.style.background = 'transparent';
        btn1.style.color = '#6b7280';
    }

    window.scrollTo({top: 0, behavior: 'smooth'});
}

function highlightMethod(radio) {
    document.querySelectorAll('#tabContent2 label[id]').forEach(l => {
        l.style.borderColor = '#e5e7eb';
        l.style.background = 'transparent';
    });
    const label = radio.closest('label');
    if (label) {
        label.style.borderColor = '{{ $cp["primary"] }}';
        label.style.background = '{{ $cp["primary"] }}05';
    }
}

function toggleVatFields(checked) {
    const box = document.getElementById('vatFields');
    if (!box) return;

    box.style.display = checked ? 'block' : 'none';
    box.querySelectorAll('input[name="vat_company_name"],input[name="vat_tax_code"],input[name="vat_address"],input[name="vat_email"]').forEach(input => {
        input.required = checked;
    });
}

toggleVatFields(document.getElementById('vatCheckbox').checked);

document.getElementById('guestCheckoutForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...';
    btn.style.opacity = '.7';
    btn.style.pointerEvents = 'none';
});
</script>
<script>
const isLoggedInCheckout = @json($isLoggedIn);
const contactCheckUrl = '{{ $centerBase }}/mua-hang/check-contact';
const serverFieldErrors = {
    phone: @json($errors->first('phone')),
    email: @json($errors->first('email')),
};

function setFieldError(input, errorEl, message) {
    if (!input || !errorEl) return;

    input.style.borderColor = '#ef4444';
    input.style.boxShadow = '0 0 0 3px rgba(239,68,68,.15)';
    errorEl.querySelector('span').textContent = message;
    errorEl.style.display = 'block';
}

function clearFieldError(input, errorEl) {
    if (!input || !errorEl) return;

    input.style.borderColor = '#d1d5db';
    input.style.boxShadow = 'none';
    errorEl.querySelector('span').textContent = '';
    errorEl.style.display = 'none';
}

function validateRequiredInfo() {
    const form = document.getElementById('guestCheckoutForm');
    const required = form.querySelectorAll('#tabContent1 input[required]');
    let valid = true;

    required.forEach(inp => {
        if (!inp.value.trim()) {
            inp.style.borderColor = '#ef4444';
            inp.style.boxShadow = '0 0 0 3px rgba(239,68,68,.15)';
            valid = false;
        } else {
            inp.style.borderColor = '#d1d5db';
            inp.style.boxShadow = 'none';
        }
    });

    return valid;
}

async function validateGuestContact() {
    if (isLoggedInCheckout) return true;

    const phoneInput = document.getElementById('guestPhone');
    const emailInput = document.getElementById('guestEmail');
    const phoneError = document.getElementById('guestPhoneError');
    const emailError = document.getElementById('guestEmailError');

    clearFieldError(phoneInput, phoneError);
    clearFieldError(emailInput, emailError);

    const params = new URLSearchParams({
        phone: phoneInput.value.trim(),
        email: emailInput.value.trim(),
    });

    try {
        const response = await fetch(contactCheckUrl + '?' + params.toString(), {
            headers: {
                'Accept': 'application/json',
            },
        });

        if (!response.ok) return true;

        const data = await response.json();

        if (!data.exists) return true;

        if (data.fields && data.fields.phone) {
            setFieldError(phoneInput, phoneError, 'Số điện thoại đã tồn tại trong quản lý học viên.');
        }

        if (data.fields && data.fields.email) {
            setFieldError(emailInput, emailError, 'Email đã tồn tại trong quản lý học viên.');
        }

        return false;
    } catch (e) {
        return true;
    }
}

switchTab = async function(tab) {
    const btn1 = document.getElementById('tabBtn1');
    const btn2 = document.getElementById('tabBtn2');
    const content1 = document.getElementById('tabContent1');
    const content2 = document.getElementById('tabContent2');

    if (tab === 2) {
        if (!validateRequiredInfo()) return;

        const contactValid = await validateGuestContact();
        if (!contactValid) return;
    }

    if (tab === 1) {
        content1.style.display = 'block';
        content2.style.display = 'none';
        btn1.style.background = '{{ $cp["primary"] }}';
        btn1.style.color = '#fff';
        btn2.style.background = 'transparent';
        btn2.style.color = '#6b7280';
    } else {
        content1.style.display = 'none';
        content2.style.display = 'block';
        btn2.style.background = '{{ $cp["primary"] }}';
        btn2.style.color = '#fff';
        btn1.style.background = 'transparent';
        btn1.style.color = '#6b7280';
    }

    window.scrollTo({top: 0, behavior: 'smooth'});
};

let debounceTimer;
['guestPhone', 'guestEmail'].forEach(id => {
    const input = document.getElementById(id);
    const errorEl = document.getElementById(id === 'guestPhone' ? 'guestPhoneError' : 'guestEmailError');

    if (!input) return;

    input.addEventListener('input', () => {
        clearFieldError(input, errorEl);
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            if (input.value.trim().length > 0) {
                validateGuestContact();
            }
        }, 500);
    });
});

if (serverFieldErrors.phone) {
    setFieldError(document.getElementById('guestPhone'), document.getElementById('guestPhoneError'), serverFieldErrors.phone);
}

if (serverFieldErrors.email) {
    setFieldError(document.getElementById('guestEmail'), document.getElementById('guestEmailError'), serverFieldErrors.email);
}

document.getElementById('guestCheckoutForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    if (!validateRequiredInfo() || !(await validateGuestContact())) {
        await switchTab(1);
        return;
    }

    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang xử lý...';
    btn.style.opacity = '.7';
    btn.style.pointerEvents = 'none';
    HTMLFormElement.prototype.submit.call(e.target);
}, true);
</script>
@endsection
@stop
