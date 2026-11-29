@extends("trungtam.center_gv_master")
@section("page_title", "Quy định giảng viên")
@section("content")
@php
    $shortenQdFileName = static function (?string $fileName): string {
        $fileName = trim((string)$fileName);

        if ('' === $fileName) {
            return 'Tệp đính kèm';
        }

        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $basename = pathinfo($fileName, PATHINFO_FILENAME);
        $suffix = '' !== $extension ? '.' . $extension : '';

        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $basename)) {
            return substr($basename, 0, 8) . '...' . substr($basename, -4) . $suffix;
        }

        if (mb_strlen($fileName) <= 22) {
            return $fileName;
        }

        $keep = max(8, 18 - mb_strlen($suffix));

        return mb_substr($basename, 0, $keep) . '...' . $suffix;
    };
@endphp
<style>
.qd-header {
    background: linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%) !important;
    border-radius: 24px;
    isolation: isolate;
    overflow: hidden;
    padding: 28px 40px;
    position: relative;
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 12px 28px rgba(16, 185, 129, 0.2);
}
.qd-header::before,
.qd-header::after {
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    content: '';
    pointer-events: none;
    position: absolute;
    z-index: -1;
}
.qd-header::before {
    height: 190px;
    right: -44px;
    top: -120px;
    width: 190px;
}
.qd-header::after {
    bottom: -102px;
    height: 150px;
    right: 78px;
    width: 150px;
}
.qd-header-content {
    align-items: center;
    display: flex;
    justify-content: space-between;
    position: relative;
}
.qd-header-title-group {
    align-items: center;
    display: flex;
    gap: 14px;
}
.qd-header-icon {
    align-items: center;
    color: #fff;
    display: inline-flex;
    flex: 0 0 32px;
    font-size: 24px;
    height: 32px;
    justify-content: center;
}
.qd-header-title {
    color: #fff !important;
    font-family: Inter, sans-serif;
    font-size: 22px;
    font-weight: 700;
    margin: 0 0 4px;
}
.qd-header-subtitle {
    font-size: 13px;
    margin: 0;
    opacity: .9;
    color: #fff !important;
}

.qd-filter-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 18px 22px;
    margin-bottom: 20px;
    box-shadow: 0 10px 40px rgba(49, 16, 66, .04), 0 1px 3px rgba(0, 0, 0, .02);
}
.qd-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.qd-search-box {
    position: relative;
    flex: 1 1 240px;
    min-width: 240px;
}
.qd-search-box input {
    width: 100%;
    padding: 10px 14px 10px 38px;
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s ease;
    height: 42px;
}
.qd-search-box input:focus {
    border-color: #94a3b8 !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.2) !important;
}
.qd-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}
.qd-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
    width: 100%;
    padding-top: 12px;
    border-top: 1px dashed #f1f5f9;
}
.qd-pill {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    text-decoration: none !important;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}
.qd-pill:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.qd-pill.active {
    background: #047857 !important;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(4, 120, 87, 0.25) !important;
}

.qd-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    margin-bottom: 16px;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
}
.qd-card:hover {
    border-color: #10b981 !important;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.08);
    transform: translateY(-2px);
}
.qd-card-head {
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.qd-card-head h5 {
    margin: 0;
    font-weight: 700;
    font-size: 16px;
    color: #1e293b;
    line-height: 1.4;
}
.qd-card-body {
    padding: 20px;
    font-size: 14px;
    color: #475569;
    line-height: 1.7;
}
.qd-card-body p {
    margin: 0 0 10px;
}
.qd-card-body ul, .qd-card-body ol {
    margin: 8px 0;
    padding-left: 24px;
}
.qd-card-body li {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.7;
}
.qd-card-footer {
    padding: 12px 20px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.qd-file-wrap {
    margin-top: 16px;
    max-width: 100%;
    min-width: 0;
}
.qd-file-chip {
    align-items: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-sizing: border-box;
    color: #1e293b;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 8px;
    max-width: 100%;
    min-width: 0;
    padding: 12px 16px;
    text-decoration: none;
}
.qd-file-chip:hover,
.qd-file-chip:focus {
    color: #1e293b;
    text-decoration: none;
}
.qd-file-chip i {
    color: #047857;
    flex-shrink: 0;
}
.qd-file-chip-name {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
@media (max-width: 767px) {
    .qd-file-chip {
        width: 100%;
    }
}

.qd-type {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    display: inline-block;
    white-space: nowrap;
}
.qd-quy_che   { background: #fde8e8; color: #9b1c1c; }
.qd-gio_day   { background: #ebf5ff; color: #1e429f; }
.qd-cham_cong { background: #f3faf7; color: #03543f; }
.qd-khac, .qd-general { background: #f3f4f6; color: #4b5563; }

.qd-alert {
    padding: 14px 20px;
    border-radius: 14px;
    font-size: 13px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    line-height: 1.5;
}
.qd-alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
.qd-alert i { font-size: 18px; flex-shrink: 0; }

.qd-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}
.qd-empty i {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 16px;
    display: block;
}
.qd-empty h4 {
    margin: 0 0 6px;
    font-size: 16px;
    font-weight: 700;
    color: #334155;
}
.qd-empty p {
    margin: 0;
    font-size: 13px;
}
</style>

<div class="col-md-12">
    <div class="qd-header">
        <div class="qd-header-content">
            <div class="qd-header-title-group">
                <span class="qd-header-icon"><i class="fa fa-gavel"></i></span>
                <div>
                    <h3 class="qd-header-title">Quy định giáo viên</h3>
                    <p class="qd-header-subtitle">Các quy định, chính sách và quy chế giảng dạy do Trung tâm ban hành</p>
                </div>
            </div>
        </div>
    </div>

    <div class="qd-alert qd-alert-info">
        <i class="fa fa-info-circle"></i>
        <div>Các quy định dưới đây áp dụng cho tất cả giảng viên Trung tâm. Vi phạm quy định có thể dẫn đến xử lý hành chính. Vui lòng đọc kỹ và tuân thủ.</div>
    </div>

    <div class="qd-filter-card">
        <form method="GET" action="{{ route('center.gv.quydinh') }}" class="qd-filter-form" id="qdFilterForm">
            <div class="qd-search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="search" value="{{ $currentSearch }}" placeholder="Tìm kiếm từ khóa hoặc tiêu đề quy định..." onchange="document.getElementById('qdFilterForm').submit()">
            </div>

            <div style="display:flex;align-items:center;gap:10px">
                <select name="sort" class="form-control" style="border:1.5px solid #e2e8f0;border-radius:12px;font-size:13px;font-weight:600;height:42px;padding:0 14px" onchange="document.getElementById('qdFilterForm').submit()">
                    <option value="sequence" {{ $currentSort === 'sequence' ? 'selected' : '' }}>Thứ tự 1 → 2 → 3</option>
                    <option value="newest" {{ $currentSort === 'newest' ? 'selected' : '' }}>Mới nhất trước</option>
                    <option value="oldest" {{ $currentSort === 'oldest' ? 'selected' : '' }}>Cũ nhất trước</option>
                    <option value="name" {{ $currentSort === 'name' ? 'selected' : '' }}>Sắp xếp A → Z</option>
                </select>
                @if($currentSearch || $currentLoai)
                    <a href="{{ route('center.gv.quydinh') }}" class="btn btn-default" style="border-radius:12px;font-size:13px;font-weight:600;height:42px;display:inline-flex;align-items:center;padding:0 16px;border:1.5px solid #cbd5e1">
                        <i class="fa fa-refresh" style="margin-right:6px"></i> Đặt lại
                    </a>
                @endif
            </div>

            <input type="hidden" name="loai" id="qdLoaiInput" value="{{ $currentLoai }}">

            <div class="qd-pills">
                <a href="javascript:void(0)" onclick="setLoaiFilter('')" class="qd-pill {{ '' === $currentLoai ? 'active' : '' }}">
                    Tất cả
                </a>
                @foreach($ruleTypeLabels as $typeKey => $typeLabel)
                    <a href="javascript:void(0)" onclick="setLoaiFilter('{{ $typeKey }}')" class="qd-pill {{ $currentLoai === $typeKey ? 'active' : '' }}">
                        {{ $typeLabel }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>

    @if(isset($rules) && $rules->count() > 0)
        @foreach($rules as $rule)
            @php
                $rawContent = str_replace('\n', "\n", $rule->noi_dung ?? '');
                $hasHtml = $rawContent !== strip_tags($rawContent);
            @endphp
            <div class="qd-card">
                <div class="qd-card-head">
                    <h5>{{ $rule->tieu_de }}</h5>
                    <span class="qd-type qd-{{ $rule->loai ?? 'khac' }}">
                        {{ $ruleTypeLabels[$rule->loai] ?? ($rule->loai ?? 'Chung') }}
                    </span>
                </div>
                <div class="qd-card-body">
                    @if($hasHtml)
                        {!! $rawContent !!}
                    @else
                        {!! nl2br(e($rawContent)) !!}
                    @endif

                    @if(!empty($rule->file_path))
                        @php
                            $qdFileLabel = $shortenQdFileName($rule->file_name ?? '');
                            $qdFileTitle = trim((string)($rule->file_name ?? '')) ?: $qdFileLabel;
                        @endphp
                        <div class="qd-file-wrap">
                            <a href="{{ asset($rule->file_path) }}" target="_blank" class="qd-file-chip" title="{{ $qdFileTitle }}">
                                <i class="fa fa-paperclip" aria-hidden="true"></i>
                                <span class="qd-file-chip-name">{{ $qdFileLabel }}</span>
                            </a>
                        </div>
                    @endif
                </div>
                <div class="qd-card-footer">
                    <span><i class="fa fa-calendar-o"></i> Ngày ban hành: {{ $rule->created_at_formatted }}</span>
                    @if(!empty($rule->created_by))
                        <span><i class="fa fa-user-o"></i> Ban hành bởi: {{ $rule->created_by }}</span>
                    @endif
                </div>
            </div>
        @endforeach

        <div style="margin-top:20px;text-align:center">
            {!! $rules->links() !!}
        </div>
    @else
        <div class="qd-empty">
            <i class="fa fa-gavel"></i>
            <h4>Chưa có quy định nào</h4>
            <p>{{ $currentSearch || $currentLoai ? 'Không tìm thấy quy định khớp với từ khóa hoặc bộ lọc được chọn.' : 'Hiện chưa có quy định nào được áp dụng cho Giảng viên.' }}</p>
            @if($currentSearch || $currentLoai)
                <div style="margin-top:16px">
                    <a href="{{ route('center.gv.quydinh') }}" class="btn btn-sm" style="background:#047857;border-color:#047857;color:#fff;border-radius:10px;padding:8px 18px;font-weight:600">Xem tất cả quy định</a>
                </div>
            @endif
        </div>
    @endif
</div>

<script>
function setLoaiFilter(val) {
    document.getElementById('qdLoaiInput').value = val;
    document.getElementById('qdFilterForm').submit();
}
</script>
@endsection
