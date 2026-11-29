@extends('layouts.main')

@section('content')
<form action="{{ action('DepartmentsController@store') }}" method="POST">
  @csrf
  <div class="form-group">
    <label for="name">Tên đơn vị</label>
    <input type="text" name="name" id="name" value="" class="form-control">
  </div>
  <div class="form-group">
    <label for="index">STT</label>
    <input type="number" name="index" id="index" value="0" class="form-control">
  </div>
  <div class="form-group">
    <input type="submit" value="Xong!" class="form-control btn btn-danger">
  </div>
</form>

@endsection