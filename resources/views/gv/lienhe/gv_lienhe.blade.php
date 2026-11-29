@extends('gv.master')
@section('content')
    <!-- page content -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/masonry/3.3.2/masonry.pkgd.js"></script>

	<script>
				$(window).load(function(){ 
					width = $(document).width();
					if (width > 1000){
						$('#grid').masonry({
							itemSelector: '.grid-item2',
							'isFitWidth': true,
						});
					}
				});
				
				$(document).ready(function (){
					
				});

			</script>
			
    <!-- top tiles -->
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row grid">
                    
                    @foreach($ttGvs as $item)
                        <div class="col-md-3 grid-item2 col-sm-3 col-xs-12 profile_details" style="clear:initial">
                            <div class="well profile_view">
                                <div class="col-sm-12">
                                    <h4 class="brief"><i>Giảng viên</i></h4>
                                    <div class="left col-xs-7">
									
                                        <h2>{!! $item['chucdanh'] !!}.{!! $item['hodem'] !!} {!! $item['ten'] !!} </h2>
                                        <!--<p><strong>Học phần: </strong>  </p>-->
                                        <ul class="list-unstyled">
                                            <li><i class="fa fa-building"></i> Địa chỉ: {!! $item['email'] !!} </li>
                                            <li><i class="fa fa-phone"></i> Phone #: {!! $item['phone'] !!}</li>
                                        </ul>
                                    </div>
                                    <div class="right col-xs-5 text-center">
                                        <img src="<?php echo env('CDN_URL');?>/public/gv/images/user.png" alt="" class="img-circle img-responsive">
                                    </div>
                                </div>
                                <div class="col-xs-12 bottom text-center">
                                    <div class="col-xs-12 col-sm-6 emphasis">
                                        <button type="button" class="btn btn-primary btn-xs">
                                            <i class="fa fa-link"> </i> Giảng dạy các lớp học phần
                                        </button>
                                    </div>
                                </div>
								<div>
								<?php
								$danhsachchitiet =  DB::select( "SELECT DISTINCT(b.tenhocphan) AS tenhocphan FROM table_lophocphan AS a, table_hocphan AS b WHERE a.id_hocphan = b.id AND a.id_gv =?", [$item['id']]);
								
								if (count($danhsachchitiet) > 0){
									?>
									<ul>
								<?php
								foreach ($danhsachchitiet as $d){
									?>
										 <li><?php echo $d->tenhocphan;?></li>
										 <?php
								}
								?>
									</ul>
								<?php
								}
								?>
								</div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>


    <!-- /top tiles -->

    <!-- /page content -->
@stop