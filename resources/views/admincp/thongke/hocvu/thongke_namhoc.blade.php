@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
  <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Kết quả theo khóa</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <table class="table table-striped jambo_table bulk_action">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Khóa</th>
                          <th>Sỉ số</th>
                          <th>Số Nữ</th>
                          <th>Buộc thôi học</th>
                          <th>Xin thôi học</th>
                          <th>Tạm dừng</th>
                          <th>Còn lại</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                          $stt=1; 
                          $khoahoc=0;
                        ?>
                        @foreach($sltk as $item) 
                          
                          <tr>
                            <td>{!! $stt++ !!}</td>
                            <th  scope="row">{!! $item->tenkhoa !!}</th>
                            <td>{!! $item->soluong !!}</td>
                            <td>{!! $item->nu !!}</td>
                            @if($item->buocthoihoc != 0)
                              <td>{!! $item->buocthoihoc !!}</td>
                            @else 
                              <td></td>
                            @endif
                            @if($item->thoihoc != 0)
                            <td>{!! $item->thoihoc !!}</td>
                            @else 
                              <td></td>
                            @endif
                            @if($item->tamdung != 0)
                            <td>{!! $item->tamdung !!}</td>
                            @else 
                              <td></td>
                            @endif
                            <td>
                              <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc; ?>
                              <strong style="color:red">{!! $conlai !!}</strong>
                            </td>
                          </tr> 
                        @endforeach                     
                      </tbody>
                    </table>

                  </div>
                </div>
              </div>

  <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Kết quả theo lớp</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <table class="table table-striped jambo_table bulk_action">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Tên lớp</th>
                          <th>Sỉ số</th>
                          <th>Số Nữ</th>
                          <th>Buộc thôi học</th>
                          <th>Xin thôi học</th>
                          <th>Tạm dừng</th>
                          <th>Còn lại</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php 
                          $stt=1; 
                          $khoahoc=0;
                        ?>
                        @foreach($slsv as $item) 
                          @if ($item->id_khoa != $khoahoc)
                            <?php
                              $khoahoc = $item->id_khoa;
                            ?>
                              
                            <tr class="header">                  
                              <td colspan="8" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                {!! $item->tenkhoa !!}
                              </td>
                            </tr>
                        @endif
                            
                          <tr id="result_tr" style="display: none;">
                            <td>{!! $stt++ !!}-{!! $item->tenkhoa !!}</td>
                            <th  scope="row">{!! $item->tenlop !!}</th>
                            <td>{!! $item->soluong !!}</td>
                            <td>{!! $item->nu !!}</td>
                            @if($item->buocthoihoc != 0)
                              <td>{!! $item->buocthoihoc !!}</td>
                            @else 
                              <td></td>
                            @endif
                            @if($item->thoihoc != 0)
                            <td>{!! $item->thoihoc !!}</td>
                            @else 
                              <td></td>
                            @endif
                            @if($item->tamdung != 0)
                            <td>{!! $item->tamdung !!}</td>
                            @else 
                              <td></td>
                            @endif
                            <td>
                              <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc; ?>
                              <strong style="color:red">{!! $conlai !!}</strong>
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
<style>

</style>
<script>
  $('.header').click(function(){
    $(this).nextUntil('tr.header').slideToggle(11);
  });

  var result_style = document.getElementById('result_tr').style;
  
</script>
@stop