@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
@vite(['resources/drl/app.less'])

	<h2>Tổng hợp kết quả đánh giá rèn luyện theo Lớp - Học kỳ <?php 
	
	$namhoc = DB::select("SELECT * FROM table_namhoc_hocky WHERE namhoc_key = (SELECT HocKy_Id FROM table_drl_dm_dotdanhgia WHERE HienHanh = 1)");
	echo $namhoc[0]->hocky." ".$namhoc[0]->nambatdau."-".$namhoc[0]->namketthuc;
	
	?></h2>
    <div id="app" class="app" @if (!empty($data)) data-data='{!! json_encode($data) !!}' @endif>
        <div class="main-loader">
            <div class="loader"></div>
        </div>
    </div>

@vite(['resources/drl/app.js'])

@endsection