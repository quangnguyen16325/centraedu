@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;margin-bottom:12px}
.ctr-card h4{font-size:15px;font-weight:600;color:#1e293b;margin:0 0 12px;border-bottom:1px solid #f1f5f9;padding-bottom:8px}
.ctr-lesson{display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-radius:8px;border:1px solid #f1f5f9;margin-bottom:6px}
.ctr-lesson:hover{border-color:#fcd34d;background:#fffbeb}
</style>

<div class="col-md-10 col-md-offset-1">
    <x-center.page-header
        :title="'Nội dung buổi học · ' . $lhp->ten_lop"
        description="Ghi nhận nội dung đã dạy."
        icon="fa-book"
        :action-url="route('ad.center.lhp.show', $lhp->id)"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @if(session('flash_message'))
    <div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>
    @endif

    {{-- Add content --}}
    <div class="ctr-card">
        <h4><i class="fa fa-plus-circle"></i> Thêm nội dung</h4>
        <form action="/admincp/center/noi-dung/{{ $lhp->id }}/them" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Ngày dạy</label>
                        <input type="date" name="ngay_day" class="form-control" style="border-radius:8px" value="{{ now()->toDateString() }}">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Nội dung</label>
                        <input type="text" name="noidung" class="form-control" style="border-radius:8px" placeholder="Mô tả nội dung buổi học" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Chương trong đề cương</label>
                        <select name="hocphan_noidung_id" class="form-control" style="border-radius:8px">
                            <option value="">-- (Tuỳ chọn) --</option>
                            @foreach($syllabus as $s)
                            <option value="{{ $s->id }}">{{ $s->buoi ?? $s->stt }}. {{ $s->noidung_chuong }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="ghi_chu" class="form-control" rows="2" style="border-radius:8px" placeholder="Ghi chú thêm..."></textarea>
            </div>
            <button type="submit" class="btn btn-warning" style="border-radius:8px"><i class="fa fa-plus"></i> Thêm</button>
        </form>
    </div>

    {{-- Content list --}}
    <div class="ctr-card">
        <h4><i class="fa fa-list-ol"></i> Đã ghi nhận ({{ count($contents) }} buổi)</h4>
        @forelse($contents as $c)
        <div class="ctr-lesson">
            <div>
                <span style="color:#d97706;font-weight:500;font-size:12px">
                    @if($c->ngay_day) {{ \Carbon\Carbon::parse($c->ngay_day)->format('d/m/Y') }} @else — @endif
                </span>
                <span style="margin-left:8px;font-weight:500">{{ $c->noidung }}</span>
                @if($c->noidung_chuong)
                <span style="font-size:11px;color:#94a3b8;margin-left:6px">({{ $c->noidung_chuong }})</span>
                @endif
                @if($c->ghi_chu)
                <div style="font-size:11px;color:#64748b;margin-top:2px">{{ $c->ghi_chu }}</div>
                @endif
            </div>
            <button class="btn btn-xs btn-danger" style="border-radius:6px" onclick="if(confirm('Xoá?')) $.post('/admincp/center/noi-dung/{{ $c->id }}/xoa', {_token:'{{ csrf_token() }}'}, function(){location.reload()})"><i class="fa fa-trash"></i></button>
        </div>
        @empty
        <div style="text-align:center;padding:30px;color:#94a3b8">Chưa có nội dung buổi nào</div>
        @endforelse
    </div>
</div>
@stop
