@extends('admincp.ad_master')
@section('content') 
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
<div class="danh-sach-khung-chuong-trinh">
    <div class="container-fluid">

        <div class="row">
			<div class="col-md-12 nopadding title">
				<p>Khung chương trình đề cương</p>
			</div>
		</div>

        @if(session()->has('response_succ'))
        <div class="row" style="margin-top: 15px; padding: 0 15px;">
            <div class="col-md-12">
                <div class="alert alert-success alert-dismissible" role="alert" style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 5px; border: 1px solid #c3e6cb; position: relative;">
                    <i class="fa fa-check-circle"></i> {{ session()->get('response_succ') }}
                    <span class="close" onclick="this.parentElement.style.display='none';" aria-label="Close" style="position: absolute; right: 15px; top: 12px; font-size: 20px; cursor: pointer;">
                        <span aria-hidden="true">&times;</span>
                    </span>
                </div>
            </div>
        </div>
        <?php session()->forget('response_succ'); ?>
        @endif

        @if(session()->has('response_faild'))
        <div class="row" style="margin-top: 15px; padding: 0 15px;">
            <div class="col-md-12">
                <div class="alert alert-danger alert-dismissible" role="alert" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; border: 1px solid #f5c6cb; position: relative;">
                    <i class="fa fa-exclamation-circle"></i> {{ session()->get('response_faild') }}
                    <span class="close" onclick="this.parentElement.style.display='none';" aria-label="Close" style="position: absolute; right: 15px; top: 12px; font-size: 20px; cursor: pointer;">
                        <span aria-hidden="true">&times;</span>
                    </span>
                </div>
            </div>
        </div>
        <?php session()->forget('response_faild'); ?>
        @endif

        <div class="row">
            <div class="col-md-12 nopadding body-khung-chuong-trinh">
                <select name="" id="select_khungchuongtrinh"> 
				
                    @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                    <option value="{{$value_all_khungchuongtrinh->id}}" <?php if($id_khungchuongtrinh == $value_all_khungchuongtrinh->id) echo "selected" ?> >{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                    @endforeach
                </select>

                <table class="table-danh-sach">
                    <thead> 
                        <tr>
                            <td>STT</td>
                            <td>Mã học phần</td>
                            <td>Tên học phần</td>
                            <td>Học kỳ</td>
                            <td>Học phần: tiên quyết (a), học trước (b), song hành (c)</td>
                            <td>HP tự chọn</td>
                            <td>Khóa học</td>
                            <td>Tùy chỉnh</td>
                            <td>Đề cương chi tiết</td>
                        </tr>
                    </thead> 

                    <tbody id="body-danh-sach-khung-chuong-trinh">
                        <?php $stt_kct=1; $current_hk = 1; ?>
                        @foreach($all_kct_hocphan as $value_all_kct_hocphan)
						
						<?php
						if ($value_all_kct_hocphan->hocky != $current_hk){
							?>
							<tr>
								<td colspan="9" style="background: #CCC"></td>
							</tr>
							<?php
							$current_hk = $value_all_kct_hocphan->hocky;
						}
						?>
                        <tr>
                            <td>{{$stt_kct++}}</td>
                            <td>{{$value_all_kct_hocphan->mahocphan}}</td>
                            <td>{{$value_all_kct_hocphan->tenhocphan}}</td>
                            <td>{{$value_all_kct_hocphan->hocky}}</td>
                            <td id="dshplq-{{$value_all_kct_hocphan->id_hocphan}}" class="ds-hp-lq"></td>
                            <script type="text/javascript">
                                var dataenc = <?php echo json_encode(html_entity_decode($value_all_kct_hocphan->ds_hocphan_lienquan, ENT_QUOTES, "utf-8")); ?>;
                                $('#dshplq-{{$value_all_kct_hocphan->id_hocphan}}').html(dataenc);
                            </script>
							@if($value_all_kct_hocphan->tuchon == 1)
							<td><img style="width:24px" src="/public/images/icons/check-yes.png"></td>
							@else
							<td><img style="width:24px" src="/public/images/icons/check-no.png"></td>
							@endif
                            <td>{{$value_all_kct_hocphan->nambatdau.' - '.$value_all_kct_hocphan->namketthuc}}</td>
                            <td>
								<?php
								if (isset($value_all_kct_hocphan->id_decuong)){
									?>
								<a href="/admincp/decuong/sua-hoc-phan-khung-chuong-trinh/<?php echo isset($value_all_kct_hocphan->id_decuong) ? $value_all_kct_hocphan->id_decuong : 0;?>"><button class="btn btn-primary">Sửa HP</button></a>
								<?php } ?>
							</td>
                            @if(isset($value_all_kct_hocphan->has_decuong))
                            <td style="color: #4169e1;cursor: pointer;" ><button class="myBtn_1 btn btn-success" id="" data-value="{{$value_all_kct_hocphan->id_decuong}}">Sửa đề cương</button></td>
                            @else
                            <td style="color: #f64e60;cursor: pointer;"  ><button class="myBtn_2 btn btn-warning" data-value="{{$value_all_kct_hocphan->id_hocphan}}" >Nhân bản đề cương</button></td>
                            @endif
                        </tr>
                        @endforeach

                    </tbody>

                    <div id="myModal_1" class="modal_1">
                        <div class="modal-content">
                            <span class="close_1">&times;</span>
                            <p style="text-align:center;">Chỉnh sửa đề cương</p>
                            <div id="decuong_kct"></div>
                        </div>
                    </div>

                    <div id="myModal_2" class="modal_2">
                        <div class="modal-content">
                            <span class="close_2">&times;</span>
                            <p style="text-align:center;" >Danh sách đề cương </p>
                            <div id="nhanban_decuong_kct"></div>
                        </div>
                    </div>
                        
                </table>
				
				<hr/>
				<div class="title-table">
                    <i class="fas fa-list"></i><span>Danh mục Học phần thay thế</span>
                </div>

                <table class="table-danh-sach">
                    <thead> 
                        <tr style="background: #4e667d;">
                            <td>STT</td>
                            <td>Học kỳ</td>
                            <td>Tên học phần thay thế</td>
                            <td>Số TC mới</td>
                            <td>Thay thế cho học phần cũ</td>
                            <td>Số TC cũ</td>
                        </tr>
                    </thead> 

                    <tbody>
                        @if(count($all_hocphan_thaythe) > 0)
                            <?php $stt_tt = 1; ?>
                            @foreach($all_hocphan_thaythe as $value_all_hocphan_thaythe)
                            <tr>
                                <td>{{$stt_tt++}}</td>
                                <td>{{$value_all_hocphan_thaythe->hocky}}</td>
                                <td>{{$value_all_hocphan_thaythe->tenhocphan_thaythe}}</td>
                                <td>{{$value_all_hocphan_thaythe->soTC_thaythe}}</td>
                                <td>{{$value_all_hocphan_thaythe->tenhocphan}}</td>
								<td>{{$value_all_hocphan_thaythe->soTC}}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr style="text-align: center;">
                                <td colspan="6">Không có học phần thay thế nào trong CTĐT</td>
                            </tr>
                        @endif
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>


<!-- <div class="top-dang-bai-viet">
	<p>Khung chương trình</p>
</div>

<select name="" id="select_khungchuongtrinh">
	@foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
	<option value="{{$value_all_khungchuongtrinh->id}}" <?php if($id_khungchuongtrinh == $value_all_khungchuongtrinh->id) echo "selected" ?> >{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
	@endforeach
</select>

<div class="tim-kiem-de-cuong">
	Tìm Kiếm: 
	<input type="text" name="" id="nhap_tim_kiem_hoc_phan" placeholder="Nhập tên học phần...">
</div> -->

<script>
	$(document).ready(function() {

		$('#select_khungchuongtrinh').on('change', function () {
			var url = $(this).val();
			if (url) { 
				window.location.href = window.location.origin + '/admincp/quan-ly/khung-chuong-trinh/' + url;
			}
          return false;
        });

		var modal_1 = document.getElementById("myModal_1");
		var span_1 = document.getElementsByClassName("close_1")[0];

		$('.myBtn_1').on('click', function() {
			modal_1.style.display = "block";

			var id_decuong = this.dataset.value;
			
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "/admincp/decuong/de-cuong-khung-chuong-trinh",
                method: 'get',
                data:{id_decuong:id_decuong,  _token:_token},
                success: function(data) {
					
                    if (data != null) {
                        //location.reload();
						$('#decuong_kct').html(data);
						//alert(data);
                    }   
                }
            });

		});

		span_1.onclick = function() {
			modal_1.style.display = "none";
		}
		

		var modal_2 = document.getElementById("myModal_2");
		var span_2 = document.getElementsByClassName("close_2")[0];

		span_2.onclick = function() {
			modal_2.style.display = "none";
		}

		window.onclick = function(event) {
			if (event.target == modal_1) {
				modal_1.style.display = "none";
			}

			if (event.target == modal_2) {
				modal_2.style.display = "none";
			}
		}

		$('.myBtn_2').on('click', function() {
			
			modal_2.style.display = "block";

			var id_hocphan = this.dataset.value;

            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "/admincp/decuong/nhan-ban-de-cuong-khung-chuong-trinh",
                method: 'get',
                 data:{id_hocphan:id_hocphan, id_khung:id_khung,  _token:_token},
                success: function(data) {
                    if (data != null) {
                        //location.reload();
						$('#nhanban_decuong_kct').html(data);
						//alert(data);
                    }   
                }
            });

		});

		$(document).ready(function() {
			$('#nhap_tim_kiem_hoc_phan').keyup(function() {
				
				var query = this.value;
				var kct = $('#select_khungchuongtrinh').val();

				var _token = $('input[name="_token"]').val();
					$.ajax({
						url: "/admincp/decuong/tim-kiem-hoc-phan-khung-chuong-trinh",
						method: 'post',
						data:{query:query, kct:kct, _token:_token},
						success: function(data) {
							if (data != null) {
								$('#body-danh-sach-khung-chuong-trinh').html(data);
								//alert(data);
							}   
						}
					});

			});
		});


	});
</script>


@endsection