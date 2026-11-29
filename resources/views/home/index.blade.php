@section('pageTitle', 'Cổng Thông tin đào tạo')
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
			
			<div class="region">
					<div class="block">
				
						<h3 class="h3_title">
							
								<span>Thông báo từ Phòng đào tạo</span>
						</h3>
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;">
									<div class="item-list">    
										<ul>  
										<?php
										
										?>
										@foreach($results_tintucchung as $p)
										<li class="">  
										<a href="/{{$p->cSlug}}/{{$p->Slug_l0}}-{{$p->CmsID}}.html">
										{{$p->Title}}
										</a>
										<span style="color: #CCC"> - <?php echo gmdate ( "d-m-Y", intval ( $p->UpdatedDate )  );?></span>
										<?php
											if (time() - intval($p->UpdatedDate)  < 2*172800){
										?>
										<img src="<?php echo DATA_URL;?>images/new.gif" />
										<?php
											}
										?>										
										
										@endforeach
										
									  </ul></div>
									 <div class="more-link" style="float:right">
										  <a href="/thong-bao-chung">
											Xem thêm </a>
										</div>
							</div>
						</div>
						
					</div>
					<style>
					
					</style>
					<a href="https://elearning.vku.udn.vn"><img width="100%" src="https://vku.udn.vn/banner/banner_ngang/elearning.jpg" /></a>
					<div class="block">
				
						<h3 class="h3_title">
							
								<span>Thông báo từ Phòng Khảo thí và Đảm bảo chất lượng</span>
						</h3>
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;">
									<div class="item-list">    
										<ul>  
										<?php
										
										?>
										@foreach($results_tintuckhaothi as $p)
										<li class="">  
										<a href="/{{$p->cSlug}}/{{$p->Slug_l0}}-{{$p->CmsID}}.html">
										{{$p->Title}}
										</a>			
										<span style="color: #CCC"> - <?php echo gmdate ( "d-m-Y", intval ( $p->UpdatedDate )  );?></span>
										<?php
											if (time() - intval($p->UpdatedDate)  < 2*172800){
										?>
										<img src="<?php echo DATA_URL;?>images/new.gif" />
										<?php
											}
										?>										
										
										@endforeach
										</li>
									  </ul></div>
									 <div class="more-link" style="float:right">
										  <a href="/thong-bao-khaothi">
											Xem thêm </a>
										</div>
							</div>
						</div>
						
					</div>
				
				<a href="https://elearning.vku.udn.vn"><img width="100%" src="https://vku.udn.vn/banner/banner_ngang/thi.jpg" /></a>
					<div class="block">
				
						
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;height; 500px;">
									<div class="row">
										<div class="col-md-6">
											<h3 class="h3_title">
												<span>Báo nghỉ</span>
											</h3>
											<div class="item-list" style="height: 300px; overflow: auto;">    
									
											<ul> 
											<?php
											
											
											 foreach($baonghi as $n){
												 $bonus = "";
												 
												?>
												<li<?php echo $bonus;?>><a href="">Nghỉ <?php echo $n->tenlop;?> - <?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?> - <?php echo date_format(new DateTime($n->ngaybaonghi), 'd/m/Y');?></a> 
												<?php
													$timestamp = strtotime($n->ngaybaonghi);
													if (time() - $timestamp  < 172800){
												?>
												<img src="<?php echo DATA_URL;?>images/new.gif" />
												<?php
													}
												?>
												</li>
											<?php
											 }
											 ?>
											</ul>											
											</div>											
										</div>
										<div style="padding-left:0px;" class="col-md-6">
											<h3 class="h3_title" style="border-left:none">
											
												<span>Dạy bù</span>
										</h3>
											<div class="item-list" style="height: 300px; overflow: auto;">    
									
											<ul> 
											<?php
											
											 foreach($baobu as $n){
												 $bonus = "";
												 
												?>
												<li<?php echo $bonus;?>><a href="">Bù <?php echo $n->tenlop;?> - <?php echo $n->chucdanh;?> <?php echo $n->hodem;?> <?php echo $n->ten;?> - <?php echo date_format(new DateTime($n->ngaybaobu), 'd/m/Y');?> tiết <?php echo $n->tiet;?> (<?php echo $n->tenphong;?>)</a> 
												<?php
													$timestamp = strtotime($n->ngaybaobu);
													if (time() - $timestamp  < 172800){
												?>
												<img src="<?php echo DATA_URL;?>images/new.gif" />
												<?php
													}
												?>
												</li>
											<?php
											 }
											 ?>
											</ul>											
											</div>
											
											
											
								  </div>
									
							</div>
						</div>
					</div>
				
					
					
					<div class="block">
				
						<h3 class="h3_title">
							
								<span>Thông báo về Công tác sinh viên</span>
						</h3>
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;">
									<div class="item-list">    
										<ul>          
										@foreach($results_tintucctsv as $p)
											<?php
										//		dd($p);
												?>
										<li class="">  
										<a href="/{{$p->cSlug}}/{{$p->slug}}-{{$p->CmsID}}.html">
										{{$p->Title}} 
										</a>			
										<span style="color: #CCC"> - <?php echo gmdate ( "d-m-Y", intval ( $p->UpdatedDate )  );?></span>
										<?php
											if (time() - intval($p->UpdatedDate)  < 2*172800){
										?>
										<img src="<?php echo DATA_URL;?>images/new.gif" />
										<?php
											}
										?>										
										
										</li>
										@endforeach
										  
									  </ul></div>
									 <div class="more-link" style="float:right">
										  <a href="/thong-bao-ctsv">
											Xem thêm </a>
										</div>
							</div>
						</div>
					</div>
					<div class="block">
				
						<h3 class="h3_title">
							
								<span>Thông báo về Kế hoạch Tài chính</span>
						</h3>
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;">
									<div class="item-list">    
										<ul>          
										@foreach($results_tintuckhtc as $p)
										<li class="">  
										<a href="/{{$p->cSlug}}/{{$p->Slug_l0}}-{{$p->CmsID}}.html">
										{{$p->Title}} 
										</a>			
										<span style="color: #CCC"> - <?php echo gmdate ( "d-m-Y", intval ( $p->UpdatedDate )  );?></span>
										<?php
											if (time() - intval($p->UpdatedDate)  < 2*172800){
										?>
										<img src="<?php echo DATA_URL;?>images/new.gif" />
										<?php
											}
										?>										
										
										</li>
										@endforeach
										  
									  </ul></div>
									 <div class="more-link" style="float:right">
										  <a href="/thong-bao-khtc">
											Xem thêm </a>
										</div>
							</div>
						</div>
					</div>
					
					
				
			</div>
        </div>
    </div>
</div>


@include('home.common.footer') 