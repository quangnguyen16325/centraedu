<?php
if (session()->get('emailctsv') != ""){
?>
@extends('admincp.ad_master')	
<?php
}else{
	?>
@extends('gv.master')
<?php
}
?>
@section('content')
    <!-- page content -->

        <!-- top tiles -->
    <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Danh sách lớp sinh hoạt</h2>

                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                <table class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Lớp</th>
                        <th>Giáo viên chủ nhiệm</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $stt=1; ?>
                    @foreach($dslopsh as $item)
                        <tr>
                            <th scope="row">{!! $stt++ !!}</th>
                            <td>{!! $item->tenlop !!}</td>
                            <td>{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!}</td>
                            <td><i class="fa fa-info  fa-fw"></i><a href="{!! URL::route('gvcn.getKyhoc',$item->id) !!}"><button class="btn btn-success">Kết quả học vụ</button></a></td>
                            
                            
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
			
			<br/>
			<center><img src="/public/images/hocvu.jpg" width="70%" /></center>
        </div>
    </div>


        <!-- /top tiles -->

    <!-- /page content -->
@stop