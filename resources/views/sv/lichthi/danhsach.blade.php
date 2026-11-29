@extends('sv.sv_master')
@section('content')

  <?php
  $nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
  
  //TRUY VAN THOI GIAN KHOA HE THONG
  $trangthai_khoa = DB::select("SELECT thoigiankhoa,`except` FROM table_hocphi_thoigiankhoa WHERE namhoc = ".$nh_hienhanh2->id." AND hocky = ".$nh_hienhanh2->hocky);
  $thoigiankhoa = count($trangthai_khoa) > 0 ? strtotime($trangthai_khoa[0]->thoigiankhoa) : 0;
  $except = count($trangthai_khoa) > 0 ? $trangthai_khoa[0]->except : '';
  ?>

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-calendar"></i> Lịch thi kết thúc học phần</h2>
            <div class="clearfix"></div>
        </div>

        <div class="x_content">
            <!-- Filter Form -->
            <div class="well" style="overflow: auto">
                <form method="GET" action="" class="form-horizontal">
                    <div class="col-md-5 col-sm-5 col-xs-12 form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Năm học</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <select name="namhoc" class="form-control">
                                @foreach($namhocList as $nh)
                                    <option value="{{ $nh->id }}" {{ $namhoc->id == $nh->id ? 'selected' : '' }}>
                                        Năm học {{ $nh->nambatdau }} - {{ $nh->namketthuc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-5 col-xs-12 form-group">
                        <label class="control-label col-md-4 col-sm-4 col-xs-12">Học kỳ</label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <select name="hocky" class="form-control">
                                <option value="1" {{ $namhoc->hocky == 1 ? 'selected' : '' }}>Học kỳ 1</option>
                                <option value="2" {{ $namhoc->hocky == 2 ? 'selected' : '' }}>Học kỳ 2</option>
                                <option value="3" {{ $namhoc->hocky == 3 ? 'selected' : '' }}>Học kỳ hè</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Xem lịch</button>
                    </div>
                </form>
            </div>

            <style>
                .table-exam thead {
                    background: #2A3F54;
                    color: #fff;
                }
                .table-exam thead th {
                    text-align: center;
                    vertical-align: middle;
                    border-bottom: none;
                }
                .text-center-valign {
                    vertical-align: middle !important;
                    text-align: center;
                }
                .valign-middle {
                    vertical-align: middle !important;
                }
                .status-finished {
                    color: #d9534f;
                    font-weight: bold;
                    font-size: 0.85em;
                }
                .status-ongoing {
                    color: #5cb85c;
                    font-weight: bold;
                    font-size: 0.85em;
                }
                .row-finished {
                    background-color: #f9f9f9 !important;
                    opacity: 0.7;
                }
            </style>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-exam">
                    <thead>
                        <tr>
                            <th style="width: 50px;">STT</th>
                            <th>Tên lớp học phần</th>
                            <th>Giảng viên</th>
                            <th style="width: 60px;">Số TC</th>
                            <th>Hình thức thi</th>
                            <th><i class="fa fa-calendar-check-o"></i> Ngày thi</th>
                            <th><i class="fa fa-clock-o"></i> Giờ thi</th>
                            <th><i class="fa fa-map-marker"></i> Phòng thi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($lophocphan) > 0)
                            @foreach($lophocphan as $index => $item)
                                <?php 
                                    // Logic lock student
                                    if (Helper::lockStudent($thoigiankhoa, $except, $item->trangthai, $item->masv)){
                                        if ($item->hocky != 3 && !in_array($item->masv, $miengiam) && !in_array($item->masv, $giahan)){
                                            continue;
                                        }
                                    }

                                    $statusClass = '';
                                    if (isset($item->ngay_thi)) {
                                        $thoigian = time() - strtotime($item->ngay_thi);
                                        if ($thoigian > 24 * 3600) $statusClass = 'row-finished';
                                    }
                                ?>
                                <tr class="{{ $statusClass }}">
                                    <td class="text-center-valign">{{ $index + 1 }}</td>
                                    <td class="valign-middle">
                                        <strong>{!! $item->tenlop !!}</strong>
                                    </td>
                                    <td class="valign-middle">
                                        {{ $item->chucdanh }}. {{ $item->hodem }} {{ $item->ten }}
                                    </td>
                                    <td class="text-center-valign">{{ $item->soTC }}</td>
                                    <td class="valign-middle">
                                        {{ $item->hinh_thuc ?? 'Chưa cập nhật' }}
                                    </td>
                                    <td class="text-center-valign">
                                        @if(isset($item->ngay_thi))
                                            {{ \Carbon\Carbon::parse($item->ngay_thi)->format('d/m/Y') }}
                                            <br/>
                                            <?php 
                                                $thoigian = time() - strtotime($item->ngay_thi);
                                                if ($thoigian > 24 * 3600) {
                                                    echo '<span class="status-finished"><i class="fa fa-check-circle"></i> Đã kết thúc</span>';
                                                } else if ($thoigian > 0) {
                                                    echo '<span class="status-ongoing"><i class="fa fa-spinner fa-spin"></i> Đang diễn ra</span>';
                                                }
                                            ?>
                                        @else
                                            <span class="text-muted"><i class="fa fa-warning"></i> Chờ TB</span>
                                        @endif
                                    </td>
                                    <td class="text-center-valign">
                                        @if(isset($item->gio_thi))
                                            <span class="label label-info" style="font-size: 0.9em;">{{ $item->gio_thi }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center-valign">
                                        @if(isset($item->phong_thi))
                                            <span class="label label-success" style="font-size: 0.9em;">{{ $item->phong_thi }}</span>
                                            @if(isset($item->hoidong_id))
                                                <br/>
                                                <a href="/danh-sach-hoi-dong/{{ $item->hoidong_id }}" target="_blank" class="btn btn-xs btn-link">
                                                    <i class="fa fa-users"></i> Xem HĐ
                                                </a>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center"> Không tìm thấy lịch thi cho học kỳ này.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info" role="alert" style="margin-top: 20px;">
                <p><i class="fa fa-info-circle"></i> <strong>Lưu ý:</strong></p>
                <ul>
                    <li>Sinh viên thường xuyên theo dõi TKB trên website của Phòng KT&ĐBCLGD <a target="_blank" href="https://ktdbcl.vku.udn.vn/" style="color: #fff; text-decoration: underline;">https://ktdbcl.vku.udn.vn/</a> để nắm thông tin chính xác nhất.</li>
                    <li>Chi tiết danh sách phòng thi từng môn sẽ được cập nhật trước 3-7 ngày tổ chức thi.</li>
                    <li>Nếu có sai sót thông tin, vui lòng liên hệ trực tiếp Phòng Đào tạo hoặc Phòng KT&ĐBCLGD.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@stop
