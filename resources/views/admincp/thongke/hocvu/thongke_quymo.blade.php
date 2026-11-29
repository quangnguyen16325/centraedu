@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px">
  <h2 style="font-size:20px;font-weight:700;color:#1e293b;margin:0">📊 Quy mô đào tạo</h2>
  <div style="display:flex;gap:6px">
    <a href="/admincp/tk-hocvu/quymo" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:500;text-decoration:none;background:linear-gradient(135deg,#1e3a5f,#2a5298);color:#fff;box-shadow:0 2px 8px rgba(30,58,95,0.3)"><i class="fa fa-table"></i> Bảng dữ liệu</a>
    <a href="/admincp/tk-hocvu/tong-quan" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:500;text-decoration:none;background:#f1f5f9;color:#475569"><i class="fa fa-bar-chart"></i> Biểu đồ</a>
  </div>
</div>
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">
          <h2>Kết quả theo Ngành</h2>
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
                <th>Ngành</th>
                <th>SL Nhập học</th>
                <th>Số Nữ</th>
                <th>Buộc thôi học</th>
                <th>Xin thôi học</th>
                <th>Tốt nghiệp</th>
                <th>Tạm dừng</th>
                <th>Còn lại</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $stt=1; 
                $nganh=1;
                $soluong=0;
                $tennganh=null;
                $soluong_nhaphoc = 0;
                $soluong_sau = 0;
                $soluong_nu = 0;
                $soluong_thoihoc = 0;
                $soluong_xinthoihoc = 0;
                $soluong_totnghiep = 0;
              ?>
                @foreach($slng as $item) 
                <?php 
                 $soluong_nhaphoc = $soluong_nhaphoc + $item->soluong; 
                 $soluong_nu = $soluong_nu + $item->nu;
                 $soluong_thoihoc = $soluong_thoihoc + $item->buocthoihoc;
                 $soluong_xinthoihoc = $soluong_xinthoihoc + $item->thoihoc;
                 $soluong_totnghiep = $soluong_totnghiep + $item->totnghiep;

                ?>
                  <tr >
                    <td>{!! $stt++ !!}</td>
                    <th  scope="row">{!! $item->tennganh !!}</th>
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
                    @if($item->totnghiep != 0)
                    <td>{!! $item->totnghiep !!}</td>
                    @else 
                      <td></td>
                    @endif
                    @if($item->tamdung != 0)
                    <td>{!! $item->tamdung !!}</td>
                    @else 
                      <td></td>
                    @endif
                    <td>
                      <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc-$item->totnghiep; ?>
                      <strong style="color:red">{!! $conlai !!}</strong>
                    </td>
                  </tr> 
                  <?php $soluong_sau= $soluong_sau+$conlai; ?>
                @endforeach  
                <tr style="background: #d3f1d3; color: #000; font-weight:bold">
                  <th scope="row" colspan="2">Tổng số</th>
                  <th scope="row">{!! $soluong_nhaphoc !!}</th>
                  <td>{!! $soluong_nu !!}</td>
                  <td>{!! $soluong_thoihoc !!}</td>
                  <td>{!! $soluong_xinthoihoc !!}</td>
                  <td>{!! $soluong_totnghiep !!}</td>
                  <td></td>
                  <td><strong style="color:red">{!! $soluong_sau !!}</strong></td>
                </tr>             
            </tbody>
          </table>

        </div>
      </div>
    </div>

    <div class="col-md-12 col-sm-12 col-xs-12">
      <div class="x_panel">
        <div class="x_title">
			<!--<div style="float:right">
				<a href="/ctsv/sinhvien"><button class="btn btn-success">Xuất toàn bộ sinh viên đang học</button></a>
			</di=-->
			
          <h2>Kết quả theo Chuyên Ngành</h2>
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
                <th>Ngành</th>
                <th>SL Nhập học</th>
                <th>Số Nữ</th>
                <th>Buộc thôi học</th>
                <th>Xin thôi học</th>
                <th>Tốt nghiệp</th>
                <th>Tạm dừng</th>
                <th>Còn lại</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $stt=1; 
                $nganh=1;
                $soluong_nhaphoc=0;
                $soluong_nu =0;
                $soluong_thoihoc =0;
                $soluong_xinthoihoc=0;
                $soluong_totnghiep=0;
                $soluong_sau=0;
                $tennganh=null;
              ?>
                @foreach($slngcn as $item) 
                <?php 
                  $soluong_nhaphoc = $soluong_nhaphoc + $item->soluong; 
                  $soluong_nu = $soluong_nu + $item->nu ;
                  $soluong_thoihoc = $soluong_thoihoc + $item->buocthoihoc;
                  $soluong_xinthoihoc= $soluong_xinthoihoc + $item->thoihoc;
                  $soluong_totnghiep = $soluong_totnghiep + $item->totnghiep;
                ?>
                  <tr >
                    <td>{!! $stt++ !!}</td>
                    <th  scope="row">{!! $item->tennganh !!}</th>
                    <th scope="row">{!! $item->soluong !!}</th>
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
                     @if($item->totnghiep != 0)
                    <td>{!! $item->totnghiep !!}</td>
                    @else 
                      <td></td>
                    @endif
                    @if($item->tamdung != 0)
                    <td>{!! $item->tamdung !!}</td>
                    @else 
                      <td></td>
                    @endif
                    <td>
                      <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc-$item->totnghiep; ?>
                      <strong style="color:red">{!! $conlai !!}</strong>
                    </td>
                    <?php $soluong_sau= $soluong_sau+$conlai; ?>
                  </tr> 
                @endforeach 
                <tr style="background: #d3f1d3; color: #000; font-weight:bold">
                  <th scope="row" colspan="2">Tổng số</th>
                  <th scope="row">{!! $soluong_nhaphoc !!}</th>
                  
                  <td>{!! $soluong_nu !!}</td>
                  <td>{!! $soluong_thoihoc !!}</td>
                  <td>{!! $soluong_xinthoihoc !!}</td>
                  <td>{!! $soluong_totnghiep !!}</td>
                  <td></td>
                  <td><strong style="color:red">{!! $soluong_sau !!}</strong></td>
                </tr>             
            </tbody>
          </table>

        </div>
      </div>
    </div>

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
                          <th colspan="2">Khóa</th>
                          <th>SL Nhập học</th>
                          <th>Số Nữ</th>
                          <th>Buộc thôi học</th>
                          <th>Xin thôi học</th>
                          <th>Tốt nghiệp</th>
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
                          <tr class="header">                     
                            <th colspan="2" scope="row" style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->tenkhoa !!}</th>
                            <th scope="row" style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->soluong !!}</th>
                            <td style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->nu !!}</td>
                            @if($item->buocthoihoc != 0)
                              <td style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->buocthoihoc !!}</td>
                            @else 
                              <td style="background: #d3f1d3; color: #000; font-weight:bold"></td>
                            @endif
                            @if($item->thoihoc != 0)
                            <td style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->thoihoc !!}</td>
                            @else 
                              <td style="background: #d3f1d3; color: #000; font-weight:bold"></td>
                            @endif
                            @if($item->totnghiep != 0)
                            <td style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->totnghiep !!}</td>
                            @else 
                              <td style="background: #d3f1d3; color: #000; font-weight:bold"></td>
                            @endif
                            @if($item->tamdung != 0)
                            <td style="background: #d3f1d3; color: #000; font-weight:bold">{!! $item->tamdung !!}</td>
                            @else 
                              <td style="background: #d3f1d3; color: #000; font-weight:bold"></td>
                            @endif
                            
                            <td style="background: #d3f1d3; color: #000; font-weight:bold">
                              <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc-$item->totnghiep; ?>
                              <strong style="color:red">{!! $conlai !!}</strong>
                            </td>
                          </tr> 
                          @foreach($slngkh as $item_nganh) 
                            @if( $item->tenkhoa == $item_nganh->tenkhoa)
                            <tr id="result_tr" style="display: none;">
                              
                              <th colspan="2" scope="row">{!! $item_nganh->tennganh !!}-{!! $item_nganh->tenkhoa !!} {!! $item_nganh->ghichu !!}</th>
                              <th scope="row">{!! $item_nganh->soluong !!}</th>
                              <td>{!! $item_nganh->nu !!}</td>
                              @if($item_nganh->buocthoihoc != 0)
                                <td>{!! $item_nganh->buocthoihoc !!}</td>
                              @else 
                                <td></td>
                              @endif
                              @if($item_nganh->thoihoc != 0)
                              <td>{!! $item_nganh->thoihoc !!}</td>
                              @else 
                                <td></td>
                              @endif
                              @if($item_nganh->totnghiep != 0)
                              <td>{!! $item_nganh->totnghiep !!}</td>
                              @else 
                                <td></td>
                              @endif
                              @if($item_nganh->tamdung != 0)
                              <td>{!! $item_nganh->tamdung !!}</td>
                              @else 
                                <td></td>
                              @endif
                              <td>
                                <?php $conlai = $item_nganh->soluong-$item_nganh->buocthoihoc-$item_nganh->thoihoc-$item_nganh->totnghiep; ?>
                                <strong style="color:red">{!! $conlai !!}</strong>
                              </td>
                            </tr>
                            @endif
                          @endforeach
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
                          <th>SL Nhập học</th>
                          <th>Số Nữ</th>
                          <th>Buộc thôi học</th>
                          <th>Xin thôi học</th>
                          <th>Tốt nghiệp</th>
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
                              <td colspan="9" style="text-align:center; background: #d3f1d3; color: #000; font-weight:bold">
                                {!! $item->tenkhoa !!}
                              </td>
                            </tr>
                        @endif
                            
                          <tr id="result_tr" style="display: none;">
                            <td>{!! $stt++ !!}</td>
                            <th  scope="row">{!! $item->tenlop !!}</th>
                            <th scope="row">{!! $item->soluong !!}</th>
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
                            @if($item->totnghiep != 0)
                            <td>{!! $item->totnghiep !!}</td>
                            @else 
                              <td></td>
                            @endif
                            @if($item->tamdung != 0)
                            <td>{!! $item->tamdung !!}</td>
                            @else 
                              <td></td>
                            @endif
                            <td>
                              <?php $conlai = $item->soluong-$item->buocthoihoc-$item->thoihoc-$item->totnghiep; ?>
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