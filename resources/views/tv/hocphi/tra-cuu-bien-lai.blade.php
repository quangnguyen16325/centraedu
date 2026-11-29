@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Tra cứu biên lai</h2>
                
                <div class="clearfix"></div>
            </div>

          <div class="x_content">
                <!-- Học kỳ -->
                <form method="GET" action="{{route('ad.getXuatHoaDon')}}" class="form-horizontal form-label-left">
                  <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-6" for="first-name">
                    </label>
                    <div class="col-md-3 col-sm-3 col-xs-3">
					<select name="hocky" class="hocky select2_single form-control">
                        	
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
                        
                      </select>
					  </div>
					  <div class="col-md-3 col-sm-3 col-xs-3">
					  <select name="namhoc" class="namhoc select2_single form-control">
					  <?php 
					  
					  $hockyhientai = isset($_GET['hocky']) ? $_GET['hocky'] : $nhHienhanh->hocky;
					  $namhochientai = isset($_GET['namhoc']) ? $_GET['namhoc'] : $nhHienhanh->id;
					  ?>
                       @foreach ($namhoc as $item)
						<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) 
							{
								$e = "selected";
								$namhochientai = $item["nambatdau"]." - ".$item["namketthuc"];
							}
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                

                
                  <div class="clearfix"></div>
                  <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-3 col-sm-3 col-xs-12">
                      <input type="text" id="masv" placeholder="Nhập số biên lai" name="sobienlai" class="form-control" value="">
					  
                    </div>
					<div class="col-md-3 col-sm-3 col-xs-12">
						<button type="submit" class="btn btn-primary">Tra cứu biên lai</button>
					  </div>
                  </div>

                  <div class="ln_solid"></div>

          </form>
      </div>
    </div>
  </div>
</div>

@stop