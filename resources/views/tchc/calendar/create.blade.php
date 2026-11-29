@extends('layouts.main')

@section('content')

<form action="/lichcongtac" method="POST">
    @csrf
    <div class="row d-flex justify-content-center">
        <div class="col-12 col-lg-6">


            <div class="form-group">
                <label for="abstract">Nội dung công việc</label>
                <textarea name="abstract" id="abstract-editor" class="form-control"></textarea>
            </div>
            <div class="row">
                <div class="form-group col-6">
                    <label for="place">Địa điểm</label>
                    <input type="text" name="place" id="place" value="" class="form-control">
                </div>
                <div class="form-group col-6">
                    <label for="chair">Chủ trì</label>
                    <input type="text" name="chair" id="chair" value="" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label for="thanhphan">Thành phần tham dự</label>
                <textarea name="thanhphan" id="abstract-editor" class="form-control"></textarea>
            </div>

            <div class="row">

                <div class="form-group col-12">
                    <label for="time">Thời gian</label>
                    <input type="datetime-local" name="time" id="" class="form-control" value="{{ date("Y-m-d\TH:i") }}">
                </div>
            </div>




        </div>
        <div class="col-12 col-lg-6">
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