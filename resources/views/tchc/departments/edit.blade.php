@extends('layouts.main')

@section('content')
<form action="{{ action('DepartmentsController@update', $detail->id) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="form-group">
    <label for="name">Tên đơn vị</label>
    <input type="text" name="name" id="name" value="{{ $detail->name }}" class="form-control">
  </div>
  <div class="form-group">
    <label for="index">STT</label>
    <input type="number" name="index" id="index" value="{{ $detail->index }}" class="form-control">
  </div>
  <div class="form-group">
    <input type="submit" value="Cập nhật!" class="form-control btn btn-danger">
  </div>
</form>
@endsection