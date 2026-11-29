@extends('admincp.ad_master')
@section('content') 
<style>


/* thong ke khung */

.thong-ke-khung {
    width: 100%;
    height: auto;
}

.thong-ke-khung .nopadding {
    margin: 0;
    padding: 0;
}

.thong-ke-khung .row {
    width: 100%;
    height: 100%;
	margin-left: 5px;
}

.thong-ke-khung .row .body-thong-ke-khung {
	width: 100%;
}

.thong-ke-khung .title {
	width: 100%;
	height: 52px;
	border: 1px solid transparent;
    border-radius: 4px;
	margin-bottom: 20px;
	margin-top: 20px;
	color: #fff;
    background-color: rgba(38,185,154,.88);
    border-color: rgba(38,185,154,.88);
}

.thong-ke-khung .title p {
	line-height: 47px;
	padding-left: 7px;
}

.thong-ke-khung .row .list-thong-ke {
	width: 100%;
	height: auto;
	margin: 0;
	padding: 0;
	margin-bottom: 25px;
}

.thong-ke-khung .row .list-thong-ke div {
	height: 60px;
	display: inline-grid;
	border: 1px solid #ccc;
	margin-right: 10px;
}

.thong-ke-khung .row .list-thong-ke div span {
	width: 100%;
	padding-left: 10px;
	padding-right: 15px;
	line-height: 60px;
}

.thong-ke-khung .row .body-thong-ke-khung .title-table i {
	padding-right: 5px;
	font-size: 20px;
	color: #AD0101;
}

.thong-ke-khung .row .body-thong-ke-khung .title-table span{
	color: #AD0101;
}

.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung {
	width: 100%;
	margin-top: 10px;
	margin-bottom: 100px;
	border-collapse: collapse;
    font-size: 0.9em;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
	
}

.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung, 
.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung td {
	border: 1px solid #ccc;
	text-align: center;
}

.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung th,
.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung td {
    padding: 7px 10px;
}

.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung tbody tr:last-of-type {
    border-bottom: 2px solid #009879;
}

.thong-ke-khung .row .body-thong-ke-khung .table-thong-ke-khung thead tr {
    background-color: #009879;
    color: #ffffff;
    text-align: left;
}
</style>
<div class="thong-ke-khung">
    <div class="container-fluid">

        <div class="row">
			<div class="col-md-12 nopadding title">
				<p>Thống kê khung</p>
			</div>
		</div>

        <div class="row">
            <div class="col-md-12 nopadding body-thong-ke-khung">

                <div class="title-table">
                    <i class="fas fa-list"></i><span>THỐNG KÊ KHUNG CHƯƠNG TRÌNH</span>
                </div>

                <table class="table-thong-ke-khung">
                    <thead> 
                        <tr>
                            <td>STT</td>
                            <td>Mã ngành</td>
                            <td>Tên Khung chương trình</td>
                            <td>Tổng số học phần</td>
                            <td>Thiếu đề cương</td>
                            <td>Thiếu lịch trình</td>
                            <td>Thiếu điều kiện học trước</td>
                            <td></td>
                        </tr>    
                    </thead> 
 
                   <tbody>
                        <?php $stt=1; ?>
                        @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh) 
                            @if(isset($value_all_khungchuongtrinh->hasChild))
                            <tr style="background: #E3E3E3;">
                                <td>{{$stt++}}</td>
                                <td></td>
                                <td colspan="6" style="text-align: left;">{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</td>
                            </tr>
                            @elseif($value_all_khungchuongtrinh->level == 1)
                            <tr>
                                <td>{{$stt++}}</td>
                                <td></td>
                                <td style="text-align: left;" >|___{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</td>
                                <td style="color: #AD0101;">{{$value_all_khungchuongtrinh->tongsohocphan}}</td>
                                <td>{{$value_all_khungchuongtrinh->hocphanthieudecuong}} / <font style="color: #AD0101;">{{$value_all_khungchuongtrinh->tongsohocphan}}</font> </td>
                                <td>{{$value_all_khungchuongtrinh->hocphanthieukhgd}}  / <font style="color: #AD0101;">{{$value_all_khungchuongtrinh->tongsohocphan}}</font> </td>
                                <td></td>
                                <td>
                                    <a href="{{URL::to('admincp/decuong/thong-ke-khung-chi-tiet/'.$value_all_khungchuongtrinh->id)}}" style="color:#009879;"><i class="fas fa-chevron-circle-right"></i> Xem chi tiết</a>
                                </td>
                            </tr>
                            @else
                            <tr>
                                <td>{{$stt++}}</td>
                                <td></td>
                                <td style="text-align: left;" >{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</td>
                                <td style="color: #AD0101;" >{{$value_all_khungchuongtrinh->tongsohocphan}}</td>
                                <td>{{$value_all_khungchuongtrinh->hocphanthieudecuong}} / <font style="color: #AD0101;">{{$value_all_khungchuongtrinh->tongsohocphan}}</font> </td>
                                <td>{{$value_all_khungchuongtrinh->hocphanthieukhgd}} / <font style="color: #AD0101;">{{$value_all_khungchuongtrinh->tongsohocphan}}</font> </td>
                                <td></td>
                                <td>
                                    <a href="{{URL::to('admincp/decuong/thong-ke-khung-chi-tiet/'.$value_all_khungchuongtrinh->id)}}" style="color:#009879;"><i class="fas fa-chevron-circle-right"></i> Xem chi tiết</a>
                                </td>
                            </tr>
                            @endif

                        @endforeach

                   </tbody>

                        
                </table>

            </div>
        </div>
    </div>
</div>


@endsection