@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-detail-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .03);
    font-family: Inter, system-ui, -apple-system, sans-serif;
}
.ctr-detail-card h4 {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 16px;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ctr-hp-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-bottom: 1px solid #f8fafc;
    transition: background .15s;
    min-width: 0;
}
.ctr-hp-row:hover { background: #f8fafc }
.ctr-hp-row:last-child { border-bottom: none }
.ctr-hp-row>div:first-child { flex: 1 1 0; min-width: 0; overflow-wrap: anywhere }
.ctr-hp-row>div:last-child { flex: 0 0 auto }
.ctr-cdr-row {
    padding: 10px 14px;
    border-left: 3px solid #7c3aed;
    margin-bottom: 8px;
    background: #f8fafc;
    border-radius: 0 8px 8px 0;
    min-width: 0;
    overflow-wrap: anywhere;
}
@media(max-width: 767.98px) {
    .col-md-10.col-md-offset-1 { width: 100%!important; margin-left: 0!important; float: none!important }
    .ctr-hp-row { flex-wrap: wrap }
}
@media(max-width: 480px) {
    .ctr-detail-card { padding: 16px!important }
}
.ctr-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600 }
.ctr-badge-active { background: #d1fae5; color: #065f46 }
.ctr-badge-draft { background: #fef3c7; color: #92400e }
.ctr-badge-archived { background: #e2e8f0; color: #475569 }
.ctr-stat {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, .15);
    padding: 7px 14px;
    border-radius: 10px;
    margin-right: 8px;
    font-size: 12px;
    font-weight: 700;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255, 255, 255, .2);
    color: #fff;
}
</style>

<div class="col-md-10 col-md-offset-1 program-show-page">
    @if(session('flash_message'))
    <div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>
    @endif

    <x-center.page-header
        :title="$program->ten"
        :description="$program->trang_thai == 'active' ? 'Hoạt động' : ($program->trang_thai == 'draft' ? 'Nháp' : 'Lưu trữ')"
        icon="fa-graduation-cap"
        :badge="$program->trang_thai == 'active' ? 'Hoạt động' : ($program->trang_thai == 'draft' ? 'Nháp' : 'Lưu trữ')"
    >
        <x-slot name="actions">
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}/sua?return_to=detail" class="center-page-header-btn">
                <i class="fa fa-edit" aria-hidden="true"></i>
                <span>Sửa</span>
            </a>
            <a href="/admincp/center/chuong-trinh" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Quay lại</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <div class="pg-summary-stats">
        <div class="pg-summary-stat"><span class="pg-summary-icon"><i class="fa fa-book"></i></span><span><strong>{{ $program->hocphan_count }}</strong><small>Học phần</small></span></div>
        <div class="pg-summary-stat"><span class="pg-summary-icon pg-summary-icon--success"><i class="fa fa-check-circle"></i></span><span><strong>{{ $program->cdr_count }}</strong><small>Chuẩn đầu ra</small></span></div>
        <div class="pg-summary-stat"><span class="pg-summary-icon pg-summary-icon--warning"><i class="fa fa-users"></i></span><span><strong>{{ $program->lop_count }}</strong><small>Lớp học</small></span></div>
    </div>

    {{-- Mô tả --}}
    @if($program->mota)
    <div class="ctr-detail-card">
        <h4><i class="fa fa-info-circle"></i> Mô tả</h4>
        <div style="color:#475569;font-size:14px;line-height:1.6">{!! nl2br(e($program->mota)) !!}</div>
    </div>
    @endif

    {{-- Học phần --}}
    <div class="ctr-detail-card" id="hocphan-section">
        <h4>
            <i class="fa fa-list-ol"></i> Danh sách học phần
            <button class="btn btn-xs btn-primary pull-right" style="border-radius:6px" data-toggle="modal" data-target="#addHocPhanModal">
                <i class="fa fa-plus"></i> Thêm
            </button>
        </h4>
        @forelse($hocphans as $hp)
        <div class="ctr-hp-row" data-id="{{ $hp->id_hocphan }}">
            <div>
                <i class="fa fa-bars" style="color:#cbd5e1;cursor:move;margin-right:8px"></i>
                <strong style="color:#6366f1">{{ $hp->mahocphan }}</strong>
                <span style="margin-left:8px">{{ $hp->tenhocphan }}</span>
                <span style="color:#94a3b8;margin-left:8px">{{ $hp->soTC }} TC</span>
                @if(!$hp->bat_buoc)
                <span style="color:#f59e0b;font-size:11px;margin-left:4px">(Tự chọn)</span>
                @endif
            </div>
            <div>
                <a href="javascript:void(0)" class="btn btn-xs btn-danger" style="border-radius:6px"
                   onclick="removeHocPhan({{ $program->id }}, {{ $hp->id_hocphan }})">
                    <i class="fa fa-trash"></i>
                </a>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:30px;color:#94a3b8">
            <i class="fa fa-book" style="font-size:24px;display:block;margin-bottom:8px"></i>
            Chưa có học phần nào
        </div>
        @endforelse
    </div>

    {{-- Chuẩn đầu ra --}}
    <div class="ctr-detail-card" id="cdr-section">
        <h4>
            <i class="fa fa-check-square-o"></i> Chuẩn đầu ra
            <button class="btn btn-xs btn-primary pull-right" style="border-radius:6px" data-toggle="modal" data-target="#addCdrModal">
                <i class="fa fa-plus"></i> Thêm
            </button>
        </h4>
        @forelse($cdrs as $cdr)
        <div class="ctr-cdr-row">
            <strong style="color:#6366f1">{{ $cdr->ten_cdr }}</strong>
            <span style="margin-left:8px;color:#475569">{{ $cdr->noidung }}</span>
            <a href="javascript:void(0)" class="btn btn-xs btn-danger pull-right" style="border-radius:6px"
               onclick="deleteCdr({{ $cdr->id }})">
                <i class="fa fa-trash"></i>
            </a>
        </div>
        @empty
        <div style="text-align:center;padding:30px;color:#94a3b8">Chưa có chuẩn đầu ra</div>
        @endforelse
    </div>
</div>

{{-- Modal thêm học phần --}}
<div class="modal fade" id="addHocPhanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Thêm học phần</h4>
            </div>
            <div class="modal-body">
                <select id="hocphan-select" class="form-control" style="border-radius:8px">
                    <option value="">-- Chọn học phần --</option>
                </select>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                <button class="btn btn-primary" style="border-radius:8px" onclick="addHocPhan({{ $program->id }})">Thêm</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal thêm CDR --}}
<div class="modal fade" id="addCdrModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Thêm chuẩn đầu ra</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Ký hiệu</label>
                    <input type="text" id="cdr-ten" class="form-control" placeholder="CLO1, CLO2..." style="border-radius:8px">
                </div>
                <div class="form-group">
                    <label>Nội dung</label>
                    <textarea id="cdr-noidung" class="form-control" rows="3" style="border-radius:8px"></textarea>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                <button class="btn btn-primary" style="border-radius:8px" onclick="addCdr({{ $program->id }})">Thêm</button>
            </div>
        </div>
    </div>
</div>

<script>
// Load học phần list into modal
$.getJSON('/admincp/center/api/hocphan-list', function(data) {
    const sel = $('#hocphan-select');
    data.forEach(function(hp) {
        sel.append('<option value="'+hp.id+'">'+hp.mahocphan+' — '+hp.tenhocphan+' ('+hp.soTC+' TC)</option>');
    });
});

function addHocPhan(programId) {
    const hpId = $('#hocphan-select').val();
    if (!hpId) return alert('Chọn học phần');
    $.post('/admincp/center/chuong-trinh/'+programId+'/add-hocphan', {
        _token: '{{ csrf_token() }}', id_hocphan: hpId
    }, function() { location.reload(); });
}

function removeHocPhan(programId, hpId) {
    if (!confirm('Xoá học phần khỏi chương trình?')) return;
    $.post('/admincp/center/chuong-trinh/'+programId+'/remove-hocphan', {
        _token: '{{ csrf_token() }}', id_hocphan: hpId
    }, function() { location.reload(); });
}

function addCdr(programId) {
    const ten = $('#cdr-ten').val(), nd = $('#cdr-noidung').val();
    if (!ten || !nd) return alert('Nhập đầy đủ');
    $.post('/admincp/center/chuong-trinh/'+programId+'/add-cdr', {
        _token: '{{ csrf_token() }}', ten_cdr: ten, noidung: nd
    }, function() { location.reload(); });
}

function deleteCdr(id) {
    if (!confirm('Xoá chuẩn đầu ra?')) return;
    $.post('/admincp/center/cdr/'+id+'/delete', {_token: '{{ csrf_token() }}'}, function() { location.reload(); });
}
</script>
@stop
