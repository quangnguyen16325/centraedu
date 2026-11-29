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
                                      <td>Họp lớp tháng {{$value->thang_text}}</td>
                                      <td><span class="status text-success">•</span>Đã nộp</td>
                                      <td>
                                          @if($value->bienban->xacnhan_khoa) <span class="status text-success">•</span> Đã duyệt @else <span class="status text-warning">•</span> Chờ duyệt @endif
                                      </td>
									  
                                      <td>
									  <?php
									  $tt = DB::select("SELECT hodem, ten FROM table_sinhvien WHERE masv = ? ", [$value->bienban->nguoilapbienban]);
									  if (count($tt) > 0){
									  ?>
									  {{$tt[0]->hodem . " " . $tt[0]->ten}}
									  <?php
									  }
									  ?>
									  </td>
                                      <td>{{\Carbon\Carbon::make($value->bienban->thoigianhop)->format('d/m/Y')}}</td>
                                      <td>
                                          <a href="{{route('sv.hoplop.xembienban', ['id' => $value->bienban->id])}}" class="settings" title="Xem biên bản" data-toggle="tooltip"><button class="btn btn-success">Xem</button></a>
                                          @if(!$value->bienban->xacnhan_khoa)
                                              <a href="{{route('sv.hoplop.suabienban', ['id' => $value->bienban->id])}}" class="delete" title="Sửa biên bản" data-toggle="tooltip"><button class="btn btn-success">Sửa</button></a>
                                          @endif
                                      </td>
                                  </tr>
                              @else
                                  <tr>
                                      <td>{{$i}}</td>
                                      <td>Họp lớp tháng {{$value->thang_text}}</td>
                                      <td colspan="5" style="text-align: center">
                                          <a href="{{route("sv.hoplop.taobienban", ['thang' => $value->thang])}}" class="settings" title="Settings" data-toggle="tooltip"><button class="btn btn-primary">Tạo biên bản</button></a>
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
