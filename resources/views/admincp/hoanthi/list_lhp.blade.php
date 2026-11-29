@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sinh viên: <code>{!! $sinhvien->hodem !!} {!! $sinhvien->ten !!}</code> - Mã sinh viên: {!! $sinhvien->masv !!} - Lớp: {!! $sinhvien->tenlop !!}</u></b> </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table id="datatable" class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp</th>                   
                    <th></th>                
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>

                    @foreach($lhp as $item)
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->tenlop !!}</td>                       
                            <td class="center"><i class="fa fa-pencil fa-fw"></i> 
                                @if($item->hoanthi == $item->masv)
                                <a href="javascript:;"  style="display: none;"  class="{!! $item->idlop !!}-bt-btn bt-btn btn-xs btn btn-success" role="button" data-id="{!! $item->masv !!}" 
                                    onclick="binhthuong('{!! $item['masv'] !!}','{!! $item['idlop'] !!}','Khác','0')">
                                    Bình thường
                                </a>
                                <a href="javascript:;" class="{!! $item->idlop !!}-hoan-btn hoan-btn btn-xs btn btn-danger" role="button" data-id="{!! $item->masv !!}" 
                                    onclick="hoanthi('{!! $item['masv'] !!}','{!! $item['idlop'] !!}','Khác','1')"
                                    >
                                    Hoãn thi
                                </a>
                                @else
                                <a href="javascript:;"  class="{!! $item->idlop !!}-bt-btn bt-btn btn-xs btn btn-success" role="button" data-id="{!! $item->masv !!}" 
                                    onclick="binhthuong('{!! $item['masv'] !!}','{!! $item['idlop'] !!}','covid','0')">
                                    Bình thường
                                </a>
                                <a href="javascript:;" style="display: none;" class="{!! $item->idlop !!}-hoan-btn hoan-btn btn-xs btn btn-danger" role="button" data-id="{!! $item->masv !!}" 
                                    onclick="hoanthi('{!! $item['masv'] !!}','{!! $item['idlop'] !!}','covid','1')"
                                    >
                                    Hoãn thi
                                </a>
                                @endif

                                
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
  <script type="text/javascript">
  function hoanthi(_masv,_lop,_value,_type) {
       
          var url = "{{ url('admincp/hoan-thi/ad_save_hoanthi') }}";
          var token = '{{ csrf_token() }}';

           //var a = parseFloat(document.getElementById('diem-hoc-phan').value);
           var idlop = _lop;
          $.post(url, {
              masv: _masv,
              lop: _lop,
              thongtin: _value,
              type:_type,
              _token: token
          }, function (data) {
                $('.' + idlop + '-hoan-btn').hide();
                $('.' + idlop + '-bt-btn').show();
          });


   }

   function binhthuong(_masv,_lop,_value,_type) {
       
          var url = "{{ url('admincp/hoan-thi/ad_save_hoanthi') }}";
          var token = '{{ csrf_token() }}';

           //var a = parseFloat(document.getElementById('diem-hoc-phan').value);
           var idlop = _lop;
          $.post(url, {
              masv: _masv,
              lop: _lop,
              thongtin: _value,
              type:_type,
              _token: token
          }, function (data) {
                $('.' + idlop + '-hoan-btn').show();
                $('.' + idlop + '-bt-btn').hide();
          });

   }

   
</script>

@stop