<table border="1">
	<tr>
		<td>Mã HP</td>
		<td>Tên học phần</td>
		<td>Số TC</td>
		<td>Học kỳ</td>
		<td>Bắt buộc</td>
	</tr>
<?php
$temp = DB::select("SELECT c.id AS cid, a.*, b.*, c.* FROM table_khungchuongtrinh AS a, table_khungchuongtrinh_hocphan AS b, table_hocphan AS c WHERE a.id = b.id_khung AND a.id_nganh = ? AND a.id_khoahoc = ? AND b.id_hocphan = c.id ORDER BY b.hocky ASC", [$nganh_id, $khoahoc_id]);
if ($temp == null){
	$temp2 = DB::select("SELECT id_chuyennganh FROM table_nganh WHERE id = ?", [$nganh_id]);
	$temp = DB::select("SELECT c.id AS cid, a.*, b.*, c.* FROM table_khungchuongtrinh AS a, table_khungchuongtrinh_hocphan AS b, table_hocphan AS c WHERE a.id = b.id_khung AND a.id_nganh = ? AND a.id_khoahoc = ? AND b.id_hocphan = c.id ORDER BY b.hocky ASC", [$temp2[0]->id_chuyennganh, $khoahoc_id]);
}
foreach ($temp as $t){
	?>
	<tr<?php
	if ($t->hocky %2) echo " style='background: #CCC' ";
	?>>
		<td><?php echo $t->cid;?></td>
		<td><?php echo $t->tenhocphan;?></td>
		<td><?php echo $t->soTC;?></td>
		<td><?php echo $t->hocky?></td>
		<td><?php echo $t->tuchon ? "" : "x";?></td>
	</tr>
	<?php
}
?>
</table>