@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.dt-stats{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.dt-stat{flex:1;min-width:100px;background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;text-align:center}
.dt-stat .num{font-size:26px;font-weight:700;line-height:1}.dt-stat .lbl{font-size:10px;color:#64748b;margin-top:4px;text-transform:uppercase;letter-spacing:.5px}
.dt-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:14px}
.dt-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;transition:all .2s}
.dt-card:hover{border-color:#fca5a5;box-shadow:0 6px 20px rgba(220,38,38,.1);transform:translateY(-2px)}
.dt-card-accent{height:4px;width:100%}
.dt-card-accent-trac{background:linear-gradient(90deg,#3b82f6,#1d4ed8)}.dt-card-accent-tu{background:linear-gradient(90deg,#f59e0b,#d97706)}.dt-card-accent-hon{background:linear-gradient(90deg,#8b5cf6,#6d28d9)}
.dt-card-body{padding:16px 20px}
.dt-type-badge{padding:3px 10px;border-radius:8px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.3px}
.dt-type-trac{background:#dbeafe;color:#2563eb}.dt-type-tu{background:#fef3c7;color:#d97706}.dt-type-hon{background:#ede9fe;color:#7c3aed}
.dt-title{font-size:15px;font-weight:700;color:#1e293b;margin:8px 0 4px}
.dt-subject{font-size:12px;color:#6366f1;margin-bottom:10px}
.dt-info-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px}
.dt-info-item{text-align:center;padding:8px;background:#f8fafc;border-radius:8px}
.dt-info-item .val{font-size:16px;font-weight:700;color:#1e293b}
.dt-info-item .label{font-size:9px;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;margin-top:2px}
.dt-footer{padding:10px 20px;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center}
.dt-cat-badge{display:inline-flex;align-items:center;gap:4px;font-size:10px;background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:6px;font-weight:600}
.dt-status-badge{display:inline-flex;align-items:center;gap:4px;font-size:10px;padding:2px 8px;border-radius:6px;font-weight:600}

.wz-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;align-items:flex-start;justify-content:center;overflow-y:auto;backdrop-filter:blur(3px);padding:30px 20px}
.wz-panel{background:#fff;border-radius:16px;width:100%;max-width:750px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.3)}
.wz-header{background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff;padding:18px 24px}
.wz-header h4{margin:0;font-weight:700;font-size:16px}
.wz-steps{display:flex;align-items:center;justify-content:center;padding:20px 24px;background:#fafafa;border-bottom:1px solid #f1f5f9}
.wz-step{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#94a3b8}
.wz-step.active{color:#dc2626}
.wz-step.done{color:#10b981}
.wz-step-num{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;background:#e2e8f0;color:#64748b}
.wz-step.active .wz-step-num{background:#dc2626;color:#fff}
.wz-step.done .wz-step-num{background:#10b981;color:#fff}
.wz-step-line{width:60px;height:2px;background:#e2e8f0;margin:0 8px}
.wz-step-line.done{background:#10b981}
.wz-body{padding:24px;max-height:60vh;overflow-y:auto}
.wz-fg{margin-bottom:14px}
.wz-fg label{font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;display:block}
.wz-fg .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;width:100%}
.wz-fg .form-control:focus{border-color:#dc2626;outline:none;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
.wz-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.wz-row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
.wz-btn{border:none;padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer}
.wz-btn-red{background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff}
.wz-btn-gray{background:#f1f5f9;color:#64748b}
.wz-btn-green{background:linear-gradient(135deg,#10b981,#059669);color:#fff}

.qc-section{background:#fafafa;border-radius:10px;padding:16px;margin-bottom:12px;border:1px solid #f1f5f9}
.qc-section h5{margin:0 0 10px;font-size:14px;font-weight:700;color:#1e293b}
.qc-filters{display:flex;gap:6px;margin-bottom:12px;flex-wrap:wrap}
.qc-filter{padding:6px 14px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;cursor:pointer;background:#fff;color:#64748b;transition:all .15s}
.qc-filter:hover,.qc-filter.active{border-color:#dc2626;color:#dc2626;background:#fff5f5}
.qc-q-row{display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;background:#fff;border:1px solid #f1f5f9;margin-top:6px;font-size:12px}
.qc-q-row input[type=checkbox]{accent-color:#dc2626}
.qc-q-text{flex:1;color:#1e293b}
.qc-q-diff{font-size:10px;font-weight:600;padding:2px 8px;border-radius:4px}
.qc-q-diff-de{background:#d1fae5;color:#065f46}.qc-q-diff-tb{background:#fef3c7;color:#92400e}.qc-q-diff-kho{background:#fee2e2;color:#991b1b}

@media (max-width: 768px) {
    .dt-page { float:none !important; width:100% !important; max-width:100% !important; min-width:0 !important; padding-left:0 !important; padding-right:0 !important; }
    .dt-stats { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
    .dt-grid { grid-template-columns:minmax(0,1fr); }
    .dt-footer { flex-wrap:wrap; gap:8px; }
    .wz-overlay { padding:12px; }
    .wz-panel { max-width:100%; }
    .wz-steps { flex-wrap:wrap; gap:8px; padding:14px; }
    .wz-step-line { width:24px; margin:0 4px; }
    .wz-body { padding:16px; max-height:calc(100dvh - 220px); }
    .wz-row, .wz-row3 { grid-template-columns:minmax(0,1fr); }
}

@media (max-width: 375px) {
    .dt-stats, .dt-info-grid { grid-template-columns:minmax(0,1fr); }
}
</style>

<div class="col-md-12 dt-page">
<x-center.page-header
    title="Quản lý đề thi"
    description="Trung tâm đào tạo · Ngân hàng đề thi."
    icon="fa-file-text-o"
    action-label="Tạo đề thi"
    action-icon="fa-plus"
    action-on-click="openWizardAndSync()"
/>
@if(session('flash_message'))<div style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">✓ {{ session('flash_message') }}</div>@endif

<div class="dt-stats">
    <div class="dt-stat"><div class="num" style="color:#dc2626">{{ count($exams) }}</div><div class="lbl">Tổng đề</div></div>
    <div class="dt-stat"><div class="num" style="color:#3b82f6">{{ $exams->where('loai_bai_thi','kiem_tra')->count() ?: $exams->where('loai','trac_nghiem')->count() }}</div><div class="lbl">Kiểm tra</div></div>
    <div class="dt-stat"><div class="num" style="color:#f59e0b">{{ $exams->where('loai_bai_thi','thuc_hanh')->count() ?: $exams->where('loai','tu_luan')->count() }}</div><div class="lbl">Thực hành</div></div>
    <div class="dt-stat"><div class="num" style="color:#0ea5e9">{{ $exams->sum('so_cau') }}</div><div class="lbl">Tổng câu hỏi</div></div>
</div>

@if(isset($categories) && count($categories))
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <a href="/admincp/center/de-thi" style="padding:6px 14px;border-radius:8px;background:#dc2626;color:#fff;font-size:12px;font-weight:600;text-decoration:none">Tất cả ({{ count($exams) }})</a>
    @foreach($categories as $cat)
    <a href="/admincp/center/de-thi?category={{ $cat->id }}" style="padding:6px 14px;border-radius:8px;background:#fff;color:#64748b;border:1px solid #e2e8f0;font-size:12px;font-weight:600;text-decoration:none">{{ $cat->ten }} ({{ $exams->where('category_id', $cat->id)->count() }})</a>
    @endforeach
</div>
@endif

@if($exams->isEmpty())
<div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px;text-align:center;color:#94a3b8">
    <i class="fa fa-file-text-o" style="font-size:48px;display:block;margin-bottom:12px;color:#fca5a5"></i>Chưa có đề thi nào
</div>
@else
<div class="dt-grid">
@foreach($exams as $e)
@php
    $typeClass = 'trac';
    if (str_contains($e->loai ?? '', 'tu')) $typeClass = 'tu';
    elseif (str_contains($e->loai ?? '', 'hon')) $typeClass = 'hon';
    $typeLabel = match($e->loai ?? 'trac_nghiem') {
        'trac_nghiem' => 'Trắc nghiệm', 'tu_luan' => 'Tự luận', 'hon_hop' => 'Hỗn hợp', default => $e->loai
    };
    $loaiBai = match($e->loai_bai_thi ?? 'kiem_tra') { 'thuc_hanh' => '🔧 Thực hành', 'kiem_tra' => '📝 Kiểm tra', default => '📝 Kiểm tra' };
    $ttLam = match($e->trang_thai_lam ?? 'lam_truoc') { 'lam_truoc' => 'Làm trước', 'lam_sau' => 'Làm sau', 'btvn' => 'BTVN', default => 'Làm trước' };
@endphp
<div class="dt-card">
    <div class="dt-card-accent dt-card-accent-{{ $typeClass }}"></div>
    <div class="dt-card-body">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:4px">
            <span class="dt-type-badge dt-type-{{ $typeClass }}">{{ $typeLabel }}</span>
            <div style="display:flex;gap:4px;align-items:center">
                <span class="dt-status-badge" style="background:#e0f2fe;color:#0369a1">{{ $loaiBai }}</span>
                <span class="dt-status-badge" style="background:#fef3c7;color:#92400e">{{ $ttLam }}</span>
            </div>
        </div>
        <div class="dt-title">{{ $e->ten }}</div>
        @if($e->ten_monhoc)<div class="dt-subject"><i class="fa fa-book"></i> {{ $e->ten_monhoc }}</div>@endif
        @if($e->ten_danhmuc ?? null)<div style="margin-bottom:8px"><span class="dt-cat-badge"><i class="fa fa-tag"></i> {{ $e->ten_danhmuc }}</span></div>@endif
        <div class="dt-info-grid">
            <div class="dt-info-item"><div class="val">{{ $e->so_cau }}</div><div class="label">Câu hỏi</div></div>
            <div class="dt-info-item"><div class="val">{{ $e->thoi_gian_phut }}<span style="font-size:10px;color:#94a3b8">p</span></div><div class="label">Thời gian</div></div>
            <div class="dt-info-item"><div class="val">{{ $e->diem_toi_da }}</div><div class="label">Điểm tối đa</div></div>
        </div>
    </div>
    <div class="dt-footer">
        <span style="font-size:11px;color:#94a3b8"><i class="fa fa-clock-o"></i> {{ \Carbon\Carbon::parse($e->created_at)->format('d/m/Y') }}</span>
        <div style="display:flex;gap:6px">
            <button type="button" onclick="previewExam({{ $e->id }})" class="btn btn-xs btn-info" style="border-radius:6px"><i class="fa fa-eye"></i> Xem</button>
            <a href="/admincp/center/thi/{{ $e->id }}/sua" target="_blank" class="btn btn-xs btn-warning" style="border-radius:6px" title="Sửa"><i class="fa fa-pencil"></i> Sửa</a>
            <form action="/admincp/center/de-thi/{{ $e->id }}/xoa" method="POST" onsubmit="return confirm('Xóa đề thi?')" style="display:inline">@csrf<button class="btn btn-xs btn-danger" style="border-radius:6px"><i class="fa fa-trash"></i></button></form>
        </div>
    </div>
</div>
@endforeach
</div>
@endif

<div id="examPreviewOverlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:9999;align-items:flex-start;justify-content:center;overflow-y:auto;backdrop-filter:blur(3px);padding:30px 20px">
<div style="background:#fff;border-radius:16px;width:100%;max-width:700px;max-height:90vh;overflow-y:auto;box-shadow:0 25px 60px rgba(0,0,0,.3);margin:auto">
    <div style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;padding:18px 24px;border-radius:16px 16px 0 0;display:flex;justify-content:space-between;align-items:center">
        <h4 style="margin:0;font-weight:700"><i class="fa fa-eye"></i> Xem trước đề thi</h4>
        <button onclick="document.getElementById('examPreviewOverlay').style.display='none'" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer">&times;</button>
    </div>
    <div id="examPreviewBody" style="padding:24px">
        <div style="text-align:center;color:#94a3b8;padding:30px"><i class="fa fa-spinner fa-spin"></i> Đang tải...</div>
    </div>
</div>
</div>
</div>

<div class="wz-overlay" id="wzOverlay">
<div class="wz-panel">
    <div class="wz-header" style="display:flex;justify-content:space-between;align-items:center">
        <h4><i class="fa fa-plus-circle"></i> Cài đặt câu hỏi cho đề thi</h4>
        <button onclick="closeWizard()" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer">&times;</button>
    </div>
    @include('trungtam.partials._exam_wizard')
    <div class="wz-body">
        <form action="/admincp/center/de-thi/them" method="POST" id="wzForm">
            @csrf
            <div id="wzStep1">
                <div class="wz-row">
                    <div class="wz-fg"><label>Chế độ *</label>
                        <div style="display:flex;gap:8px">
                            <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff;flex:1;justify-content:center"><input type="radio" name="visibility" value="private" checked> 🔒 Private</label>
                            <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff;flex:1;justify-content:center"><input type="radio" name="visibility" value="public"> 🌐 Public</label>
                        </div>
                    </div>
                    <div class="wz-fg"><label>Trộn câu</label>
                        <div style="display:flex;gap:8px">
                            <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff;flex:1;justify-content:center"><input type="radio" name="shuffle" value="0" checked> ❌ Tắt</label>
                            <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff;flex:1;justify-content:center"><input type="radio" name="shuffle" value="1"> ✅ Bật</label>
                        </div>
                    </div>
                </div>

                <div class="wz-fg"><label>Tên đề thi *</label><input type="text" name="ten" class="form-control" required placeholder="VD: Đề thi cuối kỳ JLPT N4"></div>
                <div class="wz-fg"><label>Mô tả</label><textarea name="mo_ta" class="form-control" rows="2" placeholder="Mô tả ngắn"></textarea></div>
                <div class="wz-row">
                    <div class="wz-fg"><label>Danh mục</label><select name="category_id" class="form-control"><option value="">-- Chọn --</option>@foreach($categories ?? [] as $c)<option value="{{ $c->id }}">{{ $c->ten }}</option>@endforeach</select></div>
                    <div class="wz-fg"><label>Môn học</label><select name="monhoc_id" class="form-control"><option value="">-- Chọn --</option>@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->ten_monhoc }}</option>@endforeach</select></div>
                </div>
                <div class="wz-row">
                    <div class="wz-fg"><label>Loại đề</label><select name="loai" class="form-control"><option value="trac_nghiem">Trắc nghiệm</option><option value="tu_luan">Tự luận</option><option value="hon_hop">Hỗn hợp</option></select></div>
                    <div class="wz-fg"><label>Loại bài thi</label><select name="loai_bai_thi" class="form-control"><option value="kiem_tra">📝 Kiểm tra</option><option value="thuc_hanh">🔧 Thực hành</option></select></div>
                </div>
                <div style="background:#f8fafc;border-radius:12px;padding:16px;margin:12px 0;border:1px solid #e5e7eb">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                        <label style="font-weight:600;color:#374151">
                            Tỉ lệ điểm đủ để vượt qua bài thi <span style="color:#ef4444">*</span>
                        </label>
                        <span id="percentValue" style="font-weight:700;color:#2563eb">55%</span>
                    </div>
                    <input type="range" name="ti_le_dat" min="0" max="100" value="55" style="width:100%;accent-color:#2563eb;height:6px;border-radius:6px;cursor:pointer" oninput="document.getElementById('percentValue').innerText = this.value + '%'">
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:#9ca3af;margin-top:6px">
                        <span>0%</span>
                        <span>100%</span>
                    </div>
                </div>

                <div style="background:#f8fafc;border-radius:10px;padding:14px;margin:12px 0;border:1px solid #f1f5f9">
                    <div style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px">⏱️ Thời gian & Giới hạn</div>
                    <div class="wz-row3">
                        <div class="wz-fg"><label>Thời gian (phút) *</label><input type="number" name="thoi_gian_phut" class="form-control" value="60" required></div>
                        <div class="wz-fg"><label>Số lần thi tối đa *</label><input type="number" name="so_lan_thi_toi_da" class="form-control" value="1" min="1"></div>
                        <div class="wz-fg"><label>Số câu</label><input type="number" name="so_cau" class="form-control" value="40"></div>
                    </div>
                </div>

                <div style="background:#f8fafc;border-radius:10px;padding:14px;margin:12px 0;border:1px solid #f1f5f9">
                    <div style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px">💯 Cấu hình điểm</div>
                    <div class="wz-row3">
                        <div class="wz-fg"><label>Điểm đáp án đúng *</label><input type="number" name="diem_dung" class="form-control" value="1" step="0.25"></div>
                        <div class="wz-fg"><label>Điểm đáp án sai *</label><input type="number" name="diem_sai" class="form-control" value="0" step="0.25"></div>
                        <div class="wz-fg"><label>Điểm tối đa</label><input type="number" name="diem_toi_da" class="form-control" value="10" step="0.5"></div>
                    </div>
                </div>

                <div style="background:#f8fafc;border-radius:10px;padding:14px;margin:12px 0;border:1px solid #f1f5f9">
                    <div style="font-size:12px;font-weight:700;color:#374151;margin-bottom:10px">📊 Phân bổ câu hỏi theo độ khó</div>
                    <div class="wz-row3">
                        <div class="wz-fg"><label>🟢 Dễ (%)</label><input type="number" name="phan_bo_de" class="form-control" value="30" min="0" max="100" oninput="updateDistBar()"></div>
                        <div class="wz-fg"><label>🟡 Trung bình (%)</label><input type="number" name="phan_bo_tb" class="form-control" value="50" min="0" max="100" oninput="updateDistBar()"></div>
                        <div class="wz-fg"><label>🔴 Khó (%)</label><input type="number" name="phan_bo_kho" class="form-control" value="20" min="0" max="100" oninput="updateDistBar()"></div>
                    </div>
                    <div id="distBar" style="display:flex;height:8px;border-radius:4px;overflow:hidden;margin-top:8px">
                        <div style="width:30%;background:#10b981"></div>
                        <div style="width:50%;background:#f59e0b"></div>
                        <div style="width:20%;background:#ef4444"></div>
                    </div>
                    <div id="distTotal" style="font-size:10px;color:#94a3b8;text-align:right;margin-top:4px">Tổng: 100%</div>
                </div>

                <div class="wz-fg">
                    <label>Trạng thái làm bài</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <label style="cursor:pointer;padding:8px 16px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff"><input type="radio" name="trang_thai_lam" value="lam_truoc" checked> ⏩ Làm trước</label>
                        <label style="cursor:pointer;padding:8px 16px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff"><input type="radio" name="trang_thai_lam" value="lam_sau"> ⏪ Làm sau</label>
                        <label style="cursor:pointer;padding:8px 16px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;background:#fff"><input type="radio" name="trang_thai_lam" value="btvn"> 📚 BTVN</label>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:16px">
                    <button type="button" class="wz-btn wz-btn-red" onclick="goStep(2)">Tiếp theo <i class="fa fa-arrow-right"></i></button>
                </div>
            </div>

            <div id="wzStep2" style="display:none">
                <h5 style="margin:0 0 12px;font-size:16px;font-weight:700;color:#1e293b">THIẾT LẬP CÂU HỎI ⚙️</h5>

                <div style="display:flex;gap:8px;margin-bottom:14px">
                    <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:2px solid #dc2626;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff5f5;color:#dc2626;flex:1;justify-content:center" id="srcManual" onclick="switchSource('manual')"><input type="radio" name="nguon_cau_hoi" value="manual" checked> 🖐️ Thủ công</label>
                    <label style="cursor:pointer;padding:10px 18px;border-radius:10px;border:2px solid #e2e8f0;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;background:#fff;color:#64748b;flex:1;justify-content:center" id="srcAuto" onclick="switchSource('auto')"><input type="radio" name="nguon_cau_hoi" value="auto"> 🤖 Tự động</label>
                </div>

                <div id="autoInfo" style="display:none;background:#eff6ff;border-radius:10px;padding:14px;margin-bottom:12px;border:1px solid #bfdbfe;font-size:12px;color:#1e40af">
                    <strong>🤖 Chế độ tự động:</strong> Hệ thống sẽ tự động chọn câu hỏi từ ngân hàng theo phân bổ độ khó (Dễ/TB/Khó) đã cấu hình ở bước 1.
                </div>

                <div style="display:flex;gap:4px;margin-bottom:12px" id="qTypeTabs">
                    <button type="button" class="qc-filter active" onclick="switchQTab('single',this)">📝 Câu hỏi rời</button>
                    <button type="button" class="qc-filter" onclick="switchQTab('group',this)">📦 Câu hỏi nhóm</button>
                </div>

                <div id="qTabSingle" class="qc-section">
                    <h5>Thư viện câu hỏi</h5>
                    <div class="qc-filters">
                        <button type="button" class="qc-filter active" onclick="filterQ('all',this)">Tất cả ({{ count($questions ?? []) }})</button>
                        <button type="button" class="qc-filter" onclick="filterQ('de',this)">🟢 Dễ</button>
                        <button type="button" class="qc-filter" onclick="filterQ('trung_binh',this)">🟡 Trung bình</button>
                        <button type="button" class="qc-filter" onclick="filterQ('kho',this)">🔴 Khó</button>
                    </div>
                    @if(isset($categories) && count($categories))
                    <div style="margin-bottom:10px;display:flex;gap:4px;flex-wrap:wrap">
                        <span style="font-size:10px;color:#94a3b8;padding:4px 0;font-weight:600">Danh mục:</span>
                        <button type="button" class="qc-filter active" onclick="filterCat('all',this)" style="padding:3px 10px;font-size:10px">Tất cả</button>
                        @foreach($categories as $cat)
                        <button type="button" class="qc-filter" onclick="filterCat('{{ $cat->id }}',this)" style="padding:3px 10px;font-size:10px">{{ $cat->ten }}</button>
                        @endforeach
                    </div>
                    @endif
                    <div id="qList" style="max-height:250px;overflow-y:auto">
                        @foreach($questions ?? [] as $q)
                        <div class="qc-q-row" data-diff="{{ $q->do_kho ?? 'trung_binh' }}" data-cat="{{ $q->category_id ?? '' }}">
                            <input type="checkbox" name="question_ids[]" value="{{ $q->id }}">
                            <span class="qc-q-text">{{ \Illuminate\Support\Str::limit($q->noi_dung ?? $q->ten ?? 'Câu hỏi #'.$q->id, 80) }}</span>
                            @php $dk = $q->do_kho ?? 'trung_binh'; @endphp
                            <span class="qc-q-diff qc-q-diff-{{ $dk == 'de' ? 'de' : ($dk == 'kho' ? 'kho' : 'tb') }}">{{ match($dk) { 'de' => 'Dễ', 'kho' => 'Khó', default => 'TB' } }}</span>
                        </div>
                        @endforeach
                        @if(empty($questions) || count($questions ?? []) == 0)
                        <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">Chưa có câu hỏi trong ngân hàng</div>
                        @endif
                    </div>
                    <div style="font-size:11px;color:#64748b;margin-top:8px;font-weight:600" id="qSelectedCount">Đã chọn: 0 câu hỏi</div>
                </div>

                @php $groups = $groups ?? collect(); @endphp
                <div id="qTabGroup" class="qc-section" style="display:none">
                    <h5>📦 Bộ đề câu hỏi nhóm</h5>
                    <div style="max-height:300px;overflow-y:auto">
                        @forelse($groups as $g)
                        <div class="qc-q-row">
                            <input type="checkbox" name="group_ids[]" value="{{ $g->id }}">
                            <span class="qc-q-text">
                                <strong>{{ $g->ten_nhom }}</strong>
                                <span style="color:#94a3b8;margin-left:6px">{{ $g->so_cau }} câu</span>
                                @if($g->file_dinh_kem) <span style="color:#6366f1;margin-left:4px">📎 File</span> @endif
                            </span>
                        </div>
                        @empty
                        <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">Chưa có bộ đề nhóm. <a href="/admincp/center/nhom-cau-hoi/them" target="_blank" style="color:#6366f1">Tạo bộ đề mới</a></div>
                        @endforelse
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;margin-top:16px">
                    <button type="button" class="wz-btn wz-btn-gray" onclick="goStep(1)"><i class="fa fa-arrow-left"></i> Quay lại</button>
                    <button type="button" class="wz-btn wz-btn-red" onclick="goStep(3)">Tiếp theo <i class="fa fa-arrow-right"></i></button>
                </div>
            </div>

            <div id="wzStep3" style="display:none">
                <div style="text-align:center;padding:30px">
                    <div style="width:80px;height:80px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px">✅</div>
                    <h4 style="margin:0 0 8px;color:#1e293b;font-weight:700">Xác nhận tạo đề thi</h4>
                    <p style="color:#64748b;font-size:13px;margin-bottom:20px">Kiểm tra lại thông tin rồi bấm "Tạo đề thi" để hoàn thành</p>
                    <div style="background:#f8fafc;border-radius:10px;padding:16px;text-align:left;font-size:13px;margin-bottom:20px">
                        <div id="wzSummary"></div>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;gap:8px">
                    <button type="button" class="wz-btn wz-btn-gray" onclick="goStep(2)"><i class="fa fa-arrow-left"></i> Quay lại</button>
                    <div style="display:flex;gap:8px">
                        <button type="button" class="wz-btn wz-btn-red" onclick="publishAndMakePublic()" style="padding:12px 22px;font-size:14px"><i class="fa fa-globe"></i> Công khai & Phát hành</button>
                        <button type="submit" class="wz-btn wz-btn-green" style="padding:12px 28px;font-size:14px"><i class="fa fa-check"></i> Tạo đề thi</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
</div>

<script>
let examData = {};
@foreach($exams as $e)
examData[{{ $e->id }}] = @json($e);
@endforeach

function previewExam(id) {
    const e = examData[id];
    if (!e) return alert('Không tìm thấy đề thi');
    const loaiMap = {'trac_nghiem':'Trắc nghiệm','tu_luan':'Tự luận','hon_hop':'Hỗn hợp'};
    const loaiBaiMap = {'kiem_tra':'📝 Kiểm tra','thuc_hanh':'🔧 Thực hành'};
    const ttLamMap = {'lam_truoc':'⏩ Làm trước','lam_sau':'⏪ Làm sau','btvn':'📚 BTVN'};
    const diemToiDa = parseFloat(e.diem_toi_da || 10);
    const tiLeDat = e.ti_le_dat !== null && e.ti_le_dat !== undefined ? parseFloat(e.ti_le_dat) : null;
    const diemToiThieuDat = tiLeDat !== null ? ((diemToiDa * tiLeDat) / 100) : null;
    let h = '<div style="background:#f8fafc;border-radius:12px;padding:20px;margin-bottom:16px">';
    h += '<h4 style="margin:0 0 8px;font-weight:700;color:#1e293b">' + (e.ten||'—') + '</h4>';
    if (e.mo_ta) h += '<p style="margin:0;font-size:13px;color:#64748b">' + e.mo_ta + '</p>';
    h += '</div>';
    h += '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px">';
    h += '<div style="text-align:center;padding:12px;background:#fff;border:1px solid #e2e8f0;border-radius:10px"><div style="font-size:22px;font-weight:700;color:#dc2626">' + (e.so_cau||0) + '</div><div style="font-size:10px;color:#94a3b8">Câu hỏi</div></div>';
    h += '<div style="text-align:center;padding:12px;background:#fff;border:1px solid #e2e8f0;border-radius:10px"><div style="font-size:22px;font-weight:700;color:#3b82f6">' + (e.thoi_gian_phut||0) + '<span style="font-size:12px;color:#94a3b8">p</span></div><div style="font-size:10px;color:#94a3b8">Thời gian</div></div>';
    h += '<div style="text-align:center;padding:12px;background:#fff;border:1px solid #e2e8f0;border-radius:10px"><div style="font-size:22px;font-weight:700;color:#10b981">' + (e.diem_toi_da||10) + '</div><div style="font-size:10px;color:#94a3b8">Điểm tối đa</div></div>';
    h += '</div>';
    h += '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px">';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Loại đề:</strong> ' + (loaiMap[e.loai]||e.loai||'—') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Loại bài:</strong> ' + (loaiBaiMap[e.loai_bai_thi]||e.loai_bai_thi||'—') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Trạng thái:</strong> ' + (ttLamMap[e.trang_thai_lam]||e.trang_thai_lam||'—') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Chế độ:</strong> ' + (e.visibility=='public'?'🌐 Public':'🔒 Private') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Tỷ lệ đạt tối thiểu:</strong> ' + (tiLeDat !== null ? tiLeDat + '%' : '—') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Điểm tối thiểu để đạt:</strong> ' + (diemToiThieuDat !== null ? diemToiThieuDat.toFixed(2).replace(/\.00$/, '') + ' điểm' : '—') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Trộn câu:</strong> ' + (e.shuffle ? '✅ Bật' : '❌ Tắt') + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Tối đa:</strong> ' + (e.so_lan_thi_toi_da||1) + ' lần thi</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Điểm đúng:</strong> ' + (e.diem_dung||1) + '</div>';
    h += '<div style="padding:10px 14px;background:#fff;border:1px solid #e2e8f0;border-radius:8px"><strong>Điểm sai:</strong> ' + (e.diem_sai||0) + '</div>';
    h += '</div>';
    if (e.ten_monhoc) h += '<div style="margin-top:12px;font-size:12px;color:#6366f1"><i class="fa fa-book"></i> Môn học: <strong>' + e.ten_monhoc + '</strong></div>';
    if (e.ten_danhmuc) h += '<div style="margin-top:4px;font-size:12px;color:#92400e"><i class="fa fa-tag"></i> Danh mục: <strong>' + e.ten_danhmuc + '</strong></div>';
    h += '<div style="margin-top:12px;font-size:12px;color:#94a3b8"><i class="fa fa-user"></i> Tạo bởi: ' + (e.created_by||'—') + ' · ' + (e.created_at||'') + '</div>';
    document.getElementById('examPreviewBody').innerHTML = h;
    document.getElementById('examPreviewOverlay').style.display = 'flex';
}
</script>

<script>
let currentStep = 1;

function openWizard() { document.getElementById('wzOverlay').style.display = 'flex'; goStep(1); }

function closeWizard() { document.getElementById('wzOverlay').style.display = 'none'; }

function openWizardAndSync(){ openWizard(); if(window.setThreeStepWizard) setThreeStepWizard(1); }

function goStep(n) {
    currentStep = n;

    for (let i = 1; i <= 3; i++) {
        document.getElementById('wzStep' + i).style.display = i == n ? 'block' : 'none';
        let ws = document.getElementById('ws' + i);
        ws.className = 'wz-step' + (i < n ? ' done' : (i == n ? ' active' : ''));
    }

    document.getElementById('wl1').className = 'wz-step-line' + (n > 1 ? ' done' : '');
    document.getElementById('wl2').className = 'wz-step-line' + (n > 2 ? ' done' : '');

    if (window.setThreeStepWizard) setThreeStepWizard(n);

    if (n == 3) buildSummary();
}

function buildSummary() {
    let f = document.getElementById('wzForm');
    let ten = f.querySelector('[name=ten]').value || '—';
    let loai = f.querySelector('[name=loai]').selectedOptions[0]?.text || '—';
    let loaiBai = f.querySelector('[name=loai_bai_thi]').selectedOptions[0]?.text || '—';
    let soCau = f.querySelector('[name=so_cau]').value || '0';
    let tg = f.querySelector('[name=thoi_gian_phut]').value || '0';
    let visibility = f.querySelector('[name=visibility]:checked')?.value == 'public' ? '🌐 Public' : '🔒 Private';
    let shuffle = f.querySelector('[name=shuffle]:checked')?.value == '1' ? '✅ Bật' : '❌ Tắt';
    let maxAttempts = f.querySelector('[name=so_lan_thi_toi_da]').value || '1';
    let pDe = f.querySelector('[name=phan_bo_de]').value || '0';
    let pTb = f.querySelector('[name=phan_bo_tb]').value || '0';
    let pKho = f.querySelector('[name=phan_bo_kho]').value || '0';
    let nguon = f.querySelector('[name=nguon_cau_hoi]:checked')?.value == 'auto' ? '🤖 Tự động' : '🖐️ Thủ công';
    let checked = f.querySelectorAll('[name="question_ids[]"]:checked').length;
    let groups = f.querySelectorAll('[name="group_ids[]"]:checked').length;

    document.getElementById('wzSummary').innerHTML =
        '<strong>📝 ' + ten + '</strong><br>' +
        '<span style="color:#64748b">' + visibility + ' · Trộn câu: ' + shuffle + ' · ' + loai + ' · ' + loaiBai + '</span><br>' +
        '<span style="color:#64748b">' + soCau + ' câu · ' + tg + ' phút · Tối đa ' + maxAttempts + ' lần thi</span><br>' +
        '<span style="color:#64748b">Phân bổ: Dễ ' + pDe + '% · TB ' + pTb + '% · Khó ' + pKho + '%</span><br>' +
        '<span style="color:#64748b">Nguồn: ' + nguon + ' · ' + checked + ' câu rời + ' + groups + ' bộ nhóm đã chọn</span>';

    try {
        let diffCounts = { de: 0, tb: 0, kho: 0 };

        document.querySelectorAll('#qList .qc-q-row input[type=checkbox]:checked').forEach(function(cb) {
            let r = cb.closest('.qc-q-row');
            let d = (r && r.dataset.diff) ? r.dataset.diff : 'trung_binh';

            if (d === 'de') diffCounts.de++; else if (d === 'kho') diffCounts.kho++; else diffCounts.tb++;
        });

        let totalSelected = diffCounts.de + diffCounts.tb + diffCounts.kho;
        let totalScore = parseFloat(f.querySelector('[name=diem_toi_da]')?.value || f.querySelector('[name=diem_toi_da]')?.getAttribute('value') || 0) || 0;

        let extra = '<div style="margin-top:10px;padding:12px;border-radius:10px;background:#f8fafc;border:1px solid #eef2f6;font-size:13px">';
        extra += '<div style="font-weight:700;margin-bottom:6px">Tổng tóm tắt</div>';
        extra += '<div style="color:#64748b">Tổng câu được chọn: ' + totalSelected + ' câu · Tổng điểm (dự kiến): ' + totalScore + ' điểm</div>';
        extra += '<div style="margin-top:8px;color:#64748b">Ma trận độ khó: 🟢 Dễ ' + diffCounts.de + ' · 🟡 TB ' + diffCounts.tb + ' · 🔴 Khó ' + diffCounts.kho + '</div>';
        extra += '</div>';

        document.getElementById('wzSummary').insertAdjacentHTML('beforeend', extra);
    } catch (err) {}
}

let wizardStep = 1;
let wizardStepDirty = false;
window.__examWizardDirty = window.__examWizardDirty || false;

document.addEventListener('change', function(e) {
    if (!e.target) return;

    if (document.getElementById('wzStep2') && document.getElementById('wzStep2').contains(e.target)) {
        wizardStepDirty = true;
        window.__examWizardDirty = true;
    }
});

document.getElementById('wzForm')?.addEventListener('submit', function() { wizardStepDirty = false; window.__examWizardDirty = false; });

window.addEventListener('beforeunload', function(e) {
    if (wizardStepDirty || window.__examWizardDirty) {
        e.preventDefault();
        e.returnValue = 'Bạn đang có thay đổi chưa lưu ở Wizard. Rời trang sẽ mất thay đổi.';
        return e.returnValue;
    }
});

let _orig_goStep = window.goStep;
window.goStep = function(n) {
    if (typeof wizardStep === 'number' && wizardStep === 2 && n !== 2 && (wizardStepDirty || window.__examWizardDirty)) {
        if (!confirm('Bạn có thay đổi chưa lưu ở Bước 2. Tiếp tục sẽ mất thay đổi?')) return;
    }
    wizardStep = n;

    if (typeof _orig_goStep === 'function') return _orig_goStep(n);
};

function filterQ(diff, btn) {
    btn.parentElement.querySelectorAll('.qc-filter').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');

    document.querySelectorAll('#qList .qc-q-row').forEach(function(r) {
        let matchDiff = (diff === 'all' || r.dataset.diff === diff);
        r.style.display = matchDiff ? 'flex' : 'none';
    });
}

function filterCat(catId, btn) {
    btn.parentElement.querySelectorAll('.qc-filter').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');

    document.querySelectorAll('#qList .qc-q-row').forEach(function(r) {
        let matchCat = (catId === 'all' || r.dataset.cat === catId);
        r.style.display = matchCat ? 'flex' : 'none';
    });
}

function updateDistBar() {
    let de = parseInt(document.querySelector('[name=phan_bo_de]').value) || 0;
    let tb = parseInt(document.querySelector('[name=phan_bo_tb]').value) || 0;
    let kho = parseInt(document.querySelector('[name=phan_bo_kho]').value) || 0;
    let total = de + tb + kho;
    let bar = document.getElementById('distBar');
    bar.innerHTML = '<div style="width:'+de+'%;background:#10b981"></div><div style="width:'+tb+'%;background:#f59e0b"></div><div style="width:'+kho+'%;background:#ef4444"></div>';
    let totalEl = document.getElementById('distTotal');
    totalEl.textContent = 'Tổng: ' + total + '%';
    totalEl.style.color = total === 100 ? '#10b981' : '#ef4444';
}

function switchSource(mode) {
    let m = document.getElementById('srcManual');
    let a = document.getElementById('srcAuto');

    if (mode === 'auto') {
        a.style.borderColor = '#dc2626'; a.style.background = '#fff5f5'; a.style.color = '#dc2626';
        m.style.borderColor = '#e2e8f0'; m.style.background = '#fff'; m.style.color = '#64748b';
        document.getElementById('autoInfo').style.display = 'block';
        document.getElementById('qTabSingle').style.display = 'none';
        document.getElementById('qTabGroup').style.display = 'none';
        document.getElementById('qTypeTabs').style.display = 'none';
    } else {
        m.style.borderColor = '#dc2626'; m.style.background = '#fff5f5'; m.style.color = '#dc2626';
        a.style.borderColor = '#e2e8f0'; a.style.background = '#fff'; a.style.color = '#64748b';
        document.getElementById('autoInfo').style.display = 'none';
        document.getElementById('qTypeTabs').style.display = 'flex';
        document.getElementById('qTabSingle').style.display = 'block';
    }
}

function switchQTab(tab, btn) {
    document.querySelectorAll('#qTypeTabs .qc-filter').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    document.getElementById('qTabSingle').style.display = tab === 'single' ? 'block' : 'none';
    document.getElementById('qTabGroup').style.display = tab === 'group' ? 'block' : 'none';
}

document.addEventListener('change', function(e) {
    if (e.target.name === 'question_ids[]') {
        let count = document.querySelectorAll('[name="question_ids[]"]:checked').length;
        let el = document.getElementById('qSelectedCount');

        if (el) el.textContent = 'Đã chọn: ' + count + ' câu hỏi';
    }
});

function publishAndMakePublic(){
    let f = document.getElementById('wzForm');

    if (!f) return alert('Không tìm thấy form');

    let vis = f.querySelector('[name=visibility][value=public]');

    if (vis) vis.checked = true;

    window.__examWizardDirty = false;
    f.submit();
}

(function() {
    function refreshDataSilently() {
        const url = window.location.href;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newGrid = doc.querySelector('.dt-grid');
                const oldGrid = document.querySelector('.dt-grid');
                
                if (newGrid && oldGrid) {
                    oldGrid.innerHTML = newGrid.innerHTML;
                }
            })
            .catch(function(err) { console.error(err); });
    }

    if (window.BroadcastChannel) {
        const bc = new BroadcastChannel('vku_data_updates');
        bc.onmessage = function() { refreshDataSilently(); };
    }

    window.addEventListener('storage', function(e) {
        if (e.key === 'vku_item_updated') refreshDataSilently();
    });
    window.addEventListener('focus', function() {
        const lastUpdated = localStorage.getItem('vku_item_updated');
        
        if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
            window._lastHandledUpdate = parseInt(lastUpdated);
            refreshDataSilently();
        }
    });
})();
</script>
@endsection
