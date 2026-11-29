
				
					<h1 style="font-family: Tahoma !important" class="title" id="page-title"> {{$cms->Title}} </h1>
				
								
									<div class="submitted"> <span property="dc:date dc:created" content="2019-03-22T10:57:42+07:00" datatype="xsd:dateTime">
									<?php
									$dt = new Carbon($cms->UpdatedDate);
									$weekMap = [
										0 => 'CN',
										1 => 'T2',
										2 => 'T3',
										3 => 'T4',
										4 => 'T5',
										5 => 'T6',
										6 => 'T7',
									];
									
									$weekday = $weekMap[$dt->dayOfWeek];
									?>
									{{$weekday}} - {{date_format(new DateTime($cms->UpdatedDate), 'd/m/Y')}}</span> </div>
									<div class="content">
										<div class="field field-name-body field-type-text-with-summary field-label-hidden">
											<div class="field-items">
												<div class="field-item even" property="content:encoded">
													{!!(html_entity_decode($cms->Content))!!}
												</div>
											</div>
										</div>
										
										@if($cms->Attachment != null)
											
										<div class="field field-name-field-file-dinh-kem field-type-file field-label-above">
											<div class="field-label">Các file đính kèm:&nbsp;</div>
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
															</a><br/>
														@else
															<a href="/uploads/{{$file}}">
																{{$fName}}
															</a><br/>
														@endif
													</span>
													@endforeach
													
												</div>
											</div>
										</div>
										@endif
									</div>
								
							