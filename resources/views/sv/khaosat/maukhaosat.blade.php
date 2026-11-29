@extends('sv.sv_master')
@section('content')

<style>
    .survey-header {
        background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
        color: white;
        padding: 30px;
        border-radius: 12px 12px 0 0;
        margin-bottom: 0;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .survey-header h3 {
        margin: 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .survey-body {
        background: #fff;
        padding: 40px;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    .survey-intro {
        background: #f8f9fa;
        padding: 20px;
        border-left: 5px solid #1abc9c;
        border-radius: 4px;
        margin-bottom: 30px;
        font-size: 15px;
        color: #555;
        line-height: 1.6;
    }
    .btn-submit-survey {
        padding: 15px 40px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(26, 188, 156, 0.4);
        margin-top: 20px;
    }
    .btn-submit-survey:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 188, 156, 0.6);
    }
    
    /* Legend Section */
    .survey-legend {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 40px;
        border: 1px solid #eee;
    }
    .legend-title {
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
        text-align: center;
        text-transform: uppercase;
        font-size: 14px;
    }
    .legend-items {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
    }
    .legend-item {
        display: flex;
        align-items: center;
        padding: 5px 15px;
        background: #fafafa;
        border-radius: 30px;
        margin-bottom: 10px;
        border: 1px solid #f0f0f0;
    }
    .legend-item img {
        width: 24px;
        height: 24px;
        margin-right: 10px;
    }
    .legend-item span {
        font-size: 13px;
        font-weight: 500;
        color: #666;
    }

    @media (max-width: 768px) {
        .survey-body { padding: 20px; }
        .legend-item { width: 100%; justify-content: flex-start; }
    }
</style>

<div class="col-md-12">
    <div class="survey-header">
        <h3><i class="fa fa-poll-h mr-2"></i> MẪU KHẢO SÁT</h3>
    </div>

    <div class="survey-body">
        <form onsubmit="return check()" method="post" action="{{route('sv.khaosat.lamkhaosat.post')}}">
            {{csrf_field()}}
            <input name="mau_id" value="{{$mau->id}}" hidden/>
            
            <h4 style="color: #2c3e50; font-weight: bold; margin-bottom: 15px;">{{$mau->tenmau}}</h4>
            
            <div class="survey-intro">
                {!! $mau->mota !!}
            </div>

            <div class="container-cauhoi">
                @foreach($cauhoi as $item)
                    @include('sv.khaosat.rendertracnghiem', ['item' => (array) $item])
                @endforeach
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success btn-submit-survey">
                    <i class="fa fa-check-circle"></i> Tôi đã hoàn tất khảo sát
                </button>
            </div>
        </form>
    </div>

    <div class="survey-legend">
        <div class="legend-title">Ghi chú các mức độ đánh giá</div>
        <div class="legend-items">
            <div class="legend-item">
                <img src="{{ env('CDN_URL') }}/public/img/khaosat/hoantoankhongdongy.png" alt="">
                <span>Hoàn toàn không đồng ý</span>
            </div>
            <div class="legend-item">
                <img src="{{ env('CDN_URL') }}/public/img/khaosat/khongdongy.png" alt="">
                <span>Không đồng ý</span>
            </div>
            <div class="legend-item">
                <img src="{{ env('CDN_URL') }}/public/img/khaosat/dongymotphan.png" alt="">
                <span>Đồng ý một phần</span>
            </div>
            <div class="legend-item">
                <img src="{{ env('CDN_URL') }}/public/img/khaosat/dongy.png" alt="">
                <span>Đồng ý</span>
            </div>
            <div class="legend-item">
                <img src="{{ env('CDN_URL') }}/public/img/khaosat/hoantoandongy.png" alt="">
                <span>Hoàn toàn đồng ý</span>
            </div>
        </div>
    </div>
</div>

<script>
function check(){
    const radios = $(":radio:checked").length;
    const totals = $(":radio").length / 5; // Approximate questions with radio
    
    if (radios < 5) {
        alert("Vui lòng hoàn thành khảo sát. Anh/Chị vui lòng trả lời thẳng thắn và khách quan các câu hỏi. Xin chân thành cám ơn sự hợp tác của Anh/Chị.");
        return false;
    }
    return true;
}
</script>

@stop
</div>
    </div>
   </div>
   </div>
	

  <!-- /top tiles -->
<!-- /page content -->
@stop