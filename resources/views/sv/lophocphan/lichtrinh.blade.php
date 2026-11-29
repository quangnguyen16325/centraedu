@extends('sv.sv_master')
@section('content')

<?php
  $nhHienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
			$tuanbatdau2 = $nhHienhanh2->batdaunamhoc;
			
			$ngaybatdau2 = strtotime($tuanbatdau2);
			$khoangcach2 = time() - $ngaybatdau2;
			$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  ?>
<!-- page content -->
  <!-- top tiles --> <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
	<div class="x_title">
	  
	  <div class="alert alert-success">
		 
		</div>
	  
        <div class="clearfix"></div>
      </div>
	  <div class="x_content">
	  </div>
	  
      <div class="x_title">
	  
	  <div class="alert alert-success">
		 Nội dung học tập lớp học phần <b><?php echo $lophp[0]->tenlop;?></b>
		</div>
	  
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	  
        <p class="text-muted font-13 m-b-30">
        </p>
        <table class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Nội dung</th>
            <th>Ngày dạy</th>
            <th width="30%">Tình hình vắng nghỉ</th>
            <th width="12%">Kiểm tra</th>
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		 
		  ?>
            @foreach($danhsachchitiet as $item)
              <tr class="even pointer">
                <td class=" " align="center">Buổi {!! $stt !!}</td>
                <td class=" ">{!! $item->noidung !!}</a></td>
                <td class=" ">{!! $item->ngaytao !!}</a></td>
                <td class=" ">SV vắng: 
				<?php
				
				$date = date_create($item->ngaytao);
				$ngaytao = date_format($date, 'Y-m-d');
				
				$svvang = DB::select("SELECT DISTINCT a.masv, b.ten, b.hodem, b.masv FROM table_diemdanh AS a, table_sinhvien AS b WHERE a.masv = b.masv AND idlop=? AND DATE(ngaynghi) = ? AND a.trangthai = 0", [$id, $ngaytao]);
				
				
				if (count($svvang) == 0) echo 0;
				else{
					echo count($svvang);
					foreach($svvang as $v){
						echo "<br/> - ".$v->hodem. " ".$v->ten . " - Mã SV: ".$v->masv;
						
					}
				}
				?>
				
				</td>
                <td align="center">
                @php
                    $hpndId = $item->hocphan_noidung_id ?? null;
                    $exam = ($hpndId && isset($lessonExams[$hpndId])) ? $lessonExams[$hpndId] : null;
                @endphp
                @if($exam)
                    @php
                        $attempts = $myAttempts[$exam->id] ?? collect();
                        $completed = $attempts->where('status', '!=', 'in_progress');
                        $inProgress = $attempts->where('status', 'in_progress')->first();
                        $lastDone = $completed->sortByDesc('submitted_at')->first();
                    @endphp
                    @if($inProgress)
                        <a href="{{ route('sv.exam.show', $exam->id) }}" class="btn btn-warning btn-xs" style="border-radius:6px"><i class="fa fa-play"></i> Tiếp tục</a>
                    @elseif($lastDone)
                        <a href="{{ route('sv.exam.result', $lastDone->id) }}" class="btn btn-info btn-xs" style="border-radius:6px"><i class="fa fa-eye"></i> {{ $lastDone->score }}/10</a>
                        @if($completed->count() < $exam->max_attempts)
                        <a href="{{ route('sv.exam.show', $exam->id) }}" class="btn btn-primary btn-xs" style="border-radius:6px; margin-top:3px"><i class="fa fa-refresh"></i> Làm lại</a>
                        @endif
                    @else
                        <a href="{{ route('sv.exam.show', $exam->id) }}" class="btn btn-success btn-xs" style="border-radius:6px"><i class="fa fa-pencil"></i> Làm bài</a>
                    @endif
                @else
                    <span style="color:#94a3b8; font-size:11px">—</span>
                @endif
                </td>
               </tr>
            @php $stt++; @endphp
            @endforeach
			
			<?php
			if (count($danhsachchitiet) == 0){
			?>
			 <tr class="even pointer">
                <td colspan="4">Giảng viện chưa thực hiện nội dung giảng dạy nào</td>
               </tr>
			<?php
			}
			?>
          </tbody>
        </table>
		
		
      </div>
	  
	  <div class="clearfix"></div>
	  
	  <div class="row">
		<div class="col-md-12">
	  <div class="x_title">
	  
	  
	 <h2 style="white-space: inherit !important">
		 Lịch trình giảng dạy của học phần <b><?php echo $hp[0]->tenhocphan;?></b>
		</h2>
	  
        <div class="clearfix"></div>
      </div>
	 
	  
       <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>Buổi</th>
            <th>Nội dung</th>
            
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		 
		  ?>
            @foreach($lichtrinh as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">{!! $item->noidung_chuong !!}</a></td>
               </tr>
            @endforeach
          </tbody>
        </table>
		
		
		</div>
      </div>
	  
	  
	  <button onclick="window.history.back();" style="float:right" class="btn btn-primary">Quay về</button>
    </div>
  </div>
@stop