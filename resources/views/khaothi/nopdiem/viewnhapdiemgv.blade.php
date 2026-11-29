@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<h2>Tình trạng nhập điểm của giảng viên</h2>

			<div class="clearfix"></div>
		</div>
		<div class="x_content">
			<table id="tuan" class="table table-striped jambo_table bulk_action">

				<tr class="GridHeader">
					<th class="GridHeaderCell" rowspan="2">TT</th>
					<th class="GridHeaderCell" colspan="2">Lớp học phần</th>
					<th class="GridHeaderCell" align="cente" colspan="3">Bảng điểm Giữa kỳ </th>
					<th class="GridHeaderCell" align="cente" colspan="3">Bảng điểm Thành phần</th>
					<th class="GridHeaderCell" colspan="3">Bảng điểm Cuối kỳ</th>
					<th class="GridHeaderCell" colspan="3">Hạn nộp bản in điểm </th>
				</tr>
				<tr class="GridHeader">
					<th class="GridHeaderCell">Mã lớp</th>
					<th class="GridHeaderCell">Tên lớp </th>
					<th title="Nhập điểm trên website" class="GridHeaderCell">Nhập điểm Web</th>
					<th class="GridHeaderCell">Đã xác nhận</th>
					<th class="GridHeaderCell">Đã nộp</th>
					<th class="GridHeaderCell">Nhập điểm Web</th>
					<th class="GridHeaderCell">Đã xác nhận</th>
					<th class="GridHeaderCell">Đã nộp</th>
					<th class="GridHeaderCell">Nhập điểm Web</th>
					<th class="GridHeaderCell">Đã xác nhận</th>
					<th class="GridHeaderCell">Đã nộp</th>
					<th class="GridHeaderCell">Thành phần</th>
					<th class="GridHeaderCell">Cuối kỳ</th>

					<?php
					foreach ($gvsData as $gv) {
					?>
				<tr id="_ctl0_10042" class="GridRow kctHeader" head="true" style="cursor:pointer;">
					<td class="GridCell" colspan="3"><b><?php echo $gv['chucdanh'] . " " . $gv['hodem'] . " " . $gv['ten']; ?> - <?php echo $gv['phone']; ?></b></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
					<td class="GridCell"></td>
				</tr>
				<?php
						$stt = 1;
						foreach ($gv['lops'] as $l) {
				?>
					<tr id="10514032120xx91-" class="GridRow" rchange="nochange" dhchange="nochange">
						<td class="GridCell"><?php echo $stt++; ?></td>
						<td class="GridCell" style="font-size:12px;"><?php echo $l['malop']; ?></td>
						<td class="GridCell" style="font-size:12px;"><?php echo $l['tenlop']; ?></td>
						<td class="GridTreeCellCheck" align="center">
							<?php
							if ($l['xacnhangiuaky'] != null) {
								echo "<span style='color: blue'>GV Đã XN</span><br/><code>lúc  " . substr($l['xacnhangiuaky'], 0, 16) . "</code>";
							?><br />
								<a href="/khaothi/nhanbangdiem/mokhoa/<?php echo $l['id']; ?>?type=giuaky"><button class="btn btn-success">Mở XN</button></a>
							<?php
							} else {
							?>
								<a href="/khaothi/bandiem/xemtatca?id=<?php echo $l['id']; ?>"><button class="btn btn-warning">Chưa XN<br />Gia hạn nhập điểm</button></a>
							<?php
							}
							?>
						</td>
						<td class="GridCell">
							<?php
							if ($l['khaothi_sokhop'] != null) {
								echo "<span style='color:blue'>KT đã Khóa</span><br/><code> lúc " . substr($l['khaothi_sokhop'], 0, 16) . "</code>";
								echo '<a href="/khaothi/nhanbangdiem/mokhoakhaothi' . $l['id'] . '"><button class="btn btn-danger">Mở khóa</button></a>';
							}
							?>

						</td>

						<td class="GridCell"></td>

						<td class="GridCell" style="font-size:12px;" align="center">
							<?php
							if ($l['xacnhanthanhphan'] != null) {
								echo "<span style='color: blue'>GV Đã XN</span><br/><code> lúc " . substr($l['xacnhanthanhphan'], 0, 16) . "</code>";
							?><br />
								<a href="/khaothi/nhanbangdiem/mokhoa/<?php echo $l['id']; ?>?type=thanhphan"><button class="btn btn-success">Mở XN</button></a>
							<?php
							} else {
							?>
								<a href="/khaothi/bandiem/xemtatca?id=<?php echo $l['id']; ?>"><button class="btn btn-warning">Chưa XN<br />Gia hạn nhập điểm</button></a>
							<?php
							}

							?>
						</td>
						<td class="GridTreeCellCheck">
							<?php
							if ($l['khaothi_sokhop'] != null) {
								echo "<span style='color:blue'>KT đã Khóa</span><br/><code> lúc " . substr($l['khaothi_sokhop'], 0, 16) . "</code>";
								echo '<a href="/khaothi/nhanbangdiem/mokhoakhaothi' . $l['id'] . '"><button class="btn btn-danger">Mở khóa</button></a>';
							}
							?>
						</td>
						<td class="GridTreeCellCheck"></td>

						<td class="GridCell" align="center"><?php
															if ($l['xacnhancuoiky'] != null) {
																echo "<span style='color: blue'>GV Đã XN</span><br/><code> lúc " . substr($l['xacnhancuoiky'], 0, 16) . "</code>";
															?><br />
								<a href="/khaothi/nhanbangdiem/mokhoa/<?php echo $l['id']; ?>?type=cuoiky"><button class="btn btn-success">Mở XN</button></a>
							<?php
															} else {
							?>
								<a href="/khaothi/bandiem/xemtatca?id=<?php echo $l['id']; ?>"><button class="btn btn-warning">Chưa XN<br />Gia hạn nhập điểm</button></a>
							<?php
															}

							?>
						</td>
						<td class="GridCell" style="font-size:12px;">
							<?php
							if ($l['khaothi_sokhop'] != null) {
								echo "<span style='color:blue'>KT đã Khóa</span><br/><code> lúc " . substr($l['khaothi_sokhop'], 0, 16) . "</code>";
								echo '<a href="/khaothi/nhanbangdiem/mokhoakhaothi' . $l['id'] . '"><button class="btn btn-danger">Mở khóa</button></a>';
							}
							?>
						</td>
						<td class="GridCell"></td>
						<td class="GridCell" style="font-size:12px;"></td>
						<td class="GridCell" style="font-size:12px;"></td>
						<td class="GridCell" style="font-size:12px;"></td>
					</tr>
			<?php
						}
					}
			?>


			</table>
		</div>
	</div>
</div>
<!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
	$(document).ready(function() {
		$('select').first().focus();
	});
</script>
@stop