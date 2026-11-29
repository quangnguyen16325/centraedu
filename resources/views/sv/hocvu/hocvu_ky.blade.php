@extends('sv.sv_master')
@section('content')
  <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Điểm tổng kết

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p></p>

                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                            <tr class="headings">
                                <th class="column-title"># </th>
                                <th class="column-title">Học kỳ</th>
                                <th class="column-title">Số TC-ĐK</th>
                                <th class="column-title">Số TC-ĐK Mới</th>
                                <th class="column-title">Điểm 4</th>
                                <th class="column-title">Điểm 10</th>
                                <th class="column-title">Điểm HB</th>
                                <th class="column-title">TC TL HK</th>
                                <th class="column-title">Xếp loại</th>
                                <th class="column-title">Điểm 4 TL</th>
                                <th class="column-title">Điểm 10 TL</th>
                                <th class="column-title">TC Tích lũy</th>
                                <th class="bulk-actions" colspan="7">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                </th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php $stt=1; 
							if ($hocvu == null){
							?>
							<tr>
								<td colspan="13" align="center">Hiện tại chưa có kết quả học vụ</td>
							</tr>
							<?php
							}
							?>
                            @foreach($hocvu as $item)
                                <tr class="even pointer">
                                    <td align="center" class=" ">{!! $stt++ !!}</td>
                                    <?php $namhochocky = DB::table('table_namhoc_hocky')->select('nambatdau','namketthuc','hocky')->where('id',$item['namhoc'])->first(); ?>
                                    <td class=" ">Học kỳ {!! $item['hocky'] !!}, năm {!! $namhochocky->nambatdau !!} - {!! $namhochocky->namketthuc !!}</td>
                                    <td class=" ">{!! $item['sotcDK'] !!}</td>
                                    <td class=" ">{!! $item['soTCMoi'] !!}</td>
                                    <td class=" "><b><code>{!! $item['diemTB4'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTB10'] !!}</td>
                                    <td class=" ">{!! $item['diemHB'] !!}</td>
                                    <td class=" ">{!! $item['soTCTLhocki'] !!}</td>
                                    <td class=" "><b><code>{!! $item['xeploai'] !!}</code></b></td>
                                    <td class=" ">{!! $item['diemTL4'] !!}</td>
                                    <td class=" ">{!! $item['diemTL10'] !!}</td>
                                    <td class=" ">{!! $item['soTCTL'] !!}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <!-- /page content -->
@stop