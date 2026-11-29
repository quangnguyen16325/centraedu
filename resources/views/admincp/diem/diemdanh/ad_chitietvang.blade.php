@extends('admincp.ad_master')
@section('content')
<!-- page content -->

<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Chi tiết sinh viên <b>{!! $infoSv->masv !!} - {!! $infoSv->hodem !!} {!! $infoSv->ten !!}</b></h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">

            @if(count($chitietVang) == 0)
            <div class="alert alert-success mt-3" role="alert">
                Học kỳ, năm học này sinh viên không vắng buổi nào.
            </div>
            @else
            <div class="row">
                <!-- Left column: Timeline -->
                <div class="col-md-6 col-sm-12">
                    <h4>Chi tiết vắng theo thời gian</h4>
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Lớp học phần</th>
                                <th>Thời gian vắng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $stt = 1; ?>
                            @foreach($chitietVang as $item)
                            <tr class="even pointer">
                                <td>{!! $stt++ !!}</td>
                                <td><span title="{{ $item->ten_hoc_phan }}">{!! $item->tenlop !!}</span></td>
                                <td>{!! $item->ngaynghi !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Right column: Grouped by Subject/Teacher -->
                <div class="col-md-6 col-sm-12">
                    <h4>Tổng hợp theo học phần</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Học phần</th>
                                <th>Giảng viên</th>
                                <th>Số buổi vắng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stt_group = 1;
                            $grouped = [];
                            foreach ($chitietVang as $item) {
                                $key = $item->idlop;
                                if (!isset($grouped[$key])) {
                                    $grouped[$key] = [
                                        'tenlop' => $item->tenlop,
                                        'ten_hoc_phan' => $item->ten_hoc_phan,
                                        'gv_ten' => $item->gv_hodem . ' ' . $item->gv_ten,
                                        'count' => 0
                                    ];
                                }
                                $grouped[$key]['count']++;
                            }
                            ?>
                            @foreach($grouped as $group)
                            <tr>
                                <td>{!! $stt_group++ !!}</td>
                                <td>
                                    <b>{!! $group['ten_hoc_phan'] !!}</b><br>
                                    <small>{!! $group['tenlop'] !!}</small>
                                </td>
                                <td>{!! $group['gv_ten'] !!}</td>
                                <td class="text-center text-danger font-weight-bold">{!! $group['count'] !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>


<!-- /top tiles -->

<!-- /page content -->
@stop