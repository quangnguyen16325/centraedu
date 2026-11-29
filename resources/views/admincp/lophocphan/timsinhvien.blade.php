@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
	 
    <div class="right_col" role="main">
        <!-- top tiles -->
        <div class="row">
            <div id="loading" class="col-md-12 col-sm-12 col-xs-12">
                @include('admincp.lophocphan.timsinhvien_ajax')
            </div>
			

        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
   
@stop