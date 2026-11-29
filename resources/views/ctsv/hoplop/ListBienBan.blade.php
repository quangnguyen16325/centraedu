@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<div class="row">
    <div class="col-md-3">
        <form id="fillter" class="bg-white p-3 mb-3" method="get" action="{{route('ad.hoplop.linklistbienban')}}">
            <h6><i class="fa fa-graduation-cap mr-2"></i>Năm học</h6>
            <select id="namhoc" name="namhoc" class="form-control rounded">
                @foreach($list_kyhoc as $key => $value)
                <option value="{{$value->id}}" {{$selected['namhoc'] == $value->id ? "selected" : ""}}>Năm học {{$value->nambatdau . "-" .$value->namketthuc    }}</option>
                @endforeach
            </select>
            <hr />
            <h6 class="mt-3"><i class="fa fa-calendar-day mr-2"></i>Học kỳ</h6>
            <select id="hocky" name="hocky" class="form-control rounded mb-3">
                <option readonly="">Học kỳ</option>
                <option value="1" {{$selected['hocky'] == 1 ? "selected" : ""}}>HK1</option>
                <option value="2" {{$selected['hocky'] == 2 ? "selected" : ""}}>HK2</option>
            </select>
            <button id="btn" class="btn btn-sm btn-success w-100">Chọn học kỳ</button>
        </form>
        <div class="bg-white p-3 mb-3">
            <h6 class="mt-3"><i class="fa fa-calendar-check mr-2"></i>Tháng</h6>
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @foreach($months as $value)
                <a class="nav-link{{$selected['thang'] == $value ? " active" : ""}}" id="account-tab"
                    href="{{route('ad.hoplop.listhoplop', ['namhoc' => $selected['namhoc'], 'hocky' => $selected['hocky'], 'thang' => $value])}}">
                    <span style="display:inline-block;color: white; background: #5b9bd1; border-radius: 999px;padding:8px;width: 32px;height: 32px;font-weight: 600;text-align: center;">{{(int)$value}}</span>
                    Tháng {{$value}}
                </a><br />
                @endforeach
            </div>
        </div>
        <a href="/ctsv/hop-lop/tong-hop-phan-hoi"><button class="btn btn-success">Trả lời kiến nghị</button></a>
        <div class="bg-white p-3 mb-3">
            <h6><i class="fa fa-chart-pie mr-2"></i>Thống kê</h6>
            <hr />
            <canvas id="thongke"></canvas>
        </div>

    </div>
    <div class="col-md-9">
        <div class="bg-white p-3">
            <h6><i class="fa fa-list mr-2"></i>Danh sách biên bản tháng {{$selected['thang']}}</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div style="background: #0b97c4; padding: 16px;text-align: center">
                        <h6 class="text-white"><i class="fa fa-check-circle mr-2"></i> Đã nộp ({{$thongke->danop}})</h6>
                    </div>
                    <?php
                    $total = 0;
                    ?>
                    <div style="background: rgba(11,151,196,0.15); padding: 16px;text-align: center">
                        <ul class="list_thang ml-0 pl-0" style="height:400px; overflow:auto;">
                            @foreach($arrayMonth as $key => $value)
                            @if(isset($value->bienban))
                            @foreach($value->bienban as $lop => $noidungbienban)
                            @if($noidungbienban != null)
                            <li>

                                {{$lop}} <a class="ml-2"
                                    href="{{route('admin.hoplop.xembienban', ['id' => $noidungbienban->id])}}"><i
                                        class="fa fa-eye mr-1"></i>Xem chi tiết</a> - Vắng <b><?php
                                                                                                // Use pre-loaded attendance counts from handler
                                                                                                $count = isset($attendanceCounts[$noidungbienban->id]) ? $attendanceCounts[$noidungbienban->id] : 0;
                                                                                                echo $count;
                                                                                                $total += $count;
                                                                                                ?></b> SV
                            </li>
                            @endif
                            @endforeach
                            @else
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="background: #ff6161; padding: 16px;text-align: center">
                        <h6 class="text-white"><i class="fa fa-times-circle mr-2"></i>Chưa nộp ({{$thongke->chuanop}})</h6>
                    </div>
                    <div style="background: rgba(255,97,97,0.15); padding: 16px;text-align: center">
                        <ul class="list_thang ml-0 pl-0" style="height:400px; overflow:auto;">
                            @foreach($arrayMonth as $key => $value)
                            @if(isset($value->bienban))
                            @foreach($value->bienban as $lop => $noidungbienban)
                            @if($noidungbienban == null)
                            <?php
                            // Use pre-loaded teacher data from handler
                            $lienlac = "";
                            if (isset($classTeachers[$lop])) {
                                $gv = $classTeachers[$lop];
                                $lienlac = "<b>(" . $gv->hodem . " " . $gv->ten . " " . $gv->phone . ")</b>";
                            }
                            ?>
                            <li>
                                <b style="color:red">{{$lop}}</b> Chưa nộp biên bản <?php echo $lienlac; ?>
                            </li>
                            @endif
                            @endforeach
                            @else
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <hr />
            <b>Tình hình chuyên cần họp lớp - Tổng sv vắng: <?php echo $total; ?></b>
            <br />
            <table class="table table-striped jambo_table bulk_action">
                <tr>
                    <td>STT</td>
                    <td>Họ tên</td>
                    <td>Lớp sinh hoạt</td>
                    <td>Ngày họp lớp vắng</td>
                    <td>Ghi chú</td>
                </tr>
                <?php
                $iii = 0;
                ?>
                @foreach($arrayMonth as $key => $value)
                @if(isset($value->bienban))
                @foreach($value->bienban as $lop => $noidungbienban)
                @if($noidungbienban != null)
                <?php
                // Use pre-loaded attendance details from handler
                $diemdanh = isset($attendanceDetails[$noidungbienban->id]) ? $attendanceDetails[$noidungbienban->id] : [];
                foreach ($diemdanh as $dd) {
                    $total += $count;
                ?>
                    <tr>
                        <td><?php echo ++$iii; ?></td>
                        <td><?php echo $dd->hodem . " " . $dd->ten; ?> </td>
                        <td><?php echo $dd->tenlop; ?></td>
                        <td><?php echo $noidungbienban->thoigianhop; ?></td>
                        <td></td>
                    </tr>
                <?php
                }

                ?>
                @endif
                @endforeach
                @else
                @endif
                @endforeach
            </table>
            <hr />

            <b>I. Công tác chủ nhiệm trong tháng {{$selected['thang']}}/2022</b><br />
            <b>1. Tình hình tổ chức và sinh hoạt lớp tháng {{$selected['thang']}}/2022</b><br />
            - Tháng {{$selected['thang']}}, các lớp sinh hoạt tổ chức sinh hoạt lớp 01 lần/tháng (tổng
            <hr />
            <b><?php echo
                $thongke->danop; ?></b> lớp), các lớp đã thực hiện tổ chức sinh hoạt lớp cho sinh viên đầy đủ<br />
            - Toàn khoa/tổ có <span style="color:red"><?php echo $total; ?></span> lượt SV vắng sinh hoạt lớp<br />
            Thông qua báo cáo tình hình sinh hoạt lớp tháng {{$selected['thang']}}/2022 của các lớp:<br />
            &nbsp;&nbsp;+ Có <?php echo $thongke->danop; ?>. lớp tổ chức sinh hoạt đúng quy định 01 lần/tháng.<br />
            &nbsp;&nbsp;+ Có <?php echo $thongke->chuanop; ?>. lớp tổ chức sinh hoạt thiếu so với quy định
            <table class="table table-striped jambo_table bulk_action">
                <thead>
                    <th>STT</th>
                    <th>GVCN</th>
                    <th>Lớp</th>
                    <th>Trình độ</th>
                    <th>Ngày tổ chức SHL</th>
                    <th>Ngày nộp BB</th>
                    <th>Tổng số SV</th>
                    <th>Số SV vắng</th>
                    <th>Ghi chú</th>
                </thead>
                <?php
                $stt = 0; ?>
                @foreach($arrayMonth as $key => $value)
                @if(isset($value->bienban))
                @foreach($value->bienban as $lop => $noidungbienban)
                @if($noidungbienban != null)
                <?php

                // Use pre-loaded teacher data from handler
                $tengv = "";
                if (isset($classTeachers[$lop])) {
                    $gv = $classTeachers[$lop];
                    $tengv = "" . $gv->hodem . " " . $gv->ten . "</b>";
                }
                ?>
                <tr>
                    <td><?php echo ++$stt; ?></td>

                    <td><?php echo $tengv; ?></td>
                    <td><?php echo $lop; ?></td>
                    <td>Đại học</td>
                    <td>{{date_format(new DateTime($noidungbienban->thoigianhop), 'd/m/Y')}}</td>
                    <td>{{date_format(new DateTime($noidungbienban->created_at), 'd/m/Y')}}</td>
                    <td><?php
                        // Use pre-loaded student counts from handler
                        $countsv = isset($studentCounts[$noidungbienban->lopsh]) ? $studentCounts[$noidungbienban->lopsh] : 0;
                        echo $countsv;

                        ?></td>
                    <td><?php
                        // Use pre-loaded attendance counts from handler
                        $count = isset($attendanceCounts[$noidungbienban->id]) ? $attendanceCounts[$noidungbienban->id] : 0;
                        echo $count;
                        $total += $count;
                        ?></b></td>
                    <td></td>
                </tr>


                @endif
                @endforeach
                @else
                @endif
                @endforeach
            </table>

            <b>2. Về nội dung thực hiện</b><br />

            Các Khoa/Tổ nêu rõ các nội dung GVCN phổ biến tại buổi sinh hoạt lớp
            <br />
            <b>3. Ý kiến/kiến nghị của sinh viên</b>
            Trong tháng ………../2021 ghi nhận …….. lượt ý kiến của SV từ ……… lớ
            <hr />
            <h4><i class="fa fa-list mr-2"></i>Danh sách kiến nghị trong tháng {{$selected['thang']}} <a href="/ctsv/hop-lop/tong-hop-phan-hoi"><button class="btn btn-success">Trả lời kiến nghị</button></a></h4>

            @foreach($arrayMonth as $key => $value)
            @if(isset($value->bienban))
            @foreach($value->bienban as $lop => $noidungbienban)
            @if($noidungbienban != null)
            <li>
                <b>Lớp {{$lop}}:</b>
                <br />
                <?php
                echo $noidungbienban->phanhoi;

                ?>
            </li>
            @endif
            @endforeach
            @else
            @endif
            @endforeach


        </div>
    </div>

    <script src="{{asset('vendors/Chart.js/dist/Chart.min.js')}}"></script>
    <script>
        const label = ['Đã nộp', 'Chưa nộp'];
        const soluong = @json(array_values((array) $thongke));


        new Chart(document.getElementById("thongke"), {
            type: 'pie',
            data: {
                labels: label,
                datasets: [{
                    label: "Trạng thái nộp",
                    backgroundColor: ["#e8c3b9", "#c45850"],
                    data: soluong
                }]
            },
            options: {
                title: {
                    display: true,
                    text: "Biểu đồ phân hoá xếp loại rèn luyện",
                }
            }
        });




        $(document).ready(() => {
            var ctx = document.getElementById('thongke').getContext('2d');
            window.myPie = new Chart(ctx, config);
        })
    </script>
    <style>
        .list_thang {
            text-align: left
        }

        .text-white {
            color: #FFF
        }

        .mb-3 {
            margin-bottom: 10px
        }

        .pl-3 {
            padding-left: 10px
        }

        .p-3 {
            padding: 8px
        }
    </style>
    @endsection