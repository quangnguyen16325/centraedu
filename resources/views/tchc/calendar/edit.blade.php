@extends('layouts.main')

@section('content')

<form action="/lichcongtac/{{ $detail->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row d-flex justify-content-center">
        <div class="col-12 col-md-6">


            <div class="form-group">
                <label for="abstract">Nội dung công việc</label>
                <textarea name="abstract" id="abstract-editor" class="form-control">{{ $detail->abstract }}</textarea>
            </div>
            <div class="row">
                <div class="form-group col-6">
                    <label for="place">Địa điểm</label>
                    <input type="text" name="place" id="place" value="{{ $detail->place }}" class="form-control">
                </div>
                <div class="form-group col-6">
                    <label for="chair">Chủ trì</label>
                    <input type="text" name="chair" id="chair" value="{{ $detail->place }}" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="thanhphan">Thành phần tham dự</label>
                <textarea name="thanhphan" id="abstract-editor" class="form-control">{{ $detail->thanhphan }}</textarea>
            </div>

            <div class="row">

                <div class="form-group col-12">
                    <label for="time">Thời gian</label>
                    <input type="datetime-local" name="time" id="" class="form-control" value="{{ preg_replace('/^([^ ]+).*([0-9]{2}:[0-9]{2}):.*$/', "$1T$2",$detail->time) }}">
                </div>
            </div>




        </div>
        <div class="col-12 col-md-6">
            <h3>Người tham dự</h3>
            <partaker />
        </div>

        <div class="col-12 mt-5">
            <div class="form-group">
                <input type="submit" value="Xong!" class="form-control btn btn-danger">
            </div>
        </div>

    </div>
</form>
@endsection