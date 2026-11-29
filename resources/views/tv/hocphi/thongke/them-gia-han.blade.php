@extends('admincp.ad_master')
@section('content')
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2><i class="fa fa-plus-circle"></i> Thêm trường hợp gia hạn học phí</h2>
        <a href="{{ route('ad.getMienGiamGiaHan') }}" class="btn btn-default pull-right"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">

        {{-- Tabs --}}
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active">
            <a href="#tab-single" aria-controls="tab-single" role="tab" data-toggle="tab">
              <i class="fa fa-user-plus"></i> Thêm 1 SV
            </a>
          </li>
          <li role="presentation">
            <a href="#tab-batch" aria-controls="tab-batch" role="tab" data-toggle="tab">
              <i class="fa fa-file-excel-o"></i> Thêm batch CSV
            </a>
          </li>
        </ul>

        <div class="tab-content" style="padding-top: 20px;">

          {{-- ========== TAB 1: SINGLE ========== --}}
          <div role="tabpanel" class="tab-pane active" id="tab-single">
            <form method="POST" action="{{ route('ad.postThemGiaHanSingle') }}" class="form-horizontal">
              @csrf
              <div class="form-group">
                <label class="control-label col-md-3">Học kỳ - Năm học</label>
                <div class="col-md-3">
                  <select name="hocky" class="form-control">
                    <option value="1" {{ ($nhHienhanh->hocky ?? '') == '1' ? 'selected' : '' }}>Học kỳ 1</option>
                    <option value="2" {{ ($nhHienhanh->hocky ?? '') == '2' ? 'selected' : '' }}>Học kỳ 2</option>
                    <option value="3" {{ ($nhHienhanh->hocky ?? '') == '3' ? 'selected' : '' }}>Học kỳ hè</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <select name="namhoc" class="form-control">
                    @php $arr = []; @endphp
                    @foreach ($namhoc as $item)
                      @php
                        if (in_array($item['id'], $arr)) continue;
                        $arr[] = $item['id'];
                      @endphp
                      <option value="{{ $item['id'] }}" {{ ($nhHienhanh->id ?? '') == $item['id'] ? 'selected' : '' }}>
                        Năm học {{ $item['nambatdau'] }} - {{ $item['namketthuc'] }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Mã sinh viên <span class="text-danger">*</span></label>
                <div class="col-md-6">
                  <input type="text" name="masv" class="form-control" placeholder="VD: 20IT001" required
                         id="single-masv" style="text-transform: uppercase;">
                  <span id="single-masv-status" style="font-size: 12px;"></span>
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-md-3">Lý do gia hạn <span class="text-danger">*</span></label>
                <div class="col-md-6">
                  <textarea name="mota" class="form-control" rows="2" placeholder="Nhập lý do gia hạn" required></textarea>
                </div>
              </div>

              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-md-offset-3">
                  <button type="submit" class="btn btn-success" id="btn-single-submit">
                    <i class="fa fa-plus"></i> Thêm gia hạn
                  </button>
                </div>
              </div>
            </form>
          </div>

          {{-- ========== TAB 2: BATCH CSV ========== --}}
          <div role="tabpanel" class="tab-pane" id="tab-batch">

            {{-- Step 1: Download template + Upload --}}
            <div id="batch-step-upload">
              <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                <strong>Hướng dẫn:</strong>
                Tải file mẫu CSV, điền dữ liệu theo đúng format rồi upload lên.
                File CSV cần có 2 cột: <code>masv</code> (mã sinh viên) và <code>description</code> (lý do gia hạn).
              </div>

              <div class="row">
                <div class="col-md-6">
                  <a href="javascript:void(0)" id="btn-download-template" class="btn btn-primary">
                    <i class="fa fa-download"></i> Tải file CSV mẫu
                  </a>
                </div>
              </div>

              <hr>

              <div class="form-group">
                <label><i class="fa fa-upload"></i> Chọn file CSV để upload:</label>
                <input type="file" id="csv-file-input" accept=".csv" class="form-control" style="max-width: 400px;">
              </div>

              <div id="csv-parse-error" class="alert alert-danger" style="display:none;"></div>
            </div>

            {{-- Step 2: Preview --}}
            <div id="batch-step-preview" style="display:none;">
              <h4><i class="fa fa-eye"></i> Preview dữ liệu (<span id="preview-count">0</span> dòng)</h4>

              <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-3">
                  <label>Học kỳ</label>
                  <select id="batch-hocky" class="form-control">
                    <option value="1" {{ ($nhHienhanh->hocky ?? '') == '1' ? 'selected' : '' }}>Học kỳ 1</option>
                    <option value="2" {{ ($nhHienhanh->hocky ?? '') == '2' ? 'selected' : '' }}>Học kỳ 2</option>
                    <option value="3" {{ ($nhHienhanh->hocky ?? '') == '3' ? 'selected' : '' }}>Học kỳ hè</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label>Năm học</label>
                  <select id="batch-namhoc" class="form-control">
                    @php $arr2 = []; @endphp
                    @foreach ($namhoc as $item)
                      @php
                        if (in_array($item['id'], $arr2)) continue;
                        $arr2[] = $item['id'];
                      @endphp
                      <option value="{{ $item['id'] }}"
                              data-nambatdau="{{ $item['nambatdau'] }}"
                              data-namketthuc="{{ $item['namketthuc'] }}"
                              {{ ($nhHienhanh->id ?? '') == $item['id'] ? 'selected' : '' }}>
                        Năm học {{ $item['nambatdau'] }} - {{ $item['namketthuc'] }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3" style="padding-top: 24px;">
                  <div id="past-semester-alert" class="alert alert-warning" style="display:none; padding: 6px 10px; margin:0;">
                    <i class="fa fa-exclamation-triangle"></i> <strong>Cảnh báo:</strong> Đây là học kỳ trong quá khứ!
                  </div>
                </div>
              </div>

              <div id="validation-summary" style="margin-bottom: 10px;"></div>

              <div style="max-height: 400px; overflow-y: auto;">
                <table class="table table-striped table-bordered" id="preview-table">
                  <thead>
                    <tr>
                      <th style="width: 50px;">STT</th>
                      <th>Mã SV</th>
                      <th>Lý do gia hạn</th>
                      <th style="width: 120px;">Trạng thái</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>

              <hr>
              <button class="btn btn-default" id="btn-back-upload"><i class="fa fa-arrow-left"></i> Quay lại</button>
              <button class="btn btn-success" id="btn-import" disabled>
                <i class="fa fa-check"></i> Import <span id="valid-count">0</span> dòng hợp lệ
              </button>
              <span id="import-spinner" style="display:none;"><i class="fa fa-spinner fa-spin"></i> Đang import...</span>
            </div>

            {{-- Step 3: Result --}}
            <div id="batch-step-result" style="display:none;">
              <div id="import-result"></div>
              <a href="{{ route('ad.getMienGiamGiaHan') }}" class="btn btn-primary" style="margin-top: 10px;">
                <i class="fa fa-list"></i> Xem danh sách gia hạn
              </a>
              <button class="btn btn-default" id="btn-import-another" style="margin-top: 10px;">
                <i class="fa fa-plus"></i> Import thêm
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // =========================================
  // Current term info for past-semester check
  // =========================================
  var currentNamhocId = {{ $nhHienhanh->id ?? 0 }};
  var currentHocky = {{ $nhHienhanh->hocky ?? 0 }};

  // =========================================
  // Single SV: validate masv on blur
  // =========================================
  var masvTimeout;
  $('#single-masv').on('blur keyup', function() {
    clearTimeout(masvTimeout);
    var masv = $(this).val().trim().toUpperCase();
    var $status = $('#single-masv-status');
    if (!masv) { $status.html(''); return; }
    masvTimeout = setTimeout(function() {
      $status.html('<i class="fa fa-spinner fa-spin"></i> Đang kiểm tra...').css('color', '#999');
      $.get('{{ route("ad.postThemGiaHanCheckSV") }}', { masv: masv }, function(res) {
        if (res.exists) {
          $status.html('<i class="fa fa-check"></i> ' + res.name).css('color', 'green');
          $('#btn-single-submit').prop('disabled', false);
        } else {
          $status.html('<i class="fa fa-times"></i> Không tìm thấy SV').css('color', 'red');
          $('#btn-single-submit').prop('disabled', true);
        }
      }).fail(function() {
        $status.html('<i class="fa fa-warning"></i> Lỗi kết nối').css('color', 'orange');
      });
    }, 500);
  });

  // =========================================
  // CSV Template download
  // =========================================
  $('#btn-download-template').on('click', function() {
    var csv = 'masv,description\n20IT001,Lý do gia hạn mẫu\n20IT002,Hoàn cảnh khó khăn\n';
    var blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'mau_gia_han_hoc_phi.csv';
    link.click();
  });

  // =========================================
  // CSV File parsing
  // =========================================
  var parsedRows = [];

  $('#csv-file-input').on('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;

    var reader = new FileReader();
    reader.onload = function(ev) {
      var text = ev.target.result;
      parsedRows = parseCSV(text);

      if (parsedRows === null) {
        $('#csv-parse-error').show().html('<i class="fa fa-times-circle"></i> File CSV không hợp lệ. Vui lòng đảm bảo file có 2 cột: <code>masv</code> và <code>description</code>.');
        return;
      }

      $('#csv-parse-error').hide();
      showPreview(parsedRows);
    };
    reader.readAsText(file, 'UTF-8');
  });

  function parseCSV(text) {
    var lines = text.split(/\r?\n/).filter(function(l) { return l.trim() !== ''; });
    if (lines.length < 2) return null;

    var header = lines[0].split(',').map(function(h) { return h.trim().toLowerCase().replace(/['"]/g, ''); });
    var masvIdx = header.indexOf('masv');
    var descIdx = header.indexOf('description');

    if (masvIdx === -1) return null;
    if (descIdx === -1) descIdx = 1; // fallback to second column

    var rows = [];
    for (var i = 1; i < lines.length; i++) {
      var cols = lines[i].split(',');
      var masv = (cols[masvIdx] || '').trim().replace(/['"]/g, '').toUpperCase();
      var desc = (cols[descIdx] || '').trim().replace(/['"]/g, '');
      if (masv) {
        rows.push({ masv: masv, description: desc, status: 'pending', statusText: '' });
      }
    }
    return rows.length > 0 ? rows : null;
  }

  // =========================================
  // Preview
  // =========================================
  function showPreview(rows) {
    $('#batch-step-upload').hide();
    $('#batch-step-preview').show();
    $('#preview-count').text(rows.length);

    var $tbody = $('#preview-table tbody').empty();
    var validCount = 0;
    var errorCount = 0;

    for (var i = 0; i < rows.length; i++) {
      var row = rows[i];
      var statusClass = '';
      var statusHtml = '<i class="fa fa-clock-o"></i> Chờ kiểm tra';

      // Basic validation
      if (!row.masv) {
        row.status = 'error';
        row.statusText = 'Thiếu mã SV';
        statusClass = 'danger';
        statusHtml = '<span class="text-danger"><i class="fa fa-times"></i> Thiếu mã SV</span>';
        errorCount++;
      } else if (!row.description) {
        row.status = 'error';
        row.statusText = 'Thiếu lý do';
        statusClass = 'danger';
        statusHtml = '<span class="text-danger"><i class="fa fa-times"></i> Thiếu lý do</span>';
        errorCount++;
      } else {
        row.status = 'valid';
        statusHtml = '<span class="text-success"><i class="fa fa-check"></i> Hợp lệ</span>';
        validCount++;
      }

      $tbody.append(
        '<tr class="' + statusClass + '">' +
        '<td>' + (i + 1) + '</td>' +
        '<td>' + escapeHtml(row.masv) + '</td>' +
        '<td>' + escapeHtml(row.description) + '</td>' +
        '<td>' + statusHtml + '</td>' +
        '</tr>'
      );
    }

    $('#valid-count').text(validCount);
    if (validCount > 0) {
      $('#btn-import').prop('disabled', false);
    }

    var summaryHtml = '<span class="text-success"><i class="fa fa-check-circle"></i> ' + validCount + ' hợp lệ</span>';
    if (errorCount > 0) {
      summaryHtml += ' &nbsp; <span class="text-danger"><i class="fa fa-times-circle"></i> ' + errorCount + ' lỗi</span>';
    }
    $('#validation-summary').html(summaryHtml);

    checkPastSemester();
  }

  function escapeHtml(str) {
    return $('<div>').text(str).html();
  }

  // =========================================
  // Past semester check
  // =========================================
  function checkPastSemester() {
    var selNamhoc = parseInt($('#batch-namhoc').val());
    var selHocky = parseInt($('#batch-hocky').val());

    var isPast = false;
    if (selNamhoc < currentNamhocId) {
      isPast = true;
    } else if (selNamhoc === currentNamhocId && selHocky < currentHocky) {
      isPast = true;
    }

    if (isPast) {
      $('#past-semester-alert').show();
    } else {
      $('#past-semester-alert').hide();
    }
  }

  $('#batch-namhoc, #batch-hocky').on('change', function() {
    checkPastSemester();
  });

  // =========================================
  // Navigation
  // =========================================
  $('#btn-back-upload').on('click', function() {
    $('#batch-step-preview').hide();
    $('#batch-step-upload').show();
    parsedRows = [];
    $('#csv-file-input').val('');
  });

  $('#btn-import-another').on('click', function() {
    $('#batch-step-result').hide();
    $('#batch-step-upload').show();
    parsedRows = [];
    $('#csv-file-input').val('');
  });

  // =========================================
  // Import
  // =========================================
  $('#btn-import').on('click', function() {
    var validRows = parsedRows.filter(function(r) { return r.status === 'valid'; });
    if (validRows.length === 0) return;

    var namhoc = $('#batch-namhoc').val();
    var hocky = $('#batch-hocky').val();

    var btn = $(this);
    btn.prop('disabled', true);
    $('#import-spinner').show();

    $.ajax({
      url: '{{ route("ad.postThemGiaHanBatch") }}',
      method: 'POST',
      contentType: 'application/json',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      data: JSON.stringify({
        rows: validRows.map(function(r) { return { masv: r.masv, description: r.description }; }),
        namhoc: namhoc,
        hocky: hocky
      }),
      success: function(res) {
        $('#import-spinner').hide();
        $('#batch-step-preview').hide();
        $('#batch-step-result').show();

        var html = '<div class="alert alert-success">' +
                   '<i class="fa fa-check-circle"></i> <strong>Import thành công!</strong><br>' +
                   'Đã thêm <strong>' + (res.inserted || 0) + '</strong> trường hợp gia hạn.' +
                   (res.skipped > 0 ? '<br>Bỏ qua <strong>' + res.skipped + '</strong> dòng (đã tồn tại hoặc mã SV không hợp lệ).' : '') +
                   '</div>';
        $('#import-result').html(html);
      },
      error: function(xhr) {
        $('#import-spinner').hide();
        btn.prop('disabled', false);
        var msg = 'Có lỗi xảy ra khi import.';
        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
        alert(msg);
      }
    });
  });
});
</script>
@stop
