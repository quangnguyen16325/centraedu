@section('pageTitle', 'Cổng Thông tin đào tạo')
@include('home.common.header')

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            @include('shared.noidunggiangday_content', [
                'show_trongso' => true,
                'show_progress_bars' => false,
                'show_gv_actions' => false,
                'show_svvang_detail' => false,
                'use_cached_nguoiday' => false,
            ])
        </div>
    </div>
</div>

@include('home.common.footer')