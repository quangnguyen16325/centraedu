@extends('admincp.ad_master')
@section('title', 'Duyệt ảnh đại diện')
@section('content')
<div class="col-md-12">
  <div class="x_panel">
    <div class="x_title">
      <h2><i class="fa fa-image"></i> Duyệt ảnh đại diện</h2>
      <div class="clearfix"></div>
    </div>
    <div class="x_content">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active">
          <a href="#tab-sv" role="tab" data-toggle="tab">
            <i class="fa fa-users"></i> Sinh viên
            @if($pendingSv->count()) <span class="badge" style="background:#e74c3c">{{ $pendingSv->count() }}</span> @endif
          </a>
        </li>
        <li role="presentation">
          <a href="#tab-gv" role="tab" data-toggle="tab">
            <i class="fa fa-user-tie"></i> Giảng viên
            @if($pendingGv->count()) <span class="badge" style="background:#e74c3c">{{ $pendingGv->count() }}</span> @endif
          </a>
        </li>
      </ul>

      <div class="tab-content" style="padding-top:20px">
        {{-- SV Tab --}}
        <div role="tabpanel" class="tab-pane active" id="tab-sv">
          @if($pendingSv->isEmpty())
            <div class="alert alert-info">Không có yêu cầu nào đang chờ duyệt.</div>
          @else
            <div class="row">
              @foreach($pendingSv as $sv)
              <div class="col-md-4 col-sm-6" style="margin-bottom:20px">
                <div class="panel panel-default" style="border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1)">
                  <div class="panel-heading" style="background:#f8fafc; padding:12px 16px">
                    <strong>{{ $sv->hodem }} {{ $sv->ten }}</strong>
                    <br><small class="text-muted">MSV: {{ $sv->masv }} &bull; {{ \Carbon\Carbon::parse($sv->avatar_pending_at)->diffForHumans() }}</small>
                  </div>
                  <div class="panel-body text-center" style="padding:16px">
                    <div style="display:flex; align-items:center; justify-content:center; gap:20px">
                      <div>
                        <small class="text-muted">Hiện tại</small><br>
                        <img src="{{ $sv->avatar_url ?: $sv->anhthe ?: '/images/default_avatar.png' }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0" onerror="this.src='/images/default_avatar.png'">
                      </div>
                      <div style="font-size:24px; color:#94a3b8">→</div>
                      <div>
                        <small class="text-muted">Ảnh mới</small><br>
                        <img src="{{ $sv->avatar_pending }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #3b82f6" onerror="this.src='/images/default_avatar.png'">
                      </div>
                    </div>
                  </div>
                  <div class="panel-footer text-center" style="background:#f8fafc; padding:12px">
                    <form action="/admincp/avatar-moderation/approve" method="POST" style="display:inline">
                      @csrf
                      <input type="hidden" name="type" value="sv">
                      <input type="hidden" name="id" value="{{ $sv->masv }}">
                      <button class="btn btn-success btn-sm" style="border-radius:8px"><i class="fa fa-check"></i> Duyệt</button>
                    </form>
                    <button class="btn btn-danger btn-sm btn-reject" style="border-radius:8px" data-type="sv" data-id="{{ $sv->masv }}" data-name="{{ $sv->hodem }} {{ $sv->ten }}">
                      <i class="fa fa-times"></i> Từ chối
                    </button>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          @endif
        </div>

        {{-- GV Tab --}}
        <div role="tabpanel" class="tab-pane" id="tab-gv">
          @if($pendingGv->isEmpty())
            <div class="alert alert-info">Không có yêu cầu nào đang chờ duyệt.</div>
          @else
            <div class="row">
              @foreach($pendingGv as $gv)
              <div class="col-md-4 col-sm-6" style="margin-bottom:20px">
                <div class="panel panel-default" style="border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1)">
                  <div class="panel-heading" style="background:#f8fafc; padding:12px 16px">
                    <strong>{{ $gv->hodem }} {{ $gv->ten }}</strong>
                    <br><small class="text-muted">ID: {{ $gv->id }} &bull; {{ \Carbon\Carbon::parse($gv->avatar_pending_at)->diffForHumans() }}</small>
                  </div>
                  <div class="panel-body text-center" style="padding:16px">
                    <div style="display:flex; align-items:center; justify-content:center; gap:20px">
                      <div>
                        <small class="text-muted">Hiện tại</small><br>
                        <img src="{{ $gv->avatar_url ?: '/images/avatar_male.png' }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0" onerror="this.src='/images/avatar_male.png'">
                      </div>
                      <div style="font-size:24px; color:#94a3b8">→</div>
                      <div>
                        <small class="text-muted">Ảnh mới</small><br>
                        <img src="{{ $gv->avatar_pending }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #3b82f6" onerror="this.src='/images/avatar_male.png'">
                      </div>
                    </div>
                  </div>
                  <div class="panel-footer text-center" style="background:#f8fafc; padding:12px">
                    <form action="/admincp/avatar-moderation/approve" method="POST" style="display:inline">
                      @csrf
                      <input type="hidden" name="type" value="gv">
                      <input type="hidden" name="id" value="{{ $gv->id }}">
                      <button class="btn btn-success btn-sm" style="border-radius:8px"><i class="fa fa-check"></i> Duyệt</button>
                    </form>
                    <button class="btn btn-danger btn-sm btn-reject" style="border-radius:8px" data-type="gv" data-id="{{ $gv->id }}" data-name="{{ $gv->hodem }} {{ $gv->ten }}">
                      <i class="fa fa-times"></i> Từ chối
                    </button>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="/admincp/avatar-moderation/reject" method="POST">
        @csrf
        <input type="hidden" name="type" id="reject-type">
        <input type="hidden" name="id" id="reject-id">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><i class="fa fa-times-circle text-danger"></i> Từ chối ảnh đại diện</h4>
        </div>
        <div class="modal-body">
          <p>Từ chối ảnh đại diện của <strong id="reject-name"></strong></p>
          <div class="form-group">
            <label>Lý do từ chối:</label>
            <select class="form-control" id="reject-reason-select" onchange="if(this.value!='custom'){document.getElementById('reject-reason').value=this.value}else{document.getElementById('reject-reason').value='';document.getElementById('reject-reason').focus()}">
              <option value="Ảnh không rõ mặt">Ảnh không rõ mặt</option>
              <option value="Ảnh không phải chân dung">Ảnh không phải chân dung</option>
              <option value="Ảnh không phù hợp">Ảnh không phù hợp</option>
              <option value="Ảnh chất lượng thấp">Ảnh chất lượng thấp</option>
              <option value="custom">Lý do khác...</option>
            </select>
          </div>
          <div class="form-group">
            <textarea class="form-control" name="reason" id="reject-reason" rows="2" placeholder="Chi tiết lý do">Ảnh không rõ mặt</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-danger"><i class="fa fa-times"></i> Từ chối</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(function(){
  $('.btn-reject').click(function(){
    $('#reject-type').val($(this).data('type'));
    $('#reject-id').val($(this).data('id'));
    $('#reject-name').text($(this).data('name'));
    $('#reject-reason').val('Ảnh không rõ mặt');
    $('#reject-reason-select').val('Ảnh không rõ mặt');
    $('#rejectModal').modal('show');
  });
});
</script>
@endsection
