@section('pageTitle', 'Danh sách lớp sinh hoạt K21')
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title row">
        
			 
			<div class="col-md-5">
			<h2>Danh sách lớp sinh hoạt</h2>
			</div>
			<div class="col-md-7 row" style="float:right">
				<form action="/tim-lop-sinh-hoat">
				<button type="submit" style="float:right;margin-top:-5px" class="tim btn btn-lg btn-success">Tìm</button>
				<input  style="float:right"type="text" name="ten" 
				class=" form-control col-md-2" placeholder="Tìm theo Tên sinh viên" />
				</form>
			</div>
			
			
                        
						
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	  
        <p class="text-muted font-13 m-b-30">
			<style>
			@media only screen and (max-width: 600px) {
			  .project-tab #tabs .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {border:none !important}
			  .form-control {width:70% !important}
			}
			
			
			
			#nav-tabContent {padding-top:30px}
			.project-tab {
				padding: 10% 0%;
				margin-top: -8%;
			}
			.project-tab #tabs{
				background: #007b5e;
				color: #eee;
			}
			.project-tab #tabs h6.section-title{
				color: #eee;
			}
			.project-tab #tabs .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
				color: red;
				background-color: transparent;
				border-color: transparent transparent #f3f3f3;
				border-bottom: 3px solid;
				font-size: 16px;
				font-weight: bold;
			}
			.project-tab .nav-link {
				border: 1px solid transparent;
				border-top-left-radius: .25rem;
				border-top-right-radius: .25rem;
				color: #0062cc;
				font-size: 16px;
				font-weight: 600;
				padding:10px 20px;
			}
			.project-tab .nav-link:hover {
				border: none;
			}
			.project-tab thead{
				background: #f3f3f3;
				color: #333;
			}
			.project-tab a{
				text-decoration: none;
				color: #333;
				font-weight: 600;
			}
			</style>
        </p>
		<script>
		function motab(id){
			$(".nav-link-"+id).addClass("active");
			
			$( ".nav-item" ).each(function( index ) {
				$(this).removeClass("active");
			});
			$( ".tab-pane" ).each(function( index ) {
				$(this).removeClass("show");
			});
			
		
		}
		</script>
			<?php
			$khoas = DB::select("SELECT * FROM table_khoa");
			
			?>
			<section id="tabs" class="project-tab">
            <div class="">
                <div class="row">
                    <div class="col-md-12">
						<nav>
                            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                <?php
								$ii=0;
								foreach ($khoas as $k){
									$ii++;
									$active = "";
									if ($ii==1) $active = " active ";
								?>
								<a onclick="motab(<?php echo $ii;?>)" class=" nav-link-<?php echo $ii;?> nav-item nav-link <?php echo $active;?>" id="nav-home-tab" data-toggle="tab" href="#nav-home-<?php echo $ii;?>" role="tab" aria-controls="nav-home" aria-selected="true"><?php echo $k->tenKhoa;?></a>
								<?php
								}
								?>
								
                            </div>
                        </nav>
						<div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane show active" id="nav-home-1" role="tabpanel" aria-labelledby="nav-home-tab">
									<table style="margin-top:0px;" id="datatable-buttons" class="table table-striped table-bordered">
									  <thead>
									  <tr>
										<th>STT</th>
										<th width="20%">Tên lớp sinh hoạt</th>
										<th width="20%">Giảng viên chủ nhiệm</th>
										<th>Ban cán sự lớp</th>
										<th>Danh sách lớp</th>
									  </tr>
									  </thead>
									  <tbody class="lophocphan">
										<?php
											$i=0;
											foreach ($db as $d){ ?>
													<tr>
													<td><?php echo ++$i;?></td>
													<td>Lớp <?php echo $d->tenlop;?></td>
													<td><?php echo $d->chucdanh;?> <?php echo $d->hodem;?> <?php echo $d->ten;?></td>
													<td>Đang cập nhật</td>
													<td><a href="/danh-sach-lop-sinh-hoat-chi-tiet/<?php echo $d->id;?>"><button class="btn btn-success">Danh sách chi tiết</button></a></td>
													</tr>
										<?php } ?>
									  </tbody>
									</table>
                            </div>
                            <div class="tab-pane fade" id="nav-home-2" role="tabpanel" aria-labelledby="nav-profile-tab">
                                <table style="margin-top:-20px;" id="datatable-buttons" class="table table-striped table-bordered">
									  <thead>
									  <tr>
										<th>STT</th>
										<th width="20%">Tên lớp sinh hoạt</th>
										<th width="20%">Giảng viên chủ nhiệm</th>
										<th>Ban cán sự lớp</th>
										<th>Danh sách lớp</th>
									  </tr>
									  </thead>
									  <tbody class="lophocphan">
										<?php
											$i=0;
											foreach ($db2 as $d){ ?>
													<tr>
													<td><?php echo ++$i;?></td>
													<td>Lớp <?php echo $d->tenlop;?></td>
													<td><?php echo $d->chucdanh;?> <?php echo $d->hodem;?> <?php echo $d->ten;?></td>
													<td>Đang cập nhật</td>
													<td><a href="/danh-sach-lop-sinh-hoat-chi-tiet/<?php echo $d->id;?>"><button class="btn btn-success">Danh sách chi tiết</button></a></td>
													</tr>
										<?php } ?>
									  </tbody>
									</table>
                            </div>
                            <div class="tab-pane fade" id="nav-home-3" role="tabpanel" aria-labelledby="nav-contact-tab">
                                <table style="margin-top:-20px;" id="datatable-buttons" class="table table-striped table-bordered">
									  <thead>
									  <tr>
										<th>STT</th>
										<th width="20%">Tên lớp sinh hoạt</th>
										<th width="20%">Giảng viên chủ nhiệm</th>
										<th>Ban cán sự lớp</th>
										<th>Danh sách lớp</th>
									  </tr>
									  </thead>
									  <tbody class="lophocphan">
										<?php
											$i=0;
											foreach ($db3 as $d){ ?>
													<tr>
													<td><?php echo ++$i;?></td>
													<td>Lớp <?php echo $d->tenlop;?></td>
													<td><?php echo $d->chucdanh;?> <?php echo $d->hodem;?> <?php echo $d->ten;?></td>
													<td>Đang cập nhật</td>
													<td><a href="/danh-sach-lop-sinh-hoat-chi-tiet/<?php echo $d->id;?>"><button class="btn btn-success">Danh sách chi tiết</button></a></td>
													</tr>
										<?php } ?>
									  </tbody>
									</table>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
			</section>		
  </div>
  <!-- /top tiles -->
<!-- /page content -->
</div>
</div>
@include('home.common.footer') 