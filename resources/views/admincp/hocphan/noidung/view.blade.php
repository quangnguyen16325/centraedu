@extends('admincp.ad_master')
@section('content')
<style>
.lm-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:10px; }
.lm-header h2 { font-size:22px; font-weight:700; color:#1e293b; margin:0; display:flex; align-items:center; gap:8px; }
.lm-header h2 small { font-size:13px; color:#64748b; font-weight:400; }
.lm-stats { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px; }
.lm-stat { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 20px; text-align:center; min-width:110px; }
.lm-stat-value { font-size:22px; font-weight:700; }
.lm-stat-label { font-size:11px; color:#64748b; text-transform:uppercase; letter-spacing:0.3px; margin-top:2px; }
.lm-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:10px; transition:all 0.15s; position:relative; }
.lm-card:hover { box-shadow:0 2px 12px rgba(0,0,0,0.06); border-color:#cbd5e1; }
.lm-card.sortable-ghost { opacity:0.4; background:#eff6ff; }
.lm-card-header { display:flex; align-items:center; gap:10px; padding:12px 16px; background:#f8fafc; border-radius:12px 12px 0 0; border-bottom:1px solid #f1f5f9; cursor:pointer; }
.lm-card-header .drag-handle { cursor:grab; color:#94a3b8; font-size:16px; }
.lm-card-header .drag-handle:active { cursor:grabbing; }
.lm-card-buoi { background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0; }
.lm-card-title-input { flex:1; border:none; background:transparent; font-size:14px; font-weight:600; color:#1e293b; outline:none; padding:4px 0; }
.lm-card-title-input:focus { border-bottom:2px solid #3b82f6; background:#fff; padding:4px 8px; border-radius:4px; }
.lm-card-actions { display:flex; gap:4px; align-items:center; }
.lm-card-actions .btn { padding:4px 8px; font-size:11px; }
.lm-card-body { padding:0 16px 16px; display:none; }
.lm-card-body.show { display:block; }
.lm-fields { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px; }
.lm-field label { display:block; font-size:11px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:0.3px; margin-bottom:4px; }
.lm-field input, .lm-field textarea { width:100%; padding:8px 10px; border:1px solid #e2e8f0; border-radius:6px; font-size:13px; transition:border-color 0.15s; }
.lm-field input:focus, .lm-field textarea:focus { border-color:#3b82f6; outline:none; box-shadow:0 0 0 2px rgba(59,130,246,0.1); }
.lm-field-full { grid-column:1/-1; }
.lm-files-list { margin-top:8px; display:flex; flex-wrap:wrap; gap:6px; }
.lm-file-badge { display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border:1px solid #e2e8f0; border-radius:6px; background:#f8fafc; font-size:12px; }
.lm-file-badge .fa { color:#3b82f6; }
.lm-file-badge .delete-file { color:#ef4444; cursor:pointer; margin-left:4px; }
.lm-file-badge .delete-file:hover { color:#dc2626; }
.lm-toolbar { display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap; }
.lm-toolbar .btn { border-radius:8px; font-size:13px; padding:8px 16px; }
.lm-media-preview { margin-top:8px; }
.lm-media-preview iframe, .lm-media-preview video { border-radius:8px; max-width:100%; max-height:200px; }
.lm-status-badge { font-size:10px; padding:2px 8px; border-radius:10px; font-weight:600; }
.lm-status-active { background:#dcfce7; color:#16a34a; }
.lm-status-scheduled { background:#fef3c7; color:#d97706; }
.lm-status-hidden { background:#f1f5f9; color:#94a3b8; }
@media(max-width:768px) { .lm-fields { grid-template-columns:1fr; } }
</style>

<div class="col-md-12 col-sm-12 col-xs-12">

  @if(session('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <i class="fa fa-check-circle"></i> {{ session('success') }}
  </div>
  @endif

  {{-- Header --}}
  <div class="lm-header">
    <h2>
      📚 Quản lý bài học
      @if($hocphan)
      — {{ $hocphan->tenhocphan }}
      <small>({{ $hocphan->mahocphan ?: 'N/A' }})</small>
      @endif
    </h2>
    <a href="{{ route('ad.getDSHocPhan') }}" class="btn btn-default btn-sm" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
  </div>

  {{-- Stats --}}
  @if($hocphan)
  <div class="lm-stats">
    <div class="lm-stat">
      <div class="lm-stat-value" style="color:#3b82f6">{{ $hocphan->mahocphan ?: '—' }}</div>
      <div class="lm-stat-label">Mã học phần</div>
    </div>
    <div class="lm-stat">
      <div class="lm-stat-value" style="color:#2a3f54">{{ $hocphan->soTC }}</div>
      <div class="lm-stat-label">Số tín chỉ</div>
    </div>
    <div class="lm-stat">
      <div class="lm-stat-value" style="color:{{ count($danhsachchitiet) > 0 ? '#059669' : '#ef4444' }}">{{ count($danhsachchitiet) }}</div>
      <div class="lm-stat-label">Số bài học</div>
    </div>
    <div class="lm-stat">
      <div class="lm-stat-value" style="color:#8b5cf6">{{ $hocphan->khoa ?: '—' }}</div>
      <div class="lm-stat-label">Khoa phụ trách</div>
    </div>
  </div>
  @endif

  {{-- Form --}}
  <form method="POST" action="{{ route('ad.postDSHocPhanNoiDung', $hocphan->id ?? 0) }}" enctype="multipart/form-data" id="lessonForm">
    @csrf

    {{-- Toolbar --}}
    <div class="lm-toolbar">
      <button type="button" class="btn btn-default" onclick="addLesson()">
        <i class="fa fa-plus"></i> Thêm bài học
      </button>
      <button type="button" class="btn btn-info" onclick="toggleAll()">
        <i class="fa fa-expand"></i> Mở/đóng tất cả
      </button>
      <button type="submit" class="btn btn-success">
        <i class="fa fa-save"></i> Lưu tất cả bài học
      </button>
    </div>

    {{-- Lesson Cards --}}
    <div id="lessonContainer">
      @if(count($danhsachchitiet) > 0)
      @foreach($danhsachchitiet as $index => $item)
      <div class="lm-card" data-id="{{ $item->id }}">
        <div class="lm-card-header" onclick="toggleCard(this)">
          <span class="drag-handle" onclick="event.stopPropagation()"><i class="fa fa-bars"></i></span>
          <div class="lm-card-buoi buoi-number">{{ $index + 1 }}</div>
          <input type="hidden" name="id_noidung[]" value="{{ $item->id }}">
          <input type="text" name="noidung[]" value="{{ $item->noidung_chuong }}" class="lm-card-title-input" placeholder="Tên bài học..." onclick="event.stopPropagation()">
          @php
            $today = date('Y-m-d');
            $statusClass = 'lm-status-active';
            $statusText = 'Hiển thị';
            if (!empty($item->ngay_hien_thi) && $item->ngay_hien_thi > $today) {
              $statusClass = 'lm-status-scheduled';
              $statusText = 'Lên lịch';
            }
            if ($item->trangthai == 0) {
              $statusClass = 'lm-status-hidden';
              $statusText = 'Ẩn';
            }
          @endphp
          <span class="lm-status-badge {{ $statusClass }}">{{ $statusText }}</span>
          <div class="lm-card-actions" onclick="event.stopPropagation()">
            <button type="button" class="btn btn-danger btn-xs" onclick="removeLesson(this)" title="Xóa bài học"><i class="fa fa-trash"></i></button>
          </div>
        </div>
        <div class="lm-card-body">
          <div class="lm-fields">
            <div class="lm-field lm-field-full">
              <label><i class="fa fa-align-left"></i> Mô tả chi tiết</label>
              <textarea name="mo_ta[]" rows="3" placeholder="Mô tả nội dung bài học, mục tiêu học tập...">{{ $item->mo_ta ?? '' }}</textarea>
            </div>
            <div class="lm-field">
              <label><i class="fa fa-video-camera"></i> Link Media (Video/Slide)</label>
              <input type="url" name="media_url[]" value="{{ $item->media_url ?? '' }}" placeholder="https://youtube.com/... hoặc link slide">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-paperclip"></i> Tải lên tài liệu</label>
              <input type="file" name="files[{{ $index }}][]" multiple style="padding:5px">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-calendar"></i> Ngày hiển thị</label>
              <input type="date" name="ngay_hien_thi[]" value="{{ $item->ngay_hien_thi ?? '' }}">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-clock-o"></i> Hạn hoàn thành</label>
              <input type="date" name="han_hoan_thanh[]" value="{{ $item->han_hoan_thanh ?? '' }}">
            </div>
          </div>

          {{-- Media preview --}}
          @if(!empty($item->media_url))
          <div class="lm-media-preview" style="margin-top:10px">
            <label style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase">📺 Preview Media</label>
            @php $isYoutube = (strpos($item->media_url, 'youtube') !== false || strpos($item->media_url, 'youtu.be') !== false); @endphp
            @if($isYoutube)
              @php
                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]+)/', $item->media_url, $m);
                $ytId = $m[1] ?? '';
              @endphp
              @if($ytId)
              <iframe width="320" height="180" src="https://www.youtube.com/embed/{{ $ytId }}" frameborder="0" allowfullscreen></iframe>
              @endif
            @else
            <a href="{{ $item->media_url }}" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-external-link"></i> Mở link media</a>
            @endif
          </div>
          @endif

          {{-- Existing files --}}
          @if(isset($tailieu[$item->id]) && count($tailieu[$item->id]) > 0)
          <div style="margin-top:10px">
            <label style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase"><i class="fa fa-files-o"></i> Tài liệu đã tải lên</label>
            <div class="lm-files-list">
              @foreach($tailieu[$item->id] as $fi)
              @php
                $ext = strtolower(pathinfo($fi->ten_file, PATHINFO_EXTENSION));
                $icon = 'fa-file-o';
                if(in_array($ext, ['pdf'])) $icon = 'fa-file-pdf-o';
                elseif(in_array($ext, ['doc','docx'])) $icon = 'fa-file-word-o';
                elseif(in_array($ext, ['xls','xlsx'])) $icon = 'fa-file-excel-o';
                elseif(in_array($ext, ['ppt','pptx'])) $icon = 'fa-file-powerpoint-o';
                elseif(in_array($ext, ['zip','rar'])) $icon = 'fa-file-archive-o';
                elseif(in_array($ext, ['jpg','jpeg','png','gif','webp'])) $icon = 'fa-file-image-o';
                elseif(in_array($ext, ['mp4','avi','mov'])) $icon = 'fa-file-video-o';
              @endphp
              <div class="lm-file-badge" id="file-{{ $fi->id }}">
                <i class="fa {{ $icon }}"></i>
                <a href="{{ asset($fi->duong_dan) }}" target="_blank" title="{{ $fi->ten_file }}">{{ \Illuminate\Support\Str::limit($fi->ten_file, 25) }}</a>
                @if($fi->kich_thuoc)
                <span style="color:#94a3b8;font-size:10px">
                  @if($fi->kich_thuoc >= 1048576){{ number_format($fi->kich_thuoc / 1048576, 1) }}MB
                  @elseif($fi->kich_thuoc >= 1024){{ number_format($fi->kich_thuoc / 1024, 0) }}KB
                  @else{{ $fi->kich_thuoc }}B @endif
                </span>
                @endif
                <span class="delete-file" onclick="deleteFile({{ $fi->id }})" title="Xóa tệp"><i class="fa fa-times-circle"></i></span>
              </div>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>
      @endforeach
      @else
      {{-- Empty state: one default card --}}
      <div class="lm-card">
        <div class="lm-card-header" onclick="toggleCard(this)">
          <span class="drag-handle" onclick="event.stopPropagation()"><i class="fa fa-bars"></i></span>
          <div class="lm-card-buoi buoi-number">1</div>
          <input type="hidden" name="id_noidung[]" value="">
          <input type="text" name="noidung[]" value="" class="lm-card-title-input" placeholder="Nhập tên bài học buổi 1..." onclick="event.stopPropagation()">
          <div class="lm-card-actions" onclick="event.stopPropagation()">
            <button type="button" class="btn btn-danger btn-xs" onclick="removeLesson(this)"><i class="fa fa-trash"></i></button>
          </div>
        </div>
        <div class="lm-card-body show">
          <div class="lm-fields">
            <div class="lm-field lm-field-full">
              <label><i class="fa fa-align-left"></i> Mô tả chi tiết</label>
              <textarea name="mo_ta[]" rows="3" placeholder="Mô tả nội dung bài học, mục tiêu học tập..."></textarea>
            </div>
            <div class="lm-field">
              <label><i class="fa fa-video-camera"></i> Link Media (Video/Slide)</label>
              <input type="url" name="media_url[]" value="" placeholder="https://youtube.com/...">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-paperclip"></i> Tải lên tài liệu</label>
              <input type="file" name="files[0][]" multiple style="padding:5px">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-calendar"></i> Ngày hiển thị</label>
              <input type="date" name="ngay_hien_thi[]" value="">
            </div>
            <div class="lm-field">
              <label><i class="fa fa-clock-o"></i> Hạn hoàn thành</label>
              <input type="date" name="han_hoan_thanh[]" value="">
            </div>
          </div>
        </div>
      </div>
      @endif
    </div>

    <div class="lm-toolbar" style="margin-top:12px">
      <button type="button" class="btn btn-default" onclick="addLesson()">
        <i class="fa fa-plus"></i> Thêm bài học
      </button>
      <button type="submit" class="btn btn-success">
        <i class="fa fa-save"></i> Lưu tất cả bài học
      </button>
    </div>
  </form>

  {{-- Giảng viên panel --}}
  @if(count($giangVien) > 0)
  <div class="x_panel" style="margin-top:20px">
    <div class="x_title">
      <h2><i class="fa fa-users"></i> Giảng viên đã từng giảng dạy <small>({{ count($giangVien) }} giảng viên)</small></h2>
      <div class="clearfix"></div>
    </div>
    <div class="x_content">
      <table class="table table-striped table-bordered" style="font-size: 13px;">
        <thead>
          <tr style="background: #2a3f54; color: #fff;">
            <th width="40" style="text-align: center;">STT</th>
            <th>Chức danh</th>
            <th>Họ và tên</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th width="100" style="text-align: center;">Lịch sử dạy</th>
          </tr>
        </thead>
        <tbody>
          @foreach($giangVien as $index => $gv)
          <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $gv->chucdanh }}</td>
            <td><strong>{{ $gv->hodem }} {{ $gv->ten }}</strong></td>
            <td>{{ $gv->email }}</td>
            <td>{{ $gv->phone }}</td>
            <td style="text-align: center;">
              <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#modalHistory{{ $gv->id }}">
                <i class="fa fa-history"></i> Xem
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      {{-- Modals for Teaching History --}}
      @foreach($giangVien as $gv)
      <div class="modal fade" id="modalHistory{{ $gv->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document" style="width: 90%; max-width: 1400px;">
          <div class="modal-content">
            <div class="modal-header" style="background: #2a3f54; color: #fff;">
              <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;"><span>&times;</span></button>
              <h4 class="modal-title">Lịch sử giảng dạy: {{ $gv->chucdanh }} {{ $gv->hodem }} {{ $gv->ten }}</h4>
            </div>
            <div class="modal-body">
              @if(isset($teachingHistory[$gv->id]) && count($teachingHistory[$gv->id]) > 0)
              @php $groupedHistory = collect($teachingHistory[$gv->id])->groupBy(fn($item) => $item->nambatdau . '-' . $item->namketthuc); @endphp
              <table class="table table-bordered table-striped" style="font-size: 13px;">
                <thead>
                  <tr style="background: #f7f7f7;">
                    <th>Lớp học phần</th>
                    <th style="text-align: center;">Học kỳ</th>
                    <th style="text-align: center;">Điểm đánh giá</th>
                    <th style="text-align: center;">Tùy chọn</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($groupedHistory as $year => $histories)
                  <tr style="background: #e9ecef;"><td colspan="4"><strong>Năm học: {{ $year }}</strong></td></tr>
                  @foreach($histories as $history)
                  <tr>
                    <td style="padding-left: 20px;"><i class="fa fa-angle-right"></i> {{ $history->tenlop }}</td>
                    <td style="text-align: center;">{{ $history->hocky }}</td>
                    <td style="text-align: center;">
                      @if($history->diemtrungbinh)
                      <a href="{{ route('ad.khaosat.thongKeLopHocPhanAdminChiTiet', ['id' => $history->id_lophocphan]) }}" target="_blank" style="text-decoration: none;">
                        @if($history->diemtrungbinh >= 4.5)
                        <span class="label label-success"><i class="fa fa-star"></i> {{ number_format($history->diemtrungbinh, 2) }}</span>
                        @elseif($history->diemtrungbinh >= 3.5)
                        <span class="label label-primary"><i class="fa fa-star-half-o"></i> {{ number_format($history->diemtrungbinh, 2) }}</span>
                        @else
                        <span class="label label-danger"><i class="fa fa-star-o"></i> {{ number_format($history->diemtrungbinh, 2) }}</span>
                        @endif
                      </a>
                      @else
                      <span class="text-muted">Chưa có</span>
                      @endif
                    </td>
                    <td style="text-align: center;">
                      <a href="{{ route('ad.themSinhvienLHP', $history->id_lophocphan) }}" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-eye"></i> Lớp HP</a>
                      <a href="{{ route('ad.getDiemHocPhan', $history->id_lophocphan) }}" target="_blank" class="btn btn-primary btn-xs"><i class="fa fa-graduation-cap"></i> Điểm</a>
                      <a href="{{ route('admincp.diemdanh.tonghop', $history->id_lophocphan) }}" target="_blank" class="btn btn-info btn-xs"><i class="fa fa-check-square-o"></i> Điểm danh</a>
                    </td>
                  </tr>
                  @endforeach
                  @endforeach
                </tbody>
              </table>
              @else
              <p class="text-muted" style="font-style: italic;">Chưa có dữ liệu lịch sử giảng dạy.</p>
              @endif
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
            </div>
          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>
  @endif

</div>

{{-- SortableJS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Init drag-drop
document.addEventListener('DOMContentLoaded', function() {
  var container = document.getElementById('lessonContainer');
  if (container) {
    new Sortable(container, {
      handle: '.drag-handle',
      animation: 150,
      ghostClass: 'sortable-ghost',
      onEnd: function() {
        renumberLessons();
        // AJAX save order
        var order = [];
        container.querySelectorAll('.lm-card').forEach(function(card) {
          var id = card.getAttribute('data-id');
          if (id) order.push(id);
        });
        if (order.length > 0) {
          fetch('/admincp/hoc-phan/reorder-noi-dung/{{ $hocphan->id ?? 0 }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ order: order })
          });
        }
      }
    });
  }
});

function renumberLessons() {
  var cards = document.querySelectorAll('#lessonContainer .lm-card');
  cards.forEach(function(card, i) {
    var buoi = card.querySelector('.buoi-number');
    if (buoi) buoi.textContent = i + 1;
    // Update file input names
    var fileInputs = card.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function(f) { f.name = 'files[' + i + '][]'; });
  });
}

function toggleCard(header) {
  var body = header.nextElementSibling;
  body.classList.toggle('show');
}

var allOpen = false;
function toggleAll() {
  allOpen = !allOpen;
  document.querySelectorAll('.lm-card-body').forEach(function(b) {
    if (allOpen) b.classList.add('show');
    else b.classList.remove('show');
  });
}

function addLesson() {
  var container = document.getElementById('lessonContainer');
  var count = container.querySelectorAll('.lm-card').length + 1;
  var html = '<div class="lm-card">' +
    '<div class="lm-card-header" onclick="toggleCard(this)">' +
    '<span class="drag-handle" onclick="event.stopPropagation()"><i class="fa fa-bars"></i></span>' +
    '<div class="lm-card-buoi buoi-number">' + count + '</div>' +
    '<input type="hidden" name="id_noidung[]" value="">' +
    '<input type="text" name="noidung[]" value="" class="lm-card-title-input" placeholder="Nhập tên bài học buổi ' + count + '..." onclick="event.stopPropagation()">' +
    '<div class="lm-card-actions" onclick="event.stopPropagation()">' +
    '<button type="button" class="btn btn-danger btn-xs" onclick="removeLesson(this)"><i class="fa fa-trash"></i></button>' +
    '</div></div>' +
    '<div class="lm-card-body show">' +
    '<div class="lm-fields">' +
    '<div class="lm-field lm-field-full"><label><i class="fa fa-align-left"></i> Mô tả chi tiết</label><textarea name="mo_ta[]" rows="3" placeholder="Mô tả nội dung bài học..."></textarea></div>' +
    '<div class="lm-field"><label><i class="fa fa-video-camera"></i> Link Media</label><input type="url" name="media_url[]" value="" placeholder="https://..."></div>' +
    '<div class="lm-field"><label><i class="fa fa-paperclip"></i> Tải lên tài liệu</label><input type="file" name="files[' + (count-1) + '][]" multiple style="padding:5px"></div>' +
    '<div class="lm-field"><label><i class="fa fa-calendar"></i> Ngày hiển thị</label><input type="date" name="ngay_hien_thi[]" value=""></div>' +
    '<div class="lm-field"><label><i class="fa fa-clock-o"></i> Hạn hoàn thành</label><input type="date" name="han_hoan_thanh[]" value=""></div>' +
    '</div></div></div>';
  container.insertAdjacentHTML('beforeend', html);
  // Focus
  var newCard = container.lastElementChild;
  newCard.querySelector('input[type="text"]').focus();
}

function removeLesson(btn) {
  var card = btn.closest('.lm-card');
  if (confirm('Bạn có chắc muốn xóa bài học này?')) {
    card.remove();
    renumberLessons();
  }
}

function deleteFile(fileId) {
  if (!confirm('Xóa tệp đính kèm này?')) return;
  fetch('/admincp/hoc-phan/xoa-tailieu/' + fileId, {
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
  }).then(function(res) { return res.json(); })
    .then(function(data) {
      if (data.success) {
        var el = document.getElementById('file-' + fileId);
        if (el) el.remove();
      }
    });
}
</script>
@stop