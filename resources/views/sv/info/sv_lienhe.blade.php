@extends('sv.sv_master')
@section('content')
    <!-- page content -->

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
                                        <p><b>{!! $item['tendonvi'] ?? '' !!}</b></p>
                                    </div>
                                    <div class="right col-xs-5 text-center">
                                        <img src="<?php echo env('CDN_URL');?>/cocau/<?php echo $item['username'];?>.png" style="width:200px; margin-top:-20px;height:150px" alt="&nbsp;" class="img-circle img-responsive">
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