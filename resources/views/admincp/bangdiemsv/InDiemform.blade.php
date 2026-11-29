@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách lớp học phần
            <!-- Học kỳ -->
           
            <select name="hocky2" class="hocky2 select2_single form-control">
              @if ($nhHienhanh["hocky"]==1)
                  <option value="1">Học kỳ 1</option>
                  <option value="2">Học kỳ 2</option>
                  <option value="3">Học kỳ hè</option>
              @elseif ($nhHienhanh["hocky"]==2)
                  <option value="2">Học kỳ 2</option>
                  <option value="1">Học kỳ 1</option>
                  <option value="3">Học kỳ hè</option>
              @elseif ($nhHienhanh["hocky"]==3)
                  <option value="3">Học kỳ hè</option>
                  <option value="1">Học kỳ 1</option>
                  <option value="2">Học kỳ 2</option>
              @endif
            </select>
            <!-- Năm học -->
            <select name="namhoc2" class="namhoc2 select2_single form-control">
              @foreach ($namhoc as $item)
                <option value="{!! $item["id"] !!}">
                  {!! $item["id"] !!} - Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                </option>
              @endforeach
            </select>
             <input type="checkbox" value="" id="canam" class="flat" name="table_records"> In cả năm
            <input type="checkbox" value="" id="cakhoa" class="flat" name="table_records"> In cả khóa
        </h2>
        <div class="clearfix"></div>
         <input type="text" placeholder="maSV" required="trues" id="maSV" name="maSV">
         <button type="button" onclick="inde()" class="btn btn-primary">Xem học phí</button>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    $(document).ready(function() {
      $('input').on('ifChanged', function(event) {
          let cn = $('#canam').parent('[class*="icheckbox"]').hasClass("checked");
           let ck = $('#cakhoa').parent('[class*="icheckbox"]').hasClass("checked");
          if(cn){
            $('.hocky2').prop('disabled', false);
          }
          else{
            $('.hocky2').prop('disabled', true);
          }
          if(ck){
            $('.hocky2').prop('disabled', true);
            $('.namhoc2').prop('disabled', true);
          }
          else{
            $('.hocky2').prop('disabled', false);
            $('.namhoc2').prop('disabled', false);
          }
       });
    });
    function inde(){
       cn = $('#canam').parent('[class*="icheckbox"]').hasClass("checked");
       ck = $('#cakhoa').parent('[class*="icheckbox"]').hasClass("checked");
       masv = $('#maSV').val();
       namhoc = $('.namhoc2').val();
       hocky = $('.hocky2').val();
      submit_post_via_hidden_form("{{route('ad.postInDiem')}}",{_token:"{{csrf_token()}}",maSV:masv,namhoc:namhoc, hocky:hocky,cn:cn,ck:ck});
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