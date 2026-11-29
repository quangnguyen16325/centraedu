@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')    <div class="row">
        <div class="col-md-3">
            <form id="fillter" class="bg-white p-3 mb-3" method="get" action="{{route('ad.hoplop.linklistphanhoi')}}">
                <h6><i class="fa fa-graduation-cap mr-2"></i> Năm học</h6>
                <select id="namhoc" name="namhoc" class="form-control rounded">
                    @foreach($list_kyhoc as $key => $value)
                        <option value="{{$value->id}}" {{$selected['namhoc'] == $value->id ? "selected" : ""}}>Năm học {{$value->nambatdau . "-" .$value->namketthuc    }}</option>
                    @endforeach
                </select>
                <hr/>
                <h6 class="mt-3"><i class="fa fa-calendar-day mr-2"></i> Học kỳ</h6>
                <select id="hocky" name="hocky" class="form-control rounded mb-3">
                    <option readonly="">Học kỳ</option>
                    <option value="1" {{$selected['hocky'] == 1 ? "selected" : ""}}>HK1</option>
                    <option value="2" {{$selected['hocky'] == 2 ? "selected" : ""}}>HK2</option>
                </select>
                <button id="btn" class="btn btn-sm btn-success w-100">Chọn học kỳ</button>
            </form>
            <div class="bg-white p-3 mb-3">
                <h6 class="mt-3"><i class="fa fa-calendar-check mr-2"></i> Tháng</h6>
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    @foreach($months as $value)
                        <a class="nav-link{{$selected['thang'] == $value ? " active" : ""}}" id="account-tab"
                           href="{{route('ad.hoplop.tonghopphanhoi', ['namhoc' => $selected['namhoc'], 'hocky' => $selected['hocky'], 'thang' => $value])}}">
                            <span style="display:inline-block;color: white; background: #5b9bd1; border-radius: 999px;padding:8px;width: 32px;height: 32px;font-weight: 600;text-align: center;">{{(int)$value}}</span>
                            Tháng {{$value}}
                        </a><br/>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="bg-white p-3">
                <h6><i class="fa fa-list mr-2"></i> Tổng hợp phản hồi tháng {{$selected['thang']}}</h6>
                <hr/>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        @forelse($arrayMonth[0]->bienban as $key => $value)
                        <div class="mb-3">
                            <div style="background: #0b97c4; padding: 16px;text-align: left">
                                <h6 class="text-white"><i class="fa fa-check-circle mr-2"></i> Phản hồi từ {{$key}}</h6>
                            </div>
                            <div style="background: rgba(11,151,196,0.15); padding: 16px">
                                <p>{!! $value->gopy !!}</p>
								<p>{!! $value->phanhoi !!}</p>
                                <hr/>
								<div class="row">
									<div class="col-md-6">
                                    <div style="border-left: 3px solid #0b97c4;padding-left: 1rem">
                                        <h6><i class="fa fa-reply mr-2"></i> Phản hồi từ Khoa</h6>
                                        <span>
										<?php if ($value->thoigianphanhoi != null){ ?>
										{{\Carbon\Carbon::make($value->thoigianphanhoi)->format('h:i d-m-y')}}
										<?php } ?>
										</span>
                                        <form id="form_{{$key}}" method="post" action="{{route('ad.hoplop.khoa_phanhoi', ['id' => $value->id])}}" class="row ml-3 mb-3">
                                            {{csrf_field()}}
                                            <div class="col-12 mb-3 border p-3 rounded">
                                                
                                                <textarea name="phanhoi_khoa" id="input_{{$key}}" class="form-control" rows="5">{!! $value->phanhoi_khoa !!}</textarea>
                                                <button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Sửa phản hồi Khoa</button>
                                            </div>
                                        </form>
                                    </div>
                                    </div>
                                
								
									<div class="col-md-6">
                                    <div style="border-left: 3px solid #0b97c4;padding-left: 1rem">
                                        <h6><i class="fa fa-reply mr-2"></i> Phản hồi từ nhà trường</h6>
                                        <span>
										<?php if ($value->thoigianphanhoi != null){ ?>
										{{\Carbon\Carbon::make($value->thoigianphanhoi)->format('h:i d-m-y')}}
										<?php } ?>
										</span>
                                        
                                        <form id="form_{{$key}}" method="post" action="{{route('ad.hoplop.truong_phanhoi', ['id' => $value->id])}}" class="row ml-3 mb-3">
                                            {{csrf_field()}}
                                            <div class="col-12 mb-3 border p-3 rounded">
                                                <textarea name="phanhoi_truong" id="input_{{$key}}" class="form-control" rows="5">{!! $value->phanhoi_truong !!}</textarea>
                                                <button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Sửa phản hồi Trường</button>
                                            </div>
                                        </form>
                                    </div>
                                    </div>
                                    </div>
                                
                            </div>
                        </div>
                        @empty
                            <p><i class="fa fa-comments mr-2"></i> <i>Không có thông tin phản hồi cho tháng này</i></p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script>
    <script>
        {{--$(document).ready(()=>{--}}
        {{--    let link = "{{route('ad.hoplop.listhoplop.nullable')}}";--}}
        {{--    let fillter = $('#fillter');--}}
        {{--    fillter.submit((event) => {--}}
        {{--        event.preventDefault();--}}
        {{--        let namhoc = $('#namhoc').val();--}}
        {{--        let hocky = $('#hocky').val();--}}
        {{--        if((!isNaN(namhoc)) && !isNaN(hocky)){--}}
        {{--            let redirect_link = (link+"/"+namhoc+"/"+hocky);--}}
        {{--            window.location = redirect_link;--}}
        {{--        }--}}
        {{--    });--}}
        {{--});--}}

    </script>
	<style>
	.text-white {color: #FFF}
	
	.mb-3 {margin-bottom:10px}
	.pl-3 {padding-left:10px}
	.p-3 {padding:8px}
	</style>
	
@endsection