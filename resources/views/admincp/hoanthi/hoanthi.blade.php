@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sinh viên: <code>{!! $sinhvien->hodem !!} {!! $sinhvien->ten !!}</code> - Mã sinh viên: {!! $sinhvien->masv !!} - Lớp: {!! $sinhvien->tenlop !!}</u></b> </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table id="datatable" class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp</th>                   
                    <th></th>                
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>

                    @foreach($lhp as $item)
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->tenlop !!}</td>                       
                            <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{!! URL::route('ad.editlopsh',$item->lshid) !!}">Sửa</a></td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop