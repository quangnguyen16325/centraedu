@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-4">
                <h2>Danh sách lớp học phần</h2>
            </div>
            <div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                
                <select class="nganh select2_single form-control" style="width: auto; display: inline-block;">
                  @foreach ($nganh as $item)
                    <option value="{!! $item['id'] !!}">
                      {!! $item["tennganh"] !!}
                    </option>
                  @endforeach
                </select>

                <button type="submit" onclick="xemdanhsach()" class="btn btn-primary" style="margin-bottom: 0;">Xem Danh sách</button>
                <img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif" alt="ahih" style="display: none; height: 34px" id="loading" >
                <button type="submit" onclick="excel()" class="btn btn-primary" style="margin-bottom: 0;">Excel</button>

            </div>
        </div>
        <div class="clearfix"></div>
      </div>
       
    
      <div class="x_content">
        <table id="datatable-buttons" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>Mã sinh viên</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp sinh hoạt</th>
            <th>Học phần</th>
            <th>Lớp học phần</th>
            <th>Số tín chỉ</th>
            <th>Thời gian ĐK</th>
            <th>Lần học</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          
          </tbody>
        </table>
        <div class="excel"></div>
      </div>
    </div>
  </div>

  <script type="text/javascript">

      function xemdanhsach()
      {
        var url = "{{ url('admincp/lop-hoc-phan/get_ajax_dssvlhp') }}";
        var token = '{{ csrf_token() }}';
        
        $nganh = $('.nganh').val();
        $('#loading').css({display:''});

          $.post(url,{nganh:$nganh, _token:token},function(data){
              $('#loading').css({display:"none"});
              $('.lophocphan').html(data);             
          });
      }

      function excel()
      {
        var url = "{{ url('admincp/lop-hoc-phan/excelds') }}";
        var token = '{{ csrf_token() }}';
        
        $nganh = $('.nganh').val();  

          window.open(url+"?nganh="+$nganh);
        
          
      }

    


      

      
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop