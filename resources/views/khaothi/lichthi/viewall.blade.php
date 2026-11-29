@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Xem Thông tin các suất thi
			
           
			</h2>
			
			
			<a href="/khaothi/lichthi/add-lich-thi"><button style="float:right" class="btn btn-success">
				Thêm lịch thi học phần
			</button></a>
            <div class="clearfix"></div>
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
                            <td class=" ">{!! $item->tenhinhthuc !!}<br/>
							Tối đa <b>{!! $item->max_phong !!}</b> sv / phòng</td>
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
								<a href="<?php echo route('khaothi.getEditLichThi',$item->id);?>"><button class="btn btn-primary">Cập nhật</button></a>
								<a href="<?php echo route('khaothi.getDSPhongThi',$item->id);?>"><button class="btn btn-success">Danh sách phòng thi</button></a>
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
@stop