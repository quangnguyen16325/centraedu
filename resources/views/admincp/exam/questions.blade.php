@extends('admincp.ad_master')
@section('content')
<style>
.q-header { background: linear-gradient(135deg, #059669, #047857); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.q-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 16px; margin-bottom: 12px; }
.q-card .q-num { display: inline-block; background: #3b82f6; color: #fff; width: 28px; height: 28px; border-radius: 50%; text-align: center; line-height: 28px; font-size: 12px; font-weight: 600; margin-right: 8px; }
.q-card .q-content { font-size: 14px; color: #1e293b; }
.q-card .q-answer { font-size: 13px; padding: 4px 0; color: #475569; }
.q-card .q-correct { color: #059669; font-weight: 600; }
.add-form { background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; padding: 20px; }
.answer-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
.answer-row input[type="text"] { flex: 1; }
</style>
<div class="col-md-12">
    <div class="q-header">
        <h2><i class="fa fa-list"></i> Câu hỏi: {{ $exam->title }}</h2>
        <p style="margin:4px 0 0; opacity:0.8; font-size:13px">{{ $exam->tenhocphan ?? '' }} {{ $exam->ten_baihoc ? '• '.$exam->ten_baihoc : '' }} • {{ $questions->count() }} câu</p>
    </div>
    @if(session('flash_message'))
        <div class="alert alert-{{ session('flash_level', 'info') }}">{{ session('flash_message') }}</div>
    @endif

    {{-- Existing questions --}}
    @foreach($questions as $i => $q)
    <div class="q-card">
        <div style="display:flex; justify-content:space-between; align-items:start">
            <div>
                <span class="q-num">{{ $i + 1 }}</span>
                <span class="q-content">{!! $q->content !!}</span>
                <span style="color:#94a3b8; font-size:11px; margin-left:8px">({{ $q->points }} đ, {{ $q->type }})</span>
            </div>
            <a href="{{ route('ad.exam.deleteQuestion', $q->id) }}" class="btn btn-danger btn-xs" onclick="return confirm('Xóa câu hỏi này?')"><i class="fa fa-trash"></i></a>
        </div>
        @if(isset($answers[$q->id]))
        <div style="margin-left:36px; margin-top:8px">
            @foreach($answers[$q->id] as $a)
            <div class="q-answer {{ $a->is_correct ? 'q-correct' : '' }}">
                {{ $a->is_correct ? '✅' : '○' }} {{ $a->content }}
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endforeach

    {{-- Add new question form --}}
    <div class="add-form" style="margin-top:20px">
        <h4 style="margin:0 0 12px; font-size:15px; color:#1e293b"><i class="fa fa-plus"></i> Thêm câu hỏi</h4>
        <form method="POST" action="{{ route('ad.exam.storeQuestion', $exam->id) }}">
            @csrf
            <div class="form-group">
                <label>Loại câu hỏi</label>
                <select name="type" class="form-control" id="qtype" onchange="toggleAnswers()" style="width:220px">
                    <option value="multiple_choice">Trắc nghiệm</option>
                    <option value="true_false">Đúng/Sai</option>
                    <option value="essay">Tự luận</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nội dung câu hỏi *</label>
                <textarea name="content" class="form-control" rows="3" required placeholder="Nhập câu hỏi..."></textarea>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Điểm</label>
                        <input type="number" name="points" class="form-control" value="1" min="0.1" step="0.1">
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="form-group">
                        <label>Giải thích đáp án (tùy chọn)</label>
                        <input type="text" name="explanation" class="form-control" placeholder="Giải thích">
                    </div>
                </div>
            </div>
            <div id="answers-block">
                <label>Đáp án (tick vào đáp án đúng)</label>
                @for($a = 0; $a < 4; $a++)
                <div class="answer-row">
                    <input type="checkbox" name="answers[{{ $a }}][is_correct]" value="1">
                    <input type="text" name="answers[{{ $a }}][content]" class="form-control" placeholder="Đáp án {{ chr(65+$a) }}">
                </div>
                @endfor
            </div>
            <button type="submit" class="btn btn-success" style="border-radius:8px; margin-top:12px"><i class="fa fa-plus"></i> Thêm câu hỏi</button>
        </form>
    </div>
    <a href="{{ route('ad.exam.index') }}" class="btn btn-default" style="border-radius:8px; margin-top:16px">← Quay lại danh sách</a>
</div>
<script>
function toggleAnswers() {
    document.getElementById('answers-block').style.display = document.getElementById('qtype').value === 'essay' ? 'none' : 'block';
}
</script>
@stop
