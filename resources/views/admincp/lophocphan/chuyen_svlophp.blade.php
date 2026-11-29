@extends('gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            @if($sv && count($sv) > 0)
            <!-- Left Column: Info Box -->
            <div class="col-md-4 col-sm-12 col-xs-12">
                @include('admincp.lophocphan.blocks.class_info_box', ['stats' => $classStats])
            </div>

            <!-- Right Column: Forms -->
            <div class="col-md-8 col-sm-12 col-xs-12">
            @else
            <div class="col-md-12 col-sm-12 col-xs-12">
            @endif
                <div class="x_panel">
                    <div class="x_title">
                        <h2>
                            @if($sv && count($sv) > 0 && $classStats)
                                Nhập sinh viên cần chuyển vào lớp <strong>{{ $classStats->tenlop }}</strong> của GV <strong>{{ $classStats->gv_chucdanh }} {{ $classStats->gv_ten }}</strong>
                            @else
                                Nhập sinh viên cần chuyển
                            @endif
                        </h2>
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

                @if($sv && count($sv) > 0)
				<div class="x_panel">
                    <div class="x_title">
                        <h2>Thông tin chuyển lớp</h2>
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
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Lớp hiện tại
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                     {{ $sv[0]->tenlop }} - GV: {{ $sv[0]->gv_chucdanh }} {{ $sv[0]->gv_hodem }} {{ $sv[0]->gv_ten }}
                                </div>
                              </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Chuyển lớp học phần
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="id_lop" id="selectLop" class="form-control">
											@foreach($lophp as $item)
											<?php
												$selected = "";
                                                $disabled = "";
                                                $style = "";
                                                $isFull = $item->siso_hientai >= $item->soluong;

												if ($item->idlop == $sv[0]->idlop) {
                                                    $selected = "selected";
                                                    $disabled = "disabled";
                                                }
                                                
                                                if ($isFull) {
                                                    $style = "color: red; font-weight: bold;";
                                                }
											?>
												<option style="{{ $style }}" <?php echo $selected;?> <?php echo $disabled;?> value="<?php echo $item->idlop;?>_<?php echo $item->id_hocphan;?>">
                                                    <?php echo $item->tenlop;?> (<?php echo $item->chucdanh;?> <?php echo $item->hodem;?> <?php echo $item->ten;?>) - Sĩ số: {{ $item->siso_hientai }}/{{ $item->soluong }}
                                                </option>
											 @endforeach
										
									</select>
                                </div>
                              </div>
							
							  
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
 									<input type="hidden" name="svlophpid" value="{!! $sv[0]->svlophpid !!}" />
                                    <button type="submit" id="btnSubmit" onclick="checkvalue()" class="btn btn-primary" disabled>Xác nhận chuyển</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <script>
                    document.getElementById('selectLop').addEventListener('change', function() {
                        document.getElementById('btnSubmit').disabled = false;
                    });
                </script>
                @endif
            </div>
        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop