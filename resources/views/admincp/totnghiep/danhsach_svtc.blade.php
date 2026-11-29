@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp {!! $lopsh['tenlop'] !!}</h2>
                <div class="clearfix"></div>
            </div>         
        </div>
      </div>
    </div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <div class="widget_summary">
                <div class="w_right w_40">
                    <button type="button" class="btn btn-warning btn-lg" onclick="update_ds('{!! $lopsh->id !!}')">Cập nhập danh sách</button>     
                </div>
                <div class="w_center w_20">             
                </div>
                <div class="w_right w_40">
                    <img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif"  alt="ahih" style="display: none; height: 50px" id="loading" >
                </div>
                <div class="clearfix"></div>                     
            </div>
            <div class="clearfix"></div>
        </div>         
    </div>
  </div>
</div>
        <!-- top tiles -->
 <div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Chi tiết</h2>              
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Họ đệm</th>
                        <th>Tên</th>                     
                        <th>Số học phần</th>
                        <th>Bắt buộc/ CTĐT</th>
                        <th>TC CSN / CTĐT</th>
                        <th>TC CN / CTĐT</th>
                        <th>Tốt nghiệp</th>
                        <th>TC học lại</th>
                        <th>T4</th>
                        <th>T10</th>
                        <th>TCTL</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody class="dsdiem">
                    <?php $stt=1; ?>
                    @foreach($ds as $item)
                        <?php 
                            
                            $lop = $item->lopsh_id 
                        ?>
                        @if($lop == $lopsh['id'])
                            <?php $tongtctl = $item->tc_batbuoc+$item->tc_tuchoncosonganh+$item->tc_tuchonchuyennganh+$item->tc_datn ?>
                        <tr>
                            <td scope="row">{!! $stt++ !!}</td>
                            <td><a href="{!! URL::route('ad.getCheckTCChitiet',[$item->masv,$item->batbuoc,$item->bbcs,$item->tchoncs,$item->bbcn,$item->tchoncn,$item->datn]) !!}">{!! $item->masv !!}</a></td>
                            <td><a href="{!! URL::route('ad.getCheckTCChitiet',[$item->masv,$item->batbuoc,$item->bbcs,$item->tchoncs,$item->bbcn,$item->tchoncn,$item->datn]) !!}">{!! $item->hodem !!}</a></td>
                            <td><a href="{!! URL::route('ad.getCheckTCChitiet',[$item->masv,$item->batbuoc,$item->bbcs,$item->tchoncs,$item->bbcn,$item->tchoncn,$item->datn]) !!}">{!! $item->ten !!}</a></td>
                            <td>{!! $item->sl !!}</td>
                            @if($item->batbuoc+$item->bbcs+$item->bbcn < $item->tc_batbuoc)
                                <td style="background-color:#FF0000; color: #fff;">{!! $item->batbuoc !!} + {!! $item->bbcs !!} + {!! $item->bbcn !!} | {!! $item->tc_batbuoc !!}</td>
                            @else
                                <td>{!! $item->batbuoc !!} + {!! $item->bbcs !!} + {!! $item->bbcn !!} | {!! $item->tc_batbuoc !!}</td>
                            @endif

                            @if($item->tchoncs < $item->tc_tuchoncosonganh)
                                <td style="background-color:#FF0000; color: #fff;">{!! $item->tchoncs !!} | {!! $item->tc_tuchoncosonganh !!}</td>
                            @else
                                <td>{!! $item->tchoncs !!} | {!! $item->tc_tuchoncosonganh !!}</td>
                            @endif

                            @if($item->tchoncn < $item->tc_tuchonchuyennganh)
                                <td style="background-color:#FF0000; color: #fff;">{!! $item->tchoncn !!} | {!! $item->tc_tuchonchuyennganh !!}</td>
                            @else
                                <td>{!! $item->tchoncn !!} | {!! $item->tc_tuchonchuyennganh !!}</td>
                            @endif
                            @if($item->datn < $item->tc_datn)
                                <td style="background-color:#FF0000; color: #fff;">{!! $item->datn !!} | {!! $item->tc_datn !!}</td>
                            @else
                                <td>{!! $item->datn !!} | {!! $item->tc_datn !!}</td>
                            @endif
                            <td>{!! $item->tchoclai !!}</td>
                            <td>{!! $item->diem4 !!}</td>
                            <td>{!! $item->diem10 !!}</td>
                            @if($item->sotctl < $tongtctl)
                                <td style="background-color:#FF0000; color: #fff;">{!! $item->sotctl !!} | {!! $tongtctl !!}</td>
                            @else
                                <td style="background-color: green; color: #fff;">{!! $item->sotctl !!} | {!! $tongtctl !!}</td>
                            @endif
    
                            <td><a href="{!! URL::route('ad.bangdiemsv',[$item->masv]) !!}">In</a> 
                                @if($item->type ==8) 
                                | TN
                                @endif
                            </td>                       
                        </tr>  
                        @endif                    
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
        <!-- /top tiles -->
<script>
  function update_ds(_lopsh){
      var url = "{{ url('admincp/xet-tot-nghiep/update_ds') }}";
      var token = '{{ csrf_token() }}';

      $('#loading').css({display:''});
      $.post(url, {
          lopsh: _lopsh,
          _token: token
      }, function (data) {
          $('#loading').css({display:"none"});
      });
    }
</script>
    <!-- /page content -->
@stop