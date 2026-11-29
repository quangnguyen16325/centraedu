{{--
    Shared partial for "Nội dung giảng dạy" page.
    
    Required variables:
    - $danhsachchitiet: danh sách chi tiết nội dung đã dạy
    - $lichtrinh: lịch trình giảng dạy của học phần
    - $nhHienhanh: năm học hiện hành
    - $lophp: lớp học phần (array)
    - $id: id lớp học phần
    - $hp: học phần (array)
    - $tuanhientai: tuần hiện tại
    
    Optional variables (feature flags):
    - $show_trongso: hiện trọng số (default: false, dùng cho home/SV)
    - $show_progress_bars: hiện progress bars chi tiết (default: true)
    - $show_gv_actions: hiện nút "Nhập lịch trình trong quá khứ" (default: false, chỉ GV)
    - $show_svvang_detail: hiện chi tiết SV vắng trong modal (default: true)
    - $use_cached_nguoiday: dùng cached JSON cho nguoiday (default: true)
--}}

<?php
    $show_trongso = $show_trongso ?? false;
    $show_progress_bars = $show_progress_bars ?? true;
    $show_gv_actions = $show_gv_actions ?? false;
    $show_svvang_detail = $show_svvang_detail ?? true;
    $use_cached_nguoiday = $use_cached_nguoiday ?? true;
?>

<!-- TRONG SO (only for home/SV view) -->
@if($show_trongso)
<div class="alert alert-success">
<?php
    $trongso = $preloadedData['trongso'];
?>
    Trọng số <b><?php echo $lophp[0]->tenlop;?></b>:
<?php
    foreach ($trongso as $t){
        if ($t->trongso == 0) continue;
        echo "<b>".$t->tentrongso ."</b> ".$t->trongso;
        echo "&nbsp;&nbsp;";
    }
?>
</div>
@endif

<!-- HEADER -->
<div class="alert alert-success">
    Nội dung đã giảng dạy lớp học phần <b><?php echo $lophp[0]->tenlop;?></b>

@if($show_progress_bars)
<?php
    $tuan22 = $lophp[0]->tuan;
    $lophp[0]->tuan = str_replace(", ", ",", $lophp[0]->tuan);
    $lophp[0]->tuan = Helper::convert_tuan($lophp[0]->tuan);

    $test = explode(",", $lophp[0]->tuan);
    $sobuoithucte = 0;
    foreach($test as $t){
        $sobuoithucte++;
        if ($tuanhientai == $t){
            break;
        }
    }

    $baonghi = $preloadedData['baonghi_main'];
    $nghi = count($baonghi) ? "<br/><i>Báo nghỉ: ".count($baonghi)." buổi</i>" : "";

    $sobuoi = $lophp[0]->tuan;
    $tuan1 = explode("->", $sobuoi);
    $tuan2 = explode(",", $sobuoi);
    if (count($tuan1) > 1){
        $sobuoi = (int)$tuan1[1]-(int)$tuan1[0]+1;
    } else if (count($tuan2) > 1){
        $sobuoi = count($tuan2);
    } else {
        $sobuoi = 1;
    }

    $nguoidaynhapnoidung = $preloadedData['nguoidaynhapnoidung_main'];
    $nguoidaydiemdanh = $preloadedData['nguoidaydiemdanh_main'];
    $sobuoidiemdanh = count($nguoidaynhapnoidung);
    $progress2 = ($sobuoidiemdanh / $sobuoi) * 100;
?>
</div>

<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <center><b>TIẾN ĐỘ GIẢNG DẠY:</b> Đã dạy <b><?php echo $sobuoidiemdanh;?></b> buổi / <b><?php echo $sobuoithucte;?></b> buổi thực tế / <b><?php echo $sobuoi;?></b> tổng buổi</center>
        <br/>
        <div class="progress md-progress" style="margin:5px 0px">
            <div class="progress-bar" role="progressbar" style="background: red; width: <?php echo ($sobuoidiemdanh/$sobuoi) * 100;?>%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <div class="progress md-progress" style="margin:5px 0px">
            <div class="progress-bar" role="progressbar" style="background: #1abb9c; width: <?php echo ($sobuoithucte/$sobuoi) * 100;?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <div class="progress md-progress" style="margin:5px 0px; background: rgba(52,73,94,.94) !important;">
            <div style="" class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <?php echo $nghi;?>
    </div>
    <div class="col-md-2">
        @if($show_gv_actions)
        <a href="/gv/diemdanh/<?php echo $id;?>"><button class="btn btn-primary">Nhập lịch trình<br/>trong quá khứ</button></a>
        @endif
    </div>
</div>
@else
</div>
@endif

<div class="clearfix"></div>

<!-- TABLE: NỘI DUNG ĐÃ GIẢNG DẠY -->
<div class="x_content">
    <p class="text-muted font-13 m-b-30"></p>
    <table class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>STT</th>
            <th>Nội dung</th>
            <th>Ngày dạy</th>
            <th width="40%">Tình hình vắng nghỉ</th>
        </tr>
        </thead>
        <tbody class="lophocphan">
        <?php $stt=1; $temp=0; ?>
        @foreach($danhsachchitiet as $item)
            <tr class="even pointer">
                <td class=" " align="center">Buổi {!! $stt++ !!}</td>
                <td class=" ">{!! $item->noidung !!}</td>
                <td class=" ">{!! $item->ngaytao !!}</td>
                <td class=" ">SV vắng:
                    <?php
                    $date = date_create($item->ngaytao);
                    $ngaytao = date_format($date, 'Y-m-d');
                    $svvang = $preloadedData['svvangMapMain'][$ngaytao] ?? [];
                    if (count($svvang) == 0) echo 0;
                    else {
                        echo count($svvang);
                        foreach($svvang as $v){
                            echo "<br/> - ".$v->hodem. " ".$v->ten . " - Mã SV: ".$v->masv;
                        }
                    }
                    ?>
                </td>
            </tr>
        @endforeach
        <?php if (count($danhsachchitiet) == 0){ ?>
            <tr class="even pointer">
                <td colspan="4">Giảng viên chưa thực hiện nội dung giảng dạy nào</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div class="clearfix"></div>

<!-- ROW: LỊCH TRÌNH + TIẾN ĐỘ GV KHÁC -->
<div class="row">
    <!-- COL LEFT: LỊCH TRÌNH GIẢNG DẠY -->
    <div class="col-md-5">
        <div class="x_title">
            <h2 style="white-space: inherit !important">
                Lịch trình giảng dạy của học phần <b><?php echo $hp[0]->tenhocphan;?></b>
            </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <p class="text-muted font-13 m-b-30"></p>
            <table class="table table-striped jambo_table bulk_action">
                <thead>
                <tr>
                    <th>Buổi</th>
                    <th>Nội dung</th>
                </tr>
                </thead>
                <tbody class="lophocphan">
                <?php $stt=1; ?>
                @foreach($lichtrinh as $item)
                    <tr class="even pointer">
                        <td class=" " align="center">{!! $stt++ !!}</td>
                        <td class=" ">{!! $item->noidung_chuong !!}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="color: #004085; background-color: #cce5ff; border-color: #b8daff; padding:10px">
                Lưu ý: Trường hợp Quý thầy cô thay đổi cập nhật nội dung trong lịch trình giảng dạy trong đề cương chi tiết, Quý thầy cô vui lòng gửi lại đề cương chi tiết hoặc phần cập nhật qua email <b>tdtuan@vku.udn.vn</b> để được cập nhật
            </div>
        </div>
    </div>

    <!-- COL RIGHT: TIẾN ĐỘ GV KHÁC -->
    <div class="col-md-7">
        <div class="x_title">
            <h2><b>Tiến độ giảng dạy</b> các GV khác của học phần này</h2>
            <div class="clearfix"></div>
        </div>
        <?php
            $sobuoi_lt = count($lichtrinh);
            $nguoiday = $preloadedData['nguoiday'] ?? [];
        ?>

        <div class="x_content">
            <p class="text-muted font-13 m-b-30"></p>
            <div style="overflow-y:auto; max-height:1000px">
            <table class="table table-striped jambo_table bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp HP</th>
                    <th>Giảng viên</th>
                    @if($show_progress_bars)
                    <th>TKB</th>
                    <th>Buổi dạy / Số buổi thực tế / Tổng buổi</th>
                    @else
                    <th>Tiến độ dạy</th>
                    <th>Chi tiết</th>
                    @endif
                </tr>
                </thead>
                <tbody class="lophocphan">
                <?php $stt=1; $temp=0;
                if (count($nguoiday) == 0){ ?>
                    <p style="color: red">Chưa có</p>
                <?php } else {
                    $noidung = "";
                    $ten = "";
                ?>
                @foreach($nguoiday as $item)
                    <?php
                    if ($item->lhp_id == ""){
                        echo "<tr><td colspan=6 style='background: #CCC; height:10px'></td></tr>";
                    }
                    ?>
                    <tr class="even pointer">
                        <td class=" " align="center">
                            <?php if ($item->lhp_id == ""){ ?>
                                {!! $stt++ !!}
                            <?php } ?>
                        </td>

                        <?php
                            $tenhientai = str_replace("_", "", $item->tenlop);
                            if ($ten == "" || $tenhientai != $ten){
                        ?>
                            <td style="padding:0px" class=" "><a href="#"><span <?php if (strpos($item->tenlop, 'Nhóm') !== false) echo "style='font-style:italic;'>&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-menu-right'></span>";?>>{!! $item->tenlop !!}<span></a>
                                <br/>
                                <button style="margin:0px" data-toggle="modal" data-target="#chitiet_<?php echo $item->id;?>" class="btn btn-success">Xem</button>
                            </td>
                        <?php } else { ?>
                            <td></td>
                        <?php }
                            $ten = $item->tenlop;
                        ?>

                        <td class=" ">
                            <?php
                            $nguoi = "<span style='cursor:pointer' title='".$item->phone. "'>".$item->chucdanh. " ".$item->hodem. " ".$item->ten. " <br/>";
                            echo $nguoi;
                            ?>
                        </td>

                        @if($show_progress_bars)
                        {{-- Full progress display (GV/Admin) --}}
                        <td>Tuần <?php echo $item->tuan;?><br/>Thứ <?php echo $item->thu;?> | Tiết <?php echo $item->tiet;?></td>
                        <td class=" ">
                            <?php
                            $tuan22 = $item->tuan;
                            $item->tuan = str_replace(", ", ",", $item->tuan);
                            $item->tuan = Helper::convert_tuan($item->tuan);

                            $test = explode(",", $item->tuan);
                            $sobuoithucte = 0;
                            foreach($test as $t){
                                $sobuoithucte++;
                                if ($tuanhientai == $t){ break; }
                            }

                            $baonghi = $preloadedData['baonghiMap'][$item->id_lophocphan] ?? [];
                            $string = "";
                            foreach ($baonghi as $a){
                                $time = strtotime($a->ngaybaonghi);
                                $myFormatForView = date("d/m/Y", $time);
                                $string .= 'Nghỉ ngày: '.$myFormatForView. ' (lý do: '.$a->lydo.'). ';
                            }
                            $nghi = count($baonghi) ? "<br/><i title='".$string."'>Nghỉ: ".count($baonghi)." buổi</i>".' <svg title="'.$string.'" width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-info-circle-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412l-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM8 5.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>' : "";

                            $sobuoi = $item->tuan;
                            $tuan1 = explode("->", $sobuoi);
                            $tuan2 = explode(",", $sobuoi);
                            if (count($tuan1) > 1){
                                $sobuoi = (int)$tuan1[1]-(int)$tuan1[0]+1;
                            } else if (count($tuan2) > 1){
                                $sobuoi = count($tuan2);
                            } else {
                                $sobuoi = 1;
                            }

                            $nguoidaynhapnoidung_gv = $preloadedData['nguoidaynhapnoidung_gvMap'][$item->id_lophocphan] ?? [];
                            $nguoidaydiemdanh_gv = $preloadedData['nguoidaydiemdanh_gvMap'][$item->id_lophocphan] ?? [];
                            $sobuoidiemdanh = count($nguoidaynhapnoidung_gv);
                            $progress2 = ($sobuoidiemdanh / $sobuoi) * 100;
                            ?>
                            Đã dạy <?php echo $sobuoidiemdanh;?> buổi / <?php echo $sobuoithucte;?> thực tế / <?php echo $sobuoi;?> tổng buổi
                            <br/>
                            <div class="progress md-progress" style="margin:5px 0px">
                                <div class="progress-bar" role="progressbar" style="background: red;width: <?php echo ($sobuoidiemdanh/$sobuoi) * 100;?>%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress md-progress" style="margin:5px 0px">
                                <div class="progress-bar" role="progressbar" style="background: #1abb9c; width: <?php echo ($sobuoithucte/$sobuoi) * 100;?>%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="progress md-progress" style="margin:5px 0px; background: rgba(52,73,94,.94);">
                                <div style="" class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <?php echo $nghi;?>
                        </td>
                        @else
                        {{-- Simple progress display (Home/SV) --}}
                        <td class=" ">
                            <?php
                            $nguoiday_noidung = $preloadedData['nguoiday_noidungMap'][$item->id_lophocphan] ?? [];
                            $baonghi = $preloadedData['baonghiMap'][$item->id_lophocphan] ?? [];
                            $nghi = count($baonghi) ? "<br/><i>Báo nghỉ: ".count($baonghi)." buổi</i>" : "";

                            $sobuoi = $item->tuan;
                            $tuan1 = explode("->", $sobuoi);
                            $tuan2 = explode(",", $sobuoi);
                            if (count($tuan1) > 1){
                                $sobuoi = (int)$tuan1[1]-(int)$tuan1[0]+1;
                            } else if (count($tuan2) > 1){
                                $sobuoi = count($tuan2);
                            } else {
                                $sobuoi = 1;
                            }
                            ?>
                            Đã dạy <?php echo count($nguoiday_noidung);?> / <?php echo $sobuoi;?> buổi
                            <?php echo $nghi;?>
                        </td>
                        <td class=" "><button style="margin:0px" data-toggle="modal" data-target="#chitiet_<?php echo $item->id;?>" class="btn btn-light">Xem</button>
                        @endif

                        {{-- MODAL: Chi tiết nội dung đã dạy --}}
                        <div class="modal fade" id="chitiet_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document" style="width:80%">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class='row border'>
                                            <div class='col-md-1'><b>Số buổi</b></div>
                                            <div class='col-md-5'><b>Nội dung đã dạy</b></div>
                                            <div class='col-md-2'><b>Thời gian</b></div>
                                            @if($show_svvang_detail)
                                            <div class='col-md-4'><b>Danh sách SV vắng</b></div>
                                            @endif
                                        </div>
                                        <?php
                                        // Re-query for modal content if using progress bars (GV/admin)
                                        if ($show_progress_bars && isset($nguoidaynhapnoidung_gv)) {
                                            $modal_noidung = $nguoidaynhapnoidung_gv;
                                        } else {
                                            $modal_noidung = isset($nguoiday_noidung) ? $nguoiday_noidung : ($preloadedData['nguoiday_noidungMap'][$item->id_lophocphan] ?? []);
                                        }
                                        $ii=0;
                                        foreach($modal_noidung as $n){
                                            $ii++;
                                        ?>
                                        <div class='row'>
                                            <div class='col-md-1'><?php echo $ii;?></div>
                                            <div class='col-md-5'><?php echo $n->noidung;?></div>
                                            <div class='col-md-2'><?php echo $n->ngaytao;?></div>
                                            @if($show_svvang_detail)
                                            <div class='col-md-4'>
                                                SV vắng:
                                                <?php
                                                $date = date_create($n->ngaytao);
                                                $ngaytao = date_format($date, 'Y-m-d');
                                                $key = $n->lhp_id . '_' . $ngaytao;
                                                $svvang = $preloadedData['svvangMapModal'][$key] ?? [];
                                                if (count($svvang) == 0) echo 0;
                                                else {
                                                    echo count($svvang);
                                                    foreach($svvang as $v){
                                                        echo "<br/> - ".$v->hodem. " ".$v->ten . " - Mã SV: ".$v->masv;
                                                    }
                                                }
                                                ?>
                                            </div>
                                            @endif
                                        </div>
                                        <?php } ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </td>
                    </tr>
                @endforeach
                <?php } ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<style>
.progress {height:10px}
</style>
<button onclick="window.history.back();" style="float:right" class="btn btn-primary">Quay về</button>
