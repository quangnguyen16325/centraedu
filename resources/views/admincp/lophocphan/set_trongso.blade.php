@extends('gv.master')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Trọng số lớp học phần "<?php echo ($lophp->tenlop);?>"</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        @include('gv.blocks.error')
                        <form id="settrongso" name="settrongso" action="" method="POST" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12">
							Chọn nhanh
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<select onchange="quickchoose()" id="quick">
									<option value="0">Chọn</option>
									<option value="1">Học phần lý thuyết</option>
									<option value="2">Học phần lý thuyết + thực hành</option>
									<option value="3">Học phần đồ án</option>
									<option value="4">Học phần NMN</option>
								</select>
							</div>
						</div>
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
                            @foreach($tsLhp as $item_ts)
                              <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="{!! $item_ts->matrongso !!}">{!! $item_ts->tentrongso !!}
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="{!! $item_ts->matrongso !!}" name="{!! $item_ts->matrongso !!}"  value="{!! $item_ts->trongso !!}"  class="form-control col-md-7 col-xs-12" >
                                </div>
                              </div>
                            @endforeach

                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <button type="submit" onclick="checkvalue()" class="btn btn-success">Cập nhập</button>
                                    <a href="/admincp/them-sinh-vien-lhp/{{ Request()->id }}"><button type="button" class="btn btn-warning">Quản lý sinh viên</button></a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    <script>
		function quickchoose(){
			var pack = $('#quick').val();
			
			if (pack == "1"){
				$('#chuyen_can').val(0.2); $('#giua_ky').val(0.2); $('#cuoi_ky').val(0.6);  $('#do_an').val(0);  $('#bai_tap').val(0);  
			}else if (pack == "2"){
				$('#chuyen_can').val(0.1); $('#bai_tap').val(0.2); $('#giua_ky').val(0.2); $('#cuoi_ky').val(0.5);$('#do_an').val(0);  
			}else if (pack == "3"){
				$('#do_an').val(0);$('#chuyen_can').val(0); $('#bai_tap').val(0); $('#giua_ky').val(0); $('#cuoi_ky').val(1);
			}else if (pack == "4"){
				$('#do_an').val(0);$('#chuyen_can').val(0.3); $('#bai_tap').val(0); $('#giua_ky').val(0); $('#cuoi_ky').val(0.7);
			}
		}
        function checkvalue() {
            var chuyencan  = $('#chuyen_can').val() ? $('#chuyen_can').val() : 0;
            var baitap     = $('#bai_tap').val() ? $('#bai_tap').val() : 0;
            var giuaky     = $('#giua_ky').val() ? $('#giua_ky').val() : 0;
            var cuoiky     = $('#cuoi_ky').val() ? $('#cuoi_ky').val() : 0;
            var doan       = $('#do_an').val() ? $('#do_an').val() : 0;
            var tongtrongso =  parseFloat(chuyencan) + parseFloat(baitap) + parseFloat(giuaky)+ parseFloat(cuoiky) + parseFloat(doan);
			
            if (tongtrongso == 1)
            {
                alert("Xác nhận thay đổi?");
                return true;
            }
            else if (tongtrongso != 1)
            {
                alert("Tổng Trọng số của lớp học phần phải bằng 1");
                return false;
            }

        }
    </script>
@stop