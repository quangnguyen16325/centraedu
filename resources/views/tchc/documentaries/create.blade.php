@extends('admincp.ad_master')
@section('content')
<div class="container col-md-12 col-sm-12 col-xs-12">


  <div class="col-12 col-sm-10 col-md-8 col-lg-6">


    <form action="{{ action('DocumentariesController@store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label for="type"> </label>
        <select name="type" id="type" class="form-control">
          <option value="0" selected>Công văn đến</option>
          <option value="1">Công văn đi</option>
        </select>
      </div>
      <hr>
      <div class="row">
        <div class="col-6 form-group">
          <label for="index"> </label>
          <input type="text" name="index" id="index" value="" class="form-control" placeholder="Số công văn">
        </div>

        <div class="col-6 form-group">
          <label for="local_index"> </label>
          <input type="number" name="local_index" id="local_index" value="" class="form-control" placeholder="Số công văn nội bộ">
        </div>
      </div>

      <div class="form-group">
        <label for="abstract"> </label>
        <input type="text" name="abstract" id="abstract" value="" class="form-control" placeholder="Trích yếu">
      </div>

      <div class="form-group">
        <label for="summary">Tóm tắt</label>
        <textarea name="summary" id="summary" class="form-control"></textarea>
      </div>

      <div class="row">
        <div class="col-6">
          <label for="release_date">Ngày phát hành</label>
          <input type="date" name="release_date" id="release_date" value="{{ date('Y-m-d') }}" class="form-control">
        </div>
        <div class="col-6">
          <label for="effective_date">Ngày hiệu lực</label>
          <input type="date" name="effective_date" id="effective_date" value="{{ date('Y-m-d') }}" class="form-control">
        </div>

      </div>

      <div class="form-group">
        <label for="receive_date">Ngày nhận</label>
        <input type="date" name="receive_date" id="receive_date" value="{{ date('Y-m-d') }}" class="form-control">
      </div>

      <hr>
      <div class="form-group">
        <label for="id_loai_cong_van">Loại công văn</label>
        <select name="id_loai_cong_van" id="id_loai_cong_van" class="form-control">
          @foreach($types as $key => $value)
          <option value="{{ $key }}">{{ $value }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="id_noi_ban_hanh">Đơn vị ban hành</label>
        <select name="id_noi_ban_hanh" id="id_noi_ban_hanh" class="form-control">
          @foreach($from as $key => $value)
          <option value="{{ $key }}">{{ $value }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="signed_by">Người ký</label>
        <input type="text" name="signed_by" id="signed_by" value="" class="form-control">
      </div>
      <div class="form-group">
        <label for="docs">Các file đính kèm</label>
        <input type="file" name="docs[]" id="docs" class="form-control" multiple>
      </div>

      <br>
      <div class="form-group">
        <input type="submit" value="Tải lên" class="btn btn-danger form-control need-preload">
      </div>

    </form>
  </div>
</div>


@endsection