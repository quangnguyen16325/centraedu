@extends('gv.master')
@section('content')

<link rel="stylesheet" type="text/css" href="https://raw.githubusercontent.com/loadingio/loading-bar/master/dist/loading-bar.css"/>
<script type="text/javascript" src="https://raw.githubusercontent.com/loadingio/loading-bar/master/dist/loading-bar.js"></script>

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            @include('shared.noidunggiangday_content', [
                'show_trongso' => false,
                'show_progress_bars' => true,
                'show_gv_actions' => true,
                'show_svvang_detail' => true,
                'use_cached_nguoiday' => true,
            ])
        </div>
    </div>
</div>

@stop