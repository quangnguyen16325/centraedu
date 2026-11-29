@extends('layouts.main')

@section('content')
@if (\App\Entity\UserDepartments::where('id_user', Auth::user()->id)->where('role', 1)->count() || \App\Entity\UserDepartments::where('id_user', Auth::user()->id)->where('id_don_vi', 1)->count())
<a href="/lichcongtac/create" class="btn btn-danger">Đăng ký lịch tuần</a>
@endif

<hr>



<div class="container">


  <div class="">
    @if (count($today))


    <div class="alert alert-success">
      <ul>


        @foreach ($today as $t)
        <li>
          vào {{ preg_replace('/^[0-9]{4}-[0-9]{2}-[0-9]{2}[\s]+(.*):[0-9]{2}$/', "$1", $t->time) }} tại {{ $t->place }}
          <br>
          nội dung chính:
          <br>
          {!! $t->abstract !!}
        </li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>


</div>
@php
$firstMon = strtotime($firstMon);
@endphp
<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">
    <select class="form-control" onchange="location = '/lichcongtac/?key=' + this.value;">
      @while ($firstMon <= strtotime(date("Y-m-d")))

        <option value="{{strtotime(date("Y-m-d", $firstMon))}}" {{ $current == strtotime(date("Y-m-d", $firstMon)) ? "selected": "" }}>{{ date("d/m/Y", $firstMon) . ' - ' . date("d/m/Y", strtotime('next sunday of ' . date("Y-m-d", $firstMon))) }}</option>
        @php
        $str = date("Y-m-d", $firstMon);
        $firstMon = strtotime("monday next week back of $str");
        @endphp


        @endwhile
    </select>
    <br>
  </div>
</div>


<table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Ngày</th>
      <th scope="col">Thời gian</th>
      <th scope="col">Nội dung chính</th>
      <th scope="col">Thành phần tham dự</th>
      <th scope="col">Địa điểm</th>
      <th scope="col">Chủ trì</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @for($i = 1; $i <= 8; $i ++)

      @php
      $thisday=[];
      foreach ($names as $name)
      if (date('w', strtotime("$name->time")) == $i % 7)
      $thisday [] = $name;
      $hasWriten = false;
      @endphp

      @foreach ($thisday as $action)
      <tr>
        @if (!$hasWriten)
        <th rowspan={{ count($thisday) }}>
          {{["Chủ Nhật", "Thứ Hai", "Thứ Ba", "Thứ Tư", "Thứ Năm", "Thứ Sáu", "Thứ Bảy"][$i % 7]}}
          <br>
          ({{ date('d/m', strtotime($action->time)) }})
        </th>
        @php
        $hasWriten = true;
        @endphp

        @endif
        @php
        $className = '';
        if ($action->status == 1){
        $className = 'action-waiting';
        }else{
        if ($action->status == 2){

        foreach ($action->partakers as $p)
        if ($p->id_user == auth()->user()->id){
        $className = 'action-related';
        break;
        }

        }else{
        $className = 'hidden';
        }
        }
        @endphp
        <td class={{ $className }}>{{ preg_replace('/^[0-9]{4}-[0-9]{2}-[0-9]{2}[\s]+(.*):[0-9]{2}$/', "$1", $action->time) }}</td>
        <td class={{ $className }}>{!! $action->abstract !!}</td>
        <td class={{ $className }}>{!! $action->thanhphan !!}</td>
        <td class={{ $className }}>{{ $action->place }}</td>
        <td class={{ $className }}>{{ $action->chair }}</td>
        <td class={{ $className }}>
          <div class="d-flex">
            @if ($action->status == 1 || \App\Entity\UserDepartments::where('id_user', auth()->user()->id)->where('id_don_vi', 1)->count())
            @if ($action->auth == auth()->user()->id || \App\Entity\UserDepartments::where('id_user', auth()->user()->id)->where('id_don_vi', 1)->count())
            <a href="/lichcongtac/{{ $action->id }}/edit" class="btn btn-link"><i class="far fa-edit"></i></a>
            @endif

            @if (App\Entity\UserDepartments::where('id_user', Auth::user()->id)->where('id_don_vi', 1)->count())
            @if ($action->status == 1)
            <form action="/lichcongtac/{{ $action->id }}/accept" method="POST">
              @csrf
              <button class="btn btn-success"><i class="fas fa-check"></i></button>
            </form>
            @endif
            @endif



            @if ($action->auth == auth()->user()->id || \App\Entity\UserDepartments::where('id_user', auth()->user()->id)->where('id_don_vi', 1)->count())

            <form action="/lichcongtac/{{ $action->id }}" method="POST">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger"><i class="far fa-trash-alt"></i></button>
            </form>
            @endif
            @endif

          </div>
        </td>
      </tr>
      @endforeach
      @endfor
  </tbody>
</table>
@endsection