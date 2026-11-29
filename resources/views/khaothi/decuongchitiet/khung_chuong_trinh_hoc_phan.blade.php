@extends('admincp.ad_master')
@section('content')

<div class="khung-chuong-trinh-hoc-phan">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 nopadding title">
                <p>Danh sách khung chương trình học phần</p>
            </div>
        </div>
<!--		<a href="/admincp/decuong/them-hoc-phan-khung-chuong-trinh"><button class="btn btn-primay">Thêm</button></a>-->

        <div class="row">
            <div class="col-md-12 nopadding">

				
                <select  size="1" id="select-khungchuongtrinh-hocphan"style="margin-left:0px;height: inherit;">
                    @foreach($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                    <option value="{{$value_all_khungchuongtrinh->id}}" <?php if($value_all_khungchuongtrinh->id == $id_khungchuongtrinh) {echo "selected";} ?> >{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                    @endforeach
                </select>

                <h4 class="title-tieu-de-khung-chuong-trinh-hoc-phan">Danh sách  khung chương trình học phần của {{$id_khungchuongtrinh}}</h4>

                <table class="table-danh-sach">
                    <thead>
                        <tr>
                            <td></td>
                            <td>STT</td>
                            <td>Tên học phần</td>
                            <td>Học kỳ</td>
                            <td>Học phần: tiên quyết (a), học trước (b), song hành (c)</td>
                            <td>HP tự chọn</td>
                            <td>Sửa</td>
                            <td>Xoá</td> 
                        </tr>
                    </thead> 

                    <tbody> 
                        <?php $cr_hocky = 0;$current_hk = 1; ?>
                        @foreach($all_kct_hocphan as $value_kct_hocphan)
						<?php
						
						if ($value_kct_hocphan->hocky != $current_hk){
							?>
							<tr>
								<td colspan="8" style="background: #CCC"></td>
							</tr>
							<?php
							$current_hk = $value_kct_hocphan->hocky;
						}
						?>
                        
                        <tr>
                            <td>
                                @if($value_kct_hocphan->hocky == $cr_hocky)
                                <span id="up-stt" data-value="{{$value_kct_hocphan->id.'_'.$value_kct_hocphan->id_khung}}">
                                    <img class="len" src="/public/images/icons/up.png" alt="">
                                </span>
                                @endif
                                @if($value_kct_hocphan->stt != $value_kct_hocphan->totalhocky)
                                <span id="down-stt" data-value="{{$value_kct_hocphan->id.'_'.$value_kct_hocphan->id_khung}}">
                                    <img class="xuong" src="/public/images/icons/down.png" alt="">
                                </span>
                                @endif
                            </td>
                            <td >{{$value_kct_hocphan->stt}}</td>
                            <td >
                                {{$value_kct_hocphan->tenhocphan}}       
                            </td>
                            <td >
                                {{$value_kct_hocphan->hocky}}      
                            </td>
                            <td id="dshplq-{{$value_kct_hocphan->id_hocphan}}" class="ds-hp-lq"></td>
                            <script type="text/javascript">
                                var dataenc = <?php echo json_encode(html_entity_decode($value_kct_hocphan->ds_hocphan_lienquan, ENT_QUOTES, "utf-8")); ?>;
                                $('#dshplq-{{$value_kct_hocphan->id_hocphan}}').html(dataenc);
                            </script>
                            <td >
                                @if($value_kct_hocphan->tuchon == 1)
                                    <img src="/public/images/icons/check-yes.png" style="width:24px" alt="">
                                @else
                                    <img src="/public/images/icons/check-no.png" style="width:24px" alt="">
                                @endif        
                            </td>
                            <td>
                                <a href="{{URL::to('admincp/decuong/sua-hoc-phan-khung-chuong-trinh/'.$value_kct_hocphan->id)}}">
                                    <img src="/public/images/icons/edit.png" style="width:24px;height:24px;" >
                                    <!-- <i class="fas fa-edit" style="color: #28a745;"> -->
                                </a>
                            </td>
                            <td>
                                <a href="{{URL::to('admincp/decuong/xoa-hoc-phan-khung-chuong-trinh/'.$value_kct_hocphan->id.'/'.$value_kct_hocphan->id_khung)}}">
                                    <img src="/public/images/icons/delete.png" style="width:24px;height:24px;">
                                    <!-- <i class="fas fa-trash-alt" style="color: #dc3545;"> -->
                                </a>
                            </td>       
                        </tr>
                        <?php $cr_hocky = $value_kct_hocphan->hocky; ?>
                        @endforeach
                    </tbody>
                        
                </table>

            </div>
        </div>

    </div>
</div>


<script>
	$(document).ready(function() {
		$('#select-khungchuongtrinh-hocphan').on('change', function () {
			var url = $(this).val();
			if (url) { 
				window.location.href = window.location.origin + '/admincp/decuong/danh-sach-khung-chuong-trinh-hoc-phan/' + url;
			}
          return false;
        });

        $('.cl-3 #edit-cdr').on('click',function() {
            var id_cdr_chung = this.dataset.value;
            var noidung = document.getElementById("noidung-cdr-"+id_cdr_chung).value;
			
            if (noidung.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung để tiếp tục");
            } else {
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: "{{URL::to('admincp/decuong/sua-chuan-dau-ra-chung')}}",
                    method: 'post',
                    data:{id_cdr_chung:id_cdr_chung, noidung:noidung,  _token:_token},
                    success: function(data) {
                        if (data != null) {
                            location.reload();
                        }   
                    }
                });
            }

        });

        $('.cl-3 #delete-cdr').on('click',function() {
            var id_cdr_chung = this.dataset.value;
            var noidung = document.getElementById("noidung-cdr-"+id_cdr_chung).value;

            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{URL::to('admincp/decuong/xoa-chuan-dau-ra-chung')}}",
                method: 'post',
                data:{id_cdr_chung:id_cdr_chung, noidung:noidung,  _token:_token},
                success: function(data) {
                    if (data != null) {
                        location.reload();
                    }   
                }
            });

        });

        $('.cl-3 #add-cdr').bind('click',function() {

            var id_nganh = this.dataset.value;
            var noidung = document.getElementById("noidung-cdr").value;

            if (noidung.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung để tiếp tục");
            } else {
                var _token = $('input[name="_token"]').val();
            
                $.ajax({
                    url: "{{URL::to('admincp/decuong/them-chuan-dau-ra-chung')}}",
                    method: 'post',
                    data:{id_nganh:id_nganh, noidung:noidung,  _token:_token},
                    success: function(data) {
                        if (data != null) {
                            location.reload();
                        }   
                    }
                });
            }
        });

		$('.len').click(function() {
			
            var vl_kct = $(this).parent().data("value");
			
            var mang_kct = vl_kct.split("_");

            var id_kct_hp = mang_kct[0];
            var id_khung = mang_kct[1];
            
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{URL::to('admincp/decuong/up-kct-hp')}}",
                method: 'get',
                data:{id_kct_hp:id_kct_hp, id_khung:id_khung, _token:_token},
                success: function(data) {
                    if (data != null) {
                        location.reload();
                        //alert(data);
                    }   
                }
            });

        });

        $('.xuong').click(function() {
            
            var vl_kct = $(this).parent().data("value");
            var mang_kct = vl_kct.split("_");

            var id_kct_hp = mang_kct[0];
            var id_khung = mang_kct[1];
            
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{URL::to('admincp/decuong/down-kct-hp')}}",
                method: 'get',
                data:{id_kct_hp:id_kct_hp, id_khung:id_khung, _token:_token},
                success: function(data) {
                    if (data != null) {
                        location.reload();
                        //alert(data);
                    }   
                }
            });

        });

	});
</script>


@endsection