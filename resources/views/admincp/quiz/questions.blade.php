@extends('admincp.ad_master')
@section('content')
<div class="col-md-10 col-md-offset-1">
    <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);border-radius:12px;padding:20px 24px;margin-bottom:16px;color:#fff">
        <h3 style="margin:0 0 4px">📋 Câu hỏi — {{ $quiz->title }}</h3>
        <small>{{ $lesson->noidung_chuong ?? '' }}</small>
    </div>
    @if(session('flash_message'))<div class="alert alert-success">{{ session('flash_message') }}</div>@endif

    @foreach($questions as $i => $q)
    <div style="background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:14px 16px;margin-bottom:8px">
        <div style="display:flex;justify-content:space-between">
            <div><strong>Câu {{ $i+1 }}.</strong> {{ $q->content }}
                <span style="color:#6366f1;font-size:11px;margin-left:8px">({{ $q->type }} · {{ $q->points }} đ)</span>
            </div>
            <a href="{{ route('ad.quiz.deleteQuestion', $q->id) }}" class="btn btn-xs btn-danger" style="border-radius:6px" onclick="return confirm('Xoá?')">Xoá</a>
        </div>
        @if(isset($answers[$q->id]))
        <ul style="margin-top:6px;padding-left:20px;font-size:13px">
            @foreach($answers[$q->id] as $a)
            <li style="{{ $a->is_correct ? 'color:#059669;font-weight:600' : 'color:#64748b' }}">{{ $a->content }} @if($a->is_correct) ✓ @endif</li>
            @endforeach
        </ul>
        @endif
        @if($q->explanation)<div style="font-size:12px;color:#94a3b8;margin-top:4px">💡 {{ $q->explanation }}</div>@endif
    </div>
    @endforeach

    <div style="background:#fff;border-radius:10px;border:1px solid #e2e8f0;padding:20px;margin-top:16px">
        <h4>➕ Thêm câu hỏi</h4>
        <form method="POST" action="{{ route('ad.quiz.storeQuestion', $quiz->id) }}">@csrf
            <div class="form-group"><label>Loại</label>
                <select name="type" class="form-control" style="width:200px;border-radius:8px" id="qType" onchange="toggleAnswers()">
                    <option value="multiple_choice">Trắc nghiệm</option>
                    <option value="true_false">Đúng/Sai</option>
                </select>
            </div>
            <div class="form-group"><label>Nội dung câu hỏi *</label><textarea name="content" class="form-control" rows="2" required style="border-radius:8px"></textarea></div>
            <div class="row"><div class="col-md-6 form-group"><label>Giải thích</label><input type="text" name="explanation" class="form-control" style="border-radius:8px"></div>
            <div class="col-md-3 form-group"><label>Điểm</label><input type="number" step="0.5" name="points" value="1" class="form-control" style="border-radius:8px"></div></div>

            <div id="mcAnswers">
                <label>Đáp án (chọn đáp án đúng):</label>
                <div class="form-group"><label class="radio-inline"><input type="radio" name="correct_answer" value="0" checked> <input type="text" name="answers[]" class="form-control" placeholder="Đáp án A" style="display:inline-block;width:300px;border-radius:8px"></label></div>
                <div class="form-group"><label class="radio-inline"><input type="radio" name="correct_answer" value="1"> <input type="text" name="answers[]" class="form-control" placeholder="Đáp án B" style="display:inline-block;width:300px;border-radius:8px"></label></div>
                <div class="form-group"><label class="radio-inline"><input type="radio" name="correct_answer" value="2"> <input type="text" name="answers[]" class="form-control" placeholder="Đáp án C" style="display:inline-block;width:300px;border-radius:8px"></label></div>
                <div class="form-group"><label class="radio-inline"><input type="radio" name="correct_answer" value="3"> <input type="text" name="answers[]" class="form-control" placeholder="Đáp án D" style="display:inline-block;width:300px;border-radius:8px"></label></div>
            </div>
            <button type="submit" class="btn btn-primary" style="border-radius:8px"><i class="fa fa-plus"></i> Thêm</button>
        </form>
    </div>
</div>
<script>
function toggleAnswers(){
    var t=document.getElementById('qType').value;
    var mc=document.getElementById('mcAnswers');
    if(t==='true_false'){
        mc.innerHTML='<label>Đáp án đúng:</label><div class="form-group"><label class="radio-inline"><input type="radio" name="correct_answer" value="0" checked> <input type="hidden" name="answers[]" value="Đúng">Đúng</label> <label class="radio-inline"><input type="radio" name="correct_answer" value="1"> <input type="hidden" name="answers[]" value="Sai">Sai</label></div>';
    }
}
</script>
@stop
