
@extends('admincp.ad_master')


@section('content')
    <!-- page content -->
	<style>
	.dataTables_filter, .btn-group, .pagination {display :none}
	</style>
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
			
				<a href="/admincp/cache-option"><button class="btn btn-info">Cache Option (Khi thay đổi trạng thái hệ thống như Covid)</button></a><br/>
				<a href="/admincp/cache-tkb"><button class="btn btn-info">Cache TKB</button></a><br/>
				<hr/>
				<a href="/admincp/cache-all"><button class="btn btn-success">Cache tất cả</button></a><br/>
				<a href="/admincp/cache-all?dangkytinchi=true"><button class="btn btn-light">+ Cache trước khi đăng ký tín chỉ - các thông tin đăng ký</button></a><br/>
				<a href="/admincp/cache-siso"><button class="btn btn-light">+ Cache sau khi đăng ký tín chỉ - sỉ sô</button></a><br/>
				<a href="/admincp/cache-all?hocphi=true"><button class="btn btn-light">+ Cache học phí</button></a><br/>
				
				<hr/>
				<a href="/admincp/cache-home"><button class="btn btn-success">+ Cache Trang home + Đồ án</button></a><br/>
				<a href="/admincp/backupdiem"><button class="btn btn-success">+ Cache Backup điểm</button></a><br/>
				
				
					
					
					
                
            </div>
        </div>

	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:10000">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
    <!-- /page content -->
@stop