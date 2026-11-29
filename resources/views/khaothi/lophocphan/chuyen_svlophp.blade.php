@extends('gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Tìm Sinh viên lớp học phần</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        @include('gv.blocks.error')
                        <form action="" method="POST" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Nhập mã sinh viên
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea  class="form-control" rows="5"  name="listsv"></textarea>
                                </div>
                              </div>
							  
							  
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
									
                                    <button type="submit" onclick="checkvalue()" class="btn btn-success">Tìm</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
				<div class="x_panel">
                    <div class="x_title">
                        <h2>Tìm Sinh viên lớp học phần</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        @include('gv.blocks.error')
                        <form action="" method="POST" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Sinh viên
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $sv[0]->hodem;?> <?php echo $sv[0]->ten;?> 
                                </div>
                              </div>
							<div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Chuyển lớp học phần
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="id_lop" class="form-control">
											@foreach($lophp as $item)
											<?php
												$selected = "";
												if ($item->idlop == $sv[0]->idlop) $selected = "selected";
											?>
												<option <?php echo $selected;?> value="<?php echo $item->idlop;?>_<?php echo $item->id_hocphan;?>"><?php echo $item->tenlop;?> (<?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?> )</option>
											 @endforeach
										
									</select>
                                </div>
                              </div>
							
							  
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
									<input type="hidden" name="svlophpid" value="{!! $sv[0]->svlophpid !!}" />
                                    <button type="submit" onclick="checkvalue()" class="btn btn-success">Đổi lớp học phần</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop