
		<table class="dkbs table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th class="hidden-xs" style="width: 40px;">STT</th>
				<th >Tên học phần</th>
				<th>Sỉ số</th>
				<th>Số lượng đăng ký</th>
				<th>Giảng viên</th>
				<th>Thời khóa biểu</th>
				<th class="hidden-xs">Tuần học</th>
				<th>Tùy chọn</th>
			</tr>
			</thead>
			<tbody>
			<?php
			$i=0;
			
			foreach($select as $item){
				$trung = false;
				$trungchitiet = "";
				foreach ($tkb as $t){
					$objReturn = Helper::check_thu_tiet($t, $item);
					if ($objReturn[2] == true){
						$trung = $objReturn[0];
						$trungchitiet = $objReturn[1];
						break;
					}
				}

			if ($item->lhp_id == ""){
				echo "<tr><td colspan=9 style='background: #CCC; height:10px'></td></tr>";
			}
			?>
				<tr>
					<td class="hidden-xs" align="center">
						<?php 
						if ($item->lhp_id == ""){
							echo ++$i;
						}else{
							//echo $i;
						}
						?>
					
					</td>
					
					<td><?php echo $item->tenlop;?></td>
					<td align="center"><?php echo $item->soluong;?></td>
					<td align="center">
					<?php 
						
						$select = DB::select("SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ? ", [$item->id]);
						echo $select[0]->count;
					?>
					</td>
					<td><?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?></td>
					<td><?php echo $item->thu  != "_" ? "T.".$item->thu : "";?>  <?php echo $item->tiet;?></td>
					
					<td class="hidden-xs"><?php echo $item->tuan;?></td>
					<td>
					<?php
					//KIEM TRA TINH TRANG LOP DAY HAY CHUA
					if ($select[0]->count >= $item->soluong){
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
						if ($item->lhp_id == ""){
					?>
					<a onclick="$('#loading').show();" href="/sv/dang-ky-tung-lophp?<?php echo isset($_GET['caithien']) ? "caithien=1&" : "";?>hocphan_id=<?php echo $item->id_hocphan;?>&idlop=<?php echo $item->id;?>&m=<?php echo $item->soluong;?>"><button class="btn btn-success">Chọn</button></a>
					<?php
						}
					}
					?>
					</td>
				</tr>
			<?php
			}
			?>
			</tbody>
		</table>
		<script>
		function SummerizeTable(table) {
		  $(table).each(function() {
			$(table).find('td:nth-child(1), td:nth-child(2), td:nth-child(3), td:nth-child(4),  td:nth-child(5), td:nth-child(6) ').each(function() {
			  var $this = $(this);
			  var col = $this.index();
			  var html = $this.html();
			  var row = $(this).parent()[0].rowIndex; 
			  var span = 1;
			  var cell_above = $($this.parent().prev().children()[col]);

			  // look for cells one above another with the same text
			  while (cell_above.html() === html) { // if the text is the same
				span += 1; // increase the span
				cell_above_old = cell_above; // store this cell
				cell_above = $(cell_above.parent().prev().children()[col]); // and go to the next cell above
			  }

			  // if there are at least two columns with the same value, 
			  // set a new span to the first and hide the other
			  if (span > 1) {
				// console.log(span);
				$(cell_above_old).attr('rowspan', span);
				$this.hide();
			  }
			  
			});
		  });
		}
		
		
		(function ($) {
			SummerizeTable(".dkbs");
		}