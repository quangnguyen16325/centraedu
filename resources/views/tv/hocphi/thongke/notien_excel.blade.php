<?php

use App\Entity\Nganh;
?>

<table border="1">
	<tr>
		<td colspan="7">
			<h2>Danh sách Sinh viên nợ học phí

				<?php
				if ($lopsh != null) {
				?>
					của lớp <?php echo $lopsh[0]->tenlop; ?> - <?php echo $lopsh[0]->hodem . " " . $lopsh[0]->ten; ?> <br />
					ĐT: <?php echo $lopsh[0]->phone; ?> - Email: <?php echo $lopsh[0]->email; ?>
				<?php
				}
				?>

			</h2>
		</td>
	</tr>

	<tr>
		<th width="7%">STT</th>
		<th>Thông tin SV</th>
		<th>Email</th>
		<th>Lớp SH</th>


		<th width="20%">Số tín chỉ đăng ký</th>
		<th width="20%">Số lớp nợ / Số lớp đăng ký</th>
		<th width="20%">Học phí phải nộp</th>

	</tr>


	<tbody>

		<?php $stt = 1; ?>
		<?php
		/*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/

		$nhHienhanh->id = isset($_GET['namhoc']) ? $_GET['namhoc'] : $nhHienhanh->id;
		$nhHienhanh->hocky = isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh->hocky;


		$email_sv = "";

		//if ($sv == null) continue;
		$tongtien = 0;
		$email_tv = "";


		?>

		@foreach($dssvlsh as $item)
		<?php


		$key = $item->nganh_id . "_" . $item->khoahoc_id;
		$hoadon = isset($hoadon_map[$key]) ? $hoadon_map[$key] : null;

		if ($hoadon == null) die("Vui lòng liên lạc Phòng Kế hoạch Tài chính (02363667114) để xem đơn giá học phí của bạn");

		$tong = 0;
		$mienhp = false;
		if ($dsmien != null)
			foreach ($dsmien as $v) {
				if (strtoupper($v->masv) == strtoupper($item->masv)) {
					$mienhp = true;
				}
			}


		$giahanhp = false;
		if ($dsgiahan != null)
			foreach ($dsgiahan as $v) {
				if (strtoupper($v->masv) == strtoupper($item->masv)) {
					$giahanhp = true;
				}
			}

		$nophocphi = false;
		if ($dsdanophocphi != null)
			foreach ($dsdanophocphi as $v) {
				if (strtoupper($v->masv) == strtoupper($item->masv)) {

					$nophocphi = true;
				}
			}

		$nohp = false;

		if ($sv != null)
			foreach ($sv as $s) {

				if (strtoupper($s->masv) == strtoupper($item->masv)) {
					$nohp = true;
					break;
				}
			}
		$hocvu = false;

		if ($dshocvu != null)
			foreach ($dshocvu as $s) {

				if (strtoupper($s->masv) == strtoupper($item->masv)) {
					$hocvu = true;
					break;
				}
			}

		$tsr = false;
		if ($tuyensinhrieng != null)
			foreach ($tuyensinhrieng as $s) {

				if (strtoupper($s->masv) == strtoupper($item->masv)) {
					$tsr = true;
					break;
				}
			}

		if ($hocvu) continue;

		if ($giahanhp) continue;

		if ($mienhp) continue;
		if ($nophocphi) continue;
		if ($nohp) continue;
		if ($tsr) continue;

		$email_sv .= $item->email . "\r\n";
		$tien = 0;
		try {
			$hocphi = json_decode(\App\Helpers\CacheHelper::getRaw("hocphi/" . $nhHienhanh->id . "_" . $nhHienhanh->hocky . "/" . $item->masv . '.json'));

			$khoiluong = json_decode(\App\Helpers\CacheHelper::getRaw("hocphi/" . $nhHienhanh->id . "_" . $nhHienhanh->hocky . "/khoiluong_" . $item->masv . '.json'));





			foreach ($hocphi as $key => $hp) {
				if ($hp->trangthai == 2 || $hp->trangthai == 0) continue;

				$tien += $hp->lanhoc == 1 ? $hoadon->dongia_hocmoi * $hp->soTC  : $hoadon->dongia_hoclai * $hp->soTC;
			}


			$tongtien += $tien;
		} catch (Exception $e) {
			//var_dump($hocphi);
			echo 'Caught exception: ',  $e->getMessage(), "\n";
		}
		if ($tien == 0) continue;
		?>
		<tr class="even pointer">
			<td class=" " align="center">{!! $stt++ !!}</td>
			<td class=" ">
				{!! $item->masv !!} <br>
				<b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br>
			</td>
			<td>
				{!! $item->email !!}
			</td>
			<td>
				{!! $item->tenlop !!}
			</td>
			<?php

			try {
				if ($item->email != null) {
					$email_tv .= $item->email . "; ";
				}
			} catch (Exception $e) {
			}
			?>
			<td class=" " align="center">
				<?php



				echo $khoiluong->sotc;
				?>

			</td>
			<td>
				<?php echo $khoiluong->sohocphan . " lớp học phần";

				?>

			</td>
			<td align="center">
				<span style='color: red'>
					<?php





					echo number_format($tien) . "đ";
					?>

				</span>

			</td>

		</tr>

		@endforeach
		<tr>
			<td colspan="7">
				<h3> Tổng số tiền nợ <span style="color: red" id="tongtien">{!!number_format($tongtien)!!} </span> VND</h3>
			</td>
		</tr>

	</tbody>
</table>


</div>
</div>
</div>
<!-- /top tiles -->
</div>