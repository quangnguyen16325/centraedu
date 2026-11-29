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
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách các khung chương trình đào tạo</h2>
		
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Tên khung chương trình</th>
            <th>Ngành</th>
            <th>Khoa quản lý</th>
            <th>Trình độ</th>
            <th>Hình thức đào tạo</th>
            <th>Khóa học</th>
            <th>Xem</th>
            
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		 
		  ?>
            @foreach($thongke as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">{!! $item->tenkhungchuongtrinh !!}</a></td>
                <td class=" ">{!! $item->tennganh !!}</td>
                <td class=" ">{!! $item->tenKhoa !!}</td>
                <td class=" ">{!! $item->trinhdo !!}</td>
                <td class=" ">{!! $item->tenHinhThuc !!}</td>
                <td class=" ">{!! $item->khoahoc !!}</td>
                <td>
				<a href="/chuong-trinh-dao-tao/<?php echo $item->id;?>"><button class="btn btn-success">Xem</button></a>
				<?php 
				if ($item->pdf != ""){ ?>
				<br/>
				<a target="_blank" href="<?php echo $item->pdf;?>"><button class="btn btn-primary">Mô tả CTĐT PDF</button></a>
				<?php } ?>
				</td>
				
            @endforeach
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