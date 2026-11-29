@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h3>Khảo sát lớp học phần </h3><br>
            <p class="col-md-12 col-sm-12 col-xs-12"> Ý kiến phản hồi của sinh viên được sử dụng để nâng cao chất lượng dạy-học, được bảo mật và không ảnh hưởng đến kết quả học tập của sinh viên.
            Rất mong anh/chị nêu <b>ý kiến thẳng thắn, trung thực</b> về lớp học phần</p><div class="clearfix"></div>
            <div class="ln_solid"></div>
            <h4 style="color:red" >Thông tin lớp học phần: <br></h4>
            <strong>Tên lớp học phần: <span style="color:red">{!! $lhp->tenlop !!}</span></strong> <br>
            <strong>Mã học phần: <span style="color:red">{!! $mahocphan->mahocphan !!}</span></strong> <br>
            <strong>Họ và tên giảng viên: <span style="color:red">{!! $gv->chucdanh !!}. {!! $gv->hodem !!} {!! $gv->ten !!}</span></strong>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('sv.getCauhoikhaosat','$id') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                
                @foreach ($cauhoi as $item)
                    @if($item['loai'] == 1)
                        <div class="form-group">
                            <h5 style="color:red;" class="col-md-11 col-sm-11 col-xs-12" for="tenmau"><b>{!! $item['cauhoi'] !!}</b>
                            </h5>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <h5 style="color:red" class="col-md-7 col-sm-7 col-xs-12" for="tenmau">
                                    </h5>
                                    <div class="col-md-1 col-sm-1 col-xs-12" >
                                        <img style=""  src="{{ url('public/img/khaosat/hoantoankhongdongy.png') }}" alt="" >
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <img style="" src="{{ url('public/img/khaosat/khongdongy.png') }}" alt="" >
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <img style="" src="{{ url('public/img/khaosat/dongymotphan.png') }}" alt="" >
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <img style="" src="{{ url('public/img/khaosat/dongy.png') }}" alt="" >
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <img style="" src="{{ url('public/img/khaosat/hoantoandongy.png') }}" alt="" >
                                    </div>
                                </div>
                                <div class="form-group">
                                    <h5 style="color:red" class="col-md-7 col-sm-7 col-xs-12" for="tenmau">
                                    </h5>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <span style="text-align:center;" for="traloi">Hoàn toàn không đồng ý</span>
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <span style="text-align:center;" for="traloi">Không đồng ý</span>
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <span style="text-align:center;" for="traloi">Đồng ý một phần</span> 
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <span style="text-align:center;" for="traloi">Đồng ý</span>
                                    </div>
                                    <div class="col-md-1 col-sm-1 col-xs-12">
                                        <span style="text-align:center;" for="traloi">Hoàn toàn đồng ý</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($item['loai'] == 3)
                        <div class="form-group">
                        <h5 style="color:red" class="col-md-12 col-sm-12 col-xs-12" for="tenmau"><b>{!! $item['cauhoi'] !!}</b>
                            </h5>
                        </div>
                    @elseif($item['loai'] == 2)
                        <div class="form-group">
                            <label class="col-md-12 col-sm-12 col-xs-12" for="tenmau"><i>{!! $item['cauhoi'] !!}</i>
                            </label>
                            <textarea class="col-md-12 col-sm-12 col-xs-12" wrap="hard" name="tuluan[]" id="tuluan[]"style="height: 80px;" required></textarea>
                        </div>
                    @else
                        <div class="form-group">
                            <label class="col-md-7 col-sm-7 col-xs-12" for="tenmau"><i>{!! $item['cauhoi'] !!}</i>
                            </label>
                            <div class="col-md-1 col-sm-1 col-xs-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="flat"  id="traloi[]" name="traloi[{!! $item['id'] !!}][]" value="1" required>&nbsp;&nbsp;<img src="{{ url('public/img/khaosat/hoantoankhongdongy.png') }}" alt="" ></input>
                                    </label>
                                </div>                    
                            </div>
                            <div class="col-md-1 col-sm-1 col-xs-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="flat"  id="traloi[]" name="traloi[{!! $item['id'] !!}][]" value="2" required>&nbsp;&nbsp;<img src="{{ url('public/img/khaosat/khongdongy.png') }}" alt="" ></input>
                                    </label>
                                </div>                    
                            </div>
                            <div class="col-md-1 col-sm-1 col-xs-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="flat"  id="traloi[]" name="traloi[{!! $item['id'] !!}][]" value="3" required>&nbsp;&nbsp;<img src="{{ url('public/img/khaosat/dongymotphan.png') }}" alt="" ></input>
                                    </label>
                                </div>                    
                            </div>
                            <div class="col-md-1 col-sm-1 col-xs-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="flat"  id="traloi[]" name="traloi[{!! $item['id'] !!}][]" value="4" required>&nbsp;&nbsp;<img src="{{ url('public/img/khaosat/dongy.png') }}" alt="" ></input>
                                    </label>
                                </div>                    
                            </div>
                            <div class="col-md-1 col-sm-1 col-xs-12">
                                <div class="radio">
                                    <label>
                                        <input type="radio" class="flat"  id="traloi[]" name="traloi[{!! $item['id'] !!}][]" value="5" required>&nbsp;&nbsp;<img src="{{ url('public/img/khaosat/hoantoandongy.png') }}" alt="" >
                                    </label>
                                </div>                    
                            </div>
                                

                                <!--<select name="traloi[]" id="traloi[]" class="form-control" required>
                                    <option value="">Đánh giá</option>
                                    <option value="1" style="color:#FF4500">Hoàn toàn không đồng ý</option>
                                    <option value="2" style="color:#FF7F50">Không đồng ý</option>
                                    <option value="3" style="color:#FFA500">Đồng ý một phần</option>
                                    <option value="4" style="color:#32CD32">Đồng ý</option>
                                    <option value="5" style="color:green">Hoàn toàn đồng ý</option>
                                </select>-->
                           
                        </div>
                    @endif
                        <div class="ln_solid"></div>
                @endforeach
                
                <!-- editor -->
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Đánh giá</button>
                        <button class="btn btn-primary" type="reset">Nhập lại</button>
                        <input type="hidden" id="idlop" name="idlop" value="{!! $id !!}">
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop