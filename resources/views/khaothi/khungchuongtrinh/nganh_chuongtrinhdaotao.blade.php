@extends('admincp.ad_master')
@section('content')

<div class="chuong-trinh-dao-tao">
    <div class="container-fliud">

        <div class="row">
            <div class="col-md-12 nopadding">

                <p class="title-cdtdt">Chương trình đào tạo thuộc: {{$name_khoa}}</p>

                <table class="table-danh-sach">
                    <thead> 
                        <tr>
                            <td>STT</td>
                            <td>Tên chương trình</td>
                            <td>Số TC</td>
                            <td>Thời gian đào tạo</td>
                            <td>Hình thức đào tạo</td>
                            <td>Trình dộ</td>
                            <td></td>
                        </tr>
                    </thead>
                        <?php $stt=1; ?>
                        @foreach($all_nganh as $value_all_nganh)
                        <tr>
                            <td>{{$stt++}}</td>
                            <td>{{$value_all_nganh->tenkhungchuongtrinh}}</td>
                            <td>{{$value_all_nganh->soTCTCbatbuoc}}</td>
                            <td>{{$value_all_nganh->thoigian}} năm</td>
                            <td>{{$value_all_nganh->tenHinhThuc}}</td>
                            <td>{{$value_all_nganh->trinhdo}}</td>
                            <td>
                                <a href="<?php echo url('admincp/quan-ly/khung-chuong-trinh/'.$value_all_nganh->kid); ?>" style="color:#FFF;"><button class="btn btn-primary">Xem chi tiết</a></a>
                                <!--<a href="<?php echo url('admincp/decuong/khoi-kien-thuc/'.$value_all_nganh->kid); ?>" style="color:#009879;"><button class="btn btn-success">Khối kiến thức</button></a>-->
                                <a href="<?php echo url('admincp/quan-ly/ma-tran-chuan-dau-ra/1');?>" style="color:#009879;"><button class="btn btn-danger">Ma trận chuẩn đầu ra</button></a>
								<?php
								
								?>
                            </td>
                        </tr>
                        @endforeach
                    <tbody>
                        
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

@endsection