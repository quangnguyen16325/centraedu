@section('pageTitle', "Chương trình đào tạo")
@include('home.common.header') 

<?php 

?>
<style>

		
</style>

<div class="container">
    <div class="row">
        <div class="col-md-3">
			@include('home.common.left') 
				
        </div>
		
		
		<div class="col-md-9">

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Chương trình đào tạo theo Khoa chuyên môn</h2>
		
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table id="" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Khoa</th>
            <th>Chương trình dào tạo</th>
           
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke as $item)
            <?php
            if ($item->id == 0) continue;

            ?>
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">{!! $item->tenKhoa !!}</td>
                <td class=" "><a href="chuong-trinh-dao-tao/{!! $item->id !!}.html"><button class="btn btn-success">Xem chi tiết</button></a></td>
                
                
            @endforeach
          </tbody>
        </table>
      </div>
	  <br/>
	  
	  <div class="x_title">
        <h2>Bản mô tả chương trình đào tạo</h2>
		
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table id="" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Ngành</th>
            <th>Mô tả</th>
           
          </tr>
          </thead>
          <tbody class="lophocphan">
         
              <tr class="even pointer">
                <td class=" " align="center">1</td>
                <td class=" ">Công nghệ Thông tin</td>
                <td class=" "><a href="/uploads/2021/mota_cntt.pdf"><button class="btn btn-success">Xem chi tiết</button></a></td>
			  </tr>
			  
              <tr class="even pointer">
                <td class=" " align="center">2</td>
                <td class=" ">Công nghệ Kỹ thuật máy tính</td>
                <td class=" "><a href="/uploads/2021/mota_cnktmt.pdf"><button class="btn btn-success">Xem chi tiết</button></a></td>
			  </tr>
			  
              <tr class="even pointer">
                <td class=" " align="center">1</td>
                <td class=" ">Quản trị kinh doanh</td>
                <td class=" "><a href="/uploads/2021/mota_qtkd.pdf"><button class="btn btn-success">Xem chi tiết</button></a></td>
			  </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  

  <!-- /top tiles -->
<!-- /page content -->
</div>	
</div>	
</div>	
@include('home.common.footer') 