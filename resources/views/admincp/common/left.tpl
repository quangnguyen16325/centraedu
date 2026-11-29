<div id="block-views-tin-noi-bat-block" class="clearfix block block-views">
<a href="http://elearning.sict.udn.vn"><img width="100%" src="/images/icon-elearning.jpg" /></a>
<br/>
<h2>Tin nổi bật</h2>
	  <div class="content"> <div class="view view-tin-noi-bat view-id-tin_noi_bat view-display-id-block view-dom-id-8da4a19b46cf3a3f8a7296510e8f2514">
		
  
  
	  <div class="view-content">
	  <table class="views-view-grid cols-1">
  
  <tbody>
		@foreach($results_noibat as $p)
		<tr class="row-1 row-first">
			<td class="col-1 col-first">
				<a href="thong-bao-chung/{{$p->CmsID}}">
				{{$p->Title}} - 05/11/2018 - 09:11 
				</a>	
			</td>							
		</tr>
		@endforeach
		  
				  
			  
	  </tbody>
</table>