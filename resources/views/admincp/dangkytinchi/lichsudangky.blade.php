@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  
                    <div class="x_title">
					
                        <h2>Danh sách sinh viên lớp học phần {!! $thongtin[0]->tenlop !!}</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Mã Sinh viên</th>
							<th>Họ tên</th>
							<th>Lớp SH</th>
							<th>Email</th>
							<th>Tình trạng</th>
							<th>Thời gian đăng ký</th>
							<th>Hành động</th>

						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */?>

							@foreach($thongtin as $item)
							  <tr class="even pointer" style="<?php if ($item->soluong < $stt) echo "background: #CCC";?>">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td class=" ">{!! $item->masv !!}
								
								
								</td>
								<td class=" ">{!! $item->hodem !!} {!! $item->ten !!}</td>
								<td align="center" class=" ">{!! $item->lopsinhhoat !!}</td>
								<td align="center" class=" ">{!! $item->email !!}</td>
								<td class=" ">
								<?php if ($item->lanhoc == 1){?> 
								Bình thường
								<?php }else{?>
								<span style="color:red">Học lại</span>
								<?php } ?>
								
								</td>
								<td>
								{!! $item->thoigiandk !!}
								</td>
								<td class=" ">
								
								<a style="color: #FFF" href="/admincp/chuyen-sinh-vien-lhp/<?php echo $item->svlophpid;?>"><button type="button" class="btn btn-warning">Chuyển lớp</button></a>
								<a target="_blank" style="color: #FFF" href="/admincp/tim-sinh-vien?masv=<?php echo $item->masv;?>"><button type="button" class="btn btn-success">Tra cứu</button></a>
								<a target="_blank" style="color: #FFF" href="/admincp/nhapvai?masv=<?php echo $item->masv;?>"><button type="button" class="btn btn-success">Nhập vai</button></a>
								</td>
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					<div style="float:right">

				
			</div>
            </div>
			
			
        </div>
		<script>
		var count= 1;
		var chars= 7;
		
		function chuyenemail(){
			listemail = $("#listsv").val().split("\n");
			request = "";
			for(i=0; i<listemail.length;i++){
				request += listemail[i]+"_";
			}
			
			
			$.get( "/gv/ajax-chuyen-email-to-masv?list_email="+request, function( data ) {
				
				var regex = /<br\s*[\/]?>/gi;
				$("#listsv").val(data.replace(regex, "\n"));

			});
		}
		
		function copy(id)  {
			$.get( "/admincp/danh-sach-masv/"+id, function( data ) {
				data = data.replaceAll("<br/>", "\n");
				
			  $( "#listsv" ).html( data );
			  
			});
		}
		$(document).ready(function () {
			
			$('#listsv').keyup(function() {
				 $(this).val($(this).val().toUpperCase());
					var v = $(this).val();
					var vl = v.replace(/(\r\n|\n|\r)/gm,"").length;   
				if (parseInt(vl/count) == chars) {
					$(this).val(v + '\n');
				count++;
				}
			});
		});
		</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop