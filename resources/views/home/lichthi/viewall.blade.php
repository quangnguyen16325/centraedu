@section('pageTitle', 'Thời khóa biểu - Danh sách lớp học phần')
@include('home.common.header') 

<div class="container">
    <div class="row">
        
<!-- page content -->
  <!-- top tiles -->
 <?php
  $namhoc2 = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
  $tuanbatdau2 = $namhoc2[0]->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
 
  ?>

<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
		
			<h2>LỊCH THI KẾT THÚC HỌC PHẦN</h2>
			
			
            <div class="clearfix"></div>
        </div>
		
		<div class="">
		
		</div>
		
		<div class="x_content">

            <table  class=" table table-striped jambo_table bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên Học phần</th>
                    <th align="center">Số Tín Chỉ</th>
                    <th>Học kỳ Năm học</th>
                    <th>Ngày thi</th>
                    <th>Hình thức áp dụng</th>
                    <th>Trạng thái</th>
                    <th>Tùy chọn</th>
                    
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                
                    @foreach($ds as $item)
					<?php
					$dt = new Carbon($item->ngaythi);
					?>
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->tenhocphan !!} <br></td>
                            <td class=" " align="center">{!! $item->soTC !!} <br></td>
                            <td width="">
							Học kỳ <?php echo $item->hocky;?> Năm học <?php echo $item->nambatdau;?>-<?php echo $item->namketthuc;?>
							</td>
                            <td class=" "><?php echo date_format(new DateTime($item->ngaythi), 'd/m/Y');?></td>
                            <td class=" ">{!! $item->tenhinhthuc !!}</td>
                            <td class=" ">
							
								<?php
									$thoigian = time() - strtotime($item->ngaythi);
									if ($thoigian > 24 * 3600){
										?>
										<span style="color: red">Đã kết thúc</span>
										<?php
									}else if ($thoigian > 0){
										echo "<span style='color: #008000'>Đang diễn ra</span>";
									}else{?>
										Chuẩn bị diễn ra
										<?php
									}
								?>
							</td>
							<td>
								<?php
								$ds = DB::select("SELECT a.suat AS suatthi, a.id AS aid, a.*, b.*, c.* FROM table_lichthi_chitiet AS a, table_lichthi AS b, table_phong AS c  WHERE a.lichthi_id = b.id AND a.phong_id = c.id  AND b.id = ?", [$item->id]);
								foreach ($ds as $d){
									if ($d->xuat_thi == "1->2"){
										$name = "Suất 7h30";
									}else if ($d->xuat_thi == "3->4"){
										$name = "Suất 9h00";
									}else if ($d->xuat_thi == "6->7"){
										$name = "Suất 13h30";
									}else if ($d->xuat_thi == "8->9"){
										$name = "Suất 15h00";
									}
									?>
									<a href="<?php echo route('home.DSthi',$d->aid); ?>"><button style="cursor:pointer; margin-bottom:10px;" class="btn btn-primary"><?php echo $name."<br/>".$d->tenphong;?></button></a>
									<?php
								}
								
								?>
								
								
							</td>
                        </tr>
                    @endforeach
                
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
    $(document).ready(function () {
    $('select').first().focus();
});
</script>
</div>
</div>

@include('home.common.footer') 