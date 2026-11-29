@extends('trungtam.center_gv_master')
@section('page_title', 'Bài giảng của tôi')
@section('content')
<style>
.gvm-hero{background:linear-gradient(135deg,#0f766e,#10b981);border-radius:18px;padding:28px 30px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.gvm-hero:after{content:'';position:absolute;right:-60px;top:-50px;width:220px;height:220px;background:radial-gradient(circle,rgba(255,255,255,.16),transparent 70%)}
.gvm-hero h3{margin:0 0 8px;font-size:22px;font-weight:800;position:relative}
.gvm-hero p{margin:0;opacity:.85;font-size:13px;max-width:760px;position:relative}
.gvm-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:18px 0 20px}
.gvm-stat{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px}
.gvm-stat .num{font-size:28px;font-weight:800;color:#0f172a;line-height:1}
.gvm-stat .lbl{font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:.06em;margin-top:6px}
.gvm-panel{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:18px 20px;margin-bottom:18px}
.gvm-panel h4{margin:0 0 6px;font-size:16px;font-weight:800;color:#1e293b}
.gvm-panel p{margin:0 0 16px;color:#64748b;font-size:13px}
.gvm-filter-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px}
.gvm-filter-grid .wide{grid-column:span 2}
.gvm-label{display:block;font-size:12px;font-weight:700;color:#334155;margin-bottom:6px}
.gvm-input,.gvm-select{width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:11px 13px;font-size:13px;background:#fff}
.gvm-input:focus,.gvm-select:focus{outline:none;border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.12)}
.gvm-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px;flex-wrap:wrap}
.gvm-btn-primary{background:#0f766e;color:#fff}
.gvm-btn-secondary{background:#f8fafc;color:#334155;border:1px solid #cbd5e1!important}
.gvm-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.gvm-tab{padding:8px 14px;border-radius:999px;background:#f8fafc;color:#475569;font-size:12px;font-weight:700;text-decoration:none;border:1px solid #e2e8f0}
.gvm-tab.active{background:#0f766e;color:#fff;border-color:#0f766e}
.gvm-table-wrap{overflow:auto}
.gvm-table{width:100%;border-collapse:separate;border-spacing:0}
.gvm-table th,.gvm-table td{padding:14px 12px;border-bottom:1px solid #eef2f7;vertical-align:top}
.gvm-table th{font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:#64748b;font-weight:800;background:#f8fafc;position:sticky;top:0}
.gvm-title{font-size:14px;font-weight:800;color:#1e293b;margin-bottom:4px}
.gvm-sub{font-size:12px;color:#64748b;line-height:1.5}
.gvm-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:800;text-transform:uppercase}
.gvm-badge-video{background:#dbeafe;color:#1d4ed8}
.gvm-badge-scorm{background:#dcfce7;color:#15803d}
.gvm-badge-xapi{background:#f3e8ff;color:#7e22ce}
.gvm-badge-pdf{background:#fee2e2;color:#b91c1c}
.gvm-badge-slide{background:#ffedd5;color:#c2410c}
.gvm-badge-word{background:#e0e7ff;color:#4338ca}
.gvm-badge-excel{background:#dcfce7;color:#166534}
.gvm-badge-image{background:#fce7f3;color:#be185d}
.gvm-badge-other{background:#e2e8f0;color:#334155}
.gvm-source{display:inline-flex;align-items:center;padding:5px 10px;border-radius:999px;background:#ecfeff;color:#155e75;font-size:11px;font-weight:800}
.gvm-table .btn{border-radius:10px;font-size:12px;padding:8px 11px;border:none}
.gvm-btn-link{background:#eff6ff;color:#1d4ed8}
.gvm-empty{padding:54px 20px;text-align:center;color:#94a3b8}
.gvm-empty i{font-size:42px;display:block;margin-bottom:12px;color:#10b981}
@media(max-width:960px){.gvm-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.gvm-filter-grid .wide{grid-column:span 2}}
@media(max-width:640px){.gvm-filter-grid{grid-template-columns:1fr}.gvm-filter-grid .wide{grid-column:span 1}.gvm-stats{grid-template-columns:1fr 1fr}.gvm-actions{justify-content:stretch}.gvm-actions .btn{width:100%}}
</style>

<div class="gvm-hero">
    <h3>Kho bài giảng và học liệu của giảng viên</h3>
    <p>Xem tập trung toàn bộ video, SCORM, PDF và slide thuộc các môn bạn đang phụ trách. Màn này chỉ phục vụ tra cứu, mở và tải học liệu.</p>
</div>

<div class="gvm-stats">
    <div class="gvm-stat"><div class="num">{{ $stats['total'] }}</div><div class="lbl">Tổng học liệu</div></div>
    <div class="gvm-stat"><div class="num">{{ $stats['lecture_count'] }}</div><div class="lbl">Bài giảng số</div></div>
    <div class="gvm-stat"><div class="num">{{ $stats['document_count'] }}</div><div class="lbl">Tài liệu đính kèm</div></div>
    <div class="gvm-stat"><div class="num">{{ $stats['subject_count'] }}</div><div class="lbl">Môn đang phụ trách</div></div>
</div>

@if(session('flash_message'))
<div class="ctr-alert ctr-alert-success">{{ session('flash_message') }}</div>
@endif

<div class="gvm-panel">
    <h4>Bộ lọc học liệu</h4>
    <p>Lọc nhanh theo lớp, môn, loại tài liệu hoặc từ khóa để tìm đúng nội dung cần tra cứu.</p>
    <div class="gvm-tabs">
        @php
            $tabs = [
                '' => 'Tất cả',
                'video' => 'Video',
                'scorm' => 'SCORM',
                'xapi' => 'xAPI',
                'pdf' => 'PDF',
                'slide' => 'Slide',
                'word' => 'Word',
                'excel' => 'Excel',
                'image' => 'Ảnh',
            ];
        @endphp
        @foreach($tabs as $value => $label)
        <a class="gvm-tab {{ $filters['material_type'] === $value ? 'active' : '' }}"
           href="{{ route('center.gv.lectures.index', array_filter(array_merge(request()->query(), ['material_type' => $value, 'page' => null]), fn($v) => $v !== null)) }}">
            {{ $label }} ({{ $value === '' ? $typeCounts['all'] : ($typeCounts[$value] ?? 0) }})
        </a>
        @endforeach
    </div>
    <form method="GET">
        <div class="gvm-filter-grid">
            <div class="wide">
                <label class="gvm-label">Từ khóa</label>
                <input class="gvm-input" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Tìm theo tên học liệu hoặc mô tả">
            </div>
            <div>
                <label class="gvm-label">Lớp học</label>
                <select class="gvm-select" name="class_id">
                    <option value="">Tất cả lớp</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ (int) $filters['class_id'] === (int) $class->id ? 'selected' : '' }}>{{ $class->ten_lop }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="gvm-label">Môn học</label>
                <select class="gvm-select" name="monhoc_id">
                    <option value="">Tất cả môn</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ (int) $filters['monhoc_id'] === (int) $subject->id ? 'selected' : '' }}>{{ $subject->ten_monhoc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="gvm-label">Loại</label>
                <select class="gvm-select" name="material_type">
                    <option value="">Tất cả loại</option>
                    <option value="video" {{ $filters['material_type'] === 'video' ? 'selected' : '' }}>Video</option>
                    <option value="scorm" {{ $filters['material_type'] === 'scorm' ? 'selected' : '' }}>SCORM</option>
                    <option value="xapi" {{ $filters['material_type'] === 'xapi' ? 'selected' : '' }}>xAPI</option>
                    <option value="pdf" {{ $filters['material_type'] === 'pdf' ? 'selected' : '' }}>PDF</option>
                    <option value="slide" {{ $filters['material_type'] === 'slide' ? 'selected' : '' }}>Slide</option>
                    <option value="word" {{ $filters['material_type'] === 'word' ? 'selected' : '' }}>Word</option>
                    <option value="excel" {{ $filters['material_type'] === 'excel' ? 'selected' : '' }}>Excel</option>
                    <option value="image" {{ $filters['material_type'] === 'image' ? 'selected' : '' }}>Ảnh</option>
                </select>
            </div>
        </div>
        <div class="gvm-actions">
            <a class="btn gvm-btn-secondary" href="{{ route('center.gv.lectures.index') }}">Xóa bộ lọc</a>
            <button class="btn gvm-btn-primary" type="submit">Lọc dữ liệu</button>
        </div>
    </form>
</div>

<div class="gvm-panel">
    <h4>Danh sách học liệu của tôi</h4>
    <p>{{ $materials->total() }} học liệu phù hợp với điều kiện lọc hiện tại.</p>
    <div class="gvm-table-wrap">
        <table class="gvm-table">
            <thead>
                <tr>
                    <th>Học liệu</th>
                    <th>Loại</th>
                    <th>Môn học</th>
                    <th>Nguồn</th>
                    <th>Cập nhật</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $item)
                @php
                    $badgeClass = 'gvm-badge-other';
                    if (in_array($item->display_type, ['video', 'scorm', 'xapi', 'pdf', 'slide', 'word', 'excel', 'image'], true)) {
                        $badgeClass = 'gvm-badge-' . $item->display_type;
                    }
                @endphp
                <tr>
                    <td>
                        <div class="gvm-title">{{ $item->ten }}</div>
                        <div class="gvm-sub">
                            {{ $item->mo_ta ? \Illuminate\Support\Str::limit($item->mo_ta, 120) : 'Chưa có mô tả.' }}
                            @if(!empty($item->file_name))
                            <br><strong>File:</strong> {{ $item->file_name }}
                            @endif
                        </div>
                    </td>
                    <td><span class="gvm-badge {{ $badgeClass }}">{{ strtoupper($item->display_type) }}</span></td>
                    <td><div class="gvm-sub">{{ $item->ten_monhoc ?: 'Chưa gắn môn học' }}</div></td>
                    <td>
                        <span class="gvm-source">{{ $item->source_label }}</span>
                        <div class="gvm-sub" style="margin-top:6px">{{ $item->meta_label }}</div>
                    </td>
                    <td>
                        <div class="gvm-sub">
                            {{ $item->updated_at ? \Illuminate\Support\Carbon::parse($item->updated_at)->format('d/m/Y H:i') : '' }}
                            <br>
                            {{ $item->created_by ?? $item->uploaded_by ?? 'N/A' }}
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <a class="btn gvm-btn-link" target="_blank" href="{{ route('center.gv.lectures.open', ['source' => $item->source, 'id' => $item->id]) }}">
                                <i class="fa fa-external-link"></i> Mở
                            </a>
                            @if($item->source === 'document')
                            <a class="btn gvm-btn-link" href="{{ route('center.gv.lectures.download', ['source' => $item->source, 'id' => $item->id]) }}">
                                <i class="fa fa-download"></i> Tải
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="gvm-empty">
                            <i class="fa fa-folder-open-o"></i>
                            Chưa có học liệu nào thuộc quyền phụ trách hoặc chưa khớp điều kiện lọc.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($materials->hasPages())
    <div style="margin-top:16px">{{ $materials->links() }}</div>
    @endif
</div>
@endsection
