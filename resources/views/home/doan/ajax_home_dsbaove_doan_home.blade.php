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
			
			$danhsachchitiet = DB::select("SELECT a.nhom, a.tendetai, a.filedecuong, a.filebaocao, a.xacnhandecuong, a.chophepbaove, a.doan_chitiet_id, b.diem_phu, a.ghichu, b.masv, c.hodem, c.ten, c.email FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c WHERE b.masv = c.masv AND a.sv_lophocphan_id = b.id AND b.idlop =?", [$id]);
			$sosvhd = count($danhsachchitiet);

		?>
		<td colspan="9">
		<?php
		
			
					foreach($danhsachchitiet as $s){
						
						if ($s->nhom != ""){
							$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$s->doan_chitiet_id]);
							
							if (count($nhom) > 0) {
								$s->tendetai = $nhom[0]->tendetai."_";
								$s->xacnhandecuong = $nhom[0]->xacnhandecuong;
								$s->filedecuong = $nhom[0]->filedecuong;
								$s->filebaocao = $nhom[0]->filebaocao;
							}
						}
						
						$show = false;
						
						// DUOC XAC NHAN KHONG CHO BAO VE
						if ($s->tendetai == "") {
							continue;
						}else if ($s->filedecuong == "") {
							continue;
							
						}else if ($s->xacnhandecuong == "0") {
							continue;
						}
						else if ($s->chophepbaove == "0") {
							continue;
						}
						else{
							//NEU CHUA NOP BAI BAO CAO
							if ($s->filebaocao == ""){
								continue;
							}
						}
			?>
			
			
              <div class="row">
		
                <div class="col-md-1" style="width:1%" align="center">
					<?php						
					$stt++;							
						echo $stt." ";
						
					?>
				</div>
                <div class="col-md-2" style="width:10%">{!! $tenlop !!}
				</div>
				<div class="col-md-2" style="width:15%">{!! $giangvien !!}</div>
				
				
                <div class="col-md-4 "  style="width:20%">
					<?php
						if (!$show){
							
							
							?>
							
								
							 
								<b>{!! $s->hodem !!} {!! $s->ten !!}</b> 
								
							<?php
						}
					
					$socam = $chophepbaove;
					?>
				</div>
				<div class="col-md-2"  style="width:10%">
				{!! $s->masv !!}
				</div>
				<div class="col-md-2"  style="width:20%">
				{!! $s->tendetai !!}
				</div>
				<div class="col-md-2"  style="width:5%">
				
				</div>
				
					<div class="col-md-2"  style="width:5%"><?php
					//$diem = str_replace(",", "",$s->diem_phu);
					$diem = explode(",",$s->diem_phu);
					echo $diem[0];
					
					?></div>
					<div class="col-md-2"  style="width:10%">{!! $s->ghichu !!}</div>
				
				</div>
				
				<?php
				
					}
				?>
				</td>