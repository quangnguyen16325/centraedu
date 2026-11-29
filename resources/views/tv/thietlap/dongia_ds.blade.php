@extends('admincp.ad_master')
@section('content')
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Đối soát đơn giá học phí</h3>
            </div>
        </div>

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Thông tin chung <small>{{ $field_name }}</small></h2>
                        <ul class="nav navbar-right panel_toolbox">
                             <li><button onclick="window.print()" class="btn btn-sm btn-default"><i class="fa fa-print"></i> In trang</button></li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-xs-12">
                                <div class="tile-stats" style="padding: 10px; border: 1px solid #ddd; background: #f9f9f9;">
                                    <div class="icon" style="right: 20px; top: 10px;"><i class="fa fa-users" style="font-size: 30px; color: #34495e;"></i></div>
                                    <div class="count" style="font-size: 24px; font-weight: bold;">{{ count($lop) }}</div>
                                    <h3 style="font-size: 14px; color: #73879C; margin: 0;">Tổng số sinh viên</h3>
                                </div>
                            </div>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <div class="tile-stats" style="padding: 10px; border: 1px solid #ddd; background: #eef5f9;">
                                    @if($hoadon)
                                        <div class="icon" style="right: 20px; top: 10px;"><i class="fa fa-money" style="font-size: 30px; color: #1abb9c;"></i></div>
                                        <div class="count" style="font-size: 24px; font-weight: bold; color: #1abb9c;">{{ number_format($hoadon->dongia_hocmoi) }} VNĐ</div>
                                        <h3 style="font-size: 14px; color: #73879C; margin: 0;">Đơn giá áp dụng (Học mới)</h3>
                                    @else
                                        <div class="count" style="font-size: 18px; color: #d9534f;">Chưa thiết lập đơn giá</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="ln_solid"></div>

                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="5%">STT</th>
                                        <th width="15%">Mã SV</th>
                                        <th>Họ đệm</th>
                                        <th width="10%">Tên</th>
                                        <th>Ngành học</th>
                                        <th width="10%">Khóa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lop as $index => $sv)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td style="font-weight: bold; color: #2a3f54;">{{ $sv->masv }}</td>
                                        <td>{{ $sv->hodem }}</td>
                                        <td style="font-weight: bold;">{{ $sv->ten }}</td>
                                        <td>{{ $sv->tennganh }}</td>
                                        <td align="center"><span class="label label-info">{{ $sv->khoahoc }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
