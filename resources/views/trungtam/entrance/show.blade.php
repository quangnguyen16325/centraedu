@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.ctr-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;margin-bottom:12px}
.ctr-card h4{font-size:15px;font-weight:600;color:#1e293b;margin:0 0 12px;border-bottom:1px solid #f1f5f9;padding-bottom:8px}
.ctr-q{padding:12px 14px;border-radius:8px;border:1px solid #f1f5f9;margin-bottom:8px;background:#fafbfc}
.ctr-answer{padding:4px 10px;margin:2px 0;border-radius:6px;font-size:13px}
.ctr-answer-correct{background:#d1fae5;border-left:3px solid #10b981}
.ctr-answer-wrong{background:#f8fafc;border-left:3px solid #e2e8f0}
.ctr-stat{background:#f8fafc;border-radius:10px;padding:14px;text-align:center;border:1px solid #e2e8f0}
.entrance-linked-notice{font-size:13px;line-height:1.6;color:#475569}
</style>
<div class="col-md-10 col-md-offset-1">
    <x-center.page-header
        :title="$test->title"
        :description="'Đề thi #' . ($test->exam_id ?? '—') . ' · ' . $test->duration_minutes . ' phút'"
        icon="fa-clipboard"
        action-url="/admincp/center/kiem-tra-dau-vao/quan-ly"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />
    @if(session('flash_message'))<div class="alert alert-success" style="border-radius:8px">{{ session('flash_message') }}</div>@endif
    @if(!$test->exam_id)
    <div class="row" style="margin-bottom:12px">
        <div class="col-md-12"><div class="ctr-stat"><div style="font-size:24px;font-weight:700;color:#1e293b">{{ $results['total'] }}</div><div style="font-size:11px;color:#64748b">Tổng lượt làm bài</div></div></div>
    </div>
    @endif
    <div class="ctr-card">
        <h4><i class="fa fa-cog"></i> Cập nhật bài kiểm tra đầu vào</h4>
        @if($errors->any())<div class="alert alert-danger">Vui lòng kiểm tra các trường được đánh dấu bên dưới.</div>@endif
        <form action="/admincp/center/kiem-tra-dau-vao/{{ $test->id }}/sua" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
        @include('trungtam.entrance.partials.form-fields')
        <div class="ctr-form-actions">
            <a href="/admincp/center/kiem-tra-dau-vao/quan-ly" class="ctr-btn-cancel">Hủy</a>
            <button type="submit" class="ctr-btn-save"><i class="fa fa-save"></i> Cập nhật</button>
        </div>
        </form>
    </div>
    @if($test->exam_id)
    <div class="ctr-card entrance-linked-notice">
        <h4><i class="fa fa-file-text-o"></i> Đề thi liên kết</h4>
        <p>Đề đang chọn: <strong>{{ $test->exam_title ?? 'Không tìm thấy đề thi' }}</strong>. Tên, mô tả và thời gian mở trên form này cập nhật trực tiếp đề thi. Câu hỏi, thời lượng và trạng thái phát hành được quản lý trong phân hệ Đề Thi.</p>
        <a href="/admincp/center/thi/{{ $test->exam_id }}" class="btn btn-default"><i class="fa fa-external-link"></i> Mở đề thi</a>
        <a href="{{ route('ad.center.kqdauvao.index', ['exam_id' => $test->exam_id]) }}" class="btn btn-default"><i class="fa fa-bar-chart"></i> Xem kết quả</a>
    </div>
    @else
    <div class="ctr-card">
        <h4><i class="fa fa-list-ol"></i> Câu hỏi ({{ count($questions) }})</h4>
        @foreach($questions as $i => $q)
        <div class="ctr-q" id="etq-{{ $q->id }}">
            <div style="display:flex;justify-content:space-between"><div><strong style="color:#d97706">Câu {{ $i+1 }}.</strong> {{ $q->content }} <span style="font-size:11px;color:#94a3b8">({{ $q->points }}đ)</span></div>
            <button class="btn btn-xs btn-danger" style="border-radius:6px" onclick="if(confirm('Xoá?'))$.post('/admincp/center/kiem-tra-dau-vao/cau-hoi/{{ $q->id }}/xoa',{_token:'{{ csrf_token() }}'},function(){$('#etq-{{ $q->id }}').fadeOut()})"><i class="fa fa-trash"></i></button></div>
            @foreach($q->answers as $a)<div class="ctr-answer {{ $a->is_correct ? 'ctr-answer-correct' : 'ctr-answer-wrong' }}">{{ $a->is_correct ? '✓' : '○' }} {{ $a->content }}</div>@endforeach
        </div>
        @endforeach
    </div>
    <div class="ctr-card">
        <h4><i class="fa fa-plus-circle"></i> Thêm câu hỏi</h4>
        <form action="/admincp/center/kiem-tra-dau-vao/{{ $test->id }}/them-cau-hoi" method="POST">@csrf
        <div class="form-group"><label>Nội dung *</label><textarea name="content" class="form-control" style="border-radius:8px" rows="2" required></textarea></div>
        <div class="row"><div class="col-md-6"><div class="form-group"><label>Điểm</label><input type="number" name="points" class="form-control" style="border-radius:8px" value="1"></div></div><div class="col-md-6"><div class="form-group"><label>Giải thích</label><input type="text" name="explanation" class="form-control" style="border-radius:8px"></div></div></div>
        <label>Đáp án</label>
        @for($j=0;$j<4;$j++)<div style="display:flex;gap:8px;margin-bottom:4px"><input type="text" name="answer_content[]" class="form-control" style="border-radius:8px" placeholder="{{ chr(65+$j) }}" {{ $j<2?'required':'' }}><label style="display:flex;align-items:center;gap:4px;white-space:nowrap"><input type="checkbox" name="correct_answers[]" value="{{ $j }}"> Đúng</label></div>@endfor
        <button type="submit" class="btn btn-success" style="border-radius:8px;margin-top:8px"><i class="fa fa-plus"></i> Thêm</button>
        </form>
    </div>
    @endif
</div>
@stop
