@section('pageTitle', "Chương trình đào tạo")
@include('home.common.header') 

  <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<style>

		
</style>

<div class="container">
    <div class="row">
      
		
<!-- page content -->
  <!-- top tiles -->

 <link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<div class="quan-ly-chuong-trinh-dao-tao">
    <div class="container">
        <div class="row">
            <div class="col-md-12 nopadding">
                <div class="top">
                    <div class="title">
                        <span class="quanlykhungchuongtrinh">Quản lý chương trình đào tạo cho các ngành/chuyên ngành</span>
                        <span id="doi-khung-chuong-trinh">{{$khungchuongtrinh->tenkhungchuongtrinh}}</span>

                        <div id="modal-doi-khung-chuong-trinh" class="modal">
                            <div class="modal-content">
                                <span class="close-modal">&times;</span>
                                <div class="table-modal-doi-khung-chuong-trinh">
                                    <h4>Đổi khung chương trình</h4>
                                    <hr>
                                    <p><i>Chọn khung chương trình cần đổi</i> <br> </p>
                                    <span><i style="color:#3d9af9;" class="fa fa-check-circle"></i> : Khung chương trình đang chọn</span>
                                    <div class="table-scroll">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <td style="width:3%;">#</td>
                                                    <td style="width:55%;">Khung chương trình</td>
                                                    <td style="width:5%;">Cấu hình</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $stt=1; ?>
                                                @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                                                    @if ($value_all_khungchuongtrinh->hasChild == 0)
                                                    <tr>
                                                        <td>{{$stt++}}</td>
                                                        <td style="width:55%;text-align:left;">
                                                            <a href="<?php echo url('/chuong-trinh-dao-tao/'.$value_all_khungchuongtrinh->id); ?>">{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</a>
                                                        </td>
                                                        <td>
                                                            @if ($value_all_khungchuongtrinh->id == $idKhung)
                                                                <i style="color:#3d9af9;" class="fa fa-check-circle"></i>
                                                            @endif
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

                    </div>
                   
                </div>

                <div class="thong-tin-khung-chuong-trinh">
                    <table>
                        <tr>
                            <td class="column-1">Mã chương trình:</td>
                            <td><strong></strong></td>
                            <td>
                                <input type="checkbox" onclick="return false;" checked name="" id="">
                                Đào tạo theo hình thức tín chỉ
                            </td>
                        </tr>
                        <tr>
                            <td class="column-1">Tên chương trình:</td>
                            <td><strong>{{$khungchuongtrinh->tenkhungchuongtrinh}}</strong></td>
                        </tr>
                        <tr>
                            <td class="column-1">Sử dụng cho ngành:</td>
                            <td colspan=""><strong>{{$khungchuongtrinh->tennganh}}</strong></td>
                            <td style="">Loại hình đào tạo: <strong>Chính quy</strong></td>
                        </tr>
                        <tr>
                            <td class="column-1">Tổng số TC phải tích lũy:</td>
                            <td><strong>{{$khungchuongtrinh->soTCTCbatbuoc}}</strong></td>
							<?php
							$tinchi = DB::select("SELECT sotc_tuchon, sotc_batbuoc FROM table_khungchuongtrinh_khoiluongkienthuc_chitiet WHERE id_khung = ?", [(int)$khungchuongtrinh->id_khung]);
							$tcbb = 0;
							$tctc = 0;
							foreach ($tinchi as $tc){
								if ($tc->sotc_batbuoc != "") $tcbb+=$tc->sotc_batbuoc;
								if ($tc->sotc_tuchon != "") $tctc+=$tc->sotc_tuchon;
							}
							
							?>
                            <td>Số TC bắt buộc: <strong><?php echo $tcbb;?></strong></td>
                            <td>Số TC tự chọn: <strong><?php echo $tctc;?></strong></td>
                        </tr>
                         <tr>
                            <td class="column-1" style="vertical-align: :top">Mục tiêu:</td>
                            <td colspan="3"><strong>{{$khungchuongtrinh->muctieu}}</strong>

                                <?php
                                    $muctieu = DB::select("SELECT * FROM table_khungchuongtrinh_muctieu WHERE id_khung = ?", [(int)$khungchuongtrinh->id_khung]);
                                    if ($muctieu != null){
                                        ?>
                                        <table border="1">
                                        <?php
                                        $iii = 0;
										if (count($muctieu) >2)
                                    foreach ($muctieu as $m){
                                ?>
                                        <tr>
                                            
                                            <td width="80">PO <?php echo $m->ten_po;?></td>
                                            <td><?php echo $m->noidung_po;?></td>
                                        </tr>
                                
                                    <?php } ?>
                                    </table>
                                <?php }?>
                            </td>
                        </tr>
                         <tr>
                            <td class="column-1" style="vertical-align: :top">Chuẩn đầu ra:</td>
                            <td colspan="3">

                                <?php
									if($khungchuongtrinh->isKhungnangcao != 0){
										$muctieu = DB::select("SELECT * FROM table_chuandaura_chung WHERE id_khungchuongtrinh = ?", [(int)$khungchuongtrinh->isKhungnangcao]);
										if ($muctieu != null){
                                        ?>
                                        <table border="1">
                                        <?php
                                        $iii = 0;
										if (count($muctieu) >2)
                                    foreach ($muctieu as $m){
                                      ?>
                                        <tr>
                                            
                                            <td width="80">PLO <?php echo $m->ten_plo;?></td>
                                            <td><?php echo $m->noidung_cdr_chung;?></td>
                                        </tr>
                                
                                    <?php }
                                    ?>
                                    </table>
                                    <?php 
                                    }
									}
									
									
                                    $muctieu = DB::select("SELECT * FROM table_chuandaura_chung WHERE id_khungchuongtrinh = ?", [(int)$khungchuongtrinh->id_khung]);
									
                                    if ($muctieu != null){
                                        ?>
                                        <table border="1">
                                        <?php
                                        $iii = 0;
										if (count($muctieu) >0)
                                    foreach ($muctieu as $m){
                                      ?>
                                        <tr>
                                            
                                            <td width="80">PLO <?php echo $m->ten_plo;?></td>
                                            <td><?php echo $m->noidung_cdr_chung;?></td>
                                        </tr>
                                
                                    <?php }
                                    ?>
                                    </table>
                                    <?php 
                                    }
                                   ?>
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="checkbox" onclick="return false;" checked name="" id="">
                                <small>Chương trình hiện đang sử dụng</small>
                            </td>
                        </tr>
                        
                    </table>
                </div>

                <div class="list-hocphan-khungchuongtrinh">
                    
                    <div class="top-khung-chuong-trinh">
                        <table>
                            <tr>
                                <td id="text-hoc-ky-du-kien">Học kì dự kiến:</td>
                                <td>
                                    <input type="checkbox" name="" id="hien-thi-theo-nhom-hoc-phan">
                                    Hiển thị nội dung chương trình đào tạo theo nhóm học phần
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <select name="" id="select-hoc-ky-du-kien">
                                        <option value="0">Tất cả</option>
                                        @foreach($list_hocky as $value_list_hocky)
                                        <option value="{{$value_list_hocky->hocky}}" <?php if($value_list_hocky->hocky == 1) {echo "selected";} ?> >Học kỳ {{$value_list_hocky->hocky}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                
                            </tr>
                        </table>
                    </div>
                    
                    <div class="table-khung-chuong-trinh">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <!--<td style="width:60px">Thứ tự</td>-->
                                    <td style="text-align: left;">Mã học phần</td>
                                    <td style="text-align: left;width:60%;">Tên học phần</td>
                                    <td>Số TC</td>
                                    <td>Học kỳ</td>
                                    <td>Bắt buộc</td>
                                    <td>Tích lũy</td>
                                </tr>
                            </thead>
                            <tbody id="body-table-hocphan-khungchuongtrinh">
                                
                            </tbody>
                            <input type="hidden" name="" id="id-hocphan-clicked">
                        </table>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

<script>
	$(document).ready(function() {

       

        $('#select-hoc-ky-du-kien').on('change', function () {
			var hocky = $(this).val();
			if (hocky) { 
				load_hocphan_khungchuongtrinh(hocky);
			}
            return false;
        });

        function load_hocphan_khungchuongtrinh(hocky) {

            let id_khung = {{$idKhung}}

            $.ajax({
                url: "/admincp/quan-ly/load-hoc-phan-khung-chuong-trinh",
                method: 'GET',
                data:{hocky:hocky,id_khung:id_khung},
                success: function(data) {
                    if (data != null) {
                        $('#body-table-hocphan-khungchuongtrinh').html(data);
                    }   
                }
            });
        }
		
		
        load_hocphan_khungchuongtrinh(0);

        $('#quan-ly-nhom-hoc-phan').click(function() {
            window.location.href = $(this).data("href");
        });

        check_view();

        $("#hien-thi-theo-nhom-hoc-phan").click(function() {
            check_view();
        });

        function check_view() {
            if($("#hien-thi-theo-nhom-hoc-phan").prop('checked') == true){

                document.getElementById("select-hoc-ky-du-kien").style.display = 'None';
                document.getElementById("text-hoc-ky-du-kien").style.display = 'None';

                let id_khung = {{$idKhung}};

                $.ajax({
                    url: "/admincp/quan-ly/load-hoc-phan-khung-chuong-trinh-theo-nhom-hoc-phan",
                    method: 'GET',
                    data:{id_khung:id_khung},
                    success: function(data) {
                        if (data != null) {
                            $('#body-table-hocphan-khungchuongtrinh').html(data);
                        }   
                    }
                });

            } else {
                document.getElementById("select-hoc-ky-du-kien").style.display = 'Block';
                document.getElementById("text-hoc-ky-du-kien").style.display = 'Block';
                load_hocphan_khungchuongtrinh(0);
            }
        }

        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });

        $('.close-modal').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
        });

        window.onclick = function(event) {
            let modal1 = document.getElementById("modal-doi-khung-chuong-trinh");
            if (event.target == modal1) {
                document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
            }
        }
    });
</script>


	</div>
	</div>
	
@include('home.common.footer') 