@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách đợt đăng ký tín chỉ

                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="">

                    </p>
                    <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</th>
                            <th width="20%">Tên đợt đăng ký</th>
                            <th>Loại đăng ký</th>
                            <th>Năm học</th>
                            <th>Học kỳ</th>
                            <th>Ngày bắt đầu</th>
                            <th>Ngày kết thúc</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; 
						
						$dot = DB::select("SELECT a.*, b.*,a.id as aid FROM table_dangkytinchi_dot AS a, table_namhoc_hocky AS b WHERE a.namhoc = b.id AND a.hocky = b.hocky ORDER BY trangthai,namhoc DESC");
						?>
                        @foreach($dot as $item)
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item->tendotdangky !!}</td>
                                <td class=" ">
								<?php
								if ($item->loaidangky == 0) echo "<b>Đăng ký chính</b>";
								else echo "Đăng ký học ghép";
								?>
								</td>
                                <td class=" "><?php echo $item->nambatdau." ".$item->namketthuc;?></td>
                                <td class=" "><?php echo $item->hocky;?></td>
                                <td class=" "><?php echo $item->ngaybatdau;?></td>
                                <td class=" "><?php echo $item->ngayketthuc;?></td>
                                <td class=" "><?php 
								if ($item->status == 0) echo "<span style='color: red'>Đã hết hạn</span>";
								else echo "<span style='color: #008000'><b>Đang mở</b></span>";
								?>
								</td>
                                <td class=" last">
								
								<a href="/admincp/dot-dang-ky-tin-chi/<?php echo $item->aid;?>" name="dslhp"><span class="fa fa-group"></span></a></td>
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