{{-- Upload proof / confirm payment partial --}}
@php $centerBase = config('app.is_center') ? '' : '/center'; @endphp
<div style="padding:16px;border-top:1px solid var(--border)">
    <h4 style="font-size:13px;font-weight:600;margin-bottom:10px;display:flex;align-items:center;gap:6px">
        <i class="fa-solid fa-check-circle" style="color:#22c55e"></i> Xác nhận đã thanh toán
    </h4>
    <form method="POST" action="{{ $centerBase }}/thanh-toan/upload/{{ $order->id }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="phuong_thuc" value="{{ $method }}">
        <div style="margin-bottom:10px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;color:var(--text)">Mã giao dịch</label>
            <input type="text" name="bank_ref" placeholder="VD: FT26101234567 / Mã giao dịch MoMo"
                   style="width:100%;height:38px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 12px;font-size:13px;outline:none;box-sizing:border-box;transition:.2s"
                   onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">
        </div>
        <div style="margin-bottom:12px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px;color:var(--text)">Hoặc ảnh chụp chứng từ</label>
            <input type="file" name="payment_proof" accept="image/*" style="width:100%;font-size:12px;color:var(--text-muted)">
        </div>
        <button type="submit" class="btn-solid" style="width:100%;justify-content:center;padding:10px;font-size:13px;border-radius:var(--radius-sm)">
            <i class="fa-solid fa-paper-plane"></i> Xác nhận đã thanh toán
        </button>
        <p style="font-size:10px;color:var(--text-light);margin-top:8px;text-align:center">
            Nhập mã giao dịch hoặc tải lên ảnh chứng từ để chúng tôi xác nhận nhanh hơn
        </p>
    </form>
</div>
