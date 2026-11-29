@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Lớp sinh hoạt</u></b> </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table id="datatable" class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp</th>
                    <th>Giáo viên chủ nhiệm</th>
                    <th>Email</th>
                    <th>Khóa</th>
                    <th>Năm học</th>   
                    <th></th>                
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                @if($ds_lsh == NULL || $ds_lsh=="")
                    <tr><td colspan="5">Chưa có Giảng viên</td></tr>
                @else
                    @foreach($ds_lsh as $item)
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->tenlop !!}</td>
                            <td class=" ">{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!} <br></td>
                            <td class=" ">{!! $item->email !!}</td>
                            <td class=" ">Khóa {!! $item->khoahoc !!}</td>
                            <td class=" ">{!! $item->nambatdau !!} - {!! $item->namketthuc !!}</td>
                            <td class="center"><i class="fa fa-pencil fa-fw"></i> <a href="{!! URL::route('ad.editlopsh',$item->lshid) !!}">Sửa</a></td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop