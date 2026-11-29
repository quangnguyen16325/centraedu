@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
	 <script>
		function xemkhoiluong(){
			masv = $("#masv").val();
			 window.open("/admincp/xac-nhan-hoc?masv="+masv, '_blank');
		}
		function xemthoikhoabieu(){
			masv = $("#masv").val();
			 window.open("/admincp/lich-hoc?masv="+masv, '_blank');
			
		}
		function xemthoikhoabieuchitiet(){
			masv = $("#masv").val();
			 window.open("/admincp/tkb?masv="+masv, '_blank');
			
		}
		function xemdiem(){
			masv = $("#masv").val();
			 window.open("/admincp/diem/1?masv="+masv, '_blank');
		}
		
		function xemdiememail(){
			masv = $("#email").val();
			 window.open("/admincp/diem/1/"+masv, '_blank');
			
		}
		
		function xemchuyencan(){
			masv = $("#masv").val();
			 window.open("/chunhiem/tim-gvcn?masv="+masv, '_blank');
			
		}
		function nhapvai(){
			masv = $("#masv").val();
			 window.open("/admincp/nhapvai?masv="+masv, '_blank');
			
		}
		function xemlylich(){
			masv = $("#masv").val();
			 window.open("/ctsv/quan-ly-sinh-vien/"+masv+"/xem", '_blank');
			
		}
    </script>
    <div class="right_col" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Truy vấn sinh viên</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
						       
							<script type="text/javascript">
								$(document).ready(function () {
								$('#masv').first().focus();
							});
							</script>
						
						 <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Nhập mã sinh viên
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="masv" value="<?php echo isset($_GET['masv']) ? $_GET['masv'] : "";?>"  onkeydown="search(this)" class="form-control col-md-7 col-xs-12" >
                                </div>
                              </div>
							  
                          
                              
                            <script>
							function search(ele) {
								if(event.key === 'Enter') {
									xemdiem();        
								}
							}
							</script>
                        </div>
						
						 <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <button type="button" onclick="xemdiem()" class="btn btn-primary">Xem điểm</button>
									<button type="button" onclick="xemchuyencan()" class="btn btn-primary">Xem chuyên cần & học phí</button>
									<button type="button" onclick="xemlylich()" class="btn btn-primary">Xem lý lịch</button>
                                </div>
                            </div>
							
							
							
							  <div class="x_content">
                        <br />
						
						
						 <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Nhập email sinh viên
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="email" value="<?php echo isset($_GET['email']) ? $_GET['email'] : "";?>"  onkeydown="search(this)" class="form-control col-md-7 col-xs-12" >
                                </div>
                              </div>
							  
                          
                              
                            <script>
							function search(ele) {
								if(event.key === 'Enter') {
									xemdiememail();        
								}
							}
							</script>
                        </div>
						
						 <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                    <button type="button" onclick="xemdiememail()" class="btn btn-primary">Xem điểm</button>
									<button type="button" onclick="xemchuyencan()" class="btn btn-primary">Xem chuyên cần & học phí</button>
									<button type="button" onclick="xemlylich()" class="btn btn-primary">Xem lý lịch</button>
                                </div>
                            </div>
						
                    </div>
                </div>
            </div>
        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
   
@stop