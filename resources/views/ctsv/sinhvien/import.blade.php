@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
  <div class="page-title">
    <div class="title_left">
      <h3><i class="fa fa-users"></i> Import Học viên (Sinh viên)</h3>
    </div>
    <div class="title_right">
      <a href="{{ route('ad.danhsachsv') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
    </div>
  </div>

  <div class="clearfix"></div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
      <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
      <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
    </div>
  @endif
  @if(session('import_errors'))
    <div class="alert alert-warning alert-dismissible">
      <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
      <strong>Chi tiết lỗi import:</strong>
      <ul class="mb-0 mt-1">
        @foreach(session('import_errors') as $err)
          <li>Dòng {{ $err['row'] }} ({{ $err['masv'] }}): {{ implode(', ', $err['errors']) }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row">
    <div class="col-md-12">
      <div class="x_panel">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active">
            <a href="#tab-one" data-toggle="tab"><i class="fa fa-user-plus"></i> Thêm 1 sinh viên</a>
          </li>
          <li role="presentation">
            <a href="#tab-bulk" data-toggle="tab"><i class="fa fa-file-csv"></i> Import CSV (Bulk)</a>
          </li>
        </ul>

        <div class="tab-content" style="padding:20px;">

          {{-- TAB 1: Thêm 1 SV --}}
          <div role="tabpanel" class="tab-pane active" id="tab-one">
            <h4 class="mb-3">Thêm mới 1 sinh viên</h4>
            <form method="POST" action="{{ route('ctsv.sinhvien.store-one') }}">
              @csrf
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group {{ $errors->has('masv') ? 'has-error' : '' }}">
                    <label>Mã SV <span class="text-danger">*</span></label>
                    <input type="text" name="masv" class="form-control" value="{{ old('masv') }}" placeholder="VD: SV2024001" required>
                    @if($errors->has('masv'))<span class="help-block">{{ $errors->first('masv') }}</span>@endif
                  </div>
                  <div class="form-group {{ $errors->has('hodem') ? 'has-error' : '' }}">
                    <label>Họ đệm <span class="text-danger">*</span></label>
                    <input type="text" name="hodem" class="form-control" value="{{ old('hodem') }}" placeholder="VD: Nguyễn Văn" required>
                    @if($errors->has('hodem'))<span class="help-block">{{ $errors->first('hodem') }}</span>@endif
                  </div>
                  <div class="form-group {{ $errors->has('ten') ? 'has-error' : '' }}">
                    <label>Tên <span class="text-danger">*</span></label>
                    <input type="text" name="ten" class="form-control" value="{{ old('ten') }}" placeholder="VD: An" required>
                    @if($errors->has('ten'))<span class="help-block">{{ $errors->first('ten') }}</span>@endif
                  </div>
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="sv@example.com">
                  </div>
                  <div class="form-group">
                    <label>Ngày sinh <small class="text-muted">(DD/MM/YYYY)</small></label>
                    <input type="text" name="ngaysinh" class="form-control" value="{{ old('ngaysinh') }}" placeholder="01/01/2000">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Giới tính</label>
                    <select name="gioitinh" class="form-control">
                      <option value="">-- Chọn --</option>
                      <option value="Nam" {{ old('gioitinh') == 'Nam' ? 'selected' : '' }}>Nam</option>
                      <option value="Nu" {{ old('gioitinh') == 'Nu' ? 'selected' : '' }}>Nữ</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Điện thoại</label>
                    <input type="text" name="dienthoai" class="form-control" value="{{ old('dienthoai') }}" placeholder="0901234567">
                  </div>
                  <div class="form-group">
                    <label>Địa chỉ</label>
                    <input type="text" name="diachi" class="form-control" value="{{ old('diachi') }}" placeholder="Số nhà, đường, phường/xã, tỉnh">
                  </div>
                  <div class="form-group">
                    <label>Quê quán</label>
                    <input type="text" name="queque" class="form-control" value="{{ old('queque') }}" placeholder="Tỉnh/thành phố quê quán">
                  </div>
                  <div class="form-group">
                    <label>Gán vào lớp sinh hoạt <small class="text-muted">(tùy chọn)</small></label>
                    <select name="lopsh_id" class="form-control">
                      <option value="">-- Không gán --</option>
                      @foreach($lopsh as $lop)
                        <option value="{{ $lop->id }}">{{ $lop->tenlop }} {{ $lop->khoaK ? '(K'.$lop->khoaK.')' : '' }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Thêm sinh viên</button>
              </div>
            </form>
          </div>{{-- end tab-one --}}

          {{-- TAB 2: Bulk CSV --}}
          <div role="tabpanel" class="tab-pane" id="tab-bulk">
            <div class="row">
              <div class="col-md-7">
                <h4>Upload file CSV</h4>

                {{-- Download template --}}
                <div class="alert alert-info">
                  <i class="fa fa-info-circle"></i>
                  <strong>Bước 1:</strong> Tải file mẫu CSV, điền thông tin sinh viên rồi upload lên.
                  <br>
                  <a href="{{ route('ctsv.sinhvien.csv-template') }}" class="btn btn-sm btn-info mt-2">
                    <i class="fa fa-download"></i> Tải file mẫu CSV
                  </a>
                </div>

                <div class="alert alert-warning" style="font-size:13px;">
                  <strong>Các cột bắt buộc:</strong> <code>masv</code>, <code>hodem</code>, <code>ten</code><br>
                  <strong>Tùy chọn:</strong> email, ngaysinh (DD/MM/YYYY), gioitinh (Nam/Nu), dienthoai, diachi, queque, cmnd, dan_toc<br>
                  <strong>Dung lượng tối đa:</strong> 5MB | File phải có đuôi <code>.csv</code>
                </div>

                @if($errors->has('csv_file'))
                  <div class="alert alert-danger">{{ $errors->first('csv_file') }}</div>
                @endif

                <form method="POST" action="{{ route('ctsv.sinhvien.csv-upload') }}" enctype="multipart/form-data"
                      id="csv-upload-form">
                  @csrf
                  <div class="form-group">
                    <label><strong>Bước 2:</strong> Chọn file CSV</label>
                    <div class="upload-drop-zone" id="drop-zone"
                         style="border:2px dashed #aaa;border-radius:8px;padding:30px;text-align:center;cursor:pointer;background:#fafafa;">
                      <i class="fa fa-cloud-upload fa-3x text-muted"></i>
                      <p class="text-muted mt-2">Kéo thả file CSV vào đây hoặc click để chọn</p>
                      <input type="file" name="csv_file" id="csv_file" accept=".csv,.txt" style="display:none">
                      <p id="file-name-display" class="text-primary" style="display:none;font-weight:bold;"></p>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success btn-lg" id="upload-btn" disabled>
                    <i class="fa fa-upload"></i> Upload & Xem trước
                  </button>
                </form>
              </div>
              <div class="col-md-5">
                <h4>Hướng dẫn</h4>
                <ol style="font-size:13px;line-height:1.8;">
                  <li>Tải file mẫu CSV, mở bằng Excel hoặc Google Sheets</li>
                  <li>Điền thông tin sinh viên (cột bắt buộc: masv, hodem, ten)</li>
                  <li>Lưu file với định dạng CSV (UTF-8)</li>
                  <li>Upload file lên, hệ thống sẽ hiển thị <strong>preview</strong> để bạn xem trước</li>
                  <li>Tại trang preview, chọn:<br>
                    &nbsp;&nbsp;• Ghi đè SV trùng hay bỏ qua<br>
                    &nbsp;&nbsp;• Gán vào lớp sinh hoạt (tuỳ chọn)</li>
                  <li>Nhấn <strong>Xác nhận Import</strong> để lưu vào database</li>
                </ol>
                <div class="alert alert-success" style="font-size:12px;">
                  <i class="fa fa-shield"></i>
                  File CSV gốc sẽ được lưu trữ trên Cloudflare R2 để phục vụ kiểm tra/audit sau này.
                </div>
              </div>
            </div>
          </div>{{-- end tab-bulk --}}

        </div>{{-- end tab-content --}}
      </div>
    </div>
  </div>
</div>

<script>
  var dropZone   = document.getElementById('drop-zone');
  var fileInput  = document.getElementById('csv_file');
  var uploadBtn  = document.getElementById('upload-btn');
  var fileDisplay = document.getElementById('file-name-display');

  dropZone.addEventListener('click', function () { fileInput.click(); });

  fileInput.addEventListener('change', function () {
    if (fileInput.files.length) {
      fileDisplay.textContent = '✔ ' + fileInput.files[0].name;
      fileDisplay.style.display = 'block';
      uploadBtn.disabled = false;
      dropZone.style.borderColor = '#5cb85c';
    }
  });

  dropZone.addEventListener('dragover', function (e) {
    e.preventDefault();
    dropZone.style.background = '#e8f5e9';
  });
  dropZone.addEventListener('dragleave', function () {
    dropZone.style.background = '#fafafa';
  });
  dropZone.addEventListener('drop', function (e) {
    e.preventDefault();
    dropZone.style.background = '#fafafa';
    if (e.dataTransfer.files.length) {
      fileInput.files = e.dataTransfer.files;
      fileDisplay.textContent = '✔ ' + e.dataTransfer.files[0].name;
      fileDisplay.style.display = 'block';
      uploadBtn.disabled = false;
      dropZone.style.borderColor = '#5cb85c';
    }
  });
</script>
@endsection
