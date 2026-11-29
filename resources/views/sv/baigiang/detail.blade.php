@extends('sv.sv_master')
@section('content')
<style>
.ld-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px}
.ld-header h2{font-size:20px;font-weight:700;color:#1e293b;margin:0}
.ld-header h2 small{font-size:13px;color:#64748b;font-weight:400}
.ld-content{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;margin-bottom:16px}
.ld-section{margin-bottom:20px}
.ld-section-title{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:#64748b;margin-bottom:10px;display:flex;align-items:center;gap:6px}
.ld-desc{font-size:14px;line-height:1.7;color:#334155}
.ld-media{margin-top:12px}
.ld-media iframe{border-radius:10px;width:100%;max-width:640px;height:360px}
.ld-files{display:flex;flex-wrap:wrap;gap:8px}
.ld-file{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;font-size:13px;text-decoration:none;color:#1e293b;transition:all 0.15s}
.ld-file:hover{background:#eff6ff;border-color:#93c5fd;color:#1e293b;text-decoration:none}
.ld-file .fa{font-size:16px;color:#3b82f6}
.ld-file-size{font-size:10px;color:#94a3b8}
.ld-status-bar{display:flex;align-items:center;gap:12px;padding:14px 18px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:16px}
.ld-complete-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:10px;font-size:14px;font-weight:600;border:none;cursor:pointer;transition:all 0.15s}
.ld-complete-btn.pending{background:#f1f5f9;color:#475569}
.ld-complete-btn.pending:hover{background:#e2e8f0}
.ld-complete-btn.done{background:#059669;color:#fff}
.ld-complete-btn.done:hover{background:#047857}
.ld-nav{display:flex;justify-content:space-between;margin-top:20px;flex-wrap:wrap;gap:8px}
.ld-nav a{padding:8px 16px;border-radius:8px;font-size:13px;text-decoration:none;border:1px solid #e2e8f0;color:#475569;transition:all 0.15s}
.ld-nav a:hover{background:#f1f5f9;text-decoration:none;color:#1e293b}
.ld-deadline{font-size:12px;color:#94a3b8}
.ld-deadline.overdue{color:#dc2626;font-weight:600}
</style>

<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="ld-header">
      <h2>
        📖 {{ $lesson->noidung_chuong }}
        <small>Buổi {{ $lesson->buoi }} — {{ $hocphan->tenhocphan ?? '' }}</small>
      </h2>
      <a href="/sv/bai-giang/{{ $lhp_id }}" class="btn btn-default btn-sm" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Danh sách bài</a>
    </div>

    {{-- Status bar --}}
    @php
      $status = $completion ? $completion->trang_thai : 0;
      $today = date('Y-m-d');
      $isOverdue = !empty($lesson->han_hoan_thanh) && $lesson->han_hoan_thanh < $today && $status != 2;
    @endphp
    <div class="ld-status-bar">
      <button class="ld-complete-btn {{ $status == 2 ? 'done' : 'pending' }}" onclick="toggleStatus({{ $lesson->id }}, this)">
        <i class="fa {{ $status == 2 ? 'fa-check-circle' : 'fa-circle-o' }}"></i>
        {{ $status == 2 ? 'Đã hoàn thành' : 'Đánh dấu hoàn thành' }}
      </button>
      @if(!empty($lesson->han_hoan_thanh))
      <span class="ld-deadline {{ $isOverdue ? 'overdue' : '' }}">
        <i class="fa fa-clock-o"></i>
        Hạn hoàn thành: {{ date('d/m/Y', strtotime($lesson->han_hoan_thanh)) }}
        @if($isOverdue) — <strong>Quá hạn!</strong> @endif
      </span>
      @endif
      @if(!empty($lesson->ngay_hien_thi))
      <span class="ld-deadline"><i class="fa fa-calendar"></i> Hiển thị từ: {{ date('d/m/Y', strtotime($lesson->ngay_hien_thi)) }}</span>
      @endif
    </div>

    <div class="ld-content">
      {{-- Description --}}
      @if(!empty($lesson->mo_ta))
      <div class="ld-section">
        <div class="ld-section-title"><i class="fa fa-align-left"></i> Mô tả bài học</div>
        <div class="ld-desc">{!! nl2br(e($lesson->mo_ta)) !!}</div>
      </div>
      @endif

      {{-- Media --}}
      @if(!empty($lesson->media_url))
      <div class="ld-section">
        <div class="ld-section-title"><i class="fa fa-play-circle"></i> Video / Media</div>
        <div class="ld-media">
          @php
            $isYoutube = (strpos($lesson->media_url, 'youtube') !== false || strpos($lesson->media_url, 'youtu.be') !== false);
          @endphp
          @if($isYoutube)
            @php
              preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]+)/', $lesson->media_url, $m);
              $ytId = $m[1] ?? '';
            @endphp
            @if($ytId)
            <iframe src="https://www.youtube.com/embed/{{ $ytId }}" frameborder="0" allowfullscreen></iframe>
            @endif
          @else
          <a href="{{ $lesson->media_url }}" target="_blank" class="ld-file">
            <i class="fa fa-external-link"></i> Mở link media
          </a>
          @endif
        </div>
      </div>
      @endif

      {{-- Files --}}
      @if(count($files) > 0)
      <div class="ld-section">
        <div class="ld-section-title"><i class="fa fa-paperclip"></i> Tài liệu đính kèm ({{ count($files) }})</div>
        <div class="ld-files">
          @foreach($files as $fi)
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

            $sizeStr = '';
            if($fi->kich_thuoc) {
              if($fi->kich_thuoc >= 1048576) $sizeStr = number_format($fi->kich_thuoc / 1048576, 1) . ' MB';
              elseif($fi->kich_thuoc >= 1024) $sizeStr = number_format($fi->kich_thuoc / 1024, 0) . ' KB';
              else $sizeStr = $fi->kich_thuoc . ' B';
            }
          @endphp
          <a href="{{ asset($fi->duong_dan) }}" target="_blank" class="ld-file">
            <i class="fa {{ $icon }}"></i>
            {{ \Illuminate\Support\Str::limit($fi->ten_file, 30) }}
            @if($sizeStr)<span class="ld-file-size">{{ $sizeStr }}</span>@endif
          </a>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Empty state --}}
      @if(empty($lesson->mo_ta) && empty($lesson->media_url) && count($files) == 0)
      <div style="text-align:center;padding:30px;color:#94a3b8">
        <div style="font-size:32px;margin-bottom:8px">📝</div>
        <div style="font-size:14px">Bài học chưa có nội dung chi tiết</div>
      </div>
      @endif
    </div>

    {{-- Navigation --}}
    <div class="ld-nav">
      <a href="/sv/bai-giang/{{ $lhp_id }}"><i class="fa fa-list"></i> Tất cả bài</a>
    </div>
  </div>
</div>

<script>
function toggleStatus(id, btn) {
  fetch('/sv/bai-giang/hoan-thanh/' + id, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
  }).then(r => r.json()).then(data => {
    if (data.success) {
      if (data.status == 2) {
        btn.className = 'ld-complete-btn done';
        btn.innerHTML = '<i class="fa fa-check-circle"></i> Đã hoàn thành';
      } else {
        btn.className = 'ld-complete-btn pending';
        btn.innerHTML = '<i class="fa fa-circle-o"></i> Đánh dấu hoàn thành';
      }
    }
  });
}
</script>
@stop
