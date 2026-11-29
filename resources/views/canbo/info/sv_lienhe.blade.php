@extends('gv.master')
@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh bạ cán bộ</h2>

            <div class="clearfix"></div>
        </div>

		<!-- page content -->
<style>
    .profile_details .profile_view {height: 300px;}
</style>
    <!-- top tiles -->
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 text-center">

                    </div>
                    <div class="clearfix"></div>
                    @foreach($ttGv as $item)
                        <div class="col-md-3 col-sm-3 col-xs-12 profile_details" style="clear:initial">
                            <div class="well profile_view">
                                <div class="col-sm-12">
                                    <h4 class="brief"><i>Giảng viên</i></h4>
                                    <div class="left col-xs-7">
                                        <h2>{!! $item['chucdanh'] !!}.{!! $item['hodem'] !!} {!! $item['ten'] !!} </h2>
                                      
                                    </div>
                                    <div class="right col-xs-5 text-center">
                                        <img style="width: 100px; height: 100px; object-fit: cover;" class="img-circle" 
                                 src="{{ $item->avatar_url ?? (env('CDN_URL').'/daotao/cocau/'.($item->username ?? str_replace(["@vku.udn.vn", "@ptit.ig-sol.com", "@gmail.com"], "", $item->email)).'.png') }}" 
                                 onerror="this.src='https://vku.udn.vn/images/user.png'" alt="&nbsp;">
                                    </div>
                                </div>
                                <div class="col-xs-12 bottom text-center">
									  <ul class="list-unstyled">
                                            <li> {!! $item['email'] !!}</li>
                                            <li><i class="fa fa-phone"></i> Phone #: {!! $item['phone'] !!}</li>
                                        </ul>
                                    <div class="col-xs-12 col-sm-12 emphasis">
                                        <button type="button" class="btn btn-primary btn-xs">
                                            <i class="fa fa-link"> </i> <a style="color: #FFF" target="_blank" href="http://scv.udn.vn/{!! $item['scv'] !!}">Website</a>
                                        </button>
										<button type="button" class="btn btn-success btn-xs">
                                            <i class="fa fa-link"> </i> <a style="color: #FFF" target="_blank" href="{!! $item['scholar'] !!}">Scholar</a>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>


    <!-- /top tiles -->

    <!-- /page content -->
@stop