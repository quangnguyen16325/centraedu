@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h3>DANH SÁCH BIÊN BẢN HỌP LỚP <h6>Học kỳ {{$kyhoc_hienhanh->hocky}} năm học {{$kyhoc_hienhanh->nambatdau . " - " . $kyhoc_hienhanh->namketthuc}}</h6>
       
					
        </h3>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">

              <div class="table-responsive">
                  <div class="table-wrapper">
                      
                      <table class="table table-striped table-hover">
                          <thead>
                          <tr>
                              <th>STT</th>
                              <th>Tháng</th>
                              <th>Trạng thái nộp</th>
                              <th>Trạng thái duyệt</th>
                              <th>Người tạo biên bản</th>
                              <th>Ngày họp</th>
                              <th>Hành động</th>
                          </tr>
                          </thead>
                          <tbody>
                          @php $i = 0; @endphp
                          @foreach($arrayMonth as $key => $value)
                              @php $i ++; @endphp
                              @if(isset($value->bienban))
                                  <tr>
                                      <td>{{$i}}</td>
                                      <td><b>Họp lớp tháng {{$value->thang_text}}</b>
									  <?php 
									  if ($value->bienban->thoigianhop != ""){ ?>
									  <hr/>
									  <i class="fa fa-street-view"></i>Tình trạng điểm danh: <span style="font-weight:bold; color: red">
									  
									  <?php
										  $vang = DB::select("SELECT a.*, b.* FROM table_lopsh_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.hoplop_id=?", [$value->bienban->id]);
										  echo count($vang)." vắng </span>";
										  if (count($vang) > 0){
											  
											  foreach ($vang as $v){
												  echo "<br/>".$v->hodem. " ".$v->ten." (".$v->masv.")";
											  }
											  echo "</i>";
										  }
									  }
									  ?>
									  </td>
                                      <td><span class="status text-success">•</span>Đã nộp</td>
                                      <td>
                                          @if($value->bienban->xacnhan_khoa) <span class="status text-success">•</span> Đã duyệt @else <span class="status text-warning">•</span> Chờ duyệt @endif
                                      </td>
									  
                                      <td>
									  <?php
									  $tt = DB::select("SELECT 'SV' as chucdanh, hodem, ten FROM table_sinhvien WHERE masv = ? UNION ALL SELECT chucdanh, hodem, ten FROM table_giangvien WHERE email = ?  ", [$value->bienban->nguoilapbienban, $value->bienban->nguoilapbienban]);
									  if (count($tt) > 0){
									  ?>
									  {{$tt[0]->chucdanh . " ". $tt[0]->hodem . " " . $tt[0]->ten}}
									  <?php
									  }
									  ?><br/>
									  <a href="/sv/hoplop/diemdanh/<?php echo $value->bienban->id;?>"><button class="btn btn-primary">Điểm danh</button></a>
									  </td>
                                      <td>{{\Carbon\Carbon::make($value->bienban->thoigianhop)->format('d/m/Y')}}</td>
                                      <td>
                                          <a href="{{route('sv.hoplop.xembienban', ['id' => $value->bienban->id])}}" class="settings" title="Xem biên bản" data-toggle="tooltip"><button class="btn btn-success">Xem biên bản</button></a>
                                          @if(!$value->bienban->xacnhan_khoa)
                                              <a href="{{route('sv.hoplop.suabienban', ['id' => $value->bienban->id])}}" class="delete" title="Sửa biên bản" data-toggle="tooltip"><button class="btn btn-warning">Sửa</button></a>
                                          @endif
                                      </td>
                                  </tr>
                              @else
                                  <tr>
                                      <td>{{$i}}</td>
                                      <td>Họp lớp tháng {{$value->thang_text}}</td>
                                      <td colspan="5" style="text-align: center">
                                          <a href="/sv/hoplop/lap-bien-ban?thang=<?php echo $value->thang;?>&namhoc=<?php echo $kyhoc_hienhanh->id;?>&hocky=<?php echo $kyhoc_hienhanh->hocky;?>" class="settings" title="Click vào đây để tạo biên bản họp lớp ban đầu" data-toggle="tooltip"><button 
										  <?php
										  if ($value->thang > date("m")) echo " disabled ";
										  ?>
										  class="btn btn-primary">Tạo biên bản</button></a>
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
    </div>
@endsection
