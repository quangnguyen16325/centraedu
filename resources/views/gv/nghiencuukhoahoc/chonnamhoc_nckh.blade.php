@extends('gv.master')
@section('content')

<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<div class="chon-nam-hoc-nckh">
    <div class="container">
        <div class="row">
			
            <div class="col-md-12 nopadding">
                <div class="table-chon-nam-hoc-nckh">
				<h2 style="text-align:center">GV chọn năm học để tương tác khai báo giờ nghiên cứu khoa học</h2>
                    <table class="table table-bordered table-hover" style="margin-top:20px;">
                        <thead>
                            <tr>
                                <td>#</td>
                                <td style="width:55%;">Năm học</td>
                                <td>Cấu hình</td>
                                <td>Tình trạng</td>
                                <td>Chọn</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $stt=1; ?>
                            @foreach ($all_namhoc as $value_all_namhoc)
                                <tr>
                                    <td>{{$stt++}}</td>
                                    @if ($value_all_namhoc->hienhanh == 1)
                                        <td>
                                            <a href="#">{{$value_all_namhoc->nambatdau.' - '.$value_all_namhoc->namketthuc}}:  <b>01/08/{{$value_all_namhoc->nambatdau}} - 31/07/{{$value_all_namhoc->namketthuc}}</b></a>
                                        </td>
                                    @else
                                        <td>
                                            <a>{{$value_all_namhoc->nambatdau.' - '.$value_all_namhoc->namketthuc}}: 01/08/{{$value_all_namhoc->nambatdau}} - 31/07/{{$value_all_namhoc->namketthuc}}</a>
                                        </td>
                                    @endif
                                    
                                    <td>Đã cấu hình</td>
                                    @if ($value_all_namhoc->hienhanh == 1)
                                        <td>Đang mở</td>
                                    @else
                                        <td style="color:#ea6153;">Đã đóng</td>
                                    @endif
									<td>
										   <a href="<?php echo url('gv/nckh/chon-nam-nghien-cuu-khoa-hoc/'.$value_all_namhoc->id); ?>"><button class="btn btn-primary">Chọn</button></a>
									</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection