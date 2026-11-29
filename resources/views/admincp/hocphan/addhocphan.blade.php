@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thêm học phần</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
          <h3>Số học phần cần thêm</h3>
          <input type="number" class="form-control col-md-4 col-xs-12" id="num" onchange="renderForm()" placeholder="Nhập số học phần muốn thêm">
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thêm học phần</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <div id="form">
          <form action="{{route('ad.postThemHocPhan')}}" method="post" >
            {{ csrf_field() }}
            <div class="form-inline">
              <fieldset class="form-group">
                <label for="mahp">Mã học phần</label>
                <input type="text" name="mahocphan[]" class="form-control" id="exampleInputEmail1" placeholder="Mã Học Phần">
              </fieldset>
              <fieldset class="form-group">
                <label for="mahp">Tên học phần</label>
                <input type="text" class="form-control"  name="tenhocphan[]" id="ma" placeholder="Mã Học Phần">
              </fieldset>
              <fieldset class="form-group">
                <label for="soTC">Số tín chỉ</label>
                <input type="number" class="form-control"  name="soTC[]" id="soTC" placeholder="Số tín chỉ">
              </fieldset>
            </div>
            <button type="submit" class="btn btn-success">LƯU</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

    

  <!-- /top tiles -->
<!-- /page content -->
<script >
    function renderForm() {
     var content = '<form action="{{route('ad.postThemHocPhan')}}" method="post" >';
     content+='{{ csrf_field() }}';
     for (var i = 0; i < $('#num').val(); i++) {
        content+= '<div class="form-inline"><fieldset class="form-group"><label for="mahp">Mã học phần</label><input type="text" id="ma" onchange="getValidateUnique()" name="mahocphan[]" class="form-control" id="exampleInputEmail1" placeholder="Mã Học Phần">';
        content+='<fieldset class="form-group"><label for="mahp">Tên học phần</label><input type="text" class="form-control"  name="tenhocphan[]"  placeholder="Mã Học Phần"><fieldset class="form-group"><label for="soTC">Số tín chỉ</label><input type="number" class="form-control"  name="soTC[]" id="soTC" placeholder="Số tín chỉ"></div>';
      } 
      content+='<button type="submit" class="btn btn-success">LƯU</button>';
      content+="</form>";
      $('#form').html(content);
    }
//     $("#ma").keyup(function(){
//     console.log(this);
// });

    function getValidateUnique(){
      [].forEach.call(document.querySelectorAll("#form input[type='text']"),
               function(input) {
                   var value = input.value;
                   if (value) check(value)
               }); 
    }
    $( document ).ready(function() {
    $("input:text").keyup(function(){
    console.log(this.value);
    check(this.value)
  });
    });
    function check(key){
      $.ajax({ url: '{{url('admincp/hoc-phan/unique-mahp')}}/'+key, success: function(data) { if(data == 'true') alert("Mã học phần "+key + " đã tồn tài "); } });
    }
</script>
@stop