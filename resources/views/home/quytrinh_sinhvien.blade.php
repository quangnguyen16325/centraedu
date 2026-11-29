@section('pageTitle', $results[0]->CategoryName)
@include('home.common.header') 

<?php 

?>
<style>

		
</style>

<div class="container">
    <div class="row">
        <div class="col-md-3">
			<div class="row-fluid sidebar">
			<div class="region">
				
			<a href="https://elearning.vku.udn.vn"><img width="100%" src="<?php echo DATA_URL;?>images/icon-elearning.jpg" /></a>
			<br/>
				<div id="block-views-tin-noi-bat-block" class="block block-views">
				<h2>Tin nổi bật</h2>
					  <div class="content"> <div class="view view-tin-noi-bat view-id-tin_noi_bat view-display-id-block view-dom-id-8da4a19b46cf3a3f8a7296510e8f2514">
						
				  
				  
					  <div class="view-content">
					  <table class="views-view-grid cols-1">
				  
				
				  <tbody>
						@foreach($results_noibat as $p2)
								
						<tr class="row-1 row-first">
							<td class="col-1 col-first">
								<a href="/{{$p2->cSlug}}/{{$p2->Slug}}-{{$p2->CmsID}}.html">
								{{$p2->Title}} - {{ $p2->updated_date_label }}
								</a>	
							</td>							
						</tr>
						@endforeach
								
						
							  
					  </tbody>
				</table>
				
					</div>
				    
				<div class="more-link">
				  <a href="#">
					Xem thêm</a>
				</div>
				  
				  
				  
				</div> </div>
				</div>
			
				</div>
				 <!-- /.region -->
				</div>
				
				
        </div>
		
		
		<div class="col-md-9">
			
			<div class="region">
					<div class="block">
				
						<h3 class="h3_title">
							
								<span>{{$results[0]->CategoryName}}</span>
						</h3>
						<div class="panel-body">
							
							
							<div class="row">    
										
										@foreach($results as $p)
										<div class="col-md-6">  
										<a href="/{{$p->cSlug}}/{{$p->Slug}}-{{$p->CmsID}}.html">
										- {{$p->Title}}
										</a>			
										</div>
										@endforeach
								
										
										  
										  
									 
									
							</div>
						</div>
					</div>
				
				
				
			</div>
        </div>
    </div>
</div>


@include('home.common.footer')
