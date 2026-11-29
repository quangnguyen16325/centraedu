@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách lớp sinh hoạt

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted font-13 m-b-30">

                    </p>
                    <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</th>
                            <th width="20%">Lớp sinh hoạt</th>
                            <th>Số lượng đăng ký khối lượng</th>
                            <th>Số lượng đã nộp học phí</th>
                            <th></th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; ?>
                        @foreach($lopsh as $item)
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item['tenlop'] !!}</td>
                                <td class=" ">
								<?php
									
								
								
								$dsdkkhoiluong = DB::select("SELECT SUM(d.soTC) AS sotc, a.masv, a.trangthai  FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
								WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id 
								GROUP BY masv 
								HAVING a.trangthai = 1", [$namhoc->id, $namhoc->hocky, $item['id']]);
								$sodangkykhoiluong = count($dsdkkhoiluong);
								
								
								
								$dsnophocphi = DB::select("SELECT SUM(d.soTC) AS sotc, a.masv, a.trangthai  FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
								WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id 
								GROUP BY masv 
								HAVING a.trangthai = 0", [$namhoc->id, $namhoc->hocky, $item['id']]);
								$sodangkynophp = count($dsnophocphi);
								
								
								$dslop = DB::select("SELECT SUM(d.soTC) AS sotc, a.masv, a.trangthai  FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
								WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id 
								GROUP BY masv ", [$namhoc->id, $namhoc->hocky, $item['id']]);
								$sodslop = count($dslop);
								echo $sodangkykhoiluong ." / ".$sodslop." (danh sách lớp)";
								?>
								
								
								</td>
                                <td class=" "><?php
								
								
								echo $sodangkynophp ." / ".$sodangkykhoiluong. " (danh sách xác nhận)";
								?></td>
                                <td class=" last">
								
								<a href="{!! URL::route('ad.getDSSVLSH',$item['id']) !!}" name="dslhp"><span class="fa fa-group"></span></a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop