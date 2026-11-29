<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<table border="1">
<?php

$temp = DB::select("SELECT * FROM table_sinhvien WHERE nganh_id = ? AND khoahoc_id = ?", [$nganh, $khoa]);
foreach ($temp as $t){
	?>
	<tr>
		<td><?php echo $t->masv;?></td>
		<td><?php echo $t->hodem;?></td>
		<td><?php echo $t->ten;?></td>
		<td>
			<a target="_blank" href="/admincp/nhapvaidangky?masv=<?php echo $t->masv;?>"><button class="btn btn-success">Đăng ký với admin</button></a>
			<a target="_blank" href="/admincp/nhapvaidangky2?masv=<?php echo $t->masv;?>"><button class="btn btn-primary">Đăng ký với guest</button></a>
		</td>
	</td>
	<?php
}
?>
</table>