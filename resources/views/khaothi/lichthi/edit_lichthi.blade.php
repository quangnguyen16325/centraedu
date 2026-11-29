@extends('gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa lịch đợt thi kết thúc học phần <b>Học kỳ {!! $nhHienhanh["hocky"] !!}</b></h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('gv.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <input type="hidden" name="id" value="<?php echo $lichthi->id; ?>">
                <div class="form-group">






                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tên học phần <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select required class="form-control" id="id_hocphan" name="id_hocphan">
                            <option>(Học phần)</option>


                            <?php
                            foreach ($hocphans as $hp) {
                                $select = "";
                                if ($hp->id == $lichthi->id_hocphan) $select = " selected ";

                            ?>
                                <option <?php echo $select; ?> value="<?php echo $hp->id; ?>"><?php echo $hp->tenhocphan; ?></option>
                            <?php
                            }
                            ?>
                        </select>


                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Ngày thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" class="form-control ngaythi" name="ngaythi" value="<?php echo date("Y-m-d", strtotime($lichthi->ngaythi)); ?>" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Tuần thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="tuanthi" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $lichthi->tuanthi; ?>" />

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Hình thức thi <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select name="id_hinhthuc" class="id_hinhthuc form-control">
                            <option>(Hình thức)</option>
                            <?php
                            foreach ($hinhthucs as $hp) {
                                $select = "";
                                if ($hp->id == $lichthi->id_hinhthuc) $select = " selected ";
                            ?>
                                <option <?php echo $select; ?> value="<?php echo $hp->id; ?>"><?php echo $hp->tenhinhthuc; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">

                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Số lượng ghế trong phòng
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="max_phong" class="form-control col-md-7 col-xs-12" value="<?php echo $lichthi->max_phong; ?>" />
                    </div>
                </div>
                <div class="form-group">

                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Yêu cầu môn thi
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="yeucau" class="form-control col-md-7 col-xs-12" value="<?php echo $lichthi->yeucau; ?>" />
                    </div>
                </div>
                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Sửa</button>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>
<!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
    function get_phong() {
        ngay = $(".ngay_thi").val();
        tiet = $(".xuat_thi").val();
        tiet = tiet.replace(">", "");



        $.getJSON("/phong-ranh/" + ngay + "/" + tiet, function(data) {
            $(".phongphong").show();
            $(".phongphong").html("");
            $.each(data, function(key, val) {

                temp = val.split("_");
                if (temp.length == 2) {
                    $(".phongphong").append(new Option(temp[1], temp[0]));
                } else {
                    $(".phongphong").append($('<option>').val(temp[0]).text(temp[1] + " (đã sử dụng)").attr("disabled", true));

                }
            });

        });


        //2019-11-30 2
    }

    $(document).ready(function() {
        $('select').first().focus();
    });
</script>
@stop