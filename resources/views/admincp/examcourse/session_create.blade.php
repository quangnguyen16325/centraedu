@extends('admincp.ad_master')
@section('content')
<style>
.form-header { background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.form-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
.form-card { background:#fff; border-radius:10px; border:1px solid #e2e8f0; padding:22px; margin-bottom:16px; }
.form-card label { font-weight:600; font-size:12px; color:#475569; text-transform:uppercase; margin-bottom:4px; }
.back-link { color:rgba(255,255,255,0.7); text-decoration:none; font-size:12px; }
.back-link:hover { color:#fff; }
</style>

<div class="col-md-8 col-md-offset-2">
    <div class="form-header">
        <a href="{{ route('ad.examcourse.detail', $exam->hp_id) }}#cuoiky" class="back-link"><i class="fa fa-arrow-left"></i> Quay lại</a>
        <h2 style="margin-top:8px"><i class="fa fa-calendar-plus-o"></i> Tạo đợt thi mới</h2>
        <div style="opacity:0.85; font-size:13px">{{ $exam->tenhocphan }} — {{ $exam->title }}</div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $e) <p>{{ $e }}</p> @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('ad.examsession.store') }}">
        @csrf
        <input type="hidden" name="exam_id" value="{{ $exam->id }}">

        <div class="form-card">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Lớp học phần *</label>
                        <select name="lophocphan_id" class="form-control" required style="border-radius:6px">
                            <option value="">-- Chọn lớp HP --</option>
                            @foreach($lhpList as $lhp)
                            <option value="{{ $lhp->id }}">{{ $lhp->tenlop }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Thời gian bắt đầu *</label>
                        <input type="datetime-local" name="start_time" class="form-control" required style="border-radius:6px">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Thời gian kết thúc *</label>
                        <input type="datetime-local" name="end_time" class="form-control" required style="border-radius:6px">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Địa điểm thi</label>
                        <input type="text" name="location" class="form-control" placeholder="VD: Phòng A101" style="border-radius:6px">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Số lần thi tối đa *</label>
                        <input type="number" name="max_attempts" class="form-control" value="1" min="1" required style="border-radius:6px">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Cách tính điểm</label>
                        <select name="grading_policy" class="form-control" style="border-radius:6px">
                            <option value="highest">Lấy điểm cao nhất</option>
                            <option value="latest">Lấy lần cuối</option>
                            <option value="average">Trung bình</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-card">
            <label><i class="fa fa-user"></i> Người coi thi</label>
            <div id="proctorList">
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
            </div>
        </div>

        <div class="form-card">
            <div class="form-group">
                <label>Ghi chú</label>
                <textarea name="notes" class="form-control" rows="3" style="border-radius:6px" placeholder="Ghi chú thêm..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="border-radius:8px; width:100%">
            <i class="fa fa-calendar-check-o"></i> Tạo đợt thi
        </button>
    </form>
</div>

<script>
function addProctor() {
    var container = document.getElementById('proctorList');
    var row = container.querySelector('.row').cloneNode(true);
    row.querySelector('select').value = '';
    // Replace add button with remove button
    row.querySelector('.col-md-2').innerHTML = '<button type="button" class="btn btn-danger btn-sm" onclick="this.closest(\'.row\').remove()" style="border-radius:6px; width:100%"><i class="fa fa-minus"></i></button>';
    container.appendChild(row);
}
</script>
@stop
