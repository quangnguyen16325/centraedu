<button class="dangkyall btn btn-success">Đăng ký nhanh lại tất cả HP trong nhóm</button>
<!--<button class="dangky btn btn-primary">Đăng ký nhanh các HP cho phép</button>-->
		<table class="table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th style="width: 40px;">STT</th>
				<th>Tên học phần</th>
				<th style="">Số TC</th>
				<th style="">Sỉ số</th>
				<th style="">Số lượng đăng ký</th>
				<th style="">Giảng viên</th>
				<th style="">Thời khóa biểu</th>
				<th style="">Tuần học</th>
				<th style=""> </th>
			</tr>
			</thead>
			<tbody>
			<?php
			$i=0;
			$chuoi = "";
			$chuoixoa = "";
			
			foreach($select as $item){
				$trung = false;
				$trungchitiet = "";
				$dadkroi = false;
				//KIEM TRA CAC MON SELECT 
				
				//object tkb TKB cua minh
				//so sanh voi TKB dang co
				$objReturn = Helper::check_trung_TKB($tkb, $item);
				$trung = $objReturn[0];
				$trungchitiet = $objReturn[1];
				$dadkroi = $objReturn[2];
				
				
			
			//NEU LA LOP THUC HANH (co ten la Nhóm )
			/*
			if (strpos($item->tenlop, '_Nhóm') !== false) {
				continue;
			}
			*/
			if ($item->lhp_id != null){
				continue;
			}
			
			?>
				<tr>
					<td align="center"><?php echo ++$i;?></td>
					
					<td><?php echo $item->tenlop;?></td>
					<td align="center"><?php echo $item->soTC;?></td>
					<td align="center"><?php echo $item->soluong;?></td>
					<td align="center">
					<?php 
					
						$select = DB::select("SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ? ", [$item->id]);
						echo $select[0]->count;
					?>
					</td>
					<td><?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?></td>
					<td><?php echo ($item->thu  == "_" || $item->thu  == "") ? "" : "T.".$item->thu;?>  <?php echo $item->tiet;?></td>
					
					<td><?php echo $item->tuan;?></td>
					<td>
					<?php
					$chuoixoa .= $item->id_hocphan."_".$item->id."_".$item->soluong."|";
					
					//KIEM TRA DA DANG KY CHUA
					if ($dadkroi){
						echo "<span style='color: #008000'>Đã đăng ký rồi</span>";
					}
					//KIEM TRA TINH TRANG LOP DAY HAY CHUA
					else if ($select[0]->count >= $item->soluong){
						if ($item->soluong == 0){
						?>
						<span style="color: orange">Lớp chưa sẵn sàng ĐK <i class="fa fa-info-circle" title="Trạng thái lớp ưu tiên cho các khóa sau"></i></span>
						<?php
						}else{
							
					?>
						<span style="color: red">Lớp đã đầy (<?php echo $select[0]->count."/".$item->soluong;?>)</span>
						<?php
						}
						
					//KIEM TRA TRUNG TKB HAY KHONG
					}else if($trung){
					?>
						<span style="color: red">Lớp HP trùng TKB (<?php echo $trungchitiet;?>)</span>
					<?php
					}else{
						
						$chuoi .= $item->id_hocphan."_".$item->id."_".$item->soluong."|";
					?>
					
						<?php
						if (session()->get("batbuoc_combo") == "0"){
						?>
					<a onclick="$('#loading').show();" href="/sv/dang-ky-tung-lophp?hocphan_id=<?php echo $item->id_hocphan;?>&idlop=<?php echo $item->id;?>&m=<?php echo $item->soluong;?>"><button class="btn btn-success">Chọn</button>
					
					<?php
						}
					}
					?>
					
					</td>
				</tr>
			<?php
			
			
				//KIEM TRA NEU CO CAC HOC PHAN CON NUA THI DANG KY LUON
				//LAY TEN CUA LOP LY THUYET RA
				$tenlop = DB::select("SELECT tenlop FROM table_lophocphan WHERE id = ? ", [$item->id]);
				
				$ten = $tenlop[0]->tenlop;
				
				//KIEM TRA CAC HOC PHAN CUNG LOP LY THUYET
				$cothuchanhkhong = DB::select("SELECT * FROM table_lophocphan WHERE lhp_id = ? ", [$item->id]);
				foreach($cothuchanhkhong as $th){
					
					$objReturn = Helper::check_trung_TKB($tkb, $th);
					$trung = $objReturn[0];
					$trungchitiet = $objReturn[1];
					$dadkroi = $objReturn[2];
					//MON LY THUYET
					//if ($ten == $th->tenlop || $ten."_" == $th->tenlop){
					if (false){
						?>
						<tr>
							<td align="center"></td>
							
							<td><?php echo $th->tenlop;?></td>
							<td align="center"> </td>
							<td align="center"></td>
							<td align="center">
							<?php 
							
								$select = DB::select("SELECT COUNT(*) AS count FROM table_svlophocphan WHERE idlop = ? ", [$th->id]);
								echo $select[0]->count;
							?>
							</td>
							<td><?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?></td>
							<td><?php echo ($th->thu  == "_" || $th->thu  == "") ? "" : "T.".$th->thu;?>  <?php echo $th->tiet;?></td>
							
							<td><?php echo $th->tuan;?></td>
							<td>
							<?php
							$chuoixoa .= $th->id_hocphan."_".$th->id."_".$th->soluong."|";
							
							//KIEM TRA DA DANG KY CHUA
							if ($dadkroi){
								echo "<span style='color: #008000'>Đã đăng ký rồi</span>";
							}
							//KIEM TRA TINH TRANG LOP DAY HAY CHUA
							else if ($select[0]->count >= $th->soluong){
							?>
								<span style="color: red">Lớp đã đầy (<?php echo $select[0]->count."/".$th->soluong;?>)</span>
								<?php
								if($trung){
								?>
									<br/><span style="color: red">Lớp HP trùng TKB (<?php echo $trungchitiet;?>)</span>
								<?php
								}
							
							//KIEM TRA TRUNG TKB HAY KHONG
							}else if($trung){
							?>
								<span style="color: red">Lớp HP trùng TKB (<?php echo $trungchitiet;?>)</span>
							<?php
							}else{
								$chuoi .= $th->id_hocphan."_".$th->id."_".$th->soluong."|";
							?>
							<a onclick="$('#loading').show();" href="/sv/dang-ky-tung-lophp?hocphan_id=<?php echo $th->id_hocphan;?>&idlop=<?php echo $th->id;?>&m=<?php echo $th->soluong;?>"><button class="btn btn-success">Chọn</button></a>
							
							<?php
							}
							?>
						</tr>
						<?php
					}
					
					//MON THUC HANH
					if ($ten."_Nhóm 1" == $th->tenlop || $ten."_Nhóm 2" == $th->tenlop){
						
					}
				}
					
			}
			?>
			</tbody>
		</table>
		
		<script>
		$(document).ready(function(){
			$(".dangkyall").click(function(){
				if(confirm("Hành đồng này giúp  đăng ký các lớp HP theo nhóm cơ bản có cùng TKB. Bạn định chọn nhóm này. \nNếu bạn đồng ý, tất cả các lớp HP đã đăng ký trước sẽ bị xóa!\n\nNếu bạn đồng ý, tất cả các lớp HP đã đăng ký trước sẽ bị xóa!")){
					$("#loading").show();
					window.location.replace("/sv/dang-ky-nhom-lophp?chuoi=<?php echo $chuoixoa;?>");
					
				}
			}); 
			
			$(".dangky").click(function(){
				window.location.replace("/sv/dang-ky-nhom-them-lophp?chuoi=<?php echo $chuoi;?>");
			}); 
			
		});
		
		</script>
		
		