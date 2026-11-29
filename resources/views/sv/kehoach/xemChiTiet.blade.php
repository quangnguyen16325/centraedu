
		<table class="dkbs table table-striped jambo_table bulk_action">
			<thead>
			<tr>
				<th class="hidden-xs" style="width: 40px;">STT</th>
				<th >Tên học phần</th>
				<th>Sỉ số</th>
				<th>Giảng viên</th>
				<th>Thời khóa biểu</th>
				<th class="hidden-xs">Tuần học</th>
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
					
					<td><?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?></td>
					<td><?php echo $item->thu  != "_" ? "T.".$item->thu : "";?>  <?php echo $item->tiet;?></td>
					
					<td class="hidden-xs"><?php echo $item->tuan;?></td>
					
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