@extends('sv.sv_master')
@section('content')
<style>
.bg-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px}
.bg-header h2{font-size:20px;font-weight:700;color:#1e293b;margin:0}
.bg-header h2 small{font-size:13px;color:#64748b;font-weight:400}
.bg-progress{background:#f1f5f9;border-radius:12px;padding:16px 20px;margin-bottom:18px;display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.bg-progress-bar-wrap{flex:1;min-width:200px;height:10px;background:#e2e8f0;border-radius:10px;overflow:hidden}
.bg-progress-bar-fill{height:100%;background:linear-gradient(90deg,#3b82f6,#06b6d4);border-radius:10px;transition:width 0.3s}
.bg-progress-text{font-size:14px;font-weight:600;color:#1e293b;white-space:nowrap}
.bg-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:10px;transition:all 0.15s;overflow:hidden}
.bg-card:hover{box-shadow:0 2px 12px rgba(0,0,0,0.06);border-color:#cbd5e1}
.bg-card-row{display:flex;align-items:center;padding:14px 16px;gap:12px;cursor:pointer}
.bg-buoi{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;flex-shrink:0}
.bg-buoi.done{background:linear-gradient(135deg,#059669,#10b981)}
.bg-buoi.overdue{background:linear-gradient(135deg,#dc2626,#ef4444)}
.bg-title{flex:1;font-size:14px;font-weight:600;color:#1e293b}
.bg-title small{display:block;font-size:11px;color:#94a3b8;font-weight:400;margin-top:2px}
.bg-badge{font-size:10px;padding:3px 10px;border-radius:10px;font-weight:600;white-space:nowrap}
.bg-badge-done{background:#dcfce7;color:#16a34a}
.bg-badge-pending{background:#f1f5f9;color:#94a3b8}
.bg-badge-overdue{background:#fee2e2;color:#dc2626}
.bg-badge-learning{background:#fef3c7;color:#d97706}
.bg-actions{display:flex;gap:6px;align-items:center}
.bg-check-btn{width:32px;height:32px;border-radius:8px;border:2px solid #e2e8f0;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.15s;color:#94a3b8;font-size:14px}
.bg-check-btn:hover{border-color:#3b82f6;color:#3b82f6}
.bg-check-btn.checked{background:#059669;border-color:#059669;color:#fff}
.bg-meta{display:flex;gap:12px;font-size:11px;color:#94a3b8;margin-top:4px;flex-wrap:wrap}
.bg-meta span{display:flex;align-items:center;gap:3px}
</style>

<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="bg-header">
      <h2>
        📖 Bài giảng
        @if($hocphan)
         — {{ $hocphan->tenhocphan }}
        <small>({{ $lhp->tenlop }})</small>
        @endif
      </h2>
      <button onclick="window.history.back()" class="btn btn-default btn-sm" style="border-radius:8px"><i class="fa fa-arrow-left"></i> Quay lại</button>
    </div>

    {{-- Progress --}}
    <div class="bg-progress">
      <div class="bg-progress-text">
        📊 Tiến độ: {{ $completedCount }}/{{ $totalCount }} bài
      </div>
      <div class="bg-progress-bar-wrap">
        <div class="bg-progress-bar-fill" style="width:{{ $totalCount > 0 ? round($completedCount/$totalCount*100) : 0 }}%"></div>
      </div>
      <div class="bg-progress-text" style="color:#3b82f6">
        {{ $totalCount > 0 ? round($completedCount/$totalCount*100) : 0 }}%
      </div>
    </div>

    {{-- Lesson list --}}
    @if($lessons->count() > 0)
      @foreach($lessons as $index => $lesson)
        @php
          $comp = $completions[$lesson->id] ?? null;
          $status = $comp ? $comp->trang_thai : 0;
          $today = date('Y-m-d');
          $isOverdue = !empty($lesson->han_hoan_thanh) && $lesson->han_hoan_thanh < $today && $status != 2;
          $taught = $taughtDates[$lesson->id] ?? null;

          if ($status == 2) { $badgeClass = 'bg-badge-done'; $badgeText = '✓ Hoàn thành'; $buoiClass = 'done'; }
          elseif ($isOverdue) { $badgeClass = 'bg-badge-overdue'; $badgeText = '⏰ Quá hạn'; $buoiClass = 'overdue'; }
          elseif ($taught) { $badgeClass = 'bg-badge-learning'; $badgeText = '📖 Đã dạy'; $buoiClass = ''; }
          else { $badgeClass = 'bg-badge-pending'; $badgeText = '○ Chưa học'; $buoiClass = ''; }
        @endphp
        <div class="bg-card" id="lesson-{{ $lesson->id }}">
          <div class="bg-card-row">
            <div class="bg-buoi {{ $buoiClass }}">{{ $lesson->buoi ?: ($index + 1) }}</div>
            <div class="bg-title">
              <a href="/sv/bai-giang/{{ $lhp_id }}/{{ $lesson->id }}" style="color:#1e293b;text-decoration:none">
                {{ $lesson->noidung_chuong }}
              </a>
              <div class="bg-meta">
                @if($taught)
                <span><i class="fa fa-calendar"></i> Đã dạy: {{ date('d/m/Y', strtotime($taught->ngaytao)) }}</span>
                @endif
                @if(!empty($lesson->han_hoan_thanh))
                <span><i class="fa fa-clock-o"></i> Hạn: {{ date('d/m/Y', strtotime($lesson->han_hoan_thanh)) }}</span>
                @endif
                @if(isset($tailieu[$lesson->id]))
                <span><i class="fa fa-paperclip"></i> {{ count($tailieu[$lesson->id]) }} tệp</span>
                @endif
                @if(!empty($lesson->media_url))
                <span><i class="fa fa-play-circle"></i> Có media</span>
                @endif
              </div>
            </div>
            <span class="bg-badge {{ $badgeClass }}">{{ $badgeText }}</span>
            <div class="bg-actions">
              <a href="/sv/bai-giang/{{ $lhp_id }}/{{ $lesson->id }}" class="btn btn-default btn-xs" style="border-radius:6px" title="Xem chi tiết"><i class="fa fa-eye"></i></a>
              <div class="bg-check-btn {{ $status == 2 ? 'checked' : '' }}" onclick="toggleComplete({{ $lesson->id }}, this)" title="{{ $status == 2 ? 'Bỏ hoàn thành' : 'Đánh dấu hoàn thành' }}">
                <i class="fa {{ $status == 2 ? 'fa-check' : 'fa-square-o' }}"></i>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    @else
      <div style="text-align:center;padding:40px;color:#94a3b8">
        <div style="font-size:40px;margin-bottom:12px">📭</div>
        <div style="font-size:15px;font-weight:500">Chưa có bài giảng nào cho học phần này</div>
        <div style="font-size:13px;margin-top:4px">Liên hệ giảng viên để biết thêm chi tiết</div>
      </div>
    @endif
  </div>
</div>

<script>
function toggleComplete(lessonId, btn) {
  fetch('/sv/bai-giang/hoan-thanh/' + lessonId, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
  }).then(r => r.json()).then(data => {
    if (data.success) {
      if (data.status == 2) {
        btn.classList.add('checked');
        btn.innerHTML = '<i class="fa fa-check"></i>';
        btn.title = 'Bỏ hoàn thành';
      } else {
        btn.classList.remove('checked');
        btn.innerHTML = '<i class="fa fa-square-o"></i>';
        btn.title = 'Đánh dấu hoàn thành';
      }
      // Reload to update progress bar
      setTimeout(() => location.reload(), 300);
    }
  });
}
</script>
@stop
