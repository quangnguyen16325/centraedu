@extends("trungtam.center_sv_master")
@section("page_title", "Khảo sát")
@section("content")
<style>
:root {--primary: #4f46e5;--primary-light: #818cf8;--primary-dark: #4338ca;--success: #10b981;--warning: #f59e0b;--danger: #ef4444;--text-main: #1e293b;--text-muted: #64748b;--bg-main: #f8fafc;}
.ks-container { max-width: 1200px; margin: 0 auto; }
.hero-banner {background: linear-gradient(135deg, var(--primary), #4338ca);border-radius: 20px;padding: 32px;color: #fff;margin-bottom: 30px;display: flex;justify-content: space-between;align-items: center;box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);position: relative;overflow: hidden;}
.hero-banner::after {content: ''; position: absolute; right: -50px; bottom: -50px;width: 200px; height: 200px; background: rgba(255,255,255,0.05);border-radius: 50%;}
.hero-title { font-size: 26px; font-weight: 800; margin: 0 0 8px; letter-spacing: -0.5px; }
.hero-subtitle { font-size: 14px; opacity: 0.85; margin: 0; display: flex; align-items: center; gap: 8px; }
.ks-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
.ks-card {background: #fff; border-radius: 18px; border: 1px solid #e2e8f0;padding: 24px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);display: flex; flex-direction: column; height: 100%;}
.ks-card:hover {border-color: var(--primary-light);box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 10px 10px -5px rgba(0,0,0,0.02);transform: translateY(-4px);}
.ks-card-title { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; line-height: 1.4; }
.ks-card-meta { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; flex: 1; }
.ks-card-item { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 10px; }
.ks-card-item i { color: var(--primary); width: 14px; text-align: center; }
.ctr-badge { padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; white-space: nowrap; }
.ctr-badge-done { background: #dcfce7; color: #15803d; }
.ctr-badge-pending { background: #eff6ff; color: #1d4ed8; }
.btn-start {background: var(--primary); color: #fff; border: none; border-radius: 12px;padding: 10px 20px; font-weight: 700; font-size: 14px;display: flex; align-items: center; justify-content: center; gap: 8px;transition: all 0.2s; text-decoration: none; width: 100%; margin-top: 16px;}
.btn-start:hover { background: #4338ca; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); color: #fff; text-decoration: none; }
.btn-done {background: #f1f5f9; color: #64748b; cursor: default;}
.btn-done:hover { background: #f1f5f9; transform: none; box-shadow: none; color: #64748b; }
</style>

<div class="ks-container">
    <div class="hero-banner">
        <div>
            <h1 class="hero-title">Khảo sát</h1>
            <p class="hero-subtitle"><i class="fa fa-clipboard"></i> Đóng góp ý kiến giúp trung tâm cải thiện chất lượng đào tạo</p>
        </div>
        <div style="text-align:right">
            <div style="font-size:32px; font-weight:900; line-height:1">{{ $surveys->where('da_lam', false)->count() }}</div>
            <div style="font-size:12px; opacity:0.8; font-weight:600">CHỜ PHẢN HỒI</div>
        </div>
    </div>

    @if(session('error'))
        <div style="background:#fee2e2; color:#b91c1c; border-radius:12px; padding:12px 20px; margin-bottom:24px; font-size:14px; border:1px solid #fecaca">
            <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div style="background:#dcfce7; color:#15803d; border-radius:12px; padding:12px 20px; margin-bottom:24px; font-size:14px; border:1px solid #bbf7d0">
            <i class="fa fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($surveys->isEmpty())
        <div style="background:#fff; border-radius:20px; padding:80px; text-align:center; border:1px solid #e2e8f0">
            <div style="width:80px; height:80px; background:#f8fafc; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:20px">
                <i class="fa fa-clipboard" style="font-size:32px; color:#cbd5e1"></i>
            </div>
            <h4 style="color:#1e293b; font-weight:700">Hiện chưa có khảo sát nào</h4>
            <p style="color:#64748b; font-size:14px">Khi trung tâm mở khảo sát mới, bạn sẽ thấy ở đây.</p>
        </div>
    @else
        <div class="ks-grid">
            @foreach($surveys as $s)
                <div class="ks-card">
                    <h4 class="ks-card-title">{{ $s->ten }}</h4>
                    <div class="ks-card-meta">
                        <div class="ks-card-item"><i class="fa fa-graduation-cap"></i> {{ $s->ten_ct ?? 'Khảo sát chung' }}</div>
                        <div class="ks-card-item"><i class="fa fa-list-ul"></i> {{ $s->so_cau }} câu hỏi</div>
                        @if($s->ngay_ket_thuc_formatted)
                            <div class="ks-card-item"><i class="fa fa-calendar-times-o"></i> Hạn phản hồi: {{ $s->ngay_ket_thuc_formatted }}</div>
                        @endif
                    </div>
                    <div style="border-top:1px solid #f1f5f9; padding-top:16px">
                        @if($s->da_lam)
                            <span class="ctr-badge ctr-badge-done"><i class="fa fa-check"></i> Đã phản hồi</span>
                        @else
                            <span class="ctr-badge ctr-badge-pending">Chưa phản hồi</span>
                        @endif
                    </div>
                    @if($s->da_lam)
                        <span class="btn-start btn-done"><i class="fa fa-check-circle"></i> Cảm ơn bạn đã phản hồi</span>
                    @else
                        <a href="{{ $hvBase }}/khao-sat/{{ $s->id }}" class="btn-start">
                            <i class="fa fa-pencil"></i> Làm khảo sát
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
