@extends('admincp.ad_master')
@section('content')
<?php

					use App\Entity\Hocphi;
					use App\Entity\Nganh;

					?>
<!-- page content -->
<!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê danh sách sinh viên giảm học phí</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.getMienGiamHocPhi')}}" class="form-horizontal form-label-left">
              <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">
                        	
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "2") echo "selected";?> value="2">Học kỳ 2</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected";?> value="3">Học kỳ hè</option>
                        
                      </select>
					  <select name="namhoc"  style="width:50%; float:left;"  class="col-md-6 namhoc select2_single form-control">
                        @foreach ($namhoc as $item)
						<?php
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
                <td>Lý do</td>
                <td>Tiền giảm</td>
                
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php $i = 0; $tongtienphainop = 0;?>
                  @foreach ($miengiam as $item)
				  <?php
				  if ($item->tiengiam == "") continue;
				  $tong = 0;
				  $i++;
				  $tongtienphainop+=$item->tiengiam;
				  ?>
                    <td> {{$i}} </td>
                    <td> {{$item->masv}}</td>
                    
                    <td> {{$item->hodem."  ".$item->ten}}</td>
                    
					
                    <td>{{date_format(new DateTime($item->ngaysinh), 'd/m/Y')}}</td>
                   
                    <td>{{$item->aghichu}}</td>
                    <td><?php echo number_format($item->tiengiam);?> đ</td>
                    
                    
					
					</td>
                  </tr>
                  @endforeach
		    </tbody>
          </table>
			<h2>Tổng số tiền sinh viên được giảm: <?php echo number_format($tongtienphainop);?> đ</h2>
			
      </div>
    </div>
	
  </div>
</div>
 

@stop