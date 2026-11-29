
@section('pageTitle', $cms->Title_l0)
@include('home.common.header') 
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
.sosial-plugin-block {margin-top: 20px;clear: both; float:right}
.sosial-plugin-block:before, .sosial-plugin-block:after {content: '';display: table;width: 100%;clear: both;}
.sosial-plugin-block .fb-send {margin-right: 10px;}
.sosial-plugin-block .fb-like {margin-right: 10px;}
.sosial-plugin-block .fb-share-button {margin-right: 0px;}
</style>
<div class="container">
    <div class="row">
        <div class="col-md-3">

			@include('home.common.left') 

        </div>
		
		<div class="col-md-9">
				<div id="content-wrapper" class="content-wrapper">
				<div id="content-head" class="row-fluid content-head">
				
					<h3 class="h3_title" id="page-title"><span> {{$cms->Title}} </span></h3>
				</div>
				<div id="content-body" class="row-fluid content-body">
					<div class="region region-content">
						<div id="block-system-main" class="block block-system">
							<div class="content" style="padding:5px;">
							<?php 
							$p2 = (!empty($results_noibat)) ? $results_noibat[0] : null;
							?>
								<article class="node node-baiviet" about="" typeof="sioc:Item foaf:Document"> <span property="dc:title" content="{{$p2->Title ?? $cms->Title}}" class="rdf-meta element-hidden"></span><span property="sioc:num_replies" content="0" datatype="xsd:integer" class="rdf-meta element-hidden"></span>
									<div class="submitted"> <span property="dc:date dc:created" content="2" datatype="xsd:dateTime">
									<?php
									/*
									$dt = new Carbon($cms->UpdatedDate);
									$weekMap = [
										0 => 'Chủ nhật',
										1 => 'Thứ hai',
										2 => 'Thứ ba',
										3 => 'Thứ tư',
										4 => 'Thứ năm',
										5 => 'Thứ sáu',
										6 => 'Thứ bảy',
									];
									
									$weekday = $weekMap[$dt->dayOfWeek];
									
									
									LAM THU MAY LA HIEN THI LEN
									
									LAM TU HIEN THI CAI VIEW CUA OFFICE HOAC UPDATE ANH
									*/
									$weekday = "";
									
									?>
									<i class="fa fa-calendar" aria-hidden="true"></i> {{$weekday}} - <?php echo gmdate ( "d-m-Y", intval ( $cms->UpdatedDate )  );?> - <i class="fa fa-bullhorn" aria-hidden="true"></i> {{$cms->Count}} lượt đọc</span> </div>
									<hr style="margin-top: 10px; margin-bottom: 10px;"/>
									<div class="content">
										<div class="field field-name-body field-type-text-with-summary field-label-hidden">
											<div class="field-items">
												<div class="field-item even" property="content:encoded">
													{!!(html_entity_decode($cms->Content))!!}
												</div>
											</div>
										</div>
										<div class="sosial-plugin-block">
											<div class="fb-send" data-href="<?php echo url()->current();?>"></div>
											<div class="fb-like" data-href="" data-layout="button_count" data-action="like" data-size="small" data-show-faces="false" data-share="false"></div>
											<div class="fb-share-button" data-href="" data-layout="button_count" data-size="small" data-mobile-iframe="true"><a target="_blank" href="" class="fb-xfbml-parse-ignore">Chia sẻ</a></div>
										</div>
										
										@if($cms->Attachment != null)
										<hr style="margin-top: 10px; margin-bottom: 10px;"/>
										<div class="field field-name-field-file-dinh-kem field-type-file field-label-above">
											<div class="field-label"><i class="fa fa-link"></i> Các file đính kèm:&nbsp;</div>
											<div class="field-items">
												<div class="field-item even">
													<?php
													$files = explode('||',$cms->Attachment);
													?>
													@foreach($files as $file)
													<?php
														if ($file == "") continue;
														$filesName = explode('-',$file);
														$fName = str_replace($filesName[0]."-", "", $file);
														
														$filesName = explode('.',$file);
														$fType = $filesName[count($filesName)-1];
													?>
													<span class="file">
														<img class="file-icon" alt="{{$fType}} icon" title="application/{{$fType}}" src="<?php echo DATA_URL;?>images/icons/{{$fType}}.png"> 
														@if(\Illuminate\Support\Str::startsWith($file, ['http://', 'https://']))
															<a href="{{$file}}">
																{{$fName}}
															</a>
															<a id="pop" title="{{$cms->Title}} - {{$fName}}" href="https://docs.google.com/viewer?embedded=true&url={{$file}}"><img src="<?php echo env('CDN_URL');?>/public/images/book.gif" /></a>
														@else
															<a href="/uploads/{{$file}}">
																{{$fName}}
															</a>
															<a id="pop" title="{{$cms->Title}} - {{$fName}}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo $file ?>"><img src="<?php echo env('CDN_URL');?>/public/images/book.gif" /></a>
														@endif
														
														<br/>
														
													</span>
													@endforeach
													
												</div>
											</div>
										</div>
										@endif
										
										
										
										<div class="comnent-plugin-block">
											<div class="fb-comments" data-href="" data-width="100%" data-numposts="5"></div>
										</div>
									</div>
								</article>
							</div>
						</div>
					</div>
					<!-- /.region -->
				</div>
			</div>
		</div>

		<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    
	<!-- Facebook share and like -->
<div id="fb-root"></div>
<script>
    (function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v3.0&appId=834430776605346&autoLogAppEvents=1';
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

    var urljs = window.location.href;
    $(".fb-comments").attr("data-href", urljs);
    $(".fb-like").attr("data-href", urljs);
    $(".fb-share-button").attr("data-href", urljs);
    $(".fb-share-button").attr("href", urljs);
</script>

<script type="text/javascript">
	
	jQuery( document ).ready(function( $ ) {

		$('body').on('click', 'a#pop', function (e) {
			e.preventDefault();
			var page = $(this).attr("href")
			var pagetitle = $(this).attr("title")
			var $dialog = $('<div></div>')
			.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
			.dialog({
				autoOpen: false,
				modal: true,
				height: 625,
				width: "90%",
				title: pagetitle
			});
			$dialog.dialog('open');
		});
	});
</script>
@include('home.common.footer') 