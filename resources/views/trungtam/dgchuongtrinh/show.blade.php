@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', $pageTitle)

@section('content')
    @include('trungtam.danhgia.partials.catalog_review_show')
@endsection
