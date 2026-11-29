@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách sinh viên lớp {!! $lop->tenlop !!}</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <form method="GET" action="{{route('ad.getHPSV')}}" class="form-horizontal form-label-left">
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select id="hocky" class="hocky select2_single form-control">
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
                </div>
              </div>
              <!-- Năm học -->
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select id="namhoc" class="namhoc select2_single form-control">
                    @foreach ($namhoc as $item)
                      <option value="{!! $item['id'] !!}">
                        Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  <div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
      <div class="x_panel tile fixed_height_320">
        <div class="x_title">
          <h2>Số lượng<span id="total"></span></h2>
          <ul class="nav navbar-right panel_toolbox">
            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
            </li>
            <li><a class="close-link"><i class="fa fa-close"></i></a>
            </li>
          </ul>
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <h4>Số lượng SV xếp loại</h4>
          <div class="widget_summary">
            <div class="w_left w_25">
              <span>Xuất sắc</span>
            </div>
            <div class="w_center w_55">
              <div class="progress">
                <div class="progress-bar bg-blue cssxs" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: {!! $thongke->XSP !!}%;">
                </div>
              </div>
            </div>
            <div class="w_right w_20">
              <span class="XS">{!! $thongke->XS !!}</span>
            </div>
            <div class="clearfix"></div>
          </div>

          <div class="widget_summary">
            <div class="w_left w_25">
              <span>Giỏi</span>
            </div>
            <div class="w_center w_55">
              <div class="progress">
                <div class="progress-bar bg-green cssg" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {!! $thongke->GP !!}%;">
                </div>
              </div>
            </div>
            <div class="w_right w_20">
              <span class="G">{!! $thongke->G !!}</span>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="widget_summary">
            <div class="w_left w_25">
              <span>Khá</span>
            </div>
            <div class="w_center w_55">
              <div class="progress">
                <div class="progress-bar bg-purple cssk" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {!! $thongke->KP !!}%;">
                  <span class="sr-only">60% Complete</span>
                </div>
              </div>
            </div>
            <div class="w_right w_20">
              <span class="K">{!! $thongke->K !!}</span>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="widget_summary">
            <div class="w_left w_25">
              <span>Trung bình</span>
            </div>
            <div class="w_center w_55">
              <div class="progress">
                <div class="progress-bar bg-orange csstb" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {!! $thongke->TBP !!}%;">
                </div>
              </div>
            </div>
            <div class="w_right w_20">
              <span class="TB">{!! $thongke->TB !!}</span>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="widget_summary">
            <div class="w_left w_25">
              <span>Yếu</span>
            </div>
            <div class="w_center w_55">
              <div class="progress">
                <div class="progress-bar bg-red cssy" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {!! $thongke->YP !!}%;">
                </div>
              </div>
            </div>
            <div class="w_right w_20">
              <span class="Y">{!! $thongke->Y !!}</span>
            </div>
            <div class="clearfix"></div>
          </div>

        </div>
      </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12">
      <div class="x_panel tile fixed_height_320 overflow_hidden">
        <div class="x_title">
          <h2>Phần trăm thống kê</h2>
          <ul class="nav navbar-right panel_toolbox">
            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
            </li>
            <li><a class="close-link"><i class="fa fa-close"></i></a>
            </li>
          </ul>
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <table class="" style="width:100%">
            <tr>
              <th>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                  <p class="">Xếp loại</p>
                </div>
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                  <p class="">% số lượng</p>
                </div>
              </th>
            </tr>
            <tr>
              <td>
                <table class="tile_info">
                  <tr>
                    <td>
                      <p><i class="fa fa-square blue"></i>Xuất sắc </p>
                    </td>
                    <td class="XSP">{!! $thongke->XSP !!}%</td>
                  </tr>
                  <tr>
                    <td>
                      <p><i class="fa fa-square green"></i>Giỏi </p>
                    </td>
                    <td class="GP">{!! $thongke->GP !!}%</td>
                  </tr>
                  <tr>
                    <td>
                      <p><i class="fa fa-square purple"></i>Khá </p>
                    </td>
                    <td class="KP">{!! $thongke->KP !!}%</td>
                  </tr>
                  <tr>
                    <td>
                      <p><i class="fa fa-square gray"></i>Trung bình </p>
                    </td>
                    <td class="TBP">{!! $thongke->TBP !!}%</td>
                  </tr>
                  <tr>
                    <td>
                      <p><i class="fa fa-square red"></i>Yếu </p>
                    </td>
                    <td class="YP">{!! $thongke->YP !!}%</td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>


    <div class="col-md-4 col-sm-4 col-xs-12">
      <div class="x_panel tile fixed_height_320">
        <div class="x_title">
        <h2>Tác vụ học vụ</h2>
        <ul class="nav navbar-right panel_toolbox">
            <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>  
            <li><a class="close-link"><i class="fa fa-close"></i></a></li>
        </ul>
        <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <!-- <div class="widget_summary">
                <div class="w_right w_40">
                  <span>Số SV bị cảnh báo: </span>
                </div>
                <div class="w_center w_20">
                  
                </div>
                <div class="w_right w_40">
                  <span class="canhbao">SV</span>
                </div>
                <div class="clearfix"></div>                             
            </div>-->
            <div class="widget_summary">
                <div class="w_right w_40">
                    
                </div>
                <div class="w_center w_20">
                  
                </div>
                <div class="w_right w_40">
                    
                </div>
                <div class="clearfix"></div>                     
            </div>
            <div class="widget_summary">
                <div class="w_right w_40">
                    <button type="button" class="btn btn-success btn-lg" onclick="tichluy('{!! $lop->id !!}')">Tích lũy</button>                   
                </div>
                <div class="w_center w_20">             
                </div>
                <div class="w_right w_40">
                    <img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif"  alt="ahih" style="display: none; height: 50px" id="loading" >
                </div>
                <div class="clearfix"></div>                     
            </div>
            <div class="widget_summary">
                <div class="w_right w_40">
                    <button type="button" class="btn btn-warning btn-lg" onclick="svyeu('{!! $lop->id !!}')">DS SV Yếu</button>     
                </div>
                <div class="w_center w_20">             
                </div>
                <div class="w_right w_40">
                    <img src="https://media.giphy.com/media/8RyJliVfFM6ac/giphy.gif"  alt="ahih" style="display: none; height: 50px" id="loading" >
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
                <h2>Chi tiết học vụ</h2>              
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
                        <th>Ngày sinh</th>
                        <th>Điểm T4</th>
                        <th>Điểm T10</th>
                        <th>Số TCTL</th>
                        <th>Xếp loại</th>
                    </tr>
                    </thead>
                    <tbody class="dsdiem">
                    <?php $stt=1; ?>
                    @foreach($tichluy as $item)
                        <tr>
                            <td scope="row">{!! $stt++ !!}</td>
                            <td>{!! $item->masv !!}</td>
                            <td>{!! $item->hodem !!}</td>
                            <td>{!! $item->ten !!}</td>
                            <td>{!! $item->ngaysinh !!}</td>
                            <td align="center">{!! $item->diemTL4 !!}</td>
                            <td align="center">{!! $item->diemTL10 !!}</td>
                            <td align="center">{!! $item->soTCTL !!}</td>
                            <td>{!! $item->xeploaiTL !!}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
        <!-- /top tiles -->
<script type="text/javascript">
    function tichluy(_lopsh){
            var url = "{{ url('tichluy') }}";
            var token = '{{ csrf_token() }}';
            $namhoc = $('.namhoc').val();
            $hocky = $('.hocky').val();

            //var a = parseFloat(document.getElementById('diem-hoc-phan').value);
            $('#loading').css({display:''});
            $.post(url, {
                lopsh: _lopsh,
                namhoc: $namhoc,
                hocky: $hocky,
                _token: token
            }, function (data) {
                $('#loading').css({display:"none"});
                location.reload();
            });
    }

    function svyeu(_lopsh){
        $namhoc = $('.namhoc').val();
        $hocky = $('.hocky').val();
        submit_post_via_hidden_form(
            "{{ url('admincp/xet-hoc-vu/tich-luy-yeu') }}",
            {
                    _token:'{{ csrf_token() }}',
                    lopsh: _lopsh,
                    namhoc: $namhoc,
                    hocky: $hocky,                  
            }
        );        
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

      function loadModelsSelect(_lopsh,_namhoc,_hocky)
      {
            var url = "{{ url('get_ajax_tichluy_ds') }}";
            var token = '{{ csrf_token() }}';
            $.post(url,{
                lopsh: _lopsh,
                namhoc: _namhoc,
                hocky: _hocky,
                _token: token
            },function(data){
                  $('.dsdiem').html(data);
            });
      }

      function loadReport(_lopsh,_namhoc,_hocky)
      {
            var url = "{{ url('get_ajax_tichluy_report') }}";
            var token = '{{ csrf_token() }}';
            $namhocid = "{!! $nhHienhanh['id'] !!}";
            $hocky = "{!! $nhHienhanh['hocky'] !!}";
            $lopnamhoc = "{!! $lop->namhoc !!}";
            $.post(url,{
                lopsh: _lopsh,
                namhoc: _namhoc,
                hocky: _hocky,
                _token: token
            },function(data){
                console.log(data);
                data=JSON.parse(data);
                $('.cssxs').css({width:data.XSP+"%"});
                $('.cssg').css({width:data.GP+"%"});
                $('.cssk').css({width:data.KP+"%"});
                $('.csstb').css({width:data.TBP+"%"});
                $('.cssy').css({width:data.YP+"%"});

                $('.XS').html(data.XS);
                $('.G').html(data.G);
                $('.K').html(data.K);
                $('.TB').html(data.TB);
                $('.Y').html(data.Y);

				total = parseInt(data.XS)+parseInt(data.G)+parseInt(data.K)+parseInt(data.TB)+parseInt(data.Y);
				if (total == "NaN") total = "";
				$("#total").html(" "+total);
                $('.XSP').html(data.XSP+"%");
                $('.GP').html(data.GP+"%");
                $('.KP').html(data.KP+"%");
                $('.TBP').html(data.TBP+"%");
                $('.YP').html(data.YP+"%");

                if($namhocid == $lopnamhoc && $hocky==1)
                    $('.canhbao').html(data.S);
                else
                    $('.canhbao').html(data.D);
            });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky = $(this).val();
              $namhoc = $('.namhoc').val();
              $lopsh = "{!! $lop['id'] !!}";
              loadModelsSelect($lopsh,$namhoc,$hocky);
              loadReport($lopsh,$namhoc,$hocky);
          });
      });


      $(document).ready(function(){
            $('.namhoc').change(function(){
                $hocky = $('.hocky').val();
                $namhoc = $(this).val();
                 $lopsh = "{!! $lop['id'] !!}";
                loadModelsSelect($lopsh,$namhoc,$hocky);
                loadReport($lopsh,$namhoc,$hocky);
           });
      });
  </script>
    <!-- /page content -->
@stop