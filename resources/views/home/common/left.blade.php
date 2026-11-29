
			<div class="row-fluid sidebar">
			<div class="region">
			<a href="https://elearning.vku.udn.vn"><img width="100%" src="<?php echo DATA_URL;?>images/icon-elearning.jpg" /></a>
			<br/>
			<a href="//daotao.vku.udn.vn/danh-sach-lop-sinh-hoat"><img class="hidden-xs" width="100%" src="<?php echo env('CDN_URL');?>/images/danhsachlop.png" /></a>
			<a href="https://daotao.vku.udn.vn/thong-bao/thong-bao-13210.html"><img class="hidden-xs" width="100%" src="/public/images/dktc.png" /></a>
			<br/>



			<br/>
				<div id="block-views-tin-noi-bat-block" class="hidden-xs block block-views">
				<h2>Tin nổi bật</h2>
					  <div class="content"> <div class="view view-tin-noi-bat view-id-tin_noi_bat view-display-id-block view-dom-id-8da4a19b46cf3a3f8a7296510e8f2514">



					  <div class="view-content">
					  <table class="views-view-grid cols-1">


				  <tbody>
						@foreach($results_noibat as $p2)

						<tr class="row-1 row-first">
							<td class="col-1 col-first">
								<a href="/{{$p2->cSlug}}/{{$p2->Slug_l0}}-{{$p2->CmsID}}.html">
								{{$p2->Title}} - <?php echo gmdate ( "d-m-Y", intval ( $p2->UpdatedDate )  );?>
								</a>
							</td>
						</tr>
						@endforeach



					  </tbody>
				</table>

					</div>

				<div class="more-link">
				  <a href="#">
					Xem thêm  </a>
				</div>



				</div> </div>
				</div>



				</div>
				 <!-- /.region -->
				</div>


