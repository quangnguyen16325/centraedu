@section('pageTitle', $results[0]->CategoryName)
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
							
								<span>{{$results[0]->CategoryName}}</span>
						</h3>
						<div class="panel-body">
							
							<div style="padding-bottom: 8px;">
									<div class="item-list">    
										<ul>  
										@foreach($results as $p)
										<li class="">  
										<a href="/{{$p->cSlug}}/{{$p->Slug}}-{{$p->CmsID}}.html">
										{{$p->Title}}
										</a>			
										@if($p->updated_date_label)
											<span style="color: #CCC"> - {{ $p->updated_date_label }}</span>
										@endif
										@if($p->is_recent)
											<img src="{{ DATA_URL }}images/new.gif" />
										@endif
										</li>
										@endforeach
								
										
										  
										  
									  </ul></div>
									
							</div>
						</div>
					</div>
				
				
				
			</div>
        </div>
    </div>
</div>


@include('home.common.footer')
