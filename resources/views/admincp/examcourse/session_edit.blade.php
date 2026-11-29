@extends('admincp.ad_master')
@section('content')
<style>
.form-header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.form-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.form-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:22px; margin-bottom:16px; }
.form-card label { font-weight:600; font-size:12px; color:#475569; text-transform:uppercase; margin-bottom:4px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
</style>

<div class="col-md-8 col-md-offset-2">
    <div class="form-header">
        <a href="{{ route('ad.examcourse.detail', $session->hp_id) }}#cuoiky" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-pencil"></i> Sửa đợt thi</h2>
        <div style="opacity:0.85; font-size:13px">{{ $session->tenhocphan }} — {{ $session->exam_title }}</div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $e) <p>{{ $e }}</p> @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('ad.examsession.update', $session->id) }}">
        @csrf

        <div class="form-card">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Lớp học phần *</label>
                        <select name="lophocphan_id" class="form-control" required style="border-radius:6px">
                            @foreach($lhpList as $lhp)
                            <option value="{{ $lhp->id }}" {{ $session->lophocphan_id == $lhp->id ? 'selected' : '' }}>{{ $lhp->tenlop }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="status" class="form-control" style="border-radius:6px">
                            <option value="scheduled" {{ $session->status == 'scheduled' ? 'selected' : '' }}>Đã lên lịch</option>
                            <option value="open" {{ $session->status == 'open' ? 'selected' : '' }}>Đang mở</option>
                            <option value="closed" {{ $session->status == 'closed' ? 'selected' : '' }}>Đã đóng</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Thời gian bắt đầu *</label>
                        <input type="datetime-local" name="start_time" class="form-control" required style="border-radius:6px"
                               value="{{ \Carbon\Carbon::parse($session->start_time)->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Thời gian kết thúc *</label>
                        <input type="datetime-local" name="end_time" class="form-control" required style="border-radius:6px"
                               value="{{ \Carbon\Carbon::parse($session->end_time)->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Địa điểm thi</label>
                        <input type="text" name="location" class="form-control" value="{{ $session->location }}" style="border-radius:6px">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Số lần thi tối đa *</label>
                        <input type="number" name="max_attempts" class="form-control" value="{{ $session->max_attempts }}" min="1" required style="border-radius:6px">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Cách tính điểm</label>
                        <select name="grading_policy" class="form-control" style="border-radius:6px">
                            <option value="highest" {{ $session->grading_policy == 'highest' ? 'selected' : '' }}>Điểm cao nhất</option>
                            <option value="latest" {{ $session->grading_policy == 'latest' ? 'selected' : '' }}>Lần cuối</option>
                            <option value="average" {{ $session->grading_policy == 'average' ? 'selected' : '' }}>Trung bình</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-card">
            <label><i class="fa fa-user"></i> Người coi thi</label>
            <div id="proctorList">
                @php $hasProctors = false; @endphp
                @foreach($currentProctors as $email)
                @php $hasProctors = true; @endphp
                <div class="row" style="margin-bottom:6px">
                    <div class="col-md-10">
                        <select name="proctors[]" class="form-control" style="border-radius:6px">
                            <option value="">-- Chọn GV --</option>
                            @foreach($gvList as $gv)
                            <option value="{{ $gv->email }}" {{ $email == $gv->email ? 'selected' : '' }}>{{ $gv->hodem }} {{ $gv->ten }} ({{ $gv->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.row').remove()" style="border-radius:6px; width:100%"><i class="fa fa-minus"></i></button>
                    </div>
                </div>
                @endforeach
                @if(!$hasProctors)
                <div class="row" style="margin-bottom:6px">
                    <div class="col-md-10">
                        <select name="proctors[]" class="form-control" style="border-radius:6px">
                            <option value="">-- Chọn GV --</option>
                            @foreach($gvList as $gv)
                            <option value="{{ $gv->email }}">{{ $gv->hodem }} {{ $gv->ten }} ({{ $gv->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-success btn-sm" onclick="addProctor()" style="border-radius:6px; width:100%"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
                @endif
            </div>
            <button type="button" class="btn btn-success btn-sm" onclick="addProctor()" style="border-radius:6px; margin-top:6px"><i class="fa fa-plus"></i> Thêm người coi thi</button>
        </div>

        <div class="form-card">
            <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="notes" class="form-control" rows="3" style="border-radius:6px">{{ $session->notes }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="border-radius:8px; width:100%">
            <i class="fa fa-save"></i> Lưu thay đổi
        </button>
    </form>
</div>

<script>
function addProctor() {
    var container = document.getElementById('proctorList');
    var firstRow = container.querySelector('.row');
    var row = firstRow.cloneNode(true);
    row.querySelector('select').value = '';
    row.querySelector('.col-md-2').innerHTML = '<button type="button" class="btn btn-danger btn-sm" onclick="this.closest(\'.row\').remove()" style="border-radius:6px; width:100%"><i class="fa fa-minus"></i></button>';
    container.appendChild(row);
}
</script>
@stop
