@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<style>
  .tkhl-hero { text-align: center; padding: 28px 20px 18px; background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); border-radius: 10px 10px 0 0; }
  .tkhl-hero img { max-width: 520px; width: 100%; border-radius: 8px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(0,0,0,.12); }
  .tkhl-hero h2 { color: #fff; font-size: 22px; font-weight: 700; margin: 0 0 4px; }
  .tkhl-hero p { color: rgba(255,255,255,.8); font-size: 14px; margin: 0; }
</style>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel" style="overflow:hidden;">
      <div class="tkhl-hero">
        <img src="/images/hocvu_stats_hero.png" alt="Thống kê học vụ">
        <h2><i class="fa fa-bar-chart"></i> Thống kê số liệu học vụ</h2>
        <p>Lựa chọn năm học và khóa sinh viên để xem kết quả thống kê</p>
      </div>
      <div class="x_content" style="padding:24px 20px;">
        <div class="row" style="margin-bottom: 15px;">
          <div class="col-md-4">
            <label>Năm học bắt đầu:</label>
            <select class="form-control" id="namhoc1">
              @foreach ($namhoc as $item)
                <option value="{!! $item['id'] !!}">
                 {!! $item['id'] !!} - Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label>Khóa sinh viên:</label>
            <input type="text" class="form-control" placeholder="17,18,19,..." required id="khoasv" name="khoasv">
          </div>
          <div class="col-md-4" style="padding-top: 24px;">
            <button type="button" onclick="loadThongKe()" class="btn btn-primary" id="btnThongKe">
              <i class="fa fa-bar-chart"></i> Thống kê
            </button>
            <button type="button" onclick="openNewTab()" class="btn btn-default">
              <i class="fa fa-external-link"></i> Mở tab mới
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Kết quả thống kê -->
  <div class="col-md-12 col-sm-12 col-xs-12" id="resultContainer" style="display:none;">
    <div class="x_panel">
      <div class="x_title">
        <h2>Kết quả thống kê</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content" style="padding:0;">
        <iframe id="resultFrame" name="resultFrame" style="width:100%; border:none; min-height:600px;"></iframe>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    function getBaseUrl() {
      return "{{ url('admincp/tk-hocvu/thongkesolieu') }}";
    }

    function loadThongKe() {
      var khoasv = $('#khoasv').val();
      var namhoc1 = $('#namhoc1').val();

      if (!khoasv) {
        alert('Vui lòng nhập khóa sinh viên');
        return;
      }

      var btn = $('#btnThongKe');
      btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Đang tải...');

      var url = getBaseUrl() + '?iframe=1&namhoc=' + encodeURIComponent(namhoc1) + '&khoasv=' + encodeURIComponent(khoasv);
      document.getElementById('resultFrame').src = url;
      $('#resultContainer').show();

      document.getElementById('resultFrame').onload = function() {
        btn.prop('disabled', false).html('<i class="fa fa-bar-chart"></i> Thống kê');
      };
    }

    function openNewTab() {
      var khoasv = $('#khoasv').val();
      var namhoc1 = $('#namhoc1').val();

      if (!khoasv) {
        alert('Vui lòng nhập khóa sinh viên');
        return;
      }

      var url = getBaseUrl() + '?namhoc=' + encodeURIComponent(namhoc1) + '&khoasv=' + encodeURIComponent(khoasv);
      window.open(url, '_blank');
    }

    // Auto-resize iframe
    setInterval(function() {
      var iframe = document.getElementById('resultFrame');
      if (iframe && iframe.contentWindow) {
        try {
          var h = iframe.contentWindow.document.body.scrollHeight;
          if (h > 100) iframe.style.height = (h + 40) + 'px';
        } catch(e) {}
      }
    }, 500);
  </script>

<!-- /page content -->
@stop