@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê danh sách sinh viên xin gia hạn học phí</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="" class="form-horizontal form-label-left">
              <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">
                        	
                                <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; else if (isset($nhHienhanh) && $nhHienhanh->hocky == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; else if (isset($nhHienhanh) && $nhHienhanh->hocky == "2") echo "selected";?> value="2">Học kỳ 2</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; else  if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected";?> value="3">Học kỳ hè</option>
                        
                      </select>
					  <select name="namhoc"  style="width:50%; float:left;"  class="col-md-6 namhoc select2_single form-control">
                        <?php
            $array = array();
            ?>
                        @foreach ($namhoc as $item)
            <?php
            if (!in_array($item['id'], $array)){
              $array[] = $item['id'];
            }else continue;
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                
               
                  <div class="ln_solid"></div>
                  <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                      <button type="submit" class="btn btn-primary">Xem danh sách</button>
					  </div>
                  </div>  
      </form>
    </div>
  </div>
</div>
</div>

<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
          <h2>Thống kê danh sách</h2>   
                <a href="{{ route('ad.getThemGiaHan') }}" style="float:right" class="btn btn-success"><i class="fa fa-plus"></i> Thêm trường hợp gia hạn</a>   
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <table id="1datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>STT</th>
                <td>Mã SV</td>
                <td>Tên Sinh viên</td>
                <td>Ngày sinh</td>
                <td>Tên lớp</td>
                <td>Lý do xin giảm</td>
                <td>Thời hạn xin miễn</td>
                <td>Học kỳ - Năm học</td>
                <td>Nộp tiền chưa</td>
                <td width="15%">Tùy chọn</td>
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php $tonghoclai=0; $tonghocmoi=0; $tongbaohiemyte=0; $tongquocphong = 0; $i = 0;?>
                  @foreach ($giahan as $item)
				  <?php
				  $tong = 0;
				  $i++;
				  ?>
                    <td> {{$i}} </td>
                    <td> {{$item->masv}}</td>
                    
                    <td> {{$item->hodem."  ".$item->ten}}</td>
                    
					
                    <td>{{date_format(new DateTime($item->ngaysinh), 'd/m/Y')}}</td>
                    <td> {{$item->tenlop}}</td>
                    
                    
                    <td>{{$item->description}}</td>
                    <td>{{date_format(new DateTime($item->thoigian), 'd/m/Y')}}</td>
                    <td>HK {{$item->hocky}} - {{$nhHienhanh->nambatdau}}-{{$nhHienhanh->namketthuc}}</td>
					
					<td>
						<?php
						$danop = false;
						
						foreach ($dsdanopmoi as $a){
							
							if ($a->masv == $item->masv){
								$danop = true;
								break;
								
							}
							
						}
						if (!$danop){
						?>
						
						
					<a target="_blank" href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $nhHienhanh->hocky;?>&namhoc=<?php echo $nhHienhanh->id;?>&maSV={{$item->masv}}"><button class="btn btn-success">Kiểm tra học phí</button></a>
					<?php
						}else{
							?>
							Đã nộp học phí.<br/>
								<a target="_blank" href="/admincp/hoc-phi/sinhvien?hocky=<?php echo isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh->hocky;?>&namhoc=<?php echo $nhHienhanh->id;?>&maSV={{$item->masv}}">Xem học phí</a>
							<?php
						}
						?>
						
					</td>
            <td>
                
                <a href="/admincp/hoc-phi/xoaGiaHanHocPhi?hocky=<?php echo isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh->hocky;?>&namhoc=<?php echo $nhHienhanh->id;?>&masv={{$item->masv}}" onclick="return confirm('Bạn có chắc chắn muốn xóa không')" href=""><button class="btn btn-danger">Xóa</button></a>
            </td>
                  </tr>
                  @endforeach
		<?php
		$thuhocphi = $tonghoclai + $tonghocmoi;
		
		$tong = $thuhocphi + $tongbaohiemyte + $tongquocphong;
		?>
            </tbody>
          </table>
		 
      </div>
    </div>
	
  </div>
</div>
 

@stop