@extends("trungtam.center_sv_master")
@section("page_title", "Yêu thích")
@section("content")
<style>
.wl-header{background:linear-gradient(135deg,#ec4899,#f43f5e);border-radius:16px;padding:28px 32px;color:#fff;margin-bottom:24px;position:relative;overflow:hidden}
.wl-header::before{content:'';position:absolute;top:-40px;right:-20px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.08)}
.wl-header::after{content:'';position:absolute;bottom:-50px;left:30%;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.05)}
.wl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
.wl-card{background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;overflow:hidden;transition:all .3s;position:relative}
.wl-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08);border-color:#f9a8d4}
.wl-thumb{height:140px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.wl-thumb img{width:100%;height:100%;object-fit:cover}
.wl-remove{position:absolute;top:10px;right:10px;width:36px;height:36px;border-radius:50%;background:rgba(0,0,0,.5);backdrop-filter:blur(4px);border:none;color:#fff;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;z-index:2}
.wl-remove:hover{background:#ef4444;transform:scale(1.1)}
.wl-body{padding:16px 20px 20px}
.wl-title{font-size:15px;font-weight:700;color:#1e293b;margin-bottom:6px;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.wl-program{font-size:12px;color:#8b5cf6;background:#ede9fe;padding:2px 10px;border-radius:6px;display:inline-block;margin-bottom:8px;font-weight:500}
.wl-rating{display:flex;align-items:center;gap:6px;font-size:12px;color:#f59e0b;margin-bottom:10px}
.wl-rating .stars{letter-spacing:1px}
.wl-rating .count{color:#94a3b8}
.wl-price{font-size:18px;font-weight:800;color:#1e293b}
.wl-price .free{color:#10b981}
.wl-actions{display:flex;gap:8px;margin-top:14px}
.wl-btn{padding:8px 18px;border-radius:10px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .2s;border:none;font-family:inherit}
.wl-btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 2px 8px rgba(59,130,246,.2)}
.wl-btn-primary:hover{box-shadow:0 4px 16px rgba(59,130,246,.35);transform:translateY(-1px);color:#fff;text-decoration:none}
.wl-btn-outline{background:#fff;color:#64748b;border:2px solid #e2e8f0}
.wl-btn-outline:hover{border-color:#f9a8d4;color:#ec4899}
.wl-empty{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:80px 40px;text-align:center}
.wl-empty i{font-size:56px;color:#f9a8d4;display:block;margin-bottom:16px}
</style>

<div class="wl-header">
    <div style="position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
        <div>
            <h3 style="margin:0 0 4px;font-size:20px;font-weight:800">❤️ Khóa học yêu thích</h3>
            <p style="margin:0;opacity:.7;font-size:13px">{{ count($courses) }} khóa học bạn đã lưu</p>
        </div>
        <a href="{{ config('app.is_center') ? '/' : '/center' }}" style="padding:10px 22px;background:rgba(255,255,255,.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2);border-radius:10px;color:#fff;font-weight:600;font-size:13px;text-decoration:none;transition:all .2s"
           onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
            <i class="fa fa-plus-circle"></i> Khám phá thêm
        </a>
    </div>
</div>

@if($courses->isEmpty())
<div class="wl-empty">
    <i class="fa fa-heart-o"></i>
    <h4 style="color:#475569;font-weight:700;margin-bottom:6px">Chưa có khóa học yêu thích</h4>
    <p style="color:#94a3b8;font-size:14px;margin-bottom:16px">Lưu các khóa học bạn quan tâm để xem lại sau</p>
    <a href="{{ config('app.is_center') ? '/' : '/center' }}" class="wl-btn wl-btn-primary" style="padding:12px 28px;font-size:14px">
        <i class="fa fa-compass"></i> Khám phá khóa học
    </a>
</div>
@else
<div class="wl-grid">
    @foreach($courses as $c)
    @php
        $gradients = ['#6366f1,#818cf8','#ec4899,#f472b6','#10b981,#34d399','#f59e0b,#fbbf24','#3b82f6,#60a5fa','#8b5cf6,#a78bfa'];
        $g = $gradients[$loop->index % count($gradients)];
    @endphp
    <div class="wl-card" id="wl-card-{{ $c->id }}">
        <div class="wl-thumb" style="background:linear-gradient(135deg,{{ $g }})">
            @if(!empty($c->thumbnail_url))
                <img src="{{ $c->thumbnail_url }}" alt="{{ $c->ten }}">
            @else
                <i class="fa fa-graduation-cap" style="font-size:36px;color:rgba(255,255,255,.3)"></i>
            @endif
            <button class="wl-remove" onclick="removeWishlist({{ $c->id }}, this)" title="Bỏ yêu thích">
                <i class="fa fa-heart"></i>
            </button>
        </div>
        <div class="wl-body">
            @if($c->program_name)
            <span class="wl-program">{{ $c->program_name }}</span>
            @endif
            <div class="wl-title">{{ $c->ten }}</div>

            @if($c->avg_rating > 0)
            <div class="wl-rating">
                <strong style="color:#1e293b">{{ $c->avg_rating }}</strong>
                <span class="stars">
                    @for($s=1; $s<=5; $s++)
                        <i class="fa {{ $s <= round($c->avg_rating) ? 'fa-star' : ($s - $c->avg_rating <= 0.5 ? 'fa-star-half-o' : 'fa-star-o') }}"></i>
                    @endfor
                </span>
                <span class="count">({{ $c->review_count }})</span>
            </div>
            @endif

            <div class="wl-price">
                @if(($c->hoc_phi ?? 0) > 0)
                    {{ number_format($c->hoc_phi) }}₫
                @else
                    <span class="free">Miễn phí</span>
                @endif
            </div>

            <div class="wl-actions">
                <a href="{{ $hvBase }}/khoa-hoc/{{ $c->id }}" class="wl-btn wl-btn-primary">
                    <i class="fa fa-eye"></i> Xem chi tiết
                </a>
                <button class="wl-btn wl-btn-outline" onclick="removeWishlist({{ $c->id }}, this)">
                    <i class="fa fa-trash"></i> Bỏ
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<script>
function removeWishlist(khoaHocId, el) {
    if (!confirm('Bỏ khóa học này khỏi danh sách yêu thích?')) return;
    $.post('{{ $hvBase }}/wishlist-toggle', {
        _token: '{{ csrf_token() }}',
        khoa_hoc_id: khoaHocId
    }, function(res) {
        if (res.ok) {
            var card = document.getElementById('wl-card-' + khoaHocId);
            if (card) {
                card.style.transition = 'all .4s';
                card.style.opacity = '0';
                card.style.transform = 'scale(.9)';
                setTimeout(function() { card.remove(); }, 400);
            }
        }
    });
}
</script>
@endsection
