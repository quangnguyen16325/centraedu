@extends('layouts.main')

@section('content')
<hr>
<a href="/loaicongvan/create" class="btn btn-danger">Thêm loại công văn</a>
<hr>
@if (count($types))
{{-- <div class="row"> --}}
<table class="table table-stripped">
  <tr>
    <th scope="col">#</th>
    <th scope="col">Tên đơn vị</th>
    <th scope="col">Chỉnh sửa</th>
  </tr>

  @foreach ($types as $d)
  <tr>
    <th scope="row">{{$d->index}}</th>
    <td>{{ $d->name }}</td>
    <td class="d-flex">
      <a href="/loaicongvan/{{ $d->id }}/edit" class="btn btn-link">Chỉnh sửa</a>

      <div class="modal fade" id="deleteModal-{{ $d->id }}" tabindex="-1" role="dialog" aria-labelledby="modalLabel-{{ $d->id }}" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabel-{{ $d->id }}">Xóa </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              Bạn có thực sự muốn xóa đơn vị này
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Thôi</button>
              <form action="{{ action('TypesController@destroy', $d->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="submit" class="btn btn-primary" value="Xóa">
              </form>
            </div>
          </div>
        </div>
      </div>

      <button type="button" class="btn btn-link" data-toggle="modal" data-target="#deleteModal-{{ $d->id }}">
        xóa
      </button>


    </td>
  </tr>
  {{-- <div class=" mt-3 mb-3 col-12 col-md-6">
        <div class="type-item-list">
          <h5> {{ $d->name }} </h5>
  <hr>
  <div class="d-flex">
    <a href="/loaicongvan/{{ $d->id }}/edit" class="btn btn-link">Chỉnh sửa</a>
    <form action="{{ action('typesController@destroy', $d->id) }}" method="POST">
      @csrf
      @method('DELETE')
      <input type="submit" class="btn btn-link" value="Xóa">
    </form>
  </div>


  </div>
  </div> --}}
  @endforeach
</table>
{{-- </div> --}}
@else
<span>Không có đơn vị nào</span>
@endif

@endsection