@section('pageTitle', 'Nội dung giảng dạy - ' . $lophp[0]->tenlop)
@extends('admincp.ad_master')
@section('content')

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            @include('shared.noidunggiangday_content', [
                'show_trongso' => false,
                'show_progress_bars' => true,
                'show_gv_actions' => false,
                'show_svvang_detail' => true,
                'use_cached_nguoiday' => true,
            ])
        </div>
    </div>
</div>

@stop
