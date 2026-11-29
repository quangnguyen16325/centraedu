@extends('admincp.ad_master')
@section('content')
<div class="container col-md-12 col-sm-12 col-xs-12">
  <div class="row">


    <h1>Báo cáo kêt quả công việc</h1>
    <form action="{{ action('TCHC\TasksController@update', $id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="summary">Nội dung</label>
        <textarea name="summary" id="summary" class="form-control"></textarea>
      </div>
      <div class="form-group">
        <label for="files">File đính kèm</label>
        <input type="file" name="files[]" id="files" class="form-control" multiple>
      </div>
      <div class="form-group">
        <input type="submit" value="Xong!" class="form-control btn btn-danger">
      </div>
    </form>

  </div>
  @endsection