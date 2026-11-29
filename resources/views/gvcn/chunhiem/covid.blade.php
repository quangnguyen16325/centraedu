@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <strong>Thông báo:</strong> Chức năng này hiện không còn khả dụng.
            </div>
        </div>
    </div>
<!-- /page content -->
@stop