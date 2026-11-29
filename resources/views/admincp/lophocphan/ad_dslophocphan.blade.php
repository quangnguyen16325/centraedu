@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<?php
$tuanbatdau2 = $nhHienhanh->batdaunamhoc ?? '';
$ngaybatdau2 = strtotime($tuanbatdau2);
$khoangcach2 = time() - $ngaybatdau2;
$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
?>
<style>
    .lhp-page { padding: 10px 0; font-family: 'Segoe UI', sans-serif; }
    .lhp-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 16px; }
    .lhp-gradient-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff; padding: 22px 28px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    }
    .lhp-gradient-header h2 { font-size: 20px; font-weight: 700; margin: 0; }
    .lhp-gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .lhp-toolbar {
        padding: 14px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    }
    .lhp-toolbar select { border-radius: 8px; border: 1px solid #e2e8f0; padding: 6px 12px; font-size: 13px; }
    .lhp-toolbar .btn { border-radius: 20px; font-size: 12px; font-weight: 600; padding: 6px 16px; }
    .lhp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .lhp-table thead tr { background: #1e3a5f; color: #fff; }
    .lhp-table thead th { padding: 10px 8px; font-size: 12px; font-weight: 600; white-space: nowrap; text-align: center; }
    .lhp-table thead th:nth-child(2) { text-align: left; }
    .lhp-table tbody td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
    .lhp-table tbody tr:hover { background: #f0f9ff; }
    .lhp-table .separator-row td { background: #e0edff; height: 4px; padding: 0; }
    .lhp-table a { color: #1e3a5f; text-decoration: none; }
    .lhp-table a:hover { text-decoration: underline; }
    /* Action buttons */
    .action-btns { display: flex; flex-wrap: wrap; gap: 4px; }
    .action-btns .abtn {
        display: inline-flex; align-items: center; gap: 3px;
        padding: 3px 10px; border-radius: 14px; font-size: 11px; font-weight: 600;
        text-decoration: none !important; white-space: nowrap; border: none; cursor: pointer; transition: all .15s;
    }
    .abtn-edit { background: #dbeafe; color: #1e40af; }
    .abtn-edit:hover { background: #bfdbfe; color: #1e40af; }
    .abtn-sv { background: #fef3c7; color: #92400e; }
    .abtn-sv:hover { background: #fde68a; color: #92400e; }
    .abtn-mail { background: #e0e7ff; color: #3730a3; }
    .abtn-mail:hover { background: #c7d2fe; color: #3730a3; }
    .abtn-ts { background: #fce7f3; color: #9d174d; }
    .abtn-ts:hover { background: #fbcfe8; color: #9d174d; }
    .abtn-lt { background: #d1fae5; color: #065f46; }
    .abtn-lt:hover { background: #a7f3d0; color: #065f46; }
    .abtn-cc { background: #ccfbf1; color: #115e59; }
    .abtn-cc:hover { background: #99f6e4; color: #115e59; }
    .abtn-ltrong { background: #f1f5f9; color: #475569; }
    .abtn-ltrong:hover { background: #e2e8f0; color: #334155; }
    .abtn-kt { background: #ede9fe; color: #5b21b6; }
    .abtn-kt:hover { background: #ddd6fe; color: #5b21b6; }
    .abtn-disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; opacity: .6; }
    .abtn i { font-size: 10px; }
</style>

<div class="lhp-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12 nopadding">
                <div class="lhp-card">
                    {{-- Header --}}
                    <div class="lhp-gradient-header">
                        <div>
                            <h2><i class="fa fa-list-alt mr-2"></i>Danh sách lớp học phần</h2>
                            <div class="subtitle">Năm học {{ $nhHienhanh->namhoc ?? '' }} — Học kỳ {{ $nhHienhanh->hocky ?? '' }} | Tuần hiện tại: {{ $tuanhientai }}</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-light" data-toggle="modal" data-target="#email" style="font-weight:600;border-radius:20px">
                            <i class="fa fa-envelope mr-1"></i> Email GV
                        </button>
                    </div>

                    {{-- Toolbar --}}
                    <div class="lhp-toolbar">
                        <select class="sapxep form-control" style="width: auto;">
                            <?php
                            $hocphan = ""; $giangvien = ""; $phong = ""; $ngaytao = "";
                            ?>
                            @if (!isset($_GET["sapxep"]))
                            @elseif ($_GET["sapxep"]=="sapxep_hocphan") @php $hocphan = "selected"; @endphp
                            @elseif ($_GET["sapxep"]=="sapxep_giangvien") @php $giangvien = "selected"; @endphp
                            @elseif ($_GET["sapxep"]=="sapxep_phong") @php $phong = "selected"; @endphp
                            @elseif ($_GET["sapxep"]=="sapxep_ngaytao") @php $ngaytao = "selected"; @endphp
                            @endif
                            <option {{$hocphan}} value="sapxep_hocphan">Học phần, Nhóm lớp</option>
                            <option {{$giangvien}} value="sapxep_giangvien">Giảng viên, Học phần, Khóa, Nhóm</option>
                            <option {{$phong}} value="sapxep_phong">Phòng, Khu giảng đường</option>
                            <option {{$ngaytao}} value="sapxep_phong">Ngày tạo</option>
                        </select>

                        <select class="thu form-control" style="width: auto;">
                            <?php
                            $thu2=""; $thu3=""; $thu4=""; $thu5=""; $thu6=""; $thu7="";
                            ?>
                            @if (!isset($_GET["thu"]))
                            @elseif ($_GET["thu"]=="Hai") @php $thu2 = "selected"; @endphp
                            @elseif ($_GET["thu"]=="Ba") @php $thu3 = "selected"; @endphp
                            @elseif ($_GET["thu"]=="Tư") @php $thu4 = "selected"; @endphp
                            @elseif ($_GET["thu"]=="Năm") @php $thu5 = "selected"; @endphp
                            @elseif ($_GET["thu"]=="Sáu") @php $thu6 = "selected"; @endphp
                            @elseif ($_GET["thu"]=="Bảy") @php $thu7 = "selected"; @endphp
                            @endif
                            <option {{$thu2}} value="">(Tất cả Thứ)</option>
                            <option {{$thu2}} value="Hai">Thứ Hai</option>
                            <option {{$thu3}} value="Ba">Thứ Ba</option>
                            <option {{$thu4}} value="Tư">Thứ Tư</option>
                            <option {{$thu5}} value="Năm">Thứ Năm</option>
                            <option {{$thu6}} value="Sáu">Thứ Sáu</option>
                            <option {{$thu7}} value="Bảy">Thứ Bảy</option>
                        </select>

                        <button class="tim btn btn-success"><i class="fa fa-search mr-1"></i>Tìm</button>
                    </div>

                    {{-- Email Modal --}}
                    <div class="modal fade" id="email" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content" style="border-radius:12px;overflow:hidden">
                                <div class="modal-header" style="background:#1e3a5f;color:#fff">
                                    <h5 class="modal-title">Email giảng viên tham gia giảng dạy</h5>
                                    <button type="button" class="close" data-dismiss="modal" style="color:#fff"><span>&times;</span></button>
                                </div>
                                <?php
                                $email_tv = "";
                                foreach ($dsLophp as $d) {
                                    try {
                                        if ($d->email != null)
                                            if (strstr($email_tv, $d->email)) {} else { $email_tv .= $d->email . ", "; }
                                    } catch (Exception $e) { var_dump($d); }
                                }
                                ?>
                                <form action="{{route('gv.sendmail')}}" method="post">
                                    <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Email giảng viên:</label>
                                            <textarea class="form-control" rows="8"><?php echo $email_tv; ?></textarea>
                                            <input type="hidden" name="email_tv" value="<?php echo $email_tv; ?>" />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <?php $title = "Thông báo"; ?>
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv; ?>&su=<?php echo $title; ?>" target="_blank">
                                            <button type="button" class="btn btn-success" style="border-radius:20px;font-weight:600"><i class="fa fa-paper-plane mr-1"></i>Gửi</button>
                                        </a>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:20px">Đóng</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div style="overflow:auto; max-height: calc(100vh - 260px); padding: 0;">
                        <table class="lhp-table">
                            <thead>
                                <tr>
                                    <th style="width:3%">#</th>
                                    <th style="width:20%;text-align:left">Lớp học phần</th>
                                    <th style="width:12%">Giảng viên</th>
                                    <th style="width:10%">TKB</th>
                                    <th style="width:6%">Tuần</th>
                                    <th style="text-align:left">Tùy chọn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $stt = 1; $temp = 0; $ten = ""; $id_hocphanhientai2 = ""; ?>
                                @foreach($dsLophp as $item)
                                <?php
                                if ($item->hocphan_id != $id_hocphanhientai2) {
                                    if ($id_hocphanhientai2 != "") {
                                ?>
                                    <tr class="separator-row"><td colspan="6"></td></tr>
                                <?php
                                    }
                                    $id_hocphanhientai2 = $item->hocphan_id;
                                }

                                $c = null;
                                $doan = false;
                                $thuchanh = false;
                                if ($item->lhp_id == "") {
                                    $stt_display = $stt++;
                                } else {
                                    $stt_display = '';
                                    $thuchanh = true;
                                }
                                if (isset($doan_ids) && in_array($item->hocphan_id, $doan_ids)) { $thuchanh = true; $doan = true; }
                                if (isset($gdtc_ids) && in_array($item->hocphan_id, $gdtc_ids)) { $thuchanh = true; }

                                $tenhientai = str_replace("_", "", $item->tenlop);
                                $showName = ($ten == "" || $tenhientai != $ten);
                                $ten = $item->tenlop;
                                ?>
                                <tr>
                                    <td class="text-center" <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <?php if ($item->lhp_id == "") { ?><strong><?php echo $stt_display; ?></strong><?php } ?>
                                    </td>
                                    <td <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <?php if ($showName) { ?>
                                            <a href="#" <?php if ($item->lhp_id == "") echo "style='font-weight:700;color:#1e3a5f'"; ?>>{!! $item->tenlop !!}</a>
                                        <?php } ?>
                                    </td>
                                    <td <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <a href="<?php echo route('canbo.viewcanbo', $item->gv_id); ?>">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</a>
                                        <?php if ($item->ten2 != "") { ?>
                                            <br><a href="<?php echo route('canbo.viewcanbo', $item->gv_id2); ?>">{!! $item->chucdanh2 !!}.{!! $item->hodem2 !!} {!! $item->ten2 !!}</a>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center" <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <?php echo $item->thu ? $item->thu . " | " : ""; ?>
                                        <?php echo $item->tiet ? $item->tiet . " | " : ""; ?>
                                        <?php echo $item->phong ?? ""; ?>
                                    </td>
                                    <td class="text-center" <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <?php echo $item->tuan ?? ""; ?>
                                    </td>
                                    <td <?php if ($item->lhp_id == "") echo "style='border-top:1px solid #cbd5e1'"; ?>>
                                        <div class="action-btns">
                                            <?php if (session()->get('emailphutrach') == "") { ?>
                                                <a href="<?php echo route('ad.getSuaLopHP', $item->id); ?>" class="abtn abtn-edit"><i class="fa fa-edit"></i>Sửa</a>
                                                <a href="<?php echo route('ad.themSinhvienLHP', $item->id); ?>" class="abtn abtn-sv"><i class="fa fa-users"></i>SV</a>
                                            <?php } ?>
                                            <a href="<?php echo route('ad.getDSEmailPublic', $item->id); ?>" class="abtn abtn-mail"><i class="fa fa-envelope"></i>Mail</a>

                                            <?php if (!$thuchanh) { ?>
                                                <a href='<?php echo route('gv.getTrongso', $item->id); ?>' class="abtn abtn-ts"><i class="fa fa-balance-scale"></i>Trọng số</a>
                                                <a href='<?php echo route('gv.getNoiDungGiangDay', $item->id); ?>' class="abtn abtn-lt"><i class="fa fa-calendar-check-o"></i>Lịch trình</a>
                                            <?php } ?>

                                            <?php if (session()->get('emailphutrach') == "") { ?>
                                                <a href='/admincp/tim-ngay-trong?id=<?php echo $item->id; ?>' class="abtn abtn-ltrong"><i class="fa fa-calendar-o"></i>Lịch trống</a>
                                                <a target="_blank" href='/gv/tonghop-diemdanh/<?php echo $item->id; ?>' class="abtn abtn-cc"><i class="fa fa-check-square-o"></i>CC</a>

                                                <?php if (!$thuchanh) { ?>
                                                    <a href='/admincp/danh-sach-lopHP-check?id=<?php echo $item->id; ?>' class="abtn abtn-kt"><i class="fa fa-tasks"></i>KT bài tập</a>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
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
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.tim').click(function() {
            var thu = $(".thu").val();
            var sapxep = $(".sapxep").val();
            window.location.href = window.location.pathname + "?thu=" + thu + "&sapxep=" + sapxep;
        });
    });
</script>
@stop