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
    </script>
    <div class="right_col" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Tìm ID Lớp học phần theo</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
						
						<form action="{{route('admincp.getlhpbymasv')}}" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  
						 <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea style="height:300px" name="listsv" class="form-control col-md-7 col-xs-12" ><?php
									echo isset($listsv) ? $listsv : "";
									?></textarea>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea style="height:300px" name="ketqua" class="form-control col-md-7 col-xs-12" ><?php
									if(isset($output)){
										foreach ($output as $o){
											echo $o."\r\n";
										}
									}										
									?></textarea>
                                </div>
                              </div>
							  
                          
                            
                        </div>
						
						 <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                
                                    <button type="submit"  class="btn btn-primary">Get </button>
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
   
@stop