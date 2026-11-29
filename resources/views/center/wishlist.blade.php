@extends('center.frontend_master')
@section('title', 'Yêu thích — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php $centerBase = config('app.is_center') ? '' : '/center'; @endphp
<div class="container-ud" style="padding-top:32px;padding-bottom:48px;min-height:60vh">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
        <h1 style="font-size:28px;font-weight:800;margin:0"><i class="fas fa-heart" style="color:#ef4444;margin-right:8px"></i>Yêu thích <span style="font-size:16px;font-weight:400;color:var(--text-muted)">({{ count($courses) }} khóa học)</span></h1>
        <a href="{{ $centerBase }}/khoa-hoc" style="font-size:14px;color:var(--primary);font-weight:600"><i class="fa-solid fa-arrow-left"></i> Khám phá thêm</a>
    </div>

    @if(count($courses) == 0)
    <div style="text-align:center;padding:80px 20px">
        <div style="font-size:64px;margin-bottom:16px">💜</div>
        <h3 style="font-weight:700;margin-bottom:8px">Chưa có khóa học yêu thích</h3>
        <p style="color:var(--text-muted);margin-bottom:24px">Nhấn ❤ ở trang khóa học để lưu lại</p>
        <a href="{{ $centerBase }}/khoa-hoc" class="btn-ud-primary" style="padding:12px 28px;font-size:15px">Khám phá khóa học</a>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px">
        @foreach($courses as $c)
        @php $isFree = (($c->hoc_phi ?? 0) == 0); @endphp
        <div id="wl-card-{{ $c->id }}" style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:var(--transition)" onmouseover="this.style.boxShadow='var(--shadow-lg)'" onmouseout="this.style.boxShadow='none'">
            <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" style="display:block;height:160px;background:linear-gradient(135deg,var(--primary)10,var(--primary)20);overflow:hidden;position:relative">
                @if(!empty($c->thumbnail_url))
                <img src="{{ $c->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                @else
                <div style="display:flex;align-items:center;justify-content:center;height:100%"><i class="fa-solid fa-graduation-cap" style="font-size:36px;color:var(--primary-light);opacity:.3"></i></div>
                @endif
                @if($isFree)
                <span style="position:absolute;top:10px;left:10px;background:linear-gradient(135deg,#059669,#10b981);color:#fff;font-size:10px;font-weight:700;padding:4px 10px;border-radius:6px">MIỄN PHÍ</span>
                @endif
            </a>
            <div style="padding:16px">
                <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" style="font-size:16px;font-weight:700;color:var(--text);line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $c->ten }}</a>
                @if($c->program_name)
                <div style="font-size:12px;color:var(--text-light);margin-top:4px"><i class="fa-solid fa-bookmark" style="margin-right:3px;color:var(--primary-light)"></i>{{ $c->program_name }}</div>
                @endif
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px">
                    <span style="font-size:18px;font-weight:800;color:{{ $isFree ? '#059669' : 'var(--primary)' }}">{{ $isFree ? 'Miễn phí' : ($c->hoc_phi ? number_format($c->hoc_phi).'₫' : 'Liên hệ') }}</span>
                    <div style="display:flex;gap:8px">
                        <button onclick="removeWishlist({{ $c->id }})" style="padding:6px 12px;border:1px solid #ef4444;background:#fef2f2;border-radius:8px;color:#ef4444;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s" onmouseover="this.style.background='#ef4444';this.style.color='#fff'" onmouseout="this.style.background='#fef2f2';this.style.color='#ef4444'"><i class="fas fa-heart-broken"></i> Bỏ</button>
                        @if(!$isFree)
                        <form method="POST" action="{{ $centerBase }}/gio-hang/them/{{ $c->id }}" style="display:inline-flex;margin:0">
                            @csrf
                            <button type="submit" style="padding:6px 12px;background:var(--primary);color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:4px;border:none;cursor:pointer;font-family:inherit"><i class="fa-solid fa-cart-plus"></i> Mua</button>
                        </form>
                        @else
                        <form method="POST" action="{{ $centerBase }}/khoa-hoc/{{ $c->id }}/dang-ky-mien-phi" style="display:inline-flex;margin:0">
                            @csrf
                            <button type="submit" style="padding:6px 12px;background:#059669;color:#fff;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:4px;border:none;cursor:pointer;font-family:inherit"><i class="fa-solid fa-gift"></i> Đăng ký</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

<script>
function removeWishlist(id){
    fetch('{{ $centerBase }}/wishlist/toggle', {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body:JSON.stringify({khoa_hoc_id: id})
    }).then(r=>r.json()).then(d=>{
        if(d.ok && d.action==='removed'){
            const card = document.getElementById('wl-card-'+id);
            if(card){ card.style.opacity='0'; card.style.transform='scale(0.9)'; setTimeout(()=>card.remove(), 300); }
        }
    });
}
</script>
@stop
