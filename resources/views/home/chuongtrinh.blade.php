@section('pageTitle', 'Chương trình đào tạo')
@include('home.common.header') 

<style>
		
</style>

<div class="container">
    <div class="row">
        <div class="col-md-3">
			<div class="row-fluid sidebar">
			<div class="region">
				
			<a href="http://elearning.sict.udn.vn"><img width="100%" src="/images/icon-elearning.jpg" /></a><br/>
				<div id="block-views-tin-noi-bat-block" class="block block-views">
				<h2>Tin nổi bật</h2>
					  <div class="content"> <div class="view view-tin-noi-bat view-id-tin_noi_bat view-display-id-block ">
						
				  
				  
					
							  <div class="view-content">
							  <table class="views-view-grid cols-1">
						  
						  <tbody>
								@foreach($results_noibat as $p2)
								
								<tr class="row-1 row-first">
									<td class="col-1 col-first">
										<a href="/{{$p2->cSlug}}/{{$p2->Slug}}-{{$p2->CmsID}}.html">
										{{$p2->Title}} - {{date_format(new DateTime($p2->UpdatedDate), 'd/m/Y')}}
										</a>	
									</td>							
								</tr>
								@endforeach
								  
										  
									  
							  </tbody>
						</table>
				    
				<div class="more-link">
				  <a href="#">
					Xem thêm  </a>
				</div>
				  
				  
				  
				</div> </div>
				</div>
			
				</div>
				 <!-- /.region -->
				</div>
				
				</div>
        </div>
		
		<div class="col-md-9">
				<div id="content-wrapper" class="content-wrapper">
				<div id="content-head" class="row-fluid content-head">
					<h1 class="title" id="page-title"> CHƯƠNG TRÌNH ĐÀO TẠO</h1>
				</div>
				<div id="content-body" class="row-fluid content-body">
					<div class="region region-content">
						<div>
							<div class="content row">
							<blockquote>
					<b>Khoa Công nghệ thông tin và truyền thông</b> đào tạo trình độ đại học bậc kỹ sư các ngành học: Công nghệ thông tin, Công nghệ kỹ thuật máy tính, và bậc cử nhân ngành Quản trị kinh doanh.<br>Bằng Tốt nghiệp Đại học do Giám đốc Đại học Đà Nẵng ký.
					</blockquote>
					<br/>
								<div class="col-md-6">
									<div style="background: #3c763d; color: rgb(255, 255, 255); border-radius: 3px; margin: 0px 5px 10px; padding: 10px;">
									<h2 style="font-weight: bold; display: block; font-size: 18px; padding: 0px 10px 5px 0px; border-bottom: 2px dotted rgb(255, 255, 255);">Khóa 17 (2017)</h2>
									<ul class="item-list" style="font-size: 15px; color: #FFF;">
									<li><a href="http://sict.udn.vn/dao-tao/" style="color: #FFF;" title="">Ngành Công nghệ Thông tin</a></li>
									<li><a href="http://sict.udn.vn/cong-nghe-ky-thuat-may-tinh/" style="color: #FFF;" title="">Ngành Công nghệ kỹ thuật máy tính</a></li>
									<li><a href="http://sict.udn.vn/quan-tri-kinh-doanh/" style="color: #FFF;">Ngành Quản trị kinh doanh</a></li>
									</ul>
									</div>
								</div>
								
								<div class="col-md-6">
									<div style="background: #a94442; color: rgb(255, 255, 255); border-radius: 3px; margin: 0px 5px 10px; padding: 10px;">
									<h2 style="font-weight: bold; display: block; font-size: 18px; padding: 0px 10px 5px 0px; border-bottom: 2px dotted rgb(255, 255, 255);">Khóa 18 (2018)</h2>
									<ul class="item-list" style="font-size: 15px; color: #FFF;">
									<li><a href="http://sict.udn.vn/dao-tao/" style="color: #FFF;" title="">Ngành Công nghệ Thông tin</a></li>
									<li><a href="http://sict.udn.vn/cong-nghe-thong-tin/" style="color: #FFF;" title="">Ngành Công nghệ Thông tin (Chương trình đặc thù)</a></li>
									<li><a href="http://sict.udn.vn/cong-nghe-ky-thuat-may-tinh/" style="color: #FFF;" title="">Ngành Công nghệ kỹ thuật máy tính</a></li>
									<li><a href="http://sict.udn.vn/quan-tri-kinh-doanh/" style="color: #FFF;">Ngành Quản trị kinh doanh</a></li>
									</ul>
									</div>
								</div>
							</div>
							<img width="100%" src="http://sict.udn.vn/slides/2019/tuyensinh2019.jpg" />
						</div>
					</div>
					<!-- /.region -->
				</div>
			</div>
		</div>


@include('home.common.footer') 