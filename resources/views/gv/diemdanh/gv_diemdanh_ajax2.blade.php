
		<datalist id="noidunglist">
		  <?php
		  $danhsachchitiet = DB::select("SELECT noidung,ngaytao FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao) ", [$req->id]);
		  
				 $noidung = DB::select("SELECT noidung_chuong FROM table_hocphan_noidung WHERE id_lhp = ?  ", [$req->id]);

				 if (count($noidung) == 0){
					 $noidung = DB::select("SELECT noidung_chuong FROM table_hocphan_noidung WHERE id_hocphan = ?  ", [$req->id_hocphan]);
				 }
				 foreach ($noidung as $a){
					 ?>
					 <option value="<?php echo $a->noidung_chuong;?>"></option>
					 <?php
				 }
				 ?>
		</datalist>
		<br/>
		<center>
		<button  style="text-align:center;padding: 7px; margin-left: 10px;" type="submit" class="btn-lg btn btn-warning">Xác nhận</button>
		</center>