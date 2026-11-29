@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->
<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê bất thường thu học phí</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.thongkeHPTrucTrac')}}" class="form-horizontal form-label-left">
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
          <h2>Thống kê danh sách đã nộp HP nhưng chưa có Danh sách lớp</h2>      
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <table id="1datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>STT</th>
                <td>Tên Lớp học phần</td>
                <td>Mã SV</td>
                <td>Tên Sinh viên</td>
                
                
                <td>Số biên lai</td>
                <td>Ngày thu</td>
                
                <td>Số tiền</td>
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php $tonghoclai=0; $tonghocmoi=0; $tongbaohiemyte=0; $tongquocphong = 0; $i = 0; $arr = array(); ?>
                  @foreach ($tructrac1 as $item)
				  <?php
				  if ($item->tenlop == "Giáo dục thể chất 1") continue;
				  if ($item->lhp_id != "") continue;
				  if (!in_array($item->tenlop. "_".$item->masv, $arr)){
					$arr[] = $item->tenlop. "_".$item->masv;
				  }else{
					  continue;
				  }
				  
				  $tong = 0;
				  $i++;
				  ?>
                    <td> {{$i}} </td>
                    <td> <a href="/admincp/them-sinh-vien-lhp/{{$item->idlop}}">{{$item->tenlop}}</a></td>
                    <td> {{$item->masv}}</td>
                    
                    <td> {{$item->hodem."  ".$item->ten}}</td>
                    
                    
                    <td>{{$item->sobienlai}}</td>
                    <td>{{date_format(new DateTime($item->ngaythu), 'd/m/Y')}}</td>
                    
					
					<td><a target="_blank" href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $item->hocky;?>&namhoc=<?php echo $item->namhoc;?>&maSV={{$item->masv}}"><button class="btn btn-success">Kiểm tra học phí</button></a></td>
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
	
	
	<div class="x_panel">
        
        
	  
	  <div class="x_panel">
        <div class="x_title">
          <h2>Thống kê danh sách nộp HP nhưng mất lớp</h2>      
          <div class="clearfix"></div>
        </div>
        <div class="x_content">
          <table id="1datatable" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>STT</th>
                <td>Học phần bị mất</td>
                <td>Mã SV</td>
                <td>Kiểm tra học phí</td>
                
                
              </tr>
            </thead>
            <tbody>
              <tr>
                  @foreach ($matlop as $item)
				  <?php
				  
				  $tong = 0;
				  $i++;
				  ?>
                    <td> {{$i}} </td>
                    <td> {{$item->hocphan_id}}</td>
                    <td> {{$item->masv}}</td>
                    
					<td><a target="_blank" href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $req->hocky;?>&namhoc=<?php echo $req->namhoc;?>&maSV={{$item->masv}}"><button class="btn btn-success">Kiểm tra học phí</button></a></td>
                  </tr>
                  @endforeach
		<?php
		$thuhocphi = $tonghoclai + $tonghocmoi;
		
		$tong = $thuhocphi + $tongbaohiemyte + $tongquocphong;
		?>
            </tbody>
          </table>
		  
		  
		  <?php
		  
		  

		  
		  ?>
		 
      </div>
    </div>
  </div>
</div>
 

@stop