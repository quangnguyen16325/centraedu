@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp học phần</h2><div class="clearfix"></div>
            <!-- Học kỳ -->
            <h2>
              Kiểm tra sinh viên hoãn thi - <b>Năm học {!! $nhHienhanh->id ?? '...' !!} - Học kỳ {!! $nhHienhanh->hocky ?? '...' !!}</b>
            </h2>
        <div class="clearfix"></div>
         <input type="text" placeholder="Nhập mã sinh viên" required="trues" id="maSV" name="maSV">
         <button type="button" onclick="inde()" class="btn btn-primary">Xem danh sách học phần</button>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
      </div>
    </div>
  </div>

  <script type="text/javascript">

    function inde(){
       masv = $('#maSV').val();
      submit_post_via_hidden_form("{{route('ad.postcheckSV')}}",{_token:"{{csrf_token()}}",maSV:masv});
    }
      function submit_post_via_hidden_form(url, params) {
        var f = $("<form target='_blank' method='POST' style='display:none;'></form>").attr({
            action: url
        }).appendTo(document.body);

        for (var i in params) {
            if (params.hasOwnProperty(i)) {
                $('<input type="hidden" />').attr({
                    name: i,
                    value: params[i]
                }).appendTo(f);
            }
        }
        f.submit();
        f.remove();
    }
    
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop