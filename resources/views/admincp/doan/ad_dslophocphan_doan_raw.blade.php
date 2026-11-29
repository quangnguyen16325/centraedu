
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Lớp học phần</th>
            <th>Số SV thực tế hướng dẫn</th>
            <th width="50%">Giảng viên</th>
            <th>Tiếp SV</th>
			</tr>
          </thead>

		  <?php 
		  $total_sosvhd = 0;
		  $total_sodexuat = 0;
		  $total_soduocuyet = 0;
		  $total_sobaocao = 0;
		  $total_sobaove = 0;
		  $total_socam = 0;
		 ?>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  ?>
            @foreach($dsLophp as $item)
			
			<?php 
		 
			$sosvhd = 0;
			$sodexuat = 0;
			$soduocuyet = 0;
			$sobaocao = 0;
			$socam = 0;
	
			$soduocduyet = 0;
			$sodetai = 0;
			$sodanopbaocao = 0;
			$chophepbaove = 0;
			
			$danhsachchitiet = DB::select("SELECT a.*, b.* FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND b.idlop =?", [$item->id]);
			$sosvhd = count($danhsachchitiet);
			
			foreach($danhsachchitiet as $s){
				if ($s->nhom != ""){
					$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
					
					if (count($nhom) > 0) {
					
						$s->tendetai = $nhom[0]->tendetai."_";
						$s->dinhhuong = $nhom[0]->dinhhuong;
						$s->ketquadukien = $nhom[0]->ketquadukien;
						$s->filedecuong = $nhom[0]->filedecuong;
						$s->filebaocao = $nhom[0]->filebaocao;
						$s->xacnhandecuong = $nhom[0]->xacnhandecuong;
					}
					
					
				}
				
				if ($s->tendetai != "") $sodetai++;
				if ($s->xacnhandecuong != "") $soduocduyet++;
				if ($s->filebaocao != "") $sodanopbaocao++;
				if ($s->chophepbaove != "1") $chophepbaove++;
			}
				$chophepbaove = $sodanopbaocao - $chophepbaove;
				$total_sobaove+=$chophepbaove;
			
		?>
		
		<?php
		
			
			$total_sosvhd +=count($danhsachchitiet);
			$total_sodexuat +=$sodetai;
			$total_soduocuyet +=$soduocduyet;
			$total_sobaocao +=$sodanopbaocao;
			
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">
					<?php
							echo $stt." ";
							$stt++;							

					?>
				</td>
                <td class=" ">{!! $item->tenlop !!}
				</td>
				<td>
				<?php echo count($danhsachchitiet);?>
				</td>
                
                <td width="1%">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
                <td class=" ">{!! $item->thu !!} | {!! $item->tiet !!} | {!! $item->phong !!}</td>
               
                
				
              </tr>
            @endforeach
          </tbody>
        </table>
	
      </div>
