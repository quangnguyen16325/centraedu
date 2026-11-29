@extends('center.frontend_master')
@section('title', $lhp->ten_lop . ' — Center')
@section('content')
{{-- Hero --}}
<section style="background:linear-gradient(135deg,#7c3aed,#a78bfa);padding:40px 24px;color:#fff">
    <div class="container">
        @if($lhp->khoa_name)
        <a href="{{ $centerBase }}/khoa-hoc/{{ $lhp->khoa_hoc_id }}" style="color:rgba(255,255,255,.6);font-size:13px;display:inline-block;margin-bottom:10px"><i class="fa fa-arrow-left"></i> {{ $lhp->khoa_name }}</a>
        @endif
        <h1 style="font-size:28px;font-weight:700;margin-bottom:8px">{{ $lhp->ten_lop }}</h1>
        <div class="flex gap-2 items-center flex-wrap" style="font-size:13px;opacity:.85">
            @if($lhp->program_name)<span><i class="fa fa-bookmark"></i> {{ $lhp->program_name }}</span><span style="opacity:.4">|</span>@endif
            @if($lhp->gv_name)<span><i class="fa fa-user"></i> GV: {{ $lhp->gv_name }}</span><span style="opacity:.4">|</span>@endif
            @if($lhp->phong)<span><i class="fa fa-map-marker"></i> {{ $lhp->phong }}</span>@endif
        </div>
    </div>
</section>

<section class="section" style="padding-top:24px">
    <div class="container" style="display:grid;grid-template-columns:1fr 320px;gap:32px">
        {{-- Main --}}
        <div>
            {{-- Stats row --}}
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:28px">
                <div class="card" style="padding:16px;text-align:center">
                    <div style="font-size:24px;font-weight:800;color:var(--primary)">{{ count($students) }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Học viên</div>
                </div>
                <div class="card" style="padding:16px;text-align:center">
                    <div style="font-size:24px;font-weight:800;color:#10b981">{{ $sessions->count() }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Buổi học</div>
                </div>
                <div class="card" style="padding:16px;text-align:center">
                    <div style="font-size:24px;font-weight:800;color:var(--accent)">{{ $attendRate }}%</div>
                    <div style="font-size:12px;color:var(--text-muted)">Tỷ lệ đi học</div>
                </div>
                <div class="card" style="padding:16px;text-align:center">
                    <div style="font-size:24px;font-weight:800;color:#ef4444">{{ $quizzes->count() }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">Bài kiểm tra</div>
                </div>
            </div>

            {{-- Sessions timeline --}}
            <h3 style="font-size:18px;font-weight:600;margin-bottom:16px">📅 Lịch trình buổi học</h3>
            <div style="position:relative;padding-left:32px">
                <div style="position:absolute;left:11px;top:0;bottom:0;width:2px;background:var(--border)"></div>
                @foreach($sessions as $s)
                @php
                    $isCompleted = $s->trang_thai == 'completed';
                    $dotColor = $isCompleted ? '#10b981' : '#94a3b8';
                @endphp
                <div style="position:relative;margin-bottom:16px">
                    <div style="position:absolute;left:-28px;top:4px;width:12px;height:12px;border-radius:50%;background:{{ $dotColor }};border:2px solid #fff;box-shadow:0 0 0 2px {{ $dotColor }}30"></div>
                    <div class="card" style="padding:14px 18px;{{ !$isCompleted ? 'opacity:.6' : '' }}">
                        <div class="flex justify-between items-center">
                            <div>
                                <span style="font-size:12px;font-weight:700;color:var(--primary)">Buổi {{ $s->buoi_so }}</span>
                                <span style="font-size:14px;font-weight:500;margin-left:8px">{{ $s->tieu_de }}</span>
                            </div>
                            <div class="flex gap-2 items-center">
                                @if($s->ngay_hoc)
                                <span style="font-size:12px;color:var(--text-light)"><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($s->ngay_hoc)->format('d/m') }}</span>
                                @endif
                                <span class="badge {{ $isCompleted ? 'badge-success' : 'badge-muted' }}">{{ $isCompleted ? '✅' : '⏳' }}</span>
                            </div>
                        </div>
                        @if($s->gio_bat_dau)
                        <div style="font-size:12px;color:var(--text-light);margin-top:4px"><i class="fa fa-clock-o"></i> {{ $s->gio_bat_dau }} — {{ $s->gio_ket_thuc }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Sidebar --}}
        <div>
            {{-- Schedule card --}}
            @if($lhp->lich_hoc)
            <div class="card" style="padding:20px;margin-bottom:16px">
                <h4 style="font-size:15px;font-weight:600;margin-bottom:10px"><i class="fa fa-clock-o" style="color:var(--primary)"></i> Lịch học</h4>
                @php $lich = json_decode($lhp->lich_hoc, true) ?: []; @endphp
                @foreach($lich as $l)
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:13px">
                    <span style="font-weight:600">{{ $l['thu'] }}</span>
                    <span style="color:var(--text-muted)">{{ $l['gio_bat_dau'] ?? '' }} — {{ $l['gio_ket_thuc'] ?? '' }}</span>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Quizzes --}}
            <div class="card" style="padding:20px;margin-bottom:16px">
                <h4 style="font-size:15px;font-weight:600;margin-bottom:12px"><i class="fa fa-pencil-square" style="color:var(--accent)"></i> Bài kiểm tra</h4>
                @if($quizzes->isEmpty())
                <p style="font-size:13px;color:var(--text-muted)">Chưa có bài kiểm tra.</p>
                @else
                @foreach($quizzes as $q)
                <div style="padding:8px 0;border-bottom:1px solid var(--border);font-size:13px">
                    <div class="flex justify-between items-center">
                        <span style="font-weight:500">{{ $q->tieu_de }}</span>
                        <span class="badge {{ $q->loai=='final'?'badge-warning':($q->loai=='midterm'?'badge-primary':'badge-muted') }}" style="font-size:10px">{{ strtoupper($q->loai) }}</span>
                    </div>
                    <div class="flex justify-between" style="margin-top:4px;color:var(--text-light)">
                        <span>⏱ {{ $q->thoi_gian_phut }} phút</span>
                        @if($q->avg_score)
                        <span>TB: <b style="color:{{ $q->avg_score >= 7 ? '#10b981' : ($q->avg_score >= 5 ? '#f59e0b' : '#ef4444') }}">{{ number_format($q->avg_score,1) }}</b></span>
                        @endif
                    </div>
                </div>
                @endforeach
                @endif
            </div>

            {{-- Student list preview --}}
            <div class="card" style="padding:20px">
                <h4 style="font-size:15px;font-weight:600;margin-bottom:10px"><i class="fa fa-users" style="color:#10b981"></i> Học viên ({{ count($students) }})</h4>
                @foreach($students->take(8) as $sv)
                <div style="display:flex;align-items:center;gap:8px;padding:5px 0;border-bottom:1px solid var(--border)">
                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700">{{ mb_substr($sv->ten ?? 'H', 0, 1) }}</div>
                    <div>
                        <div style="font-size:13px;font-weight:500">{{ $sv->hodem }} {{ $sv->ten }}</div>
                        <div style="font-size:11px;color:var(--text-light)">{{ $sv->masv }}</div>
                    </div>
                </div>
                @endforeach
                @if(count($students) > 8)
                <div style="text-align:center;margin-top:8px;font-size:12px;color:var(--text-light)">+ {{ count($students) - 8 }} học viên khác</div>
                @endif
            </div>
        </div>
    </div>
</section>

@section('styles')
<style>
@media(max-width:768px){
    .container[style*="grid-template-columns:1fr 320px"]{grid-template-columns:1fr!important}
    div[style*="grid-template-columns:repeat(4"]{grid-template-columns:repeat(2,1fr)!important}
}
</style>
@endsection
@stop
