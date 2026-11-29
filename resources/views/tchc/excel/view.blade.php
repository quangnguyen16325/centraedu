@extends('layouts.main')

@section('content')
<div class="row justify-content-center">
  <div class="col-12 col-sm-10 col-md-8 col-lg-6">

    <form action="{{ action('ExcelController@store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label for="file_xls">File excel</label>
        <input type="file" name="file_xls" id="file_xls" class="form-control">
      </div>
      <div class="form-group">
        <input type="submit" value="Tải lên" class="form-control btn btn-danger">
      </div>
    </form>
  </div>
</div>
@endsection