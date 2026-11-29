@extends("trungtam.center_gv_master")
@section("page_title", "Chấm bài thi cuối HP")
@section("content")
<style>
.grade-panel { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; }
.panel-header { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f1f5f9; }
.panel-header h4 { margin: 0; font-size: 16px; font-weight: 700; color: #1e293b; flex: 1; }
.class-group { border: 1px solid #e2e8f0; border-radius: 14px; background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%); margin-bottom: 16px; overflow: hidden; }
.class-group-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
.class-group-title { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.class-group-title strong { font-size: 14px; color: #0f172a; }
.class-group-title span { font-size: 11px; color: #64748b; }
.class-group-count { background: #dcfce7; color: #166534; font-size: 11px; font-weight: 700; padding: 5px 10px; border-radius: 999px; }
.type-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; }
.icon-exam { background: #dcfce7; color: #059669; }
.class-group-body { padding: 10px; }
.status-row { display: flex; justify-content: space-between; align-items: center; padding: 12px; border-radius: 10px; background: #fff; border: 1px solid #f1f5f9; margin-bottom: 8px; transition: all 0.2s; }
.status-row:hover { border-color: #e2e8f0; background: #f8fafc; }
.item-info { flex: 1; min-width: 0; }
.item-title { font-weight: 700; font-size: 13px; color: #1e293b; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.item-meta { font-size: 11px; color: #94a3b8; display: block; margin-top: 2px; }
.action-chip { background: #dcfce7; color: #166534; font-size: 11px; font-weight: 700; padding: 5px 10px; border-radius: 999px; }
.action-btn { border: none; width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; transition: all 0.2s; cursor: pointer; text-decoration: none; }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="grade-panel">
            <div class="panel-header">
                <div class="type-icon icon-exam"><i class="fa fa-pencil-square-o"></i></div>
                <h4>Chấm bài thi cuối HP</h4>
                <span class="badge" style="background:#dcfce7;color:#166534">{{ count($exams) }}</span>
            </div>

            @php
                $groupedExams = collect($exams)->groupBy(function ($item) {
                    return ($item->display_ten_lop ?? null) ?: ($item->ten_lop ?? null) ?: 'Lớp độc lập';
                });
            @endphp

            <div>
                @forelse($groupedExams as $className => $classExams)
                    <div class="class-group">
                        <div class="class-group-header">
                            <div class="class-group-title">
                                <strong>{{ $className }}</strong>
                                <span>Nhóm bài thi có bài nộp cần xem hoặc chấm</span>
                            </div>
                            <span class="class-group-count">{{ $classExams->count() }} bài thi</span>
                        </div>
                        <div class="class-group-body">
                            @foreach($classExams as $e)
                                <div class="status-row">
                                    <div class="item-info">
                                        <span class="item-title" title="{{ $e->title }}">{{ $e->title }}</span>
                                        <span class="item-meta">Ngày tạo: {{ date('d/m/Y', strtotime($e->created_at)) }} · Điểm tự luận: {{ number_format((float) ($e->essay_score ?? 0), 1) }}đ</span>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:8px">
                                        <span class="action-chip">{{ (int) ($e->pending_count ?? 0) }} bài cần xem</span>
                                        <a href="{{ route('center.gv.exam.attempts', ['examId' => $e->id, 'from' => 'marking']) }}" class="action-btn" style="background:#f8fafc; color:#059669; border:1px solid #e2e8f0" title="Xem bài nộp">
                                            <i class="fa fa-inbox"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div style="text-align:center; padding:40px; color:#cbd5e1">
                        <i class="fa fa-folder-open-o" style="font-size:32px; display:block; margin-bottom:8px"></i>
                        Chưa có bài thi nào cần chấm
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
