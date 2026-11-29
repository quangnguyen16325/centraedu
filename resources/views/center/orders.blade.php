@extends('center.frontend_master')
@section('title', 'Đơn hàng của tôi')
@section('content')
@php $centerBase = config('app.is_center') ? '' : '/center'; @endphp

{{-- Header --}}
<div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));padding:36px 0;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2280%22 cy=%2220%22 r=%2240%22 fill=%22rgba(255,255,255,0.05)%22/></svg>')"></div>
    <div class="container-ud" style="position:relative">
        <h1 style="font-size:26px;font-weight:800;color:#fff;margin:0 0 4px"><i class="fa-solid fa-receipt" style="margin-right:8px;opacity:.8"></i>Đơn hàng của tôi</h1>
        <p style="font-size:14px;color:rgba(255,255,255,.7);margin:0">Theo dõi trạng thái & lịch sử đơn hàng</p>
    </div>
</div>

<div class="container-ud" style="padding-top:28px;padding-bottom:56px;max-width:960px">

    {{-- Flash --}}
    @if(session('flash_message'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:12px 18px;margin-bottom:20px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px">
        <i class="fa-solid fa-check-circle" style="color:#22c55e"></i> {{ session('flash_message') }}
    </div>
    @endif

    {{-- Stats bar --}}
    @php
        $totalOrders = count($orders);
        $pendingOrders = $orders->where('trang_thai', 'pending')->count();
        $confirmedOrders = $orders->where('trang_thai', 'confirmed')->count();
        $totalSpent = $orders->where('trang_thai', 'confirmed')->sum('thanh_toan');
    @endphp
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:28px">
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:800;color:var(--text)">{{ $totalOrders }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px">Tổng đơn</div>
        </div>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:800;color:#d97706">{{ $pendingOrders }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px">Chờ thanh toán</div>
        </div>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:800;color:#059669">{{ $confirmedOrders }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px">Đã xác nhận</div>
        </div>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;text-align:center">
            <div style="font-size:24px;font-weight:800;color:var(--primary)">{{ number_format($totalSpent) }}₫</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px">Đã thanh toán</div>
        </div>
    </div>

    {{-- Order list --}}
    @forelse($orders as $o)
    @php
        $stColors = ['confirmed' => '#059669', 'paid' => '#3b82f6', 'pending' => '#d97706', 'cancelled' => '#ef4444'];
        $stBgs = ['confirmed' => '#ecfdf5', 'paid' => '#dbeafe', 'pending' => '#fef3c7', 'cancelled' => '#fef2f2'];
        $stLabels = ['confirmed' => '✅ Đã xác nhận', 'paid' => '⏳ Chờ duyệt', 'pending' => '💰 Chờ thanh toán', 'cancelled' => '❌ Đã hủy'];
        $stColor = $stColors[$o->trang_thai] ?? '#6b7280';
        $stBg = $stBgs[$o->trang_thai] ?? '#f3f4f6';
        $stLabel = $stLabels[$o->trang_thai] ?? $o->trang_thai;
        $orderDiscount = (float)($o->discount_amount ?? $o->giam_gia ?? 0);
    @endphp
    <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:16px;transition:var(--transition)" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow='none'">
        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;background:#f9fafb;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:8px">
            <div style="display:flex;align-items:center;gap:12px">
                <a href="{{ $centerBase }}/thanh-toan/{{ $o->id }}" style="font-weight:700;font-size:14px;color:var(--primary)">{{ $o->order_code }}</a>
                <span style="font-size:12px;color:var(--text-light)">{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}</span>
                @if($o->phuong_thuc && $o->phuong_thuc !== 'bank_transfer')
                <span style="padding:2px 8px;border-radius:6px;font-size:10px;font-weight:600;background:#f3f4f6;color:var(--text-muted);text-transform:uppercase">{{ $o->phuong_thuc }}</span>
                @endif
            </div>
            <div style="display:flex;align-items:center;gap:12px">
                <span style="padding:4px 14px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $stBg }};color:{{ $stColor }}">{{ $stLabel }}</span>
                <div style="text-align:right">
                    @if($orderDiscount > 0)
                        <div style="font-size:11px;color:var(--text-muted);text-decoration:line-through">{{ number_format($o->tong_tien ?? 0) }}₫</div>
                    @endif
                    <span style="font-size:16px;font-weight:800">{{ $o->thanh_toan > 0 ? number_format($o->thanh_toan).'₫' : 'Miễn phí' }}</span>
                </div>
            </div>
        </div>
        {{-- Items --}}
        <div style="padding:12px 20px">
            @foreach($o->items as $item)
            <div style="display:flex;align-items:center;gap:10px;padding:8px 0;{{ !$loop->last ? 'border-bottom:1px solid #f3f4f6' : '' }};font-size:13px">
                <i class="fa-solid fa-book" style="color:var(--primary-light)"></i>
                <span style="flex:1;font-weight:500">{{ $item->ten_khoa_hoc }}</span>
                <span style="color:var(--text-muted)">× {{ $item->so_luong }}</span>
                <span style="font-weight:600;min-width:100px;text-align:right">{{ $item->thanh_tien > 0 ? number_format($item->thanh_tien).'₫' : 'Free' }}</span>
            </div>
            @endforeach
        </div>
        @if($orderDiscount > 0 || !empty($o->coupon_code))
        <div style="padding:10px 20px;background:#f0fdf4;border-top:1px solid #dcfce7;display:flex;justify-content:flex-end;gap:18px;flex-wrap:wrap;font-size:13px;color:#047857">
            @if(!empty($o->coupon_code))
                <span><i class="fa-solid fa-ticket"></i> Mã giảm giá: <strong>{{ $o->coupon_code }}</strong></span>
            @endif
            @if($orderDiscount > 0)
                <span>Đã giảm: <strong>-{{ number_format($orderDiscount) }}₫</strong></span>
            @endif
        </div>
        @endif
        {{-- Actions --}}
        <div style="padding:0 20px 14px;display:flex;justify-content:flex-end;gap:8px">
            @if($o->trang_thai === 'pending')
            <a href="{{ $centerBase }}/thanh-toan/{{ $o->id }}" class="btn-solid" style="font-size:12px;padding:8px 18px;border-radius:var(--radius-sm)">
                <i class="fa-solid fa-credit-card"></i> Thanh toán ngay
            </a>
            @else
            <a href="{{ $centerBase }}/thanh-toan/{{ $o->id }}" style="font-size:12px;padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text-muted);display:inline-flex;align-items:center;gap:4px;transition:.2s" onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
                <i class="fa-solid fa-eye"></i> Xem chi tiết
            </a>
            @endif
        </div>
    </div>
    @empty
    <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:64px 24px;text-align:center">
        <div style="width:72px;height:72px;margin:0 auto 16px;background:linear-gradient(135deg,var(--primary)15,var(--primary)30);border-radius:50%;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-box-open" style="font-size:28px;color:var(--primary)"></i>
        </div>
        <h2 style="font-size:20px;font-weight:800;margin:0 0 8px">Chưa có đơn hàng nào</h2>
        <p style="font-size:14px;color:var(--text-muted);max-width:360px;margin:0 auto 24px">Hãy khám phá các khóa học chất lượng và bắt đầu hành trình học tập!</p>
        <a href="{{ $centerBase }}/khoa-hoc" class="btn-solid" style="padding:12px 28px;font-size:14px;border-radius:var(--radius-sm)">
            <i class="fa-solid fa-search"></i> Tìm khóa học
        </a>
    </div>
    @endforelse
</div>

@section('styles')
<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:repeat(4"] { grid-template-columns:repeat(2,1fr) !important; }
}
@media(max-width:480px) {
    div[style*="grid-template-columns:repeat(2"] { grid-template-columns:1fr !important; }
}
</style>
@endsection
@stop
