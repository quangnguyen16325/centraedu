@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp {!! $lop->tenlop !!}</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
        <h2>Danh sách lớp học phần</h2>
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.getHPSV')}}">
            <select name="hocky" class="hocky select2_single form-control">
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
            <select name="namhoc" class="namhoc select2_single form-control">
              @foreach ($namhoc as $item)
                <option value="{!! $item["id"] !!}">
                  Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                </option>
              @endforeach
            </select>

        </h2>

        <div class="clearfix"></div>
         <input type="text" placeholder="maSV" name="maSV">
         <button type="submit" class="btn btn-primary">Xem học phí</button>
      </div>
      </form>
      </div>
    </div>
  </div>
</div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Lớp học phần</th>
            <th>Số lượng SV</th>
            <th>Giảng viên</th>
            <th>Thời khóa biểu</th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
          </thead>

          <tbody class="lophocphan">
      
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script type="text/javascript">

      function loadModelsSelectHocky(_hocky,_namhoc,_page)
      {
          var url = "{{ url('get_ajax_hocky_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }
      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky = $(this).val();
              $namhoc = $('.namhoc').val();
              $page = 2;
              loadModelsSelectHocky($hocky,$namhoc,$page);
          });
      });

      function loadModelsSelectNamhoc(_hocky,_namhoc,_page)
      {
          var url = "{{ url('get_ajax_namhoc_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.namhoc').change(function(){
              $hocky = $('.hocky').val();
              $namhoc = $(this).val();
              $page = 2;
              loadModelsSelectNamhoc($hocky,$namhoc,$page);
          });
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop